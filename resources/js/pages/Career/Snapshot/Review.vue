<script setup lang="ts">
import AppLayout from '../../../layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

/*
 * The snapshot read-back. This screen exists so a Trainer reads exactly what will be written before
 * it is written, and the thing it must not do is flatten three different statements into one blank.
 *
 * Every state field prints one of three sentences: Known names the number the Trainer read, Unknown
 * says the client shows nothing for it, and Not provided says the field was left alone. They are
 * rendered with distinct treatments as well as distinct words, so a reviewer scanning the list can
 * tell a deliberate "I don't know" from a forgotten field.
 *
 * The confirm button re-posts the payload it was handed rather than re-collecting it, so what was
 * read back is what is committed.
 */
interface ReviewField {
    key: string;
    label: string;
    state: string;
    state_label: string;
    value: number | null;
    display: string;
}

const props = defineProps<{
    fields: ReviewField[];
    payload: Record<string, unknown>;
    /** False when no setup form has been read back yet: every field is "Not provided". */
    has_draft: boolean;
    /** The position the snapshot names, in the client's words; null only if the form carried none. */
    position_label?: string | null;
    /**
     * U-03 / R8: the client's own banner name for the scenario (`config`'s `full_label`), printed
     * beside the read-back rather than in it. Null when the payload names no scenario or the matrix
     * publishes no full name for it — an absence, never a guessed banner.
     */
    scenario_full_label?: string | null;
    action: string;
    back: string;
    entry: string;
}>();

const steps = [
    { key: 'entry', label: 'Entry', href: props.entry },
    { key: 'setup', label: 'Setup', href: props.back },
    { key: 'review', label: 'Review', href: '#' },
];

/*
 * The confirm button re-posts what it was handed, so the form is the payload itself.
 *
 * `useForm` needs a `TForm` it can map through `FormDataType`, and `Record<string, unknown>` is not
 * one (`unknown` is not a convertible value). `Record<string, string | number | boolean | null>` is:
 * it is what this page holds — the read-back setup values, all scalars or empty — and it is what
 * `SnapshotController` accepts as `payload`.
 */
const form = useForm(props.payload as Record<string, string | number | boolean | null>);

/*
 * A refused confirm comes back to this page with the error bag populated, and until this block the
 * page rendered none of it: "Record snapshot" pressed, nothing changed, and the read-back read as
 * broken. The block takes focus so the refusal is the next thing a keyboard Trainer meets (the same
 * shape the record screens own).
 */
const alertRef = ref<HTMLDivElement | null>(null);

const uncertain = ref(false);
const focusAlert = () => void nextTick(() => alertRef.value?.focus());
const interrupted = (): false => {
    uncertain.value = true;
    acknowledged.value = false;
    focusAlert();
    return false;
};

const acknowledged = ref(false);
// An error redirect can read another tab's parked draft. Never submit the old form under new rows.
const changedDraft = ref(false);
const originalDraft = JSON.stringify(props.payload);

const submit = (): void => {
    // The commit is final: no undo follows it, so the acknowledgement is part of the gate
    // (AUD-20261102-009 F-01).
    if (form.processing || uncertain.value || changedDraft.value || !acknowledged.value || !props.has_draft) {
        return;
    }

    form.clearErrors();
    form.post(props.action, {
        onBeforeUpdate: page => {
            if (page.component === 'Career/Snapshot/Review' &&
                (!page.props.has_draft || JSON.stringify(page.props.payload) !== originalDraft)) {
                changedDraft.value = true;
                acknowledged.value = false;
            }
            const run = page.props.run as { id?: number; umamusume_id?: number; scenario?: string } | undefined;
            if (page.component !== 'Career/Cockpit' || page.props.flash?.error || page.props.flash?.status !== 'Snapshot recorded.'
                || !Number.isSafeInteger(run?.id) || Number(run?.id) < 1 || Object.keys(page.props.errors ?? {}).length
                || Number(run?.umamusume_id) !== Number(form.umamusume_id) || run?.scenario !== form.scenario) {
                page.props.flash = { ...page.props.flash, status: page.component === 'Career/Snapshot/Review'
                    ? null : 'Recording not confirmed. Check your careers before starting another snapshot.' };
            }
        },
        onSuccess: page => {
            if (page.component !== 'Career/Cockpit' || page.props.flash?.status !== 'Snapshot recorded.') interrupted();
        },
        onError: focusAlert,
        onCancel: interrupted,
        onNetworkError: interrupted,
        onHttpException: interrupted,
    });
};

const treatment = (state: string): string => {
    if (state === 'known') {
        return 'border-rule bg-raised text-ink';
    }

    if (state === 'unknown') {
        return 'border-rule bg-raised text-risk';
    }

    return 'border-dashed border-rule bg-raised text-ink-muted';
};
</script>

