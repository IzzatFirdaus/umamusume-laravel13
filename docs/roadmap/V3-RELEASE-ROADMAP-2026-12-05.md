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
| GM1 | Requirement drafted, owner-gated | Backend + Frontend + Docs / C0, C2, C3 and the ADR-0009 seeding decision | Grandmasters: Legacies Immortal lands in v3.0.0 as the fifth permanent [Global] Career scenario, beside Unity Cup, Trackblazer and Grand Concert/URA. Exit evidence: config matrix entry under `config('scenarios.scenarios')`, scenario caps, cockpit panel and scenario screen surfaces, plus seeded race slots only after the named owner decision. Skill Evolution ships as a bounded read-only display slice in v3.0.0. Memory Markers stays outside v3.0.0. |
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

Grandmasters: Legacies Immortal is now scoped into v3.0.0 as the fifth permanent `[Global]` Career scenario, beside Unity Cup, Trackblazer and Grand Concert/URA. Trainer Desk has not released, so no shipped-scope deferral applies. This amendment adds row GM1 above. A1–E2 ordering, dependencies and acceptance wording stay unchanged.

- Requirement source: [Grandmasters plan][grandmasters-plan].
- Descriptive proposal, not execution authority: [Grandmasters proposal][grandmasters-proposal].
- Seeding stays owner-gated. ADR-0009 is RULED IN PART and may not be cited as permission to seed. Before any Grandmasters slot rows are written, the owner answers the three open questions recorded in the proposal: slot key shape and migration timing, fetch engine versus seeder, and the tier label set with the `tier` and `slot_label` overlap.
- Skill Evolution is assessed independently and included in v3.0.0 as a bounded read-only display slice.
- Memory Markers is assessed independently and excluded from v3.0.0; it stays a post-v3.0.0 candidate.

> **Correction — 2026-12-14 (owner ruling).** The v3.0.0 scope remains unchanged. **Grandmasters and Skill Evolution are deferred. Memory Markers remains excluded.**
> The release-scope planning above is **superseded** and retained only as planning history. No owner directive authorised the original scope language.

## Qualification queue — 12 December 2026

**Status:** Release **NOT QUALIFIED**. No frozen candidate.
**Authority:** This is the single current qualification queue. It supersedes the §9 "Dependency-ordered remaining roadmap (A1–F3)" crosswalk in `project-status.md` for qualification-state tracking only; §9 remains the planning crosswalk; this section is the only queue and no dated queue file is maintained.
**Measured basis (2026-12-12):** local `master` `e8baeb44…` / tree `c335250d…`; `origin/master` `70d44337…`; 8 ahead / 0 behind. Preflight latency **FAILED** at 3417 ms against the retained 500 ms ceiling. Containment **0/8**, unproven. No rendered or browser verification. No frozen candidate.

Each work item appears in **exactly one** category. Accepted sub-deliverables (`C2-eval`, `C2-css`, `C3-be`, `C3-fe`, `C3-uc`) are separate rows in Category 1; the `C2` and `C3` rows in Category 3 are the remaining whole-slice work. No slice ID appears twice.
1. **Accepted implementation** — independently accepted, on master.
2. **Local integration** — committed locally, not release-qualified.
3. **Candidate convergence** — work that would form a frozen candidate, if one existed.
4. **Release qualification** — gates pass. None currently pass.

**Counts (12 December 2026):** 5 accepted implementation · 2 local integration · 22 candidate convergence · 0 release qualification.

### Category 1 — Accepted implementation (independently accepted, on master)

Do not reopen without contrary evidence.

| ID | Slice / deliverable | Commit | Owner | Next action | Dependency |
|---|---|---|---|---|---|
| C2-eval | Lint evaluator + test + baseline | `73a2269d` | Frontend | none — accepted | none |
| C2-css | CSS geometry substitutions (source) | `fad67ee8` | Frontend | none — accepted | none |
| C3-be | Acquisition budget-refusal (unknown cost) | `e473ac51` | Backend | none — accepted | none |
| C3-fe | SkillsPlanner client pricing fix (source) | `e64f0a15` | Frontend | none — accepted | none |
| C3-uc | Unity Cup roster/preseason test coverage | `e8baeb44` | Frontend/Backend | none — accepted | none |

"Accepted" here is source-level acceptance for these specific changes. It is not whole-C3 acceptance, not rendered acceptance, and not release qualification.

### Category 2 — Local integration (committed locally, not qualified)

| ID | Slice / deliverable | Commit(s) | Owner | Next action | Dependency |
|---|---|---|---|---|---|
| C0 | Advisor vertical slice (implementation) | `94310152` | Fullstack | Post material C0 receipt; verify on settled candidate when allowed | release gates; uncommitted bootstrap dependency |
| infra | Docs/MCP/Boost/preflight corrections | `18889bbb`, `25c00ca7`, `91a05148`, `70d44337`, `777ecb00`, `6389cc35`, `6f39faad` | Docs/Infra | Keep; do not claim qualification | none for the docs; release gates for qualification |

### Category 3 — Candidate convergence (work would form frozen candidate, if one existed)

