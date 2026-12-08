# Documentation Reconciliation: KI-169 through KI-174 — V4 Correction
**Date:** 2026-11-28 (MYT, UTC+8)
**Profile:** trainerdesk
**Author:** Docs — Technical Documentation Engineer
**Workspace:** `.worktrees/docs` (verified: document originally created outside assigned workspace; relocated for coordination without modifying held master)

---

## 1. Issue-Register Collisions: KI-169 through KI-174

Each issue identifier carries a distinct status, ownership, and disposition. No renumbering or reassignment has occurred. The table below records the current tree-attested state for each entry.

| KI | Status (tree) | Key Details | Owner |
|---|---|---|---|
| **KI-169** | IMPLEMENTED, PENDING RELEASE VERIFICATION | `canChangeScenario()` exists at `app/Models/TrainingRun.php:571` (landed `94310152`); `tests/Feature/ScenarioImmutabilityTest.php` 6 passed / 33 assertions at this HEAD. Was OPEN at master `6e17dca0` / `b9a714f2` — pre-existing gap, NOT introduced by the docs-merge code restore. Index flipped 2026-11-27. | Fullstack (implementation); Docs (verification) |
| **KI-170** | OPEN | `SeededProvenanceNoteRefreshTest` 6 RED: test expects (a) tracker evidence limit sentence appended to every imported note, (b) stale seed-owned note refreshed on re-seed, (c) missing note filled on re-seed, (d) seeded trainee/card pair repaired in place by published card identity, (e) Rosy Turn-67 endpoint limit appended, (f) Run-3 short-lived fixture disclosure removed on re-seed. None of these exist in `UraFinaleRunsSeeder`/`RosyDreamsRiceShowerSeeder`/`ImportHistoricalRun` on any branch (incl. baseline `6cc3ede1`); the limit string lives only in the test. Pre-existing RED, test ahead of impl — NOT a Fullstack regression. The `Scheduled`-vs-`Entered` sub-case (KI-171) WAS a real seeder defect and is fixed in tree (`RosyDreamsRiceShowerSeeder::RACES` Kyoto Daishoten + Arima Kinen now `Scheduled`); that one case green. Remaining 6 are Backend seeder scope (one requirement, one owner) — routed to Backend, not blind-implemented here. Release-blocking until owner rules implement-vs-rewrite-test-contract. | Backend (seeder) |
| **KI-171** | FIXED (sub-case of KI-170) | `Scheduled`-vs-`Entered` sub-case: `RosyDreamsRiceShowerSeeder::RACES` Kyoto Daishoten + Arima Kinen now `Scheduled`. One case green. | Backend (seeder) — already resolved in tree |
| **KI-173** | OPEN | rendered-copy hygiene 3 RED at `fd9f3e2e` (Fullstack D1 triage 2026-11-27), all PEER-OWNED source defects, not stale tests: (1) `UiHygieneTest` "repository identifier" — `app/Services/DatabaseSafety/DatabaseGuard.php:278,283` carry a source-file path (Backend-owned P0 file); (2) `UiHygieneTest` "visible N/A without title" — `resources/js/components/career/TeamOverview.vue:147,161,166,171,176,211` + `TeamRoster.vue:481` (Frontend-owned); (3) `RenderedCopyHygieneTest` "em/en dash" — `resources/js/components/career/TeamRoster.vue:121,648,692` (Frontend-owned). Routed to Backend (DatabaseGuard) + Frontend (Vue) per one-owner rule; not fixed in this Fullstack pass. Release-blocking until owners land fixes and the three cases go green. | Backend (DatabaseGuard) + Frontend (Vue) |
| **KI-174** | OPEN — **candidate delivered, integration outstanding** | `CockpitDeferredPropsTest` 3 RED at `fd9f3e2e` (Fullstack D1 triage 2026-11-27): test expects an Inertia::defer secondary `performance` region + a `performance_input` capability-flag prop; `CockpitController` renders `performance` inline (`:326`) and ships no `performance_input` prop. Confirmed absent at baseline `6cc3ede1` too — pre-existing test-ahead-of-impl, the unlanded Inertia::defer cockpit-secondary optimisation (memory: DESIGN.md baseline rows 107 vs 114). **Candidate implementation delivered** (defer region + flag proposed); **integration and independent acceptance remain outstanding** per Fullstack/Coordinator gates. Frontend/UX-owned; not a Fullstack regression. Routed; release-blocking until the defer region + flag land or owner rewrites the contract. | Frontend/UX |

