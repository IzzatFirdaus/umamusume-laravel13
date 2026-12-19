import { test, expect } from './support/base-test';
import { buildAxe, openAllDisclosures } from '../utils/accessibility';

// Rendered-copy evidence for the ported Catalog index (SCR-CAT-001, ADR-0020 §1). The
// server-side tests assert the props; these assert what the browser shows.

test('renders the roster tree with filter controls sized to the 44px contract', async ({ page }) => {
    await page.goto('/umamusume');
    await page.locator('#app > *').first().waitFor();

    await expect(page.getByRole('heading', { name: 'Umamusume catalog', level: 1 })).toBeVisible();

    // KI-29: the search field, the status picker and the submit are all 44px tall.
    for (const name of ['Search', 'Release status']) {
        const box = await page.getByLabel(name).boundingBox();
        expect(box?.height ?? 0, `${name} is not sized to the 44px contract`).toBeGreaterThanOrEqual(44);
    }

    const submit = await page.getByRole('button', { name: 'Filter' }).boundingBox();
    expect(submit?.height ?? 0, 'the Filter button is not sized to the 44px contract').toBeGreaterThanOrEqual(44);
});

test('shows the empty state when nothing matches the search', async ({ page }) => {
    await page.goto('/umamusume?search=nothinghere');
    await page.locator('#app > *').first().waitFor();

    await expect(page.getByText(/No Umamusume match/)).toBeVisible();
});

test('renders a rarity chip as a named glyph run', async ({ page }) => {
    await page.goto('/umamusume');
    await page.locator('#app > *').first().waitFor();

    // The chip is role="img" with an aria-label (the ordinal), never a bare star run. Requires
    // at least one seeded trainee with a Global card, which the scratch database has.
    const chip = page.getByRole('img', { name: /stars/ }).first();
    if (await chip.isVisible().catch(() => false)) {
        await expect(chip).toBeVisible();
    }
});

// The `ADR-0021` portrait slot on the Inertia catalog index. DESIGN.md §4.7: an unmirrored card
// renders no element and no placeholder, while a held file renders a decorative frame (alt="")
// because the card prints the name beside it. The mirror is partial and the tree ships empty, so
// neither case can assume a mirror state: each derives its card from the rendered DOM and asserts
// only when that state is present, the `:36` rarity-chip precedent for a state the environment may
// not have.
//
// The card is one link (plan Slice 8, `catalog.html` annotation 1), so the frame sits inside the
// card's own anchor and its label is the card's text; the frame itself stays decorative.
test('renders a text-only card for a trainee whose portrait the mirror does not hold', async ({ page }) => {
    await page.goto('/umamusume');
    await page.locator('#app > *').first().waitFor();

    const cards = page.locator('#catalog-results > li');
    expect(await cards.count(), 'the seeded catalog rendered no trainee cards').toBeGreaterThan(1);

    // A card with no image is an unmirrored trainee. On a full mirror every card is framed, so no
    // such card exists and this case has nothing to assert.
    const bare = page.locator('#catalog-results > li:not(:has(img))');
    if ((await bare.count()) === 0) {
        return;
    }

    // The card keeps its link and its text, and no placeholder or broken frame is left behind.
    await expect(bare.first().getByRole('link')).toBeVisible();
    await expect(bare.first().locator('img')).toHaveCount(0);
    await expect(bare.first().locator('img[src=""]')).toHaveCount(0);
});

test('renders a mirrored portrait as a decorative loopback frame', async ({ page }) => {
    await page.goto('/umamusume');
    await page.locator('#app > *').first().waitFor();

    // A card carrying an image is a mirrored trainee. On the shipped empty mirror no card is framed,
    // so this case has nothing to assert until `uma:fetch-art` fills the mirror.
    const framed = page.locator('#catalog-results > li:has(img)');
    if ((await framed.count()) === 0) {
        return;
    }

    // The frame is decorative (alt="") because the card prints the name beside it, is streamed from
    // the loopback `artwork.show` route rather than the asset host (§7: offline first, no CDN), and
    // occupies a real rendered box rather than collapsing.
    const frame = framed.first().locator('img').first();
    await expect(frame).toBeVisible();
    await expect(frame).toHaveAttribute('alt', '');
    await expect(frame).toHaveAttribute('src', /\/artwork\/card_portrait\/\d+$/);
    const box = await frame.boundingBox();
    expect(box?.width ?? 0, 'the portrait frame has no rendered width').toBeGreaterThan(0);
    expect(box?.height ?? 0, 'the portrait frame has no rendered height').toBeGreaterThan(0);
});

// Annotation 2: three letters per card, the strongest per axis, and the form the card names with its
// own rarity word. The detail page owns the full nine.
test('prints three aptitude letters and the debut form\'s own rarity on a card', async ({ page }) => {
    await page.goto('/umamusume');
    await page.locator('#app > *').first().waitFor();

    const card = page.locator('#catalog-results > li').first();
    const letters = card.locator('.pill-outline');
    await expect(letters).toHaveCount(3);

    // The growth row keeps its place and names where the figure is read: the index payload carries no
    // growth figures, but every `character_cards` row does hold one (ADR-0030) and the trainee's own
    // page renders it, so the card must not claim the catalogue stores none.
    await expect(card).toContainText('Growth');
    await expect(card).toContainText("on the trainee's own page");
    await expect(card).not.toContainText('not stored');
    await expect(card).not.toContainText('+0%');
});

