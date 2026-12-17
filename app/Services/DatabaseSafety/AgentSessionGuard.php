<?php

declare(strict_types=1);

namespace App\Services\DatabaseSafety;

use App\Exceptions\DatabaseSafetyViolation;
use Illuminate\Database\Events\ConnectionEstablished;

/**
 * The fail-safe execution boundary: it lives where the application hands out a
 * database connection, not where a caller remembers to ask for it.
 *
 * Every previous guard layer is opt-in — it protects only when a role is
 * declared (`assertIsolatedContext`, `assertWriteSafe`) or only when a
 * destructive command is named (`assertCommandSafe`). A Tinker session, a
 * custom script, or a factory sweep that declares nothing at all sails past
 * all of them and writes the canonical file. That is how the synthetic
 * trainees entered `database/database.sqlite` on 2026-11-24.
 *
 * This listener inverts the default for *agent-looking* processes: any process
 * that carries an agent session marker (`CLAUDE_SESSION_ID` / `CODEBUDDY_SESSION_ID`)
 * and targets the canonical file is refused. Agent sessions must use an
 * isolated role with a non-canonical, absolute database path.
 * The Trainer's own interactive use — no session marker in the environment —
 * is never touched, so the application keeps working exactly as before.
 *
 * It listens to `ConnectionEstablished`, which the `DatabaseManager` fires on
 * every resolved connection (`connection()`, `connectUsing()`, `build()`),
 * so Query Builder writes, Eloquent mass operations, seeders, and Tinker all
 * pass through the same boundary before the first statement runs.
 */
class AgentSessionGuard
{
    /**
     * The environment variables that identify a process launched by a coding
     * agent. Their presence is not an authorization — it is the trigger for
     * the fail-safe refusal.
     */
    private const AGENT_MARKERS = [
        'CLAUDE_SESSION_ID',
        'CODEBUDDY_SESSION_ID',
    ];

    public function __construct(private readonly DatabaseGuard $guard) {}

    /**
     * Whether this process looks like an agent session.
     */
    public function isAgentSession(): bool
    {
        foreach (self::AGENT_MARKERS as $marker) {
            $values = [
                isset($_SERVER[$marker]) ? $_SERVER[$marker] : null,
                isset($_ENV[$marker]) ? $_ENV[$marker] : null,
                getenv($marker),
            ];

            foreach ($values as $value) {
                // A marker is any non-empty string in any source. Check each
                // source independently so a falsy value in one source does not
                // hide a valid marker in another (no ?? short-circuit).
                if (is_string($value) && $value !== '') {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Retired: whether the operator explicitly authorised a canonical write for
     * this session (always false).
     *
     * Decision 4 / O-3 amendment (2026-12-17): the former operator-acknowledgement
     * path (UMA_OPERATOR_ACKNOWLEDGED=yes) is retired. There is no override for
     * any role, shell or session; this method always denies.
     */
    public function isOperatorAuthorised(): bool
    {
        return false;
    }

    /**
     * The registered entry point: refuse an agent process that established a
     * connection to the canonical database without having isolated itself.
     */
    public function onConnectionEstablished(ConnectionEstablished $event): void
    {
        $this->assertTargetAllowed($event->connection->getConfig());
    }

    /** @param array<string, mixed> $target */
    public function assertTargetAllowed(array $target): void
    {
        if (! $this->isAgentSession() || ! $this->guard->targetsCanonical($target)) {
            return;
        }

        $session = 'unknown';
        foreach (['CODEBUDDY_SESSION_ID', 'CLAUDE_SESSION_ID'] as $marker) {
            $values = [
                isset($_SERVER[$marker]) ? $_SERVER[$marker] : null,
                isset($_ENV[$marker]) ? $_ENV[$marker] : null,
                getenv($marker),
            ];

            foreach ($values as $value) {
                if (is_string($value) && $value !== '') {
                    $session = $value;
                    break 2;
                }
            }
        }

        throw new DatabaseSafetyViolation(
            'Agent session ['.substr($session, 0, 8).'] cannot connect to the canonical development '
            .'database. Use an isolated database role and an absolute scratch path.'
        );
    }
}
