<script setup lang="ts">
import AppLayout from '../../layouts/AppLayout.vue';
import { BaseButton, BaseCheckbox, BaseInput, BaseRadio, BaseSelect } from '../../components/Form';
import { buttonClasses } from '../../components/Form/buttonStyles';
import PageHeader from '../../components/ui/PageHeader.vue';
import Note from '../../components/ui/Note.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { confirmedAppearance } from '../../composables/useAppearance';
import { readAppearance } from '../../composables/appearanceState';
import { buildPreferencePayload, buildResetPayload, committedReceipt, layoutResetDraft, type PreferenceDraft } from './preferencePayload';
import { DASHBOARD_SECTIONS, normalizeHiddenCards, toStoredHiddenIds } from './dashboardVisibility';
import { computed, inject, nextTick, onUnmounted, onMounted, ref } from 'vue';
import { useLayout } from '../../composables/useLayout';

/*
 * The Preferences screen, ported from the wireframe
 * (`docs/design-research/frontend-v2-wireframes/preferences.html`): one page head carrying one save
 * verb, then — since SCR-SYS-002 (approved 2026-12-07) — one flat sequence of seven semantic cards
 * whose responsive bento composition is carried entirely by CSS spans. The wireframe's two
 * domain-column stacks are gone; the card contents and their order are the approved amendment's.
 *
 * The wireframe is the authority on shape, and the app is the authority on state. Where the two
 * disagree, the difference is recorded here and at the point it is made, rather than papered over:
 *
 *   - The appearance contract has four normal choices. A retained EVA-01 selection is
 *     displayed only for a Trainer already using it, so it can be deliberately replaced.
 *   - The wireframe's Language select offers Japanese. This build's corpus is Global-labelled only
 *     and the writer refuses a second language, so the control carries the one option that exists
 *     and says why in its own hint.
 *   - The wireframe's Dashboard table is a picture of four "Yes" pills. This build stores which
 *     dashboard regions are hidden, so the table keeps the wireframe's shape and its "Shown" column
 *     carries the live control.
 *   - The wireframe's Target defaults grid ends with a "Distance" select. This build's sixth cell
 *     is the default scenario, which is the preference that key actually stores.
 *
 * The wireframe's `.keybox` (the annotation key) is a document artifact and is not rendered, like
 * the `.proto` chip and the dashboard's table of contents in the other files of the set.
 */


/**
 * Live telemetry delivery state fetched from /api/v1/telemetry/status.
 * Null until the first fetch completes; never contains secret keys.
 */
const telemetryStatus = ref<{
    scheduler: boolean;
    heartbeat: {
        at: string | null;
        database: boolean | null;
        exported: boolean | null;
        error: string | null;
    } | null;
    langfuse: { enabled: boolean; configured: boolean; delivery: { exported: boolean | null; error: string | null; at: string | null } | null };
    latitude: { enabled: boolean; configured: boolean; delivery: string };
} | null>(null);

const isFetchingTelemetry = ref(false);
let telemetryInterval: ReturnType<typeof setInterval> | null = null;

const TELEMETRY_POLL_MS = 30_000;
const HEARTBEAT_STALE_MINUTES = 10;

async function fetchTelemetryStatus(): Promise<void> {
    isFetchingTelemetry.value = true;
    try {
        const res = await fetch('/api/v1/telemetry/status', {
            headers: { Accept: 'application/json' },
        });
        if (res.ok) {
            telemetryStatus.value = await res.json();
        }
    } catch {
        // Telemetry status is informational; a failed fetch must not block the page.
    } finally {
        isFetchingTelemetry.value = false;
    }
}

function startTelemetryPolling(): void {
    stopTelemetryPolling();
    telemetryInterval = setInterval(() => {
        void fetchTelemetryStatus();
    }, TELEMETRY_POLL_MS);
}

function stopTelemetryPolling(): void {
    if (telemetryInterval !== null) {
        clearInterval(telemetryInterval);
        telemetryInterval = null;
    }
}

function isHeartbeatFresh(): boolean {
    if (!telemetryStatus.value?.heartbeat?.at) {
        return false;
    }
    const at = new Date(telemetryStatus.value.heartbeat.at).getTime();
    const now = Date.now();
    return (now - at) < HEARTBEAT_STALE_MINUTES * 60 * 1000;
}

/**
 * Derives a human-readable telemetry delivery state from actual backend evidence,
 * not credential presence alone.
 */
function integrationStatus(integration: 'langfuse' | 'latitude'): string {
    const status = telemetryStatus.value;
    const int = integration === 'langfuse' ? status?.langfuse : status?.latitude;

    if (!int?.enabled) {
        return 'Disabled';
    }
    if (!int.configured) {
        return 'Configured, keys missing';
    }

    if (integration === 'langfuse') {
        const hb = status?.heartbeat;
        if (!hb) {
            return 'Export attempted, no result';
        }
        if (!hb.exported) {
            return 'Export failed';
        }
        if (!isHeartbeatFresh()) {
            return 'Heartbeat delayed';
        }
        return 'Connected';
    }

    return 'Connected';
}

function schedulerStatusText(): string {
    return telemetryStatus.value?.scheduler ? 'Active' : 'Inactive';
}

function heartbeatAgeText(): string {
    if (!telemetryStatus.value?.heartbeat?.at) {
        return 'No heartbeat recorded';
    }
    const at = new Date(telemetryStatus.value.heartbeat.at).getTime();
    const now = Date.now();
    const minutes = Math.floor((now - at) / 60000);
    if (minutes < 1) {
        return 'Just now';
    }
    if (minutes < 60) {
        return `${minutes} min ago`;
    }
    return `${Math.floor(minutes / 60)} h ago`;
}

