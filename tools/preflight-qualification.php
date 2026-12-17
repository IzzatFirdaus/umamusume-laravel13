<?php

declare(strict_types=1);

/**
 * Qualification pre-flight (B02-08, hardened per B02-C04): timed read-only
 * probes against an explicit synthetic fixture, never the development database.
 * Standalone CLI: no Laravel boot, no vendor autoload. The fixture is opened
 * read-only (SQLITE_OPEN_READONLY); nothing is created, written or migrated.
 * SQLite sidecar files (-wal / -shm) are not opened for writing: the measured
 * query is a plain SELECT and the handle is read-only.
 *
 * Usage:
 *   php tools/preflight-qualification.php --fixture=<abs path> [--samples=<int>]
 *       [--expected-sha256=<64 hex>] [--witness=<id>]
 *       [--comparability=<verified|unsupported>]
 *
 * Technical timing classification (separate from the overall disposition):
 *   qualified   every sample <= 500 ms   (qualification ceiling)
 *   unqualified worst sample > 500 ms and < 2000 ms
 *   contended   worst sample >= 2000 ms  (contention diagnostic; historical 3417 ms)
 *   invalid     non-finite or negative timing, failed fetch, empty sample set
 *
 * Overall qualification disposition:
 *   'qualified' only when the timing class is qualified AND a witness id is
 *   present AND comparability is verified AND the fixture identity is unchanged
 *   across the measurement AND every requested sample was recorded. Otherwise
 *   one of: 'invalid', 'blocked_identity_changed', 'blocked_measurement_incomplete',
 *   'blocked_comparability_unsupported', 'blocked_no_witness', 'unqualified',
 *   'contended'.
 *
 * Exit codes:
 *   0 qualified   overall disposition qualified
 *   1 unqualified or blocked prerequisite
 *   2 usage or fixture validation error (missing flag, bad sample count, bad
 *     expected hash format, hash failure before measurement, outside synthetic
 *     scope, missing file, expected hash mismatch, unknown comparability value)
 *   3 fixture open, schema, query, measurement integrity error (invalid timing,
 *     empty fetch, fixture changed or hash failure after measurement)
 *   4 contended   worst sample >= 2000 ms
 */
const PREFLIGHT_QUALIFICATION_MS = 500.0;

const PREFLIGHT_CONTENTION_MS = 2000.0;

const PREFLIGHT_DEFAULT_SAMPLES = 5;

const PREFLIGHT_MAX_SAMPLES = 10000;

function preflight_normalize_path(string $path): string
{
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
}

function preflight_is_absolute_path(string $path): bool
{
    $path = str_replace('\\', '/', $path);

    return str_starts_with($path, '/') || preg_match('#^[A-Za-z]:/#', $path) === 1;
}

/**
 * Parse --samples. null or '' means the default (5). Invalid input throws
 * InvalidArgumentException: non-digit, negative, zero, float, whitespace,
 * overflowing numbers or values above the cap.
 */
function preflight_parse_samples(?string $raw): int
{
    if ($raw === null || $raw === '') {
        return PREFLIGHT_DEFAULT_SAMPLES;
    }

    if (preg_match('/^[0-9]+$/', $raw) !== 1) {
        throw new InvalidArgumentException('--samples must be an integer between 1 and 10000');
    }

    $trimmed = ltrim($raw, '0');
    if ($trimmed === '' || strlen($trimmed) > 5) {
        throw new InvalidArgumentException('--samples must be an integer between 1 and 10000');
    }

    $value = (int) $trimmed;
    if ($value < 1 || $value > PREFLIGHT_MAX_SAMPLES) {
        throw new InvalidArgumentException('--samples must be an integer between 1 and 10000');
    }

    return $value;
}

function preflight_validate_timing(mixed $ms): bool
{
    return (is_int($ms) || is_float($ms)) && is_finite((float) $ms) && $ms >= 0;
}

function preflight_classify(mixed $ms): string
{
    if (! preflight_validate_timing($ms)) {
        return 'invalid';
    }

    $ms = (float) $ms;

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
        'invalid' => 3,
        default => 2,
    };
}

/**
 * A failed fetch (false / null / empty array) is an incomplete measurement and
 * is refused fail-closed.
 */
function preflight_fetch_ok(mixed $row): bool
{
    return $row !== false && ! empty($row);
}

/**
 * @param  list<string>  $columns  column names from PRAGMA table_info(training_runs)
 */
function preflight_schema_ok(array $columns): bool
{
    return in_array('id', $columns, true);
}

function preflight_sha256_format_ok(string $hex): bool
{
    return preg_match('/^[0-9a-f]{64}$/', $hex) === 1;
}

