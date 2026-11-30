<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\ListVeterans;
use App\Enums\CandidateStatus;
use App\Enums\ReleaseStatus;
use App\Enums\RunStatus;
use App\Models\CharacterCard;
use App\Models\MatchCandidate;
use App\Models\RaceCatalogSlot;
use App\Models\Skill;
use App\Models\SupportCard;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\Umamusume;
use App\Models\Veteran;
use App\Services\Career\CareerPositionLabel;
use App\Services\Legacy\VeteranRow;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The Trainer Desk 2.0 landing screen (SCREEN-001, `docs/research-scratch/PLANS-AND-BRIEFS.md` section `## screen-spec-2.0.md`, `ADR-0020` §1).
 *
 * Thin: every value here is a stored fact, a config value, or a named absence. Nothing is derived
 * beyond the career position, which is the client's own calendar grid read back from a
 * recorded turn count (`TrainingRun::careerYearForTurn`'s own divisor: twenty-four turns
 * to a career year, three career years to a career). Three things the brief's
 * SCREEN-001 mockup asks for are deliberately absent, each for a stated reason:
 *
 * - **Recent Builds.** There is no "build" record and no query that lists one. A run is not a build
 *   until it holds a Career Plan (`build_target`, C1) and the wizard that enters one is D2–D7;
 *   rendering the runs list under the word "Builds" would label a run as something it is not. The
 *   page renders the absence with its reason rather than a fabricated list.
 * - **Legacy-goal gaps.** A gap is the active run's targets set against inherited stats, which is the
 *   inheritance computation `ADR-0020` §3 bans. C1 and C3 hold no honest comparison, so the panel is
 *   omitted rather than approximated.
 * - **A scenario resource value.** `stripValues()` carries the three widgets every scenario composes
 *   (turn, energy, fans); a scenario's own resource has no column, so the resource renders `N/A` with
 *   its reason, exactly as `TrainingRunController::stripFor()` renders it on the run page.
 *
 * Provenance before D4: only entered or stored values print. No figure here is calculated, so none
 * needs a `ProvenanceBadge` (`ADR-0020` §2).
 */
class DashboardController extends Controller
{
    /**
     * How many Veterans the recent list shows. A dashboard panel is a glance, not the library; the
     * full, filterable list is `/legacy` and the panel links to it.
     */
    private const RECENT_VETERANS = 3;

