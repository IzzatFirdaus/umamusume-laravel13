import { startPerformanceLoad } from './frontend-rescue.mjs';
// Run from a private checkout after npm run build. No web server, PHP, or Playwright test config.
import { prepare, probe, task } from './frontend-workflows.mjs';
import { fixture, routes, status } from './frontend-lab-fixtures.mjs';
import { cockpit, training } from './frontend-lab-career.mjs';
import { setupJourney } from './frontend-lab-setup.mjs';
import { chromium } from 'playwright';
import { createHash } from 'node:crypto';
import { existsSync, readFileSync, mkdirSync, mkdtempSync, writeFileSync, realpathSync } from 'node:fs';
import { resolve } from 'node:path';
import { checkPreferences, compareEntries } from './preferences-evidence.mjs';

const hash = (bytes) => createHash('sha256').update(bytes).digest('hex');
const origin = 'http://127.0.0.1:4179';
const build = resolve('public/build');
if (realpathSync(build) !== build) throw Error('Shared build path');
const bytes = readFileSync(build + '/manifest.json');
const manifest = JSON.parse(bytes);
const entry = (key) => '/build/' + manifest[key].file;
const css = [
    entry('resources/css/app.css'),
    ...(manifest['resources/js/spa.ts'].css ?? []).map((x) => '/build/' + x),
];
const lab = resolve('.scratch-uma/lab');
mkdirSync(lab, { recursive: true });
const output = mkdtempSync(resolve(lab, 'run-' + Date.now() + '-'));
console.log(output);
function html(component, mode, theme, accent, url) {
    const props = fixture(component, mode, theme, accent, url);
    if (process.argv.includes('--recovery')) props.preferencesRevision = props.app.preferencesRevision = 'lab-7';
    const payload = JSON.stringify({
        ...(task === 'retry-performance' ? { rescuedProps: ['performance'] } : {}),
        ...(task === 'load-performance' ? { deferredProps: { 'cockpit-secondary': ['performance'] } } : {}),
        component,
        props,
        url,
        version: 'lab',
        clearHistory: false,
        encryptHistory: false,
    }).replaceAll('<', '\\u003c');
    return `<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    ${css.map((path) => `<link rel="stylesheet" href="${path}">`).join('')}
    <script type="module" src="${entry('resources/js/spa.ts')}"></script></head>
    <body class="app-backdrop min-h-screen bg-page text-ink"><script type="application/json" data-page="app">${payload}</script>
    <div id="app"></div></body></html>`;
}

// These stricter checks apply to this complete synthetic option set, not partial offline snapshots.
function verifyGrid(s) {
    const issues = checkPreferences(s);
    const cap = s.inner <= 480 ? 1 : s.mode === 'compact' ? 2 : s.mode === 'wide' && s.width >= 1280 ? 4 : 3;
    const expected = Math.max(1, Math.min(cap, Math.floor((s.inner + 10) / 230)));
    if (s.columns !== expected || s.tiles.length !== 11) issues.push('accent capacity');
    if (s.themeColumns !== (s.themeWidth >= 352 ? 2 : 1)) issues.push('theme capacity');
    if (s.clipped.length) issues.push('clipped label');
    if (s.accentGap !== '10px' || s.rects.some((r) => r.height < 44)) issues.push('tile spacing or target');
    let x = s.left;
    for (const card of s.cards) {
        if (Math.abs(card.x - x) > 1) issues.push(card.id + ' horizontal placement');
        x = card.right + s.gap;
        if (x >= s.left + s.width) x = s.left;
    }
    return issues;
}

// Return the synthetic write as the server would, preserving omitted readings.
// A fresh clone per viewport prevents a prior test from supplying the next rank.
function acceptTeam(team, body) {
    team.team_motto = body.team_motto;
    if ('team_rank' in body) team.rank = team.stored_rank = body.team_rank;
    for (const [key, outcome] of Object.entries(body.preseason_rounds)) {
        const round = Number(key);
        const existing = team.preseason_rounds.find(row => row.round === round);
        if (existing) existing.outcome = outcome;
        else team.preseason_rounds.push({round, outcome});
    }
    return team;
}

