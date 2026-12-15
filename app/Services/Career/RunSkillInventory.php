<?php

declare(strict_types=1);

namespace App\Services\Career;

use App\Enums\SkillAcquisition;
use App\Models\Skill;
use App\Models\TrainingRun;
use App\Services\HintDiscount;

/**
 * One read model for the run's learned skills, received hints and priced availability.
 * A plan alone is not evidence that a skill has become learnable. Reading never writes pivots.
 */
final class RunSkillInventory
{
    /** @var array<string, array<string, mixed>> */
    private array $records = [];

    /** @var array<int, array<string, mixed>> */
    private array $imported;

    public function __construct(private readonly TrainingRun $run)
    {
        $run->loadMissing(['characterCard', 'skills', 'skillLevels']);
        $this->imported = ImportedRunEvidence::skills($run);
        $card = $run->characterCard;
        $formIds = array_values(array_unique([
            ...($card->skills_unique ?? []),
            ...($card->skills_innate ?? []),
            ...($card->skills_awakening ?? []),
        ]));

        if ($this->imported !== []) {
            $formIds = array_values(array_intersect($formIds, array_keys($this->imported)));
        }

        $catalogIds = array_values(array_unique([...$formIds, ...array_keys($this->imported)]));
        $catalog = Skill::query()->availableOnGlobal()->whereIn('export_id', $catalogIds)->get()->keyBy('export_id');

        foreach ($formIds as $exportId) {
            $skill = $catalog->get($exportId);

            if ($skill !== null) {
                $this->records[$this->key($skill)] = $this->record($skill, (int) $exportId, null, true);
            }
        }

        foreach ($this->imported as $exportId => $evidence) {
            $skill = $catalog->get($exportId);

            if ($skill === null && isset($evidence['legacy_seed_export_id'])) {
                $skill = $run->skills->firstWhere('export_id', (int) $evidence['legacy_seed_export_id']);
            }

            $this->records['export:'.$exportId] = $this->record($skill, $exportId, $evidence, true);
        }

        $levels = $run->skillLevels->pluck('current_level', 'skill_id');

        foreach ($run->skills as $skill) {
            $key = $this->key($skill);
            $record = $this->records[$key] ?? $this->record($skill, $skill->export_id, null, false);
            $hint = $skill->pivot->hint_level;
            $record['skill'] = $skill;
            $record['status'] = $skill->pivot->status;
            $record['hint_level'] = $hint;
            $record['available'] = $record['available']
                || $skill->pivot->status === SkillAcquisition::Acquired->value
                || $hint !== null;
            $record['recorded'] = [
                'status' => $skill->pivot->status,
                'turn' => $skill->pivot->turn_acquired,
                'current_level' => $levels->get($skill->id) ?? $record['current_level'],
                'hint_level' => $hint,
            ];
            $record['current_level'] = $record['recorded']['current_level'];
            $record['manual_hint'] = $record['evidence'] !== null
                && $hint !== ($record['evidence']['hint_level'] ?? null);
            $this->records[$key] = $record;
        }
    }

    /** @return list<array<string, mixed>> */
    public function rows(): array
    {
        return array_values($this->records);
    }

    /** @return array<string, mixed>|null */
    public function forSkill(Skill $skill): ?array
    {
        return $this->records[$this->key($skill)] ?? null;
    }

    /** @return list<int> */
    public function availableExportIds(): array
    {
        return array_values(array_filter(array_map(
            static fn (array $record): ?int => $record['available'] ? $record['export_id'] : null,
            $this->records,
        ), static fn (?int $id): bool => $id !== null));
    }

    /**
     * A quoted gold price includes its unowned prerequisite. The stored observation identifies
     * that component; it is removed only when the prerequisite is already owned or selected.
     *
     * @param  array<string, mixed>  $record
     * @param  list<string>  $included
     */
    public function cost(array $record, array $included = []): ?int
    {
        $evidence = $record['evidence'];
        $cost = $this->unitCost($record);

        if ($cost === null || ! isset($evidence['prerequisite_export_id'])) {
            return $cost;
        }

        $prerequisiteKey = 'export:'.$evidence['prerequisite_export_id'];
        $prerequisite = $this->records[$prerequisiteKey] ?? null;

        if (($prerequisite['status'] ?? null) === SkillAcquisition::Acquired->value
            || in_array($prerequisiteKey, $included, true)) {
            return $cost;
        }

        $prerequisiteCost = $prerequisite === null
            ? $evidence['observed_prerequisite_cost']
            : $this->unitCost($prerequisite);

        return $prerequisiteCost === null ? null : $cost + $prerequisiteCost;
    }

