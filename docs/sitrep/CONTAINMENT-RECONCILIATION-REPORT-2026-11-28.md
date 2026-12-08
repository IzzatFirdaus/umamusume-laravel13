# SITREP — Browser Runtime Containment Integration Reconciliation (2026-11-28)

**Author:** Technical Documentation Engineer (Docs)
**Role:** Docs — Technical Documentation Engineer. Docs-only scope; never modifies app code.
**Revision:** HEAD `cae5068e` (tree == `efc08ec3` tree); working tree dirty on 11 files including the six containment-path files.
**Restrictions preserved:** Containment gate #294 HELD (provisioner execution unauthorised). Hold #234 preserved. No master advancement, integration, release, application-data mutation or operational runtime changes. No remediation implemented. No subagents spawned. No provisioner executed.

---

## 1. Expert identity and authority

| Attribute | Value |
|---|---|
| Active Expert | Technical Documentation Engineer (`docs`) |
| Scope | Docs only; never modify application code |
| Working tree | `D:/Projects/umamusume-laravel13` |
| HEAD commit | `cae5068e` ("Revert ... KI-173 item 2"), tree `29b15a41` == `efc08ec3` tree |
| Working tree state | 11 modified, 24 untracked; dirty on containment-path files |
| Branch of record | `master`; `origin/master` = `fd9f3e2e`; master ahead 16 / behind 0 |
| Discrepancy resolution | Previous turn opened as Fullstack Senior Developer and closed under Docs-only authority. This report is authored and delivered under Docs-only authority. No app-code changes are made or proposed by this document. Fullstack retains `master` integration authority; Docs owns this reconciliation record. |

There is no role conflict to resolve: this session operates as Docs. Coordination with Backend, Frontend, Fullstack and Infrastructure is via the `trainerdesk` room and this document; no message expands authority.

---

## 2. Preserved restrictions (unchanged by this report)

| Restriction | Status |
|---|---|
| Containment gate #294 | HELD — browser provisioner execution unauthorised; static review only |
| Hold #234 | Preserved — shared checkout recovery pending Fullstack report |
| Provisioner execution | Unauthorised — `tools/provision-browser-eval.ps1` not executed |
| Master advancement | None — `cae5068e` not published; origin/master = `fd9f3e2e` |
| Integration / release / tag / publish | None without owner authorisation |
| Application-data mutation | None — canonical `database/database.sqlite` never opened for write by this session |
| Operational runtime changes | None — port 8000 untouched; no scheduler restart |
| Remediation implementation | None — this report identifies remediation; it does not implement it |

---

## 3. Delivery #303 baseline identity and conflicting hashes

### 3.1 What #303 reported

MCP receipt id #303 was posted to `trainerdesk` (author: `infrastructure`, recipients: Fullstack, Coordinator) covering the NativePHP two-path correction:

| File | #303-reported hash | Independent patch match |
|---|---|---|
| `tools/check-electron-env.php` | `a861fd848258b29f551b25c2bc256334fca80bd7734689c8fe005c95658e7d2a` | Matches `02-nativephp-environment.patch` exactly |
| `.github/workflows/nativephp-windows.yml` | `e99c4d84e7216e89459f061cc39af4d6da97649c7dadd42b03ee94c41ddcd3f8` | Matches `02-nativephp-environment.patch` exactly |

Seven standalone guard controls: all PASS. Child-process unset probe: PASS.

### 3.2 What HEAD contains (conflicting baseline)

`fe08ed8e` ("Infra: remove ELECTRON_RUN_AS_NODE env block from nativephp-windows build", author `Hermes Agent <hermes@local>`, 2026-11-27) is an ancestor of HEAD. Its scope was narrower than #303:

| File | HEAD hash | What fe08ed8e changed | Gap vs #303 |
|---|---|---|---|
| `tools/check-electron-env.php` | `6dd253a8...` | Not touched by fe08ed8e (older/buggy version in HEAD) | #303 full independent-patch version not in HEAD |
| `.github/workflows/nativephp-windows.yml` | `fa06c737...` | Removed job-level `ELECTRON_RUN_AS_NODE: ''` env block only (-2 lines); kept Remove-Item as no-op | #303 adds same-step `Remove-Item` + assertion + guard before `native:build` in plugin and installer steps |

