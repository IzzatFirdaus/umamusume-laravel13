<?php

use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\AgentSessionGuard;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

/*
 * Synthetic-only expected-database identity controls (card t_8a35091c, section 4.2).
 *
 * Two disposable synthetic files stand in for "scratch A" and "scratch B"; the genuine
 * canonical file is never configured, opened or hashed. The controls prove the guard
 * judges the identity a connection RESOLVES to, not the identity a cached handle
 * happens to hold, across cache, purge, reconnect and a post-boot config switch.
 *
 * The suite-wide RefreshDatabase binding keeps the test connection on :memory:, so a
 * case points the config at a synthetic file only for the window of the guard call.
 */

/**
 * Run $check with the sqlite connection pointed at $path, then restore the test handle.
 *
 * @param  callable(): mixed  $check
 */
function withDatabase(string $path, callable $check): mixed
{
    $previous = config('database.connections.sqlite.database');

    Config::set('database.connections.sqlite.database', $path);

    try {
        return $check();
    } finally {
        Config::set('database.connections.sqlite.database', $previous);
    }
}

beforeEach(function () {
    $root = realpath(base_path());
    if ($root === false) {
        throw new RuntimeException('Could not resolve the checkout root.');
    }

    $directory = $root;
    foreach (['.scratch-uma', 'synthetic'] as $component) {
        $directory .= DIRECTORY_SEPARATOR.$component;
        if ((! is_dir($directory) && ! mkdir($directory, 0700) && ! is_dir($directory))
            || realpath($directory) !== $directory) {
            throw new RuntimeException('Database identity fixture scope is outside the checkout.');
        }
    }

    $fixtureDirectory = $directory.DIRECTORY_SEPARATOR.'identity-'.bin2hex(random_bytes(16));
    if (! mkdir($fixtureDirectory, 0700)) {
        throw new RuntimeException('Could not allocate an owned database identity fixture directory.');
    }

    $this->identityFixtureDirectory = $fixtureDirectory;
    $this->identityPaths = [];
    foreach (['a', 'b'] as $name) {
        $file = $fixtureDirectory.DIRECTORY_SEPARATOR.$name.'.sqlite';
        $this->identityPaths[$name] = $file;
        $pdo = new PDO('sqlite:'.$file);
        $pdo->exec('CREATE TABLE identity_probe (id INTEGER PRIMARY KEY, label TEXT NOT NULL)');
        $pdo->prepare('INSERT INTO identity_probe (label) VALUES (?)')->execute([$name]);
        $pdo = null;
    }

    Config::set('database-safety.canonical', $fixtureDirectory.DIRECTORY_SEPARATOR.'simulated-canonical.sqlite');
    Config::set('database-safety.isolated_roles', ['agent', 'backend']);
    Config::set('database.connections.sqlite.url', null);
    $this->previousIdentityEnvironment = [];
    foreach (['UMA_DATABASE_ROLE' => 'agent', 'UMA_EXPECTED_DATABASE' => $this->identityPaths['a']] as $name => $value) {
        $this->previousIdentityEnvironment[$name] = [$_SERVER[$name] ?? null, $_ENV[$name] ?? null, getenv($name)];
        $_SERVER[$name] = $_ENV[$name] = $value;
        putenv($name.'='.$value);
    }
});

afterEach(function () {
    foreach ($this->previousIdentityEnvironment ?? [] as $name => [$server, $environment, $process]) {
        unset($_SERVER[$name], $_ENV[$name]);
        if ($server !== null) {
            $_SERVER[$name] = $server;
        }
        if ($environment !== null) {
            $_ENV[$name] = $environment;
        }
        putenv($process === false ? $name : $name.'='.$process);
    }

    DB::purge('identity_reconnect');
    $fixtureDirectory = $this->identityFixtureDirectory ?? null;
    if (! is_string($fixtureDirectory)) {
        return;
    }
    if (realpath($fixtureDirectory) !== $fixtureDirectory) {
        throw new RuntimeException('The owned database identity fixture directory changed.');
    }

    foreach ($this->identityPaths as $file) {
        foreach ([$file, $file.'-journal', $file.'-wal', $file.'-shm'] as $owned) {
            if (is_file($owned) && ! is_link($owned)) {
                unlink($owned);
            }
        }
    }
    rmdir($fixtureDirectory);
});

