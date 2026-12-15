<?php

declare(strict_types=1);

use App\Enums\RaceEntryStatus;
use App\Models\CharacterCard;
use App\Models\RaceCatalogSlot;
use App\Models\RosterMember;
use App\Models\Skill;
use App\Models\SupportCard;
use App\Models\TrainingRun;
use App\Models\Umamusume;
use Database\Seeders\RosyDreamsRiceShowerSeeder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * §1.9 of `docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md` records 17 named team members plus the
 * trainee, and ADR-0039 makes that recorded roster the Cockpit's authoritative read-out.
 *
 * The seeder wrote none of them. Every `db:seed` therefore deleted the run (cascading the roster
 * with it) and rebuilt a team whose members the report had just named, so the team screen fell
 * back to "No team roster has been recorded" and the only copy of those 18 rows was the live
 * database. These cases pin the reproduction: a fresh seed writes exactly the §1.9 roster, and a
 * second seed leaves it at 18 rather than doubling it or emptying it.
 */
const ROSY_SOURCE = 'docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md (Run Rosy Dreams Rice Shower)';

beforeEach(function (): void {
    // The seeder binds concrete catalog rows rather than resolving by name, so the fixture
    // materialises exactly the ones the Rosy run names: her trainee, the [Rosy Dreams] card, the
    // two Legacy parents, the eleven owned skills and the five scheduled race slots. Anything not
    // created here is an id the seeder would fail to find.
    foreach ([30, 4, 8] as $umamusumeId) {
        if (Umamusume::find($umamusumeId) === null) {
            Umamusume::factory()->create(['id' => $umamusumeId]);
        }
    }

    if (CharacterCard::find(31) === null) {
        CharacterCard::factory()->create(['id' => 31, 'card_id' => 103001, 'umamusume_id' => 30]);
    }

    foreach ([47, 31, 142, 147, 174, 217, 219, 223, 311, 315, 148] as $skillId) {
        if (Skill::find($skillId) === null) {
            Skill::factory()->create(['id' => $skillId]);
        }
    }

    $sharedDeck = [
        ['support_id' => 30003, 'card_id' => 250],
        ['support_id' => 30018, 'card_id' => 265],
        ['support_id' => 30020, 'card_id' => 267],
        ['support_id' => 30016, 'card_id' => 263],
        ['support_id' => 30030, 'card_id' => 277],
        ['support_id' => 30019, 'card_id' => 266],
    ];

    foreach ($sharedDeck as $card) {
        if (SupportCard::find($card['card_id']) !== null) {
            continue;
        }

        $created = SupportCard::factory()->create(['support_id' => $card['support_id']]);

        // `support_cards.id` is not fillable, so the row is re-keyed through the query builder the
        // way the catalog import resolves the client's own card id.
        DB::table('support_cards')->where('id', $created->id)->update(['id' => $card['card_id']]);
    }

    // Local row IDs deliberately differ from the original installation. Classic repeats
    // cannot substitute for the Senior races in the report.
    $slots = [
        ['Nikkei Sho', 201101, 6],
        ['Tenno Sho (Spring)', 100601, 8],
        ['Takarazuka Kinen', 101201, 12],
        ['Kyoto Daishoten', 202701, 19],
        ['Arima Kinen', 102301, 24],
    ];

    foreach (array_reverse($slots) as [$title, $raceId, $turn]) {
        RaceCatalogSlot::factory()->create([
            'year' => RaceCatalogSlot::YEAR_SENIOR,
            'title' => $title,
            'race_id' => $raceId,
            'turn' => $turn,
            'month' => intdiv($turn + 1, 2),
            'half' => $turn % 2 === 0 ? 'Late' : 'Early',
        ]);
    }
});

it('links the five Senior race instances independently of local keys', function (): void {
    $arima = RaceCatalogSlot::where('race_id', 102301)->sole();
    $arima->replicate()->fill(['year' => RaceCatalogSlot::YEAR_CLASSIC, 'external_ref' => 'classic-arima'])->save();
    $this->seed(RosyDreamsRiceShowerSeeder::class);

    $ids = TrainingRun::query()->sole()->raceEntries()->pluck('race_catalog_slot_id');
    expect($ids)->toHaveCount(5)
        ->and(RaceCatalogSlot::whereKey($ids->all())->where('year', 3)->pluck('race_id')->all())
        ->toEqualCanonicalizing([201101, 100601, 101201, 202701, 102301]);
});

it('refuses a mismatched Senior date before writing any imported run', function (): void {
    RaceCatalogSlot::where('race_id', 102301)->sole()->update(['half' => 'Early']);

    expect(fn () => (new RosyDreamsRiceShowerSeeder)->run())->toThrow(ModelNotFoundException::class);
    expect(TrainingRun::where('import_source', ROSY_SOURCE)->exists())->toBeFalse();
});

it('seeds the eighteen members the report names', function (): void {
    $this->seed(RosyDreamsRiceShowerSeeder::class);

    $run = TrainingRun::where('import_source', ROSY_SOURCE)->sole();

    expect($run->rosterMembers()->count())->toBe(18)
        ->and($run->rosterMembers()->where('is_trainee', true)->sole()->name)->toBe('Rice Shower')
        ->and($run->rosterMembers()->where('is_trainee', false)->count())->toBe(17);
});

it('does not invent event choices when importing a report with no event log', function (): void {
    $this->seed(RosyDreamsRiceShowerSeeder::class);

    $run = TrainingRun::where('import_source', ROSY_SOURCE)->sole();

    expect($run->turnEvents()->count())->toBe(0)
        ->and($run->raceEntries()->where('status', 'Scheduled')->count())->toBe(2)
        ->and($run->turnEntries()->count())->toBe(1);
});

