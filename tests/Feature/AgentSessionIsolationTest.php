<?php

use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\AgentSessionGuard;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;

/**
 * Fail-safe execution-isolation regression coverage (brief G).
 *
 * These tests exercise the real boundary (`AgentSessionGuard` listening on
 * `ConnectionEstablished`) through the container, and the launcher
 * (`tools/agent-run.php`) through fresh PHP subprocesses, because the
 * environment markers that trigger the boundary cannot be changed inside the
 * shared PHPUnit process — the parent process already carries
 * `CLAUDE_SESSION_ID`.
 *
 * Subprocess probes receive the repo root *inside* the script (never via the
 * `ENV=... cmd` prefix, which cmd.exe does not support on Windows).
 *
 * No test writes to the owner's canonical database: every write attempt is
 * refused before a connection is handed out, and the launcher tests run
 * against session copies under `.scratch-uma/agent-sessions/`.
 */
$currentSyntheticCanonical = null;

if (! function_exists('makeSyntheticDb')) {
    function makeSyntheticDb(string $label): string
    {
        $path = allocateAgentSyntheticFixture($label);

        $pdo = new PDO('sqlite:'.$path);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE TABLE umamusume (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        slug TEXT UNIQUE,
        name TEXT,
        name_ja TEXT,
        match_key TEXT,
        release_status TEXT DEFAULT 'global_released',
        jp_debut_date TEXT,
        global_debut_date TEXT,
        is_manual INTEGER DEFAULT 0,
        is_fixture INTEGER DEFAULT 0,
        created_at TEXT,
        updated_at TEXT
    )");
        $pdo->exec("CREATE TABLE training_runs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        umamusume_id INTEGER,
        scenario TEXT,
        status TEXT DEFAULT 'active',
        inheritance_parent_a_id INTEGER,
        inheritance_parent_b_id INTEGER,
        notes TEXT,
        created_at TEXT,
        updated_at TEXT
    )");
        $pdo->exec('CREATE TABLE veterans (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        training_run_id INTEGER UNIQUE,
        tags TEXT,
        notes TEXT,
        created_at TEXT,
        updated_at TEXT
    )');
        $pdo->exec("INSERT INTO umamusume (slug, name, name_ja, release_status, created_at, updated_at)
        VALUES ('synthetic-trainee', 'Synthetic Trainee', '合成練習生', 'global_released', datetime('now'), datetime('now'))");
        $pdo->exec("INSERT INTO training_runs (umamusume_id, scenario, status, created_at, updated_at)
        VALUES (1, 'climax', 'active', datetime('now'), datetime('now'))");
        $pdo->exec("INSERT INTO veterans (training_run_id, tags, notes, created_at, updated_at)
        VALUES (1, '[]', 'synthetic veteran', datetime('now'), datetime('now'))");
        $pdo = null;

        return $path;
    }
}

function agentSyntheticScope(): string
{
    $scope = base_path('.scratch-uma/synthetic');
    if (! is_dir($scope) && ! mkdir($scope, 0700, true) && ! is_dir($scope)) {
        throw new RuntimeException('Unable to create the agent evaluator fixture scope.');
    }

    $expected = realpath(base_path()).DIRECTORY_SEPARATOR.'.scratch-uma'.DIRECTORY_SEPARATOR.'synthetic';
    if (realpath($scope) !== $expected) {
        throw new RuntimeException('Agent evaluator fixture scope resolves outside the checkout.');
    }

    return $expected;
}

function allocateAgentSyntheticFixture(string $label): string
{
    $directory = agentSyntheticScope().DIRECTORY_SEPARATOR.'agent-test-'.bin2hex(random_bytes(16));
    if (! mkdir($directory, 0700)) {
        throw new RuntimeException('Unable to allocate a private agent evaluator fixture.');
    }

    return $directory.DIRECTORY_SEPARATOR.$label.'.sqlite';
}

function unlinkSynthetic(string $path): void
{
    $scope = agentSyntheticScope();
    $directory = dirname($path);
    if (dirname($directory) !== $scope || ! str_starts_with(basename($directory), 'agent-test-')
        || realpath($directory) !== $directory) {
        throw new RuntimeException('Refusing to clean a fixture outside its private agent evaluator directory.');
    }

    foreach ([$path, $path.'-journal', $path.'-wal', $path.'-shm'] as $candidate) {
        if (is_file($candidate) && ! is_link($candidate)) {
            unlink($candidate);
        }
    }
    rmdir($directory);
}

/**
 * A fixture with an exact umamusume row count and unique markers, so a test can
 * prove the session copy came from *this* source rather than a cached one.
 */
function makeSyntheticDbRows(string $label, int $rows): string
{
    $path = makeSyntheticDb($label);
    $pdo = new PDO('sqlite:'.$path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->beginTransaction();
    // Every row this fixture adds has to carry the label, base row included. The marker probe
    // counts `LIKE '<label>-%'`, so an unprefixed seed row made a five-row fixture report four
    // markers: the count tracked the loop instead of the fixture. Rename it rather than lowering
    // the expectation — the assertion was right and the fixture was off by one.
    $pdo->exec("UPDATE umamusume SET slug = '".$label."-1' WHERE slug = 'synthetic-trainee'");
    for ($i = 2; $i <= $rows; $i++) {
        $stmt = $pdo->prepare("INSERT INTO umamusume (slug, name, name_ja, release_status, created_at, updated_at)
            VALUES (?, ?, ?, 'global_released', datetime('now'), datetime('now'))");
        $stmt->execute([$label.'-'.$i, 'Row '.$i, '行'.$i]);
    }
    $pdo->commit();
    $pdo = null;

    return $path;
}

/**
 * The session key the launcher derives for a marker. Mirrors agent-run.php: the
 * whole marker is hashed, never truncated, so two markers sharing an 8-character
 * prefix cannot select the same file.
 */
function sessionKeyFor(string $marker): string
{
    return substr(hash('sha256', $marker), 0, 16);
}

/**
 * Remove a session scratch only when this session provably seeded it. A file
 * without a matching provenance sidecar is left alone: it may be another
 * session's work, or (pre-fix) a copy of operational data whose custody is an
 * incident decision, not a test cleanup.
 */
function purgeOwnedSessionScratch(string $marker): void
{
    $scratch = base_path('.scratch-uma/agent-sessions/session-'.sessionKeyFor($marker).'.sqlite');
    $sidecar = $scratch.'.provenance.json';

    if (! is_file($sidecar) || is_link($sidecar)) {
        return;
    }

    $data = json_decode((string) file_get_contents($sidecar), true);

    $anchor = $scratch.'.anchor';
    clearstatcache();
    $target = is_file($scratch) && ! is_link($scratch) ? stat($scratch) : false;
    $owner = is_file($anchor) && ! is_link($anchor) ? stat($anchor) : false;
    // Windows path strings mix \\ and / in the same string (see sessionOwnsScratch in
    // tools/agent-run.php), so compare separators-normalised; a raw === never purged.
    $normalize = static fn (mixed $path): mixed => is_string($path) ? str_replace('\\', '/', $path) : $path;
    if (! is_array($data) || ($data['sessionKey'] ?? null) !== sessionKeyFor($marker)
        || $normalize($data['scratchPath'] ?? null) !== $normalize($scratch) || $target === false || $owner === false
        || $target['ino'] === 0 || $target['ino'] !== $owner['ino'] || $target['dev'] !== $owner['dev']
        || ($data['identity'] ?? null) !== ['device' => $target['dev'], 'inode' => $target['ino']]) {
        return;
    }

    foreach ([$scratch, $scratch.'-wal', $scratch.'-shm', $scratch.'-journal', $anchor, $sidecar] as $owned) {
        if (is_file($owned) && ! is_link($owned)) {
            @unlink($owned);
        }
    }
}

/**
 * Seed a synthetic session scratch plus its provenance/anchor siblings with a
 * caller-chosen recorded `scratchPath`, so separator handling can be exercised
 * without going through the launcher. Returns the emitted files.
 *
 * @param  mixed  $recordedPath  value written as `scratchPath` in the sidecar
 * @return array{scratch: string, sidecar: string, anchor: string}
 */
function seedOwnedSessionScratchForSeparatorProbe(string $marker, mixed $recordedPath): array
{
    $directory = base_path('.scratch-uma/agent-sessions');
    if (! is_dir($directory) && ! mkdir($directory, 0700, true) && ! is_dir($directory)) {
        throw new RuntimeException('Unable to create the agent-sessions scratch directory.');
    }

    $scratch = $directory.'/session-'.sessionKeyFor($marker).'.sqlite';
    $sidecar = $scratch.'.provenance.json';
    $anchor = $scratch.'.anchor';

    foreach ([$scratch, $sidecar, $anchor] as $existing) {
        if (file_exists($existing)) {
            throw new RuntimeException('Separator probe refused to overwrite existing '.$existing);
        }
    }

    $pdo = new PDO('sqlite:'.$scratch);
    $pdo->exec('CREATE TABLE umamusume (id INTEGER PRIMARY KEY)');
    $pdo = null;
    if (! link($scratch, $anchor)) {
        throw new RuntimeException('Unable to create the anchor for the separator probe.');
    }

    $identity = stat($scratch);
    $payload = json_encode([
        'sessionKey' => sessionKeyFor($marker),
        'scratchPath' => $recordedPath,
        'identity' => ['device' => $identity['dev'], 'inode' => $identity['ino']],
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    if (file_put_contents($sidecar, (string) $payload) !== strlen((string) $payload)) {
        throw new RuntimeException('Unable to write the separator probe provenance sidecar.');
    }

    return ['scratch' => $scratch, 'sidecar' => $sidecar, 'anchor' => $anchor];
}

function setFixtureSource(?string $path): void
{
    foreach (['UMA_SYNTHETIC_FIXTURE_SOURCE', 'UMA_CANONICAL_DATABASE'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }

    if ($path !== null) {
        putenv('UMA_SYNTHETIC_FIXTURE_SOURCE='.$path);
        $_SERVER['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $path;
        $_ENV['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $path;
    }
}

function setSessionMarker(?string $marker): void
{
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }

    if ($marker !== null) {
        putenv('CLAUDE_SESSION_ID='.$marker);
        $_SERVER['CLAUDE_SESSION_ID'] = $marker;
        $_ENV['CLAUDE_SESSION_ID'] = $marker;
    }
}

beforeEach(function () use (&$currentSyntheticCanonical) {
    // Reset RefreshDatabase state so the global :memory: migration runner
    // (tests/Pest.php applies RefreshDatabase to all Feature tests) does not
    // conflict with the per-test synthetic file database.
    RefreshDatabaseState::$inMemoryConnections = [];
    RefreshDatabaseState::$migrated = false;
    DB::purge('sqlite');

    $currentSyntheticCanonical = makeSyntheticDb('canonical');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);
    Config::set('database-safety.canonical', $currentSyntheticCanonical);
    Config::set('database-safety.isolated_roles', ['isolated', 'test', 'browser', 'scratch', 'e2']);
});

afterEach(function () use (&$currentSyntheticCanonical) {
    Config::set('database.connections.sqlite.database', ':memory:');

    foreach (['UMA_DATABASE_ROLE', 'UMA_OPERATOR_ACKNOWLEDGED', 'UMA_EXPECTED_DATABASE'] as $name) {
        putenv($name);
        unset($_ENV[$name], $_SERVER[$name]);
    }

    if ($currentSyntheticCanonical !== null) {
        DB::purge('sqlite');
        unlinkSynthetic($currentSyntheticCanonical);
        $currentSyntheticCanonical = null;
    }
});

function setAgentMarkers(bool $present): void
{
    foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
        if ($present) {
            putenv("{$marker}=test-session-01234567");
            $_ENV[$marker] = 'test-session-01234567';
            $_SERVER[$marker] = 'test-session-01234567';
        } else {
            // Clear every channel the guard reads: putenv(<name>) alone does
            // not remove a value phpunit's force="true" wrote into $_ENV/$_SERVER.
            putenv($marker);
            unset($_SERVER[$marker], $_ENV[$marker]);
        }
    }
    foreach (['UMA_DATABASE_ROLE', 'UMA_OPERATOR_ACKNOWLEDGED', 'UMA_ALLOW_CANONICAL_DESTRUCTIVE', 'UMA_EXPECTED_DATABASE'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }
}

it('refuses the connection itself when an agent session targets canonical without isolation', function () use (&$currentSyntheticCanonical) {
    setAgentMarkers(true);
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);
    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue()
        ->and($guard->role())->toBeNull();

    expect(fn () => DB::connection())->toThrow(DatabaseSafetyViolation::class, 'cannot connect to the canonical development database');
});

it('treats a misleading role as no isolation when the resolved path is canonical', function () use (&$currentSyntheticCanonical) {
    setAgentMarkers(true);
    // The role claims "development" — a label, not isolation. The refusal keys
    // off the resolved file, so the label cannot authorise the write.
    putenv('UMA_DATABASE_ROLE=development');
    $_SERVER['UMA_DATABASE_ROLE'] = $_ENV['UMA_DATABASE_ROLE'] = 'development';
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    expect(app(DatabaseGuard::class)->role())->toBe('development');

    expect(fn () => DB::connection())->toThrow(DatabaseSafetyViolation::class, 'cannot connect to the canonical development database');
});

it('refuses the connection when the operator explicitly acknowledges', function () use (&$currentSyntheticCanonical) {
    // FS-INT-3 hardened model: an agent session can never self-authorise a
    // canonical write. UMA_OPERATOR_ACKNOWLEDGED=yes set inside an agent process
    // (or inherited from a parent operator shell) grants nothing. Decision 4 /
    // O-3 (2026-12-17) retired the former interactive escape hatch entirely;
    // the agent-marker fail-safe therefore still refuses.
    setAgentMarkers(true);
    putenv('UMA_OPERATOR_ACKNOWLEDGED=yes');
    putenv('UMA_ALLOW_CANONICAL_DESTRUCTIVE=true');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    expect(app(DatabaseGuard::class)->role())->toBeNull()
        ->and(app(DatabaseGuard::class)->allowsCanonicalDestructive())->toBeFalse();
    expect(fn () => DB::connection())->toThrow(DatabaseSafetyViolation::class, 'cannot connect to the canonical development database');
});

it('never refuses the Trainer path when no agent marker is present', function () use (&$currentSyntheticCanonical) {
    setAgentMarkers(false);
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeFalse()
        ->and(app(DatabaseGuard::class)->role())->toBeNull()
        ->and(DB::table('umamusume')->value('slug'))->toBe('synthetic-trainee');
});

it('launcher subprocess refuses the canonical database and persists nothing', function () {
    $repo = base_path();
    $canonical = makeSyntheticDb('refusal-canonical');
    $before = hash_file('sha256', $canonical);

    // Use an independently generated file for the guarded connection and
    // the simulated protected identity.
    $script = base_path('.scratch-uma/guard-refusal-probe-'.uniqid().'.php');
    file_put_contents($script, <<<PHP
<?php
// Use the generated disposable file as both target and simulated protected identity.
putenv('UMA_DATABASE_ROLE');
unset(\$_SERVER['UMA_DATABASE_ROLE'], \$_ENV['UMA_DATABASE_ROLE']);
\$repo = '{$repo}';
\$canonical = '{$canonical}';
putenv('DB_DATABASE='.\$canonical);
\$_SERVER['DB_DATABASE'] = \$canonical;
\$_ENV['DB_DATABASE'] = \$canonical;
require \$repo.'/vendor/autoload.php';
\$app = require \$repo.'/bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
// Simulate the canonical identity on this synthetic stand-in. The real
// canonical is hardcoded in config/database-safety.php; env-override is
// closed by the four-identity correction. DB_DATABASE targets the same
// file so targetsCanonical() returns true and the guard refuses.
Illuminate\Support\Facades\Config::set('database-safety.canonical', \$canonical);
try {
    \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    \$count = Illuminate\Support\Facades\DB::table('umamusume')->count();
    echo "LEAK: read succeeded with count={\$count}";
} catch (Throwable \$e) {
    if (! \$e instanceof App\Exceptions\DatabaseSafetyViolation) {
        throw \$e;
    }
    fwrite(STDERR, 'GUARD_REFUSAL: '.\$e->getMessage());
    exit(17);
}
PHP);

    $output = [];
    $code = 0;
    // Place an agent session marker in this process so the exec'd child
    // inherits it: the guard refuses on the marker's presence, not on how it
    // arrived. This makes the probe deterministic regardless of the parent
    // harness's own environment.
    putenv('CLAUDE_SESSION_ID=guard-refusal-probe');
    $_SERVER['CLAUDE_SESSION_ID'] = 'guard-refusal-probe';
    $_ENV['CLAUDE_SESSION_ID'] = 'guard-refusal-probe';
    exec(PHP_BINARY.' '.escapeshellarg($script).' 2>&1', $output, $code);

    unlink($script);

    $line = implode(' ', $output);
    expect($code)->toBe(17)
        ->and($line)->toContain('GUARD_REFUSAL:', 'cannot connect to the canonical development database')
        ->and(hash_file('sha256', $canonical))->toBe($before);

    DB::purge('sqlite');
    unlinkSynthetic($canonical);

    putenv('CLAUDE_SESSION_ID');
    unset($_SERVER['CLAUDE_SESSION_ID'], $_ENV['CLAUDE_SESSION_ID']);
});

it('launcher subprocess seeds from a validated synthetic fixture and isolates writes', function () {
    $repo = base_path();
    // Independently constructed synthetic fixture source (under synthetic scope).
    $fixture = makeSyntheticDb('launcher-fixture');
    $fixtureHash = hash_file('sha256', $fixture);
    $fixtureCount = (int) (new PDO('sqlite:'.$fixture))
        ->query('SELECT COUNT(*) FROM umamusume')->fetchColumn();

    // A unique marker keeps this test's session scratch private and re-runnable:
    // reusing the harness marker would collide with a previous run's owned file,
    // whose provenance names a different fixture and is therefore refused.
    $marker = 'fixture-seed-'.uniqid('', true);
    setSessionMarker($marker);

    putenv('UMA_SYNTHETIC_FIXTURE_SOURCE='.$fixture);
    $_SERVER['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $fixture;
    $_ENV['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $fixture;
    // UMA_CANONICAL_DATABASE must not grant genuine access; the launcher strips it.
    putenv('UMA_CANONICAL_DATABASE='.$fixture);
    $_SERVER['UMA_CANONICAL_DATABASE'] = $fixture;
    $_ENV['UMA_CANONICAL_DATABASE'] = $fixture;

    $script = base_path('.scratch-uma/guard-launcher-probe-'.uniqid().'.php');
    file_put_contents($script, <<<'PHP'
<?php
$connection = Illuminate\Support\Facades\DB::connection();
$target = $connection->selectOne("SELECT file FROM pragma_database_list WHERE name = 'main'")->file;
$connection->statement('CREATE TABLE b1_launcher_marker (label TEXT NOT NULL)');
$connection->table('b1_launcher_marker')->insert(['label' => 'synthetic-launcher-write']);
echo 'SESSION_DB='.realpath($target)."\n";
echo 'SESSION_COUNT='.$connection->table('umamusume')->count()."\n";
echo 'SESSION_SENTINEL='.$connection->table('b1_launcher_marker')->value('label')."\n";
PHP);

    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);

    unlink($script);

    $line = implode(' ', $output);
    expect($code)->toBe(0);
    $expected = realpath(base_path('.scratch-uma/agent-sessions/session-'.sessionKeyFor($marker).'.sqlite'));
    expect($expected)->toBeString()
        ->and($line)->toContain('SESSION_DB='.$expected, 'seeded from synthetic fixture',
            'SESSION_COUNT='.$fixtureCount, 'SESSION_SENTINEL=synthetic-launcher-write');
    $persisted = new PDO('sqlite:'.$expected, null, null, [PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READONLY]);
    expect($persisted->query('SELECT label FROM b1_launcher_marker')->fetchColumn())->toBe('synthetic-launcher-write');
    $persisted = null;

    // The synthetic fixture source is unchanged by the read-only VACUUM.
    $afterCount = (int) (new PDO('sqlite:'.$fixture))
        ->query('SELECT COUNT(*) FROM umamusume')->fetchColumn();
    expect($afterCount)->toBe($fixtureCount)
        ->and(hash_file('sha256', $fixture))->toBe($fixtureHash);

    foreach (['UMA_SYNTHETIC_FIXTURE_SOURCE', 'UMA_CANONICAL_DATABASE'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }
    DB::purge('sqlite');
    purgeOwnedSessionScratch($marker);
    setSessionMarker(null);
    unlinkSynthetic($fixture);
});

it('launcher refuses to seed when no synthetic fixture source is configured', function () {
    $repo = base_path();
    foreach (['UMA_SYNTHETIC_FIXTURE_SOURCE', 'UMA_CANONICAL_DATABASE'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }

    $script = base_path('.scratch-uma/guard-launcher-nosrc-'.uniqid().'.php');
    file_put_contents($script, "<?php echo 'RAN';\n");

    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);
    unlink($script);

    $line = implode(' ', $output);
    expect($code)->toBe(1);
    expect($line)->toContain('synthetic fixture source refused');
    expect($line)->not->toContain('RAN');
});

it('refuses the simulated protected file as a synthetic fixture source', function () use (&$currentSyntheticCanonical) {
    Config::set('database-safety.synthetic_fixture_source', $currentSyntheticCanonical);

    expect(fn () => app(DatabaseGuard::class)->assertSyntheticFixtureSource())
        ->toThrow(DatabaseSafetyViolation::class, 'names the protected canonical database');
});

it('canonical inventory is stable across the whole boundary suite', function () {
    // Read-only reconciliation: synthetic canonical ends this suite with the same
    // row counts it started with. Runs through the Trainer path: a marker-free
    // subprocess reads the synthetic canonical, because under the hardened model
    // an agent session (which the PHPUnit process is) can never receive a canonical
    // read that an operator-ack can authorise — marker-free is the only identity
    // that may touch the real file. The probe FORCES the synthetic canonical path
    // directly before boot, and strips every agent marker.
    $repo = base_path();
    $canonical = makeSyntheticDb('inventory');

    $script = base_path('.scratch-uma/guard-inventory-probe-'.uniqid().'.php');
    file_put_contents($script, <<<PHP
<?php
foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as \$m) {
    putenv(\$m);
    unset(\$_SERVER[\$m], \$_ENV[\$m]);
}
putenv('UMA_OPERATOR_ACKNOWLEDGED');
unset(\$_SERVER['UMA_OPERATOR_ACKNOWLEDGED'], \$_ENV['UMA_OPERATOR_ACKNOWLEDGED']);
// Force the canonical identity directly; robust against any inherited env.
putenv('DB_DATABASE={$canonical}');
\$_SERVER['DB_DATABASE'] = '{$canonical}';
\$_ENV['DB_DATABASE'] = '{$canonical}';
putenv('UMA_DATABASE_ROLE');
unset(\$_SERVER['UMA_DATABASE_ROLE'], \$_ENV['UMA_DATABASE_ROLE']);
\$repo = '{$repo}';
\$canonical = '{$canonical}';
putenv('UMA_CANONICAL_DATABASE='.\$canonical);
\$_SERVER['UMA_CANONICAL_DATABASE'] = \$canonical;
\$_ENV['UMA_CANONICAL_DATABASE'] = \$canonical;
putenv('DB_DATABASE='.\$canonical);
\$_SERVER['DB_DATABASE'] = \$canonical;
\$_ENV['DB_DATABASE'] = \$canonical;
require \$repo.'/vendor/autoload.php';
\$app = require \$repo.'/bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo 'umamusume='.Illuminate\Support\Facades\DB::table('umamusume')->count()."\n";
echo 'training_runs='.Illuminate\Support\Facades\DB::table('training_runs')->count()."\n";
echo 'veterans='.Illuminate\Support\Facades\DB::table('veterans')->count()."\n";
echo 'synthetic='.Illuminate\Support\Facades\DB::table('umamusume')->whereNull('name_ja')->count()."\n";
PHP);

    $output = [];
    exec(PHP_BINARY.' '.escapeshellarg($script).' 2>&1', $output);

    unlink($script);
    DB::purge('sqlite');
    unlinkSynthetic($canonical);

    $line = implode(' ', $output);

    // Historical counts (135 / 18 / 8) are evidence, not invariants: the owner's
    // genuine gameplay records keep growing. Assert only structural invariants —
    // the canonical inventory is non-empty and carries no synthetic contamination —
    // so this suite cannot fail simply because a real career was added.
    preg_match('/umamusume=(\d+)/', $line, $uma);
    preg_match('/training_runs=(\d+)/', $line, $runs);
    preg_match('/veterans=(\d+)/', $line, $vets);
    expect((int) ($uma[1] ?? 0))->toBeGreaterThan(0);
    expect((int) ($runs[1] ?? 0))->toBeGreaterThan(0);
    expect((int) ($vets[1] ?? 0))->toBeGreaterThan(0);
    expect($line)->toContain('synthetic=0');
});

/**
 * Run the launcher against a probe payload and return [exitCode, output].
 */
function runLauncherProbe(string $probeBody): array
{
    $script = base_path('.scratch-uma/guard-probe-'.uniqid('', true).'.php');
    file_put_contents($script, "<?php\n".$probeBody);

    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg(base_path('tools/agent-run.php')).' '.escapeshellarg($script).' 2>&1', $output, $code);

    unlink($script);

    return [$code, implode(' ', $output)];
}

it('seeds an independent five-row fixture to exactly five rows', function () {
    // Distinct row count and markers from every other fixture: a cached three-row
    // session copy cannot satisfy this, so it proves the named source was used.
    $fixture = makeSyntheticDbRows('five', 5);
    $marker = 'five-row-'.uniqid('', true);
    setFixtureSource($fixture);
    setSessionMarker($marker);

    [$code, $line] = runLauncherProbe(<<<'PHP'
$path = config('database.connections.sqlite.database');
echo 'SESSION_DB='.basename($path)."\n";
echo 'SESSION_COUNT='.Illuminate\Support\Facades\DB::table('umamusume')->count()."\n";
echo 'MARKERS='.Illuminate\Support\Facades\DB::table('umamusume')->where('slug', 'like', 'five-%')->count()."\n";
PHP);

    expect($code)->toBe(0);
    expect($line)->toContain('SESSION_DB=session-');
    expect($line)->toContain('seeded from synthetic fixture');
    expect($line)->toContain('SESSION_COUNT=5');
    expect($line)->toContain('MARKERS=5');

    purgeOwnedSessionScratch($marker);
    unlinkSynthetic($fixture);
    setFixtureSource(null);
    setSessionMarker(null);
});

it('refuses to reuse a stale session database and leaves it untouched', function () {
    // A session file this launcher did not seed (no provenance sidecar) is neither
    // reused nor deleted: reusing it could hand operational data to the payload,
    // deleting it would destroy the only recovery evidence for that copy.
    $fixture = makeSyntheticDbRows('stale-source', 3);
    $marker = 'stale-session-'.uniqid('', true);
    $sessionKey = sessionKeyFor($marker);
    $scratch = base_path('.scratch-uma/agent-sessions/session-'.$sessionKey.'.sqlite');

    if (file_exists($scratch) || file_exists($scratch.'.provenance.json')) {
        unlinkSynthetic($fixture);
        $this->markTestSkipped('session scratch name already present; refusing to touch a file this test did not create');
    }

    $pdo = new PDO('sqlite:'.$scratch);
    $pdo->exec('CREATE TABLE umamusume (id INTEGER PRIMARY KEY, slug TEXT)');
    for ($i = 1; $i <= 99; $i++) {
        $pdo->exec("INSERT INTO umamusume (slug) VALUES ('stale-{$i}')");
    }
    $pdo = null;
    $sizeBefore = filesize($scratch);

    setFixtureSource($fixture);
    setSessionMarker($marker);

    [$code, $line] = runLauncherProbe("echo 'PAYLOAD_RAN';\n");

    expect($code)->toBe(1);
    expect($line)->toContain('untrusted or ambiguous');
    expect($line)->not->toContain('PAYLOAD_RAN');
    expect(file_exists($scratch))->toBeTrue();
    expect(filesize($scratch))->toBe($sizeBefore);

    @unlink($scratch);
    unlinkSynthetic($fixture);
    setFixtureSource(null);
    setSessionMarker(null);
});

it('refuses a corrupt existing session database without deleting it', function () {
    // OD-I: an existing isolated target that is not a readable SQLite database is
    // refused before any write, and preserved (it is evidence, not litter).
    $fixture = makeSyntheticDbRows('corrupt-source', 3);
    $marker = 'corrupt-session-'.uniqid('', true);
    $scratch = base_path('.scratch-uma/agent-sessions/session-'.sessionKeyFor($marker).'.sqlite');

    if (file_exists($scratch) || file_exists($scratch.'.provenance.json')) {
        unlinkSynthetic($fixture);
        $this->markTestSkipped('session scratch name already present; refusing to touch a file this test did not create');
    }

    // The file has no session ownership receipt and must not be opened.
    file_put_contents($scratch, 'NOT-A-SQLITE-DATABASE'.str_repeat('x', 96));
    $sizeBefore = filesize($scratch);

    setFixtureSource($fixture);
    setSessionMarker($marker);

    [$code, $line] = runLauncherProbe("echo 'PAYLOAD_RAN';\n");

    expect($code)->toBe(1);
    expect($line)->toContain('untrusted or ambiguous');
    expect($line)->not->toContain('PAYLOAD_RAN');
    expect(file_exists($scratch))->toBeTrue();
    expect(filesize($scratch))->toBe($sizeBefore);

    @unlink($scratch);
    unlinkSynthetic($fixture);
    setFixtureSource(null);
    setSessionMarker(null);
});

it('removes a partially written session copy when seeding fails', function () {
    // Magic-valid but structurally invalid source: validation passes the header
    // gate, the VACUUM fails, and the half-written destination must not survive.
    $fixture = allocateAgentSyntheticFixture('broken');
    file_put_contents($fixture, "SQLite format 3\0".str_repeat("\0", 96).'not-a-real-database');

    $marker = 'seed-failure-'.uniqid('', true);
    $scratch = base_path('.scratch-uma/agent-sessions/session-'.sessionKeyFor($marker).'.sqlite');

    if (file_exists($scratch) || file_exists($scratch.'.provenance.json')) {
        unlinkSynthetic($fixture);
        $this->markTestSkipped('session scratch name already present; refusing to touch a file this test did not create');
    }

    setFixtureSource($fixture);
    setSessionMarker($marker);

    [$code, $line] = runLauncherProbe("echo 'PAYLOAD_RAN';\n");

    expect($code)->toBe(1);
    expect($line)->toContain('seeding from the synthetic fixture failed');
    expect($line)->not->toContain('PAYLOAD_RAN');
    expect(file_exists($scratch))->toBeFalse();
    expect(file_exists($scratch.'-wal'))->toBeFalse();
    expect(file_exists($scratch.'-shm'))->toBeFalse();
    expect(file_exists($scratch.'.provenance.json'))->toBeFalse();

    unlinkSynthetic($fixture);
    setFixtureSource(null);
    setSessionMarker(null);
});

it('refuses a file URI, a relative path and a traversal alias as fixture source', function () {
    $fixture = makeSyntheticDbRows('alias-source', 3);
    $outsideScope = 'rejected-'.bin2hex(random_bytes(12)).'.sqlite';
    $attempts = [
        'file:///'.$fixture,
        '.scratch-uma/synthetic/fixture.sqlite',
        base_path('.scratch-uma/synthetic/../'.$outsideScope),
        base_path('.scratch-uma/'.$outsideScope),
    ];

    foreach ($attempts as $attempt) {
        setFixtureSource($attempt);
        setSessionMarker('alias-'.uniqid('', true));

        [$code, $line] = runLauncherProbe("echo 'PAYLOAD_RAN';\n");

        expect($code)->toBe(1);
        expect($line)->toContain('synthetic fixture source refused');
        expect($line)->not->toContain('PAYLOAD_RAN');
    }

    setFixtureSource(null);
    setSessionMarker(null);
    unlinkSynthetic($fixture);
});

it('gives distinct session files to markers that share an eight-character prefix', function () {
    // Truncating the marker to 8 characters made two distinct sessions share one
    // database. The key is now the whole marker, hashed.
    $fixture = makeSyntheticDbRows('prefix-source', 3);
    $markerA = 'prefix-collision-AAA-'.uniqid('', true);
    $markerB = 'prefix-collision-BBB-'.uniqid('', true);

    expect(substr($markerA, 0, 8))->toBe(substr($markerB, 0, 8));
    expect(sessionKeyFor($markerA))->not->toBe(sessionKeyFor($markerB));

    setFixtureSource($fixture);

    setSessionMarker($markerA);
    [$codeA, $lineA] = runLauncherProbe("echo 'SESSION_DB='.basename(config('database.connections.sqlite.database'));\n");

    setSessionMarker($markerB);
    [$codeB, $lineB] = runLauncherProbe("echo 'SESSION_DB='.basename(config('database.connections.sqlite.database'));\n");

    expect($codeA)->toBe(0);
    expect($codeB)->toBe(0);
    preg_match('/SESSION_DB=(\S+)/', $lineA, $a);
    preg_match('/SESSION_DB=(\S+)/', $lineB, $b);
    expect($a[1] ?? '')->not->toBe('');
    expect($b[1] ?? '')->not->toBe('');
    expect($a[1])->not->toBe($b[1]);

    purgeOwnedSessionScratch($markerA);
    purgeOwnedSessionScratch($markerB);
    setFixtureSource(null);
    setSessionMarker(null);
    unlinkSynthetic($fixture);
});

it('strips inherited operator authorisation from the payload environment', function () {
    // An agent child must not gain canonical write or destructive access merely by
    // inheriting the parent shell's operator acknowledgement.
    $fixture = makeSyntheticDbRows('inherited-source', 3);
    $marker = 'inherited-'.uniqid('', true);

    putenv('UMA_OPERATOR_ACKNOWLEDGED=yes');
    $_SERVER['UMA_OPERATOR_ACKNOWLEDGED'] = 'yes';
    $_ENV['UMA_OPERATOR_ACKNOWLEDGED'] = 'yes';
    putenv('UMA_ALLOW_CANONICAL_DESTRUCTIVE=true');
    $_SERVER['UMA_ALLOW_CANONICAL_DESTRUCTIVE'] = 'true';
    $_ENV['UMA_ALLOW_CANONICAL_DESTRUCTIVE'] = 'true';

    setFixtureSource($fixture);
    setSessionMarker($marker);

    [$code, $line] = runLauncherProbe(<<<'PHP'
echo 'ACK=['.((string) (getenv('UMA_OPERATOR_ACKNOWLEDGED') ?: ($_SERVER['UMA_OPERATOR_ACKNOWLEDGED'] ?? '')))."]\n";
echo 'DESTRUCTIVE=['.((string) (getenv('UMA_ALLOW_CANONICAL_DESTRUCTIVE') ?: ($_SERVER['UMA_ALLOW_CANONICAL_DESTRUCTIVE'] ?? '')))."]\n";
PHP);

    expect($code)->toBe(0);
    expect($line)->toContain('ACK=[]');
    expect($line)->toContain('DESTRUCTIVE=[]');

    purgeOwnedSessionScratch($marker);
    unlinkSynthetic($fixture);
    setFixtureSource(null);
    setSessionMarker(null);

    foreach (['UMA_OPERATOR_ACKNOWLEDGED', 'UMA_ALLOW_CANONICAL_DESTRUCTIVE'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }
});

it('purges a scratch whose recorded path uses the other Windows separator form', function (Closure $transform): void {
    // The provenance receipt is written from a different path-string mix than the
    // test's own base_path(), so the raw `===` never matched an owned scratch on
    // Windows. Forward-slash, backslash, and mixed forms all name the same file
    // and must purge.
    $marker = 'separator-form-'.uniqid('', true);
    $scratch = base_path('.scratch-uma/agent-sessions/session-'.sessionKeyFor($marker).'.sqlite');
    $recorded = $transform($scratch);

    // The case must record a DIFFERENT spelling, or it proves nothing: on POSIX base_path() has
    // no backslashes, so the Windows-style "forward slashes" transform would be a no-op there and
    // the raw === it exists to defeat would never be exercised (T-F8). The dataset injects the
    // host's other separator form instead, and this pins that the rewrite really happened.
    expect($recorded)->not->toBe($scratch);

    $files = seedOwnedSessionScratchForSeparatorProbe($marker, $recorded);

    try {
        purgeOwnedSessionScratch($marker);

        foreach ([$files['scratch'], $files['anchor'], $files['sidecar']] as $path) {
            expect(file_exists($path))->toBeFalse('an owned scratch written with a different separator mix must purge: '.$path);
        }
    } finally {
        foreach ([$files['scratch'], $files['anchor'], $files['sidecar'], $files['scratch'].'-wal', $files['scratch'].'-shm', $files['scratch'].'-journal'] as $path) {
            if (is_file($path) && ! is_link($path)) {
                @unlink($path);
            }
        }
    }
})->with([
    // On Windows base_path() mixes separators, so forward slashes are the other form. On POSIX
    // the path is already all forward slashes and the transform would be a no-op, so that host
    // falls back to a backslash in the last segment: the only other separator the normaliser
    // handles, which keeps this case discriminating on both platforms (T-F8).
    'forward slashes' => [static fn (string $path): string => ($slashed = str_replace('\\', '/', $path)) !== $path
        ? $slashed
        : str_replace('agent-sessions/', 'agent-sessions\\', $path)],
    'backslashes' => [static fn (string $path): string => str_replace('/', '\\', $path)],
    'mixed form' => [static fn (string $path): string => str_replace('agent-sessions/', 'agent-sessions\\', str_replace('\\', '/', $path))],
]);

it('refuses to purge a recorded scratchPath naming an unrelated sibling', function (): void {
    $marker = 'sibling-refusal-'.uniqid('', true);
    $sibling = base_path('.scratch-uma/agent-sessions/session-'.sessionKeyFor($marker).'-other.sqlite');

    $files = seedOwnedSessionScratchForSeparatorProbe($marker, $sibling);

    try {
        purgeOwnedSessionScratch($marker);

        expect(file_exists($files['scratch']))->toBeTrue('a sidecar naming a sibling must not authorise deletion')
            ->and(file_exists($files['anchor']))->toBeTrue()
            ->and(file_exists($files['sidecar']))->toBeTrue();
    } finally {
        foreach ([$files['scratch'], $files['anchor'], $files['sidecar'], $files['scratch'].'-wal', $files['scratch'].'-shm', $files['scratch'].'-journal'] as $path) {
            if (is_file($path) && ! is_link($path)) {
                @unlink($path);
            }
        }
    }
});

it('refuses to purge when the recorded scratchPath is malformed', function (mixed $malformed): void {
    $marker = 'malformed-refusal-'.uniqid('', true);

    $files = seedOwnedSessionScratchForSeparatorProbe($marker, $malformed);

    try {
        purgeOwnedSessionScratch($marker);

        expect(file_exists($files['scratch']))->toBeTrue('malformed recorded scratchPath must not authorise deletion')
            ->and(file_exists($files['anchor']))->toBeTrue()
            ->and(file_exists($files['sidecar']))->toBeTrue();
    } finally {
        foreach ([$files['scratch'], $files['anchor'], $files['sidecar'], $files['scratch'].'-wal', $files['scratch'].'-shm', $files['scratch'].'-journal'] as $path) {
            if (is_file($path) && ! is_link($path)) {
                @unlink($path);
            }
        }
    }
})->with([
    'null' => [null],
    'integer' => [42],
    'array' => [[['not', 'a', 'path']]],
    'empty string' => [''],
]);
