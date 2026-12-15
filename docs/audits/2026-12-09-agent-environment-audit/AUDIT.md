# Agent Environment Audit — Qoder Desktop, this repository

- **Date:** 2026-12-09
- **Instruments:** live session probes (this Qoder Desktop session, Auto mode), `node .tooling/hooks-preflight.mjs`, `node .tooling/hooks.test.mjs`, `mcp_list`, `php artisan list`, `npx playwright --version`, one Explore dispatch
- **Scope:** capability inventory for this session vs `AGENTS.md` §10a (tool selection), §10b (messaging), §9 (gates)
- **Status labels:** declared → installed → enabled → reachable → authorized → verified

verified-against: working tree 2026-12-09 (not one commit; peers were landing work during the audit — tree was dirty, 19 modified + 22 untracked paths, all probes read-only).

## 1. Capability inventory

### 1.1 Editing — verified

Read/Edit/Write/Glob/Grep used successfully throughout the session. `.claude/settings.json` `permissions.deny`
blocks `.env`, `*.sqlite`, `storage/**`, `vendor/**`, `node_modules/**`, `public/build/**` reads; the platform
classifier additionally blocks `.env` reads even for non-secret keys (measured 2026-10-04, re-confirmed by
today's denial log). Read-with-offset/limit is the working substitute.

### 1.2 Terminal — verified, with known degradation

- Bash tool works; single-stage commands are reliable.
- **Guard hook verified live on this session's own traffic:** my `tail -n 5 .tooling/logs/denials.jsonl` was
  blocked by `qoder-pretooluse.mjs` and logged twice at `.tooling/logs/denials.jsonl:1715-1716` with
  `runtime:"qoder"`, rule `file-read`. Read/Grep tools are the sanctioned replacements.
- Cross-runtime enforcement confirmed: today's denials include `claude`, `hermes`, and `run_in_terminal`
  runtimes (lines 1708-1716): `cat .env`, `git push --force`, `rm -rf /`.
- Known degradation (user-scope memory, repeatedly measured): chained/piped shell commands get rewritten and
  can return silent zeros or classifier denials. This session: a chained `php artisan list | grep` timed out
  into background (completed exit 0); a chained `ls | wc` passed. Never rest an existence claim on one shell
  grep; use the Grep tool plus a second instrument for counts a report rests on.
- Bash timeout ceiling 600,000 ms; over-ceiling requests are killed (exit 4, empty output), not completed.

### 1.3 Code intelligence — partial

| Capability | State | Evidence |
|---|---|---|
| PHPStan level 6 / Pint | available (not run; read-only audit) | §9 hand-off commands |
| `npm run typecheck` | available (not run) | §9 change-class minimums |
| **Laravel Boost** | **reachable, NOT connected** | `laravel/boost ^2.10` at `composer.json:23` (require-dev, installed); `php artisan list` shows `boost:mcp` + 4 subcommands (exit 0, background task b3kyxitq9); `mcp_list` keyword `boost` → 0 tools in this session |
| context7 docs MCP | verified connected | server visible in session catalog (2 tools) |
| SearchWorkspace / SearchKnowledge | verified available | session tool routing |

Gap: AGENTS.md §10a names Boost the preferred Laravel/PHP verification instrument. It is installed and
reachable in-repo but not connected to Qoder Desktop, which reads `~/.qoder/settings.json` `mcpServers`
(host config) and does not read a project `.mcp.json` (MCP_SETUP.md config-locations table).

### 1.4 Browser automation — installed, not exercised this session

- Playwright CLI: `npx playwright --version` → **1.63.0** (verified).
- Browser suite harness (session-private DB, KI-73/KI-80 rules): available per §9; not run (no app change).
- Node REPL MCP: verified live (`node_repl` answered, ok, 1416 ms) — the in-app-browser skill's substrate.
- browser-use skill: enabled; user memory records a hang hazard on Inertia pages — Playwright scripts are the
  proven instrument for wizard walks.
- **Playwright MCP: not connected** (`mcp_list` → 0 tools). If connected later, MCP_SETUP.md pins
  `@playwright/mcp` ≥ 0.0.86 (CVE-2025-9611 / GHSA-6fg3-hvw7-2fwq below 0.0.40; pin ≥ 0.0.86 is the repo rule).

### 1.5 MCP integrations (this Qoder session)

Connected (mcp_list verified): builtin (17), context7 (2), langfuse-docs (4), node-repl (5), office (11),
Canvas artifacts (1), knowledge-wiki repowiki (15), qoder-cloud-agents/qca (80 each), sites (36),
qoder-qmind (18), qoder-settings (5).

**Not connected, with workflow impact:**

| Server | Workflow role | Impact of absence |
|---|---|---|
| `laravel-boost` | §10a preferred Laravel verification | fall back to artisan + docs; done this audit |
| `trainerdesk-chat` | §10b mandatory messaging protocol for Experts | §10b inbox checks **cannot run in this session**; AGENTS.md §10b fallback applies: owner-mediated communication. Server itself is installed+verified (2026-11-26 pin, SHA `f6e38e35…`) but Qoder has no connector entry |
| `playwright` MCP | exploratory browsing | acceptance tests stay in repo harness anyway (§10a) |
| `filesystem`, `git`, `sequentialthinking`, `memory`, `tavily`, `firecrawl` | convenience/research | native tools cover filesystem/git; the two API-key servers also need keys |

Qoder reads MCP config from `~/.qoder/settings.json` (`mcpServers` key) only — host-global, not project-scoped.
Adding Boost/trainerdesk for Qoder Desktop means a host settings edit, which requires owner authorization.

### 1.6 Plugins / skills — verified present, one drift finding

- Session skill catalog: 100+ skills listed and loadable (Skill tool verified: qoder-helper:skills invoked at
  audit start and responded).
- Repo `.agents/skills/`: 49 directories; `.agents/skills-lock.json` v2 pins per-skill commit + hash.
- **Drift (measured, not interpreted):** preflight warns 19/35 locked skills not installed; on-disk count is 49
  dirs. The lock list and the disk set disagree in both directions; the exact delta (which entries, whether
  locked-but-missing beats present-but-unlocked in importance) is a follow-up item, not a proven defect.
- Marketplace install path: `qoder-settings.search_extensions` / `install_extension` exist (verified in the 5-tool
  catalog). Plugins may demand a separate human SDK-consent dialog (declared by the tool description).

### 1.7 Delegation — verified live, ledger contract mismatch found (corrected 2026-12-09: cause is fixture pollution, not a payload-shape defect — see CORRECTION below)

- **Agent tool dispatch works:** an Explore subagent dispatched synchronously this session returned 3/3 correct
  facts (php `^8.4.1` from composer.json:12; `app/Services/ScenarioCaps.php` exists; first line `<?php`) in <80 words.
- Subagent roster available: Explore, Plan, general-purpose, code-simplifier, context7:docs-researcher,
  feature-dev:{code-architect,code-explorer,code-reviewer}.
- **Defect (measured):** `.tooling/logs/delegation.jsonl` (79 rows, latest today) shows the `delegation-log.mjs`
  hook fires on every SubagentStart, but 73/79 rows carry degenerate payloads (`parent_id:"s"`,
  `child_id:"unknown"`, `task:"x"`); only 3 rows ever had real IDs. AGENTS.md §6 expects the ledger to record
  "one line per SubagentStart" — it does, but the identity fields it logs do not survive Qoder's Agent-tool
  payload shape. Impact is audit-trail quality only; delegation itself is unaffected.
  **CORRECTION (2026-12-09, Docs): the attribution in the paragraph above is wrong and is retained only as
  provenance. The degenerate rows are test-suite pollution, not a Qoder Agent-tool payload-shape defect.**
  `hooks.test.mjs` appended its `s`/`unknown`/`x` fixture to the *production* ledger on every run until the
  isolation fix, so the fixture values — not any live dispatch, and not the payload shape — produced those
  rows. The row count and the degeneracy are not disputed; only their cause is corrected. The audit's own
  `DELEGATION-LEDGER-BOOTSTRAP.md` §"Historical records (pre-schema rows)" records the finding: rows 1–79 are
  fixture contamination, no live dispatch produced them, and no SubagentStart hook existed in any Qoder-read
  config before 2026-12-09. Ledger state re-measured for this correction (2026-12-09): **84 rows — 80 v1-shaped,
  4 schema-2**; rows 1–79 are fixture output, **row 80 is the first verified live event** (v1 shape), and rows
  81–84 are schema 2. Of the v1 block, 28 rows carry `task:"x"` and 25 carry all three fixture markers at once.
  Two further checks make the cause attribution safe: `.claude/hooks/delegation-log.mjs` writes no fixture
  literal into `parent_id`/`child_id` (its only `'unknown'` is the unrelated `source` fallback), and the suite
  now redirects through `DELEGATION_LOG_FILE` (`hooks.test.mjs:100`), so it no longer reaches production data.
  What survives from the original finding is narrower than a contract break: the pre-schema rows are unusable
  as evidence, and every consumer must treat any row without `"schema":2` as untrusted fixture output.
- Worktree isolation for dispatched gates (§9): available, not exercised (no gate run).

### 1.8 Hooks and automation — 32/34 checks passed

`node .tooling/hooks-preflight.mjs`: **32/34**; `node .tooling/hooks.test.mjs`: **all assertions passed.**

Two failures:

1. **Hook latency 1975 ms vs 500 ms ceiling.** One-shot measurement inside preflight; per-call cost of the
   guard on this session's traffic was not separately measured. Finding stands as reported by the gate.
2. **`hermes CLI available` — no answer in 15 s**, so 11 Hermes/Trai erdesk live checks were skipped and
   operational readiness printed **BLOCKED**. The gate's own wording is careful: "live checks unverified,
   not absent". Hermes is a *different agent runtime* configured in `.tooling/host-targets.json`; its absence
   from this Qoder session's PATH does not degrade Qoder's own capabilities, but the repo's cross-runtime
   claims (AGENTS.md §8 "Hermes toolset narrowing") are **unverified by any live gate today**.

Denial log (enforcement evidence): 9 denials today across `claude`, `hermes`, `run_in_terminal`, `qoder`
runtimes; rules `file-read`, `destructive-git-push-force`, `destructive-rm`. Hooks demonstrably work.

SessionStart hook (`headroom-session.mjs`): fired pre-session (context pre-populated this conversation).

## 2. Distinct-state summary (the audit's core question)

| Capability | Declared | Installed | Enabled | Reachable | Authorized | Verified |
|---|---|---|---|---|---|---|
| Edit/Read/Grep tools | yes | yes | yes | yes | yes | **yes** |
| Bash + guard hook | yes | yes | yes | yes | yes | **yes** (denial log + live block) |
| PHPStan/Pint/typecheck gates | yes | yes | yes | yes | yes | not run this session |
| Laravel Boost MCP | yes (§10a) | yes (composer dev dep) | no | **artisan-reachable only** | n/a (host config edit = owner call) | **no** |
| context7 | yes | yes | yes | yes | yes | **yes** |
| Playwright CLI + repo harness | yes | yes (1.63.0) | yes | yes | yes (for §9 gates) | version-verified only |
| Playwright MCP | yes (MCP_SETUP) | unpinned-resolve risk if added | no | no | n/a | no |
| Node REPL (in-app browser) | yes | yes | yes | yes | yes | **yes** (2+2 probe) |
| browser-use skill | yes | yes | yes | yes | yes | no (known Inertia hang; Playwright preferred) |
| trainerdesk-chat MCP | yes (§10b) | yes (pinned install) | **no Qoder connector** | no | yes when available | no in this session |
| qoder-settings catalog | yes | yes | yes | yes | read-only use authorized | **yes** (5 tools listed) |
| Skill install (market) | yes | — | — | — | install needs user confirmation | not exercised |
| Agent delegation | yes | yes | yes | yes | yes | **yes** (live probe, 3/3 correct) |
| Delegation ledger fidelity | yes (§6) | yes | yes | — | — | **degraded** (payload mismatch) |
| Hook health | yes | yes | yes | — | — | **32/34** (latency + hermes CLI) |
| Hermes runtime | yes (§8 narrowing) | unknown | unknown | **unverified** | — | no (15 s timeout) |

## 3. Changes implemented

None. This audit is read-only: no settings, hooks, config, or dependency changes. The only writes are this
audit directory and the INDEX.md registration row.

## 4. Verification outcomes

- Hook suites run and quoted above; both commands exited with quoted results (one FAIL class each).
- MCP connectivity per capability from `mcp_list` (authoritative for this session).
- Delegation proven by a real dispatch with correct answers, not by tool listing.
- Playwright/Boost reachability proven by version/artisan output, not by docs.
- Not verified (stated plainly): PHPStan/Pint/typecheck/full-suite gates (no code changed); browser suite
  (no UI change); Hermes live behavior; skills-lock exact delta; qoder-settings field values (catalog
  discovery only, per the skill's boundary rules).

## 5. Recommendations requiring owner approval (lettered menu)

All are additions; none is authorized yet. Per the audit premise (smallest effective configuration first),
recommended order: **A, then B; C–E optional; F is a defect fix with no tooling cost.**

- **A. Connect Laravel Boost to Qoder Desktop** — add `laravel-boost` to `~/.qoder/settings.json`
  `mcpServers` with the Windows spawn rules from MCP_SETUP.md (`cmd.exe /c` wrapper, absolute PHP path,
  generous timeout). Smallest change that closes the §10a gap for every Qoder session. Requires owner edit
  of a host-global file (classifier will gate it).
- **B. Connect trainerdesk-chat to Qoder Desktop** — same file, pinned `server.py` + `AGENT_CHAT_DB`
  per MCP_SETUP.md §"Agent Chat MCP". Without it, §10b's mandatory inbox checks are structurally impossible
  in Qoder sessions (today's fallback: owner-mediated). Verify with the §"Cross-client verification procedure"
  probe after restart.
- **C. Playwright MCP — recommend NOT adding.** The repo harness already covers acceptance; MCP adds a second
  browser path with an unverified pin and a documented browser-use hang hazard. Redundant.
- **D. filesystem/git/sequentialthinking/memory MCP — recommend NOT adding.** Native Read/Glob/Grep and Bash
  cover them; MCP_SETUP.md's own history shows the git server's write tools as residual risk.
- **E. tavily/firecrawl — only when a research slice needs them.** Both need API keys in host config (secret
  surface); defer until a task requires external research.
- **F. Fix the delegation ledger payload contract** (no new tooling): update `.claude/hooks/delegation-log.mjs`
  to tolerate Qoder's Agent-tool payload shape so `parent_id`/`child_id`/`task` are real values instead of
  `s`/`unknown`/`x`. Two-instrument verification: dispatch one subagent after the fix, then read the new
  ledger row.
- **G. skills-lock reconciliation** — rerun the skills installer or regenerate the lock so the 19/35 drift
  warning clears; cheap, prevents the warning from masking a real future regression.

## 6. For a proposed tool (premise demo): Laravel Boost, as things stand today

Demonstrated with current permissions, no install step needed (already a dev dependency):

1. *Installation* — already present: `laravel/boost ^2.10` at composer.json:23; `php artisan list` shows
   `boost:mcp` (verified, exit 0).
2. *Reachability* — the MCP server it would expose is **not** reachable from this session (`mcp_list` → 0);
   the gap is host config, not installation.
3. *Successful invocation* — the artisan layer is proven; the MCP layer is not (that is exactly step A's ask).
4. *Workflow value* — §10a names it the preferred instrument for routes/config/schema facts; today every
   Boost-guided check degrades to `php artisan` + docs lookups, which worked this audit but is the documented
   second choice.

No persistent services, recurring jobs, or paid operations were used or are proposed (A and B are local
stdio servers; both free).
