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
 * Decision 4 / O-3 (2026-12-17) safety-contract regression coverage.
 *
 * Every fixture lives under .scratch-uma/synthetic/ and is created per test as
 * a disposable simulated canonical file; database/database.sqlite is never
 * read, written, copied or hashed. Cases B1-1 .. B1-8 assert the unconditional
 * refusals that replaced the former operator override, plus the permitted
 * positive controls (B1-4 isolated scratch identity, B1-6 markerless Trainer).
 */

function safetyContractCommands(): array
{
    return ['migrate:fresh', 'migrate:refresh', 'migrate:reset', 'migrate:rollback', 'db:wipe'];
}

function safetyContractEnv(string $name, ?string $value): void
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

function safetyContractClearAgentMarkers(): void
{
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        safetyContractEnv($marker, null);
    }
}

function safetyContractClearSignals(): void
{
    foreach (['UMA_DATABASE_ROLE', 'UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'UMA_OPERATOR_ACKNOWLEDGED', 'UMA_EXPECTED_DATABASE'] as $name) {
        safetyContractEnv($name, null);
    }
}

function safetyContractExpectAllDestructiveRefused(DatabaseGuard $guard): void
{
    foreach (safetyContractCommands() as $command) {
        expect(fn () => $guard->assertCommandSafe($command, ['--database' => 'sqlite']))
            ->toThrow(DatabaseSafetyViolation::class);
    }
}

beforeEach(function () {
    $directory = base_path('.scratch-uma/synthetic');
    if (! is_dir($directory) && ! mkdir($directory, 0700, true) && ! is_dir($directory)) {
        throw new RuntimeException('Unable to create the safety-contract fixture directory.');
    }

    $scope = realpath($directory);
    $expectedScope = realpath(base_path()).DIRECTORY_SEPARATOR.'.scratch-uma'.DIRECTORY_SEPARATOR.'synthetic';
    if ($scope !== $expectedScope) {
        throw new RuntimeException('The safety-contract fixture directory is outside its disposable scope.');
    }

    $owned = $scope.DIRECTORY_SEPARATOR.'o3-contract-'.bin2hex(random_bytes(12));
    if (! mkdir($owned, 0700)) {
        throw new RuntimeException('Unable to allocate a disposable safety-contract fixture directory.');
    }

    $this->contractFixtureDirectory = $owned;
    $this->contractCanonical = $owned.DIRECTORY_SEPARATOR.'canonical.sqlite';
    $this->contractScratchA = $owned.DIRECTORY_SEPARATOR.'scratch-a.sqlite';
    $this->contractScratchB = $owned.DIRECTORY_SEPARATOR.'scratch-b.sqlite';
    touch($this->contractCanonical);
    touch($this->contractScratchA);
    touch($this->contractScratchB);

    Config::set('database-safety.canonical', $this->contractCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);
    Config::set('database-safety.destructive_commands', safetyContractCommands());
    Config::set('database.connections.sqlite.database', $this->contractCanonical);
    Config::set('database.connections.sqlite.url', null);

    safetyContractClearAgentMarkers();
    safetyContractClearSignals();
});

afterEach(function () {
    DB::purge('sqlite');

    $owned = $this->contractFixtureDirectory ?? null;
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

    safetyContractClearAgentMarkers();
    safetyContractClearSignals();
});

it('B1-1 refuses a marked agent connection and destructive command on simulated canonical', function (string $marker, string $source, string $value) {
    if ($source === 'server') {
        $_SERVER[$marker] = $value;
    } elseif ($source === 'environment') {
        $_ENV[$marker] = $value;
    } else {
        putenv($marker.'='.$value);
    }

    $agentGuard = app(AgentSessionGuard::class);
    $guard = app(DatabaseGuard::class);

    expect($agentGuard->isAgentSession())->toBeTrue();

    expect(fn () => $agentGuard->assertTargetAllowed(['driver' => 'sqlite', 'database' => $this->contractCanonical]))
        ->toThrow(DatabaseSafetyViolation::class);

    $connection = new SQLiteConnection(null, $this->contractCanonical, '', ['driver' => 'sqlite', 'database' => $this->contractCanonical]);
    expect(fn () => $agentGuard->onConnectionEstablished(new ConnectionEstablished($connection)))
        ->toThrow(DatabaseSafetyViolation::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    safetyContractExpectAllDestructiveRefused($guard);
})->with(function (): iterable {
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        foreach (['server', 'environment', 'process'] as $source) {
            yield "{$marker} {$source} session" => [$marker, $source, 'agent-session-01'];
            yield "{$marker} {$source} zero" => [$marker, $source, '0'];
        }
    }
});

it('B1-1 treats a marker in $_ENV as present when $_SERVER holds an empty string', function () {
    $_SERVER['CLAUDE_SESSION_ID'] = '';
    $_ENV['CLAUDE_SESSION_ID'] = 'agent-session-01';
    putenv('CLAUDE_SESSION_ID=');

    $agentGuard = app(AgentSessionGuard::class);
    $guard = app(DatabaseGuard::class);

    expect($agentGuard->isAgentSession())->toBeTrue();
    expect(fn () => $agentGuard->assertTargetAllowed(['driver' => 'sqlite', 'database' => $this->contractCanonical]))
        ->toThrow(DatabaseSafetyViolation::class);
    safetyContractExpectAllDestructiveRefused($guard);
});

it('B1-1 does not treat empty, false, null or absent markers as an agent marker', function (string $marker) {
    $_SERVER[$marker] = false;
    $_ENV[$marker] = '';

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeFalse();
    expect(fn () => $agentGuard->assertTargetAllowed(['driver' => 'sqlite', 'database' => $this->contractCanonical]))
        ->not->toThrow(DatabaseSafetyViolation::class);
})->with(['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID']);

it('B1-1 refuses a marked agent even when both former override signals are inherited', function (string $marker) {
    safetyContractEnv($marker, 'agent-session-01');
    safetyContractEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');
    safetyContractEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');

    $agentGuard = app(AgentSessionGuard::class);
    $guard = app(DatabaseGuard::class);

    expect($agentGuard->isAgentSession())->toBeTrue();
    expect(fn () => $agentGuard->assertTargetAllowed(['driver' => 'sqlite', 'database' => $this->contractCanonical]))
        ->toThrow(DatabaseSafetyViolation::class);
    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    safetyContractExpectAllDestructiveRefused($guard);
})->with(['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID']);

it('B1-2 refuses a marked agent with a misleading isolated role on simulated canonical', function (string $role) {
    safetyContractEnv('CLAUDE_SESSION_ID', 'agent-session-01');
    safetyContractEnv('UMA_DATABASE_ROLE', $role);

    $agentGuard = app(AgentSessionGuard::class);
    $guard = app(DatabaseGuard::class);

    expect($guard->role())->toBe($role);
    expect(fn () => $agentGuard->assertTargetAllowed(['driver' => 'sqlite', 'database' => $this->contractCanonical]))
        ->toThrow(DatabaseSafetyViolation::class);
    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    expect(fn () => $guard->assertIsolatedContext('o3 misleading role'))
        ->toThrow(DatabaseSafetyViolation::class);
    safetyContractExpectAllDestructiveRefused($guard);
})->with(['test', 'isolated']);

it('B1-3 refuses a markerless isolated role with both former signals on simulated canonical', function () {
    safetyContractEnv('UMA_DATABASE_ROLE', 'test');
    safetyContractEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');
    safetyContractEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    expect(fn () => $guard->assertIsolatedContext('o3 isolated with signals'))
        ->toThrow(DatabaseSafetyViolation::class);
    safetyContractExpectAllDestructiveRefused($guard);
});

it('B1-4 allows an isolated role whose expected identity matches disposable scratch A', function () {
    safetyContractEnv('UMA_DATABASE_ROLE', 'test');
    safetyContractEnv('UMA_EXPECTED_DATABASE', $this->contractScratchA);
    Config::set('database.connections.sqlite.database', $this->contractScratchA);

    $guard = app(DatabaseGuard::class);

    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeFalse();
    expect($guard->assertMatchesExpected('o3 positive control'))->toBeNull();
    expect(fn () => $guard->assertIsolatedContext('o3 positive control'))
        ->not->toThrow(DatabaseSafetyViolation::class);
});

it('B1-5 refuses when expected database A resolves to B', function () {
    safetyContractEnv('UMA_DATABASE_ROLE', 'test');
    safetyContractEnv('UMA_EXPECTED_DATABASE', $this->contractScratchA);
    Config::set('database.connections.sqlite.database', $this->contractScratchB);

    $guard = app(DatabaseGuard::class);

    expect(fn () => $guard->assertMatchesExpected('o3 identity mismatch'))
        ->toThrow(DatabaseSafetyViolation::class);
});

it('B1-6 allows markerless non-isolated ordinary Trainer use against simulated canonical', function () {
    $guard = app(DatabaseGuard::class);

    expect($guard->role())->toBeNull();
    expect($guard->isIsolatedRole())->toBeFalse();
    expect(app(AgentSessionGuard::class)->isAgentSession())->toBeFalse();
    expect(fn () => $guard->assertIsolatedContext('o3 trainer ordinary use'))
        ->not->toThrow(DatabaseSafetyViolation::class);
    expect(fn () => $guard->assertWriteSafe('o3 trainer ordinary use'))
        ->not->toThrow(DatabaseSafetyViolation::class);
});

it('B1-7 refuses every destructive command for a markerless operator with missing or wrong signals', function (?string $override, ?string $acknowledgement) {
    // The signals below are missing or invalid; either condition refuses
    // unconditionally. B1 stays 0/8 witnessed.
    if ($override !== null) {
        safetyContractEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', $override);
    }
    if ($acknowledgement !== null) {
        safetyContractEnv('UMA_OPERATOR_ACKNOWLEDGED', $acknowledgement);
    }

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    safetyContractExpectAllDestructiveRefused($guard);
})->with([
    'no signals' => [null, null],
    'override only' => ['true', null],
    'acknowledgement only' => [null, 'yes'],
    'invalid override' => ['no', 'yes'],
    'invalid acknowledgement' => ['true', 'no'],
    'zero acknowledgement' => ['true', '0'],
    'zero override' => ['0', 'yes'],
]);

it('B1-8 refuses every destructive command for a markerless operator holding both former valid signals', function () {
    // Markerless interactive simulation both formerly valid signals. Refuse all
    // five registered canonical destructive commands. If the supported
    // interactive condition cannot be exercised, record the case as unavailable
    // and unaccepted.
    // The former interactive escape hatch is retired, so both former valid
    // signals still refuse every destructive command against the canonical
    // target. B1 stays 0/8 witnessed; this refusal grants no operational credit.
    safetyContractEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');
    safetyContractEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    safetyContractExpectAllDestructiveRefused($guard);
});
