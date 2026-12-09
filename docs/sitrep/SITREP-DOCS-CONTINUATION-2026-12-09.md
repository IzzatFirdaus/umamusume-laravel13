# SITREP — Docs continuation and DP-5 standby, 2026-12-09

**Author:** Docs — Technical Documentation Engineer (root session; docs worktree `.worktrees/docs`).
**Purpose:** another agent can resume the Docs assignment without rediscovering completed work.
**Measured:** 2026-12-09, primary checkout `D:\Projects\umamusume-laravel13`. Identities drift within hours; re-measure before acting (see §7).
**Basis:** local Git + file reads + chat receipt reads only. No application run, no database access, no test execution, no publication, no push.
**Status vocabulary:** VERIFIED (measured this session) / REPORTED (attributed, not re-measured) / PROJECTED (arithmetic over a measurement, not a merged-tree result) / BLOCKED.
**Read-only note:** every `origin/*` value below is the locally cached remote-tracking ref, not a fresh fetch.

## 1. Objective and authority

Docs owns documentation reconciliation, quality bar and placement (`AGENTS.md` §2, §3). Main is the only integration writer; the Coordinator routes rulings; the owner decides ODs. Docs has edited no tracked file for DP-5 and does not advance master or publish.

## 2. Measured state

| Field | Measured value |
|---|---|
| Primary `master` | `8022234287c47cbafbb46b9b8c9288695da3a222`, tree `44cf906fc38aec423f87dcd5bca8a76496250750` — **advanced during this session** from `95000eea` (tree `474b0b1c`) by `80222342 docs(sitrep): frontend resume handoff, provenance-tagged`, 2026-12-09T12:52:45+0800, authored by another agent. Both readings were real; the later one governs |
| `origin/master` (cached) | `8022234287c47cbafbb46b9b8c9288695da3a222` (was `bf248bef`; the same advance reaches the remote-tracking ref) |
| Divergence `origin/master...HEAD` | `git rev-list --left-right --count` = `0  0` — local master equals cached `origin/master`; none ahead, none behind |
| `.worktrees/docs` tip | `e32b7a54` (= `origin/docs`, divergence `0  0`), tree `97774ea78647eb566570e2b29364a7a643ecf636` |
| Docs working tree | clean except 2 untracked SITREPs (`2026-12-08` working record, this file) |
| Chat room `trainerdesk` | `through_id` 1347; no message after #1347 — DP-5 unanswered |
| Standing holds | Hold #234, gate #294, P0, S1; release qualification NOT claimed |

**Uncommitted work in the primary checkout (preserve; do not clean or commit without the owner):**

| Kind | Paths |
|---|---|
| Relocation, unstaged pair | `D docs/research-scratch/DOCUMENTATION-INVENTORY-2026-09-30.md` + `?? docs/DOCUMENTATION-INVENTORY-2026-09-30.md` |
| Relocation, unstaged pair | `D docs/research-scratch/trainee-classification.csv` + `?? docs/trainee-classification.csv` |
| Untracked, root | `?? project-status_051226.md` — the December 5 status draft; the source of the dead-link question in §6. Untracked **and byte-identical to a preserved blob**: `git hash-object --no-filters` = `f7f4d654ce2852d4594c5ede867c8f903b0d4f36`, the same object `c62f0716:project-status_051226.md` resolves to, 34710 bytes both (VERIFIED this session). The content is in the object database; it is simply on no branch tip |
| Untracked peer deliverables | `docs/sitrep/` SITREPs from BACKEND, MAVIS-AUDIT and UX (2026-12-09) plus this file — a fresh clone contains none of them. CORRECTED this session: the FRONTEND SITREP is **no longer** in this group — `SITREP-FRONTEND-RESUME-HANDOFF-2026-12-09.md` was committed by another agent as `80222342` (`+363`), so that one does reach a fresh clone |
| Other unstaged work, primary checkout | 13 modified tracked paths (`M .tooling/hooks-preflight.mjs`, `M .tooling/host-targets.json`, `M .tooling/scripts/bootstrap-host.mjs`, `M KNOWN-ISSUES.md`, `M SCREEN_SPEC.md`, `M docs/audits/AUD-20261208-AUD-001.md`, `M docs/audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md`, `M docs/research-scratch/SLICE-RECORDS.md`, `M docs/research/flows-preferences.md`, `M tests/Feature/AgentSessionIsolationTest.php`, `M tests/Unit/IsolatedDatabasePolicyTest.php`, `M tests/browser/browser-isolation-contract.spec.ts`, `M tools/agent-run.php`) and ~20 untracked scratch paths (`.scratch-frontend/`, `.scratch-gates/`, `.qoder-input-files/`, `d3-rows.json`, `listfiles.txt`, `node.cmd`, `docs/DISPOSITION-TD07-FRONTEND-2026-12-08.md`, `project-status - 021226.md`, `project-status_071226.md`, …) — other agents' and the owner's WIP, measured this session; unstaged, nothing in the index |

