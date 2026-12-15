import test from 'node:test';
import assert from 'node:assert/strict';
import { checkPreferences, compareEntries } from '../../tools/preferences-evidence.mjs';

function sample(mode, width, tracks, columns, tileWidth) {
    const spans = tracks === 12 ? [4, 8, 8, 4, 6, 3, 3] : [1, 1, tracks, 1, 1, 1, 1];
    const cards = 'layout theme accents dashboard targets general data'.split(' ').map((id, i) => ({
        id, width: spans[i] * (width + 14) / tracks - 14,
        top: Math.floor(spans.slice(0, i).reduce((a, b) => a + b, 0) / tracks) * 200,
        overflow: false,
    }));
    for (const card of cards) card.bottom = card.top + 186;
    return { mode, width, tracks, gap: 14, cards, columns, inner: cards[2].width - 36, tiles: Array(columns).fill(tileWidth), overflow: false };
}

test('committed Wide falls back, then gains tracks without sacrificing the tile floor', () => {
    for (const [width, tracks] of [[759, 1], [760, 2], [761, 2], [1279, 2], [1280, 12], [1281, 12]]) {
        assert.deepEqual(checkPreferences(sample('wide', width, tracks, 3, 220)), []);
    }
    assert.deepEqual(checkPreferences(sample('wide', 1279, 2, 5, 240)), ['accent cap']);
    assert.deepEqual(checkPreferences(sample('wide', 1280, 12, 4, 195.67)), ['accent floor']);
    assert.deepEqual(checkPreferences(sample('wide', 1484, 12, 4, 229)), []);
    assert.deepEqual(checkPreferences(sample('standard', 516, 1, 2, 235)), ['accent cap']);
    assert.deepEqual(checkPreferences(sample('compact', 251, 1, 1, 215)), []);
    assert.deepEqual(checkPreferences(sample('compact', 716, 1, 3, 220)), ['accent cap']);
});

test('detects shifted cards, incorrect second row and overflow', () => {
    const s = sample('wide', 1484, 12, 4, 229);
    s.cards[1].top += 14;
    s.cards[2].width -= 20;
    s.cards[3].width += 20;
    s.cards[5].overflow = true;
    assert.deepEqual(checkPreferences(s), ['theme alignment', 'accents span', 'dashboard span', 'general overflow']);
    const overlap = sample('standard', 960, 2, 3, 290);
    overlap.cards[2].top = 0;
    assert.deepEqual(checkPreferences(overlap), ['accents row gap']);
    assert.throws(() => checkPreferences({ ...s, tiles: [] }), /Incomplete/);
});

test('distinguishes absent resources, mismatched filenames and a development client', () => {
    const manifest = {
        'resources/css/app.css': { file: 'assets/app-new.css' },
        'resources/js/spa.ts': { file: 'assets/spa.js' },
        'resources/js/pages/Preferences/Edit.vue': { file: 'assets/Edit.js' },
    };
    const paths = ['/build/assets/app-new.css', '/build/assets/spa.js', '/build/assets/Edit.js'];
    assert.deepEqual(compareEntries(manifest, paths), []);
    assert.deepEqual(compareEntries(manifest, ['/build/assets/app-old.css', ...paths.slice(1)]), ['unobserved: assets/app-new.css']);
    assert.deepEqual(compareEntries(manifest, ['/@vite/client']), ['development client present']);
    assert.deepEqual(compareEntries({}, []).length, 3);
});
