<script setup lang="ts">
/*
 * One skill row on the Skills Planner (plan §8 D13). Shared by the Required, Available and Learned
 * groups: the state word lives on the group's heading and its glyph, so a row never has to repeat
 * either. What a row prints is the skill's own facts, its stored base price, the raw conditions the
 * source states, and the fit cells - matches, does not match, not recorded - which compare nothing
 * the repository cannot source (PRD OQ-5 keeps style unclaimed).
 *
 * The move buttons are the only edit; when `movable` is false they do not render, and the reorder
 * itself lives in the page that owns the list order.
 *
 * P2: hint level dropdown emits `hint` event with the selected level (1-5, or null to clear).
 * Offered only for skills in the run's pool (game's rule: form's unique+innate+awakening + acquired event).
 * No-cost pool skills keep the selector with the "no published cost" caption; no "hints do not apply" copy.
 */
import AbsenceValue from '../AbsenceValue.vue';
import { computed, nextTick, ref } from 'vue';
import { langOf } from '../../domain/skillDisplay';

interface FitCell {
    key: string;
    label: string;
    state: 'matches' | 'mismatch' | 'unrecorded';
    title: string | null;
}

const props = defineProps<{
    row: {
        id: number | null;
        name: string;
        name_ja: string | null;
        is_unique: boolean;
        sp_cost: number | null;
        cost?: number | null;
        source?: string | null;
        catalog_gap?: boolean;
        conflict?: string | null;
        recorded: { status: string; turn: number | null; current_level: number | null; hint_level: number | null } | null;
        conditions: string | null;
        fit: FitCell[];
        note: string | null;
        in_pool: boolean;
    };
    position: number;
    count: number;
    movable: boolean;
    hintPending?: boolean;
    hintError?: string | null;
}>();

const emit = defineEmits<{ move: [delta: number]; level: [value: string]; hint: [value: number | null] }>();

function onLevel(event: Event): void {
    emit('level', (event.target as HTMLInputElement).value);
}

function onHint(event: Event): void {
    const value = (event.target as HTMLSelectElement).value;
    emit('hint', value === '' ? null : Number(value));
}

const FIT_WORDS: Record<FitCell['state'], string> = {
    matches: 'Matches',
    mismatch: 'Does not match',
    unrecorded: 'Not recorded',
};

const fitDetails = computed(() => props.row.fit.filter((cell) => cell.title !== null));

const atTop = computed(() => props.position === 1);
const atBottom = computed(() => props.position === props.count);

const upButton = ref<HTMLButtonElement | null>(null);
const downButton = ref<HTMLButtonElement | null>(null);

async function move(delta: number): Promise<void> {
    emit('move', delta);
    await nextTick();

    // The pressed button may have become the end of the list the move ran into, and a disabled
    // control cannot hold focus, so the keyboard path follows to its counterpart instead of
    // stranding on the page.
    const pressed = delta === -1 ? upButton.value : downButton.value;

    if (pressed !== null && !pressed.disabled) {
        pressed.focus();

        return;
    }

    (delta === -1 ? downButton.value : upButton.value)?.focus();
}
</script>

<template>
    <li class="card p-3">
        <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
            <h4 class="text-lg font-semibold text-ink-strong">
                {{ props.row.name }}
                <!-- R7-88: the Japanese name is not client vocabulary, so the rule is not "never show it" --
                     it is "never let it read as part of the English name". `ml-1` spaced it and left the
                     two run together everywhere text is read rather than seen, exactly as R7-54's
                     `Rice Showerライスシャワー` did. Parenthesised markup keeps them distinct while
                     leaving the English name the one a Trainer reads first. -->
                <span v-if="props.row.name_ja !== null" class="font-normal text-ink-muted">
                    (<span :lang="langOf(props.row.name_ja) ?? undefined">{{ props.row.name_ja }}</span>)
                </span>
                <span
                    v-if="props.row.is_unique"
                    class="ml-1 rounded-full bg-sunken px-2 py-0.5 text-xs font-normal text-ink-strong"
                >✦ Unique <span class="font-normal text-ink-muted">· from the source's class code</span></span>
            </h4>
            <p class="font-mono text-xs tabular-nums text-ink-muted">
                <span v-if="props.row.sp_cost === null">N/A SP <span class="font-sans text-ink-muted">· the source publishes no cost</span></span>
                <template v-else>{{ props.row.sp_cost }} SP base</template>
            </p>
        </div>

        <p v-if="props.row.recorded !== null" class="mt-1 text-xs text-ink-muted">
            Recorded: {{ props.row.recorded.status }}
            <template v-if="props.row.recorded.turn !== null"> on turn {{ props.row.recorded.turn }}</template>
        </p>
        <p v-if="props.row.source" class="mt-1 text-xs text-ink-muted">Observed in career report {{ props.row.source }}.</p>
        <p v-if="props.row.conflict" class="mt-1 text-xs text-ink-muted">{{ props.row.conflict }}</p>
        <p v-if="props.row.catalog_gap" class="mt-1 text-xs text-ink-muted">This observed variant is not linked in the catalog and is read-only.</p>
        <p v-if="props.row.recorded?.status !== 'Acquired' && props.row.cost !== undefined" class="mt-1 text-xs text-ink-muted">
            Learn cost:
            <AbsenceValue
                v-if="props.row.cost === null"
                compact
                reason="No learn cost is recorded."
            />
            <template v-else>{{ props.row.cost }} SP</template>
        </p>

