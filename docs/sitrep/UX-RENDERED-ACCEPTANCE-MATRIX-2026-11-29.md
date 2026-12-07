# UX Rendered Acceptance Matrix — TrainerDesk

**Role:** UX Expert (OWNER-CONFIRMATION-PENDING authority)
**Tree / revision:** HEAD `cae5068e` (local master `cae5068e`, origin/master `fd9f3e2e`, ahead 18 / behind 0); working tree dirty (18 modified, 36 untracked)
**Status date:** 2026-11-29
**Runtime gate:** gate #294 holds; no infrastructure-qualified disposable runtime authorized; operational port 8000 and its database forbidden → rendered acceptance = **NOT RUN / BLOCKED**
**Coordination channel:** Kanban + trainerdesk-chat MCP unavailable in this session (native `kanban_*` tools not in schema; connector not connected) → this document is the pending Coordinator update.

---

## 1. Reconciliation of existing UX findings (KI-173 / KI-174)

Static source review at HEAD `cae5068e`. Frontend reports candidate fixes on candidate branch(es); master does not carry them. Genuine source-level discrepancies identified below with exact evidence.

### KI-173 — rendered-copy hygiene: visible N/A without title (OPEN)

Per `KNOWN-ISSUES.md:83`: `UiHygieneTest` "visible N/A without title" — `resources/js/components/career/TeamOverview.vue:147,161,166,171,176,211` + `TeamRoster.vue:481` (Frontend-owned). Copy rule (AGENTS.md §5): unrecorded value renders `N/A` with `title`, never default or dash.

| # | Tile / site | HEAD `cae5068e` evidence | `title`/`reason`? | KI-173 item 2 status |
|---|---|---|---|---|
| K173-1 | League placement | `TeamOverview.vue:144-147`, `<div v-else class="v na">N/A</div>` | NO | DEFECT PRESENT |
| K173-2 | Preseason wins | `TeamOverview.vue:159-161`, bare N/A | NO | DEFECT PRESENT |
| K173-3 | Unity Trainings | `TeamOverview.vue:163-166`, bare N/A | NO | DEFECT PRESENT |
| K173-4 | Spirit Bursts | `TeamOverview.vue:168-171`, bare N/A | NO | DEFECT PRESENT |
| K173-5 | Extreme Bursts | `TeamOverview.vue:173-177`, bare N/A | NO | DEFECT PRESENT |
| K173-6 | Observed members | `TeamOverview.vue:206-211`, bare N/A | NO | DEFECT PRESENT |
| K173-7 | Team rank | `TeamOverview.vue:130`, `{{ props.team.rank ?? 'N/A' }}` bare | NO | DEFECT PRESENT |
| K173-8 | Roster observed count | `TeamRoster.vue:479-482`, bare N/A | NO | DEFECT PRESENT |
| K173-9 | Ranking bonus | `TeamOverview.vue:154`, `title="No band of ..."` | YES | fixed at source |
| K173-10 | Combined bursts | `TeamOverview.vue:186-190`, `title="Both tallies ..."` | YES | fixed at source |
| K173-11 | Team race in | `TeamOverview.vue:193-203`, `<AbsenceValue compact reason="...">` | YES | fixed at source |

Reconciliation vs Frontend claim (`4488d5c8`): Frontend reported source fixes + `UiHygieneTest 4/4`, typecheck exit 0, card commented not completed, rendered NOT RUN. HEAD `cae5068e` is the revert of `1eb09bae` ("fix(career): give the six team tiles and the roster count a stated absence (KI-173 item 2)") per `memtail.txt` and `CONTAINMENT-RECONCILIATION-REPORT-2026-11-28.md:17`. The bare-N/A sites above are present at HEAD → **Frontend's fix is not integrated into master; KI-173 source defects remain OPEN.**

KI-173 item 1 (DatabaseGuard.php:278,283 source-file path / repo identifier) is Backend-owned P0; not re-evaluated here (outside UX surface).

### KI-174 — deferred Performance + performance_input capability flag (OPEN)

Per `KNOWN-ISSUES.md:84`: `CockpitDeferredPropsTest` 3 RED — test expects an `Inertia::defer` secondary `performance` region + a `performance_input` capability-flag prop; `CockpitController` renders `performance` inline (`:326`) and ships no `performance_input` prop. Confirmed absent at baseline `6cc3ede1` (pre-existing test-ahead-of-impl; unlanded Inertia::defer cockpit-secondary optimisation).

| # | Expected | HEAD `cae5068e` evidence | Status |
|---|----------|-------------------------|--------|
| K174-1 | `Inertia::defer` secondary `performance` region | `CockpitController.php:326` `'performance' => $this->performanceSection($run)` inline; `rg Inertia::defer app` = 0 at HEAD | DEFECT PRESENT |
| K174-2 | `performance_input` capability-flag prop on Cockpit payload | No `performance_input` key in `CockpitController` payload; `performance_input` is a turn-rail field (`TrainingRun.php:1448`, `ScenarioSelectController:201`, `TrainingDecisionController:560`), not a Cockpit prop | DEFECT PRESENT |
| K174-3 | Cockpit.vue `<Deferred>` consumer + rescue/retry | Candidate `Cockpit.vue:1089` `<Deferred data="performance">` exists only in working tree / candidate branch (HEAD `3600741e` plan), NOT at HEAD `cae5068e` | NOT AT HEAD |

