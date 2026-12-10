<?php

declare(strict_types=1);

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
| `php artisan boost:mcp` — the tracked .mcp.json, the Hermes default and
| trainerdesk profiles, and the host-native registration. Tinker is not in
| the owner's exclusion ruling but is not in the trainerdesk allowlist
| either; it is recorded here as a known gap, not silently decided.
|
| Client-side allowlists (Hermes profiles, MCP client configs) remain
| advisory; this file is the enforced boundary.
*/

return [
    'mcp' => [
        'tools' => [
            'exclude' => [
                Laravel\Boost\Mcp\Tools\DatabaseQuery::class,
                Laravel\Boost\Mcp\Tools\RecordRule::class,
            ],
        ],
    ],
];
