# Trainer Desk v3.0.0 release qualification plan
<!-- PLAN-CONTRACT
plan: v3-release-qualification-2026-12-05
status: amended
slices: S0.5, S1.1, S1.2, S1.3, S2.5, S3.5, S4.1, S4.2, S4.3, S4.4
superseded-by: —
amended-by: Decision 4/5 contract amendment (2026-12-14)
open: Candidate freeze, verified containment, functional and full gates, dependency approval, packaged acceptance, integration and release authority
-->

**Date:** 2026-12-05 (MYT)

## Objective and operating boundaries

Qualify the next exact Trainer Desk v3.0.0 candidate by completing the open checkpoints in the [dated roadmap][dated] under the [canonical release roadmap][release]. The starting evidence is the [5 December status][status] and its convergence application receipt. Local master was `8e52247f`. The receipt identifies effective tree `127431b854c74e61b873e6f223cdc86a543f6682` in `.scratch-uma/converge-20261204/wt`. Reconcile the live checkout to this evidence and record drift before any execution. [Application receipt][application]

Fullstack coordinates integration. The owner-designated existing Hermes release session holds the convergence writer role. Technical owners prepare changes and evidence in their existing scope. Coordinator tracks decisions, Docs records disposition, and an independent reviewer accepts high-risk containment, evaluator and packaging evidence. Retain Hold #234, gate #294, P0 and S1. Use authorized in-memory tests within their scope. Establish independently accepted containment and applicable authority before any file-backed, browser, clean-install or packaged checks. Keep the genuine Trainer database and retained incident evidence outside the execution targets. [Status and authority][status] · [Convergence preflight][preflight]

V5 prompts 8–10, 22 and 26 informed the order, acceptance checks and handoff. A date and a successful historical receipt confer no execution or release authority. The execution steps below refer to existing worktrees, local Git, PHP/Pest, Playwright, Composer/npm, and consented coordination. This drafting pass verified local files, Git references and documentation tools. Runtime tool availability and authorization must be confirmed when each gated step begins.

## Execution checklist

All release checkpoints are high priority. C4 is conditional and F1–F3 follow the roadmap's deferred or owner-gated dispositions. Effort estimates include preparation, execution and review. **S** is up to a half day, **M** is roughly a day, and **L** is multiple sessions. Waiting for access, owner decisions, or failed-gate remediation can extend a step.

### 1. Freeze the source and preserve alternatives

| Task | Mode, lead, effort | Work and acceptance |
| --- | --- | --- |
| A1 | Inspect / Fullstack + Coordinator / M | Use `git status --porcelain=v1`, `git worktree list --porcelain`, `git rev-parse HEAD 'HEAD^{tree}'`, and read-only diffs to inventory the convergence checkout and peer contributions. Record parent, index, working and untracked files, local tracking ref and effective source tree from approved read-only inventory tooling. Resolve owners and disposition for the preflight inventory, including unresolved and conflicting variants. Compare PR #28 acquisition, placement and effective-turn evidence with PR #29 preferences and the current convergence overlays by path. Accept when independent review can reproduce the exact candidate and included/excluded inventory. Preserve the primary index, stashes, recovery patches and untracked copies. |
| A2 | Inspect and verify / Backend + Fullstack / M | Reconcile the Task #12 reset evidence and `AgentSessionGuard.php`, `DatabaseGuard.php`, `DatabaseSafetyTest.php` and launcher behavior to the frozen candidate. Record proof of equivalence or a reproducible residual with an owner. Record Check #8 as a separate incident with its current owner disposition. Any targeted execution stays under the applicable in-memory or containment scope. |

The c4/c5 trees inherit stale revisions. Adopt scoped, reviewed changes with their dependencies and leave earlier receipts attached to their trees. Recheck the effective tree after each authorized source or evaluator change. [Convergence finding][convergence] · [Original acceptance and incident ledger][original]

### 2. Qualify containment and establish test truth

