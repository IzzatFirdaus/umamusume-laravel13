# Situation Report — Trainer Desk v3.0.0 audit / prequalification readiness handoff

**Role / session:** read-only audit (agent `mavis`, session `mvs_30a60ef2f51b44a88182107ed01c7836`)
**Repository:** `D:\Projects\umamusume-laravel13` (Trainer Desk Laravel project)
**Branch:** `master`
**Date:** report session 2026-12-09; all identities re-measured this session
**Purpose:** evidence-based handoff so another agent can resume the v3.0.0 audit / prequalification readiness work without rediscovering completed work.
**Convention:** dated Situation Report in `docs/sitrep/`, following the existing `SITREP-*.md` series convention (header, sections, dependency-ordered next actions, compact restart record); `docs/SESSION_HANDOFF.md` used as structural reference where no sitrep convention applies.
**Authority boundary (read-only audit):** no source, test, config, or release-state modifications; git read verbs only. No commit, push, tag, stage, reset, restore, stash, or cherry-pick. Do not touch the 12 other-session modified + 2 other-session deleted tracked files; `docs/audits/AUD-20261208-AUD-001.md` (1 modified) is this auditor's own register (§22–24 appended). Preserve all dirty/untracked files per `AGENTS.md` §11 / AUD register §11 preservation requirements.

---

## 1. Active objectives and authority boundaries

**Active task (goal tg_xndgbuhv2rmxee69pt):** complete the bounded v3.0.0 audit / prequalification readiness assignment and hand off an evidence-based Situation Report so a successor agent can resume without rediscovering completed work. The audit assignment itself was completed; this document is the handoff artifact. (Acceptance/host validation is pending and out of audit scope.)

**Governing restrictions (all active):**
- Gate #294, Hold #234, P0, S1 — browser/runtime verification blocked; no rendered run exists.
- B1 containment 0/8; not independently reproducible (harness sha256 truncated, no harness artifact in tree).
- D2 NOT authorized (needs Main freeze + Infrastructure confirmation); no master advance by audit.
- Release: BLOCKED / NOT QUALIFIED; conditional standby — resume only on submitted delivery, changed candidate, changed acceptance requirement, available verification prerequisite, or explicit candidate declaration.
- `~/.qwenwork/settings.json` user-level hook config outside repo scope; whether entry applied unverified.
- §18.1 scoped-integration breach unadjudicated — shared-index rule owner has not answered.
- Genuine-DB access UNKNOWN; `tools/verify-canonical-untouched.php` untracked, unreviewed, no owner; any read of protected canonical DB needs explicit owner authorisation.
- `.env` (not committed) holds `LANGFUSE_*`/`LATITUDE_*` keys; values never logged or disclosed; config defaults `false`, `.env` overrides to `true`.

**Ownership:** this is agent mavis's own audit register file `docs/audits/AUD-20261208-AUD-001.md` (modified this session: §22–§24 appended). Update only with substantive new evidence. Integration writer is Main (`mvs_9e210f47efb64d10a8349b7c0ad4490c`); Coordinator (`mvs_ab5191a40b54409d9dc6373ed3a77600`) routes rulings (OD-01..OD-09 received). No Audit session id in project records; Audit review requested through Coordinator.

---

## 2. Workspace, branch, commit and tree identities (directly observed this session)

| Field | Value | How observed |
|---|---|---|
| Repository | `D:\Projects\umamusume-laravel13` | `pwd` / workspace root |
| Branch | `master` | `git status` |
| HEAD | `8022234287c47cbafbb46b9b8c9288695da3a222` (0 ahead/0 behind `origin/master`) | `git rev-parse HEAD` |
| HEAD tree | `44cf906fc38aec423f87dcd5bca8a76496250750` | `git rev-parse HEAD^{tree}` |
| `origin/master` | `8022234287c47cbafbb46b9b8c9288695da3a222` (= HEAD, 0 ahead/0 behind) | `git rev-parse --verify origin/master` |
| HEAD commit | `docs(sitrep): frontend resume handoff, provenance-tagged` — Hermes Agent, `1796791965 +0800`, parent = `95000eeaf1ffa2f80d0bdd753ac5cbb965bb1c96` (external to audit; this audit session made no commits; `origin/master` = HEAD) | `git log -1 --format='%H %P %an %at %s' HEAD` |
| Remote | `origin` `https://github.com/IzzatFirdaus/umamusume-laravel13.git` (fetch+push) | `git remote -v` |
| Remote-tracking branches present | `origin/backend`, `origin/backup/db-safety-fixes`, `origin/delivery/appearance-recovery-20261207`, `origin/frontend`, `origin/fullstack`, `origin/master-candidate`, `origin/release/*`, etc. | `git branch -r` |
| Working tree | 13 modified tracked + 2 deleted tracked + 22 untracked paths (37 dirty/untracked total) | `git status --short` |

