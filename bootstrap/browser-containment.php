<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;

return static function (Application $app): void {
    $normalize = static fn (string $path): string => str_replace('\\', '/', $path);
    $target = getenv('DB_DATABASE');
    $token = getenv('UMA_BROWSER_IDENTITY_TOKEN');
    $scratch = $normalize($app->basePath('.scratch-uma')).'/';

    if (getenv('UMA_BROWSER_BOOTSTRAP') !== '1' || getenv('UMA_DATABASE_ROLE') !== 'browser'
        || ! is_string($target) || ! is_string($token) || ! preg_match('/\A[0-9a-f-]{36}\z/', $token)
        || getenv('UMA_EXPECTED_DATABASE') !== $target || getenv('DB_CONNECTION') !== 'sqlite'
        || getenv('DB_URL') !== '' || getenv('NATIVEPHP_RUNNING') !== 'false'
        || ! str_starts_with($normalize($target), $scratch)) {
        throw new RuntimeException('Browser bootstrap refused: invalid invocation identity.');
    }

    $claim = $target.'.owner';
    $realTarget = realpath($target);
    $realClaim = realpath($claim);
    $marker = $claim.'/token';
    if ($realTarget === false || $normalize($realTarget) !== $normalize($target) || ! is_file($target)
        || $realClaim === false || $normalize($realClaim) !== $normalize($claim) || ! is_dir($claim)
        || is_link($marker) || ! is_file($marker) || file_get_contents($marker) !== $token) {
        throw new RuntimeException('Browser bootstrap refused: missing or inconsistent scratch ownership.');
    }

    $cache = $normalize($claim.'/unused-config.php');
    $app->beforeBootstrapping(LoadConfiguration::class, static function (Application $app) use ($cache, $normalize): void {
        if ($normalize($app->getCachedConfigPath()) !== $cache || file_exists($cache) || is_link($cache)) {
            throw new RuntimeException('Browser bootstrap refused: unexpected configuration cache.');
        }
    });

    $app->afterBootstrapping(LoadConfiguration::class, static function (Application $app) use ($target, $normalize): void {
        $config = $app->make('config');
        $connection = $config->get('database.connections.sqlite');
        if ($config->get('database.default') !== 'sqlite' || ! is_array($connection)
            || ($connection['driver'] ?? null) !== 'sqlite' || ($connection['database'] ?? null) !== $target
            || ! in_array($connection['url'] ?? null, [null, ''], true)
            || isset($connection['read']) || isset($connection['write'])
            || $config->get('nativephp-internal.running', false) !== false) {
            throw new RuntimeException('Browser bootstrap refused: unexpected effective SQLite configuration.');
        }
        $real = realpath($target);
        if ($real === false || $normalize($real) !== $normalize($target)) {
            throw new RuntimeException('Browser bootstrap refused: scratch identity changed.');
        }
        $config->set('database.connections', ['sqlite' => $connection]);
    });
};
