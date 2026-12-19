<script setup lang="ts">
/*
 * The Legacy Lab builder, `SCREEN-006` (PRD FR-G-1, ADR-0010, D-260 / D-268).
 *
 * **The six nodes are the payload, read back.** `REFERENCE` §1.5.4: two parents, each bringing two
 * ancestors of her own. That is `legacies[2].ancestors[2]` in the `legacy_selection` column, and this
 * page draws it and posts it again. It does not add the Trainee as a stored seventh node or a node
 * table: the column is the record (`ADR-0010` Decision), and this is how a person reads it. The Trainee
 * row is the run's own `umamusume`, which is what she would be on the client's own screen.
 *
 * **Persistence decision, stated because the prompt asked for it.** The prompt requires the wizard
 * (D2 to D7) to carry entered values forward and leaves the mechanism to the slice. The mechanism used
 * here is the existing `legacy_selection` json column on `training_runs`, with **no new column, no new
 * enum case and no migration**: the page opens on the payload already stored, and "Confirm Inheritance"
 * replaces it whole. A separate draft/planning run was rejected because `RunStatus` has three cases
 * (`Active`, `Completed`, `Retired`) and adding a fourth needs owner approval, while a *second* store
 * for the same value is exactly the "dual storage" PRD §6.12 cuts. The consequence a Trainer can see:
 * an assignment is not saved until Confirm, and the page says so on the button rather than letting her
 * assume otherwise.
 *
 * **D-260's fixity** — the Legacy Select result is fixed for the life of the run — is enforced by the
 * controller refusing a non-`Active` run, which is the first writer that now exists.
 *
 * **Radio semantics (`S7`, 2026-10-31).** The wireframe draws an unlabelled `<input type="radio">` in
 * each Spark row's last cell; the shared `BaseRadio` is used instead, so the group comes from the
 * `name` attribute and every radio is named by the Spark in its own row ("Primary spark for Vodka:
 * blue speed") rather than the word `Primary` alone, which would be four identical names in one group
 * (WCAG 3.3.2, 4.1.2, 2.5.3). `pick` records the parent's headline Spark for display only —
 * `UMAMUSUME_REFERENCE.md:1062` has every recorded factor fire at career start, so the field is not a
 * projection input and `StartingCapProjection` never reads it. It is an index into the Sparks the
 * server stores, so `postedPick()` re-reads it against the posted list: a blank draft row is
 * discarded on the way out and would otherwise shift the pointer onto its neighbour.
 * `HFW-OVERRIDE (structure: each parent's Sparks stay editable rows - Kind, Target, Stars,
 *  Remove Spark - with the pick radio as the row's last cell; legacy-builder.html:75-82 and :88-95
 *  draw a read-only Spark | Grade | Carries | (radio) table). The editor's rows carry inputs the
 *  wireframe's read-only table cannot, so the table shape is refused rather than faked.
 * `HFW-OVERRIDE (data: Carries column - the per-parent "+N aptitude" cell has no reference backing:
 *  UMAMUSUME_REFERENCE.md:1066 §1.5.2 gives aptitude grades at 1/4/7/10-18 stars, not a star-to-point
 *  table, so the cell states the absence rather than rendering "+21".)
 * `HFW-OVERRIDE (structure: grandparent editors stay visible under each parent; legacy-builder.html:70
 *  - 97 draws only parents and their Spark rows. The editors carry ancestry state the wireframe's
 *  two-card view has no slot for: two names, their own ranks and Sparks per parent. Hiding them would
 *  make recorded ancestry uneditable.)
 */
import AppLayout from '../../layouts/AppLayout.vue';
import AncestryNode from '../../components/legacy/AncestryNode.vue';
import SparkChip from '../../components/legacy/SparkChip.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useImeSafeSubmit } from '../../composables/useImeSafeSubmit';
import BaseInput from '@/components/Form/BaseInput.vue';
import BaseSelect from '@/components/Form/BaseSelect.vue';
import BaseCheckbox from '@/components/Form/BaseCheckbox.vue';
import AncestorEditor from '@/components/legacy/AncestorEditor.vue';
import SparkTargetPicker from '@/components/legacy/SparkTargetPicker.vue';
import SparkSummary from '@/components/legacy/SparkSummary.vue';
import BaseButton from '@/components/Form/BaseButton.vue';
import BaseRadio from '@/components/Form/BaseRadio.vue';

interface SparkRow {
    kind: string;
    kind_label: string;
    target: string | null;
    stars: number | null;
}

interface SparkDraft {
    kind: string;
    category: string;
    target: string;
    stars: string | number;
}

interface ParentNode {
    slot: string;
    label: string;
    assigned: { id: number; name: string } | null;
    name: string | null;
    rank: number | null;
    rank_letter: string | null;
    rank_label: string;
    is_guest: boolean;
    ancestors: {
        slot: string;
        name: string | null;
        /** The Trainer's distinguishing word for this node; null when none was stated (plan §C3). */
        label: string | null;
        rank: number | null;
        rank_letter: string | null;
        rank_label: string;
        sparks: SparkRow[];
        sparks_label: string;
    }[];
    sparks: SparkRow[];
    spark_counts: { kind: string; kind_label: string; count: number }[];
    pick: number | null;
    probability: { value: null; title: string };
}

interface Graph {
    trainee: { name: string | null };
    parents: ParentNode[];
}