**Identity drift note (resolved this session):** historical sitreps cited `origin/master` as `5b65b9fc` (SITREP-UX) / `94e5b04e` (SITREP-Backend) and HEAD as `c75b3fba` / `1e431ea5` / `c75b3fba`; direct re-measurement this session binds both `origin/master` and HEAD to `8022234287c47cbafbb46b9b8c9288695da3a222` (0 ahead/0 behind, tree `44cf906fc38aec423f87dcd5bca8a76496250750`). All receipts must quote `80222342` for both HEAD and `origin/master`, tree `44cf906fc`; a moved candidate requires re-measurement, not inheritance. The `80222342` commit (Hermes Agent, docs(sitrep): frontend resume handoff, provenance-tagged) is external to this audit and was not made by the audit session.

**Important distinction:** this checkout measures HEAD tree `44cf906fc38aec423f87dcd5bca8a76496250750` **plus** uncommitted overlays; no runtime measurement taken here is a measurement of a clean commit. Historical register bindings (`94e5b04e` / tree `0faf342a`, `1e431ea5` / tree `40392739`) are superseded identities, cited only as historical.

---

## 3. Verified completed work and affected artifacts

### 3.1 Audit register (§1–24) — `docs/audits/AUD-20261208-AUD-001.md` (~1266 lines)

Read and re-bound this session. Substantive additions appended:
- §22 — Stale built bundle + OD-03 migratable inventory exhausted.
- §23 — A2 before/after sqlite-hash withdrawal + Pest filesystem non-isolation.
- §24 — Fullstack correction superseding §23.

Previously verified (historical, not re-run this session): §11 findings register, §19–21 (candidate `94e5b04e`, F-3/F-4, O-2), F-3/F-4 committed files, F-08 `GuestParentAccessibleNameTest.php` present at prior HEAD (commit dd260142 per prior record), four A2 commits on master (`c18a1102`, `995041e8`, `b3e34c5f`, `c1fd777e`).

### 3.2 Situational reports reconciled (historical, not re-verified)

- `docs/sitrep/SITREP-BACKEND-RECONCILIATION-HANDOFF-2026-12-09.md` (untracked): backend branch reconciliation; `origin/backend` 194 behind / 5 ahead of master; no merge recommended; A2 overlay ownership matrix (34 worktrees); canonical DB fingerprint SHA-256 `1c1982d...` identical before/after (operational data untouched) — hash withdrawn as containment evidence per §3.3 A2; PHPStan whole-tree timed out at 280 s shell cap (not run to completion); Backend-owned test `CareerSkillsPlannerRecommendationTest.php` (+26) later landed on master by peer commit `be631f1d...`; duplicate checkpoint `docs/RESTART-CHECKPOINT-BACKEND-2026-12-08.md`.
- `docs/sitrep/SITREP-UX-RESUME-2026-12-09.md` (untracked): UX acceptance source-level complete, rendered blocked; HEAD `bf248bef` = origin/master verified at 2026-12-09 11:42 MYT (tree `15814373899f23381ef0ae3c97993be475f9ab9c` at that time); 51 rendered of 58 pages; 20 live / 20 inert accent pairs; OD-01..OD-09 adopted; build stale (manifest `2026-12-08T06:53:16Z` vs newest source `16:39:17Z`, no `public/hot`).

### 3.3 Key verified findings (evidence located in AUD register §11, §19–§24)

