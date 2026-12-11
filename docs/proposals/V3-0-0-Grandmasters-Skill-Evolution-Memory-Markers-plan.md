# Grandmasters, Skill Evolution, and Memory Markers — v3.0.0 assessment

Descriptive evidence for three independent Global mechanic requirements, assessed for Trainer Desk v3.0.0. This proposal records mechanics, evidence class and implementation surfaces. It is not execution authority, not a decision record, and does not authorize code, schema, seed data, tag, push or merge.

| Metadata field | Value |
| --- | --- |
| Document lifecycle | `active proposal` |
| Implementation state | Grandmasters `Not implemented`; Skill Evolution `Partially implemented` (card-level pairs exist, evolution lifecycle does not); Memory Markers `Not implemented` |
| Verification status | `statically inspected` at the review baseline below; no rendered or runtime verification performed |
| Game-mechanics confidence | `guide-reported` mechanics carry the tier citation held by the 2026-12-11 mechanics attachment; export-derived figures are Tier B and need Tier A or S confirmation before they become application data (`docs/research-scratch/GOVERNANCE.md` §5) |
| Owner authorization | `blocked by owner decision` for scenario-slot seeding (`docs/adr/0009-scenario-slot-seeding.md`, RULED IN PART); `proposed, not ruled` for every other item |
| Review baseline | 2026-12-11; HEAD `e64f0a154adc886c3feb9caf4e2c093e9b1a1284`; tree `84544ca59eff24e8e9e028fa688333c41cdd6534`; application version 3.0.0 pre-release (`VERSION.md`); working tree dirty, scope of this workstream limited to three documentation paths |

## 1. Executive summary

Three requirements were assessed independently against the 2026-12-11 mechanics attachment and the current tree.

- **Grandmasters: Legacies Immortal** — `confirmed availability` for Global release (2026-12-01 22:00 UTC, 2026-12-02 06:00 MYT). Mechanics are `guide-reported`; no owner-captured frames exist, so no mechanic is `client-observed`. Recommended: include in v3.0.0 as the fifth permanent `[Global]` Career scenario, implemented as one `config/scenarios.php` matrix entry plus new widget and panel keys. Scenario-slot seeding is `blocked by owner decision`.
- **Skill Evolution** — `confirmed availability`; mechanic is `guide-reported`. Recommended: include a bounded v3.0.0 slice — derived display and eligibility only, read-only — because the tree already carries `skills_evo` pairs on character cards and the trainee profile already reads them. Exclude stateful evolution until transition semantics are evidenced.
- **Memory Markers** — `confirmed availability`; mechanic is `guide-reported`. Recommended: exclude from v3.0.0. No first-watch reward model, no unlock model and no catalogue representation exist in the tree, and the mechanic needs both plus sourced rules.

Each recommendation stands on its own. None inherits another requirement's decision.

## 2. Current application state

### 2.1 Scenario composition

- Scenario matrix source is `config('scenarios.scenarios')` in `config/scenarios.php`. Four entries exist: `ura_finale`, `unity_cup`, `trackblazer`, `our_grand_concert`. There is no `grandmasters` entry.
- `app/Http/Requests/Career/StoreScenarioRequest.php` validates the `scenario` field against `Rule::in(array_keys(config('scenarios.scenarios')))`, so a fifth matrix entry is admitted by data, not by code change.
- `app/Http/Controllers/Career/ScenarioSelectController.php` derives every card field from the matrix entry and renders `N/A` for fields a scenario does not declare.
- `app/Services/Career/ScenarioSectionBuilder.php` builds the cockpit scenario section from `config('scenarios.scenarios.'.$run->scenarioKey())` plus shared `widget_labels` and `panel_labels`.
- `resources/js/components/scenario/registry.ts` resolves widgets and panels by key. Registry keys are widget and panel names, never scenario names, so a fifth scenario adds no branch to the registry.
- `resources/js/components/scenario/ScenarioPanel.vue` registers the known panel and widget keys and mounts the shared shell.
- `config/scenarios.php` states that adding a fifth scenario means one entry here and no component edits (ruling D-240, gate G-33). That statement holds for a scenario that composes existing keys only.

