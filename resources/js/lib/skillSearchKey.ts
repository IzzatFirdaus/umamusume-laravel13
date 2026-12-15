/**
 * The client half of `App\Services\DataPipeline\NameNormalizer` (PRD D-2): skill search and
 * autocomplete match on the same folded key the server stores in `skills.match_key`, so a
 * Trainer typing `  uMA  sTAN  ` finds `Uma Stan` and `UP tempo` finds `Up-Tempo`.
 *
 * This is a mirror, not a second policy. `tests/Unit/skill-search-key.test.mjs` runs the PHP
 * normalizer and this function over the same fixtures and fails on any divergence, so a change
 * to either side has to be made on both. The fold is NFKD, lowercase, strip combining marks,
 * then strip the characters `NameNormalizer::FOLDED_CHARACTERS` names.
 */
export function skillSearchKey(value: string): string {
    return value
        .normalize('NFKD')
        .toLowerCase()
        .replace(/\p{Mn}+/gu, '')
        .replace(/[・･\-\u3000 ]/gu, '');
}

/**
 * The one matching rule both run-UI consumers use: the picker's option list and the planner's
 * table filter. An empty query matches everything, which is what an untouched search box means.
 */
export function skillMatches(query: string, ...values: (string | null | undefined)[]): boolean {
    const needle = skillSearchKey(query);

    if (needle === '') {
        return true;
    }

    return values.some((value) => value !== null && value !== undefined && skillSearchKey(value).includes(needle));
}
