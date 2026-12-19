<?php

declare(strict_types=1);

use App\Enums\RaceEntryStatus;
use App\Enums\RunMode;
use App\Enums\RunStatus;
use App\Models\RaceCatalogSlot;
use App\Models\RaceEntry;
use App\Models\ScenarioSlot;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\TurnEvent;
use App\Models\Umamusume;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * SCREEN-011, the Race Decision (plan §8 D10). The props are asserted here; the rendered copy, the
 * drawer's keyboard behaviour, the 44px sweep and the axe scan live in
 * `tests/browser/career-race-decision.spec.ts` (plan §2 convention 2).
 *
 * The load-bearing cases are the absences. Four of the brief's ten race fields have no column behind
 * them, and the readiness band the correction row asks for is held on ADR-0016, so the tests below
 * pin that each one arrives as `N/A` with the reason attached rather than as a default — and that no
 * percentage exists anywhere in the slice.
 */

/**
 * A run with `$turns` logged turns, so `nextTurnToPlay()` lands on the turn after the last one.
 *
 * The career grid is 24 turns a year, two a month: turn 13 is Junior Year, Early July.
 */
function raceRun(int $turns = 0, ?string $scenario = 'ura_finale'): TrainingRun
{
    $run = TrainingRun::factory()->create([
        'scenario' => $scenario,
        'status' => RunStatus::Active,
        'umamusume_id' => Umamusume::factory()->state(['name' => 'Rice Shower', 'name_ja' => 'ライスシャワー']),
    ]);

    for ($turn = 1; $turn <= $turns; $turn++) {
        TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => $turn]);
    }

    return $run;
}

/**
 * One row of the shared career catalogue.
 *
 * `scenario_key` null means every scenario, which is what the seeded catalogue does for all but the
 * four scenario finals. `$state` is written on the left of the union so a caller's value wins: the
 * other order silently ignores every override, and the unique grain on
 * (scenario_key, year, month, half, title) then refuses the second row.
 */
function raceSlot(array $state = []): RaceCatalogSlot
{
    return RaceCatalogSlot::factory()->create($state + [
        'scenario_key' => null,
        'year' => RaceCatalogSlot::YEAR_JUNIOR,
        'month' => 7,
        'half' => 'Early',
        'turn' => 13,
        'title' => 'Chukyo Junior Stakes',
        'tier' => 'OP',
        'distance' => 1200,
        'distance_band' => 'Sprint',
        'surface' => 'Turf',
        'fans_gain_curve' => 12,
        'sort_order' => 1,
    ]);
}

it('renders the races at the turn being decided, with every brief field present or named absent', function (): void {
    $run = raceRun(turns: 12);
    raceSlot(['title' => 'Chukyo Junior Stakes', 'sort_order' => 1]);
    raceSlot(['title' => 'Hakodate Junior Stakes', 'tier' => null, 'distance_band' => null, 'surface' => null, 'sort_order' => 2]);

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/RaceDecision')
            ->where('run.id', $run->id)
            ->where('run.trainee', 'Rice Shower')
            ->where('run.trainee_ja', 'ライスシャワー')
            ->where('run.scenario_label', 'URA Finale')
            ->where('run.run_url', route('runs.cockpit', $run))
            // Turn 13 on the client's 24-turn grid: Junior Year, Early July.
            ->where('nextTurn.year_label', 'Junior Year')
            ->where('nextTurn.turn', 13)
            ->where('nextTurn.position_label', 'Early July')
            ->has('races', 2)
            ->where('races.0.title', 'Chukyo Junior Stakes')
            ->where('races.1.title', 'Hakodate Junior Stakes')
            ->where('races.0.tier', 'OP')
            // Nothing has been recorded for either slot yet.
            ->where('races.0.status', null)
            ->where('races.0.placement', null)
            ->where('races.0.fans_gain', null)
            ->where('races.0.grade_points', null)
            // The empty-state sentence is null when there is a race to decide about.
            ->where('empty', null)
            // The one write reuses the existing route; no second race-write route exists.
            ->where('entry.action', route('runs.races.store', $run))
            // And the door to the planner, so that screen is not reachable by URL alone.
            ->where('planner_url', route('runs.races.planner', $run)));
});