### 2.2 Caps

- `app/Services/ScenarioCaps.php` computes `min(base_cap + cap_bonus, hard_cap)` over the shared `stat_order`, which includes Wit. Shared `base_cap` is 1200 and `hard_cap` is 2000.
- `ScenarioCaps::ENTERED_CAPS` carries Speed, Stamina, Power and Guts only. The entered-ceiling path has no Wit field, so a Wit ceiling of 1300 is representable in published caps but has no entered-ceiling column.
- `ScenarioSectionBuilder::capsSection()` and `ScenarioSelectController` read one shared verification date, `config('scenarios.verified_at')`, currently 2026-11-02.

### 2.3 Slot data

- `database/migrations/2026_09_27_153416_create_scenario_slots_table.php` created `scenario_slots` with kinds `goal_race`, `team_race`, `grade_deadline` and `scripted_event`.
- `database/migrations/2026_09_28_180544_add_source_key_to_scenario_slots.php` added `source_key` and replaced the earlier unique key `(scenario_key, month, half, kind)` with `(scenario_key, month, half, kind, source_key)`.
- `database/seeders/ScenarioSlotSeeder.php` seeds from a committed client export: URA Finale goal-race rows and five Unity Cup team-race rows. Trackblazer has zero rows (ruling D-220). The seeder is idempotent through `updateOrCreate` on `(scenario_key, month, half, kind, source_key)`.
- `docs/scenarios/09-global-race-calendar.md` records several races inside one month and half, which the `source_key` discriminator can hold and the earlier unique key could not.

### 2.4 Related mechanic surfaces

- Skill Evolution: `app/Services/DataPipeline/Parsers/GametoraCharacterCardParser.php` fills card `skills_evo` pairs of `{new, old}` skill IDs; `app/Models/CharacterCard.php` exposes them; `app/Services/Career/CareerReference.php` reads them for the trainee profile; `app/Http/Controllers/Career/TraineeProfileController.php` currently refuses to show evolution content under the `SCREEN_SPEC.md` SCR-CAT-002 ruling. `KNOWN-ISSUES.md` records `skills_evo` as null until parsers fill it.
- Memory Markers: `app/Services/Career/CareerEventCatalog.php` reconstructs events read-only from `config('career_events.*')` and creates no choices, occurrences or rewards. No first-watch reward model, unlock model or marker catalogue exists in the tree.
- `app/Http/Controllers/Career/SkillsPlannerController.php` exposes run, target, coverage, purchasable, recommended, groups and acquisition props. It recommends no skill, and no prop in it represents an evolution transition.

## 3. Intended design and approved requirements

### 3.1 Grandmasters: Legacies Immortal

Target release: v3.0.0. Position: fifth permanent `[Global]` Career scenario, added by matrix entry and scenario-keyed surfaces, matching the Unity Cup, Trackblazer and Grand Concert/URA pattern.

#### 3.1.1 Evidence class grading

| Mechanic | Evidence class | Basis and boundary |
| --- | --- | --- |
| Launch, title and Global availability | `confirmed availability` | Mechanics attachment §2.2.5 and §8.2; Global scope; launch confidence HIGH |
| Per-goddess base caps: Speed 1500, Stamina 1400, Power 1500, Guts 1300, Wit 1300 | `guide-reported` | Attachment §2.2.5; export-derived figures are Tier B and need Tier A or S confirmation before becoming application data |
| Insight Fragment to Crystal to Divine Wisdom fusion, 18 combinations, 8 Fragment slots to 4 Crystals to 2 merged Crystals to 1 Divine Wisdom | `guide-reported` | Attachment §2.2.5; mechanics confidence MEDIUM |
| Scenario loop, support AI behavior, race rules, rewards, Spark behavior | `guide-reported` | Attachment §2.2.5 |
| Temporary goddess effects and permanent bonus ladders | `guide-reported` | Attachment §2.2.5 |
| Exact UI, internal IDs, timings and reward amounts | `unresolved assumption` | Attachment §8.2 marks uncaptured UI and IDs LOW |
| Scenario presence in application tree | application fact | `config('scenarios.scenarios')` holds four keys; `grandmasters` absent |