function langfuseStatusColor(): string {
    const s = integrationStatus('langfuse');
    if (s === 'Connected') {
        return 'bg-success';
    }
    if (s === 'Disabled') {
        return 'bg-ink-muted';
    }
    if (s.includes('failed') || s.includes('Failure')) {
        return 'bg-risk';
    }
    return 'bg-warning';
}

function latitudeStatusColor(): string {
    const s = integrationStatus('latitude');
    if (s === 'Connected') {
        return 'bg-success';
    }
    if (s === 'Disabled') {
        return 'bg-ink-muted';
    }
    return 'bg-warning';
}

function schedulerStatusColor(): string {
    return telemetryStatus.value?.scheduler ? 'bg-success' : 'bg-ink-muted';
}

function heartbeatStatusText(): string {
    if (!telemetryStatus.value?.heartbeat) {
        return 'Missing';
    }
    const hb = telemetryStatus.value.heartbeat;
    if (!hb.exported) {
        return hb.error ? 'Export failed' : 'Not exported';
    }
    if (!isHeartbeatFresh()) {
        return 'Delayed';
    }
    return 'Current';
}

const props = defineProps<{
    theme: 'light' | 'dark' | 'eva01' | 'dreamers-dawn' | null;
    failureEstimate: 'on' | 'off';
    settings: {
        default_scenario: string | null;
        recommendation_aggressiveness: string | null;
        /** The matrix's five stat names, each with its stored default or null. */
        stat_target_defaults: Record<string, number | null>;
        language: string | null;
        dashboard_layout: string | null;
        dashboard_hidden_cards: string[] | null;
        /** OD-CAS P1: the character accent leaf (allowlisted id or null = no character). */
        character_accent: string | null;
    };
    scenarioOptions: { value: string; label: string }[];
    statOrder: string[];
    hardCap: number;
    exportUrl: string;
    backupUrl: string;
    /** The `dashboard.wide_bento_enabled` flag (DL.14): when false, Wide Bento stays disabled. */
    wideBentoEnabled: boolean;
    /** OD-CAS P2: the current private revision token, or null in pre-cutover legacy mode. */
    preferencesRevision: string | null;
    characterAccentOptions: { value: string; label: string; hint: string }[];
    updateUrl: string;
}>();

// The committed layout mode drives the responsive composition; the draft selection changes the
// preview note only, so an unsaved choice never reflows the page underneath the Trainer.
const { mode: layoutMode } = useLayout();

const form = useForm({
    theme: props.theme ?? '',
    failure_estimate: props.failureEstimate,
    settings: {
        default_scenario: props.settings.default_scenario ?? '',
        recommendation_aggressiveness: props.settings.recommendation_aggressiveness ?? '',
        // An unset stat is an empty field, never a pre-filled zero: a zero is a number the
        // Trainer did not enter, and the blob stores only what was actually set.
        stat_target_defaults: Object.fromEntries(
            props.statOrder.map((stat) => [stat, props.settings.stat_target_defaults?.[stat] ?? '']),
        ),
        language: props.settings.language ?? 'en',
        // The form seeds from whatever the read map normalised: canonical values pass through, and
        // an unset row falls back to `standard`, the default the radios now carry.
        dashboard_layout: props.settings.dashboard_layout ?? 'standard',
        dashboard_hidden_cards: normalizeHiddenCards(props.settings.dashboard_hidden_cards),
        // OD-CAS P1: the character accent leaf. Absent/null = no character (the empty option).
        // Typed `string | null` so the None option can submit an explicit null (P5 reset).
        character_accent: (props.settings.character_accent ?? '') as string | null,
    },
});

/*
 * OD-CAS P5: the character accent selector. One globally selected accent from the backend
 * allowlist (Preference::CHARACTER_ACCENTS), or None for no character. The value is a stable
 * character id, never a hex; the palette itself lives in the CSS registry (app.css P4).
 */
/*
 * The swatch colour is read from the cascade, never hardcoded: the accent registry in app.css is the
 * one authority for those four roles, so a palette edit never has to be mirrored here. It reads the
 * LIGHT base deliberately, not the currently applied theme: the tile sits in a card that keeps a
 * stable surface across themes, and a swatch that changed meaning with the theme would make two
 * characters look identical on one base and distinct on the other. The swatch is decorative and
 * carries no state - the label and the checked rule do that (UX-R02). A value the registry does not
 * define resolves to nothing and renders no swatch.
 */
const swatchMap = ref<Record<string, string>>({});

function accentSwatch(id: string): string | undefined {
    return swatchMap.value[id];
}

/*
 * The accent registry keys its overrides on the <html> element, so a child probe cannot inherit
 * them. The map is therefore resolved once, before first paint, by reading each accepted value off
 * the real registry and restoring the root immediately in a finally block. Nothing is cached,
 * stored or applied: it is a read of the same authority the app itself uses, so a palette edit
 * never has to be mirrored here (UX-R02).
 */
function resolveAccentSwatches(ids: string[]): void {
    if (typeof document === 'undefined') return;
    const root = document.documentElement;
    const savedTheme = root.getAttribute('data-theme');
    const savedAccent = root.getAttribute('data-character-accent');
    const map: Record<string, string> = {};

    try {
        root.setAttribute('data-theme', 'light');
        for (const id of ids) {
            root.setAttribute('data-character-accent', id);
            const resolved = getComputedStyle(root).getPropertyValue('--color-brand-accent').trim();
            if (resolved !== '') map[id] = resolved;
        }
    } finally {
        if (savedTheme === null) root.removeAttribute('data-theme');
        else root.setAttribute('data-theme', savedTheme);
        if (savedAccent === null) root.removeAttribute('data-character-accent');
        else root.setAttribute('data-character-accent', savedAccent);
        swatchMap.value = map;
    }
}

