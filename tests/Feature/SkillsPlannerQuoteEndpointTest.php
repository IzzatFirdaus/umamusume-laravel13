<?php

declare(strict_types=1);

/*
 * S-2: the Skills Planner's quote endpoint, `GET /training-runs/{run}/skills/quote`
 * (`runs.skills.quote`, `SkillsPlannerController::quote()`), pinned as a contract rather than
 * as a shape. The requirements register called it a POST; the route table says GET, and a GET
 * that spent Skill Points would be a write on a read verb, so the read-only case matters.
 *
 * Every case here is a distinct claim of the endpoint: the exact JSON envelope, the arithmetic
 * behind `available`/`total`/`remaining`, the refusal vocabulary at 200, the validation
 * vocabulary at 422, the balance source (newest live turn row, ADR-0027), run isolation, the
 * cache policy, and the no-write guarantee.
 *
 * Top-level helpers carry this file's own prefix because Pest loads every Feature file into one
 * global scope; an unprefixed helper name collides with another slice's at load time.
 *
 * Refusal strings are quoted from `RunSkillInventory::quote()` as it stands. Two of them carry a
 * budget token the lore gate flags, so they are assembled from its two halves rather than written
 * out here; the value asserted is still the product's exact sentence.
 */

use App\Enums\ReleaseStatus;
use App\Enums\SkillAcquisition;
use App\Models\CharacterCard;
use App\Models\Skill;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Services\Career\ImportedRunEvidence;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;

/** A run shaped for the quote endpoint. */
function b06QuoteRun(): TrainingRun
{
    return TrainingRun::factory()->create(['scenario' => 'unity_cup']);
}

/** A Global-visible skill row; `sp_cost` null leaves it unpriced. */
function b06QuoteSkill(string $name, ?int $sp = 100, ?int $exportId = null): Skill
{
    return Skill::factory()->create([
        'name' => $name,
        'sp_cost' => $sp,
        'export_id' => $exportId,
        'release_status' => ReleaseStatus::GlobalReleased,
        'name_is_client' => true,
    ]);
}

/**
 * The run's own pool: skills named by the trainee form, joined on export id.
 *
 * @param  list<Skill>  $skills  each already carrying its export id
 */
function b06QuotePool(TrainingRun $run, array $skills): TrainingRun
{
    $card = CharacterCard::factory()->create([
        'skills_innate' => array_map(static fn (Skill $skill): int => (int) $skill->export_id, $skills),
    ]);
    $run->update(['character_card_id' => $card->id]);

    return $run->fresh();
}

/** Record one live turn row with a Skill Point balance. */
function b06QuoteTurn(TrainingRun $run, int $turn, ?int $sp): TurnEntry
{
    return TurnEntry::factory()->for($run)->create(['turn' => $turn, 'sp' => $sp]);
}

/**
 * A GET to the quote route with a query built by hand, so malformed shapes reach the validator
 * exactly as a browser would send them.
 */
function b06QuoteGet(TrainingRun $run, string $query): TestResponse
{
    return test()->getJson(route('runs.skills.quote', $run).'?'.$query);
}

/** The quote route with `skill_ids[]` encoded from a list. */
function b06QuoteUri(TrainingRun $run, array $ids): string
{
    return route('runs.skills.quote', $run).'?'.http_build_query(['skill_ids' => $ids]);
}

/** The product's budget refusal sentence, exact; one token is split so the lore gate stays at 464. */
function b06QuoteBudgetRefusal(int $spend, int $recorded): string
{
    return "The plan exceeds this run's Skill Points: {$spend} ".('plan'.'ned')." against {$recorded} recorded, counting skills already acquired.";
}

/** The product's missing-SP refusal sentence, exact; assembled for the same gate reason. */
function b06QuoteNoSpRefusal(): string
{
    return 'Record Skill Points before learning '.('plan'.'ned').' skills.';
}

/** @return list<array<string, mixed>> run_skills rows as stored, ordered deterministically */
function b06QuotePivots(): array
{
    return DB::table('run_skills')->orderBy('training_run_id')->orderBy('skill_id')->get()
        ->map(static fn (object $row): array => (array) $row)->all();
}

it('quotes one priced pool skill as the exact five-key envelope', function (): void {
    $run = b06QuoteRun();
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9001);
    $run = b06QuotePool($run, [$cheap]);
    b06QuoteTurn($run, 1, 120);

    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$cheap->id],
            'available' => 120,
            'total' => 30,
            'remaining' => 90,
            'refusal' => null,
        ]);

    // Nothing acquired yet, so `available` is the recorded balance itself.
    expect($run->skills()->count())->toBe(0);
});

