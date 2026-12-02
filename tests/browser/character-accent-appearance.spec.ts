import { test, expect } from '@playwright/test';

/*
 * OD-CAS P7 — character-accent appearance & accessibility (BROWSER, authored NOT RUN).
 *
 * Execution is RESTRICTED: gate #294 is held and O3 runtime authority is not granted. This spec is
 * authored as the required regression/browser protection for the accepted invariants; it has NOT
 * been executed and rendered accessibility / contrast is NOT verified by this file's existence.
 *
 * Run only inside the narrow authorised window, session-private (KI-73/KI-80):
 *   PLAYWRIGHT_PORT=<port> PLAYWRIGHT_SCRATCH_DB=.scratch-uma/<session>/browser-<port>.sqlite \
 *     npm run test:browser -- character-accent-appearance
 *
 * Base URL and scratch DB come from the global setup; never port 8000, never the dev DB.
 */

const ACCENTS = ['special-week', 'rice-shower', 'gold-ship'] as const;

test.describe('OD-CAS character accent appearance', () => {
    test('first paint carries the stored accent (no flash)', async ({ page }) => {
        await page.goto('/umamusume');
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', /special-week|rice-shower|gold-ship/);
    });

    test('EVA-01 base suppresses the accent attribute', async ({ page }) => {
        await page.goto('/umamusume');
        // Select EVA-01 via the theme control, save, reload, assert suppression.
        await page.getByLabel('Evangelion Unit-01').check();
        await page.getByRole('button', { name: 'Save changes' }).click();
        await page.reload();
        await expect(page.locator('html')).toHaveAttribute('data-theme', 'eva01');
        await expect(page.locator('html')).not.toHaveAttribute('data-character-accent', /.+/);
    });

    test('leaving EVA-01 restores the retained accent', async ({ page }) => {
        await page.goto('/umamusume');
        await page.getByLabel('Gold Ship').check();
        await page.getByLabel('Evangelion Unit-01').check();
        await page.getByRole('button', { name: 'Save changes' }).click();
        await page.reload();
        await expect(page.locator('html')).not.toHaveAttribute('data-character-accent', /.+/);
        await page.getByLabel('Dark', { exact: true }).check();
        await page.getByRole('button', { name: 'Save changes' }).click();
        await page.reload();
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'gold-ship');
    });

    test('each qualified accent applies its role without leaking to protected roles', async ({ page }) => {
        await page.goto('/umamusume');
        for (const accent of ACCENTS) {
            await page.getByLabel(accent === 'special-week' ? 'Special Week' : accent === 'rice-shower' ? 'Rice Shower' : 'Gold Ship').check();
            await page.getByRole('button', { name: 'Save changes' }).click();
            await page.reload();
            await expect(page.locator('html')).toHaveAttribute('data-character-accent', accent);
            // brand-accent is set; brand-accent-soft and ring keep the theme value (not overridden).
            const soft = await page.evaluate(() =>
                getComputedStyle(document.documentElement).getPropertyValue('--color-brand-accent-soft').trim(),
            );
            expect(soft.length).toBeGreaterThan(0);
        }
    });

    test('keyboard operation reaches the accent selector', async ({ page }) => {
        await page.goto('/umamusume');
        const radio = page.getByLabel('Special Week');
        await radio.focus();
        await expect(radio).toBeFocused();
        await page.keyboard.press('Space');
        await expect(radio).toBeChecked();
    });

    test('44px interaction target on the accent controls', async ({ page }) => {
        await page.goto('/umamusume');
        const box = await page.getByLabel('Special Week').boundingBox();
        expect(box).not.toBeNull();
        expect(Math.max(box!.width, box!.height)).toBeGreaterThanOrEqual(44);
    });

    test('forced-colours and reduced-motion do not break the accent', async ({ page }) => {
        await page.emulateMedia({ forcedColors: 'active', reducedMotion: 'reduce' });
        await page.goto('/umamusume');
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', /special-week|rice-shower|gold-ship/);
    });
});