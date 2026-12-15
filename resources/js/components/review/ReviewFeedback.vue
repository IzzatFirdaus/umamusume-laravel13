<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { nextTick, ref, watch } from 'vue';
import { uncertain } from './reviewReceipt';

const page = usePage();
const message = ref('');
const alert = ref<HTMLElement | null>(null);

function show(text: string): void {
    message.value = text;
    // The SPA focuses the new page heading on navigation. Give the response priority.
    if (text) void nextTick(() => requestAnimationFrame(() => alert.value?.focus()));
}

watch(() => page.props, props => show(typeof props.reviewFeedback === 'string' ? props.reviewFeedback : ''), { immediate: true });
defineExpose({ interrupted: () => show(uncertain) });
</script>

<template>
    <p v-if="message" ref="alert" role="alert" tabindex="-1" data-review-feedback
       class="my-3 rounded-md border border-risk bg-raised p-3 text-sm text-risk">
        {{ message }}
        <a v-if="message === uncertain" href="/review" class="inline-flex min-h-11 items-center underline">Reload queue</a>
    </p>
</template>
