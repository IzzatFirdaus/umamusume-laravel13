<?php

declare(strict_types=1);

namespace App\Http\Controllers\Career;

use App\Enums\SkillAcquisition;
use App\Http\Controllers\Controller;
use App\Models\Advisor\BuildTargetPayload;
use App\Models\Skill;
use App\Models\TrainingRun;
use App\Services\Career\RunSkillInventory;
use App\Services\HintDiscount;
use App\Services\SkillSpendCoverage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The Skills Planner (plan §8 D13, design-2.0 only). What the run's skills look like against the
 * build target: the four states, what the skills still to learn cost, and whether each skill's own
 * recorded conditions agree with the target.
 *
 * **Nothing here recommends a skill.** OQ-5 stays open (`PRD.md`, `ADR-0020` §2), so the race-fit
 * cells say "matches", "does not match" or "not recorded" and never rank, score or prioritise; the
 * only ordering on the screen is the Trainer's own priority list. Every number is a catalogue fact,
 * a recorded value, or the run's own stored total; a figure this tree cannot source renders as the
 * absence it is, with the reason, never a default (D-220).
 */
final class SkillsPlannerController extends Controller
{
    /** The fit dimensions, in the order the prompt lists them. */
    private const FIT_KEYS = ['distance', 'surface', 'style', 'course', 'weather', 'ground', 'phase'];

    private RunSkillInventory $inventory;

    private ?int $recorded;

    private ?int $available;

    /** Price the checked change against the same inventory and budget as the write. */
    public function quote(Request $request, TrainingRun $run): JsonResponse
    {
        $input = $request->validate([
            'skill_ids' => ['required', 'array', 'list', 'min:1'],
            'skill_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
        ]);
        $ids = array_map('intval', $input['skill_ids']);
        $entries = array_map(static fn (int $id): array => [
            'skill_id' => $id, 'status' => SkillAcquisition::Acquired->value, 'purchase' => true,
        ], $ids);

        $inventory = new RunSkillInventory($run);
        $sp = $this->runSkillPoints($run);
        $before = $inventory->quote([], $sp);
        $after = $inventory->quote($entries, $sp);

        return response()->json([
            'skill_ids' => $ids,
            'available' => $before['remaining'],
            'total' => $after['total'] === null || $before['total'] === null
                ? null : $after['total'] - $before['total'],
            'remaining' => $after['remaining'],
            'refusal' => $after['refusal'],
        ])->header('Cache-Control', 'private, no-store');
    }

    public function show(TrainingRun $run): Response
    {
        $run->load(['umamusume', 'turnEntries', 'skills', 'characterCard', 'skillLevels']);
        $this->inventory = new RunSkillInventory($run);
        $this->recorded = $this->runSkillPoints($run);
        $this->available = $this->inventory->quote([], $this->recorded)['remaining'];

        $target = $run->buildTarget();
        $catalog = $this->catalogFor($run);
        $required = $this->requiredRows($run, $catalog, $target);

        return Inertia::render('Career/SkillsPlanner', [
            'run' => $this->runSection($run),
            'quote_url' => route('runs.skills.quote', $run),
            'target' => $this->targetSection($run, $target),
            'coverage' => $this->coverageSection($run, $required),
            // A-0.8: the priced skills the run has not acquired, sorted by cost, with the sum and the
            // shortfall against the run's recorded SP (§2.2/§2.3).
            'purchasable' => $this->purchasableSection($run),
            // P4: budget-aware recommendation — covers priorities first, then cheapest remaining skills
            'recommended' => $this->recommendedSection($run, $required),
            // §1.1.4's hint discount ladder: the five captions and their percentages, shown so a
            // Trainer can read the rule the client applies. The base-price arithmetic below prices a
            // skill with no recorded hint level, which is the honest figure when none is stored.
            'hint_discount' => HintDiscount::ladder(),
            'groups' => $this->groupRows($run, $required, $target),
            // F2, plan §9.6 ruling 5: the acquired/skipped status write now lives on the Skills
            // Planner rather than the 2.0.0 run-detail screen. The route and Form Request are the
            // same ones the record screen used, and the endpoint returns to this planner, so a POST
            // from here lands the write and keeps the Trainer where the run's skills are read.
            'skills_sync_url' => route('runs.skills.sync', $run),
            'acquisition_options' => $this->acquisitionOptions(),
            // Slice 10, the add affordance. The editor below can only edit the status of rows already
            // in a group, so a run with no build target and no rows had no way to gain its first
            // skill; this is the catalogue it may draw from, filtered server-side so the page never
            // ships a skill the run already holds or the Global scope cannot offer.
            'picker_skills' => $this->pickerSkills($run),
        ]);
    }

