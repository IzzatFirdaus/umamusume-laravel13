<script setup lang="ts">
import AppLayout from '../../../layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

/*
 * The snapshot entry point. One action, one paragraph, one way back: a Trainer arriving here is
 * holding a client that is partway through a career, and the thing this screen must not do is send
 * them down a wizard whose first step assumes turn 1. The setup form is the next screen and does the
 * work; this one only says what the door is for.
 */
const props = defineProps<{
    /** Whether a snapshot has been parked for review; the Review step is a read-back, not an entry. */
    hasDraft: boolean;
}>();
</script>

<template>
    <AppLayout>
        <Head title="Start from existing snapshot" />
        <template #title>Start from existing snapshot</template>

        <!-- The HFW's snapshot stepper: Entry is live, Setup is the link forward. Review is a
             read-back of a parked draft, so it is not offered as a door until one exists
             (AUD-20261102-007 F-01). -->
        <nav aria-label="Snapshot steps" class="flex flex-wrap items-center gap-2 text-sm">
            <span aria-current="step" class="inline-flex min-h-11 items-center rounded-full border-2 border-pick-line bg-green-tint px-3 font-bold text-ink-strong">Entry</span>
            <Link href="/career/snapshot/setup" class="inline-flex min-h-11 items-center rounded-full border border-rule px-3 font-medium text-ink hover:bg-raised">Setup</Link>
            <Link
                v-if="props.hasDraft"
                href="/career/snapshot/review"
                class="inline-flex min-h-11 items-center rounded-full border border-rule px-3 font-medium text-ink hover:bg-raised"
            >Review</Link>
            <button
                v-else
                type="button"
                disabled
                aria-describedby="snapshot-review-hint"
                class="inline-flex min-h-11 cursor-not-allowed items-center rounded-full border border-dashed border-rule px-3 font-medium text-ink-muted"
            >Review</button>
        </nav>
        <p v-if="!props.hasDraft" id="snapshot-review-hint" class="mt-2 text-xs text-ink-muted">
            Enter at least one record to continue.
        </p>

        <section aria-labelledby="snapshot-entry-heading" class="card mt-3.5 max-w-3xl">
            <h2 id="snapshot-entry-heading" class="text-lg font-semibold text-ink-strong">
                Record your position
            </h2>
            <p class="mt-2 text-sm text-ink">
                Record a career that is already underway, exactly as far along as your client shows it.
                Nothing pretends it is turn 1: the position you enter becomes the run's own position,
                and every surface that counts from there counts from that point.
            </p>
            <p class="mt-2 text-sm text-ink-muted">
                Enter what you can read and leave what you cannot. A figure you have not read is
                recorded as absent rather than guessed at, so the tool never states a number you did
                not give it.
            </p>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                <a
                    href="/career/snapshot/setup"
                    class="inline-flex min-h-11 items-center rounded-md primary-action-inset-border bg-primary-action px-4 text-sm font-bold text-on-primary-action"
                >
                    Enter the snapshot
                </a>
                <a
                    href="/"
                    class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out"
                >
                    Back to the dashboard
                </a>
            </div>
        </section>
    </AppLayout>
</template>
