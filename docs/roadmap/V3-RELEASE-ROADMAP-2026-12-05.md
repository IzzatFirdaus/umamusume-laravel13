# Trainer Desk v3.0.0 release roadmap

**Status basis:** 5 December 2026 (MYT) · **Release:** Unqualified

Deliver a release-qualified, local-only Trainer Desk v3.0.0 for the Global English release, with SQLite, evidence-backed career records, an optional read-only Advisor, accessible appearance settings, and a qualified Windows package. This dated roadmap sequences the remaining verification and release work under the existing v3 release roadmap and master slice register. Its A1–E2 identifiers follow the 26 November remaining-work roadmap and the 5 December status. [December status][status] · [Master roadmap][master] · [Release bar][release] · [A1–E2 crosswalk][crosswalk]

## Starting point

Local master was `8e52247f` at tree `420746babcd1b34bd54ae82522b604bfee8f5153`. The 56-path recovery patch was applied in the designated convergence checkout. The 5 December receipt identifies the effective tree as `127431b854c74e61b873e6f223cdc86a543f6682`. Treat this as the starting observation and remeasure before it becomes the frozen candidate. Fullstack owns integration, and the owner designated the existing Hermes release session as the sole writer of that checkout. The execution plan is [PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md][plan]. [December status §1][status] · [Application receipt][application]

Convergence reported 98 focused PHP passes and 17 focused browser passes, plus typecheck, build and PHPStan passing. Its broad PHP run had one failure despite exit 0. The scoped seeder rerun passed after correction, and no full pass after the final test corrections is recorded. The formal B1 matrix remains 0/8. A candidate-wide browser pass, clean installation, adopted-lock audits, packaged acceptance and release authority remain outstanding. [December status §2][status] · [Application receipt][application]

## Sequence and acceptance

High priority denotes mandatory release work. C4 depends on separate operational authority and can remain outside the critical path when the owner records the approved off-state disposition. Dependencies below govern candidate acceptance. Read-only inventory, source comparison, evaluator preparation and incident documentation can proceed in parallel within their existing scope.

| ID | 5 December status | Lead / dependencies | Exit evidence |
| --- | --- | --- | --- |
| A1 | Partial | Fullstack + Coordinator / first | Frozen effective candidate, owned file-level disposition of preserved variants, and candidate/base/cached-remote identities. |
| A2 | Partial | Backend + Fullstack / A1 | Task #12 reset-recovery equivalence proven or specific residual assigned. Record the separate Check #8 incident and its owner disposition. |
| B1 | Blocked, 0/8 | Infrastructure + Backend / A1, A2, existing owner boundary | Independent containment receipt and all eight formal positive and negative launcher/identity results on disposable fixtures. |
| B2 | Partial | Frontend + Infrastructure / A1, B1, fresh build | Positive session-private browser run and negative identity/target cases fail before mutation. |
| B3 | Historical pass | Backend + QA / A1, B1 | Candidate-bound Check #6 fixture-classification and catalogue/provenance results. |
| B4 | Partial | Docs + Fullstack + Coordinator / A2, B1–B3, D1 | Eight-check report with evidence and signed incident disposition where required. |
| C0 | Partial | Fullstack / A1, B1 for execution | Exact candidate proves route, mounted panel, disabled, enabled/fallback/error and revision parity states. |
| C1 | Progress recorded | Infrastructure / A1 | Windows fast-gate prerequisites and actual gate results attributable to the candidate. |
| C2 | Partial | Frontend + UX / A1, B2, fresh build | Career and appearance flows meet approved rendered, accessibility and persistence matrices. |
| C3 | Partial | Backend + Frontend / B1–B3 | Unity Cup roster, Team Rank, five slots and preseason data survive save/reload under approved contracts. |
| C4 | Owner-gated | Fullstack + owner / A1, B1, C0 | Approved off-state disposition, or separately authorized read-only run 48 observation with request state and provenance. |
| C5 | Source ratified, rendered pending | Frontend + Research / B2, C0, C2, C3 | Trackblazer W-1/W-2 rendered receipts and the recorded Grand Concert/URA control disposition. |
| GM1 | Scoped, not implemented | Backend + Frontend + Docs / C0, C2, C3 and the ADR-0009 extension | Future delivery requires a config matrix entry under `config('scenarios.scenarios')`, scenario caps, cockpit panel and scenario screen surfaces, plus separately verified and promoted race-slot rows. Trainer Desk currently exposes no Grandmasters scenario through config, caps, slot seeding, cockpit UI, scenario selection or matching. Skill Evolution remains a separately assessed bounded read-only scope target. Memory Markers stays outside v3.0.0. |
| D1 | Partial | Fullstack + QA / A1, B1–B3 | Attributable classification of inherited and successor failures with reproductions and scoped dispositions. |
| D2 | Open | QA / D1, C3, C5, frozen tree | Full Pest passes under the governance threshold. Report failures, skips, warnings, assertions and invocation status. |
| D3 | Open | Frontend + QA / B2, C2–C5 as applicable, D1, same candidate as D2 | Complete Playwright checkpoint with isolated port and DB, fresh bundle and classified outcomes. |
| D4 | Partial | Infrastructure + QA / B1, C1 for final gate | Scratch fresh install from selected lockfiles, migrate/seed and rendered card with mirror missing and present. |
| D5 | Blocked at measured lock | Fullstack + QA / C1, B4, D2–D4 | Exact-candidate quality receipt, dependency audit, scope/CVE disposition, version and changelog consistency. |
| E1 | Blocked | Infrastructure + QA / C1, D4, D5, approved package sequence and boundary | Identified Windows artifact and actual packaged install, launch, persistence, restart and cleanup evidence in approved disposable context. |
| E2 | Owner-gated | Owner + Fullstack / B4, D2–D5, E1 in owner-approved sequence | Exact release commit, accepted gate record, and explicit disposition of integration, tag and publication. |

