<?php

declare(strict_types=1);

use App\Enums\RunStatus;
use App\Enums\TurnEventType;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\TurnEvent;
use App\Models\Umamusume;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * SCREEN-012, the Event Decision (plan §8 D11). The props are asserted here; the rendered copy,
 * the keyboard behaviour, the 44px sweep and the axe scan live in
 * `tests/browser/career-event-decision.spec.ts` (plan §2 convention 2).
 *
 * The load-bearing absences are structural: the advisor holds no event advice, so its prop is a
 * refusal with a reason line and no recommendation; a choice whose row carries no recorded
 * outcome is flagged incomplete; and no score/confidence/total/probability key reaches the page.
 */

function eventDecisionRun(array $runState = [], int $turns = 0): TrainingRun
{
    $run = TrainingRun::factory()->create($runState + [
        'status' => RunStatus::Active,
        'umamusume_id' => Umamusume::factory()->state([
            'name' => 'Rice Shower',
            'name_ja' => 'ライスシャワー',
        ])->create()->id,
    ]);

    for ($turn = 1; $turn <= $turns; $turn++) {
        TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => $turn]);
    }

    return $run;
}

it('renders the event decision page with run, state, events, advisor and write sections', function (): void {
    $run = eventDecisionRun(['scenario' => 'trackblazer'], turns: 2);

    $this->get(route('runs.events.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/EventDecision')
            ->where('run.id', $run->id)
            ->where('run.trainee', 'Rice Shower')
            ->where('run.trainee_ja', 'ライスシャワー')
            ->where('run.scenario_label', 'Trackblazer')
            ->where('run.status_label', 'Active')
            ->where('run.run_url', route('runs.cockpit', $run))
            ->where('run.cockpit_url', route('runs.cockpit', $run))
            ->has('state.stats', 5)
            ->where('state.stats.0.key', 'Speed')
            ->where('state.stats.0.cap', fn (int $cap): bool => $cap > 0)
            ->where('state.meta', fn ($meta): bool => count($meta) === 4)
            ->has('events', 0)
            ->has('known', 0)
            ->where('advisor.recommendation', null)
            ->where('advisor.band', null)
            ->where('advisor.reasons', fn ($reasons): bool => count($reasons) === 1
                && str_contains($reasons[0], 'no event advice'))
            ->where('advisor.alternative', null)
            ->where('advisor.risk', null)
            ->has('write.turns', 2)
            ->has('write.sources', 4)
            ->where('write.sources.0.value', 'Character')
            ->where('write.sources.1.value', 'SupportCard')
            ->where('write.sources.2.value', 'Group')
            ->where('write.sources.3.value', 'Scenario')
            ->where('write.action', route('runs.events.store', $run))
            ->where('empty', fn (?string $empty): bool => is_string($empty) && str_contains($empty, 'No event choices'))
        );
});

it('groups recorded choices by event name with per-choice outcome flags', function (): void {
    $run = eventDecisionRun(['scenario' => 'ura_finale'], turns: 4);

    TurnEvent::create([
        'training_run_id' => $run->id,
        'turn' => 1,
        'event_type' => TurnEventType::Character,
        'source_name' => 'Go Beyond',
        'choice_index' => 0,
        'choice_label' => 'Option A',
        'origin_note' => '+20 Speed, +10 SP',
    ]);

    TurnEvent::create([
        'training_run_id' => $run->id,
        'turn' => 2,
        'event_type' => TurnEventType::Character,
        'source_name' => 'Go Beyond',
        'choice_index' => 1,
        'choice_label' => 'Option B',
    ]);

    TurnEvent::create([
        'training_run_id' => $run->id,
        'turn' => 3,
        'event_type' => TurnEventType::SupportCard,
        'source_name' => 'Kitasan Black',
        'choice_label' => 'Encourage',
        'origin_note' => 'Bond up',
        'support_card_name' => 'Kitasan Black',
    ]);

    $this->get(route('runs.events.decision', $run))
        ->assertInertia(fn (Assert $page) => $page
            ->has('events', 3)
            ->where('events.0.event_type', 'SupportCard')
            ->where('events.0.source_label', 'Support Card')
            ->where('events.0.source_name', 'Kitasan Black')
            ->where('events.0.choice_label', 'Encourage')
            ->where('events.0.outcome_recorded', true)
            ->where('events.1.source_name', 'Go Beyond')
            ->where('events.1.outcome_recorded', false)
            ->where('events.2.outcome_recorded', true)
            ->has('known', 2)
            ->where('known.0.source_name', 'Go Beyond')
            ->has('known.0.choices', 2)
            ->where('known.0.choices.0.label', 'Option A')
            ->where('known.0.choices.0.outcome_recorded', true)
            ->where('known.0.choices.0.outcome', '+20 Speed, +10 SP')
            ->where('known.0.choices.1.label', 'Option B')
            ->where('known.0.choices.1.outcome_recorded', false)
            ->where('known.0.choices.1.outcome', null)
            ->where('known.1.source_name', 'Kitasan Black')
            ->has('known.1.choices', 1)
            ->where('empty', null)
        );
});

