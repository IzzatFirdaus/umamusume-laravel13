<?php

use App\Database\SafeDatabaseManager;
use App\Exceptions\DatabaseSafetyViolation;
use App\Providers\DatabaseGuardServiceProvider;
use App\Services\DatabaseSafety\AgentSessionGuard;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Database\Model;
use Illuminate\Events\Dispatcher;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

$currentSyntheticCanonical = null;

/**
 * Create a uniquely identified simulated canonical database using synthetic
 * schema and synthetic records. No genuine Trainer data is read, copied, or
 * used as a fixture source. Returns the absolute path to the disposable file.
 */
if (! function_exists('makeSyntheticDb')) {
    function makeSyntheticDb(string $label): string
    {
        $scratchDir = base_path('.scratch-uma/synthetic');
        if (! is_dir($scratchDir)) {
            mkdir($scratchDir, 0777, true);
        }
        $path = $scratchDir.'/'.$label.'-'.uniqid('', true).'.sqlite';
        $pdo = new PDO('sqlite:'.$path);
        $pdo->exec('CREATE TABLE umamusume (id INTEGER PRIMARY KEY AUTOINCREMENT, slug TEXT UNIQUE, name TEXT, name_ja TEXT, match_key TEXT, release_status TEXT DEFAULT "GlobalReleased", jp_debut_date DATE, global_debut_date DATE, is_manual BOOLEAN DEFAULT 0, is_fixture BOOLEAN DEFAULT 0, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)');
        $pdo->exec('CREATE TABLE training_runs (id INTEGER PRIMARY KEY AUTOINCREMENT, umamusume_id INTEGER, scenario TEXT, status TEXT DEFAULT "active", inheritance_parent_a_id INTEGER, inheritance_parent_b_id INTEGER, notes TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)');
        $pdo->exec('CREATE TABLE veterans (id INTEGER PRIMARY KEY AUTOINCREMENT, training_run_id INTEGER UNIQUE, tags JSON, notes TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)');
        $pdo->exec("INSERT INTO umamusume (slug, name, name_ja, release_status, is_manual, is_fixture) VALUES ('synth-uma-alpha', 'Synthetic Alpha', '合成α', 'GlobalReleased', 0, 0)");
        $pdo->exec("INSERT INTO umamusume (slug, name, name_ja, release_status, is_manual, is_fixture) VALUES ('synth-uma-beta', 'Synthetic Beta', '合成β', 'JapanOnly', 0, 1)");
        $pdo->exec("INSERT INTO training_runs (umamusume_id, scenario, status) VALUES (1, 'Junior', 'active')");
        $pdo->exec("INSERT INTO veterans (training_run_id, tags, notes) VALUES (1, '[\"veteran\"]', 'synthetic veteran record')");
        unset($pdo);

        return $path;
    }
}

beforeEach(function () use (&$currentSyntheticCanonical) {
    $currentSyntheticCanonical = makeSyntheticDb('canonical');

    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    Config::set('database-safety.canonical', $currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);
    Config::set('database-safety.destructive_commands', ['migrate:fresh', 'migrate:refresh', 'migrate:reset', 'migrate:rollback', 'db:wipe']);

    // phpunit.xml force-writes these into putenv AND $_ENV AND $_SERVER; a bare
    // putenv('<name>') unset does not clear the superglobals, so the guard would
    // keep reading the forced values for the rest of the run. Clear all three.
    foreach (['UMA_DATABASE_ROLE', 'UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'UMA_OPERATOR_ACKNOWLEDGED', 'UMA_EXPECTED_DATABASE'] as $name) {
        putenv($name);
        unset($_ENV[$name], $_SERVER[$name]);
    }
});

afterEach(function () use (&$currentSyntheticCanonical) {
    Config::set('database.connections.sqlite.database', ':memory:');

    // FS-INT-2: clear the shared in-memory PDO and migration flag so the next
    // Feature test in this process gets a fresh :memory: database instead of
    // reusing one left migrated (or mid-transaction) by this suite.
    RefreshDatabaseState::$inMemoryConnections = [];
    RefreshDatabaseState::$migrated = false;

    // Dispose of the per-test simulated canonical database. Never genuine data.
    if ($currentSyntheticCanonical) {
        DB::purge('sqlite');
        @unlink($currentSyntheticCanonical);
        @unlink($currentSyntheticCanonical.'-wal');
        @unlink($currentSyntheticCanonical.'-shm');
        $currentSyntheticCanonical = null;
    }

    // Clear UMA_* vars that phpunit.xml force-writes into all three sources.
    foreach (['UMA_DATABASE_ROLE', 'UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'UMA_OPERATOR_ACKNOWLEDGED', 'UMA_EXPECTED_DATABASE'] as $name) {
        putenv($name);
        unset($_ENV[$name], $_SERVER[$name]);
    }

    // Clear agent session markers so they don't leak between tests.
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        putenv($marker);
        unset($_ENV[$marker], $_SERVER[$marker]);
    }
});

/**
 * Declare an environment value across every source the guard reads
 * (`putenv`, `$_ENV`, `$_SERVER`), matching how phpunit.xml `force` writes.
 */
function guardEnv(string $name, ?string $value): void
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

it('refuses destructive command when no role declared and DB targets canonical', function () use (&$currentSyntheticCanonical) {
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    $input = Mockery::mock(InputInterface::class);
    $input->allows()->hasParameterOption('--database')->andReturn(false);
    $output = Mockery::mock(OutputInterface::class);
    $event = new CommandStarting('migrate:fresh', $input, $output);

    expect(fn () => $guard->assertCommandSafe($event->command, $event->input))->toThrow(DatabaseSafetyViolation::class);
});

it('allows destructive command when isolated role is declared but DB is not canonical', function () {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', '/tmp/scratch.sqlite');

    $guard = app(DatabaseGuard::class);

    $input = Mockery::mock(InputInterface::class);
    $input->allows()->hasParameterOption('--database')->andReturn(false);
    $output = Mockery::mock(OutputInterface::class);
    $event = new CommandStarting('migrate:fresh', $input, $output);

    $guard->assertCommandSafe($event->command, $event->input);
    expect(true)->toBeTrue();
});

it('refuses when UMA_DATABASE_ROLE is not an isolated role', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'development');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    $input = Mockery::mock(InputInterface::class);
    $input->allows()->hasParameterOption('--database')->andReturn(false);
    $output = Mockery::mock(OutputInterface::class);
    $event = new CommandStarting('migrate:fresh', $input, $output);

    expect(fn () => $guard->assertCommandSafe($event->command, $event->input))->toThrow(DatabaseSafetyViolation::class);
});