const CHARACTER_ACCENT_OPTIONS = computed(() => [
    { value: '', label: 'No accent', hint: 'Keep the base appearance.' },
    ...props.characterAccentOptions,
]);

onMounted(() => resolveAccentSwatches(props.characterAccentOptions.map((o) => o.value)));

/*
 * preferences.html:78-98. Each width states its own number, because "Compact / Standard / Wide"
 * means nothing without 768 / 1152 / 1536 (annotation 2).
 */
const LAYOUT_OPTIONS: ReadonlyArray<{ value: string; label: string; hint: string; schematic: 'compact' | 'standard' | 'wide' }> = [
    {
        value: 'standard',
        label: 'Standard',
        hint: 'Grouped cards at the default width (1152px).',
        schematic: 'standard',
    },
    {
        value: 'wide',
        label: 'Wide',
        hint: 'More room for tables and grids (1536px).',
        schematic: 'wide',
    },
    {
        value: 'compact',
        label: 'Compact',
        hint: 'Focused composition. A single reading column, best for forms and long copy.',
        schematic: 'compact',
    },
];

/*
 * preferences.html:137-159. A choice of options, not a two-way switch: the empty value is the
 * absence of a stored row, so "Follow the system" removes the explicit theme preference.
 * The legacy EVA-01 option is shown only when it is already stored.
 */
const THEME_OPTIONS = computed(() => [
    { value: '', label: 'Follow the system', hint: 'Follow your operating system colour preference.' },
    { value: 'light', label: 'Azure Daybreak', hint: 'A bright daytime appearance.' },
    { value: 'dark', label: 'Midnight Circuit', hint: 'A dark nighttime appearance.' },
    { value: 'dreamers-dawn', label: "Dreamer's Dawn", hint: 'A standalone plum, lavender and rose appearance.' },
    ...(props.theme === 'eva01' ? [{ value: 'eva01', label: 'EVA-01 (legacy)', hint: 'Your saved legacy appearance. Choose another theme to move on.' }] : []),
]);

/*
 * The default scenario is one of the scenarios the matrix composes, named by the matrix's own
 * labels (D-240): the writer refuses a key the config does not carry, so the control cannot offer
 * a scenario that does not exist. "Not set" is the empty state — the card's own subtitle says an
 * empty default leaves the step blank.
 */
const SCENARIO_OPTIONS = computed<{ value: string; label: string }[]>(() => [
    { value: '', label: 'Not set' },
    ...props.scenarioOptions,
]);

/*
 * The dashboard regions a Trainer can switch off, in the wireframe's reading order
 * (preferences.html:180-183). D18: the one mapping is shared with Dashboard
 * (`dashboardVisibility.ts`), so one visible section maps to one canonical visibility key. A legacy
 * `roster` id stored by an older build normalises to `data_status` on read, and only accepted
 * canonical keys are ever written back.
 */
const DASHBOARD_CARDS = DASHBOARD_SECTIONS;

const hiddenCards = normalizeHiddenCards(props.settings.dashboard_hidden_cards);

/*
 * The stored value is `dashboard_hidden_cards` (the regions to hide), so the controls invert it:
 * checked = shown. The hidden list is recomputed from `shownCards` on submit, so the store never
 * receives "show" semantics it does not authorise.
 */
const shownCards = ref<string[]>(
    DASHBOARD_CARDS.filter((card) => !hiddenCards.includes(card.id)).map((card) => card.id),
);

function isCardShown(cardId: string): boolean {
    return shownCards.value.includes(cardId);
}

function toggleCard(cardId: string, checked: boolean): void {
    if (checked) {
        if (!shownCards.value.includes(cardId)) {
            shownCards.value.push(cardId);
        }
    } else {
        shownCards.value = shownCards.value.filter((id) => id !== cardId);
    }
}

/*
 * Reset layout to defaults: a two-click inline confirm, no modal. The first click arms the
 * button and flips its label to `Reset?`; a second click within five seconds restores the
 * standard width and every card and submits. The label reverts on its own, so an abandoned arm
 * leaves no state.
 */
const resetArmed = ref(false);
const resetPending = ref(false);
const resetStatus = ref('');
let resetTimer: ReturnType<typeof setTimeout> | null = null;

function armReset(): void {
    if (resetArmed.value) {
        commitReset();

        return;
    }

    resetArmed.value = true;
    // The arm is a state change the page announces, not only a label the focused button happens to
    // carry: a Trainer who activated it without focus still on the button hears nothing at all
    // (AUD-20261102-003 F-06).
    resetStatus.value = 'Reset armed. Press again within five seconds to confirm.';
    resetTimer = setTimeout(() => {
        resetArmed.value = false;
        resetTimer = null;
        resetStatus.value = 'Reset not confirmed; nothing changed.';
    }, 5000);
}

/*
 * D23: the reset saves the CONFIRMED baseline plus the layout fields only (layout `standard`, all
 * cards shown), never the whole current draft. An unrelated unsaved edit in the form stays local
 * and dirty; the request still carries a fresh request identity, the current revision baseline and
 * the same committedReceipt check as an ordinary save, and success is announced only after that
 * receipt matches.
 */
