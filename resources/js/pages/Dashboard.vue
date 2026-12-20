<script setup lang="ts">
import AppLayout from '../layouts/AppLayout.vue';
import PageHeader from '../components/ui/PageHeader.vue';
import { LinkButton } from '../components/Form';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { useVisitState } from '../composables/useVisitState';
import { allSectionsHidden, normalizeHiddenCards } from './Preferences/dashboardVisibility';
import { useLayout } from '../composables/useLayout';
import ArtworkSlot from '../components/ArtworkSlot.vue';
import AbsenceValue from '../components/AbsenceValue.vue';
import ReferenceDataNotice from '../components/ReferenceDataNotice.vue';
import GetRunningPanel from '../components/GetRunningPanel.vue';
import Pill from '../components/ui/Pill.vue';
import Tile from '../components/ui/Tile.vue';
import Note from '../components/ui/Note.vue';

/*
 * The landing screen, rebuilt as a structural clone of HFW `index.html` (owner steering: `index.html`
 * is the dashboard reference, not `dashboard.html` -- the two draw different boards).
 *
 * Region order is the wireframe's reading order and it is load-bearing (index.html:69-186):
 *
 *   1. page head: eyebrow, h1, lede, two actions, hairline
 *   2. "Pick up where you left off" + "Needs you"          (.g-side, 2.1fr / 1fr)
 *   3. four KPI tiles: Careers running / Trainees / Skills / Support cards   (.g-4)
 *   4. "Recent veterans" + "Quick actions"                 (.g-side, 2.1fr / 1fr)
 *
 * The Roster card and the separate Data Status card are gone from `index.html`, and its own
 * annotation 5 says so: the flat board became two, and the counts a Trainer read there are the
 * KPI tiles' own figures. The catalogue figure reachable from a card stays, as the "Trainees
 * catalogued" tile's door.
 *
 * The 72-mark turn rail is NOT drawn here: `index.html` has no rail, and the rail belongs to
 * `dashboard.html`'s board (annotation 2 there). Its fact survives as the Turn tile's "of 72",
 * which is exactly where `index.html:90` prints it.
 *
 * The wireframe's Table of contents and Annotation key are document artifacts -- one is a
 * navigation aid for reading the set, the other is a checklist for the person reviewing it -- and
 * neither is a screen. They are absent, and `tests/browser/dashboard.spec.ts` pins their absence.
 *
 * Absence is a word plus a reason, never a blank cell and never a bare tooltip: every `N/A` below
 * is paired with a sentence on the same screen (`AbsenceValue`'s disclosure, or the note).
 */

interface ActiveCareer {
    run_id: number;
    trainee: string;
    trainee_ja: string | null;
    scenario_label: string;
    position_label: string | null;
    turn: number;
    /** The career position the tile prints; null when the run has no position to claim. */
    career_turn: number | null;
    position_turn: number | null;
    /** Where the cockpit says the run stands, which can disagree with `turn`. */
    cockpit_turn: number | null;
    cockpit_label: string | null;
    total_turns: number;
    energy: number | null;
    energy_reading: { kind: 'band' | 'exact' | 'none'; value: number | null; band: string | null; text: string | null };
    team_rank: { value: string | null; value_hint: string };
    resource: { label: string; value: number | null; value_hint: string } | null;
    resume_url: string;
    artworkURL: string | null;
    /** Independent Training overlay (§1.1.7), present when this run is an idle session. */
    indep: { in_progress: boolean; completes_at: string | null; policy_label: string | null; abandon_url: string } | null;
}

interface VeteranRow {
    id: number;
    /** The disambiguating sentence: "Trainee · Scenario · date". */
    label: string;
    /** The Saved column's own value, `2026-10-15`. Empty when the run carries no start date. */
    saved_date: string;
    trainee: string;
    trainee_ja: string | null;
    scenario_label: string;
    run_id: number;
    run_url: string;
    artworkURL: string | null;
}

interface DataStatus {
    label: string;
    state: string;
    stale: boolean;
    verified_at: string | null;
    source: string;
}

const props = defineProps<{
    activeCareer: ActiveCareer | null;
    activeCareerCount: number;
    finishedRunCount: number;
    globalScenarioCount: number;
    careersUrl: string;
    recentVeterans: { rows: VeteranRow[]; total: number; limit: number; library_url: string };
    needsYou: {
        dataStatus: DataStatus;
        veteranCount: number;
        reviewPending: number;
    };
    quickActions: { label: string; to: string; icon: string }[];
    counts: {
        careersRunning: number;
        trainees: number;
        catalogueTrainees: number;
        forms: number;
        skills: number;
        supportCards: number;
        /** R6-24 / BO-008: the Global-released halves of the two catalogue totals. */
        globalTrainees: number;
        globalSupportCards: number;
    };
    /** Fresh install (UX-23): false while no catalogue row exists, and the KPI row trades its three
     *  zero tiles for one named state with the fetch command. */
    catalogueLoaded: boolean;
    /** First-run checklist (C6): the three stored facts the get-running panel prints. */
    firstRun: {
        fetch_done: boolean;
        career_exists: boolean;
        turn_recorded: boolean;
        training_url: string | null;
    };
    dataStatus: DataStatus;
}>();

