<script setup lang="ts">
/**
 * The delete-run confirmation door (`C6b.3`, KI-144).
 *
 * The Cockpit's `Career tools` disclosure hosted a `Delete this career` disclosure as the interim
 * home for writes the retired record screen owned. The disclosure cannot retire until each write
 * has a door of its own, and deletion is the one write that must never happen by accident — so its
 * door is a page that states what will be lost and refuses until the Trainer says so.
 *
 * The DELETE itself stays on `runs.destroy`, which refuses a request with no confirmation flag.
 */
import { Head, useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref, watch } from 'vue';

import CareerLayout from '../../layouts/CareerLayout.vue';
import LinkButton from '../../components/Form/LinkButton.vue';
import PageHeader from '../../components/ui/PageHeader.vue';

const props = defineProps<{
    run: {
        id: number;
        trainee: string;
        trainee_ja: string | null;
        status: string;
        status_label: string;
        scenario_label: string;
        run_url: string;
    };
    counts: { turns: number; races: number };
    destroy_url: string;
    index_url: string;
}>();

const acknowledged = ref(false);
const refusal = ref<HTMLElement | null>(null);
const form = useForm({ confirmed: true });
const feedback = ref('');
const uncertain = 'Deletion not confirmed. Check all careers before trying again.';

watch(() => JSON.stringify([props.run.id, props.run.trainee, props.run.status, props.counts.turns, props.counts.races]),
    () => { acknowledged.value = false; });

function warn(message = uncertain): false {
    acknowledged.value = false;
    feedback.value = message;
    void nextTick(() => refusal.value?.focus());
    return false;
}

/** What this page is for, in one line, under the one `h1`. */
const lede = computed(() => `${props.counts.turns} turns and ${props.counts.races} races recorded on this career.`);

const submit = (): void => {
    if (!acknowledged.value || form.processing) {
        return;
    }

    const id = props.run.id;
    feedback.value = '';
    form.clearErrors();
    form.delete(props.destroy_url, {
        onBeforeUpdate: page => {
            const result = page.props as { runs?: { data: { id: number }[]; current_page: number } };
            const accepted = page.component === 'Runs/Index' && page.props.flash?.status === 'Run deleted.'
                && !page.props.flash.error && !Object.keys(page.props.errors ?? {}).length
                && result.runs?.current_page === 1 && result.runs.data.every(row => row.id !== id);
            if (!accepted) {
                const here = page.component === 'Career/ConfirmDelete';
                page.props.flash = { ...page.props.flash, status: here ? null : uncertain };
                if (here) warn(Object.values(page.props.errors ?? {})[0] || uncertain);
            }
        },
        onHttpException: () => warn(),
        onNetworkError: () => warn(),
        onCancel: () => warn(),
    });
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
        current="delete"
    >
        <Head :title="`Delete this career: ${props.run.trainee}`" />

        <template #head>
            <PageHeader eyebrow="Delete this career" :title="props.run.trainee" :description="lede">
                <template #actions>
                    <LinkButton :href="props.run.run_url" variant="secondary" size="sm">
                        Cancel
                    </LinkButton>
                </template>
            </PageHeader>
        </template>

        <section aria-labelledby="confirm-delete-heading" class="card mt-4">
            <h2 id="confirm-delete-heading" class="text-lg font-semibold text-ink-strong">
                This cannot be undone
            </h2>
            <p class="sub">
                Deleting this career removes the run and everything recorded against it.
            </p>

            <ul class="mt-3 list-disc pl-5 text-sm">
                <li><b>{{ props.counts.turns }}</b> recorded {{ props.counts.turns === 1 ? 'turn' : 'turns' }}</li>
                <li><b>{{ props.counts.races }}</b> {{ props.counts.races === 1 ? 'race' : 'races' }}</li>
                <li>Turn events</li>
                <li>Skills</li>
                <li>Deck slots</li>
                <li>The linked Veteran (if any)</li>
            </ul>

            <form class="mt-4 flex flex-col gap-3" @submit.prevent="submit">
                <label class="flex items-start gap-2 text-sm">
                    <input
                        v-model="acknowledged"
                        :disabled="form.processing"
                        type="checkbox"
                        id="confirmed"
                        class="mt-0.5"
                        required
                    />
                    <span>I understand this cannot be undone.</span>
                </label>

                <p v-if="feedback" ref="refusal" tabindex="-1" role="alert" class="text-sm text-risk">
                    {{ feedback }}
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="submit"
                        class="min-h-11 rounded-full border-2 border-risk px-4 font-semibold text-risk disabled:opacity-60"
                        :disabled="!acknowledged || form.processing"
                    >
                        {{ form.processing ? 'Deleting…' : 'Delete this career' }}
                    </button>
                    <LinkButton :href="props.index_url" variant="secondary" size="sm">
                        Back to all careers
                    </LinkButton>
                </div>
            </form>
        </section>
    </CareerLayout>
</template>