const props = defineProps<{
    run: { id: number; status_label: string; scenario_label: string };
    trainee: { id: number; name: string; name_ja: string | null };
    hasSelection: boolean;
    graph: Graph;
    affinity: string | null;
    roster: { id: number; name: string }[];
    knownNames: string[];
    sparkKinds: Record<string, string>;
    affinityGrades: string[];
    rankLetters: string[];
    sparkTargets: { Stat: string[]; Aptitude: string[]; Race: string[]; Skill: { name: string; name_ja: string | null }[] };
    /**
     * The run's starting ceilings per stat, already owned by `ScenarioCaps::forRun()` server-side
     * (`LegacyController::startingCaps()`, which prints the run's entered ceiling where it states one
     * and the scenario's published cap otherwise). The preview table's `Scenario cap` column reads
     * this; no arithmetic is done in the page, and `note` carries the reason when `value` is null.
     */
    caps: { stat: string; label: string; value: number | null; note: string | null }[];
    /**
     * The career-start ceiling the recorded ★3 Blue factors imply, per stat, computed server-side by
     * `StartingCapProjection` (the `ADR-0025` 2026-10-31 amendment and `ADR-0020` §3 amendment).
     * `null` when the run has no Legacy selection yet. The page never re-derives it.
     */
    projection: { stat: string; label: string; base: number; raise: number; ceiling: number }[] | null;
    /** The provenance the projected figure must print in visible words (`GP-2`, `D-256`, `TOG-3`). */
    projectionNote: string;
    notice: string;
}>();

/**
 * The library row a stored parent was picked from, by her name.
 *
 * The payload keeps a name and not a library id (`ADR-0010`: `legacy_id` is a lookup key, not a stored
 * fact), so the pick control is re-seeded through the roster. `LegacyController::roster()` is ordered
 * `latest('id')`, so the first match is the newest Veteran for that trainee, and any Veteran of that
 * trainee resolves back to the same `umamusume_id` on the write. A parent whose library row was
 * deleted retains her name without inventing a Veteran ID.
 */
const recordedOnly = 'recorded';
const rosterIdFor = (name: string | null): string => {
    if (name === null) {
        return '';
    }

    return String(props.roster.find((row) => row.name === name)?.id ?? recordedOnly);
};

/**
 * The four target categories, and the one inference the read-back needs: the payload stores only the
 * target string, so a stored Spark's category is recovered from which list holds it. The same words the
 * wizard step uses, because both screens post against the one request.
 */
const SPARK_CATEGORIES = ['Stat', 'Aptitude', 'Skill', 'Race'];

function inferCategory(target: string): string {
    if (target === '') {
        return 'Stat';
    }

    if (props.sparkTargets.Stat.includes(target)) {
        return 'Stat';
    }

    if (props.sparkTargets.Aptitude.includes(target)) {
        return 'Aptitude';
    }

    if (props.sparkTargets.Race.includes(target)) {
        return 'Race';
    }

    return 'Skill';
}

/**
 * A draft row the Trainer added and left blank. The editor appends one on Add Spark, and it is not a
 * Spark until it carries a target or a star count: the server discards the same shape
 * (`StoreLegacySelectionRequest::payload()`), so the posted payload stays honest while it is a draft.
 */
function isBlankSpark(spark: SparkDraft): boolean {
    return spark.target === '' && spark.stars === '';
}

/**
 * The picked Spark, as an index into the Sparks the server will actually store.
 *
 * A draft row with neither a target nor a star count is discarded on the way out (the request drops
 * the same shape), so the editor's index and the stored index disagree the moment a blank draft sits
 * above the picked row. `pick` is a pointer into the stored list, so it is re-read against that list
 * rather than posted as the editor happened to order it. A pick that pointed at a discarded draft is
 * the absence, since there is no Spark to name.
 */
function postedPick(sparks: SparkDraft[], pick: number | null): number | null {
    if (pick === null) {
        return null;
    }

    const picked = sparks[pick];

    if (picked === undefined || isBlankSpark(picked)) {
        return null;
    }

    return sparks.filter((spark) => !isBlankSpark(spark)).indexOf(picked);
}

/*
 * IME-safe submission. The legacy graph's rank letters and parent fields are free text, so a composing
 * Enter would save the selection before it was finished.
 */
const builderForm = ref<HTMLFormElement | null>(null);
useImeSafeSubmit(builderForm);

const form = useForm({
    affinity: props.affinity ?? '',
    legacies: props.graph.parents.map((parent) => ({
        legacy_id: rosterIdFor(parent.name),
        rank: parent.rank === null ? '' : String(parent.rank),
        rank_letter: parent.rank_letter ?? '',
        is_guest: parent.is_guest,
        pick: parent.pick ?? null,
        // The grandparent names, seeded from the graph like the wizard step seeds them. This array is
        // load-bearing: `AncestorEditor` binds `legacy.ancestors[ancestorIndex]` (an index into it, so
        // an absent array is a render-time throw that empties the whole editor subtree), and the server
        // requires `legacies.*.ancestors` to be present, so omitting it would refuse every save.
        ancestors: parent.ancestors.map((ancestor) => ancestor.name ?? ''),
        // The graph's own distinguishing labels, when the stored payload carried them (plan §C3).
        ancestors_labels: parent.ancestors.map((ancestor) => ancestor.label ?? ''),
        ancestors_rank_letters: parent.ancestors.map((ancestor) => ancestor.rank_letter ?? ''),
        ancestors_rank: parent.ancestors.map((ancestor) =>
            ancestor.rank === null || ancestor.rank === undefined ? '' : String(ancestor.rank),
        ),
        ancestors_sparks: parent.ancestors.map((ancestor) => ancestor.sparks.map((spark) => ({
            kind: spark.kind,
            category: inferCategory(spark.target ?? ''),
            target: spark.target ?? '',
            stars: spark.stars === null ? '' : String(spark.stars),
        }))),
        sparks: parent.sparks.map((spark) => ({
            kind: spark.kind,
            category: inferCategory(spark.target ?? ''),
            target: spark.target ?? '',
            stars: spark.stars === null ? '' : String(spark.stars),
        })),
    })),
});

