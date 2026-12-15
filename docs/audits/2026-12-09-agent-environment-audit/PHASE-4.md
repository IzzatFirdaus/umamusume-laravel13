# Phase 4 — Recovery, controlled remediation, final verification

- **Date:** 2026-12-09 (closes the 2026-12-09-agent-environment-audit arc)
- **Companions:** [AUDIT.md](AUDIT.md), [PHASE-2.md](PHASE-2.md), [PHASE-3.md](PHASE-3.md), [P0-EVIDENCE.md](P0-EVIDENCE.md), [DELEGATION-LEDGER-BOOTSTRAP.md](DELEGATION-LEDGER-BOOTSTRAP.md), prepared diffs ([P0-PLAYWRIGHT-DIFF](P0-PLAYWRIGHT-DIFF.md), [P1-BOOST-DIFF](P1-BOOST-DIFF.md), [P4-SKILL-DISPOSITION](P4-SKILL-DISPOSITION.md))
- **Owner decisions this phase:** restore-all-49 approved (question-tool); P1 diffs A+B+C approved (playwright disable, trainerdesk fix, Boost diff A); D (stdio timeout bump) not selected. Mid-phase, the owner re-prioritized to the application runtime regression (header errors), which is diagnosed and resolved in §0 below.

verified-against: working tree 2026-12-09 ~18:15 +0800, HEAD `80222342` (unchanged; all changes remain uncommitted).

## 0. Application runtime regression — RESOLVED (owner's mid-phase priority)

**Symptom:** `php artisan serve` on 127.0.0.1:8000 returned errors on `/`, `/legacy`, `/skills`, `/database`, `/training-runs`; `headers already sent (output started at vendor/symfony/http-foundation/Response.php:393)` with a secondary failure at `Response.php:328`.

**1. Original exception (log evidence, `storage/logs/laravel.log`):** the 78 MB log's failure window (2026-12-09 09:52:57–09:53:36Z = 17:52:57–17:53:36 +0800; the owner-cited 17:52:49 is the same burst) contains **29 ERROR entries** in three repeating pairs:

- `production.ERROR: No application encryption key has been specified. MissingAppKeyException at Illuminate\Encryption\EncryptionServiceProvider.php:83` (the **original** exception, twice per request), then
- `Uncaught ErrorException: Cannot modify header information - headers already sent by (output started at Response.php:393) in Response.php:328` (the **secondary** failure — the exception handler rendered the error page after Symfony had already started sending headers).

Root cause chain: **`.env` was absent** (the root wipe deleted it; untracked, so not restorable by `git restore`) → every request threw `MissingAppKeyException` → the handler's error-page output collided with the already-started response headers → the reported header error. The header error was never the disease.

**2. Restoration completeness:** all 49 tracked root paths restored and byte-verified against HEAD (13-file sample hash-checked: artisan, composer.json, composer.lock, package.json, package-lock.json, phpunit.xml, phpstan.neon, pint.json, .gitignore, .env.example, .mcp.json, AGENTS.md, .editorconfig). `artisan --version` → Laravel 13.44.1. The untracked `.env` was missing (confirmed by `ls`, not by reading it).

**3. Versions vs composer.lock:** `laravel/framework` lock `v13.44.1` = installed `v13.44.1`; `symfony/http-foundation` lock `v8.1.12` = installed `v8.1.12`; `symfony/console` lock `v8.1.11`. **No vendor drift** — issues #62290/#59291 applicability check is moot against these exact versions (both are framework-header-handling threads for *other* version pairs; the failure signature here matches the classic "exception rendered after output started" path driven by a bootstrap exception, not a framework defect).

**4. Middleware/terminable/provider/handler inspection:** no repository middleware or provider writes output before the response (nothing had changed; the same code served 200s before the wipe). The only variable was configuration.

**5/6. Reproduction and isolation:** with the server (PID 24540) still running the broken state, restoring `.env` and issuing a single request flipped the result — no restart needed (`php artisan serve` workers re-bootstrap config per request).

