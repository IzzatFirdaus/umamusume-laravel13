<?php

declare(strict_types=1);

use App\Domain\Career\CareerPosition;
use App\Enums\MoodTier;
use App\Enums\RunMode;
use App\Enums\RunStatus;
use App\Enums\TurnChoice;
use App\Models\Advisor\BuildTargetPayload;
use App\Models\CharacterCard;
use App\Models\RaceCatalogSlot;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\TurnEvent;
use App\Models\Umamusume;
use App\Services\Career\TeamPanelBuilder;
use App\Services\CareerCalendar;
use App\Services\ScenarioCaps;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;

it('ties the absent stat marker to the reason the panel already owns', function (): void {
    // The generic rule is `UiHygieneTest`'s, and it is the guard that found this: a visible N/A whose
    // element carries no reason. The panel already PRINTED the sentence on the row below
    // (`{{ currentHint(stat) }}`), but the guard can only see a `title`, an `sr-only` twin, or a
    // forward `*_title`/`*_reason` interpolation, and a function call is none of those. So the marker
    // now carries the same reason from the same owner rather than a second copy of the prose.
    $source = (string) file_get_contents(base_path('resources/js/components/career/CareerStatePanel.vue'));

    expect($source)->toContain('<span v-if="stat.current === null" :title="currentHint(stat)">N/A</span>')
        // One owner for the sentence: the reason is a function, not a literal typed into the template.
        ->and($source)->toContain("'No turn has recorded this stat yet.'")
        ->and(substr_count($source, 'No turn has recorded this stat yet.'))->toBe(1)
        // And the visible sentence stays: a hover-only reason is the shape DESIGN.md §5 rules out.
        ->and($source)->toContain('{{ currentHint(stat) }}');
});

/*
 * SCREEN-009, the Career Cockpit (plan §8 D8). The props are asserted here; the rendered copy, the
 * three breakpoints, the keyboard path through the action grid and the reduced-motion check live in
 * `tests/browser/career-cockpit.spec.ts` (plan §2 convention 2).
 *
 * The advisor cases are the acceptance the slice names: the contract with Energy present and with
 * Energy absent. C2's four ranking rules are its own tests; what this file proves is that the page
 * carries C2's answer across the wire without adding a field C2 does not have — no score, no numeric
 * confidence — and that a run with no Energy prints the refusal rather than a band.
 */

/**
 * A run with `$turns` logged turns, the last carrying the given Energy and Mood.
 *
 * `stripValues()` reads Energy and Fans off the latest logged turn, so a run's header figures and its
 * turn count are two readings of the same rows and the fixture writes them together.
 */
function cockpitRun(array $runState, int $turns = 0, ?int $energy = null, ?MoodTier $mood = null): TrainingRun
{
    $run = TrainingRun::factory()->create($runState);

    for ($turn = 1; $turn <= $turns; $turn++) {
        TurnEntry::factory()->create([
            'training_run_id' => $run->id,
            'turn' => $turn,
            'speed' => 600,
            'stamina' => 600,
            'power' => 600,
            'guts' => 600,
            'wit' => 600,
            'sp' => 120,
            'energy' => $turn === $turns ? $energy : 60,
            'mood' => $turn === $turns ? $mood : MoodTier::Normal,
            'fans' => 1000 * $turn,
        ]);
    }

    return $run;
}

it('renders the cockpit for a run with no logged turn, and names what is missing', function (): void {
    $run = TrainingRun::factory()->create([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'umamusume_id' => Umamusume::factory()->state([
            'name' => 'Rice Shower',
            'name_ja' => 'ライスシャワー',
        ]),
    ]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/Cockpit')
            ->where('run.id', $run->id)
            ->where('run.trainee', 'Rice Shower')
            ->where('run.trainee_ja', 'ライスシャワー')
            ->where('run.scenario_label', 'Unity Cup')
            ->where('run.status', 'Active')
            ->where('run.status_label', 'Active')
            ->where('run.run_url', route('runs.cockpit', $run))
            // F1: the Career Result had no door on a 2.0 screen, only in the 2.0.0 record page's
            // header. The left column carries it now, so retiring that page cannot strand the screen.
            ->where('run.result_url', route('runs.result', $run))
            ->where('header.turn', 0)
            // A run with nothing logged has no position to claim: null, never Early January (D-220).
            ->where('header.year_label', null)
            ->where('header.month_label', null)
            ->where('header.energy', null)
            ->where('header.mood', null)
            ->where('header.fans', null)
            ->where('header.skill_points', null)
            // No turn has recorded anything, so no stat has a current value.
            ->where('state.stats.0.key', 'Speed')
            ->where('state.stats.0.current', null)
            ->where('state.stats.4.key', 'Wit')
            ->has('state.stats', 5)
            // Energy, Mood, Fans and Skill Points: four meta values beside the five stats (§13).
            ->has('state.meta', 4)
            ->where('state.meta.0.key', 'energy')
            ->where('state.meta.0.value', null)
            ->where('state.meta.1.key', 'mood')
            ->where('state.meta.2.key', 'fans')
            ->where('state.meta.3.key', 'skill_points'));
});

it('carries the decision contract with Energy present and no score or numeric confidence', function (): void {
    $run = cockpitRun([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
    ], turns: 12, energy: 80);

    $run->update(['build_target' => BuildTargetPayload::fromArray([
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        // Speed carries the largest deficit and Wit the second, so the advisor names a recommendation
        // and an alternative rather than a recommendation alone.
        'targets' => ['Speed' => 900, 'Stamina' => 500, 'Power' => 500, 'Guts' => 500, 'Wit' => 800],
        'skill_priorities' => [],
    ])->toArray()]);

    /** @var array{decision: array<string, mixed>, finale: array{label: string, state: string, turns_away: int|null}|null} $advisor */
    $advisor = $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->inertiaProps('advisor');

    $decision = $advisor['decision'];

    // The page carries C2's answer across the wire without adding a field C2 does not have: no score,
    // no numeric confidence (plan §8 "Recommendation contract (D8)" as FD-2 froze it, ADR-0001 §3). The
    // eight keys are G1's seven plus FD-4's `recorded_action` (ruling D-1a).
    expect(array_keys($decision))
        ->toBe(['priority', 'recommended', 'alternatives', 'why', 'switch_if', 'refusal', 'objectives', 'recorded_action'])
        ->and($decision['recommended']['action'])->toBe('Speed')
        ->and($decision['alternatives'][0]['action'])->toBe('Wit')
        // The reason lines restate the deficit and the Energy the action leaves behind.
        ->and($decision['recommended']['benefit'])->toBe([
            'Speed is 300 below target (the largest deficit).',
            'Energy after this action: 52 to 63.',
        ])
        ->and(json_encode($decision))->not->toMatch('/"(score|confidence|band|risk)"/')
        // `finale` is a position read off the career calendar, not a judgement, and the engine gives no
        // counsel on the concert itself (ADR-0020 §3, SCREEN_SPEC.md §7-22).
        ->and(array_keys($advisor))->toBe(['decision', 'finale']);
});

