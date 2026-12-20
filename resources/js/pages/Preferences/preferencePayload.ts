import { revisionRank, type AppearanceSnapshot } from '../../composables/appearanceState';

export interface PreferenceDraft {
    theme: string;
    failure_estimate: 'on' | 'off';
    settings: {
        default_scenario: string;
        recommendation_aggressiveness: string;
        stat_target_defaults: Record<string, number | string>;
        language: string;
        dashboard_layout: string;
        dashboard_hidden_cards: string[];
        character_accent: string | null;
    };
}

function ordinary(draft: PreferenceDraft) {
    const { character_accent: accent, ...settings } = draft.settings;
    void accent;

    return { theme: draft.theme || null, failure_estimate: draft.failure_estimate, settings };
}

export function buildPreferencePayload(current: PreferenceDraft, baseline: PreferenceDraft) {
    const accent = current.settings.character_accent || null;
    const changedAccent = accent !== (baseline.settings.character_accent || null);
    const full = ordinary(current);

    if (changedAccent && JSON.stringify(full) === JSON.stringify(ordinary(baseline))) {
        return { settings: { character_accent: accent } };
    }

    return {
        ...full,
        settings: changedAccent ? { ...full.settings, character_accent: accent } : full.settings,
    };
}

/** A receipt belongs to this dispatch and the exact committed snapshot, not just any success. */
export function committedReceipt(flash: Record<string, unknown>, snapshot: AppearanceSnapshot | null, requestId: string, expected: string | null,
    editor?: { root: AppearanceSnapshot | null; submitted: PreferenceDraft },
): boolean {
    if (snapshot === null || flash.preferencesOutcome !== 'committed' || flash.appearanceReadId !== requestId
        || !Object.hasOwn(flash, 'preferencesSavedRevision') || flash.preferencesSavedRevision !== snapshot.preferencesRevision) return false;
    if (editor) {
        const { root, submitted } = editor;
        if (snapshot.theme !== (submitted.theme || null)
            || snapshot.requestedCharacterAccent !== (submitted.settings.character_accent || null)) return false;
        if (root && root.preferencesRevision !== expected && root.preferencesRevision !== snapshot.preferencesRevision) return false;
        if (root && root.preferencesRevision === snapshot.preferencesRevision &&
            (root.theme !== snapshot.theme || root.requestedCharacterAccent !== snapshot.requestedCharacterAccent)) return false;
    }
    if (expected === null) return snapshot.preferencesRevision === null;
    if (snapshot.preferencesRevision === null) return false;
    const before = revisionRank(expected);
    const after = revisionRank(snapshot.preferencesRevision);

    return before !== null && after !== null && before.epoch === after.epoch && after.counter === before.counter + 1n;
}

/**
 * D23: the layout reset saves the CONFIRMED baseline plus the layout fields only, never the whole
 * current draft. Unrelated unsaved edits in the form (a pending default, theme, accent) therefore
 * stay local and dirty instead of being submitted by a layout reset.
 */
export function layoutResetDraft(baseline: PreferenceDraft): PreferenceDraft {
    return {
        theme: baseline.theme,
        failure_estimate: baseline.failure_estimate,
        settings: {
            default_scenario: baseline.settings.default_scenario,
            recommendation_aggressiveness: baseline.settings.recommendation_aggressiveness,
            stat_target_defaults: { ...baseline.settings.stat_target_defaults },
            language: baseline.settings.language,
            dashboard_layout: 'standard',
            dashboard_hidden_cards: [],
            character_accent: baseline.settings.character_accent,
        },
    };
}

/** The request body for the layout reset, built from the confirmed baseline. */
export function buildResetPayload(baseline: PreferenceDraft) {
    return buildPreferencePayload(layoutResetDraft(baseline), baseline);
}
