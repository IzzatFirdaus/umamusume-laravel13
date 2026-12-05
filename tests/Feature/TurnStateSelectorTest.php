<?php

declare(strict_types=1);

use App\Models\TrainingRun;
use App\Models\TurnEntry;
use Illuminate\Support\Facades\DB;

/*
 * The three run-state readers the cockpit and the write boundary share must answer the same
 * question whatever state the relation is in: nothing loaded, fully loaded, loaded before a
 * concurrent write, or filtered by a caller. `effectiveLatestTurn()` is the selector; a stale
 * loaded collection must not change which row is "live", and must not add queries.
 */

function queryCount(Closure $body): int
{
    $count = 0;
    DB::listen(function () use (&$count): void {
        $count++;
    });

    $body();

    return $count;
}

it('resolves the live turn with nothing loaded, in one query', function (): void {
    $run = TrainingRun::factory()->create();
    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1, 'speed' => 100]);
    $live = TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 2, 'speed' => 200]);

    $loaded = $run->effectiveLatestTurn();

    expect($loaded?->id)->toBe($live->id)
        ->and($loaded?->speed)->toBe(200)
        ->and(queryCount(fn () => $run->effectiveLatestTurn()))->toBe(1);
});

it('resolves the live turn from a fully loaded relation without querying', function (): void {
    $run = TrainingRun::factory()->create();
    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1, 'speed' => 100]);
    $live = TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 2, 'speed' => 200]);
    $run->load('turnEntries');

    expect($run->effectiveLatestTurn()?->id)->toBe($live->id)
        ->and(queryCount(fn () => $run->effectiveLatestTurn()))->toBe(0);
});

it('keeps the scenario and next-turn answers equal across relation states', function (): void {
    $run = TrainingRun::factory()->create(['scenario' => 'unity_cup']);

    $unloaded = [$run->canChangeScenario(), $run->nextTurnNumber()];
    $run->load('turnEntries');
    $loaded = [$run->canChangeScenario(), $run->nextTurnNumber()];

    expect($loaded)->toBe($unloaded);

    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1, 'speed' => 100]);
    $run->load('turnEntries');

    // The loaded collection now carries a turn, so both readers see the run as committed and the
    // next number moves past it, exactly as the unloaded path answers.
    expect($run->canChangeScenario())->toBeFalse()
        ->and($run->nextTurnNumber())->toBe(2);
});
