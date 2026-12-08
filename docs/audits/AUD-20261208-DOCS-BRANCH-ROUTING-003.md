# AUD-20261208-DOCS-BRANCH-ROUTING-003 - Docs routing of the delivery-only documentation set
<!-- census: content-not-citations --> Paths in this register are the *subject* measured (the 39 delivery-branch-only paths and their dispositions), not files a reader opens from this tree. Marker added 2026-12-09 by the root session when the census counted each branch-only or scratch-only row as a dead citation.

**Author:** Docs (Technical Documentation Engineer), read-only pass.
**Date:** 2026-12-08 (MYT). **Measured against:** master `30314f45` (tree `b0b8da57`) and `delivery/appearance-recovery-20261207` `6073b701` (tree `e7c5c161`).
**Requested by:** Fullstack (session `mvs_3884b3e49a9d4fceaf353d668bbc5df8`) via AUD-20261208-BRANCH-RECONCILIATION-002.
**Status:** RECOMMENDATION ONLY. No file was moved, restored, deleted, staged or committed. The delivery branch stays non-deletable until an owner routes every path.

## 1. Method

Set difference of `git ls-tree -r --name-only` between HEAD and `6073b701` over `docs/`: 1,269 paths on master, 1,303 on delivery, **39 only on delivery**, 5 only on master (`RESTART-CHECKPOINT-BACKEND-2026-12-08.md` plus four design-research assets that the delivery branch lacks). Of the 39, three are blob-identical relocations, leaving **36 carrying content absent from master** - which matches Fullstack's count independently.

Each row below was measured from Git objects (`rev-parse`, `cat-file -s`, `cat-file -p`), never copied from a receipt. Same-name counterparts were searched across the whole HEAD tree, not assumed from the filename.

## 2. Routing table (39 rows, complete)