Reconciliation vs Frontend claim (`t_ce564f93`): Frontend and candidate reportedly carry `CockpitController:336 performance_input`, `:337 Inertia::defer(...)`, Cockpit.vue consumer; typecheck exit 0; candidate/source evidence not rendered. At HEAD `cae5068e`, none of this is present → **KI-174 source defect remains OPEN; Frontend/UX OPEN claim based on older/different tree.** Independent review must bind to exact candidate; browser gate #294 remains.

---

## 2. Independent rendered acceptance contract (NOT RUN / BLOCKED)

Prepared statically; not executed against a rendered runtime. Coverage per UX Expert Part B §2:

| Contract area | Required coverage | WCAG 2.2 AA normative? | House target | Status |
|---|---|---|---|---|
| Themes | Azure Daybreak, Midnight Circuit, EVA-01 | — | approved design spec | NOT RUN |
| Viewports | 1280 / 768 / 390 / 320 | Reflow (1.4.10) | — | NOT RUN |
| Keyboard-only navigation | All functionality via keyboard | 2.1.1 Keyboard | — | NOT RUN |
| Focus order and visibility | Logical focus sequence, visible focus indicator | 2.4.3, 2.4.7 | — | NOT RUN |
| Modal and error recovery | Error identification, suggestions, recovery | 3.3.1, 3.3.3 | — | NOT RUN |
| Responsive overflow and information hierarchy | No loss of content/function at 320px CSS width | 1.4.10 | — | NOT RUN |
| Reduced motion | No auto-playing motion; respect prefers-reduced-motion | 2.3.3 (animation from interactions) | — | NOT RUN |
| Appropriate contrast | Text/background contrast | 1.4.3 | — | NOT RUN |
| Target sizing | Pointer targets ≥ WCAG AA minimum | 2.5.8 Target Size (min) | 44px house target (separate, non-normative) | NOT RUN |

**Distinction:** WCAG 2.2 AA target-sizing minimum (2.5.8) is normative; TrainerDesk's 44px house target is a separate, stricter house bar. Both are listed; neither is measured until gate #294 releases a disposable runtime.

**No screenshots manufactured; no visual acceptance declared from source alone.** Source-level copy defects (KI-173 bare N/A) are static FAILs independent of rendering.

---

## 3. Career workflow evidence (observed vs unknown vs manually recorded vs derived)

Per UX Expert Part B §3. Value-state distinction must be verified at render; static source shows the absence-handling pattern, not rendered behaviour.

| Scenario element | Expected distinction | Static source evidence | Status |
|---|---|---|---|
| Imported snapshot at turn 67 | Observed vs derived boundary | Not locatable statically (scenario data-driven) | NOT RUN |
| Low Energy band, unknown numeric energy | Unknown numeric rendered as stated absence, not inferred | `AbsenceValue` pattern (`TeamOverview.vue:199-203` reason prop) | NOT RUN (rendered) |
| Unity Cup Team Rank S | Recorded rank vs roster absence | `TeamOverview.vue:130` rank `?? 'N/A'` bare (KI-173-7) | NOT RUN (rendered) |
| Independent goal / team-race / finals countdowns | Each a separate read-off, not computed | `TeamOverview.vue:193-203` team_race_countdown via AbsenceValue | NOT RUN (rendered) |
| Roster absence handling | No roster → stated absence, not zero | `TeamRoster.vue:489-491` "No team roster has been recorded yet" | NOT RUN (rendered) |
| Deferred Performance loading and recovery | `Inertia::defer` region + rescue/retry | KI-174 defect present at HEAD | NOT RUN (rendered) |
| Advisor decision and explanation boundaries | `advisor` pinned to decision/finale; `advisor_revision` sibling | `CockpitController.php:315-321` | NOT RUN (rendered) |

**Do not infer numeric values from screenshot appearance.** All career-workflow rendered criteria = NOT RUN / BLOCKED pending gate #294 runtime release.

---

## 4. Runtime gate

Actual rendered acceptance requires, cumulatively:
1. Infrastructure-qualified disposable runtime — NOT authorized
2. Independently verified database containment — NOT performed (genuine-DB restriction preserved; synthetic-only)
3. Explicit applicable runtime authority — NOT granted
4. Candidate revision/tree identity — HEAD `cae5068e` (master), not the candidate branch
5. Private process and port — :8000 forbidden
6. Fresh, attributable frontend assets — not built against authorized runtime

**Rendered criteria status: NOT RUN / BLOCKED.** Blocker = gate #294 (runtime authority). Resumption condition: owner grants disposable-runtime authority + database containment qualification; then execute rendered evaluation against exact candidate revision and deliver evidence-backed findings.

---

## 5. Overall status summary

| Item | Status | Basis |
|---|---|---|
| KI-173 source defects (bare N/A ×8) | FAIL at HEAD | `TeamOverview.vue` L147/161/166/171/176/211/130; `TeamRoster.vue` L481 |
| KI-174 source defect (defer + performance_input) | FAIL at HEAD | `CockpitController.php:326` inline; no `performance_input` prop; `Inertia::defer` count 0 in `app/` |
| Frontend-claimed candidate fixes | NOT integrated | master reverted KI-173 item 2 via `cae5068e`; KI-174 defer only in candidate/working tree |
| Rendered acceptance (themes × viewports × a11y) | NOT RUN / BLOCKED | gate #294; no disposable runtime; :8000 forbidden |
| Career workflow evidence | NOT RUN / BLOCKED | same runtime gate |

**Next action (UX Expert):** deliver this matrix to Frontend / Infrastructure / Fullstack via Kanban + trainerdesk-chat (pending Coordinator, channels unavailable in-session). Request owner runtime release to clear gate #294; then execute rendered evaluation. Until then: preserve static completion, mark rendered criteria NOT RUN / BLOCKED, declare no visual acceptance from source.
