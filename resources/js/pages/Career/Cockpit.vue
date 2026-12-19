<script setup lang="ts">
/*
 * The Career Cockpit, `SCR-CAR-011` (SCREEN-009, plan §8 D8). The screen a Trainer reads on every turn.
 *
 * **Structure.** The four scenario variants share one region order, ported from the HFW set's
 * `cockpit-*` pages at shell density: the page head carries the trainee, the position and the run's
 * one primary action; the body is two columns, stats and the scenario on the left, the advisor and
 * "Where to go" on the right; the run's settings and record surfaces follow below. The old three-column
 * cockpit (timeline / decision / advisor) left with the HFW parity slice: the timelines are their own
 * screen, and the cockpit's job is the turn's decision plus the scenario it belongs to.
 *
 * **One decision, stated once.** The advisor's rail prints the recommendation, its reason and its cost
 * in one block (`NextDecision.vue`), and the page head repeats only the ACTION as the page's single
 * primary, which is HFW annotation 1: a Trainer can act without scrolling. The recommendation itself is
 * never restated in a second sentence.
 *
 * **The finale lives in the scenario card.** `advisor.finale` is the advisor's proximity read and
 * `scenario.finale_state` is the run's own record; both are printed beside the scenario panels rather
 * than only below the fold, which is the Goal-Gradient failure the audit filed (HFW annotation 2).
 *
 * **DM-1: 72 turns, finale outside them.** Every position line prints `N of 72` from
 * `header.total_turns` (the calendar's own constant, never a literal). A stored turn past 72 is the
 * finale phase the client numbers on its own, so it renders as `Finale phase`, never as turn 73+.
 *
 * The write door for a recorded turn is the Timeline's `Edit turn` link, which routes to the
 * dedicated Turn Edit screen (`runs.turns.edit`, `C6b.2`) — this page hosts no correction form and
 * reads no correction query string.
 *
 * **Loading and error are page-level** (ADR-0007): Inertia keeps the current page on screen during a
 * visit, so the state is announced rather than drawn as a skeleton. `invalid` and `exception` are
 * both cancelable, and returning `false` takes the failure out of Inertia's default modal so this
 * page's own `role="alert"` is the single surface.
 *
 * The props contract is declared locally: `defineProps<Imported>()` cannot resolve an imported type,
 * because TypeScript 7 ships no `lib/typescript.js` for `@vue/compiler-sfc` to load (plan §11). Every
 * page declares its own contract for the same reason.
 */
import CareerLayout from '../../layouts/CareerLayout.vue';
import AbsenceValue from '../../components/AbsenceValue.vue';
/*
 * `StatSummary` is no longer imported: the parity pass cut the summary strip, because no cockpit HFW
 * draws a second reading of the header's facts above the canvas. Its own copy defect went with it —
 * on a completed run it printed "No recommendation. See the advisor." while the advisor was
 * correctly absent. The component file is left in place for the Careers list to adopt or for
 * deletion in a follow-up; nothing in this tree renders it.
 */
import CareerStatePanel from '../../components/career/CareerStatePanel.vue';
import AdvisorRail from '../../components/career/AdvisorRail.vue';
import Section from '../../components/ui/Section.vue';
import PageHeader from '../../components/ui/PageHeader.vue';
import RunRaceStrip from '../../components/career/RunRaceStrip.vue';
import BaseInput from '@/components/Form/BaseInput.vue';
import BaseSelect from '@/components/Form/BaseSelect.vue';
import BaseRadio from '@/components/Form/BaseRadio.vue';
import { LinkButton, BaseButton } from '@/components/Form';
import { Deferred, Head, router } from '@inertiajs/vue3';
import { TURN_ENTRY_ENERGY_BANDS as energyBands, TURN_ENTRY_ENERGY_STATES as energyStates, TURN_ENTRY_STAT_FIELDS as statFields } from '../../domain/turnEntryFields';
import { computed, nextTick, onMounted, ref } from 'vue';
import { useVisitState } from '../../composables/useVisitState';
import { careerHasEnded } from '../../lib/career/resultAvailability';

interface Header {
    scenario_label: string;
    scenario_declared: boolean;
    year_label: string | null;
    month_label: string | null;
    turn: number;
    /**
     * Slice 5 step 2.6: the two figures the known turn-count defect separates. `logged_turns` is how
     * many recorded turn rows the log holds, and `next_turn_to_play` is where the model says the next
     * decision sits. `turn` above is the position the header prints; when it disagrees with the log's
     * own count the page prints both, because the divergence is a labelled defect rather than a number
     * the view is allowed to pick.
     */
    logged_turns: number;
    next_turn_to_play: number | null;
    /**
     * DM-1: the career's own length, `CareerCalendar::TURNS_PER_CAREER`. Strictly 72; the finale block
     * sits outside it, so a stored turn past this figure is the finale phase rather than turn 73+.
     */
    total_turns: number;
    energy: number | null;
    energy_text: string | null;
    mood: string | null;
    fans: number | null;
    skill_points: number | null;
    widgets: string[];
    values: Record<string, number | string | null>;
}

export interface GradeObjective {
    index: number;
    name: string;
    required: number;
}

/**
 * This run's own finale record, as `FinaleReader::forRun()` carries it: whether the block has arrived,
 * what was recorded against it, and the scenario's own label for it. Null when the catalogue holds no
 * finale row for the scenario.
 */
interface FinaleState {
    reached: boolean;
    outcome: string | null;
    placement: string | null;
    turn: number | null;
    label: string;
}

/**
 * Our Grand Concert's Performance reading. `enabled` is the matrix's `performance_input` flag read
 * server-side; the other three scenarios answer `false` with the same key set, so the card draws from
 * one flag and never from a scenario name (D-240, G-33). `observations` are the turn events this run
 * recorded, one per reading: no total is derived because no source publishes a starting value.
 */
interface Performance {
    enabled: boolean;
    types: string[];
    observations: { type: string; turn: number; delta: number }[];
}