    /**
     * @return array{id: int, trainee: string, trainee_ja: string|null, scenario_label: string, status_label: string, run_url: string, skills_url: string, skills_sync_url: string}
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
            // D04/F9: where the Trainer reloads the planner to verify an unconfirmed skills or
            // build-target write before trying again. Skill and target state is not on the timeline.
            'skills_url' => route('runs.skills.planner', $run),
            'skills_sync_url' => route('runs.skills.sync', $run),
        ];
    }

    /**
     * Every priced, unpurchased skill with confirmed availability, including over-budget rows.
     * Observed Learn prices and recorded hint levels come from the same reader as the write guard.
     *
     * @return array{rows: list<array<string, mixed>>, total: int, count: int, sp: int|null, available: int|null, available_shortfall: int|null, shortfall: int|null}
     */
    private function purchasableSection(TrainingRun $run): array
    {
        $sp = $this->available;
        $rows = [];

        foreach ($this->inventory->rows() as $record) {
            if (! $record['available'] || $record['status'] === SkillAcquisition::Acquired->value) {
                continue;
            }

            $cost = $this->inventory->cost($record);

            if ($cost === null) {
                continue;
            }

            $skill = $record['skill'];
            $rows[] = [
                'id' => $skill?->id,
                'export_id' => $record['export_id'],
                'name' => $record['name'],
                'sp_cost' => $record['base_cost'],
                'hint_adjusted_cost' => $cost,
                'cost' => $cost,
                'prerequisite_export_id' => $record['evidence']['prerequisite_export_id'] ?? null,
                'prerequisite_cost' => $this->inventory->prerequisiteCost($record),
                'rarity' => $skill?->rarity,
                'is_gold' => $skill?->rarity === 2,
                'affordable' => $sp === null ? null : $sp >= $cost,
            ];
        }

        $rows = collect($rows)->sortBy([['hint_adjusted_cost', 'asc'], ['name', 'asc']])->values()->all();
        $total = array_sum(RunSkillInventory::quotedCosts($rows));

        return [
            'rows' => $rows,
            'total' => $total,
            'count' => count($rows),
            'sp' => $this->recorded,
            'available' => $sp,
            'shortfall' => $this->recorded === null ? null : max(0, $total - $this->recorded),
            'available_shortfall' => $sp === null ? null : max(0, $total - $sp),
        ];
    }

    /**
     * The run's Skill Points: the figure from the latest turn that actually recorded one.
     *
     * R7-84 / R7-85. Every section used `$run->turnEntries->sortByDesc('turn')->first()?->sp`, so a
     * run whose newest turn was a race or a rest -- neither of which records SP -- read as having no
     * budget at all, while the budget bar printed the figure from the last turn that did. The bar and
     * the panels were reading two different things off one run, which is what the walk measured as
     * "Recommended says no recorded SP while the bar shows 173".
     *
     * A turn with a null `sp` is silent on the question, not an answer; the most recent answer wins.
     * A run with no answer anywhere returns null, and the copy that says so is correct.
     */
    private function runSkillPoints(TrainingRun $run): ?int
    {
        // ADR-0027 effective-turn reader: only live rows (superseded_by IS NULL) carry the
        // applicable SP. Append-only corrections share the original turn number, so filter to
        // live rows with a recorded SP first (explicit zero preserved; unknown SP skipped), then
        // take the newest turn — liveTurnEntries() already applies `turn` ASC, so a plain
        // orderByDesc would be secondary and select the oldest row.
        $recorded = $run->liveTurnEntries()
            ->whereNotNull('sp')
            ->reorder('turn', 'desc')
            ->first();

        return $recorded?->sp;
    }