it('prints the absolute turn beside the within-year position', function (): void {
    // R4-09: a run at turn 67 printed `Turn 20` because the header showed the within-year number
    // derived from `((turnIndex - 1) % 24) + 1` under the absolute `Turn` label.
    $run = raceRun(turns: 67);
    raceSlot();

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // Within-year position on the 24-turn grid: ((68 - 1) % 24) + 1 = 20.
            ->where('nextTurn.turn', 20)
            // Absolute turn: the next turn after 67 logged.
            ->where('nextTurn.turn_index', 68));
});

it('states the fields the corpus holds and names the reason for each one it does not', function (): void {
    $run = raceRun(turns: 12);
    raceSlot();

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('races.0.facts', 15)
            // Present, straight off the catalogue row.
            ->where('races.0.facts.0.key', 'grade')
            ->where('races.0.facts.0.value', 'OP')
            ->where('races.0.facts.0.title', null)
            ->where('races.0.facts.1.key', 'distance')
            ->where('races.0.facts.1.value', '1,200 m')
            ->where('races.0.facts.2.key', 'distance_band')
            ->where('races.0.facts.2.value', 'Sprint')
            // The band carries its own note: the corpus disagrees with itself at 1400 m.
            ->where('races.0.facts.2.title', fn (string $title): bool => str_contains($title, '1400'))
            ->where('races.0.facts.3.key', 'surface')
            ->where('races.0.facts.3.value', 'Turf')
            // Absent, each with the reason it is absent rather than a default or a dash.
            ->where('races.0.facts.9.key', 'running_style')
            ->where('races.0.facts.9.value', null)
            ->where('races.0.facts.9.title', fn (string $title): bool => str_contains($title, 'aptitude'))
            ->where('races.0.facts.10.key', 'fan_gain')
            ->where('races.0.facts.10.value', null)
            ->where('races.0.facts.10.title', fn (string $title): bool => str_contains($title, 'payout curve'))
            ->where('races.0.facts.11.key', 'reward')
            ->where('races.0.facts.11.value', null)
            ->where('races.0.facts.12.key', 'skill_points')
            ->where('races.0.facts.12.value', null)
            ->where('races.0.facts.13.key', 'scenario_reward')
            ->where('races.0.facts.13.value', null)
            ->where('races.0.facts.14.key', 'win_probability')
            ->where('races.0.facts.14.value', null));
});

it('gates a standard race on the run-level maiden lock and clears it on a debut win', function (): void {
    // UMAMUSUME_REFERENCE.md §1.2.6: the maiden lock is a run-level state — "has this run won Debut
    // or any Maiden race?" — applied to every standard race, not a per-race column. A winless run
    // gates its standard races; a first-place debut finish clears the lock for the rest of the run.
    $run = raceRun(turns: 12);
    raceSlot(['title' => 'Chukyo Junior Stakes', 'sort_order' => 1]);

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('races.0.maiden_gated', true));

    $debut = RaceCatalogSlot::factory()->debut()->create();
    RaceEntry::factory()->create([
        'training_run_id' => $run->id,
        'race_catalog_slot_id' => $debut->id,
        'status' => RaceEntryStatus::Completed,
        'placement' => 1,
    ]);

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('races.0.maiden_gated', false));
});