/*
 * The draft as it opened, captured once. The savebar's status word and its Discard control both read
 * from this: "Unsaved legacy" means the draft differs from the record, and Discard restores exactly
 * this snapshot. Captured after `useForm` seeds from the payload, so it is the stored selection rather
 * than an empty draft.
 */
const pristineSnapshot = JSON.stringify(form.data());

const errorFor = (slot: string): string | undefined => {
    const errors = form.errors as Record<string, string | undefined>;
    const index = props.graph.parents.findIndex((parent) => parent.slot === slot);

    return errors[`legacies.${index}.legacy_id`];
};

const ancestorError = (index: number, ancestor: number): string | undefined => {
    const errors = form.errors as Record<string, string | undefined>;

    return errors[`legacies.${index}.ancestors.${ancestor}`];
};

const fieldError = (index: number, field: string): string | undefined => {
    const errors = form.errors as Record<string, string | undefined>;

    return errors[`legacies.${index}.${field}`];
};

// A pick changes the draft only. Keep a historical name that had no matching roster row
// when this editor opened, but never revive a cleared pick or infer Sparks from the roster.
const historicalNames = props.graph.parents.map((parent, index) =>
    form.legacies[index].legacy_id === recordedOnly ? parent.name : null,
);
const assignedName = (index: number): string | null => {
    const picked = form.legacies[index].legacy_id;
    if (picked === recordedOnly) return historicalNames[index];

    return props.roster.find(row => String(row.id) === picked)?.name ?? null;
};

/** The entered grandparent names for one parent, in order, for the opening summary (D06). */
const assignedAncestors = (index: number): string[] =>
    form.legacies[index].ancestors.filter((name: string) => name !== '');

const assignedSparks = (index: number): SparkRow[] => form.legacies[index].sparks as unknown as SparkRow[];

function addSpark(index: number): void {
    /*
     * `stars` is the draft's own string field, not a number: every seeded spark above writes
     * `stars: spark.stars === null ? '' : String(spark.stars)`, and the editor's select binds a string
     * value. Pushing `1` here put a number into a string-typed list, which the select then rendered as
     * a value no option carried.
     */
    form.legacies[index].sparks.push({ kind: 'blue', category: 'Stat', target: '', stars: '1' });
}

function removeSpark(index: number, sparkIndex: number): void {
    const legacy = form.legacies[index];
    legacy.sparks.splice(sparkIndex, 1);

    // `pick` is an index into this parent's Sparks, so removing one moves it: the removed row's own
    // pick becomes "no pick", and a later pick slides down with its Spark. Without this the stored
    // index would name a neighbour, which the request would accept and the record would then show.
    if (legacy.pick === sparkIndex) {
        legacy.pick = null;
    } else if (legacy.pick !== null && legacy.pick > sparkIndex) {
        legacy.pick -= 1;
    }
}


const confirmDialog = ref<HTMLDialogElement | null>(null);

/**
 * The confirmation is destructive-only. A run that already stores a selection is about to lose it, so
 * the write waits behind a dialog that says so in the run's own words. A run with nothing stored has
 * nothing to destroy and the press is the write (`Slice 7.11`). The dialog is a native `<dialog>`
 * opened with `showModal()`, which is where the focus trap and the Escape close come from rather than
 * from focus code written here.
 */
function requestConfirm(): void {
    if (form.processing || confirmDialog.value?.open) return;
    if (!props.hasSelection) {
        submit();

        return;
    }

    confirmDialog.value?.showModal();
}

/** The recorded blue sparks across both parents — a count of what the record holds, not a price. */
const blueSparkCount = computed((): number =>
    form.legacies.reduce(
        (total, parent) => total + parent.sparks.filter((spark) => spark.kind === 'blue').length,
        0,
    ),
);

/*
 * The two tiles that are NOT the projection.
 *
 * `UMAMUSUME_REFERENCE.md:1073` gives the aptitude grade ladder as "1 star = +1 grade, 4 = +2, 7 = +3,
 * 10 to 18 = +4" and does not settle whether those numbers count one Spark or the ancestry in total,
 * so no summed grade shift is printed: the recorded Pinks are, and the mapping is a named absence.
 * Green and White are mid-run events (`:645`), so they are shown as recorded with their timing
 * stated, never as a career-start payoff. Neither tile feeds the projection.
 */
function recordedFactors(kinds: string[]): { parent: string; text: string }[] {
    const out: { parent: string; text: string }[] = [];

    for (const [index, parent] of form.legacies.entries()) {
        for (const spark of parent.sparks) {
            if (! kinds.includes(spark.kind)) {
                continue;
            }

            out.push({
                parent: index === 0 ? 'Parent A' : 'Parent B',
                text: `${spark.target === '' ? 'no target' : spark.target} ★${spark.stars === '' ? '?' : spark.stars}`,
            });
        }
    }

    return out;
}

const recordedPinks = computed(() => recordedFactors(['pink']));
const recordedSkillHints = computed(() => recordedFactors(['green', 'white']));

/** The Blue cap raise the server summed, read from the prop so the figure is never re-typed here. */
const blueRaise = computed((): number =>
    (props.projection ?? []).reduce((total, row) => total + row.raise, 0),
);

