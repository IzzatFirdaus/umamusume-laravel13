<script setup lang="ts">
/*
 * The Career Timeline, `SCR-CAR-017` (SCREEN-018, plan §8 D14). A read screen that flattens the
 * run's turns, races and events into one ordered rail. No new write route; every value on the page
 * comes from data the existing routes already own.
 *
 * **Page pattern is `Career/RaceDecision.vue`'s**: `CareerLayout`, `<Head title>` and the `#title`
 * slot, page-level loading and error states. Filter chips are local state and remove nothing from
 * the server payload.
 *
 * Props contract is declared locally: TypeScript 7 ships no `lib/typescript.js` for
 * `@vue/compiler-sfc` to load (plan §11).
 */
import CareerLayout from '../../layouts/CareerLayout.vue';
import PageHeader from '../../components/ui/PageHeader.vue';
import Note from '../../components/ui/Note.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';
import { useVisitState } from '../../composables/useVisitState';
import { latestLoggedTurn } from '../../lib/career/turnDisplay';
import Sparkline from '../../components/ui/Sparkline.vue';
import AbsenceValue from '../../components/AbsenceValue.vue';
import CareerReferencePanel, { type CareerReferencePayload } from '../../components/career/CareerReferencePanel.vue';
import { careerResultAvailable, RESULT_UNAVAILABLE_REASON } from '../../lib/career/resultAvailability';

const props = defineProps<{
    run: {
        id: number;
        trainee: string;
        trainee_ja: string | null;
        scenario_label: string;
        status: string;
        status_label: string;
        /** The run's stored position, where it has one: the undo label's fallback (R7-32). */
        career_position: { turn_index: number } | null;
        run_url: string;
        cockpit_url: string;
    };
    origin: { year_label: string; month_label: string; turn: number; imported: boolean } | null;
    entries: {
        key: string;
        kind: string;
        kind_label: string;
        glyph: '●' | '◉' | '○' | '×';
        turn: number | null;
        action_label: string;
        before: Record<string, number | null> | null;
        /**
         * `R6-12`: this row's own Energy reading, resolved by `TurnEntry::energyReading()`. Null on an
         * event or race row, which records no reading; never borrowed from a neighbouring turn.
         */
        energy_reading: { kind: 'exact' | 'band' | 'none'; value: number | null; band: string | null; text: string | null } | null;
        expected: Record<string, number | null> | null;
        actual: Record<string, number | null> | null;
        mood: string | null;
        result: string;
        evidence_title?: string | null;
        date_basis?: string;
        corrected: boolean;
        correction_id: string | null;
        /**
         * `ADR-0027` D-1c: the rows this turn's live row supersedes, when the correction was appended
         * rather than written in place. Empty for an in-place edit, which keeps no prior values: the
         * tool never held them, so the disclosure has nothing honest to print.
         */
        revisions?: {
            id: number;
            stats: Record<string, number | null>;
            energy_reading: { kind: 'exact' | 'band' | 'none'; value: number | null; band: string | null; text: string | null };
            mood: string | null;
            recorded_at: string | null;
        }[];
        decision_url: string;
        /** `C6b.2`: the turn-correction door. Turn rows carry it; race and event rows do not. */
        edit_url?: string;
        position: string;
    }[];
    filters: { available: string[]; active: string[] };
    empty: string | null;
    /** DM-1: `CareerCalendar::TURNS_PER_CAREER` (strictly 72). The finale sits outside it. */
    total_turns: number;
    /** The scenario's finale as `FinaleReader::forRun()` carries it, or null when the calendar has no row. */
    finale: { reached: boolean; outcome: string | null; placement: string | null; turn: number | null; label: string } | null;
    /**
     * `CareerReference::forRun()` as the controller passes it (ADR-0038's optional-interface rule:
     * the page renders what it is given and states the absence otherwise, rather than requiring a
     * key a controller on this branch does not yet ship). `CareerReferencePanel` owns the fallback
     * sentence, so an absent prop and a null payload both read as "no published reference", which
     * is the same fact.
     */
    reference?: CareerReferencePayload | null;
}>();

const { visiting, visitFailed, visitOutcome } = useVisitState();

// Filter state is local-only: the rail is a presentation over an already-fetched list.
const activeKinds = ref<string[]>([]);

