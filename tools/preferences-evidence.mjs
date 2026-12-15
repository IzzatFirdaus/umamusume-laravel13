// Offline checks for a Preferences snapshot. See the accompanying SITREP for collection.
// Paths only, no requests. A matching filename cannot establish response bytes or build freshness.
export function compareEntries(manifest, paths) {
    if (paths.some(path => path.endsWith('/@vite/client'))) return ['development client present'];
    const issues = [];
    for (const key of ['resources/css/app.css', 'resources/js/spa.ts', 'resources/js/pages/Preferences/Edit.vue']) {
        const file = manifest[key]?.file;
        if (!file) issues.push('missing entry: ' + key);
        else if (!paths.some(path => path.endsWith('/build/' + file))) issues.push('unobserved: ' + file);
    }
    return issues;
}

export function checkPreferences({ mode, width, tracks, gap, cards, columns, tiles, inner, overflow }) {
    const issues = [];
    if (!['standard', 'wide', 'compact'].includes(mode)) throw new Error('Unknown committed mode');
    const expected = mode === 'wide' && width >= 1280 ? 12 : mode !== 'compact' && width >= 760 ? 2 : 1;
    const spans = expected === 12 ? [4, 8, 8, 4, 6, 3, 3]
        : expected === 2 ? [1, 1, 2, 1, 1, 1, 1] : Array(7).fill(1);
    if (cards.map(card => card.id).join(',') !== 'layout,theme,accents,dashboard,targets,general,data') {
        throw new Error('Unexpected card sequence');
    }
    const dimensions = [width, gap, inner, ...cards.map(card => card.width), ...tiles];
    if (tiles.length < columns || typeof overflow !== 'boolean'
        || cards.some(card => typeof card.overflow !== 'boolean')
        || dimensions.some(n => !Number.isFinite(n) || n <= 0)
        || cards.some(card => !Number.isFinite(card.top) || !Number.isFinite(card.bottom) || card.bottom <= card.top)
        || ![tracks, columns].every(n => Number.isInteger(n) && n > 0)) {
        throw new Error('Incomplete geometry');
    }
    if (Math.abs(gap - 14) > 1) issues.push('column gap');
    if (tracks !== expected) issues.push('outer tracks');
    if (overflow) issues.push('document overflow');
    let used = 0;
    let rowTop;
    let bottom;
    for (const [i, card] of cards.entries()) {
        if (used === 0) {
            if (i && Math.abs(card.top - bottom - 14) > 1) issues.push(card.id + ' row gap');
            rowTop = card.top;
            bottom = card.bottom;
        }
        bottom = Math.max(bottom, card.bottom);
        if (Math.abs(card.top - rowTop) > 1) issues.push(card.id + ' alignment');
        const target = (width + gap) * spans[i] / expected - gap;
        if (Math.abs(card.width - target) > 1) issues.push(card.id + ' span');
        if (card.overflow) issues.push(card.id + ' overflow');
        used = (used + spans[i]) % expected;
    }
    // Default 16px root. Match the existing 30rem narrow card safeguard.
    const cap = inner <= 480 ? 1 : mode === 'compact' ? 2 : expected === 12 ? 4 : 3;
    if (columns > cap) issues.push('accent cap');
    if (Math.min(...tiles) + 0.05 < Math.min(220, inner)) issues.push('accent floor');
    return issues;
}
