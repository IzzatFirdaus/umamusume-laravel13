/*
 * One dashboard-visibility mapping shared by Preferences/Edit and Dashboard (D18).
 *
 * A dashboard region has one canonical visibility key (`data_status` for the "Needs you" column).
 * Older stored settings may still carry the retired `roster` id, which used to hide the same
 * column; it is a legacy alias normalised to `data_status` on read and never written back. One
 * visible section maps to one canonical decision, so the Settings toggle, the all-hidden state and
 * the Dashboard's v-show checks all derive from this single list.
 */
export const LEGACY_DASHBOARD_HIDDEN_IDS: Readonly<Record<string, string>> = {
    roster: 'data_status',
};

export const DASHBOARD_SECTIONS: ReadonlyArray<{ id: string; label: string }> = [
    { id: 'active_career', label: 'Active career' },
    { id: 'data_status', label: 'Needs you' },
    { id: 'recent_veterans', label: 'Recent veterans' },
    { id: 'quick_actions', label: 'Quick actions' },
];

const CANONICAL_IDS = new Set(DASHBOARD_SECTIONS.map((section) => section.id));

/**
 * Normalise a stored `dashboard_hidden_cards` list: legacy aliases map to their canonical id, and
 * ids the dashboard does not compose are dropped so an old row cannot hide nothing forever.
 */
export function normalizeHiddenCards(stored: unknown): string[] {
    if (!Array.isArray(stored)) {
        return [];
    }

    const out: string[] = [];

    for (const raw of stored) {
        if (typeof raw !== 'string') {
            continue;
        }
        const id = LEGACY_DASHBOARD_HIDDEN_IDS[raw] ?? raw;
        if (CANONICAL_IDS.has(id) && !out.includes(id)) {
            out.push(id);
        }
    }

    return out;
}

/** Only canonical ids are ever sent to the server; aliases and unknown ids never leave the client. */
export function toStoredHiddenIds(hidden: readonly string[]): string[] {
    return normalizeHiddenCards(hidden);
}

export function isSectionHidden(hidden: readonly string[], sectionId: string): boolean {
    return normalizeHiddenCards(hidden).includes(sectionId);
}

/** Every dashboard region is hidden: derived from the visible sections, never a separate list. */
export function allSectionsHidden(hidden: readonly string[]): boolean {
    const normalized = normalizeHiddenCards(hidden);

    return DASHBOARD_SECTIONS.every((section) => normalized.includes(section.id));
}