**Fix applied (smallest, evidence-backed, no vendor patch, no key regeneration):** reconstructed the untracked `.env` from the **authorized local source** `.worktrees/backend/.env` — the peer worktrees carry byte-identical copies of the main tree's env template (`APP_KEY` fingerprint `base64:B1ulz…` identical in both worktrees; main-tree sessions were encrypted with this key) — with exactly four main-tree overrides per AGENTS.md §10: `APP_URL=http://127.0.0.1:8000`, `DB_DATABASE=database/database.sqlite`, `SESSION_DRIVER=database`, `CACHE_STORE=database`. `.env` shape verified (88 lines, keys-only inventory; APP_KEY fingerprint unchanged; no secret printed).

**Verification:**

- Single-request reproduction: `GET /` → **200** (was: error burst in log).
- Smoke tests on all five affected routes: `/` → 200, `/legacy` → 200, `/skills` → 200, `/database` → 200, `/training-runs` → 200.
- Log check after the fix: **zero** new `MissingAppKeyException` / header errors after 09:53:36Z; the only later ERRORs are the three `boost namespace` console errors from this audit's own artisan probes at 09:56–09:57Z (pre-`dump-autoload`, unrelated to HTTP, since resolved — see §2.3).
- `migrate:status`: 89 rows, 0 pending/anomalous.
- Focused gates on the peer-modified test files: `AgentSessionIsolationTest` 16 passed (81 assertions), `IsolatedDatabasePolicyTest` 10 passed (38 assertions).
- `composer validate`: valid (4 pre-existing constraint-style warnings, unchanged from HEAD).

## 1. P0 — repository recovery (executed under owner approval)

- **Writes-suspension coordination:** posted to the shared mailbox pre-restore (message 1349, public, idempotency `p4-writes-suspension-20261209-a`); all-clear posted after (message 1350). No peer dispute received; the mailbox carried **no claim of the deletions** (checked ids 1331–1348).
- **Evidence preserved, sanitized:** [P0-EVIDENCE.md](P0-EVIDENCE.md) — HEAD identity, index mtime, full 49-path deletion inventory, status census, recovery sources, the `.gitignore`-stub anomaly, and **no actor attribution** (the only commits today are the shared `Hermes Agent` identity every session uses; the new preservation checkpoints `65d48703`/`6d01def0` at 14:43–14:50 prove a peer was checkpointing *around* the wipe window, which is evidence of activity, not of authorship — recorded as such).
- **Peer-claim check:** no active task claims the deletions (mailbox scan, sitrep scan, preservation-commit review).
- **Restoration:** owner picked "Restore all 49" from the lettered menu; executed as `git ls-files --deleted -z | xargs -0 git restore --` (targeted, no reset --hard, no clean, no blanket restore). Result: 0 deleted; 32-path dirty census (was 378 pre-restore, 377 in phase 3 — the drop is `.gitignore` rules returning).
- **Untracked configuration recovered separately:** the reconstructed `.env` (§0); the two `docs/` duplicates of restored tracked files (byte-identical, hash-verified `0cb900…`/`e47940…`) **left in place** for the owner to fold or remove.
- **Post-restore verification vs HEAD:** byte-hashes match on the sampled set; `migrate:status` clean; focused tests green (§0).

## 2. P1 — controlled MCP remediation (owner-approved subset A+B+C applied)

**2.1 Playwright disable (A) — applied and verified.** `~/.qoder/settings.json` merged with timestamped backup (`settings.json.bak-20261209-p4-phase4`): one key, `"disabled": true`. Verified through Qoder's catalog: the entry now reports `enabled: false, status: cold, revision: 2` (was `enabled: true, status: failed, revision: 1`). Playwright CLI 1.63.0 and the repo harness untouched. **Note:** the separately-installed marketplace plugin `plugin:playwright:playwright` remains `enabled, failed/connectivity` — not covered by the owner's approval; flagged as a remaining action.

**2.2 TrainerDesk Chat (B) — applied via Qoder's own management surface.** `manage_app_mcp update` on the project-root entry replaced the literal `${TRAINERDESK_CHAT_*}` placeholders with the pinned absolute paths (`python.exe -I -B -X utf8 …server.py chat`, `AGENT_CHAT_DB=…messages.sqlite3`). The update wrote to the **tracked `.mcp.json`** (3-line diff, reviewed; no secrets — paths only) and returned `saved: true, sessionApplied: false` — the current session keeps the old copy until restart; the *next* session resolves `AGENT_CHAT_DB` to the shared mailbox. Neither mailbox database touched (no reset/merge); the stray default-path DB from Phase 2 remains on disk, noted for the owner.