const props = defineProps<{
    /** Visit-local reconciliation guidance from a creation or import response. */
    entryWarning?: string;
    run: { id: number; trainee: string; trainee_ja: string | null; notes: string | null; umamusume_id: number; scenario: string | null; status: string; status_label: string; scenario_label: string;
        /** The scenario's own caveat about where its figures come from, or null when it declares none. */
        support_data_note: { lead: string; body: string } | null; run_url: string; skills_url: string; index_url: string; timeline_url: string; result_url: string; training_url: string; deck_url: string; status_labels: Record<string, string>; scenarios: Record<string, string>; update_url: string; destroy_url: string; export_csv_url: string; export_json_url: string; current_objective_index: number | null;
        /**
         * KI-95: the import provenance line, `Imported {date} from {source}`, derived by the
         * controller only for runs an import wrote; a career someone started here carries null and
         * the header renders nothing rather than an absence.
         */
        import_label: string | null;
        /** The run-identity door and the delete door, both rendered by this page (`C6b.1`, `C6b.3`). */
        settings_url: string; confirm_delete_url: string };
    header: Header;
    /**
     * Where the career stands, as `CareerPosition::toArray()` carries it. The header's Year, Month and
     * Turn are resolved from it server-side when `hasImportedPosition` is true, because the month and
     * year spellings already live in `CareerCalendar` and `CareerYear::label()`; spelling them again
     * here would be a second place for the calendar to be wrong (ADR-0015).
     */
    careerPosition: {
        year: number;
        month: number;
        phase: string;
        turn_index: number;
        scenario_countdown: number | null;
        field_states: Record<string, string> | null;
        field_values: Record<string, number> | null;
    } | null;
    hasImportedPosition: boolean;
    scenarioCountdown: number | null;
    gradeObjectives: GradeObjective[];
    /*
     * The run's own identity, as the Trainer entered it (A6.1 to A6.3). Each field is null until a
     * writer records it, so a block with nothing to say renders the absence rather than a zero. The
     * fan ladder is read server-side through `FanLadder`, so the class and the gap are one band's
     * answer; `growth_rate` is keyed by the stat matrix, the same keys `state.stats` carries.
     */
    identity: {
        trainee_rarity: number | null;
        potential_level: number | null;
        card_title: string | null;
        growth_rate: Record<string, number | null> | null;
        stat_order: string[];
        /**
         * The four stats whose ceiling a Trainer may enter, each with what the run holds and what the
         * scenario publishes (`ADR-0025`). Wit is absent: no column holds it, so no field may write one.
         */
        caps: Record<string, { entered: number | null; scenario: number }>;
        fans: number | null;
        fan_ladder: { class: string | null; nextThreshold: number | null; gap: number | null; nextClass: string | null } | null;
    };
    /**
     * A-0.1: the cap arithmetic's recorded inputs (§1.2). The caps the run states, resolved the same
     * way the stat strip resolves them, beside the blue sparks the run's Legacy tree carries. The
     * source records that the two do not reconcile, so this is a read-out of inputs, not a derivation.
     */
    capComposition: {
        caps: Record<string, number>;
        sparks: { stat: string | null; stars: number | null; source: string }[];
        note: string;
    };
    /**
     * A-0.6: the derived team roster — the six deck cards' characters. A read-out, no stored roster;
     * `empty` names the absence when no deck card is equipped.
     */
    roster: {
        rows: { slot: number; name: string | null; friend: boolean; ownership: string | null }[];
        empty: string | null;
    };
    state: {
        stats: { key: string; label: string; current: number | null; target: number | null; cap: number }[];
        meta: { key: string; label: string; value: number | string | null }[];
        /** The card's base five (`S-A-P01.3`), or null when the run names no costume form. */
        starting_stats: Record<string, number> | null;
    };
    /** A-0.11: the client's Mood Effect headline (great tier: +20% training, +4% running). */
    moodEffect: { training: number; running: number };
    /** D11: the same five tiers the headline is read from, so the panel prints every cell. */
    moodEffectTable: Record<string, { training: number; running: number }>;
    actions: { key: string; label: string; href: string; recommended: boolean; note: string }[];
    /** The team-setup door (`v3.0.0`), null where the scenario records no team. */
    team_url: string | null;
    /** The scenario-panel door (`v3.0.0`), replacing the `Scenario detail` disclosure. */
    scenario_detail_url: string;
    // The decision's own shape is declared at `components/career/NextDecision.vue`, the one place that
    // reads it, and forwarded untouched the way the scenario section is (FD-2, plan §9a). `finale` stays
    // a sibling of the contract rather than a seventh key inside it.
    advisor: {
        decision: Record<string, unknown>;
        finale: { label: string; state: string; turns_away: number | null } | null;
    };
    /**
     * The career revision the AI layer fingerprints with, a sibling of `advisor` rather than a key
     * inside it (`advisor` is a recorded two-key contract). The panel compares a response against
     * this, which is how a same-turn edit is caught; it describes the career, not the provider.
     */
    advisor_revision: string;
    // The strip's own shape is declared at `components/career/RunRaceStrip.vue`, the one place that
    // reads it. The page forwards the bundle untouched, the way it forwarded the calendar cells.
    raceStrip: Record<string, unknown>;
    // The scenario panel's shape is declared at `components/scenario/ScenarioPanel.vue` for the same
    // reason: the shell is its one reader, and E2 to E4 register renderers against it.
    scenario: Record<string, unknown>;
    /**
     * Whether this scenario has a Performance region at all. Cheap, un-deferred, and the only thing
     * that decides whether the region renders: a placeholder for a region the scenario never draws
     * would be a lie (D-240, G-33).
     */
    performance_input: boolean;
    /**
     * Our Grand Concert's Performance reading. Deferred (UI/UX Phase 5 §5.3), so it is absent from
     * the first payload and lands on `<Deferred>`'s partial reload; `enabled` is false for every
     * other scenario.
     */
    performance?: Performance;
}>();

const { visiting, visitFailed, visitOutcome } = useVisitState();
const entryAlert = ref<HTMLElement | null>(null);
// Let the shell finish its navigation heading focus before announcing this exception.
onMounted(() => {
    if (props.entryWarning) requestAnimationFrame(() => entryAlert.value?.focus());
});

/**
 * KI-174: `<Deferred>`'s rescue slot needs a way to refetch the prop that failed.
 *
 * `only: ['performance']` names the PROP, not the group. The controller defers it as
 * `Inertia::defer(fn () => ..., 'cockpit-secondary', true)`, and a partial reload that named the group
 * would also drag in every other member of `cockpit-secondary` — work the retry does not need. Naming
 * the prop asks for exactly the one that failed.
 *
 * Inertia's defaults (`preserveState`, `preserveScroll`) are already what a retry wants, so a Trainer
 * who scrolled to the card does not land back at the top of the page.
 */
const performanceHeading = ref<HTMLElement | null>(null);

const reloadPerformance = (event: MouseEvent): void => {
    const runId = props.run.id;
    const retry = event.currentTarget;
    const restore = event.detail === 0 && retry instanceof HTMLElement && retry === document.activeElement;

    router.reload({
        only: ['performance'],
        onFinish: async (visit) => {
            // Deferred disables Retry while loading and removes it on recovery.
            // Wait for its finish listener and Vue's patch. Respect focus moved elsewhere.
            await nextTick();
            await nextTick();
            if (!restore || props.run.id !== runId || visit.interrupted || document.activeElement !== document.body) return;

            if (retry.isConnected) retry.focus();
            else if (!visit.cancelled) performanceHeading.value?.focus();
        },
    });
};

// U4: the empty state is an Active run's prompt to record a first turn. A closed run with no turns
// is not waiting for one, so it states its outcome and never offers the Training screen.
const empty = computed(() => props.run.status === 'Active' && props.header.turn === 0);

// The door an objective can be settled at, read off the grid's own entries rather than from a second
// route table. The grid already owns the href, and a due obligation with no door renders none.
const raceDoor = computed(() => props.actions.find((action) => action.key === 'race')?.href ?? null);

/**
 * DM-1: one phrase for the run's position, from the calendar's own denominator. A run with no logged
 * turn claims no number; a stored turn past 72 is the finale phase, which the client numbers on its
 * own and which is not a career turn.
 */
const turnPhrase = computed((): string => {
    if (props.header.turn <= 0) {
        return 'No turn recorded';
    }

    if (props.header.turn > props.header.total_turns) {
        return 'Finale phase';
    }

    return `Turn ${props.header.turn} of ${props.header.total_turns}`;
});

/**
 * Slice 5 step 2.6: the labelled-defect line. The header prints the run's position; the log holds a
 * number of recorded turns. For a played run they agree, and nothing is printed. For an imported run
 * whose position is ahead of its rows they disagree, and both figures print rather than one standing
 * for the other — the Dashboard already labels the same pair (`position_turn` beside `turn`), and the
 * cockpit must match that shape so a Trainer reading either screen is told the same thing.
 */
