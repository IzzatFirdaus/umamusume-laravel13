/*
 * Allowlisted origin round trip for catalogue detail links (D15), the same shape the Skill detail
 * page already carries (`Skills/Show.vue`): the list address travels in `?from=` and the detail's
 * Back link rebuilds it only when the value matches an allowed list path. The list's applied query
 * (filters, sort, page) rides along untouched; anything outside the allowlist falls back to the
 * library list, so a crafted link can never turn the Back button into an arbitrary redirect.
 */
export function allowedOrigin(currentUrl: string, allowed: readonly string[], fallback: string): string {
    const from = new URL(currentUrl, 'http://localhost').searchParams.get('from');

    return from !== null && allowed.includes(from) ? from : fallback;
}

/** The list address plus its applied query (everything except the `from` marker), minus nothing else. */
export function returnHref(currentUrl: string, allowed: readonly string[], fallback: string): string {
    const params = new URL(currentUrl, 'http://localhost').searchParams;
    params.delete('from');

    const target = allowedOrigin(currentUrl, allowed, fallback);
    const query = params.toString();

    return query === '' ? target : `${target}?${query}`;
}

/** The detail address carrying the current list's applied query and its allowlisted origin. */
export function detailHrefWithOrigin(detailBase: string, currentUrl: string, origin: string): string {
    const params = new URL(currentUrl, 'http://localhost').searchParams;
    params.delete('from');
    params.set('from', origin);

    const query = params.toString();

    return query === '' ? detailBase : `${detailBase}?${query}`;
}