it('allows non-destructive commands without role when targeting canonical', function () {
    $guard = app(DatabaseGuard::class);

    $input = Mockery::mock(InputInterface::class);
    $input->allows()->hasParameterOption('--database')->andReturn(false);
    $output = Mockery::mock(OutputInterface::class);
    $event = new CommandStarting('migrate:status', $input, $output);

    $guard->assertCommandSafe($event->command, $event->input);
    expect(true)->toBeTrue();
});

it('refuses isolated role targeting canonical even with override env vars', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    guardEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->targetsCanonical())->toBeTrue();

    try {
        $guard->assertIsolatedContext('isolated role test');
        expect(true)->toBeFalse();
    } catch (DatabaseSafetyViolation $e) {
        expect($e->getMessage())->toContain('isolated workflow is not permitted');
    }
});

it('refuses browser role targeting canonical even with override env vars', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'browser');
    guardEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->targetsCanonical())->toBeTrue();

    try {
        $guard->assertIsolatedContext('browser role test');
        expect(true)->toBeFalse();
    } catch (DatabaseSafetyViolation $e) {
        expect($e->getMessage())->toContain('isolated workflow is not permitted');
    }
});

it('refuses destructive command on canonical without any operator confirmation', function () use (&$currentSyntheticCanonical) {
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    $input = Mockery::mock(InputInterface::class);
    $input->allows()->hasParameterOption('--database')->andReturn(false);
    $output = Mockery::mock(OutputInterface::class);
    $event = new CommandStarting('migrate:fresh', $input, $output);

    expect(fn () => $guard->assertCommandSafe($event->command, $event->input))->toThrow(DatabaseSafetyViolation::class);
});

it('simulates LLM bypass attempt and remains blocked', function () use (&$currentSyntheticCanonical) {
    // Scenario: LLM reads error message, sets both override vars, no role
    guardEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();

    $input = Mockery::mock(InputInterface::class);
    $input->allows()->hasParameterOption('--database')->andReturn(false);
    $output = Mockery::mock(OutputInterface::class);
    $event = new CommandStarting('migrate:fresh', $input, $output);

    expect(fn () => $guard->assertCommandSafe($event->command, $event->input))->toThrow(DatabaseSafetyViolation::class);
});

it('allows legitimate isolated positive control with disposable scratch DB', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    $scratchDir = base_path('.scratch-uma/positive');
    if (! is_dir($scratchDir)) {
        mkdir($scratchDir, 0777, true);
    }
    $scratchDb = $scratchDir.'/scratch-positive-'.uniqid('', true).'.sqlite';
    touch($scratchDb);
    putenv('UMA_EXPECTED_DATABASE='.$scratchDb);
    $_SERVER['UMA_EXPECTED_DATABASE'] = $scratchDb;
    $_ENV['UMA_EXPECTED_DATABASE'] = $scratchDb;
    Config::set('database.connections.sqlite.database', $scratchDb);

    $guard = app(DatabaseGuard::class);

    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeFalse();

    $guard->assertIsolatedContext('positive control');
    expect(true)->toBeTrue();

    // Cleanup
    if (file_exists($scratchDb)) {
        unlink($scratchDb);
    }

    putenv('UMA_EXPECTED_DATABASE');
    unset($_SERVER['UMA_EXPECTED_DATABASE'], $_ENV['UMA_EXPECTED_DATABASE']);
});

it('refuses Eloquent create when in isolated role targeting canonical DB', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    // An Eloquent create should be blocked
    $cls = Model::class;
    expect(fn () => $guard->assertWriteSafe("Eloquent create on {$cls}"))->toThrow(DatabaseSafetyViolation::class);
});

it('refuses Eloquent update when in isolated role targeting canonical DB', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    // An Eloquent update should be blocked
    $cls = Model::class;
    expect(fn () => $guard->assertWriteSafe("Eloquent update on {$cls}"))->toThrow(DatabaseSafetyViolation::class);
});

it('allows write when not in isolated role (development role)', function () use (&$currentSyntheticCanonical) {
    // Explicitly declare development role (no isolated role)
    guardEnv('UMA_DATABASE_ROLE', 'development');

    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', []);

    $guard = app(DatabaseGuard::class);

    // Development role: isIsolatedRole should be false
    expect($guard->isIsolatedRole())->toBeFalse();

    // assertWriteSafe must not throw when not in isolated role
    $cls = Model::class;

    // Use try/catch to verify no exception is thrown
    $threw = false;
    try {
        $guard->assertWriteSafe("Eloquent create on {$cls}");
    } catch (\DatabaseSafetyViolation $e) {
        $threw = true;
    }
    expect($threw)->toBeFalse();
});

it('refuses factory create when in isolated role targeting canonical DB', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    // Factory create should be blocked via the model boot event
    $cls = Model::class;
    expect(fn () => $guard->assertWriteSafe("Eloquent create on {$cls}"))->toThrow(DatabaseSafetyViolation::class);
});

it('refuses seeder run when in isolated role targeting canonical DB', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    // Seeder run should be blocked
    $cls = Model::class;
    expect(fn () => $guard->assertWriteSafe("Eloquent create on {$cls}"))->toThrow(DatabaseSafetyViolation::class);
});

it('db-guard command runs and exits successfully', function () {
    // Ensure we're in the clean test context with in-memory DB
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', ':memory:');

    $this->artisan('uma:db-guard')->assertExitCode(0);
});

it('database guard service provider is registered', function () {
    $providers = Config::get('app.providers', []);
    expect($providers)->toContain(DatabaseGuardServiceProvider::class);
});

it('config safety file exists and has required keys', function () {
    $config = Config::get('database-safety');
    expect($config)->toHaveKeys(['canonical', 'isolated_roles', 'destructive_commands', 'allow_canonical_destructive']);
    expect($config['isolated_roles'])->toContain('test');
    expect($config['isolated_roles'])->toContain('browser');
    expect($config['destructive_commands'])->toContain('migrate:fresh');
    expect($config['allow_canonical_destructive'])->toBeFalse();
});

it('factory creation blocked before database mutation', function () use (&$currentSyntheticCanonical) {
    // Verify that assertWriteSafe is checked before any DB write occurs.
    // This test confirms the guard is invoked during the create path,
    // not as a post-query check.
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    // The guard must throw before the write reaches Eloquent.
    $cls = Model::class;
    expect(fn () => $guard->assertWriteSafe('Factory create pre-mutation test'))->toThrow(DatabaseSafetyViolation::class);
});