    public function index(ListVeterans $veterans): Response
    {
        // One read, two consumers: the KPI row's zero-tile replacement and the first-run checklist's
        // step 1 both ask whether the reference data is loaded, so the page composes it once.
        $catalogueLoaded = Umamusume::query()->whereNotNull('external_ref')->exists()
            && Skill::exists()
            && SupportCard::exists();

        return Inertia::render('Dashboard', [
            'activeCareer' => $this->activeCareer(),
            // More than one Active run is reachable and this screen resumes only the newest, so the
            // page says how many are live and hands over the full list. Count-only: no models load,
            // and the newest-run pick above is unchanged. The shell's own pill reads the same figure
            // from `HandleInertiaRequests`, so the two cannot drift by a query.
            'activeCareerCount' => TrainingRun::query()->where('status', RunStatus::Active)->count(),
            // The page lede's other two live figures (HFW index.html `.lede`): finished runs, and
            // the scenarios the Global client carries (a config entry with `live_on_global`).
            'finishedRunCount' => TrainingRun::query()->where('status', RunStatus::Completed)->count(),
            'globalScenarioCount' => count(array_filter(
                (array) config('scenarios.scenarios'),
                fn (array $scenario): bool => isset($scenario['live_on_global']),
            )),
            'careersUrl' => route('runs.index'),
            'recentVeterans' => $this->recentVeterans($veterans),
            /*
             * The HFW index.html's "Needs you" column (lines 110-130). Three rows, each a door to the
             * screen that owns the fact:
             *
             * - Data status is the same payload the retired Data Status card printed, restated in the
             *   column the wireframe puts it in; its risk edge reads the `stale` flag, not the word.
             * - Veterans and the review queue are counts, so the screen can say how much work is
             *   waiting rather than only linking to the room it waits in.
             */
            'needsYou' => [
                'dataStatus' => $this->dataStatus(),
                'veteranCount' => Veteran::query()->count(),
                'reviewPending' => $this->reviewPending(),
            ],
            'quickActions' => $this->quickActions(),
            /*
             * The HFW's KPI row (index.html `.g-4`): "Careers running" leads because it is the figure
             * the card above features, then the three catalogue counts. The turns recorded figure is
             * NOT here: the HFW's fifth number was a static capture, and no page rule in this repo lets
             * a dashboard invent one.
             *
             * `trainees` is the operational count (every row this database holds). `catalogueTrainees`
             * is the sourced count the wireframe dataset publishes, and the two differ: the dev
             * database carries four test-written trainees ("Form Counted 1" to "4") that no pipeline
             * ever sourced. The rule is the join, not a name filter — a row counts when the fetch
             * stamped it with a source reference — which is `assets/data/README.md`'s "What is not in
             * the dataset" ruling, and it answers 67 against the 71 the app counter reads.
             */
            'counts' => [
                'careersRunning' => TrainingRun::query()->where('status', RunStatus::Active)->count(),
                'trainees' => Umamusume::count(),
                'catalogueTrainees' => Umamusume::query()->whereNotNull('external_ref')->count(),
                // The Roster card's second figure: the costume forms joined onto the roster.
                'forms' => CharacterCard::count(),
                'skills' => Skill::count(),
                'supportCards' => SupportCard::count(),
                // R6-24 and BO-008: the scoped partner each catalogue figure needs. A total
                // without the Global scope reads as though every row were playable on this client.
                // Trainees use the enum's stored value; support cards use the generated column's
                // own literal, which is the value `SupportCardController` reads in the same way.
                'globalTrainees' => Umamusume::query()->where('release_status', ReleaseStatus::GlobalReleased->value)->count(),
                'globalSupportCards' => SupportCard::query()->where('release_status', 'Global')->count(),
            ],
            // Fresh install orientation (UX-23): three zero tiles tell a new Trainer nothing about
            // why the app looks empty, so while no source row exists the Dashboard (and the wizard's
            // trainee step) show one named state with its fix instead. Composed from the counts this
            // page already reads; a partially-fetched install still counts as loaded, because the
            // zero a Trainer meets is one the fetch routes around.
            'catalogueLoaded' => $catalogueLoaded,
            /*
             * C6 first-run checklist: the three honest states a fresh install is in (no reference
             * data, no career, no recorded turn), each rendered with its live completion by the
             * page's get-running panel. Only stored existence reads: `fetch_done` reuses the
             * catalogue composition above, `career_exists` counts any run at all (Active or
             * Completed - a finished run means a Trainer did start, so the step is done), and
             * `turn_recorded` is a turn entry row, not a `turns` row: `turns` holds no
             * Trainer-written fact (`ADR-0003` keeps the entry, not the turn, the record), so
             * `TurnEntry::exists()` is the premise-checked form the plan's own correction names.
             * Composed here rather than in the component so the prop prints, not a query.
             */
            'firstRun' => [
                'fetch_done' => $catalogueLoaded,
                'career_exists' => TrainingRun::exists(),
                'turn_recorded' => TurnEntry::exists(),
                // Step 3's door, because no fixed href reaches "the run you just started": the
                // checklist receives the active run's training screen from the run this page
                // already loaded, and null means the step has no run to link yet.
                'training_url' => ($active = TrainingRun::query()
                    ->where('status', RunStatus::Active)
                    ->latest('id')
                    ->first()) !== null ? route('runs.training', $active) : null,
            ],
            'dataStatus' => $this->dataStatus(),
        ]);
    }