const page = usePage();
const { visiting, visitFailed } = useVisitState();

const { mode: dashboardLayout } = useLayout();
const savedSettings = computed(() => (page.props.preferences?.settings ?? {}) as Record<string, unknown>);

/*
 * D18: one shared visibility mapping with Preferences/Edit (`dashboardVisibility.ts`). A legacy
 * `roster` id normalises to its canonical `data_status` on read; the all-hidden state derives from
 * the same visible section list, so the Settings toggle and the Dashboard cannot disagree.
 */
const hiddenCards = computed<string[]>(() =>
    normalizeHiddenCards(savedSettings.value.dashboard_hidden_cards),
);
const isCardHidden = (cardId: string): boolean => hiddenCards.value.includes(cardId);
const allCardsHidden = computed<boolean>(() => allSectionsHidden(hiddenCards.value));

const group = (n: number): string => n.toLocaleString('en-US');

/*
 * The latest live turn carries its own reading kind. A band-only observation has no numeric value,
 * so the tile prints the band text; only `kind === 'none'` is an absence.
 */
const energyReading = computed(() => props.activeCareer?.energy_reading ?? { kind: 'none' as const, value: null, band: null, text: null });
const energyText = computed<string>(() => {
    if (energyReading.value.kind === 'none') return 'not recorded';

    return energyReading.value.text ?? (energyReading.value.value !== null ? group(energyReading.value.value) : 'not recorded');
});

/*
 * The wireframe's grids (shell.css:399-406) are the shared `.g-side` / `.g-4` / `.g-3` primitives.
 * Their canvas crossings (844/584 for the wireframe's 1080/820 viewports) and the Compact
 * one-column rule live in `resources/css/layout-grid.css`, so every page reads one owner.
 */

const totalTurns = computed<number>(() => props.activeCareer?.total_turns ?? 0);

/*
 * Tile.vue's docblock pins the rule: a `title` is the accessible twin of the word, not the only
 * place an absence reason lives, and callers pair every absent tile with a sentence in the card.
 * The Energy and Team rank tiles were the named remaining title-only instances (DESIGN.md §5).
 * Rendering the same hint as visible prose puts it in the keyboard, touch and print paths without
 * changing the tile's look or the word it prints.
 */
const tileAbsenceNotes = computed<string[]>(() => {
    const career = props.activeCareer;
    if (career === null) {
        return [];
    }
    const notes: string[] = [];
    if (career.turn === 0) {
        notes.push('No turn has been logged for this career yet.');
    }
    if (career.resource !== null && career.resource.value === null && career.resource.value_hint !== '') {
        notes.push(career.resource.value_hint);
    }
    if (career.resource === null && energyReading.value.kind === 'none') {
        notes.push('No logged turn has recorded Energy for this career.');
    }
    if (career.team_rank.value === null && career.team_rank.value_hint !== '') {
        notes.push(career.team_rank.value_hint);
    }
    return notes;
});

// The 50-minute countdown for an Independent Training session (§1.1.7), computed from the stored
// completion instant and advanced once per second so the value actually moves. `mm:ss`, clamped at
// zero. Cleared on unmount to avoid leaks; guarded by onMounted so it never runs during SSR.
const now = ref<number>(Date.now());
let indepTimer: ReturnType<typeof setInterval> | null = null;

onMounted(() => {
    indepTimer = setInterval(() => {
        now.value = Date.now();
    }, 1000);
});

onUnmounted(() => {
    if (indepTimer !== null) {
        clearInterval(indepTimer);
        indepTimer = null;
    }
});

const indepRemaining = computed<string | null>(() => {
    const completes = props.activeCareer?.indep?.completes_at;

    if (completes === null || completes === undefined) {
        return null;
    }

    const seconds = Math.max(0, Math.floor((new Date(completes).getTime() - now.value) / 1000));
    const mm = Math.floor(seconds / 60);
    const ss = seconds % 60;

    return `${mm}:${String(ss).padStart(2, '0')}`;
});

/*
 * S1.6: giving up is an ending, so it asks before it writes.
 *
 * The button posted straight to `abandon_url` with no question and no acknowledgement, and the only
 * thing that happened on success was this card losing its `in_progress` block: the session was retired,
 * the recorded state stayed, and nothing said so. Two harms on one control. A misclick ended a session;
 * and a Trainer who did mean it could not tell whether the session had ended or the page had simply
 * re-rendered, because retiring a run and losing the overlay look the same from here.
 *
 * `confirm()` is the tree's existing vocabulary for an ending with no undo (Veterans, TransferRequests,
 * TrainingDetail). The question names both consequences the code actually produces: the run is retired,
 * and the one-at-a-time rule is released.
 */
