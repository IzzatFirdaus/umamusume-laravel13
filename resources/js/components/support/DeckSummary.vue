<script setup lang="ts">
/*
 * The assigned-card summary of the career setup wizard's deck step, `SCR-CAR-009`.
 *
 * **What this answers, and what it refuses to answer.** Two questions, read apart: which cards the deck
 * holds and whether each one is a copy this Trainer owns or one rented from a friend, and what a card of
 * that rarity is worth at each limit-break tier from unbroken to Max Limit Break. It prints no break count
 * for the Trainer's own copy, because there is none to print: the draft stores a level and nothing else
 * (`ADR-0029` D1, a numerator), and `ADR-0014` declines the card collection. The tier a level is read
 * against is the published ladder for that rarity, so `Lvl 45` typed on an R card names itself as past
 * that card's four-break ceiling instead of being quietly accepted.
 *
 * **It updates as the level is typed, not as it is saved.** The step writes on equip, on flag and on
 * clear, but a slot's level field has no writer of its own until `Continue to preflight` posts the deck
 * (`DeckSelect.vue`'s override note beside that door). Reading the live form row is the difference between
 * a summary that tracks the keystroke and one that trails it by a save, and nothing is invented to fill
 * the gap: the ladder arrives from the server, and the only figure worked out in the browser is which
 * tier's cap first holds a number already on screen.
 *
 * **No score, and no coverage panel.** `ADR-0020` §3 rules a deck rating out and Phase E moved the effect
 * coverage panel to the run-scoped builder. This section states identity, ownership and the stated values
 * at each tier, and draws no conclusion from them.
 *
 * **Every figure is an anchor the export states.** Each tier level (30, 35, 40, 45, 50 for an SSR among
 * others) is one of the eleven anchors `UMAMUSUME_REFERENCE.md` §1.4.7 records, so a cell is a published
 * value rather than an interpolation. Where a card states nothing above its own last anchor the value
 * carries up, which is the rule `SupportCardEffects::atCap()` already applies and the reason a
 * four-break cell can equal a three-break one.
 */
import AbsenceValue from '../AbsenceValue.vue';
import SupportTypeMark from './SupportTypeMark.vue';
import { computed, ref, watch } from 'vue';
import { breakTier, BREAK_TIER_LABELS } from '../../services/career/breakTier';
import BaseSelect from '../Form/BaseSelect.vue';

interface LadderEffect {
    effect_id: number;
    name: string | null;
    display: string;
}

interface Tier {
    breaks: number;
    is_maximum: boolean;
    level: number;
    effects: LadderEffect[];
}

interface SlotCard {
    id: number;
    name: string;
    url: string;
    rarity_word: string;
    type: string;
    type_label: string;
    ladder: Tier[];
}

interface Slot {
    position: number;
    label: string;
    is_friend: boolean;
    ownership: 'OWNED' | 'RENTED' | null;
    card: SlotCard | null;
}

const props = defineProps<{
    /** The six positions, exactly as the step's own slot list carries them. */
    slots: Slot[];
    /**
     * The form's deck rows, live. The level a Trainer is typing sits here before any save moves it into
     * the draft, which is what lets the summary track the keystroke.
     */
    liveLevels: Record<number, { card_level: string }>;
}>();

/**
 * One entry per assigned card with its level, its tier and its ceiling read out once.
 *
 * Built here rather than in the template because the three readings are one decision: what number is on
 * screen, which tier's cap first holds it, and whether it clears every cap this rarity has.
 */
const entries = computed(() => props.slots.flatMap((slot) => {
    if (slot.card === null) {
        return [];
    }

    const raw = props.liveLevels[slot.position]?.card_level ?? '';
    const parsed = raw === '' ? Number.NaN : Number(raw);
    const level = Number.isInteger(parsed) && parsed > 0 ? parsed : null;
    const top = slot.card.ladder[slot.card.ladder.length - 1];
    const tierResult = breakTier(level, slot.card.ladder);

    return [{
        position: slot.position,
        slot,
        card: slot.card,
        level,
        tier: tierResult.tier !== null ? slot.card.ladder[tierResult.tier] : null,
        tierLabel: tierResult.label,
        tierIsMaximum: tierResult.isMaximum,
        tierLevel: tierResult.level,
        top,
        above: level !== null && top !== undefined && level > top.level,
    }];
}));

/**
 * The client's four diamonds, one filled per completed break (`UMAMUSUME_REFERENCE.md` §1.4.2). Drawn
 * beside the words and never instead of them, which is the rule `DESIGN.md` §6 sets for a glyph.
 */
function diamonds(card: SlotCard, filled: number): string {
    return '◆'.repeat(filled) + '◇'.repeat(card.ladder.length - 1 - filled);
}

