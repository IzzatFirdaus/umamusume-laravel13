# Frontend Surface Inventory — `AUD-20261128-001`

**Baseline:** `cae5068e17fd310861e0f13cf9138358b3856b48`, branch `master`, working tree already dirty. **Mode:** M4 product-audit scope setup, inventory only. **Runtime:** app reachability not confirmed; see [audit progress](audit-progress.md).

## 1. Scope and counting rules

This inventory defines the TrainerDesk browser UI that future M4 work may inspect: every route-backed Vue page template; shell/navigation; documented and source-identifiable workflows; data-dependent and scenario-conditioned surfaces; overlays and disclosures; and the Blade error documents.

One Vue page template counts as one surface even when it serves multiple URLs or many record IDs. `{run}`, `{umamusume}`, `{slug}`, `{skill}`, `{card}`, `{candidate}`, `{veteran}`, `{id}` and `{turn}` values are dynamic instances, not additional pages. A component, tab, dialog, drawer, disclosure or content state is not an independent page unless it has its own route and page template. API endpoints, binary assets, downloads, redirects and mutation endpoints are classified separately; database rows are never counted as pages.

The scope is the **current repository source at the recorded revision**, not a claim that every branch of every conditional state is reachable in the running app. This task did not inspect rendered UI, evaluate framework rules or establish functional correctness. The four-state, theme, viewport, keyboard and zoom requirements are assigned for later measurement in the [coverage matrix](coverage-matrix.md).

## 2. Evidence and resolution model

- Laravel registers browser routes in `routes/web.php`; `php artisan route:list --json` returned 116 total route records including non-UI routes.
- `resources/js/spa.ts` lazily resolves `./pages/**/*.vue` using `import.meta.glob`. Static route/controller inspection maps the page set below to **58 top-level Vue page files**; the four `Career/Cockpit/Panels` files are embedded panels.
- The three layout files are `AppLayout.vue`, `CareerLayout.vue` (composes `AppLayout`), and `SetupLayout.vue` (composes `AppLayout`). Their use is assigned by the page implementations; M4 should verify rendered shell behavior rather than infer it from imports.
- Laravel's `resources/views/app.blade.php` shell invokes Vite for `resources/css/app.css` and `resources/js/spa.ts`. `public/hot` was absent and a build manifest existed. Network delivery was not verified.
- The repo contains older M4, browser and walkthrough audits. They are historical evidence at their stated revisions, not proof of the current page rendering or route behavior. The prior M4 audit recorded 59 page routes / 58 top-level components at its own baseline; this task's 116-route registry and current files were recounted from source.

## 3. Primary navigation and global shell

`AppLayout.vue` defines ten desktop destinations in four groups:

| Group | Destination | Route entry |
|---|---|---|
| Play | Dashboard | `/` (`home`) |
| Play | New Career | `/career/setup/scenario` (`career.scenario`) |
| My data | Careers | `/training-runs` (`runs.index`) |
| My data | Legacy Lab | `/legacy` (`legacy.index`) |
| My data | Veterans | `/veterans` (`veterans.index`) |
| My data | Review | `/review` (`review.index`) |
| Library | Support Cards | `/support-cards` (`support-cards.index`) |
| Library | Skills | `/skills` (`skills.index`) |
| System | Database | `/database` (`database.index`) |
| System | Settings | `/preferences` (`preferences.edit`) |

At mobile breakpoints the source defines four bottom-bar destinations (Home, Career, Legacy and Cards) plus a native `More` disclosure containing the remaining destinations. The primary shell also provides a Help entry in the top bar. `CareerLayout` supplies run identity/status and career context; `SetupLayout` supplies the six-step setup status rail. These are shared shell surfaces `C-01`–`C-03`, not extra route pages. Their actual breakpoint behavior and rendered reachability remain pending.

Deep links include direct route templates below. A route template may require an existing record and return a not-found response for an unknown identifier; valid IDs and current database contents were not probed. Routes with a redirect or download outcome are listed separately in §7.

## 4. Independently navigable page-template surfaces

The `Entry points` field records source-documented destinations, not a verified rendered click path. “Common” in the state column means future audit should check empty, loading/refresh, populated and error/refusal states as applicable; form and conditional states are itemized where they change the surface. Batch IDs are defined in §9.

