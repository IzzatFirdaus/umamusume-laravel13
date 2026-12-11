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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
 * Scope parity between the planner's candidate prices and the acquisition budget rule.
 *
 * Candidate rows and acquisition eligibility are separate scopes under the accepted contract.
 * The candidate total may include catalogue-gap rows that the acquisition rule cannot purchase.
 * This test keeps both totals distinct and compares the guard only with the eligible plan scope.
 */
final class CareerSkillsPlannerSpendParityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * `tests/Pest.php` applies `withoutVite()` through `uses(...)->in('Feature')`, which binds Pest's
     * closure tests and not a class-based case. Without it the page render compiles the shell and
     * dies on a missing `public/build/manifest.json`, which is a build artefact this worktree does
     * not carry — a failure that says nothing about the code under test.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * The seeded Rosy Dreams run the planner tests already use, with its imported prerequisite
     * evidence: exactly the shape that makes a charged prerequisite reachable.
     *
     * @return array{run: TrainingRun, skills: array<int, Skill>}
     */
    private function fixture(): array
    {
        $card = CharacterCard::factory()->create(['card_id' => 103001]);
        $run = TrainingRun::factory()->create([
            'umamusume_id' => $card->umamusume_id,
            'character_card_id' => $card->id,
            'scenario' => 'unity_cup',
            'import_source' => 'docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md (Run Rosy Dreams Rice Shower)',
        ]);
        TurnEntry::factory()->for($run)->create(['turn' => 67, 'sp' => 173]);

        $catalog = collect(json_decode(
            (string) file_get_contents(database_path('seeders/data/skills.609afe88.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        ))->keyBy('id');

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

    public function test_the_eligible_plan_total_is_permitted_and_one_sp_under_it_is_refused(): void
    {
        ['run' => $run] = $this->fixture();

        $props = $this->get(route('runs.skills.planner', $run))->assertOk()->viewData('page')['props'];
        $rows = $props['purchasable']['rows'];

        $this->assertNotEmpty($rows);

        // The fixture must actually charge a prerequisite, or this test proves nothing about the
        // mechanism it exists to check. It fails loudly rather than passing on an easier dataset.
        $charged = array_values(array_filter(
            $rows,
            static fn (array $row): bool => ($row['prerequisite_cost'] ?? 0) > 0,
        ));
        $this->assertNotEmpty($charged, 'the fixture no longer produces a charged prerequisite');

        foreach ($rows as $row) {
            $this->assertIsInt($row['cost'], 'a displayed price was not an integer the server produced');
        }

        // Candidate scope: every priced row displayed by the planner.
        $candidateTotal = array_sum(RunSkillInventory::quotedCosts($rows));
        $this->assertSame($candidateTotal, $props['purchasable']['total']);

        // Acquisition scope: only rows whose catalogue IDs the acquisition rule can purchase.
        $eligibleIds = Skill::query()
            ->availableOnGlobal()
            ->whereIn('id', array_filter(array_column($rows, 'id'), static fn ($id): bool => $id !== null))
            ->pluck('id')
            ->all();
        $eligibleRows = array_values(array_filter(
            $rows,
            static fn (array $row): bool => in_array($row['id'], $eligibleIds, true),
        ));
        $ineligibleRows = array_values(array_filter(
            $rows,
            static fn (array $row): bool => ! in_array($row['id'], $eligibleIds, true),
        ));

        // Keep candidate pricing and purchase eligibility as separate assertions. The fixture must
        // exercise both scopes; otherwise it no longer proves their accepted distinction.
        $this->assertNotEmpty($eligibleRows, 'the fixture no longer produces purchasable catalogue rows');
        $this->assertNotEmpty($ineligibleRows, 'the fixture no longer separates candidate and acquisition scope');

        $eligibleTotal = array_sum(RunSkillInventory::quotedCosts($eligibleRows));
        $entries = array_map(static fn (array $row): array => [
            'skill_id' => $row['id'],
            'status' => SkillAcquisition::Acquired->value,
        ], $eligibleRows);

        // Read the enforcement side's own number instead of inferring it from a pass/fail boundary:
        // the refusal message names the SP the rule requires, so both figures are reportable.
        $guardRequired = $this->requiredSp($entries);

        $this->assertNotNull($guardRequired, 'the budget rule charged nothing for a non-empty plan');
        $this->assertSame(
            $eligibleTotal,
            $guardRequired,
            "eligible scope broken: plan {$eligibleTotal} SP vs rule {$guardRequired} SP; "
            ."rows=".count($eligibleRows),
        );
        $this->assertGreaterThan(
            $eligibleTotal,
            $candidateTotal,
            'candidate scope no longer includes catalogue-gap rows excluded from acquisition eligibility',
        );

        // The boundary uses the eligible total: exactly that plan passes, one SP under fails.
        $this->assertNull(
            (new RunSkillInventory($run))->budgetRefusal($entries, $eligibleTotal),
            "the server refuses the {$eligibleTotal} SP eligible plan requires",
        );

        $refusal = (new RunSkillInventory($run))->budgetRefusal($entries, $eligibleTotal - 1);
        $this->assertNotNull($refusal, 'one SP under the eligible plan total was still permitted');
        $this->assertStringContainsString("{$eligibleTotal} planned", (string) $refusal);
    }

    /**
     * The SP the acquisition rule requires for these entries, read off its own refusal sentence.
     *
     * @param  list<array<string, mixed>>  $entries
     */
    private function requiredSp(array $entries): ?int
    {
        $refusal = (new RunSkillInventory(TrainingRun::query()->latest('id')->firstOrFail()))->budgetRefusal($entries, 0);

        if ($refusal === null) {
            return null;
        }

        return preg_match('/(\d+) planned/', (string) $refusal, $matches) === 1 ? (int) $matches[1] : null;
    }

    public function test_a_prerequisite_the_plan_carries_is_netted_once_not_charged_twice(): void
    {
        // The rule the page mirrors, exercised directly so a fixture change cannot hide it: a row
        // whose prerequisite is also one of the quoted rows drops its own prerequisite share.
        $rows = [
            ['name' => 'Dependent', 'export_id' => 'export:9', 'cost' => 323, 'prerequisite_export_id' => 'export:1', 'prerequisite_cost' => 40],
            ['name' => 'Prerequisite', 'export_id' => 'export:1', 'cost' => 40, 'prerequisite_export_id' => null, 'prerequisite_cost' => null],
        ];

        // 323 + 40 raw; 283 + 40 quoted. The share is subtracted once — not added, not counted twice.
        $this->assertSame(323, array_sum(RunSkillInventory::quotedCosts($rows)));
    }
}