function commitReset(): void {
    if (resetTimer !== null) {
        clearTimeout(resetTimer);
        resetTimer = null;
    }

    resetArmed.value = false;

    if (form.processing || resetPending.value) {
        return;
    }

    if (typeof window.crypto?.getRandomValues !== 'function') {
        resetStatus.value = 'This browser could not identify the reset request. Reload the page before trying again.';
        return;
    }

    const expected = baselineRevision.value;
    const submitted = layoutResetDraft(baselineDraft.value);
    const submittedSnapshot = JSON.stringify(submitted);
    const requestId = Array.from(window.crypto.getRandomValues(new Uint8Array(16)), (byte) => byte.toString(16).padStart(2, '0')).join('');
    const payload = buildResetPayload(baselineDraft.value);

    if (expected === null && !('theme' in payload)) {
        resetStatus.value = 'Accent-only saving requires preference revisions to be enabled. Your draft is retained.';
        return;
    }

    const headers: Record<string, string> = {
        'Content-Type': 'application/json',
        'X-TrainerDesk-Preferences-Request': requestId,
    };
    if (expected !== null) headers['X-TrainerDesk-Preferences-Baseline'] = expected;

    resetPending.value = true;
    resetStatus.value = 'Resetting layout. Waiting for confirmation.';
    const root = rootAppearance?.value ?? null;

    form.transform(() => payload).put(props.updateUrl, {
        headers,
        preserveScroll: true,
        onSuccess: (page) => {
            const appearance = readAppearance(page.props.app);
            if (!committedReceipt(page.props.flash ?? {}, appearance, requestId, expected, { root, submitted })) {
                resetPending.value = false;
                resetStatus.value = 'Layout reset not confirmed. Your draft is retained. Reload saved preferences before trying again.';
                return;
            }

            baselineDraft.value = JSON.parse(submittedSnapshot);
            baselineRevision.value = appearance?.preferencesRevision ?? null;
            // Adopt the committed layout fields locally; any other unsaved edit stays in the form and
            // remains dirty against the new confirmed snapshot (pristine is the submitted reset, not
            // the current draft).
            form.settings.dashboard_layout = 'standard';
            shownCards.value = DASHBOARD_CARDS.map((card) => card.id);
            pristine.value = submittedSnapshot;
            resetPending.value = false;
            resetStatus.value = 'Layout reset to defaults.';
        },
        onFinish: () => {
            resetPending.value = false;
        },
        onHttpException: () => {
            resetPending.value = false;
            resetStatus.value = 'The server did not confirm the layout reset. Your draft is retained. Reload saved preferences before trying again.';
            return false;
        },
        onCancel: () => {
            resetPending.value = false;
            resetStatus.value = 'The layout reset was interrupted. Reload saved preferences before trying again.';
        },
        onNetworkError: () => {
            resetPending.value = false;
            resetStatus.value = 'The connection ended before the layout reset was confirmed. Your draft is retained. Reload saved preferences before trying again.';
            return false;
        },
    });
}

// OD-CAS P5: warn before leaving with an unsaved draft. Inertia preserves the page on
// navigation, but a full document unload (close, reload, external link) would lose the draft.
const onBeforeUnload = (event: BeforeUnloadEvent): void => {
    if (isDirty.value) {
        event.preventDefault();
        event.returnValue = '';
    }
};

onUnmounted(() => {
    stopTelemetryPolling();
    if (resetTimer !== null) {
        clearTimeout(resetTimer);
    }
    window.removeEventListener('beforeunload', onBeforeUnload);
});

onMounted(() => {
    void fetchTelemetryStatus();
    startTelemetryPolling();
    window.addEventListener('beforeunload', onBeforeUnload);
});

/*
 * The Data card's Backup is a second action, not a field of the preferences form: it writes a
 * server-side snapshot and changes nothing about what the form holds, so it posts on its own.
 */
const backupForm = useForm({});

// Each control carries its own error key, so the lookup is exact: the map-level refusal arrives as
// `settings.stat_target_defaults` and a single stat's bound as `settings.stat_target_defaults.Speed`.
// The bag is read as a record because those dotted keys are what the server keys: Inertia types
// `errors` from the form's own nested shape, which cannot express `settings.stat_target_defaults.<stat>`.
const errorOf = (key: string): string | undefined => form.processing || saveError.value ? undefined : (form.errors as Record<string, string | undefined>)[key];

const controlId = (key: string): string => `field-${key.replace(/\./g, '_')}`;
const errorId = (key: string): string => `error-${key.replace(/\./g, '_')}`;
const describedBy = (key: string): string | undefined => {
    if (errorOf(key) === undefined) return undefined;
    if (key.startsWith('settings.stat_target_defaults.') && key !== 'settings.stat_target_defaults') {
        return `error-${key.replace(/\./g, '_')}`;
    }
    if (key === 'settings.default_scenario') {
        return `${controlId(key)}-error`;
    }
    return `error-block-${key}`;
};

const firstControlId = (key: string): string | null => {
    if (key === 'theme') return 'field-theme_light';
    if (key === 'settings.character_accent') return 'settings_character_accent_none';
    if (key === 'settings.dashboard_layout') return 'field-settings_dashboard_layout_standard';
    if (key === 'settings.dashboard_hidden_cards') return 'dashboard_card_active_career';
    if (key === 'failure_estimate') return controlId(key);
    // The stat-target rows and the default-scenario select answer for themselves: they are excluded
    // from `blockErrorKeys` below, so the `error-block-<key>` fallback has no element to focus and
    // focus would land nowhere. `c2967b36` retired the generic `controlId()` lookup and dropped these
    // two families with it (AUD-20261102-003 F-03).
    if (key.startsWith('settings.stat_target_defaults.')) return controlId(key);
    if (key === 'settings.default_scenario') return controlId(key);

    return null;
};

