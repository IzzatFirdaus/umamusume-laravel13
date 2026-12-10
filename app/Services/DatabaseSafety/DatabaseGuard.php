<?php

declare(strict_types=1);

namespace App\Services\DatabaseSafety;

use App\Exceptions\DatabaseSafetyViolation;
use Illuminate\Support\ConfigurationUrlParser;
use Symfony\Component\Console\Input\InputInterface;

/**
 * Answers two questions and nothing else: which file will this process write,
 * and is that permitted here.
 *
 * It never rewrites a path, never migrates, never deletes. It reports and it
 * refuses. Everything downstream - the boot assertion, the artisan hook, the
 * `uma:db-guard` command, the browser harness - calls into here, so there is one
 * definition of "the canonical file" and one implementation of "is this that
 * file".
 *
 * The refusal set comes from the 2026-10-08 incident, where the canonical
 * development database was truncated to 0 bytes and could not be rebuilt: the
 * surviving write-ahead log held 96 of the 856 pages the final committed
 * database had. See `config/database-safety.php` for the record.
 *
 * Role, expected identity and the destructive override are read from the
 * environment rather than from config on purpose. `php artisan config:cache`
 * bakes resolved values into `bootstrap/cache/config.php`, and a baked `false`
 * override is exactly the way a guard gets silently disarmed while still
 * looking configured.
 */
class DatabaseGuard
{
    private const CONFIG_CACHE_EXT = 'php';

    private const CONFIG_CACHE_PATH = 'bootstrap/cache/config.'.self::CONFIG_CACHE_EXT;

    /**
     * What a message prints instead of the protected file. The path is the one fact an
     * isolated session must not learn: knowing it turns a refusal into a target. The
     * role, the env var and the command stay in the message, so the cause is still
     * diagnosable without the location (KI-173 item 1).
     */
    private const PROTECTED_LABEL = '<protected canonical database>';

    /**
     * The role this process declared, or null when it claims to be the app itself.
     */
    public function role(): ?string
    {
        $role = $this->environment('UMA_DATABASE_ROLE');

        return is_string($role) && $role !== '' ? strtolower($role) : null;
    }

    public function isIsolatedRole(): bool
    {
        $role = $this->role();

        return $role !== null && in_array($role, (array) config('database-safety.isolated_roles'), true);
    }

    public function expectedDatabaseIsDeclared(): bool
    {
        return $this->environment('UMA_EXPECTED_DATABASE') !== false;
    }

    /**
     * The file a Trainer's real data lives in, hardcoded in `config/database-safety.php`
     * and never env-overridable. The protected operational canonical identity.
     */
    public function canonicalPath(): string
    {
        $path = (string) config('database-safety.canonical');

        return $path === '' ? base_path('database/database.sqlite') : $path;
    }

    /**
     * The independently constructed fixture stand-in directory under
     * `.scratch-uma/synthetic/`, used for VACUUM seed only. The synthetic
     * fixture-source identity — distinct from the canonical operational file.
     */
    public function syntheticFixturePath(): string
    {
        $path = (string) config('database-safety.synthetic_fixture');

        return $path === '' ? '.scratch-uma/synthetic' : $path;
    }

    /**
     * Whether a path resolves inside the synthetic fixture scope.
     * Fail-closed: only paths under `.scratch-uma/synthetic/` are accepted as
     * synthetic fixture-source; anything outside is refused.
     */
    public function isSyntheticScoped(string $path): bool
    {
        $synthetic = $this->normalize($this->syntheticFixturePath());
        $target = $this->normalize($path);

        return str_starts_with($target, $synthetic.'/')
            || strcasecmp($target, $synthetic) === 0;
    }

    /**
     * The independently constructed synthetic fixture file an agent session
     * copy is seeded from, or null when none is configured. Distinct from the
     * protected canonical identity: an empty value means "no fixture source"
     * and the caller must start the session empty rather than fall back to the
     * canonical file.
     */
    public function syntheticFixtureSource(): ?string
    {
        $path = (string) config('database-safety.synthetic_fixture_source');

        return $path === '' ? null : $path;
    }