| ID | Purpose | Named route / URL template | Vue page component | State / variant scope | Entry points | Workflow / batch |
|---|---|---|---|---|---|---|
| S-001 | Dashboard and at-a-glance workspace | `home` `/` | `pages/Dashboard.vue` | Common; no active career, one/multiple active careers, optional hidden cards, retry/error state | Desktop rail; mobile Home | W-01 / B-01 |
| S-002 | Career/run list | `runs.index` `/training-runs` | `pages/Runs/Index.vue` | Common; filtered/empty/list states | Rail Careers; dashboard and career exits | W-01, W-05 / B-03 |
| S-003 | Compatibility run-creation form | `runs.create` `/training-runs/create` | `pages/Runs/Create.vue` | Form default, validation, submitted/refusal | Direct route; legacy entry if still linked | W-02 / B-02 |
| S-004 | Historical run import and preview | `runs.import` `/training-runs/import`; preview posts back to same page | `pages/Runs/Import.vue` | Form, validation, preview, confirmation, import result | Direct route; Careers if exposed | W-04 / B-02 |
| S-005 | Setup wizard: scenario | `career.scenario` `/career/setup/scenario` | `pages/Career/ScenarioSelect.vue` | Four scenario choices; draft absent/saved/cleared; validation/refusal | New Career rail and Dashboard CTA | W-02 / B-02 |
| S-006 | Setup wizard: trainee selection | `career.trainee` `/career/setup/trainee` | `pages/Career/TraineeSelect.vue` | Search/filter, no selection/selected/cleared, empty roster | Setup step and catalog carry action | W-02 / B-02 |
| S-007 | Setup wizard: trainee profile | `career.trainee.profile` `/career/setup/trainee/{umamusume}` | `pages/Career/TraineeProfile.vue` | Dynamic trainee; profile present/absent; selection carry | Trainee list | W-02 / B-02 |
| S-008 | Setup wizard: build target | `career.target` `/career/setup/target` | `pages/Career/BuildTarget.vue` | Draft absent/entered, cap/validation/refusal | Setup step rail and prior step | W-02 / B-02 |
| S-009 | Setup wizard: legacy selection | `career.legacy` `/career/setup/legacy` | `pages/Career/LegacySelect.vue` | No legacy/selected/manual entry; candidate disclosure; scenario-aware labels | Setup step rail and prior step | W-02 / B-02 |
| S-010 | Setup wizard: support deck | `career.deck` `/career/setup/deck` | `pages/Career/DeckSelect.vue` | Empty/partial/full selection; card selection and validation | Setup step rail and prior step | W-02 / B-02 |
| S-011 | Setup preflight and career creation | `career.preflight` `/career/setup/preflight` | `pages/Career/Preflight.vue` | Draft completeness, acknowledgment, validation and creation result; optional Independent Training | Setup step rail and prior step | W-02 / B-02 |
| S-012 | Snapshot capture entry | `career.snapshot` `/career/snapshot` | `pages/Career/Snapshot/Entry.vue` | Entry and validation/refusal | Dashboard or career-creation entry if linked | W-03 / B-02 |
| S-013 | Snapshot detail form | `career.snapshot.setup` `/career/snapshot/setup` | `pages/Career/Snapshot/Setup.vue` | Unfilled/partial/completed fields, validation, return | Snapshot entry | W-03 / B-02 |
| S-014 | Snapshot review and confirmation | `career.snapshot.review` `/career/snapshot/review` | `pages/Career/Snapshot/Review.vue` | Bare visit, parked draft, submitted read-back, errors | Snapshot setup POST/GET return | W-03 / B-02 |
| S-015 | Career Cockpit | `runs.cockpit` `/training-runs/{run}/cockpit` | `pages/Career/Cockpit.vue` | Active/completed/retired status; four scenarios and gated regions; optional notes, race history and advisor links | Dashboard/run list; career workspace links | W-05 / B-03, B-04 |
| S-016 | Run identity/settings | `runs.settings` `/training-runs/{run}/settings` | `pages/Career/RunSettings.vue` | Dynamic run, editable/read-only/refusal and validation | Cockpit identity door | W-05 / B-03 |
| S-017 | Team state editor | `runs.team` `/training-runs/{run}/team` | `pages/Career/TeamEdit.vue` | Scenario-gated team state; roster empty/partial/full; native roster dialog | Cockpit Team setup door | W-05 / B-03, B-04 |
| S-018 | Scenario detail board | `runs.scenario-detail` `/training-runs/{run}/scenario` | `pages/Career/ScenarioDetail.vue` | Four scenario-specific detail variants; gated panels and absent data | Cockpit scenario detail door | W-05 / B-04 |
| S-019 | Training decision | `runs.training` `/training-runs/{run}/training` | `pages/Career/TrainingDetail.vue` | Dynamic turn, training choices, validation, no-current-turn/refusal; disclosures | Cockpit next-decision door | W-05 / B-03, B-04 |
| S-020 | Race decision | `runs.races.decision` `/training-runs/{run}/races` | `pages/Career/RaceDecision.vue` | Race availability, recorded/unrecorded, mandatory scenario-specific races, refusal | Cockpit race door | W-05 / B-03, B-04 |
| S-021 | Scenario race planner | `runs.races.planner` `/training-runs/{run}/races/planner` | `pages/Career/RacePlanner.vue` | Dynamic run/scenario, race groups and empty/filter states | Race Decision and Cockpit | W-05 / B-03, B-04 |
| S-022 | Event decision and record | `runs.events.decision` `/training-runs/{run}/events` | `pages/Career/EventDecision.vue` | No-turn/no-event/recorded events, choices, validation and disclosures | Cockpit event door | W-05 / B-03, B-04 |
| S-023 | Inheritance event record | `runs.inheritance` `/training-runs/{run}/inheritance` | `pages/Career/InheritanceEvent.vue` | Predicted/observed sections; no legacy, no turns, recorded states | Cockpit inheritance door | W-05 / B-03 |
| S-024 | Skill planner | `runs.skills.planner` `/training-runs/{run}/skills` | `pages/Career/SkillsPlanner.vue` | Dynamic run/target; search, empty result, planned/committed skills and picker | Cockpit skills door | W-05 / B-03 |
| S-025 | Career timeline | `runs.timeline` `/training-runs/{run}/timeline` | `pages/Career/Timeline.vue` | Empty/populated timeline; filters, pagination and disclosures | Cockpit timeline door | W-05 / B-03 |
| S-026 | Career result | `runs.result` `/training-runs/{run}/result` | `pages/Career/Result.vue` | Completed vs non-completed refusal; target/no target; scenario-specific objective sections | Cockpit when eligible; Save Veteran path | W-06 / B-05 |
| S-027 | Save Veteran | `runs.veteran` `/training-runs/{run}/veteran` | `pages/Career/SaveVeteran.vue` | Eligible/ineligible run; tag selection and save response | Result and Cockpit when eligible | W-06 / B-05 |
| S-028 | Run-scoped support deck builder | `runs.deck` `/training-runs/{run}/deck` | `pages/Support/Builder.vue` | Empty/partial/full deck; card picker dialog, disclosures and validation | Cockpit/deck door | W-05 / B-03 |
| S-029 | Run delete confirmation | `runs.confirm-delete` `/training-runs/{run}/delete` | `pages/Career/ConfirmDelete.vue` | Confirmation and safe cancellation; dynamic run identity | Run settings/career list if linked | W-05 / B-03 |
| S-030 | Correct a turn | `runs.turns.edit` `/training-runs/{run}/turns/{turn}/edit` | `pages/Career/TurnEdit.vue` | Dynamic turn; valid/invalid/missing turn and save/cancel | Turn history/Cockpit if linked | W-05 / B-03 |
| S-031 | Legacy Lab index | `legacy.index` `/legacy` | `pages/Legacy/Index.vue` | Empty/populated Veteran source list; run and compare entry | Rail Legacy Lab | W-07, W-08 / B-06 |
| S-032 | Legacy builder | `legacy.builder` `/legacy/{run}` (numeric run) | `pages/Legacy/Builder.vue` | Dynamic run; ancestor picker/editor, empty data, native destructive dialog | Legacy index; career entry where linked | W-08 / B-06 |
| S-033 | Legacy comparison | `legacy.compare` `/legacy/compare` | `pages/Legacy/Compare.vue` | No/partial/complete selections; comparison result | Legacy index/builder | W-08 / B-06 |
| S-034 | Trainee catalog index | `catalog.index` `/umamusume` | `pages/Catalog/Index.vue` | Search/filter, empty result, profile link | Direct entry, catalog cross-links and trainee carry into setup | W-09 / B-06 |
| S-035 | Trainee catalog detail | `catalog.show` `/umamusume/{slug}` | `pages/Catalog/Show.vue` | Dynamic trainee/profile/artwork/provenance availability | Catalog index | W-09 / B-06 |
| S-036 | Skill catalog index | `skills.index` `/skills` | `pages/Skills/Index.vue` | Search/filter, empty result and comparison states | Rail Skills | W-09 / B-06 |
| S-037 | Skill detail | `skills.show` `/skills/{skill}` | `pages/Skills/Show.vue` | Dynamic skill and source/related data availability | Skill index | W-09 / B-06 |
| S-038 | Support-card catalog index | `support-cards.index` `/support-cards` | `pages/SupportCards/Index.vue` | Search/filter, empty result and selected/compare states | Rail Support Cards | W-09 / B-06 |
| S-039 | Support-card detail | `support-cards.show` `/support-cards/{card}` | `pages/SupportCards/Show.vue` | Dynamic card, artwork/effects/provenance availability | Catalog index | W-09 / B-06 |
| S-040 | Database hub | `database.index` `/database` | `pages/Database/Index.vue` | Counts/empty source categories and area links | Desktop System rail; mobile More | W-10 / B-07 |
| S-041 | Race catalog | `database.races` `/database/races` | `pages/Database/Races.vue` | Search/filter, empty result, selected row and reference disclosure | Database hub | W-10 / B-07 |
| S-042 | Race detail | `database.races.show` `/database/races/{id}` | `pages/Database/RaceDetail.vue` | Dynamic race record; valid/missing identifier | Race catalog | W-10 / B-07 |
| S-043 | Scenario matrix | `database.scenarios` `/database/scenarios` | `pages/Database/Scenarios.vue` | Four configured scenario rows and composed panel/widget data | Database hub | W-10 / B-07 |
| S-044 | Event reference | `database.events` `/database/events` | `pages/Database/Events.vue` | Search/list, selected row and non-modal reference drawer | Database hub | W-10 / B-07 |
| S-045 | Pro Shop item reference | `database.shop-items` `/database/shop-items` | `pages/Database/ShopItems.vue` | Scenario-dependent items, selected row and non-modal reference drawer | Database hub | W-10 / B-07 |
| S-046 | Spark reference | `database.sparks` `/database/sparks` | `pages/Database/Sparks.vue` | Family/grade groups, selected row and non-modal reference drawer | Database hub | W-10 / B-07 |
| S-047 | Source/provenance directory | `database.sources` `/database/sources` | `pages/Database/Sources.vue` | Source tiers/filter and detail/expand states | Database hub and reference-page links | W-10 / B-07 |
| S-048 | Database skill reference | `database.skills` `/database/skills` | `pages/Database/Skills.vue` | Search/filter and empty result | Database hub | W-10 / B-07 |
| S-049 | Database support-card reference | `database.supports` `/database/supports` | `pages/Database/Supports.vue` | Search/filter and empty result | Database hub | W-10 / B-07 |
| S-050 | Database trainee reference | `database.trainees` `/database/trainees` | `pages/Database/Trainees.vue` | Search/filter, empty result; page family shares catalog query/data conventions | Database hub | W-10 / B-07 |
| S-051 | Match review queue | `review.index` `/review` | `pages/Review/Index.vue` | Empty/populated queue, filters, selection and bulk action | Rail Review | W-11 / B-07 |
| S-052 | Match candidate detail | `review.detail` `/review/{candidate}` | `pages/Review/Detail.vue` | Dynamic candidate; resolve/reopen/validation and absent source | Queue | W-11 / B-07 |
| S-053 | Veteran library | `veterans.index` `/veterans` | `pages/Veterans/Index.vue` | Empty/populated, filters, comparison selection and disclosures | Rail via More; career save | W-07 / B-05 |
| S-054 | Veteran detail | `veterans.show` `/veterans/{veteran}` | `pages/Veterans/Show.vue` | Dynamic Veteran; available career/transfer actions | Veteran library | W-07 / B-05 |
| S-055 | Veteran comparison | `veterans.compare` `/veterans/compare` | `pages/Veterans/Compare.vue` | No/partial/complete selection; comparison sections | Veteran library | W-07 / B-05 |
| S-056 | Transfer requests | `veterans.transfers` `/veterans/transfers` | `pages/Veterans/TransferRequests.vue` | Request-state tabs (pending/completed/etc.), empty/populated and row actions | Veteran library | W-07 / B-05 |
| S-057 | Preferences | `preferences.edit` `/preferences` | `pages/Preferences/Edit.vue` | Persisted/default preferences, save, validation and errors | Rail Settings via More | W-12 / B-08 |
| S-058 | Help | `help` `/help` | `pages/Help.vue` | Question groups and jump destinations | Shared top-bar Help entry | W-12 / B-08 |