it('flags a choice as outcome-incomplete when neither a note nor deltas were recorded', function (): void {
    $run = eventDecisionRun(['scenario' => 'unity_cup'], turns: 2);

    TurnEvent::create([
        'training_run_id' => $run->id,
        'turn' => 1,
        'event_type' => TurnEventType::Scenario,
        'source_name' => 'Team Meeting',
        'choice_label' => 'Drill',
    ]);

    $this->get(route('runs.events.decision', $run))
        ->assertInertia(fn (Assert $page) => $page
            ->where('events.0.choice_label', 'Drill')
            ->where('events.0.outcome_recorded', false)
            ->where('known.0.choices.0.outcome_recorded', false)
        );
});

it('excludes failure and inheritance rows from the event history', function (): void {
    $run = eventDecisionRun(['scenario' => 'trackblazer'], turns: 2);

    TurnEvent::create([
        'training_run_id' => $run->id,
        'turn' => 1,
        'event_type' => TurnEventType::Failure,
        'source_name' => 'Training failed',
        'deltas' => ['penalty_kind' => 'energy', 'recorded' => true],
    ]);

    TurnEvent::create([
        'training_run_id' => $run->id,
        'turn' => 1,
        'event_type' => TurnEventType::Inheritance,
        'source_name' => 'Classic April',
        'choice_label' => 'Blue Speed ★★★',
    ]);

    TurnEvent::create([
        'training_run_id' => $run->id,
        'turn' => 2,
        'event_type' => TurnEventType::Group,
        'source_name' => 'Group Training',
        'choice_label' => 'Join',
        'origin_note' => 'Fans +100',
    ]);

    $this->get(route('runs.events.decision', $run))
        ->assertInertia(fn (Assert $page) => $page
            ->has('events', 1)
            ->where('events.0.event_type', 'Group')
            ->has('known', 1)
        );
});

it('stores a recorded choice through the TurnEvent mechanism with the originating note', function (): void {
    $run = eventDecisionRun(['scenario' => 'ura_finale'], turns: 3);

    $this->post(route('runs.events.store', $run), [
        'turn' => 2,
        'event_type' => 'Character',
        'source_name' => 'Go Beyond',
        'choice_index' => 1,
        'choice_label' => 'Option B',
        'support_card_name' => null,
        'bond_delta' => null,
        'origin_note' => '+30 Energy, +10 Mood',
    ])
        ->assertRedirect(route('runs.events.decision', $run))
        ->assertSessionHas('status', 'Event choice recorded.');

    $event = TurnEvent::query()
        ->where('training_run_id', $run->id)
        ->firstOrFail();

    expect($event->event_type)->toBe(TurnEventType::Character)
        ->and($event->source_name)->toBe('Go Beyond')
        ->and($event->choice_index)->toBe(1)
        ->and($event->choice_label)->toBe('Option B')
        ->and($event->origin_note)->toBe('+30 Energy, +10 Mood')
        ->and($event->turn)->toBe(2);
});

it('rejects an unknown source type in the event write', function (): void {
    $run = eventDecisionRun(['scenario' => 'ura_finale'], turns: 1);

    $this->post(route('runs.events.store', $run), [
        'turn' => 1,
        'event_type' => 'Random',
        'source_name' => 'Go Beyond',
        'choice_label' => 'Option A',
    ])->assertInvalid(['event_type']);
});

it('requires a turn, an event name and a choice label', function (): void {
    $run = eventDecisionRun(['scenario' => 'ura_finale'], turns: 1);

    $this->post(route('runs.events.store', $run), [
        'event_type' => 'Character',
        'source_name' => '',
        'choice_label' => '',
    ])->assertInvalid(['turn', 'source_name', 'choice_label']);
});

it('carries no score, confidence, total or probability key anywhere in the props', function (): void {
    $run = eventDecisionRun(['scenario' => 'trackblazer'], turns: 1);

    $this->get(route('runs.events.decision', $run))
        ->assertInertia(fn (Assert $page) => $page
            ->where('advisor', fn ($a): bool => ! isset($a['score']) && ! isset($a['confidence']) && ! isset($a['total']))
            ->where('events', fn ($events): bool => collect($events)->every(fn ($e) => ! isset($e['score']) && ! isset($e['confidence']) && ! isset($e['total']) && ! isset($e['probability'])))
            ->where('known', fn ($known): bool => collect($known)->every(fn ($k) => ! isset($k['score']) && ! isset($k['confidence']) && ! isset($k['total']) && ! isset($k['probability'])))
        );
});

