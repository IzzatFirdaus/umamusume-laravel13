<?php

/**
 * Fail-safe launcher for agent-oriented PHP execution (brief C: safe commands
 * for every agent).
 *
 * Guards `php tools/agent-run.php` sessions — Tinker experiments, factory
 * sweeps, fixture generators, diagnostic scripts — by refusing to run anything
 * while the process targets the canonical development database without
 * isolation. The refusal happens before the payload runs, so nothing can
 * mutate the file first.
 *
 * Usage (payload is a PHP file path or `--tinker`):
 *
 *   php tools/agent-run.php path/to/script.php            # run with forced isolation
 *   php tools/agent-run.php --tinker                       # isolated tinker shell
 *
 * Isolation established here:
 *   UMA_DATABASE_ROLE   = test          (activates every DatabaseGuard rule)
 *   DB_DATABASE         = .scratch-uma/agent-sessions/<session-id>.sqlite
 *                         (absolute, session-private, never the canonical file)
 *   UMA_EXPECTED_DATABASE = same path   (positive identity check at boot)
 *
 * The scratch database is seeded from a validated, independently constructed
 * synthetic fixture (never the genuine canonical file) when it does not exist
 * yet, so the session sees only disposable data. The source is refused
 * fail-closed before any PDO open if it is absent, non-absolute, out of the
 * synthetic scope, or names the canonical file.
 *
 * The canonical file is never opened by this launcher: the copy is made with
 * SQLite's `VACUUM INTO` from the synthetic fixture source only.
 */

use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$guard = $app->make(DatabaseGuard::class);

$repo = dirname(__DIR__);

/**
 * Read an environment variable with `getenv()`'s `false` (unset) normalised
 * to `null`, so "not set" is identical across $_SERVER, $_ENV and `getenv()`.
 * Returns null when the variable is absent or not a string; empty strings are
 * preserved because callers treat '' as unset explicitly.
 */
function envString(string $name): ?string
{
    if (isset($_SERVER[$name]) && is_string($_SERVER[$name])) {
        return $_SERVER[$name];
    }

    if (isset($_ENV[$name]) && is_string($_ENV[$name])) {
        return $_ENV[$name];
    }

    $value = getenv($name);

    return is_string($value) ? $value : null;
}

// UMA_CANONICAL_DATABASE is never honored here: the canonical identity is
// hardcoded in config/database-safety.php and must not be env-overridable.
// Any caller-supplied value is stripped below (fail-closed synthetic scope
// validation) before the guard reads config.

// Session identity: the agent session marker when present, else the PID, so
// concurrent agent sessions never share a scratch file (acceptance test G.7).
$sessionId = null;
foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
    foreach ([$_SERVER[$marker] ?? null, $_ENV[$marker] ?? null, getenv($marker)] as $value) {
        if (is_string($value) && $value !== '') {
            $sessionId = $value;
            break 2;
        }
    }
}
// The whole marker is hashed, never truncated: two distinct markers sharing an
// 8-character prefix must not select the same session file, because sharing the
// path also shares the database (one session reads and writes another's state).
$sessionKey = $sessionId !== null
    ? substr(hash('sha256', (string) $sessionId), 0, 16)
    : 'pid-'.getmypid().'-'.uniqid('', true);

$scratchDir = $repo.'/.scratch-uma/agent-sessions';
if (! is_dir($scratchDir)) {
    mkdir($scratchDir, 0777, true);
}

$scratch = $scratchDir.'/session-'.$sessionKey.'.sqlite';
// Strip any operator-authorisation variables the agent process may have
// inherited from its parent shell. An agent child carrying UMA_OPERATOR_ACKNOWLEDGED=yes
// and UMA_ALLOW_CANONICAL_DESTRUCTIVE=true must not gain canonical write or
// destructive access merely by inheritance (FS-INT-3 Check #4). Only the Trainer's
// own interactive process (no agent marker) may set these.
foreach (['UMA_OPERATOR_ACKNOWLEDGED', 'UMA_ALLOW_CANONICAL_DESTRUCTIVE'] as $var) {
    unset($_SERVER[$var]);
    unset($_ENV[$var]);
    putenv($var);
}