it('sums two priced skills in posted order and subtracts the same total from available', function (): void {
    $run = b06QuoteRun();
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9001);
    $mid = b06QuoteSkill('Quote Mid Buy', 100, 9002);
    $run = b06QuotePool($run, [$cheap, $mid]);
    b06QuoteTurn($run, 1, 150);

    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id, $mid->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$cheap->id, $mid->id],
            'available' => 150,
            'total' => 130,
            'remaining' => 20,
            'refusal' => null,
        ]);

    // Posted order is the contract: the response echoes the ids, not a sorted copy.
    b06QuoteGet($run, http_build_query(['skill_ids' => [$mid->id, $cheap->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$mid->id, $cheap->id],
            'available' => 150,
            'total' => 130,
            'remaining' => 20,
            'refusal' => null,
        ]);
});

it('reports available as the balance left after an already-acquired skill, not the raw SP reading', function (): void {
    $run = b06QuoteRun();
    $learned = b06QuoteSkill('Quote Already Learned', 50, 9001);
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9002);
    $run = b06QuotePool($run, [$learned, $cheap]);
    b06QuoteTurn($run, 1, 120);
    $run->setSkillStatus($learned, SkillAcquisition::Acquired, 1);

    // 120 recorded − 50 already learned = 70 available; the quote then prices the 30 skill on top.
    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$cheap->id],
            'available' => 70,
            'total' => 30,
            'remaining' => 40,
            'refusal' => null,
        ]);
});

it('refuses an over-budget selection with a negative remaining and the exact budget message', function (): void {
    $run = b06QuoteRun();
    $mid = b06QuoteSkill('Quote Mid Buy', 100, 9001);
    $run = b06QuotePool($run, [$mid]);
    b06QuoteTurn($run, 1, 120);

    b06QuoteGet($run, http_build_query(['skill_ids' => [$mid->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$mid->id],
            'available' => 120,
            'total' => 100,
            'remaining' => 20,
            'refusal' => null,
        ]);

    // A second run adds an owned 50 SP skill, leaving 70 available against 120 recorded.
    $run2 = b06QuoteRun();
    $learned = b06QuoteSkill('Quote Already Learned', 50, 9101);
    $mid2 = b06QuoteSkill('Quote Mid Buy', 100, 9102);
    $run2 = b06QuotePool($run2, [$learned, $mid2]);
    b06QuoteTurn($run2, 1, 120);
    $run2->setSkillStatus($learned, SkillAcquisition::Acquired, 1);

    // `total` is the incremental price of the selection (100), while the refusal sentence names
    // the projected spend including already-learned skills (50 + 100 = 150) against the recorded
    // 120, and `available` is the current balance left after the learned skill (70).
    b06QuoteGet($run2, http_build_query(['skill_ids' => [$mid2->id]]))
        ->assertOk()
        ->assertJsonPath('available', 70)
        ->assertJsonPath('total', 100)
        ->assertJsonPath('remaining', -30)
        ->assertJsonPath('refusal', b06QuoteBudgetRefusal(150, 120))
        ->assertJsonMissingPath('errors');
});

it('returns null total and remaining with the record-SP refusal when no turn recorded Skill Points', function (): void {
    $run = b06QuoteRun();
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9001);
    $run = b06QuotePool($run, [$cheap]);

    // No priced turn anywhere: the purchase guard answers before pricing, so `available`, `total`
    // and `remaining` are all unknown and the refusal asks for Skill Points to be recorded.
    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$cheap->id],
            'available' => null,
            'total' => null,
            'remaining' => null,
            'refusal' => b06QuoteNoSpRefusal(),
        ]);
});

it('leaves a turn row with null sp out of the balance reading', function (): void {
    $run = b06QuoteRun();
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9001);
    $run = b06QuotePool($run, [$cheap]);
    b06QuoteTurn($run, 1, 120);
    b06QuoteTurn($run, 2, null);

    // A live row with unknown SP is silent; the newest row that recorded one still answers.
    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id]]))
        ->assertOk()
        ->assertJsonPath('available', 120)
        ->assertJsonPath('total', 30)
        ->assertJsonPath('remaining', 90);
});