Both relocations read as moves (same basenames, one delete plus one untracked add each). What preservation actually buys, stated precisely: the untracked copies carry no index entry, so `git clean -fd` deletes them from the working tree; because their blobs are already in the object database they stay recoverable by blob id until GC, but not by path. Those deletions are **unstaged** (`git status` shows ` D`, and `git diff --cached` is empty — the index still equals `master`), so the tracked paths survive in the index and `git checkout -- .` restores both files while leaving the untracked copies in place, silently re-creating a duplicate pair. So record both blob ids before any cleanup: that is the only step that makes recovery from `git clean -fd` possible at all. Do not clean, restore or stage here without the owner: no `git clean -fd`, no `git checkout -- .`, no commit of the relocations — unstaged as they are, a commit would make each move permanent without a ruling. Docs did not touch them.

## 3. Completed in this assignment (VERIFIED in `origin/docs` history)

- DOC-01..DOC-05 reconciled against measured evidence: December lineage, appearance recovery, planning corpus, Docs residuals, audit/regression status.
- `f46a5ff3` flows-preferences theme enums and section order corrected.
- `2a591bfd` refusal-focus and appearance contracts stated as implemented.
- `2ff827a1` — commit subject claims it restored 31 delivery-only documentation records; the subject is the source of that count, the diff was not re-inspected here.
- `129de533` FE-04: Database Sources filter semantics corrected.
- `e32b7a54` E-6: the V2.7 frontend review summary no longer overstates its own table.
- **Neither erratum is on master independently.** `git merge-base --is-ancestor` returns false for both `129de533` and `e32b7a54`, and a content diff confirms it rather than inferring it from ancestry: `git diff --numstat master 129de533 -- docs/handoffs/frontend-database-sources-contract.md` = `3 1`, i.e. master still carries the "**Server-side.** Filters execute in `DatabaseController::sources()`" paragraph that FE-04 replaced. Same shape for `errata-additive.md` (`3 1`) — both numstat pairs **re-measured against current master `80222342`**, so they describe the live master rather than the packet tip — and note what `e32b7a54` actually did: it **added** an E-6 erratum block, it did not edit `evidence-review-v27-frontend.md`. So on master that file's `:74` still reads "Eleven findings are source-corrected at `ec08be7d`", which is ten. Master's `:74` sentence was re-read directly from the blob (content search at `master`, not ancestry inference), and the two counting measurements above are path-scoped `--numstat` counts of wording change, not evidence about history. The corrections reach master only through the §4 integration or a separate Main cherry-pick.
- DP-1..DP-4 resolved by evidence (no owner ruling needed); each is recorded in the 2026-12-08 ledger, §8 ledger statuses plus entries §87–§119.
- `SITREP-DOCS-RECONCILIATION-2026-12-08.md` remains in `docs/sitrep/` as the working record; it is untracked, so a fresh clone will not contain it.

## 4. Integration set — eight paths, disposals carried forward (VERIFIED at master `9e54b569`)

Measured by `git merge-tree` (§87, re-measured §115). **Not re-measured** at `bf248bef`, `95000eea` or `80222342`. §115 showed the set unchanged across the previous advance; that is evidence, not proof, for the next one. Re-run the merge-tree before applying any row.

Branch labels: the ledger's §87 table records `our (docs)` and `their (master)` for `git merge-tree <base> docs master`, so **"take ours" means take docs**. This table names the branch outright and drops the ours/theirs shorthand — the earlier draft of this file had it inverted, which would have shipped master's `SCREEN_SPEC.md` and docs' routing record, the reverse of every ruling.