The trainee catalog and the Database hub's trainee area use different page components (`Catalog/Index.vue` and `Database/Trainees.vue`) while sharing controller query/data logic. They remain separate surfaces.

## 5. Shared, conditional and embedded surfaces

These are in M4 scope but do not increase the 58 page-template count.

| ID | Surface | Implementation evidence | Activation / relationship | Inventory treatment |
|---|---|---|---|---|
| C-01 | Global application shell, desktop grouped rail, header, breadcrumbs, theme and footer | `resources/js/layouts/AppLayout.vue` | Shared by app pages; route context controls current/active labels | Inspect once per representative page family plus route-specific state |
| C-02 | Mobile bottom navigation and `More` disclosure | `AppLayout.vue` | Responsive shell; four bottom links plus overflow links | Test all destinations, open/closed state and navigation close behavior |
| C-03 | Career shell and active-career stepper/context | `resources/js/layouts/CareerLayout.vue` | Career pages; status/run/section props; eligible active-run navigation | Shared shell/state variant, not a separate page |
| C-04 | Setup shell and six-step status rail | `resources/js/layouts/SetupLayout.vue` | Six `career.setup.*` pages; draft values determine saved/visited markers | Shared shell/workflow state |
| C-05 | Scenario panel shell and scenario-specific content | `resources/js/components/scenario/ScenarioPanel.vue`, `registry.ts`, `config/scenarios.php` | Cockpit and scenario detail; four Global keys compose different panels/widgets | Inspect four variants and off/empty/fallback branches; no own route |
| C-06 | Cockpit embedded career panels | `pages/Career/Cockpit/Panels/CareerGoalsPanel.vue`; `pages/Career/Cockpit/Panels/SpiritBurstsPanel.vue`; `pages/Career/Cockpit/Panels/TeamRaceFacilityPanel.vue`; `pages/Career/Cockpit/Panels/TeamRankLadderPanel.vue` | Scenario/config/props gate visibility; Unity Cup and objective-specific content | Embedded regions, not standalone pages |