**2.3 Boost repair (C) — applied and verified through Qoder's tool discovery.** User-scope entry updated (`revision` 1→2): absolute PHP (`…\PHP\current\php.exe`), absolute artisan, `timeout: 60000`, `includeTools` of 8 tools **without `record-rule`** (no duplication — updated in place). Direct spawn of the new command line initially failed `There are no commands defined in the "boost" namespace` — root-caused to **stale optimized autoload maps** (the composer.json/vendor pairing had drifted; a plain `composer dump-autoload` regenerated 9488 classes and fixed it; no dependency upgrade). After that, `manage_app_mcp retry` → **`status: ready`**, and `list_tools` through Qoder's own layer returned **exactly 8 tools: application-info, browser-logs, database-connections, database-schema, get-absolute-url, last-error, read-log-entries, search-docs — `record-rule` confirmed excluded by actual discovery**, matching the Hermes trainerdesk allowlist. In-session MCP *calls* (`mcp_list` for boost) still return 0 — this session's instance predates the update (`sessionApplied: false`); the call-level proof lands in the next session's start.

**2.4 Startup contention (measured, D not applied).** Sequential handshakes: 6.3–9.5 s each. Concurrent: 11.4–15.4 s per server (1.2–1.6× degradation) — **contention exists but is secondary**; the in-session failures trace to cold `npx` first-spawn (50–140 s) against the 30 s budget. The owner did not select the timeout bump (D), so filesystem/git/tavily/gitkraken remain `failed/connectivity` in-session while passing standalone. Recorded as a remaining owner action.

## 3. P2 — Hermes and governance

- **120 s Hermes startup diagnostic default implemented** in `.tooling/hooks-preflight.mjs` (env-overridable, separate from tool-call/hook timeouts). `hooks.test.mjs` → all pass; preflight with the new default → **22/22 config-health, 10/12 operational**; the 2 FAILs are the stale consents (below).
- **500 ms hook latency ceiling retained** (preflight still enforces; this run's sample: 112 ms).
- **Stale hook consents presented for manual owner review** (not auto-approved, not bypassed): `hermes hooks doctor` (76.8 s) reports both pre_tool_call controls allowlisted and executing clean, but "script modified since approval" — documented remedy is the interactive `hermes hooks revoke` + re-approve. This is the **single remaining BLOCKED reason** in operational readiness.
- **Delegation schema v2 verified again by real dispatch:** ledger row 82 = `{"schema":2,"session_id":"24e8d451-…","child_id":"ac51e2c59210f7879","agent_type":"Explore","task":"","source":"qoder-subagentstart"}`. Bootstrap reproducibility documented (DELEGATION-LEDGER-BOOTSTRAP.md); fixture isolation re-proven (production ledger untouched by the suite run).
- **No billable live-agent Hermes invocation** was performed (none required this phase; remains gated).

## 4. P3 — skills reconciliation (plan only, as ordered)

[P4-SKILL-DISPOSITION.md](P4-SKILL-DISPOSITION.md) stands unexecuted: no restore, no re-pin, no lockfile change, no bulk adoption. The 33 unlocked skills were **not** adopted. Exact lockfile changes remain pending the owner's per-group ruling (the plan's A/X menu) and per-skill source verification — each restore/re-pin step will show its upstream commit + hash before touching the lock.

## 5. P4 — final acceptance evidence