    /**
     * Validate the synthetic fixture source before any PDO open or VACUUM INTO.
     * Fail closed: the source must be present, absolute, file-backed, resolve
     * under the synthetic fixture scope, and never name the canonical file.
     * Returns the normalised absolute path on success; throws otherwise. Never
     * reads the genuine canonical file — a canonical (or alias) source is
     * refused before any handle is opened.
     */
    public function assertSyntheticFixtureSource(): string
    {
        $source = $this->syntheticFixtureSource();

        if ($source === null) {
            throw new DatabaseSafetyViolation(
                'No synthetic fixture source configured (database-safety.synthetic_fixture_source). '
                .'An agent session must be seeded from an independently constructed synthetic fixture, '
                .'never the genuine canonical database; start the session empty or configure a synthetic source.'
            );
        }

        if (! $this->isAbsolute($source)) {
            throw new DatabaseSafetyViolation(
                "Synthetic fixture source [{$source}] is not an absolute path; refusing to open it."
            );
        }

        $real = realpath($source);
        $resolved = $this->normalize($real === false ? $source : $real);

        if (! $this->isSyntheticScoped($resolved)) {
            throw new DatabaseSafetyViolation(
                "Synthetic fixture source [{$source}] resolves outside the synthetic fixture scope "
                .$this->syntheticFixturePath().'; refusing to open it.'
            );
        }

        if ($this->sameFile($resolved, $this->canonicalPath())) {
            throw new DatabaseSafetyViolation(
                "Synthetic fixture source [{$source}] names the protected canonical database; refusing to open it."
            );
        }

        if (! is_file($resolved)) {
            throw new DatabaseSafetyViolation(
                "Synthetic fixture source [{$source}] is not a file; refusing to open it."
            );
        }

        if (! is_readable($resolved)) {
            throw new DatabaseSafetyViolation(
                "Synthetic fixture source [{$source}] is not readable; refusing to open it."
            );
        }

        // SQLite header magic: "SQLite format 3\0" — 16 bytes. A file without
        // this magic is not a SQLite database and is refused before any PDO
        // open, so non-SQLite files can never be seeded as fixture sources.
        $header = file_get_contents($resolved, false, null, 0, 16);
        if ($header === false || $header !== "SQLite format 3\x00") {
            throw new DatabaseSafetyViolation(
                "Synthetic fixture source [{$source}] is not a SQLite database (invalid header magic); refusing to open it."
            );
        }

        return $resolved;
    }

    public function connectionName(?string $connectionName = null): string
    {
        return $connectionName ?? (string) config('database.default');
    }

    /**
     * @param  array<string, mixed>|string|null  $connection
     * @return array<string, mixed>
     */
    private function targetConfiguration(array|string|null $connection): array
    {
        if (is_array($connection)) {
            return $connection;
        }

        $configuration = config('database.connections.'.$this->connectionName($connection));

        return is_array($configuration)
            ? (new ConfigurationUrlParser)->parseConfiguration($configuration)
            : [];
    }

    /** @param array<string, mixed>|string|null $connectionName */
    public function isSqlite(array|string|null $connectionName = null): bool
    {
        return ($this->targetConfiguration($connectionName)['driver'] ?? null) === 'sqlite';
    }

    /** @param array<string, mixed>|string|null $connectionName */
    public function configuredPath(array|string|null $connectionName = null): string
    {
        return (string) ($this->targetConfiguration($connectionName)['database'] ?? '');
    }

    /**
     * Enumerate the endpoint configurations the Laravel factory can select.
     *
     * @param  array<string, mixed>  $configuration
     * @return iterable<array<string, mixed>>
     */
    public function connectionTargets(array $configuration): iterable
    {
        yield $configuration;

        foreach (['read', 'write', 'direct'] as $type) {
            $options = $configuration[$type] ?? null;
            if (! is_array($options)) {
                continue;
            }

            foreach (array_is_list($options) && $options !== [] ? $options : [$options] as $option) {
                if (is_array($option)) {
                    yield array_replace($configuration, $option);
                }
            }
        }
    }

    /**
     * Whether the configured value names a physical file. `:memory:` and `mode=memory`
     * are in-memory and not file-backed; `file:` URIs name a physical file through their
     * embedded path component and are file-backed.
     *
     * @param  array<string, mixed>|string|null  $connectionName
     */
    public function isFileBacked(array|string|null $connectionName = null): bool
    {
        $path = $this->configuredPath($connectionName);

        return ! $this->isInMemoryUri($path)
            && ! str_contains($path, 'mode=memory');
    }

