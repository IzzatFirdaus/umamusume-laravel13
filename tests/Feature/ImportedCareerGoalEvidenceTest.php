<?php

declare(strict_types=1);

use App\Enums\RaceEntryStatus;
use App\Enums\RunMode;
use App\Enums\RunStatus;
use App\Enums\TraineeGoalType;
use App\Models\CharacterCard;
use App\Models\RaceCatalogSlot;
use App\Models\RaceEntry;
use App\Models\Skill;
use App\Models\TraineeGoal;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\TurnEvent;
use App\Models\Umamusume;
use App\Services\Career\CareerGoalEvidence;
use Database\Seeders\RosyDreamsRiceShowerSeeder;

/**
 * One snapshot and three Senior results: earlier clearance must not fabricate race or stat rows.
 *
 * @return array{TrainingRun, array<int, TraineeGoal>, array<int, RaceCatalogSlot>}
 */
function importedGoalFixture(): array
{
    $trainee = Umamusume::factory()->create(['name' => 'Rice Shower']);
    $card = CharacterCard::factory()->create(['umamusume_id' => $trainee->id, 'card_id' => 103001]);
    $run = TrainingRun::factory()->create([
        'umamusume_id' => $trainee->id,
        'character_card_id' => $card->id,
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'mode' => RunMode::Snapshot,
        'import_source' => 'docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md (Run Rosy Dreams Rice Shower)',
        'career_position' => ['year' => 3, 'month' => 10, 'phase' => 'Early', 'turn_index' => 67],
        'career_position_source' => 'imported',
    ]);
    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 67, 'sp' => 173]);

    $schedule = [
        12 => ['Junior Make Debut', 0, null],
        30 => ['Spring Stakes', 5, 201001],
        34 => ['Tokyo Yushun (Japanese Derby)', 5, 101001],
        44 => ['Kikuka Sho', 3, 101501],
        54 => ['Nikkei Sho', 3, 201101],
        56 => ['Tenno Sho (Spring)', 1, 100601],
        60 => ['Takarazuka Kinen', 3, 101201],
        72 => ['Arima Kinen', 1, 102301],
    ];
    $goals = [];
    $slots = [];

    foreach ($schedule as $turn => [$title, $placing, $raceId]) {
        $year = intdiv($turn - 1, 24) + 1;
        $withinYear = (($turn - 1) % 24) + 1;
        $slot = RaceCatalogSlot::factory()->create([
            'title' => $title,
            'race_id' => $raceId,
            'year' => $year,
            'turn' => $withinYear,
            'month' => intdiv($withinYear + 1, 2),
            'half' => $withinYear % 2 === 0 ? 'Late' : 'Early',
            'is_mandatory' => $turn === 12,
            'fans_needed' => null,
        ]);
        $slots[$turn] = $slot;
        $goals[$turn] = TraineeGoal::factory()->create([
            'umamusume_id' => $trainee->id,
            'race_catalog_slot_id' => $slot->id,
            'goal_type' => $placing === 0 ? TraineeGoalType::Participate : TraineeGoalType::Placement,
            'required_placement' => $placing,
            'career_year' => $year,
            'turn' => $turn,
            'source_order' => count($goals) + 1,
        ]);

        if (in_array($turn, [54, 56, 60, 72], true)) {
            RaceEntry::factory()->create([
                'training_run_id' => $run->id,
                'race_catalog_slot_id' => $slot->id,
                'status' => $turn === 72 ? RaceEntryStatus::Scheduled : RaceEntryStatus::Completed,
                'placement' => $turn === 56 ? 1 : null,
            ]);
        }
    }

    return [$run, $goals, $slots];
}

it('clears Debut and seven past goals across both panels without rewriting history', function (): void {
    [$run] = importedGoalFixture();
    $before = $run->raceEntries()->get()->toArray();
    $page = $this->get(route('runs.cockpit', $run))->assertOk();
    $advisor = collect($page->inertiaProps('advisor.decision.objectives'))->firstWhere('label', 'Junior Make Debut');
    $goals = collect($page->inertiaProps('scenario.objectives'))->firstWhere('group', 'Trainee goals');

    expect($advisor['state'])->toBe('completed')
        ->and($advisor['title'])->toContain('Completed (inferred)')
        ->and($advisor['source'])->toContain('Rice Shower Unity Cup screenshot report')
        ->and($goals['summary'])->toBe('Goals Achieved 7 of 8')
        ->and(collect($goals['rows'])->where('state', 'completed'))->toHaveCount(7)
        ->and($goals['rows'][0]['evidence_label'])->toBe('Completed (inferred)')
        ->and($goals['rows'][4]['evidence_label'])->toBe('Completed (report)')
        ->and($goals['rows'][7]['state'])->toBe('upcoming')
        ->and($run->raceEntries()->get()->toArray())->toBe($before)
        ->and($run->turnEntries()->count())->toBe(1)
        ->and($run->turnEntries()->sole()->sp)->toBe(173)
        ->and($run->turnEvents()->count())->toBe(0);
});

