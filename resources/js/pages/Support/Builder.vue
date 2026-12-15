<script setup lang="ts">
import { buttonClasses } from '../../components/Form/buttonStyles';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import CareerLayout from '../../layouts/CareerLayout.vue';
import ArtworkSlot from '../../components/ArtworkSlot.vue';
import DeckAnalysis from '../../components/support/DeckAnalysis.vue';
import SupportSlot from '../../components/support/SupportSlot.vue';
import SupportTypeMark from '../../components/support/SupportTypeMark.vue';
import CareerEventCatalog from '../../components/career/CareerEventCatalog.vue';
import type { SupportEventCatalog } from '../../types/careerEvents';
import { BaseInput, BaseSelect, BaseButton } from '../../components/Form';

/*
 * The deck builder (SCREEN-007, `SCR-CAR-007`).
 *
 * The one structural decision on this page: **the six selections live in the query string, not in
 * component state.** Every picker action is a `router.get` onto this same route, so a filter change, a
 * page change or an equip would otherwise wipe the five slots the Trainer had not submitted yet. The
 * URL is what carries them, which is the same move `DeckPanel.vue` makes for one slot at a time with
 * `open_url`, lifted to all six, and it is what lets the picker be a real paginated query instead of
 * five hundred option nodes in a `<select>`.
 *
 * That is also why replacement has no drag and no per-slot select. The picker row's Equip button writes
 * `deck[<slot>]` into the URL, the server re-renders, and focus comes back to the slot row that
 * changed. A drag would be a mouse-only path to the same write, and the deck is six ordered positions,
 * not a set to be rearranged.
 */
interface Effect {
    effect_id: number;
    name: string | null;
    display: string;
    value: number;
    symbol: string | null;
    calc: string | null;
}

interface Card {
    id: number;
    name: string;
    name_ja: string | null;
    title_ja: string | null;
    url: string;
    artworkURL: string | null;
    rarity_word: string;
    type: string;
    type_label: string;
    scenario_link: 'linked' | 'not_linked' | 'unknown';
    scenario_link_note: string | null;
    effects: Effect[];
    events: SupportEventCatalog;
}

interface Slot {
    position: number;
    label: string;
    is_friend: boolean;
    selected: string;
    card: Card | null;
    /** The flag the slot records, or null when nobody has said (`ADR-0023`). */
    ownership: 'OWNED' | 'RENTED' | null;
    /** ADR-0029 D1's per-run numerator: the level the card was at in this run, or null. */
    card_level: number | null;
}

interface Paginator<T> {
    data: T[];
    links: { url: string | null; label: string; active: boolean }[];
    total: number;
}

/**
 * One effect line in the deck analysis, declared to match `DeckAnalysis.vue`'s own `EffectLine`.
 *
 * The card line carries `basis` ('catalog' for an unequipped card's cap figure, 'level' for a card at
 * an entered level) and that `level`, both from `App\Services\DeckAnalysis` (`:110`, `:217-220`). This
 * file's copy listed only `card_name` and `display`, so passing `analysis.categories` into the
 * component compared two unrelated `EffectLine` types even though the payload was correct — and the
 * basis/level the component renders could not be checked from here.
 */
interface EffectLine {
    effect_id: number;
    name: string | null;
    mode: 'flat' | 'additive' | 'multiplicative';
    cards: { card_name: string; display: string; basis: 'catalog' | 'level'; level: number | null }[];
    total: { value: number; display: string; basis: string } | null;
}

const props = defineProps<{
    run: {
        id: number;
        name: string | null;
        status_label: string;
        scenario: string | null;
        scenario_label: string | null;
        run_url: string;
        events_url: string;
    };
    slots: Slot[];
    picker: {
        page: Paginator<Card>;
        offered: number;
        type: string | null;
        rarity: string | null;
        status: string | null;
        query: string | null;
        fillingSlot: number;
        askedFor: string;
    };
    types: { key: string; label: string }[];
    rarities: Record<string, string>;
    availabilities: string[];
    analysis: {
        covered: number;
        categories: Record<string, { label: string; blank: boolean; effects: EffectLine[] }>;
        uncategorised: EffectLine[];
        strengths: string[];
        weaknesses: string[];
    };
    action: string;
}>();

