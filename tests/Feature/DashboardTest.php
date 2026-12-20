<?php

declare(strict_types=1);

use App\Domain\Career\CareerPosition;
use App\Enums\EnergyState;
use App\Enums\RunMode;
use App\Enums\RunStatus;
use App\Enums\TurnEventType;
use App\Models\Skill;
use App\Models\SupportCard;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\TurnEvent;
use App\Models\Umamusume;
use App\Models\Veteran;
use Inertia\Testing\AssertableInertia as Assert;

// ADR-0020 §1: the 2.0 SPA shell renders through Inertia. SCREEN-001's props are asserted here;
// the rendered copy, the 44px sweep and the keyboard path live in `tests/browser/dashboard.spec.ts`
// (plan §2 convention 2). The shared `app` props come from `HandleInertiaRequests` and reach every
// page, so they are asserted once at the bottom rather than per case.

/**
 * One run with `$turns` logged turns, the last carrying `$energy`.
 *
 * `stripValues()` reads Energy off the latest logged turn and counts the turns, so a run's Energy and
 * its turn count are two readings of the same rows and the fixture has to write them together.
 */
function runWithTurns(array $runState, int $turns, ?int $energy = null): TrainingRun
{
    $run = TrainingRun::factory()->create($runState);

    for ($turn = 1; $turn <= $turns; $turn++) {
        TurnEntry::factory()->create([
            'training_run_id' => $run->id,
            'turn' => $turn,
            'energy' => $turn === $turns ? $energy : 50,
        ]);
    }

    return $run;
}

it('states a fresh install as reference data not loaded, with the fetch command (UX-23)', function (): void {
    // The suite's database is migrated but unseeded, which is exactly the fresh-install state this
    // composes from: no sourced trainee row, no skill, no support card. The Dashboard hands the page
    // a false `catalogueLoaded` so the KPI row trades its three zero tiles for one named state, and
    // the trainee step does the same for its empty roster.
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('catalogueLoaded', false));

    $this->get(route('career.trainee'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('catalogueLoaded', false));

    // And the flag reads the catalogue's own truth rather than a config literal: one sourced
    // trainee row is not enough while the skill and support-card catalogues are still empty.
    Umamusume::factory()->create(['name' => 'Sourced One', 'external_ref' => 'game-tora-1']);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('catalogueLoaded', false));
});

it('renders the dashboard with no active career, an empty Veteran list and the data-status badge', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            // design-2.0 §29: the empty state is a real state, not a blank panel, so the prop is
            // null rather than a zeroed career.
            ->where('activeCareer', null)
            // C3's library is empty, and the panel says so rather than printing "0 Veterans" as
            // though a count of nothing were a fact about the Trainer.
            ->where('recentVeterans.rows', [])
            ->where('recentVeterans.total', 0)
            ->where('recentVeterans.limit', 3)
            ->has('recentVeterans.library_url')
            // Every destination here is one the sidebar does not carry. The three the card used
            // to show (New Career, Legacy Lab, Support Cards) all sit in the primary nav, so the
            // card repeated a path the Trainer already had a click for; `quickActions()` replaced
            // them, and this assertion follows the code rather than the retired design.
            ->has('quickActions', 4)
            ->where('quickActions.0.label', 'Import a historical career')
            ->where('quickActions.1.label', 'Review queue')
            ->where('quickActions.2.label', 'Open settings')
            ->where('quickActions.3.label', 'Database hub')
            // The badge's date is a config fact, so it cannot drift from the matrix it describes.
            ->where('dataStatus.label', 'Global data')
            ->where('dataStatus.state', 'Current')
            ->where('dataStatus.verified_at', config('scenarios.verified_at'))
            ->where('dataStatus.verified_at', '2026-11-02')
            ->has('counts.trainees')
            ->has('counts.skills')
            ->has('counts.supportCards'));
});