    /**
     * P4: Budget-aware recommendation — covers priorities first at their hint-adjusted costs,
     * then fills remaining SP with the cheapest remaining skills.
     *
     * A fill candidate is priced at the hint level the run has recorded for it, exactly as a
     * required row is: `run_skills.hint_level` is stored for any pooled skill the Trainer has
     * entered a hint for, not only for priorities, so a 130 SP skill at Hint Lv2 (104) sorts
     * ahead of a 105 SP skill with no hint. The rows carry both figures — `sp_cost` is the
     * catalogue base the row prints as "base", `hint_adjusted_cost` is what the plan spends.
     *
     * @param  list<array<string, mixed>>  $required
     * @return array{rows: list<array<string, mixed>>, total: int, count: int, sp: int|null, available: int|null, available_shortfall: int|null, shortfall: int|null}
     */
    private function recommendedSection(TrainingRun $run, array $required): array
    {
        $sp = $this->available;

        if ($sp === null) {
            return [
                'rows' => [],
                'total' => 0,
                'count' => 0,
                'sp' => $this->recorded,
                'available' => null,
                'available_shortfall' => null,
                'shortfall' => null,
            ];
        }

        // Do not suggest changing a recorded decision through an add-only action.
        $excluded = [];
        foreach ($this->inventory->rows() as $record) {
            if ($record['skill'] !== null && in_array($record['status'], [SkillAcquisition::Acquired->value, SkillAcquisition::Skipped->value], true)) {
                $excluded[$record['skill']->id] = true;
            }
        }
        $required = array_filter($required, static fn (array $row): bool => $row['id'] !== null && $row['in_pool'] && ! isset($excluded[$row['id']]));

        // Step 1: Build a map of required skills with their hint-adjusted costs
        $requiredCosts = [];
        $requiredIds = [];
        $quotedRequiredCosts = RunSkillInventory::quotedCosts($required);

        foreach ($required as $row) {
            $baseCost = $row['sp_cost'] === null ? null : (int) $row['sp_cost'];
            $hintLevel = $row['recorded']['hint_level'] ?? null;
            $cost = $quotedRequiredCosts[$row['name']];

            if ($cost !== null) {
                $requiredCosts[$row['id']] = $cost;
                $requiredIds[] = $row['id'];
            }
        }

        // Step 2: Sum priority costs
        $priorityTotal = array_sum($requiredCosts);
        $remainingSp = $sp - $priorityTotal;

        // Step 3: Fill with cheapest remaining skills from the pool
        $fillCandidates = collect($this->purchasableSection($run)['rows'])
            ->filter(static fn (array $row): bool => $row['id'] !== null && ! isset($excluded[$row['id']]) && ! in_array($row['id'], $requiredIds, true))
            ->values()->all();

        $fillRows = [];
        $fillTotal = 0;
        $selectedQuotes = array_values($required);

        foreach ($fillCandidates as $candidate) {
            $quoted = RunSkillInventory::quotedCosts([...$selectedQuotes, $candidate]);
            $total = array_sum($quoted);

            if ($total > $sp) {
                continue;
            }

            $fillRows[] = $candidate;
            $selectedQuotes[] = $candidate;
            $fillTotal = $total - $priorityTotal;
        }

        // Step 4: Combine priority rows and fill rows
        $priorityRows = collect($required)
            ->filter(fn ($row) => isset($requiredCosts[$row['id']]))
            ->map(fn ($row) => [
                'id' => (int) $row['id'],
                'name' => (string) $row['name'],
                'sp_cost' => (int) $row['sp_cost'],
                'hint_adjusted_cost' => $requiredCosts[$row['id']],
            ])
            ->values()
            ->all();

        $allRows = array_merge($priorityRows, $fillRows);
        $combinedCosts = RunSkillInventory::quotedCosts($selectedQuotes);
        $allRows = array_map(static fn (array $row): array => [
            ...$row,
            'hint_adjusted_cost' => $combinedCosts[$row['name']],
        ], $allRows);
        $allTotal = array_sum(array_column($allRows, 'hint_adjusted_cost'));
        $allShortfall = max(0, $allTotal - $sp);

        return [
            'rows' => $allRows,
            'total' => $allTotal,
            'count' => count($allRows),
            'sp' => $this->recorded,
            'available' => $sp,
            'shortfall' => $this->recorded === null ? null : max(0, $allTotal - $this->recorded),
            'available_shortfall' => $allShortfall,
        ];
    }

    /**
     * The skill IDs that form this run's learnable pool: the selected form's unique, innate,
     * and awakening skills (pre-event pool), plus any event skills the run has recorded as acquired.
     * This is the game's rule — the skill menu never offers anything else.
     *
     * @return list<int>
     */
    private function poolSkillIds(TrainingRun $run): array
    {
        return $this->inventory->availableExportIds();
    }