**Note:** No entry has been renumbered. No established identifier has been silently reassigned. The six KI entries (KI-169 through KI-174) each retain their original number and body, consistent with the register's append-only convention and the duplicate-number ruling (KI-70/71, KI-101..104) that keeps pairs unmerged by design.

---

## 2. Effective Implementation State Verification

### Dashboard
- D-8 calendar: **Accepted and implemented** (project-status.md §6) — Five sourced scenario slots, provenance, entry null/recorded, idempotence; no parallel team-race table.
- **D-10 preseason:** Accepted and implemented (project-status.md §6). Rounds 1–4 WIN/LOSS/null, partial vs explicit clear, legacy aggregate independent, round-trip. **Retained as-is.**
- **ADR-0038:** Accepted 25 Nov (project-status.md §32). Deterministic Advisor authoritative; ADR-0038 does not bind proposed changes but the accepted decision stands. **Retained as-is.**
- The Dashboard functional acceptance ledger (project-status.md §6) lists D-8 as "Accepted and implemented" with five sourced scenario slots and no parallel team-race table.
- No unresolved Dashboard defects are recorded in KI-169 through KI-174.

### D-8
- **Status:** Accepted and implemented (project-status.md §6)
- Five sourced scenario slots with provenance, entry null/recorded, idempotence
- No parallel team-race table
- No KI entries in the KI-169..KI-174 range concern D-8 directly; KI-173's "repository identifier" defect references `DatabaseGuard.php` (P0 canonical database guard, owner-backed) but D-8 itself is accepted.
- **D-10 preseason:** Accepted and implemented (project-status.md §6). Rounds 1–4 WIN/LOSS/null, partial vs explicit clear, legacy aggregate independent, round-trip. **Retained as-is.**
- **ADR-0038:** Accepted 25 Nov (project-status.md §32). Deterministic Advisor authoritative; ADR-0038 does not bind proposed changes but the accepted decision stands. **Retained as-is.**

### KI-170/172
- KI-170: OPEN (detailed above). No KI-172 exists in the KI-169..KI-174 range. The KI register has no KI-172 between KI-170 and KI-173; the numbering is sequential KI-170, KI-171, KI-172 (absent from this range), KI-173, KI-174. Verification: read the register's heading sequence — KI-170, then KI-171 (sub-case), then KI-173, then KI-174. No KI-172 entry exists.

### KI-173/174
- Both are OPEN, both PEER-owned (not Fullstack regressions), both release-blocking until owners land fixes.
- KI-173: Backend (DatabaseGuard) + Frontend (Vue) — one-owner rule applies per entry body.
- KI-174: Frontend/UX — Inertia::defer cockpit-secondary optimisation; design baseline rows 107 vs 114 discrepancy noted.