it('accepts the expected scratch A identity', function () {
    $guard = app(DatabaseGuard::class);

    expect(withDatabase($this->identityPaths['a'], fn () => $guard->assertMatchesExpected('boot')))->toBeNull();
});

it('refuses a post-boot switch from expected scratch A to resolved scratch B', function () {
    $guard = app(DatabaseGuard::class);

    withDatabase($this->identityPaths['b'], fn () => $guard->assertMatchesExpected('after switch'));
})->throws(DatabaseSafetyViolation::class, 'does not match the identity it was started with');

it('refuses the switch even after an earlier check passed in the same process', function () {
    $guard = app(DatabaseGuard::class);

    // A prior successful check in the same process must not make the next one pass:
    // the guard re-resolves the configured path on every call.
    expect(withDatabase($this->identityPaths['a'], fn () => $guard->assertMatchesExpected('first check')))->toBeNull();

    withDatabase($this->identityPaths['b'], fn () => $guard->assertMatchesExpected('second check'));
})->throws(DatabaseSafetyViolation::class, 'does not match the identity it was started with');

it('accepts the expected identity after purge and reconnect to the same file', function () {
    $guard = app(DatabaseGuard::class);

    expect(withDatabase($this->identityPaths['a'], fn () => $guard->assertMatchesExpected('reconnect A')))->toBeNull();
});

it('retains the cached connection and refreshes its PDO for the expected scratch database', function () {
    $manager = app('db');
    $name = 'identity_reconnect';
    Config::set('database.connections.'.$name, ['driver' => 'sqlite', 'database' => $this->identityPaths['a']]);

    try {
        $original = $manager->connection($name);
        $pdo = $original->getPdo();
        $reconnected = $manager->reconnect($name);

        expect($reconnected)->toBe($original)
            ->and($reconnected->getPdo())->not->toBe($pdo)
            ->and(realpath($reconnected->selectOne('PRAGMA database_list')->file))->toBe(realpath($this->identityPaths['a']));

        $manager->purge($name);
        $reopened = $manager->reconnect($name);

        expect($reopened)->not->toBe($original)
            ->and(realpath($reopened->selectOne('PRAGMA database_list')->file))->toBe(realpath($this->identityPaths['a']));
    } finally {
        $manager->purge($name);
    }
});

it('refuses reconnect to the wrong scratch database and clears the connection cache', function (bool $purged) {
    $manager = app('db');
    $name = 'identity_reconnect';
    Config::set('database.connections.'.$name, ['driver' => 'sqlite', 'database' => $this->identityPaths['a']]);

    try {
        $original = $manager->connection($name);
        $original->getPdo();

        if ($purged) {
            $manager->purge($name);
        }

        Config::set('database.connections.'.$name.'.database', $this->identityPaths['b']);

        expect(fn () => $manager->reconnect($name))
            ->toThrow(DatabaseSafetyViolation::class, 'An isolated role must keep the database it was started with');
        expect($manager->getConnections())->not->toHaveKey($name)
            ->and($original->getRawPdo())->toBeNull();
    } finally {
        $manager->purge($name);
    }
})->with(['cached connection' => false, 'purged connection' => true]);

it('names both scratch identities and never the protected path', function () {
    $guard = app(DatabaseGuard::class);

    try {
        withDatabase($this->identityPaths['b'], fn () => $guard->assertMatchesExpected('labels'));
        $this->fail('expected a violation');
    } catch (DatabaseSafetyViolation $e) {
        expect($e->getMessage())->toContain('UMA_EXPECTED_DATABASE=');
        $message = str_replace(chr(92), '/', $e->getMessage());
        expect($message)->toContain(str_replace(chr(92), '/', $this->identityPaths['b']));
        expect($e->getMessage())->not->toContain($guard->canonicalPath());
    }
});

