<?php

use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\AgentSessionGuard;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

/*
 * B02-C02-D safety-contract distinctions (Decision 4 / O-3, 2026-12-17).
 *
 * The owner directive requires that evidence distinguishes these layers:
 *   (1) policy-level permission         — guard decision over signals, no target opened
 *   (2) simulated target identity       — expected-vs-resolved path comparison
 *   (3) actual connection establishment — ConnectionEstablished / assertTargetAllowed
 *   (4) operational write/read-back     — ONLY guard-level permission; no real write here
 *   (5) cached connection reuse         — purge and reconnect (DatabaseIdentityControlsTest)
 *   (6) runtime connection switching    — post-boot config switch A -> B
 *   (7) markerless interactive simulation — B1-8 refusal of all five commands
 *
 * Every fixture is an empty disposable file under .scratch-uma/synthetic/; the
 * genuine database/database.sqlite is never configured, opened or hashed. Layer
 * (4) is a guard-level permission assertion only: no write or read-back is
 * performed and no operational credit is awarded (B1 stays 0/8 witnessed until
 * a separately witnessed run).
 */

function distinctionCommands(): array
{
    return ['migrate:fresh', 'migrate:refresh', 'migrate:reset', 'migrate:rollback', 'db:wipe'];
}

function distinctionEnv(string $name, ?string $value): void
{
    if ($value === null) {
        putenv($name);
        unset($_ENV[$name], $_SERVER[$name]);

        return;
    }
    putenv("{$name}={$value}");
    $_ENV[$name] = $value;
    $_SERVER[$name] = $value;
}

function distinctionClear(): void
{
    foreach ([
        'CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID', 'UMA_DATABASE_ROLE',
        'UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'UMA_OPERATOR_ACKNOWLEDGED', 'UMA_EXPECTED_DATABASE',
    ] as $name) {
        distinctionEnv($name, null);
    }
}

function distinctionExpectAllRefused(DatabaseGuard $guard): void
{
    foreach (distinctionCommands() as $command) {
        expect(fn () => $guard->assertCommandSafe($command, ['--database' => 'sqlite']))
            ->toThrow(DatabaseSafetyViolation::class);
    }
}

beforeEach(function () {
    $directory = base_path('.scratch-uma/synthetic');
    if (! is_dir($directory) && ! mkdir($directory, 0700, true) && ! is_dir($directory)) {
        throw new RuntimeException('Unable to create the distinction fixture directory.');
    }
    $scope = realpath($directory);
    $expected = realpath(base_path()).DIRECTORY_SEPARATOR.'.scratch-uma'.DIRECTORY_SEPARATOR.'synthetic';
    if ($scope !== $expected) {
        throw new RuntimeException('The distinction fixture directory is outside its disposable scope.');
    }

    $owned = $scope.DIRECTORY_SEPARATOR.'o3-distinction-'.bin2hex(random_bytes(12));
    if (! mkdir($owned, 0700)) {
        throw new RuntimeException('Unable to allocate a disposable distinction fixture directory.');
    }

    $this->distinctionDirectory = $owned;
    $this->distinctionCanonical = $owned.DIRECTORY_SEPARATOR.'canonical.sqlite';
    $this->distinctionScratchA = $owned.DIRECTORY_SEPARATOR.'scratch-a.sqlite';
    $this->distinctionScratchB = $owned.DIRECTORY_SEPARATOR.'scratch-b.sqlite';
    touch($this->distinctionCanonical);
    touch($this->distinctionScratchA);
    touch($this->distinctionScratchB);

    Config::set('database-safety.canonical', $this->distinctionCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);
    Config::set('database-safety.destructive_commands', distinctionCommands());
    Config::set('database.connections.sqlite.database', $this->distinctionCanonical);
    Config::set('database.connections.sqlite.url', null);

    distinctionClear();
});

afterEach(function () {
    DB::purge('sqlite');

    $owned = $this->distinctionDirectory ?? null;
    if (is_string($owned) && realpath($owned) === $owned) {
        foreach (['canonical.sqlite', 'scratch-a.sqlite', 'scratch-b.sqlite'] as $name) {
            $file = $owned.DIRECTORY_SEPARATOR.$name;
            foreach ([$file, $file.'-journal', $file.'-wal', $file.'-shm'] as $item) {
                if (is_file($item) && ! is_link($item)) {
                    unlink($item);
                }
            }
        }
        rmdir($owned);
    }

    Config::set('database.connections.sqlite.database', ':memory:');
    RefreshDatabaseState::$inMemoryConnections = [];
    RefreshDatabaseState::$migrated = false;

    distinctionClear();
});

