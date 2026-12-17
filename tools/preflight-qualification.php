<?php

declare(strict_types=1);

/**
 * Qualification pre-flight (B02-08): timed read-only probes against an explicit
 * synthetic fixture, never the development database. Standalone CLI: no Laravel
 * boot, no vendor autoload.
 *
 * Usage: php tools/preflight-qualification.php --fixture=<abs path> [--samples=<int>]
 *
 * Exit codes:
 *   0 qualified   every sample <= 500 ms
 *   1 unqualified worst sample > 500 ms and < 2000 ms
 *   2 usage or fixture validation error (missing flag, outside synthetic scope, missing file)
 *   3 fixture open or query error
 *   4 contended   worst sample >= 2000 ms
 */

const PREFLIGHT_QUALIFICATION_MS = 500.0;

const PREFLIGHT_CONTENTION_MS = 2000.0;

function preflight_classify(float $ms): string
{
    if ($ms >= PREFLIGHT_CONTENTION_MS) {
        return 'contended';
    }

    if ($ms <= PREFLIGHT_QUALIFICATION_MS) {
        return 'qualified';
    }

    return 'unqualified';
}

function preflight_exit_code(string $class): int
{
    return match ($class) {
        'qualified' => 0,
        'unqualified' => 1,
        'contended' => 4,
        default => 2,
    };
}

/**
 * @param  list<float>  $samples
 */
function preflight_worst_classification(array $samples): string
{
    if ($samples === []) {
        return 'unqualified';
    }

    return preflight_classify(max($samples));
}

/**
 * @return array{fixture: string}|array{error: string}
 */
function preflight_validate_fixture(string $repoRoot, string $fixture): array
{
    $normalize = static function (string $path): string {
        $path = str_replace('\\', '/', trim($path));
        $prefix = '';
        if (preg_match('#^([A-Za-z]:)/#', $path, $match) === 1) {
            $prefix = $match[1].'/';
            $path = substr($path, strlen($prefix));
        } elseif (str_starts_with($path, '/')) {
            $prefix = '/';
            $path = ltrim($path, '/');
        }

        $parts = [];
        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..' && $parts !== [] && end($parts) !== '..') {
                array_pop($parts);
                continue;
            }
            $parts[] = $segment;
        }

        return $prefix.implode('/', $parts);
    };

    if (! str_starts_with(str_replace('\\', '/', $fixture), '/') && preg_match('#^[A-Za-z]:/#', str_replace('\\', '/', $fixture)) !== 1) {
        return ['error' => 'fixture must be an absolute path'];
    }

    $realRoot = realpath($repoRoot);
    if ($realRoot === false) {
        return ['error' => 'repository root does not resolve'];
    }
    $scope = $normalize($realRoot).'/.scratch-uma/synthetic';
    $canonical = $normalize($realRoot).'/database/database.sqlite';

    $realFixture = realpath($fixture);
    if ($realFixture === false || ! is_file($realFixture)) {
        return ['error' => 'fixture file does not exist'];
    }
    $resolved = $normalize($realFixture);

    if (strcasecmp($resolved, $canonical) === 0) {
        return ['error' => 'fixture names the canonical database'];
    }

    if (! str_starts_with(strtolower($resolved), strtolower($scope.'/'))) {
        return ['error' => 'fixture resolves outside the synthetic fixture scope'];
    }

    return ['fixture' => $resolved];
}

/**
 * @param  list<string>  $argv
 */
function preflight_main(array $argv, string $repoRoot): int
{
    $fixture = null;
    $samples = 5;

    foreach (array_slice($argv, 1) as $arg) {
        if (str_starts_with($arg, '--fixture=')) {
            $fixture = substr($arg, strlen('--fixture='));
        } elseif (str_starts_with($arg, '--samples=')) {
            $raw = substr($arg, strlen('--samples='));
            if (preg_match('/^[0-9]+$/', $raw) !== 1 || (int) $raw < 1 || (int) $raw > 10000) {
                fwrite(STDERR, "preflight-qualification: --samples must be an integer between 1 and 10000\n");

                return 2;
            }
            $samples = (int) $raw;
        } else {
            fwrite(STDERR, "preflight-qualification: unknown argument: {$arg}\n");

            return 2;
        }
    }

    if ($fixture === null || $fixture === '') {
        fwrite(STDERR, "preflight-qualification: --fixture=<abs path> is required\n");

        return 2;
    }

    $validated = preflight_validate_fixture($repoRoot, $fixture);
    if (isset($validated['error'])) {
        fwrite(STDERR, 'preflight-qualification: '.$validated['error']."\n");

        return 2;
    }
    $fixture = $validated['fixture'];

    $fixtureSha256 = hash_file('sha256', $fixture);

    try {
        $openStart = microtime(true);
        $pdo = new PDO('sqlite:'.$fixture, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READONLY,
        ]);
        $openMs = (microtime(true) - $openStart) * 1000.0;

        $timings = [];
        for ($i = 0; $i < $samples; $i++) {
            $start = microtime(true);
            $statement = $pdo->query('SELECT id FROM training_runs LIMIT 1');
            $statement->fetch();
            $timings[] = (microtime(true) - $start) * 1000.0;
        }
    } catch (Throwable $e) {
        fwrite(STDERR, 'preflight-qualification: '.$e->getMessage()."\n");

        return 3;
    }

    $worst = max($timings);
    $classification = preflight_worst_classification($timings);
    $exitCode = preflight_exit_code($classification);

    $report = [
        'fixture' => $fixture,
        'fixture_sha256' => $fixtureSha256 === false ? null : $fixtureSha256,
        'samples' => $samples,
        'sample_ms' => array_map(static fn (float $ms): float => $ms, $timings),
        'max_ms' => $worst,
        'open_ms' => $openMs,
        'classification' => $classification,
        'thresholds' => [
            'qualification_ms' => PREFLIGHT_QUALIFICATION_MS,
            'contention_ms' => PREFLIGHT_CONTENTION_MS,
        ],
        'exit_code' => $exitCode,
    ];

    fwrite(STDOUT, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);

    return $exitCode;
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    exit(preflight_main($argv ?? [], dirname(__DIR__)));
}