The `client-observed` class is empty for this requirement. No owner-captured Grandmasters frames exist, and a screen shot owned by someone else is not client observation.

#### 3.1.2 Backend requirements

1. Matrix entry. Add `grandmasters` to `config('scenarios.scenarios')` in `config/scenarios.php`, shaped like `unity_cup`: label, payout family, cap bonus per stat in `stat_order`, panel map, widget map, steps, training extras, live-on-global flag and ruleset version. The cap values follow the shared `base_cap` and `hard_cap`; the per-stat bonus is the difference between the shared base and the reported per-goddess ceiling.
2. Cap path. `ScenarioCaps::caps()` already applies `cap_bonus` across `stat_order`, so the entry yields the reported ceilings through the existing clamp. No new cap service is required. The gap that the entered-ceiling path has no Wit field stays open and is recorded under §7 and §9.
3. Verification date. The shared `config('scenarios.verified_at')` date cannot express a per-scenario verification date. Either a per-scenario date is added to the matrix entry or the shared date is advanced with a named source. The second option relabels every other scenario's evidence; the first is the smaller change. The owner records the choice before the entry is written.
4. Routes. No new route is required for the scenario. `career.scenario` and `career.scenario.store` already cover selection and persistence, `runs.scenario-detail` and `runs.cockpit` cover run-time display. A dedicated Grandmasters screen, if wanted, is a separate decision recorded under §9 rather than an assumed requirement.
5. Controller and Inertia props. `ScenarioSelectController::show()` already emits `visited`, `choices`, `saved`, `scenarios`, `selected`, `ruleset`, `verified_at`, `action` and `traineeUrl` from the matrix entry, so the scenario becomes selectable without a controller change. `CockpitController::show()` already emits `scenario` through `ScenarioSectionBuilder::scenarioSection()` with `widgets`, `milestones`, `duel` and `pre_final` context. Grandmasters-specific props still needed: per-goddess Insight Level, current Fragment slots, Crystal state, Divine Wisdom absorb state and the scenario status fields. Each needs a data source; §3.1.4 records that none exists.
6. Data model. No insight-tree model exists in the tree. `CareerEventCatalog` is read-only reconstruction over `config('career_events.*')` and creates no state. A per-run record for Fragment, Crystal and Divine Wisdom state, plus per-goddess Insight Level, is required, together with a transition rule or source. No table, column or enum is proposed here: a schema addition needs a PRD requirement citation and an ADR before implementation.
7. Scenario-slot seeding. Blocked behind the owner decision in §8.1. No seeding code and no seed rows for `grandmasters` may be written before that ruling.

#### 3.1.3 Frontend requirements

- New widget and panel keys are required for the Insight Tree, per-goddess Insight Level, Crystal state and Divine Wisdom state. Keys are registered in `resources/js/components/scenario/ScenarioPanel.vue` and resolve to new components under `resources/js/components/scenario/`.
- Registration stays keyed by widget and panel names. No component may branch on a scenario name, which keeps gate G-33 intact.
- The shared shell serves a scenario that composes known keys. Grandmasters needs new keys, so it needs new components. This is the limit of the D-240 statement, not a contradiction of it.
- The pattern to copy is the Unity Cup team-race and team-rank panel work, the Trackblazer grade-objectives, shop and epithet-route panel work, and the Grand Concert/URA panels, all registered through the same registry.

#### 3.1.4 Data-model gap

| Required state | Existing surface | Gap |
| --- | --- | --- |
| Insight Fragment slots | none | New per-run state plus acquisition rule; acquisition detail is `guide-reported` |
| Crystal and merged Crystal state | none | New per-run state plus fusion rule; 18 combinations are `guide-reported` |
| Divine Wisdom absorb state | none | New per-run state plus absorb rule |
| Per-goddess Insight Level | none | New per-run state plus level rule |
| Temporary goddess effects and permanent bonus ladders | none | New per-run state plus effect rule |
| Scenario loop, support AI behavior, Spark behavior | none | Rule and timing are `guide-reported`; no engine surface exists |

### 3.2 Skill Evolution