const toggleKind = (label: string): void => {
    if (activeKinds.value.includes(label)) {
        activeKinds.value = activeKinds.value.filter((existing) => existing !== label);
    } else {
        activeKinds.value = [...activeKinds.value, label];
    }
};

const filterCount = computed(() => activeKinds.value.length);
const visibleCount = computed(() =>
    props.entries.filter((entry) => activeKinds.value.length === 0 || activeKinds.value.includes(entry.kind_label)).length,
);

/**
 * The counts the HFW's strip prints, read off the payload rather than re-queried. Turns recorded is
 * the career's own denominator (`DM-1`), so a half-logged career reads as what it is.
 */
const recordedTurns = computed(() => props.entries.filter((entry) => entry.kind === 'turn').length);
const raceCount = computed(() => props.entries.filter((entry) => entry.kind === 'race').length);
const eventCount = computed(() => props.entries.filter((entry) => entry.kind === 'event').length);


// The HFW's filters are two selects over the already-fetched list; both reset the page.
const kindFilter = ref('');
const yearFilter = ref('');
const page = ref(1);
const PAGE_SIZE = 15;

const kindOptions = computed(() => [...new Set(props.entries.map((entry) => entry.kind_label))].sort());

const yearOptions = computed(() => {
    const years = new Set<string>();
    for (const entry of props.entries) {
        const head = entry.position.split(' · ')[0];
        if (head !== 'After the grid' && head !== 'Date not recorded') {
            years.add(head);
        }
    }

    return [...years];
});

const filteredEntries = computed(() =>
    props.entries.filter((entry) => {
        const kindOk = kindFilter.value === '' || entry.kind_label === kindFilter.value;
        const yearOk = yearFilter.value === '' || entry.position.startsWith(yearFilter.value);

        return kindOk && yearOk;
    }),
);

const pageCount = computed(() => Math.max(1, Math.ceil(filteredEntries.value.length / PAGE_SIZE)));
const visibleEntries = computed(() => filteredEntries.value.slice((page.value - 1) * PAGE_SIZE, page.value * PAGE_SIZE));

const clearFilters = (): void => {
    kindFilter.value = '';
    yearFilter.value = '';
    page.value = 1;
};

/**
 * `R6-12`: the row's own reading, not a key the server never sends.
 *
 * The absence rule is the model's (`energyReading()` returns `text: null` when there is nothing to
 * print). A recorded `exact` zero is a reading, so the absence `title` keys on this returning null,
 * never on `kind === 'none'`.
 */
const energyText = (entry: { energy_reading: { text: string | null } | null }): string | null =>
    entry.energy_reading?.text ?? null;
const spOf = (entry: { actual: Record<string, number | null> | null }): number | null => entry.actual?.sp ?? null;

const energySeries = computed(() =>
    props.entries
        .map((entry) => entry.energy_reading?.value)
        .filter((value): value is number => value !== null),
);

/**
 * `ADR-0027` D-1c. One row per turn, so a correction is a mark on the row it replaced, never a second
 * turn. The title says which shape of correction this is: an appended pair discloses its prior reading
 * below, an in-place edit keeps none because the tool never held it.
 */
const revisionTitle = (entry: { revisions?: unknown[] }): string =>
    entry.revisions !== undefined && entry.revisions.length > 0
        ? 'Corrected. The reading it replaced is listed beneath.'
        : 'Corrected in place. The tool kept no record of the reading it replaced.';

/** The prior reading's own date, so the disclosure is anchored to a time rather than a turn number. */
const revisionDate = (revision: { recorded_at: string | null }): string => {
    if (revision.recorded_at === null) {
        return '';
    }

    const recorded = new Date(revision.recorded_at);

    return Number.isNaN(recorded.getTime())
        ? ''
        : ` on ${recorded.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' })}`;
};

// The turn an undo would remove: the run's latest logged turn, from the same derivation the Events
// and Inheritance forms prefill with. The rail used to take its own maximum across every entry, so
// the label answered "how far does this rail reach" rather than "which turn is the run's last"
// (R7-27, R7-32).
/**
 * The turn an undo would remove, from the rail's TURN rows only.
 *
 * `props.entries` is every kind the rail carries — turn, race, event, purchase. Feeding the whole list
 * to `latestLoggedTurn` happens to give the same number today, because every non-turn row borrows a
 * turn that a turn row already holds; it is still the wrong input, and a race logged against a turn the
 * run never recorded would move the undo label to a turn that is not in the log.
 */
