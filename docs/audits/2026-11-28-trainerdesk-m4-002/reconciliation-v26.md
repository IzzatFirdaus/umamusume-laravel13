# V2.6-AUD reconciliation | AUD-20261128-002

2026-11-30. Reconciliation only: no re-audit, no remediation, no runtime probe, no DB, no Git mutation.

## Baselines

| Baseline | Identity | Role |
|---|---|---|
| Historical audit | master `cae5068e17fd310861e0f13cf9138358b3856b48`, observed dirty build, port 8000 | Evidence source for F01-F11. Not acceptance evidence for anything later. |
| Integration candidate | `88d52972` / tree `06af23de9cad8e5ca89fa225ccb81fb3f1f185b1` (2026-11-29 16:24 +0800), branch `master-candidate` | Candidate-relative source disposition below. |
| TECH-017 delivery | `.worktrees/frontend` base `4488d5c8` | 56 diagnostics measured here, not on the candidate. |

Master is unmoved at `cae5068e`; the candidate is not master. No rendered acceptance exists for the candidate: the port-8000 browsing exception did not continue and no disposable runtime is provisioned (gate #294 held; `runtime-isolation-assessment.md`, `audit-runtime-handoff.md`).

## Finding reconciliation

Source disposition = `git diff HEAD 88d52972` on the cited files. Rendered acceptance is withheld for every row.

| ID | Historical evidence | Master `cae5068e` | Candidate `88d52972` | Correspondence | Implementation identity | Remaining |
|---|---|---|---|---|---|---|
| F01 bare N/A team values | OBSERVED_RENDERED (overview tile) + OBSERVED_SOURCE (6 sites) | Present | Source-corrected: `TeamOverview.vue` rank via `AbsenceValue` + `title=` on 5 tiles; `TeamRoster.vue:481` `title=` | KI-173 item 2; Frontend card `t_6e264b57` | `TeamOverview.vue`, `TeamRoster.vue`, `AbsenceValue.vue` | Rendered acceptance; card acceptance is source-level |
| F02 16px disclosure target | OBSERVED_RENDERED 279.48x16 / 252x16 | Present | Persists: `Dashboard.vue` summary still `text-xs font-semibold`, no min-height; no global `summary` min-height in `app.css` | None | `Dashboard.vue` summary | No card, no owner assignment |
| F03 "model layer" hint | OBSERVED_RENDERED | Present | Source-corrected: hint now "The scenario caps this at its own upper bound." | None | `Runs/Create.vue:234` | Rendered acceptance |
| F04 Cancel returns 404 | OBSERVED_RENDERED, `cancel.json` | Present | Persists: `ConfirmDelete.vue` byte-identical | None | `ConfirmDelete.vue:65` + `TrainingRunController::confirmDelete` | No card; highest user impact |
| F05 malformed `dl` groups | OBSERVED_RENDERED, axe `definition-list` | Present | Persists: `Result.vue` byte-identical; `p` still sibling of `dt`/`dd` at 286 | None | `Result.vue:282,334` | No card; AT impact unmeasured |
| F06 "secured" reward certainty | OBSERVED_RENDERED, paired text | Present | Source-corrected: `TeamPanelBuilder.php` "reached", comment cites TECH-010 R05 | Countdown-copy work = TECH-010 R05 | `TeamPanelBuilder.php:1008-1023` | Rendered acceptance; mechanics ruling stays with Deep Research/owner |
| F07 colliding Veteran labels | OBSERVED_RENDERED, `paired.json` | Present | Persists: `VeteranRow::label()` unchanged (trainee + scenario + created date); `Veterans/*` diff empty | None | `app/Services/Legacy/VeteranRow.php:168` | No card; needs producer + Frontend |
| F08 unnamed guest checkboxes | OBSERVED_RENDERED, `verification.json` | Present | Source-corrected: `BaseCheckbox` with `id`/`name`/`label` | None | `Legacy/Builder.vue:619-626` | Rendered acceptance |
| F09 orphan list items | OBSERVED_RENDERED, axe `list` x20 | Present | Source-corrected: `AncestryNode.vue` root `li` -> `div` | None | `AncestryNode.vue:83-90` | Rendered acceptance; host lists still to recheck |
| F10 voice credit under "Romanisation" | OBSERVED_RENDERED | Present | Source-corrected: split into "Voice actor" + "Romanisation" rows | None | `Catalog/Show.vue:274-300` | Rendered acceptance |
| F11 trainee costume advice on race candidate | OBSERVED_RENDERED, `walkthrough.json` | Present | Partially corrected: `Review/Detail.vue` gated on `entity === 'umamusume'`; `Review/Index.vue` byte-identical, queue wording still trainee-only | None | `Review/Detail.vue:169-175`, `Review/Index.vue:117` | Rendered acceptance; queue half open |

Totals: 7 source-corrected (F01, F03, F06, F08, F09, F10, F11-partial), 4 persist at candidate (F02, F04, F05, F07). No finding is rendered-accepted. No new finding, no severity or confidence change, no dedup merge. F01/F10 overlap nothing else; F06 is not an OD-D item (no `OD-D` string exists in the tree); F07 is not a TECH-017 diagnostic.

## TECH-017 (separate)

Delivery, not acceptance: Frontend #647, artifact `.scratch-uma/frontend-t_3bf56e76/te017-qualification-frontend.json`, log `.worktrees/frontend/.scratch/te017-real-vue-tsc.txt`. `vue-tsc 3.3.14` added, `typescript ^7.0.2 -> 6.0.3`, scripts repointed; six controls captured; `vue-tsc -p tsconfig.vue.json` rc2 with 56 SFC template errors / 18 files (TS2345 x33, TS2322 x21, TS4104 x2); `tsc --noEmit` rc0. Fullstack verification routed (#649); Frontend classification routed (#650). Card `t_3bf56e76` canonical; `t_fc24c017` closed duplicate.

The 56 diagnostics are compiler evidence. They are not 11 extra findings and not proof of historical usability defects. Only one diagnostic touches a file cited by this audit (`AncestryNode.vue(147,64)` TS2345, a union-type argument) and its cause is unrelated to F09 list semantics; no shared root cause is established. Diagnostics were measured on `4488d5c8`, not on `88d52972`, so they do not describe the candidate type state.

## Coverage and evidence reconciliation

58 pages accounted (51 rendered, 7 source-only S-005-S-011); 6 shared groups (5 rendered, C-04 blocked); 12 workflows partial; 3 error documents (1 rendered); 11 FAIL / 47 BLOCKED, no PASS; 11 findings, 8x severity 2, 3x severity 1, all High confidence; 64 PNGs signature-valid; 374 internal links resolve. Batch closure is not M2/M3/M4 acceptance and not WCAG 2.2 AA conformance.

Documentation defects found while reconciling (Docs-owned, not audit findings): the audit lives in `docs/audit/` (singular) while AGENTS.md §3 names `docs/audits/`; it is unregistered in `docs/audits/INDEX.md`; the whole directory is untracked (`?? docs/audit/...`). Canonical relocation is outstanding.

## Smallest remaining authorised work

1. Docs: relocate/register the audit under `docs/audits/` per AGENTS.md §3 and add the INDEX row; preserve history, no rewrite. Documentation-only; Docs branch publication already approved.
2. Coordinator: record the four candidate-relative findings with no card (F02, F04, F05, F07) against existing Frontend ownership; F04 first. No new Expert, no duplicate card.
3. Frontend: existing cards only, `t_6e264b57` (F01) and `t_ce564f93` (KI-174), remain source-level; rendered acceptance waits on runtime qualification (`t_5ca876ec`), not on more source work.
4. Fullstack: TECH-017 verification #649 and diagnostic classification #650, already routed.

Not authorised here: remediation, master advance, tag/publication, gate #294 or Hold #234 changes, provider activation, DB access, release qualification.
