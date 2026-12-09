# DISPOSITION — TECH-013 / TECH-014 per-prop enumeration (Frontend, ASG-FRONTEND-01)

**Author:** Frontend (session `mvs_38c935f2235847498597b6401d33308d`).
**Date:** 2026-12-09.
**Candidate of record:** `master` `8022234287c47cbafbb46b9b8c9288695da3a222`, tree `44cf906fc38aec423f87dcd5bca8a76496250750`. Re-measured this session with `git rev-parse HEAD`; `origin/master` is the same commit. Every `file:line` below was read at this candidate.
**Authority:** read-only analysis. Assignment `ASG-FRONTEND-01` in `.scratch-uma/coordinator-a1-20261209/ASSIGNMENTS-20261209.md:53-69`. Writer ownership: none for this slice; this file is the whole deliverable.
**Independent reviewer:** Fullstack.
**This is a recommendation list, not a ruling, and not an implementation.** Nothing in `resources/js`, `app`, `routes` or `tests` was edited by this slice.

Standing position unchanged: Trainer Desk v3.0.0 is **NOT QUALIFIED**. Hold #234 and gate #294 active, B1 0/8, D2 unauthorised, P0/S1 in force. This document is a disposition list, not qualification evidence, and it authorises no UI change.

---

## 1. Method

`git grep` at the candidate over `app/Http/Controllers` for each payload key, and over `resources/js` for each key with PHP word boundaries (`\bkey\b`, so a quoted access such as `props['key']` still matches). Consumption was tested **per page**, not per repository: two props in this set share a name with a consumed prop on a different page (`scenarioCaps`, `forwardUrl`, `scenarioLabel`, `scenarioPending`, `roster`, `team_race_countdown`), so a repository-wide hit is not evidence of consumption and a repository-wide miss is not evidence of absence-of-the-fact.

Three indirection paths were checked on every page before a consumer was called "none": `usePage(...)` (dynamic `page.props` read), `$attrs` / `v-bind="$attrs"`, and a `v-bind="props"` spread. Pages carrying any of them: `Snapshot/Setup.vue` (`usePage` at `:183`, for a different purpose). The other eight pages carry none.

Each payload key was also bound to the page by reading its own `Inertia::render(...)` call, rather than inheriting the register's page column: `SnapshotController.php:69` (Setup) vs `:137` (Review); `CockpitController.php:281` (Cockpit) vs `:203` (TeamEdit); and the single-render controllers.

## 2. The stale counts, quoted, and corrected

Quoted verbatim from the registers:

| Source | Stated |
|---|---|
| `docs/audits/2026-11-28-technical-review/findings-register.md:438` | heading: "TECH-013 \| **Ten Inertia props** are produced and never consumed" |
| `docs/audits/2026-11-28-technical-review/findings-register.md:650` | "Ten Inertia props produced, never consumed" |
| `docs/audits/2026-11-28-technical-review/README.md:30` | "**ten Inertia props** are computed server-side and never consumed by any page" |
| `docs/audits/2026-11-28-technical-review/README.md:61` | "Ten Inertia props produced and never consumed" |
| `docs/audits/2026-11-28-technical-review/root-cause-analysis.md:96` | "ten props are computed server-side and never rendered" |
| `docs/audits/2026-11-28-trainerdesk-m4-002/errata-additive.md:9` (E-2) | "Title says ten Inertia props; the table enumerates **12 props**; **11 are genuinely unconsumed**" |
| `docs/audits/AUD-20261208-UX-001.md:426` | "The register says \"ten props\"; **eight** are named here ... Of the register's **eleven** prop/page pairs, **six** were checked directly and **five** were not" |
| `docs/audits/AUD-20261208-UX-001.md:840` (A18) | "8 verified by name; the register says \"ten\" and lists eleven pairs, of which six were checked directly" |
| `docs/audits/AUD-20261208-AUD-001.md:172` | "`TECH-013` prop-count wording: \"Ten props\" / 7 enumerated / \"Six of eleven\" in one section." |

Corrected at `80222342`:

- **The title's "ten" is wrong.** The register's own table is **11 rows carrying 12 props** — the `Career/TraineeProfile` row carries two (`scenarioLabel`, `scenarioPending`). "Eleven pairs" (UX-001:426, :840) is the correct figure and is preserved; "ten" and "7 enumerated" (AUD-001:172) are not.
- **11 of the 12 props are unconsumed, and exactly one is consumed.** `roster` is declared and read by `Snapshot/Setup.vue:39` and `:90` (`props.roster.map(...)`), from `SnapshotController.php:81`, which the page's own docblock at `Setup.vue:29-32` records as the N3.31/TD-07 wiring. It is excluded from the table below. This is why `errata-additive.md:9`'s "11 are genuinely unconsumed" is the one quoted figure in the list above that survives — the defect is in the title it corrects, not in the correction.
- **UX-001:426/:840's "eight ... confirmed" understates by three.** The eight named there are correct, and three more of the register's twelve are also unconsumed at this candidate: `statusNotice`, `scenarioLabel`, `scenarioPending`. The "six of eleven pairs checked" limitation no longer applies: all 11 pairs and all 12 props are checked here.
- The register's stale line citations are corrected in the table: `CockpitController.php:286/290` → `:289/:293`; `TimelineController.php:83` → `:84`; `SnapshotTraineeIdentityTest.php:75` → `:76`; `SeededProvenanceNoteRefreshTest.php:294-295` → `:297-300`; `SnapshotEntryTest.php:49-51` → `:49-52`; `TeamRaceCountdownTest.php:122-135` → the assertion is `:135`. The `TraineeProfileController` and `BuildTargetController` rows cited no line; they are `:175,:176` and `:78`.

## 3. Per-prop table (11 rows)

"Consumer = none" means: zero references in that page file at this candidate, with the three indirection paths in §1 checked. Every row's payload key was confirmed against the page its own `Inertia::render` call names.