it('clears the maiden lock from the run position when the run carries no Debut record', function (): void {
    // R7-26, owner ruling (4). A run imported mid-career holds no `race_entries` for the turns it never
    // played, so the record-based check can never fire and every standard race stays locked forever.
    // The gate is absolute in the client — "before the Debut Race you cannot take part in any races",
    // and the Debut sits at Junior Late June, turn 12 — so a run whose position is past turn 12 has,
    // by construction, cleared it. The boundary is `> 12`, not `>= 12`: at turn 12 the Debut may not
    // have resolved; by turn 13 it has.
    $run = TrainingRun::factory()->create([
        'scenario' => 'ura_finale',
        'status' => RunStatus::Active,
        'umamusume_id' => Umamusume::factory()->state(['name' => 'Rice Shower', 'name_ja' => 'ライスシャワー']),
        'career_position' => ['year' => 3, 'month' => 10, 'phase' => 'Early', 'turn_index' => 67],
    ]);
    // The slot defaults to Junior turn 13, which is the turn the run's own calendar reads; a run at
    // turn 67 would not be offered a turn-13 race at all, so the gate is asserted on the model and the
    // payload on a run whose position sits on the slot.
    raceSlot(['title' => 'Kyoto Daishoten', 'sort_order' => 1]);

    expect($run->hasClearedMaidenLock())->toBeTrue();

    $mid = TrainingRun::factory()->create([
        'scenario' => 'ura_finale',
        'status' => RunStatus::Active,
        'umamusume_id' => Umamusume::factory()->state(['name' => 'Rice Shower', 'name_ja' => 'ライスシャワー']),
        'career_position' => ['year' => 1, 'month' => 7, 'phase' => 'Early', 'turn_index' => 13],
    ]);
    expect($mid->hasClearedMaidenLock())->toBeTrue();

    $this->get(route('runs.races.decision', $mid->fresh()))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('races.0.maiden_gated', false));

    // The other half: a run still in debut preparation must stay gated, or the lock stops meaning
    // anything. Turn 5 is Junior Early March, months before the Debut.
    $early = TrainingRun::factory()->create([
        'scenario' => 'ura_finale',
        'status' => RunStatus::Active,
        'umamusume_id' => Umamusume::factory()->state(['name' => 'Rice Shower', 'name_ja' => 'ライスシャワー']),
        'career_position' => ['year' => 1, 'month' => 3, 'phase' => 'Early', 'turn_index' => 5],
    ]);

    expect($early->hasClearedMaidenLock())->toBeFalse();
});

it('keeps the maiden lock on a native run past turn 12 that has won nothing', function (): void {
    // The position fallback is for a run _imported_ mid-career, whose unlogged turns were never
    // played; a native run's unlogged turns are simply not played yet, and its position is its own
    // turn log. Reading the fallback off that log cleared the lock for a run with thirteen turns
    // logged and nothing won, which dropped `blocked_reason` from every graded row — the exact
    // symptom `ADR-0031` was written to end.
    $run = raceRun(turns: 13);
    raceSlot(['title' => 'Chukyo Junior Stakes', 'turn' => 14, 'half' => 'Late', 'grade_code' => 100, 'sort_order' => 1]);

    // The premise: thirteen turns logged, position past the Debut's slot, and no race entered at all.
    expect($run->turnEntries()->count())->toBe(13)
        ->and($run->raceEntries()->count())->toBe(0)
        ->and($run->hasClearedMaidenLock())->toBeFalse();

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('races.0.maiden_gated', true)
            ->where('races.0.blocked_reason', fn (mixed $reason): bool => is_string($reason) && $reason !== ''));
});

it('clears the maiden lock on a native run past turn 12 that won its Maiden', function (): void {
    // The other half of the same branch: past turn 12 the record check must still be consulted, so a
    // completed first place at grade 800 or 900 clears the lock however many turns are logged. This
    // is the case the fallback used to answer without reading a single entry.
    $run = raceRun(turns: 13);
    raceSlot(['title' => 'Chukyo Junior Stakes', 'turn' => 14, 'half' => 'Late', 'grade_code' => 100, 'sort_order' => 1]);

    $maiden = RaceCatalogSlot::factory()->create([
        'scenario_key' => null,
        'year' => RaceCatalogSlot::YEAR_JUNIOR,
        'month' => 7,
        'half' => 'Early',
        'turn' => 13,
        'title' => 'Junior Maiden Race',
        'tier' => 'Maiden',
        'grade_code' => 800,
        'is_mandatory' => false,
        'sort_order' => 2,
    ]);

    RaceEntry::factory()->create([
        'training_run_id' => $run->id,
        'race_catalog_slot_id' => $maiden->id,
        'status' => RaceEntryStatus::Completed,
        'placement' => 1,
    ]);

    expect($run->fresh()->hasClearedMaidenLock())->toBeTrue();

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('races.0.maiden_gated', false)
            ->where('races.0.blocked_reason', null));
});

it('still clears the maiden lock from position on a snapshot run that holds no entries', function (): void {
    // The imported case, unchanged: a run entered mid-career carries no entry for any turn it never
    // played, so a record-only check would lock every standard race for the life of the run. The
    // fallback is keyed on a _named_ position rather than on `mode`, because the URA import writes
    // `career_position` while the run's mode stays the create form's `new_career` default.
    $run = TrainingRun::factory()->create([
        'scenario' => 'ura_finale',
        'status' => RunStatus::Active,
        'mode' => RunMode::Snapshot,
        'umamusume_id' => Umamusume::factory()->state(['name' => 'Rice Shower', 'name_ja' => 'ライスシャワー']),
        'career_position' => ['year' => 2, 'month' => 7, 'phase' => 'Early', 'turn_index' => 37],
        'career_position_source' => 'imported',
    ]);

    // A Junior turn-13 row, which this run has long passed, so the gate is asserted on the model.
    raceSlot(['title' => 'Kyoto Daishoten', 'sort_order' => 1]);

    expect($run->raceEntries()->count())->toBe(0)
        ->and($run->hasClearedMaidenLock())->toBeTrue();
});