it('refuses to rank when Energy has not been entered', function (): void {
    $run = cockpitRun([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
    ], turns: 3, energy: null);

    /** @var array{recommended: mixed, refusal: array{reason: string, missing: list<string>}} $decision */
    $decision = $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->inertiaProps('advisor.decision');

    // C2's own refusal state, carried across rather than papered over by a band read off nothing.
    expect($decision['recommended'])->toBeNull()
        // The absence names Energy as the missing input, and the engine's own sentence is printed in
        // full so a Trainer acting on the refusal knows which input they hit.
        ->and($decision['refusal']['missing'])->toBe(['Energy'])
        ->and($decision['refusal']['reason'])->toContain(
            'This run has recorded no Energy, so there is no band to read and nothing to rank against.',
        );
});

it('marks exactly one action as recommended, and none when the advisor declines', function (): void {
    $run = cockpitRun(['scenario' => 'unity_cup', 'status' => RunStatus::Active], turns: 12, energy: 80);
    $run->update(['build_target' => BuildTargetPayload::fromArray([
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        // Speed carries the largest deficit and Wit the second, so the advisor names a recommendation
        // and an alternative rather than a recommendation alone.
        'targets' => ['Speed' => 900, 'Stamina' => 500, 'Power' => 500, 'Guts' => 500, 'Wit' => 800],
        'skill_priorities' => [],
    ])->toArray()]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // Seven entries, in the spec's own order (SCREEN-009 §12).
            ->has('actions', 7)
            ->where('actions.0.key', 'training')
            ->where('actions.1.key', 'race')
            ->where('actions.2.key', 'rest')
            ->where('actions.3.key', 'recreation')
            ->where('actions.4.key', 'scenario')
            ->where('actions.5.key', 'event')
            ->where('actions.6.key', 'inheritance')
            // No entry is a dead link and none loops back to this screen (SCR-CAR-011, gap 1). Rest and
            // Recreation arrive at the Training screen holding the choice its record form writes. Rest's
            // public value is the stored literal; Recreation's public word is `recreation`, and the
            // Training screen normalises it back to the stored `mood` at its own boundary, which is why
            // the address and the row disagree here on purpose.
            ->where('actions.2.href', route('runs.training', ['run' => $run, 'choice' => 'rest']))
            ->where('actions.2.note', 'Records a Rest turn through the Training screen.')
            ->where('actions.3.href', route('runs.training', ['run' => $run, 'choice' => 'recreation']))
            ->where('actions.3.note', 'Records a Recreation turn through the Training screen.')
            // Von Restorff (plan §13): one RECOMMENDED marker, not an accent on every card. Speed is
            // a training action, so the marker sits on the training entry and nowhere else.
            ->where('actions.0.recommended', true)
            ->where('actions.1.recommended', false)
            ->where('actions.2.recommended', false)
            ->where('actions.3.recommended', false)
            ->where('actions.4.recommended', false)
            ->where('actions.5.recommended', false)
            ->where('actions.6.recommended', false));

    // Below the advisory line the advisor recommends Rest, and the marker moves with it. The band word
    // itself no longer crosses the wire (FD-2 retires it); the priority line says why instead.
    $run->turnEntries()->reorder('turn', 'desc')->first()->update(['energy' => 20]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('advisor.decision.recommended.action', 'Rest')
            ->where('advisor.decision.priority', 'Recover Energy before the next session.')
            // Rest's door is the Training screen holding the choice, not a loop back to this screen:
            // the rule the grid's own `rest` entry already follows (SCR-CAR-011 gap 1), so the two
            // surfaces that offer a Rest turn cannot disagree about where it is recorded.
            ->where(
                'advisor.decision.recommended.action_url',
                route('runs.training', ['run' => $run, 'choice' => 'rest']),
            )
            ->where('actions.2.recommended', true)
            ->where('actions.0.recommended', false));

    // No Energy at all: the advisor declines, so nothing is marked. Every entry, not a sample of two.
    $run->turnEntries()->reorder('turn', 'desc')->first()->update(['energy' => null]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('advisor.decision.recommended', null)
            ->where('actions', fn (Collection $actions): bool => $actions->every(
                static fn (array $action): bool => $action['recommended'] === false,
            )));
});

it('names Recreation in the address by the client word and keeps the canonical literal on the row', function (): void {
    // The address and the row disagree on purpose. The Recreation entry carries the client's own word,
    // `recreation`, while the row is written under `TurnChoice::Recreation`'s stored `mood` (the enum's
    // docblock records why that literal is `mood`), and the Training screen maps one back to the other at
    // its own boundary. So the public value is asserted here and the stored value is asserted unchanged
    // beneath it: no enum method exists for a URL concern, and no already-written row is touched.
    $run = cockpitRun(['scenario' => 'unity_cup', 'status' => RunStatus::Active]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('actions.3.key', 'recreation')
            ->where('actions.3.href', route('runs.training', ['run' => $run, 'choice' => 'recreation']))
            // The address carries the word, never the storage key.
            ->where('actions.3.href', fn (string $href): bool => ! str_contains($href, 'mood')));

    $this->post(route('runs.turns.store', $run), [
        'turn' => 1,
        'speed' => 600, 'stamina' => 600, 'power' => 600, 'guts' => 600, 'wit' => 600,
        'energy' => 80, 'fans' => 1000, 'sp' => 120,
        'choice' => TurnChoice::Recreation->value,
    ])->assertSessionHasNoErrors();

    expect($run->turnEntries()->where('turn', 1)->sole()->choice)->toBe('mood');
});

it('cites the reference on a recorded Rest turn, with every branch shown and tagged', function (): void {
    // The 2026-10-16 ruling: the panel's second section is a citation, not a forecast, so every branch the
    // reference publishes renders and none is collapsed into one number. The sources disagree on the modal
    // figure, which is exactly why the disagreement line travels with them.
    $run = cockpitRun(['scenario' => 'unity_cup', 'status' => RunStatus::Active], turns: 1, energy: 80);

    $this->post(route('runs.turns.store', $run), [
        'turn' => 2,
        'speed' => 600, 'stamina' => 600, 'power' => 600, 'guts' => 600, 'wit' => 600,
        'energy' => 100, 'fans' => 2000, 'sp' => 130,
        'choice' => 'rest',
        'outcome' => 'Success',
    ])->assertSessionHasNoErrors();

    /** @var array<string, mixed> $forecast */
    $forecast = $this->get(route('runs.cockpit', $run->fresh(['turnEntries'])))
        ->assertOk()
        ->inertiaProps('advisor.decision')['recorded_action']['recorded_forecast'];

    expect($forecast['kind'])->toBe('reference')
        ->and($forecast['label'])->toBe('Rest')
        ->and(collect($forecast['branches'])->pluck('value')->all())->toBe(['+50', '+70', '+30'])
        ->and(collect($forecast['branches'])->pluck('note')->all())->toBe(['modal', null, 'may carry a stayed-up-late penalty'])
        ->and($forecast['server'])->toBe('[JP]')
        // The provenance names the publisher and the sample sizes, never the repository section the
        // figures were read from: a Trainer cannot open a section reference, and `UiHygieneTest`
        // forbids one reaching shipped copy.
        ->and($forecast['source'])->toContain('GameWith')
        ->and($forecast['source'])->not->toContain('UMAMUSUME_REFERENCE')
        ->and($forecast['disagreement'])->toBe('Sources agree on the shape; the modal value is single-source.');
});

