import { test, expect } from './support/base-test';
import { deleteRun } from '../utils/delete-run';
import { openIdentitySettings } from '../utils/identity-disclosure';

/*
 * F1, the career surface cutover: no normal navigation path may open the 2.0.0 run-detail page
 * (`SCR-RUN-003`), and Dashboard and Careers must converge on the Cockpit (`SCR-CAR-011`).
 *
 * What is asserted here is the state this slice ships: the Careers rows and the Dashboard's resume
 * card (the HFW's "Open cockpit", formerly "Resume career") both carry the Cockpit's URL. The legacy-URL redirect itself (opening /training-runs/{id}
 * directly) is deliberately not asserted yet. The owner held it, and the reason is not a test count:
 * four writes have no 2.0 owner yet, so the record screen is still the only place a Trainer can reach
 * them (plan §9's F1 row). This file's header comment is where that case belongs when it lands.
 *
 * Fixture strategy: the run is created through the create screen the way the other career specs do
 * it, and deleted over HTTP in afterEach through the shared `tests/utils/delete-run.ts`, so the
 * cleanup no longer depends on the run record screen rendering.
 */

const WRITE = { timeout: 60_000 } as const;

const createdRunUrls: string[] = [];

test.afterEach(async ({ page }) => {
    for (const url of createdRunUrls.splice(0)) {
        await deleteRun(page, url);
    }
});