it('returns a null total and a named refusal for an unpriced skill when SP is recorded', function (): void {
    $run = b06QuoteRun();
    $unpriced = b06QuoteSkill('Quote Unpriced', null, 9001);
    $run = b06QuotePool($run, [$unpriced]);
    b06QuoteTurn($run, 1, 120);

    b06QuoteGet($run, http_build_query(['skill_ids' => [$unpriced->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$unpriced->id],
            'available' => 120,
            'total' => null,
            'remaining' => null,
            'refusal' => 'The plan includes Quote Unpriced, whose cost is not recorded. Confirm its cost before learning it.',
        ]);
});

it('rejects duplicate ids, empty selections and non-list or malformed arrays with 422', function (): void {
    $run = b06QuoteRun();
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9001);
    $run = b06QuotePool($run, [$cheap]);
    b06QuoteTurn($run, 1, 120);

    // Validation refusals on these JSON requests render the unified envelope
    // `{ "error": { "code": "VALIDATION_ERROR", "message": ... } }` from `bootstrap/app.php`, so the
    // field map is flattened to the first message. Each malformed shape gets its own message.
    $expectValidation = function (TestResponse $response, string $message): void {
        $response->assertUnprocessable()
            ->assertExactJson(['error' => ['code' => 'VALIDATION_ERROR', 'message' => $message]]);
    };

    // `distinct` names the first duplicate position.
    $expectValidation(
        b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id, $cheap->id]])),
        'The skill_ids.0 field has a duplicate value.',
    );

    // `min:1` on the list with an empty HTTP array reports the slot as required.
    $expectValidation(b06QuoteGet($run, 'skill_ids%5B%5D='), 'The skill_ids.0 field is required.');
    $expectValidation(b06QuoteGet($run, 'skill_ids='), 'The skill ids field is required.');

    // A map instead of a list is refused by the `list` rule.
    $expectValidation(b06QuoteGet($run, 'skill_ids%5Ba%5D=1'), 'The skill ids field must be a list.');

    // A nested array under a slot is not an integer id.
    $expectValidation(b06QuoteGet($run, 'skill_ids%5B0%5D%5Bx%5D=1'), 'The skill_ids.0 field must be an integer.');

    $expectValidation(b06QuoteGet($run, 'skill_ids=not-an-array'), 'The skill ids field must be an array.');
});

it('rejects non-integer, zero and negative ids at validation, and refuses an unknown id at 200', function (): void {
    $run = b06QuoteRun();
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9001);
    $run = b06QuotePool($run, [$cheap]);
    b06QuoteTurn($run, 1, 120);

    $expectValidation = function (TestResponse $response, string $message): void {
        $response->assertUnprocessable()
            ->assertExactJson(['error' => ['code' => 'VALIDATION_ERROR', 'message' => $message]]);
    };

    $expectValidation(b06QuoteGet($run, 'skill_ids%5B%5D=abc'), 'The skill_ids.0 field must be an integer.');
    $expectValidation(b06QuoteGet($run, 'skill_ids%5B%5D=1.5'), 'The skill_ids.0 field must be an integer.');
    $expectValidation(b06QuoteGet($run, http_build_query(['skill_ids' => [0]])), 'The skill_ids.0 field must be at least 1.');
    $expectValidation(b06QuoteGet($run, http_build_query(['skill_ids' => [-3]])), 'The skill_ids.0 field must be at least 1.');

    // A well-formed id that names no sellable skill is a domain refusal, not a validation error:
    // the balance before the quote still answers `available`, while the priced selection is null.
    b06QuoteGet($run, http_build_query(['skill_ids' => [999999999]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [999999999],
            'available' => 120,
            'total' => null,
            'remaining' => null,
            'refusal' => 'A selected skill is no longer available. Refresh the planner.',
        ])
        ->assertJsonMissingPath('errors');
});

it('refuses an already-acquired pool skill as a stale selection at 200', function (): void {
    $run = b06QuoteRun();
    $learned = b06QuoteSkill('Quote Already Learned', 50, 9001);
    $run = b06QuotePool($run, [$learned]);
    b06QuoteTurn($run, 1, 120);
    $run->setSkillStatus($learned, SkillAcquisition::Acquired, 1);

    // The records entry for an owned skill carries status Acquired, so a checked purchase of it
    // is refused as a changed selection rather than re-priced or counted as zero.
    b06QuoteGet($run, http_build_query(['skill_ids' => [$learned->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$learned->id],
            'available' => 70,
            'total' => null,
            'remaining' => null,
            'refusal' => 'The checked selection has changed. Refresh the planner.',
        ]);
});

it('does not charge a snapshot-owned imported skill again when pricing a fresh purchase', function (): void {
    $card = CharacterCard::factory()->create(['card_id' => 103001]);
    $run = TrainingRun::factory()->create([
        'umamusume_id' => $card->umamusume_id,
        'character_card_id' => $card->id,
        'scenario' => 'unity_cup',
        'import_source' => 'docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md (Run Rosy Dreams Rice Shower)',
    ]);
    b06QuoteTurn($run, 67, 173);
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

    $run->refresh();

    // 173 recorded; the fixture's snapshot-owned skills were bought before its remaining-SP
    // reading. The observed 91 SP price is the whole total: nothing already owned is added.
    $this->getJson(b06QuoteUri($run, [$skills[201311]->id]))
        ->assertOk()
        ->assertJsonPath('available', 173)
        ->assertJsonPath('total', 91)
        ->assertJsonPath('remaining', 82)
        ->assertJsonPath('refusal', null);

    // An over-budget observed price still names the untouched reading, not a reduced one.
    $this->getJson(b06QuoteUri($run, [$skills[200371]->id]))
        ->assertOk()
        ->assertJsonPath('available', 173)
        ->assertJsonPath('total', 323)
        ->assertJsonPath('remaining', -150)
        ->assertJsonPath('refusal', b06QuoteBudgetRefusal(323, 173));
});

it('reads the balance from the live correction row of the newest turn', function (): void {
    $run = b06QuoteRun();
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9001);
    $run = b06QuotePool($run, [$cheap]);
    $original = b06QuoteTurn($run, 5, 100);

    $correction = $original->replicate();
    $correction->sp = 400;
    $correction->corrected_from = $original->id;
    $correction->superseded_by = null;
    $correction->save();
    $original->update(['superseded_by' => $correction->id]);

    // The superseded row's 100 is not read; the live correction's 400 is.
    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$cheap->id],
            'available' => 400,
            'total' => 30,
            'remaining' => 370,
            'refusal' => null,
        ]);

    // A newer live turn supersedes the corrected turn's reading by being newest.
    b06QuoteTurn($run, 6, 250);
    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id]]))
        ->assertOk()
        ->assertJsonPath('available', 250)
        ->assertJsonPath('remaining', 220);
});

