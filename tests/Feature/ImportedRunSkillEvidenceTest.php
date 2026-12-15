<?php

declare(strict_types=1);

use App\Enums\ReleaseStatus;
use App\Enums\SkillAcquisition;
use App\Models\CharacterCard;
use App\Models\Skill;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Services\Career\ImportedRunEvidence;
use App\Services\Career\RunSkillInventory;
use Inertia\Testing\AssertableInertia;

/** @return array{run: TrainingRun, skills: array<int, Skill>} */
function importedSkillsFixture(): array
{
    $card = CharacterCard::factory()->create(['card_id' => 103001]);
    $run = TrainingRun::factory()->create([
        'umamusume_id' => $card->umamusume_id,
        'character_card_id' => $card->id,
        'scenario' => 'unity_cup',
        'import_source' => 'docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md (Run Rosy Dreams Rice Shower)',
    ]);
    TurnEntry::factory()->for($run)->create(['turn' => 67, 'sp' => 173]);
    $catalog = collect(json_decode(file_get_contents(database_path('seeders/data/skills.609afe88.json')), true, flags: JSON_THROW_ON_ERROR))->keyBy('id');
    $skills = [];

    foreach (ImportedRunEvidence::skills($run) as $exportId => $evidence) {
        $catalogId = $evidence['legacy_seed_export_id'] ?? $exportId;
        $source = $catalog->get($catalogId);

        if ($source === null) {
            continue;
        }

        $skill = Skill::factory()->create([
            'export_id' => $catalogId,
            'name' => $source['name_en'],
            'sp_cost' => $source['cost'] ?? null,
            'rarity' => $source['rarity'],
            'release_status' => ReleaseStatus::GlobalReleased,
            'name_is_client' => true,
        ]);
        $skills[$exportId] = $skill;

        if ($evidence['status'] === 'Acquired') {
            $run->setSkillStatus($skill, SkillAcquisition::Acquired);
        }
    }

    return ['run' => $run->fresh(), 'skills' => $skills];
}

/** @return array<int, array<string, mixed>> */
function importedSkillPageRows(TrainingRun $run): array
{
    $props = test()->get(route('runs.skills.planner', $run))->assertOk()->viewData('page')['props'];

    return collect($props['groups'])->flatMap(fn (array $group): array => $group['rows'])->keyBy('export_id')->all();
}

it('displays the observed owned and unpurchased pool without changing a seeded run', function (): void {
    ['run' => $run] = importedSkillsFixture();
    $before = $run->skills()->count();
    $rows = importedSkillPageRows($run);

    expect($rows)->toHaveCount(44)
        ->and($rows[100301]['recorded']['current_level'])->toBe(3)
        ->and($rows[201312]['recorded']['status'])->toBe('Acquired')
        ->and($rows[201311]['recorded']['status'])->toBe('Available')
        ->and($rows[201311]['cost'])->toBe(91)
        ->and($rows[200371]['hint_level'])->toBe(1)
        ->and($rows[200371]['cost'])->toBe(323)
        ->and($rows[200861]['hint_level'])->toBeNull()
        ->and($rows[200861]['conflict'])->not->toBeNull()
        ->and($rows[200662]['cost'])->toBeNull()
        ->and($run->skills()->count())->toBe($before)
        ->and($run->turnEntries()->sole()->sp)->toBe(173)
        ->and($run->skillLevels()->count())->toBe(0);

    $props = $this->get(route('runs.skills.planner', $run))->viewData('page')['props'];
    $rushing = collect($props['purchasable']['rows'])->firstWhere('export_id', 200371);
    expect($rushing['affordable'])->toBeFalse();
});

it('preserves inherited observations without substituting another unique skill catalog row', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    Skill::factory()->create([
        'export_id' => 100081, 'name' => 'Cut and Drive!', 'sp_cost' => null,
        'release_status' => ReleaseStatus::GlobalReleased, 'name_is_client' => true,
    ]);
    $rows = importedSkillPageRows($run);

    expect($rows[900081]['id'])->toBeNull()
        ->and($rows[900081]['cost'])->toBe(160)
        ->and($rows[900081]['catalog_gap'])->toBeTrue()
        ->and($rows[900091]['id'])->toBeNull()
        ->and($rows[900041]['id'])->toBe($skills[900041]->id)
        ->and(array_key_exists(100041, $rows))->toBeFalse();
});