it('names the active career with its scenario, position, turn, energy and primary resource', function (): void {
    $run = runWithTurns([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'umamusume_id' => Umamusume::factory()->state([
            'name' => 'Tokai Teio',
            'name_ja' => 'トウカイテイオー',
        ]),
    ], turns: 13, energy: 72);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareer.run_id', $run->id)
            ->where('activeCareer.trainee', 'Tokai Teio')
            ->where('activeCareer.trainee_ja', 'トウカイテイオー')
            ->where('activeCareer.scenario_label', 'Unity Cup')
            // Turn 13 is Junior Year, Early July on the client's 24-turn grid: 24 turns a year, two
            // per month, Early then Late.
            ->where('activeCareer.position_label', 'Junior Year · Early July')
            ->where('activeCareer.turn', 13)
            // The cockpit's standing for a played-from-turn-one run: one past the count, which is
            // the normal reading the discrepancy note must not fire on.
            ->where('activeCareer.position_turn', 14)
            ->where('activeCareer.energy', 72)
            // Unity Cup's one widget beyond the baseline three is `team_rank`, and the rank now has
            // its own row with a real owner (`teamRank()` reads `latestTeamRank()`), so the resource
            // slot defers to it rather than rendering a second, permanently-absent Team Rank cell.
            ->where('activeCareer.resource', null)
            ->where('activeCareer.team_rank.value', null)
            ->where('activeCareer.team_rank.value_hint', 'No logged turn has reported a team rank yet.')
            ->where('activeCareer.resume_url', route('runs.cockpit', $run)));
});

it('hands over both turn readings when a snapshot stands ahead of its recorded log', function (): void {
    // The HFW's labelled defect (index.html:102-107): a snapshot holds one entry but stands at the
    // position it was imported at, so the page prints the count and the cockpit's turn side by side.
    $run = TrainingRun::factory()->create([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'mode' => RunMode::Snapshot,
        'career_position' => CareerPosition::fromTurnIndex(67),
        'career_position_source' => 'imported',
    ]);

    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 67]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareer.turn', 1)
            ->where('activeCareer.position_turn', 67));
});

it('reads the reported team rank onto the active career card', function (): void {
    $run = runWithTurns(['scenario' => 'unity_cup', 'status' => RunStatus::Active], turns: 4, energy: 60);

    TurnEvent::create([
        'training_run_id' => $run->id,
        'turn' => 4,
        'event_type' => TurnEventType::Scenario,
        'source_name' => 'Unity Training',
        'deltas' => ['rank' => 'S'],
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareer.team_rank.value', 'S')
            ->where('activeCareer.resource', null));
});

it('names the team rank absence for a scenario that composes no ladder', function (): void {
    runWithTurns(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 2, energy: 60);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareer.team_rank.value', null)
            ->where('activeCareer.team_rank.value_hint', 'The run\'s scenario composes no team rank ladder, so there is no rank to show.'));
});

it('reads the primary resource from the scenario config rather than from a scenario name', function (): void {
    // Two scenarios, two different resources, one code path. A Trackblazer run resolves `grade_points`
    // and a Unity Cup run resolves `team_rank`, both by subtracting the baseline's widget list.
    $trackblazer = runWithTurns(['scenario' => 'trackblazer', 'status' => RunStatus::Active], turns: 1, energy: 80);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareer.run_id', $trackblazer->id)
            ->where('activeCareer.resource.label', 'Result Points'));

    // A scenario that composes no widget beyond the baseline three names no resource at all, rather
    // than defaulting to one of the three every scenario has.
    TrainingRun::query()->update(['status' => RunStatus::Retired]);

    runWithTurns(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 1, energy: 80);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('activeCareer.resource', null));
});

