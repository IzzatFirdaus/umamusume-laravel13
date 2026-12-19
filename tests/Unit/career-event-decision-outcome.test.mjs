// Pure rule checks: no application bootstrap, database, HTTP server or browser process.
// Run: node --test tests/Unit/career-event-decision-outcome.test.mjs
import { after, before, test } from 'node:test';
import assert from 'node:assert/strict';
import { mkdtemp, rm } from 'node:fs/promises';
import { resolve } from 'node:path';
import { pathToFileURL } from 'node:url';
import { build } from 'esbuild';

let directory;
let mod;

before(async () => {
    const { mkdir } = await import('node:fs/promises');
    await mkdir('.scratch-uma', { recursive: true });
    directory = await mkdtemp(resolve('.scratch-uma/career-event-outcome-unit-'));
    await build({
        entryPoints: { outcome: 'resources/js/lib/career/eventDecisionOutcome.ts' },
        outdir: directory,
        outExtension: { '.js': '.mjs' },
        bundle: true,
        format: 'esm',
        platform: 'node',
    });
    mod = await import(pathToFileURL(resolve(directory, 'outcome.mjs')).href);
});

after(async () => {
    if (directory) await rm(directory, { recursive: true, force: true });
});

const typed = () => ({
    choice_index: 1,
    choice_label: 'Say something kind.',
    support_card_name: 'Reporter',
    origin_note: 'note',
    bond_delta: '5',
});

test('a confirmed write clears every per-choice field, bond change included', () => {
    const settled = mod.settledChoiceDraft(typed(), 'confirmed');

    assert.deepEqual(settled, {
        choice_index: null,
        choice_label: '',
        support_card_name: '',
        origin_note: '',
        bond_delta: '',
    });
});

test('a refusal and an unconfirmed reply keep every field, bond change included', () => {
    for (const outcome of ['refused', 'unconfirmed']) {
        const before = typed();
        const settled = mod.settledChoiceDraft(before, outcome);

        assert.deepEqual(settled, before, outcome);
        assert.equal(settled.bond_delta, '5', `${outcome} must not drop the entered bond change`);
    }
});

test('the cleared draft cannot carry the previous bond change into the next event', () => {
    const cleared = mod.settledChoiceDraft(typed(), 'confirmed');
    const next = { ...cleared, source_name: 'Another event', choice_label: 'Second pick' };

    assert.equal(next.bond_delta, '', 'next event starts with a blank bond change');
    assert.notEqual(next.bond_delta, 5);

    // Failure after a success still never restores the previous value.
    assert.equal(mod.settledChoiceDraft(next, 'unconfirmed').bond_delta, '');
});
