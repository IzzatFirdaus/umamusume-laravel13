<?php

declare(strict_types=1);

namespace App\Services\Career;

use App\Enums\RaceEntryStatus;
use App\Enums\RunStatus;
use App\Enums\TraineeGoalType;
use App\Models\PreseasonRound;
use App\Models\RaceCatalogSlot;
use App\Models\RaceEntry;
use App\Models\ScenarioSlot;
use App\Models\TraineeGoal;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use Illuminate\Support\Collection;

/**
 * The career-goals panel and the team arm, extracted from `CockpitController::careerGoalSections()`,
 * `::traineeGoalRows()`, `::objectiveMet()`, `::happyMeekRows()` and `::teamSection()` (plan §3.1a,
 * F1 4.3).
 *
 * **Two clusters in one service.** The goal ladder (`careerGoalSections` and the two readers it owns)
 * answers `SCR-CAR-014`; the team arm (`teamSection` and the three surfaces it composes) answers the
 * Unity Cup panel (E3, `SCR-CAR-019`). Both were read only from `scenarioSection()` and their own
 * helpers, so they move together and the controller keeps the call sites. `obligationSlots()` does
 * **not** move: the decision rail reads it too (`ADR-0015`), so it stays on `CockpitController` and
 * the service reads the same position through the run rather than the collection.
 *
 * **The helpers travel with their only caller.** `traineeGoalRows()` and `objectiveMet()` are read
 * only from `careerGoalSections()`; `teamCoverageSection()`, `teamTournamentSection()` and
 * `burstBandFor()` are read only from `teamSection()`. None is a second surface for a fact another
 * screen owns, so none stays behind. Every method's own docblock, moved with its body, states the
 * contract at length.
 *
 * **Nothing here predicts.** The goal ladder prints derived states and an integer pair, never a bar,
 * a percentage or a score (`PRD.md` §6.11, ux-laws §9 item 6); the team arm prints the stored matrix
 * and the run's own entered counters (`ADR-0016`, `ADR-0020` §3).
 *
 * @phpstan-type TeamSectionShape array{
 *     rank: string|null,
 *     stored_rank: string|null,
 *     facility_level: int|null,
 *     ladder: list<array{rank: string, level: int}>,
 *     stat_grades: list<array{key: string, label: string, grade: string|null, facility_level: int|null}>,
 *     roster: list<array{teammate: string, state: string, stateLabel: string}>,
 *     race_guidance: int|null,
 *     race_entries: list<array{title: string, tier: string|null, circles: int|null, placement: int|null}>,
 *     bands: list<array{total: string, family: string, level: string, reward: string}>,
 *     bands_source: string|null,
 *     bands_caveat: string|null,
 *     payout_timing: string|null,
 *     special_training: array{energy_penalty_removed: bool|null, wit_burst_energy_bonus: int|null},
 *     team_name: string|null,
 *     team_motto: string|null,
 *     team_league_placement: int|null,
 *     team_preseason_wins: int|null,
 *     preseason_rounds: list<array{round: int, outcome: string|null}>,
 *     unity_trainings_count: int|null,
 *     spirit_bursts_count: int|null,
 *     extreme_bursts_count: int|null,
 *     current_spirit_proxy: int|null,
 *     combined_bursts: int|null,
 *     burst_band: string|null,
 *     team_race_calendar: list<array{source_key: string, label: string, entry: array{status: string, placement: int|null, circles: int|null}|null}>,
 *     team_race_countdown: int|null,
 *     observed_member_count: int|null
 * }
 */
