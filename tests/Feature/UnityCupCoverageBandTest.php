<?php

declare(strict_types=1);

use App\Enums\RosterDistance;
use App\Enums\TurnEventType;
use App\Models\RosterMember;
use App\Models\ScenarioSlot;
use App\Models\TrainingRun;
use Database\Seeders\ScenarioSlotSeeder;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * Unity Cup coverage band four: source-level boundaries that existing feature coverage did not
 * prove as one discriminating path. Each case names the production change that must break it.
 */

it('keeps a roster member after an independent reload read', function (): void {
    // Fails if roster.store stops persisting the member, or runs.team stops reading persisted rows.
    $run = TrainingRun::factory()->create(['scenario' => 'unity_cup']);

    $this->post(route('runs.roster.store', $run), [
        'name' => 'Tokai Teio',
        'grade' => 'A',
        'distance_assignment' => 'Medium',
        'is_ace' => true,
    ])
        ->assertRedirect(route('runs.team', $run))
        ->assertSessionHasNoErrors();

    $this->get(route('runs.team', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/TeamEdit')
            ->has('roster.members', 1)
            ->where('roster.members.0.name', 'Tokai Teio'));

    $member = RosterMember::query()
        ->where('training_run_id', $run->id)
        ->sole();

    expect($member->name)->toBe('Tokai Teio')
        ->and($member->grade)->toBe('A')
        ->and($member->distance_assignment)->toBe(RosterDistance::Medium)
        ->and($member->is_ace)->toBeTrue();
});

it('keeps exactly one ACE in each distance after refusing a duplicate', function (): void {
    // Fails if the ACE guard is missing, becomes global instead of per-distance, or a refused
    // write still changes the persisted roster.
    $run = TrainingRun::factory()->create(['scenario' => 'unity_cup']);

    $this->post(route('runs.roster.store', $run), [
        'name' => 'Medium ACE',
        'distance_assignment' => 'Medium',
        'is_ace' => true,
    ])
        ->assertRedirect(route('runs.team', $run))
        ->assertSessionHasNoErrors();

    $this->post(route('runs.roster.store', $run), [
        'name' => 'Second Medium ACE',
        'distance_assignment' => 'Medium',
        'is_ace' => true,
    ])->assertSessionHasErrors('distance_assignment');

    $this->post(route('runs.roster.store', $run), [
        'name' => 'Long ACE',
        'distance_assignment' => 'Long',
        'is_ace' => true,
    ])
        ->assertRedirect(route('runs.team', $run))
        ->assertSessionHasNoErrors();

    $members = RosterMember::query()
        ->where('training_run_id', $run->id)
        ->orderBy('position')
        ->get();

    expect($members)->toHaveCount(2)
        ->and($members->pluck('name')->all())->toBe(['Medium ACE', 'Long ACE'])
        ->and($members->map(fn (RosterMember $member): ?string => $member->distance_assignment?->value)->all())
        ->toBe(['Medium', 'Long'])
        ->and($members->map(fn (RosterMember $member): bool => $member->is_ace)->all())
        ->toBe([true, true]);
});

it('keeps an explicitly selected Team Rank against conflicting source data', function (): void {
    // Fails if runs.update derives or overwrites the selected rank from the turn event, or if the
    // independent cockpit read does not use the stored selection.
    $run = TrainingRun::factory()->create(['scenario' => 'unity_cup']);

    $event = $run->turnEvents()->create([
        'turn' => 3,
        'event_type' => TurnEventType::Scenario,
        'source_name' => 'Unity Training',
        'deltas' => ['rank' => 'B'],
    ]);

    $this->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'status' => $run->status->value,
        'team_rank' => 'A',
    ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $reloadedRun = TrainingRun::query()->findOrFail($run->id);
    $reloadedEvent = $run->turnEvents()->findOrFail($event->id);

    expect($reloadedRun->team_rank)->toBe('A')
        ->and($reloadedRun->latestTeamRank()?->rank)->toBe('A')
        ->and($reloadedEvent->source_name)->toBe('Unity Training')
        ->and(data_get($reloadedEvent->deltas, 'rank'))->toBe('B');

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('scenario.team.rank', 'A')
            ->where('header.values.team_rank', 'A'));
});