// Strip UMA_CANONICAL_DATABASE before the guard reads config: caller-controlled
// env must not redefine the protected canonical identity. Fail-closed: if a
// synthetic override is supplied, it must resolve under `.scratch-uma/synthetic/`,
// otherwise the launcher refuses to run.
foreach (['UMA_CANONICAL_DATABASE'] as $var) {
    $val = envString($var);
    unset($_SERVER[$var]);
    unset($_ENV[$var]);
    putenv($var);
    if ($val !== null && $val !== '') {
        if (! $guard->isSyntheticScoped($val)) {
            throw new DatabaseSafetyViolation(
                'UMA_CANONICAL_DATABASE override ['.$val.'] is not under synthetic fixture scope '
                .$guard->syntheticFixturePath().'. Only `.scratch-uma/synthetic/` paths are accepted.'
            );
        }
    }
}

putenv('UMA_DATABASE_ROLE=test');
putenv('DB_DATABASE='.$scratch);
putenv('UMA_EXPECTED_DATABASE='.$scratch);
$_SERVER['UMA_DATABASE_ROLE'] = 'test';
$_SERVER['DB_DATABASE'] = $scratch;
$_SERVER['UMA_EXPECTED_DATABASE'] = $scratch;
$_ENV['UMA_DATABASE_ROLE'] = 'test';
$_ENV['DB_DATABASE'] = $scratch;
$_ENV['UMA_EXPECTED_DATABASE'] = $scratch;

// Config was already resolved at bootstrap, so re-bind the connection config to
// the scratch path before anything opens it.
config(['database.connections.sqlite.database' => $scratch]);

// Validate the destination before any file is created or opened: the session
// scratch must be absolute, must not name the protected canonical file, and
// must not be aliased (hardlink / symlink / junction / case) to the synthetic
// fixture source or the expected database. Fail closed: an untrusted,
// ambiguous or canonical-linked destination is refused without being opened
// or deleted.
if (! $guard->isAbsolute($scratch)) {
    fwrite(STDERR, "[agent-run] scratch destination is not absolute; refusing\n");
    exit(1);
}
if ($guard->sameFile($scratch, $guard->canonicalPath())) {
    fwrite(STDERR, "[agent-run] scratch destination names the canonical database; refusing\n");
    exit(1);
}

// Resolve the validated synthetic fixture source (fail-closed). Path
// validation only — no PDO handle is opened here — so it is safe to resolve
// even when reusing an owned scratch, which we need for the provenance check.
$sourcePath = null;
$sourceRefused = null;
try {
    $sourcePath = $guard->assertSyntheticFixtureSource();
} catch (DatabaseSafetyViolation $e) {
    $sourceRefused = $e->getMessage();
    $sourcePath = null;
}
if ($sourcePath !== null && $guard->sameFile($scratch, $sourcePath)) {
    fwrite(STDERR, "[agent-run] scratch destination aliases the synthetic fixture source; refusing\n");
    exit(1);
}

