// Pure source checks: no application bootstrap, database, HTTP server or browser process.
// Run: node --test tests/Unit/appearance-state.test.mjs
import { after, before, test } from 'node:test';
import assert from 'node:assert/strict';
import { mkdtemp, mkdir, rm } from 'node:fs/promises';
import { resolve } from 'node:path';
import { pathToFileURL } from 'node:url';
import { build } from 'esbuild';
import { effectScope, nextTick, reactive } from 'vue';

let directory;
let state;
let payload;
let useAppearance;
let visibility;
const accents = ['special-week', 'rice-shower', 'gold-ship', 'silence-suzuka', 'tokai-teio', 'mejiro-mcqueen', 'symboli-rudolf', 'mayano-top-gun', 'haru-urara', 'agnes-tachyon'];
const snapshot = (changes = {}) => ({ theme: 'light', characterAccent: 'gold-ship', requestedCharacterAccent: 'gold-ship', preferencesRevision: 'epoch-0', characterAccents: accents, ...changes });
const draft = () => ({
    theme: 'light', failure_estimate: 'off', settings: {
        default_scenario: '', recommendation_aggressiveness: '',
        stat_target_defaults: { Speed: '', Stamina: '', Power: '', Guts: '', Wit: '' },
        language: 'en', dashboard_layout: 'standard', dashboard_hidden_cards: [], character_accent: 'gold-ship',
    },
});

before(async () => {
    await mkdir('.scratch-uma', { recursive: true });
    directory = await mkdtemp(resolve('.scratch-uma/appearance-unit-'));
    await build({
        entryPoints: {
            state: 'resources/js/composables/appearanceState.ts',
            payload: 'resources/js/pages/Preferences/preferencePayload.ts',
            composable: 'resources/js/composables/useAppearance.ts',
            visibility: 'resources/js/pages/Preferences/dashboardVisibility.ts',
        },
        outdir: directory, outExtension: { '.js': '.mjs' }, bundle: true, format: 'esm', platform: 'node', external: ['vue'],
        plugins: [{
            name: 'isolated-page-input',
            setup(builder) {
                builder.onResolve({ filter: /^@inertiajs\/vue3$/ }, () => ({ path: 'page', namespace: 'fixture' }));
                builder.onLoad({ filter: /.*/, namespace: 'fixture' }, () => ({ contents: 'export const usePage = () => globalThis.__appearanceUnitPage;' }));
            },
        }],
    });
    state = await import(pathToFileURL(resolve(directory, 'state.mjs')).href);
    payload = await import(pathToFileURL(resolve(directory, 'payload.mjs')).href);
    ({ useAppearance } = await import(pathToFileURL(resolve(directory, 'composable.mjs')).href));
    visibility = await import(pathToFileURL(resolve(directory, 'visibility.mjs')).href);
});

after(async () => { if (directory) await rm(directory, { recursive: true }); });

test('all ten accents resolve in both ordinary bases and remain retained in both standalone bases', () => {
    for (const id of accents) {
        for (const theme of ['light', 'dark', null, 'eva01', 'dreamers-dawn']) {
            const standalone = theme === 'eva01' || theme === 'dreamers-dawn';
            const accepted = state.readAppearance(snapshot({ theme, characterAccent: standalone ? null : id, requestedCharacterAccent: id }));
            assert.ok(accepted);
            assert.equal(accepted.requestedCharacterAccent, id);
            assert.equal(state.effectiveAppearance(accepted, false).accent, standalone ? null : id);
        }
    }
});

test('an incomplete response is never treated as an explicit null reset', () => {
    const current = state.readAppearance(snapshot());
    for (const key of Object.keys(snapshot())) {
        const partial = snapshot({ preferencesRevision: 'epoch-1' });
        delete partial[key];
        assert.equal(state.readAppearance(partial), null, key);
        assert.equal(state.acceptAppearance(current, partial), current, key);
    }
    const reset = state.acceptAppearance(current, snapshot({ theme: null, characterAccent: null, requestedCharacterAccent: null, preferencesRevision: 'epoch-1' }));
    assert.equal(reset.theme, null);
    assert.equal(reset.characterAccent, null);
});

test('history prefetch and delayed snapshots cannot regress a confirmed revision', () => {
    const current = state.readAppearance(snapshot({ preferencesRevision: 'epoch-12' }));
    for (const revision of ['epoch-11', 'epoch-12', 'other-900', null, 'invalid', 'epoch-012']) {
        assert.equal(state.acceptAppearance(current, snapshot({ theme: 'dark', preferencesRevision: revision })), current);
    }
    assert.equal(state.acceptAppearance(current, snapshot({ theme: 'dark', preferencesRevision: 'epoch-13' })).theme, 'dark');
});