async function exercise(page, component, width, mode, issues, name) {
    page.setDefaultTimeout(3000);
    const checks = [];
    if (component === 'Career/SkillsPlanner' && process.argv.includes('--hint-edit')) {
        const url = routes[component][0];
        await page.getByText('Build target and recorded skills', { exact: true }).click();
        const hint = page.getByLabel('Hint level for Fixture Skill');
        await hint.evaluate(el => el.scrollIntoView({ block: 'center' }));
        for (const refuse of [true, false]) {
            await page.route(origin + url, async route => {
                const request = route.request();
                const entry = request.postDataJSON().skills[0];
                checks.push({ refuse, entry });
                if (request.method() !== 'POST' || entry.status !== 'Suggested' || entry.hint_level !== null ||
                    entry.previous_hint !== 1 || !entry.hint_only || 'current_level' in entry || 'turn_acquired' in entry)
                    issues.push('hint payload');
                const props = structuredClone(fixture(component, mode, 'light', null, url));
                if (refuse) props.errors.skills = 'Skill changed. Refresh the planner.';
                else props.groups[0].rows[0].recorded = { status: 'Suggested', hint_level: null, current_level: null, turn: null };
                return route.fulfill({ headers: { 'X-Inertia': 'true' }, json: { component, props, url, version: 'lab' } });
            }, { times: 1 });
            await Promise.all([page.waitForResponse(r => r.url() === origin + url && r.request().method() === 'POST'), hint.selectOption('')]);
            await page.waitForFunction(() => !document.querySelector('select[aria-label^="Hint level for"]').disabled);
            await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
            if (await hint.inputValue() !== (refuse ? '1' : '') ||
                await page.getByRole('alert').filter({hasText:'Skill changed.'}).count() !== Number(refuse))
                issues.push('hint response');
            await page.screenshot({ path: output + '/' + name + '-hint-' + refuse + '.png' });
        }
        return checks;
    }
    if (component === 'Career/TeamEdit' && process.argv.includes('--round-state')) {
        const url = routes[component][0];
        const team = structuredClone(routes[component][1].team);
        await page.getByText('Team state form', { exact: true }).click();
        const round = n => page.locator('#preseason_round_' + n);
        const values = () => page.locator('select[id^="preseason_round_"]').evaluateAll(es => es.map(e => e.value));
        const snapshot = async key => {
            await round(2).evaluate(el => el.scrollIntoView({ block: 'center' }));
            checks.push({ key, values: await values() });
            await page.screenshot({ path: output + '/' + name + '-' + key + '.png' });
        };
        await snapshot('initial');
        if ((await values()).join('|') !== 'WIN||UNKNOWN|LOSS') {
            issues.push('absent and explicitly unknown rounds conflated');
            return checks;
        }
        await round(2).selectOption('WIN');
        await round(2).selectOption('');
        const save = page.getByRole('button', { name: 'Save team state' });

        for (const stage of ['reverted', 'explicit', 'unchanged']) {
            if (stage === 'explicit') {
                await round(1).selectOption('UNKNOWN');
                await round(2).selectOption('UNKNOWN');
            }
            await page.locator('#team_motto').fill(stage);
            await page.route(origin + '/fixture', async route => {
                const request = route.request();
                const body = request.postDataJSON();
                checks.push({ stage, rounds: body.preseason_rounds });
                const expected = stage === 'explicit' ? { 1: null, 2: null } : {};
                if (request.method() !== 'PUT' || 'team_rank' in body ||
                    JSON.stringify(body.preseason_rounds) !== JSON.stringify(expected)) issues.push('round payload ' + stage);
                if (body.team_motto !== stage) issues.push('motto payload ' + stage);
                const props = fixture(component, mode, 'light', null, url);
                props.team = acceptTeam(team, body);
                return route.fulfill({ headers: { 'X-Inertia': 'true' }, json: { component, props, url, version: 'lab' } });
            }, { times: 1 });
            await page.evaluate(() => {
                window.teamFinished = false;
                document.addEventListener('inertia:finish', () => { window.teamFinished = true; }, { once: true });
            });
            await Promise.all([page.waitForResponse(r => r.url() === origin + '/fixture'), save.click()]);
            await page.waitForFunction(() => window.teamFinished);
            await page.waitForFunction(expected => document.querySelector('#team_motto').value === expected &&
                Array.from(document.querySelectorAll('button')).some(el => el.textContent.trim() === 'Save team state' && !el.disabled), stage);
            await page.getByText('Saved.', { exact: true }).waitFor();
        }
        await snapshot('confirmed');
        if ((await values()).join('|') !== 'UNKNOWN|UNKNOWN|UNKNOWN|LOSS') issues.push('stored outcome drift');
        return checks;
    }
    if (component === 'Career/TeamEdit' && process.argv.includes('--team-state')) {
        const url = routes[component][0];
        const team = structuredClone(routes[component][1].team);
        await page.getByText('Team state form', { exact: true }).click();
        await page.locator('#team_motto').fill('Synthetic');
        const rank = page.locator('#team_rank');
        const save = page.getByRole('button', { name: 'Save team state' });
        await rank.evaluate(el => el.scrollIntoView({ block: 'center' }));
        await page.screenshot({ path: output + '/' + name + '-rank.png' });
        for (const manual of [false, true]) {
            if (manual) {
                await rank.selectOption('S+');
                await page.locator('#preseason_round_2').selectOption('LOSS');
            }
            await page.route(origin + '/fixture', async route => {
                const request = route.request();
                const body = request.postDataJSON();
                checks.push({ manual, body });
                if (request.method() !== 'PUT' || body.team_motto !== 'Synthetic' ||
                    (manual ? body.team_rank !== 'S+' || body.preseason_rounds[2] !== 'LOSS' : 'team_rank' in body)
                    || Object.keys(body.preseason_rounds).length !== Number(manual)) issues.push('rank or round leakage');
                const props = fixture(component, mode, 'light', null, url);
                props.team = acceptTeam(team, body);
                return route.fulfill({ headers: { 'X-Inertia': 'true' }, json: { component, props, url, version: 'lab' } });
            }, { times: 1 });
            await page.evaluate(() => {
                window.teamFinished = false;
                document.addEventListener('inertia:finish', () => { window.teamFinished = true; }, { once: true });
            });
            await Promise.all([page.waitForResponse(r => r.url() === origin + '/fixture'), save.click()]);
            await page.waitForFunction(() => window.teamFinished);
            await page.getByText('Saved.', { exact: true }).waitFor();
            if (await page.locator('#team_motto').inputValue() !== 'Synthetic' ||
                await rank.inputValue() !== (manual ? 'S+' : '') ||
                await page.locator('#preseason_round_2').inputValue() !== (manual ? 'LOSS' : ''))
                issues.push('team response drift');
        }
        return checks;
    }
    if (component === 'Career/ScenarioDetail' && process.argv.includes('--boards')) {
        const panel = page.locator('[data-region=scenario-panels]');
        const shop = routes[component][1].scenario.shop;
        const expected = shop ? 'Speed Notepad' : 'Fixture Academy Long Team Name';
        if (!(await panel.innerText()).includes(expected)) issues.push('missing board data');
        if (!shop && !((await panel.innerText()).includes("facility level 3") &&
            (await panel.locator("[aria-current=step]").innerText()).includes("C"))) issues.push("rank identity");
        if (shop) {
            const rotation = await panel.locator('p').first().innerText();
            checks.push({rotation});
            if (!rotation.includes('Shop rotation · 6 turns') || !rotation.includes('Reset countdown not recorded'))
                issues.push('missing rotation or countdown');
            const item = page.locator('#purchase-item');
            await item.fill('Vita 20');
            await item.press('Tab');
            if (!await page.locator("#purchase-cost").evaluate(el => el === document.activeElement)) issues.push("purchase focus");
            checks.push({ item:await item.inputValue(), focus:await page.evaluate(() => document.activeElement.id) });
            await page.screenshot({ path:output + '/' + name + '-item.png' });
        }
    }
    if (process.argv.includes('--text')) {
        const bar = page.getByLabel('Primary mobile');
        for (const size of [100, 150, 200]) {
            await page.evaluate(size => {
                window.scrollTo(0, 0);
                document.documentElement.style.fontSize = size + '%';
            }, size);
            const stem = output + '/' + name + '-' + size;
            await page.screenshot({ path: stem + '.png' });
            const nav = await bar.evaluate(el => {
                const labels = [...el.querySelectorAll(':scope > a, summary')].map(item => {
                    const range = document.createRange();
                    range.selectNodeContents(item);
                    const box = range.getBoundingClientRect();
                    return [item.innerText, box.left, box.right, box.top, box.bottom, item.offsetHeight];
                });
                return { labels, height: el.offsetHeight, width: document.documentElement.scrollWidth };
            });
            if (nav.width > width || nav.labels.some((a, i) => a[1] < 0 || a[2] > width || a[5] < 44 ||
                nav.labels.slice(i+1).some(b => b[1] < a[2] && b[2] > a[1] && b[3] < a[4] && b[4] > a[3])))
                issues.push('navigation or width ' + size);
            const more = bar.locator('summary');
            await more.press('Enter');
            const menu = bar.locator('details[open] ul');
            await menu.waitFor();
            await page.evaluate(() => new Promise(done => requestAnimationFrame(() => requestAnimationFrame(done))));
            const bounds = await menu.boundingBox();
            const top = (await bar.boundingBox()).y;
            if (bounds.y < 0 || bounds.y + bounds.height > top + 1) issues.push('menu overlay ' + size);
            await page.screenshot({ path: stem + '-more.png' });
            await more.press('Escape');
            await page.waitForFunction(() => document.activeElement.matches('details:not([open]) > summary'));
            const choice = page.locator('[data-prefs-section=layout] input:checked');
            await choice.press(size === 200 ? 'ArrowLeft' : 'ArrowRight');
            let reached = false;
            const tabs = [];
            for (let i = 0; i < 48 && !reached; i++) {
                await page.keyboard.press('Tab');
                const focus = await page.evaluate(async () => {
                    await new Promise(done => requestAnimationFrame(() => requestAnimationFrame(done)));
                    const e = document.activeElement;
                    const target = e.closest('label') || e;
                    const box = target.getBoundingClientRect();
                    const hit = document.elementFromPoint(box.x + box.width/2, box.y + box.height/2);
                    return {chrome:e === document.body, id:e.id, name:target.innerText.slice(0,40), visible:target.contains(hit),
                        save:e.matches('button[form=preferences-form]')};
                });
                if (focus.chrome) continue;
                tabs.push(focus);
                if (!focus.visible) issues.push('hidden focus ' + size + ' ' + focus.name);
                reached = focus.save;
            }
            checks.push({size, nav, bounds, tabs});
            if (!reached) issues.push('save unreachable ' + size);
        }
        return checks;
    }

    if (process.argv.includes('--journey'))
        return [await setupJourney(page, origin, output + '/' + name, issues)];
    if (component === 'Preferences/Edit' && process.argv.includes('--recovery')) {
        const save = page.locator('button[form=preferences-form]');
        const layout = page.locator('[data-prefs-section=layout] input:checked');
        const url = routes[component][0];
        let requests = 0;
        if (await save.isEnabled()) issues.push('pristine save');
        const original = await layout.inputValue();
        await layout.press('ArrowRight');
        const draft = await layout.inputValue();
        for (const [index, failure] of ['reverted', 'validation', 'http', 'stale', 'retry'].entries()) {
            let release;
            const gate = new Promise(resolve => { release = resolve; });
            await page.route(origin + url, async route => {
                const request = route.request();
                if (request.method() !== 'PUT') return route.fallback();
                requests++;
                const headers = request.headers();
                if (headers['x-trainerdesk-preferences-baseline'] !== 'lab-7') issues.push('lost revision');
                const props = fixture(component, failure === 'retry' ? draft : mode, 'light', null, url);
                const revision = failure === 'retry' ? 'lab-8' : 'lab-7';
                props.preferencesRevision = props.app.preferencesRevision = revision;
                if (failure === 'validation' || failure === 'reverted') props.errors['settings.dashboard_layout'] = 'Fixture refusal. Check the layout.';
                else props.flash = {
                    preferencesOutcome: 'committed',
                    status: 'Preferences saved.',
                    preferencesSavedRevision: revision,
                    appearanceReadId: headers['x-trainerdesk-preferences-request'],
                };
                await gate;
                if (failure === 'http') return route.fulfill({ status: 503, body: 'Unavailable' });
                return route.fulfill({
                    headers: { 'X-Inertia': 'true' },
                    json: {component, props, url, version:'lab', clearHistory:false, encryptHistory:false},
                });
            }, {times:1});
            const started = page.waitForRequest(r => r.method() === 'PUT');
            await save.click();
            await started;
            try {
                if (await save.isEnabled()) issues.push('pending save');
                const pending = await save.locator('..').getByRole('status').innerText();
                if (pending !== 'Saving' || (await save.innerText()) !== 'Save changes'
                    || await page.locator('#preferences-errors').count() || await page.getByText(/Fixture refusal/).count())
                    issues.push('ambiguous pending state ' + failure);
                if (failure === 'reverted') await layout.press('ArrowLeft');
                await page.locator('#preferences-form').evaluate(form => form.requestSubmit());
                await page.screenshot({path: output + '/' + name + '-' + failure + '-pending.png'});
            } finally {
                release();
            }
            await page.locator('#preferences-form[aria-busy=false]').waitFor();
            const alert = page.locator('#preferences-errors');
            const message = await alert.count() ? await alert.innerText() : '';
            const focus = await page.evaluate(() => document.activeElement.id);
            const retained = await layout.inputValue();
            const announced = await page.getByText('Preferences saved.', { exact: true }).isVisible();
            if (announced !== (failure === 'retry')) issues.push('uncorrelated or missing confirmation');
            checks.push({failure, requests, message, focus, retained, disabled: await save.isDisabled()});
            if (requests !== index + 1 || retained !== (failure === 'reverted' ? original : draft)) issues.push('request count or draft');
            if (failure === 'reverted') {
                const status = await save.locator('..').getByRole('status').innerText();
                checks.push({ revertedStatus: status });
                if (!message.includes('Fixture refusal') || status !== 'Save unconfirmed') issues.push('reverted draft refusal announcement');
            }
            if (failure === 'validation' && (!message.includes('Fixture refusal') || focus !== 'field-settings_dashboard_layout_standard')) issues.push('missing field error');
            if (failure === 'http' && (!message.includes('server did not confirm') || message.includes('Fixture refusal') || focus !== 'preferences-errors')) issues.push('http refusal');
            if (failure === 'stale' && (!message.includes('could not be confirmed') || focus !== 'preferences-errors')) issues.push('stale receipt');
            if (failure === 'retry' && (message || await save.isEnabled())) issues.push('retry not acknowledged');
            await page.screenshot({path: output + '/' + name + '-' + failure + '.png'});
            if (failure === 'reverted') await layout.press('ArrowRight');
        }
        return checks;
    }
    if (component === 'Support/Builder' && process.argv.includes('--deck-focus')) {
        // Use native Tab scrolling. A locator click or scrollIntoView would hide the regression.
        const slots = page.locator('section[aria-labelledby="deck-slots-heading"] ul');
        const buttons = slots.getByRole('button', { disabled: false });
        const count = await buttons.count();
        if (count !== 18) issues.push('expected three enabled controls per empty slot');
        await page.getByRole('link', { name: 'Back to cockpit', exact: true }).focus();
        for (let i = 0; i < count; i++) {
            await page.keyboard.press('Tab');
            const probe = await buttons.nth(i).evaluate(async button => {
                await new Promise(done => requestAnimationFrame(() => requestAnimationFrame(done)));
                const rect = button.getBoundingClientRect();
                const x = rect.left + rect.width / 2;
                const visible = [rect.top + 2, rect.top + rect.height / 2, rect.bottom - 2]
                    .map(y => button.contains(document.elementFromPoint(x, y)));
                return { focused: document.activeElement === button, visible };
            });
            checks.push({ index: i, ...probe });
            if (!probe.focused || !probe.visible.every(Boolean)) issues.push('deck focus ' + i);
        }
        return checks;
    }
    if (component === 'Support/Builder' && process.argv.includes('--deck')) {
        const level = page.getByLabel('Level for Slot 1');
        const save = page.getByRole('button', { name: 'Save and exit' });
        const equip = page.getByRole('button', { name: /Equip to.*Two/ });
        await level.fill('35');
        await page.locator('summary').filter({hasText:'Choose a card'}).press('Enter');
        const url = routes[component][0];
        for (const attempt of ['failure', 'retry']) {
            let release;
            const gate = new Promise(resolve => { release = resolve; });
            await page.route(origin + url + '?*', async route => {
                const request = route.request();
                const target = new URL(request.url());
                if (request.method() !== 'GET' || target.searchParams.get('deck[1]') !== '2')
                    issues.push('replacement request');
                await gate;
                if (attempt === 'failure') return route.abort('connectionreset');
                const props = structuredClone(fixture(component, mode, 'light', null, url));
                Object.assign(props.slots[0], { selected: '2', card: props.picker.page.data[1], card_level: null });
                return route.fulfill({
                    headers: { 'X-Inertia': 'true' },
                    json: { component, props, url: url + target.search, version: 'lab', clearHistory: false, encryptHistory: false },
                });
            }, { times: 1 });
            await equip.press('Enter');
            try {
                await page.getByText('Loading cards…').waitFor();
                checks.push({attempt, pending: await level.inputValue(), disabled: await save.isDisabled()});
                if (await save.isEnabled() || await level.inputValue() !== '35') issues.push('pending replacement');
            } finally {
                release();
            }
            await page.getByText('Loading cards…').waitFor({state: 'hidden'});
            await page.evaluate(() => new Promise(done => requestAnimationFrame(() => requestAnimationFrame(done))));
            const alert = await page.locator('[role=alert]').allInnerTexts();
            const focus = await page.evaluate(() => document.activeElement.id);
            const value = await level.inputValue();
            checks.push({attempt, value, alert, focus});
            if (attempt === 'failure' && (value !== '35' || !alert.length || focus !== 'deck-visit-error'))
                issues.push('lost level or error');
            if (attempt === 'retry' && (value || alert.length || focus !== 'deck-slot-1' || !await save.isEnabled()))
                issues.push('retry');
            await page.screenshot({path: output + '/' + name + '-' + attempt + '.png', fullPage:true});
        }
        // Keep the target visit outstanding while Equip supersedes it.
        let releaseTarget;
        const waitTarget = new Promise(resolve => { releaseTarget = resolve; });
        await page.route(origin + url + '?*', async route => {
            const target = new URL(route.request().url());
            if (!target.searchParams.has('deck[2]')) {
                await waitTarget;
                return route.abort();
            }
            const props = structuredClone(fixture(component, mode, 'light', null, url));
            Object.assign(props.slots[0], { selected:'2', card:props.picker.page.data[1], card_level:null });
            Object.assign(props.slots[1], { selected:'1', card:props.picker.page.data[0] });
            props.picker.fillingSlot = 2;
            if (target.searchParams.get('deck[2]') !== '1' || target.searchParams.get('deck[1]') !== '2')
                issues.push('lost slot identity');
            return route.fulfill({
                headers: { 'X-Inertia': 'true' },
                json: { component, props, url:url + target.search, version:'lab', clearHistory:false, encryptHistory:false },
            });
        });
        try {
            await page.getByRole('button', {name:'Choose a card for Slot 2'}).press('Enter');
            await page.getByText('Loading cards…').waitFor();
            await page.getByRole('button', {name:/Equip to Slot 2.*One/}).press('Enter');
            await page.waitForFunction(() => document.activeElement.id === 'deck-slot-2');
            checks.push({ immediateEquip: await page.locator('#deck-slot-2').innerText() });
            if (!checks.at(-1).immediateEquip.includes('Fixture Card One')) issues.push('rapid replacement');
        } finally {
            releaseTarget();
        }
    }
    if (component === 'Career/EventDecision') {
        await page.locator('summary').filter({ hasText: 'Where this event' }).press('Enter');
        await page.locator('select[name=event_type]').selectOption('support');
        await page.locator('input[name=source_name]').fill('Fixture event');
        const radios = page.locator('[name=known_choice]');
        await radios.first().focus();
        await page.keyboard.press('Space');
        await page.keyboard.press('ArrowDown');
        const choice = await page.locator('input[name=choice_label]').inputValue();
        if (choice !== 'Second option' || !await radios.last().isChecked())
            issues.push('choice');
        checks.push({ choice, radioCount: await radios.count() });
        await page.screenshot({ path: output + '/' + name + '-choice.png' });
        await page.locator('input[name=source_name]').fill('New event');
        await page.locator('input[name=source_name]').evaluate(e => e.scrollIntoView({ block: 'center' }));
        await page.screenshot({ path: output + '/' + name + '-renamed.png' });
        checks.push({
            retained: await page.locator('input[name=choice_label]').inputValue(),
            radioCount: await radios.count(),
            submit: await page.locator('button[type=submit]').first().isEnabled(),
        });
        await page.locator('input[name=choice_label]').fill('Manual option');
        if (checks[1].retained || checks[1].submit)
            issues.push('stale event choice');
        await page.locator('input[name=source_name]').fill('Edited again');
        if (await page.locator('input[name=choice_label]').inputValue() !== 'Manual option')
            issues.push('lost manual choice');
    }
    if (component === 'Career/Cockpit') {
        const mood = routes[component][1].header.mood;
        const expected = { GREAT: '↑ +20%', GOOD: '↑ +10%', NORMAL: '→ 0%', BAD: '↓ -10%', AWFUL: '↓ -20%' };
        const bar = await page.locator('[data-shell-topbar]').boundingBox();
        checks.push({ bar });
        if (width === 320 && bar.height > 150)
            issues.push('stacked career path');
        const matrix = page.locator('table[aria-labelledby=career-objectives-heading]');
        if (mood) {
            const snapshot = await matrix.ariaSnapshot();
            const valid = await matrix.evaluate(table => [...table.tBodies].every(body =>
                [...body.querySelectorAll('td')].every(cell => cell.headers ===
                    body.querySelector('th[scope=rowgroup]')?.id + ' ' + table.tHead.rows[0].cells[cell.cellIndex].id)));
            checks.push({snapshot, valid});
            if (!valid || !snapshot.includes('rowheader') || !snapshot.includes('columnheader')) issues.push('objective headers');
        }
        const text = await page.locator('body').innerText();
        checks.push({ mood, reading: text.match(/Mood [A-Z]+ [↑→↓] [+-]?\d+%/)?.[0] ?? null });
        if (mood && !text.includes('Mood ' + mood + ' ' + expected[mood]))
            issues.push('wrong mood');
        if (mood && !text.includes('Train Speed this turn'))
            issues.push('missing primary');
    }
    if (component === 'Career/TrainingDetail') {
        const picks = page.locator('input[name=pick]');
        const active = () => page.evaluate(() => document.activeElement.getAttribute('aria-label') || document.activeElement.id);
        await picks.first().press('Space');
        const space = await active();
        await page.keyboard.press('ArrowDown');
        const down = await active();
        await page.keyboard.press('ArrowDown');
        const twice = await active();
        checks.push({space, down, twice});
        if (space !== 'Speed training' || down !== 'Stamina training' || twice !== 'Power training')
            issues.push('radio focus');
        // Native selection precedes Vue's tile update. Capture only when both agree.
        await page.locator('label.bg-green-tint input[name=pick][aria-label="Power training"]:checked').waitFor();
        await page.evaluate(() => new Promise(done => requestAnimationFrame(() => requestAnimationFrame(done))));
        await page.screenshot({ path: output + '/' + name + '-arrows.png', animations:'disabled' });

        let prompts = 0;
        page.on('dialog', async dialog => {
            prompts++;
            await dialog.dismiss();
        });
        const rest = page.getByRole('radio', { name: 'Rest', exact: true });
        await rest.press('Space');
        await rest.press('ArrowDown');
        const wrapped = await picks.first().isChecked();
        if (prompts || !wrapped) issues.push('arrow navigated');
        const race = page.getByRole('button', { name: /^Race/ });
        await race.press('Enter');
        const restored = await race.evaluate(el => el === document.activeElement);
        checks.push({wrapped, prompts, restored});
        if (!restored) issues.push('race focus');
        if (prompts !== 1 || !await picks.first().isChecked()) issues.push('race cancellation');
        await page.screenshot({ path: output + '/' + name + '-cancel.png' });
        await page.locator('#training-record-heading').focus();
        const comparison = page.getByText('Compare disciplines', { exact: true });
        await page.keyboard.press('2');
        if (!await page.locator('#training-record-heading').evaluate(el => el === document.activeElement))
            issues.push('training choice focus');
        await comparison.press('Enter');
        const open = await comparison.evaluate(el => el.parentElement.open);
        checks.push({ open });
        if (!open)
            issues.push('comparison Enter');
        await page.screenshot({ path: output + '/' + name + '-compare.png' });
        await page.locator('#training-record-heading').press('Enter');
        const invalid = await page.evaluate(() => document.activeElement.matches('input:invalid'));
        checks.push({invalid});
        if (!invalid) issues.push('shortcut bypassed required fields');
        if (process.argv.includes('--turn-recovery')) {
            const form = page.locator('#training-record-form');
            const save = form.locator('button[type=submit]');
            const url = routes[component][0];
            const totals = await form.locator('input:required:not(#turn-turn)').all();
            for (const [i, field] of totals.entries()) await field.fill(String(310 + i));
            const speed = form.locator('#turn-speed');
            let requests = 0;
            for (const [index, step] of ['first', 'second', 'uncertain'].entries()) {
                const gate = Promise.withResolvers();
                await page.route(origin + training.write.action, async route => {
                    requests++;
                    const posted = route.request().postDataJSON();
                    if (route.request().method() !== 'POST' || Number(posted.speed) !== 300 + index)
                        issues.push('turn payload');
                    await gate.promise;
                    if (step === 'uncertain' && process.argv.includes('--turn-reset')) return route.abort('connectionreset');
                    if (step === 'uncertain') return route.fulfill({status:503, body:'Fixture unavailable'});
                    const props = fixture(component, mode, width === 320 ? 'dark' : 'light', null, url);
                    props.errors.speed = 'Fixture ' + step;
                    return route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url,version:'lab'}});
                }, {times:1});
                await speed.fill(String(300 + index));
                try {
                    await Promise.all([page.waitForRequest(r => r.method() === 'POST'), save.click()]);
                    if (await save.isEnabled()) issues.push('recording not guarded');
                } finally { gate.resolve(); }
                const notice = step === 'uncertain' ? page.locator('main [role=alert]').first()
                    : form.locator('[role=alert][tabindex]').filter({hasText:'Fixture ' + step});
                await page.waitForFunction(() => !document.querySelector('#training-record-form button[type=submit]').disabled);
                await notice.waitFor();
                const focused = await notice.evaluate(el => el === document.activeElement);
                const message = await notice.innerText();
                const description = await speed.evaluate(el => document.getElementById(el.getAttribute('aria-describedby'))?.textContent);
                checks.push({step, focused, message, requests, description});
                if (step !== 'uncertain' && description !== 'Fixture ' + step) issues.push('missing field association');
                if (!focused || await speed.inputValue() !== String(300 + index) || requests !== index + 1)
                    issues.push(step + ' focus or retention');
                if (step === 'uncertain' && (await page.locator('main [role=alert]').count() !== 1 ||
                    !message.includes('Check') || message.includes('Nothing was saved'))) issues.push('unconfirmed write certainty');
                await page.screenshot({path:output + '/' + name + '-' + step + '.png'});
            }
            const snapshot = () => form.locator('input[required]').evaluateAll(fields =>
                fields.map(el => [el.id, el.value]));
            const before = await snapshot();
            await page.reload();
            await form.waitFor();
            const after = await snapshot();
            checks.push({before, after});
            if (before.length !== 6 || new Set(before.map(([, value]) => value)).size !== 6 || JSON.stringify(before) !== JSON.stringify(after) ||
                await speed.inputValue() !== '302' || requests !== 3) issues.push('draft totals on reload');
        }
    }
    if (component === 'Preferences/Edit') {
        await page.locator('[data-prefs-section=layout] input:checked').focus();
        await page.keyboard.press('ArrowRight');
        if (
            (await page.locator('.prefs-bento').getAttribute('data-prefs-layout')) !== mode ||
            (await page.locator('[data-prefs-section=layout] input:checked').inputValue()) === mode ||
            !(await page.getByRole('button', { name: 'Save changes', exact: true }).isEnabled())
        )
            issues.push('draft layout');
        for (const section of ['theme', 'accents', 'dashboard']) {
            await page.keyboard.press('Tab');
            await page.evaluate(
                () => new Promise((done) => requestAnimationFrame(() => requestAnimationFrame(() => done()))),
            );
            const focus = await page.evaluate(() => {
                const e = document.activeElement,
                    box = e.getBoundingClientRect();
                const bar = document.querySelector('nav[aria-label="Primary mobile"]').getBoundingClientRect();
                const style = getComputedStyle(e);
                const ring = parseFloat(style.outlineWidth) + parseFloat(style.outlineOffset);
                return {
                    section: e.closest('section')?.dataset.prefsSection,
                    outline: style.outlineStyle,
                    rect: box.toJSON(),
                    label: e.closest('label')?.getBoundingClientRect().toJSON(),
                    ring,
                    visible:
                        box.top >= ring &&
                        box.bottom + ring <= (bar.height ? bar.top : innerHeight) &&
                        e.matches(':focus-visible'),
                };
            });
            checks.push(focus);
            if (
                focus.section !== section ||
                !focus.visible ||
                focus.outline === 'none' ||
                focus.label.width < 44 ||
                focus.label.height < 44
            )
                issues.push(section + ' focus');
            if (
                !focus.visible ||
                (section === 'accents' && width === 1536 && mode === 'wide') ||
                (section === 'dashboard' && width === 1280 && mode === 'compact')
            )
                await page.screenshot({ path: output + '/' + name + '-focus.png' });
        }
        const before = await page.locator('[data-accent-state]').textContent();
        await page.locator('#settings_character_accent_special-week').check();
        if (before !== (await page.locator('[data-accent-state]').textContent())) issues.push('draft accent');
        await page.locator('input[name=theme][value=dreamers-dawn]').check();
        if (!(await page.getByText(/Saving this theme turns character accents off/).isVisible()))
            issues.push('standalone notice');
        checks.push('draft controls exercised');
    }
    if (component === 'Dashboard') {
        const collapsed = process.argv.includes('--matched') && width === 1440;
        const collapse = page.getByRole('button', { name: 'Collapse navigation' });
        const expand = page.getByRole('button', { name: 'Expand navigation' });
        await (collapsed ? expand : collapse).click();
        await (collapsed ? collapse : expand).click();
        checks.push('rail toggle');
    }
    if (component === 'Help' && width === 390) {
        const more = page.getByLabel('Primary mobile').getByText('More', { exact: true });
        await more.click();
        await page.getByLabel('Primary mobile').locator('details[open] ul').waitFor({ state: 'visible' });
        await page.screenshot({ path: output + '/' + name + '-more.png' });

        await page.keyboard.press('Escape');
        await page.evaluate(
            () => new Promise((done) => requestAnimationFrame(() => requestAnimationFrame(() => done()))),
        );

        if (!(await more.evaluate((e) => !e.parentElement.open && document.activeElement === e)))
            issues.push('mobile escape');
        checks.push('mobile disclosure');
    }
    if (component === 'Career/BuildTarget') {
        const picker = page.getByPlaceholder('Search and add skills…');
        await picker.fill('Fixture');
        await page.getByRole('option').filter({ hasText: 'Fixture Skill' }).first().click();
        const remove = page.getByRole('button', { name: 'Remove Fixture Skill' });
        await remove.scrollIntoViewIfNeeded();
        const rect = await remove.boundingBox();
        checks.push({ remove: rect });
        if (rect.width < 44 || rect.height < 44) issues.push('small remove');
        if ((await picker.getAttribute('aria-expanded')) !== 'false') issues.push('reopened picker');
        await page.screenshot({ path: output + '/' + name + '-choice.png' });
        await remove.click();
        if (await remove.count()) issues.push('remove skill');
    }
    if (component === 'Career/SkillsPlanner') {
        if (process.argv.includes('--eligibility')) {
            const eligible = page.getByRole('checkbox', { name: 'Plan Fixture Skill' });
            if (!await eligible.isEnabled()) issues.push('available blocked');
            for (const status of ['Suggested', 'Acquired']) {
                const control = page.getByRole('checkbox', { name: 'Plan ' + status + ' fixture' });
                if (!await control.isDisabled()) issues.push(status + ' selectable');
            }
            await eligible.evaluate(el => el.scrollIntoView({ block: 'center' }));
            await page.screenshot({ path: output + '/' + name + '-eligibility.png' });
            await page.getByText('Build target and recorded skills', { exact: true }).click();
            const url = routes[component][0];
            const prices = page.getByRole('list', { name: 'Priced skills this run has not acquired' });
            await prices.evaluate(el => el.scrollIntoView({ block: 'center' }));
            if (!(await prices.innerText()).includes('270 SP')) issues.push('base cost shown');
            await page.screenshot({ path: output + '/' + name + '-cost.png' });
            if (!/1 priced skill not yet acquired costs 270 SP/.test((await prices.locator('..').innerText()).replace(/\s+/g, ' ')))
                issues.push('singular purchasable');
            const recommended = page.locator('[aria-labelledby="skills-recommended-heading"]');
            if (!/1 recommended skill costs 270 SP/.test((await recommended.innerText()).replace(/\s+/g, ' ')))
                issues.push('singular recommendation');
            await recommended.evaluate(el => el.scrollIntoView({ block: 'center' }));
            await page.screenshot({ path: output + '/' + name + '-wording.png' });
            const refusal = 'Skill status changed. Refresh before adding it.';
            await page.route(origin + url, async route => {
                if (!route.request().postDataJSON().skills[0].add_only) issues.push('unguarded add');
                const props = fixture(component, mode, 'light', null, url);
                props.errors['skills.0.skill_id'] = refusal;
                await route.fulfill({ headers: { 'X-Inertia': 'true' }, json: { component, props, url, version: 'lab' } });
            }, { times: 1 });
            const add = page.getByRole('button', { name: 'Add recommendation to plan' });
            await Promise.all([page.waitForResponse(r => r.url() === origin + url), add.click()]);
            await page.waitForFunction(() => !document.body.innerText.includes('Adding…'));
            const panel = page.locator('[aria-labelledby="skills-recommended-heading"]');
            if (await eligible.isChecked() || !await panel.getByRole('alert').filter({ hasText: refusal }).count())
                issues.push('refused recommendation');
            await add.evaluate(el => el.scrollIntoView({ block: 'center' }));
            await page.screenshot({ path: output + '/' + name + '-recommend.png' });
            return checks;
        }
        const columns = await page.getByRole('columnheader').count();
        const rows = await page.getByRole('rowheader').count();
        if (columns !== 10 || rows !== 6 || await page.getByRole('columnheader', {name:'' ,exact: true}).count())
            issues.push('table associations');
        const tables = await page.getByRole('table').evaluateAll(items => items.map(table => ({
            name: document.getElementById(table.getAttribute('aria-labelledby'))?.textContent.trim(),
            labels: [...table.tHead.rows[0].cells].map(c => c.scope === 'col' && c.textContent.trim()),
            rows: [...table.tBodies[0].rows].map(r => ({
                cells: r.cells.length, label: r.querySelector('th[scope=row]')?.textContent.trim(),
                skill: r.querySelector('th[scope=row] b')?.textContent.trim(),
                action: r.querySelector('input[type=checkbox]')?.getAttribute('aria-label'),
            })),
        })));
        if (tables.length !== 2 || tables[0].name !== 'Skills' || tables.some(t => !t.name || t.labels.some(l => !l) ||
            t.rows.some(r => r.cells !== t.labels.length || !r.label ||
                (t.name === 'Skills' && (!r.skill || r.action !== 'Plan ' + r.skill))))) issues.push('table relationships');
        checks.push({columns, rows, tables});
        const plan = page.getByRole('checkbox', { name: 'Plan Fixture Skill' });
        const learn = page.getByRole('button', { name: 'Learn planned skills' });
        const budget = page.locator('section[aria-labelledby="skills-budget-heading"]');
        const quoteUrl = origin + '/training-runs/7/skills/quote?*';
        let quotes = 0;
        await page.route(quoteUrl, async (route) => {
            const request = route.request();
            if (request.method() !== 'GET' || new URL(request.url()).searchParams.getAll('skill_ids[]').join() !== '1') {
                issues.push('incorrect checked selection');
                return route.abort();
            }
            quotes++;
            return route.fulfill({ json: { skill_ids: [1], available: 650, total: 270, remaining: 380, refusal: null } });
        });
        await plan.check();
        await budget.getByText('380', { exact: true }).waitFor({ timeout: 5000 });
        if (quotes !== 1 || !await learn.isEnabled() || !await budget.getByText('270', { exact: true }).isVisible())
            issues.push('checked purchase quote');
        if (process.argv.includes('--purchase')) {
            const url = routes[component][0];
            const action = budget.getByRole('button');
            const message = 'Purchase refused. Remove a skill and check your available Skill Points.';
            const post = async (refuse) => {

                const release = Promise.withResolvers();
                await page.route(origin + url, async (route) => {
                    const request = route.request();
                    const row = request.postDataJSON().skills[0];
                    if (request.method() !== 'POST' || row.skill_id !== 1 || row.purchase !== true)
                        issues.push('wrong purchase');
                    await release.promise;
                    const props = fixture(component, mode, 'light', null, url);
                    if (refuse) props.errors['skills.0.skill_id'] = message;
                    return route.fulfill({
                        headers: { 'X-Inertia': 'true' },
                        json: { component, props, url, version: 'lab' },
                    });
                }, { times: 1 });
                await action.evaluate(el => el.scrollIntoView({ block: 'center' }));
                try {
                    await Promise.all([
                        page.waitForRequest(r => r.url() === origin + url && r.method() === 'POST'),
                        learn.click(),
                    ]);
                    await budget.getByRole('button', { name: 'Learning…' }).waitFor();
                    if (!await action.isDisabled() || !await plan.isDisabled() ||
                        !await page.getByRole('button', { name: 'Clear plan' }).isDisabled() ||
                        await page.locator('button:enabled').filter({ hasText: 'Add recommendation to plan' }).count())
                        issues.push('editable plan during purchase');
                } finally {
                    release.resolve();
                }
            };
            await post(true);
            const alert = page.getByRole('alert').filter({ hasText: message });
            await alert.waitFor();
            await budget.getByText('380', { exact: true }).waitFor();
            await page.screenshot({ path: output + '/' + name + '-refused.png' });
            const error = await alert.boundingBox();
            const button = await action.boundingBox();
            const height = page.viewportSize().height;
            checks.push({ button, error, height });
            if (await page.getByRole('alert').count() !== 1 ||
                await action.getAttribute('aria-describedby') !== await alert.getAttribute('id') ||
                !await alert.evaluate(el => {
                    const r = el.getBoundingClientRect();
                    return el.contains(document.elementFromPoint(r.x + 8, r.bottom - 6));
                }) ||
                await budget.getByRole('alert').filter({ hasText: message }).count() !== 1 ||
                error.y < button.y + button.height - 1 || error.y - button.y - button.height > 24 ||
                button.y < 0 || error.y + error.height > height || !await plan.isChecked() ||
                await page.evaluate(() => document.documentElement.scrollWidth > innerWidth))
                issues.push('purchase refusal outside action context');
            await post(false);
            await page.getByText('No skill planned', { exact: true }).waitFor();
            if (await alert.count() || await plan.isChecked()) issues.push('purchase recovery');
            // A negative quote disables the action before a purchase can be posted.
            await page.route(quoteUrl, route => route.fulfill({
                json: { skill_ids: [1], available: 100, total: 270, remaining: -170, refusal: null },
            }), { times: 1 });
            await plan.check();
            await budget.getByText('Not enough Skill Points.').waitFor();
            if (!await action.isDisabled()) issues.push('overspend enabled');
            await plan.uncheck();

            // Never infer a successful debit or a safe retry from a lost response.
            await plan.check();
            await budget.getByText('380', { exact: true }).waitFor();
            await page.route(origin + url, route => route.abort('connectionreset'), { times: 1 });
            await learn.click();
            const unknown = budget.getByRole('alert').filter({ hasText: 'Purchase not confirmed' });
            await unknown.waitFor();
            await page.screenshot({ path: output + '/' + name + '-network.png' });
            if (!await plan.isChecked() || await page.getByRole('alert').count() !== 1)
                issues.push('lost plan or duplicate announcement');
            await plan.uncheck();
            if (await unknown.count()) issues.push('obsolete purchase warning');
            checks.push('insufficient budget, lost response and changed plan');
            return checks;
        }
        await plan.uncheck();
        if (await learn.isEnabled() || !await budget.getByText('350', { exact: true }).isVisible())
            issues.push('priority budget restoration');
        checks.push({ quotes });
        const picker = page.getByPlaceholder('Search and add a skill…');
        await picker.fill('Second');
        const option = page.getByRole('option').filter({ hasText: 'Second Skill' }).first();
        const rect = await option.boundingBox();
        checks.push({ option: rect });
        if (rect.height < 44) issues.push('small skill option');
        await option.click();
        const submit = page.getByRole('button', { name: 'Add to run' });
        if (
            !(await page.getByText('Selected: Second Skill', { exact: true }).isVisible()) ||
            !(await page.locator('[data-picked-skill]').evaluate((e) => e.nextElementSibling?.type === 'submit'))
        )
            issues.push('missing selected name');
        if (!(await submit.isEnabled())) issues.push('selection lost');
        if ((await picker.getAttribute('aria-expanded')) !== 'false') issues.push('reopened picker');
        await page.screenshot({ path: output + '/' + name + '-choice.png' });
        await picker.fill('another');
        if (await page.locator('[data-picked-skill]').innerText()) issues.push('stale name');
        if (await submit.isEnabled()) issues.push('stale selection');
    }
    if (component === 'Veterans/Index') {
        const summary = page.locator('main details summary').first();
        await summary.click();
        await summary.click();
        checks.push('disclosure toggle');
    }
    return checks;
}