/**
 * Whether the draft differs from what the record already stores.
 *
 * The savebar shows Discard only when there is something to discard, so this compares the serialised
 * form against the payload the page opened with. Comparing the two JSON strings is deliberate: every
 * field in `form` is a scalar or a list of scalars, so the string is a faithful stand-in for the
 * draft and costs nothing to recompute.
 */
const isDirty = computed((): boolean => JSON.stringify(form.data()) !== pristineSnapshot);

/*
 * Discard returns the form to the state it opened in, without a round trip: the payload is already in
 * the page, so re-seeding from it is both cheaper and safer than reloading and losing the run context.
 */
function discard(): void {
    /*
     * `form.data` is a method, and `defaults()` wants the value. The cast names the payload's own type
     * rather than `typeof form.data`, which is the function: the previous form passed the getter and
     * the checker correctly refused it, leaving Discard writing nothing.
     */
    form.defaults(JSON.parse(pristineSnapshot) as ReturnType<typeof form.data>);
    form.reset();
    form.clearErrors();
}

function submit(): void {
    if (form.processing) return;
    // The payload posts exactly what the column stores: the parent is named by the Veteran it was
    // picked from, the ancestors are names, and every rank and Spark figure travels as the Trainer
    // entered it. A blank field posts as the absence rather than as a zero or an empty string, and a
    // draft Spark row with neither a target nor a star count is discarded the way the server discards
    // it, so confirming never widens the record and never narrows it either.
    form.transform((data) => ({
        ...data,
        affinity: data.affinity === '' ? null : data.affinity,
        legacies: data.legacies.map((legacy, index) => ({
            ...legacy,
            legacy_id: legacy.legacy_id === '' || legacy.legacy_id === recordedOnly ? null : Number(legacy.legacy_id),
            // StoreLegacySelectionRequest accepts an unlinked parent's own name.
            ...(legacy.legacy_id === recordedOnly && historicalNames[index] ? { name: historicalNames[index] } : {}),
            rank: legacy.rank === '' ? null : Number(legacy.rank),
            rank_letter: legacy.rank_letter === '' ? null : legacy.rank_letter,
            ancestors_rank_letters: legacy.ancestors_rank_letters.map((letter: string) => (letter === '' ? null : letter)),
            ancestors_rank: legacy.ancestors_rank.map((rank: string) => (rank === '' ? null : Number(rank))),
            ancestors_sparks: legacy.ancestors_sparks.map((list) => list
                .filter((spark) => !isBlankSpark(spark))
                .map((spark) => ({
                    kind: spark.kind,
                    category: inferCategory(spark.target ?? ''),
                    target: spark.target === '' ? null : spark.target,
                    stars: spark.stars === '' ? null : Number(spark.stars),
                }))),
            sparks: legacy.sparks.filter((spark) => !isBlankSpark(spark)).map((spark) => ({
                kind: spark.kind,
                category: inferCategory(spark.target ?? ''),
                target: spark.target === '' ? null : spark.target,
                stars: spark.stars === '' ? null : Number(spark.stars),
            })),
            pick: postedPick(legacy.sparks, legacy.pick),
        })),
    })).put(`/legacy/${props.run.id}`);

    confirmDialog.value?.close();
}

const hasAnyNode = computed(() =>
    form.legacies.some(
        (legacy, index) => assignedName(index) !== null || legacy.ancestors.some((name) => name !== ''),
    ),
);
</script>

