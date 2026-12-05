<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\EnergyState;
use App\Enums\MoodTier;
use App\Enums\PerformanceType;
use App\Enums\TurnChoice;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Services\ScenarioCaps;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates one turn entry (PRD FR-C-2). Turn numbers are unique per run; a stat's ceiling
 * is the run's own scenario ceiling, read from the same matrix the stat band renders
 * (ADR-0015).
 *
 * The guided rail posts five keys the raw form never sends: `stage`, `previewed`,
 * `choice`, `outcome` and `penalty_kind`. They are all conditional on `stage` being
 * present, so the escape hatch keeps posting exactly the eight fields it always posted
 * and stays valid (D-53: reachable, not the default). `stage` is what distinguishes the
 * two, not a second endpoint: adding a route would have meant touching `routes/web.php`,
 * which is outside this slice's scope.
 */
class StoreTurnEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The preview row arrives as one object whose members the form posts whether or not the Trainer
     * filled them, so an untouched disclosure would store six nulls and claim a reading that was never
     * taken. Members that carry no value are dropped here, and the whole key goes when nothing is left.
     */
    protected function prepareForValidation(): void
    {
        $gains = $this->input('preview_gains');

        if (! is_array($gains)) {
            return;
        }

        $read = array_filter($gains, static fn ($value): bool => $value !== null && $value !== '');

        $this->merge(['preview_gains' => $read === [] ? null : $read]);
    }

    /**
     * Each stat is bounded by the run's own scenario ceiling, not a flat number
     * (ADR-0015, superseding ADR-0002's flat framing and implementing ADR-0003 decision 6).
     *
     * The bound was 0..1200 for every stat since the legacy planner's MAX_STAT_VALUE, while
     * the matrix has always carried the bonus each scenario adds to that base - the figure
     * `x-stat-band` prints as the cap. So the form rejected numbers the same screen showed
     * as reachable. A run with no scenario keeps 1200: it claims no scenario's bonus, and
     * `ScenarioCaps::forRun()` says why in one place rather than here.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $run = $this->route('run');
        $runModel = $run instanceof TrainingRun ? $run : null;
        $turn = $this->route('turn');
        $turnModel = $turn instanceof TurnEntry ? $turn : null;
        $staged = $this->input('stage') !== null;
        $caps = ScenarioCaps::forRun($runModel);

        /*
         * C1: a scenario's own turn actions are only valid on a run whose scenario declares them,
         * the same way a panel composes. The config's `training_extras` key carries a `TurnChoice`
         * value per extra action the scenario's guide names; a run whose scenario names no extras -
         * or a run with no scenario at all - refuses an extra choice rather than storing one the
         * run's own scenario never offered. The shared seven are always in the list; the named
         * error says whose turn actions the run offers.
         */
        /** @var list<string> $sharedChoices */
        $sharedChoices = [
            TurnChoice::TrainSpeed->value,
            TurnChoice::TrainStamina->value,
            TurnChoice::TrainPower->value,
            TurnChoice::TrainGuts->value,
            TurnChoice::TrainWit->value,
            TurnChoice::Rest->value,
            TurnChoice::Recreation->value,
        ];
        /** @var list<string> $declaredExtras */
        $declaredExtras = $runModel?->hasScenario() === true
            ? (array) config('scenarios.scenarios.'.$runModel->scenarioKey().'.training_extras', [])
            : [];
        $allowedChoices = array_merge($sharedChoices, $declaredExtras);

        /*
         * S1.18: three of the rail's keys have no column and no event on the correction path.
         * `performance` is persisted by `storeTurn` through `PerformancePayload` as a `Scenario`
         * event, and `stage`/`previewed` are the store door's own control flow; `updateTurn`
         * consumed none of them, so `validated()` carried them and `turnAttributes()` dropped them
         * without a word (`preventSilentlyDiscardingAttributes` is off). The rules stay, because
         * deleting them would break the store path that does persist them; on the correction door
         * they are refused instead, so a value is either written or answered with an error.
         *
         * @var array<string, mixed> $updateOnly
         */
        $updateOnly = $turnModel === null ? [] : [
            'stage' => ['prohibited'],
            'previewed' => ['prohibited'],
            'performance' => ['prohibited'],
        ];

        return $updateOnly + [
            'turn' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('turn_entries', 'turn')
                    ->where(fn ($q) => $q->where('training_run_id', $runModel?->id)->whereNull('superseded_by'))
                    ->ignore($turn),
                // A correction cannot renumber its row. `turn` is the number `turn_events` and
                // `race_entries` address a turn by, and neither carries a `turn_entry_id` for the
                // event side, so a renumber would have to re-key both tables in the same write. The
                // write path drops the key; this rule is what stops that drop being silent, which is
                // the difference between a refused request and a value nobody told the Trainer about.
                ...($turnModel === null ? [] : [Rule::in([$turnModel->turn])]),
            ],
            'speed' => ['required', 'integer', 'between:0,'.$caps['Speed']],
            'stamina' => ['required', 'integer', 'between:0,'.$caps['Stamina']],
            'power' => ['required', 'integer', 'between:0,'.$caps['Power']],
            'guts' => ['required', 'integer', 'between:0,'.$caps['Guts']],
            'wit' => ['required', 'integer', 'between:0,'.$caps['Wit']],
            // No source in the corpus puts a ceiling on skill points, so the upper bound is
            // absent rather than invented (ADR-0015). The non-negative floor stays, and the
            // absence is stated here so a future 99999 report lands on a decision, not a gap.
            'sp' => ['nullable', 'integer', 'min:0'],
            'condition' => ['nullable', 'string', 'max:255'],
            /*
             * The facility each training ran at, as the client's own five-level ladder shows it. One
             * to five, nullable, because a turn logged from the rail names no facility level and a
             * zero would be a level the client does not have.
             */
            'facility_speed' => ['nullable', 'integer', 'min:1', 'max:5'],
            'facility_stamina' => ['nullable', 'integer', 'min:1', 'max:5'],
            'facility_power' => ['nullable', 'integer', 'min:1', 'max:5'],
            'facility_guts' => ['nullable', 'integer', 'min:1', 'max:5'],
            'facility_wit' => ['nullable', 'integer', 'min:1', 'max:5'],
            /*
             * The failure rate and the preview gains the client showed before the turn resolved. Both
             * are readings the Trainer transcribes, not figures this tool derives (`ADR-0016`,
             * `ADR-0020` §3), and neither is an input to the advisor (`PRD.md` §6.11): setting them
             * must not move the advice, which `TurnFailurePreviewTest` pins.
             *
             * The rate is a percentage and carries its own ceiling. The gains are the client's preview
             * row, six values keyed by stat and skill points; `array:` refuses a seventh key rather
             * than dropping it, so a new reading is a deliberate schema change. Each value is
             * unconstrained in sign because a preview can show a penalty as readily as a gain, and a
             * floor of zero here would refuse a figure the client printed.
             */
            'failure_rate' => ['nullable', 'integer', 'min:0', 'max:100'],
            'preview_gains' => ['nullable', 'array:speed,stamina,power,guts,wit,sp'],
            'preview_gains.speed' => ['nullable', 'integer'],
            'preview_gains.stamina' => ['nullable', 'integer'],
            'preview_gains.power' => ['nullable', 'integer'],
            'preview_gains.guts' => ['nullable', 'integer'],
            'preview_gains.wit' => ['nullable', 'integer'],
            'preview_gains.sp' => ['nullable', 'integer'],
            // Energy is 0..100 (ADR-0001); mood is the client's five tiers, not
            // free text. The 0..1200 stat bound above is unchanged here:
            // ADR-0003 decision 6 replaces it with the scenario's own hard_cap,
            // which is a separate change and not folded into this one.
            'energy' => ['nullable', 'integer', 'between:0,100'],
            // Energy's own state, kept apart from the number it may carry: `exact` with a figure, `band`
            // with a coarse word the client shows instead of a number, or `unknown` for a reading the
            // Trainer did not take. The band is demanded exactly when the state is `band`.
            'energy_state' => ['nullable', Rule::enum(EnergyState::class)],
            'energy_band' => [
                'nullable',
                Rule::in(['low', 'mid', 'high']),
                Rule::requiredIf(fn (): bool => $this->input('energy_state') === EnergyState::Band->value),
            ],
            'mood' => ['nullable', Rule::enum(MoodTier::class)],
            'fans' => ['nullable', 'integer', 'min:0'],
            // The rail's own fields. `choice` and `outcome` are only demanded on a
            // staged submit, because the escape hatch has no step to choose and no
            // outcome to declare: it writes the row the Trainer typed.
            'stage' => ['nullable', Rule::in(['preview', 'confirm'])],
            'choice' => [Rule::requiredIf(fn (): bool => $staged), 'nullable', Rule::in($allowedChoices)],
            'outcome' => [Rule::requiredIf(fn (): bool => $staged), 'nullable', Rule::in(array_keys($this->chosenOutcomes()))],
            'penalty_kind' => [
                Rule::requiredIf(fn (): bool => ($this->chosenOutcomes()[(string) $this->input('outcome')] ?? false) === true),
                'nullable',
                Rule::in(['energy', 'mood', 'stat']),
            ],
            // A UX guard, not a security control: this tool has no auth surface (NFR-1),
            // so nothing stops a hand-made POST from setting it. What it buys is that the
            // browser cannot reach a write without the preview having been rendered, which
            // is D-51's "always" enforced server-side instead of with a script.
            'previewed' => [Rule::requiredIf(fn (): bool => $this->input('stage') === 'confirm'), 'nullable', 'in:1'],
            // A Performance observation (Our Grand Concert). Optional even on a staged submit,
            // unlike the rail's other keys: the escape hatch has no Performance field, and a turn
            // the Trainer did not read the resource off has nothing to record, so `nullable` is the
            // honest modifier rather than `requiredIf`. `array:type,delta` refuses a third key
            // instead of dropping it, which is the strictness `PerformancePayload` applies one layer
            // down; the pair travels together or not at all.
            'performance' => ['nullable', 'array:type,delta'],
            'performance.type' => ['required_with:performance', Rule::enum(PerformanceType::class)],
            // Zero is refused here as well as in the payload, so a Trainer gets a field error
            // rather than the exception the model raises on save.
            'performance.delta' => ['required_with:performance', 'integer', 'not_in:0'],
        ];
    }

    /**
     * The outcome words the turn's own choice offers, with the failure flag each one carries.
     *
     * `TurnChoice::outcomes()` is the single owner of that vocabulary, so the boundary that refuses a
     * word and the payload that fills the select cannot disagree. A `choice` that is absent or refused
     * falls back to the pair this request has always taken: the Trainer then gets one error, on the
     * field that is actually wrong, rather than a second one about an outcome nobody named.
     *
     * @return array<string, bool>
     */
    private function chosenOutcomes(): array
    {
        return TurnChoice::tryFrom((string) $this->input('choice'))?->outcomes()
            ?? ['Success' => false, 'Failure' => true];
    }

    /**
     * Errors return to the step that caused them with the reason in the Trainer's words
     * (D-56). A generic "the field is required" on the preview gate would read as a
     * broken button.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'previewed.required' => 'Preview the turn before confirming it.',
            'choice.required' => 'Choose what this turn did.',
            'outcome.required' => 'Say whether the turn succeeded or failed.',
            'penalty_kind.required' => 'A failure needs its penalty kind: Energy, Mood, or a stat.',
            'performance.delta.not_in' => 'A Performance change of zero is not a change.',
            'choice.in' => "The :attribute is not one of the turn actions this run's scenario offers.",
        ];
    }
}