| # | Prop | Payload site | Consumer site, or none | Recommendation |
|---|---|---|---|---|
| 1 | `team_race_countdown` (Cockpit) | `CockpitController.php:289` (value hoisted from `:275`, `$team['team_race_countdown'] ?? null`) | **none** in `Career/Cockpit.vue` (0 hits; page reads team data through `scenario.team` at `Cockpit.vue:767`) | **Delete both halves.** The fact already renders on the Team screen through the nested `team` payload (`TeamEdit.vue:69` → `TeamOverview.vue:229-230`), so nothing is lost. Test half pins this key on `component('Career/Cockpit')`: `TeamRaceCountdownTest.php:39,59,73,134,151,167` and `ObservedMemberCountTest.php:217` — re-point to the nested path or delete with the key. |
| 2 | `finals_countdown` (Cockpit) | `CockpitController.php:293` | **none** in `Career/Cockpit.vue` (0 hits) | **Delete both halves.** Same value is already shipped as `advisor.finale` (`CockpitController.php:942`, `$advice->finale_context`), which the page reads at `Cockpit.vue:307` and renders at `:1096`; the key is a second channel for one fact. Test half: `TeamRaceCountdownTest.php:135`. |
| 3 | `forwardUrl` (LegacySelect) | `LegacySelectController.php:229` | **none** in `Career/LegacySelect.vue` (0 hits) — the page hardcodes `form.next = 'deck'` at `LegacySelect.vue:418`, and the controller branches on the literal at `:272` | **Consume.** The only prop here whose deletion would freeze the drift: the destination would remain written in two files (`route('career.deck')` at `:229` and the literal at `:272`/`:417`). No test pins it. Note `BuildTargetController.php:107`'s same-named prop is a different prop and *is* consumed (`BuildTarget.vue:96,:736`) — do not touch it. |
| 4 | `raceFatigue` (RaceDecision) | `RaceDecisionController.php:94` (`raceFatigueSection()` at `:143`) | **none** in `Career/RaceDecision.vue` (0 hits for `fatigue`, case-insensitive) | **Consume.** No other payload carries this reading and the page has no fatigue display at all, so deleting it removes the fact from every screen. The controller's own comment at `:88-93` states the intent ("the frontend prints the absence rather than counting rest turns"), which the page does not do. Test half: `CareerRaceDecisionTest.php:733,752`. If the owner rules the panel out of scope, the fallback is delete both halves. |
| 5 | `statusNotice` (ScenarioSelect) | `ScenarioSelectController.php:55` | **none** in `Career/ScenarioSelect.vue` (0 hits; the only `status` text is the static `Saving your choice…` at `:230`) | **Delete both halves**, diverging from the register's stated preference for "consume": `flash.status` already renders on every page (`AppLayout.vue:86` → `:653`), so consuming this prop too would announce one message in two live regions. Test half: `CareerScenarioSelectTest.php:400,420,428` — the test title asserts "the step renders itself (N3.27)", which is **false at this candidate**. |
| 6 | `position_labels` (Snapshot/Setup) | `SnapshotController.php:107` (`positionLabels()`) | **none** in `Career/Snapshot/Setup.vue` (0 hits for `position_labels`; `positionErrors` at `:185` is validation output, not this table) | **Delete both halves.** It is a 72-entry table (asserted `->has('position_labels', 72)`) with no reader and no page-side label computation to replace. Test half: `SnapshotEntryTest.php:49-52`. Fallback if the owner wants the readable position on step 4: consume, as the controller comment claims. |
| 7 | `scenario_full_label` (Snapshot/Review) | `SnapshotController.php:144` | **none** in `Career/Snapshot/Review.vue` (0 hits for `scenario`, `subtitle`, `full_label`) | **Delete both halves.** The short label already renders through the `fields` rows (`SnapshotController.php:301`, key `scenario`), and the page's comment-claimed "subtitle under the read-back" does not exist. Test half: `SnapshotTraineeIdentityTest.php:76`. Fallback: consume if the owner wants the client's long banner name. |
| 8 | `standard_schedule` (Timeline) | `TimelineController.php:84` | **none** in `Career/Timeline.vue` (0 hits for `standard_schedule`) | **Delete both halves.** It duplicates `reference['schedule']` from the adjacent line `:83`, and the page hands the whole `reference` to `CareerReferencePanel` (`Timeline.vue:89`, `:278`). Tests: `CareerReferenceEnrichmentTest.php:149`, `SeededProvenanceNoteRefreshTest.php:297-300` — re-point to `reference.schedule.*` or delete. |
| 9 | `scenarioLabel` (TraineeProfile) | `TraineeProfileController.php:175` | **none** in `Career/TraineeProfile.vue` (0 hits; the page declares `scenarioLinks` at `:107` and renders it at `:462`) | **Delete both halves.** The step rail's scenario chip already reads `choices[0].value` (`SetupLayout.vue:76`), which `SetupDraft::summary()` supplies, so this is a second path to a displayed fact. No test pins it for this page. |
| 10 | `scenarioPending` (TraineeProfile) | `TraineeProfileController.php:176` | **none** in `Career/TraineeProfile.vue` (0 hits) | **Delete both halves**, same reasoning as row 9. No test pins it for this page. |
| 11 | `scenarioCaps` (BuildTarget) | `BuildTargetController.php:78` | **none** — the only occurrence in `Career/BuildTarget.vue` is the comment at `:71`, which is not consumption | **Delete both halves.** The register's own instruction is "should simply be deleted". Caveat the reviewer should weigh: `CareerBuildTargetTest.php:159,182,184` uses the shipped value as a **contrast oracle** (`$props['caps'] !== $props['scenarioCaps']`), so the test half is a rewrite (compare `caps` to a fixture/literal), not a deletion. Not the LegacySelect `scenarioCaps` (`LegacySelectController.php:162`), which **is** consumed at `LegacySelect.vue:92,717`. |

## 4. Rows marked `unknown`

**None.** Every one of the 11 props has a statically determinable answer at this candidate, so the assignment's stop/handback condition is not triggered and nothing was guessed. The two cases that came closest, and why they resolved:

- `team_race_countdown` — the value *is* rendered, but on `Career/TeamEdit` via `TeamOverview.vue:229`, not on `Career/Cockpit`; `Cockpit.vue` contains no `TeamOverview` mount and no `:team=` binding. Determinate: the Cockpit top-level prop is unconsumed.
- `scenarioLabel` / `scenarioPending` — `CareerLayout.vue:23,69` does read a `scenarioLabel` prop, but `TraineeProfile.vue` never passes or references it (0 hits, and it mounts `SetupLayout` at `:245`, not `CareerLayout`). Determinate: unconsumed for this page.

## 5. Consequences the owner should see

- **2 consume, 9 delete both halves.** The nine deletions are individually argued above; they are not a blanket ruling, and rows 4, 6 and 7 each carry a named consume fallback where the owner's intent may differ from the source.
- **TECH-014 shrinks with TECH-013.** Nine of the eleven rows have a test half pinning the key. Deleting the payload without the assertions leaves tests asserting a removed contract; the register's TECH-014 table needs the same edit for rows 1, 2, 4, 5, 6, 7, 8, 11. Rows 3, 9, 10 have no test half.
- **Two producer comments are now false at this candidate** and should be corrected by whoever owns them: `ScenarioSelectController.php:52-54` ("the step renders its own notice") and `SnapshotController.php:140-143` ("printed under the read-back as a subtitle"). `CockpitController.php:282-284` ("exposed at cockpit top level so the Team screen and the Cockpit never diverge") is true of the Team screen only.
- **`SetupLayout.vue:35-37` self-declares the shared `choices` prop as "Accepted and unused" while `:76` reads it.** That is a docblock defect adjacent to this set, recorded not ruled. It does not change any row above.

## 6. Verification receipt

Read-only; no functional run, and no browser or rendered check — gate #294 / Hold #234 and B1 0/8 forbid it.

```
git rev-parse HEAD          -> 8022234287c47cbafbb46b9b8c9288695da3a222
git rev-parse HEAD^{tree}   -> 44cf906fc38aec423f87dcd5bca8a76496250750
git rev-parse origin/master -> 8022234287c47cbafbb46b9b8c9288695da3a222
git status --porcelain -- resources/js app routes   -> (empty)
```

The only `tests/` paths dirty in the shared working tree are `AgentSessionIsolationTest.php`, `IsolatedDatabasePolicyTest.php`, `browser-isolation-contract.spec.ts` and untracked `ListItemParentageTest.php`. **None is this slice's**; they were present before it and were not touched. This slice wrote exactly one file: this document.

## 7. Stop / handback

Not triggered — no row required `unknown`. Handback to Fullstack for independent review, then to the owner per prop. Nothing here may be executed before the owner rules, and no ruling is claimed.

---

## 8. Dated supersession (2026-12-10) — do not read §3's recommendations as current

Owner ruling `TD-TECH013-014-REVISED-DISPOSITIONS-20261210` supersedes **two** of §3's recommendations. This section is appended rather than rewriting §3, because §3's producer/consumer citations are the source-level evidence the ruling rests on.

| Row | §3 said | Ruling now | Basis |
|---|---|---|---|
| 5 `statusNotice` | Delete both halves | **REMOVE — unchanged intent, now executed.** Producer and its false comment gone; consumer completed on the shared `flash.status` channel; N3.27 assertions retargeted, not dropped. | `ScenarioSelectController.php` (pre-change `:52-55`), `HandleInertiaRequests.php:70-76`, `AppLayout.vue:86,653` |
| 6 `position_labels` | **Delete both halves** | **RETAIN AND CONSUME — unconditional deletion REJECTED.** Setup now renders the readout from the server table. | Approved plan `docs/plan/trainerdesk-complete-uiux-implementation-plan-2026-11-20.md:752-759` (N3.32) |
| 7 `scenario_full_label` | **Delete both halves** | **RETAIN AND CONSUME — deletion REJECTED unless a later explicit owner decision supersedes U-03.** Review now prints the client banner name. | `S1.4`; Rice Shower Round 8 reconciliation |

Implementation receipts, each of the three dispositions recorded individually: `docs/sitrep/SITREP-TECH013-TECH014-REVISED-DISPOSITIONS-2026-12-10.md` — branch `tech-013-014-prop-disposition`, worktree `.worktrees/tech-013-014`.