test('revision parsing is exact and supports counters beyond Number precision', () => {
    for (const token of ['', 'epoch', 'epoch--1', 'epoch-01', ' epoch-1', 'epoch-1 ', 'epoch-1\n', '-0', 'x-123456789012345678901234567890123']) {
        assert.equal(state.revisionRank(token), null, token);
    }
    assert.deepEqual(state.revisionRank('epoch-9007199254740993'), { epoch: 'epoch', counter: 9007199254740993n });
    const current = state.readAppearance(snapshot({ preferencesRevision: 'epoch-9007199254740992' }));
    assert.equal(state.acceptAppearance(current, snapshot({ preferencesRevision: 'epoch-9007199254740993' })).preferencesRevision, 'epoch-9007199254740993');
});

test('inconsistent effective/requested pairs and unknown IDs are refused', () => {
    assert.equal(state.readAppearance(snapshot({ theme: 'dreamers-dawn' })), null);
    assert.equal(state.readAppearance(snapshot({ characterAccent: null })), null);
    assert.equal(state.readAppearance(snapshot({ theme: 'unknown' })), null);
    assert.equal(state.readAppearance(snapshot({ characterAccent: 'Gold-Ship', requestedCharacterAccent: 'Gold-Ship' })), null);
});

test('accent-only changes send the exact sparse set and reset bodies', () => {
    const baseline = draft();
    const current = structuredClone(baseline);
    current.settings.character_accent = 'rice-shower';
    assert.deepEqual(payload.buildPreferencePayload(current, baseline), { settings: { character_accent: 'rice-shower' } });
    current.settings.character_accent = '';
    assert.deepEqual(payload.buildPreferencePayload(current, baseline), { settings: { character_accent: null } });
});

test('ordinary changes omit an unchanged accent and include only an intentional accent change', () => {
    const baseline = draft();
    const current = structuredClone(baseline);
    current.theme = '';
    current.settings.stat_target_defaults.Speed = 0;
    current.settings.dashboard_hidden_cards = ['data_status'];
    const full = payload.buildPreferencePayload(current, baseline);
    assert.equal(full.theme, null);
    assert.equal(full.failure_estimate, 'off');
    assert.equal(full.settings.stat_target_defaults.Speed, 0);
    assert.deepEqual(full.settings.dashboard_hidden_cards, ['data_status']);
    assert.equal(Object.hasOwn(full.settings, 'character_accent'), false);
    current.settings.character_accent = 'special-week';
    assert.equal(payload.buildPreferencePayload(current, baseline).settings.character_accent, 'special-week');
    assert.equal(baseline.theme, 'light');
});

test('only the exact dispatch receipt and immediate revision successor confirm a save', () => {
    const accepted = state.readAppearance(snapshot({ preferencesRevision: 'epoch-1' }));
    const receipt = { preferencesOutcome: 'committed', appearanceReadId: 'current', preferencesSavedRevision: 'epoch-1' };
    assert.equal(payload.committedReceipt(receipt, accepted, 'current', 'epoch-0'), true);
    for (const change of [{ preferencesOutcome: 'unconfirmed' }, { appearanceReadId: 'earlier' }, { preferencesSavedRevision: 'epoch-2' }]) {
        assert.equal(payload.committedReceipt({ ...receipt, ...change }, accepted, 'current', 'epoch-0'), false);
    }
    assert.equal(payload.committedReceipt(receipt, null, 'current', 'epoch-0'), false);
    assert.equal(payload.committedReceipt(receipt, accepted, 'current', 'epoch-1'), false);
    assert.equal(payload.committedReceipt(receipt, accepted, 'current', 'other-0'), false);
    assert.equal(payload.committedReceipt(receipt, accepted, 'current', null), false);
});

test('legacy receipts require an explicit null revision rather than a missing field', () => {
    const accepted = state.readAppearance(snapshot({ preferencesRevision: null }));
    const receipt = { preferencesOutcome: 'committed', appearanceReadId: 'current', preferencesSavedRevision: null };
    assert.equal(payload.committedReceipt(receipt, accepted, 'current', null), true);
    delete receipt.preferencesSavedRevision;
    assert.equal(payload.committedReceipt(receipt, accepted, 'current', null), false);
});