<template>
    <AppLayout>
        <Head title="Legacy builder" />
        <template #title>Legacy builder</template>

        <h2 class="text-lg font-semibold text-ink-strong">
            {{ trainee.name }}
            <span v-if="trainee.name_ja" lang="ja" class="ml-2 text-sm font-normal text-ink-muted">
                {{ trainee.name_ja }}
            </span>
        </h2>
        <p class="mt-1 text-sm text-ink-muted">
            Run #{{ run.id }} · {{ run.scenario_label }} · {{ run.status_label }}
        </p>

        <details class="mt-3 rounded-md border border-rule bg-sunken px-3 py-2 text-sm text-ink">
            <summary class="flex cursor-pointer items-start gap-2">
                <span aria-hidden="true" class="font-mono font-bold text-ink-strong">i</span>
                <span>What this screen records</span>
            </summary>
            <p class="mt-2">{{ notice }}</p>
        </details>

        <!-- The disclosure about what is and is not saved. An assignment is in memory until Confirm,
             and saying so on the page is the difference between a Trainer who trusts the button and
             one who re-checks whether the work survived. -->
        <p class="mt-3 text-sm text-ink-muted">
            <template v-if="hasSelection">
                This run already has a Legacy selection recorded. Editing below and confirming replaces
                it; nothing is written until you confirm.
            </template>
            <template v-else>
                No Legacy selection is recorded on this run yet. Nothing is written until you confirm.
            </template>
        </p>

        <!--
            D06: the two assignments and the ways down to them, together above the editor. The editor
            below runs the full ancestry depth, so the parent pickers, the spark tally and the preview
            sit far apart; this block states both parent choices in one line each and offers one
            in-page jump to each group. The targets carry `tabindex="-1"` so the fragment lands focus
            as well as the scroll, and every group ends with a way back here. Anchors and targets
            only: the form values, dirty state and validation stay exactly where they were.
        -->
        <nav aria-labelledby="legacy-jump-heading" class="mt-4 rounded-md border border-rule bg-sunken px-3 py-2 text-sm">
            <h2 id="legacy-jump-heading" tabindex="-1" class="text-sm font-semibold text-ink-strong">Assignments</h2>
            <ul class="mt-1 space-y-1">
                <li v-for="(parent, index) in graph.parents" :key="parent.slot">
                    <span class="font-semibold text-ink-strong">{{ parent.label }}:</span>
                    <span>{{ assignedName(index) ?? 'Not chosen' }}</span>
                    <span v-if="assignedAncestors(index).length > 0" class="text-ink-muted">
                        · grandparents {{ assignedAncestors(index).join(', ') }}
                    </span>
                </li>
            </ul>
            <ul class="mt-1 flex flex-wrap gap-x-4">
                <li v-for="parent in graph.parents" :key="`jump-${parent.slot}`">
                    <a :href="`#legacy-parent-${parent.slot}`" class="inline-flex min-h-11 items-center text-ink-strong underline">
                        Go to {{ parent.label }}
                    </a>
                </li>
                <li>
                    <a href="#legacy-spark-summary" class="inline-flex min-h-11 items-center text-ink-strong underline">
                        Go to Spark summary
                    </a>
                </li>
                <li>
                    <a href="#legacy-preview" class="inline-flex min-h-11 items-center text-ink-strong underline">
                        Go to Preview
                    </a>
                </li>
            </ul>
        </nav>

        <form ref="builderForm" class="mt-4" :aria-busy="form.processing" @submit.prevent="requestConfirm">
            <!--
                The six-node graph, as a nested list. The nesting is the ancestry: the Trainee is the
                outermost item, each parent is a child of hers, and each parent's two ancestors are
                children of that parent. A screen reader reads it as "Trainee, Parent A, Grandparent
                A1, Grandparent A2, Parent B, …", which is the structure; a tree drawn as an SVG would
                be a picture of it. The connector is a left border on the nested list, so the visual
                line and the semantic nesting are the same thing (Law of Uniform Connectedness).
            -->
            <ol class="space-y-2">
                <li class="rounded-md border-2 border-rule bg-panel p-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-ink-muted">Trainee</p>
                    <p class="mt-1 text-sm font-semibold text-ink-strong">{{ trainee.name }}</p>
                </li>

                <li class="ml-3 border-l-2 border-rule pl-3">
                    <!--
                        The node and its two ancestors are one item, so the list a screen reader walks
                        is the diagram: the parent, then her own two. `AncestryNode` renders the parent
                        row; the two ancestors follow it as their own list at the same nesting depth,
                        which is why this is one `<li>` and not two siblings.
                    -->
                    <!-- The wireframe's two-parent split (`legacy-builder.html:70`): both parents are
                         children of one `g-2` grid, so the pair reads across from the container's 585px
                         and stacks below it, and `[data-layout='compact']` keeps them stacked at every
                         width. The list stays a list — every id the ancestor editors bind
                         (`rank-${slot}`, `ancestor-${slot}-${n}`) travels with the data, not with this
                         container. -->
                    <ul class="grid gap-4 g-2">
                        <li
                            v-for="(parent, index) in graph.parents"
                            :id="`legacy-parent-${parent.slot}`"
                            :key="parent.slot"
                            tabindex="-1"
                        >
                            <AncestryNode
                                :label="parent.label"
                                :name="assignedName(index)"
                                :rank="parent.rank"
                                :rank-label="parent.rank_label"
                                :is-guest="parent.is_guest"
                                :sparks="assignedSparks(index)"
                                :probability="parent.probability"
                                :control-name="`legacies.${index}.legacy_id`"
                                :model-value="form.legacies[index].legacy_id"
                                :options="historicalNames[index]
                                    ? [{ id: recordedOnly, name: 'Keep recorded name · ' + historicalNames[index] }, ...roster]
                                    : roster"
                                :error="errorFor(parent.slot)"
                                assignable
                                @update:model-value="form.legacies[index].legacy_id = String($event ?? '')"
                            />

                            <!-- The parent's two ancestors. Free text, because a Trainer's
                                 grandparents are frequently not in the local catalogue and an id
                                 column would be a second, emptier version of the same fact
                                 (ADR-0010 Consequences §2). The `<datalist>` is a spelling aid, never
                                 a requirement: a name that is not in the list is still storable, and
                                 that is the normal case. -->
                            <ol class="mt-2 ml-3 space-y-2 border-l-2 border-rule pl-3">
                                <li
                                    v-for="(ancestor, ancestorIndex) in parent.ancestors"
                                    :key="ancestor.slot"
                                     class="rounded-md border border-rule bg-panel p-3"
                                >
                                    <AncestorEditor
                                        :legacy="form.legacies[index]"
                                        :ancestor-index="ancestorIndex"
                                        :slot="parent.slot"
                                        :label="ancestor.slot"
                                        :spark-kinds="sparkKinds"
                                        :spark-targets="sparkTargets"
                                        :empty-sparks-label="ancestor.sparks_label"
                                        :error="ancestorError(index, ancestorIndex)"
                                    />

                                </li>
                            </ol>

                            <!-- The parent's recorded fields: her own rank, whether she is rented,
                                 and her Spark list. Each is entered, and each is nullable because a
                                 half-read screen is a real state (ADR-0010 Consequences §3). -->
                             <div class="mt-3 rounded-md border border-rule bg-panel p-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    {{ parent.label }} as you read her
                                </p>
                                <p class="mt-2 text-xs text-ink-muted">
                                    Own rank is unbounded and blank stays not recorded. The letter is the
                                    client's own rank letter set.
                                </p>

                                <label class="mt-3 block text-xs font-medium text-ink" :for="`rank-${parent.slot}`">
                                     Own rank
                                 </label>
                                 <BaseInput
                                     :id="`rank-${parent.slot}`"
                                     v-model="form.legacies[index].rank"
                                     type="number"
                                     min="0"
                                 />

                                <!-- The letter rank the client prints beside the star count, the same
                                     field the wizard step edits against the same request. It sits after
                                     the star count here because the Builder's browser spec pins
                                     `Own rank` to the star count input; the wizard's order is letters
                                     first, and this screen does not reorder what a spec holds. -->
                                <label class="mt-3 block text-xs font-medium text-ink" :for="`rank-letter-${parent.slot}`">
                                     Own rank (letters)
                                 </label>
                                 <BaseInput
                                     :id="`rank-letter-${parent.slot}`"
                                     v-model="form.legacies[index].rank_letter"
                                     type="text"
                                     list="known-rank-letters"
                                     autocomplete="off"
                                     autocorrect="off"
                                     autocapitalize="characters"
                                     :spellcheck="false"
                                     :error="fieldError(index, 'rank_letter')"
                                 />
                                 <p
                                     v-if="fieldError(index, 'rank_letter')"
                                     :id="`rank-letter-${parent.slot}-error`"
                                     class="mt-1 text-xs text-risk"
                                 >
                                     {{ fieldError(index, 'rank_letter') }}
                                 </p>

                                <BaseCheckbox
                                    :id="`guest-${parent.slot}`"
                                    :name="`guest-${parent.slot}`"
                                    v-model="form.legacies[index].is_guest"
                                    class="mt-3"
                                    label="Rented from a friend"
                                    :aria-label="`Rented from a friend, ${parent.label}`"
                                />

                                <fieldset class="mt-3">
                                    <legend class="text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                        Sparks
                                    </legend>

                                    <p
                                        v-if="form.legacies[index].sparks.length === 0"
                                        class="mt-1 text-xs text-ink-muted"

                                    >
                                        No Sparks recorded.
                                    </p>

                                    <ul v-else class="mt-2 space-y-2" :aria-label="`Sparks for ${assignedName(index) ?? parent.label}, and which one is primary`">
                                        <li
                                            v-for="(spark, sparkIndex) in form.legacies[index].sparks"
                                            :key="sparkIndex"
                                            class="flex flex-wrap items-end gap-2 rounded-md border border-rule bg-panel p-2"
                                        >
                                            <BaseSelect
                                                :id="`spark-kind-${parent.slot}-${sparkIndex}`"
                                                v-model="spark.kind"
                                                label="Kind"
                                                :options="Object.keys(sparkKinds).map(kind => ({ value: kind, label: sparkKinds[kind] }))"
                                              />

                                            <BaseSelect
                                                :id="`spark-category-${parent.slot}-${sparkIndex}`"
                                                v-model="spark.category"
                                                label="Category"
                                                :options="SPARK_CATEGORIES.map((category) => ({ value: category, label: category }))"
                                                @change="spark.target = ''"
                                              />

                                            <SparkTargetPicker
                                                :id="`spark-target-${parent.slot}-${sparkIndex}`"
                                                :model-value="spark.target"
                                                :targets="sparkTargets[spark.category as 'Stat' | 'Aptitude' | 'Skill'] || []"
                                                label="Target"
                                                @update:model-value="spark.target = $event"
                                            />