### 3.3 What the working tree contains (uncommitted #303 versions)

The working tree carries the #303 versions uncommitted:

| File | Working tree hash | Matches #303? | Status |
|---|---|---|---|
| `tools/check-electron-env.php` | `a861fd84...` | Yes | Modified, uncommitted |
| `.github/workflows/nativephp-windows.yml` | `e99c4d84...` | Yes | Modified, uncommitted |
| `tools/provision-browser-eval.ps1` | `3bd60107...` | N/A (provisioner separate from #303) | Modified, uncommitted |

**Conflict summary:** #303 reported hashes `a861fd84` and `e99c4d84` as the delivered baseline. HEAD contains `6dd253a8` and `fa06c737` (the fe08ed8e minimal fix, or older). The #303 versions exist only in the uncommitted working tree. No commit on any branch advances HEAD to the #303 baseline. The authoritative #303 identity is the uncommitted working-tree state; HEAD is stale relative to #303.

### 3.4 Delivery ownership and MCP attribution

- #303 author recorded as `infrastructure`; executing expert = Infrastructure.
- MCP receipt id #303 posted to `trainerdesk` (author: infrastructure), recipients Coordinator/Fullstack.
- Caller-supplied MCP `author` labels are not authenticated identities (per MCP_SETUP.md §"Agent Chat MCP"). Git author/committer for recent commits is `Hermes Agent <hermes@local>`, a shared local default, not an authenticated operator.
- No receipt for the working-tree #303 versions exists; they are uncommitted and unattributed to a named operator.
- Incorrectly attributed receipts #310–#312 (per summary): not re-examined here; recorded as inaccessible without targeted MCP retrieval.

---

## 4. Current provisioner identity and intermediate revisions

### 4.1 Provisioner file state

`tools/provision-browser-eval.ps1`:
- Working tree SHA-256: `3bd60107d9c48ddb3d635310b840c16a76493e726e3b7838df426a5c28b271a0`
- Statically remediated version (per Infrastructure #294 static review): SHA-256 `db9989d2b0068d57d748acb8913e93b71592306ef6d2755a1504396fa865d500`
- **Mismatch:** working tree hash `3bd60107` != statically remediated `db9989d2`. The working-tree provisioner is a different revision from the one statically reviewed under #294.
- PowerShell AST parse of statically reviewed version: OK (1304 tokens). Working-tree version parse status: not re-verified (no execution, no re-parse performed under this restriction).

### 4.2 Intermediate revision AE78224F

Referenced in the summary as an intermediate revision of delivery identity. Not located in the local repository by this session (no commit, blob, or tag with that identity found in targeted checks). Recorded as inaccessible evidence; not treated as confirmed or denied.

### 4.3 Provisioner controls (static, unexecuted)

The provisioner implements (per static reading of the working-tree file):

| Control | Status |
|---|---|
| 0. Pre-flight: php on PATH, artisan present | Implemented |
| Session-private DB under `.scratch-uma/browser-eval-<guid>/` | Implemented |
| Dynamically allocated nonoperational loopback port (32000–61000, skips 8000/8001) | Implemented |
| Session-private env: DB_DATABASE, DB_URL, APP_ENV, UMA_DATABASE_ROLE=browser, UMA_EXPECTED_DATABASE | Implemented |
| Migrations + seeding against synthetic DB only | Implemented |
| Independent DB validity check (PDO open, table count > 0) | Implemented |
| Distinct-from-canonical path comparison (Resolve-Path) | Implemented |
| Trap/backstop cleanup on terminating error (stops artisan child tree, removes synthetic DB + sidecars) | Implemented |
| Dedup case-variant env vars (Windows env block case-insensitivity) | Implemented |
| HTTP-worker identity verification: PID owns listening port, role=browser, DB_DATABASE == UMA_EXPECTED_DATABASE, port match, session token match | Implemented (indirect; worker-DB env block read is a ponytail-deferred upgrade) |
| Candidate asset freshness (manifest.json newer than vite.config.js) | Implemented (fail-closed) |
| Provisioning evidence JSON (sessionId, token, port, pid, dbPath, dbRole, appUrl, healthUrl, startedAt, command) | Implemented |

**Execution:** Held. Not executed. Gate #294 blocks execution until containment passes.

---

## 5. Backend Task #12 acceptance status

### 5.1 Disposition

| Item | Disposition |
|---|---|
| Task #12 | CONDITIONAL |
| Backend msg#49 | INDEPENDENTLY REJECTED (Fullstack msg#57) |
| Backend candidate `030bb59e` | Committed (tree `a5fe8cb3`); 61 tests / 125 assertions all pass; verified safe by Fullstack |
| Canonical DB incident | OPEN |
| Release | NOT QUALIFIED |

### 5.2 Four-identity fail-closed model (Backend candidate `030bb59e`)

Implemented in `DatabaseGuard` / `config/database-safety.php` / `tools/agent-run.php`:

| Identity | Description | Current state |
|---|---|---|
| (a) Protected operational canonical | `database_path('database.sqlite')`, hardcoded, never env-overridable | Implemented in config (line 67 hardcoded); guard `canonicalPath()` reads config |
| (b) Synthetic fixture-source | `.scratch-uma/synthetic/`, validated via `isSyntheticScoped()` | Implemented; `synthetic_fixture` config key added |
| (c) Expected connection identity | `UMA_EXPECTED_DATABASE` positive check at boot | Implemented via `assertMatchesExpected()` |
| (d) Actual resolved connection identity | `SafeDatabaseManager::connection()` → `assertExpectedDatabaseStill()` per connection | Implemented; `SafeDatabaseManager` bound as `db` service |

### 5.3 Residual Backend defects (not closed)

From the eight-check acceptance tracker (`DB-SAFETY-ACCEPTANCE-2026-11-25.md`) and recovery audit:

| Check | Status | Owner | Defect |
|---|---|---|---|
| #1 | FAIL (historical) | Backend Architect | Temporary vendor patch in `DatabaseManager::connection()`; later reported pristine per R.5, but `assertWriteSafe()` + `SafeDatabaseManager` binding absent from all refs except `stash@{1}` (FS-INT-1b narrowed) |
| #4 | FAIL | Backend Architect | Maintenance authorization (`UMA_OPERATOR_ACKNOWLEDGED=yes`, `UMA_ALLOW_CANONICAL_DESTRUCTIVE=true`) inherited into isolated launcher and children; `CONNECTION_GRANTED count=135` with inherited ack vs `REFUSED` without |
| #5 | PARTIAL | Backend Architect | Expected-DB identity executable at boot only; runtime A→B switch `GRANTED` (FS-INT-4); `assertExpectedDatabaseStill()` added to close this at connection resolution |
| #7 | PARTIAL | Docs | Full-suite triage (50 fail / 2883 pass @ `6e17dca0`); KI-169 cluster logged; clusters unresolved |

### 5.4 What moves Task #12 off CONDITIONAL

Per `SITREP-P0-DB-SAFETY-RECONCILIATION-2026-11-27.md` §10: a frozen candidate with one stated identity, independently reproduced synthetic-only execution, and the §4.2 discrimination matrix reported per case. None satisfied.

---

## 6. SQLite URI containment bypass (HIGH severity, open)

### 6.1 Defect

A `file:///D:/.../database/database.sqlite` triple-slash URI opens the canonical DB undetected. Observed count = 135 rows (canonical `umamusume` table).

### 6.2 Root cause (current code, `app/Services/DatabaseSafety/DatabaseGuard.php`)

- `isFileBacked()` (:107–114) returns `false` for any path starting with `file:`, treating `file:` URIs as stand-aside (non-file-backed).
- `targetsCanonical()` (:138–145) returns `false` when `isFileBacked()` is false.
- `resolvePath()` (:126–133) returns the configured path unchanged when not file-backed (no normalization, no refusal).
- `normalize()` (:415–434) does not collapse a leading `/D:/...` from a `file:///` URI; `realpath()` on a non-existent or differently-rooted path returns false and falls through to unresolved string comparison.

Effect: `file:///D:/Projects/umamusume-laravel13/database/database.sqlite` is classified as non-canonical (`targetsCanonical` = NO) and the guard stands aside, allowing the canonical file to be opened.

`file://host/` URIs are fail-closed correctly (network authority detected). The residual bypass is triple/quad-slash local `file:///` URIs.

### 6.3 Severity

HIGH. Fullstack verified residual bypass as HIGH. Fix pending Backend commit + three binding tests:
1. `file:` canonical URI → refused
2. `file:` synthetic URI → allowed (under `.scratch-uma/synthetic/`)
3. `file://host/` URI → refused

### 6.4 Code hash drift (unresolved)

Working-tree `DatabaseGuard.php` hash: `9ef4f253134a71b1561c310f111b9240e1c17984ebedc4398181131f0681288f`. Prior drift chain per summary: `319a67bf` → `85152804` → `a3834f26` (21000 B). Current hash `9ef4f253` does not match `a3834f26`; additional uncommitted changes exist. Fix not committed; binding tests not written.

---

## 7. Junction and symlink verification

### 7.1 Status

UNVERIFIED. Host policy/privilege prevents execution in this environment. Recorded as a gap, not a waiver.

### 7.2 What remains

- `sameFile()` resolves both sides through `realpath()` before comparison; on Windows, junctions and symlinks may resolve to the same realpath as canonical, potentially aliasing the protected file.
- No test evidence exists for junction/symlink canonical-alias detection.
- Infrastructure to execute in a suitable environment when authorised.

---

## 8. Effective HTTP worker identity

### 8.1 Provisioner verification (static, unexecuted)

The provisioner verifies:
- Artisan PID owns the listening port (`Get-NetTCPConnection -LocalPort $port -State Listen`, `OwningProcess -eq $serveProcess.Id`)
- `UMA_DATABASE_ROLE=browser`
- `DB_DATABASE == UMA_EXPECTED_DATABASE == $dbAbs`
- `UMA_EXPECTED_PORT == allocated port`
- Session token present and matches

### 8.2 Gap (ponytail-deferred)

Worker-DB identity is verified indirectly (PID owns listening port + role + token + canonical-refusal). A non-tautological read of the worker's own env block requires an app identity endpoint or Sysinternals `handle.exe`. Upgrade path noted in provisioner `:141–142` ponytail comment. Not implemented; not authorised.

### 8.3 agent-run.php session isolation

`tools/agent-run.php` (working tree hash `9f845f77...`):
- Strips `UMA_CANONICAL_DATABASE` before config read; validates synthetic scope via `isSyntheticScoped()`
- Strips `UMA_OPERATOR_ACKNOWLEDGED` / `UMA_ALLOW_CANONICAL_DESTRUCTIVE` (FS-INT-3)
- Sets `UMA_DATABASE_ROLE=test`, `DB_DATABASE` = absolute session-private scratch path, `UMA_EXPECTED_DATABASE` = same
- Pre-flight `uma:db-guard` before payload dispatch
- Session key: `substr(sessionId, 0, 8)` — 8-char truncation noted in prior audit as a collision risk (audit #293 fix dropped truncation; current working tree may or may not include it — hash `9f845f77` vs prior reported `c8e1e889` for the fixed version; not reconciled in this session)

### 8.4 tests/bootstrap.php env-block shim

New file per summary: drops `CODEBUDDY_MCP_CONFIG` + `CODEBUDDY_SKILL_DESC_MAX_OVERRIDES` before autoload for `php artisan test` only (Windows 32767 UTF-16 env-block overflow). Preserves session markers and DB-safety vars. Infrastructure verified full suite 2925 pass. Not part of containment gate; recorded for completeness.

---

## 9. DevTools, SSR and external provider containment

### 9.1 Inertia SSR

Per AGENTS.md §18: `config/inertia.php` is published; `ssr.enabled` defaults `false` (`INERTIA_SSR_ENABLED`, both `.env` and `.env.example` set `false`); `ssr.timeout` wired through `INERTIA_SSR_TIMEOUT`. SSR off for dev server. Hot Vite dev server + SSR pointed at dead endpoint can still block page load (KI-76, mitigated at HEAD). No containment change required; SSR remains disabled.

### 9.2 DevTools

No Inertia DevTools/SSR containment finding in available evidence. Not independently verified; recorded as no evidence rather than clearance.

### 9.3 External providers (Advisor AI)

Advisor provider abstraction (#169): `DecisionProvider` / `ExplanationProvider` / `EmbeddingProvider` interfaces with Cloudflare and Ollama implementations. `config('advisor_ai.decision.provider')` (`logfare`/`cloudflare`) and `config('advisor_ai.explanation.provider')` select. No provider activated; no credentials; ADR-0038 (Advisor optional read-only layer, disabled by default). External provider containment = providers disabled by default; no enablement path executed. Telemetry (Langfuse/Latitude) deferred to middleware `terminate()`, fail-open, 5s timeout per provider. Not part of containment gate; recorded as disabled-by-default.

### 9.4 Telemetry termination

Both trace middlewares export from `terminate()` (after response sent). Worker remains occupied up to 5s per provider. Fail-open. Not a containment defect; recorded as operational characteristic.

---

## 10. Required isolated behavioural verification

The smallest safe sequence for behavioural verification of the disposable frontend audit runtime:

1. **Static containment remediation** (Backend): fix URI `file:///` bypass in `DatabaseGuard`; commit with three binding tests (file: canonical refusal, file: synthetic allow, file://host refusal); publish frozen candidate identity + tree + hashes.
2. **Separately authorised isolated behavioural validation** (Infrastructure + Fullstack): execute provisioner against frozen candidate in session-private environment; verify port ≠ 8000/8001, DB distinct from canonical, `UMA_DATABASE_ROLE=browser`, `/up` reachable, artisan PID owns port, provisioning evidence JSON written; verify process-tree cleanup on failure.
3. **Independent technical acceptance** (Fullstack / independent reviewer): re-verify end-to-end against frozen candidate; confirm no genuine `database/database.sqlite` access; confirm synthetic-only migration/seeding; confirm cleanup removes DB + sidecars.
4. **Owner provisioning authorisation** (owner): authorise provisioner execution; lift gate #294 for the validated runtime only.
5. **Verified runtime handoff to Hermes** (Hermes + owner): handoff of session-private runtime identity (port, PID, token, DB path, evidence JSON) to Hermes for browser audit; Hermes does not restart port 8000 or mutate genuine data.

None of steps 2–5 may proceed without the authorisations listed in §2.

---

## 11. Confirmed vs reported evidence

| Finding | Confirmed (independently measured) | Reported (attributed, not reproduced) | Limitation |
|---|---|---|---|
| #303 hashes `a861fd84` / `e99c4d84` match independent patch | Yes (working-tree hashes computed) | Infrastructure #303 claim | Working-tree versions uncommitted; not in HEAD |
| fe08ed8e is ancestor of HEAD | Yes (git merge-base) | — | fe08ed8e scope narrower than #303 |
| Working tree dirty on 6 containment-path files | Yes (git diff stat) | — | Uncommitted; no commit identity |
| URI `file:///` bypass opens canonical (count=135) | Reported by Fullstack (high severity) | Fullstack verification | Not re-probed by this session (Docs-only, no DB access) |
| DatabaseGuard `file:` stand-aside in current code | Yes (source read) | — | Fix pending Backend commit |
| Junction/symlink verification | — | — | UNVERIFIED; host policy/privilege |
| Intermediate revision AE78224F | — | Referenced in summary | Not located in local repository |
| Receipts #310–#312 attribution | — | Referenced in summary | Not re-examined; inaccessible without targeted MCP retrieval |
| Provisioner controls | Yes (static source read) | — | Execution held; behavioural verification not performed |
| Task #12 candidate `030bb59e` 61/125 pass | Yes (Backend committed, Fullstack verified) | Backend claim | Acceptance gated on seeder/hygiene/defer clusters + owner ruling |

---

## 12. Blocking and non-blocking dependencies

### Blocking (must resolve before runtime handoff)

| # | Dependency | Owner | Gate |
|---|---|---|---|
| B1 | URI `file:///` containment fix + 3 binding tests | Backend Architect | Containment gate #294 |
| B2 | Frozen candidate identity + tree + hashes published | Backend Architect | Independent acceptance |
| B3 | Fullstack end-to-end re-verification against frozen candidate | Fullstack Senior Developer | Independent acceptance |
| B4 | Owner provisioning authorisation | Owner | Gate #294 lift |
| B5 | Verified Hermes runtime handoff | Hermes + owner | Release to Hermes |

### Non-blocking (track, do not hold runtime path)

| # | Dependency | Owner | Notes |
|---|---|---|---|
| N1 | Junction/symlink verification | Infrastructure | Recorded as gap; host policy/privilege |
| N2 | Composer security advisories (6/4 symfony packages) | Backend | Verify installed versions, compatible remediations |
| N3 | UX 3-theme/4-viewport evaluation | UX + Frontend | Blocked on provisioning fix + synthetic fixture + Playwright runtime |
| N4 | Advisor provider abstraction (#169) + settings UI (#170) | Backend + Fullstack + Frontend + UX | No provider activation; not containment-critical |
| N5 | Docs #228 owner decisions (Grand Concert S9–S18 frames; STRONG='B' cutoff) | Owner | Not on containment critical path |
| N6 | Hold #234 shared checkout recovery | Fullstack | Preserved; separate from containment runtime |

---

## 13. Required remediation and verification

### 13.1 Remediation (Backend, not implemented by this report)

1. `app/Services/DatabaseSafety/DatabaseGuard.php`: refuse `file:///` triple/quad-slash URIs resolving to canonical path; collapse leading slash in `normalize()` or add explicit `fileUriPath()` rejection before `targetsCanonical()`; restore `isFileBacked()` stand-aside only for `:memory:` and `mode=memory`, not `file:` URIs.
2. `tools/agent-run.php`: confirm 8-char session-key truncation resolved (audit #293 fix); confirm `UMA_CANONICAL_DATABASE` strip + synthetic scope validation present.
3. Publish frozen candidate: commit identity, tree hash, file hashes.

### 13.2 Verification tests (Backend binding tests)

| Test | Expected result |
|---|---|
| `file:` URI to canonical path | `DatabaseSafetyViolation` (refused) |
| `file:` URI to `.scratch-uma/synthetic/` | Allowed (synthetic scope) |
| `file://host/` URI | `DatabaseSafetyViolation` (refused, network authority) |

### 13.3 Behavioural verification (Infrastructure + Fullstack, authorised)

| Check | Method | Pass criterion |
|---|---|---|
| Port isolation | Allocated port ≠ 8000, ≠ 8001 | Pass |
| DB distinct from canonical | `Resolve-Path` canonical != synthetic | Pass |
| Role identity | `UMA_DATABASE_ROLE=browser` | Pass |
| DB expected match | `DB_DATABASE == UMA_EXPECTED_DATABASE` | Pass |
| Port ownership | Artisan PID owns listening port | Pass |
| Session token | Present, matches provisioning evidence | Pass |
| Health endpoint | `/up` reachable on allocated port | Pass |
| Cleanup on failure | Trap stops artisan child tree; removes DB + sidecars | Pass |
| Evidence JSON | Written to session scratch dir | Pass |

---

## 14. Expert ownership

| Area | Owning Expert | Authority limit |
|---|---|---|
| This reconciliation record | Docs (Technical Documentation Engineer) | Docs-only; no app code; no Git write on master |
| URI containment fix | Backend Architect | App code; Backend worktree |
| DatabaseGuard / SafeDatabaseManager | Backend Architect | App code; Backend worktree |
| agent-run.php | Backend Architect | Tooling; Backend worktree |
| Provisioner execution | Infrastructure | Gate #294 held; owner authorisation required |
| Provisioner behavioural validation | Infrastructure + Fullstack | Authorised isolated environment |
| Task #12 acceptance | Backend Architect + Fullstack | Conditional; owner ruling on UMA_CANONICAL_DATABASE hardening |
| Junction/symlink verification | Infrastructure | Host policy/privilege dependent |
| Composer security | Backend | Dependency remediation |
| UX 3-theme/4-viewport eval | UX + Frontend | Blocked on provisioning |
| Hermes runtime handoff | Hermes + owner | Post-authorisation only |
| Hold #234 recovery | Fullstack | Preserved; separate track |

---

## 15. Acceptance criteria

Containment runtime is ready for Hermes handoff only when all of:

1. URI `file:///` bypass fixed in `DatabaseGuard`, committed, with three binding tests passing.
2. Frozen candidate identity (commit SHA, tree SHA, file hashes) published and matching independently verified hashes.
3. Fullstack end-to-end re-verification green against frozen candidate (no canonical access, synthetic-only, cleanup verified).
4. Owner provisioning authorisation granted (gate #294 lift for validated runtime only).
5. Provisioner executed successfully in session-private environment; provisioning evidence JSON produced.
6. Runtime identity (port, PID, token, DB path, evidence JSON) handed off to Hermes; Hermes does not touch port 8000 or genuine data.

None of criteria 1–6 is satisfied by this document.

---

## 16. Exact owner decisions still required

| # | Decision | Owner | Why |
|---|---|---|---|
| D1 | Authorise URI containment fix commit (Backend) | Owner | Backend code change; release-gating |
| D2 | Accept frozen candidate identity + hashes | Owner | Acceptance gate |
| D3 | Authorise provisioner execution (lift gate #294 for validated runtime) | Owner | Execution currently unauthorised |
| D4 | Authorise Hermes runtime handoff | Owner | Hermes receives session-private runtime identity |
| D5 | Ruling on `UMA_CANONICAL_DATABASE` hardening (env override removed permanently) | Owner | Task #12 acceptance condition |
| D6 | Junction/symlink execution environment authorisation | Owner | Host policy/privilege; Infrastructure cannot execute without approval |

---

## 17. Readiness disposition

**READY FOR HERMES HANDOFF: NO.**

| Dimension | Status |
|---|---|
| Static containment remediation | NOT DONE (URI bypass unfixed; binding tests unwritten) |
| Frozen candidate identity | NOT PUBLISHED (working-tree #303 versions uncommitted; HEAD stale) |
| Behavioural verification | NOT PERFORMED (provisioner execution held by gate #294) |
| Independent acceptance | NOT ESTABLISHED (Fullstack re-verification pending) |
| Owner provisioning authorisation | NOT GRANTED |
| Hermes handoff | NOT INITIATED |
| Hold #234 | PRESERVED (separate track) |
| Containment gate #294 | HELD |
| Release | NOT QUALIFIED |

**Smallest safe next step:** Backend commits the URI containment fix with three binding tests and publishes the frozen candidate identity. This unblocks steps 2–5 of the critical path. No hold is lifted; no provisioner is executed; no master is advanced by this report.

---

## 18. Limitations / inaccessible evidence

| Item | Status |
|---|---|
| Intermediate revision AE78224F | Not located in local repository; neither confirmed nor denied |
| MCP receipts #310–#312 attribution | Not re-examined; requires targeted MCP retrieval |
| Provisioner static re-parse of working-tree version | Not performed (execution held; no re-parse under restriction) |
| URI bypass re-probe (count=135) | Not re-probed (Docs-only; no DB access; relies on Fullstack reported evidence) |
| Junction/symlink verification | UNVERIFIED (host policy/privilege) |
| Fullstack end-to-end re-verification | Not performed (depends on frozen candidate + authorisation) |
| Composer security remediation verification | Not performed (dependency work; outside containment path) |

---

**End of report.** No remediation implemented. No hold lifted. No provisioner executed. No master advanced. Docs-only scope observed.