A1 and A2 establish the source baseline. The independently accepted B1 boundary unlocks B2, B3 and the gated functional verification. D1 and focused functional evidence inform the full PHP and browser checkpoints. Clean installation and the quality gate precede the qualified package. Reconcile the seven release conditions before the owner decision. The release bar also requires approval of the named package and tag sequence. [A1–E2 crosswalk][crosswalk] · [Release bar][release] · [Governance][governance]

## Dated amendments

### 11 December 2026 — Grandmasters enters v3.0.0 scope

Grandmasters: Legacies Immortal is scoped into v3.0.0 as the fifth permanent `[Global]` Career scenario target, beside Unity Cup, Trackblazer and Grand Concert/URA. This is release-scope planning, not delivery evidence. Trainer Desk currently does not expose Grandmasters through scenario config, caps, slot seeding, cockpit UI, scenario selection or matching. Trainer Desk has not released, so no shipped-scope deferral applies. This amendment adds row GM1 above. A1–E2 ordering, dependencies and acceptance wording stay unchanged.

- Requirement source: [Grandmasters plan][grandmasters-plan].
- Descriptive proposal, not execution authority: [Grandmasters proposal][grandmasters-proposal].
- The Grandmasters seeding approach is ruled under the ADR-0009 extension (2026-12-12, `56b65710`): reuse `source_key` without a new migration (1a), extend the committed-export/`ScenarioSlotSeeder` path (2b), and keep `tier` nullable and source-derived from `gradeName` (3a). The ruling does not itself promote export rows or guide-reported mechanics. Grandmasters slot rows remain unavailable in Trainer Desk until separately verified and implemented.
- Skill Evolution is assessed independently and included in v3.0.0 as a bounded read-only display slice.
- Memory Markers is assessed independently and excluded from v3.0.0; it stays a post-v3.0.0 candidate.

> **Correction — 2026-12-14 (owner ruling).** The v3.0.0 scope remains unchanged. **Grandmasters and Skill Evolution are deferred. Memory Markers remains excluded.**
> The release-scope planning above is **superseded** and retained only as planning history. No owner directive authorised the original scope language.

