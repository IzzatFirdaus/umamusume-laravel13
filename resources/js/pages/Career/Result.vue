<script setup lang="ts">
/*
 * The Career Result, `SCR-CAR-018` (SCREEN-019, plan §8 D15). What a finished career adds up to:
 * the final build against its targets, the race history, and the scenario's objectives.
 *
 * **Read-only, and it records nothing.** There is no form here and no write route. It does open the door to
 * Save Veteran (`SCREEN-020`, D16), which is where the one write a finished career gets is entered; this
 * screen reads the career and files nothing itself.
 *
 * **Sections render only for a Completed run.** `Active` and `Retired` are two different absences
 * with two different doors: an active career goes back to the Cockpit, where its next turn is
 * decided; a retired one came here by a status change and was never finished, so the screen says
 * so and offers the Timeline instead — inviting a turn decision would be a door onto a question
 * that no longer exists.
 *
 * Props contract is declared locally: TypeScript 7 ships no `lib/typescript.js` for
 * `@vue/compiler-sfc` to load (plan §11).
 */
import CareerLayout from '../../layouts/CareerLayout.vue';
import Note from '../../components/ui/Note.vue';
import AptitudeBadge from '../../components/AptitudeBadge.vue';
import ProvenanceBadge from '../../components/ProvenanceBadge.vue';
import AbsenceValue from '../../components/AbsenceValue.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useVisitState } from '../../composables/useVisitState';

interface StatRow {
    key: string;
    label: string;
    current: number | null;
    target: number | null;
    deficit: number | null;
    deficit_title: string | null;
    cap: number | null;
}

const props = defineProps<{
    run: {
        id: number;
        trainee: string;
        trainee_ja: string | null;
        status: string;
        status_label: string;
        scenario_label: string;
        run_url: string;
        cockpit_url: string;
        timeline_url: string;
    };
    build: {
        stats: StatRow[];
        target: { purpose_label: string; distance: string; surface: string; style: string } | null;
        skills: {
            learned: { id: number; name: string; name_ja: string | null; turn_acquired: number | null }[];
            not_learned: number;
            empty: string | null;
        };
        aptitudes: { key: string; label: string; letter: string | null }[];
    };
    races: {
        counts: Record<string, number>;
        rows: { id: number; title: string; tier: string | null; placement: string | null; turn: number | null }[];
        empty: string | null;
    };
    finale_state: {
        reached: boolean;
        outcome: string | null;
        placement: string | null;
        turn: number | null;
        label: string;
    } | null;
    /** The last turn's three stored readings, for the lead strip. Null is "not recorded", never zero. */
    headline: { turn: number | null; sp: number | null; energy: number | null; fans: number | null };
    /**
     * The one sentence about how this career actually ended, compared against the published figure for
     * the distance it was built for. Null when the finale was not won or no Stamina reading exists.
     */
    finding: { text: string; source: string } | null;
    scenario: {
        composed: boolean;
        notice: string | null;
        periods: { index: number; name: string; required: number; earned: number | null; unpriced: number }[];
        earned: number | null;
        unpriced: number;
        unassigned: number;
        rewards: string | null;
    };
    save_veteran: { available: boolean; reason: string; url: string; veteran_url: string | null };
    ruleset: { value: null; title: string };
    empty: { reason: string; message: string } | null;
    /** Independent Training (§1.1.7): the idle-mode completion, null for a normal career. */
    independent: {
        policy_label: string;
        result: {
            stat_gains: Record<string, number>;
            fans: number;
            sashes: number;
            skill_hints: number[];
        } | null;
    } | null;
}>();

const { visiting, visitFailed, visitOutcome } = useVisitState();

const statValue = (value: number | null): string => (value === null ? 'N/A' : String(value));

// The one derived figure the slice ships, and it is the advisor's own subtraction. Null is a real
// state here (no target entered, or no turn logged) and never a zero.
const deficitValue = (stat: StatRow): string => (stat.deficit === null ? 'N/A' : String(stat.deficit));

const countOf = (key: string): number => props.races.counts[key] ?? 0;

/**
 * The download door, off the run's own URL.
 *
 * `GET /training-runs/{run}/export/{format}` exists (`routes/web.php`, `runs.export`) and serves
 * `csv` and `json`; the payload does not carry it, and adding a prop for it would be a controller
 * change this layout slice is not entitled to make.
 *
 * `run_url` is `route('runs.cockpit', $run)` (`ResultController:187`), NOT the record URL — it ends
 * in `/cockpit`. So the export path is derived by dropping that one segment, which is the same
 * run-scoped base `timeline_url` and `cockpit_url` hang off.
 */
