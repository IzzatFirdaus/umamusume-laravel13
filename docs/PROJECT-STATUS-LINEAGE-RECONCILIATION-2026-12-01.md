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
| `852c7007` | UNVERIFIABLE (99,307 B claimed) | Accepted revision per #384 | Superseded — identity not found in any git object or on-disk copy (verified 2026-12-01) |
| `394e1d81` | 133,446 B / 608 lines (verified) | Canonical `project-status.md` on `integration-successor` at commit `56b00831` merge (Coordinator #497–#513, OD-A..J, Docs §4 semantic acceptance) | Canonical as of reconciliation checkpoint 2026-11-29 |
| `36b99618` → `d2dafce2` | UNVERIFIABLE (127,622 B claimed) | On-disk working copy (primary checkout), unclassified at discovery | Superseded / defective — identity not found in any git object or on-disk copy (verified 2026-12-01) |
| `8d186223` | 154,274 B / 632 lines (observed 2026-12-01; uncommitted working copy, value drifts) | Primary checkout working copy (2026-12-01) | Unclassified on-disk working copy — not an accepted revision; later observation `527fd493…`, 156,133 B, 632 lines (2026-12-01, still uncommitted) |

### Canonical determination

As of the 2026-11-29 reconciliation checkpoint (Coordinator #497–#513, root `project-status.md` line 430), the canonical `project-status.md` revision is **`394e1d81`** at commit `56b00831` on `integration-successor`, carrying owner decisions OD-A..J.

Subsequent observation (card `t_2e41fa5d` comment thread, Coordinator #531): successor advanced to `fafee829` (OD-I `42238f49` cherry-pick) and master-candidate to `88d52972` (merge `b4ce744f`+`fafee829`, tree `06af23de`), both pushed with origin==local. The V2.3 amendment (root `project-status.md` line 81) resolved candidate identity `88d52972` / tree `06af23de`, superseding conflicting attributions (Backend candidate `4d769c40`/tree `46533fad`, Frontend attribution `21b0209`, earlier candidate `b4ce744f`, §3/§10 reports `9414fcc7`/`fea1e734`).

### Supersession table

| Identity | Status | Superseded by | Reason |
|---|---|---|---|
| `852c7007` | Superseded | `394e1d81` | Claimed as accepted per #384 but identity not found in any git object or on-disk copy (verified 2026-12-01); unverifiable as stated |
| `394e1d81` | Canonical (as of 2026-11-29 checkpoint) | — | Owner decisions OD-A..J applied (Coordinator #497–#513); Docs §4 semantic acceptance; on `integration-successor` at `56b00831`; blob sha256 verified: `394e1d819c97f3fda11c11a73c35ab50e599c609d67ed49a6d00d626348c5783`, 133,446 B, 608 lines |
| `36b99618` → `d2dafce2` | Superseded / defective | `394e1d81` | Claimed as on-disk working copy but identity not found in any git object or on-disk copy (verified 2026-12-01); unverifiable as stated |
| `8d186223` | Unclassified | — | Primary checkout working copy (observed 2026-12-01, 154,274 B, 632 lines; uncommitted, value drifts — later `527fd493…`, 156,133 B, 632 lines); not an accepted revision |

**Blob→commit mapping VERIFIED (2026-12-01):** `master`, `master-candidate`, `integration-successor`, and commit `56b00831` all carry blob sha256 `394e1d819c97f3fda11c11a73c35ab50e599c609d67ed49a6d00d626348c5783` (133,446 B, 608 lines). This closes the previously recorded mapping gap. A later measured revision may supersede `394e1d81`.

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

- This erratum (2026-12-01) verified blob→commit mapping via `git show master:project-status.md | sha256sum` and `git ls-remote origin refs/heads/docs`.
- No application database access, no test execution, no runtime probe.
- No code changes, no root markdown, no master files. Diff is documentation-only: one new markdown file under `.worktrees/docs/docs/`.
- Erratum applied 2026-12-01: commit `e6cde499` on branch `docs`, non-forced fast-forward from `2843dacb`. Remote==local verified.

---

## 4. Acceptance criteria status

| AC | Requirement | Status |
|---|---|---|
| AC1 | Single canonical hash stated + supersession table | VERIFIED — `394e1d81` canonical as of 2026-11-29 checkpoint; supersession table above |
| AC2 | Stale dispositions corrected (audit adoption history, OD-A..OD-J register) | VERIFIED — OD-F relocation resolved; no stale OD-A..J dispositions requiring correction |
| AC3 | Commit + tree identity on branch `docs`; non-forced push | SATISFIED — commit `e6cde499` on branch `docs`, prior `2843dacb`, remote==local verified 2026-12-01 |
| AC4 | Documentation-only effective diff confirmed | VERIFIED — new markdown file only, no code, no root, no master |

---

## 5. Handoff

Published at `e6cde499` on branch `docs` (2026-12-01). Erratum applied 2026-12-01: corrected byte counts, marked unverifiable identities, closed mapping gap, recorded fourth identity. Release: NOT QUALIFIED (gate #294, Hold #234 preserved). No master publication, no tag, no release cutover.
