<?php

declare(strict_types=1);

namespace Tests\Support;

use RuntimeException;

/**
 * Model B disposable boundary harness (B02-07).
 *
 * Test-only, dependency-free, no Laravel boot and no child processes. It never
 * creates a fixture database; it validates that a synthetic fixture path sits
 * inside the disposable `.scratch-uma/synthetic/` scope and never names the
 * canonical database, allocates a run-scoped private directory with an
 * exclusive lock, and records identity receipts for parent and child runs.
 */
final class ModelBBoundary
{
    private const SYNTHETIC = '.scratch-uma/synthetic';

    private const BOUNDARY_ROOT = '.scratch-uma/forge-b02-boundary';

    private const OWNER_FILE = 'owner';

    private const RECEIPT_FILE = 'receipt.jsonl';

    private const LOCK_DIR = '.lock';

    private function __construct(
        private readonly string $repoRoot,
        private readonly string $runDir,
        private readonly string $fixture,
        private readonly string $token,
        private readonly bool $caseInsensitive,
    ) {}

    public static function prepare(string $repoRoot, string $syntheticFixturePath, ?string $runId = null): self
    {
        $root = realpath($repoRoot);
        if ($root === false || ! is_dir($root)) {
            throw new RuntimeException('Model B boundary: repo root does not resolve to a directory.');
        }
        $root = self::normalize($root);

        // Filesystem case sensitivity comes from a runtime probe of the real
        // root path, never from an OS-name branch. Inconclusive probes fail closed.
        $caseInsensitive = self::detectCaseSensitivity($root);
        if ($caseInsensitive === null) {
            throw new RuntimeException('Model B boundary: filesystem case sensitivity could not be established; refusing.');
        }

        if (! self::isAbsolutePath($syntheticFixturePath)) {
            throw new RuntimeException('Model B boundary: fixture path must be absolute.');
        }
        $fixture = self::normalize($syntheticFixturePath);

        $canonical = $root.'/database/database.sqlite';
        if (self::pathsEqual($fixture, $canonical, $caseInsensitive)) {
            throw new RuntimeException('Model B boundary: fixture path names the canonical database.');
        }

        $scope = $root.'/'.self::SYNTHETIC;
        if (! self::pathWithinScope($fixture, $scope, $caseInsensitive)) {
            throw new RuntimeException('Model B boundary: fixture path resolves outside the synthetic fixture scope.');
        }
        $realFixture = realpath($fixture);
        // Fail closed: an unresolvable fixture path (missing file or missing parent)
        // is refused rather than accepted as a future placeholder.
        if ($realFixture === false) {
            throw new RuntimeException('Model B boundary: fixture path does not resolve.');
        }
        $realFixture = self::normalize($realFixture);
        if (self::pathsEqual($realFixture, $canonical, $caseInsensitive)
            || ! self::pathWithinScope($realFixture, $scope, $caseInsensitive)) {
            throw new RuntimeException('Model B boundary: fixture resolves to a refused identity.');
        }

        $runId = $runId ?? bin2hex(random_bytes(8));
        if (preg_match('/^[A-Za-z0-9._-]{1,64}$/', $runId) !== 1 || $runId === '.' || $runId === '..') {
            throw new RuntimeException('Model B boundary: run id is not a safe directory name.');
        }

        $boundaryRoot = $root.'/'.self::BOUNDARY_ROOT;
        $createdBoundaryRoot = false;
        if (! is_dir($boundaryRoot)) {
            // Refuse an existing non-directory before mkdir so the expected
            // refusal does not raise a PHP warning; a race still fails closed
            // because a failed mkdir is re-checked with is_dir.
            if (file_exists($boundaryRoot) || is_link($boundaryRoot)) {
                throw new RuntimeException('Model B boundary: boundary root could not be created.');
            }
            if (! mkdir($boundaryRoot, 0700, true) && ! is_dir($boundaryRoot)) {
                throw new RuntimeException('Model B boundary: boundary root could not be created.');
            }
            $createdBoundaryRoot = true;
        }
        $resolvedBoundaryRoot = realpath($boundaryRoot);
        // Windows realpath() returns backslash separators, while $boundaryRoot is
        // built with forward slashes; normalise both sides before comparing.
        if ($resolvedBoundaryRoot === false
            || ! self::pathsEqual($resolvedBoundaryRoot, $boundaryRoot, $caseInsensitive)) {
            if ($createdBoundaryRoot) {
                @rmdir($boundaryRoot);
            }
            throw new RuntimeException('Model B boundary: boundary root is outside the disposable scope.');
        }

        $runDir = $boundaryRoot.'/'.$runId;
        // Refuse an existing path before mkdir so the expected refusal does
        // not raise a PHP warning; a racing creator still fails closed because
        // a failed mkdir takes the same refusal branch.
        if (file_exists($runDir) || is_link($runDir)) {
            throw new RuntimeException('Model B boundary: run directory already exists.');
        }
        if (! mkdir($runDir, 0700)) {
            throw new RuntimeException('Model B boundary: run directory already exists.');
        }

        $lockDir = $runDir.'/'.self::LOCK_DIR;
        if (file_exists($lockDir) || is_link($lockDir) || ! mkdir($lockDir, 0700)) {
            @rmdir($runDir);
            throw new RuntimeException('Model B boundary: exclusive lock is already held.');
        }

        $token = bin2hex(random_bytes(16));
        if (file_put_contents($runDir.'/'.self::OWNER_FILE, $token, LOCK_EX) === false) {
            @rmdir($runDir.'/'.self::LOCK_DIR);
            @rmdir($runDir);
            throw new RuntimeException('Model B boundary: could not write ownership marker.');
        }

        return new self($root, $runDir, $fixture, $token, $caseInsensitive);
    }