it('reports a no-turn run in the state section without a zero stat', function (): void {
    $run = eventDecisionRun(['scenario' => 'ura_finale'], turns: 0);

    $this->get(route('runs.events.decision', $run))
        ->assertInertia(fn (Assert $page) => $page
            ->where('state.stats.0.current', null)
            ->where('state.stats.0.target', null)
            ->where('state.meta.0.value', null)
            ->has('write.turns', 0)
        );
});

it('carries the run position for the turn prefill, and prefills the turn after the last logged one', function (): void {
    // R7-32. The Events form prefilled `68` on a run whose latest logged turn was 67 while the
    // Timeline labelled the same run `67`, so the two halves of one convention printed neighbouring
    // numbers. Both read `nextTurn`/`latestLoggedTurn` from
    // `resources/js/lib/career/turnDisplay.ts` now; this pins the payload half the form derives from,
    // and the position a run with nothing logged falls back to - the case where an empty log used to
    // send a Senior snapshot's first event back to Junior January.
    $snapshot = eventDecisionRun([
        'scenario' => 'ura_finale',
        'career_position' => ['year' => 3, 'month' => 10, 'phase' => 'Early', 'turn_index' => 67],
    ], turns: 0);

    $this->get(route('runs.events.decision', $snapshot))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('run.career_position.turn_index', 67)
            ->where('run.career_position.month', 10)
            ->where('run.career_position.phase', 'Early')
            ->has('write.turns', 0));

    $logged = eventDecisionRun(['scenario' => 'ura_finale'], turns: 3);

    $this->get(route('runs.events.decision', $logged))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('run.career_position.turn_index', 3)
            ->where('write.turns.2.turn', 3));
});

it('ships the turn the form opens on, one past the last logged (R7-32)', function (): void {
    // The prefill is now the server's own number (`TrainingRun::nextTurnNumber()`), not a browser
    // re-derivation of it. That matters because the browser version was a SECOND implementation and
    // drifted: it dropped the `+1` on the position branch, so a snapshot standing at turn 67 prefilled
    // 67 here while TrainingDetail opened at 68. (Review findings 1 and 4 on dba72d62.)
    $run = eventDecisionRun(turns: 3);

    // The snapshot state the drift broke: a stored position with no complete turn entry.
    $positioned = eventDecisionRun();
    $positioned->update(['career_position' => [
        'year' => 3, 'month' => 10, 'phase' => 'Early', 'turn_index' => 67,
    ]]);

    $this->get(route('runs.events.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // Three logged turns, so the next entry lands on four.
            ->where('write.prefill_turn', 4)
            // And the same number TrainingDetail sends from the same owner.
            ->where('write.prefill_turn', $run->nextTurnNumber()));

    // The position branch: 68, not 67. A form that prefilled 67 would name the turn the snapshot
    // already recorded, and would disagree with TrainingDetail on the same run.
    $this->get(route('runs.events.decision', $positioned))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('write.prefill_turn', 68));
});

it('clears the bond change on a recorded event and keeps it on refusal or unconfirmed reply (U6)', function (): void {
    $source = (string) file_get_contents(resource_path('js/pages/Career/EventDecision.vue'));

    // The bond change is a per-event outcome like the note: the onSuccess block resets it beside
    // the four fields it already cleared. Left behind, a nullable integer would ride onto the next
    // event recorded with a blank field and the server would store the old value.
    $successStart = strpos($source, 'onSuccess: () => {');
    expect($successStart)->not->toBeFalse();

    $successEnd = strpos($source, 'onHttpException: markUnconfirmed', $successStart);
    expect($successEnd)->not->toBeFalse();

    $onSuccess = substr($source, $successStart, $successEnd - $successStart);

    // Only the success handler settles the draft, and only with `'confirmed'`: a validation refusal
    // (no success callback), an unconfirmed transport/lost-reply reply (markUnconfirmed) and a
    // cancel all keep the entered value. The clearing rule itself lives in
    // `resources/js/lib/career/eventDecisionOutcome.ts` and is proved by
    // tests/Unit/career-event-decision-outcome.test.mjs.
    expect($onSuccess)
        ->toContain("Object.assign(form, settledChoiceDraft(currentChoiceDraft(), 'confirmed'));")
        ->not->toContain("'unconfirmed'")
        ->and(substr_count($source, 'settledChoiceDraft('))->toBe(1);

    $outcome = (string) file_get_contents(resource_path('js/lib/career/eventDecisionOutcome.ts'));
    expect($outcome)->toContain('if (outcome !== \'confirmed\')')
        ->and($outcome)->toContain("bond_delta: '',");

    $draftStart = strpos($source, 'const currentChoiceDraft = (): ChoiceDraft => ({');
    expect($draftStart)->not->toBeFalse();
    $draft = substr($source, $draftStart, $successStart - $draftStart);
    expect($draft)->toContain('bond_delta: form.bond_delta,');
});