const blockErrorKeys = computed<string[]>(() =>
    visibleErrors.value.filter((key) => {
        if (key.startsWith('settings.stat_target_defaults.') && key !== 'settings.stat_target_defaults') return false;
        if (key === 'settings.default_scenario' || key === 'settings.character_accent') return false;
        return true;
    }),
);

// The keys that can carry a refusal, in the order they render. Each element exists only while it has
// a message, and `aria-describedby` is set under the same condition, so the reference is never
// dangling. One block below the cards rather than a span inside each label, because an error inside
// a label becomes part of the control's accessible name and a refusal is not the control's identity.
const errorKeys: ReadonlyArray<string> = [
    'settings.dashboard_layout',
    'settings.character_accent',
    ...props.statOrder.map((stat) => `settings.stat_target_defaults.${stat}`),
    'settings.stat_target_defaults',
    'settings.default_scenario',
    'theme',
    'failure_estimate',
    'settings.language',
    'settings.dashboard_hidden_cards',
    'settings.recommendation_aggressiveness',
    'settings',
    'preferences',
];

const visibleErrors = computed<string[]>(() =>
    [...new Set([...errorKeys, ...Object.keys(form.errors)])].filter((key) => errorOf(key) !== undefined),
);

/*
 * The clean/dirty state drives the savebar: the wireframe disables the control while clean and
 * prints "All changes saved" (preferences.html:62-63). Dashboard checkbox state lives in a
 * separate ref, so this comparison covers the complete submitted draft and advances only after
 * the server receipt confirms this dispatch. The
 * snapshot reads the nested proxy through `JSON.stringify`, which walks every leaf, so a write to
 * one stat target is a write the comparison sees.
 */
function draft(): PreferenceDraft {
    const values = form.data();

    return {
        ...values,
        settings: {
            ...values.settings,
            dashboard_hidden_cards: toStoredHiddenIds(DASHBOARD_CARDS.filter((card) => !shownCards.value.includes(card.id)).map((card) => card.id)),
        },
    };
}

const snapshot = (): string => JSON.stringify(draft());
const pristine = ref(snapshot());
const baselineDraft = ref<PreferenceDraft>(JSON.parse(pristine.value));
const rootAppearance = inject(confirmedAppearance, null);
const baselineRevision = ref(props.preferencesRevision);
const isDirty = computed(() => snapshot() !== pristine.value);
const saveError = ref('');
const confirmedSaveId = ref<string>();

/*
 * What is applied on screen, as opposed to what is drafted (PREF-VIS-05).
 *
 * `baselineDraft` is the last server-confirmed state: it is seeded from the page props and advanced
 * only by a save whose receipt validated. Reading it rather than `form` is the difference between
 * "you chose this" and "this is what you are looking at".
 */
const appliedTheme = computed<string>(() => rootAppearance?.value ? rootAppearance.value.theme ?? '' : baselineDraft.value.theme);

const appliedAccentLabel = computed<string | null>(() => {
    const accent = rootAppearance?.value ? rootAppearance.value.requestedCharacterAccent : baselineDraft.value.settings.character_accent;
    if (!accent) return null;
    // The same option list the radios render, so the sentence and the tile agree on a name. An
    // accent the allowlist no longer carries still reports as applied rather than silently
    // claiming there is none.
    return CHARACTER_ACCENT_OPTIONS.value.find((option) => option.value === accent)?.label ?? accent;
});

/*
 * A refusal on a radio group names no single control: the rejected value is not one of the radios,
 * so focusing the group's first one would announce a choice the Trainer never made. The summary
 * entry still links to the group; focus stays on the summary. The stat and scenario keys are the
 * contrast — their refusal is about the control's own value, so focus goes to the control.
 */
const groupRefusalKeys: ReadonlySet<string> = new Set(['settings.character_accent']);

function focusErrors(fieldError = false): void {
    void nextTick(() => {
        if (fieldError) {
            for (const errorKey of visibleErrors.value) {
                if (groupRefusalKeys.has(errorKey)) continue;
                const id = firstControlId(errorKey);
                const control = id === null ? null : document.getElementById(id);
                if (control !== null && !control.matches(':disabled')) {
                    control.focus();
                    return;
                }
            }
        }
        document.getElementById('preferences-errors')?.focus();
    });
}