| Task | Mode, lead, effort | Work and acceptance |
| --- | --- | --- |
| B1 | Owner-gated verification / Infrastructure + Backend / L | Record the approved boundary, disposable identities and independent witness. Use synthetic fixtures and the eight cases in the status lineage. Capture expected and actual target/role, parent and child behavior, refusal or success, and proof the synthetic controls distinguish the authorization states. The earlier 13/13 evaluator at `43cc2533` remains historical. The formal matrix starts at 0/8. Completion requires all eight rows and independently accepted containment. |
| B2 | Verify / Frontend + Infrastructure / M | After B1 and a fresh authorized bundle, run `tests/browser/browser-isolation-contract.spec.ts` on an explicit private port and absolute session-private scratch DB. Exercise wrong server, DB and role/token, missing target, and the valid target. Record path digest, PID, preflight and outcome before mutation. The 17 skills-planner passes establish a different scope. |
| B3 | Verify / Backend + QA / S | Run `tests/Feature/Check6FixtureClassificationTest.php` on the settled candidate in approved scope. Verify factory defaults, catalogue opt-in/exclusion, `is_manual` independence, genuine Global eligibility and the API fixture flag. Link the 8-case receipt and fixture definition. |
| D1 | Classify / Fullstack + QA / M | Compare representative historical failure clusters using the same fixtures, evaluator and configuration against the recorded baseline and successor. Assign each red to product, evaluator, stale composition, pre-existing, environment or unresolved. Where an evaluator is demonstrably stale, obtain the required review, record the assertion delta and rebaseline the affected comparisons. |
| B4 | Review and reconcile / Docs + Fullstack + Coordinator / M | After A2, B1–B3 and D1, reconcile all eight checks, preserving distinctions between historical pass, candidate verification, independent acceptance and incident closure. Link evidence or a named open condition to each row. |

Independent read-only baseline comparison and evaluator preparation may proceed while the owner boundary is pending. Keep blocked runtime rows open. [B1 reconciliation][b1] · [A1–E2 crosswalk][crosswalk] · [Governance][governance]

### 3. Verify the functional candidate

| Task | Mode, lead, effort | Work and acceptance |
| --- | --- | --- |
| C0 | Verify and narrowly repair confirmed gaps / Fullstack / M | Trace `runs.advisor-analysis`, Cockpit and AdvisorRail, and the revision prop to the server fingerprint. Use `AdvisorAnalysisRouteTest`, `AdvisorRevisionTest`, and the focused browser spec after B2. Verify disabled/404, enabled 200 with truthful fallback, stable 503, stale-revision rejection and preservation of the deterministic Next Decision path. Use controlled fixtures without live inference. |
| C1 | Verify / Infrastructure / S | Inspect both NativePHP Windows workflows and the existing NumPy/Pillow setup. Verify the backdrop tool and `bash tools/gates.sh --fast` under the approved host and record the candidate-bound gate result where workflow execution is authorized. Retain verifier thresholds and check the actual installer and acceptance job dispositions separately. |
| C2 | Verify and narrowly repair confirmed gaps / Frontend + UX / L | Use a fresh bundle and B2. Verify error summary, IME-safe submission, deferred Cockpit, keyboard/focus, target sizes, overflow, print, forced colours, reduced motion and persistence. Cover 1280/768/390/320 and every theme shipped on the selected candidate. Check the approved accent set, sparse preference saves and same-turn revision behavior. Use the focused history and KI-175/KI-176 evidence to scope regressions without reopening approved layouts. |
| C3 | Verify and narrowly repair confirmed gaps / Backend + Frontend / M | After B1–B3, use `CockpitRosterTest` and `TeamEditTest` and the isolated roster workflow. Prove create/edit/delete/reload, up to 20 members, one ACE per distance, manual Team Rank independence, five sourced slots and four independent preseason outcomes. Verify Rice Shower placement, effective-turn Skill Points, acquisition bounds, and retention of Trainer edits on controlled re-seed. Keep unknown historical events unrecorded. |
| C4 | Conditional operation / owner + Fullstack / S after authority | After C0 and B1, record the approved off-state disposition. If separately authorized and applicable, verify the current run 48 identity and read-only HTTP and UI outcome, with provenance and truthful fallback. A 404 alone does not establish the reason. Provider use requires its own authorization. |
| C5 | Verify / Frontend + Research / M | After B2, C0, C2 and C3, run the approved Trackblazer W-1/W-2 walkthrough and Grand Concert to URA control as applicable. Verify sourced goals, finale and absence states with private fixtures. Carry the ratified S18-E1 source disposition and leave KI-15 open for evidence. |