| Path | Kind | Disposition |
|---|---|---|
| `EXPERT-OPERATING-MODEL.md` | changed | union (§42); DP-4 disposed by measured evidence (§3), root file canonical |
| `KNOWN-ISSUES.md` | changed | union (§48) |
| `SCREEN_SPEC.md` | changed | take ours = **docs** (§50): docs' row records the OD-02 three-way refusal contract that the code implements |
| `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md` | added | take theirs = **master** — reversed in §87: master's copy is docs' blob plus a `census: content-not-citations` marker (`git diff --numstat fd64ccd8 8754c421` = `1 0`). NOT cosmetic: taking docs' copy drops the marker and re-counts 39 branch-only rows as dead citations |
| `docs/audits/INDEX.md` | changed | union (§55) |
| `docs/sitrep/INDEX.md` | changed | take theirs = **master** — docs' row cites `docs/plan/INDEX.md`, which exists at neither revision; master replaces it with `PLAN-REGISTRY-2026-11-23.md` |
| `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` | added | take ours = **docs** (§40) |
| `project-status.md` | changed | DP-1 disposed by measured evidence (§3); master canonical recommended |

Scoped additive integration set (documentation-only paths, not wholesale replacement): 2026-12-08 ledger §6.

## 5. DP-5 — open, decision with owner/Main

Packet sent as room `trainerdesk` receipt **#1347** (2026-12-09T02:36:56Z), measured at docs `e32b7a54` and master `9e54b569`. REPORTED content.

**Number discipline — do not mix these columns:**

| Figure | Meaning | Status |
|---|---|---|
| 722 | docs branch alone, dead citations | VERIFIED measurement |
| 708 | ratchet baseline | VERIFIED (threshold, not to be raised) |
| 713 | docs merged over master, before any patch | PROJECTED (§94, recomputed §106) |
| 709 | Option A only (4 honest repoints of 9 candidates) | PROJECTED — 1 over baseline, fails |
| 706 | A + 3 census markers | PROJECTED — passes |
| 704 | A + 3 markers + 2 `.scratch-uma/` markers | PROJECTED — passes |

- **Two deltas, never interchangeable:** `+14` = 722 − 708, the docs branch standing alone over baseline. `+5` = 713 − 708, the projected excess *after* merging over master. A patch must close `+5` on the merged tree; closing `+14` standalone is not the acceptance condition.
- Attribution: 37 docs-only dead citations vs those deltas is not a like-for-like sum — 37 is the docs-only population; the merged figure falls because take-theirs files drop theirs (§116 line-by-line: 15 dropped, 9 repointable, 13 marker-or-leave).
- Option A alone is insufficient: of 9 repointable lines only 4 are honest repoints (`docs/research-scratch/SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md:67-70` → `docs/scenarios/0N-*.md`). Three cite `docs/EXPERT-OPERATING-MODEL.md` while *describing* it as the untracked competing copy, so repointing falsifies the sentence (§114).
- Option C (`<!-- census: quoted-original -->`, line-scoped, `CONVENTIONS.md:111`, 11 tracked files already use it) applies only to genuine historical re-quotes (§112).
- Option B (raise the baseline in `doc_census.py` and `DocCitationParityTest.php` together) conflicts with never-raise-a-threshold-to-pass.
- Docs recommendation: A+C. The decision belongs to the owner/Main.

**Erosion caveat:** master moved three times after the packet — `9e54b569` (packet) → `bf248bef` → `95000eea` → `80222342` (measured this session). §119 re-confirmed the counts at `bf248bef` with docs `e32b7a54`: master Markdown 571, docs 589, ONLY-MASTER 11, ONLY-DOCS 29. The `95000eea` and `80222342` advances are both unmeasured for census counts. Every projection above is bound to the packet's tips and must be recomputed against the actual integration tip before it is relied on.

## 6. Unfinished (not merely blocked)

