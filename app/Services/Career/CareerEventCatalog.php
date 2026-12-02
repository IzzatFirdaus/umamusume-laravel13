<?php

declare(strict_types=1);

namespace App\Services\Career;

use App\Models\Skill;
use App\Models\SupportCard;
use App\Models\TrainingRun;

/**
 * Eligible events and evidence for this career, kept separate from its TurnEvent log.
 * Read-only reconstruction never creates a choice, occurrence date, reward or bond change.
 */
final class CareerEventCatalog
{
    /** @var array<string, mixed>|null */
    private readonly ?array $report;

    /** @var array<int, array<string, mixed>> */
    private array $skills = [];

    /** @var list<int> */
    private readonly array $recordedSupportIds;

    private readonly ?int $currentTurn;

    public function __construct(private readonly TrainingRun $run)
    {
        $run->loadMissing(['characterCard', 'deckSlots.supportCard', 'turnEntries']);
        $this->report = ImportedRunEvidence::forRun($run);
        $this->currentTurn = $run->careerPosition()?->turnIndex;
        $this->recordedSupportIds = $run->deckSlots
            ->map(static fn ($slot): int => (int) $slot->supportCard->support_id)
            ->values()->all();

        foreach ((new RunSkillInventory($run))->rows() as $record) {
            if ($record['export_id'] === null || ! $record['available']
                || ($record['recorded'] === null && $record['evidence'] === null)) {
                continue;
            }

            if ($record['status'] === 'Acquired' || (int) ($record['hint_level'] ?? 0) > 0) {
                $this->skills[(int) $record['export_id']] = $record;
            }
        }
    }

    /** @return array{items: list<array<string, mixed>>, coverage: list<string>, snapshot_turn: int|null, history_note: string|null} */
    public function forRun(): array
    {
        $items = [];
        $coverage = [];
        $traineeId = $this->run->characterCard?->card_id;
        $trainee = config('career_events.trainees.'.($traineeId ?? 0));

        if (is_array($trainee) && $this->run->hasScenario()
            && in_array($this->run->scenarioKey(), $trainee['scenarios'], true)) {
            $items = $this->group($trainee, 'trainee', (string) $traineeId);
            $common = config('career_events.common.'.($trainee['common_group'] ?? ''));

            if (is_array($common)) {
                $items = [...$items, ...$this->group($common, 'trainee', 'common')];
            }
        } else {
            $coverage[] = 'This trainee and scenario combination has no sourced event catalog yet. Recorded events remain available below.';
        }

        $scenario = $this->run->scenarioKey();
        $scenarioGroup = config('career_events.scenarios.'.$scenario);

        if (is_array($scenarioGroup)) {
            $scenarioGroup['owner'] = (string) config('scenarios.scenarios.'.$scenario.'.label');
            $items = [...$items, ...$this->group($scenarioGroup, 'scenario', $scenario)];
            $coverage[] = 'Scenario entries include every milestone and encounter described by the linked source. Descriptive labels are marked; the source does not provide a complete list of Global story-event titles.';
        } else {
            $coverage[] = 'This scenario has no sourced event catalog yet.';
        }

        foreach ($this->run->deckSlots as $slot) {
            $support = $this->forSupport($slot->supportCard);
            $items = [...$items, ...$support['items']];

            if (! $support['covered']) {
                $coverage[] = $slot->supportCard->displayName().': event catalog not available for this card.';
            }
        }

        $coverage[] = 'Catalog eligibility does not mean an event happened. Shared rewards identify possible sources; inferred completion does not add a dated entry to the recorded history.';

        return [
            'items' => $items,
            'coverage' => $coverage,
            'snapshot_turn' => $this->currentTurn,
            'history_note' => $this->report === null ? null
                : 'These are saved log entries. Their event names, choices and dates are not independently confirmed by the imported screenshot report. Catalog evidence is shown separately above.',
        ];
    }

    /** @return array{items: list<array<string, mixed>>, covered: bool, recorded_deck: bool, chain_completed: int, chain_length: int} */
    public function forSupport(SupportCard $card): array
    {
        $group = config('career_events.supports.'.$card->support_id);
        $recorded = in_array($card->support_id, $this->recordedSupportIds, true);
        $items = is_array($group) ? $this->group($group, 'support', (string) $card->support_id, $recorded) : [];
        $chain = array_values(array_filter($items, static fn (array $row): bool => $row['kind'] === 'chain'));

        return [
            'items' => $items,
            'covered' => is_array($group),
            'recorded_deck' => $recorded,
            'chain_completed' => count(array_filter($chain, static fn (array $row): bool => $row['status'] === 'inferred')),
            'chain_length' => count($chain),
        ];
    }

