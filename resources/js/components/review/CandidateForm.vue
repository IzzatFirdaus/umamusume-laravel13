<script setup lang="ts">
import { reviewReceipt } from './reviewReceipt';
import { useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import { BaseInput, BaseSelect } from '../Form';

// One verdict form per pending candidate. Each control's accessible name carries the
// candidate's own name (F14): a form whose generic "Status" label would be technically
// named and useless is the defect this avoids. Asserted in the browser spec.
// The visible label sits above the control; the aria-label keeps the candidate-named
// form of the name, and WCAG 2.5.3 holds because the visible text is its prefix.
//
// This form renders on the review DETAIL page only, as the sticky savebar
// (`review-detail.html:119-122`); the queue links to that page rather than embedding a
// form per row (FQ-10). The `row` variant the component once carried is retired with it
// (KI-143): the queue's own spec asserts no row carries a form, so no caller rendered it.
const props = defineProps<{
    candidate: {
        id: number;
        proposed_name: string;
        suggested_umamusume_id: number | null;
        /**
         * What this candidate is, written by the pipeline from its source's config (S1.1).
         *
         * A race-sourced row can only be rejected: `PromoteMatchedRecord` builds an `Umamusume`, so
         * confirming one would write a race into the trainee table. The verdict is withheld rather
         * than offered and refused, because a button that always errors teaches the Trainer nothing
         * except to stop reading the screen.
         */
        entity: string;
    };
    aliasLanguages: { value: string; label: string }[];
    resolveUrl: string;
    filters?: { entity: string; match_tier: string };
}>();

/** A candidate the trainee promotion path can actually resolve. */
const emit = defineEmits<{ interrupted: [] }>();
function interrupted(): false {
    emit('interrupted');
    return false;
}

const promotable = computed<boolean>(() => props.candidate.entity === 'umamusume');

const form = useForm({
    // No preselected verdict. Confirm was the default and it is the one option that writes a catalog
    // row, so a stray click or Enter committed a merge the queue (Pending only) no longer lists and
    // nothing could undo; an unset field makes every verdict a deliberate pick, and the request's own
    // required rule refuses the unset value.
    status: '',
    umamusume_id: props.candidate.suggested_umamusume_id ?? '',
    alias_language: '',
});

const statusId = `review-status-${props.candidate.id}`;
const umamusumeId = `review-umamusume-${props.candidate.id}`;
const aliasId = `review-alias-language-${props.candidate.id}`;

const verdictOptions = [
    { value: '', label: 'Not set' },
    { value: 'Confirmed', label: 'Confirm (merge into suggestion, or create)' },
    { value: 'Aliased', label: 'Add as alias of…' },
    { value: 'Rejected', label: 'Reject' },
];

const aliasOptions = [{ value: '', label: 'Not set' }, ...props.aliasLanguages];

function onIdInput(value: string | number | File | null): void {
    form.umamusume_id = typeof value === 'string' || typeof value === 'number' ? value : '';
}

const confirmLabel = computed(() =>
    props.candidate.suggested_umamusume_id === null && form.umamusume_id === ''
        ? 'Create catalog record'
        : 'Confirm this match',
);

const canSubmit = computed(() =>
    form.status !== '' && !form.processing && (promotable.value || form.status === 'Rejected')
    && (form.status !== 'Aliased' || (form.alias_language !== '' && form.umamusume_id !== '')),
);

function submit(): void {
    if (canSubmit.value) {
        const requestedPage = Number(new URL(props.resolveUrl, window.location.href).searchParams.get('page') ?? 1);
        form.transform(data => ({
            status: data.status,
            umamusume_id: data.status === 'Rejected' ? null : data.umamusume_id,
            alias_language: data.status === 'Aliased' ? data.alias_language : null,
        })).post(props.resolveUrl, {
            onBeforeUpdate: reviewReceipt('resolve', [props.candidate.id], requestedPage, props.filters ?? { entity: '', match_tier: '' }),
            onCancel: interrupted, onHttpException: interrupted, onNetworkError: interrupted,
        });
    }
}

/*
 * The savebar's status word (`review-detail.html:120`, `.dirty`).
 *
 * It reads "Not yet answered" until a verdict exists, then the verdict's own word, because the
 * status line's job is to say what state the decision is in rather than to repeat the question.
 * Derived from `form.status` rather than from a separate ref, so it cannot drift from the value
 * that is actually submitted.
 */
const statusWord = computed((): string => {
    const picked = verdictOptions.find((option) => option.value === form.status);

    return form.status === '' || picked === undefined ? 'Not yet answered' : picked.label;
});

/*
 * The two named actions. Each sets the verdict and submits in one press: the HFW's savebar is a
 * decision surface, so a Trainer should not have to select a value and then press a third control
 * to commit it. Reject is a first-class verdict here for the reason the wireframe's keybox gives —
 * a queue that only offers "confirm" is a rubber stamp.
 */
function decide(status: 'Confirmed' | 'Rejected'): void {
    if (form.processing) return;
    form.status = status;
    submit();
}

/*
 * "Use this" — the other-candidate row's action (`review-detail.html:109`).
 *
 * The row names a different form of the same trainee, and the wireframe makes that a decision rather
 * than a label: pressing it adopts that record and commits in one press. The form lives here because
 * this component owns the `useForm`, so the row calls in rather than duplicating the submit contract.
 */
function chooseRecord(id: number): void {
    if (form.processing || !promotable.value) return;
    form.umamusume_id = id;
    decide('Confirmed');
}

defineExpose({ chooseRecord, processing: computed(() => form.processing) });
</script>

<template>
    <!-- The detail page's savebar (`review-detail.html:119-122`).

         Three properties the wireframe asks for, and where each comes from:
         * the status line is `role="status"` and reads "Not yet answered" until a verdict is
           picked, then the chosen word — the HFW's own `.dirty` slot;
         * Reject is a REAL action, not the absence of one. The HFW's keybox is explicit: "A queue
           that only offers 'confirm' is not a review; it is a rubber stamp";
         * Confirm is never pre-selected — `form.status` starts `''` above, so neither button is
           armed on load and a stray Enter commits nothing.

         Both buttons set the verdict and then call the same `submit()`, so the request contract
         is unchanged. The advanced controls stay above rather than inside the bar: `Aliased`
         still needs the alias-language select, and hiding it would make that verdict
         unreachable on this screen. -->
    <form
        :id="`review-form-${candidate.id}`"
        class="mt-3 flex flex-col gap-3"
        data-testid="review-form-row"
        :aria-busy="form.processing ? 'true' : undefined"
        @submit.prevent="submit"
    >
        <div>
            <BaseSelect
                :id="statusId"
                name="status"
                :model-value="form.status"
                label="Verdict"
                :aria-label="`Verdict for ${candidate.proposed_name}`"
                :options="promotable ? verdictOptions : verdictOptions.filter(option => !option.value || option.value === 'Rejected')"
                :error="form.errors.status"
                :disabled="form.processing"
                muted-when-empty
                @update:model-value="(v) => (form.status = v === null ? '' : String(v))"
            />
        </div>

        <!-- `pt-1` is the one alignment offset, and it is measured rather than guessed:
             BaseSelect is a `flex flex-col gap-1` (label, 4px gap, select with its own `mt-1`),
             while BaseInput's label wraps the input directly, so the input's top lands 4px above
             the selects'. The padding restores it. It is padding and not a height because the
             controls' own floor is the tree's 44px and neither control should be resized to fit. -->
        <!--
             Gated on the same rule the queue uses to call a row promotable: a race candidate has no
             catalog trainee to merge into, so an "Umamusume id" field on it asks a question the
             answer cannot satisfy. TD-02 in the 2026-11-22 browser review.
        -->
        <div v-if="promotable" class="pt-1">
            <BaseInput
                :id="umamusumeId"
                name="umamusume_id"
                :model-value="form.umamusume_id"
                type="number"
                label="Umamusume id"
                :aria-label="`Umamusume id for ${candidate.proposed_name}`"
                title="The catalog row's id to merge into. Leave empty to use the suggestion."
                :error="form.errors.umamusume_id"
                :disabled="form.processing"
                @update:model-value="onIdInput"
            />
        </div>

        <div v-if="form.status === 'Aliased'">
            <BaseSelect
                :id="aliasId"
                name="alias_language"
                :model-value="form.alias_language"
                label="Alias language"
                :aria-label="`Alias language for ${candidate.proposed_name}`"
                :options="aliasOptions"
                :error="form.errors.alias_language"
                :disabled="form.processing"
                muted-when-empty
                @update:model-value="(v) => (form.alias_language = v === null ? '' : String(v))"
            />
        </div>

        <p v-if="form.status === 'Aliased' && form.umamusume_id === ''" class="text-sm text-ink-muted">
            Enter the catalog ID to attach the imported name to that entry.
        </p>

        <div class="savebar flex-wrap">
            <span class="dirty" role="status" data-region="review-verdict-status">
                {{ statusWord }}
            </span>
            <button
                type="button"
                :aria-label="`Reject this match for ${candidate.proposed_name}`"
                :disabled="form.processing"
                class="inline-flex min-h-11 items-center justify-center rounded-full border border-rule bg-raised px-4 font-semibold text-ink-strong transition-colors duration-150 ease-out hover:bg-panel disabled:opacity-50 disabled:cursor-not-allowed"
                @click="decide('Rejected')"
            >
                Reject this match
            </button>
            <button
                v-if="promotable && form.status === 'Aliased'"
                type="submit"
                :disabled="!canSubmit"
                class="inline-flex min-h-11 items-center justify-center rounded-full primary-action-inset-border bg-primary-action px-4 font-semibold text-on-primary-action transition-colors duration-150 ease-out hover:bg-primary-action/90 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                Record alias
            </button>
            <button
                v-else-if="promotable"
                type="button"
                :aria-label="`${confirmLabel} for ${candidate.proposed_name}`"
                :disabled="form.processing"
                class="inline-flex min-h-11 items-center justify-center rounded-full primary-action-inset-border bg-primary-action px-4 font-semibold text-on-primary-action transition-colors duration-150 ease-out hover:bg-primary-action/90 disabled:opacity-50 disabled:cursor-not-allowed"
                @click="decide('Confirmed')"
            >
                {{ confirmLabel }}
            </button>
        </div>
    </form>
</template>
