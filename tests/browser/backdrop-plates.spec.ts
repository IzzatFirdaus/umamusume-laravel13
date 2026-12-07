import { expect, test } from './support/base-test';

/*
 * The identity backdrop (DESIGN.md §2.1): one `body.app-backdrop` utility, one `--backdrop-image`
 * per theme, and a page-colour fill underneath it.
 *
 * Two states are asserted per theme, because the plate is decorative and must never be load-bearing:
 *
 *   - artwork present: `body`'s computed `background-image` resolves to that theme's own hashed
 *     plate. A theme that silently inherits another theme's art is the failure this pins — eva01
 *     used to opt out with `none` before the Unit-01 commission.
 *   - artwork absent: with every plate request aborted, the page still paints `--color-page` and
 *     the ink tokens still resolve, so a missing image degrades to a flat theme page rather than
 *     an unstyled one. That is the fallback behaviour `/img/backdrop.webp` was assumed to provide.
 *
 * The plates are build assets, so this only holds against a built bundle or the dev server; both
 * resolve the same `image-set` and the browser picks the 1x candidate at the default DPR of 1.
 */

const THEMES = [
    { theme: 'light', plate: /backdrop-daybreak-1920/ },
    { theme: 'dark', plate: /backdrop-midnight-1920/ },
    { theme: 'eva01', plate: /backdrop-eva01-1920/ },
] as const;

async function bodyStyles(page: import('@playwright/test').Page) {
    return page.evaluate(() => {
        const style = getComputedStyle(document.body);

        return {
            image: style.backgroundImage,
            colour: style.backgroundColor,
            ink: getComputedStyle(document.documentElement).getPropertyValue('--color-ink').trim(),
        };
    });
}

test('each theme paints its own plate and degrades to the page fill without it', async ({ page }) => {
    await page.goto('/', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    for (const { theme, plate } of THEMES) {
        await test.step(`${theme}: artwork present`, async () => {
            await page.evaluate((value) => document.documentElement.setAttribute('data-theme', value), theme);

            const { image, colour } = await bodyStyles(page);
            expect(image, `${theme} does not resolve its own plate`).toMatch(plate);
            expect(colour, `${theme} paints no page fill under the plate`).not.toBe('rgba(0, 0, 0, 0)');
        });
    }

    // Artwork absent: abort every plate so the browser's image load fails, then re-read the same
    // two properties. The fill and the ink token are what a user would actually see.
    await page.route(/backdrop-[a-z0-9]+-\d+-[A-Za-z0-9_]+\.webp/, (route) => route.abort());

    for (const { theme } of THEMES) {
        await test.step(`${theme}: artwork absent`, async () => {
            await page.evaluate((value) => document.documentElement.setAttribute('data-theme', value), theme);

            const { colour, ink } = await bodyStyles(page);
            expect(colour, `${theme} loses its page fill when the plate fails`).not.toBe('rgba(0, 0, 0, 0)');
            expect(ink, `${theme} loses --color-ink when the plate fails`).not.toBe('');
        });
    }
});
