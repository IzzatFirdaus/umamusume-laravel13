<?php

declare(strict_types=1);

namespace App\Services\Career;

use App\Enums\RaceEntryStatus;
use App\Enums\TraineeGoalType;
use App\Models\RaceCatalogSlot;
use App\Models\RaceEntry;
use App\Models\TraineeGoal;
use App\Models\TrainingRun;

/**
 * Reconstructs goal clearance from a sourced imported snapshot (PRD US-10, FR-C-1).
 *
 * A cleared objective is not an exact race result. These readings supplement the run without
 * manufacturing RaceEntry or TurnEntry rows, rewards, finishing places, or event choices.
 */
final class CareerGoalEvidence
{
    public static function recordedMissedPlacement(TrainingRun $run, ?int $slotId, TraineeGoalType $type, ?int $requiredPlacement): bool
    {
        if ($slotId === null || $type !== TraineeGoalType::Placement || $requiredPlacement === null) {
            return false;
        }

        $run->loadMissing('raceEntries');
        $entries = $run->raceEntries->where('race_catalog_slot_id', $slotId);

        return $entries->contains(
            static fn (RaceEntry $entry): bool => $entry->status === RaceEntryStatus::Completed
                && $entry->placement !== null
                && (int) $entry->placement > (int) $requiredPlacement,
        );
    }

    /** @param  array<string, mixed>  $snapshot */
    private static function matchesObjective(TraineeGoal $goal, array $snapshot): bool
    {
        $expected = $snapshot['goals'][$goal->turn] ?? null;
        if ($expected === null || $goal->race_catalog_slot_id === null) {
            return false;
        }

        $slot = $goal->raceCatalogSlot;
        $turn = (($goal->turn - 1) % TrainingRun::TURNS_PER_YEAR) + 1;

        return $slot !== null && $slot->id === $goal->race_catalog_slot_id
            && $slot->scenario_key === null
            && $slot->race_id === $expected['race_id']
            && $slot->title === $expected['title']
            && $slot->year === $goal->career_year
            && $slot->year === intdiv($goal->turn - 1, TrainingRun::TURNS_PER_YEAR) + 1
            && $slot->turn === $turn
            && $slot->month === intdiv($turn + 1, 2)
            && $slot->half === ($turn % 2 === 0 ? 'Late' : 'Early')
            && $goal->required_placement === $expected['placement']
            && $goal->goal_type === ($expected['placement'] === 0 ? TraineeGoalType::Participate : TraineeGoalType::Placement);
    }

    /**
     * @return array{kind: string, label: string, source: string, description: string}|null
     */
    public static function forGoal(TrainingRun $run, TraineeGoal $goal): ?array
    {
        if ($goal->global_unreleased || $goal->umamusume_id !== $run->umamusume_id
            || ! in_array($goal->goal_type, [TraineeGoalType::Participate, TraineeGoalType::Placement], true)) {
            return null;
        }

        $snapshot = ImportedRunEvidence::forRun($run);

        if ($snapshot === null || ! self::matchesObjective($goal, $snapshot)
            || $goal->turn >= $snapshot['snapshot_turn']) {
            return null;
        }

        $run->loadMissing('raceEntries');
        $entries = $run->raceEntries->where('race_catalog_slot_id', $goal->race_catalog_slot_id);

        // Explicit contrary results remain visible. Missing placements are compatible with the
        // report's "top 3" clearance and must not be replaced by an invented exact place.
        if ($goal->race_catalog_slot_id !== null && $entries->contains(
            static fn (RaceEntry $entry): bool => in_array(
                $entry->status,
                [RaceEntryStatus::Skipped, RaceEntryStatus::NotOffered],
                true,
            ) || ($entry->status === RaceEntryStatus::Completed
                && $goal->goal_type === TraineeGoalType::Placement
                && $entry->placement !== null && $goal->required_placement !== null
                && $entry->placement > $goal->required_placement),
        )) {
            return null;
        }

        $reported = in_array($goal->turn, $snapshot['cleared_goal_turns'], true);

        return [
            'kind' => $reported ? 'reported' : 'inferred',
            'label' => $reported ? 'Completed (report)' : 'Completed (inferred)',
            'source' => $snapshot['source_label'].' - Unity Cup state; '.$goal->source_url,
            'description' => $reported
                ? 'The imported report marks this goal CLEAR. The exact finishing place is not inferred.'
                : 'Inferred from the sourced Senior snapshot and this trainee\'s mandatory goal sequence. '
                    .'The earlier goal was cleared; no exact finishing place or rewards are reconstructed.',
        ];
    }