Target release: v3.0.0, bounded slice. Recommended: include read-only derived display and eligibility. Exclude stateful evolution, replacement behavior, costs and finalization from v3.0.0.

Reasoning against existing functionality: the mechanic's data seam already exists. Card-level pairs are parsed into `skills_evo`, exposed on `CharacterCard` and read by `CareerReference`, while `TraineeProfileController` currently refuses the same content under the SCR-CAT-002 ruling. A v3.0.0 slice replaces that refusal with a sourced statement and reuses parsed card data, the existing profile surface and existing config-driven screens. It adds no mechanic-specific table. The wider mechanic waits because transition timing, replacement behavior, cost, finalization state and in-game IDs are `unresolved assumption`, and encoding them would write guessed state into a store the application does not have.

#### 3.2.1 Evidence class grading

| Mechanic | Evidence class | Basis and boundary |
| --- | --- | --- |
| Skill evolution present in the 2026-12-01 Global release | `confirmed availability` | Mechanics attachment §1.6.12 |
| Evolution pairs stored as `new` and `old` skill ID pairs on character cards | application fact | `CharacterCard` `skills_evo`, `GametoraCharacterCardParser`, `ARCHITECTURE-ESSENTIALS.md` card columns |
| Unlock tied to trainee Potential Level 1 to 5 | `guide-reported` | Attachment §1.6.12 |
| Rare Skills as evolution inputs | `guide-reported` | Attachment §1.6.12 |
| Unlocked, learnable, learned, evolution-eligible and evolved kept distinct | `guide-reported` | Attachment §1.6.12 |
| Condition expression depends on trainee and card form and parent skill | `guide-reported` | Attachment §1.6.12 |
| Transition timing, replacement behavior, cost, finalization, in-game IDs | `unresolved assumption` | Attachment §8.2 marks uncaptured UI and IDs LOW |
| Profile refuses evolution content today | application fact | `TraineeProfileController`, `SCREEN_SPEC.md` SCR-CAT-002 ruling |

#### 3.2.2 Requirements

- Display the card's evolution pairs on the trainee profile as sourced reference data, replacing the SCR-CAT-002 refusal with a statement that names the source.
- Derive an evolution-eligible statement from trainee Potential Level, keeping the states unlocked, learnable, learned, evolution-eligible and evolved distinct.
- Add no write path, no new table, no enum and no transition state in v3.0.0.
- Keep the Skills Planner surface unchanged except for wording that names the eligibility source; no skill recommendation may be derived from evolution data until transition rules are evidenced.

### 3.3 Memory Markers

Target release: excluded from v3.0.0. Recommended: a named post-v3.0.0 candidate.

Reasoning against existing functionality: the mechanic's value is a persistent unlock attached to an event and its first watching. `CareerEventCatalog` reconstructs events read-only from `config('career_events.*')` and creates no choices, occurrences or rewards; no first-watch reward model and no marker catalogue exist. Event-age eligibility also prevents treating every archived event as immediately available, so a catalogue mapping is a prerequisite rather than a detail. Shipping this in v3.0.0 would add an unevidenced domain model beside a release that is still unqualified.

#### 3.3.1 Evidence class grading

| Mechanic | Evidence class | Basis and boundary |
| --- | --- | --- |
| Memory Markers present in the 2026-12-01 Global release at 08:00 UTC | `confirmed availability` | Mechanics attachment §1.6.13 |
| Client version 1.36.0 or later required | `guide-reported` | Attachment §1.6.13 |
| Eligibility by trainee, event age and conditions | `guide-reported` | Attachment §1.6.13 |
| First-watch rewards paid once | `guide-reported` | Attachment §1.6.13 |
| Mission and support-card missions, story voices | `guide-reported` | Attachment §1.6.13 |
| Marker unlock is neither a scout nor an automatic uncapped support-card grant | `guide-reported` | Attachment §1.6.13 |
| Exact item and version requirements, catalogue mapping, whether one marker can unlock several events | `unresolved assumption` | Attachment §8.2 marks uncaptured UI and IDs LOW |
| Event catalogue in tree is read-only reconstruction over config | application fact | `CareerEventCatalog` |