<template>
    <AppLayout>
        <Head title="Review snapshot" />
        <template #title>Review snapshot</template>

        <p class="max-w-3xl text-sm text-ink-muted">
            This is exactly what will be written. Read it back: a field marked Unknown is one the client
            did not show, and a field marked Not provided is one you left alone. They are different
            statements, and the run keeps them apart.
        </p>

        <!-- The HFW's snapshot stepper: Entry / Setup / Review, with the live step named as well as
             tinted. The bare review URL is the "nothing entered" state, so it is a legitimate stop
             rather than a blank form. -->
        <nav aria-label="Snapshot steps" class="mt-3 flex flex-wrap items-center gap-2 text-sm">
            <template v-for="step in steps" :key="step.key">
                <a
                    v-if="step.href !== '#'"
                    :href="step.href"
                    class="inline-flex min-h-11 items-center rounded-full border border-rule px-3 font-medium text-ink hover:bg-raised"
                >{{ step.label }}</a>
                <span
                    v-else
                    aria-current="step"
                    class="inline-flex min-h-11 items-center rounded-full border-2 border-pick-line bg-green-tint px-3 font-bold text-ink-strong"
                >{{ step.label }}</span>
            </template>
        </nav>

        <p v-if="!props.has_draft" role="status" class="mt-3 max-w-3xl rounded-md border border-dashed border-rule bg-raised px-3 py-2 text-sm text-ink-muted">
            No snapshot has been entered yet, so every field reads "Not provided". Fill the form first;
            this screen is the read-back, not the entry.
        </p>

        <p v-if="props.position_label" class="mt-2 max-w-3xl text-sm font-medium text-ink-strong">
            Position: {{ props.position_label }}
        </p>

        <!-- U-03 / R8: the client's own banner name, as a subtitle beside the read-back. The `fields`
             rows keep the short config label the rest of the app prints and their order is pinned; this
             line is the in-game name a Trainer recognises from their own screen. Absent when the payload
             names no scenario or the matrix publishes no full name, never filled with the short label. -->
        <p v-if="props.scenario_full_label" class="mt-2 max-w-3xl text-sm text-ink-muted" data-scenario-full-label>
            {{ props.scenario_full_label }}
        </p>

        <section aria-labelledby="snapshot-review-heading" class="mt-6 max-w-3xl rounded-md border border-rule bg-panel p-4">
            <h2 id="snapshot-review-heading" class="sr-only">Snapshot fields</h2>
            <ul class="mt-3 grid gap-2 g-2">
                <li
                    v-for="field in props.fields"
                    :key="field.key"
                    class="flex min-h-11 items-center rounded-md border px-3 text-sm"
                    :class="treatment(field.state)"
                    :data-state="field.state"
                >
                    {{ field.display }}
                </li>
            </ul>
        </section>

        <div
            v-if="form.hasErrors || uncertain"
            ref="alertRef"
            role="alert"
            tabindex="-1"
            class="mt-6 max-w-3xl rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk"
        >
            <p v-if="uncertain">Recording not confirmed. A career may already exist. Check <a class="underline" href="/training-runs">your careers</a> before starting another snapshot.</p>
            <p v-else-if="changedDraft">The draft changed. Return to setup and check the entries before recording.</p>
            <p v-else class="font-semibold">The snapshot was not recorded.</p>
            <ul class="mt-1 list-disc pl-4">
                <li v-for="(message, key) in form.errors" :key="key">{{ message }}</li>
            </ul>
        </div>

        <!-- The commit has no undo, so it asks for an explicit acknowledgement first; until then the
             button refuses (AUD-20261102-009 F-01, the ConfirmDelete pattern). -->
        <label class="mt-6 flex max-w-3xl items-start gap-2 text-sm">
            <input
                id="snapshot-acknowledged"
                v-model="acknowledged"
                :disabled="form.processing || uncertain || changedDraft"
                type="checkbox"
                class="mt-0.5"
                required
            />
            <span>I understand this snapshot cannot be undone.</span>
        </label>

        <!-- U-02 / R8 (P-2 ruling): the one fact this record does not collect. A snapshot is the run's
             position and state, so the trainee's owned skills are added afterwards on the run's own
             planner — which is where the client's Learn list already lives in this tool, and which marks
             each one Acquired when it is added. Saying so here is the whole of the hand-off: without it
             the Trainer records the career and never learns the list has a second door. -->
        <p class="mt-4 max-w-3xl text-xs text-ink-muted" data-owned-skills-handoff>
            This snapshot records where the career stands. The trainee's owned skills are added
            afterwards on the run's Skills planner, which marks each one as acquired when you add it.
        </p>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button
                type="button"
                :disabled="form.processing || uncertain || changedDraft || !props.has_draft || !acknowledged"
                class="inline-flex min-h-11 items-center rounded-md primary-action-inset-border bg-primary-action px-4 text-sm font-bold text-on-primary-action disabled:opacity-60"
                @click="submit"
            >
                {{ form.processing ? 'Recording…' : 'Record snapshot' }}
            </button>
            <p v-if="form.processing" role="status" class="text-sm text-ink-muted">Recording the snapshot…</p>
            <a :href="props.back" class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out">Edit the snapshot</a>
        </div>
    </AppLayout>
</template>