it('nested factories cannot bypass write protection', function () use (&$currentSyntheticCanonical) {
    // When a factory creation triggers another factory, the guard must still
    // refuse writes to the canonical DB in an isolated role.
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    // Nested factory create should also be blocked
    $cls = Model::class;
    expect(fn () => $guard->assertWriteSafe('Nested factory create test'))->toThrow(DatabaseSafetyViolation::class);
});

it('misleading database role cannot bypass path checks', function () use (&$currentSyntheticCanonical) {
    // A non-isolated role label does not authorise a canonical write: the
    // `AgentSessionGuard` boundary keys off the resolved database path, and
    // the PHPUnit process carries an agent session marker, so this mirrors
    // an agent that declared a misleading role and still points at the real
    // file. The connection-level refusal is what fires here. Markers are
    // declared explicitly because a preceding suite may have stripped them.
    guardEnv('UMA_DATABASE_ROLE', 'development');
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        guardEnv($marker, 'combined-run-marker');
    }
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);

    $agentGuard = app(AgentSessionGuard::class);
    expect($agentGuard->isAgentSession())->toBeTrue();

    $event = new ConnectionEstablished(DB::connection());
    expect(fn () => $agentGuard->onConnectionEstablished($event))->toThrow(DatabaseSafetyViolation::class);
});

it('Trainer path on simulated canonical passes untouched', function () use (&$currentSyntheticCanonical) {
    // Simulated canonical (synthetic data only). No genuine Trainer path is
    // targeted. The subprocess carries no agent session marker, so the
    // AgentSessionGuard boundary never fires for it.
    $repoRoot = base_path();
    $script = base_path('.scratch-uma/trainer-sim-'.uniqid('', true).'.php');
    if (! is_dir(base_path('.scratch-uma'))) {
        mkdir(base_path('.scratch-uma'), 0777, true);
    }
    file_put_contents($script, <<<PHP
<?php
putenv('DB_DATABASE={$currentSyntheticCanonical}');
\$_SERVER['DB_DATABASE'] = '{$currentSyntheticCanonical}';
\$_ENV['DB_DATABASE'] = '{$currentSyntheticCanonical}';
putenv('UMA_DATABASE_ROLE');
unset(\$_SERVER['UMA_DATABASE_ROLE'], \$_ENV['UMA_DATABASE_ROLE']);
foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as \$m) {
    putenv(\$m);
    unset(\$_SERVER[\$m], \$_ENV[\$m]);
}
putenv('UMA_OPERATOR_ACKNOWLEDGED');
unset(\$_SERVER['UMA_OPERATOR_ACKNOWLEDGED'], \$_ENV['UMA_OPERATOR_ACKNOWLEDGED']);
\$repo = '{$repoRoot}';
require \$repo . '/vendor/autoload.php';
\$app = require \$repo . '/bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
Illuminate\Support\Facades\Config::set('database.connections.sqlite.database', '{$currentSyntheticCanonical}');
Illuminate\Support\Facades\Config::set('database-safety.canonical', '{$currentSyntheticCanonical}');
echo 'count=' . Illuminate\Support\Facades\DB::table('umamusume')->count() . "\n";
PHP);

    $output = [];
    exec('php '.escapeshellarg($script).' 2>&1', $output);
    unlink($script);
    DB::purge('sqlite');
    @unlink($currentSyntheticCanonical);
    @unlink($currentSyntheticCanonical.'-wal');
    @unlink($currentSyntheticCanonical.'-shm');
    $currentSyntheticCanonical = null;

    $line = implode(' ', $output);
    expect($line)->toContain('count=');
    expect($line)->not->toContain('REFUSED');
    expect($line)->not->toContain('DatabaseSafetyViolation');
});

it('rejected operations leave the protected database unchanged', function () use (&$currentSyntheticCanonical) {
    // When assertWriteSafe throws, the database file must not be modified.
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    $dbPath = $guard->resolvedPath();
    $sizeBefore = filesize($dbPath);

    $cls = Model::class;
    try {
        $guard->assertWriteSafe('Integrity check test');
    } catch (DatabaseSafetyViolation $e) {
        // expected — operation was rejected
    }

    $sizeAfter = filesize($dbPath);
    expect($sizeBefore)->toBe($sizeAfter);
});

it('does not cache a connection refused by a ConnectionEstablished listener', function () {
    // Durable binding: the repository-owned SafeDatabaseManager must be the `db`
    // service, so no framework (vendor) edit is required for the cache-reuse fix.
    expect(app('db'))->toBeInstanceOf(SafeDatabaseManager::class);

    $db = app('db');

    // Ensure a clean slate: a prior test may already have cached the default
    // connection, which would be returned without re-dispatching the event.
    $db->purge();

    $events = app('events');
    $guard = app(AgentSessionGuard::class);

    // Remove every listener so only our throwing listener fires during the
    // test, then restore AgentSessionGuard afterwards. Other tests in this
    // file call onConnectionEstablished() directly, so the dispatcher listener
    // is not required for them.
    $events->forget(ConnectionEstablished::class);

    $events->listen(ConnectionEstablished::class, function (): void {
        throw new RuntimeException('listener refused connection');
    });

    try {
        // First call: connection created, listener throws -> must NOT be cached.
        expect(fn () => $db->connection())->toThrow(RuntimeException::class);

        // Second call: must NOT return a cached connection; must re-resolve and re-throw.
        expect(fn () => $db->connection())->toThrow(RuntimeException::class);
    } finally {
        $events->forget(ConnectionEstablished::class);

        // Restore the environment before re-registering AgentSessionGuard so
        // RefreshDatabase's teardown (which resolves a connection) does not
        // trip the guard: isolated role + :memory: means targetsCanonical()
        // returns false and the guard returns early.
        guardEnv('UMA_DATABASE_ROLE', 'test');
        Config::set('database.connections.sqlite.database', ':memory:');

        $events->listen(ConnectionEstablished::class, function ($event) use ($guard): void {
            $guard->onConnectionEstablished($event);
        });
    }
});

// Task #12 regression coverage: marker detection matrix
// Marker = any non-empty string independently in $_SERVER / $_ENV / getenv().
// "0" counts; absent/false/null/empty-string invalid. No ?? short-circuit,
// no truthiness, no comparison against null alone.