function preflight_sha256_ok(string $expected, string $actual): bool
{
    return preflight_sha256_format_ok($expected)
        && preflight_sha256_format_ok($actual)
        && hash_equals($expected, $actual);
}

function preflight_hash_ok(mixed $hash): bool
{
    return is_string($hash) && preflight_sha256_format_ok($hash);
}

/**
 * Same-file identity: normalised absolute path equality plus inode/dev match
 * when both paths exist (hard-link alias), mirroring DatabaseGuard::sameFile().
 * Relative paths are never the same file (fail closed).
 */
function preflight_same_file(string $a, string $b): bool
{
    if (! preflight_is_absolute_path($a) || ! preflight_is_absolute_path($b)) {
        return false;
    }

    $na = preflight_normalize_path($a);
    $nb = preflight_normalize_path($b);

    if (strcasecmp($na, $nb) === 0) {
        return true;
    }

    if (file_exists($a) && file_exists($b)) {
        $statA = @stat($a);
        $statB = @stat($b);
        if (is_array($statA) && is_array($statB)
            && $statA['ino'] === $statB['ino']
            && $statA['dev'] === $statB['dev']) {
            return true;
        }
    }

    return false;
}

/**
 * @param  array{sha256: string|null, size: int, ino: int, dev: int}  $before
 * @param  array{sha256: string|null, size: int, ino: int, dev: int}  $after
 */
function preflight_identity_unchanged(array $before, array $after): bool
{
    if (! preflight_hash_ok($before['sha256'] ?? null) || ! preflight_hash_ok($after['sha256'] ?? null)) {
        return false;
    }

    return $before['sha256'] === $after['sha256']
        && $before['size'] === $after['size']
        && $before['ino'] === $after['ino']
        && $before['dev'] === $after['dev'];
}

function preflight_measurement_complete(int $requested, int $recorded): bool
{
    return $requested >= 1 && $recorded === $requested;
}

/**
 * @param  list<float>  $samples
 */
function preflight_worst_classification(array $samples): string
{
    if ($samples === []) {
        return 'invalid';
    }

    $worst = 'qualified';
    $rank = ['qualified' => 0, 'unqualified' => 1, 'contended' => 2, 'invalid' => 3];
    foreach ($samples as $sample) {
        $class = preflight_classify($sample);
        if ($rank[$class] > $rank[$worst]) {
            $worst = $class;
        }
    }

    return $worst;
}

function preflight_disposition(
    string $timingClass,
    bool $witnessPresent,
    bool $comparabilityVerified,
    bool $identityOk,
    bool $measurementComplete,
): string {
    if ($timingClass === 'invalid') {
        return 'invalid';
    }
    if (! $identityOk) {
        return 'blocked_identity_changed';
    }
    if (! $measurementComplete) {
        return 'blocked_measurement_incomplete';
    }
    if (! $comparabilityVerified) {
        return 'blocked_comparability_unsupported';
    }
    if (! $witnessPresent) {
        return 'blocked_no_witness';
    }

    return $timingClass;
}

function preflight_disposition_exit_code(string $disposition): int
{
    return match ($disposition) {
        'qualified' => 0,
        'contended' => 4,
        'invalid' => 3,
        default => 1,
    };
}

/**
 * @return array{fixture: string}|array{error: string}
 */