## Qualification queue — 12 December 2026

**Status:** Release **NOT QUALIFIED**. No frozen candidate.
**Authority:** The single current execution queue — owner, next action and dependency per slice, GM1 included — is the **Category 3 table** below. Categories 1, 2 and 4 record qualification state for accepted, integrated and passing work; they carry no next action and are not queues. The **Requirement Progress** table and the allocation blocks in `project-status.md` are the execution-evidence ledger for the same slice IDs and must move with this queue, never independently. §9 remains the planning crosswalk; no dated queue file is maintained and no second queue exists.
**Measured basis (2026-12-12, re-measured after `e8716dc9`):** local `master` `e8716dc9…` / tree `da69424a…`; `origin/master` `70d44337…`; 15 ahead / 0 behind. The primary checkout sits on `feat/payload-panel-gate-20261212`, which resolves to the same commit as `master` (`git rev-list --left-right --count master...HEAD` = 0/0); branch name and queue identity are not interchangeable. Preflight latency **FAILED** at 3417 ms against the retained 500 ms ceiling. Containment: **Model B selected**; the restricted-token pilot is recorded **infeasible under the measured owner identity**; operational containment remains **OPEN (0/8), unproven**. The existing full-suite run is **unattributable**; an attributable run against `98595d73` is in progress. No rendered or browser verification. No frozen candidate.

**Publication location (measured 2026-12-12; GitHub reconciliation plus local ancestry):** remote master still resolves to `70d44337659e0f27e5fe66bf9e26121c20221dc6`; GitHub reports 58 remote branches resolving 53 distinct tips; **none** of the fifteen commits `18889bbb` through `e8716dc9` resolves on GitHub. Local ancestry against the same remote master tip confirms those fifteen are not ancestors of it. The remote tree still shows the old SkillsPlanner pricing behaviour, no N3.27 frontend consumer, earlier Unity Cup tests, earlier CSS values and superseded Grandmasters documentation — consistent with all fifteen being local-only. That consistency is recorded as evidence, not as proof of equivalence. Local remote-tracking refs number 2, so the 58-branch/53-tip figure is reconciliation evidence and not a local measurement.

Absence from GitHub is **not** evidence of missing work. Every local-only commit is present locally and remains accepted or integrated work at its recorded level. No push, tag, merge of remote branches or visibility change was performed.

Each work item appears in **exactly one** category. Accepted sub-deliverables (`C2-eval`, `C2-css`, `C3-be`, `C3-fe`, `C3-uc`) are separate rows in Category 1; the `C2` and `C3` rows in Category 3 are the remaining whole-slice work. No slice ID appears twice.
1. **Accepted implementation** — independently accepted, committed on local master. Acceptance is not publication; see the Location column.
2. **Committed integration** — committed, not release-qualified. Publication status is a separate column, not a category.
3. **Candidate convergence** — work that would form a frozen candidate, if one existed.
4. **Release qualification** — gates pass. None currently pass.

**Counts (12 December 2026):** 5 accepted implementation · 6 committed integration · 23 candidate convergence · 0 release qualification.
**Publication location (12 December 2026):** of 11 committed-integration records, **2 published on GitHub** and **9 committed locally but unpublished**; each names its remote ref or its local commit. One uncommitted bootstrap dependency set is recorded separately. No candidate-convergence row carries a commit.

**Reasoning error recorded 2026-12-12 (publication):** "accepted" and "on master" were read as "published". A commit absent from every remote ref is still committed work; conversely, remote behaviour showing earlier values is evidence that the newer commits are unpublished, not evidence that they are missing or unaccepted. Location must be stated per record, never inferred from the local branch name.

**Reasoning error recorded 2026-12-12:** a suite result is evidence only for the tree it actually ran on; a run that cannot be bound to a commit is not candidate evidence, and an in-progress attributable run is not a result. A selected containment model is a decision, not a containment receipt; a pilot that cannot run under the measured owner identity does not demonstrate containment.

### Category 1 — Accepted implementation (independently accepted, committed on local master) — all unpublished