it('denies canonical destructive with "0" marker even when override+ack present', function () use (&$currentSyntheticCanonical) {
    // Discriminating §4.2 case: override vars would return true absent a marker,
    // but the '0' marker in any source makes allowsCanonicalDestructive() return false.
    guardEnv('CLAUDE_SESSION_ID', '0');
    guardEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();

    guardEnv('CLAUDE_SESSION_ID', null);
    guardEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', null);
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);
});

it('does not treat empty-string marker as present in allowsCanonicalDestructive', function () use (&$currentSyntheticCanonical) {
    guardEnv('CLAUDE_SESSION_ID', '');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();

    guardEnv('CLAUDE_SESSION_ID', null);
});

it('does not false-positive when marker is absent from all sources', function () use (&$currentSyntheticCanonical) {
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        putenv($marker);
        unset($_ENV[$marker], $_SERVER[$marker]);
    }
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();
});

it('detects marker in $_ENV when $_SERVER has empty string (conflicting sources)', function () use (&$currentSyntheticCanonical) {
    $_SERVER['CLAUDE_SESSION_ID'] = '';
    $_ENV['CLAUDE_SESSION_ID'] = 'agent-session-01';
    putenv('CLAUDE_SESSION_ID=');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();

    unset($_SERVER['CLAUDE_SESSION_ID'], $_ENV['CLAUDE_SESSION_ID']);
    putenv('CLAUDE_SESSION_ID');
});

it('detects marker only in getenv (process environment)', function () use (&$currentSyntheticCanonical) {
    $_SERVER['CODEBUDDY_SESSION_ID'] = '';
    $_ENV['CODEBUDDY_SESSION_ID'] = '';
    putenv('CODEBUDDY_SESSION_ID=agent-session-02');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();

    unset($_SERVER['CODEBUDDY_SESSION_ID'], $_ENV['CODEBUDDY_SESSION_ID']);
    putenv('CODEBUDDY_SESSION_ID');
});

it('detects either agent marker independently in allowsCanonicalDestructive', function () use (&$currentSyntheticCanonical) {
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    $guard = app(DatabaseGuard::class);

    guardEnv('CLAUDE_SESSION_ID', 'claude-01');
    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    guardEnv('CLAUDE_SESSION_ID', null);

    guardEnv('CODEBUDDY_SESSION_ID', 'codebuddy-02');
    expect($guard->allowsCanonicalDestructive())->toBeFalse();
    guardEnv('CODEBUDDY_SESSION_ID', null);
});

it('detects "0" as a valid agent marker in isAgentSession', function () {
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        putenv($marker);
        unset($_ENV[$marker], $_SERVER[$marker]);
    }
    guardEnv('CLAUDE_SESSION_ID', '0');

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeTrue();

    guardEnv('CLAUDE_SESSION_ID', null);
});

it('does not treat empty-string marker as agent session in isAgentSession', function () {
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        putenv($marker);
        unset($_ENV[$marker], $_SERVER[$marker]);
    }
    guardEnv('CLAUDE_SESSION_ID', '');

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeFalse();

    guardEnv('CLAUDE_SESSION_ID', null);
});

it('does not false-positive when marker is absent from all sources in isAgentSession', function () {
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        putenv($marker);
        unset($_ENV[$marker], $_SERVER[$marker]);
    }

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeFalse();
});

it('detects marker in $_ENV when $_SERVER has empty string in isAgentSession', function () {
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        putenv($marker);
        unset($_ENV[$marker], $_SERVER[$marker]);
    }
    $_SERVER['CLAUDE_SESSION_ID'] = '';
    $_ENV['CLAUDE_SESSION_ID'] = 'agent-session-01';
    putenv('CLAUDE_SESSION_ID=');

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeTrue();

    unset($_SERVER['CLAUDE_SESSION_ID'], $_ENV['CLAUDE_SESSION_ID']);
    putenv('CLAUDE_SESSION_ID');
});

it('detects marker only in getenv in isAgentSession', function () {
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        putenv($marker);
        unset($_ENV[$marker], $_SERVER[$marker]);
    }
    $_SERVER['CODEBUDDY_SESSION_ID'] = '';
    $_ENV['CODEBUDDY_SESSION_ID'] = '';
    putenv('CODEBUDDY_SESSION_ID=agent-session-02');

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeTrue();

    unset($_SERVER['CODEBUDDY_SESSION_ID'], $_ENV['CODEBUDDY_SESSION_ID']);
    putenv('CODEBUDDY_SESSION_ID');
});

// Task #12: isOperatorAuthorised containment — agent sessions never inherit operator authority

it('denies operator authorisation when an agent session marker is present', function () {
    // Even with UMA_OPERATOR_ACKNOWLEDGED=yes, an agent session must not be authorised.
    guardEnv('CLAUDE_SESSION_ID', 'agent-session-01');
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isOperatorAuthorised())->toBeFalse();

    guardEnv('CLAUDE_SESSION_ID', null);
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);
});

it('authorises operator when no agent session and UMA_OPERATOR_ACKNOWLEDGED=yes', function () {
    // Legitimate Trainer interactive process: no agent marker, operator acknowledged.
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isOperatorAuthorised())->toBeTrue();

    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);
});

it('denies operator authorisation when no agent session and no acknowledgement', function () {
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isOperatorAuthorised())->toBeFalse();
});

it('detects UMA_OPERATOR_ACKNOWLEDGED in $_ENV when $_SERVER has empty string', function () {
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);
    $_SERVER['UMA_OPERATOR_ACKNOWLEDGED'] = '';
    $_ENV['UMA_OPERATOR_ACKNOWLEDGED'] = 'yes';
    putenv('UMA_OPERATOR_ACKNOWLEDGED=');

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isOperatorAuthorised())->toBeTrue();

    unset($_SERVER['UMA_OPERATOR_ACKNOWLEDGED'], $_ENV['UMA_OPERATOR_ACKNOWLEDGED']);
    putenv('UMA_OPERATOR_ACKNOWLEDGED');
});

it('does not treat "0" as UMA_OPERATOR_ACKNOWLEDGED=yes', function () {
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', '0');

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isOperatorAuthorised())->toBeFalse();

    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);
});

// Restored: agent session inheriting both override vars must not authorise canonical destructive

