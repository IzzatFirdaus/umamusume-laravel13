
**Status correction (2026-11-10, S-RS-COMPLETE-1 close-out):** every KI the file names, one current
status each. The tree is the authority; where the body has drifted from it, the line below records
the tree's state and the body keeps its history. Duplicate-numbered pairs (KI-70/71/101/102/103/104,
two distinct bodies each, and KI-142's blank-line twin) keep their numbers by design and appear once
here because the pair shares one status. 2026-11-18 (roadmap slice 4.1): re-measured 116 body headings / 110 distinct ids; the six pairs stay unmerged by ruling — the register is append-only and each pair shares one index status, so merging would delete history without owner approval.

KI-57 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-58 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-59 CLOSED — fixed by branch, not by deletion: `catalog-detail.spec.ts:271-281` now asserts `if (frame.count() === 0) { img count 0 } else { alt="" / src matches / no anchor }`, which is exactly the state-aware contract this entry asked for, so a populated mirror and an empty one can both pass. The surviving `:250` assertion targets an anchor around the frame (`a img`), not the frame's presence (measured 2026-11-17, S2 P6).
KI-60 CLOSED — does not reproduce: `php artisan migrate:status --no-ansi` reports 0 Pending on database/database.sqlite (measured 2026-11-17, S2 P6); the four migrations named in this body have run
KI-61 CLOSED — does not reproduce: career-preflight.spec.ts no longer drives an empty-body PUT (it waits on the deck PUT at :109); the enum-backing error is absent (measured 2026-11-17, S2 P6)
KI-62 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-63 CLOSED — spa.ts progress:false + VisitProgressBar role="status" replacement (in tree pre-dispatch; verified against tree this session)
KI-64 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-65 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-66 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-67 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-68 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-69 CLOSED — does not reproduce: playwright.config.ts:18 now pins DB_DATABASE to SCRATCH_DATABASE imported from global-setup, port default 8123 not 8127; the shared-dev-file harness this entry describes is gone (measured 2026-11-17, S2 P6)
KI-70 TERMINAL — accepted process hazard, not a code defect: concurrent sessions still share one worktree, and AGENTS.md §9 now carries the scratch-directory, one-Pest-process and session-private-harness rules that answer it (2026-11-17, S2 P6)
KI-71 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-72 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-73 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-74 TERMINAL — accepted as a class: the contended-box law is now enforced by the pre-flight in AGENTS.md §9 and tools/gate-preflight.php; this remains the governing rule, not a defect to fix (2026-11-17, S2 P6)
KI-75 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-76 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-77 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-78 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-79 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-80 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-81 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-82 CLOSED — b637cec2 parser retitles final_live to "Grand Concert" at the normalisation layer (KI-71 precedent); dev row retagged via reparse; engine-owned orphan 409 removed per that precedent; parser test pins the committed body; all three register locations reconciled 2026-11-12 (the phase-3 ledger and the detailed entry both still read OPEN)
KI-83 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-84 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-85 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-86 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-87 CLOSED — b637cec2 both halves: reader selects shared-inclusive via forScenario, label per-scenario from config; deterministic orderByRaw keeps the scenario-own Final the subject
KI-88 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-89 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-90 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-91 CLOSED — Skills planner door in Where to go, Cockpit.vue:578 (peer landing; verified in tree this session)
KI-92 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-93 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-94 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-95 CLOSED — 8f45e552 import_label provenance line (S-RS-REMAINING-1 slice 1.9)
KI-96 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-97 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged; index corrected 2026-11-17 (S2 P3): body: OPEN with root cause proven by reading; index records CLOSED. If the fix is not landed, reopen with a commit ref.
KI-98 FIXED-IN-TREE — pre-dispatch register state; outside this dispatch's scope, unchanged; index corrected 2026-11-17 (S2 P2): body carries FIXED IN TREE, NOT LANDED (this entry, below)
KI-99 FIXED-IN-TREE — pre-dispatch register state; outside this dispatch's scope, unchanged; index corrected 2026-11-17 (S2 P2): body carries FIXED IN TREE, NOT LANDED (this entry, below)
KI-100 TERMINAL — accepted limitation: the 22 undecoded objective rows are disclosed on screen by owner ruling 4a, which chose disclosure over inference; the gap is tracked here by design (2026-11-17, S2 P6)
KI-101 CLOSED — both halves: refresh counter 6c1c2b5d (merge of owner-decisions/KI-101-refresh, classification (a) test-side); staleness refusal ddd8c619 (B.1)
KI-102 CLOSED — bd0a8693 status pass; .env.example half closed 3253b8ea
KI-103 CLOSED — premise withdrawn: saved?: number[] declared and used in all seven wizard pages (bd0a8693 register correction)
- KI-104 CLOSED 2026-11-18 — both halves: code landed 005561c1 (2026-10-25, empty diff vs HEAD), and ADR-0027 accepted under the owner's delegation of the same day
KI-105 CLOSED — (a) push landed this session: origin/master advanced b16a7a50 -> ad3f8f40, `git rev-list --count origin/master..master` = 0 at close; (b) ddd8c619 session-private harness defaults plus stale-bundle refusal
- KI-106 OPEN — ratchet re-measured 2026-11-18: 808 at HEAD, 348 working tree (peer doc batch closes 460 at next commit); followable citations repointed; see body note. N0.5 2026-11-20: the peer doc batch landed at e1c43ae1 and `python tools/doc_census.py` now reports ratchet 528 <= 708; the index stays OPEN until the N0.6 committed-tree quote closes it.
KI-107 CLOSED — does not reproduce: CLAUDE.md:12 and :257 no longer cite the two absent files as if they existed; :12 records the fold into GOVERNANCE.md and :257 forbids adding CLAUDE.local.md (measured 2026-11-17, S2 P6)
KI-108 CLOSED — d662864b + e66d47c7: SLICE-RECORDS NUL region re-encoded, 0 NULs verified byte-exactly at HEAD
KI-109 CLOSED — 6a1c9227: analysis_output.txt/base_veteran.vue deleted at 5d88a88c; dated note appended
KI-110 TERMINAL — pre-dispatch register state; outside this dispatch's scope, unchanged; index corrected 2026-11-17 (S2 P2): body: ACCEPTED LIMITATION (documented)
KI-111 CLOSED — 1f5f5d76 + 0563f1de: four real mistagged closers stripped; md_fence_check 0 invalid in 209 files
KI-112 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-113 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged
KI-114 CLOSED (2026-11-18) — refuted by measurement: both browser files green at a session-private harness (32 passed, `support-deck.spec.ts` 13/13 and `career-legacy-deck-steps.spec.ts` 19/19). The premise that the specs drive retired controls does not hold: every selector resolves to a live site (`Level for ${label}` `SupportSlot.vue:221`, `name="rarity"`/`name="query"`/`#deck-picker-results` `Support/Builder.vue:443-494`), and the earlier static read had searched `Career/DeckSelect.vue` + `CardPicker.vue` only. Three stale spec premises were repaired: `BaseSelect` now re-emits `change` so the category-changed Spark case asserts prevention, the picker's keyboard accept prints the committed value, and the save focuses from `onFinish` (a disabled button cannot take focus)
KI-115 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged; index corrected 2026-11-17 (S2 P2): body: CLOSED - does not reproduce
KI-116 CLOSED (2026-11-18) — the missing half landed: `SupportCardEffects::forLevel()` exists and `DeckAnalysis.php:109` uses it for every slot that records a level; the unrecorded-slot behaviour (catalogue maximum) is the disclosed absence `ADR-0029` D2 authorises, not a gap. `DeckAnalysisReachedEffectsTest` pins both branches. `ADR-0029` A-0.5 (the numerator column) is what unblocked this, at `550fd542`
KI-117 CLOSED — does not reproduce: migration 2026_10_25_130000_add_card_level_to_deck_slots_table.php adds `card_level`, DeckSlot #[Fillable] and casts carry it, and ADR-0015/SupportSlot surface it (measured 2026-11-17, S2 P6)
KI-118 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged; index corrected 2026-11-17 (S2 P2): body: CLOSED 2026-11-10 (S-RS-REMAINING-1 slice 0.3 status pass)
KI-119 CLOSED (2026-11-18) — superseded by KI-133's per-member shape: the run-level `current_spirit` column this entry asked for was explicitly withdrawn, and the per-member `current_spirit_proxy` prop on `UnityCupPanel.vue:87` is the shipped surface. No migration is owed; the gauge maximum stays unmodelled because no source publishes one (KI-133 body)
KI-120 CLOSED — pre-dispatch register state; outside this dispatch's scope, unchanged; index corrected 2026-11-17 (S2 P2): body: CLOSED 2026-11-10 (S-RS-REMAINING-1 slice 0.3 status pass)
KI-121 CLOSED-WONTFIX — ruled out at filing; does not reproduce
KI-122 CLOSED-WONTFIX — ruled out at filing; does not reproduce
KI-123 CLOSED-WONTFIX — ruled out at filing; does not reproduce
KI-124 TERMINAL — accepted limitation per this body: a turn-level banner and a card-avatar list are both migrations needing an ADR; wonfix at next audit unless the owner schedules the schema
KI-125 CLOSED-WONTFIX — R8 declined; roster reopens only if R8 reopens
KI-126 CLOSED-WONTFIX — R8 declined; roster reopens only if R8 reopens
KI-127 CLOSED (2026-11-18) — the fix landed at `1119e437` and this index row was never flipped: `TeamRaceFacilityPanel.vue` root is `class="card p-3"` with an `h2` capsule header, and `tests/browser/team-race-facility-panel.spec.ts` passes 2/2 at this HEAD including the axe scan. The panel is a dead registration (no scenario enables `team_race_facility`), so the composed-surface pin stays deferred as the body note records
KI-128 CLOSED — Delete moved to its own footer door /training-runs/{run}/delete (C6b.3 lineage, peer landing); delete flow green in this session's cockpit-forms walk
KI-129 CLOSED — affirmed 2026-11-10 per owner dispatch: the capsule is intentional on the scenario section, DESIGN.md:497 sanction stands; extension and removal rejected. No code change
KI-169 IMPLEMENTED, PENDING RELEASE VERIFICATION — `canChangeScenario()` now exists at `app/Models/TrainingRun.php:571` (landed `94310152`); `tests/Feature/ScenarioImmutabilityTest.php` 6 passed / 33 assertions at this HEAD. Not independently re-measured in a clean release run and not release-qualifying until a full-suite run confirms the 12-failure BAD METHOD CALL cluster stays gone. Was OPEN at master `6e17dca0` / `b9a714f2` — pre-existing gap, NOT introduced by the docs-merge code restore. Index flipped 2026-11-27; body below keeps the original filing. See docs/sitrep/CHECK7-FAILURE-TRIAGE-2026-11-26.md.
KI-170 OPEN — `SeededProvenanceNoteRefreshTest` 6 RED: seeder note features unlanded. Filed 2026-11-27 (Fullstack D1 triage at `fd9f3e2e`). Test expects (a) tracker evidence limit sentence appended to every imported note, (b) stale seed-owned note refreshed on re-seed, (c) missing note filled on re-seed, (d) seeded trainee/card pair repaired in place by published card identity, (e) Rosy Turn-67 endpoint limit appended, (f) Run-3 short-lived fixture disclosure removed on re-seed. None of these exist in `UraFinaleRunsSeeder`/`RosyDreamsRiceShowerSeeder`/`ImportHistoricalRun` on any branch (incl. baseline `6cc3ede1`); the limit string lives only in the test. Pre-existing RED, test ahead of impl — NOT a Fullstack regression. The `Scheduled`-vs-`Entered` sub-case (KI-171) WAS a real seeder defect and is fixed in tree (`RosyDreamsRiceShowerSeeder::RACES` Kyoto Daishoten + Arima Kinen now `Scheduled`); that one case green. Remaining 6 are Backend seeder scope (one requirement, one owner) — routed to Backend, not blind-implemented here. Release-blocking until owner rules implement-vs-rewrite-test-contract.
KI-173 CLOSED 2026-12-03 — rendered-copy hygiene 3 RED at `fd9f3e2e` (Fullstack D1 triage 2026-11-27), all three verified fixed at composed candidate `ad23a8d5`: (1) `DatabaseGuard.php:274` `targetsCanonical()` returns bool with no rendered path at former 278/283; (2) every `TeamOverview.vue` unrecorded-value branch carries a `title` (153,160,167,172,177,182,217) or the shared `AbsenceValue.vue` reason (194-198,222-228), no bare `class="v na"` text left; (3) the four U+2013/U+2014 in `TeamRoster.vue` sit at 15,28,186,327 in comment prose only, none rendered. Closed by line-referenced source inspection, not execution (four-test exception spent, `UiHygieneTest` broad run under gate #294); D2 re-confirms mechanically.
KI-174 CLOSED 2026-12-03 — `CockpitDeferredPropsTest` 3 RED at `fd9f3e2e` (Fullstack D1 triage 2026-11-27) verified fixed at `ad23a8d5`: `CockpitController.php:338` ships `performance_input` => `acceptsPerformanceObservations()`, `:339` ships `Inertia::defer(..., 'cockpit-secondary', true)`; all three test cases have matching implementation surfaces. Closed by source inspection, not execution (four-test exception spent, gate #294); D2 re-confirms mechanically.
KI-175 OPEN — `career-cockpit.spec.ts:501` final assertion gets 0 `getByText('Recommended',{exact:true})` on `/training` (filed 2026-12-03 at composed candidate `a806550b`). Pre-existing at master `8e52247f`: `TrainingDetail.vue`, `TrainingDecisionController.php`, `TrainerAdvisor.php`, `TrainingRun.php` all byte-identical, and the same locator failed identically at c2 `d378b0aa`. Cockpit half of the case green (60/100 state, ranked advisor, axe clean, 44 px door). Chip renders on `option.key === props.advisor.action` (`TrainingDetail.vue:661`), so the recommendation is null on that route. Not fixed: master-identical path, no composition justification. Preview cost: one 15 s timeout.
KI-176 OPEN — `career-skills-planner.spec.ts:406` budget-bar case hangs 240 s on `Plan Gourmand` (filed 2026-12-03 at `a806550b`). Spec byte-identical to master; the chip is disabled because `SkillsPlannerController.php:499` gates on `in_pool` from `RunSkillInventory::availableExportIds()`, and cards 24/95 do not hold exports `201351`/`202371`. Gate landed `5ce7ec85` (2026-11-04) before the spec `7bb664f3` (2026-11-05) ⇒ fixture-selection defect, not a regression. ~~Release-blocking until owner rules re-point fixture vs. re-seed card.~~ **SUPERSEDED 2026-12-08 (Docs, ledger §30-§31): the re-point/re-seed remediation is WITHDRAWN and must not be executed; the `in_pool` cause above is stale. The symptom stays release-blocking; the cause must be re-derived from `SkillsPlanner.vue` `:disabled="row.id === null"` before any ruling.** Preview cost: one 240 s timeout. **[2026-12-08 Docs amendment, pending review: the withdrawal this line states is recorded in the Docs reconciliation ledger §30-§31; the `in_pool` mechanism named above is no longer what `SkillsPlanner.vue` binds (HEAD uses `:disabled="row.id === null"`), so the cause text is retained as the original filing, not as current fact.]** **[2026-12-10 Docs qualifier: the ACCEPT-HOLD condition is recorded in the body - neither the `in_pool` cause nor its withdrawal is proven as the checkbox's cause.]**
KI-130 TERMINAL — not dispatched; index corrected 2026-11-17 (S2 P2): body: TERMINAL - owner ruling A (2026-10-25)
KI-131 CLOSED — 9674180d + 20df32a6: run-scoped aria-labels on the two colliding steps; consumers re-pinned (support-deck, section-nav); cockpit-forms pin edited in a peer-dirty file and rides that file's landing
KI-132 TERMINAL — two-key split ruled by owner; slice not dispatched here, scheduled separately; index corrected 2026-11-17 (S2 P2): body: TERMINAL - deferred to R1 payload-contract pass
KI-133 CLOSED 2026-11-13 — proxy DEPLOYED (`b9837da7`, migration applied via KI-161) and the per-member path delivered: the event-derived six-state board, pinned at `fe9fc421` (identity, ordering, latest-wins, no synthesis of unrecorded members, proxy independence; mutation-verified). The board lists only members with recorded burst events and never claims the 20/20 team. KI-125/A-0.13 (full-team enumeration, R8 declined) is a separate concern and was never this board's prerequisite. No numeric per-member gauge value or maximum is stored or claimed: the game publishes none.
KI-134 RESOLVED — pre-dispatch register state
KI-135 RESOLVED — pre-dispatch register state
KI-136 TERMINAL — peer-owned
KI-137 TERMINAL
KI-138 RESOLVED @ `83105a45` — standing
KI-139 RESOLVED @ `83105a45` — standing
KI-140 CLOSED — d359e9d9 pre-dispatch: FilterContractTest re-baselined to the 25-row page-size contract (35/35 green, 138 assertions)
KI-141 CLOSED — fa8c7eec + cd42c151: BuildTarget title= absences became AbsenceValue disclosures with visible reasons
KI-142 CLOSED — 62f43094 + fb8266d6: word-form range copy restored; the rendered-copy gate decodes named character references; all six pins re-pinned
KI-143 CLOSED — 76a08984 + 5e7ecf4e: dead CandidateForm row variant retired; review-detail header truthful; adjacent cold-load aria-busy fix
KI-144 CLOSED — pre-dispatch register state
KI-145 CLOSED — measured 2026-11-17 (S2 P6): `node tools/ui-framework-check.mjs` exit 0 with **207 arbitrary-value findings against the 209 baseline** (2 under), 516 findings across all eight rules. The body's "282 vs 219" and the earlier "202 vs 209" are both superseded. The gate is correct: rule 8 counts `arbitrary-value` only, and a debt increase fails on its own without `--strict`.
KI-146 CLOSED — pre-dispatch register state
KI-147 CLOSED — ad3f8f40: RunRaceStrip mount restored with the pre-C6b.5 wrapper; spec 5/6 green; the 6th case fails on the pre-existing overflow filed as KI-160, proven with the mount reverted
KI-148 RESOLVED — pre-dispatch register state
KI-149 CLOSED-MEASURED — report at S-RS-COMPLETE-1-type-scale-measurement-2026-11-10.md (08a1c69b); no wrap regressions; the two overflow readings filed as KI-160
KI-150 TERMINAL — not dispatched; index corrected 2026-11-17 (S2 P2): body: TERMINAL - option 3, ruling 8B withdrawn
KI-151 CLOSED-MEASURED — same report (08a1c69b); --text-kpi clamp measured 20px/28px, unchanged
KI-152 CLOSED — base_stats/growth_rates rendered on catalog detail as a labelled Starting line (peer landing; the catalog-detail case green in this session's runs); audit-correction note rides the peer file
KI-153 CLOSED — pre-dispatch register state
KI-154 RESOLVED — not dispatched; index corrected 2026-11-17 (S2 P3): body: RESOLVED at 5e39a1f0 (2026-11-10)
KI-155 RESOLVED — not dispatched; index corrected 2026-11-17 (S2 P3): body: RESOLVED at 990bdc7d (2026-11-10)
KI-156 RESOLVED — not dispatched; index corrected 2026-11-17 (S2 P3): body: RESOLVED at 0166b23e (2026-11-10)
KI-157 RESOLVED — not dispatched; index corrected 2026-11-17 (S2 P3): body: RESOLVED at ad3d94f3 (2026-11-10)
KI-158 SUPERSEDED — pre-dispatch register state
KI-159 CLOSED — deck-step title= x6 (SupportSlot.vue:173/:240, DeckAnalysis.vue); mechanical, separate slice; index corrected 2026-11-17 (S2 P2): body: CLOSED 2026-11-16 - both redundant title= removed
KI-160 RESOLVED (cockpit half) — 2026-11-17: mechanism found and fixed. `app.css`'s `.card:has(> table.t)` is a **direct-child** combinator; `NextDecision.vue`'s Obligations table sits two components deep (`AdvisorRail` -> `NextDecision` -> table), so no scroll container was ever established above it and the document panned by 88px (`728 - 640`). Fix: a bare `overflow-x-auto` wrapper (`NextDecision.vue:344`), matching `CareerStatePanel.vue:332` and `RacePlanner.vue:351`. Verified: `career-race-strip.spec.ts:203` reports no overflow at 320 **or** 640, and `career-cockpit.spec.ts:373` ("lays out at 1280, 768 and 320 without a horizontal scroll") is green. **The Races half is split out to KI-166** — nothing touched that surface. Original TERMINAL sentence is preserved below.
KI-166 CLOSED 2026-11-18 — fix committed at 816e923e; 320px reflow case re-measured green session-private (port 8391); planner/strip confirmation not re-run (stale public/build) — the Race Decision page (`/training-runs/{run}/races`) overflows by 59px at the 320px reflow width (measured: `over=59`, clean at 768 and 1280), split out of KI-160 on 2026-11-17 so the resolved cockpit half could close honestly. **Probed 2026-11-17, and the cockpit's mechanism is REFUTED here** — see body. Not the (_.card:has(> table.t)_) direct-child miss: the offending table IS its card's direct child, the card's computed `overflow-x` is `auto`, and `card.matches(':has(> table.t)')` is `true`. No unclipped box widens the document (`culprits: []`), so the widening happens through a clipped ancestor's scroll extent, not through an escaping child. Cause still unknown; the diagnosis window is now much narrower. **`culprits: []` is itself a probe defect, not a finding** (owner ruling 2026-11-17): the filter exempted any element whose own `overflow` was not `visible`, including the offender, so a self-scrolling 379px box was dropped. Ship without gating the tag; next-probe spec in body.
KI-161 CLOSED — migration deployed to `database/database.sqlite` 2026-11-12 under explicit owner approval; `current_spirit_proxy` column verified and writer exercised (body, this file)
KI-162 OPEN — **not currently reproducing**: two Dashboard/Races cases failed once in a full suite (2026-11-17, `1 failed / 2453 passed`), but a complete run at the same HEAD with the same peer files later reported `2455 passed / 0 failed`. Same cases pass alone and in all pairings tried. Intermittent or already-resolved; re-verify before treating as live
KI-163 CLOSED 2026-11-18 — shared type landed; typecheck + 26 focused tests green — refactor debt: four duplicate `GoalRow`/`GoalGroup` interfaces (`GoalGroupCard.vue`, `ScenarioCardGrid.vue`, `UnityCupPanel.vue`, `CareerGoalsPanel.vue`) kept in agreement by hand
KI-164 CLOSED 2026-11-18 — keyed reviewField helper landed; 26 focused tests green — test-shape debt: `SnapshotReviewTest` asserts `fields.N` by position, so any added payload row costs a re-derivation (two rows cost four assertion edits, 2026-11-17)
KI-165 CLOSED 2026-11-17 — the ladder filled: `config('uma.fan_ladder')` now carries the seven fan-counted tiers (Bronze 5,000 → Legend 320,000, half-open bands keyed on each tier's own published threshold; see body for provenance and the divergence from plan-defects slice 3.2); service answers null below 5,000 and class-without-gap at the PHP_INT_MAX ceiling (PHP_INT_MAX leak caught by the new cases); audited 209,245 reading unchanged; FanLadderTest 22 passed / CockpitRunIdentityTest 30 passed. Two non-numeric tiers (`Beginner`, `Debut / Maiden`) stay unrepresentable by ruling — no fan count to key on. Rendered presence proven by `career-cockpit.spec.ts:870` (1 passed, 2026-11-17)
KI-167 CLOSED 2026-11-18 — root cause found and fixed. `ScenarioSelect.vue` carried `:disabled="form.processing"` on each radio: `put()` flips `processing` synchronously, so the control that had focus was disabled mid-press and the browser moved focus to `body`, after which `onSuccess` tried to refocus a still-disabled radio (a silent no-op). Replaced with a `form.processing` re-entry guard in `choose()`. Proven by a throwaway probe that logged `document.activeElement` at four points: before the fix focus read `body` immediately after `Space` and a `focusin` listener never fired; after the fix it reads `input#scenario-radio-trackblazer` at every point. `career-scenario-select.spec.ts` 11 passed, 0 failed
KI-168 TERMINAL 2026-11-18 — owner ruling on file, and it is not a code defect. `config/scenarios.php`'s `unity_cup` block carries no `finale` key, so `ScenarioSectionBuilder::finaleAbsence()` prints "declares no structure beyond it" while the finale races sit on the calendar. The reference names the Unity Cup Finals only descriptively (`UMAMUSUME_REFERENCE.md:1794-1802`) with no distinct captured client string, and D-20 forbids promoting an uncaptured label into UI copy, so adding a config entry would print invented guidance. Adding a label needs an owner-supplied client capture first

# Known issues

**Pointer for the historical register, and still the live one. Its full text moved on 2026-10-03 to
`docs/research-scratch/AUDIT-AND-VERIFICATION.md`, section "KNOWN-ISSUES.md (defect register)":
2,655 lines covering KI-01 to KI-37, each entry naming the command or file that proves it and the
commit that closed it.** KI-38 through KI-56 sit in the same master, further down; this file carries
KI-57 onward.

**Where the older numbers live.** `KI-1` through `KI-56` are in
`docs/research-scratch/AUDIT-AND-VERIFICATION.md` ("KNOWN-ISSUES.md (defect register)"), not in this
file; this file carries `KI-57` onward. Three of the older entries are still OPEN and appear in no
status block above: `KI-24` (a stale source hash answers 200 with stale content), `KI-25` (the turn
log's horizontal scroll at phone width) and `KI-27` (`uma:fetch` reports "unchanged since last
snapshot" against a database it never wrote to). `KI-4` is RESOLVED. The master is authoritative for
those entries' current status; this line names them, it does not restate them.

**Status correction (2026-11-10, S-RS-REMAINING-1 close-out):** the full-file reconciliation the close-out dispatch names, one line per KI the register carries (measured against HEAD `76590c6d`, after this pass's 20 commits plus the close-out's own repair commit `76590c6d`; every closure names its hash or proving command; entries this pass changed name the slice). Duplicate-numbered entries (KI-70/71, KI-101..104, KI-142) are listed once per underlying entry where their statuses differ; the seven remaining duplicate numbers are classified in `docs/research-scratch/SLICE-RECORDS.md` section `## register-duplicates-2026-11-10.md`.

- KI-57 CLOSED (screenshot manifest, prior session) - CLOSED (previous session, no change this pass)
- KI-58 CLOSED - CLOSED (previous session, no change)
- KI-59 OPEN - fixture-dependence of the catalog-detail absence case; not touched this pass
- KI-60 OPEN - applied-to-dev leg (migrate:status not run this close-out; see the report's Gates)
- KI-61 OPEN - preflight-screen gate owed; not touched
- KI-62 CLOSED (previous session, no change)
- KI-63 OPEN - NProgress `role="bar"` axe finding; owner-decision shape (capsule vs plain), not touched
- KI-64 CLOSED (previous session, no change)
- KI-65, KI-66, KI-67, KI-68 CLOSED (previous sessions, no change)
- KI-69 OPEN, one half STALE - class-3 re-measured 9/9 PASS at HEAD (`.scratch-uma/rs-remaining-1/class3.log`, committed section `## ki-69-class3-veterans-2026-11-10.md` in SLICE-RECORDS, `34b1a0e2`); classes 1/2/4 not re-measured this pass, so the entry stays OPEN on those
- KI-70 OPEN (2026-10-07 worktree-collision entry, unchanged); KI-70 (E1 44px entry, unchanged) OPEN - two distinct entries, both stay
- KI-71 both entries CLOSED (2026-10-09) - distinct subjects, both stay
- KI-72, KI-73, KI-75, KI-77, KI-78, KI-79, KI-80, KI-81 CLOSED (previous sessions)
- KI-74 OPEN - contention rule; standing, no change
- KI-76 CLOSED - `.env.example` half closed at HEAD (`8b2ab3d7`); `INERTIA_SSR_TIMEOUT` measured and declined (slice 1.4, `3253b8ea`)
- KI-82 CLOSED (2026-11-12) - `b637cec2` retitles `final_live` at the normalisation layer; row 411 reads `Grand Concert`; regression test pins the committed body. This line read OPEN until 2026-11-12, contradicting the status ledger at the top of this file; the tree was already fixed and this corrects the ledger, not the code.
- KI-83 CLOSED/FIXED IN TREE (previous session)
- KI-84 CLOSED at `91494a14`+`b30906a6` - R-1/R-2 approvals on record; status flipped this pass (slice 0.3, `bd0a8693`)
- KI-85 CLOSED (previous session)
- KI-86 CLOSED/FIXED IN TREE (previous session)
- KI-87 OPEN - two-queries finale read; owner-decision (`owner-decisions/KI-82` family), not touched
- KI-88, KI-89, KI-90 CLOSED (previous sessions)
- KI-91 OPEN - Skills planner door; owner-decision placement, not touched
- KI-92, KI-93 CLOSED (previous sessions)
- KI-94 CLOSED at HEAD pre-existing - source-map-js 1.2.2 via `80025efe`; `npm audit --omit=dev` -> `found 0 vulnerabilities` re-verified this pass (slice 0.3, `bd0a8693`)
- KI-95 FIXED-IN-TREE @ `8f45e552` + register note `4bcb945d` - header renders `Imported {date} from {source}` via `run.import_label`; payload case green in `HistoricalRunImportTest` (17 passed); `SCREEN_SPEC.md` record-screen section half stays OPEN
- KI-96, KI-97 CLOSED (previous sessions)
- KI-98, KI-99 FIXED IN TREE, NOT LANDED (per their own entries; O-1-held, no change)
- KI-100 OPEN - 22 undecoded objectives; owner-decision (re-count, disclose, leave open), not touched
- KI-101 (2026-10-16, harness staleness) OPEN - CONFIRMED live at HEAD: stale-bundle probe passed green over mutated source (slice 2.1, `ade1e5f9`); refusal proposal recorded, not applied (protected path)
- KI-101 (2026-10-19, refresh trace) OPEN -> classified (a) test-side - `framenavigated=2, navigationTypes=["reload"]`; counter fix on branch `owner-decisions/KI-101-refresh` @ `31be0555`, 4/4 green, NOT merged (owner review)
- KI-102 (2026-10-16) CLOSED at HEAD pre-existing - quoted name + SQLite defaults via `032b0c02`+`c91458f4`; dotenv parse exit 0 re-verified (slice 0.3)
- KI-102 (2026-10-19, NFR-20 item 5) ACKNOWLEDGED GAP (standing, not touched)
- KI-103 (2026-10-16) OPEN, premise withdrawn - `saved: number[]` declared on all seven wizard pages at HEAD (slice 0.3 note); saved-vs-visited semantic question stays open for its owner
- KI-103 (2026-10-19, NFR-20 item 6) ACKNOWLEDGED GAP (standing)
- KI-104 (2026-10-16) FIXED-IN-TREE, LANDED - empty diff vs HEAD, form is component root (slice 0.3 note); browser re-run instruction stands for the next browser pass
- KI-104 (2026-10-19) PROPOSED - ADR-0027 unaccepted (standing, owner decision)
- KI-105 OPEN - workflow guardrails; O-1 and harness-default decisions still owner-held, no change
- KI-106 OPEN - citation ratchet 270 dead citations; not touched this pass (census today: 585 GONE vs 708 baseline, below bar)
- KI-107 OPEN, PEER-OWNED - CLAUDE.md dead refs; peer file, no touch
- KI-108 FIXED-IN-TREE @ `d662864b` - proof re-verified this close-out: worktree/`d662864b`-blob/HEAD-blob all `nuls: 0`, no BOM; recovered dispatch-record section restored as readable UTF-8
- KI-109 OPEN, OWNER DECISION (standing) - this pass recorded that both named files left the tree at `5d88a88c` (note in `6a1c9227`); no file modified
- KI-110 ACCEPTED LIMITATION (standing)
- KI-111 FIXED-IN-TREE @ `1f5f5d76` - three mistagged closers + one unclosed block; `md_fence_check.py` -> `0 invalid closing fence(s) in 209 file(s)` (register note `0563f1de`)
- KI-112, KI-113 CLOSED (previous sessions)
- KI-114 NARROWED 2026-11-18 — both files measure 31/32 green; the picker locator is legitimate on the run-scoped Builder; one spec case fails on the BaseSelect change re-emit, not the picker (dated note in body)
- KI-115 CLOSED - does not reproduce (ruling stands)
- KI-116 CLOSED 2026-11-18 — `SupportCardEffects::forLevel()` exists and `DeckAnalysis` consumes it for recorded slots; unrecorded slots print the catalogue maximum as disclosed absence (MASTER S2.6 evidence)
- KI-117 OPEN - blocked: ADR
- KI-118 CLOSED @ `005561c1` - status flipped this pass (slice 0.3): migration in tree, ancestor of HEAD
- KI-119 SUPERSEDED-BY KI-133 (as its own dated note records)
- KI-120 CLOSED @ `b102581a` - status flipped this pass (slice 0.3)
- KI-121 CLOSED - ruled out (standing)
- KI-122, KI-123 CLOSED - do not reproduce (standing)
- KI-124 OPEN - openable, travel-note landed (per its own note), stays openable-unopened
- KI-125, KI-126 CLOSED - declined per R8; status lines flipped to match their bodies this pass (slice 0.3)
- KI-127 CLOSED (card half) 2026-11-18 — `.card p-3` root measured at :51; fixture 2 passed on port 8463; capsule header replaced by owner ruling W.1=C at c1f09053 (dated note in body)
- KI-128 OPEN - owner placement decision
- KI-129 OPEN - owner design call
- KI-130 OPEN - blocked: owner ruling
- KI-131 OPEN - openable copy fix; not touched
- KI-132 OPEN - blocked: payload contract change (own pass)
- KI-133 CLOSED (2026-11-13) - proxy deployed (`b9837da7`, migration applied via KI-161) AND the per-member board delivered: `fe9fc421` pins identity, ordering, latest-wins, no synthesis and proxy independence on the `turn_events`-derived roster, mutation-verified. Option A never needed A-0.13 (full-team enumeration; R8 declined); the numeric-per-member gauge was never this entry's acceptance criterion and stays unmodelled because no source publishes a value or maximum. Corrected 2026-11-12 (deployment + A-0.13 attribution), closed 2026-11-13.
- KI-134 RESOLVED (previous session)
- KI-135 RESOLVED 2026-10-30 (standing)
- KI-136 TERMINAL, PEER-OWNED - full-career-journey locator; peer file, no touch
- KI-137 TERMINAL (standing)
- KI-138 RESOLVED @ `83105a45` (standing)
- KI-139 RESOLVED @ `83105a45` (standing)
- KI-140 CLOSED @ `d359e9d9` (pre-existing fix verified this pass: `FilterContractTest` -> `Tests: 35 passed (138 assertions)`; slice 0.3, `bd0a8693`)
- KI-141 FIXED-IN-TREE @ `fa8c7eec` + `cd42c151` - target-step `title=` pair moved to `AbsenceValue`; wizard-parity target case `ok` in the 27-passed run
- KI-142 FIXED-IN-TREE @ `62f43094` + `fb8266d6` - word form restored, gate decodes entities; non-vacuous RED->GREEN; four pager specs green
- KI-143 FIXED-IN-TREE @ `76a08984` + `5e7ecf4e` - row variant retired (0 `variant=` occurrences at HEAD), spec header truthful, `aria-busy` cold-load defect fixed same file; review-detail 7/7 green
- KI-144 CLOSED 2026-11-01 (standing; duplicate later copy removed slice 0.2 `32a7faf3`)
- KI-145 OPEN, PEER-OWNED - lint baseline 282 vs 219; peer debt, no touch (today's gate: 500 findings, 0 in this pass's files)
- KI-146 CLOSED @ `da59bdac` (standing; duplicate later copy removed slice 0.2)
- KI-147 OPEN - OWNER-DECISION - disposition package measured and recorded (slice 2.5, `7befea63`, SLICE-RECORDS `## ki-147-disposition-2026-11-10.md`); re-measured 5 failed/1 passed, payload verified live
- KI-148 RESOLVED (purged) - duplicate later copy + corrupt NUL fragment removed slice 0.4b (`6a1c9227`); the one remaining entry is the RESOLVED original
- KI-149 OPEN (residual, documented)
- KI-150 OPEN (architectural constraint, documented)
- KI-151 OPEN - Dashboard type-scale drift (cross-cutting pass owed)
- KI-152 OPEN - catalog base_stats render gap; owner-decision (`owner-decisions/KI-152` per Phase 3), not touched
- KI-153 CLOSED 2026-11-05 (standing; LineEndingGuardTest)
- KI-154, KI-155, KI-156, KI-157 RESOLVED 2026-11-10 by the Scenario detail HFW passes (`5e39a1f0`, `990bdc7d`, `0166b23e`, `ad3d94f3`; out of this pass's scope, statuses read from their entries)
- KI-158 RESOLVED @ `fdf6452f` (2026-11-10, prior session)
- KI-159 OPEN - filed this pass (`cd42c151`): deck-step six `title=` on `SupportSlot.vue:173/:240`, pre-existing since `569f47e3`; fix owed to a later slice (out of scope here by dispatch)


**N0.5 reconciliation 2026-11-20 (plan implementation-plan-2026-11-20):** auditor at landed HEAD e1c43ae1 reports 112 index rows / 112 distinct ids, OPEN = KI-106 and KI-162, CONTRADICTIONS: none, RESULT: clean. The two KI-104 bodies (2026-10-16 nested-disclosure harness and 2026-10-19 ADR-0027 proposal) keep one shared index status under ND-3 and AGENTS.md §11; no entry was renumbered. This note sits below the 140-line index window so the pinned auditor command stays non-vacuous.

**Historical 2026-11-10 close-out block (marked 2026-11-20 by N0.5):** the dispositions and counts below are a dated snapshot and are not the register's current authority; use the index at the top of this file. Kept verbatim under the append-only ruling.

**Pre-flight verdicts this close-out measured (S-RS-REMAINING-1-CLOSE):** commit inventory reconciled (22 commits in `f60e0ea8..HEAD`: this pass's 20 plus two peer Round-25 commits `50e09715`/`cc0ea0c7` that landed mid-range from a concurrent session - the session summary's "19" undercounted its own two-SHA rows and the peer pair; every SHA and subject otherwise matches). Three failed-write claims all `LANDED_AS_CLAIMED`: the ledger holds 0 NULs at worktree, at `d662864b` and at HEAD; the CandidateForm retirement is at HEAD (0 `variant=` occurrences, 165-line stat) - the failed writes were first drafts (`build_03.py`, `reencode_04.py` v1, `candidateform-final.txt` v1) whose tools refused overwrite and whose valid successors ran; nothing shipped through a failed draft. `run-import.spec.ts:123` `PRE-EXISTING-CONFIRMED` (fails identically against `8f45e552^`'s spec on a parent-tree run, `preflight-C.log`). Pint claim on `TrainingRun.php` was a FALSE POSITIVE in the session summary ("pre-existing three fixers"; the parent file passes clean, the fixers came from this pass's docblock rows) - repaired at `76590c6d` and the tree now passes `pint --test`. KI-159 `FILED` (`KNOWN-ISSUES.md:4742` heading measured). The scratch-script refusal pattern itself is recorded as the dispatch suggests: a refused overwrite tells the reader nothing about whether the first version ran, so every such claim must be verified against blobs, as this block did.

**Register correction 2026-11-10 (S-RS-REMAINING-1 slice 0.2):** four duplicate blocks measured and removed. The later copies of `KI-144`, `KI-145`, `KI-146` and `KI-147` (heading rows at the pre-edit lines 4348, 4400, 4426 and 4445) were byte-identical to their earlier copies and were deleted as accidental pastes; the earlier copies carry the entries unchanged. The measurement table, including the md5 pair per duplicate and the classification of every remaining duplicate-numbered pair (`identical` or `differing`, with the specific fields that differ), is `docs/research-scratch/SLICE-RECORDS.md`, section `## register-duplicates-2026-11-10.md`. No entry was renumbered. Every remaining duplicate pair differs (KI-70, KI-71, KI-101 through KI-104 from the two same-number filing days, plus the near-identical KI-142 and KI-148 pairs handled in slices 0.4b), and none of those was removed here.

**2026-11-10 register pass (S-RS-REMAINING-1, slice 0.3):** measured against HEAD `f60e0ea8` and the tree as it stood on 2026-11-10. Dispositions landed in this pass, each carrying its proving command in the entry:

- `KI-94` -> **CLOSED** (`npm audit --omit=dev` clean; source-map-js 1.2.2 in the HEAD lockfile via ancestor `80025efe`).
- `KI-102` (2026-10-16 entry) -> **CLOSED** (`.env.example` parses under the vendor dotenv reader; quoted `APP_NAME` and the SQLite block landed via ancestors `032b0c02` + `c91458f4`).
- `KI-140` -> **CLOSED** (`vendor/bin/pest tests/Feature/FilterContractTest.php --compact` -> `35 passed`; `d359e9d9` restored the 25 default, in HEAD ancestry).
- `KI-84` -> **CLOSED** (R-1/R-2 owner approvals on record in the F2 close-out; both landing commits `91494a14` and `b30906a6` in HEAD ancestry).
- `KI-118` -> **CLOSED** (`005561c1` in HEAD ancestry; migration present).
- `KI-120` -> **CLOSED** (`b102581a` in HEAD ancestry; migration present).
- `KI-125`, `KI-126` -> **CLOSED** (entry bodies already record the R8 decline; status lines flipped to match).
- `KI-103` (2026-10-16 entry) -> **OPEN, premise withdrawn**: `saved: number[]` is declared on all seven wizard pages at HEAD, so the dead-prop finding is stale; the saved-vs-visited semantic question stays open for its owner.
- `KI-104` (2026-10-16 entry) -> **FIXED IN TREE, LANDED**: the nested-disclosure fix is committed at HEAD (empty diff vs HEAD; form is component root); the browser re-run instruction stands for the next browser pass.
- `KI-119` -> **SUPERSEDED-BY KI-133** (already recorded in the entry body; status line unchanged).
- `KI-101`+`KI-102`+`KI-103`+`KI-104` (2026-10-19 quartet) -> **distinct entries, both stay**: the two same-number filing days carry different subjects (2026-10-16: harness staleness / `.env.example` parse / wizard `saved` prop / nested `Edit team state`; 2026-10-19: refresh double-navigation trace / NFR-20 item 5 gap / NFR-20 item 6 gap / ADR-0027 proposed). No renumbering; this block is the explicit classification the measurement table in `docs/research-scratch/SLICE-RECORDS.md` section `## register-duplicates-2026-11-10.md` names.
- `KI-125`/`KI-126` status tokens match their bodies now; `KI-148` duplicate pair and the corrupt NUL fragment inside its later copy are handled in slice 0.4b, not here.

**Status (2026-10-06, at `ab53861`):** this file carries KI-57, KI-58, KI-59 and KI-60, and all four are
OPEN. KI-60's dev-database half was remediated on 2026-10-06 and stays open for its prevention half; the
entry records which is which. The count is stated as composition rather than a total, because the
totals that used to live here went stale the moment the history moved.

**Status correction (2026-10-07, D8 hand-off):** the composition above is superseded, and the dated
claim is left standing rather than rewritten. This file now carries KI-57 through **KI-64**. KI-61
(D7's red landing, filed with the wizard's rerun fix) was appended without this line being updated.
KI-62 and KI-63 were filed by the D8 hand-off, KI-62 applying its fix in the working tree; KI-64 was
filed by the D10 hand-off, which found it by trying to use the import it needed. All are OPEN, and each
names its own closure conditions. `master` remains unpushed (`O-1`), so none can close yet.

**Status correction (2026-10-07, D14a hand-off):** the composition above is superseded again, and the dated
claim is left standing rather than rewritten. This file now carries KI-57 through **KI-67**. KI-65 and KI-66
were filed by the D9 hand-off; KI-67 (the withdrawn `race_instances` pin, which stops any refresh of the
career catalogue) by this one. `KI-59` carries `##` rather than `###`, which is why a heading count reads
ten while the numbering reads sixty-seven. Status is per entry in its own heading: KI-62, KI-65 and KI-66 are
FIXED IN TREE, NOT CLOSED, and the rest are OPEN.

**Status correction (2026-10-08, documentation-sync pass):** the composition above is superseded again, and
the dated claim is left standing rather than rewritten. This file now carries KI-57 through **KI-74**.
Entries added since the D14a read: KI-68 (D12's inline validation, OPEN — the tree still proves it: see the
entry's own note below), KI-69 (the fixture-data contract), KI-70 (four shared files, process hazard) and
KI-71 (career files only in the working tree) filed by the D13 session, KI-72 (the tag filter) and a second
KI-70 (E1's 44px sweep, **CLOSED 2026-10-07**) filed on the D16 follow-up, a second KI-71 (the Grand
Concert `grand_concert` key mismatch, OPEN) filed by the E5 hand-off, and KI-73 and KI-74 (a leaked
`:8127` server and a contended-worktree gate) filed 2026-10-08. Per earlier entries in this file, timing
entries with the same number (two KI-70, two KI-71) are reported rather than renumbered, per the register's
convention. `master` remains unpushed (`O-1`), so closure of any FIXED IN TREE entry stays held.

**Status correction (2026-10-09, register pass):** KI-64, KI-71, KI-81, KI-85 and KI-88 are CLOSED
2026-10-09 on this tree; the dated claims above are left standing rather than rewritten. KI-64's fix is at
`851ed51` (the confirm step now posts the file body); KI-71's is `b494d6f` (all census files are tracked);
KI-81's is `45e7a26` (component-tested parent pick restored); KI-85's is the record itself (closure owed:
none, per the entry); KI-88's is `48e4f22` (submit controls and fixture re-anchors). Still OPEN: KI-60
(held on O-1 and the plan's `Landed` leg), KI-61 (held on O-1 and browser test re-runs), KI-63 (owner
decision owed), KI-69 (classes 1, 3, 4 remain), KI-70 (process hazard), KI-72 (FIXED but not yet on
origin/master), KI-74 (process hazard), KI-82 (title unchanged), KI-84 (owner ruling on deletions owed),
KI-87 (two queries not reconciled, label partially fixed).

**Status correction (2026-10-12, register pass):** the composition above is superseded again, and every
dated claim above is left standing rather than rewritten. This file now carries **KI-57 through KI-99**
(read from each entry's own heading and status line, not from the chain above; the two duplicate numbers
KI-70 and KI-71 are counted as the register reports them). Per each entry's own text:

- **CLOSED:** KI-57, KI-58, KI-62, KI-64, KI-65, KI-66, KI-67, KI-68, KI-71 (both the census entry and the
  Grand Concert scenario-key entry), KI-72, KI-73, KI-75, KI-76, KI-77, KI-78, KI-79, KI-80, KI-81, KI-83,
  KI-85, KI-86, KI-88, KI-89, KI-90, KI-92, KI-93, KI-96, KI-97. Two of these (KI-83, KI-86) carry a
  heading that still reads "NOT CLOSED" while their own body records the closure with a commit
  (`a3f0795` and `d7d6ed5` respectively); the body is later and dated, so the entry is classified CLOSED
  here and the heading/body divergence is named rather than silently resolved.
- **FIXED IN TREE / NOT CLOSED:** KI-98 (the `doc_census.py` resolver, fixed in the working tree, not
  landed), KI-99 (the Legacy builder's rank drop and the per-ancestor pairing, fixed in the working tree
  and standing in master's chain via the peer repair commit `6717c7c` after `ff7332c` was orphaned by the
  staging race; not landed). Both are held on **O-1** like the other unlanded fixes: register discipline
  closes an entry only when the fix is on `origin/master`, and `master` is unpushed.
- **OPEN:** KI-59, KI-60, KI-61, KI-63, KI-69, KI-70 (the first of the two — the shared-files process
  hazard; the second KI-70, E1's 44px sweep, is CLOSED above), KI-74, KI-82, KI-84, KI-87, KI-91, KI-94,
  KI-95. Each names its own closure condition; none is closed here.

No entry is renumbered. KI-59 is OPEN and is named here although it is absent from the earlier chain: its
own heading reads "CORRECTED 2026-10-05, OPEN" and it is not in any closure list above.

## This file is still the append target

`AGENTS.md` and every slice record write into `KNOWN-ISSUES.md`, so this file was a poor
consolidation candidate and only its history moved. Keep appending new entries here, in the format
the embedded snapshot uses:

1. `### KI-nn — title`, with `nn` continuing from the highest existing number, never reusing one.
2. A Status line saying what is open, closed, or accepted-as-known.
3. The command or file that proves it, not just the symptom.
4. On closure, the commit hash, and what the closure explicitly does not cover.

When a register pass changes the counts, update the `**Status (...)**` line at the top of this file.
The embedded snapshot is a dated record and is not edited to follow; it states 35 filed, 24 closed,
11 open as of 2026-09-30, and this file is where the current number lives. Two numbers disagreeing
across a dated snapshot and a live register is the intended arrangement, not a defect to reconcile.

Tracked files cite `KNOWN-ISSUES.md` by name, including `PRD.md`,
`tests/Feature/DocSchemaDriftTest.php` and `tests/Feature/CharacterCardParserTest.php`. Do not
delete it, and do not renumber existing entries: the renumbering history (KI-16 left as a hole,
KI-30 and KI-31 renumbered from KI-16 and KI-17) is what made the old numbers cheap to stop using.

**Status correction (2026-10-19, Phase 8 documentation pass):** the composition above is superseded
again, and every dated claim above is left standing rather than rewritten. This file now carries 56
KI headings, KI-57 through KI-106, of which six numbers appear twice. Three facts are recorded here
because they are cross-references rather than new defects.

- **Six numbers carry two entries each:** KI-70, KI-71, KI-101, KI-102, KI-103 and KI-104. Each has
  one `##` entry filed 2026-10-16 and one `###` entry filed 2026-10-19. Per the register's
  convention (the 2026-10-08 block above) timing entries with the same number are reported rather
  than renumbered, and no existing entry is renumbered here. A bare citation of one of those four
  2026-10-19 numbers therefore resolves to two entries, and a reader needs the filing date to pick
  one. `PRD.md` NFR-20 now cites the 2026-10-19 entries by date and by heading.
- **The 2026-10-19 KI-101 calls the refresh case "a required Phase 1 gate per the 2026-10-18 gating
  decision". The 2026-10-18 decision names four required gates, and the refresh case is not one of
  them.** `PRD.md` NFR-20 now says so in the same terms, and this block is the register half of that
  correction. Whether the refresh case joins the required set is the owner's call, and it is not
  settled by either document.
- **NFR-20 now carries an explicit numbering**, and the register's item numbers follow it: item 3 is
  the refresh case, item 6 is background work, item 7 is loading and error state termination. The
  2026-10-19 entries KI-101, KI-102 and KI-103 already used those numbers, so no entry's text changed
  to make this true.
**Status correction (2026-10-20, Phase 8.8 close-out):** the composition above is superseded again, and
every dated claim above is left standing rather than rewritten. This file now carries 57 KI headings,
KI-57 through KI-107, of which six numbers still appear twice (KI-70, KI-71, KI-101, KI-102, KI-103 and
KI-104). KI-107 was filed by the Phase 8.8 close-out for two dead references inside the peer-owned
`CLAUDE.md`. It is the first entry in this file whose defect sits in a file this batch did not touch, so
it is recorded rather than fixed, and the fix is the peer's to make. No entry was renumbered.

### KI-57 The screenshot manifest's Race result row names a frame that does not exist, because its date ellipsis is wrong - FILED 2026-10-03 (Phase A closure pass, screenshot pipeline), CLOSED 2026-10-08

`docs/research-scratch/DESIGN-CORPUS.md` section `## SCREENSHOT-MANIFEST.md`, the Race result/live
row of the Screen-type coverage table (line 4207 at filing time), lists its representatives as
"`2026-07-18 000919`, `235511`". The ellipsis on the second frame inherits `2026-07-18` from the
first, but the frame on disk is `Screenshot 2026-07-17 235511.png`. Taken literally the manifest
names `Screenshot 2026-07-18 235511.png`, which is in no directory, in no cluster, and in no
signature record.

Reproducer: `ls docs/game-screenshots/ | grep 235511` returns exactly one name,
`Screenshot 2026-07-17 235511.png`. `Screenshot 2026-07-18 235511.png` appears nowhere in
`docs/game-screenshots/`, `docs/design-research/_scratch/clusters.json` or
`docs/design-research/_scratch/signatures.json`.

Remedy: append a dated erratum beneath the manifest row stating the second representative is
`Screenshot 2026-07-17 235511.png`, and do not edit the historical line in place. First found by
the Phase A inventory pass on 2026-10-03, which initially propagated the phantom frame into
`research-scratch/screenshots-inventory.csv` and corrected it there; the CSV row now cites the
real frame.

**Closed 2026-10-08.** The erratum is appended at `docs/research-scratch/DESIGN-CORPUS.md:4284-4289`
stating the second representative is `Screenshot 2026-07-17 235511.png`, and a second correction at
`:4291-4295` covers the Screen inventory's `S9` row. Both are dated and point at the real frame.

### KI-58 `tools/gate.py`'s hex allowlist lost its document leg silently when the design master was folded, and the guard for that condition cannot fire - FILED 2026-10-03 (Phase A closure pass, from the priors pass finding), CLOSED 2026-10-09 at `7d8b62a`, note below

`tools/gate.py:94` reads `DESIGN.md` as leg one of `load_token_hexes()`. The
re-baseline folded that document into `docs/research-scratch/DESIGN-CORPUS.md` and deleted it, and
`tools/gate.py:95-96` handles a missing document by returning an empty set with no report. The
guard at `tools/gate.py:120-121` was written to catch exactly this and cannot fire, because leg
two, `docs/design-research/_scratch/tokens.json`, alone yields 176 ramp values, far over the
40-value threshold the guard checks. The enforced allowlist (`tools/gate.py:229-232`) is therefore
`tokens.json`'s ramps plus the three hardcoded values at `tools/gate.py:116-118`, unchanged since
commit `e0e043c`.

Reproducer: three hexes that `resources/css/app.css` declares as current token values are in
neither `tokens.json` nor the hardcoded three, so an artifact using any of them fails G-4:
`--color-up: #B45309` (`app.css:168`), `--color-down: #0667B0` (`app.css:169`), `--color-ink-muted:

\#6E6459`(`app.css:48`). Their prior values`#FF9A2C`,`#0088E0` and `#7A7067` remain recoverable at

`git show e0e043c:docs/design-research/DESIGN.md`.

Fix options, in priority order: repoint `tools/gate.py:94` at `resources/css/app.css` and read the
`@theme static` block plus the `html[data-theme='dark']` block directly, so the allowlist tracks
the shipped theme; or regenerate `tokens.json` with `tokens.py` against the current `app.css` so
the anchor is refreshed. Not fixed here; this entry files the finding. First recorded in
`docs/research-scratch/DESIGN-CORPUS.md` section "scratch-priors.md" §2.1 (2026-10-03, priors pass;
the priors file moved there on 2026-10-03 when root `research-scratch/` was emptied).

*Closed 2026-10-09, on the owner's instruction, by `7d8b62a` (2026-10-08, "read the design gate token map
from the shipped theme"), which is fix option 1 above implemented as written: `load_token_hexes()` now
reads `resources/css/app.css` and both theme blocks, so the allowlist cannot go stale against the theme and
the document leg it lost is gone. Proven on this tree: the entry's three reproducer hexes — `#B45309`,
`#0667B0` and `#6E6459`, each a current `app.css` token value — are legal now, where this entry filed them
as failing. The text above is preserved as written. **What closure does not cover:** the gate still exits
1, now for the mirror reason, and that is a separate defect filed as KI-83 rather than a continuation of
this one. The 40-value threshold the entry's second paragraph says cannot fire is still unable to fire, for
a better reason than before — the shipped theme yields 92 hexes — so a future theme with fewer tokens would
still pass the guard silently.*

## KI-59 The catalog detail browser case asserts a portrait absence a populated mirror cannot produce, and its sibling guard makes the pair mutually exclusive - FILED 2026-10-05 (Task B1 closure pass, from the Playwright run), CORRECTED 2026-10-05, OPEN

`tests/browser/catalog-detail.spec.ts:140-152` asserts unconditionally that the catalog detail Identity
section holds no `<img>`, while its sibling at `:113` asserts the frame is present but only once it is
already visible. Exactly one of the two can pass on a given host: `:140` needs the mirror to hold no
file, `:113` needs it to hold one. The spec's own contract at `:107-112` says each case "asserts only
when that state is present, the same `:36` rarity-chip precedent the catalog index uses", and `:113`
follows it while `:140` does not.

On this host the mirror holds 665 portraits under
`storage/app/private/artwork/characters/portrait/`, which is why `:146` fails `toHaveCount(0)` with
`Received: 1`, resolving to one element across 33 polls. The app is behaving as documented:
`ArtworkMirror::url()` (`app/Services/DataPipeline/ArtworkMirror.php:67-72`) probes the disk and
returns the `artwork.show` route only when the file is present, and `CatalogIndexPortraitTest` pins the
other branch server-side, asserting `artworkURL` is `null` when the portrait is not mirrored
(`tests/Feature/CatalogIndexPortraitTest.php:44-54`). The absence state is therefore real and
covered, but unreachable from a browser: with every cataloged `card_id` mirrored, no page on a
populated host can show it. That is a coverage gap and a fixture-dependence, not a rendering defect.

Fix options, in priority order: give `:140` a fixture whose portrait the mirror provably lacks, because
an unmirrored card is exactly the case `DESIGN.md` §4.7 exists to describe; or guard it like `:113` so
both cases assert only when reachable and the suite stops depending on whether this host has run
`uma:fetch-art`. Not fixed here; this entry files the finding. Separately, `AGENTS.md` §8 still
describes the `ADR-0021` display half as unbuilt, which no longer matches
`resources/js/components/ArtworkSlot.vue`; that is a documentation defect of the same pass, not part of
this entry's mechanism.

**Correction, 2026-10-05, the same day as filing.** The original text named the app and claimed
"`Catalog/Show.vue:128` passes `:url="trainee.artworkURL"` to `ArtworkSlot` unconditionally, and
`ArtworkSlot.vue:80-85` renders an `<img>` whenever `url` is truthy, with no check that the mirrored
file exists", concluding "the prop comes from the row, not from the disk". That was wrong and is
withdrawn: `url()` does check the disk, so a host that has not run `uma:fetch-art` would emit no URL
at all and render no frame. The mechanism was misread because the `card_portrait` kind resolves to the
nested `characters/portrait/trainee/<bucket>/` tree, and a shallow directory listing without recursion
reported zero files where 665 exist. The `DESIGN.md` §4.7 rule holds and the app is not at fault.

**Host-state note, 2026-10-06.** The sentence above asserts "this host" holds 665 mirrored files. Measured
on this worktree on 2026-10-06, `storage/app/private/artwork/` **did not exist**, and
`php artisan uma:fetch-art --dry-run` reported `card_portrait: 106 ids, already on disk 0` and
`support_thumb: 559 ids, already on disk 0`. So the populated-mirror premise of this entry does not
describe this tree, and every slot on every screen was rendering the null branch. Two readings fit the
evidence: the 665 belonged to a peer worktree that has since been pruned (each tree carries its own
gitignored `storage/`), or the count conflated the two kinds, since 106 + 559 = 665 exactly while only
the 106 live under `characters/portrait/`. Which one it was is not established here, and this note does
not withdraw the entry's mechanism: with a populated mirror the `:140` case still cannot pass. The
mirror was filled on 2026-10-06 by `uma:fetch-art`, so the entry is now reproducible in this tree again.

### KI-60 Four committed migrations have never been applied to `database/database.sqlite`, so the landing page and `/legacy` return 500 while the whole suite passes green - FILED 2026-10-06 (from the owner's `GET /` error report), OPEN

**Symptom, observed.** `GET http://127.0.0.1:8000/` raises
`Illuminate\Database\QueryException: SQLSTATE[HY000]: General error: 1 no such table: veterans
(Connection: sqlite, Database: database/database.sqlite, SQL: select count(*) as "aggregate" from
"veterans")`. The aggregate comes from `ListVeterans::handle()` at `app/Actions/ListVeterans.php:63`,
the `paginate()` call, reached from the route `home`.

**Cause, measured.** `php artisan migrate:status` on the dev file reports four **Pending** migrations,
all of them committed: `2026_10_02_193559_add_condition_groups_to_skills_table` and
`2026_10_02_193601_add_awakening_event_evo_to_character_cards_table` (both from `e1de4ce`), plus
`2026_10_05_120000_create_veterans_table` and
`2026_10_05_180000_add_build_target_to_training_runs_table` (both from `dbf390f`). The dev database
carries 41 rows in `migrations`; the tree ships 45. `php artisan db:table veterans` answers
`Table [veterans] doesn't exist.`

**Scope, wider than the report names.** This is not a defect in the dashboard. The dashboard path that
raised it is a peer's **uncommitted** in-progress slice (`DashboardController.php`, `Dashboard.vue`,
`types.ts`, `DashboardTest.php`, `config/scenarios.php`), and nothing here touched it. But committed
`master` already reads the same table at `app/Http/Controllers/LegacyController.php:106`
(`Veteran::query()->count()` on `/legacy`), and `build_target` and `condition_groups` are read by
committed code too. Every route touching those four tables is broken on this host's dev database
regardless of the working tree.

**Why no gate caught it.** `phpunit.xml:64` forces `DB_DATABASE=:memory:`, so every test rebuilds its
schema from the migration files and cannot observe the dev file's drift. The suite is green at five
digits and the application returns 500 on its own landing page; those two facts are not in tension,
they are the same fact seen from a database the check does not read. `composer docs`, Pint, PHPStan and
`npm run typecheck` are likewise schema-blind. There is no check that runs `migrate:status` against the
dev file.

**Proof of the mechanism, run without writing to the dev file.** The dev database was copied with
`VACUUM INTO` (never `cp`: it is in WAL mode, and the main file alone held ~0.2% of the content when
last measured), `php artisan migrate` was run against the copy, and the result checked there: all four
applied cleanly, `veterans` exists with its unique index on `training_run_id`, all six new columns
exist, and all 29 pre-existing tables kept identical row counts (only `migrations` moved, 41 to 45).
The migrated copy was then served on a spare port and `GET /` and `GET /legacy` both returned 200.
`database/database.sqlite` was not modified by this pass.

**Two consequences the fix has to cover, not just the 500.**

1. `migrate` alone leaves the two 2026-10-02 columns **empty**: on this host `skills` holds 1,910 rows
   and `character_cards` 106, and `condition_groups`, `skills_awakening`, `skills_event` and
   `skills_evo` are NULL on all of them, because those columns are filled by the parsers, not by the
   migration. Reading them after a bare `migrate` renders the very mechanics absence `KI-33` and
   `KI-59` describe. The population step is `php artisan uma:reparse <source>` (`AGENTS.md` §11, and
   `KI-27` for why a short-circuited `uma:fetch` will not do it).
2. The plan tracks slices by whether their code landed, and
   `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §5 records C3 as `Landed` while the table it names had
   never been created on the only database anyone browses. "Landed" there means merged and tested; it
   carries no leg for "applied to the dev database", which is the leg that broke.

**How it stayed unfixed for four days, stated plainly because the reason is the finding.** Every
dispatch since 2026-10-02 fenced shared-database writes and required `DB_DATABASE=<scratch path>` for
each migrate, and `AGENTS.md` §11 routes schema verification to a scratch database. That instruction is
correct for *verification* and was read as forbidding *application*, so the migrations landed with no
permitted path onto the dev file and nobody filed the gap. This entry does not resolve that: applying
the four migrations to `database/database.sqlite` is an additive, per-migration-reversible write to the
Trainer's own data, and it is the owner's call, not an agent's.

**Fix, in order.** (a) `php artisan migrate` against the dev file; (b) `php artisan uma:reparse` for the
skills and character-card sources so the new columns hold data; (c) give the plan's status column an
applied-to-dev leg, or add `migrate:status` to the hand-off sequence in `AGENTS.md` §9, so a Pending
migration in front of a committed read path fails a gate instead of a page.

**Remediation applied 2026-10-06, by owner ruling after this entry was filed. (a) and (b) are done; (c)
is not, and closure is held on `O-1`.**

- `php artisan uma:backup` first, and the backup was opened and counted *before* any write:
  `storage/app/backups/uma-backup-20261005-195923.sqlite` holds 30 tables, 6 runs, 1,910 skills and 41
  `migrations` rows. The name is UTC; the local date is 2026-10-06.
- `php artisan migrate` applied all four (10.55 / 8.16 / 3.31 / 2.84 ms). `migrate:status` now reports
  **0 Pending**.
- `uma:reparse gametora-skills` → 1,910 updated, 0 created, 0 skipped, 0 to review.
  `uma:reparse gametora-character-cards` → 106 updated, 0 created, 1 skipped, 0 to review. Both replayed
  from the `2026-09-29` snapshots, zero network, as `AGENTS.md` §11 requires.
- Post-state, measured on the dev file rather than asserted: `condition_groups` non-null on **1,910 of
  1,910** skills, and `skills_awakening` / `skills_event` / `skills_evo` on **106 of 106** cards.
  `veterans` holds 0 rows and `build_target` is NULL on all 6 runs, which are correct empties rather
  than gaps: nothing has been recorded to the library and no target has been entered.
- **No row count moved anywhere.** Against the same-day backup: `umamusume` 67, `training_runs` 6,
  `turn_entries` 1, `character_cards` 106, `skills` 1,910, `race_catalog_slots` 410, `support_cards` 559,
  all identical.
- `GET /` and `GET /legacy` return **200** on the live server on 8000. The dashboard document carries the
  `activeCareer`, `recentVeterans`, `quickActions` and `dataStatus` props and the string
  `no such table` is absent from it.

**Two things this pass suspected and then cleared, recorded because both look like defects.**

1. `data_sources` stayed at 67 rows while 2,016 rows were rewritten, which reads as a breach of the
   Floor's "no fact stored without provenance". It is not: at these grains provenance travels **on the
   row**, and `source_url`, `snapshot_path` and `fetched_at` are non-null on all 1,910 skills and all
   106 cards. Rows holding content with no provenance number **0**.
2. The row's `fetched_at` then moved to the moment of the reparse while `data_sources.fetched_at` stayed
   at the real fetch date, so two clocks disagree. The copy separates them correctly: the skill, card
   and form panels print `read <fetched_at>` and the `data_sources` list prints `fetched <...>`
   (`resources/js/pages/Skills/Show.vue:184`, `resources/js/components/catalog/FormDetail.vue:41`,
   `resources/js/pages/Catalog/Show.vue:389`). Nothing claims a fetch that did not happen.

**One number this pass could not explain, and did not paper over.** The cards reparse reported
`1 skipped (manual or unresolved)` while `character_cards` holds **zero** rows with `is_manual = 1` and
**zero** rows with a NULL `umamusume_id`, and its row count did not change. The counter's meaning lives
in `PipelineRunner`, which this pass did not read, so the skip is recorded as unattributed rather than
assigned to a cause. A future pass should read that counter before treating the message as evidence.

**What stays open.** Half (c): `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` still records a slice as
`Landed` with no leg for `applied to the dev database`, and no gate runs `migrate:status` against the dev
file, so the next migration can sit Pending in exactly this way again. Landing (c) means editing
`AGENTS.md` §9 and the plan's status table, both of which have been fenced against agent edits in every
dispatch since 2026-10-02, so it is the owner's to apply. Closure of this entry is additionally held on
**O-1**: register discipline closes an entry only when the fix is on `origin/master`, and `master` is
unpushed. Everything above is local.

**Correction, 2026-10-06, the same day.** The owner lifted the `AGENTS.md` fence and asked for
corrections, so the §9 half of (c) **landed at `e505f72`**: `migrate:status` on the dev database joins the
Schema row of the §9 change-class table, the hand-off sequence carries a paragraph stating that
`phpunit.xml:64` forces `DB_DATABASE=:memory:` and therefore that a green suite proves nothing about
`database/database.sqlite`, and §18 gains the matching trap. The paragraph above stands as the record of
what was fenced when this entry was filed; what is now false in it is "no gate runs `migrate:status`".
Still open: the plan's `Landed` leg, and this entry's closure, which waits on **O-1**.

### KI-61 The D7 wizard halves landed red at `0006b17` on the owner's instruction, because no browser-spec gate existed for the Preflight screen at the time of commit - FILED 2026-10-06 (D7 hand-off verification phase), OPEN

**Symptom, observed.** After the Preflight controller, StartCareerRequest and the four-step setup
wizard routes were committed, `tests/browser/career-preflight.spec.ts:95` (the case titled `Start
Career creates the run and lands on it`) was observed returning HTTP 500 when Playwright drove the
Inertia PUT against an empty body. The server logged:

`ValueError: "" is not a valid backing value for enum App\Enums\RunStatus`

thrown from `app/Http/Requests/Career/StartCareerRequest.php:113` inside `runAttributes()`. The same
code path tested green via Pest `put()`/`putJson()` for an identical payload, so the failure was
visible only from a real browser Inertia client posting JSON Content-Type.

**Cause, measured.** The compound root cause has two independent layers, both triggered only when the
outer request arrives as `Content-Type: application/json` (the shape Inertia's `useForm({}).put(url)`
produces):

1. **Laravel framework alias layer.** Symfony's `Request::createFromBase()` writes
   `$this->request = $this->json` (shared object reference) for every JSON Content-Type request.
   Because `FormRequest::createFrom($parent)` shallow-copies every ParameterBag by reference rather
   than deep-copying them, a child `FormRequest` produced by `createFrom` shares the parent's
   `request` / `json` bag exactly. Any `replace()` on the child's input therefore mutates the
   parent's input through the same pointer.

2. **The wizard's rerun pattern.** `StartCareerRequest::withValidator()` re-runs each of the three
   child step FormRequests (`StoreDraftDeckRequest`, `StoreDraftLegacyRequest`,
   `StoreDraftBuildTargetRequest`) against its own slice of the composed SetupDraft — calling
   `createFrom` followed by `$child->replace($slice)` exactly once per slice. Each slice has one
   or two keys and replaces the whole shared bag, so after the third child (the deck slice with a
   single `deck` key holding position-filtered slots), every key the parent's own
   `prepareForValidation()` had merged in (`status`, `umamusume_id`, `scenario`, `build_target`,
   `legacy_selection`, `legacy_parents`) was overwritten to absent. The next line of parent code
   that reads `$this->input('status')` received `""` (the ConvertEmptyStringsToNull middleware did
   not run a second time on the mutated bag), and `RunStatus::from("")` raised the ValueError.

Verification evidence: a new Pest regression test titled `it survives all three child reruns with every
merged key intact on an Inertia JSON PUT` was added to `tests/Feature/CareerPreflightTest.php` (lines
308–353), which fires `putJson(route('career.preflight.store'), [], ['X-Inertia' => 'true'])` and
asserts all fourteen merged-key properties (status=Active, scenario, trainee id, build_target purpose +
distance + Speed=800, legacy_selection affinity + legacies count=2, both inheritance_parent_*_ids
resolved, 6 deck slots). The test failed red against the pre-fix rerun body and passed green after
rebuilding the child independently.

**Scope, wider than the screen.** The `createFrom + replace($slice)` anti-pattern is latent in any
Form Request re-validation scheme that runs against a JSON outer request, not just this wizard. Any
future code that composes a child FormRequest from a parent with `createFrom` and then calls
`replace`, `merge` or `set` on the child's input will quietly destroy the parent's own input on the
JSON Content-Type code path, while passing identical tests written in the form-encoded path. The
correct pattern (this entry's closure) is always `FormRequest::create()` with fresh bags rather than
`createFrom`, combined with stripping JSON Content-Type from the child's `$server` so the child
resolves its input source from the populated form ParameterBag and not the empty JSON one.

**Why no gate caught it.** The browser-spec gate for `career-preflight.spec.ts` did not exist in the
handoff at the moment the wizard code landed at `0006b17`; the file was written by the peer's
concurrent session and landed a short time after the wizard commit. Feature tests (`tests/Feature/`)
used `put()` (form-encoded) or internal request routing that preserved separate ParameterBag
instances because they did not go through `Request::createFromBase()` with JSON Content-Type set —
the path the Laravel `call()` implementation takes sets up a custom Request object that bypasses the
`json = request` alias, so the sharing never manifested in the suite. 1,326+ tests passed green
with the crash sitting on the browser path alone.

**Fix, applied without committing (local worktree, awaiting owner approval of the series).**

1. `StartCareerRequest::rerun()` was rewritten to build the child via
   `FormRequest::create($this->fullUrl(), $this->method(), $slice, cookies, files, $server)` where
   `$server` is `$this->server->all()` filtered to strip `CONTENT_TYPE`, `HTTP_CONTENT_TYPE`,
   `HTTP_ACCEPT` and `HTTP_X_INERTIA` keys. This guarantees freshly-allocated ParameterBags for
   every source (query, request, json, attributes) so the child's input mutation never touches the
   parent.
2. Session is reattached (`setLaravelSession` guarded by `hasSession()`), container and redirector
   are copied, and Content-Type is explicitly forced to `application/x-www-form-urlencoded` as a
   defense-in-depth so any sub-path reading headers rather than `isJson()` still sees form.
3. Stray `logger()->info('preflight.probe', …)` debug probe left in `prepareForValidation()` was
   removed, and two unused imports (`Symfony\Component\HttpFoundation\ParameterBag`,
   `Symfony\Component\HttpFoundation\InputBag`) were cleaned.
4. The regression test described above was appended to `CareerPreflightTest.php`.

Post-fix evidence on this worktree (all local — nothing pushed):

- `tests/Feature/CareerPreflightTest.php`: 11 passed, 171 assertions (was 9/153 before the new case
  and the ParameterBag fix).
- `vendor/bin/phpstan analyse --no-progress --memory-limit=1G`: [OK] No errors.
- `vendor/bin/pint --dirty --format agent`: passed.
- `npm run typecheck` (tsc --noEmit): clean.
- `php artisan migrate:status` against `database/database.sqlite`: 44/44 Ran, 0 Pending.
- `composer audit`: one HIGH advisory in `league/commonmark` (GFM Table quadratic DoS,
  `PKSA-m4t9-vsgq-8khn`), pre-existing on this tree, not reachable from a local-only Trainer tool
  with no untrusted Markdown parse path.
- Browser runs against `career-preflight.spec.ts` and `career-build-target.spec.ts`: listed in the
  hand-off checklist, not yet re-run after the fix as of this filing (the Playwright sandbox was
  intermittent in this dispatch; the closure below covers them).

**Closure.** This entry is open pending four things:

1. Owner approval of the commit series (the rerun() fix, the regression test, the import and probe
   cleanup) so the worktree state lands on `master` and can be pushed — the original `0006b17`
   commit that landed red is history, and its fix is still sitting in `git diff` only.
2. `PLAYWRIGHT_BASE_URL=http://127.0.0.1:8141 npx playwright test career-preflight.spec.ts` run
   four times against the built-bundle scratch server and producing 4/4 green, confirming that the
   red Playwright case at line 95 is resolved on the exact code path that reproduced it.
3. The owed D4 browser evidence run `npx playwright test career-build-target.spec.ts` against the
   same base URL, filed alongside §5.4 of the D7 hand-off.
4. `composer lore` and `composer lore-code` re-runs against the final tree, with any new hits
   carrying a one-line context ruling and no forbidden-lexicon hits on display copy.

Once (1) through (4) are done and the work passes a fresh hand-off run of
`php artisan test --compact`, the entry can move to CORRECTED with the closing commit. Closure is
additionally held on **O-1**: register discipline closes an entry only when the fix is on
`origin/master`, and `master` is unpushed.

### KI-62 `ProvenanceBadge.vue` derived its glyph and word once at setup, so a prop that changed in place would print the previous state's word beside the new figure - FILED 2026-10-07 (D8 hand-off), CLOSED 2026-10-09

**Symptom, latent.** `resources/js/components/ProvenanceBadge.vue` read its two render values into
plain consts:

```js
const copy = BADGES[props.state];
const name = props.title ? `${copy.word}: ${props.title}` : copy.word;
```

A `<script setup>` body runs **once per component instance**. Inertia patches a page in place, so a
component whose props change underneath it keeps its instance and its setup does not re-run: `copy`
and `name` stay frozen at the first render's `state`. A screen that re-rendered the badge with a
changed `state` would print the old word (and old glyph) beside the new figure, with no error and no
console warning. Nothing calls it that way today, which is why this is filed as latent rather than as
an observed defect.

**Cause, measured.** The same class was reproduced live, in the same slice, one component over.
`resources/js/components/career/RecommendationCard.vue` derived its band the same way. The D8 browser
case `records Energy through the cockpit correction and then marks one action`
(`tests/browser/career-cockpit.spec.ts`) records Energy through the page's own correction, Inertia
patches the Cockpit in place, and the card kept printing `Recommendation unavailable because Energy
has not been entered.` while the reason lines and the `Go to …` button beside it, read straight from
`props`, updated correctly. That asymmetry — direct `props.x` reads updating and a setup-time `const`
not — is the defect, and it is what makes the badge's case a certainty rather than a suspicion.

**Fix, in tree.** `ProvenanceBadge.vue` now derives both values with `computed`, so they track the
prop:

```js
const copy = computed(() => BADGES[props.state]);
const name = computed(() => (props.title ? `${copy.value.word}: ${props.title}` : copy.value.word));
```

A comment in the file names the Cockpit as the case that proved it, so the next reader does not
"simplify" it back. `RecommendationCard.vue` carries the same fix and the browser case above is its
regression proof.

**Closure.** This entry is open pending:

1. The commit that carries the two `computed` derivations, so the fix is on `master`. Nothing is
   pushed (`O-1`), and register discipline closes an entry only when the fix is on `origin/master`.
2. A regression proof for the badge **itself**, which does not exist yet: no test renders
   `ProvenanceBadge` with a `state` that changes in place. The Cockpit case proves the class, not this
   component. The likely first caller is the Career Timeline (`SCREEN-018`, D14), which re-renders a
   run's history; that slice owes the case. Until then this entry's own evidence is inspection plus
   the sibling reproduction, and the entry says so rather than claiming a green test it does not have.
3. `npm run typecheck` and `npm run build` on the final tree, since the component's props contract is
    unchanged but its two bindings are now refs (both were re-run green on 2026-10-07 with the fix in
    tree; they are listed here as the gate the closing commit re-runs).

**Closed 2026-10-09.** All three conditions are on `HEAD`. The two `computed` derivations are committed
in the tree (parent of `da7df2b`); the badge's own regression test — `tests/browser/provenance-badge.spec.ts`
— landed at `da7df2b` ("test(a11y): pin the ProvenanceBadge in-place update (KI-62 item 2)"); and
typecheck + build were green at filing time. What closure does not cover: the Career Timeline (SCREEN-018,
D14) remains the likely first live caller, and whether D14 adds further coverage is that slice's question.

### KI-63 Inertia's bundled NProgress bar carries `role="bar"`, an invalid ARIA role, so a page-wide axe scan fails at WCAG 2.2 A 4.1.2 whenever a visit is in flight - FILED 2026-10-07 (D8 hand-off), OPEN

**Symptom, observed.** The D8 Cockpit's axe case failed with one critical `aria-roles` violation:

```json
{
  "id": "aria-roles", "impact": "critical", "tags": ["cat.aria", "wcag2a", "wcag412"],
  "nodes": [{ "html": "<div class=\"bar\" role=\"bar\" style=\"transform: translate3d(0%, 0px, 0px); transition: 200ms linear;\"><div class=\"peg\"></div></div>",
              "target": [".bar"],
              "none": [{ "id": "invalidrole", "data": ["bar"], "message": "Role must be one of the valid ARIA roles: bar" }] }]
}
```

The same scan passed on an earlier run, which is the tell: the node is **transient**.

**Cause, measured.** The node is not this repository's markup. It is NProgress, which Inertia ships
and drives for every visit. Its default configuration is in the built bundle
(`public/build/assets/spa-*.js`) and reads:

```js
{ positionUsing: 'translate3d', speed: 200, trickle: true,
  barSelector: '[role="bar"]', spinnerSelector: '[role="spinner"]', parent: 'body',
  template: ['<div class="bar" role="bar">', '<div class="peg"></div>', '</div>', …].join('') }
```

NProgress appends that template to `<body>`, as a **sibling** of the app root `#app`, and removes it
when the visit settles. `role="bar"` is not in the WAI-ARIA role list, so axe reports it as a critical
`aria-roles` failure under 4.1.2 Name, Role, Value for as long as the bar is mounted. Every Inertia
screen in this app is exposed to it, not the Cockpit alone: `tests/browser/accessibility.spec.ts`'s
two page-wide scans have the same exposure and pass only because a settled `goto` usually leaves no
visit in flight.

**Impact, scoped.** A conformance claim of "axe A + AA clean on each screen" is not true while a visit
is in flight on any screen, and the failure is timing-dependent, so it is exactly the kind of
violation that disappears from one run and returns in the next. Nothing here is a Trainer-visible
defect: the bar draws a progress indicator and carries no text or control.

**Workaround, in tree.** `tests/browser/career-cockpit.spec.ts` scopes both of its scans with
`buildAxe(page).include('#app')`, which excludes the framework's chrome and asserts this application's
own tree. That is scoping, not suppression: the excluded node is a sibling of `#app` and belongs to
Inertia, and the reason is written in the spec so a reader does not read the narrowing as a fix. The
shared `tests/utils/accessibility.ts` builder was left unchanged, because its other consumer
(`accessibility.spec.ts`) is another slice's file.

**Closure.** This entry is open pending a decision, and it is the owner's rather than a slice's:

1. **Disable Inertia's progress bar** (`createInertiaApp({ progress: false })` in `resources/js/spa.ts`)
   and re-scan page-wide. Cheapest, and the app already carries its own loading affordance: every page
   that starts a visit renders a `role="status"` line (`Dashboard.vue`, `Cockpit.vue`), so NProgress
   is a second, unlabelled indicator. The cost is losing the bar as a visual affordance on screens
   that have not added their own status line yet.
2. **Keep the bar and narrow every scan** to `#app`, with the exclusion written down. No code change,
   and the conformance claim is restated as "the application tree" rather than "the document".
3. **Keep the bar and file it as an accepted exception** in the gate registry, naming 4.1.2 and the
   third-party origin.
4. Whichever is chosen, `tests/utils/accessibility.ts` is the one place a default scope belongs, so
   that the two page-wide scans in `accessibility.spec.ts` stop being timing-dependent.

### KI-64 The CSV import's Confirm step always fails validation in a browser, because `confirmImport()` posts the run's columns and never the file body - FILED 2026-10-07 (D10 hand-off), CLOSED 2026-10-09

**Closed 2026-10-09.** The fix is in the tree at `851ed51` ("fix(import): post the file body on commit and show the refusal (KI-64)"): `Import.vue`'s `confirmImport()` now posts `csv` and `turns` alongside the run columns, `ImportHistoricalRunRequest` validates the full payload, and `run-import.spec.ts` gains an end-to-end case that previews a two-row sheet, presses confirm, and asserts the redirect lands on the written run. All three closure conditions from this entry's own section are met. What closure does not cover: the end-to-end commit case writes a run, so it belongs on the scratch-database harness; the Pest suite still proves the write against a per-test database, and the browser case is tree-pinned rather than part of a full shared-harness run.

**Symptom, observed.** Driving `/training-runs/import` through a browser — preview a twelve-row CSV,
then press the confirm button — leaves the page on `/training-runs/import` with no run created and no
visible error, and the confirm button holding focus. The URL never changes.

**Cause, measured.** The two halves of the write disagree about the payload.

`resources/js/pages/Runs/Import.vue:112`:

```js
function confirmImport(): void {
    router.post('/training-runs/import', props.preview?.run ?? {});
}
```

`props.preview.run` is composed by `TrainingRunController::importPreview()` from
`$request->only(['umamusume_id', 'scenario', 'status', 'notes'])` — the run's own columns. The CSV
body and the parsed rows are sibling props (`csv`, `preview.turns`), and neither is sent.

`app/Http/Requests/ImportHistoricalRunRequest::rules()` requires both:

```php
$rules['csv'] = ['required', 'string'];
$rules['turns'] = ['required', 'array', 'min:1', 'max:'.self::MAX_ROWS];
```

So the POST is refused at the boundary, the refusal redirects back to the same URL, and because the
confirm form renders no error block of its own the Trainer sees nothing happen.

**Why no test caught it, and why the register is not the cover.** `tests/browser/run-import.spec.ts` says
so in its own header: "Nothing here completes a commit: the confirm step is reached and read, never posted".
That sentence is the spec *documenting* the gap, not covering it: a two-step flow whose second step is never
posted is a spec hiding a defect rather than testing a flow, and it has been green while import could not
complete. The Pest tests drive `importStore` directly with a correct payload, so they never exercise the
component. The browser path is the only one that is broken and the only one with no coverage, and the
failure is **silent at both ends**: the refusal redirects back to the same URL, and the confirm form renders
no error block, so neither the Trainer nor a test that only reads the page sees a validation message.

**Impact.** Import is one of the two ways a run enters this tool, and its second step cannot complete
in the browser at all. `PRD` FR-C-3 and `SCR-RUN-004/005` both describe a working two-step import, and
`SCREEN_SPEC.md` records the screen as implemented.

**Closure.** This entry is open pending:

1. A fix that sends the body with the run: `router.post('/training-runs/import', { ...props.preview.run,
   csv: props.csv, turns: props.preview.turns })`, with `csv` declared as a page prop if it is not
   already. The Pest half already passes, so the fix is component-side only.
2. A browser case that actually posts the confirm step and asserts the run exists, which is the case
   `run-import.spec.ts` deliberately does not have. Without it the fix is unproven.
3. A decision on what the confirm form shows when the write is refused. Today it shows nothing, which
   is the second half of this defect: a refusal that renders no message is indistinguishable from a
   button that does nothing.

The D10 slice did not fix it. Its browser spec needed a run with turns logged, the import would have
been one write instead of eleven, and the defect was found by trying to use it; the spec logs its
turns through the run screen's own form instead, and this entry records what was left.

**Escalated, 2026-10-07.** Two rulings are owed and neither is D10's to make. The component fix is
Laravel Dev's, in `Import.vue`, and it is a small one. The register ruling is QA / Reviewer's: whether a
browser spec that reaches a write and never posts it may continue to be counted as coverage of that flow.
Today `SCR-RUN-004/005` is recorded as implemented on the strength of a spec that does not exercise the
step this defect lives in, and that is the part a reader should not infer.

### KI-65 The D5/D6 wizard halves landed red at `0006b17` and carried a private copy of the parent-name resolution - FILED 2026-10-07 (D9 hand-off, from the plan's §4.1 queue), CLOSED 2026-10-09

**Symptom, as recorded.** `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §4.1 item 1 and the §15 changelog row for
2026-10-06 record that the step-4 and step-5 wizard halves landed at `0006b17` with three failing tests
and three PHPStan errors, no browser spec, and no `SCR-CAR-*` rows, and that no `KNOWN-ISSUES.md` entry
was filed for it at the time. This entry is that entry.

**Cause, measured today.** The item records the cause as the step-4 draft write never producing the
parent identity the run path holds: a draft has no `training_runs` row, so `inheritance_parent_a_id` /
`_b_id` cannot be written, and the wizard has to name each parent through the draft's `legacy_parents`
library picks. Measured on this tree, the landed fix is exactly that reuse: `git diff 0006b17 HEAD --
app/Http/Controllers/Career/LegacySelectController.php` shows the controller's own private
`parentNames()` (22 lines, a second implementation of the same query) deleted and the call replaced by
`AncestryGraph::parentNames(SetupDraft::legacyParents())`, the shared owner `LegacyController` already
uses for the builder and the compare surface.

**Closure, on this tree.** Measured today, against the current code rather than by re-running the bad
commit:

1. `vendor/bin/pest tests/Feature/CareerLegacyDeckStepsTest.php` - **12 passed (248 assertions)**,
   including `it leaves the run-scoped ancestry and deck writes exactly as they were` and
   `it shapes the six nodes the same way for the draft and for a run`.
2. `tests/browser/career-legacy-deck-steps.spec.ts` exists and is **9 passed** on the scratch harness
   (port 8137, `PLAYWRIGHT_BASE_URL`), which is the browser gate whose absence the item names.
3. `SCREEN_SPEC.md` §2 holds both rows: `SCR-CAR-008` (Legacy Select, wizard step 4) and `SCR-CAR-009`
   (Support Deck Select, wizard step 5), each `Implemented 2026-10-06`.
4. PHPStan level 6 reads `[OK] No errors` on this tree (KI-65's second half).

**What closure does not cover.** The three failing tests and three PHPStan errors were recorded from the
plan's status read, not reproduced at `0006b17`: running that commit's suite would need a checkout with
its own `vendor/`, and the fix has since replaced the code they pointed at. The entry closes the process
gap the plan names (a red landing with no register entry), not a live defect: no failing test or
analysis error attributable to D5/D6 remains on this tree as of 2026-10-07.

**Closed 2026-10-09.** All four closure conditions are on `HEAD`:
`CareerLegacyDeckStepsTest.php` exists and is green, `career-legacy-deck-steps.spec.ts` exists (9 passed
on the scratch harness), `SCREEN_SPEC.md` §2 holds `SCR-CAR-008` and `SCR-CAR-009` both marked
`Implemented 2026-10-06`, and PHPStan level 6 reads `[OK] No errors`. What closure does not cover: the
process gap itself (a red landing with no register entry) is closed by this entry's existence, not by
D5/D6's own record, and the four failing tests at `0006b17` were never reproduced in a separate checkout.

### KI-66 The wizard's deck step bound `:is-friend` against a snake_case prop, so the "Friend slot" chip never rendered on step 5 - FILED 2026-10-07 (D9 hand-off, browser pass), CLOSED 2026-10-09

**Symptom, observed.** `tests/browser/career-legacy-deck-steps.spec.ts:174` failed: `#deck-slot-6`
carried `Slot 6 · Friends` and no `Friend slot` chip, while the run-scoped deck builder rendered the chip
correctly. The DOM showed the binding falling through: `<li ... is-friend="true" class="...">` - the
attribute present as a plain HTML attribute, which is what Vue does with an attribute that matches no
declared prop.

**Cause, measured.** `SupportSlot.vue:48` declares the prop as `is_friend` (snake_case, matching the page
payload key the server sends). `Career/DeckSelect.vue:234` bound it as `:is-friend="slot.is_friend"`.
Vue camelizes a kebab-case attribute to `isFriend`, which does not match `is_friend`, so the declared prop
stayed `undefined` and `v-if="is_friend"` never rendered the chip. The other caller,
`pages/Support/Builder.vue:270`, spreads `v-bind="slot"` and therefore passes the snake_case key intact -
which is why the same component rendered the chip on the run-scoped builder and not on the wizard step.

**Fix.** One line, in the caller: `:is_friend="slot.is_friend"`. The prop name was deliberately not
renamed to `isFriend`: `v-bind="slot"` on the other caller passes the payload key, so a rename would have
required touching the server-side payload shape to keep that caller working, for a name the component
shares with its own payload contract.

**Verification.** `career-legacy-deck-steps.spec.ts` 9 passed after a rebuild (`public/build` serves the
component, so a source edit alone does not reach the browser). `support-deck.spec.ts:67` already asserted
the same chip on the run-scoped builder and was green before and after, which is what made the wizard the
odd screen rather than the component the odd component.

**Closed 2026-10-09.** The one-line fix `:is_friend="slot.is_friend"` is on `HEAD` at
`resources/js/pages/Career/DeckSelect.vue:247`, verified by the 9 passing browser cases and the
unaffected `support-deck.spec.ts:67` before and after. What closure does not cover: the deliberate
decision not to rename the prop to `isFriend`, which would have required touching the server-side payload
shape for the `v-bind="slot"` caller on `Builder.vue:270`.

### KI-67 The race catalogue's pinned GameTora document has been withdrawn, so `uma:fetch` can no longer refresh the career calendar at all - FILED 2026-10-07 (D14a hand-off), CLOSED 2026-10-09

**Status: CLOSED 2026-10-09.** `config/uma.php:141` pinned `gametora-race-catalog` at
`https://gametora.com/data/umamusume/race_instances.294424fc.json`. That path now answers **HTTP 404 with a
`text/html` body**. The publisher's live manifest names `race_instances` at `8993fc1b`. The source declares
no `manifest` block, so `SourceFetcher::resolveUrl()` takes the `! is_array($manifest)` branch at `:151` and
requests the pin directly: every `php artisan uma:fetch` of this source fails from here on, and nothing
about the failure is visible in the app.

This is the case `docs/research-scratch/AUDIT-AND-VERIFICATION.md` predicted in the `ADR-0011` scope note:
"`race_instances` is pinned at `294424fc`, which matches the manifest right now and will therefore go stale
silently at its next republish, the same way the characters pin already did." It is a sharper form of KI-24:
there the withdrawn document kept answering `200` with stale content, here it answers `404`.

**Proving commands** (both read 2026-10-07, no proxy):

```bash
curl -sI -H 'User-Agent: Mozilla/5.0' -H 'Accept: application/json' \
  https://gametora.com/data/umamusume/race_instances.294424fc.json   # HTTP/1.1 404 Not Found
curl -s -H 'User-Agent: Mozilla/5.0' -H 'Accept: application/json' \
  https://gametora.com/data/manifests/umamusume.json | grep race_instances   # "race_instances":"8993fc1b"
```

**What still works, and why that makes this easy to miss.** The offline path is unaffected:
`'seed_file' => 'race_instances.json'` (`config/uma.php:146`, landed `8b17703`) fills 410 `race_catalog_slots`
rows from the committed body, and `database/database.sqlite` holds those 410 rows with `fetched_at`
2026-10-01. `migrate:fresh --seed` on a fresh worktree therefore looks healthy and the calendar renders; the
only thing that breaks is a refresh nobody can currently complete. That is the state the scenario-scoping gap
is waiting behind: `SCREEN_SPEC.md` records that 406 of 410 rows carry no `scenario_key`, and a fetch that
cannot reach its document cannot add it.

**Second question for the same owner, deliberately not claimed here.** The same manifest read gives
`characters` = `e0aa6d43` and `character-cards` = `bc892aba`, neither of them the `e9e9ee6d` named in the
`gametora-characters` entry's `seed_file`. Whether that is the same drift, a different document, or the two
grains of one document is the Data Engineer's reading under escalation 5, and this entry does not assert it.

**Closure.** The fix `ADR-0011` already approved for `gametora-skills`: give the entry a `manifest` block
(`url`, `base`, `key`) so the hash resolves per run, with the pinned `url` staying as the documented fallback.
Closure does not cover: the robots and rate-limit note a source change owes `AGENTS.md` §11, the
`characters`/`character-cards` question above, the fact that a resolved hash changes which rows land (so the
410-row figure quoted in `SCREEN_SPEC.md` and in `RaceCalendar.vue`'s comment moves with it), or any of the
scenario-scoping work the refresh unblocks.

**Closed 2026-10-09.** The `manifest` block is on `HEAD` at `config/uma.php:156-160`, matching the
`ADR-0011` pattern already used for `gametora-skills`, and the fix landed at `6984b54`
("fix(fetch): resolve the race catalog URL through the publisher manifest (KI-67)"). `SourceFetcher::resolveUrl()`
now reads the manifest per run and only falls back to the pinned hash, so the stale-pin failure is over. What closure
does not cover: the robots and rate-limit note, the `characters`/`character-cards` question, the 410-row figure
that moves with a resolved hash, and the scenario-scoping work the refresh unblocks.

### KI-68 D12's Inheritance write validates inline in the controller, which is a Floor breach and leaves `StoreTurnEventRequest` as a second, disagreeing owner of the same boundary - FILED 2026-10-07 (D14a session, on the owner's D12 close-out), CLOSED 2026-10-09

**Status: CLOSED 2026-10-09.** Found while answering the D12 close-out review, not by this slice's own change.

**The defect.** `app/Http/Controllers/Career/InheritanceEventController.php:83` runs

```php
$validated = request()->validate([ 'turn' => [...], 'source_name' => [...], ... ]);
```

`AGENTS.md` §5's Floor lists "no inline `$request->validate()`" beside "no business logic in a
controller", and §7 requires a Form Request for every write. This is the only occurrence of the pattern
in `app/Http/Controllers/Career/`: `StoreTurnEventRequest`, `StoreRaceEntryRequest`,
`StoreBuildTargetRequest`, `StoreActionBatchRequest` and the rest of the career writes all use a
Form Request, so the breach is local and the house pattern is intact to copy.

**Proving command.**

```bash
grep -rn 'request()->validate(\|\$request->validate(' app/Http/Controllers/Career/
# one hit: InheritanceEventController.php:83
```

**The second half, which is why this is more than style.** `StoreTurnEventRequest:39` restricts
`event_type` to `self::SOURCES` (the four choice cases: Character, Support Card, Group, Scenario) and
its message at `:56` names exactly those four. D12 writes a `TurnEventType::Inheritance` row from the
controller instead, so the two paths now disagree about what a turn event may be: the Form Request
would refuse the value the controller writes. `SCREEN_SPEC.md:1905` records D11's ruling that the enum
must **not** be widened to satisfy a displayed source ("the write rejects it … recorded here rather than
resolved by widening the enum"), and no owner ruling names the `Inheritance` case: the only record is
`SCREEN_SPEC.md:2357`'s change-log line, which states the fact rather than authorizing it.
`TurnEventType::Failure` is the in-repo precedent for a non-choice, machine-written event type
(`TrainingRunController.php:1750`, documented at `SCREEN_SPEC.md:350`), so the case itself is
defensible; what is missing is the ruling, and an agent reading only the enum will take it as
precedent for the next case. `turn_events.event_type` is a plain `string(30)`
(`database/migrations/*create_turn_events*`), so no schema change is needed either way.

**Closure.** Move the write to a Form Request (its own, or an inheritance branch of
`StoreTurnEventRequest` decided by whoever owns that request), and have the owner either rule the
`Inheritance` case in or record why `Failure`'s precedent covers it. Closure does not cover: whether
D12's seven feature cases still pass once the boundary moves (`tests/Feature/CareerInheritanceEventTest.php`
is untracked and was written against the inline path), the `StoreTurnEventRequest::SOURCES` vocabulary
itself, or any of the D11 screen's behaviour.

**Closed 2026-10-09.** Both halves are fixed on `HEAD`: the write was moved to
`StoreInheritanceEventRequest` (`app/Http/Requests/StoreInheritanceEventRequest.php`), replacing the inline
`request()->validate()` at `InheritanceEventController.php:83`, and the docblock explicitly records that
`event_type` is set to `TurnEventType::Inheritance` by the controller itself, following `Failure`'s precedent
as a non-choice, machine-written case. `StoreInheritanceEventRequest` is now tracked at `HEAD`
(`git ls-files --error-unmatch` exits 0), and `grep -rn 'request()->validate(\|\$request->validate('
app/Http/Controllers/Career/` returns zero hits. What closure does not cover: the seven D12 feature cases
needing re-verification against the Form Request boundary, and whether `CareerInheritanceEventTest.php`
should be committed.

**Attribution note.** D12 was built by another session in this shared worktree; this entry is filed by
the D14a session because the close-out review asked for the enum's authorization and the search turned
up the breach. The D12 author owns the fix.

### KI-69 The browser suite has no fixture-data contract: five cases assert an empty-state surface, seven need a populated Veteran library and one reads the artwork mirror off the disk - FILED 2026-10-07 (D13 session, on the owner's D11 close-out review), OPEN

**Status: OPEN.** 2026-11-18 register reconciliation: the index records closed-family CLOSED (fixture contract is pinned in playwright.config.ts); this historical OPEN line is retained, not current status.  Filed while answering the D11 review's question "is the suite flaky, or did something
regress after those closures". The answer is neither: every one of the fourteen failures is
**deterministic**, and each is a harness precondition rather than a product defect. Nothing here is
flaky across runs on a fixed harness.

**The shared cause.** `playwright.config.ts:7` hardcodes `const port = 8127`, and `webServer.command`
is `php artisan serve --port=8127` with `reuseExistingServer: true`. That server takes its database from
`.env`, which is `DB_DATABASE=database/database.sqlite`: the **shared dev file**. Plan §4.1 item 7 states
the opposite requirement, that "the browser suite still runs against a scratch database on port 8137 with
`PLAYWRIGHT_BASE_URL`: it asserts an empty runs and veterans table". The config and the plan disagree, and
an unqualified `npm run test:browser` follows the config. The D11 full-suite reading was taken that way:
its own log line names `http://127.0.0.1:8127/training-runs/150`, and `database/database.sqlite` holds
five Active runs (`id` 7, 52, 107, 136, 216) with `sqlite_sequence` at 216.

**Class 1, empty-state assertions (5 of the 14).** Each of these depends on a surface that only renders
when the runs table holds no rows: `runs.spec.ts:41` and `career-legacy-deck-steps.spec.ts:268` assert
`getByText('No runs yet')`, `dashboard.spec.ts:65` asserts `getByText('No active career. Start a new
training run.')`, and `dashboard.spec.ts:163` asserts the `Start a new training run` link.
Proven both directions on a scratch DB at `.scratch-uma/cited/d11-iso.sqlite` (`migrate --seed`, served on the
session's own port 8141 with `DB_DATABASE` and `PLAYWRIGHT_BASE_URL` set):

```bash
# wiped scratch: PASS
PLAYWRIGHT_BASE_URL=http://127.0.0.1:8141 npx playwright test runs --grep "empty"                 # 2 passed
PLAYWRIGHT_BASE_URL=http://127.0.0.1:8141 npx playwright test dashboard --grep "empty career"     # 1 passed
PLAYWRIGHT_BASE_URL=http://127.0.0.1:8141 npx playwright test career-legacy-deck-steps            # 9 passed (2.8m)
# shared dev file, five runs: the same four cases FAIL with `getByText('No runs yet') … element(s) not found`
```

`dashboard.spec.ts:105` is the same class for a different reason: at `:120` it calls `boundingBox()` on
`getByRole('link', { name: 'Start a new training run' })`, and a dashboard that holds runs replaces that
empty-state call to action with career content, so the locator never resolves and the case times out at the
180s budget.

**This also voids §4.1 item 4's closure as a durable claim.** That closure records the empty-table defect
being cleared because "the scratch database holding a stale run from a crashed spec … was deleted from
that database". Deleting one row is a one-time manual reset, not a fix; the premise returns as soon as any
spec crashes or any other session writes. Item 4 is closed for that pass, not closed forward. The closure's
other fix is uncommitted too: `git status --porcelain tests/browser/career-legacy-deck-steps.spec.ts` reads
`M`, and the diff is the scoped `The seven support types…` assertion replacing the 54-element
`getByText('Wit')`. So `HEAD` at `55be0cd` still holds the selector the closure says was fixed
(`git show HEAD:tests/browser/career-legacy-deck-steps.spec.ts | grep -c "getByText('Wit')"` reads 1), and a
fresh worktree checking out `HEAD` reproduces that failure as well.

**Class 2, the artwork mirror (1 of the 14).** `support-cards.spec.ts:171` asserts
`#support-card-results img` has count 0, i.e. that the mirror holds no file. `storage/app/private/artwork`
on this tree holds **665 PNG files**, so the precondition is false on disk and the case fails on a wiped
database too (proven above: `1 failed` with the scratch runs table empty). This is not a new ruling to
make. Plan §4.1 item 5 already ruled exactly this class for `catalog-detail.spec.ts` — "was asserting the
disk rather than the screen; it now asserts the shape of whichever state the tree is in, the same ruling
`support-deck.spec.ts` recorded for the picker's thumbnails" — and `support-cards.spec.ts` is the third
instance that the per-file fix missed.

**Class 2 closed in tree at `d36fd12` ("test(browser): stop asserting the artwork mirror is empty (KI-69 third instance)").**
Following the `catalog-detail.spec.ts` ruling at plan §4.1 item 5, `support-cards.spec.ts:172` now asserts
the shape of whichever state the tree is in: `toHaveCount(0)` on `img[src=""]` holds unconditionally (an empty
`src` is never valid per `DESIGN.md` §4.7), and the frame-shaped assertions branch on `framed.count()`
exactly as the sibling case does. KI-69 stays OPEN for its classes 1, 3 and 4; only this class is closed.

**Class 3, the fixture needs data no code path creates (7 of the 14).**
`tests/browser/career-inheritance-event.spec.ts` is **untracked**, as is the whole of D12:
`git status --porcelain` reads `??` for `app/Http/Controllers/Career/InheritanceEventController.php`,
`resources/js/pages/Career/InheritanceEvent.vue`, `tests/Feature/CareerInheritanceEventTest.php` and the
spec (KI-68 records the same status for the feature test). Every case except `:234` calls
`openInheritanceEvent()`, which at `:80` does
`select('select[name="legacies.0.legacy_id"]', {label: 'Symboli Rudolf'})`. That select is seeded from
`LegacyController::roster()` (`:308`), which reads the **`veterans` table**. Two measured facts:

- `veterans` is empty on every database in reach: `database/database.sqlite` 0 rows,
  `.scratch-uma/cited/browser.sqlite` 0, and a fresh `migrate --seed` 0. No seeder touches it
  (`grep -ril veteran database/seeders/` returns nothing) and `app/Actions/RecordVeteran.php` is referenced
  only in docblocks, never called. So the roster picker renders no options, and Playwright waits out its
  180s budget on `did not find some options`. Re-running the whole spec on the fresh seeded scratch
  database reads **7 failed, 1 passed (22.9m)**, and all seven stack traces end at
  `career-inheritance-event.spec.ts:80:63` — the same seven names and the same failure point the D11
  full-suite run recorded. The one green case is `:234`, the only case that never calls the fixture.
- Inserting four Completed runs with matching `veterans` rows moves the failure off `:80` and onto `:81`,
  `input[name="legacies.0.rank"]`, which the shipped `Builder.vue` **never renders**: its inputs carry
  `v-model` and `:id="rank-${parent.slot}"` with no `name` attribute at all. The only `name` the page
  emits is `legacies.${index}.legacy_id`, plus `affinity`. `ancestors.N` and `sparks.N.kind` are missing
  the same way. The spec was written against a form contract the component does not have.

**So the plan holds two contradictory requirements at once.** Item 7 says the suite needs an *empty*
veterans table; this fixture needs veterans with specific names. No single scratch database satisfies
both, which is the actual defect: there is no fixture-data contract for `veterans`, and no committed
path that populates it.

**Nothing here is flaky.** Each class above was measured twice on the same harness and landed in the same
place both times, on the same database state.

**Class 4, the trainee step loses its flash (1 of the 14).** `career-trainee-select.spec.ts:88` **also
reproduces on a wiped scratch database**, so it is not the empty-table class. It fails at `:104` on
`getByText('Trainee set: Admire Vega.')`. The three candidate causes were tested in order and two are
cleared:

1. *Redirect shape or the shared `flash` prop.* **Cleared.** `TraineeSelectController::store()` does
   `redirect()->route('career.trainee')->with('status', "Trainee set: {$trainee->name}.")` and
   `HandleInertiaRequests:49` shares `'flash' => ['status' => fn () => $request->session()->get('status')]`.
   A feature-level probe on the same middleware chain passed both
   `assertSessionHas('status', 'Trainee set: Admire Vega.')` and
   `assertInertia(...->where('flash.status', 'Trainee set: Admire Vega.'))`. The server side is correct.
2. *`preserveState` or `only` skipping shared props.* **Cleared.** `choose()` at `TraineeSelect.vue:172`
   passes only `preserveScroll` plus `onSuccess`/`onFinish`; neither `preserveState` nor `only` appears in the
   write. The filter form's `router.get(..., {preserveState: true})` at `:144` is not on this path: `</form>`
   closes at `:292`, well before the card list at `:321` and the button at `:375`, so Enter on the button
   cannot submit that form. Measured directly: a mouse click and a keyboard Enter fail identically, so the
   keyboard path is not the defect.
3. *The layout remount eats the one-shot flash.* **Partly supported, and the mechanism is now narrower.**
   A request trace on the live page shows exactly two requests after the write:
   `PUT /career/setup/trainee [X-Inertia=true]` answered **303**, then
   `GET /career/setup/trainee [X-Inertia=-]`. The follow-up carries no `X-Inertia` header at all, i.e. it is
   a **top-level document navigation**, not the Inertia XHR visit the client normally makes. The page that
   renders from it has no flash element (`main p.mb-4` contents `[]`), while the draft state it does render
   (`Stored choice: Admire Vega`) proves the write landed.

**Still open, stated as the live hypothesis rather than as unknown:** why does this write's 303 resolve to a
document reload where the wizard's other writes do not? `LegacySelectController:124` and
`DeckSelectController:117` flash the same way, on the same `SetupLayout`/`AppLayout` pair, and their text
renders (`career-legacy-deck-steps.spec.ts:268` asserts `Legacy recorded.` and `Deck saved.` and is 9 passed
in isolation). The one structural difference measured so far is that `store()` redirects to the URL the SPA is
already on, so the reload re-enters the same route; the other two are being tested as the discriminator. Who
ever picks this up should start there, and the reproduction is four lines of scratch spec, not a theory.

**Closure.** Name the harness in `playwright.config.ts` instead of leaving it in prose: point the suite at
a scratch database it creates and wipes itself, so class 1 cannot recur when a peer writes to the dev
file. Apply item 5's existing disk-state ruling to `support-cards.spec.ts:171` (class 2). For class 3,
the D12 author either seeds the Veterans the fixture picks (a committed seeder or an in-spec data setup)
and corrects the selectors to the `:id` contract `Builder.vue` actually renders, or the spec stops driving
the Builder and reaches `legacy_selection` the way the run screen does. Class 4 needs its own investigation
from whoever owns the wizard's trainee step.

Closure does not cover: whether `RecordVeteran` should gain a caller (that is D16's open half, and a product
decision rather than a test fix); whether class 4 is a page-side or controller-side fix; and any product
behaviour of the Legacy Lab, the runs list or the dashboard, none of which this pass found broken.

**Attribution note.** None of these fourteen is a D11 or D13 defect. Filed by the D13 session because the
owner's D11 close-out review asked whether the queue was flakiness or regression; the D12 author owns
class 3, and the harness owner owns the config change.

**Dated re-read 2026-10-08 (documentation-sync pass): one of the "closure does not cover" clauses is now
false, and the entry stays OPEN for its reported classes.** The clause "whether `RecordVeteran` should
gain a caller (that is D16's open half...)" is superseded: D16 landed `SaveVeteranController` as
`RecordVeteran`'s first caller, wired at `routes/web.php:237-240` (the `runs.veteran` / `runs.veteran.store`
pair), so the write path the class-3 fixture needs now exists. That resolves the *populate-the-library*
half; it does **not** resolve the entry's reported defects, each still measured on this tree:
`playwright.config.ts:7` still hardcodes `port = 8127` with no `DB_DATABASE`, so an unqualified
`npm run test:browser` still points at the shared dev file (class 1 and the harness half, open);
`support-cards.spec.ts:171` still asserts the artwork-mirror-empty condition (class 2, open);
`resources/js/pages/Legacy/Builder.vue` still emits no `name="legacies.0.rank"` (or ancestors/sparks)
attribute while `tests/browser/career-inheritance-event.spec.ts:72` still drives one, so the class-3
selector contract mismatch stands (measured by grep on 2026-10-08); and class 4's investigation is
unattributed. The entry's status line stays OPEN; this note records that one of its premises changed, not
that the defect it names closed._

### KI-70 Four shared files are being edited by concurrent sessions in one working tree, and one committed screen's route exists only in the working copy - FILED 2026-10-07 (D13 session, on the owner's instruction), OPEN

**Status: OPEN.** This is a process hazard, not a code defect. It is filed because the next editor can
silently destroy another session's in-flight work, and one instance has already happened: the owner reports
that a concurrent session edited `app/Http/Controllers/Career/CockpitController.php` underneath the D11 pass
and reverted its event note. The re-application survived; this pass did not observe the revert itself and
reports the measured state below rather than the incident.

**Measured state, 2026-10-07.** `git diff --stat` against the working tree:

| File | Uncommitted churn |
| --- | --- |
| `SCREEN_SPEC.md` | 426 lines |
| `app/Http/Controllers/Career/CockpitController.php` | 222 lines |
| `routes/web.php` | 44 insertions unstaged, plus 1 deletion staged |

The owner's review cited 228 changed lines for `SCREEN_SPEC.md`; it measures 426 now, so the file grew while
this session worked. Treat any number quoted for these four paths as stale until re-read.

**Two concrete instances, both at 07:19:43 on 2026-10-07.** A concurrent session wrote a batch of files in
one second, and two of them broke another session's work:

- `config/scenarios.php` was caught mid-write by a `php artisan test` run, which aborted with
  `strict_types declaration must be the very first statement in the script`. The file lints clean and returns
  its array now, so the reading was torn, not wrong — but 15 of that run's 15 failures were
  `LegacySearchRequest.php:44` `array_keys(): Argument #1 ($array) must be of type array, null given`, i.e.
  five unrelated suites reported a configuration that no longer existed. A gate result taken during that
  window is not evidence about the tree; re-run before believing a count.
- `resources/js/pages/Preferences/Edit.vue:81` — **CLOSED 2026-10-07, no KI owed.** The stray brace stood in the working tree and failed `npm run build` for every session in this tree, because Vite builds the whole page glob: a screen none of them is touching makes the bundle for all of them, and that in turn blocked the browser gate for any slice, since `public/build/manifest.json` could not be regenerated to include a new page. It is a D18 file, not a peer's, and D18 closed it. **Blocked, then unblocked; final state verified by rebuild + browser spec.** Four reports gave four incompatible stories for one character; the authorship of the intermediate version is not knowable from the current tree and is not recorded. The plain facts that matter: the file now compiles, the build succeeds (955 modules), and the tablist renders in `scenario-panel.spec.ts`'s output. The entry is closed rather than re-litigated.

The second is the expensive shape of the hazard: it is not a lost edit but a shared gate held hostage by one
unsaved file. Closure does not extend to fixing another session's in-flight file; the owner's standing rule
on this is that a peer's mid-edit work is left alone and named, as the CockpitController analysis error was
in the D13 hand-off.

**The sharpest instance is `routes/web.php`.** The `runs.races.decision` route — D10's Race Decision screen,
recorded in plan §8 as `Landed` at `55be0cd` — is present in the **working copy only**:

```text
55be0cd: use App\Http\Controllers\Career\RaceDecisionController;   (import, no route: 1 occurrence)
index  : (the import deleted by a staged change from another session: 0 occurrences)
worktree: use …; + Route::get('/training-runs/{run}/races', [RaceDecisionController::class, 'show'])  (2)
```

So `git show 55be0cd:routes/web.php` registers no route for a screen the plan calls landed, and a working-tree
reset of this file takes the route with it. The staged deletion of the import is a second session's edit
pointing the other way; neither is wrong on its own, and the pair is why this needs a rule rather than a fix.

**Instruction to the next editor of these four paths.** Re-read the file immediately before writing, and
re-read it again after any `git add`, `git stash` or commit you did not make: `git diff --stat` and
`git diff --cached --name-only` are two commands and they are the whole check. Commit with an explicit
pathspec (`git commit -m … -- <path>`) so a peer's staged entry stays staged and untouched — verified working
on this tree at `b5d69be`, where the two index entries survived the commit. Never `git add -A`, never
`git stash pop`, and never treat a clean `git status` as evidence that a shared path is yours to rewrite.

**Proving command.**

```bash
git diff --stat -- SCREEN_SPEC.md app/Http/Controllers/Career/CockpitController.php routes/web.php
git diff --cached --name-only
php -r '$h=shell_exec("git show 55be0cd:routes/web.php");echo substr_count($h,"RaceDecision");'   # 1, no route
```

**Closure.** No commit is possible here without an owner decision on sequencing, because four sessions share
one working tree and `master` is the branch of record with no CI to catch a partial landing. Closure needs
either per-slice worktrees (the `.worktrees/` sibling directory this project already uses) or a written rule
naming who owns each of these four paths at a given time. Closure does not cover: the correctness of any
concurrent session's edits, the staged entries themselves, or whether `55be0cd` should be amended (it should
not; a follow-up commit is the only safe shape here).

### KI-71 Twenty-seven career-phase files, including whole slices the plan marks Landed, exist only in the working tree - FILED 2026-10-07 (D13 session, on the owner's instruction), CLOSED 2026-10-09

**Closed 2026-10-09.** All twenty-seven census files named in this entry are now tracked in `HEAD`: the D11–D16 slices landed at `b494d6f` ("feat(career): land slices D5-D16, the career nav shell and the load-speed fixes"), committing the controllers, pages, components and tests listed in the census table. `git ls-files --error-unmatch` resolves all thirty named paths across the ten controller files, sixteen Vue/SFC files and seventeen test/spec files. `git status --short` on this working tree shows no staged or unstaged deletions of any of them, and the only untracked files are three new cockpit test files (`CockpitRunIdentityTest.php`, `CockpitTeamPanelTest.php`, `CockpitUnityCupCountersTest.php`) that postdate this entry. What closure does not cover: KI-70's process-hazard caveat still applies to any future concurrent edits, and KI-69's fixture-contract defect still blocks a full shared-harness browser run of the slices these files test.

**Status: OPEN. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** A `git checkout`, a `git clean`, or any session resetting the working tree deletes these
slices outright: there is no commit to restore them from, and no CI, remote branch or bundle holds a copy.
Filed because the KI-69 attribution depends on D12's untracked state, and because a reader of plan §8
currently cannot tell which "Landed" rows are in `master` and which are in a directory.

**Census.** `git status --porcelain` names 49 untracked paths on this tree, **27** of them career-phase code
(filtered on `Career`/`career` plus `RunRaceStripTest.php`; this session's own
that file is untracked too and is not in the 27). The
per-slice shape:

| Slice | Plan §8 status | Untracked files |
| --- | --- | --- |
| D11 Event Decision | Landed | `Career/EventDecisionController.php`, `Career/EventDecision.vue`, `career/EventCard.vue`, `CareerEventDecisionTest.php`, `career-event-decision.spec.ts` |
| D12 Inheritance Event | Landed, "All gates passed" | `Career/InheritanceEventController.php`, `Career/InheritanceEvent.vue`, `CareerInheritanceEventTest.php`, `career-inheritance-event.spec.ts` |
| D13 Skills Planner | built this session | `Career/SkillsPlannerController.php`, `Career/SkillsPlanner.vue`, `career/SkillPlanRow.vue`, `CareerSkillsPlannerTest.php`, `career-skills-planner.spec.ts` |
| D14a Race Strip | Landed | `career/RunRaceStrip.vue`, `RunRaceStripTest.php`, `career-race-strip.spec.ts` |
| D10 Race Decision | Landed at `55be0cd` | its browser spec `career-race-decision.spec.ts` is untracked, though its controller is committed |
| not numbered in §8 | — | `Career/ResultController.php`, `Career/Result.vue`, `CareerResultTest.php`, `Career/TimelineController.php`, `Career/Timeline.vue`, `career/CareerTimeline.vue`, `CareerTimelineTest.php`, `career-result.spec.ts`, `career-timeline.spec.ts` |

The registry rows are untracked too: `SCR-CAR-014`, `SCR-CAR-015` and `SCR-CAR-016` are in the working
`SCREEN_SPEC.md` and **absent from `55be0cd`** — `git show 55be0cd:SCREEN_SPEC.md` contains none of the three.
`routes/web.php` shows the same split in the opposite direction, per KI-70.

**What this does to the plan's own claims.** For these slices "Landed, all gates passed" is a statement about
an uncommitted directory. It also dissolves one KI-69 reading without further argument: §8 records D12's
browser spec green while that spec is unrunnable on the tree as seeded, and there is no commit at which it
could have been either.

**Closure.** Commit each slice as its own change with its tests, in slice order, with the owner fixing the
sequence because four sessions share the tree (KI-70). The verification cost is small and the loss cost is
total: a green suite does not protect a file `git` has never seen. Closure does not cover *which* session
commits which slice; whether D12's spec should land before its KI-68 boundary fix and its KI-69 class-3
fixture defect do (recommended: not); or the `veterans` fixture ruling now open as plan §4.1 item 10.

**Attribution note.** D13's five files are this session's and are named here rather than committed: the owner
authorized exactly one commit in this follow-up, `b5d69be` for the D5/D6 selector fix, and a slice commit is
not implied by a file edit.

### KI-72 The library's tag filter is case-sensitive, so a hand-typed tag is unfindable by its capitalised suggestion - FILED 2026-10-07 (D16 follow-up, on the owner's ruling), CLOSED 2026-10-09

**Closed 2026-10-09.** The fix is in the tree: `database/migrations/2026_10_08_180000_add_tags_normalized_to_veterans_table.php` adds the folded column and backfills it, `Veteran` folds `tags` into `tags_normalized` in a `saving` hook so no writer can desync it, and `ListVeterans.php:63` filters with `whereJsonContains('tags_normalized', mb_strtolower($tag))`. `VeteranLibraryTest.php:163` pins the case-insensitivity across `Speed` / `speed` / `FRONT RUNNER` / `front runner`. What closure does not cover: `ListVeterans.php:19-20`'s docblock still says the tags are "searched through `tags`", which the code no longer does; that prose is stale and left for a docs pass.

**Status: OPEN. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** `StoreVeteranRequest::prepareForValidation()` de-duplicates tags by `mb_strtolower`
(`app/Http/Requests/StoreVeteranRequest.php:131`) and stores the first spelling exactly as typed, so a
Trainer who types `speed` keeps `speed`. The library's tag filter answers the `Speed` suggestion with
`whereJsonContains('tags', 'Speed')` (`app/Actions/ListVeterans.php:61`), and SQLite compares JSON string
elements case-sensitively. The stored row and the chip then disagree silently: the Veteran exists, the
filter says it does not, and nothing errors. The suggestion chip is the library's discovery path, so the
miss lands on exactly the free-text half of the field the Save Veteran screen exists to offer.

**Proving file.** `ListVeterans.php:60-62` (one `whereJsonContains` per tag, case-sensitive) against
`StoreVeteranRequest.php:99-141` (case-insensitive de-duplication, verbatim storage). The D16 review
reproduced it end to end: a career filed with the tag `speed` returns no row for the filter value `Speed`
and returns the row for `speed`.

**Closure.** A normalized companion column (the stored tags keep the Trainer's spelling; the filter matches
a lowercase twin) is a schema change under §11's migration package, not a UI edit, which is why this is
filed rather than folded into D16. Closure does not cover the filter's displayed wording, nor the
`veterans` fixture ruling that KI-69 class 1 and plan §4.1 item 10 hold open, which any browser-level
regression test for this defect needs first.

---

## KI-70 — E1's 44px-floor sweep fails on a cockpit control, not the scenario panel

**Filed 2026-10-07, by the D18 close-out. CLOSED 2026-10-07 by the E1/E2 pass (closure below). Owner: the E1 session.**

`tests/browser/scenario-panel.spec.ts:153` ("keeps the 44px floor across the cockpit and reflows at 320
px") fails on **control 11 at 32px**:

```text
Error: control 11 is not sized to the 44px contract
Expected: >= 44
Received:    32
```

**Not D18's defect, and not the scenario panel's.** The test sweeps `main a, main button` across the
whole Unity Cup cockpit page, so its index counts every control on the page, not only the ones the
scenario panel draws. The error-context snapshot shows the failing page is the cockpit after a
run-delete, and control 11 is an element on the cockpit — D18's slice touches `Preferences/Edit.vue`,
`PreferenceController.php`, `AppLayout.vue` and the preferences specs, none of which is the cockpit.

The panel itself renders correctly in all seven passing cases, including the 320px reflow check (the
overflow assertion at line 175 passes — no sideways scroll). The 44px failure is a cockpit control
that predates E1 and sits outside every Phase D slice's scope.

**Proving file.** the cockpit page snapshot ref `f2e3`,
page snapshot ref `f2e3`, showing the cockpit shell with control 11 measuring 32px.

**Owner.** The E1 session, when its panel row is next opened. The cockpit control is not in E1's
remit either, so the fix is either a `min-h-11` hoist onto the offending element (the same pattern the
`Go to the run record screen` link uses) or a narrowing of the sweep to the panel's own controls — the
E1 session chooses. Not filed against D18, and not closed by D18's close-out.

**Closed 2026-10-07 by the E1/E2 pass, first remedy of the two the entry names.** The offending control
is identified: `resources/js/pages/Career/Cockpit.vue:327`, the `Career Timeline` door the D14 pass added
as an inline link inside a `text-xs` sentence, carrying `font-medium text-ink-strong underline` and no
`min-h-11`, so it measured 32px. It was hoisted out of the sentence to the standalone
`mt-2 inline-flex min-h-11 items-center` pattern its sibling `Go to the run record screen` link already
used, which is the option the entry prescribes; the sweep was not narrowed.

**Proving command.** A Playwright probe over `main a, main button` on the Unity Cup cockpit reported
`total controls: 13 | under 44px: 0`, and the link as `{"h":44,"cls":"mt-2 inline-flex min-h-11 items-center
text-xs font-medium text-ink-strong under…"}`. `scenario-panel.spec.ts` then passed its 44px case: 8 passed
alone, 18 passed with `ura-panel.spec.ts` together.

**What closure does not cover.** The fix ships in this slice's commit, so a checkout before it still fails
the sweep. It does not cover the second, unrelated 44px finding this pass made in E2's own run: a control
measuring 0px inside a collapsed `<details>` on the URA cockpit, which is not a target-size violation (a
control that is not placed cannot be hit) and which `ura-panel.spec.ts` now handles by measuring visible
controls only, with a floor on the measured count so the skip cannot become a way to pass on nothing. It
also does not resolve the **numbering collision**: this KI-70 and the process hazard filed above it as
"Four shared files are being edited by concurrent sessions" share a number. The register says never
renumber an existing entry, and renumbering this one would break the inbound `KI-70` anchors in the plan
and in this file, so the collision is reported for the owner to settle rather than fixed by inference.

### KI-71 The Grand Concert final is tagged with a scenario key no run carries - FILED 2026-10-07 (E5 hand-off), CLOSED 2026-10-09

**Status: CLOSED 2026-10-09. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** Not caused by E5 and not fixed by it. It is filed here because E5 reads
the same career calendar D10 reads, and reading it whole is what made the mismatch visible. The fix below
was uncommitted at filing but is now on `HEAD` at `480b711`.

`app/Services/DataPipeline/Parsers/GametoraRaceCatalogParser.php` maps the export's `final_live` source key
to `grand_concert`. `config/scenarios.php` keys the same scenario `our_grand_concert`, and that is the key
`ScenarioSelectController` stores on the run. `RaceCatalogSlot::scopeForScenario($run->scenarioKey())`
matches `scenario_key IS NULL` plus the run's own key, so the row tagged `grand_concert` is matched by no
run at all.

**Effect.** The fourth Global scenario's own final is the one `is_mandatory` row tagged `grand_concert`
(`URA Finals Final (Grand Live)`). It therefore never appears on a Grand Concert run's calendar, on
`SCR-CAR-013` (Race Decision), on `SCR-CAR-023` (the planner this hand-off landed) or in the Cockpit's
mandatory list. The other three scenarios are unaffected: their finals are tagged with the key their config
entry carries. The planner's mandatory group and deadline region are consequently short one obligation for
that scenario, and the planner says nothing about it, because it reads the calendar and the calendar has no
such row.

**Proving commands** (both read 2026-10-07):

```bash
php -r '$d=new PDO("sqlite:database/database.sqlite"); foreach ($d->query("select scenario_key, title from race_catalog_slots where scenario_key is not null") as $r) echo $r["scenario_key"]." | ".$r["title"]."\n";'
# grand_concert | Twinkle Star Climax  (and unity_cup, ura_finale, trackblazer; no our_grand_concert row)
grep -n "final_live" app/Services/DataPipeline/Parsers/GametoraRaceCatalogParser.php
# 'final_live' => 'grand_concert',
```

**Closure owed.** Either the parser's map or the config key has to move, and which one is an owner call: the
config key is the one the wizard stores and every scenario-aware lookup reads, while the parser's value is
what the fetched source publishes. Either way the fix needs a reparse (`php artisan uma:reparse <source>`)
to retag the stored row, so it is filed rather than changed by inference.

**What closure would not cover.** `race_catalog_slots` holds no `our_grand_concert` row today, so any screen
that reads a scenario's own races stays one row short until that reparse runs. And the register's existing
numbering collision (two entries numbered KI-70, recorded in the entry above) is untouched by this one.

**Fixed in tree 2026-10-08 (Grand Concert Slice 2), parser side.** The two candidates were not equally
weighted once the const was read whole: `GLOBAL_FINALS_BY_SLOT`'s other three values are `ura_finale`,
`unity_cup` and `trackblazer`, and all three are *the app's* keys, identical to the keys `config/scenarios.php`
declares. The const's contract is therefore the app scenario key, `grand_concert` is the single value that
breaks it, and the config key is the one the wizard stores and every surface reads, so the parser moved:
`'final_live' => 'our_grand_concert'`.

**A reparse alone would not have retagged the row, and this is the part worth carrying forward.**
`StoreRaceCatalogSlots::find()` includes `scenario_key` in the row's identity (`:72`, the null-coalescing
grain the unique index is built on), so changing the emitted key makes the row *unmatchable* rather than
updatable. Running `php artisan uma:reparse gametora-race-catalog` accordingly reported `409 updated, 1
created` and left the old row in place beside the new one:

```text
409 | grand_concert     | URA Finals Final (Grand Live)   <- orphan, reachable by no run
411 | our_grand_concert | URA Finals Final (Grand Live)   <- the correct row
```

The orphan was removed on the same day: it was engine-owned (`is_manual = 0`), referenced by no
`race_entries` row (`count(*) where race_catalog_slot_id = 409` was 0), tagged with a key no config declares,
and reproducible from the snapshot. It was dumped to `.scratch-uma/cited/ki71-orphan-row-409.json` before the
single-row delete, which reported `rows_deleted=1`.

**Proving commands** (2026-10-08, after the fix, the reparse and the cleanup):

```bash
grep -n "final_live" app/Services/DataPipeline/Parsers/GametoraRaceCatalogParser.php
# 'final_live' => 'our_grand_concert',
# scopeForScenario's own predicate, run against the dev file:
#   select ... where (scenario_key is null or scenario_key = 'our_grand_concert') and title like '%Grand Live%'
# 411 | URA Finals Final (Grand Live) | mand=1 | y4      -> grand_live_rows_reachable=1
# rows tagged grand_concert: 0 ; tagged keys are now exactly the four config declares, one each
```

**Regression test.** `tests/Feature/GametoraRaceCatalogParserTest.php` gains the invariant beside the
existing value pin: every scenario key the parser emits on a final slot must be a key
`config('scenarios.scenarios')` declares, asserted over all four slots. The value pin alone would have
passed a fifth scenario's wrong key; the invariant is what makes an undeclared tag a failure, which is the
property that made `grand_concert` a defect rather than a spelling.

**What the fix does not cover.** The identity semantics above are unchanged: a future rename of any
scenario key re-creates this exact orphan, and nothing in the pipeline removes the stale row, so the class
outlives this instance. Nothing here re-runs the parser against a fresh fetch either, so a later export that
renames the slot id would need the same two steps. And the numbering collisions recorded above are still
open.

**Closed 2026-10-09.** The fix is on `HEAD` at `480b711` (parser map corrected to
`'final_live' => 'our_grand_concert'`), the reparse ran (409 updated, 1 created), the orphan row 409 was
dumped and deleted, and `tests/Feature/GametoraRaceCatalogParserTest.php` carries the invariant test.
Proving commands pass on the dev file. What closure does not cover: the numbering collision (two KI-71
entries) and the class's future re-creation on any scenario key rename.

### KI-73 A leaked `php artisan serve` holding :8127 takes the default browser entry point down for every session in the worktree - FILED 2026-10-08 (E6 follow-up 2, on the owner's instruction to diagnose rather than work around), CLOSED 2026-10-09

**Closed 2026-10-09.** The port is per session: `playwright.config.ts:12` reads `PLAYWRIGHT_PORT` (default 8127), and the harness's own webserver command resolves the same port, so a leaked server on the default no longer takes every other session's entry point down. What closure does not cover: a leaked server on a session's own port is still possible; the isolation is per session, not a reaper.

**Status: OPEN. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** Not caused by E6 and not fixed by it. E6 found it while trying to make `npm run
test:browser` work with no override, and the reason it is filed instead of fixed is in "Closure owed".

`playwright.config.ts:7` pins one port (`const port = 8127`), `:36` starts the dev server on it, `:38`
sets `reuseExistingServer: true`, `:37` polls `url: baseURL` for readiness and `:39` allows 60s. The
combination means **one `php -S` on :8127 is the browser gate for the whole worktree**, and every session
shares it.

The failure measured on 2026-10-08: a `php artisan serve` left running by a concurrent session held the
port, and its `DB_DATABASE` pointed at `storage/app/private/planner-scratch.sqlite`, a scratch file that
had since been deleted. Every request therefore threw
`Illuminate\Database\SQLiteDatabaseDoesNotExistException` at `app/Http/Controllers/DashboardController.php:93`
(the home route's `TrainingRun::where('status', RunStatus::Active)->first()`) and answered **HTTP 500 in
4.7s**. Playwright never accepted that listener as ready and never replaced it, so `npm run test:browser`
spent its 60s polling a 500 and reported the web server as unable to start. Freeing the port made the same
command work immediately: it bound :8127 itself (new PID 11544) and ran "251 tests using 1 worker", with
the first eight cases passing at 4.6-14.3s each. So the defect is the shared fixed port plus
`reuseExistingServer`, not the pages.

Two things follow that are worth stating separately, because each one burned an hour.

**A server that dies between turns is worse than one that never starts.** The scratch-server recipe the
worktree has been using backgrounds `php artisan serve` inside one Bash call. When the call ends the
process is reaped, but when it does *not* end cleanly the listener survives with the caller's environment
still baked into it, and that is exactly the 500-ing holder above. The port then reads as "in use by
something" to every later session.

**`kill <pid>` from Git Bash cannot reap a Windows pid, and the usual compound check cannot fail.** The
first attempt this pass was `kill 1472 && ... || echo "port_freed"`: Git Bash reported
`kill: (1472) - No such process`, the `||` arm ran anyway and printed `port_freed`, and the port was still
listening afterwards. `taskkill //PID 1472 //F` returned `SUCCESS` and `netstat` then showed no LISTENING
socket on :8127. **How to apply:** reap with `taskkill`, and prove it with
`netstat -ano | grep ":8127.*LISTENING"` as a command of its own, never as the tail of a chain whose
fallback echoes success.

**A leak does not follow every run.** Checked on 2026-10-08 after the sweep below finished: the server that
run's own `webServer` started (PID 11544) was **not** left holding the port. `taskkill //PID 11544 //F`
returned `ERROR: The process "11544" not found` (exit 128) and `netstat -ano | grep ":8127"` returned no
line at all (exit 1), with a positive control for that check earlier in the same pass, when the identical
command did list PID 1472 as LISTENING. So Playwright reaped the server it started, and the hazard this
entry names is narrower than "every browser run leaks a holder": it is a **session that dies without
teardown**, leaving a listener whose environment outlives its scratch database. That is still enough to
take the default entry point down for every later session, which is why the entry stands, but a reader
should not add a post-sweep reap to their own hand-off as if it were the fix.

**Proving commands** (all run 2026-10-08):

```bash
netstat -ano | grep ":8127"                      # LISTENING 1472
powershell -NoProfile -Command "Get-CimInstance Win32_Process -Filter 'ProcessId=1472' |
  Select-Object ProcessId,CreationDate,CommandLine | Format-List"
# php.exe -S 127.0.0.1:8127 D:\Projects\umamusume-laravel13\vendor\...\resources\server.php
# CreationDate 7/10/2026 10:53:00 PM
curl -s -o /dev/null -w "%{http_code} %{time_total}\n" http://127.0.0.1:8127/   # 500 4.727490s
ls storage/app/private/*.sqlite                   # No such file or directory
taskkill //PID 1472 //F                           # SUCCESS
npm run test:browser                              # Running 251 tests using 1 worker
```

**Closure owed.** Three candidate remedies, none of them E6's to choose, because all three change the
instrument every other session reads: a per-session port (read from an env var so `reuseExistingServer`
can no longer be poisoned by a neighbour), a readiness check that fails fast on a 5xx instead of polling it
for 60s, or a worktree-wide convention that a scratch server is always reaped in the call that starts it.
The first is the only one that survives two sessions on one box. This is a tooling-owner call under
`GOVERNANCE.md` §GATE-REGISTRY, and a scenario slice editing the shared `playwright.config.ts` mid-slice
would move the gate for concurrent sessions without their knowing, which is the thing this entry exists to
prevent.

**What closure would not cover.** Closing this does not explain the collapse the sweep went on to have. The
unoverridden run finished at **19 passed, 52 failed, 180 did not run** of 251 in 1.2h (exit 1). Of the 52,
39 are `worker process exited unexpectedly (code=3221225794)` (0xC0000142, a Chromium worker that could not
initialise), 18 are `Test timeout of 180000ms exceeded` at `page.goto`/`page.waitForURL`, and one is
`browserContext.newPage: Target crashed`. Two independent measurements say the host, not the pages, was the
limit: a single indexed `PDO` read of `training_runs` on the dev file took **over 120s** to return, and the
process table at the same moment showed a peer `php` at 510s CPU alongside four long-lived agent `node`
processes at 12,000-17,000s CPU. A single-process `php -S` serves one document at a time under that load,
which is the contention `playwright.config.ts:19-28` already documents when it explains why its own timeout
is 180s. **This sweep is therefore void as a product signal**, and no case in it is proven either way: the
two E6 cases it reached, `grand-concert-panel.spec.ts:48` and `scenario-panel.spec.ts:58`, are both reported
at `(0ms)`, meaning the worker was already dead and they never executed. Establishing E6's browser gate
needs the run repeated on a quiet box, or against a scratch database copy on a private port per the recipe
the worktree already uses, and the result recorded here rather than inferred.

### KI-74 A gate run on a contended worktree is void as a signal, and a red sweep under load reads as a product regression - FILED 2026-10-08 (E6 follow-up 3), OPEN

**Status: OPEN.** 2026-11-18 register reconciliation: the index records closed-family TERMINAL (contended-box law is a rule, not a defect); this historical OPEN line is retained, not current status.  This is the class, not one run. It invalidated two different gates in one night on this
worktree, and each time the first reading was "the product is broken".

`AGENTS.md` §1 describes the shape of the problem: this is a local-only, single-Trainer tool with **no CI**,
so a command's output is the only evidence that exists. Everything in §9's hand-off therefore runs on the
same box that every concurrent session is running on, against the same `database/database.sqlite`, served by
a single-process `php -S`. `playwright.config.ts:19-28` already documents the consequence and was edited to
180s because of it ("a document queued behind another session's page (or behind `php artisan test`, which is
CPU-bound here) costs what that request costs - 11-16s each, observed at `:8141`"). What it does not say is
that once the box passes a certain load the instrument stops measuring anything at all.

**Measured 2026-10-08, during the unoverridden `npm run test:browser` sweep:**

| Signal | Reading |
| --- | --- |
| Suite outcome | 19 passed, 52 failed, **180 did not run** of 251, 1.2h, exit 1 |
| Failure family 1 | 39 `worker process exited unexpectedly (code=3221225794)` (0xC0000142, worker could not initialise) |
| Failure family 2 | 18 `Test timeout of 180000ms exceeded` at `page.goto` / `page.waitForURL` |
| Failure family 3 | 1 `browserContext.newPage: Target crashed` |
| A single indexed `PDO` read of `training_runs` | **over 120s** to return (exit 0 when it finished) |
| `cat` of a small file | exceeded a 120s tool timeout |
| `Glob` over `node_modules` | exceeded a 20s ripgrep timeout |
| `laravel.log` mtime | unchanged through the timeouts, so the stalled requests were never exceptions |
| Peer load at the same moment | `php` PID 10360 at 510s CPU; four agent `node` processes at 12,000-17,000s CPU |

The suite's own two E6 cases (`grand-concert-panel.spec.ts:48`, `scenario-panel.spec.ts:58`) are reported at
`(0ms)`, which is what a test that never executed looks like. **A sweep like this proves nothing about the
pages it touched**, in either direction, and must not be recorded as a regression list.

**Rule to apply.** Before starting a tree-level browser sweep, take the cheap measurement first: time one
trivial SQLite read (`php -r` on `select id from training_runs limit 1`). If it exceeds a few seconds the box
is contended and the sweep is void before it starts; either wait for a quiet box or run the slice's own specs
against a scratch database copy on a private port, and say which of the two the evidence is. If a sweep has
already come back red under load, report it **void with the counts and the contention readings attached**,
not as a defect list - and do not re-run it repeatedly hoping for a different result, which costs an hour per
attempt and was the mistake made here.

**Proving commands** (all 2026-10-08):

```bash
php -r '$d=new PDO("sqlite:database/database.sqlite"); foreach($d->query("select id from training_runs order by id desc limit 5") as $r) echo $r["id"]."\n";'
# returned 2 rows, after exceeding a 120s timeout
powershell -NoProfile -Command "Get-Process php,node | Select-Object Id,StartTime,CPU | Format-Table -AutoSize"
grep -c "worker process exited unexpectedly" <sweep log>   # 39
grep -c "Test timeout of 180000ms exceeded" <sweep log>     # 18
```

**Owner.** QA / Reviewer for the bar (this is a gate-validity rule, so it belongs beside `GOVERNANCE.md`
§CONSTRAINTS.md and the hand-off sequence in `AGENTS.md` §9), and the tooling owner for anything that makes
the box's load visible in advance. It is not a slice's to fix.

**Closure owed.** A written gate-validity rule: which runs count as evidence, and what a void run must report
with it. The alternative is a contention pre-flight check baked into `npm run test:browser` that refuses to
start a 251-test sweep while a trivial read is stalling. Either one is small; neither is E6's to choose, and
the second edits the shared script every session uses, which is the same objection KI-73 records.

**What closure would not cover.** Closing this does not answer what the 180 unreached cases and the 18 goto
timeouts would say on a quiet box; they still need one clean sweep, and until then the tree-level browser
gate is simply **not run**, which is a reportable state under `AGENTS.md` §15 rather than a failure. It also
does not cover KI-73, which is a different defect on the same port: a surviving listener with a dead database
path. A quiet box with PID-style leak on :8127 still cannot start.

### KI-80 The browser suite's scratch database is one shared repo path, so two sessions in a worktree cannot both run the suite and the second one's setup deletes the first one's data - FILED 2026-10-08 (E6 Grand Concert audit slice), CLOSED 2026-10-09

**Closed 2026-10-09.** The scratch database is per invocation: `tests/browser/global-setup.ts` resolves `PLAYWRIGHT_SCRATCH_DB` when set and otherwise builds `database/browser-scratch-<pid>-<ms>.sqlite`, so two sessions in one worktree cannot collide and the second cannot delete the first's data. What closure does not cover: the default path still sits under `database/`, and no `.lock` file is used, because the pid-and-ms suffix already makes the path unique per invocation.

**Status: FIXED IN TREE, NOT CLOSED.** Found while re-taking the Grand Concert browser evidence on a quiet box; not caused by that
slice and not fixed by it. Filed as KI-75 and renumbered to KI-80 within the hour: a concurrent session's
"Database reference views hand-off" filed a different KI-75 while this entry was being written, and the
register's rule is never to renumber an existing entry, so this one moved instead. That is the third
numbering collision this register has recorded in two days, after the two KI-70s and the two KI-71s.

`tests/browser/global-setup.ts:27` fixes `SCRATCH_DATABASE` to `database/browser-scratch.sqlite`, and `:32-34`
deletes that file plus its `-wal` and `-shm` siblings with `rmSync(..., { force: true })` before re-creating
and re-seeding it. The path is repo-wide, exactly as the port in KI-73 is, so the suite is **single-instance
per worktree** and nothing in the file says so.

Measured 2026-10-08, with the port free and no `PLAYWRIGHT_BASE_URL` set:

```text
npx playwright test tests/browser/grand-concert-panel.spec.ts tests/browser/scenario-panel.spec.ts
Error: EPERM, Permission denied: \\?\D:\Projects\umamusume-laravel13\database\browser-scratch.sqlite
   at global-setup.ts:33
exit=1
```

`database/browser-scratch.sqlite` was present at 2,220,032 bytes with an mtime from that evening; three peer
`php` processes had been alive since earlier that afternoon and none held a port in the 8127-8149 range, so
the handle belonged to a concurrent session's run rather than to the browser server.

**Two failure modes, and only the first one is visible.** The observed `EPERM` merely stops the second
session from starting. The unobserved one is worse: the delete is guarded only by what Windows permits, so
where the handle does allow the unlink, session B removes the database session A is actively serving and A's
remaining cases read an empty schema mid-run. That is the exact class KI-69 was filed to end, re-introduced
between sessions instead of between specs, and it would surface as a red sweep that looks like a product
regression (which is KI-74's misreading).

The observation is not that the peer did anything wrong. KI-69 correctly made the suite own its database
rather than read `.env`'s shared dev file, and correctly did not consider two sessions on one checkout.

**Proving commands** (2026-10-08):

```bash
npx playwright test tests/browser/grand-concert-panel.spec.ts    # EPERM at global-setup.ts:33, exit 1
ls -la database/browser-scratch.sqlite*                          # 2220032 bytes, mtime that evening
netstat -ano | grep LISTENING | grep -E ":(8127|8128|8129|813[0-9]|814[0-9])"   # no rows
powershell -NoProfile -Command "Get-Process php,node | Select-Object Id,StartTime,CPU | Sort-Object StartTime"
```

**Closure owed.** A per-session scratch path, keyed on the same identity a per-session port would use, so the
file is as private as the port is not. That is the same tooling-owner call KI-73 records and the two should
be settled as one question, because they are one design assumption: the worktree's browser instrument assumes
one session and names no owner for that assumption.

**What closure would not cover.** KI-74's contention class, which voids a suite that starts cleanly. And the
Grand Concert browser evidence this slice could not re-take: with the file held, the slice's browser gate
rests on the earlier accepted run rather than a fresh one, which is recorded in the slice report rather than
implied away here.

**Fixed in tree at `4996877` ("test(browser): give every Playwright invocation its own scratch database (KI-80)").
`scratchDatabasePath()` now returns `database/browser-scratch-${process.pid}-${Date.now()}.sqlite` by default,
and `PLAYWRIGHT_SCRATCH_DB` names the path when set. `removeScratchDatabase()` deletes only the resolved path
plus its `-wal`/`-shm` siblings, never a glob. The `/database/*.sqlite*` `.gitignore` entry covers the new
pattern. `tests/browser/scratch-isolation.spec.ts` verifies the path carries this process's pid and that the
sweep deletes only the owned file. The register closes only when the fix is on `origin/master`, and `master`
is unpushed (`O-1`), so the entry stays held.**

### KI-75 `pint --dirty` reformats another session's uncommitted file in the shared worktree - FILED 2026-10-08 (Database reference views hand-off, on the owner's instruction), CLOSED 2026-10-09

**Closed 2026-10-09.** `AGENTS.md` §9 carries the rule, "**Never `pint --dirty` in this tree (KI-75).**", with the explicit-path replacement `pint --test --format agent <paths>` and the controller-file incident recorded. What closure does not cover: nothing enforces it mechanically; it is a written rule an agent reads.

**What happens.** `AGENTS.md` §9 puts `vendor/bin/pint --dirty --format agent` in the hand-off sequence.
`--dirty` collects every file that differs from `HEAD`, which in this worktree is not the same set as the
slice's own files, because several sessions work in one tree (KI-70, KI-71). Measured 2026-10-08: a slice
that touched no controller ran the gate and Pint rewrote
`app/Http/Controllers/PreferenceController.php` with `no_unused_imports`, a file carrying 138 lines of
another session's uncommitted D18b work. The reported result was
`{"result":"fixed","files":[{"path":"app\Http\Controllers\PreferenceController.php","fixers":["no_unused_imports"]}]}`.
Nothing in the output says the file was not the caller's.

**Why it matters.** The bar's own definition of done says "no unrelated file changed" (`AGENTS.md` §15). A
mandatory gate guarantees that clause is broken in a shared tree, so the honest hand-off must report a
change it did not author, and the only repair, `git checkout -- <file>`, would delete the other session's
work. The agent is left choosing between a false report and a destructive revert, which is the shape KI-70
was filed for.

**Proving command.**

```bash
vendor/bin/pint --dirty --format agent          # names a file the run's own slice never opened
git diff --stat -- app/Http/Controllers/PreferenceController.php   # 138 insertions, two authors
```

**Owner.** QA / Reviewer for the hand-off wording in `AGENTS.md` §9, and the tooling owner for the command.
It is not a slice's to fix, and this slice did not fix it.

**Closure owed.** One of the two remedies, plus the §9 row rewritten to name it: (a) the gate runs on the
slice's own explicit paths (`vendor/bin/pint app/Http/Controllers/DatabaseController.php config/reference.php`),
which is what E3 did and what makes the "no unrelated file" clause satisfiable; or (b) a `composer fmt`
alias that reads its pathspec from the file list of the change being handed off. Closure is whichever lands
with the §9 row that cites it.

**What closure would not cover.** It does not undo the line already sitting in `PreferenceController.php`:
that edit stays, and the session owning the file will carry Pint's change inside its own commit. It also
does not touch the condition underneath, several sessions' uncommitted work in one working tree; any
future gate in the sequence that writes rather than reads inherits the same hazard the moment it is given a
`--fix` mode, and `phpstan` escapes it only because it never rewrites.

### KI-76 With a Vite dev server hot, every Inertia render POSTs to the SSR endpoint with no timeout, so a page blocks 30s and answers 500 - FILED 2026-10-08 (F1 residual, on the owner's instruction), CLOSED 2026-10-09

**2026-11-10 status pass (S-RS-REMAINING-1 slices 1.4/0.3):** the .env.example half is closed at HEAD. `INERTIA_SSR_ENABLED=false` is present in `.env.example` (line 80, carried by ancestor `8b2ab3d7`, "fix(ssr): disable Inertia SSR (KI-76 remedy)") with the comment naming the reason (client-rendered app, framework default true, hot-dev-server timeout hang). The optional `INERTIA_SSR_TIMEOUT=3` half was measured and deliberately NOT added: the installed `vendor/inertiajs/inertia-laravel/config/inertia.php` does read `'timeout' => env('INERTIA_SSR_TIMEOUT')` so the key is supported, but with SSR disabled the timeout is unreachable, and the entry's own text names the enabled=false line as the remedy. A line that cannot fire is noise in a file every fresh clone copies; the config default (null) and the disabled flag together cover the KI-76 scenario. The live-DEV-environment question (what `.env` on this host carries) is out of scope for this pass per the runbook (`.env` is never written).


**Closed 2026-10-09.** `.env.example:74` sets `INERTIA_SSR_ENABLED=false` with the reason, and `AGENTS.md` §18 carries the trap. What closure does not cover: `config/inertia.php` stays unpublished, so a local `.env` that omits the key inherits the package default; the fix is the documented env var, not a published timeout.

**Status: OPEN. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** Not caused by F1, not fixed by it, and not fixed in the slice that filed it. The remedy is
shared configuration that every session reads, which is the same objection KI-73 records against a slice
editing the shared harness. Filed with the owner's instruction: "File it; leave it."

**The mechanism, from the files.** The app publishes no `config/inertia.php` (measured: `ls config/inertia.php`
-> no such file), and no service provider touches SSR (`grep -n "ssr" app/Providers bootstrap/app.php
resources/views/app.blade.php` -> no match), so the package's own defaults govern:
`vendor/inertiajs/inertia-laravel/config/inertia.php:24` `'enabled' => (bool) env('INERTIA_SSR_ENABLED', true)`,
`:30` `'url' => env('INERTIA_SSR_URL', 'http://127.0.0.1:13714')`, `:32` `'hot_url' => env('INERTIA_SSR_HOT_URL')`
(null), and **`:34` `'timeout' => env('INERTIA_SSR_TIMEOUT')` -> null**. `HttpGateway::pendingRequest()`
(`vendor/inertiajs/inertia-laravel/src/Ssr/HttpGateway.php:120-132`) applies a timeout **only when that config
value is truthy**, so the SSR request carries none.

`HttpGateway::dispatch()` has two guards before it sends: `:51-53` returns early when SSR is disabled, and
`:55-57` skips the send when the bundle is missing — **but only when Vite is not hot**. While any session runs
`npm run dev`, `public/hot` exists, `Vite::isRunningHot()` is true, the bundle check is bypassed, and the
target becomes the hot origin. `public/hot` on this worktree read `http://[::1]:5174` at 06:11 on 2026-10-08.

**Measured on the live hot origin, read-only, nothing in the tree touched:**

```text
curl -s -o /dev/null -w "%{http_code} %{time_total}s" --max-time 20 "http://[::1]:5174/__inertia_ssr"
-> code=000 time=20.037s   (curl exit 28, operation timeout)
```

The dev server accepts the connection and never answers that path. A Laravel render that posts to it has no
timeout to give up on, so the request sits until the CLI server's `max_execution_time=30` kills the script
mid-render: **HTTP 500**, and on a single-process `php -S` every document behind it queues.

**The discriminating pair** (same `VACUUM INTO` scratch database, `SESSION_DRIVER=file`, differing only in the
env the harness was started with, 2026-10-08):

| Harness | `/` | `/training-runs` |
| --- | --- | --- |
| SSR at the package default (enabled), port 8186 | **500 after 33.47s** | **500 after 30.39s** |
| `INERTIA_SSR_ENABLED=false`, port 8185 | 200 after 1.97s | 200 after 2.45s |

The fatal names the path: `PHP Fatal error: Maximum execution time of 30 seconds exceeded in
vendor/guzzlehttp/guzzle/src/Handler/CurlHandler.php`, frames `#21 .../Ssr/SsrState.php(43):
Inertia\Ssr\HttpGateway->dispatch()` and `#22 storage/framework/views/<root view>.php(18):
SsrState->dispatch()`.

**What this cost, and what it did not.** Measured cost: any case that opens `/` or `/training-runs` on an
SSR-enabled harness gets a 500 instead of a page, which is the Dashboard and the Careers list, two of the three
surfaces F1 asserts on. What is **not** attributable to it: the F1 hand-off's two voided browser passes (8 of 20
tests, then 4 of 16, every failure at `page.goto`) were re-tested with `INERTIA_SSR_ENABLED=false` and failed
the same way, while the same harness answered `curl` on `/` in 0.80s and on `/career/setup/scenario` in 1.48s.
A wedged server does not do that. Those passes were client-side starvation - 25 `chrome`, 13 `node` and 32
`php` processes on the box at the same moment - which is KI-74's defect, not this one. The two hazards
compound: this entry costs 30s and a 500 per affected document, KI-74 costs a whole sweep its meaning.

A previous slice's workaround was to move `public/hot` aside for the length of its run, which cannot be a
standing rule because the file belongs to whichever session is running Vite, and removing it from under that
session is exactly the cross-session interference KI-70 and KI-75 record.

**One correction to a reading made in the same pass.** `/` and `/training-runs` first looked route-specific: on
port 8186 those two hung and the two following documents, the Cockpit and the scenario step, returned in about
2s. Re-probing the same shape later showed `/` fail at 2.0s with a curl error, then answer 200 in 1.86s, and
`/training-runs` 200 in 3.28s. The accurate statement is **intermittent per request**, dependent on whether the
hot origin is up-and-unresponsive at that moment; I did not attribute what made the two later requests fast,
and the entry does not claim to.

**Config-plumbing control, because that was the other hypothesis.** There is no cached config
(`bootstrap/cache/config.php` absent), and booting with the variable unset prints
`ssr.enabled=true url=http://127.0.0.1:13714` while booting with `INERTIA_SSR_ENABLED=false` prints `false`.
The flag reaches the application, so the defect is the missing timeout on a target that does not answer, not
the env wiring.

**Owner.** Laravel Dev or the tooling owner for the configuration (it is not a screen and not a slice's), and
QA / Reviewer for the consequence to the §9 hand-off sequence, which is where "a claim is the command output"
is written.

**Closure owed.** Two remedies, and the choice is the owner's: (a) set a real SSR timeout, either by publishing
`config/inertia.php` or by `INERTIA_SSR_TIMEOUT=3` in `.env.example` and the local `.env`, so a dead endpoint
degrades to a client-side render in seconds instead of a 500 in thirty; or (b) turn SSR off by default for this
application, with the reason written down: the tool is local-only on loopback with no hosting or deploy path
(`AGENTS.md` §1, §12), it has no crawler and no first-paint requirement, and `resources/views/app.blade.php`
renders the Inertia root for the browser anyway. (b) edits the env file every session reads, which is the KI-73
objection, so whichever lands should land as an owner ruling rather than as a slice's convenience.

**What closure would not cover.** It does not make a contended-box sweep valid, which is KI-74's problem, and it
does not recover the two voided passes: the 18 migrated specs named in the F1 hand-off still need one run on a
harness that answers. It also does not decide who may remove `public/hot`; that file remains whichever session
started Vite's.

### KI-77 The working-tree `routes/web.php` imports seven controllers that `HEAD` does not carry, so no single slice can commit the file - FILED 2026-10-08 (Database reference views hand-off, on the owner's instruction), CLOSED 2026-10-09

**Closed 2026-10-09.** All seven controllers are tracked at `HEAD`: `app/Http/Controllers/Career/{EventDecision,InheritanceEvent,SkillsPlanner,Timeline,Result,RacePlanner}Controller.php` and `app/Http/Controllers/DatabaseController.php` each answer `git ls-files --error-unmatch`. `routes/web.php`'s imports therefore resolve against the checked-out tree, and a commit of the file records a tree that can serve its own URLs. What closure does not cover: KI-70's route-registration half is a different line in the same file and stays its own entry.

**What happens.** KI-70 records a route registration pointing at a class that exists only in the working
copy. The same defect now sits one line earlier in the same file: in the *import statement*.
`git show HEAD:routes/web.php` carries ten `App\Http\Controllers\Career` imports and no
`DatabaseController` at all; every one of those ten resolves to a tracked file. The working-tree version
of the same tracked file adds seven imports whose files are untracked. The file is one object with eight
authors' lines in it, and committing it as it stands records a `HEAD` that names classes `HEAD` does not
contain.

**The seven, with the slice each belongs to** (each row is the controller's own docblock, not an
inference): D11 `EventDecisionController` (`SCR-CAR-014`), D12 `InheritanceEventController`
(`SCR-CAR-015`), D13 `SkillsPlannerController`, D14 `TimelineController` (`SCR-CAR-017`), D15
`ResultController` (`SCR-CAR-018`), E5 `RacePlannerController` (`SCR-CAR-023`), and D17
`DatabaseController` (`SCREEN-023`). Six of the seven belong to sessions other than the one filing this.

**Consequence, stated precisely.** A commit of the file as it stands boots, and then cannot serve those
URLs: dispatch resolves the action to a class that is not in the checked-out tree, and the request dies
with `Class "App\Http\Controllers\...Controller" not found`. `php artisan route:list` cannot resolve the
action either. That half of this entry is reasoned from the framework's action-resolution path, not
measured here, because measuring it means committing the file whole; the file-state half above is measured
and reproducible.

**Proving commands (2026-10-08).**

```bash
git show HEAD:routes/web.php > /tmp/head-routes.php
grep -cE '^use App\Http\Controllers\Career' /tmp/head-routes.php   # 10, and 0 DatabaseController
git ls-files app/Http/Controllers > /tmp/tracked.txt                   # 25 files
# every `use App\...` line in the working routes/web.php mapped to app/...php and tested against that list
# -> 7 imports have no tracked file: the seven named above
```

**Why it matters.** `AGENTS.md` §14 makes `master` the branch of record with no CI to catch a partial
landing, and §15 requires that a committed change be self-consistent. This file cannot satisfy either
while the six other slices stay untracked: the first session that commits `routes/web.php` wholesale ships
dead routes under a green-looking diff.

**Number note, and it is not incidental.** This entry was drafted against KI-76 and found the number taken
on arrival: another session filed the Vite-SSR hot-file finding as KI-76 between the two runs, so this one
sits at KI-77. The register already carries two KI-70 headings and two KI-71 headings, recorded in KI-70's
and KI-71's own text. Nothing in the tree checks for a duplicate KI number, which is why three collisions
now exist; `§11`'s "never renumber an existing entry" rule has no instrument behind it, and in a shared
worktree two sessions can pick the same next number within minutes.

**Owner.** Architect, for the per-slice worktree discipline KI-70 and KI-71 already ask for; QA / Reviewer
for the hand-off gate in `AGENTS.md` §9 that would catch it.

**Closure owed.** Three things, and any one of them is small: (a) `php artisan route:list` joins the
hand-off sequence, since it fails on a missing action class immediately and costs one line in §9; (b) the
worktree discipline of KI-70 applied to the tracked files, so a slice's route lines and its controllers
move together; (c) a rule naming `routes/web.php` as not-committable-whole while any import in it resolves
to an untracked file, with the audit above as its check. Closure is whichever lands, plus the §9 or
`GOVERNANCE.md` row that cites it.

**What closure would not cover.** It does not land the seven controllers and does not retire KI-71, the
condition underneath: whole slices existing only in the working tree. Adding `route:list` to the sequence
makes the failure visible sooner; it does not make a partial commit safe. This slice did not fix any of
it: no route-only patch was built. This slice's three routes can land only on HEAD's version of the file,
and the hub they belong to needs six more of D17's routes plus its `databaseIndex` methods on three tracked
catalogue controllers and six uncommitted page components, so the patch widened past the slice before it
was written. That widening is this entry's finding, not its fix.

### KI-78 `uma:backup` changed mechanism, destination handling and timestamp zone on 2026-10-08, and two documents still state the old one - FILED 2026-10-08 (D18b hand-off, on the owner's instruction), CLOSED 2026-10-09

**Status: CLOSED 2026-10-09.** Not a defect report, and the closure owed below is paid: `PRD.md:180` and `ARCHITECTURE-ESSENTIALS.md:76` each carry a dated 2026-10-09 erratum naming `VACUUM INTO` and stating the UTC snapshot naming. The command works, the new mechanism is the safer one, and the
change is uncommitted in the working tree as this is written. This entry is the record the change owed a
reader who relied on the old semantics, because all three of the differences below are observable from
outside the class that was edited.

**The three changes.** HEAD's `app/Console/Commands/UmaBackup.php` (last touched `f0f508c`, 2026-09-27)
versus the working-tree file, which now delegates to `app/Actions/BackupDatabase.php`.

| Aspect | Before, at HEAD | After, in the working tree | What a reader relied on |
| --- | --- | --- | --- |
| Mechanism | `DB::statement('PRAGMA wal_checkpoint(TRUNCATE);')` on the application connection, then PHP `copy()` | `VACUUM INTO` on a PDO connection of its own | The old form **mutated the source database**: a TRUNCATE checkpoint folds the write-ahead log into the main file and empties the `-wal`. Anyone who ran `uma:backup` and then looked at `database/database.sqlite-wal` saw it truncated, and the new form leaves it alone |
| Existing destination | `copy()` overwrote it silently and returned SUCCESS | `RuntimeException`, "A file already exists at ... and a snapshot never overwrites one." | A script that re-ran the same destination path to refresh a snapshot now fails instead of replacing it |
| File name timestamp | `now()->format('Ymd-His')`, the machine's local zone | `now()->utc()->format('Ymd-His')` | Two names in different zones sort differently against a wall clock. `docs/research-scratch/SLICE-RECORDS.md:588-590` already prints both readings side by side (`uma-backup-20260929-153038` against 09-29 23:30 local, an eight-hour offset), so the stored names were UTC-shaped while the code said local. This brings the code in line with what the record already shows |

**Why the mechanism moved.** `VACUUM INTO` runs inside a read transaction of its own, so the target is a
consistent snapshot of a database that may be mid-write. Checkpoint-then-copy is not: under WAL, a `copy()`
can read a main file whose newest frames are still sitting in the log, which is precisely the failure NFR-5
exists to prevent. The Action also opens its own connection rather than borrowing the caller's, because
SQLite refuses a `VACUUM` inside an open transaction outright.

**Proving commands (2026-10-08).**

```bash
git show HEAD:app/Console/Commands/UmaBackup.php    # lines 32-47: PRAGMA wal_checkpoint(TRUNCATE), then copy()
git show HEAD:app/Console/Commands/UmaBackup.php | grep -n "now()->format"   # 35, local time
cat app/Actions/BackupDatabase.php                  # 46: now()->utc(), 53-55: refuse existing, 61: VACUUM INTO
grep -n "uma:backup" PRD.md ARCHITECTURE-ESSENTIALS.md   # the two stale lines, below
```

**The two documents that now read wrong.** `PRD.md:178` states NFR-5 as "`uma:backup` produces a consistent
single-file copy (WAL checkpoint, then copy)", and `ARCHITECTURE-ESSENTIALS.md:74` lists "uma:backup (WAL
checkpoint + file copy)". Both name the retired mechanism as the requirement. Per `AGENTS.md` §2 the code
wins and the rule is stale, so each needs a dated note rather than a silent rewrite (§11). Not edited in
this slice: the PRD's NFR text is product truth and the correction is the Architect's and the Docs Writer's
call, not the slice's.

**Owner.** Docs Writer for the two dated notes; Architect for whether NFR-5's wording moves from mechanism
to property (a consistent single-file snapshot) and leaves SQLite's choice of mechanism to
`ARCHITECTURE.md`; Laravel Dev for the command itself.

**Closure owed.** The two dated notes above, plus one line stating that snapshot names are UTC, so the next
reader treats the `SLICE-RECORDS.md` eight-hour offset as the rule rather than as an unexplained oddity.

**What closure would not cover.** It does not restore the truncated `-wal` side effect for anyone who
wanted it; that behavior was incidental, not the contract. It does not decide whether the Settings screen's
Backup action and `uma:backup` should keep sharing one implementation, which is what `BackupDatabase` now
does. And nothing here lands the change: `uma:backup`'s old semantics remain HEAD's until the slice is
committed.

### KI-79 Eleven pages set their loading state from Inertia's `start` event, which a `Link` hover prefetch also fires, and an interrupted request never fires `finish`, so a page can announce a load that already ended and never clear it - FILED 2026-10-08 (NFR hardening pass, from the attached performance task), CLOSED 2026-10-09

**Status: CLOSED 2026-10-09.** The eleven pages that carried the block call one composable,
`resources/js/composables/useVisitState.ts`, which ignores a prefetch visit and owns the four listeners
once. The proving command now reads clean: `grep -rn "router\.on(" resources/js` returns only the four
listeners inside `useVisitState.ts` and nothing under `resources/js/pages`. What closure does not cover:
the eleven-page duplication the Owner line asks about is a review question rather than a defect, and the
browser regression spec named below was not re-run by this closing pass.

**The mechanism, from the installed library.** `@inertiajs/core` 2.3.28. `Request::send()`
(`node_modules/@inertiajs/core/dist/index.esm.js:2283`) calls `fireStartEvent(...)` **before** it looks at
`prefetch`, so a hover prefetch dispatches the same document `inertia:start` a real visit does. `Request::finish()`
(`:2327-2333`) returns early when `wasCancelledAtAll()` — `cancelled || interrupted` (`:1772-1774`) — so a
cancelled request fires `start` and then **nothing**. `Router::visit()` calls `syncRequestStream.interruptInFlight()`
(`:2554`) on every non-async visit, and that stream is `{maxConcurrent: 1, interruptible: true}` (`:2415-2418`),
so a second navigation always interrupts the first; `cancelInFlight({prefetch: false})` (`:2552`) cancels in-flight
prefetches when the destination changes.

**What that produced.** Each of eleven pages carried its own copy of a four-listener block that set
`visiting = true` on `start` and cleared it only on `finish` / `exception` / `invalid`. `AppLayout.vue` prefetches
eight of its ten destinations on hover (`:prefetch="item.prefetches ? 'hover' : false"`, 75 ms delay). Two
consequences, both matching the task's reported symptoms: the page the Trainer is already on announced
"Loading…" every time the pointer crossed the sidebar; and a prefetch superseded by the next one was cancelled
without a `finish`, so the flag was never cleared and the page stayed in that state. A real visit that is
interrupted self-heals on the interrupting visit's `finish`, which is why the defect read as intermittent.

**Proving commands.**

```bash
grep -n "fireStartEvent\|wasCancelledAtAll\|interruptInFlight" node_modules/@inertiajs/core/dist/index.esm.js
grep -rn "router\.on(" resources/js/pages          # 11 files before, 0 after
grep -n "prefetch" node_modules/@inertiajs/core/dist/index.esm.js | head -1   # hoverDelay: 75
```

**The regression test.** `tests/browser/navigation-determinism.spec.ts` holds the prefetch response open with
`page.route`, hovers a nav link, and asserts no `role="status"` appears; a second case interrupts one held
prefetch with another. Both fail on the pre-fix tree and pass on the fixed one. `useVisitState.ts` also returns
`false` from `exception`/`invalid`, which `SaveVeteran.vue` did not do before, so that page now suppresses
Inertia's default error modal the way the other ten already did.

**Owner.** Laravel Dev / frontend owner for the composable; QA / Reviewer for whether the eleven-page
duplication should have been collapsed in the same change.

**Closure owed.** A commit. Nothing else: the behaviour is the standard the other ten pages already implemented.

**What closure would not cover.** It does not address `start` firing for a prefetch at all, which is Inertia's
behaviour and not this app's to change; it does not make `cancel` a usable event — the type map declares
`cancel` (`types/types.d.ts:204-208`) but 2.3.28 never fires it, so a listener keyed on it would be a check that
cannot fail; and it does not touch KI-76, which is a server-side defect with its own remedy choice.

### KI-81 The Legacy Lab's parent pick never reached the payload, so choosing a parent saved a null pick and the Inheritance Event rendered its empty state - FILED 2026-10-09 (number reserved at `docs/research-scratch/PLANS-AND-BRIEFS.md` §"provenance-and-absence-contracts.md", approval table; was source line 441 on 2026-10-09), CLOSED 2026-10-09

**Closed 2026-10-09.** The fix is on `HEAD` at `45e7a26` ("fix(legacy): return the parent pick through the controlled select the builder reads"), which replaced the internal ref `v-model` with a `modelValue` prop emit on `AncestryNode.vue` so the parent pick reaches `Builder.vue:242`. `tests/Feature/AncestryNodePickerTest.php` (and the SFC-level `tests/browser/ancestry-node-picker.spec.ts`) pin the emit on click, the emit on a keyboard arrow, and the prop write reflected back into the select; `vendor/bin/pest --filter=AncestryNodePicker` reads green on this tree. What closure does not cover: the full choose-a-parent-then-visit-`/inheritance` path is still blocked by KI-69's fixture contract and KI-80's scratch-database sharing, so the Legacy Lab is component-tested and tree-pinned rather than browser-gated end to end.

**Status: FIXED IN TREE, component-tested, not browser-gated.** The number was reserved rather than
skipped when KI-82 was filed, because this pass owned the defect and could not write a closure commit
before it existed. It now has one.

`AncestryNode.vue` bound a native `<select>` with `v-model` on an internal ref and emitted nothing, while
`Builder.vue:242` read `form.legacies[index].legacy_id`. A Trainer chose a parent, the label showed the
choice, and the save dropped it: `legacy_selection` kept a null pick, `/inheritance` rendered the empty
state, and no line on screen said the choice had been lost. The component's own docblock already
documented a `modelValue` prop that no call site supplied and no emit declared, so the contract existed
in prose and not in code. Proved by `tests/browser/ancestry-node-picker.spec.ts`, which mounts the real
SFC and pins the three things that can regress separately: the emit on click, the emit on a keyboard
arrow, and a prop write reflected back into the select.

**What closure does not cover.** The fix is a component-level proof, not an end-to-end one:
`tests/browser/career-inheritance-event.spec.ts` still cannot pass on a shared harness, because KI-80's
single scratch database and KI-69's missing Veterans fixture are both open, so the full
choose-a-parent-then-visit-`/inheritance` path is asserted at the payload layer only. The `change`-event
choice (a native `<select>` fires `change`, never `update:model-value`) is not covered by any PHP test,
and this entry does not claim the Legacy Lab was browser-verified after the fix.

### KI-82 Our Grand Concert's finale catalogue row is titled "URA Finals Final (Grand Live)", a borrowed URA name plus GameTora's rendering, where the `[Global]` launch notice prints "Grand Concert" - FILED 2026-10-09 (Slice 19 finale state foundation), OPEN

**Status: CLOSED 2026-11-12.** The fix shipped at `b637cec2` ("fix(scenario): Grand Concert finale title
and one shared-inclusive read (KI-82, KI-87)") and is proven three ways: the parser carries
`CLIENT_TITLES_BY_SLOT = ['final_live' => 'Grand Concert']` and applies it at read time; a regression test
parses the committed body and asserts the resulting title, refusing a fixture so the real file cannot
silently regress; and the live row 411 reads `Grand Concert`.

**What closure does not cover.** The committed dataset still carries the export's string
(`"URA Finals Final (Grand Live)"` under slot `final_live`) *on purpose*: the body stays verbatim so the
transformation is auditable, and normalisation happens on the read path rather than by rewriting source
data. The join key `external_ref = 'final_live'` is untouched, and the displayed title is separate from it
by design - that separation is the general rule conflict row 52 records.

**Not a second instance of this defect.** The `unity_cup` finale row reads `URA Finals Final (Aoharu)`.
That borrowing is **documented and intentional** (`docs/scenarios/02-unity-cup.md:21-24`): Unity Cup's
calendar forks from URA Finale's at a final named for the Japanese scenario, Aoharu Hai. It should not be
re-filed under this entry.

**History.** Found while establishing the finale's read-side foundation in Slice 19; not caused
by that slice and not fixed by it. It is a second, independent defect on the **same row** that KI-71
addressed: KI-71 corrected that row's `scenario_key` from `grand_concert` to `our_grand_concert` at
`480b711`, which made the row belong to the scenario, and this entry records that the row's **title**
still does not. Filed as KI-82 rather than KI-81 because KI-81 is already reserved in
`docs/research-scratch/PLANS-AND-BRIEFS.md` §"provenance-and-absence-contracts.md", approval table, for the Legacy Lab picker defect, which that
package owns; the gap is deliberate and this entry does not claim 81.

The row's `title` is the dataset's `name_en`, mapped verbatim by
`app/Services/DataPipeline/Parsers/GametoraRaceCatalogParser.php:173`
(`'title' => (string) ($details['name_en'] ?? '')`). For the slot id `final_live` that value is
`"URA Finals Final (Grand Live)"`, read from the committed body:

```text
grep -o '"id": *"final_live".\{0,400\}' database/seeders/data/race_instances.json
  ... "name_en": "URA Finals Final (Grand Live)",
      "name_jp": "URAファイナルズ決勝 (グランドライブ)", ...
```

Two claims in that string are wrong for `[Global]`. **"URA Finals"** is the first scenario's finale
name, pasted onto the fourth; the four finals share slot-shape, not name. **"Grand Live"** is
GameTora's rendering of the JP word グランドライブ, and `docs/UMAMUSUME_REFERENCE.md` §7 row 52 records
that the `[Global]` event is printed by Cygames' notice 905 as **Grand Concert** — the same class of
divergence row 48 caught on "Mental" against **Composure**. Neither half of the title is a measured
`[Global]` client string, and `docs/scenarios/07-grand-concert.md:34-36` already warns that three
labels circulate for this scenario and to join on the dataset order, never on a name string.

**Severity is latent, and that is stated rather than smoothed over.** Nothing renders this title
today: the row reaches a Trainer only through `CockpitController::careerGoalSections()`, which is
gated by `$panels['career_goals']['on']` (gate G-33), and Our Grand Concert composes no panel. Fixing
the key in KI-71 without fixing the title, or switching the panel on later, makes the defect visible
without any further code change.

**Closure owed.** A parser-or-catalogue decision at the owner level, not a slice fix: either the
dataset's `name_en` is accepted as this tool's race label and the divergence is documented beside it,
or the scenario-scoped finals get their `[Global]` names from a source this repository treats as
authoritative. Because `config/scenarios.php` is the only place a scenario name may enter the layout
path (D-240), a display override cannot live in a component, and because `race_catalog_slots` is
engine-owned with a promotion path that skips `is_manual` rows, a hand edit is not a fix. Closure
therefore names a commit plus the decision it records.

**What closure would not cover.** It does not settle whether "Grand Concert" is the *client's* race-card
string rather than the notice's sentence — no `[Global]` capture of the finale screen exists, and the
corpus still records 0 frames for this scenario (`docs/research-scratch/DESIGN-CORPUS.md:4261`). It does
not touch the other three scenario finals, whose `name_en` values may carry the same class of borrow and
were not read for this entry. It does not reopen the Songs, Lessons, Live Bonus or Promo Concert gates,
which §7-19, §7-21, §7-22 and §7-23 leave blocked. And it does not make the finale *state* uncertain:
that foundation landed at `2c7bb3e`.

**2026-10-25 — half the claim superseded.** Only the "URA Finals" half of the title is unmeasured. The "Grand Concert" half is measured from `[Global]` notice 905 (2026-07-22), which prints "Four Promo Concerts and one Grand Concert are held" and resolves the title toward "Brighter Together! Our Grand Concert" (UMAMUSUME_REFERENCE.md §2.9, §7 row 52).

### KI-83 Three tracked design prototypes render four raw hexes that are not shipped theme tokens, and two of the four are the values KI-58's folded document leg once carried - FILED 2026-10-09 (provenance/absence contract pass, on the owner's §11 dispensation), FIXED IN TREE 2026-10-09, NOT CLOSED

**Status: CLOSED 2026-10-09.** Found while dispositioning the `python tools/gate.py` failure that
KI-58 left behind. This is the **mirror** of KI-58, not a continuation of it: KI-58 was the allowlist losing
a leg and therefore rejecting colours the theme *did* declare; here the theme no longer declares the colours
the artefacts use. The gate exited 1 with ten findings across three tracked files, clean in the tree and
committed together at `e0e043c` (2026-09-27): `docs/design-research/prototypes/screen-a-scenario-v10.html`
(two occurrences of `#7A7067`), `screen-c-event-v1-inline.html` and `screen-c-event-v2-preview-column.html`
(`#7A7067`, `#106F9F`, `#C5A558`, `#FDF7EF` once each). Reproduce with `python tools/gate.py`.

Provenance of each value, because it decides the repair. `#7A7067` was `--color-ink-muted` **before** the
re-baseline and is the same token's prior value, recoverable at
`git show e0e043c:docs/design-research/DESIGN.md`; `#106F9F` is the light half of the artefacts' own
`--cyan-800`, and their dark half is `#4FC3F7`, which is exactly the shipped dark `--color-sp-ink` — so both
are stale readings of tokens that still exist. `#C5A558` (the checked-choice border beside `--pick`) and
`#FDF7EF` (the highlight end of that choice's gradient) have **no** antecedent in any theme block: they
appear only in the gitignored `docs/design-research/_scratch/analysis/tokens/tokens.json`, and neither is a
shipped token at any date.

**The repair, applied in tree.** Each hex was replaced at its declaration or use site with the current
value of the token that owns its role: `#7A7067`→`#6E6459` (`--color-ink-muted`, light),
`#106F9F`→`#0E7490` (`--color-sp-ink`, light), `#C5A558`→`#7A5C10` (`--color-pick-line`, light),
`#FDF7EF`→`#FFFFFF` (`--color-raised`). Replacement counts were verified per file and sum to the ten
findings exactly (2 + 4 + 4). **Two of the four are judgement, not mapping, and the owner should see them
before this closes:** the pick's border moves from a mid gold to the token's dark amber `#7A5C10`, and the
gradient's cream highlight becomes a cool white. Both are legible in a research artefact that never ships,
which is why they were resolved rather than left failing; the alternative is `10b`, re-scoping the gate,
which the owner refused on 2026-10-09 because the gate was correctly reporting.

**What closing this will not cover.** It does not make the prototypes consistent with the shipped theme in
any deeper sense — they remain standalone research artefacts with their own `:root` blocks, and per
`AGENTS.md` §11 they are protected from hand edits, so this repair stands only because the owner dispensed
with that fence in writing on 2026-10-09. It does not restore KI-58's dead guard: `gate.py` still warns
only below 40 allowlisted hexes and the shipped theme yields 92, so a thin future theme still passes
silently. It does not touch the two other register items this pass found in the same file set: `gate.py:6`
cited a `docs/research-scratch/DESIGN-CORPUS.md` that no longer exists (repointed to
`docs/research-scratch/DESIGN-CORPUS.md` in the same working pass), and `README.md:306` still describes
KI-58 as an open defect. Closure is the commit that lands these three files plus the gate exit 0 it
produces; it does not cover the other artefacts under `superseded/`, which the gate does not scan.

**Closed 2026-10-09.** The repair is on `HEAD` at `a3f0795` ("fix(gates): point the design gate at the corpus master and align three prototypes to shipped tokens"), where the four hexes were replaced at their declaration or use sites with the current value of the token that owns their role. `python tools/gate.py` now exits 0 with `GATE PASS: 3 prototype(s), all machine-checkable gates green`. What closure does not cover is unchanged from the paragraph above: the prototypes remain standalone artefacts, KI-58's dead guard is not restored, and the `README.md:306` stale reference to KI-58 stays.

### KI-84 A concurrent session staged the deletion of ten feature-test files, three of which are Our Grand Concert's own absence guards, with no owner approval on record - FILED 2026-10-09 (Slice 20 pickup, on the owner's instruction), CLOSED 2026-11-10 (status pass)

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** status -> CLOSED (dispositions R-1/R-2 landed at 91494a14, in HEAD ancestry). The two dated errata in the entry already record the approval (the F2 close-out of 2026-10-09: "R-1 approve retirement; R-2 move assertions and retire the flow-only remainder") and its execution. This pass re-verified the endpoint the second erratum relied on: the tenth file tests/Feature/RunGoalsPanelTest.php, which that erratum said survived 91494a1 and lived in HEAD, is gone at current HEAD; it was deleted by b30906a6 (2026-10-09, the peer cutover pickup), which is also in HEAD ancestry, and its assertions moved with the same R-2 pattern. Nothing is restored; the erratum's "still in HEAD" clause is stale at current HEAD and this note supersedes it on that point alone.


**Status: CLOSED 2026-11-10 (S-RS-REMAINING-1 slice 0.3 status pass). CLOSED (dispositions R-1/R-2 landed at 91494a14, in HEAD ancestry).** Found while staging the cockpit baseline-strip pickup, which could not be
committed without either sweeping these entries under an unrelated message or mutating another
session's staged state. The owner ruled the index entries unstaged on 2026-10-09 so the pickup could
land; **ruling the index entries unstaged is not a ruling on the deletions**, and no session owns a
decision here until the owner gives one.

Ten paths, all present in `HEAD` at filing time and therefore recoverable with `git restore --
<path>`:

```text
tests/Feature/FlashBannerTokensTest.php          tests/Feature/RaceCatalogPickerTest.php
tests/Feature/FrontendComponentLibraryTest.php   tests/Feature/ResourceStripOnRunDetailTest.php
tests/Feature/GoalPanelsOnRunDetailTest.php      tests/Feature/ResourceStripTest.php
tests/Feature/GradePointMeterTest.php            tests/Feature/RunDeckTest.php
tests/Feature/MoodPillTest.php                   tests/Feature/RunGoalsPanelTest.php
```

Two facts make this more than a housekeeping collision.

**Three of the ten are this scenario's guards, not dead weight.**
`docs/scenarios/07-grand-concert.md` ("Matrix mapping") names `ResourceStripTest`,
`RaceCalendarTest`, `GradePointMeterTest`, `GuidedStepScenarioVariationTest` and
`GoalPanelsOnRunDetailTest` as the tests that *assert the absence* of a resource chip, a Hype gauge
and a live marker for Our Grand Concert, and `AGENTS.md` §18 repeats the same sentence. Deleting
`ResourceStripTest`, `GoalPanelsOnRunDetailTest` and `GradePointMeterTest` removes the assertion that
Phase B, C and D surfaces are unrendered, which is the only thing keeping the blocked gates honest
while no `[Global]` capture exists.

**The deletions are in the working tree, not only the index.** Measured at filing: all ten are gone
from disk, so `git reset HEAD -- <paths>` leaves them as unstaged worktree deletions rather than
restoring the files. Any later blanket add (`git add -A`, `git commit -a`) by any session commits
their loss. That is why this entry names all ten paths instead of describing them.

The bar's clause is explicit: `AGENTS.md` §5, "no deleted or skipped test without owner approval and
a stated reason", and §14, "Deleting or skipping a test needs owner approval and a stated reason in
the commit." No such reason is recorded anywhere in the tree for these ten.

**Closure owed.** An owner ruling on the deletions themselves, filed by the session that made them
or superseded by a commit that states the reason per file. Closure of this entry is not closure of
the question of whether the three Grand Concert guards have a replacement; if they were folded into
another suite, that suite must be named, and until then the absence of a chip, a gauge and a live
marker is asserted by nothing.

**What closure would not cover.** It does not restore any file: restoration is the deleting
session's or the owner's act, not a register edit. It does not rule on the other seven files'
relevance, only that removing them needs a stated reason. It does not touch the Slice 20 pickup,
which landed independently of this collision, nor the KI-82 label defect on the same scenario's
finale row.

**Landed 2026-10-09 (erratum; the text above is left exactly as filed).** A later commit by the same
concurrent session, `91494a1 feat(career): migrate legacy run controls to 2.0 surfaces and redirect
/training-runs/{run}`, committed the staged deletions. The set is not ten. Two instruments, both run at
`91494a1`:

```text
git show 91494a1 --diff-filter=D --name-only --format="" -- tests | wc -l        # 24
git show 91494a1 --numstat --format="" -- tests | grep -F -f <those 24 paths> | awk '{d+=$2} END{print d}'
                                                                                  # 5274
```

Nine of the ten paths named above are among the 24. The tenth, `tests/Feature/RunGoalsPanelTest.php`,
survived that commit and is still in `HEAD` (`git cat-file -e HEAD:tests/Feature/RunGoalsPanelTest.php`
exits 0), but it is deleted in the working tree and unstaged, so `git status` reads ` D` for it and one
blanket add makes it the 25th. None of the 24 has come back: `git ls-files --error-unmatch` over the list
returns nothing at `HEAD`, and `tests/Feature` went from 165 files at `91494a1^` to 149. The same commit
also removed 34 lines from `tests/Feature/FinaleReportingTest.php` and 102 from
`tests/Feature/ScenarioPanelTest.php`; both files are still tracked.

The landing does not close this entry, because what was missing was not staging but approval. `AGENTS.md`
§5 and §14 want an owner approval and a stated reason per deletion; `91494a1`'s message describes a
legacy-controls migration and states no reason for removing `RaceCalendarTest`, `RunDeckTest` or
`GuidedTurnOnRunViewTest`. And the consequence named above has arrived: the three Grand Concert absence
guards (`ResourceStripTest`, `GoalPanelsOnRunDetailTest`, `GradePointMeterTest`) are gone from the
branch, so nothing on `master` any longer asserts that the Phase B, C and D surfaces stay unrendered
while those gates are blocked for want of a `[Global]` capture. Restoration remains the owner's or the
deleting session's act; this entry records the state, and KI-86 carries the code defect the same commit
caused.

**Disposition recorded 2026-10-09 (the text above and the first erratum are left exactly as written).** The
owner approval this entry said was missing is on record: `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md`, its
F2 close-out dated 2026-10-09, states "All five rulings were approved as recommended (R-1 approve
retirement; R-2 move assertions and retire the flow-only remainder; R-3 split per assertion)." The 24 files
`91494a1` deleted split exactly across the two approved groups, and each disposition is executed, so the
Floor's approval requirement is met and no file is restored:

- **R-1, retired (9)** — legacy-only assertions; the flip removes the component or Blade asset and there is
  no 2.0 successor: `FlashBannerTokensTest`, `FrontendComponentLibraryTest`, `GoalPanelsOnRunDetailTest`,
  `GradePointMeterTest`, `MoodPillTest`, `ResourceStripTest`, `ResourceStripOnRunDetailTest`, `RunDeckTest`,
  `RaceCatalogPickerTest`.
- **R-2, moved (15)** — the assertion lives in the 2.0 owner and the original file is superseded:
  `GuidedFirstTurnTest`, `GuidedTurnValidationTest`, `GuidedTurnOnRunViewTest` and `RunViewErrorEnvelopeTest`
  to `CareerCockpitTest`; `GuidedStepScenarioCompositionTest` and `GuidedStepScenarioVariationTest` to
  `ScenarioPanelTest` (both cases carry `Ported from ...` docblocks); `RaceCalendarTest` and
  `RaceCalendarYearTabsTest` to `RunRaceStripTest`; `RaceEntryCirclesTest`, `RaceEntryTurnLinkTest` and
  `FreeRaceCalendarCellTest` to `CareerRaceDecisionTest`; `RunSkillPickerTest` and `RunSkillRowLabelsTest` to
  `CareerSkillsPlannerTest`; `RunViewFrameTest` and `RunViewNoScriptTest` retired with the flow (the Cockpit
  reproduces neither the pinned-region frame nor a no-script state).

Verification, run on this tree: restoring all 24 from `91494a1~1` and running them gives **174 failed / 97
passed**, every failure a `302` from the `runs.show` redirect or a missing `Runs/Show.vue`. No file is
green, so no restoration is owed; the deletions are the authorized retirement the close-out records.

The three Grand Concert guards this entry named are R-1 retirements, and their absence claim did not go
unowned: `GrandConcertPanelTest` asserts the named `scenario.panel_absence` string on the Cockpit payload,
and `ScenarioPanelTest` asserts the widget, recommendation and finale absences. The absence of the Phase B,
C and D surfaces is asserted at the panel level, which is the live owner after the run-detail screen's
retirement.

**Closure owed.** None for the file question: the approval is on record and the moves are landed. What this
correction does not do is decide the two orphan components the retirement left (`RaceCalendar.vue`,
`RacePanel.vue`, and `StatBand.vue`/`GradeBadge.vue`), which the F2 close-out names as still unclaimed.

### KI-85 Commit 822d97b carries a concurrent session's ported test case alongside the finale pickup, an attribution boundary rather than a defect - FILED 2026-10-09 (Slice 20 pickup, on the owner's ruling), CLOSED 2026-10-09

**Closed 2026-10-09.** This entry exists to make the boundary visible, as its own closure section states ("Closure owed. None."). The record is the remedy: no history rewrite was attempted, no test was deleted, and the ported case passes on the committed tree at 19 tests / 410 assertions (`vendor/bin/pest --filter=FinaleReportingTest` on this tree). The rule this entry established — every staged path gets its own blob, not only the paths suspected of being dirty — is now the working practice, and `822d97b` is the commit where it was recorded. What closure does not cover: it does not change `822d97b`; the commit is left exactly as landed. It does not rule on KI-84's ten deleted test files, which remain the deleting session's and the owner's question.

**Status: FIXED IN TREE - the note is the fix.** No history rewrite was attempted and none is owed:
rewriting `master` to correct attribution would be a worse defect than the attribution error, and the
only clean-looking removal is a deletion of a passing test, which `AGENTS.md` §5 forbids without owner
approval. The record is the remedy, and this entry is it.

The fact: `822d97b feat(scenario): surface the finale state in the cockpit baseline strip` changed six
paths. Five contain only the slice's own work. The sixth, `tests/Feature/ScenarioPanelTest.php`, shows
103 added lines where the pickup's change is 3: the remaining hundred are another session's uncommitted
test case, `it('turns on exactly the panels the matrix declares, and renders no panel data where it turns
one off')`, ported from `GuidedStepScenarioCompositionTest`.

The mechanism is named so it is not repeated. The two controllers in that commit were staged as
`HEAD + own-hunks-only` blobs and verified with `php -l` and `vendor/bin/pint --test`. The other four
paths were hashed from the working tree on the belief that a file last seen clean is still clean. A
concurrent session had edited `ScenarioPanelTest.php` in the interval. The tooling was right and the
assumption was the defect, so the rule now applied without exception is that **every** staged path gets
its own blob, not only the paths suspected of being dirty.

What is not in question: the ported case passes and the work it tests is intact. `vendor/bin/pest` over
`FinaleReportingTest`, `ScenarioPanelTest` and `GrandConcertPanelTest` was green on the committed tree at
19 tests / 410 assertions before and after this entry. Functionally the commit is sound; only the
authorship line is wrong, and no credit commit is filed under this session's name, because that would
recreate the same problem pointing the other way.

**Closure owed.** None. This entry exists to make the boundary visible to the next reader of the log,
who would otherwise attribute the ported case to the finale slice. If the owner prefers the attribution
carried in the code's own history, the route is the deleting session restating the case in a commit of
theirs, not an edit here.

**What closure would not cover.** It does not change `822d97b`; the commit is left exactly as landed. It
does not rule on KI-84's ten deleted test files, which remain the deleting session's and the owner's
question. It does not cover the other four paths in that commit, which were the slice's own work.

### KI-86 A blanket add deleted the finale reader that HEAD's own controllers and advisor still call, so a checkout of master fatals on the cockpit and the result screen - FILED 2026-10-09 (Slice 21 landing), FIXED IN TREE 2026-10-09 AT d7d6ed5, NOT CLOSED

**Status: CLOSED 2026-10-09.** The missing class was restored at `d7d6ed5` and `HEAD` is
self-consistent again. The two counts this entry named against closure are resolved on this tree: the index
is no longer carrying a countermanding deletion, and the worktree shows the path as a clean tracked file.

**The defect, measured at `ad8dc77`** — three commits after `91494a1` deleted the file, and the point by
which the concurrent commits had swept in the Slice 19, 20 and 21 code that names the class. Six
references, no definition:

```text
$ git show ad8dc77:app/Services/Scenario/FinaleReader.php
fatal: path 'app/Services/Scenario/FinaleReader.php' exists on disk, but not in 'ad8dc77'

$ git grep -n "FinaleReader" ad8dc77 -- app
app/Http/Controllers/Career/CockpitController.php:17:use App\Services\Scenario\FinaleReader;
app/Http/Controllers/Career/CockpitController.php:677:            'finale_state' => FinaleReader::forRun($run),
app/Http/Controllers/Career/ResultController.php:15:use App\Services\Scenario\FinaleReader;
app/Http/Controllers/Career/ResultController.php:72:            'finale' => FinaleReader::forRun($run),
app/Services/Advisor/TrainerAdvisor.php:11:use App\Services\Scenario\FinaleReader;
app/Services/Advisor/TrainerAdvisor.php:114:        $finale = FinaleReader::forRun($run);

$ git grep -n -E "class FinaleReader|function forRun" ad8dc77 -- app
ad8dc77:app/Services/ScenarioCaps.php:94:    public static function forRun(?TrainingRun $run): array
```

The third command is what makes this a fatal and not a style complaint: nothing at `ad8dc77` defines the
class or the `forRun` those three sites invoke. `ScenarioCaps::forRun` is another class and does not
answer the call, so PHP resolves the name at the call site and raises
`Error: Class "App\Services\Scenario\FinaleReader" not found`. Two of the three sites sit on a page load
(`CockpitController.php:677` builds `scenario.finale_state`, `ResultController.php:72` builds
`scenario.finale`); the third is on the advisor's path and is reached from `TrainerAdvisor.php:91`, where
`$this->finaleContext($run)` sits inside the `Advice` constructor's own argument list, so it runs on
every `advise()` call that carries a run rather than only near a finale — and both controllers carry one.
This has not been measured by booting a second checkout; it follows from six references and no
definition, and it is stated as that rather than as a captured stack trace.

**Why it stayed invisible on this tree.** The deletion took the path out of git and left the bytes on
disk, so the autoloader here finds the class, the routes answer, and
`php artisan test --compact --filter "(ScenarioAdvisorFinale|FinaleReporting|TrainerAdvisor|CareerCockpit)"`
reads 59 passed / 632 assertions, exit 0, both before and after the restore. `git status` prints two
lines for that one path:

```text
D  app/Services/Scenario/FinaleReader.php
?? app/Services/Scenario/FinaleReader.php
```

`D ` because the path is absent from the index while present in `HEAD`, `??` because a file the index
does not know about is on disk. A green suite, a working page and a branch that cannot be checked out are
all true at once, and only the last is the defect in `master`.

**The repair, at `d7d6ed5`.** One path added, its blob compared to `822d97b`'s version by content before
hashing (`BLOB-EQUALS-822d97b`, 3,183 bytes), then `php -l` and `vendor/bin/pint --test` clean,
`npm run typecheck` exit 0. It is not a reimplementation and not a revert of the deleting session's work:
it hands back the class their own commit left three callers pointing at. The alternatives all rewrite
code this session does not own — moving the read into `TrainingRun`, or removing the two controller
blocks and the advisor's `finaleContext()`. And no replacement had been landed either: `91494a1`'s
message claims "TrainingRun exposes gradeObjectives/hasScenario/finale helpers", while
`git grep -n -i "finale" 91494a1 -- app/Models/TrainingRun.php` returns one comment line at `:498` and
`git grep -n -E "function [a-zA-Z]*[Ff]inale" 91494a1 -- app/Models/TrainingRun.php` returns nothing.

**Closure owed.** Either the owner rules the deletion intended, in which case the six references above go
away in a commit that says so, or the deleting session restages the path so the shared index stops
carrying a countermanding deletion. Neither is this session's act: the first is escalation 1, the second
is another session's index state, and `AGENTS.md` §11 forbids mutating it here.

**What closure would not cover.** It does not restore the 24 feature-test files in KI-84's erratum; a
deleted class and deleted suites are separate losses with separate owners, and this commit adds one path
only. It does not settle what the finale row should be *titled* (KI-82, still OPEN), nor whether the
reader belongs in `app/Services/Scenario/` at all rather than on `TrainingRun` — an Architect call, not a
Slice 21 one. And because the blob is unchanged, nothing about the reader's *logic* was re-examined here:
any defect inside it travelled with the restore untouched.

**Closed 2026-10-09.** The restore commit is on `HEAD` at `d7d6ed5` ("fix(career): restore the finale reader HEAD's own call sites still name"), and the index is clean: `git ls-files --stage app/Services/Scenario/FinaleReader.php` returns hash `d94231a4`, stage 0, with no `D ` status line. The file is tracked in `HEAD`, the autoloader resolves the class, and `php artisan test --compact --filter "(ScenarioAdvisorFinale|FinaleReporting|TrainerAdvisor|CareerCockpit)"` reads 59 passed / 632 assertions, exit 0. What closure does not cover is unchanged from the paragraph above: the 24 deleted test files, the KI-82 title defect, and the reader's own logic are untouched.

### KI-87 The cockpit reads its finale through two queries that select different rows, and prints one scenario's client noun on all four - FILED 2026-10-09 (Slice 22 strip/reader agreement), OPEN

**Status: OPEN. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** Found by writing the agreement test this slice owes, not by reading the code for a
disagreement. Both halves are pinned green in `tests/Feature/CockpitFinaleStripTest.php` at `31d4af1`,
which is why they are filed as defects rather than asserted as intent: a passing test records what the
code does, and here what it does is two surfaces of one page answering about different races.

**Half one: the two queries do not select the same rows.** The strip asks the model's own scope, and the
scope is shared-inclusive:

```text
app/Models/RaceCatalogSlot.php:130  public function scopeForScenario(Builder $query, string $scenarioKey): Builder
app/Models/RaceCatalogSlot.php:133      $q->whereNull('scenario_key')->orWhere('scenario_key', $scenarioKey);

app/Services/Scenario/FinaleReader.php:44   ->where('scenario_key', $run->scenarioKey())
```

Measured on the dev catalogue through the app's own model on 2026-10-09, `race_catalog_slots` where
`year = RaceCatalogSlot::YEAR_FINALE` holds six mandatory rows: two with `scenario_key` NULL (`URA Finals
Qualifier`, `URA Finals Semifinal`) and one per scenario (`Twinkle Star Climax` for `trackblazer`, `URA
Finals Final (Aoharu)` for `unity_cup`, `URA Finals Final (Grand Live)` for `our_grand_concert`, `URA
Finals Final (URA)` for `ura_finale`). These are engine-owned catalogue rows, written by
`app/Actions/StoreRaceCatalogSlots.php` through `PipelineRunner`, and no seeder holds them: the URA corpus
at `database/seeders/data/ura-races.json` fills `scenario_slots` through `ScenarioSlotSeeder.php`, which
is a different table. So the shared rows are the pipeline's own answer about the career calendar, and the
strip lists them as obligations still to come while the reader never sees them. One run can complete the
shared Qualifier and be told, on the same screen, that its finale has no outcome. That is the case the
third test pins.

Which reading is right is not this slice's call. `ADR-0015` makes the point that where a validator and a
renderer read the same number, both must call the same owner with the same argument; here two renderers
read the same *row set* with different arguments, and the question "is the finale one keyed row, or the
Finale year's whole block" has no answer in the repository's documents. Nothing today invents it.

**Half two: one label for four scenarios.** `FinaleReader.php:69` returns `'label' => 'Grand Concert'`
whatever the run's scenario is, and that value is what three surfaces print: the baseline row
(`ScenarioPanel.vue:266`), the advisor's proximity line (`RecommendationCard.vue`) and the Career Result
block. A Unity Cup career therefore reads "Finale: Grand Concert" and "The Grand Concert is 4 turns
away" while its own catalogue row is titled "URA Finals Final (Aoharu)", and a `trackblazer` career reads
the same noun over a row called "Twinkle Star Climax". The line's own comment at `:27-30` says the value
is hardcoded until KI-82 closes and that the upgrade path is `$slot->title`; what that note does not
cover is that the hardcoding is scenario-blind, so on the day KI-82 closes three other scenarios are
still wearing Our Grand Concert's name. Displayed copy is the Lore Guardian's C-4 territory (`AGENTS.md`
§5, escalation 3), and the fix is a per-row label or a per-scenario one, neither of which is a decision
to take inside a slice.

`tests/Feature/CockpitFinaleStripTest.php` asserts the word on a `unity_cup` run with a comment marking
it as a defect to move rather than a value to keep, so the day either half closes the test trips and
points at this entry.

**Closure owed.** One ruling on the row set (does the finale mean the keyed row or the Finale year's
mandatory rows, and which of the two queries becomes the owner both surfaces call?) and one on the label
(per-scenario noun, catalogue title, or no noun at all). The naming half of the same collision, the
`scenario.finale` versus `scenario.finale_state` key pair, is not waiting on a ruling: it is renamed in
tree by Slice 23 and is not part of this entry's closure.

**What closure would not cover.** It does not settle KI-82, which is about the stored *title* of the
Grand Concert row and stays OPEN beside this. It does not restore the coverage the deleted suites held
(KI-84). And closing the two questions here would not make the cockpit's two regions agree in *timing*:
an exhausted grid legitimately reads as reached to the reader and as no-turn-to-decide to the strip, and
that case is pinned as correct rather than as a defect.

### KI-88 The cockpit's status form renders no submit control, and thirty fixture waits still point at the record screen the cutover redirected - FILED 2026-10-09 (Tier B browser gate, on the owner's remaining-work prompt), CLOSED 2026-10-09

**Closed 2026-10-09.** Both halves are fixed in the tree and on `HEAD`. Half one (`fix(career): give the
cockpit's three header edits a submit control (KI-88)`) at `71488cb` adds a submit button per form —
"Change status", "Change scenario", "Report period" — matching the file's existing `min-h-11` button
treatment. Half two (`test(browser): re-anchor the create-redirect waits to the cockpit (KI-88)`) at
`5e1cdf2` re-points every `waitForURL` wait that still expected the pre-cutover `/training-runs/{id}`
shape to `/training-runs/{id}/cockpit$`, and routes the eight fixtures that created turns through the
deleted run screen onto `tests/utils/record-turns.ts` via `runs.turns.store`. Verified: `grep -rn
"waitForURL.*training-runs" tests/browser/*.spec.ts` shows 29 hits, all anchored to `/cockpit` or
the conditional `/(\/cockpit)?$/` pattern except three that intentionally wait for `/\/training-runs$/`
(the empty-state list page). `Cockpit.vue` carries `type="submit"` on all three header forms. What closure
does not cover: the browser suite still cannot complete a full finished career on a shared harness until
KI-88's own class-1 empty-table defect (KI-69) and KI-82's missing title are resolved, so the submit
controls are component-tested and tree-pinned rather than browser-gated end to end.

**Status: OPEN, with two independent halves. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** (Dated record, retained.) Found by running the browser gates that KI-80 had held
`routes/web.php:116` makes `runs.show` a redirect (`TrainingRunController::redirect()` →
`runs.cockpit`), and the cockpit's own header forms carry no submit control:
`resources/js/pages/Career/Cockpit.vue` opens `<form @submit.prevent="saveStatus">` at `:310`,
`saveScenario` at `:325` and `savePeriod` at `:343`, and each closes (`:320`, `:335`, `:359`) holding only
its `<select>` and its `Saved.` confirmation line — no `button`, no `[type="submit"]`. `saveStatus` is
defined at `:236` and reachable only through a submit event. Measured, not read: a throwaway Playwright
probe created a run, opened `/training-runs/{id}/cockpit`, located the form by `#status`, and resolved
`form.locator('button, [type="submit"]')` to **0 elements across 32 retries**; the log is
`.scratch-uma/tierB-probe.log`. `resources/js/pages/Runs/Show.vue`, which owned the equivalent forms, no
longer exists on disk, so there is no second surface holding the control. The write route is intact
(`PUT /training-runs/{run}`, `runs.update`, `UpdateTrainingRunRequest`), and the `<p>Saved.</p>` at `:319`
proves the authors expected the request to fire. **What is not yet measured** is whether Chromium's
implicit submission still fires these forms from the keyboard: each form holds exactly one field that
blocks implicit submission, so Enter-on-select may submit where a pointer has nothing to press. The probe
stopped at the missing-control assertion, so the entry claims the rendered absence, not a proven
can't-save-it, and the 44px and axe cases cannot answer it either because a control that is not in the
a11y tree is not scanned as one.

**Half two, suite debt: 30 fixture waits still expect the pre-cutover address.** A scan of
`tests/browser/*.spec.ts` for `waitForURL(/…training-runs…\d+$/)` finds **30 matches across 22 files**;
only `career-inheritance-event.spec.ts` has been adapted, at `:87` and `:291`, to
`/\/training-runs\/\d+(\/cockpit)?$/` with its comment at `:91-92` explaining that the create redirect is
`runs.show` at some refs and `runs.cockpit` where the cutover has landed. Every unadapted fixture fails
inside its own setup, before any assertion of the screen it means to test:
`career-save-veteran.spec.ts:54` (5 failed, `.scratch-uma/tierB-save-veteran.log`),
`veteran-compare.spec.ts:53` (1 passed and 3 failed, `.scratch-uma/tierB-veteran-compare.log`),
`career-cockpit.spec.ts:237`, `career-race-strip.spec.ts:42`, and eighteen other files.
`career-training-detail.spec.ts` fails differently — six cases time out waiting for a
`Record this training` button at its `:108`, a spec the concurrent session still holds open at 26 added
and 23 deleted lines, so its result describes that session's in-flight tree rather than any commit and is
not counted as evidence here.

**Reproduce.** `PLAYWRIGHT_SCRATCH_DB=database/browser-scratch-x.sqlite PLAYWRIGHT_PORT=8181 npx
playwright test tests/browser/career-save-veteran.spec.ts` fails at `:54`; the probe recipe is in
`.scratch-uma/tierB-probe.log`. Half one is checkable without Playwright too: `grep -n "saveStatus" -A8
resources/js/pages/Career/Cockpit.vue` shows the form open, the select, a `Saved.` paragraph and a close,
with nothing that submits.

**What closing this will not cover.** Adding the control is a design decision the cutover owns: a Save
button per header form, or autosave on `change` with the `Saved.` line as the only confirmation, and the
latter changes what the 44px sweep and the axe scan measure on a page that currently carries three such
forms (status, scenario, grade-point period). It does not make the 30 waits safe to blanket-edit: at
least `run-detail.spec.ts` (four of the 30) asserts the record screen's own markup, which is deleted, so
that spec is obsolete-by-cutover rather than mis-anchored, and each of the 22 files needs a judgement
about whether its subject still exists. It does not restore the browser evidence for the surfaces whose
specs fail in setup — until half one lands, no spec can reach a finished career, which is also what
KI-82's and KI-87's cockpit claims still lack. And it does not touch KI-84's staged deletions or KI-69's
class-3 fixture contract, both separate.

### KI-89 `FinaleVocabularyTest.php`'s docblock cites `docs/proposals/Our-Grand-Concert-plan.md` §9 E8, a section no document in the tree defines - FILED 2026-10-09 (Grand Concert closing pass), CLOSED 2026-10-09

**Status: CLOSED 2026-10-09.** A documentation defect, small and real: a test's own docblock pointed a reader at a section
that did not exist, so the citation could not be followed and the provenance the test stated for itself could not
be checked.

**What the citation says.** `tests/Feature/FinaleVocabularyTest.php:16` opens the file with *"Slice 23, the
finale's payload vocabulary (`docs/proposals/Our-Grand-Concert-plan.md` §9 E8)."*

**Why it cannot resolve, in two independent directions.**

- **The named file carries no §9.** `docs/proposals/Our-Grand-Concert-plan.md`, landed at `5f3f6e0`, is structured as
  `# Phase A` through `# Phase F` with `## Slice 1` through `## Slice 24` beneath them, plus four unnumbered
  top-level sections (`# Global Out-of-Scope Rules`, `# Repository Safety Constraints`, `# Slice Completion
  Contract`, `# Current Status`). There is no `## 9`, so there is no §9 for an E8 to sit in.
- **No document under `docs/` defines an `E8` at all.** The E-numbered slice ids live in
  `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` and run **E1 through E6**; `SCREEN_SPEC.md` cites them in that
  same form (`plan §9 E4` at `:2827`). A grep for the word `E8` across `docs/` returns zero hits.

So the reference is not imprecise, it is dangling twice over: the section is absent from the file named, and
the section id is absent from the repository.

**The two corrections, neither taken here.**

1. **Point at a section that exists.** If the intended subject is the slice plan governing this work, the
   pointer belongs in `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md`'s own §9 slice table — but that table has
   no E8 row either, so this correction cannot be written until its author names which slice the test actually
   belongs to.
2. **Rewrite the comment to name the shipped source.** The test's real provenance is the code it exercises:
   `app/Services/Scenario/FinaleReader.php`, the one reader behind `finale_state` on both the Cockpit
   (`CockpitController.php:678`) and the Career Result (`ResultController.php:72`), together with the plan's
   Slice 19 and Slice 20 bodies at `docs/Our-Grand-Concert-plan.md:786` and `:811`, which record the
   determination those slices reached. This correction is available today and needs no ruling.

**Reproduce.** `grep -n "E8" tests/Feature/FinaleVocabularyTest.php` returns line 16;
`grep -rn "\bE8\b" docs/` returns nothing; `grep -n "^## 9" docs/Our-Grand-Concert-plan.md` returns nothing.

**Closed 2026-10-09.** Correction #2 from the entry is applied: the docblock at
`tests/Feature/FinaleVocabularyTest.php:15-19` now cites `app/Services/Scenario/FinaleReader.php` (the one
reader behind `finale_state` on the Cockpit at `CockpitController.php:678` and `finale` on the Career Result
at `ResultController.php:72`) plus the plan's Slice 19 and Slice 20 bodies at `docs/Our-Grand-Concert-plan.md:786`
and `:811`. `FinaleVocabularyTest` passes 5/5 with 54 assertions. What closure does not cover: the two
`SCREEN_SPEC.md` gaps named below (`SCR-CAR-018`'s pre-rename payload keys and the missing
`SCR-CAR-024` state entry), both routed to the author of the rename, and the question of whether this test's
subject is a plan slice at all.

**What closure would not cover.** Correcting the comment does not land the test's subject, and it does not
touch the two `SCREEN_SPEC.md` gaps the same rename left behind: `SCR-CAR-018`'s payload list at `:2515` still
names the pre-rename `finale` and `finale_absence` keys, and the cockpit's `finale_state` row has no
`SCR-CAR-024` state entry. Both are routed to the author of the rename. Nor does it settle whether this test's
subject is a plan slice at all, which is that author's to state.

### KI-90 The recommendation card rendered nothing whenever the finale context was present, because one component declared its prop snake_case and the other bound it kebab-case - FILED 2026-10-10 (2A.6 browser verification pass), CLOSED 2026-10-10

**Status: CLOSED — fixed at `7a344a4`.** Found during the 2A.6 browser verification pass, counted
pre-existing on `HEAD` (not caused by that slice), and fixed in its own dedicated commit.

`resources/js/components/AdvisorRail.vue` bound `:finale-context` to `RecommendationCard.vue`, whose
prop was declared `finale_context` (snake_case). Vue's `camelize` converts hyphens only, so the
kebab-case attribute resolved to `finaleContext`, which never matched the declared key: the prop
arrived undefined through `attrs`, the card's `!== null` guard passed, and its template
dereferenced `undefined.label`, throwing during render. Both advisor states failed at once — the
refusal line (`career-cockpit.spec.ts:119`) and the ranked deficit line (`:263`) both asserted copy
the card drew, and the error-context DOM at failure time showed the Advisor region reduced to its
heading and standing prose.

Introduced by `ad8dc77` (2026-10-09, the cockpit cutover series), before 2A.6's commit `5eba0d0`.

**Fix.** `7a344a4` — both components renamed the prop to camelCase (`finaleContext`), so the
kebab-case binding camelizes to the declared key.

**Proving command.** `PLAYWRIGHT_PORT=8177 npx playwright test tests/browser/career-cockpit.spec.ts tests/browser/career-cockpit-forms.spec.ts` → 18 passed (6.0m) at `7a344a4`, both previously failing
cases green.

**Closure coverage.** `RecommendationCard` is imported only by `AdvisorRail`, and `AdvisorRail` only
by `Cockpit.vue`, so the browser run covers the whole blast radius.

### KI-91 The Skills planner has no link into it: the surface that carried the only entry point was retired and nothing replaced it - FILED 2026-10-10 (R2-07 copy sweep), OPEN

**Status: OPEN. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** Found while retargeting the instructions that named the retired run record screen. Not
caused by that sweep, and not fixed by it.

`routes/web.php:158` declares `runs.skills.planner` and `SkillsPlannerController::show()` renders it, and
the screen works: `CareerSkillsPlannerTest` (19 cases) and `SkillSpendCoverageTest` (4 cases) exercise its
props, its write and its refusal states. Nothing in `app/` or `resources/` generates a link to it. The one
entry point the shipped tool had was the 2.0.0 record screen's header (`SCREEN_SPEC.md` SCR-CAR-016 still
carried that sentence until `380350e`), and `F2` retired that screen behind a redirect while giving the
Skills planner no successor door: the Cockpit's action grid is documented as deliberately not growing an
entry for it (`SCREEN_SPEC.md`, SCR-CAR-016: "that grid is the turn's decisions, and skills are
build-level").

A Trainer who is told "skills are marked on the Skills planner" — which `ResultController.php:176` now
says, accurately — has no way to get there from inside the application.

**Proving command.** `git grep -n "runs\.skills\.planner" -- app resources routes` → one hit, the route
declaration itself; no `route('runs.skills.planner')` call exists in any controller, component or layout.
Cross-check: `git grep -ln "skills_planner_url" -- app resources` → no output, so no screen carries the URL
as a prop either.

**What remains open.** A one-link affordance, whose owner is the Architect: the natural door is the
Cockpit's build-target region or the career bar, not the action grid, and the decision belongs with
`ADR-0020` §1 rather than with a copy pass. Until then the route is reachable only by URL.

### KI-92 Three Cockpit 44px sweeps size every control the DOM holds, so a collapsed disclosure's button fails them as a zero-height target - FILED 2026-10-10 (slice 11 browser verification), CLOSED 2026-10-10 (slice 14, `dc8ad7b`)

**Status: CLOSED.** Filed OPEN from the slice-11 browser run; closed by the sweep fix in `dc8ad7b`, which the
**Closure** section at the end of this entry records. The finding below stands as it was filed.

Found while verifying the scenario strip's heading rename in `tests/browser/scenario-panel.spec.ts`.
Not caused by that rename, and not fixed by it: the change adds no interactive element, so the sweep's target list
is the same list it had before.

The case `keeps the 44px floor across the cockpit and reflows at 320 px` sizes `page.locator('main a, main button')`
by index and requires each box to reach 44px (`scenario-panel.spec.ts:168-174`). The run-delete door is a
two-step disclosure: its `<summary>` reads "Delete this career" and its `<button type="submit">` sits inside the
`<details>` that opens it (`resources/js/pages/Career/Cockpit.vue:661-684`, the button carrying `min-h-11`). While
the disclosure is closed that button is in the DOM with no box, so `boundingBox()` answers null, the sweep reads
height 0, and the case fails on `control 17`. The failing index is not a guess: the accessibility listing captured
at the failure names 17 interactive controls inside `main` before the door (the career bar's two, the header's
status and scenario pickers, the two download links, the first-turn link, the seven action-grid links, the race
strip's Cockpit door, then the Timeline and Result doors), and the door's own summary is listed as a generic
disclosure rather than a button.

The dates say which change broke it. The sweep was written by `6a74f85` (2026-10-08). The delete door arrived with
the surface cutover in `91494a1` (2026-10-09, "migrate legacy run controls to 2.0 surfaces"), which put a
`<details>`-held submit button on the page the sweep reads. Nothing has re-run this file's sweep between then and
now, so the failure surfaced a day late rather than at landing.

The application is not the defect and must not be changed for it: the confirm button is a 44px target as soon as a
Trainer can see it, and hiding a destructive confirmation behind a disclosure is the behavior `F2` ruled. The
instrument is the defect, and this repository already settled the shape of the fix. `ura-panel.spec.ts:206-223`
walks the same selector, `continue`s on a control that `isVisible()` rejects, says why in the comment above the
skip, and then guards the skip so it cannot become a way to pass on nothing
(`expect(measured, 'no control was visible to measure').toBeGreaterThan(8)`). Two other specs already filter the
same way for the same reason: `career-race-planner.spec.ts:197` keeps `control.placed`, `preferences.spec.ts:241`
keeps `height > 0`.

**Proving command.** `PLAYWRIGHT_PORT=8255 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/cited/browser-8255.sqlite npx playwright test
scenario-panel.spec.ts` -> 7 passed, 1 failed, the failure reading `control 17 is not sized to the 44px contract`,
expected `>= 44`, received `0`. Reproduced three times in one session, at two different line numbers of the same
file, which rules out a host-load flake.

**What closure does not cover.** The same unfiltered shape is in three more Cockpit sweeps:
`grand-concert-panel.spec.ts:112`, `trackblazer-panel.spec.ts:226` and `unity-cup-panel.spec.ts:192`. Only
`scenario-panel.spec.ts` was run here, so those three are listed by the shape of their code, not by a measured
failure; a closure that edits one file leaves the other three. `database.spec.ts:273` shares the selector and was
not run either: its three views hold no `<details>` of their own (`resources/js/pages/Database/` answers none), but
whether a component they mount carries one is unverified. Whichever remedy is taken, the `ura-panel` guard belongs
with it: a sweep that skips unplaced controls has to keep asserting that it measured something.

**Closure.** `dc8ad7b` (2026-10-10, slice 14). The rule moved to `tests/utils/tap-targets.ts`, next to `buildAxe`,
exporting `expectTapTargets(targets, minimumMeasured)`: it measures every control `isVisible()` accepts, skips the
rest with the reason in the module's own docblock, and asserts how many it measured so the skip cannot become a way
to pass on nothing. Five specs now call it and lost their own copy of the loop — the three named above plus
`ura-panel.spec.ts`, which had already hand-rolled the same skip and keeps its `> 8` guard as `minimumMeasured = 9`.
`career-cockpit-forms.spec.ts` gained the case that keeps the skip honest: it opens the run-delete door and asserts
the floor on what the disclosure reveals, so a control the page-wide sweep now skips is still measured where it
becomes a target. No floor was removed or lowered; a visible control under 44px still fails.

Evidence: the six affected specs together 53 passed (25.9m) on `:8262` with its own scratch database, including
every case this entry predicted would fail (`scenario-panel.spec.ts:162`, `grand-concert-panel.spec.ts:107`,
`trackblazer-panel.spec.ts:226`, `unity-cup-panel.spec.ts:189`) and the converted `ura-panel.spec.ts:200`. Ad-hoc
`tsc --noEmit` over the helper and all nine specs: exit 0, because `npm run typecheck` cannot see `tests/` at all
(see the coverage gap below).

**What closure does not cover.** Three sweeps keep the latent shape and are only signposted, not converted, because
their pages hold no `<details>` today: `database.spec.ts:273`, `career-build-target.spec.ts:170` and
`career-trainee-select.spec.ts:174`. Each now carries a one-line comment naming the helper, so the next author to
put a disclosure on one of those pages is told what to do. The second remedy this entry listed — opening every
disclosure before measuring, which is what `career-training-detail.spec.ts:326` does — is not what was chosen: the
page-wide sweeps skip instead, and the opened-disclosure coverage lives in the one positive case rather than in
every sweep.

### KI-93 No npm script type-checks `tests/`, so every browser-spec commit has reported a typecheck gate that could not see its own change - FILED 2026-10-10 (slice 14), CLOSED 2026-10-10 (slice 15, `b558a97`)

**Status: CLOSED.** Filed OPEN from slice 14, whose own typecheck had to be run by hand for exactly this
reason; closed by widening the config in `b558a97`. The finding below stands as it was filed.

`tsconfig.json:15` reads `"include": ["resources/js/**/*.ts"]`, and `npm run typecheck` is `tsc --noEmit` against
that config (`package.json`). Everything under `tests/` is therefore outside the gate: the 48 spec files in
`tests/browser/` (counted at this writing) and four shared modules in `tests/utils/` (`accessibility.ts`,
`delete-run.ts`, `record-turns.ts`, `tap-targets.ts`). Playwright transpiles those files at run time, so a type
error there surfaces as a failing spec
or not at all if the file is never exercised — and a commit that only changes a spec reports a green `typecheck`
gate that never read the file it changed. That is every browser-spec commit in this repository's history, including
the ones this register lists as verified.

**Proving command.** `npm run typecheck` exits 0 while its config excludes `tests/`; the same compiler run against
one of those files with the config set aside is the instrument that actually reads them:
`npx tsc --noEmit --ignoreConfig --strict --target es2022 --module esnext --moduleResolution bundler --skipLibCheck
--lib es2022,dom,dom.iterable tests/utils/tap-targets.ts tests/browser/scenario-panel.spec.ts` — exit 0, and the
`--ignoreConfig` flag is required because the root config is present. Note `--types node` fails here
(`Cannot find type definition file for 'node'`), so a checked-in tests config would have to settle how the specs'
`process` usage resolves.

**What closure needs.** Either widen the root `include` to `tests/**/*.ts` with the libs and types those files need,
or add a second script (`typecheck:tests`) so the two scopes stay legible. Not fixed in slice 14: `tsconfig.json` is
off-limits for this session by the brief's own do-not-touch list, and changing what `npm run typecheck` covers
changes the meaning of a gate every future change reports against, which is the owner's call rather than a
side effect of a test fix.

**Closure.** `b558a97` (2026-10-10, slice 15), owner-authorised. `tsconfig.json`'s `include` gained
`tests/browser/**/*.ts` and `tests/utils/**/*.ts`, and `types` gained `"node"`. That needed `@types/node`
installed as a dev dependency: the specs and `global-setup.ts` use `child_process`, `fs`, `path`, `url` and
`process`, and the package was absent from both `node_modules/@types` and the lockfile, so it was not available
transitively. Widening surfaced **25 errors across 8 files**, all fixed in the same commit: 16 were the missing
Node types (15 TS2591 + 1 TS2503 `NodeJS`); 5 were `window.__setModel` / `window.__setBadgeState`, now declared
once on `Window` by `tests/browser/fixtures/fixture-globals.d.ts`; 2 were the two fixture modules importing `.vue`
files, now covered by `tests/browser/fixtures/shims-vue.d.ts`; 2 were
`PerformanceEntry.transferSize` / `decodedBodySize` in `screen-speed.spec.ts`, narrowed by an
`entry is PerformanceResourceTiming` predicate. `npm run typecheck` then reports exit 0 with zero errors, and the
`"node"` types did not disturb `resources/js` — the risk of widening one config rather than adding a second.

**What closure does not cover.** The `.vue` shim is deliberately loose, because a `.d.ts` cannot know a
component's real prop signature without `vue-tsc`; a prop typo inside a fixture is caught by the browser run and
not by the typecheck. Closing that would mean `vue-tsc`, a dependency decision of its own. The gate now covers
`tests/browser/**/*.ts` and `tests/utils/**/*.ts` only, and it is a TypeScript gate: `tests/Feature/**` is PHP and
is outside PHPStan as well, whose `phpstan.neon` analyses `app` alone, so any TypeScript added elsewhere under
`tests/` would be outside every static gate.

### KI-94 `npm audit --omit=dev` reports one high in source-map-js, which predates this session - FILED 2026-10-10 (slice 15 dependency change), CLOSED 2026-11-10 (status pass)

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** status -> CLOSED (80025efe ancestor of HEAD). slice 1.1 proof: npm audit --omit=dev -> found 0 vulnerabilities (exit 0), and the HEAD lockfile resolves node_modules/source-map-js 1.2.2. The advisory GHSA-68fv-2mgg-jv7q against 1.0.0-1.2.1 no longer has a matching installed version. Closure per the entry's own "What closure needs": the lockfile advanced source-map-js beyond the vulnerable range, landed at 80025efe (ancestor of HEAD), and the audit reading is clean.


**Status: CLOSED 2026-11-10 (S-RS-REMAINING-1 slice 0.3 status pass). CLOSED (80025efe ancestor of HEAD).** Noticed while running the audit that AGENTS.md §5 requires after a dependency change. Pre-existing
and unrelated to the change that surfaced it.

`npm audit --omit=dev` exits 1 with one high: `source-map-js` 1.0.0–1.2.1,
GHSA-68fv-2mgg-jv7q, "allows event-loop denial of service through indexed source-map section offsets". It is a
production-tree entry pulled by `@tailwindcss/vite` → `@tailwindcss/node`, by `vite` → `postcss`, and by Vue's
`@vue/compiler-dom`/`@vue/compiler-sfc`. Assessment: build-time only — this application never parses a source map
at runtime, and the input would be a dependency's own map rather than anything a Trainer supplies, so it is not
reachable from the app's surface. The `--omit=dev` reading is red because Vite and Tailwind are production
dependencies here (the assets are built in the same tree), not because the vulnerability is in shipped runtime code.

**Proving command.** `npm audit --omit=dev` → exit 1, 1 high. `git show HEAD:package-lock.json | grep -c
source-map-js` → 6, the same 6 the working lockfile carries, so slice 15's `@types/node` install did not introduce
or move it.

**What closure needs.** `npm audit fix` (which advances `source-map-js` inside the lockfile) as a dependency change
with its own approval, plus a judgement on whether any production dependency consumes untrusted source maps at
build time. Not fixed in slice 15: the authorised change was `@types/node`, and moving a transitive dependency
because an audit happened to be run is a different decision.

### KI-95 The cockpit cutover deleted the record screen's import provenance line, so an imported run's header no longer names the pasted body - FILED 2026-10-10 (G2-FD4 close-out browser gate), OPEN

**2026-11-10 fix landed (S-RS-REMAINING-1 slice 1.9, `8f45e552`):** the live header renders `Imported {date} from {import_source}` again. The runbook's premise about the renderer is stale (corrected here rather than followed): `CareerHeader.vue` was renamed `CockpitIdentityCard.vue` (`48f2bfeb`) and that component was then DELETED outright (`530d62b9`, "Deleted, because no cockpit HFW draws them"), so the Cockpit's head is now `PageHeader` + a `lede` computed string inside `Cockpit.vue`. The derivation stays with the controller as the KI requires: `CockpitController::runSection()` now emits `import_label` (null when `imported_at` is null, else "Imported " + the date + " from " + the source), and `TrainingRun`'s docblock declares `imported_at` as `Carbon|null` beside the existing `created_at`/`updated_at` precedent (the column otherwise reads as string to the analyser). `Cockpit.vue`'s new `ledeWithImport` appends the label to the lede only when it exists, so the header shape is unchanged for the run nobody imported. Proving commands: `vendor/bin/pest --compact tests/Feature/HistoricalRunImportTest.php` -> `Tests: 17 passed (143 assertions)` with the new case "names the pasted body in the cockpit header the imported run lands on" asserting `run.import_label` for the imported run and null for a typed one; `npx playwright test tests/browser/run-import.spec.ts` -> `10 passed, 1 failed`, the one failure being ":123 refuses a file the app never wrote", which reproduces RED at HEAD with this slice stashed (same case, same error, `element(s) not found` on its refusal sentence), so it is pre-existing and unrelated; the KI-95-relevant case ":134 commits the previewed file" passes. `npm run typecheck` exit 0; `vendor/bin/pint --test` passed on both PHP files; PHPStan level 6 [OK] on both. What closure does not cover: the pre-existing ":123" refusal-case red (classified only as "reproduces at HEAD"; it belongs to its own pass) and `SCREEN_SPEC.md`'s record-screen section, which still describes the retired screen and is the doc half this entry named - that half stays open.


**Status: OPEN. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** Pre-existing, introduced by `b30906a` (2026-10-09, "chore: land peer's cockpit cutover as one
coherent unit"), not by the slice whose gate surfaced it. Found while classifying the ten failures of a full
browser run; `run-import.spec.ts:124` is the one case that fails on it.

`SCREEN_SPEC.md:331` lists the run header's parts, including "import provenance line when `imported_at` is set", and
`:347` fixes its wording, `Imported {date} from {import_source}`. The value is still stored:
`ImportHistoricalRunRequest.php:221` returns `'pasted CSV ('.substr(md5($csv), 0, 8).')'`. What is gone is the
renderer. That line lived in `resources/js/pages/Runs/Show.vue`, and `b30906a` deleted the file.
`resources/js/components/career/CareerHeader.vue`, which is the run header on the Cockpit that replaced it, renders
the trainee, the scenario, year, month, turn and the resource strip, and no provenance line. Grepping the front end
for the value it would print returns nothing: `imported_display` appears nowhere under `resources/js`, and
`import_source` appears in no `.vue` file. `SCREEN_SPEC.md:324-347` still describes the record screen as a live
screen, though `routes/web.php:132` now makes `runs.show` a redirect to the Cockpit.

The consequence is narrow and real: an imported run opens on a header that does not say where it came from, and
`run-import.spec.ts:140` (added with KI-64's closure at `851ed51`, 2026-10-08) fails on the assertion. KI-64's own
closure condition, "the run's own provenance line names the pasted body", no longer holds on this tree. KI-88
recorded the cutover's other fallout (the status form's missing submit control, and thirty fixture waits pointing at
the pre-cutover address) and closed on the waits; it did not name this line.

**Proving commands.** `grep -rn "imported_display\|import_source" resources/js` returns no matches. `git log
--oneline --diff-filter=D -- resources/js/pages/Runs/Show.vue` reads `b30906a`. `PLAYWRIGHT_PORT=8231
PLAYWRIGHT_SCRATCH_DB=.scratch-uma/ki95.sqlite npx playwright test tests/browser/run-import.spec.ts --grep "commits
the previewed file"` reads 1 failed, at `:140`, while `:137`'s redirect wait and `:138`'s heading both pass, so the
write lands and only the provenance line is missing.

**Closure owed.** A commit, by whoever owns the run surface (F1/F2's redirect and write-owner work, or the owner of
the Cockpit header). Either the live header renders `Imported {date} from {import_source}` again when `imported_at`
is set, or `SCREEN_SPEC.md`'s record-screen section is retired with the line and `run-import.spec.ts:140` is
corrected to what the screen prints. What closure would not cover: it does not audit the record-screen section's
other requirements for the same loss; it does not touch KI-88's half two; and it does not change `b30906a`.

**Dated note 2026-10-13 (continuation pass, Slice B.3).** `b910c2d` prints the same `sourceLabel()` string on the
import preview, so the value the run will store is checkable *before* the write, and the browser case now reads it
there (the relocation is the second arm the closure paragraph above names). The entry stays OPEN: the written run's
header still prints no provenance line, which is what this entry is about, and no migration, route or write path
moved.

### KI-96 The wizard's ancestry case filled a `<select>` and read the rank as one field, so `career-legacy-deck-steps.spec.ts` was red for two days with nobody re-running it - FILED 2026-10-11 (Round 2 walk, W2), CLOSED 2026-10-11

**Status: CLOSED.** Filed and closed by one change, so this entry quotes no closure hash: the commit that adds
this line is the commit that lands the repair, and a commit cannot carry its own hash. The finding stands as it
was filed.

Two of the case's locators went stale on 2026-10-09, eighteen minutes apart, and only the first was ever seen.

- `5876f64` (17:54, "ancestor letter rank alongside star count") split the node's rank into the letter the
  Trainer read and the star count beside it, so `AncestryNode.vue:101-103` prints `Rank not recorded, 4★`. The
  case asserted `getByText('Rank 4')`.
- `6fa0d01` (18:12, "typed spark targets with category-conditional validation") replaced the free-text
  `Applies to` input in `Career/LegacySelect.vue` with a category `<select>` and a separate `Target`
  `<select>`, and `Speed` moved from a typed value to an option of the second. The case still called
  `getByLabel('Applies to').fill('Speed')`.

The second break hides the first because it happens earlier in the same test, which is why the Round 2 register
attributed the whole red to `6fa0d01` and stopped there. The application is not the defect: `AncestorRankTest`
pins `rank_label` to the string the node prints, and `StoreLegacySelectionRequest::assertTargetMatchesCategory()`
accepts `Stat` with `Speed`, so both halves of the write the case drives are intended behavior. The instrument
was stale, and the file went unre-run for two days.

The repair took a second sitting because the label `Stars` is not unique on this screen. `getByLabel` matches a
case-insensitive substring, so it also resolves inside each parent's `Own rank (stars)` label: two parents plus
the one Spark row is three elements. The ARIA snapshot Playwright writes at the failure
(`test-results/*/error-context.md`) settled it against the live DOM rather than against a guess, and records that
`Applies to` and `Target` each resolve to one control while `Stars` resolves to one only with `{ exact: true }`.

**Proving command.** Before: `PLAYWRIGHT_PORT=8241 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/phaseA.sqlite npx
playwright test tests/browser/career-legacy-deck-steps.spec.ts --grep "records the entered ancestry"` -> 1
failed, `locator.fill: Error: Element is not an <input>, <textarea> or [contenteditable] element` at `:117`.
After the first repair the same case failed onward at `:134` with `getByText('Rank 4')` finding no element, then
the whole file read `10 passed` at `PLAYWRIGHT_PORT=8243 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/phaseA3.sqlite npx
playwright test tests/browser/career-legacy-deck-steps.spec.ts`. `npm run typecheck` exits 0. The two sibling
specs were run to measure the divergence claim instead of inferring it from the code shape: `PLAYWRIGHT_PORT=8244
PLAYWRIGHT_SCRATCH_DB=.scratch-uma/phaseA4.sqlite npx playwright test tests/browser/legacy.spec.ts
tests/browser/career-inheritance-event.spec.ts` -> 16 passed (7.8 m), including the builder case that types
`Speed` into a free-text `Applies to` and the seven inheritance-event cases that read it as a `textbox`.

**What closure does not cover.** Three things. The two Legacy editors now diverge, and this entry did not
reconcile them: the wizard's step 4 offers category and target selects, while `Legacy/Builder.vue:363-366` and
the Inheritance Event screen still take a free-text target, so `legacy.spec.ts:234` and
`career-inheritance-event.spec.ts:118` keep their `fill()` and are correct rather than merely unfailing. Because
`category` is `nullable` in the rules and the payload stores the target string verbatim (`ADR-0010`), the
divergence is a product observation and not a defect this closure owns. Second, nothing in the tree re-runs a
browser spec when a page changes a control's type: there is no CI (`AGENTS.md` §1), and the feature tests for the
same screen stayed green across both commits, so only a deliberate browser pass could have caught this on the
day. Third, the shared worktree still carries this file's peer edit (KI-95) uncommitted, so the working tree and
this entry's commit differ by that one block by design.

### KI-97 The Cockpit's Spirit Bursts rail is hard-wired to null, so a recorded counter pair prints as an absence on every Unity Cup run - FILED 2026-10-11 (Phase C.1 investigation), CLOSED 2026-10-11

**Status: OPEN. [S2 P3 2026-11-17: the index records CLOSED; this body keeps its filed OPEN text as history. If the fix is not in the tree, reopen with a commit ref rather than by editing this line.]** The root cause is proven by reading the display path end to end. It is not fixed here for one
reason named below, and the reason is the file's ownership, not the diagnosis.

Found while chasing a contradiction on the run the Phase C walk created. Run 10 holds `spirit_bursts_count = 6`
and `extreme_bursts_count = 5`: the team editor re-reads both after a reload, the scenario panel prints `Spirit
Bursts 6 / 5 Extreme`, and `CockpitUnityCupCountersTest.php:47` pins `combined_bursts` at `11`. On the same page
the header rail prints `SPIRIT BURSTS` with the value `N/A` and the caption `not yet recorded`. A value the
Trainer entered is rendered as an absence, which is the direction `AGENTS.md` §5 and `DESIGN.md` §4.2 forbid:
`N/A` belongs to what was never recorded.

The cause is one line. `ResourceStrip.vue:43` maps the `spirit_bursts` widget to the value key `bursts`, and
`CockpitController.php:316` (at `29f5fc1`) sets `'bursts' => null` inside the header's `values` array
unconditionally. The widget is composed for Unity Cup, so the box always renders.

**Why this is a defect and not a ruled absence**, three independent ways:

1. The rail's own caption names the quantity it wants. `ResourceStrip.vue:75` sets `sub = 'normal plus Extreme'`
   when a value is present, and `combined_bursts` is the already-tested producer of exactly that figure. The
   design question the Phase C register flagged (6 or 11) is answered by the shipped copy, not by a ruling.
2. The comment licensing the null states its own release condition: the values "stay absent until a column or a
   payload holds them (D-220)". Both halves are now satisfied. `2026_10_10_160000_add_unity_cup_counters_to_training_runs`
   created `spirit_bursts_count` and `extreme_bursts_count`, and the team payload carries the combined figure. The
   condition was met and the line was never revisited.
3. Nothing pins the null. `CareerCockpitTest.php:233` asserts only that Unity Cup composes
   `['team_rank', 'spirit_bursts']` - membership, not value. No test reads `header.values.bursts` at any commit.

**Scoped narrowly, because the two sibling nulls are correct.** `pragma_table_info('training_runs')` has no
`grade` and no `coin` column, so `grade_points => null` and `shop_coins => null` satisfy the comment honestly.
Only `bursts` has backing storage. This entry is about that one line, not about the whole array.

**The fix, and why it was not landed here.** `'bursts' => $team['combined_bursts'] ?? null` in the same `values`
array, where `$team` is already in scope two lines above (the adjacent `team_rank` reads `$team['rank']`), plus
one assertion in `CockpitUnityCupCountersTest` that `header.values.bursts` is `11` for the recorded pair and
still null when either counter is absent. Blocked by the repository's standing rule that a file carrying another
session's uncommitted edits is not this change's to splice: `CockpitController.php` holds a peer's +467 lines in
this worktree, and that working copy still reads `'bursts' => null` at `:317`, so the in-flight Trackblazer slice
is not fixing it either. The test was not landed alone, because a paired fix is one commit or nothing.

**Proving commands.** `git show 29f5fc1:app/Http/Controllers/Career/CockpitController.php | grep -n "'bursts' =>"`
-> `316: 'bursts' => null`, and the same grep against the working file -> `317: 'bursts' => null`.
`git show 29f5fc1:resources/js/components/ResourceStrip.vue | sed -n '43,44p;72,76p'` -> the `bursts` key mapping
and the `normal plus Extreme` caption. `git grep -n "bursts" 29f5fc1 -- tests` -> the panel assertions and
nothing for the header. Live: run 10 on the Phase C snapshot printed `SPIRIT BURSTS N/A` while
`select spirit_bursts_count, extreme_bursts_count from training_runs where id=10` returned `6, 5`.

**Closure owed.** Whoever owns `CockpitController.php` next lands the one-line value and the header assertion
together. What closure does not cover: it does not decide whether `TEAM RANK` on the same rail is correct (that
reads `$team['rank']` and was observed as `N/A` on a run that never reported a rank, which looks right and was
not tested here); it does not add `combined_bursts` to any other surface; and it does not revisit the two sibling
nulls, which this entry records as correct.

**Closure, 2026-10-11. CLOSED by the change that adds this block, so no closure hash is quoted inside its own
commit.** The gate this entry named opened when the peer landed `820a61e`; `CockpitController.php` was clean, and
the two hunks in the fix's diff stayed separate from the shop work that arrived behind it.

The fix reuses the panel's own figure rather than recomputing it, which keeps one owner for one number and is
what the entry's own reasoning pointed at: `'bursts' => $team['combined_bursts'] ?? null`. `null` survives on the
end of the expression for the case the counters test already pins - a run that stated one tally and not the
other gets no combined total, and the rail must keep printing the named absence there rather than inventing a
half count.

**Evidence.** RED first: the new feature case failed at its own assertion with `Tests: 1 failed, 5 passed`, the
failure line being `->where('header.values.bursts', 11)`. After the one-line change, the file reads
`6 passed (103 assertions)`, exit 0, and the neighbouring `CareerCockpitTest` reads `36 passed (427 assertions)`,
exit 0. Rendered evidence, because the defect was a rendered thing: `tests/browser/career-cockpit-forms.spec.ts`
already writes 6 and 5 through the team editor, so the assertion went there - the box that owns the label must
contain `11`, and it passed (`1 passed`, exit 0, on a session-private port and scratch database). The check was
then proved to be a check: restoring `'bursts' => null` made `toContainText('11')` fail at that line while
`toHaveCount(1)` still passed, so the locator is right and the assertion is not vacuous. The defect was put back
and taken out again; the final diff carries the fix.

**Gates run for the closure:** `pint --test` on both explicit paths -> passed; `phpstan analyse
--no-progress --memory-limit=1G` -> `[OK] No errors`, exit 0; `composer lore` and `composer lore-code` -> exit 0,
with no hit attributable to these lines. **Not run, and not claimed:** the full suite. `php artisan test
--compact` was refused twice by the session's safety layer, so the broad run is unexecuted and the change rests
on the two feature files and the browser case above. Nothing was weakened, skipped or deleted to get here.

**What closure does not cover** stands as filed, plus one addition: it does not re-verify the sibling
`grade_points` and `shop_coins` boxes against any column that may be added later, and it does not prove the rail
renders correctly for a run whose counters were written through paths other than the Cockpit team editor.

### KI-98 `doc_census.py`'s resolver counted live citations as dead, so `DocCitationParityTest` was red at HEAD on a tree that had no citation rot - FILED 2026-10-12 (Round 3 final regression sweep), FIXED IN TREE, NOT LANDED

**Status: FIXED IN TREE, NOT LANDED.** Found while classifying the two failures of the Level 3 sweep that followed
the Round 3 slice; neither was a regression from that slice. The ratchet bar is untouched: `DOC_CITATION_BASELINE`
still reads 708 and its pinning case still asserts 708.

The sweep ran `php artisan test --compact` at `f6f393f` and `DocCitationParityTest` failed with `784 is equal to 708
or is less than 708`. Per `AGENTS.md` §9 the failure was attributed before anything was re-run, per file and per
target, and the rise was not in the corpus's prose. Two resolver gaps in `tools/doc_census.py` counted citations to
tracked, present files as dead:

1. A ref containing a slash was tried only as written and under `docs/`, never beside the citing file. So
   `DESIGN-CORPUS.md` §DESIGN.md inside `jev-inspect/CHANGELOG.md` counted dead while the tracked `DESIGN-CORPUS.md` §DESIGN.md
   sat next to it - Markdown's own relative-link rule, unimplemented.
2. A bare name was tried in three directories (`docs/`, `docs/research-scratch/`, beside the citing file), so the
   corpus's shorthand broke for every docs area added after those three were chosen. `AGENTS.md:54` telling a
   reader to open `code-style.md` counted dead, and so did `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md`, `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md`,
   `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md`, the `docs/scenarios/` guides, the `docs/audits/` rounds and the `screenshot-notes/` files -
   all tracked, all present. Gap 2 was already acknowledged once in the function's own docstring for
   `GOVERNANCE.md`; the same class had simply grown past the three directories.

**Evidence that this is a false positive and not a re-ruled record.** Every one of the 127 hits the two rules
remove names a tracked markdown file that exists at the natural relative path, and all 27 distinct bare names the
widened rule resolves match exactly one tracked file, so nothing resolved by accident. The genuinely absent targets
stay dead where they must: \`docs/research-scratch/DESIGN-CORPUS.md\` is still counted 61 times, RAW-FINDINGS.md,
SKILLS-GAPS.md, `docs/research-scratch/GOVERNANCE.md` and `docs/research-scratch/GOVERNANCE.md` all still count, because no tracked markdown
carries those names. Measured with the corrected resolver: 556 at `ee93b38` (the commit that set the bar, whose own
measurement therefore carried ~152 false positives), 642 at `f6f393f`, 657 in this worktree before this entry was
written. This entry's own lines name 8 absent targets as evidence, records the gate tolerates by design, so the
register now reads 665. On the pre-fix
resolver the same `f6f393f` tree reads 735. The gate was never over the bar for a real reason; the crossing commit
was not pinned, the per-commit sweep did not complete before this diagnosis made it moot.

**The fix.** Both rules in `dead_links()`: a slash-bearing ref is tried beside its citing file, and a bare name
resolves when a tracked markdown file of that name exists anywhere. `ponytail:` the bare-name rule keys on the
name, not the path, so a deleted docs/foo/README.md would read live via root README.md; upgrade path is to
apply the fallback only where the basename is unique in the tracked set.

**Proving commands.** `python tools/doc_census_selftest.py` -> exit 0, and the same against `git show
HEAD:tools/doc_census.py` copied to `tools/.doc_census_head.py` -> `AssertionError: a live bare-name citation counts
dead`, so the check fails when the resolver regresses rather than passing by not looking. `python
tools/doc_census.py` -> `dead markdown links: 665 (642 GONE, 23 UNTRACKED)`, and
`vendor/bin/pest tests/Feature/DocCitationParityTest.php` -> 2 passed, exit 0.

**What closure does not cover.** It does not lower or raise the 708 bar, and it does not make the remaining 636
GONE lines correct - most are dated provenance inside masters naming sources they absorbed, tolerated by the gate's
own header, and repointing them is still Task 5 of the `PROCESS-PLANS.md` section named PLAN-DOC-SYNC-2026-10-02. It does not resolve the
21 UNTRACKED lines, whose remedy is committing the masters they name (docs/Trainer-Desk-2.0-G-Prompts.md,
`docs/research-scratch/TRAINING-RUN-IMPORTS.md`), and those files are another session's in-flight work in this
shared worktree. It does not re-measure `AGENTS.md`'s §3 documentation map against the new resolver, and it leaves
`composer docs`' other sections (master line counts, inbound citation counts) exactly as they were.


**Erratum 2026-10-19 (Phase 8 documentation pass):** the status banner above reads FIXED IN TREE,
NOT LANDED, and that is now out of date. The resolver fix this entry describes landed in `c9fcc51`
(2026-10-12, "fix(docs): close the citation resolver's two false-positive classes"), which is in the
tree. The two false-positive classes are closed. What the entry leaves open is the UNTRACKED class it
names below - commit the target, or withdraw the pointer - and that class is counted by the gate by
design, not excluded: the gate compares the whole dead-citation count against the 708 baseline, and
GONE and UNTRACKED are two labels on the same total. The reconciliation of the three reported gate
counts is the ledger's Section 39.
### KI-99 The Legacy Lab builder's confirm dropped every recorded rank letter and grandparent detail on a routine save, and the write boundary could pair an empty grandparent's Spark list against the other grandparent's Sparks - FILED 2026-10-13 (remaining-screens UI audit fix pass, Slice 1.1), FIXED IN TREE, NOT LANDED

**Status: FIXED IN TREE, NOT LANDED.** Found by the remaining-screens UI audit (`docs/research-scratch/AUDIT-AND-VERIFICATION.md` §"remaining-screens-ui-audit-2026-10-13.md" finding F-E1) and fixed in the same pass. Held on **O-1** with the other unlanded fixes: master is unpushed, and register discipline closes an entry only when the fix is on `origin/master`.

Two defects, one column. The builder (`Legacy/Builder.vue`) was a narrower second copy of the wizard's ancestry editor: it never passed `rank_label` to `AncestryNode`, so a run whose `legacy_selection` carried a recorded letter rank printed "Rank not recorded" (`AncestryNode.vue:77`'s default), and its form re-posted only `legacy_id`, `rank`, `is_guest`, ancestor names and the parent's own Sparks. `StoreLegacySelectionRequest::payload()` maps every unposted key to null and `LegacyController::update()` replaces the `legacy_selection` column whole, so **confirming from this screen silently dropped `rank_letter`, `ancestors_rank_letters`, `ancestors_rank` and `ancestors_sparks`** - the same run rendered `Rank B+` from the wizard's step and `Rank not recorded` from the Lab, and a save erased what the second reading named. The wizard's own screen was not the source: it posts every key.

**The second defect is a data-corruption path, not a display one, and it predated the builder.** `payload()` paired the per-ancestor lists with `array_values()` over `validated()`'s output. Laravel assembles nested wildcard arrays leaf by leaf, and the probe (`StoreLegacySelectionRequest` run through `validateResolved()` with `ancestors_sparks = [[spark], []]`) returned `{"1":[],"0":[{...}]}`: the key-to-value mapping is correct but the iteration order is not, so `array_values()` re-indexed the empty list into ancestor A1's slot and stored grandparent A2's absence against A1's Sparks. Any writer posting one populated and one empty grandparent list - which is the wizard's own shape whenever a Trainer reads a Spark for one grandparent only - could store the pair misaligned. The letters and star counts went through the same `array_values()` pattern.

**The fix** (`ff7332c`; SHA corrected 2026-10-13, same day: that commit holds the fix's exact tree but was orphaned by the same shared-index race that mislabelled `44d956c`, and the fix's content stands in master's history through the peer repair commit `6717c7c`, all four blobs blob-identical): the builder declares, seeds and posts all four keys, passes `rank_label` through, and carries the wizard's per-ancestor rank and Spark editors (category-filtered targets, so the `assertTargetMatchesCategory` boundary check runs on this screen too); and `payload()` pairs all three per-ancestor lists **by key** instead of by iteration order, which covers the wizard and the `StartCareerRequest` re-run through `StoreDraftLegacyRequest` (both extend the one request).

**Proving commands.** `php artisan test --compact --filter="(LegacyLabPageTest|AncestorRankTest|GrandparentRanksTest)"` -> 25 passed (278 assertions), including a new full-shape round trip ("keeps the letter ranks and grandparent details a builder-shaped save carries") that fails on both the pre-fix builder payload and the pre-fix `array_values()` pairing; `php artisan test --compact tests/Feature/CareerLegacyDeckStepsTest.php tests/Feature/CareerInheritanceEventTest.php` -> 29 passed (600 assertions). `vendor/bin/pint --test --format agent` on the four paths: clean. `composer lore`: exit 0, no hit naming a changed file.

**What closure does not cover.** It does not restore anything: a `legacy_selection` column already narrowed by an earlier builder confirm lost its rank keys for good, and nothing in the tree or the backups distinguishes an erased record from a never-recorded one, so repair is out of scope here. It does not exhaust `validated()`'s ordering behaviour beyond the three lists this request pairs - any future wildcard-in-wildcard list paired positionally should go by key - and it does not re-run `tests/browser/legacy.spec.ts` (the builder's new ancestor editors are worded so the spec's pinned locators still resolve to the same controls, but the browser pass that proves it on a rendered page is owed to the slice's Level 2). It does not touch `LEGACY`-adjacent read surfaces that print the stored shape.

## KI-100 Twenty-two stored career objectives state a requirement this tool cannot read, and the display says so rather than guessing the client's words - FILED 2026-10-13 (trainee_goals slice 4, on the owner's ruling 4a), OPEN

**Status: OPEN.** 2026-11-18 register reconciliation: the index records closed-family TERMINAL (ruling 4a chose disclosure of the 22 rows over inference); this historical OPEN line is retained, not current status.  Found while building the ladder (`ADR-0026`, PRD FR-A-10), and disclosed on the surface
from the first commit: an unread row prints its race and its deadline and names its own requirement as
undecoded. The owner's ruling 4a chose that over an inference and asked for the register entry, on the
grounds that a gap disclosed only in a widget is a gap the repository does not track.

**The defect is a coverage gap in the source's codes, not a wrong number.** Two classes, measured on a seeded
scratch database from the committed body `database/seeders/data/ura-objectives.ead4bbfe.json`:

- **17 stored rows** are race objectives whose condition is `cond_type 1` (a placing is required) with
  `cond_value 2`. Across the whole document the same class is 31 rows, plus one at `cond_value 4`. Our
  captures attest three figures only - `1` → "Place 1st", `3` → "Place top 3", `5` → "Place top 5" - and
  the client form for a figure of 2 or 4 is nowhere in this repository.
- **5 stored rows** carry `cond_type 2` (Oguri Cap, Agnes Digital, Tamamo Cross, Smart Falcon,
  Matikanetannhauser), a condition kind no capture or guide line in the corpus explains; 10 such rows exist
  in the document, plus one at `cond_type 12`. `TraineeGoalType::Undecoded` is the row's state, and
  `TraineeGoal::requirementPhrase()` returns null for it.

**Why nothing was inferred.** `AGENTS.md` §5 ("Never invent a client string") and D-20 bind the display path.
"Place top 2" is the pattern's obvious next term, and the whole reason §5 exists is that this corpus has been
burned by plausible completions - the Unity Cup burst has two published names, the fan ladder has two
captured phrasings ("Earn 3000 fans" against a second-hand "Have at least 5000 fans"), and `va_en` was read as
a dub cast for a month. A wrong client string on 17 rows is worse than an opaque row, because the opaque row
tells the Trainer to go and read the screen.

**Proving commands.** `php artisan test --compact --filter=GametoraUraObjectivesParserTest` -> the case
"keeps an unread condition as a row rather than inventing what it asks for" pins 11 undecoded rows across the
document's 1,701 objectives and their condition types. On a seeded scratch file
(`DB_DATABASE=.scratch-uma/<session>/tgoals.sqlite php artisan migrate:fresh --seed`),
`select goal_type, required_placement, count(*) from trainee_goals where goal_type='Undecoded' or
(goal_type='Placement' and required_placement not in (1,3,5)) group by 1,2` -> 17 rows at placement 2 and 5
undecoded rows. Absence of a capture: `git grep -i -e "Place top 2" -e "Place 2nd" -e "Place top 4" -- docs`
-> no hits.

**What closure does not cover.** Closure needs either a `[Global]` client capture of one of these 22 objectives
- a goal banner reading the figure-2 form, which would settle the whole class by the same
Tier-B-needs-A-or-S rule that confirmed the other three - or a written owner ruling to print an inferred
string. It does not cover the *semantics* of `cond_type 2` either way: a capture of the sentence is not an
explanation of the condition, and a row whose kind is unread stays `Undecoded` even once its wording is known.
This entry files neither the "Place 1st" versus "Place top 1" variant nor the "Earn N fans" versus "Have at
least N fans" variant; both are wording conflicts inside a class already decoded and are recorded in
`SCREEN_SPEC.md` §7 by the documentation slice that this instruction excludes.

## KI-101 The browser harness serves `public/build` without a freshness check, so a Vue change that crashes on first render can pass the browser gate - FILED 2026-10-16 (scenario-field-metadata wiring close-out), OPEN

**Symptom.** `tests/browser/global-setup.ts` boots its server against whatever bundle `public/build`
currently holds and never compares it against the sources. A Vue change that lands after the last
`npm run build` is invisible to the whole browser suite: the specs exercise the old bundle and report
green (or report failures that read as product defects) while the changed code has never run in a browser.

**Evidence.** The cockpit-wt merge (`53e491a`, 2026-10-16 01:44) landed
`register('spirit_bursts', SpiritBurstsPanel)` in `resources/js/components/scenario/ScenarioPanel.vue`
against `spirit_bursts` — a widget key, not a panel flag — so the panel-shaped component received the
widget shape and its template read `props.scenario.alerts` off undefined. Every Unity Cup Cockpit render
crashed with `TypeError: Cannot read properties of undefined (reading 'alerts')`. The crash was invisible
to every session's browser gate until the scenario-field-metadata wiring pass (2026-10-16) rebuilt
`public/build`, whose first Cockpit walk produced the stack recorded in that pass's report, §8. Feature
tests could not see it: they assert payloads, not renders.

**Proving commands.** With the stale bundle in place and the registration present,
`PLAYWRIGHT_PORT=8141 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/<session>/browser-8141.sqlite npm run test:browser -- tests/browser/career-cockpit-forms.spec.ts -g "without a runtime error"`
passes against the old bundle and fails after a rebuild — the bundle, not the tree, decides the outcome.
`ls -la public/build/manifest.json` next to `git log -1 --format=%ci -- resources/js/` states the
staleness directly: a manifest older than the newest source file is the condition.

**Smallest fix.** Have `tests/browser/global-setup.ts` refuse to run when the bundle is stale rather than
rebuild unconditionally: compare `public/build/manifest.json`'s mtime against the newest mtime under
`resources/js/**`, and abort with a one-line message ("public/build is older than resources/js; run
npm run build") before any server boots. A rebuild inside the harness would serialise every concurrent
session behind one Vite build, which is the KI-70 hazard the nothing-that-writes rule exists for; a
`--fresh-build` opt-in flag is the second option and costs every session the build's wall time, while the
refusal costs only the session that actually needed the rebuild.

**Who it impacts.** Every session running the browser suite on this shared tree after any Vue change: the
gate reports the stale bundle's behaviour rather than the working tree's, and a first-render crash lands
silently.

**What closure does not cover.** Closure is the staleness check landing in `tests/browser/global-setup.ts`
(a protected path, so an owner-approved edit) and the first green post-check run of the cockpit specs. It
does not cover the KI-70 tension beyond what the refusal shape already answers, and it does not
retroactively gate any run made before the check lands — including every green browser line recorded
against a stale bundle in this file's earlier entries.

## KI-102 `.env.example` cannot be parsed by the repo's own dotenv reader and ships MySQL defaults into a SQLite-only project, so a fresh clone's first boot dies twice - FILED 2026-10-16 (close-out pass, on a prior pass's measurements), CLOSED 2026-11-10 (status pass)

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** status -> CLOSED (032b0c02 + c91458f4 ancestors of HEAD). slice 1.3 proof: the repo's own dotenv reader parses .env.example (Dotenv::createImmutable load exits 0); line 1 reads APP_NAME="Trainer Desk", the DB block is the SQLite pair with DB_DATABASE deliberately unset and the documented config fallback, and the Sail block survives as a comment per option (b). Both fix commits are ancestors of HEAD (git merge-base --is-ancestor exits 0 for each).


**Symptom.** A fresh clone follows the standard bring-up — copy `.env.example` to `.env`, then
`composer install` — and the install dies in `package:discover`, because the first artisan boot parses the
copied `.env` and the parse throws. A fresh worktree that gets past that dies again at
`migrate --seed`, on DNS resolution for a database host that does not exist.

**Cause.** Two independent defects in `.env.example`, a file nothing in this repository loads and every
fresh clone copies:

1. Line 1 is `APP_NAME=Trainer Desk` — an unquoted value containing a space. The repository's own dotenv
   parser (vlucas/phpdotenv, shipped in `vendor/`) rejects it.
2. Lines 25-30 declare `DB_CONNECTION=mysql`, `DB_HOST=mysql`, `DB_PORT=3306`, `DB_DATABASE=laravel`,
   `DB_PASSWORD=password` — a MySQL/Sail default set, in a project that is SQLite-only by contract
   (`AGENTS.md` §1) and whose own comment above the block ("Local fallback database (used when
   Docker/Sail is unavailable). Under Sail, DB_CONNECTION=mysql") states the relationship backwards.

**Evidence.** The parse failure reproduces in one line against the vendor copy of the parser, no app boot
needed: `php -r 'require "vendor/autoload.php"; Dotenv\Dotenv::createImmutable(getcwd(), ".env.example")->load();'`
→ `Dotenv\Exception\InvalidFileException: Failed to parse dotenv file. Encountered unexpected whitespace at [Trainer Desk].`
The DNS consequence was measured in a fresh worktree bring-up (a prior pass, recorded in this file's
session notes as `getaddrinfo for mysql`): `migrate --seed` under the copied defaults cannot resolve the
host named `mysql`. The file contents themselves are the config-level evidence for both halves.

**Fix options.** Three, in ascending scope: (a) quote the value — `APP_NAME="Trainer Desk"`; (b) replace
the MySQL default block with the SQLite triple this project actually runs
(`DB_CONNECTION=sqlite`, `DB_DATABASE=database/database.sqlite`, the rest removed), keeping any Sail note
as a comment; (c) split the file into `.env.example` (SQLite, parseable) and `.env.mysql.example` for
anyone who genuinely runs Sail. **Recommendation: (b) alone** — it fixes both the parse surface (nothing
to quote wrongly) and the DNS death, and (c) manufactures a second file for a deployment path
(`AGENTS.md` §12: no hosting, no public deploy) this repository does not have. Not implemented here; the
file is one owner edit and the choice of shape is the owner's.

**Who it impacts.** Every fresh clone, every fresh worktree, every CI bring-up — the first two commands
of the standard setup both die before any of this repository's own code runs.

**What closure does not cover.** Closure is the owner's chosen shape landing in `.env.example` and one
clean `cp .env.example .env && composer install` on a machine with no MySQL host. It does not cover the
Sail/MariaDB question for contributors who run one anyway (that is what option (c) would have named),
and it does not cover `.env.testing` or `phpunit.xml`, which are separate files with their own
agreements (`AGENTS.md` §18).


## KI-103 `SetupDraft::saved()` reaches six wizard pages and none of them declares the prop, so the saved half of the step bar is dead code and two written rules about it disagree - FILED 2026-10-16 (findings capture pass), OPEN

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** premise no longer holds at HEAD; entry -> STALE, SUPERSEDED BY THE DECLARED PROP. Every wizard page that binds `:saved="props.saved"` now declares `saved: number[]` in its own `defineProps` (measured: `grep -A10 'defineProps<{' resources/js/pages/Career/{ScenarioSelect,TraineeSelect,TraineeProfile,BuildTarget,LegacySelect,DeckSelect,Preflight}.vue` each carry `saved: number[]` beside the docblock `The steps that have data stored in the draft (SetupDraft::saved())`), so the dead-prop half of this entry is false at HEAD and the ruling-disagreement half is the only live question. The prop is live on all seven pages, not six: TraineeProfile binds and declares it too. No fix was needed here; the entry is left OPEN for its semantic question (which of `saved` or `visited` governs the step bar) but its "none of the six declares the prop" finding is withdrawn as stale, not fixed by this pass.


**Symptom.** The layout that draws the wizard's step bar declares an optional `saved` prop and ORs it
with `visited` when deciding whether a step reads as done. Six pages bind it, and not one of the six
declares it in its own `defineProps`, so under `<script setup>` typed props the read is `undefined` and
the `saved` disjunct can never be true. The marking still looks correct, because `visited` alone drives
it — which is exactly why nobody noticed: the feature is dead, not visibly broken. The disagreement is
the real finding, because two records describe opposite rules for the same pixels.

**Evidence.** The consumer declares and uses the prop: `resources/js/layouts/SetupLayout.vue:28` is
`defineProps<{ step: number; visited?: number[]; saved?: number[] }>()` and `:61` computes
`props.visited?.includes(n) === true || props.saved?.includes(n) === true`.

Six pages bind the read, and a declaration search across all of `resources/js` for `saved:` or `saved?:`
returns one hit in a page prop block and it is not any of these six (`SaveVeteran.vue:70`, an unrelated
`{ tags, notes }` shape):

```
resources/js/pages/Career/ScenarioSelect.vue:113   :saved="props.saved"
resources/js/pages/Career/TraineeSelect.vue:222    :saved="props.saved"
resources/js/pages/Career/BuildTarget.vue:302      :saved="props.saved"
resources/js/pages/Career/LegacySelect.vue:235     :saved="props.saved"
resources/js/pages/Career/DeckSelect.vue:229       :saved="props.saved"
resources/js/pages/Career/Preflight.vue:152        :saved="props.saved"
```

Step 1's own declaration block, immediately above its read, names four props and no fifth, and the
controller does send the value (`ScenarioSelectController.php:51`, `'saved' => SetupDraft::saved()`):

```ts
const props = defineProps<{
    scenarios: ScenarioCard[];
    visited: number[];
    selected: string | null;
    ruleset: { value: string | null; title: string };
}>();
```

`:visited="props.visited"` on the same line is declared and therefore live, which is what makes the
asymmetry the finding rather than a styling choice. And the two rules that disagree about what the
marking should mean are `SetupDraft::saved()`'s own docblock, "Only steps with actual saved data show
'done'" (slice 4.1), against the owner ruling of 2026-10-13 recorded in `SetupDraft::visited()`,
"'completed' means visited, not written to the draft". The dead prop means the ruling wins by accident
rather than by decision.

**Why no gate catches it.** `npm run typecheck` is `tsc --noEmit`, which does not type-check SFC
templates; it exited 0 in the worktree pass with this line present, and it would exit 0 either way. The
feature test asserts the payload (`saved` reaches the page) and the browser spec asserts rendered step
marking for *navigation*, not for the saved set, so neither end is covered. This is the same blind spot
KI-93 recorded for `tests/`, now demonstrated on a prop.

**Smallest fix.** The owner picks one of two, and both are one decision rather than six patches.
(a) Make the path live: add `saved: number[]` to each of the six pages' `defineProps`, six one-line
diffs, and then rule which of the two written semantics governs, because the `saved` disjunct would start
changing pixels that the 2026-10-13 ruling says are decided by `visited`. (b) Delete the dead path: drop
`saved` from `SetupLayout`'s props and its use at `:61`, drop the six bindings, and retire
`SetupDraft::saved()` plus the controllers' `saved` payload — the lazier fix, and the one that agrees
with the standing ruling, which the accident of the missing declaration currently enforces anyway. Take
(b) only after checking `saved()`'s other callers and the tests that pin it, which this pass did not
enumerate. Not applied here: all six files are wizard pages, `ScenarioSelect.vue` is peer-modified in the
shared tree, and the deselect patch still has to be rebased onto that same file.

**Proving command.** `npx vue-tsc --noEmit` on the tree (a tool this repo does not currently install —
adding it is a dependency decision, not a fix) would flag the undeclared read; until then,
`grep -c saved resources/js/pages/Career/ScenarioSelect.vue` returning `1` next to a
`SetupLayout` that declares a `saved` prop is the check.

## KI-104 The Cockpit nested two `Edit team state` disclosures under one label, so the team-editor browser cases hit a strict-mode collision; the fix is written but uncommitted - FILED 2026-10-16 (findings capture pass), FIXED IN TREE, NOT LANDED

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** fix LANDED, status line corrected. `git diff HEAD -- resources/js/components/career/UnityCupEditor.vue` is empty (no uncommitted fix remains), and the HEAD blob carries the fix this entry described: `<form>` is the component root and the comment above it states the disclosure belongs to the caller (the former inner `<details>`/`<summary>` pair is gone; HEAD retains two `<details` mentions, both in that comment). The fix landed through the UnityCupEditor commits that followed (the file's last commits are `005561c1` and `7c3907e2`, both ancestors of HEAD). This pass did not re-run `career-cockpit-forms.spec.ts` (a browser build is out of scope for a docs slice); the entry's "re-run after a build on a quiet tree" instruction stands for the next browser pass. The two strict-mode cases this entry named at :161 and :225 are the only outstanding half, and they belong to that browser pass, not to this register edit.


Measured 2026-10-16 05:18, from `cockpit-unity-cup-no-crash.png` and `git show HEAD:`.

**Status: fixed uncommitted, so still live at HEAD. [S2 P3 2026-11-17: index OPEN and this body agree — the fix is uncommitted, so the entry stays live at HEAD.] [S2 P6 2026-11-17: ADR-0027 still reads Status: Proposed, so the owner signature remains the open half; index OPEN agrees.]** `git show
HEAD:resources/js/components/career/UnityCupEditor.vue` carries `<details>` at 78, the summary text
`Edit team state` at 80 and the closing tag at 168; `Cockpit.vue:757-772` wraps the same component in its
own `<details data-region="team-state">` with the same summary. Two disclosures, one label, nested. The
05:03 screenshot shows it: an outer `▸ Edit team state` box containing an inner `▸ Edit team state` box.

The uncommitted diff (file mtime 05:11:29) deletes the inner `details`/`summary` pair, makes
`<form>` the component root and adds the comment at 78-82 explaining that the disclosure belongs to the
caller. That is the right fix and it is already written, so **no other pass should re-implement it**; the
outstanding risk is only that it stays uncommitted.

**Proving command.** `git diff HEAD -- resources/js/components/career/UnityCupEditor.vue` (6+/7−) and
`git show HEAD:resources/js/components/career/UnityCupEditor.vue | sed -n '78,80p;168p'`.

**What closure does not cover.** The two `career-cockpit-forms.spec.ts` strict-mode cases at 161 and 225 were
not re-run here: the fix is uncommitted, `public/build` is shared and stale-by-KI-101, and rebuilding it
while a peer works is barred by KI-70. A pass that lands this diff should re-run
`PLAYWRIGHT_PORT=<own port> PLAYWRIGHT_SCRATCH_DB=<own path> npm run test:browser --
tests/browser/career-cockpit-forms.spec.ts` after a build on a quiet tree, and `full-career-journey.spec.ts:144`
addresses the same label and belongs in that sweep.

## KI-105 — Workflow guardrails added: session-private artifacts, database readiness, safe staging, failure classification, pre-flight (W0-guardrails) — FILED 2026-10-15, OPEN

Status: OPEN

Proves with: AGENTS.md amended with the new subsection under §9 Testing and validation; tools/gate-preflight.php added (reads only, exits non-zero if >2000ms). Pre-flight probe returns 0 on quiet box and intended to exit non-zero under contention (KI-74). Amendment cites KI-60, KI-70, KI-73, KI-74, KI-75, KI-80, KI-84 explicitly.

Closure conditions (must all hold):
- AGENTS.md contains the guardrails subsection with the cited KIs.
- tools/gate-preflight.php exists, is executable/readable, reads only, and exits non-zero above documented threshold (quiet run exit 0 with ms quoted; contention run exit != 0).
- Owner decision on O-1: settle whether origin/master is closure bar, or name integration branch and redefine closure against it (not resolved by this slice).
- Owner decision on browser harness isolation: whether playwright.config.ts absorbs port/scratch DB defaults, or AGENTS.md states as convention (not resolved by this slice).

What closure does not cover: landing KI-98, KI-99; cross-surface domain defects (KI-82, KI-87, KI-91, KI-95); creating active-issues dashboard and register validator; changing playwright.config.ts; resolving O-1. This slice is documentation-and-tooling only.

## KI-106 `1e84b0c` deleted the root stubs and left the citation ratchet red at HEAD, with 270 dead citations and `AGENTS.md` §3 still naming the files - FILED 2026-10-17 (Phase 0 tree-ownership pass), OPEN

**Status: OPEN. Landed red, so every Level 3 run from `1e84b0c` forward carries it.**

**Symptom.** `DocCitationParityTest` holds dead markdown citations at or below the `DOC_CITATION_BASELINE`
of 708 (`tests/Feature/DocCitationParityTest.php:56`). `1e84b0c` ("docs(reorg): fold root stubs and spent
plans into the corpora") deleted `CONSTRAINTS.md` and `PLAN.md` and left every citation that routes through
those names pointing at nothing: `tools/doc_census.py` now reports **980** dead links, and the two most-cited
targets are the deleted files themselves (161 `CONSTRAINTS.md`, 56 `docs/research-scratch/DESIGN-CORPUS.md`,
48 `DESIGN.md`, 45 `PLAN.md`, 35 `docs/research-scratch/GOVERNANCE.md`, 29 `docs/research-scratch/GOVERNANCE.md`,
27 RAW-FINDINGS.md, 23 `docs/proposals/Our-Grand-Concert-plan.md`). The same commit left `AGENTS.md` §3's
documentation map describing `CONSTRAINTS.md` as "a pointer to `docs/research-scratch/GOVERNANCE.md`" and
`PLAN.md` as "a pointer to `docs/research-scratch/PROCESS-PLANS.md`" - rows for files that no longer exist,
in the file that tells an agent where the quality bar lives.

**Evidence.** Measured on `5bc7e0f`, working tree clean. The census's own top-target list is what attributes
it: the eight most-cited dead targets are precisely the names `1e84b0c` removed, and they account for 424
citations between them, against a ratchet overshoot of 272. The 980 reading was taken with `AGENTS.md`
restored to `HEAD` mid-pass, so the pass's own doc edits are not what moved it past the bar.

**Proving commands.**

```text
php artisan test --compact tests/Feature/DocCitationParityTest.php   # 1 failed: 980 vs 708
python tools/doc_census.py | grep -A9 "most-cited dead targets"
git show --stat 1e84b0c | grep -E "CONSTRAINTS|PLAN.md"              # 21 and 19 deletions
```

**Two other reds found in the same sweep, pre-existing and unrelated to each other** (recorded here so a
later pass does not re-attribute them to the current work): `DashboardTest.php:54` expects 3 `quickActions`
and `DashboardController::quickActions()` has returned 4 since `04bb402`; `CatalogRosterTreeTest.php:234`
pins the catalog route at 6 queries and the shell now costs 7. Both reproduce alone, so neither is
order-dependent. `vendor/bin/phpstan analyse` reports 3 findings, all in `CockpitController.php` lines that
no commit in this range authored (`MONTHS` unused at 120, two `nullsafe.neverNull` at 291) and the plan's
Phase 6.1 owns them. `vendor/bin/pint --test` flags 5 files, none of them in the `1e84b0c..5bc7e0f` set.

**Closure.** Repoint or withdraw the 270 citations, then re-measure and lower the baseline in the same
commit, with `AGENTS.md` §3's two rows corrected in the pass that does it. **What closure does not cover:**
the `DashboardTest` and `CatalogRosterTreeTest` assertions above, which are separate defects that only share
this entry's discovery pass; the PHPStan findings owned by Phase 6.1; the fence-integrity count the census
also reports (397 invalid closing fences across 13 files), which `tools/md_fence_check.py` owns.

### KI-101 Refresh case counts two navigations for one reload, and the test source cannot say whether the second is a real load - FILED 2026-10-19 (doc-only batch, Decision 2), OPEN, BLOCKED ON OWNER TRACE

**Status: OPEN, blocked on owner trace classification.** NFR-20 item 3 ("a refresh does not loop") is a required Phase 1 gate per the 2026-10-18 gating decision in `PRD.md` NFR-20, and its case is red: `tests/browser/navigation-determinism.spec.ts:75` ("refreshing a route renders it in a single navigation") expects exactly one main-frame `framenavigated` event across one `page.reload()` and received **2** (reproduced 2026-10-19, chromium, KI-69 scratch database, `npx playwright test tests/browser/navigation-determinism.spec.ts --grep "refreshing a route"` -> 1 failed). The counter is the ambiguity: Playwright fires `framenavigated` for full-document navigations **and** for same-document (history) address changes, so N = 2 is not classifiable from the test source alone. Two dispositions: (a) **test-side** — one full reload plus one same-document address change; the fix is to count `performance.getEntriesByType("navigation")` entries with `type` `navigate` or `reload` instead of `framenavigated`; or (b) **app-side** — the reload plus a second full navigation; the fix is to trace the redundant load. Route `/training-runs` is a direct GET (`routes/web.php:125`, no redirect) and the app shell carries no Inertia version-mismatch reload, so neither disposition is proven. A browser trace of one refresh that records each event's navigation type closes the ambiguity; the classification lands here and resolution follows (a) or (b).

**Two corrections to the dispatch text.** (1) The dispatch names the file `tests/browser/refresh-navigation.spec.ts`; no such file exists at HEAD or in history, and the case lives in `tests/browser/navigation-determinism.spec.ts`. (2) The other three cases in the same file (hover prefetch, interrupted prefetch, settled navigation) pass in the same run.

**What closure does not cover.** This entry records the state of a Phase 1 gate; it does not satisfy the gate. Decision 2 closes only when the trace classification lands.

### KI-102 NFR-20 item 5 (no page request triggers background work) has no test - FILED 2026-10-19 (doc-only batch, Decision 3), ACKNOWLEDGED GAP

**Status: ACKNOWLEDGED GAP.** The 2026-10-18 gating decision in `PRD.md` NFR-20 acknowledges items 5 and 6 as known gaps; this entry is the register half of that acknowledgement, so Decision 3's "documented in PRD" and Decision 10's "recorded in KNOWN-ISSUES.md with status" point at the same pair of facts. Item 5 — a page request must not trigger fetch, snapshot, parse, normalize, match, artwork mirroring, import, or other long-running background work — has no automated termination test. Fix path: a browser case that loads a route and asserts no background command is spawned and nothing is written. Deferred to the next test-touching dispatch.

### KI-103 NFR-20 item 6 (loading/error state termination) has no test - FILED 2026-10-19 (doc-only batch, Decision 3), ACKNOWLEDGED GAP

**Status: ACKNOWLEDGED GAP.** Same acknowledgement as KI-102. Item 6 — loading and error states terminate; a failed navigation clears its loading state — has no automated test for the failed-request case. The `navigation-determinism` cases cover prefetch stranding and settled-navigation state, not a request that fails. Fix path: a browser case that fails a held route and asserts the loading state clears and no stranded status text remains. Deferred to the next test-touching dispatch.

### KI-104 ADR-0027 is proposed, not accepted: turn/decision logging has no binding decision - FILED 2026-10-19 (doc-only batch, Decision 6), PROPOSED

**Status: PROPOSED, not accepted.** Decision 6 filed `docs/adr/0027-turn-and-decision-logging.md`; a proposed ADR is not binding. The ADR is code-only: it describes the turn/decision logging design and its implementation is deferred. Closure: owner acceptance flips the ADR's status, and this entry then records the acceptance commit.


### KI-107 Peer CLAUDE.md carries two dead references to files that do not exist - FILED 2026-10-20 (Phase 8.8 close-out), OPEN, PEER-OWNED

**Status: OPEN, peer-owned.** 2026-11-18 register reconciliation: the index records closed-family CLOSED (the two dead CLAUDE.md references are gone); this historical peer-owned OPEN line is retained, not current status.  `CLAUDE.md` line 12 cites CONSTRAINTS.md inside backticks, and line 248
cites CLAUDE.local.md inside backticks. Neither target exists: neither file is on disk, and neither is
tracked by git. CONSTRAINTS.md was folded into `docs/research-scratch/GOVERNANCE.md` in `1e84b0c`, and
CLAUDE.local.md is a user-level file this repository has never had.

**Proving command.** `grep -n CONSTRAINTS CLAUDE.md` reports lines 10, 12, 21 and 248. Only lines 12
and 248 are backticked paths, and so the only two the citation census counts. Lines 10 and 21 name
CONSTRAINTS.md as a section title inside a quoted string, not as a path, so the census does not count
them.

**Fix.** The peer resolves both the next time they touch `CLAUDE.md`: repoint the line 12 citation to
`docs/research-scratch/GOVERNANCE.md`, which is where the quality bar now lives, and drop or reword the
line 248 sentence, which is an instruction not to create the file. Phase 8 did not fix either, because
`CLAUDE.md` is peer-dirty and outside the batch's scope.

**What closure does not cover.** This entry records two dead citations in a file this batch did not
touch. It does not move the citation ratchet, which is Task 5 of the documentation-sync plan, and it is
not the cause of any gate failure: the count sits under the baseline for other reasons.

**Correction (2026-10-20, after the peer's commit `fbaa288`):** this entry was filed against the peer's
uncommitted rewrite of `CLAUDE.md`, and that rewrite landed after it was filed. Two facts in it are now
stale. The second residual moved from line 248 to line 247, and `CLAUDE.md` is no longer dirty in the
working tree, because the rewrite is now committed. Both residuals survive that rewrite: the census
reports GONE CLAUDE.md:12 -> CONSTRAINTS.md and GONE CLAUDE.md:247 -> CLAUDE.local.md. The entry stays
OPEN and the fix is still owed by the peer, who owns the file. The dispatch ledger's Section 41 carries
the pre-rewrite line number.

### KI-108 `docs/research-scratch/SLICE-RECORDS.md` section `## execution-ledger-2026-10-17.md` contains NUL bytes in the working tree - FILED 2026-10-20 (citation-fix batch close-out), OPEN, PEER-OWNED

**Status: OPEN, peer-owned. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** `docs/research-scratch/SLICE-RECORDS.md` section `## execution-ledger-2026-10-17.md` carries approximately 6571
NUL bytes in the working tree. All committed versions (HEAD, bd9e2e5, 4db04fd) are clean UTF-8; the NULs
exist only in the peer's uncommitted edits (git status: ` M`).

**Origin:** peer session's in-flight work. Not introduced by `bd9e2e5` — that commit is clean at its own
tree. The file was first written by `bd9e2e5` ("docs(ledger): land 3.7; record primitive-contract
findings", 89 insertions) and is tracked.

**Gate impact:** `doc_census.py` reads the ledger with `errors="replace"`, so NULs are silently replaced —
the file contributes to the census count but its NUL content is not visible to either gate. `lore.php`
uses `git grep`, which treats the file as text and can read it, but NUL-containing lines may not match
grep patterns as expected.

**Fix:** peer re-encodes as UTF-8 without BOM and commits. No agent action while the file is peer-dirty.

**Ref:** Prior dispatch Step 5; current dispatch Step 1g.

**Correction (2026-10-20, Phase 8.8 residual close-out):** two facts in this entry are wrong as filed, and
both are load-bearing.

First, the committed versions are not clean UTF-8. The blob at HEAD is UTF-16LE with a byte order mark - the
first bytes are FF FE 23 00 20 00 45 00 - 528,880 bytes carrying 270,501 NUL bytes. The same is true of
4db04fd, 33d0017, f278cd6, 6b625ed and every earlier commit, back to a1db210, which is the first commit that
touched this path. The encoding is not one commit's accident; it has been the file's stored form since the
file was created.

Second, the first commit to write this path is a1db210, not bd9e2e5.

The consequence is larger than the entry states. tools/doc_census.py reads the file with encoding="utf-8" and
errors="replace", so in a clean checkout the UTF-16LE ledger yields no readable citation at all: the census
sees 0 of the 48 distinct backticked .md references it actually carries, and 7 of those 48 are dead -
code-style.md, eloquent.md, frontend-fidelity-2026-10-13.md,
`docs/research-scratch/PROCESS-PLANS.md` section `## implementation-backlog-2026-10-17.md`,
testing-standards.md, ui-ux-application-context-brief.md, and the
.scratch-uma/dispatch-2026-10-17/implementation-backlog.md that the peer's own working-tree edit already
unbackticks. The gate therefore reports a count that is a lower bound in a second, independent way, and the
peer's planned re-encode will expose those 7 the moment it lands, raising the count by about 7 against a 708
bar.

The fix is unchanged: the peer re-encodes as UTF-8 without a BOM and commits. Repointing those 7 before the
re-encode is cheaper than after it.

**Correction (2026-10-20, later the same day, Phase 8.8 residual close-out):** the correction filed above is
wrong on its measurements, and is withdrawn on those points. It was written from a PowerShell redirection,
which in Windows PowerShell 5.1 transcodes to UTF-16LE and writes a byte order mark; the "UTF-16LE with
BOM", "528,880 bytes" and "270,501 NUL bytes" were artifacts of that redirection, not properties of the file.
Re-measured byte-exactly through git cat-file, the blob at HEAD is 263,999 bytes, starts 23 20 45 78,
carries no byte order mark, and holds 6,571 NUL bytes.

The NULs are real, and they are committed. They enter at ac9b257 ("docs(ledger): close decision 1 and 3.2/3.3,
record Step 0 audits"), which is an ancestor of origin/master and therefore already pushed, and they are
present in every commit since, including every commit of this batch. They are absent from a1db210, which is
the first commit to write this path - the one point the correction above got right, and the reason this
entry's own "first written by bd9e2e5" is also wrong.

The census consequence is the opposite of what the correction above claims. tools/doc_census.py reads the file
with encoding utf-8 and errors replace, and a NUL is a valid codepoint, so the file decodes and the census
sees 47 of the 47 distinct backticked .md references the ledger carries. Six of them are dead -
code-style.md, eloquent.md, frontend-fidelity-2026-10-13.md,
`docs/research-scratch/PROCESS-PLANS.md` section `## implementation-backlog-2026-10-17.md`,
testing-standards.md and ui-ux-application-context-brief.md - and all six are counted. The gate is not
under-reporting on this file, and the count is not a lower bound because of the encoding. A byte-exact scan
of all 167 tracked .md files at HEAD finds no byte order mark in any of them and NUL bytes in this one file
only, so the exposure is contained to the ledger.

What the corruption does cost is the file's own integrity: it is not clean UTF-8, tools/lore.php reads with
git grep and can be unreliable over embedded NULs, and any tool that rewrites the file risks dropping or
duplicating content. The fix is a re-encode commit. No agent has made one, and the file is peer-dirty.

One further correction to the record. In this repository the author and committer identity is the configured
IzzatFirdaus <extremerazr@gmail.com> for every commit, this agent's and every other session's, so the commit
metadata carries no attribution signal at all. Attribution has to come from the session transcript, never
from the commit metadata.
### KI-109 `analysis_output.txt` and `base_veteran.vue` are UTF-16LE with BOM and NUL - FILED 2026-10-20 (citation-fix batch close-out), OPEN, OWNER DECISION REQUIRED

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.4b):** confirmed that neither file is tracked at current HEAD; disposition unchanged (owner); no action taken here beyond recording it. `git ls-files --error-unmatch analysis_output.txt base_veteran.vue` fails for both, and `git log --all --oneline -- analysis_output.txt base_veteran.vue` names `5d88a88c` ("fix(skills): Gate 1 - release_status fix for 7 JapanOnly skills + reconciliation record", 2026-10-20) as the deleting commit (its stat shows `base_veteran.vue` going to 0 bytes and the `analysis_output.txt` path leaving the tree). The entry's "OPEN, OWNER DECISION REQUIRED" stands as history: the `git rm` review question is now moot because the owner's own Gate 1 commit removed both; if either name reappears it re-enters through a new change, not through this register entry. No file was modified.


**Status: OPEN. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** Both files are UTF-16LE with byte order mark (first bytes `FF FE`) and contain NUL
bytes. git treats both as binary: `git diff --stat` and `git grep` return no matches for either.

**Gate impact:** `lore.php` uses `git grep`, so both files are silently skipped. `doc_census.py` only
scans `.md`, so neither is read by the census. Neither file is a citation target today; the impact is
future — any citation that points into either file will be counted as a dead link because git cannot
see the content.

**Fix path:** (i) if the files are diagnostic output with no ongoing value: `git rm --cached` + add to
`.gitignore`; (ii) if they are real source: re-encode as UTF-8 and check them in; (iii) if unknown
origin: hold until owner identifies. Recommended: (i) — both names suggest transient analysis artifacts.

**Ref:** Prior dispatch Step 4; current dispatch Step 1e and 1f.

**Correction (2026-10-20, dated erratum, append-only):** the "owner or orphaned"
question is resolved per file. `analysis_output.txt` (276 bytes, first bytes
`FF FE 54 00`, 137 NULs) was added by `098abab` — the agent-lineage D-268
re-home — so it is a **tracked agent artifact**, not scratch; the entry's
recommendation to `git rm --cached` it is wrong. `base_veteran.vue` (43,302
bytes, first bytes `FF FE 3C 00`, 21,646 NULs) was added by `b30906a` (the
peer's cockpit cutover), so it is peer-owned; disposition is the peer's call.
Neither file is currently read by either gate — the risk is future, when a
citation resolves into either file. No `git rm --cached` without owner review.
See §42 in `docs/research-scratch/SLICE-RECORDS.md` section `## execution-ledger-2026-10-17.md` for byte-exact
evidence.

### KI-110 `doc_census.py` reads working tree, not committed ref - FILED 2026-10-20 (citation-fix batch close-out), ACCEPTED LIMITATION

**Status: ACCEPTED LIMITATION (documented).** `doc_census.py` reads files from disk, not from git. Its
count includes uncommitted edits (peer sessions' in-flight changes) and any file present on disk but
not yet `git add`ed. Different working trees at the same HEAD produce different counts.

**Gate relationship:** the Pest gate (`DocCitationParity`) reads the same census. The gate is
authoritative only when the working tree equals the committed tree (i.e. no peer-dirty state). The
current count of 648 measures a working tree where the ledger is NUL-corrupted by peer edits — neither
this number nor the prior dispatch's 657 reflects a clean committed state.

**Documented at:** `AGENTS.md` line 190 (tools/ inventory), `README.md` lines 192-198
("The census count is host-local; the gate number is the committed one.").

**Fix path (future code dispatch):** read from a git ref instead of disk. Deferred — code change, out of
doc scope.

### KI-111 Markdown closing fences carry info strings, so blocks that should end do not and the prose after them renders as code - FILED 2026-10-20 (fence-class close-out), OPEN

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.5):** fixed at HEAD. Measured with a fence state machine over the two named files plus the third instance found by the same sweep: `docs/UMAMUSUME_REFERENCE.md` carried closers with the `text` info string at lines 137, 2905 and 2913 (pairs opened at 130, 2899 and 2907), and `docs/imports/Umamusume_Progress_Tracker_Runs.md:2392` opened a `text` block that never closed, so the run-17 transcript and the provenance notes rendered as one code block. The runbook's named `PROCESS-PLANS.md:576`/`:921` sites were re-measured first and are NOT fences at current line numbers (a table row and a blank line; the fence checker reports no unbalanced block in that file), so they were left alone. Edits are the mechanical swap the KI describes: the three mis-tagged closers became bare ``` and the unclosed 2392 block gained its ``` closer before the `## Provenance notes` heading. `python tools/md_fence_check.py` reads `0 invalid closing fence(s) in 209 file(s)`; a state-machine scan reports every fence in both files balanced; `php tools/lore.php` delta is 0 (583 docs hits before and after).


**Status: OPEN, reduced to two files. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** A closing fence must be bare. CommonMark 0.31 section 4.5 says the
line that ends a block is the run of backticks and nothing else, so a fence carrying an info string is
always an opening. Where one sat where a closer belonged, the block never closed, and every line after it
rendered as code until the next bare fence. The reader saw something the file did not say.

**Proving command.** `python tools/md_fence_check.py` -> `6 invalid closing fence(s) in 167 file(s)`, exit 1.
167 is the number of tracked markdown files scanned. 22 of them carried findings before this pass; 2 still
do. The exit code counts invalid closers only: an unclosed fence is reported for the reader but is not a
failure, because a block running to the end of a file is legal CommonMark.

**What was fixed.** 20 files were brought to zero findings, all by the same mechanical change: the info
string was removed from each mis-tagged closing fence and the fence left bare. No other line changed, no
content was deleted or merged, and no line was re-wrapped. The counts were CATALOG-ROSTER-WORKSTREAM.md 129,
SLICE-RECORDS.md 85, DESIGN-CORPUS.md 79, design-2.0.md 61, PROCESS-PLANS.md 57, UX-DELIVERABLES.md 49,
PLANS-AND-BRIEFS.md 23, screen-spec-2.0.md 17, AUDIT-AND-VERIFICATION.md 13, SKILLS-MECHANICS.md 12,
RACE-AND-SLICE-RESEARCH.md 11, REFERENCE-GUIDE-BUILD-CHAIN.md 6, ARCHITECTURE.md 4, GOVERNANCE.md 4,
CHARACTERS-SOURCE.md 3, SKILL_AUTOMATION.md 2, DESIGN-AND-MECHANICS-REQUESTS.md 2, README.md 1,
REORGANIZATION_PLAN.md 1, Rice_Shower_Unity-Cup.md 1.

**What is left.** `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` holds 6 invalid closers and 4 unclosed
blocks. `docs/UMAMUSUME_REFERENCE.md` holds 6 unclosed blocks and no invalid closer. Both carry another
session's uncommitted work, so neither was touched. Both are reachable by the same mechanical rule: 3
closers in `UMAMUSUME_REFERENCE.md` (lines 133, 2683, 2691) and 2 in `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` (lines
576, 921) were simulated against the real checker, and each reaches zero findings with no other change.

**Fix path (future doc dispatch, once the peer work in those two files is landed).** Strip the info string
from each closing fence and leave the fence bare. The class is entirely mechanical: no file needed a closer
added, and no tagged line turned out to be an opener rather than a closer. Re-run the checker on the file
until it reports zero findings for it, then tree-wide until it exits 0.

### KI-112 The skill detail shipped `ADR-0011` on screen, so the copy gate that reads every template for a repository identifier was red at HEAD - FILED 2026-10-22 (copy-gate close-out), CLOSED 2026-10-22

**Status: CLOSED** by `6ca8d9a` ("fix(skills): keep the ADR citation out of the skill detail copy").

**Proving command.** Before: `php artisan test --compact --filter="UiHygiene"` -> 1 failed, 53 passed (597
assertions), with `resources/js/pages/Skills/Show.vue:118` and `:160` reported as "carries an ADR citation".
The file is at HEAD state, so the failure belongs to a committed change and not to a peer edit. After:
the same filter -> 4 passed (4 assertions), exit 0. `php artisan test --compact --filter="Skill"` -> 134
passed (2474 assertions), exit 0. `npm run typecheck` exits 0. `npm run lint:ui` -> `ui-lint: clean`.
`npm run build` -> exit 0, 1072 modules transformed. The browser proof, on a session-private pair
(`PLAYWRIGHT_PORT=8163 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/ui-hygiene-fix/browser-8163.sqlite`):
`npx playwright test tests/browser/skills.spec.ts` -> 10 passed (1.7m), including the two cases whose
assertions changed.

**How it happened.** `aaf2fe69` (2026-10-18, "chore(copy): remove the eight residual developer identifiers")
removed `ADR-0011` and `G-SK-20` from this page's shipped copy on purpose, and the gate
`tests/Feature/UiHygieneTest.php` was already in force. `c61ef815` (2026-10-20) put `(ADR-0011)` back into
the disclosure summary and the absence paragraph, and its own message says why: `skills.spec.ts` asserted
the citation was on screen and neither mechanics branch had named it since the drop. So the browser spec and
the copy gate were made to disagree, and the browser spec won by two days. The two cannot both hold: the
guard reads every `.vue` template for `/\bADR-\d+/` and `AGENTS.md` §5 says a repository identifier never
reaches a Trainer.

**The repair.** The ruling's substance rides on the summary in words a Trainer can read, so the fact is
still on the summary and not only inside the fold, which is what the browser spec was written to hold; the
citation moved to the template comment, where the guard's own docblock says a maintainer trace belongs. The
three spec assertions were re-pointed at the substance rather than deleted, and both cases still require the
absence to be stated on the summary.

**What closure does not cover.** Three things. First, the spec's comment said "both mechanics branches", but
only the branch that has conditions is exercised: the `v-else` absence paragraph has no browser case, and
this entry did not add one, so that branch is covered by the guard alone. Second, `AGENTS.md` §5 also says
"No em dashes in shipped copy", and 47 `.vue` files under `resources/js` carry one, this summary's own
`Raw engine data — the source's own expressions` among them; the only gate for that rule reads `.blade.php`
files, which the Vue port retired, so nothing enforces it. This closure did not touch the em dash, because
the tree-wide divergence is a separate decision and not a defect this entry owns. Third, `G-SK-20` is the
identifier the guard's goal pattern does not match (`/\bG-\d+\b/` does not match `G-SK-20`), so a future
copy pass could reintroduce it and the gate would stay green.

**Correction (2026-10-22, anti-slop audit pass; the text above is left as filed, except that the quotation in
the second item now reads the em dash the source actually carried).** The second item under "What closure
does not cover" is wrong on all three of its claims, and one of them was load-bearing.

First, the count. "47 `.vue` files under `resources/js` carry one" counted an em dash anywhere in a `.vue`
file, comments and script blocks included, which is not what the rule governs. The rule governs rendered
copy. Measured against the rendered copy only, two lines in two files carried a dash: this page's summary
and `Database/Scenarios.vue:142`.

Second, "the only gate for that rule reads `.blade.php` files, which the Vue port retired, so nothing
enforces it" is wrong. `tests/Feature/RenderedCopyHygieneTest.php` reads both trees
(`shippedCopySources()`, `resources/views` and `resources/js`), strips the comment forms a view can hide
prose in, and fails on any em or en dash that would reach a Trainer. The rule was enforced. The gate was
red: the full suite on 2026-10-22 read 1 failed, 1948 passed, and the failure was this one, on both lines
named above.

Third, "This closure did not touch the em dash" was true of `6ca8d9a` and is no longer true of the tree.
The audit pass that corrected this entry also fixed both lines, in `KI-113`, and the gate now reads green.
The deferral was a misreading of the gate, not a decision to defer: the sweep was two lines, not a
tree-wide divergence.

**KI-113** carries the dash defect itself, with the two root causes and the closure.

### KI-113 The R-02 em dash gate was red at HEAD on two rendered lines, so the copy rule the owner ruled on in 2026-09-28 was not enforced for two days - FILED 2026-10-22 (anti-slop audit pass), CLOSED 2026-10-22

**Status: CLOSED** by `fafd613` ("fix(copy): remove the em dash from the two rendered lines R-02 bans").

**Proving command.** Before: `php artisan test --compact` -> 1 failed, 1948 passed (31769 assertions) in
511.46s, the failure being `RenderedCopyHygieneTest.php:202` with
`resources/js/pages/Database/Scenarios.vue` at line 142 and `resources/js/pages/Skills/Show.vue` at line
108. The two lines are the whole finding: the gate strips the comment forms a view can hide prose in and
reports the files that still carry a dash in rendered copy. After the fix:
`php artisan test --compact --filter="RenderedCopyHygiene|UiHygiene"` -> 12 passed (42 assertions), exit 0.
The full suite, after the whole audit pass landed: `php artisan test --compact` -> **1949 passed (31769
assertions)**, exit 0, 683.00s.
`npm run typecheck` exit 0. `npm run lint:ui` -> `ui-lint: clean`. `npm run build` -> exit 0. The browser
proof, on a session-private pair (`PLAYWRIGHT_PORT=8163 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/antislop-audit/browser-8163.sqlite`):
`npx playwright test tests/browser/skills.spec.ts tests/browser/database.spec.ts` -> 36 passed (2.3m),
including the scenario matrix case whose assertion changed.

**How it happened.** Two separate commits, and neither was the copy pass that introduced the rule.
`c61ef815` (2026-10-20) wrote the skill detail's disclosure summary as
`Raw engine data — the source's own expressions and codes, not client labels`, and its own message shows
the dash was in the string from the first version of that line. `41a1ff2e` (2026-10-20) added the panel
state column to `Database/Scenarios.vue` with a tick for "on" and a dash for "off", each with the word
beside it for a screen reader. The gate was in force throughout (`RenderedCopyHygieneTest` reads
`resources/views` and `resources/js` and has since the Inertia port), so the tree was red from the moment
the first dash landed and nobody ran the suite.

**The repair.** The summary reads with a colon. The panel state cell prints the word and drops the glyph
pair: a tick beside the word was decoration, the dash is banned, and the word alone is the state, which is
the pattern `StatusBadge` already uses. The browser case now asserts the word is **visible** where it
asserted the word was **attached** and the glyph was a tick or a dash, so the case is stronger than the one
it replaces.

**What closure does not cover.** Three things. First, the em dash in the two lines was the whole rendered
copy finding, but the rule is wider than the gate: the gate reads `.blade.php` and `.vue` under
`resources/views` and `resources/js`, and the shipped vocabulary in `lang/en/uma.php` and any string a
controller hands to a view is outside it, so a dash there would not be caught. Second, the gate reports the
files and the lines, not the class of the dash, so a dash that is a glyph rather than prose is caught the
same way as one in a sentence; this entry removed both because the rule has no exemption for glyphs, and a
future case may need one, which is a ruling for the owner rather than a defect to file. Third, the two
defects in this pair of entries shared a shape, and the shape is not closed: a browser case can assert a
thing that a copy gate forbids, and nothing in the tree resolves the conflict automatically. `skills.spec.ts`
asserted an `ADR-0011` citation on screen against the identifier gate (KI-112) and `database.spec.ts`
asserted a tick-or-dash glyph against the dash gate (here). Both were resolved by re-pointing the browser
case at the substance, and both needed a person to notice.

### KI-114 Two browser files still drive the deck picker the wizard used to have, so eleven cases are red against a picker that no longer exists - FILED 2026-10-22 (anti-slop audit pass)

**Status: CLOSED (2026-11-18).** Refuted by measurement, not repaired as filed. Both files are green at a session-private harness (32 passed: 13 in `support-deck.spec.ts`, 19 in `career-legacy-deck-steps.spec.ts`), and every selector the specs drive resolves to a live site — the entry's premise that the picker no longer exists is wrong, because the earlier static read searched `Career/DeckSelect.vue` and `CardPicker.vue` rather than the `Support/Builder.vue` surface these specs actually navigate to. Three genuine stale spec premises were found and repaired in the same pass; the historical text below is kept as the record of what was filed.

**Symptom, observed.** `npx playwright test tests/browser/career-legacy-deck-steps.spec.ts
tests/browser/support-deck.spec.ts` on a session-private pair (`PLAYWRIGHT_PORT=8172
PLAYWRIGHT_SCRATCH_DB=.scratch-uma/antislop-audit/browser-8172.sqlite`) -> **10 passed, 11 failed** in 20.8
minutes. The eleven, by cause:

1. `career-legacy-deck-steps.spec.ts:212` reads `getByText(/Grandparent A1:\s*Daiwa Scarlet\s*Rank UG/)` on
   `/career/setup/preflight`. The page renders no ancestor summary any more: the `ancestors` prop is still
   declared at `pages/Career/Preflight.vue:70` and nothing in the template reads it, and the words
   "Grandparent" are gone from the frontend.
2. `career-legacy-deck-steps.spec.ts:229` and `support-deck.spec.ts:56` read the slot's absence as
   `Not equipped`. The slot now prints `Empty.` (`components/support/SupportSlot.vue:115`).
3. `career-legacy-deck-steps.spec.ts:267` and `:343` and `support-deck.spec.ts:113`, `:148`, `:250` drive the
   picker through controls that are gone: `#deck-pick` (a `<select>`), `getByRole('button', { name: /^Equip to
   Slot N/ })`, `Equip owned to Slot 1`, `The picker writes to Slot 1.`, `Deck saved.`, `select[name="rarity"]`,
   `select[name="type"]`, `select[name="query"]`, and `#deck-picker-results > li`. The picker is now a
   `<dialog>` (`components/support/CardPicker.vue`) listing cards, each with an `Equip` button, filtered by a
   type select and a name input; the slot's own button is `Choose a card in Slot N` when the slot is empty and
   `Replace the card in Slot N` when it is not.
4. `career-legacy-deck-steps.spec.ts:306` and `:327` and `support-deck.spec.ts:91` size and reflow the same
   controls, so they fail on the same absent elements.

**Cause, measured.** `5f2bfde4` (2026-10-19, "feat(wizard): step 5 uses per-slot pickers and segmented
ownership") replaced the picker's `<select>` with the per-slot dialog and renamed the slot's empty state and
button labels. `6717c7c8` (2026-10-13, "feat(cockpit): anchor sections on-page nav") is the commit that
carries the preflight page's ancestor summary. Neither commit updated the two browser files, and neither landed
a register entry, so the red was invisible: no gate reads these files, and the full PHP suite cannot see a
browser case.

**What was fixed here, and what was not.** The product defect underneath the first six step-4 cases was fixed
and is recorded as `9eb7bb6`: `bbc1814f` had removed the "No Sparks recorded." paragraph and the Spark chance
disclosure from `components/legacy/AncestryNode.vue` while leaving the prop, the import, the comment and the
compare surface in place, and the six step-4 cases are green on the current tree. One assertion in the file was
re-pointed at the shipped copy (the absent name is scoped by its own `title` now, because the pick control's
"Not chosen" option carries the same words). What is left is the picker migration itself.

**What this entry does not do.** It does not migrate the two files, and the reason is that the migration is a
rewrite of the interaction model rather than a string swap: nine distinct controls the cases drive are gone and
their replacements live in a dialog, so every case that touches the picker has to be re-written and re-proved,
and the file's seven failing cases each burn a 180-second timeout while they fail. Half-migrating would leave a
file that is red in a new way and reads as if the screen had changed again, which is a worse signal than a red
file with a filed reason. The peer that built the picker owns that migration.

**How to close it.** For each failing case, the new path is: click the slot's `Choose a card in Slot N`
button, read the card list inside the dialog, click the row's `Equip` button, and then assert the slot's own
text. The filters move to `#deck-filter-type` and `#deck-filter-search`, the results list is the dialog's
`ul[role="list"]` (it has no id, so a locator needs one that does not assume one), and the empty-filter message
is `No support card matches that filter.` The `ownership` absence's `title` is `No ownership been recorded for
slot yet.`. The preflight case needs the ancestor summary's new home, or a ruling that the preflight does not
carry one.

**What closure does not cover.** The two files are the browser gate for the deck picker, and until they are
migrated that gate does not exist: eleven cases have been red since 2026-10-19 without an entry, which is the
process gap `AGENTS.md` §9's failure-classification rule names. The `No Sparks recorded.` paragraph this entry
restores was removed with the same class of accident, and nothing in the tree would have noticed its absence
except a browser case; a static gate that reads the shipped copy for a cell the screen is supposed to carry
would have caught it, and no such gate exists.

**2026-11-18 — measured re-verdict: the premise is refuted for one file and the survivor is a different,
narrower defect.** Ran both named files on the current tree at `HEAD 816e923e`, fresh build, session-private
pair (`PLAYWRIGHT_PORT=8462`, scratch DB under `.scratch-uma/audit-2026-11-18/`):
`support-deck.spec.ts` **12/12 passed** and `career-legacy-deck-steps.spec.ts` **19/20** — 31 of the 32
cases green, not "eleven red". `#deck-picker-results` is not a retired control: the run-scoped
`resources/js/pages/Support/Builder.vue:497` renders that id and its `name="type|rarity|status|query"`
filters at `:437-455`, so the cases driving it are testing a live surface. The one red case
(`career-legacy-deck-steps.spec.ts:387`, the spark-refusal sentence) fails for a different mechanism:
`282e5437` (2026-11-12, one day after this spec's last touch at `a58e4942`) made `BaseSelect` re-emit
`change`, so the editor's `@change="spark.target = ''"` now clears the stale target the case engineers, the
validator's `assertTargetMatchesCategory` returns early on the empty target, and the error node never
renders. The remaining work is one spec case re-pointed at the component's current emit contract (or
asserting the reset directly), not a 21-case interaction-model rewrite. The index row should read narrowed
to that single case; left to the register's next status pass because the file is shared and this pass only
appends.
### KI-115 Per-run aptitude letters are not stored, and that is correct (Group A / A-0.2) - FILED 2026-10-24 (Group A + B audit pass)

**Status: CLOSED - does not reproduce.** The aptitudes are catalog facts, not run facts.

**Current state.** Aptitude grades live on the `umamusume` catalog table (migration `2026_09_27_090000_add_aptitude_grades_to_umamusume_table.php`); `TrainingRun` carries no aptitude columns (`app/Models/TrainingRun.php`). Walk-1 finding D8 already verified the catalog letters are authoritative and the frame that disagreed was wrong (`docs/audits/rice-shower-unity-cup-ux-walk-resolutions.md:44,156`). Ruling A-0.2 (2026-10-24): catalog-only, no per-run storage.

**What this does not cover.** A post-inheritance aptitude drift carried by a Spark is not representable on a run; if that is ever wanted it is a new column set and an ADR, not a display gap.

**2026-10-25 — schema statement corrected.** The aptitudes column lives on `character_cards`, not `umamusume`. Alternate-costume cards carry per-card aptitudes that differ from the debut form (UMAMUSUME_REFERENCE.md §3.2, §3.3). The KI's conclusion — that no per-run aptitude storage is needed — is unchanged, because the catalog grain is per card and the picker already reads the card. Only the migration name and table cited in the KI were wrong.

---

### KI-116 The run's reached per-card effect values are unrecorded (Group A / A-0.4) - FILED 2026-10-24 (Group A + B audit pass)

**Status: CLOSED (2026-11-18) — the missing half landed.** `SupportCardEffects::forLevel()` exists and `DeckAnalysis.php:109` uses it for every slot that records a level; the unrecorded-slot behaviour (catalogue maximum) is the disclosed absence `ADR-0029` D2 authorises. `DeckAnalysisReachedEffectsTest` pins both branches. Historical narrowing note: [S2 P6 2026-11-17: DeckAnalysis.php:28-29 contributes a reached value when a slot records a level and marks catalogue maximum otherwise; only unrecorded slots remain.]** The builder's analysis uses catalog maxima.

**Current state.** `ADR-0014:8` states the reached effect values are still unrecorded and the deck analysis uses catalog anchors. A per-run reached value needs a card level first (A-0.5) plus an effect lookup.

**Ruling.** A-0.4 ruling (2026-10-24): deferred to A-0.5. See `docs/research-scratch/PLANS-AND-BRIEFS.md`, section `## group-ab-rulings-owed.md`, item `A-0.4`.

**What closure would need.** The A-0.5 per-run `deck_slots.card_level` column and an ADR, then a derivation from level to effect values.

**2026-10-25 — dependency cleared.** A-0.5 landed at `df624cca`. KI-116 is no longer `blocked: A-0.5`; it becomes openable as a code-only slice (needs `SupportCardEffects::forLevel()`, which does not exist yet — `atCap()` is the only method, `SupportCardEffects.php:59`).

---

### KI-117 The run's per-run card level is not stored (Group A / A-0.5) - FILED 2026-10-24 (Group A + B audit pass)

**Status: OPEN - blocked: ADR.** 2026-11-18 register reconciliation: the index records closed-family CLOSED (deck_slots.card_level migration measured at 2026-11-17); this historical ADR-blocked OPEN line is retained, not current status.  A per-run card level is a migration; §11 needs an ADR first.

**Current state.** `ADR-0014:24` declines the collection half (`user_support_cards` - level, breaks, perk) as the §6.9-cut feature; `ADR-0014:8` leaves "card levels and limit breaks are still unrecorded" open. `deck_slots` carries `support_card_id`, `slot_position`, `ownership` and no level column.

**Ruling.** A-0.5 ruling (2026-10-24): accepted as a per-run `deck_slots.card_level` column, distinct from collection ownership. The ADR is the first artefact; the slice is its own small pass. See `docs/research-scratch/PLANS-AND-BRIEFS.md`, section `## group-ab-rulings-owed.md`, item `A-0.5`.

**What closure would need.** A one-page ADR saying a per-run card level is stored on `deck_slots` and does not contradict ADR-0014's decline of `user_support_cards`, then the migration and the deck surfaces.

**2026-10-25 — landed.** Deployed at `df624cca`; migration `2026_10_25_130000_add_card_level_to_deck_slots_table`. Numerator-only per ADR-0029 D1.

---

### KI-118 Team stat grades have no column (Group B / B-0.5, R4-12) - FILED 2026-10-24 (Group A + B audit pass)

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** status -> CLOSED (005561c1, 2026-10-25, in HEAD ancestry). The entry already records "2026-10-25 - landed. Deployed at 005561c1" under a status line that still reads OPEN. This pass flips the status line to match the entry's own body: git merge-base --is-ancestor 005561c1 HEAD exits 0, the migration 2026_10_25_140000_add_team_stat_grades_to_training_runs_table is in database/migrations/, and TeamPanelBuilder no longer hard-codes the grade nulls (the editor writes per-stat grades).


**Status: CLOSED 2026-11-10 (S-RS-REMAINING-1 slice 0.3 status pass). CLOSED (005561c1, 2026-10-25, in HEAD ancestry).** A team-grades column is a migration.

**Current state.** `TeamPanelBuilder::teamSection()` hard-codes `grade => null` for every stat (`app/Services/Career/TeamPanelBuilder.php:501-506`); `UnityCupPanel.vue` prints the five-row absence. Ruling B-0.5 (2026-10-24): accepted; ADR first. See `docs/research-scratch/PLANS-AND-BRIEFS.md`, section `## group-ab-rulings-owed.md`, item `B-0.5`.

**What closure would need.** An ADR, a `team_stat_grades` column (or table), the digest line, and the editor field.

**2026-10-25 — landed.** Deployed at `005561c1`; migration `2026_10_25_140000_add_team_stat_grades_to_training_runs_table`. G/F/E/D/C/B/A/S only, no `S+` per R10.

**2026-10-25 — added detail.** Per-stat grades are `G/F/E/D/C/B/A/S` (UMAMUSUME_REFERENCE.md §2.2.2). `S+` is the *overall* team rank (added 2026-07-01) and never a per-stat value. Any per-stat select or validation must reject `S+`; the B-0.5 migration contract (ADR-0029 D5, R10) pins this.

---

### KI-119 The Current Spirit gauge has no column (Group B / B-0.6, R4-14) - FILED 2026-10-24 (Group A + B audit pass)

**Status: CLOSED (2026-11-18) — superseded, not built.** KI-133's per-member shape replaced the run-level column this entry asked for, and that column was explicitly withdrawn; `current_spirit_proxy` (typed prop, `UnityCupPanel.vue:87`) is the shipped surface. No migration is owed. Historical note: [S2 P6 2026-11-17: current_spirit_proxy is now a typed prop at UnityCupPanel.vue:87.]

**Current state.** `UnityCupPanel.vue:231-241` mounts `ResourceMeter` with `value: null, max: null` and the absence sentence; no column or payload reader. Ruling B-0.6 (2026-10-24): accepted; ADR first. See `docs/research-scratch/PLANS-AND-BRIEFS.md`, section `## group-ab-rulings-owed.md`, item `B-0.6`.

**What closure would need.** An ADR, a `current_spirit` column, the digest line, and a writer.

**2026-10-25 — superseded by KI-133.** The B-0.6 run-level `current_spirit` shape was ruled out; KI-133 carries the current shape decision (per-team-member state, delivered as an event-derived board at `fe9fc421`). KI-119's "accepted; ADR first" framing for the run-level column no longer holds.

**2026-10-25 — B-0.6 ruling superseded.** The "accepted; ADR first" framing for a run-level `current_spirit` column no longer holds. The gauge is per team member, not per run, with no published numeric maximum; the burst is a once-per-member availability (UMAMUSUME_REFERENCE.md §2.2.2). The run-level shape is superseded by KI-133, which files the shape decision (per-member table vs. explicitly-labelled manual proxy) as blocked on the roster table (A-0.13, declined per R8 → B). B-0.6 stays closed as a run-level-column slice.

---

### KI-120 Skill levels have no column or table (Group B / B-0.7, R4-16) - FILED 2026-10-24 (Group A + B audit pass)

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** status -> CLOSED (b102581a, 2026-10-26, in HEAD ancestry). Same shape as KI-118: the body already records "landed. Deployed at b102581a" while the status line still reads OPEN. git merge-base --is-ancestor b102581a HEAD exits 0 and migration 2026_10_25_150000_create_skill_levels_table is in database/migrations/.


**Status: CLOSED 2026-11-10 (S-RS-REMAINING-1 slice 0.3 status pass). CLOSED (b102581a, 2026-10-26, in HEAD ancestry).** Skill levels are a migration.

**Current state.** `SkillsPlannerController` carries acquisition state only (`app/Http/Controllers/Career/SkillsPlannerController.php:216-228`); no level column exists and `SkillAcquisition` has no level member. Ruling B-0.7 (2026-10-24): accepted; ADR first. See `docs/research-scratch/PLANS-AND-BRIEFS.md`, section `## group-ab-rulings-owed.md`, item `B-0.7`.

**What closure would need.** An ADR, a `skill_levels` table (or per-run level column), the digest line, and the planner field.

**2026-10-25 — landed.** Deployed at `b102581a`; migration `2026_10_25_150000_create_skill_levels_table`. Per ADR-0029 D4: run × skill → level integer only.

---

### KI-121 The borrowed card's source-account identity is not recorded, and that is correct (Group B / B-0.8, R4-18) - FILED 2026-10-24 (Group A + B audit pass)

**Status: CLOSED - ruled out.** A loopback, single-Trainer tool has no second account identity to record.

**Current state.** `deck_slots.ownership` (migration `2026_10_09_120000_add_ownership_to_deck_slots_table.php:24`) records `OWNED` / `RENTED` / nothing - the borrowed flag, which is the distinction that matters. Ruling B-0.8 (2026-10-24): will not add. See `docs/research-scratch/PLANS-AND-BRIEFS.md`, section `## group-ab-rulings-owed.md`, item `B-0.8`.

**What this does not cover.** If the tool ever supported more than one Trainer, the account identity would become a real column; that is out of scope by design.

---

### KI-122 A Unity Cup mandatory list naming the shared finals rounds is correct, not a leak (Group B / B-0.1, R4-06) - FILED 2026-10-24 (Group A + B audit pass)

**Status: CLOSED - does not reproduce.** The R4-06 premise that a Unity Cup run is shown URA-specific rounds is contradicted by the source.

*Dated note 2026-10-24 (release review).* The owner's Phase 3 ruling (B-0.1, "filter mandatory races by
scenario key") was withdrawn on this evidence: implementing it would have deleted the shared qualifier and
semifinal from every run. R4-06 moves to `ruled-out`, with `docs/scenarios/09-global-race-calendar.md:105`
as the reference; walk-4 finding F-05 was itself wrong, not only the app.

**Current state.** `docs/scenarios/09-global-race-calendar.md:105` states the three URA Finals rounds are shared and only the Final row forks per scenario; lines 632-633 name Unity Cup's final as Final (Aoharu). The seeded mandatory rows match: `Junior Make Debut` (null), `URA Finals Qualifier` and `URA Finals Semifinal` (null, shared), and the four scenario finals, with `final_aoharu` scoped to `unity_cup`. `RaceCatalogSlot::scopeForScenario()` (`app/Models/RaceCatalogSlot.php:136-140`) already keeps null-scoped rows plus the run's own key, so a Unity Cup run correctly sees the shared qualifier/semifinal and its own Aoharu final. An owner filter that removed every "URA Finals" title would delete legitimate shared obligations. No code change made; recorded so the finding is not re-opened.

**What this does not cover.** If the shared qualifier/semifinal are ever established to be URA-only, that is a parser mapping change (`GametoraRaceCatalogParser::GLOBAL_FINALS_BY_SLOT`) and a re-seed, not a render filter.

---

### KI-123 The snapshot door already records year, month and phase (Group B / B-0.3, R4-08) - FILED 2026-10-24 (Group A + B audit pass)

**Status: CLOSED - does not reproduce.** The snapshot form already carries the date input.

*Dated note 2026-10-24 (release review).* The owner's Phase 3 ruling (B-0.3, "add a snapshot date field")
was satisfied before it was made: `Snapshot/Setup.vue:165-186` renders Year/Month/Phase and
`CreateSnapshotRun:58-79` writes `career_position`. R4-08's date-input half is `landed`; walk-4 missed the
existing input. The separate pending-turn-state question remains open and is not covered here.

**Current state.** `resources/js/pages/Career/Snapshot/Setup.vue:165-186` renders Year, Month and Phase selects (`career_year`, `career_month`, `career_phase`); `StoreSnapshotRequest:45-47` requires them; `CreateSnapshotRun:58-79` writes `career_position` with `career_position_source = imported`. The R4-08 note that "the date is not an input on either path" is stale at HEAD. Ruling B-0.3 (2026-10-24) chose the snapshot date field, which already exists. No code change made.

**What this does not cover.** The separate R4-08 question - a pending-turn state on the guided turn form - is a different shape and is not addressed here.
### KI-124 Training-tile banner and the three card avatars are not stored (Group A / A-0.12) - FILED 2026-10-24 (audit addendum)

**Status: OPEN - blocked: ADR.** 2026-11-18 register reconciliation: the index records closed-family TERMINAL (A-0.12 is an accepted limitation per R13; schema opens only on owner scheduling); this historical ADR-blocked OPEN line is retained, not current status.  A turn-level banner and a card-avatar list are both migrations.

**Current state.** `app/Models/TurnEntry.php:61` `Fillable` stores the facility levels, `preview_gains` and
`failure_rate`, but no facility banner and no list of the cards whose avatars the tile showed;
`TrainingDetail.vue` renders neither. Walk-1 §1.7 records "Speed facility Lv4 with the banner 'Floor
Cleaning', three card avatars on the tile".

**Blocker.** `needs-schema`: a `facility_banner` string and a `training_card_ids` list (or join table) on
`turn_entries`, each needing an ADR, an `ARCHITECTURE-ESSENTIALS.md` digest line, and a PRD citation before
code.

**2026-10-25 — awaiting ruling, not ADR.** A-0.12's mechanism per ADR-0029 line 88 is a dated travel note on FR-C-2, not a new PRD story. The choice is travel-note (permissive) vs. decline (closes the KI), and both are lighter than a schema ADR. Awaiting owner ruling.

**2026-10-25 — travel note landed (R13).** FR-C-2 now permits the two columns without obligating them. A-0.12 remains `openable but unopened`; open the slice only when a Trainer decision changes based on the banner or avatars, otherwise the KI moves to `wontfix` at the next audit. No schema change is owed by this note.

---

### KI-125 The 20/20 team-members counter has no stored roster to count (Group A / A-0.13) - FILED 2026-10-24 (audit addendum)

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** status -> CLOSED (declined per R8, 2026-10-25). The body already records "2026-10-25 - declined per R8" under an OPEN status line. Status flipped to match the entry's own recorded decision; no new decision is made here.


**Status: CLOSED 2026-11-10 (S-RS-REMAINING-1 slice 0.3 status pass). CLOSED (declined per R8, 2026-10-25).** The counter rides the stored-roster blocker A-0.6 was ruled to derive around.

**Current state.** The landed A-0.6 roster (`Cockpit.vue:862-869`, `CockpitController::rosterSection()`)
renders the six deck cards' names and states with no "N of 20" counter; `TeamPanelBuilder.php:442-507`
derives a second roster from `spiritBurstRoster()` with no counter either. The source's 18 named members
against a 20/20 counter (§1.9) is a count of a stored roster the tool does not hold (the derived deck
roster is 6, not 18).

**Blocker.** `needs-schema`: a stored roster (or team-membership table) to count against 20.

**2026-10-25 — declined per R8.** KI-130 was ruled retire at `3e81adf6`; R8 = B follows (`c734a280` records the decision). No composed team-panel surface exists for a roster table. A-0.13 and A-0.14 are permanently closed, not blocked.

---

### KI-126 Guest skill lists on the roster are not stored or derivable (Group A / A-0.14) - FILED 2026-10-24 (audit addendum)

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** status -> CLOSED (declined per R8, 2026-10-25). Same as KI-125: the body already records the R8 decline; the status line is the only stale half.


**Status: CLOSED 2026-11-10 (S-RS-REMAINING-1 slice 0.3 status pass). CLOSED (declined per R8, 2026-10-25).** A member's skill list needs a character-to-skill link or stored per-roster skills.

**Current state.** The A-0.6 derived roster carries each member's name and state only. `app/Models/Skill.php:39,58`
marks `is_unique` as a bare boolean with no character link, so a roster member's own skills cannot be
resolved from the catalogue the way a support card's `hint_skills`/`event_skills` can. Walk-1 §1.9 records
"the 18-member roster and the guests' skill lists".

**Blocker.** `needs-schema`: a character-to-skill link (or per-roster-member skill storage).

**2026-10-25 — declined per R8.** KI-130 was ruled retire at `3e81adf6`; R8 = B follows (`c734a280` records the decision). No composed team-panel surface exists for a roster table. A-0.13 and A-0.14 are permanently closed, not blocked.
---

### KI-127 The team race facility panel is the only scenario panel with no card wrapper and no capsule header - FILED 2026-10-24 (capsule pass)

**Status: CLOSED (2026-11-18) — the fix landed at `1119e437`, and this body's status line was never flipped.** The panel root is `class="card p-3"` with an `h2` capsule header, and `tests/browser/team-race-facility-panel.spec.ts` passes 2/2 at this HEAD including the axe scan. The historical text below describes the filed state.

**Current state.** `resources/js/pages/Career/Cockpit/Panels/TeamRaceFacilityPanel.vue:51` renders a bare
`<div class="flex flex-col gap-4">` holding `AlertRow`s and one `<section>` per facility group with an
`<h3>` heading (`:61-72`). It carries no `.card` and no `CapsuleHeader`. It is registered against the
`team_race_facility` flag (`resources/js/components/scenario/ScenarioPanel.vue:55,79`) and is not either
block the round-4 screenshot showed.

**Natural home of the fix.** Wrap the root in `.card p-3` and add `CapsuleHeader :title="props.label"`
(the component already receives `label` from the composition), keeping the per-facility `<h3>` groups.

**Why it is not landed here.** `05aefea4` closed the two visible blocks
(`UnityCupTeamBoard.vue`, `UnityCupTournamentReadiness.vue`). This panel is a third surface with its own
heading hierarchy; folding it in would have made one commit cover two different shapes.

**2026-10-24 — KI-127 framing correction.** KI-127 recorded the facility panel as "the only scenario panel with no .card wrapper and no CapsuleHeader" alongside eight composed panels. The panel is a **dead registration**: it is registered in ScenarioPanel.vue:74-78 but is not enabled by any scenario's `panels` block in config/scenarios.php and receives no `facilities` payload from ScenarioSectionBuilder. It does not compose live on the cockpit or any other scenario surface, so "beside eight that do" overstated the visual gap — the eight composed panels are beside five uncarded-and-uncomposed panels, per SCREEN_SPEC.md:3892-3901 item 24. The `.card` + CapsuleHeader wrap landed at 1119e437 via an isolated fixture (tests/browser/team-race-facility-panel.spec.ts). The composed-surface pin is deferred until the panel composes.

**2026-11-18 — KI-127 measured green; the index row above is stale.** The register's top-row claim
("`TeamRaceFacilityPanel.vue:54` still renders a bare `<div class="flex flex-col gap-4">` with no card
wrapper or capsule header") no longer describes the component. Measured at `HEAD 816e923e` in the working
tree: the root is `<div class="card p-3">` at `:51` with a plain `<h2>` heading, and `c1f09053` (2026-11-10,
owner rulings W.1=C and W.2) deliberately replaced the `1119e437` CapsuleHeader with the plain `h2` as part of
the page-wide visual overhaul, noting in its own message that it carries the concurrent capsule repair
forward. The panel remains a dead registration (`team_race_facility` appears 0 times in
`config/scenarios.php`), so no composed-surface pin is owed. The fixture
`tests/browser/team-race-facility-panel.spec.ts` was re-run on the current tree: **2 passed (45.5s)**,
session-private port 8463. Closure covers the card-boundary half; nothing here proves a composed cockpit
surface, which still does not exist. The index row should read CLOSED (card half) with this note as its
proving command; it is left to the register's next status pass to flip, because the file is shared and this
pass only appends.


---

### KI-128 `Delete this career` sits inside the `Races in this run` region - FILED 2026-10-24 (capsule pass)

**Status: OPEN - owner placement decision. [Index records CLOSED for this entry; the body below keeps its filed history. Per this file's own convention (lines 2-4) the index line is the current state, so this status text is historical. Reconciled 2026-11-17, S2 P2.]** A run-level destructive control in a per-race container.

**Current state.** The danger-zone `<details data-region="danger-zone">` (`resources/js/pages/Career/Cockpit.vue:1157-1188`)
renders at the bottom of the section whose heading is `Races in this run` (`:1108-1111`, section
`aria-labelledby="career-timeline-heading"`), below the race strip and the Timeline and Career Result doors.
Its blast radius is the whole run (turns, races, events, skills, deck slots, linked Veteran record), which
is not what the surrounding region describes.

**Natural home.** The `Run identity` section (`:610-611`, `h3#cockpit-header-edit`), where status and
scenario are already edited.

**Why it is not landed here.** Moving a destructive control's placement is an owner call, not a visual
consistency fix, and it was not part of the capsule change.

---

### KI-129 Capsule headers are used only in the Scenario section - FILED 2026-10-24 (capsule pass)

**Status: TERMINAL — owner design call.** Affirm, extend, or remove.

**Current state, measured.** `CapsuleHeader` is imported by six files and called eleven times, every one a
scenario panel: `UnityCupPanel.vue` (six), `UnityCupTeamBoard.vue`, `UnityCupTournamentReadiness.vue`,
`SpiritBurstRoster.vue`, `TeamRacePanel.vue`, `TeamRankGauge.vue`. No cockpit card outside the Scenario
section uses it; neither the Timeline nor the Catalog imports it (the round-4 note that they do is wrong).
Every other cockpit card group (`Run identity`, Actions, Advisor, `Races in this run`, stats) uses `.card`
with a plain `<h*>` heading.

**Documented position.** `DESIGN.md:398,488-493` records the argyle lattice capsule as an intentional
measured motif on capsule headers, and `BrowserSpecClassAssertionsTest` plus `DesignTokensTest` pin the
class and token side of it, so the usage is not a defect on its face. Whether the Scenario section should
look structurally distinct from the rest of the cockpit has not been ruled for this surface.

**Owner actions, one line each.** (a) Affirm the current design (the scenario section is thematically
differentiated) and close. (b) Extend the capsule to every cockpit card. (c) Remove it from the scenario
panels and amend `DESIGN.md` section 2.3 in the same commit.

**Why it is not landed here.** Only the owner can choose between (a), (b) and (c), and (c) changes a
documented design decision.


---

### KI-130 Five scenario panels are registered as renderers but never composed by any scenario - FILED 2026-10-24 (frontend pass)

**Status: TERMINAL — owner ruling A (2026-10-25).** No shipped screen lies today; the panel map never receives the keys.

**Current state.** `resources/js/components/scenario/ScenarioPanel.vue:75-79` registers renderers for
`ura_mandatory_ladder`, `happy_meek`, `career_milestones`, `pre_final_review` and `team_race_facility`
(the `resources/js/pages/Career/Cockpit/Panels/` components landed with the Phase 7A.1 extraction). No
scenario's `panels` block in `config/scenarios.php` carries any of the five keys, and `panel_labels`
(`config/scenarios.php:79-87`) omits all five. The row's prior citation of `ScenarioPanel.vue:74-78` is
one line stale; the registrations are `:75-79` at this HEAD.

**Evidence.**
- `resources/js/components/scenario/ScenarioPanel.vue:75-79` (the five `registerPanel` calls)
- `config/scenarios.php:79-87` (`panel_labels` holds seven flags; none of the five appears)
- `app/Services/Career/ScenarioSectionBuilder.php:68,87-124` (flags are built only from `panel_labels`)
- `SCREEN_SPEC.md:3892-3901` item 24, measured 2026-10-17 (records the same state as an owner-gated item)
- `git grep` of the five keys across `config/scenarios.php` and `app/` returns no other consumer

**Why it is not landed here.** The repair is config-side and needs a product decision, not a frontend
change: composing a panel means choosing which scenario carries it and what payload feeds it. The
`team_race_facility` panel's own card + capsule wrap landed at `1119e437` and is pinned by an isolated
fixture (`tests/browser/team-race-facility-panel.spec.ts`), so the component is ready if the ruling is to
compose it.

**Two directions.**
- **Compose the five.** Add the missing `panels` keys to the scenarios that should carry them, the
  matching `panel_labels` entries, and a `facilities` payload where the panel needs one. Backend slice;
  owner ruling first.
- **Retire the registrations.** Remove the five `registerPanel` calls and delete the five components.
  Frontend slice, but each component is recorded intent and has its own spec, so retirement discards
  designed surfaces.

Recommended: compose. The components exist, are specified, and three of the five carry shipped content
that no other surface renders.

**Dated addendum 2026-10-25 (owner ruling A).** URA-only panel registrations retired per owner ruling
A, 2026-10-25. FQ-12 already deleted the duel panel (`681e8b70`); the remaining four
(`ura_mandatory_ladder`, `happy_meek`, `career_milestones`, `pre_final_review`) are retired on the
same basis: no scenario's `panels` block can set them and `panel_labels` omits them, so the registry
must not carry them. `career_goals` is untouched and still renders the URA goals ladder;
`team_race_facility` stays registered behind its own isolated fixture
(`tests/browser/team-race-facility-panel.spec.ts`). `tests/browser/ura-panel.spec.ts` is narrowed to
the surfaces that render today. Restoring any URA surface is a separate compose pass with PRD §6
stories for each panel, not a re-registration.

### KI-131 Two visible "Legacy"/"Deck" links on the run deck share an accessible name at mobile width - FILED 2026-10-25 (R4-29 residual)
**Status: TERMINAL — copy-only, awaits copy ruling — no schema, no new dependency.**
**Current state.** `/training-runs/{run}/deck` renders two navigation regions: `AppLayout`'s global
bar (`resources/js/layouts/AppLayout.vue`) and `CareerSectionNav`'s career tab row
(`resources/js/components/career/CareerSectionNav.vue`). At desktop the global entry prints its
`label`, which is `Legacy Lab`, so the two are already distinguishable. **At mobile width the global
bar prints `mobileLabel` instead** (`AppLayout.vue:409,412,415` render
`{{ item.mobileLabel ?? item.label }}`), and that value is `Legacy` - the same visible string the
career tab prints. `Support Cards` has `mobileLabel: 'Deck'`, which collides the same way with the
career nav's `Deck` tab. Neither link carries an `aria-label`, so visible text is the accessible name
and a screen reader announces the same word twice with no way to tell which one keeps the Trainer
inside the run. The collision is therefore **mobile-width only** at the visible-text level; at desktop
the two `aria-label` regions (`Career` and `Career sections`) already disambiguate for a reader who
navigates by region.
**Evidence.**
- `resources/js/layouts/AppLayout.vue:133` - `{ label: 'Legacy Lab', mobileLabel: 'Legacy', to: '/legacy', inBar: true }`
- `resources/js/layouts/AppLayout.vue:135` - `{ label: 'Support Cards', mobileLabel: 'Deck', to: '/support-cards', inBar: true }`
- `resources/js/layouts/AppLayout.vue:409,412,415` - the `mobileLabel` fallback is VISIBLE text, not an `aria-label`
- `resources/js/layouts/AppLayout.vue:130-137` - the only four `inBar: true` entries are Home, Career, Legacy and Deck; the two that collide are the last two
- `resources/js/components/career/CareerSectionNav.vue:77-78` - career tabs `Legacy` (run-scoped, `/legacy/<id>`) and `Deck`
- `resources/js/components/career/CareerSectionNav.vue` template - neither tab sets an `aria-label`
- Walk 4 `R4-29` originally reported the career Legacy as pointing at `/legacy`. That cause was a
  misread and is closed at `daae65dd`: the career link IS run-scoped, and the auditor read the global
  one. What that correction explicitly did **not** claim to fix is the shared visible name.
- `tests/browser/support-deck.spec.ts`, case `carries the career nav with a run-scoped Legacy link`
  (`7722165d`), pins the career link's `href` and `aria-current` and addresses the nav region by name,
  so it does not distinguish the two links by accessible name.
**Not a regression.** The collision predates the 2.0 UI pass; no commit introduced it, and the desktop
label has read `Legacy Lab` throughout.
**Direction options, measured against the reads above.**
1. Change `AppLayout`'s label to `Legacy Lab` - already true, and it only helps desktop because the
   mobile bar prints `mobileLabel`. A variant that also sets `mobileLabel: 'Legacy Lab'` would lose the
   short-form benefit on a narrow bar.
2. Change the career tab's label to `This Run's Legacy` - fixes the collision at every width, at the
   cost of a longer string in a nine-tab row with a fixed visual budget.
3. Add an `aria-label` to the career tab only (`This run's Legacy`, `This run's Deck`) - fixes the
   accessible-name collision at every width, leaves visible text and the tab row's width untouched.
   **Recommended: smallest surface.** The visible short label then stays honest on mobile, where the
   bar needs it.
**Why this is filed rather than fixed.** The sibling `Deck` collision was not in the original finding,
and the three options trade a visible-string change against an invisible one. That is an owner call
about the career vocabulary (`lang/en/uma.php` owns displayed words), not a drive-by edit.

### KI-132 Slice 2.4 (R1 = A) deferred - R1 requires a payload contract change, not a two-key workaround - FILED 2026-10-25 (R8/C.4 close-out)
**Status: TERMINAL — deferred to R1 payload-contract pass.**

**Current state.** R1 = A ruled "ceilings-only save stores a target with unset fields named." The ruling
is about the target itself being partial, not about storing its parts in a sibling key.
`BuildTargetPayload::fromArray()` (`app/Models/Advisor/BuildTargetPayload.php:64`) calls
`assertKeys($raw, self::KEYS, 'A build target')` (`:66`; six top-level keys, `purpose` among them) and
`assertKeys($targets, $order, 'A build target targets')` (`:140`; all five stat keys), throwing
`InvalidArgumentException` otherwise. A partial payload stored in `build_target` throws on read in
`TrainingRun::buildTarget()` (`app/Models/TrainingRun.php:267`), i.e. on every cockpit render of that
run. Satisfying R1 = A therefore requires the payload class to model complete/partial/absent and every
consumer to handle a null purpose: `TrainerAdvisor::advise()`
(`app/Services/Advisor/TrainerAdvisor.php:77`), `NextDecision`
(`app/Services/Advisor/NextDecision.php:70,280,522`), and the controllers that read `buildTarget()`
(`CockpitController:165,547`, `RacePlannerController:415,463`, `EventDecisionController:110`,
`PreflightController:172`). That is a contract change, not the "three controllers/services" the
ruling's cost estimate assumed.

**Two paths, both require their own pass.**
- **Contract change (R1 = A as ruled).** New ADR (ADR-0030) for the payload's three-state contract, then
  a slice. High fidelity to the ruling; medium scope.
- **Two-key split.** `build_target` unchanged; ceilings and priorities go in a sibling `target_meta`
  draft key. Small scope; but satisfies the behavior without changing the contract. Reads as a
  workaround, not R1 = A.

**Current classification:** `blocked: own pass`. Recommend the contract-change path if the owner wants
R1 = A honoured literally; the two-key path if the *behavior* was the point and the JSON shape was
incidental.

**Closure:** none. This entry closes when the chosen path's slice lands and a payload round-trip test
proves complete, partial and absent targets all read back.

### KI-133 B-0.6 `current_spirit` shape wrong - the Spirit gauge is per team member, not per run - FILED 2026-10-25 (R9)
**Status: CLOSED 2026-11-13.** Both halves of this entry's own closure test now hold: (a) the manual proxy is deployed and its round-trip is tested; (b) the per-member shape landed and `fe9fc421` proves per-member state round-trips, mutation-verified. The owner-accepted shape is Option A, the event-derived six-state board; the numeric-per-member gauge was never an acceptance criterion — this entry's own preferred `spirit_gauges` shape was a boolean *because* it invents no maximum. Corrected 2026-11-12 (this line read `OPEN … No column ships`, which stopped being true on 2026-11-11); closed 2026-11-13 on the two-halves test in the closure paragraph. The three layers below stand as history.

| Layer | State | Evidence |
| --- | --- | --- |
| **Code implementation** | **DONE** | `b9837da7` (2026-11-11) landed 11 files: migration, `#[Fillable]`, `StoreTrainingRunRequest` rule, `CockpitController` payload key, `TeamPanelBuilder` shape, `SpiritCard`/`UnityCupPanel`/`ScenarioCardGrid`/`UnityCupEditor`/`TeamEdit` UI, and `UnityCupPanelTest` coverage |
| **Migration authored** | **DONE** | `database/migrations/2026_11_10_010500_add_current_spirit_proxy_to_training_runs_table.php`; additive, nullable, `down()` drops the column |
| **Migration applied to the shared dev database** | **DONE 2026-11-12** | Applied under explicit owner approval via `php artisan migrate --force` (17.41ms, exit 0). `PRAGMA table_info(training_runs)` now lists the column, `INTEGER` nullable; `migrations` records batch 2. Deployment and verification detail in **KI-161** |

A committed migration establishes that the column is *authored*. It does not establish that the column *exists* on any given database - and between 2026-11-11 and 2026-11-12 it did not on this one, which is the whole of KI-161. It exists now. The suite still cannot detect that class of gap, because `phpunit.xml:64` forces `DB_DATABASE=:memory:` so every test builds its schema from the migration files rather than reading the dev file; that blindness is unchanged and is why KI-161 was found by hand.

**Current state.** ADR-0029's B-0.6 authorises `current_spirit` integer plus `current_spirit_max` on
`training_runs`. The verified game model is different: the Spirit gauge is **per team member** (deck
supports, story characters, joiners), has **no published numeric max** (a bar with a flame icon), and the
burst is a **once-per-member availability** with roughly a **40% per-turn chance** once full. A single
run-level number stores one value for a multi-member, non-numeric, fuzzy-threshold state and would read as
a game value it does not represent. Source: `docs/UMAMUSUME_REFERENCE.md` §2.2.2's 2026-10-25 note
(GameTora, Game8 545572/563657, uma.guide).

**Two shapes, both honest.**
- **`spirit_gauges` table:** `training_run_id`, `roster_member_slot`, `is_ready` boolean. Models the
  "available once per member" reality and invents no maximum. Blocked on A-0.13's roster, which R8
  declined (R8 → B); do not reopen R8 without an owner ruling.
- **Manual proxy:** `current_spirit_proxy` integer on `training_runs`, labelled "manual proxy, not a game
  value" in the UI and the migration comment. Fake-but-labelled beats fake-but-unlabelled, but it is a
  compromise, not the right model.

**Current classification:** resolved by the owner-approved plan (`PLANS-AND-BRIEFS.md` §ki-82-ki-133-resolution-plan.md) and dispatch (2026-11-12): Option A, the event-derived board, was chosen; the `spirit_gauges` table was not. R8's roster-table decline stands, and is irrelevant to the delivered shape because the board needs no enumeration. Reopen R8 only if a future full-team board is wanted.

**Closure: CLOSED 2026-11-13.** Two independent things must both hold, and both now do. (a) **The proxy path:** the
migration must be applied on the database in use and a test must prove the labelled proxy round-trips - the code and
the test exist, and both halves are satisfied: the migration was applied 2026-11-12 (KI-161) and
`UnityCupPanelTest` exercises the round-trip. (b) **The per-member path:** the
chosen shape landed and `fe9fc421` proves per-member state round-trips on the `turn_events`-derived roster,
re-verified by mutation on 2026-11-13 (a phantom member fails 6 tests). The earlier "still blocked on A-0.13's
roster" read the enumeration blocker as applying to this path; the owner's Option A dispatch removed that, and no
full-team enumeration is needed to display what `turn_events` records.
Marking this CLOSED on the strength of `b9837da7` alone would repeat KI-60's mistake in the opposite direction:
there the suite passed while migrations were Pending, here the code would be called shipped while the same thing
is true - which is why closure names `fe9fc421`, not the migration.


**2026-11-18 — re-measured (consolidated proposal B6).** `python tools/doc_census.py` reads **808 GONE at
HEAD** (the ratchet's own subject) and **348 in the working tree** (`--working-tree`): the peer's committed-pending
doc batch (the `docs/research-scratch/INDEX.md` deletion plus the folded masters) closes 460 citations at the
next commit, so the ratchet's next committed reading lands far below the 708 baseline without one forced repoint.
The followable root-doc citations this pass could fix were fixed (`AGENTS.md:195` -> the `CLAUDE.md` §3 owner;
both `PRD.md` §7 link-text mismatches). The remaining root-doc GONE entries (`KNOWN-ISSUES.md` jev-inspect and
s10-* lines, `SCREEN_SPEC.md:3427`) are dated records quoting absorbed sources — the census's own doctrine
counts them and tolerates them. Acceptance criterion 7 of the consolidated proposal (<= 708) is met at the
first committed reading after the doc batch lands.

## KI-134 The Preferences savebar cannot state the form's condition, so the HFW's disabled-when-clean control is unbuilt - FILED 2026-10-26 (HFW parity S11.1 correction), RESOLVED 2026-10-26 (HFW parity S11.1)

**Status:** resolved. The state line reads `All changes saved` on a clean form and `Unsaved changes`
once a write lands, and the submit control is disabled while clean, which is what `preferences.html`
draws. The Recommendation panel it named is gone with the tablist: the screen is the wireframe's card
grid (S11.1), and the stat defaults live in the Target defaults card.

**Cause.** Inertia's `form.isDirty` and a `JSON.stringify(form.data())` comparison both read the form
through a path that does not re-run on a nested write, so a typed stat default never flipped the
comparison. The screen now compares a snapshot of everything it will submit — the theme, the failure
estimate, the whole `settings` blob and the dashboard's shown set — against the snapshot taken at
load, re-baselined after every successful save. `JSON.stringify` walks the nested proxy leaf by
leaf, so a write to one stat target is a write the comparison sees, and the submitted payload is
unchanged.

**Verification.** `npx playwright test tests/browser/preferences.spec.ts` — 15 passed. The case
`a second save re-announces the flash after a real edit` walks the `edit → save → flash → edit →
save → flash` sequence on a stat target (the nested write that used to be invisible), and the case
`Preferences renders its heading, the savebar and the shell nav` asserts the disabled-when-clean
state and the `All changes saved` line.

**Distance closed.** The wireframe's "One save model across the screen. One bar, one verb, disabled
when clean." is now built on the Preferences screen: one page head carries the state line and the
one verb, and the verb is disabled while the form is clean.

## KI-135 — the legacy builder picks a parent with a select where its keybox names radios (substance honoured, shape differs)

**State:** RESOLVED on re-measurement, 2026-10-30, same session. Filed as a defect by the S10.1
sweep and withdrawn after reading the control it accused. Kept in the register because the mis-filing is
the lesson, not the defect.

**What the sweep claimed.** `legacy-builder.html` item 2 says: "One pick per parent. Radios, not
checkboxes: the moment grants one spark per parent and the control must not promise two." The sweep read the
builder's parent editors as free-form entry and filed this as an unshipped control shape.

**What the code actually does.** Each parent slot carries exactly **one** `legacy_id`, bound to a
single `<select>` in `AncestryNode.vue:140` (`assignable`, `BaseSelect`, one `model-value`, one
`@update:model-value`). It is under a real `<label>`, it is in the tab order, and it is arrow-keyable. There
is no checkbox anywhere in the parent pick, so nothing promises two picks: the mechanic the keybox states —
one spark per parent — is exactly what the control enforces.

**The real difference, and why it is not a defect.** The keybox names *radios*; the build renders a *select*.
Both are single-select controls and both promise one value. A native select is also the better instrument here:
the roster a parent is picked from is a library of hundreds of rows, and a radio group of that size is a wall
of inputs where a select is one control with typeahead. The keybox's own reason (do not promise two) is
honoured; only its suggested widget differs.

**Correction to the pass's own record.** `s10-annotation-sweep.md` counted this as deviation 1 of 5 and
`s10-tag-decision.md` used it to hold condition (c) unmet. Both are amended: deviation 1 is withdrawn, and
condition (c) moves to **met**. The lesson is filed as correction 26 in the ledger: a claim about a *control
promise* must be checked against the bound value, not against the element name the wireframe used.

## KI-136 — `full-career-journey.spec.ts` locator matches two disclosures

**State:** TERMINAL — peer-owned. `full-career-journey.spec.ts` is dirty in another session's working tree;
the A.2 check found it dirty and the entry was left unfixed per the roadmap's exclusion note. The
three-assertion walk needs the peer's locator fix before its second and third assertions can pass.

**Defect.** The journey walk resolves its team editor with
`page.locator('details', { has: page.locator('input[name="team_name"]') })`, which matches **two**
`details` elements: `data-region="run-tools"` nests `data-region="team-state"`, so a descendant match on
the team-name field finds both. Playwright fails strict mode at `:120` and the walk stops there.

**Measured.** `npx playwright test full-career-journey.spec.ts` in a session-private pair
(`PLAYWRIGHT_PORT=8181` plus its scratch DB): 1 failed, with the two matches printed in the call log.

**Repair, one line:**

```diff
-    const teamEditor = page.locator('details', { has: page.locator('input[name="team_name"]') });
+    const teamEditor = page.locator('details[data-region="team-state"]');
```

**Proven by.** `s10-b1-final.md`. This blocks tag condition (b): flow coverage is 1 of 5 while the walk
is red.
## KI-137 — the whole-career walk fails at three separate stale or ambiguous assertions, not one

**State:** TERMINAL — three stale assertions sit behind KI-136's locator fix; KI-136's patch is not in this
tree, so the walk stays red here. Fix lands with the Career-domain walk slice (re-write the second and
third assertions against the shipped app).

**Defect.** `tests/browser/full-career-journey.spec.ts` is one walk with three assertions that the shipped
app can no longer satisfy. The first is the one KI-136 names. The second and third are behind it, so the
walk never reached them until the first was fixed.

| Line | Assertion | Why it fails |
|---|---|---|
| `:114` | `page.locator('details', { has: page.locator('input[name="team_name"]') })` | Strict mode: matches both `data-region="run-tools"` (`Cockpit.vue:1144`) and the `data-region="team-state"` disclosure it nests (`Cockpit.vue:1450`). **KI-136** |
| `:128` | `await expect(page.getByText('Blue Bloom')).toBeVisible();` | Strict mode: the team name renders twice, in a `<td>` of the team table and in a read-back `<dd>`. |
| `:133` | `page.locator('section[aria-labelledby="career-header-heading"]').getByText('★3 · Potential 2')` | The `CockpitIdentityCard` was removed from the cockpit at `530d62b9`; nothing imports it, so the section is not rendered. This is the *second occurrence* of the stale assertion the peer's own re-baseline already fixed at `:102-107`. |

**Measured.** `npx playwright test tests/browser/full-career-journey.spec.ts` in a session-private pair
(`PLAYWRIGHT_PORT=8182`, `PLAYWRIGHT_SCRATCH_DB` under the session apparatus), JSON reporter:
`expected: 0 unexpected: 1`, `duration_ms: 38616`, failing at `:128` with
"strict mode violation: getByText('Blue Bloom') resolved to 2 elements" — the `:114` strict-mode failure is
gone, so the first fix works. The `:133` failure is source-verified (three independent checks: `530d62b9`
removed the usage, `import CockpitIdentityCard` occurs zero times in `resources/js`, and `Cockpit.vue:352-357`
records the same) rather than measured, because the walk stops at `:128`.

**Fixes, in order:** `:114` becomes `page.locator('details[data-region="team-state"]')`; `:128` takes a
scoped locator such as `page.getByRole('cell', { name: 'Blue Bloom' })`; `:133` uses the same identity
read-back the peer already used at `:107-111` (reload, `openIdentityDisclosure`, `#trainee_rarity`,
`#potential_level`). The `:114` fix is applied in the working tree and verified; the other two are named here
and deliberately not applied, because a second blocker is an escalation trigger rather than something to
chase in the same pass.

**Also found while verifying:** `resources/js/components/career/CockpitIdentityCard.vue` is an orphaned file —
it still exists on disk (last touched by `2f4b32da`) and is imported by nothing. Removing it is a separate
housekeeping call, not part of this defect.

**Proven by** `.scratch-uma/mvs_4f49056156564f6c8c5dc2426cdb8c29/corrections/b1-second-blocker-128.md`.
## KI-138 — the walk's Train step waits for a button that no longer lives inside the training card

**State:** RESOLVED 2026-10-30 by `83105a45`, which carries the re-baseline pass this entry
recommended: the walk now picks the discipline on the screen's own radio list and commits through the
savebar's `Record turn N`. Filed 2026-10-30, fourth blocker while resolving B-1/KI-136/KI-137. Filed per the dispatch boundary, which holds: a fourth one-off locator fix is not applied in this pass. Recommended closure is a full re-baseline pass against the shipped cockpit, not a fourth one-off locator fix. The three other locators in the same walk were fixed one at a time and each revealed the next; the file was written against a cockpit shape that four parity commits have since rewritten.
dispatch boundary: a fourth locator fix is not applied in this pass.

**Defect.** `full-career-journey.spec.ts:150` clicks
`page.getByRole('article').filter({ hasText: /^Speed/ }).getByRole('button', { name: 'Train' })` and
the button never renders: the run timed out (300 s) waiting for it. The walk reached the Training
decision surface — the snapshot shows the five training radios — but the Train action is no longer
inside the card.

**Why.** `TrainingCard.vue:383-388` records the ruling: "`TrainingDetail.vue`, which is the screen's one
filled commit action" — the Train action moved out of the card and onto the Training Detail screen as the
single filled commit. The card keeps two secondary buttons; the primary Train button is a screen-level
action the card no longer draws.

**Evidence.** Session-private pair `PLAYWRIGHT_PORT=8185`, JSON reporter: `expected: 0 unexpected: 1`,
`duration: 324105 ms`, `status: timedOut` — "Test timeout of 300000ms exceeded", call log
"waiting for getByRole('article').filter({ hasText: /^Speed/ }).getByRole('button', { name: 'Train' })".
The page snapshot shows the training radios and the buttons "Undo turn 1", "Discard" and
"Record turn 1" — no Train button inside any article. Source: `TrainingCard.vue:383-388`.

**Fix.** The walk should click the screen-level Train action on Training Detail instead of a card-internal
button, matching the moved action (the button on `TrainingDetail.vue` that submits the chosen discipline).
Not applied here: fourth-blocker boundary.

**Proven by** `.scratch-uma/mvs_4f49056156564f6c8c5dc2426cdb8c29/corrections/b1-second-blocker-128.md`
(the earlier escalation) and the `b1-pass4.json` timeout. See also the four-locator record below.

## KI-139 — the walk's deck door lives inside a disclosure the walk never opens

**State:** RESOLVED 2026-10-30 by `83105a45` (see the resolution at the end of this entry). Filed
2026-10-30, fifth blocker resolving B-1/KI-136/KI-137/KI-138. KI-138 is
fixed in the working tree, and fixing it moved the walk to this line. Per the dispatch boundary a
fifth one-off patch is not applied; this entry is the aggregate close the previous four entries
pointed at.

**Defect.** `tests/browser/full-career-journey.spec.ts:176` clicks
`page.getByRole('link', { name: "Edit this run's deck" })`. The link exists
(`resources/js/pages/Career/Cockpit.vue:1276-1283`) but sits inside
`<details data-region="run-tools">` (`Cockpit.vue:1144`), which renders closed, so nothing with
that accessible name reaches the accessibility tree and the click times out at 300 s.

**Why.** `Cockpit.vue:356` records the ruling that the Run identity write surface lives inside
the closed "Career tools" disclosure, and the block comment above the door list says doors that
read rather than write stay outside it — which is why two other doors to the same URL
(`/training-runs/{run}/deck`) are unconditionally rendered: the run tab bar's `Deck` and the
"Where to go" list's `Run deck`. The walk was written when the identity surface was open.

**Evidence.** Session-private pair `PLAYWRIGHT_PORT=8187`, `PLAYWRIGHT_SCRATCH_DB` under the
session apparatus, JSON reporter: `expected: 0 unexpected: 1 flaky: 0`, `duration: 326466 ms`,
`status: timedOut`, `file: full-career-journey.spec.ts:176:68`, call log
`waiting for getByRole('link', { name: 'Edit this run\'s deck' })`. The page snapshot taken at
the failure shows `link "Deck"` and `link "Run deck"` both present and `generic "Career tools"`
collapsed.

**The pattern this closes.** Five blockers in one walk, one class — a locator or a
control-location assumption the shipped Cockpit no longer satisfies:

| # | Line | Assumed | Ships | Issue |
|---|---|---|---|---|
| 1 | `:114` | one `details` holding `input[name="team_name"]` | two, nested | KI-136 |
| 2 | `:128` | team name renders once | twice | KI-137 |
| 3 | `:133` | `CockpitIdentityCard` header | removed at `530d62b9` | KI-137 |
| 4 | `:150` | `Train` inside a training card | savebar on Training Detail | KI-138, fixed |
| 5 | `:176` | `Edit this run's deck` is rendered | inside closed `run-tools` | this entry |

Each fix exposed the next, which is the signature of a file written against a shape four parity
commits replaced rather than of four independent typos. The remaining steps of the walk have not
been read against the shipped screens at all.

**Fix — one re-baseline pass, not a sixth patch.** Read the whole walk against the shipped
screens in the shape `tests/browser/career-training-detail.spec.ts` took after the 2026-10-28
parity audit ("a re-baseline, not a weakening: every claim the old file made that still applies is
present"), seeded with the five rows above. The deck step should take the unconditional
`Run deck` door rather than opening a write disclosure the walk does not need to read.

**Proven by** `.scratch-uma/mvs_c29bb439b4eb461ab84682c2f1604577/corrections/journey-pass5-176.md`
and `.scratch-uma/mvs_c29bb439b4eb461ab84682c2f1604577/journey-run1.json`.

**RESOLVED 2026-10-30 by `83105a45`.** The recommended re-baseline pass ran: every step after `:145`
was read against the shipped screens and landed as one commit, rather than a sixth one-off patch.
The deck step now takes the always-rendered `Run deck` door in "Where to go", and it also became a
genuine write — it opens the picker's own collapsed disclosure (`Builder.vue:351`; a slot door only
re-queries with `slot`, it does not open the panel), equips a card, flags the slot owned, saves
through the savebar's `Save deck`, and reads the result back from storage. The assertions the old
steps made passed vacuously, because the builder draws all six slots whether or not a deck is
stored.

Four further stale locators fell out of the same reading, which is the confirmation the pattern
predicted:

| Line | Assumed | Ships |
|---|---|---|
| `:197` | one `Choose a card for Slot N` per slot | `Slot 6 · Friends`, and a filled slot draws `Replace the card in <slot>` (`SupportSlot.vue:241`, `TrainingRunController.php:349`) |
| `:218` | the save answers with a flash the walk can read | `Deck saved.` is a client-side banner that clears after five seconds (`Flash.vue:24`), so the walk proves the write by the redirect plus the reload read-back instead |
| `:232` | the race planner's heading is `Race planner` | `Race planner` is the eyebrow; the heading is `Plan the calendar` (`RacePlanner.vue:185-186`) |
| `:236` | `Skill Point coverage` renders on arrival | the panel sits inside the screen's one collapsed disclosure (`SkillsPlanner.vue:446-447`) |

Two doors were also re-pointed rather than removed: the Result screen's banking door is the
`Bank as a veteran` anchor to `runs.veteran` (`Result.vue:255`), and the Save Veteran submit's
accessible name is its own text, `Save Veteran` (`SaveVeteran.vue:412`). The Veteran screen prints
`umamusume.name` alone while the wizard echo joins the name with the card title
(`TraineeSelect.vue:575-579`, `SaveVeteranController.php:68`), so the walk derives the record name
instead of asserting the picker card's name against the record.

Green in a session-private pair: `PLAYWRIGHT_PORT=8187`, JSON reporter `1 passed`. Flow coverage
moves 2 of 5 to 3 of 5; the standing gaps are snapshot, import and save-veteran, which have
page-level specs only.
## KI-140 — FilterContractTest pins a support-card page size the controller stopped passing

**2026-11-10 status pass (S-RS-REMAINING-1 slice 0.3):** status -> CLOSED (d359e9d9 ancestor of HEAD). slice 1.2 proof: vendor/bin/pest tests/Feature/FilterContractTest.php --compact --no-coverage -> Tests: 35 passed (138 assertions), exit 0. d359e9d9 (2026-11-05, honour and clamp pageSize instead of narrowing it) reverted the default to SUPPORT_CARDS_PER_PAGE = 25 (SupportCardController) and the file's own page-size cases are green again. The assertion this entry named (cards.per_page 25) passes against the committed default.


**State:** CLOSED 2026-11-10 (S-RS-REMAINING-1 slice 1.2): SupportCardController clamps pageSize to
SUPPORT_CARDS_PER_PAGE = 25 (d359e9d9, ancestor of HEAD); `vendor/bin/pest tests/Feature/FilterContractTest.php --compact --no-coverage` → 35 passed, 138 assertions, exit 0.

**Defect.** `tests/Feature/FilterContractTest.php:127` asserts `/support-cards` renders `cards.per_page` 25.
`SupportCardController::index()` has passed `5` to its own `indexProps()` since `d6a27620` ("the wireframe's page
size, five rows"), so the assertion has been failing since that commit. Nothing in the two skill slices touches the
support-card surface.

**Why.** The test line was written when the shared `PageSize::DEFAULT` (25) was the surface's default; the support-card
slice then gave the surface its own default, which is the documented per-surface parameter, and this case was not
re-baselined with it.

**Evidence.** `php artisan test --compact tests/Feature/FilterContractTest.php` →
`Failed asserting that 5 is identical to 25` at `FilterContractTest.php:127`; the controller's `index()` passes 5
(`app/Http/Controllers/SupportCardController.php:42-45`). Not reproduced in isolation against an earlier commit
because the file carries a peer session's uncommitted page-size cases, which this slice does not stage.

**Closure.** Re-baseline the assertion to the committed default (or to `?pageSize=25`, which the surface still honours)
and note the change in that slice's hand-off. Not fixed here: the file is peer-dirty and the failure is unrelated to
the skill detail.

## KI-142 — the pager renders two range wordings, and the dash form slips past the copy gate that bans it

**2026-11-10 fix landed (S-RS-REMAINING-1 slice 1.5, `62f43094`):** both halves closed per this entry's own closure paragraph, with one recorded amendment to its evidence: after filing, `6ef88715` (2026-11-02) had re-pinned the five word-form assertions to the en dash ("no assertion relaxed"), so at this pass every pin agreed with the dash and the only remaining defect was the D-79 ban the dash violates. The component now prints `Showing {{ from }} to {{ to }} of {{ total }} {{ noun }}` again, the docblock example with it, and all six pins (data-table.spec.ts:166 plus the five `6ef88715` re-pins in database/skills/support-cards) read the word form, so the copy rule and the specs agree. The gate half: `renderedDashLines()` now runs its source through `decodedCharacterReferences()`, which decodes `&#8211;` / `&#8212;` (and the `&#x2013;` hex spellings) before the dash sweep, so the entity spelling can no longer hide a banned glyph. Proving commands: the non-vacuity pair - entity form restored in the component made `ships no em dash or en dash in rendered copy` RED with `resources/js/components/ui/Pagination.vue => [43]`, and the word form is GREEN, `vendor/bin/pest --compact --filter=RenderedCopyHygiene` -> `Tests: 8 passed (38 assertions)`; the browser half on the session-private harness: `npx playwright test tests/browser/data-table.spec.ts --grep "pagination names the range"` -> 1 passed, database/skills/support-cards `--grep "states the page"` -> 1 passed each; `npm run typecheck` (vue-tsgo && tsc) exit 0; `npm run build` exit 0; `npm run lint:ui` 500 findings with zero in the changed files; PHPStan on the gate file 6 errors, byte-count identical to the pre-change file (all six are the Pest-DSL magic-method class the file already carried; the new helper adds none).


**State:** TERMINAL — KI-142's duplicate block (4581-4622) removed; this entry's body records S-RS-REMAINING-1
slice 1.5 (`62f43094`) as landed; no further change this pass.

**Defect.** `resources/js/components/ui/Pagination.vue:62` prints the range with an en dash — the page reads
`Showing 1–25 of 410 slots` — while five browser assertions across three specs pin the word form:
`tests/browser/database.spec.ts:346`, `:373` and `:417` (the race database), `tests/browser/skills.spec.ts:146`
and `tests/browser/support-cards.spec.ts:205`. The single assertion that pins the dash is
`tests/browser/data-table.spec.ts:166`. Both wordings cannot ship, so the component now satisfies one spec and
fails five. The dash is also the glyph the copy rule forbids in shipped text (D-79, enforced by
`RenderedCopyHygieneTest`), and it reaches a Trainer because the source spells it as the character reference
`&#8211;`: the gate's sweep matches the literal characters `\x{2013}` and `\x{2014}` on a source line, so an
entity-written dash is invisible to it. That is the second half of this entry — a copy ban with a hole in the
instrument that polices it.

**Why.** `78b0f4e4` ("feat(veterans): bring the library to HFW parity") changed the line from
`Showing {{ from }} to {{ to }} of {{ total }} {{ noun }}` to the `&#8211;` form and recorded the reason as
"byte-identical (range wording restored to the en dash the data-table spec pins)". True of
`data-table.spec.ts:166`, and the same commit did not re-baseline the five assertions that pin the word. The
parity pass then read the three Races failures as a peer's uncommitted edit, which they are not: the wording
is committed.

**Evidence.** Two reproducible commands, both on a session-private harness
(`PLAYWRIGHT_PORT=<port> PLAYWRIGHT_SCRATCH_DB=.scratch-uma/<session>/browser-<port>.sqlite`).
`npx playwright test tests/browser/skills.spec.ts tests/browser/support-cards.spec.ts tests/browser/data-table.spec.ts`
→ `2 failed, 41 passed`, the two failures being `skills.spec.ts:139` and `support-cards.spec.ts:198`, both
"states the page it is showing", and `data-table.spec.ts:166` green in the same run.
`npx playwright test tests/browser/database.spec.ts --grep "race"` → the three Races cases fail with
`Received string: " Showing 1–25 of 410 slots Page 1 of 17"` against `/Showing \d+ to \d+ of \d+ slots/`.
Attribution: `git show 78b0f4e4 -- resources/js/components/ui/Pagination.vue` carries the `-`/`+` pair, the
removed line reading `Showing {{ from }} to {{ to }} of {{ total }} {{ noun }}` and the added line the
`&#8211;` form, and none of the seven parity commits touches `Pagination.vue`.

**Closure.** Choose one wording and re-baseline the other side. The dash is the form the copy rule forbids, so
the expected resolution is the word form in the component plus `data-table.spec.ts:166` re-pinned to it, after
which the three Races cases, the skills case and the support-cards case go green together. The gate half closes
by widening `renderedDashLines()` to decode numeric character references before matching, or by failing on the
`&#8211;`/`&#8212;` spellings directly — a source-level reading of the rule is what let the entity through.
Neither half is fixed here.
## KI-144 — The `Career tools` disclosure on the cockpit still hosts v2.1.0 write surfaces that have no door of their own

**State:** CLOSED 2026-11-01 by the erratum below, which names each write surface's door. It was filed
OPEN on 2026-10-31 during the career-screens HFW parity pass, from a side-by-side of the rendered
cockpit against `cockpit-unity-cup.html`.

**Defect.** The cockpit's `▼ Career tools` disclosure (`resources/js/pages/Career/Cockpit.vue`, the `<details
data-region="career-tools">` block) carries four write surfaces that belong on screens of their own: the run
identity form (rarity, potential level, aptitudes, growth rate, stat targets, skill points, notes), the turn
correction form (the five stats, SP, energy, fans, mood, outcome, origin note), a delete-turn action and a
delete-run action. Two of its other sections are redundant with regions that already exist above it: the `Actions`
grid duplicates the action grid the page already renders, and `Races in this run` duplicates the `RunRaceStrip` the
cockpit's left column already renders. The wireframe's cockpit ends at "Where to go"; nothing of this kind is drawn
below it.

**Why.** The disclosure is the interim home for the writes that `Runs/Show.vue` owned when that screen was retired
in F2 (2026-10-09): its forms had to go somewhere, and the cockpit was the somewhere. v3.x's separation — the
cockpit is a read of the run plus one action, and write surfaces live on the desks that own them — arrived
afterwards, and the retirement was never scheduled. Nothing in the plan's slice list carries it, so the disclosure
reads as a design decision to a later session rather than as an unfiled debt.

**Evidence.** `cockpit-unity-cup.html` has no region below "Where to go". The disclosure's own markup carries the
four forms; `Cockpit.vue` renders both the action grid and the race strip outside it as well. Two
`career-cockpit.spec.ts` cases that reach into it fail in this tree for the same reason and were proven
pre-existing against `HEAD` before this entry was filed: `names every absent value and refuses to rank until Energy
is entered` (the `Actions` heading the disclosure replaced is not a heading any more) and `records Energy through
the cockpit correction and then marks one action` (the correction form's disclosure is closed on load, so the click
times out).

**Closure.** Build the door for each write surface first, verify each by walking it, and only then delete one
section of the disclosure at a time — deleting the disclosure before the writes have homes makes the writes
unreachable, which is a data-loss bug rather than a fix. The doors are: `GET/POST /training-runs/{run}/settings`
(run identity), `GET/POST /training-runs/{run}/turns/{turn}/edit` (turn correction) and `DELETE
/training-runs/{run}` (run deletion, on its own confirmation page). The redundant `Actions` and `Races in this run`
sections can go as soon as the disclosure's own copy is settled. Filed rather than fixed here: the three new
screens are outside the parity slice's scope, and the routing of four writes onto three doors is a decision, not a
layout change. The slice spec is filed in `docs/research-scratch/PROCESS-PLANS.md` as **Slice 6b —
Retire the Career tools disclosure**.
*Erratum 2026-11-01.* Three sentences above are stale and are preserved rather than rewritten. The
`Career tools` disclosure is gone: `grep -c "career-tools" resources/js/pages/Career/Cockpit.vue` returns 0, which is
`C6b.11`'s deletion, and its four write surfaces took the doors landed in `6b5f45da`, `60ec3143`, `bb222846` and
`6f33ffc0`. The `Actions` grid is gone in `202e8753`. And "`Races in this run` duplicates the `RunRaceStrip` the
cockpit's left column already renders" stopped being true in `3d8c5ee2` (C6b.5), which removed the mount and left its
spec behind; that absence is now its own entry, KI-147. Where each surface went, since this entry's whole claim was that they had
no door: the run identity form to `runs.settings` at `/training-runs/{run}/settings` (`6b5f45da`, C6b.1),
the turn correction to `runs.turns.edit` at `/training-runs/{run}/turns/{turn}/edit` (`60ec3143`, C6b.2),
run deletion to its own confirmation page at `/training-runs/{run}/delete` (`bb222846`, C6b.3), and the
team-state write to `runs.team` at `/training-runs/{run}/team` (`6f33ffc0`). The `Actions` grid the
disclosure duplicated is gone in `202e8753`, and the `Races in this run` section it also carried left
earlier. Closure condition met on the four writes; the copy the retirement left unsettled on the screen
spec is the residue, and it is a spec edit rather than a door.

## KI-145 — `npm run lint:ui` reports 282 arbitrary values against the recorded 219 baseline, and the debt is peer-owned

**State:** TERMINAL — peer-owned lint debt: `npm run lint:ui` reports 282 arbitrary values against the recorded 219 baseline; 63 findings were added after the baseline, all on files outside this tree. AGENTS.md §9 treats that list as deferred debt with a named intent; clearing it is the peer's pass, not this one. The figure was named in `da59bdac` and `202e8753` before this entry existed. [S2 P6 2026-11-17: index records CLOSED after re-measurement: 207 arbitrary-value findings vs the 209 baseline, 516 total across eight rules, exit 0; this body keeps its filed status as history.]

**Defect.** `node tools/ui-framework-check.mjs` fails with `arbitrary-value count 282 exceeds baseline
219`, so `npm run lint:ui` is red on every checkout carrying the 63 findings added since the baseline was
recorded. The gate refuses a new arbitrary value per named file, and it is right to: `AGENTS.md` §9 calls
that list deferred debt with a named intent, not a place to add.

**Why it is filed rather than fixed.** `da59bdac` states the pair and adds none - "npm run lint:ui:
unchanged at 282 against the 219 baseline, and this diff adds no arbitrary value" - and `202e8753`
re-measures it with `Cockpit.vue`, `ScenarioDetail.vue` and `TeamEdit.vue` carrying no finding of their
own. Two passes have now run against a red gate without being able to attribute their own share.

**Evidence.** The failing run prints `ui-framework-check: 585 finding(s)` with the `debt-increase` line
naming 282 against 219; `202e8753`'s body records that the 63 over baseline sit in 31 other files, among
them the peer-dirty `pages/Dashboard.vue`, `layouts/AppLayout.vue` and
`components/support/CardPicker.vue`.

**Closure.** Whoever owns those 31 files either removes the added values or enumerates each one into
`tools/ui-lint-baseline.json` and bumps `count` in the same commit. Raising the baseline is the owner's
call: §2 escalation 4 bars an agent from editing the bar to pass a check. What this entry does not
establish: whether the non-arbitrary findings in the 585 gate anything independently, since the run's
failing line is the `debt-increase` one.

## KI-146 — `veteran-compare.spec.ts` addressed a card grid the library no longer renders; seven cases were stale

**State:** CLOSED by `da59bdac` (2026-11-01). Filed retrospectively 2026-11-01, because that commit's
subject and body both name KI-146 and no entry held it.

**Defect.** Seven cases addressed a `listitem` and a link labelled `Compare this career`. The veterans
library moved from cards to table rows in an earlier commit, and its row door is labelled `Compare` and
goes to `legacy.compare`. The cases could not pass on the page as shipped.

**Closure, in the repair commit's own words.** "KI-146 repaired, the seven stale cases: every one
addressed a `listitem` and a link labelled 'Compare this career'... The entry path is now one helper,
openComparison, that ticks the library boxes and takes the counting door. Two cases asserted controls that
no longer exist anywhere and were retargeted rather than deleted."

**What closure does not cover.** The two retargeted cases are named by role in that body, not by title,
so a later reader wanting them goes to the diff. The comparison-door copy fix that travelled in the same
commit is a separate concern recorded there: the door now tells the Trainer to tick careers on the
library, because it leads to the Legacy Lab's comparison of recorded selections.

## KI-147 — `career-race-strip.spec.ts` walks a race strip the cockpit stopped rendering, and five of its six cases fail

**State:** TERMINAL — cockpit surgery (`3d8c5ee2`, C6b.5) intentionally deleted the `<RunRaceStrip>` mount from `Cockpit.vue`; `career-race-strip.spec.ts` targets a removed surface. Disposition (delete the spec or repoint it at its replacement desk) is a separate Career-domain slice, not this pass.

**Defect.** `3d8c5ee2` ("fix(cockpit): remove the Races-in-this-run section (C6b.5)") deleted the `<RunRaceStrip>`
mount from `resources/js/pages/Career/Cockpit.vue` and left `tests/browser/career-race-strip.spec.ts` entering at
`/training-runs/{run}/cockpit` to read the three regions that mount rendered. Five of the file's six cases fail:
`replaces the catalogue grid with three run-scoped regions` (`region "Races in this run"`, spec line 71),
`keeps an entered race in the run region and out of the list ahead of it` (`button "Details and actions for…"`,
line 107), `says so when there is no turn being decided, and prints no figure it cannot source` (the
`No race on this scenario's calendar falls at turn 2.` sentence, line 155),
`walks the strip links from the keyboard with a visible focus ring` (300 s waiting for
`link "Open Race Decision for turn 12"`, line 186), and `holds the left column at 320px and at a 200-percent width
without sideways scroll` (`region "Recorded in this run"`, line 221). The sixth,
`passes an axe scan at WCAG A and AA`, passes because it never names a strip landmark.

**Why.** A removal that ships without its spec is worse than a red test, because the orphaned assertions start
succeeding on absences. The mobile-order pair at `career-race-strip.spec.ts:227-230` measures the `Actions` heading
that `202e8753` retired, and its `?? 0` fallback answers a missing element with a passing number. The surgery's own
retarget of those lines was therefore reverted rather than committed unverified: an edit that cannot be measured is
not a fix, and the case is dead upstream of it either way.

**Evidence.** `git show --stat 3d8c5ee2` prints one file, `resources/js/pages/Career/Cockpit.vue`, 76 deletions, no
test. `git show 6f33ffc0:resources/js/pages/Career/Cockpit.vue` contains no `<RunRaceStrip` and no
`Races in this run`, and `git merge-base --is-ancestor 3d8c5ee2 6f33ffc0` succeeds, so the absence predates the
surgery that measured it. `grep -rn "import RunRaceStrip" resources/js` returns nothing: the component is mounted by
no page, and its only mentions left are comments at `RaceCalendarNote.vue:4` and `Cockpit.vue:225`. Measured run:
`PLAYWRIGHT_PORT=8152 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/cockpit-v3-surgery/browser-8152.sqlite npx playwright test
tests/browser/career-race-strip.spec.ts tests/browser/grand-concert-panel.spec.ts` → 5 failed, 7 passed, 9.7m, with
`grand-concert-panel.spec.ts` 6/6.

**Closure.** Three dispositions, none evidenced and none chosen. The entry exists because the choice is
open, not because one is preferred; a Career-domain slice decides.

- (a) **Restore the mount.** `RunRaceStrip.vue` is intact and imported by nothing, and the cockpit still
  receives the payload it renders (`Cockpit.vue:226` declares `raceStrip`, `:562`'s `raceCount` reads
  `run`, `:1011` prints it), so the strip returns with an import and a mount. The follow-up brief names
  `races`, `recorded` and `pending_turn` among that payload's keys; those three are NOT verified here,
  because this docs pass opened no source file to check them.
- (b) **Repoint the spec.** Keep the strip off the cockpit and move `career-race-strip.spec.ts` to
  whatever surface now carries the race data. The candidates this pass can name are `runs.timeline` and
  the `/scenario` page's team-race facility; neither is established as the owner, and the mobile-order
  pair at `:227-230` gets rewritten against whichever block the page actually carries.
- (c) **Delete the facility.** Remove `RunRaceStrip.vue`, the `raceStrip` prop and
  `career-race-strip.spec.ts` together. This is the only option that must move a live reader first:
  `raceCount` consumes the payload to print one figure at `:1011`, so the prop cannot go while that row
  does.

The revert in `05da0924` stands under all three: the case dies upstream of the mobile-order pair on a
missing strip region, so any edit to those lines is unverifiable until a disposition is chosen.

## KI-148 — Four Form Counted rows leaked into the dev DB (data-hygiene, purged)

**State:** RESOLVED (purged) 2026-11-02. Four rows (Form Counted 1..4, ids 68-71, external_ref null,
no pipeline source) leaked into the dev database from a test run and rendered at
/database/trainees?search=Form%20Counted with live detail URLs. The screens did not distinguish them
from real trainees.

**Why not a code defect.** The read path is correct: CatalogRosterTreeTest.php:219 intentionally creates
trainees without external_ref via factory and asserts they render. A read-path filter on
external_ref IS NOT NULL would break that test and any legitimate trainee-creation flow. The audit's
proposed remedy (F-08) was therefore wrong; the correct remedy is data-hygiene (purge the rows), which
was applied in this pass (4 deleted, 0 remaining).

**Closure.** Purged via direct delete on the dev DB. No code change. Read path unchanged. Entry recorded
for durability so a future reader understands why the read-path filter cannot be used.


## KI-149 — `.card > h2` type step went 15 to 16px globally, and thirteen screens are unmeasured for it

**State:** TERMINAL — residual measurement task, not a defect. `.card > h2` and `.empty h2` raised 15→16px in `resources/css/app.css` (a global step; a utility cannot beat rule specificity); thirteen screens unmeasured, sampling is a separate pass.

**What changed.** The type-scale finding (AUD-20261101-001 F-01) was fixed by raising `.card > h2` and
`.empty h2` from 15px to 16px in `resources/css/app.css`, because a utility class cannot beat the rule
specificities (0,1,1 vs 0,1,0). That is a global step, not a Dashboard-only one.

**What was measured.** Dashboard (`<main>` font sizes 12/14/16/28 after the change) and Career
Preflight. Legacy was eyeballed in the same pass but not measured.

**What was not.** Any other page whose `.card` has a direct `h2` child: every Database area page,
Career Cockpit / Result / DeckSelect, Veterans Index / Show / Compare, Legacy Index / Compare /
Builder, Review, Preferences, Help, Skills.

**Why it is filed rather than fixed.** A 1px step on a heading is unlikely to reflow anything, but
"unlikely" is not measured. Sampling those screens at 320/768/1280 for row wrapping and card heights
is its own task.

## KI-150 — Page-level `position: sticky` is unavailable under the shell's container context

**State:** TERMINAL — option 3, ruling 8B withdrawn: keep no page-level sticky. `AppLayout.vue:616` puts `@container` on the canvas (`container-type: inline-size`), which ends `position: sticky` for descendants; dead declarations removed and the constraint stated at its declaration site. Not a defect to fix this pass.

**What.** `AppLayout.vue:616` puts `@container` on the canvas, which is `container-type: inline-size`
and is load-bearing for the responsive grid system every page uses. Containment ends `position: sticky`
for descendants: a `sticky` element inside it never paints pinned, because its scrollport is the
container rather than the viewport.

**What this changes.** No page may rely on a page-level sticky bar pinned to the viewport. `sticky`
inside a page's own `overflow-*` scrollport is unaffected — that element is its own scrollport, and the
matrix cells in `Veterans/Compare.vue` rely on exactly that and still work.

**Options, none taken yet.**
- Relocate the container context off `main` — every `.g-*` page depends on it, so this is a shell
  refactor with the widest blast radius in the app.
- Switch the grid from container queries to `@media` — a larger refactor of the grid CSS.
- Keep no page-level sticky. This is the current choice: the dead declarations are removed and the
  constraint stated where they were.

**Where it bit.** `Review/Index.vue` carried a bare `sticky bottom-0` pager; removed in pass 5
(AUD-20261102-021 F-04).
## KI-141 — the Build target step carries two `title`-only reasons the wizard parity gate bans

**2026-11-10 fix landed (S-RS-REMAINING-1 slice 1.6):** both `title=` reasons moved to the shipped pattern. `BuildTarget.vue`'s totals block now renders `AbsenceValue compact` with the same sentences as the old tooltips' `reason` props ("No total is printed because at least one of the five targets is still empty." and "This repository stores no sample-build column, so the published sample total cannot be sourced."), so the reasons are the disclosures' accessible names rather than mouse-only strings; the only remaining `title=` in the file is the `<Head title>` (the document title, which the parity case does not count). Proving commands: `npx playwright test tests/browser/wizard-parity.spec.ts` on the session-private harness (`PLAYWRIGHT_PORT=8154 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/rs-remaining-1/browser-8154.sqlite`, fresh `npm run build` exit 0) -> `27 passed, 1 failed`, the one failure no longer the target step (case 8, "target: no artifact vocabulary, no dark variants, no horizontal overflow", is `ok` in the run) but a NEW deck-step finding filed as KI-159 below; `npm run typecheck` (vue-tsgo && tsc) exit 0. The KI's own named failure mode is closed; the deck red is a different surface, pre-existing since `569f47e3` (2026-11-07), not touched by this slice.


**State:** CLOSED 2026-11-16 — S-RS-REMAINING-1 slice 1.6: both `title=` reasons moved to the shipped AbsenceValue pattern (`BuildTarget.vue:503`, `:511`); only remaining `title=` is `<Head title>`. `npm run typecheck` exit 0; wizard-parity deck case re-ran green, the single failure is pre-existing KI-159, not this slice.
`D:\Projects\td-5cb6eeb9`. The gate ran the six wizard specs; this is its only failure and it is not this slice's.

**Defect.** `resources/js/pages/Career/BuildTarget.vue:503` and `:511` put the reason for an unrecorded target total
into `title=` on non-interactive elements — the `<span>` beside the total, and the `N/A` cell itself.
`tests/browser/wizard-parity.spec.ts:104` counts `title=` on every non-interactive element of every wizard step and
requires zero, because a tooltip is reachable with a mouse and by nothing else.

**Why.** `868c173c` ("fix(career): N/A + title on unrecorded target figures (F-1)") wrote the pair while `title` was
still the documented channel. `DESIGN.md` §5's 2026-10-17 amendment retired it ("the reason now renders through
`AbsenceValue`'s disclosure or as visible prose beside the marker"), and the parity sweep has not run over the target
step since, so the regression stayed invisible across two slices.

**Evidence.** The six-spec run's tail: `1 failed [chromium] › tests\browser\wizard-parity.spec.ts:85:9 › setup wizard
sweep › target: no artifact vocabulary, no dark variants, no horizontal overflow — Error: title= on non-interactive
elements, Expected: 0, Received: 2`, with `70 passed (3.7m)`. Attribution is not `5cb6eeb9`:
`git merge-base --is-ancestor 868c173c 5cb6eeb9^` returns true, and the two lines are untouched by this slice's diff.
The failing case's own DOM snapshot is at `test-results/wizard-parity-setup-wizard-f15ed-…-chromium/error-context.md`.

**Closure.** Move both reasons to the shipped pattern — a visible sentence beside the marker, or an `AbsenceValue`
disclosure, the way `TraineeProfile.vue` states its growth and base-stat absences — then re-run
`npx playwright test tests/browser/wizard-parity.spec.ts`. Not fixed here: the target step is outside the
trainee-profile slice's file set, and the dispatch that produced this finding bars editing it in this pass.

## KI-143 — `review-detail.spec.ts` describes a queue that renders `CandidateForm variant="row"`, and no caller exists

**2026-11-10 fix landed (S-RS-REMAINING-1 slice 1.7, `76a08984`):** the retirement branch this entry's closure names as one of two options. A tree-wide grep (`grep -rn 'variant="row"\|variant: .row' resources/js`) returns no caller, the queue links to the detail page (`Review/Index.vue:3` comment), and `review.spec.ts` already asserts "no queue row carries a verdict form", so the row variant and its two branches (the Resolve button block and the grid caption row) are deleted; `CandidateForm` now renders the savebar shape only, and its `accented`/`defaultExpanded` props went with the queue-row collapse they served. `Review/Detail.vue` drops the three now-dead bindings. The spec header now states the truth: the savebar is the only shape that renders anywhere, the row assertions live as the queue's no-form claim, and the retirement is named with its date. One adjacent defect found and fixed in the same file while proving the slice: `:aria-busy="form.processing"` rendered `aria-busy="false"` on a cold load (Vue enumerates the attribute), so the case at :101 that asserts zero `form[aria-busy]` was red at HEAD before this slice; the binding is now `:aria-busy="form.processing ? 'true' : undefined"`. Proving commands: `npx playwright test tests/browser/review-detail.spec.ts` -> `7 passed (44.6s)` on the session-private harness after a fresh build; `npm run typecheck` exit 0. Two REDS in the same run classified pre-existing by baseline reproduction with this slice stashed and HEAD's bundle: `review.spec.ts:126` ("the pager is still at the bottom of the viewport after scrolling") and `:307` (wireframe region order) fail identically at HEAD; see KI-147's class (the race-strip spec family) and they are not touched by this slice.


**State:** CLOSED 2026-11-16 — S-RS-REMAINING-1 slice 1.7 (`76a08984`): variant row removed from the review-detail surface; `npx playwright test tests/browser/review-detail.spec.ts` → 7 passed, exit 0; `npm run typecheck` exit 0.

**Defect.** `tests/browser/review-detail.spec.ts:15-18` states that the row shape "still ships, on the QUEUE,
where `CandidateForm` renders `variant="row"`; those cases moved to `review.spec.ts` (see the block at its
foot)". `resources/js/pages/Review/Index.vue:3` names `CandidateForm` only in a comment ("FQ-10: `CandidateForm`
renders on `Review/Detail.vue`; the queue links to it instead"), and `Review/Detail.vue:311` is the component's
only rendered call site, with `variant="savebar"`. Nothing renders the row variant.

**Why.** The sentence was written when the queue drew the form per row. `FQ-10` moved the verdict form to the
detail page and the comment was never re-baselined. The pass that then declared the prop
(`CandidateForm.vue:21-30`) made the variant resolve instead of warning, which removes the last symptom without
creating a caller, so nothing surfaces the discrepancy.

**Evidence.** `CandidateForm` appears in four places under `resources/js`, three of them prose; the one element
is `Review/Detail.vue:311`. No `variant="row"` string exists anywhere in `resources/js`. The `:15-18` claim is
therefore the only assertion in the tree that the row shape ships anywhere.

**Closure.** Say which is true. Either correct the spec header to state that the row variant is unrendered (and
say where the row-shape cases actually live, if they survived the move), or retire the variant and its two
branches if `FQ-10` meant the queue shape is gone for good — then re-run
`npx playwright test tests/browser/review-detail.spec.ts`. Filed rather than fixed here: the sentence describes
another page's behaviour, and choosing between "keep a dead variant" and "delete it" is a decision rather than a
typo fix. The `variant` prop added by this pass does not create a caller and does not settle the question.

## KI-152 — Catalog Show does not render character_cards.base_stats / .growth_rates even when populated

**State:** CLOSED 2026-11-16 — `CatalogController` passes `base_stats`/`growth_rates` (`app/Http/Controllers/CatalogController.php:421-422`) and `Catalog/Show.vue` renders both as conditional table cells keyed off `statOrder`; `npm run typecheck` exit 0.

**Why not fixed here.** Out of scope of the trainee-profile slice; a separate plan should align the catalog detail surface. The audit observation that "catalogue stores no base value or growth row" (Database pass-2) becomes stale after ADR-0030 and should be corrected in `docs/research-scratch/AUDIT-AND-VERIFICATION.md`, section `## audit-corrections.md` (formerly `AUDIT-AND-VERIFICATION.md` §audit-corrections.md), or the audit report when the follow-up lands.

**Closure.** Update `CatalogController` and `Catalog/Show.vue` to read `base_stats`/`growth_rates` and render them, mirroring the trainee profile conditional rendering.

## KI-151 — Dashboard type-scale drift is still open (Dashboard-F-01) - FILED 2026-11-03

**State:** TERMINAL — cross-cutting type-scale pass (`--text-kpi` feeds `KpiCard`, the Timeline value and
the SkillsPlanner value; Dashboard headings carry a step off the four-tier scale). Filed as Dashboard-F-01
on the 2026-11-01 audit; Slice A-G dispatch scoped it out. One pass sets the KPI/timeline/planner step
against DESIGN.md's four tiers and re-measures the thirteen screens.

**Why not fixed here.** A type-scale change to a shared token reaches three components and every
screen that composes them; it is a cross-cutting pass, not a one-file correction, and the
Slice A-G dispatch explicitly scoped it out.

**Closure.** One pass that sets the KPI/timeline/planner step against DESIGN.md's four tiers,
re-measures the thirteen screens the 15->16px change touched, and records the before/after on
the Dashboard and the two composing components.

## KI-153 — A `.vue` edit round trip can silently convert a file to CRLF, and PCRE `$` then fails tests that never touched it

**State:** CLOSED 2026-11-05 in the same pass that found it. The guard is
`tests/Feature/LineEndingGuardTest.php`.

**Renumbered from KI-152.** This entry was filed as `KI-152` and a peer session filed a different `KI-152` (the catalog `base_stats`/`growth_rates` render gap) the same day; the register never reuses an existing number, so the later of the two moves. This one is the later.

**Defect.** `.gitattributes` declares `* text=auto eol=lf`, and `core.autocrlf` is `true` on this host. A pass
that rewrites a `.vue`/`.ts`/`.json` file — a scripted `read_text`/`write_text` round trip, or a patch anchored on
a CRLF-matching line — can leave the working copy on CRLF while the index normalises to LF. `git` then emits only
`warning: in the working copy of '<file>', CRLF will be replaced by LF the next time Git touches it`, which reads
as cosmetic and appears on files the pass did not intend to change at all.

It is not cosmetic. Tests that read a source file and match an anchored pattern are sensitive to it: PCRE `$`
without `/D` matches before a final newline but **not** before `\r`, so `/^\s*Ruleset version:$/m` passes against
LF bytes and fails against CRLF bytes of the same content. Measured on 2026-11-05: twenty-one files were converted
by one pass, and `RulesetVersionVocabularyTest` plus `ScenarioMetadataTest` went red against a change that had not
touched either subject. Both were misread as peer-owned regressions before the line endings were checked.

**Why it went unnoticed.** `git status` reports the file clean, because the index normalisation means the CRLF in
the working copy produces no diff. The failure appears only in a test that reads the working copy — which is
exactly the class of test this repository uses heavily for copy and vocabulary gates.

**Closure.** Normalise the working copy (`replace "\r\n" -> "\n"`) and keep
`tests/Feature/LineEndingGuardTest.php`, which walks `resources/js`, `resources/views`, `tests`, `app`, `config`,
`database` and `routes` for `.php`/`.vue`/`.ts`/`.json`/`.css`, fails on any `\r\n`, and asserts a `>500` file floor
so a sweep that reads nothing cannot pass. The eleven files it additionally found were pre-existing
`core.autocrlf` checkout artefacts with no diff against `HEAD`; normalising them was a git no-op, proven by an
unchanged `git diff --stat HEAD`.

## KI-154 — The `Spirit Bursts` scenario widget is hardcoded absent, so a run that records both burst tallies reads `N/A`

**State:** **RESOLVED at `5e39a1f0`** (2026-11-10). Filed 2026-11-09 during the Scenario detail HFW
build; found by data-flow check against run 7 (the seeded canonical walk), not by a test.

**Closure.** `scenarioSection()` now fills `spirit_bursts` from `$team['combined_bursts']`, the same
accessor the bands panel and the header strip already read, and keeps every key with no stored
reading absent. Two tests pin it in `tests/Feature/UnityCupPanelTest.php`: one asserts `11` on a run
with both tallies (and that the bands placement agrees), the other asserts the absence when only one
tally is recorded. Both were verified non-vacuous — the first fails on the pre-fix code at exactly
the fixed line. The full call-site sweep that produced this shape is
section `## ki-154-scenario-widget-sweep-2026-11-10.md` of `docs/research-scratch/SLICE-RECORDS.md`; it also records that **six of the seven
labelled widget keys** were `null`, and that only this one had a recorded value behind it
(`grade_points` and `shop_coins` have no stored reading, so they stay absent by design).

**What closure does not cover.** (a) `UnityCupPanel.vue:324` still renders a bare `N/A` in a
`<span title>` rather than through the shared absence component — a different file, different
mechanism, and a separate register row (KI-157). (b) The `+30` attribution at
`UnityCupPanel.vue:128-131` (KI-155) and the `15/15/20/20` caveat at `:370` (KI-156) are
content-correctness defects, untouched by this fix. (c) The underlying shape — one figure computed
in two payloads from one run — remains; the sweep's last section names it as a structural risk
rather than a defect.

---

**Original report, preserved.**

`ScenarioSectionBuilder::scenarioSection()` filled every scenario widget with the same expression
(`app/Services/Career/ScenarioSectionBuilder.php:84`):

```php
$values[$widget] = $widget === 'team_rank' ? $team['rank'] : null;
```

`team_rank` is the one resource that fills; every other key in `config/scenarios.php`
`scenarios.*.widgets` is written as `null` regardless of what the run recorded. For Unity Cup that
means `spirit_bursts` — the one other widget the scenario declares — always renders as the
`ResourceMeter`'s unrecorded state.

**Why it is wrong, not just absent.** The same payload carries the figure. Run 7 records
`spirit_bursts_count = 6` and `extreme_bursts_count = 5`, and
`TeamPanelBuilder::teamSection()` already computes `combined_bursts = 11` and
`burst_band = "10–12"` from them. So one page prints `Spirit Bursts: N/A` in its widget row and
`This run: 11 bursts combined, inside the 10–12 band` in the bands panel below it. The comment above
line 84 states the intended rule correctly — "A scenario resource with no recorded reading is a
named absence rather than a zero" — and the code does not implement it: an unrecorded reading and a
recorded one are both `null`.

Measured payload on run 7:

```json
{"widgets":["team_rank","spirit_bursts"],
 "widget_values":{"team_rank":"S","spirit_bursts":null},
 "combined_bursts":11,"burst_band":"10–12"}
```

**Why the audit did not catch it.** The round-7 audit's run (id 3) records no bursts at all, so
`N/A` was true there and was recorded as an honest absence. The defect only appears on a run that
has the tallies, which is what the seeder-imported run 7 supplies.

**Closure.** Fill `spirit_bursts` from the same value the bands read, `$team['combined_bursts']`,
and leave the `null` default for any key the run genuinely has nothing for. Acceptance is a payload
assertion that `widget_values.spirit_bursts` equals `combined_bursts` on a run with both tallies,
plus a rendered assertion that the meter prints `11` rather than `N/A`. Not fixed here: the HFW and
the two verification passes that surfaced it are documentation-only and change no code.

*Surfaced in `docs/design-research/scenario-detail-hfw-2026-11-09/VERIFICATION.md`, which labels the
tile a defect in the drawing rather than reproducing the absence as if it were honest.*

## KI-155 — The `Team Ranking Bonus: All Attributes +30` line attributes the figure to the team rank; the corpus says it is the league-placement bonus

**State:** **RESOLVED at `990bdc7d`** (2026-11-10). Filed 2026-11-09 during the Scenario detail HFW reference pass.

**Closure.** The provenance note now says the figure is the **league-placement** bonus, names the
published ladder's +30 band for 6th-10th, cites `docs/research/flows-career-workspace.md:232`, and
states that this build stores the placement but no ladder, so the line repeats the client's observed
figure rather than computing one. The render gate still keys on `rank === 'S'` — that is where the
observation was recorded, not a claim that the rank causes the bonus — and the comment above it says
so. Pinned by `tests/Feature/UnityCupPanelTest.php` ("attributes the +30 to league placement"): the
case asserts the new wording and asserts the refuted phrases cannot return, verified red-on-revert
(`1 failed, 9 passed`) and green after (`10 passed, 235 assertions`).

**Defect.** `resources/js/components/scenario/UnityCupPanel.vue:128-131` carries the provenance note
for the `+30` line:

> "Seen beside the Rank S emblem in the recorded run (client tooltip). That the bonus binds to the
> rank rather than the league standing is inferred from screen position, so it is Estimated, not
> Confirmed (run report §1.8, §7.5)."

`docs/research/flows-career-workspace.md:232` records the opposite reading and states it as verified:

> "The client prints a `Team Ranking Bonus: All Attributes +30` tooltip beside the Team Rank emblem,
> and that figure is the **league-placement** bonus, not a reading of the rank letter: the published
> ladder pays 2nd-5th +50, 6th-10th +30, 11th-15th +20 and 16th-20th +10, and the recorded run's 8th
> place sits in the +30 band."

The figure is right for this run — 8th place is in the 6th-10th band — and the attribution the panel
prints is the one the corpus refutes. The `Estimated` badge is therefore right about the confidence
and wrong about the subject: what is uncertain is the ladder's exact edges, not whether the bonus is
placement-keyed.

**Not the same ladder as the vendor table.** `SCENARIO-PUBLISHER-REFERENCES.md:1093` carries a second,
differently-shaped table (`F +2 All Stats … S +5 All Stats and +1 Hint Level`) described as "bonus
granted on each increase of overall team rank". That is a promotion reward keyed to the rank change,
not the standing bonus the client prints beside the emblem. A fix must not substitute one for the
other.

**Closure.** Re-word the note to name the league-placement reading and cite
`flows-career-workspace.md:232`, or — since no `league_bonus` ladder exists in `config/scenarios.php`
— state the figure as an observation with the placement band named and no derived claim. Acceptance
is a copy assertion on the panel plus the `title`, and a rendered case that the `+30` and its subject
read as one statement. Not fixed here: no code change in the pass that found it.

*Surfaced in `docs/design-research/scenario-detail-hfw-2026-11-09/VERIFICATION.md` (reference pass,
row 13), where the HFW's own copy was corrected.*

## KI-156 — The burst-band caveat names a `15/15/20/20` publisher figure the reference corpus does not carry

**State:** **RESOLVED at `0166b23e`** (2026-11-10). Filed 2026-11-09 during the Scenario detail HFW reference pass.

**Closure.** The visible line no longer lists "the Skill Point figures" among the conflicts — it now
names "where the low bands' edges fall", which is what conflict row 57 records. The detail
paragraph spells that out: GameTora prints four numbered bands with the matching stat and disclaims
its own low-end values, the Wiki prints the same four reward tiers with a *criterion* on the gold rows
instead of numbered edges, "the two disagree about edges versus criteria, not about the Skill Point
figures", GameTora's first two bands overlap and cannot both hold, and the printed edges are config's
resolution. The `15/15/20/20` claim is gone. Pinned by `tests/Feature/UnityCupPanelTest.php` ("cites
edges-versus-criteria"): asserts the new wording and the absence of `15/15/20/20`, verified
red-on-revert (`1 failed, 10 passed`) and green after (`11 passed, 239 assertions`).

**Defect.** `resources/js/components/scenario/UnityCupPanel.vue:370` renders the band table's
provenance note:

> "gametora counts the bursts combined and pays 10/20/30/40 SP; umamusu.wiki's criteria never say
> whether Extremes increment, and two other publishers report 15/15/20/20 with no stat component;
> the payout is dated late November where those publishers print the first half."

The `15/15/20/20` figure is not in `docs/UMAMUSUME_REFERENCE.md`. It appears in
`docs/research-scratch/RACE-AND-SLICE-RESEARCH.md:2960` and in the run report's own §7, both citing a
2025-11-20 Game8 JP page — pre-rework JP material, and the reference corpus records the rework that
superseded it.

What the reference corpus actually says the two publishers disagree about is different in kind.
`UMAMUSUME_REFERENCE.md` §2.2.2 and conflict row 57 record: GameTora prints four numbered bands
(`4 to 9`, `7 to 9`, `10 to 12`, `13+`) with matching-stat rewards and a disclaimer that its low-end
values are unknown; Umamusu Wiki prints the same four reward tiers but attaches a *criterion* to the
gold rows rather than numbered edges, and never states whether Extreme Bursts increment. The
disagreement is **edges versus criteria**, not one SP figure against another. Row 57 also records
that GameTora's first two bands overlap and cannot both hold, which is why `config/scenarios.php`'s
four bands are the tool's own resolution.

So the caveat's shape is right (there is a real conflict, and it is not settled) and two of its three
named parts are misattributed: the Skill Point figures do not disagree between the two named
publishers, and the `15/15/20/20` pair is carried by no source the corpus holds for the post-rework
values.

**Closure.** Rewrite the `detail` to the conflict row 57 wording — GameTora's overlapping edges, the
Wiki's criteria-not-edges gold rows, the unanswered Extreme question, and Late November — dropping the
`15/15/20/20` claim. Keep the visible `text` sentence's three-part shape. Acceptance is a copy
assertion pinning the new detail and a negative assertion that `15/15/20/20` no longer appears in
`resources/js/`. Not fixed here: no code change in the pass that found it.

*Surfaced in `docs/design-research/scenario-detail-hfw-2026-11-09/VERIFICATION.md` (reference pass,
row 14), where the HFW's own caveat was corrected to the corpus wording.*

## KI-157 — The Unity Cup panel prints a bare `N/A` in a `title` attribute instead of the shared absence pattern

**State:** **RESOLVED at `ad3d94f3`** (2026-11-10). Filed 2026-11-10. Surfaced by the KI-154 sweep's adjacent-defect audit (B.1 item 4),
which determined it is **not** the same code path as KI-154 and must not be bundled with it.

**Defect.** `resources/js/components/scenario/UnityCupPanel.vue:324` renders an unrecorded figure as
a bare `N/A` inside a `<span title>`:

```vue
<span class="text-ink-muted" title="No column stores this reading">N/A</span>
```

`AGENTS.md` §5 and §13 set the rule this crosses: "A value a run has not recorded renders as `N/A`
with a `title`, never a default and never a dash." The `title` is present, so the letter of the rule
is met and a global `N/A` grep is right not to fail. What is missing is the app's **shared absence
component**, which every sibling surface uses — `CareerStatePanel.vue` was moved onto it precisely
because it carried the older bare pattern, and the scenario panels around this line already use it.
So the page prints two different absence treatments for one class of fact.

**Why it is not KI-154.** Different file (Vue template vs PHP service), different mechanism (markup
vocabulary vs a `null` written over a recorded value), and no shared accessor. Fixing KI-154's
`ScenarioSectionBuilder.php:84` changes nothing about what `:324` renders. Bundling them would have
put a template change inside a service fix's commit, which is the mistake the dispatch's B.1.4
instruction exists to prevent.

**Closure (landed `ad3d94f3`, 2026-11-10).** `:324` now renders `AbsenceValue` with `compact`, the
same shared disclosure `CareerStatePanel.vue:287` uses, and the reason string is the old `title` text
verbatim, so nothing the Trainer could read before is lost. Verified in the rendered page on run 7:
five stat-grade rows each render a `<details>`/`<summary>` disclosure reading
`N/A , No per-stat team grade is recorded for this run yet. Enter it in the team-state editor.`

**What this closure does not cover — four bare `N/A` spans remain on the same page.** Measured in the
same render: they are *not* this defect's sites, and repairing them is a different slice in different
files:

| Site | File | Why it is a separate item |
|---|---|---|
| `Current Spirit` absence | `resources/js/components/scenario/UnityCupPanel.vue:270` | It is a `ResourceMeter` `absence` prop, not a bare span — the component owns the rendering, so the fix belongs in `ResourceMeter` (if anywhere), not here. |
| three mandatory-ladder rows | `resources/js/pages/Career/Cockpit/Panels/TeamRankLadderPanel.vue:67` and `.../UraMandatoryLadder.vue:67` | Different components on a different surface (the ladder panels), each with its own `row.absence` fallback. |

Recorded rather than fixed: the dispatch that closed this KI scoped it to `:324`, and widening it
would have put two foreign components into the same commit.

*Determination recorded in section `## ki-154-scenario-widget-sweep-2026-11-10.md` of `docs/research-scratch/SLICE-RECORDS.md`, §1.5.*

## KI-158 — `UraPanelTest` pins the superseded `missed` state for a past objective with no record, so it fails against the behaviour `27a3d374` deliberately shipped

**State:** **RESOLVED at `fdf6452f`** (2026-11-10). Filed while verifying an unrelated slice; the
test now expects the state `27a3d374` shipped. This was **not** a regression from that slice: it
reproduced against `HEAD`'s committed `TeamPanelBuilder.php` with the working tree's changes removed.

**Closure.** `tests/Feature/UraPanelTest.php:180` now expects `not_reached`, with a dated comment
naming `27a3d374` and `30eb2b4d` and why the old value no longer matched, in the shape `AGENTS.md` §9
prescribes for a test that pins a defect. The case's other two assertions were already correct and
are unchanged. Verified non-vacuous both ways: setting it back to `'missed'` fails the case
(`1 failed, 7 passed`), and the corrected value passes (`8 passed, 140 assertions`).

**Defect.** `tests/Feature/UraPanelTest.php:180` asserts:

```php
expect($rows->firstWhere('label', 'Junior Make Debut')['state'])->toBe('missed')
```

The case is the *turn 13* arm — "turn 12 has gone by with nothing logged" (the test's own comment at
`:172`). For that input `TeamPanelBuilder.php:302` deliberately returns `not_reached`:

```php
$reached => $this->objectiveHasRecord($goal, $run) ? 'missed' : 'not_reached',
```

with the comment above it: "`missed` claims the run went and did not meet the requirement; a run
imported mid-career never went. The distinction is whether anything at all was logged against the
goal's race, so the state is read from the record, not from the calendar alone."

That line arrived at `27a3d374` — `fix(career): read a past objective with no record as not reached,
not missed (R7-82, R7-22, R7-25, R7-61)` — and was reinforced by `30eb2b4d` (`AUD-R7-A F-01, R7-22,
R7-25, R7-61`). Neither commit touched `UraPanelTest`; `git show --stat 27a3d374 | grep -c UraPanelTest`
returns `0`. **So the assertion has been pinning the pre-fix state since the fix landed.**

**Why this matters more than the usual "known failure".** The suite's summary reads
`3 failed, 2302 passed`, and that failure has been carried forward across several slices as
"pre-existing, not ours". That label is accurate about *causation* and wrong about *meaning*: this is
a test asserting the exact behaviour a ratified round-7 fix reversed. Left alone it is an anchor
reminding the codebase that `missed` is correct. Anyone reading the register's baseline line sees a
number, not a contradiction inside a test file.

**Closure.** Change the assertion to `not_reached` and add the reason, in the shape `AGENTS.md` §9
prescribes for a test that pins a defect: a dated comment naming `27a3d374` and `30eb2b4d` and saying
why the old value no longer matches. The neighbouring assertions in the same case
(`URA Finals Final` → `upcoming`, and the alert-text `not->toContain(...)`) are unaffected and already
agree with the current code. **Not fixed here** — this pass was verifying a different slice, and
editing another slice's test without its review would be the change-sweeping this repository's commit
rule exists to prevent.

**Reproduction:**

```
vendor/bin/pest tests/Feature/UraPanelTest.php --compact
  FAILED  … > it raises a Critical alert when a mandatory race turn has arrived and nothin…
  -'missed'
  +'not_reached'
  at tests/Feature/UraPanelTest.php:180
  Tests:    1 failed, 7 passed (137 assertions)
```

Reproduced identically with `git show HEAD:app/Services/Career/TeamPanelBuilder.php` in place, which
excludes the working tree's uncommitted alert-vocabulary change as the cause.


## KI-159 The wizard-parity deck step counts six `title=` reasons on non-interactive spans, from the deck components that landed after the spec last ran

**State:** CLOSED 2026-11-16 — removed both redundant `title=` attributes from `SupportSlot.vue` deck spans (`sr-only` reason copies retained); `grep title= resources/js/components/support/SupportSlot.vue` → 0; wizard-parity deck case re-ran green.

**Defect.** `tests/browser/wizard-parity.spec.ts:85` sweeps each wizard step for `title=` on non-interactive elements and requires zero. The deck step now counts 6, all from committed deck-surface components: `resources/js/components/support/SupportSlot.vue:173` puts the Scenario Link absence reason in a `title` on a `<span>` ("The Scenario Link badge cannot be derived for this card."), and `:240` puts the ownership absence reason in a `title` on another `<span>` ("No ownership has been recorded for this slot yet."). Both rows already carry `sr-only` copies of the same sentence, so the `title` attribute is redundant with an accessible channel, and `DeckAnalysis.vue:107` passes a `title` PROP to `ProvenanceBadge` (which forwards to `ProvenanceMark`, whose output carries no `title` attribute and an interactive `role="img"`, so it is not an offender).

**Why.** `569f47e3` (2026-11-07, "fix(deck): label slot six Friends, not Pal (R6-23, S3.2)") landed the SupportSlot rows carrying these two `title=` attributes, and the wizard-parity spec last ran 2026-10-29 (`4b09b1b6`), so the deck step had not been swept since the deck components changed. The sweep is the gate working as designed; nothing re-ran it in between.

**Evidence.** `npx playwright test tests/browser/wizard-parity.spec.ts` (session-private harness, fresh build) -> `1 failed, 27 passed`; the failed case is "deck: no artifact vocabulary, no dark variants, no horizontal overflow" with `Expected: 0, Received: 6` at `wizard-parity.spec.ts:104`. The two source sites are committed at HEAD (`git show HEAD:resources/js/components/support/SupportSlot.vue | grep -c 'title='` reads 2).

**Closure.** Move both reasons off the `title` attribute the way KI-141 did for the target step (the `sr-only` spans already carry the sentences for readers; the `title` can simply go), then re-run the wizard-parity deck case. Not fixed in slice 1.6: `SupportSlot.vue` is a shared deck component another surface composes, and the six-count needs a per-render inventory (which slots render which span) before deleting either attribute.


## KI-160 The Cockpit overflows its viewport by 88px at 640px: NextDecision's Obligations table and its grid column don't stop at the canvas edge

**State:** TERMINAL — root cause undiagnosed (cockpit grid / NextDecision wrappers overflow the viewport by
88px at 640px); not caused by and not fixed by the career-race-strip re-green. An overflow/layout slice owns the fix.

**Defect.** `tests/browser/career-race-strip.spec.ts`'s reflow case
(`holds the left column at 320px and at a 200-percent width without sideways scroll`, line 203) measures
88px of horizontal overflow at a 640x512 viewport (`scrollWidth 728
 vs clientWidth 640`). The scratch diagnostic of the same date
(`.scratch-uma/complete-1/diag5.log`, probe built at HEAD with and without the strip mount) attributes
every overflowing box to one subtree: `NextDecision.vue`'s Obligations table
(`table.t`, `right=728`), whose grid column extends past the canvas. The same 88px reading is present
with the strip mount reverted byte-identically, so the overflow predates KI-147's fix and is a
separate defect, filed here per the dispatch's second-defect stop rule rather than suppressed or
bundled.

320px reads clean (`over=0`), so the failure is specific to the 640-width two-track `.g-side`
regime (`resources/css/layout-grid.css:33`). Root cause not yet diagnosed: the table's own width is
261px but its left edge sits at 467px, which points at the track sizing rather than the table's
content.

**Proving command** (scratch probe, session-private):
`PLAYWRIGHT_PORT=<own> PLAYWRIGHT_SCRATCH_DB=.scratch-uma/<session>/probe.sqlite npx playwright test`
with a probe that prints `document.documentElement.scrollWidth - clientWidth` and the
wider-than-viewport boxes at 640x512.

**What closure needs:** a layout fix in the cockpit grid or `NextDecision.vue`'s table wrappers
(`min-w-0` on the failing track, or an explicit `table-layout`/wrap on the obligation row), the
`:203` reflow case green across the file, and the same probe reading `over<=1` at 320 and 640. 320px
already holds; only the 640 crossing is broken.

**Companion reading (same pass, same probe).** The Race Decision page (`/training-runs/{run}/races`)
measures `over=59` at 320px (clean at 768/1280), so the same reflow family holds a second surface:
one page overflows at the WCAG 1.4.10 reflow width and one at the 640 two-track width. Recorded
here rather than as a new entry because the probe, the failure class and the closure command are
one; a fix for either surface that does not re-read the other is incomplete.

**Dated note 2026-11-17 (appended — the sentences above are preserved; two of them are now wrong).**

The cockpit half is **RESOLVED**, and the mechanism is not a track-sizing problem. `resources/css/app.css:1339`
gives a card its scroll container with `.card:has(> table.t)` — a **direct-child** combinator. The
Obligations table is not the card's child: it sits two components deep
(`AdvisorRail` -> `NextDecision` -> `table.t`), so the rule never matched, no ancestor scrolled, and the
document panned by exactly the filed 88px (`728 - 640`). The body above guessed "the table's own width is
261px but its left edge sits at 467px, which points at the track sizing" — that reading was right about
where the table starts and wrong about why it mattered; nothing needed to change in the grid.

Fix (one wrapper, no new class, no new arbitrary value, no `role`/`tabindex`):
`resources/js/components/career/NextDecision.vue:344` — `<div class="mt-2 overflow-x-auto">` around the
table, the same shape `CareerStatePanel.vue:332` and `RacePlanner.vue:351` already use. A named region with
a tab stop was rejected: the Advisor card already carries both, and a second nested stop would add a stop to
reach content the first one reaches.

Verified, quoted: `career-race-strip.spec.ts` reports **no overflow error at 320 or at 640** (previously
`Received: 88` at 640), and `career-cockpit.spec.ts:373` ("lays out at 1280, 768 and 320 without a horizontal
scroll") passes. Gate output: `typecheck` exit 0, `build` 970 modules exit 0, `lint:ui` exit 0 with no new
arbitrary value in `NextDecision.vue`.

**The Races half is now its own row, KI-166.** It is untouched by this fix and stays undiagnosed; splitting
it is what lets the cockpit half close without overclaiming. `TERMINAL` was the wrong status for a
reproducible layout overflow with a named mechanism, and this note corrects that without rewriting the
original line.

### KI-161 `current_spirit_proxy` shipped in code and validated, but its migration was Pending on the dev database - FILED 2026-11-12, DEPLOYED 2026-11-12
**Status: CLOSED 2026-11-12 - migration deployed to `database/database.sqlite` under explicit owner approval; column verified, write path verified, existing data preserved.** Deployment and verification records are in the sections below. **This closure covers the persistence column only** (historical, 2026-11-12): KI-133's per-member Spirit shape question was then OPEN and blocked; it was resolved 2026-11-13 by the delivered event-derived board, and the manual proxy remains a labelled proxy rather than a game value.

**Current state.** `b9837da7` (2026-11-11) landed KI-133's manual proxy as `current_spirit_proxy` on
`training_runs`: a migration, a `#[Fillable]` entry, a `StoreTrainingRunRequest` rule
(`['nullable','integer','min:0']`), a `CockpitController` payload key, a labelled UI field and a Feature test.
**On `database/database.sqlite` the migration has never run.** `php artisan migrate:status` reports
`2026_11_10_010500_add_current_spirit_proxy_to_training_runs_table … Pending` (the state as filed; deployed below), and
`PRAGMA table_info(training_runs)` does not list the column.

**This is KI-60's failure mode, in the opposite direction.** KI-60 was four committed migrations sitting
Pending for four days while 1,326 tests passed, because `phpunit.xml:64` forces `DB_DATABASE=:memory:` so the
suite builds its own schema from the migration files and never sees the dev file. Here the suite is *green*
(it creates the column in memory) and the dev file is *broken*.

**Proving command, and it is not hypothetical.** Persisting the field on the shared dev database throws:

```
php -r '… $run->fill(["current_spirit_proxy"=>5]); $run->save();'
-> Illuminate\Database\QueryException: SQLSTATE[HY000]: General error: 1
   no such column: current_spirit_proxy (Connection: sqlite, Database: database/database.sqlite)
```

Read-only reproduction at filing time: `php artisan migrate:status | grep current_spirit_proxy` reported Pending, and
`PRAGMA table_info(training_runs)` omits the column. **The failed UPDATE was rejected atomically, so no
row was modified**; `training_runs` still holds its 1 row and no partial write exists.

**Blast radius.** `StoreTrainingRunRequest` accepts the field, so a request that carries it passes validation
and then fails at the database layer with a 500 rather than a field error. `CockpitController` puts the key in
its payload. The scenario-detail surface that renders the proxy renders `N/A` today, which is why the defect
is invisible in the UI: the absence reads as "not recorded" rather than as "this database has no column".

**Closure.** Run the migration on the dev database - **needs owner approval, because it writes to the shared
file** - or drop the field from `#[Fillable]` and the request rule until it ships. This entry does not cover
the choice between those; it records that the two halves disagree. Closure does **not** cover KI-133's own
shape question, which was OPEN and blocked at the time this paragraph was written (2026-11-12); that entry read `FIXED IN TREE, NOT DEPLOYED` until this
deployment, and was closed 2026-11-13 once the per-member board landed and was pinned (`fe9fc421`).

**Migration review, 2026-11-12, on an isolated scratch copy - the shared file was not touched.**
`cp database/database.sqlite .scratch-uma/followup-2026-11-12/ki161-scratch.sqlite`, then every step below run with
`DB_DATABASE` pointing at that copy:

| Check | Result |
| --- | --- |
| `up()` shape | `$table->integer('current_spirit_proxy')->nullable()->after('extreme_bursts_count')` - additive and nullable, so no existing row needs a value and no default is invented |
| Declared dependency | `after('extreme_bursts_count')`, which `2026_10_10_160000_add_unity_cup_counters_to_training_runs.php` created. **Present on the dev DB**, so the ordering holds and there is no silent no-op |
| Pending migrations on dev | **exactly one** - this one. No queue of earlier work is being quietly pulled in by the same command |
| `migrate --force` on the copy | `DONE 25.65ms`; column count 34 -> 35 |
| Existing data after `up()` | `training_runs` still holds its 1 row, `{id: 11, scenario: "unity_cup"}`, unchanged; all `current_spirit_proxy` values NULL |
| Write path | `update ... set current_spirit_proxy = 5` succeeds and reads back `5`; setting it back to NULL also succeeds |
| `migrate:rollback --step=1` on the copy | `DONE 80.95ms`; column gone, row still present and unchanged. `down()` is a real `dropColumn`, not a no-op |

**The command awaiting approval**, and the only database it is authorised against:

```
php artisan migrate --force
# targets: database/database.sqlite (the shared dev file, per .env DB_CONNECTION=sqlite)
```

Expected effect: one column added to `training_runs`, nullable, populated NULL for the existing row, with the row
`{id: 11, scenario: "unity_cup"}` otherwise untouched. **Rollback limitation:** `down()` drops the column, which
discards every value a Trainer has entered by then - it is reversible in schema and *destructive* in data. That is
the one irreversible consequence and the reason this entry does not execute it unasked.

**Scratch copy retained** at `.scratch-uma/followup-2026-11-12/ki161-scratch.sqlite` (session-private, gitignored) so
the result is re-checkable without repeating the run.

**Deployed to the shared database, 2026-11-12.** The owner authorised exactly one migration, and this is what ran:

```
php artisan migrate --force
  2026_11_10_010500_add_current_spirit_proxy_to_training_runs_table ... 17.41ms DONE
  exit status 0
```

**Preflight, all conditions met before execution.** HEAD `2ef286f6`, branch `master`. The migration file was verified
byte-identical to the reviewed version (`git hash-object` equals `HEAD:` blob; sha256
`8f06afd4bc82d771abf61d659cf8119726d45bff33849c34f08ac903157bfce6`, 1,311 bytes), so nothing had been edited between
review and deployment. Exactly one migration was Pending. The `extreme_bursts_count` dependency was present. The target
resolved to `database/database.sqlite` from `.env` (`DB_CONNECTION=sqlite`). No `-wal`/`-shm` sibling existed, so no
writer held the file; two `php` processes were running (`artisan serve` and its `php -S` child) but neither holds a
write transaction, and the migration is a DDL statement that completes in milliseconds.

**Backup, taken before the migration with SQLite's own consistent-snapshot mechanism, not a file copy** -
`VACUUM INTO '.scratch-uma/followup-2026-11-12/backups/pre-ki161-2026-11-12.sqlite'`, 3,604,480 bytes. Verified
`PRAGMA integrity_check` = `ok`, 35 tables with a list identical to the live database, and every row count equal
(`training_runs` 1, `umamusume` 139, `support_cards` 559, `character_cards` 263, `race_catalog_slots` 410, `skills`
1,910, `migrations` 76). `training_runs` content compared row by row: identical. **The pre-existing
`database/database.sqlite.bak` (4,096 bytes, 2026-09-28) was left untouched** and is unrelated to this backup.

**Schema after deployment.** `current_spirit_proxy` present, `INTEGER`, `notnull=0`, no default - the declared shape
exactly. It sits at column position 34 rather than next to `extreme_bursts_count`, which is **not a defect**: SQLite's
`ALTER TABLE ADD COLUMN` has no `AFTER` clause and always appends, so Laravel's `->after()` is a no-op on this driver.
Position is cosmetic and nothing reads by ordinal.

**Data preservation, measured against the backup.** `training_runs` still holds its 1 row, and its content is identical
before and after: `{id: 11, scenario: "unity_cup", status: "Active", current_objective_index: null}`. Every
`current_spirit_proxy` value is NULL - the migration wrote no data. Across all 35 tables the only column difference is
the added one, and the only row-count change is `migrations` 76 -> 77, which is the migration recording itself.
`PRAGMA integrity_check` = `ok`.

**Write path, verified through the application rather than by SQL alone.** The original failure was
`SQLSTATE[HY000]: no such column`; re-running it now: `$run->current_spirit_proxy = 12; $run->save()` succeeds, a fresh
`TrainingRun::find()` reads back `12`, raw `DB::selectOne` reads back `12`, and restoring the original `NULL` also
succeeds. Post-restore row: `{id: 11, scenario: "unity_cup", status: "Active"}` with `current_spirit_proxy` NULL again,
so the test left nothing behind. `UnityCupPanelTest` (the one suite file that names the column) 12 passed / 261
assertions.

**What this closure does NOT cover.** The column's existence is not the feature. `current_spirit_proxy` remains one
Trainer-entered aggregate labelled as a proxy rather than a game reading. Rollback was **not** tested against the shared
database - it was verified on the scratch copy earlier, and `down()` drops the column, which would discard entered values.

#### Option A delivered 2026-11-12 - event-derived per-member board

**What shipped.** The per-member six-state board is **derived from `turn_events`** and needs no new persistence:
`TrainingRun::spiritBurstRoster()` reads `SpiritBurstPayload` rows and emits one entry per teammate,
`TeamPanelBuilder::teamSection()` publishes them as `roster` (with a `stateLabel` per member), and
`SpiritBurstRoster.vue` renders them inside `BurstBandsCard`. That composition predates this entry's correction - it
arrived with `28d9afbf` - so Option A's work here was **pinning it with the regression cases it lacked**, not writing
the board: `fe9fc421` adds three cases to `UnityCupPanelTest`, and no production code changed.

**The limit, stated precisely because it is the honest part.** `spiritBurstRoster()` is **event-derived**: it answers
*"which members have a recorded burst state"*, not *"who is on the team"*. A teammate nobody has recorded is
**absent** from the board, never defaulted to `Chargeable`. The board therefore must not be described as the
complete 20/20 team, and no surface claims it is - `SpiritBurstRoster.vue` says so in its own empty state, and
`fe9fc421` pins both the absence and the refusal to synthesize.

**A-0.13 is a different requirement, and this entry misattributed it.** A-0.13 (KI-125's subject) wants a roster that
**enumerates the whole team** so the 20/20 counter can name a member who has done nothing yet. That enumeration does
**not** exist, and Option A does not need it: the board reads whatever events exist. R8 declined the enumeration table
at `c734a280` because no composed surface wanted one. Correcting the earlier framing: **A-0.13 was never Option A's
prerequisite.** It would become relevant only for a future full-team board that shows absent members too.

**Still unknown, deliberately.** No source publishes a per-member gauge **value** or **maximum** - the client draws a
bar with a flame icon and prints no number. The six states are an ordered machine and are representable today; a
numeric reading is not. **Option C (a numeric per-member gauge) stays BLOCKED** until authoritative client evidence
establishes the scale. Inventing one would replace a single labelled proxy with N labelled proxies, which is worse,
and no such column is proposed.

**Verification.** `UnityCupPanelTest` 15 passed / 325 assertions; `TurnEventTypePayloadsTest`,
`ScenarioPanelTest` and `Career/SpiritBurstCountdownTest` 44 passed / 510 assertions. The three new cases were
**mutation-tested**: making `spiritBurstRoster()` inject a phantom member fails 6 tests, so the assertions bite rather
than passing vacuously.



## KI-162 Two Dashboard/Races assertions fail only in a full-suite run, against an uncommitted peer refactor of the position label

**State:** OPEN — peer-owned and mid-flight. Filed 2026-11-17 by the S2 register pass, from a full-suite run at **[S2 re-verification 2026-11-17: a complete `php artisan test --compact` at the same HEAD with the same three peer files in the tree reported `Tests: 2455 passed (37540 assertions)`, 0 failures, 445.02s (exit 1 came from a Playwright websocket teardown raised AFTER the summary, not from a test). Both named cases also pass alone and in three pairings. This entry therefore records a failure observed once and not since; it is intermittent or already-resolved, and the peer attribution below is unsupported rather than proven. Do not carry it to the release bar as a live failure. The suite is Unit + Feature only — `phpunit.xml` has no Browser suite, so this says nothing about `tests/browser/`.]**
`be8893a2` plus working-tree changes.

**Defect.** `php artisan test --compact` (one process, 465.68s) reports **1 failed, 2453 passed (37521 assertions)**.
The failing case is `DashboardTest > it prints the imported position a snapshot stands at, not the count of turns
it logged`: `activeCareer.position_label` expected `Senior Year · Early October` and received
`Junior Year · Early January`. A second, independent case in the same class, `RunRaceStripTest > it stands at the
imported position for a snapshot`, reports `raceStrip.this_turn.turn` absent when the two suites run together.

**Isolation and pairings.** Each spec passes alone (`DashboardTest` 18 passed / 339 assertions; `RunRaceStripTest`
18 passed / 286 assertions). Eight pairs were run — `Dashboard` against each of `SnapshotTraineeIdentity`,
`SnapshotOwnedSkills`, `SnapshotDoorLink`, `TraineeGoalFanGate`, `SnapshotReview`, `CreateSnapshotRun`,
`SnapshotEntry`, `SnapshotCockpit` — and all sixteen direction-pairs pass. So the S1 batch is **exonerated** by
measurement, not by assertion.

**Attribution, with its limit.** The working tree carries seven modified files under `app/`. Four are the S1 batch;
**three are not**: `app/Http/Controllers/DashboardController.php`, `app/Models/Umamusume.php`,
`app/Services/Career/RaceStripBuilder.php`. The peer diff rewrites precisely the field that fails —
`'position_label' => $this->positionLabel($turn)` becomes `$this->positionLabel($position->turnIndex)` with a new
`careerPosition()` owner. That is a strong inference, **not** proof: causality has not been established by revert or
by a clean-worktree replay. Confirm by running the same two cases in a worktree at `be8893a2` with no working-tree
changes; green there implicates the uncommitted diff, red means the defect pre-dates it.

**Why it is not fixed here.** The three files belong to another session. Landing, reverting or parking that refactor
is a scheduling decision, not an agent one. Until it is settled the suite cannot go green, and any verdict touching
position or cockpit labels is unstable.

**Release-bar consequence.** S4 requires either zero failures or a named set each carrying a filed row. This row is
that filing for these two cases; it does not make the bar pass, it makes the failure **legible**.

## KI-163 Four duplicate `GoalRow`/`GoalGroup` interface declarations must be kept in agreement by hand

**State:** OPEN — refactor debt, no behavioural defect. Filed 2026-11-17 (S2 P5). 2026-11-18 register reconciliation: the index records closed and this body keeps its history. **2026-11-18 closure (roadmap slice 2.2).** `GoalRow`/`GoalGroup` now live once in `resources/js/types.ts`; the four named components import them and carry no local declarations (measured static read). `npm run typecheck` (`vue-tsgo -p tsconfig.vue.json && tsc --noEmit`) exited 0 on 2026-11-18. Historical OPEN text below is retained.

**Defect.** The same payload shape is declared four times: `resources/js/components/scenario/cards/GoalGroupCard.vue`,
`resources/js/components/scenario/ScenarioCardGrid.vue`, `resources/js/components/scenario/UnityCupPanel.vue` and
`resources/js/pages/Career/Cockpit/Panels/CareerGoalsPanel.vue`. Adding one field to a goal row (`fan_gate`,
`fan_gate_label`, `fan_gate_title`, R8 U-05b) required four separate edits, and `npm run typecheck` failed twice —
once per missed copy — before all four agreed.

**Why it is worth a row rather than a silent fix.** TypeScript caught the drift, so the defect is cost, not
correctness: four edit sites per payload change, and a fleet of near-identical declarations that will diverge the
day someone edits one. Consolidating them into one exported type is a pure refactor with no behaviour change, which
is exactly why it does not belong inside a behaviour slice.

**Verification of the claim.** `grep -rn "interface GoalGroup\|interface GoalRow" resources/js` -> four files;
`npm run typecheck` exit 0 after the fourth was updated.

## KI-164 `SnapshotReviewTest` asserts payload rows by array position, so every added row costs a re-derivation

**State:** OPEN — test-shape debt. Filed 2026-11-17 (S2 P5). 2026-11-18 register reconciliation: the index records closed and this body keeps its history. **2026-11-18 closure (roadmap slice 2.3).** `tests/Feature/SnapshotReviewTest.php` now uses the keyed `reviewField()` helper, and a payload-row independence case was added; `php artisan test --compact --filter='SnapshotReviewTest|UnityCupSurfacesTest|TeamEditTest'` = 26 passed / 323 assertions on 2026-11-18. Historical OPEN text below is retained.

**Defect.** `tests/Feature/SnapshotReviewTest.php` reads its contract as `fields.2.display`, `fields.7.state` and so
on. Adding Rarity and Potential Level to the review payload (R8 E-04) moved every state row from index 2 to 4, so
`->has('fields', 10)` became 12 and six positional assertions needed re-deriving in the same change.

**Why it is filed rather than fixed.** The assertions are correct — they pin the exact read-back the screen renders —
but they express it positionally, where a keyed lookup (`fields` by `key`) would survive any insertion. The repair is
a test-shape refactor across one file, and it belongs in a pass that is allowed to touch test structure rather than
inside a feature slice.

**Verification of the claim.** `grep -n "fields\." tests/Feature/SnapshotReviewTest.php` -> 11 positional
assertions; the R8 E-04 change required edits at six of them and a corrected `has()` count.

## KI-165 The fan ladder renders a correct class and gap, but the ladder itself is one band instead of nine

**State:** CLOSED 2026-11-17 — the ladder filled from the sourced thresholds; the two non-numeric tiers stay unrepresentable by ruling. Filed 2026-11-17 (S2 follow-up, from a re-probe of R8 P-60). The historical one-band text below is kept as the filing record.

**Closure, measured.** `config('uma.fan_ladder')` now carries the seven fan-counted tiers as half-open
`[from, to)` bands keyed on each tier's own published threshold (reach N → that class): Bronze 5,000,
Silver 20,000, Gold 50,000, Platinum 100,000, Star 160,000, Top Star 240,000, Legend 320,000 with a
PHP_INT_MAX ceiling. Mapping provenance: `docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md:531` (the nine-step
pyramid, frame-verified; restated `docs/audits/ux-walkthroughs/rice-shower-unity-cup-ux-walk-9.md:194`,
SR §1.15) is the only source stating a *class for a known fan count*, and its audited run — 209,245
fans printing `Star` with a 30,755-fan gap to `Top Star` — fixes the boundaries to the label's range,
not the tier's own figure. That reading is unchanged and pinned by
`FanLadderTest::keeps the audited reading unchanged after the ladder filled` (FanLadderTest: 22 passed /
28 assertions; CockpitRunIdentityTest: 30 passed / 131 assertions with it). The service answers null
below Bronze (a `Beginner`/"1st place" run and a `Debut / Maiden` run have no fan count to key on, so
they render the bare number rather than a borrowed class) and class-without-gap inside the Legend
ceiling — both edges are new (`FanLadder::nextThreshold()`/`::nextClassName()` return null when the
band's `to` is PHP_INT_MAX), because the naive fill leaked PHP_INT_MAX through `nextThreshold()` and
would have printed a 9.2e18-fan gap; the new cases catch it. Wire re-pinned:
`CockpitRunIdentityTest` gains `test_reads_a_fan_count_below_the_first_fan_counted_band_as_a_bare_number`
(4,999 → bare number) replacing the stale "above every band" case, and
`test_reads_a_legend_count_with_the_class_and_no_gap_past_it` (500,000 → Legend, gap/threshold/nextClass
all null). The browser copy (`career-cockpit.spec.ts:888`, `209,245 · Star (30,755 to Top Star)`) needed
no change. One visible behaviour change to note in review: a run at 0..4,999 fans now prints the bare
count where the old 0-floor band printed `Star`, and a 5,000-fan run prints `Bronze (15,000 to Silver)`
where it printed nothing labelled before — both are the pyramid's own semantics, not a regression.

**Divergence from `docs/plan/plan-defects-2026-11-17.md` slice 3.2, recorded:** that draft keyed Bronze
at `from: 0` and Star at `[100000, 240000)`, treating the 160,000 tier figure as an interior boundary.
This closure follows the source instead (each band starts at its tier's published threshold; Star spans
`[160000, 240000)`), because the pyramid prints the tier name beside the count that reaches it and the
draft's Star floor (100,000) is the Platinum tier's threshold, not a sourced Star figure. The draft's
PHP_INT_MAX gap leak is also fixed at the service rather than accepted.

**What is built, and verified end to end.** `app/Services/FanLadder.php` provides `classFor()`,
`nextThreshold()`, `gapToNext()`, `nextClassName()` and `fromValue()`. `CockpitController.php:581` calls it and
puts `fan_ladder` on the `identity` prop. `CareerStatePanel.vue:309` renders it behind a guard
(`row.key === 'fans' && props.fanLadder && props.fanLadder.class !== null`), falling back to the bare count when
the ladder cannot place the reading. All four files are committed and clean, and the prop is present in the served
bundle (`public/build/assets/Cockpit-1FC9-BSb.js`).

**Correction 2026-11-17 (measured, supersedes the causality sentence this row carried).** The row previously said
the ladder "landed in `27800fa8` (2026-11-15), **after** walk-9 observed the absence at `248e1cbb`". That is
backwards. `git merge-base --is-ancestor 27800fa8 248e1cbb` exits 0 and `git rev-list --count 27800fa8..248e1cbb`
returns **76**: `27800fa8` (2026-11-15) is an **ancestor** of `248e1cbb` (2026-11-17), so the ladder was already in
the tree walk-9 walked. Verified at `248e1cbb` directly: `git show 248e1cbb:config/uma.php` carries the
`'fan_ladder'` band at `:578`, `git cat-file -e 248e1cbb:app/Services/FanLadder.php` exits 0, and
`git show 248e1cbb:resources/js/pages/Career/Cockpit.vue` binds `:fan-ladder`, with
`CareerStatePanel.vue`'s `row.key === 'fans'` guard present at the same commit.

So walk-9's absence observation is explained by **state, not by commit order**. Its own evidence
(`.scratch-uma/rs-uc-walk9/evidence.json`) shows the S04 review read `Not provided · Fans`, and run #36's only
turn entry (`turn 67`) stores `fans = NULL`. `CockpitController.php:581` therefore emits `fan_ladder => null`, and
the `props.fanLadder.class !== null` guard falls through to the bare `N/A, Fans has not been recorded for this
run` tile. The walk was right to record the absence; the ladder was not missing from its build.

**Rendered presence is proven, not inferred.** `tests/browser/career-cockpit.spec.ts:870` creates a career,
records a turn with `fans: '209245'`, and asserts `209,245 · Star (30,755 to Top Star)` visible in
`section[aria-labelledby="career-state-heading"]`. Run 2026-11-17 session-private
(`PLAYWRIGHT_PORT=8311`, `PLAYWRIGHT_SCRATCH_DB=.scratch-uma/s18d/browser-8311.sqlite`):
**1 passed (1.3m)**. Presence-only evidence is not needed again; the feature renders when a fan count exists.

**What is missing.** `config/uma.php:578-580` holds exactly one band:

```php
'fan_ladder' => [
    ['class' => 'Star', 'from' => 0, 'to' => 240000, 'next_class' => 'Top Star'],
],
```

So for a run at 209,245 fans the answer is right: class `Star`, threshold 240,000, gap **30,755**, matching the
source document exactly. But `FanLadder::classFor(240_000)` returns `null` by design (a count above the only band is
deliberately unclassifiable rather than guessed), so every other tier the source prints is unrepresentable.

| Tier | Source threshold (SR 2.3g) | Present in config? |
| --- | --- | --- |
| Legend | 320,000 | no |
| Top Star | 240,000 | name only, as this band's `next_class` |
| Star | 160,000 | **yes** (this band, floor 0) |
| Platinum | 100,000 | no |
| Gold | 50,000 | no |
| Silver | 20,000 | no |
| Bronze | 5,000 | no |
| Beginner | 1st place | no |
| Debut / Maiden | base | no |

**Why it is filed rather than fixed.** Filling the band list is a data change in `config/uma.php` plus the thresholds
the source publishes, and it needs a decision on the two non-numeric tiers (`Beginner` = "1st place",
`Debut / Maiden` = base) which have no fan count to key on. That is a design question, not a mechanical one, so the
row records the gap rather than inventing a schema for it.

**What this does not change.** R8 P-60's *path* is closed: schema, writer, render and served asset are all present
and the run's own reading is correct. Only the ladder's depth is missing. Do not re-open P-60 as an absence of the
feature; the feature works and is one tier deep.

**Verification.** `grep -rn "FanLadder" app/ resources/` gives the controller call at `:581` and the render guard at
`CareerStatePanel.vue:309`; the `fan_ladder` block in `config/uma.php` carries exactly one `'class' =>` entry;
`tests/Feature/FanLadderTest.php` asserts `classFor(240_000)` is `null`.


## KI-166 The Race Decision page overflows by 59px at the 320px reflow width

**State:** RESOLVED and committed at 816e923e (2026-11-18); see dated closure note below. 2026-11-18 register reconciliation: the fix is COMMITTED at 816e923e and the index row was flipped to CLOSED in the same pass. The 320px case on `career-race-decision.spec.ts` re-measured green session-private (port 8391). The planner and strip reflow cases were NOT re-run in this pass because the harness refused a stale `public/build` (guard at `tests/browser/global-setup.ts:203`); their green state is inherited from the fixing commit, not re-measured here. Historical wording retained. Retained for history: OPEN — split out of KI-160 on 2026-11-17 so KI-160's resolved cockpit half could close without claiming this surface was touched. Undiagnosed.

**Defect.** `/training-runs/{run}/races` (`runs.races.decision`, `RaceDecisionController@show`) measures
`over = 59` at a 320x900 viewport, and reads clean at 768 and 1280. That is the WCAG 1.4.10 reflow width, so
this is the page panning sideways on the narrowest supported screen rather than a cosmetic gap.

**Provenance.** KI-160's companion reading, recorded there on the same probe pass and carried here verbatim:
*"one page overflows at the WCAG 1.4.10 reflow width and one at the 640 two-track width."* The 59px figure is
KI-160's own measurement, not a re-derivation made when this row was split.

**What is NOT known.** The mechanism. The cockpit's 88px had a specific cause (`.card:has(> table.t)` in
`resources/css/app.css:1339` is a direct-child combinator, so a `table.t` nested inside a component never got
a scroll container) and the same shape is a **candidate** here: `RaceDecision.vue` renders its own candidate
race table. It is a candidate, not a finding — nobody has measured this page's overflowing boxes.

**Proving command.** The pattern KI-160 used and that produced a named offender list:
create a run, log turns over `runs.turns.store` (`tests/utils/record-turns.ts`), `goto('/training-runs/<id>/races')`,
set 320x900, then enumerate `*` for `getBoundingClientRect().right > clientWidth + 1`, printing
`tag` / `className` / nearest `[data-region]` / `right` / `width`. Run it session-private:
`PLAYWRIGHT_PORT=83xx PLAYWRIGHT_SCRATCH_DB=.scratch-uma/<session>/probe.sqlite npx playwright test`.

**No coverage exists to catch it.** `grep -n 'scrollWidth' tests/browser/career-race-*.spec.ts` finds one hit,
`career-race-planner.spec.ts:119`, which measures the **planner** at 320 and passes. `career-race-decision.spec.ts`
has no reflow case at all, so this page has never been measured by its own spec. Closing this row means adding
that case, not only fixing the layout.

**What closure needs.** The offending element named by a probe, the smallest fix that stops it (the cockpit's
was a 3-line wrapper), a new 320px reflow case in `career-race-decision.spec.ts`, that case green alongside
`career-race-planner.spec.ts:119` and `career-race-strip.spec.ts:203` still green, and this row's state line
corrected with the measurement.

**Dated note 2026-11-17 — the probe ran, and it refuted the candidate named above.** Measured on a 320x900
viewport with a real 11-turn run, session-private (`PLAYWRIGHT_PORT=8308`/`8309`):

```
SUMMARY {"docOverflow":59,"cw":320,"sw":379,"tableDirectChild":true,
         "cardOverflowX":"auto","cardHasRuleMatched":true,"offenderCount":20,"culprits":[]}
```

Read carefully, because it kills the easy answer:

- `tableDirectChild: true` — `RaceDecision.vue:317`'s `table.t` **is** its `section.card`'s direct child, so
  the combinator in `.card:has(> table.t)` matches it.
- `cardHasRuleMatched: true`, `cardOverflowX: "auto"` — the rule **applied**; the card really is a scroll
  container. The table is 411px wide inside a 288px card and is *clipped*, not escaping.
- `culprits: []` — no unrescued box widens the document. All 20 elements whose `right > 320` (including the
  table's own `right: 444`) sit under a scrolling ancestor.

So the 59px does **not** come from a child escaping a non-scrolling card. `document.scrollWidth` is 379 while
every offender is inside an `overflow-x: auto` box: the widening comes from a scroll extent still contributing
through a clipped ancestor. Different failure mode from KI-160's, and the candidate above is wrong.

**Coverage still owed, deliberately not added yet.** `career-race-decision.spec.ts` gains a 320px reflow case
before this row closes — a page measuring 59px over should fail its own spec, not only a probe. It is not added
now because it would be red, and a new red case blocks the tag for no gain until the cause is known.

**What the next attempt should measure.** Not `right > clientWidth` — that class is resolved here. Walk *up*
from `document.documentElement` comparing each element's `scrollWidth` against its `clientWidth`, and report the
deepest element whose overflow is not itself clipped.

**Dated note 2026-11-17 (owner ruling) — ship without gating; the empty `culprits` list is a probe defect.**
`docOverflow: 59` alongside `culprits: []` is internally contradictory: something widens the document to 379, and
an empty filtered list beside a nonzero overflow means the filter dropped the answer rather than proving no
answer exists. The likely bug is that the filter exempted any element whose own computed `overflow` was not
`visible` — **including the offender itself**. A scroll container whose own border-box is 379 wide is the
culprit, and it was excluded for being a scroller.

Containment exempts an element only when an **ancestor** clips it *and* its own box fits inside that ancestor's
padding box. Being a scroller is not itself an exemption.

Row state stands as *cockpit mechanism excluded; probe inconclusive — filter exempted self-scrollers*. It does not
gate the tag.

**Next-probe spec (write this, do not re-derive it).** Sort all 20 offenders by `right` descending. Print the top 5
with `tag` / `class` / `data-region` / `right` / `width`, plus every ancestor's `overflowX`, `scrollWidth` and
`clientWidth` up to `html`. The element whose `right` is ~379 is the answer. If none reaches 379, compare
`document.documentElement.scrollWidth` against `body.scrollWidth` and check for any `100vw` width.

**Dated closure note 2026-11-18 (PLAN-UIUX-20261118-001, HEAD `cfd8bd78`).** Mechanism found, fixed and measured; the row closes in the working tree with the commit deliberately pending (no commit was authorized). The earlier probe was right that the card was already a scroller and wrong about what escaped it.

- `probe.log` (session `uiux-2026-11-18`, ports 8318/8320) measured `docOverflow: 59`, `sw: 379` at 320x900 on `/training-runs/1/races` and `40` on the planner. The box dump lists `span.sr-only` with `right: 379`, `width: 1`, `position: absolute`, `overflowX: hidden`, and every ancestor `static` up to `html`.
- `culprits.log` names the exact spans: the `sr-only` reason inside the `Fans needed` summary (`right: 330`) and the one inside `Skill Pt` (`right: 379`); on the planner, a `sr-only` table caption and the `Compare` header.
- Cause: an absolutely positioned descendant whose containing block was the initial one because every ancestor, including `.card:has(> table.t)`, was `static`. The card already had `overflow-x: auto` and clipped its table, but the 1px spans resolved elsewhere and still contributed to `document.documentElement.scrollWidth`.
- Fix: one declaration, `position: relative` on `.card:has(> table.t)` in `resources/css/app.css`, with the mechanism recorded in the block comment. `fixcheck.log` A/B: `{"/training-runs/1/races","before":59,"after":0}` and `{"/training-runs/1/races/planner","before":40,"after":0}`, 1 passed.
- Coverage: a new 320px case at `tests/browser/career-race-decision.spec.ts:302` naming KI-166 and WCAG 1.4.10; the planner case at `:115` now asserts the explicit delta. Final run on port 8334 (session-private DB, `targets canonical: no`): `31 passed, 2 skipped, 0 failed` across `accessibility.spec.ts`, `career-race-decision.spec.ts`, `career-race-planner.spec.ts` and `career-race-strip.spec.ts`.
- Not re-measured: the 640x512 reading for Race Decision was not taken in this pass. The Cockpit and strip 640px case remains green from its own spec.

The owner's 2026-11-17 ruling is confirmed: the empty `culprits` list was a probe defect because the filter exempted the offending scroller itself. The prescribed walk-up is what found the spans.
## KI-167: Scenario Selection focus round trip is asserted by a spec that fails at HEAD

**Status: CLOSED (2026-11-18).** Root cause: `:disabled="form.processing"` on the scenario radios. `put()` sets `processing` synchronously, so the radio under the Trainer's finger was disabled at the moment of the keypress, the browser blurred it to `body`, and `onSuccess`'s `nextTick` refocus targeted a control that was still disabled — a silent no-op, which is why the spec read `inactive` while a CDP `Space` press on its own looked fine. Fixed by removing the attribute and adding a re-entry guard in `choose()`. The probe that proved it (a temporary spec logging `document.activeElement` at four points, deleted after use) is the method the "not established" note below asked for. Coverage the closure still owes in spirit — mouse selection, arrow-key navigation and a slow PUT — is now partly covered: `career-scenario-select.spec.ts` exercises arrow-key navigation in its own case. Historical text follows.

**Original filing.** OPEN. Found 2026-11-18 while auditing the Scenario Selection step with a real browser.

**Proving commands.**

1. `npx playwright test career-scenario-select.spec.ts --grep "selects a scenario by keyboard"` fails at `tests\browser\career-scenario-select.spec.ts:147` with `expect(trackblazer).toBeFocused()` receiving `inactive`, after the radio is confirmed `checked` and the `Scenario set.` flash is visible.
2. The same file at `git show HEAD:resources/js/pages/Career/ScenarioSelect.vue` (my working-tree card-click change removed, rebuilt) fails **identically**, so the failure is pre-existing and not caused by the card hit-area work.
3. Measured in the running app at `127.0.0.1:8000` with a real CDP `Space` press after choosing a different scenario first (so the PUT is a genuine round trip): `document.activeElement` is `INPUT#scenario-radio-trackblazer`, `checked` is true, and the `Scenario set.` flash is visible. The focus restore in `choose()`'s `onSuccess` therefore works in the browser.
4. Locator uniqueness cleared: 4 `[data-scenario-card]` elements, one `<h2>` each, headings `URA Finale`, `Unity Cup`, `Trackblazer`, `Our Grand Concert`, radios `scenario-radio-*`.

**What is actually wrong.** Not established in this pass. The product's focus restore works when driven through CDP, and the spec's locator resolves to one element; the remaining difference between the two paths is Playwright's own keyboard dispatch and its re-resolution of the locator across the Inertia re-render. The spec is asserting a real WCAG 2.4.3 obligation the component appears to meet, so the failure is either a harness artefact or a narrow race the CDP path does not reproduce. Recorded rather than patched because a test that fails at HEAD is not this slice's to rewrite, and because changing it without a root cause would be guessing.

**Not covered by any closure.** Even when this entry closes, nothing here proves the round trip restores focus for a mouse-driven selection, for arrow-key navigation between cards, or under a slow PUT.



## KI-168: The scenario detail prints "declares no structure beyond it" for the Unity Cup finale, and the row that owns the fix keeps reopening - FILED 2026-11-18 (consolidated proposal C2)

**Status: TERMINAL — owner ruling on file. Not a code defect.**

**Symptom.** `config/scenarios.php`'s `unity_cup` block (lines 416-672) carries no `finale` key, so
`ScenarioSectionBuilder::finaleAbsence()` (`:281-298`) prints "The finale is on the career calendar as a
mandatory race; this scenario declares no structure beyond it, so nothing further is drawn." while the
finale races sit on the calendar.

**Why it is terminal, not fixable.** `docs/proposals/Unity-Cup-plan.md` item 12 (reviewed 2026-11-18,
roadmap slice 3.2) records the owner ruling: the reference names the Unity Cup Finals only descriptively
(`UMAMUSUME_REFERENCE.md:1794-1802`) without a distinct captured client string, and D-20 forbids promoting
an uncaptured label into UI copy. Adding a config entry would print invented guidance — the one thing the
repo bans outright. The descriptive phrase stays prose-only, tagged `unknown`; adding a label needs an
owner-supplied client capture first.

**Proving commands.**

1. `php -r "var_export(array_key_exists('finale', (array) config('scenarios.scenarios.unity_cup')));"` -> `false`
2. `grep -n "'finale'" config/scenarios.php` -> only the Trackblazer entry at `:1024`
3. The absence sentence itself is correct disclosure: `app/Services/Career/ScenarioSectionBuilder.php:281-298` already names both states.

**What closure does not cover.** A future client capture changes the ruling; this row reopens only when
the owner records one. The scenario-detail surface's absence disclosure itself is covered by
`ScenarioPanelTest` and is green.

---

## KI-169 — ScenarioImmutabilityTest: `TrainingRun::canChangeScenario()` undefined (12 failures)

**Symptom.** `php vendor/bin/pest tests/Feature/ScenarioImmutabilityTest.php` → `BadMethodCallException:
Call to undefined method App\Models\TrainingRun::canChangeScenario()`. 12 of the 50 full-suite failures
(see `docs/sitrep/CHECK7-FAILURE-TRIAGE-2026-11-26.md`) are this one cluster.

**Evidence.** `grep -rn canChangeScenario app/` returns nothing; the method is absent at master `6e17dca0`
and current `b9a714f2` — pre-existing gap, NOT introduced by the 2026-11-26 docs-merge code restore.
Tests call `$run->canChangeScenario()` / expect cockpit prop `can_change_scenario`.

**Impact.** Scenario-immutability guard (ADR scenario lock after first turn) is unverified; 12 tests red.
Not release-qualifying until resolved.

**Owner/assignment.** App model code — needs Backend/Fullstack to implement `canChangeScenario()` on
`TrainingRun` (or correct the test contract if the method was renamed). No competing fix applied here;
logged for assignment. Reopen when the method exists and the cluster is green.

**Resolution (2026-11-27) — IMPLEMENTED, PENDING RELEASE VERIFICATION.** `canChangeScenario()` exists at
`app/Models/TrainingRun.php:571`, landed in `94310152` (feat(career): restore Advisor vertical slice and
close KI-169 scenario immutability). It reads the loaded `turnEntries` relation when present and falls back
to `exists()`, so the cockpit's pinned query budget (`CockpitQueryBudgetTest`) is not regressed. Both
boundaries share the one reader: the model guard and the HTTP validator (`StoreTrainingRunRequest.php:69`),
plus the cockpit prop `can_change_scenario` (`CockpitController.php:401`).

Measured at this HEAD: `php vendor/bin/pest tests/Feature/ScenarioImmutabilityTest.php` → 6 passed
(33 assertions), 5.44s. The 12-failure BAD METHOD CALL cluster does not reproduce here.

**What this note does not claim.** The run above is a targeted file, not a full-suite release run, and the
tree carried an uncommitted test-harness shim (`artisan` + `tests/bootstrap.php` env-block fix) when it was
taken. Not release-qualifying until a full-suite run at a clean revision confirms the cluster stays gone.
The index row is flipped to IMPLEMENTED/PENDING RELEASE VERIFICATION on that basis; the original filing
above is preserved unedited.

**Two further facts the green depends on.** The six cases include `it exposes can_change_scenario in cockpit
props` and the snapshot-run case. The worktree also carried `phpunit.xml` pointing `bootstrap` at
`tests/bootstrap.php` — that file, plus the `artisan` test branch, exist only to keep the Windows env block
under 32767 and are uncommitted, so the green is not reproducible from `94310152` alone.

## KI-170 — SeededProvenanceNoteRefreshTest: seeder note features unlanded (6 RED)

**Filed** 2026-11-27 by Fullstack during D1 failure-cluster triage at master `fd9f3e2e`.

**Symptom.** `php artisan test tests/Feature/SeededProvenanceNoteRefreshTest.php` → 6 failed / 4 passed.
The four green cases (Trainer-edited note untouched ×2, veteran note refresh, no-rows-on-double-seed) pass.
The six red cases assert seeder behaviour that no committed seeder implements:

1. `it appends the tracker evidence limit to every imported career note` — expects each
   `TrainingRun.notes` to end with `This imported career preserves one tracker snapshot plus explicitly
   recorded results: … remain unknown.`
2. `it refreshes a stale tracker note for an existing career on re-seed` — expects a seed-owned note
   reset to the bare snapshot to be re-appended on the next seed.
3. `it fills a missing tracker note on re-seed` — expects a `null` note to be filled.
4. `it repairs the seeded trainee and card pair in place using the published card identity` — expects the
   run's `umamusume_id` to follow the card's owner after re-seed.
5. `it appends the Turn 67 endpoint limit to the Rosy Dreams note` — expects the endpoint-limit sentence.
6. `it removes the short-lived fixture disclosure from a Run 3 note but keeps Trainer text` — expects a
   prior disclosure sentence stripped on re-seed.

**Root cause.** The limit/disclosure strings appear ONLY in the test file; `UraFinaleRunsSeeder`,
`RosyDreamsRiceShowerSeeder`, and `App\Actions\ImportHistoricalRun` store `notes` verbatim and never append,
refresh, fill, or repair. `importRun()` early-returns on `import_source` existence, so no re-seed path
touches an existing note. Confirmed absent on every branch and at baseline `6cc3ede1` — pre-existing RED,
test ahead of implementation, NOT a docs-merge or Fullstack regression.

**Partial fix landed here.** Sub-case KI-171 (Rosy scheduled races) was a genuine seeder defect:
`RosyDreamsRiceShowerSeeder::RACES` marked Kyoto Daishoten + Arima Kinen `Entered` while the closed KI-171
contract and `RaceEntryStatus::Scheduled` enum require `Scheduled`. Changed both to `Scheduled`; that case
now passes (1 passed / 8 assertions). The other five cases (1–6 above minus KI-171) remain RED.

**Owner decision required.** These are substantial seeder features (note provenance disclosure, idempotent
refresh, in-place repair) in Backend's ownership. Per "one requirement, one implementation owner" they are
routed to Backend, not blind-implemented in this Fullstack pass. Release-blocking until Backend implements
the seeder features OR the owner rules the test contract should be rewritten to match the verbatim-notes
behaviour. Do not renumber; KI-171/172 referenced by the test are closed and not reopened here.

## KI-173 Rendered-copy hygiene: three RED cases filed at `fd9f3e2e` (2026-11-27), all three verified fixed at composed candidate `ad23a8d5` - CLOSED 2026-12-03

**Filed.** Fullstack D1 triage at `fd9f3e2e`, 2026-11-27. Three separate `UiHygieneTest` /
`RenderedCopyHygieneTest` cases, each a peer-owned source defect rather than a stale test.

**Case 1 - source-file path printed from `DatabaseGuard`.** Filed against
`app/Services/DatabaseSafety/DatabaseGuard.php:278,283`. At `ad23a8d5` the file prints no source path:
`targetsCanonical()` (line 274) returns `bool` from `sameFile(...)` and carries no path text. The
`base_path()` uses at lines 70, 467, 594 and 600 build filesystem identities for comparison and for the
config-cache guard; none is rendered. Case closed by source inspection of the candidate file.

**Case 2 - `N/A` rendered without a `title`.** Filed against
`resources/js/components/career/TeamOverview.vue:147,161,166,171,176,211`. At `ad23a8d5` every
unrecorded-value branch carries an accessible reason: the direct `title` branches at lines 153, 160, 167,
172, 177, 182 and 217, and the two remaining branches at 194-198 and 222-228 which render the shared
`resources/js/components/AbsenceValue.vue` component — that component exists specifically to replace a
bare `title` with a reason reachable by more than a mouse. No bare `class="v na"` text remains.

**Case 3 - em/en dash in shipped copy.** Filed against
`resources/js/components/career/TeamRoster.vue:121,648,692`. At `ad23a8d5` the four U+2013/U+2014
occurrences in that file are at lines 15, 28, 186 and 327, all inside `//` or `/* */` comment prose; no
rendered string carries one. Case closed by line inspection.

**Status note.** The three cases were not re-executed as part of this closure: the standing four-test
exception is spent, and a broad `UiHygieneTest` run falls under gate #294. Closure here rests on direct
source inspection of the named lines at `ad23a8d5`, which is the same evidence class the filing used
(line-referenced source reading). A future full-suite checkpoint (D2) re-confirms them mechanically.

## KI-174 `CockpitDeferredPropsTest` three RED: deferred `performance` region and `performance_input` flag absent - CLOSED 2026-12-03

**Filed.** Fullstack D1 triage at `fd9f3e2e`, 2026-11-27. `CockpitController` rendered `performance`
inline and shipped no `performance_input` prop, while the test expected an `Inertia::defer` secondary
region plus the capability flag. Confirmed absent at baseline `6cc3ede1` as well, i.e. test-ahead-of-
implementation rather than a regression.

**Verified fixed at `ad23a8d5`.** `app/Http/Controllers/Career/CockpitController.php:338` ships
`'performance_input' => $run->acceptsPerformanceObservations()`, and `:339` ships
`'performance' => Inertia::defer(fn (): array => $this->performanceSection($run), 'cockpit-secondary', true)`.
The test's three cases each have a matching implementation surface:
`keeps the deferred performance reading out of the first cockpit payload` (`:35-36` expects
`performance_input` true and `performance` missing), `returns the deferred performance reading on its
group partial reload` (`:45-48` loads group `cockpit-secondary` and expects `performance.enabled` true,
the five observation types, and an empty `observations` list), and `carries the capability flag false
without requesting a deferred region the page will not draw` (`:61-62`). The `acceptsPerformanceObservations()`
capability method the flag reads is at `app/Http/Controllers/Career/CockpitController.php:843`'s region.

**Status note.** As with KI-173, closure rests on source inspection at `ad23a8d5` rather than execution:
the four-test exception is spent and a `CockpitDeferredPropsTest` run falls under gate #294. D2 re-confirms
mechanically.

## KI-175 `career-cockpit.spec.ts:501` final assertion: `/training` renders no `Recommended` chip - OPEN

**Filed.** D3 browser census at composed candidate `a806550b`, 2026-12-03. The case
`records Energy through the cockpit correction and then marks one action` passes every cockpit-side
assertion and fails its last line:

```
await go.click();
await page.waitForURL(/\/training$/);
await expect(page.getByText('Recommended', { exact: true })).toHaveCount(1);   // received 0
```

**Tree state.** Pre-existing, not composition drift. `resources/js/pages/Career/TrainingDetail.vue`,
`app/Http/Controllers/Career/TrainingDecisionController.php`,
`app/Services/Advisor/TrainerAdvisor.php` and `app/Models/TrainingRun.php` are all byte-identical to
master `8e52247f` (`git diff --stat 8e52247f -- <path>` empty for each), and the same locator with the
same expected/actual failed in the c2 baseline run at `d378b0aa`. The cockpit half is green in the same
execution: state panel reads `60/100`, the advisor ranks (`Recommended action`,
`Speed is 200 below target (the largest deficit).`, a `Source: … read 20dd-dd-dd` line), `Go to Speed`
measures ≥44 px, and both axe scans report no violations.

**Cause, not yet proven.** The chip at `TrainingDetail.vue:790` renders on
`discipline.recommended`, computed at `:661` as `option.key === props.advisor.action`. That prop arrives
from `TrainingDecisionController::advisorSection()` (`:635`) as `$advice->recommendation?->action`, and
`TrainerAdvisor::bandAdvice()` (`:188`) leaves the recommendation null when `largestDeficit()` finds no
stat below target. Since `/training` resolves its stats through `statsSource()` while the cockpit uses a
different section builder, the two screens can rank differently for the same run. Not reproduced outside
the browser: the failure DB was reset by the following suite.

**Status.** Not fixed. The only files on the failing path are master-identical, so a fix would change
shipped advisor behaviour with no composition justification.

## KI-176 `career-skills-planner.spec.ts:406`: budget-bar case hangs 240 s on an out-of-pool fixture - OPEN

**Filed.** Same census at `a806550b`, 2026-12-03. `moves the budget bar after each add and each remove`
waits on `getByRole('checkbox', { name: 'Plan Gourmand' }).first()`, which resolves to
`<input disabled type="checkbox" aria-label="Plan Gourmand"/>` and never becomes checkable (454 retries,
`Test timeout of 240000ms exceeded`).

**Tree state.** Pre-existing. `tests/browser/career-skills-planner.spec.ts` is byte-identical to master
`8e52247f` (`git diff 8e52247f -- <path>` empty), and master's `SkillsPlannerController` gates by
`export_id` the same way.

**Cause.** `SkillsPlanner.vue:613` disables a row unless `row.in_pool`.
`SkillsPlannerController.php:499` derives `inPool` from `$effective['available']`, which comes from
`RunSkillInventory::availableExportIds()`; that set is built only from the card's `skills_unique`,
`skills_innate` and `skills_awakening` plus imported evidence. The spec's `PRIORITIES` names
`Gourmand` (export `201351`) and `Unstoppable` (export `202371`); Agnes Digital's cards (`24`, `95`) hold
unique ids `100191` / `110191` and their innates, so neither skill is in the pool and the gate disables
them correctly. The pool gate landed `5ce7ec85` (2026-11-04); the spec landed `7bb664f3` (2026-11-05),
i.e. after the gate, so this is a fixture-selection defect rather than a product regression. **[2026-12-08 Docs amendment, pending review: the withdrawal this line states is recorded in the Docs reconciliation ledger §30-§31; the `in_pool` mechanism named above is no longer what `SkillsPlanner.vue` binds (HEAD uses `:disabled="row.id === null"`), so the cause text is retained as the original filing, not as current fact.]**

~~**Status.** Not fixed. Remediation needs an owner ruling: re-point the fixture at in-pool skills of the
card it creates, or seed a card whose pool contains `201351`/`202371`. Changing the gate would alter
shipped game-rule behaviour; changing the fixture would weaken what the case asserts.~~

**Status (2026-12-08, Docs, superseding the paragraph above - kept strikethrough as provenance).** Not
fixed. The re-point/re-seed choice is WITHDRAWN: it was argued against an `in_pool` gate that HEAD no
longer implements. `SkillsPlanner.vue` disables on `row.id === null`, where `row.id` comes from
`Skill::availableOnGlobal()->whereIn('name', ...)` - i.e. Global release status and `name_is_client`,
not run-inventory membership. A ruling must be argued against that path, and the database is required
to settle which predicate excludes the skill. Source inspection alone cannot close this row.

**[2026-12-10 Docs qualifier, the ACCEPT-HOLD condition. Neither the `in_pool` explanation nor its
withdrawal is proven as the checkbox's cause. Measured at HEAD: `SkillsPlanner.vue:595` disables the
plan checkbox on `row.id === null` alone, but `in_pool` is still consumed at
`SkillPlanRow.vue:155,174,180` for the recorded/owned affordances, so the 2026-12-08 statement that
`in_pool` is "no longer what `SkillsPlanner.vue` binds" is itself too strong. `id` and `in_pool` are
independent fields (`SkillsPlannerController.php:592-593`: `id` from the catalogue lookup, `in_pool`
from `$effective['available']`). Settling it needs the database and a spec run, not a further reading.]**

**[2026-12-10 Docs correction (C1, Audit review of `18ae031f`): the span `592-593` above is imprecise.
Measured: `id` is at `SkillsPlannerController.php:568`, `in_pool` at `:592`. The substance is unchanged
(they are independent fields); only the citation is corrected.]**
