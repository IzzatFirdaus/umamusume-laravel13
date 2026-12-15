# Phase 3 — Integration remediation and operational readiness

- **Date:** 2026-12-09 (same session; phases 1–3)
- **Companions:** [AUDIT.md](AUDIT.md) (Phase 1), [PHASE-2.md](PHASE-2.md), [P0-PLAYWRIGHT-DIFF.md](P0-PLAYWRIGHT-DIFF.md), [P1-BOOST-DIFF.md](P1-BOOST-DIFF.md), [P4-SKILL-DISPOSITION.md](P4-SKILL-DISPOSITION.md), [DELEGATION-LEDGER-BOOTSTRAP.md](DELEGATION-LEDGER-BOOTSTRAP.md)
- **Status:** remediation *prepared and partially applied within authorization*; **operational readiness NOT declared** — the matrix in §8 shows which gates remain open and who owns them.

verified-against: working tree 2026-12-09 ~16:30 +0800 (HEAD `80222342`; tree carries a peer-caused 49-file root deletion — see §1 — plus this audit's own changes listed in §7).

## 1. Priority 0 — repository integrity and security

### 1.1 The missing-files investigation (complete; nothing restored)

**Established facts (instruments named):**

- **Deletion scope:** 49 tracked files deleted from the working tree, none staged (`git diff --cached --diff-filter=D` → 0), none committed (HEAD `80222342` still holds all of them; `git cat-file -e HEAD:<path>` passes). 47 are exactly the depth-1 non-directory entries of HEAD's root (69 root entries at HEAD; all 22 surviving root entries are directories), plus 2 files in `docs/research-scratch/`. HEAD tree count 2804 (`git ls-tree -r HEAD --name-only`).
- **The 49 files include:** every root governance doc (AGENTS.md, CLAUDE.md, PRD.md, SCREEN_SPEC.md, DESIGN.md, ARCHITECTURE*.md, MCP_SETUP.md, KNOWN-ISSUES.md, …), the full build/tooling contract (artisan, composer.json+lock, package.json+lock, phpunit.xml, phpstan.neon, pint.json, tsconfig*.json, vite.config.js, playwright.config.ts, Makefile, .editorconfig, .gitignore, .gitattributes), `.env.example`, `.mcp.json`, `.mcp.example.json`, `.agents.example.json`, `.agentrules`, and 2 docs/research-scratch files. **`composer.json` was missing too** — Phase 3's task list named it correctly.
- **Earlier-cited untracked scratch files** (`d3-rows.json`, `node.cmd`, `listfiles.txt`, `project-status*.md`) are **also gone** — they were never tracked (`git cat-file -e HEAD:<path>` fails for each), so the wipe swept untracked root files as well. The 314 remaining `??` paths are almost all dot-config dirs that HEAD's (now deleted) `.gitignore` used to hide — with `.gitignore` deleted, `git status` lost its ignore rules (`git status --ignored=matching` now lists 1175 ignored-scope paths as visible/untracked-or-ignored).
- **Not a git operation:** no merge/cherry-pick/revert/rebase state files exist in `.git/`; reflog shows only normal commits through 12:52:45 +0800 (matching `.git/index` mtime, i.e. the last commit instant); `git fsck` shows a handful of dangling blobs/commits consistent with ordinary worktree churn, nothing tree-wide. Stash list unchanged from before the wipe window.
- **Recoverability:** complete. Everything deleted is recoverable from HEAD (`git checkout -- <path>` / `git restore`); additionally a full HEAD-tree extraction already exists at `.scratch-uma/agent-env-audit-2/boost-wt/` (made in Phase 2 for the Boost probe) with `artisan` and `composer.json` present.
- **Peer-task attribution (best evidence, no confession):** the newest sitreps (SITREP-UX-RESUME, SITREP-BACKEND-RECONCILIATION, SITREP-MAVIS-AUDIT, all 2026-12-09) describe read-only work and mention `.env` as existing during their sessions (MAVIS cites `.env` LANGFUSE keys; the Backend sitrep re-verified test files "clean in the working tree"). The MAVIS sitrep records a *37-path* dirty tree; the current tree has 378 dirty paths — so the wipe happened **after** the MAVIS audit snapshot (post ~2026-12-09 morning) and after the last commit (12:52 +0800). The QwenWork remediation mission file (`.qoder-input-files/d419…txt`, R1–R11) authorizes *dependency and hook* remediation but no root-file cleanup, and the referenced audit dir `docs/audits/2026-12-07-environment-capability-audit/` **does not exist in the tree** — the mission's premise is already stale, and no sitrep claims the root wipe. Attribution therefore: **unknown actor, window = after 12:52 +0800 today, after the MAVIS snapshot; not claimed by any handoff.** (Deliberate mass deletion of every root config file while preserving all directories is a pattern consistent with an over-broad `clean`/glob delete run with the gitignore deleted first or a cleanup script run from a bad root — but that is inference, labeled as such.)
- **Deliberately not done:** `git checkout -- .` / any restore. With 49 staged-nothing deletions and 314 untracked paths, a tree-wide restore would also clobber peer WIP (15 modified files include peer edits) and reset untracked state. The restoration is one `git restore <49 paths>` away once the owner rules.

**Rollback (for the owner's approval):** `git restore -- <the 49 paths>` (list at `git ls-files --deleted`); verify with `git ls-files --deleted | wc -l` → 0. This touches no peer-modified file (the 49 are currently unmodified-elsewhere; `git status` for each is pure ` D`). Alternative: restore only the five named in the task (artisan, composer.json, .env.example, .mcp.json — `.env` is untracked and unrecoverable from git; peer worktrees `.worktrees/backend/.env` and `.worktrees/frontend/.env` exist as reference copies for the owner to diff).

### 1.2 Prepared diff: disable the @playwright/mcp@0.0.38 connector

Delivered as [P0-PLAYWRIGHT-DIFF.md](P0-PLAYWRIGHT-DIFF.md): one-key `disabled: true` merge on the user-scope entry (host-global file — **not applied**; requires the owner's confirmation of that exact diff). Playwright CLI 1.63.0 and the repo browser harness are untouched by the diff. Marketplace plugin `plugin:playwright:playwright` flagged for the same treatment (version unverifiable without another authorized catalog read).

## 2. Priority 1 — MCP integration

### 2.1 Common cause of the six unavailable stdio servers (diagnosed per stage)

Per-server stage probes (exact configured argv; `.scratch-uma/agent-env-audit-2/stdio-diagnose.mjs`):

| Server | executable resolution | spawn | handshake | tools/list | verdict |
|---|---|---|---|---|---|
| laravel-boost | php FOUND on PATH | exit 1 at 178 ms: `Could not open input file: artisan` | — | — | **tree-state blocker** (P0), not an MCP-layer fault |
| playwright | cmd.exe FOUND | spawned (npx cold start) | no initialize response in 25 s | — | **npx cold-start exceeds Qoder's 30 s budget** (npx cache holds 0.0.38; fresh resolves cost 50–140 s per MCP_SETUP) + vulnerable pin |
| filesystem | cmd.exe FOUND | spawned | **ok, 13.3 s** | **ok, 16 tools** | tool works — Qoder's 30 s budget is simply too tight on this host |
| git | cmd.exe FOUND | spawned | **ok, 8.5 s** | **ok, 30 tools** | same |
| tavily | cmd.exe FOUND | spawned | **ok, 5.6 s** | **ok, 4 tools** | same |
| gitkraken | cmd.exe FOUND | spawned | **ok, 8.6 s** | **ok, 35 tools** | same |

**The common cause, now measured rather than inferred:** four of six servers complete a full stdio handshake and tool listing in 5.6–13.3 s when spawned directly — they fail in Qoder only because the **30 s connect budget** races cold npx resolution + Node spawn overhead under a loaded machine (Qoder's own error string: "did not finish connecting within 30000ms"). laravel-boost's failure is distinct (missing `artisan`); playwright's is the npx cold path plus the 0.0.38 pin. Declaration and enablement are correct for all six (`enabled: true`, `sourcePresent: true` — App catalog `list_servers`); approval is not the gate for custom entries; lazy discovery is a Qoder-side default that never came into play because connect itself failed.

**Prepared fix (owner menu, not applied):** add `"timeout": 60000` (documented Common Optional Field) to the four viable entries, and/or switch them to the repo launcher pattern (`tools/mcp/launch-mcp.cjs` + pinned versions) that Hermes/QwenWork already use. Exact per-entry diffs can be generated on request; they follow the same merge form as the Boost diff (P1-BOOST-DIFF.md) — no secrets involved.

### 2.2 TrainerDesk Chat connectivity (verified at protocol + shared-mailbox layers)

- Corrected Phase-2 probe error: both Phase-2 mailbox probes ran **without** `AGENT_CHAT_DB`, so the pinned server fell to its documented default (`~/.local/state/agent-chat/messages.sqlite3` — found, 24 KB, containing only my probe). **The shared mailbox was never damaged**: `C:\Users\exatf\TrainerDesk-Messaging\messages.sqlite3` holds 1347 messages spanning 2026-11-26T12:41Z → 2026-12-09T02:36Z (read-only PDO peek; table census messages=1347, mcp_requests=947). Phase 2's "mailbox history missing" alert is **withdrawn**; the default-path DB remains on disk (no deletion without owner approval) and is now classified as a stray probe artifact.
- Round-trip re-verified against the **real** shared DB with `AGENT_CHAT_DB` set: post (idempotency key `audit-p3-probe-20261209-b`) → id 1348 → cross-process read-back visible (`recipient=audit`, incremental `after_id=1340` — note the server's default page limit is 25 oldest-first, so low `after_id` values hide new rows) → incremental read after 1348 empty. Two lessons recorded for any future integrator: (a) the env var must be in the *connector's* env block, not just the user environment; (b) reads must use a recent `after_id`.
- **Qoder→Hermes communication (actual, not standalone):** the shared DB carries rows authored by Hermes runtimes — `hermes` (n=21), `hermes-desktop-readonly` (n=24), `Hermes Agent` variants (n=6), `hermes-trainerdesk` (n=2) — interleaved with the other clients in the same room and id space that Qoder's probe just wrote into (1348). Hermes's trainerdesk profile config (`config get mcp_servers.trainerdesk-chat`, 28–38 s) references the same pinned `server.py` and the same `messages.sqlite3`. A **live bidirectional** exchange in-session still requires (a) the Qoder connector to connect and (b) a billable Hermes agent turn — both remain gated (see §8).

### 2.3 TrainerDesk Chat connector — prepared, not applied

Delivered as the two-option diff (script output preserved; reproduced in full inside PHASE-3 §2.3 of the audit dir): Option 1 corrects the **project-scope** entry that currently stores literal `${TRAINERDESK_CHAT_PYTHON}` (unexpanded — the disconnection cause; Qoder does not interpolate variables in project-scope connector entries) to absolute paths; Option 2 adds a user-scope entry to `~/.qoder/settings.json` (host-global; needs explicit confirmation). Do-not-duplicate rule noted: one server name per scope.

### 2.4 Laravel Boost connector — repair prepared; write-protection reviewed

- Repair blocked only by the P0 tree state (missing `artisan`). Diff A (absolute PHP + absolute artisan + 60 s timeout + `includeTools` without `record-rule`) and stricter Diff B (also excludes `database-query`) delivered in [P1-BOOST-DIFF.md](P1-BOOST-DIFF.md). No duplicate registration: the connector is updated in place (`update`, revision-preserving), never re-added.
- **database-query review (requirement met beyond the fingerprint):** vendor source read — `#[IsReadOnly]` is only a `readOnlyHint` attribute (advisory); enforcement is a lexical allowlist + engine-enforced read-only transaction (`SET TRANSACTION READ ONLY` / SQLite `PRAGMA query_only = ON`) + unconditional rollback. **Live-probed**: INSERT / UPDATE / DELETE / stacked `SELECT; DROP TABLE` / `WITH…INSERT` / `PRAGMA journal_mode=DELETE` all REFUSED on a throwaway scratch DB; SELECT read returned the seed row; independent PDO check confirmed the DB unchanged (rows=1, notes=seed). Residual risks stated: `ATTACH DATABASE` is not in the lexical write-keyword list (SQLite), and the guard is vendor code subject to change — the probe script is preserved for re-running after Boost upgrades, and Diff B exists for owners who want the tool absent entirely.

### 2.5 Blanket trust / auto-approval

Not enabled anywhere: no `trust: true`, no `alwaysAllow`, no `mcp.enableAllProjectMcpServers`, no permission-mode changes. All MCP tool calls this audit were made through session-approved surfaces or raw stdio probes.

## 3. Priority 2 — delegation governance (applied + verified)

- **Schema v2 shipped** (`.claude/hooks/delegation-log.mjs`): rows now carry `schema: 2`, `session_id` (the parent **session** — never relabelled an agent identity), `child_id`, `agent_type`, `depth`, `task` (excerpt or `""`), `source`; `parent_id` removed; **unavailable fields are explicit `null`** (never `"unknown"` defaults, never fabricated).
- **Fixtures isolated** (`.tooling/hooks.test.mjs`): all fixture writes go to `DELEGATION_LOG_FILE` scratch; new fixtures 8a (Qoder shape: session/child/type mapping + `task===''` + no `parent_id` key), 8a-ii (missing fields → explicit nulls), 8b (Claude Task shape incl. `source`). Suite green; production ledger row count unchanged across the run.
- **Historical records preserved and classified** (in DELEGATION-LEDGER-BOOTSTRAP.md §Historical records): rows 1–79 fixture-contaminated (v1 shape; 28 carry the literal `s`/`x` markers; zero were live events — no hook was registered pre-2026-12-09), row 80 the first verified live event (v1→v2 boundary), rows 81+ schema-2 live. Consumers: rows without `"schema":2` are untrusted fixture output.
- **Real dispatch re-verified** (fresh Explore probe): ledger row 81 = `{"schema":2,"session_id":"24e8d451-…","child_id":"a6160ae508df73039","agent_type":"Explore","task":"","source":"qoder-subagentstart"}`. Accurate, unfabricated.
- **Bootstrap documented** for the gitignored registration: [DELEGATION-LEDGER-BOOTSTRAP.md](DELEGATION-LEDGER-BOOTSTRAP.md) covers per-runtime registration points, the exact project-settings JSON, validation steps, the real-dispatch verification, and the v1/v2 row classification.

## 4. Priority 3 — Hermes and hook health (measured; consents still stale)

- **120 s startup probe** (env `HERMES_PROBE_TIMEOUT_MS=120000`; no file edit): `hermes --version` × 3 → **18.0 s / 10.6 s / 8.3 s** (cold→warm). The Phase-1 15 s default was below even the warm floor.
- **Percentile timings (30 samples each):** node spawn floor p10 200 / p50 275 / p90 496 ms; guard hook allow-path p10 270 / p50 374 / p90 629 / max 1334 ms; non-shell early-exit p10 141 / p50 195 / p90 375 ms. The **500 ms hook latency threshold is retained**; measured data shows the threshold sits inside this host's Node-spawn p75–p90 band, so the preflight's latency check is inherently load-sensitive — flagged for a future owner ruling, unchanged now.
- **Preflight re-run with the 120 s env override** (300 s wall): config-health **22/22 PASS** (including latency, this run 112 ms); operational-readiness **10/12** — the two FAILs are precisely the **stale Hermes hook consents** (both pre_tool_call scripts modified 2026-12-07 after their 2026-11-30 approvals). Total 32/34; readiness correctly still **BLOCKED**, now for one real reason instead of a probe-timeout artifact.
- **Skipped/failed/passed reported separately** (per requirement): 0 skipped this run (the env override let all 12 live checks execute), 2 failed (consent staleness ×2), 32 passed. Prior runs' skip set is reconciled in PHASE-2 §6.
- **`hermes hooks doctor` run report-only** (76.8 s): both controls listed, allowlisted, executed clean (observer-only guard 0.293 s; JSON-valid guard 0.144 s) — the only issue is the stale-approval warning on both, with the documented remediation `hermes hooks revoke` + interactive re-approve. **Not executed** — consent refresh is the owner's interactive action; nothing bypassed or auto-granted.
- **No billable live-agent Hermes invocation** performed; authorization required before any.

## 5. Priority 4 — skills reproducibility (plan only; lockfile untouched)

Delivered as [P4-SKILL-DISPOSITION.md](P4-SKILL-DISPOSITION.md): per-skill disposition (16 × re-pin `P`, 17 × restore `R`, 2 × investigate `I`, plus an adopt-vs-exclude ruling menu for the 33 unlocked on-disk skills), execution order, and a one-command rollback (`cp -r` backup of the gitignored dir + timestamped lockfile `.bak`). Key new fact: **all 19 "missing" skills exist in `~/.qoder/skills/`** (sample-verified), so restore is a byte-copy, not a reinstall. The lockfile was not regenerated and nothing was reinstalled, per instruction.

## 6. Changes implemented this phase (complete list)

| File | Change | Tracked? |
|---|---|---|
| `.claude/hooks/delegation-log.mjs` | schema v2 rewrite (session_id/child_id/agent_type/null-explicit/source) | M (uncommitted) |
| `.tooling/hooks.test.mjs` | fixture isolation + schema-v2 fixtures 8a/8a-ii/8b | M (uncommitted) |
| `.qoder/settings.json` | (unchanged this phase; SubagentStart registration from Phase 2 stands) | gitignored |
| `.scratch-uma/agent-env-audit-2/*` | probe scripts + scratch checkout (stdio-diagnose, mailbox-peek*/roundtrip2/debug, hermes-mailbox-read, boost-write-probe, boost-audit, trainerdesk-diff, spawn-check, validate, capture hook, boost-wt tree) | gitignored |
| `docs/audits/2026-12-09-agent-environment-audit/` | PHASE-3.md, P0-PLAYWRIGHT-DIFF.md, P1-BOOST-DIFF.md, P4-SKILL-DISPOSITION.md, DELEGATION-LEDGER-BOOTSTRAP.md | new (untracked) |
| `docs/audits/INDEX.md` | registration rows | M (uncommitted) |
| `~/.local/state/agent-chat/messages.sqlite3` | **stray Phase-2 probe artifact left in place** (1 row); owner may delete | host, outside repo |
| shared mailbox | +2 probe rows (1347 docs-authored already existed; my 1348 posted twice idempotently = 1 row) | host, outside repo |

Nothing committed; no host-global file edited; no peer file touched (the 49 deletions and 15 modifications predate/parallel this audit and were left exactly as found).

## 7. Remaining blockers (owner-gated)

1. **B1 — root-file wipe (P0):** owner ruling + `git restore` of the 49 paths (or scope-limited subset). Blocks: Boost connector connect, artisan-dependent gates, `.gitignore`-based status hygiene, full-suite verification.
2. **B2 — Playwright 0.0.38 disable diff** needs the owner's confirmation of the exact host-global diff (P0-PLAYWRIGHT-DIFF.md).
3. **B3 — TrainerDesk connector application** (project-scope correction preferred, Option 1) + restart; then the MCP_SETUP cross-client verification procedure can run in-session.
4. **B4 — Boost connector diff A/B choice** + apply after B1; then re-verify tools/list (8 tools, no record-rule) and one read-only call.
5. **B5 — Hermes stale consents:** owner runs `hermes hooks doctor`'s documented revoke+re-approve interactively. Readiness stays BLOCKED until then (preflight's own verdict).
6. **B6 — Skills-lock plan approval** (P4-SKILL-DISPOSITION.md), separate from execution.
7. **B7 — Live Hermes agent turn** (any billable invocation) needs separate authorization.
8. **B8 — stdio connector timeout bump (30→60 s) or launcher migration** for filesystem/git/tavily/gitkraken — prepared on request; host-global.

## 8. Final readiness matrix

Readiness is **not declared**. Mandatory messaging (§10b) cannot be demonstrated until B3 + a Hermes turn (B7); delegation accounting IS demonstrated (schema v2 + real dispatch + isolated fixtures); MCP permissions are prepared but not applied (B2/B4/B8); §9 verification gates cannot run against a tree missing its build contract (B1).

| Capability | declared | installed | enabled | reachable | authorized | **verified** | Blocker |
|---|---|---|---|---|---|---|---|
| Edit/Read/Grep/Bash + guard hooks | ✅ | ✅ | ✅ | ✅ | ✅ | **✅ live** (deny-log + this session) | — |
| Delegation ledger (schema v2) | ✅ | ✅ | ✅ | ✅ | ✅ | **✅ live** (row 81, real IDs, null-explicit) | — |
| Ledger bootstrap procedure | ✅ | ✅ | — | — | ✅ (doc) | **✅** (registration + dispatch verified) | — |
| Hook regression suite | ✅ | ✅ | ✅ | ✅ | ✅ | **✅** all assertions pass | — |
| Preflight (config-health) | ✅ | ✅ | ✅ | ✅ | ✅ | **✅ 22/22** (120 s env) | — |
| Hermes live checks | ✅ | ✅ | ✅ | ✅ | ✅ | **✅ 10/12** (consents stale) | B5 |
| trainerdesk-chat (Qoder connector) | ✅ | ✅ (pinned server verified) | entry enabled | ❌ in-session | prepared, **not authorized to apply** | protocol ✅, shared-mailbox round-trip ✅ | B3 (+B7 for live cross-runtime turn) |
| trainerdesk-chat (Hermes side) | ✅ | ✅ | ✅ | ✅ (config verified) | ✅ | list-level ✅ | B7 for live turn |
| Laravel Boost (connector) | ✅ | ✅ (composer dev dep) | ✅ | ❌ (missing `artisan`) | diff prepared | MCP layer ✅ (handshake/tools/4 read-only calls, scratch) | B1 then B4 |
| database-query write protection | ✅ | ✅ | — | — | — | **✅ probed** (6 write shapes refused; scratch DB unchanged) | — |
| record-rule exclusion | ✅ (prepared) | — | — | — | **not applied** | — | B4 |
| Playwright CLI + repo harness | ✅ | ✅ 1.63.0 | ✅ | ✅ | ✅ | version-verified; suite not run (no UI change) | — |
| Playwright MCP 0.0.38 disable | ✅ (prepared) | — | enabled (vulnerable) | ❌ | **not confirmed** | — | B2 |
| filesystem/git/tavily/gitkraken (Qoder) | ✅ | ✅ | ✅ | ⚠️ handshake ok standalone, connect-timeout in-session | prepared fix, not applied | stdio ✅ (5.6–13.3 s, 16/30/4/35 tools) | B8 |
| Skills reproducibility | ✅ | ✅ (35 lock / 49 disk) | — | — | plan prepared, **not approved** | census ✅, hash drift ✅ | B6 |
| §9 verification gates (full suite etc.) | ✅ | ✅ | — | ❌ | — | **not run** — tree lacks composer.json/artisan/phpunit.xml | B1 |
| Mandatory §10b messaging in-session | ✅ | ✅ | — | ❌ | — | **not demonstrable yet** | B3, B7 |
| Operational readiness (overall) | — | — | — | — | — | **NOT DECLARED** | B1–B8 |

## 9. Verification outcomes this phase (commands → results)

- `git ls-files --deleted` → 49; `git diff --cached --diff-filter=D` → 0; `git cat-file -e HEAD:<path>` per file → all pass (recoverable); `git fsck` → dangling-only; reflog → clean commit sequence to 12:52.
- stdio diagnose → 4× handshake+tools ok (5.6–13.3 s), laravel-boost exit 1 (artisan), playwright 25 s timeout.
- `hermes-mailbox-read.mjs` → Hermes config references pinned server + shared DB (28–38 s); author census → Hermes-authored rows in shared DB.
- mailbox round-trip v2 → post 1348 (idempotent), cross-process read-back true, incremental empty.
- `boost-write-probe.mjs` → 6/6 write shapes REFUSED; independent PDO check rows=1 notes=seed.
- `node .tooling/hooks.test.mjs` → all pass; ledger row count stable during suite; real dispatch → schema-2 row 81.
- Percentile bench (30×) → floor/hook tables in §4; Hermes ×3 → 18.0/10.6/8.3 s at 120 s bound.
- `HERMES_PROBE_TIMEOUT_MS=120000 node .tooling/hooks-preflight.mjs` → 22/22 + 10/12 (2 real consent FAILs), 300 s wall.
- `hermes hooks doctor` → 2 issues, both stale-approval; both scripts execute clean.

## 10. Rollback index (this phase)

- Delegation hook: `git checkout -- .claude/hooks/delegation-log.mjs .tooling/hooks.test.mjs`; keep `.qoder/settings.json` (or drop its `SubagentStart` block to revert registration too).
- Audit docs: delete the audit dir's new files; restore INDEX.md rows.
- Host config: untouched this phase (Phase-2 capture-hook registration was already swapped to the real hook; reverting it = remove `SubagentStart` block from `.qoder/settings.json`).
- Shared mailbox: probe rows 1348 (idempotent single row) and the stray default-path DB (24 KB) — removable only on owner instruction; nothing else was written.