    /**
     * The build target the priorities are read from, or null when the Trainer set none.
     *
     * A target is required for the Required state to exist at all: the priority list is the
     * Trainer's own, and no screen invents one for them.
     *
     * @return array<string, mixed>|null
     */
    private function targetSection(TrainingRun $run, ?BuildTargetPayload $target): ?array
    {
        if ($target === null) {
            return null;
        }

        return [
            'purpose' => $target->purpose->value,
            'purpose_label' => $target->purpose->label(),
            'distance' => $target->distance,
            'surface' => $target->surface,
            'style' => $target->style,
            'targets' => $target->targets,
            'save_url' => route('runs.build-target.update', $run),
        ];
    }

    /**
     * The skills still to learn, priced at their base, against the run's recorded Skill Points.
     *
     * Four states, and the difference between the two empty ones is the whole point. An **empty
     * priority list** is not a calculation: nothing was ever asked for, so no figure is printed and
     * `state` is `no_priorities` (R2-10; the screen used to read "The skills still to learn cost 0 SP,
     * and the run holds 173, leaving 173" over a sum of nothing, which a Trainer could only read as a
     * completed plan). **Everything prioritized and already learned** is the opposite case: the list
     * was filled, the outcomes are recorded, and what remains to buy is genuinely zero, so `state` is
     * `covered` and the zero prints with the reason beside it. `cost` is an outstanding sum, and
     * `unpriced` refuses the sum when a catalogue row carries no price, because a missing price is not
     * a zero (D-220). Learned skills leave the Required list in `requiredRows()`, which is what makes
     * the second state reachable at all.
     *
     * No turn logged still means no Skill Point total the run ever recorded: `sp` stays null and says
     * so, in every state.
     *
     * @param  list<array<string, mixed>>  $required
     * @return array<string, mixed>
     */
    private function coverageSection(TrainingRun $run, array $required): array
    {
        $costs = RunSkillInventory::quotedCosts($required);
        $unpriced = array_keys(array_filter($costs, static fn (?int $cost): bool => $cost === null));

        $latest = $run->turnEntries->sortByDesc('turn')->first();
        $sp = $this->available;

        $state = match (true) {
            $this->priorityNames($run) === [] => 'no_priorities',
            $required === [] => 'covered',
            $unpriced !== [] => 'unpriced',
            default => 'cost',
        };

        // Nothing is added up when nothing was asked for, so the empty sum is not computed and then
        // discarded; the state decides that before the arithmetic runs.
        $coverage = $state === 'no_priorities' ? null : SkillSpendCoverage::sum($costs, $sp);

        $totalTitle = null;
        $absent = null;
        $text = '';

        if ($state === 'no_priorities') {
            // The two reasons nothing is Required are already said apart in the Required group, so this
            // sentence states only the arithmetic consequence.
            $absent = $run->buildTarget() === null
                ? 'This run has no build target, so no skill is Required and there is nothing to sum.'
                : 'The build target names no skill priorities, so there is nothing to sum.';
        } elseif ($state === 'covered') {
            // The reason rides in the provenance line the page prints beside a resolved figure, so the
            // zero and its explanation are read together rather than as two sentences.
            $totalTitle = 'Every prioritized skill is already learned, so nothing is left to buy.';
        } elseif ($state === 'unpriced') {
            $names = implode(', ', $unpriced);
            $count = count($unpriced);
            $totalTitle = "{$count} of the skills still to learn carry no SP price in the catalogue"
                ." ({$names}), so the total cannot be stated.";
            $absent = "Cost not recorded for: {$names}.";
        } elseif ($coverage !== null && $sp !== null) {
            $text = "The skills still to learn cost {$coverage['total_cost']} SP. Of {$this->recorded} recorded SP, {$sp} SP remain available.";
        }

        return [
            'sp' => $this->recorded,
            'available' => $sp,
            'sp_title' => $this->recorded === null ? 'No turn has been logged, so the run has never recorded a Skill Point total.' : null,
            // Which of the four states the figures are in, so the page never has to infer it from a
            // number that means the opposite in two of them.
            'state' => $state,
            'total' => $coverage['total_cost'] ?? null,
            'total_title' => $totalTitle,
            'remaining' => $coverage === null || $this->recorded === null ? null : $this->recorded - $coverage['total_cost'],
            'available_remaining' => $coverage['remaining'] ?? null,
            // The rendered sentence when the total is refused: the named skills, or the reason
            // there is nothing to price. Null while the figures resolve, so the page prints them.
            'absent' => $absent,
            'warn' => $state === 'cost' && $coverage !== null && $sp !== null && $coverage['total_cost'] > $sp,
            // The total prices every skill at its hint-adjusted cost; the client pays less when a hint level is
            // on the skill, and the planner uses the recorded hint level for each skill.
            'text' => $text,
        ];
    }