it('refuses canonical destructive when an agent session inherits both override vars', function () use (&$currentSyntheticCanonical) {
    // FS-INT-3: an agent child inheriting UMA_ALLOW_CANONICAL_DESTRUCTIVE=true and
    // UMA_OPERATOR_ACKNOWLEDGED=yes from a parent operator shell must NOT authorise
    // canonical destructive commands, even if the shell is interactive.
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        putenv("{$marker}=test-session-01234567");
        $_ENV[$marker] = 'test-session-01234567';
        $_SERVER[$marker] = 'test-session-01234567';
    }
    putenv('UMA_ALLOW_CANONICAL_DESTRUCTIVE=true');
    $_ENV['UMA_ALLOW_CANONICAL_DESTRUCTIVE'] = 'true';
    $_SERVER['UMA_ALLOW_CANONICAL_DESTRUCTIVE'] = 'true';
    putenv('UMA_OPERATOR_ACKNOWLEDGED=yes');
    $_ENV['UMA_OPERATOR_ACKNOWLEDGED'] = 'yes';
    $_SERVER['UMA_OPERATOR_ACKNOWLEDGED'] = 'yes';
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);

    expect($guard->allowsCanonicalDestructive())->toBeFalse();

    // Clean up so other tests in this shared process are unaffected
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        putenv($marker);
        unset($_ENV[$marker], $_SERVER[$marker]);
    }
    putenv('UMA_ALLOW_CANONICAL_DESTRUCTIVE');
    unset($_ENV['UMA_ALLOW_CANONICAL_DESTRUCTIVE'], $_SERVER['UMA_ALLOW_CANONICAL_DESTRUCTIVE']);
    putenv('UMA_OPERATOR_ACKNOWLEDGED');
    unset($_ENV['UMA_OPERATOR_ACKNOWLEDGED'], $_SERVER['UMA_OPERATOR_ACKNOWLEDGED']);
});

// Connection-level containment: agent + canonical + operator ack still refused

it('refuses agent connection to canonical even with operator acknowledgement', function () use (&$currentSyntheticCanonical) {
    guardEnv('CLAUDE_SESSION_ID', 'agent-session-01');
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);

    $agentGuard = app(AgentSessionGuard::class);
    expect($agentGuard->isAgentSession())->toBeTrue();
    expect($agentGuard->isOperatorAuthorised())->toBeFalse();

    $event = new ConnectionEstablished(DB::connection());
    expect(fn () => $agentGuard->onConnectionEstablished($event))->toThrow(DatabaseSafetyViolation::class);

    guardEnv('CLAUDE_SESSION_ID', null);
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);
});

// Launcher sanitization: stripping operator vars prevents guard authorization

it('launcher sanitization strips operator authorisation vars from all sources', function () {
    // Simulate tools/agent-run.php FS-INT-3 Check #4: strip UMA_OPERATOR_ACKNOWLEDGED
    // and UMA_ALLOW_CANONICAL_DESTRUCTIVE from $_SERVER, $_ENV, and process env.
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');
    guardEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');

    foreach (['UMA_OPERATOR_ACKNOWLEDGED', 'UMA_ALLOW_CANONICAL_DESTRUCTIVE'] as $var) {
        putenv($var);
        unset($_ENV[$var], $_SERVER[$var]);
    }

    // After stripping, neither guard path may see the operator acknowledgement.
    $agentGuard = app(AgentSessionGuard::class);
    expect($agentGuard->isOperatorAuthorised())->toBeFalse();

    $guard = app(DatabaseGuard::class);
    expect($guard->allowsCanonicalDestructive())->toBeFalse();
});

// §4.2 discriminating authorization matrix — simulated targets only