async function render(browser, component, mode, width, height, theme = 'light', collapsed = false, accent = null, zoom = null) {
    const url = routes[component][0];
    // Use a new, private Chromium profile for each native zoom level. No CSS or device scale emulation.
    const profile=zoom?mkdtempSync(resolve(lab,'zoom-')):null;
    if(profile){
        mkdirSync(profile+'/Default');
        writeFileSync(profile+'/Default/Preferences',JSON.stringify({
            partition:{default_zoom_level:{x:Math.log(zoom)/Math.log(1.2)}},
        }));
    }
    const context = profile ? await chromium.launchPersistentContext(profile,{
        executablePath:process.env.CHROMIUM,viewport:null,args:['--window-size='+width+','+height],
        serviceWorkers:'block',colorScheme:'dark',reducedMotion:'reduce',
    }) : await browser.newContext({
        viewport: { width, height },
        hasTouch: process.argv.includes('--summary'),
        serviceWorkers: 'block',
        colorScheme: 'dark',
        reducedMotion: 'reduce',
    });
    try {
        const errors = [],
            assets = {},
            responses = {},
            received = [];
        await context.routeWebSocket('**/*', (ws) => {
            errors.push('socket');
            ws.close();
        });
        await context.route('**/*', (route) => {
            const req = route.request();
            const u = new URL(req.url());
            const path = u.pathname;
            if (u.origin === origin && req.method() === 'GET') {
                if (u.pathname + u.search === url && req.isNavigationRequest())
                    return route.fulfill({
                        contentType: 'text/html',
                        body: html(component, mode, theme, accent, url),
                        headers: {
                            'Content-Security-Policy':
                                "default-src 'none'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; form-action 'none'",
                        },
                    });
                if (path === '/api/v1/telemetry/status') return route.fulfill({ json: status });
                if (/^\/build\/assets\/[\w.-]+\.(js|css|webp|png|woff2)$/.test(path)) {
                    const file = resolve('public' + path);
                    if (existsSync(file) && realpathSync(file) === file) {
                        assets[path] = hash(readFileSync(file));
                        return route.fulfill({
                            path: file,
                            ...(path.endsWith('.css') ? { contentType: 'text/css; charset=utf-8' } : {}),
                        });
                    }
                }
            }
            errors.push('blocked ' + path);
            return route.abort();
        });
        const page = await context.newPage();
        if (process.argv.includes('--forced')) await page.emulateMedia({
            forcedColors:'active', colorScheme:theme === 'light' ? 'light' : 'dark', reducedMotion:'reduce',
        });
        page.on('pageerror', (e) => errors.push(e.message));
        page.on('console', (m) => {
            if (m.type() === 'error') errors.push(m.text());
        });
        page.on('response', (r) => {
            const path = new URL(r.url()).pathname;
            if (assets[path])
                received.push(
                    r.body().then((b) => {
                        responses[path] = hash(b);
                        if (responses[path] !== assets[path]) errors.push('bytes ' + path);
                    }),
                );
        });
        if (collapsed) await page.addInitScript(() => localStorage.setItem('trainer-desk.nav-rail', 'compact'));
        const loadPerformance = task === 'load-performance' ? await startPerformanceLoad(page, origin + url, component, url) : null;
        await page.goto(origin + url);
        await page.waitForSelector('h1', { timeout: 6000 }).catch(async (e) => {
            console.log(errors, Object.keys(assets), await page.locator('body').innerText());
            throw e;
        });
        await page.evaluate(() => document.fonts.ready);
        const name = [component.replaceAll('/', '-'), mode, width, theme || 'os', collapsed ? 'rail' : 'open',
            ...(process.argv.includes('--forced') ? ['forced'] : []),
            ...(zoom ? ['zoom'+zoom] : []),
            ...(process.argv.includes('--edges') && accent ? [accent] : [])].join(
            '-',
        );
        const inspect = () =>
            page.evaluate(() => {
                const box = (e) => e.getBoundingClientRect().toJSON();
                const over = (e) => e.scrollWidth > e.clientWidth;
                const grid = (e) =>
                    getComputedStyle(e)
                        .gridTemplateColumns.split(' ')
                        .map(parseFloat)
                        .filter((n) => n > 0);
                const form = document.querySelector('.prefs-bento');
                const common = {
                    viewport: [innerWidth, innerHeight],
                    overflow: over(document.documentElement),
                    appearance: { ...document.documentElement.dataset },
                    mode: document.querySelector('[data-dashboard-root]')?.dataset.layout,
                    heading: box(document.querySelector('h1')),
                };
                const wizard = document.querySelector('.wizard-hrow');
                if (wizard) {
                    common.wizard = {
                        row: box(wizard),
                        title: box(wizard.firstElementChild),
                        actions: box(wizard.lastElementChild),
                        chips: [...wizard.querySelectorAll('.step')].map(box),
                        current: wizard.querySelector('[aria-current=step]')?.textContent,
                    };
                }
                if (!form) return common;
                const group = (key) =>
                    form.querySelector('[data-prefs-section="' + key + '"] > [role=radiogroup]');
                const a = group('accents');
                return {
                    ...common,
                    mode: form.dataset.prefsLayout,
                    left: box(form).left,
                    width: box(form).width,
                    tracks: grid(form).length,
                    outer: grid(form),
                    gap: parseFloat(getComputedStyle(form).columnGap),
                    cards: [...form.querySelectorAll(':scope > section')].map((e) => ({
                        ...box(e),
                        id: e.dataset.prefsSection,
                        overflow: over(e),
                    })),
                    inner: box(a).width,
                    columns: grid(a).length,
                    accentGap: getComputedStyle(a).columnGap,
                    themeWidth: box(group('theme')).width,
                    themeColumns: grid(group('theme')).length,
                    tiles: [...a.children].map((e) => box(e).width),
                    rects: [...a.children].map(box),
                    clipped: [...form.querySelectorAll('label,button,label span')]
                        .filter((e) => !e.classList.contains('sr-only') && e.clientWidth && over(e))
                        .map((e) => [e.tagName, e.className, e.clientWidth, e.scrollWidth]),
                };
            });
        const state = await inspect();
        const pref = component === 'Preferences/Edit';
        const issues = pref ? verifyGrid(state) : [];
        const probes = [];
        if (process.argv.includes('--states') || component === 'Career/Snapshot/Review') {
            const { inspectAccess } = await import('./frontend-access.mjs');
            state.access = await inspectAccess(page,component,issues);
        }
        if (zoom) {
            const scale = await page.evaluate(() => ({ dpr: devicePixelRatio, css: [innerWidth, innerHeight] }));
            if (scale.dpr !== zoom) issues.push('native zoom mismatch');
            // Full-page Playwright captures may clip the right side at native magnification.
            // Capture the actual visible surface independently without a CSS-pixel clip.
            const session = await context.newCDPSession(page);
            try {
                const capture = await session.send('Page.captureScreenshot', { format: 'png' });
                const bytes = Buffer.from(capture.data, 'base64');
                writeFileSync(output + '/' + name + '-viewport.png', bytes);
                Object.assign(state, { zoom, ...scale, raster: [bytes.readUInt32BE(16), bytes.readUInt32BE(20)] });
            } finally {
                await session.detach();
            }
        }
        if (pref && (process.argv.includes('--pref-study')||process.argv.includes('--study-depth'))) {
            const { study } = await import('./preferences-study.mjs');
            probes.push(...await study(page, output + '/' + name));
        }
        if (
            (pref || (component === 'Dashboard' && process.argv.includes('--matched'))) &&
            (state.mode !== mode ||
                state.appearance.theme !== (theme ?? 'dark') ||
                (state.appearance.characterAccent ?? null) !==
                    (['eva01', 'dreamers-dawn'].includes(theme) ? null : accent))
        )
            issues.push('appearance or layout mismatch');
        if (pref && width === 1920 && mode === 'wide') {
            for (const w of [
                387, 388, 389, 515, 516, 517, 715, 716, 717, 759, 760, 761, 1279, 1280, 1281, 1425, 1426, 1427,
            ]) {
                await page.locator('.prefs-bento-shell').evaluate((e, w) => (e.style.width = w + 'px'), w);
                await page.waitForFunction(
                    (w) =>
                        Math.abs(document.querySelector('.prefs-bento').getBoundingClientRect().width - w) < 0.1,
                    w,
                    { timeout: 2000 },
                );
                if ([1279, 1280].includes(w))
                    await page
                        .locator('[data-prefs-section=accents]')
                        .screenshot({ path: output + '/accent-' + w + '.png' });
                const s = await inspect();
                probes.push({ ...s, issues: verifyGrid(s) });
            }
            await page.locator('.prefs-bento-shell').evaluate((e) => e.style.removeProperty('width'));
            await page.waitForFunction(
                (w) => document.querySelector('.prefs-bento').getBoundingClientRect().width === w,
                state.width,
                { timeout: 2000 },
            );
        }
        await page.evaluate(() => window.scrollTo(0, 0));
        await page.screenshot({ path: output + '/' + name + '.png', fullPage: true, animations: 'disabled' });
        if (state.wizard) {
            const { row, title, actions, chips, current } = state.wizard;
            if (!current || chips.length !== 6 || chips.some((c) => c.height < 44)) issues.push('setup steps');
            if (
                Math.abs(title.top - row.top) > 1 ||
                title.width < row.width * 0.3 ||
                (title.right > actions.left && title.bottom > actions.top + 1)
            )
                issues.push('constrained wizard heading');
        }

        if (component === 'Career/DeckSelect' && process.argv.includes('--summary')) {
            const deck = page.locator('details[aria-labelledby="deck-summary-heading"]');
            const summary = deck.locator(':scope > summary');
            await summary.press('Enter');
            await summary.evaluate(el => el.scrollIntoView({ block: 'start' }));
            const expand = deck.getByRole('button', { name: 'Expand all card sections' });
            const collapse = deck.getByRole('button', { name: 'Collapse all card sections' });
            const cards = deck.locator('details[aria-labelledby^="deck-ladder-"]');
            const controls = await Promise.all([expand.boundingBox(), collapse.boundingBox()]);
            probes.push({ controls, issues: [] });
            if (controls.some(box => !box || box.width < 44 || box.height < 44))
                issues.push('small disclosure control');
            if (await deck.locator('summary :is(button,select)').count()) issues.push('nested controls');
            await page.screenshot({ path: output + '/' + name + '-summary.png' });
            await expand.click();
            if (await deck.locator('details[aria-labelledby^="deck-ladder-"][open]').count() !== 2) issues.push('expand both');
            await page.screenshot({ path: output + '/' + name + '-expanded.png' });
            if (await page.evaluate(() => document.documentElement.scrollWidth > innerWidth))
                issues.push('expanded ladder overflow');
            const first = cards.first();
            const region = first.getByRole('region', { name: /values by level, scrollable/ });
            if (width === 320) {
                await region.press('ArrowRight');
                await page.waitForFunction(() => document.querySelector('[aria-label$="values by level, scrollable"]').scrollLeft > 0);
                if (await page.evaluate(() => scrollX !== 0)) issues.push('page scrolled with ladder');
            }
            const tier = first.getByRole('combobox');
            await tier.selectOption('1');
            if (await first.locator('thead th:visible').count() !== 2) issues.push('tier selection');
            await first.locator('summary').first().press('Enter');
            await expand.press('Space');
            if (await deck.locator('details[aria-labelledby^="deck-ladder-"][open]').count() !== 2) issues.push('restore after manual close');
            await collapse.tap();
            if (await deck.locator('details[aria-labelledby^="deck-ladder-"][open]').count()) issues.push('touch collapse');
            await expand.tap();
            if (await deck.locator('details[aria-labelledby^="deck-ladder-"][open]').count() !== 2) issues.push('touch expand');
            await collapse.press('Enter');
            if (await deck.locator('details[aria-labelledby^="deck-ladder-"][open]').count() || !await collapse.evaluate(el =>
                el.matches(':focus-visible') && getComputedStyle(el).outlineStyle !== 'none'))
                issues.push('keyboard collapse or focus');
            await expand.press('Enter');
            if (await tier.inputValue() !== '1' || await deck.locator('details[aria-labelledby^="deck-ladder-"][open]').count() !== 2)
                issues.push('tier lost on reopen');
            if (process.argv.includes('--slot-overlap')) {
                const url = routes[component][0];
                const one = page.locator('#deck-slot-1');
                const two = page.locator('#deck-slot-2');
                const remove = two.getByRole('button', { name: /not equipped/ });
                const rent = one.getByRole('button', { name: 'Rented', exact: true });
                const own = one.getByRole('button', { name: 'Owned', exact: true });
                const status = page.locator('[role=status]').filter({hasText:/slot [12]/i});
                const gate = Promise.withResolvers();
                const writes = [];
                const started = Promise.withResolvers();
                await page.route(origin + url + '**', async route => {
                    const request = route.request();
                    if (request.method() !== 'PUT') return route.fallback();
                    const {deck: body} = request.postDataJSON();
                    writes.push([body[1], body[2]]);
                    const props = structuredClone(fixture(component, mode, 'light', null, url));
                    // Fourth request returns HTTP success with the previous ownership.
                    props.slots[0].ownership = writes.length === 4 ? 'OWNED' : body[1].ownership;
                    if (!body[2].support_card_id)
                        Object.assign(props.slots[1], {card:null, selected:'', ownership:null, card_level:null});
                    started.resolve();
                    await gate.promise;
                    await route.fulfill({headers:{'X-Inertia':'true'}, json:{component,props,url,version:'lab'}});
                });
                try {
                    await rent.press('Enter');
                    await started.promise;
                    await one.evaluate(el => el.scrollIntoView({block:'center'}));
                    await page.screenshot({path:output + '/' + name + '-pending.png'});
                    if (!await remove.isDisabled() || !await own.isDisabled() || !await one.getByRole('spinbutton').isDisabled())
                        issues.push('conflicting deck edits enabled');
                    if (!/Saving slot 1/.test((await status.allTextContents()).join(''))) issues.push('missing pending announcement');
                    await remove.evaluate(button => button.click());
                    await page.waitForFunction(() => document.readyState === 'complete');
                } finally { gate.resolve(); }
                const confirmations = [];
                for (const [i, id, button] of [[1,1,null],[2,2,remove],[3,1,own]]) {
                    if (button) await button.tap();
                    const confirmed = await page.waitForFunction(n => document.activeElement.id === 'deck-slot-' + n,
                        id, {timeout:2500}).catch(() => null);
                    if (!confirmed || writes.length !== i) { issues.push('lost slot focus or superseded write ' + i); break; }
                    confirmations.push((await status.allTextContents()).join(''));
                    if (!confirmations.at(-1).includes('Slot ' + id + ' saved')) issues.push('missing confirmation ' + i);
                    const [a,b] = writes.at(-1);
                    if (Number(a.support_card_id) !== 1 || Number(a.card_level) !== 30 || a.ownership !== (i === 3 ? 'OWNED' : 'RENTED')
                        || (i === 1 ? Number(b.support_card_id) !== 2 || Number(b.card_level) !== 30 || b.ownership !== 'OWNED'
                            : b.support_card_id || b.card_level || b.ownership || await remove.count()))
                        issues.push('incorrect subsequent payload ' + i);
                }
                if (writes.length === 3 && confirmations.length === 3) {
                    await Promise.all([page.waitForResponse(r => r.request().method() === 'PUT'), rent.press('Enter')]);
                    await page.waitForFunction(() => !document.querySelector('#deck-slot-1 button').disabled);
                    await one.evaluate(el => el.scrollIntoView({block:'center'}));
                    await page.screenshot({path:output + '/' + name + '-unconfirmed.png'});
                    if (!await one.getByRole('alert').count() || (await status.allTextContents()).join('').includes('saved'))
                        issues.push('contradictory receipt accepted');
                    await own.tap();
                    await page.waitForFunction(() => document.activeElement.id === 'deck-slot-1');
                    if (writes.length !== 5 || writes[4][1].support_card_id || await one.getByRole('alert').count())
                        issues.push('recovery after contradiction');
                }
                probes.push({writes, confirmations, issues: []});
            }
            if (process.argv.includes('--slot-writes')) {
                const url = routes[component][0];
                const slot = page.locator('#deck-slot-1');
                const level = slot.getByRole('spinbutton');
                const owned = slot.getByRole('button', { name: 'Owned', exact: true });
                const rented = slot.getByRole('button', { name: 'Rented', exact: true });
                const remove = slot.getByRole('button', { name: /not equipped/ });
                const sibling = page.locator('#deck-slot-2').getByRole('button', { name: 'Owned', exact: true });
                for (const step of ['rent-refused', 'sibling', 'remove-refused', 'rent', 'remove']) {
                    const clearing = step.startsWith('remove');
                    const refuse = step.endsWith('refused');
                    const control = clearing ? remove : step === 'sibling' ? sibling : rented;
                    const gate = Promise.withResolvers();
                    await page.route(origin + url + '**', async route => {
                        const request = route.request();
                        const pick = request.postDataJSON().deck[1];
                        if (request.method() !== 'PUT' || (clearing
                            ? pick.support_card_id || pick.card_level || pick.ownership
                            : Number(pick.support_card_id) !== 1 || Number(pick.card_level) !== 30 ||
                              pick.ownership !== (step === 'sibling' ? 'OWNED' : 'RENTED')))
                            issues.push(step + ' submitted state');
                        const props = structuredClone(fixture(component, mode, 'light', null, url));
                        if (refuse) props.errors['deck.1.' + (clearing ? 'support_card_id' : 'ownership')] = 'Fixture ' + step;
                        if (step === 'rent') props.slots[0].ownership = 'RENTED';
                        if (step === 'remove') Object.assign(props.slots[0], { card: null, selected: '', card_level: null, ownership: null });
                        await gate.promise;
                        await route.fulfill({headers:{'X-Inertia':'true'}, json:{component,props,url,version:'lab'}});
                    }, { times: 1 });
                    const done = page.waitForResponse(r => r.request().method() === 'PUT');
                    try {
                        await Promise.all([page.waitForRequest(r => r.method() === 'PUT'), refuse ? control.press('Enter') : control.tap()]);
                        if (await level.inputValue() !== '30') issues.push(step + ' pending level');
                    } finally { gate.resolve(); }
                    await done;
                    if (refuse) await slot.getByText('Fixture ' + step).waitFor();
                    else await page.waitForFunction(id => document.activeElement.id === id, step === 'sibling' ? 'deck-slot-2' : 'deck-slot-1');
                    if (step === 'remove') {
                        if (await level.count() || await remove.count()) issues.push('removal not confirmed');
                    } else if (await level.inputValue() !== '30' || await owned.getAttribute('aria-pressed') !== String(step !== 'rent')
                        || await rented.getAttribute('aria-pressed') !== String(step === 'rent')) issues.push(step + ' result');
                    await slot.evaluate(el => el.scrollIntoView({block:'center'}));
                    await page.screenshot({path: output + '/' + name + '-' + step + '.png'});
                }
            }
            if (process.argv.includes('--replace-card')) {
                const url = routes[component][0];
                const row = page.locator('#deck-slot-1');
                const other = cards.nth(1).getByRole('combobox');
                await other.selectOption('2');
                const replace = row.getByRole('button', { name: /Replace/ });
                for (const refuse of [true, false]) {
                    const gate = Promise.withResolvers();
                    await page.route(origin + url + '**', async route => {
                        const request = route.request();
                        const props = structuredClone(fixture(component, mode, 'light', null, url));
                        if (request.method() === 'PUT') {
                            const pick = request.postDataJSON().deck[1];
                            if (Number(pick.support_card_id) !== 3 || pick.card_level) issues.push('wrong replacement');
                            await gate.promise;
                            if (refuse) props.errors['deck.1.support_card_id'] = 'Fixture rejection';
                            else {
                                const slot = props.slots[0];
                                Object.assign(slot.card, { id: 3, name: 'Replacement', ladder: slot.card.ladder.slice(0, 1) });
                                Object.assign(slot, { selected: '3', card_level: null });
                            }
                        }
                        return route.fulfill({headers:{'X-Inertia':'true'}, json:{component,props,url,version:'lab'}});
                    }, { times: 2 });
                    const response = method => page.waitForResponse(r => r.url().startsWith(origin + url) && r.request().method() === method);
                    await Promise.all([response('GET'), refuse ? replace.press('Enter') : replace.tap()]);
                    const equip = page.getByRole('dialog').getByRole('button', { name: 'Equip', exact: true });
                    const done = response('PUT');
                    try {
                        await Promise.all([page.waitForRequest(r => r.method() === 'PUT'), refuse ? equip.press('Enter') : equip.tap()]);
                        if (await row.getByRole('spinbutton').inputValue() !== '30' || await tier.inputValue() !== '1' || !(await first.textContent()).includes('Fixture Card 1'))
                            issues.push('pending identity');
                    } finally { gate.resolve(); }
                    await done;
                    if (refuse) {
                        await row.getByRole('alert').waitFor();
                        if (!await row.evaluate(el => el.contains(document.activeElement)) ||
                            await row.getByRole('status').filter({hasText:'saved'}).count()) issues.push('replacement refusal focus or status');
                        await row.evaluate(el => el.scrollIntoView({block:'center'}));
                        await page.screenshot({path: output + '/' + name + '-rejected.png'});
                        if (await tier.inputValue() !== '1' || await row.getByRole('spinbutton').inputValue() !== '30')
                            issues.push('refusal lost slot');
                    } else {
                        await row.getByText('Replacement', {exact:true}).first().waitFor();
                        const focus = await page.evaluate(() => document.activeElement.id);
                        const value = await tier.inputValue();
                        const headers = await first.locator('thead th:visible').count();
                        probes.push({focus, value, headers, issues:[]});
                        if (focus !== 'deck-slot-1' || value !== '' || headers !== 2 || !await tier.isDisabled())
                            issues.push('stale tier or focus');
                        await first.evaluate(el => el.scrollIntoView({block:'center'}));
                        await page.screenshot({path: output + '/' + name + '-replacement.png'});
                    }
                    if (await other.inputValue() !== '2' || await deck.locator('details[aria-labelledby^="deck-ladder-"][open]').count() !== 2 ||
                        await page.evaluate(() => document.documentElement.scrollWidth > innerWidth))
                        issues.push('sibling, disclosure or reflow');
                }
            }

        }
        if (process.argv.includes('--axe')) {
            await page.evaluate(readFileSync('node_modules/axe-core/axe.min.js', 'utf8'));
            const audit = await page.evaluate(async () => {
                const result = await window.axe.run({
                    runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'] },
                });
                return {
                    violations: result.violations.map((v) => [v.id, v.nodes.map((n) => n.target)]),
                    incomplete: result.incomplete.map((v) => v.id),
                    tableTargets: result.incomplete.filter(v => v.id === 'th-has-data-cells')
                        .flatMap(v => v.nodes.map(n => n.target)),
                };
            });
            writeFileSync(output + '/' + name + '.axe.json', JSON.stringify(audit));
            if (audit.violations.length) issues.push('axe');
        }
        if (pref && width === 1920 && mode === 'wide') {
            // Enlarged text and CSS zoom are diagnostic stressors, not browser UI zoom.
            for (const [property, value] of [
                ['font-size', '20px'],
                ['zoom', '2'],
            ]) {
                await page.evaluate(
                    ([p, v]) => document.documentElement.style.setProperty(p, v),
                    [property, value],
                );
                // Wait for style invalidation and container queries to settle before reading boxes.
                await page.waitForFunction(
                    ([p, v]) => {
                        const root = getComputedStyle(document.documentElement);
                        const gap = getComputedStyle(document.querySelector('.prefs-bento')).columnGap;
                        return root.getPropertyValue(p) === v && gap === (p === 'zoom' ? '14px' : '17.5px');
                    },
                    [property, value],
                    { timeout: 4000 },
                );
                await page.evaluate(
                    () =>
                        new Promise((resolve) =>
                            requestAnimationFrame(() => requestAnimationFrame(() => resolve())),
                        ),
                );
                const scaled = await inspect();
                const failures = [];
                if (
                    scaled.overflow ||
                    scaled.clipped.length ||
                    scaled.tiles.some((t) => t < Math.min(scaled.inner, property === 'zoom' ? 440 : 275) - 0.05)
                )
                    failures.push('scaled reflow');
                probes.push({ ...scaled, property, value, issues: failures });
                await page.screenshot({ path: output + '/' + name + '-' + property + '.png', fullPage: true });
                await page.evaluate((p) => document.documentElement.style.removeProperty(p), property);
                await page.waitForFunction(
                    (w) =>
                        document.querySelector('.prefs-bento').getBoundingClientRect().width === w &&
                        getComputedStyle(document.documentElement).fontSize === '16px',
                    state.width,
                    { timeout: 4000 },
                );
            }
        }
        if (process.argv.includes('--edges')) {
            const stem = output + '/' + name + '-' + (accent ?? 'none');
            if (theme === 'light') {
                const bar = page.locator('[data-shell-topbar]').first();
                const stripe = await bar.evaluate(el => {
                    const s = getComputedStyle(el);
                    return [s.borderBottomWidth, s.borderBottomColor, s.backgroundColor];
                });
                if (stripe[0] !== '2px' || state.appearance.characterAccent !== accent) issues.push('stripe identity');
                await bar.screenshot({ path: stem + '.png' });
                probes.push({ accent, stripe, issues: [] });
                if (process.argv.includes('--stripe-options')) {
                    // Decision evidence only. Never change the stylesheet or the baseline capture.
                    const proposal = { 'special-week': '#8F2573', 'gold-ship': '#9C203A' }[accent];
                    const previous = await bar.evaluate((el, colour) => {
                        const value = el.style.borderBottomColor;
                        el.style.borderBottomColor = colour;
                        return value;
                    }, proposal);
                    await bar.screenshot({ path: stem + '-proposal.png', animations: 'disabled' });
                    // Optional comparison tolerating a one-code adverse shift on both sides.
                    const margin = { 'special-week': '#8C2471', 'gold-ship': '#991F39' }[accent];
                    await bar.evaluate((el, colour) => { el.style.borderBottomColor = colour; }, margin);
                    await bar.screenshot({ path: stem + '-margin.png', animations: 'disabled' });
                    await bar.evaluate((el, value) => { el.style.borderBottomColor = value; }, previous);
                }
            } else {
                const inset = component === 'Veterans/Index';
                const action = page.locator(inset ? '.primary-action-inset-border:visible' : '.primary-action-border:visible').first();
                await action.waitFor();
                if (state.appearance.theme !== 'dark' || state.appearance.characterAccent || !await action.isEnabled())
                    issues.push('wrong edge context');
                // Exercise the actual enabled control against each contract surface in isolation.
                // The backing is diagnostic. Never attribute these backgrounds to the unmodified page.
                await action.evaluate(el => {
                    const parent = el.parentElement;
                    parent.style.padding = '16px';
                    el.scrollIntoView({ block: 'center' });
                });
                for (const surface of ['page', 'panel', 'raised', 'sunken', 'brand-accent-soft']) {
                    await action.evaluate((el, token) => {
                        el.parentElement.style.backgroundColor = 'var(--color-' + token + ')';
                    }, surface);
                    for (const hover of [false, true]) {
                        if (hover) await action.hover();
                        else await page.mouse.move(0, 0);
                        await action.evaluate(el => {
                            getComputedStyle(el).backgroundColor;
                            return Promise.all(el.getAnimations().map(a => a.finished));
                        });
                        const probe = await action.evaluate(el => {
                            const s = getComputedStyle(el);
                            return { hovered: el.matches(':hover'), border: s.borderTop, shadow: s.boxShadow,
                                fill: s.backgroundColor, backing: getComputedStyle(el.parentElement).backgroundColor };
                        });
                        probes.push({ surface, hover, ...probe, issues: [] });
                        const rule = 'rgb(84, 126, 200)';
                        if (probe.hovered !== hover || (inset
                            ? !probe.shadow.includes(rule + ' 0px 0px 0px 1px inset')
                            : probe.border !== '1px solid ' + rule)) issues.push('missing edge ' + surface);
                        const r = await action.boundingBox();
                        await page.screenshot({ path: stem + '-' + surface + '-' + hover + '.png',
                            clip: { x: r.x - 6, y: r.y - 6, width: r.width + 12, height: r.height + 12 } });
                    }
                }
            }
        }
        const checks = loadPerformance ? await loadPerformance(issues, output, name) : process.argv.includes('--workflow')
            ? await probe({page,component,mode,theme,url,origin,issues,output,name,errors})
            : await exercise(page, component, width, mode, issues, name);
        await Promise.all(received);
        if (pref && process.argv.includes('--recovery')) {
            const http = errors.indexOf('Failed to load resource: the server responded with a status of 503 (Service Unavailable)');
            if (http !== -1) checks.push({ simulatedHttp: errors.splice(http, 1)[0] });
        }
        if ((component === 'Support/Builder' && process.argv.includes('--deck')) ||
            (component === 'Career/SkillsPlanner' && process.argv.includes('--purchase'))) {
            const reset = errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
            if (reset < 0) issues.push('missing simulated reset');
            else checks.push({ simulatedTransport: errors.splice(reset, 1)[0] });
        }
        if (process.argv.includes('--turn-recovery') && component === 'Career/TrainingDetail') {
            const expected = process.argv.includes('--turn-reset') ? 'net::ERR_CONNECTION_RESET'
                : 'the server responded with a status of 503 (Service Unavailable)';
            const unavailable = errors.indexOf('Failed to load resource: ' + expected);
            if (unavailable < 0) issues.push('missing simulated failure ' + expected);
            else checks.push({simulatedTransport: errors.splice(unavailable, 1)[0]});
        }
        for (const path of css) if (!responses[path]) issues.push('missing stylesheet ' + path);
        for (const probe of probes)
            if (probe.issues.length)
                issues.push(...probe.issues.map((issue) => (probe.property ?? probe.width) + ' ' + issue));
        if (state.overflow) issues.push('viewport overflow');
        if (pref) issues.push(...compareEntries(manifest, Object.keys(responses)));
        for (const key of [
            'resources/css/app.css',
            'resources/js/spa.ts',
            'resources/js/pages/' + component + '.vue',
        ]) {
            if (!responses[entry(key)]) issues.push('missing response ' + key);
        }
        console.log(name, issues, errors);
        writeFileSync(
            output + '/' + name + '.json',
            JSON.stringify({
                state,
                checks,
                issues,
                errors,
                assets: responses,
                probes,
                manifest: hash(bytes),
                browser: browser.version(),
            }),
        );

        if (issues.length || errors.length) process.exitCode = 1;
    } finally {
        await context.close();
    }
}
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM });
try {
    const pages = () => JSON.parse(readFileSync(new URL('./frontend-lab-pages.json', import.meta.url)));
    if(process.argv.includes('--study-depth')){
        for (const rail of [false,true]) await render(browser,'Preferences/Edit','standard',1600,1080,'dark',rail,'symboli-rudolf');
        for (const zoom of [1,2,4]) await render(browser,'Preferences/Edit','standard',1280,960,'dark',false,'symboli-rudolf',zoom);
    } else if (process.argv.includes('--pref-study')) {
        for (const [width,mode,theme,rail] of [
            [1920,'standard','light',false], [1440,'wide','dark',false], [1440,'wide','light',true],
            [1280,'compact','eva01',false], [390,'standard','dark',false], [320,'compact','light',false],
        ]) await render(browser, 'Preferences/Edit', mode, width, 1080, theme, rail, 'symboli-rudolf');
    } else if (process.argv.includes('--states') || process.argv.includes('--empty-snapshot')) {
        if (process.argv.includes('--empty-snapshot')) {
            const snapshot = pages()['Career/Snapshot/Review'];
            Object.assign(snapshot[1].fields[0],{state:'not_provided',display:'Not provided · Speed'});
            routes['Career/Snapshot/Review'] = snapshot;
        }
        for (const component of Object.keys(routes).filter(key => process.argv.includes('--states')
            ? routes[key][0].startsWith('/career/setup') : key === 'Career/Snapshot/Review')) {
            if (process.argv.includes('--states')) Object.assign(routes[component][1], {saved:[1,3], visited:[1,2,3,4]});
            if (process.argv.includes('--workflow-zoom')) {
                for (const zoom of [1,2,4]) await render(browser,component,'standard',1280,960,'dark',false,null,zoom);
            } else {
                for (const mode of process.argv.includes('--layouts') ? ['standard','wide','compact'] : ['standard'])
                    for (const width of [320,1280]) for (const theme of ['light','dark'])
                        await render(browser,component,mode,width,900,theme);
            }
        }
    } else if (process.argv.includes('--workflow')) {
        const component = prepare(pages());
        if (process.argv.includes('--preflight-matrix')) {
            if (component !== 'Career/Preflight') throw Error('Expected Preflight');
            for (const theme of ['light','dark','dreamers-dawn','eva01']) {
                for (const width of [1280,768,390,320]) {
                    await render(browser, component, 'standard', width, 900, theme);
                }
            }
        } else if (process.argv.includes('--workflow-zoom')) {
            for (const zoom of [1,2,4]) await render(browser,component,'standard',1280,960,'dark',false,null,zoom);
        } else {
            const narrow = component === 'Help' || process.argv.includes('history' + component.split('/')[1]);
            for (const width of narrow ? [320,390,1440] : [390,1440])
                await render(browser,component,'standard',width,900,width===1440?'light':'dark');
        }
    } else if (process.argv.includes('--hint-edit')) {
        Object.assign(routes['Career/SkillsPlanner'][1].groups[0].rows[0], {
            in_pool: true, hint_level: 1, recorded: { status: 'Available', turn: null, current_level: null, hint_level: 1 },
        });
        for (const [w, h] of [[320, 568], [390, 844], [1440, 900]])
            await render(browser, 'Career/SkillsPlanner', 'standard', w, h);
    } else if (process.argv.includes('--eligibility')) {
        const rows = routes['Career/SkillsPlanner'][1].groups[0].rows;
        const priced = routes['Career/SkillsPlanner'][1].purchasable;
        priced.rows = [{ ...priced.rows[0], sp_cost: 300, hint_adjusted_cost: 270 }];
        priced.total = 270;
        Object.assign(routes['Career/SkillsPlanner'][1].recommended, { rows: priced.rows, count: 1, total: 270 });
        for (const [id, status] of [[3, 'Suggested'], [4, 'Acquired']])
            rows.push({ ...rows[0], id, name: status + ' fixture', in_pool: id === 4,
                recorded: { status, turn: null, current_level: null, hint_level: null } });
        for (const [w, h] of [[320, 568], [390, 844], [1440, 900]])
            await render(browser, 'Career/SkillsPlanner', 'standard', w, h);
    } else if (process.argv.includes('--purchase')) {
        for (const [w, h] of [[320, 568], [390, 844], [1440, 900]])
            await render(browser, 'Career/SkillsPlanner', 'standard', w, h);
    } else if (process.argv.includes('--journey')) {
        for (const width of [320, 1440]) await render(browser, 'Career/ScenarioSelect', 'standard', width, 900);
    } else if (process.argv.includes('--text')) {
        for (const [w,h] of [[320,568],[390,844],[320,210]])
            await render(browser, 'Preferences/Edit', 'standard', w, h, h === 210 ? 'dark' : 'light');
    } else if (process.argv.includes('--round-state')) {
        for (const [w,h] of [[320,568],[390,844],[1440,900]]) {
            const entry = routes['Career/TeamEdit'] = pages()['Career/TeamEdit'];
            Object.assign(entry[1].run, { scenario_label: 'Unity Cup', umamusume_id: 1 });
            Object.assign(entry[1].team, { rank: 'B', stored_rank: null, preseason_rounds: [
                { round: 1, outcome: 'WIN' }, { round: 3, outcome: null }, { round: 4, outcome: 'LOSS' },
            ] });
            await render(browser, 'Career/TeamEdit', 'standard', w, h);
        }
    } else if (process.argv.includes('--team-state')) {
        const entry = routes['Career/TeamEdit'] = pages()['Career/TeamEdit'];
        Object.assign(entry[1].run, { scenario_label: 'Unity Cup', umamusume_id: 1 });
        Object.assign(entry[1].team, { rank: 'B', stored_rank: null, preseason_rounds: [{ round: 1, outcome: 'WIN' }] });
        for (const [w, h] of [[320, 568], [390, 844], [1440, 900]])
            await render(browser, 'Career/TeamEdit', 'standard', w, h);
    } else if (process.argv.includes('--boards')) {
        for (const [theme, label, panels, extra] of [
            ['light', 'Unity Cup', { team_rank_ladder: { on:true, label:'Team rank' } }, {
                objectives: [], race_guidance:3,
                team: {
                    team_name:'Fixture Academy Long Team Name', team_motto:'One turn at a time',
                    team_league_placement:null, team_preseason_wins:2, unity_trainings_count:8,
                    spirit_bursts_count:3, extreme_bursts_count:null, current_spirit_proxy:null,
                    combined_bursts:null, burst_band:null, rank:'C', facility_level:3,
                    ladder:[['G',1],['F',1],['D',2],['E',2],['B',3],['C',3],['A',4],['S',5]]
                        .map(([rank,level]) => ({rank,level})),
                    stat_grades:[{key:'speed',label:'Speed',grade:'C'},{key:'wit',label:'Wit',grade:null}],
                    roster:[], race_guidance:3, race_entries:[{title:'Fixture team race',tier:null,circles:3,placement:1}],
                    bands:[], bands_source:null, bands_caveat:null, payout_timing:null,
                    special_training:{energy_penalty_removed:null,wit_burst_energy_bonus:null},
                    coverage:null, tournament:null,
                },
            }],
            ['dark', 'Trackblazer', { shop:{on:true,label:'Pro Shop'} }, {
                grade:null, rival:null, epithet:null,
                shop:{
                    // Partial catalogue from config/scenarios.php. Synthetic purchase, no projection.
                    catalogue:[{name:'Speed Notepad',cost:10,effect:'+3 Speed'}, {name:'Vita 20',cost:35,effect:'Energy +20'}],
                    purchases:[{item:'Speed Notepad',cost:10,effect:'+3 Speed',turn:24}],
                    spend_total:10, max_copies:5, rotation_turns:6, rotation_resets_in:null,
                    fill:'/fixture/purchase', select_action:'/fixture/shop',
                    ledger:{
                        items:[{name:'Speed Notepad',held:1,cap:5,worth:null,worth_badge:null,worth_title:'Unavailable'}],
                        items_absence:null,cap:5,inflow:null,inflow_badge:null,inflow_title:'Unavailable',
                        reserve:null,rated_count:0,rated_title:'Unavailable',
                    },
                },
            }],
        ]) {
            const data = pages()['Career/ScenarioDetail'][1];
            data.run.scenario_label = label;
            Object.assign(data.scenario, { label, panels }, extra);
            routes['Career/ScenarioDetail'] = ['/training-runs/1/scenario', data];
            for (const width of [320,1440]) await render(browser,'Career/ScenarioDetail','standard',width,900,theme);
        }
    } else if (process.argv.includes('--summary')) {
        const slots = routes['Career/DeckSelect'][1].slots;
        if (process.argv.includes('--replace-card')) {
            const option = { id: 3, name: 'Replacement', label: 'Replacement', name_ja: null, type: 'speed',
                type_label: 'Speed', artworkURL: null, rarity_word: 'SSR', ownership_group: 'OWNED',
                in_deck_position: null, type_match: true, slot_type: null };
            Object.assign(routes['Career/DeckSelect'][1].picker, { options: [option], from: 1, to: 1, total: 1 });
        }
        for (const id of [1, 2]) {
            const card = {
                id, name: 'Fixture Card ' + id, type: 'speed', type_label: 'Speed', url: '/card', artworkURL: null,
                rarity_word: 'SSR', scenario_link: 'unknown', effects: [], events: { covered: false, recorded_deck: true, items: [] },
                ladder: [30, 35, 40, 45, 50].map((level, breaks) => ({
                    level, breaks, is_maximum: breaks === 4, effects: [{ effect_id: 1, name: 'Fixture effect', display: String(level) }],
                })),
            };
            Object.assign(slots[id - 1], { selected: String(id), card, ownership: 'OWNED', card_level: 30 });
        }
        for (const [w, h] of [[320, 568], [390, 900], [768, 1024], [1440, 900]])
            await render(browser, 'Career/DeckSelect', 'standard', w, h);
    } else if (process.argv.includes('--edges')) {
        routes['Career/RaceDecision'] = pages()['Career/RaceDecision'];
        for (const component of ['Career/RaceDecision', 'Veterans/Index'])
            await render(browser, component, 'standard', 1440, 900, 'dark');
        for (const accent of ['special-week', 'gold-ship'])
            await render(browser, 'Dashboard', 'standard', 1440, 900, 'light', false, accent);
    } else if (process.argv.includes('--deck-focus')) {
        routes['Support/Builder'] = pages()['Support/Builder'];
        for (const [width, height] of [[320, 568], [390, 900], [768, 800], [1440, 900]])
            await render(browser, 'Support/Builder', 'standard', width, height);
    } else if (process.argv.includes('--deck')) {
        const data = pages()['Support/Builder'][1];
        const card = {
            id: 1, name: 'Fixture Card One', type: 'speed', type_label: 'Speed', url: '/card', artworkURL: null,
            rarity_word: 'SSR', scenario_link: 'unknown', effects: [], events: { covered:false, recorded_deck:true, items:[] },
        };
        Object.assign(data.slots[0], {selected:'1', card, ownership:'OWNED', card_level:32});
        Object.assign(data.picker, {fillingSlot:1, offered:2});
        Object.assign(data.picker.page, {data:[card, {...card, id:2, name:'Fixture Card Two'}], total:2});
        routes['Support/Builder'] = ['/training-runs/1/deck', data];
        for (const width of [320, 1440]) await render(browser, 'Support/Builder', 'standard', width, 900);
    } else if (process.argv.includes('--remaining')) {
        const remaining = pages();
        Object.assign(routes, remaining);
        for (const component of Object.keys(remaining)) {
            for (const width of [1440, 320]) {
                try {
                    await render(browser, component, 'standard', width, 900);
                } catch (error) {
                    console.error(component, width, error.message);
                    process.exitCode = 1;
                }
            }
        }
    } else if (process.argv.includes('--recovery')) {
        for (const width of [320, 390, 1440]) await render(browser, 'Preferences/Edit', 'standard', width, 900);
    } else if (process.argv.includes('--turn-recovery')) {
        routes['Career/TrainingDetail'] = [training.run.training_url, training];
        for (const width of [320, 390, 1440])
            await render(browser, 'Career/TrainingDetail', 'standard', width, 900, width === 320 ? 'dark' : 'light');
    } else if (process.argv.includes('--career')) {
        routes['Career/EventDecision'] = ['/training-runs/1/events', pages()['Career/EventDecision'][1]];
        routes['Career/TrainingDetail'] = [training.run.training_url, training];
        for (const [width, theme, mood] of [
            [1440, 'light', 'BAD'], [320, 'dark', 'GOOD'], [390, 'light', null],
            [1280, 'eva01', 'NORMAL'], [1024, 'dark', 'AWFUL'], [768, 'light', 'GREAT'],
        ]) {
            const data = cockpit(mood);
            if (mood === 'NORMAL') {
                const rows = data.advisor.decision.objectives;
                rows.push({...rows[0], scope:'scenario', label:'Fixture scenario objective', due_turn:null, due_label:null});
            }
            routes['Career/Cockpit'] = [data.run.cockpit_url, data];
            await render(browser, 'Career/Cockpit', 'standard', width, 900, theme);
            if ([1440,320].includes(width))
                await render(browser, 'Career/EventDecision', 'standard', width, 900, theme);
            if ([1440,320,390].includes(width))
                await render(browser, 'Career/TrainingDetail', 'standard', width, 900, theme);
        }
    } else if (process.argv.includes('--matched')) {
        for (const mode of ['wide', 'standard', 'compact'])
            for (const component of ['Preferences/Edit', 'Dashboard']) {
                await render(browser, component, mode, 1536, 864, 'dark', false, 'symboli-rudolf');
                await render(browser, component, mode, 1440, 900, 'light', true, 'symboli-rudolf');
            }
    } else if (process.argv.includes('--boundary')) {
        await render(browser, 'Preferences/Edit', 'wide', 1920, 1080);
    } else if (process.argv.includes('--spot')) {
        await render(browser, 'Preferences/Edit', 'compact', 1280, 720, 'eva01', false, 'symboli-rudolf');
        await render(browser, 'Career/BuildTarget', 'standard', 1440, 900);
        await render(browser, 'Career/BuildTarget', 'standard', 390, 900);
        await render(browser, 'Help', 'standard', 390, 900);
        for (const w of [1440, 390]) await render(browser, 'Career/SkillsPlanner', 'standard', w, 900);
    } else if (process.argv.includes('--screens') || process.argv.includes('--wizard')) {
        for (const component of Object.keys(routes)
            .filter((k) => !['Dashboard', 'Preferences/Edit'].includes(k))
            .filter((k) => !process.argv.includes('--wizard') || routes[k][0].startsWith('/career/setup'))) {
            for (const width of [1440, 390]) {
                try {
                    await render(browser, component, 'standard', width, 900);
                } catch (e) {
                    console.error(component, e.message);
                    process.exitCode = 1;
                }
            }
        }
    } else {
        for (const mode of ['wide', 'standard', 'compact']) {
            for (const component of ['Preferences/Edit', 'Dashboard'])
                await render(browser, component, mode, 1920, 1080);
        }
        for (const [w, h] of [
            [1536, 864],
            [1440, 900],
            [1280, 720],
            [1024, 768],
            [768, 1024],
            [390, 844],
            [320, 800],
        ]) {
            for (const mode of ['wide', 'standard', 'compact'])
                await render(
                    browser,
                    'Preferences/Edit',
                    mode,
                    w,
                    h,
                    {
                        1536: 'dark',
                        1440: 'dreamers-dawn',
                        1280: 'eva01',
                        1024: null,
                        768: 'light',
                        390: 'dark',
                        320: 'light',
                    }[w],
                    w === 1440 || w === 1024,
                    'symboli-rudolf',
                );
        }
    }
} finally {
    await browser.close();
}