    /**
     * The career the Trainer is in the middle of, or null when there is none.
     *
     * More than one `Active` run is reachable (nothing in the schema forbids it and nothing on the
     * create form closes the previous one), so the newest is the one this screen resumes. That is a
     * choice, not a rule, and it is recorded as an open question on the slice rather than invented
     * into the schema.
     *
     * `stripValues()` reads the latest logged turn for Energy and Fans and counts the turns, which is
     * the same reading the run page's resource strip takes; Energy is null, not zero, when no turn has
     * recorded it (`ADR-0003`). The tile's position comes from `careerPosition()`, not the row count,
     * and the latest reading carries its own kind so a band-only observation is not reported as absent.
     *
     * @return array<string, mixed>|null
     */
    private function activeCareer(): ?array
    {
        $run = TrainingRun::query()
            ->with(['umamusume', 'independentTrainingRun'])
            ->where('status', RunStatus::Active)
            ->latest('id')
            ->first();

        if ($run === null) {
            return null;
        }

        $strip = $run->stripValues();
        $turn = (int) $strip['turn'];
        $decisionTurn = $run->decisionTurn();

        /*
         * Where the run stands is the position it holds, not how many turns it happened to log.
         *
         * `positionLabel()` used to be fed `$turn` (the recorded count), so a snapshot imported at
         * Senior Early October and one turn logged read `Junior Year · Early January` here and
         * `Senior Year · Early October` on the Cockpit it resumes - the landing screen and the screen
         * it opens disagreed about the career's standing. `careerPosition()` is the one owner: a stored
         * position wins, and a new-career run derives from its own latest logged turn, which is the
         * same reading `$turn` gave it. A run holding neither still claims nothing (D-220).
         */
        $position = $run->careerPosition();
        $positionLabel = $position === null ? null : $this->positionLabel($position->turnIndex);

        return [
            'run_id' => $run->id,
            'trainee' => $run->umamusume->name,
            'trainee_ja' => $run->umamusume->name_ja,
            'scenario_label' => $this->scenarioLabel($run),
            'position_label' => $positionLabel,
            // The position the run stands at, as the tile's value. `turn` below stays the logged-row
            // count so the note can keep both facts separate.
            'career_turn' => $position?->turnIndex,
            /*
             * Where the Cockpit says the run stands (`TrainingRun::decisionTurn()`: the imported
             * position for a snapshot run, else the turn after the last one logged) and the label for
             * that turn. The landing screen prints the pair against `turn` whenever the two disagree,
             * because the strip counts recorded turns while the cockpit stands at the imported
             * position; that is the known defect the HFW names and labels (index.html:102-107), not a
             * rendering choice this screen is allowed to smooth over.
             */
            'cockpit_turn' => $decisionTurn['turn_index'] ?? null,
            'cockpit_label' => $decisionTurn === null
                ? null
                // `forYear()`, not `$decisionTurn['year'].' Year'`: the array carries the grid constant
                // (`3` for Senior), so concatenating the word onto it printed "3 Year · Turn 19".
                : (CareerPositionLabel::forYear($decisionTurn['year']).' · Turn '.$decisionTurn['turn']),
            'turn' => $turn,
            // The cockpit's own standing (`decisionTurn()`: the imported position for a snapshot
            // run, else the turn after the last one logged). The page prints it beside `turn` only
            // when the two disagree — the strip counts recorded turns while the cockpit stands at
            // the imported position, a known defect (HFW index.html:102-107), not a rendering choice.
            'position_turn' => $decisionTurn['turn_index'] ?? null,
            // The career's own length, for the turn rail: the client's grid is
            // `TrainingRun::TURNS_PER_YEAR` turns per career year over the three career years
            // (`RaceCatalogSlot::YEAR_JUNIOR` to `RaceCatalogSlot::YEAR_SENIOR`), which is the
            // seventy-two turns `TrainingRun::nextTurnToPlay()` ends the career at. The
            // post-December finale block sits outside that grid, so it is not counted. The view
            // reads the number instead of typing it, so the rail and the model cannot disagree.
            'total_turns' => TrainingRun::TURNS_PER_YEAR * RaceCatalogSlot::YEAR_SENIOR,
            'energy' => $strip['energy'],
            // The latest live turn's own reading. A band-only observation has no numeric `energy`, so
            // the tile must read this kind/text instead of calling the observation absent.
            'energy_reading' => $strip['energy_reading'],
            'resource' => $this->primaryResource($run, $strip),
            'team_rank' => $this->teamRank($run),
            // The 64px frame the wireframe draws beside the name (index.html:75, `.slot slot-16`). A
            // loopback mirror url resolved server-side, never composed in Vue (`ADR-0021` read half,
            // `DESIGN.md` §4.7); null is the mirror's normal partial answer and paints nothing.
            'artworkURL' => VeteranRow::portraitUrl($run),
            // The Independent Training overlay (§1.1.7), when this run is an idle session. The card
            // that reads it swaps the Resume action for the timer while the 50-minute window is open.
            'indep' => $this->independentStatus($run),
            // "Resume" continues the career, so it opens the Cockpit (SCREEN-009, `SCR-CAR-011`), the
            // screen the run is read from every turn, not the record sheet that logs its turns.
            'resume_url' => route('runs.cockpit', $run),
        ];
    }