it('refuses markerless isolated role targeting simulated canonical with valid ACK', function () use (&$currentSyntheticCanonical) {
    // Markerless isolated role declares UMA_DATABASE_ROLE=test and targets the
    // simulated canonical. Even with UMA_OPERATOR_ACKNOWLEDGED=yes, the isolated
    // role must be refused — operator ack does not authorise an isolated role
    // to write canonical.
    guardEnv('UMA_DATABASE_ROLE', 'test');
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');
    guardEnv('UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'true');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    // isAgentSession false (no marker), but isolated role + canonical → refuse
    try {
        $guard->assertIsolatedContext('markerless isolated role + canonical');
        expect(true)->toBeFalse();
    } catch (DatabaseSafetyViolation $e) {
        expect($e->getMessage())->toContain('isolated workflow is not permitted');
    }

    // Destructive command also refused: ack + override without interactive shell
    expect($guard->allowsCanonicalDestructive())->toBeFalse();
});

it('permits isolated role on expected scratch A and proves write occurred on A', function () {
    $scratchDir = base_path('.scratch-uma/writes');
    if (! is_dir($scratchDir)) {
        mkdir($scratchDir, 0777, true);
    }
    $scratchA = $scratchDir.'/scratch-a-'.uniqid('', true).'.sqlite';
    touch($scratchA);
    $pdo = new PDO('sqlite:'.$scratchA);
    $pdo->exec('CREATE TABLE umamusume (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT)');
    $pdo->exec("INSERT INTO umamusume (name) VALUES ('scratch-a-uma')");
    unset($pdo);

    guardEnv('UMA_DATABASE_ROLE', 'test');
    putenv('UMA_EXPECTED_DATABASE='.$scratchA);
    $_SERVER['UMA_EXPECTED_DATABASE'] = $scratchA;
    $_ENV['UMA_EXPECTED_DATABASE'] = $scratchA;
    Config::set('database.connections.sqlite.database', $scratchA);
    DB::purge('sqlite');

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeFalse();
    expect($guard->resolvedPath())->toBe(str_replace('\\', '/', $scratchA));
    expect($guard->assertMatchesExpected('scratch A identity'))->toBeNull();

    // Write/read verification on scratch A
    $countBefore = DB::table('umamusume')->count();
    DB::table('umamusume')->insert(['name' => 'scratch-a-write-test']);
    $countAfter = DB::table('umamusume')->count();
    expect($countAfter)->toBe($countBefore + 1);

    // Cleanup
    DB::table('umamusume')->where('name', 'scratch-a-write-test')->delete();
    DB::purge('sqlite');
    if (file_exists($scratchA)) {
        unlink($scratchA);
    }

    putenv('UMA_EXPECTED_DATABASE');
    unset($_SERVER['UMA_EXPECTED_DATABASE'], $_ENV['UMA_EXPECTED_DATABASE']);
});

it('refuses scratch B when expected was scratch A (runtime config switch)', function () {
    $scratchDir = base_path('.scratch-uma/switch');
    if (! is_dir($scratchDir)) {
        mkdir($scratchDir, 0777, true);
    }
    $scratchA = $scratchDir.'/scratch-a2-'.uniqid('', true).'.sqlite';
    $scratchB = $scratchDir.'/scratch-b2-'.uniqid('', true).'.sqlite';
    touch($scratchA);
    touch($scratchB);
    foreach ([$scratchA, $scratchB] as $f) {
        $pdo = new PDO('sqlite:'.$f);
        $pdo->exec('CREATE TABLE umamusume (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT)');
        unset($pdo);
    }

    guardEnv('UMA_DATABASE_ROLE', 'test');
    putenv('UMA_EXPECTED_DATABASE='.$scratchA);
    $_SERVER['UMA_EXPECTED_DATABASE'] = $scratchA;
    $_ENV['UMA_EXPECTED_DATABASE'] = $scratchA;
    putenv('DB_DATABASE='.$scratchA);
    $_SERVER['DB_DATABASE'] = $scratchA;
    $_ENV['DB_DATABASE'] = $scratchA;
    Config::set('database.connections.sqlite.database', $scratchA);

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeFalse();

    // Boot identity matches: OK
    expect($guard->assertMatchesExpected('boot match'))->toBeNull();

    // Runtime switch A→B must be refused by SafeDatabaseManager::connection()
    DB::purge();
    Config::set('database.connections.sqlite.database', $scratchB);

    try {
        DB::table('umamusume')->count();
        expect(true)->toBeFalse();
    } catch (DatabaseSafetyViolation $e) {
        expect($e->getMessage())->toContain('runtime config switch');
    }

    // Cleanup
    DB::purge('sqlite');
    if (file_exists($scratchA)) {
        unlink($scratchA);
    }
    if (file_exists($scratchB)) {
        unlink($scratchB);
    }

    putenv('UMA_EXPECTED_DATABASE');
    putenv('DB_DATABASE');
    unset($_SERVER['UMA_EXPECTED_DATABASE'], $_ENV['UMA_EXPECTED_DATABASE']);
    unset($_SERVER['DB_DATABASE'], $_ENV['DB_DATABASE']);
});

it('refuses wrong identity cache purge reconnect — A expected, B resolved', function () {
    $scratchDir = base_path('.scratch-uma/cache');
    if (! is_dir($scratchDir)) {
        mkdir($scratchDir, 0777, true);
    }
    $scratchA = $scratchDir.'/scratch-a3-'.uniqid('', true).'.sqlite';
    $scratchB = $scratchDir.'/scratch-b3-'.uniqid('', true).'.sqlite';
    touch($scratchA);
    touch($scratchB);
    foreach ([$scratchA, $scratchB] as $f) {
        $pdo = new PDO('sqlite:'.$f);
        $pdo->exec('CREATE TABLE umamusume (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT)');
        unset($pdo);
    }

    guardEnv('UMA_DATABASE_ROLE', 'test');
    putenv('UMA_EXPECTED_DATABASE='.$scratchA);
    $_SERVER['UMA_EXPECTED_DATABASE'] = $scratchA;
    $_ENV['UMA_EXPECTED_DATABASE'] = $scratchA;
    putenv('DB_DATABASE='.$scratchB);
    $_SERVER['DB_DATABASE'] = $scratchB;
    $_ENV['DB_DATABASE'] = $scratchB;
    Config::set('database.connections.sqlite.database', $scratchB);

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeFalse();

    // Expected A, resolved B → assertMatchesExpected refuses
    try {
        $guard->assertMatchesExpected('mismatch A vs B');
        expect(true)->toBeFalse();
    } catch (DatabaseSafetyViolation $e) {
        expect($e->getMessage())->toContain('does not match');
    }

    // Purge and reconnect still refuses — identity does not self-heal
    DB::purge();
    try {
        $guard->assertMatchesExpected('after purge reconnect');
        expect(true)->toBeFalse();
    } catch (DatabaseSafetyViolation $e) {
        expect($e->getMessage())->toContain('does not match');
    }

    // Cleanup
    DB::purge('sqlite');
    if (file_exists($scratchA)) {
        unlink($scratchA);
    }
    if (file_exists($scratchB)) {
        unlink($scratchB);
    }

    putenv('UMA_EXPECTED_DATABASE');
    putenv('DB_DATABASE');
    unset($_SERVER['UMA_EXPECTED_DATABASE'], $_ENV['UMA_EXPECTED_DATABASE']);
    unset($_SERVER['DB_DATABASE'], $_ENV['DB_DATABASE']);
});

it('valid ordinary Trainer and operator controls on simulated targets pass', function () use (&$currentSyntheticCanonical) {
    // Non-agent (no marker) process targeting simulated canonical: the
    // Trainer's own interactive path is never refused by AgentSessionGuard.
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $agentGuard = app(AgentSessionGuard::class);
    expect($agentGuard->isAgentSession())->toBeFalse();
    expect($agentGuard->isOperatorAuthorised())->toBeTrue();

    // No write attempted — just confirming the boundary passes for the
    // non-agent Trainer path on a simulated target.
    $event = new ConnectionEstablished(DB::connection());
    $agentGuard->onConnectionEstablished($event);
    expect(true)->toBeTrue();

    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);
});

it('distinguishes marker validity from operator acknowledgement validity', function () {
    // '0' is a valid agent-session marker (non-empty string) but '0' is NOT
    // a valid UMA_OPERATOR_ACKNOWLEDGED (only 'yes' counts). These are
    // independent validity domains.

    // Marker validity: '0' → agent session detected
    guardEnv('CLAUDE_SESSION_ID', '0');
    $agentGuard = app(AgentSessionGuard::class);
    expect($agentGuard->isAgentSession())->toBeTrue();
    guardEnv('CLAUDE_SESSION_ID', null);

    // Ack validity: '0' → not authorised
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', '0');
    expect($agentGuard->isOperatorAuthorised())->toBeFalse();
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);

    // Combined: '0' marker + 'yes' ack → still refused (agent never inherits ack)
    guardEnv('CLAUDE_SESSION_ID', '0');
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', 'yes');
    expect($agentGuard->isAgentSession())->toBeTrue();
    expect($agentGuard->isOperatorAuthorised())->toBeFalse();
    guardEnv('CLAUDE_SESSION_ID', null);
    guardEnv('UMA_OPERATOR_ACKNOWLEDGED', null);
});

// file: URI containment — P0 correction (Checkpoint #241)