const turnDisagreement = computed((): string | null => {
    if (props.header.logged_turns === props.header.turn) {
        return null;
    }

    const logged = props.header.logged_turns;
    const plural = logged === 1 ? 'turn' : 'turns';

    return `The position reads turn ${props.header.turn}; the turn log holds ${logged} recorded ${plural}. `
        + 'The two disagree, so both are printed.';
});

/** This run's finale record, or null for a scenario the catalogue gives no finale row. */
const finaleState = computed((): FinaleState | null => (props.scenario as { finale_state?: FinaleState | null }).finale_state ?? null);

/**
 * The countdown the scenario card prints, when one exists. Two sources, one fact: the run's own finale
 * record says whether the block has arrived, and the advisor's proximity read is the only source that
 * dates it (the catalogue row carries no career turn for the finale block). A reached finale has no
 * countdown, and neither does one with no proximity inside the advisor's lookahead window.
 */
const finaleTurnsAway = computed((): number | null => {
    const advice = props.advisor.finale;
    const state = finaleState.value;

    if (advice === null || advice.turns_away === null) {
        return null;
    }

    if (state !== null && state.reached) {
        return null;
    }

    return advice.turns_away;
});

/**
 * The finale, in one line, for the scenario card and the page head. Three states, the same three the
 * Career Result prints: not yet reached, reached with nothing recorded, and recorded. `null` means the
 * catalogue holds no finale row at all, which is an absence the card prints rather than a blank.
 */
const finaleLine = computed((): string | null => {
    const state = finaleState.value;
    const advice = props.advisor.finale;

    if (state === null) {
        return advice === null ? null : `${advice.label}: ${advice.state}`;
    }

    if (state.reached) {
        return state.outcome === null
            ? `${state.label}: reached; outcome not recorded`
            : `${state.label}: ${[state.outcome, state.placement].filter((part): part is string => part !== null).join(', ')}`;
    }

    const away = finaleTurnsAway.value;

    return away === null
        ? `${state.label}: not yet reached`
        : `${state.label}: ${away} ${away === 1 ? 'turn' : 'turns'} away`;
});

/**
 * The closed run's own outcome, first: a finished career says what it achieved before anything else
 * (HFW annotation 5 on `cockpit-ura-finale.html`). A Retired run names the turn it stopped at, the
 * same spelling the careers list uses.
 */
const closedOutcome = computed((): string => {
    if (props.run.status !== 'Completed') {
        return props.header.turn > 0 ? `Retired at ${turnPhrase.value}` : 'Retired';
    }

    const state = finaleState.value;

    if (state === null || !state.reached || state.outcome === null) {
        return 'Finale outcome not recorded';
    }

    return `${state.label}: ${[state.outcome, state.placement].filter((part): part is string => part !== null).join(', ')}`;
});

/**
 * The page-head line. Position and scenario, with the closed run's outcome in front of them: the one
 * fact a finished career owes first.
 *
 * CORRECTED at R1: this used to say "Identity stars and the card form stay on the identity card so
 * one figure is not printed three times on one screen". That component was deleted at `530d62b9`
 * ("Deleted, because no cockpit HFW draws them: … the `CockpitIdentityCard` …"), so the sentence
 * pointed a reader at a shape this file no longer renders. Stars and the card form now live in the
 * "Run identity" write surface inside the closed "Career tools" disclosure, reached from the Actions
 * area. Since the lede carries the identity and the condition line, the page head prints them once.
 */
/**
 * The run's own identity block, as the HFW cockpit ledes carry it: the card title, the rarity and the
 * potential, one joined line. Each piece is absent until a writer records it, and `card_title` is the
 * verbatim Global client string (brackets included, e.g. `[Rosy Dreams]`), so nothing here is derived
 * or invented.
 */
const identityLine = computed((): string | null => {
    const parts: string[] = [];

    if (props.identity.card_title !== null) {
        parts.push(props.identity.card_title);
    }

    if (props.identity.trainee_rarity !== null) {
        parts.push(`★${props.identity.trainee_rarity}`);
    }

    if (props.identity.potential_level !== null) {
        parts.push(`Potential ${props.identity.potential_level}`);
    }

    return parts.length > 0 ? parts.join(' · ') : null;
});

/**
 * The energy and mood reading the HFW cockpit ledes print beside the identity (`cockpit-unity-cup.html`
 * line 59: `Energy Low band, Mood GREAT ↑ +20%`). Both are the header's own readings and each stays
 * absent rather than becoming a half answer; the mood figure is the client's published headline
 * (`config('uma.mood_effect.training')`), never a per-tier guess.
 */
const conditionLine = computed((): string | null => {
    const parts: string[] = [];

    if (props.header.energy_text !== null) {
        parts.push(`Energy ${props.header.energy_text}`);
    }

    if (props.header.mood !== null) {
        // moodEffect is the GREAT example. Only the recorded tier's row describes this turn.
        const tier = props.header.mood;
        const training = props.moodEffectTable[tier]?.training;
        const arrow = training === undefined ? '' : training > 0 ? '↑' : training < 0 ? '↓' : '→';
        const effect = training === undefined ? '' : ` ${arrow} ${training > 0 ? '+' : ''}${training}%`;
        parts.push(`Mood ${tier}${effect}`);
    }

    return parts.length > 0 ? parts.join(', ') : null;
});

const lede = computed((): string => {
    const parts: string[] = [];

    if (props.run.status !== 'Active') {
        parts.push(closedOutcome.value);
    }

    if (props.header.year_label !== null) {
        parts.push(props.header.year_label);
    }

    if (props.header.month_label !== null) {
        parts.push(props.header.month_label);
    }

    if (props.header.turn > 0 && props.header.turn <= props.header.total_turns) {
        parts.push(turnPhrase.value);
    }

    if (props.run.status === 'Active') {
        /*
         * The HFW cockpit ledes carry the run's identity and its energy/mood reading, and do not repeat
         * the scenario label here: the scenario is the crumb and the scenario card's pill, so a third
         * reading of it would be a surplus. The identity and the condition follow the position line as
         * one sentence, the way the wireframe draws them.
         */
        const identity = identityLine.value;

        if (identity !== null) {
            parts.push(identity);
        }

        const line = parts.join(' · ');
        const condition = conditionLine.value;

        return condition === null ? line : `${line}. ${condition}`;
    }

    parts.push(props.run.scenario_label);

    return parts.join(' · ');
});

/**
 * KI-95: the import provenance line, `Imported {date} from {source}`, derived by the controller for
 * the runs an import wrote. Appended to the lede's own join inside `ledeWithImport`, so one
 * `<p data-region="lede">` still carries the whole head description and the header's shape is
 * unchanged for the run that was never imported.
 */
const ledeWithImport = computed((): string => {
    const base = lede.value;

    return props.run.import_label === null ? base : `${base}. ${props.run.import_label}`;
});

interface RecommendedAction {
    action: string;
    action_url: string;
}

/** The advisor's recommendation, as its own words and its own door. */
const recommendation = computed((): RecommendedAction | null => {
    const value = (props.advisor.decision as { recommended?: RecommendedAction | null }).recommended;

    return value !== null && value !== undefined && typeof value.action === 'string' && typeof value.action_url === 'string'
        ? value
        : null;
});

/**
 * The page head's single primary action, which is the same action the advisor's rail states once
 * (HFW annotation 1). A fresh career has nothing to recommend, so it renders no primary at all
 * rather than an invented one. Once the career has ended the primary is the Career result door,
 * for both terminal states: F8 aligns this with `whereToGo`, the stepper and the Timeline, which
 * all read `careerHasEnded` (D11).
 */