it('requires exact import provenance and the canonical card and scenario', function (): void {
    ['run' => $run] = importedSkillsFixture();
    expect(ImportedRunEvidence::forRun($run)['snapshot_turn'])->toBe(67);

    $run->import_source = 'A different Rice Shower run';
    expect(ImportedRunEvidence::skills($run))->toBe([]);
    $run->import_source = 'docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md (Run Rosy Dreams Rice Shower)';
    $run->scenario = 'ura_finale';
    expect(ImportedRunEvidence::skills($run))->toBe([]);
    $run->scenario = 'unity_cup';
    $run->setRelation('characterCard', CharacterCard::factory()->make(['card_id' => 103002]));
    expect(ImportedRunEvidence::skills($run))->toBe([]);
});

it('lets a recorded correction override an imported hint and acquisition status', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $run->setSkillStatus($skills[201142], SkillAcquisition::Skipped, null, 2);
    $run->setSkillStatus($skills[200351], SkillAcquisition::Suggested);
    $rows = importedSkillPageRows($run->fresh());

    expect($rows[201142]['hint_level'])->toBe(2)
        ->and($rows[201142]['cost'])->toBe(128)
        ->and($rows[201142]['recorded']['status'])->toBe('Skipped')
        ->and($rows[200351]['recorded']['status'])->toBe('Suggested');
});

it('resolves the live SP from a same-turn correction, not the superseded original (PR28-02)', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();

    $original = $run->turnEntries()->where('turn', 67)->firstOrFail();
    $original->update(['sp' => 173, 'superseded_by' => null, 'corrected_from' => null]);

    $correction = $run->turnEntries()->create([
        'turn' => 67,
        'speed' => $original->speed,
        'stamina' => $original->stamina,
        'power' => $original->power,
        'guts' => $original->guts,
        'wit' => $original->wit,
        'sp' => 100,
        'corrected_from' => $original->id,
        'superseded_by' => null,
    ]);
    $original->update(['superseded_by' => $correction->id]);

    $props = test()->get(route('runs.skills.planner', $run))->assertOk()->viewData('page')['props'];

    expect($props['purchasable']['sp'])->toBe(100);
});

it('accepts the 172 SP observed plan without charging eleven snapshot-owned skills again', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $this->post(route('runs.skills.sync', $run), ['skills' => [
        ['skill_id' => $skills[201311]->id, 'status' => 'Acquired', 'hint_level' => 4],
        ['skill_id' => $skills[200302]->id, 'status' => 'Acquired', 'hint_level' => 1],
    ]])->assertSessionHasNoErrors();

    expect($run->skills()->wherePivot('status', 'Acquired')->count())->toBe(13)
        ->and($run->turnEntries()->sole()->sp)->toBe(173);

    $this->post(route('runs.skills.sync', $run), ['skills' => [
        ['skill_id' => $skills[200062]->id, 'status' => 'Acquired', 'hint_level' => 1],
    ]])->assertSessionHasErrors('skills');
});

it('refuses an unaffordable event skill using its full observed prerequisite cost', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $this->post(route('runs.skills.sync', $run), ['skills' => [
        ['skill_id' => $skills[200371]->id, 'status' => 'Acquired', 'hint_level' => 1],
    ]])->assertSessionHasErrors('skills');

    expect($run->skills()->count())->toBe(11);
    $errors = session('errors');
    expect($errors->getBag('default')->first('skills'))->toContain('323 planned against 173');
});

it('counts a selected prerequisite once and removes its price when already owned', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $inventory = new RunSkillInventory($run);
    $entries = [
        ['skill_id' => $skills[200371]->id, 'status' => 'Acquired', 'hint_level' => 1],
        ['skill_id' => $skills[200372]->id, 'status' => 'Acquired', 'hint_level' => null],
    ];
    expect($inventory->budgetRefusal($entries, 323))->toBeNull()
        ->and((new RunSkillInventory($run))->budgetRefusal($entries, 322))->toContain('323 planned');

    $run->setSkillStatus($skills[200372], SkillAcquisition::Acquired);
    $inventory = new RunSkillInventory($run->fresh());
    expect($inventory->cost($inventory->forSkill($skills[200371])))->toBe(153);
});

