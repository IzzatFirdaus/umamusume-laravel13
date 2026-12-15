<script setup lang="ts">
/**
 * The run-identity door (`C6b.1`, KI-144).
 *
 * The Cockpit used to host these four forms inside its `Career tools` disclosure. That disclosure
 * was the interim home for writes the retired record screen owned, and its retirement needs each
 * write to have a door of its own. This is the identity one.
 *
 * Every form PUTs to `run.update_url` (`runs.update`) — the route and validator that already own
 * these columns — so the door adds a page and no write path. Validation feedback therefore lands
 * where it always did: `form.errors` from that request.
 */
import type { VisitOptions } from '@inertiajs/core';
import { computed, nextTick, ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

import CareerLayout from '../../layouts/CareerLayout.vue';
import BaseInput from '../../components/Form/BaseInput.vue';
import BaseSelect from '../../components/Form/BaseSelect.vue';
import LinkButton from '../../components/Form/LinkButton.vue';
import PageHeader from '../../components/ui/PageHeader.vue';

const props = defineProps<{
    run: {
        id: number;
        trainee: string;
        trainee_ja: string | null;
        status: string;
        status_label: string;
        scenario: string | null;
        scenario_label: string;
        status_labels: Record<string, string>;
        scenarios: Record<string, string>;
        umamusume_id: number;
        current_objective_index: number | null;
        run_url: string;
        update_url: string;
        deck_url: string;
    };
    identity: {
        trainee_rarity: number | null;
        potential_level: number | null;
        growth_rate: Record<string, number | null> | null;
        stat_order: string[];
        caps: Record<string, { entered: number | null; scenario: number }>;
    };
    gradeObjectives: { index: number; name: string }[];
}>();

/**
 * The request's own column name for an entered ceiling, so this page spells none of them.
 *
 * The return is the template-literal type rather than `string`: the result is used to index
 * `identityForm` (twice: the `Object.fromEntries` above and the `v-model` below), and a bare `string`
 * makes both an implicit `any`. The keys are exactly the ones `runAttributes()`/`StoreRunRequest`
 * accept, spelled `cap_<lowercased stat>`, so the template literal states the same rule the server does.
 */
type CapColumn = `cap_${string}`;

const capColumn = (stat: string): CapColumn => `cap_${stat.toLowerCase()}`;

/**
 * What this page is for, in one line, under the one `h1`.
 *
 * Names the writer in words rather than printing it: a route is a URL, and a URL under a heading is an
 * address bar in the middle of a sentence (S18-05). The form still posts to `props.run.update_url`.
 */
const lede = computed(() => 'The identity fields the Cockpit used to hold. Every change saves through this run\'s own update route.');

// Inertia preserves local drafts on PUT. Read siblings from the latest response at dispatch,
// never from a different editor's unsaved draft or a snapshot taken when this page mounted.
const base = () => ({
    umamusume_id: String(props.run.umamusume_id),
    status: props.run.status,
    scenario: props.run.scenario ?? '',
    current_objective_index: String(props.run.current_objective_index ?? ''),
});

const statusForm = useForm(base());
const scenarioForm = useForm(base());
const periodForm = useForm(base());
const busy = ref(false);
const saved = ref('');
const message = ref('');
const warning = ref<HTMLElement | null>(null);
const uncertain = 'Update not confirmed. Check the Cockpit before making another change.';

function notify(text = uncertain): false {
    message.value = text;
    void nextTick(() => warning.value?.focus());
    return false;
}

function options(section: string, matches: (run: typeof props.run, identity: typeof props.identity) => boolean): VisitOptions {
    const { id, umamusume_id } = props.run;
    busy.value = true;
    saved.value = '';
    message.value = '';
    return {
        preserveScroll: true,
        onBeforeUpdate: page => {
            const { run, identity } = page.props as Partial<typeof props>;
            const error = Object.values(page.props.errors ?? {})[0];
            const here = page.component === 'Career/RunSettings';
            if (here && run?.id === id && run.umamusume_id === umamusume_id && identity
                && !error && !page.props.flash?.error && page.props.flash?.status === 'Run updated.'
                && matches(run, identity)) {
                saved.value = section;
            } else {
                page.props.flash = { ...page.props.flash, status: here ? null : uncertain };
                if (here) notify(error || uncertain);
            }
        },
        onHttpException: () => notify(),
        onNetworkError: () => notify(),
        onCancel: () => notify(),
        onFinish: () => { busy.value = false; },
    };
}

function update(form: typeof statusForm, key: 'status' | 'scenario' | 'current_objective_index'): void {
    if (busy.value) return;
    const data = { ...base(), [key]: form[key] };
    form.transform(() => data).put(props.run.update_url, options(key, run =>
        Object.entries(data).every(([field, value]) => String(run[field as keyof typeof data] ?? '') === value),
    ));
}

/*
 * The identity form's own key set, stated rather than inferred.
 *
 * The ceiling columns are spread in from `props.identity.caps` (`...Object.fromEntries(...)`), so an
 * inferred type knows only the four literal keys above the spread and the `cap_*` columns arrive
 * through an index signature that the inference drops. The template and `transform()` below both
 * index this object by `capColumn(stat)`, so the shape is written out: the four identity fields as
 * `string`, one `cap_<stat>` per stat, and `growth_rate` as a stat-keyed map.
 */
type IdentityForm = {
    umamusume_id: string;
    status: string;
    trainee_rarity: string;
    potential_level: string;
    growth_rate: Record<string, string>;
} & Record<CapColumn, string>;

const identityForm = useForm<IdentityForm>({
    umamusume_id: String(props.run.umamusume_id),
    status: props.run.status,
    trainee_rarity: props.identity.trainee_rarity === null ? '' : String(props.identity.trainee_rarity),
    potential_level: props.identity.potential_level === null ? '' : String(props.identity.potential_level),
    // The entered ceilings, prefilled with what the run holds. An empty field is a clear rather than
    // a no-op, which is why they ride this form's key set at all (`ADR-0025`). The stats come from
    // the server's map, so this page names none of them.
    ...Object.fromEntries(
        Object.entries(props.identity.caps).map(([stat, ceiling]) => [
            capColumn(stat),
            ceiling.entered === null ? '' : String(ceiling.entered),
        ]),
    ) as Record<string, string>,
    growth_rate: Object.fromEntries(
        props.identity.stat_order.map((stat) => {
            const value = props.identity.growth_rate?.[stat];

            return [stat, value === null || value === undefined ? '' : String(value)];
        }),
    ) as Record<string, string>,
});

const saveIdentity = (): void => {
    if (busy.value) return;
    const draft = identityForm.data();
    const status = props.run.status;
    identityForm
        // An empty field is "not stated" and `0` is a real figure, so the two are kept apart here
        // rather than collapsed by a `Number('')` on the way out (D-220). A growth row with nothing
        // stated is `null` rather than five nulls: the request's own contract is that a run which
        // stated no growth stores no row.
        .transform((data) => {
            const growth = Object.fromEntries(
                Object.entries(data.growth_rate).map(([stat, value]) => [stat, value === '' ? null : Number(value)]),
            );

            // A ceiling field with nothing in it is a clear, which is the statement "use the
            // scenario's own bound" — never a zero the client never showed.
            const ceilings = Object.fromEntries(
                Object.keys(props.identity.caps).map((stat) => {
                    const column = capColumn(stat);
                    const value = data[column];

                    return [column, value === '' || value === undefined ? null : Number(value)];
                }),
            );

            return {
                ...data,
                status,
                umamusume_id: String(props.run.umamusume_id),
                ...ceilings,
                trainee_rarity: data.trainee_rarity === '' ? null : Number(data.trainee_rarity),
                potential_level: data.potential_level === '' ? null : Number(data.potential_level),
                growth_rate: Object.values(growth).every((value) => value === null) ? null : growth,
            };
        })
        .put(props.run.update_url, options('identity', (run, identity) =>
            run.status === status && String(identity.trainee_rarity ?? '') === draft.trainee_rarity
            && String(identity.potential_level ?? '') === String(draft.potential_level)
            && Object.entries(draft.growth_rate).every(([stat, value]) => String(identity.growth_rate?.[stat] ?? '') === String(value))
            && Object.keys(props.identity.caps).every(stat => identity.caps?.[stat]
                && String(identity.caps[stat].entered ?? '') === String(draft[capColumn(stat)])),
        ));
};
</script>

<template>
    <CareerLayout
        :trainee="props.run.trainee"
        :trainee-ja="props.run.trainee_ja"
        :scenario-label="props.run.scenario_label"
        :status-label="props.run.status_label"
        :status="props.run.status"
        :position="null"
        :run-url="props.run.run_url"
        current="settings"
    >
        <Head :title="`Run settings: ${props.run.trainee}`" />

        <template #head>
            <PageHeader eyebrow="Run settings" :title="props.run.trainee" :description="lede">
                <template #actions>
                    <LinkButton :href="props.run.run_url" variant="secondary" size="sm">
                        Back to Cockpit
                    </LinkButton>
                </template>
            </PageHeader>
        </template>

        <section aria-labelledby="run-settings-heading" class="card mt-4">
            <h2 id="run-settings-heading" class="text-lg font-semibold text-ink-strong">Run identity</h2>
            <p class="sub">
                What this run was recorded as. Every field writes through the run's own update route,
                so an edit here is the same edit the Cockpit made.
            </p>

            <p v-if="message" ref="warning" tabindex="-1" role="alert" class="my-3 rounded-md border border-risk p-3 text-sm text-risk">
                {{ message }}
            </p>
            <fieldset :disabled="busy" class="min-w-0">
            <ul class="mt-3 flex flex-wrap items-end gap-4 text-sm">
                <li class="flex flex-col gap-1">
                    <label for="status" class="text-ink-muted">Status</label>
                    <form @submit.prevent="update(statusForm, 'status')">
                        <BaseSelect
                            id="status"
                            v-model="statusForm.status"
                            name="status"
                            :options="Object.keys(props.run.status_labels).map(value => ({ value: value, label: props.run.status_labels[value] }))"
                        />
                        <button
                            type="submit"
                            class="mt-1 inline-flex min-h-11 items-center rounded-full border-2 border-rule px-4 font-bold text-ink-strong disabled:opacity-60"
                            :disabled="busy"
                        >
                            {{ statusForm.processing ? 'Saving…' : 'Change status' }}
                        </button>
                        <p v-if="saved === 'status' && !statusForm.isDirty" role="status" class="mt-1 text-xs text-ink-muted">Saved.</p>
                        <p v-if="!message && Object.keys(statusForm.errors).length" role="alert" class="mt-1 text-xs text-risk">{{ Object.values(statusForm.errors).join(' ') }}</p>
                    </form>
                </li>

                <li class="flex flex-col gap-1">
                    <label for="scenario" class="text-ink-muted">Scenario</label>
                    <form @submit.prevent="update(scenarioForm, 'scenario')">
                        <BaseSelect
                            id="scenario"
                            v-model="scenarioForm.scenario"
                            name="scenario"
                            :options="[{ value: '', label: 'No scenario set' }, ...Object.keys(props.run.scenarios).map(key => ({ value: key, label: props.run.scenarios[key] }))]"
                        />
                        <button
                            type="submit"
                            class="mt-1 inline-flex min-h-11 items-center rounded-full border-2 border-rule px-4 font-bold text-ink-strong disabled:opacity-60"
                            :disabled="busy"
                        >
                            {{ scenarioForm.processing ? 'Saving…' : 'Change scenario' }}
                        </button>
                        <p v-if="saved === 'scenario' && !scenarioForm.isDirty" role="status" class="mt-1 text-xs text-ink-muted">Saved.</p>
                        <p v-if="!message && Object.keys(scenarioForm.errors).length" role="alert" class="mt-1 text-xs text-risk">{{ Object.values(scenarioForm.errors).join(' ') }}</p>
                    </form>
                </li>

                <li v-if="props.gradeObjectives.length > 0" class="flex flex-col gap-1">
                    <label for="current_objective_index" class="text-ink-muted">Result Point period</label>
                    <form @submit.prevent="update(periodForm, 'current_objective_index')">
                        <BaseSelect
                            id="current_objective_index"
                            v-model="periodForm.current_objective_index"
                            name="current_objective_index"
                            :options="[{ value: '', label: 'Not reported' }, ...props.gradeObjectives.map(objective => ({ value: String(objective.index), label: objective.index + '. ' + objective.name }))]"
                        />
                        <button
                            type="submit"
                            class="mt-1 inline-flex min-h-11 items-center rounded-full border-2 border-rule px-4 font-bold text-ink-strong disabled:opacity-60"
                            :disabled="busy"
                        >
                            {{ periodForm.processing ? 'Saving…' : 'Report period' }}
                        </button>
                        <p v-if="saved === 'current_objective_index' && !periodForm.isDirty" role="status" class="mt-1 text-xs text-ink-muted">Saved.</p>
                        <p v-if="!message && Object.keys(periodForm.errors).length" role="alert" class="mt-1 text-xs text-risk">{{ Object.values(periodForm.errors).join(' ') }}</p>
                    </form>
                </li>

                <li class="flex flex-col gap-1">
                    <span class="text-ink-muted">Trainee rarity and potential</span>
                    <form @submit.prevent="saveIdentity" class="flex flex-col gap-2">
                        <span class="flex flex-wrap items-end gap-3">
                            <BaseSelect
                                id="trainee_rarity"
                                v-model="identityForm.trainee_rarity"
                                name="trainee_rarity"
                                label="Rarity"
                                :options="[{ value: '', label: 'Not stated' }, ...[1, 2, 3].map(rarity => ({ value: String(rarity), label: '★' + String(rarity) }))]"
                            />
                            <label for="potential_level" class="flex flex-col gap-1">
                                <span class="text-xs text-ink-muted">Potential Level</span>
                                <BaseInput
                                    id="potential_level"
                                    v-model="identityForm.potential_level"
                                    type="number"
                                    name="potential_level"
                                    min="1"
                                    max="5"
                                />
                            </label>
                        </span>
                        <fieldset class="flex flex-wrap items-end gap-3">
                            <legend class="text-xs text-ink-muted">Growth rate</legend>
                            <label
                                v-for="stat in props.identity.stat_order"
                                :key="stat"
                                :for="`growth_rate_${stat}`"
                                class="flex flex-col gap-1"
                            >
                                <span class="text-xs text-ink-muted">{{ stat }}</span>
                                <span class="flex items-center gap-1">
                                    <BaseInput
                                        :id="`growth_rate_${stat}`"
                                        v-model="identityForm.growth_rate[stat]"
                                        type="number"
                                        :name="`growth_rate[${stat}]`"
                                        min="0"
                                        max="30"
                                    />
                                    <span class="text-ink-muted">%</span>
                                </span>
                            </label>
                        </fieldset>
                        <fieldset class="flex flex-wrap items-end gap-3">
                            <legend class="text-xs text-ink-muted">Stat ceilings</legend>
                            <!-- The ceiling the client shows for this run, entered rather than computed
                                 (`ADR-0025`): nothing here derives it from sparks or card effects. The
                                 published figure stays printed beside the field, so an entered ceiling is
                                 never read as the scenario's own arithmetic. -->
                            <label
                                v-for="(ceiling, stat) in props.identity.caps"
                                :key="stat"
                                class="flex flex-col gap-1"
                            >
                                <span class="text-xs text-ink-muted">{{ stat }}</span>
                                <span class="flex items-center gap-1">
                                    <BaseInput
                                        :id="`ceiling_${stat}`"
                                        v-model="identityForm[capColumn(String(stat))]"
                                        type="number"
                                        :name="capColumn(String(stat))"
                                        :aria-label="`${stat} ceiling`"
                                        min="1"
                                    />
                                    <!-- R8 E-03 (P-5 ruling): the caption names the quantity it holds. This
                                         figure is the scenario's published FLOOR — an entered run ceiling
                                         replaces it for this run — so it says `floor`, the same word the
                                         Cockpit strip uses. The input's accessible name stays `${stat}
                                         ceiling` and the title is unchanged; only the visible word moves. -->
                                    <span
                                        class="text-xs text-ink-muted"
                                        title="The figure this scenario publishes in its own cap table. An entered ceiling replaces it for this run; leaving the field empty restores it."
                                    >Scenario floor {{ ceiling.scenario }}</span>
                                </span>
                            </label>
                        </fieldset>
                        <p v-if="identityForm.isDirty" class="text-xs text-ink-muted">Unsaved changes.</p>
                        <button
                            type="submit"
                            class="mt-1 inline-flex min-h-11 w-fit items-center rounded-full border-2 border-rule px-4 font-bold text-ink-strong disabled:opacity-60"
                            :disabled="busy"
                        >
                            {{ identityForm.processing ? 'Saving…' : 'Save identity' }}
                        </button>
                        <p v-if="saved === 'identity' && !identityForm.isDirty" role="status" class="mt-1 text-xs text-ink-muted">Saved.</p>
                        <p v-if="!message && Object.keys(identityForm.errors).length" role="alert" class="mt-1 text-xs text-risk">{{ Object.values(identityForm.errors).join(' ') }}</p>
                    </form>
                </li>
            </ul>
            </fieldset>
        </section>
    </CareerLayout>
</template>