final class TeamPanelBuilder
{
    /**
     * The career goals panel's own sections: the mandatory races this scenario's calendar records,
     * and the two modules this repository holds no data for (plan §9 E2, SCREEN-014).
     *
     * A row is either a reading with a state, or an unrecorded value whose `absence` says why it is
     * absent. The state vocabulary is the brief's four (`completed`, `current`, `upcoming`,
     * `missed`), and the calendar position is never re-derived here: `RaceCatalogSlot::isAtOrBeforeTurn()`
     * is the same owner the race strip above already reads (ADR-0015), so the two regions cannot
     * disagree about whether a turn has arrived.
     *
     * Two rows are the same thing wearing different shapes, and that is the point of stating it: the
     * finale block carries no turn in the catalogue, so its position is the first instant of the
     * fourth year and it can be `current` but can never be `missed`, and it raises no alert because
     * the alert this screen is allowed to make is about a *recorded* turn that has arrived with
     * nothing logged. A window length appears nowhere in the corpus, so none is invented.
     *
     * @return array{objectives: list<array<string, mixed>>, alerts: list<array<string, mixed>>}
     */
    public function careerGoalSections(TrainingRun $run): array
    {
        // `decisionTurn()`, not `nextTurnToPlay()`. The two agree for a new-career run and differ for
        // a snapshot: `nextTurnToPlay()` derives from the last logged turn, so an imported run whose
        // position is ahead of its rows lands one turn behind. `RaceStripBuilder` and the Race
        // Planner already read `decisionTurn()` for that reason, and this panel prints the same
        // obligation rows beside the strip: reading the other method marked a race `not_reached` here
        // while the strip beside it marked the same race as the turn being decided.
        $next = $run->hasScenario() ? $run->decisionTurn() : null;

        // A run that names no scenario has no calendar to owe. `scenarioKey()` resolves null to the
        // config's baseline so the rest of the app keeps a coherent layout key, but lending that
        // baseline's seven mandatory races to a run the Trainer never gave a scenario is a fact about
        // a scenario they did not choose. `RacePlannerController::calendarSlots()` and
        // `ScenarioCaps::scenarioCaps()` both refuse the loan; this reader now refuses it too, so the
        // cockpit and the Race Planner answer one question one way.
        if (! $run->hasScenario()) {
            return ['objectives' => [], 'alerts' => []];
        }

        /** @var Collection<int, RaceCatalogSlot> $slots */
        $slots = RaceCatalogSlot::query()
            ->forScenario($run->scenarioKey())
            ->where('is_mandatory', true)
            ->orderBy('year')
            ->orderBy('turn')
            ->orderBy('sort_order')
            ->get();

        // A hand-entered race has no slot id, so it cannot settle a mandatory row. Reading the
        // foreign key rather than the relation is the same choice the race strip makes, for the same
        // reason: a deleted turn must not delete its race, so the column is the fact that survives.
        // KI-173: `Scheduled` is the imported calendar slot, not an observed entry decision, so it
        // settles no mandatory row. Counting it would print `completed` for a race nobody ran.
        $entered = $run->raceEntries
            ->filter(fn (RaceEntry $entry): bool => $entry->status === RaceEntryStatus::Completed)
            ->pluck('race_catalog_slot_id')
            ->filter();

        $rows = [];
        $alerts = [];

        foreach ($slots as $slot) {
            $evidence = CareerGoalEvidence::forSlot($run, $slot);
            // PR28-01: a recorded missed placement overrides inferred clearance (same rule as
            // CockpitController obligation path). Participation-only goals keep semantics because
            // recordedMissedPlacement short-circuits false for non-Placement types.
            $goal = TraineeGoal::query()
                ->where('umamusume_id', $run->umamusume_id)
                ->where('race_catalog_slot_id', $slot->id)
                ->first();
            $missedPlacement = $goal !== null && CareerGoalEvidence::recordedMissedPlacement(
                $run,
                $slot->id,
                $goal->goal_type,
                $goal->required_placement,
            );
            $recorded = ! $missedPlacement && ($entered->contains($slot->id) || $evidence !== null);
            $turn = $slot->turnNumber();
            $reached = $slot->isAtOrBeforeTurn($next);

            $state = match (true) {
                $recorded => 'completed',
                $next === null => 'upcoming',
                $turn !== null && $turn === $next['turn'] && (int) $slot->year === (int) $next['year'] => 'current',
                $turn === null => $reached ? 'current' : 'upcoming',
                // `$recorded` returned already, so a `missed` here would assert the run entered this
                // race and failed it while holding no entry at all. A deadline behind the position with
                // no record is a gap in the record, not a verdict on an attempt.
                $reached => 'not_reached',
                default => 'upcoming',
            };

            // A race the run already has needs no door back to the picker.
            $rows[] = [
                'label' => (string) $slot->title,
                'state' => $state,
                'evidence_label' => $evidence['label'] ?? null,
                'evidence_title' => $evidence === null ? null : $evidence['description'].' Source: '.$evidence['source'],
                'year_label' => $slot->yearLabel(),
                'turn' => $turn,
                'race_url' => $recorded ? null : route('runs.races.decision', $run),
                'absence' => $turn === null
                    ? 'The calendar records no turn for this race, only its career year, so no turn is printed.'
                    : null,
                // Same three keys every goal row carries, so the panel's row shape does not depend on
                // which group it is drawing. All seven mandatory slots store `fans_needed = 0` at this
                // HEAD, so this group prints `N/A` with its title and no row invents a threshold.
                'fan_gate' => $slot->hasFanGate() ? (int) $slot->fans_needed : null,
                'fan_gate_label' => $slot->hasFanGate() ? 'Fan gate: '.number_format((int) $slot->fans_needed).' fans.' : 'N/A',
                'fan_gate_title' => $slot->hasFanGate()
                    ? 'The fans this race requires, read off the calendar row it sits on.'
                    : 'The calendar records no fan gate for this race, so none is printed.',
            ];

            // A race alerts only in the career year the run is standing in. `isAtOrBeforeTurn()` is an
            // ordinal test, so an unrecorded Junior race stays "reached" for the rest of the career and a
            // Senior-year run would banner its first-year debut every turn. The ladder row keeps its
            // `missed` state; only the alert is scoped, because the alert claims a race is still due.
            if (! $recorded && $reached && $turn !== null && $run->status === RunStatus::Active
                && (int) $slot->year === (int) $next['year']) {
                $alerts[] = [
                    'level' => 'Critical',
                    'text' => $slot->title.' is due and not recorded',
                    'detail' => 'The calendar puts it at '.$slot->yearLabel().' turn '.$turn
                        .', and the next turn to play is '.$next['turn'].'.',
                ];
            }
        }

        /** @var array{rows: list<array<string, mixed>>, alerts: list<array<string, mixed>>, summary: string|null, empty_note: string|null} $trainee */
        $trainee = $this->traineeGoalRows($run, $next, $slots);

        $objectives = [
            [
                'group' => 'Trainee goals',
                'rows' => $trainee['rows'],
                'summary' => $trainee['summary'],
                'empty_note' => $trainee['empty_note'],
            ],
            [
                'group' => 'Mandatory races',
                'rows' => $rows,
                'summary' => null,
                'empty_note' => null,
            ],
        ];

        // Happy Meek is URA's own mechanic, so it composes for URA alone. The switch that turned
        // `career_goals` on for Unity Cup and the Grand Concert must not hand those cockpits a module
        // whose rows are all named absences of a mechanic their scenario does not have. Same guard
        // shape the `trackblazer` composers use, and the panel reads the group list as data, so no
        // scenario name reaches a component (gate G-33).
        //
        // The question asked is "does this scenario declare the mechanic", not "is this run URA". The
        // literal comparison that used to sit here would have kept composing Happy Meek for the wrong
        // scenario the day a second one gained it, and would have needed an edit to stop.
        if ((bool) config('scenarios.scenarios.'.$run->scenarioKey().'.happy_meek', false)) {
            $objectives[] = [
                'group' => 'Happy Meek',
                'rows' => $this->happyMeekRows(),
                'summary' => null,
                'empty_note' => null,
            ];
        }

        return [
            'objectives' => $objectives,
            // The trainee's own overdue objectives lead, the way every alert here leads the groups.
            'alerts' => [...$trainee['alerts'], ...$alerts],
        ];
    }