    public function recordParentIdentity(): void
    {
        $this->appendReceipt('parent');
    }

    public function recordChildIdentity(string $label): void
    {
        $this->appendReceipt($label);
    }

    public function assertExpected(string $expected, string $resolved): void
    {
        if (! self::pathsEqual($expected, $resolved, $this->caseInsensitive)) {
            throw new RuntimeException('Model B boundary: resolved database identity differs from expected.');
        }
    }

    /**
     * @return array{run_dir: string, locked: bool, owned: bool, receipt_lines: int, fixture: string}
     */
    public function inspect(): array
    {
        $receipt = $this->runDir.'/'.self::RECEIPT_FILE;
        $lines = is_file($receipt) ? count(file($receipt, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []) : 0;

        return [
            'run_dir' => $this->runDir,
            'locked' => is_dir($this->runDir.'/'.self::LOCK_DIR),
            'owned' => $this->ownsRunDir(),
            'receipt_lines' => $lines,
            'fixture' => $this->fixture,
        ];
    }

    public function cleanup(): void
    {
        if (! $this->ownsRunDir()) {
            throw new RuntimeException('Model B boundary: ownership marker does not match; refusing to remove run directory.');
        }

        $receipt = $this->runDir.'/'.self::RECEIPT_FILE;
        if (is_file($receipt)) {
            unlink($receipt);
        }
        unlink($this->runDir.'/'.self::OWNER_FILE);
        @rmdir($this->runDir.'/'.self::LOCK_DIR);
        rmdir($this->runDir);
    }

    public function runDirectory(): string
    {
        return $this->runDir;
    }

    private function appendReceipt(string $label): void
    {
        $markers = [];
        foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
            foreach ([$_SERVER[$marker] ?? null, $_ENV[$marker] ?? null, getenv($marker)] as $value) {
                if (is_string($value) && $value !== '') {
                    $markers[] = $marker;
                    break;
                }
            }
        }

        $entry = [
            'label' => $label,
            'pid' => getmypid(),
            'php_sapi' => PHP_SAPI,
            'markers_present' => array_values(array_unique($markers)),
            'role' => getenv('UMA_DATABASE_ROLE') === false ? null : (string) getenv('UMA_DATABASE_ROLE'),
            'expected' => getenv('UMA_EXPECTED_DATABASE') === false ? null : (string) getenv('UMA_EXPECTED_DATABASE'),
            'resolved' => getenv('DB_DATABASE') === false ? null : (string) getenv('DB_DATABASE'),
        ];

        $line = json_encode($entry, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        if (file_put_contents($this->runDir.'/'.self::RECEIPT_FILE, $line.PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            throw new RuntimeException('Model B boundary: could not write identity receipt.');
        }
    }

    private function ownsRunDir(): bool
    {
        $owner = $this->runDir.'/'.self::OWNER_FILE;
        if (! is_file($owner)) {
            return false;
        }

        return hash_equals($this->token, (string) file_get_contents($owner));
    }

    private static function isAbsolutePath(string $path): bool
    {
        $path = str_replace('\\', '/', $path);

        return str_starts_with($path, '/') || preg_match('/^[A-Za-z]:\//', $path) === 1;
    }

    public static function normalize(string $path): string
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

    /**
     * Whether two paths name the same location after normalisation. Case is
     * preserved by normalize(); the caller supplies the filesystem case mode.
     */
    public static function pathsEqual(string $a, string $b, bool $caseInsensitive): bool
    {
        $na = self::normalize($a);
        $nb = self::normalize($b);

        return $caseInsensitive ? strcasecmp($na, $nb) === 0 : strcmp($na, $nb) === 0;
    }

    /**
     * Whether a path sits inside a scope directory (or equals it) after
     * normalisation, using the filesystem case mode. A case-differing sibling
     * prefix (synthetic-evil vs synthetic, or SYNTHETIC-EVIL) is never inside.
     */
    public static function pathWithinScope(string $path, string $scope, bool $caseInsensitive): bool
    {
        $np = self::normalize($path);
        $ns = self::normalize($scope);
        if (self::pathsEqual($np, $ns, $caseInsensitive)) {
            return true;
        }
        $prefix = $ns.'/';

        return $caseInsensitive
            ? str_starts_with(strtolower($np), strtolower($prefix))
            : str_starts_with($np, $prefix);
    }

    /**
     * Runtime probe of an existing real path: true when the filesystem treats
     * case-differing names as the same file, false when it distinguishes them,
     * null when the probe is inconclusive (the caller fails closed).
     */
    public static function detectCaseSensitivity(string $existingPath): ?bool
    {
        $real = realpath($existingPath);
        if ($real === false) {
            return null;
        }
        $resolved = self::normalize($real);
        $flipped = self::toggleSegmentCase($resolved);
        if ($flipped === null) {
            return null;
        }
        $flippedReal = realpath($flipped);
        if ($flippedReal === false) {
            return false;
        }
        if (strcmp(self::normalize($flippedReal), $resolved) === 0) {
            return true;
        }
        $originalStat = @stat($real);
        $flippedStat = @stat($flippedReal);
        if (is_array($originalStat) && is_array($flippedStat)) {
            return self::statIdentity($originalStat, $flippedStat);
        }

        return null;
    }

    /**
     * Compare two stat arrays for identity. An ino===0 with dev===0 stat
     * identity (filesystems that do not report inode/device, e.g. some
     * Windows/FAT/virtual filesystems) cannot establish identity and is
     * inconclusive: fail closed with null instead of trusting equality.
     *
     * @param  array{ino: int, dev: int}  $originalStat
     * @param  array{ino: int, dev: int}  $flippedStat
     */
    public static function statIdentity(array $originalStat, array $flippedStat): ?bool
    {
        if (($originalStat['ino'] === 0 && $originalStat['dev'] === 0)
            || ($flippedStat['ino'] === 0 && $flippedStat['dev'] === 0)) {
            return null;
        }

        return $originalStat['ino'] === $flippedStat['ino'] && $originalStat['dev'] === $flippedStat['dev'];
    }

    /**
     * Flip the case of the last path segment that contains a letter; null when
     * no segment carries a letter (the probe cannot be made).
     */
    private static function toggleSegmentCase(string $normalizedPath): ?string
    {
        $parts = explode('/', $normalizedPath);
        for ($i = count($parts) - 1; $i >= 0; $i--) {
            if (preg_match('/[A-Za-z]/', $parts[$i]) !== 1) {
                continue;
            }
            $parts[$i] = strtr(
                $parts[$i],
                'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ',
                'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz',
            );
            $flipped = implode('/', $parts);

            return strcmp($flipped, $normalizedPath) === 0 ? null : $flipped;
        }

        return null;
    }
}