/**
 * One row per effect, with that effect's value under each tier.
 *
 * The effect set is the same at every tier: `SupportCardEffects::atLevel()` drops a row that states no
 * anchor at all, and that does not depend on the level asked, so zipping the tiers positionally cannot
 * shift a value into the wrong row.
 */
function ladderRows(card: SlotCard): { key: number; name: string; cells: (string | undefined)[] }[] {
    const first = card.ladder[0];

    if (first === undefined) {
        return [];
    }

    return first.effects.map((effect, index) => ({
        key: effect.effect_id,
        // D-20: an absent dictionary row is marked by the source's own id, never with an invented word.
        name: effect.name ?? `[Unverified] effect ${effect.effect_id}`,
        cells: card.ladder.map((tier) => tier.effects[index]?.display),
    }));
}

/** Per-card selected tier index for the tier toggle filter. Empty string = show all tiers. */
const selectedTier = ref<Record<number, string>>({});

// Keep disclosures with their slot, but a tier index belongs to a specific card.
watch(
    () => new Map(props.slots.map(slot => [slot.position, slot.card?.id])),
    (cards, previous) => {
        for (const [position, id] of previous) {
            if (cards.get(position) !== id) delete selectedTier.value[position];
        }
    },
);

// Read the native disclosures directly so individual toggles never leave a stale bulk state.
const ladders = ref<HTMLDetailsElement[]>([]);

function setLadders(open: boolean): void {
    for (const ladder of ladders.value) ladder.open = open;
}

/** Get the tier index implied by the card's current level. */
function impliedTierIndex(entry: { level: number | null; card: SlotCard }): number | null {
    if (entry.level === null) return null;
    const found = entry.card.ladder.find((t) => entry.level! <= t.level);
    return found ? entry.card.ladder.indexOf(found) : null;
}
</script>

