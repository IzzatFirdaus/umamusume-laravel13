# Grandmasters, Skill Evolution, and Memory Markers — v3.0.0 scope

<!-- PLAN-CONTRACT
plan: v3-0-0-grandmasters-skill-evolution-memory-markers-2026-12-11
status: drafted
slices: gm-2026-12-11, se-2026-12-11, mm-2026-12-11
superseded-by: —
amended-by: —
open: ADR-0009 seeding questions unanswered; Grandmasters UI uncaptured; per-scenario verification date shape undecided; Skill Evolution transition semantics unverified; Memory Marker catalogue mapping undecided
-->

Scope corrected to v3.0.0 on 2026-12-11; file renamed to match on the same date. The body governs.

## Intent

Three independent requirements are assessed for v3.0.0 of Trainer Desk: (1) Grandmasters: Legacies Immortal as the fifth permanent Global Career scenario, (2) the Skill Evolution mechanic, (3) the Memory Markers mechanic.

Grandmasters is in v3.0.0 scope. Trainer Desk has not released, so a shipped-user deferral reason does not exist, and the scenario extends the existing four-scenario pattern rather than opening a new subsystem. Skill Evolution and Memory Markers are assessed on their own merits and do not inherit that decision.

Evidence classes used throughout: `confirmed availability`, `guide-reported`, `client-observed`, `unresolved assumption`. Community guidance stays `guide-reported`. No mechanic here is graded `client-observed`, because owner-captured frames exist for none of the three; that category has an empty population in this plan. Repository code and config are application-fact evidence about implementation state, not about game mechanics.

Each requirement names its vertical surfaces: route and controller behaviour, Inertia props, data model, scenario-slot seeding, and Vue components attaching the existing scenario pattern used by Unity Cup, Trackblazer and Grand Concert/URA. Where a mechanism needs a table, column or enum absent from the tree, the plan records the gap and the decision needed; it does not invent one.

Scenario-slot seeding for Grandmasters is not authorised by this plan. ADR-0009 (RULED IN PART) may be cited as evidence that the source question is answered and the schema question is not, and may not be cited as permission to seed. The required owner ruling, its three questions, their options and a recommended answer are stated in full below.

Acceptance for this plan revision: vertical requirements complete for all three requirements, per-mechanic evidence grading present, seeding decision named with owner and options, recommendations independent, roadmap row added to the existing dated release roadmap, documentation gates green. This revision is documentation-only: no application code, schema, dependency, tag, push or merge change.

## Grandmasters: Legacies Immortal

### Release and evidence status

- `confirmed availability` — Global Career scenario released 2026-12-01 22:00 UTC (2026-12-02 06:00 MYT), official title `Grandmasters: Legacies Immortal`. Basis: 2026-12-11 attachment §8.2, Global scope, HIGH confidence for launch and title.
- `guide-reported` — every scenario mechanic: Insight Tree, fusion, scenario loop, support AI behavior, race rules, rewards, Spark behavior, temporary goddess effects, permanent bonus ladders. Attachment confidence MEDIUM for detailed mechanics.
- `client-observed` — none. Zero mechanics carry this class.
- `unresolved assumption` — exact UI, internal IDs, reward amounts, timings and slot counts beyond the guide text. Attachment confidence LOW for uncaptured UI and IDs.

### Evidence class grading

| Mechanic | Evidence class | Basis and boundary |
| --- | --- | --- |
| Launch, title and Global availability | `confirmed availability` | Attachment §8.2, Global scope |
| Per-goddess base caps Speed 1500, Stamina 1400, Power 1500, Guts 1300, Wit 1300 | `guide-reported` | Export-derived values reported in attachment §2.2.5; attachment §8.2 MEDIUM-HIGH confidence; no measured screen behind them |
| Insight Fragment to Crystal to Divine Wisdom fusion, 18 combinations, 8 Fragment slots to 4 Crystals to 2 merged Crystals to 1 Divine Wisdom | `guide-reported` | Attachment §2.2.5, MEDIUM confidence |
| Scenario loop, support AI behavior, race rules, rewards, Spark behavior | `guide-reported` | Attachment §2.2.5 |
| Temporary goddess effects and permanent bonus ladders | `guide-reported` | Attachment §2.2.5 |
| Exact UI, internal IDs, timings, reward amounts | `unresolved assumption` | Attachment §8.2 marks uncaptured UI and IDs LOW |
| Scenario presence in application tree | application fact | `config('scenarios.scenarios')` holds four keys; Grandmasters absent |

