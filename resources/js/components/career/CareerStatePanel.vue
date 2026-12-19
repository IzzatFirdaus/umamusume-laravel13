<script setup lang="ts">
/*
 * The career state panel (SCREEN-009 §13): five stats and four meta values.
 *
 * Each stat shows the entered current value over the denominator its caller names: the Trainer's own
 * target, or the run's ceiling (the figure entered for that run where one exists, the scenario's
 * published cap otherwise), with a bar for the distance between them. The word `target` or `cap` is a
 * required prop because printing one screen's denominator under the other's name is the defect R2-09
 * closed. The HFW's cockpit draws the ceiling, so the bar answers "how far to the roof" there; the
 * advisor's ranking against the target is a separate reading and stays stated in the rail.
 * The bar is `aria-hidden` and the numbers are printed beside it, so nothing
 * here is a value carried by a fill alone (SCREEN-009 §34, WCAG 1.4.1).
 *
 * An unrecorded value is `AbsenceValue`'s: the marker plus its reason, which a keyboard and a screen
 * reader can both reach. It used to be `N/A` with a `title`, and a `title` answers a mouse only
 * (`DESIGN.md` §5). A zero is still printed as `0`, never as an absence, and a caller whose denominator
 * is a target that no one set draws no track and states the absence in words rather than an empty
 * track that reads as "at zero".
 *
 * StatBand was deliberately not reused here. Its bar is the scenario ceiling with the 1,200
 * halved-gains marker, which is the run record screen's question; giving it a second, target-shaped
 * meaning would change a landed component's contract for one caller.
 */
import { computed } from 'vue';
import AbsenceValue from '../AbsenceValue.vue';
import EnergyGauge from '../../components/EnergyGauge.vue';
import MoodPill from '../../components/MoodPill.vue';

interface Stat {
    key: string;
    label: string;
    current: number | null;
    target: number | null;
    cap: number;
}

interface Meta {
    key: string;
    label: string;
    value: number | string | null;
    /**
     * The words of a band reading, present only on the Energy row and only when the turn recorded a band
     * rather than a number. A band is not an absence, so the gauge prints it instead of `N/A` (R3-01).
     */
    band_text?: string | null;
}

const props = defineProps<{
    stats: Stat[];
    meta: Meta[];
    /**
     * The card's base five, or null when the run names no costume form (`S-A-P01.3`).
     *
     * Printed as a labelled `Starting:` line beneath the rail and nowhere else: it is the line the
     * career began on, not a reading, so it never enters a stat row's `current` slot. Null renders
     * nothing at all — not `N/A`, not five zeroes — because a run with no card has no base line and a
     * number there would be a claim about a record that does not exist (`TOG-3`).
     */
    startingStats?: Record<string, number> | null;
    /**
     * The trainee's growth-rate row, keyed by the stat matrix (the same keys `stats` carries). Null
     * until the Trainer reads it off the card, so a stat with no entry shows no percentage rather than
     * a `+0%` nobody entered.
     */
    growthRate?: Record<string, number | null> | null;
    /**
     * The fan ladder the latest reading sits in, read server-side through `FanLadder`. Null when no
     * fan count is recorded; its `class` is null when no documented band contains the count, in which
     * case the row prints the bare number. `gap` and `nextClass` name the distance to the next band
     * and the class that threshold opens, both null when the ladder names none.
     */
    fanLadder?: { class: string | null; nextThreshold: number | null; gap: number | null; nextClass: string | null } | null;
    /**
     * The word for the second number's own denominator. The Cockpit's second number is the Trainer's
     * target and the event screen's is the run's ceiling, so the word is a required prop rather than a
     * guess: one screen's denominator printed under the other's name is the defect this closes (R2-09).
     */
    /**
     * The card's own heading. An active run reads "Stats and state"; a completed one reads
     * "Final stats", the word the HFW gives it once nothing is left to change.
     */
    title?: string;
    denominatorLabel: 'target' | 'cap' | 'floor' | 'in-force';
    /**
     * A-0.11: the client's Mood Effect headline (the `GREAT` tier's +20% training / +4% running),
     * sourced from `config('uma.mood_effect')` (`UMAMUSUME_REFERENCE.md` §1.1.6). Rendered beside the
     * mood readout; null when a caller does not carry the figure, so no percentage is invented.
     */
    moodEffect?: { training: number; running: number } | null;
    /**
     * D11: the full five-tier Mood Effect table — training and running at GREAT, GOOD, NORMAL, BAD and
     * AWFUL — shipped from `config('uma.mood_effect')`. The pill prints the current tier's training
     * figure and the disclosure below prints all ten cells, so the arithmetic is on the screen and this
     * component carries no second copy of it. Null when a caller sends none, and then the disclosure is
     * not drawn rather than drawn empty.
     */
    moodEffectTable?: Record<string, { training: number; running: number }> | null;
}>();