it('places the five ACEs in the columns §1.8 reads off the Team tab', function (): void {
    $this->seed(RosyDreamsRiceShowerSeeder::class);

    $run = TrainingRun::where('import_source', ROSY_SOURCE)->sole();

    $aces = $run->rosterMembers()
        ->where('is_ace', true)
        ->get()
        ->mapWithKeys(static fn ($member): array => [
            $member->distance_assignment?->value => $member->name,
        ])
        ->all();

    // `toEqual` rather than `toBe`: the map is keyed by distance, and the seeder writes members in
    // §1.9's reading order, so the key order is the roster order and not the column order. What
    // this case pins is who holds which column, which is order-independent.
    expect($aces)->toEqual([
        'Sprint' => 'Seeking the Pearl',
        'Mile' => 'Nishino Flower',
        'Medium' => 'Tokai Teio',
        'Long' => 'Rice Shower',
        'Dirt' => 'Haru Urara',
    ]);
});

it('keeps a member off a column the report never assigns, rather than defaulting one', function (): void {
    $this->seed(RosyDreamsRiceShowerSeeder::class);

    $run = TrainingRun::where('import_source', ROSY_SOURCE)->sole();

    // §1.8 names five ACEs and no other placements. The remaining thirteen members are on the
    // roster without a column, which is null and not an invented assignment (D-220).
    expect($run->rosterMembers()->whereNull('distance_assignment')->count())->toBe(13);
});

it('seeds the caps §1.9 prints beside each stat, and no cap the report omits', function (): void {
    $this->seed(RosyDreamsRiceShowerSeeder::class);

    $run = TrainingRun::where('import_source', ROSY_SOURCE)->sole();

    $urara = $run->rosterMembers()->where('name', 'Haru Urara')->sole();

    expect($urara->guts)->toBe(1068)
        ->and($urara->guts_cap)->toBe(1140)
        ->and($urara->speed_cap)->toBe(900)
        ->and($urara->wit_cap)->toBe(850);

    // The trainee's five caps come from §1.2's stat panels. The Wit ceiling is 1800 — the Wit
    // panel's floor is different from the other four, but the cap itself is a recorded reading.
    $trainee = $run->rosterMembers()->where('is_trainee', true)->sole();

    expect($trainee->speed_cap)->toBe(1325)
        ->and($trainee->stamina_cap)->toBe(1322)
        ->and($trainee->power_cap)->toBe(1368)
        ->and($trainee->guts_cap)->toBe(1308)
        ->and($trainee->wit_cap)->toBe(1800);
});

it('leaves the roster at eighteen on a second seed', function (): void {
    $this->seed(RosyDreamsRiceShowerSeeder::class);

    $run = TrainingRun::where('import_source', ROSY_SOURCE)->sole();
    $before = $run->rosterMembers()->count();

    $this->seed(RosyDreamsRiceShowerSeeder::class);

    $reseeded = TrainingRun::where('import_source', ROSY_SOURCE)->sole();

    expect($before)->toBe(18)
        ->and($reseeded->rosterMembers()->count())->toBe(18)
        ->and($reseeded->rosterMembers()->where('position', 1)->sole()->name)->toBe('Haru Urara');
});

it('rolls back the career on a late roster failure and permits a complete retry', function (): void {
    $attempts = 0;
    RosterMember::creating(function () use (&$attempts): void {
        if (++$attempts === 2) {
            throw new RuntimeException('Synthetic second roster row failure');
        }
    });

    expect(fn () => (new RosyDreamsRiceShowerSeeder)->run())
        ->toThrow(RuntimeException::class, 'Synthetic second roster row failure');
    expect($attempts)->toBe(2)
        ->and(TrainingRun::where('import_source', ROSY_SOURCE)->exists())->toBeFalse()
        ->and(RosterMember::query()->count())->toBe(0);

    $this->seed(RosyDreamsRiceShowerSeeder::class);
    expect(TrainingRun::where('import_source', ROSY_SOURCE)->sole()->rosterMembers()->count())->toBe(18);
});

it('retains Trainer edits and the two scheduled Senior identities across two reseeds', function (): void {
    $this->seed(RosyDreamsRiceShowerSeeder::class);
    $run = TrainingRun::where('import_source', ROSY_SOURCE)->sole();
    $run->update(['team_motto' => 'Synthetic edit']);
    $member = $run->rosterMembers()->where('position', 1)->sole();
    $member->update(['name' => 'Edited member']);
    $scheduled = $run->raceEntries()->where('status', RaceEntryStatus::Scheduled->value)
        ->pluck('race_catalog_slot_id', 'id')->all();
    expect(RaceCatalogSlot::whereKey(array_values($scheduled))->pluck('race_id')->all())
        ->toEqualCanonicalizing([202701, 102301]);

    foreach ([1, 2] as $attempt) {
        $this->seed(RosyDreamsRiceShowerSeeder::class);
        $saved = TrainingRun::where('import_source', ROSY_SOURCE)->sole();
        expect($saved->id)->toBe($run->id)
            ->and($saved->team_motto)->toBe('Synthetic edit')
            ->and($saved->rosterMembers()->whereKey($member->id)->sole()->name)->toBe('Edited member')
            ->and($saved->raceEntries()->where('status', RaceEntryStatus::Scheduled->value)
                ->pluck('race_catalog_slot_id', 'id')->all())->toEqual($scheduled);
    }
});
