<?php

declare(strict_types=1);
use Laravel\Boost\Mcp\Tools\DatabaseQuery;
use Laravel\Boost\Mcp\Tools\RecordRule;

/*
|--------------------------------------------------------------------------
| Boost MCP capability exclusions (owner-mandated, 2026-12-09)
|--------------------------------------------------------------------------
|
| The owner ruled database-query and record-rule excluded from agent reach.
| Laravel Boost enforces this server-side at BOTH surfaces: the tool
| discovery list (Boost::filterPrimitives) and every tool call
| (ToolRegistry::isToolAllowed) read config('boost.mcp.tools.exclude'),
| so one tracked file governs every client registration that launches
| `php artisan boost:mcp` - the tracked .mcp.json, the Hermes default and
| trainerdesk profiles, and the host-native registration.
|
| Tinker is NOT a Boost tool: the booted server registers ten tools and it is
| not among them (it self-deregisters unless boost.tinker_tool_enabled is
| true, and no tracked config sets it). The owner DID extend the ruling to
| tinker, but it cannot be excluded here - this file has no reach over it.
| Unauthorised Tinker execution through `agent:tinker` /
| `tools/agent-run.php --tinker` is restricted on the agent-run launcher
| instead, where effective enforcement is likewise UNVERIFIED.
|
| Client-side allowlists (Hermes profiles, MCP client configs) remain
| advisory. This file is capability narrowing at the server, NOT host
| containment: it cannot constrain a process that bypasses this server.
*/

return [
    'mcp' => [
        'tools' => [
            'exclude' => [
                DatabaseQuery::class,
                RecordRule::class,
            ],
        ],
    ],
];