it('refuses to state a readiness or a win figure, and names the ADR-0016 blocker', function (): void {
    $run = raceRun(turns: 12);
    raceSlot();

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('readiness.label', 'N/A')
            ->where('readiness.title', fn (string $title): bool => str_contains($title, 'Held. Race prediction is blocked')
                && str_contains($title, 'No readiness band is computed'))
            // The brief's three thresholds are percentages and the risk indicator is a percentage
            // reading; neither ships. The whole slice carries no percent sign.
            ->where('readiness.title', fn (string $title): bool => ! str_contains($title, '%')));
});

it('lists the mandatory races as career obligations, marked as mandatory and never as goals', function (): void {
    $run = raceRun(turns: 12);
    raceSlot(['title' => 'Junior Make Debut', 'turn' => 11, 'month' => 6, 'is_mandatory' => true, 'sort_order' => 0]);
    raceSlot(['title' => 'Junior Maiden Race', 'turn' => 12, 'month' => 6, 'half' => 'Late', 'is_mandatory' => false, 'sort_order' => 1]);
    raceSlot(['title' => 'URA Finale', 'turn' => 24, 'month' => 12, 'half' => 'Late', 'is_mandatory' => true, 'year' => RaceCatalogSlot::YEAR_CLASSIC, 'sort_order' => 2]);

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // Two of the three rows are mandatory; the maiden race is not one.
            ->has('deadlines', 2)
            ->where('deadlines.0.title', 'Junior Make Debut')
            ->where('deadlines.0.year_label', 'Junior')
            ->where('deadlines.0.turn', 11)
            ->where('deadlines.0.state', 'Not recorded yet')
            // The first obligation the run has not cleared is the one in front of it, and only it.
            ->where('deadlines.0.is_next', true)
            ->where('deadlines.0.reached', true)
            ->where('deadlines.1.title', 'URA Finale')
            ->where('deadlines.1.is_next', false)
            // Turn 24 of Classic has not been reached from turn 13 of Junior.
            ->where('deadlines.1.reached', false));
});

it('reports a cleared obligation as cleared and moves the marker to the next one', function (): void {
    $run = raceRun(turns: 12);
    $debut = raceSlot(['title' => 'Junior Make Debut', 'turn' => 11, 'month' => 6, 'is_mandatory' => true, 'sort_order' => 0]);
    raceSlot(['title' => 'URA Finale', 'turn' => 24, 'month' => 12, 'half' => 'Late', 'is_mandatory' => true, 'year' => RaceCatalogSlot::YEAR_CLASSIC, 'sort_order' => 1]);

    RaceEntry::factory()->create([
        'training_run_id' => $run->id,
        'race_catalog_slot_id' => $debut->id,
        'status' => RaceEntryStatus::Completed,
        'placement' => 1,
    ]);

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('deadlines.0.state', 'Cleared')
            ->where('deadlines.0.is_next', false)
            ->where('deadlines.1.is_next', true));
});

it('carries what the Trainer already recorded for a slot it is offering again', function (): void {
    $run = raceRun(turns: 12);
    $slot = raceSlot();

    RaceEntry::factory()->create([
        'training_run_id' => $run->id,
        'race_catalog_slot_id' => $slot->id,
        'status' => RaceEntryStatus::Entered,
        'placement' => 2,
        'fans_gain' => 1500,
    ]);

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('races.0.status', 'Entered')
            ->where('races.0.placement', '2nd')
            ->where('races.0.fans_gain', 1500));
});

