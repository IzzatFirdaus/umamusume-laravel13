# Audit — Appearance-delivery & reconcile branch disposition — v3.0.0
<!-- census: content-not-citations --> Paths in this register are the *subject* measured (the delivery-branch and docs-branch paths under reconciliation), not files a reader opens from this tree. Marker added 2026-12-09 by the root session when the census counted each branch-only or scratch-only row as a dead citation.

**Role:** Main agent reconciliation record (root session)
**Audit ID:** AUD-20261208-BRANCH-RECONCILIATION-002
**Date:** 2026-12-08
**Repository:** D:/Projects/umamusume-laravel13
**Disposition:** DELETION RECOMMENDATION **WITHDRAWN** — `delivery/appearance-recovery-20261207` holds 39 `docs/` paths absent from `master`, 36 of which carry content found nowhere on `master` (§2a); must be preserved until owner/Docs routes each path. `reconcile/appearance-delivery-20261207` is fully merged and deletable.

## 1. Tips pinned (measured `git show -s --format='%H %T'`)

| Ref | Commit | Tree |
|---|---|---|
| `master` (local HEAD) | `30314f452f205c99e7d23d69a3ceb0cff260972e` | `b0b8da57bdd58b9a9df19253ed4f46f6818a2973` |
| `origin/master` | `09797c11a4484bc8dbaaf8fd563e598359e44d79` | `1e1d8b1991263a888a803282dc5b6076ba8ccf0a` |
| `delivery/appearance-recovery-20261207` | `6073b701299118e2c513be2c04f376e7f1678802` | `e7c5c1612b37fb9d1d592fc4b04dd3aa06cfeff8` |
| `reconcile/appearance-delivery-20261207` | `5e8c0c162c46253149c9546ba70077deeb616f1a` | `d295e3a7d10387282d7ae5adc0eff965383d8e25` |

Ancestry: `master` ahead 13 / 0 behind `origin/master`. `reconcile/` tip `5e8c0c16` lies in `master` history (`master..reconcile` = 0 commits) — fully merged. `delivery/` tip `6073b701` holds 17 commits not on `master`; `master` holds 29 not on `delivery`.

## 2. Paths on `delivery/appearance-recovery-20261207` but absent at the same path on `master` — 39 paths

Exact set via `git ls-tree -r` set-difference (path-level, not blob-level). Some paths exist on `master` or the worktree under **different** paths (e.g. `EXPERT-OPERATING-MODEL.md` at repo root, blob `081875b5` ≠ delivery `docs/EXPERT-OPERATING-MODEL.md` blob `d2603aba`), so path absence is **not** content loss — each needs path/version routing, not blind restore.

### A. Governing / qualification documents (high value, need owner disposition)
- `docs/EXPERT-OPERATING-MODEL.md` (blob `d2603aba` — conflicts with root `EXPERT-OPERATING-MODEL.md` `081875b5`; two live versions, never reconciled)
- `docs/SECURITY.md`
- `docs/MCP.md`
- `docs/plan/PLAN-CANDIDATE-RECOVERY-2026-12-03.md`
- `docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md`
- `docs/plan/LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md`
- `docs/reconciliation-KI169-174-2026-11-28.md`
- `docs/reconciliation-KI169-174-2026-11-28-rejected-report.md`
- `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md`
- `docs/RECONCILIATION-REPORT.md`
- `docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md`
- `docs/OD-CAS-OPTION-D-RUNTIME-QUALIFICATION-REPORT.md`

### B. Independent acceptance / evidence registers (high value)
- `docs/sitrep/SITREP-UX-CHECKPOINT-2026-12-01.md` (blob `1a8cd7f3`) — absence from `master`'s tree flagged by AUD-20261208-UX-001 §2
- `docs/sitrep/SITREP-UX-ODCAS-INDEPENDENT-ACCEPTANCE-2026-12-01.md`
- `docs/sitrep/UX-ACCEPTANCE-AMENDMENT-88D52972-2026-11-29.md`
- `docs/sitrep/UX-RENDERED-ACCEPTANCE-MATRIX-2026-11-29.md`
- `docs/research-scratch/ADVISOR-EVIDENCE-MATRIX.md`
- `docs/research-scratch/DOCUMENTATION-COVERAGE-LEDGER.md`
- `docs/research-scratch/GLOBAL-GAMEPLAY-EVIDENCE-FOR-RECOMMENDATION-RULES.md`
- `docs/research-scratch/SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md`
- `docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/` (README, audit-progress, coverage-matrix, surface-inventory)
- `docs/audits/2026-12-07-environment-capability-audit/` (README, probes/mcp-browser-task.mjs, probes/mcp-probe.mjs)