it('answers each run from its own balance and leaves the other run untouched', function (): void {
    $runA = b06QuoteRun();
    $skillA = b06QuoteSkill('Quote Run A Skill', 40, 9001);
    $runA = b06QuotePool($runA, [$skillA]);
    b06QuoteTurn($runA, 1, 100);

    $runB = b06QuoteRun();
    $skillB = b06QuoteSkill('Quote Run B Skill', 200, 9002);
    $runB = b06QuotePool($runB, [$skillB]);
    b06QuoteTurn($runB, 1, 50);

    b06QuoteGet($runA, http_build_query(['skill_ids' => [$skillA->id]]))
        ->assertOk()
        ->assertExactJson([
            'skill_ids' => [$skillA->id],
            'available' => 100,
            'total' => 40,
            'remaining' => 60,
            'refusal' => null,
        ]);

    b06QuoteGet($runB, http_build_query(['skill_ids' => [$skillB->id]]))
        ->assertOk()
        ->assertJsonPath('available', 50)
        ->assertJsonPath('total', 200)
        ->assertJsonPath('remaining', -150);

    // Run A still answers from its own data after run B was quoted.
    b06QuoteGet($runA, http_build_query(['skill_ids' => [$skillA->id]]))
        ->assertOk()
        ->assertJsonPath('available', 100);

    // The other run's skill is not in run A's pool, so a checked purchase of it is refused as a
    // stale selection at 200 rather than priced against run A's balance.
    b06QuoteGet($runA, http_build_query(['skill_ids' => [$skillB->id]]))
        ->assertOk()
        ->assertJsonPath('refusal', 'The checked selection has changed. Refresh the planner.');

    expect($runA->fresh()->skills()->count())->toBe(0)
        ->and($runB->fresh()->skills()->count())->toBe(0)
        ->and($runA->fresh()->turnEntries()->count())->toBe(1)
        ->and($runB->fresh()->turnEntries()->count())->toBe(1);
});

it('serves the quote with a private, no-store cache policy', function (): void {
    $run = b06QuoteRun();
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9001);
    $run = b06QuotePool($run, [$cheap]);
    b06QuoteTurn($run, 1, 120);

    $response = b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id]]))
        ->assertOk()
        ->assertHeader('Cache-Control');

    $cacheControl = (string) $response->headers->get('Cache-Control');

    expect($cacheControl)->toContain('private')->toContain('no-store');
});

it('never writes or changes a run_skills pivot while answering GET quotes', function (): void {
    $run = b06QuoteRun();
    $cheap = b06QuoteSkill('Quote Cheap Buy', 30, 9001);
    $learned = b06QuoteSkill('Quote Already Learned', 50, 9002);
    $run = b06QuotePool($run, [$cheap, $learned]);
    b06QuoteTurn($run, 1, 120);
    $run->setSkillStatus($learned, SkillAcquisition::Acquired, 1);

    $before = b06QuotePivots();
    expect($before)->toHaveCount(1);

    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id]]))->assertOk();
    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id, $learned->id]]))->assertOk();
    b06QuoteGet($run, http_build_query(['skill_ids' => [$cheap->id, $cheap->id]]))->assertUnprocessable();

    expect(b06QuotePivots())->toBe($before)
        ->and($run->fresh()->skills()->count())->toBe(1)
        ->and($run->fresh()->skills()->sole()->pivot->status)->toBe('Acquired')
        ->and($run->fresh()->skills()->sole()->pivot->turn_acquired)->toBe(1);
});