    /**
     * The trainee's own objectives, as the sourced ladder states them and this run has recorded them.
     *
     * Progress is **derived, never stored**: a race objective is met by a completed entry at the same
     * calendar row finishing where the source asked, and a fan objective by the fan figure the run had
     * already reached at or before the deadline turn. There is no write path for either, so no second
     * owner exists for a fact the race record and the turn log already answer.
     *
     * Two rules the panel cannot see from here:
     *   - an objective whose calendar row is scenario-wide mandatory raises **no alert of its own**. The
     *     Mandatory races group alerts on it, and the debut is both facts at once: the export makes it
     *     objective #1 for every trainee while the capture corpus says the client banners no pennant on
     *     it (`RACE-AND-SLICE-RESEARCH.md:287-290`, carried to `SCREEN_SPEC.md` §7). One obligation, one
     *     alert, whichever way that question is settled.
     *   - an objective the source marks unreleased on `[Global]` renders as the source naming a race this
     *     calendar does not carry, and never as a Global obligation.
     *
     * The scenario's three final rounds are deliberately absent. They are stored as `FinalRound` rows and
     * are the obligation `race_catalog_slots.is_mandatory` already prints, so listing them here would show
     * one demand twice.
     *
     * @param  array{year: int, turn: int}|null  $next
     * @param  Collection<int, RaceCatalogSlot>  $mandatory
     * @return array{rows: list<array<string, mixed>>, alerts: list<array<string, mixed>>, summary: string|null, empty_note: string|null}
     */
    private function traineeGoalRows(TrainingRun $run, ?array $next, Collection $mandatory): array
    {
        /*
         * S-A-P01.1: the ladder is only this scenario's when the config says this scenario carries one.
         *
         * `trainee_goals` has no scenario column and holds one source's rows (`ura-objectives.*.json`,
         * proposal P-01 §2 M-12/M-13), so a Unity Cup run composing it was reading a URA career as its
         * own. The gate is a config key rather than a branch on the scenario's name, which is the shape
         * this matrix already uses for `facility_level_source` (gate G-33, `IA-6`).
         *
         * **S-A-P01.OG resolved 2026-11-10.** This comment used to say Our Grand Concert "declares no
         * `goal_source` while P-01 §7 decision 7 is open", and pointed at `config/scenarios.php` for the
         * unresolved sentence. Both halves are now false: decision 7 is answered, the scenario declares
         * `'trainee_goals'` explicitly, and the resolution is recorded in section
         * `## s-a-p01-og-goal-source-2026-11-10.md` of `docs/research-scratch/SLICE-RECORDS.md`
         * (consolidation Round 24; the former `docs/research/` path is quoted history). What settled it: the scenario "returns
         * the standard trainee career features of race goals and career events"
         * (`docs/scenarios/07-grand-concert.md:92-95`; Game8 `archives/607337` says the same with "for
         * each Umamusume"), and the ladder's grain is the trainee rather than the scenario
         * (`ADR-0026`: "Trainee grain, no run scope"), so `trainee_goals` describes the trainee under
         * any scenario that asks for it.
         *
         * The absent-key default below is therefore a compatibility fallback for a scenario that has not
         * answered the question, not the mechanism that decides this one: a declared key is what makes
         * the answer auditable.
         */
        $goalSource = config('scenarios.scenarios.'.$run->scenarioKey().'.goal_source', 'trainee_goals');

        if ($goalSource === null) {
            return [
                'rows' => [],
                'alerts' => [],
                'summary' => null,
                'empty_note' => null,
            ];
        }

        /** @var Collection<int, TraineeGoal> $goals */
        $goals = TraineeGoal::query()
            ->where('umamusume_id', $run->umamusume_id)
            ->where('goal_type', '!=', TraineeGoalType::FinalRound->value)
            ->with('raceCatalogSlot')
            ->orderBy('career_year')
            ->orderBy('turn')
            ->orderBy('source_order')
            ->orderBy('source_race_choice')
            ->get();

        if ($goals->isEmpty()) {
            return [
                'rows' => [],
                'alerts' => [],
                'summary' => null,
                // The first sentence belongs to the model, because the catalog detail page prints the same
                // absence and two copies is how one absence ends up with two vocabularies. The clause after
                // it is this screen's alone: only here does a Mandatory races group sit below the ladder.
                // `ladderAbsenceReason()` answers with a sentence whenever this branch is the one taken, so
                // the coalesce is for the typechecker, not for a state that can reach here.
                'empty_note' => (TraineeGoal::ladderAbsenceReason($goals) ?? '')
                    .' The mandatory races below are the scenario-wide record.',
            ];
        }

        /** @var Collection<int, Collection<int, RaceEntry>> $finished */
        $finished = $run->raceEntries
            ->filter(fn (RaceEntry $entry): bool => $entry->status === RaceEntryStatus::Completed
                && $entry->race_catalog_slot_id !== null)
            ->groupBy('race_catalog_slot_id');

        $rows = [];
        $alerts = [];
        /** @var array<int, bool> $metByOrder */
        $metByOrder = [];

        foreach ($goals as $goal) {
            $slot = $goal->raceCatalogSlot;
            $recordedMet = $this->objectiveMet($goal, $run, $finished);
            $evidence = $recordedMet ? null : CareerGoalEvidence::forGoal($run, $goal);
            $met = $recordedMet || $evidence !== null;
            $metByOrder[$goal->source_order] = ($metByOrder[$goal->source_order] ?? false) || $met;

            $reached = $goal->isAtOrBeforeTurn($next);

            $state = match (true) {
                $goal->global_unreleased => null,
                $met => 'completed',
                $next === null => 'upcoming',
                $goal->turnWithinYear() === (int) $next['turn']
                    && $goal->career_year === (int) $next['year'] => 'current',
                // A deadline behind the run's position with no record that the run played it is not a
                // failure. `missed` claims the run went and did not meet the requirement; a run imported
                // mid-career never went. The distinction is whether anything at all was logged against
                // the goal's race, so the state is read from the record, not from the calendar alone.
                $reached => $this->objectiveHasRecord($goal, $run) ? 'missed' : 'not_reached',
                default => 'upcoming',
            };

            $race = $slot !== null ? $slot->title : $goal->source_race_name;
            $phrase = $goal->requirementPhrase();

            // The slot's own gate, through the model's single owner (`hasFanGate()`), so the ladder
            // and the race card cannot disagree about what counts as a gate.
            $fanGate = $slot !== null && $slot->hasFanGate() ? (int) $slot->fans_needed : null;

            $rows[] = [
                // One reader for both surfaces, so the panel and the race strip cannot drift into two
                // vocabularies for one objective (TraineeGoal::obligationLine()).
                'label' => $goal->obligationLine(),
                'state' => $state,
                'evidence_label' => $evidence['label'] ?? null,
                'evidence_title' => $evidence === null ? null : $evidence['description'].' Source: '.$evidence['source'],
                'year_label' => $goal->yearLabel(),
                'turn' => $goal->turnWithinYear(),
                // A door back to the picker only for a race this calendar carries that the run has not
                // finished. A fan objective is met by training, not by entering something.
                'race_url' => $slot !== null && ! $met && $state !== null
                    ? route('runs.races.decision', $run)
                    : null,
                // One owner for the sentence, shared with the catalog detail ladder (`TraineeGoal::absenceReason()`).
                'absence' => $goal->absenceReason(),
                // U-05b / R8: the fan gate the client prints beside a race objective. Read off the
                // slot's own stored `fans_needed` — the same column the race card prints as
                // `Fan gate: N fans.` — never derived from the race's grade, because the reference
                // publishes fan *ranges* per grade (§1.2.6), and a lookup would invent a threshold the
                // client never showed. Absence is a value: a slot with no gate yields null and the row
                // prints `N/A` with a title, never `0 fans`.
                'fan_gate' => $fanGate,
                'fan_gate_label' => $fanGate === null ? 'N/A' : 'Fan gate: '.number_format($fanGate).' fans.',
                'fan_gate_title' => $fanGate === null
                    ? 'The calendar records no fan gate for this race, so none is printed.'
                    : 'The fans this race requires, read off the calendar row it sits on.',
            ];

            // An objective alerts only when the race has not run at all. A recorded entry whose
            // placement was never typed in is unproven, not outstanding, and `is due and not met` claims
            // a door that already closed. Same year scope as the mandatory group above: an ordinal
            // deadline stays passed for the rest of the career, so a Senior run would banner its
            // Classic-year objectives every turn.
            //
            // **The alert speaks the row's own state** (`TOG-3`, round-7 `F-02`). `not_reached` means
            // this run holds no entry for the race at all, so "not met" is a verdict on an attempt that
            // never happened; the row already prints `Not reached` and the alert now says the same
            // thing. The heading is the row's word in every arm, and the copy never claims a failure
            // the run's own record cannot support. One state, one vocabulary: the heading and the
            // ladder row can no longer disagree about the same objective.
            $ranThisRace = $slot !== null && $finished->has((int) $slot->id);

            if ($state !== null && $reached && ! $met && ! $ranThisRace && $run->status === RunStatus::Active
                && ($slot === null || ! $mandatory->contains('id', $slot->id))
                && (int) $goal->career_year === (int) $next['year']) {
                // The heading is the row's own word, not a severity this tool cannot support: the row
                // renders `Not reached`, `Due now` or `Missed` from the same `$state`, and the alert
                // vocabulary is `CareerGoalsPanel`'s own map, so the two cannot drift. `Critical` for
                // this group was retired by round-7 `F-02` (plan `2026-11-09-scenario-detail-upgrade`,
                // now section `## 2026-11-09-scenario-detail-upgrade.md` of `docs/research-scratch/PROCESS-PLANS.md`;
                // §2.2): the only states reachable here hold no completed race, and a Level 1 claim
                // needs one. The mandatory-races group keeps its `Critical` heading, whose copy
                // already says "not recorded" and whose obligation is the calendar's own.
                $alerts[] = [
                    'level' => match ($state) {
                        'not_reached' => 'Not reached',
                        'current' => 'Due now',
                        default => 'Missed',
                    },
                    'text' => match ($state) {
                        // No entry at all: the row says `Not reached`, and "not met" would be a
                        // verdict on an attempt this run never made.
                        'not_reached' => $race === null
                            ? 'A trainee objective is past due with no entry recorded in this run'
                            : $race.' is past due with no entry recorded in this run',
                        // The turn is being decided: nothing has happened yet.
                        'current' => $race === null
                            ? 'A trainee objective is due now and no result is recorded'
                            : $race.' is due now and no result is recorded',
                        // An entry exists but is not a completed race, so its result is unproven rather
                        // than failed (the `$ranThisRace` guard above already excludes the completed
                        // case).
                        default => $race === null
                            ? 'A trainee objective is past due and its recorded entry is not a finished race'
                            : $race.' is past due and its recorded entry is not a finished race',
                    },
                    'detail' => 'The source puts it at '.$goal->yearLabel().' year turn '.$goal->turnWithinYear()
                        .', and the next turn to play is '.$next['turn'].'. '
                        .($phrase !== null ? $phrase.' is what it asks for.' : 'What it asks for is not decoded here.'),
                ];
            }
        }

        $obligations = count($metByOrder);
        $cleared = count(array_filter($metByOrder));

        return [
            'rows' => $rows,
            'alerts' => $alerts,
            // Counted by ladder position rather than by row: an alternates branch is one obligation the
            // Trainer answers either way. An integer pair and nothing else - no bar, no percentage, no
            // score (PRD §6.11, and ux-laws §9 item 6).
            'summary' => $obligations > 0 ? 'Goals Achieved '.$cleared.' of '.$obligations : null,
            'empty_note' => null,
        ];
    }

