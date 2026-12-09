<?php

use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\AgentSessionGuard;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Support\Facades\Config;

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

function identityPath(string $which): string
{
    static $paths = [];

    if ($paths === []) {
        $scratch = base_path('.scratch-uma/synthetic');
        if (! is_dir($scratch)) {
            mkdir($scratch, 0777, true);
        }

        foreach (['a', 'b'] as $key) {
            $path = $scratch.'/identity-'.$key.'-'.uniqid('', true).'.sqlite';
            $pdo = new PDO('sqlite:'.$path);
            $pdo->exec('CREATE TABLE IF NOT EXISTS identity_probe (id INTEGER PRIMARY KEY, label TEXT)');
            $pdo->exec('INSERT INTO identity_probe (label) VALUES (1)');
            $paths[$key] = $path;
        }
    }

    return $paths[$which];
}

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
    Config::set('database-safety.isolated_roles', ['agent', 'backend']);
    $_SERVER['UMA_DATABASE_ROLE'] = 'agent';
    $_ENV['UMA_DATABASE_ROLE'] = 'agent';
    $_SERVER['UMA_EXPECTED_DATABASE'] = identityPath('a');
    $_ENV['UMA_EXPECTED_DATABASE'] = identityPath('a');
});

afterEach(function () {
    unset($_SERVER['UMA_DATABASE_ROLE'], $_ENV['UMA_DATABASE_ROLE']);
    unset($_SERVER['UMA_EXPECTED_DATABASE'], $_ENV['UMA_EXPECTED_DATABASE']);
});

it('accepts the expected scratch A identity', function () {
    $guard = app(DatabaseGuard::class);

    expect(withDatabase(identityPath('a'), fn () => $guard->assertMatchesExpected('boot')))->toBeNull();
});

it('refuses a post-boot switch from expected scratch A to resolved scratch B', function () {
    $guard = app(DatabaseGuard::class);

    withDatabase(identityPath('b'), fn () => $guard->assertMatchesExpected('after switch'));
})->throws(DatabaseSafetyViolation::class, 'does not match the identity it was started with');

it('refuses the switch even after an earlier check passed in the same process', function () {
    $guard = app(DatabaseGuard::class);

    // A prior successful check in the same process must not make the next one pass:
    // the guard re-resolves the configured path on every call.
    expect(withDatabase(identityPath('a'), fn () => $guard->assertMatchesExpected('first check')))->toBeNull();

    withDatabase(identityPath('b'), fn () => $guard->assertMatchesExpected('second check'));
})->throws(DatabaseSafetyViolation::class, 'does not match the identity it was started with');

it('accepts the expected identity after purge and reconnect to the same file', function () {
    $guard = app(DatabaseGuard::class);

    expect(withDatabase(identityPath('a'), fn () => $guard->assertMatchesExpected('reconnect A')))->toBeNull();
});

it('retains the cached connection and refreshes its PDO for the expected scratch database', function () {
    $manager = app('db');
    $name = 'identity_reconnect';
    Config::set('database.connections.'.$name, ['driver' => 'sqlite', 'database' => identityPath('a')]);

    try {
        $original = $manager->connection($name);
        $pdo = $original->getPdo();
        $reconnected = $manager->reconnect($name);

        expect($reconnected)->toBe($original)
            ->and($reconnected->getPdo())->not->toBe($pdo)
            ->and(realpath($reconnected->selectOne('PRAGMA database_list')->file))->toBe(realpath(identityPath('a')));

        $manager->purge($name);
        $reopened = $manager->reconnect($name);

        expect($reopened)->not->toBe($original)
            ->and(realpath($reopened->selectOne('PRAGMA database_list')->file))->toBe(realpath(identityPath('a')));
    } finally {
        $manager->purge($name);
    }
});