it('keeps a bare suggestion separate from a received hint outside the trainee catalog', function (): void {
    $run = TrainingRun::factory()->create(['scenario' => 'unity_cup']);
    $skill = Skill::factory()->create([
        'export_id' => 999900, 'release_status' => ReleaseStatus::GlobalReleased,
        'name_is_client' => true, 'sp_cost' => 100,
    ]);
    $run->setSkillStatus($skill, SkillAcquisition::Suggested);
    $inventory = new RunSkillInventory($run->fresh());
    expect($inventory->forSkill($skill)['available'])->toBeFalse();

    $run->setSkillStatus($skill, SkillAcquisition::Suggested, null, 2);
    $inventory = new RunSkillInventory($run->fresh());
    expect($inventory->forSkill($skill)['available'])->toBeTrue()
        ->and($inventory->cost($inventory->forSkill($skill)))->toBe(80);
});

it('does not add unobserved awakening rewards to the imported Learn snapshot', function (): void {
    ['run' => $run] = importedSkillsFixture();
    $future = Skill::factory()->create([
        'export_id' => 200741, 'name' => 'Cooldown', 'sp_cost' => 160,
        'release_status' => ReleaseStatus::GlobalReleased, 'name_is_client' => true,
    ]);
    $run->characterCard->update(['skills_awakening' => [$future->export_id]]);
    $rows = importedSkillPageRows($run->fresh());

    expect(array_key_exists(200741, $rows))->toBeFalse();
});

it('prices a gold priority and its separately selected prerequisite once in every planner total', function (): void {
    ['run' => $run] = importedSkillsFixture();
    $run->update(['build_target' => [
        'purpose' => 'StoryClear', 'distance' => 'Medium', 'surface' => 'Turf', 'style' => 'Pace Chaser',
        'targets' => ['Speed' => 900, 'Stamina' => 800, 'Power' => 700, 'Guts' => 600, 'Wit' => 500],
        'skill_priorities' => ['Rushing Gale!', 'Straightaway Acceleration'],
    ]]);
    $props = $this->get(route('runs.skills.planner', $run))->assertOk()->viewData('page')['props'];

    expect($props['coverage']['total'])->toBe(323)
        ->and($props['recommended']['total'])->toBe(323)
        ->and(array_sum(array_column($props['recommended']['rows'], 'hint_adjusted_cost')))->toBe(323);
});

it('preserves original and superseded rows and resolves live SP across correction chains (PR28-02)', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();

    $original = $run->turnEntries()->where('turn', 67)->firstOrFail();
    $original->update(['sp' => 173, 'superseded_by' => null, 'corrected_from' => null]);

    $correction = $run->turnEntries()->create([
        'turn' => 67,
        'speed' => $original->speed,
        'stamina' => $original->stamina,
        'power' => $original->power,
        'guts' => $original->guts,
        'wit' => $original->wit,
        'sp' => 100,
        'corrected_from' => $original->id,
        'superseded_by' => null,
    ]);
    $original->update(['superseded_by' => $correction->id]);

    // Planner reads the live correction, not the superseded original.
    $props = test()->get(route('runs.skills.planner', $run))->assertOk()->viewData('page')['props'];
    expect($props['purchasable']['sp'])->toBe(100);

    // Original row is preserved and still points at its correction.
    expect($original->fresh()->superseded_by)->toBe($correction->id)
        ->and($correction->fresh()->corrected_from)->toBe($original->id);

    // A second correction at the same turn chains off the first; live SP follows the newest.
    $second = $run->turnEntries()->create([
        'turn' => 67,
        'speed' => $original->speed,
        'stamina' => $original->stamina,
        'power' => $original->power,
        'guts' => $original->guts,
        'wit' => $original->wit,
        'sp' => 0,
        'corrected_from' => $correction->id,
        'superseded_by' => null,
    ]);
    $correction->update(['superseded_by' => $second->id]);

    $props = test()->get(route('runs.skills.planner', $run))->assertOk()->viewData('page')['props'];
    expect($props['purchasable']['sp'])->toBe(0);

    // Unknown SP stays unknown: a live row with null sp is silent, the newest answer wins.
    $third = $run->turnEntries()->create([
        'turn' => 68,
        'speed' => $original->speed,
        'stamina' => $original->stamina,
        'power' => $original->power,
        'guts' => $original->guts,
        'wit' => $original->wit,
        'sp' => null,
        'corrected_from' => null,
        'superseded_by' => null,
    ]);
    $props = test()->get(route('runs.skills.planner', $run))->assertOk()->viewData('page')['props'];
    expect($props['purchasable']['sp'])->toBe(0)
        ->and($props['coverage']['available'])->toBe(0)
        ->and($props['recommended']['available'])->toBe(0);
    $skill = $skills[200371];
    $this->getJson(route('runs.skills.quote', [$run, 'skill_ids' => [$skill->id]]))
        ->assertOk()->assertJsonPath('available', 0)->assertJsonPath('remaining', -323)
        ->assertJsonPath('total', 323);
    $this->post(route('runs.skills.sync', $run), ['skills' => [
        ['skill_id' => $skill->id, 'status' => 'Acquired', 'purchase' => true],
    ]])->assertSessionHasErrors('skills');
    expect($run->skills()->whereKey($skill->id)->exists())->toBeFalse();
});