### Vertical requirements

**Backend**

1. Config matrix — add a `grandmasters` entry in `config/scenarios.php` under `config('scenarios.scenarios')`, shaped like `unity_cup`: label, `cap_bonus` per stat in `stat_order` (Speed 300, Stamina 200, Power 300, Guts 100, Wit 100) against `base_cap` 1200 and `hard_cap` 2000, plus `panels`, `widgets`, `steps`, `live_on_global`, `ruleset_version`. This array is the single wiring point. `ScenarioSelectController` cards and `StoreScenarioRequest` validation both read it, so neither may gain a scenario-name branch.
2. Scenario caps — `ScenarioCaps::caps()` already applies `cap_bonus` across `stat_order`, so the entry yields 1500/1400/1500/1300/1300 through the existing clamp. Known gap: `ScenarioCaps::ENTERED_CAPS` carries no Wit field, so a trainer-entered Wit ceiling has no stored column. Record the gap; add no schema in this plan.
3. Verification date — `ScenarioSectionBuilder::capsSection()` and `ScenarioSelectController` read one shared `config('scenarios.verified_at')`, currently 2026-11-02, while the Grandmasters source basis is 2026-12-11. Decision needed: a per-scenario verification date inside the config entry, or an advance of the shared date with a named source. No date may be invented here.
4. Routes and controllers — existing route names cover the scenario once the config entry exists: `career.scenario` (GET) and `career.scenario.store` (PUT) for selection and persistence, `runs.scenario-detail` and `runs.cockpit` for run-time display. `StoreScenarioRequest` admits the fifth scenario through `Rule::in(array_keys(config('scenarios.scenarios')))`, so admission is data, not code. A dedicated Grandmasters screen, if wanted, is a gm-slice decision recorded as route or cockpit panel, not assumed here.
5. Inertia props — `ScenarioSelectController::show()` already emits `visited`, `choices`, `saved`, `scenarios`, `selected`, `ruleset`, `verified_at`, `action`, `traineeUrl` from the config entry, rendering absent fields as `N/A`. `CockpitController::show()` emits `scenario` via `ScenarioSectionBuilder::scenarioSection()` with `widgets`, `milestones`, `duel`, `pre_final`. Grandmasters props still required: per-goddess Insight Level, current Fragment slots, Crystal state, Divine Wisdom absorb state, and scenario status fields. Each needs a data source; item 6 records that none exists.
6. Data model — no insight-tree model exists. `CareerEventCatalog` reconstructs events read-only from `config('career_events.*')` and creates no occurrence, reward or unlock. A per-run Grandmasters state record for Fragment, Crystal and Divine Wisdom state, plus per-goddess Insight Level, is required, together with a transition rule or source. Shape undecided: candidate tables and columns are not proposed here, because a schema addition needs a PRD requirement citation and an ADR before implementation.
7. Scenario-slot seeding — blocked behind the seeding decision below. No seeding work starts before that ruling.

**Frontend**

- `resources/js/components/scenario/registry.ts` resolves widgets and panels by key, and keys are never scenario names (gate G-33). Grandmasters adds new panel and widget keys — insight tree, goddess insight, crystal state — each registered in `ScenarioPanel.vue` and backed by new components under `resources/js/components/scenario/`.
- No component may branch on scenario name. The existing shell serves any scenario that composes known keys; keys needing new visuals get new components, not scenario conditionals.
- Pattern to follow: `ScenarioPanel.vue` registrations for `race_calendar`, `team_race`, `team_rank_ladder`, `grade_objectives`, `shop`, `epithet_routes`, `career_goals`, with the Unity Cup, Trackblazer and Grand Concert/URA panels as the reference implementation, and `resources/js/pages/Career/ScenarioDetail.vue` for scenario detail.

### Seeding decision required before any Grandmasters slot rows

Authority: `docs/adr/0009-scenario-slot-seeding.md`, status RULED IN PART.

What ADR-0009 settles: Option A, a committed client export, was ruled for URA Finale only — `source_key` migration R54 `c0a743f`, `ScenarioSlotSeeder` R55 `f0ae288`, tier-label nulling R65 `2d0c1dc`. Option B, a live fetch path, and Option C, bulk seeding from wiki material, remain unimplemented.