it('keeps the imported Rice Shower turn aligned across Cockpit and Timeline without filling earlier turns', function (): void {
    [$run] = importedGoalFixture();
    $cockpit = $this->get(route('runs.cockpit', $run))->assertOk();
    $timeline = $this->get(route('runs.timeline', $run))->assertOk();
    $turns = collect($timeline->inertiaProps('entries'))->where('kind', 'turn')->pluck('turn');

    expect($cockpit->inertiaProps('header.turn'))->toBe(67)
        ->and($cockpit->inertiaProps('header.logged_turns'))->toBe(1)
        ->and($cockpit->inertiaProps('header.next_turn_to_play'))->toBe(68)
        ->and($timeline->inertiaProps('origin.imported'))->toBeTrue()
        ->and($timeline->inertiaProps('origin.turn'))->toBe(67)
        ->and($turns->all())->toBe([67]);
});

it('restores earlier goals and round wins at their dates while keeping Arima in December', function (): void {
    [$run] = importedGoalFixture();
    $entries = collect($this->get(route('runs.timeline', $run))->assertOk()->inertiaProps('entries'));
    $inferred = $entries->where('kind', 'goal');

    expect($entries)->toHaveCount(13)
        ->and($inferred->pluck('turn')->all())->toBe([12, 30, 34, 44])
        ->and($inferred->pluck('result')->unique()->all())->toBe(['Completed (inferred)'])
        ->and($inferred->pluck('actual')->filter())->toBeEmpty()
        ->and($entries->where('kind', 'scenario')->pluck('turn')->all())->toBe([24, 36, 48, 60])
        ->and($entries->where('kind', 'scenario')->pluck('result')->unique()->all())->toBe(['Won (report)'])
        ->and($entries->where('kind', 'race')->pluck('turn')->all())->toBe([54, 56, 60, 72])
        ->and($entries->last()['result'])->toBe(RaceEntryStatus::Scheduled->label())
        ->and($entries->last()['position'])->toBe('Senior · Late Dec')
        ->and($entries->last()['date_basis'])->toBe('Calendar date')
        ->and($entries->where('kind', 'turn')->pluck('turn')->all())->toBe([67]);
});

it('does not infer clearance for an arbitrary advanced snapshot', function (): void {
    [$run, $goals] = importedGoalFixture();
    $run->update(['import_source' => 'Another snapshot']);

    expect(CareerGoalEvidence::forGoal($run, $goals[12]))->toBeNull()
        ->and(CareerGoalEvidence::timelineRows($run))->toBe([]);

    $advisor = collect($this->get(route('runs.cockpit', $run))->assertOk()
        ->inertiaProps('advisor.decision.objectives'))->firstWhere('label', 'Junior Make Debut');

    expect($advisor['state'])->not->toBe('completed');
});

it('compares goal deadlines with the same absolute clock as the decision turn', function (): void {
    $run = TrainingRun::factory()->create([
        'scenario' => 'unity_cup',
        'mode' => RunMode::Snapshot,
        'career_position' => ['year' => 1, 'month' => 7, 'phase' => 'Early', 'turn_index' => 13],
        'career_position_source' => 'imported',
    ]);
    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 13]);
    RaceCatalogSlot::factory()->debut()->create();
    $advisor = collect($this->get(route('runs.cockpit', $run))->assertOk()
        ->inertiaProps('advisor.decision.objectives'))->firstWhere('label', 'Junior Make Debut');

    expect($advisor['state'])->toBe('not_reached')
        ->and($advisor['due_turn'])->toBe(12);
});

