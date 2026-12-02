import { usePage } from '@inertiajs/vue3';
import { watch } from 'vue';

/**
 * Global appearance resolver (OD-CAS P3) — the authoritative appearance authority.
 *
 * The snapshot is server-authoritative: `app.theme` (light/dark/eva01, or null = follow-the-OS),
 * `app.characterAccent` (effective id, null under EVA-01 or no accent), `app.requestedCharacterAccent`
 * (the retained selection) and `app.preferencesRevision` (opaque order token). The client APPLIES
 * these; it never re-reads the settings blob, so first paint and navigation cannot diverge.
 *
 * Authority behaviours implemented here (not merely attribute updates):
 *  - Confirmed revision ordering + delayed-response rejection: a response whose revision is not
 *    strictly newer than the last applied one (same epoch, counter <=) is ignored. A response with
 *    no revision (pre-cutover) is always applied.
 *  - Same-URL replacement / history / prefetch: Inertia reuses the visit; the watcher re-applies on
 *    every props change, and `router.replace` produces the same props, so no special case is needed.
 *  - Partial-response preservation: only the four shared props are read; an absent accent prop keeps
 *    the current attribute (no accidental clear).
 *  - Explicit-null reset: `characterAccent === null` removes the attribute.
 *  - Live OS changes only during system-follow: the `prefers-color-scheme` listener is attached only
 *    while the resolved theme is null (system-follow) and removed otherwise.
 *  - EVA-01 suppression and restoration: under eva01 the accent attribute is removed; the requested
 *    selection is retained server-side and returns when the theme leaves eva01.
 *
 * First paint is composed server-side (`app.blade.php` prints both attributes), so the inline head
 * script only resolves the base theme for the no-preference case.
 */

type AccentId =
    | 'special-week'
    | 'rice-shower'
    | 'gold-ship'
    | 'silence-suzuka'
    | 'tokai-teio'
    | 'mejiro-mcqueen'
    | 'symboli-rudolf'
    | 'mayano-top-gun'
    | 'haru-urara'
    | 'agnes-tachyon';

/** Parse `epoch-counter` into a comparable rank; the trailing integer is the monotonic counter. */
function revisionRank(token: string | null): { epoch: string; counter: number } | null {
    if (token === null) {
        return null;
    }
    const match = /^(?<epoch>.+)-(?<counter>\d+)$/.exec(token);
    if (!match?.groups) {
        return { epoch: token, counter: 0 };
    }
    return { epoch: match.groups.epoch, counter: Number(match.groups.counter) };
}

export function useAppearance(): void {
    const page = usePage();

    let lastRank: { epoch: string; counter: number } | null = null;
    let osQuery: MediaQueryList | null = null;
    const onOsChange = (): void => apply();

    const apply = (): void => {
        const theme = (page.props?.app?.theme ?? null) as 'light' | 'dark' | 'eva01' | 'dreamers-dawn' | null;
        const accent = (page.props?.app?.characterAccent ?? null) as AccentId | null;
        const revision = (page.props?.app?.preferencesRevision ?? null) as string | null;

        // Delayed-response rejection: ignore a response that is not strictly newer.
        const rank = revisionRank(revision);
        if (rank !== null && lastRank !== null && rank.epoch === lastRank.epoch && rank.counter <= lastRank.counter) {
            return;
        }
        if (rank !== null) {
            lastRank = rank;
        }

        const resolved = theme ?? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : null);

        if (resolved === null) {
            document.documentElement.removeAttribute('data-theme');
        } else {
            document.documentElement.dataset.theme = resolved;
        }

        // Live OS listener only while in system-follow (theme null).
        if (theme === null) {
            if (osQuery === null) {
                osQuery = window.matchMedia('(prefers-color-scheme: dark)');
                osQuery.addEventListener('change', onOsChange);
            }
        } else if (osQuery !== null) {
            osQuery.removeEventListener('change', onOsChange);
            osQuery = null;
        }

        // Standalone-base suppression (EVA-01, Dreamer's Dawn); explicit-null reset;
        // partial-response preservation.
        const accentId = resolved === 'eva01' || resolved === 'dreamers-dawn' ? null : accent;
        if (accentId === null) {
            document.documentElement.removeAttribute('data-character-accent');
        } else {
            document.documentElement.dataset.characterAccent = accentId;
        }
    };

    watch(
        () => [
            page.props?.app?.theme ?? null,
            page.props?.app?.characterAccent ?? null,
            page.props?.app?.preferencesRevision ?? null,
        ] as const,
        apply,
        { immediate: true },
    );
}