it('states the outing lift without inventing a magnitude', function (): void {
    $run = cockpitRun(['scenario' => 'unity_cup', 'status' => RunStatus::Active], turns: 1, energy: 80);

    $this->post(route('runs.turns.store', $run), [
        'turn' => 2,
        'speed' => 600, 'stamina' => 600, 'power' => 600, 'guts' => 600, 'wit' => 600,
        'energy' => 70, 'mood' => 'GREAT', 'fans' => 2000, 'sp' => 130,
        'choice' => 'mood',
        'outcome' => 'Lifted',
    ])->assertSessionHasNoErrors();

    /** @var array<string, mixed> $forecast */
    $forecast = $this->get(route('runs.cockpit', $run->fresh(['turnEntries'])))
        ->assertOk()
        ->inertiaProps('advisor.decision')['recorded_action']['recorded_forecast'];

    expect($forecast['kind'])->toBe('reference')
        ->and($forecast['statement'])->toBe('Lifts Mood; no magnitude published in the reference.')
        ->and(array_key_exists('branches', $forecast))->toBeFalse()
        ->and($forecast['server'])->toBe('[JP]');
});

it('renders a named absence for a recorded discipline turn, never a yield', function (): void {
    // `ADR-0001` §3 keeps a per-training yield off the wire, and a citation section does not reopen it:
    // there is nothing to quote, so the panel says so rather than printing a zero.
    $run = cockpitRun(['scenario' => 'unity_cup', 'status' => RunStatus::Active], turns: 1, energy: 80);

    $this->post(route('runs.turns.store', $run), [
        'turn' => 2,
        'speed' => 700, 'stamina' => 600, 'power' => 600, 'guts' => 600, 'wit' => 600,
        'energy' => 62, 'fans' => 2000, 'sp' => 130,
        'choice' => 'training-Speed',
        'outcome' => 'Success',
    ])->assertSessionHasNoErrors();

    /** @var array<string, mixed> $forecast */
    $forecast = $this->get(route('runs.cockpit', $run->fresh(['turnEntries'])))
        ->assertOk()
        ->inertiaProps('advisor.decision')['recorded_action']['recorded_forecast'];

    expect($forecast['kind'])->toBe('absence')
        // The refusal states itself; the citation that used to ride along in the sentence is gone,
        // because a reason sentence that only makes sense with an ADR number attached is not a reason
        // a Trainer can read.
        ->and($forecast['reason'])->toContain('No source publishes a per-training yield for a discipline')
        ->and($forecast['reason'])->not->toContain('ADR-')
        ->and(array_key_exists('branches', $forecast))->toBeFalse();
});

it('reads the scenario widgets from config rather than from a scenario name', function (): void {
    // Two scenarios, two widget lists, one code path (G-33, D-240). Unity Cup composes `team_rank`
    // and `spirit_bursts` beyond the baseline three; URA Finale composes none.
    $unity = cockpitRun(['scenario' => 'unity_cup', 'status' => RunStatus::Active], turns: 1, energy: 70);

    $this->get(route('runs.cockpit', $unity))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('header.widgets', ['team_rank', 'spirit_bursts'])
            ->where('header.scenario_declared', true));

    $unity->update(['status' => RunStatus::Retired]);

    $ura = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 1, energy: 70);

    $this->get(route('runs.cockpit', $ura))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('header.widgets', []));

    // A run that names no scenario composes the baseline's three widgets and no scenario resource.
    $ura->update(['status' => RunStatus::Retired]);

    $bare = cockpitRun(['scenario' => null, 'status' => RunStatus::Active], turns: 1, energy: 70);

    $this->get(route('runs.cockpit', $bare))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('run.scenario_label', 'No scenario set')
            ->where('header.scenario_declared', false)
            ->where('header.widgets', []));
});

it('shows each stat as current over target, with the cap beside it', function (): void {
    $run = cockpitRun(['scenario' => 'trackblazer', 'status' => RunStatus::Active], turns: 4, energy: 65);
    $run->update(['build_target' => BuildTargetPayload::fromArray([
        'purpose' => 'StoryClear',
        'distance' => 'Long',
        'surface' => 'Turf',
        'style' => 'Late Surger',
        'targets' => ['Speed' => 700, 'Stamina' => 900, 'Power' => 400, 'Guts' => 400, 'Wit' => 400],
        'skill_priorities' => [],
    ])->toArray()]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('state.stats.0.key', 'Speed')
            ->where('state.stats.0.current', 600)
            ->where('state.stats.0.target', 700)
            // The ceiling is `ScenarioCaps::forRun()`'s, the same call the turn validator makes
            // (KI-47, ADR-0015): Trackblazer adds 700 to Stamina's 1200 base.
            ->where('state.stats.1.key', 'Stamina')
            ->where('state.stats.1.cap', 1900)
            ->where('state.stats.1.target', 900));

    // A run with no target records none: the stat keeps its current value and its cap, and the
    // target is null rather than a zero the Trainer never entered.
    $run->update(['build_target' => null]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('state.stats.0.current', 600)
            ->where('state.stats.0.target', null));
});

it('refuses a correction that drops a required stat', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 2, energy: 60);
    $turn = $run->turnEntries()->reorder('turn', 'desc')->first();

    // The correction form marks all five stats required, and `StoreTurnEntryRequest` enforces it on
    // the same `runs.turns.update` the legacy row form posted to.
    $this->from(route('runs.cockpit', $run))
        ->put(route('runs.turns.update', [$run, $turn]), [
            'turn' => $turn->turn,
            'stamina' => 300, 'power' => 300, 'guts' => 300, 'wit' => 300,
            // `speed` omitted.
        ])
        ->assertSessionHasErrors('speed');
});