    /**
     * @return array{kind: string, label: string, source: string, description: string}|null
     */
    public static function forSlot(TrainingRun $run, RaceCatalogSlot $slot): ?array
    {
        if (ImportedRunEvidence::forRun($run) === null) {
            return null;
        }

        $goal = TraineeGoal::query()
            ->where('umamusume_id', $run->umamusume_id)
            ->where('race_catalog_slot_id', $slot->id)
            ->first();

        if ($goal !== null && self::recordedMissedPlacement($run, $slot->id, $goal->goal_type, $goal->required_placement)) {
            return null;
        }

        return $goal === null ? null : self::forGoal($run, $goal);
    }

    /**
     * Source-supported history missing from the ordinary log. Calendar dates are deadlines,
     * never fabricated observations of a past turn's stats (PRD FR-C-2).
     *
     * @return list<array<string, mixed>>
     */
    public static function timelineRows(TrainingRun $run): array
    {
        $snapshot = ImportedRunEvidence::forRun($run);

        if ($snapshot === null) {
            return [];
        }

        $run->loadMissing(['raceEntries', 'preseasonRounds']);
        $goals = TraineeGoal::query()
            ->where('umamusume_id', $run->umamusume_id)
            ->whereIn('turn', array_keys($snapshot['goals']))
            ->where('global_unreleased', false)
            ->whereIn('goal_type', [TraineeGoalType::Participate->value, TraineeGoalType::Placement->value])
            ->with('raceCatalogSlot')
            ->orderBy('turn')
            ->orderBy('source_order')
            ->get();

        $rows = [];

        foreach ($goals as $goal) {
            if (! self::matchesObjective($goal, $snapshot)) {
                continue;
            }

            if ($goal->race_catalog_slot_id !== null
                && $run->raceEntries->contains('race_catalog_slot_id', $goal->race_catalog_slot_id)) {
                continue;
            }

            $evidence = self::forGoal($run, $goal);
            $rows[] = self::timelineRow(
                'goal-'.$goal->id,
                'goal',
                'Goal',
                $goal->turn,
                $goal->obligationLine(),
                $evidence['label'] ?? 'Upcoming goal',
                $evidence['description'] ?? 'The goal is scheduled after the imported snapshot; no result is recorded.',
                $evidence['source'] ?? $goal->source_url,
                route('runs.races.decision', $run),
                $evidence === null ? '○' : '●',
            );
        }

        foreach ($snapshot['won_round_turns'] as $index => $turn) {
            $round = $index + 1;
            $recorded = $run->preseasonRounds->firstWhere('round', $round)?->outcome;
            $rows[] = self::timelineRow(
                'reported-team-round-'.$round,
                'scenario',
                'Scenario round',
                $turn,
                'Team race round '.$round,
                match ($recorded) {
                    'WIN' => 'Won (recorded)',
                    'LOSS' => 'Lost (recorded)',
                    default => 'Won (report)',
                },
                $recorded === null
                    ? 'The report\'s round-history panel records this win. Individual race places and rewards are not recorded.'
                    : 'The Trainer\'s recorded round outcome takes precedence over the imported report.',
                $recorded === null ? $snapshot['source_label'].' - Unity Cup state' : 'Recorded preseason round',
                route('runs.events.decision', $run),
                $recorded === 'LOSS' ? '×' : '●',
            );
        }

        return $rows;
    }

    /**
     * @return array<string, mixed>
     */
    private static function timelineRow(
        string $key,
        string $kind,
        string $kindLabel,
        int $turn,
        string $label,
        string $result,
        string $description,
        string $source,
        string $url,
        string $glyph,
    ): array {
        return [
            'key' => $key,
            'kind' => $kind,
            'kind_label' => $kindLabel,
            'glyph' => $glyph,
            'turn' => $turn,
            'action_label' => $label,
            'before' => null,
            'actual' => null,
            'energy_reading' => null,
            'mood' => null,
            'result' => $result,
            'evidence_title' => $description.' Source: '.$source,
            'date_basis' => 'Calendar deadline',
            'corrected' => false,
            'correction_id' => null,
            'decision_url' => $url,
        ];
    }
}
