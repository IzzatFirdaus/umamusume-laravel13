<script setup lang="ts">
import AppLayout from '../../layouts/AppLayout.vue';
import PageHeader from '../../components/ui/PageHeader.vue';
import Card from '../../components/ui/Card.vue';
import TraineeCombobox from '../../components/TraineeCombobox.vue';
import FormField from '../../components/ui/FormField.vue';
import TextInput from '../../components/ui/TextInput.vue';
import Textarea from '../../components/ui/Textarea.vue';
import Select from '../../components/ui/Select.vue';
import { BaseButton, LinkButton } from '../../components/Form';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref, watch } from 'vue';

interface CardRow {
    selectionId: number;
    sourceCardId: number;
    title: string;
    titleKey: string;
    releaseDate: string;
    debut: boolean;
    cardless?: boolean;
}

interface TraineeRow {
    umamusumeId: number;
    trainee: string;
    traineeJa: string | null;
    cards: CardRow[];
}

const props = defineProps<{
    roster: TraineeRow[];
    scenarios: Record<string, string>;
    statuses: Record<string, string>;
    /** Scenario slug => Pro Shop rotation in turns, 0 when the scenario has no shop. */
    shopRotationTurns: Record<string, number>;
    maxObjectiveIndex: number;
    old: Record<string, unknown>;
}>();

// A failed write comes back through a redirect, which reloads the page, so the form opens on the
// flashed input rather than on empty fields. The ids are compared as text because flashed form input
// comes back as text.
function previous(key: string, fallback = ''): string {
    const value = props.old[key];

    return value === undefined || value === null ? fallback : String(value);
}

const form = useForm({
    umamusume_id: previous('umamusume_id'),
    character_card_id: previous('character_card_id'),
    scenario: previous('scenario'),
    status: previous('status', 'Active'),
    inheritance_parent_a_id: previous('inheritance_parent_a_id'),
    inheritance_parent_b_id: previous('inheritance_parent_b_id'),
    current_objective_index: previous('current_objective_index'),
    shop_resets_in: previous('shop_resets_in'),
    notes: previous('notes'),
});

// One list for both questions. The combobox is the page's only trainee source, so the inheritance
// parents read the same rows rather than a second collection that can drift from it.
const trainees = computed(() =>
    props.roster.map((row) => ({ id: String(row.umamusumeId), name: row.trainee })),
);

// The shared select takes `options` as an array; the record props read the same here as the raw
// `v-for (label, key)` did, with the empty-value row that carries this screen's honesty note kept
// first for scenario and both parents.
/**
 * AUD-20261128-002-F03: the hint must state the limit the Trainer is actually held to.
 *
 * It used to claim, unconditionally, that the chosen scenario caps the value — which gave no number, and was
 * false for three of the four scenarios, because only Trackblazer composes a Pro Shop at all and the
 * request refuses a countdown outright on the rest rather than bounding it. A hint that names a cap
 * which does not exist is worse than no hint: it invites a Number that can only be rejected.
 *
 * So the sentence follows the chosen scenario, and an unset scenario is treated the same way the
 * request treats it (no shop, so no countdown to record).
 */
const shopResetHint = computed((): string => {
    const rotation = props.shopRotationTurns[form.scenario] ?? 0;

    if (rotation <= 0) {
        return 'The scenario you chose has no Pro Shop, so there is no rotation to count down. Leave this empty.';
    }

    return `Turns until the Pro Shop rotation as you read it, from 0 to ${rotation}. The Pro Shop rotates every ${rotation} turns in this scenario.`;
});

const scenarioOptions = computed(() => [
    { value: '', label: 'Not set (baseline strip)' },
    ...Object.entries(props.scenarios).map(([key, label]) => ({ value: key, label })),
]);

const statusOptions = computed(() =>
    Object.entries(props.statuses).map(([value, label]) => ({ value, label })),
);

const parentOptions = computed(() => [
    { value: '', label: 'Not set' },
    ...trainees.value.map((trainee) => ({ value: trainee.id, label: trainee.name })),
]);

function onCommit(hit: { trainee: TraineeRow; card: CardRow }): void {
    withdrawn.value = false;
    form.umamusume_id = String(hit.trainee.umamusumeId);
    // A cardless row writes nothing: `character_card_id` is nullable and the request accepts a run
    // naming the trainee alone, which is the only claim she can honestly make with nothing confirmed.
    form.character_card_id = hit.card.cardless === true ? '' : String(hit.card.selectionId);
}

function onClear(): void {
    form.umamusume_id = '';
    form.character_card_id = '';
}

// A refusal can refresh the roster while Inertia preserves the old input and picker.
const withdrawn = ref(false);
const pickerVersion = ref(0);
watch(() => props.roster, roster => {
    if (!form.character_card_id && !form.umamusume_id) return;
    const trainee = roster.find(row => String(row.umamusumeId) === form.umamusume_id);
    if (trainee && (!form.character_card_id || trainee.cards.some(card => String(card.selectionId) === form.character_card_id))) return;
    onClear();
    withdrawn.value = true;
    pickerVersion.value++;
}, { immediate: true });

