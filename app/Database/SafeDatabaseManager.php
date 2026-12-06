<?php

declare(strict_types=1);

namespace App\Database;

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
 * It checks the protected and expected database identities before resolving
 * or refreshing an isolated connection.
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
        $name = enum_value($name) ?: $this->getDefaultConnection();
        [$database] = $this->parseConnectionName($name);

        try {
            $this->assertSafeTarget('SafeDatabaseManager::connection', (string) $database);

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
     * @param  \UnitEnum|string|null  $name
     */
    public function reconnect($name = null): Connection
    {
        $name = enum_value($name) ?: $this->getDefaultConnection();
        [$database] = $this->parseConnectionName($name);

        try {
            $this->assertSafeTarget('SafeDatabaseManager::reconnect', (string) $database);

            return parent::reconnect($name);
        } catch (Throwable $e) {
            $this->purge($name);

            throw $e;
        }
    }

    private function assertSafeTarget(string $context, string $database): void
    {
        $guard = $this->app->make(DatabaseGuard::class);
        $guard->assertNotCanonical($context, $database);
        $guard->assertExpectedDatabaseStill($context, $database);
    }
}