    /** @param array<string, mixed> $record */
    public function prerequisiteCost(array $record): ?int
    {
        $total = $this->cost($record);
        $unit = $this->unitCost($record);

        return $total === null || $unit === null ? null : $total - $unit;
    }

    /**
     * Prices a set of displayed quotes without counting a shared or selected prerequisite twice.
     *
     * @param  list<array<string, mixed>>  $rows
     * @return array<string, int|null>
     */
    public static function quotedCosts(array $rows): array
    {
        $selected = array_column($rows, 'export_id');
        $prerequisites = [];
        $costs = [];

        foreach ($rows as $row) {
            $cost = $row['cost'];
            $prerequisite = $row['prerequisite_export_id'] ?? null;
            $prerequisiteCost = $row['prerequisite_cost'] ?? null;

            if ($cost !== null && $prerequisite !== null && $prerequisiteCost !== null) {
                if (in_array($prerequisite, $selected, true) || isset($prerequisites[$prerequisite])) {
                    $cost -= $prerequisiteCost;
                }

                $prerequisites[$prerequisite] = true;
            }

            $costs[$row['name']] = $cost;
        }

        return $costs;
    }

    /** @param array<string, mixed> $record */
    private function unitCost(array $record): ?int
    {
        $evidence = $record['evidence'];

        if ($evidence !== null && ! $record['manual_hint']) {
            $observed = $evidence['observed_cost'] ?? null;

            return $observed === null ? null : $observed - ($evidence['observed_prerequisite_cost'] ?? 0);
        }

        $base = $record['base_cost'];

        return $base === null || $record['hint_level'] === null
            ? $base
            : HintDiscount::price($base, $record['hint_level']);
    }

    /**
     * The existing acquisition endpoint's budget rule, sharing the planner's exact prices.
     * Snapshot-owned skills were bought before its remaining-SP reading and are never charged again.
     *
     * @param  list<array<string, mixed>>  $entries
     */
    public function budgetRefusal(array $entries, ?int $sp): ?string
    {
        return $this->quote($entries, $sp)['refusal'];
    }