it('prints the imported position a snapshot stands at, not the count of turns it logged', function (): void {
    /*
     * A snapshot run: its Trainer named Senior Early October when it was created, and one turn has
     * been recorded since. The resume card used to print the position derived from the recorded count
     * (`Junior Year · Early January` for one logged turn) while the Cockpit for the same run read
     * `Senior Year · Early October`, so the landing screen and the screen it resumes disagreed about
     * where the career was. Both read `TrainingRun::decisionTurn()` now.
     *
     * The two facts stay separate on the card: `turn` is the recorded count the strip counts, and
     * `position_turn` is the turn the run stands at. Neither is folded into the other.
     */
    $run = runWithTurns([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'career_position' => CareerPosition::fromTurnIndex(67),
        'career_position_source' => 'snapshot',
        'umamusume_id' => Umamusume::factory()->state(['name' => 'Rice Shower', 'name_ja' => 'ライスシャワー']),
    ], turns: 1, energy: 61);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareer.run_id', $run->id)
            // Where the run stands: the imported position, in the Cockpit's own words.
            ->where('activeCareer.position_label', 'Senior Year · Early October')
            ->where('activeCareer.position_turn', 67)
            ->where('activeCareer.cockpit_label', 'Senior Year · Turn 19')
            // What this run logged, which is a different quantity.
            ->where('activeCareer.turn', 1));
});

it('prints the career position on the turn tile and keeps the logged count separate', function (): void {
    $run = TrainingRun::factory()->create([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'mode' => RunMode::Snapshot,
        'career_position' => CareerPosition::fromTurnIndex(67),
        'career_position_source' => 'imported',
    ]);

    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 67]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareer.career_turn', 67)
            ->where('activeCareer.turn', 1)
            ->where('activeCareer.position_turn', 67));
});

it('keeps a band-only Energy reading visible instead of reporting an absence', function (): void {
    $run = runWithTurns([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'career_position' => CareerPosition::fromTurnIndex(67),
        'career_position_source' => 'imported',
    ], turns: 1);

    TurnEntry::query()->where('training_run_id', $run->id)->update([
        'energy' => null,
        'energy_state' => EnergyState::Band,
        'energy_band' => 'low',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareer.energy', null)
            ->where('activeCareer.energy_reading.kind', 'band')
            ->where('activeCareer.energy_reading.text', 'Low band'));
});

it('claims no position and no energy for an active career that has logged no turn', function (): void {
    $run = TrainingRun::factory()->create(['scenario' => 'trackblazer', 'status' => RunStatus::Active]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareer.run_id', $run->id)
            ->where('activeCareer.turn', 0)
            // A run with nothing logged has no position to claim and no Energy anyone recorded; both
            // are null, never a zero and never Early January (D-220).
            ->where('activeCareer.position_label', null)
            ->where('activeCareer.energy', null)
            ->where('activeCareer.resource.value', null));
});

it('resumes only an Active run and names the absence when the only runs are finished', function (): void {
    TrainingRun::factory()->create(['status' => RunStatus::Completed]);
    TrainingRun::factory()->create(['status' => RunStatus::Retired]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('activeCareer', null));
});

it('lists the newest Veterans, capped, and counts the whole library', function (): void {
    foreach (range(1, 5) as $index) {
        $run = TrainingRun::factory()->create([
            'status' => RunStatus::Completed,
            'scenario' => 'trackblazer',
            'umamusume_id' => Umamusume::factory()->state(['name' => "Veteran {$index}"]),
        ]);

        Veteran::factory()->create(['training_run_id' => $run->id]);
    }

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('recentVeterans.rows', 3)
            ->where('recentVeterans.total', 5)
            // Newest first, which is `ListVeterans`' own order.
            ->where('recentVeterans.rows.0.trainee', 'Veteran 5')
            ->where('recentVeterans.rows.0.scenario_label', 'Trackblazer')
            ->has('recentVeterans.rows.0.run_url')
            ->where('recentVeterans.rows.2.trainee', 'Veteran 3'));
});