const group = (n: number): string => n.toLocaleString('en-US');

const growthFor = (stat: Stat): number | null => {
    const value = props.growthRate?.[stat.key];

    return typeof value === 'number' ? value : null;
};

const currentHint = (stat: Stat): string => (stat.current === null ? 'No turn has recorded this stat yet.' : `Entered: ${group(stat.current)}.`);

/**
 * A percentage with its sign, the form §1.1.6 prints its ten cells in.
 *
 * Zero prints as `0%`, not `+0%`: the NORMAL tier is an exact zero, and a plus beside it reads as "a
 * bonus whose size is zero" — a claim the reference does not make. The ladder then reads
 * `+20 / +10 / 0 / -10 / -20`, which is the progression a Trainer scans for.
 */
const signed = (value: number): string => `${value > 0 ? '+' : ''}${value}%`;

/**
 * The tier this run's latest turn recorded, read off the `meta` rows the caller already sends rather
 * than asked for a second time. Null when no turn has recorded a mood, and then nothing is claimed.
 */
const currentMood = computed((): string | null => {
    const row = props.meta.find((entry) => entry.key === 'mood');

    return typeof row?.value === 'string' ? row.value : null;
});

/**
 * The tier's training percentage, signed — `UMAMUSUME_REFERENCE.md` §1.1.6's training column, +20% at
 * GREAT down to −20% at AWFUL. DM-5 makes the mood reading word + arrow + percentage, and every cockpit
 * HFW draws `GREAT ↑ +20%`, so this is the one column the pill carries.
 *
 * Read off the shipped table when a caller sends one, so the five cells have a single owner
 * (`config('uma.mood_effect')`) and this component keeps no second copy. Null for a tier nobody
 * recorded, which is what makes the pill print `N/A` rather than an invented 0%.
 */
const moodPercent = (tier: string | null): string | null => {
    if (tier === null) {
        return null;
    }

    const value = props.moodEffectTable?.[tier]?.training;

    return value === undefined ? null : signed(value);
};

/**
 * The current tier's own row, so the sentence under the table prints both of its figures without
 * defaulting a tier the table does not carry to a zero nobody recorded.
 */
const currentMoodEffect = computed((): { training: number; running: number } | null => {
    if (currentMood.value === null) {
        return null;
    }

    return props.moodEffectTable?.[currentMood.value] ?? null;
});

/**
 * The bars' own caption. The Cockpit draws them against the run's ceiling (HFW annotation 3): the
 * figure the Trainer entered where one exists, the scenario's published cap otherwise. The second
 * sentence fires only where the build target is absent, which is the state the HFW names: the advisor
 * ranks against a target that does not exist, so the bars are the only reading the screen has.
 */
const barCaption = computed((): string | null => {
    if (props.denominatorLabel !== 'cap' && props.denominatorLabel !== 'in-force') {
        return null;
    }

    // R6-04 facet (b): the bars are drawn against `ScenarioCaps::forRun()`, which is the run's own
    // entered ceiling where it has one and the scenario's published figure where it does not. The
    // caption used to claim `the scenario ceiling` unconditionally, so a run with entered ceilings read
    // a source it was not printing. The two sentences below name the bound each state actually uses.
    const bounds = 'the ceilings you entered where you entered one, the scenario\'s own figure where you did not';
    const caption = `Bars are drawn against this run's ceilings: ${bounds}.`;

    return props.stats.some((stat: Stat): boolean => stat.target === null)
        ? `No build target was set for this run, so bars are drawn against this run's ceilings: ${bounds}.`
        : caption;
});

// The second number's own denominator: the scenario ceiling when the label says `cap`, the Trainer's own
// target otherwise. `cap` is always a number; `target` is null until one is entered, and the row says so
// in words rather than printing the cap under the target's name (R2-09).
const denominator = (stat: Stat): number | null =>
    props.denominatorLabel === 'cap' || props.denominatorLabel === 'floor' || props.denominatorLabel === 'in-force'
        ? stat.cap
        : stat.target;

