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
    ) {}

    public static function prepare(string $repoRoot, string $syntheticFixturePath, ?string $runId = null): self
    {
        $root = realpath($repoRoot);
        if ($root === false || ! is_dir($root)) {
            throw new RuntimeException('Model B boundary: repo root does not resolve to a directory.');
        }
        $root = self::normalize($root);

        if (! self::isAbsolutePath($syntheticFixturePath)) {
            throw new RuntimeException('Model B boundary: fixture path must be absolute.');
        }
        $fixture = self::normalize($syntheticFixturePath);

        $canonical = $root.'/database/database.sqlite';
        if (strcasecmp($fixture, $canonical) === 0) {
            throw new RuntimeException('Model B boundary: fixture path names the canonical database.');
        }

        $scope = $root.'/'.self::SYNTHETIC;
        $inScope = str_starts_with(strtolower($fixture), strtolower($scope.'/'))
            || strcasecmp($fixture, $scope) === 0;
        if (! $inScope) {
            throw new RuntimeException('Model B boundary: fixture path resolves outside the synthetic fixture scope.');
        }
        $realFixture = realpath($fixture);
        // Fail closed: an unresolvable fixture path (missing file or missing parent)
        // is refused rather than accepted as a future placeholder.
        if ($realFixture === false) {
            throw new RuntimeException('Model B boundary: fixture path does not resolve.');
        }
        $realFixture = self::normalize($realFixture);
        if (strcasecmp($realFixture, $canonical) === 0
            || str_starts_with(strtolower($realFixture), strtolower($scope.'/')) === false) {
            throw new RuntimeException('Model B boundary: fixture resolves to a refused identity.');
        }

        $runId = $runId ?? bin2hex(random_bytes(8));
        if (preg_match('/^[A-Za-z0-9._-]{1,64}$/', $runId) !== 1 || $runId === '.' || $runId === '..') {
            throw new RuntimeException('Model B boundary: run id is not a safe directory name.');
        }

        $boundaryRoot = $root.'/'.self::BOUNDARY_ROOT;
        $createdBoundaryRoot = false;
        if (! is_dir($boundaryRoot)) {
            if (! @mkdir($boundaryRoot, 0700, true) && ! is_dir($boundaryRoot)) {
                throw new RuntimeException('Model B boundary: boundary root could not be created.');
            }
            $createdBoundaryRoot = true;
        }
        $resolvedBoundaryRoot = realpath($boundaryRoot);
        // Windows realpath() returns backslash separators, while $boundaryRoot is
        // built with forward slashes; normalise both sides before comparing.
        if ($resolvedBoundaryRoot === false
            || strcasecmp(self::normalize($resolvedBoundaryRoot), self::normalize($boundaryRoot)) !== 0) {
            if ($createdBoundaryRoot) {
                @rmdir($boundaryRoot);
            }
            throw new RuntimeException('Model B boundary: boundary root is outside the disposable scope.');
        }

        $runDir = $boundaryRoot.'/'.$runId;
        if (! @mkdir($runDir, 0700)) {
            throw new RuntimeException('Model B boundary: run directory already exists.');
        }

        if (! @mkdir($runDir.'/'.self::LOCK_DIR, 0700)) {
            @rmdir($runDir);
            throw new RuntimeException('Model B boundary: exclusive lock is already held.');
        }

        $token = bin2hex(random_bytes(16));
        if (file_put_contents($runDir.'/'.self::OWNER_FILE, $token, LOCK_EX) === false) {
            @rmdir($runDir.'/'.self::LOCK_DIR);
            @rmdir($runDir);
            throw new RuntimeException('Model B boundary: could not write ownership marker.');
        }

        return new self($root, $runDir, $fixture, $token);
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
        if (strcasecmp(self::normalize($expected), self::normalize($resolved)) !== 0) {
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

    private static function normalize(string $path): string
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
}