    /**
     * Owned outcomes take precedence over priorities. Received hints and report observations
     * establish availability; an unconfirmed suggestion is kept in its own group.
     *
     * @param  list<array<string, mixed>>  $required
     * @return list<array<string, mixed>>
     */
    private function groupRows(TrainingRun $run, array $required, ?BuildTargetPayload $target): array
    {
        $prioritisedIds = array_values(array_filter(array_column($required, 'id')));
        $available = [];
        $learned = [];
        $suggested = [];

        foreach ($this->inventory->rows() as $record) {
            $row = $this->skillRow(
                $record['skill'], $target, $record['recorded'], $record['name'],
                $record['available'], $record,
            );

            if ($record['status'] === SkillAcquisition::Acquired->value) {
                $learned[] = $row;
            } elseif ($record['skill'] === null || ! in_array($record['skill']->id, $prioritisedIds, true)) {
                if ($record['available']) {
                    $available[] = $row;
                } elseif ($record['status'] === SkillAcquisition::Suggested->value) {
                    $suggested[] = $row;
                }
            }
        }

        return [
            [
                'key' => 'required', 'label' => 'Required', 'glyph' => '!', 'rows' => $required,
                'absent' => $target === null
                    ? 'No build target is set on this run, so nothing is Required.'
                    : 'The build target names no skill priorities, so nothing is Required yet.',
            ],
            [
                'key' => 'available', 'label' => 'Available', 'glyph' => '+', 'rows' => $available,
                'absent' => 'No unpurchased skill availability is recorded for this run.',
            ],
            [
                'key' => 'learned', 'label' => 'Learned', 'glyph' => '●', 'rows' => $learned,
                'absent' => 'No skill is learned yet.',
            ],
            [
                'key' => 'inherited', 'label' => 'Inherited sources', 'glyph' => '◇', 'rows' => [],
                'absent' => 'Observed inherited skills appear above with their acquisition status. An ancestor spark alone does not confirm receipt.',
            ],
            [
                'key' => 'suggested', 'label' => 'Suggested', 'glyph' => '?', 'rows' => $suggested,
                'absent' => 'No additional suggestions await confirmation of availability.',
            ],
        ];
    }

    /**
     * The Required rows, in the priority list's own order.
     *
     * Names are matched against the Global-available catalogue — the same scope every read path
     * starts from (`ADR-0011` §2) — and a name the catalogue has no row for is kept as entered
     * with every figure it cannot state rendered as the absence it is. A duplicate name is
     * deduplicated, first occurrence winning; the list is the Trainer's, and the planner's only
     * ordering is theirs.
     *
     * @param  Collection<string, Skill>  $catalog
     * @return list<array<string, mixed>>
     */
    private function requiredRows(TrainingRun $run, Collection $catalog, ?BuildTargetPayload $target): array
    {
        $rows = [];
        $seen = [];

        // Pool skills for this run (game's rule: form's unique+innate+awakening + acquired event skills)
        $poolSkillExportIds = $this->poolSkillIds($run);

        foreach ($this->priorityNames($run) as $name) {
            if (array_key_exists($name, $seen)) {
                continue;
            }

            $seen[$name] = true;

            $skill = $catalog->get($name);
            $effective = $skill === null ? null : $this->inventory->forSkill($skill);
            $pivot = $run->skills->first(fn (Skill $skill): bool => $skill->name === $name);

            // Learned wins over Required: the outcome is decisive and the SP is spent, so the
            // priority disappears from this list and shows in the Learned group instead.
            if (($effective['status'] ?? null) === SkillAcquisition::Acquired->value) {
                continue;
            }

            $recorded = $effective['recorded'] ?? null;

            if ($pivot !== null) {
                $recorded = [
                    'status' => $pivot->pivot->status,
                    'turn' => $pivot->pivot->turn_acquired,
                    'current_level' => $pivot->pivot->current_level ?? null,
                    'hint_level' => $pivot->pivot->hint_level ?? null,
                ];
            }

            $skill = $catalog->get($name);
            $inPool = $effective['available'] ?? false;

            $rows[] = $this->skillRow($skill, $target, $recorded, $name, $inPool, $effective);
        }

        return $rows;
    }

