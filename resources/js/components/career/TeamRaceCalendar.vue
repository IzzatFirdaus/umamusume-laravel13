<script setup lang="ts">
/*
 * The five seeded Unity Cup team-race slots and this run's own recorded result against each
 * (`TeamPanelBuilder::teamRaceCalendar()`, D-8). The slot list is config-seeded, so it renders
 * whether or not anything was recorded — a slot with no entry is a named absence, never a loss
 * and never a zero (`D-220`). "Round never opened" and "round opened and skipped" stay different
 * records: the status token travels verbatim and this component only renders it.
 *
 * The labels are the enum's own case names, title-cased. No status vocabulary is invented here,
 * and no placement or circle count is derived from anything.
 */
import AbsenceValue from '../AbsenceValue.vue';

const props = defineProps<{
    /** The scenario's seeded `team_race` slots, oldest round first. Empty when it composes none. */
    slots: {
        source_key: string;
        label: string;
        entry: { status: string; placement: number | null; circles: number | null } | null;
    }[];
}>();

/** `App\Enums\RaceEntryStatus` case names, as words. A token outside the map prints as it arrived. */
const STATUS_LABELS: Record<string, string> = {
    NotOffered: 'Not offered',
    Skipped: 'Skipped',
    Entered: 'Entered',
    Completed: 'Completed',
    Scheduled: 'Scheduled (imported)',
};

const statusLabel = (status: string): string => STATUS_LABELS[status] ?? status;
</script>

<template>
    <section v-if="props.slots.length > 0" class="card" role="region" aria-label="Team race calendar">
        <h2 class="text-lg font-semibold text-ink-strong">Team race calendar</h2>
        <p class="mt-1 text-sm text-ink-muted">
            The five seeded team-race slots for this scenario, oldest round first. A slot with no
            entry is unrecorded; it is never counted as a loss.
        </p>

        <ul class="mt-3 divide-y divide-rule-soft">
            <li
                v-for="slot in props.slots"
                :key="slot.source_key"
                class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 py-2 text-sm"
                :data-slot="slot.source_key"
                :data-recorded="slot.entry !== null"
            >
                <span class="font-semibold text-ink-strong">{{ slot.label }}</span>

                <span v-if="slot.entry === null" class="text-ink-muted">
                    <AbsenceValue
                        compact
                        reason="No entry has been recorded against this slot. A round with no result recorded is not a loss."
                    />
                </span>
                <span v-else class="flex flex-wrap gap-x-3 font-mono text-xs tabular-nums text-ink-muted">
                    <span class="font-sans font-semibold text-ink-strong">{{ statusLabel(slot.entry.status) }}</span>
                    <span>{{ slot.entry.circles === null ? 'circles not read' : slot.entry.circles + ' circles' }}</span>
                    <span>{{ slot.entry.placement === null ? 'no placement' : 'placed ' + slot.entry.placement }}</span>
                </span>
            </li>
        </ul>
    </section>
</template>
