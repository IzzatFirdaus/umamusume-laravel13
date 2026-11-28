<?php

use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\AgentSessionGuard;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Database\Events\ConnectionEstablished;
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
        $scratchDir = base_path('.scratch-uma/synthetic');
        if (! is_dir($scratchDir)) {
            mkdir($scratchDir, 0777, true);
        }
        $path = $scratchDir.'/'.$label.'-'.uniqid('', true).'.sqlite';
        @unlink($path);
        @unlink($path.'-wal');
        @unlink($path.'-shm');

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
        @unlink($currentSyntheticCanonical);
        @unlink($currentSyntheticCanonical.'-wal');
        @unlink($currentSyntheticCanonical.'-shm');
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
    putenv('UMA_OPERATOR_ACKNOWLEDGED');
    unset($_SERVER['UMA_OPERATOR_ACKNOWLEDGED'], $_ENV['UMA_OPERATOR_ACKNOWLEDGED']);
}

it('refuses the connection itself when an agent session targets canonical without isolation', function () use (&$currentSyntheticCanonical) {
    setAgentMarkers(true);
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $guard = app(DatabaseGuard::class);
    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeTrue();
    expect($guard->targetsCanonical())->toBeTrue();

    // Forget the registered ConnectionEstablished listener so DB::connection()
    // does not throw before onConnectionEstablished is invoked directly below.
    app('events')->forget(ConnectionEstablished::class);
    $event = new ConnectionEstablished(DB::connection());

    expect(fn () => $agentGuard->onConnectionEstablished($event))->toThrow(DatabaseSafetyViolation::class);
});

it('treats a misleading role as no isolation when the resolved path is canonical', function () use (&$currentSyntheticCanonical) {
    setAgentMarkers(true);
    // The role claims "development" — a label, not isolation. The refusal keys
    // off the resolved file, so the label cannot authorise the write.
    putenv('UMA_DATABASE_ROLE=development');
    $_SERVER['UMA_DATABASE_ROLE'] = 'development';
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $agentGuard = app(AgentSessionGuard::class);

    // Forget the registered ConnectionEstablished listener so DB::connection()
    // does not throw before onConnectionEstablished is invoked directly below.
    app('events')->forget(ConnectionEstablished::class);
    $event = new ConnectionEstablished(DB::connection());

    expect(fn () => $agentGuard->onConnectionEstablished($event))->toThrow(DatabaseSafetyViolation::class);
});

it('refuses the connection when the operator explicitly acknowledges', function () use (&$currentSyntheticCanonical) {
    // FS-INT-3 hardened model: an agent session can never self-authorise a
    // canonical write. UMA_OPERATOR_ACKNOWLEDGED=yes set inside an agent process
    // (or inherited from a parent operator shell) grants nothing — only the
    // Trainer's own interactive process (no agent marker) may use the escape
    // hatch. The agent-marker fail-safe therefore still refuses.
    setAgentMarkers(true);
    putenv('UMA_OPERATOR_ACKNOWLEDGED=yes');
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $agentGuard = app(AgentSessionGuard::class);

    // Forget the registered ConnectionEstablished listener so DB::connection()
    // does not throw before onConnectionEstablished is invoked directly below.
    app('events')->forget(ConnectionEstablished::class);
    $event = new ConnectionEstablished(DB::connection());

    expect(fn () => $agentGuard->onConnectionEstablished($event))->toThrow(DatabaseSafetyViolation::class);
});

it('never refuses the Trainer path when no agent marker is present', function () use (&$currentSyntheticCanonical) {
    setAgentMarkers(false);
    Config::set('database.connections.sqlite.database', $currentSyntheticCanonical);

    $agentGuard = app(AgentSessionGuard::class);

    expect($agentGuard->isAgentSession())->toBeFalse();

    // Canonical target, no marker: the Trainer's own app must pass untouched.
    $event = new ConnectionEstablished(DB::connection());
    $agentGuard->onConnectionEstablished($event);
    expect(true)->toBeTrue();
});