## 6. Dialogs, drawers, tabs, popovers and disclosures

This is a source locator list for later interaction inspection, not a usability or accessibility judgement. Search basis: Vue page/layout/component templates for native `<dialog>`, `role="tablist"`, shared `ReferenceDrawer`, `<details>` and popover use.

| Type | Source-located surface | Component / page | Route surface |
|---|---|---|---|
| Native modal dialog | Legacy destructive confirmation | `pages/Legacy/Builder.vue` | S-032 |
| Native modal dialog | Support-card picker | `components/support/CardPicker.vue` | S-028 |
| Native modal dialog used as a race drawer | Race-card actions/details | `components/career/RaceCard.vue` | S-020, S-021, S-015 as mounted |
| Native modal dialog | Team roster add/edit/remove | `components/career/TeamRoster.vue` | S-017 / C-06 |
| Non-modal reference drawer | Event row details | `components/database/ReferenceDrawer.vue`, `pages/Database/Events.vue` | S-044 |
| Non-modal reference drawer | Shop-item details | `ReferenceDrawer.vue`, `pages/Database/ShopItems.vue` | S-045 |
| Non-modal reference drawer | Spark details | `ReferenceDrawer.vue`, `pages/Database/Sparks.vue` | S-046 |
| Tabs | Transfer-request status tabs | `pages/Veterans/TransferRequests.vue` | S-056 |
| Native `details` disclosures | Provenance, run notes/races, timeline filters, event/race/inheritance guidance, legacy candidate/editor, roster/team, veteran comparisons, and support-deck/skill conditions | Located in `components/AbsenceValue.vue`, `components/career/*`, `components/support/*`, and the named page templates | S-009, S-015, S-017, S-019–S-025, S-028, S-032, S-035, S-039, S-041, S-053–S-055 |
| Native `details` disclosure | Mobile `More` destination list | `layouts/AppLayout.vue` | C-02 |
| Hint popover | Provenance explanation | `components/ProvenanceMark.vue` | Shared across provenance-bearing pages |
| Native `details` disclosure | Optional absence explanation | `components/AbsenceValue.vue` | Shared across data pages |