    /**
     * Apply the complete batch to a private projection before pricing any prerequisites.
     * Reading an omitted hint from the original inventory matches the pivot write path.
     *
     * @param  list<array<string, mixed>>  $entries
     * @return array{total: ?int, remaining: ?int, refusal: ?string}
     */
    public function quote(array $entries, ?int $sp): array
    {
        $projected = clone $this;
        $postedKeys = [];
        $postedSkills = Skill::query()->availableOnGlobal()
            ->whereIn('id', array_column($entries, 'skill_id'))->get()->keyBy('id');

        foreach ($entries as $entry) {
            $skill = $postedSkills->get((int) $entry['skill_id']);

            if ($skill === null) {
                return ['total' => null, 'remaining' => null, 'refusal' => 'A selected skill is no longer available. Refresh the planner.'];
            }

            $key = $this->key($skill);
            $record = $this->records[$key] ?? $this->record($skill, $skill->export_id, null, false);
            $existing = $record['skill'];
            if (isset($postedKeys[$key]) || ($existing !== null && $existing->id !== $skill->id)) {
                return ['total' => null, 'remaining' => null, 'refusal' => 'The plan contains a duplicate skill. Refresh the planner.'];
            }
            // A hint edit is conditional on the observed hint and acquisition state. Imported
            // availability has no acquisition enum until its first Suggested pivot is recorded.
            if ($entry['hint_only'] ?? false) {
                $status = $record['status'] === 'Available' ? SkillAcquisition::Suggested->value : $record['status'];
                $previous = $entry['previous_hint'] ?? null;
                if (! isset($this->records[$key]) || ! $record['available'] || $entry['status'] !== $status
                    || ! array_key_exists('previous_hint', $entry) || ! array_key_exists('hint_level', $entry)
                    || ($entry['purchase'] ?? false) || ($entry['add_only'] ?? false)
                    || ($previous === null ? null : (int) $previous) !== $record['hint_level']) {
                    return ['total' => null, 'remaining' => null, 'refusal' => 'Skill changed. Refresh the planner before editing the hint.'];
                }
            }
            // A suggestion from a stale picker must never reverse a recorded outcome.
            if (($entry['add_only'] ?? false) && ($entry['status'] !== SkillAcquisition::Suggested->value
                || in_array($record['status'], [SkillAcquisition::Acquired->value, SkillAcquisition::Skipped->value], true))) {
                return ['total' => null, 'remaining' => null, 'refusal' => 'The skill status changed. Refresh the planner before adding it.'];
            }
            // Historical outcome entry is allowed without a budget. A purchase requires both
            // a confirmed source and a recorded balance, priced with the existing hint.
            if (($entry['purchase'] ?? false) && $sp === null) {
                return ['total' => null, 'remaining' => null, 'refusal' => 'Record Skill Points before learning planned skills.'];
            }
            if (($entry['purchase'] ?? false) && (
                ! isset($this->records[$key])
                || ! $record['available']
                || array_key_exists('hint_level', $entry)
                || $record['status'] === SkillAcquisition::Acquired->value
                || $entry['status'] !== SkillAcquisition::Acquired->value
            )) {
                return ['total' => null, 'remaining' => null, 'refusal' => 'The checked selection has changed. Refresh the planner.'];
            }

            $postedKeys[$key] = true;
            $record['status'] = $entry['status'];

            if (array_key_exists('hint_level', $entry)) {
                $record['hint_level'] = $entry['hint_level'] === null ? null : (int) $entry['hint_level'];
                $record['manual_hint'] = $record['evidence'] !== null
                    && $record['hint_level'] !== ($record['evidence']['hint_level'] ?? null);
            }

            $projected->records[$key] = $record;
        }

        $spend = 0;
        $included = [];

        foreach ($projected->records as $record) {
            if ($record['status'] !== SkillAcquisition::Acquired->value || $this->snapshotOwned($record)) {
                continue;
            }

            $cost = $projected->cost($record, $included);

            if ($cost === null) {
                return [
                    'total' => null,
                    'remaining' => null,
                    'refusal' => $sp === null ? null : 'The plan includes '.$record['name'].', whose cost is not recorded. Confirm its cost before learning it.',
                ];
            }

            $spend += $cost;
            if (isset($record['evidence']['prerequisite_export_id'])) {
                $included[] = 'export:'.$record['evidence']['prerequisite_export_id'];
            }
        }

        return [
            'total' => $spend,
            'remaining' => $sp === null ? null : $sp - $spend,
            'refusal' => $sp === null || $spend <= $sp ? null
                : "The plan exceeds this run's Skill Points: {$spend} planned against {$sp} recorded, counting skills already acquired.",
        ];
    }

    /** @param array<string, mixed> $record */
    private function snapshotOwned(array $record): bool
    {
        return ($record['evidence']['status'] ?? null) === SkillAcquisition::Acquired->value;
    }

    private function key(Skill $skill): string
    {
        foreach ($this->imported as $exportId => $evidence) {
            if (isset($evidence['legacy_seed_export_id']) && $evidence['legacy_seed_export_id'] === $skill->export_id) {
                return 'export:'.$exportId;
            }
        }

        return $skill->export_id === null ? 'id:'.$skill->id : 'export:'.$skill->export_id;
    }

    /**
     * @param  array<string, mixed>|null  $evidence
     * @return array<string, mixed>
     */
    private function record(?Skill $skill, ?int $exportId, ?array $evidence, bool $available): array
    {
        $status = $evidence['status'] ?? 'Available';

        return [
            'skill' => $skill,
            'export_id' => $exportId,
            'name' => $evidence['name'] ?? $skill->name ?? '',
            'status' => $status,
            'available' => $available,
            'base_cost' => $evidence['base_cost'] ?? $skill?->sp_cost,
            'hint_level' => $evidence['hint_level'] ?? null,
            'current_level' => $evidence['current_level'] ?? null,
            'recorded' => $evidence === null ? null : [
                'status' => $status,
                'turn' => null,
                'current_level' => $evidence['current_level'] ?? null,
                'hint_level' => $evidence['hint_level'] ?? null,
            ],
            'evidence' => $evidence,
            'manual_hint' => false,
        ];
    }
}