| Item | State |
|---|---|
| B4 (DOC-R07 checkpoint) | **Partial** — owners Docs + Fullstack + Coordinator. The plan (`PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md`, B4 row) says *reconcile all eight checks*, keeping historical pass, candidate verification, independent acceptance and incident closure distinct, with evidence or a named open condition on every row. Those eight are the **DB-safety checks `Check #1`–`#8`** of `DB-SAFETY-ACCEPTANCE-2026-11-25` — not a containment matrix |
| The eight DB-safety checks, as last recorded | #1 PASS, #2 PARTIAL, #3 BLOCKED, #4 PARTIAL, #5 PASS, #6 PASS, #7 PARTIAL, #8 PASS (`docs/sitrep/DB-SAFETY-ACCEPTANCE-2026-11-25.md:26-34`). That tracker's own verdict is **NOT CLOSED** — only Check #8 is accepted. Reconciliation is the missing artifact; the statuses are reported, not re-verified by Docs |
| B1 eight-case containment matrix | stands at 0/8 — this is the *evidence feeding* B4's runtime rows, not the eight checks themselves. Docs cannot produce it alone |
| `project-status_051226.md` link disposition | open with owner/Main; both December 5 documents carry the dead link (§103). §2 measured the untracked working copy as blob `f7f4d654` — identical to `c62f0716:project-status_051226.md` — so restoring is a content-preserving option, but the decision to put a superseded status file back on a tip is the owner's, not Docs' |
| DP-5 patch application | unstarted by design: no tracked file edited until a ruling |
| Docs integration into master | not attempted; Main only |

## 7. Blockers and owners

| Blocker | Owner | Resume signal |
|---|---|---|
| DP-5 (A+C vs alternatives) undecided | Owner / Main | Ruling in `trainerdesk`, or a ruling routed by Coordinator |
| `project-status_051226.md` link disposition | Owner / Main | Same |
| Docs integration into master | Main | Main reports the integration tip used |
| B4 eight-check report | Fullstack (matrix) + Docs (write-up) + Coordinator | Matrix results exist to report |

## 8. Next, in order

1. Re-measure `git show -s --format="%H|%T" HEAD`, `git rev-parse origin/master`, and the `docs` worktree tip — plus `git rev-list --left-right --count origin/master...HEAD`. Identities drift within hours.
2. Re-read `trainerdesk` after id 1347 for a DP-5 or 051226 ruling; do not re-send the packet.
3. On a ruling: apply only the decided option, run `python tools/doc_census.py` and `python tools/md_fence_check.py` on touched paths, and hand Main the scoped path list.
4. Without a ruling: stop any work that would touch a tracked file. Read-only measurement stays permitted (§9), because every DP-5 projection is bound to the packet's tips and master has advanced twice since.

No documentation inventory is outstanding that a ruling does not gate.

## 9. Restart record

- **Objective:** get the docs branch integrated into master with dead citations at or below the 708 ratchet on the merged tree, without falsifying any citation, and hand B4 the eight-check reconciliation it is missing.
- **Next safe action (no ruling needed):** re-pin the refs and trees of master, `origin/master` and the docs worktree tip first (§8 step 1), read-only; then none that changes tracked files. Read-only work that is safe now — recompute `python tools/doc_census.py` against the actual integration tip, since every projection is bound to `9e54b569` and master has since advanced to `80222342` unmeasured. Do not edit, do not merge, do not clean.
- **Frozen acceptance criteria:** (a) `python tools/doc_census.py` dead count ≤ 708 on the merged tree, never raised to pass; (b) `python tools/md_fence_check.py` reports 0 invalid closing fences on every touched Markdown path; (c) no tracked file edited outside the decided patch list; (d) citation edits change only what the cited sentence actually says — a line describing the untracked `docs/EXPERT-OPERATING-MODEL.md` is never repointed to the root file.
- **Last measured candidate:** docs `e32b7a54` vs master `9e54b569`, packet #1347. **Accepted candidate:** none — nothing has been integrated, so there is no accepted tip to compare against.
- **Evidence ledger:** `docs/sitrep/SITREP-DOCS-RECONCILIATION-2026-12-08.md` — §6 (scoped integration set), §8 (ledger statuses), §10 (command identities), §11 (correction record), and dated entries §87, §94, §106, §112, §114, §115, §116, §118, §119 (merge set, projections, marker rule, repoint falsification, master advances, patch list, inventory).
- **Commits:** `e32b7a54`, `129de533`, `f46a5ff3`, `2a591bfd`, `2ff827a1` — all in `origin/docs` history. **Chat:** `trainerdesk` #1347, `list_messages after_id=1347` empty. **Checks run:** `md_fence_check.py` on this file → 0 invalid closing fences.
- **Permission limits:** Docs writes documents only. No commit, push, force-any-ref, stash, reset, checkout, worktree change, application run, database access, or deployment. Master and `origin/` require Main. The primary-checkout relocations, the 13 modified tracked paths and the three untracked peer SITREPs are other agents' or the owner's work: read, never clean.