it('honors contradictory goal and round results over the imported report', function (): void {
    [$run, $goals, $slots] = importedGoalFixture();
    $run->raceEntries()->where('race_catalog_slot_id', $slots[54]->id)->update(['placement' => 8]);
    $run->preseasonRounds()->create(['round' => 2, 'outcome' => 'LOSS']);

    expect(CareerGoalEvidence::forGoal($run, $goals[54]))->toBeNull();

    $page = $this->get(route('runs.cockpit', $run))->assertOk();
    $goalsPanel = collect($page->inertiaProps('scenario.objectives'))->firstWhere('group', 'Trainee goals');
    $entries = collect($this->get(route('runs.timeline', $run))->assertOk()->inertiaProps('entries'));

    expect($goalsPanel['summary'])->toBe('Goals Achieved 6 of 8')
        ->and($entries->firstWhere('key', 'reported-team-round-2')['result'])->toBe('Lost (recorded)')
        ->and($entries->firstWhere('turn', 54)['result'])->toContain('8th');
});

it('does not count an unfinished or declined race as a completed obligation', function (RaceEntryStatus $status): void {
    [$run, $goals, $slots] = importedGoalFixture();
    $run->update(['import_source' => null]);
    RaceEntry::factory()->create([
        'training_run_id' => $run->id,
        'race_catalog_slot_id' => $slots[12]->id,
        'status' => $status,
    ]);
    $advisor = collect($this->get(route('runs.cockpit', $run))->assertOk()
        ->inertiaProps('advisor.decision.objectives'))->firstWhere('label', 'Junior Make Debut');

    expect($advisor['state'])->not->toBe('completed');
})->with([RaceEntryStatus::Entered, RaceEntryStatus::Scheduled, RaceEntryStatus::Skipped, RaceEntryStatus::NotOffered]);

it('retains events without turn snapshots and leaves undated races undated', function (): void {
    [$run] = importedGoalFixture();
    $event = TurnEvent::factory()->create(['training_run_id' => $run->id, 'turn' => 40]);
    $race = RaceEntry::factory()->create(['training_run_id' => $run->id, 'status' => RaceEntryStatus::Completed]);
    $entries = collect($this->get(route('runs.timeline', $run))->assertOk()->inertiaProps('entries'));

    expect($entries->firstWhere('key', 'event-'.$event->id)['turn'])->toBe(40)
        ->and($entries->firstWhere('key', 'race-'.$race->id)['turn'])->toBeNull()
        ->and($entries->last()['position'])->toBe('Date not recorded')
        ->and($run->turnEntries()->count())->toBe(1);
});

it('preserves the existing import and Trainer edits when the seeder is rerun', function (): void {
    [$run] = importedGoalFixture();
    $run->update(['notes' => 'Trainer note: preserve my changes.']);
    $event = TurnEvent::factory()->create(['training_run_id' => $run->id, 'turn' => 66, 'choice_label' => 'My recorded choice']);
    $skill = Skill::factory()->create();
    $run->skills()->attach($skill->id, ['status' => 'Acquired', 'turn_acquired' => 66]);
    $before = $run->raceEntries()->get()->toArray();

    $this->seed(RosyDreamsRiceShowerSeeder::class);

    expect(TrainingRun::where('import_source', $run->import_source)->sole()->id)->toBe($run->id)
        ->and($run->refresh()->notes)->toBe('Trainer note: preserve my changes.')
        ->and($run->raceEntries()->get()->toArray())->toBe($before)
        ->and($run->turnEntries()->sole()->turn)->toBe(67)
        ->and($run->turnEvents()->sole()->id)->toBe($event->id)
        ->and($run->skills()->sole()->id)->toBe($skill->id);
});

it('requires the exact linked objective before attributing imported clearance', function (): void {
    [$run, $goals, $slots] = importedGoalFixture();
    $goal = $goals[54];
    expect(CareerGoalEvidence::forGoal($run, $goal)['kind'])->toBe('reported');

    foreach ([
        ['career_year' => 2],
        ['turn' => 56],
        ['required_placement' => 1],
        ['goal_type' => TraineeGoalType::Participate],
        ['race_catalog_slot_id' => null],
    ] as $change) {
        expect(CareerGoalEvidence::forGoal($run, (clone $goal)->fill($change)))->toBeNull();
    }

    foreach ([['race_id' => 100601], ['title' => 'Another race'], ['turn' => 7], ['half' => 'Early']] as $change) {
        $goal->setRelation('raceCatalogSlot', (clone $slots[54])->fill($change));
        expect(CareerGoalEvidence::forGoal($run, $goal))->toBeNull();
    }

    $slots[30]->update(['title' => 'Another race']);
    expect(collect(CareerGoalEvidence::timelineRows($run))->where('turn', 30))->toBeEmpty();
});
