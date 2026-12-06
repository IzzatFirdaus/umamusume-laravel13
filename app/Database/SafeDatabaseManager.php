<?php

declare(strict_types=1);

namespace App\Database;

use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\AgentSessionGuard;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Database\Connection;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\DatabaseManager;
use Throwable;
use UnitEnum;

use function Illuminate\Support\enum_value;

/**
 * DatabaseManager that never leaves a refused connection in the cache.
 *
 * `Illuminate\Database\DatabaseManager::connection()` caches the connection in
 * `$this->connections[$name]` *before* firing `ConnectionEstablished`. When an
 * `ConnectionEstablished` listener (for example `AgentSessionGuard`) refuses the
 * connection by throwing, the connection is already cached, so the next
 * `connection()` call in the same process returns it without re-dispatching the
 * event — silently bypassing the database-safety guard.
 *
 * This subclass overrides `connection()` to purge a connection from the cache
 * whenever its establishment (including the `ConnectionEstablished` event)
 * throws, so a refused connection is never reused by a later call in the same
 * process. It is bound as the container's `db` service by
 * `DatabaseGuardServiceProvider` and requires no framework (vendor) edits.
 *
 * It checks the protected and expected database identities before resolving
 * or refreshing an isolated connection.
 */
class SafeDatabaseManager extends DatabaseManager
{
    /**
     * Get a database connection instance, purging any connection whose
     * establishment was refused by a `ConnectionEstablished` listener.
     *
     * @param  UnitEnum|string|null  $name
     * @return Connection
     */
    public function connection($name = null)
    {
        $name = enum_value($name) ?: $this->getDefaultConnection();
        [$database] = $this->parseConnectionName($name);
        $this->assertBrowserConnection($name);

        try {
            if (isset($this->connections[$name]) && $this->requiresTargetValidation()) {
                $this->assertSafeTargets($this->connections[$name]->getConfig());
                if (isset($this->dynamicConnectionConfigurations[$database])
                    || $this->app['config']->has("database.connections.{$database}")) {
                    $this->configuration($database);
                }
            }

            return parent::connection($name);
        } catch (Throwable $e) {
            // A refused connection must not linger in `$this->connections`, or a
            // later `connection()` call would reuse it without re-dispatching
            // `ConnectionEstablished` and silently bypassing the guard.
            $this->purge($name);

            throw $e;
        }
    }

    /**
     * Validate the target before Laravel refreshes a cached connection's PDO.
     *
     * @param  UnitEnum|string|null  $name
     */
    public function reconnect($name = null): Connection
    {
        $name = enum_value($name) ?: $this->getDefaultConnection();
        $this->assertBrowserConnection($name);

        try {
            return parent::reconnect($name);
        } catch (Throwable $e) {
            $this->purge($name);

            throw $e;
        }
    }

    /**
     * Use the same effective configuration Laravel hands to its factory on
     * initial resolution and every refresh of the PDOs.
     *
     * @return array<string, mixed>
     */
    protected function configuration($name): array
    {
        $configuration = parent::configuration($name);
        $this->assertSafeTargets($configuration);

        return $configuration;
    }

    /** @param array<string, mixed> $config */
    public function connectUsing(UnitEnum|string $name, array $config, bool $force = false): ConnectionInterface
    {
        $this->assertSafeTargets($config);

        return parent::connectUsing($name, $config, $force);
    }

    /** @param array<string, mixed> $configuration */
    private function assertSafeTargets(array $configuration): void
    {
        if (! $this->requiresTargetValidation()) {
            return;
        }

        $guard = $this->app->make(DatabaseGuard::class);
        $agent = $this->app->make(AgentSessionGuard::class);
        foreach ($guard->connectionTargets($configuration) as $target) {
            $guard->assertNotCanonical('Database connection', $target);
            $agent->assertTargetAllowed($target);
            if ($guard->isIsolatedRole() && $guard->isSqlite($target)) {
                $guard->assertAbsolutePath('Database connection', $target);
                $guard->assertExpectedDatabaseStill('Database connection', $target);
            } elseif ($guard->isIsolatedRole() && $guard->expectedDatabaseIsDeclared()) {
                throw new DatabaseSafetyViolation('An isolated workflow with an expected SQLite database requires the SQLite driver.');
            }
        }
    }

    /**
     * Refuse a browser-bootstrap connection whose effective SQLite identity
     * drifted from the invocation-owned target (containment FS-INT-4).
     */
    private function assertBrowserConnection(string $name): void
    {
        if (getenv('UMA_BROWSER_BOOTSTRAP') !== '1') {
            return;
        }

        $target = getenv('UMA_EXPECTED_DATABASE');
        $config = $this->app->make('config')->get('database.connections.sqlite');
        if ($name !== 'sqlite' || ! is_string($target) || ! is_array($config)
            || ($config['driver'] ?? null) !== 'sqlite' || ($config['database'] ?? null) !== $target
            || ! in_array($config['url'] ?? null, [null, ''], true) || isset($config['read']) || isset($config['write'])) {
            throw new DatabaseSafetyViolation('Browser connection refused: effective SQLite configuration changed.');
        }
    }

    private function requiresTargetValidation(): bool
    {
        return $this->app->make(DatabaseGuard::class)->isIsolatedRole()
            || $this->app->make(AgentSessionGuard::class)->isAgentSession();
    }
}
