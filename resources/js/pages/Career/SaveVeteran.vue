<script setup lang="ts">
/*
 * SCREEN-020, Save Veteran (`SCR-VET-003`, plan §8 D16's write half). The screen that files a finished
 * career into the Veteran library, and the first caller of `RecordVeteran`.
 *
 * The page pattern is `Career/SkillsPlanner.vue`'s: `CareerLayout`, page-level loading and error states,
 * `useForm` posting to a server-owned route.
 *
 * **What this screen is for, in the client's own words.** A Veteran is the Trainer's note about a career
 * that finished: which distances it ran, what it was good at, what happened. `design-2.0` §24 asks for a
 * tag list and a note, and that is the whole of the write. The name is not a field: the library row is a
 * pointer to the career (`ADR-0010`), so her name prints read-only through the run.
 *
 * **Three figures the brief asks for are not here, and the page says why.** Spark analysis, a legacy value
 * and a best use are `ADR-0020` §3's held computation and no table in this repository prices them, so each
 * prints `N/A` with the ruling as its disclosure rather than a score, a star rating or a sentence beginning
 * with advice. Nothing on this page recommends anything.
 *
 * **Tags are a suggestion, not a menu.** The groups come from `config('uma.veteran.suggested_tags')` in the
 * server's own order, and a Trainer can add a word of their own beside them. A tag's state is carried by
 * `aria-pressed` plus a visible check, never by colour alone, and every chip is a real `<button>` in the tab
 * order, so the keyboard path is the same path as the mouse path.
 */
import CareerLayout from '../../layouts/CareerLayout.vue';
import AbsenceValue from '../../components/AbsenceValue.vue';
import AbsenceNote from '../../components/ui/AbsenceNote.vue';
import SparkChip from '../../components/legacy/SparkChip.vue';
import { BaseButton, BaseInput, BaseTextarea } from '../../components/Form';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, nextTick, reactive, ref, watch } from 'vue';
import { useImeSafeSubmit } from '../../composables/useImeSafeSubmit';
import { useVisitState } from '../../composables/useVisitState';

interface HeldFigure {
    value: null;
    title: string;
}

interface Spark {
    kind: string;
    kind_label: string;
    target: string | null;
    stars: number | null;
}

interface GraphParent {
    slot: string;
    label: string;
    name: string | null;
    rank: number | null;
    is_guest: boolean;
    sparks: Spark[];
}

const props = defineProps<{
    run: {
        id: number;
        trainee: string;
        trainee_ja: string | null;
        scenario_label: string;
        status: string;
        status_label: string;
        recordable: boolean;
    };
    career: { turns: number; energy: number | null; fans: number | null };
    stats: Record<string, number | null>;
    counts: { skills: number; races: number };
    graph: { trainee: { name: string | null }; parents: GraphParent[] };
    spark_kinds: Record<string, string>;
    suggested_tags: Record<string, string[]>;
    limits: { max_tags: number; max_tag_length: number; max_notes_length: number };
    saved: { tags: string[]; notes: string | null } | null;
    held: { factor_analysis: HeldFigure; legacy_value: HeldFigure; best_use: HeldFigure };
    notice: string;
    absences: { label: string; reason: string }[];
    blocked: string | null;
    save_url: string;
    result_url: string;
    run_url: string;
    library_url: string;
}>();

const { visiting, visitFailed } = useVisitState();

/*
 * F-08's IME half, and the one that WRITES. This form has a free-text tag field and a note textarea
 * behind a `@submit.prevent`, so a composing Enter in either would save the Veteran before the
 * Trainer finished naming it. The five keydown handlers elsewhere in the app already guard
 * `isComposing`, but a native form submit has no handler to guard — hence the shared composable.
 * `save` is unchanged: the guard only cancels a submit while a composition is open.
 */
const saveForm = ref<HTMLFormElement | null>(null);
useImeSafeSubmit(saveForm);

