# Phase 3 — P0 prepared diff: disable the vulnerable @playwright/mcp@0.0.38 connector

**Prepared 2026-12-09. NOT applied. Host-global `~/.qoder/settings.json` requires explicit owner confirmation of this exact diff.**

## Target

`~/.qoder/settings.json` → `mcpServers.playwright` (user scope; verified present, `enabled: true`, status `failed/connectivity` in-session, argv pins `@playwright/mcp@0.0.38`).

0.0.38 is below both security floors recorded in this repository: the CVE-2025-9611 / GHSA-6fg3-hvw7-2fwq fix line (≥0.0.40) and the repo's own 0.0.86 pin (MCP_SETUP.md, `.mcp.json` at HEAD, `tools/mcp/launch-mcp.cjs`). The same vulnerable version is also in the npx cache and would resolve if the connector is retried after any npx cache repopulation.

## Exact diff (secrets: none present in this entry)

```json
// ~/.qoder/settings.json — mcpServers.playwright
-  "playwright": {
-    "command": "cmd.exe",
-    "args": ["/c", "npx", "-y", "@playwright/mcp@0.0.38"],
-    "env": { "MCP_SERVER_REQUEST_TIMEOUT": "120000" },
-    ... (any fields the UI added — preserved verbatim by the merge, never re-typed)
-  }
+  "playwright": {
+    "command": "cmd.exe",
+    "args": ["/c", "npx", "-y", "@playwright/mcp@0.0.38"],
+    "env": { "MCP_SERVER_REQUEST_TIMEOUT": "120000" },
+    "disabled": true
+  }
```

`disabled: true` is the Qoder-documented no-delete disable (official MCP reference, Common Optional Fields) — keeps the entry inspectable and reversible. One key added; no field rewritten. Application method: owner pastes/edits in Qoder (Settings → Connectors) or approves an agent-side `node` JSON load→merge→write with a timestamped `.bak` first (the established safe-edit pattern for this file). A restart of Qoder is required for the change to load; the saved value does not prove the runtime effect until the next session shows the server absent from `list_session_servers`.

## What is retained (unchanged)

- Playwright **CLI** 1.63.0 (`npx playwright --version` verified) — used by the repo browser harness.
- The repository browser harness: `tests/browser/`, `playwright.config.ts` (at HEAD), KI-73/KI-80 session-private rules — none of these read the connector.
- The `@playwright/mcp@0.0.86` **pinned** copies (tracked `.mcp.json` at HEAD uses `tools/mcp/launch-mcp.cjs @playwright/mcp@0.0.86`; Hermes config uses the same launcher) — unaffected; this diff touches only the Qoder user-scope entry pinned at 0.0.38.
- The separate marketplace plugin `plugin:playwright:playwright` (also `failed/connectivity` in-session): out of scope for this diff; recommended for a follow-up owner pass with the same `disabled: true` treatment if its resolved version is also sub-0.0.86 (unresolved — the plugin's pinned version was not inspectable without an additional authorized catalog read).

## Rollback

Remove the `"disabled": true` key (or restore the timestamped `.bak` of `~/.qoder/settings.json`), restart Qoder. No repository state is touched by this diff, so rollback is purely the host file.

## Alternatives considered (for the owner's choice, not executed)

1. **Bump to the pinned launcher instead of disabling** (stronger): replace args with `["D:\\...\\tools\\mcp\\launch-mcp.cjs", "@playwright/mcp@0.0.86"]` and `command` with the Node binary — mirrors Hermes/QwenWork integration and reuses the repo-pinned copy. Larger diff, still host-global.
2. **Delete the entry entirely** — simplest, but loses the configuration record; `disabled: true` is preferred per the no-deletion discipline.
