// Pure rule checks: no application bootstrap, database, HTTP server or browser process.
// Run: node --test tests/Unit/career-training-shortcut.test.mjs
import { after, before, test } from 'node:test';
import assert from 'node:assert/strict';
import { mkdtemp, rm } from 'node:fs/promises';
import { resolve } from 'node:path';
import { pathToFileURL } from 'node:url';
import { build } from 'esbuild';

let directory;
let mod;

before(async () => {
    await mkdirSafe();
    directory = await mkdtemp(resolve('.scratch-uma/career-shortcut-unit-'));
    await build({
        entryPoints: { shortcut: 'resources/js/lib/career/trainingShortcut.ts' },
        outdir: directory,
        outExtension: { '.js': '.mjs' },
        bundle: true,
        format: 'esm',
        platform: 'node',
    });
    mod = await import(pathToFileURL(resolve(directory, 'shortcut.mjs')).href);
});

async function mkdirSafe() {
    const { mkdir } = await import('node:fs/promises');
    await mkdir('.scratch-uma', { recursive: true });
}

after(async () => {
    if (directory) await rm(directory, { recursive: true, force: true });
});

const event = (over = {}) => ({
    key: '3',
    tag: 'INPUT',
    inputType: 'radio',
    contentEditable: false,
    defaultPrevented: false,
    metaKey: false,
    ctrlKey: false,
    altKey: false,
    isComposing: false,
    keyCode: 51,
    repeat: false,
    ...over,
});

const inChooser = { inChooser: true, choiceHeld: true, activated: false };

test('digit shortcuts fire on the chooser radios inside the chooser only', () => {
    for (const [key, index] of [['1', 1], ['5', 5]]) {
        const e = event({ key, keyCode: 48 + index });
        assert.equal(mod.shortcutAction(e, inChooser), 'digit');
    }

    // Outside the chooser the digit stands down; a non-input target inside the chooser is allowed.
    assert.equal(mod.shortcutAction(event({ key: '2' }), { ...inChooser, inChooser: false }), null);
    assert.equal(mod.shortcutAction(event({ key: '2', tag: 'DIV', inputType: null }), inChooser), 'digit');
    // Digits outside 1-5 are not shortcuts.
    assert.equal(mod.shortcutAction(event({ key: '6' }), inChooser), null);
});

test('text-entry inputs, selects, textareas and editable nodes keep their keys', () => {
    for (const target of [
        event({ tag: 'INPUT', inputType: 'number' }),
        event({ tag: 'INPUT', inputType: 'text' }),
        event({ tag: 'INPUT', inputType: 'search' }),
        event({ tag: 'SELECT', inputType: null }),
        event({ tag: 'TEXTAREA', inputType: null }),
        event({ tag: 'DIV', inputType: null, contentEditable: true }),
    ]) {
        assert.equal(mod.isTypingTarget(target), true);
        assert.equal(mod.shortcutAction(target, inChooser), null);
        assert.equal(mod.shortcutAction({ ...target, key: 'Enter' }, inChooser), null);
    }

    // Radio and checkbox are not typing surfaces.
    assert.equal(mod.isTypingTarget(event({ inputType: 'radio' })), false);
    assert.equal(mod.isTypingTarget(event({ inputType: 'checkbox' })), false);
});

test('modifier chords, handled events and composition stand down', () => {
    const bases = [event(), event({ key: 'Enter' }), event({ key: 'Escape' })];
    for (const base of bases) {
        for (const guard of [
            { defaultPrevented: true },
            { metaKey: true },
            { ctrlKey: true },
            { altKey: true },
            { isComposing: true },
            { keyCode: 229 },
        ]) {
            assert.equal(mod.shortcutAction({ ...base, ...guard }, inChooser), null, JSON.stringify({ base, guard }));
        }
    }
});

test('Enter never fires on an activated control or a radio/checkbox in the chooser', () => {
    // A focused radio inside the chooser activates natively; the page-wide Enter must not submit.
    assert.equal(mod.shortcutAction(event({ key: 'Enter' }), inChooser), null);
    assert.equal(mod.shortcutAction(event({ key: 'Enter', inputType: 'checkbox' }), inChooser), null);

    // Button, link and summary targets stay with their own activation.
    assert.equal(mod.shortcutAction(event({ key: 'Enter', tag: 'BUTTON', inputType: null }), { ...inChooser, activated: true }), null);

    // A held choice with no activated control records once.
    assert.equal(mod.shortcutAction(event({ key: 'Enter', tag: 'SECTION', inputType: null }), inChooser), 'enter');
    assert.equal(mod.shortcutAction(event({ key: 'Enter', tag: 'SECTION', inputType: null }), { ...inChooser, choiceHeld: false }), null);
    assert.equal(mod.shortcutAction(event({ key: 'Enter', tag: 'SECTION', inputType: null, repeat: true }), inChooser), null);
});

test('Escape steps back unless a guard owns it', () => {
    assert.equal(mod.shortcutAction(event({ key: 'Escape', tag: 'BODY', inputType: null }), inChooser), 'escape');
    assert.equal(mod.shortcutAction(event({ key: 'Escape', tag: 'INPUT', inputType: 'text' }), inChooser), null);
    assert.equal(mod.shortcutAction(event({ key: 'Escape', defaultPrevented: true }), inChooser), null);
});