| # | Path on delivery | Blob | Bytes | Disposition | Reason |
|---|---|---|---|---|---|
| 1 | `docs/EXPERT-OPERATING-MODEL.md` | `d2603aba` | 4319 | **SUPERSEDE** | Root `EXPERT-OPERATING-MODEL.md` is canonical (`AGENTS.md:66`). Coordinator ruling 2026-12-08 after re-measuring `081875b5` vs `d2603aba`: the `docs/` copy is root MINUS three whole sections and its one unique paragraph restates root's Docs Git authority LESS specifically (root names the allowlist `git status`/`diff`/`log`/`show`/`fetch`, "explicitly selected documentation paths", "never `git add -A`" and "Push only to the verified remote `docs` branch"). Retiring it removes a looser duplicate and grants nothing. My original MERGE-then-SUPERSEDE recommendation is withdrawn. |
| 2 | `docs/HANDOFF.txt` | `01460b94` | 1746 | **ARCHIVE** | Session handoff scratch (.txt). Opens "independent reconciliation complete against local master efc08ec3" - an old base with no unique authority. History, not a record to restore into the tree. |
| 3 | `docs/HERMES_TERMINAL_RESPONSE.md` | `6dad1092` | 6356 | **ARCHIVE** | Hermes terminal transcript. Operational output, not a delivered document. |
| 4 | `docs/HERMES_UNRESOLVED-CORRECTIONS.txt` | `f91c3517` | 5687 | **ARCHIVE** | Hermes correction scratch. Operational output, not a delivered document. |
| 5 | `docs/MCP.md` | `49c423d3` | 3780 | **RESTORE** | MCP integration record (Draft, Owner: none). `MCP_SETUP.md` on master is setup instructions, not the same document, and no other master path records the integration. Unique content. |
| 6 | `docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md` | `9cd4f5d8` | 5796 | **RESTORE** | Cited by `docs/audits/AUD-20261208-AUD-001.md` as OD-CAS evidence, and absent from master. Unique content, live reference. |
| 7 | `docs/OD-CAS-OPTION-D-RUNTIME-QUALIFICATION-REPORT.md` | `6400e7ae` | 7357 | **RESTORE** | Cited by `docs/audits/AUD-20261208-AUD-001.md`, absent from master. Unique content, live reference. |
| 8 | `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` | `0f029996` | 7114 | **RESTORE** | Unique project-status identity table with UNVERIFIABLE verdicts (see sitrep §17). Master status has the later narrative but not this table. |
| 9 | `docs/RECONCILIATION-REPORT.md` | `99ec02aa` | 21501 | **RESTORE** | Independent deliverable reconciliation, 117 lines, dated 2026-11-28 against base `efc08ec3`, Hold #234 active, Task #12 CONDITIONAL, messages #42/#49 REJECTED. No master equivalent. |
| 10 | `docs/SECURITY.md` | `f2c20415` | 5139 | **RESTORE** | Dedicated security-model document (Draft, Owner: none). `ARCHITECTURE.md` §8 covers the model in one section but this is a separate document with its own content. Unique. |
| 11 | `docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/README.md` | `08fed640` | 3855 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 12 | `docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/audit-progress.md` | `96dbc842` | 4841 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 13 | `docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/coverage-matrix.md` | `dc8ff968` | 12100 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 14 | `docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/surface-inventory.md` | `2dd4318d` | 30173 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 15 | `docs/audits/2026-12-07-environment-capability-audit/README.md` | `27ccd97a` | 23993 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 16 | `docs/audits/2026-12-07-environment-capability-audit/probes/mcp-browser-task.mjs` | `3b2a4f03` | 3338 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 17 | `docs/audits/2026-12-07-environment-capability-audit/probes/mcp-probe.mjs` | `5ad7652c` | 3106 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 18 | `docs/design-research/prototypes/superseded/screen-a-scenario-v10.html` | `308571b4` | 43255 | **SUPERSEDE** | Blob-identical to the master copy at `docs/design-research/prototypes/<same name>` (measured). The master path is canonical; the `superseded/` duplicate adds no content. |
| 19 | `docs/design-research/prototypes/superseded/screen-c-event-v1-inline.html` | `161eb551` | 22545 | **SUPERSEDE** | Blob-identical to the master copy at `docs/design-research/prototypes/<same name>` (measured). The master path is canonical; the `superseded/` duplicate adds no content. |
| 20 | `docs/design-research/prototypes/superseded/screen-c-event-v2-preview-column.html` | `a92a1fed` | 23440 | **SUPERSEDE** | Blob-identical to the master copy at `docs/design-research/prototypes/<same name>` (measured). The master path is canonical; the `superseded/` duplicate adds no content. |
| 21 | `docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md` | `38cd9343` | 4708 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 22 | `docs/plan/LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md` | `432b7619` | 9143 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 23 | `docs/plan/PLAN-CANDIDATE-RECOVERY-2026-12-03.md` | `71412db3` | 6562 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 24 | `docs/reconciliation-KI169-174-2026-11-28-rejected-report.md` | `c9a751a9` | 24477 | **ARCHIVE** | The REJECTED report (24,477 B, 198 lines). Shares only 10 nonempty lines with the accepted 257-line record. A rejected artifact is history, not a record to restore. |
| 25 | `docs/reconciliation-KI169-174-2026-11-28.md` | `c3d9603d` | 27486 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 26 | `docs/research-scratch/ADVISOR-EVIDENCE-MATRIX.md` | `184e7b72` | 17799 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 27 | `docs/research-scratch/DOCUMENTATION-COVERAGE-LEDGER.md` | `f554e571` | 7529 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 28 | `docs/research-scratch/GLOBAL-GAMEPLAY-EVIDENCE-FOR-RECOMMENDATION-RULES.md` | `aee417ea` | 4767 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 29 | `docs/research-scratch/SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md` | `0bfaa07f` | 3287 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 30 | `docs/sitrep/CONTAINMENT-RECONCILIATION-REPORT-2026-11-28.md` | `d96d35ba` | 27237 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 31 | `docs/sitrep/SITREP-2026-12-01-ACCEPTANCE-LEDGER-CORRECTION.md` | `c97d7c5d` | 6423 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 32 | `docs/sitrep/SITREP-CANDIDATE-RECOVERY-2026-12-03.md` | `8a14eb25` | 40062 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 33 | `docs/sitrep/SITREP-DOCS-RECONCILIATION-P0-INCIDENT-2026-11-29.md` | `6a61a81d` | 12217 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 34 | `docs/sitrep/SITREP-TRAINERDESK-HERMES-RESUME-2026-11-29.md` | `37d6c21d` | 37825 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 35 | `docs/sitrep/SITREP-UX-CHECKPOINT-2026-12-01.md` | `1a8cd7f3` | 29612 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 36 | `docs/sitrep/SITREP-UX-ODCAS-INDEPENDENT-ACCEPTANCE-2026-12-01.md` | `81ba2366` | 10776 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 37 | `docs/sitrep/UX-ACCEPTANCE-AMENDMENT-88D52972-2026-11-29.md` | `afa74efc` | 7757 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 38 | `docs/sitrep/UX-RENDERED-ACCEPTANCE-MATRIX-2026-11-29.md` | `256ba95f` | 10122 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |
| 39 | `docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md` | `6cb00380` | 9356 | **RESTORE** | Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents. |

Tally: SUPERSEDE 4, ARCHIVE 4, RESTORE 31.

Disposition meanings: **RESTORE** = bring onto master at the same path; **SUPERSEDE** = master already holds the content elsewhere, the delivery copy retires; **ARCHIVE** = keep as history off the working tree, do not restore; **MERGE-then-SUPERSEDE** = merge the unique lines into the master file, then retire the duplicate.

## 3. Question 1 - which `EXPERT-OPERATING-MODEL.md` is canonical