const pending = ref(false);
const uncertain = ref(false);
const failure = ref<HTMLElement | null>(null);
const warning = 'Creation not confirmed. Check all careers before trying again.';

function focusFailure(): void {
    void nextTick(() => failure.value?.focus());
}

function interrupt(): false {
    uncertain.value = true;
    focusFailure();
    return false;
}

function submit(): void {
    if (pending.value || form.processing || uncertain.value) return;
    if (withdrawn.value) {
        document.getElementById('trainee-combobox')?.focus();
        return;
    }
    pending.value = true;
    const sent = form.data();
    const trainee = props.roster.find(row => row.umamusumeId === Number(sent.umamusume_id));
    const card = trainee?.cards.find(row => row.selectionId === Number(sent.character_card_id));
    form.post('/training-runs', {
        onBeforeUpdate: page => {
            const refused = Object.keys(page.props.errors ?? {}).length > 0;
            const status = page.props.flash?.status;
            if (page.component === 'Runs/Create') {
                if (!refused || status) interrupt();
                page.props.flash = { ...page.props.flash, status: null };
                return;
            }
            // This route has no Preflight receipt. Reconcile only fields returned by Cockpit.
            const run = page.props.run as {
                id: number; umamusume_id: number; scenario: string | null; status: string;
                notes: string | null; import_label: string | null; current_objective_index: number | null;
            } | undefined;
            const confirmed = page.component === 'Career/Cockpit' && run && Number.isSafeInteger(run.id) && run.id > 0
                && page.url === '/training-runs/' + run.id + '/cockpit'
                && (page.props.header as { logged_turns?: number } | undefined)?.logged_turns === 0
                && run.umamusume_id === Number(sent.umamusume_id) && run.scenario === (sent.scenario || null)
                && !!trainee && (sent.character_card_id === '' || !!card)
                && (page.props.identity as { card_title?: string | null } | undefined)?.card_title === (card?.title ?? null)
                && run.status === sent.status && run.import_label === null && run.notes === (sent.notes.trim() || null)
                && run.current_objective_index === (sent.current_objective_index === '' ? null : Number(sent.current_objective_index))
                && status === 'Run created.' && !page.props.flash?.error && !refused;
            if (!confirmed) {
                // Keep reconciliation guidance available beyond the shell flash timeout.
                const cockpit = page.component === 'Career/Cockpit';
                if (cockpit) page.props.entryWarning = 'Creation not confirmed.';
                page.props.flash = { ...page.props.flash, status: cockpit ? null : warning };
            }
        },
        onError: focusFailure,
        onNetworkError: interrupt,
        onHttpException: interrupt,
        onCancel: interrupt,
        onFinish: () => { pending.value = false; },
    });
}
</script>