Do not reopen without contrary evidence.

| ID | Slice / deliverable | Commit | Location | Owner | Next action | Dependency |
|---|---|---|---|---|---|---|
| C2-eval | Lint evaluator + test + baseline | `73a2269d` | Committed locally, not published — unreachable from remote master `70d44337`; resolves on no GitHub branch | Frontend | none — accepted | none |
| C2-css | CSS geometry substitutions (source) | `fad67ee8` | Committed locally, not published — unreachable from remote master `70d44337`; resolves on no GitHub branch | Frontend | none — accepted | none |
| C3-be | Acquisition budget-refusal (unknown cost) | `e473ac51` | Committed locally, not published — unreachable from remote master `70d44337`; resolves on no GitHub branch | Backend | none — accepted | none |
| C3-fe | SkillsPlanner client pricing fix (source) | `e64f0a15` | Committed locally, not published — unreachable from remote master `70d44337`; resolves on no GitHub branch | Frontend | source-accepted only — **does not close C3**; C3 stays OPEN / NOT SATISFIED (Category 3) | independent whole-C3 acceptance; rendered/browser; Gate #294 |
| C3-uc | Unity Cup roster/preseason test coverage (two feature tests only) | `e8baeb44` | Committed locally, not published — unreachable from remote master `70d44337`; resolves on no GitHub branch | Backend | none — accepted; no rendered or browser claim | none |

"Accepted" here is source-level acceptance for these specific changes. It is not whole-C3 acceptance, not rendered acceptance, and not release qualification. All five accepted commits are also **not published**: acceptance and publication are independent axes, and GitHub showing earlier behaviour is consistent with that.

### Category 2 — Committed integration (committed, not release-qualified)

`infra` is split into `infra-pub` and `infra-local` so every row carries exactly one location.

| ID | Slice / deliverable | Commit(s) | Location | Owner | Next action | Dependency |
|---|---|---|---|---|---|---|
| C0 | Advisor vertical slice (implementation) | `94310152` | Published on GitHub — ancestor of `origin/master` `70d44337` | Fullstack | Post material C0 receipt; verify on settled candidate when allowed | release gates |
| docs-int | Documentation integration — reference revision, Grandmasters scenario reconciliation, v3.0.0 planning artefacts | `5df7b68c` (13 paths; confirmed ancestor of `98595d73`) | Committed locally, not published — unreachable from remote master `70d44337` | Docs | none — integrated; do not freeze or publish | none for the docs; release gates for qualification |
| adr-0009 | Grandmasters slot-seeding ruling (Options 1a/2b/3a) | `56b65710` | Committed locally, not published — unreachable from remote master `70d44337` | Docs + Backend | none — ruling recorded; seeding stays owner-gated | owner seeding decision; GM1 |
| N3.27 | BuildTarget persistent review warning (render) | `98595d73`, stable patch-id `b1deb583…` | Committed locally, not published — unreachable from remote master `70d44337` | Frontend | none — integrated; rendered check belongs to C2/B2 | rendered/browser verification; Gate #294 |
| infra-pub | Docs/preflight corrections already on the remote tip | `70d44337`, `777ecb00`, `6389cc35`, `6f39faad` | Published on GitHub — `70d44337` is the tip of `origin/master`; the other three are its ancestors | Docs/Infra | Keep; do not claim qualification | none for the docs; release gates for qualification |
| infra-local | Docs/MCP/Boost corrections not published | `18889bbb`, `25c00ca7`, `91a05148` | Committed locally, not published — unreachable from remote master `70d44337` | Docs/Infra | Keep; do not claim qualification | none for the docs; release gates for qualification |

**Uncommitted worktree and scratch evidence (measured 2026-12-12, main worktree):**

