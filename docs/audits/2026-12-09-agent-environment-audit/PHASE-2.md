# Phase 2 — Agent Environment Audit (approved items A, B, F, G, H, I)

- **Date:** 2026-12-09 (same session as Phase 1)
- **Owner decisions applied:** Approved A (Boost), B (trainerdesk-chat), F (ledger fix), G (skills-lock investigation). Deferred C, D, E (no Playwright/filesystem/git/search MCP work performed). Added scope H (hook latency) and I (Hermes diagnosis).
- **Companion to:** [AUDIT.md](AUDIT.md) (Phase 1). This file records before/after evidence, unresolved findings, rollback, and verification outcomes.
- **Instruments:** official docs (docs.qoder.com connectors/hooks/cli-hooks/mcp-reference, laravel.com/docs/13.x/boost), raw stdio JSON-RPC handshakes (node scripts in `.scratch-uma/agent-env-audit-2/`), `qoder-settings` catalog (`list_servers`/`list_session_servers`/`get_server`/`retry`), `where.exe`, `sha256sum`, real Agent dispatches, in-process timing benches.

## 0. Corrections to Phase 1 (evidence-based)

| Phase-1 claim | Phase-2 finding | Instrument |
|---|---|---|
| "Laravel Boost not configured for Qoder Desktop" | **Configured and registered** — host `~/.qoder/settings.json` carries `laravel-boost` (stdio, `php artisan boost:mcp`, cwd=repo); App catalog shows it `ready` at user scope. The real defect: the **session** instance is `disconnected` with `Connection closed` after a 30 s connect budget | `qoder-settings list_servers` + `list_session_servers` |
| "trainerdesk-chat has no Qoder connector" | A `trainerdesk-chat` **project-scope entry exists in Qoder's session config store** (not the absent repo `.mcp.json`) — status `disconnected`. So B's gap is connection, not configuration | `list_session_servers` |
| "Playwright MCP not connected (unpinned-resolve risk if added)" | A Playwright entry exists at **user scope pinned `@playwright/mcp@0.0.38` — below the 0.0.86 CVE pin** (GHSA-6fg3-hvw7-2fwq). It is `failed/connectivity` in-session (not spawning), but the pin defect is real and needs owner attention. A separate marketplace plugin `plugin:playwright:playwright` also exists and fails the same way | host settings shape read + `list_servers` |
| "73/79 delegation ledger rows are live payload garbage" | **All 79 pre-existing rows are test pollution**: `hooks.test.mjs:82` wrote its `s/unknown/x` fixture into the production ledger on every run, and no SubagentStart hook was registered in any config Qoder Desktop reads (`.claude/settings.json` is not a Qoder source). Zero live dispatches were ever logged | before/after row counts + capture hook |
| "MCP server config = host-global only (MCP_SETUP.md Qoder row)" | Per official docs, Qoder supports user `~/.qoder/settings.json`, **project `.qoder/settings.json` / `.settings.local.json`, and project `.mcp.json`** (approval-gated). MCP_SETUP.md's config-locations table is stale on this row | docs.qoder.com/cli/mcp-reference §Configuration Scope |

## 1. Requirement 1 (B): TrainerDesk Chat — prepared, verified at the protocol layer

**Verified (not assumed):**

- Pin intact: `server.py` SHA-256 `f6e38e35…` and `LICENSE` `d11f47c9…` match MCP_SETUP.md exactly; interpreter Python 3.12.10; mailbox `messages.sqlite3` present (`sha256sum` + `ls`).
- Stdio handshake against the pinned server: `initialize` → `agent-chat 2.0.0`, protocol `2025-06-18`; `tools/list` → `post_message`, `list_messages`, `list_rooms`, `get_detail` (raw JSON-RPC over stdio, `node` spawn of the pinned command line).
- Cross-process mailbox round-trip: posted directed probe (author `audit-phase2` → recipient `coordinator`, idempotency key `audit-phase2-probe-20261209-a`) from one process; read it back from a **second** process (`list_messages` returned id 1, body and recipients intact). Persistence across independent stdio clients proven.

