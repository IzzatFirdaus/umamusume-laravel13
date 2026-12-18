<?php

declare(strict_types=1);

namespace App\Http\Controllers\Career;

use App\Enums\TurnEventType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInheritanceEventRequest;
use App\Models\Legacy\LegacySelectionPayload;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\TurnEvent;
use App\Services\ScenarioCaps;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The Inheritance Event, `SCR-CAR-015` (SCREEN-013, plan §8 D12). Record-only inheritance tracking.
 *
 * **Two clearly separate regions.** Predicted (sourced probabilities, never a computed total) and
 * Observed (what the Trainer entered, always Confirmed). Each has its own heading and badge
 * (Estimated vs Confirmed) per the antislop-ui rule and the screen-spec correction row.
 *
 * **Predicted section.** Parent and grandparent Sparks from the run's `legacy_selection`. The
 * "expected inheritance" / factor outlook is NOT computed: it renders `N/A` with a `title` citing
 * `ADR-0020` §3. A sourced star-roll odds table (UMAMUSUME_REFERENCE.md §1.5.3) may be shown as
 * Estimated, never summed into a single number.
 *
 * **Observed section.** A form to record the inspiration result the Trainer saw in the game
 * (which Sparks activated, previous inheritance), posted through the existing TurnEvent mechanism
 * with `event_type = Inheritance`. The write reuses no new route or Form Request beyond what the
 * TurnEvent model already accepts.
 *
 * **Milestone timeline.** Three fixed inheritance moments (REFERENCE §1.5.1): career start,
 * Classic Early April, Senior Early April. Glyphs: ● completed, ◉ current, ○ upcoming, × missed.
 * No hard-coded "Classic April" — the labels come from the run's turn/year position.
 *
 * **Nothing computes an outcome.** No Affinity payout, no Spark roll chance, no stat projection,
 * no recommended combination (ADR-0020 §3, PRD §6 non-goal 3).
 */
class InheritanceEventController extends Controller
{
    /**
     * The three inheritance milestones, in order (REFERENCE §1.5.1).
     * Career start = turn 1. Classic Early April = turn 31 (position 7 of year 2).
     * Senior Early April = turn 55 (position 7 of year 3).
     *
     * @var list<array{key: string, label: string, turn: int}>
     */
    private const MILESTONES = [
        ['key' => 'career_start', 'label' => 'Career Start', 'turn' => 1],
        ['key' => 'classic_april', 'label' => 'Classic Early April', 'turn' => 31],
        ['key' => 'senior_april', 'label' => 'Senior Early April', 'turn' => 55],
    ];

    public function show(TrainingRun $run): Response
    {
        $run->load(['umamusume', 'turnEntries', 'turnEvents', 'inheritanceParentA', 'inheritanceParentB']);

        $legacy = $run->legacySelection();
        $observedEvents = $this->observedEvents($run);
        $milestones = $this->milestoneStatus($run);
        $starRollTable = $this->starRollTable();

        $parentNames = [
            $run->inheritanceParentA?->name,
            $run->inheritanceParentB?->name,
        ];

        return Inertia::render('Career/InheritanceEvent', [
            'run' => $this->runSection($run),
            'legacy' => $legacy ? $this->legacySection($legacy, $parentNames) : null,
            'predicted' => $this->predictedSection($legacy, $starRollTable),
            'observed' => $this->observedSection($run, $observedEvents),
            'milestones' => $milestones,
            'write' => $this->writeSection($run),
            'empty' => $this->emptyState($run, $legacy),
            // The caps the HFW's before/after table compares against: the entered ceiling where the
            // run carries one, the scenario's published cap otherwise. Never the two collapsed.
            'caps' => $this->caps($run),
        ]);
    }

    /**
     * The five caps this run actually carries, in the matrix's stat order.
     *
     * @return list<array{stat: string, value: int|null, source: string}>
     */
    private function caps(TrainingRun $run): array
    {
        $published = ScenarioCaps::scenarioCaps($run);
        $entered = ScenarioCaps::enteredCaps($run);

        $rows = [];

        foreach (['Speed', 'Stamina', 'Power', 'Guts', 'Wit'] as $stat) {
            $enteredValue = $entered[$stat] ?? null;
            $publishedValue = $published[$stat] ?? null;
            $value = $enteredValue ?? $publishedValue;

            $rows[] = [
                'stat' => $stat,
                'value' => $value,
                'source' => $enteredValue !== null ? 'entered' : ($publishedValue !== null ? 'scenario' : 'not recorded'),
            ];
        }

        return $rows;
    }