function submit(): void {
    if (form.processing || !isDirty.value) return;
    saveError.value = '';
    confirmedSaveId.value = undefined;
    if (typeof window.crypto?.getRandomValues !== 'function') {
        saveError.value = 'This browser could not identify the save request. Reload the page before trying again.';
        focusErrors();
        return;
    }

    const submitted = draft();
    const submittedSnapshot = JSON.stringify(submitted);
    const expected = baselineRevision.value;
    const requestId = Array.from(window.crypto.getRandomValues(new Uint8Array(16)), (byte) => byte.toString(16).padStart(2, '0')).join('');
    const payload = buildPreferencePayload(submitted, baselineDraft.value);
    if (expected === null && !('theme' in payload)) {
        saveError.value = 'Accent-only saving requires preference revisions to be enabled. Your draft is retained.';
        focusErrors();
        return;
    }
    const headers: Record<string, string> = {
        'Content-Type': 'application/json',
        'X-TrainerDesk-Preferences-Request': requestId,
    };
    if (expected !== null) headers['X-TrainerDesk-Preferences-Baseline'] = expected;

    form.transform(() => payload).put(props.updateUrl, {
        headers,
        preserveScroll: true,
        onSuccess: (page) => {
            const appearance = readAppearance(page.props.app);
            if (!committedReceipt(page.props.flash ?? {}, appearance, requestId, expected, { root: rootAppearance?.value ?? null, submitted })) {
                saveError.value = 'This save could not be confirmed. Your draft is retained. Reload the saved preferences before trying again.';
                return;
            }

            // If a control changed while the request was in flight, it remains dirty. A later
            // response never adopts those newer, unsent values as the committed baseline.
            baselineDraft.value = JSON.parse(submittedSnapshot);
            baselineRevision.value = appearance?.preferencesRevision ?? null;
            pristine.value = submittedSnapshot;
            confirmedSaveId.value = requestId;
        },
        // Inertia finishes processing after the response callback. Wait for the
        // current error summary and field descriptions to re-enter the DOM.
        onFinish: () => {
            if (saveError.value || visibleErrors.value.length) focusErrors(!saveError.value);
        },
        onHttpException: () => {
            saveError.value = 'The server did not confirm this save. Your draft is retained. Reload the saved preferences before trying again.';
            return false;
        },
        onCancel: () => {
            saveError.value = 'The save was interrupted. Reload saved preferences before trying again.';
        },
        onNetworkError: () => {
            saveError.value = 'The connection ended before this save was confirmed. Your draft is retained. Reload the saved preferences before trying again.';
            return false;
        },
    });
}
function runBackup(): void {
    backupForm.post(props.backupUrl, { preserveScroll: true });
}
</script>