    /**
     * Whether the value names an in-memory SQLite database rather than a file.
     *
     * Covers `:memory:` and `file::memory:` forms (with or without query
     * options such as `?cache=shared`). These have no filesystem identity and
     * are never subject to containment checks.
     */
    private function isInMemoryUri(string $path): bool
    {
        if ($path === ':memory:') {
            return true;
        }

        if (! str_starts_with($path, 'file:')) {
            return false;
        }

        $filePath = $this->fileUriPath($path);

        return $filePath !== null && $filePath === ':memory:';
    }

    /**
     * The absolute file the connection will open, resolved the way
     * `SQLiteConnector::parseDatabasePath()` resolves it: existing paths against
     * the working directory first, then the application base; in-memory URIs pass
     * through unchanged; `file:` URIs are resolved to their embedded path
     * component. Network-authority or malformed `file:` URIs throw
     * `DatabaseSafetyViolation` (fail closed).
     *
     * A not-yet-created scratch file is normalised as far as the anchors go and
     * returned unresolved, because a workflow creating its own file is the
     * expected case rather than an error.
     *
     * @param  array<string, mixed>|string|null  $connectionName
     */
    public function resolvedPath(array|string|null $connectionName = null): string
    {
        if (! $this->isFileBacked($connectionName)) {
            return $this->configuredPath($connectionName);
        }

        $path = $this->configuredPath($connectionName);

        // `file:` URIs name a physical file through their embedded path component.
        // Resolve that component rather than the URI itself so canonical/synthetic/
        // expected identity checks compare real filesystem paths. Network-authority
        // URIs (`file://host/path`) and malformed `file:` forms cannot establish a
        // safe local identity and are refused fail-closed.
        if (str_starts_with($path, 'file:')) {
            $filePath = $this->fileUriPath($path);

            if ($filePath === null) {
                throw new DatabaseSafetyViolation(
                    'Unresolvable SQLite file URI '.$path.': safe identity resolution cannot be established '
                    .'for network-authority or malformed file: URIs.'
                );
            }

            return $this->normalize($filePath);
        }

        return $this->normalize($path);
    }

    /**
     * Whether this connection would open the canonical development database.
     *
     * @param  array<string, mixed>|string|null  $connectionName
     */
    public function targetsCanonical(array|string|null $connectionName = null): bool
    {
        if (! $this->isSqlite($connectionName) || ! $this->isFileBacked($connectionName)) {
            return false;
        }

        return $this->sameFile($this->resolvedPath($connectionName), $this->canonicalPath());
    }

    /**
     * File identity that survives neither a rename nor a junction, because both
     * sides are resolved through `realpath` before comparison and compared
     * case-insensitively on a case-insensitive filesystem.
     */
    public function sameFile(string $a, string $b): bool
    {
        if (strcasecmp($this->normalize($a), $this->normalize($b)) === 0) {
            return true;
        }

        // Hard-link alias: different paths, same inode on the same device.
        // realpath() resolves symlinks but not hardlinks, so stat() catches
        // two directory entries pointing at the same inode.
        if (file_exists($a) && file_exists($b)) {
            $statA = stat($a);
            $statB = stat($b);
            if ($statA !== false && $statB !== false
                && $statA['ino'] === $statB['ino']
                && $statA['dev'] === $statB['dev']) {
                return true;
            }
        }

        return false;
    }

    /**
     * A path for a message: the protected file prints as a fixed label, every other
     * path prints as itself. Diagnostics keep the role, the env var and the caller's
     * own scratch path; only the protected location is withheld (KI-173 item 1).
     */
    private function describe(string $path): string
    {
        return $this->sameFile($path, $this->canonicalPath()) ? self::PROTECTED_LABEL : $path;
    }

    public function isAbsolute(string $path): bool
    {
        // Normalise the separator first. The class written as `[\\/]` compiles to a class holding
        // only `/`, so every Windows drive path (`D:\...`) read as relative and the browser harness
        // could not boot. Both separators name the same root, and the rest of this class already
        // normalises them the same way.
        $path = str_replace('\\', '/', $path);

        return str_starts_with($path, '/') || preg_match('/^[A-Za-z]:\//', $path) === 1;
    }

