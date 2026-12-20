// Pure source checks: no application bootstrap, database, HTTP server or browser process.
// Run: node --test tests/Unit/catalog-origin.test.mjs
import { after, before, test } from 'node:test';
import assert from 'node:assert/strict';
import { mkdtemp, rm } from 'node:fs/promises';
import { resolve } from 'node:path';
import { pathToFileURL } from 'node:url';
import { build } from 'esbuild';

let directory;
let catalog;
let career;

before(async () => {
    directory = await mkdtemp(resolve('.scratch-uma/catalog-origin-unit-'));
    await build({
        entryPoints: {
            catalog: 'resources/js/lib/catalogOrigin.ts',
            career: 'resources/js/lib/career/resultAvailability.ts',
        },
        outdir: directory,
        outExtension: { '.js': '.mjs' },
        bundle: true,
        format: 'esm',
        platform: 'node',
    });
    catalog = await import(pathToFileURL(resolve(directory, 'catalog.mjs')).href);
    career = await import(pathToFileURL(resolve(directory, 'career.mjs')).href);
});

after(async () => {
    await rm(directory, { recursive: true, force: true });
});

test('allowedOrigin accepts only allowlisted list paths and falls back otherwise', () => {
    const allowed = ['/umamusume', '/database/trainees'];
    assert.equal(catalog.allowedOrigin('/umamusume/special-week?from=/database/trainees', allowed, '/umamusume'), '/database/trainees');
    assert.equal(catalog.allowedOrigin('/umamusume/special-week?from=/umamusume', allowed, '/database/trainees'), '/umamusume');
    assert.equal(catalog.allowedOrigin('/umamusume/special-week?from=https://evil.example', allowed, '/umamusume'), '/umamusume');
    assert.equal(catalog.allowedOrigin('/umamusume/special-week?from=//evil.example', allowed, '/umamusume'), '/umamusume');
    assert.equal(catalog.allowedOrigin('/umamusume/special-week', allowed, '/umamusume'), '/umamusume');
});

test('returnHref keeps the applied list query and drops only the from marker', () => {
    const allowed = ['/support-cards', '/database/supports'];
    assert.equal(
        catalog.returnHref('/support-cards/1?rarity=SSR&page=2&from=/database/supports', allowed, '/support-cards'),
        '/database/supports?rarity=SSR&page=2',
    );
    assert.equal(
        catalog.returnHref('/support-cards/1?from=/support-cards', allowed, '/database/supports'),
        '/support-cards',
    );
    assert.equal(
        catalog.returnHref('/support-cards/1?rarity=SSR&from=https://evil.example', allowed, '/support-cards'),
        '/support-cards?rarity=SSR',
    );
});

test('detailHrefWithOrigin carries the list query and sets the allowlisted origin', () => {
    assert.equal(
        catalog.detailHrefWithOrigin('/adapter/9', '/database/races?sort=distance&direction=desc&page=2', '/database/races'),
        '/adapter/9?sort=distance&direction=desc&page=2&from=%2Fdatabase%2Fraces',
    );
    assert.equal(
        catalog.detailHrefWithOrigin('/umamusume/special-week', '/umamusume', '/umamusume'),
        '/umamusume/special-week?from=%2Fumamusume',
    );
});

test('result availability is one shared rule for the three run states', () => {
    assert.equal(career.careerHasEnded('Completed'), true);
    assert.equal(career.careerHasEnded('Retired'), true);
    assert.equal(career.careerHasEnded('Active'), false);
    assert.equal(career.careerResultAvailable('Active'), false);
    assert.equal(career.careerResultAvailable('Completed'), true);
    assert.equal(career.careerResultAvailable(undefined), true);
    assert.equal(career.RESULT_UNAVAILABLE_REASON, 'Available when the career is completed');
});
