<script setup lang="ts">
import { computed, ref } from 'vue';
import type { CareerEventCatalogItem } from '../../types/careerEvents';

const props = withDefaults(defineProps<{
    items: CareerEventCatalogItem[];
    idPrefix: string;
    filterable?: boolean;
}>(), { filterable: false });

const search = ref('');
const category = ref('');
const status = ref('');
const shown = computed(() => props.items.filter((item) => {
    const query = search.value.trim().toLocaleLowerCase();
    return (category.value === '' || item.category === category.value)
        && (status.value === '' || item.status === status.value)
        && (query === '' || [item.name, item.owner, item.kind, ...item.skills.map((skill) => skill.name)]
            .join(' ').toLocaleLowerCase().includes(query));
}));
</script>

<template>
    <div v-if="filterable" class="mb-3 grid gap-3 sm:grid-cols-3">
        <label class="flex flex-col gap-1 text-sm" :for="`${idPrefix}-search`">
            <span class="font-medium text-ink">Search events, cards or received skills</span>
            <input :id="`${idPrefix}-search`" v-model="search" type="search" class="min-h-11 rounded-md border border-rule bg-raised px-3 text-ink" placeholder="Event or skill name">
        </label>
        <label class="flex flex-col gap-1 text-sm" :for="`${idPrefix}-category`">
            <span class="font-medium text-ink">Event source</span>
            <select :id="`${idPrefix}-category`" v-model="category" class="min-h-11 rounded-md border border-rule bg-raised px-3 text-ink">
                <option value="">All sources</option>
                <option value="trainee">Trainee</option>
                <option value="scenario">Scenario</option>
                <option value="support">Support cards</option>
            </select>
        </label>
        <label class="flex flex-col gap-1 text-sm" :for="`${idPrefix}-status`">
            <span class="font-medium text-ink">Evidence</span>
            <select :id="`${idPrefix}-status`" v-model="status" class="min-h-11 rounded-md border border-rule bg-raised px-3 text-ink">
                <option value="">All evidence states</option>
                <option value="recorded">Recorded outcome</option>
                <option value="observed">Observed in report</option>
                <option value="inferred">Inferred completed</option>
                <option value="ambiguous">Possible source</option>
                <option value="possible">Possible / unrecorded</option>
                <option value="upcoming">Upcoming</option>
            </select>
        </label>
    </div>
    <p v-if="filterable" class="mb-2 text-sm text-ink-muted" role="status">{{ shown.length }} of {{ items.length }} catalog events</p>
    <p v-if="shown.length === 0" class="py-3 text-sm text-ink-muted">
        {{ items.length === 0 ? 'No sourced event catalog is available for this selection.' : 'No events match these filters. Clear the search or choose all sources and evidence states.' }}
    </p>
    <div v-else :class="filterable ? 'max-h-128 overflow-y-auto rounded-md border border-rule-soft p-2' : ''" :tabindex="filterable ? 0 : undefined" :aria-label="filterable ? 'Career event catalog results' : undefined">
        <ul class="flex flex-col gap-2">
            <li v-for="item in shown" :key="item.key" class="rounded-md border border-rule-soft bg-raised p-3 text-sm" :data-event-key="item.key" :data-event-status="item.status">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <span class="font-semibold text-ink-strong">{{ item.name }}</span>
                    <span class="pill" :class="['recorded', 'inferred', 'observed'].includes(item.status) ? 'pill-neutral' : 'pill-caution'">{{ item.status_label }}</span>
                </div>
                <p class="mt-1 text-xs text-ink-muted">
                    {{ item.category_label }} · {{ item.owner }} · {{ item.kind }}<span v-if="item.stage !== null"> · Stage {{ item.stage }}</span>
                </p>
                <p v-if="item.schedule !== null" class="mt-1 text-xs text-ink-muted">Scheduled: {{ item.schedule }} (turn {{ item.scheduled_turn }})</p>
                <p class="mt-2 text-ink">{{ item.evidence }}</p>
                <p v-if="item.note !== null" class="mt-1 text-xs text-ink-muted">{{ item.note }}</p>
                <ul v-if="item.skills.length > 0" class="mt-2 flex flex-wrap gap-2" aria-label="Received skill evidence">
                    <li v-for="skill in item.skills" :key="skill.export_id" class="rounded border border-rule-soft px-2 py-1 text-xs text-ink">
                        {{ skill.name }} · {{ skill.state }}<span v-if="skill.hint_level !== null"> · Hint {{ skill.hint_level }}</span>
                    </li>
                </ul>
                <details class="mt-2">
                    <summary class="min-h-11 cursor-pointer py-3 text-xs font-medium text-ink">Sources and evidence</summary>
                    <p class="text-xs text-ink-muted">{{ item.source_section }}</p>
                    <a :href="item.source_url" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center text-xs font-medium text-ink-strong underline">Open event source</a>
                    <p v-if="item.report_source !== null" class="break-words text-xs text-ink-muted">Run evidence: {{ item.report_source }}</p>
                    <p v-for="skill in item.skills" :key="skill.export_id" class="text-xs text-ink-muted">{{ skill.name }}: {{ skill.source }}</p>
                    <p class="mt-1 text-xs text-ink-muted">Event occurrence date, selected option and rewards: N/A unless separately recorded in the history.</p>
                </details>
            </li>
        </ul>
    </div>
</template>