- Bootstrap dependency, uncommitted: `.tooling/scripts/bootstrap-host.mjs`, `.tooling/host-targets.json`, `.gitignore` (modified, no commit).
- Untracked audit and scratch documents: `docs/audits/2026-12-09-agent-environment-audit/`, `docs/audits/N3.32-UX-ACCEPTANCE-FINDINGS.md`, `docs/design-research/SCENARIO-SLOT-SEEDING-CONTRACTS.md`, `tests/Feature/ListItemParentageTest.php`, `storage/lore-scope.txt`.
- Ignored SkillsPlanner working evidence: `.scratch-uma/SKILLSPLANNER-ACQUISITION-GAP-ANALYSIS-2026-12-09.md`.
- Scratch worktrees holding unmerged or duplicate work, no commit on `master`: `.worktrees/frontend` (`8c5edab9`), `.worktrees/fullstack` (`39899682`), `.worktrees/backend` (`a17fecd0`), `.worktrees/skillsplanner-20261210` (`fad67ee8`), `.worktrees/geometry-token-align-20261211` and `.worktrees/fe-acceptance-20261211` (both `91a05148`), `.scratch-uma/suite-98595d73-wt` (`98595d73`).

- Duplicate Grandmasters work, uncommitted, in four worktrees: `.worktrees/fix-scenario-facility-fallback-20261212`, `.worktrees/verify-atomic-20261212`, `.worktrees/verify-atomic-b-20261212` and `.worktrees/grandmasters-scenario-journey-20261212` each modify `config/scenarios.php` (and two of them the same two feature tests) although the entry is already committed as `e8716dc9`; the journey worktree also holds untracked `tests/Feature/GrandmastersScenarioConfigTest.php` and a `vendor-junction/` directory. Reconcile and drop; do not integrate a second copy.

These are evidence of work in progress, not integration records; they add no commit and change no count above.

### Category 3 — Candidate convergence (work would form frozen candidate, if one existed)

