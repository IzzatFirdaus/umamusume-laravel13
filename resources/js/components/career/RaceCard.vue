<script setup lang="ts">
/*
 * One race on the Race Decision screen (SCREEN-011, `SCR-CAR-013`). A summary card, the brief's field
 * list, and a drawer holding the two actions the brief names.
 *
 * **Nothing here predicts the race.** There is no win figure, no percentage and no readiness band:
 * the brief's risk thresholds (`< 10`, `10-30`, `> 30`) are percentages, and race prediction is held
 * on `ADR-0016`, which is an open question rather than a permission. The readiness row prints `N/A`
 * with the reason, and the card carries no percent sign at all.
 *
 * **The drawer is a native `<dialog>` opened with `showModal()`.** That is the one place the platform
 * already gives a focus trap and Escape-to-close, so the keyboard behaviour the slice is accepted on
 * is the browser's rather than a hand-rolled one; what this component adds is the focus return to the
 * button that opened it. `design-2.0` §32 calls the surface a drawer and lists race details among the
 * things it is for; the mechanism is a modal dialog, chosen for the trap.
 *
 * **A mandatory race is an obligation, not a Goal.** `is_mandatory` is a career rule (the debut, the
 * qualifier, the semifinal, the scenario finals), and `79ffad5` withdrew it as the Goal pennant's
 * input because the client's red banner means this character's objective. The marker therefore says
 * "Mandatory", never "Goal".
 */
import AbsenceValue from '../AbsenceValue.vue';
import GoalMark from './GoalMark.vue';
import { useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref, watch } from 'vue';
import { useDialogLightDismiss } from '../../composables/useDialogLightDismiss';
import { BaseSelect } from '../Form';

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
    /**
     * This trainee's own objective for this race, as the fetched ladder states it, or absent.
     *
     * Optional because the planner and the decision screen share this card and only the decision path
     * composes it: a row without the key renders no mark, which is a different claim from a row whose
     * objective is unread (that one arrives with a line naming itself as unread).
     */
    goal?: string | null;
    is_special: boolean;
    facts: Fact[];
    detail_recorded: boolean;
    status: string | null;
    placement: string | null;
    fans_gain: number | null;
    grade_points: number | null;
}

const props = defineProps<{
    race: Race;
    readiness: { label: string; title: string };
    entry: { action: string; turns: { id: number; turn: number }[] };
    skipUrl: string;
    /**
     * Fold an undescribed race to one line. Only the planner asks for it.
     *
     * R2-12 is a planner-density finding: the calendar it prints is a whole career long, so a placeholder
     * row is one of twenty. The Race decision screen prints the one or two races at the turn being decided,
     * and `career-race-decision.spec.ts` holds that every refused field is on the page and reachable, not
     * behind a disclosure; folding there would trade a finding that was never made for a regression that
     * was tested against. So the shared card takes the instruction from its caller rather than deciding
     * for both screens, and this prop defaults to off.
     */
    foldUndescribed?: boolean;
}>();

const dialog = ref<HTMLDialogElement | null>(null);

// MWG F9: the backdrop-click fallback for engines without `closedby`.
useDialogLightDismiss(dialog);
const opener = ref<HTMLButtonElement | null>(null);

function open(): void {
    // `showModal()` gives the focus trap, the inert background and Escape-to-close; the browser
    // moves focus to the first focusable descendant itself.
    dialog.value?.showModal();
}

// Fires for Escape and for every other close, so one handler covers the focus return.
function closed(): void {
    opener.value?.focus();
}

const form = useForm({ turn_entry_id: '' });

// A refused enter answers in its own alert inside the drawer, and focus moves there rather than
// staying on the press target (WCAG 2.2 SC 3.3.1, the same idiom TrainingDetail's guided form owns).
const alertRef = ref<HTMLElement | null>(null);

watch(
    () => form.hasErrors,
    async (hasErrors: boolean) => {
        if (!hasErrors) {
            return;
        }

        await nextTick();
        alertRef.value?.focus();
    },
);

// The decision the screen exists for: enter the race. The run's own panel records the outcome.
function enter(): void {
    form
        .transform(() => ({
            entry_mode: 'calendar',
            race_catalog_slot_id: String(props.race.id),
            status: 'Entered',
            turn_entry_id: form.turn_entry_id === '' ? null : form.turn_entry_id,
        }))
        .post(props.entry.action, { preserveScroll: true });
}

const group = (n: number): string => n.toLocaleString('en-US');

// B-0.2: an outcome is a completed race with an optional placement. `TraineeGoal` derives progress
// from completed `race_entries`, so this is the write path that clears a goal the race satisfies.
const resultForm = useForm({ placement: '' });

function recordResult(): void {
    resultForm
        .transform(() => ({
            entry_mode: 'calendar',
            race_catalog_slot_id: String(props.race.id),
            status: 'Completed',
            placement: resultForm.placement === '' ? null : Number(resultForm.placement),
            turn_entry_id: form.turn_entry_id === '' ? null : form.turn_entry_id,
        }))
        .post(props.entry.action, { preserveScroll: true });
}