function preflight_validate_fixture(string $repoRoot, string $fixture): array
{
    if (! preflight_is_absolute_path($fixture)) {
        return ['error' => 'fixture must be an absolute path'];
    }

    $realRoot = realpath($repoRoot);
    if ($realRoot === false) {
        return ['error' => 'repository root does not resolve'];
    }
    // realpath() returns platform separators (backslashes on Windows); both
    // sides are normalised before any comparison.
    $root = preflight_normalize_path($realRoot);
    $scope = $root.'/.scratch-uma/synthetic';
    $canonical = $root.'/database/database.sqlite';

    $realFixture = realpath($fixture);
    if ($realFixture === false || ! is_file($realFixture)) {
        return ['error' => 'fixture file does not exist'];
    }
    $resolved = preflight_normalize_path($realFixture);

    if (preflight_same_file($resolved, $canonical)) {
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
    $samples = PREFLIGHT_DEFAULT_SAMPLES;
    $expectedSha256 = null;
    $witness = null;
    $comparability = 'unsupported';

    foreach (array_slice($argv, 1) as $arg) {
        if (str_starts_with($arg, '--fixture=')) {
            $fixture = substr($arg, strlen('--fixture='));
        } elseif (str_starts_with($arg, '--samples=')) {
            try {
                $samples = preflight_parse_samples(substr($arg, strlen('--samples=')));
            } catch (InvalidArgumentException $e) {
                fwrite(STDERR, 'preflight-qualification: '.$e->getMessage()."\n");

                return 2;
            }
        } elseif (str_starts_with($arg, '--expected-sha256=')) {
            $expectedSha256 = substr($arg, strlen('--expected-sha256='));
            if (! preflight_sha256_format_ok($expectedSha256)) {
                fwrite(STDERR, "preflight-qualification: --expected-sha256 must be 64 lowercase hex characters\n");

                return 2;
            }
        } elseif (str_starts_with($arg, '--witness=')) {
            $witness = substr($arg, strlen('--witness='));
        } elseif (str_starts_with($arg, '--comparability=')) {
            $comparability = substr($arg, strlen('--comparability='));
            if (! in_array($comparability, ['verified', 'unsupported'], true)) {
                fwrite(STDERR, "preflight-qualification: --comparability must be verified or unsupported\n");

                return 2;
            }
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
    $witnessPresent = is_string($witness) && $witness !== '';
    $comparabilityVerified = $comparability === 'verified';

    $beforeHash = hash_file('sha256', $fixture);
    if (! preflight_hash_ok($beforeHash)) {
        fwrite(STDERR, "preflight-qualification: fixture hash could not be computed\n");

        return 2;
    }
    if ($expectedSha256 !== null && ! preflight_sha256_ok($expectedSha256, $beforeHash)) {
        fwrite(STDERR, "preflight-qualification: fixture hash does not match --expected-sha256\n");

        return 2;
    }
    $beforeStat = @stat($fixture);
    if (! is_array($beforeStat)) {
        fwrite(STDERR, "preflight-qualification: fixture stat could not be read\n");

        return 2;
    }
    $before = ['sha256' => $beforeHash, 'size' => (int) $beforeStat['size'], 'ino' => (int) $beforeStat['ino'], 'dev' => (int) $beforeStat['dev']];

    $openMs = null;
    $timings = [];
    $schemaOk = false;
    $fetchOk = true;

    try {
        $openStart = microtime(true);
        $pdo = new PDO('sqlite:'.$fixture, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READONLY,
        ]);
        $openMs = (microtime(true) - $openStart) * 1000.0;

        $columns = $pdo->query('PRAGMA table_info(training_runs)')->fetchAll(PDO::FETCH_ASSOC);
        $schemaOk = preflight_schema_ok(array_column($columns, 'name'));
        if (! $schemaOk) {
            fwrite(STDERR, "preflight-qualification: training_runs(id) schema check failed\n");

            return 3;
        }

        for ($i = 0; $i < $samples; $i++) {
            $start = microtime(true);
            $statement = $pdo->query('SELECT id FROM training_runs LIMIT 1');
            $row = $statement->fetch();
            $timings[] = (microtime(true) - $start) * 1000.0;
            if (! preflight_fetch_ok($row)) {
                $fetchOk = false;
            }
        }
    } catch (Throwable $e) {
        fwrite(STDERR, 'preflight-qualification: '.$e->getMessage()."\n");

        return 3;
    }

    $afterHash = hash_file('sha256', $fixture);
    $afterStat = @stat($fixture);
    $identityOk = preflight_hash_ok($afterHash) && is_array($afterStat)
        && preflight_identity_unchanged($before, [
            'sha256' => $afterHash,
            'size' => (int) $afterStat['size'],
            'ino' => (int) $afterStat['ino'],
            'dev' => (int) $afterStat['dev'],
        ]);

    $measurementComplete = preflight_measurement_complete($samples, count($timings)) && $fetchOk;
    $technicalClass = $fetchOk ? preflight_worst_classification($timings) : 'invalid';

    $disposition = preflight_disposition(
        $technicalClass,
        $witnessPresent,
        $comparabilityVerified,
        $identityOk,
        $measurementComplete,
    );
    $exitCode = preflight_disposition_exit_code($disposition);

    $report = [
        'fixture' => $fixture,
        'fixture_sha256' => $afterHash === false ? null : $afterHash,
        'samples' => $samples,
        'sample_ms' => array_map(static fn (float $ms): float => $ms, $timings),
        'max_ms' => $timings === [] ? null : max($timings),
        'open_ms' => $openMs,
        'technical_classification' => $technicalClass,
        'classification' => $technicalClass,
        'prerequisites' => [
            'witness_present' => $witnessPresent,
            'comparability_verified' => $comparabilityVerified,
            'identity_unchanged' => $identityOk,
            'measurement_complete' => $measurementComplete,
            'schema_ok' => $schemaOk,
        ],
        'overall_disposition' => $disposition,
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
