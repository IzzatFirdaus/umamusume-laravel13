import { test, expect } from './support/base-test';

/*
 * S9.3 — the six reference sub-pages share one pattern, and this file is the pattern's pin.
 *
 * What the HFW asks of every area page, asserted once per area rather than one bespoke case each:
 *
 *   - the same **sub-navigation strip** the hub carries, so "way back" is a strip and not a browser
 *     gesture (`database.html`);
 *   - the **breadcrumb** in the top bar naming `Database` and the area;
 *   - no second `h1` — the area page heads its own document.
 *
 * The per-page content (honesty columns, caveats, retry rules, provenance rows) is each page's own
 * spec: `database.spec.ts` for the hub, the Events/Races/ShopItems/Sparks cases, and the axe scans.
 * This file's subject is the shared frame, which is exactly what drifted when three of the nine areas
 * were missing the strip.
 */

const AREAS = [
    { path: '/database/sources', label: 'Data sources' },
    { path: '/database/scenarios', label: 'Scenarios' },
    { path: '/database/races', label: 'Races' },
    { path: '/database/events', label: 'Events' },
    { path: '/database/shop-items', label: 'Shop Items' },
    { path: '/database/sparks', label: 'Sparks' },
    { path: '/database/skills', label: 'Skills' },
    { path: '/database/supports', label: 'Support Cards' },
    { path: '/database/trainees', label: 'Trainees' },
];

for (const area of AREAS) {
    test(`${area.label}: carries the area strip and the Database breadcrumb`, async ({ page }) => {
        await page.goto(area.path, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        // One `h1` per page; the area's name is not restated as a second top-level heading.
        await expect(page.getByRole('heading', { level: 1 })).toHaveCount(1);

        // The shared strip, which is the hub's own nav component.
        await expect(page.getByRole('navigation', { name: 'Reference data areas' })).toBeVisible();

        // The top-bar crumb: Database, then the area. The crumb is one span (`data-shell-crumb`) with
        // a link for the ancestors and bold text for where the Trainer is, not a nav landmark.
        const crumb = page.locator('[data-shell-crumb]');
        await expect(crumb.getByRole('link', { name: 'Database' })).toBeVisible();
        await expect(crumb.getByText(area.label, { exact: true }).first()).toBeVisible();
    });
}

test('the hub still carries the nine-tile grid, the strip and the verification date', async ({ page }) => {
    await page.goto('/database', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    await expect(
        page.getByRole('navigation', { name: 'Reference data', exact: true }).getByRole('listitem'),
    ).toHaveCount(9);
    await expect(page.getByRole('navigation', { name: 'Reference data areas' })).toBeVisible();
    // A verification date, never "updated today".
    await expect(page.getByText(/verified 2026-11-02/i).first()).toBeVisible();
    await expect(page.getByText(/updated today/i)).toHaveCount(0);
});

test('the area strip leads to the dedicated Database lists and restores the race list query on return (D15)', async ({ page }) => {
    await page.goto('/database', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    const strip = page.getByRole('navigation', { name: 'Reference data areas' });
    await expect(strip.getByRole('link', { name: 'Trainees', exact: true })).toHaveAttribute('href', '/database/trainees');
    await expect(strip.getByRole('link', { name: 'Support cards', exact: true })).toHaveAttribute('href', '/database/supports');
    await expect(strip.getByRole('link', { name: 'Skills', exact: true })).toHaveAttribute('href', '/database/skills');

    // The library URLs still mark the same area current through the aliases.
    await page.goto('/umamusume', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await expect(page.getByRole('navigation', { name: 'Reference data areas' }).locator('.subnav-item.is-current')).toHaveText(['Trainees']);

    // A race detail opened from a sorted, paged list restores that query through the Races crumb.
    const { seedRaceSlots, removeRaceSlots } = await import('../utils/race-slots');
    const seeded = seedRaceSlots();
    try {
        await page.goto('/database/races?q=Fixture&sort=distance&direction=desc&pageSize=1&page=2', { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();
        const table = page.getByRole('region', { name: 'Race slots, scrollable' });
        const link = table.getByRole('rowheader').getByRole('link').first();
        const href = await link.getAttribute('href');
        expect(href).toBeTruthy();
        const url = new URL(href as string, 'http://127.0.0.1');
        expect(url.searchParams.get('sort')).toBe('distance');
        expect(url.searchParams.get('direction')).toBe('desc');
        expect(url.searchParams.get('from')).toBe('/database/races');

        await page.goto(`${url.pathname}${url.search}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();
        await page.locator('[data-shell-crumb]').getByRole('link', { name: 'Races' }).click();
        await expect(page).toHaveURL(/\/database\/races\?.*sort=distance.*direction=desc.*page=2/);
    } finally {
        removeRaceSlots(seeded);
    }
});
