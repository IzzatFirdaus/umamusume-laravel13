# Combined audit reconciliation — V2.6-AUD-TECH

Date: 2026-11-30. Scope: reconciliation only. No audit was re-run, no remediation beyond the already-authorised residual delivery, no runtime, no database.

## 1. Baselines and identities

| Role | Identity | Note |
|---|---|---|
| Historical revision (both audits) | `cae5068e17fd310861e0f13cf9138358b3856b48` | master; working tree dirty at audit time, no inspected path dirty |
| Integration candidate | `88d529721be7e07aa61bd027a283c9a4aceffd46` / tree `06af23de9cad8e5ca89fa225ccb81fb3f1f185b1` | `refs/heads/master-candidate` |
| Frontend delivery (this pass) | `4c11f4f4` / tree `4195cb8482bea0dcdd67d6c39be7e3dc0f538e93` | branch `frontend`, parent `4488d5c8` |
| TECH-017 accepted identity | `4488d5c8` / tree `c9a17fa2799124105a66f351aa1dc868958f3f38` | Fullstack #657, `commits_added: 0`, only `package.json` + lock modified |
| Local master | `cae5068e` | unmoved; not advanced |

`project-status.md` is still at 614 lines with no V2.6 section (last section 12.7 = V2.3). Canonical status adoption for V2.6 is outstanding and belongs to Docs.

Canonical relocation under `docs/audits/` + OD-F: not performed here; provenance for both audits remains the dated `docs/audit/` paths. Docs owns any move.

## 2. Namespace map (17 groups, 11 overlaps, 6 additional)

TECH-001→F04, 002→F08, 003→F09, 004→F05, 005→(new), 006→F01/KI-173 item 2, 007→F07, 008→F10 (OD-D candidate, unproven), 009→F11, 010→F06 (TECH-010 R05; no `OD-D` string exists in tree), 011→F02, 012→F03, 013→(new), 014→(new), 015→(new), 016→(new), 017→(new).

## 3. Per-finding current disposition

"Source" = candidate `88d52972` unless marked FE (frontend `4c11f4f4`).

| ID | Sev | Root cause | Historical evidence | Existing correspondence | Source disposition | Regression coverage | Independent acceptance | Rendered/runtime | Remaining authorised action |
|---|---|---|---|---|---|---|---|---|---|
| TECH-001 | High | RC-1 run identity | `ConfirmDelete.vue:37` | F04; KI-174 (same file, different field) | PRESENT in candidate; FIXED in FE (`run_url`) | none (`RunDeleteTest` asserts `destroy_url` only) | none | none | Fullstack integration of FE line; add `run_url` assertion (G1) |
| TECH-002 | High | RC-2 | `Legacy/Builder.vue:111` | F08 | FIXED in candidate (`id`/`name`/`label`) | none (G1) | none | none | structural test only |
| TECH-003 | High | RC-4 | `AncestryNode.vue:36` | F09 | FIXED in candidate (`div role=listitem`) | none (G1) | none | none | structural test only |
| TECH-004 | Med | RC-4 | `Result.vue:85`, third site `Result.vue:165` | F05 | PRESENT in candidate; FIXED in FE | none (G1, needs `unpriced > 0` fixture) | none | none | Fullstack integration + conditional-branch test |
| TECH-005 | Med | RC-4 | `TrainingCard.vue:322-379` | new (no F id) | FIXED in candidate (groups nest inside `<dd>`; no `dt`/`dd` siblings) | none (G1) | none | none | structural test only |
| TECH-006 | High | RC-6 | `TeamOverview.vue` ×7 | F01; KI-173 item 2; kanban `t_6e264b57` | FIXED in candidate (all 7 titles present) | `UiHygieneTest` exists and fails at historical rev | none | none | re-run gate after integration; no code |
| TECH-007 | Med | RC-3 | `VeteranRow.php:168` | F07; kanban `t_ce564f93` / `t_950084bb` | PRESENT in candidate and FE | none (collision fixture) | none | none | Backend only (stable discriminator) |
| TECH-008 | Low | RC-6 | `RecordDetail.vue:63` | F10; OD-D unproven | FIXED in candidate (heading `Voice credit`) | none | none | none | none |
| TECH-009 | Low | RC-6 | `Review/Detail.vue:83`; `Review/Index.vue:117` | F11; kanban `t_5d2f2b2e` | Detail FIXED in candidate; queue FIXED in FE only | none | none | none | Fullstack integration of queue line |
| TECH-010 | Med | RC-5 | `careerCountdownCopy.ts:53` | F06; TECH-010 R05 | FIXED in candidate ("final reached"); FE lineage still "secured" (older) | `TeamRaceCountdownTest` asserts numbers, not wording | none | none | Fullstack integration; wording assertion |
| TECH-011 | Low | RC-7 | `Dashboard.vue:780` | F02 | PRESENT in candidate; FIXED in FE (`min-h-11`) | none (box height) | none | none | Fullstack integration + 320/1280 box assertion |
| TECH-012 | Low | RC-6 | `scenarios.ts:33` | F03 | FIXED in candidate ("model layer" absent) | none (vocabulary scan) | none | none | extend `UiHygieneTest` vocabulary |
| TECH-013 | Med | RC-8 | 12 rows / 9 pages | new | PRESENT in candidate: 11 props unconsumed (`scenarioCaps` is comment-only, not consumption) | none (producer/consumer scan) | none | none | Fullstack decision: consumer, producer deletion, or documented contract (G2) |
| TECH-014 | Med | RC-8 | 6 assertions | new | PRESENT in candidate (all 6 assertions located) | the 6 tests exist | none | none | pair with consumer/rendered assertions; keep domain assertions |
| TECH-015 | Med | n/a copy | `TeamRoster.vue:496` | new | PRESENT in candidate (reconciliation paragraph still claims backend work) | none | none | none | truthful copy only; no reconciliation feature |
| TECH-016 | Low | n/a state | `SetupDraft.php:41` + 7 GET callers | new | PRESENT in candidate (7 `markVisited` call sites, 6 distinct steps) | none | none | none | derive visitation from existing state; separate app writes from session persistence; owner decision if behaviour changes |
| TECH-017 | Med | RC-9 | 56 diagnostics | new; Frontend #647 | tooling present; accepted at `4488d5c8` only | n/a | Fullstack #657 (bound to `4488d5c8`) | n/a | re-acceptance for `4c11f4f4` (tree changed) |

