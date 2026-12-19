<script setup lang="ts">
/*
 * The Race Decision, `SCR-CAR-013` (SCREEN-011, plan §8 D10). Whether and where to race, at the turn
 * being decided.
 *
 * Calendar entry, result and manual entry all append records. Share a pending guard
 * and keep each refusal with the form that submitted it.
 *
 * Every figure is a catalogue fact, an entered value, or a named absence. The brief's readiness band
 * and win figure are held on `ADR-0016` and print `N/A` with the reason.
 */
import { buttonClasses } from '../../components/Form/buttonStyles';
import CareerLayout from '../../layouts/CareerLayout.vue';
import PageHeader from '../../components/ui/PageHeader.vue';
import Note from '../../components/ui/Note.vue';
import AbsenceValue from '../../components/AbsenceValue.vue';
import type { Page } from '@inertiajs/core';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref, type Ref } from 'vue';
import { useImeSafeSubmit } from '../../composables/useImeSafeSubmit';
import { useVisitState } from '../../composables/useVisitState';
import { latestLoggedTurn } from '../../lib/career/turnDisplay';
import { isPoorFit } from '../../lib/raceSuitability';
import { BaseButton, BaseInput, BaseSelect } from '../../components/Form';

interface Fact {
    key: string;
    label: string;
    value: string | null;
    title: string | null;
}

interface Race {
    id: number;
    title: string;
    tier: string | null;
    year_label: string;
    turn: number | null;
    fans_needed: number | null;
    maiden_gated: boolean;
    is_mandatory: boolean;
    is_special: boolean;
    facts: Fact[];
    detail_recorded: boolean;
    status: string | null;
    placement: string | null;
    fans_gain: number | null;
    grade_points: number | null;
    surface: string | null;
    distance_label: string | null;
    distance_band: string | null;
    aptitude: { surface: string | null; distance: string | null; label: string };
    blocked_reason: string | null;
    payout: { tier: string; stat: number; sp: number; source: string; verified_at: string } | null;
}

const props = defineProps<{
    run: { id: number; trainee: string; trainee_ja: string | null; scenario_label: string; status_label: string; run_url: string; training_url: string; career_position: { year: number; month: number; phase: string; turn_index: number } | null };
    nextTurn: { year_label: string; turn: number; position_label: string } | null;
    races: Race[];
    deadlines: { id: number; title: string; year_label: string; turn: number | null; state: string; is_next: boolean; reached: boolean }[];
    readiness: { label: string; title: string };
    /**
     * N3.7: the recorded consecutive-race reading this run's own turn events carry — the chain, the
     * turn it was recorded on, and the server's sentence for either state. `chain: null` is the
     * absence, never a zero, and this page prints it rather than counting rest turns (D-270).
     */
    raceFatigue: { chain: number | null; turn: number | null; source: string };
    entry: { action: string; turns: { id: number; turn: number }[] };
    planner_url: string;
    empty: string | null;
    entry_mode: 'calendar' | 'manual';
    manual_slots: { id: number; title: string }[];
    manual_defaults: { month: string; half: string; tier: string; status: string };
    race_statuses: string[];
}>();

const { visiting, visitFailed } = useVisitState();

// The next obligation is the Level 1 item; the rest are context, so only one row is emphasised.
const nextDeadline = computed(() => props.deadlines.find((row) => row.is_next) ?? null);

// F2, plan §9.6 ruling 3: manual free-race entry. The branch is server-resolved (a query-string
// read, the same shape `RacePanel` uses), so switching is a navigation and this form can never
// submit the branch the page no longer shows. The form posts `entry_mode=manual` to
// `runs.races.store`, the route the calendar cards already use.
const modes = [
    { key: 'calendar', label: 'Calendar race' },
    { key: 'manual', label: 'Race not on the calendar' },
];

function switchMode(key: string): void {
    router.get(window.location.pathname, { entry_mode: key }, { preserveState: true, preserveScroll: true });
}

const manualForm = useForm({
    title: '',
    month: props.manual_defaults.month,
    half: props.manual_defaults.half,
    tier: props.manual_defaults.tier,
    // The form records a race that was run, so its selected outcome says so; `NotOffered` stays in
    // the list for a race the Trainer decided against (R7-58).
    status: props.manual_defaults.status,
    placement: '',
    fans_gain: '',
    turn_entry_id: '',
    objective_index: '',
});

