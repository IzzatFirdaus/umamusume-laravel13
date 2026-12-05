<?php

declare(strict_types=1);

use App\Models\CharacterCard;
use App\Models\DeckSlot;
use App\Models\Skill;
use App\Models\SupportCard;
use App\Models\TrainingRun;
use App\Models\TurnEvent;
use App\Services\Career\CareerEventCatalog;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

/** @param array<string, mixed> $attributes */
function catalogRiceRun(array $attributes = []): TrainingRun
{
    $card = CharacterCard::factory()->create(['card_id' => 103001, 'title' => '[Rosy Dreams]']);
    $run = TrainingRun::factory()->create([
        'umamusume_id' => $card->umamusume_id,
        'character_card_id' => $card->id,
        'scenario' => 'unity_cup',
        'import_source' => 'docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md (Run Rosy Dreams Rice Shower)',
        'career_position' => ['year' => 3, 'month' => 10, 'phase' => 'Early', 'turn_index' => 67],
        'team_name' => 'Blue Bloom',
        'team_rank' => 'S',
        'team_preseason_wins' => 4,
        'spirit_bursts_count' => 6,
        'extreme_bursts_count' => 5,
        ...$attributes,
    ]);

    foreach ([30003, 30018, 30020, 30016, 30030, 30019] as $index => $supportId) {
        $support = SupportCard::factory()->ssr()->create(['support_id' => $supportId]);
        DeckSlot::factory()->atPosition($index + 1)->create([
            'training_run_id' => $run->id,
            'support_card_id' => $support->id,
        ]);
    }

    return $run;
}