<template>
    <details class="card mt-4" aria-labelledby="deck-summary-heading">
        <!-- A native `<details>` carries the disclosure, its `expanded` state, the keyboard path and the
             marker, so none of that is hand-rolled here (`Cockpit.vue`'s Career tools card is the same
             shape). `<summary>` is a `display: list-item` box, which is the only display that paints the
             marker (`AbsenceValue.vue`'s measured note), and the heading stays inside it so the collapse
             control is also the section's entry in the outline. The count sits in the heading, so a
             collapsed card still says how much it is hiding.

             No `open`, and no controlled state: this is a reference table, not the decision input, and the
             decision surface is the six slots and the diagnostics beside them. `IA-4` (an index previews,
             a detail holds) and `GP-8` (only what the moment needs) both read one way, and the closed
             default is also what makes arrival at a narrow viewport safe: the seven-column table is the
             canonical two-dimensional exemption under 1.4.10 and it scrolls inside its own region when
             opened, but a section that starts closed never puts it on the page at all. Nothing persists
             the state, so every visit to the step starts from the preview rather than from wherever the
             last one left off. -->
        <summary class="min-h-11 cursor-pointer">
            <h2 id="deck-summary-heading" class="inline font-semibold">
                Deck summary
                <span class="text-xs font-semibold text-ink-muted">{{ entries.length }} assigned</span>
            </h2>
        </summary>

        <p class="mt-1 text-xs text-ink-muted">
            Every card the deck holds, whether this Trainer owns it or rented it from a friend, and what a
            card of that rarity is worth at each level from unbroken to Max Limit Break. The level column
            follows what is typed in the slot above it, before the deck is saved.
        </p>

        <p v-if="entries.length === 0" class="mt-3 text-sm text-ink-muted">
            Nothing assigned yet. Fill a slot above and this names it here, with its ownership and its
            ladder.
        </p>

        <template v-else>
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    class="min-h-11 rounded-md border border-rule bg-raised px-3 text-sm font-semibold text-ink hover:underline"
                    @click="setLadders(true)"
                    aria-label="Expand all card sections"
                >
                    Expand all
                </button>
                <button
                    type="button"
                    class="min-h-11 rounded-md border border-rule bg-raised px-3 text-sm font-semibold text-ink hover:underline"
                    @click="setLadders(false)"
                    aria-label="Collapse all card sections"
                >
                    Collapse all
                </button>
            </div>

            <!-- Seven columns of card facts will not fit 320 px, and the client's own table is the
                 canonical two-dimensional exemption — the failure was that its width escaped the page.
                 The region scrolls, the page does not. `tabindex="0"` with a name is `DataTable.vue`'s
                 wrapper shape: without the focus stop a keyboard user cannot scroll it and the arrow keys
                 move the page instead (WCAG 2.1.1). `contain-paint` is the half this surface needs and
                 `DataTable.vue` does not: with `overflow-x: auto` alone the root still panned 73 px at a
                 320 px viewport (the 414 px table reports its scrollable overflow out of a clipping block
                 nested in a `<details>`), and of the three candidates measured on the rendered page,
                 `container-type: inline-size` and `w-full min-w-0` left it at 393 while paint containment
                 returned `documentElement.scrollWidth` to 320, the region still scrollable.
                 `p-2 scroll-p-2` is what that containment then costs, and both halves are measured rather
                 than assumed: at 320 px the Level column's `N/A` disclosure lands flush against the
                 region's right edge when the browser brings a focused element into view (element right
                 287.17 against a clip at 287), and `contain-paint` cuts the house ring there (`2px`
                 outline, `2px` offset, so 4 px of reach). Padding alone did not fix it — the flush scroll
                 ignores it — so the region carries scroll padding as well, which is what focus-scrolling
                 honours. Neither moves a page edge: the region is border-box, the table still scrolls
                 inside it, and `documentElement.scrollWidth` still reads 320 at 320 px. -->
            <div
                role="region"
                tabindex="0"
                aria-label="Assigned support cards, scrollable"
                class="mt-3 contain-paint overflow-x-auto p-2 scroll-p-2 focus:outline-2 focus:outline-offset-2"
            >
            <table class="w-full text-sm">
                <caption class="sr-only">The assigned support cards, how each is held, and its level</caption>
                <thead>
                    <tr class="text-left text-xs text-ink-muted">
                        <th scope="col" class="pb-1 pr-4 font-semibold">Slot</th>
                        <th scope="col" class="pb-1 pr-4 font-semibold">Card</th>
                        <th scope="col" class="pb-1 pr-4 font-semibold">Type</th>
                        <th scope="col" class="pb-1 pr-4 font-semibold">Rarity</th>
                        <th scope="col" class="pb-1 pr-4 font-semibold">Held as</th>
                        <th scope="col" class="pb-1 pr-4 font-semibold">Level</th>
                        <th scope="col" class="pb-1 font-semibold">Breaks the level needs</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    <tr v-for="entry in entries" :key="entry.position">
                        <td class="py-2 pr-4 align-top text-ink-muted">{{ entry.slot.label }}</td>
                        <td class="py-2 pr-4 align-top">
                            <a :href="entry.card.url" class="font-semibold text-ink hover:underline">{{ entry.card.name }}</a>
                        </td>
                        <td class="py-2 pr-4 align-top">
                            <SupportTypeMark :type="entry.card.type" :label="entry.card.type_label" />
                        </td>
                        <td class="py-2 pr-4 align-top font-mono text-xs">{{ entry.card.rarity_word }}</td>
                        <td class="py-2 pr-4 align-top">
                            <!-- The two words the slot's own control prints, so one stored value has one
                                 rendering on the page. -->
                            <span v-if="entry.slot.ownership !== null" class="pill pill-neutral">
                                {{ entry.slot.ownership === 'OWNED' ? 'Owned' : 'Rented' }}
                            </span>
                            <AbsenceValue
                                v-else
                                compact
                                reason="Not recorded. This slot holds a card but no ownership has been chosen for it yet, and the draft stores no default: the two answers are the Owned and Rented buttons on the slot itself."
                            />
                        </td>
                        <td class="py-2 pr-4 align-top font-mono">
                            <template v-if="entry.level !== null">{{ entry.level }}</template>
                            <AbsenceValue
                                v-else
                                compact
                                reason="No level entered. The box beside this slot holds it, and the step writes it when you continue to preflight."
                            />
                        </td>
                        <td class="py-2 align-top">
                            <template v-if="entry.tier !== null">
                                <span aria-hidden="true" class="font-mono text-ink-faint">{{ diamonds(entry.card, entry.tier.breaks) }}</span>
                                <span class="ml-1">{{ entry.tierLabel }}</span>
                                <span class="text-ink-muted"> · cap Lvl {{ entry.tierLevel }}</span>
                            </template>
                            <!-- The ceiling is a published fact, not a danger, so it prints in ink: this
                                 sat in the risk hue, spending the system's one risk colour on a rarity cap
                                 and measuring 4.15:1 in the dark theme against 1.4.3's 4.5:1. -->
                            <span v-else-if="entry.above" class="block text-ink">
                                Above the ladder
                                <span class="block text-xs font-normal text-ink-muted">
                                    No break takes an {{ entry.card.rarity_word }} card past Lvl
                                    {{ entry.top?.level }}.
                                </span>
                            </span>
                            <AbsenceValue
                                v-else
                                compact
                                reason="Cannot be read. The tier is the one whose level cap first holds the level on screen, and no level is on screen."
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
            </div>

            <!-- One ladder per assigned card. The values are the anchors the source states at each tier's
                 level, so a column is the catalogue's figure for a card of that rarity and not a reading of
                 the copy in the slot: this tool has never seen anyone's copies (`ADR-0014`). -->
            <section
                v-for="entry in entries"
                :key="`ladder-${entry.position}`"
                :aria-labelledby="`deck-ladder-${entry.position}`"
                class="mt-4"
            >
                <details
                    ref="ladders"
                    class="card"
                    :aria-labelledby="`deck-ladder-${entry.position}`"
                >
                    <summary class="min-h-11 cursor-pointer">
                        <h3 :id="`deck-ladder-${entry.position}`" class="inline text-sm font-semibold text-ink-strong">
                            {{ entry.card.name }}
                            <span class="font-mono text-xs text-ink-muted">{{ entry.card.rarity_word }}</span>
                        </h3>
                    </summary>
                    <!-- Tier toggle: filters the ladder to one tier's row (D9, C20) -->
                    <div class="flex flex-wrap items-center gap-2">
                        <BaseSelect
                            v-model="selectedTier[entry.position]"
                            :options="[
                                { value: '', label: 'All tiers' },
                                ...entry.card.ladder.map((tier, idx) => ({ value: String(idx), label: BREAK_TIER_LABELS[tier.breaks] ?? (tier.is_maximum ? 'Max Limit Break' : `${tier.breaks} break${tier.breaks === 1 ? '' : 's'}`) }))
                            ]"
                            :disabled="entry.level === null"
                            :aria-label="`Filter ${entry.card.name} ladder to tier`"
                            class="w-40"
                        />
                        <span v-if="entry.level === null" class="text-xs text-ink-muted">Not recorded</span>
                    </div>
                    <div
                        role="region"
                        tabindex="0"
                        :aria-label="`${entry.card.name} values by level, scrollable`"
                        class="mt-2 contain-paint overflow-x-auto p-2 scroll-p-2 focus:outline-2 focus:outline-offset-2"
                    >
                <table class="w-full text-sm">
                    <caption class="sr-only">
                        {{ entry.card.name }} at each level from unbroken to Max Limit Break
                    </caption>
                    <thead>
                        <tr class="text-left text-xs text-ink-muted">
                            <th scope="col" class="pb-1 pr-4 font-semibold">Effect</th>
                            <th
                                v-for="tier in entry.card.ladder"
                                :key="tier.breaks"
                                scope="col"
                                class="pb-1 pr-4 font-semibold"
                                :style="{ display: (selectedTier[entry.position] ?? '') !== '' && (selectedTier[entry.position] ?? '') !== String(entry.card.ladder.indexOf(tier)) ? 'none' : '' }"
                            >
                                {{ BREAK_TIER_LABELS[tier.breaks] ?? (tier.is_maximum ? 'Max Limit Break' : `${tier.breaks} break${tier.breaks === 1 ? '' : 's'}`) }}
                                <span class="block font-mono font-normal">Lvl {{ tier.level }}</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        <tr
                            v-for="row in ladderRows(entry.card)"
                            :key="row.key"
                            :style="{ display: (selectedTier[entry.position] ?? '') !== '' && row.cells[Number(selectedTier[entry.position])] === undefined ? 'none' : '' }"
                        >
                            <th scope="row" class="py-1.5 pr-4 text-left font-normal text-ink-muted">{{ row.name }}</th>
                            <td
                                v-for="(cell, index) in row.cells"
                                :key="index"
                                class="py-1.5 pr-4 font-mono"
                                :style="{ display: (selectedTier[entry.position] ?? '') !== '' && index !== Number(selectedTier[entry.position]) ? 'none' : '' }"
                            >
                                {{ cell }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>

                <p v-if="ladderRows(entry.card).length === 0" class="mt-1 text-xs text-ink-muted">
                    The source states no effect anchor for this card, so there is no ladder to print.
                </p>
                <p v-else-if="(selectedTier[entry.position] ?? '') !== '' && ladderRows(entry.card).every(row => row.cells[Number(selectedTier[entry.position])] === undefined)" class="mt-1 text-xs text-ink-muted">
                                    No effect values stated for the selected tier.
                                </p>
                </details>
        </section>
        </template>

        <!-- The figures come from the published ladder and the stated anchors:
             `UMAMUSUME_REFERENCE.md` §1.4.2 (the per-rarity caps) and §1.4.7 (the anchor levels). A
             section reference is kept here rather than in the sentence, because `UiHygieneTest` refuses
             to print an identifier the Trainer does not hold. -->
        <p class="note mt-3 text-xs text-ink-muted">
            <b>The ladder is the upgrade model, not a reading of your collection.</b> A Global card takes
            four breaks by consuming copies of itself and each break adds five levels, so an SSR reaches
            Lvl 30 unbroken and Lvl 50 at Max Limit Break, an SR 25 to 45, an R 20 to 40. The figures above
            are the ones the source states at those levels, and where a card states no higher anchor its
            last value carries up.
        </p>
    </details>
</template>