| ID | Sev | Status | Basis |
|---|---|---|---|
| F-3 | High | Fixed in `1e431ea5`; rendered acceptance blocked | Snapshot Setup Trainee field is a `Combobox` (`<input role="combobox">`) ; both committed browser evaluators now use the Combobox pattern (`getByLabel('Trainee').fill` + `getByRole('option').click`) — `tests/browser/pages/SnapshotSetupPage.ts`, `career-snapshot.spec.ts`; the prior `selectOption` calls were converted in `1e431ea5`; rendered acceptance blocked by gate #294 / Hold #234 |
| F-4 | High | Fixed in `1e431ea5`; rendered acceptance blocked | `label="Trainee *"` puts `*` into accessible name; `Combobox` has no `required` prop, no visible marker, no `aria-required`; inverts BO-010 contract (`Form/BaseSelect.vue`); fix committed in `1e431ea5`, rendered acceptance blocked by gate #294 / Hold #234 |
| F-5 | Med | Confirmed wrong | Roadmap row reports TD-07 FIXED citing `#trainee-combobox` (does not exist at candidate; id is `snapshot-umamusume_id`) and `career-snapshot.spec.ts` (no TD-07 case) |
| F-1 | High | Open, uncommitted | `SCREEN_SPEC.md` 16 changed lines against candidate; no commit carries them |
| F-2 | High | Open / delivered pending acceptance | Assertions in candidate; 8/2/2 mutation run not executed; needs bundle rebuild first |
| O-1 | Med | Preserved in place | Infrastructure 5-file patch applied directly into shared master checkout; no Infrastructure worktree |
| O-2 | Low→understated | Qwenwork hook adapters wired to execute via user-level `~/.qwenwork/settings.json`; byte-identical to commit `0e190f74` (not ancestor of HEAD); write attribution unprovable | `.tooling/host-targets.json:214-249` |
| U-1 | High | Contradictory aggregates | UX audit states two mutually contradictory both-wrong aggregates; row truth is 1/8/6 |
| U-2 | High | Withdrawn remediation still actionable | KI-176 superseded remediation still in `KNOWN-ISSUES.md`; do not re-point fixture |
| U-3 | Low | New finding | Untracked Qwenwork hooks wired to execute; integrate `0e190f74` or drop host-targets entries |
| D-1 | Med | Confirmed | Docs SITREP: 16 mojibake occurrences over 8 lines; re-encode UTF-8 |
| D-2 | Med | — | Governing plan/roadmap carriers absent from master; restore from `d81a2305` under authority |
| B-1 | Med | — | Backend checkpoint staged at path deleted from worktree; duplicate untracked; reconcile deliberately |
| B-2 | Med | — | Negative-control mutation cwd/window unstated → concurrent-observer exposure risk open |
| B-3 | Low | — | Producer-side 11/64 not candidate-corresponded; Hermes gate outstanding |
| Q-1 | Low | — | B1 v3 harness digest truncated; not reproducible from repo |
| A2 (DB-safety) | — | Withdrawn / not established | Before/after sqlite hash withdrawn as containment evidence; genuine-DB access UNKNOWN; D2 NOT ESTABLISHED; B1 0/8 |

### 3.4 Executed verification (this session)

Read-only commands only; no Pest, Playwright, artisan, or application start executed this session for the audit:
- `git rev-parse HEAD` → `8022234287c47cbafbb46b9b8c9288695da3a222`
- `git rev-parse HEAD^{tree}` → `44cf906fc38aec423f87dcd5bca8a76496250750`
- `git rev-parse --verify origin/master` → `8022234287c47cbafbb46b9b8c9288695da3a222` (= HEAD, 0 ahead/0 behind)
- `git status --short` → 13 modified + 2 deleted tracked; 22 untracked
- `git cat-file -e HEAD:tests/Feature/GuestParentAccessibleNameTest.php` → True (F-08 exists at prior HEAD record)
- `git log --oneline <hash> -1` for four A2 commits → all present on master
- `git ls-files public/build` → 0 (untracked, regenerable)

Historical test totals quoted from sitreps/register (not re-run): Backend 44 domain + 26 focused DB-safety passed / 0 failed; UX 1 VERIFIED / 8 PARTIAL / 6 BLOCKED / 0 rendered; Pest 3,244 passes / 44,113 assertions retained (retained ≠ qualifying); PHPStan "[OK] No errors" (retained, not qualifying).

---

## 4. Significant implementation decisions and deviations