What ADR-0009 forbids: citing it as permission to seed. It may be cited as evidence that the source question is answered and the schema question is not. Its URA-only ruling does not transfer to Grandmasters.

Dated erratum, 2026-12-11: the ADR section titled as the blocker that is not about sources still describes the pre-R54 unique key `(scenario_key, month, half, kind)`. Migration `2026_09_28_180544_add_source_key_to_scenario_slots.php` added `source_key` and replaced that unique with `(scenario_key, month, half, kind, source_key)`, so several goal-race rows can coexist inside one month and half when their source keys differ. The ADR text stays as written; question 1 below is narrowed accordingly.

Decision owner: repository owner, recorded as an amendment to ADR-0009 or a new accepted ADR under `docs/adr/`. Until that record exists, every option below stays proposed, not authorized.

Question 1 — schema shape and migration timing.
- Option 1a: confirm the R54 discriminator is sufficient; no further migration now.
- Option 1b: add a further migration now, to a child race table or another shape.
- Option 1c: defer schema work and seed at most one row per slot, which cannot represent several races in one month and half.
- Recommended for v3.0.0: Option 1a for Grandmasters rows whose source keys differ, plus Option 1b only if the Grandmasters calendar needs rows sharing one source key.

Question 2 — source path: fetch engine or seeder.
- Option 2a: live fetch-engine path, no committed export.
- Option 2b: committed client export plus a `ScenarioSlotSeeder` extension in the shape used for URA Finale and Unity Cup.
- Option 2c: bulk seeding from wiki material.
- Recommended for v3.0.0: Option 2b, for deterministic release-time data with recorded provenance. Option 2a leaves the fetch-engine source question open and needs its own decision; Option 2c promotes guide-reported material to seeded source of record.

Question 3 — tier label set, and `tier` against `slot_label`.
- Option 3a: keep `tier` nullable free text filled from export `gradeName`, with `slot_label` carrying display wording.
- Option 3b: restrict `tier` to a controlled code set and retire `slot_label`.
- Option 3c: keep both columns and leave `tier` empty for Grandmasters.
- Recommended for v3.0.0: Option 3a, matching the current nullable column and the committed tier-label lookup used by `ScenarioSlotSeeder`, and avoiding an invented enum before the source label set is confirmed.

Until Questions 1 to 3 are ruled, Grandmasters ships without scenario-slot rows and the gm slice must not seed.

## Skill Evolution

Recommendation, independent of Grandmasters: include a bounded v3.0.0 slice covering derived display and eligibility only; exclude stateful evolution from v3.0.0.

Reasoning against existing functionality: the tree already carries the mechanic's data seam. `GametoraCharacterCardParser` fills `skills_evo` id pairs on the card, `CharacterCard` exposes `skills_evo`, `CareerReference` reads those pairs for the trainee profile, and `TraineeProfileController` currently refuses evolution content under the `SCREEN_SPEC.md` SCR-CAT-002 ruling. A v3.0.0 slice can surface those pairs as sourced reference data and derive an evolution-eligible statement from trainee Potential Level, replacing the refusal with a sourced statement. That reuses parsed data, the existing profile surface and config-driven screens, and adds no mechanic-specific table.

Why the wider mechanic waits: transition semantics are unresolved — when a skill becomes evolvable, what the replacement does to the old skill, cost, whether evolution is automatic or chosen, finalization state and in-game IDs. Encoding them would write guessed state into a store the application does not have.

| Mechanic | Evidence class | Basis and boundary |
| --- | --- | --- |
| Skill evolution present in the 2026-12-01 Global release | `confirmed availability` | Attachment §1.6.12 |
| Evolution pairs stored as `new` and `old` skill id pairs on character cards | application fact | `CharacterCard` `skills_evo`, `GametoraCharacterCardParser`, `ARCHITECTURE-ESSENTIALS.md` card columns |
| Unlock tied to trainee Potential Level 1 to 5 | `guide-reported` | Attachment §1.6.12 |
| Rare Skills as evolution inputs | `guide-reported` | Attachment §1.6.12 |
| Unlocked, learnable, learned, evolution-eligible and evolved kept distinct | `guide-reported` | Attachment §1.6.12 |
| Condition expression depends on trainee and card form and parent skill | `guide-reported` | Attachment §1.6.12 |
| Transition timing, replacement behavior, cost, finalization, in-game IDs | `unresolved assumption` | Attachment §8.2 marks uncaptured UI and IDs LOW |
| Profile refuses evolution content today | application fact | `TraineeProfileController`, `SCREEN_SPEC.md` SCR-CAT-002 ruling |