    /**
     * Whether this run holds any record of the race an objective names.
     *
     * `missed` is a verdict on an attempt, so it needs an attempt to judge. A run imported mid-career
     * carries no entry for the turns before its position, and reading that silence as a failure claims
     * the Trainer played a turn this run never saw (round 7 `R7-82`, `R7-22`, `R7-25`).
     */
    private function objectiveHasRecord(TraineeGoal $goal, TrainingRun $run): bool
    {
        $slot = $goal->raceCatalogSlot;

        return $slot !== null
            && $run->raceEntries->contains('race_catalog_slot_id', $slot->id);
    }

    /**
     * Whether this run has met one objective. Read-only, and false where the requirement is unread.
     *
     * @param  Collection<int, Collection<int, RaceEntry>>  $finished
     */
    private function objectiveMet(TraineeGoal $goal, TrainingRun $run, Collection $finished): bool
    {
        if ($goal->goal_type === TraineeGoalType::Fan) {
            $threshold = (int) $goal->fan_threshold;

            // `turn_entries.turn` counts from the start of the career, the same clock the source's deadline
            // turn uses, so the two compare without a conversion.
            $fans = $run->turnEntries
                ->filter(fn (TurnEntry $entry): bool => (int) $entry->turn <= $goal->turn)
                ->max('fans');

            return $threshold > 0 && $fans !== null && (int) $fans >= $threshold;
        }

        $slot = $goal->raceCatalogSlot;

        if ($slot === null) {
            return false;
        }

        /** @var Collection<int, RaceEntry> $entries */
        $entries = $finished->get($slot->id, new Collection);

        if ($goal->goal_type === TraineeGoalType::Participate) {
            return $entries->isNotEmpty();
        }

        $placing = $goal->required_placement;

        // An unconfirmed placing figure (2 and 4) cannot be claimed met, because this tool cannot state
        // what would satisfy it. The row still shows its deadline.
        if ($goal->goal_type !== TraineeGoalType::Placement || $placing === null
            || ! in_array($placing, [1, 3, 5], true)) {
            return false;
        }

        return $entries->contains(fn (RaceEntry $entry): bool => $entry->placement !== null
            && (int) $entry->placement <= $placing);
    }

    /**
     * The four fields SCREEN-014 names for Happy Meek, each an unrecorded reading with its own reason.
     *
     * Nothing stores a level, so there is nothing to badge as Confirmed and no write route to record
     * one through; the brief forbids a migration, so the module is read-only and says why. The last
     * field is not merely unrecorded but unsourced, which is a different sentence and gets one: the
     * rewards themselves are published, and the duel panel is where they read.
     *
     * @return list<array<string, mixed>>
     */
    private function happyMeekRows(): array
    {
        return [
            [
                'label' => 'Current level',
                'state' => null,
                'year_label' => null,
                'turn' => null,
                'race_url' => null,
                'absence' => 'No column stores a Happy Meek level and no route writes one, so this run'
                    .' records none. A Trainer-entered level needs a schema proposal first.',
            ],
            [
                'label' => 'Duel availability',
                'state' => null,
                'year_label' => null,
                'turn' => null,
                'race_url' => null,
                'absence' => 'Nothing stored or configured says whether a duel is open for this run,'
                    .' so the screen does not claim one way or the other.',
            ],
            [
                'label' => 'Potential reward',
                'state' => null,
                'year_label' => null,
                'turn' => null,
                'race_url' => null,
                // Corrected 2026-10-11: this row used to say no source publishes a Happy Meek reward
                // table. One does, and the duel panel now prints it. What stays unrecorded is this
                // run's own reward, and that is a different sentence.
                'absence' => 'No column stores a reward for this run, so nothing is owed to it. The published '
                    .'duel rewards are a scenario rule, and they read on the duel panel rather than here.',
            ],
            [
                'label' => 'Final-race contribution',
                'state' => null,
                'year_label' => null,
                'turn' => null,
                'race_url' => null,
                'absence' => 'No source states how a Happy Meek level changes the finale, so nothing is'
                    .' computed here. This is held computation, not a missing reading.',
            ],
        ];
    }