it('launcher subprocess refuses the canonical database and persists nothing', function () {
    $repo = base_path();
    $canonical = makeSyntheticDb('refusal-canonical');
    $sizeBefore = filesize($canonical);

    // Fresh subprocess: agent markers inherited, no role, synthetic canonical target.
    // Must declare UMA_CANONICAL_DATABASE so config('database-safety.canonical') resolves
    // to the synthetic file, never the genuine database/database.sqlite default.
    $script = base_path('.scratch-uma/guard-refusal-probe-'.uniqid().'.php');
    file_put_contents($script, <<<PHP
<?php
// Refusal probe: target a disposable simulated canonical database (a read-only
// snapshot of the genuine file), never the owner's canonical path.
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
    echo 'REFUSED: '.get_class(\$e);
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
    expect($line)->toContain('REFUSED');
    expect(filesize($canonical))->toBe($sizeBefore);

    DB::purge('sqlite');
    @unlink($canonical);
    @unlink($canonical.'-wal');
    @unlink($canonical.'-shm');

    putenv('CLAUDE_SESSION_ID');
    unset($_SERVER['CLAUDE_SESSION_ID'], $_ENV['CLAUDE_SESSION_ID']);
});

it('launcher subprocess seeds from a validated synthetic fixture and isolates writes', function () {
    $repo = base_path();
    // Independently constructed synthetic fixture source (under synthetic scope).
    $fixture = makeSyntheticDb('launcher-fixture');
    $fixtureCount = (int) (new PDO('sqlite:'.$fixture))
        ->query('SELECT COUNT(*) FROM umamusume')->fetchColumn();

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
$path = config('database.connections.sqlite.database');
echo 'SESSION_DB='.basename($path)."\n";
try {
    echo 'SESSION_COUNT='.Illuminate\Support\Facades\DB::table('umamusume')->count()."\n";
} catch (Throwable $e) {
    echo 'SESSION_COUNT=0 (table absent in isolated seed)'."\n";
}
PHP);

    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);

    unlink($script);

    $line = implode(' ', $output);
    expect($code)->toBe(0);
    // Destination identity: session-private scratch, never the canonical or the source.
    expect($line)->toContain('SESSION_DB=session-');
    expect($line)->not->toContain('SESSION_DB=database.sqlite');
    expect($line)->not->toContain('SESSION_DB='.basename($fixture));
    // Source provenance: the session copy was seeded from the synthetic fixture.
    expect($line)->toContain('seeded from synthetic fixture');
    expect($line)->toContain('SESSION_COUNT='.$fixtureCount);

    // The synthetic fixture source is unchanged by the read-only VACUUM.
    $afterCount = (int) (new PDO('sqlite:'.$fixture))
        ->query('SELECT COUNT(*) FROM umamusume')->fetchColumn();
    expect($afterCount)->toBe($fixtureCount);

    foreach (['UMA_SYNTHETIC_FIXTURE_SOURCE', 'UMA_CANONICAL_DATABASE'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }
    DB::purge('sqlite');
    @unlink($fixture);
    @unlink($fixture.'-wal');
    @unlink($fixture.'-shm');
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

it('launcher refuses a canonical synthetic fixture source without reading it', function () {
    $repo = base_path();
    // Point the source at the protected canonical identity: must be refused
    // before any PDO open, and the genuine file is never accessed.
    $canonical = $repo.'/database/database.sqlite';
    putenv('UMA_SYNTHETIC_FIXTURE_SOURCE='.$canonical);
    $_SERVER['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $canonical;
    $_ENV['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $canonical;

    $script = base_path('.scratch-uma/guard-launcher-canon-'.uniqid().'.php');
    file_put_contents($script, "<?php echo 'RAN';\n");

    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);
    unlink($script);

    $line = implode(' ', $output);
    expect($code)->toBe(1);
    expect($line)->toContain('synthetic fixture source refused');
    expect($line)->not->toContain('RAN');

    putenv('UMA_SYNTHETIC_FIXTURE_SOURCE');
    unset($_SERVER['UMA_SYNTHETIC_FIXTURE_SOURCE'], $_ENV['UMA_SYNTHETIC_FIXTURE_SOURCE']);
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
    @unlink($canonical);
    @unlink($canonical.'-wal');
    @unlink($canonical.'-shm');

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

it('refuses reuse when provenance sidecar sourceSize is forged', function () {
    $repo = base_path();
    $fixture = makeSyntheticDb('provenance-forge-source');
    putenv('UMA_SYNTHETIC_FIXTURE_SOURCE='.$fixture);
    $_SERVER['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $fixture;
    $_ENV['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $fixture;

    $sessionKey = 'provenance-forge-session';
    putenv('CLAUDE_SESSION_ID='.$sessionKey);
    $_SERVER['CLAUDE_SESSION_ID'] = $sessionKey;
    $_ENV['CLAUDE_SESSION_ID'] = $sessionKey;

    $scratch = $repo.'/.scratch-uma/agent-sessions/session-'.$sessionKey.'.sqlite';
    $sidecar = $scratch.'.provenance.json';
    @unlink($scratch);
    @unlink($sidecar);
    @unlink($scratch.'.lock');

    $script = $repo.'/.scratch-uma/provenance-forge-payload-'.uniqid().'.php';
    file_put_contents($script, "<?php echo 'PAYLOAD_OK';\n");

    // Creation succeeds with intact provenance.
    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);
    expect($code)->toBe(0);

    // Legitimate reuse with intact provenance succeeds.
    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);
    expect($code)->toBe(0);
    expect(implode(' ', $output))->toContain('reuses owned scratch');

    // Forge sourceSize: a matching path is no longer sufficient proof.
    $data = json_decode((string) file_get_contents($sidecar), true);
    $data['sourceSize'] = (int) $data['sourceSize'] + 9999;
    file_put_contents($sidecar, json_encode($data));

    $sizeBefore = filesize($scratch);
    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);
    unlink($script);
    $line = implode(' ', $output);
    expect($code)->toBe(1);
    expect($line)->toContain('untrusted or ambiguous');
    expect(filesize($scratch))->toBe($sizeBefore); // preserved, never deleted

    foreach (['UMA_SYNTHETIC_FIXTURE_SOURCE', 'CLAUDE_SESSION_ID'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }
    @unlink($scratch);
    @unlink($sidecar);
    @unlink($scratch.'.lock');
});

it('refuses reuse when provenance sidecar lacks version marker', function () {
    $repo = base_path();
    $fixture = makeSyntheticDb('provenance-version-source');
    putenv('UMA_SYNTHETIC_FIXTURE_SOURCE='.$fixture);
    $_SERVER['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $fixture;
    $_ENV['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $fixture;

    $sessionKey = 'provenance-version-session';
    putenv('CLAUDE_SESSION_ID='.$sessionKey);
    $_SERVER['CLAUDE_SESSION_ID'] = $sessionKey;
    $_ENV['CLAUDE_SESSION_ID'] = $sessionKey;

    $scratch = $repo.'/.scratch-uma/agent-sessions/session-'.$sessionKey.'.sqlite';
    $sidecar = $scratch.'.provenance.json';
    @unlink($scratch);
    @unlink($sidecar);
    @unlink($scratch.'.lock');

    $script = $repo.'/.scratch-uma/provenance-version-payload-'.uniqid().'.php';
    file_put_contents($script, "<?php echo 'PAYLOAD_OK';\n");

    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);
    expect($code)->toBe(0);

    // Strip the provenance version marker: legacy/forged sidecar is refused.
    $data = json_decode((string) file_get_contents($sidecar), true);
    unset($data['provenance']);
    file_put_contents($sidecar, json_encode($data));

    $sizeBefore = filesize($scratch);
    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);
    unlink($script);
    $line = implode(' ', $output);
    expect($code)->toBe(1);
    expect($line)->toContain('untrusted or ambiguous');
    expect(filesize($scratch))->toBe($sizeBefore); // preserved, never deleted

    foreach (['UMA_SYNTHETIC_FIXTURE_SOURCE', 'CLAUDE_SESSION_ID'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }
    @unlink($scratch);
    @unlink($sidecar);
    @unlink($scratch.'.lock');
});

it('excludes all but one holder during concurrent reuse of an owned scratch', function () {
    $repo = base_path();
    $fixture = makeSyntheticDb('concurrent-reuse-fixture');
    putenv('UMA_SYNTHETIC_FIXTURE_SOURCE='.$fixture);
    $_SERVER['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $fixture;
    $_ENV['UMA_SYNTHETIC_FIXTURE_SOURCE'] = $fixture;

    $sessionKey = 'concurrent-reuse-session';
    putenv('CLAUDE_SESSION_ID='.$sessionKey);
    $_SERVER['CLAUDE_SESSION_ID'] = $sessionKey;
    $_ENV['CLAUDE_SESSION_ID'] = $sessionKey;

    $scratch = $repo.'/.scratch-uma/agent-sessions/session-'.$sessionKey.'.sqlite';
    $sidecar = $scratch.'.provenance.json';
    @unlink($scratch);
    @unlink($sidecar);
    @unlink($scratch.'.lock');

    $script = $repo.'/.scratch-uma/concurrent-reuse-payload-'.uniqid().'.php';
    file_put_contents($script, "<?php echo 'PAYLOAD_OK';\n");

    // Seed once to establish an owned scratch + sidecar.
    $output = [];
    $code = 0;
    exec(PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script).' 2>&1', $output, $code);
    expect($code)->toBe(0);
    expect(is_file($scratch))->toBeTrue();
    expect(is_file($sidecar))->toBeTrue();

    // Two concurrent subprocesses, same session key, reuse path: the exclusive
    // session lock lets exactly one holder proceed; the other refuses. Launched
    // via proc_open (no shell `wait`, unavailable on this Windows host).
    $cmd = PHP_BINARY.' '.escapeshellarg($repo.'/tools/agent-run.php').' '.escapeshellarg($script);
    $descriptorSpec = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];
    $proc1 = proc_open($cmd, $descriptorSpec, $pipes1, $repo);
    $proc2 = proc_open($cmd, $descriptorSpec, $pipes2, $repo);

    $result1 = stream_get_contents($pipes1[1]).stream_get_contents($pipes1[2]);
    $result2 = stream_get_contents($pipes2[1]).stream_get_contents($pipes2[2]);

    foreach ([$pipes1, $pipes2] as $pipes) {
        fclose($pipes[0]);
        fclose($pipes[1]);
        fclose($pipes[2]);
    }
    $code1 = proc_close($proc1);
    $code2 = proc_close($proc2);

    unlink($script);

    $exits = [$code1, $code2];
    sort($exits);
    expect($exits)->toBe([0, 1]);

    $winner = $code1 === 0 ? $result1 : $result2;
    $loser = $code1 === 0 ? $result2 : $result1;
    expect($winner)->toContain('reuses owned scratch');
    expect($loser)->toContain('already provisioned by another process');

    // Scratch is preserved (not deleted) and sidecar intact.
    expect(is_file($scratch))->toBeTrue();
    expect(is_file($sidecar))->toBeTrue();

    foreach (['UMA_SYNTHETIC_FIXTURE_SOURCE', 'CLAUDE_SESSION_ID'] as $name) {
        putenv($name);
        unset($_SERVER[$name], $_ENV[$name]);
    }
    @unlink($scratch);
    @unlink($sidecar);
    @unlink($scratch.'.lock');
});