/**
 * Whether this card shows the ten-row fact grid or folds to one line (R2-12).
 *
 * The seeded calendar carries placeholder rows — Junior Make Debut, the URA Finals qualifiers — whose
 * distance, band and surface are null, and each of them printed ten labelled refusals. Five of the ten
 * are refused for every race, so a card with nothing else has said nothing about its race. The fold keeps
 * the gates, which are statements rather than refused figures, and the drawer still lists every fact: the
 * planner's wall became density, not a hidden field.
 *
 * `RaceFacts::describesRace()` owns the test for what the row's own columns say, and only the planner asks
 * for the fold; the Race decision screen prints one or two cards and its own spec holds that every refusal
 * is on the page.
 */
const folds = computed<boolean>(
    () => props.foldUndescribed === true && props.race.detail_recorded === false,
);
</script>

<template>
    <li class="card rounded-lg p-4">
        <!-- A slot rather than a prop, because the only caller that fills it is the planner's
             comparison picker (`RacePlanList.vue`), and a card with no selection control must render
             exactly as D10 left it. Unfilled, this contributes nothing. -->
        <slot name="select" />

        <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
            <h3 class="text-lg font-semibold text-ink-strong">{{ props.race.title }}</h3>
            <p class="flex flex-wrap items-baseline gap-x-2 text-xs text-ink-muted">
                <span v-if="props.race.is_mandatory" class="font-bold text-ink-strong">
                    <span aria-hidden="true">!</span> Mandatory
                </span>
                <span v-else-if="props.race.is_special" class="font-bold text-ink-strong">
                    <span aria-hidden="true">!</span> Special
                </span>
                <span v-if="props.race.tier !== null">{{ props.race.tier }}</span>
                <span>{{ props.race.year_label }}</span>
                <span v-if="props.race.turn !== null">Turn {{ props.race.turn }}</span>
            </p>
        </div>

        <!-- The catalogue's own gate, which is a quantity to work toward rather than a lock. -->
        <p v-if="props.race.fans_needed !== null" class="mt-2 text-sm text-ink">
            Fan gate: <span class="font-mono tabular-nums">{{ group(props.race.fans_needed) }}</span> fans.
        </p>
        <p v-if="props.race.maiden_gated" class="mt-1 text-sm text-ink">
            Maiden rule: this race opens only once the trainee has won one.
        </p>
        <!-- The trainee's own objective, which is a different fact from the calendar's obligation above
             and the gates beside it: `is_mandatory` is what every career owes, this is what her ladder
             asks. Printed with the same mark the race strip uses, and the word "Goal" carries it so the
             reading never depends on the colour alone. -->
        <p v-if="props.race.goal" class="mt-1 text-sm text-ink">
            <GoalMark :requirement="props.race.goal" />
        </p>

        <!-- What the run has already done about this slot, when it has done anything. -->
        <p v-if="props.race.status !== null" class="mt-2 text-sm text-ink">
            Recorded: <span class="font-semibold text-ink-strong">{{ props.race.status }}</span>
            <template v-if="props.race.placement !== null"> · {{ props.race.placement }}</template>
            <template v-if="props.race.fans_gain !== null"> · {{ group(props.race.fans_gain) }} fans</template>
            <template v-if="props.race.grade_points !== null"> · {{ group(props.race.grade_points) }} Result Points</template>
        </p>
        <!-- A-0.4 / B-0.4: a calendar race with no recorded entry is scheduled but not yet run. Derived
             from the slot + the absence of an entry, never stored as a status value. -->
        <p v-else class="mt-2 text-sm text-ink-muted">
            Scheduled, not yet run.
        </p>

        <dl v-if="!folds" class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1 text-sm @3xl:grid-cols-3">
            <div v-for="fact in props.race.facts" :key="fact.key" class="flex flex-col">
                <dt class="text-xs font-semibold uppercase tracking-wide text-ink-muted">{{ fact.label }}</dt>
                <dd class="text-ink-strong">
                    <AbsenceValue
                        v-if="fact.value === null && fact.title !== null"
                        :reason="fact.title"
                        compact
                    />
                    <span v-else :title="fact.title ?? undefined">{{ fact.value ?? 'N/A' }}</span>
                    <span v-if="fact.value !== null && fact.title !== null && fact.key !== 'distance_band'" class="mt-0.5 block text-xs text-ink-muted">{{ fact.title }}</span>
                </dd>
            </div>
        </dl>
        <p
            v-else
            class="mt-3 rounded-md border border-dashed border-rule bg-raised p-3 text-sm text-ink-muted"
            title="This catalogue row carries no distance, distance band, surface, fan gate or fan payout, so the grid below it would hold nothing but refusals. The facts that are refused for every race stay in the details."
        >
            Details not recorded for this race.
        </p>

        <button
            ref="opener"
            type="button"
            class="mt-3 inline-flex min-h-11 items-center rounded-md border-2 border-rule px-4 text-sm font-bold text-ink-strong"
            @click="open"
        >
            Details and actions for {{ props.race.title }}
        </button>

        <dialog
            ref="dialog"
            closedby="any"
            class="overlay-shadow ml-auto h-full max-h-none w-full max-w-md rounded-none border-l border-rule bg-page p-0 text-ink backdrop:bg-scrim"
            @close="closed"
        >
            <div class="flex h-full flex-col gap-4 overflow-y-auto p-4">
                <div class="flex items-baseline justify-between gap-3">
                    <h3 class="text-lg font-semibold text-ink-strong">{{ props.race.title }}</h3>
                    <button
                        type="button"
                        class="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-ink underline"
                        @click="dialog?.close()"
                    >
                        Close
                    </button>
                </div>

                <dl class="flex flex-col gap-2 text-sm">
                    <div v-for="fact in props.race.facts" :key="fact.key">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-ink-muted">{{ fact.label }}</dt>
                        <dd class="text-ink-strong">
                            <AbsenceValue
                                v-if="fact.value === null && fact.title !== null"
                                :reason="fact.title"
                                compact
                            />
                            <span v-else :title="fact.title ?? undefined">{{ fact.value ?? 'N/A' }}</span>
                            <span v-if="fact.value !== null && fact.title !== null" class="mt-0.5 block text-xs text-ink-muted">{{ fact.title }}</span>
                        </dd>
                    </div>
                </dl>

                <!-- The one figure the brief asks for that this tool must not state. -->
                <p class="rounded-md border border-rule bg-raised p-3 text-sm">
                    Readiness:
                    <span class="font-semibold text-ink-strong" :title="props.readiness.title">{{ props.readiness.label }}</span>
                </p>

                <form class="flex flex-col gap-3" @submit.prevent="enter">
                    <BaseSelect
                        v-if="props.entry.turns.length > 0"
                        v-model="form.turn_entry_id"
                        name="turn_entry_id"
                        label="Turn this race was run on (optional)"
                        :options="[{ value: '', label: 'not tied to a turn' }, ...props.entry.turns.map(turn => ({ value: String(turn.id), label: `Turn ${turn.turn}` }))]"
                    />

                    <!-- Every message the write refused with, not the first alone: the request can
                         refuse the title and the placement together, and fixing one at a time
                         re-submits blind to the other. The block takes focus so the refusal is the
                         next thing a keyboard Trainer meets. -->
                    <p
                        v-if="form.hasErrors"
                        ref="alertRef"
                        role="alert"
                        tabindex="-1"
                        class="rounded-md border border-risk bg-raised p-2 text-sm text-risk"
                    >
                        <span v-for="(message, key) in form.errors" :key="key" class="block">{{ message }}</span>
                    </p>

                    <div class="flex flex-wrap items-center gap-3">
                        <button
                            type="submit"
                            class="inline-flex min-h-11 items-center rounded-md primary-action-inset-border bg-primary-action px-5 text-sm font-bold text-on-primary-action disabled:opacity-60"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Entering…' : 'Enter Race' }}
                        </button>
                        <a :href="props.skipUrl" class="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-ink underline">
                            Skip for now
                        </a>
                    </div>

                    <p class="text-xs text-ink-muted">
                        Skip records nothing and returns to the Cockpit. A finish, a fan gain and a
                        placement are outcomes rather than decisions, so they are recorded below.
                    </p>
                </form>

                <!-- B-0.2: record the race as run, with its placement. A completed entry is what the
                     trainee's goals read, so this is the write path that clears them. -->
                <details class="rounded-md border border-rule bg-raised p-3">
                    <summary class="flex min-h-11 cursor-pointer items-center text-sm font-semibold text-ink-strong">
                        Record a result
                    </summary>
                    <form class="mt-2 flex flex-col gap-3" @submit.prevent="recordResult">
                        <BaseSelect
                            v-model="resultForm.placement"
                            name="placement"
                            label="Placement (optional)"
                            :options="[{ value: '', label: 'No placement' }, { value: '1', label: '1st' }, { value: '2', label: '2nd' }, { value: '3', label: '3rd' }, { value: '4', label: '4th' }, { value: '5', label: '5th' }]"
                        />
                        <p
                            v-if="resultForm.hasErrors"
                            role="alert"
                            class="rounded-md border border-risk bg-raised p-2 text-sm text-risk"
                        >
                            <span v-for="(message, key) in resultForm.errors" :key="key" class="block">{{ message }}</span>
                        </p>
                        <button
                            type="submit"
                            class="inline-flex min-h-11 items-center rounded-md border border-rule px-4 text-sm font-semibold text-ink disabled:opacity-60"
                            :disabled="resultForm.processing"
                        >
                            {{ resultForm.processing ? 'Recording…' : 'Record completed race' }}
                        </button>
                        <p class="text-xs text-ink-muted">
                            Records this race as run, with its placement. The trainee's goals are read
                            from completed races, so this is what clears them.
                        </p>
                    </form>
                </details>
            </div>
        </dialog>
    </li>
</template>
