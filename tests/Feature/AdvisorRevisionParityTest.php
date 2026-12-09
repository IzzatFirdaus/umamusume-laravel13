<?php

declare(strict_types=1);

use App\Models\TrainingRun;
use App\Models\TurnEntry;
use Illuminate\Support\Facades\Http;

/*
 * Cockpit `advisor_revision` and the analysis endpoint's `career_revision` must be the same
 * authoritative value (ADR-0038), and under ADR-0027 corrections the original and the correction
 * share a `turn` number — so "highest turn" alone can select the superseded row. These cases pin
 * parity across the state shapes where that mistake would show, and pin that a correction actually
 * moves the revision (the live row changed) rather than echoing the row it replaced.
 */

/**
 * Append a correction for $original at the same turn and supersede the original, the way
 * TrainingRun::updateTurn writes it (ADR-0027): a new row, the old one pointed at it.
 *
 * @param  array<string, mixed>  $attributes
 */
function correctTurn(TrainingRun $run, TurnEntry $original, array $attributes = []): TurnEntry
{
    $correction = TurnEntry::factory()->create(array_merge([
        'training_run_id' => $run->id,
        'turn' => $original->turn,
        'corrected_from' => $original->id,
        'superseded_by' => null,
    ], $attributes));

    $original->forceFill(['superseded_by' => $correction->id])->save();

    return $correction;
}

it('agrees with the analysis endpoint on the revision for every correction shape', function (): void {
    config(['advisor_ai.enabled' => true, 'advisor_ai.embeddings.enabled' => false]);
    Http::fake();

    $shapes = [
        'no recorded turns' => fn (TrainingRun $run) => null,
        'an ordinary recorded turn' => function (TrainingRun $run) {
            TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1, 'energy' => 55]);

            return null;
        },
        'the latest turn corrected' => function (TrainingRun $run) {
            $original = TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1, 'energy' => 55]);

            return correctTurn($run, $original, ['energy' => 40]);
        },
        'several successive corrections on one turn' => function (TrainingRun $run) {
            $original = TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1, 'energy' => 55]);
            $first = correctTurn($run, $original, ['energy' => 50]);

            return correctTurn($run, $first, ['energy' => 45]);
        },
        'an earlier turn corrected while a later turn stands' => function (TrainingRun $run) {
            $first = TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1, 'energy' => 55]);
            $second = TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 2, 'energy' => 60]);
            correctTurn($run, $first, ['energy' => 30]);

            return $second;
        },
    ];

    foreach ($shapes as $label => $shape) {
        $run = TrainingRun::factory()->create(['scenario' => 'unity_cup']);
        $shape($run);

        /** @var array{props: array<string, mixed>} $page */
        $page = $this->get(route('runs.cockpit', $run))->viewData('page');
        $cockpit = $page['props']['advisor_revision'];
        $analysis = $this->get(route('runs.advisor-analysis', $run))->json('career_revision');

        // Parity is the contract: both endpoints resolve the same effective live row. The
        // "moves on correction" case below is what proves the shared row is the live one.
        expect($cockpit)->not->toBeNull("$label: cockpit revision is present")
            ->and($analysis)->not->toBeNull("$label: analysis revision is present")
            ->and($cockpit)->toBe($analysis, "$label: cockpit and analysis agree");
    }
});

it('moves the revision when the live row of a turn changes, and holds it when nothing does', function (): void {
    config(['advisor_ai.enabled' => true, 'advisor_ai.embeddings.enabled' => false]);
    Http::fake();

    $run = TrainingRun::factory()->create(['scenario' => 'unity_cup']);
    $original = TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1, 'energy' => 55]);

    $revision = function (TrainingRun $run): mixed {
        /** @var array{props: array<string, mixed>} $page */
        $page = $this->get(route('runs.cockpit', $run))->viewData('page');

        return $page['props']['advisor_revision'];
    };

    $before = $revision($run);

    // Unchanged state: the revision is a pure function of the run, so it is stable.
    expect($revision($run))->toBe($before);

    correctTurn($run, $original, ['energy' => 20]);

    // The correction changed the live row, so the revision must move with it. The superseded
    // original is history; a reader that picked it would echo `$before` here.
    expect($revision($run))->not->toBe($before);
});

it('does not let a stale loaded relation bypass the scenario immutability boundary', function (): void {
    $run = TrainingRun::factory()->create(['scenario' => 'unity_cup']);

    // Load the (empty) collection, then write a turn through a second instance so the loaded
    // collection is stale. The write boundary must still see the row and refuse the change.
    $run->load('turnEntries');
    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1, 'energy' => 55]);

    $run->scenario = 'free';

    expect(fn (): mixed => $run->save())->toThrow(RuntimeException::class, 'Cannot change scenario on run');
});