| Gate / check | Result | Instrument |
|---|---|---|
| Restoration byte-verify (13-file sample) | identical to HEAD | `git rev-parse HEAD:<p>` vs `git hash-object <p>` |
| `artisan --version` | Laravel 13.44.1 | artisan |
| HTTP smoke × 5 affected routes | all 200 | curl (status only) |
| Post-fix log scan | 0 new MissingAppKey/header errors | log tail read |
| `migrate:status` | 0 pending | artisan |
| `composer validate` | valid (4 pre-existing warnings) | composer |
| `AgentSessionIsolationTest` | 16 passed / 81 assertions | pest |
| `IsolatedDatabasePolicyTest` | 10 passed / 38 assertions | pest |
| `hooks.test.mjs` | all assertions | node |
| Preflight (120 s default) | 22/22 config; 10/12 ops (2 stale consents) | hooks-preflight |
| Boost tool discovery (Qoder layer) | 8 tools, record-rule excluded, status ready | manage_app_mcp |
| Playwright disable honored | enabled:false / cold / revision 2 | manage_app_mcp |
| Delegation real dispatch | schema-2 row 82, true IDs | ledger |
| Mailbox coordination | suspension 1349, all-clear 1350, no wipe claim found | shared mailbox |
| Full Pest suite | **not run** — §9 Level-3 checkpoint; tree carries 17 modified paths of peer work; owner call whether to checkpoint-and-run or wait for peers | — |
| `npm run typecheck` / build | **not run** — no TS/Vue/Blade file touched by this slice | — |
| Pint / PHPStan | **not run** — no PHP application code touched (hook JS + docs + config only); hooks covered by their own test suite | — |
| Hermes stale consents | **FAIL by design** — owner action required | preflight + doctor |
| In-session Boost MCP call | **pending restart** (`sessionApplied:false`) | mcp_list |
| Live Hermes bidirectional message | **not authorized** (billable) | — |

## 6. Final readiness verdict: **READY for the repository and the verified integrations; BLOCKED overall on exactly one owner action**

- **Application:** serving valid HTTP on all five previously failing routes; original exception (`MissingAppKeyException`) eliminated; versions match the lock; no vendor patches; no key regeneration; DB untouched.
- **Integrations verified through Qoder's own layer:** Boost connector ready with 8 tools and `record-rule` excluded; Playwright 0.0.38 connector disabled while CLI + harness stand; trainerdesk connector config corrected for the next session (protocol + shared-mailbox round-trips already proven at the stdio layer).
- **Governance:** delegation accounting live (schema v2, real dispatches, isolated fixtures, reproducible bootstrap); preflight green except the two stale consents.
- **BLOCKED (single reason):** Hermes hook consent staleness — the interactive `hermes hooks revoke` + re-approve is the owner's, and readiness is not declared past it, per the preflight's own rule that mandatory live checks may not be counted while consent is stale.

### Remaining owner actions (finite list)