// A refused manual write answers in its own alert, and focus moves there rather than being left on
// the press target below the fold (WCAG 2.2 SC 3.3.1, the idiom TrainingDetail's guided form owns).
const alertRef = ref<HTMLElement | null>(null);

const initialManual = manualForm.data();

function feedback(target: Ref<HTMLElement | null>, uncertain: () => void) {
    const focus = () => {
        void nextTick(() => {
            const alert = target.value;
            const details = alert?.closest('details');
            if (details) details.open = true;
            alert?.focus();
        });
    };
    const interrupt = (): false => {
        uncertain();
        focus();
        return false;
    };
    return { preserveScroll: true, onError: focus, onNetworkError: interrupt, onHttpException: interrupt, onCancel: interrupt, unconfirmed: interrupt };
}

// Validate the response before the shared layout announces its flash. Only the
// race status belongs to this visit. Keep every other server message intact.
function checkReceipt(matches: (data: typeof props) => boolean) {
    const run = props.run.id;
    return (page: Page) => {
        if (page.component !== 'Career/RaceDecision' || page.props.flash?.status !== 'Race recorded.') return;
        const data = page.props as unknown as typeof props;
        if (data.run?.id !== run || !matches(data) || Object.keys(page.props.errors ?? {}).length) {
            page.props.flash = { ...page.props.flash, status: null };
        }
    };
}

const uncertainMessage = 'Race not confirmed. Check the race history before trying again.';

// The calendar branch answers the same way. Its Enter button and its alert are both above the fold,
// but a refusal that leaves focus on the button tells a screen-reader user nothing moved and shows
// them no reason; the sentence at the foot of the page announces, which is not the same as focus
// (AUD-20261102-002 F-01).
const enterAlertRef = ref<HTMLElement | null>(null);

// Post only what the manual branch renders, the way only rendered inputs submitted: the manual path
// prohibits `scenario_slot_id` and the Form Request refuses circles without a team-race slot.
manualForm.transform((data) => ({
    entry_mode: 'manual',
    title: data.title,
    month: data.month,
    half: data.half,
    tier: data.tier,
    status: data.status,
    placement: data.placement,
    fans_gain: data.fans_gain,
    turn_entry_id: data.turn_entry_id,
    objective_index: data.objective_index,
}));

const monthOptions = Array.from({ length: 12 }, (_, i) => String(i + 1));

function submitManual(): void {
    if (writing.value) return;
    const title = manualForm.title.trim();
    const previous = new Set(props.manual_slots.map(slot => slot.id));
    const uncertain = () => manualForm.setError('title', uncertainMessage);
    manualForm.clearErrors();
    const { unconfirmed, ...response } = feedback(alertRef, uncertain);
    manualForm.post(props.entry.action, {
        ...response,
        // A manual slot alone is scenario-wide and cannot confirm this write.
        onBeforeUpdate: checkReceipt(data => data.manual_slots?.some(slot => !previous.has(slot.id) && slot.title === title)),
        onSuccess: page => {
            if (page.props.flash?.status === 'Race recorded.') Object.assign(manualForm, initialManual);
            else unconfirmed();
        },
    });
}

/*
 * The HFW's race decision: one table of the races this turn offers, one selected race's detail, and
 * one commit. Entering is the same calendar write RaceCard's drawer posts; recording a result stays
 * available in a disclosure because it is how a completed race clears an objective.
 */
const selectedId = ref<number | null>(
    (props.races.find((race) => race.blocked_reason === null) ?? props.races[0])?.id ?? null,
);

const selected = computed(() => props.races.find((race) => race.id === selectedId.value) ?? null);

const selectRace = (id: number): void => {
    if (writing.value || id === selectedId.value) return;
    if (selectedId.value !== null) drafts.set(selectedId.value, { placement: resultForm.placement, errors: { ...resultForm.errors } });
    resultForm.clearErrors();
    const draft = drafts.get(id);
    resultForm.placement = draft?.placement ?? '';
    if (draft) resultForm.setError(draft.errors);
    selectedId.value = id;
};

const trainingUrl = computed(() => props.run.training_url);