it('shows the applicable event catalog while keeping genuine history separate and read-only', function (): void {
    $run = catalogRiceRun();
    TurnEvent::factory()->count(2)->create(['training_run_id' => $run->id]);
    $before = DB::table('turn_events')->orderBy('id')->get()->toJson();

    $this->get(route('runs.events.decision', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('events', 2)
            ->has('catalog.items', 100)
            ->where('catalog.snapshot_turn', 67)
            ->where('catalog.history_note', fn (string $note): bool => str_contains($note, 'not independently confirmed'))
            ->where('catalog.items', fn ($items): bool => collect($items)->countBy('category')->all()
                === ['trainee' => 53, 'scenario' => 17, 'support' => 30]));

    expect(DB::table('turn_events')->orderBy('id')->get()->toJson())->toBe($before)
        ->and(DB::table('run_skills')->count())->toBe(0);
});

it('uses received unpurchased gold hints as chain evidence without spending SP or inventing event dates', function (): void {
    $run = catalogRiceRun();
    $items = collect((new CareerEventCatalog($run))->forRun()['items'])->keyBy('key');

    foreach ([30003, 30020, 30016] as $supportId) {
        foreach ([1, 2, 3] as $stage) {
            expect($items['support:'.$supportId.':chain-'.$stage]['status'])->toBe('inferred')
                ->and($items['support:'.$supportId.':chain-'.$stage]['scheduled_turn'])->toBeNull();
        }
    }

    expect($items['support:30003:chain-3']['skills'][0]['state'])->toBe('Received, unpurchased')
        ->and($items['support:30020:chain-3']['skills'][0]['name'])->toBe('Plan X')
        ->and($items['support:30016:chain-3']['skills'][0]['state'])->toBe('Purchased')
        ->and($items['support:30016:chain-3']['skills'][0]['source'])->toBe('Rice Shower report: Skills owned')
        ->and($run->turnEvents()->count())->toBe(0)
        ->and(DB::table('run_skills')->count())->toBe(0);
});

it('keeps shared hints ambiguous instead of completing every matching support event', function (): void {
    $items = collect((new CareerEventCatalog(catalogRiceRun()))->forRun()['items'])->keyBy('key');

    foreach (['support:30030:chain-3', 'support:30019:chain-3', 'support:30016:considerate', 'support:30019:long-shot', 'support:30018:chain-1'] as $key) {
        expect($items[$key]['status'])->toBe('ambiguous');
    }

    expect($items['support:30019:chain-1']['status'])->toBe('possible')
        ->and($items['support:30030:chain-2']['status'])->toBe('possible')
        ->and($items['support:30018:chain-3']['status'])->toBe('possible');
});

it('leaves November and finals events upcoming and distinguishes observed rounds from fixed-event inferences', function (): void {
    $items = collect((new CareerEventCatalog(catalogRiceRun()))->forRun()['items'])->keyBy('key');

    expect($items['scenario:unity_cup:zenith']['status'])->toBe('upcoming')
        ->and($items['scenario:unity_cup:zenith']['scheduled_turn'])->toBe(70)
        ->and($items['scenario:unity_cup:final']['status'])->toBe('upcoming')
        ->and($items['scenario:unity_cup:team-reward']['status'])->toBe('upcoming')
        ->and($items['trainee:103001:heart']['status'])->toBe('upcoming')
        ->and($items['scenario:unity_cup:rank-s-plus']['status'])->toBe('possible')
        ->and($items['scenario:unity_cup:round-1']['status'])->toBe('observed')
        ->and($items['trainee:103001:yodo']['status'])->toBe('inferred');
});

it('does not import another run history from the trainee name or a suggestion without a received hint', function (): void {
    $run = catalogRiceRun(['import_source' => null]);
    $skill = Skill::factory()->create(['export_id' => 200371, 'name' => 'Rushing Gale!']);
    $run->skills()->attach($skill, ['status' => 'Suggested', 'hint_level' => null]);

    $items = collect((new CareerEventCatalog($run))->forRun()['items'])->keyBy('key');

    expect($items['support:30003:chain-3']['status'])->toBe('possible')
        ->and($items['support:30003:chain-3']['skills'])->toBe([])
        ->and($items['scenario:unity_cup:round-1']['status'])->toBe('possible');
});

it('prefers recorded round outcomes to report wins and date inference', function (): void {
    $run = catalogRiceRun();
    $run->preseasonRounds()->create(['round' => 1, 'outcome' => 'WIN']);
    $run->preseasonRounds()->create(['round' => 2, 'outcome' => 'LOSS']);
    $run->preseasonRounds()->create(['round' => 3, 'outcome' => null]);
    $items = collect((new CareerEventCatalog($run))->forRun()['items'])->keyBy('key');

    expect($items['scenario:unity_cup:round-1']['status'])->toBe('recorded')
        ->and($items['scenario:unity_cup:round-1']['evidence'])->toContain('Recorded result: Won.')
        ->and($items['scenario:unity_cup:round-2']['status_label'])->toBe('Recorded outcome')
        ->and($items['scenario:unity_cup:round-2']['evidence'])->toContain('Recorded result: Lost.')
        ->and($items['scenario:unity_cup:round-2']['report_source'])->toBeNull()
        ->and($items['scenario:unity_cup:round-3']['status'])->toBe('observed')
        ->and($items['scenario:unity_cup:round-4']['status'])->toBe('observed');

    $run->update(['career_position' => ['year' => 1, 'month' => 10, 'phase' => 'Early', 'turn_index' => 19]]);
    $items = collect((new CareerEventCatalog($run))->forRun()['items'])->keyBy('key');

    expect($items['scenario:unity_cup:round-2']['status'])->toBe('recorded')
        ->and($items['scenario:unity_cup:round-3']['status'])->toBe('upcoming')
        ->and($run->turnEvents()->count())->toBe(0);
});

it('ships chain evidence on the deck but does not attribute history to an unsaved replacement', function (): void {
    $run = catalogRiceRun();
    $teio = SupportCard::query()->where('support_id', 30003)->firstOrFail();

    $this->get(route('runs.deck', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('slots.0.card.events.chain_completed', 3)
            ->where('slots.0.card.events.chain_length', 3)
            ->has('slots.0.card.events.items', 5)
            ->where('slots.4.card.events.chain_completed', 0)
            ->where('run.events_url', route('runs.events.decision', $run)));

    $run->deckSlots()->where('support_card_id', $teio->id)->delete();
    $this->get(route('runs.deck', ['run' => $run, 'deck' => [1 => $teio->id]]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('slots.0.card.events.recorded_deck', false)
            ->where('slots.0.card.events.chain_completed', 0)
            ->where('slots.0.card.events.items.2.status', 'possible'));
});

it('names catalog coverage gaps for unsupported forms and cards', function (): void {
    $run = TrainingRun::factory()->create(['scenario' => 'ura_finale']);
    DeckSlot::factory()->create(['training_run_id' => $run->id]);
    $catalog = (new CareerEventCatalog($run))->forRun();

    expect($catalog['items'])->toBe([])
        ->and(implode(' ', $catalog['coverage']))->toContain('no sourced event catalog')
        ->and(implode(' ', $catalog['coverage']))->toContain('event catalog not available');
});

it('matches the Firm Conditions reward without treating Wet Conditions as the same skill', function (): void {
    $run = catalogRiceRun(['import_source' => null]);
    $wet = Skill::factory()->create(['export_id' => 200162, 'name' => 'Wet Conditions ○']);
    $run->skills()->attach($wet, ['status' => 'Suggested', 'hint_level' => 1]);
    $items = collect((new CareerEventCatalog($run))->forRun()['items'])->keyBy('key');

    expect($items['trainee:103001:bright-side']['status'])->toBe('possible')
        ->and($items['trainee:103001:bright-side']['skills'])->toBe([]);

    $firm = Skill::factory()->create(['export_id' => 200152, 'name' => 'Firm Conditions ○']);
    $run->skills()->attach($firm, ['status' => 'Suggested', 'hint_level' => 1]);
    $items = collect((new CareerEventCatalog($run->fresh()))->forRun()['items'])->keyBy('key');

    expect($items['trainee:103001:bright-side']['status'])->toBe('ambiguous')
        ->and($items['trainee:103001:bright-side']['skills'][0]['export_id'])->toBe(200152)
        ->and($items['trainee:103001:bright-side']['skills'][0]['name'])->toBe('Firm Conditions ○');
});

it('keeps scenario notes generic when a run has no imported evidence', function (): void {
    $run = catalogRiceRun(['import_source' => null, 'extreme_bursts_count' => null]);
    $items = collect((new CareerEventCatalog($run))->forRun()['items'])->keyBy('key');

    expect($items['scenario:unity_cup:extreme-burst']['status'])->toBe('possible')
        ->and($items['scenario:unity_cup:extreme-burst']['report_source'])->toBeNull()
        ->and($items['scenario:unity_cup:extreme-burst']['note'])->not->toContain('snapshot')
        ->and($items['scenario:unity_cup:extreme-burst']['note'])->not->toContain('five')
        ->and($items['scenario:unity_cup:zenith']['note'])->not->toContain('imported')
        ->and($items['scenario:unity_cup:zenith']['note'])->toContain('Senior Late November');
});

it('attributes an overriding purchase and hint level to the recorded skill rather than the old report', function (): void {
    $run = catalogRiceRun();
    $skill = Skill::factory()->create(['export_id' => 200371, 'name' => 'Rushing Gale!']);
    $run->skills()->attach($skill, ['status' => 'Acquired', 'hint_level' => 5]);
    $items = collect((new CareerEventCatalog($run))->forRun()['items'])->keyBy('key');
    $proof = $items['support:30003:chain-3']['skills'][0];

    expect($proof['state'])->toBe('Purchased')
        ->and($proof['hint_level'])->toBe(5)
        ->and($proof['source'])->toContain('Recorded run skill')
        ->and($proof['source'])->not->toContain('Learn screen and skill-pool notes');
});

it('includes common career events without fabricating conditional outcomes or duplicating character templates', function (): void {
    $run = catalogRiceRun();
    $items = collect((new CareerEventCatalog($run))->forRun()['items'])->keyBy('key');

    expect($items->where('owner', 'Common career events'))->toHaveCount(25)
        ->and($items->where('name', "New Year's Resolutions"))->toHaveCount(1)
        ->and($items->where('name', 'Dance Lesson'))->toHaveCount(1)
        ->and($items['trainee:common:shrine']['scheduled_turn'])->toBe(49)
        ->and($items['trainee:common:shrine']['status'])->toBe('inferred')
        ->and($items['trainee:common:raffle']['status'])->toBe('inferred')
        ->and($items['trainee:common:raffle']['note'])->toContain('prize is unknown')
        ->and($items['trainee:common:inheritance-classic']['scheduled_turn'])->toBe(31)
        ->and($items['trainee:common:inheritance-senior']['scheduled_turn'])->toBe(55)
        ->and($items['trainee:common:camp-classic-begins']['scheduled_turn'])->toBe(37)
        ->and($items['trainee:common:camp-classic-ends']['scheduled_turn'])->toBe(40)
        ->and($items['trainee:common:camp-senior-begins']['scheduled_turn'])->toBe(61)
        ->and($items['trainee:common:camp-senior-ends']['scheduled_turn'])->toBe(64)
        ->and($items['trainee:common:valentine']['status'])->toBe('possible')
        ->and($items['trainee:common:fan-fest']['status'])->toBe('possible')
        ->and($items['trainee:common:fan-fest']['note'])->toContain('Unity Cup needs no Director bond')
        ->and($items['trainee:common:holiday']['status'])->toBe('upcoming')
        ->and($items['trainee:common:hot-spring']['status'])->toBe('possible')
        ->and($items['trainee:common:defeat']['status'])->toBe('possible')
        ->and($run->turnEvents()->count())->toBe(0);
});