v3.0.0 slice boundary: read-only derived display of evolution pairs plus a Potential-Level eligibility statement, sourced from parsed card data. No write path, no new table, no enum, no guessed transition state.

## Memory Markers

Recommendation, independent of Grandmasters: exclude from v3.0.0; keep as a named post-v3.0.0 candidate.

Reasoning against existing functionality: relevance runs the wrong way for a release still unqualified. `CareerEventCatalog` reconstructs events read-only from `config('career_events.*')` and creates no occurrence, reward or unlock, and no first-watch reward model exists in the tree. The mechanic's value is a persistent unlock attached to an event and its first watching, which needs a new ownership model for first-watch state plus rules for event age, version and item requirements that are not yet evidenced. Shipping it in v3.0.0 would add an unevidenced domain model next to a release that is still unqualified.

| Mechanic | Evidence class | Basis and boundary |
| --- | --- | --- |
| Memory Markers present in the 2026-12-01 Global release at 08:00 UTC | `confirmed availability` | Attachment §1.6.13 |
| Client version 1.36.0 or later required | `guide-reported` | Attachment §1.6.13 |
| Eligibility by trainee, event age and conditions | `guide-reported` | Attachment §1.6.13 |
| First-watch rewards paid once | `guide-reported` | Attachment §1.6.13 |
| Mission and support-card missions, story voices | `guide-reported` | Attachment §1.6.13 |
| Marker unlock is neither a scout nor an automatic uncapped support-card grant | `guide-reported` | Attachment §1.6.13 |
| Exact item and version requirements, catalogue mapping, whether one marker can unlock several events | `unresolved assumption` | Attachment §8.2 marks uncaptured UI and IDs LOW |
| Event catalogue in tree is a read-only reconstruction over config | application fact | `CareerEventCatalog` |

Upgrade conditions for a later release: owner-captured frames covering marker list, unlock state and rewards; a ruling on where first-watch state lives (run, trainee profile or event catalogue config); a source for catalogue mapping.

## Evidence discipline and non-licences

- No mechanic is graded `client-observed`; owner-captured frames exist for none of the three. The class appears only as an empty category.
- Community guidance stays `guide-reported`. No table, column, enum or prop may encode guide-reported values as observation.
- `docs/UMAMUSUME_REFERENCE.md` in the repository is stale against the 2026-12-11 attachment; the attachment is the current mechanics authority. The repository copy is Docs-owned and not edited by this plan.
- `docs/scenarios/08-grand-masters.md` is Docs-owned and untouched; it was renamed from the former JP-only path. Row-by-row reconciliation against attachment §2.2.5 is a Docs follow-up.
- JP-only material is reference only and is not imported into Global application data or UI copy.
- This plan authorizes no application code, schema, dependency, tag, push or merge change, and no seeding.

## Verification

- `python tools/md_fence_check.py docs/proposals`
- `python tools/doc_census.py --working-tree`
- `python tools/doc_census.py`
- `composer lore` and `composer lore-code`, advisory, every hit ruled in the artefacts
- `Test-Path` and `git diff --stat` for all three artefacts
- No rendered check: runtime and browser verification stay gated under Hold #234 and gate #294.

## Ledger

- 2026-12-11 — Scope corrected from v3.1.0 to v3.0.0 for Grandmasters: `Grandmasters: Legacies Immortal` moves to v3.0.0 as the fifth permanent Global scenario. Skill Evolution and Memory Markers assessed independently, each with its own recommendation; no shared decision. The earlier wording `client-observed base caps (1500/1400/1500/1300/1300) derived from export data` is replaced by `guide-reported`, because no owner-captured frames exist; the class `client-observed` is now empty. Dated erratum recorded against the ADR-0009 schema paragraph: migration R54 already added the `source_key` discriminator, so owner question 1 is narrowed rather than reopened from scratch. File renamed to `PLAN-V3-0-0-GRANDMASTERS-SKILL-EVOLUTION-MEMORY-MARKERS-2026-12-11.md` on the same date.