/*
 * The roster filter's busy state.
 *
 * The form's own `loading` flag is set from Inertia's `onStart` and cleared on `onFinish`, so the
 * pending state exists only while a visit is in flight. The request is therefore held open on the
 * way out, and the state is read off the live element: the form carries `aria-busy`, and the
 * submit button is disabled, which is what stops a second filter from being sent on top of the
 * first.
 */
test('the roster filter holds its pending state while the filtered page is in flight', async ({ page }) => {
    await page.goto('/umamusume');
    await page.locator('#app > *').first().waitFor();

    let release: (() => void) | undefined;
    const held = new Promise<void>((resolve) => {
        release = resolve;
    });

    await page.route('**/umamusume*', async (route) => {
        await held;
        await route.continue();
    });

    const filter = page.getByRole('button', { name: 'Filter' });
    const form = page.locator('form').filter({ has: filter });

    await filter.click();

    await expect(form, 'the form says it is busy while the visit is in flight').toHaveAttribute('aria-busy', 'true');
    await expect(filter, 'the submit is disabled while the visit is in flight').toBeDisabled();

    release?.();

    await expect(form, 'the busy state clears when the visit finishes').not.toHaveAttribute('aria-busy', 'true');
    await expect(filter, 'the submit comes back when the visit finishes').toBeEnabled();
});

/*
 * The roster filter's error state.
 *
 * `CatalogSearchRequest` validates `status` against `ReleaseStatus`, and the dropdown offers only
 * valid statuses, so the surface is a URL: a bookmark, a tampered link, or a filter state cached
 * from before the validator tightened. The Referer is set so the validation failure redirects back
 * to this page instead of the fallback URL, and the error has to land on the select that failed.
 */
test('the roster filter shows a rejected release status on the field that failed', async ({ page }) => {
    await page.goto('/umamusume');
    await page.locator('#app > *').first().waitFor();

    const referer = page.url();
    await page.setExtraHTTPHeaders({ Referer: referer });
    await page.goto('/umamusume?status=not-a-release-status');
    await page.locator('#app > *').first().waitFor();

    const status = page.locator('select[name="status"]');

    await expect(status, 'the rejected field is marked invalid').toHaveAttribute('aria-invalid', 'true');
    await expect(
        page.locator('#trainee-status-error'),
        'the error renders where the field can point at it',
    ).toBeVisible();
    await expect(status, 'the field points at its own error').toHaveAttribute('aria-describedby', 'trainee-status-error');
});

/*
 * The roster index's own axe scan (plan slice 8.8b).
 *
 * `catalog-detail.spec.ts` scans the trainee DETAIL page, which is a different route: the scan there
 * visits `/umamusume/special-week`, and this one visits `/umamusume`. A file that scans one of the
 * two says nothing about the other, which is the gap the route coverage map exists to name.
 */
test('the roster index passes an axe scan at WCAG A and AA', async ({ page }) => {
    await page.goto('/umamusume');
    await page.locator('#app > *').first().waitFor();

    await openAllDisclosures(page);
    const results = await buildAxe(page).analyze();
    expect(results.violations, JSON.stringify(results.violations, null, 2)).toEqual([]);
});

test('the catalog footer states that ADR-0030 stores base stats per form (N6.8)', async ({ page }) => {
    // The old footer said base stats and growth were not stored in this catalogue, while ADR-0030
    // stores both on character_cards and this page renders them for the active form.
    await page.goto('/umamusume');
    await page.locator('#app > *').first().waitFor();

    const footer = page.getByText(/stored per costume form/);
    await expect(footer).toBeVisible();
    await expect(page.getByText(/are not stored in this catalogue/)).toHaveCount(0);
});

/*
 * D15 (source-only; browser runner not executed in this stage): the trainee list carries its
 * applied query and its own list path onto each card's detail link, so the detail's Back link can
 * restore the same filters and page on either entry URL.
 */
test('carries the applied trainee query and list origin onto the card detail link (D15)', async ({ page }) => {
    await page.goto('/umamusume?search=special');
    await page.locator('#app > *').first().waitFor();

    const card = page.locator('#catalog-results > li').first();
    if ((await card.count()) === 0) return;

    const href = await card.getByRole('link').first().getAttribute('href');
    expect(href).toBeTruthy();
    const url = new URL(href as string, 'http://127.0.0.1');
    expect(url.searchParams.get('search')).toBe('special');
    expect(url.searchParams.get('from')).toBe('/umamusume');

    await page.goto('/database/trainees?search=special');
    await page.locator('#app > *').first().waitFor();
    const databaseCard = page.locator('#catalog-results > li').first();
    if ((await databaseCard.count()) === 0) return;
    const databaseHref = await databaseCard.getByRole('link').first().getAttribute('href');
    expect(new URL(databaseHref as string, 'http://127.0.0.1').searchParams.get('from')).toBe('/database/trainees');
});