C1 preparation and permitted source checks can proceed during containment work. If a reproduced defect requires a scoped fix, bind the focused recheck and revised full gates to the successor. [December status §§2–3][status] · [ADR index][adrs] · [Issue disposition][ki]

### 4. Qualify the same frozen candidate

| Task | Mode, lead, effort | Work and acceptance |
| --- | --- | --- |
| D2 | Execute / QA / M | After D1, C3 and C5, run `php artisan test --compact` under approved isolation. Record the actual counts and exit status, explain or obtain disposition for skips and warnings, and retain the full output. The earlier convergence run's one reported failure still counts despite its exit 0. |
| D3 | Execute / Frontend + QA / L | After B2, D1 and required functional checks, run `npm run test:browser` with `PLAYWRIGHT_PORT` and `PLAYWRIGHT_SCRATCH_DB` set explicitly. Use a fresh bundle on the exact D2 candidate, serial private harness and existing contention rules. Capture Playwright reports and classify every failure, including harness refusals and fixture issues. |
| D4 | Execute / Infrastructure + QA / M | Use a separately authorized disposable context and the selected lockfiles. Run the repository's clean `composer setup` procedure against new scratch SQLite with fresh package installation and Vite output. Record migration/seed, stable catalogue and rendered card when the artwork mirror is empty and when the matching approved local asset is available. Copying an existing vendor tree supplies narrower evidence. |
| D5 | Review and execute / Fullstack + QA / L | Resolve the measured failing production Composer audit through approved minimal dependency adoption. Recheck the adopted lock with `composer audit --locked --no-dev` and `npm audit --omit=dev`. Run the registered release and quality checks, including scoped Pint, PHPStan level 6, `npm run typecheck`, `npm run lint:ui`, fresh build, DesignTokens/contrast, citation ratchet, issue register, lore rulings and applicable performance and migration gates. Reconcile `QWEN.md`, `VERSION.md`, `CHANGELOG.md` and ADR signatures/index with the settled tree. Record governance-approved exceptions with their scope and owner receipt. Record all seven release conditions and C-1 to C-9. |

Begin source review and the dependency proposal early. If the selected lock, source, build inputs or evaluator changes, record the new identity and rerun affected checks before sign-off. Allow enough quiet-host time for both complete suites. Historical c4 runs, focused convergence checks and the audit-only alternate lock establish their own results. [Release bar][release] · [Governance][governance] · [Convergence preflight][preflight]

### 5. Qualify Windows packaging and obtain the release decision

| Task | Mode, lead, effort | Work and acceptance |
| --- | --- | --- |
| E1 | Owner-gated execution / Infrastructure + QA / L | Confirm the owner’s package/tag order and accepted disposable Windows context. Resolve E1-ART-01 within approved artwork scope and carry forward the APP_KEY provenance and shared-key limitation for disposition. Use the approved NativePHP build and `tests/browser/nativephp-packaged.spec.ts` for the real installer and executable. Keep source tree, overlay, evaluator and artifact checksum separate in the receipt. Verify actual installation, launch, HTTP readiness, preference save/read-back, restart, containment and cleanup, with signature information and independent review. A replacement artifact needs new receipts. |
| E2 | Owner decision / owner + Fullstack / S after evidence | Present exact candidate and B4/D2–D5 results plus E1 in the approved sequence. Record independent acceptance, retained findings, rollback inputs and release artifact provenance. Obtain the O4/Hold #234 disposition before advancement and explicit authority for tag, push and publication. Verify resulting refs and delivery only after authorized execution. |