### C. Session/operation records (lower canonical value; archive-worthy)
- `docs/HANDOFF.txt`, `docs/HERMES_TERMINAL_RESPONSE.md`, `docs/HERMES_UNRESOLVED-CORRECTIONS.txt`
- `docs/sitrep/CONTAINMENT-RECONCILIATION-REPORT-2026-11-28.md`
- `docs/sitrep/SITREP-2026-12-01-ACCEPTANCE-LEDGER-CORRECTION.md`
- `docs/sitrep/SITREP-CANDIDATE-RECOVERY-2026-12-03.md`
- `docs/sitrep/SITREP-DOCS-RECONCILIATION-P0-INCIDENT-2026-11-29.md`
- `docs/sitrep/SITREP-TRAINERDESK-HERMES-RESUME-2026-11-29.md`
- `docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md`
- `docs/design-research/prototypes/superseded/screen-a-scenario-v10.html`, `screen-c-event-v1-inline.html`, `screen-c-event-v2-preview-column.html` (renames relative to `master`, which holds the pre-superseded paths)

## 2a. Routing matrix — measured, basename match against `master` tree

Path-absence is not content-loss. Each §2 path classified by whether `master` holds the same file name anywhere:

| Class | Count | Finding | Action needed |
|---|---|---|---|
| **R** — pure relocation | 3 | `docs/design-research/prototypes/superseded/{screen-a-scenario-v10,screen-c-event-v1-inline,screen-c-event-v2-preview-column}.html` are **blob-identical** (`308571b4`, `161eb551`, `a92a1fed`) to `master:docs/design-research/prototypes/<same name>` | none — content already on `master`; path arrangement only |
| **D** — dual live version | 1 | `docs/EXPERT-OPERATING-MODEL.md` `d2603aba` vs `master:EXPERT-OPERATING-MODEL.md` `081875b5`; `master` has **no** `docs/` copy | coordinator chooses canonical; archive other |
| **X** — same name, different document | 4 | `audits/2026-11-28-trainerdesk-m4-surface-inventory/{README,audit-progress,coverage-matrix}.md` twin the *distinct* audit `2026-11-28-trainerdesk-m4-002/`; `audits/2026-12-07-environment-capability-audit/README.md` matches only generic READMEs | not substitutes — route as unique |
| **U** — no counterpart | 31 | no same-basename path anywhere in `master` tree | content exists only on `delivery`; restore or archive |

Net: **36 paths (D 1 + X 4 + U 31) carry content absent from `master`**; the 3 R paths carry none. `delivery/appearance-recovery-20261207` stays non-deletable until D/X/U are routed.

## 3. What `master` has that `delivery` lacks (kept — no action)
PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md and V3-RELEASE-ROADMAP-2026-12-05.md **are** in `master` (verified blob-presence; restored by interleaved peer commit `386ba860`, which the Frontend SITREP discloses as carrying Docs material). Docs content in `master` therefore is not a strict superset of `delivery`.

## 4. Corrections to prior session conclusion
Prior turn recommended deleting both branches as "superseded". **Withdrawn.** The samples checked did not establish equivalence, and the set-difference above shows 39 unique paths live only on `delivery`. `reconcile/appearance-delivery-20261207` is the only branch whose removal loses nothing (fully merged), and even that should wait for owner approval — no branch deletion performed.

## 5. Recommended next actions (owner-gated)
1. Preserve `delivery/appearance-recovery-20261207` (or archive under `backup/` after owner sign-off) until every §2 path is routed by Docs session with a disposition (restore / supersede / archive).
2. Resolve the dual `EXPERT-OPERATING-MODEL.md` (root `081875b5` vs `docs/` `d2603aba`) — governance conflict, coordinator decision.
3. Have Docs/UX confirm current status of §2B registers so acceptance evidence is canonical.
4. After routing, delete `reconcile/appearance-delivery-20261207` (local + remote) with owner approval only.

No index change, no commit, no push, no deletion made while writing this record.