    /**
     * The team system's facts (E3, plan §9.1): what the run recorded through the team payloads, what
     * config states, and nothing else - the brief's remaining Team Info fields have no writer and stay
     * absences the panel names. The key set is uniform for every scenario so one renderer can draw all
     * of them without branching.
     *
     * Each recorded half is gated the way the run record screen's own payloads are: the ladder on
     * `composesPanel('team_rank_ladder')`, the roster on `spirit_bursts` widget membership
     * (D-221, gate G-34), the race entries on `composesPanel('team_race')`. The rank letter is the
     * one reading a payload already holds; per-stat team grades carry the value the Trainer entered,
     * or null where none was recorded.
     *
     * @return TeamSectionShape
     */
    public function teamSection(TrainingRun $run): array
    {
        $ladder = [];

        if ($run->composesPanel('team_rank_ladder')) {
            foreach ((array) config('scenarios.scenarios.'.$run->scenarioKey().'.team_rank_ladder') as $rung) {
                foreach ((array) ($rung['ranks'] ?? []) as $letter) {
                    $ladder[] = ['rank' => (string) $letter, 'level' => (int) $rung['level']];
                }
            }
        }

        $roster = [];

        if (in_array('spirit_bursts', (array) config('scenarios.scenarios.'.$run->scenarioKey().'.widgets', []), true)) {
            foreach ($run->spiritBurstRoster() as $row) {
                $roster[] = [
                    'teammate' => $row['teammate'],
                    'state' => $row['state']->value,
                    'stateLabel' => $row['state']->label(),
                ];
            }
        }

        $entries = [];

        if ($run->composesPanel('team_race')) {
            foreach ($run->raceEntries as $entry) {
                $slot = $entry->scenarioSlot;

                if ($slot === null || $slot->kind !== 'team_race') {
                    continue;
                }

                $entries[] = [
                    'title' => $slot->title,
                    'tier' => $slot->tier,
                    'circles' => $entry->circles,
                    'placement' => $entry->placement,
                ];
            }
        }

        $def = $run->hasScenario() ? (array) config('scenarios.scenarios.'.$run->scenarioKey(), []) : [];
        $rank = $run->latestTeamRank()?->rank;

        /** @var list<string> $order */
        $order = config('scenarios.stat_order');

        // One gate for the burst machine's reference rows: the bands and the payout timing are the
        // same system's facts, so a matrix that declares the timing without the widget gets neither
        // rather than a sentence that has no table to sit beside.
        $composesBursts = in_array('spirit_bursts', (array) config('scenarios.scenarios.'.$run->scenarioKey().'.widgets', []), true);

        // A missing margin reads as an absence, never as zero: "aim for at least 0 circles" would
        // state a margin the matrix never declared.
        $margin = $run->composesPanel('team_race')
            ? config('scenarios.scenarios.'.$run->scenarioKey().'.team_race.circles_guidance')
            : null;

        // The combined Spirit + Extreme total the band table reads, only when both tallies are
        // recorded: an unrecorded one is not a zero (D-220), so a run that stated one of the two
        // gets no combined figure and the panel keeps its honest absence rather than half a count.
        $combined = ($run->spirit_bursts_count !== null && $run->extreme_bursts_count !== null)
            ? $run->spirit_bursts_count + $run->extreme_bursts_count
            : null;

        // The stored per-stat rank, or null when the Trainer has not recorded one (D-220); the
        // labels ride config so the renderer never invents one.
        /** @var array<string, string> $teamStatGrades */
        $teamStatGrades = is_array($run->team_stat_grades) ? $run->team_stat_grades : [];

        /** @var list<array{total: string, family: string, level: string, reward: string}> $bands */
        $bands = $composesBursts
            ? array_values((array) config('scenarios.scenarios.'.$run->scenarioKey().'.spirit_burst_bands', []))
            : [];

        return [
            'rank' => $rank,
            'stored_rank' => $run->team_rank,
            'facility_level' => $run->facilityLevel($rank),
            'ladder' => $ladder,
            'stat_grades' => array_map(
                static fn (string $stat): array => [
                    'key' => $stat,
                    'label' => $stat,
                    'grade' => $teamStatGrades[$stat] ?? null,
                    'facility_level' => $run->facilityLevel($teamStatGrades[$stat] ?? null),
                ],
                $order
            ),
            'roster' => $roster,
            'race_guidance' => is_numeric($margin) ? (int) $margin : null,
            'race_entries' => $entries,
            // G-33: the five seeded Unity Cup team-race slots and this run's recorded result
            // against each, oldest round first. Absent round = no entry recorded (null), never a
            // loss. Null when the scenario does not compose `team_race`.
            'team_race_calendar' => $run->composesPanel('team_race')
                ? $this->teamRaceCalendar($run)
                : [],
            // The Trainer-observed countdown to the next team race (turns, not calendar date).
            // Null until stated; zero means "this turn". Null when no team layer.
            'team_race_countdown' => $run->composesPanel('team_race')
                ? $run->team_race_countdown
                : null,
            // Roster size the Trainer last observed for this run. Independent of `roster` row
            // count; null = unrecorded, never inferred from stored rows.
            'observed_member_count' => $run->composesPanel('team_race')
                ? $run->observed_member_count
                : null,
            'bands' => $bands,
            // Section 13.6: the panel rendered the band figures with no carrier and no low-band caveat, so a
            // reader could not tell whose bands they are or that two published band sets disagree at the
            // bottom of the table. Both travel as payload keys so the renderer prints them rather than
            // paraphrasing, the same way every other derived figure here carries its provenance.
            'bands_source' => $composesBursts
                ? 'config 02-unity-cup.md, transcribed there from GameTora'
                : null,
            'bands_caveat' => $composesBursts
                ? 'The two publishers put the low bands in different places: GameTora prints an overlapping '
                    .'"4 to 9" and "7 to 9", which cannot both hold, so these edges are the tool\'s own '
                    .'and a run near the boundary may sit in the neighbouring band on another sheet.'
                : null,
            'payout_timing' => $composesBursts && isset($def['burst_payout_timing'])
                ? (string) $def['burst_payout_timing']
                : null,
            'special_training' => [
                'energy_penalty_removed' => array_key_exists('team_training_energy_penalty', $def)
                    ? $def['team_training_energy_penalty'] === false
                    : null,
                'wit_burst_energy_bonus' => isset($def['wit_burst_energy_bonus'])
                    ? (int) $def['wit_burst_energy_bonus']
                    : null,
            ],
            // The team's own identity and the Unity Cup counters (A6.6, A6.7), as the Trainer
            // entered them. Null until stated, so the panel names the absence rather than a zero.
            'team_name' => $run->team_name,
            'team_motto' => $run->team_motto,
            'team_league_placement' => $run->team_league_placement,
            // BO-015: the figure the client's team-race tooltip reads beside the standing (+30 at
            // 8th). Read from the same ladder the config block holds, so the placement and the number
            // it pays cannot come from different bands; null when no band names the standing.
            'league_bonus' => $this->leaguePlacementBonus($run->team_league_placement, $def),
            'team_preseason_wins' => $run->team_preseason_wins,
            /*
             * D-10's per-round outcomes, oldest round first. A round with no row is absent from the
             * list rather than listed with a null outcome: "never opened" and "opened and left blank"
             * are different records, and the panel prints them as different sentences (D-220). Shipped
             * only for a scenario whose matrix turns the team layer on, so the three scenarios without
             * one keep a single key set (gate G-33).
             */
            'preseason_rounds' => $run->composesPanel('team_rank_ladder')
                ? $run->preseasonRounds
                    ->map(static fn (PreseasonRound $round): array => [
                        'round' => $round->round,
                        'outcome' => $round->outcome,
                    ])
                    ->values()
                    ->all()
                : [],
            'unity_trainings_count' => $run->unity_trainings_count,
            'spirit_bursts_count' => $run->spirit_bursts_count,
            'extreme_bursts_count' => $run->extreme_bursts_count,
            // KI-133: one Trainer-entered Spirit aggregate for the whole team, labelled a manual
            // proxy on the display because the gauge is per team member with no published maximum.
            // Null until entered; the Spirit card states the absence rather than printing zero.
            'current_spirit_proxy' => $run->current_spirit_proxy,
            'combined_bursts' => $combined,
            // The band's own `total` label, so the panel marks the row it already renders rather
            // than carrying a second copy of the bounds.
            'burst_band' => $this->burstBandFor($combined, $run->scenarioKey()),
            // G4's two team surfaces. Both are null unless the matrix turns `team_race` on, so the
            // three scenarios without a team layer draw neither and the section keeps one key set
            // across all four (gate G-33).
            'coverage' => $this->teamCoverageSection($run),
            'tournament' => $this->teamTournamentSection($run, $def),
        ];
    }