    /**
     * The catalogue rows the screen can name, keyed by the client string the priorities use.
     *
     * Only the rows the run names are fetched: the planner renders no catalogue at all, and the
     * full-table sweep the run screen's picker once paid for (6,270 option nodes) is the reason
     * this query is narrow.
     *
     * @return Collection<string, Skill>
     */
    private function catalogFor(TrainingRun $run): Collection
    {
        $names = array_values(array_unique(array_merge(
            $this->priorityNames($run),
            $run->skills->map(static fn (Skill $skill): string => $skill->name)->all(),
        )));

        return Skill::query()
            ->availableOnGlobal()
            ->whereIn('name', $names)
            ->get()
            ->keyBy('name');
    }

    /**
     * @return list<string>
     */
    private function priorityNames(TrainingRun $run): array
    {
        $target = $run->buildTarget();

        return $target === null ? [] : $target->skillPriorities;
    }

    /**
     * One row, as the props test asserts it: the state's facts, the base price, the fit cells, and
     * the raw conditions the source states.
     *
     * @param  array{status: string, turn: int|null, current_level: int|null, hint_level: int|null}|null  $recorded
     * @param  array<string, mixed>|null  $effective
     * @return array<string, mixed>
     */
    private function skillRow(
        ?Skill $skill,
        ?BuildTargetPayload $target,
        ?array $recorded = null,
        ?string $priorityName = null,
        bool $inPool = true,
        ?array $effective = null,
    ): array {
        $effective ??= $skill === null ? null : $this->inventory->forSkill($skill);
        $name = $effective['name'] ?? ($skill === null ? ($priorityName ?? '') : $skill->name);
        $cost = $effective === null ? $skill?->sp_cost : $this->inventory->cost($effective);
        $evidence = $effective['evidence'] ?? null;

        $note = $this->prerequisiteNote($name);
        if (! $inPool && $skill !== null) {
            $poolNote = "This suggestion is not in this run's pool: receipt or availability has not been recorded.";
            $note = $note !== null ? $note.' '.$poolNote : $poolNote;
        }

        return [
            'id' => $skill?->id,
            'export_id' => $effective['export_id'] ?? $skill?->export_id,
            'name' => $name,
            'cost' => $cost,
            'source' => $evidence === null ? null : $evidence['source_section'],
            'source_channels' => $evidence['source_channels'] ?? [],
            'conflict' => $evidence['conflict'] ?? null,
            'catalog_gap' => $skill === null && $evidence !== null,
            'prerequisite_export_id' => $evidence['prerequisite_export_id'] ?? null,
            'prerequisite_cost' => $effective === null ? null : $this->inventory->prerequisiteCost($effective),
            'name_ja' => $skill?->name_ja,
            // Walk-8 F-29 (plan v2 slice 3.5): the HINTS/TYPE filters act on these. `type` is
            // `skills.type` (Speed / Stamina / Power / Guts / Wit / Passive / Recovery), the same
            // column the catalogue publishes; `hint_level` is `run_skills.hint_level` where the
            // run recorded one. Both null when the source states none, which the filter reads as
            // "cannot decide this row" rather than as a value.
            'type' => $skill?->type,
            'is_unique' => $skill !== null && $skill->is_unique,
            'sp_cost' => $effective['base_cost'] ?? $skill?->sp_cost,
            'recorded' => $recorded,
            'hint_level' => $recorded['hint_level'] ?? null,
            'conditions' => $this->conditionsLine($skill),
            'fit' => $this->fitCells($skill, $target),
            'note' => $note,
            'in_pool' => $inPool,
        ];
    }