test('the real composable reacts to OS changes at an unchanged revision, owns one listener and disposes it', async () => {
    const savedWindow = globalThis.window;
    const savedDocument = globalThis.document;
    const handlers = new Set();
    const media = { matches: false, addEventListener: (_event, handler) => handlers.add(handler), removeEventListener: (_event, handler) => handlers.delete(handler) };
    const root = { dataset: {}, removeAttribute(name) { delete this.dataset[name === 'data-theme' ? 'theme' : 'characterAccent']; } };
    globalThis.window = { matchMedia: () => media };
    globalThis.document = { documentElement: root };
    globalThis.__appearanceUnitPage = reactive({ props: { app: snapshot({ theme: null }) } });
    const scope = effectScope();
    try {
        scope.run(() => useAppearance());
        assert.equal(root.dataset.theme, undefined);
        assert.equal(root.dataset.characterAccent, 'gold-ship');
        assert.equal(handlers.size, 1);
        media.matches = true;
        handlers.forEach((handler) => handler());
        assert.equal(root.dataset.theme, 'dark');
        assert.equal(globalThis.__appearanceUnitPage.props.app.preferencesRevision, 'epoch-0');
        globalThis.__appearanceUnitPage.props.app = snapshot({ theme: 'dreamers-dawn', characterAccent: null, preferencesRevision: 'epoch-1' });
        await nextTick();
        assert.equal(handlers.size, 0);
        assert.equal(root.dataset.characterAccent, undefined);
        globalThis.__appearanceUnitPage.props.app = snapshot({ theme: null, preferencesRevision: 'epoch-2' });
        await nextTick();
        assert.equal(handlers.size, 1);
        assert.equal(root.dataset.characterAccent, 'gold-ship');
        globalThis.__appearanceUnitPage.props.app = snapshot({ theme: 'light', preferencesRevision: 'epoch-0' });
        await nextTick();
        assert.equal(root.dataset.theme, 'dark');
        assert.equal(handlers.size, 1);
        scope.stop();
        assert.equal(handlers.size, 0);
        globalThis.__appearanceUnitPage.props.app = snapshot({ theme: 'light', preferencesRevision: 'epoch-3' });
        await nextTick();
        assert.equal(root.dataset.theme, 'dark');
    } finally {
        scope.stop();
        globalThis.window = savedWindow;
        globalThis.document = savedDocument;
        delete globalThis.__appearanceUnitPage;
    }
});

test('the resolver safely tolerates a server environment without browser APIs', () => {
    const savedWindow = globalThis.window;
    delete globalThis.window;
    const scope = effectScope();
    try { assert.doesNotThrow(() => scope.run(() => useAppearance())); }
    finally { scope.stop(); globalThis.window = savedWindow; }
});

test('a correlated receipt cannot clear a draft against a newer or different applied appearance', () => {
    const accepted = state.readAppearance(snapshot({ preferencesRevision: 'epoch-1' }));
    const receipt = { preferencesOutcome: 'committed', appearanceReadId: 'current', preferencesSavedRevision: 'epoch-1' };
    const validate = (root, submitted = draft()) =>
        payload.committedReceipt(receipt, accepted, 'current', 'epoch-0', { root, submitted });
    assert.equal(validate(accepted), true);
    assert.equal(validate({ ...accepted, preferencesRevision: 'epoch-2' }), false);
    assert.equal(validate({ ...accepted, preferencesRevision: 'other-0' }), false);
    assert.equal(validate({ ...accepted, requestedCharacterAccent: 'rice-shower' }), false);
    assert.equal(validate(accepted, { ...draft(), theme: 'dark' }), false);
});

test('dashboard visibility maps legacy roster to the canonical data_status and derives all-hidden (D18)', () => {
    assert.deepEqual(visibility.normalizeHiddenCards(['roster']), ['data_status']);
    assert.deepEqual(visibility.normalizeHiddenCards(['roster', 'data_status', 'data_status', 'unknown', 7]), ['data_status']);
    assert.deepEqual(visibility.normalizeHiddenCards(null), []);
    assert.deepEqual(visibility.toStoredHiddenIds(['roster', 'recent_veterans']), ['data_status', 'recent_veterans']);
    assert.equal(visibility.isSectionHidden(['roster'], 'data_status'), true);
    assert.equal(visibility.allSectionsHidden(['data_status', 'active_career', 'recent_veterans', 'quick_actions']), true);
    assert.equal(visibility.allSectionsHidden(['data_status', 'roster', 'active_career', 'quick_actions']), false);
    assert.deepEqual(visibility.DASHBOARD_SECTIONS.map((s) => s.id), ['active_career', 'data_status', 'recent_veterans', 'quick_actions']);
});

test('layout reset builds the confirmed baseline plus layout fields only (D23)', () => {
    const baseline = draft();
    const pending = structuredClone(baseline);
    pending.settings.default_scenario = 'ura_finale';
    pending.settings.dashboard_layout = 'compact';
    pending.settings.dashboard_hidden_cards = ['recent_veterans'];
    pending.settings.character_accent = 'rice-shower';

    const reset = payload.buildResetPayload(baseline);
    assert.equal(reset.settings.dashboard_layout, 'standard');
    assert.deepEqual(reset.settings.dashboard_hidden_cards, []);
    assert.equal(reset.settings.default_scenario, '');
    assert.equal(reset.settings.character_accent, undefined);
    assert.equal(reset.theme, 'light');

    const local = payload.layoutResetDraft(baseline);
    assert.equal(local.settings.dashboard_layout, 'standard');
    assert.deepEqual(local.settings.dashboard_hidden_cards, []);
    assert.equal(local.settings.default_scenario, '');
    assert.equal(local.settings.character_accent, 'gold-ship');
});