For a failed gate, keep the current accepted state and all candidate/evaluator artifacts. Before any authorized rollback, record the pre-change source/lock identity, artifact checksums, rollback scope, and accountable owner. Recover by selecting or reconstructing a preserved approved candidate in its authorized workspace. Keep shared checkout history and the genuine database outside that operation. [E1 final evidence][e1] · [Canonical release roadmap][release]

## Handoff and completion

Record the roadmap IDs and master slice IDs, outcome, exact commit/tree or artifact digest, candidate status, evaluator identity and command, tool/fixture/environment pins, result totals, links to outputs and the independent acceptance receipt. Use verified, failed, blocked, not run or not applicable with a reason. Record implementation, verification, integration, acceptance and publication as distinct outcomes. Write the execution SITREP once authorized work has actually produced evidence, and reconcile the master roadmap's acceptance section through its owner. The master slice field covers only release-related work mapped by this plan. [Master roadmap][master]

[dated]: ../roadmap/V3-RELEASE-ROADMAP-2026-12-05.md
[release]: ../roadmap/V3-RELEASE-ROADMAP.md
[master]: ../roadmap/MASTER-IMPLEMENTATION-ROADMAP-2026-11-18.md
[status]: ../../project-status_051226.md
[original]: ../../project-status.md
[crosswalk]: ../TRAINERDESK_REMAINING_WORK_ROADMAP_2026-11-26.md
[governance]: ../research-scratch/GOVERNANCE.md
[adrs]: ../adr/README.md
[application]: ../../.scratch-uma/converge-20261204/APPLICATION-RECEIPT.md
[preflight]: ../../.scratch-uma/converge-20261204/A1-preflight-receipt.md
[convergence]: ../../.scratch-uma/converge-20261204/CONVERGENCE-FINDING.md
[b1]: ../../.scratch-uma/recovery-20261203/B1-EIGHT-CASE-RECONCILIATION.md
[ki]: ../../.scratch-uma/converge-20261204/KI-175-KI-176-DISPOSITION.md
[e1]: ../../.scratch-uma/e1-implementation-20261203/build-evidence/E1-FINAL-EVIDENCE-RECONCILIATION.md


### 14 December 2026 — Decision 4 contract amendment and Decision 5 Check #8 disposition

**Append-only reconciliation, not a new queue or roadmap.** This dated supersession governs only conflicting earlier qualification-plan wording.

Trainer Desk v3.0.0 does not support destructive maintenance of the canonical database. Canonical destructive commands remain refused. Qualification covers safe migrations, normal application persistence, backup, offline recovery and refusal controls on forbidden targets.

This supersedes earlier qualification-plan wording requiring a legitimate operator path or canonical destructive-maintenance capability. Capability removal follows explicit contract authorization; no escape hatch, environment bypass, or hidden grant is introduced. Safe migrations remain under `database/migrations/*`; normal persistence remains application database/write paths; backup remains `app/Actions/BackupDatabase.php`; offline recovery remains the A2 evidence/recovery process. Check #8 is separate and unaffected.

**Check #8:** attributable evidence for `0ab21812` is unavailable after the completed recoverability investigation; reconstruction uncertainty is accepted; the incident record, investigation, and available evidence are preserved. The only closed requirement is recovery of the unavailable historical evidence. This does **not** satisfy any B1 matrix row, waive operational containment, or close any underlying safety defect. No reconstruction from anonymous unreachable objects was attempted or will be attempted.

**Unity Cup requirement boundary:** C3/C3-uc records establish source-level roster/preseason test coverage, not an approved requirement for Unity Cup balances or payout-write. Absent coverage is not authority to build functionality.