function giveUpIndependentTraining(): void {
    const url = props.activeCareer?.indep?.abandon_url;

    if (url === null || url === undefined) {
        return;
    }

    if (!confirm('Give up this Independent Training session? The run is retired and its recorded state stays. You can start a new session afterwards.')) {
        return;
    }

    // `preserveScroll` because the card sits below the fold on a long board: without it the answer to
    // "did that work" is arriving halfway up the page.
    router.post(url, {}, { preserveScroll: true });
}

/*
 * The lede is the wireframe's own sentence with its three figures bound to live props
 * (index.html:59). The verification line that used to trail it now lives where the wireframe puts
 * it -- inside the "Needs you" column's data-status tile (index.html:116) -- because a fact printed
 * twice on one screen reads as two facts.
 */
const lede = computed<string>(
    () =>
        `${props.activeCareerCount} active career${props.activeCareerCount === 1 ? '' : 's'}, ` +
        `${props.finishedRunCount} finished run${props.finishedRunCount === 1 ? '' : 's'}, and ` +
        `${props.globalScenarioCount} permanent Global scenario${props.globalScenarioCount === 1 ? '' : 's'}.`,
);



/*
 * The note under the tiles (index.html:102-107). One paragraph, in the wireframe's order:
 *
 *   1. which figures no logged turn has reported, when any are missing;
 *   2. the bold sentence naming the turn-count contradiction -- `turns recorded` (the count this
 *      strip prints, `stripValues()['turn']`) against `the position the run was imported at` (the
 *      cockpit's own standing, `nextTurnToPlay()`);
 *   3. the two live numbers, so the disagreement is checkable rather than asserted.
 *
 * The bold sentence and the numbers print whenever a career is running: the contradiction exists
 * whether or not Energy happens to be absent, and a note that only appeared for the absent figures
 * would drop the labelled-defect half as soon as a Trainer logged Energy. With nothing missing the
 * paragraph opens on the bold sentence instead of inventing an absence to lead with.
 */
const careerNote = computed<string | null>(() => {
    const career = props.activeCareer;

    if (career === null) return null;

    // The two readings a snapshot run carries: how many turns are logged, and where the run was
    // imported at. Both are correct (the UX-16 correction established the pair is a frame question,
    // not an arithmetic one), so the line states them without apologising for the tool.
    // `known defect`/`not a rendering choice` used to live here; the v3 audit filed the apology
    // itself as UX-08, because a Trainer does not need the HFW's changelog on their dashboard.
    //
    // RTX-02: a career the wizard has just created has **no** logged turn, and printing
    // `Turn 0 logged` over that state claimed a position the run does not have — the cockpit says
    // `No turn recorded yet` for the same run. Zero is the absence of a logged turn here, not a
    // position, so the sentence takes the cockpit's wording instead of counting from zero.
    // `AGENTS.md` §13's rule is the same one: an unrecorded value renders as an absence, never a
    // default.
    if (career.turn === 0) {
        const imported = career.cockpit_turn === null
            ? null
            : ` It was imported at turn ${career.cockpit_turn}.`;

        return `No turn has been logged for this career yet.${imported ?? ''}`;
    }

    const logged = `Turn ${career.turn} logged`;
    const imported = career.cockpit_turn === null
        ? null
        : ` · imported at turn ${career.cockpit_turn}`;

    return `${logged}${imported ?? ''}.`;
});

// How many Veterans the table is actually showing, for the footer's "7 veterans · 3 shown"
// (index.html:171). The limit travels from the controller, so the two halves of the sentence are
// both readings of the payload rather than one of them being typed here.
const veteransShown = computed<number>(() => props.recentVeterans.rows.length);
</script>