it('shares the app props every page reads, with the ruleset as a named absence', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('app.name', config('app.name'))
            ->where('app.version', '3.0.0')
            // No source defines a Global ruleset version (design-2.0 §48), so the page prints N/A
            // with a reason rather than a version it does not hold.
            ->where('app.ruleset', null));
});

it('counts the active careers so a second one can be named, with the list link', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('activeCareerCount', 0)
            ->where('careersUrl', route('runs.index')));

    TrainingRun::factory()->create(['status' => RunStatus::Active]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('activeCareerCount', 1));

    TrainingRun::factory()->create(['status' => RunStatus::Active]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('activeCareerCount', 2));
});

it('keeps the sourced catalogue count distinct from the operational trainee count', function (): void {
    // DM-2: the KPI prints the catalogue figure, and the difference against this database is a fact
    // the payload carries rather than a number the page guesses. The join rule is the dataset's own
    // (`assets/data/README.md`): a trainee is catalogued when the pipeline stamped a source reference.
    Umamusume::factory()->create(['name' => 'Sourced One', 'external_ref' => 'game-tora-1']);
    Umamusume::factory()->create(['name' => 'Fixture One']);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('counts.catalogueTrainees', 1)
            ->where('counts.trainees', 2)
            // The stale flag is the tile's risk border, so it travels as a bool rather than being
            // read back out of the displayed state word.
            ->where('dataStatus.stale', false));
});

/*
 * C6, the first-run checklist's three stored facts. The suite's migrated-but-unseeded database is
 * the fresh install, so the first read pins all three as undone. Each step's completion is a
 * stored existence, asserted one step at a time: a sourced catalogue row completes step 1, any run
 * at all completes step 2 (a Finished run still means a Trainer started), and one `turn_entries`
 * row - not a `turns` row, which holds no Trainer-written fact (ADR-0003) - completes step 3. The
 * training door follows the active run, and is null while no run exists.
 */
it('derives the first-run checklist from stored existence, one step at a time (C6)', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('firstRun.fetch_done', false)
            ->where('firstRun.career_exists', false)
            ->where('firstRun.turn_recorded', false)
            ->where('firstRun.training_url', null));

    // Step 1: one sourced trainee alone is not a loaded catalogue (the UX-23 composition), so the
    // fetch step completes only when all three catalogues carry a row.
    Umamusume::factory()->create(['name' => 'Sourced One', 'external_ref' => 'game-tora-1']);
    Skill::factory()->create(['name' => 'Fixture Skill']);
    SupportCard::factory()->create(['char_name' => 'Fixture Card']);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('firstRun.fetch_done', true)
            ->where('firstRun.career_exists', false));

    // Step 2: a run exists, so the career step is done and the training door follows that run.
    $run = TrainingRun::factory()->create(['scenario' => 'ura_finale', 'status' => RunStatus::Active]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('firstRun.career_exists', true)
            ->where('firstRun.turn_recorded', false)
            ->where('firstRun.training_url', route('runs.training', $run)));

    // Step 3: one turn entry row completes the checklist, and the entry is the record, not the
    // turn (`ADR-0003`): the row the Trainer wrote is the one the existence read counts.
    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('firstRun.turn_recorded', true));
});

/*
 * AUD-20261128-002-F02: the "Why four destinations" summary measured 279.48x16 CSS px.
 *
 * 16px was the typographic line-height of `text-xs` with nothing added, so the hit area was the
 * glyph box rather than a target a pointer can land on. `DESIGN.md`'s 44px intent is the house
 * requirement; the audit recorded it as Nielsen 1 rather than a WCAG failure, precisely because
 * target size needs spacing analysis the audit did not do.
 *
 * Asserted at source as a FLOOR, not a measurement: a Pest case can see that the utility is on the
 * summary, not what the browser computes from it. The measured acceptance is the 44px sweep in
 * `tests/browser`, and under gate #294 it has not run against this candidate. So this case catches a
 * regression that removes the floor, which is the failure mode that produced F02; it does not certify
 * the rendered height, and it is not offered as if it did.
 */