No separately routed drawer or modal page was found. The referenced disclosures list is a traceable index; M4 should enumerate specific instances and open/closed states in each page as inspected.

## 7. Dynamic instances, non-page routes and fallback states

### Dynamic route instances

Page route parameters produce instances of an existing template, not new surfaces: trainee slug/profile (`{slug}`, `{umamusume}`), skill (`{skill}`), support card (`{card}`), race (`{id}`), review candidate (`{candidate}`), run (`{run}`), turn (`{turn}`) and veteran (`{veteran}`). `{transfer}` occurs only on transfer mutation routes and `{format}` on export downloads, neither is a page instance. `legacy/{run}` is constrained to numeric run IDs; Veteran and transfer mutation bindings also have numeric constraints in route source. Valid IDs, unknown-ID behavior, and record-specific states are `UNMEASURED` at runtime.

### Registered routes without independent page templates

| Class | Route examples | Treatment |
|---|---|---|
| Writes / mutations | `*.store`, `.update`, `.destroy`, `.resolve`, `.reopen`, `.complete`, `.withdraw`, roster, turn, race, skill, deck and transfer endpoints | Inspect only as workflow transitions owned by the relevant page; do not count as pages |
| Redirect | `runs.show` `/training-runs/{run}` | Legacy compatibility entry redirects to Cockpit per route comment; outcome not observed |
| In-place preview | `runs.import.preview` POST `/training-runs/import/preview` | Returns import UI state under S-004; not a separate routeable page |
| Download | `runs.export` and `preferences.export` | Download flows associated with S-015/S-026 and S-057; not page templates |
| Conditional JSON | `runs.advisor-analysis` GET `/training-runs/{run}/advisor-analysis` | `AdvisorAnalysisController` returns JSON; config-off returns 404, provider failure can return a fixed 503. It is not a Vue page |
| Read-only API | `/api/v1/*` | JSON API surface, outside the browser-page inventory |
| Artwork / storage | `artwork.show`, `storage.local`, `storage.local.upload` | Asset delivery endpoints, not page templates |
| Health / framework tooling | `/up`, `_inertia/devtools/*`, route-list tool route if enabled | Runtime/tooling endpoints, not product pages |