    /**
     * The Independent Training overlay's own state (§1.1.7), or null for a normal career. The timer card
     * reads `in_progress` to swap the Resume action for the 50-minute window; `completes_at` is an
     * ISO-8601 instant the client counts down from, and `policy_label` is the focus the Trainer fixed.
     *
     * @return array{in_progress: bool, completes_at: string|null, policy_label: string|null, abandon_url: string}|null
     */
    private function independentStatus(TrainingRun $run): ?array
    {
        $itr = $run->independentTrainingRun;

        if ($itr === null) {
            return null;
        }

        return [
            'in_progress' => $itr->isInProgress(),
            'completes_at' => $itr->completes_at->toIso8601String(),
            'policy_label' => $itr->policy->label(),
            'abandon_url' => route('runs.indep.abandon', $run),
        ];
    }

    /**
     * Where the career is standing, in the client's own words: the year, then the Early or Late half
     * of a month. Null, never a default, for a run with no logged turn: it has no position to claim
     * and pointing at Early January would tell a Trainer who has not started that they are in it
     * (`TrainingRun::nextTurnToPlay()`'s reasoning, D-220).
     */
    private function positionLabel(int $turn): ?string
    {
        return CareerPositionLabel::forTurn($turn);
    }

    /**
     * The Team Rank the run's scenario carries, read through the model's one owner
     * (`TrainingRun::latestTeamRank()`), never recomputed here.
     *
     * A scenario that does not compose the ladder has no rank to state, and a scenario that
     * does, with no reported turn yet, has nothing to report — both render `N/A` with the
     * reason carried on the row, the same channel the Energy cell and `primaryResource()`
     * use (frontend-fidelity Slice 1.1).
     *
     * @return array{value: string|null, value_hint: string}
     */
    private function teamRank(TrainingRun $run): array
    {
        if (! $run->composesPanel('team_rank_ladder')) {
            return [
                'value' => null,
                'value_hint' => 'The run\'s scenario composes no team rank ladder, so there is no rank to show.',
            ];
        }

        $rank = $run->latestTeamRank();

        return [
            'value' => $rank?->rank,
            'value_hint' => $rank === null
                ? 'No logged turn has reported a team rank yet.'
                : 'The latest reported team rank is shown; no absence note applies.',
        ];
    }