<!-- ADR-0029 D4: the level an acquired skill reached in this run, 1..6. Hint levels are a
         support-card fact and are not this row's. -->
        <label
            v-if="props.row.id !== null && props.row.recorded !== null && props.row.recorded.status === 'Acquired'"
            class="mt-1 flex items-center gap-2 text-xs text-ink-muted"
        >
            <span>Level</span>
            <input
                type="number"
                min="1"
                max="6"
                class="min-h-11 w-20 rounded-md border border-rule bg-raised px-2 text-sm text-ink"
                :value="props.row.recorded.current_level ?? ''"
                :aria-label="`Level for ${props.row.name}`"
                @change="onLevel"
            />
            <span>of 6</span>
        </label>

        <!-- P2: Hint level selector — offered only for skills in the run's pool (game's rule).
             No-cost pool skills keep the selector with the "no published cost" caption;
             no "hints do not apply" copy. Skills outside the pool show no selector. -->
        <label
            v-if="props.row.id !== null && props.row.recorded !== null && props.row.in_pool"
            class="mt-1 flex flex-wrap items-center gap-2 text-xs text-ink-muted"
        >
            <span>Hint level</span>
            <select
                class="min-h-11 w-44 max-w-full rounded-md border border-rule bg-raised px-2 text-sm text-ink"
                :disabled="props.hintPending"
                :value="props.row.recorded.hint_level ?? ''"
                :aria-label="`Hint level for ${props.row.name}`"
                @change="onHint"
            >
                <option value="">Not recorded</option>
                <option value="1">Lvl 1 (10% off)</option>
                <option value="2">Lvl 2 (20% off)</option>
                <option value="3">Lvl 3 (30% off)</option>
                <option value="4">Lvl 4 (35% off)</option>
                <option value="5">Lvl Max (40% off)</option>
            </select>
        </label>
        <p v-if="props.hintError" role="alert" class="mt-2 text-sm text-risk">{{ props.hintError }}</p>
        <p
            v-if="props.row.recorded !== null && props.row.in_pool && props.row.sp_cost === null"
            class="mt-1 text-xs text-ink-muted"
        >
            Hint level: N/A <span class="text-ink-muted">· no published cost</span>
        </p>
        <p
            v-else-if="props.row.recorded !== null && !props.row.in_pool"
            class="mt-1 text-xs text-ink-muted"
        >
            Hint level: N/A <span class="text-ink-muted">· not in this run's pool</span>
        </p>

        <!-- The conditions are engine expressions a Trainer reads only when asking what gates a skill,
             so they sit behind a disclosure rather than in every row's scan line (plan 4.5). The
             `<code>` keeps the wrap classes that stop a long expression pushing the page sideways
             (A-94), and the summary keeps the native marker so the open/closed state stays visible. -->
        <details v-if="props.row.conditions !== null" class="mt-1 min-w-0 text-xs text-ink-muted">
            <summary class="min-h-11 cursor-pointer">Conditions</summary>
            <p class="mt-1 break-words">
                Conditions as the source states them: <code class="break-words whitespace-normal text-ink">{{ props.row.conditions }}</code>
            </p>
        </details>

        <dl class="mt-2 grid min-w-0 grid-cols-2 gap-x-4 gap-y-1 text-xs @3xl:grid-cols-4">
            <div v-for="cell in props.row.fit" :key="cell.key" class="flex min-w-0 flex-col">
                <dt class="font-semibold uppercase tracking-wide text-ink-muted">{{ cell.label }}</dt>
                <dd class="min-w-0 break-words text-ink-strong">{{ FIT_WORDS[cell.state] }}</dd>
            </div>
        </dl>

        <!-- Fit explanations come from the server and belong behind one row-level disclosure. -->
        <details v-if="fitDetails.length > 0" class="mt-1 min-w-0 text-xs text-ink-muted">
            <summary class="min-h-11 cursor-pointer">Why these fit cells</summary>
            <dl class="mt-1 grid min-w-0 grid-cols-2 gap-x-4 gap-y-1">
                <div v-for="cell in fitDetails" :key="cell.key" class="flex min-w-0 flex-col">
                    <dt class="font-semibold uppercase tracking-wide text-ink-muted">{{ cell.label }}</dt>
                    <dd class="min-w-0 break-words text-ink">
                        {{ FIT_WORDS[cell.state] }}: {{ cell.title }}
                    </dd>
                </div>
            </dl>
        </details>

        <p v-if="props.row.note !== null" class="card mt-2 p-2 text-xs text-ink">
            {{ props.row.note }}
        </p>

        <div v-if="props.movable" class="mt-2 flex flex-wrap items-center gap-2">
            <button
                ref="upButton"
                type="button"
                class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 text-sm font-semibold text-ink disabled:opacity-40"
                :disabled="atTop"
                :aria-label="`Move ${props.row.name} up, position ${props.position} of ${props.count}`"
                @click="move(-1)"
            >
                Move up
            </button>
            <button
                ref="downButton"
                type="button"
                class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 text-sm font-semibold text-ink disabled:opacity-40"
                :disabled="atBottom"
                :aria-label="`Move ${props.row.name} down, position ${props.position} of ${props.count}`"
                @click="move(1)"
            >
                Move down
            </button>
            <span v-if="atTop || atBottom" class="text-xs text-ink-muted">{{ atTop ? 'First in the plan' : 'Last in the plan' }}</span>
        </div>
    </li>
</template>