const exportUrl = (format: 'csv' | 'json'): string =>
    `${props.run.run_url.replace(/\/cockpit$/, '')}/export/${format}`;

/**
 * The finale's own state in one phrase, for the accented tile: the outcome and placing when the run
 * recorded them, "reached, not recorded" when the block arrived without an entry, and the absence
 * when the career never got there or the scenario declares no finale row.
 */
const finaleHeadline = computed<string>(() => {
    if (props.finale_state === null) {
        return 'No finale row';
    }

    if (!props.finale_state.reached) {
        return 'Not reached';
    }

    if (props.finale_state.outcome === null) {
        return 'Reached, not recorded';
    }

    return [props.finale_state.outcome, props.finale_state.placement].filter((part) => part !== null).join(' · ');
});

/** The cap bar's width. No cap means no bar rather than a denominator of zero. */
const statPct = (stat: StatRow): number => {
    if (stat.current === null || stat.cap === null || stat.cap <= 0) {
        return 0;
    }

    return Math.min(100, Math.round((stat.current / stat.cap) * 100));
};

const readiness = computed(() => {
    const speed = props.build.stats.find((stat) => stat.key === 'Speed')?.current ?? null;
    const stamina = props.build.stats.find((stat) => stat.key === 'Stamina')?.current ?? null;

    const verdict = (value: number | null, guide: number): { text: string; tone: string } => {
        if (value === null) {
            return { text: 'not recorded', tone: 'pill-neutral' };
        }

        if (value >= guide) {
            return { text: value + ' · met', tone: 'pill-positive' };
        }

        if (value >= guide * 0.9) {
            return { text: value + ' · close', tone: 'pill-caution' };
        }

        return { text: value + ' · short', tone: 'pill-neutral' };
    };

    return [
        { label: 'Speed against "around 800, or an A rank"', ...verdict(speed, 800) },
        { label: 'Stamina against 600 (Medium)', ...verdict(stamina, 600) },
        { label: 'Finale itself', text: finaleHeadline.value, tone: 'pill-neutral' },
    ];
});

const bankable = [
    { factor: 'Basic ability · Speed', title: 'Grade held on ADR-0020 §3: no column records a Spark grade at bank time.' },
    { factor: 'Aptitude · Turf', title: 'Grade held on ADR-0020 §3: the aptitude letter is recorded, its Spark grade is not.' },
    { factor: 'Unique skill', title: 'Grade held on ADR-0020 §3: the unique skill is recorded, its Spark grade is not.' },
];

</script>