    /**
     * The activation conditions exactly as the source states them, or null when it states none.
     */
    /**
     * The skill's activation condition in the client's words, or null when no source decodes it.
     *
     * R7-87. This used to `implode` the raw `condition` strings, so a Trainer read
     * `distance_type==3&is_finalcorner==1&overtake_target_time>=2` in a table cell. Those tokens are the
     * source's syntax: `distance_type 3` is Medium and `ground_type 1` is Turf, both decoded in
     * `UMAMUSUME_REFERENCE.md` §1.2 and already mapped in `config('uma.skills.fit_*')` for this screen's
     * own race-fit cells. The maps are the one owner of that translation, so this reads them rather
     * than restating them.
     *
     * A key with no published map is NOT printed as a decoded word and NOT printed as its raw token:
     * `overtake_target_time>=2` has no client-facing phrasing in any source this repository cites, and
     * inventing one is the fabrication AGENTS.md §5 forbids. The absence is named instead, once, however
     * many undecoded atoms a group carries.
     */
    private function conditionsLine(?Skill $skill): ?string
    {
        $groups = $skill?->condition_groups;

        if ($groups === null || $groups === []) {
            return null;
        }

        /** @var array<int, string> $distanceMap */
        $distanceMap = config('uma.skills.fit_distance_type', []);
        /** @var array<int, string> $surfaceMap */
        $surfaceMap = config('uma.skills.fit_surface_type', []);

        $atoms = $this->conditionAtoms($skill);

        $lines = [];

        foreach ($atoms as $index => $group) {
            $words = [];

            foreach ($group['distance_type'] ?? [] as $value) {
                if (isset($distanceMap[(int) $value])) {
                    $words[] = 'Distance '.$distanceMap[(int) $value];
                }
            }

            foreach ($group['ground_type'] ?? [] as $value) {
                if (isset($surfaceMap[(int) $value])) {
                    $words[] = $surfaceMap[(int) $value];
                }
            }

            // Any key this method did not decode, plus any comparison that is not a plain `==` (the atoms
            // parser only sees those, so a range operator leaves nothing behind to name).
            $decoded = ['distance_type', 'ground_type'];
            $undecoded = array_diff(array_keys($group), $decoded);

            $raw = (string) ($groups[$index]['condition'] ?? '');
            $hasRangeOperator = preg_match('/[<>]=?/', $raw) === 1;

            if ($undecoded !== [] || $hasRangeOperator) {
                $words[] = 'and one further condition this tool cannot state in the client\'s words';
            }

            $lines[] = $words === [] ? 'condition not decoded' : implode(', ', $words);
        }

        return implode(' | ', $lines);
    }

    /**
     * The race-fit cells, one per dimension the prompt names, in its order.
     *
     * A cell says **matches** or **does not match** only where a source publishes the number map:
     * distance (`distance_type` 1-4) and surface (`ground_type` 1-2), both decoded in
     * `UMAMUSUME_REFERENCE.md` §1.2, so every evaluated cell cites that section. Style is where a
     * recommendation would sneak in through the back door (OQ-5): the condition records a number
     * and no source maps the numbers to the client's labels, so the cell refuses to compare. The
     * other dimensions are unconstrained by the target, which records none of them, and with no
     * target at all nothing compares against anything.
     *
     * @return list<array{key: string, label: string, state: string, title: string|null}>
     */
    private function fitCells(?Skill $skill, ?BuildTargetPayload $target): array
    {
        $distanceValues = [];
        $surfaceValues = [];
        $stylesRecorded = false;

        foreach ($this->conditionAtoms($skill) as $atoms) {
            foreach ($atoms['distance_type'] ?? [] as $value) {
                $distanceValues[] = (int) $value;
            }

            foreach ($atoms['ground_type'] ?? [] as $value) {
                $surfaceValues[] = (int) $value;
            }

            if (array_key_exists('running_style', $atoms)) {
                $stylesRecorded = true;
            }
        }

        /** @var array<int, string> $distanceMap */
        $distanceMap = config('uma.skills.fit_distance_type', []);
        /** @var array<int, string> $surfaceMap */
        $surfaceMap = config('uma.skills.fit_surface_type', []);

        $cells = [];

        foreach (self::FIT_KEYS as $key) {
            $label = ucfirst($key);
            $state = 'unrecorded';
            $title = null;

            if ($key === 'distance' || $key === 'surface') {
                $values = $key === 'distance' ? $distanceValues : $surfaceValues;
                $map = $key === 'distance' ? $distanceMap : $surfaceMap;

                if ($values === []) {
                    $title = "This skill's conditions record no {$key} constraint, so there is nothing to compare.";
                } elseif ($target === null) {
                    $title = 'No build target is set on this run, so there is nothing to compare against.';
                } else {
                    $bands = [];

                    foreach ($values as $value) {
                        if (isset($map[$value])) {
                            $bands[] = $map[$value];
                        }
                    }

                    $wanted = $key === 'distance' ? $target->distance : $target->surface;

                    if ($bands === []) {
                        $title = "This skill's {$key} numbers are outside the published map, so no comparison is made.";
                    } elseif (in_array($wanted, $bands, true)) {
                        $state = 'matches';
                        $title = "Decoded by the published {$key} map.";
                    } else {
                        $state = 'mismatch';
                        $title = "Decoded by the published {$key} map.";
                    }
                }
            }

            if ($key === 'style') {
                $title = $stylesRecorded
                    ? 'The condition records a style number, but no source maps the numbers to the client\'s style labels, so no comparison is made.'
                    : 'No condition on this skill names a running style.';
            }

            if (in_array($key, ['course', 'weather', 'ground', 'phase'], true)) {
                $title = "The build target records no {$label}, so there is nothing to compare against.";
            }

            $cells[] = ['key' => $key, 'label' => $label, 'state' => $state, 'title' => $title];
        }

        return $cells;
    }