// The turn an undo would remove: the run's latest logged turn, falling back to the position it stands
// at for a snapshot with nothing logged. This screen used to read `nextTurn.turn`, which is the turn
// number *within its year* (19 for a career standing at turn 67), so the label named a turn the run
// never had (R7-27).
const undoableTurn = computed(() =>
    latestLoggedTurn({ turnEntries: props.entry.turns, career_position: props.run.career_position }),
);

const enterForm = useForm({ turn_entry_id: '' });

// Both the calendar row and the action bar write through the same pending form.
const enterFormFor = (race: Race | null): void => {
    if (!race || race.blocked_reason !== null || writing.value) return;
    enterForm.clearErrors();
    const { unconfirmed, ...response } = feedback(enterAlertRef, () => enterForm.setError('turn_entry_id', uncertainMessage));

    enterForm
        .transform(() => ({
            entry_mode: 'calendar',
            race_catalog_slot_id: String(race.id),
            status: 'Entered',
            turn_entry_id: null,
        }))
        .post(props.entry.action, {
            ...response,
            onBeforeUpdate: checkReceipt(data => data.races?.some(row => row.id === race.id && row.status === 'Entered')),
            onSuccess: page => {
                if (page.props.flash?.status !== 'Race recorded.') unconfirmed();
            },
        });
};

/*
 * IME-safe submission on both race write forms. The result form's title is free text and the manual
 * "race not on the calendar" form takes a free-text title and tier, so a composing Enter would record
 * the race before the value was finished. The manual form was missed when this guard was first wired:
 * it sits inside a collapsed `<details>`, which made it read as out of scope, but a disclosure is one
 * keystroke from a free-text field and the submit path is identical.
 */
const resultFormElement = ref<HTMLFormElement | null>(null);
const manualFormElement = ref<HTMLFormElement | null>(null);
useImeSafeSubmit(resultFormElement);
useImeSafeSubmit(manualFormElement);

const resultForm = useForm({ placement: '' as string | number });
const resultAlert = ref<HTMLElement | null>(null);
const drafts = new Map<number, { placement: string | number; errors: typeof resultForm.errors }>();
const submittedTitle = ref('');
const writing = computed(() => manualForm.processing || resultForm.processing || enterForm.processing);

const recordResult = (): void => {
    if (writing.value || selected.value === null) {
        return;
    }

    const id = selected.value.id;
    submittedTitle.value = selected.value.title;
    const placement = String(resultForm.placement);
    const uncertain = () => resultForm.setError('placement', uncertainMessage);
    const { unconfirmed, ...response } = feedback(resultAlert, uncertain);
    resultForm.clearErrors();
    resultForm
        .transform(() => ({
            entry_mode: 'calendar',
            race_catalog_slot_id: String(id),
            status: 'Completed',
            placement: resultForm.placement,
        }))
        .post(props.entry.action, {
            ...response,
            onBeforeUpdate: checkReceipt(data => {
                const row = data.races?.find(race => race.id === id);
                if (row?.status !== 'Completed') return false;
                if (!placement) return row.placement === 'no placement';
                // RaceEntry::placementOrdinal() returns a canonical English ordinal.
                // A matching numeric prefix alone cannot confirm the submitted result.
                const rank = Number(placement);
                if (!Number.isInteger(rank) || rank < 1 || rank > 99) return false;
                const suffix = rank >= 11 && rank <= 13 ? 'th' : (['th', 'st', 'nd', 'rd'][rank % 10] ?? 'th');
                return row.placement === `${rank}${suffix}`;
            }),
            onSuccess: page => {
                if (page.props.flash?.status === 'Race recorded.') {
                    drafts.delete(id);
                    resultForm.placement = '';
                } else {
                    unconfirmed();
                }
            },
        });
};

const aptitudePill = (race: Race): string => {
    const letter = race.aptitude.distance ?? race.aptitude.surface ?? 'N/A';

    return letter;
};

/*
 * UX-17: a grade of C or below on either axis is a poor fit for this trainee, and the row says so
 * where the Enter button lives. The chip is muted on purpose (design-2.0 §17: a caution is a word, not
 * an alarm), Enter stays enabled — the choice is the Trainer's — and an absent letter reads as a gap,
 * not a judgement.
 */