1. **Hermes consents:** run `hermes hooks revoke` + re-approve interactively (readiness unblocks the moment preflight's two consent checks pass).
2. **`.env` reconstruction ratification:** the file was rebuilt from `.worktrees/backend/.env` + 4 documented overrides; confirm or replace (no key regeneration was performed; fingerprint preserved).
3. **Fold or delete** the two `docs/` duplicates (`DOCUMENTATION-INVENTORY-2026-09-30.md`, `trainee-classification.csv`) — now redundant with the restored tracked originals.
4. **Marketplace playwright plugin** (`plugin:playwright:playwright`): same `disabled: true` treatment if desired (outside the approved diff).
5. **stdio timeout bump (option D)** for filesystem/git/tavily/gitkraken if in-session connectivity is wanted (contention data in §2.4).
6. **trainerdesk + Boost in-session verification** happens automatically at the next session start (configs are saved; `sessionApplied:false`), or restart Qoder now to pull them forward.
7. **Skills-lock ruling** per P4-SKILL-DISPOSITION.md (per-group A/X + the two investigate cases).
8. **Optional:** full-suite Level-3 checkpoint once peer work settles; optional live Hermes bidirectional test under separate authorization.
9. **Commit decision** for this slice's files (list in §7) — nothing committed without authorization.

## 7. Exact changes this phase (all uncommitted)

| Path | Change |
|---|---|
| 49 tracked root paths | restored from HEAD (byte-verified) |
| `.env` | reconstructed (untracked; worktree source + 4 overrides) |
| `.mcp.json` | trainerdesk-chat placeholders → absolute paths; laravel-boost → absolute paths + includeTools (3+ hunk diff vs HEAD, reviewed) |
| `~/.qoder/settings.json` | `mcpServers.playwright.disabled=true`; `mcpServers.laravel-boost` hardened (revision 2); backup at `settings.json.bak-20261209-p4-phase4` |
| `.tooling/hooks-preflight.mjs` | Hermes probe default 15000 → 120000 ms |
| `vendor/composer/autoload*` | regenerated by `composer dump-autoload` (build artifact, no content edits) |
| `.tooling/logs/delegation.jsonl` | +2 verified live rows (81, 82) |
| `docs/audits/2026-12-09-agent-environment-audit/` | PHASE-4.md, P0-EVIDENCE.md |
| `docs/audits/INDEX.md` | registration updated |
| shared mailbox | +3 coordination messages (1349, 1350 + probe 1348 pre-existing) |

## 8. Rollback

- Restoration: no action (deletions were the damage; restoring is the repair).
- `.env`: delete the file (returns to the post-wipe state; breaks HTTP again — not recommended) or re-edit the 4 override lines.
- `.mcp.json`: `git checkout -- .mcp.json`.
- Host settings: restore `~/.qoder/settings.json.bak-20261209-p4-phase4` (reverts both A and C host-side changes).
- Preflight default: revert the one-line constant to 15000.
- Vendor autoload: `composer dump-autoload` again after any dependency change (idempotent).
- Ledger: rows 81/82 are additive history; no rollback needed.

## 9. Closure addendum — final handback (fresh-session verification, 2026-12-09 evening)

Assignment closed as the temporary independent recovery/environment-remediation agent. Full reconciliation record in [P0-EVIDENCE.md §Closure addendum](P0-EVIDENCE.md). Headline outcomes:

- **Recovery completeness proven against both references:** all 49 restored paths byte-identical to HEAD `80222342`; every specialist contribution in `backup/master-20261209` (`6d01def0`) byte-identical on disk; `KNOWN-ISSUES.md`/`SCREEN_SPEC.md` pre-incident amendments intact (disk == backup blob). **Zero displaced specialist contributions** — nothing to route to Main. The 49-vs-48 inventory delta is the `.gitignore` M-vs-D classification ambiguity; the three `project-status*.md` owner scratch notes remain recoverable from the backup branch on request.
- **TrainerDesk MCP verified in a fresh authorised session:** `trainerdesk-chat` connected with its 4 tools and resolved the shared mailbox (reads 1349–1350; handback posted as message 1351). **Laravel Boost live in-session:** `application-info` succeeded through the session MCP layer; 8-tool discovery with `record-rule` excluded stands. Playwright 0.0.38 disposition stands.
- **Preflight outcomes recorded as-run:** 21/22 config-health (latency 3417 ms load-tail FAIL this run; 500 ms ceiling retained) + 10/12 operational; **TOTAL 31/34; readiness BLOCKED solely on the Hermes stale hook consents**. `hooks doctor` re-run confirms both controls allowlisted and executing clean; the owner's interactive `hermes hooks revoke` + re-approve remains the unblocking action (guide recorded; no bypass implemented).
- **Reconstructed `.env` documented as a verified operational replacement** (not byte-identical recovery); provenance, DB target, URL, session/cache config and provider policies recorded without exposing values; **4 overrides presented for owner ratification**; no key regeneration, no provider activation.
- **Scoped change inventory (distinct classes):** incident recovery = 49 restored tracked paths + reconstructed `.env`; environment remediation = `.mcp.json` connector entries, host `~/.qoder/settings.json` (backup kept), preflight 120 s default, vendor autoload regeneration (build artifact); specialist contributions = **zero touched** (all byte-identical, left uncommitted exactly as peers left them); generated artifacts = audit docs, probe scripts under `.scratch-uma/agent-env-audit-2/`, ledger rows 81–82, mailbox messages 1349–1351. No blanket staging, no commits, no pushes.
- **Remaining owner decisions (unchanged register, PHASE-4 §6):** Hermes consent re-approval (the single readiness blocker); `.env` ratification; docs/ duplicates fold-or-remove; marketplace playwright plugin disposition; stdio timeout option D; skills-lock plan; optional full-suite checkpoint; commit authorization.
- **Attribution: UNKNOWN** (no direct evidence emerged). **Maintained:** P0, S1, Hold #234, gate #294. **Not claimed:** B1 containment, D2 qualification, v3.0.0 release acceptance.
- **Environment handed back to Main** (mailbox message 1351); this temporary assignment terminates.