it('names why there is no decision to make, in each of the three ways there is none', function (): void {
    // A run that names no scenario has no calendar at all.
    $bare = raceRun(turns: 12, scenario: null);
    raceSlot();

    $this->get(route('runs.races.decision', $bare))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('run.scenario_label', 'No scenario set')
            ->where('races', [])
            ->where('deadlines', [])
            ->where('empty', fn (string $empty): bool => str_contains($empty, 'names no scenario')));

    // A run with nothing logged has no turn to decide about.
    $fresh = raceRun(turns: 0);

    $this->get(route('runs.races.decision', $fresh))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('nextTurn', null)
            ->where('races', [])
            ->where('empty', fn (string $empty): bool => str_contains($empty, 'No turn has been logged')));

    // A turn the calendar carries no race on.
    $quiet = raceRun(turns: 2);

    $this->get(route('runs.races.decision', $quiet))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('nextTurn.turn', 3)
            ->where('races', [])
            ->where('empty', fn (string $empty): bool => str_contains($empty, 'No race on this scenario')));
});

/**
 * The rendered-copy part of a single-file component: the whole file with its `<script>` and
 * `<style>` blocks removed. A percent sign in script arithmetic (a modulo for the ordinal suffix,
 * for example) is not rendered copy and must not trip the percent guard; a percent sign in the
 * template or any static copy is what the guard is for. This mirrors the controller-source carve-out
 * the test's own comment already records: the guard is about what a Trainer can read, not about the
 * character appearing in an arithmetic expression.
 */
function renderedPercentSurface(string $source): string
{
    $withoutScripts = preg_replace('/<script\b[^>]*>.*?<\/script>/s', '', $source) ?? $source;

    return preg_replace('/<style\b[^>]*>.*?<\/style>/s', '', $withoutScripts) ?? $withoutScripts;
}

it('renders no win figure and no percentage anywhere in the slice', function (): void {
    // A percentage is the shape a win estimate takes, and the brief's three risk thresholds
    // (`< 10` / `10-30` / `> 30`) are percentages too. Neither is built (ADR-0016), so the rendered
    // surface carries no percent sign at all.
    $surfaces = [
        resource_path('js/pages/Career/RaceDecision.vue'),
        resource_path('js/components/career/RaceCard.vue'),
    ];

    foreach ($surfaces as $file) {
        $source = (string) file_get_contents($file);
        $rendered = renderedPercentSurface($source);

        // A floor on the scan: the template text survives the script/style strip, so an empty
        // result cannot pass as "no percentage".
        expect(trim($rendered), $file)->not->toBe('');

        expect($rendered, $file)->not->toContain('%');
    }

    // The guard still detects a percent sign in rendered copy: a template carrying one is caught by
    // the same function the loop uses (negative control for the script/style strip above).
    expect(renderedPercentSurface('<template><p>Win chance 42%</p></template>'))->toContain('%');

    // And the props carry none. The controller's own source is not grepped for the character: it
    // holds a modulo in the month arithmetic and a docblock quoting the brief's thresholds, so a
    // file-level check there would fail on arithmetic and citation rather than on copy. What matters
    // is that nothing reaching the page can print one.
    $run = raceRun(turns: 12);
    raceSlot();

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('readiness.label', 'N/A')
            ->where('readiness.title', fn (string $title): bool => ! str_contains($title, '%'))
            ->where('races.0.facts', fn ($facts): bool => collect($facts)->every(
                static fn (array $fact): bool => ! str_contains((string) $fact['value'], '%')
                    && ! str_contains((string) $fact['title'], '%'),
            )));
});

/*
 * F2, plan §9.6 ruling 3: manual free-race entry lands on the Race Decision. These port the three
 * write behaviours the legacy run screen owned, against `runs.races.store` with `entry_mode=manual`.
 * The form now posts from the decision screen, so each submission carries that referer and returns
 * to it.
 */

it('leaves the turn link null on a manual race the Trainer does not tie to a turn', function (): void {
    $run = raceRun(turns: 12);

    $this->from(route('runs.races.decision', $run))
        ->post(route('runs.races.store', $run), [
            'entry_mode' => 'manual',
            'title' => 'Autumn Practice Stakes',
            'month' => 9,
            'half' => 'Late',
            'status' => RaceEntryStatus::Completed->value,
        ])
        ->assertRedirect(route('runs.races.decision', $run));

    // KI-17: the link is nullable on purpose, so an entry the Trainer does not tie to a turn is a
    // complete row rather than a refused one.
    expect(RaceEntry::where('training_run_id', $run->id)->sole()->turn_entry_id)->toBeNull();
});