### Error and fallback documents

| ID | Surface | Implementation | Entry condition | Current status |
|---|---|---|---|---|
| E-01 | Not found | `resources/views/errors/404.blade.php` | Unknown route or unbound record | Source present; no direct page route; render unverified |
| E-02 | Session/CSRF expiry | `resources/views/errors/419.blade.php` | Expired/invalid CSRF session | Source present; deliberate trigger not attempted; render unverified |
| E-03 | Internal server error | `resources/views/errors/500.blade.php` | Server exception | Source present; deliberate trigger not attempted; render unverified |

No custom Vue fallback route was found in `routes/web.php`. Inertia lazy-resolution failure behavior, browser-native loading, and malformed-link recovery were not tested here.

## 8. User-facing workflow inventory

Workflow IDs describe connected tasks assembled from current route/source evidence and the dated flow index. Workflow boundaries do not assert that every branch was recently observed in the browser.

| ID | Workflow | Primary surface path | Source flow reference |
|---|---|---|---|
| W-01 | Enter the app and navigate by desktop/mobile shell | S-001, C-01, C-02, S-058 | `docs/research/flows-navigation.md` |
| W-02 | Create a new career through the six-step setup wizard | S-005 → S-006/S-007 → S-008 → S-009 → S-010 → S-011 → S-015 | `flows-career-creation.md` |
| W-03 | Record an in-progress career snapshot | S-012 → S-013 → S-014 → S-015 | `flows-career-creation.md` |
| W-04 | Import a historical career and review before confirmation | S-004 form → preview → confirmation/result → S-015/S-002 | `flows-career-creation.md` |
| W-05 | Inspect and update a career during play | S-015 → S-016–S-025, S-028–S-030, S-017/C-06 | `flows-career-workspace.md` |
| W-06 | Finish a career and save a Veteran record | S-015 → S-026 → S-027 → S-053/S-054 | `flows-career-workspace.md` |
| W-07 | Browse, compare and transfer Veterans | S-053–S-056, S-031/S-033 | `flows-veterans-legacy.md` |
| W-08 | Build or compare a Legacy selection | S-031 → S-032 → S-033; may read S-053/S-054 | `flows-veterans-legacy.md` |
| W-09 | Browse trainee, skill and support-card catalogs | S-034–S-039; catalog-to-setup carry into S-005/S-006 | `flows-catalogs.md` |
| W-10 | Browse reference database and provenance | S-040–S-050 and shared drawers | `flows-database-hub.md` |
| W-11 | Review and resolve data-match candidates | S-051 → S-052 → S-051 | `flows-review.md` |
| W-12 | Configure preferences, export/backup, and use Help | S-057 and S-058; Help entry is shared shell chrome | `flows-preferences.md`, `flows-help.md` |