function correctedImportedSkillTurn(TurnEntry $original, ?int $sp): TurnEntry
{
    $correction = $original->replicate();
    $correction->sp = $sp;
    $correction->corrected_from = $original->id;
    $correction->save();
    $original->update(['superseded_by' => $correction->id]);

    return $correction;
}

it('rejects a 91 SP acquisition when a same-turn correction leaves 90 SP', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $original = $run->turnEntries()->sole();
    correctedImportedSkillTurn($original, 90);
    $skill = $skills[201311];
    $before = $run->skills()->count();

    $this->post(route('runs.skills.sync', $run), ['skills' => [
        ['skill_id' => $skill->id, 'status' => 'Acquired', 'hint_level' => 4, 'turn_acquired' => 67],
    ]])->assertRedirect(route('runs.skills.planner', $run))->assertSessionHasErrors('skills');

    expect(session('errors')->first('skills'))->toContain('91 planned against 90 recorded')
        ->and($run->skills()->count())->toBe($before)
        ->and($run->skills()->whereKey($skill->id)->exists())->toBeFalse();
});

it('saves a 91 SP acquisition when a same-turn correction raises 90 SP to exactly 91', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $original = $run->turnEntries()->sole();
    $original->update(['sp' => 90]);
    correctedImportedSkillTurn($original, 91);
    $skill = $skills[201311];

    $this->post(route('runs.skills.sync', $run), ['skills' => [
        ['skill_id' => $skill->id, 'status' => 'Acquired', 'hint_level' => 4, 'turn_acquired' => 67],
    ]])->assertRedirect(route('runs.skills.planner', $run))->assertSessionHasNoErrors();

    expect($run->skills()->whereKey($skill->id)->wherePivot('status', 'Acquired')
        ->wherePivot('turn_acquired', 67)->wherePivot('hint_level', 4)->exists())->toBeTrue();
});

it('shows the corrected balance and affordability on the planner', function (): void {
    ['run' => $run] = importedSkillsFixture();
    correctedImportedSkillTurn($run->turnEntries()->sole(), 91);

    $props = $this->get(route('runs.skills.planner', $run))->assertOk()->viewData('page')['props'];
    $row = collect($props['purchasable']['rows'])->firstWhere('export_id', 201311);

    expect($props['purchasable']['sp'])->toBe(91)
        ->and($row['affordable'])->toBeTrue();
});

