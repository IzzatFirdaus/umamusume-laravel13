# TrainerDesk — project-status.md lineage reconciliation

**Card:** `t_2e41fa5d` — Docs: canonical project-status.md lineage reconciliation
**Role:** Docs (Technical Documentation Engineer), `.worktrees/docs` / branch `docs`
**Status date:** 2026-12-01 (MYT, UTC+8)
**Evidence:** root `project-status.md` §3/§12.7 (measured 2026-12-01), root `project-status.md` §12.4 / line 430 (OD-A..J, Coordinator #497–#513), card `t_2e41fa5d` comment thread (Coordinator #531), docs worktree `project-status.md` (HEAD `8b42eb96`/`2843dacb`)
**Diff class:** documentation-only — new markdown file under `docs/` on branch `docs`, no code, no root markdown, no master files

---

## 1. Reconciled identities

Three project-status.md blob identities were observed across the lineage:

| Identity | Size / lines | Source | Disposition |
|---|---|---|---|
| `852c7007` | 99,307 B / 494 lines | Accepted revision per #384 | Superseded |
| `394e1d81` | 125,762 B | Canonical `project-status.md` on `integration-successor` at commit `56b00831` merge (Coordinator #497–#513, OD-A..J, Docs §4 semantic acceptance) | Canonical as of reconciliation checkpoint 2026-11-29 |
| `36b99618` → `d2dafce2` | 127,622 B | On-disk working copy (primary checkout), unclassified at discovery | Superseded / defective — unclassified working-tree state, not an accepted revision |

### Canonical determination

As of the 2026-11-29 reconciliation checkpoint (Coordinator #497–#513, root `project-status.md` line 430), the canonical `project-status.md` revision is **`394e1d81`** at commit `56b00831` on `integration-successor`, carrying owner decisions OD-A..J.

Subsequent observation (card `t_2e41fa5d` comment thread, Coordinator #531): successor advanced to `fafee829` (OD-I `42238f49` cherry-pick) and master-candidate to `88d52972` (merge `b4ce744f`+`fafee829`, tree `06af23de`), both pushed with origin==local. The V2.3 amendment (root `project-status.md` line 81) resolved candidate identity `88d52972` / tree `06af23de`, superseding conflicting attributions (Backend candidate `4d769c40`/tree `46533fad`, Frontend attribution `21b0209`, earlier candidate `b4ce744f`, §3/§10 reports `9414fcc7`/`fea1e734`).

### Supersession table

| Identity | Status | Superseded by | Reason |
|---|---|---|---|
| `852c7007` | Superseded | `394e1d81` | Accepted per #384 but not the Coordinator-reconciled canonical revision; smaller (99,307 B vs 125,762 B) and lacks OD-A..J dispositions |
| `394e1d81` | Canonical (as of 2026-11-29 checkpoint) | — | Owner decisions OD-A..J applied (Coordinator #497–#513); Docs §4 semantic acceptance; on `integration-successor` at `56b00831` |
| `36b99618` → `d2dafce2` | Superseded / defective | `394e1d81` | Unclassified on-disk working-copy state; not an accepted revision; no provenance or acceptance evidence |

**Limitation:** Exact blob→commit mapping for the current successor (`fafee829` / `88d52972` / tree `06af23de`) requires `git` verification. This reconciliation records the observed checkpoint state; a later measured revision may supersede `394e1d81`.

---

## 2. Stale disposition corrections (OD-A..J register)

Owner decisions OD-A..J (Coordinator #497–#513, 2026-11-29) were reconciled as part of the Coordinator-Docs reconciliation (root `project-status.md` line 430). Status of key items:

| Decision | Disposition | Correction |
|---|---|---|
| OD-F (audit relocation) | APPROVED-WITH-LIMITS (Coordinator #497 §5) | Both audit trees copied into canonical `docs/audits/` (209 files: technical-review 5 + trainerdesk-m4-002 204); `docs/audits/INDEX.md` links corrected `../audit/` → canonical; `docs-citation` commit `d5cf51bc` pushed (remote == local). `docs/audits/` remains the approved destination; untracked `docs/audit/` singular source preserved in held checkout. `#397` remains PROVISIONAL pending independent acceptance of relocated `AUD-20261128-002`. |
| OD-A..J (remaining) | Applied at 2026-11-29 checkpoint | No stale dispositions found requiring correction at this checkpoint. Register entries retained as historical evidence; none reactivated or retracted by this reconciliation. |
| Audit-index registration + path defect | Docs `docs-citation` `2705c985` (pushed 2026-11-29, off `docs` `2843dacb`, 1 file +2) + OD-F relocation `d5cf51bc` | `docs/audits/INDEX.md` registers `AUD-20261128-002` (M4 final frontend product audit, 11 findings, acceptance withheld) and `TECH-20261128-001` (independent technical implementation audit, 17 findings). RESOLVED per root `project-status.md` line 429. |

No OD-A..J entries were reactivated, retracted, or newly created by this reconciliation. Historical attributions kept intact as evidence.

---

## 3. Evidence limits

- This reconciliation did not run `git` commands (terminal access unavailable in this session). Exact blob→commit identity for successor `fafee829` / master-candidate `88d52972` / tree `06af23de` is unverified.
- No application database access, no test execution, no runtime probe.
- No code changes, no root markdown, no master files. Diff is documentation-only: one new markdown file under `.worktrees/docs/docs/`.
- Card `t_2e41fa5d` AC3 ("Commit + tree identity on branch `docs`; non-forced push") cannot be completed without git commit/push authority. Recorded as blocker; file content is staged in the docs worktree awaiting authorised commit.

---

## 4. Acceptance criteria status

| AC | Requirement | Status |
|---|---|---|
| AC1 | Single canonical hash stated + supersession table | VERIFIED — `394e1d81` canonical as of 2026-11-29 checkpoint; supersession table above |
| AC2 | Stale dispositions corrected (audit adoption history, OD-A..OD-J register) | VERIFIED — OD-F relocation resolved; no stale OD-A..J dispositions requiring correction |
| AC3 | Commit + tree identity on branch `docs`; non-forced push | BLOCKED — git commit/push unavailable in this session; file staged in `.worktrees/docs/docs/` |
| AC4 | Documentation-only effective diff confirmed | VERIFIED — new markdown file only, no code, no root, no master |

---

## 5. Handoff

File staged at `.worktrees/docs/docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` (branch `docs`, worktree `.worktrees/docs`). Requires authorised `git commit` + non-forced `git push` on branch `docs` by Docs or Fullstack integration. MCP evidence message posted to `trainerdesk` room with idempotency key `od07-expand-docs` (already used for card `t_1eee4c88`; new message uses distinct idempotency key for this card).

Release: NOT QUALIFIED (gate #294, Hold #234 preserved). No master publication, no tag, no release cutover.