const form = useForm<{ tags: string[]; notes: string }>({
    tags: props.saved?.tags ?? [],
    notes: props.saved?.notes ?? '',
});

/**
 * The refusal that is not about a field of this form.
 *
 * `StoreVeteranRequest::withValidator()` adds its `run` error after validation (the run is not
 * `Completed`, so it cannot be filed as a Veteran), and `run` is deliberately not a key of this
 * form: the page writes tags and notes, and the run arrives in the URL. Inertia types `errors` from
 * the form's own shape, so reading `form.errors.run` is a type error by construction, not a typo.
 * The bag is read as a record here for exactly the keys the server may add that this form does not
 * own, which keeps the typed access for the fields it does own (`form.errors.notes`).
 */
const runError = computed<string | null>(() => {
    const errors = form.errors as Record<string, string | undefined>;

    return errors.run ?? null;
});

/** Every tag the screen offers, in the server's order. Used to tell a suggestion from the Trainer's own word. */
const suggestions = computed<string[]>(() => Object.values(props.suggested_tags).flat());

// Match StoreVeteranRequest's trimmed, case-insensitive identity. Keep the first spelling.
const tagKey = (tag: string): string => tag.trim().toLowerCase();
const customTags = computed<string[]>(() => form.tags.filter((tag) => !suggestions.value.some((item) => tagKey(item) === tagKey(tag))));

const statLabels: { key: string; label: string }[] = [
    { key: 'Speed', label: 'Speed' },
    { key: 'Stamina', label: 'Stamina' },
    { key: 'Power', label: 'Power' },
    { key: 'Guts', label: 'Guts' },
    { key: 'Wit', label: 'Wit' },
];

// True when no stat was recorded, which is the only case where all five markers share one reason.
// A partially recorded group keeps its per-field markers: the sentence "Not recorded: Speed, Wit"
// names what is missing, which is the correspondence the mixed case needs.
const everyStatAbsent = computed((): boolean =>
    statLabels.every((stat) => props.stats[stat.key] === null),
);

function isSelected(tag: string): boolean {
    return form.tags.some((item) => tagKey(item) === tagKey(tag));
}

const announcement = ref('');

function toggleTag(tag: string): void {
    const selecting = !isSelected(tag);

    form.tags = selecting
        ? [...form.tags, tag]
        : form.tags.filter((selected) => tagKey(selected) !== tagKey(tag));

    // Announced because `aria-pressed` alone is silent for a Trainer using a keyboard with the chip list
    // already focused: the state of the row they are looking at changed, and nothing moved.
    announcement.value = `${tag} ${selecting ? 'tagged' : 'untagged'}.`;
}

const newTag = ref('');

/**
 * Adds the Trainer's own word. Deduplicated without regard to case, because the server de-duplicates the same way
 * (`StoreVeteranRequest::prepareForValidation()`), and a chip that silently vanished on save would look like
 * the write failed.
 */
function addCustomTag(): void {
    const tag = newTag.value.trim();

    if (isSelected(tag)) {
        announcement.value = `${tag} is already tagged.`;
        return;
    }
    if (tag === '') {
        return;
    }

    form.tags = [...form.tags, tag];
    newTag.value = '';
    announcement.value = `Tag added: ${tag}.`;
}

const tagErrors = computed<string[]>(() => {
    const errors = new Set<string>();

    Object.entries(form.errors).forEach(([field, message]) => {
        if (field === 'tags' || field.startsWith('tags.')) {
            errors.add(message);
        }
    });

    return [...errors];
});

const saving = reactive({ busy: false });

/*
 * An existing record is rewritten in place: the same row, the same library position, and the previous
 * tags and note are gone rather than versioned. A first save has nothing to lose, so the gate is only
 * armed when `props.saved` names a record already filed (AUD-20261102-007 F-02).
 */
const overwriteAcknowledged = ref(props.saved === null);

const feedback = ref('');
const alert = ref<HTMLElement | null>(null);
const uncertain = 'Veteran save not confirmed. Check the Veteran library before trying again.';