it('preserves both turn records and their correction links after rejecting an acquisition', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $original = $run->turnEntries()->sole();
    $correction = correctedImportedSkillTurn($original, 0);

    $this->post(route('runs.skills.sync', $run), ['skills' => [
        ['skill_id' => $skills[201311]->id, 'status' => 'Acquired', 'hint_level' => 4, 'turn_acquired' => 67],
    ]])->assertRedirect(route('runs.skills.planner', $run))->assertSessionHasErrors('skills');

    expect(session('errors')->first('skills'))->toContain('91 planned against 0 recorded')
        ->and($run->turnEntries()->count())->toBe(2)
        ->and($original->refresh()->sp)->toBe(173)
        ->and($original->superseded_by)->toBe($correction->id)
        ->and($correction->refresh()->sp)->toBe(0)
        ->and($correction->corrected_from)->toBe($original->id)
        ->and($correction->superseded_by)->toBeNull();
});

it('uses the same effective Skill Points for the planner and a 172 SP acquisition', function (int $originalSp, ?int $correctedSp, int $effectiveSp): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $original = $run->turnEntries()->sole();
    $original->update(['sp' => $originalSp]);

    if ($correctedSp === null) {
        $earlier = TurnEntry::factory()->for($run)->create(['turn' => 66, 'sp' => 170]);
        correctedImportedSkillTurn($earlier, 172);
    }

    $this->get(route('runs.skills.planner', $run))->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
        ->where('purchasable.sp', $originalSp));
    correctedImportedSkillTurn($original, $correctedSp);
    $this->get(route('runs.skills.planner', $run))->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
        ->where('purchasable.sp', $effectiveSp));

    $before = $run->skills()->wherePivot('status', 'Acquired')->count();
    $response = $this->post(route('runs.skills.sync', $run), ['skills' => [
        ['skill_id' => $skills[201311]->id, 'status' => 'Acquired', 'hint_level' => 4],
        ['skill_id' => $skills[200302]->id, 'status' => 'Acquired', 'hint_level' => 1],
    ]])->assertRedirect(route('runs.skills.planner', $run));

    if ($effectiveSp < 172) {
        $response->assertSessionHasErrors('skills');
        expect(session('errors')->first('skills'))->toContain('172 planned against 171 recorded')
            ->and($run->skills()->wherePivot('status', 'Acquired')->count())->toBe($before);

        return;
    }

    $response->assertSessionHasNoErrors();
    expect($run->skills()->wherePivot('status', 'Acquired')->count())->toBe($before + 2)
        ->and($run->skills()->whereKey($skills[201311]->id)->wherePivot('status', 'Acquired')->exists())->toBeTrue()
        ->and($run->skills()->whereKey($skills[200302]->id)->wherePivot('status', 'Acquired')->exists())->toBeTrue();
})->with([
    'same-turn correction drops below threshold' => [173, 171, 171],
    'same-turn correction reaches threshold' => [171, 172, 172],
    'cleared same-turn reading falls back to an earlier live correction' => [173, null, 172],
]);

it('uses the final prerequisite state in either batch order without changing the inventory', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $run->setSkillStatus($skills[200372], SkillAcquisition::Acquired);
    $inventory = new RunSkillInventory($run->fresh());
    $before = $inventory->rows();
    $gold = ['skill_id' => $skills[200371]->id, 'status' => 'Acquired'];
    $drop = ['skill_id' => $skills[200372]->id, 'status' => 'Skipped'];

    foreach ([[$drop, $gold], [$gold, $drop]] as $entries) {
        expect($inventory->budgetRefusal($entries, 173))->toContain('323 planned')
            ->and($inventory->quote($entries, 323))->toBe(['total' => 323, 'remaining' => 0, 'refusal' => null])
            ->and($inventory->quote($entries, null))->toBe(['total' => 323, 'remaining' => null, 'refusal' => null]);
        $this->post(route('runs.skills.sync', $run), ['skills' => $entries])->assertSessionHasErrors('skills');
    }

    expect($inventory->budgetRefusal([$gold + ['hint_level' => 4]], 0))->not->toBeNull()
        ->and($inventory->rows())->toBe($before)
        ->and($inventory->quote([$gold], 323)['total'])->toBe(323)
        ->and($run->skills()->wherePivot('status', 'Acquired')->count())->toBe(12)
        ->and($run->skills()->wherePivot('status', 'Acquired')->whereKey($skills[200372]->id)->exists())->toBeTrue();
});

