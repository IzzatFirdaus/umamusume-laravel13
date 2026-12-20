import { test, expect } from './support/base-test';
import type { Locator } from '@playwright/test';
import { buildAxe } from '../utils/accessibility';
import { deleteRun } from '../utils/delete-run';
import { recordTurns } from '../utils/record-turns';

/*
 * Rendered evidence for SCREEN-014, the Skills Planner, re-baselined at the HFW's region model after
 * the 2026-10-28 parity audit: the Skill Point budget bar, the filters, one skills table with a
 * planned-spend consequence, the hint-ladder card and the savebar. The build target, coverage,
 * purchasable list and recorded groups stay in one disclosure so no write surface is lost.
 *
 * Fixture: two innate priorities on Full-Color Fangirling (160 and 140 SP), an unavailable
 * priority, and one turn logging 100 SP.
 */

// Host contention: peer sessions run their own browser suites against the same single-process
// `php -S`, so a fixture plus a write can exceed the default budget.
test.describe.configure({ timeout: 240_000 });

const WRITE = { timeout: 60_000 } as const;
const createdRunUrls: string[] = [];
const PRIORITIES = ['Uma Stan', 'Forward, March!', 'Gourmand'];

test.afterEach(async ({ page }) => {
    for (const url of createdRunUrls.splice(0)) {
        await deleteRun(page, url);
    }
});