    /**
     * The team race's published shape, one row per category, and the reading this run does not have.
     *
     * Five categories, Dirt among them: `docs/scenarios/02-unity-cup.md:149` states the set and corrects
     * an earlier line in the same file, and `SCENARIO-PUBLISHER-REFERENCES.md:1028` repeats it. That is
     * why the rows are not `BuildTargetPayload::DISTANCE_BANDS` — four bands and no Dirt would drop a
     * category of the race it describes, and a board missing a fifth of the thing is worse than no board.
     *
     * The ask is published; who this run fields in a category is not stored anywhere. No column carries a
     * distance for a team race row (`scenario_slots` has none), and the run's individual `race_entries`
     * are a different fact, so they are not counted here as an answer to this question. Each row states
     * the ask with no value beside it and no coverage state is claimed.
     *
     * @return array<string, mixed>|null
     */
    private function teamCoverageSection(TrainingRun $run): ?array
    {
        /** @var array<string, mixed> $race */
        $race = (array) config('scenarios.scenarios.'.$run->scenarioKey().'.team_race', []);

        if (! $run->composesPanel('team_race') || $race === []) {
            return null;
        }

        /** @var list<string> $categories */
        $categories = (array) ($race['categories'] ?? []);
        $asks = number_format((int) ($race['field_per_category'] ?? 0)).' fielded';

        $rows = [];

        foreach ($categories as $category) {
            $rows[] = [
                'category' => $category,
                'asks' => $asks,
                'fielded' => null,
            ];
        }

        return [
            'rows' => $rows,
            'badge' => 'confirmed',
            'source_title' => 'The five categories and the number fielded in each come from '
                .'a guide transcribed into the scenario\'s own settings.',
            'absence_title' => 'No column records who this run fields in any category, so every row '
                .'states the ask with no reading beside it and no coverage state is claimed.',
        ];
    }

    /**
     * What a team race is made of, as far as the sources carry it, and the one question they do not.
     *
     * Cadence and anchors are published (`docs/scenarios/02-unity-cup.md:153`, references `:658` and
     * `:1028`). The turn a round falls on is not: references `:1186` records the per-round turn count as
     * unverified, so the block names the months and leaves `next` empty rather than deriving a turn from
     * a calendar the run does not hold.
     *
     * **The matrix's three opponent names are not read, and none reaches the page.** Measured 2026-10-11:
     * the corpus holds "Turf Queens" and "The Apex" (`02-unity-cup.md:163`, references `:1324`) and
     * nothing for the other two names the config carries. A row rendered from that list would be a client
     * fact with no client source behind it (`AGENTS.md` §5), so the block states the published shape and
     * the absence of a projection, and the names stay in config. Clearing that row is the owner's call,
     * not a slice's.
     *
     * The displayed label avoids the wiki-side gloss for a stat that the ban governs; the key that
     * carries the absence is named for the question it answers.
     *
     * @param  array<string, mixed>  $def
     * @return array<string, mixed>|null
     */
    private function teamTournamentSection(TrainingRun $run, array $def): ?array
    {
        /** @var array<string, mixed> $race */
        $race = (array) ($def['team_race'] ?? []);

        if (! $run->composesPanel('team_race') || $race === []) {
            return null;
        }

        /** @var list<string> $anchors */
        $anchors = (array) ($race['month_anchors'] ?? []);
        $months = isset($race['occurs_every_months']) ? (int) $race['occurs_every_months'] : null;

        return [
            'cadence_months' => $months,
            'month_anchors' => array_map(static fn ($month): string => (string) $month, $anchors),
            'category_count' => count((array) ($race['categories'] ?? [])),
            'clear_all_reward' => isset($race['clear_all_reward']) ? (string) $race['clear_all_reward'] : null,
            'badge' => 'confirmed',
            'source_title' => 'The cadence and the reward come from the scenario\'s own settings, '
                .'transcribed from the scenario guides.',
            'projection' => null,
            'projection_title' => 'No source says how strong each opponent team is. The guides name which '
                .'teams to avoid before a rank is high enough and stop there, so no side of any team race '
                .'can be called favoured and no chance is printed.',
            'next' => null,
            'next_title' => 'A team race arrives every '.$months.' months, at '
                .implode(' and ', $anchors).', and no source publishes the career turn a round falls on, '
                .'so no turn is printed here.',
            'risks' => [
                'No published source ranks the three teams, so the screen calls no side of a team race easier.',
                'No column records who this run fields in each category, so the board states the ask and not the run.',
            ],
        ];
    }

    /**
     * The five seeded Unity Cup team-race slots in calendar order, each carrying this run's recorded
     * result against that slot (or null when nothing was recorded).
     *
     * Anchors are month+half (not career turn); `is_mandatory=false`, `tier=null`, `fans_needed=null`.
     * Provenance rides on the slot row itself (`source_url`, `snapshot_path`, `fetched_at`,
     * `source_timezone`). The run's `race_entries` are a different fact and are attached here by slot
     * id only — no distance is stored on a team-race row, so no distance is printed.
     *
     * @return list<array{source_key: string, label: string, entry: array{status: string, placement: int|null, circles: int|null}|null}>
     */
    private function teamRaceCalendar(TrainingRun $run): array
    {
        $slots = ScenarioSlot::where('scenario_key', $run->scenarioKey())
            ->where('kind', 'team_race')
            ->orderBy('sort_order')
            ->get();

        /** @var array<int, RaceEntry> $bySlot */
        $bySlot = $run->raceEntries
            ->whereNotNull('scenario_slot_id')
            ->keyBy('scenario_slot_id')
            ->all();

        return $slots->map(function (ScenarioSlot $slot) use ($bySlot): array {
            $entry = $bySlot[$slot->id] ?? null;

            return [
                'source_key' => $slot->source_key,
                'label' => $slot->slot_label,
                'entry' => $entry === null ? null : [
                    'status' => $entry->status->value,
                    'placement' => $entry->placement,
                    'circles' => $entry->circles,
                ],
            ];
        })->values()->all();
    }

