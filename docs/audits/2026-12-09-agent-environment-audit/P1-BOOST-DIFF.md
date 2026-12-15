# Phase 3 — P1: prepared diffs for Laravel Boost connector (record-rule exclusion + timeout)

**Prepared 2026-12-09. NOT applied. Two application paths; both pending owner confirmation.**

## Current state (verified)

- Host `~/.qoder/settings.json` `mcpServers.laravel-boost`: `{"command":"php","args":["artisan","boost:mcp"],"cwd":"D:\\Projects\\umamusume-laravel13"}` — user scope, `enabled: true`.
- In-session status: `disconnected`, `Connection closed` — spawn dies because the working tree currently lacks `artisan` (P0 finding; peer deletion, not restored by this audit).
- Exposed tools (verified by tools/list): 10, including the WRITE tool `record-rule` (`.ai/rules/**`, a tracked instruction surface) and the SQL tool `database-query`.

## Diff A — harden the existing user-scope entry (recommended)

```json
// ~/.qoder/settings.json — mcpServers["laravel-boost"]
-  "laravel-boost": {
-    "command": "php",
-    "args": ["artisan", "boost:mcp"],
-    "cwd": "D:\\Projects\\umamusume-laravel13"
-  }
+  "laravel-boost": {
+    "command": "C:\\Users\\exatf\\AppData\\Local\\Programs\\PHP\\current\\php.exe",
+    "args": ["D:\\Projects\\umamusume-laravel13\\artisan", "boost:mcp"],
+    "cwd": "D:\\Projects\\umamusume-laravel13",
+    "timeout": 60000,
+    "includeTools": ["application-info", "browser-logs", "database-connections",
+                     "database-schema", "get-absolute-url", "last-error",
+                     "read-log-entries", "search-docs"]
+  }
```

Changes, each with its reason:

1. **Absolute PHP path** — MCP_SETUP.md's Windows spawn rule ("bare `php` depends on PATH"; the verified interpreter is `C:\Users\exatf\AppData\Local\Programs\PHP\current\php.exe`, confirmed `where.exe php`).
2. **Absolute artisan path** — the same rule as Hermes's fixed entry (`host-targets.json` `hermes-mcp-laravel-boost`: absolute paths + explicit cwd to avoid `Could not open input file: artisan` when the client spawns from its own launch directory).
3. **`timeout: 60000`** — Qoder's connect budget is 30 s; Laravel's first boot (config + provider scan) measured 8–13 s cold in this audit, but peer-loaded machines exceed it (the in-session failure was a 30 s connect timeout). 60 s leaves headroom without hanging.
4. **`includeTools` WITHOUT `record-rule`** — the repo's tracked instruction surface (`.ai/rules/**`, AGENTS.md §11) must not be writable by an agent-facing MCP tool. Mirrors the Hermes trainerdesk profile allowlist already on record (9 tools, no record-rule). `database-query` is excluded **by omission from the allowlist only if the owner opts for the stricter cut below**; the default keeps it (see §database-query review).

## Diff B — stricter variant (owner's call): also exclude database-query

Same as Diff A but `includeTools` drops `database-query` too. Choose B if the DB write-residual (below) is unacceptable for agent-facing sessions.

## database-query permissions review (requirement: "one unchanged fingerprint does not establish comprehensive write protection")

Source-verified (vendor/laravel/boost/src/Mcp/Tools/DatabaseQuery.php, read this phase):

- `#[IsReadOnly]` is only a **hint** (`readOnlyHint` attribute; advisory metadata, not enforcement).
- Enforcement is three-layer: (1) lexical allowlist (SELECT/SHOW/EXPLAIN/DESCRIBE/DESC/WITH…SELECT/VALUES/TABLE; stacked statements rejected; `INTO` always rejected; write keywords rejected at statement boundaries; MySQL version-gated comments rejected); (2) **engine-enforced read-only transaction** — MySQL/MariaDB `SET TRANSACTION READ ONLY`, PostgreSQL same, SQLite `PRAGMA query_only = ON`; (3) unconditional `rollBack()` in `finally`.
- **Live-probed** against a throwaway scratch DB (never the dev DB): `INSERT`, `UPDATE`, `DELETE`, stacked `SELECT; DROP TABLE`, `WITH … INSERT`, and `PRAGMA journal_mode=DELETE` all **REFUSED**; `SELECT COUNT(*)` returned the seed row; independent PDO verification showed rows=1 / notes=seed unchanged after all attempts.
- Residual risks that remain even so (why the fingerprint alone is insufficient, stated plainly): `ATTACH DATABASE` is not in the write-keyword list (SQLite-specific; a crafted read query could in principle attach another file — engine `query_only` does not block ATTACH); user-defined functions are not registerable here, and multi-statement injection is blocked, but the guard is vendor code that can change between Boost versions. **Mitigation for this repo:** the connector pins cwd to the repo, the dev DB is loopback-only, and §9 gates run on scratch DBs — with Diff A applied, keep `database-query` enabled but treat its verdicts as read-path evidence only, never as a write guarantee; re-run this probe after any Boost upgrade (the probe script is preserved at `.scratch-uma/agent-env-audit-2/boost-write-probe.mjs`).

## Rollback

Restore the timestamped `.bak` of `~/.qoder/settings.json` (merge edit) or remove the added keys; for the project-store path, `manage_app_mcp delete` on the added entry. No repository files are touched by this diff.

## Preconditions

- Diff A/B become connectable only after the P0 tree restoration (missing `artisan`) is resolved by the peer/owner.
- After applying, verify with: `get_server` → `ready`; a session `tools/list` → 8 (or 7) tools, no `record-rule`; one `application-info` call.