#### 3.3.2 Requirements if promoted later

- A ruling on where first-watch state lives: run record, trainee profile, or event catalogue config.
- A catalogue mapping from marker to event, sourced rather than reconstructed from archived events.
- Rules for event age, client version and item requirements.
- A reward representation that survives save and reload, distinct from an event occurrence.

## 4. Implementation and verification matrix

| Requirement | Slice | Backend surfaces | Frontend surfaces | Data model | Verification available now |
| --- | --- | --- | --- | --- | --- |
| Grandmasters v3.0.0 | `gm-2026-12-11` | `config/scenarios.php` matrix entry; `ScenarioCaps` path unchanged; `ScenarioSectionBuilder` reads the entry; `ScenarioSelectController` reads the entry; `StoreScenarioRequest` admits the key; no new route; Inertia props for Insight Tree state need a source | New widget and panel keys in `ScenarioPanel.vue`; new components under `resources/js/components/scenario/`; registry stays key-based | New per-run insight-tree state required; no table named | Static inspection only; rendered verification is gated by Hold #234 and gate #294 |
| Grandmasters seeding | `gm-2026-12-11` | `ScenarioSlotSeeder` extension and slot rows, only after §8.1 | none | `scenario_slots` rows keyed by `source_key` | Blocked by owner decision |
| Skill Evolution bounded slice | `se-2026-12-11` | `CareerReference` and `TraineeProfileController` read existing card pairs; no new service | Trainee profile evolution section; Skills Planner wording only | Existing `skills_evo` card column; no new table | Static inspection; feature test against a parsed card fixture |
| Memory Markers | `mm-2026-12-11` | none recommended for v3.0.0 | none recommended for v3.0.0 | None exists; needs first-watch and catalogue models | Not applicable in v3.0.0 |

## 5. Differences between intended and actual behaviour

| Behaviour | Intended | Actual | Verdict |
| --- | --- | --- | --- |
| Fifth Global scenario selectable | Grandmasters appears in the scenario picker | Four scenarios only; `grandmasters` absent from `config('scenarios.scenarios')` | `Not implemented` |
| Scenario-specific published caps | Per-stat ceilings per scenario | `ScenarioCaps::caps()` already supports per-scenario bonus | `Implemented and verified` by static inspection of `ScenarioCaps::caps()` and `config/scenarios.php` |
| Trainer-entered ceiling for Wit | Every published stat has an entered-ceiling column | `ScenarioCaps::ENTERED_CAPS` has no Wit field | `Not implemented` |
| Per-scenario verification date | Each scenario states its own verification date | One shared `config('scenarios.verified_at')` at 2026-11-02 | `Not implemented` |
| Insight Tree visible in cockpit | Fragment, Crystal, Divine Wisdom and per-goddess Insight Level | No widget, panel, prop or model | `Not implemented` |
| Grandmasters slot rows in the database | Rows seeded from an approved source | Seeder covers URA Finale and Unity Cup only; Trackblazer has zero rows | `Blocked by owner decision` |
| Evolution content on trainee profile | Pairs and eligibility shown as sourced reference data | `TraineeProfileController` refuses the content under SCR-CAT-002 | `Intentionally excluded` by the SCR-CAT-002 ruling, pending the bounded slice in §3.2.2 |
| Marker unlock state | Persistent unlock attached to an event | No model, service or prop | `Not implemented` |

## 6. Remaining work

- Write the Grandmasters matrix entry after the owner records the verification-date choice in §8.2.
- Build the insight-tree data source for the Grandmasters cockpit props. A PRD requirement citation and an ADR are prerequisites for any schema addition.
- Add the Grandmasters widget and panel keys and their components, keyed by name only.
- Implement the bounded Skill Evolution slice: sourced pair display and Potential-Level eligibility, with a feature test over a parsed-card fixture.
- Promote Memory Markers only after the three prerequisites in §3.3.2 are met.
- Reconcile `docs/scenarios/08-grand-masters.md` row by row against mechanics attachment §2.2.5. That file is an untracked Docs-owned draft in the current working tree; it is not a committed source and was not edited here.
- Refresh `docs/proposals/README.md`; its inventory table lists the directory's documents and does not yet include this proposal.

