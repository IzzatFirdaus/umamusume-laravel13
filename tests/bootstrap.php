<?php

/**
 * Test-run environment shim: drop oversized host variables before the test
 * subprocess is spawned, so Symfony Process stays under the Windows 32767
 * UTF-16 env-block limit.
 *
 * `php artisan test` (Collision TestCommand) spawns a Pest/PHPUnit child that
 * inherits the full parent environment. On hosts running inside an agent
 * harness, CODEBUDDY_MCP_CONFIG alone is ~16.8 KB and the whole block exceeds
 * 32767, so proc_open throws InvalidArgumentException before any test runs.
 *
 * This shim runs before vendor/autoload.php (as PHPUnit bootstrap) and before
 * Laravel boots (artisan test branch). It removes only the named oversized
 * host vars from $_ENV/$_SERVER/getenv. Session markers (CODEBUDDY_SESSION_ID,
 * CLAUDE_SESSION_ID), DB-safety vars (UMA_DATABASE_ROLE, DB_DATABASE, etc.) and
 * phpunit.xml <env>/<server> test overrides are preserved.
 *
 * ponytail: hardcoded host-var list; add vars here if a future harness bloats
 * the block again. Upgrade path: compute the block and drop largest non-safe
 * vars dynamically if the list grows past 3 entries.
 */
$__trainerdeskDrop = [
    'CODEBUDDY_MCP_CONFIG',
    'CODEBUDDY_SKILL_DESC_MAX_OVERRIDES',
];

foreach ($__trainerdeskDrop as $__name) {
    unset($_ENV[$__name], $_SERVER[$__name]);
    if (getenv($__name) !== false) {
        putenv($__name);
    }
}

unset($__trainerdeskDrop, $__name);

require __DIR__.'/../vendor/autoload.php';