const poorFitChip = (race: Race): { text: string; title: string } | null => {
    const distance = race.aptitude.distance;
    const surface = race.aptitude.surface;

    if (isPoorFit(distance)) {
        return {
            text: 'Poor fit',
            title: `${props.run.trainee}'s distance aptitude is ${distance} on this race's distance.`,
        };
    }

    if (isPoorFit(surface)) {
        return {
            text: 'Poor fit',
            title: `${props.run.trainee}'s surface aptitude is ${surface} on this race's surface.`,
        };
    }

    return null;
};

</script>

<template>
    <CareerLayout
        :trainee="props.run.trainee"
        :scenario-label="props.run.scenario_label"
        :status-label="props.run.status_label"
        :position="props.nextTurn?.position_label ?? null"
        :run-url="props.run.run_url"
        current="races"
    >
        <Head :title="'Race decision: ' + props.run.trainee" />

        <template #head>
            <PageHeader
                eyebrow="Race decision"
                title="Enter a race or train instead"
                description="Races pay fans, Skill Points and stat gains; a training turn usually pays more stats. Pick the race, or train this turn on the Training screen."
            >
                <template #actions>
                    <a
                        :href="props.run.run_url"
                        class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:text-ink-strong"
                    >Back to cockpit</a>
                </template>
            </PageHeader>
        </template>

        <p v-if="visiting" role="status" class="mb-3 text-sm text-ink-muted">Loading…</p>
        <p v-if="visitFailed && !manualForm.hasErrors && !resultForm.hasErrors && !enterForm.hasErrors" role="alert" class="mb-3 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk">
            The request was interrupted. Check the race history before trying again.
        </p>

        <div class="grid gap-3.5 g-side">
            <section class="card" aria-labelledby="available-heading">
                <h2 id="available-heading">Available this turn</h2>
                <p class="sub">
                    The calendar's races at this turn. Every row states the grade, the surface and the
                    distance band, and the trainee's own letter for that axis.
                </p>

                <p v-if="props.races.length === 0" class="mt-2 text-sm text-ink">
                    {{ props.empty ?? 'No race is scheduled on this turn.' }}
                </p>

                <table v-else class="t mt-2 w-full border-collapse text-sm">
                    <thead>
                        <tr>
                            <th scope="col" class="text-left">Race</th>
                            <th scope="col" class="text-left">Grade</th>
                            <th scope="col" class="text-left">Surface · distance · aptitude</th>
                            <th scope="col" class="text-right">Fans needed</th>
                            <th scope="col" class="text-right">Skill Pt</th>
                            <th scope="col" class="text-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="race in props.races"
                            :key="race.id"
                            :class="race.id === selectedId ? 'is-current bg-green-tint' : ''"
                            class="cursor-pointer border-b border-rule-soft"
                            @click="selectRace(race.id)"
                        >
                            <td class="py-2 pr-3">
                                <button type="button" class="min-h-11 text-left font-bold underline" :aria-pressed="race.id === selectedId" :disabled="writing" @click.stop="selectRace(race.id)">{{ race.title }}</button>
                                <span
                                    v-if="race.distance_label"
                                    class="block text-xs text-ink-muted"
                                >{{ race.distance_label }}</span>
                                <span v-if="race.is_mandatory" class="ml-1 rounded bg-brand-accent-soft px-1.5 py-0.5 text-[10px] font-bold text-brand-accent-ink">Mandatory</span>
                            </td>
                            <td class="py-2 pr-3">{{ race.tier ?? 'N/A' }}</td>
                            <td class="py-2 pr-3" :title="race.aptitude.label">
                                {{ race.surface ?? 'Surface not recorded' }} · {{ race.distance_band ?? 'band not recorded' }}
                                <span class="pill pill-neutral ml-1 align-[1px]">{{ aptitudePill(race) }}</span>
                                <span class="sr-only">, the race's aptitude letter for this distance and surface</span>
                                <!-- UX-17: the poor-fit chip states the grade it rests on, muted, never
                                     danger; Enter stays enabled below, because the choice stays the
                                     Trainer's. -->
                                <span
                                    v-if="poorFitChip(race) !== null"
                                    class="ml-1 rounded bg-raised px-1.5 py-0.5 align-[1px] text-[10px] font-semibold text-ink"
                                    :title="poorFitChip(race)!.title"
                                >{{ poorFitChip(race)!.text }}</span>
                            </td>
                            <td class="py-2 pr-3 text-right font-mono">
                                <template v-if="race.fans_needed !== null">{{ race.fans_needed }}</template>
                                <AbsenceValue
                                    v-else
                                    class="font-mono"
                                    compact
                                    reason="No fan requirement is published for this race"
                                />
                            </td>
                            <td class="py-2 pr-3 text-right font-mono">
                                <template v-if="race.payout !== null">+{{ race.payout.sp }}</template>
                                <AbsenceValue
                                    v-else
                                    class="font-mono"
                                    compact
                                    reason="No Skill Point payout is published for this race"
                                />
                            </td>
                            <td class="py-2 text-right">
                                <button
                                    v-if="race.blocked_reason === null"
                                    type="button"
                                    class="btn btn-primary btn-sm min-h-11" :class="buttonClasses('secondary', 'sm')"
                                    :disabled="writing"
                                    @click.stop="enterFormFor(race)"
                                >{{ enterForm.processing ? 'Entering…' : 'Enter' }}</button>
                                <template v-else>
                                    <button
                                        type="button"
                                        class="btn btn-sm min-h-11" :class="buttonClasses('secondary', 'sm')"
                                        disabled
                                        :title="race.blocked_reason"
                                    >{{ race.maiden_gated ? 'Maiden lock not cleared' : 'Blocked' }}</button>
                                    <!-- The reason was title-only: a Trainer on a touch device, or reading
                                         with a screen reader, never saw why the door is shut.
                                         (AUD-20261102-002 F-03) -->
                                    <span class="mt-1 block text-xs text-ink-muted">{{ race.blocked_reason }}</span>
                                </template>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <div class="grid min-w-0 content-start gap-3.5">
                <p v-if="!selected && resultForm.hasErrors" ref="resultAlert" role="alert" tabindex="-1" class="rounded-md border border-risk bg-raised p-3 text-sm text-risk">
                    {{ submittedTitle }} is no longer listed. Placement entered {{ resultForm.placement || 'N/A' }}.
                    <span v-for="(message, key) in resultForm.errors" :key="key" class="block">{{ message }}</span>
                </p>
                <section v-if="selected !== null" class="card" aria-labelledby="race-detail-heading">
                    <h2 id="race-detail-heading">{{ selected.title }}</h2>

                    <div class="mt-2 grid gap-2.5 g-2">
                        <div class="tile"><div class="k">Grade</div><div class="v">{{ selected.tier ?? 'N/A' }}</div></div>
                        <div class="tile"><div class="k">Distance</div><div class="v font-mono">{{ selected.distance_label ?? 'N/A' }}</div></div>
                        <div class="tile"><div class="k">Aptitude</div><div class="v text-sm">{{ selected.aptitude.label }}</div></div>
                        <div class="tile"><div class="k">Skill Points</div><div class="v font-mono">{{ selected.payout ? '+' + selected.payout.sp : 'N/A' }}</div></div>
                    </div>

                    <p class="mt-3 text-[10px] font-extrabold uppercase tracking-[0.06em] text-ink-muted">Placement payouts</p>
                    <table class="t mt-1 w-full border-collapse text-sm">
                        <thead>
                            <tr>
                                <th scope="col" class="text-left">Placement</th>
                                <th scope="col" class="text-right">Skill Pt</th>
                                <th scope="col" class="text-right">Stat</th>
                                <th scope="col" class="text-right">Fans</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="is-current">
                                <td><b>1st</b></td>
                                <td class="text-right font-mono">
                                    <template v-if="selected.payout !== null"><b>{{ selected.payout.sp }}</b></template>
                                    <AbsenceValue v-else class="font-mono" compact reason="No Skill Point payout is published for this race" />
                                </td>
                                <td class="text-right font-mono">
                                    <template v-if="selected.payout !== null">+{{ selected.payout.stat }}</template>
                                    <AbsenceValue v-else class="font-mono" compact reason="No stat gain is published for this race" />
                                </td>
                                <td class="text-right font-mono">scales</td>
                            </tr>
                            <tr>
                                <td>2nd</td>
                                <td class="text-right font-mono"><AbsenceValue class="font-mono" compact reason="Only the winner's payout is published" /></td>
                                <td class="text-right font-mono"><AbsenceValue class="font-mono" compact reason="Only the winner's payout is published" /></td>
                                <td class="text-right font-mono">scales</td>
                            </tr>
                            <tr>
                                <td>3rd</td>
                                <td class="text-right font-mono"><AbsenceValue class="font-mono" compact reason="Only the winner's payout is published" /></td>
                                <td class="text-right font-mono"><AbsenceValue class="font-mono" compact reason="Only the winner's payout is published" /></td>
                                <td class="text-right font-mono">scales</td>
                            </tr>
                        </tbody>
                    </table>

                    <Note class="mt-2.5">
                        <b>Only the 1st-place figure is sourced.</b> A first-place finish at 0 Race Bonus pays
                        G1 +10 stat / +45 SP, G2-G3 +8 / +35 and OP-Pre-OP +5 / +30; Trackblazer pays the same
                        stat at a lower SP. Second and third are <b>not published</b>, so those cells stay blank
                        rather than extrapolated.
                    </Note>
                    <Note class="mt-2">
                        The 34-percent Race Bonus breakpoint is the one the guide names for URA Finale and
                        Unity Cup; the 50-percent row is Trackblazer's. A planner must print the payout the
                        client shows rather than recompute it.
                    </Note>

                    <details class="mt-3">
                        <summary class="flex min-h-11 cursor-pointer items-center text-sm font-semibold text-ink-strong">Record the result of this race</summary>
                        <form ref="resultFormElement" class="mt-2 flex flex-wrap items-end gap-3" @submit.prevent="recordResult">
                            <label class="flex flex-col gap-1">
                                <span class="text-xs text-ink-muted">Placement</span>
                                <BaseInput id="race-result-placement" :disabled="writing" v-model="resultForm.placement" type="number" name="placement" min="1" max="99" />
                            </label>
                            <BaseButton type="submit" variant="primary" :disabled="writing">
                                {{ resultForm.processing ? 'Recording…' : 'Record result' }}
                            </BaseButton>
                            <p v-if="resultForm.hasErrors" ref="resultAlert" role="alert" tabindex="-1" class="w-full rounded-md border border-risk bg-raised p-2 text-sm text-risk">
                                <span v-for="(message, key) in resultForm.errors" :key="key" class="block">{{ message }}</span>
                            </p>
                        </form>
                    </details>
                </section>

                <section class="card" aria-labelledby="consecutive-heading">
                    <h2 id="consecutive-heading">Consecutive races</h2>
                    <p class="text-[12.5px] text-ink-muted">
                        Races in a row raise the failure risk. Trackblazer publishes the odds; URA Finale and
                        Unity Cup do not, so this screen states the count and not a probability.
                    </p>
                    <!-- N3.7 (TECH-013/014 row 4): the reading the run's own turn events carry. `chain`
                         is the count the Trainer entered and `turn` is where they entered it; `source` is
                         the server's sentence for either state. This cell printed a fixed "not recorded"
                         while the server was already shipping the reading, so a recorded chain was hidden
                         and an absent one was stated without its reason. Nothing here derives a count from
                         rest turns (D-270) and nothing here predicts the race. -->
                    <div class="srow mt-2">
                        <span class="k">Races in a row so far</span>
                        <span v-if="props.raceFatigue.chain !== null" class="v font-mono">
                            {{ props.raceFatigue.chain }}
                            <span v-if="props.raceFatigue.turn !== null" class="font-sans text-xs text-ink-muted">recorded on turn {{ props.raceFatigue.turn }}</span>
                        </span>
                        <AbsenceValue v-else class="font-mono" compact :reason="props.raceFatigue.source" />
                    </div>
                    <!-- The reading's own sentence, printed once: the absent branch carries it as the
                         disclosure's reason above, so it is not repeated here. -->
                    <p v-if="props.raceFatigue.chain !== null" class="mt-1 text-xs text-ink-muted">{{ props.raceFatigue.source }}</p>
                    <Note class="mt-2">
                        No probability is printed for this scenario. Inventing one would be the "score" the app
                        is forbidden to add.
                    </Note>
                </section>

                <p
                    v-if="enterForm.hasErrors"
                    ref="enterAlertRef"
                    role="alert"
                    tabindex="-1"
                    class="rounded-md border border-risk bg-raised p-2 text-sm text-risk"
                >
                    <span v-for="(message, key) in enterForm.errors" :key="key" class="block">{{ message }}</span>
                </p>

                <div class="savebar race-actions" :class="{ 'has-refusal': enterForm.hasErrors || resultForm.hasErrors }">
                    <span class="dirty" role="status">
                        {{ selected !== null ? selected.title + ' selected' : 'No race chosen' }}
                    </span>
                    <button type="button" class="btn btn-quiet min-h-11" :class="buttonClasses('ghost', 'sm')" disabled title="Undo is not available in this build; this screen proposes one.">Undo turn {{ undoableTurn }}</button>
                    <a :href="trainingUrl" class="btn min-h-11 inline-flex items-center" :class="buttonClasses('secondary', 'sm')" title="Opens Training for this turn; no turn or race is recorded">Train instead</a>
                    <button
                        type="button"
                        class="btn btn-primary min-h-11" :class="buttonClasses('primary', 'sm')"
                        :disabled="selected === null || selected.blocked_reason !== null || writing"
                        @click="enterFormFor(selected)"
                    >{{ enterForm.processing ? 'Entering…' : 'Enter a race' }}</button>
                </div>
            </div>
        </div>

        <!-- HFW OVERRIDE (manual race): the wireframe draws only calendar races; the app can record a
             free race that no calendar row holds. It stays available, collapsed. -->
        <details class="card mt-4">
            <summary class="flex min-h-11 cursor-pointer items-center text-sm font-semibold text-ink-strong">Race not on the calendar</summary>
            <form ref="manualFormElement" class="mt-3 grid max-w-3xl grid-cols-2 gap-3 text-sm @4xl:grid-cols-3" :aria-busy="manualForm.processing" @submit.prevent="submitManual">
                <label class="flex flex-col gap-1">
                    <span class="text-ink-muted">Race title *</span>
                    <BaseInput :disabled="writing" v-model="manualForm.title" type="text" name="title" required maxlength="255" placeholder="e.g. Practice Race" />
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-ink-muted">Month *</span>
                    <BaseSelect :disabled="writing" v-model="manualForm.month" name="month" required :options="monthOptions.map(month => ({ value: month, label: month }))" />
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-ink-muted">Half *</span>
                    <BaseSelect :disabled="writing" v-model="manualForm.half" name="half" required :options="[{ value: '', label: 'select' }, { value: 'Early', label: 'Early' }, { value: 'Late', label: 'Late' }]" />
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-ink-muted">Tier (optional)</span>
                    <BaseInput :disabled="writing" v-model="manualForm.tier" type="text" name="tier" maxlength="10" />
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-ink-muted">Outcome</span>
                    <BaseSelect :disabled="writing" v-model="manualForm.status" name="status" :options="props.race_statuses.map(status => ({ value: status, label: status }))" />
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-ink-muted">Placement</span>
                    <BaseInput :disabled="writing" v-model="manualForm.placement" type="number" name="placement" min="1" max="99" />
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-ink-muted">Fans gained</span>
                    <BaseInput :disabled="writing" v-model="manualForm.fans_gain" type="number" name="fans_gain" min="0" />
                </label>
                <div class="flex items-end">
                    <BaseButton type="submit" variant="primary" :disabled="writing">
                        {{ manualForm.processing ? 'Saving…' : 'Record race' }}
                    </BaseButton>
                </div>
                <p v-if="manualForm.hasErrors" ref="alertRef" role="alert" tabindex="-1" class="rounded-md border border-risk bg-raised p-2 text-sm text-risk @4xl:col-span-3">
                    <span v-for="(message, key) in manualForm.errors" :key="key" class="block">{{ message }}</span>
                </p>
            </form>
        </details>


    </CareerLayout>
</template>

<style scoped>
/* A wrapped sticky bar can cover both the focused refusal and the calendar at high zoom. */
.savebar.race-actions.has-refusal {
    position: static;
}

@media (max-height: 28rem) {
    .savebar.race-actions {
        position: static;
    }
}
</style>