// Session ownership / provenance. Reuse an existing scratch only when this
// session seeded it from the validated synthetic fixture (recorded in a
// provenance sidecar). An untrusted, ambiguous or canonical-linked destination
// is refused without being opened or deleted — never unlinked.
if (file_exists($scratch)) {
    // OD-I: an existing isolated target must already be a readable SQLite
    // database. A zero-byte, truncated or non-SQLite file is refused before any
    // write, so a corrupt session can never be handed to the payload as if it
    // had been provisioned (fail closed, existence checked before -Write).
    if (! is_file($scratch) || ! is_readable($scratch)) {
        fwrite(STDERR, "[agent-run] scratch destination is not a readable file; refusing\n");
        exit(1);
    }
    $header = file_get_contents($scratch, false, null, 0, 16);
    if ($header === false || $header !== "SQLite format 3\x00") {
        fwrite(STDERR, "[agent-run] scratch destination is corrupt or not a SQLite database; refusing\n");
        exit(1);
    }
    if (! sessionOwnsScratch($scratch, $sessionKey, $sourcePath)) {
        fwrite(STDERR, "[agent-run] scratch destination is untrusted or ambiguous; refusing without opening or deleting\n");
        exit(1);
    }
    echo "[agent-run] session {$sessionKey} reuses owned scratch at {$scratch}\n";
} else {
    // Seed from the validated synthetic fixture (fail-closed if no source).
    if ($sourcePath === null) {
        fwrite(STDERR, '[agent-run] synthetic fixture source refused: '.($sourceRefused ?? 'no synthetic fixture source configured')."\n");
        exit(1);
    }

    // A failed seed must not leave a partial destination behind: an unowned
    // half-written session file is litter that every later run refuses, and
    // deleting it later would destroy recovery evidence. Purge it here, where
    // this run is the only possible owner.
    try {
        $source = new PDO('sqlite:'.$sourcePath, null, null, [PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READONLY]);
        $source->exec("VACUUM INTO '".str_replace("'", "''", $scratch)."'");
        $source = null;
    } catch (Throwable $e) {
        foreach ([$scratch, $scratch.'-wal', $scratch.'-shm', $scratch.'.provenance.json'] as $partial) {
            if (is_file($partial) && ! is_link($partial)) {
                @unlink($partial);
            }
        }
        fwrite(STDERR, '[agent-run] seeding from the synthetic fixture failed: '.$e->getMessage()."\n");
        exit(1);
    }
    writeProvenance($scratch, $sessionKey, $sourcePath);
    echo "[agent-run] session copy seeded from synthetic fixture\n";
}

echo "[agent-run] session {$sessionKey} isolated at {$scratch}\n";
// Prove the identity before handing control to the payload.
$check = $app->make(Kernel::class)->call('uma:db-guard');
if ($check !== 0) {
    fwrite(STDERR, "[agent-run] pre-flight failed; refusing to run payload\n");
    exit(1);
}

// Dispatch the payload as an artisan command so it boots with the isolated env.
$kernel = $app->make(Kernel::class);

$args = array_slice($argv, 1);
if (($args[0] ?? '') === '--tinker') {
    $status = $kernel->call('tinker');
} elseif (($args[0] ?? '') === '--migrate-fresh') {
    $status = $kernel->call('migrate:fresh');
} elseif (($args[0] ?? '') !== '' && is_file($args[0])) {
    // Run a PHP script inside the isolated environment.
    $status = 0;
    try {
        require $args[0];
    } catch (Throwable $e) {
        fwrite(STDERR, '[agent-run] payload failed: '.$e->getMessage()."\n");
        $status = 1;
    }
} else {
    fwrite(STDERR, "usage: php tools/agent-run.php <script.php | --tinker | --migrate-fresh>\n");
    exit(2);
}

exit($status ?? 0);

/**
 * Whether this session owns an existing scratch file. Ownership is proven only
 * by a provenance sidecar we wrote when seeding: matching session key and
 * source path. `SELECT 1` (or any content read) is not provenance proof — a
 * stale/corrupt/alien file is refused without being opened or deleted.
 */
function sessionOwnsScratch(string $scratch, string $sessionKey, ?string $sourcePath): bool
{
    $sidecar = $scratch.'.provenance.json';
    if (! is_file($sidecar) || is_link($sidecar)) {
        return false;
    }

    $data = json_decode((string) file_get_contents($sidecar), true);

    if (! is_array($data)) {
        return false;
    }

    if (! isset($data['sessionKey']) || $data['sessionKey'] !== $sessionKey) {
        return false;
    }

    if ($sourcePath === null || ! isset($data['sourcePath']) || $data['sourcePath'] !== $sourcePath) {
        return false;
    }

    return true;
}

/**
 * Write the provenance sidecar for a freshly seeded scratch file so a later
 * invocation can prove session ownership without opening the database.
 */
function writeProvenance(string $scratch, string $sessionKey, string $sourcePath): void
{
    $sidecar = $scratch.'.provenance.json';
    $data = [
        'sessionKey' => $sessionKey,
        'sourcePath' => $sourcePath,
        'scratchPath' => $scratch,
        'seededAt' => (new DateTimeImmutable)->format(DateTimeImmutable::ATOM),
    ];
    file_put_contents($sidecar, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}