it('refuses a correction whose stat is above the scenario ceiling', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 2, energy: 60);
    $turn = $run->turnEntries()->reorder('turn', 'desc')->first();

    // URA Finale's Speed ceiling is 1400 (base 1200 plus its 200 bonus, `ScenarioCaps::forRun`), so
    // 1500 is out by a hundred and the same request refuses it (KI-47, ADR-0015).
    $this->from(route('runs.cockpit', $run))
        ->put(route('runs.turns.update', [$run, $turn]), [
            'turn' => $turn->turn,
            'speed' => 1500, 'stamina' => 300, 'power' => 300, 'guts' => 300, 'wit' => 300,
        ])
        ->assertSessionHasErrors('speed');
});

it('404s a correction to a turn id that does not exist', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 2, energy: 60);

    // The route binds `{turn}` by id, so a missing id is a 404 before the write is reached.
    $this->put(route('runs.turns.update', [$run, 999999]), [
        'turn' => 1, 'speed' => 600, 'stamina' => 600, 'power' => 600, 'guts' => 600, 'wit' => 600,
    ])->assertNotFound();
});

it('404s a correction to a turn belonging to another run', function (): void {
    // The correction run has turn 1 only; the other run owns turn 2. Route binding resolves the
    // foreign turn by id alone, so the controller's run scoping is what has to refuse it.
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 1, energy: 60);
    $other = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 2, energy: 60);

    $foreign = $other->turnEntries()->reorder('turn', 'desc')->first();

    $this->put(route('runs.turns.update', [$run, $foreign]), [
        'turn' => 2, 'speed' => 600, 'stamina' => 600, 'power' => 600, 'guts' => 600, 'wit' => 600,
    ])->assertNotFound();
});

it('reports the cockpit as an Inertia page for a completed or retired run too, with no write routes invented', function (RunStatus $status): void {
    // The cockpit is a read surface over any run, whatever its status: nothing here gates on Active.
    // The dataset covers both closed statuses, so Retired is exercised rather than only Completed.
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => $status], turns: 2, energy: 70);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/Cockpit')
            ->where('run.status', $status->value)
            ->where('run.status_label', $status->label()));
})->with([
    'Completed' => [RunStatus::Completed],
    'Retired' => [RunStatus::Retired],
]);

it('delivers the zero-turn and one-turn header for every run status', function (RunStatus $status, int $turns): void {
    // UX audit U4: cross Active, Completed and Retired with zero and one recorded turn. The wire
    // carries the two inputs the page branches on: `header.turn` (`empty`) and `run.status` (`isActive`).
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => $status], turns: $turns, energy: 70);

    $props = $this->get(route('runs.cockpit', $run))->assertOk()->inertiaProps();

    expect($props['run']['status'])->toBe($status->value)
        ->and($props['header']['turn'])->toBe($turns)
        ->and($props['header']['logged_turns'])->toBe($turns);
})->with([
    'Active, zero turns' => [RunStatus::Active, 0],
    'Active, one turn' => [RunStatus::Active, 1],
    'Completed, zero turns' => [RunStatus::Completed, 0],
    'Completed, one turn' => [RunStatus::Completed, 1],
    'Retired, zero turns' => [RunStatus::Retired, 0],
    'Retired, one turn' => [RunStatus::Retired, 1],
]);

it('shows the empty-career state only while the career is active and the closed summary otherwise', function (): void {
    // The rendered sections are client-side Vue, so this is a source assertion against the template
    // that makes both branches true at once. After reconciling the UX U4 fix with the Batch 06
    // C-1/C-2 gate, `empty` itself is `Active && header.turn === 0` and `!isActive` covers every
    // Completed or Retired run; an ungated `v-if="empty"` previously rendered the empty-state panel
    // beside the closed summary for a closed run with no recorded turn (UX audit U4). The empty
    // panel now reads `v-if="empty"` with `empty` carrying the Active gate; Active with zero turns
    // still matches (both terms true).
    $source = (string) file_get_contents(base_path('resources/js/pages/Career/Cockpit.vue'));

    expect($source)->toContain("const empty = computed(() => props.run.status === 'Active' && props.header.turn === 0);")
        ->and($source)->toContain("const isActive = computed((): boolean => props.run.status === 'Active');")
        ->and($source)->toContain('v-if="empty"')
        ->and($source)->not->toContain('v-if="empty && isActive"')
        // Positive control: the closed summary keeps its own `!isActive` gate.
        ->and($source)->toContain('v-if="!isActive"');
});

it('names no scenario the run never chose, while the picker still lists every scenario', function (): void {
    // F-3, moved from the retired record screen (F2, plan §9.6). The run names no scenario, so the
    // Cockpit states the absence rather than composing a label; the picker is a control, not a
    // claim, so it still lists every scenario including the one the run does not use.
    $run = cockpitRun(['scenario' => null, 'status' => RunStatus::Active], turns: 1, energy: 60);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/Cockpit')
            ->where('run.scenario_label', 'No scenario set')
            ->where('run.scenarios.ura_finale', 'URA Finale'));
});

/*
 * The Cockpit header edit forms (F2, plan §9.6 ruling 1) and the manual correction (ruling 2) now own
 * the writes the retired 2.0.0 record screen carried. These cases were ported from the four source
 * suites that tested that screen; only the assertions whose behavior still exists on the Cockpit were
 * carried, and each posts to the same `runs.update` / `runs.turns.*` routes the legacy page used.
 */

it('offers the three statuses and marks the run\'s current one', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Completed]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // The options the status select renders, value => label, built from `RunStatus::cases()`.
            ->where('run.status_labels', ['Active' => 'Active', 'Completed' => 'Completed', 'Retired' => 'Retired'])
            // The current value is what the select binds to, so pressing Save without touching the
            // select is a no-op rather than a silent reset to Active.
            ->where('run.status', 'Completed'));
});

it('moves a run through each status transition the header select offers', function (RunStatus $from, RunStatus $to): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => $from]);

    $this->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'scenario' => $run->scenario,
        'status' => $to->value,
    ])->assertRedirect(route('runs.cockpit', $run));

    expect($run->refresh()->status)->toBe($to);
})->with([
    'Active to Completed' => [RunStatus::Active, RunStatus::Completed],
    'Completed to Retired' => [RunStatus::Completed, RunStatus::Retired],
    'Retired back to Active' => [RunStatus::Retired, RunStatus::Active],
]);

it('refuses a status outside the enum and leaves the run where it was', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active]);

    $this->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'scenario' => $run->scenario,
        'status' => 'OnHold',
    ])->assertSessionHasErrors('status');

    expect($run->refresh()->status)->toBe(RunStatus::Active);
});

it('changes the status without blanking the fields the select is not editing', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active]);
    $run->update(['notes' => 'Kept across a status change']);

    $this->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'scenario' => $run->scenario,
        'status' => RunStatus::Retired->value,
    ])->assertRedirect(route('runs.cockpit', $run));

    $fresh = $run->refresh();

    expect($fresh->status)->toBe(RunStatus::Retired)
        ->and($fresh->notes)->toBe('Kept across a status change')
        ->and($fresh->scenario)->toBe('ura_finale')
        ->and($fresh->umamusume_id)->toBe($run->umamusume_id);
});