**Finding (unresolved, owner-visible):** the mailbox held **only my probe** — id counter at 1. The 2026-11-26 messages (probe id 23, ACK id 24, docs notice 25) recorded in MCP_SETUP.md are gone; the DB was reset or replaced since. The documented "one shared mailbox" history is not in the file at `C:\Users\exatf\TrainerDesk-Messaging\messages.sqlite3`. No action taken (parity-never-deletes-recorded-data; and the discrepancy is the owner's to rule on).

**Prepared connector (NOT applied — host approval gate):**

```json
"trainerdesk-chat": {
  "type": "stdio",
  "command": "C:\\Program Files\\Python312\\python.exe",
  "args": ["-I", "-B", "-X", "utf8", "C:\\Users\\exatf\\TrainerDesk-Messaging\\server.py", "chat"],
  "env": { "AGENT_CHAT_DB": "C:\\Users\\exatf\\TrainerDesk-Messaging\\messages.sqlite3" },
  "timeout": 60000
}
```

Two application paths, owner's choice: (a) paste via Qoder **Extensions → Connectors → Add Connector** (the supported UI flow; user scope), or (b) merge into `~/.qoder/settings.json` `mcpServers`. A project-scope entry named `trainerdesk-chat` already exists in Qoder's project store and is `disconnected`; if it can be corrected via `manage_app_mcp update` with the config above, that avoids a host-global edit entirely — that update action is part of the pending owner menu, not executed now.

**Why disconnected today (probable cause, unconfirmed):** `${TRAINERDESK_CHAT_PYTHON}`-style variables resolve at *host* launch; Qoder's project-scope entry likely carries unexpanded placeholders or a wrong path. Session list shows it with `toolCount: 0`, no error payload. Requires the owner's UI or an approved config read to confirm the stored value.

## 2. Requirement 3 (A): Laravel Boost — reachable, verified at three layers, NOT connected in-session

**Layer 1 — installation (verified):** `laravel/boost ^2.10` in composer.json:23; `php artisan list` shows `boost:mcp` + 4 subcommands. No reinstall performed.

**Layer 2 — MCP protocol (verified live, scratch checkout):** raw stdio handshake against `php artisan boost:mcp` → `Laravel Boost v0.0.1`, protocol `2025-11-25`, capabilities tools+resources+prompts. `tools/list` → **10 tools**: `application-info`, `browser-logs`, `database-connections`, `database-query`, `database-schema`, `get-absolute-url`, `last-error`, `read-log-entries`, `record-rule`, `search-docs` (matches laravel.com/docs/13.x/boost §Available MCP Tools).

**Layer 3 — read-only invocations (verified):** `application-info` → PHP 8.5, Laravel 13.44.1, sqlite, full package roster. `database-schema` → `{"engine":"sqlite","tables":[]}`. `last-error` → clean "log file not found" (scratch has no logs). `database-query` → clean absolute-path failure **scoped to the scratch cwd** (`boost-wt/database/database.sqlite`), while the main dev DB fingerprint was unchanged before/after (5,292,032 bytes) — cwd isolation proven against database-isolation policy.

**Working-directory finding (measured):** the repo working tree is **missing `artisan` and `.env`/`.env.example`** (peer deletions, uncommitted: `git status` shows ` D artisan`, ` D .env.example`, ` D .mcp.json`). The host connector's `cwd: D:\Projects\umamusume-laravel13` therefore **cannot start Boost right now** — spawn dies with `Could not open input file: artisan`. Verified by direct spawn. Probes were run from a `git archive HEAD` extraction in `.scratch-uma/agent-env-audit-2/boost-wt/` with a vendor junction + `.env` copied from the archived `.env.example`. **Not overwritten; not restored.** The host entry will connect only after the peer lands/restores those files.

**Security audit of exposed tools (before any broader grant):**

| Tool | Class | Policy note |
|---|---|---|
| application-info, database-connections, database-schema, get-absolute-url | read/pure | safe |
| browser-logs, last-error, read-log-entries | read (logs) | safe; `.env` deny rules unaffected |
| database-query | read-SQL, cwd-local | **isolation proven** (scratch could not see dev DB); `.claude/settings.json` `Read(./database/*.sqlite)` does not reach MCP results — residual exposure is the DB's own contents, acceptable per loopback-only model, but worth noting |
| **record-rule** | **WRITE to tracked `.ai/rules/**`** | repo-protected instruction surface; AGENTS.md §11 lists `.ai/**` as tracked source. Per Hermes precedent (`host-targets.json` `trainerdesk` profile), expose via **include-allowlist without `record-rule`** for agent-facing configs, or leave enabled only for owner-initiated sessions. Not gated by any current policy table (`policy.json` has no MCP rules) |
| search-docs | network GET (hosted docs API) | allowed by §10a explicitly; **currently broken** — `E_THROWABLE: array_map(): Argument #2 ($array) must be of type array, null given` reproduced twice with two argument shapes (probable upstream bug in Boost 2.10 / PHP 8.5 interaction; recorded, not fixed) |

**In-session connector state (verified via qoder-settings):** user-scope custom entry `laravel-boost` — `enabled: true`, status `ready` in the App catalog, but the *session* instance is `disconnected` (`Connection closed`), `toolCount: 0`, `list_tools` → 0. Two `retry` actions accepted; session status did not recover within the wait window (expected: spawn fails on the missing `artisan`). **Bridge exists; car is on the road only after the tree regains `artisan`.**

## 3. Requirement 2 (F): Delegation ledger — root-caused, fixed, regression-proofed, verified live

**Actual payload captured before any change** (temporary capture hook in project `.qoder/settings.json`, then a real dispatch):

```json
{"session_id":"24e8d451-…","transcript_path":"…","cwd":"D:\\Projects\\umamusume-laravel13",
 "hook_event_name":"SubagentStart","workspace_dirs":["D:\\Projects\\umamusume-laravel13"],
 "model":"zai-org/glm-5.3-flash","permission_mode":"auto",
 "agent_id":"affed5a8edb3f0cd2","agent_type":"general-purpose"}
```

This matches the official CLI hooks reference exactly: SubagentStart carries `agent_id`, `agent_type` + common fields; **no `parent_id`, no prompt/task field**. So: `session_id` is the parent identity (used as `parent_id`), `agent_id` is the child, `task` cannot be derived — the fixed hook leaves it empty rather than fabricating.

**Changes:**

1. `.claude/hooks/delegation-log.mjs` — now maps Qoder shape (`session_id`→`parent_id`, `agent_id`→`child_id`, `agent_type` recorded) while keeping the Claude/Copilot `PreToolUse(Task)` shape (`tool_input.prompt`→`task`, `subagent_type`→`agent_type`). Output path overridable via `DELEGATION_LOG_FILE` env (test isolation). No new dependencies.
2. `.tooling/hooks.test.mjs` — fixture rows redirected to a scratch file; **production ledger can no longer be polluted by the test suite** (the historical root cause). Added fixtures 8a (Qoder SubagentStart shape: real field mapping, `task === ''` asserted) and 8b (Claude Task shape: prompt excerpt + subagent_type). Fixtures use no fabricated parent IDs — the Qoder fixture carries a synthetic but explicitly test-scoped `session_id` in an isolated file, not the shared ledger.
3. `.qoder/settings.json` (project scope, **gitignored** — no host-global change, no peer-tree impact): registered `SubagentStart` → `delegation-log.mjs`. This is the registration that was missing.
4. Capture hook removed from settings after the payload was read (registration now points at the real hook).

**Verification:**

- `node .tooling/hooks.test.mjs` → all assertions passed; production ledger row count unchanged across the run (79 → 79 during tests).
- Real dispatch (Explore subagent) after registration → ledger row 80: `{"parent_id":"24e8d451-ff85-…","child_id":"a918919117e520d10","agent_type":"Explore","depth":0,"task":""}`. True identities, no fabrication. End-to-end verified.
- `node .scratch-uma/agent-env-audit-2/validate.mjs` → settings JSON valid after every edit.

**Rollback:** `git checkout -- .claude/hooks/delegation-log.mjs .tooling/hooks.test.mjs` (both tracked, uncommitted) and remove the `SubagentStart` block from `.qoder/settings.json`. No other state touched.

## 4. Requirement 4 (G): Skills-lock — exact report produced, no regeneration

Set difference (35 locked vs 49 on-disk dirs):

- **Locked but not installed (19):** api-and-interface-design, ci-cd-and-automation, code-simplification, constraint-driven-development, context-engineering, debugging-and-error-recovery, deprecation-and-migration, design-taste-frontend, documentation-and-adrs, frontend-ui-engineering, git-workflow-and-versioning, i-have-adhd, idea-refine, interview-me, observability-and-instrumentation, performance-optimization, security-and-hardening, shipping-and-launch, source-driven-development.
- **Installed but not locked (33):** the 9router family (8), awesome-design, banner-design, brand, creating-models, deploying-to-cloud, design, design-review, design-system, fetch-pipeline, impeccable, inertia-vue-development, infer-conventions, jev-eval, laravel-best-practices, pest-testing, playwright-cli, retro, review, running-tests, slides, tailwindcss-development, testing-best-practices, ui-styling, ui-ux-pro-max, verification-before-completion.

Hash drift (8 locked skills whose `SKILL.md` no longer matches the pinned `computedHash`): antislop, antislop-code, antislop-copywriting, antislop-human, antislop-layoutmobile, antislop-ui, modern-web-guidance, typesafe-ai. 8 more locked skills carry an **empty `computedHash`** (browser-testing-with-devtools, code-review-and-quality, doubt-driven-development, incremental-implementation, planning-and-task-breakdown, spec-driven-development, test-driven-development, using-agent-skills) — un-pinnable as recorded. 15 of 19 installed locked skills have no hash at all or drifted; 0/15 with a recorded hash currently verify.

Context: `.agents/` is **entirely gitignored** (0 tracked files; `git check-ignore` + `git ls-files` both confirm), so there is no git history to explain drift — on-disk copies were updated after the lock was written. Note `laravel-best-practices`, `pest-testing`, `inertia-vue-development` etc. appearing "unlocked" suggests the 33 were installed by a *different* mechanism (Laravel Boost `boost:install` writes `.ai/skills/`, and `npx skills` installs to `~/.agents/skills/` with a lock of its own) — the repo `.agents/skills-lock.json` tracks only one installer's output.

**No lockfile regeneration, no reinstall** (as ordered). Reconciliation plan options for the owner: (a) re-pin from source with hashes for the 19 missing + 8 drifted, (b) regenerate the lock from disk and bless the 33, (c) split the lock per installer. Each is a separate approval.

## 5. Requirement 5 (H): Hook latency — cold/warm separated, overhead attributed, threshold retained

**Intrinsic cost (in-process, 20 µs classify, ~13 ms cold ESM imports, ~5 ms log write)** — the hook's own work is ~50 ms worst case. **Dominant cost is the Node.js spawn floor itself: median 305 ms (min 171 / max 405 ms) for `node -e process.exit(0)` on this host.** Full hook runs: non-shell early-exit median 289 ms; allow-path median 542 ms; deny-path median 296 ms; 20-run sample min 207 / median 579 / max 1154 ms. The preflight's 1975 ms reading is load tail (the machine was also serving browser-test infra), not hook inefficiency.

**Verdict:** the hook is not the problem — the 500 ms ceiling sits **below this host's Node spawn floor**, so any synchronous Node command-hook can breach it on a busy machine. Threshold retained per instruction. Options for a future ruling (not implemented): raise the ceiling to ~1.5 s, or move the latency check to a `warm` run with a documented floor. `claude-pretooluse.mjs` itself has no fixable hotspot (2 small ESM imports, 13 regex rules, one append).

## 6. Requirement 6 (I): Hermes — staged diagnosis, blocker root-caused, checks enumerated

Stages, separately measured (`spawnSync('hermes', …)`, generous timeouts, output read fully):

| Stage | Result | Evidence |
|---|---|---|
| Executable discovery | **verified** | `where.exe hermes` → `C:\Users\exatf\AppData\Local\hermes\bin\hermes.exe`, exit 0 |
| Process startup | **verified, slow** | `hermes --version` answered in **37.1 s / 19.6 s / 63.8 s** across runs (v0.23.6 stable, Python 3.14.9, "Update available") |
| Preflight timeout | **root cause** | preflight ceiling is 15 s (`HERMES_PROBE_TIMEOUT_MS`, `.tooling/hooks-preflight.mjs:184`) — the CLI answers, but 2.4× slower than the probe window; `spawnSync` kills it (`ETIMEDOUT`, SIGKILL + taskkill /T per the preflight's own comment about a surviving node grandchild) |
| Config read | **verified** | `config get platform_toolsets.cli` → `file, web, search, code_execution, tinyfish, memory` (36.7 s); trainerdesk profile → `file, web, search, memory` (23.6 s) |
| Hook registration | **verified** | `hooks list` (22.3 s): 2 pre_tool_call controls, both `✓ allowed` — `hermes-pretooluse.mjs` matcher `terminal\|process`, `code-exec-guard.mjs` matcher `execute_code` |
| Consent freshness | **finding** | both approvals show `⚠ script modified since approval` (approved 2026-11-30, scripts touched 2026-12-07) — matches the `hermes-shell-hooks` target's own note; owner should re-approve via `hermes hooks doctor` (owner action, not mine) |
| MCP connectivity | **verified (list-level)** | `mcp list` (32.4 s): `laravel-boost ✓ enabled`, `playwright ✓ enabled`, `context7 ✓ enabled`, `trainerdesk-chat ✓ enabled` |
| Successful live invocation | **not performed** | an agent turn would spend provider tokens; not authorized for an audit probe. Config + registration + allowlist verified short of invocation |

**Per-check classification (preflight's 11 skipped, now resolved):**

| Skipped check | Now |
|---|---|
| hermes CLI available | **fail → pass** (timeout was the only cause) |
| hermes effective toolset narrowed | **pass** (terminal absent from CLI toolset) |
| hermes pre_tool_call hooks registered | **pass** (both listed, allowed) |
| hermes mcp servers lazy | pass-by-config (`lazy: true` in host-targets intent; list-level enabled) |
| hermes laravel-boost absolute paths + cwd | **pass** (absolute php + absolute artisan + cwd read from config) |
| trainerdesk profile S1 narrowing | **pass** (no terminal/code_execution) |
| trainerdesk Boost allowlist excludes record-rule | **pass** (9-tool include list, no record-rule) |
| trainerdesk outbound A2A parked | not directly read this pass (config target `plugins.disabled` — config-file analog verified in host-targets; CLI read deferred to keep probe count bounded) — *reported, not silently counted* |
| hermes hooks consent (default) | **stale-approval finding** (scripts modified after approval) |
| hermes hooks consent (trainerdesk) | same finding |
| hermes pre_tool_call matchers match tool names | **pass** (`terminal\|process`, `execute_code` — the 2026-12-07 fix) |

**Recommended (not implemented):** raise `HERMES_PROBE_TIMEOUT_MS` to 90000 for the preflight, or make the preflight accept a `--hermes-skip-live` owner switch; both are repo-file edits for a later approval. The 2026-12-08 preflight comment already documents the taskkill/reap behavior, so a longer timeout is the minimal change.

## 7. Session-MCP non-connection root cause (discovered during A/B)

`qoder-settings list_servers` (authoritative): user-scope stdio entries `filesystem`, `git`, `gitkraken`, `tavily`, `playwright` all **`status: failed, failureCategory: connectivity`, "did not finish connecting within 30000ms"**; `laravel-boost` `ready` in catalog but session-`disconnected` ("Connection closed"); only the two HTTP servers (Context7, langfuse-docs) plus plugins/in-process servers connect. Root cause candidates measured: npx cold-start cost (MCP_SETUP.md: 50–140 s vs 30 s budget; `@playwright/mcp@0.0.38` + others in the npx cache) and QwenWork's earlier fix pattern (use the repo `tools/mcp/launch-mcp.cjs` launcher, pin versions, avoid npx). This aligns with MCP_SETUP.md's own "spawn failure, not slow server" guidance. Owner menu item below.

## 8. Verification outcomes and unverified areas

Verified this phase: trainerdesk pin + handshake + cross-process mailbox; Boost install/handshake/tools/3 read-only calls + cwd isolation + main-DB fingerprint unchanged; ledger fix end-to-end (tests isolated, real dispatch logged with true IDs); skills-lock exact diff + hash drift + gitignore context; hook latency cold/warm/in-process breakdown; Hermes per-stage timings + config reads + hook registration; session MCP per-server status via qoder-settings.

Not verified (stated plainly): a live Hermes agent turn (token cost); `trainerdesk-chat` inside a Qoder session (connector not authorized to apply); Boost `search-docs` (upstream error) and `record-rule` (write tool, not invoked); Boost connection *in a Qoder session* (blocked by peer-deleted `artisan`); whether the `trainerdesk-chat` project-scope entry stores resolvable paths (needs owner UI or an approved `get_server` on the project target, which returned `MCP_CONFIG_ENTRY_NOT_FOUND` for the `project` source kind — only the `session` target resolved).

## 9. Owner menu (pending decisions — nothing executed)

- **a.** Apply the prepared `trainerdesk-chat` connector (choose: Qoder UI paste at user scope / project-scope entry correction / `~/.qoder/settings.json` merge). Then re-verify per MCP_SETUP §"Cross-client verification procedure" (probe already proven at the protocol layer).
- **b.** Restore the peer-deleted `artisan`/`.env`/`.env.example`/`.mcp.json` working-tree files (or wait for the peer's landing) — precondition for the already-registered `laravel-boost` connector to start.
- **c.** Rule on `record-rule` exposure for Qoder-side Boost (recommend: exclude, mirroring the Hermes trainerdesk allowlist).
- **d.** Rule on the Playwright `@playwright/mcp@0.0.38` pin (below CVE 0.0.86 floor): bump the host entry to the 0.0.86-pinned launcher, or remove the entry.
- **e.** Skills-lock reconciliation plan (options a/b/c in §4) — separate approval, as ordered.
- **f.** Preflight changes: raise `HERMES_PROBE_TIMEOUT_MS` to 90000 (repo-file edit); optionally owner re-approval of Hermes hooks via `hermes hooks doctor`.
- **g.** Rule on the empty/reset mailbox DB (the 2026-11-26 messages are absent from the documented path).
- **h.** Optionally raise the preflight latency ceiling to reflect the measured Node spawn floor (~1.5 s) — threshold change needs explicit owner approval, so it stays a menu item.