<template>
    <AppLayout :breadcrumb="[{ label: 'Careers', href: '/training-runs' }, { label: 'Create a career' }]">
        <Head title="Create a career" />
        <template #head>
            <PageHeader
                eyebrow="Careers"
                title="Create a career"
                description="Trainee and status are required. Scenario, inheritance parents, the Result Point period, the shop countdown and notes are optional and can be recorded later on the run page."
            >
                <template #actions>
                    <LinkButton href="/training-runs" variant="secondary">Back to careers</LinkButton>
                </template>
            </PageHeader>
        </template>

        <form
            class="max-w-3xl"
            :aria-busy="form.processing"
            @submit.prevent="submit"
        >
            <div v-if="uncertain || form.hasErrors" ref="failure" role="alert" tabindex="-1"
                class="mb-3 rounded-md border border-risk bg-raised p-3 text-sm text-ink-strong">
                <template v-if="uncertain">{{ warning }} <a href="/training-runs" class="inline-flex min-h-11 items-center underline">All careers</a></template>
                <template v-else>{{ Object.values(form.errors)[0] }}</template>
            </div>
            <Card as="fieldset" class="min-w-0" :disabled="pending" padding="lg">
                <h2>Career</h2>

                <div>
                    <label for="trainee-combobox" class="block text-sm font-medium text-ink">
                        <!-- "Trainee" rather than "Umamusume" because it is the string this field's own copy
                             already uses ("No trainee or card found", "Trainees and costume cards"), and the
                             accessible name begins with it, so a speech-input user can say the words on
                             screen and land here (WCAG 2.5.3). The `*` is this repository's required marker:
                             a native `required` shows a sighted Trainer nothing until the submit fails. -->
                        <span>Trainee *</span>
                    </label>

                    <div class="mt-1">
                        <TraineeCombobox
                            :key="pickerVersion"
                            :roster="roster"
                            :initial-trainee-id="form.umamusume_id"
                            :initial-card-id="form.character_card_id"
                            :invalid="form.errors.umamusume_id !== undefined"
                            @commit="onCommit"
                            @clear="onClear"
                        />
                    </div>

                    <p class="mt-1 text-xs text-ink-muted">
                        One combobox for both the trainee and her costume. A trainee with nothing
                        confirmed records the trainee alone.
                    </p>

                    <p v-if="withdrawn" role="alert" class="mt-1 text-sm text-risk">This selection is no longer available. Choose a trainee and costume again.</p>
                    <p v-if="form.errors.umamusume_id" id="create-umamusume_id-error" role="alert" class="mt-1 text-xs font-semibold text-risk">{{ form.errors.umamusume_id }}</p>
                    <p v-if="form.errors.character_card_id" id="create-character_card_id-error" role="alert" class="mt-1 text-xs font-semibold text-risk">{{ form.errors.character_card_id }}</p>
                </div>

                <!-- The six request fields in the HFW's two-column grid. A select over the composition
                     matrix for `scenario`, because the request validates it against its keys: free text
                     here could only ever produce a rejected submission. Leaving it empty is a real option
                     and renders the baseline strip. -->
                <div class="mt-4 grid gap-4 g-2">
                    <Select
                        :model-value="form.scenario"
                        id="create-scenario"
                        name="scenario"
                        label="Scenario (optional)"
                        :options="scenarioOptions"
                        :error="form.errors.scenario"
                        @update:model-value="(v: string | number | string[] | null) => (form.scenario = String(v ?? ''))"
                    />

                    <Select
                        :model-value="form.status"
                        id="create-status"
                        name="status"
                        label="Status"
                        :options="statusOptions"
                        required
                        :error="form.errors.status"
                        @update:model-value="(v: string | number | string[] | null) => (form.status = String(v ?? ''))"
                    />

                    <!-- Four fields the request validates and the model persists, surfaced here because the
                         run page already reads them back (the inheritance row, the Grade Point period in the
                         meter, the shop panel's countdown). All four are nullable, so leaving one empty
                         keeps the shape a run had before this block existed. -->
                    <Select
                        :model-value="form.inheritance_parent_a_id"
                        id="create-inheritance_parent_a_id"
                        name="inheritance_parent_a_id"
                        label="Inheritance parent A (optional)"
                        :options="parentOptions"
                        :error="form.errors.inheritance_parent_a_id"
                        @update:model-value="(v: string | number | string[] | null) => (form.inheritance_parent_a_id = String(v ?? ''))"
                    />

                    <Select
                        :model-value="form.inheritance_parent_b_id"
                        id="create-inheritance_parent_b_id"
                        name="inheritance_parent_b_id"
                        label="Inheritance parent B (optional)"
                        :options="parentOptions"
                        :error="form.errors.inheritance_parent_b_id"
                        @update:model-value="(v: string | number | string[] | null) => (form.inheritance_parent_b_id = String(v ?? ''))"
                    />

                    <!-- The Grade Point period is entered, never derived (D-270). A scenario that does not
                         compose the grade_objectives panel is rejected by the request's own closure, so a
                         Trainer who picks period 3 on URA Finals sees the message there rather than the
                         value silently dropped. -->
                    <FormField
                        label="Current Result Point period"
                        :required="false"
                        :error="form.errors.current_objective_index"
                        :hint="`1 to ${maxObjectiveIndex}, tracked in the Result Point meter on the run page. Only scenarios that compose the Result Point panel accept a value here.`"
                        id="create-current_objective_index"
                    >
                        <template #default="{ id, describedBy, invalid, required }">
                            <TextInput
                                :id="id"
                                type="number"
                                name="current_objective_index"
                                min="1"
                                :max="maxObjectiveIndex"
                                :model-value="form.current_objective_index"
                                :described-by="describedBy"
                                :invalid="invalid"
                                :required="required"
                                @update:model-value="(v: string) => (form.current_objective_index = String(v))"
                            />
                        </template>
                    </FormField>

                    <FormField
                        label="Shop resets in"
                        :required="false"
                        :error="form.errors.shop_resets_in"
                        :hint="shopResetHint"
                        id="create-shop_resets_in"
                    >
                        <template #default="{ id, describedBy, invalid, required }">
                            <TextInput
                                :id="id"
                                type="number"
                                name="shop_resets_in"
                                min="0"
                                :model-value="form.shop_resets_in"
                                :described-by="describedBy"
                                :invalid="invalid"
                                :required="required"
                                @update:model-value="(v: string) => (form.shop_resets_in = String(v))"
                            />
                        </template>
                    </FormField>
                </div>

                <FormField
                    label="Notes"
                    :required="false"
                    :error="form.errors.notes"
                    id="create-notes"
                    class="mt-4"
                >
                    <template #default="{ id, describedBy, invalid, required }">
                        <Textarea
                            :id="id"
                            name="notes"
                            :rows="3"
                            :model-value="form.notes"
                            :described-by="describedBy"
                            :invalid="invalid"
                            :required="required"
                            @update:model-value="(v: string | number) => (form.notes = String(v))"
                        />
                    </template>
                </FormField>

                <div class="mt-5 flex flex-wrap gap-3">
                    <BaseButton type="submit" variant="primary" :disabled="pending || uncertain" :loading="form.processing">
                        {{ form.processing ? 'Creating…' : 'Create run' }}
                    </BaseButton>
                    <LinkButton :inert="pending" href="/training-runs" variant="secondary">Cancel</LinkButton>
                </div>
            </Card>
        </form>
    </AppLayout>
</template>