it('submits the status form with the run\'s own carried fields', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // The shared request needs the fields this form is not editing, which is why the header
            // forms carry them. A status form that dropped them would blank the run, so the payload
            // ships the run's own values and the action the form posts to.
            ->where('run.update_url', route('runs.update', $run))
            ->where('run.umamusume_id', $run->umamusume_id)
            ->where('run.scenario', 'ura_finale'));
});

it('switches a run to another scenario in the matrix through the header scenario form', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active]);

    $this->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active->value,
    ])->assertRedirect(route('runs.cockpit', $run));

    expect($run->refresh()->scenario)->toBe('unity_cup');
});

it('refuses a scenario the matrix does not have', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active]);

    $this->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'scenario' => 'no_such_scenario',
        'status' => RunStatus::Active->value,
    ])->assertSessionHasErrors('scenario');

    // The stored scenario is untouched: a refused switch must not blank the run.
    expect($run->refresh()->scenario)->toBe('ura_finale');
});

it('normalises an empty scenario to none through the header scenario form', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active]);

    $this->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'scenario' => '',
        'status' => RunStatus::Active->value,
    ])->assertSessionHasNoErrors();

    // Not '' and not null-by-accident: `whereNull` has to be able to find this run.
    expect($run->refresh()->scenario)->toBeNull()
        ->and($run->hasScenario())->toBeFalse();
});

it('renders the scenario error on the Cockpit form that refused it', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active]);

    // `assertSessionHasErrors` is deliberately absent from this chain: reading the flashed bag
    // consumes it, and this test is about the message reaching the *next* request. The referer is the
    // Cockpit, which is where a failed submit from the header form lands.
    $this->withHeader('referer', route('runs.cockpit', $run))
        ->put(route('runs.update', $run), [
            'umamusume_id' => $run->umamusume_id,
            'scenario' => 'no_such_scenario',
            'status' => RunStatus::Active->value,
        ])->assertRedirect(route('runs.cockpit', $run));

    // One GET, not two: the first request after the failed PUT is the one that receives the flashed
    // bag. Inertia carries it as the shared `errors` prop, which is what the scenario form reads.
    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $page->component('Career/Cockpit')
                ->where('errors.scenario', fn ($message): bool => is_string($message) && $message !== '')
                // The stored scenario survives the refusal, so the select still shows it.
                ->where('run.scenario', 'ura_finale');
        });
});

it('reports the period the Trainer names through the header period form', function (): void {
    $run = cockpitRun(['scenario' => 'trackblazer', 'status' => RunStatus::Active], turns: 1, energy: 60);

    $this->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'scenario' => $run->scenario,
        'status' => $run->status->value,
        'current_objective_index' => 3,
    ])->assertRedirect(route('runs.cockpit', $run));

    expect($run->refresh()->current_objective_index)->toBe(3);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // The column is 1-based; the grade panel carries the same column, and the objectives list
            // is where that index meets a name.
            ->where('run.current_objective_index', 3)
            ->where('scenario.grade.current', 3)
            ->where('gradeObjectives', fn (Collection $objectives): bool => $objectives->contains(
                fn (array $objective): bool => $objective['index'] === 3
                    && $objective['name'] === 'End of Classic Year'
            )));
});

it('reports no live period until the Trainer names one through the header form', function (): void {
    $run = cockpitRun(['scenario' => 'trackblazer', 'status' => RunStatus::Active], turns: 1, energy: 60);

    // An unreported period renders as "no period reported", never "Working toward"; the props' null
    // is what selects it, and `gradeEarned()` is null rather than the sum of some period (D-220).
    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('run.current_objective_index', null)
            ->where('scenario.grade.current', null)
            ->where('scenario.grade.earned', null)
            ->where('gradeObjectives', fn (Collection $objectives) => $objectives->isNotEmpty()));
});

it('refuses a period on a scenario that composes no grade objectives', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 1, energy: 60);

    // The header period form posts `current_objective_index` through `runs.update`, whose request
    // reads the composition matrix: a scenario without the panel has no period to report.
    $this->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'scenario' => $run->scenario,
        'status' => $run->status->value,
        'current_objective_index' => 2,
    ])->assertSessionHasErrors('current_objective_index');

    expect($run->refresh()->current_objective_index)->toBeNull();
});

it('saves a corrected turn through the correction form', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 1, energy: 60);
    $entry = $run->turnEntries()->sole();

    // The redirect returns to the page the form was posted from, so the Cockpit is seeded as the
    // referer: the same URL the correction form lives on.
    $this->from(route('runs.cockpit', $run))
        ->put(route('runs.turns.update', [$run, $entry]), [
            'turn' => 1, 'speed' => 140, 'stamina' => 95, 'power' => 115, 'guts' => 85, 'wit' => 99,
            'sp' => 20, 'condition' => 'NORMAL', 'energy' => 55, 'mood' => 'NORMAL', 'fans' => 1500,
        ])
        ->assertRedirect(route('runs.cockpit', $run))
        ->assertSessionHas('status', 'Turn 1 updated.');

    // ADR-0027: the correction appends a revision row; the committed row keeps its values and is
    // marked superseded instead of being rewritten.
    expect($entry->refresh()->speed)->toBe(600)
        ->and($entry->superseded_by)->not()->toBeNull();

    $revision = $run->turnEntries()->where('corrected_from', $entry->id)->sole();
    expect($revision->speed)->toBe(140)
        ->and($revision->condition)->toBe('NORMAL')
        ->and($revision->turn)->toBe(1);

    // One effective row per turn: readers see the latest revision; the history row remains.
    expect($run->turnEntries()->whereNull('superseded_by')->count())->toBe(1)
        ->and($run->turnEntries()->whereNull('superseded_by')->sole()->speed)->toBe(140)
        ->and(TurnEntry::where('training_run_id', $run->id)->count())->toBe(2);
});

it('deletes a turn through the correction form', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 2, energy: 60);
    $doomed = $run->turnEntries()->reorder('turn', 'desc')->first();

    $this->delete(route('runs.turns.destroy', [$run, $doomed]))
        ->assertRedirect(route('runs.cockpit', $run))
        ->assertSessionHas('status', 'Turn 2 removed.');

    expect(TurnEntry::where('training_run_id', $run->id)->pluck('turn')->all())->toBe([1]);
});

it('keeps the turn delete off the page until the row is open', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 1, energy: 60);
    $entry = $run->turnEntries()->sole();

    // Two-stepping the destructive turn action: opening a row is a navigation to the dedicated
    // Turn Edit door (C6b.2), and a navigation cannot fire the delete because the destroy route
    // answers DELETE only. The Cockpit no longer reads `?edit_turn=` (T01), so it is not a door.
    $this->get(route('runs.turns.edit', [$run, $entry]))->assertOk();

    $this->get(route('runs.turns.destroy', [$run, $entry]))->assertStatus(405);

    expect(TurnEntry::query()->where('training_run_id', $run->id)->count())->toBe(1);
});