<template>
    <CareerLayout
        :trainee="props.run.trainee"
        :scenario-label="props.run.scenario_label"
        :status-label="props.run.status_label"
        :status="props.run.status"
        :run-url="props.run.run_url"
        :current="'result'"
    >
        <Head :title="`Career result: ${props.run.trainee}`" />
        <template #title>{{ props.run.trainee }} · {{ props.run.scenario_label }}</template>

        <p v-if="visiting" role="status" class="mb-4 text-sm text-ink-muted">Loading…</p>
        <p v-if="visitFailed && visitOutcome === 'unknown'" role="alert" class="mb-4 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk">
            That screen did not load. Try again.
        </p>

        <!-- The two unfinished states. Different absences, different doors: only the Active career
             has a turn left to decide, so only it points at the Cockpit. -->
        <section
            v-if="props.empty !== null"
            aria-labelledby="result-empty-heading"
            class="rounded-md border border-dashed border-rule bg-raised p-4"
        >
            <h2 id="result-empty-heading" class="text-lg font-semibold text-ink-strong">
                {{ props.empty.reason === 'retired' ? 'This career was retired' : 'This career is still running' }}
            </h2>
            <p class="mt-1 max-w-3xl text-sm text-ink">{{ props.empty.message }}</p>
            <div class="mt-3 flex flex-wrap gap-2">
                <a
                    v-if="props.empty.reason === 'active'"
                    :href="props.run.cockpit_url"
                    class="inline-flex min-h-11 items-center rounded-md primary-action-inset-border bg-primary-action px-4 font-semibold text-on-primary-action"
                >Back to the Cockpit</a>
                <a
                    :href="props.run.timeline_url"
                    class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out"
                >Career Timeline</a>
                <!-- D11: one Cockpit door. The Active career already has its primary Back to the
                     Cockpit link above; a retired career has none and keeps this read door. -->
                <a
                    v-if="props.empty.reason === 'retired'"
                    :href="props.run.run_url"
                    class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out"
                >Cockpit</a>
            </div>
        </section>

        <template v-else>
            <!-- Independent Training (§1.1.7): the idle mode's own completion. The six limits ride as
                 fixed copy so a Trainer sees what the run did not do. -->
            <section
                v-if="props.independent !== null"
                aria-labelledby="result-indep-heading"
                class="mt-4 rounded-md border border-rule bg-panel p-4"
            >
                <h2 id="result-indep-heading" class="text-lg font-semibold text-ink-strong">Independent Training complete</h2>
                <p class="mt-1 text-sm text-ink">
                    Ran as an idle session, {{ props.independent.policy_label }} policy.
                    <template v-if="props.independent.result">
                        Fans earned <span class="font-mono tabular-nums">{{ props.independent.result.fans.toLocaleString() }}</span>,
                        winner's sashes <span class="font-mono tabular-nums">{{ props.independent.result.sashes }}</span>.
                    </template>
                </p>
                <p class="mt-2 text-xs text-ink-muted">
                    An idle session awards no race trophies, unlocks no Winning Live or Gallery content, is
                    not viewable for Career events or concerts, does not advance skills that evolve off rest
                    counts, and ignores the growth-rate row for base stats.
                </p>
            </section>

            <!-- Leads with the outcome and the final totals, then the one finding worth printing.
                 No aggregate: four facts, and the accented tile is the finale's own state rather
                 than a grade computed from the rest. -->
            <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
                <p class="max-w-3xl text-sm text-ink">
                    {{ props.run.status_label }} · <span class="font-mono">Turn {{ props.headline.turn ?? 'N/A' }}</span>
                    · {{ props.finale_state?.label ?? 'No finale row' }} {{ props.finale_state?.placement ?? '' }}.
                    Deficits use your build target. No overall grade or career score is calculated.
                </p>
                <div class="flex flex-wrap gap-2">
                    <a :href="props.run.timeline_url" class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:text-ink-strong">Open the timeline</a>
                    <a v-if="props.save_veteran.available" :href="props.save_veteran.url" class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:bg-sunken">Bank as a veteran</a>
                    <span v-else class="inline-flex min-h-11 items-center rounded-md border border-rule px-4 text-sm text-ink-muted" :title="props.save_veteran.reason">Bank as a veteran</span>
                </div>
            </div>

            <section aria-labelledby="result-headline-heading" class="mt-4">
                <h2 id="result-headline-heading" class="sr-only">How this career ended</h2>
                <!-- The HFW's KPI strip (`result.html` `.tiles.g-4`): four facts, and the finale's own
                     state is the accented one because it is the run's outcome rather than a computed
                     grade. The previous strip hand-rolled `grid-cols-2 min-[1081px]:grid-cols-4` and
                     marked the accent with `border-l-4`, which is a rule edge doing an accent's job
                     (UI-7) and a crossing that fires at 1081px where the primitive fires at 845. -->
                <dl class="tiles g-4 mt-1">
                    <div class="tile border-l-4 border-l-brand-accent-ink">
                        <dt class="k">Finale</dt>
                        <dd class="v">
                            {{ finaleHeadline }}
                            <!-- Inside the `dd`, not beside it: a `<p>` sibling of `dt`/`dd` breaks the
                                 definition list's content model (WCAG 1.3.1) and axe fails the page on
                                 `definition-list`. `TrainingCard.vue` states the same ruling. -->
                            <p class="mt-0.5 text-xs font-normal text-ink-muted">
                                {{ props.finale_state === null ? 'This scenario declares no finale row' : props.finale_state.label }}
                            </p>
                        </dd>
                    </div>
                    <div class="tile">
                        <dt class="k">Final turn</dt>
                        <dd class="v font-mono tabular-nums">
                            {{ props.headline.turn === null ? 'Not recorded' : props.headline.turn }}
                        </dd>
                    </div>
                    <div class="tile">
                        <dt class="k">Races won</dt>
                        <dd class="v font-mono tabular-nums">
                            {{ countOf('wins') }} <span class="text-sm font-normal text-ink-muted">of {{ countOf('completed') }}</span>
                        </dd>
                    </div>
                    <div class="tile">
                        <dt class="k">Skill points at end</dt>
                        <dd class="v font-mono tabular-nums">
                            {{ props.headline.sp === null ? 'Not recorded' : props.headline.sp }}
                        </dd>
                    </div>
                </dl>

                <!-- The HFW's own ruling: print the fact that the published guide is a recommendation,
                     in the run's real numbers, rather than implying a gate the game does not enforce. -->
                <p
                    v-if="props.finding !== null"
                    class="mt-3 rounded-md border border-rule border-l-4 border-l-status-caution-ink bg-raised p-3 text-sm text-ink"
                >
                    {{ props.finding.text }}
                    <span class="mt-1 block text-xs text-ink-muted">Figure from {{ props.finding.source }}.</span>
                </p>
            </section>

            <!-- The HFW body (`result.html` `.g-side`): the run's final build occupies the wide track,
                 the three readings that qualify it stack in the narrow one. The previous layout put
                 the three cards in a flat `g-2` group and printed the build underneath them, so the
                 column read first was the commentary rather than the numbers it comments on (SHR-7).

                 The build is FIRST in the DOM, not merely left in the painting: the composition gate
                 reads region order off the document, and a screen reader follows the same order. -->
            <div class="mt-3.5 grid gap-3.5 g-side">
                <div class="grid min-w-0 grid-cols-1 content-start gap-3.5">
            <!-- Final build -->
            <section aria-labelledby="result-build-heading" class="card">
                <h2 id="result-build-heading" class="text-lg font-semibold text-ink-strong">Final stats</h2>

                <dl class="result-metrics mt-3 grid gap-3">
                    <div v-for="stat in props.build.stats" :key="stat.key" class="rounded-md border border-rule bg-raised p-3">
                        <dt class="text-xs text-ink-muted">{{ stat.label }}</dt>
                        <!-- Everything below the name sits inside the `dd`: a bare `<div>` or `<p>` as a
                             sibling of `dt`/`dd` breaks the definition list's content model (WCAG 1.3.1).
                             The classes carry the layout the siblings used to get from `.tile`-style flow. -->
                        <dd class="mt-0.5">
                            <span class="font-mono text-lg tabular-nums text-ink-strong" :title="stat.current === null ? 'No turn was logged, so this stat has no recorded value.' : undefined">
                                {{ statValue(stat.current) }}
                            </span>
                            <span v-if="stat.cap !== null" class="ml-1 text-xs font-normal text-ink-muted">/ {{ stat.cap }}</span>
                            <template v-else><span class="ml-1 text-xs font-normal text-ink-muted">/</span> <AbsenceValue compact reason="No stat cap recorded." /></template>
                            <div class="track mt-1"><i :style="{ width: statPct(stat) + '%' }"></i></div>
                            <p class="mt-1 text-xs font-normal text-ink-muted">
                                Target
                                <span
                                    class="font-mono tabular-nums"
                                    :title="stat.target === null ? 'No build target was set for this run.' : undefined"
                                >{{ statValue(stat.target) }}</span>
                            </p>
                            <p class="mt-0.5 flex flex-wrap items-baseline gap-1.5 text-xs font-normal text-ink-muted">
                                <span>Deficit</span>
                                <span class="font-mono tabular-nums text-ink-strong" :title="stat.deficit_title ?? undefined">
                                    {{ deficitValue(stat) }}
                                </span>
                                <ProvenanceBadge v-if="stat.deficit !== null" state="calculated" />
                            </p>
                        </dd>
                    </div>
                </dl>

                <p v-if="props.build.target" class="mt-3 text-sm text-ink">
                    <span class="text-ink-muted">Target:</span>
                    {{ props.build.target.purpose_label }},
                    {{ props.build.target.distance }} {{ props.build.target.surface }},
                    {{ props.build.target.style }}.
                </p>
                <p v-else class="mt-3 text-sm text-ink-muted">
                    <span title="No build target was set for this run, so the stats above are read against no target.">N/A</span>.
                    No build target was set for this run, so the stats above are read against no target.
                </p>

                <h3 class="pt-4 text-lg font-semibold text-ink-strong">Skills learned</h3>
                <p v-if="props.build.skills.empty !== null" class="mt-1 text-sm text-ink-muted">
                    {{ props.build.skills.empty }}
                </p>
                <ul v-else class="mt-2 flex flex-wrap gap-2">
                    <li
                        v-for="skill in props.build.skills.learned"
                        :key="skill.id"
                        class="inline-flex items-baseline gap-2 rounded-md border border-rule bg-raised px-2 py-1 text-sm"
                    >
                        <span class="text-ink-strong">{{ skill.name }}</span>
                        <span v-if="skill.turn_acquired !== null" class="font-mono text-xs tabular-nums text-ink-muted">
                            Turn {{ skill.turn_acquired }}
                        </span>
                    </li>
                </ul>
                <p class="mt-2 text-xs text-ink-muted">
                    Skills on the run's list that it did not learn: {{ props.build.skills.not_learned }}.
                </p>

                <h3 class="pt-4 text-lg font-semibold text-ink-strong">Aptitudes</h3>
                <p class="mt-1 text-xs text-ink-muted">
                    These belong to {{ props.run.trainee }} and did not change during the career; no column
                    records an aptitude being altered.
                </p>
                <p v-if="props.build.aptitudes.length === 0" class="mt-2 text-sm text-ink-muted">
                    <span title="No aptitude letters are published for this trainee.">N/A</span>.
                    No aptitude letters are published for this trainee.
                </p>
                <ul v-else class="mt-2 flex flex-wrap gap-2">
                    <li v-for="axis in props.build.aptitudes" :key="axis.key">
                        <AptitudeBadge :label="axis.label" :letter="axis.letter" />
                    </li>
                </ul>
                </section>

            <!-- Race history -->
            <section aria-labelledby="result-races-heading" class="card">
                <h2 id="result-races-heading" class="text-lg font-semibold text-ink-strong">Race history</h2>

                <dl class="result-metrics mt-3 grid gap-3">
                    <div class="rounded-md border border-rule bg-raised p-3">
                        <dt class="text-xs text-ink-muted">Races completed</dt>
                        <dd class="mt-0.5 font-mono text-lg tabular-nums text-ink-strong">{{ countOf('completed') }}</dd>
                    </div>
                    <div class="rounded-md border border-rule bg-raised p-3">
                        <dt class="text-xs text-ink-muted">Wins</dt>
                        <dd class="mt-0.5 font-mono text-lg tabular-nums text-ink-strong">{{ countOf('wins') }}</dd>
                    </div>
                    <div class="rounded-md border border-rule bg-raised p-3">
                        <dt class="text-xs text-ink-muted">Placings below first</dt>
                        <dd class="mt-0.5 font-mono text-lg tabular-nums text-ink-strong">{{ countOf('below_first') }}</dd>
                    </div>
                    <div class="rounded-md border border-rule bg-raised p-3">
                        <dt class="text-xs text-ink-muted">Finishes not recorded</dt>
                        <dd
                            class="mt-0.5 font-mono text-lg tabular-nums text-ink-strong"
                            :title="countOf('placement_unrecorded') > 0 ? 'These races are recorded as completed, but no placing was entered for them, so they are counted as neither a win nor a placing.' : undefined"
                        >{{ countOf('placement_unrecorded') }}</dd>
                    </div>
                    <div class="rounded-md border border-rule bg-raised p-3">
                        <dt class="text-xs text-ink-muted">G1 wins</dt>
                        <dd class="mt-0.5 font-mono text-lg tabular-nums text-ink-strong">{{ countOf('g1_wins') }}</dd>
                    </div>
                </dl>

                <p v-if="props.races.empty !== null" class="mt-3 text-sm text-ink-muted">{{ props.races.empty }}</p>
                <div v-else class="mt-3 overflow-x-auto" role="region" tabindex="0" aria-label="Completed races">
                    <table class="w-full border-collapse text-sm">
                        <caption class="sr-only">Every race this career is recorded as having completed</caption>
                        <thead>
                            <tr class="border-b border-rule text-left text-ink-muted">
                                <th scope="col" class="py-2 pr-3 font-medium">Race</th>
                                <th scope="col" class="py-2 pr-3 font-medium">Tier</th>
                                <th scope="col" class="py-2 pr-3 font-medium">Finish</th>
                                <th scope="col" class="py-2 font-medium">Turn</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="race in props.races.rows" :key="race.id" class="border-b border-rule last:border-0">
                                <td class="py-2 pr-3 text-ink-strong">{{ race.title }}</td>
                                <td class="py-2 pr-3 text-ink-muted">{{ race.tier ?? 'N/A' }}</td>
                                <td class="py-2 pr-3" :title="race.placement === null ? 'No placing was entered for this race.' : undefined">
                                    <span v-if="race.placement !== null" class="text-ink">{{ race.placement }}</span>
                                    <span v-else class="text-ink-muted">N/A</span>
                                </td>
                                <td class="py-2 text-ink-muted">
                                    <span v-if="race.turn !== null" class="font-mono tabular-nums">{{ race.turn }}</span>
                                    <span v-else title="No turn is recorded for this race.">N/A <span class="text-xs">· turn not recorded</span></span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Scenario result -->
            <section aria-labelledby="result-scenario-heading" class="card">
                <h2 id="result-scenario-heading" class="text-lg font-semibold text-ink-strong">Scenario result</h2>

                <p v-if="props.scenario.notice !== null" class="mt-1 text-sm text-ink-muted">{{ props.scenario.notice }}</p>

                <template v-else>
                    <dl class="result-metrics mt-3 grid gap-3">
                        <div v-for="period in props.scenario.periods" :key="period.index" class="rounded-md border border-rule bg-raised p-3">
                            <dt class="text-xs text-ink-muted">{{ period.name }}</dt>
                            <!-- The unpriced sentence belongs to this period's own value, so it sits inside
                                 the `dd`: as a `<p>` sibling it broke the definition list's content model
                                 (WCAG 1.3.1, axe `definition-list`). -->
                            <dd class="mt-0.5">
                                <span class="font-mono text-lg tabular-nums text-ink-strong">{{ period.earned === null ? 'N/A' : period.earned }}</span>
                                <span class="text-sm font-normal text-ink-muted"> / {{ period.required }} GP</span>
                                <p v-if="period.unpriced > 0" class="mt-1 text-xs font-normal text-risk">
                                    {{ period.unpriced }} finish{{ period.unpriced === 1 ? '' : 'es' }} unpriced
                                    · a finish below first has no published price, so the total is withheld
                                </p>
                            </dd>
                        </div>
                    </dl>

                    <p v-if="props.scenario.unassigned > 0" class="mt-3 text-xs text-risk" title="These races were completed before a period was chosen for them, so no period's total counts them.">
                        {{ props.scenario.unassigned }} completed race{{ props.scenario.unassigned === 1 ? '' : 's' }}
                        {{ props.scenario.unassigned === 1 ? 'is' : 'are' }} not assigned to a Result Point period.
                    </p>
                </template>

                <p class="mt-3 text-sm text-ink-muted">
                    <span title="The scenario publishes no rewards for this run.">N/A</span>.
                    {{ props.scenario.rewards }}
                </p>

                <!-- The finale, where the scenario carries one. Three states, and the two absences are
                     stated rather than drawn as empty cells: not yet reached, and reached with nothing
                     recorded. The label travels from the controller because the catalogue row's own
                     title is a borrowed name (KI-82). No badge here: an outcome is a Trainer statement,
                     and a badge qualifies a figure whose source is in question. The key is
                     `finale_state`, the same word the Cockpit's baseline row uses for the same reader
                     output; a payload key of plain `finale` now names only what the config declares. -->
                <p v-if="props.finale_state !== null" class="mt-3 text-sm text-ink">
                    <span class="font-semibold text-ink-strong">{{ props.finale_state.label }}</span>
                    <template v-if="!props.finale_state.reached">: not yet reached.</template>
                    <template v-else-if="props.finale_state.outcome === null">
                        : reached, and no outcome is recorded yet. Enter it on
                        <a :href="props.run.run_url" class="underline">the Cockpit</a>.
                    </template>
                    <template v-else>
                        : {{ props.finale_state.outcome }}<template v-if="props.finale_state.placement !== null">, {{ props.finale_state.placement }}</template><template v-if="props.finale_state.turn !== null"> on turn {{ props.finale_state.turn }}</template>.
                    </template>
                </p>
            </section>

                </div>

                <div class="grid min-w-0 grid-cols-1 content-start gap-3.5">
                <section class="card" aria-labelledby="result-ready-heading">
                    <h2 id="result-ready-heading">Finale-ready check</h2>
                    <p class="sub">These benchmarks come from URA Finale. Other scenarios may have different goals.</p>
                    <table class="t mt-1 w-full border-collapse text-sm">
                        <tbody>
                            <tr v-for="row in readiness" :key="row.label" class="border-b border-rule-soft">
                                <td class="py-2 pr-3">{{ row.label }}</td>
                                <td class="py-2 text-right"><span class="pill" :class="row.tone">{{ row.text }}</span></td>
                            </tr>
                        </tbody>
                    </table>
                    <Note class="mt-2.5">
                        These published figures are a recommendation, not a gate: no source says a run is refused
                        for missing them, and this screen does not imply it.
                    </Note>
                </section>

                <section class="card" aria-labelledby="result-bank-heading">
                    <h2 id="result-bank-heading">What can be banked</h2>
                    <table class="t mt-1 w-full border-collapse text-sm">
                        <thead><tr><th class="text-left">Spark</th><th class="text-left">Grade</th><th class="text-right"></th></tr></thead>
                        <tbody>
                            <tr v-for="row in bankable" :key="row.factor" class="border-b border-rule-soft">
                                <td class="py-2 pr-3">{{ row.factor }}</td>
                                <td class="py-2 pr-3 text-ink-muted" :title="row.title">Not computed</td>
                                <td class="py-2 text-right"><span class="pill pill-positive">Bankable</span></td>
                            </tr>
                        </tbody>
                    </table>
                    <p class="mt-2 text-xs text-ink-muted">
                        Banking saves a Veteran Umamusume record later runs can inherit from. Spark grades are held
                        as a held computation, so this screen prints "Not computed" rather than a star it cannot source.
                    </p>
                </section>
                <section class="card" aria-labelledby="result-export-heading">
                    <h2 id="result-export-heading">Export</h2>
                    <div class="mt-1 flex flex-wrap gap-2">
                        <a :href="exportUrl('csv')" class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-3 text-sm font-medium text-ink hover:bg-sunken">Download CSV</a>
                        <a :href="exportUrl('json')" class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-3 text-sm font-medium text-ink hover:bg-sunken">Download JSON</a>
                    </div>
                    <p class="mt-1 text-xs text-ink-muted">
                        Both are plain file downloads, not navigations. They export this run's own record,
                        and nothing the tool inferred.
                    </p>
                </section>
                </div>
            </div>

            <!-- The doors. The Save Veteran link below is D16's, and the line that used to sit here said
                 it was named rather than linked: true while D16 was unlanded, false since `7b04b6c`. -->
            <section aria-labelledby="result-actions-heading" class="card mt-3.5">
                <h2 id="result-actions-heading" class="text-lg font-semibold text-ink-strong">What you can do next</h2>

                <div class="mt-3 flex flex-wrap gap-2">
                    <a
                        :href="props.run.timeline_url"
                        class="inline-flex min-h-11 items-center rounded-full border border-rule px-4 font-semibold text-ink hover:bg-sunken transition-colors duration-150 ease-out"
                    >View Career Timeline</a>
                    <a
                        :href="props.run.run_url"
                        class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out"
                    >Cockpit</a>
                </div>

                <!-- The door to `SCREEN-020`. It is a link only when the career actually finished: for an
                     Active or Retired run the reason is the useful half of the line, and a link there would
                     open a screen whose save button can only refuse. -->
                <div v-if="props.save_veteran.available" class="mt-3 flex flex-wrap items-center gap-3">
                    <a
                        v-if="props.save_veteran.veteran_url !== null"
                        :href="props.save_veteran.veteran_url"
                        class="inline-flex min-h-11 items-center rounded-md primary-action-inset-border bg-primary-action px-4 font-semibold text-on-primary-action"
                    >View veteran</a>
                    <a
                        v-else
                        :href="props.save_veteran.url"
                        class="inline-flex min-h-11 items-center rounded-md primary-action-inset-border bg-primary-action px-4 font-semibold text-on-primary-action"
                    >Save Veteran</a>
                    <p class="text-sm text-ink-muted">{{ props.save_veteran.reason }}</p>
                </div>
                <p v-else class="mt-3 text-sm text-ink-muted">
                    <span>Not available yet</span>.
                    {{ props.save_veteran.reason }}
                </p>
            </section>

            <p class="mt-4 text-xs text-ink-muted">
                Ruleset version:
                <span :title="props.ruleset.title">N/A</span>.
                {{ props.ruleset.title }}
            </p>
        </template>

        <div v-if="props.empty === null" class="mt-4 max-w-sm">
            <a :href="props.run.cockpit_url" class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out">
                Back to Cockpit
            </a>
        </div>
    </CareerLayout>
</template>