const page = usePage();
const errors = computed(
    () => (page.props.errors as Record<string, string | undefined> | undefined) ?? {},
);

/**
 * This slot's own refusal, keyed `deck.{position}.*` on the write. The whole-deck refusals stay in the
 * page's band above the grid; the per-slot ones print on the row they refuse, because the most common
 * one (a card the catalogue does not hold) is keyed to the slot and a band that reads only `errors.deck`
 * never showed it at all.
 */
const slotError = (position: number): string | undefined => {
    const key = Object.keys(errors.value).find((k) => k.startsWith(`deck.${position}.`));

    return key === undefined ? undefined : errors.value[key];
};

const type = ref(props.picker.type ?? '');
const rarity = ref(props.picker.rarity ?? '');
const status = ref(props.picker.status ?? '');
const search = ref(props.picker.query ?? '');
const loading = ref(false);
const pickerFailed = ref(false);
let pickerVisit = 0;

/**
 * The deck the form posts: one entry per position, blank meaning "not equipped", each carrying the
 * owned-or-rented flag the slot holds. The flag travels in the same form as the card because it is part
 * of the same record (`ADR-0023`): a slot the Trainer never classified posts null, which the server
 * stores as "not recorded" rather than as a defaulted Owned.
 */
const form = useForm({
    deck: Object.fromEntries(
        props.slots.map((slot) => [
            slot.position,
            {
                support_card_id: slot.selected,
                ownership: slot.ownership,
                card_level: slot.card_level === null ? '' : String(slot.card_level),
            },
        ]),
    ) as Record<number, { support_card_id: string; ownership: 'OWNED' | 'RENTED' | null; card_level: string }>,
});

/*
 * The picker writes its picks into the URL and the server answers with re-rendered slots, but every
 * `go()` navigation runs with `preserveState: true`, so this component never remounts and the form
 * above keeps its mount-time values. Without this sync, "Confirm deck" posted the deck as it stood
 * when the page was first opened — an empty one for any Trainer who equipped through the picker —
 * and `syncDeck`'s delete-then-insert would then wipe the six slots they had just built. Only a changed
 * card id resets its level. Copying ownership from the response
 * would clobber a toggle the Trainer made since the last server round trip.
 */
watch(
    () => props.slots,
    (slots) => {
        for (const slot of slots) {
            const entry = form.deck[slot.position];
            if (entry.support_card_id !== slot.selected) {
                entry.support_card_id = slot.selected;
                entry.card_level = '';
            }
        }
    },
);

/**
 * The current deck as the query string carries it, so a picker action can change one entry and keep the
 * other five. Read from the slots rather than from `form` because the form's state is the *submitted*
 * deck, and the point of the query string is the picks that are not submitted yet.
 */
function deckQuery(): Record<string, string> {
    const deck: Record<string, string> = {};

    for (const slot of props.slots) {
        if (slot.selected !== '') {
            deck[slot.position] = slot.selected;
        }
    }

    return deck;
}

function filterQuery(): Record<string, string | undefined> {
    return {
        type: props.picker.type ?? undefined,
        rarity: props.picker.rarity ?? undefined,
        status: props.picker.status ?? undefined,
        query: props.picker.query ?? undefined,
    };
}

/**
 * The one navigation on this page. `deck` is always the whole six-slot selection, so a filter change, a
 * page change and an equip all leave the other five positions exactly where the Trainer put them, and
 * `focusSlot` is where focus lands afterwards.
 */
function go(
    params: Record<string, string | number | undefined>,
    deck: Record<string, string>,
    focusSlot: number,
    reopenPickerOnFinish = false,
): void {
    if (form.processing) return;

    // Equip can supersede Replace. A cancelled visit must not unlock Save or move focus.
    const visit = ++pickerVisit;

    router.get(
        `/training-runs/${props.run.id}/deck`,
        { ...params, deck },
        {
            preserveState: true,
            preserveScroll: true,
            onStart: () => {
                pickerFailed.value = false;
                loading.value = true;
            },
            onNetworkError: () => {
                if (visit === pickerVisit) pickerFailed.value = true;
                return false;
            },
            onFinish: () => {
                if (visit !== pickerVisit) return;
                loading.value = false;
                void nextTick(() => {
                    if (visit !== pickerVisit) return;
                    if (pickerFailed.value) {
                        document.getElementById('deck-visit-error')?.focus();

                        return;
                    }

                    // The picker reopens itself when the visit carried a filter or a slot; focus
                    // belongs in its search box then, not on the slot row behind it.
                    if (reopenPickerOnFinish) {
                        openPicker(targeted.value);

                        return;
                    }

                    document.getElementById(`deck-slot-${focusSlot}`)?.focus();
                });
            },
        },
    );
}