const undoableTurn = computed(() =>
    latestLoggedTurn({
        turnEntries: props.entries.flatMap((entry) => entry.kind === 'turn' && entry.turn !== null ? [{ turn: entry.turn }] : []),
        career_position: props.run.career_position,
    }),
);
const resultUrl = computed(() => props.run.cockpit_url.replace(/\/cockpit$/, '/result'));
const resultAvailable = computed<boolean>(() => careerResultAvailable(props.run.status));

const phaseCount = (head: string): number => props.entries.filter((entry) => entry.position.startsWith(head)).length;

const recordHeading = ref<HTMLElement | null>(null);
function movePage(target: number) {
    page.value = Math.max(1, Math.min(pageCount.value, target));
    void nextTick(() => recordHeading.value?.focus());
}

function readings(stats: Record<string, number | null>) {
    return ['Speed', 'Stamina', 'Power', 'Guts', 'Wit', 'Fans']
        .map(label => label + ' ' + (stats[label.toLowerCase()] ?? 'N/A')).join(' · ');
}

/**
 * Walk-8 E-22: `Senior Year · 1 entries` printed the plural for a count of one. One word per
 * count, used by the phase summaries and the record footer alike so the two cannot drift.
 */
const entryWord = (count: number): string => (count === 1 ? 'entry' : 'entries');

const finaleText = computed(() => {
    if (props.finale === null) {
        return 'No finale row';
    }

    if (!props.finale.reached) {
        return 'Not reached';
    }

    return props.finale.outcome === null ? 'Reached, not recorded' : [props.finale.outcome, props.finale.placement].filter(Boolean).join(' · ');
});
</script>

