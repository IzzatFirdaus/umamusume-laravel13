import { test, expect } from './support/base-test';
import { buildAxe } from '../utils/accessibility';
import { deleteRun } from '../utils/delete-run';
import { recordTurns } from '../utils/record-turns';
import { setTraineeAptitudes, removeGradedMandatorySlot, seedGradedMandatorySlot } from '../utils/trainee-aptitude';

/*
 * Rendered evidence for SCREEN-011, the Race Decision, re-baselined at the HFW's region model after
 * the 2026-10-28 parity audit. The page is now one table of the turn's races, one selected race's
 * detail card with the sourced 1st-place payout, the consecutive-races card and the savebar; the
 * free-race write and the result recorder stay in disclosures (documented overrides).
 *
 * Fixture: eleven logged turns put the decision on Junior turn 12, where the calendar carries the
 * mandatory Junior Make Debut. The run is deleted over HTTP in afterEach.
 */

const WRITE = { timeout: 60_000 } as const;
const createdRunUrls: string[] = [];

test.afterEach(async ({ page }) => {
    for (const url of createdRunUrls.splice(0)) {
        await deleteRun(page, url);
    }
});

async function openDecision(page: import('@playwright/test').Page): Promise<string> {
    await page.goto('/training-runs/create', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await page.locator('#trainee-combobox').fill('Agnes Digital');
    await page.keyboard.press('Enter');
    await page.selectOption('select[name="scenario"]', { value: 'unity_cup' });
    await page.getByRole('button', { name: 'Create run' }).click();
    await page.waitForURL(/\/training-runs\/\d+\/cockpit$/, WRITE);

    const runId = page.url().match(/\/training-runs\/(\d+)/)?.[1] ?? '';
    const runUrl = page.url().replace(/\/cockpit$/, '');
    createdRunUrls.push(page.url());

    await recordTurns(page, runId, 11);

    await page.goto(`${runUrl}/races`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    return runUrl;
}

test('renders the HFW region model', async ({ page }) => {
    await openDecision(page);

    await expect(page.getByRole('heading', { name: 'Available this turn', level: 2 })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Consecutive races', level: 2 })).toBeVisible();
    await expect(page.locator('.savebar')).toHaveCount(1);
    await expect(page.locator('.tile')).toHaveCount(4);
    await expect(page.locator('main table')).toHaveCount(2);
    // One primary in the savebar plus the per-row Enter buttons, which the HFW also fills.
    await expect(page.locator('.savebar .btn-primary')).toHaveCount(1);
});

test('states each row\'s grade, surface, band, aptitude letter and 1st-place skill points', async ({ page }) => {
    await openDecision(page);

    const table = page.locator('table').first();
    await expect(table.getByRole('columnheader')).toHaveCount(6);
    await expect(table).toContainText('Grade');
    await expect(table).toContainText('Surface · distance');
    await expect(table).toContainText('Fans needed');
    await expect(table).toContainText('Skill Pt');

    // A placeholder calendar row (the Junior debut) carries no surface or band, so the grade cell
    // is the stable assertion and the aptitude pill appears only where an axis exists.
    const rows = table.locator('tbody tr');
    const grades = await rows.locator('td:nth-child(2)').allTextContents();

    expect(grades.length).toBeGreaterThan(0);
    for (const grade of grades) {
        expect(grade.trim()).toMatch(/^(G1|G2|G3|OP|Pre-OP|Debut|Maiden|N\/A)$/);
    }
});

test('marks a C-or-below aptitude as a poor fit and gates nothing (UX-17)', async ({ page }) => {
    // The mandatory group is the only planner group no position gate can empty, so the graded row is
    // seeded as mandatory at the run's own turn. The trainee is graded A on turf and G on dirt, so
    // the row's two axes split: a good surface, a poor distance band.
    const graded = seedGradedMandatorySlot();
    const runUrl = await openDecision(page);
    setTraineeAptitudes(runUrl.match(/(\d+)$/)![1], { turf: 'A', dirt: 'G' });

    try {
        await page.goto(`${runUrl}/races/planner`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        const row = page.locator('main table tbody tr').filter({ hasText: 'Fixture Graded Stakes' });

        await expect(row).toBeVisible();

        // The chip is present and states both facts: the grade and the axis it rests on. The seeded
        // row is Dirt/Sprint; the sprint grade the roster carries is F, so the distance-axis read
        // is the one that fires.
        await expect(row).toContainText('Poor fit');
        await expect(row.getByTitle(/aptitude is F on this race's distance/)).toBeVisible();

        // The chip is muted, never danger: the row keeps its neutral pill styling and no risk colour.
        await expect(row.locator('.text-risk')).toHaveCount(0);

        // And it gates nothing: the row's own Compare control stays enabled, and every other row
        // without a poor grade carries no chip.
        await expect(row.getByRole('button', { name: 'Compare' })).toBeEnabled();

        const debutRow = page.locator('main table tbody tr').filter({ hasText: 'Junior Make Debut' });

        if (await debutRow.count()) {
            await expect(debutRow).not.toContainText('Poor fit');
        }
    } finally {
        removeGradedMandatorySlot(graded);
    }
});

test('keeps a blocked race visible with its reason rather than filtering it out', async ({ page }) => {
    await openDecision(page);

    const blocked = page.locator('table').first().locator('tbody tr').filter({ has: page.getByRole('button', { name: /Maiden lock not cleared|Blocked/ }) });

    if (await blocked.count() === 0) {
        test.skip(true, 'no blocked row on this turn');

        return;
    }

    const button = blocked.first().getByRole('button');

    await expect(button).toBeDisabled();
    await expect(button).toBeVisible();
});

test('prints only the sourced 1st-place payout and leaves 2nd and 3rd blank', async ({ page }) => {
    await openDecision(page);

    const payouts = page.locator('table').nth(1);

    await expect(payouts).toContainText('Placement');
    await expect(payouts.locator('tbody tr')).toHaveCount(3);
    await expect(payouts.locator('tbody tr').nth(1)).toContainText('2nd');
    await expect(payouts.locator('tbody tr').nth(2)).toContainText('3rd');
    // No extrapolated percentage or number on the unpublished placements.
    await expect(payouts.locator('tbody tr').nth(1)).not.toContainText('%');
});

test('selecting a row moves the detail card and the savebar status', async ({ page }) => {
    await openDecision(page);

    const rows = page.locator('table').first().locator('tbody tr');
    const count = await rows.count();

    if (count < 2) {
        test.skip(true, 'only one race on this turn');

        return;
    }

    const title = (await rows.nth(1).locator('b').first().textContent())?.trim() ?? '';

    await rows.nth(1).click();

    await expect(page.getByRole('heading', { name: title, level: 2 })).toBeVisible();
    await expect(page.locator('.savebar')).toContainText(`${title} selected`);
});

test('loads with 200 and focuses the manual-race refusal', async ({ page }) => {
    const runUrl = await openDecision(page);

    // The route answers 200 as its own page, not as a redirect to the cockpit.
    const response = await page.goto(`${runUrl}/races`, { waitUntil: 'domcontentloaded' });
    expect(response?.status()).toBe(200);
    await page.locator('#app > *').first().waitFor();

    // RaceDecision-F-04 keeps the free-race door available on the page; it is a disclosure rather
    // than a second screen (the wireframe draws only calendar races).
    await page.getByText('Race not on the calendar').click();

    const manual = page
        .locator('details')
        .filter({ has: page.locator('summary', { hasText: 'Race not on the calendar' }) })
        .locator('form');
    // The controls carry native `required`; the server refuses independently, and its refusal is
    // what the alert must announce.
    await manual.evaluate((form) => form.setAttribute('novalidate', ''));
    await manual.getByRole('button', { name: 'Record race' }).click();

    const alert = page.locator('details form p[role="alert"][tabindex="-1"]');
    await expect(alert).toBeVisible();
    await expect(alert).toBeFocused();
});

test('a calendar refusal moves focus to its alert', async ({ page }) => {
    const runUrl = await openDecision(page);

    await page.goto(`${runUrl}/races`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    // Every row the calendar offers is already on this run's calendar, so the UI cannot produce
    // the server's "not on this run's calendar" refusal. Forge only the row id on the wire and let
    // the server refuse for real: the assertion is about focus after a genuine 422 round trip.
    await page.route('**/training-runs/*/races', async (route) => {
        if (route.request().method() !== 'POST') {
            await route.continue();

            return;
        }

        const body = route.request().postDataJSON() as Record<string, unknown>;
        await route.continue({ postData: JSON.stringify({ ...body, race_catalog_slot_id: '999999' }) });
    });

    await page
        .locator('table')
        .first()
        .locator('tbody tr')
        .filter({ has: page.getByRole('button', { name: 'Enter' }) })
        .first()
        .getByRole('button', { name: 'Enter' })
        .click();

    // `enterAlertRef` is what AUD-20261102-002 F-01 added. The assertion is that the refusal
    // receives focus; the live region at the foot of the page also announces, which is not the
    // same thing (WCAG 2.4.3).
    const alert = page.locator('p[role="alert"][tabindex="-1"]');
    await expect(alert).toBeVisible(WRITE);
    await expect(alert).toBeFocused();
});

test('Train instead escapes to the training screen', async ({ page }) => {
    const runUrl = await openDecision(page);

    // D17: the heading names training as the alternative, and the link navigates without recording a turn.
    await expect(page.getByRole('heading', { name: 'Enter a race or train instead', level: 1 })).toBeVisible();
    await page.getByRole('link', { name: 'Train instead' }).click();
    await page.waitForURL(`${runUrl}/training`, WRITE);
    await expect(page.getByRole('heading', { name: "Pick this turn's action", level: 1 })).toBeVisible();
    await expect(page).toHaveURL(`${runUrl}/training`);
});

test('entering a race writes through the existing route and lands back on the decision', async ({ page }) => {
    const runUrl = await openDecision(page);

    await page.locator('table').first().locator('tbody tr').filter({ has: page.getByRole('button', { name: 'Enter' }) }).first().getByRole('button', { name: 'Enter' }).click();

    // The write redirects back to the referring screen (storeRace's back()), so the confirmation is
    // the flash rather than a navigation to the cockpit.
    await expect(page.getByText('Race recorded.')).toBeVisible(WRITE);
    await expect(page).toHaveURL(`${runUrl}/races`);
});

test('meets the 44px floor and passes axe', async ({ page }) => {
    await openDecision(page);

    const undersized = await page.locator('main a, main button, main select, main summary').evaluateAll((nodes) =>
        nodes.filter((node) => {
            const box = node.getBoundingClientRect();
            // Compact disclosure markers (AbsenceValue compact) are intentionally 24px per WCAG 2.5.8 floor;
            // the house 44px bar applies to primary controls, not dense-row disclosures. Scoped to <summary>
            // so a primary control built at min-h-6 by mistake is still caught (DESIGN.md 874).
            if (node.tagName === 'SUMMARY' && node.classList.contains('min-h-6')) return false;

            return box.width > 0 && box.height > 0 && box.height < 44;
        }).length,
    );

    expect(undersized).toBe(0);

    const axe = await buildAxe(page);
    const results = await axe.analyze();

    expect(results.violations).toEqual([]);
});

test('defaults the off-calendar half to the run position, not the turn being decided (R7-28)', async ({ page }) => {
    const runUrl = await openDecision(page);

    // The fixture logs eleven turns, so the run stands at Junior Early June (turn 11, an odd turn
    // index is a month's Early half) and the turn being decided is turn 12, June's Late half. The
    // free-race form prefilled the Late half from the decision turn, printing a half the career had
    // not reached; it reads the run's own position now.
    await page.goto(`${runUrl}/races`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    await page.getByText('Race not on the calendar').click();

    const form = page
        .locator('details')
        .filter({ has: page.locator('summary', { hasText: 'Race not on the calendar' }) })
        .locator('form');

    await expect(form.locator('select[name="half"]')).toHaveValue('Early');
    await expect(form.locator('select[name="month"]')).toHaveValue('6');
});

/*
 * KI-166 / WCAG 1.4.10. The page measured 59px of document-level sideways scroll at 320x900,
 * while its candidate table was already inside a scrolling card. The cause was an `sr-only` span
 * whose absolute position resolved against the initial containing block: `position:relative` on
 * `.card:has(> table.t)` now contains it. This case measures the document, not the table, so the
 * original failure returns if either half of that fix is removed.
 */
test('reflows at 320px without pushing the document sideways (KI-166)', async ({ page }) => {
    await openDecision(page);
    await page.setViewportSize({ width: 320, height: 900 });

    const overflow = await page.evaluate(
        () => document.documentElement.scrollWidth - document.documentElement.clientWidth,
    );

    expect(overflow, 'the Race Decision document pans sideways at the WCAG 1.4.10 width').toBeLessThanOrEqual(1);
    await expect(page.getByRole('heading', { name: 'Available this turn', level: 2 })).toBeVisible();
});