    public function store(StoreInheritanceEventRequest $request, TrainingRun $run): RedirectResponse
    {
        $validated = $request->validated();

        TurnEvent::create([
            'training_run_id' => $run->id,
            'turn' => $validated['turn'],
            'event_type' => TurnEventType::Inheritance,
            'source_name' => $validated['source_name'],
            // Choice is optional on the request; validated() omits an absent nullable key, so read
            // the three optional fields with a null fallback rather than indexing them blindly.
            'choice_label' => $validated['choice_label'] ?? null,
            'deltas' => $validated['deltas'] ?? null,
            'origin_note' => $validated['origin_note'] ?? null,
        ]);

        return redirect()->route('runs.inheritance', $run)->with('status', 'Inheritance event recorded.');
    }

    /**
     * @return array{id: int, trainee: string, trainee_ja: string|null, scenario_label: string, status_label: string, run_url: string, cockpit_url: string, timeline_url: string, career_position: array<string, mixed>|null}
     */
    private function runSection(TrainingRun $run): array
    {
        return [
            'id' => $run->id,
            'trainee' => $run->umamusume->name,
            'trainee_ja' => $run->umamusume->name_ja,
            'scenario_label' => $run->hasScenario()
                ? (string) config('scenarios.scenarios.'.$run->scenarioKey().'.label', $run->scenarioKey())
                : 'No scenario set',
            'status_label' => $run->status->label(),
            'run_url' => route('runs.cockpit', $run),
            'cockpit_url' => route('runs.cockpit', $run),
            // D04: where a Trainer checks history after an unconfirmed write before trying again.
            'timeline_url' => route('runs.timeline', $run),
            // R7-32: the turn prefill reads this where the run has logged nothing yet. A snapshot
            // entered at Senior Early October has no turns to add to, and deriving from an empty log
            // would send its first inheritance event back to Junior January.
            'career_position' => $run->careerPosition()?->toArray(),
        ];
    }

    /**
     * A parent's grandparent sparks, normalised to one list per ancestor slot.
     *
     * The stored key is aligned by ancestor index and absent on a names-only Legacy, so an unfilled slot
     * walks as an empty list rather than being skipped. The shape mirrors `sparks` so the renderer treats
     * both the same way.
     *
     * @param  array<string, mixed>  $legacyData
     * @return list<list<array{kind: string, kind_label: string, target: string|null, stars: int|null}>>
     */
    private function ancestorSparks(array $legacyData): array
    {
        $sparkKindLabels = LegacySelectionPayload::sparkKindLabels();
        $grouped = [];

        foreach ((array) ($legacyData['ancestors_sparks'] ?? []) as $ancestorSparks) {
            $sparks = [];

            foreach ((array) $ancestorSparks as $spark) {
                $sparks[] = [
                    'kind' => $spark['kind'],
                    'kind_label' => $sparkKindLabels[$spark['kind']] ?? ucfirst($spark['kind']),
                    'target' => $spark['target'],
                    'stars' => $spark['stars'],
                ];
            }

            $grouped[] = $sparks;
        }

        return $grouped;
    }