it('does not attach a second catalogue identity for an inherited skill already on the run', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $other = Skill::factory()->create([
        'export_id' => 900041, 'name' => 'Alternate Inherited Row', 'sp_cost' => 100,
        'release_status' => ReleaseStatus::GlobalReleased, 'name_is_client' => true,
    ]);

    $this->post(route('runs.skills.sync', $run), ['skills' => [
        ['skill_id' => $other->id, 'status' => 'Acquired'],
    ]])->assertSessionHasErrors('skills');

    expect($run->skills()->whereKey($skills[900041]->id)->exists())->toBeTrue()
        ->and($run->skills()->whereKey($other->id)->exists())->toBeFalse();
});

it('prices skills without an export ID independently of the imported evidence', function (): void {
    ['run' => $run] = importedSkillsFixture();
    $skill = Skill::factory()->create([
        'export_id' => null, 'name' => 'Local Skill', 'sp_cost' => 174,
        'release_status' => ReleaseStatus::GlobalReleased, 'name_is_client' => true,
    ]);
    $inventory = new RunSkillInventory($run);

    expect($inventory->forSkill($skill))->toBeNull()
        ->and($inventory->budgetRefusal([['skill_id' => $skill->id, 'status' => 'Acquired']], 173))->toContain('174 planned');
});

it('clears an imported hint and refuses to replay it over a newer acquisition', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $skill = $skills[200371];
    $edit = [
        'skill_id' => $skill->id, 'status' => 'Suggested',
        'hint_only' => true, 'previous_hint' => 1, 'hint_level' => null,
    ];
    $url = route('runs.skills.sync', $run);
    $this->post($url, ['skills' => [$edit]])->assertSessionHasNoErrors();
    $pivot = $run->skills()->whereKey($skill->id)->firstOrFail()->pivot;
    expect($pivot->status)->toBe('Suggested')->and($pivot->hint_level)->toBeNull();

    $run->setSkillStatus($skill, SkillAcquisition::Acquired, 67, 1);
    $run->skillLevels()->updateOrCreate(['skill_id' => $skill->id], ['current_level' => 2]);
    $this->post($url, ['skills' => [$edit]])->assertSessionHasErrors('skills');
    $pivot = $run->skills()->whereKey($skill->id)->firstOrFail()->pivot;
    expect($pivot->status)->toBe('Acquired')->and($pivot->turn_acquired)->toBe(67)
        ->and($pivot->hint_level)->toBe(1)
        ->and($run->skillLevels()->where('skill_id', $skill->id)->value('current_level'))->toBe(2);

    // A fresh hint correction on a learned skill keeps the recorded facts.
    $run->turnEntries()->where('turn', 67)->update(['sp' => 1000]);
    $edit['status'] = 'Acquired';
    $edit['hint_level'] = 2;
    $this->post($url, ['skills' => [$edit]])->assertSessionHasNoErrors();
    $pivot = $run->skills()->whereKey($skill->id)->firstOrFail()->pivot;
    expect($pivot->status)->toBe('Acquired')->and($pivot->turn_acquired)->toBe(67)
        ->and($pivot->hint_level)->toBe(2)
        ->and($run->skillLevels()->where('skill_id', $skill->id)->value('current_level'))->toBe(2);
});

it('keeps a skipped priority out of recommendations even when affordable', function (): void {
    ['run' => $run, 'skills' => $skills] = importedSkillsFixture();
    $run->turnEntries()->where('turn', 67)->update(['sp' => 10000]);
    $run->update(['build_target' => [
        'purpose' => 'StoryClear', 'distance' => 'Medium', 'surface' => 'Turf', 'style' => 'Pace Chaser',
        'targets' => ['Speed' => 900, 'Stamina' => 800, 'Power' => 700, 'Guts' => 600, 'Wit' => 500],
        'skill_priorities' => ['Rushing Gale!'],
    ]]);
    $ids = fn () => array_column($this->get(route('runs.skills.planner', $run))->assertOk()
        ->viewData('page')['props']['recommended']['rows'], 'id');
    expect($ids())->toContain($skills[200371]->id);
    $run->setSkillStatus($skills[200371], SkillAcquisition::Skipped);
    expect($ids())->not->toContain($skills[200371]->id);
});