| ID | Slice | Owner | Next action | Dependency |
|---|---|---|---|---|
| A1 | Candidate/ownership baseline (MEASURED, no freeze) | Main + Coordinator | Refresh [path comparison](../audits/2026-12-16-continuation/convergence.tsv) against selected tips, combine test dispatchers manually and preserve PRs #30 and #31 | Main selects candidate after ownership reconciliation. Containment and qualification remain open |
| A2 | Destructive-reset recovery + Docs merge incident (BLOCKED) | Fullstack + Backend + Docs | Obtain owner-approved bounded offline comparison; no repeat live probe | owner-gated offline preservation; Hold #234 |
| B1 | P0 database safety / containment (BLOCKED, 0/8; **Model B selected**, operational containment OPEN) | Backend + Fullstack | Operationalise Model B; preserve patch; independent source review; owner write authority before commit | gate #294, Hold #234, no live DB; restricted-token pilot infeasible under measured owner identity |
| B2 | Private browser identity (BLOCKED) | Frontend + Fullstack | Provision isolated runtime after owner authorisation | no disposable runtime; owner release |
| B3 | Check6 fixture classification (limited historical) | Backend + Docs | Fold into release run only when gates reopen | no new contradictory evidence |
| B4 | Eight-check closeout (IN PROGRESS) | Docs + Coordinator + Fullstack | Update table only after dependent gates close | B1/B2, owner gates, incident OPEN |
| C1 | Windows verifier / NativePHP env (ATTEMPTED) | Fullstack + Infrastructure | Request owner-approved CI rerun; preserve static correction | gate #294; owner packaging scope |
| C2 | UI acceptance (PARTIAL, isolated) | Frontend + UX + Fullstack | [Scoped follow-up](../sitrep/sitrep-2026-12-16-frontend-continuation.md). Verify stale card recovery, CSV mapping and comparison copy. Retain forced-color manual checks and repeat full matrix on B2 | Gate #294, B1/B2, no frozen candidate or integrated acceptance |
| C3 | **SkillsPlanner acquisition-pricing parity + Unity Cup — OPEN / NOT SATISFIED (blocking)** | Frontend — sole implementation owner for the remaining C3 work (Main integrates, Audit reviews independently, Coordinator routes only). Backend corrected: may supply source evidence, name backend defect, or produce gap assessment; must not implement C3-be, C3-fe or C3-uc. | Frontend drops duplicates; Audit reviews remaining whole-C3 acceptance; Main does not freeze/publish | Frontend duplicate reconciliation; candidate-based integration path unresolved; independent C3 acceptance pending; Gate #294 |
| C4 | ADR-0038 Advisor/provider behaviour (DEFERRED) | Fullstack + owner | No action until explicit ruling | owner gate |
| C5 | Source-gated scenario work (BLOCKED) | Frontend + Backend + Research | Keep gates closed; reopen only on new source evidence | insufficient source evidence |
| D1 | Failure-cluster triage (IN PROGRESS) | Fullstack | Preserve artifacts; rerun only on settled candidate | B1 safe target; no concurrent writers |
| D2 | Full Pest (IN PROGRESS — attributable run pending) | Fullstack | Bind the run to `98595d73`; the existing full-suite result is unattributable and must not be cited | B1/B3/D1 |
| D3 | Full Playwright (NOT RUN) | Frontend + Fullstack | Do not run until isolated runtime and owner release | runtime gate; B2/C2 |
| D4 | Clean install (NOT STARTED) | Fullstack | Queue only after C1 and B1 | C1/lockfile |
| D5 | Whole-release quality gates (NOT STARTED) | Fullstack + Docs | Build matrix only after predecessors close | D1–D4, D2/D3 |
| E1 | NativePHP packaged executable (BLOCKED) | Fullstack + owner | Request owner-approved disposable build | gate #294; owner packaging authorisation |
| E2 | Release/tag/push (DEFERRED) | Owner + Fullstack | No action until owner ruling | owner gate; all release blockers |
| F1 | Later 1.0 API maturity (DEFERRED) | Owner + Fullstack + Docs | Keep deferred | separate scheduling |
| F2 | Individual gated decisions (IN PROGRESS) | Owner + relevant Expert | Present bounded decisions without bundle waiver | owner availability |
| F3 | Optional future scope (DEFERRED) | Owner | No action | owner gate |
| KI-169 | `canChangeScenario()` defect identity (IMPLEMENTED, D1-owned) | Fullstack | Triage under D1; do not close on C0 integration | B1 safe target; no concurrent writers |
| GM1 | Grandmasters scenario entry + matching matrix pins (IMPLEMENTED, unpublished; `e8716dc9` with `77b343e4`, `f58b5070`, `f1d465ee`) | Backend (proposed — Bunny dispatches, not self-dispatched) | One owner reconciles the four duplicate `config/scenarios.php` worktrees; no second implementation; no rendered claim | owner slot-seeding ruling; C3; Gate #294 |

**C3 — SkillsPlanner row (OPEN / NOT SATISFIED; blocking).** Quoted defect: "Candidate `resources/js/pages/Career/SkillsPlanner.vue` converts an unknown row price from `null` to `0`, while candidate server code preserves nullable cost. Selected-plan totals can therefore represent an unpriced row as free."
- Current measured source basis: local `master` HEAD `e8716dc9b0b3ec5435f716dad24e72d23f4bb909`, tree `da69424ac808123e7bde48135317d8d7d5b92ffb`; primary worktree branch `feat/payload-panel-gate-20261212` resolves to the same commit. No frozen candidate exists.
- Accepted implementation ancestry on local `master`: `e473ac511d59d469033df0cf78e2573ba7ff1a08` (backend budget refusal), `e64f0a154adc886c3feb9caf4e2c093e9b1a1284` (frontend pricing), `e8baeb4431c59f02c7689bbf03f10f5886132d9a` (Unity Cup coverage).
- Direct source anchors: `RunSkillInventory::budgetRefusal()` at `app/Services/Career/RunSkillInventory.php:201`; backend acquisition refusal calls at `app/Http/Controllers/TrainingRunController.php:1272` and `:1356-1371`; unpriced whole-plan quote state at `app/Http/Controllers/Career/SkillsPlannerController.php:321-386`; client whole-plan/null handling at `resources/js/pages/Career/SkillsPlanner.vue:194-211`; null/unpriced rendering at `resources/js/pages/Career/SkillsPlanner.vue:547-564`.
- Current local `master` source sizes, measured separately as physical bytes and nonblank characters:

  | Source | Physical bytes | Nonblank characters |
  | --- | ---: | ---: |
  | `app/Services/Career/RunSkillInventory.php` | 10780 | 7622 |
  | `app/Http/Controllers/Career/SkillsPlannerController.php` | 37178 | 25839 |
  | `resources/js/pages/Career/SkillsPlanner.vue` | 59355 | 38665 |
  | `tests/Feature/CareerSkillsPlannerTest.php` | 43327 | 31723 |
  | `tests/Feature/SkillSpendCoverageTest.php` | 9564 | 7146 |
  | `tests/Feature/RunSkillInventoryTest.php` | 10782 | 8746 |