<BaseInput
                                                :id="`spark-stars-${parent.slot}-${sparkIndex}`"
                                                v-model="spark.stars"
                                                type="number"
                                                min="1"
                                                max="3"
                                                label="Stars"
                                              />

                                            <button
                                                type="button"
                                                class="min-h-11 rounded-full border border-rule px-3 text-sm font-semibold text-ink hover:bg-sunken transition-colors duration-150 ease-out"
                                                @click="removeSpark(index, sparkIndex)"
                                            >
                                                Remove Spark
                                                <span class="sr-only"> from {{ parent.label }}</span>
                                            </button>

                                            <!--
                                                The pick (`legacy-builder.html:78`). The wireframe draws a
                                                bare `input type="radio"` in the row's last cell; this is
                                                the shared radio, so the group, the label, and the 44px
                                                target come from one component rather than from markup
                                                written again here. The visible word is `Primary` and the
                                                row's own spark names the radio for a screen reader,
                                                because "Primary" alone would be four identical names in
                                                one group.
                                            -->
                                            <BaseRadio
                                                :id="`spark-pick-${parent.slot}-${sparkIndex}`"
                                                :name="`pick-${parent.slot}`"
                                                :model-value="form.legacies[index].pick"
                                                :value="sparkIndex"
                                                @update:model-value="form.legacies[index].pick = Number($event)"
                                            >
                                                <span aria-hidden="true" class="text-xs font-medium text-ink">Primary</span>
                                                <span class="sr-only">
                                                    Primary spark for {{ assignedName(index) ?? parent.label }}:
                                                    {{ spark.kind }} {{ spark.target || 'untitled spark' }}
                                                </span>
                                            </BaseRadio>
                                        </li>
                                    </ul>

                                    <button
                                        type="button"
                                        class="mt-2 min-h-11 rounded-md border border-rule px-3 text-sm font-medium text-ink"
                                        @click="addSpark(index)"
                                    >
                                        Add Spark
                                        <span class="sr-only"> to {{ parent.label }}</span>
                                    </button>
                                </fieldset>
                            </div>
                            <p class="mt-2 text-sm">
                                <a :href="`#legacy-parent-${parent.slot}`" class="inline-flex min-h-11 items-center text-ink-strong underline">
                                    Back to {{ parent.label }}
                                </a>
                                <a href="#legacy-jump-heading" class="ml-4 inline-flex min-h-11 items-center text-ink-strong underline">
                                    Back to assignments
                                </a>
                            </p>
                        </li>
                    </ul>
                </li>
            </ol>

            <datalist id="known-umamusume-names">
                <option v-for="name in knownNames" :key="name" :value="name" />
            </datalist>

            <datalist id="known-rank-letters">
                <option v-for="letter in rankLetters" :key="letter" :value="letter" />
            </datalist>

            <!--
                Affinity. The payload stores one grade for the pair (§1.5.4) and the Trainer read it off
                the client, so it is an entered value here. It is not computed, and the note says so,
                because the natural next question on this screen is what the grade is worth in stat
                points and the answer is that this tool does not price it (ADR-0010, D-270).
            -->
