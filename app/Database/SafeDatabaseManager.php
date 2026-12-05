<?php

declare(strict_types=1);

namespace App\Database;

use App\Exceptions\DatabaseSafetyViolation;
use App\Services\DatabaseSafety\DatabaseGuard;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseManager;
use Throwable;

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
 * It also re-checks the expected-database identity on every resolution
 * (FS-INT-4): an isolated role that named `UMA_EXPECTED_DATABASE` at boot must
 * not be allowed to switch to a different scratch database after boot.
 */
class SafeDatabaseManager extends DatabaseManager
{
    /**
     * Get a database connection instance, purging any connection whose
     * establishment was refused by a `ConnectionEstablished` listener.
     *
     * @param  \UnitEnum|string|null  $name
     * @return Connection
     */
    public function connection($name = null)
    {
        $this->assertBrowserConnection(enum_value($name) ?: $this->getDefaultConnection());

        try {
            $connection = parent::connection($name);
        } catch (Throwable $e) {
            $name = $name ?? $this->getDefaultConnection();

            // A refused connection must not linger in `$this->connections`, or a
            // later `connection()` call would reuse it without re-dispatching
            // `ConnectionEstablished` and silently bypassing the guard.
            $this->purge($name);

            throw $e;
        }

        // Runtime expected-DB identity re-check: a post-boot config switch A→B
        // must not silently serve a connection whose resolved path no longer
        // matches UMA_EXPECTED_DATABASE.
        try {
            $this->app->make(DatabaseGuard::class)
                ->assertExpectedDatabaseStill('SafeDatabaseManager::connection', $name ?? $this->getDefaultConnection());
        } catch (DatabaseSafetyViolation $e) {
            $name = $name ?? $this->getDefaultConnection();
            $this->purge($name);

            throw $e;
        }

        return $connection;
    }

    /**
     * Validate the target before Laravel refreshes a cached connection's PDO.
     *
     * @param  \UnitEnum|string|null  $name
     */
    public function reconnect($name = null): Connection
    {
        $name = enum_value($name) ?: $this->getDefaultConnection();
        $this->assertBrowserConnection($name);
        [$database] = $this->parseConnectionName($name);

        try {
            $this->app->make(DatabaseGuard::class)
                ->assertExpectedDatabaseStill('SafeDatabaseManager::reconnect', (string) $database);

            return parent::reconnect($name);
        } catch (Throwable $e) {
            $this->purge($name);

            throw $e;
        }
    }

    public function connectUsing(\UnitEnum|string $name, array $config, bool $force = false)
    {
        if (getenv('UMA_BROWSER_BOOTSTRAP') === '1') {
            throw new DatabaseSafetyViolation('Browser connection refused: dynamic connections are not allowed.');
        }

        return parent::connectUsing($name, $config, $force);
    }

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
}