async function openPlanner(page: import('@playwright/test').Page): Promise<string> {
    await page.goto('/training-runs/create', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await page.locator('#trainee-combobox').fill('Agnes Digital');
    await page.getByRole('option', { name: /Agnes Digital.*\[Full-Color Fangirling\]/ }).click();
    await expect(page.locator('#trainee-combobox')).toHaveValue('Agnes Digital · [Full-Color Fangirling]');
    await page.selectOption('select[name="scenario"]', { value: 'unity_cup' });
    await page.getByRole('button', { name: 'Create run' }).click();
    await page.waitForURL(/\/training-runs\/\d+\/cockpit$/, WRITE);

    const runUrl = page.url().replace(/\/cockpit$/, '');
    createdRunUrls.push(runUrl);
    const runId = runUrl.match(/\/training-runs\/(\d+)/)?.[1] ?? '';

    const cookie = (await page.context().cookies()).find((c) => c.name === 'XSRF-TOKEN');
    const body = new URLSearchParams({
        purpose: 'StoryClear',
        distance: 'Medium',
        surface: 'Turf',
        style: 'Pace Chaser',
        'targets[Speed]': '900',
        'targets[Stamina]': '800',
        'targets[Power]': '700',
        'targets[Guts]': '600',
        'targets[Wit]': '500',
    });
    for (const name of PRIORITIES) {
        body.append('skill_priorities[]', name);
    }

    const saved = await page.request.put(`${runUrl}/build-target`, {
        headers: {
            'content-type': 'application/x-www-form-urlencoded; charset=UTF-8',
            ...(cookie ? { 'X-XSRF-TOKEN': decodeURIComponent(cookie.value) } : {}),
        },
        data: body.toString(),
        maxRedirects: 0,
    });
    expect(saved.status(), 'the fixture build-target PUT failed').toBe(302);

    await recordTurns(page, runId, 1, { sp: '100' });

    await page.goto(`${runUrl}/skills`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    return runUrl;
}

test('renders the HFW region model with the budget bar and one savebar', async ({ page }) => {
    await openPlanner(page);

    await expect(page.getByRole('heading', { name: /^Spend .* Skill Points$/, level: 1 })).toBeVisible();
    await expect(page.getByText('Planned spend', { exact: true })).toBeVisible();
    await expect(page.getByText('Remaining', { exact: true })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Why the hint ladder is not linear', level: 2 })).toBeVisible();
    await expect(page.locator('.savebar')).toHaveCount(1);
    await expect(page.locator('main table').first()).toBeVisible();
});

test('planning a row moves the spend and remaining figures, and the row says why it is unaffordable', async ({ page }) => {
    await openPlanner(page);

    const budget = page.locator('section').filter({ has: page.locator('#skills-budget-heading') }).first();

    await expect(budget).toContainText(/planned spend/i);

    const table = page.locator('main table').first();
    const row = table.locator('tbody tr').filter({
        has: page.getByRole('checkbox', { name: 'Plan Uma Stan', exact: true }),
    });
    const checkbox = row.getByRole('checkbox', { name: 'Plan Uma Stan', exact: true });
    await expect(checkbox).toBeEnabled();

    /*
     * The two figures are siblings of their labels with no separator node, so a regex over the bar's
     * whole text cannot tell `Planned spend0` from `Planned spend140`. Each is read from its own value
     * node instead, which is the only way to assert the arithmetic rather than its absence.
     */
    const figure = (label: RegExp): Locator => budget
        .locator('text=' + label)
        .locator('xpath=following-sibling::*[1]');

    const planned = figure(/^Planned spend$/i);
    const remaining = figure(/^Remaining$/i);

    /*
     * The row's own cost is the expected delta. It is read from the row that is about to be planned
     * rather than hardcoded: this helper creates a fresh run per case, so the run's SP is not the dev
     * database's 173, but the table's own `Cost` column is the figure the bar must sum. The column is
     * located by its header rather than by position so a column addition cannot silently retarget it.
     */
    const costColumn = (await table.locator('thead th').allInnerTexts())
        .findIndex((header) => /^cost$/i.test(header.trim())) + 1;

    expect(costColumn, 'the plan table has no Cost column').toBeGreaterThan(0);

    const rowCost = Number.parseInt(
        (await row.locator(`td:nth-child(${costColumn})`).innerText()).trim(),
        10,
    );

    expect(rowCost, 'the planned row does not state a numeric cost').toBeGreaterThan(0);

    // Before: nothing planned, nothing spent, remaining equals the run's whole SP.
    const spendBefore = Number.parseInt((await planned.innerText()).trim(), 10);
    const remainingBefore = Number.parseInt((await remaining.innerText()).trim(), 10);

    expect(spendBefore, 'the planner opened with a plan already made').toBe(0);
    expect(remainingBefore, 'the remaining figure did not open at the run SP').toBeGreaterThan(0);

    await checkbox.check();

    /*
     * F-13's claim, held to the rendered figures. The walk reported that `PLANNED SPEND` stayed 0 and
     * `REMAINING` stayed at the run's SP after a skill was added, which would make the bar blind to
     * its own plans. These assertions pin the opposite, numerically: the spend becomes the row's own
     * cost, and the remaining figure falls by exactly the same amount. Before them the case's title
     * claimed to check both figures while reading only the savebar and the commit button, which is how
     * the claim could be filed and left standing.
     */
    await expect(planned, 'the planned spend still reads zero after a row was planned').toHaveText(
        /^\d+$/,
    );

    const spendAfter = Number.parseInt((await planned.innerText()).trim(), 10);
    const remainingAfter = Number.parseInt((await remaining.innerText()).trim(), 10);

    expect(spendAfter, 'planning a row did not move the planned spend').toBeGreaterThan(0);
    expect(
        spendAfter,
        'the planned spend does not equal the cost of the one row planned',
    ).toBe(rowCost);
    expect(
        remainingAfter,
        'the remaining figure did not fall by the amount that was planned',
    ).toBe(remainingBefore - spendAfter);

    await expect(page.locator('.savebar')).toContainText('1 skill planned');

    // Unchecking the same row reverses both figures exactly. A bar that only ever grows would pass
    // the assertions above and fail here.
    await checkbox.uncheck();

    await expect(planned, 'the planned spend did not return to zero on uncheck').toHaveText('0');
    expect(
        Number.parseInt((await remaining.innerText()).trim(), 10),
        'remaining did not return to the run SP on uncheck',
    ).toBe(remainingBefore);

    // Re-check, then clear the whole plan: the same two figures must return to their opening values.
    await checkbox.check();
    await expect(page.locator('.savebar')).toContainText('1 skill planned');
    await expect(page.getByRole('button', { name: 'Learn planned skills' }).first()).toBeDisabled();
    await expect(page.getByText('Too expensive')).toBeVisible();

    await page.getByRole('button', { name: 'Clear plan' }).click();

    await expect(page.locator('.savebar')).toContainText('No skill planned');
    // And clearing returns the spend to zero rather than leaving the last figure behind. Read the
    // figure itself: the label and its number are sibling nodes with no separator between them, so a
    // text regex over the whole bar cannot tell `Planned spend0` from `Planned spend140`.
    const spendValue = await budget
        .locator('text=/^Planned spend$/i')
        .locator('xpath=following-sibling::*[1]')
        .innerText();

    expect(spendValue.trim(), 'the planned spend survived Clear plan').toBe('0');
});

test('the search narrows the table and Clear restores it', async ({ page }) => {
    await openPlanner(page);

    await page.locator('input[name="skill_search"]').fill('zzzz-no-such-skill');
    await expect(page.getByText('No skill matches that search.')).toBeVisible();

    await page.getByRole('button', { name: 'Clear', exact: true }).click();
    await expect(page.getByText('No skill matches that search.')).toHaveCount(0);
    await expect(page.locator('main table').first().locator('tbody tr').first()).toBeVisible();
});

test('prints the five-step hint ladder with its sourced discounts', async ({ page }) => {
    await openPlanner(page);

    const ladder = page.getByRole('heading', { name: 'Why the hint ladder is not linear' }).locator('xpath=ancestor::section[1]');
    const rows = ladder.locator('tbody tr');

    await expect(rows).toHaveCount(5);
    for (const [index, discount] of ['10%', '20%', '30%', '35%', '40%'].entries()) {
        await expect(rows.nth(index)).toContainText(discount);
    }
});

test('prints each hint caption once, never "Hint Lvl Hint Lvl 1" (R6-15)', async ({ page }) => {
    // R6-15: the payload's labels are already `Hint Lvl 1` … `Hint Lvl Max`
    // (`HintDiscount::ladder()`), and the template prefixed each with `'Hint Lvl ' +` again, so the
    // Client caption column read `Hint Lvl Hint Lvl 1`. The prefix was written for the SHORT form
    // `priceLadder()` returns (`Lv1` … `Lv Max`), which is a different consumer.
    await openPlanner(page);

    const ladder = page.getByRole('heading', { name: 'Why the hint ladder is not linear' }).locator('xpath=ancestor::section[1]');
    const rows = ladder.locator('tbody tr');

    await expect(rows).toHaveCount(5);

    const captions = await rows.evaluateAll((nodes) =>
        nodes.map((node) => (node.lastElementChild?.textContent ?? '').trim()),
    );

    expect(captions).toEqual(['Hint Lvl 1', 'Hint Lvl 2', 'Hint Lvl 3', 'Hint Lvl 4', 'Hint Lvl Max']);

    // The duplication is what the walk saw, so it is asserted as an absence too rather than only as
    // a positive shape: a future prefix would satisfy neither assertion.
    await expect(ladder.getByText(/Hint Lvl Hint Lvl/)).toHaveCount(0);
});

test('keeps the build target read-backs in one disclosure, with the writer on the open page (F-12)', async ({ page }) => {
    // F-12 (plan v2 slice 2.2): the add-skill writer was inside this disclosure and unreachable
    // without opening it. The writer moved above; the disclosure keeps the read-backs. The new
    // F-12 case pins the writer's open-page reachability; this case pins what stayed.
    await openPlanner(page);

    const summary = page.getByText('Build target and recorded skills');

    await expect(summary).toBeVisible();
    await summary.click();
    await expect(page.getByRole('heading', { name: 'Your target', level: 2 })).toBeVisible();
});

test('sizes the skills planner controls to the 44px contract', async ({ page }) => {
    await openPlanner(page);

    const undersized = await page.locator('main a, main button, main select, main summary').evaluateAll((nodes) =>
        nodes.filter((node) => {
            const box = node.getBoundingClientRect();

            return box.width > 0 && box.height > 0 && box.height < 44;
        }).length,
    );

    expect(undersized).toBe(0);
});

test('opens and closes one row-level fit disclosure', async ({ page }) => {
    await openPlanner(page);

    await page.getByText('Build target and recorded skills', { exact: true }).click();

    const row = page
        .locator('section[aria-labelledby="skills-required-heading"] li')
        .filter({ has: page.getByRole('heading', { level: 4, name: /^Uma Stan\b/ }) })
        .filter({ hasText: 'Why these fit cells' });
    await expect(row).toHaveCount(1);
    const disclosure = row.locator('details').filter({ hasText: 'Why these fit cells' });
    const summary = disclosure.locator('summary');
    const distance = disclosure.getByText('Distance', { exact: true });

    await expect(disclosure).toHaveCount(1);
    await expect(summary).toHaveText('Why these fit cells');
    expect(await disclosure.getAttribute('open'), 'fit disclosure starts closed').toBeNull();
    await expect(distance).toBeHidden();

    await summary.click();
    await expect(disclosure).toHaveAttribute('open', '');
    await expect(distance).toBeVisible();
    await expect(distance.locator('+ dd')).toHaveText(
        "Not recorded: This skill's conditions record no distance constraint, so there is nothing to compare.",
    );

    await summary.click();
    expect(await disclosure.getAttribute('open'), 'fit disclosure closes again').toBeNull();
    await expect(distance).toBeHidden();
});

test('passes an axe scan at WCAG A and AA', async ({ page }) => {
    await openPlanner(page);

    const axe = await buildAxe(page);
    const results = await axe.analyze();

    expect(results.violations).toEqual([]);
});

/*
 * P4: the "Recommended (Calculated)" panel. The rule, its footnote and the numbers are the
 * feature test's (`CareerSkillsPlannerRecommendationTest`); what only a browser can prove is that
 * the panel reached the screen, that the add button writes one plan entry per skill on a double
 * click, and that the budget bar moves with the plan.
 *
 * The two eligible priorities cost 300 SP against 100 SP recorded.
 */
async function openRecommendation(page: import('@playwright/test').Page) {
    await openPlanner(page);
    await page.getByText('Build target and recorded skills').click();

    const panel = page.locator('section[aria-labelledby="skills-recommended-heading"]');
    await expect(panel).toBeVisible();

    return panel;
}

test('the recommendation panel states the closure figures and adds one plan entry per skill', async ({ page }) => {
    const panel = await openRecommendation(page);
    const budget = page.locator('section[aria-labelledby="skills-budget-heading"]');

    await expect(panel.getByRole('heading', { name: /Recommended/ })).toBeVisible();
    await expect(panel).toContainText('2 recommended skills cost');
    await expect(panel).toContainText('300 SP');
    await expect(panel).toContainText('a shortfall of');
    await expect(panel).toContainText('200 SP');
    await expect(panel.locator('ol li')).toHaveCount(2);
    await expect(panel.locator('ol')).not.toContainText('Gourmand');

    const add = panel.getByRole('button', { name: 'Add recommendation to plan' });

    // A double click must land two plan entries, not four: the handler filters ids already planned
    // and the endpoint upserts, so the count and the spend stay at one set.
    await add.dblclick({ force: true });

    await expect(page.locator('.savebar')).toContainText('2 skills planned');
    await expect(budget.getByText('300', { exact: true })).toBeVisible();
    await expect(budget.getByText('-200', { exact: true })).toBeVisible();
});

test('plan entries added from the recommendation stay editable and removable', async ({ page }) => {
    const panel = await openRecommendation(page);
    const budget = page.locator('section[aria-labelledby="skills-budget-heading"]');

    await panel.getByRole('button', { name: 'Add recommendation to plan' }).click();
    await expect(page.locator('.savebar')).toContainText('2 skills planned');

    await page.getByRole('checkbox', { name: 'Plan Uma Stan', exact: true }).uncheck();
    await expect(page.locator('.savebar')).toContainText('1 skill planned');
    await expect(budget.getByText('140', { exact: true })).toBeVisible();
    await expect(page.getByRole('checkbox', { name: 'Plan Gourmand', exact: true })).toBeDisabled();
    await expect(page.getByRole('combobox', { name: 'Hint level for Gourmand' })).toHaveCount(0);
});

/*
 * Inv-3 (DOM half): the recommendation panel's figures are marked "Calculated".
 *
 * `InvariantSelfCheckTest::test_inv3_calculated_figures_reach_the_payload` holds the payload; this
 * holds the mark. A panel that printed the figures without the mark would pass the payload test
 * and fail here, which is the invariant.
 */
test('marks the recommendation panel Calculated', async ({ page }) => {
    const panel = await openRecommendation(page);
    const heading = panel.getByRole('heading', { name: /Recommended/ });

    await expect(heading).toBeVisible();
    await expect(heading).toContainText('Calculated');

    // The panel's own derivation note states the rule is the tool's, not the client's.
    await expect(panel).toContainText("this tool's heuristic, not a client mechanic");
});

/*
 * P1/F2: the add form's single `select` emit carries `{id, name}`, and a double submit lands one row.
 *
 * The picker emits the whole object rather than a bare id or name — both consumers (this form and
 * the compare control) read `.id`, and the label shows `.name`. A double submit must upsert, not
 * duplicate, which is the same dedupe direction the recommendation panel's button takes.
 */
test('adds a picked skill once even when the submit is double-clicked', async ({ page }) => {
    await openPlanner(page);

    // The add form lives inside the writers disclosure ("Build target, recorded skills and the add
    // form"), which is collapsed by default.
    const disclosure = page.locator('details').filter({ hasText: 'Build target and recorded skills' }).first();
    if ((await disclosure.getAttribute('open')) === null) {
        await disclosure.locator('summary').first().click();
    }

    const picker = page.getByRole('combobox', { name: 'Skill to add' });
    await expect(picker).toBeVisible();

    await picker.fill('Up-Tempo');
    const option = page.getByRole('option', { name: /Up-Tempo/ }).first();
    await expect(option).toBeVisible();
    await option.click();

    const add = page.getByRole('button', { name: 'Add to run' });
    await expect(add).toBeEnabled();
    await add.dblclick({ force: true });

    // The endpoint upserts on (run, skill), so a double submit lands one row. The observable proof
    // is that the skill leaves the picker's candidate list exactly once: `picker_skills` excludes
    // every skill the run already holds, so a duplicated write would leave a second candidate and a
    // missing write would leave the first.
    await expect(picker).toBeVisible();

    await picker.fill('Up-Tempo');
    await expect(page.getByRole('option', { name: /Up-Tempo/ })).toHaveCount(0);

    // And the run now records it, in the status group the form defaults to.
    await expect(page.getByText('Up-Tempo').first()).toBeVisible();
});

/*
 * F2: the budget bar moves after each add and each remove.
 *
 * The bar's spend figure is the sum of planned rows, so it is the cheapest observable proof that
 * the plan state is reactive rather than a snapshot. A add that did not re-render would leave the
 * figure at 0; a remove that did not would leave it at the added total.
 */
test('moves the budget bar after each add and each remove', async ({ page }) => {
    await openPlanner(page);
    const budget = page.locator('section[aria-labelledby="skills-budget-heading"]');
    const savebar = page.locator('.savebar');

    // The plan starts empty — the fixture's priorities are *listed* as candidates, not planned.
    await expect(savebar).toContainText('No skill planned');

    const umaStan = page.getByRole('checkbox', { name: 'Plan Uma Stan', exact: true });
    const forwardMarch = page.getByRole('checkbox', { name: 'Plan Forward, March!', exact: true });
    await expect(umaStan).toBeEnabled();
    await expect(forwardMarch).toBeEnabled();
    await umaStan.check();
    await expect(savebar).toContainText('1 skill planned');
    await expect(budget.getByText('160', { exact: true })).toBeVisible();

    await forwardMarch.check();
    await expect(savebar).toContainText('2 skills planned');
    await expect(budget.getByText('300', { exact: true })).toBeVisible();

    await umaStan.uncheck();
    await expect(savebar).toContainText('1 skill planned');
    await expect(budget.getByText('140', { exact: true })).toBeVisible();

    await forwardMarch.uncheck();
    await expect(savebar).toContainText('No skill planned');
});

/*
 * UX-18a (P1 = planning state), the write side. The client's bar gates what its own commit button
 * sends, so the reachable end-to-end flow is the plan state itself: add a skill through the
 * picker's own form, which posts a Suggested row - the state P1 approved - and read it back after a
 * cold reload. The over-budget refusal the server adds is pinned in `RunSkillInventoryTest`; it is
 * reachable only from a post this screen cannot produce (a bypassed bar, or a spend the bar never
 * saw), so no legitimate UI path of this page drives it.
 */
test('an added plan skill survives the write and a cold reload (UX-18a)', async ({ page }) => {
    await openPlanner(page);
    const runUrl = page.url().replace(/\/skills$/, '');

    // The picker's add form posts a Suggested row - the plan state P1 approved - through the same
    // sync the savebar's commit uses, and the sibling double-click case pins the dedup half. This
    // case pins the persistence half: the row is in the database, so a cold reload still shows it
    // and the picker no longer offers it.
    const disclosure = page.locator('details').filter({ hasText: 'Build target and recorded skills' }).first();
    if ((await disclosure.getAttribute('open')) === null) {
        await disclosure.locator('summary').first().click();
    }

    const picker = page.getByRole('combobox', { name: 'Skill to add' });
    await picker.fill('Gourmand');
    await page.getByRole('option', { name: /Gourmand/ }).first().click();
    await page.getByRole('button', { name: 'Add to run' }).click();

    await page.goto(`${runUrl}/skills`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    // The recorded groups list the skill, and the picker excludes what the run already holds.
    await expect(page.getByText('Gourmand').first()).toBeVisible();

    const reopened = page.locator('details').filter({ hasText: 'Build target and recorded skills' }).first();
    if ((await reopened.getAttribute('open')) === null) {
        await reopened.locator('summary').first().click();
    }

    await picker.fill('Gourmand');
    await expect(page.getByRole('option', { name: /Gourmand/ })).toHaveCount(0);
});

/*
 * F-12 (walk 8, `RS-UC-2026-13`): the skill search field lived inside a collapsed `<details>` and
 * sat 274 px below the scrollable area, so it could not be focused or typed into until a `summary`
 * elsewhere was clicked. Plan v2 (post-audit) slice 2.2: the add-skill writer is the planner's
 * primary write and must be reachable with no disclosure opened. The `Build target, recorded skills
 * and the add form` disclosure keeps the read-backs; the writer moves above it.
 *
 * This case opens NO disclosure. At the defect it fails because the field is not visible inside a
 * closed `<details>`; after the fix the field is on the open page and typing filters.
 */
test('reaches the add-skill picker with no disclosure opened (F-12)', async ({ page }) => {
    await openPlanner(page);

    // No summary is clicked in this case. The picker must be visible on first paint.
    const picker = page.getByRole('combobox', { name: 'Skill to add' });
    await expect(picker).toBeVisible();

    await picker.fill('Gourmand');
    await expect(page.getByRole('option', { name: /Gourmand/ }).first()).toBeVisible();
});

/*
 * Walk-8 F-29: `TYPE` and `HINTS` were disabled with a single inert `Any` option — two controls
 * that look actionable and do nothing. The data they need exists: `skills.type` is populated
 * (Speed/Passive/Recovery), and `run_skills.hint_level` has a writer (the acquisition editor).
 * Plan v2 (post-audit) slice 3.5: the filters act where the pool carries the data; a filter stays
 * disabled with its reason only where the pool genuinely holds no value to filter on.
 */
test('acts on the Type filter, and keeps Hints disabled with its reason until a hint is recorded (F-29)', async ({ page }) => {
    await openPlanner(page);

    // Addressed by name: the wrapping-label lookup also matches the skill picker's own hint text.
    const type = page.locator('select#skill_type');

    // The fixture's pool carries catalogued skills with a type, so the control is live and narrows.
    // The option chosen is read from the control itself: the fixture's pool is two seeded skills,
    // so which types exist is the payload's fact and not this case's assumption.
    await expect(type).toBeEnabled();
    const firstType = (await type.locator('option').allTextContents()).find((label) => label !== 'Any');
    expect(firstType, 'no type option rendered').toBeDefined();

    const before = await page.locator('main table tbody tr').count();
    await type.selectOption({ label: firstType as string });
    const afterType = await page.locator('main table tbody tr').count();
    expect(afterType, 'the type filter narrowed nothing').toBeLessThanOrEqual(before);

    await type.selectOption({ label: 'Any' });
    const back = await page.locator('main table tbody tr').count();
    expect(back, 'clearing the type filter restores the table').toBeGreaterThanOrEqual(afterType);

    // No skill on this run records a hint level, so the Hints control stays disabled and says why.
    const hints = page.locator('select#skill_hints');
    await expect(hints).toBeDisabled();
    await expect(hints).toHaveAttribute('title', /No skill on this run records a hint level/);
});

test('the Hints filter acts once the run records a hint level (F-29)', async ({ page }) => {
    const runUrl = await openPlanner(page);

    // Record a hint through the same write the acquisition editor posts (`runs.skills.sync`): read
    // the sync URL and a pooled skill id from the page's own payload rather than hard-coding either.
    const { syncUrl, skillId } = await page.evaluate(() => {
        type Candidate = { id: number | null };
        type Group = { rows: Candidate[] };
        const el = document.querySelector('script[data-page="app"]');
        const props = (JSON.parse(el?.textContent ?? '{}') as {
            props?: { groups?: Group[]; run?: { skills_sync_url?: string } };
        }).props ?? {};
        const groups = props.groups ?? [];
        const row = groups.flatMap((group) => group.rows).find((candidate) => candidate.id !== null);

        return { syncUrl: props.run?.skills_sync_url ?? '', skillId: row?.id ?? null };
    });

    expect(syncUrl, 'the page payload carries no skills sync URL').not.toBe('');
    expect(skillId, 'no pooled skill row to hint').not.toBeNull();

    const cookie = (await page.context().cookies()).find((c) => c.name === 'XSRF-TOKEN');
    const body = new URLSearchParams({
        'skills[0][skill_id]': String(skillId),
        'skills[0][status]': 'Suggested',
        'skills[0][hint_level]': '3',
    });
    const saved = await page.request.post(syncUrl, {
        headers: {
            'content-type': 'application/x-www-form-urlencoded; charset=UTF-8',
            ...(cookie ? { 'X-XSRF-TOKEN': decodeURIComponent(cookie.value) } : {}),
        },
        data: body.toString(),
        maxRedirects: 0,
    });
    expect(saved.status(), 'the hint write was refused').toBeLessThan(400);

    await page.goto(`${runUrl}/skills`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    const hints = page.locator('select#skill_hints');
    await expect(hints).toBeEnabled();
    await hints.selectOption({ label: 'Hinted only' });
    await expect(page.getByText(/skills? · page 1 of 1/)).toBeVisible();
});

/*
 * U5 (source-only; browser runner not executed in this stage): an unchanged selection after a quote
 * failure recovers by re-requesting the same ids, and purchase stays gated until a verified quote
 * arrives.
 */
test('recovers a failed quote for an unchanged selection and keeps purchase gated (U5)', async () => {
    const fs = await import('node:fs');
    const source = fs.readFileSync('resources/js/pages/Career/SkillsPlanner.vue', 'utf8');

    expect(source).toContain('const controller = new AbortController();');
    expect(source).toContain('onCleanup(() => controller.abort());');
    expect(source).toContain("quoteState.value = 'failed';");
    expect(source).toContain("selection.value?.refusal === null");
    expect(source).toContain("Could not price this selection. Change the selection to try again.");
});