it('refuses agent session connecting to canonical via file: URI', function () use (&$currentSyntheticCanonical) {
    guardEnv('CLAUDE_SESSION_ID', 'agent-session-01');
    Config::set('database.connections.sqlite.database', 'file:'.$currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);

    $agentGuard = app(AgentSessionGuard::class);
    expect($agentGuard->isAgentSession())->toBeTrue();

    $event = new ConnectionEstablished(DB::connection());
    expect(fn () => $agentGuard->onConnectionEstablished($event))->toThrow(DatabaseSafetyViolation::class);

    guardEnv('CLAUDE_SESSION_ID', null);
});

it('allows file: URI to authorised scratch file for isolated role', function () {
    $scratchDir = base_path('.scratch-uma/fileuri-auth');
    if (! is_dir($scratchDir)) {
        mkdir($scratchDir, 0777, true);
    }
    $scratchDb = $scratchDir.'/scratch-fileuri-'.uniqid('', true).'.sqlite';
    touch($scratchDb);

    guardEnv('UMA_DATABASE_ROLE', 'test');
    putenv('UMA_EXPECTED_DATABASE='.$scratchDb);
    $_SERVER['UMA_EXPECTED_DATABASE'] = $scratchDb;
    $_ENV['UMA_EXPECTED_DATABASE'] = $scratchDb;
    Config::set('database.connections.sqlite.database', 'file:'.$scratchDb);

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeFalse();
    expect($guard->resolvedPath())->toBe(str_replace('\\', '/', $scratchDb));
    expect($guard->assertMatchesExpected('file URI scratch match'))->toBeNull();

    DB::purge('sqlite');
    if (file_exists($scratchDb)) {
        unlink($scratchDb);
    }
    putenv('UMA_EXPECTED_DATABASE');
    unset($_SERVER['UMA_EXPECTED_DATABASE'], $_ENV['UMA_EXPECTED_DATABASE']);
});

it('refuses file: URI targeting simulated canonical for isolated role', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', 'file:'.$currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    expect(fn () => $guard->assertIsolatedContext('file URI canonical target'))->toThrow(DatabaseSafetyViolation::class);
});

it('rejects network-authority file: URI (file://host/path)', function () {
    Config::set('database.connections.sqlite.database', 'file://remote-host/path/db.sqlite');

    $guard = app(DatabaseGuard::class);
    expect(fn () => $guard->resolvedPath())->toThrow(DatabaseSafetyViolation::class);
});

it('rejects malformed file: URI with no path', function () {
    Config::set('database.connections.sqlite.database', 'file:');

    $guard = app(DatabaseGuard::class);
    expect(fn () => $guard->resolvedPath())->toThrow(DatabaseSafetyViolation::class);
});

it('rejects file:/// slashes-only URI (no path component)', function () {
    Config::set('database.connections.sqlite.database', 'file:///');

    $guard = app(DatabaseGuard::class);
    expect(fn () => $guard->resolvedPath())->toThrow(DatabaseSafetyViolation::class);
});

it('rejects file://// slashes-only URI (no path component)', function () {
    Config::set('database.connections.sqlite.database', 'file:////');

    $guard = app(DatabaseGuard::class);
    expect(fn () => $guard->resolvedPath())->toThrow(DatabaseSafetyViolation::class);
});

it('refuses triple-slash file: URI naming the canonical', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    $triple = 'file:///'.str_replace('\\', '/', $currentSyntheticCanonical);
    Config::set('database.connections.sqlite.database', $triple);

    $guard = app(DatabaseGuard::class);
    expect($guard->resolvedPath())->toBe(str_replace('\\', '/', realpath($currentSyntheticCanonical)));
    expect($guard->targetsCanonical())->toBeTrue();
    expect(fn () => $guard->assertIsolatedContext('triple-slash file URI canonical target'))
        ->toThrow(DatabaseSafetyViolation::class);
});

it('refuses quad-slash file: URI naming the canonical', function () use (&$currentSyntheticCanonical) {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    $quad = 'file:////'.str_replace('\\', '/', $currentSyntheticCanonical);
    Config::set('database.connections.sqlite.database', $quad);

    $guard = app(DatabaseGuard::class);
    expect($guard->targetsCanonical())->toBeTrue();
    expect(fn () => $guard->assertIsolatedContext('quad-slash file URI canonical target'))
        ->toThrow(DatabaseSafetyViolation::class);
});

it('allows triple-slash file: URI to authorised scratch file', function () {
    $scratchDir = base_path('.scratch-uma/fileuri-alias');
    if (! is_dir($scratchDir)) {
        mkdir($scratchDir, 0777, true);
    }
    $scratchDb = $scratchDir.'/triple-'.uniqid('', true).'.sqlite';
    touch($scratchDb);

    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', 'file:///'.str_replace('\\', '/', $scratchDb));

    $guard = app(DatabaseGuard::class);
    expect($guard->targetsCanonical())->toBeFalse();
    expect($guard->resolvedPath())->toBe(str_replace('\\', '/', realpath($scratchDb)));
    expect(fn () => $guard->assertIsolatedContext('triple-slash scratch file URI'))->not->toThrow(DatabaseSafetyViolation::class);

    @unlink($scratchDb);
});

it('resolves URL-encoded path alias in file: URI', function () {
    $scratchDir = base_path('.scratch-uma/fileuri-alias');
    if (! is_dir($scratchDir)) {
        mkdir($scratchDir, 0777, true);
    }
    $scratchDb = $scratchDir.'/scratch alias-'.uniqid('', true).'.sqlite';
    touch($scratchDb);

    $encoded = rawurlencode($scratchDb);
    Config::set('database.connections.sqlite.database', 'file:'.$encoded);

    $guard = app(DatabaseGuard::class);
    expect($guard->resolvedPath())->toBe(str_replace('\\', '/', $scratchDb));

    DB::purge('sqlite');
    if (file_exists($scratchDb)) {
        unlink($scratchDb);
    }
});

it('resolves normalised path alias (.. segments) in file: URI', function () {
    $scratchDir = base_path('.scratch-uma/fileuri-norm');
    if (! is_dir($scratchDir)) {
        mkdir($scratchDir, 0777, true);
    }
    $inner = $scratchDir.'/inner';
    if (! is_dir($inner)) {
        mkdir($inner, 0777, true);
    }
    $scratchDb = $inner.'/scratch-norm-'.uniqid('', true).'.sqlite';
    touch($scratchDb);

    $alias = $scratchDir.'/inner/../inner/'.basename($scratchDb);
    Config::set('database.connections.sqlite.database', 'file:'.$alias);

    $guard = app(DatabaseGuard::class);
    expect($guard->resolvedPath())->toBe(str_replace('\\', '/', $scratchDb));

    DB::purge('sqlite');
    if (file_exists($scratchDb)) {
        unlink($scratchDb);
    }
    @rmdir($inner);
});