    /**
     * The legacy selection payload, flattened for the predicted section.
     *
     * @param  array{0: string|null, 1: string|null}  $parentNames
     * @return array{affinity: string|null, parents: list<array{slot: string, label: string, name: string|null, rank: int|null, is_guest: bool, ancestors: list<string|null>, sparks: list<array{kind: string, kind_label: string, target: string|null, stars: int|null}>, ancestors_sparks: list<list<array{kind: string, kind_label: string, target: string|null, stars: int|null}>>, spark_counts: list<array{kind: string, kind_label: string, count: int}>, blue_spark_bonus: array<string, int>}>}
     */
    private function legacySection(LegacySelectionPayload $legacy, array $parentNames): array
    {
        $sparkKindLabels = LegacySelectionPayload::sparkKindLabels();

        $parents = [];
        foreach ($legacy->legacies as $index => $legacyData) {
            $slot = $index === 0 ? 'parent_a' : 'parent_b';
            $label = $index === 0 ? 'Parent A' : 'Parent B';
            // The stored relation wins; a slot typed by name has no inheritance_parent row, so the
            // payload's own name is the fallback (UMAMUSUME_REFERENCE.md §1.5.4's rented-parent case).
            $name = $parentNames[$index] ?? (array_key_exists('name', $legacyData) ? $legacyData['name'] : null);

            $sparks = [];
            foreach ($legacyData['sparks'] as $spark) {
                $sparks[] = [
                    'kind' => $spark['kind'],
                    'kind_label' => $sparkKindLabels[$spark['kind']] ?? ucfirst($spark['kind']),
                    'target' => $spark['target'],
                    'stars' => $spark['stars'],
                ];
            }

            $sparkCounts = [];
            foreach (['blue', 'pink', 'green', 'white', 'scenario'] as $kind) {
                $count = count(array_filter($legacyData['sparks'], fn (array $s): bool => $s['kind'] === $kind));
                if ($count > 0) {
                    $sparkCounts[] = [
                        'kind' => $kind,
                        'kind_label' => $sparkKindLabels[$kind] ?? ucfirst($kind),
                        'count' => $count,
                    ];
                }
            }

            // Blue Spark stat bonus per §1.5.3: 1★=+5, 2★=+12, 3★=+21 per Blue Spark.
            $blueSparkBonus = LegacySelectionPayload::calculateBlueSparkBonus($legacyData['sparks']);

            $parents[] = [
                'slot' => $slot,
                'label' => $label,
                'name' => $name,
                'rank' => $legacyData['rank'] ?? null,
                // R7-33 / R7-80: the letter rank the Legacy step recorded. `AncestryGraph` composes the
                // same sentence for the Legacy Lab and the wizard; this page builds its own parent rows,
                // so it composes the same sentence here rather than sending two vocabularies for one
                // fact. The absence is named, never blank (AGENTS.md §5).
                'rank_label' => isset($legacyData['rank_letter'])
                    ? 'Rank '.(string) $legacyData['rank_letter']
                    : 'Rank not recorded',
                'ancestors_rank_letters' => $legacyData['ancestors_rank_letters'] ?? [],
                'is_guest' => $legacyData['is_guest'],
                // `ancestors` is a list of names, not slot records (`ADR-0010` Consequences §2): the
                // position is the slot, and the wizard writes names (`StoreLegacySelectionRequest`).
                'ancestors' => $legacyData['ancestors'],
                'sparks' => $sparks,
                // R6-08 facet (b): the Inheritance tile prints how many blue sparks the tree carries, and
                // the source's tree has six nodes (`UMAMUSUME_REFERENCE.md` section 1.5.4). The tile could
                // only ever reach `sparks`, the parent's own set, so a grandparent blue spark counted on
                // the cockpit and vanished here. `predictedSection()` already sums both (R3-02, `2470a4c`);
                // this hands the tile the same data rather than deriving a second total for it.
                'ancestors_sparks' => $this->ancestorSparks($legacyData),
                'spark_counts' => $sparkCounts,
                'blue_spark_bonus' => $blueSparkBonus,
            ];
        }

        return [
            'affinity' => $legacy->affinity,
            'parents' => $parents,
        ];
    }

    /**
     * The predicted section: parent/grandparent Sparks from legacy_selection, plus the
     * "expected inheritance" which is explicitly NOT computed (ADR-0020 §3).
     *
     * @param  list<array{stat_range: string, one_star: string, two_star: string, three_star: string}>  $starRollTable
     * @return array{predicted_sparks: list<array{kind: string, kind_label: string, total_count: int}>, expected_inheritance: array{label: string, title: string}, star_roll_table: list<array<string, string>>}
     */
    private function predictedSection(?LegacySelectionPayload $legacy, array $starRollTable): array
    {
        $predictedSparks = [];
        $sparkKindLabels = LegacySelectionPayload::sparkKindLabels();

        if ($legacy !== null) {
            $allSparks = [];
            foreach ($legacy->legacies as $legacyData) {
                foreach ($legacyData['sparks'] as $spark) {
                    $allSparks[] = $spark;
                }

                // Grandparent Sparks are a separate key aligned by index with `ancestors`, and the
                // payload normalises every slot to a list, so an unfilled ancestor walks as empty.
                foreach ($legacyData['ancestors_sparks'] ?? [] as $ancestorSparks) {
                    foreach ($ancestorSparks as $spark) {
                        $allSparks[] = $spark;
                    }
                }
            }

            foreach (['blue', 'pink', 'green', 'white', 'scenario'] as $kind) {
                $kindSparks = array_filter($allSparks, fn (array $s): bool => $s['kind'] === $kind);
                if ($kindSparks !== []) {
                    $predictedSparks[] = [
                        'kind' => $kind,
                        'kind_label' => $sparkKindLabels[$kind] ?? ucfirst($kind),
                        'total_count' => count($kindSparks),
                    ];
                }
            }
        }

        return [
            'predicted_sparks' => $predictedSparks,
            'expected_inheritance' => [
                'label' => 'N/A',
                'title' => 'Not computed. Inheritance outcome computation is banned: this tool records what the Trainer enters and does not derive an outcome.',
            ],
            'star_roll_table' => $starRollTable,
        ];
    }