watch(() => JSON.stringify([props.run.id, props.saved?.tags, props.saved?.notes]), () => {
    overwriteAcknowledged.value = props.saved === null;
});
watch(() => props.run.id, () => {
    form.tags = [...(props.saved?.tags ?? [])];
    form.notes = props.saved?.notes ?? '';
    newTag.value = '';
    form.clearErrors();
});

function warn(message = uncertain): false {
    overwriteAcknowledged.value = props.saved === null;
    feedback.value = message;
    void nextTick(() => alert.value?.focus());
    return false;
}

function save(): void {
    if (!overwriteAcknowledged.value || saving.busy || form.processing || !props.run.recordable || props.blocked !== null) {
        return;
    }

    saving.busy = true;
    feedback.value = '';
    form.clearErrors();
    const run = props.run.id;
    const expected = `Veteran saved: ${props.run.trainee}.`;
    const notes = form.notes.trim() || null;
    const tags = [...form.tags];
    form.post(props.save_url, {
        preserveScroll: true,
        onBeforeUpdate: page => {
            const { veteran } = page.props as { veteran?: { run_id: number; tags: string[]; notes: string | null } };
            const accepted = page.component === 'Veterans/Show' && page.props.flash?.status === expected
                && !page.props.flash.error && !Object.keys(page.props.errors ?? {}).length
                && veteran?.run_id === run && veteran.notes === notes
                && JSON.stringify(veteran.tags) === JSON.stringify(tags);
            if (!accepted) {
                const here = page.component === 'Career/SaveVeteran';
                page.props.flash = { ...page.props.flash, status: here ? null : uncertain };
                if (here) warn(Object.values(page.props.errors ?? {})[0] || uncertain);
            }
        },
        onHttpException: () => warn(),
        onNetworkError: () => warn(),
        onCancel: () => warn(),
        onFinish: () => {
            saving.busy = false;
        },
    });
}
</script>