    /**
     * @param  array<string, mixed>  $group
     * @return list<array<string, mixed>>
     */
    private function group(array $group, string $category, string $ownerId, bool $useRunEvidence = true): array
    {
        $rows = [];
        $lastInferredStage = 0;
        $chainEvidence = [];

        foreach ($group['events'] as $definition) {
            $signals = $useRunEvidence ? $this->skillEvidence($definition['skills'] ?? []) : [];
            $turn = $definition['turn'] ?? null;
            $status = 'possible';
            $reason = 'Eligible event; occurrence, choice and outcome are not recorded.';

            if ($turn !== null && $this->currentTurn !== null && $turn > $this->currentTurn) {
                $status = 'upcoming';
                $reason = 'The published event date is after this run\'s current position.';
            } elseif ($category === 'trainee' && $definition['kind'] === 'fixed'
                && $turn !== null && $this->currentTurn !== null && $turn < $this->currentTurn) {
                $status = 'inferred';
                $reason = 'The fixed event date has passed in this career. Occurrence is inferred from progression; the chosen option and rewards are unknown.';
            } elseif ($category !== 'scenario' && $signals !== []) {
                $exclusive = ($definition['signal'] ?? null) === 'exclusive' && $this->report !== null;
                $status = $exclusive ? 'inferred' : 'ambiguous';
                $reason = $exclusive
                    ? 'The received skill identifies this chain reward within the documented deck. Completion is inferred; the event turn and choices are unknown.'
                    : 'A received skill is compatible with this event, but other sources can grant it. Completion is not established.';

                if ($exclusive && isset($definition['stage'])) {
                    $lastInferredStage = max($lastInferredStage, $definition['stage']);
                    $chainEvidence = $signals;
                }
            }

            if ($category === 'scenario') {
                [$status, $reason] = $this->scenarioState($definition, $status, $reason);
            }

            $rows[] = [
                'key' => $category.':'.$ownerId.':'.$definition['key'],
                'name' => $definition['name'],
                'category' => $category,
                'category_label' => match ($category) {
                    'trainee' => 'Trainee', 'support' => 'Support card', default => 'Scenario',
                },
                'owner' => $group['owner'],
                'kind' => $definition['kind'],
                'stage' => $definition['stage'] ?? null,
                'scheduled_turn' => $turn,
                'schedule' => $turn === null ? null : CareerPositionLabel::forTurn($turn),
                'status' => $status,
                'status_label' => self::statusLabel($status),
                'evidence' => $reason,
                'note' => $definition['note'] ?? null,
                'skills' => $signals,
                'source_url' => $definition['source_url'] ?? $group['source_url'],
                'source_section' => $definition['source_section'] ?? $group['source_section'],
                'report_source' => $useRunEvidence && $status !== 'recorded' ? ($this->report['source_label'] ?? null) : null,
            ];
        }

        foreach ($rows as &$row) {
            if ($row['stage'] !== null && $row['stage'] <= $lastInferredStage && $row['status'] !== 'inferred') {
                $row['status'] = 'inferred';
                $row['status_label'] = self::statusLabel('inferred');
                $row['evidence'] = 'A later reward in this ordered chain was received, implying this preceding stage. No event turn, choice or rewards are reconstructed.';
                $row['skills'] = $chainEvidence;
            }
        }
        unset($row);

        return $rows;
    }

    /**
     * @param  list<int>  $ids
     * @return list<array{export_id: int, name: string, state: string, hint_level: int|null, source: string}>
     */
    private function skillEvidence(array $ids): array
    {
        $evidence = [];

        foreach ($ids as $id) {
            $skill = $this->skills[$id] ?? null;

            if ($skill === null) {
                continue;
            }

            // Inventory display rows include imported readings under `recorded` too. A loaded
            // run-skill pivot identifies the persisted override that owns current status and hint.
            $model = $skill['skill'];
            $persisted = $model instanceof Skill && $model->relationLoaded('pivot');

            $evidence[] = [
                'export_id' => $id,
                'name' => $skill['name'],
                'state' => $skill['status'] === 'Acquired' ? 'Purchased' : 'Received, unpurchased',
                'hint_level' => $skill['hint_level'],
                'source' => $persisted
                    ? 'Recorded run skill (current status and hint level)'
                    : ($skill['evidence']['source_section'] ?? 'Received skill evidence'),
            ];
        }

        return $evidence;
    }

    /**
     * @param  array<string, mixed>  $definition
     * @return array{string, string}
     */
    private function scenarioState(array $definition, string $status, string $reason): array
    {
        $rule = $definition['rule'] ?? null;

        if ($rule === 'round') {
            $this->run->loadMissing('preseasonRounds');
            $outcome = $this->run->preseasonRounds->firstWhere('round', $definition['round'])?->outcome;

            if ($outcome !== null) {
                return ['recorded', 'Recorded result: '.($outcome === 'WIN' ? 'Won' : 'Lost')
                    .'. The Trainer\'s stored round outcome takes precedence over the imported report. Individual race results and choices are not reconstructed.'];
            }
        }

        if ($status === 'upcoming') {
            return [$status, $reason];
        }

        if ($rule === 'round' && in_array($definition['turn'], $this->report['won_round_turns'] ?? [], true)) {
            return ['observed', 'The imported report records a win in this preseason round. Individual race results and choices are not recorded.'];
        }

        if ($rule === 'team_name' && $this->run->team_name !== null) {
            return ['inferred', 'The recorded team name shows that selection occurred. It does not establish a finals win or its skill reward.'];
        }

        if (($rule === 'rank_s' && in_array($this->run->team_rank, ['S', 'S+'], true))
            || ($rule === 'rank_s_plus' && $this->run->team_rank === 'S+')) {
            return ['inferred', 'The recorded team rank meets this automatic event\'s trigger. No individual event date or choice is recorded.'];
        }

        if ($rule === 'burst' && ($this->run->spirit_bursts_count ?? 0) > 0) {
            return ['inferred', $this->run->spirit_bursts_count.' Spirit Bursts are recorded in aggregate. Their individual dates and participants are unknown.'];
        }

        if ($rule === 'extreme_burst' && ($this->run->extreme_bursts_count ?? 0) > 0) {
            return ['inferred', $this->run->extreme_bursts_count.' Extreme Spirit Bursts are recorded in aggregate. Their individual dates and participants are unknown.'];
        }

        return [$status, $reason];
    }

    private static function statusLabel(string $status): string
    {
        return match ($status) {
            'recorded' => 'Recorded outcome',
            'observed' => 'Observed in report',
            'inferred' => 'Inferred completed',
            'ambiguous' => 'Possible source',
            'upcoming' => 'Upcoming',
            default => 'Possible / unrecorded',
        };
    }
}
