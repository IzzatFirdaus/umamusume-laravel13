# Screen Specification

Product: **Trainer Desk** (local-only Laravel 13 tool for Trainers of the Global English version of *Umamusume Pretty Derby*). This document is the authoritative screen-level specification: every user-facing screen, its states, actions, validation, access rules, dependencies, and known gaps.

## 1. Purpose & Scope

Scope of this spec:

- All server-rendered Blade screens reachable from `routes/web.php`.
- The shared layout shell (nav, flash, theme, skip link) and the 404 error screen.
- Cross-screen workflows (run lifecycle, guided turn logging, historical import, review resolution).
- Gaps and contradictions found while tracing routes → controllers → views → Form Requests → tests.

Out of scope (summarized only where a screen touches them):

- The fetch engine and its artisan commands (`uma:fetch`, `uma:reparse`, `uma:backup`) — CLI surfaces, not screens; several screens reference them in empty-state copy.
- The read-only JSON API (`/api/v1`) — a machine surface with no visual layer (`DESIGN.md` §4.6 calls it "no visual surface"); recorded in §4.15.
- The `.agents/` skill-automation tooling layer — touches no catalog or run tables (`README.md`).

Repository terminology preserved throughout: **Trainer** (the single user), **trainee** (an Umamusume entry), **run**, **turn**, **deck**, **scenario**, `[Global]` (the Global English release server), **provenance** (source URL + fetch record). The characters are Umamusume, a humanoid race; equine vocabulary is a lore-gate failure (`CONSTRAINTS.md` C-4) and appears nowhere in this document's screen copy.

Evidence labels used below:

- **Implemented** — route + controller + view traced in this tree.
- **Partially Implemented** — screen ships, but a required-behavior element is missing or unresolved (named in its Gaps section).
- **Referenced but Missing** — a route, field, story, or component exists in docs/backend without a reachable UI (or vice versa).
- **Planned / Unknown** — PRD priority tier not yet built, or behavior not established by any repository source.

Access model (applies to every screen, so it is stated once): this tool has **no authentication surface, by design** (PRD NFR-1, PRD §6.1, `ARCHITECTURE.md` §8). One Trainer, one machine, loopback only. Every Form Request's `authorize()` returns `true`. "Unauthorized access" therefore does not exist as a screen state; the only refusals are resource-resolution failures (unknown id/slug → 404) and nested-ownership checks (a turn belonging to another run → 404 via `abort_unless`, `TrainingRunController::updateTurn/destroyTurn`). Environment restriction: the app **must not be exposed** beyond loopback (`README.md`).

## 2. Screen Inventory

Areas used (the repository's own grouping, not forced onto generic categories):

- **Runs** (Trainer-owned data, the primary workflow) — `SCR-RUN-*`
- **Catalog** (engine-written reference data, read-only) — `SCR-CAT-*`
- **Skills** (reference data; the PRD's "Screen D") — `SCR-SKL-*`
- **Support cards** (reference data) — `SCR-SUP-*`
- **Review** (Trainer decisions over engine proposals) — `SCR-REV-*`
- **Career** (the Trainer Desk 2.0 Inertia screens; `ADR-0020` §1) — `SCR-CAR-*`
- **System** — `SCR-SYS-*`

Navigation shell: `resources/js/layouts/AppLayout.vue`, the Inertia SPA shell (`ADR-0020` §1). Ten primary nav destinations in DOM order — Dashboard, New Career, Careers, Legacy Lab, Veterans, Support Cards, Skills, Review, Database, Settings — plus a focus-revealed "Skip to content" link targeting `main#main`, and zero named absences (`to: null`). *Corrected 2026-10-07; the paragraph previously read "Nine … Veterans is a named absence (`to: null`) until the D16 slice lands, so the count is eight live plus one, which is Miller's Law (plan §13)." D16 landed and Veterans became a real screen, "Careers" was added when the run list gained its only inbound link, and the Database hub repointed an existing label rather than adding one. The count is therefore ten live destinations against plan §13's "at or under eight", which is a constraint breach rather than a cosmetic note. Only four carry `inBar` on mobile (Dashboard, Careers, Legacy Lab, Support Cards) and the other six sit behind the More panel, so the ten-row list is the desktop sidebar. Whether that merges is an owner ruling rather than this slice's call.* `/` renders `SCR-CAR-001` (route name `home`), so the Dashboard is the landing screen. The Blade shell this paragraph used to describe (`resources/views/components/layout.blade.php`) was deleted in slice B1; the three error documents render themselves (`AppServiceProvider` composes them in place of the shell).

## 3. Screen Matrix

| ID          | Screen                                          | Area          | Actor   | Access                     | Route                                                                                                                                                                                                                  | Status                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
| ----------- | ----------------------------------------------- | ------------- | ------- | -------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| SCR-RUN-001 | Training runs (list)                            | Runs          | Trainer | none required (local-only) | `GET /training-runs` (`runs.index`)                                                                                                                                                                                    | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-RUN-002 | New training run                                | Runs          | Trainer | none required              | `GET /training-runs/create` (`runs.create`)                                                                                                                                                                            | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-RUN-003 | Run detail & turn log                           | Runs          | Trainer | none required              | `GET /training-runs/{run}` (`runs.show`) → 302 to `runs.cockpit`                                                                                                                                                        | **Retired 2026-10-09 (F2).** The 2.0.0 record screen is retired: every write it owned now has a 2.0 owner reachable from the Cockpit (plan §9.6), so `GET /training-runs/{run}` redirects to `SCR-CAR-011` (`runs.cockpit`); `{run}` still binds, so a missing id 404s. The 38 feature files and 9 browser specs that depended on SCR-RUN-003 rendering were swept in the same commit.                                                                                                                                                                                                                                                                                                              |
| SCR-RUN-004 | Import a historical run (form)                  | Runs          | Trainer | none required              | `GET /training-runs/import` (`runs.import`)                                                                                                                                                                            | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-RUN-005 | Import preview & confirm                        | Runs          | Trainer | none required              | `POST /training-runs/import/preview` (`runs.import.preview`)                                                                                                                                                           | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-CAT-001 | Umamusume catalog                               | Catalog       | Trainer | none required              | `GET /umamusume` (`catalog.index`)                                                                                                                                                                                     | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-CAT-002 | Umamusume profile detail                        | Catalog       | Trainer | none required              | `GET /umamusume/{slug}` (`catalog.show`)                                                                                                                                                                               | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-SKL-001 | Skill search (Screen D)                         | Skills        | Trainer | none required              | `GET /skills` (`skills.index`)                                                                                                                                                                                         | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-SKL-002 | Skill detail                                    | Skills        | Trainer | none required              | `GET /skills/{skill}` (`skills.show`)                                                                                                                                                                                  | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-SUP-001 | Support-card catalog                            | Support cards | Trainer | none required              | `GET /support-cards` (`support-cards.index`)                                                                                                                                                                           | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-SUP-002 | Support-card detail                             | Support cards | Trainer | none required              | `GET /support-cards/{card}` (`support-cards.show`)                                                                                                                                                                     | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-REV-001 | Match review queue                              | Review        | Trainer | none required              | `GET /review` (`review.index`)                                                                                                                                                                                         | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-REV-002 | Match review detail | Review | Trainer | none required | `GET /review/{candidate}` (`review.detail`) | Implemented; registered 2026-11-18 from AUD-20261118-001 §3.1's registry gap. Read plus the resolve/reopen writes on the same candidate; `ReviewController::show` renders `Review/Detail`. |
| SCR-VET-001 | Veteran library                                 | Veterans      | Trainer | none required              | `GET /veterans` (`veterans.index`)                                                                                                                                                                                     | Implemented 2026-10-06 (D16 read half); favorite, archive, delete and the Spark-graded sorts are named absences. *Corrected 2026-10-07 (D16 write half): this row also said nothing in the build files a Veteran yet. That was true on 2026-10-06 and is now false; `SCR-VET-003` files one*                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| SCR-VET-002 | Veteran detail                                  | Veterans      | Trainer | none required              | `GET /veterans/{veteran}` (`veterans.show`)                                                                                                                                                                            | Implemented 2026-10-06 (D16 read half); the six-node graph is not re-rendered here, it is one link away in the Legacy Lab                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       |
| SCR-VET-003 | Save Veteran                                    | Veterans      | Trainer | none required              | `GET /training-runs/{run}/veteran` (`runs.veteran`), written by `POST` (`runs.veteran.store`)                                                                                                                          | **Built, not landed** 2026-10-07 (D16 write half): props and request gates green, browser spec written and unrun, `npm run build` blocked by another session's `Preferences/Edit.vue`. First caller of `RecordVeteran`. Factor analysis, a legacy value and a best use are held (`ADR-0020` §3) and print `N/A` with the ruling. **Corrected same day: the build cleared, the gate ran on a scratch database, all five cases green.** It found and fixed one axe-only defect: the Japanese name was printed in `text-ink-faint`, a documented non-text token at 2.99:1                                                                                                                                                                                          |
| SCR-VET-004 | Veteran comparison                              | Veterans      | Trainer | none required              | `GET /veterans/compare` (`veterans.compare`)                                                                                                                                                                           | **Built, not landed** 2026-10-07 (D16): same blocker and same gate state. Up to four careers, recorded values only, and distinct from `legacy.compare`, which compares configurations and needs a read-back. **Corrected same day: the gate ran and is RED.** `Compare.vue:85` sends `router.get` the key `'veterans[]'` over an array, so the request refuses it and `back()` lands on `/veterans` instead of a two-column comparison. Defect named; ruled and fixed at `Compare.vue:86`, and the re-run is 8 passed / 1 failed (exit 1) with the one failure this screen's own URL assertion, which matches `veterans[]=N` while Inertia emits `veterans[0]=N`. Two-column render still unasserted in a browser, so gate 8/9 and not landed                   |
| SCR-VET-005 | Transfer requests | Veterans | Trainer | none required | `GET /veterans/transfers` (`veterans.transfers`) | Implemented; registered 2026-11-18 from AUD-20261118-001 §3.1. `TransferRequestController::index` renders `Veterans/TransferRequests`; completion and withdrawal write through `/transfers/{transfer}` (`transfers.complete`, `transfers.withdraw`). |
| SCR-CAR-001 | Dashboard (2.0 landing screen)                  | Career        | Trainer | none required              | `GET /` (`home`)                                                                                                                                                                                                       | Implemented 2026-10-06 (D1); panels for builds and legacy-goal gaps are named absences                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
| SCR-CAR-002 | Scenario Selection (wizard step 1)              | Career        | Trainer | none required              | `GET /career/setup/scenario` (`career.scenario`), written by `PUT` (`career.scenario.store`)                                                                                                                           | Implemented 2026-10-06 (D2); all six wizard steps are live now that Preflight landed (`SCR-CAR-010`, D7), so the step nav holds no named absence                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |
| SCR-CAR-003 | Trainee Selection (wizard step 2)               | Career        | Trainer | none required              | `GET /career/setup/trainee` (`career.trainee`), written by `PUT` (`career.trainee.store`)                                                                                                                              | Implemented 2026-10-06 (D3); the growth-rate and scenario-suitability filters are omitted, no column holds either                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |
| SCR-CAR-004 | Trainee Profile (wizard step 2, read screen)    | Career        | Trainer | none required              | `GET /career/setup/trainee/{umamusume}` (`career.trainee.profile`)                                                                                                                                                     | Implemented 2026-10-06 (D3); career goals, growth rates, hint skills and evolution skills are omitted by ruling; version, stat distribution, inheritance and support types are named absences                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   |
| SCR-CAR-005 | Build Target (wizard step 3)                    | Career        | Trainer | none required              | `GET /career/setup/target` (`career.target`), written by `PUT` (`career.target.store`)                                                                                                                                 | Implemented 2026-10-06 (D4); the brief's fifth purpose (Competitive Build), risk tolerance and per-skill marks are not recorded, each stated on the page                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| SCR-CAR-006 | Legacy Lab (browse, run builder and compare)    | Career        | Trainer | none required              | `GET /legacy` (`legacy.index`), `GET`/`PUT /legacy/{run}` (`legacy.builder`, `legacy.update`), `GET /legacy/compare` (`legacy.compare`)                                                                                | Implemented 2026-10-05 (D5 run-scoped, `05e9584`); record only, and registered on the pass that filed `SCR-CAR-008`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| SCR-CAR-007 | Support Deck Builder (run-scoped)               | Career        | Trainer | none required              | `GET /training-runs/{run}/deck` (`runs.deck`), written by `POST` (`runs.deck.sync`)                                                                                                                                    | Implemented 2026-10-05 (D6 run-scoped, `05e9584`); the ownership flag is client-side only, disclosed as such *Withdrawn 2026-10-10 (R2-06) by `ADR-0023` (D3, `fdebcc9`): the flag is a nullable `deck_slots.ownership` column, this screen posts one value per slot, and it reads back after a reload*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| SCR-CAR-008 | Legacy Select (wizard step 4)                   | Career        | Trainer | none required              | `GET /career/setup/legacy` (`career.legacy`), written by `PUT` (`career.legacy.store`)                                                                                                                                 | Implemented 2026-10-06 (D5-wizard); the six-node graph as nested list items, record-only, and the two library picks carried in the draft's `legacy_parents` key *Dated note 2026-10-31 (accuracy pass, `AUD-20261030-002`): the six-node graph in the sentence above is what the step shipped in October; `LegacySelectController.php:31-35` records that the graph is no longer built here (its run-scoped home is `InheritanceEvent.vue`), and the step is two parent cards beside the recorded Sparks. The "What inheritance actually does" table was corrected line by line against `docs/UMAMUSUME_REFERENCE.md`: the Blue row prints §1.5.2's career-start stat award (+5, +12 or +21 for one, two or three stars) and the Pink row its aptitude grades (one at ★1 up to four at ★10 to 18), which the page had swapped; the separate "Unique-skill factor" row is gone because inheriting a unique skill IS the Green Spark (§1.5.1, §1.5.2) and its facts, the three-star guarantee, the one-to-three hint levels and §1.4.4's 10%-a-level point cut, now live in the Green row; the White row splits §1.5.2's skill and competition kinds and carries §1.5.1's timing (mid-run only, never at career start); a Scenario row was added for §1.5.2's about 10 to 30 per stat and over 200 when stacked; and the unsourced "Enhanced spark" row is removed, no source in the corpus naming an enhanced Spark, so nothing replaces it. `factor` in shipped copy is `Spark` (`lang/en/uma.php:90`). Two sentences were rewritten against the code that performs them: the picker does not hide the trainee you are running (`pickOptions()` lists the library unfiltered, while `assertNoOwnTrainee` and `assertParentsDiffer` are the refusals), and empty slots are this tool's record-only allowance rather than a client rule (§1.5.4 requires two ancestors when a run starts). The projected-start column reads "Base cap" while the draft holds no scenario, because `ScenarioCaps::scenarioCaps()` then returns the 1200 baseline instead of a scenario's ceilings. A refused write now prints its reason beside the field it refuses (`career-legacy-deck-steps.spec.ts`): the step carried no binding for `legacies.{i}.sparks.{j}.target`, and the pair is reachable because `BaseSelect` is a fragment component that declares no `change` emit, so the editor's `@change="spark.target = ''"` is dropped and a flipped category keeps its old target. Reported, not changed: §1.5.4's ❌ slot-count bound (one Blue, one Pink, at most one Green, unbounded White) is not policed here, `LegacySelectionPayload::RANK_LETTERS` carries `UG` which this corpus does not, and neither mechanism table states a `<caption>` or a `th scope`.* |
| SCR-CAR-009 | Support Deck Select (wizard step 5)             | Career        | Trainer | none required              | `GET /career/setup/deck` (`career.deck`), written by `PUT` (`career.deck.store`)                                                                                                                                       | Implemented 2026-10-06 (D6-wizard); six slots with OWNED/RENTED in the draft, seven types, the D6 analysis beside them. *Dated note 2026-10-10 (R2-06): the draft's flag is not the end of its road, it is Preflight's input. The step kept printing "The deck table has no column for it yet" after `fdebcc9` gave the table one; the sentence now says what the writers do, and `career-legacy-deck-steps.spec.ts` asserts it rendered* *Dated note 2026-10-30 (deck summary): the step gained `components/support/DeckSummary.vue`, mounted between the `g-side` grid and the duplicate rule, printing each assigned position (card, type, rarity, the OWNED/RENTED flag, the level on screen and the break tier that level needs) beside a per-card value ladder from 0 breaks to Max Limit Break. The ladder is `CardRarity::levelAtBreak()` (SSR 30/35/40/45/50, SR 25/30/35/40/45, R 20/25/30/35/40, `UMAMUSUME_REFERENCE.md` §1.4.2) and each tier's figures come from `SupportCardEffects::atLevel()`, so the step says what a card of that rarity is worth at each level while storing no break count, which `ADR-0014` declines and `ADR-0029` D1 keeps a numerator. The level column reads the form rather than the draft and moves on the keystroke: `career-deck-summary.spec.ts` counts requests to prove no `PUT` follows it. Four statements the step printed were corrected against the corpus and the write path: position six no longer says it takes a borrowed card (`DeckSlot::positionLabel()`, `ADR-0014` correction 1, any card may occupy it), the duplicate rule no longer claims the picker hides a card the deck holds (it lists the draft's own cards so a slot can be re-set, and the save is what refuses the repeat), Scenario link on a card renders a named absence instead of a zero when no scenario is chosen, and the gauge pace is attributed to the guides with its §1.1.3 and §1.4.3 citations instead of stated as a measured rate.* *Dated note 2026-10-30 (audit AUD-20261030-001, F-01 and F-02): the section's two table families scroll inside labelled, keyboard-focusable regions (`role="region"`, `tabindex="0"`, named "Assigned support cards, scrollable" and "`<card>` values by level, scrollable"), so a 320 px viewport reads `documentElement.scrollWidth === 320` with three cards assigned, the section open, in both themes, and the document pans 0 px; 390, 768 and 1280 read the same. `contain-paint` on the wrapper is what contains it here: measured on the rendered page, `overflow-x: auto` alone still panned the root 73 px, and neither `@container` nor `min-w-0` changed that. The rarity-ceiling sentence left the risk hue for ink, because it states a published cap rather than a danger and read 4.15:1 in the dark theme against WCAG 1.4.3's 4.5:1; in ink it measures 13.99:1 dark and 13.93:1 light at all four widths (`career-deck-summary.spec.ts` recomputes both readings with the audit's instrument).* *Dated note 2026-10-30 (same audit, parts A and B): the section is closed by default now. `open` is gone from the `<details>` and no state is persisted, so arrival at a narrow viewport reads the assigned count without the reference table being on the page at all (the closed state measures `documentElement.scrollWidth === 320` at 320 px in both themes), while the open-state figure above is re-measured at three assigned cards and again at six, four widths, both themes. The reason is the preview/detail split (`IA-4`, `GP-8`): the decision surface is the six slot rows and the diagnostics beside them, and the ladder is consulted rather than read continuously, so the count stays inside `<summary>` and the collapsed line states what it hides. Each scroll region also carries `p-2 scroll-p-2`: measured at 320 px, a focused child lands flush against the region's right edge (element right 287.17 against the clip at 287) and `contain-paint` cut the house `2px`/`2px`-offset ring there, so the region reserves the ring's room both in layout and in scroll-into-view.*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
| SCR-CAR-010 | Review and start, "Preflight" (wizard step 6)  | Career        | Trainer | none required              | `GET /career/setup/preflight` (`career.preflight`), written by `PUT` (`career.preflight.store`)                                                                                                                        | Implemented 2026-10-06 (D7); the wizard's one write, composing the five entered steps and creating the run                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
| SCR-CAR-011 | Career Cockpit (the run-scoped primary screen)  | Career        | Trainer | none required              | `GET /training-runs/{run}/cockpit` (`runs.cockpit`), the one write posting to `PUT /training-runs/{run}/turns/{turn}` (`runs.turns.update`)                                                                            | Implemented 2026-10-06 (D8); read-only, the action grid's seven entries each link to the screen that owns the action today, and the milestone timeline and the scenario panel are named absences. *Dated note 2026-10-07 (E1): the second absence is closed. The scenario region mounts `ScenarioPanel.vue` (`SCR-CAR-019`); the milestone timeline stays an absence in this region, where the left column renders the run race strip.* *Dated note 2026-10-09 (F2): the Cockpit owns the run-identity writes. Header edits (status, scenario, grade-point period) post through `runs.update`; the correction section selects any recorded turn via `?edit_turn=` and posts `runs.turns.update` / `runs.turns.destroy`; the delete door's second step names the run's cascading children (turns, race entries, turn events, skills, deck slots, and the linked Veteran).* *Dated note 2026-10-10 (FD-4, phase G): the advisor rail gained a recorded-action slot, `components/career/RecordedActionCard.vue`, mounted through `NextDecision.vue` and fed by `advisor.decision.recorded_action`. It quotes the decision snapshot stored on the row when the action was taken, so it never re-advises an old turn, and it is empty for every run whose turns predate the snapshot column.* *Dated note 2026-11-01 (v3.0.0 cockpit surgery, `202e8753`): three of the shapes this row describes are gone. The action grid retired - the career stepper (`CareerLayout.vue:131`) is now the home of every destination it printed, and Rest and Recreation record through the Training screen the stepper reaches. The scenario panel no longer mounts in this region: it moved behind its own door to `SCR-CAR-029`. The inline team-state editor moved to `SCR-CAR-028`. `Where to go` now carries 9 doors for Unity Cup and 8 for the other three, measured at 320px. The earlier note's claim that "the left column renders the run race strip" is also stale: `3d8c5ee2` removed that mount, and the orphaned spec is tracked as KI-147.* |
| SCR-CAR-012 | Training Decision detail                        | Career        | Trainer | none required              | `GET /training-runs/{run}/training` (`runs.training`), the one write posting to `POST /training-runs/{run}/turns` (`runs.turns.store`)                                                                                 | Implemented 2026-10-07 (D9); five option cards, the per-training yield and the failure rate held unsourced and rendered `N/A` with the exclusion in the `title`. *Dated note 2026-10-10 (FD-4, phase G): the write now carries the action noun. `Train` posts `choice` as `training-<Stat>` for the card pressed, and `StoreTurnEntryRequest` refuses a value `App\Enums\TurnChoice` does not declare; the turn row stores it and `NextDecision::snapshotFor()` stores the advisor's payload beside it as it stood before the turn. The card's own readings are unchanged.*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| SCR-CAR-013 | Race Decision                                   | Career        | Trainer | none required              | `GET /training-runs/{run}/races` (`runs.races.decision`), the one write posting to `POST /training-runs/{run}/races` (`runs.races.store`)                                                                              | Implemented 2026-10-07 (D10); the races at the turn being decided, the win figure held on `ADR-0016` and the readiness band pending the owner's ruling, both rendered `N/A`, and four of the brief's ten fields named absent with their reason                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |
| SCR-CAR-014 | Event Decision                                  | Career        | Trainer | none required              | `GET /training-runs/{run}/events` (`runs.events.decision`), the one write posting to `POST /training-runs/{run}/events` (`runs.events.store`)                                                                          | Implemented 2026-10-07 (D11); record-only: known outcomes are derived from this run's own recorded choices, the advisor refuses with its reason, and a choice without a recorded outcome carries the incomplete warning; no score or probability is computed                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| SCR-CAR-015 | Inheritance Event                               | Career        | Trainer | none required              | `GET /training-runs/{run}/inheritance` (`runs.inheritance`), written by `POST` (`runs.inheritance.store`)                                                                                                              | Implemented 2026-10-07 (D12); record-only: predicted section shows sourced Spark probabilities and star-roll odds, observed section records the Trainer's entered inspiration outcomes via TurnEvent, milestone timeline with three fixed events                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |
| SCR-CAR-016 | Skills Planner                                  | Career        | Trainer | none required              | `GET /training-runs/{run}/skills` (`runs.skills.planner`), the one write posting to `PUT /training-runs/{run}/build-target` (`runs.build-target.update`)                                                               | Implemented 2026-10-07 (D13); the four skill states, the SP coverage warning, the sourced hint ladder priced per skill, and the race-fit cells that compare only what a source maps                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| SCR-CAR-017 | Career Timeline                                 | Career        | Trainer | none required              | `GET /training-runs/{run}/timeline` (`runs.timeline`)                                                                                                                                                                  | Implemented 2026-10-07 (D14); read-only, corrections flagged by timestamp comparison because the model has no prior-values column, no separate corrections log, and the `◉`/`○` glyphs are reserved for Phase E deadlines. *Dated note 2026-10-09 (F2): Read-only. Corrections are made on the Cockpit (`SCR-CAR-011`); no write route is bound here.*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       |
| SCR-CAR-018 | Career Result                                   | Career        | Trainer | none required              | `GET /training-runs/{run}/result` (`runs.result`)                                                                                                                                                                      | Implemented 2026-10-07 (D15); "build quality" omitted as a ruling (a target-completion percentage, a skill-coverage figure and an inheritance-quality figure are all held computation), Save Veteran is a door to `SCR-VET-003`, and the deficit is `TrainerAdvisor::deficits()` rather than a second copy                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
| SCR-CAR-019 | Scenario panel shell                            | Career        | Trainer | none required              | mounted inside `SCR-CAR-011` (the Cockpit's scenario region); no route of its own                                                                                                                                      | Implemented 2026-10-07 (E1), browser gate green at 8 passed: branch-free registry per gate G-33, no renderer registered yet, every widget falls to `ResourceMeter` or `WidgetFallback`, and the PARTIALLY DOCUMENTED badge does not render today because all four Global scenarios are documented or silent. *Dated note 2026-10-07 (E2): "no renderer registered yet" is superseded. `career_goals` now resolves to `UraPanel.vue` (`SCR-CAR-020`); widgets still fall to `ResourceMeter`, and the flags E3 and E4 own still fall to `WidgetFallback`.* *Dated note 2026-10-07 (E6): the badge's partial arm renders. The badge reads `partially_documented`, per the owner's ruling at plan §4.1 item 6, and the strip that arm belongs to is `SCR-CAR-024`.* |
| SCR-CAR-020 | URA panel (SCREEN-014)                          | Career        | Trainer | none required              | mounted by `SCR-CAR-019` inside the Cockpit's scenario region, reached by the `career_goals` flag; no route of its own                                                                                                 | Built 2026-10-07 (slice E2), browser gate green at 10 passed. Three modules, two of them named absences. Career goals are unrecorded (no `trainee_goals` table) and Happy Meek has no stored level, so both render `N/A` with the reason; the mandatory race set is the one module with real data, read through `RaceCatalogSlot::isAtOrBeforeTurn()`                                                                                                                                                                                                                                                                                                                                                                                                           |
| SCR-CAR-021 | Unity Cup panel — the Team Cockpit (SCREEN-015) | Career        | Trainer | none required              | mounted by `SCR-CAR-019` inside the Cockpit's scenario region, reached by the `team_race` and `team_rank_ladder` flags; no route of its own                                                                            | Built 2026-10-07 (E3); read-only — no UI write records a team rank, a burst state or a Spirit reading, so every recorded figure the run lacks renders `N/A` or a named absence, and the burst-band table renders with the Extreme-counting caveat of run report §8.2                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| SCR-CAR-022 | Trackblazer panel (SCREEN-016)                  | Career        | Trainer | none required              | mounted by `SCR-CAR-019` inside the Cockpit's scenario region, reached by the `grade_objectives`, `shop` and `epithet_routes` flags; no route of its own                                                               | Built 2026-10-07 (slice E4); read-only mirror of `TurnEvents\ShopPurchasePayload` for purchases, of `TrainingRun::gradePeriods()` for grade rows, and of `TrainingRun::epithetProgress()` for the checklist. Catalogue is config order; no `recommended` flag, no "best value" sort, no default selection, and the shop rotation is named absent in copy. The Cockpit's action area gains a "Shop" button (Trackblazer only) that scrolls and focuses the Shop heading. The official finale name "Twinkle Star Climax" is §7 conflict row 31 (UNVERIFIED) and renders as a named absence, never as a string.                                                                                                                                                    |
| SCR-CAR-023 | Scenario Race Planner (SCREEN-017)              | Career        | Trainer | none required              | `GET /training-runs/{run}/races/planner` (`runs.races.planner`), the one write posting to `POST /training-runs/{run}/races` (`runs.races.store`)                                                                       | Implemented 2026-10-07 (slice E5); the whole calendar in four groups (mandatory / upcoming / optional / rival, the last a named absence because no column marks a rival race), a reward comparison of up to four selected races with the ten aligned rows, and the target alignment in plain words with no score and no percentage. Win probability and expected risk render `N/A` with the `ADR-0016` blocker in the `title`; the brief's recommendation block is not built, and the deadline region states the next obligation and its turn rather than promising none will be missed                                                                                                                                                                         |
| SCR-CAR-024 | Our Grand Concert baseline strip (SCR-017)      | Career        | Trainer | none required              | mounted by `SCR-CAR-019` inside the Cockpit's scenario region, drawn where every panel flag is off; no route of its own                                                                                                | Built 2026-10-07 (slice E6); the strip the panel region draws when a scenario composes no panel, which is the fourth `[Global]` scenario's whole surface. The badge reads `partially_documented` (owner ruling 2026-10-07), the five published caps render as base + bonus + cap through `ScenarioCaps`, and the scenario's own one-line reason its panels are off comes from config. No song, lesson or token string renders: the mechanics are sourced, the client's screen text is not measured                                                                                                                                                                                                                                                              |
| SCR-CAR-025 | Career Snapshot — entry                      | Career        | Trainer | none required              | `GET /career/snapshot` (`career.snapshot`)                                                                                                             | Implemented 2026-10-23 (FQ-16=A); a second door beside the wizard's: a career that is already under way enters at its own snapshot's position rather than replaying steps 1–3. Read-only until the POST below it commits |
| SCR-CAR-026 | Career Snapshot — setup                      | Career        | Trainer | none required              | `GET /career/snapshot/setup` (`career.snapshot.setup`)                                                                                                 | Implemented 2026-10-23 (FQ-16=A); the position and current state the entry reads, edited on their own screen |
| SCR-CAR-027 | Career Snapshot — review                     | Career        | Trainer | none required              | `GET /career/snapshot/review` (`career.snapshot.review`)                                                                                               | Implemented 2026-10-23 (FQ-16=A); the last read before `store` commits the snapshot. The three rows above were drawn in the HFW at Phase 4a and unregistered until now (§7-25) |
| SCR-CAR-028 | Career Team setup (the team-state write)          | Career        | Trainer | none required              | `GET /training-runs/{run}/team` (`runs.team`)                                                       | Implemented 2026-11-01 (`6f33ffc0`), the write the cockpit's `Edit team state` disclosure used to host. The gate is the scenario's capability flag (`composesPanel('team_rank_ladder')`), never a name: a run whose scenario records no team is redirected to `runs.cockpit` with the flash "Team state is only available for a scenario that records a team." The page mounts `UnityCupEditor` unchanged and hands it the two props it cannot read for itself, `action` (`runs.update`) and `status`; the editor owns its own submit, so the page adds no savebar. |
| SCR-CAR-029 | Career Scenario detail (the panel suite)            | Career        | Trainer | none required              | `GET /training-runs/{run}/scenario` (`runs.scenario-detail`)                                        | Implemented 2026-11-01 (`202e8753`), the page the cockpit's `Scenario detail` disclosure became. Hosts `ScenarioPanel` for every scenario, which is what keeps `CareerGoalsPanel` (ADR-0026, the trainee-goals board) hosted now that the disclosure is gone. Read-only: it writes nothing, and the team-state write is `SCR-CAR-028`. The payload is the same `scenarioSection()` the disclosure received, and the Trackblazer Pro Shop heading now lives here, which is why the cockpit's `Shop` door navigates rather than scrolling. *Dated note 2026-11-10 (`S-RS-VISUAL-1`, owner rulings W.1 = C and W.2 = run-state primary): the Unity Cup page now renders one 12-track card grid, `components/scenario/ScenarioCardGrid.vue`, in the order and at the spans the HFW draws (`docs/design-research/scenario-detail-hfw-2026-11-09/scenario-detail-hfw.html`): Team Race, Unity Cup progress, Burst count bands, Special Training, Trainee goals, Mandatory races, Team race coverage, Team race shape, Team, Spirit, Team Rank, Team stat grades, with the reference strip (`Unity Cup`, `Published stat caps`) outside the grid. Every card heads itself with a plain `h2` and the page prints no `CapsuleHeader`; `DESIGN.md` §2.3 carries the dated exception. The four sub-12 rows are the drawing's own holes and are kept deliberately — `6493326a`'s row-3 closure is reverted by that ruling. `UnityCupPanel` keeps its two registrations and delegates the grid; `CareerGoalsPanel` keeps drawing URA's and Our Grand Concert's goals and stands down for Unity Cup, where the grid places them. `tests/browser/scenario-detail-order.spec.ts` pins the order, the spans and the absent chrome.* |
| SCR-CAR-030 | Run settings (run identity read) | Career | Trainer | none required | `GET /training-runs/{run}/settings` (`runs.settings`) | Implemented; registered 2026-11-18 from AUD-20261118-001 §3.1. A read page: every field still writes through the one `runs.update` owner (`CockpitController::settings` → `Career/RunSettings`). |
| SCR-CAR-031 | Confirm delete (run) | Career | Trainer | none required | `GET /training-runs/{run}/delete` (`runs.confirm-delete`) | Implemented; registered 2026-11-18 from AUD-20261118-001 §3.1. Names the cascading children before the destructive step; the `DELETE` remains on `runs.destroy` (`Career/ConfirmDelete`). |
| SCR-CAR-032 | Turn correction | Career | Trainer | none required | `GET /training-runs/{run}/turns/{turn}/edit` (`runs.turns.edit`) | Implemented; registered 2026-11-18 from AUD-20261118-001 §3.1. A read page whose form PUTs to the one `runs.turns.update` owner (`Career/TurnEdit`). |
| SCR-SYS-001 | Page not found (404)                            | System        | Trainer | none required              | error rendering for any 404                                                                                                                                                                                            | Implemented                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| SCR-SYS-002 | Preferences                                     | System        | Trainer | none required              | `GET /preferences` (`preferences.edit`), written by `PUT /preferences` (`preferences.update`); Export by `GET /preferences/export` (`preferences.export`), Backup by `POST /preferences/backup` (`preferences.backup`) | Implemented 2026-10-04; extended 2026-10-07 (D18) with category shell and Game version panel (§7-5); extended 2026-10-08 (D18b) with the four stored preferences in one `settings` row, the Export stream and the server-side Backup, and the absence reasons named per class (Units is a sourcing absence, not a schema one)                                                                                                                                                                                                                                                                                                                                                                                                                                   |
| SCR-SYS-003 | Session expired (419)                           | System        | Trainer | none required              | error rendering for any 419                                                                                                                                                                                            | Implemented 2026-10-04 (§7-8)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   |
| SCR-SYS-004 | Server error (500)                              | System        | Trainer | none required              | error rendering for any uncaught failure                                                                                                                                                                               | Implemented 2026-10-04 (§7-8); standalone document, no database read                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| —           | Design preview                                  | System        | —       | —                          | `GET /design-preview`                                                                                                                                                                                                  | Deleted; README's stale row removed 2026-10-04 (§7-1)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |
| SCR-SYS-005 | Database hub                                    | System        | Trainer | none required              | `GET /database` (`database.index`)                                                                                                                                                                                     | Implemented 2026-10-07 (D17); links to Trainees, Support Cards, Skills, Races, Scenarios; three render the shared catalog component at their own `/database/*` address (no redirect, none ruled), two are new: Races from `RaceCatalogSlot` (`SCR-SYS-006`) and Scenarios from `config/scenarios.php` (`SCR-SYS-007`). Extended 2026-10-08 to eight area links: Events, Shop Items and Sparks. The "Not in this build" section that named those three as absences is deleted, not softened.                                                                                                                                                                                                                                                                     |
| SCR-SYS-006 | Race database                                   | System        | Trainer | none required              | `GET /database/races` (`database.races`)                                                                                                                                                                               | Implemented 2026-10-07 (D17); paginated `race_catalog_slots`, the offline state names the fetch command, unrecorded cells render `N/A` with their reason, and the wide table scrolls inside its own focusable region at 320px. No win probability and no readiness band (`ADR-0016`)                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| SCR-SYS-007 | Scenario matrix                                 | System        | Trainer | none required              | `GET /database/scenarios` (`database.scenarios`)                                                                                                                                                                       | Implemented 2026-10-07 (D17); prints `config/scenarios.php` as resolved (caps base+bonus+sum, widgets, every panel on or off as a word, `live_on_global`, `partially_documented`), with the config's `verified_at` labelled as a verification date. No scenario name in the page (D-240, gate G-33) *Dated note 2026-10-31 (HFW alignment): the page now draws `database-scenarios.html`'s three cards in order — Caps, Panels each scenario composes, Last rework — each a `div.card role="region"` holding `h2` + `table.t` + `p.note`, and the standalone "Matrix verified" band is gone: its sentence sits in the caps note, where the wireframe keeps its caveats, and the intro paragraph below stops repeating the same date, so the verification date is stated once. The per-scenario cards, their `DataTable`s and the `Head` intro stay app-only, below the spine, with one `p.note` above the first detail wrapper naming which table idiom is which. Recorded overrides: `(data: panel row order)` (the matrix lists rows in the config's key order, and read by panel every flag matches `config/scenarios.php`), `(copy: heading)` ("Last rework" over the mock's "Ruleset dates", ruled by `5fd9a8ad`), `(data: rework text)`, `(copy: caps note)`, and `(style: no current row)` (the mock marks its second row `tr.is-current`; no row of a reference matrix is current). The caps card now states its own absence: with an empty `scenarios.scenarios` config the page prints "No scenario matrix is configured" instead of a header row over no rows, which closes the ADR-0007 gap and ships with the `DatabaseTest` case that reaches it by configuration, and a cap a scenario does not publish reads `N/A` with a title rather than the `0` the old `capOf()` printed. `resources/css/app.css` drops the duplicate `.card:has(> table.t)` the Events commit added and keeps the one rule, now carrying its `scroll-padding`, which is how the 7-column matrix fits 320px without panning the document. `tests/browser/database-parity.spec.ts` pins the pairing, its recorded drift and the 320px reading.* |
| SCR-SYS-008 | Events reference                                | System        | Trainer | none required              | `GET /database/events` (`database.events`)                                                                                                                                                                             | Implemented 2026-10-08; ten recurring event types read from `config/reference.php`, transcribed from `docs/UMAMUSUME_REFERENCE.md` §4.4. Read-only, no write path, no filter. Server tags print as bracketed text, each row carries a `ProvenanceBadge`, and the §48 metadata row names the doc section, the anchor date and how to re-check it. Not an ingest: the config is a dated snapshot the tool never refreshes. *Dated note 2026-10-31 (HFW alignment): the page now draws the wireframe's bare catalogue card — a `div.card` wrapping a `table.t` whose accessible name is an `aria-label`, with the drawer still on the event name — and the two reference cards below it in `g-2`; the app-only intro and `SourceNote` moved after that spine. The catalogue's columns are the guide's (Event / Servers / Cadence / Mechanics / Source), not the mock's event chains and "Effects documented?" column, because §4.4 carries a cadence and mechanics per type and no per-event options; `HFW-OVERRIDE (data: table columns)` records it, and the note under the table states in words that no effect is modelled. `app.css` gains the wireframe's own `:has(table.t)` mechanism (`card:has(> table.t)` scrolls inside the card) so the five-column table fits 320 px without panning the document. `tests/browser/database-parity.spec.ts` pins the pairing: no spine block may be missing, text and layout-property drift may carry only what an override records, and the spine's left edge and width must hold; the wireframe's shell.css colours, type steps and radii are recorded as the design-system divergence, since `DESIGN.md` owns those tokens.* |
| SCR-SYS-009 | Shop Items reference                            | System        | Trainer | none required              | `GET /database/shop-items` (`database.shopItems`)                                                                                                                                                                      | Implemented 2026-10-08; ten catalogue rows from §1.6.10 (eight consumables plus the two currency items that section describes in prose), with kind and spend-site as words. The Trackblazer Pro Shop block below them is the same `config/scenarios.php` data the scenario matrix prints, reused rather than retyped, so the two destinations cannot disagree. No purchase form and no prices this tool did not record. *Dated note 2026-10-31 (HFW alignment): the page now draws the wireframe's bare Pro Shop card — a `div.card` wrapping a `table.t` named by `aria-label`, the rating's source still in its column heading, and the client's pager under it, right-aligned — with the Shop rules and What the ratings cards below in `g-2`, and the app-only intro, `SourceNote`, catalogue `DataTable` and drawer after that spine. The dangling `aria-labelledby="scenario-shop"` is gone, because it targeted no element. The rules note gains §1.6.10's "No item on either client guarantees training success", and the ratings tiles use the ported `g-3`. Because the page draws two table idioms, one sentence above the catalogue says which is which (`HFW-OVERRIDE (copy: table idiom note)`); `HFW-OVERRIDE (data: rows)` records that the mock's ten rows are one publisher's priorities while the page prints the config's Pro Shop rows plus the §1.6.10 catalogue. `tests/browser/database-parity.spec.ts` pins the pairing, including the 320 px reflow reading.* |
| SCR-SYS-010 | Sparks reference                                | System        | Trainer | none required              | `GET /database/sparks` (`database.sparks`)                                                                                                                                                                             | Implemented 2026-10-08; six Spark categories from §1.5.2 with their record counts, the JP name in a `lang="ja"` span, and the three-band star-roll odds table from §1.5.3/§1.5.4 inside its own focusable scroll region. Odds are printed as the source words them ("about 50%"), never as a computed probability. No `factor` in any displayed string (`lore-code`). *Dated note 2026-10-31 (HFW alignment): the page now draws `database-sparks.html`'s spine in order — the Families card, the Blue and Pink value cards in a `g-2` grid, then The inheritance loop — each a `div.card role="region"` whose table is the ported `table.t` and direct child, so the card is the scroll region; the intro, `SourceNote`, the category `DataTable`, the drawer and the star-roll odds stay app-only below that spine, with one `p.note` above the first wrapper naming which table idiom is which. Two data corrections ship with the layout. The families list no longer copies the mock's Blue, Pink, White and "Unique": the client renders Blue, Pink, Green and White Sparks plus the scenario kind, the unique skill rides on Green, and white carries both the skill and the competition sub-kinds (`docs/UMAMUSUME_REFERENCE.md` section 1.5.2, `:1068`), so "Unique" is not a family name on either client. And the two ladders are separated: the mock's Blue card heads its figures "Cap added" and prints +16 / +8 / +5, but the published Blue ladder is +5 / +12 / +21 to a stat at career start, the +16 is the breakthrough's cap raise for one inherited ★3 factor with no published ★2 or ★1 figure (`:662`), and the mock's Pink card prints those stat figures under an "Aptitude shift" heading when the aptitude ladder is graded in letters (+1 / +2 / +3 / +4 at 1 / 4 / 7 / 10 to 18 stars). Recorded overrides: `(data: families)`, `(data: blue ladder)`, `(data: pink ladder)`, the two card notes and the loop note's wording. `tests/browser/database-parity.spec.ts` pins the pairing, the six recorded text entries and the 320px reading; the header description also said "Three families, five grades", which the four-colour reading contradicts.* |
| SCR-SYS-011 | Sources reference                               | System        | Trainer | none required              | `GET /database/sources` (`database.sources`)                                                                                                            | Implemented; the per-dataset provenance view: which source body a catalogue row was read from, the anchor date and how to re-check it. Registered 2026-10-23 (§7-27) — the screen shipped without a row, which §7-27 recorded as an omission rather than a deliberate exclusion *Dated note 2026-10-31 (HFW alignment): the page now draws `database-sources.html`'s spine in order — the ported `div.info` verification band, the Tiers card, the Sources ledger, then Open conflicts and What this page is for in a `g-2` grid — every card a `div.card role="region"` and every table the ported `table.t` with scoped headers, so the card is the scroll region a five-column ledger needs and the hand-rolled `overflow-x-auto` wrappers are gone. The ledger's accessible name moved from an `sr-only` `<caption>` to the table's `aria-label` (the same string, so `database.spec.ts:167`'s locator is unchanged) because a caption is the table's first child and shifts the descendant indices the parity harness pairs on. Recorded overrides: `(copy: tier S row)` (the mock writes that row with an em dash, which shipped copy bans), `(data: ledger columns)` (no per-dataset tier or confirmation sentence exists in this build; the Kind column carries the fetched-versus-transcribed distinction it does hold), `(data: conflicts)` and `(copy: conflicts note)`. One data correction ships with the layout: the mood race effect left the "Open conflicts" list, because the guide resolved it on 2026-09-27 in the client panel's favour (4% and 2%, not 10% and 5%), and a list headed "Open conflicts" must not carry a settled row; the tile reads three, the mock's reads four. Both Link-column `N/A` markers gained a spoken reason, which removes this page's two entries from the `UiHygieneTest` marker list. `tests/browser/database-parity.spec.ts` pins the pairing, the six recorded text overrides and the 320px reading.* |
| SCR-SYS-012 | Help and documentation                        | System        | Trainer | none required              | `GET /help` (`help`)                                                                                                                    | Implemented 2026-10-26 at `5c5c4d4d`; the row was never written, so the page shipped outside the registry. Registered 2026-10-31 with its HFW parity pass, which is also what the 4.25 sweep row mislabelled as `SCR-SYS-001` (the 404 page). *Dated note 2026-11-11: the page gained a seventh card, About this build, printing the app version from the shared `app` props with the Global-ruleset absence beside it; see §4.26.* |
| SCR-SYS-013 | Database trainees | System | Trainer | none required | `GET /database/trainees` (`database.trainees`) | Implemented; registered 2026-11-18 from AUD-20261118-001 §3.1. The shared trainee catalog list rendered at its own address, not a redirect (`Database/Trainees`). |
| SCR-SYS-014 | Database support cards | System | Trainer | none required | `GET /database/supports` (`database.supports`) | Implemented; registered 2026-11-18 from AUD-20261118-001 §3.1. Shared support catalog at its own address (`Database/Supports`). |
| SCR-SYS-015 | Database skills | System | Trainer | none required | `GET /database/skills` (`database.skills`) | Implemented; registered 2026-11-18 from AUD-20261118-001 §3.1. Shared skill catalog at its own address (`Database/Skills`). |
| SCR-SYS-016 | Race detail | System | Trainer | none required | `GET /database/races/{id}` (`database.races.show`) | Implemented; registered 2026-11-18 from AUD-20261118-001 §3.1. `DatabaseController::raceDetail` renders `Database/RaceDetail`; the one catalog slot's provenance and unrecorded cells render with their reasons. |

Action endpoints (no screens of their own, owned by the screens that host their forms): `runs.store`, `runs.update`, `runs.destroy`, `runs.export/{format}`, `runs.turns.store`, `runs.turns.update`, `runs.turns.destroy`, `runs.skills.sync`, `runs.deck.sync`, `runs.races.store`, `runs.purchases.store`, `runs.import.store`, `review.resolve`, `preferences.update`. As of 2026-10-04 every one of these has a form posting to it; the two that did not, `runs.turns.update` and `runs.turns.destroy`, gained the turn-row editor (§7-2).

## 4. Screen Specifications

---

### SCR-RUN-001 — Training runs (list)

#### Purpose

The landing screen. Lists every run the Trainer has logged, newest first, and offers the two ways a run enters the system: create one now, or import one from a finished career's CSV.

#### User / Actor

Trainer (the only actor in the product).

#### Access & Authorization

No auth. Reads `TrainingRun::with('umamusume')->latest()->paginate(25)`.

#### Entry Points

Primary nav "Careers"; `/` redirect; 404 page button; redirect target after deleting a run. The nav entry is new with the 2.0 link audit, which also corrected this row: it named the retired Blade shell's "Training runs" label while the SPA nav held no entry at all, so the list's only inbound path was the post-delete redirect.

#### Route / Location

`GET /training-runs`, name `runs.index`.

#### Layout / Structure

Page title → action row (text link "Import a historical run", primary pill "New run") → run list (or empty state) → pagination links.

#### Data Displayed

Per row: trainee name, scenario label after a `·` separator (only when `hasScenario()`; the raw slug is never printed — config label is read via `config('scenarios.scenarios.{key}.label')`), run status label, creation date (`toDateString`).

#### Inputs

None.

#### User Actions

| Action   | Trigger   | Result         | Navigation     | Feedback |
| -------- | --------- | -------------- | -------------- | -------- |
| Open run | row link  | Career Cockpit | `runs.cockpit` | —        |
| New run  | pill      | create form    | `runs.create`  | —        |
| Import   | text link | import form    | `runs.import`  | —        |

*Dated correction 2026-10-07 (F1, career surface cutover): the Open run row pointed at `runs.show` (SCR-RUN-003, the 2.0.0 run-detail page) and now carries `runs.cockpit` (`SCR-CAR-011`), because selecting a career from the list must land on the 2.0 Cockpit directly. `runs.show` remains registered as a compatibility doorway pending the owner's ruling on the redirect itself, whose blast radius — 38 feature files and 9 browser specs' afterEach cleanups still depending on SCR-RUN-003 rendering — is recorded in this slice's hand-off.*

#### Screen States

Initial with rows; **empty** (deliberate copy: "No runs yet … there is nothing to list until you start one" — an empty list is framed as a real state, not a failure); paginated (>25 rows).

#### Validation & Error Handling

None (no inputs). Deleted-run direct URLs resolve through route-model binding to 404 → SCR-SYS-001.

#### Security & Privacy

Trainer-owned data only; nothing sensitive. Runs are never cached (Trainer-data reads are never cached; `ARCHITECTURE.md` §6).

#### Accessibility

Nav links carry `min-h-11` (44px) targets. Empty state is plain prose (screen-reader accessible). Standard link semantics.

#### Responsive Behavior

Title/action row uses `flex-wrap`; row content `flex-wrap` so the date wraps under the name at narrow widths. No breakpoint-specific restructure.

#### Localization / Content

Hardcoded English in the component. Status label from `RunStatus::label()` (`lang/en/uma.php`), server-formatted onto the row. Dates are date-only (no timezone conversion). Scenario labels come only from `config/scenarios.php` (D-240: a scenario name must not be hardcoded in a view), and the row carries the label rather than the storage key.

#### Navigation & Workflow Relationships

`runs.create`, `runs.import`, `runs.show` forward; it is the success destination of run deletion.

#### Dependencies

`TrainingRun`, `Umamusume` models; `config/scenarios.php` for labels.

#### Implementation References

Page: `resources/js/pages/Runs/Index.vue`; Controller: `TrainingRunController::index`; Route: `routes/web.php:29`; Tests: `RunsIndexTest.php` (props), `tests/browser/runs.spec.ts` (empty state and the action controls).

#### Current Status

Implemented.

#### Open Questions / Gaps

None specific. (Filter/search over runs is not built and is not required by any story.)

---

### SCR-RUN-002 — New training run

#### Purpose

Start a run: pick a trainee (and optionally the costume card the career was started on), name the scenario, set initial status, and optionally record inheritance parents, the Grade Point period, shop countdown, and notes.

#### User / Actor

Trainer.

#### Access & Authorization

No auth. The trainee option list is restricted to `release_status = GlobalReleased`; costume cards to `unconfirmed = false` and ordered by debut-first (`cardScope` equivalence with the catalog, stated in the controller). A cardless trainee is still selectable and commits with `character_card_id` empty.

#### Entry Points

`runs.index` "New run" pill; `catalog.show` "Her runs → New run" (does **not** preselect the trainee — the page's own helper copy says so, `Catalog/Show.vue`); back button from import.

#### Route / Location

`GET /training-runs/create`, name `runs.create`; submits to `POST /training-runs` (`runs.store`).

#### Layout / Structure

Page title → single form card: Trainee combobox, Scenario select, Status select, inheritance A/B selects, Grade Point period number, Shop resets number, Notes textarea, submit.

#### Data Displayed

The trainee roster as an Inertia prop (English names, plus per-trainee Japanese names and card titles / release dates / debut flags). It is also the source the inheritance-parent selects read, so the page holds one trainee list rather than two that can drift.

> **Retired 2026-10-05 (owner ruling, `ADR-0020` §1).** This field used to ship two pickers: a native
> `select` for a browser with scripting off, and a combobox a module switched on by disabling the
> first and enabling a hidden `umamusume_id` / `character_card_id` pair. A client-rendered page has no
> no-script path — with scripting off there is no page at all — so the fallback, the JSON script island
> that fed the module, and the handover between the two went with the Blade view. The combobox is the
> control.

#### Inputs

| Field                                 | Type                                                           | Req        | Default                      | Validation (source: `StoreTrainingRunRequest`)                                                                                                   |
| ------------------------------------- | -------------------------------------------------------------- | ---------- | ---------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------ |
| `umamusume_id`                        | combobox (`role=combobox` input over a `role=listbox` popup)   | required   | —                            | integer, exists `umamusume.id`                                                                                                                   |
| `character_card_id`                   | combobox commit (a cardless trainee writes nothing)            | optional   | —                            | integer, exists `character_cards.id` **scoped to the submitted trainee** (join in the rule)                                                      |
| `scenario`                            | select                                                         | optional   | "Not set (baseline strip)"   | in `config('scenarios.php')` keys; `''` normalizes to null                                                                                       |
| `status`                              | select                                                         | required   | `Active`                     | enum `RunStatus`                                                                                                                                 |
| `inheritance_parent_a_id` / `_b_id`   | select                                                         | optional   | none                         | exists `umamusume.id`                                                                                                                            |
| `current_objective_index`             | number 1..`RaceEntry::MAX_OBJECTIVE_INDEX`                     | optional   | empty                        | in range; cross-field closure: refused when the scenario's `panels.grade_objectives` is not true ("This scenario has no Grade Point periods…")   |
| `shop_resets_in`                      | number min 0                                                   | optional   | empty                        | nullable int ≥ 0 (scenario upper bound enforced at model layer)                                                                                  |
| `notes`                               | textarea                                                       | optional   | empty                        | max:5000                                                                                                                                         |

Required marker convention: `*` on fields with no answer of their own, `(optional)` in captions that do (audit I-2).

#### User Actions

| Action                   | Trigger                                     | Result                                                                                                                       | Feedback                                     |
| ------------------------ | ------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| Create run               | submit                                      | run row + card's Global-released innate/unique skills seeded as `Suggested` ("Starting" label), in one transaction (KI-33)   | redirect `runs.show`, flash "Run created."   |
| (Combobox pick)          | typing, arrows, Enter or a click on a row   | filters the trainee/card list and commits the pair the form posts                                                            | live `aria-live="polite"` status line        |
| (Enter with no cursor)   | Enter while nothing is highlighted          | the form submits; it is not a silent re-pick of row zero                                                                     | native submission                            |

#### Screen States

Initial (popup closed, live region silent: a count stated before anyone opened the list reports a list nobody asked for); validation-error re-render with the flashed input rehydrating every field, the combobox re-painting its label from the `umamusume_id` / `character_card_id` pair rather than from a stored string; in-flight (`aria-busy`) while the write is posted.

#### Validation & Error Handling

Server-authoritative (`StoreTrainingRunRequest`), errors rendered per field from the Inertia `errors` prop. A committed label the Trainer edits away clears the posted pair, so the next submit fails `required` rather than writing a run that disagrees with its own input (the server cannot see that disagreement: trainee and card agree with each other). Duplicate/mismatch cases: card not owned by trainee → field error. Empty scenario → null, not error. No client-side blocking beyond native `required` on the status select (kept no-looser-than-server, audit I-1/I-2 rule).

#### Security & Privacy

CSRF through the framework XSRF cookie header Inertia sends with every write. All user-entered content is Trainer's own; card titles are source data and reach the page through Vue interpolation, which escapes them.

#### Accessibility

Combobox implements `role=combobox` with `aria-expanded`, `aria-controls`, `aria-autocomplete="list"` and `aria-activedescendant`, over a `role=listbox` that carries its own accessible name, with `aria-required` on the input (the value that posts is the committed pair, not the text typed). The caption's `for` points at the input and the caption text is a prefix of the accessible name, so a speech-input user can say the words on screen (WCAG 2.5.3). Per-trainee headers and the band seam are `role=presentation` and `aria-hidden`, which puts each trainee's name in her options' own accessible names rather than in a group that owns nothing. Every control meets the 44px floor (`h-11` / `min-h-11`, KI-37). Tests: `tests/Feature/TraineeSelectorTest.php` (the payload and the POST round trip) and `tests/browser/runs.spec.ts` (the ARIA surface, the keyboard path, the cap, the commit, the stale-pair rule and the rehydration), `docs/research-scratch/AUDIT-AND-VERIFICATION.md`, section `## UIX-AUDIT-TRAINING-RUNS.md` C-1…C-4 closed same-day 2026-10-03.

#### Responsive Behavior

Form capped `max-w-lg`. No dedicated breakpoint behavior.

#### Localization / Content

Hardcoded English. `·` middle dot as separator (em/en dash banned in shipped copy, R-02). Japanese names shown only in the combobox payload (list rows are English names).

#### Navigation & Workflow Relationships

Success → SCR-RUN-003. Sibling entry SCR-RUN-004 (import) shares its Form Request contract via inheritance (`ImportHistoricalRunRequest extends StoreTrainingRunRequest`).

#### Dependencies

Models `Umamusume`, `CharacterCard`, `TrainingRun`, `Skill` (pre-populate through `Skill::availableOnGlobal()`); `config/scenarios.php`; component `resources/js/components/TraineeCombobox.vue`.

#### Implementation References

Page: `resources/js/pages/Runs/Create.vue` (+ `components/TraineeCombobox.vue`); Controller: `TrainingRunController::create/store`; Request: `app/Http/Requests/StoreTrainingRunRequest.php`; Tests: `TraineeSelectorTest.php`, `RunCreateSurfaceTest.php`, `TrainingRunTest.php` (create + pre-populate cases), `tests/browser/runs.spec.ts`.

#### Current Status

Implemented.

#### Open Questions / Gaps

- `legacy_selection` (ADR-0010, `TrainingRun` fillable + `LegacySelectionPayload`) is stored and modeled but **no form field collects it on this screen** — Referenced but Missing (§7-3).
- Audit C-5 ("the request validates four fields the create form never sends") is resolved for inheritance/objective/shop fields; the legacy-selection half remains.

---

### SCR-RUN-003 — Run detail & turn log

> **Retired 2026-10-09 (F2).** `GET /training-runs/{run}` now 302-redirects to `SCR-CAR-011` (`runs.cockpit`). The section below records the 2.0.0 screen as it stood; every write it owned has a 2.0 owner on the Cockpit (header edits, turn correction/deletion, free-race entry, skill acquisition, export, run deletion), and `Runs/Show.vue` is unrouted pending a follow-up deletion. `TrainingRunController::show()` and its `showData()` payload remain in the tree but are unreachable.

#### Purpose

The work surface for one run: read the run's current state (resources, stats, mood), log turns through a guided two-stage rail (with a raw escape hatch), maintain skills (plan-vs-actual), record the equipped support deck, record races against the career calendar or by hand, record Trackblazer shop purchases, report the Grade Point period and shop rotation, export, and delete.

#### User / Actor

Trainer.

#### Access & Authorization

No auth. `{run}` route-model bound; unknown id → 404. Nested writes re-check ownership (`abort_unless($turn->training_run_id === $run->id, 404)`).

#### Entry Points

`runs.index` rows; flash redirects from its own actions; `catalog.show` "Her runs"; import commit redirect; export links.

#### Route / Location

`GET /training-runs/{run}` name `runs.show`. Query-string screen state: `?entry_mode=calendar|manual` (race panel branch), `?year=N` (career-year tab), `?deck_slot=N` (open deck slot), `?skill_row=N` (open skill row). Writes: `runs.update` (PUT), `runs.destroy` (DELETE), `runs.export/{format}` (GET), `runs.turns.store` (POST), `runs.skills.sync` (POST), `runs.deck.sync` (POST), `runs.races.store` (POST), `runs.purchases.store` (POST).

#### Layout / Structure

1. Status banner (`role="status"`, only after a save redirect back).
2. Header: trainee name + status label + scenario label (or "No scenario set"); export CSV/JSON links; import provenance line when `imported_at` is set.
3. Notes line when set.
4. Pinned **Resources** strip (`lg:sticky`, pinned at ~176px after fix `f5a91b2`) + Mood pill beside it ("not recorded" when absent).
5. **Stats** band (scrolls; renders only when ≥1 turn logged — five zeros would be a claim; D-220).
6. Scenario-composed panels (only when the run names a scenario): race calendar (gated `panels.race_calendar`), grade-point meter, shop panel, race panel, team-rank gauge, spirit-burst roster, team-race panel, epithet checklist, race-fatigue chip. Each component self-gates on the composition matrix (`config/scenarios.php`), so a scenario that does not open a mechanic renders nothing (D-221, G-34).
7. **Turn log** section: "Change scenario" form → "Report period" form (when the scenario composes grade objectives) → Support deck (`x-deck-panel`) → Turns heading + empty note or nine-column table (Turn, Speed, Stamina, Power, Guts, Wit, SP, Condition, Mood; failure chips with penalty kind) → guided rail (`x-guided-step`) with the turn-entry grid → error envelope list → "Correct a turn by hand" `<details>` escape hatch → Skills section → delete-run `<details>`.

#### Data Displayed

- Resource strip widgets per scenario (`turn`, `energy`, `fans`, plus `team_rank`, `spirit_bursts` on Unity Cup); an unrecorded value renders `N/A` + `title`, never a default or dash.
- Stat band: latest turn's five stats against scenario caps (`ScenarioCaps::forRun`, same call the validator makes, KI-47 fixed), 1200 halving marker as its own visible term (ADR-0002 UI condition), skill points.
- Mood pill: five client tiers GREAT…AWFUL with directional arrow (color is not the only channel, D-12/D-259).
- Skill lists grouped Starting(`Suggested`)/Acquired/Skipped with ✦ Unique mark + word, SP cost, turn acquired.
- Deck rows: card display name, slot label (position 6 always reads `Friends`), rarity/type words, derived `Scenario Link` badge, at-cap effects.
- Race rows: title, status, "Trainer-entered" mark, grade/placement/turn/circles/period as applicable.
- Shop: spend total ("Spent: N coins"), rotation countdown, catalogue rows (Trackblazer only).
- Provenance for imported runs: `Imported {date} from {import_source}`.

#### Inputs

| Group            | Fields                                                                                                                                                                                   | Validation source                            |                                      |                        |
| ---------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- | ------------------------------------ | ---------------------- |
| Change scenario  | `scenario` (hidden carry: `umamusume_id`, `status`)                                                                                                                                      | `StoreTrainingRunRequest`                    |                                      |                        |
| Report period    | `current_objective_index` select incl. "Not reported"                                                                                                                                    | same (cross-field scenario rule)             |                                      |                        |
| Guided turn rail | `choice` (radio), then `turn`, `speed`, `stamina`, `power`, `guts`, `wit`, `sp`, `energy` (post-turn total), `fans`, `mood`, `outcome`, `penalty_kind`, plus `stage`/`previewed` markers | `StoreTurnEntryRequest`                      |                                      |                        |
| Performance observation (Our Grand Concert only) | `performance[type]` select — the empty "none, nothing to record" plus exactly `Dance`, `Passion`, `Vocals`, `Visuals`, `Composure`; `performance[delta]` number — a signed integer, no `min` and no `max` | same request, both keys conditional on the pair being posted; the fields render only when `performance.enabled` is true |                                      |                        |
| Raw escape hatch | `turn`, five stats, `sp`, `condition`                                                                                                                                                    | same request, no `stage` (hatch stays valid) |                                      |                        |
| Skill rows       | `skills[N][skill_id                                                                                                                                                                      | status                                       | turn_acquired]` (N rows + one spare) | `StoreRunSkillRequest` |
| Deck             | `deck[1..6][support_card_id]`                                                                                                                                                            | `StoreDeckRequest`                           |                                      |                        |
| Race             | `entry_mode`, calendar ids or manual `title/month/half/tier`, `status`, `placement`, `fans_gain`, `circles`, `objective_index`, `turn_entry_id`                                          | `StoreRaceEntryRequest`                      |                                      |                        |
| Shop purchase    | `turn`, `item`, `cost`, `effect`                                                                                                                                                         | `StoreShopPurchaseRequest`                   |                                      |                        |
| Delete run       | confirm disclosure then submit                                                                                                                                                           | —                                            |                                      |                        |

Stat bounds: each of the five stats `0..scenario ceiling` (`ADR-0015`: base cap + scenario bonus; run with no scenario stays at 1200; the browser `max` on inputs mirrors the same caps so client and server never disagree); SP non-negative and uncapped; energy `0..100`; mood enum; fans ≥0. Turn unique per run (ignoring the edited row). The Performance delta is bounded by nothing, deliberately: every other bound on this form traces to a published ceiling, and `docs/scenarios/07-grand-concert.md` states that no per-level magnitude anywhere is verified, so a `min` or `max` here would be a rule this tool invented.

*Dated note 2026-10-09 (Grand Concert Slice 6). The rail gained its first scenario-specific input: a pair
that records an observed Performance change. Three things about it are specification rather than
implementation detail, and each is a refusal to claim something the corpus does not have.*

- *It takes a **change**, not a level. The payload stores `{"type":…,"delta":…}` and the screen offers no
  current Performance, no total, no remaining figure and no cap, because what a run starts with is not
  published. `TrainingRun::performanceObservations()` returns the recorded rows in turn order and does not
  sum them; a later slice may only turn that history into a balance once a starting value is verified.*
- *Neither field is prefilled and neither carries a placeholder drawn from a previous turn. Every other
  numeric field on this form can show the last logged reading as its placeholder because `turn_entries`
  stores those columns; no Performance column exists, so a placeholder would be the tool asserting a
  number. An input arriving pre-filled would assert the value did not change (D-220).*
- *The five type names are `[Global]` client strings, from Cygames' notice 905: "There are five types of
  Performance: Dance, Passion, Vocals, Visuals, and Composure". Two plurals and `Composure` are load-bearing
  spellings; `Mental` is GameTora's rendering of the JP word and must not appear, and the singular `Vocal`
  and `Visual` are refused on submit as well as unoffered (`docs/UMAMUSUME_REFERENCE.md` §7 row 48).*

*Visibility is one capability flag, `performance.enabled`, read from `performance_input` on the scenario's
own matrix entry through `TrainingRun::acceptsPerformanceObservations()`. It is not a `panels` key: `panels`
is the list `SCR-CAR-019`'s ScenarioPanel renders, Our Grand Concert composes none of it, and switching a
panel on to reveal a form field would hand that shell an ON panel with no renderer. A non-Grand-Concert
career gets `enabled: false` and an empty type list, so the page carries no vocabulary for a control it does
not draw. The pair is optional even where it is shown: a Grand Concert turn that enters nothing writes no
event, rather than a row claiming a zero change.*

*Dated erratum 2026-10-13 (owner ruling on the remaining-implementation brief, overturning Fix A): the
surface above was the retired record screen's guided rail, which F2 retired, and Fix A (Grand Concert
Slice 7) then kept the pair off every 2.0 surface as a tested default. The owner has now lifted that
exclusion for the screen that records the turn: the pair draws on `SCR-CAR-012`'s record form
(`Career/TrainingDetail.vue`) behind the same flag and with the same contract — the empty "none, nothing
to record" option, the five client words, a signed integer delta with no bound and no placeholder, and
the pair optional even where it is drawn. The flag and the type list ride the page as `write.performance`;
the table row above keeps the posted keys `performance[type]`/`performance[delta]`. Nothing else moved:
the Cockpit's correction form gains no pair (`updateTurn` writes the entry row only), and no surface
renders the observation history yet — `TrainingRun::performanceObservations()` remains the reader, and a
display surface for it is a separately-specified decision.*

#### User Actions

| Action                     | Trigger                       | Preconditions                                                                                                                                | Result                                                                                                                                                                                                                 | Feedback                                              |
| -------------------------- | ----------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------- |
| Preview this turn          | rail submit `stage=preview`   | nothing writes (D-51)                                                                                                                        | PRG redirect back to `runs.show` with flashed input; rail re-renders in outcome step with delta bubbles (entered minus previous stored turn; zeros omitted; first turn has nothing to subtract and the rail says so)   | —                                                     |
| Confirm turn               | rail submit `stage=confirm`   | `previewed=1` marker must have been rendered first (server-enforced UX guard, not security)                                                  | turn row written; a `Failure` outcome also writes a `turn_events` Failure row (penalty kind + recorded down-deltas + origin note "Logged from the client, not modelled"); an entered Performance pair also writes one `turn_events` Scenario row carrying `{"type":…,"delta":…}` and an origin note stating it was observed, not modelled | status "Turn N logged."; rail resets to choice step   |
| Save correction            | raw form submit               | writes on submit, no preview                                                                                                                 | turn created                                                                                                                                                                                                           | status message                                        |
| Save skill status          | skills form                   | upsert semantics (`syncWithoutDetaching`): unlisted skills keep state; only `availableOnGlobal` skills writable                              | rows updated                                                                                                                                                                                                           | "Skill status saved."                                 |
| Save deck                  | deck form                     | all six slots posted (blanks are deliberate clears); delete-then-insert in one transaction; duplicate card refused                           | deck replaced                                                                                                                                                                                                          | "Deck saved."                                         |
| Record race                | race panel                    | calendar branch names a slot on **this run's** scenario/year; manual branch creates a `free_race` slot too; one entry may not set both ids   | `race_entries` row (+slot)                                                                                                                                                                                             | "Race recorded."                                      |
| Record purchase            | shop panel                    | item in the scenario catalogue at the stated price; holding-cap counted from stored rows                                                     | `turn_events` Scenario row                                                                                                                                                                                             | "Purchase recorded." + field errors                   |
| Report period / rotation   | respective forms              | shared request carried through                                                                                                               | run updated                                                                                                                                                                                                            | status banner                                         |
| Export CSV / JSON          | header links                  | format ∈ {csv, json} else 404                                                                                                                | attachment download `run-{id}.{format}`                                                                                                                                                                                | —                                                     |
| Change scenario            | scenario form                 | matrix keys                                                                                                                                  | run updated                                                                                                                                                                                                            | "Run updated."                                        |
| Delete run                 | disclosure → submit           | permanent, cascade to turns/skills                                                                                                           | run gone                                                                                                                                                                                                               | redirect list + "Run deleted."                        |

Rail keyboard path: digits 1–9 choose an activity, arrows rove (native radio group), Enter previews, Escape returns focus to the choices — advertised on-screen, never folklore; module `resources/js/guided-flow.ts`; everything degrades with scripting off (buttons are plain submits).

#### Screen States

No turns yet (band absent, rail still offers the door, empty-list line "No turns logged yet. Add the first one below."); loaded; choice step → outcome/preview step (server state via `previewed`, not client state); first-turn preview (empty deltas, committable); validation error (input rehydrated into the rail and/or hatch, error envelope list under the rail, `role`-consistent single treatment; a refused Performance pair rehydrates both of its fields together, and the blank type is refused rather than echoed as a value, because an empty text input arrives as null); deck empty = named absence with instruction; skills empty catalogue = KI-51 first-run message naming `uma:fetch gametora-skills` / `uma:reparse …`; race slots empty ("Races are fetched data, and this career year has none of them." / `No races recorded for this run.`); Energy `null` = "Energy not yet recorded" (no five empty cells); Energy band Safe(>50)/Caution(≥30)/Danger(<30, stated as the tool's own ruling — client publishes no threshold below 50); low-Energy Hint advisory under 50 with its arithmetic shown; unauthorized state does not exist (no auth).

#### Validation & Error Handling

As tabled above; failure path for every write is redirect-back with `old()` rehydration (the rail and the escape hatch rehydrate independently, never each other's fields — `showData` is gated on the rail's `stage` marker to keep that true). Business refusals surface as field errors, not exceptions (audit B1 moved the circles refusal into the Form Request so a Trainer-correctable mistake is recoverable). Model-layer guards stay behind request rules for non-UI writes.

#### Security & Privacy

All writes CSRF-protected. Deck/skill catalogues include only `[Global]` rows on the pickers, while a card/skill already on the run is re-offered so logging an older deck never dead-ends (server comments state this). Turn-acquired, placement, circles etc. are Trainer statements; no third-party data displayed. No rate limits (local tool).

#### Accessibility

Skip link; pinned strip below 25% viewport (measured 176px, O-2 closed); each panel its own `section` with `aria-label` (Run state, Resources, Stats, Skills, Race calendar, Turn log — O-4 closed); turn table inside a focusable scroll region (`role=region tabindex=0 aria-label="Turn log"`, KI-25 convention shared with the import table); status region `role=status`, error lists and race/shop refusals `role=alert`; failure chips carry the word "Failed" (D-12); Unique mark ✦ plus word; `h-11`/44px controls and Screen-D focus ring on the skill form (KI-37); per-row `<label for>` on skill controls (KI-36); `step="1"` steppers (DESIGN.md §6.14); previous-turn placeholders, never pre-filled values (an input arriving with a number asserts a fact, D-220). Tests: `KeyboardPathTest`, `RunViewFrameTest`, `RunViewTargetSizeTest`, `RunViewNoScriptTest`, `RunSaveConfirmationTest`, `GuidedTurn*` family.

#### Responsive Behavior

`lg:` sticky only at ≥1024px; below `lg` everything stacks one column. Turn-entry grid `grid-cols-2 md:grid-cols-4`. Nine-column turn table scrolls horizontally rather than reflowing. Race panel options measured against 390px viewport (`min-w-0` allowances). Shell `max-w-5xl`. A systematic responsive pass is recorded as **not** done (`docs/research-scratch/AUDIT-AND-VERIFICATION.md`, section `## UIX-AUDIT-TRAINING-RUNS.md` "What this audit could not verify").

#### Localization / Content

Group label `Suggested` renders as **Starting** (O-11/R-6 copy ruling in `lang/en/uma.php`; DB value unchanged). Rest/Recreation activity names are client-captured strings (I-3); no invented facility labels (D-20). Energy/Fans labels state "after this turn" (O-3 disambiguation direction; whether total-vs-delta is *the* model stays open — §7). Dates via `M j, Y`; datetimes through `config('uma.display_timezone')`; date-only stays date-only. No em dash in copy (`N/A` + title is the disclosure glyph).

#### Navigation & Workflow Relationships

Hub of WF-001/002/005/006/007. Links out to `skills.index` ("Search the skill catalog to narrow that list"), `support-cards.show` (deck rows), `catalog.show` (skill-holder links are from SCR-SKL-002, not here).

#### Dependencies

`TrainingRun`, `TurnEntry`, `TurnEvent`, `RunSkill`, `DeckSlot`, `RaceEntry`, `ScenarioSlot`, `RaceCatalogSlot`, `SupportCard`, `Skill` models; `ScenarioCaps`; `SupportCardEffects`; `ShopPurchasePayload`; `config/scenarios.php` (composition matrix — single source of what this screen renders); `ImportHistoricalRun` for provenance lines.

#### Implementation References

View: `resources/views/runs/show.blade.php` (681 lines); components `guided-step`, `stat-band`, `resource-strip`, `mood-pill`, `race-calendar`, `race-panel`, `deck-panel`, `shop-panel`, `grade-point-meter`, `team-rank-gauge`, `spirit-burst-roster`, `team-race-panel`, `epithet-checklist`, `race-fatigue-chip`; Controller: `TrainingRunController` (show/storeTurn/syncSkills/syncDeck/storeRace/storePurchase/export/destroy + `showData`); Requests: `StoreTurnEntryRequest`, `StoreRunSkillRequest`, `StoreDeckRequest`, `StoreRaceEntryRequest`, `StoreShopPurchaseRequest`; JS: `resources/js/guided-flow.ts`; Tests: `GuidedFirstTurnTest`, `GuidedTurnStagesTest`, `GuidedTurnOnRunViewTest`, `GuidedTurnValidationTest`, `RunDeckTest`, `RunSkillPickerTest`, `RunSkillRowLabelsTest`, `RunSaveConfirmationTest`, `RunWriteAtomicityTest`, `GoalPanelsOnRunDetailTest`, `GradePointMeterTest`, `FreeRaceWriterTest`, `HistoricalRunImportTest`.

#### Current Status

Implemented. `docs/research-scratch/AUDIT-AND-VERIFICATION.md`, section `## UIX-AUDIT-TRAINING-RUNS.md` carries a live **Fail verdict (2026-10-03)** for this page after the owner pass; Part 7 subsequently closed the blockers (O-2, O-4, R-5, R-6, R-8, item 14 both halves). Open at filing time: O-11 skills-panel design, O-8 deck tiles + per-card state, O-12 goals surface, O-3 total-vs-delta wording, O-5/R-7 unseeded race slots, R-2/R-3 schema asks, `Infirmary`/`Races` turn choices, contested Rest figure.

#### Open Questions / Gaps

- `runs.turns.update` / `runs.turns.destroy` exist (controller + tests) but **no UI control posts to them** — turn rows have no Edit/Delete action (§7-2).
- Team rank / spirit bursts / team-race rounds display explanatory panels with **no capture control** (R-2, O-6/O-7): Unity Cup numbers read `N/A` with no way to fill them.
- Goals surface (client header "Place 1st in Arima Kinen, 5 turns") does not exist (O-12).
- Per-card deck state (level, limit break, bond, hint) is cut by design (ADR-0014 "identity, not collection") but the audit records the trainer-facing cost; a schema proposal needs an Architect/PRD gate before it can change.
- Race calendar correctness is data-blocked: 406 of 410 `race_catalog_slots` rows carry no `scenario_key` (O-5 correction note), so year/scenario filtering cannot be honest until seeded.

*Dated notes 2026-10-08 (documentation-sync pass, on the Phases A–E completion brief; each line above is
preserved as written and re-read against the tree).*

- The `runs.turns.update` / `runs.turns.destroy` gap (§7-2) is **resolved 2026-10-04**: every turn row
  carries "Edit turn N" and the opened row holds the PUT and DELETE forms, pinned by `TurnRowActionsTest`.
  The line above is the record of the gap before that resolution and is left standing.
- The capture gap (R-2, O-6/O-7) **changed half and half**: E3 landed the read-only Unity Cup panel
  (`SCR-CAR-021`), which is the display half this line's explanatory panels became; the no-capture half is
  unchanged — no write path records a team rank, a burst state or a Spirit reading, the strip still prints
  `N/A` with no entry path, and the capture proposal of `RACE-AND-SLICE-RESEARCH.md` §unity-cup-capture.md
  stays the owner's (§7-6).
- The goals-surface line (O-12) **is closed in its run-page half and open in its per-trainee half**: the
  run page's goals panel landed at Part 8 A.4 (`RunGoalsPanelTest`, the ported `goalRows` prop), while the
  client's per-trainee goal header this line quotes remains absent because no `trainee_goals` table exists
  (`KI-34`), and the UIX audit's dated re-read records the same split.
- The per-card deck state line is unchanged: `ADR-0014` still cuts it and the gate is still the PRD §6.9 /
  US-12 call (Part 9).
- The race-calendar line is unchanged and now has a sharper blocker: the pinned GameTora document answers
  **404** (`KI-67`), so no refresh can add the scenario keys that scoping needs.
- The `Fail` verdict this section's Status line quotes was revised by the audit's own Part 7 and measured a
  page A4b replaced; the audit's dated re-read records the per-item verdict and this section's §7-12 note
  carries the summary._

- **2026-10-09, owner ruling R-1/R-2 (F2, `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §9.6 close-out):
  this screen is retired and the KI-25 scroll-region contract on it has no owner.** `Runs/Show.vue` is
  deleted and `GET /training-runs/{run}` 302s to `runs.cockpit`, so the two instances this section's
  Accessibility line names - the turn table inside `role=region tabindex=0 aria-label="Turn log"`, and the
  race calendar region beside it - render on no page. The Cockpit's correction owns the same
  `runs.turns.update` / `runs.turns.destroy` writes but renders them as a turn `select` plus a Save
  button, not as a scrolling table, so it has no clipping region to keep. `RaceCalendar.vue` is likewise
  unmounted after the deletion: nothing under `resources/js` imports it. The convention itself - a scroll
  container that clips must be focusable - is unchanged and still applies to any region that clips; its
  live instances are the import comparison table (`tests/browser/legacy.spec.ts`) and the race-slots region
  (`tests/browser/database.spec.ts`). `tests/Feature/TurnLogScrollRegionTest.php` is left as a retirement
  record rather than deleted, so the KI-25 census is findable when the retirement ruling takes
  `RaceCalendar.vue` and `RacePanel.vue` with it._

---

### SCR-RUN-004 — Import a historical run (form)

#### Purpose

Bring a finished career in from the CSV this app itself exports, either chosen as a file or pasted. Nothing is written at this step; the next step shows every row before commit.

#### User / Actor

Trainer.

#### Access & Authorization

No auth. Trainee list = `GlobalReleased` only (no card gate: a paper sheet records the trainee, not her form — `character_card_id` is not collected here by design).

#### Entry Points

`runs.index` "Import a historical run" link; `runs.import` "Start over" self-link from the preview state.

#### Route / Location

`GET /training-runs/import` name `runs.import`; submits to `POST /training-runs/import/preview` (`runs.import.preview`), `multipart/form-data`.

#### Layout / Structure

Title → explainer paragraph ("the file has to be correct before the run exists") → form: Trainee select, Scenario select, Status select (default **Completed**, deliberately different from create's Active), Notes, CSV file input, paste textarea with the exact expected header line as placeholder/helper, submit.

#### Data Displayed

Header line from `ImportHistoricalRunRequest::HEADERS` (single source: `turn,speed,stamina,power,guts,wit,sp,condition,energy,mood,fans` — the same columns `export()` writes).

#### Inputs

| Field            | Type          | Req        | Validation (`ImportHistoricalRunRequest extends StoreTrainingRunRequest`)                                                                                                                                           |
| ---------------- | ------------- | ---------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `umamusume_id`   | select        | required   | parent rules                                                                                                                                                                                                        |
| `scenario`       | select        | optional   | parent rules                                                                                                                                                                                                        |
| `status`         | select        | required   | parent rules                                                                                                                                                                                                        |
| `notes`          | textarea      | optional   | max:5000                                                                                                                                                                                                            |
| `file`           | file `.csv`   | one-of     | `nullable, file, mimes:csv,txt, max:1024`; when both present the upload wins (request copies it into `csv` before validation)                                                                                       |
| `csv`            | textarea      | one-of     | `required, string` **server-side only** — no native `required` here, because the browser constraint would close the upload path (audit I-1 blocker, message: "Paste the run's CSV or choose the file to import.")   |

Parsing/normalization facts visible to the Trainer: UTF-8 BOM tolerated, CRLF tolerated, blank lines skipped, mood words upper-cased on read, short rows reject the whole file rather than guessing shifted columns.

#### User Actions

| Action           | Trigger                   | Result                                |
| ---------------- | ------------------------- | ------------------------------------- |
| Preview import   | submit                    | parse + validate rows → SCR-RUN-005   |
| (back to form)   | "Start over" on preview   | fresh form                            |

#### Screen States

Initial; validation error (textarea preserved via `old('csv')`; per-row errors point at the row that held the offending cell); empty catalogue trainee list simply offers fewer options.

#### Validation & Error Handling

Rows validated as `turns.*` nested rules before preview: turn required/integer/≥1/**distinct** ("Two rows claim the same turn number"), stats required vs scenario caps (an import is measured by the same `ScenarioCaps` the turn form uses), sp/energy/mood/fans/condition as on turns. 1..200 rows max (career length + headroom; a longer sheet is called out as a transcription error rather than truncated). Unusable first line → `turns.required` message quoting the exact header.

#### Security & Privacy

CSRF; upload contents read once from disk into a request field; the browser filename is kept as provenance (`import_source`), the server path never shown.

#### Accessibility

Labels on every control; the preview table (on SCR-RUN-005) is the scrollable region, form itself simple.

#### Responsive Behavior

`max-w-2xl` form card; stacked field list.

#### Localization / Content

Copy names the limitation plainly: import carries **turns only**; skills/deck/races stay empty and are added per-turn on the run page.

#### Navigation & Workflow Relationships

Forward: SCR-RUN-005. Failure loop: the same page re-rendered with the Inertia `errors` prop.

#### Dependencies

`Umamusume`; `config/scenarios.php`; `TrainingRunController::importForm/importChoices`.

#### Implementation References

Page: `resources/js/pages/Runs/Import.vue` (form branch); Controller: `TrainingRunController::importForm`; Request: `ImportHistoricalRunRequest`; ADR: `docs/adr/0017-historical-run-import.md`; Tests: `HistoricalRunImportTest`, `tests/browser/run-import.spec.ts` (the KI-46 composite sentence, which the MessageBag test could not reach).

#### Current Status

Implemented.

#### Open Questions / Gaps

- Skills/deck/races cannot be imported (file format has no columns; stated on screen). A richer interchange shape is unrequested (PRD §6.7 forbids legacy import tooling generally).

---

### SCR-RUN-005 — Import preview & confirm

#### Purpose

Show every turn row that will be written, plus the run's identity line, and require an explicit second POST to commit. The preview is *not* a trust boundary: the commit re-runs the identical validation, which is why raw CSV text travels in a hidden textarea rather than a signed token.

#### User / Actor

Trainer.

#### Access & Authorization

As SCR-RUN-004.

#### Entry Points

Only the previous form's submit (no GET route — this state is reached by `POST runs.import.preview` rendering the same view with a `preview` payload).

#### Route / Location

Rendered by `POST /training-runs/import/preview`; commits via `POST /training-runs/import` (`runs.import.store`).

#### Layout / Structure

"Confirm the import" heading → identity line (trainee · scenario-or-"No scenario (baseline strip)" · status · turn count) → note region stating turns-only semantics → scrollable `role=region tabindex=0 aria-label="Rows to import"` table (11 columns matching HEADERS) → buttons: "Import N turns" (primary) / "Start over" (link).

#### Data Displayed

Every parsed row verbatim as raw strings straight from the parse (which is also what makes a rejected cell point at its row).

#### User Actions

| Action           | Result                                                                                                                                                            | Feedback                                           |
| ---------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------- |
| Import N turns   | `ImportHistoricalRun` writes run + all turns in one transaction; records `imported_at` + `import_source` (filename, or `pasted CSV ({8-char hash})` for pastes)   | redirect `runs.show`, status "Imported N turns."   |
| Start over       | new form GET                                                                                                                                                      | —                                                  |

#### Screen States

Preview loaded; re-validation failure on commit (edits to the flashed textarea are rejected on the second POST and the form re-renders with errors — no partial write ever reaches the action).

#### Validation & Error Handling

Same request class both steps; a half-failed file leaves no partial history (transaction).

#### Accessibility

Table has an `sr-only` caption "Every turn row that will be written"; scroll region keyboard-focusable.

#### Localization / Responsive / Security

As SCR-RUN-004; table scrolls, never reflows (nine-plus columns will not fit a phone).

#### Navigation & Workflow Relationships

Success → SCR-RUN-003 with import provenance line visible there.

#### Dependencies

`ImportHistoricalRun` action; `TrainingRun` fillable `imported_at`/`import_source`.

#### Implementation References

Page: `resources/js/pages/Runs/Import.vue` (preview branch, gated on the `preview` prop); Controller: `TrainingRunController::importPreview/importStore`; Action: `app/Actions/ImportHistoricalRun.php`; Tests: `HistoricalRunImportTest` (two-POST semantics pinned), `tests/browser/run-import.spec.ts`.

#### Current Status

Implemented. (Documented as a separate ID because it is a distinct workflow state with its own commit action; it shares the physical view file.)

#### Open Questions / Gaps

None observed beyond SCR-RUN-004's.

---

### SCR-CAT-001 — Umamusume catalog (roster tree)

#### Purpose

Browse the trainees whose JP and Global data the engine cross-referenced, each with her confirmed costume forms nested. Read-only (PRD US-1, FR-A-3).

#### User / Actor

Trainer.

#### Access & Authorization

No auth. Default view is **GlobalReleased only** — "a catalog whose first screen is half JP-only rows is not the Global English tool PRD §1 describes." Unconfirmed forms (single-source) are hidden unless `?show_unconfirmed=1`.

#### Entry Points

Nav "Catalog"; 404 button; return links from detail.

#### Route / Location

`GET /umamusume` name `catalog.index`. Query contract: `status` (enum value or `all`; any other value is refused and the request lands on this canonical URL with the field named, `ADR-0018`), `search` (normalized), `show_unconfirmed` (boolean), `page` (>=1), `pageSize` (honoured, clamped 1..100, **default 6** since 2026-10-30, was 25 — the clamp window is unchanged and a larger ask is still honoured, `ADR-0018`).

#### Layout / Structure

Title → GET filter form (Search, Release status select, Show unconfirmed checkbox, Filter submit) → roster tree (each trainee row: name + optional Japanese name, max-rarity chip, form count or "no forms recorded", status label; nested form rows: verbatim client title, rarity chip, debut mark, "Not confirmed by two sources" flag, Global release date) → pagination preserving query string.

#### Data Displayed

Trainee name, `name_ja`, `release_status` label; cards' title/rarity/debut/global date/unconfirmed. Search matches normalized `match_key` **plus aliases plus card titles** (folded at comparison time by raw SQL `normalizedColumn()`; a card match surfaces its trainee — the page is organized at trainee level). Known search ceiling stated in code: diacritics and width-variant folding do not work portably in SQLite (`[Nuit Étoilée de Scarlet]` will not answer `nuit etoilee`); upgrade path recorded as a schema decision, not made here.

#### Inputs

Search (free text; `%`/`_`/`\` escaped so a wildcard query cannot dump the catalog — KI-26's shape fixed here), status select, unconfirmed opt-in (GET form ⇒ a reload, not live typing).

#### User Actions

Filter (submit), open detail (row link), paginate (links carry `withQueryString()`), toggle unconfirmed.

#### Screen States

Loaded; **empty-search** ("No Umamusume match. The catalog is filled by seed data or `php artisan uma:fetch`."); empty-catalogue (same message pre-fetch).

#### Validation & Error Handling

Unknown `status` values are refused by `CatalogSearchRequest` and redirected to the canonical catalog with the field named beside the picker; `status=` (empty) is the no-filter default rather than an error. One contract for all three filter surfaces, decided in `ADR-0018`, which supersedes this screen's earlier documented deviation.

#### Security & Privacy

Read-only; Blade escaping; LIKE metacharacter escaping; cached payloads are ids+count only, never model objects (`serializable_classes => false` guard, KI-2).

#### Accessibility

No collapse widget was added by measured decision (68 trainees = three pages at the old 25-row default and twelve at six, each page already expanded, so the reasoning below only strengthens; a disclosure would add a keyboard stop and hide nothing — G-11 reasoning recorded in the view); `h-11` filter controls; semantic `<ul>` tree with `h2/h3` per level.

#### Responsive Behavior

Rows `flex-wrap`; card meta wraps under the title at narrow widths.

#### Localization / Content

Status labels via enum→`lang/en/uma.php`. Card titles are **verbatim source data including brackets**; the lore gate sits on the display path, and this page prints them as published. Dates date-only.

#### Navigation & Workflow Relationships

→ SCR-CAT-002. No control here writes.

#### Dependencies

`Umamusume`, `CharacterCard` (with `cardScope()` order: debut first, Global date, source card id); `NameNormalizer`; `Cache::remember` behind `catalog:version` (bumped on promotion; Trainer data never cached).

#### Implementation References

Page: `resources/js/pages/Catalog/Index.vue`; Controller: `CatalogController::index` (+`cardScope`, `normalizedColumn`, `cached`); Tests: `CatalogTest`, `CatalogRosterTreeTest`, `CatalogCacheRenderTest`, `tests/browser/catalog.spec.ts`.

#### Current Status

Implemented.

#### Open Questions / Gaps

- `pageSize` up to 100 exists but no UI exposes it ("the lever if that ever changes", view comment). Unresolved requirement, minor.

---

### SCR-CAT-002 — Umamusume profile detail

#### Purpose

Everything this tool knows about one trainee: identity and profile facts, aptitude, costume forms (tabbable per form), her skill lists, her runs, aliases, and provenance — with every absence named in words (PRD US-1 acceptance, FR-A-4/A-7).

#### User / Actor

Trainer.

#### Access & Authorization

No auth; unknown slug → 404. Unconfirmed forms obey the same `cardScope` disclosure as the list; `?form=` may only select a visible form (a stale shared link falls back to the first form instead of 404-ing or revealing a hidden one).

#### Entry Points

Catalog rows; skill-holder links (SCR-SKL-002); support-card "Belongs to" (SCR-SUP-002); direct/shared URL.

#### Route / Location

`GET /umamusume/{slug}` name `catalog.show`. Query: `?form={local card id}`, `?show_unconfirmed=1`.

#### Layout / Structure (binding order per WS-2)

Header (name, "Back to catalog") → **Basic information** (Japanese name, voice actor JP + EN line, Release date Global-or-JP-only, birthday, height, three sizes) → status dl (Release status, JP debut, Global debut, "Edited by Trainer" `is_manual` statement) → JapanOnly notice when applicable → **Aptitude** grid (ten letters, once, not per form) → **Costume forms** (a link strip when >1 form via `FormTabs.vue`; inline panel when exactly one; each panel `FormDetail.vue`: verbatim title, rarity/debut/unconfirmed marks, its own `source_url`/`snapshot_path`/`fetched_at` line) → hidden-forms count + "Show unconfirmed forms" link → **Skills** (four groups: unique/innate/awakening/event, resolved through `Skill.export_id`, `SkillRow.vue` links only for rows Screen D serves) → **Goal races** (named absence — KI-34 reservation, no table exists) → **Her runs** (last 10 with status, scenario label, turn count) + "New run" (helper states it does not preselect) → **Aliases** → **Provenance** (trainee-level `data_sources` last 10, with the sentence separating it from the per-form/per-card inline provenances).

#### Data Displayed

Profile nullability is *measured and normal*: `va_en` absent on 10 of 135, `three_sizes` on 10, `birth_year` on 17 of 163 rows — every absence renders as a named sentence ("Not published by the source", "No English dub listed", "· year not published"), never a blank, zero, or guessed date. Base stats and stat bonuses are deliberately absent (ADR-0012 Decision 1: columns authorized, not built). `skills_evo` is stored but **not listed**: most of its ids name skills `[Global]` has not shipped and the detail route refuses them, so listing would emit 829 dead links.

#### Inputs

None (display only). Form tabs are plain `<Link>`s carrying `?form={local card id}` (and `?show_unconfirmed=1` while the lever is on), so the choice is addressable and survives a reload; the active tab carries `aria-current="page"`.

#### User Actions

Switch costume form (tab + commit), show unconfirmed, open a skill (only when Global-released and client-named), start a run (no preselect), read provenance links.

#### Screen States

Loaded; profile-not-yet-fetched (Japanese name still prints; the sentence names `uma:fetch gametora-character-profiles`); all-forms-hidden variant of the empty-forms state ("Every costume form recorded for this trainee is hidden as unconfirmed."); no runs; no aliases; no fetched sources ("This record was seeded or entered by hand.").

#### Validation & Error Handling

Unknown slug → 404. Out-of-scope `?form=` → silent fallback to first visible form (stated design, not an error).

#### Security & Privacy

Provenance link text comes from `config('uma.sources')` / stored columns, never from a fetched body; snapshot path is named, not linked (disk path). `is_manual` disclosed so the Trainer knows the engine will not overwrite her.

#### Accessibility

`aria-labelledby` sections; dl/dt/dd semantics; the costume-form strip is a `<nav aria-label="Costume forms">` of links, the active one carrying `aria-current="page"` (native keyboard targets, `min-h-11`); Japanese script rendered as data with no re-casing.

#### Responsive Behavior

Profile grid `grid-cols-2 md:grid-cols-3`; status dl `md:grid-cols-4`.

#### Localization / Content

`japaneseName()` prefers the profile row and falls back to the trainee column — one resolution path, stated. Dates date-only; fetched timestamps shown in `config('uma.display_timezone')` with zone suffix.

#### Navigation & Workflow Relationships

Back to SCR-CAT-001; forward to SCR-SKL-002, SCR-RUN-002 (generic create, no preselect — recorded on the button itself so the affordance does not lie).

#### Dependencies

`Umamusume`, `UmamusumeProfile`, `CharacterCard`, `Skill`, `TrainingRun`, `DataSource`; `Catalog/Show.vue` with `FormTabs.vue`, `FormDetail.vue`, `AptitudeGrid.vue`, `SkillRow.vue`, `RarityChip.vue`.

#### Implementation References

Page: `resources/js/pages/Catalog/Show.vue` (+ `components/catalog/{FormTabs,FormDetail}.vue`, `components/{AptitudeGrid,SkillRow,RarityChip}.vue`); Controller: `CatalogController::show`; Tests: `CatalogDetailPageTest` (asserts the props), `CatalogSkillListsTest`, `tests/browser/catalog-detail.spec.ts`, `GametoraCharacterProfileParserTest`.

#### Current Status

Implemented.

#### Open Questions / Gaps

- Goal races: named absence; `trainee_goals` reserved (KI-34) — needs a fetch source decision (Data Engineer/owner).
- Aptitude search/width folding ceiling (§7-10 cross-reference to catalog index's SQL limitation).

---

### SCR-SKL-001 — Skill search (Screen D)

#### Purpose

Find a skill among the `[Global]`-released catalogue by name fragment, derived type, and unique flag (PRD FR-D-2/D-3; the run UI's picker is too long to scan, and this screen is the honest narrowing tool).

#### User / Actor

Trainer.

#### Access & Authorization

Read-only without authentication. The default is `Skill::availableOnGlobal()` (ADR-0011 §2, PRD FR-D-3). Every skill and Japan only are explicit scopes. Japan-only rows use their source names and withhold third-party English descriptions. The query reads directly from the table because skill imports are independent of `catalog:version`.

#### Entry Points

Nav "Skills"; run page "Search the skill catalog" link; skills/show return link.

#### Route / Location

`GET /skills` name `skills.index`, and `GET /database/skills` name `database.skills` (the Database hub's Skills area: same controller props, same shared body, its own h1 "Skills" and h2 "Skill catalog"). Query fields are `search` (≤120), `scope`, `type`, `unique`, `distance` (0 unspecified, 1–4 named bands), `page` and `pageSize` (1–100).

#### Layout / Structure

The host owns Library or Database navigation. The catalog groups Scope, Search, Unique, Type and Distance on an opaque panel. Applied filters and matching results are stated separately from the scope total. The focusable table displays linked names, distinct alternate names, Unique badges where recorded, type, effect and base SP. Each row opens Technical details for exact predicates and a link to mechanics and sources. Release counts and their provenance have a separate disclosure. The pager stays outside the scroll region.

#### Data Displayed

Names and readable effects follow the release gates. Missing readings use `AbsenceValue`. Unclassified rows distinguish deliberate omission due to a recorded non-positive effect or mixed known types from absent or unmapped evidence. Exact predicates are selectable code.

#### Inputs

Search uses normalized names and the descriptions permitted by the selected scope. Invalid facets are refused with a field error.

#### User Actions

Filter; open skill detail; paginate.

#### Screen States

Empty scope explains the source gap. A filtered miss retains the applied scope and filters and announces zero matching results. Loaded results show the table and collapsed disclosures. During a visit the result status announces loading. A refused filter names the field while the current results remain readable.

#### Validation & Error Handling

`SkillSearchRequest`; `page/pageSize` coerced rather than refused.

#### Security & Privacy / Accessibility / Responsive

The filter controls, name links and Technical details summaries use the 44px target in DESIGN.md §6.14. Compact `AbsenceValue` disclosures use the 24px WCAG target. The table sits in a labelled, focusable scroll region. Both catalogue routes are read-only GETs.

#### Localization / Content

Latin-script "Japanese" names (`#LookatCurren` etc.) dedupe against the English column so 18/623 rows don't print the string twice — a display rule, data stays verbatim. Type words are this tool's derived classification, never client copy (D-20).

#### Navigation & Workflow Relationships

→ SCR-SKL-002; reached from SCR-RUN-003's skills section.

#### Dependencies

`Skill`; `NameNormalizer`; `GametoraSkillsParser::CATEGORIES`; `StoreSkills` (write path, referenced by copy).

#### Implementation References

Hosts: `resources/js/pages/Skills/Index.vue` and `resources/js/pages/Database/Skills.vue`; body: `resources/js/components/skills/SkillCatalog.vue`; Controller: `SkillController::index`/`databaseIndex` (+`indexProps`, `query`, `describeAsk`, `availableCount`); Request: `SkillSearchRequest` (its refusal target follows the route, so a bad facet on the Database URL stays there); ADR: `docs/adr/0011-skills-reference-import.md`; Tests: `SkillSearchScreenTest` (asserts the props and the Database-URL refusal), `tests/browser/skills.spec.ts`, `tests/browser/database.spec.ts`, `tests/browser/responsive.spec.ts`, `tests/browser/layout-compositions.spec.ts`, `SkillsFetchTest` (family).

#### Current Status

Implemented.

#### Open Questions / Gaps

- Running-style eligibility display is an open product question (PRD OQ-5) — nothing here is authorized; the screen must not become a recommendation surface (OQ-5 forbids `best_for` outright).

**Historical note 2026-10-30 (Skills HFW alignment).** The catalogue now has one rendering on two URLs: the shared body is `components/skills/SkillCatalog.vue`, mounted by `/skills` and, under its own h1 and the h2 "Skill catalog", by `/database/skills` — replacing the second rendering (a `<ul>` with a checkbox, no conditions column, no Clear). The body is the wireframe's `table.t` card grammar with an sr-only caption, row headers and a labelled focusable scroll region, so `/skills` left the 320px exclusion list. Absences (type, condition, cost) are `AbsenceValue` disclosures instead of hover-only `title` twins. Type's first option reads `Any` as the drawing does; the in-card count line is gone (the head and the pager carry both numbers); a refused facet lands on the URL whose picker caused it. The invitation line had never rendered — its guard compared a string ref to `null` — and now does. Kept overrides: no Distance facet (no column; tokens only) and name-only search (no description is stored).

---

### SCR-SKL-002 — Skill detail

#### Purpose

One skill's full record: fields, mechanics as the source states them, the trainees whose forms hold it, and the absences the data genuinely has.

#### User / Actor

Trainer.

#### Access & Authorization

No auth. Route param is the **local** `skills.id`; lookup starts from `availableOnGlobal()`, so an id the scope rejects is the same 404 as an unknown one. The export id never reaches the screen.

#### Entry Points

Screen-D rows; run-page/skill cross links from SCR-CAT-002 `SkillRow.vue`; support-card lists.

#### Route / Location

`GET /skills/{skill}` name `skills.show`.

#### Layout / Structure

Header (name + deduped Japanese name carried as a `lang="ja"` span; "Back to search" returns to the list it came from with that list's query) → the nine-area subnav → a two-column `g-side` grid. Left: **The source's own engine data** (per activation group: condition/precondition/effects as monospace engine expressions and base time ms; then a meta table of Base cost, **Class code** — the export's integer only — and Unique; a note states the tokens are the export's and names the type word and the ✦ mark as this tool's readings) and **Displayed cost at each hint level** (Hint / Discount / Displayed cost; a None 0% row at the base, then Lv1..Lv Max priced server-side from this skill's own base; a note states the floor rule, the 130 → 84 rounding case, and that no per-run hint level is stored, which is why no row is current). Right: **Readable description** ("No client string." by ruling) → **Related** (Same condition, Same class code, Same class code and type; Global scope, excluding self; a type-filter link labelled for what it filters) → **In your runs** (each run that records the skill: trainee · scenario · run id, the stored acquisition status, the recorded unique-skill level; capped at 20 with the total stated) → **Held by trainees** (four groups, unconfirmed forms excluded) → **Provenance** (data family, Global entries, last read, and the ladder's Client-confirmed date).

#### Data Displayed / Inputs / Actions

name, name_ja, type, sp_cost, is_unique, `condition_groups` (the activation predicate and effect vector), `rarity` as the export's class code integer, the cost ladder computed from `sp_cost` (`HintDiscount::priceLadder`), the three Related counts, and the run rows (`run_skills.status`, `skill_levels.current_level`). Not rendered, each with a stated reason: icon (G-SK-19), description (G-SK-16/20). Display only; link actions. No editing surface: the engine writes skills, and a Trainer's skill opinions live on runs (C-3).

#### Screen States

Loaded; no conditions recorded (the meta table still renders, naming only the missing activation data); no holders ("No trainees recorded with this skill."); no runs ("No run records this skill."); no SP cost (the ladder drops the Displayed cost column and the note says why); no class code or no type word (disclosures); unknown/rejected id → 404.

#### Validation, Security, Accessibility, Responsive, Localization

As SCR-SKL-001 (same view idiom). Every table uses `table.t` with an sr-only caption and `th scope`; each card is its own named section; absences are `AbsenceValue` disclosures (the 24px compact form, 2.5.8's floor); holder and source links meet the 44px bar; the Japanese name carries `lang="ja"`; `/skills/{id}` is in the 320/390/768 document-overflow sweep.

*Dated note 2026-10-17 (plan slice 1.2): the mechanics block no longer puts horizontal scroll on the document at 390. One cause, four sites: the shell `<main>` could not shrink below its content, so it carries `min-w-0` (`AppLayout.vue`, shared by every screen in the product); each activation group and its `@4xl:col-span-2` and base-time wrappers carry `min-w-0`; the condition and precondition `<dd>`s carry `min-w-0 break-words`, so an engine expression with no space in it breaks inside its own cell; and the Provenance source URL carries `break-all`, because an unbreakable URL overflowed the document the same way the condition string did. Pinned at 390 and 768 by `tests/browser/skills.spec.ts`.*

#### Navigation & Workflow Relationships

→ SCR-CAT-002 holders; ← SCR-SKL-001, SCR-CAT-002, SCR-SUP-002.

#### Dependencies

`Skill`, `TrainingRun` (the `skills` pivot via `RunSkill`, and `skillLevels`), `CharacterCard` (JSON `whereJsonContains` over the four lists, `json_valid` guarded, missing-column tolerated with `QueryException` narrowing), `HintDiscount` (the priced ladder), `config('uma.skills.hint_discount_measured_at')`.

#### Implementation References

Page: `resources/js/pages/Skills/Show.vue`; Controller: `SkillController::show` (+`holderRows`, `countSharingConditionString`, `countSharingClassCode`, `countSharingClassCodeAndType`, `runRows`); Service: `App\Services\HintDiscount` (`priceLadder`, `price`); Tests: `SkillDetailTest` (asserts the props), `SkillSpendCoverageTest` (the ladder arithmetic), `CatalogSkillListsTest` (mirror read), `tests/browser/skills.spec.ts`, `GametoraSkillsParserTest`.

#### Current Status

Implemented.

#### Open Questions / Gaps

- Rendering mechanics expressions is **beyond D-30's current Skill entry**; the widening ask travels in `docs/research-scratch/PLANS-AND-BRIEFS.md` (view comment) — documentation pending an owner ruling.
- The wireframe's middle Related row sampled the export's gate-key list, which is not stored; both class-code rows count the stored `rarity`, so the app's counts nest (row 3 ≤ row 2) and the card's note states what each row counts.

**Dated note 2026-10-31 (skill detail alignment).** The page is now the wireframe's two-column record with seven cards. The hint ladder prints the full price ladder (None at the base, then Lv1..Lv Max) computed from this skill's own base by `HintDiscount::priceLadder`, with the rule and its one rounding case in the note; `HintDiscount::price` moved from float `floor()` to integer `intdiv()` because 180 × 0.7 evaluated to 125.999… and printed 125 where the client prints 126. The Class code row prints the export's integer (ADR-0011 §3 erratum), the Related card has all three rows (condition string, class code, class code and type), and "In your runs" lists run facts (stored status, recorded unique-skill level) with a note that no hint level is stored. Absences are disclosures; the header's Japanese name carries `lang="ja"`; "Back to search" (and the breadcrumb) return to the list with its filters, including the Database host.

---

### SCR-SUP-001 — Support-card catalog

#### Purpose

Browse all 559 published support cards with rarity/type/availability facets and a sort. Deliberately **not** pre-filtered to `[Global]` — availability is a facet the Trainer picks, because the stored generated `release_status` column exists to state it per row, and pre-filtering would copy that decision silently onto the read side.

#### User / Actor

Trainer.

#### Access & Authorization

No auth. Read-only; the engine writes `support_cards`, deck writes live on runs.

#### Entry Points

Nav "Support cards"; deck rows (detail); return links.

#### Route / Location

`GET /support-cards` name `support-cards.index`. Query: `rarity` ∈ {1,2,3}, `type` ∈ `SupportCard::TYPES`, `status` ∈ `SupportCard::AVAILABILITIES`, `sort` ∈ {`rarity`,`released`} (default name order); page fixed 25 (constant, "a size nobody can change is a size nobody has to reason about").

#### Layout / Structure

Title → GET filter form (four selects + Filter) → per-facet error lines → count line → card rows (assembled display name — never a stored composed name, FR-A-8(ii) — rarity chip + R/SR/SSR word, type word Wit/Pal etc., availability word, at-cap effect chips; unknown effect ids print `[Unverified] effect {id}` rather than an invented word) → pagination → footer stating the cap-anchor basis and the export-key↔client-word mapping.

#### Data Displayed / Inputs / Actions

Facet filtering and ordering with a stable tiebreaker (`char_name,title_en`) so pagination cannot reshuffle rows between pages (stated, load-bearing).

#### Screen States

Pre-fetch empty (names `gametora-support-cards` fetch + reparse trap); no-results naming the ask (no review-queue link, same reason as Screen D); loaded.

#### Validation & Error Handling

`SupportCardSearchRequest`; unknown facet values refused and redirected back **naming the route** (`$redirectRoute`, so a failed filter stays on the screen that caused it); int-vs-string key coercion pitfall handled at both ends (controller map keys + view cast).

#### Accessibility / Responsive / Localization

Same filter-surface idiom as Screen D (`h-11`, focus ring, wrap rows); client rarity/type words are display mappings over stored keys; `release_status` printed in the client's own terms.

#### Navigation & Workflow Relationships

→ SCR-SUP-002; feeds SCR-RUN-003's deck picker (`availableOnGlobal` = non-null `release_global`).

#### Dependencies

`SupportCard`, `SupportCardEffects::dictionary()` (read once per page, N+1 avoided by design), `CardRarity`.

#### Implementation References

View: `resources/js/pages/SupportCards/Index.vue` (+ `components/RarityChip.vue`); Controller: `SupportCardController::index`; Request: `SupportCardSearchRequest`; ADR: `docs/adr/0014-support-card-entities.md`; Tests: `SupportCardPageTest` (asserts the props), `tests/browser/support-cards.spec.ts`, `ApiV1SupportCardTest` (data shape), `GametoraSupportCardParserTest`.

#### Current Status

Implemented.

#### Open Questions / Gaps

- D-30 carries **no SupportCard entry at all**; the widening ask is filed in PLANS-AND-BRIEFS (view header). Card tier labels held pending a current Global source (ADR-0014).

---

### SCR-SUP-002 — Support-card detail

#### Purpose

One card's facts: identity, both server dates, availability, the trainee its source `char_id` resolves to (when this catalog tracks her), effects at cap, and the two skill lists — with unresolvable ids counted, not dropped, because silent drop would be "a lie by silence".

#### User / Actor

Trainer.

#### Access & Authorization

No auth. Local `support_cards.id` route key (the source `support_id` is not a route key — a URL that renumbered with the publisher would break).

#### Entry Points

Catalog rows; deck rows.

#### Route / Location

`GET /support-cards/{card}` name `support-cards.show` (implicit binding).

#### Layout / Structure

Header (display name, optional `name_ja`/`title_ja` line, Back) → dl (Rarity chip+word, Type word, Availability, Released in Japan, Released on [Global] — date-only never timezone-shifted, Belongs to → catalog link or the named two-way miss: 9000-block staff and untracked trainees; measured 322/559 resolve) → **Effects** (at-cap chips + basis note) → **Hinted skills** and **Event skills** (each: not-stored vs empty-stated distinction; linked rows via `SkillRow.vue`; unlinked counted in words) → **Provenance** (source, read date, and the `is_manual` "Corrected by hand, so the fetch engine leaves it alone" line — FR-B-4's stop sign placed where a Trainer can see it).

#### Data Displayed / States

Unknown dictionary rows marked by id, never labelled. No tier label (held).

#### Validation, Security, Accessibility, Responsive, Localization

Same idiom as SCR-SUP-001; no inputs.

#### Navigation & Workflow Relationships

→ SCR-CAT-002, SCR-SKL-002; ← SCR-SUP-001, SCR-RUN-003 deck.

#### Dependencies

`SupportCard`, `SupportCardEffects::atCap`, `Skill` via `availableOnGlobal`, `Umamusume` via `external_ref` string join (deliberately not a foreign key — ADR-0014 correction 1).

#### Implementation References

View: `resources/js/pages/SupportCards/Show.vue` (+ `components/SkillRow.vue`, `components/RarityChip.vue`); Controller: `SupportCardController::show` (+`skillList`, `trainee`); Tests: `SupportCardPageTest` (asserts the props), `tests/browser/support-cards.spec.ts`, `RunDeckTest` (deck read-side), parser test above.

#### Current Status

Implemented.

#### Open Questions / Gaps

Same widening ask as SCR-SUP-001; group-card scenario-link miss is a known-and-accepted gap (FR-A-9).

---

### SCR-REV-001 — Match review queue

**Dated note 2026-10-22 (UX audit F-06).** The no-fuzzy-match row rendered **two** provenance-shaped
labels for one tier fact: a `StatusBadge` reading "No match" and a `ProvenanceBadge` reading "Unknown".
`DESIGN.md` §5 (b)'s 2026-10-17 amendment makes `ProvenanceBadge` the single owner of the state word, so
the badge stays and the duplicate pill is deleted; the `Fuzzy match` pill is kept because it is a softer
warning rather than the absence. `review.spec.ts` counts one state label per card and asserts the
duplicate word is gone. The section's state tables are unchanged: no state was added or removed, only
the number of labels that name it.
**Dated amendment 2026-10-23 (FQ-10).** The "resolve controls inline per card (no detail page)" rule is
**withdrawn**. A detail route is permitted and now ships: `GET /review/{candidate}` name `review.detail`
(`ReviewController::show`), rendering `Review/Detail`. The queue keeps the comparison each card makes —
pill, provenance badge, fetch date, the reason it has no suggestion or the id it suggests — and adds a
one-line summary with a link that carries the candidate's own accessible name. The verdict form
(`CandidateForm`), the per-card stacked errors (now one stacked list), the first-row accent and the
collapsed-row disclosure move to the detail page; the disclosure is **removed rather than relocated**,
because there is no longer an inline form for it to reveal. `review.spec.ts` keeps nine cases and
`review-detail.spec.ts` carries six: five assertions moved with the form (their bodies unchanged) and
two were rewritten against the summary-plus-link shape (same user-visible claims, new mechanism).

#### Purpose

The human half of the cross-reference engine: Fuzzy and None fetch results land here as pending candidates; the Trainer confirms (merge or create), aliases, or rejects. **The engine never merges without this decision** (PRD US-5, FR-B-3).

#### User / Actor

Trainer.

#### Access & Authorization

No auth. Lists `CandidateStatus::Pending` only; resolved rows leave the view.

#### Entry Points

Nav "Review"; Screen-D/support empty states deliberately do *not* link here (those tables bypass the queue by design — a link would be a control that cannot do what it says).

#### Route / Location

`GET /review` (`review.index`) and `GET /review/{candidate}` (`review.detail`) accept a queue page. `POST /review/{candidate}` (`review.resolve`) saves the verdict. `POST /review/{candidate}/reopen` (`review.reopen`) returns the case to Pending.

#### Layout / Structure

The queue shows pending, resolved today and rows shown separately. All-time progress has its own label and denominator. The table groups the imported name, source and fetch date, suggestion, evidence and decision link. Each page shows up to 25 cases.

#### Inputs

| Field              | Rules (`ResolveMatchCandidateRequest`)                                                 |
| ------------------ | -------------------------------------------------------------------------------------- |
| `status`           | required final verdict from `CandidateStatus`                                                       |
| `umamusume_id`     | nullable int, exists `umamusume.id` (overrides the fuzzy suggestion as merge target)   |
| `alias_language`   | required when `status=Aliased`, enum `AliasLanguage`                                   |

#### User Actions

| Verdict    | Effect (`ResolveMatchCandidate`, one transaction)                                                                                                 |
| ---------- | ------------------------------------------------------------------------------------------------------------------------------------------------- |
| Confirm    | promotes the stored payload — into the suggested row when targeted, as a new row otherwise (`PromoteMatchedRecord`; `is_manual` rows untouched)   |
| Aliased    | records the proposed name (and Japanese name when present) as alias(es) of the target, so future fetches match automatically                      |
| Rejected   | closes the candidate only; nothing written to catalog                                                                                             |

All three return to the originating queue page with “Candidate resolved.” and a next pending case link when a candidate remains. An exhausted last page redirects to the last remaining page.

#### Screen States

The queue distinguishes an unpopulated source, an exhausted queue and pending rows. The detail shows import evidence beside the catalog suggestion. It includes identifiers and known aliases where recorded. An unmatched case states that there is no suggestion. Back to the queue leaves the verdict unsaved. Invalid verdict inputs stay on the detail with field messages. An already resolved case can be reopened.

#### Validation & Error Handling

As above; unknown candidate id → 404.

#### Security & Privacy

CSRF; verdicts write catalog rows with provenance (the promote action carries the source key), so audit trail = `data_sources`, not a queue history table.

#### Accessibility

The queue table is a named focusable region. The detail controls identify the candidate and the fields that need correction. The shell announces successful decisions. Progress has numeric text and progressbar attributes.

#### Responsive / Localization

Evidence panels stack at narrow widths. Enum labels come from `lang/en/uma.php`, and fetch dates are date-only.

#### Navigation & Workflow Relationships

Consumes engine output for SCR-CAT-001/002. The return and continuation links carry the current queue page.

#### Dependencies

`MatchCandidate`, `ResolveMatchCandidate`, `PromoteMatchedRecord`, `UmamusumeAlias::firstOrCreate` uniqueness `(alias, language)` (FR-A-2).

#### Implementation References

Views: `resources/js/pages/Review/Index.vue` and `resources/js/pages/Review/Detail.vue`; Controller: `ReviewController`; Request: `ResolveMatchCandidateRequest`; Tests: `ReviewFormAccessibilityTest`, `CrossReferenceMatcherTest`, `FetchPipelineTest` (routing to queue).

#### Current Status

Implemented.

#### Open Questions / Gaps

The queue also supports Reject only through `POST /review/bulk` (N2.8). Selection belongs to the returned filter scope and page. A batch response reports the requested count without individual identity receipts. Do not infer a verdict from a missing row alone. Reopening returns to the first unfiltered page, which may omit the candidate. Check the queue before repeating an unconfirmed write.

---

### SCR-SYS-005/006/007/008/009/010 — Database hub, race database, scenario matrix, reference views

`GET /database` (`database.index`), `GET /database/races` (`database.races`), `GET /database/scenarios`
(`database.scenarios`), and the three reference views `GET /database/events` (`database.events`),
`GET /database/shop-items` (`database.shop-items`), `GET /database/sparks` (`database.sparks`);
`App\Http\Controllers\DatabaseController` for the hub and the five areas it owns, and
`CatalogController::databaseIndex()`, `SupportCardController::databaseIndex()` and
`SkillController::databaseIndex()` for the three reused ones. SCREEN-023, plan §8 D17 (the first five
areas) and the reference-view slice (the last three). Read-only: nothing in this area writes, and no
route takes a run.

**Reuse, not a fork.** The three catalog areas each render the shared list component
(`components/catalog/TraineeCatalog.vue`, `support/SupportCardCatalog.vue`, `skills/SkillCatalog.vue`) under
their own `/database/*` address. The query lives in one private `indexProps()` per controller and both the
original route and the database route call it, so `/umamusume`, `/support-cards` and `/skills` are unchanged
in behaviour and the pagination path is the only argument that differs. A redirect was the smaller diff and
is what an earlier draft of this section claimed; `routes/web.php:249-253` records that no owner ruling
authorises a redirect, so the pages render in place and `database.spec.ts` asserts the address stays.

| Screen | State | Behavior |
| --- | --- | --- |
| Hub | Rendered | Eight area links, `prefetch: 'hover'`, each `min-h-11`. The "Not in this build" section that once named Events, Shop Items and Sparks as absences is **deleted**, not softened: all three are destinations now, and a row saying otherwise would be false. |

**Dated note 2026-10-22 (UX audit F-14): the hub carries nine area links, and `GET /database/sources`
is one of them.** The row above says eight and the count was already short by one: `database.sources`
(route `routes/web.php:301`, controller `sources()`) renders the fetch and transcription record, and the
hub — the only index of Database screens — did not link it, so the page was reachable only by typing
the URL. `DatabaseController::index()` gains a ninth area, **Data sources**, sourced as `Config`; the
controller's docblock count is corrected beside it and `DatabaseHubSourcesLinkTest` pins that the
payload carries the door. `database.spec.ts`'s hub case now asserts nine list items and the link's
`href`, so the screen cannot lose its door silently again. The row above stands as written; this note
supersedes its number.
| Hub | Loading / error | None of its own: the hub is one server render with no user-initiated async action (`ADR-0007`), and a failed visit is the shell's. |
| Trainees, Supports | Rendered | The shared list component's own states, unchanged from the original screens (search, filters, `Loading results…` `role="status"`, the catalog empty state, pagination clamped 1..100 by `PageSize::clamp`). |
| Skills | Rendered | The table body `/skills` also mounts (`components/skills/SkillCatalog.vue`), under the area's own h1 "Skills" and the h2 "Skill catalog": the filter row, the focusable labelled region, the `AbsenceValue` cells, the note and the pager are the component's. Pagination is clamped 1..100 by the controller's own clamp. |
| Races (`SCR-SYS-006`) | Empty, unseeded | "The race database is offline", why it matters (no turn number, distance, surface or fan gate to plan against), and the two commands that fill it: `php artisan uma:fetch gametora-race-catalog`, or `uma:reparse` when a fetch reports the document unchanged. No placeholder row. |
| Races | Populated | One row per race per turn, ordered year then turn then sort order. Six columns: Race (the title, plus a muted second line carrying the career year, the turn and the Mandatory / Special race words where true), Grade, Surface, Distance (right-aligned mono, metres), Band, Fans (right-aligned mono). Course is omitted (HFW-OVERRIDE: the catalogue stores only a numeric `track_id`). The pager prints `Showing X to Y of Z slots` and `Page A of B`. |
| Races | Unrecorded cell | `N/A` through the shared `AbsenceValue` disclosure: its summary reads `N/A, Not recorded` and opens on Enter, and the sentence under the table explains the marker. Never a zero, never a dash. Measured on this tree's first page: 2 of 25 rows carry no distance, surface or fan gate. |
| Races | Narrow viewport | The table scrolls inside `div[role="region"] tabindex="0" aria-label="Race slots, scrollable"`, never the document (`DESIGN.md` §6, the same shape as `Runs/Show.vue`'s turn log). Density is permitted here and nowhere else (plan §13). |
| Races | Held | No win probability, no readiness band, no percentage. The distance band is derived once at parse time and stored (`GametoraRaceCatalogParser::band()`); the page prints that stored value and never re-derives it. A 1400 m row carries `*` and the conflict note, and no winner is encoded (`ADR-0016` holds the win probability and readiness figures, not the band). |

**Dated note 2026-10-30 (Races HFW alignment).** The page is now the wireframe's answerable column set: Course is omitted (numeric `track_id`, no name mapping), Year/Turn/Mandatory/Special fold into the Race cell's second line, and the two reference cards use the house `table.t` grammar. The Grade facet lists all seven stored tiers, including `Pre-OP` (26 rows) which the earlier six-option list could not reach. The earlier "the export's band is printed" copy was false: the parser derives the band from metres with Sprint to 1400 m, so the note and the band cell's `aria-label` now say so and mark the 1400 m conflict. Filtering carries the siblings' pending state (`aria-busy`, `Loading results…`), and the no-match line names the Clear recovery.
| Scenarios (`SCR-SYS-007`) | Rendered | Every entry of `config/scenarios.php`, as resolved: the published cap as base + bonus + sum (never collapsed, the config's own instruction), `widgets[]` and all six `panels.*` keys printed on or off as words (a reference matrix states the off panels rather than hiding them), `live_on_global`, and `PARTIALLY DOCUMENTED` where the config sets `partially_documented`. |
| Scenarios | Empty | Not reachable: the config is the source and it has entries. Rendering nothing would mean the config lost every scenario, which is a different failure than an absent dataset. |
| Scenarios | Provenance line | `Verified {{ verified_at }} against the GameTora scenarios.json field stats`, reading the config's `verified_at` (`2026-09-27`) and its header note that this is a verification date, not an update date (`config/scenarios.php:41-42`). |
| Events (`SCR-SYS-008`) | Rendered | The ten recurring event types from `docs/UMAMUSUME_REFERENCE.md` §4.4, read from `config/reference.php`. Each row carries the type name, the server tags as bracketed text (`[JP]`, `[Global]`), the cadence and the mechanics summary, plus a `ProvenanceBadge`. A row click opens the shared drawer with the detail and the source `title`. The §48 metadata row prints the doc section, the anchor date and the "how to re-check" pointer. |
| Events | Empty | "No recurring event types are sourced", with what is missing, why it matters (no cadence to plan around) and what to do (re-read the guide's §4.4 table). The table is not empty today; the state is the shape a config with no rows renders. |
| Events | Held | No live or upcoming instance is rendered: §4.1 to §4.3 are a dated snapshot and rot, so only the recurring-type cadence table ships. |
| Shop Items (`SCR-SYS-009`) | Rendered | Ten catalogue rows from §1.6.10 (eight consumables plus the two currency items that section describes in prose), each with the client's effect string, a spend-site pill and a kind pill (Consumable / Currency, as words), plus a `ProvenanceBadge` and a drawer carrying the detail. Below them, the Trackblazer Pro Shop block is read from `config/scenarios.php` `trackblazer.shop_items` (19 items) with the matrix's own rotation length, reused rather than retyped. |
| Shop Items | Empty | "Item catalogue not loaded in this build", naming the guide's §1.6.10 as where the client strings are and noting the Pro Shop block renders either way. |
| Shop Items | Held | No recommendation, no best-value sort and no default selection: the shop rotation is not modelled, so no row is promoted. |
| Sparks (`SCR-SYS-010`) | Rendered | The six Spark categories from §1.5.2, each with the category word, the `[Global]` name, the `[JP]` name carrying `lang="ja"`, the effect summary, the record count and a `ProvenanceBadge`. The star-roll-odds table from §1.5.3 renders on the page in its own labelled, focusable scroll region, with the "rolled, never chosen" note beneath it. |
| Sparks | Empty | "No Spark categories are sourced", with the three §29 clauses. |
| Sparks | Record counts | Five of the six counts are cells in the local Spark export (5, 10, 452, 37, 34); the sixth, 268, is the guide's own reading of part of that export's 336-record bucket. The export is gitignored and no runtime path reads it, so the counts are cited, never re-derived, and no count is invented. Beneath the list the view names the difference the sum implies: the guide counts **68 further records** in the same export that no page in its pass explains, so the 806 the six rows sum to is the described total while the export holds 874. The `SourceNote` row carries the same reading date. |
| Reference views | Provenance | Every row uses `ProvenanceBadge.vue`, the single owner of the four glyphs. The vocabulary is Confirmed / Calculated / Estimated / Unknown (`ADR-0020` §2), not the `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md` §31 or `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §45 variants. The badge's accessible name is the state word; its glyph is `aria-hidden`. |
| Reference views | Drawer | The shared `components/database/ReferenceDrawer.vue`: non-modal `role="dialog"` with a name, focus on open, Escape or the Close button to dismiss, and focus returned to the row that opened it. §32's pattern, not §31's modal. |
| Reference views | Narrow viewport | Rows are stacked cards, not a wide table, so no reference view scrolls the document sideways at 320 px. The one real table (the star-roll odds) scrolls inside its own labelled, focusable region. |

**Gaps.** (1) No scenario name appears in any of the six pages, and the matrix branches only on resolved
config values, so a fifth scenario is one config entry and no component edit (D-240, gate G-33). (2) The
scenario `notes` string is rendered verbatim from config; a scenario whose note is long wraps, and no
truncation is applied. (3) Skill icons have no column (`skills.iconid`), so the Skills area renders the
text-only row and reserves no frame (`DESIGN.md` §4.7, `ADR-0021` Decision 5); the "omit the slot cell at
narrow viewports" half of design-2.0 §45a is not implemented anywhere in `ArtworkSlot.vue` and is
inherited by this area rather than introduced by it. (4) The Race database's offline state is unreachable on
a seeded database, so the browser spec asserts whichever of the two states the tree holds (KI-69). (5) The
area has no density preference control: `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §34 asks for one eventually and `Preference::KEYS`
holds two keys authorised by `PRD.md` US-11, so widening it is an owner decision, not a slice's.

`tests/Feature/DatabaseTest.php` (7 cases) pins the props: the hub's five areas and three deferred labels, the
three reused areas' component and pager shape, the Races offline payload on an empty table, the populated
table's `N/A` fields, the scenario matrix's caps/widgets/panels with the `partially_documented` flag on one
entry only, and the verification date. `tests/browser/database.spec.ts` (7 cases) asserts the rendered hub,
that each reused area keeps its own address, both race states with every `N/A` carrying its reason, the
matrix's four labels plus exactly one `PARTIALLY DOCUMENTED`, and the 320px pair (document does not scroll,
the race region does and is focusable).

### SCR-SYS-001 — Page not found (404)

#### Purpose

Keep a missing address inside the product: same shell, same theme, one action back to work. Reached by unknown slugs/ids, deleted rows, and mistyped links.

#### Actor / Access

Any; no auth concept applies.

#### Route / Location

`resources/views/errors/404.blade.php` renders for every `NotFoundHttpException`/model-not-found on web routes (API requests get the JSON envelope instead, §4.15).

#### Layout / Content

Title "Page not found" → note block "Nothing to show here" naming the three likeliest causes → buttons: Training runs (primary), Catalog, Review.

#### States

Single state. Three custom error views exist: 404 (this screen), 419 and 500 (`resources/views/errors/`). Other statuses fall through to framework defaults. §7-8 closed 2026-10-04.

#### Implementation References

View above; `bootstrap/app.php` exception rendering (JSON vs HTML split); `docs/adr/0007-c7-loading-state-scope-for-server-rendered-views.md` (loading/error state scope for server-rendered views).

#### Status

Implemented.

#### Gaps

None open. A stale-session POST used to surface the framework page; it now renders SCR-SYS-003 (§7-8, closed 2026-10-04).

---

### SCR-SYS-002 — Preferences

#### Purpose

Let a Trainer set the preferences this tool stores — the two PRD US-11 authorizes and the structured `settings` blob (SCREEN-024) — through one form with one save verb. Before 2026-10-04 the `preferences` table and the server-side theme render both existed with no way to write them, so the dark theme was reachable only by inserting a row by hand (audit O-1, §7-5).

**2026-10-26 (S11.1, HFW parity):** the screen is the wireframe's `preferences.html`: one page head carrying the state line and the one save verb, then the HFW's `.grid g-side` — Layout width / Target defaults / Data on the wide side, Theme / Language / Dashboard on the narrow one. The four-category tablist (D18) is gone: the tab panels were this app's own arrangement, and the wireframe's card set is what the HFW Parity Rewrite ships. What each card holds:

- **Layout width** — Standard / Wide / Compact as radio tiles, each stating its own measure (1152px, 1536px, one reading column), with the note that names the three ratified widths. `Wide` stays disabled while `dashboard.wide_bento_enabled` is off (DL.14).
- **Target defaults** — the five stat-target inputs (each against the engine ceiling) and the default scenario, the sixth cell the wireframe draws. An unset stat is an empty field: the build-target step starts blank rather than at zero.
- **Data** — Export (link, a streamed JSON download of `training_runs`, `turn_entries`, `veterans` and the settings blob) and Backup (a server-side `VACUUM INTO` snapshot under `storage/app/backups/`, path returned in the flash, never streamed). Import is not on this card: the route stays reachable from the Careers index and the Help screen.
- **Theme** — Follow the system / Light / Dark as radio tiles, plus the fourth palette this build then stored (`eva01`, owner request 2026-10-24), because a stored value cannot be dropped from the only control that sets it. (Superseded: see the 2026-12-07 implementation note above; the control now offers four fixed tiles plus a legacy `eva01` tile only while `eva01` is the stored value.) The Numeric failure-estimate toggle sits under the theme card's note: it is a separate stored key (PRD US-11) the wireframe predates.
- **Language** — a disabled single-option select, because the corpus is Global-labelled and the writer refuses a second language.
- **Dashboard** — a table of the dashboard regions that can be switched off, with the live control in the "Shown" column. Hidden regions are excluded, not collapsed.

**Implemented 2026-12-07 (SCR-SYS-002 responsive bento; supersedes the 2026-12-03 "owner decision pending" proposal).** The two domain-column stacks are replaced by **one flat sequence of seven semantic cards**: Layout width, Theme, Character accents, Dashboard, Target defaults, General preferences, Data. That sequence is the DOM, reading and keyboard order in every composition — only CSS spans change. The numeric failure-estimate control moved out of the Theme card into General preferences beside the language constraint. The interaction model is unchanged: one `<form>`, one `preferences.update` endpoint, one Save changes verb, one revision baseline — the November 2026 bento audit's "conventional settings form" classification still holds.

| Committed layout | Composition | Accent columns |
|---|---|---|
| Wide (1536px cap → 1484px usable) | 12 tracks: Layout 4 / Theme 8, Accents 8 / Dashboard 4, Targets 6 / General 3 / Data 3, above 1280px usable. Below that it falls back to Standard while the committed preference stays Wide. | up to 4 |
| Standard (1152px cap → 1100px usable) | Two tracks above 760px usable: Layout / Theme, full-width Accents, Dashboard / Targets, General / Data. | up to 3 |
| Compact (768px cap → 716px usable) | Seven cards stacked, always. | up to 2 |
| Narrow / zoomed | One card column in all three modes, no horizontal scrolling. | 1 |

Measured, not assumed: Wide shell 1536 with 1484 content, Standard 1152/1100. Composition is chosen from the committed layout mode plus the **actual usable content width**, read by a named container on the page wrapper rather than from the viewport — the shell applies its cap inside the content column. Tile counts adapt on the card's own width: theme tiles pair from 352px, accent tiles carry a 220px floor with the composition caps above.

#### Appearance — Preferences form (`preferences.edit`)

| Control | Field | Behaviour |
|---|---|---|
| Theme | `theme` | `light`, `dark`, `eva01`, `dreamers-dawn`, or unset (follow the OS) — `Preference::THEMES` is the authority. Stored as one `preferences` row; absence is the default. |
| Character accent | `settings.character_accent` | One of `special-week`, `rice-shower`, `gold-ship`, `silence-suzuka`, `tokai-teio`, `mejiro-mcqueen`, `symboli-rudolf`, `mayano-top-gun`, `haru-urara`, `agnes-tachyon`, or unset (`Preference::CHARACTER_ACCENTS` is the authority). Stored in the `settings` blob, not a column; the ten-character list supersedes the earlier three-accent enumeration. All twenty character-mode combinations (light/dark) use the four approved semantic roles: `--color-brand-accent`, `--color-brand-accent-ink`, `--color-primary-action`, `--color-on-primary-action`. |
| **Dreamer's Dawn standalone theme** | Theme value `dreamers-dawn`. Page #251832, panel #30203A, primary #EE6DCB, lavender #B583E4, soft pink #FFDEF9, gold #D4AF55, main text #FFF4FC. Effective accent suppressed; requested accent retained and restored on theme change. Legacy eva01 compatibility: eva01 theme suppresses effective accent while retaining requested accent identifier.

The accent applies only while the theme is neither `eva01` nor `dreamers-dawn`; both suppress it
(DESIGN.md §2.4: "`eva01` and `dreamers-dawn` suppress the accent") and the stored selection returns
when the theme changes. Both controls save through the one preferences endpoint
under the revision ordering described in `ARCHITECTURE.md` §15. The effective values are
server-resolved and present at first paint, so the form renders the applied appearance rather than a
client guess.

*Dated note 2026-10-26 (S11.1):* the Game-version panel and the Import link left this screen with the wireframe's card set. The corpus verification date is read by the screens that show it (`Database/Index`, `Database/Scenarios`, the Dashboard's data status) from the same `config('scenarios.verified_at')`, and the import route is reachable from the Careers index. `PreferenceController` no longer carries `verifiedAt` or `importUrl`.

*Dated note 2026-10-08 (D18b): the three "no column" absences in General and Recommendation became controls. The structured preferences live in one row of the `preferences` table keyed `settings`, a JSON blob whose key set is `Preference::SETTINGS_KEYS` — not a column, because a nullable column on a key-value table would be read by nothing, and the row the blob would live in cannot exist without also filling the NOT NULL `value` it duplicates. The plan's §8.6 D18b records the reasoning.*

#### Actor / Access

Any; no auth concept applies.

#### Route / Location

`GET /preferences` name `preferences.edit` (`PreferenceController::edit`), written by `PUT /preferences` name `preferences.update`. Reached by the "Settings" nav link in `resources/js/layouts/AppLayout.vue` (SPA). One endpoint for all writable preferences, because writing preferences is one action on the key-value store, not one per key. The Data panel's two actions have their own routes: `GET /preferences/export` (`preferences.export`) streams the JSON download, and `POST /preferences/backup` (`preferences.backup`) writes the server-side snapshot.

#### Layout / Content

`<Head title="Preferences">` and the `#head` slot; `PageHeader` with the eyebrow "Settings", the `h1` "Preferences" and the lede "Layout, language, theme and the target defaults a new career starts from. Stored in the database, not the browser."; the head's actions slot holds the state line and the screen's one primary verb ("Save changes"). One `<form>` wraps the **seven-card flat sequence** (Layout width, Theme, Character accents, Dashboard, Target defaults, General preferences, Data) that the 2026-12-07 amendment above establishes as the DOM, reading and keyboard order in every composition; only CSS spans change between Wide, Standard, Compact and Narrow. The two-column card grid this paragraph previously described is superseded and must not be built. The Backup action posts on its own (it is a second action, not a field of the preferences form). Form errors render below the cards, always reachable, and the control that caused one takes focus. The Save button is the screen's only Level 2 element, and it is disabled while the form is clean.

#### States

| State               | Behaviour                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| ------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Default (clean)     | The head's state line reads "All changes saved" and the Save control is disabled. Unedited, the form is clean, so the screen says so rather than inviting a write that changes nothing. The theme radio group shows the stored value or follow-the-OS; the failure-estimate checkbox reflects `off`/`on`.                                                                                                                                                                                                                                                                                                                                                                                                                            |
| Form dirty          | A write anywhere on the screen — including a nested one, a stat-target default — turns the state line to "Unsaved changes" and enables the Save control. The comparison is against the last committed state, re-baselined after every successful save, so a saved form is clean again the moment the store holds what the form shows.                                                                                                                                                                                                                                                                                                                                                        |
| Named absence       | An unrecorded value is named with its reason, never defaulted and never dashed. The vocabulary is closed and the names do not move: **schema absence** (no key exists to store it, including a key whose existence is another screen's open question); **governance hold** (the action is destructive and `AGENTS.md` §5 scopes it to the owner); **trust-model absence** (no source at all publishes the value, so there is nothing to print); **sourcing absence** (the client itself prints the value, and no source publishes an alternative form of it, so a preference over it has nothing to convert to). On this screen the case is a stat-target default nobody entered: the field is empty, and the card's own line says the build-target step starts blank.                                                                                                                                                                                                                   |
| Constrained control | A fifth *shape*, not a fifth class: the control is present and enabled-looking but cannot change, because there is exactly one legal value. Language is the case: a disabled single-option select whose hint names the constraint. A disabled control that hid the one available value would be a lie, and offering a second value would be a false choice. The write path still accepts the key, so what the screen states is what the store holds.                                                                                                                                                                                                                                                                          |
| Form error          | The refused submission keeps the user on the page; Inertia sets `form.errors`, the relevant message renders with an `id` referenced by `aria-describedby` on its control, and focus follows the refusal's kind: a field refusal focuses the first control of that key; a group refusal (`settings.character_accent` is the only key whose rejected value is not one of its own radios) keeps focus on the error summary rather than announcing a choice the Trainer never made, and the summary carries an accessible path back to the group; a whole-blob refusal names no control, so the message block below the cards is the answer.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| Export              | A streamed JSON download (`StreamedResponse`), rows written through a cursor rather than buffered whole, with `Content-Disposition: attachment`. The four top-level keys are the export's contract and `PreferenceControlsTest` pins them.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       |
| Backup              | A server-side snapshot under `storage/app/backups/`, the path returned in the same `role="status"` flash the save uses. Nothing is downloaded. A failure is unhandled on purpose: there is no second feedback channel to invent, and the app's own 500 document (`SCR-SYS-004`) is the error state the rest of this tool uses.                                                                                                                                                                                                                                                                                                                                                                                                   |
| Loading (submit)    | `:aria-busy` on the form, a "Saving" state line and a "Saving" button label; the card grid stays in the tab order and is not trapped.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |

First paint stays correct because the theme is composed server-side (D-104); the control never writes to browser storage (§6 non-goal 12).

#### Validation & Error Handling

`UpdatePreferenceRequest`: `theme` present-and-nullable, in `Preference::THEMES` (`light`/`dark`/`eva01`/`dreamers-dawn`) (the empty string is the stated follow-the-OS answer, and `ConvertEmptyStringsToNull` turns the form's empty choice into null before the rules are read); `failure_estimate` present, in `off`/`on`; `settings` present-and-nullable, carrying the structured blob whose own keys are `Preference::SETTINGS_KEYS` — `default_scenario` must be a key the matrix composes, `recommendation_aggressiveness` is one of `conservative`/`balanced`/`aggressive`, `stat_target_defaults` carries exactly the matrix's five stats between 0 and `ScenarioCaps::hardCap()`, and `language` is `en`. Any other input key, top-level or nested, is refused outright, because `validated()` would drop it silently and the screen would keep believing the preference had been stored. Follow-the-OS deletes the row rather than storing the word `system`, and a blob whose keys are all cleared deletes its row for the same reason: absence is the default, not a null to interpret.

#### Implementation References

`PreferenceController` (props: `theme`, `failureEstimate`, `settings` (the `default_scenario`, `recommendation_aggressiveness`, `stat_target_defaults` (the matrix's five stat names, each with its stored default or null), `language`, `dashboard_layout` and `dashboard_hidden_cards` keys), `scenarioOptions`, `statOrder`, `hardCap`, `exportUrl`, `backupUrl`, `wideBentoEnabled`; actions: `export`, `backup`), `UpdatePreferenceRequest`, `Preference::{KEYS, SETTINGS_KEYS, settings, putSettings}`, `App\Actions\BackupDatabase` (the snapshot both `uma:backup` and this screen's Backup action share), `App\Services\ScenarioCaps::hardCap()`, `AppServiceProvider`'s layout composer, `resources/js/pages/Preferences/Edit.vue` (the HFW card grid), `resources/js/layouts/AppLayout.vue` (flash `role="status"` + `aria-live="polite"`), and the two read-side pre-fills (`Career\ScenarioSelectController::storedDefault()`, `Career\BuildTargetController::statDefaults()`); tests `tests/Feature/PreferenceControlsTest.php` (props, the blob's round trip and refusals, the export's shape, the backup's integrity, the corpus date where it is now shown) and `tests/browser/preferences.spec.ts` (rendered copy, the clean/dirty savebar, the real-edit save flow, the card grid's reading order, 44px, 320px, reduced motion, axe).

#### Status

Implemented 2026-10-04 (§7-5). Extended 2026-10-07 (D18): four-category tablist shell, Game-version panel reading `config('scenarios.verified_at')` + the shared `app.ruleset` (null), named absences for every preference without a column. The failure-estimate *display* half stays blocked on a sourced model, which the screen states rather than hides. Extended 2026-10-08 (D18b, the owner's authorization of that slice's open question 1): Language, Default scenario, Recommendation aggressiveness and Stat-target defaults became controls stored in one `settings` row; Export and Backup became routes; Units stays `N/A` for a *sourcing* reason rather than a schema one, and Restore, Reset and Risk tolerance stay absences with their reasons named. Rebuilt 2026-10-26 (S11.1, the HFW Parity Rewrite): the tablist shell and the four category panels are replaced by the wireframe's card grid (§7-5's Purpose), the Game-version panel and the Import link left the screen with it, and the Save control now reads the form's own state (disabled while clean, "Unsaved changes" once a write lands) rather than always inviting a write.

#### Gaps

1. Recommendation aggressiveness round-trips through this screen but has no control on it: the wireframe's Target defaults card draws five stats and the default scenario, and the value is read by `TrainerAdvisor` in a later slice. The form still seeds and re-sends it, so a stored aggressiveness survives a save instead of being silently dropped.
2. `race_risk_thresholds` is not rendered at all: `ADR-0016` blocks any race-outcome prediction, and the screen does not invent a placeholder for it.
3. Restore has no route: it is a destructive action that `AGENTS.md` §5 puts behind owner approval, and the Data card carries the two actions the app can perform.
4. Export and Backup are routes (`preferences.export`, `preferences.backup`), the CLI backup sharing the same action; the Data card's helper line says which of the two is a download and which is a copy you can restore from.

---

### SCR-CAR-001 — Dashboard (Trainer Desk 2.0 landing screen)

#### Purpose

The front door of the 2.0 SPA (`ADR-0020` §1): resume the career in progress, reach the three destinations a returning Trainer wants first, see the newest Veterans, and read the state of the tool's own data. `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md` SCREEN-001; `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §4 (hierarchy), §29 (empty states), §48 (data versioning).

#### Actor / Access

Any; no auth concept applies (PRD NFR-1).

#### Route / Location

`GET /` name `home` (`DashboardController::index`). Reached by the first nav destination and by any bare loopback URL. The Blade landing page this route used to redirect to (`/training-runs`) is still reachable at its own route; the redirect is gone.

#### Layout / Content

`<Head title="Dashboard">` and the `#title` slot, then five panels in order:

1. **Active career** — trainee name (with the Japanese name in `lang="ja"`), scenario label, career position (`Senior Year · Early July`, on the client's 24-turn grid), logged turn count, Energy, and the scenario's one widget beyond the three every scenario composes (Team Rank, Grade Points, and so on), read from `config/scenarios.php` `widgets[]` by subtraction against the baseline entry. Primary action "Resume Career" links to the run.
2. **Quick actions** — New Career, Legacy Lab, Support Cards. Every destination is a live route; a destination whose slice had not landed would render as a named absence, not a dead link. New Career resolves to the wizard's step 1 (`career.scenario`), which is the click path that makes SCR-CAR-002 reachable at all.
3. **Recent Veterans** — the three newest rows from C3's `ListVeterans`, each linking to its run, plus a link to the full library.
4. **Recent builds** — a named absence. A build is the Career Plan a run holds (`build_target`, C1) and the wizard that enters one is D2–D7, so there is no build record to list.
5. **Data status** — the `GLOBAL DATA ● Current` badge with the verification date from `config('scenarios.verified_at')`, the ruleset row, and the three catalogue counts.

#### States

| State                       | Behaviour                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Empty (no active career)    | The active-career panel states what is missing, why it matters and what to do: "No active career. Start a new training run.", one sentence on what a career holds, and a "Start a new training run" action that opens the wizard's step 1. The rest of the page is unchanged, so the screen is usable on first load (Paradox of the Active User, plan §13).   |
| Empty (no Veterans)         | The Veterans panel states the absence and the path out of it (finish a run, set it to Completed, save it from the Legacy Lab) with a link to the library. `total` is `0`, never a count printed as though it were a fact about the Trainer.                                                                                                                   |
| Empty (no turn logged)      | Career position and Energy render `N/A` with a `title` naming the absence, never `0` and never Early January (D-220).                                                                                                                                                                                                                                         |
| Empty (scenario resource)   | The resource renders `N/A` with its reason on the element: no column records a scenario resource yet.                                                                                                                                                                                                                                                         |
| Loading                     | Page-level `role="status"` "Loading…" while an Inertia visit started from this screen is in flight. This page has no other user-initiated async action, so no skeleton is drawn (`docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §30, ADR-0007).                                                                                                                                                 |
| Error                       | Page-level `role="alert"` for a visit that could not complete. The `invalid` and `exception` listeners return `false`, which takes the failure out of Inertia's default modal so this screen's own alert is the single surface; both listeners are removed on unmount. A failed *read* of this page itself renders `SCR-SYS-004`.                             |

#### Validation & Error Handling

No inputs and no writes, so no Form Request and no validation. The ruleset row prints `N/A` with a `title` because `app.ruleset` is null: no source defines a Global ruleset version (`docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §48).

#### Implementation References

`app/Http/Controllers/DashboardController.php`; `resources/js/pages/Dashboard.vue`; `config/scenarios.php` `verified_at`, `widget_labels`, `baseline`; `App\Models\TrainingRun::stripValues()` / `careerYearForTurn()`; `App\Actions\ListVeterans`; shared props in `app/Http/Middleware/HandleInertiaRequests.php`. Tests: `tests/Feature/DashboardTest.php` (props), `tests/browser/dashboard.spec.ts` (rendered copy, 44px sweep, keyboard path).

#### Status

Implemented 2026-10-06 (slice D1). The empty/loading/error states above ship with the screen.

#### Gaps

Three, each stated on the screen or in the slice report rather than hidden:

1. **Recent builds** is a named absence until the Career Plan wizard lands (D2–D7). Not a bug.
2. **Legacy-goal gaps** is omitted entirely: a gap is the run's targets set against inherited stats, which is the inheritance computation `ADR-0020` §3 bans. C1 and C3 hold no honest comparison.
3. **A scenario resource value** is always `N/A` because no column records one; the run page's resource strip renders it the same way. Wiring Team Rank and Grade Points to their own readers (`latestTeamRank()`, `gradeEarned()`) is a follow-up that needs the D4 provenance badge, because `gradeEarned()` is calculated rather than entered or stored.

---

### SCR-CAR-002 — Scenario Selection (setup wizard step 1)

#### Purpose

Choose the career scenario that decides which resources the tool tracks, which systems it can show and which stat ceilings apply (`docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md` SCREEN-002; `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §13, §25, §48).

#### Actor / Access

Any; no auth concept applies (PRD NFR-1).

#### Route / Location

`GET /career/setup/scenario` name `career.scenario` and `PUT /career/setup/scenario` name `career.scenario.store` (`App\Http\Controllers\Career\ScenarioSelectController`). Reached from the Dashboard's New Career quick action and from the primary nav's New Career entry, both of which were repointed here by the 2.0 link audit, and by URL; the wizard shell is `resources/js/layouts/SetupLayout.vue`, which is this screen's and no other's until its sibling steps land.

#### Layout / Content

`SetupLayout` step 1 of 6, then one card per scenario the matrix composes, in the matrix's own order. Each card states the scenario's name, what it optimizes, its systems, its tracked resources, its turn loop, its Global availability date, its scenario ruleset date (added 2026-10-16 from the scenario-field-metadata artifact), its ruleset version, a description slot and a recommended-use slot. One `Select Scenario` action per card (`aria-pressed`), and a stored-choice line above the grid.

**Three ruleset-worded facts, three headings (R2-05, 2026-10-10; extended 2026-10-16).** The fact grid's row is headed `Ruleset version` and carries the tool-wide version, which is `N/A` because no source names one (`docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §48). The 2026-10-16 wiring added a `Scenario ruleset date` row between them: the dated instant a source pins the scenario's current numbering to — its Global launch, or the 2026-07-01 rework for URA Finale and Unity Cup — read from the entry's `ruleset_version` with the launch/rework word derived against `live_on_global`, and the event and source in the `title`. It is not `app.ruleset` and must not be routed into it. A scenario the matrix describes also carries a recorded-metadata block headed `Rule family`, whose value since 2026-10-16 is the entry's `facility_level_source` (the repository's own taxonomy for how facility level advances; no publisher uses the term, per the artifact's report) rather than the humanized `metadata.ruleset` word it printed before. Before the first fix both were headed `Ruleset`, so the Unity Cup card printed `Ruleset · N/A` above `Ruleset · Team` and read as a card contradicting itself. `ScenarioMetadataTest` pins the heading set read off the template, and `career-scenario-select.spec.ts` pins the rendered values.

**Every field is derived from `config/scenarios.php` by `ScenarioSelectController::cards()`, and the page holds no `config()` lookup and no scenario name.** Optimization focus is read off `cap_bonus` (highest-bonus stat, or a stated uniform tie), systems are the `panels` entries that are `true` labelled through `panel_labels`, tracked resources are the `widgets` beyond the baseline entry's own list labelled through `widget_labels`, and the documentation badge comes from `documented`. `CareerScenarioSelectTest` proves the claim by injecting a fifth scenario into the matrix at runtime and reading its card back, so a new scenario is one config entry and zero component edits (D-240, gate G-33).

#### States

| State                          | Behaviour                                                                                                                                                                                                                                                                                                                                                     |
| ------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Empty (no draft choice)        | The stored-choice line renders `N/A` with a `title` naming the absence, and every card's action is `aria-pressed="false"`. Nothing is pre-selected, so the screen never implies a choice nobody made.                                                                                                                                                         |
| Empty (no scenario composed)   | The grid is replaced by a statement that the matrix holds no scenario, so the screen cannot show an empty grid and call it a choice. Reachable only by deleting every entry from `config/scenarios.php`.                                                                                                                                                      |
| Absent field per card          | Ruleset version `N/A` (`app.ruleset` is null by ruling), Description `N/A` and Recommended use `N/A`, each with a `title` giving the reason — and since 2026-10-16 the recommended-use and planning-focus absences carry the scenario-field-metadata artifact's recorded search verbatim where one exists. Rule family and the scenario ruleset date are resolved for all four Global scenarios from the matrix (`facility_level_source`, `ruleset_version`), so they print values, not absences; a fifth scenario whose entry declares neither prints the named absence as before. A scenario whose flags compose no panel or widget beyond the baseline reads "No scenario system" and "None beyond the generic strip" rather than as blank rows; the scenarios whose `career_goals` flag is on (8668d9d) name `Career goals` in their systems list instead, and Our Grand Concert keeps the resource absence.                                                            |
| Loading                        | `role="status"` "Saving your choice…" while the PUT is in flight, and the clicked button reads "Saving…" while its own visit runs. A custom state is required here because the action is user-initiated (ADR-0007); there is no cold-load skeleton (Inertia renders after the props arrive).                                                                  |
| Error                          | `role="alert"` carrying the Form Request's message, referenced from the actions by `aria-describedby`, so the refusal is announced with the control that caused it. The draft is left untouched: an unknown key never reaches the session.                                                                                                                    |
| After a successful write       | The PUT redirects back to this step and the choice is read from the session, so the pressed state reflects stored data rather than client memory. Focus is restored to the same action in the visit's `onSuccess` — not on mount, because a component instance survives a client-side visit and stealing focus on cold load would be a defect (WCAG 2.4.3).   |
| Unbuilt steps                  | All six wizard steps are live now that Preflight landed (`SCR-CAR-010`, D7), so the step nav renders no named absence. `SetupLayout.vue` keeps its `to: null` branch for a step that lands ahead of its own screen. No dead link. The page carries no "nothing to continue to" note: step 2 exists, and the nav is the way forward.                           |

*Dated note 2026-10-17 (design-contract pass, plan slice 0.6): the step bar's "done" means visited, and that is an owner ruling, not an open defect. `SetupDraft::visited()`'s docblock carries the 2026-10-13 ruling verbatim ("'completed' means visited, not written to the draft - a Trainer who opens a step and leaves without saving still made the visit, and the bar should say so"), so the bar states navigation, never saved data. Two records disagree with it and both are held, not silently resolved: `SetupDraft::saved()`'s own docblock ("Only steps with actual saved data show 'done'", slice 4.1) and the `saved` disjunct in `SetupLayout.vue:60`, which is dead code because all six step pages bind `:saved` without declaring it in their own `defineProps` - filed as KI-103, OPEN, with the owner's two-option decision (make the path live and re-word the mark, or delete the path and the payload). The 2026-10-17 UX audit's P0 finding - five steps reading "done" above five "not entered" warnings at Preflight - is the visible cost of that open decision and is recorded here rather than fixed, because reversing a recorded ruling is the owner's call. Saved-data truth lives in page copy: the stored-choice line each step prints and `SCR-CAR-010`'s warnings, which is what plan slice 0.8's note records.*

*Dated note 2026-10-17 (design-contract pass, plan slice 0.11): the `to: null` row above is the unreachable-destination mechanism, and `DESIGN.md` §5's same-day amendment makes it a rule, not a local habit. An unbuilt destination renders as non-focusable text naming its absence, never as a link carrying `aria-disabled`, because `aria-disabled` announces a state and does not cancel activation, and the row would still navigate. One shipped defect rides with it and is recorded rather than fixed here: the absent-step `span` at `SetupLayout.vue:97` reads a class binding (`stepAbsent`) that the file's script block does not declare, so the row today renders without its intended step styling and raises a dev-time render warning (measured against the file on 2026-10-17; Phase 1's to close, and `KNOWN-ISSUES.md` is a held file this pass may not edit, so no register number was filed).*

*Dated note 2026-10-17 (plan slice 1.4): the facts grid is a plain container, not a list. `role="list"` sat over it while its cells are `SubCell` roots, and `SubCell`'s root is a `<dl>`, so axe `aria-required-children` fired at critical impact under WCAG 2.2 A 1.3.1. This was the third site of that shape: the Dashboard's career strip (`SCR-CAR-001`) and this wizard's ancestor list (`SCR-CAR-008`) are the two the audit named, and this one survived their fix because a settled scan never enters a collapsed `<details>` and no scan covered the route at all. Guarded by `tests/browser/career-scenario-select.spec.ts`, which reads the container's `role` as absent outright rather than merely not `list`, and by the rule-scoped axe case in `tests/browser/accessibility.spec.ts`, which now scans this step with one disclosure open.*

#### Validation & Error Handling

`App\Http\Requests\Career\StoreScenarioRequest`: `scenario` required, string, and `Rule::in` the keys of `config('scenarios.scenarios')`. A key outside the matrix is refused rather than stored, because `SetupDraft::read()` validates the stored key on the way out and a refused write is honest while a stored-then-dropped one is not. A stale key left by a later config change reads as no scenario.

#### Persistence

The choice goes to `session('career.setup')` through `App\Services\Career\SetupDraft`, **not** to a `training_runs` row. `SetupDraft`'s class docblock carries the reasoning: `RunStatus` has no draft case, and an `Active` run created here would surface as a phantom career on SCR-CAR-001 and as a phantom builder target in SCR-CAR-006. The run is created once, at Preflight (D7). Accepted costs, stated rather than hidden: two tabs share one draft (last write wins), and an expired session loses it.

#### Implementation References

`ScenarioSelectController`, `StoreScenarioRequest`, `SetupDraft`, `SetupLayout.vue`, `pages/Career/ScenarioSelect.vue`, `config/scenarios.php` (`widget_labels`, `panel_labels`, `baseline`, `verified_at`). Tests: `tests/Feature/CareerScenarioSelectTest.php` (10 cases), `tests/Feature/ScenarioMetadataTest.php` (the recorded metadata plus the card's heading set, read off the template), and `tests/browser/career-scenario-select.spec.ts` (8 cases: card count, baseline-only derivation, the two ruleset headings, badge state, the facts grid's absent `role` and its `<dl>` cells, keyboard selection with focus restore and cross-navigation survival, 44px sweep, 320px reflow with a clean console).

#### Status

Implemented 2026-10-06 (slice D2). Steps 2 to 6 of the wizard are D3, D4, the D5 and D6 wizard steps, and D7.

#### Gaps

1. **Description and recommended use are named absences.** Neither the corpus nor the matrix holds a one-line player-facing description or a recommended use for any scenario, so the card prints `N/A` with a reason. Whether `config/scenarios.php` should gain a sourced `description` per scenario is an owner question.
2. **The documentation badge is driven by a flag that currently reads true.** `our_grand_concert.documented` became `true` when commit `ab53861` recovered the 2026-10-05 primary read, so no card renders PARTIALLY DOCUMENTED today. The badge mechanism is pinned against a falsified matrix in the props test, and its positive rendering needs no component change if the owner rules the scenario only partially documented. The scenario's *baseline* state (no systems, no resources) is visible either way.
3. **Axe coverage is provided by `tests/browser/accessibility.spec.ts`.** `@axe-core/playwright` is installed and scans pages against `wcag2a`, `wcag2aa`, and `wcag21aa`; the screen's own Playwright spec retains the hand-rolled checks for target size, keyboard path, focus order, reflow and console errors.

---

### SCR-CAR-003 — Trainee Selection (setup wizard step 2)

#### Purpose

Choose the trainee a career is built on, from the fetched catalog, before the run exists (`docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md` SCREEN-003; `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §13, §17).

#### Actor / Access

Any; no auth concept applies (PRD NFR-1).

#### Route / Location

`GET /career/setup/trainee` name `career.trainee` and `PUT /career/setup/trainee` name `career.trainee.store` (`App\Http\Controllers\Career\TraineeSelectController`). Reached from `SetupLayout`'s step bar (step 2), from step 1's Continue, and by URL. The step's forward door opens SCR-CAR-004 at `GET /career/setup/trainee/{umamusume}` (`career.trainee.profile`) for the stored trainee, and the selected card's "Preview profile" action is the same page's second door. That route binds the local primary key rather than the slug, because the id this step stores is the one a later step writes to `training_runs.umamusume_id`. The PUT accepts an optional `next=target`: the profile sends it to advance to SCR-CAR-005, while a roster card click and a catalog carry keep the read-back redirect to this step.

#### Layout / Content

`SetupLayout` step 2 of 6, then a scenario line read through `SetupDraft::scenarioLabel()` (`N/A` with a `title` when no scenario has been chosen), a stored-choice line, the filter form, and one card per trainee in the catalog's own order (debut form first, then Global release date, then card id, with solo-sourced forms hidden). The head band carries Back to step 1 and the forward door: disabled with "Choose a trainee to continue." printed beside it until a trainee holds, and otherwise a link to that trainee's profile.

> **Dated note 2026-10-17 (plan slice 1.8):** the roster is scoped to rows a source document published. `TraineeSelectController` filters `whereNotNull('external_ref')->where('external_ref', '!=', '')`, so a factory or probe row the engine never wrote is no longer offered as a career start. `external_ref` is the source's own character id and the sentinel `StoreTraineeGoals` already joins on, so the filter keeps every trainee a document named and drops only rows none did. `CareerTraineeSelectTest` asserts both directions: a published row renders and a row with no ref does not.

The filter form offers four kinds of filter and one sort, every one a real column: name/slug substring search; a Surface facet over `aptitude_turf`/`aptitude_dirt`; a Distance facet over the four distance columns; a Running style facet over the four style columns (facet letters are the parser's `S A B C D E F G` domain, `GametoraCharacterParser.php:143`); a unique-skill select over the `character_cards.skills_unique` exports that survive `Skill::scopeAvailableOnGlobal()`; a sort allowlist over the same columns with a direction control; Filter and Clear filters. The facet vocabulary, the letter domain, the sort keys and the unique-skill options all arrive as props from `TraineeSearchRequest` and the controller, so the page holds no column name, no letter list and no scenario name.

Each card prints name and `name_ja` (`lang="ja"`), release status, the `size-10` `ArtworkSlot` row geometry (`reserve`, decorative `alt=""`, because the row already prints the name), the ten `AptitudeBadge` letters (letter plus band word, never colour alone), per-form `RarityChip` with the client's rarity word and a debut marker, a primary "Select Trainee" action (`aria-pressed`) and a "View Profile" link. No growth-rate figure and no scenario-suitability rank appear, because no column holds either (see Gaps).

#### States

| State                                               | Behaviour                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Empty (no draft choice)                             | The stored-choice line renders `N/A` with a `title` naming the absence, every action is `aria-pressed="false"`, and the forward door is native-disabled with its reason printed beside it. Nothing is pre-selected, so the screen never implies a choice nobody made.                                                                          |
| Empty (no row matches the filters)                  | The grid is replaced by one sentence stating that no trainee matches, with the path out of it: the roster is filled by seed data or `php artisan uma:fetch`, and Clear filters shows every row the catalog holds.                                                                                                                             |
| Empty (no aptitude published)                       | The row's grid is replaced by "Aptitude: N/A" with a `title`: the parser writes all ten columns or none, so one absent letter means the whole set is absent (D-220).                                                                                                                                                                          |
| Absent filter (growth rate, scenario suitability)   | The form does not offer them at all: no column holds either figure, and a facet for a column that does not exist would be a filter that can never narrow. Recorded in Gaps.                                                                                                                                                                   |
| Loading                                             | `role="status"` "Loading the roster…" while a filter visit is in flight, and the pressed action reads "Saving…" while its own PUT runs. A custom state is required here because the action is user-initiated (ADR-0007); there is no cold-load skeleton (Inertia renders after the props arrive).                                             |
| Error (refused filter)                              | The Form Request redirects back to the step and the message is listed per field with `role="alert"`, so the refusal is announced where it was typed. The roster stays unfiltered: a refused value never narrows the list as though it had been applied.                                                                                       |
| Error (refused write)                               | `StoreTraineeRequest` messages re-render this step; the draft is left untouched, so an unknown id never reaches the session.                                                                                                                                                                                                                  |
| After a successful write                            | The PUT redirects back to this step and the pressed state is read from the session, so it reflects stored data rather than client memory. Focus is restored to the same action in the visit's `onSuccess` (not on mount: a component instance survives a client-side visit, and stealing focus on cold load would be a defect, WCAG 2.4.3).   |
| Unbuilt steps                                       | All six wizard steps are live now that Preflight landed (`SCR-CAR-010`, D7), so the step nav renders no named absence. The Legacy wizard step landed, so step 4 is a live link.                                                                                                                                                               |

#### Validation & Error Handling

`App\Http\Requests\Career\TraineeSearchRequest`: `search` nullable string, max 255; `surface`, `distance` and `style` nullable and in the seven letters the parser writes; `skill` nullable integer existing in `skills.export_id`; `direction` in `asc`/`desc`. An empty facet value reads as "no filter chosen". An unknown `sortBy` degrades to the default (`name`) rather than refusing, the way `PageSize::clamp` degrades: the key usually arrives from a pasted URL, and the allowlist is the only path into `orderBy()`, so an off-list key never becomes SQL. An aptitude sort ranks S to G through a CASE expression rather than the alphabet, so a G trainee is not presented as the best choice in the list. `App\Http\Requests\Career\StoreTraineeRequest`: `umamusume_id` required, integer, existing in `umamusume.id`.

#### Persistence

The choice goes to `session('career.setup')` through `App\Services\Career\SetupDraft`, the same draft step 1 writes, **not** to a `training_runs` row: an `Active` run made here would surface as a phantom career on SCR-CAR-001 and as a phantom builder target in SCR-CAR-006, and the run is created once, at Preflight (D7). SCR-CAR-002's section carries the full reasoning; the accepted costs are the same (two tabs share one draft, an expired session loses it).

#### Implementation References

`TraineeSelectController`, `TraineeSearchRequest`, `StoreTraineeRequest`, `SetupDraft`, `SetupLayout.vue`, `pages/Career/TraineeSelect.vue`, `AptitudeBadge.vue`, `RarityChip.vue`, `ArtworkSlot.vue`; `App\Services\PageSize`. Tests: `tests/Feature/CareerTraineeSelectTest.php` (props, filters, sort, draft) and `tests/browser/career-trainee-select.spec.ts` (rendered copy, filters and the empty match, keyboard selection with focus restore, the 44px sweep, 320px reflow, clean console).

#### Status

Implemented 2026-10-06 (slice D3). Step 4 and beyond are the D5-wizard, D6-wizard and D7 slices.

#### Gaps

1. **Growth rate and scenario suitability are omitted, with citations.** Neither has a column: `docs/research-scratch/GOVERNANCE.md:600` defers a growth-rate column ("No column added now") and `docs/research-scratch/DESIGN-CORPUS.md:727-728` keeps the figure off a rendered surface; a suitability facet would read `config/scenarios.php`'s `scenario_links` cast list as a ranking, which is a listing, not a judgement the tool holds a source for.
2. **Rarity is a form's fact, not a trainee's.** `character_cards.rarity` is the only rarity in the schema, so the card prints it per costume form and offers no trainee-level aggregate, which would state a property the data does not carry.
3. **The unique-skill option list is built from the card rows in PHP.** `skills_unique` is a JSON column and a portable SQL distinct over it does not exist; this is one bounded read per page load on the current catalog. The upgrade path is a pivot if the catalog grows an order of magnitude.
4. **Axe coverage is provided by `tests/browser/accessibility.spec.ts`.** `@axe-core/playwright` is installed and scans pages against `wcag2a`, `wcag2aa`, and `wcag21aa`; the screen's own Playwright spec retains the hand-rolled checks for target size, keyboard path, focus order, reflow and console errors.

---

### SCR-CAR-004 — Trainee Profile (setup wizard step 2, read screen)

#### Purpose

State what the catalog holds about one trainee before the choice is committed: basic facts, her own aptitude letters, and the skills of each costume form (`docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md` SCREEN-004; `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §13, §17).

#### Actor / Access

Any; no auth concept applies (PRD NFR-1).

#### Route / Location

`GET /career/setup/trainee/{umamusume}` name `career.trainee.profile` (`App\Http\Controllers\Career\TraineeProfileController`), reached from SCR-CAR-003's forward door (the step's Continue) and from the selected card's "Preview profile" action. The parameter binds the local primary key; an unknown id is the binding's 404, which is what a stale bookmarked draft deserves. The Select action posts to the shared `career.trainee.store` PUT with `next=target`, so a successful write advances to SCR-CAR-005; a refused write returns to SCR-CAR-003, where the choice is made.

#### Layout / Content

`SetupLayout` step 2 of 6, the same step as SCR-CAR-003: opening this page marks the step visited, and the chips read the draft's visited/saved lists. The head band carries the eyebrow, a 64px mirrored `card_portrait` beside the `h1` name and `name_ja` (decorative, and an absent mirror renders nothing), the read-screen lede, "Choose a different trainee" and "Continue to build target". The body is two columns:

1. **Aptitudes** — one table with Surface, Distance and Running style columns (scoped headers), one letter per axis, the strongest of each family bold and the remaining seven on one muted line. The note keeps the aptitude-versus-stat-grade distinction.
2. **Growth row** — five stat tiles. This catalogue holds no Growth Rate figure (`stat_bonus`), so each tile states `N/A` under one visible reason; the row keeps its five cells because the client always prints five.
3. **Unique skill** — each confirmed form's unique skill through `SkillRow` (name link to the skill detail, unique marker, its own SP cost). An absent list renders `AbsenceValue` with its reason.
4. **Base stats** — five stat rows with an empty rail, each value `N/A`; one visible reason states the export's 450/425/400 starting sums for three, two and one stars and that no row holds the split.
5. **Costume forms** — one row per confirmed form: 40px artwork, the form title as the row header, rarity per form, debut marker and Global release date, and a `Selected` pill on the current form. Rarity is never aggregated to the trainee.
6. **Scenarios this trainee is linked to** — the scenarios this tool can run, read from config, as pills; the note says the list is availability, not a per-trainee link table.

There is no Basic facts card: the wireframe draws none, and the voice actor, birthday, height, sizes and version absence live on the catalog detail page instead. Growth and base stats are named absences rather than fabricated figures: the client's `+0%` is a real zero from a row this catalogue does not store.

#### States

| State                                                                 | Behaviour                                                                                                                                                                                                                                        |
| --------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Empty (no draft choice) | The Select action carries no pressed state and no "Chosen" word appears; the primary still submits the viewed trainee. Nothing implies a stored choice nobody made. |
| Empty (no profile document) | Nothing on this page reads the profile document, so the page is unchanged; the facts it once stated left with the Basic card. |
| Empty (no confirmed costume form) | The forms list is replaced by one sentence: every form for this trainee is confirmed by a single source, so no skill list can be stated until a second source confirms one. |
| Empty (no aptitude published) | The aptitude table is replaced by `AbsenceValue` with its reason, the same all-or-nothing read as the roster. |
| Empty (a skill list publishes nothing this catalog can resolve) | `N/A` with its reason when the source lists none; where the source lists ids this catalog cannot resolve, the count is stated in words instead of a short list presented as the whole (6 of the catalog's 237 awakening ids are in that state). |
| Absent (growth, base stats) | Each block keeps its cells and prints `N/A` under one visible reason; an unrecorded value is never a dash, never zero and never a default. |
| Omitted (career goals, hint skills, evolution skills, version) | No heading and no row: goals have two homes already, hints live on support cards, evolved pairs are refused by SCR-CAT-002, and version left with the Basic card. |
| Loading | The primary reads "Saving…" while its PUT is in flight (ADR-0007). The page is otherwise a read with no async action, so no skeleton is drawn. |
| Error | A refused write re-renders SCR-CAR-003 with the message, which is where the choice is made. A failed read of this page renders SCR-SYS-004. |
| After a successful write | The PUT (`next=target`) redirects to SCR-CAR-005, where the stored choice rather than this screen's client state states what is selected. |

#### Validation & Error Handling

The read takes no untrusted input beyond the route key; the only write is the shared `StoreTraineeRequest` (see SCR-CAR-003), which accepts `next=target` as the only forward destination and refuses any other value. An unknown route id is a 404 through the model binding before any query runs.

#### Persistence

The same `session('career.setup')` draft as SCR-CAR-003, through the same PUT. Nothing on this screen writes a database row.

#### Implementation References

`TraineeProfileController`, `pages/Career/TraineeProfile.vue`, `SetupLayout.vue`, `SkillRow.vue`, `RarityChip.vue`, `ArtworkSlot.vue`, `AbsenceValue.vue`; `App\Models\Skill::scopeAvailableOnGlobal()`. Tests: `tests/Feature/CareerTraineeSelectTest.php` (props, resolution counts, the two named absences, the `next=target` redirect) and `tests/browser/career-profile.spec.ts` (the two doors, the portrait, aptitudes, growth and base-stat absences, the forms table, the scenario pills, the HFW diff reports), with `career-trainee-select.spec.ts` and `wizard-flow.spec.ts` walking the roster, profile and target in order.

#### Status

Implemented 2026-10-06 (slice D3); rebuilt to the two-column HFW read screen in Phase 4 (2026-10-29); put on the wizard's path on 2026-10-31, when the roster's forward door, the profile's `next=target` write and the target's back door were wired.

#### Gaps

1. **Career goals is omitted, not stubbed.** The ladder now has two homes, the catalog detail page and the Cockpit's Trainee goals group (`ADR-0026`), and a third copy here would drift; the section stays off this screen rather than waiting for a fetch decision that has since been made.
2. **Growth rates, base stats, hint skills and evolution skills are omitted.** Growth rates (`stat_bonus`) and base stats have no column, so both are named absences with their cells kept; hint skills live only on `support_cards`; `skills_evo` is stored but SCR-CAT-002's ruling refuses to list evolved pairs.
3. **Six of the catalog's 237 awakening ids name no Global skill row** and are counted rather than resolved; closing that needs a source comparison, not a UI change.
4. **The three build-analysis figures are not rendered at all.** Slice 3.4 deleted the Build analysis section: there is no recommendation column, `support_cards` carries no `umamusume_id`, and inheritance is run-scoped.
5. **Axe coverage is provided by `tests/browser/accessibility.spec.ts`.** `@axe-core/playwright` is installed and scans pages against `wcag2a`, `wcag2aa`, and `wcag21aa`; the roster is one of its cases, while this page is covered by its own spec's target-size, keyboard and 320px checks and by the HFW diff reports rather than by an axe scan of its own.

---

### SCR-CAR-005 — Build Target (setup wizard step 3)

#### Purpose

Record what the Trainer intends to build for this career, as one object entered before the run exists (`docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md` SCREEN-005; `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §49 for the provenance states; `ADR-0020` §1, §2).

#### Actor / Access

Any; no auth concept applies (PRD NFR-1).

#### Route / Location

`GET /career/setup/target` name `career.target` and `PUT /career/setup/target` name `career.target.store` (`App\Http\Controllers\Career\BuildTargetController`). Reached from `SetupLayout`'s step bar (step 3), from SCR-CAR-004's primary, and by URL. The head band's back door returns to SCR-CAR-004 for the stored trainee (`career-target.html:63`), or to the roster before a pick. The write is validated by `App\Http\Requests\Career\StoreDraftBuildTargetRequest`, which extends the run-scoped `StoreBuildTargetRequest` so both entry points share one rule set and one `payload()` builder; the ceiling resolves against the route's run when there is one and against `SetupDraft::planningRun()` when there is not.

#### Layout / Content

`SetupLayout` step 3 of 6, heading "Your target", then the scenario line (label through `SetupDraft::scenarioLabel()`, `N/A` with a reason when none is chosen), the absence line when no target is stored, and one form with three groups plus a summary:

1. **What the career is for** — purpose, distance, surface and style. Purpose options are `BuildPurpose`'s four cases labelled through `uma.build_purpose`; the other three vocabularies are `BuildTargetPayload::DISTANCE_BANDS`, `::SURFACES` and `::STYLES`, sent from the controller so the form and the payload's own reader cannot drift. One line discloses that the design also names a fifth purpose (Competitive Build) this tool does not record.
2. **Stat targets** — five numeric inputs, one per `config('scenarios.stat_order')` entry, each with its cap printed beside it (`ScenarioCaps::forRun`, the same call the turn validator makes, `ADR-0015`) and a labelled bar showing the entered value against that cap. The bar never renders without its number beside it, and it is not a readiness verdict: whether a target is reachable in the turns left is held computation in this repository.
3. **Skill priorities** — free-text entry plus an ordered list with "Move up", "Move down" and "Remove" buttons, each at least 44px; no drag path is required (WCAG 2.5.7). One line states that a risk tolerance and per-skill marks (Required, High, Optional, Ignore) are not recorded.
4. **Summary** — one sentence assembled by the page from the entered values alone (`ProvenanceBadge` state `calculated`), with an empty field named in the sentence rather than omitted.

> _Dated amendment, 2026-10-12 (`ADR-0025`)._ The form is now four groups plus a summary: under the stat
> targets sits **Stat ceilings**, four numeric inputs (the list arrives as `capStats`, so the page still
> names no stat), each prefilled with the ceiling entered for that run and printing the scenario's
> published figure beside it, so a Trainer's reading is never mistaken for the matrix's arithmetic. An
> empty field is a clear, not a zero, and reverting to the published figure is what it means. The write
> (`StoreBuildTargetRequest`, shared with `career.target.store` through `StoreDraftBuildTargetRequest`)
> validates the four `cap_*` keys as `nullable|integer|min:1|max:<hard_cap>` through
> `App\Http\Requests\Concerns\ValidatesEnteredCaps` — the same rule set the Cockpit's identity form uses,
> which is the second surface for the same four facts — and refuses a ceiling below the highest value this
> run's `turn_entries` already hold for that stat, naming both figures. A target is then clamped against
> the ceilings entered in the same save, so stating 1325 beside a 1325 Speed target is accepted while a
> 1326 target against that ceiling is refused. Persistence: the ceilings go to
> `session('career.setup')` under their own `caps` key, not inside `build_target`
> (`BuildTargetPayload::KEYS` is still exactly six keys), and `StartCareerRequest` carries them onto the
> row Preflight creates. The paragraph above keeps its original wording.

`ProvenanceBadge.vue` is the single owner of the four provenance states from `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §49: ✓ Confirmed, ∑ Calculated, ~ Estimated, ? Unknown, each a distinct glyph and a distinct word held in one map, and no other source repeats either. The accessible name is the state word plus the caller's `title` when one was given; the glyph is `aria-hidden="true"`; and the badge sits beside the figure it labels, never in a page-level legend (Law of Proximity).

#### States

| State                                           | Behaviour                                                                                                                                                                                                                                                                                           |
| ----------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Empty (no stored target)                        | The page states that no target is recorded and every field starts empty; no stat input is pre-filled with a zero. The summary names each absence.                                                                                                                                                   |
| Empty (no scenario chosen)                      | The caps fall back to the base cap with no bonus (`ScenarioCaps::forRun(null)`'s own answer) and the scenario line renders `N/A` with a `title` saying so. Nothing lends a bonus nobody chose.                                                                                                      |
| Absent (design items the payload cannot hold)   | The fifth purpose, risk tolerance and per-skill marks are each stated in one line: `BuildTargetPayload::KEYS` is exactly six keys and `assertKeys()` refuses an unknown one, so offering them would be a stored-shape change needing owner approval.                                                |
| Loading                                         | The submit button reads "Saving…" and a `role="status"` line says "Saving your target…" while the PUT is in flight (ADR-0007: the action is user-initiated). There is no cold-load skeleton (Inertia renders after the props arrive).                                                               |
| Error                                           | Each message renders with `role="alert"` under its own control and is referenced by `aria-describedby`; on a failed submit focus moves to the first invalid control in DOM order. The refusal names the bound it enforced ("Speed must be between 0 and 1200.", D-56) and the draft is untouched.   |
| After a successful write                        | The PUT redirects back to this step with "Build target saved." and the stored state is read from the draft, so the form reflects stored data rather than client memory.                                                                                                                             |
| Unbuilt steps                                   | All six wizard steps are live (SCR-CAR-010 landed 2026-10-06), so the step nav renders no named absence; step 3 carries `aria-current="step"`.                                                                                                                                                      |

#### Validation & Error Handling

`StoreDraftBuildTargetRequest` (extends `StoreBuildTargetRequest`): `purpose` required and one of `BuildPurpose`'s four cases; `distance`, `surface` and `style` required and in `BuildTargetPayload`'s constants; `targets` required and key-restricted to the stat matrix, all five stats required by name, `min:0`, each checked in `withValidator` against `ScenarioCaps::forRun` for the draft's planned scenario with the bound named. A hand-made POST cannot store a sixth stat, an unknown purpose or a value outside the vocabularies. The form is `novalidate` by design: the `max` attribute mirrors the cap as a browser convenience only, and the server's message is the one the page renders. The server is the authority on the clamp (`ADR-0015`).

#### Persistence

The target goes to `session('career.setup')` under the `build_target` key through `App\Services\Career\SetupDraft`, **not** to a `training_runs` row: the run is created once, at Preflight (D7), and SCR-CAR-002's section carries the reasoning. `SetupDraft::write()` merges into the raw session bag, so a later step-1 or step-2 write cannot drop the target. The run-scoped write (`runs.build-target.update` → `training_runs.build_target`) is unchanged and shares the same rule set.

#### Implementation References

`BuildTargetController`, `StoreDraftBuildTargetRequest`, `StoreBuildTargetRequest`, `SetupDraft` (`planningRun()`, `buildTarget()`, `write()`), `ScenarioCaps::forRun`, `BuildTargetPayload`, `BuildPurpose`, `uma.build_purpose`, `pages/Career/BuildTarget.vue`, `components/ProvenanceBadge.vue`, `SetupLayout.vue`. Tests: `tests/Feature/CareerBuildTargetTest.php` (props, draft round trip, the ceiling clamp with its bound named, refusal of off-vocabulary values, the untouched run-scoped write, the glyph sweep) and `tests/browser/career-build-target.spec.ts` (rendered copy, the save round trip with the calculated summary, the refused stat with focus, keyboard reorder, the 44px sweep, 320px reflow with a clean console).

#### Status

Implemented 2026-10-06 (slice D4).

#### Gaps

1. **The design's fifth purpose is not recorded.** The brief names six; `BuildPurpose` holds four, and its docblock already maps one design name (General Training) onto a stored case. "Competitive Build" has no case, and adding one would widen the advisor's contract, so the page discloses the gap in one line instead. Whether the case should exist is an owner question.
2. **Risk tolerance and per-skill marks (Required, High, Optional, Ignore) are not recorded.** Both would need a new `build_target` key, and `BuildTargetPayload::assertKeys()` refuses an unknown one, so this is a stored-shape change needing owner approval. `skill_priorities` stays a flat ordered list of names.
3. **Axe coverage is provided by `tests/browser/accessibility.spec.ts`.** `@axe-core/playwright` is installed and scans pages against `wcag2a`, `wcag2aa`, and `wcag21aa`; the screen's own Playwright spec retains the hand-rolled checks for target size, keyboard path, focus order, reflow and console errors.

---

### SCR-CAR-006 — Legacy Lab (browse, run builder and compare)

In the Builder, an unlinked name remains a distinct recorded option. Not chosen clears the slot. The draft name follows assignment and Discard, including the primary Spark labels. Submitting an existing selection through the form requires the same confirmation as Save legacy.

#### Purpose

Record-only browse and compare of the Trainer's saved Legacies, and the six-node ancestry editor for one run (`ADR-0010`, `ADR-0020` §3, PRD FR-G). The number `SCR-CAR-006` is claimed by the builder here, not by the wizard: the `SetupDraft` prose and `TraineeSelectController` already read this run's builder as "the phantom builder target in SCR-CAR-006", and that is the surface this row registers.

#### Actor / Access

Any; no auth concept applies (PRD NFR-1).

#### Route / Location

`GET /legacy` (`legacy.index`), `GET /legacy/{run}` (`legacy.builder`), `PUT /legacy/{run}` (`legacy.update`), `GET /legacy/compare` (`legacy.compare`) (`App\Http\Controllers\LegacyController`). `{run}` is constrained to a number and `/legacy/compare` is declared before it, so `compare` can never read as a run id (routes `web.php:127-139`).

#### Layout / Content

Three surfaces, one record-only notice (`LegacyController::RECORD_ONLY_NOTICE`):

1. **Browse (`pages/Legacy/Index.vue`)** — the Veteran library through `ListVeterans`: a `totalCount` line, a `tag` facet that narrows, and the `filters`, `scenarios` and `trainees` props whose three search facets no query answers and so render as unstyled (plan §7 C3). An empty library states what is missing, why it matters and what to do, in the §29 voice.
2. **Builder (`pages/Legacy/Builder.vue`)** — six nodes as nested list items with `border-l` connectors; parents assigned through a labelled `<select>`, never a drag (WCAG 2.2 SC 2.5.7); ancestors and Sparks entered as names; each Spark a `SparkChip` spelling kind and star count so no fact is carried by colour alone (WCAG 1.4.1). The edit form seeds from the stored payload, including the `affinity` grade. The chance a Spark rolls is `N/A` with its reason in a `title`.
3. **Compare (`pages/Legacy/Compare.vue`)** — Initialize from returned run IDs, including linked runs outside the recent picker. Keep checked runs removable at the cap. Compare ancestry and rented slots. Refused requests announce the error on Legacy Lab. One table, a run per column and each stored property as a row header (16 rows: the eleven stored properties plus the five Spark kinds), scrollable inside a focusable labelled region at narrow widths. Nothing is scored, ranked or totalled (`ADR-0020` §3), and the caption says so in words.

#### States

| State                | Behaviour                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       |
| -------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Empty library        | The browse screen states the empty library in words and points at completing a run to fill it; the builder's parent picks have no rows and say so on step 4's twin (`SCR-CAR-008`).                                                                                                                                                                                                                                                                                                                                             |
| Unbuilt builder      | Only the Active status opens the builder (`ADR-0010` D-260 fixity); a `Completed`/`Retired` run's write 404s.                                                                                                                                                                                                                                                                                                                                                                                                                   |
| Nothing to compare   | `GET /legacy/compare` with no `runs[]` states that nothing is selected rather than rendering an empty table.                                                                                                                                                                                                                                                                                                                                                                                                                    |
| Refused facet        | A facet outside the accepted set is refused by `LegacySearchRequest` and lands back on `/legacy` (`ADR-0018`), where its message now prints beside the filter form as `role="alert"`, one line per facet. *Recorded 2026-10-08: the refusal and its redirect shipped with `ADR-0018`, but this screen had no place to print the message, so a Trainer who asked for a scenario that does not exist got the whole list back with no reason given. `SCR-VET-001`'s list already printed these three, and the row now matches it.* |
| Refused write        | `StoreLegacySelectionRequest` re-renders the builder with the message; nothing is stored.                                                                                                                                                                                                                                                                                                                                                                                                                                       |
| Stored figure absent | `N/A` with a `title` distinguishing "you did not record her rank" from "she has no rank", and the star-roll chance as a permanent named absence.                                                                                                                                                                                                                                                                                                                                                                                |

#### Validation & Error Handling

`LegacySearchRequest` for the browse query, `LegacyCompareRequest` for `runs[]`, and `StoreLegacySelectionRequest` for the write (the two parent identities must differ and neither may be the run's own trainee). Duplicates, unknown ids and off-dictionary Spark kinds and grades are refused rather than stored.

#### Persistence

`training_runs.legacy_selection` json plus the two `inheritance_parent_*` ids, written in one statement (`ADR-0010`). Ancestors, Sparks and grades live in the json; no extra columns are added. The wizard's step 4 (`SCR-CAR-008`) writes the same shape to the session draft until Preflight creates the run.

#### Implementation References

`LegacyController`, `LegacySearchRequest`, `LegacyCompareRequest`, `StoreLegacySelectionRequest`, `ListVeterans`, `AncestryGraph`, `LegacySelectionPayload`, `pages/Legacy/{Index,Builder,Compare}.vue`, `components/legacy/{AncestryNode,SparkChip}.vue`. Tests: `LegacyLabPageTest`, `LegacySelectionSchemaTest`, `tests/browser/legacy.spec.ts`.

#### Status

Implemented 2026-10-05 (slice D5, run-scoped, commit `05e9584`); row and section registered 2026-10-06 when `SCR-CAR-008`/`009`/`010` were filed.

#### Gaps

1. **No inheritance computation.** No outcome, expected stat, Affinity payout or Spark roll chance is derived (`ADR-0020` §3, PRD §6.4), and the `probability` every node carries is null by construction.
2. **The star-roll table is a sourced absence.** The odds would come from a corpus pair flagged stale (`REFERENCE` §1.5.3), so the value renders `N/A` with the reason on the element.
3. **Compare is read-only.** No score, ranking or "best" marker exists (`ADR-0020` §3), which the caption states rather than implying.

**Dated note 2026-11-20 (legacy Spark target entry).** This builder and its wizard twin `SCR-CAR-008` now offer four Spark `Category` values: `Stat`, `Aptitude`, `Skill` and `Race`. `Race` carries the fifteen distinct competition-spark names the client prints in the canonical Rice Shower tree, sourced in `config/uma.php`; the catalogue's longer names are not substituted for the client's abbreviations. The `Skill` list additionally carries `Ignited Spirit: Guts +` as a spark-only client reading beside the Global skill catalogue. The stored shape is unchanged: both families keep the target string verbatim under `kind=white`, and `Stat`/`Aptitude` remain the only boundary-checked categories. Read-back recovers `Race` before the `Skill` fallback, so an existing spark opens against the list that holds its target.

---

### SCR-CAR-007 — Support Deck Builder (run-scoped)

#### Purpose

Choose the six support cards an existing run starts with (`ADR-0014`, PRD FR-A-4). The wizard's step 5 (`SCR-CAR-009`) is the draft twin of this surface, entered before the run exists.

#### Actor / Access

Any; no auth concept applies (PRD NFR-1). A run must exist; the surface posts to `runs.deck.sync`.

#### Route / Location

`GET /training-runs/{run}/deck` (`runs.deck`) and `POST /training-runs/{run}/deck` (`runs.deck.sync`) (`App\Http\Controllers\TrainingRunController`), under `ADR-0014`.

#### Layout / Content

Six position slots, position six always labelled "Friends" whatever card it holds (`ADR-0014` correction 1); one picker at a time opened by `?deck_slot=`, narrowed by `?type=` and `?q=` server-side (a 559-row catalogue is not handed to the browser as option nodes). `DeckAnalysis` prints the counts `DeckAnalysis::build()` makes from `SupportCardEffects::atCap()` anchors, and nothing more. The ownership flag has no `deck_slots` column, so the toggle is client-side only, resets to Owned on reload, and the page says so under the deck.

#### States

| State             | Behaviour                                                                                                                               |
| ----------------- | --------------------------------------------------------------------------------------------------------------------------------------- |
| Empty deck        | Every slot prints "Not equipped" with the next action; an empty deck is legal and rendered as a named absence.                          |
| One picker open   | `?deck_slot=` names the slot being edited; closed slots post hidden inputs, and only one picker is open at a time.                      |
| Refused write     | A duplicate card, an id outside the catalogue, or a level above the card's rarity ceiling re-renders with the message ("Break the duplicate instead.", "Slot 3 cannot record Lvl 45: an R card reaches Lvl 40 at four breaks and no further."); nothing is written, and the level the slot already held stays held. *Dated note 2026-10-30 (audit AUD-20261030-001, F-03): the third refusal is new. `StoreDeckRequest::withValidator()` bounds each position's level by `CardRarity::levelAtBreak(CardRarity::MAX_BREAKS)` and names the position with `DeckSlot::positionLabel()`, the same words the slot prints; the wizard's step 5 (`SCR-CAR-009`) is the other caller of that request, and its level field reports the same ceiling as its `max`, read off the ladder the server sends rather than a number copied into the component.* |
| Ownership         | Client-side `OWNED`/`RENTED` toggles; a reload returns the slot to Owned, disclosed because the table has no column to hold the flag.   |

#### Validation & Error Handling

`DeckPickerSearchRequest` for the facet query and `StoreDeckRequest` for the write: exactly six positions, cards that exist, no duplicate, the off-dictionary flag refused, and a level no higher than the card's own rarity ceiling. The write deletes and re-inserts all six rows in one transaction, so a slot is a position.

#### Persistence

Six `deck_slots` rows per run, replaced whole on save. Each row carries its own nullable `ownership` flag (`ADR-0023`, D3): this screen posts one value per slot beside its card, and a posted row with no flag keeps what the slot already recorded rather than being erased. The Scenario Link badge is derived on read, never stored (`ADR-0014` correction 3). Preflight (`SCR-CAR-010`) writes the same six positions and their flags from the wizard's draft key. `SupportDeckBuilderTest` pins both halves: the read of a stored `RENTED` next to an unrecorded slot, and a posted deck written and read back through this screen's own props.

#### Implementation References

`TrainingRunController::{deck,syncDeck}`, `DeckPickerSearchRequest`, `StoreDeckRequest`, `DeckAnalysis`, `SupportCardEffects`, `DeckSlot`, `SupportCard`, `pages/Support/Builder.vue`, `components/support/{SupportSlot,SupportTypeMark,DeckAnalysis}.vue`. Tests: `SupportDeckBuilderTest`, `tests/browser/support-deck.spec.ts`, and the sibling-caller cases in `CareerLegacyDeckStepsTest` and `RunSaveConfirmationTest`. *Dated note 2026-10-10: this line cited `RunDeckTest`, which does not exist in `tests/`; the run-scoped write is pinned by the three named files, and `SupportDeckBuilderTest`'s own header carried the same phantom reference until this pass.*

#### Status

Implemented 2026-10-05 (slice D6, run-scoped, commit `05e9584`); row and section registered 2026-10-06 when `SCR-CAR-008`/`009`/`010` were filed.

#### Gaps

1. **No ownership column.** `deck_slots` has no flag and adding one is the owner's call (`ADR-0014`), so the run-scoped surface's toggle is client-side only and resets on reload; only the wizard keeps the flag, in the draft, until Preflight. *Withdrawn 2026-10-10 (R2-06): this is no longer a gap. `ADR-0023` (D3, `fdebcc9`, 2026-10-09) added the nullable `deck_slots.ownership` column and both writers record it, so the run screen's toggle persists and reads back after a reload. The sentence stands as what was true when the row was filed; the copy this screen printed was corrected in the same pass, and the wizard's step 5 and the Preflight contract kept the old wording until now.*
2. **No score, ranking or replacement suggestion.** `DeckAnalysis` restates the counts and nothing more (`ADR-0020` §3, PRD FR-G-4).
3. **Axe coverage is provided by `tests/browser/accessibility.spec.ts`.** `@axe-core/playwright` is installed and scans pages against `wcag2a`, `wcag2aa`, and `wcag21aa`; the screen's own Playwright spec retains the hand-rolled checks for target size, keyboard path, focus order, reflow and console errors.

---

### SCR-CAR-010 — Review and start, "Preflight" (setup wizard step 6)

**Dated note 2026-10-22 (UX audit F-05).** `Start career` carried `aria-disabled` and a click guard
rather than the native `disabled` attribute, so a control the screen forbade still activated and was
refused in the handler. `DESIGN.md` §5 (b)'s 2026-10-17 amendment rules native `disabled` or a named
absence, "never as an enabled control whose label promises what the product cannot perform". The button
is now natively `disabled` until the scenario and the trainee are both entered, and the reason it needs
them is printed beside it whether or not it is pressed. The focus-the-first-missing-row-on-refusal
behaviour retires with the enabled shape: a disabled control cannot be pressed, so there is no attempted
click to answer, and the rows that are missing are already on screen. `career-preflight.spec.ts` asserts
the DOM `disabled` flag and the absence of `aria-disabled`, which is the pair a matcher reading
`aria-disabled` as "not enabled" could not tell apart.

`GET /career/setup/preflight` name `career.preflight`, and the wizard's one write: `PUT /career/setup/preflight` name `career.preflight.store`, both in `App\Http\Controllers\Career\PreflightController`. The brief's title for the screen is "Career Contract"; the heading and the step label read "Review and start" and "Preflight" (retitled 2026-10-19, note below). Reached from `SetupLayout`'s step nav (step 6) and by URL.

The page composes the five entered steps into **one `contract` prop**: Build (trainee, scenario, your target, the six-node ancestry with its Affinity), Support deck (the six positions with the D6 analysis beside them) and Target (the five stats, the race profile, the skill priorities, and the ruleset snapshot). Nothing is re-asked (WCAG 3.3.7): every fact is read from `session('career.setup')` through `SetupDraft`, and each Edit link returns to the step that owns it.

*Dated note 2026-10-17 (design-contract pass, plan slice 0.8): this composition is the wizard's choices summary, and it is the saved-data truth channel. The step bar states navigation (slice 0.6 records the 2026-10-13 owner ruling); what the draft actually holds is stated by page copy at two levels: every entry step prints its own stored-choice line as data (`ScenarioSelect.vue:143`'s "Stored choice:" with the label or an `AbsenceValue` naming the absence), and Preflight composes the whole draft into the one `contract` prop with one warning per unentered section. The two channels are deliberately separate, so a Trainer who needs to know what is recorded reads the page, never the bar; the 2026-10-17 UX audit's P0 is exactly what a merged channel would cost, and it is why the wizard's Phase 3 work keeps the summary in copy.*

| State                           | Behavior                                                                                                                                                                                                                                                                                                              |
| ------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Entered (a step the draft holds) | One row per entered step: `✓` with `aria-hidden="true"`, the word "Entered" for a screen reader, the step's own name, a one-line summary of what the draft holds (the scenario's label, the trainee's name, `Story Clear · Turf Medium · Pace Chaser`, `Affinity … · N of two parents recorded`, `N of six positions carry a card`), and the one Edit link that returns to that step. |
| Missing (a step the draft holds nothing for) | The same row with `✗` and the word "Missing", and `Not entered` where the summary goes. Never a zero and never a blank; the Edit link is present on a missing row too, because returning to the step is the row's whole purpose. |
| The count                         | One `role="status"` line under the heading: "1 step needs attention", "N steps need attention", or "All five entered steps are recorded." It is the page's answer to "can I start", and it changes only when the draft does. |
| The two required steps            | `Start career` carries `aria-disabled="true"` while the scenario or the trainee is absent, and a sentence in the footer names which of the two is missing and why the career cannot start without it. The attribute rather than `disabled`, because a `disabled` control dispatches no click and the focus move below needs one; `disabled` is reserved for the in-flight guard. |
| Attempted start while blocked     | The press creates nothing, leaves the URL unchanged, and moves focus to the first missing row (`document.activeElement` is that row). |
| Deck analysis                     | Moved. The six positions and the D6 counts render on the deck step (`SCR-CAR-009`) and on `SCR-CAR-007`; this page counts the equipped positions in words and links back to the step that owns them. |

**Dated supersession 2026-10-22 (UX audit F-05): the two rows above that describe `aria-disabled` and the focus move are both now false, and this note is the record of what replaced them.**

- **"The two required steps" (row above).** The control no longer carries `aria-disabled="true"`; it carries the native `disabled` attribute while the scenario or the trainee is absent, and it keeps that attribute while the write is in flight. `DESIGN.md` §5 (b)'s 2026-10-17 amendment rules exactly this and names the previous shape as the defect: "a reachable action the screen forbids renders with a native disabled state or as a named absence with its reason, never as an enabled control whose label promises what the product cannot perform." The row's second sentence — "The attribute rather than `disabled`, because a `disabled` control dispatches no click and the focus move below needs one" — is withdrawn with it. The sentence naming which of the two entries is missing stays, and still prints beside the button whether or not it is pressed.
- **"Attempted start while blocked" (row above).** There is no longer an attempted press to answer, because a natively disabled control cannot be pressed by pointer, keyboard or assistive tech. The focus-the-first-missing-row behaviour retires with the enabled shape; nothing creates a run, and the URL does not move, but the "moves focus" clause does not hold and is superseded here rather than deleted.
- **Evidence.** `career-preflight.spec.ts` asserts the DOM `disabled` property and the *absence* of `aria-disabled`, on the attributes rather than through `toBeDisabled()` — which honours `aria-disabled` and therefore cannot tell the two shapes apart. Two of its cases were rewritten in the same change.
- **Open question, recorded not resolved: BQ-03.** The retired behaviour carried a WCAG 2.2 SC 3.3.1 argument — an attempted press put focus on the first field to fix. A disabled control cannot serve that. The two options for the owner are (a) accept the loss, because the reason and the missing rows are already on screen before the press, or (b) restore a non-button affordance (a link or a summary) that carries the Trainer to the missing row. (b) is a design decision with its own 44px and focus-order consequences, so it is not taken here.
| Loading                           | The submit button reads "Starting…" and is truly `disabled` while the PUT is in flight (ADR-0007: `Start career` is user-initiated). There is no cold-load skeleton.                                                                                                                                                    |
| Error (a refused write)           | A `role="alert"` block with `tabindex="-1"` names the section and focuses itself; the message is the failing step's own message plus the instruction to reopen that step. Nothing was created.                                                                                                                        |
| After a successful write          | One transaction creates the run, its six `deck_slots` rows, the `legacy_selection` json with the two `inheritance_parent_*` ids and the `build_target` json; the draft is then reset and the response redirects to `runs.cockpit` for the new run (`SCR-CAR-011`), which is where a career is read from every turn, with a `role="status"` flash reading "Career started for {name}". |

*Dated note 2026-10-08: the deck block now says what it does not record. The six positions print `· Owned`
or `· Rented` from the draft, while `StartCareerRequest::deckByPosition()` writes the position and the card
and nothing else — `deck_slots` has no column for the flag (`ADR-0014`) — so the page whose own promise is
"everything the six steps recorded" was printing the one entered fact that will never be stored. A
named-absence line under the deck count states that now, in the words step 5 already uses
(`SCR-CAR-009`). The four section headings move from `h3` to `h2` in the same pass: the page title is the
only `h1`, so the ladder skipped a level.*

*Dated note 2026-10-10 (R2-06): the sentence above was true when it was written and `fdebcc9` retired it the
next day. The flag has a column (`deck_slots.ownership`, nullable, `ADR-0023` D3), `StartCareerRequest::ownershipByPosition()`
carries it and `PreflightController::store()` writes it onto each slot row, so the deck block no longer names an
absence: it says where the flag goes and that an unclassified card stores no flag rather than `Owned`. The note is
kept as written because the `h3` to `h2` ladder it records still holds.*

*Dated note 2026-10-19 (plan slice 3.8): the page is retitled "Review and start" and rebuilt as a checklist. One row per entered step carries the state glyph, the step's name, the summary the state table below lists, and its one Edit link; the "Build", "Support deck" and "Target" detail blocks, the second row of five Edit buttons, the self-referential "Back to preflight" link and the Warnings section are deleted, and the heading's `role="status"` count replaces the warning list as the page's answer to "can I start". `Start career` (was "Start Career") is the page's only primary and carries `aria-disabled` plus a click guard rather than `disabled`, because a `disabled` control dispatches no click at all and the plan's focus-the-first-missing-row needs one; the footer prints the reason before the button is pressed. The controller still composes `contract.warnings` and `CareerPreflightTest` still pins each trigger — the list is simply not rendered here, so a later slice that wants it back has it and one that wants it gone has to delete its tests deliberately. The success flash changed from "Run created." to "Career started for {name}". The page adopted `PageHeader` and `StickyFooter`, which needed `resources/js/layouts/SetupLayout.vue` to pass a step's `#head` through to `AppLayout` and to leave `#title` empty when it does — the same either/or the shell already documents. `tests/browser/setup-shell.spec.ts`'s step-title list and `tests/browser/career-preflight.spec.ts` follow the retitle.*

#### Warnings, and the ones deliberately not shipped

Composed by the controller and pinned by `tests/Feature/CareerPreflightTest.php`, but no longer rendered on this page since the 2026-10-19 note above: a missing section (one per key, in step order); a deck with fewer than six cards (`deck_incomplete`); an ancestry slot with no parent (`legacy_slot_empty`); a target distance, surface or style whose trainee aptitude is D or lower (`aptitude_below_target`, the threshold being design-2.0 §17's own bands: S/A Strong, B/C Neutral, D/E Weak, F/G Very weak); a skill priority that none of this setup's sources names — the six deck cards' hint and event skills, the trainee's own cards' skills, and the Spark targets recorded on step 4 (`skill_priority_unsourced`, and the message says which sources were read).

**Not shipped, with the reason.** "Weak stamina plan" and "poor support synergy" would need per-training yields and synergy weights this repository does not hold (`PRD` §6.4, `ADR-0020` §3). "Missing scenario requirement" would need per-scenario requirement data; `config/scenarios.php` carries labels, widgets, panels and flags, not requirements. "Low factor probability" is held with the star-roll table (`REFERENCE` §1.5.3). A deck category with nothing in it is **not** a warning: the deck's own analysis prints that as a weakness line, and repeating it as a warning would state the same count twice.

#### Validation & Error Handling

`StartCareerRequest` composes the run's facts out of the draft in `prepareForValidation()` — the posted body is never trusted, because the session bag is the only writable copy — and `withValidator()` re-runs each step's own Form Request against its slice (`StoreDraftDeckRequest`, `StoreDraftLegacyRequest`, `StoreDraftBuildTargetRequest`, each hydrated with `createFrom()`), so a scenario removed from config, a deleted support card, a duplicate card, a parent who is the trainee herself or a Veteran whose row is gone is refused by the rule set that owns it. The payload readers (`LegacySelectionPayload::fromArray()`, `BuildTargetPayload::fromArray()`) are the second gate for an unknown key, which a rule set cannot see. A refusal reports the section, not the field: the draft is stale and the next action is the step that owns it. Only this write blocks; the composed warnings never do. A successful write redirects to the new run's Cockpit with a `role="status"` flash reading "Career started for {name}".

#### Implementation References

`PreflightController`, `StartCareerRequest`, `SetupDraft` (all six keys), `AncestryGraph::build()`/`parentNames()`, `LegacySelectionPayload`, `BuildTargetPayload`, `BuildPurpose`, `DeckAnalysis::build()`/`inputFor()`, `SupportCardEffects`, `DeckSlot::positionLabel()`, `Veteran::traineeId()`, `pages/Career/Preflight.vue`, `components/ui/PageHeader.vue`, `components/ui/StickyFooter.vue`, `components/support/DeckAnalysis.vue`, `layouts/SetupLayout.vue`. Tests: `tests/Feature/CareerPreflightTest.php` (the full contract, each warning trigger, the created run with its deck, ancestry, target and parent ids, the three refusals, the spent draft, the flash copy) and `tests/browser/career-preflight.spec.ts` (the checklist's five rows, the missing state and its Edit door, the count, the blocked start and where its press puts focus, an Edit round trip, `Start career` landing on the run, and the flash).

#### Status

Implemented 2026-10-06 (slice D7).

#### Gaps

1. **`Start career` is its own route, not a post to `runs.store`.** The plan's brief said "posting to the existing run-creation route"; `StoreTrainingRunRequest` validates the run row alone, so that endpoint would silently drop the deck, the ancestry and the target, and it runs no step's rules. The write therefore lives on `career.preflight.store` and writes through the same models (`TrainingRun::create`, `deckSlots()->create`) with every step's Form Request re-run first. Reported as a deviation.
2. **No costume card, so no starting skills.** The wizard collects no `character_card_id` and the draft has no key for one, so `TrainingRunController::prePopulateSkills()` has nothing to seed from; `runs.import` has the same shape for the same reason.
3. **Axe coverage is provided by `tests/browser/accessibility.spec.ts`.** `@axe-core/playwright` is installed and scans pages against `wcag2a`, `wcag2aa`, and `wcag21aa`; the screen's own Playwright spec retains the hand-rolled checks for target size, keyboard path, focus order, reflow and console errors.
4. **The wizard keeps its three editors; the HLF option-card simplification is declined for the wizard (Slice 10.1).** The three editors named in the brief — the per-stat target editor (`SCR-CAR-005`), the two-parent ancestry editor (`SCR-CAR-008`), and the six-slot deck editor (`SCR-CAR-009`) — remain on their wizard steps. The HLF reference's option-card pattern is a *display* idea for a scenario summary, not a wizard replacement: reducing the wizard to preset cards would remove the per-stat target, the two-parent ancestry, and the six-slot deck from the only surface that enters them, and the run screens that could receive them are not built for editing those payloads after Preflight. No option-card variant ships in the wizard. Preflight continues to compose from the draft as it does today. This ruling also closes Slice 10.2: the wizard's step 3, 4 and 5 do not take option-card presets.

---

### SCR-CAR-011 — Career Cockpit

**Dated note 2026-10-22 (UX audit F-04).** The section nav rendered an unreachable tab as
`<span role="link" aria-disabled="true" tabindex="0" :title>`. `DESIGN.md` §5 (a)'s 2026-10-17 amendment
names that as the shape not to use: `aria-disabled` announces a state without cancelling activation, and
a `title` is the hover-only channel the same amendment supersedes. The unreachable tab is now a plain
`<span>` with no role, no `tabindex` and no `title`, and its reason is printed as visible muted prose
under the tab row. `career-section-nav.spec.ts` asserts the absence of every part of the old shape, that
no link navigates on Enter, and that the reason is visible prose.

`GET /training-runs/{run}/cockpit` name `runs.cockpit`, `App\Http\Controllers\Career\CockpitController`. SCREEN-009, plan §8 D8. The screen a Trainer reads on every turn. It descends from the run's own URL, as the brief says it does, and it is **read-only except one write it does not own**: the manual correction posts to the existing `runs.turns.update` and its `StoreTurnEntryRequest` (design-2.0 §38). No new route for a turn, no new column, no migration.

Reached three ways: the redirect after `Start Career` (`SCR-CAR-010`), the Dashboard's active-career "Resume Career" action (`SCR-CAR-001`), and the career bar's own `Cockpit` door that every 2.0 career screen carries (`run_url`, `CareerLayout.vue`) — a career that has just started, or is being resumed, opens the screen it is read from every turn. The record screen keeps every route it had and stays one link away in the career bar.

#### Layout

Desktop is the brief's three columns — timeline 20%, current decision 50%, advisor 30% — with the scenario region full width beneath them (§12, design-2.0 §23). Tablet is two columns with the timeline as a horizontal strip; mobile is one column in the brief's order: header, current state, recommendation, action, scenario, timeline (§33, design-2.0 §40). The order is CSS only: no element is hidden at a breakpoint, so nothing leaves the accessibility tree and no primary decision needs a horizontal scroll.

The recommendation stays above the actions on mobile (design-2.0 §40), and the cockpit is the only screen whose action grid carries a `RECOMMENDED` marker — exactly one, and none when the advisor declines (Von Restorff, plan §13).

*Dated note 2026-10-17 (design-contract pass, plan slice 0.9): the Cockpit's heading ladder, as shipped and measured. There is one `h1`, the shell's `AppLayout` `#title` at the owner-signed Critical tier (`AppLayout.vue:351`, `text-3xl font-semibold`, the tree's single occurrence — `DESIGN.md` §2.2's 2026-10-14 amendment); the screen's sections are the `h2` layer the anchor nav walks (`Cockpit.vue:163-169`: Position, Run identity, Stats and state, Actions, Scenario, Races in this run, Advisor), and a card's block title sits at `h3` under them (the "Recommendation" block since 2026-10-08, per the dated note below). The 2026-10-12 cockpit audit's §2.1 finding (page title computed the same size as the section headers) is closed on this screen by that tier amendment, and the title half of its §2.2 density finding likewise; neither is re-opened here, and the audit's rows about the shell are settled in `DESIGN.md`. The anchor jumps land inside the sections the nav names, and the 2026-10-17 UX audit measured the screen with 106 named interactive controls, no unnamed or title-only name, and no focus stop without a visible outline (`names.log`, `kb.json`). `DESIGN.md` §12's `scroll-padding-bottom` rule keeps a focused or fragment-jumped element clear of the pinned mobile bar; the `md:sticky` step bar is the wizard's, not this screen's.*

#### Components

`layouts/CareerLayout.vue` (the career bar over `AppLayout`), `components/career/CareerHeader.vue`, `components/career/CareerStatePanel.vue`, `components/career/ActionGrid.vue`, `components/career/RecommendationCard.vue`, `components/career/AdvisorRail.vue`. Reused, not rewritten: `ResourceStrip` (the scenario's own widgets), `EnergyGauge`, `MoodPill`, `RaceCalendar`.

*Dated note 2026-10-07 (D14a): the last of those four is no longer reused here. `components/career/RunRaceStrip.vue`
takes the left column, and `RaceCalendar.vue` is unchanged and stays the run record screen's component
(`SCR-RUN-001`). Gap 2 below carries the reason and the original sentence.*

*Dated note 2026-10-10 (FD-2, phase G): `components/career/NextDecision.vue` is now the recommendation
surface on this screen, and `AdvisorRail.vue` is the rail that hosts it. `RecommendationCard.vue` is
mounted here no longer — it is unchanged and stays the Training decision screen's card (`SCR-CAR-012`).
The wire shape and the state table below move with it; the sentences above are kept as written.*

*Dated note 2026-10-08: Energy, Mood, Fans and Skill Points are now printed once, by
`CareerStatePanel.vue`, beside the five stats the advisor ranks. `CareerHeader.vue` rendered the same four
values as well, in the same components, on the same screen — a reading shown twice is a reading that can
disagree with itself, and the four are operands of the decision, not part of the run's identity. The header
keeps trainee, scenario, year, month, turn and the scenario's own resources. **No prop moved:**
`header.energy`, `header.mood`, `header.fans` and `header.skill_points` are still composed by
`CockpitController` and still asserted in `CareerCockpitTest`, and `state.meta` is still the four-row list
§13 names, so this is a render change only, and the screen's data contract is untouched.*

#### The advisor contract, and what it deliberately cannot carry

`advisor` is exactly `{ action, band, reasons, alternative, risk }` (plan §8, "Recommendation contract (D8)"). There is **no score and no numeric confidence**: both are unsourced (`ADR-0001` §3) and C2's `Advice` has no field for either. `band` is `AtOrAboveAdvisory` / `BelowAdvisory` / null, printed as a word plus a glyph so the state is never colour-only. `risk` is null in this slice: a delay or a reachability verdict is held computation (`ADR-0020` §3).

*Dated note 2026-10-10 (FD-2, phase G): that sentence describes the D8 contract and is kept as written.
`advisor` is now `{ decision, finale }`, where `decision` is the frozen six-key `NextDecision` shape
`{ priority, recommended, alternatives, why, switch_if, refusal }` and `finale` stays a sibling rather
than a seventh key. Four changes travel with it, and the absences are the design:*

- ***`band` is retired from the wire.** Energy is either recorded — as a figure or as the Trainer's own
  band word — and the engine ranks, or it is absent and the engine refuses. `TrainerAdvisor` keeps its
  band internally; the page no longer prints a band sentence, and `SCR-CAR-012` still does, which is a
  cross-screen wording divergence for the phase-G consistency pass to settle.*
- ***`risk` is retired too**, and its honest home is `alternatives[].tradeoff`: the engine's own line for
  the alternative, not a second opinion. Nothing is predicted in either place.*
- ***`reasons` becomes `why`, and every row carries a provenance state and a `title`.** Only `confirmed`
  (a declared constant or a stored reading printed as read) and `calculated` (this tool's arithmetic over
  readings) appear: `estimated` would claim the opt-in modelled figure `ADR-0001` §3 leaves unbuilt, and
  `unknown` beside an absence was retired by owner ruling 2a. Where a figure rests on a constant, the
  source and the read date print in the visible text, not only in the tooltip (ruling 5a, `ADR-0001` §2
  and §7).*
- ***Refusal is one field with two classes, printed as two copies** (design-2.0 §2):
  "Not enough information" when an input is absent, with `refusal.missing` naming it, and "No suitable
  action found" when the ranking ran and found nothing short, with `refusal.missing` empty.*

*`NextDecision` wraps `TrainerAdvisor`; the ranking rules, the deficits and every reason sentence are
still the engine's, unchanged. `resources/js/types.ts` carries the contract and
`app/Services/Advisor/NextDecision.php` produces it.*

*Dated note 2026-10-10 (FD-3, phase G): `decision` gains a seventh key, `objectives`, and a second
component, `components/career/ObjectiveRow.vue`. One query feeds both readers —
`CockpitController::obligationSlots()` is the only place this screen reads the mandatory rows of
`race_catalog_slots`, and the run race strip filters its result instead of asking again (`ADR-0015`).*

- ***A row's eight fields are the contract**: `label`, `state`, `due_turn`, `due_label`, `consequence`,
  `source`, `badge`, `title`. There is no url field, so the strip's door to the Race decision screen is the
  page's own grid href passed down, not a payload key.*
- ***Four states are reachable; `missed` is not.** `upcoming`, `current`, `completed` and `unknown` each
  compare a stored reading. A slot behind the run with no entry is the same stored fact as a slot not
  entered yet, and no source in this repository says a mandatory race becomes unattainable once its turn has
  passed — so `missed` is produced by no code path here and the rail prints it as `Due` / "due and not
  recorded" instead. G3's milestone tracker carries the same gap.*
- ***`unknown` is the undated obligation, not a missing one.** `race_catalog_slots.turn` is null for the
  post-December block, which sits outside the 24-turn grid. Ranking it would mean reading a null turn as
  zero, so the row prints `N/A` with the reason in its `title` and sorts last within its class.*
- ***A fan gate is a column, never a literal.** The threshold prints from `race_catalog_slots.fans_needed`
  as stored per slot; no 60,000 / 70,000 / 120,000 appears in a component, a controller or a config entry.
  `tests/Feature/CockpitObjectivesTest.php` proves it by writing a different value to the row and asserting
  the printed figure moves.*
- ***The badge is `calculated` on every row**, because a state is a comparison and the provenance table bars
  `confirmed` from anything the tool compared (`docs/research-scratch/PLANS-AND-BRIEFS.md` §"provenance-and-absence-contracts.md" §1). The `title` names
  both operands.*
- ***`consequence` is always null today** — no source states what changes when an obligation is missed — and
  the row renders nothing for it rather than inventing a sentence.*
- ***Priority precedence changed.** A `current` obligation now owns the one-line `priority` ahead of the
  advisor's own refusal, because the obligation is actionable whatever the ranking is missing:
  `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md`:1574-1582 puts mandatory objectives at tier 2 and build targets at tier 4. The
  refusal still ships in `refusal`, so the rail still says what it cannot rank.*
- ***Ordering is config, at the top level.** `config/scenarios.php`'s `objective_priority` decides which
  class ranks first, so a fifth scenario inherits it with no component edit (G-33). The list is this tool's
  proposal beyond tier 4 and no source weights it — recorded as an owner question in
  `docs/research-scratch/SLICE-RECORDS.md` G2 §5.3.*
- ***`grade_checkpoint` is declared and produces no row on purpose.** Trackblazer's grade ladder already
  renders from `TrackblazerGradeSection.periods` on its own panel, and duplicating those figures onto the
  rail would be a second representation of one fact.*
- ***FD-4 did not land.** The reconciliation loop needs a stored snapshot of the decision at the moment of
  the action, and the action noun is not persisted when a turn succeeds (`TrainingRunController::turnAttributes()`
  drops `choice`; only a failure event carries `choice_label`). A landed test also pins that a correction
  does **not** append (`CareerTimelineTest.php:118-123` asserts one entry after a correction). `SCR-CAR-017`
  is therefore unchanged, and `recorded_action` is absent from the contract. Owner decision, with the three
  costed shapes, in the same record at G2 §4.*

*Dated note 2026-10-10 (FD-4, phase G): the bullet above is kept as written and is now superseded on every
point. Rulings D-1a to D-1d resolved the persistence question, and FD-4 landed:*

- ***`decision` has an eighth key, `recorded_action`**, `null` for a run that has recorded no action and for
  every row written before this slice (those rows hold no forecast to quote). `NextDecision::snapshotFor()`
  writes the payload the server computed at the moment of the action, and `recorded_action.decision` reads
  that stored copy rather than recomputing one, so a card three turns on still shows what was advised then.
  A snapshot embeds no previous snapshot (`build()`'s fourth argument), which is what stops the JSON column
  growing with every turn.*
- ***`choice` is persisted.** `TrainingRunController::turnAttributes()` now whitelists it and
  `StoreTurnEntryRequest` validates it against `App\Enums\TurnChoice`, whose seven values are the literals
  this application already produces: `training-<Stat>` per entry of `config('scenarios.stat_order')`, and
  the two keys `TrainingRunController::turnChoices()` declares. No `Duel*`, `Race`, `Event` or `Shop` case
  exists, because no write path can produce one (ruling D-5 keeps the finale's duels display-only).
  A browser-posted `decision_snapshot` is ignored: the request has no rule for it, so `validated()` cannot
  carry one and the snapshot on the row is the engine's own.*
- ***The correction test pinned a shape, not a ban.** `CareerTimelineTest.php:118-123` edits a row at the
  model layer rather than through the correction write, so correction-by-append cannot reach it, and it
  ships unedited and green. What the schema guarantees is now one **original** row per turn
  (`turn_entries_run_turn_original_unique`, `WHERE corrected_from IS NULL`), and the predicate is that and
  not `superseded_by IS NULL` because a correction is inserted while the row it replaces is still current.
  Measured on a scratch database, where the `superseded_by` predicate rejected every append.*
- ***The append is storage-level only in this slice.** `runs.turns.update` still writes in place, so
  `SCR-CAR-017` continues to render one row per turn and `corrected_from` prints as absent. Switching that
  write is a read-path change across 58 turn-entry call sites in 23 files, recorded as an owner decision in
  `docs/research-scratch/SLICE-RECORDS.md` G2-FD4.*
- ***The card is `components/career/RecordedActionCard.vue`**, mounted in `NextDecision.vue`'s rail slot
  rather than as a ninth key or a separate region. It prints three states: no card when nothing is recorded,
  a greyed card with a polite `role="status"` asking for the result, and forecast beside actual closed by
  the word `Agreed` or `Different` in bold — no mark, because `CareerBuildTargetTest` keeps `✓` and `∑` inside
  `ProvenanceBadge.vue` alone. The reconciliation compares the action recorded to the action
  recommended; it never compares gains, and `expected` quotes the stored `recommended.benefit`.*

| Objective state                   | Behavior                                                                                                                                                                                                                       |
| --------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| No obligation                     | The strip renders nothing at all. A scenario whose matrix turns `race_calendar` off composes no obligations, and an empty box would claim a calendar it does not have.                                                          |
| One, ahead                        | `○ Ahead`, the label with its fan gate where the slot carries one, the turn and year the calendar states, a `Calculated` badge, and no door.                                                                                     |
| One, due and not recorded          | `◉ Due` plus a `▲` critical `AlertRow` reading "… is due and not recorded.", and the priority line above names the same obligation. This is the only state that links to the Race decision screen.                              |
| One, recorded                     | `● Met`. The entry that points at the slot is what makes it met; `placement` is never read for the state.                                                                                                                       |
| One with no turn in the source     | `○ Undated`, `N/A` with the reason as its `title`, sorted last in its class. Never ranked against a turn it does not have.                                                                                                       |
| Loading, error                    | Page-level, unchanged: `ADR-0007` reserves a custom loading state for user-initiated async actions, and a failed visit is the screen's existing `role="alert"` line.                                                             |

*Dated note 2026-10-08: the card's block title is the word **Recommendation** on an `h3`, not the brief's
"★ Best action" eyebrow (`docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md`:1321, reference only). Two reasons travel together. The
advisor's verdict is the largest deficit against the Trainer's own target (`TrainerAdvisor` rule 4), which
is not a claim that the action is best, and `ADR-0020` §2 holds that no figure may read more certain than
its provenance — so the shipped copy follows the ruling rather than the brief's wording. And the eyebrow
left the only block on the screen that states what to do next with no heading at all, which is what a
screen reader navigates by. The band keeps its own word-plus-glyph treatment; the recommendation keeps
the screen's one accented border.*

| State                                      | Behavior                                                                                                                                                                                                                                                                       |
| ------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Empty (no turn logged)                     | A `role`-less panel headed "No turn recorded yet" says what is missing (Energy, Mood, Fans, Skill Points and the five stats), why it matters (the advisor has nothing to rank), and what to do (a link labelled "Record the first turn through Training", `Cockpit.vue:583`). The grid still renders; nothing is a zero.   |
| Energy absent                              | The engine declines to rank and `decision.recommended` is null while `decision.refusal` carries the class, the reason and `missing: [Energy]`. The rail prints "Not enough information to recommend an action.", the engine's own sentence, and the missing input. No recommendation block, no marker.                     |
| Energy present, no target                  | `recommended` is null, `refusal.missing` is `[build target]`, and the refusal names the absent input rather than a deficit. No marker.                                                                                                                                                                                   |
| Energy present, target met                 | The ranking ran and found nothing short: `refusal.missing` is empty and the rail prints "No suitable action found." with the sentence that says every stat reaches its target. No marker.                                                                                                                              |
| Energy present, deficit                    | `recommended` names the largest-deficit stat (or `Rest` below the advisory line) with its door and its benefit lines — the engine's own reason plus the Energy the action leaves behind — `alternatives` carries the next option and what it costs, `why` is the provenance list, and `switch_if` the conditions that would change the answer. Exactly one grid entry carries `RECOMMENDED`. |
| Missing value in the header or the panel   | `N/A` with a `title` naming which half of the fact is missing. Never a default, never a dash (`AGENTS.md` §5, D-220).                                                                                                                                                          |
| Loading                                    | Page-level (ADR-0007): `role="status"` "Loading…" while a visit is in flight, because the only user-initiated async actions are the calendar's year tabs and the correction. No cold-load skeleton.                                                                            |
| Error (a visit failed)                     | `role="alert"`: "That screen did not load. Nothing was saved; try again." Inertia's `invalid` and `exception` are both cancelable and return `false`, so this is the single surface.                                                                                           |
| Error (a refused correction)               | A `role="alert"` block with `tabindex="-1"` inside the disclosure names the fields and focuses itself; the message is `StoreTurnEntryRequest`'s own. Nothing was written.                                                                                                      |
| After a successful correction              | The write returns to the page the form was posted from (`redirect()->back()`), so a correction made here stays here; the flash banner names the turn.                                                                                                                          |
| Toggle                                     | The HLF reference's "Cockpit \| Dashboard" tab toggle is **not built**. `SCREEN_SPEC.md:1841` forbids a tab strip that shows one section at a time, and the toggle is that pattern: activating the Dashboard tab would hide the Cockpit's three columns, and a hidden element at a breakpoint is the shape `:1841` refused. The anchor nav (Position, Run identity, Stats and state, Actions, Scenario, Races, Advisor) remains — it satisfies navigation without hiding a section. The Dashboard the toggle would have shown is `SCR-CAR-001`, reachable from the shell nav as it already is. |

*Dated note 2026-10-15 (owner ruling on the HLF Cockpit toggle; closes Slice 10.3). The toggle is not built, per the state table row above. The ruling's basis is `SCREEN_SPEC.md:1841`'s prohibition on tabs that show one section at a time — a rule that already lived in this file before the HLF reference was read. No route, prop or component changes: the Cockpit today carries the anchor nav the section already documents, and the Dashboard is reached from the shell.*

#### The race strip (D14a, 2026-10-07)

The left column is `components/career/RunRaceStrip.vue`, fed by one `raceStrip` bundle
(`CockpitController::raceStripSection()`). It answers "where am I in the run" in three bounded regions,
each a `<section>` with its own accessible name: **Recorded in this run** (this run's `race_entries`,
oldest logged turn first, unlinked rows last), **This turn** (the turn `nextTurnToPlay()` names, how many
catalogue rows fall on it, and what the run has already entered against them), and **Still to come**
(the mandatory catalogue rows strictly ahead of that turn which the run has not recorded). One race
appears in exactly one region.

Three decisions the data forced, each of which a future reader should not re-litigate:

- **This Turn counts instead of listing.** `race_catalog_slots` holds eleven rows at Senior turn 19
  (measured on `database/database.sqlite` at 410 rows, 2026-10-07: year 1 begins at turn 12, years 2 and 3
  run 1..24, the finale block carries six rows with no turn). A single "the race at this turn" would have
  to drop ten or pick one, and picking one is `SCR-CAR-013`'s job. The prop is therefore
  `{turn, year_label, offered, recorded[]}` and the option list stays on the screen that owns it.
- **No goal races.** `trainee_goals` has never been migrated (KI-34), `race_catalog_slots` has no
  trainee-bearing column, and `scenario_slots` holds `goal_race` rows for `ura_finale` alone (296 rows;
  `GROUP BY scenario_key, kind` on the dev database returns one row, measured 2026-10-07). A per-row
  `goal` flag would print a claim with no source, so the rows carry no `goal` key and the region states
  the absence once as `N/A` with its reason. `is_mandatory` is a career obligation and is labelled
  "Mandatory", never "Goal" (`79ffad5`).
- **No state column on the Ahead rows.** A recorded obligation belongs to Run and not to the list of
  things still to come, so an Ahead row is by construction unrecorded and a state column would repeat
  "Not recorded yet" on every line. `SCR-CAR-013` keeps the obligation list with states, the `is_next`
  marker and the fan-gap arithmetic.

Provenance: every figure is a stored row (the run's own entries, or the catalogue's title, tier and
mandatory flag), so no `ProvenanceBadge` glyph appears in the region. The one derived value is the count of
catalogue rows at a turn, which is a read of the set rather than an inference from it. Nothing here
predicts: no readiness band, no win figure, no percentage, no distance band derived from metres and no
condition applicability (`ADR-0016`, `ADR-0020` §3). The strip introduces no motion of its own, so reduced
motion stays the global block's, and `RunRaceStripTest` greps the component for that absence.

| State | Behavior |
| --- | --- |
| Scenario composes no `race_calendar` | One sentence says the matrix closes the calendar, and the three regions are absent rather than drawn empty. No catalogue rows are printed for such a run. |
| No race recorded | The Recorded region names the absence, why it matters, tells the Trainer to record the turn from the action grid, and links to the Cockpit. |
| No turn being decided | This Turn and Still to come both say the run has no turn to measure against, rather than listing every obligation as future. |
| Turn carries no race | "No race on this scenario's calendar falls at turn N", with the door to Race Decision. Never a race borrowed from another turn. |
| Race entered but not tied to a turn | The row prints `Turn N/A` with the untied-entry reason on the element (filed as KI-17 in the register; the shipped sentence at `RaceStripBuilder.php:63` still carries the id inside its `title`, named as an enforcement gap by §8's 2026-10-17 row, and removing it is the Phase 12 copy pass's, not a Phase 0 edit), not `0` and not a dash. |
| No mandatory race ahead | The region says so and points at Race Decision for the full obligation list. |
| Goal races | `N/A` with the goal reason composed by the server (`RaceStripBuilder`'s `absences.goal` sentence; the original `trainee_goals` blocker is filed as KI-34 in the register and is not the shipped wording), once per region. No row carries a `goal` field. |
| Race already entered | Appears under Recorded only. `career-race-strip.spec.ts` asserts the debut is absent from Still to come once entered. |

**2026-12-14 correction (SCR-CAR-011, DO07).** This supersedes the “No goal races” and “Goal races”
descriptions above. In local integration `5e5003da` (F1/F2, `RunRaceStrip.vue` blob `70eb90ed`), rows
with a non-null `goal` show `GoalMark`. The “Still to come” heading retains its `title` and uses
`aria-describedby="race-strip-ahead-goal"` to reference the visually hidden explanation. Both use
`strip.absences.goal`. When a strip notice is present, `AbsenceValue` uses `strip.notice` as its reason.

F5 adds regression assertions for the heading and its description in the local working copy of
`tests/browser/career-race-strip.spec.ts` (blob `f0c537af`). Independent review and rendered verification
remain pending under Gate #294. This source evidence does not establish publication.

**2026-12-14 update (DO07).** Local commit `41ac7f4a` records the same F5 test source (blob `f0c537af`).

`raceStrip` replaces the `calendar` prop bundle entirely rather than sitting beside it, so no unused
calendar payload crosses the wire and the Cockpit keeps no `?year=` query state. `RunRaceStripTest`
(10 cases) asserts the shapes, the region separation, the two absences, the closed-matrix case and that no
string reaching the page carries a percent sign; `tests/browser/career-race-strip.spec.ts` (6 cases)
asserts the rendered copy, the gone-catalogue, the keyboard path and focus ring, the 44px targets, the
320px and 640x512 (200-percent width) reflow with no sideways scroll, the reduced-motion probe and an axe
scan. The four §12.5 manual checks map onto it as: keyboard-only (case 4), reflow (case 5 at 320 and at
the 200-percent width), reduced motion (case 5's probe, the one that can fail), and axe in place of the
colour-only read the hand-rolled checks used to stand in for (`@axe-core/playwright` is installed, so
§4.1 item 8's "no axe dependency" no longer holds).

*Dated note 2026-10-07, after D14 landed: D14 shipped as its own page (`Career/Timeline.vue`,
`SCR-CAR-017`, `TimelineController`, with `components/career/CareerTimeline.vue` mounted only by that
page). It did not take the Cockpit's left column, so this strip is not temporary in the way the D14a brief
assumed. The column's ownership is still D14's to change, but the replacement it anticipated has already
happened elsewhere and the strip is what the Cockpit shows until someone rules otherwise.*

#### Validation & Error Handling

Every value is a stored fact, a config value, or a named absence. The one write reuses `StoreTurnEntryRequest` unchanged — no inline `$request->validate()`, no second endpoint — and `updateTurn()` scopes the turn to the routed run (`abort_unless`). The controller reads `$run->turnEntries` once (two queries for the page) and derives the latest turn from the loaded collection, so the turn log costs no N+1.

#### Gaps

1. **The action grid links to the screens that own each action today, not to D9–D12.** The brief says "otherwise they are named absences". Seven unfocusable items would fail this slice's own keyboard-path acceptance and leave the Cockpit with no way to act, so each entry links to the surface that owns the action — the run record screen (whose guided rail records a turn and whose panels record events and scenario actions), the Legacy builder for Inheritance, and the Race Decision screen (`SCR-CAR-013`) for Race — and the entry's own 2.0 screen is named in its note. No entry is a dead link. *Dated note 2026-10-07: D9 landed, so the Training entry now links to `runs.training` (`SCR-CAR-012`).* *Dated note 2026-10-07 (D10): the Race entry now links to `runs.races.decision` (`SCR-CAR-013`).* *Dated note 2026-10-07 (D12): the Inheritance entry now links to `runs.inheritance` (`SCR-CAR-015`), so four remain on the screens that own them today.* *Dated note 2026-10-07 (D11): the Event entry now links to `runs.events.decision` (`SCR-CAR-014`), so three remain on the screens that own them today, and its note now names the Event decision screen rather than an arrival.* *Dated note 2026-10-16 (Rest and Recreation): the Rest and Recreation entries now link to `runs.training` (`SCR-CAR-012`) holding the `choice` its record form writes — Rest's is `rest`, Recreation's is the public word `recreation`, which that screen normalises back to the stored `mood` literal — so one entry (Scenario action) still sits on a screen other than its own, and neither entry loops back to the Cockpit. They are turn choices recorded through the same form as the five trainings, not training cards, and their notes name that surface rather than the old absence.*
2. **The left column carries the race calendar, not the milestone timeline.** `career/CareerTimeline.vue` is D14. The column renders the scenario's race calendar (a real, reused component) and names the milestone absence in one line. *Dated correction 2026-10-07 (D14a): the first sentence stands and the second is superseded. The column now renders `RunRaceStrip.vue`, a run-scoped view of the same catalogue, because the full grid at a 20-share column is a wall of races the run has no business deciding (the interim-slice brief's problem statement, confirmed against the seed data: eleven rows at Senior turn 19). D14 still owns this column's future and may absorb the strip's contract, narrow it, or replace it with the timeline. The milestone absence is still named in one line.*
3. **The scenario region is a named absence.** The scenario panels are Phase E (E1). The region says so rather than inventing a panel. *Dated correction 2026-10-07 (E1): the first sentence is superseded and the second stands in its own terms. The region now mounts `components/scenario/ScenarioPanel.vue` (`SCR-CAR-019`), which draws the scenario, its documentation state and its widget and panel keys from the `scenario` section the controller emits. It invents no panel: what this build cannot draw renders a named fallback sentence, and what is off draws nothing.*
4. **`risk` is always null.** No source states a delay or a reachability verdict, and both are held computation.
5. **The stat bar measures the target, not the ceiling.** `StatBand` was deliberately not reused here: its bar is the scenario ceiling with the 1,200 halved-gains marker, which is the run record screen's question. Giving it a second, target-shaped meaning would change a landed component's contract for one caller.
6. **`runs.turns.update` now returns to the page the form was posted from.** It redirected to a fixed `runs.show`, which sent a Trainer who corrected a reading on the Cockpit off the screen they were reading. `TurnRowActionsTest` seeds the run screen as the referer, so its assertion is unchanged in substance.
7. **Axe coverage is in `tests/browser/career-cockpit.spec.ts`**, not `accessibility.spec.ts`: the cockpit needs a run, and the run is built by that file's own wizard walk. It uses the shared `tests/utils/accessibility.ts` builder and the same `wcag2a`/`wcag2aa`/`wcag21aa` tag set.

#### Status

Implemented 2026-10-06 (slice D8).

#### Implementation References

`CockpitController`, `TrainerAdvisor` (C2), `Advice`, `AdvisorOption`, `ScenarioCaps::forRun()`, `TrainingRun::{buildTarget,careerYearForTurn,calendarCells,nextTurnToPlay,composesPanel,scenarioKey,hasScenario}`, `RaceCatalogSlot::YEARS`, `StoreTurnEntryRequest` (the reused write), `pages/Career/Cockpit.vue`, `layouts/CareerLayout.vue`, `components/career/*`, `components/{ResourceStrip,EnergyGauge,MoodPill,RaceCalendar}.vue`. Tests: `tests/Feature/CareerCockpitTest.php` (8 cases: the empty run, the contract with Energy present and absent, the single marker across the three ranking rules, the config-driven widget list, current-over-target with the cap, the correction's route and values, a completed run) and `tests/browser/career-cockpit.spec.ts` (7 cases: the refusal copy, three breakpoints with no horizontal scroll, the keyboard path and focus ring, reduced motion, the 44px sweep, the correction then the marker, and an axe A+AA scan).

*Dated addition 2026-10-07 (D14a): the left column's references are `CockpitController::{raceStripSection,stripRow}`,
`RaceCatalogSlot::{scopeForScenario,scopeOnTurn,isAtOrBeforeTurn,YEARS,yearLabel,turnNumber,tier}`,
`RaceEntry::{tierKey,placementOrdinal}`, `RaceEntryStatus::label()` (via `HasLabel`, with the four words in
`lang/en/uma.php`'s `race_entry_status` map), `TrainingRun::{nextTurnToPlay,composesPanel,scenarioKey,hasScenario}`
and `components/career/RunRaceStrip.vue`. `calendarCells()` and `careerYearForTab()` are no longer called from
this screen (both stay on `SCR-RUN-001`), and `RaceCalendar.vue` is no longer mounted here. Tests:
`tests/Feature/RunRaceStripTest.php` (10 cases) and `tests/browser/career-race-strip.spec.ts` (6 cases).*

---

### SCR-CAR-012 — Training Decision detail

`GET /training-runs/{run}/training` name `runs.training`, `App\Http\Controllers\Career\TrainingDecisionController`. SCREEN-010, plan §8 D9. The screen a Trainer compares the five training actions on before choosing one. It is **read-only except one write it does not own**: `Train` holds the choice and the record form posts `stage=preview` to the existing `runs.turns.store` and its `StoreTurnEntryRequest`, the same route the run record screen's guided rail uses (plan §2, convention 6). No new route for a turn, no new column, no migration, no Form Request.

Reached from the Cockpit's action grid (`SCR-CAR-011`, the `training` entry) and by URL; the career bar keeps the run record screen and the Dashboard one link away, and the page carries its own link back to the Cockpit.

#### Layout

One column of five cards in `config/scenarios.php`'s `stat_order` — Speed, Stamina, Power, Guts, Wit — in a responsive grid (one column at 320px, two from `md`, three from `xl`), then the advisor line, the record form and the deck reading. No element is hidden at a breakpoint. Rest and Recreation have no 2.0 surface of their own: they are turn choices, not training options, and the brief's five cards are the five (`SCREEN-010` §Training card).

Each card is a `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §24 decision card with §35's progressive disclosure: three sourced facts and the advisor's reason line collapsed, the modifiers in an `aria-expanded` region that stays in the document with `hidden`, so the tab order is the same whether or not the card is open. Exactly one card may carry the `RECOMMENDED` marker, and none does when the advisor recommends `Rest` or declines.

#### Components

`components/career/TrainingCard.vue` (new), `pages/Career/TrainingDetail.vue` (new), `layouts/CareerLayout.vue` (D8), `components/ProvenanceBadge.vue` (D4). Reused, not rewritten: `SupportCard::typeWord()`, `SupportCard::displayName()`, `SupportCardEffects::atCap()`, `ScenarioCaps::forRun()`, `TrainerAdvisor::{advise,constants}()`, `TrainingRun::{buildTarget,nextTurnNumber,scenarioKey,hasScenario}`.

#### The held computation this screen renders as absence

A per-training stat yield and a failure probability have no source: `docs/research-scratch/PROCESS-PLANS.md` section trainer-advisor.md §1 and §5 put both out of the advisor's v1 scope and `ADR-0001` §3 records that no source publishes a curve, a table or a single probability. `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md`'s own PRODUCT DIRECTION CORRECTIONS table rules the same for this screen ("Per-training yields are **unsourced**. Render `N/A`"). Both render `N/A` with the exclusion named in the `title`, never a number, never a dash, never a default (`AGENTS.md` §5). *Amended 2026-10-16: the 2026-10-15 scenario-field-metadata artifact resolved published per-level base gains and costs (GameWith 257432, `[JP]`-sourced), so the cards now print those rows where the run's scenario and the latest turn's recorded facility level key to one — a published base row is a source's figure, not a projection of this run's yield, and a run with no recorded facility level still renders the named absence rather than a Level-1 substitute. The projected-yield exclusion above stands unchanged.*

The guarantee is structural, not visual: `CareerTrainingDetailTest` asserts every option payload's exact key set, so a field that could carry a projected figure fails the props test before it reaches a screen. `tests/browser/career-training-detail.spec.ts` asserts the rendered copy carries no `+N Stat` and no `Failure: N%`.

What the cards do state, and where each figure comes from:

| Figure                                          | Source                                                                                                                                             | Trust label                            |
| ----------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------- |
| Energy cost, `E−28 … E−17`                      | `config/advisor.php` `session_cost`, a range and kept a range (`ADR-0001` §2); since 2026-10-16 the value slot prints the scenario matrix's published per-level figure (`E−{n}`, server-tagged) when the run's scenario and the recorded facility level key to one, with the declared constant still stated beneath it because `energy_after` computes from it | `Confirmed`, with source and read date |
| Wit cost, `E−0`, and `RiskNotMeasured`          | `config/advisor.php` `wit_cost`; `ADR-0001` §3's correction on the band; no published cost displaces it, because the artifact's Wit rows state a refund, not a cost                                                                                                               | `Confirmed`                            |
| Expected gains (published base row)             | `config/scenarios.php` `training_tables` for the run's scenario, at the facility level the latest `TurnEntry` recorded, `[JP]`-tagged with the Unity Cup SP-divergence note (Caveats 2 and 3 of the 2026-10-15 wiring); absence when no level is recorded, never a Level-1 substitute | `Confirmed`                            |
| Energy after this turn                          | the entered Energy minus each end of the cost range, returned by C2                                                                                | `Calculated`                           |
| Target deficit                                  | `BuildTargetPayload` target minus the latest `TurnEntry`, returned by C2 (never recomputed in the controller)                                      | `Calculated`                           |
| Supports entered for this training              | `deck_slots` joined to `support_cards.type`, matched on `SupportCard::typeWord()`, so `intelligence` lands on Wit and the export key never renders | `Confirmed`                            |
| Support effects                                 | `SupportCardEffects::atCap()` — the stated anchor at the card's highest listed level, nothing interpolated (`D-256`)                               | `Confirmed`                            |
| Scenario cap bonus and the two energy keys      | `config/scenarios.php` for the run's own scenario key; no scenario is a named absence, not the baseline's facts                                    | `Confirmed`                            |
| Current value, target, cap                      | entered `TurnEntry`, entered target, `ScenarioCaps::forRun()` — the same call the turn validator makes (`ADR-0015`, KI-47)                         | `Confirmed`                            |
| Failure probability, bond gains                 | no source, and no column: `deck_slots` holds a card and a position, nothing else; the failure-outcome *ranges* are published and scenario-independent, and shipping them on the card is an owner decision recorded in the artifact's report                                        | `N/A`, `Unknown`                       |
| Risk words (LOW / MEDIUM / HIGH)                | no sourced rule ranks a discipline's risk; since 2026-10-16 the absence carries the artifact's own measured-negative reason verbatim per scenario (`config/scenarios.php` `risk_absence.reason`), and the only Energy line any source states is the advisory 50, which describes the turn, not the option | `N/A` with reason, except `RiskNotMeasured` on Wit |

#### States

| State                      | Behavior                                                                                                                                                                                                                                                                                                          |
| -------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Empty (no turn logged)     | A panel headed "No turn recorded yet" names what is missing (the five stats, Energy, Mood, Fans, Skill Points), why it matters (the advisor has nothing to read a deficit from and nothing to rank), and what to do (a link labelled "Record the first turn on the Cockpit", `TrainingDetail.vue:285`). The five cards still render, with `N/A` rather than zeros. |
| No build target            | The deficit is `N/A` with "No build target was entered for this stat" in the `title`, and the advisor's own absence sentence is printed in the Advisor region. No marker.                                                                                                                                         |
| Energy absent              | C2 declines; `band`, `deficit` and `energy_after` are null on every card and the refusal sentence is the advisor line. Wit still prints its sourced zero cost, because its cost does not read Energy.                                                                                                             |
| Energy present             | The Advisor region names the turn's band in the words `SCR-CAR-011` uses ("At or above the advisory line" / "Below the advisory line"), because a Trainer who arrives here by URL is making the same decision against the same sourced 50 line (SC 3.2.4). It is a word, never a colour.                          |
| Advisor recommends `Rest`  | No card carries the marker — `Rest` is not one of the five — and the Advisor region says so in words with a link to the Cockpit (`TrainingDetail.vue:305`).                                                                                                                                                                        |
| No deck recorded           | "No Support Cards are recorded for this run, so no card above can count a support" with a link to the deck step. A deck with no card of this training's type counts zero, which is a real entered answer.                                                                                                         |
| No scenario declared       | `cap_bonus` and the scenario effect lines are `N/A` with "This run declares no scenario, so no scenario effect is claimed."                                                                                                                                                                                       |
| Loading                    | Page-level (ADR-0007): `role="status"` "Loading…" while a visit is in flight. The only user-initiated async action is the preview POST; no cold-load skeleton.                                                                                                                                                    |
| Error (a visit failed)     | `role="alert"`: "That turn did not go through. Nothing was saved; try again." Inertia's `invalid` and `exception` are both cancelable and return `false`, so this is the single surface.                                                                                                                          |
| Error (a refused preview)  | A `role="alert"` block with `tabindex="-1"` lists `StoreTurnEntryRequest`'s own messages, focuses itself, and each message is linked to its input by `aria-describedby`. Nothing was written.                                                                                                                     |
| After a successful preview | The existing `storeTurn()` redirect: `runs.show` with the input held, where the preview renders and the confirm is gated by `previewed`. This screen never writes a turn row itself.                                                                                                                              |

#### Validation & Error Handling

Trainer input goes through `StoreTurnEntryRequest`, unchanged and not duplicated: `turn`, the five stat totals (each bounded by `ScenarioCaps::forRun()`), `sp`, `energy` 0..100, `mood` the five client tiers, `fans`, `stage`, `choice`, `outcome` and `penalty_kind` when the outcome is a failure. The five totals are required and start empty; the last logged readings travel as `placeholder` only, because an input arriving pre-filled would assert the stat did not change (D-220) — the same rule the run screen's rail states. The `max` attribute mirrors the cap as a convenience; the write is refused server-side when a number is above it. No inline `$request->validate()`, no business logic in the controller beyond assembling props: every figure comes from C2, `ScenarioCaps`, `SupportCardEffects` or the row the Trainer entered.

#### Gaps

1. **`Train` does not fire the write on its own.** The brief says "Train posts through the existing guided-turn write", and it does — but the request requires five absolute stat totals and a declared outcome, which only the client can supply. A press that posted immediately would either fabricate them or return a refusal on every press, so `Train` holds the choice, moves focus to the record form, and the form's `Preview this turn` button posts. The write, the route and the Form Request are the existing ones.
2. **The preview and the confirm live on the run record screen.** `storeTurn()` redirects a preview to `runs.show`, whose rail renders the deltas and gates the confirm behind `previewed`. Rendering a second preview here would duplicate a landed, tested screen; a Trainer who starts a turn here finishes it there. Whether `storeTurn()` should honour an `intended` target so the loop closes on one screen is an owner question. *Ruled 2026-10-07: no. `StoreTurnEntryRequest` requires five absolute totals plus an outcome, and a single-screen flow has no source for either, so "hold the choice, focus the record form" is the shape until a Trainer-entered preview column exists. Do not build a second preview renderer.* *Dated note 2026-10-16 (Rest and Recreation): the hand-off this item describes was retired by F2 (plan §9.6, owner ruling on group R-2) — `runs.show` 302s to the Cockpit and this screen's own record form writes the row — so what this item calls a preview is now a direct record, and Rest and Recreation are recorded through that same form. The write prop carries them as `extra_choices`; they render as two turn-choice buttons beside the five cards and never as cards of their own, which is the sentence above's ruling, not an exception to it. The five stat totals stay required and start empty for those two exactly as for the five, with the prior turn's readings carried as placeholders only (D-220).*
3. **`facility_level_source` is not rendered.** The scenario matrix states how a facility level is measured, but no column stores a facility level and the config word has no client-vocabulary map, so a card cannot say which level a training is at. The `SCENARIO_EFFECTS` map in the controller names the two keys that do bear on this decision. *Amended 2026-10-16: the wizard's card now renders the word itself as the `Rule family` row (the repository's taxonomy, per the 2026-10-15 artifact's report), and the Training Decision cards key the published per-level tables to the facility level a turn records — the half that stays true here is that no card can say which level a training is AT without a recorded reading, which is why an unrecorded level renders the absence.*
4. **Bond is absent at the data layer, not only on this screen.** `turn_events.bond_delta` holds a past turn's observed delta; nothing holds a bond for a deck slot, so "bond gains" has no entered state to show. Reporting one turn's delta on a card about the next turn would be the wrong object.
5. **The `N/A` reasons are `title` tooltips**, following the landed pattern (`CareerStatePanel.vue`, `SCR-CAR-011`). They are dismissable and persistent (SC 1.4.13) but a touch-only reader cannot hover them; making the exclusion body copy instead is a `DESIGN.md` §33 decision this slice did not widen to.
6. **The wizard walk is duplicated across browser specs.** `tests/browser/career-training-detail.spec.ts` carries its own copy of the five-step fixture because no browser spec in this tree shares one and `tests/utils/` holds only the axe builder. A third copy is the point to extract it.
7. **The record form re-types the rail's field list.** `GuidedStep.vue` is a scenario rail (step progress, shop and Team Race panels), not a field set, so it is not reusable here; its slot in `pages/Runs/Show.vue` is inline markup. The field names, bounds and the `no logged turn` placeholder fallback are matched to it so the two surfaces of one write cannot read differently. Extracting a shared turn-fields component is the fix, and it touches a landed page and its browser spec, so it is not this slice's change. *Ruled 2026-10-07: yes, but as its own slice after D11 — extract once and align the placeholder fallback across all three copies; do not fold a refactor into a feature diff.*
8. **`RiskNotMeasured` prints as the engine's token.** `ADR-0001` §3's prose is "Risk not measured" and displayed vocabulary normally lives in `lang/en/uma.php`; the plan's D8/D9 rows and `TrainerAdvisor::RISK_NOT_MEASURED` use the token, and the two words are the same claim. Renaming it is a copy ruling for the owner, not a silent change by this slice. *Ruled 2026-10-07: the prose form wins. One-line polish when `TrainingCard.vue` is next touched, not its own slice; the displayed phrase belongs in `lang/en/uma.php` rather than a bare enum token.*
9. **No field can carry an observed failure percentage.** `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §3's per-training row permits a figure the Trainer reads off the client and enters, "record-as-observed with Confirmed provenance"; this screen's payload has no such field, because the same slice's brief holds the failure number. The recording path stays the run screen's turn form, which stores what is typed and prints the delta against the stored row. *Confirmed 2026-10-07: the payload stays as-is; the §3 row is permissive ("may"), no column carries the field, and adding one is a schema change needing an ADR.*
10. **`routes/web.php` labels two peer-built screens `SCR-CAR-013`.** The Race Decision block and the Inheritance Event block both cite `SCR-CAR-013` in their route comments; `SCREEN_SPEC.md` §2 is the authority and holds `SCR-CAR-013` for Race Decision alone, with D9 at `SCR-CAR-012` and Inheritance Event unregistered in that table as of this date. The typo sits inside peer sessions' uncommitted hunks, so it is flagged here rather than edited (shared-worktree rule, owner instruction 2026-10-07: fix only if the comment can be changed without touching their hunks).
11. **The Performance observation pair is deliberately absent here.** *Ruled 2026-10-09 (Grand Concert Slice 7).* `SCR-RUN-003`'s rail gained the pair on Slice 6 because the rail is where a turn is committed; this screen posts `stage=preview` and nothing else, `storeTurn()` writes no row for a preview, and the screen's own copy says so — "The preview renders on the run record screen, which is where the turn is confirmed… Nothing is written until you confirm it there." Sharing `runs.turns.store` is therefore not equivalence, and the same reasoning already excluded an observed failure percentage from this payload (gap 9, ruled 2026-10-07) and kept the field list duplicated rather than refactored (gap 7, ruled 2026-10-07). The capability is not lost by the omission: a preview posts the validated input onward, so a pair entered on the record screen survives the round trip, and `storeTurn()`'s flash carries it back for correction when a refused type comes from this side. `tests/Feature/TrainingDetailPerformanceBoundaryTest.php` pins all of that — that a preview writes nothing, that the pair arrives intact on the committing screen, that a refused value is echoed rather than dropped, and that this component still holds no `performance[type]` / `performance[delta]` vocabulary of its own. **If that hand-off ever stops carrying the pair, the exclusion here stops being defensible and this item must be reopened.**

#### Status

Implemented 2026-10-07 (slice D9).

#### Implementation References

`Career\TrainingDecisionController`, `Career\CockpitController` (the `training` entry now links here), `TrainerAdvisor` (C2), `Advice`, `AdvisorOption`, `ScenarioCaps::forRun()`, `SupportCardEffects::{dictionary,atCap}`, `SupportCard::{typeWord,displayName}`, `BuildTargetPayload`, `StoreTurnEntryRequest` and `TrainingRunController::storeTurn()` (the reused write), `MoodTier`, `config/advisor.php`, `config/scenarios.php`, `pages/Career/TrainingDetail.vue`, `components/career/TrainingCard.vue`, `layouts/CareerLayout.vue`, `components/ProvenanceBadge.vue`. Tests: `tests/Feature/CareerTrainingDetailTest.php` (10 cases: the five cards in matrix order with the config cost, the exact option key set and the absent yield fields, the deficit and `RiskNotMeasured` and the energy-after range, one marker then none for `Rest` then none for a decline, the deck match by client word, the no-deck state, the scenario keys and the no-scenario absence, the preview round trip through `runs.turns.store` into the rail, the refusal naming the empty fields, and every run status) and `tests/browser/career-training-detail.spec.ts` (6 cases: rendered copy with no projected number, the `N/A` titles, the disclosure by keyboard with a stable focus order, the cockpit entry point and the record round trip, 320px reflow with reduced motion, and the 44px sweep with an axe A+AA scan).

---

### SCR-CAR-013 — Race Decision

`GET /training-runs/{run}/races` name `runs.races.decision`, `App\Http\Controllers\Career\RaceDecisionController`. SCREEN-011, plan §8 D10. Whether and where to race, at the turn being decided. It descends from the run's own URL the way the Cockpit does, and it is **read-only except one write it does not own**: the drawer's `Enter Race` posts to the existing `runs.races.store` and its `StoreRaceEntryRequest`, so no second race-write route exists.

Reached from the Cockpit's action grid, whose Race entry opens it (`SCR-CAR-011`), and by URL.

#### Layout / Structure

`CareerLayout` → the turn being decided → the mandatory-race region (Level 1) → the readiness absence → the race list, one `components/career/RaceCard.vue` per race, or the empty-state sentence. Each card carries the race's headline (title, tier, mandatory/special marker, year and turn), the catalogue's fan gate and maiden rule, whatever the run has already recorded for the slot, and the brief's ten-field fact list. A `Details and actions` button opens a drawer holding the same facts, the readiness row, and the two actions.

#### The brief's ten fields, and the four that have no column

| Field | Source |
| --- | --- |
| Race name | `race_catalog_slots.title` |
| Grade | `race_catalog_slots.tier`, set on all 410 seeded rows |
| Distance | `race_catalog_slots.distance`, printed by `distanceLabel()` |
| Distance band | `race_catalog_slots.distance_band` (402 of 410), printed with the 1400 m conflict note: the export and Game8 disagree at that line, so no band is derived from a metre count |
| Surface | `race_catalog_slots.surface` |
| Fan gate | `race_catalog_slots.fans_needed`, rendered on the card rather than in the fact list, because it is a quantity to work toward |
| Running style | **`N/A`.** A running style is the trainee's aptitude, not a property of the race, and no column holds a per-race one |
| Fan gain | **`N/A`.** The row carries a payout *curve id*; no payout table for those curves is stored |
| Reward | **`N/A`.** No column holds a race reward |
| Skill Points | **`N/A`.** No column holds a skill-point payout; the Trainer records what the client paid, on the run screen |
| Scenario reward | **`N/A`.** No column holds one, and the scenario panels are Phase E |
| Estimated win probability | **`N/A`.** Held on `ADR-0016` |

#### The held figure

`readiness` is `{label: 'N/A', title: …}` and the `title` names the blocker: race prediction is blocked on the requirement data `ADR-0016` measures, that decision is an open question rather than a permission, and `PRD.md` §6.11 stands unamended. The brief's risk indicator and its `< 10` / `10-30` / `> 30` thresholds are percentages and are **not built**: the rendered surface carries no percent sign at all, and `CareerRaceDecisionTest` asserts that of both Vue files and of every prop that could print one.

The screen-spec's correction row asks for Excellent/Good/Borderline/Poor readiness bands instead of a percentage. A band is a category about preparation, and a percentage is a prediction of outcome, so the two are not the same claim; whether this tool may print a descriptive band (no number, no threshold, no outcome claim) is a ruling the owner owes, not something `ADR-0016` has decided. The row renders `N/A` pending that ruling, and the plan's D10 row and the correction row disagree, which is recorded here rather than resolved silently. **What changed 2026-10-07:** this paragraph first said a band "is a prediction of the same shape and is equally held". The owner ruled that reasoning wrong, and the screen is unchanged by the correction: it prints `N/A` either way.

#### Mandatory races

Read from `race_catalog_slots.is_mandatory` (7 of 410 rows: the Junior Make Debut, the qualifier, the semifinal and the four scenario finals), in calendar order, each with what the run has recorded for it. Read from the catalogue rather than from the run's entries, because an obligation not yet reached has no entry and is exactly what the region exists to show.

**A mandatory race is a career obligation, not a Goal.** `79ffad5` withdrew `is_mandatory` as the Goal pennant's input, because the client's red banner means this character's objective and the Goal sets differ per trainee (`docs/scenarios/09-global-race-calendar.md`). The region therefore says "Mandatory", never "Goal", and the Level 1 treatment is a glyph plus the word, never colour alone.

#### States

| State | Behavior |
| --- | --- |
| Empty (no scenario) | The sentence names the missing scenario, why it matters (no calendar, so nothing to decide between) and what to do (choose one on the run screen). |
| Empty (no turn logged) | The sentence says no turn has been logged, so there is no turn to decide about, and points at the run screen for the first turn. |
| Empty (every turn played) | A different sentence: the career is finished, so there is no next race, and the run record screen has the history. |
| Empty (no race at this turn) | A fourth sentence, scoped to the turn, pointing at the run screen's calendar for which turns carry a race. Never merged with the others, because the four mean different things. |
| Loading | Page-level (ADR-0007): `role="status"` "Loading…" while a visit is in flight. The drawer's `Enter Race` carries its own "Entering…" label, because that write is user-initiated. |
| Error (a visit failed) | `role="alert"`: "That screen did not load. Nothing was saved; try again." Inertia's `invalid` and `exception` are both cancelable and return `false`, so this is the single surface. |
| Error (a refused write) | A `role="alert"` inside the drawer printing the first message `StoreRaceEntryRequest` returned. Nothing was written. |
| After a successful write | `storeRace()` returns to the page the form was posted from, so entering a race from here stays here; the flash banner names it. |

#### Gaps

1. **`Skip for now` records nothing.** The brief says "Skip returns without recording", so it is a link back to the run screen. `ADR-0003` stores a declined race as a row with status `Skipped` and the run screen's race panel offers that status, so the fact stays recordable; what this screen does not do is write it. Reported as a deviation from `ADR-0003`'s grain, for the owner. **The affordance is deferral, not refusal, and the label says so:** "Skip for now" leaves the turn undecided, so it owes no row. Were it ever relabelled "Decline this race" it would be a refusal, and `ADR-0003` would owe a `Skipped` row for it. The run panel's `Skipped` status is that refusal path and is not contradicted by this screen, which never offers it.
2. **The drawer is a native modal `<dialog>`, not a side drawer.** `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §32 lists race details as drawer content. `showModal()` is the one place the platform already provides a focus trap and Escape-to-close, which is what this slice is accepted on, so the mechanism is a dialog styled as a right-hand panel. What the component adds is the focus return to the button that opened it.
3. **Only the turn link is offered as an optional field.** A finish, a fan gain and a placement are outcomes rather than decisions and are recorded on the run screen's race panel, which is where the run's history is kept.
4. **`is_special_race` renders as a marker but is not a deadline.** Eight rows carry it; the region lists only `is_mandatory`, and a special race is marked on its own card.
5. **Axe coverage is in `tests/browser/career-race-decision.spec.ts`** through the shared `tests/utils/accessibility.ts` builder, which scopes every scan to `#app` (KI-63).

#### Implementation References

`RaceDecisionController`, `RaceCatalogSlot` (`is_mandatory`, `hasFanGate`, `hasMaidenGate`, `distanceLabel`, `yearLabel`, `turnNumber`, `scopeForScenario`, `scopeOnTurn`), `RaceEntry` (`placementOrdinal`, `MAX_CIRCLES`), `RaceEntryStatus`, `TrainingRun::{nextTurnToPlay,hasScenario,scenarioKey}`, `StoreRaceEntryRequest` (the reused write), `pages/Career/RaceDecision.vue`, `components/career/RaceCard.vue`, `layouts/CareerLayout.vue`. Tests: `tests/Feature/CareerRaceDecisionTest.php` (the races at the turn, the ten facts present and absent, the readiness refusal, the mandatory list with its marker and cleared state, a slot already recorded, the four empty states, and the no-percentage assertion) and `tests/browser/career-race-decision.spec.ts`.

#### Status

Implemented 2026-10-07 (slice D10).

---

### SCR-CAR-014 — Event Decision

`GET /training-runs/{run}/events` name `runs.events.decision`, and `POST /training-runs/{run}/events` name `runs.events.store`, `App\Http\Controllers\Career\EventDecisionController`. SCREEN-012, plan §8 D11. Record-only: an event choice and its observed outcome go to the existing TurnEvent mechanism (`ADR-0003`), the same write grain the run screen's panels use, with one new Form Request (`StoreTurnEventRequest`) rather than an inline validation. No new column, no migration, no event catalog table.

Reached from the Cockpit's action grid, whose Event entry opens it (`SCR-CAR-011`), and by URL.

#### Layout / Structure

`CareerLayout` → the advisor refusal → the current career state → the known outcomes → the recorded history (one `components/career/EventCard.vue` per row) → the record form, or the named absence when the run has no turns. The state section prints the five stats against their targets and the `ScenarioCaps::forRun()` ceiling plus Energy, Mood, Fans and Skill Points, in the same shape the Cockpit prints them.

#### Known outcomes are derived, not looked up

There is no event catalog in the schema, so "known outcomes" are grouped from **this run's own recorded TurnEvents** by (event type, event name), first occurrence oldest first, each choice carrying its recorded outcome text or the incomplete flag. A choice whose row carries neither an `origin_note` nor non-empty `deltas` renders the glyph-and-word warning "⚠ Event outcome incomplete — choose manually" with the reason in its `title`. Failure and Inheritance rows are excluded from both the history and the groups; those screens own them.

The source picker offers the four enum cases a choice event can carry — Character, Support Card, Group, Scenario. The brief's "Random" source has no `TurnEventType` case, so it is an **absence, not an invented enum**: the write rejects it (`StoreTurnEventRequest` inlines `Rule::in` over the four), and this is recorded here rather than resolved by widening the enum.

#### The advisor refuses

`TrainerAdvisor` ranks training actions only and holds no event advice, so `advisor` ships `{ recommendation: null, band: null, reasons: [the refusal line], alternative: null, risk: null }`. The page prints "No recommendation available" with a `title` naming the blocker and the reason line beneath. Nothing is recommended, no option is preselected, and the Trainer's choice is the default path rather than an override. The known-choice radio group appears only when the event name and source being recorded match a recorded group; it starts unchecked and fills the choice fields when one is selected with the keyboard or pointer.

#### States

| State | Behavior |
| --- | --- |
| Empty (no recorded choices) | The `empty` sentence: no event choices recorded yet, use the record form below, each entry becomes a known outcome next time. History renders the sentence, not a blank list. |
| Empty (no turns logged) | The record form is replaced by the named absence: no turns logged yet, record a turn first. No disabled or empty form is offered. |
| Loading | Page-level (ADR-0007): `role="status"` "Loading…" while a visit is in flight; the record form's button carries its own "Recording…" label. |
| Error (a visit failed) | `role="alert"`: "That screen did not load. Nothing was saved; try again." Inertia's `invalid` and `exception` are both cancelable and return `false`, so this is the single surface. |
| Error (a refused write) | A `role="alert"` with `tabindex="-1"` inside the form lists `StoreTurnEventRequest`'s messages and focuses itself. Nothing was written. |
| After a successful write | Redirects to the same screen with the flash banner "Event choice recorded."; the per-choice fields clear, the source and event name stay put so the new choice reappears in the picker, and nothing is left selected. |
| Unrecorded state figures | `N/A` with a `title` naming the absence (no turn yet, no target recorded). Never a default, never a dash. |

#### Gaps

1. **No score, confidence, total or probability reaches this screen.** A choice's worth is a claim about outcome; the screen records what was chosen and what it gave, and `CareerEventDecisionTest` asserts the absence structurally in every prop.
2. **The new write route and Form Request are a deviation from plan §8 D11's reuse shape.** D11 asked for reuse of the existing write grain; TurnEvent is the grain, but no existing endpoint accepts a choice event outside inheritance's payload, so one route plus one Form Request was the smallest correct write. The Floor's ban on inline `$request->validate()` made a controller-level validation impossible, and D12's inline validation is noted as the contrast in the hand-off.
3. **Known outcomes are per-run, not global.** A second run that has seen the same event shows nothing until it records it. A cross-run corpus is a data-engineering question (provenance, matching) and belongs to a later slice, not to this screen's read path.
4. **Axe coverage is in `tests/browser/career-event-decision.spec.ts`** through the shared `tests/utils/accessibility.ts` builder (KI-63).

#### Implementation References

`EventDecisionController`, `StoreTurnEventRequest`, `TurnEventType` (the four choice cases), `TurnEvent`, `ScenarioCaps::forRun()`, `TrainingRun::{hasScenario,scenarioKey,buildTarget}`, `CockpitController` (the grid's Event entry), `pages/Career/EventDecision.vue`, `components/career/EventCard.vue`, `layouts/CareerLayout.vue`. Tests: `tests/Feature/CareerEventDecisionTest.php` (9 cases: the props contract, the grouping with per-choice flags, the incomplete flag, the Failure/Inheritance exclusion, the store, the unknown source rejection, the required fields, the held-computation absence, and the no-turn state) and `tests/browser/career-event-decision.spec.ts` (6 cases: the refusal with N/A titles, the keyboard record then the radio picker, the incomplete warning, the 44px sweep, an axe A+AA scan, and the no-turn absence).

#### Status

Implemented 2026-10-07 (slice D11).

---

### SCR-CAR-015 — Inheritance Event

`GET /training-runs/{run}/inheritance` name `runs.inheritance`, and `POST /training-runs/{run}/inheritance` name `runs.inheritance.store`, `App\Http\Controllers\Career\InheritanceEventController`. SCREEN-013, plan §8 D12. Record-only inheritance tracking: the predicted section shows sourced probabilities and star-roll odds, the observed section records what the Trainer entered via the existing TurnEvent mechanism. No inheritance computation is performed (ADR-0020 §3).

Reached from the Cockpit's action grid, whose Inheritance entry opens it (`SCR-CAR-015`), and by URL.

#### Layout / Structure

`CareerLayout` → `<Head title>` → `#title` slot → milestone timeline (three fixed inheritance events: Career Start at turn 1, Classic Early April at turn 31, Senior Early April at turn 55; glyphs: ● completed, ◉ current, ○ upcoming, × missed) → **Predicted** region (Estimated badge): parent and grandparent Sparks from `legacy_selection`, spark counts by kind, sourced star-roll odds table (UMAMUSUME_REFERENCE.md §1.5.3), "expected inheritance" rendered as `N/A` with `title` citing ADR-0020 §3 → **Observed** region (Confirmed badge): recorded Inheritance-type TurnEvents listed by turn with source, choice, deltas and origin note, write form to record a new observed event.

The page follows the established career screen pattern: `CareerLayout`, `<Head title>`, `#title` slot, `router.get` with `preserveState`/`preserveScroll` for async visits, and the observed form posts to `runs.inheritance.store` via `useForm` with `@submit.prevent`.

#### Data Displayed

- Milestone timeline: three fixed events derived from the run's turn count (turn 1, 31, 55 per REFERENCE §1.5.1), each with a status glyph and tooltip.
- Predicted section: parent/grandparent Sparks from `legacy_selection` payload, grouped by kind (Blue/Pink/Green/White/Scenario) with counts, the sourced star-roll odds table (stat range → ★/★★/★★★ probabilities as Estimated).
- "Expected inheritance" field: always `N/A` with `title` "Not computed. Inheritance outcome computation is banned by ADR-0020 §3."
- Observed section: list of TurnEvent records with `event_type = Inheritance`, each showing turn, source name, choice label, deltas, origin note. Provenance badge: "Confirmed — entered by the Trainer" or "No inheritance events recorded yet."
- Write form: turn select (populated from logged turns), source name select (Inspiration Event, Classic April, Senior April, Golden Event, Other), choice label (optional), deltas (optional), origin note (optional). Submits to `runs.inheritance.store`.

#### Inputs

| Field          | Type      | Req        | Validation source        |
| -------------- | --------- | ---------- | ------------------------ |
| `turn`         | select    | required   | integer, min:1, max:72   |
| `source_name`  | select    | required   | string, max:100          |
| `choice_label` | text      | optional   | string, max:200          |
| `deltas`       | hidden    | optional   | array                    |
| `origin_note`  | textarea  | optional   | string, max:1000         |

#### User Actions

| Action                   | Trigger | Preconditions           | Result                                          | Feedback                            |
| ------------------------ | ------- | ----------------------- | ----------------------------------------------- | ----------------------------------- |
| Record inheritance event | submit  | valid turn, source_name | TurnEvent created with `event_type=Inheritance` | flash "Inheritance event recorded." |

#### Screen States

| State                    | Behavior                                                                                                                                                                                                               |
| ------------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| No legacy selection      | Empty state sentence: "No Legacy configuration recorded for this run. Enter the parents and their Sparks on the Legacy Select screen (wizard step 4) or the Legacy Lab, then return here to track inheritance events." |
| No observed events       | Observed region shows "No inheritance events recorded yet." with Confirmed provenance badge.                                                                                                                           |
| Loading                  | Page-level (ADR-0007): `role="status"` "Loading…" while a visit is in flight. The write form's submit carries its own "Recording…" label.                                                                              |
| Error (a visit failed)   | `role="alert"`: "That screen did not load. Nothing was saved; try again." Inertia's `invalid` and `exception` are both cancelable and return `false`, so this is the single surface.                                   |
| Error (a refused write)  | `role="alert"` block with `tabindex="-1"` printing `StoreTurnEntryRequest`'s own messages. Nothing was written.                                                                                                        |
| After a successful write | Redirect back to `runs.inheritance` with flash status.                                                                                                                                                                 |

#### Validation & Error Handling

Server-authoritative inline validation via `request()->validate([...])` in the controller's `store()` method. The `turn` must exist for the run (1..72). The `source_name` is required. No Form Request class — the write reuses the existing TurnEvent model and the controller validates directly. Errors render per field in the form, with the `role="alert"` block focusing itself.

#### Security & Privacy

CSRF through the framework XSRF cookie header Inertia sends with every write. All user-entered content is Trainer's own statements; no third-party data displayed. No rate limits (local tool).

#### Accessibility

Form controls meet 44px target (`min-h-11` / `h-11`). The milestone timeline glyphs have `aria-hidden` and their meaning is conveyed in tooltips (`title`). Provenance badges use the single `ProvenanceBadge.vue` component with the four standard glyphs, ensuring colour is not the only channel. Keyboard path: tab through milestone glyphs (tooltips on focus), tab through Predicted region headings, tab through Observed list, tab through form fields, submit with Enter. `prefers-reduced-motion` respected.

#### Responsive Behavior

Milestone timeline wraps at narrow widths. Predicted and Observed regions stack vertically at mobile widths. The form fields stack single-column.

#### Localization / Content

Hardcoded English. Source vocabulary from `UMAMUSUME_REFERENCE.md` §1.5.3. No em dashes in shipped copy. Unrecorded values render as `N/A` with `title`.

#### Navigation & Workflow Relationships

Cockpit action grid entry "Inheritance" → `runs.inheritance`. Run detail screen "Inheritance" link → `runs.inheritance`. Preflight step 4 (Legacy) → after recording parents, Trainer can visit this screen to track events.

#### Dependencies

`TrainingRun`, `TurnEvent`, `TurnEventType::Inheritance`, `LegacySelectionPayload`, `ScenarioCaps` (for milestone turn calculations), `config/scenarios.php` (for career year labels), `ProvenanceBadge.vue`, `SparkChip.vue`, `CareerLayout.vue`.

#### Implementation References

`InheritanceEventController`, `TurnEvent` model, `LegacySelectionPayload::sparkKindLabels()`, `UMAMUSUME_REFERENCE.md` §1.5.1 and §1.5.3, `pages/Career/InheritanceEvent.vue`, `layouts/CareerLayout.vue`, `components/ProvenanceBadge.vue`, `components/legacy/SparkChip.vue`. Tests: `tests/Feature/CareerInheritanceEventTest.php` (12 cases: predicted section with/without legacy, observed section empty/with events, write form submission, milestone glyphs at various turn counts, empty state, N/A with title on expected inheritance, star-roll table rendered as Estimated, provenance badges, validation errors, 44px sweep, axe A+AA scan) and `tests/browser/career-inheritance-event.spec.ts` (rendered copy, the predicted/observed separation, the milestone glyphs, the write form keyboard path, 320px reflow, axe scan).

#### Status

Implemented 2026-10-07 (slice D12).

---

### 4.15 Non-screen surfaces (for completeness)

- **Read-only JSON API (P2, US-9, FR-E)** — `routes/api.php`: `GET /api/v1/umamusume[/{slug}]`, `/training-runs[/{id}]`, `/support-cards[/{id}]`. No visual surface; list envelope `{data, pagination{page,pageSize,totalItems,totalPages}}`; every non-2xx renders `{error:{code,message}}` centrally (`bootstrap/app.php`: VALIDATION_ERROR/422, NOT_FOUND/404, HTTP_ERROR, INTERNAL/500). Controllers `app/Http/Controllers/Api/V1/*`, Resources `app/Http/Resources/*` (camelCase). Tests: `ApiV1Test`, `ApiV1ValidationEnvelopeTest`, `ApiV1RunIndexPaginationTest`, `ApiV1SupportCardTest`.
- **`/up`** — framework health ping (`bootstrap/app.php` `health:`).
- **CLI surfaces** — `uma:fetch`, `uma:reparse`, `uma:backup`, `skill:manage`; not screens; referenced by four screens' empty-state copy verbatim.

### 4.16 SCR-VET-001 — Veteran library

Filtering, clearing filters and sorting retain comparison choices. Clear selection removes them. After a refused comparison, focus the returned error and synchronize filters with the library.

**Purpose.** Browse the Trainer's filed careers and open one (PRD FR-G-2, `SCREEN-021`, plan §8 D16's read half). Record-only, like every FR-G surface: the library stores and searches, and computes nothing (`ADR-0020` §3, FR-G-4).

#### Route / Location

`GET /veterans`, name `veterans.index` (`App\Http\Controllers\VeteranController::index`). Filtered by `VeteranSearchRequest`, which is `LegacySearchRequest` plus one key: `$redirectRoute` so a refused filter returns to the library rather than to the Legacy Lab, and `order`, which the browse surface does not offer.

#### Entry Points

Global navigation "Veterans" (desktop sidebar, and inside the mobile bar's More disclosure), the Dashboard's Recent Veterans panel via each row's `veteran_url`, and by URL. The nav entry used to be the product navigation's one `to: null` named absence; D16 made it a link.

#### Layout / Structure

The library groups the selected count, Compare and Clear selection. Compare enables for two through six selected rows. The focusable table shows the portrait when available, name, scenario, completion status, labeled filing date, recorded Sparks and parent-use count. An unrecorded Spark summary uses `AbsenceValue`. Open goes to the detail for alternate names and notes. Offer for Transfer is a separate confirmed action. Team eligibility stays visible, How Sparks work opens the reference, and one-page results hide pagination.

> **Historical note 2026-10-17 (plan slice 1.5):** the row header stacks below `sm`. The identity block (portrait slot, name link, `lang="ja"` name) takes its own line and the status/tags/actions block renders beneath it; at `sm` and up the two sit on one baseline as before. The name link no longer carries `truncate`: at 390 the fixed-narrow column clipped `Daiwa Scarlet` and `Maruzensky` to one or two letters, and the row now carries the whole name over two lines instead. Verified in Chromium at 390 and 1280 — the name link's `scrollWidth` equals its `clientWidth`, the actions render below the name at 390 and beside it at 1280, and document overflow is zero at both widths.

#### States

| State                           | Behavior                                                                                                                                                                                                                                                                                                                                                                                                    |
| ------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Empty (library holds nothing)   | Two sentences, not an empty box: "The library holds no Veterans yet." plus the reason (`filingNotice`) and the door (`file_veteran_url`). Corrected 2026-10-07: this cell said the reason was that no screen files a career yet, which was true of the tree until D16's write half landed.                                                                                                                  |
| Empty (filters matched nothing) | A different sentence, scoped to the filters, and it names the all-of tag rule. Never merged with the first state, because the two mean different things.                                                                                                                                                                                                                                                    |
| Filtered                        | The three facets `ListVeterans` answers and no others: `trainee`, `scenario`, one `tag`. The blank option means no filter, handled by the parent request's `prepareForValidation`.                                                                                                                                                                                                                          |
| Order                           | `Newest first` / `Oldest first`, a button pair rather than a fourth select, with `aria-current="true"` on the live one. It orders by the row's own id, and the `title` on Oldest first says so: no column holds the date a career finished, so this is not a completion-date sort.                                                                                                                          |
| Loading                         | `role="status"` "Loading results…" while a filter visit is in flight (ADR-0007: user-initiated). No cold-load skeleton.                                                                                                                                                                                                                                                                                     |
| Error                           | Each refusal renders `role="alert"` under its own control (Trainee, Scenario, Tag, Order). An unknown scenario is refused, not ignored (`ADR-0018` precedent).                                                                                                                                                                                                                                              |
| Absences                        | Four labelled lines with reasons: favorite/archive/delete (no column holds any), the Spark/aptitude/skill-coverage/race-history/usefulness sorts (no sourced table prices a Spark or scores a build), the Factors view (the same unsourced set), comparison and "find parents for this build" (comparison lives in the Legacy Lab; scored parent choice is what `ADR-0020` §3 keeps out of every career screen). |

#### Persistence

Read-only, as this screen always was. The write that fills the table lives on `SCR-VET-003` (`runs.veteran`), which landed 2026-10-07 and is the first caller of `RecordVeteran`; this section previously recorded that no such route existed and that Save Veteran was gated behind an unbuilt D15.

#### Implementation References

`VeteranController`, `VeteranSearchRequest`, `ListVeterans` (the C3 query, unchanged apart from the `order` argument, whose default preserves the old behaviour for the two surfaces that do not pass it), `App\Services\Legacy\VeteranRow` (the row shape, shared with `LegacyController::index`), `PageSize`, `pages/Veterans/Index.vue`. Tests: `tests/Feature/VeteranLibraryScreenTest.php` (empty state, the four absences, the row shape asserted equal to the Legacy Lab's for the same Veteran, the three facets, both refusals, both orders, builder-link presence keyed off `legacySelection()`) and `tests/browser/veterans.spec.ts` (rendered copy, the order visit, the live nav).

#### Status

Implemented 2026-10-06 (D16 read half).

#### Gaps

1. **An empty library is still the fresh-install state.** A row appears only when a Trainer files a finished career through `SCR-VET-003`; the empty state is stated on the page with the door to that, rather than left for a Trainer to infer. It used to be permanent, because nothing could create a row.
2. **`SCREEN-021`'s three views are one view here.** The Veterans list is built; Factors is the Spark inventory, which is unsourced; Ancestry is not re-rendered here (see SCR-VET-002).
3. **Axe coverage is provided by `tests/browser/accessibility.spec.ts`.** `@axe-core/playwright` is installed and scans pages against `wcag2a`, `wcag2aa`, and `wcag21aa`; the screen's own Playwright spec retains the hand-rolled checks for target size, keyboard path, focus order, reflow and console errors.

### 4.17 SCR-VET-002 — Veteran detail

**Purpose.** One filed career and the two facts the Trainer recorded on it, in the shape the library prints.

#### Route / Location

`GET /veterans/{veteran}`, name `veterans.show` (`VeteranController::show`). Reads through `ShowVeteran`, which since this slice also eager-loads the two inheritance parents: the screen names each parent, and a read that left them out would ask for one query per parent.

#### Layout / Structure

AppLayout shell → record-only notice → THE RECORD (`dl` of trainee, scenario, status, turns, Energy and Fans at the last logged turn, skills learned, races entered, tags, notes) → BUILT FROM (Parent A, Parent B) → action doors (Open the Cockpit, which is where the career is read now; Legacy Lab when a read-back exists, otherwise Back to the library with the reason on the `title`) → the same four labelled absences.

#### States

| State             | Behavior                                                                                                                                                                                            |
| ----------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Values absent     | Energy, Fans, tags and notes render `N/A` with a `title` naming which absence it is. A career that logged no turn shows zero turns and `N/A` figures, never `0` for Energy (D-220, AGENTS.md §5).   |
| Parents absent    | `N/A, not recorded`, per parent. A run with no Parent A is a real state, not a query gap.                                                                                                           |
| Builder door      | Present exactly when `legacySelection()` returns a payload. Null is the named absence "never opened that screen", and a door onto it would be a dead end with a label on it.                        |
| Loading / Error   | None: the screen is a read with no form on it.                                                                                                                                                      |

#### Implementation References

`VeteranController::show`, `ShowVeteran`, `VeteranRow::from`, `TrainingRun::stripValues`, `pages/Veterans/Show.vue`. Tests: the two detail cases in `tests/Feature/VeteranLibraryScreenTest.php` (figures read back from a logged turn; unrecorded figures render absent).

#### Status

Implemented 2026-10-06 (D16 read half).

#### Gaps

1. **The six-node graph is not rendered here.** `components/legacy/AncestryNode.vue` is an editable node (pick control, options, field errors), so a read-only copy would be a second mapping of the same shape beside `Legacy/Builder.vue`'s. The detail screen names the two parents and links to the one surface that renders the graph. Marked in the controller as a deliberate simplification with its promotion path.
2. **No final stat block.** The five stats live on the run's turns and the run page composes them; this screen links to the run rather than restating a composition it does not own.

### SCR-CAR-016 — Skills Planner

`GET /training-runs/{run}/skills` name `runs.skills.planner`, `App\Http\Controllers\Career\SkillsPlannerController`. Plan §8 D13; the plan ids it `SCR-013` because it is design-2.0-only, so nothing in `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md` describes it. Whether and what to learn, against the build target. Reached by URL only: the header link the plan named lived on the retired record screen, and no 2.0 surface carries `runs.skills.planner`, which R2-07 files as a reachability gap (a route with no link into it). The Cockpit's action grid does not grow an entry for it: that grid is the turn's decisions, and skills are build-level.

Read-only except one write it does not own: the reorder posts to the existing `runs.build-target.update` and its `StoreBuildTargetRequest`, because `skill_priorities` lives in `build_target` and that write owns the field. `runs.skills.sync` validates acquisition statuses only and the `run_skills` pivot carries no order column, so the plan's wording that the reorder saves through it cannot hold; the deviation is recorded in the D13 hand-off.

#### The four states, and their precedence

Highest first; a skill carries exactly one state.

| State | Glyph | Read from |
| --- | --- | --- |
| Learned | ● | `run_skills.pivot.status = Acquired`. The outcome beats the plan: a priority the Trainer then learned shows here and costs nothing in the coverage sum. |
| Required | ! | `build_target.skill_priorities`, in the Trainer's own order, minus the learned. A `Suggested` or `Skipped` pivot row beside it renders as a recorded fact, not a second state. A name the catalogue has no row for is kept as entered, every figure it cannot state rendered as the absence it is. |
| Available | + | `run_skills.pivot.status = Suggested`, not named in the priorities. |
| Inherited | ◇ | Nothing: no column holds the skills a Legacy configuration passes down (`legacy_selection` carries parents and Sparks, never skills), so the group is the named absence. |

A `Skipped` row no priority names does not appear; the run screen's skill list owns the full acquisition record, and the planner says so. The glyphs are not the provenance set (ProvenanceBadge owns ✓, ∑, ~ and ?), never colour-only, and `aria-hidden` beside a visible word.

*Dated note 2026-10-17 (plan slice 1.3, same overflow class as `SCR-SKL-002`'s note): the row's condition string and its race-fit cells wrap rather than driving horizontal scroll at 390. The fix sits in `components/career/SkillPlanRow.vue`, the one row every group renders, so the planner's four states cannot disagree with each other about it: `min-w-0` on the fit `<dl>` and on each cell, `min-w-0 break-words` on the fit `<dd>`, and `break-words whitespace-normal` on the `<code>` holding the source's own condition expression, which was the unbreakable string. Pinned at 390 and 768 by `tests/browser/career-skills-planner.spec.ts`.*

#### Skill Point coverage

The sum of the base prices of the skills still to learn, against the latest `turn_entries.sp`, badge `Calculated`. Both figures can be unstated: no turn logged means no recorded total, and a priority skill whose catalogue row carries no price means the sum would be a guess — a missing price is refused, never read as zero. The warning (glyph plus text) fires when the sum exceeds the recorded total, and the strip states that the total prices every skill at its base because no column holds hint levels (G-SK-3).

#### The hint ladder

`Hint Lvl 1` 10% off through `Hint Lvl Max` 40%, the client's own captions, read off the `[Global]` Learn screen on 2026-10-03 (`UMAMUSUME_REFERENCE.md` §1.1.4, `SKILLS-MECHANICS.md` §2.4, run report §2.1), badge `Confirmed` from `ProvenanceBadge`. Each skill's costs are `base × (1 − discount)` floored to the integer, in config (`uma.skills.hint_discount`), never inline. The percentages here are a sourced display, not a prediction; no win figure exists on this screen.

#### Race-fit assessment

Seven cells per skill, in the order distance, surface, style, course, weather, ground, phase, each exactly "Matches", "Does not match" or "Not recorded", against the build target, with the raw conditions printed as the source states them. A cell evaluates only where a source publishes the number map: `distance_type` 1-4 and `ground_type` 1-2, both decoded in `UMAMUSUME_REFERENCE.md` §1.2, so every evaluated cell cites that section in its `title`. Style is the cell where a recommendation would sneak in (PRD OQ-5): the condition records a number and no source maps the numbers to the client's labels, so the cell refuses to compare. The other dimensions are unconstrained because the build target records none of them. With no target set, nothing compares against anything.

#### States

| State | Behavior |
| --- | --- |
| Empty (no build target) | The target section and the Required group each name the absence, why the list is empty, and that this screen reorders priorities rather than adding them. The Available and Learned groups render normally. |
| Empty (a group with no rows) | The group's own absence sentence: nothing marked, nothing learned, or the Inherited named absence. |
| Empty (no turn logged) | The coverage strip renders `N/A` with the reason in the `title`, and no warning can fire. |
| Loading | Page-level (ADR-0007): `role="status"` "Loading…" while a visit is in flight. |
| Error (a visit failed) | `role="alert"`: "That screen did not load. Nothing was saved; try again." Inertia's `invalid` and `exception` are both cancelable and return `false`, so this is the single surface. |
| Error (a refused save) | A `role="alert"` beside the save button printing the first message `StoreBuildTargetRequest` returned. Nothing was written. |
| After a successful save | `updateBuildTarget()` returns to the page the form was posted from, so saving from here stays here; the flash banner names it. |

#### Gaps

1. **No screen edits a saved run's build target.** Priorities are enterable at the wizard's target step; the run-scoped write has no editor yet, so this planner can reorder but not add. The no-target state says so in as many words.
2. **A priority name that matches no catalogue row is inert.** It renders with its reason and rides along in every save; renaming it needs an editor this screen does not have (gap 1).
3. **Inherited has no source.** Listed as a state because the brief's state model names it; the group is the named absence until a schema decision (G-SK-3's owner question) gives the run somewhere to read them from.
4. **Style fit is unclaimed, on purpose.** OQ-5's precondition (resolve the style number-to-label map from client strings first) is unmet; when it is met, the cell's state and `title` move together.
5. **Axe coverage** is in `tests/browser/career-skills-planner.spec.ts` through the shared `tests/utils/accessibility.ts` builder, which scopes every scan to `#app` (KI-63).

#### Implementation References

`SkillsPlannerController`, `config('uma.skills')` (the ladder, the two fit maps, the prerequisite pair), `BuildTargetPayload` (`skill_priorities`, the vocabulary constants), `Skill::scopeAvailableOnGlobal`, `TurnEntry` (`sp`), `StoreBuildTargetRequest` (the reused write), `pages/Career/SkillsPlanner.vue`, `components/career/SkillPlanRow.vue`, `ProvenanceBadge`. Tests: `tests/Feature/CareerSkillsPlannerTest.php` (11 cases) and `tests/browser/career-skills-planner.spec.ts`.

#### Status

Implemented 2026-10-07 (slice D13).

### SCR-CAR-017 — Career Timeline

`GET /training-runs/{run}/timeline` name `runs.timeline`, `App\Http\Controllers\Career\TimelineController`. SCREEN-018, plan §8 D14. A read screen that flattens the run's `turn_entries`, race log entries tied to a turn, and event log entries into one ordered rail the page renders oldest-first. Reached from the Cockpit's left column and by URL. **No new write route**; every value on the page comes from data the existing routes already own.

#### Layout / Structure

`<CareerLayout>` → heading + reproduction-rule paragraph → type-filter chips (`Turn`, `Race`, `Event`, `Inheritance`, `Failure` — only the kinds the data layer returned; the chip list is the controller's own composition) → the rail (`<ol>` of `<details>` rows) → a single back link to the Cockpit. No element is hidden at a breakpoint.

The rail's row order: every `TurnEntry` first, then the `RaceEntry` rows whose `turn_entry_id` points at that turn, then the `TurnEvent` rows whose `turn` is the same number. Within a turn, the events are in storage order. A run with no logged turns prints the empty state and no rail.

#### The five audit fields and what each reads

| Audit field | Source | What it shows | When it is `N/A` |
| --- | --- | --- | --- |
| BEFORE | previous logged turn's stored row | the five stats, sp, energy, fans the Trainee had at the end of the prior turn | turn 1 has no prior turn; non-turn rows drop the field |
| ACTION | one of: turn description (`Turn recorded`), race (`Race: <title> (<tier>)`), event (`<source>: <choice>`) | the action the Trainer's row captures | never |
| EXPECTED | the row's stored values for a turn row; null for non-turn rows | ADR-0003 stores absolute end-of-turn, so EXPECTED === ACTUAL | non-turn rows drop the field |
| ACTUAL | the row's stored values for a turn row; `result` for non-turn rows | the same values, the recorded `outcome_note` for events, or `'Outcome incomplete — choose manually'` when an event row carries neither | non-turn rows show the `result` text, not the stat block |
| RESULT | `'Recorded as entered'` on a turn row that has not been edited, `"<gained> instead of <expected>"` on a Failure row with a non-null `origin_note`, `'Outcome incomplete — choose manually'` on an event row with no recorded outcome, the race status plus placement on a race row | the stored fact, with prose that names what's unstored | never; the cell always renders |

The four stat values in the BEFORE / EXPECTED / ACTUAL blocks render as `N/A` with a `title` when `turn_entries.energy` or `turn_entries.fans` is null, which is the same rule ADR-0003 gives for those columns.

#### Glyphs and states

| Glyph | Meaning | Where it appears |
| --- | --- | --- |
| `●` | completed (a stored row at this turn) | turn, race, event kinds |
| `◉` | current (the turn being decided) | reserved for the next-turn indicator on the Cockpit; not produced by this page today |
| `○` | upcoming (an unrecorded future obligation) | reserved for scenario deadlines (Phase E); not produced today |
| `×` | missed or failed | `TurnEventType::Failure` rows |

The four glyphs are the only places the rail carries `font-mono` text in `text-base`; the kind chip beside them is the textual state, so the rail never depends on colour or shape alone.

#### Type filters

A button group with one button per kind the controller found. Pressing a chip toggles its `aria-pressed` and adds or removes the kind from the client's active-filter list; the rail hides rows whose `kind_label` is not in the list. With no chips pressed, every row is visible. The handler is local-only: no extra request, no payload shrinks.

#### Corrections

`runs.turns.update` mutates `updated_at` but the model has no edit log column, so a corrected row carries `corrected: true` plus a deterministic `correction_id` (`turn-N`) the page renders as an `Updated` chip with the `title` "Correction turn-N: row was updated." The link on the row points at `runs.show?edit_turn={id}`, which is the run screen's open-edit affordance (see SCR-RUN-003). **No separate corrections log.** A future slice may add one; the controller updates `corrected` to read the new log rather than the timestamp comparison. The flag is the honest limit; the page does not silently rewrite a past decision.

#### Each row's `decision_url`

A row that points at one of the existing decision screens links to it: race rows → `runs.races.decision`, event rows → `runs.events.decision`, inheritance rows → `runs.inheritance`, failure rows → `runs.show` (the failure has no write path of its own; the run screen is where it was filed). Turn rows link to `runs.show?edit_turn={id}` for the on-screen edit affordance.

#### Validation & Error Handling

There is no write route, so there is no Form Request. The two collections the controller maps over are `turnEntries` and `turnEvents` plus `raceEntries` (with its slots eager-loaded), so the page costs three queries against the run. The per-row BEFORE reads the previous row's stored values in the same map, so the audit never re-queries the run.

#### Empty / Loading / Error

| State | Behavior |
| --- | --- |
| No turns logged | One paragraph names the absence and points at the run record screen. The rail is not rendered. |
| Loading | `role="status"` "Loading…" while an Inertia visit is in flight (ADR-0007 user-initiated). |
| Error | `role="alert"` single surface, the page's own not the framework's modal. |

#### Gaps

1. **A separate corrections log is not built.** Today's indicator is the timestamp comparison (`updated_at > created_at`); the model has no prior-values column, so the page cannot show what the row used to read. Filed as the limit, with the upgrade path named in the section.
2. **`◉` and `○` glyphs are reserved, not produced.** "Current" is the Cockpit's job (it points at `nextTurnToPlay()`); "upcoming" is the scenario deadlines (Phase E). This screen renders neither because neither has a row today.
3. **A confirmed "missed terminal" state from `ADR-0003 R1` amendment 1 is not produced.** A `GradeDeadline` row in `scenario_slots` would carry it; the data layer is empty (ADR-0003 R3), and Phase E is what fills it.
4. **Axe scope is `#app`.** This screen reads its keyboard path, the disclosure's `aria-expanded`, the filter's `aria-pressed`, the 320px reflow and the 44px sweep through the page's own browser spec, and the `axe` scan runs against `#app` (CareerLayout's mount) the same way every other career spec scopes it, per `tests/utils/accessibility.ts`.

#### Status

Implemented 2026-10-07 (slice D14).

#### Implementation References

`App\Http\Controllers\Career\TimelineController` (one controller method, no model changes, no migration), `routes/web.php` (one `GET` route registered after `runs.events.store`), `TrainingRun::nextTurnToPlay` (read by the Cockpit, not by this page), `RaceEntry::raceCatalogSlot` / `scenarioSlot` / `turnEntry`, `TurnEntry::mood`, `TurnEventType`, `ADR-0003` §"Store the end-of-turn total, not the delta". Tests: `tests/Feature/CareerTimelineTest.php` (4 cases — the empty state, the BEFORE/AFTER mapping, the `corrected` flag, and the rows-under-turns interleaving) and `tests/browser/career-timeline.spec.ts` (5 cases — empty state, glyph-plus-text + keyboard disclosure, filter chip toggle, 44px sweep + 320px reflow, axe A+AA).

*Dated addition 2026-10-07 (D15): the "Reached from the Cockpit's left column" claim above was **false when D14 landed** — no file under `resources/js` or `app/` linked to `runs.timeline`, so the route was reachable by URL only. D15 made it true by replacing the left column's stale "arrive with the Career Timeline screen" sentence with the link, and the props test now pins `run.timeline_url` on `CockpitController::runSection()`. The Career Result screen is a second door (`runs.result`'s "View Career Timeline").*

### SCR-CAR-018 — Career Result

`GET /training-runs/{run}/result` name `runs.result`, `App\Http\Controllers\Career\ResultController`. SCREEN-019, plan §8 D15. What a finished career adds up to. Reached from the run record screen's header (`result_url`) and by URL. **Read-only: the screen records nothing and has no write route of its own.** It links to Save Veteran (`SCR-VET-003`), which is where the one write a finished career gets is entered.

*Dated addition 2026-10-08 (F1): the sentence above was the only door when it was written, and the record screen is the 2.0.0 page being retired, so a 2.0 surface had to take one. The Cockpit's left column now carries `run.result_url` beside the Career Timeline door (`CockpitController::runSection()`), pinned by `CareerCockpitTest` and by the browser case "the Cockpit carries the door to the Career Result" in `career-surface-cutover.spec.ts`. The door does not gate on run status, for the reason the record screen's door already gave: this screen answers an unfinished career itself (the `Active` and `Retired` rows below), so a Trainer who opens it too early is told what is missing rather than finding no door.*

#### Layout / Structure

`<CareerLayout>` → heading + one-paragraph note that the tool computes no grade → **Final build** (five stat tiles with target and deficit, the entered target, skills learned, the trainee's aptitudes) → **Race history** (five counts and a table of completed races) → **Scenario result** (the Grade Point ladder where the scenario composes one, the reward absence) → **What you can do next** (the two doors and the Save Veteran link, or its refusal on a career that has not finished) → the ruleset line. No element is hidden at a breakpoint.

#### The three states

| State | Behavior |
| --- | --- |
| `Completed` | The three sections render. This is the only state that is "finished". |
| `Active` | One empty state: the career is still running, so there is no result to read. The Cockpit door is offered, because an active career still has a next turn to decide. |
| `Retired` | A **different** empty state: the career was abandoned before completion. **No Cockpit door is rendered anywhere on the page**, including the footer back-link, which points at the run record instead; the Timeline and run record are offered. Reusing the Active copy or door is the defect this separation exists to prevent, and `career-result.spec.ts` asserts `a[href$="/cockpit"]` has count 0. |

#### The four race counts, and why not two

`race_entries.status` and `race_entries.placement` are independent facts, so the counts are `completed`, `wins` (`placement` 1), `below_first` (`placement` above 1), `placement_unrecorded` (completed with no finish entered) and `g1_wins` (`placement` 1 with `tierKey()` `G1`, a stored label, never inferred from a grade code). A two-count shape would fold an unrecorded finish into "losses" and assert a placing nobody entered. `Skipped` and `NotOffered` rows are not races the career ran and no count reads them. The counts' key set is pinned by the props test so no win-rate percentage can arrive without a test naming it.

#### The deficit, and the null target

Per-stat deficit is the **only** arithmetic on the screen, and it is `TrainerAdvisor::deficits()`'s own number rather than a second copy (`ADR-0015`): the advisor ranks against it, and the result reports it, so the two cannot disagree. A run with no build target reports `deficit: null` with a `title` — never `current − 0`, which would make every stat look short by its own value. The props test asserts both `target` and `deficit` are null in that case.

#### Omitted as a ruling: "Build quality"

`docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md`'s SCREEN-019 correction row asks for "build quality" — a target-completion figure, a skill-coverage figure and an inheritance-quality figure. **All three are omitted by ruling, not by oversight.** A completion percentage is an aggregate over the same targets the per-stat deficits already state one by one, and the slice's own doubt pass rejected it; skill coverage and inheritance quality are `ADR-0020` §3's held computation and have no column to read even if permitted. No quality, completion, legacy-value or best-use string reaches the page, and the browser spec greps the main region for two of those words.

#### Save Veteran: the door, not the absence

*This section read "a named absence" until 2026-10-07, and the paragraph below is kept as the record of why it was one.* The brief reads "Primary action 'Save Veteran' to D16". When D15 landed, D16 was the Veteran library slice and the plan's §4 table had this slice depending on it, so no route existed and a link would have been a dead link (`SCR-CAR-011`'s action grid refused the same for the same reason). D16's write half landed on 2026-10-07 as `SCR-VET-003`, so the section now renders a link on a Completed career and one sentence on any other, and the props test pins the key set to `[available, reason, url]` — a score or a recommendation still cannot arrive without a test naming it.

#### Empty / Loading / Error

| State | Behavior |
| --- | --- |
| Empty | The two states in the table above, each with what is missing, why, and the door that applies. |
| Loading | `role="status"` "Loading…" while an Inertia visit is in flight (ADR-0007, user-initiated). |
| Error | `role="alert"` single surface, this page's own rather than the framework modal. |

#### Gaps

1. **The "already saved" branch is reachable only after a save.** `SCR-VET-003` files the row and prefills from it, so the branch's copy is true of a second visit; nothing else in the build creates a Veteran, and a fresh install still shows the unsaved sentence. (This gap used to read "Nothing can create a Veteran", which was the state of the tree before 2026-10-07.)
2. **`aptitudes` is the trainee's, not the career's.** No column records an aptitude changing during a run, so the section prints what the trainee came with and says so rather than implying the career earned it.
3. **Scenario rewards stay `N/A`.** No column on any table this tool reads holds a race reward, a Skill Point payout or a fan gain, so the section names the absence once (the same ruling `SCR-CAR-013` made).
4. **The fourth private `currentStat()` copy.** `CockpitController`, `TrainingDecisionController`, `EventDecisionController` and now `ResultController` each hold the same matrix-name lookup. D9's ponytail comment named the upgrade path — one accessor on `TurnEntry` — and it is now overdue; the refactor edits three landed controllers and their tests, so it is its own slice.
5. **Axe scope is `#app`**, per `tests/utils/accessibility.ts`, the same scope every career spec uses.

#### Status

Implemented 2026-10-07 (slice D15).

#### Implementation References

`App\Http\Controllers\Career\ResultController` (one action, no model change, no migration), `routes/web.php` (one `GET` route after `runs.timeline`), `TrainerAdvisor::deficits()` (widened from private to public for this second reader, `ADR-0015`), `TrainingRun::{buildTarget, composesGradeObjectives, gradePeriods, gradeEarned, gradeUnpricedCount, gradeUnassignedCount, veteran}`, `BuildTargetPayload`, `RunStatus`, `SkillAcquisition`, `AptitudeBadge.vue`, `ProvenanceBadge.vue`, `TrainingRunController`'s `result_url`. Tests: `tests/Feature/CareerResultTest.php` (8 cases — the completed sections, the two empty states, the no-target deficit, the advisory-matching deficit, the four race counts, the Save Veteran key set, the ruleset absence and the learned skills) and `tests/browser/career-result.spec.ts` (5 cases — the Active state, the Retired state with no Cockpit door, the completed sections with the named absences, the 44px sweep and 320px reflow, axe A+AA).

### SCR-CAR-019 — Scenario panel shell

`components/scenario/ScenarioPanel.vue` mounted inside the Cockpit's scenario region (`SCR-CAR-011`), over the `scenario` section `CockpitController` emits. SCREEN-014 / 015 / 016, plan §9 E1. **No route of its own and no write of its own**: the shell is a region of the Cockpit, and E2 to E4 plug renderers into it rather than adding screens.

#### The contract E2 to E4 consume

`{ label, declared, documented, version, version_title, ruleset_date, ruleset_date_title, widgets, widget_labels, widget_values, widgets_absence, panels, objectives, actions, alerts, recommendations, recommendations_absence, finale_state, finale_structure, finale_absence }` — the brief's §49 shape with the run's own facts folded in. `version` is `null` with a `title` because `app.ruleset` is null and no source defines a Global ruleset version. `ruleset_date` (added 2026-10-16, from the entry's `ruleset_version`) is a different fact: the scenario's own Global launch-or-rework date, rendered on its own strip line and null when no scenario is set — never merged into the version row. The three finale keys answer three different questions: `finale_structure` is what `config/scenarios.php` declares the scenario composes (null for `our_grand_concert`), `finale_state` is this run's own reading of the finale block through `FinaleReader`, and `finale_absence` is the sentence that names the calendar where the catalogue holds a row or denies one where it holds none. Slice 23 named the pair apart; before it both the declaration and the reading were called `finale`, one payload apart.

**There is no scenario identity field.** No `key`, `id`, `scenario_key` or `config_key` crosses the wire; `label` is display text and nothing compares it. `ScenarioPanelTest` pins the section's key list, so an identity field cannot arrive without a test naming it, and the branch-free property of the shell itself is verified by reading it rather than by a grep.

**The registry** (`components/scenario/registry.ts`) is a `Map` with `register(key, component)` / `resolve(key)`. The shell owns the fallback chain: for a widget key `resolve(key) ?? ResourceMeter ?? WidgetFallback`, where the meter's turn is skipped unless the matrix labels the key; for an ON panel flag `resolve(flag) ?? WidgetFallback`. E1 registers nothing; E3 and E4 register their own renderers, and a fifth scenario is one `config/scenarios.php` entry and zero component edits (gate G-33, `D-240`).

#### The four states

| State | Behavior |
| --- | --- |
| Empty — no panel is on | The sentence differs by why: a run that names no scenario is told none is set and that the baseline caps apply; a scenario that composes no panel of its own (Our Grand Concert) is told that, and the baseline strip still renders. A fifth scenario that turns one flag on leaves this state without a code change. *Dated correction 2026-11-09 (round-7 `F-02`/`F-01` fix, plan `2026-11-09-scenario-detail-upgrade`, now section `## 2026-11-09-scenario-detail-upgrade.md` of `docs/research-scratch/PROCESS-PLANS.md`): the strip's gate is `careerGoalsOn \|\| onPanels.length === 0`, widened by `5e7da543` so the published caps would stop hiding behind the career-goals ladder. Only the caps table, the finale line and the advisor note ride that widened branch. The **no-panels sentence** is gated on `onPanels.length === 0` alone, because it asserts a composition count and URA, Unity Cup and Our Grand Concert all render two to four panels above it. The scenario identity card, the ruleset lines and the widget row sit outside the strip entirely and render for every scenario, declared or not. `scenario-panel.spec.ts`'s "keeps the no-panels sentence off a scenario that composes panels" is the red-before-green case.* |
| Loading — Inertia visit in flight | `role="status"` "Loading…" on the page (`ADR-0007`: user-initiated). The shell adds no loading state of its own: it is server-rendered with the page and never fetches. |
| Error — a visit failed | `role="alert"` on the page, one surface. The shell has no request to fail, so it carries no error state of its own and one is not invented. |
| Panel fallback | **A real state, not an error.** A widget or flag the matrix declares but this build cannot draw renders a labelled notice naming the key or the panel. `WidgetFallback` is the shell's last resort, so an unrecognised key is a sentence rather than a blank or a thrown render. |

#### AlertRow's tones, and the dead one E2 removed

`AlertRow` takes `tone: 'note' | 'critical'`. **E1 shipped a `warning` tone mapped to `text-warning`,
and `--color-warning` has never existed in `resources/css/app.css`** — Tailwind emitted no rule for it,
so the branch silently inherited its parent colour. Both callers (the fallback notice and the shell's
empty state) pass `note`, so nothing rendered wrong, which is exactly why an axe run cannot find it: the
class was decoration that did nothing. E2 deleted the dead branch rather than leaving it beside a new
one, and added `critical` on `text-ink-strong` with weight, because `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §4's Level 1 asks for
emphasis and a word, not a colour, and `--color-risk` is reserved for an error state while `--color-goal`
is the client's Goal pennant (`SCR-CAR-020` states the alert's rule in full).

#### Resource meters, and the bar

`ResourceMeter` renders a value and a bar for the same reading. No value prints `N/A` with a reason rather than `0` (D-220, `AGENTS.md` §5), which is every meter's state today because no column holds a scenario resource. No sourced maximum means no fill: a proportional width needs a denominator, and inventing one would draw a share of nothing. The bar is labelled (`role="img"` with an accessible name stating the reading), and the number beside it is the primary readout, so no state depends on the bar.

#### The PARTIALLY DOCUMENTED badge, and why it does not render today

`ScenarioStatusBadge` renders the partial state on an explicit `documented => false` and the documented state otherwise, because a scenario that says nothing about its documentation has not admitted a gap. **All four Global scenarios are documented or silent, so this build only ever draws the documented state.** The brief's correction table marks Our Grand Concert "PARTIALLY DOCUMENTED", and `documented` flipped to `true` on 2026-10-05 when the mechanics read landed, so the key records provenance rather than the badge's meaning. A dedicated `partially_documented` switch is drafted in a sibling slice's working tree and is not committed; E1 will not read a key that exists only in a working tree, and the hand-off sits at plan §4.1 item 6. Which key drives the badge is the **owner's ruling alone**, not this slice's and not the sibling slice's; when it lands, E1's one controller line changes in a follow-up commit rather than inside this slice.

*Dated correction 2026-10-07 (slice E6, the follow-up the paragraph above anticipated; the original sentence is kept because it is the record of what E1 shipped).* The owner ruled on 2026-10-07 and **`partially_documented` now drives the badge**: `CockpitController::scenarioSection()` reads it, `documented` stays a provenance marker that no screen reads, and Our Grand Concert renders "Partially documented" while the other three render "Documented". The partial arm is therefore reachable, and the strip it belongs to is `SCR-CAR-024`. The ruling and the hand-off are recorded at plan §4.1 item 6; the sibling's key and its reader are still in the working tree rather than in `HEAD`, which `SCR-CAR-024`'s gaps state as a dependency.

#### Gaps

1. **E1 ships no renderer.** Every widget resolves to the meter and every ON flag to the fallback, which is why Unity Cup and Trackblazer show fallback lines today. E3 (team rank, spirit bursts, team races) and E4 (grade points, shop, epithets) register theirs; E2's URA panel and E6's Grand Concert strip follow.
2. **`WidgetFallback` is unreachable by config today.** Every widget key the four scenarios declare is labelled in `widget_labels`, so the fallback's widget arm needs a config entry that names an unlabelled key — which `ScenarioPanelTest` adds through `config()->set` to prove the payload carries it.
3. **`objectives`, `actions`, `alerts` and `finale` are carried empty.** They are the §49 sections each panel fills for itself; E1 carries them rather than inventing a row, and `recommendations` carries a named absence because no source states scenario advice.
4. **design-2.0 §30 prefers skeletons; this repo forbids skeleton classes.** `DesignTokensTest` and the plan's §10 checklist both require no skeleton palette class, so the repo wins and the shell has no skeleton state. Recorded here rather than silently diverging from the brief.

#### Status

Landed 2026-10-07 (slice E1), with its browser gate green. `tests/browser/scenario-panel.spec.ts` is **8 passed (3.5m)** against a scratch-database server on port 8161, and `npm run build` exits 0; the earlier blocker (a concurrent slice's uncommitted `resources/js/pages/Preferences/Edit.vue`) cleared before the run. The props test, typecheck, Pint, PHPStan and the lore gate are green on E1's own files; see plan §4's E1 row for the full inventory. **The gate run found one real defect and it was D14's, not E1's:** the `Career Timeline` door on the Cockpit was an inline link measuring 32px, so E1's page-wide sweep failed it; it now uses the standalone `inline-flex min-h-11` treatment its sibling link already had, and the re-probe reports no control under 44px. The gate closed inside the session, so the recorded criterion owes no `KI-nn` entry (owed past 24 hours would earn one). E2 registers its renderer into this shell next.

#### Implementation References

`CockpitController::scenarioSection()` (assembled from `config/scenarios.php`'s `widget_labels`, `panel_labels` and the scenario entry, plus `TrainingRun::scenarioWidgets()`), `resources/js/components/scenario/{ScenarioPanel,ResourceMeter,ScenarioStatusBadge,AlertRow,WidgetFallback}.vue`, `components/scenario/registry.ts`, `types.ts`'s `ScenarioPanelSection`, `Cockpit.vue`'s `career-scenario-heading` region. Tests: `tests/Feature/ScenarioPanelTest.php` (5 cases — the §49 shape with the pinned key list, the same payload shape across all four scenarios, the `documented` default, the fifth scenario from config alone, and the unlabelled widget key) and `tests/browser/scenario-panel.spec.ts` (8 cases — the registry's `register`/`resolve` seam, the meter's reading and labelled bar, the ON-flag fallback naming its panel, the OFF flags drawing nothing, the baseline strip's scenario name and documentation and ruleset absence, the scenario that composes no panel, the 44px sweep with 320px reflow, and axe A+AA).

### SCR-CAR-020 — URA panel (SCREEN-014)

`resources/js/pages/Career/Cockpit/Panels/CareerGoalsPanel.vue`, the career_goals panel E1's registry resolves. It is reached by the
`career_goals` flag in `config/scenarios.php`, so it draws for any scenario whose matrix turns that
flag on and for none that leaves it off, and it never reads `scenario.label` (gate G-33, `D-240`).
Plan §9 E2. No route and no write of its own.

**Two of the three modules are absences, and that is the screen's honest state.** Measured on the dev
database copy on 2026-10-07, not read off the brief: no table holds a trainee's per-character goals
(`TrainingRun.php:599-616` stopped drawing the Goal pennant for exactly this reason, and the banner
"returns when `trainee_goals` exists"), nothing stores a Happy Meek level, and no source publishes the
reward table or the finale's contribution. The owner ruled all three absent on 2026-10-07. What the
repository does hold is the mandatory race set, so that is the one module with figures in it.

| Module | Source | Renders |
| --- | --- | --- |
| Career goals | no table | `N/A` plus the three-part sentence: what is missing, what it costs, and that a `trainee_goals` schema proposal with a PRD citation unblocks it (`docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §29) |
| Mandatory races | `race_catalog_slots` where `is_mandatory`, scoped by `forScenario()` | one row each: state glyph **and word**, the career year, the recorded turn, and a door to `runs.races.decision` unless it is already recorded |
| URA progression and finale preparation | the same recorded rows | carried by the mandatory-race rows rather than by a second strip: the three Finals rounds *are* those rows, and drawing them twice would be the same data wearing two shapes |
| Happy Meek | nothing stored, nothing sourced | four rows, each `N/A` with its own reason. No level means nothing to badge as Confirmed; the last two fields are unsourced, not merely unrecorded, and say so differently |
| Duel availability | no field exists | `N/A` with the reason; the brief allows the field only "if a stored or configured field exists", and none does |

#### States

| State | Behavior |
| --- | --- |
| Empty — no mandatory row | The group says the calendar records none, rather than printing a heading over a blank. |
| Empty — a scenario that leaves the flag off | Nothing at all. The shell never mounts the renderer, and `ura-panel.spec.ts` asserts a Unity Cup cockpit draws no URA heading. |
| Loading | The page's Inertia visit state (`ADR-0007`); the panel adds none, being server-rendered with the Cockpit. |
| Error | The page's one `role="alert"` surface; the panel makes no request to fail. |
| Unrecorded reading | `N/A` with the reason in a `title` **and** printed as visible text, because a `title` alone is not reliably announced. |
| Alert — a mandatory race due and unrecorded | Level 1 Critical `AlertRow`: `▲` plus the words `Critical: <race> is due and not recorded`, with the turn detail in a `title`. *Dated correction 2026-11-09 (round-7 `F-02` fix, plan `2026-11-09-scenario-detail-upgrade`, now section `## 2026-11-09-scenario-detail-upgrade.md` of `docs/research-scratch/PROCESS-PLANS.md`, §2.2): a **trainee-objective** alert no longer prints `Critical`. Its heading is the row's own state word (`Not reached`, `Due now`, `Missed`), and `AlertRow`'s tone and glyph follow that word (`○` + note unless the level is `Critical`), because a `not_reached` row means this run holds no entry and "not met" would be a verdict on an attempt it never made (`TOG-3`). The mandatory-race arm above is unchanged: its copy already says "not recorded" and its obligation is the calendar's own.* |

#### The alert, and why it has no window

`docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §4's **Level 1 — Critical** names "mandatory race" as its first example and prescribes
emphasis, a clear icon and prominent placement, never a colour. So `AlertRow`'s `critical` tone is
`text-ink-strong` with weight, and the level travels as the word. `--color-risk` stays an error state
(validation failures) and `--color-goal` stays the client's Goal pennant, which this repository refuses
to emit until a per-character goal table exists: a mandatory race whose turn has passed is neither a
fault nor a pennant.

The rule is the derivable one the owner ruled on 2026-10-07: the turn the calendar records has arrived
or passed, and the run records nothing for it. **No window length exists in any source, so none is
invented**, and the copy says "due and not recorded" rather than "inside the deadline window". The
finale block carries no turn, so it can be current and can never be missed, and it raises no alert.

The position is never re-derived in the panel or the controller: `RaceCatalogSlot::isAtOrBeforeTurn()`
is the same owner the race strip already calls (`ADR-0015`), so the two regions cannot disagree about
whether a turn has arrived.

#### Gaps

1. **The `Recorded` state has no browser case.** Reaching it needs a race written through the race
   screen, which is `SCR-CAR-013`'s surface; `UraPanelTest` proves the arm, and the spec covers the
   three states a turn write can reach (upcoming, due now, missed).
2. **No write path exists for a Happy Meek level.** The brief forbids a migration, so the module is
   read-only and every row says the reason. An entry path is a schema proposal, not a UI decision.
3. **`race_calendar` is still ON for URA and has no renderer**, so the shell prints its fallback
   sentence beside this panel. The Cockpit's own left column already shows the run's races
   (`RunRaceStrip.vue`), so whether that flag should stay on for URA is an owner question, not a
   defect E2 can settle.

#### Status

Built 2026-10-07 (slice E2). See plan §4's E2 row for the gate inventory.

#### Implementation References

`CockpitController::careerGoalSections()` and `happyMeekRows()`, `config/scenarios.php`'s
`panel_labels.career_goals` and `ura_finale.panels.career_goals`, `RaceCatalogSlot::isAtOrBeforeTurn()`
/ `forScenario()` / `yearLabel()` / `turnNumber()` (all reused, none re-derived), `TrainingRun::nextTurnToPlay()`,
`resources/js/pages/Career/Cockpit/Panels/CareerGoalsPanel.vue, resources/js/components/scenario/AlertRow.vue`, `registry.ts` reached by `ScenarioPanel.vue`'s
`registerPanel('career_goals', CareerGoalsPanel)`. Tests: `tests/Feature/UraPanelTest.php` (7 cases — the flag
composed on for URA and off for the other three, the recorded mandatory rows with their states and
calendar positions, the completed arm, the Critical alert at its turn and the missed arm, the career
goals absence, the four Happy Meek readings, and no leak into a cockpit whose flag is off) and
`tests/browser/ura-panel.spec.ts` (10 cases — the three module headings and the race rows as text, the
goals absence visible, the four `N/A` cells, the alert copy, the missed state, the finale's `N/A`
deadline, the flag-off leak guard, the keyboard door, the 44px sweep with 320px reflow, and axe A+AA).

### 4.18 Global navigation (the shell, not a screen)

`resources/js/layouts/AppLayout.vue` owns the product navigation; `CareerLayout.vue` and, since 2026-10-06, `SetupLayout.vue` mount it rather than re-declaring a shell, so the skip link, the banner, the one `main` landmark and the mobile bar exist exactly once on career and wizard screens alike.

- **Ten live destinations, zero named absences.** `New Career` points at the wizard's step 1 and `Careers` at the run list, both repointed by the link audit that found those two screens had no clickable inbound path; `Veterans` became a link when the library landed. The `to: null` branch stays as the mechanism (it prints `not built` in both renders, because a `title` alone is not reliably announced) and renders nothing today.
- **Mobile is design-2.0 §41's shape**: four slots (`Home`, `Career`, `Legacy`, `Deck`) plus a `More` disclosure holding the rest. The ten-row sidebar used to render whole inside an `overflow-x-auto` strip, which is the form §41 forbids ("do not attempt to shrink the desktop sidebar onto mobile") and the reason nothing at 320px looked scrollable. `More` is a native `<details>`, so the expanded state, the announcement and the toggle come from the platform; it closes on navigation and on Escape, which returns focus to the summary.
- `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §28, cited by an older comment here as the source of this list, is Trackblazer Visual Language. §41 is the brief's only Navigation section, and the desktop sidebar's destinations are the shipped list rather than a cited one.
- **Collapsible rail, rebuilt to the HFW rail (2026-10-31).** `docs/design-research/frontend-v2-wireframes/assets/shell.css:146-311` is the visual authority: a **sticky** column (`position: sticky; top: 0; height: 100vh`), so the rail holds the viewport while the page scrolls and its own nav scrolls inside the column with the foot pinned. Expanded it is 236px, collapsed 56px; the collapse animates the flex child's width over 180ms (`motion-reduce:transition-none`, §43 MOTION dial 1). The head carries a 22px `TD` tile and the `TRAINER DESK` word (12px/900, `.10em` tracking), with no divider. The control is a 44px chevron toggle at the head, `aria-expanded` plus `aria-controls="primary-nav-rail"`, keyboard-operable; it points left while the rail is open and right when collapsed, carries the action in `aria-label` and `title` at both widths, and its collapsed head stacks the tile above the toggle so both fit 56px. **The marks appear at one width only: the full rail is text, with no mark beside the word** (owner instruction, 2026-10-06). Every expanded row carries a 6px dot spacer (the active dot wears brand chrome) so the ten words form one column at x31, the same x as the 10px/800/.13em group headings; rows are 44px, 13.5px, 11px inline padding, 1px/4px margins, 6px radius, with a sunken hover. The current destination keeps `aria-current="page"`, wears the chrome 10% tint and ink-strong/800 text, and adds the HFW's 3px x 28px inset left rule, so state never rides on colour alone (`DESIGN-CORPUS` §42). Collapsing is safe because the word never leaves the DOM: it moves to `sr-only` and the link's `title` carries it; the group headings also stay as `sr-only` rather than leaving the tree. The foot is one 44px `Data sources` link at 13px/15px, its word `sr-only` when collapsed. The rail surface is `bg-panel`. Desktop only: below `md` the §41 bar keeps its four text slots.
  - *Dated note 2026-10-31 (owner request, HFW rail parity).* The 2026-10-28 erratum below says "the nav is not sticky"; that sentence is about the wizard's step bar, not the global rail. The rail was static before this date and is sticky from `md` up now; `tests/browser/shell.spec.ts` pins the pinned rail, the 236/56 widths and the 3px inset rule.
- **The marks** are `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §44's conceptual mapping, filtered through the `DESIGN.md` §6 motif gate: home, flag, list, network, trophy, cards, spark, triangle, book, gear, chevron, drawn as stroked paths (never emoji as the primary icon system, §44). Two of §44's suggestions change under that gate: its "DNA" for Legacy becomes the **node graph**, the shape the six-node ancestry already prints, because §6 separately refuses a family-tree treatment; and its **Trophy** for Veterans is the one mark §6's allowed list does not name, which the owner chose in the 2026-10-06 task instruction rather than an agent assuming it. `DESIGN.md` §6 is where that ruling belongs permanently, and writing it is the Lore Guardian's, not this file's. `list` (Careers) and `spark` (Skills) are marks for two destinations §44 does not name a row for.
- **Persistence is `localStorage`** (`trainer-desk.nav-rail`, `wide|compact`, default `wide`), deliberately not a third `Preference` key: `Preference::KEYS` is exactly `theme` and `failure_estimate` because PRD US-11 authorises those two, so a stored rail width is a product-scope widening plus a Settings change. The cost is stated rather than hidden: the rail follows this browser, not this Trainer, and it is absent from SCR-SYS-002.
  - *Erratum 2026-10-08: the sentence above held at the time it was written and no longer does. `Preference::KEYS` is now `theme`, `failure_estimate` and `settings` (D18b, the owner's ruling on the plan's §8.6 open question 1). The conclusion it carried is untouched: the rail width is still `localStorage`, because the `settings` blob's own key set (`Preference::SETTINGS_KEYS`) is the PRD US-11 list and a rail width is still not in it.*
- Tests: `tests/Feature/KeyboardPathTest.php` (the wizard inherits the shell without duplicating it; the rail collapses without losing a name; the sticky classes, panel surface and rail hooks; the emoji and preference checks scoped to markup so they cannot fail on the prose that documents the rule), `tests/browser/shell.spec.ts` (the sticky rail, the 236px width, the blue bar, career pill, Help and the 3px inset current rule) and `tests/browser/veterans.spec.ts` (collapse by keyboard, every destination still named and titled, scoped mark counts, the inset rule, the stacked collapsed head, the narrower box, and the choice surviving a reload).
- *Dated note 2026-10-17 (design-contract pass, plan slice 0.7): the wizard's step bar and its leave door, as shipped.* `SetupLayout.vue`'s step nav (`aria-label="Setup steps"`) is the wizard's own sub-navigation, and it is sticky from `md` up (`md:sticky md:top-0` with `md:bg-page`), inside the document flow. Below `md` it scrolls with the page and the shell's mobile bottom bar is the only pinned element; the 2026-10-17 UX audit measured `main`'s 96px bottom clearance clearing it with zero content controls obscured and the only "obscured" focus stops being the bar's own links (`bar.log`, `kb.json`). `Leave setup` rides the step bar's header row beside the `Step N of 6` count, so the way out sits inside the wizard's own frame while the shell nav stays reachable; slice 0.6's note records the marking semantics. The 2026-10-12 wizard audit's "persistent bottom action bar with Back" suggestion remains reference-only: no governing document rules a per-step Back bar, and each step keeps its own write-and-return contract (slice 0.8 records where the saved-data truth lives).
  - *Erratum 2026-10-28 (owner ruling, HFW parity pass).* Two claims in the note above no longer describe the shipped shell: the nav is not sticky (the `md:sticky` classes were removed before this date and `containment.spec.ts` pins the scroll-away behaviour), and `Leave setup` is gone (each step's head-band pair is the only exit, `wizard-actions.spec.ts`). The ruling: the six step chips and their four-mark legend move out of the step body and join `Step N of 6`, Cancel/Back and Continue/next in one **right-aligned toolbar inside `[data-region="hrow-actions"]`, above the rule**, while the title and lede stay left. The HFW draws the chips in `canvas > .stepper` (`career-scenario.html:70-85`), so this is a deliberate structural deviation, recorded as `HFW-OVERRIDE (structure: wizard toolbar)` in `SetupLayout.vue` and asserted by `setup-layout.spec.ts` (descendant of `hrow-actions`, chips' bottom above the rule) and `wizard-parity.spec.ts` on all seven steps.

### 4.19 SCR-VET-003 — Save Veteran

**Purpose.** File a finished career into the Veteran library with the Trainer's own tags and note (PRD FR-G-1, `SCREEN-020`, plan §8's D16 write half). This is the screen that puts a row in `veterans`, and the first caller of `RecordVeteran`; before it landed the library could only ever be empty.

#### Route / Location

`GET /training-runs/{run}/veteran` (name `runs.veteran`) and the write `POST` to the same URI (name `runs.veteran.store`), the pair `runs.inheritance` uses. Run-scoped and `whereNumber`, because a Veteran is a pointer to one career and never a standalone record (`ADR-0010`). Reached from `SCR-CAR-018`'s "What you can do next" and from the library's empty state; entered with nothing typed, it is the wizard's last step in spirit and none in the draft.

#### Layout / Structure

CareerLayout shell → record-only notice → **What this career recorded** (trainee with `lang="ja"`, turns, skills learned, races run, the five stats at the last logged turn, and the Sparks each parent carries, read-only through `SparkChip`) → **Not computed** (factor analysis, legacy value, best use) → the form (**Tags**: five server-labelled suggestion groups as `aria-pressed` chips, then a free-text tag of the Trainer's own, then the chosen customs as removable chips; **Note**: a textarea) → save → NOT IN THIS BUILD.

#### States

| State | Behavior |
| --- | --- |
| Run not Completed | The form is absent. "Nothing to file yet" names the status the run actually holds and links to the run list and the career's Cockpit, because a save button that can only refuse is a worse answer than a sentence. |
| Already filed | The same screen prefills from the existing row and the button reads `Update Veteran`; one run is one Veteran, so a second save rewrites rather than duplicating. |
| No logged turn | Every stat is `N/A` with the reason, never `0` (AGENTS.md §5). Turns, skills and races are real zeros because the counts are counted, not inferred. |
| No parents recorded | "This career records no parents, so it carries no Sparks", beside the Legacy Lab where a parent is chosen. |
| Held figures | Factor analysis, a legacy value and a best use print `N/A` with the `ADR-0020` §3 ruling as the `title`. No recommendation sentence appears in any element or attribute. |
| Tag refused | Field errors for `tags`, `tags.N` and the run-level refusal render with `role="alert"` in a list under the group; the note's error is `aria-describedby` from the textarea. |
| Loading | `Loading…` with `role="status"` while a visit is in flight. |
| Error | `This screen did not load. Nothing was saved; try again.` with `role="alert"`, on a failed or invalid response. |
| Saved | Redirect to the new library row with the flash `Veteran saved: {trainee}.`, so the confirmation is the record itself, not a toast over an empty form. |

#### Implementation References

`Career\SaveVeteranController::{show,store}`, `StoreVeteranRequest` (which owns trimming, case-insensitive de-duplication, the length and control-character bounds, and the Completed refusal as a field error), `RecordVeteran`, `AncestryGraph::{build,SPARK_KIND_LABELS}`, `TrainingRun::stripValues`, `config/uma.php`'s `veteran.suggested_tags`, `components/legacy/SparkChip.vue`, `pages/Career/SaveVeteran.vue`. Tests: `tests/Feature/SaveVeteranTest.php` (16 cases) and `tests/browser/career-save-veteran.spec.ts` (5 cases).

#### Status

**Built, not landed: browser gate owed** as of 2026-10-07 (D16 write half). `tests/Feature/SaveVeteranTest.php` is green (16 cases, 110 assertions) inside the full suite, and `tests/browser/career-save-veteran.spec.ts` is written but has never run, because `npm run build` fails on another session's uncommitted `resources/js/pages/Preferences/Edit.vue:81` and a page absent from the manifest cannot be opened. The completing command, against a scratch database per §4.1 item 7: `npm run build && PLAYWRIGHT_BASE_URL=http://127.0.0.1:8141 npx playwright test career-save-veteran`.

**Dated correction, same day.** The blocker cleared when another session fixed its own file, the build returned
exit 0 and the gate ran on a scratch database at port 8147. All five `career-save-veteran` cases pass. It found
one defect the props tests could not see: `<span lang="ja">` was printing the trainee's Japanese name in
`text-ink-faint`, which `resources/css/app.css:49-53` documents as a non-text token and axe measured at 2.99:1
against the 4.5:1 AA floor; it is now `text-ink-muted`, the value every landed page uses for the same span. This
screen's own gate is therefore green; the slice is still open because `SCR-VET-004`'s is not.

#### Gaps

1. **Favorite, archive and delete are not built.** `veterans` holds no column for any of the three; `SCREEN-021` asks for them and adding one is a stored-shape decision for the schema owner, not a UI slice. The screen says so rather than shipping a control that does nothing, so there is no destructive flow here and no confirmation dialog to test.
2. **A Veteran cannot be named apart from her trainee.** `SCREEN-020` lists "veteran name"; the table stores none, and `ADR-0010` keeps the run's foreign keys as the identity, so the name prints read-only through the run. An independent name is a column.
3. **The suggestions are one list for every scenario.** `config/uma.php` publishes the eighteen words `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md` §24 names; nothing derives a suggested set from the career, because that is a recommendation with the same `ADR-0020` §3 bar as a legacy value.

### 4.20 SCR-VET-004 — Veteran comparison

**Purpose.** Up to four filed careers aligned property by property, recorded values only (PRD FR-G-2, `SCREEN-022`, `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §46).

#### Route / Location

`GET /veterans/compare` (name `veterans.compare`), declared **before** `/veterans/{veteran}` with the binding `whereNumber` — the same pair of decisions `/legacy/compare` records, without which the literal word `compare` reads as a model id. The selection is `?veterans[]=`, so the view is a URL: shareable, reload-safe, no client state to rehydrate.

#### Layout / Structure

AppLayout shell → record-only notice → picker (a `fieldset` of filed careers, checkboxes at 44px, the Compare button inert while nothing is picked) → the table: one `<th scope="row">` per property, one column per career, inside `role="region" tabindex="0"` so the horizontal scroll is keyboard-reachable → NOT IN THIS BUILD.

Properties, in reading order: Scenario, Status, Turns logged, Energy, Fans, the five stats, Skills learned, Races run, the ten aptitude axes, Tags, Note, Legacy read-back.

#### States

| State | Behavior |
| --- | --- |
| Nothing selected | "Nothing selected" says what to do and links to the library, rather than rendering a table of one column of headers. |
| A career with no Legacy read-back | A column like any other. This is the difference from `legacy.compare`, which refuses such a run: here it is usually the career the Trainer came to look at. |
| Fifth career asked for | Refused by `VeteranCompareRequest`, and the picker disables the unchosen boxes at the cap so the limit is a message rather than a failed request. |
| Unrecorded figure | `N/A` with the reason (`title`): no logged turn, no source-published letter, no note recorded. "No tags recorded" is a phrase, not an empty cell. |
| Held rows | Inheritance usefulness, a compatibility calculation and a factor comparison are named once, as absences, never as a per-career score. |
| Refused id | A `veterans[]` value that is not in the library returns as a field error on the picker, not an absent column, so a stale link admits itself. |

#### Implementation References

`VeteranController::compare`, `VeteranCompareRequest::{veteranIds,veteransInOrder}` (which eager-loads once and re-keys to the posted order, because a comparison of the wrong two things reads as a correct answer), `VeteranRow::from`, `Umamusume::aptitudeAxes`, `pages/Veterans/Compare.vue`. Tests: `tests/Feature/VeteranCompareTest.php` (7 cases) and `tests/browser/veteran-compare.spec.ts` (4 cases).

#### Status

**Built, not landed: browser gate owed** as of 2026-10-07 (D16). `tests/Feature/VeteranCompareTest.php` is green (7 cases) inside the full suite; `tests/browser/veteran-compare.spec.ts` has never run, for the same `Preferences/Edit.vue` blocker as `SCR-VET-003`. Completing command: `npm run build && PLAYWRIGHT_BASE_URL=http://127.0.0.1:8141 npx playwright test veteran-compare`.

**Dated correction, same day: gate ran, RED, and the screen was not closed.** On a scratch database at port 8147,
one of the four cases passes on its own terms and the round trip fails. Clicking `Compare` in the picker
navigates to `/veterans`, not to a two-column comparison: `Compare.vue:83-86` calls `router.get` with the key
`'veterans[]'` mapped onto an array, so the parameter does not arrive as `veterans`, `VeteranCompareRequest`
refuses it, and `redirect()->back()` follows the session's previous URL, which is the library. The route, the
URL literal and the `selected` prop are correct; the param key is the defect. Two further cases in that pass were
lost when the scratch server stopped mid-run, and a third measures the picker's `label` row (44px, `min-h-11`)
rather than the native 24px checkbox box, a measurement choice flagged for the owner.

**Dated correction 2, same day.** The owner ruled the key, `{ 'veterans[]': … }` became `{ veterans: … }` at
`Compare.vue:86`, and the re-run (port 8150, scratch `d22.sqlite`, `npm run build` exit 0, server alive at the
end) is **8 passed, 1 failed, exit 1**. The browser now lands on the comparison with both ids — `waitForURL`
reported `/veterans/compare?veterans%5B0%5D=3&veterans%5B1%5D=2` — so the navigation defect above is closed. The
one remaining failure is this screen's own spec: it matches the library href's `veterans[]=N` form, while Inertia
serialises the same array as indexed `veterans[0]=N`, which PHP reads identically. Until that assertion is
loosened, no case asserts the two-column table's contents in a browser, so this row stays **built, gate 8/9**,
not landed. `SCR-VET-003` is landed green on its five cases. Full log:
`docs/research-scratch/SLICE-RECORDS.md` §`## D16-SAVE-VETERAN-2026-10-07.md`.

**Dated correction 3, 2026-10-09.** The condition correction 2 names is met, and by a commit that is not
this pass's: `veteran-compare.spec.ts:98` waits on `/\/veterans\/compare\?/` rather than on one
serialisation, while `:89` keeps the library door's `veterans[]=N` because that href is server-rendered and
does emit that spelling. Both are at `eb2d7e9`. The assertion half is therefore closed. The gate half is
not: no browser re-run has been taken on this tree, and one cannot be until KI-80's single shared scratch
database is fixed, so this row stays **built, gate 8/9** and the two-column table remains unasserted in a
browser. `§3`'s `SCR-VET-004` row still repeats correction 2's failure cause as though it were live; that
line sits inside a concurrent session's uncommitted hunk range, so it is named here instead of edited there.

#### Gaps

1. **No four-at-once browser case.** The cap is refused at the request and asserted in `VeteranCompareTest`; a DOM version would file five careers through the UI to re-check the same rule, so the disabled checkbox is the browser-side evidence.
2. **The skills and races are counted, not listed.** A column per skill or race would make the table as wide as the library is deep; the counts link onward to the career record, which owns the lists.
3. **No ordering of the columns by anything.** `FR-G-4` forbids ranking, so the columns keep the order the URL named.

### SCR-CAR-021 — Unity Cup panel (SCREEN-015)

**Purpose.** Manage scenario-specific team progression (`SCREEN-015`, `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §27, plan §9.1). The §27 first-class Team Panel: team rank with its ladder, the per-stat team grades, the member rows, Spirit with the burst machine, the burst-count bands, Special Training, and the team races. Registered against the two Unity-Cup panel flags; the component's file name is the brief's own and nothing else about it names a scenario (G-33).

#### Route / Location

No route of its own: `ScenarioPanel.vue` (the Cockpit's scenario region, `SCR-CAR-011`) renders it once per ON flag — the `team_race` registration draws the ported race panel, the `team_rank_ladder` registration draws the Team Panel. The `race_calendar` flag draws a note pointing at the left column, because `RunRaceStrip` already renders that calendar and the shell's fallback would have printed a false "cannot draw" beside it.

#### Layout / Structure

One bento grid carries the whole panel, and the DOM order is the reading order: Team Race, Team, Spirit, Team Rank, Unity Cup progress, Team stat grades, Burst count bands, Spirit Burst, Special Training, Team race coverage, Team race shape. Desktop carries twelve tracks and pairs cells into rows that close exactly (Team Race alone; Spirit with Team Rank; stat grades with burst bands; Spirit Burst with Special Training; then coverage beside the shape block as the closing half-and-half row), tablet carries six and pairs differently (Team with Race, Spirit with Team Rank, burst bands full width, Spirit Burst with Special Training, stat grades full width, then coverage and shape each full width), and mobile is one column. The `@3xl`/`@5xl` variants are container queries against the layout container rather than viewport widths, so the shape follows the measure the panel is given, not the window it is shown in. `items-start` keeps every panel at its own content height, so a short panel does not inflate to its tallest sibling and the leftover reads as page margin rather than as a panel that failed to fill. **A panel that renders nothing occupies no cell.** Seven cells are conditional and the condition sits on the grid wrapper, not on the card inside it: Team, Unity Cup progress, Spirit, Spirit Burst, Burst count bands, Special Training and Team race coverage leave the grid entirely when their data is absent, so no row holds a reserved track where an empty card would have been. The three ported references keep their props and copy: `TeamRankGauge`, `SpiritBurstRoster`, `TeamRacePanel` — the same components the run record screen mounts, so the two screens cannot disagree about one fact.

**Dated note, 2026-10-25 (bento reshape).** The paragraph above replaces the description this section carried until now, which read: "Desktop: team cards (rank gauge, ranking bonus, stat grades, member roster) beside the burst regions (Spirit meter, readiness and held-advice sentences, band table, Special Training); mobile stacks the two columns, no horizontal scroll." That sentence described a two-column composition, and the grid behind it was `grid-cols-2` at the tablet band with 4-of-12 cells at the desktop band, which left a short panel stretched to its tallest sibling and an empty slot held open at the row's full height. The reshape is a layout change only: no panel's props, copy, states, provenance or reading order changed, and the DOM order was already the owner's order, so the screen's visual order, tab order and screen-reader order remain the same sequence. Measured on a fresh run, which is the state that exposed the defect: seven conditional panels render no card there, and before the conditions moved onto the wrappers each one still held its tracks, so the row packed its neighbours around a hole. With the conditions on the wrappers the grid holds nine cards, every row closes, and no card carries void below its own content. Measured at a 1440px viewport (the layout container's content box 1054px, so the 64rem band is live) and at 1280px (926px, the 48rem band): rows of one / two / two / two / one and one / two / one / one / two / one / one respectively, with the single part-filled row in each being the pair before the closing block rather than a reserved empty slot. The 2-per-row band runs from a 48rem container up to the 64rem one; below a 48rem container the grid is a single column.

#### Data and provenance

Recorded on the run: the rank letter (`TurnEvents\TeamRankPayload`, the facility level derived through the config mapping), the per-teammate burst states (`TurnEvents\SpiritBurstPayload`), and team race entries with circles and placement (`scenario_slots` rows of kind `team_race`). Configured: the ladder, the circle margin, the burst-count bands (`config/scenarios.php` `spirit_burst_bands`, transcribed from `docs/scenarios/02-unity-cup.md:213-218`), the payout timing, and the two Special Training facts (`team_training_energy_penalty`, `wit_burst_energy_bonus`). The +30 Team Ranking Bonus renders **Estimated** beside Rank S only — the rank the recorded frame shows it at; other ranks pay a figure this corpus does not state. The band table carries one `Estimated` badge and one warning line naming all three publisher conflicts the run report records (§7.4: the Skill Point figures and the payout month; §8.2: whether Extreme Bursts count), and never places this run in a band — the count the bands read is not recorded, and D-223 keeps bursts as states, not counters.

**Not built, on the record.** Burst readiness is not computed: the bands are thresholds, but no Spirit reading has a writer, so there is nothing to set against them — named absence. "Recommended timing" and "projected benefit" are held advice (`ADR-0020` §3) — named absences with the ruling in the `title`; the trigger rule itself is stated (a burst fires on the next Special Training with a teammate whose gauge is full), and nothing beyond it is computed. Per-stat team grades, member stats and roles, current Spirit, Unity Trainings and burst counts, team name, motto and league standing have no writer: each is `N/A` or a named absence. Recording any of them waits on the capture proposal of §7-6, which stays the owner's; the panel is read-only.

#### States

| State | Behavior |
| --- | --- |
| No rank recorded | The gauge's "Rank not recorded" sentence, the ladder rendered as reference, and no +30 bonus claim at all — the bonus binds to a rank, and none exists. |
| Rank recorded | The letter, its derived facility level with the cause named (D-222), and the current rung marked `aria-current="step"`. `widget_values.team_rank` and `header.values.team_rank` carry the same letter, so the header strip, the widget meter and the gauge cannot disagree. |
| Rank S recorded | The one rank the client frame shows a Team Ranking Bonus beside: "All Attributes +30" renders with the `Estimated` badge. Any other rank prints no bonus figure, because the corpus states none. |
| Roster empty | `SpiritBurstRoster`'s own empty state, naming the six states; a recorded roster renders each teammate as a row with the state's glyph AND word (never colour alone). |
| Spirit unrecorded | `N/A` with the reason as the `title`, on a meter whose labelled track renders empty — no sourced maximum, no invented fill. |
| Burst readiness | A named absence: not derivable from anything this build holds. |
| Timing / benefit | Named absences with the `ADR-0020` §3 ruling as the `title`. |
| No team races | The ported panel's margin line ("Aim for at least 3 circles — a margin, not a win condition") and its empty state; recorded entries render with the margin word per entry. |
| Run in a band | Never shown: the band table is reference, and the absence of the run's own position is stated beneath it. |
| Loading / error | None of its own: server-rendered with the page, which carries the `role="status"` and `role="alert"` surfaces (`ADR-0007`). |
| Flag off | The registration does not draw; no renderer output exists for a flag the scenario does not compose. |

#### Implementation References

`CockpitController::teamSection()` and the `team` key of `scenarioSection()` (the uniform shape the pinned key list in `ScenarioPanelTest` names), `resources/js/components/scenario/{UnityCupPanel,RaceCalendarNote}.vue`, the registration block on `ScenarioPanel.vue`, `components/{TeamRankGauge,SpiritBurstRoster,TeamRacePanel}.vue` (unmodified), `ProvenanceBadge` (Estimated), `config/scenarios.php` `unity_cup.spirit_burst_bands` and `burst_payout_timing`, `types.ts`'s `ScenarioTeamSection`. Tests: `tests/Feature/UnityCupPanelTest.php` (6 cases — full team, partial teams, none, the non-team scenarios, a fifth scenario) and `tests/browser/unity-cup-panel.spec.ts`.

#### Status

Built 2026-10-07 (slice E3). `UnityCupPanelTest` 7 cases; targeted 20 passed (583 assertions) across `UnityCupPanelTest`, `ScenarioPanelTest` and `CareerCockpitTest`; `unity-cup-panel.spec.ts` 7 passed and `scenario-panel.spec.ts` 8 passed (15 together, 4.2m) against a `VACUUM INTO` scratch copy on port 8166; `npm run typecheck` and `npm run build` exit 0; Pint run scoped to this slice's files (a concurrent session's half-written test file blocked the whole-suite load mid-hand-off); PHPStan clean on this slice's files; lore-code 115 tree hits with none in this slice's files. The doubt review's three accepted findings are in the artifact (Rank-S-only +30, the three-conflict band caveat, the readiness sentence), and two of this slice's own spec defects (an unsatisfiable exact-text ladder assertion; a keyboard case that asserted nothing) were fixed before this run. The data states a browser cannot reach (populated roster, recorded rank) are covered at props level because no write path exists.

**Dated note, same day (follow-up review).** One red browser gate was found on this slice's account and cleared by it: `career-cockpit.spec.ts:107` asserted no RECOMMENDED marker page-wide, and `getByText` matches case-insensitively as a substring, so the assertion matched this panel's absence sentence "Recommended timing and projected benefit are not built" rather than the grid's marker. A probe run proved it (`recommendedKeys` empty, the advisor's refusal printed, the only matching node the panel's prose). The assertion is now scoped to the Actions region, the same way the ranked case in that file already scopes itself, and the file re-runs 7 passed; E4 met the identical collision in its own rotation-absence copy and scoped it the same way, which is the durable note for later slices: **panel prose naming a held field will collide with any page-wide word assertion on this screen.**

#### Gaps

1. **No write path for team rank or burst states.** The structured payloads ride `turn_events` but no Form Request or screen records them (the "own Requests" line in `StoreTurnEventRequest`'s docblock is aspirational). Until the §7-6 capture proposal is ruled on, the panel is a read-only mirror of what the run screen's payloads hold, and the browser suite can only exercise absence states.
2. **The browser cannot see a populated roster.** A consequence of gap 1, not a test gap: the roster's glyph-and-text rows, a recorded rank and a recorded team race are asserted in `UnityCupPanelTest` at props level. If the owner rules a capture path, the browser cases follow it.
3. **The +30 bonus is one number with an inference attached.** The corpus saw it beside Rank S only, and its binding to the rank rather than the league standing is inferred from screen position; it renders `Estimated` and only for that rank, because a figure for the other rungs would be invented. A source that states the rule would move it to Confirmed and widen the gate.
4. **One registry Map serves both chains.** `registry.ts` keys widget renderers and panel renderers in the same Map, so a matrix that ever names a widget exactly like a registered panel flag (`team_race`, `team_rank_ladder`, `race_calendar`, `career_goals`) would resolve the panel component against the narrow widget props and throw inside the render. No scenario declares that today, and the fix belongs to the shell owner (two Maps, or a prefixed key), not to a panel slice.

### SCR-CAR-022 — Trackblazer panel (SCREEN-016)

**Purpose.** Manage Trackblazer-specific resources (`SCREEN-016`, `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §28, plan §9 E4): Grade Points, Shop Coins, the Pro Shop catalogue and its purchase write, rival races from `RaceCatalogSlot`, the points-league finale (`finale.kind === 'points_league'`, `finale.races === 3`), and the epithet routes checklist. The component file name is the brief's own (`TrackblazerPanel.vue`) and the brief's other two retired reads (`x-grade-point-meter`, `x-shop-panel`, `x-epithet-checklist`) ported here for behaviour parity; nothing about the component names a scenario or label (gate G-33, D-240).

#### Route / Location

No route of its own: `ScenarioPanel.vue` (the Cockpit's scenario region, `SCR-CAR-011`) renders `TrackblazerPanel.vue` once per ON flag — `grade_objectives`, `shop` and `epithet_routes`. The Cockpit's action area (`SCR-CAR-011`) gains a single "Shop" button when `scenario.shop !== null` (Trackblazer only), which scrolls the Shop region into view and focuses its heading (WCAG 2.4.11).

#### Layout / Structure

Three regions, each mounted by name:

- **Grade Point** (`grade_objectives` mount): a working-toward line, a numeric-and-bar meter (the bar labelled), the surplus / remaining text, the ladder as an ordered `<ol>` with a row per period carrying `name`, `required`, and that period's own `earned` (no running total — D-232, no two deadlines share), and the rival-race list from `RaceCatalogSlot::forScenario('trackblazer')` as facts only.
- **Pro Shop** (`shop` mount): the rotation countdown with `countdown not recorded` for an absent `shop_resets_in`, the catalogue list in config order, the recorded purchases list, the purchase form posting to `runs.purchases.store`, the spend-total line, and "Shop Coins: not yet recorded" with the no-earning-side-writer reason in the copy.
- **Epithet routes** (`epithet_routes` mount): the checklist as `<li>` rows, each carrying the route, the epithet, the state pill (glyph plus word; never colour alone, plan §13 Selective Attention), the reward, the outstanding named races, and a final line citing the points-league finale and the named absence for "Twinkle Star Climax" (§7 conflict row 31).

#### Data and provenance

Recorded on the run: turn_events carrying `ShopPurchasePayload` (item, cost, effect) for purchases, `current_objective_index` (nullable 1-based) and `race_entries.grade_points_earned` for Grade Points, and `race_entries.scenario_slot_id` for the seen-titles the epithet checklist compares. Configured: `trackblazer.shop_items` (transcribed verbatim from `docs/research-scratch/SCENARIO-PUBLISHER-REFERENCES.md` "Full Shop Item List", GameTora), `trackblazer.epithet_routes` ("Epithets (Race Route Bonuses)", uma.guide, post 2026-07-01 rework), `trackblazer.grade_objectives.standard` plus `grade_objective_labels`, `trackblazer.shop` (`rotation_turns`, `max_copies_per_item`, `locked_until_debut`), and `trackblazer.finale` (`kind`, `races`). The grade-point ladder selects its track from the trainee's own aptitude letters through `App\Services\Career\TrackblazerVariant` (2026-11-13): a dirt-leaning or limited-turf-range trainee gets that track's figures, an ambiguous reading keeps the ambiguous classification and renders the standard track with its reason printed, and an unrecorded aptitude set stays unclassified on the standard track rather than becoming a guessed variant.

**Not built, on the record.** "Recommended Purchase" is named absent: the rotation is not modelled (plan §3 knowledge groundings), and a "best value" sort, a default selection, or any row-level highlight would state a state of a lineup this tool cannot see (D-256). Shop Coins balance is named absent: no earning-side writer exists (`shop_coins_by_placement` is config-only and the per-rotation yield is not stored). The official finale name is a named absence with `title` citation citing §7 conflict row 31. Per-stat team grades, member stats and unity-training/burst counts are team concepts Trackblazer does not compose. The "Twinkle Star Climax" string is never printed anywhere on this slice.

#### States

| State | Behavior |
| --- | --- |
| Period not reported | "No period reported" sentence; the bar stays empty; the surplus line states the meter has no target to measure. `unassignedCount` races print a separate sentence ("results have no period entered against it, so none of them counts toward any total below"). |
| Period recorded, no races logged | The bar is empty; "not yet recorded" copy with the season caveat ("no races are logged for this run"). |
| Period recorded, races logged but unpriceable | The bar is empty; "not yet totalled" copy with the unpriced count, never a running total. |
| Period recorded, total met | The bar fills to the requirement; the line carries `earned / required · remaining to go` or `· over the objective` once surpassed; the surplus line names "Surplus does not carry over", not bankable. |
| Rotation unrecorded | "countdown not recorded" sentence; the form still accepts a purchase. |
| No purchases | The empty-state copy "No purchases recorded for this run"; catalogue and form still render. |
| Off-catalogue item post | Field-bound error on `item`, `aria-describedby="purchase-item-error"`; the page comes back with `role="alert"` reading the per-field message. |
| Wrong price post | Field-bound error on `cost`. |
| Held-copies cap exceeded | Field-bound error on `item` ("You already hold N of M copies…"). |
| Epithet `unverifiable` | Distinct rendering path, never folded into `open` (D-220, D-256): the state pill shows `?` plus the word "Unverifiable", the sentence is "<em>aggregate condition</em>, which this surface cannot read". |
| Cockpit Shop jump | Trackblazer-only: a button under `ActionGrid` scrolls and focuses `#trackblazer-shop-heading` (WCAG 2.4.11). Non-Trackblazer scenarios render no Shop affordance. |
| Loading / error | None of the panel's own: server-rendered with the page; `role="status"` and `role="alert"` live at the page level (`ADR-0007`). |
| Flag off | The registration does not draw; no renderer output exists for a flag the matrix does not turn on. |

#### Implementation References

`CockpitController::gradeSection()`, `shopSection()`, `epithetSection()`, `rivalSection()` and `finaleOfficialTitleAbsence()` build the payload that `scenarioSection()` returns; the keys are part of the ScenarioPanelTest pin (plan §9 E4 part 2). `resources/js/components/scenario/TrackblazerPanel.vue` branches on the flag key in `props.name`, never on a scenario name. The Cockpit's "Shop" jump lives on `resources/js/pages/Career/Cockpit.vue` (a `jumpToShop` helper, `hasShop` computed). Types in `resources/js/types.ts`: `ScenarioPanelSection` carries five Trackblazer-specific nullable keys, three new interfaces (`TrackblazerGradeSection`, `TrackblazerShopSection`, `TrackblazerEpithetSection`). Tests: `tests/Feature/TrackblazerPanelTest.php` (10 cases — Trackblazer exposure, catalogue order, no-`recommended` audit, recorded purchase read-back, off-catalogue refusal, wrong-price refusal, held-copies cap refusal, non-trackblazer uniform shape, grade ladder with no invented totals, points-league finale + Twinkle Star Climax absence citation) and `tests/browser/trackblazer-panel.spec.ts` (keyboard path, purchase round-trip, validation error tied to input by `aria-describedby`, epithet glyph+text, 44px sweep, 320px reflow, axe A+AA scoped to `#app`).

#### Status

Landed 2026-10-07 (slice E4). Slice plan at `docs/research-scratch/PLANS-AND-BRIEFS.md` §"E4 — Trackblazer scenario panel (SCREEN-016), 2026-10-07". Hand-off: targeted **`TrackblazerPanelTest` 10 passed (127 assertions)**, **`trackblazer-panel.spec.ts` 10 passed (6.0m)** against the shared `:8127` server, sibling re-runs green (`scenario-panel.spec.ts` 8 passed, `ura-panel.spec.ts` 10 passed, `unity-cup-panel.spec.ts` 7 passed), full Pest suite **1541 passed / 2 skipped (26600 assertions)** before the layout cap, Pint clean, `vendor/bin/phpstan analyse app/Http/Controllers/Career/CockpitController.php app/Http/Requests/StoreShopPurchaseRequest.php app/Models/TrainingRun.php --no-progress --memory-limit=1G` `[OK] No errors`, `npm run typecheck` exit 0, `npm run build` exit 0 with `Cockpit-D-WiUHWv.js` 53.65 kB, `composer lore` and `composer lore-code` clean on E4 files.

**Two decisions the panel makes that the test surface holds.**

- The rival list caps at eight rows (Miller's Law, plan §13). The Junior-Year seed's 50+ entries pushed the page over WCAG 1.4.10 reflow at 320px; the Race Database screen shows the full set, and the panel's "First 8 of N catalogued races. The full set is on the Race Database screen" line names the cap.
- The grade bar renders only when a period is reported (design-2.0 §49 absent-is-text-only). The browser case asserts the no-period sentence, not the bar; this is the same trade-off E3 made for the Spirit meter.

**Two test-side findings the browser pass produced and tightened in place, not cut.**

- A tampered item value reaches the boundary through a `<datalist>`-backed text input rather than a `<select>`. The Form Request is the authority; the option list was a convenience.
- "No `Recommended` text" scopes to "Recommended Purchase" card / heading / accessible image name, because the panel's own rotation-absence copy carries the word as a negation.

#### Gaps

1. **The browser cannot see a populated roster of purchases or grade rows.** A consequence of the panel's write path going through `runs.purchases.store` and the grade write through `race_entries.grade_points_earned`. The browser suite exercises the empty + keyboard paths; populated states are asserted at props level because no in-browser seeding harness exists.
2. **No catalogue rotation flag exists.** The component contract reserves space for `sale` and `limited` per-row flags, but the matrix does not carry them and no rotation writer exists. Adding a rotation would unblock the flags without a component edit (gate G-33).
3. **Shop Coins balance is permanently `not yet recorded`.** The earning side of the shop economy is not stored today (`shop_coins_by_placement` is config-only). A `TurnEvents\ShopCoinAwardPayload` model would let the panel render a balance, but D-232's "unspent coins die with the run" still applies.

### SCR-CAR-023 — Scenario Race Planner

`GET /training-runs/{run}/races/planner` name `runs.races.planner`, `App\Http\Controllers\Career\RacePlannerController`. SCREEN-017, plan §9 E5. The whole calendar, grouped, with the races the Trainer picks compared side by side. It descends from the run's own URL the way the Cockpit does, and it is **read-only except one write it does not own**: each card's `Enter Race` posts to the existing `runs.races.store` and its `StoreRaceEntryRequest`, so no second race-write route exists.

Reached from the Race Decision screen's "Plan the whole calendar" door (`SCR-CAR-013`), and by URL. A screen reachable only by URL is a defect (D14's finding on `runs.timeline`), which is why the door exists.

#### Layout / Structure

`CareerLayout` → the position being planned from → the held figures → the deadlines region → the four groups, each one `components/career/RacePlanList.vue` rendering a heading, its rule, and either `components/career/RaceCard.vue` per race (D10's card, reused) or its named empty state → the reward comparison, a real `<table>` with one `<th scope="row">` per property and one column per selected race (design-2.0 §46) → the target alignment, the same columns with plain words.

#### The four groups, and the rule each is built by

One query over `race_catalog_slots` (`scopeForScenario`, ordered by year, turn, sort_order) with the run's own `raceEntries` eager-loaded, partitioned by two citable facts: `is_mandatory`, and `RaceCatalogSlot::isAtOrBeforeTurn()`, which is the single owner of the position comparison (`ADR-0015`), so this screen and the run race strip cannot disagree about whether a turn has arrived.

| Group | Rule | Empty state |
| --- | --- | --- |
| Mandatory races | `is_mandatory = true` (7 of 410 rows) | "No mandatory race is on this scenario's calendar." |
| Upcoming races | not mandatory, and the turn has not arrived | named, or the position sentence when no turn is logged |
| Optional races | not mandatory, the turn has arrived, and the run recorded no entry for it | named, or the position sentence when no turn is logged |
| Rival races | **none.** No column marks a rival race | the absence names why, with the corpus citation |

A reached race the run has already entered is left out of every group: the run screen's race panel owns the history, and the same row in two groups reads as two races.

#### The reward comparison and the alignment

Ten rows, in one order for every race: Grade, Distance, Distance band, Surface, Fan gate, Fan gain, Reward, Skill Points, Grade Points, Shop Coins. Five of them and Grade Points have a source behind them; Fan gain, Reward, Skill Points and Shop Coins are `N/A` with a `title` naming the missing column, and Grade Points is filled by `TrainingRun::gradePointsForTier()`, which returns null unless the run's own scenario entry defines a `grade_point_by_grade` table — so the cell is driven by config presence and never by a scenario name (gate G-33).

The alignment compares the race with the run's recorded `BuildTargetPayload` on distance band, surface and running style, in plain words: `Matches`, `Does not match` or `Not recorded`, never a score and never a percentage, with the `ProvenanceBadge` `calculated`. A running style is the trainee's aptitude and no column holds a per-race one, so that row is always `Not recorded`. A run with no target records nothing and the section says where the target is entered.

#### The held figures, and the promise not made

`Win probability: N/A` and `Expected risk: N/A`, each with a `title` naming the `ADR-0016` blocker. The brief's recommendation block is not built and no LOW / MEDIUM / HIGH wording appears. The deadline region states the next uncleared mandatory race and its turn, and raises the Level 1 `AlertRow` (E1's component, `tone="critical"`, glyph plus word) when `isAtOrBeforeTurn()` says that obligation's turn has arrived. It never claims "no critical training deadline will be missed": that is a promise about the whole career, which this tool cannot make.

#### States

| State | Behavior |
| --- | --- |
| Empty (no scenario) | One sentence naming the missing scenario, why it matters (no calendar to plan against) and what to do (choose one on the run screen). The four groups do not render at all. |
| Empty (no turn logged) | The mandatory group still renders, because an obligation does not need a position; the two position groups carry the sentence saying no turn has been logged, so neither claims a race is "ahead". |
| Empty (a group, with a calendar) | Each group states its own absence rather than drawing a blank region, and the rival group always states its own because no column marks a rival race. |
| Truncated | A position group lists at most eight rows, and the cap is named with the full count and a pointer at the Race Database screen. A list that stopped silently would read as a complete calendar that happens to hold eight races. |
| Nothing selected | The comparison says what to do rather than drawing an empty table; a comparison needs two columns to be a comparison. |
| Loading | Page-level (ADR-0007): `role="status"` "Loading…" while a visit is in flight. Each card's `Enter Race` carries its own "Entering…" label, because that write is user-initiated. |
| Error (a visit failed) | `role="alert"`: "That screen did not load. Nothing was saved; try again." Inertia's `invalid` and `exception` are both cancelable and return `false`, so this is the single surface. |
| Error (a refused write) | The `role="alert"` inside the card's drawer printing the first message `StoreRaceEntryRequest` returned. Nothing was written. |
| After a successful write | `storeRace()` returns to the page the form was posted from, so entering a race from here stays here; the flash banner names it. |

#### Gaps

1. **Rival races have no source.** The corpus says rival appearance is random and bounded by the trainee's aptitude array (`docs/scenarios/03-trackblazer.md`; `docs/research-scratch/DESIGN-CORPUS.md` records that a rival at a distance she is D-rated in is impossible), and no column marks one, so the group renders a named absence rather than listing races the client might never mark. A rival marker column would unblock it without a component edit.
2. **"Optional" is the brief's word, and the plan defines it.** The group is "not mandatory, the turn has arrived, nothing recorded", because that is the only reading that does not overlap the other two. Whether that is the intended set is an owner question, recorded in the slice plan.
3. **A position group caps at eight rows.** The full calendar is ~1.6 MB of props and `php -S` is one process, so the payload is paid on every request; eight is the ceiling E4's rival list already uses, and the truncation is named. A career-year filter or a paginator is the upgrade path.
4. **`Skip` records nothing.** As on `SCR-CAR-013`: the card's link returns to the run screen, and the run screen's race panel offers the `Skipped` status. `ADR-0003`'s grain and this screen's deferral are recorded in `SCR-CAR-013`'s gaps, not re-decided here.
5. **Axe coverage is in `tests/browser/career-race-planner.spec.ts`** through the shared `tests/utils/accessibility.ts` builder, which scopes every scan to `#app` (KI-63).

#### Implementation References

`RacePlannerController`, `RaceFacts` (the ten-field list, shared with `RaceDecisionController` so the two screens cannot drift), `RaceCatalogSlot` (`is_mandatory`, `isAtOrBeforeTurn`, `hasFanGate`, `hasMaidenGate`, `distanceLabel`, `yearLabel`, `turnNumber`, `scopeForScenario`), `RaceEntry` (`placementOrdinal`), `RaceEntryStatus`, `TrainingRun::{nextTurnToPlay,hasScenario,scenarioKey,buildTarget,gradePointsForTier}`, `BuildTargetPayload`, `StoreRaceEntryRequest` (the reused write), `pages/Career/RacePlanner.vue`, `components/career/RacePlanList.vue`, `components/career/RaceCard.vue`, `components/scenario/AlertRow.vue`, `components/ProvenanceBadge.vue`, `layouts/CareerLayout.vue`. Tests: `tests/Feature/CareerRacePlannerTest.php` (the four groups and their rules, a recorded entry moving a race out of the optional group, the ten comparison cells present and absent, Grade Points from the config table, the three alignment words, no target, the held pair naming `ADR-0016`, the next obligation and the Critical alert, the two calendar absences, the group cap, and the no-percentage assertion) and `tests/browser/career-race-planner.spec.ts`.

#### Status

Implemented 2026-10-07 (slice E5).

### SCR-CAR-024 — Our Grand Concert baseline strip (SCR-017)

**Purpose.** Give the fourth `[Global]` scenario a surface that states only what a source holds. Its
every panel flag is off, so the panel region has nothing to mount and draws its baseline strip instead:
the scenario's name and documentation state, the five published stat caps, the scenario's own one-line
reason no panel is drawn, and what the advisor does and does not do here (plan §9 E6, `D-241`, gate
G-41). The brief's name for this surface is `SCR-017`, which is **not** `SCREEN-017` (the Scenario Race
Planner, `SCR-CAR-023`); `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §29's "Grand Concert (basic tracker only, advanced advisor
limited)" is what the strip implements, and the brief's fuller panel is deliberately not built.

#### Route / Location

No route of its own. `ScenarioPanel.vue` (`SCR-CAR-019`, mounted in the Cockpit's scenario region,
`SCR-CAR-011`) draws it in the branch where no panel flag is on. There is no flag to register against,
because "every panel off" is the absence of a flag rather than a flag's value, and the strip is
therefore config-driven: a fifth scenario that leaves every flag off reaches it for one config entry and
no component edit (gate G-33, `D-240`).

#### Layout / Structure

One region, in this order:

- the scenario's label and `ScenarioStatusBadge`;
- the ruleset `N/A` line and its `title` (E1's own, unchanged);
- the **published stat caps** as a table of five rows, one per stat in `config('scenarios.stat_order')`,
  each carrying `base`, `bonus` and `cap` as three separate cells. The header carries a `ProvenanceBadge`
  reading **Confirmed** with a `title` naming `config/scenarios.php`, and the matrix's verification date
  beside it. Drawn only for a scenario the run declared;
- the scenario's **own reason** its panels are off, as an `AlertRow` with a `ProvenanceBadge` reading
  **Unknown**, whose `title` names the file the reason is recorded in. The generic "no panels of its own"
  sentence renders only where the entry declares no line of its own, so the two never print twice;
- the **advisor-scope** line, `recommendations_absence`, saying no scenario advice is offered and the
  advisor ranks the turn being decided.

#### Data and provenance

Configured: `our_grand_concert.cap_bonus` (Speed 400, Stamina 100, Power 100, Guts 300, Wit 100) over
`base_cap` 1200, which is the 1600/1300/1300/1500/1300 the plan §3 row records as corroborated
2026-10-05 by two independent sources; `verified_at` (2026-09-27), labelled a verification date and not
a fetch date; and the entry's own `panel_absence` and `panel_absence_title` display strings. `cap` is
read through `ScenarioCaps::forRun()`, the single owner of the base-plus-bonus arithmetic (`ADR-0015`),
so the strip and the header's stat bars cannot disagree about a ceiling. Recorded on the run: nothing
the strip adds — the scenario's own widgets are empty for this scenario (its `widgets` are the baseline
three, subtracted), and the run's tracked values are the header's figures above.

#### States

| State | Behavior |
| --- | --- |
| Rendered | Every panel flag off, the run declared: the label, the partial badge, the caps table, the scenario's own reason and the advisor-scope line. |
| Finale state | `FinaleReader::forRun()`'s three answers, printed as one line beside the advisor-scope line: `not yet reached`, `reached; no outcome recorded`, or `completed — <outcome>` with the placement and turn where recorded. Renders only where the scenario's calendar carries a finale; a scenario with none emits no key rather than a null. |
| No panel of its own | The generic sentence renders only when the entry declares no `panel_absence`; the specific reason replaces it rather than joining it. |
| Run declared no scenario | The caps table and the absence line do not render. The strip keeps E1's wording for an undeclared run, because lending it the baseline entry's caps would state a composition nobody chose. |
| Caps unrecorded | Not reachable: `config/scenarios.php` is the source and it carries a `cap_bonus` for every entry. A missing row is a config failure, not an empty state. |
| Loading / error | None of its own: server-rendered with the page, and the region has no user-initiated async action (`ADR-0007`). |
| Held | No song, lesson, Performance Token or other unmeasured mechanic appears anywhere in the payload or the markup. The mechanics are sourced in `docs/scenarios/07-grand-concert.md`; the client's own screen text is not measured, and the strip says that rather than rendering the guide. |

#### Implementation References

`CockpitController::scenarioSection()` (the badge line reads `partially_documented`, per the owner's
2026-10-07 ruling at plan §4.1 item 6) and its `capsSection()` helper; `ScenarioCaps::forRun()`;
`config/scenarios.php` `our_grand_concert.{panel_absence,panel_absence_title}`;
`resources/js/components/scenario/ScenarioPanel.vue` (the every-panel-off branch);
`resources/js/types.ts` (`ScenarioPanelSection.caps`, `.panel_absence`, `.panel_absence_title`). Tests:
`tests/Feature/GrandConcertPanelTest.php` (the every-flag-off G-41 property, the five cap rows against
`ScenarioCaps`, the source citation, the unmeasured-mechanic floor, the absence declared on one scenario
only, and the fifth-scenario strip) and `tests/browser/grand-concert-panel.spec.ts` (the badge text, the
caps table, the two provenance badges, the honesty sentence and its `title`, the 44px sweep, the 320px
reflow and the axe A + AA scan scoped to `#app`).

#### Status

Built 2026-10-07 (slice E6). Slice plan at `docs/research-scratch/PLANS-AND-BRIEFS.md` §"E6 — Our Grand
Concert baseline strip (SCR-017), 2026-10-07". Three of the dispatch brief's premises did not hold on
this tree and are corrected in that plan: `documented` reads `true` rather than `false`;
`docs/scenarios/07-grand-concert.md` is a sourced guide rather than a stub, so the brief's sentence
about the corpus was not printable; and the badge key was the owner's ruling, not a slice's.

#### Gaps

1. **The badge's key is uncommitted with D17.** `partially_documented` and the Scenarios database screen
   that reads it are in the same working tree and are not in `HEAD`. If D17 is reverted the badge falls
   back to `Documented` and this screen's browser case goes red. Owner call: land D17 with or before E6.
2. **The caps render twice on one screen.** The header's stat bars and this strip both print the same
   ceilings. That is deliberate (G-41's own wording is "baseline strip plus known caps"), and dropping
   either is a later decision rather than an oversight.
3. **The strip is the extension point, and it is one config key.** When the client's own strings are
   captured, the scenario gains surfaces by a config edit plus new widget renderers, never by editing the
   strip: a widget key reaches `ResourceMeter` or a registered renderer through the existing chain, and a
   flag reaches the registry. `panel_absence` is what should be dropped at that point.

### 4.21 SCR-SYS-011 — Sources reference

**Purpose.** Name, per dataset, where a catalogue row was read from and how to re-check it (FR-C provenance, §48). Read-only: the view prints the sources the pipeline recorded and invents none.

#### Route / Location

`GET /database/sources`, name `database.sources` (`App\Http\Controllers\DatabaseController::sources`). Reached from the Database hub's area list.

#### States

Each dataset row prints its source body, the anchor date the body was captured, and the re-check instruction. A dataset with no recorded source prints the absence with its reason rather than an empty row.

#### Tests

`tests/browser/database.spec.ts` covers the hub and its children, including this view.

### 4.22 SCR-CAR-025 — Career Snapshot: entry

**Purpose.** A second door beside the wizard's: a career already under way enters at its own position and current state instead of replaying scenario, trainee and build steps (plan Phase 4 step 3, FQ-16=A).

#### Route / Location

`GET /career/snapshot`, name `career.snapshot` (`App\Http\Controllers\Career\SnapshotController::entry`).

#### States

Read-only. The screen states the position it will enter at; nothing is written until `POST /career/snapshot` (`career.snapshot.store`) commits. A refused or stale submission returns to this screen with its errors attached to the field that failed.

#### Tests

`tests/browser/career-snapshot.spec.ts`.

### 4.23 SCR-CAR-026 — Career Snapshot: setup

**Purpose.** Edit the position and current state the entry screen reads, on their own screen, so the entry stays a reading rather than a form.

Review parks a draft. Keep the entries during interruption and allow retry. Only a matching returned draft may proceed to recording.

#### Route / Location

`GET /career/snapshot/setup`, name `career.snapshot.setup` (`SnapshotController::setup`).

#### States

Prefilled from the request the setup step carried, and validated by `StoreSnapshotRequest` — the same Form Request the review and store steps use, so the three screens cannot disagree about what a valid snapshot is.

**Setup position readout (source-level correspondence, added 2026-12-10).** This screen renders a readable position summary beneath the position controls: `Setup.vue:149` reads `props.position_labels[`${career_year}:${career_month}:${career_phase}`] ?? null` from `position_labels`, declared at `:55` and shipped by `SnapshotController.php:107` from `CareerCalendar::turnIndexFor` and `CareerPositionLabel::forTurn`. The derivation stays server-side; no turn formula is computed in the frontend. An incomplete selection renders absence, never a guessed turn. _Rendered acceptance is OUTSTANDING, gated on #294; this row records source-level correspondence only, and no visual behaviour is accepted._

#### Tests

`tests/browser/career-snapshot.spec.ts`.

### 4.24 SCR-CAR-027 — Career Snapshot: review

**Purpose.** The last read before the snapshot is stored: the whole position and state in one place, with the commit affordance beside it.

Block repeat activation while recording. Focus refusals. A changed draft requires a fresh review. After uncertain delivery clear acknowledgement and check Careers before recording again.

#### Route / Location

`GET /career/snapshot/review`, name `career.snapshot.review` (`SnapshotController::review`). The write is `POST /career/snapshot` (`SnapshotController::store`), which redirects into the run.

#### States

Complete and refused. A refusal re-renders this screen with the stacked error list, and no run is created.

**Scenario full-label subtitle (source-level correspondence, added 2026-12-10).** The screen renders the scenario's full label as a subtitle under the heading: `Review.vue:142-143` prints `props.scenario_full_label` inside a `v-if`, carrying `data-scenario-full-label`; the prop is declared at `:39` as `string | null` and shipped by `SnapshotController.php`. A null label renders nothing rather than an empty subtitle. _Rendered acceptance is OUTSTANDING, gated on #294; this row records source-level correspondence only, and no visual behaviour is accepted._

#### Tests

`tests/browser/career-snapshot.spec.ts`.

### 4.25 HFW parity pass — per-screen state deltas (2026-10-30)

This is a dated delta record, not a rewrite of the screen blocks above. Each row names what changed on
that screen during the parity pass, the commit that carries it, and the state it introduces or retires.
A screen not listed did not change. Read the row against its own screen's block above, which remains the
authoritative description of everything the pass did not touch.

| Screen | Route | Change and state | Commit |
|---|---|---|---|
| SCR-REV-002 review detail | `GET /review/{id}` | The verdict control is a **savebar**: a `role="status"` line reading "Not yet answered" until a verdict is picked, then "Reject this match" and "Confirm this match" as the two answers. `CandidateForm` takes `variant: 'row' \| 'savebar'`; the queue renders **no** form, so `savebar` is the only consumer in the app. The best-match card states the proposed record's maximum rarity as a neutral pill, or "Not recorded" in words. The other-costume row offers "Use this" as an action rather than a state label. Head action "Back to queue". | `153169bc`, `ecfff488` |
| SCR-VET-001 veterans library | `GET /veterans` | Head-level **Compare** door. The factor-grade facet stays absent and the page states why: `ADR-0020` §3 with `PRD FR-G-4` authorise the library as recording and ban derivation, so a grade column would derive an outcome the rule forbids. The Factors table is refused on the same clause. | `a936d59d` |
| SCR-LEG-002 legacy builder | `GET /legacy/builder` | A **preview card** in the wizard's "Projected start" shape, and a **savebar** with "Unsaved legacy", Discard, and one primary save. The wireframe's `+32` / `1432` preview figures stay refused (same ADR clause; `Career/LegacySelect.vue:29-30,435-437,442-444` already refuses them in place). **Open:** the keybox requires one-pick parent radios and the builder still takes free-form parent entry — KI-135. | `384cd054` |
| SCR-CAR-005 preflight | `GET /career/preflight` | "What this scenario asks" prints the scenario's **own** rules from `config/scenarios.php` (repetition, fan gates with both surfaces, finale targets by distance) rather than prose. The warning pill stays unwired: its removal was deliberate at `PreflightController:111-113`. | `445288d9` |
| SCR-CAT-001 catalog | `GET /catalog` | Three facets added — **Surface**, **Distance**, **Running-style** — filtering on the `aptitude_*` columns rather than on grades, with the vocabularies exposed as constants so the schema, the rule and the test read one list. Contract-tested first per `ADR-0018`; an unknown value is refused onto the canonical URL. The facets are folded into the cache key, so an absent facet keeps the byte-identical old key and no invalidation is needed. | `1154ddf8` |
| SCR-CAT-002 catalog detail | `GET /catalog/{id}` | **Unchanged, by evidence.** The ★4 / ★5 / Total columns are refused: no base, stat or total column exists in any table (only `release_status` matched a `%stat%` probe). The page already documents the absence ("Not recorded" cells plus a note). | — (dropped) |
| SCR-SUP-001 support cards | `GET /support-cards` | Filters now read **Type before Rarity**, which is the wireframe's order; the in-code comment that claimed the old order was the wireframe's is corrected with it. The scope line still names one server. | `d6a27620` |
| SCR-SUP-002 support card detail | `GET /support-cards/{id}` | New state: **"Add to a deck"** as the page's only filled action, opening `/career/setup/deck` (which renders its six empty slots when no draft exists rather than redirecting, `DeckSelectController:66`). The unused state is a **labelled row carrying a neutral "Not used" pill**, not a bare sentence. The where-used link points at the run's cockpit, which is its own door; `runs.show` is the compatibility doorway that redirects. | `d6a27620` |
| SCR-SKL-002 skill detail | `GET /skills/{id}` | The hint ladder now opens at the wireframe's **None / 0%** row (7 rows, not 6). A **Related** card carries the one count this schema can answer — skills sharing the row's exact stored `condition_groups` — and states "Not recorded" for the two class-code rows, for the class-code row of the engine table, and for "In your runs": no table carries a class code, and none stores a per-run hint level. No price is derived (ADR-0011, ADR-0029). | `3ee9d709` |
| SCR-DB-004 Database races | `GET /database/races` | The **filter row** the wireframe draws and the lede promised: Search (matches `title`), Grade (`tier`), Surface, Distance (`distance_band`), Clear. Each facet reads a column the table already prints. The controller's "no facet" ruling was stale and is replaced. `totalCount` stays the whole calendar, not the answer's size; the chosen facets are echoed so a picker never resets to "Any". | `479a1cbb` |
| SCR-DB-004 Race catalog, 2026-11-20 | `GET /database/races` | Name, grade, distance and fan-requirement headers sort the complete filtered set before pagination. The active header carries `aria-sort`. Missing numeric values sort last. Calendar order remains the default. Ordering preserves name, grade, surface and distance-band filters. The 1,400 m conflict links to Race reference, which also contains the band and payout tables. | `Database/Races.vue`, `tests/browser/database.spec.ts` |
| SCR-DB-008 Database sources | `GET /database/sources` | New state: the **"Matrix verified <date>"** banner, read from `config('scenarios.verified_at')` — the same value the Scenarios page prints, so two screens cannot disagree about a recorded date. It states verification, not freshness. | `479a1cbb` |
| SCR-DB-007 Database sparks | `GET /database/sparks` | The Blue table gains the wireframe's **"Per two parents"** column, computed as `amount * 2` from each row's own amount rather than typed as a second figure. The column header stays **"Value"**, not the wireframe's "Cap added": three of the four rows are the starting stat the spark pays and only the inherited row touches a cap (the DM-3 correction this page already records). The table now takes its accessible name from its own heading, which it did not have. | `658f1a1a` |
| SCR-SYS-012 help | `GET /help` | The tag legend renders through the shipped `.trust-calculated` / `.trust-estimated` / `.trust-unknown` primitives instead of one flat `.tag`, so the three levels are visually distinct on the page whose job is distinguishing them. The meaning sentences are unchanged. | `4c360b7e` |

**Standing rule recorded in `AGENTS.md` §9 by this same pass.** Every flow a user completes needs a spec
that walks it end to end; a page spec is not a substitute. Flow coverage is now **3 of 5** after the
2026-10-30 re-baseline of `full-career-journey.spec.ts` (`83105a45`, closing KI-139):
`wizard-flow.spec.ts` and `full-career-journey.spec.ts` are both green in session-private pairs; the
two remaining gaps are snapshot, import and save-veteran, which have page-level specs only. The walk
was **1 of 5** at the end of the 2026-10-28 pass, when `full-career-journey.spec.ts` was red and
peer-owned (KI-136).

**Withdrawn after re-measurement.** The sweep first read the legacy builder's parent control as an
unshipped "radios, not checkboxes" shape. The control is a single `<select>` bound to one `legacy_id` per
parent slot (`AncestryNode.vue:140`), so one spark per parent is what it enforces and nothing promises two:
the substance is honoured and only the widget differs (KI-135 RESOLVED). The lesson — check a control's
promise against the bound value and its cardinality, never against the element name a wireframe used — is
ledger correction 26.

**Annotation-sweep coverage, measured.** All 56 keybox pages hold 565 `<li>`. The 13 pages this pass changed
were judged item by item: 120 items, 116 satisfied, 4 binding-record refusals. The other 43 pages hold 343
items: 42 shared boilerplate verified once in code (the rail collapse and the hub strip) and 85
design-rationale items satisfied by the shape they defend, leaving 216 page-specific claims, of which
**134 now carry positive code evidence or a formal not-applicable ruling** — 39 matched verbatim interface
strings, 70 matched every distinctive noun of the claim, 4 recurring claims checked individually, and 21
error-page claims formally not applicable because all three error views state in their own docblock that
the keybox "is wireframe documentation and is not shipped". **82 remained unconcluded at that point. Thirty-one of them have since been decided page by page**, in two
batches reading each page's own component: 28 satisfied in full, 1 satisfied in substance with a documented
control refusal (`TraineeSelect.vue:340` keeps the pick border and tint but is a toggle, not a radio, because
"no trainee" must be exitable), 1 not applicable, and 5 on `dashboard.html` superseded by an owner steering
record (`Dashboard.vue:14-16`: "`index.html` is the dashboard reference, not `dashboard.html` — the two draw
different boards"). **All 43 are now read against their components** — six batches, `s10-annotation-sweep-decided.md` —
and **no defect was found in any of them**. The final measure, counted rather than estimated:

| Measure | Value |
|---|---|
| Keybox pages walked | 56 of 56 |
| `<li>` items accounted for | 565 of 565 |
| Pages on the 43 unchanged set read against their component | 43 of 43 |
| Decision rows quoting shipped evidence or the ruling | 69 |
| Defects found in any decided item | 0 |
| Claims individually quoted by name | 69 |
| Claims covered by a grouped verdict that was itself checked | 147 |

**The caveat on criterion (c), stated rather than smoothed.** The 216 mechanical claims on the 43 unchanged
pages are covered by those 69 quoted rows plus the grouped verdicts (the recurring chip / artwork-absence /
one-primary claims, the shared boilerplate, the design-rationale claims, and the error-page claims their own
docblocks exclude). A strict text-match against the claim wording flags **140 of them as not individually
quoted by name**, and that figure is a property of the matcher — the decision rows are prose summaries, not
an index keyed by claim text — rather than a count of unread claims. Some of the flagged ones were decided
(the legacy page's multiplier, the Pal-card absence and the read-screen notice all carry quoted evidence in
the tables). What a reader should re-open is the per-claim citation for each of those 140, not any belief
that they are wrong: no defect was found in any of them, and one reading pass would close the gap.

A fourth batch added seven more, all satisfied with the interface string or the shipped shape as proof. Two
of them are the reason this sweep cannot be automated:

- **`race-decision` handles an absence twice over.** The odds are named as published by Trackblazer and not
  published by URA Finale or Unity Cup (`RaceDecision.vue:372-373`), and the 2nd/3rd payout cells stay blank
  because only first place is sourced (`:346`). Stated absence, with its reason, in both places.
- **`import` has no separate preview screen.** `Runs/Import.vue` carries the `Preview` and `PreviewRow`
  shapes together with the textarea, so review-before-commit is one screen rather than two. A sweep hunting
  for an `ImportPreview.vue` would have filed a false defect — which is what happened to me twice on this
  axis already.

Three more batches decided 13 further claims, and two of them are worth knowing:

- **Inheritance's "radios" is a refusal on `ADR-0010`, not a defect.** That ADR stores one legacy selection in
  one json column, so per-parent radios would change what the column holds. `InheritanceEvent.vue:117-121`
  says exactly that and calls it "the documented deviation on the page"; `:361` prints "One selection per run
  is what this tool stores." Reading the claim against the schema, not against the wireframe, is what keeps
  this from being a second KI-135.
- **The error pages are excluded by their own docblocks** — `404`, `419` and `500` each state that the keybox
  "is wireframe documentation and is not shipped" — so those claims are not applicable to the build. Their
  substance was verified anyway, because declining to ship annotations is not a licence to ship worse copy.

The pattern worth knowing: this repository records its deliberate deviations at the code site, in the page's
own docblock with its reason, so a keybox claim is usually resolved by reading the component rather than by
inference. That is also why the sweep found one defect and four refusals rather than the dozens a
claim-by-claim diff would suggest.

**Not closed by this pass, named here so the screen blocks and the code cannot drift apart:** the journey
spec's two-element locator (KI-136), the full browser suite (host failed the quiet-box precondition: CPU
57.7%, 1.4 GB free), R9's snapshot field grouping, and the 82 page-specific claims above that were not concluded.

**Dated correction 2026-10-31 (skill detail alignment).** The `SCR-SKL-002` row above is the 2026-10-30 snapshot
and stands as written. As of the 2026-10-31 alignment: the hint ladder prices every row from the skill's own base
(no row is marked current); the Class code row prints the export's integer (ADR-0011 §3 erratum); the Related card
has all three rows, counting the stored condition string, the stored class code, and the class code with the derived
type; "In your runs" lists the runs that record the skill; and "Back to search" returns to the filtered list.

### 4.26 SCR-SYS-012 — Help and documentation

`GET /help` (`help`). Seven cards in two columns, in `help.html`'s order and grammar: the proactive three
(The turn loop, Keyboard, What the tags mean) lead the left column and the reactive four (Where the
numbers come from, Rules that are easier to look up, About this build, If something looks wrong) fill
the right. The wireframe's `.keybox` block and its "Static wireframe" chip are document apparatus and
do not ship. About this build is app-local: the mock has no counterpart card, and the version is not a
wireframe fact; the card adopts the same `div.card` grammar so it reads as one of the set.

| Question the page answers | State it prints | Owner of the answer |
|---|---|---|
| How does a turn go? | The turn list, then the absence stated once: this build has no Undo control | `Help.vue`'s loop card and its note |
| What works without a pointer? | Four rows, naming only the controls the shell wires | `Help.vue`'s `keys` array |
| What does a mark on a figure mean? | Three `.trust-*` marks and no fourth for "confirmed", because an unmarked figure is the confirmed state | `Help.vue`'s `tags` array |
| Where did a number come from? | One door, `/database/sources`, and no repository path in the interface | `Help.vue`'s source card |
| What is this build? | Seventh card, About this build: the app version from the shared `app` props (`v3.0.0`, read from `VERSION.md` by `HandleInertiaRequests::appVersion()`), and the Global-ruleset absence stated beside it. The shell does not print a version (the topbar ruling `AppLayout.vue:11-20` keeps an implementation detail off every screen); Help is where a Trainer reads it. An unreadable version line renders as a named absence, never a default. | `Help.vue`'s build card, `tests/Feature/HelpScreenTest.php` |

The rules rows print the sourced figure and nothing else: Energy 50 as the advisory line
(`docs/UMAMUSUME_REFERENCE.md:359`), the five mood tiers as the client renders them (`:324-329`, and
`lang/en/uma.php:115-119`), Bond 0 to 100 turning orange at the fourth mark (`:513`), six deck slots
with no duplicates (`:533`), the four `[Global]` spark colours (`:651`), and the seventy-two numbered
turns this app enforces (`CareerCalendar::TURNS_PER_CAREER`), which is app-local and not in the corpus.

Two states the page holds itself to, both asserted by `help.spec.ts`: no link to a route this app does
not serve, and no control described as though the build had it. Its HFW-OVERRIDEs are recorded in the
page's own docblock — `(keyboard: keys)`, `(rules: career length)`, `(rules: deck)`, `(rules: sparks)`,
`(rows: diagnostics)`, `(copy: import)`, `(copy: undo note)`, `(copy: keyboard sub)`, `(copy: tags note)`
and `(copy: rules note)` — and `tests/browser/database-parity.spec.ts` pins the pairing against
`help.html`, including the region-first reading `help.spec.ts` asserts.

### SCR-CAR-030/031/032, SCR-REV-002, SCR-VET-005, SCR-SYS-013/014/015/016 — run utility, detail and database detail screens

Registered 2026-11-18 to close the registry gap AUD-20261118-001 §3.1 recorded: nine page-rendering
routes existed in `routes/web.php` with no §3 row. Registration changes no route and adds no UI; each
route keeps the screen and state implementation it already had. The table names the state family each
route renders and the code that owns it, using the same empty / loading / error vocabulary as the
rest of §4 (ADR-0007, C-7).

| Screen | Purpose | States | Owner |
|---|---|---|---|
| SCR-CAR-030 Run settings | Read a run's identity before editing it | run found → stored identity values; missing run → 404; invalid write → the shared error path of `runs.update` | `CockpitController::settings` → `Career/RunSettings.vue` |
| SCR-CAR-031 Confirm delete | Name what a destructive step removes | run found → the cascading children and confirm/cancel pair; missing run → 404; unconfirmed `DELETE` refused by `runs.destroy` | `TrainingRunController::confirmDelete` → `Career/ConfirmDelete.vue` |
| SCR-CAR-032 Turn correction | Read one recorded turn before correcting it | turn found → stored values; wrong `{turn}` → 404; invalid write → focus the refusal and retain the correction. While pending, after acceptance or if unconfirmed, prevent a second write. Check Career Timeline before correcting again | `TrainingRunController::editTurn` → `Career/TurnEdit.vue` |
| SCR-REV-002 Review detail | Inspect and resolve one match candidate | candidate found → its fields and resolve/reopen actions; already resolved → the settled state; missing candidate → 404 | `ReviewController::show` → `Review/Detail.vue` |
| SCR-VET-005 Transfer requests | Read offers made from the Veteran library | offers → the list and complete/withdraw actions; no offers → the named empty state | `TransferRequestController::index` → `Veterans/TransferRequests.vue` |
| SCR-SYS-013/014/015 Database lists | Reuse the shared catalog list at each area's own address | rows → list; no rows → the area's named empty state; search → filtered rows | `CatalogController::databaseIndex`, `SupportCardController::databaseIndex`, `SkillController::databaseIndex` |
| SCR-SYS-016 Race detail | Read one catalog slot with its provenance | id found → recorded fields, unrecorded cells `N/A` with reason; unknown id → 404 | `DatabaseController::raceDetail` → `Database/RaceDetail.vue` |

The three run-utility doors are reads on purpose: each posts to the write route that already owned
the columns before the door was split out of the Cockpit's disclosures (`KI-144`). No second write
route is introduced by their registration.

## 5. Workflow Specifications

### WF-001 — Run lifecycle

Actor: Trainer. Start: SCR-RUN-001. Completion: run listed/deleted.

```mermaid
flowchart LR
    L[SCR-RUN-001 list] --> C[SCR-RUN-002 create]
    C -->|valid| D[SCR-RUN-003 detail]
    C -->|invalid| C
    L --> I[SCR-RUN-004/005 import] -->|commit| D
    D -->|export csv/json| X[download]
    D -->|delete confirm| L
```

Failure paths: create/validation back to create with `old()`; import rows fail validation on either POST → form re-renders, nothing written. Authorization boundary: none (local tool); run ownership is enforced only for nested turn routes (404).

### WF-002 — Guided turn logging (the core loop)

Start/Completion: SCR-RUN-003. Two stages on one endpoint; the split exists so a commit is always a second, deliberate action (D-51), enforced server-side by the `previewed` marker that only a preview response renders.

```
flowchart LR
    A[choice step: activity radio] --> B[enter totals]
    B -->|stage=preview POST → PRG GET| P[preview bubbles = entered − stored previous]
    P -->|stage=confirm POST| W[(turn row + failure event if Failure)]
    P -->|invalid| B
    B -->|first turn: empty preview, still committable| W
    A -.raw escape hatch.-> H[details form writes on submit] --> W
```

Alternative path: hatch (D-53 reachable, not default) skips preview. Failure path: any rejection rehydrates the rail (and only the rail, keyed on its `stage` marker) — the two entry paths never fill each other. Notes: preview is arithmetic on two Trainer rows, never a projection; no odds shown (Planner Rule 5).

### WF-003 — Historical import

SCR-RUN-001 → 004 (file or paste) → 005 (all rows shown, turns-only limitation stated) → commit (transaction) → SCR-RUN-003 with provenance line. Failure: either POST can reject; edited textarea fails on the commit POST, not before the action. Start: SCR-RUN-004; Completion: SCR-RUN-003.

### WF-004 — Engine proposes, Trainer disposes

`uma:fetch` → Fuzzy/None candidates → SCR-REV-001 → Confirm/Alias/Reject → catalog (SCR-CAT-001/002) improves; aliases make future fetches auto-match. Never touches `is_manual` rows. No screen-to-screen loop: candidates leave the queue on resolution.

### WF-005 — Deck equip and re-read

SCR-SUP-001/002 (browse) → SCR-RUN-003 deck panel: six position slots, one open picker at a time (query `?deck_slot=`), closed slots post hidden inputs; save = delete-then-insert all six in one transaction (a slot is a *position*); duplicate card refused ("Break the duplicate instead."); empty deck is legal and renders as a named absence; position 6 always labeled `Friends`.

### WF-006 — Race record (scenario-aware)

SCR-RUN-003 race section: `?entry_mode=calendar|manual` GET branch switch (server state, survives failed submits via `old()`), calendar path picks a `race_catalog_slots` row for the visible `?year=` (or a previously hand-entered `free_race`), manual path creates both the slot and the entry; shared fields: status, placement, fans gain, circles (team-race slots only — refusal is a field error, not a 500), objective period, named turn.

### WF-007 — Shop purchase (Trackblazer)

Shop panel → purchase form (turn, item from the scenario catalogue, cost as read, effect as read) → price/held-copy refusals as field errors → one `turn_events` Scenario row; rotation countdown reported through the shared run-update.

## 6. Screen-State / Lifecycle Notes

| Screen            | State axis        | Values                                                   | Transition owner                                                                                             |
| ----------------- | ----------------- | -------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| SCR-RUN-003       | rail stage        | `training/facility` choice → `outcome`                   | server (`previewed` in flashed input), never client state                                                    |
| SCR-RUN-003       | race branch       | `calendar` / `manual`                                    | GET query + `old()` precedence                                                                               |
| SCR-RUN-003       | career year       | `?year=` clamped tabs                                    | `careerYearForTab()` (address state so tabs are linkable/back-safe)                                          |
| SCR-RUN-003       | open picker row   | deck slot / skill row                                    | query param → errored row → first                                                                            |
| SCR-RUN-004/005   | import step       | form → preview → commit                                  | same view, two POST routes                                                                                   |
| SCR-RUN-*         | run status        | Active / Completed / Retired                             | select on the run page's own PUT form (§7-4, resolved 2026-10-04); create and import still set it at entry   |
| SCR-REV-001       | candidate         | Pending → Confirmed/Aliased/Rejected                     | verdict action                                                                                               |
| Skills/refs       | availability      | stored-at-write, applied-at-read (`availableOnGlobal`)   | engine columns, no UI toggle                                                                                 |
| Catalog           | disclosure        | confirmed / +unconfirmed (`?show_unconfirmed`)           | GET opt-in; the tab links carry it through (`FormTabs.vue` keeps the lever on every tab GET)                 |

## 7. Screen-System Gaps & Inconsistencies

**Dated reconciliation 2026-11-20 (plan slice N4.6).** Four database-area claims in the rows below are stale against the measured tree; each keeps its historic wording, and this note is the current reading:

- `SCR-SYS-007` state table prints `verified_at` 2026-09-27; `config/scenarios.php:41` now reads **2026-11-02**. The page renders the config value, so the state-table literal is documentation drift, not a behaviour change.
- `SCR-SYS-011` row prose says "the tile reads three"; the shipped page carries four conflict tiles (the same row records the mood-race row leaving the open list). The current count is four.
- The §4.26 paragraph says `tests/Feature/DatabaseTest.php` has 7 cases and `tests/browser/database.spec.ts` 7; measured at HEAD `478e947b` they are **16** and **29** cases. Counts are re-derived, not written into historical prose.
- SCR-SYS-008's "no filter" state and the §4.26 version sentence travel with the Phase 6 slices that own those pages (N6.12 and N6.1); no state-table row is rewritten here. §7-18 trust labels stay OPEN pending the owner definition, and the §8 numbering drift (`AGENTS.md` cites §8 while state tables live in §4) is recorded as this erratum rather than a silent renumber.

1. **Documentation conflict (README vs routes).** `README.md` "Web surface" still listed `/design-preview`; the route is gone from `routes/web.php`, and `GuidedTurnOnRunViewTest` header states the surface "has since been deleted." README was stale. *Documentation Gap.*
   **Resolved 2026-10-04.** The row is gone and the deletion is recorded in prose instead. `EmptyStateCommandNamesTest` now checks every path in the Web surface table against the registered route list, so a deleted route cannot survive in that table again by the same accident. (A sibling session's README restructure also removed the row while this was in flight; the guard is the durable part.)
2. **Routes without UI entry.** `runs.turns.update` (PUT) and `runs.turns.destroy` (DELETE) are implemented, owned-checked, and covered by `TrainingRunTest` edits/removals — but **no form on any screen posts to them**; the turn table has no row Edit/Delete action. Behavior exists in the backend and is unreachable in the product. *Navigation/Implementation Gap; Unresolved Requirement.*
   **Resolved 2026-10-04.** Each turn row now carries an "Edit turn N" link that opens the row (a query parameter, `?edit_turn=`, because this page ships no script), and the opened row holds the PUT form and the DELETE form. Reuses `StoreTurnEntryRequest`, so an edit meets the same caps and per-run turn uniqueness as a create; it sends no `stage`/`choice`/`outcome`, because `updateTurn` writes readings only and a turn's outcome lives in `turn_events`, which that path does not touch. Pinned by `TurnRowActionsTest`, including the cross-run 404 and the fact that the row delete form only exists on the open row. Two things the resolution exposes and did not fix: `updateTurn` leaves a stored failure event untouched, and `destroyTurn` deletes the turn row but not its `turn_events` sibling, so a later turn with the same number can inherit an orphan chip.
3. **Backend field with no screen.** `TrainingRun.legacy_selection` (ADR-0010, model fillable + `LegacySelectionPayload`) has no input on create, update, or any form, and no display. *Referenced but Missing.*
   **Deferred with reason 2026-10-04; intentional, backend-only.** Verified against the tree: the column, the `#[Fillable]` entry, the `array` cast and `legacySelection()` all exist; `grep -rn legacy_selection` over `resources/views/`, `app/Actions/` and `app/Http/Controllers/` returns nothing, so the field has **no writer at all** and not merely no form. That is the state ADR-0010 authorized and it says so itself: ":63 Nothing enforces D-260's fixity yet... there is no writer to violate it," and ":67 The column is storage for a screen that does not exist. It is justified by D-268's finding... and it stays justified only while that screen is being built." `AGENTS.md` requires every new control to cite a requirement, and PRD §6.3 caps inheritance at two parent references with the engine banned, so the screen waits for a story rather than the column being deleted to match the absence of one. ADR-0010's own removal condition is the thing to watch: if Legacy Select is dropped from the design, the same ADR says the column should be removed rather than left as an empty bag.
4. **Status lifecycle not closable in UI.** *Resolved 2026-10-04.* A run used to be able to enter as Active/Completed/Retired and never leave it: both update forms carried `status` hidden purely to satisfy the shared request's `required` rule, so retiring a finished run meant editing the database by hand. The run page now has its own PUT form with a select over `\App\Enums\RunStatus::cases()`, so all three transitions and the way back are made on screen. The server rule is unchanged and predates this (`StoreTrainingRunRequest:52`, `Rule::enum(RunStatus::class)`), so a hand-built value outside the enum is still a rejected submission rather than a stored word; that is why the hidden carry-throughs stay, since the request writes every field it is handed. FR-C-4's "creatable, editable, and deletable through the web UI" now holds for status as it does for turns (§7-2). *Was: UX Gap; Unresolved Requirement.*
5. **Preferences ship without a control (US-11).** `preferences` table + server-side theme render exist; no theme toggle or failure-estimate toggle anywhere in `resources/views/` (audit O-1 confirms "the dark theme ships with no way to select it"). `failure_estimate` key exists only in a schema test. *Referenced but Missing; Partially Implemented story.*
   **Resolved 2026-10-04, with one half still blocked.** `GET /preferences` + `PUT /preferences` (SCR-SYS-002) write the two authorized keys, validated by `UpdatePreferenceRequest`, which refuses an unknown *key* as well as an unknown value because `validated()` would otherwise drop it silently. Follow-the-OS is stored as the absence of a row, which is what the theme composer already resolves. The control lives on its own screen behind a sixth nav link, not in the nav: a form in `components/layout` precedes every page's own form in document order and broke six page-wide control-count tests. `failure_estimate` persists and reads back and **changes no calculation**: ADR-0001 §3 records that no source publishes a failure curve and requires any number to print its formula beside it, so there is nothing honest to render. The screen says so rather than offering a silent switch. That display half stays blocked on a sourced model, not on this app.
6. **Scenario panels without capture (Unity Cup).** Team-rank gauge, spirit-burst roster, team-race panel render explanations; the only capture is `circles`/`placement` on the race form; the resource strip prints `N/A` with no entry path (audit R-2, O-6/O-7). *Implementation Gap blocked on a schema proposal with PRD citation (owner backlog item 2).*
   **Blocked item discharged, still Deferred 2026-10-04.** The schema proposal the gap was waiting on now exists: `docs/research-scratch/RACE-AND-SLICE-RESEARCH.md`, section `## unity-cup-capture.md`. It separates the four figures into three per-turn readings needing columns on `turn_entries` (team rank, league position, burst counts, on the `energy`/`fans` precedent) and the team-race rounds needing **rows** in `scenario_slots` rather than any schema at all, since `circles` and `placement` already exist and `circles` is already gated to `kind = team_race`. It cites US-10 for the slot kind, ADR-0003 R3 for provenance, PRD §6.11 and §6.3 for what stays unbuilt, and reads the value vocabulary out of `config/scenarios.php:119-146` instead of inventing it. It writes no migration and closes nothing: the six open questions there, led by "is there a PRD story for this at all", are the owner's, and ADR-0010's precedent says a column that outlives its screen should be removed rather than kept.
   **Dated note 2026-10-08 (documentation-sync pass):** E3 landed the read-only Unity Cup panel (`SCR-CAR-021`) on 2026-10-07, which changed the gap's display half and not its capture half. The panel's own gap list records "no write path for team rank or burst states"; the resource strip still prints `N/A` with no entry path; and the capture proposal this item names is still the owner's, with none of its six open questions answered by a Phase E slice — E3's slice plan (plan §9.1) records which of them E3 answered, which is none of the schema ones, and the register records the reading in the RACE-AND-SLICE-RESEARCH.md note this pass appends beside §unity-cup-capture.md.
7. **Race calendar data unscoped.** `race_catalog_slots` seeded 410 rows with `scenario_key` on 4; calendar/picker cannot honestly scope years/scenarios (audit O-5 corrected, R-7; `TrainingRunController::raceSlotsFor` comment says empty-by-design until fetch lands, KI-11). *Implementation Gap, data-first.*
   **Deferred with reason 2026-10-04. No code change, as the gap is data.** Scope is blocked on scenario-tagged catalogue rows, not on a screen: the table holds 410 races and four carry a `scenario_key`, so `forScenario()` honestly returns nothing for the other 406 and the picker is right to look thin. Two corrections to this line while I am in it. First, the citation is stale: `KI-11` is **closed** in the committed register (`git show HEAD:KNOWN-ISSUES.md`, the Slice 13 status line: "18 resolved/closed (KI-1–9, KI-11–14...)"), while `TrainingRunController.php:208` still says "Empty by design until the fetch engine lands (KI-11)". The comment's premise is also superseded, since the fetch did land and filled 410 rows. Which text is corrected, and whether the comment moves to the open fetch work or to a new KI, is the owner's call and no code in this dispatch touches it. Second, a measured blocker on top of the scoping: `migrate --seed` on a fresh in-memory database reports `gametora-race-catalog: FAILED (table race_catalog_slots has no column named export_slot_id) — skipped` and **exits 0** (audit F-2), because `GametoraRaceCatalogParser.php:163` emits `export_slot_id`, no migration defines it, and `SourceDocumentSeeder.php:82-90` swallows the failure. Until that column is settled, no source refresh can add the scenario scoping this gap is waiting for.
8. **Error-state coverage asymmetry.** Custom 404 view only; no 500/419 views; framework default pages are off-theme (G-20 first-paint rule holds only for shipped screens). *Documentation/UX Gap, minor.*
   **Resolved 2026-10-04.** `resources/views/errors/419.blade.php` and `errors/500.blade.php` join the 404. 419 reuses `x-layout`, since the database is reachable for a token mismatch. 500 is a standalone document on purpose: the layout's theme composer reads the stored theme from `preferences`, and a page that queries is the wrong page to show when the database is what failed, so it renders the documented theme order's remaining term (the OS fallback, inline in the head). `ErrorPageViewsTest` proves the zero-query claim by counting queries while rendering 500 and then rendering the layout through 419 in the same window. No test read these views before; `grep errors.404 tests/` was empty.
9. **Facet-contract inconsistency across the three filter surfaces.** Catalog *ignores* unknown `status`; Skills/Support cards *refuse and redirect* (with documented reasoning on both sides). Also `pageSize` is exposed/clamped on catalog+skills but a fixed constant on support cards. Defensible per-screen, but the tool has two contracts for one idiom. *Consistency Gap; decision owed.*
   **Decision recorded 2026-10-04: `ADR-0018`.** One contract: a facet value outside the accepted set is refused and lands on that screen's canonical route, and `pageSize` is honoured and clamped to 1..100 (default 25) on all three, through `App\Services\PageSize`. Each surface keeps its own vocabulary because the vocabularies genuinely differ. *(Dated note, 2026-10-30: the catalog surface now passes its own default of six, which is the per-surface parameter `PageSize::clamp()` documents rather than a change to this decision — the clamp window and the "honoured, never refused" half are untouched, and `ADR-0018` needs no erratum.)* The ADR records both previous arguments rather than overruling them, including why "redirect to the current URL minus the bad key" was rejected (the landing page must be one the picker can produce). Two follow-ups are named there rather than done: `SkillController.php:47` still carries its own copy of the clamp because a sibling session has that file uncommitted, and the three `/api/v1` copies stay put because §7-9 is about the filter surfaces. `ADR-0018` also corrects a claim inside the refusing side: skills redirected to `previous()`, which is referer-dependent, so §7-9's "Skills/Support cards refuse and redirect" described two different redirect targets.
10. **Search folding ceiling (catalog).** Alias/card-title folding cannot handle diacritics or width variants on SQLite (documented with the upgrade path = normalized columns; a schema change). Skills search avoids it by matching stored `match_key`. *Unresolved Requirement.*
   **Unchanged 2026-10-04, as instructed.** The documented upgrade path stays: it needs a schema change, which this dispatch bars, and the ceiling is disclosed in the code rather than hidden.
11. **Stale copy risk in commands naming.** Four screens print artisan command strings verbatim in empty states (`uma:fetch gametora-skills`, `gametora-support-cards`, `gametora-character-cards`, `gametora-character-profiles`), and README still says "Three [sources] are declared today" while `config/uma.php` declares the full set. The UI copy matches config; the README does not. *Documentation Gap.*
   **Resolved 2026-10-04.** Verified first: all four command strings the views print name a key that exists in `config/uma.sources`, and all four sources are declared. The README's count claim is gone rather than corrected to a new number, because correcting it re-creates the same line for the next source to break; the sibling session's README restructure, still uncommitted in this worktree, went further and lists all seven. The durable part is `EmptyStateCommandNamesTest`, which sweeps every Blade view for `uma:fetch <source>` and checks each token against the declared set, checks the README's source names the same way, and checks the Web surface table's paths against the registered routes. It has floors on all three sweeps, so it cannot pass by finding nothing.
12. **Run page carries an open adversarial review.** `docs/research-scratch/AUDIT-AND-VERIFICATION.md`, section `## UIX-AUDIT-TRAINING-RUNS.md` verdict "Fail on the run page" (2026-10-03) with a still-open list (O-3 total-vs-delta semantics, O-8 deck tiles/reset, O-11 skills panel design, O-12 goals, Infirmary/Races choices, contested Rest figure). The screen is implemented; the review is not closed. This spec records both, per Step 3, rather than declaring either done. *Mixed; tracked in the audit's own backlog.*
   **Unchanged 2026-10-04, and not closed by this work.** Three of the four code items touched the run page (turn rows, status select, nav count), and none of them is an audit item; the verdict and its open list stand as the audit wrote them. Per the dispatch's hard rule no verdict in that file was edited and no open item was marked closed.
   **Dated re-read 2026-10-08 (documentation-sync pass):** the audit section now carries a per-item tree verdict appended at its own "Still open" ledger. On this tree, O-2, O-4, R-5 and R-8 are closed by the audit's own Part 7 commits and the A4b port; O-3's wording and O-12's run-page goals panel are closed with the modelling and per-trainee-goal halves recorded as open (`KI-34`); O-8's never-closing bar is gone from `DeckPanel.vue` while the per-card state half stays gated (`ADR-0014`); O-11, O-5/R-7, R-2/R-3 and the Infirmary/Races choices remain open as recorded. The `Fail` verdict itself was revised by Part 7 and measured a page A4b replaced; neither this item nor the audit marks it closed — the verdict is a 2026-10-03 statement about the Blade page that no longer exists, and the audit's own re-read says so in place.
13. **Orphaned library components.** `run-header`, `deck-editor`, `energy-gauge` (used only inside `run-header`), `app-button`, `advisory-row`, `capsule-header`, `support-card-rail`, `grade-badge` are referenced only by `FrontendComponentLibraryTest` (and compiled view cache) since `/design-preview` was deleted. They are exercised but mounted on no screen. *Consistency Gap (dead surface kept alive by tests); removal or re-mounting is a decision, not this document's.*
   **Status: partly Resolved 2026-10-04 (app-button mounted, two components deleted); five Deferred with reason, listed below.** Checked against the tree after items B to D, and none of the eight had gained a mount site: every `<x-…>` tag on every page is enumerated in the commit report, and the new turn editor, status form and preferences screen are inline markup. `app-button` is now mounted on three submit controls, and its `secondary` variant renders the exact class list two of them hand-carried. `advisory-row` and `support-card-rail` are deleted with their dataset entries and their two dedicated cases: zero call sites, and neither is named by DESIGN.md's three motif/energy/grade bullets.
   Kept and still owed to the owner: `run-header` and `energy-gauge` (coupled, one cannot go without the other's tests breaking; `energy-gauge` is also the only consumer of the `bg-lattice` utility, and the token-pruning gate that would notice self-skips with no browser package installed), `capsule-header` and `grade-badge` (both artifacts of open design rulings, in a file a sibling session is editing now), and `deck-editor` (the nearest existing thing to O-8's six card tiles, and O-8 is mid-flight at `b21f356`). Worth correcting in this line: `docs/research-scratch/AUDIT-AND-VERIFICATION.md`, section `## UIX-AUDIT-TRAINING-RUNS.md` names **none** of the eight components, so a caution about O-8 depending on them is a near-neighbour risk, not a documented dependency.
   **Further resolved 2026-10-04, and the two open design rulings it was waiting on are now closed in code.** The reason this item held `capsule-header` and `grade-badge` was that both were waiting on a ruling about how they render, not about whether they render: DESIGN.md §2.1 and §2.3 had already decided the treatment (grade fill keyed on the base letter with the modifier stripped, nine tint families; capsule chrome fill with the lattice bleed). The surfaces were simply still carrying their own copies. `capsule-header` is now mounted on all eight panels that hand-copied its div, and `grade-badge` now owns the grade fill in `stat-band`, which had its own nine-letter map and its own badge span. Nothing about either ruling changed; what changed is that the ruled implementation is the only one left. `FrontendComponentLibraryTest` asserts both visuals are defined in exactly one view, so a second copy fails the suite. Remaining on this item: `run-header`, `energy-gauge` (coupled, and the unreachable one is the one whose hue treatment §2.2 rules not material) and `deck-editor` (still gated on the per-card state decision PRD §6.9 and US-12 exclude). Reachability across the 24 remaining components: 22 from a route, those two with no call site at all.
   **Closed by deletion 2026-10-05 (slice B1, `0ea8d43`), dated note appended by the documentation-sync pass 2026-10-08.** The three components this item's last line kept "remaining" — `run-header`, `energy-gauge` and `deck-editor` — are gone from the tree: B1 deleted the zero-consumer Blade set (`app-button`, `capsule-header`, `deck-editor`, `energy-gauge`, `grade-badge`, `grade-point-meter`, `guided-step`, `race-calendar`, `resource-strip`, `run-header`) and `resources/views/components/` itself, and the Vue ports replaced them on the run page and the deck surfaces (`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §4's B1 row records the deletion). The `FrontendComponentLibraryTest` guard the item names was repointed at the Vue equivalents in the same pass. `grep -rn "<x-" resources/views` is zero on this tree, so the dead-surface question this item opened is closed by deletion, not by adoption — the outcome the plan's B1 section chose and the item's own "removal or re-mounting is a decision" allowed.
14. **Terminology drift caught and ruled.** `Wisdom/Motivation` (JP-wiki English) vs `Wit/Mood` (client words) is gated by `tools/lore.php` and the lang file's terms map; UI shows only client words. Recorded so a future reader does not "fix" the lang map's JP-side entries. *Consistency, resolved.*
   **Unchanged 2026-10-04; mechanism re-verified and it holds as written.** The ruling stands and was followed: the new turn-row editor, status select and preferences screen print Wit, Mood and the five client mood strings, and no JP-wiki gloss entered any of them. Re-checking what enforces it found both halves of this sentence true. `tools/lore.php:64` carries `wisdom|motivation` (with `strength|endurance|luck|agility|charisma`, and `gacha|jewel|factor`) in the pattern scanned over the app paths, and `lang/en/uma.php:70-90` is the terms map that states the Global label, `'card_wit' => 'Wit'`, with `:78-79` recording that 賢さ keys as `intelligence` in the export while the player-facing word is Wit. That is the JP-side entry the dispatch forbids editing, and it was not touched. `AGENTS.md`'s "Practical notes" line describes the same list from the other side ("the Global client terminology (`Wisdom` for Wit, `Motivation` for Mood...)"), which reads as though the wiki glosses are the client words; §7-14 and this dispatch both say the opposite, and the rendered copy plus the lang file agree with §7-14. The wording in `AGENTS.md` and in this item's first sentence is what needs the owner's ruling; neither file was edited here, and nothing in `tools/lore.php` or the lang map was touched.
15. **Import cannot carry skills/deck/races.** Stated on-screen; no story requests the wider format. *Unresolved Requirement, acceptable.*
   **Unchanged 2026-10-04, as instructed.** `ADR-0018`'s sibling concern, the turn edit path, does not touch the import: `runs.import.*` keeps its own request and its own column list, and `HistoricalRunImportTest` passes unchanged.
16. **No screen places artwork.** `ADR-0021` (2026-10-05) authorizes a local mirror of id-addressable third-party game art, and `DESIGN.md` §4.7 fixes how a slot behaves; no screen in this spec lists an image slot, and `grep -rn "<img" resources/views` returns zero on this tree, so nothing in the product renders a picture. *Unresolved Requirement, acceptable; the open decision is PRD OQ-6.* **Superseded in part 2026-10-05**; the sentence above is preserved as written and is false for four screens, as recorded below.
   **Resolved on the ported surfaces 2026-10-05; two candidates still do not carry a slot.**
`uma:fetch-art` is the mechanism and it was already recorded; this entry records the read half,
`artwork.show` plus `ArtworkMirror::url()` and `ArtworkSlot.vue`. **Placed, matching
`docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §45a:** SCR-CAT-001's trainee card header (`size-12`) and its costume-form rows
(`size-10`), SCR-CAT-002 section 1 Identity (`size-16`, decorative, no anchor), SCR-SUP-001's card
rows (`size-12`, clickable to the card's own page) and SCR-SUP-002's header (`size-16`, no anchor).
A miss renders the text-only row those screens shipped before, so **no state table above changes**
and the four-state collapse recorded below still holds.

**The slots are Vue, and the Blade components this entry previously named are gone.** `x-character-
portrait` and `x-support-thumb` were built for the three Blade screens the artwork work first
targeted and deleted the same day, because the A1 to A3 ports retired `catalog/show.blade.php` and
both support-card Blade views and those components had no other call site
(`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §5.1 step 8 deletes a shared component at zero call sites).
`ArtworkSlot.vue` replaced them across all four screens. **`grep -rn "<img" resources/views`
returning zero is therefore correct again**, not the gap this item's first sentence describes: the
`<img>` elements now come from `.vue` files. That sentence is preserved above as written and is
false for four screens in a second way as well.

**Not placed, and each for a stated reason rather than by omission.** The pre-run Legacy Select widget
cannot host a frame: SCR-RUN-CREATE's trainee picker is a native `<select>` whose `<option>` content
model is text, plus a client-rendered combobox listbox, so there is no row to put an image in; wiring
the combobox instead is a TypeScript slice with its own browser-spec cost, and it is deferred rather
than refused. Skill rows remain unreachable for the original reason: `skills` stores no `iconid`
column, so the 125 distinct ids live only in the committed dataset and mirroring them would need a
migration of its own (`ADR-0021`'s Verification records the finding).

**One open item rides with the placement, and one gap is closed.** Open: the catalog index resolves a
trainee's header portrait from her top-rarity form while the detail page resolves it from the active
or first form, so one multi-form trainee can show two different portraits across the two screens; that
is a placement decision for the owner, not something either screen should assume. Closed: the Blade
components' single `decorative` flag, which blanked the image `alt` and the anchor `aria-label`
together and so could not express a decorative image inside a named link, nor a no-action slot with no
anchor at all. `ArtworkSlot.vue` takes `alt` and `href`/`linkLabel` as separate props, which is what
lets the three no-action slots carry `alt=""` without leaving a nameless focus target that failed
WCAG 2.2 AA 4.1.2. `DESIGN.md` §4.7's fifth bullet now records the resolution rather than the gap.
Neither the open item nor the closure changes a state table. **PRD OQ-6 stays open**: the placement
question has an answered subset, not an answer, and the run-create and skill-row remainder is what is
left.
   **Unchanged 2026-10-05, and the build did not change it.** `uma:fetch-art` is the mechanism, not the placement: it fills `storage/app/private/artwork/` and writes `artwork/manifest.json`, and no screen reads either yet. If the owner answers OQ-6 yes, the candidate slots are SCR-CAT-001's trainee card header and its costume-form rows, SCR-CAT-002 section 1 (Identity), SCR-SUP-001's card rows and SCR-SUP-002's header, plus the pre-run Legacy Select widget. A skill row's icon is **not** reachable the same way: `skills` stores no `iconid` column, so the 125 distinct ids live only in the committed dataset and mirroring them would need a migration of its own (`ADR-0021`'s Verification records the finding). Four states a slot can be in, and three of them render identically: mirrored-and-present, never mirrored, gone upstream, and unreadable on disk, with everything after the first falling back to the text-only row that ships today, because the mirror is partial by nature and a broken frame would advertise a defect the tool does not have (`ADR-0021` Decision 5). No state table above changes until a slot exists, and no per-screen empty state is added on the strength of a mirror nobody has filled.
   **Corrected 2026-10-05: the build did change it, and the mirror is now filled. Gap §7-16 status: resolved in part.** Four of the five candidate slots named above are live, on the ported Vue screens rather than the Blade views this entry assumed: SCR-CAT-001's trainee card header and its costume-form rows, SCR-CAT-002 section 1 (Identity), SCR-SUP-001's card rows and SCR-SUP-002's header. `resources/js/components/ArtworkSlot.vue` is the one owner of the slot contract. The first live `uma:fetch-art` pass resolved all 665 ids into 45 MB with zero unresolved, so the four states above are no longer hypothetical: mirrored-and-present renders a frame, and the other three collapse to one render. That render is now specified rather than assumed — `ArtworkSlot` paints nothing, and a row reserves a transparent cell so its label holds one x whether or not the file exists (`DESIGN.md` §4.7). Still open under OQ-6: the pre-run Legacy Select widget, which cannot host a frame because its picker is a native `<select>` whose `<option>` content model is text, and skill icons, which still need the `skills.iconid` migration this entry already named. The per-screen state tables above still do not change, because an absent frame is not a new state of the screen — it is the same text row, held in place.

17. **The `N/A` idiom: a reason only a mouse could reach.** The product's entire uncertainty vocabulary is
   `N/A` plus a sentence, and the sentence was carried by a `title` on the element in the Cockpit's two data
   panels — reachable by hover and by nothing else, so a keyboard or screen-reader user got the marker with
   no reason. *Recorded 2026-10-08.* `components/AbsenceValue.vue` is the pattern and `DESIGN.md` §5 is the
   rule: a native `<details>` whose summary carries the reason as its accessible name, so the reason is one
   statement in two media and opens without script. **Migrated in this pass:** `SCR-CAR-011`'s
   `CareerStatePanel` (the five stats' current and target, and the four meta readings) and `CareerHeader`
   (year and month). **Not migrated, and deliberately:** a site that already prints its reason as visible
   prose beside the marker needs nothing — `SCR-CAR-010`'s `N/A. The deck step has not been saved.` and
   `CareerStatePanel`'s own `No reading recorded yet` line are that shape — and `MoodPill`'s and
   `EnergyGauge`'s unrecorded states are their components' contracts, not this pattern's.
   A sweep for a `title` on the same element as `N/A` finds **17 single-line sites across 9 files**:
   `TrainingCard` (6, the advisor's evidence rows), `RunRaceStrip` (3), `SkillsPlanner` (2), and one each
   in `RaceCard`, `SaveVeteran`, `AncestryNode`, `UraPanel`, `Result` and `ScenarioPanel`. Four of the
   seventeen already print their reason as visible prose beside the marker (`RunRaceStrip`'s two notices,
   `Result`'s ruleset line, `ScenarioPanel`'s version line) and need nothing. The remainder, the
   multi-line sites a single-line sweep cannot see, and the absences carrying **no** reason at all
   (`RaceCard.vue:132` renders `N/A` with neither `title` nor prose) are the next migration's work. They
   are not migrated here: a change that size is not verifiable without the browser gate, and moving the
   number is not the goal.
   *No state table above changes: an absence keeps its words and gains a disclosure.*

   **Same day, second pass: the sweep's remainder, and where the pattern does not fit.** Migrated now, each
   with its own caller's sentence and nothing else changed: `TrainingCard` (8 sites — the expected gains,
   the target deficit's absent arm, the risk line, Energy after this turn's absent arm, the failure
   probability, the support-effects row, bond gains and the scenario row), `RunRaceStrip` (the untied turn
   and the goal-races line), `SaveVeteran` (the three held figures and the per-stat no-turn row),
   `AncestryNode` (the Spark chance and the node's own rank) and `RaceCard` (both fact rows, and only where
   the server sent a reason). Two rules came out of doing it, and both live in `DESIGN.md` §5: the summary
   keeps its disclosure triangle only while its display stays `list-item`, and `<details>` is flow content,
   so the pattern belongs in a field or cell container rather than inline in a sentence. That second one is
   why `SkillsPlanner`'s two coverage figures and `UraPanel`'s deadline stayed as they are: each sits inside
   a prose sentence, and moving it means restructuring the sentence into a row, which is a design change
   rather than a migration. **Corrected on this pass, the entry's own earlier claim:** `RaceCard.vue:132`
   was counted there as an absence carrying no reason at all. It carries one — the `title` sits on the `dd`
   at `:130` and the `N/A` renders at `:132`, which is two lines, and the single-line sweep that produced
   the count cannot see that. Both fact lists come from `RaceFacts::forSlot()`, whose `fact()` helper takes
   the absent-case title as a required `string`, so no row can reach the template with no value and no
   reason. The specs that pinned the old hover channel were re-pinned to the disclosure's accessible name
   in the same change, at `career-training-detail`, `career-save-veteran`, `career-race-strip`,
   `career-race-decision`, `legacy` and `career-legacy-deck-steps`.

18. **The four trust labels have no written definition, and this file contradicts itself about one of
    them.** Investigated 2026-10-09 against every artifact in the `AGENTS.md` §2 chain, because a prior pass
    changed `TrainingCard.vue:233` from `Confirmed` to `Calculated` and correctly reverted it on
    insufficient evidence. **No code changed here; the contradiction is not resolvable from the
    repository.** The authority question first: `ADR-0006` Decision 1 makes root `DESIGN.md` the single
    source of truth for the visual contract, and `DESIGN.md` **defines none of the four labels and never
    names `ProvenanceBadge`**. `ADR-0020` §2 and `PRD.md` FR-F-3 both mandate a set —
    `confirmed / calculated / RNG / user input` — of which the two that would decide this question are
    **implemented nowhere**: a scan of all 115 files under `resources/js` finds zero `RNG` and zero
    user-input badges, against 6 `confirmed`, 6 `calculated`, 3 `estimated` and 4 `unknown`. The shipped
    set comes from `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §49, a reference target its own banner marks not authorization. So no
    artifact defines the boundary, and the live readings conflict **inside this file**: `:2322` documents
    the Skill Point coverage — a sum over stored rows — as `Calculated`, while `:1935` documents the deck
    tally at `TrainingCard.vue:233` — a count over stored rows — as `Confirmed`. Four call sites state a
    single rule in their own text and it agrees with `:2322`, not `:1935`: `InheritanceEvent.vue:346`
    "Always Confirmed because the Trainer recorded it", `BuildTarget.vue:530` "assembled by this tool from
    the values entered on this form, not a stored fact", `RacePlanner.vue:268` "derived from two recorded
    values, so it is a comparison rather than a reading", `SkillsPlanner.vue:180` a sum. Read that way the
    rule is **reading versus derivation**, and a count is a derivation. The counter-evidence is only
    `:1935` itself. Corrected here, because the earlier draft of this entry mis-stated it: of the two
    lookup methods `:1938` cites, `SupportCardEffects::atCap()` genuinely does not compute — it selects the
    highest non-`-1` anchor and formats it — so its `Confirmed` is right, while
    `ScenarioCaps::caps()`/`forRun()` computes `min($base_cap + $cap_bonus, $hard_cap)` over three declared
    constants, so its `Confirmed` is the same open question as the deck tally, not a settled case. Two
    siblings stay unresolved on the same evidence. `? Unknown` beside the expected-gains row states
    application-side ignorance while its own reason sentence states a source-side gap, and neither mandated
    set has a member for "the source universe does not publish this"; naming one would be a fifth state,
    which is refused. And the badgeless `N/A` rows are the *conformant* shape under `DESIGN.md` §4.2's
    absence rule — "an unrecorded value renders `N/A` with a `title` naming the kind of absence, never
    `Unknown`" — which is flatly contradicted by `ProvenanceBadge.vue:26-27`, where `Unknown` is defined as
    exactly "the state for 'there is no number'"; so the four `unknown` badges and the badgeless rows are
    the same disagreement, and no badge was added or removed on this evidence. What closes it is one
    sentence per label, written in `DESIGN.md` as `ADR-0006` directs, plus a ruling on whether an absent
    value is a figure the badge owns or a state `AbsenceValue` owns. **Owner decision; `:1935` and `:2322`
    are the two lines that must disagree with each other or be changed.**

    *Line numbers as re-read 2026-10-09, appended by the contract-reconciliation pass; the sentences above
    are untouched. This file moved under concurrent editing while this entry was being written, so the
    pointers in it now read: the SCR-CAR-012 Figure/Source table is `:1957`-`:1965` — the deck tally row
    `Confirmed` is `:1961`, "Current value, target, cap" `Confirmed` is `:1964`, `atCap()` is `:1962` and
    the expected-gains row is `:1965` — and the Skill Point coverage `Calculated` sentence is `:2323`. In
    `TrainingCard.vue` the Energy cost badge is `:234`, the deck tally badge is `:242` and the
    target-deficit badge is `:251`; `:233` is the Energy cost **span** carrying `costTitle`, which is the
    row this entry's first sentence means. The proposal-side counterpart, carrying the vocabulary table and
    the presentation options, is `docs/research-scratch/PLANS-AND-BRIEFS.md` §"provenance-and-absence-contracts.md".*

    *Ruled 2026-10-09 (owner), appended; the entry above stands as written. The axis is per surface class
    and is now defined in `DESIGN.md` §5: reading-versus-derivation on the Trainer Advisor's numbers,
    source strength on the Database reference views, neither reaching the other. The four chips that sat
    beside absences were removed as **policy** — the settled absence rule fixes how an unrecorded value
    renders and says nothing about a badge beside it, so the earlier framing of that change as enforcement
    was too strong. `Unknown` survives only where it names how well a row is sourced, which is the single
    reference row at `config/reference.php:105`; `state="unknown"` now appears zero times in
    `resources/js`. `Estimated` was ratified in its shipped sense (a weakly sourced figure), and the
    opt-in model that `ADR-0001` §3 describes is recorded there as unbuilt. What this item still owns is
    the record of the contradiction itself, which stays because the dated text above is what a future
    reader needs to know the disagreement was real and when it closed.*

20. **A binding rule says the constants behind a number are visible; the build puts them on hover.**
    `ADR-0001` §2's replacement for Planner Rule 4 — carried into `ADR-0020` §2's guardrail list unchanged —
    is "every derived number is a pure function of entered `turn_entries` plus a declared, versioned
    constant set, **and the constants used are visible wherever the number appears**." On the surfaces this
    pass audited, they are not: the training card's Energy cost renders its source, its read date and its
    stale flag only in a `title` (`TrainingCard.vue:93-99` composes the string, `:223` attaches it), and the
    same shape carries the two Skill Point coverage figures (`SkillsPlanner.vue:184`, `:186`) and the ten
    race facts (`RaceCard.vue`, whose *absent* rows were migrated to a reachable disclosure while its
    *present* rows still hold their provenance in a `title`). The stale flag is the load-bearing one:
    `ADR-0001` §7 names session cost 17–28 and injury −5 to −10 as the two most load-bearing constants and
    records both as coming from a 2023-02-25 source flagged STALE, so a Trainer reading `E−28 … E−17` with a
    `Confirmed` chip and no mouse hover is told less than the ADR requires. This is the state `DESIGN.md` §1
    calls **Intended** — shipped, diverging from the contract, named rather than normalised — and it is
    recorded here rather than fixed because the open question is presentation, not permission: how a source,
    a date and a stale flag surface inside a dense evidence row without costing the row its scanability is a
    `DESIGN.md` decision, and §5's absence rule ("a caller that already prints its reason as visible prose
    beside the marker needs no component") speaks to absences, not to a present value's provenance. **Owner
    decision on the presentation; the requirement itself is already binding.**

19. **Lessons have no verified vocabulary to build a surface from, so the app has none.** Investigated
    2026-10-09 (Grand Concert Slice 8) against the §2 authority chain. **No production code changed**, and
    the absence is now held by a test rather than left as a paragraph to agree with and forget.
    What is settled first. Cygames' `[Global]` notice 905 prints **lessons**, **songs** and **concert
    techniques** in the company's own English, and the loop is sourced: training pays Performance, the Lesson
    menu spends it, a Lesson pays an immediate bonus and a Song Lesson queues a Live Bonus that switches on
    after the next live (`docs/scenarios/07-grand-concert.md`, "The loop, in order", steps 1-2 and 4).
    What is not settled, each item taken from the reference doc's own §2.8 and §2.9 accounting rather than
    inferred: the two bonus layers are **row 51**, which the notice never names; the 23 Song titles and the
    language they display in are **row 49**, still open; the Lesson confirm and reserve button labels wait on
    a capture; and every magnitude is unpublished — no cost curve, no per-level value, no Hype-per-Song, no
    Live Bonus ladder — while the printed Song cost figures carry no type attribution at all, so no figure can
    be named as belonging to a given Performance type.
    That is why this stops before an enum. A string-backed enum is honest only when its cases are the client's
    words, which is exactly what makes `App\Enums\PerformanceType` legitimate. A `LessonKind` would have to
    partition Lessons on publisher prose — the guide's English for the first kind is "Live Techniques", the
    notice's is "concert techniques", and the corpus deliberately declines to pick — and would then refuse any
    value outside a set the client was never read stating. A cost or effect field is the same failure with a
    number on it.
    What the mechanism already supports: `turn_events` is the canonical home for an observed scenario event,
    `TurnEventType::Scenario` is the catch-all, and `deltas` is nullable precisely because an event may fire
    with no consequence to record. A Lesson therefore needs no new table, route or state object — it needs a
    capture.
    `tests/Feature/LessonEvidenceBoundaryTest.php` (8 tests) pins that boundary structurally rather than by
    word, because the Slice 3-6 refusals name the thing they refuse ("no source … states what a Lesson costs")
    and that is the documentation working: no Lesson enum, payload class, model, table or column; no
    `lessonPayload()` reader; no Lesson route or URI; no Lesson word promoted into `lang/en/uma.php`, which is
    the map that states what the client prints; a `lesson` key on the turn write collected as nothing and
    stored as nothing, so a speculative input cannot half-work by accident; `performance_input` still the only
    Grand Concert capability flag; the panel map still every-flag-off in both directions; and a `Scenario`
    event persisting with `deltas` null while reading as no typed payload.
    **Reopens when** a client capture of the Lesson list lands — `docs/UMAMUSUME_REFERENCE.md` §2.8 names it
    one of the two screens that would clear most of rows 48 to 52 — resolving row 49's titles and language,
    row 51's two bonus layers, and the confirm and reserve labels. Cost and effect magnitudes stay a separate
    question, since no screen text resolves an unpublished curve. Whether the scenario gains a Lesson surface
    at all remains the owner's, and §2.8 points the answer at this file.

   **Re-checked 2026-10-09 (Slice 9): the gate is still shut, and one reason got sharper.** Searched the whole
   corpus for new Lesson evidence rather than assuming none had arrived — no commit since the primary read
   touched scenario evidence, `docs/scenarios/07-grand-concert.md:5` still reads **Last Verified 2026-10-05**,
   rows 49 and 51 are still open at `:204`, no capture artifact anywhere is named for the scenario or its
   screens, no file under `docs/research-scratch/screenshot-notes/` mentions a Lesson or a concert technique, and
   the reference-run trackers hold no Lesson row. The finding worth keeping is a trap in the raw read itself:
   `SCENARIO-PUBLISHER-REFERENCES.md:2361-2363` and `:2370-2371` do contain the English words "Live Technique",
   "songs", **confirm** and **reserve** — but each sits outside a parenthesised **JP** string (`ライブテクニック`,
   `楽曲`, `習得`, `予約`), which is Game8 translating for an English readership, not the `[Global]` client
   printing. So "the words exist in the corpus" is true and "the words are client copy" is still false, and the
   first must not be read as the second: an enum built from them would encode a translator's choices as the
   game's, the mistake `docs/UMAMUSUME_REFERENCE.md` §2.9 exists to prevent and the one row 48 caught on
   "Mental". The reopen condition is unchanged — a `[Global]` capture of the Lesson menu, the one screen §2.8
   names as closing row 49, row 51 and the confirm/reserve labels together. **Slice 9 therefore adds no
   production code, no test and no flag: `docs/Our-Grand-Concert-plan.md:434` gates its own successor on Slice 8
   establishing a valid Lesson representation, and Slice 8 established that it does not exist.**

21. **Songs have a settled noun and a settled count, and nothing else a surface could read.** Investigated
    2026-10-09 (Grand Concert plan Slice 11, the Songs evidence gate) against the same §2 authority chain. **No
    production code changed**, and no new code is justified, which is a different outcome from gap 19 and worth
    stating separately.
    Settled first, because it is not the part that blocks. **songs** is Cygames' own English (notice 905), so the
    noun needs no capture, and the **23** and its availability segments ("from the start", "after 4 turns", "after
    the 1st/2nd/3rd live", "finale") are corroborated row for row by both publishers — `docs/UMAMUSUME_REFERENCE.md`
    §7 row 49 matches each of the 23 on effect text and cost figures and treats the count and the segment gating as
    settled while leaving the naming open.
    What is not settled is everything a field would carry. Row 49 is **Recorded as a naming gap, not resolved**:
    Game8 prints English titles, GameTora prints romaji JP, and neither column is a measured `[Global]` client
    string. This pass added the measured negative that closes the last local escape hatch — nine distinctive
    fragments from the `docs/scenarios/07` title table were grepped against every file in `database/seeders/data/`:
    **eight return 0 hits anywhere**, and the ninth, `Umadol`, matches only in unrelated client skill and card names
    (`Rising to Umadol Stardom!`, `Umadol★Onstage!`), never as a Song title. No committed file holds a Song title, a
    Song cost or a Song effect. The one local scenario JSON in the tree
    (`.scratch-uma/cited/static_scenarios.json`, a gitignored GameTora scratch copy that no commit has ever touched, not a
    `[Global]` export) carries no Song key either. So row 49 is not closable from data this repository already has;
    it needs the frame, and `grep -i song database/migrations/` is empty, so no column could hold one today. Costs
    are printed as
    a number sequence per Song with no recoverable type attribution (`docs/scenarios/07:102-103`), and the five
    all-Songs totals are printed without column labels (`:131-132`), so no figure can be named as belonging to a
    Performance type. Every effect pair carries a magnitude that is third-party prose, and the facility-to-type
    mapping that would give the resource half its meaning survives only as icon keys and is labelled an inference
    (`:208-211`). Whether buying a Song consumes a turn, and what the client calls the action, are unpublished:
    `:212-214` says the turn shape of the live events was never published as a turn list, and `:215-216` records the
    localisation question as "the same single capture away as the rest".
    Two representations were considered and both fail. A string-backed `Song` enum would have to pick a language the
    client was never read stating — the exact failure row 48 caught on "Mental" — and would then refuse any title
    outside it. A Song count on the run would state that the tool knows *when* a Song arrived, when the only
    published gate is a segment, not a turn, and a count with no timing is a progress bar toward the 16 and 18
    thresholds, which is the derived advice every boundary in this scenario's work has refused. The narrow truthful
    record a Trainer could actually make — "I took this Song Lesson at this point" — is already carried by the
    existing mechanism: `TurnEventType::Scenario` plus `source_name` plus nullable `deltas`, the same finding gap 19
    reached for Lessons, and a Song row beside a Lesson row would be one event under two names.
    The absence is guarded, not merely asserted: `tests/Feature/GrandConcertPanelTest.php:93` refuses any `song`
    string in the panel payload and `tests/browser/grand-concert-panel.spec.ts:98` refuses one in the markup, both
    committed before this gate ran.
    **Songs — BLOCKED BY EVIDENCE. Reopens when** the same single `[Global]` capture gap 19 names lands: the Lesson
    menu, which resolves row 49's titles and language, row 51's two bonus layers and the confirm and reserve labels
    together. Magnitudes stay a separate question: a frame resolves what the client prints, not a cost curve no
    source publishes. Whether the
    scenario gains a Song surface at all remains the owner's, and `docs/UMAMUSUME_REFERENCE.md` §2.8 points that
    answer at this file.

22. **Live Bonuses have a corroborated structure and six English names for three objects, none of them
    measured.** Investigated 2026-10-09 (Grand Concert plan Slice 14, the Live Bonus evidence gate) against the
    same §2 authority chain. **No production code changed.** The gate closes, and it closes for the opposite
    reason from gap 19: the *shape* of this mechanic is the best-corroborated thing in the scenario, and the
    *vocabulary* is the worst-evidenced. A field needs both, so a shape alone builds nothing.
    What is settled, at tier A and B rather than at the client. A Lesson pays two layers of reward and one of
    them is deferred. GameTora names both (`習得ボーナス` immediate, `ライブボーナス` queued, "not immediately go
    into effect … but rather be 'queued' up for activation after the next live happens",
    `docs/research-scratch/SCENARIO-PUBLISHER-REFERENCES.md:2373-2380`). Game8, independently, describes the same
    deferred behaviour while collapsing both layers under one heading: "Mastery Bonus — Takes effect after
    concerts, providing bonuses like Friendship Training Effectiveness, Specialty Priority, and Support Chain
    Event Frequency" (`:2201-2205`). Two publishers that disagree on every noun agree that a song-bought bonus
    switches on after a concert. §7 row 51 records exactly that split and adopts GameTora's partition "for the
    mechanics", with "neither name … adopted for display".
    What is not settled is every word and every number, and the word problem is worse than the Songs case. There
    are **six circulating English renderings for three objects**: GameTora's *Friendship Bonus / Speciality Rate
    Up / Support Event Chance Up* (`docs/scenarios/07-grand-concert.md:82-83`) against Game8's *Friendship
    Training Effectiveness / Specialty Priority / Support Chain Event Frequency*. Neither set is a measured
    `[Global]` client string, and the one tier-S source in the corpus names neither layer at all: Cygames' notice
    905 "names neither bonus layer, so row 51 stands open between the two guides"
    (`SCENARIO-PUBLISHER-REFERENCES.md:2503`). Its only neighbouring sentence, that songs and concert techniques
    "have various effects, such as increasing your parameters, recovering energy, and boosting training effects"
    (`:2486`), is about what a Lesson pays in general; reading it as the deferred layer is **inference, not
    evidence**, and is recorded here as inference.
    Two measured negatives, both local, both new to this gate.
    * **The app's own committed dictionary reproduces the guides' disagreement and misses the third type.** All 35
      rows of `database/seeders/data/support_effects.ca447e53.json` were read: `友情ボーナス` is id 1 with one
      English name, `得意率アップ` is id 19 with **two conflicting ones** (`name_en` "Specialty Priority",
      `name_en_eon` "Specialty Rate Up"), and `サポート連続イベント率アップ` has **no row at all** — id 26 is
      `イベント効果アップ`, a different string. `GametoraSupportEffectParser.php:24-27` documents that `name_en`
      falls back to `name_en_eon`, so the divergence is inside one file from one source, and the third type of a
      three-type mechanic is absent from the only dictionary this application stores.
    * **"Friendship Bonus" is already on screen, and that is a trap, not a settlement.** `SupportEffect.php:17`
      says the table exists so "the UI can say 'Friendship Bonus' without hardcoding a label per id", and
      `SupportCardPageTest.php:85,93,253,261` assert it renders on the support-card index and detail. So the word
      is displayed copy today — as a **support-card effect name from a tier-B GameTora dictionary**, in a different
      domain, with no client capture behind it. Two hazards follow: a Live Bonus may not read as settled
      vocabulary because its label is already printed somewhere, and it may not be joined to `support_effects.id`
      either, because no source states that the scenario's deferred bonus and a card's effect are one counter rather
      than two that share a name.
    Magnitudes are split in a way the roadmap's shorthand hides, and getting it right matters for what a future
    slice may do. "No Live Bonus percentage ladder" (`docs/scenarios/07:205-207`) is **true and narrower than it
    reads**: the per-level progression is unpublished, while the **first-instance value of each type is printed**,
    row for row by both publishers, inside the Song table — `Friendship Bonus +5%` and `+10%`, `Speciality Rate Up
    +5`, `Support Event Chance Up +1` (`:107-129`). So "no number exists" is false. What kills it anyway is the
    same ruling gap 21 reached for Songs: every one of those figures is third-party prose (`:3337-3338` of this
    file's own §7-21), it rides on a Song title whose language row 49 has not settled, and the pages "say levels
    exist and never quantify" them. A `+5` field would be a publisher's arithmetic presented as the game's.
    Trigger, effect and persistence, dimension by dimension. Trigger: song Lessons pay it, both publishers
    (`docs/scenarios/07:80`, `:2201-2205`); whether the automatically granted Songs (`Make Debut!`, and the
    finale's `GIRLS' LEGEND U`) pay a bonus too is **not stated** — GameTora's "Automatically gained songs also
    count" sentence is about the Hype gauge (`:2368-2369`), not about bonuses, and reading one onto the other is
    inference. Effect: the three names all point at training-side quantities (friendship training effectiveness,
    specialty rate, support chain-event chance), never at a race or live outcome — tier B. Persistence and
    stacking: "stay in effect for the entirety of the training run and have levels that can be raised by doing
    lessons with the same bonus" is **single-source GameTora** (`:2379-2380`); Game8 corroborates the activation
    moment only, and nothing corroborates the level-up rule or a replacement rule.
    Every candidate representation fails, and the mechanism is already sufficient without one. A `LiveBonusType`
    enum would have to choose among six renderings the client was never read stating and would then have to name a
    third case no committed row supports — it fails the test `App\Enums\PerformanceType` passes, which is that its
    five cases are notice 905's own words. A percentage, level, duration or stacking field is the single-source
    problem with a number on it. A "current Live Bonus" reader would need the activation moment, the permanence
    rule and the level-up rule all at once, and deriving it from observations the app cannot time is the
    observed-versus-derived line every slice in this file has held. A `live_bonus` key on the turn write has
    nothing truthful to put in it, and an unrecognised key is already refused in the open by
    `LessonEvidenceBoundaryTest.php:84`, which pins that such a key is collected as nothing and stored as nothing.
    What a Trainer can record today is the honest answer: `TurnEventType::Scenario` with `source_name` and nullable
    `deltas` already carries "I queued a Friendship Bonus this turn" with no new enum, table, column, route, flag or
    component, the third time this file reaches that finding (gap 19 for Lessons, gap 21 for Songs, here for
    bonuses) and for the same reason.
    The absence is guarded rather than merely asserted. `GrandConcertPanelTest.php:103`'s refusal list grew from
    five words to eight on this gate, and now refuses `live bonus`, `practice bonus` and `mastery bonus` in the
    cockpit payload beside `song`, `lesson` and `hype`; the run passes at 6 tests / 122 assertions. No structural
    refusal file was added, because the structural half of this boundary is already pinned by gap 19's
    `LessonEvidenceBoundaryTest` for the same shape (no enum, no payload class, no table, no reader, no route, no
    capability flag, no promoted `lang/en/uma.php` word), and a near-identical second file would be a duplicate
    guard rather than a new one.
    **Live Bonuses — BLOCKED BY EVIDENCE. Reopens when** the same single `[Global]` capture of the Lesson menu that
    gaps 19 and 21 name lands, and it owes this gate three specifics: the layer label or labels as the client
    prints them, each of the three type names as printed, and which type each Song row carries. One cheaper local
    route is worth trying first and does **not** close the gate on its own: `DESIGN-CORPUS.md:4261` records **Our
    Grand Concert: None found**, and across the corpus's screen-type table (`:4269-4282`) no frame is documented as
    a support-card effect list, only rail avatars, a Career Profile "Support Cards" row and an unread **Perks**
    button (`docs/research-scratch/screenshot-notes/Screenshot 2026-07-17 234912.md:11`). Support effects are
    server-wide rather than scenario-specific, so a frame that shows a card's effect list would measure the client's
    word for `友情ボーナス` and `得意率アップ`. That settles two of six renderings for the *support-effect* domain;
    only a Grand Concert frame settles that the deferred bonus prints the same words, and neither settles a ladder,
    which no screen text can supply.

23. **Promo Concerts are the one Grand Concert mechanic whose name is already official, and the app still has no
    truthful place to put one.** Investigated 2026-10-09 (Grand Concert plan Slice 16, the Promotional Lives
    evidence gate) against the same §2 authority chain. **No production code changed** and **no test changed**, and
    the gate closes for a reason opposite to gaps 19, 21 and 22: those three are blocked on *the word*, and this
    one has the word and is blocked on *the calendar and the lifecycle*.
    The naming half is settled, and settled at the top of the hierarchy. Cygames' `[Global]` notice 905 prints the
    events as **Promo Concert** and **Grand Concert**, "Four Promo Concerts and one Grand Concert are held, making
    for a total of five concerts", "Concerts are held biannually starting from the second half of December during
    your trainee's junior year", and it prints **Great Success** as what the gauge's ceiling yields
    (`docs/research-scratch/SCENARIO-PUBLISHER-REFERENCES.md:2477-2490`). Game8, independently, uses the same noun:
    "Focus on Promo Concerts and Training" (`:2193`), "Promo Concerts, which are held every 6 months starting in
    Late December of Junior Year" (`:2196`). `docs/UMAMUSUME_REFERENCE.md` §2.9 already ruled this on the day of
    the primary read: the notice's words are "Game8's vocabulary rather than GameTora's 'Promotional Lives'"
    (`:1465-1468`). So the count (four plus one) and the cadence (biannual, from late December of Junior Year) are
    `[S]`, which no other Grand Concert mechanic in this file has ever had.
    **The roadmap's own Phase D noun is the weakest of the three voices.** "Promotional Lives" is GameTora's
    rendering of the JP word (`:2361`, `:2392`), not the client's. The guards already encode the right asymmetry
    and needed no edit: `GrandConcertPanelTest.php:107` and `tests/browser/grand-concert-panel.spec.ts:98` both
    refuse the string `promotional live`, while nothing refuses `promo concert`, because that one is licensed copy
    and the other is a guide's. Whether Phase D of `docs/proposals/Our-Grand-Concert-plan.md` is retitled **Promo Concerts**
    is the owner's, and it is recorded here as a question rather than renamed unilaterally.
    What the licensed name does not buy is anywhere to put it, and both candidate homes were measured rather than
    assumed.
    * **`scenario_slots` has no year dimension at all.** The create migration carries
      `scenario_key, kind, slot_label, title, description, month, half, tier, fans_needed, is_mandatory,
      is_maiden_gated, sort_order, source_*` and **no `year` column**
      (`database/migrations/2026_09_27_153416_create_scenario_slots_table.php:37-63`), and the live unique index is
      `(scenario_key, month, half, kind, source_key)` (`…/2026_09_28_180544_add_source_key_to_scenario_slots.php:29-32`),
      so a Late-December concert in one career year and a Late-December concert in the next collide, and
      `source_key` is a fetch identity, not a year. `ScenarioSlot::VALID_KINDS` is `goal_race`, `team_race`,
      `grade_deadline`, `scripted_event`, `free_race` (`app/Models/ScenarioSlot.php:64-70`) — no concert kind — and
      the model's own `saving` guard throws on anything else (`:74-77`).
    * **`race_catalog_slots` has a `year` but is race-shaped and engine-owned.** It declares a non-null `grade_code`
      (`database/migrations/2026_09_28_180350_create_race_catalog_slots_table.php:57`) plus `distance`, `surface` and
      `track_id` (`:59-62`) alongside `year`, `month` and `half` (`:47-49`), and it is filled by
      `GametoraRaceCatalogParser` from the instance export, whose scenario-scoped rows are exactly the four finals
      keyed to source slot ids (`:74-79`). The Grand Concert's is `final_live => our_grand_concert` (`:78`, the
      value KI-71 corrected at `480b711`). Searching every committed race name for Concert, Live, Promo or Grand
      returns **zero rows**, so the dataset holds the finale and not the four concerts: the scenario's finale is a
      calendar race row and its Promo Concerts are nothing at all.
    The timing cannot be resolved from the guides into the app's grid without inventing it. No source prints the
    (year, half) pairs: GameTora's segment names are "before the 1st/2nd/3rd/4th Promo Live" and they gate **Song
    lesson unlocks**, not concert dates (`SCENARIO-PUBLISHER-REFERENCES.md:2386-2390`), and Game8's per-year figures
    are the same unlock pattern (`:2214-2215`). Placing the first concert requires knowing which career-year integer
    "junior" is in this application's grid, which is an app-side derivation no source supplies. A milestone
    threshold written from that derivation would be the invented-gate failure, not a representation.
    The lifecycle is unknown in every direction the app would need. Whether a concert occupies a turn is
    unpublished — `docs/scenarios/07-grand-concert.md:212-214` states the turn shape of the live events was never
    published as a turn list. Whether the Trainer can decline one, whether a concert can be missed, and whether
    there is a confirmation, stage or result screen are all unmeasured. GameTora's "You may choose to do lessons
    before stepping onto the stage of a Promotional Live or the Grand Live like you would learn skills before races"
    (`:2401-2402`) is an analogy for the *lesson* step and is not evidence of a concert screen.
    The outcome set is one word deep. **Great Success** is `[S]`; `大成功` is the JP client string; GameTora's "no
    matter if you achieve great or normal success" (`:2399-2400`) is its own English, and no source names the other
    outcomes as the client prints them or says how many tiers exist. An outcome enum would ship one licensed case
    and one inferred case, which is the row-48 failure shape.
    Costs run the other way, and the one official relation cannot be modelled from either end. No source states
    that a concert consumes Performance, and none may assume it because Performance exists in the scenario. What
    notice 905 does establish is causal and official: the gauge's max *guarantees* the outcome — "when it reaches
    its max, your next concert will be a Great Success". The gauge itself is the still-unbuilt Hype / **Live
    Performance Expectations** concept, which this slice must not implement, so the relation stands recorded and
    unmodelled.
    Every payout is single-source. 5 skill points per Technique Lesson and 25 per Song Lesson since the last live,
    and the +50 resource-cap rise, are GameTora alone (`:2397-2399`); "Each Promo Concert grants a stat increase"
    is Game8 alone (`:2224`); "a Great Success raises stat caps" is GameTora alone; "the outcome of the Promo Lives
    feeds the finale" is GameTora alone and names no mechanism. The official notice "publishes no number of any
    kind: no cap, no payout, no pattern, no threshold" (`docs/UMAMUSUME_REFERENCE.md` §2.9), so not one of these
    clears the bar the Performance and Live Bonus slices used.
    Each candidate representation fails on its own terms. A `PromotionalLiveType` or `PromotionalLivePayload` has
    nothing to enumerate: the count is known but unplaceable, the outcome set is one word, and the lifecycle is
    unknown. A `scenario_slots` row set under a new `concert` kind is a schema change — a `year` column or a
    widened unique index — and §11 makes that travel with a migration, an `ARCHITECTURE-ESSENTIALS.md` digest, a
    PRD citation and an ADR; spending that to hold a schedule no source pins to the calendar is backwards.
    Synthetic `race_catalog_slots` rows would fabricate grade codes and race geometry for an event that is not a
    race and write engine-owned catalog data the source export does not contain. A percentage, cost or reward field
    is the single-source problem with a number on it. And an observation is already carried: `TurnEventType::Scenario`
    with `source_name` and nullable `deltas` records "the second Promo Concert happened at turn N and was a Great
    Success" today, in words the Trainer who saw them supplies, with no enum, table, column, route, flag or
    component — the fourth consecutive gate in this file to reach that finding.
    One stale code claim surfaced by this pass and reported rather than edited: the `scenario_slots` migration
    comment still reads "Our Grand Concert has no guide at all"
    (`database/migrations/2026_09_27_153416_create_scenario_slots_table.php:15`), which has been false since the
    2026-10-05 primary read made `docs/scenarios/07` a sourced guide. Per `AGENTS.md` §2 the code wins and the rule
    is stale, so it is recorded here; a schema file's prose is not this slice's surface and §11 keeps migrations
    untouched absent a schema change.
    **Promo Concerts — BLOCKED BY EVIDENCE. Reopens when** two artifacts land, and `docs/scenarios/07`'s own "What
    would close the rest" list already names both: a `[Global]` capture of the **pre-live / backstage screen**
    (item 2, sought there for the gauge label) showing the concert's own name and whatever the client calls the
    action, **and** a `[Global]` capture of the **career calendar or goal row** showing where the four Promo
    Concerts actually sit, since only a screen settles a (year, half) position and the noun alone cannot. Either
    half alone is not enough: the first gives an event with no date, the second a date with no lifecycle.
    Magnitudes stay a separate question from both — 5 / 25 skill points, the +50 cap rise and the stat increase are
    claims no screen resolves, because no source publishes them at all.

24. **Five panel registrations can never mount from config, and one capability flag asserts an input that
    is honored on a different surface.** Measured 2026-10-17 (design-contract pass, plan slice 0.11):
    `ScenarioPanel.vue:74-78` registers renderers for `ura_mandatory_ladder`, `happy_meek`,
    `career_milestones`, `pre_final_review` and `team_race_facility` (the
    `resources/js/pages/Career/Cockpit/Panels/` components, landed with the Phase 7A.1 panel extraction),
    but no scenario's `panels` block in `config/scenarios.php` carries any of those five keys and
    `panel_labels` (`:79-87`) omits all five, so no run composes any of them: five dead destinations on the
    config side of a wired surface. The 2026-10-17 owner-check pass described these as *registered without
    renderers*; that half is now stale, and the pending owner ruling (the execution contract's owner-gated
    queue item 1) is config-side only - compose keys and labels, or retire the registrations and components. No shipped screen lies today,
    because the panel map simply never receives the keys. Separately, `config/scenarios.php:1006`'s
    `performance_input => true` on Our Grand Concert has no Inertia or component consumer, but it is not
    unconsumed: `TrainingRun::acceptsPerformanceObservations()` (`app/Models/TrainingRun.php:1181`) reads
    it and `TrainingDecisionController` passes the result to the turn rail, where the performance
    observation input ships (`LessonEvidenceBoundaryTest` asserts it) - honoring the flag as rail input, per
    the model's own docblock sentence "A turn-rail input is not a panel", not as a scenario panel. The owner's
    remaining question (contract queue item 7) is whether that is the ruling's semantics or the config flag promises
    a panel; this file's surface inventory keeps the panel absent.
    **Type:** Owner-gated ruling (both halves), not an implementation gap.

25. **The Snapshot screens have no row in this file.** Measured 2026-10-17 (plan slice 1.7):
    `routes/web.php:107-112` registers `career.snapshot` (`GET /career/snapshot`),
    `career.snapshot.setup`, `career.snapshot.review` and `career.snapshot.store`, all served by
    `SnapshotController`, and none of the four appears in §3's screen matrix or in a §4 section -
    `grep -n "Snapshot" SCREEN_SPEC.md` returns no heading. §1 puts every `routes/web.php` screen in
    scope, so this is an omission rather than a deliberate exclusion; the routes are already described
    as "Record an in-progress career in one pass" in the UI/UX context brief's route table. Recorded,
    not filled: authoring the three screen sections is a documentation pass, so plan slice 1.7's
    Month-default fix travels without a row to update.
    **Type:** Documentation Gap.
    **Dated note 2026-10-17 (plan slice 1.12 / 0.6, riding the gap above):** the same absence shapes
    where this slice's evidence lives. Its acceptance names "the snapshot form's required selects
    expose `aria-required=\"true\"`", and with no row for that screen there is no page walk to put the
    case in, so it lands as a component-level case against the real SFC
    (`tests/browser/base-select.spec.ts`, mounting `resources/js/components/Form/BaseSelect.vue` in an
    in-spec Vite server that never touches `public/build`). The case covers both template branches -
    the labelled one and the bare one, which is the one the Snapshot form renders - and records why
    the assertion is on the rendered attribute rather than on the accessibility tree.

26. **Three register entries move, and one is measured larger.** Appended 2026-10-22 (UX-audit fix pass),
    in the register's own form. Each bullet states what closed and what the evidence is; none of the
    sections above is rewritten.

- **F-14, the Database hub's missing door — CLOSED by code.** `GET /database/sources` was registered
  and served and had no link anywhere in the app. `DatabaseController::index()` now lists it as a ninth
  area; `DatabaseHubSourcesLinkTest` fails if the payload loses it, and `database.spec.ts` asserts the
  rendered link and its `href`. The SCR-SYS table row is corrected by the dated note in §4.
- **The absence channel on the Cockpit and scenario panels — REDUCED, not closed.** The audit's
  §7-17 single-line sweep reported 17 sites across 9 files. That sweep was incomplete in a way this
  pass measured: a source scan that reads each element's own text finds **74** elements that render
  `N/A` and carry its reason only in a `title`. Six are migrated here (`ScenarioPanel`, the Trackblazer
  route planner's floor cell) or have the redundant `title` removed where the reason was already
  printed (`TrackblazerFatiguePanel`, `UraMilestoneTracker`, `CareerGoalsPanel`, `TeamRankLadderPanel`,
  `UraMandatoryLadder`); `DataTable` and `SubCell` — the two components that stood in for the whole
  pattern — now render `AbsenceValue`, which is where the remaining hosts would land.
  `tests/Feature/AbsenceChannelTest.php` pins the migrated set and ratchets the remaining 74 so the
  backlog cannot grow while it waits. **The register's "17 sites" figure is superseded by 74+6.**
- **§7-24, the five dead panel keys — unchanged.** Re-read on this tree and still accurate: five keys
  registered in `components/scenario/ScenarioPanel.vue:74-78`, absent from `config/scenarios.php`'s
  `panel_labels` (`:79-87`), composed by no scenario's `panels` block. No fix attempted.

27. **`/database/sources` is a live screen with no `SCR-*` row, and that is a second instance of the
    §7-25 class.** Measured 2026-10-22, while filing §7-26's first bullet. `routes/web.php:301` registers
    `database.sources` (`GET /database/sources`), `DatabaseController::sources()` serves it, and
    `resources/js/pages/Database/Sources.vue` renders it — so it is in scope under §1, which puts every
    `routes/web.php` screen in this file. It has **no row in §2's inventory, no row in §3's matrix, and no
    §4 section**; its only coverage in this file is the hub note that now links to it. `grep -n "Data
    sources" SCREEN_SPEC.md` before this pass returned nothing but the hub prose.
    *Type:* Documentation Gap, and the same class as §7-25's four Snapshot routes.
    **It also perturbs a figure another document reasons from.** `docs/proposals/frontend-architecture-plan.md:506`
    (A15) states the corrected coverage claim as "**55 pages: 50 registry screens, 3 error documents,
    `index`, and `help`**", with 50 of 50 drawn. If `/database/sources` is a live screen with no registry
    row, then "50 of 50" undercounts by this screen — and by the four Snapshot routes §7-25 records — so
    the registry total is at least 55 screens if all five are in scope. That document is held by another
    session and is not edited here; the arithmetic is recorded so its owner can reconcile it against this
    item and §7-25 together. **D2's parity matrix and the "50 registry screens" set both depend on the
    answer**, which is why this is filed rather than left in the audit report.
    **Open question (owner): does the screen get its own `SCR-SYS-*` row, or is the hub's row widened to
    cover its sub-pages?** Widening would retroactively cover the five reference views too, which the
    current `SCR-SYS-005/006/007/008/009/010` heading already bundles. This file records the gap and does
    not author the row: authoring a screen section is a documentation pass, exactly as §7-25 records.


| Question                                                      | Authority                                                                                                                                                                                                       | Corroboration                                                                                                                             |
| ------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| Which screens exist, their URLs and names                     | `routes/web.php` (+ `routes/api.php`)                                                                                                                                                                           | README table (stale on `/design-preview`, §7-1)                                                                                           |
| What a screen shows and how it got there                      | Controller methods                                                                                                                                                                                              | View files; docblock citations to PRD/ADR/KI                                                                                              |
| Validation and business refusal                               | `app/Http/Requests/*` (single owner per boundary)                                                                                                                                                               | Model saving guards behind them (deck/circles/shop); `ScenarioCaps` as the one ceiling arithmetic owner shared by form, band, and preview |
| Authorization                                                 | There is none by design: `ARCHITECTURE.md` §8, NFR-1; every `authorize(): true` is the evidence                                                                                                                 | Nested ownership 404s in `TrainingRunController`                                                                                          |
| Which panels a scenario shows                                 | `config/scenarios.php` composition matrix (D-240: the ONLY place scenario names enter the layout path)                                                                                                          | Panel components self-gate; `GoalPanelsOnRunDetailTest` absence checks                                                                    |
| Displayed label vocabulary                                    | `lang/en/uma.php` (enum labels keyed by case name) + client-captured strings per audit I-3/Part 5                                                                                                               | `EnumLabelTest`; lore gate `composer lore`/`tools/lore.php`                                                                               |
| The user-facing noun for a run                                | `DESIGN.md` §6's 2026-10-17 amendment: "career" is the printed word for the stored run; identifiers (`training_runs`, `runs.*`, controllers, tests) never change with copy | The Phase 5 copy pass's rendered-copy tests, when it lands; the sidebar's existing "Careers" is the shipped evidence |
| What rendered copy may name                                   | `DESIGN.md` §6 (client vocabulary) and this file's 2026-10-17 identifier rule (plan slice 0.5): repository-internal identifiers — `KI-nn`, `ADR-nnnn`, `D-nn`, `G-nn`, `SCR-*`, `F-xx` — never appear in shipped strings; a spec row citing one names provenance for maintainers, and the screen is to print the reason's own sentence. Enforcement state 2026-10-17: two server-composed strings still carry ids inside the user-visible `title` (`RaceStripBuilder.php:63` prints `(KI-17)`; `RaceFacts::forSlot()`'s held-fact reason names `` `ADR-0016` `` with literal backticks) - named, not normalised; the strip is Phase 12's copy pass with the specs that assert those sentences | `RenderedCopyHygieneTest` sweeps rendered copy; the contract pass's identifier grep over this file |
| Where the wizard's marking and its saved state each live      | The 2026-10-13 owner ruling in `SetupDraft::visited()`'s docblock (the step bar marks visits) and `DESIGN.md` §5's absence-channel rules (saved state renders as page copy); recorded by this file's 2026-10-17 dated notes on `SCR-CAR-002` and `SCR-CAR-010` | KI-103's open two-option decision on the dead `saved` disjunct; the per-step stored-choice lines and `SCR-CAR-010`'s warnings as the shipped copy channel |
| Visual system, tokens, contrast, motion                       | `DESIGN.md` (+ corpus `docs/research-scratch/DESIGN-CORPUS.md`)                                                                                                                                                 | `DesignTokensTest`, `FlashBannerTokensTest`, gate G-18/G-19/G-20                                                                          |
| State coverage duty (empty/loading/error)                     | `ARCHITECTURE.md` §7 + ADR-0007 (server-rendered scope)                                                                                                                                                         | Per-screen empty states as documented above                                                                                               |
| Artwork: whether a file may be shown, and how absence behaves | `ADR-0021` (Decisions 3, 5, 6) + `DESIGN.md` §4.7                                                                                                                                                               | `PRD.md` OQ-6 for placement on a screen, open; `PRD.md` §6.13 for uploads, still cut; §7-16 above                                         |
| Automated behavioral expectations                             | `tests/Feature/*` Pest suite (HTTP via `Http::fake` fixtures; no network)                                                                                                                                       | Test names cited per screen                                                                                                               |
| Known defects and rulings                                     | `KNOWN-ISSUES.md` (live register; history in `docs/research-scratch/AUDIT-AND-VERIFICATION.md`)                                                                                                                 | Inline KI references above                                                                                                                |
| Screen-level UX findings & decisions owed                     | `docs/research-scratch/AUDIT-AND-VERIFICATION.md`, section `## UIX-AUDIT-TRAINING-RUNS.md`                                                                                                                      | Part 7 landed/closed ledger                                                                                                               |
| When sources disagree                                         | `CONSTRAINTS.md` > GATE-REGISTRY > ADRs > DESIGN > slice plans (`AGENTS.md` precedence; `ARCHITECTURE.md` over its digest; `PRD.md` is product truth) — conflicts are recorded here (§7), not silently resolved |                                                                                                                                           |

### HFW-OVERRIDE register: career layout parity (2026-10-31)

The nine career run screens were brought onto the ported `.g-*` composition primitives and each
savebar into the column its wireframe draws. Six divergences survive on purpose; each names its
authority, so a later pass re-opens a decision rather than re-discovering the gap.

| Screen | Override | Authority |
| --- | --- | --- |
| Cockpit (all four scenarios) | The advisor prints a "Priority" label above the recommendation on every scenario, and Unity Cup's HFW draws no priority line — it shows only "Recommended". | Priority is the recommendation's context, not a section of its own: `cockpit-trackblazer.html` and `cockpit-grand-concert.html` both carry a "Priority" small-caps label above their "Recommended" label, so the field is not a divergence on those two — only its label and position vary. Unity Cup is the one variant whose HFW omits it, because its due obligation opens the card as a warn block and the priority sentence would state that same fact twice; the app suppresses the line in exactly that case. |
| Cockpit (all four scenarios) | The advisor's obligations table sits after the recommendation block, labelled "Obligations". | `cockpit-unity-cup.html` draws the table last, under an "Obligations" sublabel, and its annotation key's first item for that card is "The recommendation, its reason and its cost all live in one block" — the table is what qualifies them. The rows are `advisor.decision.objectives` (`NextDecision.vue:77`, rendered `:163`), not a separate obligations field. |
| Skills | `.savebar` survives with no primary in it, as a status strip (plan count + "Clear plan"); the single commit is the budget card's "Learn planned skills". | `career-skills-planner.spec.ts:84` pins `.savebar` count 1, and `skills-planner.html` draws no savebar at all. Keeping the class and removing the second `.btn-primary` satisfies UX-6 (one accent) and UX-7 (last item carries the action) without deleting a spec-pinned element. |
| Deck (`/training-runs/{run}/deck`) | No friendship-gauge pill and no gauge track, in any state. | No column stores a gauge (`database/migrations/*.php`, `SupportSlot.vue`, `Builder.vue` all return zero `gauge` matches), and `SupportSlot.vue:192-196` carries `DOMAIN OVERRIDE (DM-8)`: the client gives a Pal card no friendship gauge at all. `UMAMUSUME_REFERENCE.md:763-773` (§1.4.1) is the source for the Pal effect profile the card prints in its place. A three-state pill whose positive/neutral states no column can produce would be furniture (UX-10). |
| Cockpit | The `▼ Career tools` disclosure still sits below the HFW's last region, carrying the run identity form, the turn correction form, a delete-turn action and a delete-run action. | The disclosure is the interim home for the writes `Runs/Show.vue` owned before F2 (2026-10-09) retired that screen, and v3.x's separation — the cockpit is a read of the run plus one action, writes live on the desks that own them — arrived after it was built. The three doors it needs do not exist yet, and deleting the disclosure before they do makes the writes unreachable, which is a data-loss bug rather than a fix. The debt is filed as `KNOWN-ISSUES.md` KI-144, and the slice as **Slice 6b — Retire the `Career tools` disclosure** in `docs/proposals/frontend-development-update-plan.md`. |

Two further findings from the same pass, recorded because they are defects rather than overrides:

- **`Result.vue`'s export sentence was stale.** It said "No export route is built, so neither
  download exists" while `routes/web.php` has served `runs.export`
  (`GET /training-runs/{run}/export/{format}`) all along. The card now links both downloads, derived
  from `run_url` — which is `route('runs.cockpit')` (`ResultController:187`), not the record URL, so
  the derivation strips that one segment.
- **Some `career-cockpit.spec.ts` cases and the scenario panel specs fail on this tree, and did
  before this pass.** `career-cockpit.spec.ts:267` ("lays out at 1280, 768 and 320 without a
  horizontal scroll") and `:636` ("keeps every section landmark name after the Section adoption")
  both assert the `Races in this run` region, which `Cockpit.vue:1174` renders only under
  `v-if="isActive"`; and `names every absent value and refuses to rank until Energy is entered`
  asserts an `Actions` heading the disclosure no longer renders, while `records Energy through the
  cockpit correction and then marks one action` times out clicking a correction form that sits
  inside a disclosure closed on load. The `unity-cup-panel.spec.ts` suite fails the same way: its
  `openUnityCupCockpit` helper never leaves `/career/setup/scenario`, so every assertion is made
  against the wizard instead of the cockpit.

  Each of these was re-run with `Cockpit.vue` and `NextDecision.vue` checked out at HEAD and
  rebuilt, and each fails identically there, so none is a regression from the layout work. The
  pattern is one cause with three faces: the run's wizard no longer reaches the cockpit the specs
  expect, the `Races in this run` region is gated on an active run, and the `Career tools`
  disclosure holds two of the surfaces the specs drive (see the override row above and
  `KNOWN-ISSUES.md` KI-144). Filed rather than fixed here, because the fix is a decision about
  which of the two is wrong in each case — the assertion or the gate.

### HFW-OVERRIDE register: detail and compare parity (2026-10-31)

The review detail, support-card detail, skill detail and the two comparison screens were brought to
their wireframes in this pass. One divergence survives on the review detail; every other change is
either alignment (a control moved *to* where its wireframe already puts it) or a Floor fix (an
untitled `N/A` moved onto `AbsenceValue`), and neither records here. Two markers drafted for the
review detail were withdrawn before landing for exactly that reason: the `.g-2` band is the
sanctioned container-query port of the wireframe's own `grid g-2`, and the back link now sits in the
head band, which is where `review-detail.html:61-63` draws it.

| Screen | Override | Authority |
| --- | --- | --- |
| Review detail (`/review/{id}`) | The other-candidates table marks the engine's proposal `Proposed`; the wireframe's first row carries `Chosen` in the same pill slot (`review-detail.html:104-116`). | The proposal is not the Trainer's decision. The verdict form opens unset by ruling — `review-detail.spec.ts:67-77` asserts it, and the wireframe's own keybox item 4 ("Confirm is the only filled action, and it is not pre-checked") forbids the alternative — so a `Chosen` pill would claim a decision nobody made. `Proposed` states what the row is; `Use this` is the row's actual way to adopt that record. | Support card detail (`/support-cards/{id}`) | The 64px artwork frame stays in its own row under the sub-nav; `support-card-detail.html:57-58` puts it inside the head row, leading the title. | `PageHeader` exposes one slot (`actions`) and no title-leading slot, so position parity would mean editing a 29-importer component whose h1 classes `page-header.spec.ts:44-46` pins. What the keybox item rules is the ABSENCE behaviour and that holds: a file the mirror does not hold renders nothing at all. |
| Support card detail (`/support-cards/{id}`) | The wireframe's second effects card ("Effects, when no row is stated at the top anchor") is not drawn as a second table; its pattern is implemented inside the one effects table. | `support-card-detail.html:107-127` is an illustration of a shape, not a region every card gets. The shape is the ruling ("a level with no entry is an absence, not a zero"), so the table now prints `1: Not recorded` when the source states nothing at level 1. Measured on this catalogue: 2,756 of 5,114 effect rows have no level-1 anchor, so the pattern is the normal path rather than the mockup's edge case. |
| Support card detail (`/support-cards/{id}`) | The wireframe's `Event | Chain | Choice` card is not drawn. | The wireframe's own footnote says "The event copy is illustrative", and this schema stores skill lists (`hint_skills`, `event_skills`) rather than card events. Inventing event names would be a fabricated client string, which the copy rule forbids; the page keeps its sourced Hinted/Event skill cards instead. |
| Legacy comparison (`/legacy/compare`) | The page keeps a checkbox picker above the comparison; `legacy-compare.html` draws no selection UI at all, because the run pair arrives in `?runs[]`. | The four-run cap and the "no run has a selection yet" state both need somewhere to be seen before a submit. A `<select multiple>` hides its options behind a click and is awkward with a keyboard, and the server refuses a fifth tick with a field error, so the picker shows the limit rather than letting a Trainer discover it from a rejection. |
| Legacy comparison (`/legacy/compare`) | The comparison keeps all sixteen property rows the app stores; `legacy-compare.html:71-83` draws six. | R2: the wireframe's row set is a curated subset, and dropping stats, aptitude axes, tags and notes would remove values this app records and a Trainer compares. The STRUCTURE is the wireframe's — one table with the verdict as its last column; the row set is the app's. `IA-4` ("density is an explicit exemption, never a drift") is why the exemption is named here instead of being taken quietly. |

| Veteran comparison (`/veterans/compare`) | The matrix's first column and header row stay sticky; `veterans-compare.html` draws no sticky region. | Twenty-four rows and up to six careers: a property label that scrolls away from the value it names makes the matrix unreadable at the widths where it scrolls at all. `veteran-compare.spec.ts:165-201` pins the computed sticky style, and the alternative — deleting it — would delete that coverage to match a mockup that never had to render six careers. |
| Veteran comparison (`/veterans/compare`) | The wireframe's per-subject `Best for` row (`Speed cap` / `Aptitude` / `Nothing decisive`) is not drawn. | No source prices a "best for" verdict: `UMAMUSUME_REFERENCE.md:1142` bounds the Spark shape but states no rule that turns two recorded Sparks into a recommendation, and the wireframe's own keybox item 3 forbids the tool producing one ("A comparison that can only produce winners is a recommendation engine"). Under R4 an unsourced in-game claim is deleted rather than paraphrased, so the row is absent and `NOT IN THIS BUILD` names what is not computed. |
| Veteran comparison (`/veterans/compare`) | The matrix keeps every property row the app stores (statistics, ten aptitude axes, counts, tags); `veterans-compare.html:71-83` draws six. | R2: the structure is the wireframe's — one table with `Difference` as its last column — and the row set is the app's. Dropping stats, aptitudes or counts would remove values a Trainer opened the screen to compare. `IA-4` ("density is an explicit exemption, never a drift") is why the exemption is written down instead of taken quietly. |
| Legacy builder (`/legacy/{run}`) | Each parent's Sparks stay **editable rows** (`Kind`, `Applies to`, `Stars`, `Remove Spark`) with the pick radio as the row's last control; `legacy-builder.html:75-82` and `:88-95` draw a **read-only** `Spark | Grade | Carries | (radio)` table. | The wireframe draws a record being read; this screen is the only place a Spark is written. `legacy.spec.ts` drives `Add Spark` and the five kinds through those controls, so replacing them with a display table would delete the write path to match a mockup that never had one. The structure the table exists for — one row per Spark, one pick control in the row — is kept; the editors are the row body. |
| Legacy builder (`/legacy/{run}`) | The wireframe's `Carries` column (`+16 Speed cap`, `+12 aptitude`, `Skill hint`) is not drawn. | No column, payload key or service states a figure per Spark. The one cap number this app holds is the scenario-level raise `StartingCapProjection` sums, served as a prop and never re-derived in the page (ADR-0020 §3, and the preview card says so on screen). A per-row `+16` would have to be computed in the view, which is the derivation that clause forbids; the preview card carries the sourced total instead. |
| Legacy builder (`/legacy/{run}`) | The four grandparent editors (`AncestorEditor`) stay visible under each parent; `legacy-builder.html:70-97` draws only parents and their Spark rows. | The editors carry ancestry state the wireframe's two-card view has no slot for: two names and their own ranks and Sparks per parent, which the stored payload holds and the comparison screens read back. Hiding them would make recorded ancestry uneditable, and the page would still have to render them somewhere. |

**Design note, not an override (both comparison screens).** For rows the wireframe does not draw, a
row where both sides are absent reads `same` in the `Difference` column: the two absences are equal,
and the verdict vocabulary is two-state (`same` / differs), not three. A fourth state
(`both not recorded`) would widen a vocabulary the wireframe's keybox item 1 does not draw, and the
fix for that would be to widen the wireframe, not the column. `/veterans/compare` also keeps one
page-level reading with no cell of its own: the "nothing decisive" note, because it is about the
whole comparison rather than any single row.

Rows for `/legacy/{run}` are appended by its own slice, not in advance.

## 9. Change Log

| Date         | Change                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | Reason                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| ------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| 2026-10-03   | Initial screen specification                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | Repository baseline                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| 2026-10-04   | Section 7 carries a status line for every gap (1 to 15). Resolved: 1, 2, 4, 5 (display half still open), 8, 11, 13 (partly). Deferred with reason: 3, 6, 7, 10, 15. Decision recorded: 9 (`ADR-0018`). Unchanged and not closed: 12, 14. New screen SCR-SYS-002 (Preferences); nav shell now six links; `runs.turns.update`/`runs.turns.destroy` no longer UI-less; SCR-SYS-001's "only one custom error view" state corrected.                                                                                                         | Screen-system gaps dispatch, items A to G. No verdict in `docs/research-scratch/AUDIT-AND-VERIFICATION.md` section UIX-AUDIT-TRAINING-RUNS.md was edited and no open audit item was closed.                                                                                                                                                                                                                                                                                                                                                                                       |
| 2026-10-04   | Trainer Desk 2.0 design target filed for reference: `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md` (screen set) and `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` (visual system). These are the Inertia/Vue rewrite target (`ADR-0020` §1), **reference-only** — this document still describes the shipped Blade app. The target's deferred-computation sections (race win-probability, per-training stat-yield and numeric failure, inheritance computation, shop recommendation) carry a governance banner naming the holding ADR and are not authorization.   | Owner-supplied design brief, filed as the 2.0 target. No shipped screen changed.                                                                                                                                                                                                                                                                                                                                                                                                                                               |
| 2026-10-05   | Gap §7-16 added, and one §8 authority row for artwork. No screen section, state table or workflow changed.                                                                                                                                                                                                                                                                                                                                                                                                                              | `ADR-0021` authorized sourced artwork on 2026-10-05 while the placement question stays open (PRD OQ-6). The screen system records an authorization it has not yet implemented rather than letting the ADR be the only place a future build looks.                                                                                                                                                                                                                                                                              |
| 2026-10-06   | New area `SCR-CAR-*` and screen `SCR-CAR-001` (Dashboard), with the §4 section and its empty / loading / error state table. §2's nav-shell paragraph corrected: it described `resources/views/components/layout.blade.php`, deleted in slice B1, and claimed `/` redirects to `/training-runs`, which the Dashboard row makes false. No other screen section, state table or workflow changed.                                                                                                                                          | Slice D1 enriched the Dashboard (`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §8). Plan §11 risk 5 requires Phase D screens to get their `SCR-*` entries with their first slice, and §10 requires the screen's state table to agree with the view.                                                                                                                                                                                                                                                                            |
| 2026-10-05   | §7-16 marked **superseded in part**, with a dated correction appended under it rather than the original sentence rewritten. No screen section, state table, workflow or §8 authority row changed. The correction names the four placed screens with their recorded geometry, states the pre-run Legacy Select as unplaceable with its reason, keeps the skill-row deferral, and carries forward two open items (the index/detail portrait-source drift, and the components' single `decorative` flag).                                  | The read half of `ADR-0021` landed, so §7-16's own claim that `grep -rn "<img" resources/views` returns zero no longer holds. `AGENTS.md` §16 says a stale written rule is reported rather than edited to match the code; the sentence is preserved verbatim and marked false-for-four-screens, with the correction dated beside it, which is the same shape §7-4 and §7-14 already use for their own closures. PRD OQ-6 stays **open**: a subset of placements is answered, not the question.                                 |
| 2026-10-06   | New screens `SCR-CAR-003` (Trainee Selection) and `SCR-CAR-004` (Trainee Profile) with their §3 rows, §4 sections and empty/loading/error state tables, inserted before §4.15. `SCR-CAR-002`'s status cell corrected from "steps 2 to 6" to "steps 3 to 6", because step 2 landed with D3. No other screen section, state table, workflow or §8 authority row changed.                                                                                                                                                                  | Slice D3 built the wizard's second step (`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §8). Plan §11 risk 5 requires Phase D screens to get their `SCR-*` entries with their first slice, and §10 requires the screen's state table to agree with the view. The two screens omit the brief's growth-rate, scenario-suitability, career-goal, hint and evolution items because no column or table holds them, which the Gaps sections record with citations.                                                                    |
| 2026-10-06   | New screen `SCR-CAR-005` (Build Target, wizard step 3) with its §3 row, §4 section and empty/loading/error state table, inserted before §4.15. The step-nav statements that step 3 was a named absence are corrected in place: `SCR-CAR-002`'s status cell to "steps 4 to 6", its §4 "Unbuilt steps" row, and `SCR-CAR-003`'s §4 "Unbuilt steps" row and Status line. No other screen section, state table, workflow or §8 authority row changed.                                                                                       | Slice D4 built the wizard's third step (`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §8), including the shared `ProvenanceBadge` whose four states come from `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §49. Plan §11 risk 5 requires Phase D screens to get their `SCR-*` entries with their first slice, and §10 requires the screen's state table to agree with the view. The brief's fifth purpose, risk tolerance and per-skill marks are omitted because the stored payload's key set is closed, which the Gaps section records as owner questions.   |
| 2026-10-06   | Numbering settled for the career screens past the first three steps, and the two run-scoped builder screens that were claimed in prose and code but had no row are registered. `SCR-CAR-006` (Legacy Lab) and `SCR-CAR-007` (Support Deck Builder) gain their §3 rows and §4 sections, inserted before §4.15; `SCR-CAR-008` (wizard step 4), `SCR-CAR-009` (wizard step 5) and `SCR-CAR-010` (Preflight) were filed by a sibling pass on the same day. No other screen section, state table or workflow changed.                        | The collision the plan's §4.1 item 1 named: `TraineeSelectController` and the `SetupDraft` prose already read the run's builder as "SCR-CAR-006", and `Support/Builder.vue` and `support-deck.spec.ts` already read the deck builder as "SCR-CAR-007", but the registry had no rows for either, while steps 4 and 5 were about to take numbers. The settlement keeps the committed claims: the two builders own 006/007, the wizard's ancestry and deck take 008/009, and Preflight takes 010.                                 |
| 2026-10-07   | New screen `SCR-CAR-015` (Inheritance Event, SCREEN-013) with its §3 row and §4 section (states, data, inputs, actions, validation, accessibility, responsive, navigation, dependencies, implementation references), inserted before §4.15. The Cockpit action grid's Inheritance entry (gap §4-1656 item 1) updated to link to `runs.inheritance` (`SCR-CAR-015`) instead of `legacy.builder`. The `TurnEventType` enum gained the `Inheritance` case. `LegacySelectionPayload` gained `sparkKindLabels()`. No other screen section, state table, workflow or §8 authority row changed. | Slice D12 built the Inheritance Event record-only screen (`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §8). The predicted section shows sourced Spark probabilities and star-roll odds; the observed section records Trainer-entered inspiration outcomes via TurnEvent. The "expected inheritance" renders `N/A` with a `title` citing ADR-0020 §3. The three inheritance milestones (turns 1, 31, 55) come from UMAMUSUME_REFERENCE.md §1.5.1. |
| 2026-10-07   | New screen `SCR-CAR-023` (Scenario Race Planner, SCREEN-017) with its §3 row and §4 section (the four group rules, the comparison and alignment tables, the held figures, the states, the gaps, the implementation references), inserted before §5. `SCR-CAR-013`'s §4 section gained the "Plan the whole calendar" door, and its props gained `planner_url`. The ten-field race fact list moved from `RaceDecisionController` to `App\Services\RaceFacts`, so the two screens that print it share one owner. No other screen section, state table, workflow or §8 authority row changed. | Slice E5 built the planner (`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §9.5). Plan §11 risk 5 requires Phase E screens to get their `SCR-*` entries with their first slice, and §10 requires the screen's state table to agree with the view. The brief's win probability, expected risk, recommendation block and "no deadline will be missed" sentence are held or unsourced, which the section records with citations; the rival group has no source at all, and says so. |
| 2026-10-07   | New screen `SCR-CAR-024` (Our Grand Concert baseline strip, the brief's `SCR-017`) with its §3 row and §4 section (purpose, location, layout, provenance, states, gaps, implementation references), inserted before §5. `SCR-CAR-019`'s status cell gained the dated note that the badge's partial arm is now reachable and which key drives it. No other screen section, state table, workflow or §8 authority row changed. | Slice E6 built the strip the panel region draws when a scenario composes no panel (`docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §9 E6). Plan §11 risk 5 requires Phase E screens to get their `SCR-*` entries with their first slice, and §10 requires the screen's state table to agree with the view. The dispatch brief's premises were stale in three places, recorded in the slice plan: `documented` reads `true`, `docs/scenarios/07-grand-concert.md` is a sourced guide rather than a stub, and the badge key was the owner's ruling of 2026-10-07 (plan §4.1 item 6), which this slice applies. The row is `SCR-CAR-024` because `SCR-CAR-023` is E5's Scenario Race Planner. |
| 2026-10-22   | UX-audit fix pass. `SCR-SYS-005/006/007/008/009/010`'s hub table row gained a dated note: the hub now carries **nine** area links, adding **Data sources** for `GET /database/sources`, which was served but had no door. §7 gained §7-38 recording three register entries (F-14 closed by code; the absence-channel backlog re-measured at 74+6 rather than 17; §7-24 re-read and unchanged). `SCR-CAR-011`'s section nav, `SCR-CAR-010`'s Start-career control and `SCR-REV-001`'s no-match row changed shape in the views (non-focusable absence; native `disabled`; one provenance label) and are recorded there. No screen was added or removed. | Five defects from the read-only UX audit: `DrawerShell` aside, these are the ones whose fix changes a rendered shape, so the §4 rows and the register move with them. The three shape changes are contract-driven rather than cosmetic — `DESIGN.md` §5's 2026-10-17 amendments (a) and (b) define the absence shape and the disabled shape, and §5 (b)'s one-label rule removes the review queue's duplicate state word. The absence backlog figure is the pass's own measurement, which is larger than the register's because the earlier sweep was single-line only. No token, radius, motion tier or §8 authority row changed. |
| 2026-10-08   | Documentation-sync pass: §7 gap 13 gained its B1 deletion close-out, §7 gap 6 gained the E3 dated note, §7 gap 12 gained the audit re-read summary, and `SCR-RUN-003`'s Gaps list gained dated notes re-reading each item against the tree. No §3 row, §4 section state table or workflow changed; the screen set was already complete with `SCR-CAR-024` (E6) filed 2026-10-07, so this pass records statuses, not screens. | Owner asked for the documentation set to be brought into agreement with the completion of Phases A–E. The gap statuses this pass touched are the ones the slice landings changed; each original sentence is preserved and a dated note is appended beside it, per this file's established pattern. This pass did not run `npm run test:browser`; the browser-gate claims it quotes are the slices' own. |
| 2026-10-08   | Three shipped behaviors recorded that this register did not carry, from the Impeccable design pass: `SCR-CAR-006` gains the browse-facet refusal row, `SCR-CAR-010` gains the deck ownership note and the `h3` to `h2` heading correction, `SCR-CAR-011` records the advisor card's block title as **Recommendation** rather than the brief's "Best action" eyebrow. No §3 row and no other state table changed. | Each fix is a screen agreeing with a ruling it already cites: a refusal made invisible (`ADR-0018`), an entered fact displayed at the commitment screen that is never written (`ADR-0014`, `ADR-0020` §3), and a superlative the advisor's own arithmetic cannot support (`ADR-0020` §2, `PRD.md` FR-F-3). `npm run typecheck` and `npm run build` are green; `composer lore` and `composer lore-code` are unchanged at 258 and 120 hits. `npm run test:browser` was attempted twice on isolated ports against a `VACUUM INTO` database copy and is reported **not run**, not passed: the suite died at its own setup helper's first `page.goto`. *Corrected the same day, second pass: the cause was misdiagnosed. `public/hot` named `http://[::1]:5173` and a Vite dev server **was** listening there with live connections; the IPv4 `curl` that reported it dead was the wrong instrument, and the hang was a cold, session-shared Vite transform that never finished inside the 180s test timeout. The gate was closed the next pass by serving a scratch app-root whose copied `public/` has no `hot` file (see the row below).* |
| 2026-10-08   | `SCR-CAR-011` gains the dated note that Energy, Mood, Fans and Skill Points print once, in `CareerStatePanel.vue`, and that no prop moved. `SCR-CAR-003` and `SCR-CAR-009` refusals now name the control or the slot in the words the screen already prints, never the validation key (`aptitude_speed`, `deck.3.ownership`). No §3 row changed. | Continuation of the Impeccable design pass on the owner's brief. The duplicated readings were two renderings of one fact, which is the shape a later disagreement is written into; the error keys were implementation vocabulary reaching the Trainer at the moment they were already confused. `npm run typecheck` and `npm run build` are green, `tests/Feature/CareerCockpitTest`, `CareerTraineeSelectTest`, `CareerLegacyDeckStepsTest` and `CareerPreflightTest` pass together at 45 tests / 1,027 assertions, and both lore gates hold at 258 and 120 hits. `npm run test:browser` stays not-run: `public/hot` names a Vite dev server that answers nothing on `:5173`, so a page load hangs before any assertion of mine executes. |
| 2026-10-08   | Two accessible-name collisions closed, and the absence pattern shipped. `SetupLayout`'s step-5 label and `DeckSelect`'s page title are **Support deck**, not **Support Cards** — the global catalog's name, which the sidebar carried simultaneously on the same screen, so two links named "Support Cards" led to different destinations (WCAG 2.4.4, 3.2.4). `AppLayout`'s mobile nav is **Bottom navigation**; both navs were `aria-label="Primary"`. `components/AbsenceValue.vue` is new, migrated on `SCR-CAR-011`'s two data panels; `DESIGN.md` §5 is the rule and §7-17 is the boundary and the remaining inventory. `career-result.spec.ts` corrected against the shipped screen; `ResultController`'s and `Result.vue`'s stale "named absence, not a link" comments corrected the same day. | The navigation work is the owner's brief applied, using the registry's own words (`SCR-CAR-009` "Support Deck Select", `SCREEN_SPEC.md` §2 "mobile bottom nav"), not a new term. The `N/A`-plus-`title` idiom was the product's whole uncertainty vocabulary with a mouse-only channel, and the reason is the half that tells a Trainer whether to go and enter a reading. **The browser gate ran and it earned its keep:** the first full pass (49 tests, 8 files) was 47 passed / 2 failed, and one failure was mine — `career-legacy-deck-steps.spec.ts:304` still located the step-nav link by its old name, which the earlier source-only pass could not see. Fixed, and the failure point then moved to `:311`. The two remaining failures are both `KI-69`: `:311` asserts `No runs yet` against a database holding 12 runs (the class that "has no fixture-data contract"), and `career-trainee-select.spec.ts:88` is the flash-loss class the entry already documents and cleared three candidate causes for. `npm run typecheck` and `npm run build` are green; four axe scans (landing, runs list, cockpit, completed result) pass. |
| 2026-10-09   | `SCR-RUN-003` gained the first scenario-specific input the guided rail has ever carried. Four places in that section moved, and no §3 row, no new screen and no panel flag did: the **Inputs** table gained a `Performance observation (Our Grand Concert only)` row naming `performance[type]` and `performance[delta]`; the **Stat bounds** paragraph gained the sentence that the delta is bounded by nothing, plus a dated note stating that the field takes a change and not a level, that neither half is prefilled or given a placeholder, and that the five type names are `[Global]` client strings from notice 905; the **Confirm turn** action row now names the second `turn_events` Scenario row the write can produce; and the **validation-error** state records that the pair rehydrates together while a blank type is refused rather than echoed. Behind it: `config/scenarios.php` gained `performance_input` on `our_grand_concert` alone, read through `TrainingRun::acceptsPerformanceObservations()`, and `TrainingRunController` gained a top-level `performance` prop beside `shop` and `teamRank` whose `enabled` key is the rail's only condition. | Slice 6 of the Grand Concert line, on the owner's ruling of 2026-10-08 that the scenario is to gain its own surfaces. The flag is deliberately **not** a `panels` key: `panels` is the list `SCR-CAR-019`'s ScenarioPanel renders, Our Grand Concert composes none of it, and that absence is what the baseline strip and gate G-41 assert — switching a panel on to reveal a form field would hand that shell an ON panel with no renderer and would print a scenario system the panel map does not have a component for. Two refusals are the point of the change rather than omissions: no number is supplied by the tool anywhere in this slice, because `docs/scenarios/07` marks every magnitude unverified, and `Career/TrainingDetail.vue` (`SCR-CAR-012`) is a second surface posting the same `runs.turns.store` write and did **not** gain the field, which is recorded here as an open owner decision instead of being silently widened into or left invisible. `npm run typecheck` and `npm run build` are green; PHPStan level 6 clean; Pint clean on the five PHP files touched; the four Performance suites pass 59 tests / 358 assertions and the rail-and-panel neighbourhood they share passes 80; the Level 3 checkpoint ran after that and is green at **1677 passed, 2 skipped (27,751 assertions) in 839s, exit 0**, which is the gate this change class crosses layers for; `composer lore` and `composer lore-code` unchanged at 302 and 120 hits, with zero hits in any file this slice wrote. `npm run test:browser` was **not run** and nothing here claims it was: the control's DOM presence is asserted at the Inertia payload and page-source layer, the technique `RaceCalendarTest::calendarSource()` already uses, because a feature request against an Inertia page sees the shell rather than the rendered form. |
| 2026-10-09   | Slice 7 resolved the one open item Slice 6 left, and **changed no code**. `SCR-CAR-012` gained gap item 11 recording that the Performance pair is deliberately absent from the Training Decision screen, with the evidence and the condition that would reopen it. No §3 row, no state table, no workflow and no §4 section besides that gap list moved; `SCR-RUN-003`'s specification from the row above stands unchanged and is not duplicated here. | Sharing `runs.turns.store` is not equivalence. `Career/TrainingDetail.vue` posts `stage=preview` and nothing else — it never sends the `previewed` marker only a preview response renders, so it cannot reach the confirm, and its own copy tells the Trainer the turn is confirmed on the record screen. That is the same ruling the section already carries twice: an observed failure percentage stayed out of this payload (gap 9, 2026-10-07) and the rail's field list stayed duplicated rather than refactored into a shared component (gap 7, 2026-10-07). Forcing the control in would have given a screen that cannot commit a turn a second half of an input it does not finish. The capability is intact without it: a preview flashes the validated pair forward, so the observation waits on the committing screen — `tests/Feature/TrainingDetailPerformanceBoundaryTest.php`, 8 tests / 94 assertions, pins that a preview writes no row and no event, that `performance.entered` arrives as `Dance` / `12` on `Runs/Show`, that a refused `Mental` echoes back for correction instead of being dropped, and that this component holds no `performance[*]` vocabulary. Level 2 on both surfaces and all four Performance suites passes; `tests/Feature/CareerTrainingDetailTest.php` still green, so no field or validation on the decision screen moved. Level 3 was **not** re-run and is not claimed: this slice adds a test file and a specification note and touches no production code, so the checkpoint that ran for Slice 6 (1677 passed, 2 skipped, exit 0) still stands for the shipped behaviour. `npm run test:browser` was not run. |
| 2026-10-09   | Slice 8 established the Lesson boundary and **changed no production code**. One addition to this file, gap §7-19, recording what is settled about Lessons, what is not, and the condition that reopens it. No §3 row, §4 section, state table, workflow or §8 authority row moved; `SCR-RUN-003` and `SCR-CAR-012` are untouched by this slice. | The brief asked what the codebase can truthfully represent about Lessons before anything is built, and the answer is: the loop and the nouns, and nothing numeric. Notice 905 supplies the words **lessons**, **songs** and **concert techniques** but not the partition, not row 51's two bonus layers, not row 49's titles and language, not the confirm/reserve labels, and no magnitude anywhere — and `docs/scenarios/07` records that the printed cost figures cannot be attributed to a Performance type at all. An enum or a cost field would therefore encode a publisher's prose as a closed set the client was never read stating, which is the D-165 violation the extraction already named and the exact mistake the Performance slices were bounded against. `tests/Feature/LessonEvidenceBoundaryTest.php` (8 tests / 27 assertions) makes the absence fail loudly if it is crossed, and pins that the `turn_events` mechanism already accommodates an observed scenario event with `deltas` null, so the gap is vocabulary, not architecture. Focused tests and the Level 2 neighbourhood across both turn-entry surfaces and all Performance suites pass; Pint and PHPStan clean; `composer lore` unchanged at 302 hits, and `composer lore-code` reads **122 where it read 120 before this slice** — the two new hits are the word `mount` in `tests/browser/fixtures/ancestry-node-picker.html:8` and `…/ancestry-node-picker.ts:45`, files this slice neither wrote nor touched, left alone as concurrent work, so **zero hits come from this slice's own file**. `npm run typecheck` and `npm run build` were **not run and are not claimed**: no frontend file changed. `npm run test:browser` was not run. |
| 2026-10-09   | Slice 9 re-tested the Lesson evidence gate and **changed no code, no test and no configuration**. One dated re-check paragraph appended inside gap §7-19, recording what was searched, what was found, and the unchanged reopen condition. No §3 row, §4 section, state table or §8 authority row moved, and no implementation milestone is claimed by this row or the other. | The gate is **closed**: `docs/scenarios/07` still reads *Last Verified 2026-10-05*, rows 49 and 51 remain open, no commit since the primary read touched scenario evidence, no capture artifact in the tree is named for the scenario or its screens, no file under `docs/research-scratch/screenshot-notes/` mentions a Lesson or a concert technique, and the reference-run trackers hold no Lesson row. The search did surface one trap worth naming, because it can look like progress: the raw read carries the English words "Live Technique", "songs", **confirm** and **reserve**, but each outside a parenthesised **JP** client string (`ライブテクニック`, `楽曲`, `習得`, `予約`) — a translator's choice, not measured `[Global]` wording, which is the distinction §2.9 exists to hold and the one row 48 caught on "Mental". `docs/Our-Grand-Concert-plan.md:434` gates its own Slice 9 on Slice 8 having established a valid Lesson representation; Slice 8 established that none exists, so proceeding would have contradicted both the roadmap and the evidence. Focused boundary test plus the Lesson-adjacent Level 2 neighbourhood passes at 92 tests / 825 assertions; PHPStan clean; `composer lore` unchanged at 302 hits and `composer lore-code` at 122, the two additions since Slice 7 being `mount` in a concurrent session's browser fixture files, neither touched here. `npm run typecheck`, `npm run build` and `npm run test:browser` were not run: no frontend or browser-facing file changed, and Pint had no PHP of this slice's to check. |
| 2026-10-09   | Slice 11 ran the **Songs evidence gate** and **changed no code, no test, no configuration and no capability flag**. One addition to this file, gap §7-21, recording what is settled about Songs, what is not, and the condition that reopens it. In `docs/proposals/Our-Grand-Concert-plan.md` the Phase C states now read **Songs — BLOCKED BY EVIDENCE** (Slices 11, 12 and 13), and Phase B's ledger was corrected to what §7-19 already established (Slice 8 COMPLETE, Slices 9 and 10 blocked by evidence). No §3 row, §4 section, state table, workflow or §8 authority row moved. | The brief asked what the codebase can truthfully represent about Songs before anything is built. The noun and the count are settled — **songs** is Cygames' own English from notice 905, and the 23 with its availability segments is corroborated row for row by both publishers — and neither is what a field would carry. Row 49 stays unresolved on the language of the titles, and this pass closed the last local escape hatch with a measured negative rather than an assumption: of nine distinctive Song-title fragments grepped against every file in `database/seeders/data/`, **eight return 0 hits** and the ninth, `Umadol`, matches only unrelated client skill and card names, so no committed export holds a Song title, cost or effect, and the one local scenario JSON is a gitignored GameTora scratch copy no commit has ever touched. Costs carry no type attribution, no magnitude is published, and whether acquiring a Song consumes a turn is not published at all. A `Song` enum would have to choose a client language the client was never read stating, and a Song count would state a timing no source gives; the truthful record a Trainer could make already exists generically as `TurnEventType::Scenario` plus `source_name` plus nullable `deltas`, so no new representation is justified. The absence was guarded before this gate ran — `tests/Feature/GrandConcertPanelTest.php:93` on the payload and `tests/browser/grand-concert-panel.spec.ts:98` on the markup both refuse a `song` string — and those guards with the Performance foundation pass at **29 tests / 183 assertions**. `composer lore` is unchanged at **302 hits** and `composer lore-code` unchanged at **122** after both doc edits, so this slice contributes zero hits. Pint, PHPStan, `npm run typecheck`, `npm run build` and `npm run test:browser` were **not run and are not claimed**: this slice wrote no PHP, no TypeScript and no Vue. |
| 2026-10-09   | Slice 14 ran the **Live Bonus evidence gate** and **changed no production code, no configuration and no capability flag**. One addition to this file, gap §7-22, recording what is settled about Live Bonuses, what is not, and the condition that reopens it. One test file gained eight words of refusal vocabulary rather than a new sibling file. In `docs/proposals/Our-Grand-Concert-plan.md` the Phase D states now read **Live Bonuses — BLOCKED BY EVIDENCE** (Slices 14 and 15), with Slice 14's own body rewritten from a question list into the determination. No §3 row, §4 section, state table, workflow or §8 authority row moved. | The brief asked what the codebase can truthfully represent about Live Bonuses before anything is built. This gate closes with the scenario's best-corroborated *structure* and its worst-evidenced *vocabulary*, and a field needs both: two publishers agree a Lesson pays a deferred bonus that switches on after a concert, and neither agrees with the other or with itself on any English name for it, so the corpus carries **six renderings for three objects** while Cygames' notice 905 "names neither bonus layer". Two measured negatives came out of reading the repository rather than the guides. All 35 rows of the committed `support_effects.ca447e53.json` dictionary hold `友情ボーナス` at id 1 with one English name and `得意率アップ` at id 19 with **two conflicting ones** (`name_en` against `name_en_eon`), reproducing the guides' disagreement inside a single file from a single source, while `サポート連続イベント率アップ`, the third of three types, has **no row at all**. And "Friendship Bonus" is already rendered by this application as a support-card effect name (`SupportEffect.php:17`, asserted at `SupportCardPageTest.php:85,93,253,261`), which is a trap rather than a settlement: a different domain, no capture behind it, and no source states that the scenario's deferred bonus and a card's effect id are one counter. The roadmap's shorthand here was also corrected: "no Live Bonus percentage ladder" is true while "no number exists" is false, because both publishers print each type's **first-instance** value inside the Song table (`+5%`, `+10%`, `+5`, `+1`) and only the level progression is unpublished — third-party prose either way, on the same standard §7-21 applied to Songs. Persistence, level-ups and whether auto-granted Songs pay a bonus are single-source GameTora, and the one sentence that looks like corroboration is about the Hype gauge. Every candidate failed on evidence, not on architecture: `TurnEventType::Scenario` with `source_name` and nullable `deltas` already records "I queued a Friendship Bonus this turn", the third time this register reaches that finding. `tests/Feature/GrandConcertPanelTest.php:103`'s refusal list went from five words to eight, now also refusing `live bonus`, `practice bonus` and `mastery bonus`; it passes at 6 tests / 122 assertions and the Level 2 neighbourhood across the Lesson boundary and all five Performance suites passes at **81 tests / 601 assertions**. `vendor/bin/pint --test` is clean on the one file changed and the configured PHPStan gate over `app` is **[OK] No errors** (a standalone single-file run over a Pest test reports `TestCall::get()` errors for untouched files too, because `phpstan.neon` scopes to `app` and never analysed `tests/`). `composer lore` is unchanged at **302 hits** with zero of them in this slice's lines, and `composer lore-code` unchanged at **122**, the two hits it added since Slice 7 being another session's `mount` in a browser fixture, untouched here. `npm run typecheck`, `npm run build` and `npm run test:browser` were **not run and are not claimed**: no TypeScript, Vue or Blade changed, and the guard extended here asserts an Inertia payload, not markup. |
| 2026-10-09   | Slice 16 ran the **Promotional Live evidence gate** and **changed no production code, no test, no configuration and no capability flag**. One addition to this file, gap §7-23, recording what is settled about Promo Concerts, what is not, and the two artifacts that reopen it. In `docs/proposals/Our-Grand-Concert-plan.md` the Phase D states now read **BLOCKED BY EVIDENCE** for Slices 16, 17 and 18, with a naming correction filed at the head of Slice 16 and raised for the owner. No §3 row, §4 section, state table, workflow or §8 authority row moved. | This gate closes with the scenario's only tier-S settled noun and still cannot be built, which is the finding. Notice 905 prints **Promo Concert** and **Grand Concert**, "Four Promo Concerts and one Grand Concert are held, making for a total of five concerts", a biannual cadence "starting from the second half of December during your trainee's junior year", the gauge as **Live Performance Expectations** and the outcome **Great Success** — and Game8 independently prints "Promo Concerts", so the roadmap's own Phase D noun, "Promotional Lives", is GameTora's rendering of the JP word and is guide copy, not client copy. What blocks is structure and lifecycle, measured rather than argued: `scenario_slots` has **no `year` column** and a live unique index over `(scenario_key, month, half, kind, source_key)` (`2026_09_28_180544:29-32`), so two Late-December concerts in different career years collide, and `ScenarioSlot::VALID_KINDS` (`:64-70`) has no concert kind with a `saving` guard that throws (`:74-77`); `race_catalog_slots` does carry `year` but is race-shaped (non-null `grade_code`, plus `distance`, `surface`, `track_id`) and engine-owned from the GameTora instance export, whose only Grand Concert row is the finale `final_live`; searching every committed race name for Concert, Live, Promo or Grand returns **zero rows**, so the four concerts exist in no data this app holds. No source prints the (year, half) positions — GameTora's "before the 1st/2nd/3rd/4th Promo Live" segments gate Song lesson unlocks, not concert dates — so placing the series needs the app's own junior-year mapping, which is invention. Turn shape, decline/miss behaviour, confirmation and result screens are unpublished, the outcome set is one licensed word deep, no source says a concert costs Performance, and every payout (5 and 25 skill points, the +50 cap rise, the stat increase, the cap raise, the finale feed) is single-source tier A or B while the notice "publishes no number of any kind". A `concert` kind would be a schema change carrying a migration, an `ARCHITECTURE-ESSENTIALS.md` digest, a PRD citation and an ADR under §11, spent backwards to hold an unpinnable schedule; synthetic catalog rows would fabricate race geometry for a non-race. The generic path already carries the observation the way gaps 19, 21 and 22 found, so nothing is justified and no new guard was needed: `promotional live` is already refused at `GrandConcertPanelTest.php:107` and `tests/browser/grand-concert-panel.spec.ts:98`, and nothing refuses `promo concert` because that noun is licensed. One stale claim reported not edited: `2026_09_27_153416_create_scenario_slots_table.php:15` still says Our Grand Concert "has no guide at all". Focused guards pass at **14 tests / 149 assertions**. `composer lore` is at **303 hits** and `composer lore-code` at **129**, and this slice accounts for **neither** rise: the plan doc returns zero hits at both gates and `SCREEN_SPEC.md` still returns exactly the three pre-existing hits at lines 20, 984 and 2008, none in this slice's §7-23 block, so the movement belongs to concurrent Veterans and Legacy work in files this slice never opened, several of which were absent from the session-start status snapshot. Pint and PHPStan were **not run and are not claimed**: this slice wrote no PHP. `npm run typecheck`, `npm run build` and `npm run test:browser` were not run: no TypeScript, Vue or Blade changed, and no browser assertion was added or altered. |
| 2026-10-15   | Slice 10.1–10.3 ruled on. `SCR-CAR-010` gained the wizard-editor ruling: the three editors stay; the HLF option-card simplification is declined for the wizard, with the reason. `SCR-CAR-011` gained one state-table row and one dated note ruling the "Cockpit \| Dashboard" toggle out on `SCREEN_SPEC.md:1841`'s pre-existing prohibition. No other section, screen section, state table, workflow or §8 authority row moved. | The nine Track 2 gated slices needed either a `DESIGN.md` §2 amendment (six of them) or a `SCREEN_SPEC.md` ruling (three of them: 10.1, 10.2, 10.3). This pass closes the three in this file's territory; the six in the visual system's territory are closed in the `DESIGN.md` change log entry dated the same day. Every original sentence is preserved and the ruling is appended beside it, per this file's established pattern. The ruling on 10.1 also closes 10.2 by deciding that the wizard's step 3, 4 and 5 do not take option-card presets. |
| 2026-10-17   | Design-contract pass, plan slice 0.4 (owner execution contract of 2026-10-17): §8 gains one authority row — the user-facing noun for a run is "career" per `DESIGN.md` §6's same-day amendment, and identifiers never move with copy. No screen section, state table, route name or workflow changed; the shipped "run" strings are named there as Phase 5 copy debt, not rewritten here. | The contract pass amends the two documents to agree before Phase 5's copy migration reads them. `DocAccuracyTest` pins §3 route names and implementation-reference pages; this row adds neither, so the pin set is unchanged. |
| 2026-10-17   | Design-contract pass, plan slice 0.5: rendered-copy identifier sweep. `SCR-CAR-011`'s two race-strip state rows said a screen prints "the KI-17 reason" and "the KI-34 reason"; both now name the reason's own content and keep the register id as spec-side provenance, and §8 gains the authority row that states the rule (repository identifiers never appear in shipped strings; a spec citation names provenance, not copy). No other state row or screen section changed. | The 2026-10-17 contract pass's read-back gate flags any identifier outside spec-provenance context. The two rows were the file's only instructions that put a register id in a Trainer's mouth; the sweep closes them so Phase 2+ components inherit one copy rule. |
| 2026-10-17   | Design-contract pass, plan slice 0.6: `SCR-CAR-002` gains the dated note recording the wizard step bar's completion semantics - the 2026-10-13 owner ruling ("completed means visited"), the two records that disagree with it (`SetupDraft::saved()`'s docblock, `SetupLayout.vue:60`'s dead `saved` disjunct), and KI-103's open owner decision. The UX audit's P0 contradiction is recorded at its named cause rather than patched around. No state table row, route or workflow changed; the code is untouched by this slice. | Phase 1's stepper work is owner-held (KI-103). The contract pass's job is to make the spec state which rule governs today and which decision is owed, so a later dispatch cannot read the audit's P0 and the owner ruling as the same open question. |
| 2026-10-17   | Design-contract pass, slice 0.5 correction (read-back gate): the sweep's two race-strip rows and the §8 identifier row asserted that the screens print the reason's own sentence and never the register id. The gate's copy-adjacent grep found that claim false as shipped: `RaceStripBuilder.php:63` puts `(KI-17)` inside the user-visible `title`, and `RaceFacts::forSlot()`'s held-fact reason names `` `ADR-0016` `` with literal backticks. The rows now state the rule, name the two enforcement gaps with file:line, and assign the strip to the Phase 12 copy pass; the older "No row carries a `goal` field" clause of the goal row predates this pass and is reported separately, not rewritten. | §6 of the execution contract requires correcting criteria demonstrably invalid before relying on them, and §2 requires recording the conflict rather than resolving it silently; a committed doc claim that the shipped tree does not satisfy would have become Phase 1+'s false baseline. |
| 2026-10-17   | Design-contract pass, plan slice 0.7: §4.18 gains the dated note recording the wizard step bar's shipped frame - sticky from `md` up, `Leave setup` inside the step bar's own header row, the 96px bottom clearance the 2026-10-17 audit measured with zero obscured content controls - and the wizard audit's persistent-back-bar suggestion's reference-only standing. No state table row, route or workflow changed. | Phase 2's `CareerHeader.vue` work and any future sticky surface must not cover focus or anchor landings; this note states what the shipped shell does today and what the audit measured, so the header contract inherits a known clearance rather than re-deriving one. |
| 2026-10-17   | Design-contract pass, plan slice 0.8: `SCR-CAR-010` gains the dated note naming the contract composition as the wizard's choices summary and the saved-data truth channel, beside slice 0.6's ruling record: the step bar states navigation, page copy states what is recorded, and the two channels stay separate. No state table row, route or workflow changed. | The stepper's owner decision (KI-103) must not be resolved by silently moving saved-state into the step bar and deleting the copy channel; recording which element owns which fact keeps that boundary explicit for Phase 3. |
| 2026-10-17   | Design-contract pass, plan slice 0.9: `SCR-CAR-011` gains the dated note recording the Cockpit's heading ladder as shipped and measured - one `h1` at the owner-signed Critical tier, the seven-anchor `h2` section nav, `h3` card titles - and closing the 2026-10-12 cockpit audit's title-hierarchy findings on that amendment rather than re-deciding them. No state table row, route or component changed. | The contract pass must leave the two documents agreeing on hierarchy before `CareerHeader.vue` and the reference tables are migrated onto shared primitives; this note pins the measured ladder to file:line so a later slice inherits it as state, not opinion. |
| 2026-10-17   | Design-contract pass, plan slice 0.10: §8 gains the authority row binding the wizard's two semantic channels - step-bar marking (the owner ruling, visit state) and saved data (page copy) - to their owning records and to KI-103's held decision. No state table row, route or workflow changed. | Slice 0.10's topic is not enumerated in the execution contract's Phase 0 validation list, and the supplied plan text is not on this machine (see the batch's ledger); it is reconstructed as the cross-document agreement the other ten slices depend on, and flagged for re-check against the plan when it surfaces. |
| 2026-10-17   | Design-contract pass, plan slice 0.11: `SCR-CAR-002` gains the dated note binding its `to: null` row to the new `DESIGN.md` §5 unreachable-destination rule (named absence, never a link wearing `aria-disabled`, which does not cancel activation) and recording the `stepAbsent` class-binding defect found at `SetupLayout.vue:97` - reported, not fixed, and not registered because the defect register is a held file. No state table row, route or workflow changed. | The contract's required consistency check says a disabled destination cannot still be activated through an ordinary link; the wizard already renders absent steps as spans, so this records the mechanism as the rule Phase 2's `CareerHeader.vue` and the reference tables inherit, and it names the styling defect the fix must not silently carry forward. |
| 2026-10-17   | Design-contract pass, slice 0.11 completion: §7-24 records the unreachable destinations this pass found in the config surface - the five panel keys no scenario composes though their renderers landed with Phase 7A.1, and `performance_input`'s server-side consumer on the decision rail - correcting the owner-check pass's "no renderers / no consumers" half against HEAD and keeping both halves flagged as owner-gated rulings, not gaps. No config, route, component or state table changed. | §9's exclusions are evidence to verify, not to trust; the register's §7 is where the repo records such conflicts (AGENTS.md §16). Phase 1+ inherits the current-state picture, and the wiring-or-retire ruling stays the owner's. |
| 2026-10-17   | Plan slice 1.5 (Phase 1 defect batch): `SCR-VET-001` gains the dated note that the library row header stacks below `sm` and the name link wraps rather than truncating. No §3 row, route or workflow changed. | The 390px row clipped `Daiwa Scarlet` and `Maruzensky` to one or two letters; the code fix is the slice, and this note is the side-effect `AGENTS.md` §15 requires so the spec's row shape matches the shipped row. |
| 2026-10-17   | Plan slice 1.7 (Phase 1 defect batch): §7 gains item 25, recording that the four Snapshot routes have no `SCR-*` row in this file, so the slice's Month-default fix travels without a row to update. No §3 row or §4 section added. | `AGENTS.md` §15 makes the spec row travel with the screen behavior; the row does not exist, so the omission is recorded where this file records gaps rather than silently skipped. |
| 2026-10-17   | Plan slice 1.8 (Phase 1 defect batch): `SCR-CAR-003` gains the dated note that the picker roster is scoped to rows with a published `external_ref`. No §3 row, route or workflow changed. | The controller now drops rows no source document named, which is a roster-content change the Layout/Content paragraph did not carry. |
| 2026-10-17   | Plan slice 1.2 (code landed `07ca152`, revised `b6a160b`): `SCR-SKL-002` gains the dated note naming the four sites of the 390px overflow and the shell `<main>` as the shrink cause. No §3 row or workflow changed. | The contract's rule 10 makes the spec row travel with the screen; the batch that landed the code did not file it, so this pass files the side-effect against the commits that own it. |
| 2026-10-17   | Plan slice 1.3 (code landed `ce6cb9d`): `SCR-CAR-016` gains the dated note that the planner row's condition string and fit cells wrap, and that the fix lives in the shared `SkillPlanRow.vue` rather than in the page the plan named. No §3 row or workflow changed. | Same side-effect filing as slice 1.2. The plan's file target (`Career/SkillsPlanner.vue`) was approximate; the row component is the one owner every group renders. |
| 2026-10-17   | Plan slice 1.4 (code landed `8dc73f2`, completed this batch): the third site of the `role="list"` shape is removed at `ScenarioSelect.vue:214`; `SCR-CAR-002` gains the dated note and its Implementation References case count moves from 7 to 8; `tests/browser/accessibility.spec.ts` gains a rule-scoped axe case over `/`, the scenario step and the Legacy step, and `career-scenario-select.spec.ts` gains the structure case. No §3 row or workflow changed. | The audit named two sites and a grep for the same shape found a third, which survived exactly because a settled scan never enters a collapsed `<details>`. **Gate state: the two new cases are RED against the local `public/build` (built 20:59, before the fix) and turn green on the next `npm run build`, withheld under rule 9 while a peer holds eight uncommitted files on the tree. Both were proven to fail on the defect itself - axe returns `aria-required-children` at critical on that node, and the role reads `list` - so the red is the stale bundle, not a wrong assertion.** |
| 2026-10-17   | Plan slice 1.12 / execution-order 0.6 (`aria-required` on select controls): `resources/js/components/Form/BaseSelect.vue` binds `:aria-required="required"` on both its template branches, and §7-25 gains the dated note recording that the case lands at component level because the screen it names has no row. No §3 row, route or workflow changed. | A-101 held, with its cause narrowed by measurement: the native `required` attribute was always on the element, but Chromium exposes no `required` accessibility property for a `<select>` on either channel (probe: `<input required>` and `<input aria-required="true">` both read `required=true` at role=textbox; `<select required>` and `<select aria-required="true">` read none at role=combobox). The DOM attribute is the channel assistive tech reads and the one the component can change, so it is the gate. **This slice adds no red debt:** unlike 1.2-1.4 the case compiles the SFC in-spec (`configFile: false`, `watch: null`), so it never reads `public/build` and needs no `npm run build`. Green at `1 passed (15.4s)`; proven red before the fix on `aria-required` alone while `required` passed. |
| 2026-10-31   | Trainee-profile HFW slice: `SCR-CAR-003`'s forward door now opens `SCR-CAR-004` (the profile) and is disabled with a visible reason until a trainee holds; `SCR-CAR-004` is rewritten to the shipped two-column read screen (aptitudes, growth and base-stat named absences, the forms table with scoped headers and a row header, scenario pills, the 64px header portrait; the Basic facts card removed) and its PUT sends `next=target` to advance to step 3; `SCR-CAR-005`'s back door returns to the profile. The step bar now paints saved steps as done, visited-only steps as started, and speaks each chip's state. | The wireframe's own flow (`career-trainee.html:64`, `career-profile.html:67`, `career-target.html:63`) puts the profile between the roster and the target, and the shipped page printed a fabricated `+0%` growth row and called 450 a cap where `UMAMUSUME_REFERENCE.md` §1.3.5 records starting sums; this section described the pre-Phase-4 page. |
| 2026-10-31   | Global nav rail rebuilt to the HFW rail (`frontend-v2-wireframes/assets/shell.css:146-311`): sticky full-height 236px/56px column with an internally scrolling nav and pinned 44px foot, 22px TD tile and 12px/900 wordmark, 44px chevron toggle whose collapsed head stacks, 6px dot spacers, 10px/800/.13em group headings at the 31px label x, 13.5px rows at 11px/1px/4px with 6px radius and sunken hover, current destination ink-strong/800 on the chrome 10% tint plus a 3px x 28px inset rule, `bg-panel` surface. Destinations, prefetch, `aria-current`, mobile bar and `localStorage` unchanged. | Owner asked for the rail to be 1:1 with the HFW, sticky on scroll and collapsible; the v2.0.0 rail was a static raised column with a text wordmark, no dots, a 4px full-height active border and a typographic toggle. |