## 7. Evidence gaps and known limitations

- No owner-captured frames exist for Grandmasters, Skill Evolution or Memory Markers. The `client-observed` class is empty for all three requirements. Rendered and runtime verification is unavailable under Hold #234 and gate #294.
- The mechanics attachment is the current mechanics authority. The repository copy `docs/UMAMUSUME_REFERENCE.md` is stale against it and is owned by Docs; it was not edited here.
- `docs/scenarios/08-grand-masters.md` is Docs-owned and untouched; it was renamed from the former JP-only path. JP-only material is reference only and is not imported into Global application data or UI copy.
- Per-goddess base caps are export-derived Tier B figures. The conflict-resolution protocol in `docs/research-scratch/GOVERNANCE.md` §5 requires Tier A or Tier S confirmation before such a claim becomes application data.
- `skills_evo` stays null until parsers fill it, so the Skill Evolution slice needs fixture coverage rather than live-data confidence.
- The exact Insight Tree UI, internal IDs, timings and reward amounts are `unresolved assumption` and cannot be specified without captures.

## 8. Owner decisions

### 8.1 Scenario-slot seeding decision for Grandmasters

Authority: `docs/adr/0009-scenario-slot-seeding.md`, status RULED IN PART. That ADR records Option A, a committed client export, as ruled for URA Finale only, and Options B, a live fetch path, and C, bulk seeding from wiki material, as unimplemented. Its closing clause states it may be cited as evidence that the source question is answered and the schema question is not, and may not be cited as permission to seed. The URA-only ruling does not transfer to Grandmasters.

Decision owner: repository owner. Record: amendment to `docs/adr/0009-scenario-slot-seeding.md` or a new accepted ADR. Until one exists, every option below is proposed, not authorized.

Question 1 — schema shape and migration timing.
- Option 1a: confirm the `source_key` discriminator in migration `2026_09_28_180544_add_source_key_to_scenario_slots.php` is sufficient; no further migration now.
- Option 1b: add a further migration now, to a child race table or another shape.
- Option 1c: defer schema work and seed at most one row per slot, which cannot represent several races in one month and half.
- Recommended: Option 1a for rows whose source keys differ, plus Option 1b only if the Grandmasters calendar needs rows that share one source key.

Question 2 — source path: fetch engine or seeder.
- Option 2a: live fetch-engine path, no committed export.
- Option 2b: committed client export plus a `ScenarioSlotSeeder` extension in the shape used for URA Finale and Unity Cup.
- Option 2c: bulk seeding from wiki material.
- Recommended: Option 2b, for deterministic release-time data with recorded provenance. Option 2a leaves the fetch-engine source question open and needs its own decision; Option 2c promotes guide-reported material to seeded source of record.

Question 3 — tier label set, and `tier` against `slot_label`.
- Option 3a: keep `tier` nullable free text filled from export `gradeName`, with `slot_label` carrying display wording.
- Option 3b: restrict `tier` to a controlled code set and retire `slot_label`.
- Option 3c: keep both columns and leave `tier` empty for Grandmasters.
- Recommended: Option 3a, matching the current nullable column and the committed tier-label lookup used by `ScenarioSlotSeeder`, and avoiding an invented enum before the source label set is confirmed.

### 8.2 Further owner decisions

| Decision | Recommended | Consequence of deferral |
| --- | --- | --- |
| Per-scenario verification date shape | Add a date field to the matrix entry rather than advancing the shared `verified_at` | Grandmasters caps would carry the 2026-11-02 date of other scenarios, which is false |
| Dedicated Grandmasters route or cockpit panel only | Cockpit panel only for v3.0.0 | One more route and controller surface than needed |
| Skill Evolution bounded slice in v3.0.0 | Include; display and eligibility only | The SCR-CAT-002 refusal stays and sourced card data stays unused |
| Memory Markers in v3.0.0 | Exclude | The mechanic remains unmodelled, which matches current tree state |
| Repository copy `docs/UMAMUSUME_REFERENCE.md` refresh | Docs owner refreshes separately | The stale copy stays in tree while the attachment is the current authority |
| `docs/proposals/README.md` inventory refresh | Refresh with this proposal's landing | The directory index lists nine documents and omits this one |