<template>
    <CareerLayout
        :trainee="props.run.trainee"
        :scenario-label="props.run.scenario_label"
        :status="props.run.status"
        :status-label="props.run.status_label"
        :run-url="props.run.run_url"
        current="timeline"
    >
        <Head :title="'Career timeline: ' + props.run.trainee" />
        <template #head>
            <PageHeader
                eyebrow="Career timeline"
                title="Every logged turn, race and event"
                :description="props.run.trainee + '\u2019s ' + props.run.scenario_label + ' career, in order. ' + props.entries.length + ' ' + entryWord(props.entries.length) + '. Imported and inferred history carries its source alongside recorded turns.'"
            >
                <template #actions>
                    <a
                        v-if="resultAvailable"
                        :href="resultUrl"
                        class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:text-ink-strong"
                    >Career result</a>
                    <span v-else class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink-muted">
                        Career result: {{ RESULT_UNAVAILABLE_REASON }}
                    </span>
                    <!-- R7-21 on this screen too: the title says the build has no undo, so the control
                         must not invite a click. `RaceDecision.vue` and `TrainingDetail.vue` both carry
                         the binding; this was the third instance of the same control without it. -->
                    <button
                        type="button"
                        class="btn btn-quiet min-h-11"
                        disabled
                        title="The build has no undo; this screen proposes one."
                    >
                        Undo turn {{ undoableTurn }}
                    </button>
                    <Link href="/training-runs" class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:text-ink-strong">All careers</Link>
                </template>
            </PageHeader>
        </template>

        <p v-if="visiting" role="status" class="mb-3 text-sm text-ink-muted">Loading…</p>
        <p v-if="visitFailed && visitOutcome === 'unknown'" role="alert" class="mb-3 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk">
            That screen did not load. Try again.
        </p>

        <!-- Published reference sits above the rail: it is background the Trainer reads before the
             career's own record, and it never claims the career did any of it. -->
        <CareerReferencePanel :reference="props.reference ?? null" />

        <div class="mt-3.5 grid gap-3.5 g-4">
            <div class="card"><div class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Turns recorded</div><div class="font-mono text-kpi font-extrabold text-ink-strong">{{ recordedTurns }}</div></div>
            <div class="card"><div class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Races entered</div><div class="font-mono text-kpi font-extrabold text-ink-strong">{{ raceCount }}</div></div>
            <div class="card"><div class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Events</div><div class="font-mono text-kpi font-extrabold text-ink-strong">{{ eventCount }}</div></div>
            <div class="card"><div class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Finale</div><div class="text-sm font-extrabold text-ink-strong">{{ finaleText }}</div></div>
        </div>

        <div class="mt-3.5 flex flex-wrap items-end gap-2.5">
            <label class="flex flex-col gap-1">
                <span class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Kind</span>
                <select v-model="kindFilter" name="kind" class="min-h-11 rounded-md border border-rule bg-raised px-2 text-sm" @change="page = 1">
                    <option value="">All entries</option>
                    <option v-for="kind in kindOptions" :key="kind" :value="kind">{{ kind }}</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Year</span>
                <select v-model="yearFilter" name="year" class="min-h-11 rounded-md border border-rule bg-raised px-2 text-sm" @change="page = 1">
                    <option value="">All years</option>
                    <option v-for="year in yearOptions" :key="year" :value="year">{{ year }}</option>
                </select>
            </label>
            <button type="button" class="btn btn-quiet min-h-11" @click="clearFilters">Clear</button>
        </div>

        <section class="card mt-3" aria-labelledby="timeline-record-heading">
            <h2 id="timeline-record-heading" ref="recordHeading" tabindex="-1">
                The record <span v-if="pageCount > 1" class="text-sm font-medium text-ink-muted">· Page {{ page }} of {{ pageCount }}</span>
            </h2>
            <p v-if="props.entries.length === 0" class="mt-1 text-sm text-ink">{{ props.empty }}</p>
            <p v-else-if="filteredEntries.length === 0" role="status" class="mt-1 text-sm text-ink">No entry matches those filters.</p>
            <template v-else>
                <div class="overflow-x-auto" role="region" tabindex="0" aria-label="Turn log, scrollable">
                    <table class="t w-full min-w-[44rem] border-collapse text-sm">
                        <thead>
                            <tr><th class="text-right">Turn</th><th class="text-left">Position</th><th class="text-left">Kind</th><th class="text-left">What happened</th><th class="text-right">Energy</th><th class="text-right">SP</th><th class="text-right">Momentum</th></tr>
                        </thead>
                        <tbody>
                            <template v-for="entry in visibleEntries" :key="entry.key">
                            <tr :class="entry.corrected ? 'is-current bg-green-tint' : ''" class="border-b border-rule-soft">
                                <td class="py-2 pr-3 text-right font-mono" :title="entry.date_basis">
                                    <AbsenceValue
                                        v-if="entry.turn === null"
                                        compact
                                        reason="This entry has no recorded turn or calendar date."
                                    />
                                    <template v-else>{{ entry.turn }}</template>
                                </td>
                                <td class="py-2 pr-3" :title="entry.date_basis">{{ entry.position }}</td>
                                <td class="py-2 pr-3">
                                    {{ entry.kind_label }}
                                    <!-- `ADR-0027` D-1c: the correction marks the row it replaced, and
                                         names how many prior readings the history still holds. -->
                                    <span
                                        v-if="entry.corrected"
                                        class="ml-1.5 inline-flex items-center rounded-full border border-rule px-1.5 text-xs font-extrabold text-ink-strong"
                                        :title="revisionTitle(entry)"
                                        data-corrected="true"
                                    >Updated</span>
                                </td>
                                <td class="py-2 pr-3">
                                    <b>{{ entry.action_label }}</b> <span class="text-ink-muted" :title="entry.evidence_title ?? undefined">· {{ entry.result }}</span>
                                    <p v-if="entry.corrected && entry.actual" class="mt-1 text-xs text-ink">{{ readings(entry.actual) }}</p>
                                    <!-- `C6b.2`: the turn-correction door, reached from the row it corrects.
                                         The house 44px target (`DESIGN.md` §12; the spec's own
                                         `main a, main button` sweep): `inline-flex min-h-11
                                         items-center` like every other door. -->
                                    <a
                                        v-if="entry.edit_url"
                                        :href="entry.edit_url"
                                        class="ml-2 inline-flex min-h-11 items-center whitespace-nowrap text-xs text-ink-strong underline"
                                    >Edit turn {{ entry.turn }}</a>
                                </td>
                                <td class="py-2 pr-3 text-right font-mono">
                                    <AbsenceValue
                                        v-if="energyText(entry) === null"
                                        compact
                                        reason="This turn recorded no energy reading."
                                    />
                                    <template v-else>{{ energyText(entry) }}</template>
                                </td>
                                <td class="py-2 pr-3 text-right font-mono">
                                    <AbsenceValue
                                        v-if="spOf(entry) === null"
                                        compact
                                        reason="This turn recorded no skill-point figure."
                                    />
                                    <template v-else>{{ spOf(entry) }}</template>
                                </td>
                                <td class="py-2 pr-3 text-right">
                                    <Sparkline :values="energySeries" :width="64" :height="16" />
                                </td>
                            </tr>
                            <!-- The superseded reading, disclosed under the row that replaced it rather
                                 than printed as a turn of its own: one turn is one row (ADR-0027). -->
                            <tr
                                v-for="revision in entry.revisions ?? []"
                                :key="`${entry.key}-rev-${revision.id}`"
                                class="border-b border-rule-soft bg-raised/60 text-ink-muted"
                                :data-revision-of="entry.turn"
                            >
                                <td class="py-1.5 pr-3 text-right font-mono">{{ entry.turn }}</td>
                                <td class="py-1.5 pr-3">{{ entry.position }}</td>
                                <td class="py-1.5 pr-3">Superseded</td>
                                <td class="py-1.5 pr-3">
                                    Earlier reading, kept as recorded{{ revisionDate(revision) }}.
                                    <p class="mt-1 text-xs text-ink">Revision #{{ revision.id }} · {{ readings(revision.stats) }}</p>
                                </td>
                                <td class="py-1.5 pr-3 text-right font-mono">{{ revision.energy_reading?.text ?? 'N/A' }}</td>
                                <td class="py-1.5 pr-3 text-right font-mono">{{ revision.stats.sp ?? 'N/A' }}</td>
                                <td class="py-1.5 pr-3"></td>
                            </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-sm">
                    <span class="text-ink-muted" role="status">
                        {{ filteredEntries.length }} {{ entryWord(filteredEntries.length) }} · showing
                        {{ (page - 1) * PAGE_SIZE + 1 }}-{{ (page - 1) * PAGE_SIZE + visibleEntries.length }}
                    </span>
                    <div class="flex gap-2">
                        <button type="button" class="btn btn-sm min-h-11" :disabled="page <= 1" @click="movePage(page - 1)">Previous</button>
                        <button type="button" class="btn btn-sm min-h-11" :disabled="page >= pageCount" @click="movePage(page + 1)">Next</button>
                    </div>
                </div>
            </template>
            <Note class="mt-2.5">
                Turn rows carry recorded readings. Unlinked races use their calendar date; reconstructed goals use
                their deadline and state whether clearance is reported or inferred. These rows add no historical stats,
                SP spending, exact placements, or rewards. In these rows, an N/A is "not recorded", never zero.
            </Note>
        </section>

        <!-- D10: phase counts are a non-interactive summary, not disclosures. The year filter above
             narrows the record table itself; these rows only count what the loaded record holds. -->
        <section class="card mt-3.5" aria-labelledby="timeline-phase-heading">
            <h2 id="timeline-phase-heading">Phase grouping</h2>
            <p class="sub">How the loaded record divides by career phase. Use the Year filter above to narrow the table.</p>
            <ul class="mt-2 space-y-1 text-sm">
                <li class="flex flex-wrap items-baseline gap-x-2">
                    <span class="font-extrabold text-ink-strong">Junior Year · {{ phaseCount('Junior') }} {{ entryWord(phaseCount('Junior')) }}</span>
                    <span class="text-xs text-ink-muted">Turns 1-24. Duration unknown for most entries; the Debut race is the one dated obligation.</span>
                </li>
                <li class="font-extrabold text-ink-strong">Classic Year · {{ phaseCount('Classic') }} {{ entryWord(phaseCount('Classic')) }}</li>
                <li class="font-extrabold text-ink-strong">Senior Year · {{ phaseCount('Senior') }} {{ entryWord(phaseCount('Senior')) }}</li>
                <li class="font-extrabold text-ink-strong">After the grid · finale block ({{ phaseCount('After the grid') }})</li>
            </ul>
        </section>
    </CareerLayout>
</template>
