import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdirSync, mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { after, test } from 'node:test';
import { fileURLToPath } from 'node:url';

/*
 * Regression evidence for the ui-framework-check corrections (2026-12-11).
 *
 * The checker resolves every path from process.cwd(), so each case builds a throwaway root and
 * spawns the real checker inside it. Nothing here asserts on the repository's own CSS: these are
 * controls for the evaluator's behaviour, not a second copy of its findings.
 *
 * Run: node --test tools/ui-framework-check.test.mjs
 */

const HERE = dirname(fileURLToPath(import.meta.url));
// UI_CHECK_BIN exists so a reviewer can point this suite at a previous revision and watch the
// cases that encode a correction fail on it. Unset, the suite tests the checker beside it.
const CHECKER = process.env.UI_CHECK_BIN ? join(HERE, process.env.UI_CHECK_BIN) : join(HERE, 'ui-framework-check.mjs');
const BASE = join(HERE, '.ui-check-tmp');

const THEME_CSS = '@theme static {\n    --color-ink: #111111;\n}\n';

mkdirSync(BASE, { recursive: true });
after(() => rmSync(BASE, { recursive: true, force: true }));

function fixture(options) {
    const root = mkdtempSync(join(BASE, 'case-'));
    mkdirSync(join(root, 'resources', 'css'), { recursive: true });
    mkdirSync(join(root, 'resources', 'js'), { recursive: true });
    writeFileSync(join(root, 'resources', 'css', 'app.css'), options.css ?? THEME_CSS);

    for (const [rel, source] of Object.entries(options.vue ?? {})) {
        const target = join(root, 'resources', 'js', rel);
        mkdirSync(dirname(target), { recursive: true });
        writeFileSync(target, source);
    }

    if (options.baseline !== undefined) {
        mkdirSync(join(root, 'tools'), { recursive: true });
        writeFileSync(join(root, 'tools', 'ui-lint-baseline.json'), JSON.stringify(options.baseline));
    }

    return root;
}

function run(root, ...args) {
    return spawnSync(process.execPath, [CHECKER, ...args], { cwd: root, encoding: 'utf8' });
}

const page = (classes) => '<template>\n  <div class="' + classes + '">x</div>\n</template>\n';

const baselineOf = (map) => ({ count: Object.values(map).reduce((a, b) => a + b, 0), findings: map, allowlist: [] });

test('removing an existing violation passes', () => {
    const root = fixture({
        vue: { 'pages/A.vue': page('p-4') },
        baseline: baselineOf({ 'resources/js/pages/A.vue|[9px]': 1 }),
    });

    const result = run(root);

    assert.equal(result.status, 0, 'a key that vanished is not a regression');
    assert.doesNotMatch(result.stderr, /debt-increase/);
});

test('introducing a new violation fails', () => {
    const root = fixture({
        vue: { 'pages/A.vue': page('p-[9px]') },
        baseline: baselineOf({}),
    });

    const result = run(root);

    assert.equal(result.status, 1);
    assert.match(result.stderr, /debt-increase/);
    assert.match(result.stderr, /resources\/js\/pages\/A\.vue\|\[9px\]/);
});

test('one violation added while another is removed still fails', () => {
    const root = fixture({
        vue: { 'pages/A.vue': page('p-[7px]') },
        baseline: baselineOf({ 'resources/js/pages/A.vue|[9px]': 1 }),
    });

    const result = run(root);

    // The total is unchanged at 1. A count ratchet reads that as clean; the finding-level check
    // must still see the addition.
    assert.equal(result.status, 1, 'equal totals must not hide a substitution');
    assert.match(result.stderr, /\[7px\]/);
});

test('moving a finding to another line is not a regression', () => {
    const moved = '\n\n\n<template>\n  <div class="p-[9px]">x</div>\n</template>\n';
    const root = fixture({
        vue: { 'pages/A.vue': moved },
        baseline: baselineOf({ 'resources/js/pages/A.vue|[9px]': 1 }),
    });

    const result = run(root);

    assert.equal(result.status, 0, 'the key carries no line number, so a shift is the same finding');
    assert.doesNotMatch(result.stderr, /debt-increase/);
});

test('a repeated identical violation is counted, not collapsed', () => {
    const twice = '<template>\n  <div class="p-[9px]">x</div>\n  <div class="p-[9px]">y</div>\n</template>\n';
    const root = fixture({
        vue: { 'pages/A.vue': twice },
        baseline: baselineOf({ 'resources/js/pages/A.vue|[9px]': 1 }),
    });

    const result = run(root);

    assert.equal(result.status, 1);
    assert.match(result.stderr, /occurs 2x/);
});

test('a fatal rule stays fatal without --strict', () => {
    const root = fixture({
        vue: { 'pages/A.vue': '<template>\n  <Card>\n    <Card>x</Card>\n  </Card>\n</template>\n' },
    });

    const result = run(root);

    assert.equal(result.status, 1, 'card-in-card is fatal on its own');
    assert.match(result.stderr, /card-in-card/);
});

test('approved token declarations in every family are not reported', () => {
    const css = [
        '@theme static {',
        '    --color-a: #ffffff;',
        '}',
        "html[data-theme='eva01'] {",
        '    --color-a: #000000;',
        '    --radius-card: 10px;',
        '}',
        "html[data-theme='dreamers-dawn'] {",
        '    --color-a: #abcdef;',
        '}',
        "html:is(:not([data-theme]), [data-theme='light'])[data-character-accent='rice-shower'] {",
        '    --color-brand-accent: #123456;',
        '}',
        "html[data-theme='dark'][data-character-accent='gold-ship'] {",
        '    --color-brand-accent: #654321;',
        '}',
        '',
    ].join('\n');

    const result = run(fixture({ css }));

    assert.doesNotMatch(result.stderr, /literal-colour/, 'a token declaration is not a violation');
    assert.doesNotMatch(result.stderr, /literal-length/);
});

test('a literal leaking into a nested rule inside a token block is still reported', () => {
    const css = [
        "html[data-theme='dark'] {",
        '    --color-a: #000000;',
        '    .badge {',
        '        color: #ffffff;',
        '    }',
        '}',
        '',
    ].join('\n');

    const result = run(fixture({ css }));

    assert.match(result.stderr, /literal-colour/, 'token-block recognition must not become a blanket suppression');
});

test('a finding reports its true line after a multiline comment', () => {
    const css = [
        '/*',
        ' * line two',
        ' * line three',
        ' * line four',
        ' */',
        "html[data-theme='dark'] {",
        '    --color-a: #000000;',
        '}',
        '.badge {',
        '    color: #ffffff;',
        '}',
        '',
    ].join('\n');

    const result = run(fixture({ css }));

    // The colour is on line 10. Collapsing the five comment lines into one reported it as line 6.
    assert.match(result.stderr, /app\.css:10\s+\[literal-colour\]/);
});