**Root `EXPERT-OPERATING-MODEL.md` is canonical**, with a merge owed. Measured: root `081875b5`, 156 lines / 7,773 chars; `docs/` copy `d2603aba`, 87 lines / 4,316 chars. Neither is a superset. Root uniquely holds 61 lines (owner-approved mandatory report identification and more). The `docs/` copy uniquely holds 7 lines granting the Docs expert authority to inspect Git state, stage its own documentation and commit/push to its assigned `docs` branch. `AGENTS.md:66` registers the root path as the operating-model document, and `docs/INDEX.md` does not list `docs/EXPERT-OPERATING-MODEL.md`. Recommended: merge those 7 lines into root (Docs authority is real and should not be lost), then retire the duplicate. That merge is a governance-text change, so it needs an owner or Main ruling, not a Docs decision.

## 4. Question 2 - the acceptance registers

All five plus the two audit directories were measured. Their own headers bind them to specific, older candidates, and every one of them declares the same held gates:

| Register | Bound to | Own stated status |
|---|---|---|
| `SITREP-UX-CHECKPOINT-2026-12-01.md` | candidate `43cc2533`, local master `4936bb14` | Hold #234 ACTIVE, gate #294 HELD, P0 open, S1 owner-gated, **NOT QUALIFIED**; rendered acceptance NOT RUN |
| `SITREP-UX-ODCAS-INDEPENDENT-ACCEPTANCE-2026-12-01.md` | acceptance contract in `.scratch-uma/od-cas-919-.../acceptance.json`, candidate = a harness HTML | independent offline acceptance receipt; Hold/gate/P0/S1 preserved |
| `UX-ACCEPTANCE-AMENDMENT-88D52972-2026-11-29.md` | candidate `88d52972` / tree `06af23de` | OWNER-CONFIRMATION-PENDING authority; rendered **NOT RUN / BLOCKED** (gate #294) |
| `UX-RENDERED-ACCEPTANCE-MATRIX-2026-11-29.md` | HEAD `cae5068e`, origin `fd9f3e2e` | gate #294 holds; rendered acceptance = **N/A** |
| `ADVISOR-EVIDENCE-MATRIX.md` | research matrix, no candidate | not an acceptance record at all - evidence classification per decision rule |
| `2026-11-28-trainerdesk-m4-surface-inventory/` | M4 Task 01 surface inventory | registered in `docs/audits/INDEX.md:26` as `AUD-20261128-001` |
| `2026-12-07-environment-capability-audit/` | environment capability | probes and findings, no candidate acceptance |

## 5. Question 3 - are these still valid acceptance evidence for a v3.0.0 candidate

**No. They are point-in-time records only.** Three measured reasons: (1) each is bound to an explicit, older commit or harness, and the current master is `30314f45` - none of them names it; (2) every one that could render declares gate #294 held and rendered acceptance NOT RUN or N/A, so none contains rendered acceptance at all; (3) the ODCAS receipt's acceptance contract lives under `.scratch-uma/`, which is gitignored (`.gitignore:137`) and therefore unreachable from a clean clone. They remain valuable as method and as findings history, and they should be restored as history - but a v3.0.0 qualification must be re-run against the actual candidate. B1 stays 0/8.

## 6. Not done

Nothing was modified. The `EXPERT-OPERATING-MODEL.md` merge, the 31 restorations and the project-status placement questions all wait on Main or the owner (see the Docs ledger DM-1 and DP-1 to DP-3).

## 2a. CORRECTION (2026-12-08, after Coordinator ruling)

Row 1 was MERGE-then-SUPERSEDE and is now **SUPERSEDE**; the tally is SUPERSEDE 4 / ARCHIVE 4 / RESTORE 31. My recommendation to merge the `docs/` copy's 7 unique lines into root was WITHDRAWN after the Coordinator re-measured both blobs with `git diff --unified=0 081875b5 d2603aba`: the `docs/` copy is root minus three whole sections, and its single unique paragraph restates root's Docs Git authority less specifically. Root already states the stricter version, so merging would have loosened it.

## 2b. CORRECTION (2026-12-08, second) - the OD-CAS citation framing

Section 4 of the first version said the two OD-CAS documents are "cited by `AUD-20261208-AUD-001.md`", which implies a working pointer. The actual text at `AUD-001:321-322` lists them as ABSENT FROM master (finding #29), and AUD-001 is itself untracked in the primary worktree. The audit RECORDS the gap; it is not a live reference. Restore priority is unchanged and the justification is stronger: restoring those two files CLOSES finding #29.

## 2c. EXECUTION RECORD (2026-12-08)

The Coordinator's ruling authorised staging on branch `docs` only. Done: commit `2ff827a19537871bfc46c9df94519155befd96f3` on `docs`, pushed (`2f675b75..2ff827a1`), 31 files changed, 4,263 insertions, 48 deletions. Post-stage verification against `docs` by `git cat-file -e`: RESTORE 31/31 present, ARCHIVE 4/4 absent, SUPERSEDE 4/4 absent (the last two groups were already absent, so no-ops). ARCHIVE files remain in history on `docs`; SUPERSEDE files are retired. Master `94e5b04e` untouched, primary index clean. No `--no-verify`; the sanctioned `UMA_ALLOW_BROAD_COMMIT=1` released the 20-file count guard for a genuinely broad, path-scoped recovery.

The 31-path master integration is handed to Fullstack, who holds shared-master integration authority.