<template>
    <AppLayout :confirmed-save-id="confirmedSaveId" :breadcrumb="[{ label: 'Preferences' }]">
        <Head title="Preferences" />

        <!-- preferences.html:54-67: the page head carries the state line and the one save verb,
             so the screen reads as one form with one commit rather than a per-panel save. -->
        <template #head>
            <PageHeader
                eyebrow="Settings"
                title="Preferences"
                description="Layout, language, theme and the target defaults a new career starts from. Stored in the database, not the browser."
            >
                <template #actions>
                    <span role="status" class="text-xs font-semibold text-ink-muted">
                        {{ form.processing ? 'Saving' : (saveError || visibleErrors.length) ? 'Save unconfirmed' : isDirty ? 'Unsaved changes' : 'All changes saved' }}
                    </span>
                    <BaseButton type="submit" variant="primary" :disabled="form.processing || !isDirty" form="preferences-form">
                        Save changes
                    </BaseButton>
                </template>
            </PageHeader>
        </template>

        <section
            v-if="!form.processing && (saveError || visibleErrors.length)"
            id="preferences-errors"
            class="mb-3.5 rounded-md border border-risk bg-panel p-4 text-risk"
            role="alert"
            tabindex="-1"
            aria-labelledby="preferences-errors-heading"
        >
            <h2 id="preferences-errors-heading" class="font-semibold">Preferences need your attention</h2>
            <p v-if="saveError">{{ saveError }}</p>
            <ul v-if="visibleErrors.length" class="list-disc pl-5">
                <li v-for="key in visibleErrors" :key="key">
                    <a v-if="firstControlId(key)" :href="`#${firstControlId(key)}`" class="underline">{{ errorOf(key) }}</a>
                    <span v-else>{{ errorOf(key) }}</span>
                </li>
            </ul>
        </section>

        <!-- SCR-SYS-002: one flat sequence of seven semantic cards. The wrapper is the size query
             container so the composition measures the real usable width; the form carries the
             committed layout mode and never reflows from an unsaved draft choice. -->
        <div class="prefs-bento-shell">
        <form
            id="preferences-form"
            class="prefs-bento"
            :data-prefs-layout="layoutMode"
            :aria-busy="form.processing"
            @submit.prevent="submit"
        >
            <!-- SCR-SYS-002: one flat sequence; the grid spans, not these comments, carry composition. -->
                <section class="card" data-prefs-section="layout" aria-labelledby="pref-layout-heading">
                    <h2 id="pref-layout-heading">Layout width</h2>
                    <p class="sub">
                        Maximum widths are 768 / 1152 / 1536 px. Pages adapt to smaller windows without changing your choice.
                    </p>

                    <!-- The three options are cards, not bare radios: the wireframe states each
                         width's number, because a Trainer choosing Wide on a laptop needs to know
                         it collapses (annotation 2). -->
                    <div class="flex flex-col gap-2.5" role="radiogroup" aria-labelledby="pref-layout-heading">
                        <BaseRadio
                            v-for="option in LAYOUT_OPTIONS"
                            :key="option.value"
                            v-model="form.settings.dashboard_layout"
                            :id="controlId(`settings.dashboard_layout_${option.value}`)"
                            name="settings[dashboard_layout]"
                            card
                            :label="option.label"
                            :value="option.value"
                            :hint="option.hint"
                            :disabled="option.value === 'wide' && !props.wideBentoEnabled"
                            :schematic="option.schematic"
                            :aria-describedby="describedBy('settings.dashboard_layout')"
                        />
                    </div>

                    <p v-if="!props.wideBentoEnabled" class="mt-1 text-xs text-ink-muted">Wide is held behind DL.14 in this build and is unavailable until that ships.</p>

                </section>

                <section class="card" data-prefs-section="theme" aria-labelledby="pref-theme-heading">
                    <h2 id="pref-theme-heading">Theme</h2>
                    <p class="sub">
                        Applied to every screen. &ldquo;Follow the system&rdquo; stores nothing, so the OS
                        preference decides.
                    </p>

                    <!-- A choice of options, not a two-way switch: the empty value is the absence of
                         a stored row, so "follow the system" writes nothing rather than storing the
                         word `system`. `eva01` is a standalone third palette.

                         The tiles are stacked one per row, full width, as the wireframe draws them:
                         its markup asks for three columns through a `.grid2` class its own CSS never
                         defines, so the rendered wireframe puts one tile on each row — and the
                         narrow column is too small for three side by side to stay readable. -->
                    <div class="flex flex-col gap-2.5" role="radiogroup" aria-labelledby="pref-theme-heading">
                        <BaseRadio
                            v-for="option in THEME_OPTIONS"
                            :key="option.value"
                            :model-value="form.theme"
                            :id="controlId(`theme_${option.value || 'system'}`)"
                            name="theme"
                            card
                            :label="option.label"
                            :value="option.value"
                            :hint="option.hint"
                            @update:model-value="(v: string | number | string[] | null) => (form.theme = String(v ?? ''))"
                        />
                    </div>

                    <Note class="mt-2.5">
                        Changes take effect after Save changes and apply throughout the app.
                    </Note>
                </section>

                <section class="card" data-prefs-section="accents" aria-labelledby="pref-character-accent-heading">
                    <h2 id="pref-character-accent-heading">Character accent</h2>
                    <p class="sub">
                        One character accent applied across every page. No accent keeps the base appearance.
                        Standalone appearances retain your selection without applying it.
                    </p>

                    <!--
                        The tiles show the DRAFT selection; this line states what is APPLIED on screen right
                        now (PREF-VIS-05). The two differ whenever there are unsaved edits, and they differ
                        structurally under a standalone appearance, which carries no accent at all.

                        It reads the committed baseline, never `form`: a draft is not applied until the
                        revision-protected save returns its receipt, so describing draft state here would
                        tell a Trainer their new choice was already live while the page still rendered the
                        old one. `baselineDraft` is advanced only on a confirmed save.
                    -->
                    <p class="my-2 text-xs text-ink-muted" data-accent-state>
                        <template v-if="appliedTheme === 'eva01' || appliedTheme === 'dreamers-dawn'">
                            No accent is applied with this standalone theme.
                            <span v-if="appliedAccentLabel">Saved for ordinary themes: {{ appliedAccentLabel }}.</span>
                            <span v-else>No accent is saved.</span>
                        </template>
                        <template v-else-if="appliedAccentLabel">
                            Applied now: {{ appliedAccentLabel }}. Selecting another below changes it after you save.
                        </template>
                        <template v-else>
                            No accent is applied: the base appearance shows through. Selecting one below applies it after you save.
                        </template>
                    </p>

                    <div class="flex flex-col gap-2.5" role="radiogroup" aria-labelledby="pref-character-accent-heading">
                        <BaseRadio
                            v-for="option in CHARACTER_ACCENT_OPTIONS"
                            :key="option.value"
                            v-model="form.settings.character_accent"
                            :id="`settings_character_accent_${option.value || 'none'}`"
                            name="settings[character_accent]"
                            :aria-describedby="errorOf('settings.character_accent') ? 'error-character-accent' : undefined"
                            card
                            :label="option.label"
                            :value="option.value"
                            :hint="option.hint"
                            :swatch="option.value ? accentSwatch(option.value) : undefined"
                        />
                    </div>

                    <p v-if="errorOf('settings.character_accent')" id="error-character-accent" class="mt-2 text-risk">
                        {{ errorOf('settings.character_accent') }}
                    </p>

                    <!-- OD-CAS P5: EVA-01 and Dreamer's Dawn are standalone bases that carry no
                         accent. The selection is retained (not cleared) and returns when the theme
                         leaves the standalone base, so the Trainer does not have to re-pick it.

                         This one reads the DRAFT theme on purpose, and is the only accent copy that
                         does: it is a statement about what this unsaved choice would do, not about
                         what is applied, which is the line above. -->
                    <p v-if="isDirty && (form.theme === 'eva01' || form.theme === 'dreamers-dawn')" class="mt-2.5 text-xs text-ink-muted">
                        Saving this theme turns character accents off. Your selection is kept, not
                        cleared, and comes back when you save Azure Daybreak, Midnight Circuit or
                        Follow the system.
                    </p>
                </section>

                <section class="card" data-prefs-section="dashboard" aria-labelledby="pref-dashboard-heading">
                    <h2 id="pref-dashboard-heading">Dashboard</h2>

                    <!-- The stored value is `dashboard_hidden_cards` (the regions to hide), so the
                         toggles invert it: checked = shown. The submit handler recomputes the hidden
                         list from the shown set. -->
                    <table class="w-full border-collapse text-[12.5px]">
                        <thead>
                            <tr>
                                <th class="border-b border-rule-soft px-2 pb-1.5 text-left text-[10px] font-extrabold uppercase tracking-[0.06em] text-ink-muted">Card</th>
                                <th class="border-b border-rule-soft px-2 pb-1.5 text-right text-[10px] font-extrabold uppercase tracking-[0.06em] text-ink-muted">Shown</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="card in DASHBOARD_CARDS" :key="card.id">
                                <td class="border-b border-rule-soft px-2 py-1.5">{{ card.label }}</td>
                                <td class="border-b border-rule-soft px-2 py-1.5 text-right">
                                    <BaseCheckbox
                                        :model-value="isCardShown(card.id)"
                                        :id="`dashboard_card_${card.id}`"
                                        :name="`settings[dashboard_hidden_cards][${card.id}]`"
                                        :label="card.label"
                                        :sr-only-label="true"
                                        :aria-describedby="describedBy('settings.dashboard_hidden_cards')"
                                        @update:model-value="(v: boolean | string | number) => toggleCard(card.id, v === true)"
                                    />
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <p class="mt-2.5 text-xs text-ink-muted">Hidden cards are excluded, not collapsed.</p>

                    <div class="mt-2.5 flex flex-wrap items-center gap-3">
                        <BaseButton type="button" variant="secondary" :aria-label="resetArmed ? 'Reset? Press again within five seconds to confirm reset.' : 'Reset layout to defaults'" @click="armReset">
                            {{ resetArmed ? 'Reset?' : 'Reset layout to defaults' }}
                        </BaseButton>
                        <p role="status" class="sr-only">{{ resetStatus }}</p>
                    </div>
                </section>

                <section class="card" data-prefs-section="targets" aria-labelledby="pref-targets-heading">
                    <h2 id="pref-targets-heading">Target defaults</h2>
                    <p class="sub">
                        What a new career's build-target step starts from. Empty means the step starts
                        blank.
                    </p>
                    <!-- HFW `.grid g-3`: three columns, two below the wide crossing, one in Compact.
                         The sixth cell is the default scenario, the preference it stores. -->
                    <div class="grid gap-2.5 g-3">
                        <!-- Each field is wrapped because `BaseInput` renders its label and its hint as
                             two roots: unwrapped, the hint becomes a cell of this grid on its own and
                             the field grid stops being the wireframe's three columns.

                             The field states the range in its hint rather than in a `max` attribute: the
                             engine ceiling is the server's rule (`UpdatePreferenceRequest`), and a
                             browser-side bound would refuse the value silently and never let the
                             screen show the refusal it is written to show. -->
                        <div v-for="stat in props.statOrder" :key="stat">
                            <BaseInput
                                v-model="form.settings.stat_target_defaults[stat]"
                                type="number"
                                :name="`settings[stat_target_defaults][${stat}]`"
                                :id="controlId(`settings.stat_target_defaults.${stat}`)"
                                :label="stat"
                                :hint="`0-${props.hardCap}`"
                                inputmode="numeric"
                                :error="errorOf(`settings.stat_target_defaults.${stat}`)"
                            />
                        </div>
                        <BaseSelect
                            :model-value="form.settings.default_scenario"
                            :id="controlId('settings.default_scenario')"
                            name="settings[default_scenario]"
                            label="Default scenario"
                            :options="SCENARIO_OPTIONS"
                            :aria-describedby="describedBy('settings.default_scenario')"
                            :error="errorOf('settings.default_scenario')"
                            @update:model-value="(v: string | number | string[] | null) => (form.settings.default_scenario = String(v ?? ''))"
                        />
                    </div>
                </section>

                <section class="card" data-prefs-section="general" aria-labelledby="pref-general-heading">
                    <h2 id="pref-general-heading">General preferences</h2>
                    <p class="sub">
                        Settings that apply across the app but are not part of its appearance.
                    </p>
                    <BaseSelect
                        :model-value="form.settings.language"
                        :id="controlId('settings.language')"
                        name="settings[language]"
                        label="Interface language"
                        :options="[{ value: 'en', label: 'English' }]"
                        disabled
                        hint="This build is Global-labelled only: the corpus holds no other language's strings, so there is nothing to switch to."
                    />
                    <p class="mt-2.5 text-xs text-ink-muted">
                        Game vocabulary is the client's own English either way; the language setting
                        changes the interface, not the game terms.
                    </p>