    /**
     * The burst-count band a combined Spirit + Extreme total falls in, as the band's own `total`
     * label (`4–6`, `13+`), or null when the total is unknown or no band contains it.
     *
     * The band labels are display strings from `config('scenarios.scenarios.*.spirit_burst_bands')`,
     * and they are the only bound the matrix carries, so they are parsed here rather than duplicated
     * in config. A label this parse does not recognise matches nothing, which keeps the panel's
     * absence rather than inventing a placement.
     */
    private function burstBandFor(?int $combined, string $scenarioKey): ?string
    {
        if ($combined === null) {
            return null;
        }

        foreach ((array) config('scenarios.scenarios.'.$scenarioKey.'.spirit_burst_bands', []) as $band) {
            $total = (string) ($band['total'] ?? '');

            if ($this->bandContains($total, $combined)) {
                return $total;
            }
        }

        return null;
    }

    /**
     * BO-015: the league-placement bonus a standing pays, read from the scenario's own ladder.
     *
     * `docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md` §7 finding 11 prints the ladder
     * (2〜5位 +50, 6〜10位 +30, 11〜15位 +20, 16〜20位 +10, 20〜30位 ボーナス無し) and settles that the
     * client's `+30` tooltip is bound to the league standing rather than to the letter rank. The
     * config key is the ladder's carrier and this method only reads it, so no band edge is restated
     * here. A standing no band names (nothing recorded, or above the paying bands) answers null, and
     * the caller prints the standing alone rather than a figure no source pays.
     *
     * @param  array<string, mixed>  $def  the scenario definition, as teamSection() resolved it
     */
    private function leaguePlacementBonus(?int $placement, array $def): ?int
    {
        if ($placement === null) {
            return null;
        }

        foreach ((array) ($def['league_placement_bonus'] ?? []) as $band) {
            if ($placement >= (int) $band['from'] && $placement <= (int) $band['to']) {
                return (int) $band['bonus'];
            }
        }

        return null;
    }

    /**
     * The Spirit Burst countdown to the Senior November payout event.
     *
     * Two facts here are not settled by the evidence, and this method reports both rather than choosing
     * one and printing it as the answer.
     *
     * **Whether Extreme Spirit Bursts count toward the band.** GameTora counts both; other descriptions
     * state a Spirit Burst threshold without saying. `spiritBurstCounts()` carries both readings and the
     * payload names which one each band came from, so neither is presented as the rule.
     *
     * **The turn the payout lands on.** No published source gives it and this application maps no turn to
     * a calendar month, so no countdown arithmetic is printed. This method previously hardcoded
     * `$payoutTurn = 70` and reported `turns_left`, which stated a deadline the evidence does not carry and
     * disagreed with the config's own `burst_payout_timing` ('Senior Year, Late November'). The timing is
     * now read from config as calendar vocabulary and no turn is derived from it.
     *
     * What the bands, the highest-stat variant and the additional-bursts arithmetic do support is still
     * reported: the count, the next threshold, and how many more are needed.
     *
     * @param  array<string, mixed>  $team  the team section payload from teamSection()
     * @return array{
     *     counts: array<string, array{bursts: int|null, band: string|null, reward: string|null, next_threshold: int|null, bursts_needed: int|null, basis: string}>,
     *     active_mode: string,
     *     payout_timing: string|null,
     *     payout_turn: null,
     *     warning_message: string|null
     * }|null
     */
    public function burstCountdown(TrainingRun $run, array $team): ?array
    {
        // Only Unity Cup has the Spirit Burst system
        if (! $run->composesPanel('team_rank_ladder') || ! in_array('spirit_bursts', (array) config('scenarios.scenarios.'.$run->scenarioKey().'.widgets', []), true)) {
            return null;
        }

        $counts = $this->spiritBurstCounts($run);

        if ($counts === null) {
            return null;
        }

        // The combined reading is the one this build treats as active, because that is the reading the
        // band table's publisher states. It is named as an interpretation, not as a settled rule.
        $active = $counts[self::BURST_MODE_COMBINED];

        $warningMessage = null;

        if ($active['bursts_needed'] !== null && $active['bursts_needed'] > 0) {
            // BO-016: the sentence names the tier the count has reached and the tier the gap pays, both
            // read from the band rows themselves. The unqualified `Need N more` read as arithmetic
            // against the printed band (`Bursts 11 (inside 10-12)` beside `need 2 more`, where 11 + 2 =
            // 13 is outside 10–12); naming both tiers makes it plain the deficit counts to the NEXT
            // band's edge. The sentence states no number of turns: the old copy said "in N turns" off a
            // turn the evidence does not place.
            $needed = $active['bursts_needed'];
            $count = (int) ($active['bursts'] ?? 0);
            $bands = array_values((array) config('scenarios.scenarios.'.$run->scenarioKey().'.spirit_burst_bands', []));
            // R05 (TECH-010): the verb is "reached", not "secured". Whether an Extreme burst counts
            // toward the band is unresolved (see spiritBurstCounts basis strings), so the headline
            // names the band the active combined count has reached rather than asserting the tier is
            // secured under a settled rule. The normal-only reading stays visible in the sentence tail.
            $reachedTier = $this->burstTierLabel($active['band'], $bands);
            $target = $this->burstTierLabel($this->burstBandLabelForFloor($active['next_threshold'], $bands), $bands);

            if ($reachedTier !== null && $target !== null) {
                $headline = "{$count} combined ({$reachedTier} reached; {$needed} more for {$target})";
            } elseif ($target !== null) {
                // Below the first band nothing is reached yet, so the sentence states the target alone.
                $headline = "{$count} combined ({$needed} more for {$target})";
            } else {
                $headline = "Need {$needed} more burst".($needed === 1 ? '' : 's');
            }

            $warningMessage = $headline
                .'. This counts normal plus Extreme bursts; a normal-only reading would need '
                .($counts[self::BURST_MODE_NORMAL]['bursts_needed'] ?? 0).' more.';
        }

        return [
            'counts' => $counts,
            'active_mode' => self::BURST_MODE_COMBINED,
            'payout_timing' => $team['payout_timing'] ?? null,
            // Kept in the payload as an explicit null so a reader expecting a turn is told there is none,
            // rather than finding the key missing and inferring a zero.
            'payout_turn' => null,
            'warning_message' => $warningMessage,
        ];
    }

    /** The counting reading that counts normal Spirit Bursts alone. */
    public const BURST_MODE_NORMAL = 'normal_only';

    /** The counting reading that counts normal plus Extreme Spirit Bursts (GameTora's). */
    public const BURST_MODE_COMBINED = 'normal_and_extreme';