- **F-3/F-4 correction is committed.** `git log --oneline -5 -- tests/browser/pages/SnapshotSetupPage.ts` → top commit `1e431ea5` "fix(snapshot): give the trainee combobox BO-010's three channels (F-3, F-4)"; `git show --stat --format= 1e431ea5` → `Combobox.vue`, `Setup.vue`, `BaseSelectAccessibleNameTest.php`, `career-snapshot.spec.ts`, `SnapshotSetupPage.ts`. Overlay files clean at HEAD → no uncommitted overlay; `git rev-list --count 1e431ea5..HEAD` → 107 commits sit between the fix and HEAD.
- **O-2 severity understated.** Qwenwork hooks are wired to execute (PreToolUse + SubagentStart/Stop), not dormant; `.tooling/host-targets.json:214-249`; user-level config unverified. New Low finding U-3.
- **Fullstack A2 correction accepted (not disagreed).** Logs retained but non-qualifying; genuine-DB access recorded as UNKNOWN, not "not opened"; `tools/verify-canonical-untouched.php` must not be cited as completing A2.
- **No release recommendation made.** Candidate `94e5b04e` / current HEAD `80222342` both not qualified. Register identity updated (§22–§24 appended) rather than rewriting §19/§20 wholesale.
- **Reconcile, don't sweep.** 12 other-session modified + 2 other-session deleted tracked files + 22 untracked files belong to other sessions; `docs/audits/AUD-20261208-AUD-001.md` (1 modified) is this auditor's own register (§22–24 appended). Preserved in place per AUD register §11 preservation requirements.

---

## 5. Uncommitted work and preservation requirements