it('refuses reconnect to the wrong scratch database and clears the connection cache', function (bool $purged) {
    $manager = app('db');
    $name = 'identity_reconnect';
    Config::set('database.connections.'.$name, ['driver' => 'sqlite', 'database' => identityPath('a')]);

    try {
        $original = $manager->connection($name);
        $original->getPdo();

        if ($purged) {
            $manager->purge($name);
        }

        Config::set('database.connections.'.$name.'.database', identityPath('b'));

        expect(fn () => $manager->reconnect($name))
            ->toThrow(DatabaseSafetyViolation::class, 'SafeDatabaseManager::reconnect');
        expect($manager->getConnections())->not->toHaveKey($name)
            ->and($original->getRawPdo())->toBeNull();
    } finally {
        $manager->purge($name);
    }
})->with(['cached connection' => false, 'purged connection' => true]);

it('uses the Laravel SQLite URL target for named connections and cached reconnects', function () {
    $manager = app('db');
    $name = 'identity_url';
    Config::set('database-safety.canonical', identityPath('b'));
    Config::set('database.connections.'.$name, [
        'driver' => 'sqlite',
        'database' => identityPath('b'),
        'url' => 'sqlite://fixture/'.rawurlencode(identityPath('a')),
    ]);

    try {
        $connection = $manager->connection($name);
        expect(realpath($connection->selectOne('PRAGMA database_list')->file))->toBe(realpath(identityPath('a')));

        Config::set('database.connections.'.$name.'.database', identityPath('a'));
        Config::set('database.connections.'.$name.'.url', 'sqlite://fixture/?database='.rawurlencode(identityPath('b')));

        expect(fn () => $manager->reconnect($name))->toThrow(DatabaseSafetyViolation::class);
        expect(fn () => $manager->connection($name))->toThrow(DatabaseSafetyViolation::class);
        expect(fn () => app(DatabaseGuard::class)->assertCommandSafe('migrate:fresh', ['--database' => $name.'::write']))
            ->toThrow(DatabaseSafetyViolation::class);
        expect($manager->getConnections())->not->toHaveKey($name);
    } finally {
        $manager->purge($name);
    }
});

it('refuses split targets for isolated connections and destructive commands', function () {
    $manager = app('db');
    $name = 'identity_split';
    Config::set('database-safety.canonical', identityPath('b'));
    Config::set('database.connections.'.$name, [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'read' => ['database' => identityPath('b')],
        'write' => ['database' => identityPath('a')],
    ]);

    expect(fn () => $manager->connection($name.'::read'))
        ->toThrow(DatabaseSafetyViolation::class, 'single database target');
    expect(fn () => app(DatabaseGuard::class)->assertCommandSafe('migrate:fresh', ['--database' => $name]))
        ->toThrow(DatabaseSafetyViolation::class, 'single database target');
    expect($manager->getConnections())->not->toHaveKey($name.'::read');
});

it('checks the named event connection and its own configuration instead of the default', function () {
    $guard = app(AgentSessionGuard::class);
    $name = 'identity_event';
    $configuration = ['driver' => 'sqlite', 'name' => $name];
    Config::set('database-safety.canonical', identityPath('b'));
    Config::set('database.connections.'.$name, $configuration + ['database' => identityPath('a')]);
    $originalMarker = $_SERVER['CLAUDE_SESSION_ID'] ?? null;
    $_SERVER['CLAUDE_SESSION_ID'] = 'synthetic-identity-case';

    try {
        $safe = new ConnectionEstablished(new SQLiteConnection(null, identityPath('a'), '', $configuration));
        expect(withDatabase(identityPath('b'), fn () => $guard->onConnectionEstablished($safe)))->toBeNull();

        $canonical = new ConnectionEstablished(new SQLiteConnection(null, identityPath('b'), '', $configuration));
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

it('names both scratch identities and never the protected path', function () {
    $guard = app(DatabaseGuard::class);

    try {
        withDatabase(identityPath('b'), fn () => $guard->assertMatchesExpected('labels'));
        $this->fail('expected a violation');
    } catch (DatabaseSafetyViolation $e) {
        expect($e->getMessage())->toContain('UMA_EXPECTED_DATABASE=');
        $message = str_replace(chr(92), '/', $e->getMessage());
        expect($message)->toContain(str_replace(chr(92), '/', identityPath('b')));
        expect($e->getMessage())->not->toContain($guard->canonicalPath());
    }
});