    public function allowsCanonicalDestructive(): bool
    {
        if ($this->isIsolatedRole()) {
            return false;
        }

        // An agent session never inherits operator authority from its parent
        // process, so an agent child carrying UMA_OPERATOR_ACKNOWLEDGED=yes and
        // UMA_ALLOW_CANONICAL_DESTRUCTIVE=true from an operator shell cannot
        // authorise canonical destructive commands. Only the Trainer's own
        // interactive process (no agent marker) may use this escape hatch.
        foreach (['CLAUDE_SESSION_ID', 'CODEBUDDY_SESSION_ID'] as $marker) {
            $values = [
                isset($_SERVER[$marker]) ? $_SERVER[$marker] : null,
                isset($_ENV[$marker]) ? $_ENV[$marker] : null,
                getenv($marker),
            ];

            foreach ($values as $value) {
                // A marker is any non-empty string in any source. "0" counts;
                // absent/false/null/empty-string do not. Check each source
                // independently so a falsy value in one source does not hide a
                // valid marker in another (no ?? short-circuit, no truthiness,
                // no comparison against null alone).
                if (is_string($value) && $value !== '') {
                    return false;
                }
            }
        }

        $override = $this->environment('UMA_ALLOW_CANONICAL_DESTRUCTIVE');

        if (! is_string($override) || ! in_array(strtolower($override), ['1', 'true', 'yes', 'on'], true)) {
            return false;
        }

        $operatorAck = $this->environment('UMA_OPERATOR_ACKNOWLEDGED');

        return is_string($operatorAck)
            && strtolower($operatorAck) === 'yes'
            && $this->isInteractiveShell();
    }

    /**
     * Whether a real console is attached to STDIN.
     *
     * TERMINAL DETECTION IS NOT PROOF OF HUMAN IDENTITY. A TTY says a console is
     * attached; it says nothing about who is typing. This predicate is the LAST
     * condition of allowsCanonicalDestructive() and is reached only after the
     * agent-marker and isolated-role checks have passed: the hatch remains gated
     * by the marker, the role, UMA_ALLOW_CANONICAL_DESTRUCTIVE and
     * UMA_OPERATOR_ACKNOWLEDGED, and a TTY alone must never satisfy it.
     *
     * posix_isatty is preferred where it exists, so POSIX hosts keep their
     * existing behaviour unchanged; stream_isatty is the portable fallback that
     * makes Windows reachable. When neither mechanism is available the answer
     * is false (fail closed).
     */
    private function isInteractiveShell(): bool
    {
        if (function_exists('posix_isatty')) {
            return posix_isatty(STDIN);
        }

        if (function_exists('stream_isatty')) {
            return stream_isatty(STDIN);
        }

        return false;
    }

    /**
     * Every rule an isolated role has to satisfy, in the order a failure is
     * most useful to read.
     */
    public function assertIsolatedContext(string $context): void
    {
        if (! $this->isIsolatedRole()) {
            return;
        }

        $this->assertNoConfigurationCache($context);
        $this->assertAbsolutePath($context);
        $this->assertNotCanonical($context);
        $this->assertMatchesExpected($context);
    }

    /**
     * Refuse the commands that destroy tables when they would open the canonical
     * file and no explicit override was set. Checked regardless of role, because
     * the caller of a destructive command is usually a fresh shell that declared
     * nothing at all.
     *
     * @param  InputInterface|array<string, mixed>  $input
     */
    public function assertCommandSafe(string $commandName, InputInterface|array $input): void
    {
        /** @var array<string, mixed> $inputArray */
        $inputArray = is_array($input) ? $input : [];
        if (! in_array($commandName, (array) config('database-safety.destructive_commands'), true)) {
            return;
        }

        $connectionName = null;

        if ($input instanceof InputInterface && $input->hasParameterOption('--database')) {
            $connectionName = $input->getParameterOption('--database');
        } elseif (isset($inputArray['--database']) && $inputArray['--database'] !== false) {
            $connectionName = $inputArray['--database'];
        }

        $connectionName = is_string($connectionName) && $connectionName !== '' ? $connectionName : null;

        foreach ($this->connectionTargets($this->targetConfiguration($connectionName)) as $target) {
            if ($this->targetsCanonical($target)) {
                $this->assertNotCanonical($commandName, $target);
                $this->assertCanonicalDestructiveAllowed($commandName);

                return;
            }
        }
    }

    private function assertCanonicalDestructiveAllowed(string $commandName): void
    {

        if ($this->allowsCanonicalDestructive()) {
            return;
        }

        throw new DatabaseSafetyViolation(
            "{$commandName} would drop every table in the canonical development database "
            .self::PROTECTED_LABEL.'. Point it at a scratch database by setting DB_DATABASE to an '
            .'absolute path, or set UMA_ALLOW_CANONICAL_DESTRUCTIVE=true together with '
            .'UMA_OPERATOR_ACKNOWLEDGED=yes (interactive shell only) to accept the loss explicitly.'
        );
    }