    /**
     * The equality atoms of each condition group; `&` conjoins and `@` is the source's own or.
     * Every value a key carries is kept: `distance_type==3@distance_type==4` fires at 3 or 4, and
     * folding that to one value invented a "does not match" on the other. Inequalities and
     * unmodelled keys are skipped rather than parsed half-way, because a parse that guesses is a
     * parse that invents.
     *
     * @return list<array<string, list<string>>>
     */
    private function conditionAtoms(?Skill $skill): array
    {
        $groups = $skill?->condition_groups;

        if ($groups === null) {
            return [];
        }

        return array_map(static function (array $group): array {
            $atoms = [];

            foreach ([$group['condition'] ?? null, $group['precondition'] ?? null] as $predicate) {
                if (! is_string($predicate)) {
                    continue;
                }

                foreach (preg_split('/[@&]/', $predicate) ?: [] as $atom) {
                    if (preg_match('/^([a-z_]+)==(-?\d+)$/', trim($atom), $m) === 1) {
                        $atoms[$m[1]][] = $m[2];
                    }
                }
            }

            return $atoms;
        }, $groups);
    }

    /**
     * The one prerequisite pair a source publishes, when the skill is in it.
     */
    private function prerequisiteNote(string $name): ?string
    {
        foreach (config('uma.skills.gold_prerequisites', []) as $goldPrefix => $whitePrefix) {
            if (str_starts_with($name, (string) $goldPrefix)) {
                return "The matching {$whitePrefix} skill is its published prerequisite. Whether learning the gold suppresses or replaces the white in a race is not established, so this planner states the prerequisite and stops.";
            }
        }

        return null;
    }

    /**
     * The catalogue skills a Trainer can still add to this run: the Global scope every read path
     * starts from (`ADR-0011` §2), less the rows the run already holds. The filter is one query here
     * rather than a page-side subtraction, so the roster the picker offers and the rows the sync
     * endpoint will accept cannot disagree about what is addable.
     *
     * `{id, name}` is the whole shape. The picker posts an id and prints a name; no surface reads a
     * cost, a condition or a fit cell for a skill that is not on the run yet.
     *
     * @return list<array{id: int, name: string}>
     */
    private function pickerSkills(TrainingRun $run): array
    {
        return array_values(Skill::query()
            ->availableOnGlobal()
            ->whereNotIn('id', $run->skills->pluck('id'))
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(static fn (Skill $skill): array => ['id' => (int) $skill->id, 'name' => (string) $skill->name])
            ->values()
            ->all());
    }

    /**
     * The acquisition-status options F2 (plan §9.6 ruling 5) renders alongside the run's existing
     * skill states, so the picker mirrors the record screen's vocabulary rather than inventing one.
     *
     * @return list<array{value: string, label: string}>
     */
    private function acquisitionOptions(): array
    {
        return array_map(
            static fn (SkillAcquisition $acquisition): array => ['value' => $acquisition->value, 'label' => $acquisition->label()],
            SkillAcquisition::cases(),
        );
    }
}