<template>
    <CareerLayout
        :trainee="props.run.trainee"
        :scenario-label="props.run.scenario_label"
        :status-label="props.run.status_label"
        :run-url="props.run_url"
    >
        <Head :title="`Save Veteran: ${props.run.trainee}`" />
        <template #title>Save Veteran</template>

        <p v-if="visiting" role="status" class="mb-4 text-sm text-ink-muted">Loading…</p>
        <p v-if="visitFailed && !feedback" role="alert" class="mb-4 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk">
            This screen did not load. Check the Veteran library before trying again.
        </p>

        <p v-if="feedback" ref="alert" role="alert" tabindex="-1" class="my-3 rounded-md border border-risk bg-raised p-3 text-sm text-risk">
            {{ feedback }}
            <a v-if="feedback === uncertain" :href="props.library_url" class="inline-flex min-h-11 items-center underline">Veteran library</a>
        </p>

        <!-- A career that has not finished cannot be filed. The refusal names the status it actually holds
             and the two doors that lead onward, rather than showing a form whose save button would only fail. -->
        <section
            v-if="props.blocked !== null"
            aria-labelledby="blocked-heading"
            class="mt-4 rounded-md border border-rule bg-panel p-4"
        >
            <h2 id="blocked-heading" class="text-lg font-semibold text-ink-strong">Nothing to file yet</h2>
            <p role="status" class="mt-2 text-sm text-ink">{{ props.blocked }}</p>
            <p class="mt-3 flex flex-wrap gap-3 text-sm">
                <Link href="/training-runs" class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 text-ink hover:bg-sunken transition-colors duration-150 ease-out">Open the run list</Link>
                <a :href="props.run_url" class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 text-ink hover:bg-sunken transition-colors duration-150 ease-out">This career's record</a>
            </p>
        </section>

        <template v-else>
            <!-- Step 1 of the brief's workflow: review what the career recorded, before tagging it. -->
            <section aria-labelledby="review-heading" class="mt-4 rounded-md border border-rule bg-panel p-4">
                <h2 id="review-heading" class="text-lg font-semibold text-ink-strong">What this career recorded</h2>
                <p class="mt-1 text-sm text-ink-muted">
                    Read back from the run. Nothing here is derived, and the library adds your tags and note to it.
                </p>

                <dl class="mt-3 grid grid-cols-2 gap-x-6 gap-y-3 text-sm min-[761px]:grid-cols-4">
                    <div>
                        <dt class="text-xs text-ink-muted">Trainee</dt>
                        <dd class="text-ink-strong">
                            {{ props.run.trainee }}<span v-if="props.run.trainee_ja" lang="ja" class="ml-1 text-ink-muted">{{ props.run.trainee_ja }}</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-ink-muted">Turns logged</dt>
                        <dd class="text-ink-strong">{{ props.career.turns }}</dd>
                    </div>
                    <div>
                        <!-- Named for what is counted. The pivot holds Suggested and Skipped rows beside the
                             acquired ones, and `race_entries` holds NotOffered and Skipped rows beside the
                             finished ones, so "learned" and "run" would claim a filter this number does not
                             apply (`SCR-CAR-018` rules that a skipped race is not a race the career ran). -->
                        <dt class="text-xs text-ink-muted">Skills recorded</dt>
                        <dd class="text-ink-strong">{{ props.counts.skills }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-ink-muted">Races entered</dt>
                        <dd class="text-ink-strong">{{ props.counts.races }}</dd>
                    </div>
                    <template v-if="!everyStatAbsent">
                        <div v-for="stat in statLabels" :key="stat.key">
                            <dt class="text-xs text-ink-muted">{{ stat.label }}</dt>
                            <dd class="text-ink-strong">
                                <template v-if="props.stats[stat.key] !== null">{{ props.stats[stat.key] }}</template>
                                <AbsenceValue
                                    v-else
                                    reason="This run logged no turn, so it recorded no value for this stat."
                                    compact
                                />
                            </dd>
                        </div>
                    </template>
                </dl>

                <!--
                  Five stats, one reason. A run that logged no turn recorded none of them, so the five
                  markers above would repeat the same sentence five times and bury the two counts that
                  ARE recorded. When every stat is absent the sentence is printed once here instead,
                  which is what `AbsenceNote` exists for; when any stat IS recorded the rows keep their
                  own markers, because a mixed group needs per-field correspondence rather than a
                  single sentence that would not say which figures are missing.
                -->
                <AbsenceNote
                    v-if="everyStatAbsent"
                    class="mt-2"
                    :labels="statLabels.map((stat) => stat.label)"
                />

                <h3 class="mt-4 text-lg font-semibold text-ink-strong">Sparks it carries</h3>
                <p v-if="props.graph.parents.length === 0" class="mt-1 text-sm text-ink-muted" role="status">
                    This career records no parents, so it carries no Sparks. A parent is chosen on the Legacy Lab.
                </p>
                <ul v-else class="mt-2 space-y-3">
                    <li v-for="parent in props.graph.parents" :key="parent.slot" class="text-sm">
                        <span class="font-semibold text-ink-strong">{{ parent.label }}</span>
                        <AbsenceValue
                                v-if="parent.name === null"
                                reason="You have not recorded a parent for this slot."
                                compact
                            />
                            <span v-else class="text-ink">{{ parent.name }}</span>
                        <span v-if="parent.is_guest" class="ml-2 text-xs text-ink-muted">(rented)</span>
                        <span v-if="parent.rank !== null" class="ml-2 text-xs text-ink-muted">Rank: {{ parent.rank }}</span>
                        <span v-else class="ml-2 text-xs text-ink-muted">Rank not recorded</span>
                        <ul v-if="parent.sparks.length > 0" class="mt-1 flex flex-wrap gap-2">
                            <li v-for="(spark, sparkIndex) in parent.sparks" :key="`${parent.slot}-${sparkIndex}`">
                                <SparkChip
                                    :kind-label="props.spark_kinds[spark.kind] ?? spark.kind_label ?? spark.kind"
                                    :target="spark.target"
                                    :stars="spark.stars"
                                />
                            </li>
                        </ul>
                        <p v-else class="mt-1 text-xs text-ink-muted">No Spark recorded on this parent.</p>
                    </li>
                </ul>
            </section>

            <!-- The three figures `screen-spec-2.0` §24 asks for. Held, printed as held, with the ruling as
                 the reason. A number here would be an invention, and a sentence of advice would be a
                 recommendation `ADR-0020` §3 keeps out of the record screens. -->
            <section aria-labelledby="held-heading" class="mt-4 rounded-md border border-rule bg-panel p-4">
                <h2 id="held-heading" class="text-lg font-semibold text-ink-strong">Not computed</h2>
                <dl class="mt-2 grid gap-3 text-sm min-[761px]:grid-cols-3">
                    <div v-for="(figure, name) in props.held" :key="name">
                        <dt class="text-xs text-ink-muted">{{ name === 'factor_analysis' ? 'Spark analysis' : name === 'legacy_value' ? 'Legacy value' : 'Best use' }}</dt>
                        <dd class="text-ink-strong">
                            <AbsenceValue :reason="figure.title" compact />
                        </dd>
                    </div>
                </dl>
            </section>

            <!-- Step 2: tag it. Suggestions first, grouped in the server's order, then the Trainer's own words. -->
            <form ref="saveForm" class="mt-4" @submit.prevent="save">
                <fieldset :disabled="saving.busy" class="min-w-0 space-y-4">
                <section aria-labelledby="tags-heading" class="rounded-md border border-rule bg-panel p-4">
                    <h2 id="tags-heading" class="text-lg font-semibold text-ink-strong">Tags</h2>
                    <p id="tags-help" class="mt-1 text-sm text-ink-muted">
                        Suggestions, not a fixed list. Choose any of these, or add a word of your own below.
                    </p>

                    <p v-if="runError !== null" id="tag-run-error" role="alert" class="mt-2 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk">
                        {{ runError }}
                    </p>

                    <div v-for="(groupTags, group) in props.suggested_tags" :key="group" class="mt-3">
                        <h3 class="text-lg font-semibold text-ink-strong">{{ group }}</h3>
                        <div class="mt-1 flex flex-wrap gap-2">
                            <button
                                v-for="tag in groupTags"
                                :key="tag"
                                type="button"
                                class="inline-flex min-h-11 items-center gap-1 rounded-full border border-rule px-3 text-sm font-semibold text-ink aria-pressed:bg-pick aria-pressed:font-bold aria-pressed:text-on-pick"
                                :aria-pressed="isSelected(tag)"
                                aria-describedby="tags-help"
                                @click="toggleTag(tag)"
                            >
                                <!-- The dot is the non-colour half of the state: `aria-pressed` carries it to
                                     assistive tech, the gold fill carries it to sight, and neither is relied
                                     on alone (`DESIGN.md` §1.4.1). The badge's tick glyph is deliberately not
                                     used here: `ProvenanceBadge` owns it, and `CareerBuildTargetTest` sweeps
                                     every component source for it, comment included. -->
                                <span v-if="isSelected(tag)" aria-hidden="true" class="mr-0.5">●</span>
                                {{ tag }}
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-end gap-2">
                        <BaseInput
                            v-model="newTag"
                            id="custom-tag"
                            type="text"
                            autocorrect="off"
                            autocapitalize="none"
                            :spellcheck="false"
                            :maxlength="props.limits.max_tag_length"
                            :aria-describedby="tagErrors.length > 0 ? 'tag-errors' : 'tags-help'"
                            placeholder="Any word you would search by"
                            label="Your own tag"
                        />
                        <BaseButton
                            type="button"
                            variant="secondary"
                            :disabled="newTag.trim() === ''"
                            @click="addCustomTag"
                        >
                            Add tag
                        </BaseButton>
                    </div>

                    <ul v-if="customTags.length > 0" class="mt-2 flex flex-wrap gap-2">
                        <li v-for="tag in customTags" :key="`custom-${tag}`">
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center gap-1 rounded-full border border-rule bg-pick px-3 text-sm font-semibold text-on-pick"
                                aria-pressed="true"
                                @click="toggleTag(tag)"
                            >
                                <span aria-hidden="true">●</span>
                                {{ tag }}
                                <span class="sr-only">tagged. Choose to remove.</span>
                            </button>
                        </li>
                    </ul>

                    <p role="status" aria-live="polite" class="mt-2 text-sm text-ink-muted">
                        {{ announcement }}
                    </p>

                    <ul v-if="tagErrors.length > 0" id="tag-errors" class="mt-2 space-y-1">
                        <li
                            v-for="message in tagErrors"
                            :key="message"
                            role="alert"
                            class="rounded-md border border-risk bg-raised px-3 py-1 text-sm text-risk"
                        >
                            {{ message }}
                        </li>
                    </ul>
                </section>

                <section aria-labelledby="note-heading" class="rounded-md border border-rule bg-panel p-4">
                    <h2 id="note-heading" class="text-lg font-semibold text-ink-strong">Note</h2>
                    <BaseTextarea
                        v-model="form.notes"
                        id="veteran-notes"
                        name="notes"
                        :rows="4"
                        :maxlength="props.limits.max_notes_length"
                        label="What you want to remember about this career"
                        :hint="`Free text, up to ${props.limits.max_notes_length} characters. Printed on the library's detail screen exactly as you write it.`"
                        :error="form.errors.notes"
                    />

                <div class="flex flex-wrap items-center gap-3">
                    <BaseButton
                        type="submit"
                        variant="primary"
                        :disabled="form.processing || saving.busy || !overwriteAcknowledged"
                    >
                        {{ form.processing ? 'Saving…' : (props.saved === null ? 'Save Veteran' : 'Update Veteran') }}
                    </BaseButton>

                    <!-- The overwrite gate. It appears only when a record is already filed, because a
                         first save has nothing to replace. (AUD-20261102-007 F-02) -->
                    <label v-if="props.saved !== null" class="flex items-start gap-2 text-sm">
                        <input
                            id="overwrite-acknowledged"
                            v-model="overwriteAcknowledged"
                            type="checkbox"
                            class="mt-0.5"
                        />
                        <span>
                            This replaces the Veteran already filed for this career: its tags and note are
                            rewritten, and the previous text is not kept.
                        </span>
                    </label>
                    <Link :href="props.result_url" class="inline-flex min-h-11 items-center text-sm text-ink underline">Back to the result</Link>
                    <Link :href="props.library_url" class="inline-flex min-h-11 items-center text-sm text-ink underline">Open the library</Link>
                </div>
                </section>
                </fieldset>
            </form>

            <!-- Step 3 is the save itself: the button above posts to `runs.veteran.store` and the library row
                 lands or rewrites in one step, so there is no second confirmation to click through. -->
            <!-- UX-19: the absence list is honest but it is a footnote, and an always-open "NOT IN THIS
                 BUILD" heading took first-viewport space the save action owns. Collapsed by default,
                 reachable in one click, same content. -->
            <details class="mt-4 rounded-md border border-rule bg-panel p-4">
                <summary id="absences-heading" class="flex min-h-11 cursor-pointer items-center text-lg font-semibold text-ink-strong">NOT IN THIS BUILD</summary>
                <ul class="mt-2 space-y-2 text-sm">
                    <li v-for="absence in props.absences" :key="absence.label">
                        <span class="text-ink">{{ absence.label }}</span>: {{ absence.reason }}
                    </li>
                </ul>
            </details>
        </template>
    </CareerLayout>
</template>
