import type { CharacterAccent, ThemePreference } from '../types';

export interface AppearanceSnapshot {
    theme: ThemePreference;
    characterAccent: CharacterAccent | null;
    requestedCharacterAccent: CharacterAccent | null;
    preferencesRevision: string | null;
}

export function revisionRank(token: string): { epoch: string; counter: bigint } | null {
    const match = /^([A-Za-z0-9](?:[A-Za-z0-9._:-]{0,126}[A-Za-z0-9])?)-(0|[1-9][0-9]{0,31})$/.exec(token);

    return match?.[0] === token ? { epoch: match[1], counter: BigInt(match[2]) } : null;
}

/** An omitted property is not an explicit reset. The entire server pair must be present. */
export function readAppearance(value: unknown): AppearanceSnapshot | null {
    if (typeof value !== 'object' || value === null) return null;
    const raw = value as Record<string, unknown>;
    const required = ['theme', 'characterAccent', 'requestedCharacterAccent', 'preferencesRevision', 'characterAccents'];
    if (!required.every((key) => Object.hasOwn(raw, key))) return null;
    if (raw.theme !== null && (typeof raw.theme !== 'string' || !['light', 'dark', 'eva01', 'dreamers-dawn'].includes(raw.theme))) return null;
    if (!Array.isArray(raw.characterAccents) || !raw.characterAccents.every((id) => typeof id === 'string')) return null;

    const requested = raw.requestedCharacterAccent;
    if (requested !== null && (typeof requested !== 'string' || !raw.characterAccents.includes(requested))) return null;
    const effective = raw.theme === 'eva01' || raw.theme === 'dreamers-dawn' ? null : requested;
    if (raw.characterAccent !== effective) return null;
    if (raw.preferencesRevision !== null && (typeof raw.preferencesRevision !== 'string' || revisionRank(raw.preferencesRevision) === null)) return null;

    return {
        theme: raw.theme as ThemePreference,
        characterAccent: effective as CharacterAccent | null,
        requestedCharacterAccent: requested as CharacterAccent | null,
        preferencesRevision: raw.preferencesRevision as string | null,
    };
}

/** History, prefetch and delayed responses cannot replace a later committed revision. */
export function acceptAppearance(current: AppearanceSnapshot | null, value: unknown): AppearanceSnapshot | null {
    const incoming = readAppearance(value);
    if (incoming === null) return current;
    if (current?.preferencesRevision != null) {
        if (incoming.preferencesRevision === null) return current;
        const before = revisionRank(current.preferencesRevision);
        const after = revisionRank(incoming.preferencesRevision);
        if (before === null || after === null || before.epoch !== after.epoch || after.counter <= before.counter) return current;
    }

    return incoming;
}

export function effectiveAppearance(snapshot: AppearanceSnapshot, osDark: boolean): { theme: ThemePreference; accent: CharacterAccent | null } {
    const theme = snapshot.theme ?? (osDark ? 'dark' : null);

    return {
        theme,
        accent: theme === 'eva01' || theme === 'dreamers-dawn' ? null : snapshot.requestedCharacterAccent,
    };
}