it('will not delete another run\'s turn from this run\'s Cockpit', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 1, energy: 60);
    $other = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 2, energy: 60);
    $foreign = $other->turnEntries()->reorder('turn', 'desc')->first();

    // This app has no accounts, so "the user owns it" is the nested scope: a turn id from another
    // run is not a row of this run and answers 404.
    $this->delete(route('runs.turns.destroy', [$run, $foreign]))->assertNotFound();

    expect($foreign->refresh()->turn)->toBe(2)
        ->and(TurnEntry::where('training_run_id', $run->id)->count())->toBe(1);
});

/*
 * `turn_events` is keyed on `(training_run_id, turn)` and has no `turn_entry_id` foreign key, so a
 * failure event outlives the turn row that produced it. Deleting a failed turn therefore has to take
 * the failure event with it, and only that type: `storePurchase` writes `Scenario` events on the very
 * same key, so the scoped delete is the narrow one on purpose.
 */

function failedTurn(TrainingRun $run, int $turn): TurnEntry
{
    test()->post(route('runs.turns.store', $run), [
        'turn' => $turn,
        'speed' => 120, 'stamina' => 110, 'power' => 130, 'guts' => 100, 'wit' => 95,
        'sp' => 20, 'energy' => 70, 'mood' => 'GREAT', 'fans' => 1200,
        'choice' => 'training-Speed', 'outcome' => 'Failure', 'penalty_kind' => 'energy',
        'stage' => 'confirm', 'previewed' => '1',
    ])->assertRedirect(route('runs.cockpit', $run));

    return TurnEntry::query()->where('training_run_id', $run->id)->where('turn', $turn)->sole();
}

it('deletes the failure event together with the turn that recorded it', function (): void {
    $run = TrainingRun::factory()->create(['scenario' => 'ura_finale']);
    $entry = failedTurn($run, 5);

    expect(TurnEvent::query()->where('training_run_id', $run->id)->where('turn', 5)->count())->toBe(1);

    $this->delete(route('runs.turns.destroy', [$run, $entry]))->assertRedirect(route('runs.cockpit', $run));

    expect(TurnEntry::query()->where('training_run_id', $run->id)->where('turn', 5)->count())->toBe(0)
        ->and(TurnEvent::query()->where('training_run_id', $run->id)->where('turn', 5)->count())->toBe(0);
});

it('leaves another turn\'s event alone when one turn is deleted', function (): void {
    $run = TrainingRun::factory()->create(['scenario' => 'ura_finale']);
    $doomed = failedTurn($run, 5);
    $kept = failedTurn($run, 6);

    $this->delete(route('runs.turns.destroy', [$run, $doomed]))->assertRedirect(route('runs.cockpit', $run));

    // The delete is by `(run, turn)`, so the row beside it has to survive untouched. Without this
    // the fix above could pass on a delete that cleared the whole run's events.
    expect(TurnEvent::query()->where('training_run_id', $run->id)->where('turn', 6)->count())->toBe(1)
        ->and($kept->refresh()->turn)->toBe(6);
});

it('does not hand a re-logged turn the failed chip of the turn that used the number before', function (): void {
    $run = TrainingRun::factory()->create(['scenario' => 'ura_finale']);
    $doomed = failedTurn($run, 5);

    $this->delete(route('runs.turns.destroy', [$run, $doomed]))->assertRedirect(route('runs.cockpit', $run));

    // The same number, logged again as a success this time. The new turn writes no event, so the
    // only way this run can come out clean is the store path clearing what the old turn left.
    $this->post(route('runs.turns.store', $run), [
        'turn' => 5,
        'speed' => 120, 'stamina' => 110, 'power' => 130, 'guts' => 100, 'wit' => 95,
        'sp' => 20, 'energy' => 70, 'mood' => 'GREAT', 'fans' => 1200,
        'choice' => 'training-Speed', 'outcome' => 'Success',
        'stage' => 'confirm', 'previewed' => '1',
    ])->assertRedirect(route('runs.cockpit', $run));

    expect(TurnEvent::query()->where('training_run_id', $run->id)->where('turn', 5)->count())->toBe(0);
});

/*
 * R4-01 / R4-02, the Cockpit half. `TrainingRunController::index()` ships the run's `id` and the
 * Careers row prints it, but no career screen names the run: `CareerSectionNav` prints the trainee,
 * the scenario, the status and the position, and the id lived only in the URL. Two careers of Rice
 * Shower in one scenario were therefore indistinguishable once a Trainer was inside either of them,
 * which is exactly the walk-4 finding (E-11).
 *
 * The nav already derives the id from `runUrl` for its run-scoped Legacy href, so this is one
 * rendering change and no payload change. The assertion is on the rendered source because the header
 * is markup the Inertia props cannot prove: `run.id` in the payload was never the missing part.
 */
it('names the run in the career header, not only in the URL', function (): void {
    // 2026-10-28: the nav's identity strip went with the cockpit parity pass — no cockpit HFW draws a
    // second identity band, and the nav is now the wireframe's bare `.stepper`. The run id it carried
    // is not dropped with it: R4-01/R4-02 still hold, and the id now rides on the topbar crumb's
    // scenario segment (`Unity Cup #25`), which every career screen renders through `CareerLayout`.
    $layout = (string) file_get_contents(base_path('resources/js/layouts/CareerLayout.vue'));

    // One spelling for one fact, matching the Careers row and the Legacy builder.
    expect($layout)->toContain('#${runId}')
        // Derived from the run URL the screen already passes, so no payload key was needed.
        ->and($layout)->toContain('training-runs\\/(\\d+)')
        // And the nav no longer carries a second copy of it.
        ->and((string) file_get_contents(base_path('resources/js/components/career/CareerSectionNav.vue')))
        ->not->toContain('Run #');
});

it('gives two careers of one trainee two different header identities', function (): void {
    $trainee = Umamusume::factory()->create(['name' => 'Rice Shower']);

    $first = TrainingRun::factory()->create([
        'umamusume_id' => $trainee->id,
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
    ]);
    $second = TrainingRun::factory()->create([
        'umamusume_id' => $trainee->id,
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
    ]);

    // The two runs differ only by id, which is the whole point: the header must be able to say so.
    $this->get(route('runs.cockpit', $first))->assertOk();
    $this->get(route('runs.cockpit', $second))->assertOk();

    expect($first->id)->not->toBe($second->id)
        // The id the header prints is derived from `runUrl`, so the two URLs must not collapse to one.
        ->and(route('runs.cockpit', $first))->not->toBe(route('runs.cockpit', $second));
});