const headAction = computed((): { label: string; href: string } | null => {
    if (isActive.value) {
        const value = recommendation.value;

        if (value === null) {
            return null;
        }

        return {
            label: value.action === 'Rest' ? 'Rest this turn' : `Train ${value.action} this turn`,
            href: value.action_url,
        };
    }

    return careerHasEnded(props.run.status)
        ? { label: 'Career result', href: props.run.result_url }
        : null;
});

/**
 * The scenario table's four team readings. They are computed rather than printed from the panel so
 * the card's surface matches `cockpit-unity-cup.html`, which draws them as table rows and nowhere
 * else. Each value is absent rather than zero when nothing recorded it.
 */
const teamLine = computed((): string => {
    const team = teamState.value;

    if (team === null) {
        return 'N/A, not recorded';
    }

    const parts = [team.team_name, team.team_motto].filter((part): part is string => part !== null && part !== '');

    return parts.length === 0 ? 'N/A, not recorded' : parts.join(' \u00b7 ');
});

/**
 * BO-015: the standing plus the figure it pays. Doc §1.8 reads `League 8th` beside the client
 * tooltip's `Team Ranking Bonus: All Attributes + 30`, and §7 finding 11 binds that figure to the
 * league standing's band. `league_bonus` is the band's own figure (derived by
 * `TeamPanelBuilder::leaguePlacementBonus()` from `config/scenarios.php`); a standing no band names
 * prints alone, and an unrecorded placement keeps the row's own `N/A`. The figure is never derived
 * here: this row prints the payload.
 */
const teamLeague = computed((): string => {
    const team = teamState.value;

    if (team === null || team.team_league_placement === null) {
        return 'N/A';
    }

    const placement = String(team.team_league_placement);
    const bonus = team.league_bonus ?? null;

    return bonus === null ? placement : `${placement} \u00b7 +${bonus} all attributes`;
});

/**
 * The Unity Trainings count §1.8 records on the Team Info panel (R6-48 coverage). It is the same
 * charge counter the burst economy reads from its other side, so the panel prints the stored number
 * and never derives one. Absent until stated: the cell prints the table's own `N/A` rather than a
 * zero no source states. Null and undefined are both the absence; the payload always carries the key.
 */
const teamUnityTrainings = computed((): string => {
    const count = teamState.value?.unity_trainings_count ?? null;

    return count === null ? 'N/A' : String(count);
});

/**
 * The five per-stat team grades §1.8 records (Speed A, Stamina A, Power A, Guts S, Wit A). The
 * payload ships them keyed by the stat matrix, one entry per stat with `grade` null until entered
 * (`TeamPanelBuilder::teamSection()` with the configured `stat_order`); the row joins whatever
 * grades it has and names each stat with its letter, so a letter is never bare and an unrecorded
 * one keeps the table's `N/A` rather than a default. Null when the payload carries no grades at all.
 */
const teamStatGrades = computed((): string => {
    const grades = teamState.value?.stat_grades ?? [];
    // A grade is `A` or `N/A`: the absent reading stays named rather than dropped, matching how the
    // League and Bursts rows state their own absences.
    const parts = grades.map((grade) => {
        const level = grade.facility_level == null ? '' : ` (facility level ${grade.facility_level})`;
        return `${grade.label} ${grade.grade ?? 'N/A'}${level}`;
    });

    return parts.length === 0 ? 'N/A' : parts.join(' · ');
});

/** TeamPanelBuilder supplies the combined interpretation only when both counts are known. */
const teamBursts = computed((): string => {
    const team = teamState.value;

    if (team === null || (team.spirit_bursts_count === null && team.extreme_bursts_count === null)) {
        return 'N/A';
    }

    const counts = `Spirit ${team.spirit_bursts_count ?? 'N/A'} · Extreme ${team.extreme_bursts_count ?? 'N/A'}`;
    if (team.combined_bursts == null) {
        return counts;
    }
    const band = team.burst_band == null ? '' : ` · Band ${team.burst_band}`;
    return `${counts} · Combined ${team.combined_bursts}${band}`;
});

const teamRank = computed((): string => {
    // Recorded through `TrainingRun::latestTeamRank()` — the stored `team_rank` column first, the
    // latest reported turn event as fallback (R6-48 owner ruling 2026-11-15) — and shipped as
    // `header.values.team_rank` (CockpitController::headerSection).
    const rank = props.header.values['team_rank'];
    if (typeof rank !== 'string' || rank.trim() === '') {
        return 'not recorded';
    }
    // §1.8 records the S emblem as `S (five stars)`; no source pairs a star count with any other
    // letter, so only S carries the qualifier rather than a blanket suffix that would invent a
    // star count for G..A and S+.
    return rank === 'S' ? 'S (five stars)' : rank;
});

/**
 * Spirit Burst payout panel: the countdown the burst widget used to print, now stated as what the
 * evidence supports. The old row carried `Need N more bursts in T turns`; the turn count came from a
 * hardcoded turn 70 that no source places, so the row states the timing as calendar vocabulary and
 * both counting readings instead. Only renders for Unity Cup when the team panel is composed.
 */
const teamBurstCountdown = computed((): string | null => {
    interface BurstReading {
        bursts?: number | null;
        band?: string | null;
        bursts_needed?: number | null;
    }
    interface BurstCountdown {
        counts?: Record<string, BurstReading>;
        payout_timing?: string | null;
        warning_message?: string | null;
    }

    const scenario = props.scenario as { team?: { burst_countdown?: BurstCountdown | null } } | null;
    const countdown = scenario?.team?.burst_countdown;

    // `TeamPanelBuilder::burstCountdown()` answers null when a run records neither burst counter
    // (zero-turn run #35), so the absent test is `== null`: `=== undefined` let the null through and
    // the read below threw `Cannot read properties of null (reading 'warning_message')` (BO-002).
    if (countdown == null) {
        return null;
    }

    if (countdown.warning_message != null && countdown.warning_message !== '') {
        return countdown.warning_message;
    }

    // At the top band nothing is needed, so the row still reports the reading and the timing rather
    // than vanishing and leaving the reader to infer that the counters were never entered.
    const combined = countdown.counts?.normal_and_extreme;

    if (combined?.bursts == null) {
        return null;
    }

    const timing = countdown.payout_timing ?? 'timing not published';

    return `${combined.bursts} counted (normal plus Extreme), ${combined.band ?? 'no band'} reached, ${timing}.`;
});

/**
 * "Where to go": the screens a career's turn leads into, from the doors this page already carries.
 * Every href is a prop or an action-grid entry, so no destination is spelled here and none can drift
 * from the route table. HFW parity for all four variants; Unity Cup's own keybox names it.
 */
const whereToGo = computed((): { label: string; href: string }[] => {
    const links: { label: string; href: string }[] = [];

    // U4: the turn doors belong to an Active run; the stepper already withholds Training once the
    // career has ended, and this card has to agree with it.
    if (isActive.value) {
        links.push({ label: 'Training decision', href: props.run.training_url });
        const race = props.actions.find((action) => action.key === 'race');

        if (race !== undefined) {
            links.push({ label: 'Race decision', href: race.href });
        }
    }

    links.push({ label: 'Skills planner', href: props.run.skills_url });
    links.push({ label: 'Run deck', href: props.run.deck_url });
    links.push({ label: 'Timeline', href: props.run.timeline_url });

    // D11: Career result is a live door only once the career has ended, the same rule the stepper
    // and the Timeline header read.
    if (careerHasEnded(props.run.status)) {
        links.push({ label: 'Career result', href: props.run.result_url });
    }

    return links;
});