async function createUnityCupRun(page: import('@playwright/test').Page): Promise<void> {
    await page.goto('/training-runs/create', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await page.locator('#trainee-combobox').fill('Rice Shower');
    await page.keyboard.press('Enter');
    await page.selectOption('select[name="scenario"]', { value: 'unity_cup' });
    await page.getByRole('button', { name: 'Create run' }).click();
    await page.waitForURL(/\/training-runs\/\d+\/cockpit$/, WRITE);
    createdRunUrls.push(page.url());
}

/** The Cockpit for an existing run, reached from the Careers list the way a Trainer arrives. */
async function openCareersAndSelectRun(page: import('@playwright/test').Page): Promise<void> {
    await createUnityCupRun(page);
    await page.goto('/training-runs', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    // runs-index.html makes the trainee's name plain text and the row's only door the "Cockpit"
    // button, so the run is selected through that door rather than by clicking a name that the
    // wireframe never links.
    await page.getByRole('row').filter({ hasText: 'Rice Shower' })
        .getByRole('link', { name: 'Cockpit' })
        .click();
    await page.waitForURL(/\/cockpit$/, WRITE);
    await page.locator('#app > *').first().waitFor();
}

test('Dashboard Open cockpit opens the Cockpit, not the run-detail page', async ({ page }) => {
    await createUnityCupRun(page);

    await page.goto('/', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await page.getByRole('link', { name: 'Open cockpit' }).click();
    await page.waitForURL(/\/cockpit$/, WRITE);
    await page.locator('#app > *').first().waitFor();

    // The Cockpit is the destination: its own regions render, and the legacy page's identity
    // ("Run: {name}") does not appear as the document title.
    await expect(page.getByRole('heading', { name: 'Stats and state' })).toBeVisible();
    expect(await page.title()).not.toMatch(/^Run: /);
    expect(new URL(page.url()).pathname).toMatch(/\/cockpit$/);
});

test('selecting a career from Careers opens the Cockpit directly', async ({ page }) => {
    await openCareersAndSelectRun(page);

    await expect(page.getByRole('heading', { name: 'Stats and state' })).toBeVisible();
    expect(await page.title()).not.toMatch(/^Run: /);
    expect(new URL(page.url()).pathname).toMatch(/\/cockpit$/);
});

test('Dashboard Resume and Careers selection converge on the same Cockpit surface', async ({ page }) => {
    await createUnityCupRun(page);

    await page.goto('/', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await page.getByRole('link', { name: 'Open cockpit' }).click();
    await page.waitForURL(/\/cockpit$/, WRITE);
    const fromDashboard = new URL(page.url()).pathname;

    await page.goto('/training-runs', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    // runs-index.html makes the trainee's name plain text and the row's only door the "Cockpit"
    // button, so the run is selected through that door rather than by clicking a name that the
    // wireframe never links.
    await page.getByRole('row').filter({ hasText: 'Rice Shower' })
        .getByRole('link', { name: 'Cockpit' })
        .click();
    await page.waitForURL(/\/cockpit$/, WRITE);
    const fromCareers = new URL(page.url()).pathname;

    expect(fromCareers, 'the two paths land on different career surfaces').toBe(fromDashboard);
});

test('the Cockpit keeps its own 2.0 decision links after the cutover', async ({ page }) => {
    await openCareersAndSelectRun(page);

    // Only the links that exist today (SCREEN-009's action grid). The cutover must not have
    // broken the 2.0 navigation that was already there.
    await expect(page.getByRole('link', { name: /^Training/ })).toBeVisible();
    await expect(page.getByRole('link', { name: /^Race/ })).toBeVisible();
    await expect(page.getByRole('link', { name: /^Event/ })).toBeVisible();
    await expect(page.getByRole('link', { name: /^Inheritance/ })).toBeVisible();
});

/**
 * Move the run just created to `Completed` or `Retired` through the run settings' own status form.
 */
async function setRunStatus(page: import('@playwright/test').Page, status: 'Completed' | 'Retired'): Promise<void> {
    await openIdentitySettings(page);
    const form = page.locator('form', { has: page.getByRole('button', { name: 'Change status' }) });
    await form.locator('select[name="status"]').selectOption(status);
    await Promise.all([
        page.waitForLoadState('domcontentloaded'),
        form.getByRole('button', { name: 'Change status' }).click(),
    ]);
}

test('the Cockpit carries the door to the Career result only once the career has ended (D11, F8)', async ({ page }) => {
    await createUnityCupRun(page);
    const cockpitUrl = page.url();

    // Active: no Career result door anywhere on the Cockpit (the stepper has no Result step either).
    await expect(page.getByRole('link', { name: 'Career result' })).toHaveCount(0);

    // Completed: the door is present, named in the sentence case, sized to the 44px contract and
    // lands on the Result screen.
    await setRunStatus(page, 'Completed');
    await page.goto(cockpitUrl, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    const completedDoor = page.getByRole('link', { name: 'Career result' }).first();
    await expect(completedDoor).toBeVisible();
    const completedBox = await completedDoor.boundingBox();
    expect(completedBox?.height ?? 0, 'the Career result door is not sized to the 44px contract').toBeGreaterThanOrEqual(44);
    await completedDoor.click();
    await page.waitForURL(/\/result$/, WRITE);
    await page.locator('#app > *').first().waitFor();
    expect(await page.title()).toMatch(/^Career result: /);

    // Retired: the same door is offered (D11: both terminal states read `careerHasEnded`), and its
    // Result screen states the retired absence.
    await page.goto(cockpitUrl, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await setRunStatus(page, 'Retired');
    await page.goto(cockpitUrl, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await expect(page.getByRole('link', { name: 'Career result' }).first()).toBeVisible();
    await page.getByRole('link', { name: 'Career result' }).first().click();
    await page.waitForURL(/\/result$/, WRITE);
    await page.locator('#app > *').first().waitFor();
    await expect(page.getByRole('heading', { name: 'This career was retired' })).toBeVisible();
});

test('the whole selection flow works from the keyboard and reflows at 320 px', async ({ page }) => {
    await createUnityCupRun(page);

    // Keyboard: focus the Careers destination in the sidebar, open it, then step to the run row
    // and open it. No pointer interaction anywhere.
    await page.goto('/', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await page.getByRole('link', { name: 'Careers' }).first().focus();
    await expect(page.getByRole('link', { name: 'Careers' }).first()).toBeFocused();
    await page.keyboard.press('Enter');
    await page.waitForURL(/\/training-runs$/, WRITE);
    await page.locator('#app > *').first().waitFor();

    const row = page.getByRole('link', { name: /Rice Shower/ }).first();
    row.focus();
    await expect(row).toBeFocused();
    await page.keyboard.press('Enter');
    await page.waitForURL(/\/cockpit$/, WRITE);

    // Reflow: no sideways scroll at the narrow viewport with the Cockpit open.
    await page.setViewportSize({ width: 320, height: 900 });
    const overflow = await page.evaluate(
        () => document.documentElement.scrollWidth - document.documentElement.clientWidth,
    );
    expect(overflow, 'the cockpit scrolls sideways at 320px').toBeLessThanOrEqual(1);
});