<template>
    <AppLayout :breadcrumb="[{ label: 'Dashboard' }]">
        <Head title="Dashboard" />
        <template #head>
            <PageHeader eyebrow="Dashboard" title="Trainer Desk" :description="lede">
                <template #actions>
                    <!-- The wireframe's own pair (index.html:61-64): "New career" is an outline and
                         "All careers" is the quiet one, so the page's ONE filled action is "Open
                         cockpit" in the resume card (annotations 1 and 6). A second filled button in
                         the head would make the accent mean "a button" rather than "the button". -->
                    <LinkButton href="/career/setup/scenario" variant="secondary">New career</LinkButton>
                    <LinkButton :href="props.careersUrl" variant="ghost">All careers</LinkButton>
                </template>
            </PageHeader>
        </template>

        <p v-if="visiting" role="status" class="mb-3 text-sm text-ink-muted">Loading the page you chose…</p>

        <p
            v-if="visitFailed"
            role="alert"
            class="mb-3 rounded-sm border border-risk bg-raised px-3 py-2 text-sm text-ink"
        >
            That page could not be loaded. Try again, or open it from the navigation.
            <button type="button" class="ml-2 underline" @click="router.reload()">Try again</button>
        </p>

        <div v-if="allCardsHidden" role="region" aria-labelledby="dashboard-empty-heading" class="card">
            <h2 id="dashboard-empty-heading" class="text-base">No cards are shown on the Trainer Desk.</h2>
            <p class="text-sm text-ink-muted">
                <span class="font-semibold text-ink">Settings &gt; General &gt; Show on Dashboard</span>
                names the toggles.
            </p>
            <LinkButton href="/preferences" variant="secondary" class="mt-3">Open Settings</LinkButton>
        </div>

        <div v-else class="flex flex-col gap-3.5" data-dashboard-root :data-layout="dashboardLayout">
            <!-- ROW ONE: Pick up where you left off | Needs you (index.html:71-131) -->
            <div class="grid gap-3.5 g-side" data-dashboard-row="pickup">
                <section
                    v-if="props.activeCareer && !isCardHidden('active_career')"
                    role="region"
                    aria-labelledby="pickup-heading"
                    class="card"
                    data-card="active_career"
                >
                    <h2 id="pickup-heading" class="text-base">Pick up where you left off</h2>

                    <!-- One row: the frame, the name block, and the one filled action on the page
                         (index.html:74-85, `display:flex; align-items:center; gap:16px`). The button
                         is a sibling of the text rather than a child of it, which is what puts it on
                         the right edge at desktop and lets it wrap under the name on a phone. -->
                    <div class="flex flex-wrap items-center gap-4 pb-1.5 pt-0.5">
                        <ArtworkSlot
                            :url="props.activeCareer.artworkURL"
                            alt=""
                            size="size-16"
                            class="shrink-0"
                        />
                        <div class="min-w-0 flex-[1_1_250px]">
                            <p class="flex flex-wrap items-center gap-2">
                                <span class="text-lg font-extrabold leading-tight text-ink-strong">{{ props.activeCareer.trainee }}</span>
                                <Pill tone="accent">{{ props.activeCareer.scenario_label }}</Pill>
                            </p>
                            <p class="mt-[3px] text-xs text-ink-muted">
                                <template v-if="props.activeCareer.trainee_ja || props.activeCareer.position_label">
                                    <span v-if="props.activeCareer.trainee_ja" lang="ja">{{ props.activeCareer.trainee_ja }}</span>
                                    <template v-if="props.activeCareer.trainee_ja && props.activeCareer.position_label"> · </template>
                                    <span v-if="props.activeCareer.position_label">{{ props.activeCareer.position_label }}</span>
                                </template>
                                <AbsenceValue
                                    v-else
                                    compact
                                    reason="No turn has been logged, so this career is not standing anywhere on the calendar yet."
                                />
                            </p>
                            <!-- Independent Training (§1.1.7): while the 50-minute window is open the
                                 Resume action yields the timer and the one-at-a-time rule. -->
                            <template v-if="props.activeCareer.indep?.in_progress">
                                <p class="mt-1 text-sm font-semibold text-ink-strong">
                                    Independent Training in progress
                                    <template v-if="props.activeCareer.indep.policy_label"> · {{ props.activeCareer.indep.policy_label }}</template>
                                    <template v-if="indepRemaining !== null"> · {{ indepRemaining }} remaining</template>
                                </p>
                                <p class="mt-0.5 text-xs text-ink-muted">
                                    You cannot start another training until this one completes.
                                </p>
                                <!-- An ending with no undo asks first. The label is the short one the
                                     card has room for, so the question is where the consequence is
                                     stated: the session is retired, the recorded state stays, and no
                                     second training can start until it is closed. `confirm()` is the
                                     vocabulary the rest of the tree already uses for this (Veterans,
                                     TransferRequests, TrainingDetail). -->
                                <button
                                    type="button"
                                    class="mt-1.5 inline-flex min-h-9 items-center rounded-md border border-rule bg-raised px-3 text-xs font-medium text-ink hover:bg-sunken transition-colors duration-150 ease-out"
                                    @click="giveUpIndependentTraining"
                                >
                                    Give up
                                </button>
                            </template>
                        </div>
                        <LinkButton :href="props.activeCareer.resume_url" variant="primary">Open cockpit</LinkButton>
                    </div>

                    <!-- index.html:87-100: `.grid g-3`, three tiles. Tile two is the scenario's own
                         third resource where it has one; where the scenario's resource IS team rank
                         (Unity Cup) the resource is already tile three and tile two falls back to
                         Energy. The Turn tile carries "of 72" as the wireframe's quiet suffix, which
                         is the whole of the turn-length fact on this board. -->
                    <div class="mt-1.5 grid gap-2.5 g-3">
                        <Tile
                            label="Turn"
                            :value="props.activeCareer.career_turn === null ? (props.activeCareer.turn === 0 ? 'not recorded' : group(props.activeCareer.turn)) : group(props.activeCareer.career_turn)"
                            :absent="props.activeCareer.career_turn === null && props.activeCareer.turn === 0"
                            :suffix="'of ' + totalTurns"
                            :hint="props.activeCareer.turn === 0 ? 'No turn has been logged for this career yet.' : (props.activeCareer.career_turn !== null && props.activeCareer.career_turn !== props.activeCareer.turn ? `Career position: ${props.activeCareer.career_turn}; logged turns: ${props.activeCareer.turn}` : undefined)"
                            data-tile="turn"
                        />
                        <Tile
                            v-if="props.activeCareer.resource"
                            :label="props.activeCareer.resource.label"
                            :value="props.activeCareer.resource.value !== null ? group(props.activeCareer.resource.value) : 'not recorded'"
                            :absent="props.activeCareer.resource.value === null"
                            :hint="props.activeCareer.resource.value === null ? props.activeCareer.resource.value_hint : undefined"
                            data-tile="resource"
                        />
                        <Tile
                            v-else
                            label="Energy"
                            :value="energyText"
                            :absent="energyReading.kind === 'none'"
                            :hint="energyReading.kind === 'none' ? 'No logged turn has recorded Energy for this career.' : undefined"
                            data-tile="energy"
                        />
                        <Tile
                            label="Team rank"
                            :value="props.activeCareer.team_rank.value ?? 'not recorded'"
                            :absent="props.activeCareer.team_rank.value === null"
                            :hint="props.activeCareer.team_rank.value === null ? props.activeCareer.team_rank.value_hint : undefined"
                            data-tile="team_rank"
                        />
                    </div>

                    <p
                        v-for="note in tileAbsenceNotes"
                        :key="note"
                        class="mt-1 text-xs text-ink-muted"
                    >{{ note }}</p>

                    <Note v-if="careerNote" class="mt-2.5">{{ careerNote }}</Note>
                </section>

                <!-- The same card, saying there is nothing to resume rather than showing an empty rail. -->
                <section
                    v-else-if="!isCardHidden('active_career')"
                    role="region"
                    aria-labelledby="pickup-empty-heading"
                    class="card"
                    data-card="active_career"
                >
                    <h2 id="pickup-empty-heading" class="text-base">Pick up where you left off</h2>
                    <p class="text-sm font-semibold text-ink-strong">Not recorded: no career is running.</p>
                    <p class="mt-1 text-xs text-ink-muted">
                        Start a career to track turns, Energy and race record in one place, or import one
                        you have already started in the client.
                    </p>
                    <p class="mt-1 text-xs text-ink-muted">A running career shows the trainee, the turn, Energy, Mood and Skill Points.</p>
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        <!-- Nothing to resume is the one state where the head's outline is not enough:
                             there is no resume card to carry the accent, so "Start a career" takes it. -->
                        <LinkButton href="/career/setup/scenario" variant="primary">Start a career</LinkButton>
                        <Link
                            href="/career/snapshot"
                            class="inline-flex min-h-11 items-center px-1 text-sm font-semibold text-ink underline underline-offset-2 hover:decoration-2"
                        >Start from existing snapshot</Link>
                    </div>
                    <!-- R7-40 / walk-8 E-03: the other door's own line, so the one-word difference
                         between the two import labels is answered where each is read. -->
                    <p class="mt-2 text-xs text-ink-muted">
                        A career you are already partway through is recorded at its current position;
                        a completed turn log arrives through the CSV importer instead.
                    </p>
                </section>

                <!-- The wireframe's three stacked tiles (index.html:110-130): `.k` key, a 14px value,
                     a muted subline, and one underlined door each. -->
                <section
                    v-show="!isCardHidden('data_status')"
                    role="region"
                    aria-labelledby="needs-you-heading"
                    class="card"
                    data-card="needs_you"
                >
                    <h2 id="needs-you-heading" class="text-base">Needs you</h2>
                    <div class="flex flex-col gap-[9px]">
                        <!-- The risk edge reads the `stale` flag, not the word (index.html:113). -->
                        <div
                            v-show="!isCardHidden('data_status')"
                            class="flex items-center justify-between gap-3 rounded-sm border border-rule bg-raised px-2.5 py-2"
                            :class="props.needsYou.dataStatus.stale ? 'border-l-[3px] border-l-risk' : ''"
                            data-needs-you="data_status"
                        >
                            <div class="min-w-0">
                                <div class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Data status</div>
                                <div class="text-sm font-extrabold leading-[1.3] text-ink-strong">
                                    {{ props.needsYou.dataStatus.label }} &middot; {{ props.needsYou.dataStatus.state }}
                                </div>
                                <p class="text-xs text-ink-muted">
                                    <template v-if="props.needsYou.dataStatus.verified_at">
                                        Default scenario data verified {{ props.needsYou.dataStatus.verified_at }} &middot; {{ props.needsYou.dataStatus.source }}
                                    </template>
                                    <AbsenceValue
                                        v-else
                                        compact
                                        reason="No verification date is recorded for the scenario matrix."
                                    />
                                </p>
                            </div>
                            <Link
                                href="/database/sources"
                                class="inline-flex min-h-11 shrink-0 items-center text-xs text-ink-strong underline underline-offset-2 hover:decoration-2"
                            >Source ledger</Link>
                        </div>

                        <div
                            class="flex items-center justify-between gap-3 rounded-sm border border-rule bg-raised px-2.5 py-2"
                            data-needs-you="veterans"
                        >
                            <div class="min-w-0">
                                <div class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Veterans</div>
                                <div class="text-sm font-extrabold leading-[1.3] text-ink-strong">
                                    {{ group(props.needsYou.veteranCount) }} banked
                                </div>
                            </div>
                            <Link
                                :href="props.recentVeterans.library_url"
                                class="inline-flex min-h-11 shrink-0 items-center text-xs text-ink-strong underline underline-offset-2 hover:decoration-2"
                            >Open the library</Link>
                        </div>

                        <div
                            class="flex items-center justify-between gap-3 rounded-sm border border-rule bg-raised px-2.5 py-2"
                            data-needs-you="review"
                        >
                            <div class="min-w-0">
                                <div class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Review queue</div>
                                <div class="text-sm font-extrabold leading-[1.3] text-ink-strong">
                                    <!-- 2026-11-19 (Unit-01 identity): pending review is the exact job the
                                         owner's spec gives Warning Orange ("review queue counts, pending
                                         review indicators"). `--color-status-caution` is a FILL token
                                         paired with `--color-status-caution-ink`, so the count rides a
                                         chip rather than being coloured as text; that keeps the pair
                                         the G-18 contract already measures in every theme. -->
                                    <template v-if="props.needsYou.reviewPending > 0">
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="rounded-sm bg-status-caution px-1.5 py-0.5 leading-none text-status-caution-ink" data-review-count>{{ group(props.needsYou.reviewPending) }}</span> pending {{ props.needsYou.reviewPending === 1 ? 'match' : 'matches' }}
                                        </span>
                                    </template>
                                    <!-- index.html:126 prints the bare instruction. With nothing waiting the
                                         instruction is still the door's own words, and the count beside it
                                         would read "0 pending matches" -- a figure that says nothing. -->
                                    <template v-else>Check pending matches</template>
                                </div>
                            </div>
                            <Link
                                href="/review"
                                class="inline-flex min-h-11 shrink-0 items-center text-xs text-ink-strong underline underline-offset-2 hover:decoration-2"
                            >Open review</Link>
                        </div>
                    </div>
                </section>
            </div>

            <!-- C6 first-run checklist: while a step is outstanding the dashboard opens with a
                 route, not three zero tiles. The reference-data notice (UX-23) keeps priority for a
                 fully fresh install because its one command starts the only step that unlocks the
                 rest; the panel answers "what now" once past that door. -->
            <GetRunningPanel
                v-if="catalogueLoaded && (!firstRun.career_exists || !firstRun.turn_recorded)"
                :first-run="firstRun"
            />

            <!-- KPI strip: the wireframe's `.g-4` (index.html:133-154). Four figures, each a door to
                 the screen that owns its list where the wireframe draws one. "Careers running" leads
                 because it is the figure the resume card above features. -->
            <div class="grid gap-3.5 g-4" data-dashboard-row="kpi">
                <section class="card" aria-labelledby="kpi-careers-heading" data-card="kpi_careers">
                    <h2 id="kpi-careers-heading" class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Careers running</h2>
                    <p class="text-kpi font-extrabold leading-[1.2] text-ink-strong">{{ group(props.counts.careersRunning) }}</p>
                    <!-- 2026-11-19 (Unit-01 identity): the live-status line is a status, so it takes
                         the green role rather than the muted tier. The owner's spec names "active
                         counters and live-status indicators" for green, and this is the dashboard's
                         one live counter; the dot makes it read as a signal at a glance. -->
                    <p class="flex items-center gap-1.5 text-xs text-ink-muted">
                        <span
                            v-if="props.counts.careersRunning > 0"
                            aria-hidden="true"
                            class="size-1.5 flex-none rounded-full bg-status-positive"
                            data-live-dot
                        />
                        <span v-if="props.activeCareerCount > 1">{{ props.activeCareerCount }} live careers</span>
                        <span v-else-if="props.activeCareer">{{ props.activeCareer.trainee }} &middot; {{ props.activeCareer.scenario_label }}</span>
                        <span v-else>No career is running.</span>
                    </p>
                </section>

                <!-- UX-23: on a fresh install the three catalogue tiles all read 0, which answers
                     nothing a new Trainer is asking. One named state replaces the row's zeros: why
                     the app looks empty, and the one command that fills it. The careers tile stays,
                     because a career needs no catalogue to start. -->
                <ReferenceDataNotice
                    v-if="!catalogueLoaded"
                    reason="Nothing has been fetched yet, so the trainee, skill and support-card catalogues are empty. Nothing is wrong; the reference data has not been loaded."
                />
                <template v-else>

                <section class="card" aria-labelledby="kpi-trainees-heading" data-card="kpi_trainees">
                    <h2 id="kpi-trainees-heading" class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Trainees catalogued</h2>
                    <!-- The catalogue figure, not the app counter: the wireframe's 71 is what the
                         sourced dataset publishes, and the plan's §7.2 ruling prints it with the
                         catalogue's own door beside it. The door sits on the number's empty right
                         side instead of under it, so the card reads figure-first. -->
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-mono text-kpi font-extrabold leading-[1.2] text-ink-strong">{{ group(props.counts.catalogueTrainees) }}</p>
                            <!-- BO-008: the catalogue total without its Global scope read as though
                                 every trainee were playable on this client. The scope sits under the
                                 figure rather than in the heading, so the tile still reads figure-first. -->
                            <p class="mt-1 text-xs text-ink-muted" data-field="trainee-scope">{{ group(props.counts.globalTrainees) }} on [Global]</p>
                        </div>
                        <Link href="/umamusume" class="inline-flex min-h-11 shrink-0 items-center underline underline-offset-2 hover:decoration-2">Browse catalog</Link>
                    </div>
                </section>

                <section class="card" aria-labelledby="kpi-skills-heading" data-card="kpi_skills">
                    <h2 id="kpi-skills-heading" class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Skills</h2>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-mono text-kpi font-extrabold leading-[1.2] text-ink-strong">{{ group(props.counts.skills) }}</p>
                        <Link href="/skills" class="inline-flex min-h-11 shrink-0 items-center underline underline-offset-2 hover:decoration-2">Skill search</Link>
                    </div>
                </section>

                <section class="card" aria-labelledby="kpi-support-heading" data-card="kpi_support">
                    <h2 id="kpi-support-heading" class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Support cards</h2>
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-mono text-kpi font-extrabold leading-[1.2] text-ink-strong">{{ group(props.counts.supportCards) }}</p>
                            <!-- R6-24: the picker filters to the Global releases, so the tile names
                                 that scope beside the catalogue total rather than leaving a Trainer to
                                 reconcile 559 against 251 on another screen. -->
                            <p class="mt-1 text-xs text-ink-muted" data-field="support-scope">{{ group(props.counts.globalSupportCards) }} on [Global]</p>
                        </div>
                        <Link href="/support-cards" class="inline-flex min-h-11 shrink-0 items-center underline underline-offset-2 hover:decoration-2">Browse cards</Link>
                    </div>
                </section>
                </template>
            </div>

            <!-- ROW TWO: Recent veterans | Quick actions (index.html:156-186) -->
            <div class="grid gap-3.5 g-side" data-dashboard-row="veterans">
                <section
                    v-show="!isCardHidden('recent_veterans')"
                    role="region"
                    aria-labelledby="recent-veterans-heading"
                    class="card"
                    data-card="recent_veterans"
                >
                    <h2 id="recent-veterans-heading" class="text-base">Recent veterans</h2>

                    <p v-if="props.recentVeterans.rows.length === 0" class="text-sm text-ink-muted">
                        No veterans banked yet. Finish a run, set it to Completed, and save it from the Legacy Lab.
                    </p>
                    <!-- KI-25 convention (unchanged by the R-2 retirement of its two recorded
                         instances): a scroll container that clips must be focusable, or a keyboard
                         user cannot reach the content that scrolled out of view. Four columns in a
                         2.1fr grid track clip well above 320px, so this region needs the tab stop.
                         Same shape as DataTable.vue and Veterans/Index.vue: role="region" with a
                         name, tabindex="0", min-w-0 so the track can shrink, scroll-p-2 so the
                         focused edge is not flush against the rule. -->
                    <div
                        v-if="props.recentVeterans.rows.length"
                        class="min-w-0 overflow-x-auto scroll-p-2"
                        role="region"
                        tabindex="0"
                        aria-label="Recent veterans, scrollable"
                    >
                        <table class="w-full border-collapse text-xs">
                            <thead>
                                <tr>
                                    <th class="border-b border-rule-soft px-[9px] py-[7px] text-left text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Trainee</th>
                                    <th class="border-b border-rule-soft px-[9px] py-[7px] text-left text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Scenario</th>
                                    <th class="border-b border-rule-soft px-[9px] py-[7px] text-left text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Saved</th>
                                    <th class="border-b border-rule-soft px-[9px] py-[7px] text-right text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted"><span class="sr-only">Open the career</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="veteran in props.recentVeterans.rows" :key="veteran.run_id" class="hover:bg-raised">
                                    <td class="border-b border-rule-soft px-[9px] py-[7px] align-top">
                                        <span class="flex items-center gap-[9px]">
                                            <!-- A veteran saved without a mirror file reserves its cell and paints nothing: absence is the normal state (DESIGN.md §4.7). -->
                                            <ArtworkSlot :url="veteran.artworkURL" alt="" size="size-10" reserve />
                                            <span class="min-w-0">
                                                <b class="font-extrabold text-ink-strong">{{ veteran.trainee }}</b>
                                                <span v-if="veteran.trainee_ja" class="ml-1 text-ink-muted" lang="ja">{{ veteran.trainee_ja }}</span>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="border-b border-rule-soft px-[9px] py-[7px] align-top">{{ veteran.scenario_label }}</td>
                                    <td class="border-b border-rule-soft px-[9px] py-[7px] align-top font-mono">
                                        <AbsenceValue v-if="!veteran.saved_date" compact reason="No save date was recorded for this veteran." />
                                        <template v-else>{{ veteran.saved_date }}</template>
                                    </td>
                                    <td class="border-b border-rule-soft px-[9px] py-[7px] text-right align-top">
                                        <!-- D14: the destination is the career cockpit, so the action names a career
                                             and each link carries its record label so duplicate-name rows stay distinct. -->
                                        <LinkButton :href="veteran.run_url" variant="secondary" size="sm">Open career<span class="sr-only"> {{ veteran.label }}</span></LinkButton>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- The footer is one line in the wireframe (index.html:170-173): how many the
                         library holds, how many of them this card is showing, and the door to the
                         rest. The count on the left is the payload's own total, so it cannot drift
                         from the library it links to. -->
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs text-ink-muted">
                            {{ group(props.recentVeterans.total) }} veteran{{ props.recentVeterans.total === 1 ? '' : 's' }}
                            &middot; {{ veteransShown }} shown
                        </span>
                        <LinkButton :href="props.recentVeterans.library_url" variant="secondary" size="sm">All veterans</LinkButton>
                    </div>
                </section>

                <section
                    v-show="!isCardHidden('quick_actions')"
                    role="region"
                    aria-labelledby="quick-actions-heading"
                    class="card"
                    data-card="quick_actions"
                >
                    <h2 id="quick-actions-heading" class="text-base">Quick actions</h2>
                    <!-- Four outline buttons, full width, label centred (index.html:178-183). The
                         wireframe draws no marks here; the rail already carries one per destination,
                         and a second icon set on one card would be a second vocabulary for the same
                         destinations. -->
                    <nav aria-label="Quick actions">
                        <ul class="flex flex-col gap-2">
                            <li v-for="action in props.quickActions" :key="action.to">
                                <LinkButton :href="action.to" variant="secondary" class="w-full">{{ action.label }}</LinkButton>
                            </li>
                        </ul>
                    </nav>
                    <!-- R7-40 / walk-8 E-03: `Import a historical career` and the resume card's
                         differ by one word and neither stated what distinguishes them. One line per
                         door, in each door's own card. -->
                    <p class="mt-2 text-xs text-ink-muted">
                        A historical career arrives as a CSV turn log; a career you are already partway
                        through is recorded at its current position instead.
                    </p>
                    <!-- E-02 / R8: the sentence above names the second door, and until now only the
                         empty-resume branch actually linked it — so a Trainer with a career already
                         running (the common case, and the one where recording a second is most likely)
                         read about a door this page did not offer. The link is unconditional here
                         because this card always renders. -->
                    <p class="mt-2 text-xs">
                        <Link
                            href="/career/snapshot"
                            class="inline-flex min-h-11 items-center font-semibold text-ink-strong underline underline-offset-2 hover:decoration-2"
                        >Start from existing snapshot</Link>
                    </p>
                    <details class="mt-3">
                        <summary class="inline-flex min-h-11 cursor-pointer list-none items-center text-xs font-semibold text-ink-strong">
                            Why four destinations
                        </summary>
                        <p class="mt-1.5 text-xs text-ink-muted">
                            Quick actions group the destinations the sidebar lists, with one primary action per card.
                        </p>
                    </details>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