    /**
     * Both readings of the burst tally the band table could be applied to, each priced against its own
     * band, or null when neither counter is recorded.
     *
     * The two readings disagree only where an Extreme burst moves the total across a band edge, which is
     * why neither is folded into the other: a run with 3 normal and 1 Extreme burst sits in `4–6` by the
     * combined reading and in no band at all by the normal-only one, and the Trainer is entitled to see
     * that rather than one of the two.
     *
     * A missing counter is not a zero (D-220), so a reading that needs the Extreme tally answers null for
     * its own count rather than treating it as absent-from-the-sum.
     *
     * @return array<string, array{bursts: int|null, band: string|null, reward: string|null, next_threshold: int|null, bursts_needed: int|null, basis: string}>|null
     */
    private function spiritBurstCounts(TrainingRun $run): ?array
    {
        $normal = $run->spirit_bursts_count;
        $extreme = $run->extreme_bursts_count;

        if ($normal === null && $extreme === null) {
            return null;
        }

        $bands = array_values((array) config('scenarios.scenarios.'.$run->scenarioKey().'.spirit_burst_bands', []));

        $normalCount = $normal;
        $combinedCount = ($normal !== null && $extreme !== null) ? $normal + $extreme : null;

        return [
            self::BURST_MODE_NORMAL => [
                'bursts' => $normalCount,
                'band' => $normalCount === null ? null : $this->burstBandFor($normalCount, $run->scenarioKey()),
                'reward' => $this->burstRewardFor($normalCount, $bands),
                'next_threshold' => $this->nextBurstThreshold($normalCount, $bands),
                'bursts_needed' => $this->burstsNeeded($normalCount, $bands),
                'basis' => 'Normal Spirit Bursts only. Sources that state a threshold without naming Extreme '
                    .'bursts are read this way.',
            ],
            self::BURST_MODE_COMBINED => [
                'bursts' => $combinedCount,
                'band' => $combinedCount === null ? null : $this->burstBandFor($combinedCount, $run->scenarioKey()),
                'reward' => $this->burstRewardFor($combinedCount, $bands),
                'next_threshold' => $this->nextBurstThreshold($combinedCount, $bands),
                'bursts_needed' => $this->burstsNeeded($combinedCount, $bands),
                'basis' => 'Normal plus Extreme Spirit Bursts. GameTora counts both, so this is the reading '
                    .'the band table is transcribed from; other descriptions leave it unstated.',
            ],
        ];
    }

    /**
     * The reward string of the band a total falls in, or null when the total is unknown or outside them.
     *
     * @param  list<array{total: string, family: string, level: string, reward: string}>  $bands
     */
    private function burstRewardFor(?int $total, array $bands): ?string
    {
        if ($total === null) {
            return null;
        }

        foreach ($bands as $band) {
            if ($this->bandContains($band['total'], $total)) {
                return $band['reward'] !== '' ? $band['reward'] : null;
            }
        }

        return null;
    }

    /**
     * The lowest band floor above the total, or null when the total is unknown, already past the last
     * band, or the bands state no floors.
     *
     * This is what replaces the retired `target_bursts = 13` literal: the next edge is read from the
     * configured bands rather than restated in PHP, so a band edit moves the arithmetic with it.
     *
     * @param  list<array{total: string, family: string, level: string, reward: string}>  $bands
     */
    private function nextBurstThreshold(?int $total, array $bands): ?int
    {
        if ($total === null) {
            return null;
        }

        $floors = [];

        foreach ($bands as $band) {
            if (preg_match('/^(\d+)/u', $band['total'], $matches) === 1) {
                $floors[] = (int) $matches[1];
            }
        }

        $above = array_values(array_filter($floors, static fn (int $floor): bool => $floor > $total));
        sort($above);

        return $above[0] ?? null;
    }

    /**
     * How many more bursts the next band floor asks for, or null when the total is unknown or no floor is
     * above it (the top band is reached, so nothing is "needed").
     *
     * @param  list<array{total: string, family: string, level: string, reward: string}>  $bands
     */
    private function burstsNeeded(?int $total, array $bands): ?int
    {
        $next = $this->nextBurstThreshold($total, $bands);

        return ($next === null || $total === null) ? null : max(0, $next - $total);
    }

    /**
     * The tier words of the band a count label names (`family` + `level`, e.g. `Gold Lv1`), or null
     * when the label matches no band.
     *
     * BO-016: the countdown names the tier it counts toward, and both the tier's words and its edges
     * come from the same configured band rows, so the sentence cannot state a tier one band away from
     * the arithmetic it prints.
     *
     * @param  string|null  $bandLabel  a band's own `total` label (`10–12`, `13+`)
     * @param  list<array{total: string, family: string, level: string, reward: string}>  $bands
     */
    private function burstTierLabel(?string $bandLabel, array $bands): ?string
    {
        if ($bandLabel === null) {
            return null;
        }

        foreach ($bands as $band) {
            if ($band['total'] === $bandLabel) {
                // "gold hint"/"white hint" is the tier DESCRIPTION carried inside `reward`; the tier's
                // NAME is `family` + `level` (`Burning Spirit Lv1`). The sentence prints the family's
                // short tier word the way §1.8 does (`Gold Lv1`), which is the `level` prefixed by the
                // family's own skilled-tier adjective.
                $tier = $this->burstTierWord($band['family']);

                return $tier === null ? null : $tier.' '.$band['level'];
            }
        }

        return null;
    }

    /**
     * The short tier word a band family pays (`Ignited Spirit` -> `White`, `Burning Spirit` -> `Gold`),
     * or null for a family this map does not know.
     *
     * The gold/white naming is the config's own: the reward strings carry "white hint"/"gold hint" as the
     * tier description, and §1.8 reads the tiers as `Gold Lv1`/`Gold Lv3`. The family names are the
     * skills the bands award, so the map is by family and no band row is edited to satisfy it.
     */
    private function burstTierWord(string $family): ?string
    {
        return match ($family) {
            'Ignited Spirit' => 'White',
            'Burning Spirit' => 'Gold',
            default => null,
        };
    }

    /**
     * The band label whose floor is the given threshold (`13` -> `13+`), or null when no band floor
     * matches. `nextBurstThreshold()` answers the floor; this finds the band that owns it, so the tier
     * words are read from a band row rather than reconstructed from the number.
     *
     * @param  list<array{total: string, family: string, level: string, reward: string}>  $bands
     */
    private function burstBandLabelForFloor(?int $threshold, array $bands): ?string
    {
        if ($threshold === null) {
            return null;
        }

        foreach ($bands as $band) {
            if (preg_match('/^(\d+)/u', $band['total'], $matches) === 1 && (int) $matches[1] === $threshold) {
                return $band['total'];
            }
        }

        return null;
    }

    /**
     * Whether one band label (`4–6`, `13+`) contains a total. A label this parse does not recognise
     * contains nothing, which keeps the panel's absence rather than inventing a placement.
     */
    private function bandContains(string $total, int $count): bool
    {
        if (preg_match('/^(\d+)(?:–(\d+))?\+?$/u', $total, $matches) !== 1) {
            return false;
        }

        $low = (int) $matches[1];
        // The upper bound's group is optional and absent from `$matches` when the label is open-ended
        // (`13+`), which is what makes the band unbounded rather than empty.
        $high = isset($matches[2]) ? (int) $matches[2] : null;

        return $count >= $low && ($high === null || $count <= $high);
    }
}