it('prints the 72-turn career length and keeps the finale outside it', function (): void {
    // DM-1: a career is exactly 72 turns (`CareerCalendar::TURNS_PER_CAREER`), and the finale is a
    // separate phase rather than turns 73+. The page prints `N of 72` from this prop, so the
    // denominator has one owner and no literal lives in the Vue layer.
    expect(CareerCalendar::TURNS_PER_CAREER)->toBe(72);

    $run = cockpitRun(['status' => RunStatus::Active, 'scenario' => 'unity_cup']);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('header.total_turns', 72)
            // The page head's door back to the list, added with the HFW parity head.
            ->where('run.index_url', route('runs.index')));
});

it('hands over both turn readings when a snapshot stands ahead of its recorded log', function (): void {
    // Slice 5 step 2.6: the known turn-count defect, labelled rather than smoothed. A snapshot holds
    // one recorded turn and stands at the position it was imported at, so the cockpit ships the
    // position, the log's own count and the model's next turn as three separate figures. The page
    // prints both readings when they disagree; this pins the pair the view reads.
    $run = TrainingRun::factory()->create([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'mode' => RunMode::Snapshot,
        'career_position' => CareerPosition::fromTurnIndex(67),
        'career_position_source' => 'imported',
    ]);

    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 67]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('header.turn', 67)
            ->where('header.logged_turns', 1)
            ->where('header.next_turn_to_play', 68));
});

it('does not print a literal spark count its own data can contradict (R6-08)', function (): void {
    // R6-08 facet (a): the cap panel's note was a literal assembled in the controller -- `the six blue
    // sparks for the Guts extra` -- describing the source document's tree rather than this run's.
    // It rendered directly above `capSparkText`, which is derived from `capComposition.sparks`. A run
    // carrying one spark therefore read "the six blue sparks" directly above a list of one.
    //
    // The count is asserted against the DATA rather than against the sentence's wording, so any fix
    // shape passes: derive the number, or name no number at all.
    $run = cockpitRun([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'legacy_selection' => [
            'affinity' => '◎',
            'legacies' => [
                [
                    'rank' => 3,
                    'is_guest' => false,
                    'name' => 'Parent One',
                    'ancestors' => ['', ''],
                    'sparks' => [['kind' => 'blue', 'target' => 'Guts', 'stars' => 1]],
                ],
                ['rank' => null, 'is_guest' => false, 'name' => null, 'ancestors' => ['', ''], 'sparks' => []],
            ],
        ],
    ]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $composition = $page->toArray()['props']['capComposition'];

            expect($composition['sparks'])->toHaveCount(1);

            // The note must not assert a count this run does not hold. `six` is the literal the walk read;
            // a derived sentence saying `1 blue spark` is the other acceptable shape.
            expect($composition['note'])->not->toContain('six');

            // And when it does name a number, the number must be this run's.
            if (preg_match('/\b(\d+)\b/', $composition['note'], $matches) === 1) {
                expect((int) $matches[1])->not->toBe(6);
            }
        });
});

/*
 * S-A-P01.3 — the card's base stats ride on the state payload as a reference, never as a reading.
 *
 * The base five are a **card fact, not run state** (proposal P-01 §4.2 and §7 decision 2): the card
 * holds them, `turn_entries` records what the Trainer read each turn, and the cockpit must not
 * present one as the other. The strip answers `SHR-7` (the value a turn-1 decision needs is on the
 * decision screen) without `TOG-3`'s failure (a run with no card claiming a base line it does not
 * have).
 */
it('carries the card base stats as a reference on the cockpit state payload', function (): void {
    $umamusume = Umamusume::factory()->create();
    $card = CharacterCard::factory()->create([
        'umamusume_id' => $umamusume->id,
        'base_stats' => ['Speed' => 96, 'Stamina' => 61, 'Power' => 105, 'Guts' => 75, 'Wit' => 88],
    ]);

    $run = TrainingRun::factory()->create([
        'status' => RunStatus::Active,
        'umamusume_id' => $umamusume->id,
        'character_card_id' => $card->id,
    ]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('state.starting_stats.Speed', 96)
            ->where('state.starting_stats.Stamina', 61)
            ->where('state.starting_stats.Power', 105)
            ->where('state.starting_stats.Guts', 75)
            ->where('state.starting_stats.Wit', 88));
});

it('carries no starting stats for a run that names no costume form', function (): void {
    // `TOG-3`: status may be stale or absent, but never wrong. A run with no card has no base line,
    // and printing one — or five zeroes — would be a claim about a record that does not exist.
    $run = TrainingRun::factory()->create([
        'status' => RunStatus::Active,
        'character_card_id' => null,
    ]);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('state.starting_stats', null));
});

/*
 * The scenario's "illustrative support data" note is config, not a name test in the page.
 *
 * It used to be two template paragraphs behind `props.run.scenario === 'trackblazer'` and
 * `=== 'grand_concert'`. The second was dead code: `config/scenarios.php` keys the scenario
 * `our_grand_concert`, so the concert cockpit never printed its caveat and nothing failed, because
 * no test asserted the note on any surface. These three cases are that assertion, and the third is
 * the one that would have caught the typo.
 */
it('prints the scenario support-data note from config for a scenario that declares one', function (): void {
    $run = cockpitRun(['scenario' => 'trackblazer', 'status' => RunStatus::Active], turns: 1, energy: 70);
    $note = config('scenarios.scenarios.trackblazer.support_data_note');

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('run.support_data_note.lead', $note['lead'])
            ->where('run.support_data_note.body', $note['body']));
});

it('prints the concert note, whose page branch compared against a key that does not exist', function (): void {
    $run = cockpitRun(['scenario' => 'our_grand_concert', 'status' => RunStatus::Active], turns: 1, energy: 70);
    $note = config('scenarios.scenarios.our_grand_concert.support_data_note');

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('run.support_data_note.lead', $note['lead'])
            // Keyed on `our_grand_concert`: `grand_concert` alone would resolve to no note at all.
            ->where('run.support_data_note.body', $note['body'])
            ->where('run.support_data_note.body', fn (string $body): bool => $body !== config('scenarios.scenarios.trackblazer.support_data_note.body')));
});

it('carries no support-data note for a scenario that declares none', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Active], turns: 1, energy: 70);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('run.support_data_note', null));
});

it('branches on no scenario name to decide whether to print the note', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Career/Cockpit.vue'));

    // The rendering condition is the prop, not a scenario literal. A page that knows a scenario name
    // is the defect AGENTS.md §7 names, and it is how the concert note went missing.
    expect($source)->toContain('v-if="props.run.support_data_note !== null"')
        ->and($source)->not->toContain("scenario === 'grand_concert'")
        ->and($source)->not->toContain("scenario === 'trackblazer'");
});