it('links a manual race to the turn the Trainer names', function (): void {
    $run = raceRun(turns: 12);
    $turn = TurnEntry::where('training_run_id', $run->id)->where('turn', 3)->sole();

    $this->from(route('runs.races.decision', $run))
        ->post(route('runs.races.store', $run), [
            'entry_mode' => 'manual',
            'title' => 'Autumn Practice Stakes',
            'month' => 9,
            'half' => 'Late',
            'turn_entry_id' => $turn->id,
            'status' => RaceEntryStatus::Completed->value,
        ])
        ->assertRedirect(route('runs.races.decision', $run));

    $entry = RaceEntry::where('training_run_id', $run->id)->sole();

    expect($entry->turn_entry_id)->toBe($turn->id)
        ->and($entry->turnEntry)->not->toBeNull()
        ->and($entry->turnEntry->turn)->toBe(3);
});

it('rejects a turn logged on a different run and writes no row', function (): void {
    $run = raceRun(turns: 12);
    $otherRun = raceRun(turns: 2);
    $foreignTurn = TurnEntry::where('training_run_id', $otherRun->id)->where('turn', 1)->sole();

    $this->from(route('runs.races.decision', $run))
        ->post(route('runs.races.store', $run), [
            'entry_mode' => 'manual',
            'title' => 'Autumn Practice Stakes',
            'month' => 9,
            'half' => 'Late',
            'turn_entry_id' => $foreignTurn->id,
            'status' => RaceEntryStatus::Completed->value,
        ])
        ->assertRedirect(route('runs.races.decision', $run))
        ->assertSessionHasErrors('turn_entry_id');

    // The manual arm writes a slot and an entry together; a refused turn leaves neither.
    expect(RaceEntry::where('training_run_id', $run->id)->count())->toBe(0)
        ->and(ScenarioSlot::where('kind', 'free_race')->count())->toBe(0);
});

it('refuses circles on a manual free race, which is not a team race', function (): void {
    $run = raceRun(turns: 12);

    $this->from(route('runs.races.decision', $run))
        ->post(route('runs.races.store', $run), [
            'entry_mode' => 'manual',
            'title' => 'Autumn Practice Stakes',
            'month' => 9,
            'half' => 'Late',
            'circles' => 2,
            'status' => RaceEntryStatus::Completed->value,
        ])
        ->assertRedirect(route('runs.races.decision', $run))
        ->assertSessionHasErrors('circles');

    expect(RaceEntry::where('training_run_id', $run->id)->count())->toBe(0);
});

it('writes a free_race slot and its race entry for a manual race', function (): void {
    $run = raceRun(turns: 12);

    $this->from(route('runs.races.decision', $run))
        ->post(route('runs.races.store', $run), [
            'entry_mode' => 'manual',
            'title' => 'Autumn Practice Stakes',
            'month' => 9,
            'half' => 'Late',
            'tier' => 'OP',
            'status' => RaceEntryStatus::Completed->value,
        ])
        ->assertRedirect(route('runs.races.decision', $run));

    $slot = ScenarioSlot::where('scenario_key', 'ura_finale')->where('kind', 'free_race')->sole();

    expect($slot->title)->toBe('Autumn Practice Stakes')
        ->and($slot->slot_label)->toBe('Autumn Practice Stakes')
        ->and($slot->month)->toBe(9)
        ->and($slot->half)->toBe('Late')
        ->and($slot->tier)->toBe('OP')
        ->and($slot->is_manual)->toBeTrue();

    $entry = RaceEntry::where('training_run_id', $run->id)->sole();

    expect($entry->scenario_slot_id)->toBe($slot->id)
        ->and($entry->scenarioSlot->kind)->toBe('free_race');

    // The slot the write just made reads back on the manual arm of the Race Decision.
    $this->get(route('runs.races.decision', ['run' => $run, 'entry_mode' => 'manual']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('entry_mode', 'manual')
            ->where('manual_slots', [['id' => $slot->id, 'title' => 'Autumn Practice Stakes']]));
});

/*
 * R67/R71, ported from the retired `RaceEntryDisclosureTest`: the two-path race form is
 * server-driven disclosure, exactly as guided-step does it. Which half is open is server state,
 * resolved into `entry_mode` (the query wins over the 'calendar' default), so the reachable branch
 * is asserted from the page payload rather than from a template's inert markup. The switch is a
 * navigation, so the mode arrives as the query parameter a Trainer's click sends.
 */

it('renders the calendar branch reachable, with the hand-entered races out of the branch', function (): void {
    $run = raceRun(turns: 12);
    raceSlot(['title' => 'Japanese Oaks']);
    ScenarioSlot::factory()->create([
        'scenario_key' => 'ura_finale',
        'kind' => 'free_race',
        'title' => 'Autumn Practice Stakes',
        'slot_label' => 'Autumn Practice Stakes',
        'month' => 9,
        'half' => 'Late',
        'is_manual' => true,
    ]);

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/RaceDecision')
            // The branch the page resolved, not a literal a template could leave inert.
            ->where('entry_mode', 'calendar')
            // The calendar branch names the catalogue race at the turn being decided...
            ->has('races', 1)
            ->where('races.0.title', 'Japanese Oaks')
            // ...and a race the Trainer typed earlier keeps its own list, out of this branch.
            ->has('manual_slots', 1)
            ->where('manual_slots.0.title', 'Autumn Practice Stakes'));
});