/*
 * KI-25: a scroll container that clips must be focusable.
 *
 * `TurnLogScrollRegionTest` recorded this convention and was retired with owner ruling R-2 when its
 * two instances were deleted. Its own closing note says the convention "is unchanged and still applies
 * to any region that clips", and that `legacy.spec.ts` and `database.spec.ts` assert it — both browser
 * specs, both gate-blocked. So a live, 36-site convention has had no running evaluator.
 *
 * This card is the case that made me look. Four columns inside a `2.1fr` grid track clip well above
 * 320px, and the wrapper carried `overflow-x-auto` with no tab stop: a keyboard user could not reach
 * the columns that scrolled away. Fixed here, and held so it cannot come back.
 *
 * The assertion is deliberately narrow — it names this region rather than attempting a repo-wide
 * census. A census over `overflow-x-auto` produces false positives that are expensive to triage: the
 * combobox listboxes scroll but are operated through their input, and the layout rail scrolls but is
 * reached by its own nav. Reporting those as defects would be reporting my grep again.
 */
it('keeps the recent-veterans table in a named, focusable scroll region', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Dashboard.vue'));

    // The region exists, is named, and is reachable by keyboard.
    expect($source)->toMatch(
        '/<div\s+v-if="props\.recentVeterans\.rows\.length"\s+class="min-w-0 overflow-x-auto scroll-p-2"\s+role="region"\s+tabindex="0"\s+aria-label="Recent veterans, scrollable"/s',
    );

    // And the bare wrapper it replaced must not return.
    expect($source)->not->toContain('<div v-if="props.recentVeterans.rows.length" class="overflow-x-auto">');
});

it('gives the four-destinations disclosure summary a target-size floor', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Dashboard.vue'));

    // The summary carries a minimum height and keeps the native disclosure element. `min-h-11` is
    // 2.75rem = 44px at the default root size, which is DESIGN.md's stated intent.
    expect($source)->toMatch('/<summary[^>]*\bmin-h-11\b[^>]*>\s*Why four destinations/s');

    // Native disclosure, not a click-handled div: the audit accepted only on "preserve native
    // disclosure and focus", so a rewrite to a div would satisfy a height check and break the finding.
    expect($source)->toMatch('/<details\b[^>]*>\s*<summary\b/s');
});

it('names the recent-veterans door as a career and disambiguates duplicate labels (D14)', function (): void {
    $trainee = Umamusume::factory()->create(['name' => 'Twin Star']);
    $first = TrainingRun::factory()->create([
        'status' => RunStatus::Completed,
        'scenario' => 'trackblazer',
        'umamusume_id' => $trainee->id,
        'created_at' => '2026-12-01 10:00:00',
    ]);
    $second = TrainingRun::factory()->create([
        'status' => RunStatus::Completed,
        'scenario' => 'trackblazer',
        'umamusume_id' => $trainee->id,
        'created_at' => '2026-12-01 10:00:00',
    ]);
    Veteran::factory()->create(['training_run_id' => $first->id]);
    Veteran::factory()->create(['training_run_id' => $second->id]);

    $rows = $this->get('/')->assertOk()->inertiaProps('recentVeterans.rows');

    $labels = array_column($rows, 'label');
    expect($labels[0])->not->toBe($labels[1])
        ->and($labels[0])->toContain('#'.$rows[0]['run_id'])
        ->and($rows[0]['run_url'])->toBe(route('runs.cockpit', $first->id === $rows[0]['run_id'] ? $first : $second));

    // The row link names the career destination, not the Veteran library record.
    $source = (string) file_get_contents(base_path('resources/js/pages/Dashboard.vue'));
    expect($source)->toContain('Open career<span class="sr-only"> {{ veteran.label }}</span>')
        ->and($source)->not->toContain('<span class="sr-only">Open the veteran</span>');
});