## 9. Acceptance criteria

Descriptive criteria for the recommendation set. They state what the implementation evidence must show; this proposal does not schedule or authorize them.

- Grandmasters appears in the scenario picker from a `config/scenarios.php` matrix entry, with no scenario-name branch in the registry, the panel shell or any component.
- Grandmasters published caps resolve through `ScenarioCaps::caps()` and match the reported per-goddess ceilings, with the missing Wit entered-ceiling column either added under a cited requirement or recorded as an accepted gap.
- Grandmasters cockpit props show Insight Tree state from a cited, persisted source.
- No `grandmasters` row exists in `scenario_slots` unless §8.1 is ruled and the ruling is recorded in an accepted ADR.
- Skill Evolution shows sourced card pairs and a Potential-Level eligibility statement on the trainee profile, with no write path and no invented transition state.
- Memory Markers has no v3.0.0 surface, and its prerequisites are recorded rather than guessed.
- Every mechanic claim carries one of: `confirmed availability`, `guide-reported`, `client-observed`, `unresolved assumption`, with `client-observed` used only where owner-captured frames exist.

## 10. Sources and authoritative references

- `docs/adr/0009-scenario-slot-seeding.md` — scenario-slot seeding ruling, RULED IN PART; seed permission boundary.
- `docs/adr/CURRENT.md` and `docs/adr/README.md` — ADR index entries for the same ruling.
- `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md` — dated v3.0.0 sequence and acceptance roadmap; the Grandmasters row added by this workstream.
- `docs/roadmap/V3-RELEASE-ROADMAP.md` — authoritative release roadmap and owner-decision register.
- `docs/proposals/CONVENTIONS.md` — document contract for this directory.
- `docs/plan/PLAN-TEMPLATE.md` — plan contract used by the companion plan.
- `docs/research-scratch/GOVERNANCE.md` §5 — source tier ladder and the Tier B confirmation rule.
- `docs/scenarios/09-global-race-calendar.md` — recorded race-per-month-and-half shape that the slot key must hold.
- Mechanics attachment `UMAMUSUME_REFERENCE` dated 2026-12-11 — current mechanics authority for §3.1.1, §3.2.1 and §3.3.1; sections 1.6.12, 1.6.13, 2.2.5 and 8.2.
- `config/scenarios.php`, `app/Services/ScenarioCaps.php`, `app/Services/Career/ScenarioSectionBuilder.php`, `app/Services/Career/CareerReference.php`, `app/Services/Career/CareerEventCatalog.php` — application facts.
- `app/Http/Controllers/Career/ScenarioSelectController.php`, `app/Http/Controllers/Career/CockpitController.php`, `app/Http/Controllers/Career/TraineeProfileController.php`, `app/Http/Requests/Career/StoreScenarioRequest.php` — controller and validation surfaces.
- `resources/js/components/scenario/registry.ts`, `resources/js/components/scenario/ScenarioPanel.vue` — frontend registry and shell.
- `database/seeders/ScenarioSlotSeeder.php`, `database/migrations/2026_09_27_153416_create_scenario_slots_table.php`, `database/migrations/2026_09_28_180544_add_source_key_to_scenario_slots.php` — slot data and schema.
- `SCREEN_SPEC.md` SCR-CAT-002 — current refusal ruling for evolution content on the trainee profile.

## 11. Historical decisions and revision history

- 2026-12-11 — Proposal created. Grandmasters, Skill Evolution and Memory Markers assessed independently against the 2026-12-11 mechanics attachment. Grandmasters recommended for v3.0.0 as the fifth permanent `[Global]` Career scenario, with scenario-slot seeding blocked by owner decision. Skill Evolution recommended as a bounded read-only slice. Memory Markers recommended for exclusion from v3.0.0. Companion plan: `docs/plan/PLAN-V3-0-0-GRANDMASTERS-SKILL-EVOLUTION-MEMORY-MARKERS-2026-12-11.md`, revised in place on the same date from a v3.1.0 draft to v3.0.0 scope.