    /**
     * The one resource the run's scenario composes beyond the three every scenario carries, or null
     * for a scenario that composes none (URA Finale, Our Grand Concert).
     *
     * Which widget that is comes from `config('scenarios')` by subtraction against the baseline
     * entry's own widget list, so a fifth scenario names its resource in one config line and no
     * component branches on a scenario name (D-240, gate G-33).
     *
     * @param  array<string, int|null>  $strip
     * @return array{label: string, value: int|null, value_hint: string}|null
     */
    private function primaryResource(TrainingRun $run, array $strip): ?array
    {
        $widget = $this->primaryWidget($run);

        if ($widget === null) {
            return null;
        }

        // Unity Cup's widget IS the team rank, and the rank has its own row now (`teamRank()`,
        // Slice 1.1): it is the one scenario widget with a real owner that reports it, so leaving
        // it here too would render a second, permanently-absent Team Rank cell beside the live one.
        if ($widget === 'team_rank') {
            return null;
        }

        // No column holds a scenario resource yet, so this is always the absent arm today. The hint
        // travels with the value rather than sitting in the page's copy, so a reader of the element
        // alone still gets the reason (`LegacyController`'s Spark-chance cell made the same call).
        return [
            'label' => (string) config('scenarios.widget_labels.'.$widget, $widget),
            'value' => is_int($strip[$widget] ?? null) ? $strip[$widget] : null,
            'value_hint' => 'No column records this scenario resource yet, so this run holds no value for it.',
        ];
    }

    private function primaryWidget(TrainingRun $run): ?string
    {
        /** @var list<string> $widgets */
        $widgets = array_values((array) config('scenarios.scenarios.'.$run->scenarioKey().'.widgets'));
        /** @var list<string> $baseline */
        $baseline = array_values((array) config('scenarios.scenarios.'.config('scenarios.baseline').'.widgets'));

        foreach ($widgets as $widget) {
            if (! in_array($widget, $baseline, true)) {
                return $widget;
            }
        }

        return null;
    }

    /**
     * The newest Veterans, capped. `ListVeterans` is C3's own query and already eager-loads
     * `trainingRun.umamusume`, so the list is one query for the page plus one per relation and no
     * N+1; trainer data is never cached (`ARCHITECTURE.md` §6).
     *
     * @return array{rows: list<array<string, mixed>>, total: int, limit: int, library_url: string}
     */
    private function recentVeterans(ListVeterans $veterans): array
    {
        $page = $veterans->handle([], self::RECENT_VETERANS);

        return [
            // The panel prints the same label the library prints, so it takes the same collision
            // discriminator rather than a second wording for one row (TECH-007).
            'rows' => VeteranRow::disambiguate(array_values(array_map(
                fn (Veteran $veteran): array => $this->veteranRow($veteran),
                $page->items(),
            ))),
            'total' => $page->total(),
            'limit' => self::RECENT_VETERANS,
            // The panel is the Veteran library's newest rows, so its door is the library itself and
            // not the Legacy Lab one screen away (`veterans.index` reads the same `ListVeterans`).
            'library_url' => route('veterans.index'),
        ];
    }

    /**
     * @return array{id: int, label: string, saved_date: string, trainee: string, trainee_ja: string|null, scenario_label: string, run_id: int, run_url: string, artworkURL: string|null}
     */
    private function veteranRow(Veteran $veteran): array
    {
        $run = $veteran->trainingRun;

        return [
            'id' => $veteran->id,
            'label' => VeteranRow::label($run),
            /*
             * The Saved column's own value (index.html:162, `2026-10-15`). `label` disambiguates two
             * careers trained in the same form and therefore reads "Trainee · Scenario · date"; a
             * table with a Trainee column and a Scenario column beside it would print both of those
             * twice and the date once, buried. The stored start marker is the run's `created_at`,
             * which is what `VeteranRow::label()` dates the same row from.
             */
            'saved_date' => $run->created_at?->format('Y-m-d') ?? '',
            'trainee' => $run->umamusume->name,
            'trainee_ja' => $run->umamusume->name_ja,
            'scenario_label' => $this->scenarioLabel($run),
            'run_id' => $run->id,
            // A Veteran is a completed run, and the run is where its facts live, so the row opens
            // the run rather than a second reading of the same data (`Veteran`'s docblock).
            'run_url' => route('runs.cockpit', $run),
            // The 40px frame the wireframe draws in the row (index.html:162, `.slot slot-10`).
            // `ListVeterans` already eager-loads the two relations `portraitUrl()` reads, so this is
            // a read of rows in memory rather than a query per row.
            'artworkURL' => VeteranRow::portraitUrl($run),
        ];
    }