    /**
     * Refuse any write when an isolated role targets the canonical file.
     *
     * This is the last check before a mutation lands — the factory path, seeder
     * path, Query Builder and Eloquent mass operations all funnel through it.
     * A process that declared an isolated role (and so claimed it is not the
     * interactive app) may not write the real data, full stop.
     */
    public function assertWriteSafe(string $context): void
    {
        if (! $this->isIsolatedRole() || ! $this->targetsCanonical()) {
            return;
        }

        throw new DatabaseSafetyViolation(
            "{$context}: UMA_DATABASE_ROLE={$this->role()} but DB_DATABASE resolves to the canonical "
            .'development database '.self::PROTECTED_LABEL.'. An isolated role may not write the real '
            .'data; point DB_DATABASE at an absolute scratch path.'
        );
    }

    /**
     * A cached config freezes the database path that was resolved when it was
     * written, so a harness override passed as an environment variable would be
     * ignored and the process would silently open the canonical file.
     */
    public function assertNoConfigurationCache(string $context): void
    {
        if (! $this->isIsolatedRole() || ! file_exists(base_path(self::CONFIG_CACHE_PATH))) {
            return;
        }

        throw new DatabaseSafetyViolation(
            "{$context}: ".self::CONFIG_CACHE_PATH.' exists, so the cached database path is winning over '
            .'the environment a harness passes in. A cached path bypasses env overrides and opens a file '
            .'the process was not started with. Run `php artisan config:clear` and retry.'
        );
    }

    /**
     * A relative path makes the caller's working directory the database selector,
     * which is the mechanism that turned a missed prefix into a deleted file.
     *
     * @param  array<string, mixed>|string|null  $connectionName
     */
    public function assertAbsolutePath(string $context, array|string|null $connectionName = null): void
    {
        if (! $this->isIsolatedRole() || ! $this->isFileBacked($connectionName)) {
            return;
        }

        // `file:` URIs are checked against their embedded path component, not the
        // URI string itself: `file:relative/path.db` is relative even though the
        // URI starts with `file:`.
        $path = $this->pathForCheck($connectionName);

        if ($this->isAbsolute($path)) {
            return;
        }

        throw new DatabaseSafetyViolation(
            "{$context}: DB_DATABASE={$path} is not an absolute path, so which file this process writes "
            .'depends on the working directory the caller happened to run from. Set DB_DATABASE to '
            .'an absolute scratch path.'
        );
    }

    /** @param array<string, mixed>|string|null $connectionName */
    public function assertNotCanonical(string $context, array|string|null $connectionName = null): void
    {
        if (! $this->isIsolatedRole() || ! $this->targetsCanonical($connectionName)) {
            return;
        }

        throw new DatabaseSafetyViolation(
            "{$context}: UMA_DATABASE_ROLE={$this->role()} but DB_DATABASE resolves to the canonical "
            .'development database '.self::PROTECTED_LABEL.'. An isolated workflow must use '
            .'an absolute scratch path.'
        );
    }

    /**
     * A positive identity check: when a workflow was started with the database it
     * intends, it says so, and this process proves it opened that one.
     *
     * @param  array<string, mixed>|string|null  $connectionName
     */
    public function assertMatchesExpected(string $context, array|string|null $connectionName = null): void
    {
        $expected = $this->environment('UMA_EXPECTED_DATABASE');

        if ($expected === false || ! $this->isFileBacked($connectionName)) {
            return;
        }

        $actual = $this->resolvedPath($connectionName);

        if ($this->sameFile($actual, $expected)) {
            return;
        }

        throw new DatabaseSafetyViolation(
            "{$context}: UMA_EXPECTED_DATABASE={$this->describe($expected)} but DB_DATABASE resolves to "
            ."{$this->describe($actual)}. The "
            .'database this process actually opened does not match the identity it was started with, so '
            .'it refuses rather than guessing which of the two was meant.'
        );
    }