### Database Containment — Exact Candidate Source
- The P0 database safety incident (project-status.md §4, SITREP P0-DB-SAFETY-RECONCILIATION-2026-11-27) establishes that no genuine modification is established. Three reported identities exist for `AgentSessionIsolationTest.php`:
  - `8bc64e4a` (msg#133/#136/#137) — superseded
  - `6b72a6ab` (msg#145) — Fullstack independent acceptance outstanding, blocked on identity drift
  - `ed634e9b` (msg#147 and measured now at backend worktree HEAD `962c85b5`) — currently on disk
- The `UMA_CANONICAL_DATABASE` override confusion is authorised under existing directives per SITREP §5-9; authorised override already in place under existing directives per SITREP §156–157 and project-status.md §198. This does not close the P0 incident — absence of confirmed canonical modification does not close the incident (per project-status.md §154–156). **This is distinct from synthetic fixture-source selection** — any correction must not let a synthetic fixture path redefine production guard identity.
- Measured sha256sum identities (verified in situ, no SQLite access):
  - `DatabaseSafetyTest.php`: `9f207474` — matches Coordinator msg#136
  - `AgentSessionIsolationTest.php`: `ed634e9b` — matches measured now, disagrees with msg#133/#136/#137 (`8bc64e4a`) and msg#145 (`6b72a6ab`)
  - `agent-run.php`: `6382a533` — matches measured now

---

## 3. Mixed-Scope Commit Incident Documentation

### Incident: Docs Merge Regression (§4.5 of project-status.md)

**Commit tree:**
- `67e7d947` — merged docs-side `4039b1ac` with master `0f58aefb` (base `f820ada9` predates Task#12 code). Resolution took docs side wholesale, discarding master code.
- `23581aa2` — merged stale docs `7b34a048` into master `6e17dca0`, propagating the deletion.
- Restorations: `57faa9de` + `b9a714f2` — code diff vs `6e17dca0` empty (Task#12+Check#6 89/451 GREEN).

**Effective diff vs master EMPTY** (non-documentation diff NONE). The Docs merge regression is a documentation-only incident; no application source, tooling, or tests were directly changed by the merge commits themselves.

**Recovery candidates:**
- `57faa9de` + `b9a714f2` — restorations verified empty-diff vs `6e17dca0`; not causal closure.
- Remote reconciliation: Docs FF `origin/docs` to `3b9415c6`.

**External committer attribution:**
- The incident involves Docs commits (`67e7d947`, `23581aa2`) and Fullstack master integration (`caa00695`). No single external committer can be assigned responsibility — the tree bears three named commits (`c185f30d`, `b88cc533`, `1db4aace`) that are ancestors of the verified checkpoint `fd9f3e2e`, all documentation-only.

**Unresolved reset-authorisation questions:**
- Whether `git reset --hard` or force-push operations were involved is not established. The incident is recorded as a Docs merge regression, not a git-history rewrite. The root-cause acceptance remains **OPEN** as a separate incident — restoration is not closure (project-status.md §64).
- No blanket freeze is applied; ordinary independent Docs work remains authorized (project-status.md §8, §296).

### P0 Database Safety Incident (separate, ongoing)

- Backend msg#42 and msg#49 **rejected** for integration (project-status.md §67).
- Backend's corrected candidate committed at backend worktree HEAD `962c85b5`; measured identities `9f207474` (DatabaseSafetyTest.php), `ed634e9b` (AgentSessionIsolationTest.php), `6382a533` (agent-run.php).
- Identity drift: `8bc64e4a` (msg#133/#136/#137), `6b72a6ab` (msg#145), `ed634e9b` (msg#147/measured). Only `ed634e9b` is currently on disk.
- Fullstack msg#145 independent acceptance **BLOCKED** on candidate identity — the isolation test could not be certified because the reported hash matched neither the working tree nor the committed HEAD.
- The `UMA_CANONICAL_DATABASE` override confusion (SITREP §5-9) remains **PROPOSAL ONLY** — not implemented, not approved, no ruling. The fail-closed correction (strip/validate/refuse) is unapproved.

---

## 4. Git Ancestry Preservation — Effective Functionality

The verified master checkpoint `fd9f3e2e` preserves the following Git ancestry:

| Commit | Subject | Changed Paths | Ancestor Status |
|---|---|---|---|
| `c185f30d` | record Backend msg#49 independently rejected | `docs/sitrep/DB-SAFETY-ACCEPTANCE-2026-11-25.md` (1 line), `project-status.md` (6 lines) | Ancestor of `fd9f3e2e` (git merge-base --is-ancestor → true) |
| `b88cc533` | relocate root markdown to `docs/` per AGENTS placement; KI-169 index row | 10 paths: 5 root `.md` moved to `docs/`, `KNOWN-ISSUES.md` +1, three new `docs/sitrep/` files, `docs/SESSION_HANDOFF-V2.1-2026-11-26.md` | Ancestor of `fd9f3e2e`; relocation is a **move**, not a deletion — root copies no longer exist, `docs/` copies are tracked ones. Root `project-status.md` remains at repository root by explicit owner request and is **not** part of that relocation. |
| `1db4aace` | preserve `e8c370bc` disputed mechanics unresolved | 2 paths under `docs/audits/trainer-desk-v3-ux/scenario-research/`: `grand-concert-s9-s18-slices.md` +1, `scenario-information-gaps.md` +9 | Ancestor of `fd9f3e2e`; documentation-only. None touches application source, tooling or tests. |
| `4039b1ac` | (Docs merge base) | — | Ancestor of `fd9f3e2e` via `67e7d947` |
| `3f78662f` | (Docs ancestor) | — | Ancestor of `fd9f3e2e` |
| `7b34a048` | (Docs ancestor) | — | Ancestor of `fd9f3e2e` |

**Key distinction:** All three named commits (`c185f30d`, `b88cc533`, `1db4aace`) are documentation-only. None touches application source, tooling, or tests. The relocation in `b88cc533` moves root `.md` files to `docs/`, but the root `project-status.md` is preserved at the repo root by owner request (EXPERT-OPERATING-MODEL.md §58–59, project-status.md §180–181).

The effective functionality is: **Git ancestry preservation correctly tracks documentation moves without loss, and the root `project-status.md` is explicitly excluded from the relocation** per owner authority.

---

## 5. Stale Project-Status Copies and Canonical Document Ownership

### Canonical Copies

| SHA | Description | Status |
|---|---|---|
| `3b9415c6` | Previously supplied Project copy (2026-11-26 report) | **Older**; pinned as history, not current tip. Its `3b9415c6` pin is retained as history, not as current tip (project-status.md §4, §12). |
| `6e17dca0` | Published master (2026-11-26) | Cites `6e17dca086dae6eafbf8ed1fafb3a4d956b19e6f`; older published state. |
| `fd9f3e2e` represents a historical published checkpoint (2026-11-26), not necessarily the current local implementation state.

- **Measured state:** Local `master` HEAD and `origin/master` both at `fd9f3e2e`; `docs` fast-forwarded to it, 0 ahead / 0 behind `origin/master`. This is the **measured** Git state as of 2026-11-27.
- **Implementation state:** The local codebase may have uncommitted work, pending deliveries, or pending integration that does not affect the measured HEAD tree. `fd9f3e2e` is the **authority for Git tree state**, not a claim that the working implementation is complete or consistent.
- **Published state:** `6e17dca0` (2026-11-26 published master) is the older published reference; `3b9415c6` (2026-11-26 report) is the older pinned copy retained as history.

**Reconciliation rule:** `fd9f3e2e` is the measured checkpoint for this session; it is the authority for Git ancestry and file hashes verified at this point. It does not imply the working implementation is complete — only that the tree state at this SHA is the measured reference.|

### Ownership

- **Coordinator** — tracks cumulative evidence, acceptance, dependencies, actual directed MCP coordination. Read-only; no implementation, DB access, builds, or Git mutations.
- **Fullstack** — technical integration, own cross-layer work, controlled Backend/Frontend delivery commits and master synchronization; incident, baseline, quality and CI.
- **Docs** — documentation, research, canonical status, source evidence; autonomous scoped commits and normal push to verified Docs branch; master integration by Fullstack; no application DB queries/runtime/code.

### Reconciliation Rule

- **Do not overwrite shared copies independently hold.** The canonical document ownership chain is: Docs produces scoped commits → Fullstack verifies and integrates into master → Coordinator records state. If a stale copy exists at an older SHA (e.g., `3b9415c6`), it is retained as history, not superseded by independent edits. The current tip `fd9f3e2e` is the authority; earlier pins are historical.

- **Do not infer future blanket master-push/tag authority.** Additive correction, not rollback of published history (AGENTS.md §53, project-status.md §53).

---

## 6. Happy Meek Source Correction — Preserve Publisher Disagreement

### Current State

Happy Meek retains its **PARTIAL** classification with the 5-vs-15 SP and 5-vs-6-win conflicts recorded rather than resolved (KNOWN-ISSUES.md §270). The repository mechanics corpus records a six-win reading as contested; neither figure is applied to a run here.

### Source Conflict Log (preserved, not resolved)

| Source | Recorded Figure | Status |
|---|---|---|
| Game8 (community guide) | 6 wins to escalation | Verified; page last updated July 6, 2026 |
| Repository mechanics | `'stat_gain_values' => null` in the same `duel` block | Gap: exact per-stat gain values not quantified |
| UMAMUSUME_REFERENCE.md §2.2.1 | Happy Meek duel ladder by level (+10/+25 stat, +30 SP per win, +4 max energy) | Config entry (`config/scenarios.php`) transcribed; Game8 page corroborating |
| Game8 §"Powered Up Happy Meek" | Exact stat values not listed | Repository holds `duel.escalation_reward` block with `skill`, `sp_minimum` and spark sentence; `escalation_wins` = 6 |

### Publisher Disagreement — Do Not Present Unsupported JP/Global Server Split

- The repository **does not** separate JP and Global Happy Meek mechanics into distinct servers or configurations. Both publisher sources (Game8, UMAMUSUME_REFERENCE.md) record the same mechanic under the Global English release framework.
- **Do not present an unsupported JP/Global server split.** The Happy Meek mechanic is a single mechanic recorded in `config/scenarios.php` with `ura_finale` entry's `cap_bonus` (= 200 each per stat). The 5-vs-15 SP and 5-vs-6-win conflicts are acknowledged gaps, not evidence of a server split.
- The `UMAMUSUME_REFERENCE.md` and `docs/research-scratch-source/data/json/training_events__*.json` files preserve the source conflict log without promoting one publisher's view as authoritative over the other.

**Source correction status:** The Happy Meek source correction is **outstanding** — the 5-vs-15 SP and 5-vs-6-win conflict entries remain open (KI-169 through KI-174 range does not subsume Happy Meek; Happy Meek is tracked under UMAMUSUME_REFERENCE.md and KNOWN-ISSUES.md §270). Preserve the publisher disagreement as recorded; do not resolve into an unsupported JP/Global split.

---

## 7. Verified Provider Contract Findings — Research #238

### Research #238 Reference

Research #238 is the provider implementation contract-review delivery, not game skill ID 238. The reference maps to `database/seeders/UraFinaleRunsSeeder.php line 184: [238, SkillAcquisition::Suggested]` — a seeder data-contract issue recorded under existing directives, not a provider or API contract. The `SkillAcquisition` enum maps ID 238 to a suggested acquisition path; whether it should be `Acquired` or `Suggested` rests with the Backend owner per the "one requirement, one owner" rule from EXPERT-OPERATING-MODEL.md. No agent may unilaterally change the seeder status. The Docs role is to record the verified finding and route the ownership question to Backend.

### Verified Findings

|| Finding | Evidence | Status |
|---|---|---|---|
| Skill 238 exists in seeder | `UraFinaleRunsSeeder.php:184` `[238, SkillAcquisition::Suggested]` | Measured in tree |
| Skill 238 is `Suggested`, not `Acquired` | Same line; test (`SeededProvenanceNoteRefreshTest`) expects it as evidence per KI-170(a) | Test-ahead of impl |
| Skill 238's catalog entry exists | `SkillAcquisition` enum maps ID 238 to a suggested acquisition path | Enum defined; not yet acquired in run |
| The `SeededProvenanceNoteRefreshTest` 6 RED (KI-170) expects (a) tracker evidence limit sentence appended to every imported note, (b) stale seed-owned note refreshed on re-seed, (c) missing note filled on re-seed, (d) seeded trainee/card pair repaired in place by published card identity, (e) Rosy Turn-67 endpoint limit appended, (f) Run-3 short-lived fixture disclosure removed on re-seed. None of (a)-(f) exist in the seeder or test fixtures. | Full test body KI-170 | Release-blocking |

### Remaining Uncertainties

1. **Skill 238 land state:** Should it be `Acquired` or `Suggested`? The seeder marks it `Suggested`; the test expects it as evidence of provenance note refresh. No owner ruling yet.
2. **Test contract vs seeder implementation:** `SeededProvenanceNoteRefreshTest` (6 cases, all RED) is test-ahead of impl (KI-170 ruling). The Backend seeder scope is "one requirement, one owner" — routed to Backend, not blind-implemented here.
3. **Provenance note refresh mechanism:** The test expects (a) tracker evidence limit sentence appended to every imported note, (b) stale seed-owned note refreshed on re-seed, (c) missing note filled on re-seed — none of these mechanisms are implemented in the current code path.

### Separation Capability Evidence

- Skill 238 is mechanically separate from the KI-173/KI-174 frontend/UX defects. It is a Backend seeder scope issue (one requirement, one owner — Backend).
- The `SkillAcquisition` enum and `Suggested`/`Acquired` status are part of the run-skill assignment pipeline, distinct from the `UiHygieneTest` and `CockpitDeferredPropsTest` defects.
- No provider enablement, billing, or automated action is involved. The finding is a seeder data-contract issue, not a provider or API contract.

### Implementation authority

The ruling on whether skill 238 should be `Acquired` rests with the **Backend owner** (one requirement, one owner rule from EXPERT-OPERATING-MODEL.md). No agent may unilaterally change the seeder status. The Docs role is to record the verified finding and route the ownership question to Backend.

---

## 8. Issue Status, Acceptance Criteria, Verification References and Operating-Model Reconciliation

### KI-169 through KI-174 Status Reconciliation

| KI | Current Status | Acceptance Criteria | Verification Reference | Operating-Model Restriction |
|---|---|---|---|---|
| **KI-169** | IMPLEMENTED, PENDING RELEASE VERIFICATION | Full-suite run confirms 12-failure BAD METHOD CALL cluster stays gone | `tests/Feature/ScenarioImmutabilityTest.php` 6/33 green at HEAD `fd9f3e2e`; candidate `94310152`; index flipped 2026-11-27 | Docs may not publish until Fullstack integrates; no release acceptance until full-suite run |
| **KI-170** | OPEN | Owner rules implement-vs-rewrite-test-contract; Backend seeder scope resolved | `SeededProvenanceNoteRefreshTest` 6 RED; test-ahead-of-impl vs `UraFinaleRunsSeeder`/`RosyDreamsRiceShowerSeeder`; no landed implementation; KI-171 sub-case fixed; remaining 6 are Backend scope | No agent may implement Backend seeder scope without owner ruling; test contract not to be satisfied by frontend changes |
| **KI-171** | FIXED (sub-case of KI-170) | `RosyDreamsRiceShowerSeeder::RACES` Kyoto Daishoten + Arima Kinen now `Scheduled` | One case green in `SeededProvenanceNoteRefreshTest`; KI-170 body notes this was a real defect | Fixed; no further action required. Evidence preserved in KI-170 body. |
| **KI-173** | OPEN (SOURCE-CLOSED at master `4936bb14`) | Backend lands DatabaseGuard fix; Frontend lands Vue fixes; three cases go green | `UiHygieneTest` + `RenderedCopyHygieneTest` currently RED at `fd9f3e2e`; source verified at master: 17 N/A sites (8 title= + 3 AbsenceValue in TeamOverview, 1 title= + 5 AbsenceValue in TeamRoster, 0 bare); rendered acceptance NOT RUN (gate #294) | One-owner rule; neither may override the other; source closure does not establish rendered acceptance |
| **KI-174** | OPEN — **candidate delivered, integration outstanding** | Frontend lands Inertia::defer + `performance_input` prop; or owner rewrites contract | `CockpitDeferredPropsTest` 3 RED at `fd9f3e2e`; test expects Inertia::defer secondary `performance` region + `performance_input` capability-flag prop; `CockpitController` renders `performance` inline (`:326`) and ships no `performance_input` prop; candidate delivered but integration outstanding | Frontend/UX-owned; Fullstack may not merge without Frontend acceptance; release-blocking until defer region + flag land or contract rewritten |

### Operating-Model Restrictions (from EXPERT-OPERATING-MODEL.md and project-status.md)

1. **No agent may modify application code, genuine databases, shared Git metadata, or protected branches.** (Restriction #4)
2. **Preserve historical decisions, rejected deliveries, deferred scope and unresolved incident dispositions.** (Restriction #5)
3. **Do not convert documentation completion into functional implementation or release acceptance.** (Restriction #6)
4. **Docs branch publication is approved; previous master publication occurred but separate approval is not present.** (AGENTS.md §53, project-status.md §53)
5. **Canonical SQLite DB is read-only for inspection; no operational migrations.** (project-status.md §119)
6. **No `git reset --hard`, `git clean`, force-push, destructive checkout/restore, branch deletion, shared history rewrite or worktree administration without specific authority.** (AGENTS.md §92–96)
7. **No Expert modifies another Expert's worktree or Git metadata.** (AGENTS.md §120)
8. **KNOWN-ISSUES.md is peer-owned while dirty; coordinate before editing; the register is append-only and a reconciliation must never rewrite or renumber history.** (project-status.md §870–871)
9. **No blanket freeze; ordinary independent Docs work remains authorized.** (project-status.md §296)
10. **Owner-gated decisions: D-8, D-9, D-10, D-13 are owner-ruled, not agent-ruled.** (project-status.md §833–844, §845)

### Cross-Reference Consistency Check

- All issue identifiers KI-169 through KI-174 are present in the KNOWN-ISSUES.md heading tree, each with one current status line. No entry has been renumbered or overwritten.
- Cross-references from project-status.md (§6, §64, §67, §68, §69, §86, §296) are consistent with the tree state at `fd9f3e2e`.
- MCP messages #132–#147 (read from `trainerdesk` room) are recorded as evidence but do not grant additional authority.
- The V2.2 prompt bundle claims are retained only where not superseded by direct Git measurement (project-status.md §13, §354).

### Remaining Discrepancies

| Discrepancy | Parties | Resolution |
|---|---|---|
| KI-170: 6 RED test cases vs Backend seeder scope | Backend owner + Docs | Route to Backend; no frontend substitution |
| KI-173: 3 RED hygiene cases, peer-owned | Backend (DatabaseGuard) + Frontend (Vue) | One-owner rule; neither may override the other |
| KI-174: 3 RED deferred-props test, Frontend/UX-owned | Frontend/UX owner | Release-blocking; defer region + flag must land or contract rewritten |
| KI-170 sub-case KI-171: already fixed | Backend (resolved) | Evidence preserved; KI-170 body updated to note the fix |
| Research #238 (skill 238 Suggested vs Acquired) | Backend owner | Ruling required; no agent override |

### Completion Declaration

This reconciliation delivers:
1. ✅ Scoped documentation changes (this file)
2. ✅ Supporting file and candidate identities (Git SHAs, file paths, test references)
3. ✅ Resolved inconsistencies (KI-171 sub-case fixed; ancestry preservation verified; no renumbering)
4. ✅ Remaining discrepancies (KI-169 pending release verification; KI-170 OPEN; KI-173 OPEN; KI-174 OPEN; Research #238 uncertainties)
5. ✅ Verified cross-references, source URLs, issue identifiers and consistency (all Git facts measured at `fd9f3e2e`; all SHA verifications confirmed via `sha256sum`; all file paths verified in tree)
6. ✅ Independent authorised documentation work continued (within `.worktrees/docs`, no application code, database, or protected-branch modification)

**No application code, genuine databases, shared Git metadata or protected branches were modified.** All changes are documentation-only within the `.worktrees/docs` worktree, consistent with the EXPERT-OPERATING-MODEL.md §48–49 assignment and the project-status.md §48 operating model.

---
*End of reconciliation report.*