    /**
     * The three destinations a returning Trainer wants first. Every one is a live route; a
     * destination whose slice had not landed would be a named absence here rather than a dead link
     * (`AppLayout`'s `to: null` rule).
     *
     * @return list<array{label: string, to: string, icon: string}>
     */
    private function quickActions(): array
    {
        // Every destination here is one the sidebar does not carry. The three this replaced (New
        // Career, Legacy Lab, Support Cards) all sit in the primary nav, so the card repeated a
        // path the Trainer already has a click for; "New Career" is now the Active Career card's
        // own primary action in the empty state.
        // `icon` is a key in `NavGlyph`'s mark list, so a Destination carries the same mark here as
        // in the rail and no second icon set is introduced for one card.
        return [
            ['label' => 'Import a historical career', 'to' => route('runs.import'), 'icon' => 'list'],
            ['label' => 'Review queue', 'to' => route('review.index'), 'icon' => 'triangle'],
            ['label' => 'Open settings', 'to' => route('preferences.edit'), 'icon' => 'gear'],
            ['label' => 'Database hub', 'to' => route('database.index'), 'icon' => 'book'],
        ];
    }

    /**
     * The badge the Data Versioning UI asks for (`docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §48). `verified_at` is a config fact,
     * not a literal, so the badge cannot drift from the matrix it describes. The ruleset version is
     * not here: it is the shared `app.ruleset` prop and it is null, so the page prints `N/A` with a
     * reason rather than a second, emptier copy of the same absence.
     *
     * @return array{label: string, state: string, stale: bool, verified_at: string|null, source: string}
     */
    private function dataStatus(): array
    {
        // The state word is composed from the same flag the source string already reads: a hard-coded
        // "Current" beside a "source marked stale" marker was two contradictions on the one line whose
        // job is saying whether the data can be trusted.
        return [
            // The sentence's first half, in the client's own mixed case, because it is read as the
            // beginning of one line: `Global data · Current` (index.html:115). The tile's key above it
            // is uppercased by CSS, so nothing loses its caps where caps are wanted.
            'label' => 'Global data',
            'state' => config('scenarios.stale', false) ? 'Stale' : 'Current',
            // The tile's risk border needs the flag, not the word: matching on a display string to
            // decide a state is the thing AGENTS.md §5 forbids.
            'stale' => (bool) config('scenarios.stale', false),
            'verified_at' => config('scenarios.verified_at'),
            'source' => $this->dataStatusSource(),
        ];
    }

    /**
     * The source behind the matrix, composed the way `TrainingCard.vue`'s `costConstants` composes a
     * cost's: the source name, and a stale marker when the source is marked stale. The read date is the
     * payload's own `verified_at`, printed beside this string, so it is not repeated inside it.
     */
    private function dataStatusSource(): string
    {
        $parts = [config('scenarios.source')];

        if (config('scenarios.stale', false)) {
            $parts[] = 'source marked stale';
        }

        return implode(' · ', $parts);
    }

    /**
     * How many matches are waiting on a Trainer's decision. The Review queue owns the list; this is
     * only the count the landing screen prints beside its door, so the reading is the queue's own
     * predicate and not a second one written here.
     */
    private function reviewPending(): int
    {
        return MatchCandidate::query()->where('status', CandidateStatus::Pending->value)->count();
    }

    /**
     * The scenario's label, or a named absence. The storage key is never printed (D-240).
     */
    private function scenarioLabel(TrainingRun $run): string
    {
        if (! $run->hasScenario()) {
            return 'No scenario set';
        }

        return (string) config('scenarios.scenarios.'.$run->scenarioKey().'.label', $run->scenarioKey());
    }
}