- These anchors and source-size measurements establish source-level integration only. They are not independent whole-C3 acceptance, runtime or rendered evidence, or release qualification. No operational database verification ran; Gate #294 and B1 containment `0/8` remain blocking; v3.0.0 remains **NOT QUALIFIED**.
- Historical disposition: the 2026-12-09 "Zero code gaps remain" conclusion is **SUPERSEDED**. Current source integration is present, but whole SkillsPlanner acceptance remains **NOT SATISFIED**.
- Remaining: Frontend producer test receipt; independent whole-C3 acceptance; rendered/browser verification; Gate #294.
- Detailed working evidence: `.scratch-uma/SKILLSPLANNER-ACQUISITION-GAP-ANALYSIS-2026-12-09.md` (ignored local file, not current-status authority).
- **Reasoning error recorded 2026-12-11:** source inspection plus a user-reported run is not verification. Source presence and reported results are not behavioural evidence; only executed tests count; feature-test level is not rendered or browser acceptance. Also: "Props are consumed and no TODOs exist" proves consumption/completeness markers, not arithmetic parity; server whole-plan quotation and client row/total behaviour are distinct claims.

**Reasoning error recorded 2026-12-12 (ownership duplication).** Three deliverables were built twice in different worktrees tonight: the `config/scenarios.php` Grandmasters entry (edited in `.worktrees/fix-scenario-facility-fallback-20261212`, `.worktrees/verify-atomic-20261212`, `.worktrees/verify-atomic-b-20261212` and `.worktrees/grandmasters-scenario-journey-20261212` while the same entry was already committed as `e8716dc9`), the scenario feature test (`tests/Feature/GrandmastersScenarioConfigTest.php`, untracked in the primary checkout and in the journey worktree), and the matrix pins (`tests/browser/browser-isolation-contract.spec.ts`, modified in the primary checkout). Cause: an assignment was proposed and dispatched before resolving whether the path already had an owner and whether the work already existed at HEAD. Rule: a proposal names exactly one owner and one path, and checks `git worktree list` plus that path's status before dispatch; a second worktree touching an owned path is evidence to reconcile, never a parallel implementation.

**GM1 (re-measured 2026-12-12).** The Grandmasters config entry and matrix pins now exist as committed work `e8716dc9` on local `master` (unpublished), so the earlier "no implementation commit exists" statement is superseded. It is implemented, not qualified: no rendered or browser evidence, and no owner slot-seeding decision. The Category 3 count is therefore 23 including GM1.

### Category 4 — Release qualification (gates, none currently pass)

None. No slice reaches this category.

One-line condition that becomes true for any slice only when it reaches Category 4:

> **This slice is release-qualified: on one frozen candidate SHA/tree, preflight ≤ 500 ms, containment 8/8 independently accepted, full Pest and Playwright green, all §10 gates pass, and independent release acceptance is recorded.**

Currently false for every slice: preflight FAILED (3417 ms vs 500 ms), containment 0/8 unproven, no rendered/browser verification, no frozen candidate, release NOT QUALIFIED.

## Owner gates and scope