function percent(stat: Stat): number {
    const total = denominator(stat);

    if (stat.current === null || total === null || total <= 0) {
        return 0;
    }

    return Math.min(100, (stat.current / total) * 100);
}
</script>

<template>
    <section aria-labelledby="career-state-heading" class="card career-state">
        <!-- HFW-OVERRIDE (text: final-stats-heading): a completed run's card reads "Final stats" in
             `cockpit-ura-finale.html`; the active-run pages read "Stats and state". One component
             answers both through this prop, so the word follows the run's state and not the file. -->
        <h2 id="career-state-heading" class="text-lg font-semibold text-ink-strong">{{ props.title ?? 'Stats and state' }}</h2>

        <p v-if="barCaption !== null" class="mt-3 text-sm text-ink-muted">{{ barCaption }}</p>

        <!-- The HFW's row shape (`.srow`): label and growth rate on the left, current over the
             denominator on the right, and the distance between them as a track beneath. The track is
             `aria-hidden` and both numbers print beside it, so nothing here is a value carried by a
             fill alone (SCREEN-009 §34, WCAG 1.4.1). -->
        <ul class="mt-2">
            <li v-for="stat in props.stats" :key="stat.key" class="srow">
                <span class="k">
                    {{ stat.label }}
                    <!-- The card's growth rate for this stat, beside its label, where the Trainer
                         read it. Rendered only when recorded, never as a default +0%. -->
                    <em v-if="growthFor(stat) !== null">+{{ growthFor(stat) }}%</em>
                </span>
                <span class="v flex items-baseline gap-1 font-mono tabular-nums">
                    <!-- The marker carries the same reason the visible sentence below the bar
                         prints, from its one owner (`currentHint`), so the cell explains itself on
                         hover and for a screen reader as well as for a reader of the row. The
                         sentence stays: a reason reachable only by hover is the shape DESIGN.md §5
                         rules out, and this is the pair rather than a swap. -->
                    <span v-if="stat.current === null" :title="currentHint(stat)">N/A</span>
                    <span v-else>{{ group(stat.current) }}</span>
                    <template v-if="denominator(stat) !== null">
                        <!-- HFW's own shape: the denominator sits inside `<s>`, which `.srow .v s`
                             renders small and muted. HFW-OVERRIDE (text: denominator-word): R2-09
                             requires the word `cap` or `target` to travel with the second number so
                             one screen's denominator is never read as the other's, and
                             `cockpit-unity-cup.html` prints the number alone. The word stays. -->
                        <s class="flex items-baseline gap-1">
                            <span>/</span>
                            <span>{{ group(denominator(stat) as number) }}</span>
                            <span class="text-xs">{{ props.denominatorLabel }}</span>
                        </s>
                    </template>
                </span>

                <div v-if="stat.current !== null && denominator(stat) !== null" class="track" aria-hidden="true">
                    <i :style="{ width: `${percent(stat)}%` }"></i>
                </div>
                <p v-else-if="stat.current === null" class="col-span-2 mt-1 text-xs text-ink-muted">{{ currentHint(stat) }}</p>
            </li>
        </ul>

        <!-- `S-A-P01.3`: the card's own base line, as a labelled reference rather than a reading. It is a
             single labelled sentence and not five more rows, because five bare numbers under a rail that
             already prints five would read as a second measurement of the same stats (`NRM-2`). Absent
             entirely when the run names no card: no `N/A`, no zeroes (`TOG-3`). The label carries the
             word `Starting` so the two lines are told apart by more than position (`P-01` §4.5.2). -->
        <p
            v-if="props.startingStats !== null && props.startingStats !== undefined"
            class="mt-2 text-xs text-ink-muted"
            data-region="starting-stats"
        >
            <span class="font-semibold">Starting</span>
            <!-- A separation, not a margin. Five `<span>`s spaced by `ml-2` copied and read as one
                 string — `Starting8768917480` — which is what the v3 audit reported as UX-05. The pairs
                 are joined by ` · ` in the markup so the separator survives a copy, and each carries its
                 stat name so the number is never bare. -->
            <span
                v-for="(stat, index) in props.stats"
                :key="`starting-${stat.key}`"
                class="font-mono tabular-nums"
            >{{ index === 0 ? ' ' : ' · ' }}{{ stat.label }} {{ props.startingStats[stat.key] ?? 'N/A' }}</span>
            <span class="ml-1"> (the card's base line, before any training)</span>
        </p>

        <!-- The HFW's four tiles: `.tiles` + `.tile`, key above value. It was a `dl`
             of bordered `div`s, which read as a different component beside the same cards elsewhere. -->
        <ul class="tiles mt-4 grid-cols-2">
            <li v-for="row in props.meta" :key="row.key" class="tile">
                <p class="k">{{ row.label }}</p>
                <div class="v">
                    <EnergyGauge v-if="row.key === 'energy'" :energy="row.value as number | null" :band-text="row.band_text ?? null" />
                    <template v-else-if="row.key === 'mood'">
                        <!-- HFW-OVERRIDE (text: mood-effect-columns): the reference carries a training
                             and a running percentage beside the tier, and this card printed both.
                             Every cockpit HFW draws the word, the arrow and the tier's own percentage
                             and nothing else, so the two extra columns are excess on this screen and
                             are cut. The figures stay available on the reference a Trainer reads. -->
                        <MoodPill
                            :tier="row.value as string | null"
                            :pct="moodPercent(row.value as string | null)"
                            unrecorded="N/A, not recorded"
                        />
                    </template>
                    <AbsenceValue
                        v-else-if="row.value === null"
                        class="font-mono tabular-nums"
                        :reason="`${row.label} has not been recorded for this run.`"
                        compact
                    />
                    <!-- The fans tile prints the count with its ladder class and the gap to the next
                         band ("209,245 · Star (30,755 to Top Star)"), the reading the source (§1.1)
                         records. The `HFW-OVERRIDE (text: fan-ladder)` this replaces cut the suffix
                         because "the ladder is a Dashboard reading"; the Round-6 reconciliation
                         falsified that rationale (R6-43 (c): Dashboard reads no ladder), the owner
                         ruled the gap is the run's headline objective, and the parked `fanLadder`
                         prop is what this renders. A count the ladder cannot place (null class)
                         prints the bare number rather than a class nobody sourced. -->
                    <span
                        v-else-if="row.key === 'fans' && props.fanLadder && props.fanLadder.class !== null"
                        class="font-mono tabular-nums"
                    >{{ group(row.value as number) }}<template v-if="props.fanLadder.gap !== null && props.fanLadder.nextClass !== null"> · {{ props.fanLadder.class }} ({{ group(props.fanLadder.gap) }} to {{ props.fanLadder.nextClass }})</template></span>
                    <span v-else class="font-mono tabular-nums">{{ group(row.value as number) }}</span>
                </div>
            </li>
        </ul>

        <!-- D11 (2026-11-04): the current tier's two figures written out, then every cell §1.1.6 states.
             The sentence sits OUTSIDE the disclosure on purpose: `career-cockpit.spec.ts` asserts it is
             visible without a click, and content inside a closed `<details>` is not. The table stays in
             the disclosure because it is reference detail, not the moment's reading, and a five-row
             table inside the four-tile grid would undo the HFW-OVERRIDE recorded above. -->
        <p v-if="props.moodEffectTable && currentMood !== null && currentMoodEffect !== null" class="mt-4 text-sm">
            This run is at {{ currentMood }}: training {{ signed(currentMoodEffect.training) }},
            running {{ signed(currentMoodEffect.running) }}.
        </p>

        <details v-if="props.moodEffectTable" class="mt-2">
            <summary class="min-h-11 cursor-pointer text-sm font-semibold text-ink-strong">
                Mood effect at every tier
            </summary>

            <div class="mt-2 overflow-x-auto" role="region" tabindex="0" aria-label="Mood bonus by tier, scrollable">
                <table class="w-full text-sm">
                    <caption class="sr-only">The training and pre-race bonus at each of the five mood tiers</caption>
                    <thead>
                        <tr class="text-left text-xs text-ink-muted">
                            <th scope="col" class="pb-1 pr-4 font-semibold">Mood</th>
                            <th scope="col" class="pb-1 pr-4 font-semibold">Training</th>
                            <th scope="col" class="pb-1 font-semibold">Running</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        <tr
                            v-for="(cell, tier) in props.moodEffectTable"
                            :key="tier"
                            :aria-current="currentMood === tier ? 'true' : undefined"
                            :class="currentMood === tier ? 'font-semibold text-ink-strong' : ''"
                        >
                            <th scope="row" class="py-1 pr-4 text-left font-normal">{{ tier }}</th>
                            <td class="py-1 pr-4 font-mono tabular-nums">{{ signed(cell.training) }}</td>
                            <td class="py-1 font-mono tabular-nums">{{ signed(cell.running) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </details>
        <slot />
    </section>
</template>