it('D1 policy-level permission refuses canonical destructive for every signal combination', function (?string $override, ?string $acknowledgement) {
    // Layer (1): policy-level decision only. No target is opened and no
    // connection is resolved; this is the decision function's own answer.
    if ($override !== null) {
        distinctionEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', $override);
    }
    if ($acknowledgement !== null) {
        distinctionEnv('UMA_OPERATOR_ACKNOWLEDGED', $acknowledgement);
    }

    $guard = app(DatabaseGuard::class);
    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    distinctionExpectAllRefused($guard);
})->with([
    'absent' => [null, null],
    'both former valid signals' => ['true', 'yes'],
    'override only' => ['true', null],
    'acknowledgement only' => [null, 'yes'],
]);

it('D2 simulated target identity refuses expected A resolved to B without opening anything', function () {
    // Layer (2): the expected-vs-resolved identity comparison, guard call only.
    distinctionEnv('UMA_DATABASE_ROLE', 'test');
    distinctionEnv('UMA_EXPECTED_DATABASE', $this->distinctionScratchA);
    Config::set('database.connections.sqlite.database', $this->distinctionScratchB);

    $guard = app(DatabaseGuard::class);

    expect(fn () => $guard->assertMatchesExpected('D2 identity mismatch'))
        ->toThrow(DatabaseSafetyViolation::class, 'does not match the identity it was started with');
    expect(fn () => $guard->assertExpectedDatabaseStill('D2 runtime switch'))
        ->toThrow(DatabaseSafetyViolation::class, 'after a runtime config switch');
});

it('D3 actual connection establishment refuses a marked agent against simulated canonical', function (string $marker) {
    // Layer (3): the connection boundary itself (assertTargetAllowed and the
    // ConnectionEstablished listener payload). The connector is never asked to
    // open the file: SQLiteConnection is constructed with a null PDO.
    distinctionEnv($marker, 'agent-session-01');

    $agentGuard = app(AgentSessionGuard::class);
    $configuration = ['driver' => 'sqlite', 'database' => $this->distinctionCanonical];

    expect(fn () => $agentGuard->assertTargetAllowed($configuration))
        ->toThrow(DatabaseSafetyViolation::class, 'cannot connect to the canonical development database');

    $connection = new SQLiteConnection(null, $this->distinctionCanonical, '', $configuration);
    expect(fn () => $agentGuard->onConnectionEstablished(new ConnectionEstablished($connection)))
        ->toThrow(DatabaseSafetyViolation::class, 'cannot connect to the canonical development database');
})->with(['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID']);

it('D4 operational write/read-back is only a guard-level permission assertion on scratch A', function () {
    // Layer (4): assertIsolatedContext passes for correct role + expected A.
    // No write and no read-back is executed; a witnessed operational run is
    // still required and B1 remains 0/8 witnessed.
    distinctionEnv('UMA_DATABASE_ROLE', 'test');
    distinctionEnv('UMA_EXPECTED_DATABASE', $this->distinctionScratchA);
    Config::set('database.connections.sqlite.database', $this->distinctionScratchA);

    $guard = app(DatabaseGuard::class);

    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeFalse();
    expect(fn () => $guard->assertIsolatedContext('D4 permission'))
        ->not->toThrow(DatabaseSafetyViolation::class);
    // No PDO write/read-back is performed here on purpose.
    expect(true)->toBeTrue();
});

it('D5 cached connection reuse and purge/reconnect distinctions live in DatabaseIdentityControlsTest', function () {
    // Layers (5) and (6) are covered by DatabaseIdentityControlsTest:
    //  - 'retains the cached connection and refreshes its PDO for the expected scratch database'
    //  - 'refuses reconnect to the wrong scratch database and clears the connection cache'
    //  - 'refuses a post-boot switch from expected scratch A to resolved scratch B'
    //  - 'refuses the switch even after an earlier check passed in the same process'
    // This focused test only asserts the guard-level purge-then-still-refuses path
    // without opening a connection (config only).
    distinctionEnv('UMA_DATABASE_ROLE', 'test');
    distinctionEnv('UMA_EXPECTED_DATABASE', $this->distinctionScratchA);
    Config::set('database.connections.sqlite.database', $this->distinctionScratchB);

    DB::purge('sqlite');

    $guard = app(DatabaseGuard::class);
    expect(fn () => $guard->assertExpectedDatabaseStill('D5 purge and switch'))
        ->toThrow(DatabaseSafetyViolation::class, 'after a runtime config switch');
    expect(fn () => $guard->assertMatchesExpected('D5 purge and switch'))
        ->toThrow(DatabaseSafetyViolation::class);
});

it('D7 markerless interactive simulation refuses all five commands (B1-8, unavailable and unaccepted)', function () {
    // Layer (7): markerless, no role, both formerly valid signals. Markerless
    // interactive simulation both formerly valid signals. Refuse all five
    // registered canonical destructive commands. If the supported interactive
    // condition cannot be exercised, record the case as unavailable and
    // unaccepted. No operational
    // credit: B1 stays 0/8 witnessed.
    distinctionEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');
    distinctionEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    distinctionExpectAllRefused($guard);
});