<!-- A separate stored preference the wireframe predates (Preference::KEYS holds
                         `failure_estimate` alongside `theme`). Dropping it would strand the only
                         control that sets it, so it renders here rather than being lost. -->
                    <div class="mt-3 border-t border-rule-soft pt-3">
                        <BaseCheckbox
                            :model-value="form.failure_estimate === 'on'"
                            :id="controlId('failure_estimate')"
                            name="failure_estimate"
                            label="Numeric failure estimate"
                            :aria-describedby="describedBy('failure_estimate')"
                            @update:model-value="(v: boolean | string | number) => (form.failure_estimate = v === true ? 'on' : 'off')"
                        />
                        <p class="mt-1 text-xs text-ink-muted">
                            Numeric failure estimate is {{ form.failure_estimate === 'on' ? 'on' : 'off' }}.
                            No source publishes a failure curve; the stored choice is kept for a future model.
                        </p>
                    </div>
                </section>

                <section class="card" data-prefs-section="data" aria-labelledby="pref-data-heading">
                    <h2 id="pref-data-heading">Data</h2>
                    <div class="flex flex-col gap-2">
                        <a :href="props.exportUrl" :class="buttonClasses('secondary')">Download JSON export</a>
                        <BaseButton type="button" variant="secondary" :disabled="backupForm.processing" @click="runBackup">
                            {{ backupForm.processing ? 'Backing up' : 'Write a backup' }}
                        </BaseButton>
                        <p role="status" class="sr-only">{{ backupForm.processing ? 'Backing up…' : '' }}</p>
                    </div>
                    <p class="mt-2.5 text-xs text-ink-muted">
                        The JSON export lists your careers, turn entries, Veterans and saved settings.
                        Full recovery uses a backup: a complete copy you can restore from.
                    </p>
                </section>

            <p
                v-for="key in blockErrorKeys"
                :key="key"
                :id="`error-block-${key}`"
                class="text-risk"
                role="alert"
                aria-live="assertive"
                tabindex="-1"
            >
                {{ errorOf(key) }}
            </p>
        </form>
        </div>
    </AppLayout>
</template>