it('renders the manual branch reachable when the disclosure switches the mode', function (): void {
    $run = raceRun(turns: 12);

    $this->get(route('runs.races.decision', ['run' => $run, 'entry_mode' => 'manual']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/RaceDecision')
            ->where('entry_mode', 'manual'));
});

it('rejects a failed manual entry and stores nothing', function (): void {
    $run = raceRun(turns: 12);

    $this->from(route('runs.races.decision', $run))
        ->post(route('runs.races.store', $run), [
            'entry_mode' => 'manual',
            'title' => 'Midsummer Practice Race',
            'month' => 13,
            'half' => 'Early',
            'status' => RaceEntryStatus::Completed->value,
        ])
        ->assertRedirect(route('runs.races.decision', $run))
        ->assertSessionHasErrors('month');

    expect(RaceEntry::where('training_run_id', $run->id)->count())->toBe(0)
        ->and(ScenarioSlot::where('kind', 'free_race')->count())->toBe(0);
});

it('writes a free race through the rendered manual form, not a direct post', function (): void {
    $run = raceRun(turns: 12);

    $page = $this->get(route('runs.races.decision', ['run' => $run, 'entry_mode' => 'manual']))->assertOk();

    $page->assertInertia(fn (Assert $assert) => $assert
        ->component('Career/RaceDecision')
        ->where('entry_mode', 'manual')
        // The action the form itself posts to, read out of the page payload rather than assumed.
        ->where('entry.action', route('runs.races.store', $run)));

    $this->from(route('runs.races.decision', $run))
        ->post($page->inertiaProps('entry.action'), [
            // The mode the page served, not a literal a template could leave inert.
            'entry_mode' => $page->inertiaProps('entry_mode'),
            'title' => 'Autumn Practice Stakes',
            'month' => 9,
            'half' => 'Late',
            'status' => RaceEntryStatus::Completed->value,
            'placement' => 3,
        ])
        ->assertRedirect(route('runs.races.decision', $run));

    $slot = ScenarioSlot::where('kind', 'free_race')->where('title', 'Autumn Practice Stakes')->first();

    expect($slot)->not->toBeNull()
        ->and($slot->is_manual)->toBeTrue()
        ->and($slot->month)->toBe(9)
        ->and($slot->half)->toBe('Late')
        ->and($slot->tier)->toBeNull();

    // The row the form just wrote is readable back out of the manual arm's own list.
    $this->get(route('runs.races.decision', ['run' => $run, 'entry_mode' => 'manual']))
        ->assertOk()
        ->assertInertia(fn (Assert $assert) => $assert
            ->where('manual_slots', [['id' => $slot->id, 'title' => 'Autumn Practice Stakes']]));
});

it('derives the off-calendar form defaults from the run position, not the turn being decided', function (): void {
    // R7-28. The walk opened a run standing at Senior Year, Early October (turn 67: year 3, month 10,
    // an odd turn index in a month is its Early half) and the free-race form prefilled month 10 /
    // half Late, which contradicted the position the screen states two regions above the form. The
    // defaults were read from the turn *being decided* (68, Late October) rather than from the run's
    // own position, so the form described a half the career had not reached. They come off the run's
    // position now: month from its month, half from its phase.
    $run = raceRun(turns: 67);
    raceSlot();

    $this->get(route('runs.races.decision', ['run' => $run, 'entry_mode' => 'manual']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('manual_defaults.month', '10')
            ->where('manual_defaults.half', 'Early'));
});

it('defaults the off-calendar form status to Entered, because the form records a race', function (): void {
    // R7-58 / R7-28's other facet: `NotOffered` is the calendar's word for a race the run declined or
    // was never shown. A Trainer opening "Race not on the calendar" is recording a race they ran, so
    // the selected outcome is `Entered`; `NotOffered` stays in the list for the case where they are
    // recording a decision not to take it. The default travels in the defaults payload rather than
    // by reordering `RaceEntryStatus::cases()`, which the calendar's own state select reads.
    $run = raceRun(turns: 12);
    raceSlot();

    $this->get(route('runs.races.decision', ['run' => $run, 'entry_mode' => 'manual']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('manual_defaults.status', 'Entered'));
});

it('carries the recorded consecutive-race reading, nullable, with its turn and source (N3.7)', function (): void {
    // The Race Decision screen had no fatigue reading: the chain the Trainer entered on a turn
    // event lived only in the Cockpit's Trackblazer panel. The section here reads the same owner
    // (latestFatigue()) so two screens cannot disagree, and prints the turn the reading came from.
    $run = raceRun(turns: 12);

    TurnEvent::factory()->create([
        'training_run_id' => $run->id,
        'turn' => 10,
        'deltas' => ['consecutive_races' => 3],
    ]);
    // An older reading must not shadow the newest one.
    TurnEvent::factory()->create([
        'training_run_id' => $run->id,
        'turn' => 7,
        'deltas' => ['consecutive_races' => 2],
    ]);

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $page->component('Career/RaceDecision');

            $fatigue = $page->toArray()['props']['raceFatigue'];

            expect($fatigue['chain'])->toBe(3)
                ->and($fatigue['turn'])->toBe(10)
                ->and($fatigue['source'])->toContain('recorded on turn 10')
                ->and($fatigue['source'])->toContain('Nothing derives it');
        });
});

it('leaves the recorded consecutive-race reading null when no turn ever carried one (N3.7)', function (): void {
    // D-270's line: a run whose turns never carried the payload has no chain. The absence is
    // printed as the refusal sentence, never as a count derived from rest turns.
    $run = raceRun(turns: 5);

    $this->get(route('runs.races.decision', $run))
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $page->component('Career/RaceDecision');

            $fatigue = $page->toArray()['props']['raceFatigue'];

            expect($fatigue['chain'])->toBeNull()
                ->and($fatigue['turn'])->toBeNull()
                ->and($fatigue['source'])->toContain('records on a turn event')
                ->and($fatigue['source'])->toContain('Nothing derives it');
        });
});