<div class="mt-4 max-w-sm">
                 <label class="block text-xs font-medium text-ink" for="affinity">Affinity for the pair</label>
                 <BaseSelect
                     id="affinity"
                     v-model="form.affinity"
                     name="affinity"
                     :options="[{ value: '', label: 'Not recorded' }, ...affinityGrades.map(grade => ({ value: grade, label: grade }))]"
                 />
                 <p class="mt-1 text-xs text-ink-muted" title="The published reference grades each link; this records the pair's own grade as read.">
                     The grade you read for the pair, not a score. This tool does not price it.
                 </p>
                 <p v-if="form.errors.affinity" class="mt-1 text-xs text-risk">{{ form.errors.affinity }}</p>
             </div>

            <!--
                C4, the spark tally: one table across the six nodes, above the preview it informs.
                Open by default because the question it answers - "will this pair carry what I need" -
                is the builder's own main question, and a collapsed disclosure would hide it behind a
                click the wireframe never drew. It is outside the form: it reads the recorded state
                and writes nothing.
            -->
            <details open id="legacy-spark-summary" tabindex="-1" class="card mt-4">
                <summary class="text-sm font-semibold text-ink-strong">Spark summary</summary>
                <div class="mt-3">
                    <SparkSummary :graph="graph" />
                </div>
                <p class="mt-2 text-sm">
                    <a href="#legacy-jump-heading" class="inline-flex min-h-11 items-center text-ink-strong underline">
                        Back to assignments
                    </a>
                </p>
            </details>

            <!--
                The preview card (`legacy-builder.html:100-121`).

                DOMAIN OVERRIDE (ADR-0020 §3): the wireframe prints `Scenario cap 1400 | From this
                legacy +32 | Starting ceiling 1432` and a "Blue total +32" tile. Those are sums — a
                predicted cap derived from the picks — and ADR-0020 §3 keeps derivation out of this
                tool: "Nothing computes a Spark firing, an affinity payout, an offspring, or an
                'expected inheritance' … it does not derive an outcome."

                This is not a new reading of that clause. `Career/LegacySelect.vue:29-30`, `:435-437`
                and `:442-444` already refused the identical figure on the identical grounds and shipped
                the absence instead, printing each parent column as the recorded spark (`★3 Blue`)
                rather than a priced sum. Two screens disagreeing about whether a number may be derived
                would be worse than one screen short of the wireframe, so this card adopts the wizard's
                shape: the columns the wireframe draws, the figures the record actually holds.
            -->
            <section class="card mt-4" aria-labelledby="legacy-preview">
                <h2 id="legacy-preview" tabindex="-1" class="text-lg font-semibold text-ink-strong">
                    Preview for a new run
                </h2>
                <p class="mt-1 text-xs text-ink-muted">
                    What these two parents add to a run, before a single turn is played. The projection
                    is this tool's arithmetic on a stated table, and it names whose rule it is beside
                    the number.
                </p>

                <p v-if="props.projection === null" class="mt-3 text-sm text-ink-muted">
                    No Legacy selection is recorded yet, so there is nothing to project. Record the two
                    parents below and the ceiling this run starts from appears here.
                </p>

                <div v-else class="mt-3 overflow-x-auto" role="region" tabindex="0" aria-label="Preview for a new run, scrollable">
                    <table class="t">
                        <thead>
                            <tr>
                                <th scope="col">Stat</th>
                                <th scope="col" class="n">Scenario cap</th>
                                <th scope="col" class="n">From this legacy</th>
                                <th scope="col" class="n">Starting ceiling</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in props.projection ?? []" :key="row.stat">
                                <th scope="row" class="text-left font-normal">{{ row.label }}</th>
                                <td class="n font-mono tabular-nums">{{ row.base }}</td>
                                <td class="n font-mono tabular-nums">
                                    <template v-if="row.raise > 0">+{{ row.raise }}</template>
                                    <span v-else class="text-ink-muted">
                                        N/A <span class="text-xs">· no recorded ★3 Blue Spark raises this stat</span>
                                    </span>
                                </td>
                                <td class="n font-mono tabular-nums font-semibold">{{ row.ceiling }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- The provenance belongs beside the figure, in words, not in a tooltip: the +16 is
                     [JP]-tagged and stale, so the projected column is this tool's arithmetic on that
                     table rather than a client reading (GP-2, D-256, TOG-3). -->
                <p v-if="props.projection !== null" class="note mt-3 text-xs text-ink-muted">{{ props.projectionNote }}</p>

                <div class="tiles mt-3 g-3">
                    <div class="tile">
                        <div class="k">Blue total</div>
                        <div class="v font-mono">{{ blueRaise > 0 ? `+${blueRaise}` : '0' }}</div>
                        <div class="mt-1 text-xs text-ink-muted">{{ blueSparkCount }} recorded</div>
                    </div>
                    <div class="tile">
                        <div class="k">Aptitude shifts</div>
                        <template v-if="recordedPinks.length > 0">
                            <div v-for="pink in recordedPinks" :key="`${pink.parent}-${pink.text}`" class="v text-sm">
                                {{ pink.text }}
                                <span class="text-xs text-ink-muted">· {{ pink.parent }}</span>
                            </div>
                        </template>
                        <div v-else class="v na">none recorded</div>
                        <p class="mt-1 text-xs text-ink-muted">
                            Shown as recorded. The reference's grade ladder (1 / 4 / 7 / 10-18 stars) does not
                            settle whether those count one Spark or the ancestry in total, so no summed grade
                            is printed.
                        </p>
                    </div>
                    <div class="tile">
                        <div class="k">Skill hints</div>
                        <template v-if="recordedSkillHints.length > 0">
                            <div v-for="hint in recordedSkillHints" :key="`${hint.parent}-${hint.text}`" class="v text-sm">
                                {{ hint.text }}
                                <span class="text-xs text-ink-muted">· {{ hint.parent }}</span>
                            </div>
                        </template>
                        <div v-else class="v na">none recorded</div>
                        <p class="mt-1 text-xs text-ink-muted">
                            These fire at the two mid-run inheritance moments, not at career start.
                        </p>
                    </div>
                </div>

                <!-- The sourced half of the old note survives (`UMAMUSUME_REFERENCE.md:1142`: a run yields
                     exactly one Blue and one Pink); the unsourced "Choosing Memory instead of a spark"
                     clause is deleted under R4. -->
                <p class="note mt-3 text-xs text-ink-muted">
                    Picking one blue per parent is the maximum this pair offers.
                </p>
                <p class="mt-2 text-sm">
                    <a href="#legacy-jump-heading" class="inline-flex min-h-11 items-center text-ink-strong underline">
                        Back to assignments
                    </a>
                </p>
            </section>

            <p
                v-if="form.errors.legacies"
                role="alert"
                class="mt-3 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk"
            >
                {{ form.errors.legacies }}
            </p>

            <!--
                The savebar (`legacy-builder.html:123-127`).

                One filled action, a status word, and a Discard that appears only when there is
                something to discard. The wireframe's status slot is `.dirty`; it reads "Unsaved legacy"
                while the draft differs from the stored selection and "Saved" once it does not.
            -->
            <div class="savebar mt-5">
                <span class="dirty" role="status">{{ isDirty ? 'Unsaved legacy' : 'Saved' }}</span>

                <button
                    v-if="isDirty"
                    type="button"
                    class="inline-flex min-h-11 items-center rounded-full border border-rule bg-raised px-4 font-semibold text-ink-strong transition-colors duration-150 ease-out hover:bg-panel"
                    :disabled="form.processing"
                    @click="discard"
                >
                    Discard
                </button>

                <a
                    :href="`/legacy/compare?runs[]=${run.id}`"
                    class="inline-flex min-h-11 items-center rounded-full border border-rule bg-raised px-4 font-semibold text-ink-strong transition-colors duration-150 ease-out hover:bg-panel"
                >
                    Compare this run
                </a>


                <!--
                    The savebar's own statement of what the press does, restored where it has to be
                    read. R4 moved this sentence into the confirm dialog and left only that copy, so
                    it became invisible to anyone who has not opened the dialog - and
                    `legacy.spec.ts:228` reads it as the note beside the action, not as dialog text.
                    The dialog keeps its own copy, because a Trainer reading the confirmation needs it
                    there too; this is the one on the bar.
                -->
                <p v-if="hasAnyNode" class="text-sm text-ink-muted">
                    Nothing is saved until you confirm.
                </p>

                <BaseButton
                    type="button"
                    variant="primary"
                    :disabled="form.processing"
                    @click="requestConfirm"
                >
                    {{ form.processing ? 'Saving…' : 'Save legacy' }}
                </BaseButton>
            </div>

            <!-- Destructive confirmation. A native `<dialog>` opened with `showModal()`: the focus
                 trap, the Escape close and the inert background are the platform's, and the shadow is
                 the one overlay elevation (Track 2-B). -->
            <dialog
                ref="confirmDialog"
                aria-labelledby="legacy-confirm-title"
                class="overlay-shadow w-full max-w-md rounded-lg border border-rule bg-panel p-6 text-ink backdrop:bg-scrim"
            >
                <h3 id="legacy-confirm-title" class="text-lg font-semibold text-ink-strong">Confirm Inheritance</h3>
                <p class="mt-2 text-sm text-ink">
                    This will replace the entire Legacy selection for this run with the values you entered.
                    Any previous selection will be lost.
                </p>
                <p class="mt-2 text-xs text-ink-muted">
                    Nothing is saved until you confirm.
                </p>
                <div class="mt-4 flex justify-end gap-2">
                    <BaseButton
                        type="button"
                        variant="secondary"
                        @click="confirmDialog?.close()"
                    >
                        Cancel
                    </BaseButton>
                    <BaseButton
                        type="button"
                        variant="primary"
                        :disabled="form.processing"
                        @click="submit"
                    >
                        {{ form.processing ? 'Saving…' : 'Confirm' }}
                    </BaseButton>
                </div>
            </dialog>
        </form>
    </AppLayout>
</template>