/*
 * Two readers on one run must answer the same question the same way.
 *
 * `careerGoalSections()` reads `decisionTurn()` and refuses a run with no scenario, matching what
 * `RaceStripBuilder`, `RacePlannerController::calendarSlots()` and `ScenarioCaps::scenarioCaps()`
 * already do. It used to read `nextTurnToPlay()` — one turn behind for a snapshot — and to lend the
 * config baseline's mandatory calendar to a run the Trainer never gave a scenario.
 */
it('reads the decision turn, not the next logged turn, so a snapshot agrees with its own race strip', function (): void {
    $position = CareerPosition::fromArray([
        'year' => 3, 'month' => 10, 'phase' => 'Early', 'turn_index' => 67,
        'field_states' => [], 'field_values' => null,
    ]);

    // A snapshot imported at Senior Early October with only 12 logged turns: `nextTurnToPlay()`
    // answers 13, `decisionTurn()` answers the stored position. The two disagree, which is the case
    // the goal panel used to get wrong.
    $run = cockpitRun([
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'mode' => RunMode::Snapshot,
        'career_position' => $position,
        'career_position_source' => 'imported',
    ], turns: 12, energy: 70);

    $source = (string) file_get_contents(base_path('app/Services/Career/TeamPanelBuilder.php'));

    expect($source)->toContain('$run->decisionTurn()')
        ->and($source)->not->toContain('$run->nextTurnToPlay()');

    // And the panel still composes rows for this run, so the assertion above is not passing on an
    // empty panel.
    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/Cockpit')
            ->where('scenario.objectives', fn (Collection $rows): bool => $rows->isNotEmpty()));
});

it('owes no mandatory calendar to a run that names no scenario', function (): void {
    $run = cockpitRun(['scenario' => null, 'status' => RunStatus::Active], turns: 1, energy: 70);

    // A real baseline mandatory row: scenarioKey() resolves a null scenario to the baseline, so an
    // unguarded obligationSlots() would lend this run a race its Trainer never chose.
    RaceCatalogSlot::factory()->create([
        'scenario_key' => 'ura_finale',
        'year' => 1,
        'month' => 3,
        'half' => 'Early',
        'turn' => 1,
        'title' => 'Baseline Mandatory',
        'tier' => 'G1',
        'distance' => 2000,
        'distance_band' => 'Middle',
        'surface' => 'Turf',
        'is_mandatory' => true,
        'sort_order' => 1,
    ]);

    // Called on the service directly, not through the cockpit: the controller happens to skips this
    // reader when the scenario's `career_goals` panel is off, which is true for the baseline, so a
    // page-level assertion would pass with or without the guard inside the reader. The guard is what
    // protects any future caller, and this is the only shape that tests it.
    $sections = app(TeamPanelBuilder::class)->careerGoalSections($run);

    // The baseline scenario DOES declare the career_goals panel, so without the guard this reader
    // returns its seven mandatory races as this run's obligations.
    expect(ScenarioCaps::caps((string) config('scenarios.baseline')))->not->toBeEmpty()
        ->and($sections['objectives'])->toBe([])
        ->and($sections['alerts'])->toBe([]);

    // And the cockpit itself still renders, with no borrowed row in the objectives rail.
    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('advisor.decision.objectives', 0)
            ->has('scenario.objectives', 0));
});

/*
 * U4: the Cockpit's separate empty and ended branches, crossed with the three run states at zero and
 * one recorded turn. A closed run with no turns is not waiting for a first turn: it keeps the closed
 * outcome, leaves the Training prompt out, and still offers no turn door; the Career result door is
 * the ended rule (D11) and appears only once the career has ended.
 */
it('keeps the empty prompt on an Active run and shows the closed outcome on a zero-turn ended run (U4)', function (): void {
    $active = cockpitRun(['scenario' => 'unity_cup', 'status' => RunStatus::Active], turns: 0);
    $activeOne = cockpitRun(['scenario' => 'unity_cup', 'status' => RunStatus::Active], turns: 1, energy: 70);
    $completed = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Completed], turns: 0);
    $completedOne = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Completed], turns: 1, energy: 70);
    $retired = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Retired], turns: 0);
    $retiredOne = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Retired], turns: 1, energy: 70);

    foreach ([[$active, 0], [$activeOne, 1], [$completed, 0], [$completedOne, 1], [$retired, 0], [$retiredOne, 1]] as [$run, $turns]) {
        $this->get(route('runs.cockpit', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Career/Cockpit')
                ->where('run.status', $run->status->value)
                ->where('header.turn', $turns)
                ->where('header.logged_turns', $turns));
    }

    $source = (string) file_get_contents(base_path('resources/js/pages/Career/Cockpit.vue'));

    // The empty branch is an Active-only state; a closed run prints the summary instead.
    expect($source)->toContain("const empty = computed(() => props.run.status === 'Active' && props.header.turn === 0);")
        ->and($source)->toContain('v-if="!isActive"')
        // The turn doors belong to the Active branch of "Where to go".
        ->and($source)->toMatch('/if \(isActive\.value\) \{\s*links\.push\(\{ label: \'Training decision\', href: props\.run\.training_url \}\);/s')
        ->and($source)->not->toMatch('/const links[^;]*Training decision/s')
        // The closed run keeps its outcome ahead of the doors.
        ->and($source)->toContain("return props.header.turn > 0 ? `Retired at \${turnPhrase.value}` : 'Retired';")
        // A completed run with no logged turn prints the absence phrase, not a bare zero.
        ->and($source)->toContain("v-if=\"props.run.status === 'Completed' && props.header.turn > 0\"");
});

it('gives a zero-turn completed run no fabricated turn, year or energy in the header props (U4)', function (): void {
    $run = cockpitRun(['scenario' => 'ura_finale', 'status' => RunStatus::Completed], turns: 0);

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('header.turn', 0)
            ->where('header.year_label', null)
            ->where('header.energy', null));
});

/*
 * F8: the header primary uses the same ended rule as Where to go, the stepper and the Timeline.
 * Completed and Retired both carry the Career result door; Active never does.
 */
it('gates the header primary on the shared ended rule for both terminal states (F8)', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Career/Cockpit.vue'));
    $headerStart = strpos($source, 'const headAction = computed(');
    expect($headerStart)->not->toBeFalse();
    $header = substr($source, $headerStart, strpos($source, 'const teamStatGrades', $headerStart) - $headerStart);

    expect($header)
        ->toContain('return careerHasEnded(props.run.status)')
        ->toContain("{ label: 'Career result', href: props.run.result_url }")
        ->not->toContain("props.run.status === 'Completed'");

    // Where to go reads the same shared helper; the stepper/Timeline own tests pin the rule.
    expect($source)
        ->toContain('if (careerHasEnded(props.run.status)) {')
        ->not->toContain('a retired one has no result');
});