| Gate | Required disposition |
| --- | --- |
| Hold #234, gate #294, P0 and S1 | Preserve existing restrictions. Use authorized in-memory checks within scope. File-backed, browser, clean-install and packaged checks require independently accepted containment and applicable authority. The genuine Trainer database stays outside this work. |
| Dependency adoption | Evaluate the smallest compatible update on the selected lineage and obtain the applicable approval. The audit-only alternate lock is evidence for an option. Validate the adopted lock and rerun affected gates. |
| Appearance, scenario and optional operation | Use approved appearance and career contracts. Defer new Preferences layout, artwork adoption decisions and optional live provider activity to their recorded scope. Preserve Trackblazer ratification, keep KI-15 in research and retain the Grand Concert and Happy Meek evidence limits. |
| Windows package | Keep the historical unsigned installer, E1-ART-01 Dawn asset defect, source-review scope of E1-EVAL-01, and the shared-by-build key limitation visible. The owner controls the disposable context, artifact, build and tag sequence. |
| Integration and publication | Obtain the exact-candidate O4/Hold #234 decision and distinct tag and publication authority. Preserve the original source, staged and working copies, stashes and candidate evidence. |

F1, the 1.0.0 specification/API gate, follows v3 or a separate owner schedule. F2 decision packets retain their individual gates. F3 optional work stays outside v3. Existing accepted functionality and the N7.1 ruling carry forward. N7.2–22 remain individually gated. [Product continuity][status] · [Release bar][release]

[status]: ../../project-status_051226.md
[master]: MASTER-IMPLEMENTATION-ROADMAP-2026-11-18.md
[release]: V3-RELEASE-ROADMAP.md
[crosswalk]: ../TRAINERDESK_REMAINING_WORK_ROADMAP_2026-11-26.md
[application]: ../../.scratch-uma/converge-20261204/APPLICATION-RECEIPT.md
[governance]: ../research-scratch/GOVERNANCE.md
[plan]: ../plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md
[grandmasters-plan]: ../plan/PLAN-V3-0-0-GRANDMASTERS-SKILL-EVOLUTION-MEMORY-MARKERS-2026-12-11.md
[grandmasters-proposal]: ../proposals/V3-0-0-Grandmasters-Skill-Evolution-Memory-Markers-plan.md


### 14 December 2026 — Decision 4: canonical-database maintenance contract amendment

**Append-only reconciliation, not a new queue or roadmap.** This dated supersession governs only conflicting earlier release-qualification or queue wording.

> Trainer Desk v3.0.0 does not support destructive maintenance of the canonical database. Canonical destructive commands remain refused. Qualification covers safe migrations, normal application persistence, backup, offline recovery and refusal controls on forbidden targets.

This supersedes earlier wording that required a legitimate operator path, canonical destructive-maintenance capability, or acceptance of an environment-based override. It does not remove refusal controls, migrations, normal persistence, backup, recovery, or Check #8. Capability removal follows explicit contract authorization. No escape hatch, environment bypass, or hidden grant is reintroduced.

**Queue disposition:** B1 remains an operational containment and refusal matrix on disposable fixtures; its positive and negative rows are not waived. The canonical destructive-operator-path obligation is retired only after this contract amendment is accepted. A2 and Check #8 remain separate recovery and incident obligations. This is the current queue record of Decision 4; no separate queue is created.

### 14 December 2026 — Decision 5: Check #8 disposition

Attributable evidence for `0ab21812` is unavailable after the completed recoverability investigation. Reconstruction uncertainty is accepted. The incident record, investigation, and available evidence remain preserved. The only closed requirement is recovery of the unavailable historical evidence.

This disposition does **not** satisfy any B1 matrix row and does **not** waive operational containment. No reconstruction from anonymous unreachable objects was attempted or will be attempted. Any unresolved underlying safety defect remains subject to its own acceptance criteria. Check #8 remains distinct from Decision 4.

**Unity Cup requirement boundary:** C3/C3-uc records establish source-level roster/preseason test coverage, not an approved v3.0.0 requirement for Unity Cup balances or payout-write. Absent coverage is not authority to build functionality.