| ID | Slice | Owner | Next action | Dependency |
|---|---|---|---|---|
| A1 | Candidate/ownership baseline (MEASURED) | Main + Coordinator | Keep implementation separate; do not freeze/publish | none for measurement; qualification blocked by preflight/containment/gates |
| A2 | Destructive-reset recovery + Docs merge incident (BLOCKED) | Fullstack + Backend + Docs | Obtain owner-approved bounded offline comparison; no repeat live probe | owner-gated offline preservation; Hold #234 |
| B1 | P0 database safety / containment (BLOCKED, 0/8) | Backend + Fullstack | Preserve patch; independent source review; owner write authority before commit | gate #294, Hold #234, no live DB |
| B2 | Private browser identity (BLOCKED) | Frontend + Fullstack | Provision isolated runtime after owner authorisation | no disposable runtime; owner release |
| B3 | Check6 fixture classification (limited historical) | Backend + Docs | Fold into release run only when gates reopen | no new contradictory evidence |
| B4 | Eight-check closeout (IN PROGRESS) | Docs + Coordinator + Fullstack | Update table only after dependent gates close | B1/B2, owner gates, incident OPEN |
| C1 | Windows verifier / NativePHP env (ATTEMPTED) | Fullstack + Infrastructure | Request owner-approved CI rerun; preserve static correction | gate #294; owner packaging scope |
| C2 | UI rendered acceptance (NOT RUN) | Frontend + UX + Fullstack | Reconcile/drop duplicate worktree changes; rendered acceptance later | Gate #294; no disposable runtime |
| C3 | **SkillsPlanner acquisition-pricing parity + Unity Cup — OPEN / NOT SATISFIED (blocking)** | Backend → Frontend → Main; Coordinator routes; Audit reviews | Frontend drops duplicates; Audit reviews remaining whole-C3 acceptance; Main does not freeze/publish | Frontend duplicate reconciliation; candidate-based integration path unresolved; independent C3 acceptance pending; Gate #294 |
| C4 | ADR-0038 Advisor/provider behaviour (DEFERRED) | Fullstack + owner | No action until explicit ruling | owner gate |
| C5 | Source-gated scenario work (BLOCKED) | Frontend + Backend + Research | Keep gates closed; reopen only on new source evidence | insufficient source evidence |
| D1 | Failure-cluster triage (IN PROGRESS) | Fullstack | Preserve artifacts; rerun only on settled candidate | B1 safe target; no concurrent writers |
| D2 | Full Pest (NOT RUN) | Fullstack | Schedule after safe identity proven | B1/B3/D1 |
| D3 | Full Playwright (NOT RUN) | Frontend + Fullstack | Do not run until isolated runtime and owner release | runtime gate; B2/C2 |
| D4 | Clean install (NOT STARTED) | Fullstack | Queue only after C1 and B1 | C1/lockfile |
| D5 | Whole-release quality gates (NOT STARTED) | Fullstack + Docs | Build matrix only after predecessors close | D1–D4, D2/D3 |
| E1 | NativePHP packaged executable (BLOCKED) | Fullstack + owner | Request owner-approved disposable build | gate #294; owner packaging authorisation |
| E2 | Release/tag/push (DEFERRED) | Owner + Fullstack | No action until owner ruling | owner gate; all release blockers |
| F1 | Later 1.0 API maturity (DEFERRED) | Owner + Fullstack + Docs | Keep deferred | separate scheduling |
| F2 | Individual gated decisions (IN PROGRESS) | Owner + relevant Expert | Present bounded decisions without bundle waiver | owner availability |
| F3 | Optional future scope (DEFERRED) | Owner | No action | owner gate |
| KI-169 | `canChangeScenario()` defect identity (IMPLEMENTED, D1-owned) | Fullstack | Triage under D1; do not close on C0 integration | B1 safe target; no concurrent writers |

**C3 — SkillsPlanner row (OPEN).** Quoted defect: "Candidate `resources/js/pages/Career/SkillsPlanner.vue` converts an unknown row price from `null` to `0`, while candidate server code preserves nullable cost. Selected-plan totals can therefore represent an unpriced row as free."
- Accepted implementation on master: `e473ac51` (budget refusal), `e64f0a15` (client pricing), `e8baeb44` (Unity Cup) — see Category 1.
- Remaining: Frontend producer test receipt; independent whole-C3 acceptance; rendered/browser verification; Gate #294.
- **Reasoning error recorded 2026-12-11:** source inspection plus a user-reported run is not verification. Source presence and reported results are not behavioural evidence; only executed tests count; feature-test level is not rendered or browser acceptance. Also: "Props are consumed and no TODOs exist" proves consumption/completeness markers, not arithmetic parity; server whole-plan quotation and client row/total behaviour are distinct claims.

**GM1 has no row yet.** The 11 December amendment above scopes Grandmasters into v3.0.0 as row GM1, but GM1 has no convergence action assigned and no commit, so it has no row here; the Category 3 count of 22 therefore excludes GM1. Add the row when its owner-assigned convergence action exists.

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