function applyFilters(): void {
    go(
        {
            type: type.value || undefined,
            rarity: rarity.value || undefined,
            status: status.value || undefined,
            query: search.value || undefined,
            // The picker's target slot rides the query string (startReplace put it there), and a
            // filter change must keep it: dropping it would reset the target to Slot 1 and the
            // next Equip press would write into a slot the Trainer did not choose.
            slot: targeted.value,
        },
        deckQuery(),
        targeted.value,
        true,
    );
}

/** The picker's disclosure. Kept in a ref so a slot click can open it: `go()` runs with
 *  `preserveState: true`, so the component never remounts and a DOM grab on mount would be stale. */
const pickerPanel = ref<HTMLDetailsElement | null>(null);

/**
 * The picker's target. The query string is the server's answer and lags the click by one round trip,
 * so a click records its own choice here first: `startReplace(2)` followed immediately by `Equip`
 * must write slot 2, not the slot the previous page carried (the same class as R3-03).
 */
const targeted = ref<number>(props.picker.fillingSlot);

/**
 * Show the picker for a slot. Three things have to happen together or the click reads as a no-op:
 * the panel opens (it used to stay closed below the fold, so nothing visibly changed), it scrolls
 * into view (its top lands at the bottom edge of the viewport, so `block: 'center'` is what actually
 * moves it), and focus lands in its search box.
 *
 * The search box is found by query rather than by template ref: `BaseInput` renders a fragment, so a
 * `ref` on it names the component, not the `<input>`, and this page already reaches for the DOM by id
 * in `go()`'s focus move.
 */
function openPicker(position: number): void {
    targeted.value = position;

    void nextTick(() => {
        const panel = pickerPanel.value;

        if (panel === null) {
            return;
        }

        panel.open = true;
        // `start`, not `center`: the panel is taller than the viewport (25 rows), so centring it puts
        // its heading and filters above the fold and leaves the Trainer looking at the middle of a
        // card list with no idea which slot they are filling.
        panel.scrollIntoView({ block: 'start', behavior: 'smooth' });
        panel.querySelector<HTMLInputElement>('input[type="search"]')?.focus({ preventScroll: true });
    });
}

/** The Trainer's first click on a Replace button decides which slot the picker writes to. */
function startReplace(position: number): void {
    if (form.processing) return;
    openPicker(position);
    go({ ...filterQuery(), slot: position }, deckQuery(), position, true);
}

/** Equip writes one position and leaves the filters and the other five exactly where they were. */
function equip(cardId: number): void {
    const slot = targeted.value;

    go(
        { ...filterQuery(), slot },
        { ...deckQuery(), [slot]: String(cardId) },
        slot,
    );
}

function clearSlot(position: number): void {
    const deck = deckQuery();
    delete deck[position];

    go({ ...filterQuery(), slot: position }, deck, position);
}

function pickerSlot(): number {
    return targeted.value;
}

/*
 * A direct link that names a slot (`?slot=2`, which is what a paginated picker round trip and the
 * race strip's own `open_url` both produce) opens the panel on arrival. Without this, landing on the
 * page mid-pick showed six slots and a closed disclosure, which reads as though the link did nothing.
 */
onMounted(() => {
    if (props.picker.type !== null || props.picker.query !== null) {
        openPicker(props.picker.fillingSlot);
    }
});

function save(): void {
    if (!loading.value && !form.processing) form.post(props.action);
}
</script>