/**
 * The completed card's Races tile. The URA HFW prints "4 of 4", a recorded-of-mandatory
 * ratio; the strip carries the recorded rows and no mandatory total, so the tile prints
 * the count it does have rather than a denominator it would be inventing.
 * HFW-OVERRIDE (text: races-denominator).
 */
const raceCount = computed((): number | null => {
    const run = (props.raceStrip as { run?: unknown[] }).run;

    return Array.isArray(run) ? run.length : null;
});

/**
 * The five Performance types with this run's latest recorded reading for each, or null.
 *
 * `performance` is deferred, so it is absent until `<Deferred>`'s reload lands. An empty list is the
 * honest answer before then: the region that reads this row set is itself gated on
 * `performance?.enabled`, so nothing renders the emptiness as "no readings".
 */
const performanceRows = computed((): { type: string; latest: { turn: number; delta: number } | null }[] => {
    const performance = props.performance;

    if (performance === undefined) {
        return [];
    }

    return performance.types.map((type: string) => {
        const readings = performance.observations.filter((observation) => observation.type === type);
        const latest = readings.length === 0 ? undefined : readings[readings.length - 1];

        return { type, latest: latest === undefined ? null : { turn: latest.turn, delta: latest.delta } };
    });
});

/**
 * The concert loop, in the order the sourced guide states it (`docs/scenarios/07-grand-concert.md`
 * §"The loop, in order", read 2026-10-05). The numbers a guide does not publish are absent from this
 * copy: it explains the shape of the loop, which is what a Trainer plans against, and claims no
 * per-turn amount or cost curve.
 */
const concertLoop = [
    { term: 'Lessons', detail: 'Open at turn 5, in the Lesson menu between the outing and race buttons.' },
    { term: 'Spend', detail: 'Performance buys Live Techniques and Songs.' },
    { term: 'Gauge', detail: 'Three Songs fill Live Performance Expectations, and a filled gauge guarantees Great Success.' },
    { term: 'Concerts', detail: 'Four Promo Concerts, then the Grand Concert, every six months from late December of Junior Year.' },
    { term: 'Payout', detail: '5 skill points per Technique Lesson and 25 per Song Lesson since the previous live; a live also raises the Performance cap by 50.' },
];

// A recorded reading is signed, so `+0` and `-0` never read as a missing value.
const signed = (value: number): string => (value >= 0 ? `+${value}` : String(value));

/**
 * A-0.1: the blue sparks the tree carries, one phrase each (`Power ★ (Parent A)`), or an explicit
 * absence when the run records no Legacy. The caps are printed as their own grid above it.
 */
const capSparkText = computed((): string => {
    if (props.capComposition.sparks.length === 0) {
        return "No blue spark is recorded in this run's Legacy.";
    }

    return props.capComposition.sparks
        .map((spark) => `${spark.stat ?? 'Unstated'} ${'★'.repeat(spark.stars ?? 0)} (${spark.source})`)
        .join(', ');
});

/*
 * The Unity Cup team editor (R2-14). The team system is the scenario's own, so the matrix's
 * `team_rank_ladder` panel flag decides whether the editor renders: a scenario name written into this
 * page would be the defect AGENTS.md §7 forbids. The payload's key set is uniform across scenarios, so
 * the flag and not the payload's presence is what gates the control.
 *
 * The shape is declared here rather than imported from the editor, because a `.vue` file's prop type
 * cannot be imported; the two are structurally identical by construction.
 */
interface TeamState {
    team_name: string | null;
    team_motto: string | null;
    team_league_placement: number | null;
    /** The band bonus the standing pays (BO-015), from the scenario's own ladder; null when no band names it. */
    league_bonus: number | null;
    team_preseason_wins: number | null;
    unity_trainings_count: number | null;
    spirit_bursts_count: number | null;
    extreme_bursts_count: number | null;
    combined_bursts: number | null;
    burst_band: string | null;
    /** The five per-stat team grades (A6.6), keyed by the stat matrix; null until entered. */
    stat_grades: { key: string; label: string; grade: string | null; facility_level: number | null }[];
}

const teamState = computed((): TeamState | null => (props.scenario as { team?: TeamState }).team ?? null);

const composesTeamPanel = computed(
    (): boolean =>
        (props.scenario as { panels?: Record<string, { on?: boolean }> }).panels?.team_rank_ladder?.on === true,
);

/*
 * The three run states. The Cockpit is a decision surface while a career is being played, and a summary
 * of one that has ended once it has not, so the top of the screen switches on `run.status` and names the
 * state in the DOM for the specs to read. `Retired` keeps the Completed shape and, like Completed,
 * carries the Career result door: a retired career's Result screen states the absence rather than
 * hiding the history (D11).
 */
const runState = computed((): string => props.run.status.toLowerCase());
const isActive = computed((): boolean => props.run.status === 'Active');

/**
 * What the stat strip's denominator is, in the strip's own words.
 *
 * The reference's §1.3.4 guard is the authority: an observed in-force ceiling must not be printed as
 * "the scenario cap", and the published floor must not be printed as either. Three states, three
 * words — `cap` where the Trainer entered every ceiling, `floor` where the run records none and the
 * figure is the scenario's published number, `in-force` where the run carries some but not all ceilings
 * (mixed: some rows show entered caps, others show the scenario floor).
 *
 * R7-19 read all five rows labelled `cap` on a run whose `cap_*` columns are all null (register §4.1;
 * walk 7 `§7.3 S11`). `in-force` is now reachable whenever a run's `cap_*` columns are partially set.
 */
const denominatorLabel = computed((): 'cap' | 'floor' | 'in-force' => {
    const entered = props.identity.caps;
    const values = Object.values(entered);
    const hasEntered = values.some((cap) => cap.entered !== null);
    if (!hasEntered) {
        return 'floor';
    }
    const allEntered = values.every((cap) => cap.entered !== null);
    return allEntered ? 'cap' : 'in-force';
});


// E4: the Cockpit renders a "Shop" jump only when the matrix composes one. The shape is the
// same across scenarios (the key is always present), so a `null` check carries the whole
// branch. Other scenarios see no Shop affordance.
const hasShop = computed((): boolean => {
    const shop = (props.scenario as { shop?: unknown }).shop;

    return shop !== null && shop !== undefined;
});

/*
 * Scroll to and focus the Shop heading (§28 "quick access from the Cockpit"). We do not rely
 * on `:focus-visible` scroll-margin because the heading carries `tabindex="-1"` and would
 * otherwise miss the visible scroll target.
 */
const jumpToShop = (): void => {
    const heading = document.getElementById('trackblazer-shop-heading');

    if (heading === null) {
        // v3.0.0: the shop heading lives on the scenario page now, so this door navigates there rather
        // than scrolling to a heading this page no longer renders. Without this the button would be a
        // control that does nothing, which is the failure the panel move would otherwise leave behind.
        router.visit(props.scenario_detail_url);

        return;
    }

    heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
    heading.focus({ preventScroll: true });
};
</script>