**Tracked modifications (13) — do not stage/reset/checkout/stash/commit from audit:**
`.tooling/hooks-preflight.mjs`, `.tooling/host-targets.json`, `.tooling/scripts/bootstrap-host.mjs`, `KNOWN-ISSUES.md`, `SCREEN_SPEC.md`, `docs/audits/AUD-20261208-AUD-001.md` (auditor's own), `docs/audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md`, `docs/research-scratch/SLICE-RECORDS.md`, `docs/research/flows-preferences.md`, `tests/Feature/AgentSessionIsolationTest.php`, `tests/Unit/IsolatedDatabasePolicyTest.php`, `tests/browser/browser-isolation-contract.spec.ts`, `tools/agent-run.php`.

**Tracked deletions (2) — preserve:**
`docs/research-scratch/DOCUMENTATION-INVENTORY-2026-09-30.md`, `docs/research-scratch/trainee-classification.csv`.

**Untracked (22) — preserve:** `.claude/hooks/qwenwork-{lifecycle,pretooluse}.mjs`, `.qoder-input-files/`, `.scratch-check-gourmand.php`, `.scratch-frontend/`, `.scratch-gates/`, `.scratch-ref-aheadbehind.txt`, `.tooling/scripts/check-qwenwork-hooks.mjs`, `d3-rows.json`, `docs/DISPOSITION-TD07-FRONTEND-2026-12-08.md`, `docs/DOCUMENTATION-INVENTORY-2026-09-30.md`, `docs/sitrep/SITREP-BACKEND-RECONCILIATION-HANDOFF-2026-12-09.md`, `docs/sitrep/SITREP-MAVIS-AUDIT-HANDOFF-2026-12-09.md`, `docs/sitrep/SITREP-UX-RESUME-2026-12-09.md`, `docs/trainee-classification.csv`, `listfiles.txt`, `node.cmd`, `project-status - 021226.md`, `project-status_051226.md`, `project-status_071226.md`, `tests/Feature/ListItemParentageTest.php`, `tools/verify-canonical-untouched.php`.

**Preservation rule:** all stay exactly as-is until a scoped integration window is delegated. No `git add -A`, `checkout --`, unstage, stash, reset, cherry-pick, or master advancement from audit.

---

## 6. Executed commands, test results and evidence locations

### 6.1 Commands executed this session (read-only)

| Command | Result |
|---|---|
| `git rev-parse HEAD` | `8022234287c47cbafbb46b9b8c9288695da3a222` (0 ahead/0 behind `origin/master`) |
| `git rev-parse HEAD^{tree}` | `44cf906fc38aec423f87dcd5bca8a76496250750` |
| `git rev-parse --verify origin/master` | `8022234287c47cbafbb46b9b8c9288695da3a222` (= HEAD, 0 ahead/0 behind) |
| `git remote -v` | `origin` `https://github.com/IzzatFirdaus/umamusume-laravel13.git` |
| `git branch -r` | 26 remote-tracking branches listed |
| `git status --short` | 13 M + 2 D tracked; 22 untracked |
| `git cat-file -e HEAD:tests/Feature/GuestParentAccessibleNameTest.php` | True |
| `git log --oneline <hash> -1` ×4 (A2 commits) | all present on master |
| `git ls-files public/build` | 0 |

### 6.2 Evidence locations

- Audit register: `docs/audits/AUD-20261208-AUD-001.md` (§11 findings register; §19–24 findings; §16 F-1/F-2; §22 stale bundle; §23–24 A2 withdrawal/correction)
- A2 DB-safety register: `docs/audits/AUD-20261208-A2-DBSAFETY-001.md`
- Sitreps: `docs/sitrep/SITREP-BACKEND-RECONCILIATION-HANDOFF-2026-12-09.md`, `docs/sitrep/SITREP-UX-RESUME-2026-12-09.md` (both untracked)
- Handoff convention: `docs/SESSION_HANDOFF.md`
- Frontend disposition: `docs/DISPOSITION-TD07-FRONTEND-2026-12-08.md`
- Canonical fingerprint tool (untracked, unreviewed, no owner): `tools/verify-canonical-untouched.php`
- Hook config evidence: `.tooling/host-targets.json:214-249`, `.claude/hooks/qwenwork-*.mjs` (untracked), `~/.qwenwork/settings.json` (out of scope)
- Prior cross-session threads: Frontend `mvs_164a46efac5445e7a668b1aeaa573d51`; Fullstack `mvs_3884b3e49a9d4fceaf353d668bbc5df8`

---

## 7. Outstanding requirements, dependencies, blockers and risks

### Blockers (resume signals)
- **Browser/runtime verification:** blocked by gate #294 / Hold #234 / B1 0/8. Resume signal: accepted B1 (8 rows) or owner exception naming this evaluation. F-3/F-4 rendered acceptance cannot execute.
- **D2 full qualification:** not authorized; needs Main freeze + Infrastructure confirmation. E1 owner-gated (`TRAINERDESK_E1_PRIVATE_RUN`).
- **Hermes independent acceptance:** outstanding (native verifier ACCEPT ≠ Hermes).
- **§18.1 scoped-integration breach:** unadjudicated; shared-index rule owner has not answered.
- **Genuine-DB access:** UNKNOWN; owner authorisation required for any canonical-DB read.
- **Stale bundle:** `public/build/manifest.json` older than newest `resources/js/pages/Career/*` source (historical sitrep claim, §3.2); no `public/hot` (`git ls-files public/build` → 0). Rebuild belongs to acceptance runner as step one with tree quiet (`AGENTS.md:277`, KI-74).

### Risks
- Candidate identity drift (`8375fbd6 → 1e431ea5 → 5b65b9fc → c75b3fba → bf248bef`); re-measure before citing any SHA.
- Register and KI text drift faster than reconciliation; Docs owns that.
- Multi-writer overlap on Infrastructure patch paths (five worktrees with divergent copies measured); no overlay commit before ownership reconciliation.
- `trainerdesk-chat` MCP unavailable — routing receipts unretrievable.
- `public/build` untracked/regenerable; stale manifest means any browser run tests pre-change code.

### Release position
**Trainer Desk v3.0.0: BLOCKED / NOT QUALIFIED. Conditional standby.** No release recommendation made. Acceptance requires D2–D5 + E1 under gates #294/Hold #234; per-change acceptance requires independent review; producer-side evidence is not candidate acceptance.

---

## 8. Dependency-ordered next actions and verification requirements

| Order | Action | Verification |
|---|---|---|
| 1 | Re-measure tip: `git rev-parse HEAD`; `git rev-parse 'HEAD^{tree}'`; `git rev-parse --verify origin/master`; `git status --short`. Confirm nothing shifted since this report. | Identities match this report (`80222342` / tree `44cf906fc` / origin/master equal to HEAD) |
| 2 | Read pending Docs overlays: `git diff HEAD -- KNOWN-ISSUES.md SCREEN_SPEC.md`; do not duplicate them. | Diff read, no duplication |
| 3 | Check runtime/browser authorisation (gate #294 / Hold #234 / B1 owner exception). | Authorisation granted or denied in writing |
| 4 | If authorised: rebuild bundle as step one with tree quiet (`npm run build`), record manifest mtime vs newest `resources/js/pages/Career/*` source; confirm no `public/hot`. | `git ls-files public/build` = 0; manifest newer than source; `Test-Path public/hot` absent |
| 5 | If authorised: run F-3/F-4 rendered acceptance (combobox.spec.ts / career-snapshot.spec.ts) against corrected commit; assert accessible name exactly `Trainee`, `aria-required="true"`, visible `aria-hidden` marker. | Recorded run passes; gate-blocked here |
| 6 | If not authorised: stop; no further source inventory outstanding. Await Audit review disposition via Coordinator. | — |
| 7 | Update only `docs/audits/AUD-20261208-AUD-001.md` (auditor's own file) with substantive new evidence; never a second ledger. | § appended, no wholesale rewrite |
| 8 | Pending owner decisions: production-only props (consume/delete/document per audit G2); TECH-016 setup-GET session writes; A2 overlay adoption (needs owner + Main window); OD-02/OD-06 rendered + keyboard verification. | Owner ruling recorded |

---

## 9. Restart record (compact)

| Field | Value |
|---|---|
| Current objective | Hand off evidence-based Situation Report; resume v3.0.0 audit / prequalification readiness on conditional standby |
| Frozen acceptance criteria | Release qualification requires D2–D5 + E1 under gates #294 / Hold #234; per-change acceptance requires independent review; producer-side evidence ≠ candidate acceptance |
| Last verified candidate | HEAD `8022234287c47cbafbb46b9b8c9288695da3a222` = `origin/master` (0 ahead/0 behind), tree `44cf906fc38aec423f87dcd5bca8a76496250750` — re-measured this session |
| Experiment / task ledger | Register §1–24 read; §22–24 appended; F-3/F-4 committed files verified; F-08 verified at prior HEAD; four A2 commits verified on master; sitreps and AGENTS.md §5/§7/§9/§11–§19 read |
| Outstanding ownership | Main (integration writer), Coordinator (rulings/routing), Audit (independent review via Coordinator), Docs (spec/KI drift), Infrastructure (A2 overlay, D2 confirmation) |
| Next safe action | Re-measure tip; read pending Docs overlays; check runtime authorisation; if authorised rebuild as step one then run F-3/F-4 rendered acceptance; if not authorised, stop and await Audit disposition |
| Budget / permission boundary | Read-only audit: no source/test/config/release-state modification; git read verbs only; no `&&`/`||`/heredoc; PowerShell 7 host; explicit UTF-8; no credential disclosure; genuine-DB access UNKNOWN — no canonical-DB read without owner authorisation |

---

## 10. Validation of this handoff

- Every current identity (HEAD, HEAD tree, origin/master, git status counts) in Sections 2, 6.1 was measured this session via git read verbs and is directly observed; historical ids cited in §2 (e.g. `5b65b9fc`, `94e5b04e`, `1e431ea5`, `c75b3fba`) are labelled historical.
- Findings in Section 3.3 are drawn from `docs/audits/AUD-20261208-AUD-001.md` §11, §19–24 (read this session) and the two sitreps (read this session); sitrep numeric claims (e.g. tree `15814373…` at 11:42 MYT, manifest mtimes) are historical and labelled as such, not re-verified.
- origin/master conflict (historical `5b65b9fc` / `94e5b04e`) resolved by direct re-measurement: `origin/master` = HEAD = `80222342...` (0 ahead/0 behind, tree `44cf906fc...`).
- Not verified / not run: PHPStan whole-tree (timed out at 280 s shell cap), browser/containment tests (gate #294 / Hold #234), B1 containment (0/8, not reproducible), genuine-DB access (UNKNOWN), Hermes acceptance.
- No checkpoint claimed as saved; no commit, push, tag, stage, reset, restore, stash, or cherry-pick performed. No unrelated edits, feature development, or destructive operations introduced.

**Exact next actionable step:** `git rev-parse HEAD`; `git rev-parse 'HEAD^{tree}'`; `git rev-parse --verify origin/master`; `git status --short` to confirm the tip is unchanged, then read `git diff HEAD -- KNOWN-ISSUES.md SCREEN_SPEC.md`, then check whether browser/runtime authorisation exists before any rebuild or acceptance run.