it('prints the recorded chain on the page instead of a fixed "not recorded" (N3.7 consumer half)', function (): void {
    // TECH-014's gap, closed: the two cases above pin the *producer*, so a page that ignored the prop
    // stayed green. The cell under "Consecutive races" printed a hardcoded "not recorded" while the
    // server was already shipping the reading, which is how the defect survived its own tests.
    //
    // This is a source-level guard for the consumer half, not a rendered claim: gate #294 is closed,
    // so nothing here asserts what a browser paints. It fails if the page stops reading the prop, or
    // if the fixed string comes back.
    $source = (string) file_get_contents(base_path('resources/js/pages/Career/RaceDecision.vue'));

    expect($source)->toContain('raceFatigue: { chain: number | null; turn: number | null; source: string }')
        ->and($source)->toContain('props.raceFatigue.chain')
        ->and($source)->toContain('props.raceFatigue.source')
        // The absence still travels with its reason, through the shared marker rather than a bare word.
        ->and($source)->toContain(':reason="props.raceFatigue.source"')
        // The hardcoded cell the prop was shadowed by. `>not recorded<` is the span's own text; the
        // page's other "not recorded" strings ("Surface not recorded") are prose and stay.
        ->and($source)->not->toContain('>not recorded</span>');
});

it('offers the training alternative as a plain link and names it in the heading (D17)', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Career/RaceDecision.vue'));

    // D17: the heading names training instead; the alternative is an anchor (a GET, so it cannot
    // record or advance a turn) to the run's training URL.
    expect($source)->toContain('Enter a race or train instead')
        ->and($source)->toContain('href="trainingUrl"')
        ->and($source)->toContain('>Train instead</a>')
        ->and($source)->not->toContain('or skip the turn');
});