<template>
    <CareerLayout
        :trainee="props.run.trainee"
        :trainee-ja="props.run.trainee_ja"
        :scenario-label="props.run.scenario_label"
        :status-label="props.run.status_label"
        :status="props.run.status"
        :position="props.header.turn === 0 ? null : turnPhrase"
        :run-url="props.run.run_url"
        current="cockpit"
    >
        <Head :title="`Career: ${props.run.trainee}`" />

        <!-- The HFW page head: the small caps eyebrow, the trainee as the one `h1`, the position and
             outcome as the lede, and the run's single primary action. It renders in the shell's
             `role="banner"` region through `#head`, so the shell's own fallback title band is not
             drawn and the document keeps exactly one heading of each level. -->
        <template #head>
            <PageHeader eyebrow="Cockpit" :title="props.run.trainee" :description="ledeWithImport">
                <template #actions>
                    <LinkButton :href="props.run.index_url" variant="secondary" size="sm">
                        All careers
                    </LinkButton>
                    <!-- The same action the advisor states once, never a second recommendation. A
                         fresh career recommends nothing, so it renders no filled action at all; an
                         ended career renders the Career result door (D11). -->
                    <LinkButton v-if="headAction !== null" :href="headAction.href" variant="primary" size="sm">
                        {{ headAction.label }}
                    </LinkButton>
                </template>
            </PageHeader>
        </template>

        <p v-if="props.entryWarning" ref="entryAlert" role="alert" tabindex="-1"
            class="mt-3 mb-4 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-ink-strong">
            {{ props.entryWarning }}
            <a href="/training-runs" class="inline-flex min-h-11 items-center underline">Check all careers</a> before trying again.
        </p>
        <p v-if="visiting" role="status" class="mb-4 text-sm text-ink-muted">Loading…</p>
        <p v-if="visitFailed && visitOutcome === 'unknown'" role="alert" class="mb-4 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk">
            That screen did not load. Try again.
        </p>


        <div :data-run-state="runState" class="contents">

        <!-- The empty state names what is missing, why it matters and what to do (plan §10). It sits
             above the grid rather than replacing it: the grid's own entries are still the doors, and
             the advisor's refusal is a real state rather than a blank. Gated by `isActive` so a
             closed career with no recorded turn states its outcome instead of offering a first turn
             (UX audit U4). -->
        <Section
            v-if="empty && isActive"
            id="career-empty-heading"
            title="No turn recorded yet"
            class="rounded-lg border border-dashed border-rule bg-panel p-4"
        >
            <p class="mt-1 text-sm text-ink">
                Energy, Mood, Fans, Skill Points and the five stats are what this screen reads, and
                none has been entered for this run. Until one turn is recorded the advisor has
                nothing to rank, so it declines rather than guessing.
            </p>
            <a :href="props.run.training_url" class="mt-2 inline-flex min-h-11 items-center font-medium text-ink-strong underline">
                Record the first turn through Training
            </a>
        </Section>

        <!-- A closed run states its outcome first (HFW annotation 5 on the URA page): what the career
             achieved is the fact that matters once nothing is being decided. The advisor rail below
             collapses to the record, and no recommendation is invented for a career that has ended. -->
        <Section
            v-if="!isActive"
            id="cockpit-summary-heading"
            title="This run is complete."
            class="rounded-lg border border-rule bg-panel p-4"
        >
            <p class="mt-1 text-sm text-ink" data-region="closed-outcome">
                Nothing is being decided, so nothing is ranked and nothing is refused.
            </p>
            <ul class="tiles mt-3 grid-cols-2 @4xl:grid-cols-4">
                <li class="tile">
                    <p class="k">Finale</p>
                    <p v-if="finaleLine !== null" class="v" data-field="finale-outcome">{{ finaleLine }}</p>
                    <p v-else class="v na" data-field="finale-outcome">
                        N/A. This run's scenario has no finale row in the catalogue.
                    </p>
                </li>
                <li class="tile">
                    <p class="k">Turn</p>
                    <!-- DOMAIN OVERRIDE (DM-1): a completed run is past the 72-turn grid, so the
                         tile prints the stored turn alone, the way the HFW prints "Turn 75", and
                         not the finale-phase phrase the grid's denominator would force. U4: a
                         completed run with no recorded turn keeps the absence phrase rather than
                         printing a count of 0. -->
                    <p v-if="props.run.status === 'Completed' && props.header.turn > 0" class="v font-mono tabular-nums">{{ props.header.turn }}</p>
                    <p v-else class="v font-mono tabular-nums">{{ turnPhrase }}</p>
                    <p
                        v-if="turnDisagreement !== null"
                        class="mt-1 text-xs text-ink-muted"
                        data-field="turn-discrepancy"
                    >{{ turnDisagreement }}</p>
                </li>
                <li class="tile">
                    <p class="k">Races</p>
                    <div class="v font-mono tabular-nums">
                        <template v-if="raceCount !== null">{{ raceCount }}</template>
                        <AbsenceValue v-else compact reason="No race entry is recorded for this run." />
                    </div>
                </li>
                <li class="tile">
                    <p class="k">Skill points</p>
                    <div class="v font-mono tabular-nums">
                        <template v-if="props.header.skill_points !== null">{{ props.header.skill_points.toLocaleString('en-US') }}</template>
                        <AbsenceValue v-else compact reason="No turn entry for this run records Skill Points." />
                    </div>
                </li>
            </ul>
        </Section>

        <!-- The HFW's two-column body. Left: the run's stats, its scenario reading and the scenario's
             own panels. Right: the advisor, then the doors a career leads into.

             `g-side` is the HFW's own track pair (`cockpit-*.html` `.g-side`, 2.1fr / 1fr), and it
             owns the crossing at the app's 585 container rather than Tailwind's 56rem. The page this
             replaced hand-rolled `@4xl:grid-cols-[2fr_1fr]`, which is a different ratio AND a
             crossing that fires a band later than every other career screen's. `md:items-start` stays:
             the HFW's left column is taller than the right, and `stretch` would grow the advisor card
             to a height its content does not fill. -->
        <!-- HFW-OVERRIDE (copy: info banner restated in product language). `cockpit-unity-cup.html`
             prints a `.info` banner above the shell-density content, but its copy names a
             research-document path (`docs/design-research/cockpit-wireframes-2026-10-21/
             05-unity-cup-hfw-v2.html`). A repository path is a wireframe artifact, not shippable UI
             copy, so the banner keeps the shape and the reason in product terms. -->
        <div class="info mt-4" role="note">
            <span aria-hidden="true">i</span>
            <span>
                Open Scenario detail for the full {{ props.run.scenario_label }} boards.
            </span>
        </div>

        <div class="mt-3.5 grid gap-3.5 g-side items-start">
            <div class="grid min-w-0 content-start gap-3.5">
                <CareerStatePanel
                    :stats="props.state.stats"
                    :meta="props.state.meta"
                    :starting-stats="props.state.starting_stats"
                    :growth-rate="props.identity.growth_rate"
                    :fan-ladder="props.identity.fan_ladder"
                    :mood-effect="props.moodEffect"
                    :mood-effect-table="props.moodEffectTable"
                    :denominator-label="denominatorLabel"
                    :title="isActive ? 'Stats and state' : 'Final stats'"
                >
                    <!-- HFW-OVERRIDE (structure: cap composition as a footer note). No cockpit HFW
                         draws a cap card; the caps qualify the stat bars directly above, so they read
                         beside them rather than in a card of their own (`C6b.8`, KI-144). The card it
                         replaces has been deleted from the retired tools disclosure. -->
                    <p class="mt-3 border-t border-rule-soft pt-3 text-xs text-ink-muted" data-region="cap-composition">
                        <span class="font-semibold">Caps</span>
                        <span v-for="(cap, stat) in props.capComposition.caps" :key="stat" class="ml-2">
                            {{ stat }}
                            <span class="font-mono tabular-nums text-ink-strong">{{ cap.toLocaleString('en-US') }}</span>
                        </span>
                        <span class="ml-2">· <span class="font-semibold">Blue sparks</span> {{ capSparkText }}</span>
                    </p>
                    <p class="mt-1 text-xs text-ink-muted">{{ props.capComposition.note }}</p>
                </CareerStatePanel>

                <!-- Our Grand Concert's reading: five types, shared out of the turn-entry screen, and
                     the loop a Trainer plans the run against. Both draw from `performance_input`,
                     which is the matrix's own flag, so no scenario name reaches this page (G-33).
                     The observations ride a deferred prop (UI/UX Phase 5 §5.3): the region's home is
                     decided by the cheap un-deferred flag, so a placeholder only ever appears where a
                     real card can land. -->
                <template v-if="props.performance_input">
                    <Deferred data="performance">
                        <template #fallback>
                            <section aria-labelledby="career-performance-heading" class="card">
                                <h2 id="career-performance-heading" class="text-lg font-semibold text-ink-strong">Performance</h2>
                                <p role="status" class="mt-2 text-sm text-ink-muted">Loading performance readings.</p>
                            </section>
                        </template>

                        <template #rescue="{ reloading }">
                            <section aria-labelledby="career-performance-heading" class="card">
                                <h2 id="career-performance-heading" class="text-lg font-semibold text-ink-strong">Performance</h2>
                                <p role="alert" class="mt-2 text-sm text-risk">
                                    The performance readings could not be loaded. The rest of this page is
                                    unaffected.
                                </p>
                                <BaseButton
                                    class="mt-2"
                                    variant="secondary"
                                    size="sm"
                                    :loading="reloading"
                                    label="Retry"
                                    @click="reloadPerformance"
                                />
                            </section>
                        </template>

                        <template v-if="props.performance?.enabled">
                            <section aria-labelledby="career-performance-heading" class="card">
                                <h2 ref="performanceHeading" tabindex="-1" id="career-performance-heading" class="text-lg font-semibold text-ink-strong">Performance</h2>
                                <p class="sub">
                                    Five types, earned from training. No starting value, per-turn amount or Lesson
                                    cost is published, so no total is shown.
                                </p>
                                <ul class="tiles grid-cols-2 @3xl:grid-cols-3">
                                    <li v-for="row in performanceRows" :key="row.type" class="tile">
                                        <p class="k">{{ row.type }}</p>
                                        <p v-if="row.latest !== null" class="v font-mono tabular-nums">
                                            {{ signed(row.latest.delta) }}
                                            <span class="text-xs font-normal text-ink-muted">at turn {{ row.latest.turn }}</span>
                                        </p>
                                        <p v-else class="v na">Not recorded</p>
                                    </li>
                                </ul>
                                <p class="note mt-2">
                                    <span class="g" aria-hidden="true">○</span>
                                    <span>
                                        The Performance field lives on the turn-entry screen, not in the cockpit. This
                                        panel is a read, and a type no turn has recorded prints Not recorded rather than a
                                        zero.
                                    </span>
                                </p>
                            </section>
                        </template>
                    </Deferred>

                    <section aria-labelledby="career-concert-loop-heading" class="card">
                        <h2 id="career-concert-loop-heading" class="text-lg font-semibold text-ink-strong">The concert loop</h2>
                        <dl class="mt-2 grid grid-cols-1 gap-x-4 gap-y-1 text-sm @3xl:grid-cols-3">
                            <template v-for="row in concertLoop" :key="row.term">
                                <dt class="font-semibold text-ink-strong">{{ row.term }}</dt>
                                <dd class="text-ink @3xl:col-span-2">{{ row.detail }}</dd>
                            </template>
                        </dl>
                    </section>
                </template>

                <section class="card" aria-labelledby="career-scenario-heading">
                    <h2 id="career-scenario-heading" class="text-lg font-semibold text-ink-strong">Scenario</h2>
                    <!-- The finale countdown, in the scenario card rather than below the fold (HFW
                         annotation 2). A reached finale prints its record; an unreached one prints the
                         advisor's own proximity when it has one, and says so when nothing dates it.
                         No control lives here: the Unity Cup region pins that. -->
                    <!-- The card's surface is the HFW's: two pills and a label/value table. Every row
                         is a reading this page already carries, and none is invented for a scenario
                         that does not have it, so a scenario without the team system draws the finale
                         row alone and the boards below carry the rest. -->
                    <div class="mb-2 flex flex-wrap gap-x-2 gap-y-1">
                        <span class="pill pill-accent">{{ props.run.scenario_label }}</span>
                        <span class="pill pill-outline">Guide held</span>
                    </div>

                    <table class="t">
                        <tbody>
                            <tr data-region="scenario-finale">
                                <td>Finale</td>
                                <td>
                                    <template v-if="finaleLine !== null">
                                        <b v-if="finaleTurnsAway !== null">
                                            {{ finaleTurnsAway }} {{ finaleTurnsAway === 1 ? 'turn' : 'turns' }} away
                                        </b>
                                        <span v-else>{{ finaleLine }}</span>
                                    </template>
                                    <span v-else class="text-ink-muted">
                                        N/A. This run's scenario has no finale row in the catalogue.
                                    </span>
                                </td>
                            </tr>
                            <tr v-if="composesTeamPanel">
                                <td>Team</td>
                                <td>{{ teamLine }}</td>
                            </tr>
                            <tr v-if="composesTeamPanel">
                                <td>League</td>
                                <td class="font-mono tabular-nums">{{ teamLeague }}</td>
                            </tr>
                            <tr v-if="composesTeamPanel">
                                <td>Bursts</td>
                                <td class="font-mono tabular-nums" title="N/A means the count was not recorded. The combined band assumes Extreme Bursts count toward rewards.">{{ teamBursts }}</td>
                            </tr>
                            <tr v-if="composesTeamPanel && teamBurstCountdown !== null">
                                <td>Spirit Burst Countdown</td>
                                <!-- A warning is carried by the caution ink token, never a raw palette
                                     class: `DesignTokensTest` sweeps both source trees for
                                     `amber|red|blue|…-<n>` because a hardcoded palette value cannot
                                     follow the theme, which forks by flipping custom properties only
                                     (D-101). `status-caution-ink` is the sanctioned text half of the
                                     caution pair and its contrast is a G-18 contract row. -->
                                <td class="text-status-caution-ink font-mono">{{ teamBurstCountdown }}</td>
                            </tr>
                            <tr v-if="composesTeamPanel">
                                <td>Team rank</td>
                                <td><span class="pill pill-neutral">{{ teamRank }}</span></td>
                            </tr>
                            <tr v-if="composesTeamPanel">
                                <td>Team stat grades</td>
                                <td class="font-mono tabular-nums">{{ teamStatGrades }}</td>
                            </tr>
                            <tr v-if="composesTeamPanel">
                                <td>Unity Trainings</td>
                                <td class="font-mono tabular-nums">{{ teamUnityTrainings }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- The scenario's own boards moved to their own page (`v3.0.0`): the `Scenario
                         detail` door in "Where to go" leads there, so the panels stay reachable while
                         this screen stays the wireframe's density. The shell switches on the matrix's
                         own flags and widget keys and knows no scenario name (G-33). -->

                    <!-- HFW OVERRIDE (copy, not visual). Both `cockpit-trackblazer.html` and
                         `cockpit-grand-concert.html` print a `.mockbar` stating that their support data is
                         illustrative. A wireframe artifact is not shippable, so the warning ships as a
                         `.note` instead of the bar.

                         The note itself comes from the scenario's own config entry. It used to be two
                         paragraphs behind `props.run.scenario === '...'` tests, and the concert one
                         compared against `grand_concert` while the config key is `our_grand_concert`, so
                         that caveat was dead code: the concert cockpit printed nothing. Reading the entry
                         fixes the typo and removes the last scenario name from this page (G-33), so a
                         fifth scenario declares its own note without a template change. -->
                    <p
                        v-if="props.run.support_data_note !== null"
                        class="note mt-3 text-xs text-ink-muted"
                        data-field="support-data-note"
                    >
                        <b>{{ props.run.support_data_note.lead }}</b>
                        {{ props.run.support_data_note.body }}
                    </p>
                </section>

                <!-- R6-53: `training_runs.notes` is written from three screens and had no reader. A
                     native disclosure keeps the Cockpit's density: the summary is the collapsed state,
                     and the full note is one press away. The text is rendered with `pre-wrap` because a
                     note is a paragraph, and no line clamp is applied inside the open panel: clamping
                     the expanded state would hide the text the disclosure exists to reveal. -->
                <details v-if="props.run.notes" data-region="run-notes">
                    <summary class="min-h-11 cursor-pointer text-sm font-semibold text-ink-strong">Notes</summary>
                    <p class="mt-2 whitespace-pre-wrap text-sm text-ink">{{ props.run.notes }}</p>
                </details>
                <p v-else class="text-sm text-ink-muted">No notes recorded.</p>
            </div>

            <div class="grid min-w-0 content-start gap-3.5">
                <!-- Ruling 1: the advisor region is absent on a completed run, not empty. Gating the
                     wrapper rather than the rail is what makes the DOM agree with the page. -->
                <div v-if="isActive" data-region="advisor">
                    <AdvisorRail
                        :decision="props.advisor.decision"
                        :race-url="raceDoor"
                        :timeline-url="props.run.timeline_url"
                        :current-turn="props.header.turn === 0 ? null : props.header.turn"
                        :scenario-label="props.run.scenario_label"
                        :run-url="props.run.run_url"
                        :career-revision="props.advisor_revision"
                    />
                </div>

                <!-- HFW parity: every variant's right column ends with its doors, and Unity Cup's own
                     keybox names the section. Every href is a prop or an action-grid entry, so no
                     destination is spelled here and none can drift from the route table. -->
                <section aria-labelledby="career-where-to-go-heading" class="card">
                    <h2 id="career-where-to-go-heading" class="text-lg font-semibold text-ink-strong">Where to go</h2>
                    <ul class="career-links mt-2 grid gap-2">
                        <li v-for="link in whereToGo" :key="link.href">
                            <LinkButton :href="link.href" variant="secondary" size="sm">{{ link.label }}</LinkButton>
                        </li>
                        <!-- HFW-OVERRIDE (structure: one extra door). `cockpit-unity-cup.html`'s
                             "Where to go" card lists six doors and no run-settings one, because the
                             HFW has no write surfaces at all. `C6b.1` (KI-144) gives the run-identity
                             writes a page of their own so the `Career tools` disclosure can retire;
                             that page needs a door, and this card is the page's own set of doors. The
                             row disappears with the disclosure when `C6b.11` lands the retirement. -->
                        <li>
                            <LinkButton :href="props.run.settings_url" variant="secondary" size="sm">Run settings</LinkButton>
                        </li>
                        <!-- The team write's door (`v3.0.0`). Hidden where the scenario records no
                             team, which is why the card reads the URL rather than a scenario name. -->
                        <li>
                            <LinkButton :href="props.scenario_detail_url" variant="secondary" size="sm">Scenario detail</LinkButton>
                        </li>
                        <li v-if="props.team_url !== null">
                            <LinkButton :href="props.team_url" variant="secondary" size="sm">Team setup</LinkButton>
                        </li>
                    </ul>
                </section>
            </div>
        </div>

        <!-- KI-147: the race strip is back on the Cockpit. `3d8c5ee2` (C6b.5) removed this section with
             the `Career tools` retirement, and the 2026-11-10 re-measure found the strip rendered
             nowhere on this screen while the payload carried it (career-race-strip.spec.ts green
             1/6). The wrapper is the pre-C6b.5 shape verbatim minus the delete disclosure and the
             Career Result door, which C6b.3 had already given homes of their own (the footer's
             `Delete this run` door and "Where to go"), so nothing here duplicates them. -->
        <section
            class="card mt-3.5"
            aria-labelledby="career-timeline-heading"
        >
            <h2 v-if="isActive" id="career-timeline-heading" class="text-lg font-semibold text-ink-strong">
                Races in this run
            </h2>

            <!-- Once the career has ended the race list is history, not a decision, so it collapses
                 below the fold. The heading id moves onto the `summary` so the section keeps the one
                 accessible name it has while open. -->
            <details v-else data-region="races-in-this-run" class="mt-1">
                <summary
                    id="career-timeline-heading"
                    class="flex min-h-11 cursor-pointer items-center text-lg font-semibold text-ink-strong"
                >
                    Races in this run
                </summary>
                <RunRaceStrip class="mt-2" :strip="props.raceStrip as never" />
            </details>

            <RunRaceStrip v-if="isActive" :strip="props.raceStrip as never" />

            <p class="mt-3 text-xs text-ink-muted">
                This region carries the run's own races. Every logged turn, race and event, in order,
                is on the Career Timeline.
            </p>

            <a
                :href="props.run.timeline_url"
                class="mt-2 inline-flex min-h-11 items-center text-xs font-medium text-ink-strong underline"
            >
                Career Timeline
            </a>
        </section>

        <!-- HFW-OVERRIDE (structure: one footer door). No cockpit HFW draws a delete affordance: the
             HFW has no write surfaces at all. `C6b.3` gives the destructive write a door of its own
             so the `Career tools` disclosure can retire, and a destructive action belongs at the foot
             of the page rather than beside the doors a Trainer follows every turn. -->
        <div class="mt-4 flex justify-end">
            <a
                :href="props.run.confirm_delete_url"
                class="inline-flex min-h-11 items-center text-xs text-ink-muted underline"
            >
                Delete this run
            </a>
        </div>

        <!-- The action grid retired with v3.0.0: the stepper is its home, and the two entries the
             stepper has no tab for (Rest, Recreation) record through the Training screen, which the
             stepper reaches. The `Race decision` door survives in "Where to go" and still reads
             `props.actions`. -->

        <!-- Trackblazer's Pro Shop is reachable from the Cockpit's action area (plan §9
             E4, design-2.0 §28 "The Shop should be quickly accessible from the Career
             Cockpit"). The button is rendered only when the matrix composes a shop, so
             other scenarios see no Shop affordance. WCAG 2.4.11: focus moves to the
             Shop heading after the visit, and the body has `scroll-margin-top` so the
             sticky mobile nav does not cover the focused control. -->
        <button
            v-if="hasShop"
            type="button"
            class="mt-2 inline-flex min-h-11 items-center justify-center rounded-full border-2 border-rule px-4 font-semibold text-ink-strong"
            @click="jumpToShop"
        >
            Shop
        </button>

        <!-- The team write moved to its own page (`v3.0.0`): `Team setup` in "Where to go" leads
             there, so the write keeps a door while this screen loses the disclosure. -->




        </div>
    </CareerLayout>
</template>