it('reports an event-sourced Team Rank and its source when no rank is stored', function (): void {
    // Fails if TrainingRun::latestTeamRank() stops falling back to
    // TurnEvent::teamRankPayload() for an empty team_rank column, or if the cockpit stops
    // reporting that resolved event rank.
    $run = TrainingRun::factory()->create(['scenario' => 'unity_cup']);

    $event = $run->turnEvents()->create([
        'turn' => 3,
        'event_type' => TurnEventType::Scenario,
        'source_name' => 'Unity Training',
        'deltas' => ['rank' => 'B'],
    ]);

    $reloadedRun = TrainingRun::query()->findOrFail($run->id);
    $reloadedEvent = $run->turnEvents()->findOrFail($event->id);

    expect($reloadedRun->team_rank)->toBeNull()
        ->and($reloadedRun->latestTeamRank()?->rank)->toBe('B')
        ->and($reloadedEvent->source_name)->toBe('Unity Training')
        ->and(data_get($reloadedEvent->deltas, 'rank'))->toBe('B');

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('scenario.team.rank', 'B')
            ->where('header.values.team_rank', 'B'));

    $this->get(route('runs.events.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('events.0.source_name', 'Unity Training'));
});

it('seeds the exact five sourced Unity Cup slots in order with complete provenance', function (): void {
    // Fails if the seeder changes a slot identity, calendar position, order, or any provenance field.
    $this->seed(ScenarioSlotSeeder::class);

    $slots = ScenarioSlot::query()
        ->where('scenario_key', 'unity_cup')
        ->where('kind', 'team_race')
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    expect($slots)->toHaveCount(5)
        ->and($slots->pluck('source_key')->all())
        ->toBe(['round_1', 'round_2', 'round_3', 'round_4', 'finals'])
        ->and($slots->pluck('slot_label')->all())
        ->toBe(['Round 1', 'Round 2', 'Round 3', 'Round 4', 'Finals'])
        ->and($slots->pluck('title')->all())
        ->toBe([
            'Team Race Round 1',
            'Team Race Round 2',
            'Team Race Round 3',
            'Team Race Round 4',
            'Unity Cup Finals',
        ])
        ->and($slots->pluck('month')->all())->toBe([12, 6, 12, 6, 12])
        ->and($slots->pluck('half')->all())->toBe(['Late', 'Late', 'Late', 'Late', 'Late'])
        ->and($slots->pluck('sort_order')->all())->toBe([0, 1, 2, 3, 4]);

    $provenance = $slots->map(fn (ScenarioSlot $slot): array => [
        'source_key' => $slot->source_key,
        'source_url' => $slot->source_url,
        'snapshot_path' => $slot->snapshot_path,
        'fetched_at' => $slot->fetched_at?->utc()->format('Y-m-d\\TH:i:s\\Z'),
        'source_timezone' => $slot->source_timezone,
    ])->all();

    expect($provenance)->toBe([
        [
            'source_key' => 'round_1',
            'source_url' => 'https://gametora.com/umamusume/unity-cup',
            'snapshot_path' => 'database/seeders/data/unity-cup-team-races.json',
            'fetched_at' => '2026-11-25T00:00:00Z',
            'source_timezone' => 'Asia/Tokyo',
        ],
        [
            'source_key' => 'round_2',
            'source_url' => 'https://gametora.com/umamusume/unity-cup',
            'snapshot_path' => 'database/seeders/data/unity-cup-team-races.json',
            'fetched_at' => '2026-11-25T00:00:00Z',
            'source_timezone' => 'Asia/Tokyo',
        ],
        [
            'source_key' => 'round_3',
            'source_url' => 'https://gametora.com/umamusume/unity-cup',
            'snapshot_path' => 'database/seeders/data/unity-cup-team-races.json',
            'fetched_at' => '2026-11-25T00:00:00Z',
            'source_timezone' => 'Asia/Tokyo',
        ],
        [
            'source_key' => 'round_4',
            'source_url' => 'https://gametora.com/umamusume/unity-cup',
            'snapshot_path' => 'database/seeders/data/unity-cup-team-races.json',
            'fetched_at' => '2026-11-25T00:00:00Z',
            'source_timezone' => 'Asia/Tokyo',
        ],
        [
            'source_key' => 'finals',
            'source_url' => 'https://gametora.com/umamusume/unity-cup',
            'snapshot_path' => 'database/seeders/data/unity-cup-team-races.json',
            'fetched_at' => '2026-11-25T00:00:00Z',
            'source_timezone' => 'Asia/Tokyo',
        ],
    ]);
});