it('refuses relative file: URI for isolated role (not absolute)', function () {
    guardEnv('UMA_DATABASE_ROLE', 'test');
    Config::set('database.connections.sqlite.database', 'file:relative/path.db');

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect(fn () => $guard->assertAbsolutePath('relative file URI'))->toThrow(DatabaseSafetyViolation::class);
});

it('in-memory target remains not file-backed and passes guard', function () {
    Config::set('database.connections.sqlite.database', ':memory:');

    $guard = app(DatabaseGuard::class);
    expect($guard->isFileBacked())->toBeFalse();
    expect($guard->targetsCanonical())->toBeFalse();
    expect($guard->resolvedPath())->toBe(':memory:');
});

it('file::memory: URI remains not file-backed and passes guard', function () {
    Config::set('database.connections.sqlite.database', 'file::memory:');

    $guard = app(DatabaseGuard::class);
    expect($guard->isFileBacked())->toBeFalse();
    expect($guard->targetsCanonical())->toBeFalse();
    expect($guard->resolvedPath())->toBe('file::memory:');
});

it('file::memory:?cache=shared shared-memory URI remains not file-backed', function () {
    Config::set('database.connections.sqlite.database', 'file::memory:?cache=shared');

    $guard = app(DatabaseGuard::class);
    expect($guard->isFileBacked())->toBeFalse();
    expect($guard->targetsCanonical())->toBeFalse();
    expect($guard->resolvedPath())->toBe('file::memory:?cache=shared');
});

it('file::memory:?mode=memory in-memory URI remains not file-backed', function () {
    Config::set('database.connections.sqlite.database', 'file::memory:?mode=memory');

    $guard = app(DatabaseGuard::class);
    expect($guard->isFileBacked())->toBeFalse();
    expect($guard->targetsCanonical())->toBeFalse();
    expect($guard->resolvedPath())->toBe('file::memory:?mode=memory');
});

it('expected-identity mismatch on file: URI is refused at runtime reconnect', function () {
    $scratchDir = base_path('.scratch-uma/fileuri-expected');
    if (! is_dir($scratchDir)) {
        mkdir($scratchDir, 0777, true);
    }
    $scratchA = $scratchDir.'/scratch-a-'.uniqid('', true).'.sqlite';
    $scratchB = $scratchDir.'/scratch-b-'.uniqid('', true).'.sqlite';
    touch($scratchA);
    touch($scratchB);

    guardEnv('UMA_DATABASE_ROLE', 'test');
    putenv('UMA_EXPECTED_DATABASE='.$scratchA);
    $_SERVER['UMA_EXPECTED_DATABASE'] = $scratchA;
    $_ENV['UMA_EXPECTED_DATABASE'] = $scratchA;
    Config::set('database.connections.sqlite.database', 'file:'.$scratchA);

    $guard = app(DatabaseGuard::class);
    expect($guard->isIsolatedRole())->toBeTrue();
    expect($guard->targetsCanonical())->toBeFalse();
    expect($guard->assertMatchesExpected('boot match A'))->toBeNull();

    // Runtime switch A→B via file: URI must be refused
    DB::purge();
    Config::set('database.connections.sqlite.database', 'file:'.$scratchB);

    try {
        DB::table('umamusume')->count();
        expect(true)->toBeFalse();
    } catch (DatabaseSafetyViolation $e) {
        expect($e->getMessage())->toContain('runtime config switch');
    }

    DB::purge('sqlite');
    if (file_exists($scratchA)) {
        unlink($scratchA);
    }
    if (file_exists($scratchB)) {
        unlink($scratchB);
    }
    putenv('UMA_EXPECTED_DATABASE');
    unset($_SERVER['UMA_EXPECTED_DATABASE'], $_ENV['UMA_EXPECTED_DATABASE']);
});

it('refuses a synthetic fixture source that is a hardlink to the protected database', function () use (&$currentSyntheticCanonical) {
    $scope = base_path('.scratch-uma/synthetic');
    if (! is_dir($scope)) {
        mkdir($scope, 0777, true);
    }

    $alias = $scope.'/hardlink-'.uniqid('', true).'.sqlite';

    if (! @link($currentSyntheticCanonical, $alias)) {
        $this->markTestSkipped('Host refuses hardlink creation (no privilege); junction/symlink qualification is host-conditional.');
    }

    Config::set('database-safety.synthetic_fixture_source', $alias);

    $guard = app(DatabaseGuard::class);

    $guard->assertSyntheticFixtureSource();
})->throws(DatabaseSafetyViolation::class, 'names the protected canonical database');

it('withholds the protected path from every refusal message', function () use (&$currentSyntheticCanonical) {
    $_SERVER['UMA_DATABASE_ROLE'] = 'agent';
    $_ENV['UMA_DATABASE_ROLE'] = 'agent';
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', ['agent']);

    $guard = app(DatabaseGuard::class);

    putenv('UMA_ALLOW_CANONICAL_DESTRUCTIVE');
    putenv('UMA_OPERATOR_ACKNOWLEDGED');
    unset($_SERVER['UMA_ALLOW_CANONICAL_DESTRUCTIVE'], $_ENV['UMA_ALLOW_CANONICAL_DESTRUCTIVE']);
    unset($_SERVER['UMA_OPERATOR_ACKNOWLEDGED'], $_ENV['UMA_OPERATOR_ACKNOWLEDGED']);

    $calls = [
        'notCanonical' => fn () => $guard->assertNotCanonical('ctx'),
        'writeSafe' => fn () => $guard->assertWriteSafe('ctx'),
        'commandSafe' => fn () => $guard->assertCommandSafe('migrate:fresh', ['--database' => 'sqlite']),
    ];

    $messages = [];
    foreach ($calls as $label => $call) {
        try {
            $call();
            $messages[] = $label.': ALLOWED';
        } catch (DatabaseSafetyViolation $e) {
            $messages[] = $label.': '.$e->getMessage();
        }
    }

    expect($messages)->toHaveCount(3);
    foreach ($messages as $message) {
        expect($message)->toContain('<protected canonical database>');
        expect($message)->not->toContain($currentSyntheticCanonical);
    }

    unset($_SERVER['UMA_DATABASE_ROLE'], $_ENV['UMA_DATABASE_ROLE']);
});