Severity tally check: High = TECH-001/002/006 = 3; Medium = 003/004/005/007/010/013/014/015/017 = 9; Low = 008/009/011/012/016 = 5. 3 + 9 = 12, not eleven.

## 4. TECH-017 and the 56 diagnostics

Accepted identity is `4488d5c8` / tree `c9a17fa2`, `commits_added: 0`, only `package.json` + lock modified (Fullstack #657). The residual commit `4c11f4f4` adds `Dashboard.vue` and `Review/Index.vue`, so tree is now `4195cb84`: **the acceptance does not cover the delivered HEAD** and must be extended or re-issued.

Attribution of the 56 diagnostics (no diagnostic was added to the historical finding count):

| Cluster | Count | Root cause | Relation to historical findings |
|---|---|---|---|
| A form-field union→string | 11 | RC-2 class: shared form components used outside declared contract | same class as TECH-002, different instances; not TECH-002 itself (no missing required `id`/`name`) |
| B component prop object mismatch | 18 | RC-2 class | as above; includes `SupportCardCatalog.vue:367` BaseCheckbox `string[]` (contract violation, same family) |
| C `Record<string, unknown>` rows | 9 | RC-8 class: producer row typing | adjacent to TECH-013/014; Backend producer contract, not a page defect |
| D scalar/union | 16 | RC-2/RC-8 mix | pre-existing, no historical finding |
| E readonly tuple | 2 | component prop typing (`BaseSelect.options` not `readonly`) | additional pre-existing; type-only fix candidate, not applied |

TECH-002's original BaseCheckbox contract violation (missing `id`/`name`/`label`) is **not** in the current set — it is fixed in candidate. No diagnostic is a compiler compatibility regression: `typecheck:vue` ran the same pinned 3.3.14/TS 6.0.3 before and after; counts identical (56) at `4488d5c8` and `4c11f4f4`.

## 5. Reporting discrepancies (additive errata; originals preserved)

1. README "Eleven High or Medium severity findings" vs 3 High + 9 Medium = 12.
2. TECH-013 title "Ten Inertia props" vs 12 enumerated props vs 11 actually unconsumed (`scenarioCaps` appears only in a comment at `BuildTarget.vue:71`); README "eight pages" vs 9 enumerated pages; coverage table "Pages with prop drift 11".
3. TECH-014 "every one of them passes its feature test" / "eight pages" vs 6 enumerated assertions across 5 props.
4. Coverage table "Vue files read 26" vs §4 enumerating 31 (7 + 4 + 7 + 13).
5. TECH-016 "GET safety for the six setup steps" vs 7 `markVisited` call sites — 6 distinct steps, step 2 written by both `TraineeSelectController:78` and `TraineeProfileController:82`.

## 6. Systemic gaps

- **G1** structural markup/accessibility assertions: still open for TECH-001/002/003/004/005/011. Candidate-side fixes exist for 002/003/005; FE-side for 001/004/011. No structural test exists in either lineage.
- **G2** producer–consumer contract assurance: still open for TECH-013/014. Any fix must keep the domain assertions (countdown numbers, schedule mapping, position labels) and add a consumer or rendered-effect assertion; deleting producer tests is not authorised by an unconsumed-property scan.

## 7. Product decisions (no new authority assumed)

- TECH-015: truthful copy stating the counts are independent; no reconciliation feature.
- TECH-016: derive visitation from existing state if possible without changing approved wizard behaviour; application draft writes stay distinct from framework session persistence; owner ruling if behaviour must change.
- TECH-010: both Unity Cup readings and existing arithmetic preserved; no publisher conflict resolved by assumption.
- TECH-013/014: no architectural expansion; contracts preserved.

## 8. Smallest authorised work and escalations

Authorised and already delivered: `4c11f4f4` (F02, F11 queue). No further frontend code is authorised without a directed assignment.

Escalations: (1) Fullstack integration of FE-only fixes (TECH-001/004/009/010/011) into the candidate; (2) Fullstack re-acceptance of TECH-017 at `4c11f4f4`; (3) Backend for TECH-007 and the cluster C producer contract; (4) Docs for §5 errata and V2.6 status adoption; (5) owner for TECH-016 behaviour and TECH-013/014 contract decisions; (6) Infrastructure/UX for rendered acceptance under gate #294.

## 9. Restrictions honoured

No master movement, no publication, no DB access, no runtime start, no port-8000 browsing, no new cards, no duplicate requirements, Hold #234 / gate #294 / P0 / S1 / suspect-file / scheduler / master-publication restrictions intact.