it('uses the Laravel SQLite URL target for named connections and cached reconnects', function () {
    $manager = app('db');
    $name = 'identity_url';
    Config::set('database-safety.canonical', $this->identityPaths['b']);
    Config::set('database.connections.'.$name, [
        'driver' => 'sqlite',
        'database' => $this->identityPaths['b'],
        'url' => 'sqlite://fixture/'.rawurlencode($this->identityPaths['a']),
    ]);

    try {
        $connection = $manager->connection($name);
        expect(realpath($connection->selectOne('PRAGMA database_list')->file))->toBe(realpath($this->identityPaths['a']));

        Config::set('database.connections.'.$name.'.database', $this->identityPaths['a']);
        Config::set('database.connections.'.$name.'.url', 'sqlite://fixture/?database='.rawurlencode($this->identityPaths['b']));

        expect(fn () => $manager->reconnect($name))->toThrow(DatabaseSafetyViolation::class);
        expect(fn () => $manager->connection($name))->toThrow(DatabaseSafetyViolation::class);
        expect(fn () => app(DatabaseGuard::class)->assertCommandSafe('migrate:fresh', ['--database' => $name]))
            ->toThrow(DatabaseSafetyViolation::class);
        expect($manager->getConnections())->not->toHaveKey($name);
    } finally {
        $manager->purge($name);
    }
});

it('refuses split targets for isolated connections and destructive commands', function () {
    $manager = app('db');
    $name = 'identity_split';
    Config::set('database-safety.canonical', $this->identityPaths['b']);
    Config::set('database.connections.'.$name, [
        'driver' => 'sqlite',
        'database' => $this->identityPaths['a'],
        'read' => ['database' => $this->identityPaths['b']],
        'write' => ['database' => $this->identityPaths['a']],
    ]);

    try {
        expect(fn () => $manager->connection($name.'::read'))
            ->toThrow(DatabaseSafetyViolation::class);

        expect(fn () => app(DatabaseGuard::class)->assertCommandSafe('migrate:fresh', ['--database' => $name]))
            ->toThrow(DatabaseSafetyViolation::class);

        expect($manager->getConnections())->not->toHaveKey($name.'::read');
    } finally {
        $manager->purge($name);
    }
});

it('checks the named event connection and its own configuration instead of the default', function () {
    $guard = new AgentSessionGuard(app(DatabaseGuard::class));
    $name = 'identity_event';
    $configuration = ['driver' => 'sqlite', 'name' => $name];
    Config::set('database-safety.canonical', $this->identityPaths['b']);
    Config::set('database.connections.'.$name, $configuration + ['database' => $this->identityPaths['a']]);
    $originalMarker = $_SERVER['CLAUDE_SESSION_ID'] ?? null;
    $_SERVER['CLAUDE_SESSION_ID'] = 'synthetic-identity-case';

    try {
        $safeConfig = $configuration + ['database' => $this->identityPaths['a']];
        $canonicalConfig = $configuration + ['database' => $this->identityPaths['b']];
        $safe = new ConnectionEstablished(new SQLiteConnection(null, $this->identityPaths['a'], '', $safeConfig));
        expect(withDatabase($this->identityPaths['b'], fn () => $guard->onConnectionEstablished($safe)))->toBeNull();

        $canonical = new ConnectionEstablished(new SQLiteConnection(null, $this->identityPaths['b'], '', $canonicalConfig));
        expect(fn () => $guard->onConnectionEstablished($canonical))
            ->toThrow(DatabaseSafetyViolation::class, 'canonical development database');
    } finally {
        if ($originalMarker === null) {
            unset($_SERVER['CLAUDE_SESSION_ID']);
        } else {
            $_SERVER['CLAUDE_SESSION_ID'] = $originalMarker;
        }
    }
});
