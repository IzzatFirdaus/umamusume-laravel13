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
$repo = dirname(__DIR__);

/**
 * Read an environment variable with `getenv()`'s `false` (unset) normalised
 * to `null`, so "not set" is identical across $_SERVER, $_ENV and `getenv()`.
 * An empty value in one source does not hide a non-empty value in another.
 */
function envString(string $name): ?string
{
    foreach ([$_SERVER[$name] ?? null, $_ENV[$name] ?? null, getenv($name)] as $value) {
        if (is_string($value) && $value !== '') {
            return $value;
        }
    }

    return null;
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
if ((! is_dir($scratchDir) && ! mkdir($scratchDir, 0700, true) && ! is_dir($scratchDir))
    || realpath($scratchDir) !== realpath($repo).DIRECTORY_SEPARATOR.'.scratch-uma'.DIRECTORY_SEPARATOR.'agent-sessions') {
    fwrite(STDERR, "[agent-run] scratch directory is outside its disposable scope; refusing\n");
    exit(1);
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

// Clear inherited connection selectors before Laravel reads configuration.
$override = envString('UMA_CANONICAL_DATABASE');
foreach (['UMA_CANONICAL_DATABASE', 'DB_URL'] as $name) {
    unset($_SERVER[$name], $_ENV[$name]);
    putenv($name);
}

foreach ([
    'DB_CONNECTION' => 'sqlite',
    'DB_URL' => '',
    'UMA_DATABASE_ROLE' => 'test',
    'DB_DATABASE' => $scratch,
    'UMA_EXPECTED_DATABASE' => $scratch,
] as $name => $value) {
    $_SERVER[$name] = $_ENV[$name] = $value;
    putenv($name.'='.$value);
}

$app->make(Kernel::class)->bootstrap();
$guard = $app->make(DatabaseGuard::class);
$guard->assertNoConfigurationCache('agent-run');
$guard->assertIsolatedContext('agent-run');
if ($override !== null && ! $guard->isSyntheticScoped($override)) {
    throw new DatabaseSafetyViolation('UMA_CANONICAL_DATABASE override is outside synthetic fixture scope.');
}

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
if (file_exists($scratch) || is_link($scratch)) {
    // OD-I: an existing isolated target must already be a readable SQLite
    // database. A zero-byte, truncated or non-SQLite file is refused before any
    // write, so a corrupt session can never be handed to the payload as if it
    // had been provisioned (fail closed, existence checked before -Write).
    if (is_link($scratch) || ! is_file($scratch) || ! is_readable($scratch)) {
        fwrite(STDERR, "[agent-run] scratch destination is not a readable file; refusing\n");
        exit(1);
    }
    if (! sessionOwnsScratch($scratch, $sessionKey, $sourcePath)) {
        fwrite(STDERR, "[agent-run] scratch destination is untrusted or ambiguous; refusing without opening or deleting\n");
        exit(1);
    }
    $header = file_get_contents($scratch, false, null, 0, 16);
    if ($header !== "SQLite format 3\x00") {
        fwrite(STDERR, "[agent-run] scratch destination is corrupt or not a SQLite database; refusing\n");
        exit(1);
    }
    echo "[agent-run] session {$sessionKey} reuses owned scratch at {$scratch}\n";
} else {
    // Seed from the validated synthetic fixture (fail-closed if no source).
    if ($sourcePath === null) {
        fwrite(STDERR, '[agent-run] synthetic fixture source refused: '.($sourceRefused ?? 'no synthetic fixture source configured')."\n");
        exit(1);
    }

    // Build in a directory allocated exclusively to this invocation. Roll
    // back only published paths that still identify our private staged files.
    $staging = $scratchDir.'/.seed-'.bin2hex(random_bytes(16));
    if (! mkdir($staging, 0700)) {
        throw new RuntimeException('Unable to allocate private scratch staging.');
    }

    $seed = $staging.'/seed.sqlite';
    $receipt = $staging.'/provenance.json';
    $published = [];
    try {
        $source = new PDO('sqlite:'.$sourcePath, null, null, [PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READONLY]);
        $source->exec("VACUUM INTO '".str_replace("'", "''", $seed)."'");
        $source = null;
        writeProvenance($receipt, $scratch, $sessionKey, $sourcePath, $seed);

        // A hard link publishes without replacing an existing path. Retain an
        // ownership anchor so replacing the published path cannot recycle the
        // original file identity while its receipt is still in use.
        // Publish the database last so normal readers cannot see it before
        // both pieces of its ownership record exist.
        foreach ([$scratch.'.anchor' => $seed, $scratch.'.provenance.json' => $receipt, $scratch => $seed] as $destination => $staged) {
            if (! link($staged, $destination)) {
                throw new RuntimeException('Could not publish a new owned scratch without replacing existing files.');
            }
            $published[$destination] = $staged;
        }
        if (! sessionOwnsScratch($scratch, $sessionKey, $sourcePath)) {
            throw new RuntimeException('Unable to verify published scratch ownership.');
        }
    } catch (Throwable $e) {
        $seedFailure = $e->getMessage();
        foreach (array_reverse($published, true) as $destination => $staged) {
            $identity = scratchIdentity($staged);
            if ($identity !== null && scratchIdentity($destination) === $identity) {
                unlink($destination);
            }
        }
    } finally {
        foreach ([$seed, $seed.'-journal', $seed.'-wal', $seed.'-shm', $receipt] as $file) {
            if (is_file($file) && ! is_link($file)) {
                unlink($file);
            }
        }
        rmdir($staging);
    }
    if (isset($seedFailure)) {
        fwrite(STDERR, '[agent-run] seeding from the synthetic fixture failed: '.$seedFailure."\n");
        exit(1);
    }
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

    $identity = scratchIdentity($scratch);
    $anchor = scratchIdentity($scratch.'.anchor');

    // Compare separators-normalised: on Windows base_path() mixes \\ and / in the
    // same string, and the receipt is written from a different mix, so a raw
    // === refused an owned scratch forever (measured 2026-12-08: recorded
    // D:\\.../.scratch-uma/... vs computed D:\\...\\.scratch-uma/...).
    $normalize = static fn (mixed $path): mixed => is_string($path) ? str_replace('\\', '/', $path) : $path;

    return $normalize($data['scratchPath'] ?? null) === $normalize($scratch)
        && $identity !== null
        && $identity === $anchor
        && $identity === ($data['identity'] ?? null);
}

/** @return array{device: int, inode: int}|null */
function scratchIdentity(string $path): ?array
{
    clearstatcache(true, $path);
    $stat = is_file($path) && ! is_link($path) ? stat($path) : false;

    return $stat === false || $stat['ino'] === 0
        ? null
        : ['device' => $stat['dev'], 'inode' => $stat['ino']];
}

function writeProvenance(string $receipt, string $scratch, string $sessionKey, string $sourcePath, string $seed): void
{
    $identity = scratchIdentity($seed);
    if ($identity === null) {
        throw new RuntimeException('Scratch filesystem cannot establish a stable file identity.');
    }

    $data = [
        'sessionKey' => $sessionKey,
        'sourcePath' => $sourcePath,
        'scratchPath' => $scratch,
        'identity' => $identity,
        'seededAt' => (new DateTimeImmutable)->format(DateTimeImmutable::ATOM),
    ];
    $contents = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    if (file_put_contents($receipt, $contents) !== strlen($contents)) {
        throw new RuntimeException('Unable to write the scratch ownership receipt.');
    }
}
