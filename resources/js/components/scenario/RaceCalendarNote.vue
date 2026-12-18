<script setup lang="ts">
/*
 * The `race_calendar` panel's renderer (plan §9.1). The Cockpit draws this scenario's calendar in
 * its own left column (`RunRaceStrip`, D14a), so the shell's fallback would print a false "cannot
 * draw" beside a column that is showing exactly this calendar. The renderer states where the
 * calendar lives instead of duplicating it, and it names no scenario: any run whose matrix turns
 * the flag on gets the same sentence.
 *
 * Lives as a component rather than a registration inline only because the registry seam must stay
 * importable from a Node-side test; see the registration block on `ScenarioPanel.vue`.
 */
import AlertRow from './AlertRow.vue';

defineProps<{
    label: string;
    kind: 'panel';
    name: string;
}>();
</script>

<template>
    <AlertRow
        glyph="○"
        text="Open Races in this run on the Cockpit."
        detail="Check recorded races, the current turn and upcoming mandatory races."
        tone="note"
    />
</template>