    /**
     * The sourced star-roll odds table from UMAMUSUME_REFERENCE.md §1.5.3.
     * Shown as Estimated, never summed.
     *
     * @return list<array{stat_range: string, one_star: string, two_star: string, three_star: string}>
     */
    private function starRollTable(): array
    {
        return [
            ['stat_range' => 'Below 600', 'one_star' => '~90%', 'two_star' => '~10%', 'three_star' => '0%'],
            ['stat_range' => '600–1100', 'one_star' => '~50%', 'two_star' => '~45%', 'three_star' => '~6%'],
            ['stat_range' => 'Above 1100', 'one_star' => '~20%', 'two_star' => '~70%', 'three_star' => '~10%'],
        ];
    }

    /**
     * Observed Inheritance events recorded via TurnEvent.
     *
     * @return list<array{id: int, turn: int, source_name: string, choice_label: string|null, deltas: array<string, mixed>|null, origin_note: string|null}>
     */
    private function observedEvents(TrainingRun $run): array
    {
        return array_values($run->turnEvents
            ->filter(fn (TurnEvent $event): bool => $event->event_type === TurnEventType::Inheritance)
            ->sortBy('turn')
            ->map(fn (TurnEvent $event): array => [
                'id' => $event->id,
                'turn' => $event->turn,
                'source_name' => $event->source_name,
                'choice_label' => $event->choice_label,
                'deltas' => $event->deltas,
                'origin_note' => $event->origin_note,
            ])
            ->values()
            ->all());
    }

    /**
     * The observed section: recorded events plus the write form.
     *
     * @param  list<array{id: int, turn: int, source_name: string, choice_label: string|null, deltas: array<string, mixed>|null, origin_note: string|null}>  $events
     * @return array{events: list<array<string, mixed>>, provenance: string}
     */
    private function observedSection(TrainingRun $run, array $events): array
    {
        return [
            'events' => $events,
            'provenance' => $events !== []
                ? 'Confirmed — entered by the Trainer'
                : 'No inheritance events recorded yet.',
        ];
    }

    /**
     * The three inheritance milestones with their status glyphs.
     *
     * Glyphs: ● completed, ◉ current, ○ upcoming, × missed
     * Status derives from the run's current turn position relative to each milestone's turn.
     *
     * @return list<array{key: string, label: string, glyph: string, status: string, title: string}>
     */
    private function milestoneStatus(TrainingRun $run): array
    {
        $turnCount = $run->turnEntries->count();
        // The turn being decided is the next one to play
        $nextTurn = $run->nextTurnNumber();

        $milestones = [];

        foreach (self::MILESTONES as $milestone) {
            $milestoneTurn = $milestone['turn'];

            $status = 'upcoming';
            $glyph = '○';
            $title = 'Upcoming inheritance event.';

            if ($nextTurn > $milestoneTurn) {
                $status = 'completed';
                $glyph = '●';
                $title = 'Completed inheritance event.';
            } elseif ($nextTurn === $milestoneTurn) {
                $status = 'current';
                $glyph = '◉';
                $title = 'Current inheritance event.';
            }

            $milestones[] = [
                'key' => $milestone['key'],
                'label' => $milestone['label'],
                'glyph' => $glyph,
                'status' => $status,
                'title' => $title,
            ];
        }

        return $milestones;
    }

    /**
     * The write section: the route and minimal fields for recording an observed inheritance event.
     *
     * @return array{action: string, prefill_turn: int, turns: list<array{id: int, turn: int}>, sources: list<string>}
     */
    private function writeSection(TrainingRun $run): array
    {
        $turns = array_values($run->turnEntries
            ->sortBy('turn')
            ->map(fn (TurnEntry $turn): array => ['id' => $turn->id, 'turn' => $turn->turn])
            ->values()
            ->all());

        return [
            'action' => route('runs.inheritance.store', $run),
            // R7-32 (review finding 4): the turn this form opens on, from the server's one owner.
            // Derived in the browser before, which is a second implementation of `nextTurnNumber()`.
            'prefill_turn' => $run->nextTurnNumber(),
            'turns' => $turns,
            'sources' => ['Inspiration Event', 'Classic April', 'Senior April', 'Golden Event', 'Other'],
        ];
    }

    /**
     * Empty state when no legacy selection exists for this run.
     */
    private function emptyState(TrainingRun $run, ?LegacySelectionPayload $legacy): ?string
    {
        if ($legacy === null) {
            return 'No Legacy configuration recorded for this run. Enter the parents and their Sparks on the Legacy Select screen (wizard step 4) or the Legacy Lab, then return here to track inheritance events.';
        }

        return null;
    }
}