    /**
     * Runtime re-check of the expected-database identity on every connection
     * resolution. A process that declared an isolated role and named an expected
     * database at boot must not be allowed to switch to a different database
     * after boot without the guard refusing. Called from
     * `SafeDatabaseManager::connection()` so a post-boot config switch A→B is
     * refused rather than granted (FS-INT-4).
     *
     * The interactive app (no isolated role) is not bound by this: it may point
     * wherever it wants.
     *
     * @param  array<string, mixed>|string|null  $connectionName
     */
    public function assertExpectedDatabaseStill(string $context, array|string|null $connectionName = null): void
    {
        if (! $this->isIsolatedRole()) {
            return;
        }

        $expected = $this->environment('UMA_EXPECTED_DATABASE');

        if ($expected === false) {
            return;
        }

        $actual = $this->resolvedPath($connectionName);

        if (($this->isFileBacked($connectionName) || $actual === $expected) && $this->sameFile($actual, $expected)) {
            return;
        }

        throw new DatabaseSafetyViolation(
            "{$context}: UMA_EXPECTED_DATABASE={$this->describe($expected)} but DB_DATABASE resolves to {$this->describe($actual)} after a "
            .'runtime config switch. An isolated role must keep the database it was started with; '
            .'reboot with the intended database instead.'
        );
    }

    /**
     * Resolve a database path to a comparable absolute form.
     */
    private function normalize(string $path): string
    {
        $path = str_replace('\\', '/', trim($path));

        if (($real = realpath($path)) !== false) {
            return str_replace('\\', '/', $real);
        }

        if ($this->isAbsolute($path)) {
            return $path;
        }

        $anchored = realpath(base_path($path));

        if ($anchored !== false) {
            return str_replace('\\', '/', $anchored);
        }

        return rtrim(str_replace('\\', '/', base_path()), '/').'/'.$path;
    }

    /**
     * The path to check for absoluteness/canonical comparison: for `file:` URIs,
     * the embedded filesystem path component; otherwise the configured value as-is.
     *
     * @param  array<string, mixed>|string|null  $connectionName
     */
    private function pathForCheck(array|string|null $connectionName = null): string
    {
        $path = $this->configuredPath($connectionName);

        if (! str_starts_with($path, 'file:')) {
            return $path;
        }

        return $this->fileUriPath($path) ?? $path;
    }

    /**
     * Extract the filesystem path from a `file:` URI, or null when it cannot be
     * resolved to a safe local identity.
     *
     * `file://host/path` (network authority) and `file:` forms without a path
     * are rejected: safe identity resolution cannot be established for them.
     * Query and fragment components (`?mode=ro`, `#fragment`) are stripped.
     *
     * Parsed without `parse_url()` so Windows drive letters (`file:D:\path`)
     * are not mistaken for a URI scheme.
     */
    private function fileUriPath(string $path): ?string
    {
        $rest = substr($path, 5); // strip 'file:'

        if ($rest === '') {
            return null; // `file:` with no path
        }

        // `file://...` — an authority may be present
        if (str_starts_with($rest, '//')) {
            $slash = strpos($rest, '/', 2);
            if ($slash === false) {
                return null; // `file://` with no path
            }
            $authority = substr($rest, 2, $slash - 2);
            if ($authority !== '') {
                return null; // network authority — cannot establish a safe local identity
            }
            $filePath = substr($rest, $slash);
        } else {
            // `file:path` — no authority (includes Windows drive letters like `file:D:\path`)
            $filePath = $rest;
        }

        // `file:///D:/x.db` and `file:////D:/x.db` reach here as `/D:/x.db` and
        // `//D:/x.db`: the empty authority leaves a leading slash that no
        // normalisation collapses, so the drive path read as relative and the
        // canonical was opened undetected. Strip leading slashes only when a
        // drive letter follows — POSIX absolute paths (`file:///tmp/x.db`) keep
        // their root slash and stay absolute.
        $stripped = preg_replace('#^/+([A-Za-z]:[\\\\/])#', '$1', $filePath);

        if ($stripped !== null) {
            $filePath = $stripped;
        }

        // Strip query and fragment: `file:/path.db?mode=ro` → `/path.db`
        $q = strpos($filePath, '?');
        if ($q !== false) {
            $filePath = substr($filePath, 0, $q);
        }
        $f = strpos($filePath, '#');
        if ($f !== false) {
            $filePath = substr($filePath, 0, $f);
        }

        // `file:///` and `file:////` resolve to slashes only, with no path
        // component; safe identity resolution cannot be established for them
        // (fail closed).
        if ($filePath === '' || ltrim($filePath, '/') === '') {
            return null;
        }

        return rawurldecode($filePath);
    }

    /**
     * Read an environment variable the way the guard needs it: from the process
     * environment, not from the resolved config, so caching cannot disarm a check.
     */
    private function environment(string $name): string|false
    {
        $value = $_SERVER[$name] ?? $_ENV[$name] ?? getenv($name);

        return is_string($value) ? $value : false;
    }
}