<template>
    <CareerLayout
        :trainee="props.run.name ?? ''"
        :trainee-ja="null"
        :scenario-label="props.run.scenario_label ?? 'No scenario chosen'"
        :status-label="props.run.status_label"
        :status="props.run.status_label.toLowerCase()"
        :run-url="props.run.run_url"
        current="deck"
    >
        <Head title="This run's six slots" />
        <template #title>This run's six slots</template>

        <div class="mt-1 flex flex-wrap items-start justify-between gap-3">
            <p class="max-w-3xl text-sm text-ink">
                This is this run's own deck; changing it here does not touch any other career. Effects
                apply from the next turn.
            </p>
            <a :href="run.run_url" class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:text-ink-strong">Back to cockpit</a>
        </div>

        <p v-if="errors.deck" class="mt-3 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk" role="alert">
            {{ errors.deck }}
        </p>

        <div class="mt-5">
            <!-- The six slots -->
            <section aria-labelledby="deck-slots-heading">
                <h3 id="deck-slots-heading" class="text-lg font-semibold text-ink-strong">The six slots</h3>

                <p class="mt-1 text-sm text-ink-muted">
                    A deck is six cards. Position six is the friend slot, and that role belongs to the
                    position: any card may sit in it.
                </p>

                <ul class="mt-3 grid gap-3 g-3">
                    <SupportSlot
                        v-for="slot in slots"
                        :key="slot.position"
                        v-bind="slot"
                        :ownership="form.deck[slot.position].ownership"
                        :card-level="form.deck[slot.position].card_level"
                        :filling-slot="picker.fillingSlot"
                        :error="slotError(slot.position)"
                        @replace="startReplace"
                        @ownership="(position, value) => (form.deck[position].ownership = value)"
                        @clear="clearSlot"
                        @level="(position, value) => (form.deck[position].card_level = value)"
                    />
                </ul>

                <p class="mt-3 text-xs text-ink-muted">
                    The owned or rented flag is saved with the deck, one value per slot, and stays on the
                    run after a reload. A slot you have not classified reads as N/A rather than as Owned.
                </p>

                <p
                    v-if="pickerFailed"
                    id="deck-visit-error"
                    role="alert"
                    tabindex="-1"
                    class="mt-3 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk"
                >
                    Could not update the card picker. Your deck edits are still here. Check the connection and try again.
                </p>
                <div class="savebar deck-actions mt-4">
                    <span class="dirty" role="status">{{ slots.filter((slot) => slot.card !== null).length }} of 6 slots filled</span>
                    <a :href="run.run_url" class="btn min-h-11 inline-flex items-center" :class="buttonClasses('secondary', 'sm')">Cancel</a>
                    <!-- Walk-8 E-21 (R7-95): the button names what it does — this write persists the
                         whole six-slot deck and leaves for the run page, while the per-slot controls
                         above only edit the form. `Save deck` read as one more slot-level writer. -->
                    <button type="button" class="btn btn-primary min-h-11" :class="buttonClasses('primary', 'sm')" :disabled="loading || form.processing" @click="save">
                        {{ form.processing ? 'Saving…' : 'Save and exit' }}
                    </button>
                </div>
                <p v-if="form.processing" role="status" class="text-sm text-ink-muted">Saving the deck…</p>
        <p v-if="form.recentlySuccessful" role="status" class="text-sm text-ink-muted">Saved.</p>
                <p class="mt-1 text-xs text-ink-muted">
                    Saving replaces the whole deck: slots left empty are cleared.
                </p>
            </section>

            <section class="card mt-5" aria-labelledby="support-events-heading">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 id="support-events-heading">Support events and chain progress</h2>
                    <a :href="run.events_url" class="inline-flex min-h-11 items-center text-sm font-medium text-ink-strong underline">All career events</a>
                </div>
                <p class="mt-1 text-sm text-ink-muted">
                    Purchased skills and received, unpurchased hints both provide evidence. A shared reward does not prove that every possible source event completed.
                </p>
                <p v-if="slots.every((slot) => slot.card === null)" class="mt-3 text-sm text-ink-muted">Equip support cards to see their sourced events.</p>
                <template v-for="slot in slots" :key="`events-${slot.position}`">
                    <details v-if="slot.card !== null" class="mt-3 rounded-md border border-rule-soft p-3">
                        <summary class="min-h-11 cursor-pointer py-2 text-sm font-semibold text-ink-strong">
                            {{ slot.label }} · {{ slot.card.name }}
                            <span v-if="slot.card.events.covered" class="ml-2 font-normal text-ink-muted">{{ slot.card.events.chain_completed }} of {{ slot.card.events.chain_length }} chain stages inferred completed</span>
                            <span v-else class="ml-2 font-normal text-ink-muted">Event catalog unavailable</span>
                        </summary>
                        <p v-if="!slot.card.events.recorded_deck" class="mb-3 text-xs text-ink-muted">This card is a preview selection. Run history is not attributed to it before the deck is saved.</p>
                        <CareerEventCatalog :items="slot.card.events.items" :id-prefix="`support-events-${slot.position}`" />
                    </details>
                </template>
            </section>

            <!-- HFW OVERRIDE (write fields): Swap/Add on a slot opens this picker; the wireframe
                 shows the six cards only, so the picker stays one disclosure below them. -->
            <details ref="pickerPanel" class="card mt-5">
                <summary class="flex min-h-11 cursor-pointer items-center text-sm font-semibold text-ink-strong">Choose a card</summary>
            <section aria-labelledby="deck-picker-heading" class="mt-2">
                <h3 id="deck-picker-heading" class="text-lg font-semibold text-ink-strong">Cards for Slot {{ targeted }}</h3>

                <p class="mt-1 text-sm text-ink-muted">
                    Choosing a card for Slot {{ targeted }} writes it there. A card already in another
                    slot cannot be equipped twice, because duplicates are spent on breaking it.
                </p>

                <form class="mt-3 flex flex-wrap items-end gap-3 text-sm" @submit.prevent="applyFilters">
                    <BaseSelect
                        v-model="type"
                        name="type"
                        label="Type"
                        :options="[{ value: '', label: 'All' }, ...types.map(option => ({ value: option.key, label: option.label }))]"
                    />
                    <BaseSelect
                        v-model="rarity"
                        name="rarity"
                        label="Rarity"
                        :options="[{ value: '', label: 'All' }, ...Object.entries(rarities).map(([value, word]) => ({ value, label: word }))]"
                    />
                    <BaseSelect
                        v-model="status"
                        name="status"
                        label="Availability"
                        :options="[{ value: '', label: 'All' }, ...availabilities.map((option: string) => ({ value: option, label: option }))]"
                    />
                    <BaseInput
                        v-model="search"
                        name="query"
                        type="search"
                        autocorrect="off"
                        autocapitalize="none"
                        :spellcheck="false"
                        enterkeyhint="search"
                        label="Name contains"
                    />
                    <BaseButton type="submit" variant="secondary">Filter</BaseButton>
                </form>

                <p v-if="errors.type" class="mt-2 text-sm text-risk">Type: {{ errors.type }}</p>
                <p v-if="errors.rarity" class="mt-2 text-sm text-risk">Rarity: {{ errors.rarity }}</p>
                <p v-if="errors.status" class="mt-2 text-sm text-risk">Availability: {{ errors.status }}</p>
                <p v-if="errors.query" class="mt-2 text-sm text-risk">Name: {{ errors.query }}</p>

                <p v-if="loading" role="status" class="mt-3 text-sm text-ink-muted">Loading cards…</p>

                <p class="mt-3 text-sm text-ink-muted">
                    {{ picker.page.total }} of {{ picker.offered }} cards available
                </p>

                <p
                    v-if="picker.page.data.length === 0"
                    class="mt-3 rounded-md border border-dashed border-rule bg-raised p-5 text-sm text-ink-muted"
                >
                    <template v-if="picker.offered === 0">
                        The support-card catalog holds no rows yet. Run
                        <code>php artisan uma:fetch gametora-support-cards</code> to fill it, or
                        <code>php artisan uma:reparse gametora-support-cards</code> if a fetch says the
                        document is unchanged.
                    </template>
                    <template v-else>
                        Nothing matches {{ picker.askedFor }}. A card you expect to be missing is a gap in
                        the fetched data rather than a mistake in the filter.
                    </template>
                </p>

                <template v-else>
                    <ul id="deck-picker-results" class="mt-2 divide-y divide-rule rounded-md border border-rule bg-raised">
                        <li
                            v-for="card in picker.page.data"
                            :key="card.id"
                            class="flex flex-wrap items-baseline gap-x-3 gap-y-1 px-3 py-3 text-sm"
                        >
                            <!-- The row thumbnail, keyed on the publisher's `support_id` and absent-safe
                                 (`ADR-0021` read half, `design-2.0` §45a "Support-card index, card row").
                                 `alt=""` because the row prints the name beside it, and `linkLabel`
                                 carries the anchor's accessible name so 4.1.2 and 2.5.3 both hold. -->
                            <ArtworkSlot
                                :url="card.artworkURL"
                                alt=""
                                size="size-12"
                                :href="card.url"
                                :link-label="card.name"
                                reserve
                            />

                            <a :href="card.url" class="font-semibold text-ink-strong hover:underline transition-colors duration-150 ease-out">{{ card.name }}</a>
                            <span class="font-mono text-xs text-ink-muted">{{ card.rarity_word }}</span>
                            <SupportTypeMark :type="card.type" :label="card.type_label" />
                            <span v-if="card.scenario_link === 'linked'" class="rounded-full bg-green-tint px-2 py-0.5 text-xs font-semibold text-ink-strong">
                                Scenario Link
                            </span>

                            <p
                                v-if="card.effects.length > 0"
                                class="flex w-full flex-wrap gap-x-3 gap-y-0.5 font-mono text-xs text-ink-muted"
                            >
                                <span v-for="effect in card.effects" :key="effect.effect_id">
                                    {{ effect.name ?? `[Unverified] effect ${effect.effect_id}` }} {{ effect.display }}
                                </span>
                            </p>

                            <div class="ml-auto flex shrink-0 items-center gap-1">
                                <button
                                    type="button"
                                    class="min-h-11 rounded-full border border-rule px-3 text-sm font-semibold text-ink hover:bg-sunken focus-visible:outline-2 focus-visible:outline-offset-2 transition-colors duration-150 ease-out"
                                    @click="equip(card.id)"
                                >
                                    Equip to {{ slots.find((slot) => slot.position === targeted)?.label }}
                                    <span class="sr-only">: {{ card.name }}</span>
                                </button>
                                <button
                                    v-if="slots.some((slot) => slot.selected === String(card.id))"
                                    type="button"
                                    class="min-h-11 rounded-full border border-rule px-3 text-sm font-semibold text-ink hover:bg-sunken focus-visible:outline-2 focus-visible:outline-offset-2 transition-colors duration-150 ease-out"
                                    @click="clearSlot(slots.find((slot) => slot.selected === String(card.id))!.position)"
                                >
                                    Clear
                                    <span class="sr-only"> {{ card.name }} from the slot it is in</span>
                                </button>
                            </div>
                        </li>
                    </ul>

                    <nav v-if="picker.page.links.length > 3" aria-label="Card pages" class="mt-3 flex flex-wrap gap-2 text-sm">
                        <template v-for="(link, index) in picker.page.links" :key="index">
                            <a
                                v-if="link.url"
                                :href="link.url"
                                :aria-current="link.active ? 'page' : undefined"
                                class="min-h-11 rounded-md border border-rule px-3 py-2 text-ink hover:bg-raised transition-colors duration-150 ease-out"
                                :class="link.active ? 'bg-raised font-bold text-ink-strong' : ''"
                                v-html="link.label"
                            />
                            <span v-else class="px-3 py-2 text-ink-muted" v-html="link.label" />
                        </template>
                    </nav>
                </template>
            </section>
            </details>
        </div>

        <details class="card mt-5">
            <summary class="flex min-h-11 cursor-pointer items-center text-sm font-semibold text-ink-strong">Deck analysis</summary>
            <div class="mt-2">
        <DeckAnalysis
            :covered="analysis.covered"
            :categories="analysis.categories"
            :uncategorised="analysis.uncategorised"
            :strengths="analysis.strengths"
            :weaknesses="analysis.weaknesses"
        />
            </div>
        </details>
    </CareerLayout>
</template>
