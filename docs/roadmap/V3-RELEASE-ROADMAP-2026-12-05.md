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
| D1 | Partial | Fullstack + QA / A1, B1–B3 | Attributable classification of inherited and successor failures with reproductions and scoped dispositions. |
| D2 | Open | QA / D1, C3, C5, frozen tree | Full Pest passes under the governance threshold. Report failures, skips, warnings, assertions and invocation status. |
| D3 | Open | Frontend + QA / B2, C2–C5 as applicable, D1, same candidate as D2 | Complete Playwright checkpoint with isolated port and DB, fresh bundle and classified outcomes. |
| D4 | Partial | Infrastructure + QA / B1, C1 for final gate | Scratch fresh install from selected lockfiles, migrate/seed and rendered card with mirror missing and present. |
| D5 | Blocked at measured lock | Fullstack + QA / C1, B4, D2–D4 | Exact-candidate quality receipt, dependency audit, scope/CVE disposition, version and changelog consistency. |
| E1 | Blocked | Infrastructure + QA / C1, D4, D5, approved package sequence and boundary | Identified Windows artifact and actual packaged install, launch, persistence, restart and cleanup evidence in approved disposable context. |
| E2 | Owner-gated | Owner + Fullstack / B4, D2–D5, E1 in owner-approved sequence | Exact release commit, accepted gate record, and explicit disposition of integration, tag and publication. |

A1 and A2 establish the source baseline. The independently accepted B1 boundary unlocks B2, B3 and the gated functional verification. D1 and focused functional evidence inform the full PHP and browser checkpoints. Clean installation and the quality gate precede the qualified package. Reconcile the seven release conditions before the owner decision. The release bar also requires approval of the named package and tag sequence. [A1–E2 crosswalk][crosswalk] · [Release bar][release] · [Governance][governance]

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