`flows-api.md` and `flows-fetch-pipeline.md` describe non-browser/API and internal data operations. They are intentionally excluded from these 12 frontend workflows and from the 58-page count.

## 9. Proposed audit batches

The order prioritizes shared navigation, then creation and the high-branch career workspace, before reference and administration surfaces. Batch grouping is for manageable inspection, not a finding priority.

| Order | Batch | Included surfaces | Scope reason |
|---:|---|---|---|
| 1 | B-01 — Shell and front door | S-001, S-002, S-058, C-01–C-04 | Establish shared navigation, dashboard, global help, shell variants and front-door links |
| 2 | B-02 — Career entry and import | S-003–S-014 | Six-step creation, profile deep link, snapshot route branch and compatibility import paths |
| 3 | B-03 — Career workspace | S-015–S-017, S-019–S-030 | Run-specific routes, edits, decision pages, persistence transitions and exits |
| 4 | B-04 — Scenario variants | S-018, C-05, C-06; scenario branches on S-005, S-015, S-019–S-021, S-026, S-043–S-045 | Compare all four Global compositions and feature-gated regions without inflating page count |
| 5 | B-05 — Completion and Veterans | S-026–S-027, S-053–S-056 | Completion eligibility, Veteran record/list/detail/compare and transfer states |
| 6 | B-06 — Legacy and catalogs | S-031–S-039 | Legacy building/comparison plus three reference catalogs and catalog deep links |
| 7 | B-07 — Database and match review | S-040–S-052 | Database hub/areas, alias route, drawers and match review task |
| 8 | B-08 — Settings, errors and route boundaries | S-057–S-058, E-01–E-03, redirects/downloads/tooling in §7 | Preferences/data actions, error documents and non-page navigation boundaries |

## 10. Unverified, ambiguous and inaccessible inventory

### Inaccessible in this task

- The local service at `127.0.0.1:8000` did not respond to the `/up` request within four seconds. Since configured sessions/cache use SQLite, ordinary page requests were withheld to avoid persistent side effects. No live entry links, responsive navigation or page content were observed; runtime reachability and delivery are `UNMEASURED`.
- Static asset network delivery, runtime Vite behavior, server-rendered Inertia bootstrap, browser history/deep-link behavior and page asset loading are unverified.

### Ambiguous or requiring targeted verification

- Page components and registered routes reconcile at source level, but the route-to-component map relies on controller implementations and dynamic page selection; a fresh route diff is required if source moves before later tasks.
- S-034 and S-050 have separate Vue components but share controller query/data logic; both route contexts require their own inspection.
- Legacy `runs.create` remains registered alongside the six-step wizard; the intended active navigation path and current exposure should be verified at runtime.
- The four scenario keys are source-defined. Which panel or widget is visible for each route/run depends on run data and feature flags; all variants need explicit representative instances.
- Advisor analysis is a conditional JSON route, not a page. Feature-disabled and provider-failure responses are not UI pages; any UI affordance or error presentation on Cockpit requires separate route/source reconciliation.
- The three error documents are source-visible, but only normal 404 route handling can be reached without deliberately manufacturing a failing or expired-session condition. Their rendered response was not checked.
- Documented flow files predate this revision (`SYSTEM-FLOWS.md` records HEAD `67a4830`); they guide workflow grouping but are not authoritative for route counts.

### Explicitly outside this inventory

No heuristic evaluation, accessibility conformance check, content/lore review, mechanics/domain verification, visual design judgement, performance measurement, backend audit or remediation was performed.

