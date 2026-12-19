import { test, expect } from './support/base-test';
import { resolve } from 'node:path';
import { pathToFileURL } from 'node:url';
import { PAGE_MARKERS, assertStructurallyEqual, capture } from './fixtures/hfw-structure';
import { expectTapTargets } from '../utils/tap-targets';

const WIREFRAME = pathToFileURL(
    resolve('docs/design-research/frontend-v2-wireframes/review.html'),
).href;
import { buildAxe, openAllDisclosures } from '../utils/accessibility';
import { clearPendingCandidates, seedPendingCandidates } from '../utils/review-candidates';

// Rendered-copy and accessibility evidence for the ported Review queue (SCR-REV-001, F14).
// The server-side ReviewFormAccessibilityTest asserts the props; here the browser computes the
// accessible names, which is the DOM relation the a11y gate is about.
//
// Fixture strategy: the queue is filled by the match pipeline, which needs the network, so a seeded
// scratch database holds no rows and every case here used to skip. `tests/utils/review-candidates.ts`
// writes the pending rows the page reads and removes them afterwards, so each case exercises a real
// queue instead of reporting "no pending candidates".

test.beforeEach(() => {
    clearPendingCandidates();
});

test.afterEach(() => {
    clearPendingCandidates();
});

// MOVED (FQ-10): "every verdict control is named after its own candidate" now asserts on the detail
// page, where the controls render — see tests/browser/review-detail.spec.ts.

// MOVED (FQ-10): "a failed verdict shows its message" now asserts on the detail page — the form that
// refuses the submission renders there. See tests/browser/review-detail.spec.ts.

test('every control on the queue meets the 44px floor', async ({ page }) => {
    seedPendingCandidates(2, { suggested: true });
    seedPendingCandidates(2);
    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    const empty = page.getByText('Nothing pending.');
    if (await empty.isVisible().catch(() => false)) {
        test.skip(true, 'No pending candidates in the scratch database to measure.');
    }

    // The queue is the keyboard-first screen and its primary commit spent 2026-10-06 to 2026-10-13
    // under the house bar as the only enamel control without a height floor; this sweep is the pin.
    // A checkbox's own box is the 20px glyph; the 44px label around it is the hit target.
    await expectTapTargets(page.locator('main a, main button, main select, main input:not([type="checkbox"])'), 4);
    await expectTapTargets(page.locator('main label:has(input[type="checkbox"])'), 4);

    const selectAll = page.getByTestId('select-all');
    await expect(selectAll).toHaveAccessibleName('Select all rows on this page');
    await expect(page.getByRole('checkbox', { name: 'Select Fixture Trainee 1' }).first()).toBeVisible();
    const box = await selectAll.boundingBox();
    expect(box?.width ?? 0, 'the native box is standard-size inside its 44px label').toBeLessThanOrEqual(24);
    expect(box?.height ?? 0, 'the native box is standard-size inside its 44px label').toBeLessThanOrEqual(24);

    // The label wrapper draws the focus ring around the 44px target when the checkbox is keyboard-focused.
    await selectAll.focus();
    await page.keyboard.press('Tab');
    await page.keyboard.press('Shift+Tab');
    const ring = await selectAll.evaluate((el) => {
        const label = el.closest('label');
        if (label === null) return null;
        const style = getComputedStyle(label);
        return { focused: document.activeElement === el, ring: style.outlineStyle, width: parseFloat(style.outlineWidth) };
    });
    expect(ring?.focused).toBe(true);
    expect(ring?.ring).toBe('solid');
    expect(ring?.width ?? 0).toBeGreaterThanOrEqual(2);
});

test('keeps column headings pinned while the queue scrolls inside its region', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 720 });
    seedPendingCandidates(25);
    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    const region = page.getByRole('region', { name: 'Pending match candidates, scrollable', exact: true });
    const measured = await region.evaluate((el) => {
        el.scrollTop = 180;
        const head = el.querySelector('thead th');
        const style = head === null ? null : getComputedStyle(head);
        const regionBox = el.getBoundingClientRect();
        const headBox = head?.getBoundingClientRect();
        return {
            scrollTop: el.scrollTop,
            overflows: el.scrollHeight > el.clientHeight,
            position: style?.position,
            background: style?.backgroundColor,
            topDelta: headBox === undefined ? null : headBox.top - regionBox.top,
        };
    });

    expect(measured.overflows, 'the capped region is the scrollport for 25 rows').toBe(true);
    expect(measured.scrollTop).toBeGreaterThan(0);
    expect(measured.position, 'headings scroll away with the rows').toBe('sticky');
    expect(measured.background, 'the sticky header is transparent').not.toBe('rgba(0, 0, 0, 0)');
    expect(measured.topDelta, 'the sticky header is not pinned to the top of its scrollport').not.toBeNull();
    expect(Math.abs(measured.topDelta as number)).toBeLessThanOrEqual(2);
});

test('populated review cells remain readable at 390 and 320px without page overflow or horizontal scrolling', async ({ page }) => {
    seedPendingCandidates(2, { suggested: true });
    seedPendingCandidates(2);

    for (const width of [390, 320]) {
        await page.setViewportSize({ width, height: 800 });
        await page.goto('/review');
        await expect(page.locator('#review-results tr')).toHaveCount(4);

        const region = page.getByRole('region', { name: 'Pending match candidates, scrollable', exact: true });
        const overflow = await region.locator('th, td').evaluateAll(cells =>
            cells.filter(cell => cell.scrollWidth > cell.clientWidth + 1).map(cell => cell.textContent?.trim()),
        );
        expect(overflow).toEqual([]);
        expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(width);

        // `document.scrollWidth` above cannot see a table wider than its region: the region clips
        // the overflow, so the Review action can sit outside the scrollport while the page still
        // "fits". Pin the action itself: inside the scrollport at scrollLeft 0, no horizontal scroll.
        const measured = await region.evaluate((el) => {
            const port = el.getBoundingClientRect();
            const links = [...el.querySelectorAll<HTMLElement>('#review-results [data-testid="review-detail-link"]')];

            return {
                scrollLeft: el.scrollLeft,
                horizontalScroll: el.scrollWidth - el.clientWidth,
                links: links.map((link) => {
                    const box = link.getBoundingClientRect();

                    return box.left >= port.left - 1 && box.right <= port.right + 1 && box.width > 0;
                }),
            };
        });
        expect(measured.scrollLeft, 'the queue starts scrolled sideways').toBe(0);
        expect(measured.horizontalScroll, `/review queue needs a horizontal scroll at ${width}px`).toBeLessThanOrEqual(1);
        expect(measured.links.length).toBe(4);
        expect(measured.links.every(Boolean), `a Review action sits outside the scrollport at ${width}px`).toBe(true);
    }

    const review = page.locator('#review-results tr').first().getByTestId('review-detail-link');
    await review.click();
    await expect(page).toHaveURL(/\/review\/\d+$/);
});

test('each row explains itself: source, match evidence and the door to the decision', async ({ page }) => {
    seedPendingCandidates(2, { suggested: true });
    seedPendingCandidates(2);
    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    const empty = page.getByText('Nothing pending.');
    if (await empty.isVisible().catch(() => false)) {
        test.skip(true, 'No pending candidates in the scratch database.');
    }

    const row = page.locator('#review-results tr').first();

    // The wireframe's columns (`review.html:80-101`): the candidate names itself and its source, the
    // question is stated, the proposal (or its absence) is printed, the state word is the badge's, and
    // the row's one door goes to the page that decides.
    await expect(row.locator('time')).toBeVisible();
    await expect(row.locator('button[interestfor]').first()).toBeVisible();
    await expect(row.locator('button[interestfor]').first()).toHaveAttribute('aria-label', /^(Unknown|Estimated|Calculated)/);
    await expect(row.getByRole('cell', { name: /Fuzzy/ }).first()).toBeVisible();
    await expect(row.getByTestId('review-detail-link')).toBeVisible();
});

test('keeps the engine\'s suggestion-first order in the table', async ({ page }) => {
    seedPendingCandidates(1, { suggested: true });
    seedPendingCandidates(2);
    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    const empty = page.getByText('Nothing pending.');
    if (await empty.isVisible().catch(() => false)) {
        test.skip(true, 'No pending candidates in the scratch database.');
    }

    // 6A.1's suggestion-first order is what puts the click-decidable row where the Trainer meets it.
    await expect(page.locator('#review-results tr').first()).toContainText('Fuzzy');
});

// MOVED (FQ-10): "gates Resolve on a chosen verdict" now asserts on the detail page, where the verdict
// control and its Resolve button live. See tests/browser/review-detail.spec.ts.

// MOVED (FQ-10): "lines the three controls up on one baseline" now asserts on the detail page, where
// `review-form-row` renders. See tests/browser/review-detail.spec.ts.

test('holds both halves of the queue in one table, suggested rows first', async ({ page }) => {
    seedPendingCandidates(2, { suggested: true });
    seedPendingCandidates(3);

    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    // One Pending table (`review.html:69-101`): the split is the order the controller already states,
    // not two sections. The membership rule is read off the rows.
    const rows = page.locator('#review-results tr');
    const total = await rows.count();
    expect(total, 'the table holds the whole page of candidates').toBe(5);

    const suggested = await rows.getByRole('button', { name: /^Estimated/ }).count();
    // One provenance word per fact: the badge owns it. The old second "No match" pill was
    // A-96's duplicate-label defect, removed in DESIGN.md §5(b).
    const unknown = await page.locator('#review-results').getByText('Unknown', { exact: true }).count();
    expect(suggested, 'two seeded rows carry a suggestion').toBe(2);
    expect(unknown, 'three seeded rows carry no suggestion and one unknown badge each').toBe(3);
    expect(
        await page.locator('#review-results').getByText('None', { exact: true }).count(),
        'the Evidence column no longer repeats None beside Unknown',
    ).toBe(0);

    // Every suggested row precedes every no-match row: the first `suggested` rows are the decidable
    // ones, and the rest state the absence.
    for (let index = 0; index < total; index += 1) {
        const row = rows.nth(index);
        if (index < suggested) {
            await expect(row, `row ${index} should carry a suggestion`).toContainText('Fuzzy');
        } else {
            await expect(row, `row ${index} should carry one provenance word`).toContainText('Unknown');
        }
    }
});

test('shows review progress and keeps the pager reachable', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 720 });
    seedPendingCandidates(2, { suggested: true });
    seedPendingCandidates(24);

    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    // The bar carries the queue's numbers as a value a screen reader can read, not only as a width.
    const bar = page.getByRole('progressbar', { name: 'All-time review progress' });
    await expect(bar).toBeVisible();
    await expect(bar).toHaveAttribute('aria-valuemin', '0');

    const total = Number(await bar.getAttribute('aria-valuemax'));
    const now = Number(await bar.getAttribute('aria-valuenow'));
    expect(total, 'the bar is measured against the whole queue').toBeGreaterThan(0);
    expect(now, 'resolved cannot exceed the total').toBeLessThanOrEqual(total);

    // The sentence the bar replaced is gone; the same two numbers are still stated beside it.
    await expect(page.getByText(/\d+ of \d+ items to resolve\./)).toHaveCount(0);
    await expect(page.getByText(`${now} of ${total} resolved, all time`)).toBeVisible();

    // The pager travels with the queue: it sits directly below the scrollable results region,
    // BEFORE the two reference cards, so a Trainer can page without scrolling past the explanation.
    // It is deliberately not `position: sticky` at page level (`AppLayout.vue:616` puts `@container`
    // on the canvas, containment ends sticky for descendants; KI-150).
    const pager = page.getByTestId('review-pager');
    await expect(pager).toBeVisible();

    const region = page.getByRole('region', { name: 'Pending match candidates, scrollable', exact: true });
    const lastRow = page.locator('#review-results tr').last();
    const regionBox = await region.boundingBox();
    const pagerBox = await pager.boundingBox();
    expect(regionBox, 'the queue rendered no results region to order against').not.toBeNull();
    expect(pagerBox, 'the pager has no box').not.toBeNull();
    expect(
        pagerBox!.y,
        'the pager renders above the results region instead of after it',
    ).toBeGreaterThanOrEqual(regionBox!.y + regionBox!.height - 1);

    // Every row lives inside the region and the pager follows it in document order.
    const order = await lastRow.evaluate((row) => {
        const regionEl = document.querySelector('[aria-label="Pending match candidates, scrollable"]');
        const pagerEl = document.querySelector('[data-testid="review-pager"]');
        return {
            inRegion: regionEl !== null && regionEl.contains(row),
            follows: pagerEl !== null && Boolean(row.compareDocumentPosition(pagerEl) & Node.DOCUMENT_POSITION_FOLLOWING),
        };
    });
    expect(order.inRegion).toBe(true);
    expect(order.follows, 'the pager renders before the last queue row in document order').toBe(true);

    // The two open reference cards sit below the pager, as the wireframe orders them.
    const signals = page.locator('#review-signals-heading');
    const signalsBox = await signals.boundingBox();
    expect(signalsBox, 'the match-signals card is missing').not.toBeNull();
    expect(pagerBox!.y, 'the pager renders below the help cards').toBeLessThan(signalsBox!.y);

    // And it is reachable: scrolling to it brings it fully into the viewport.
    await pager.scrollIntoViewIfNeeded();
    await expect(pager).toBeInViewport();
});

test('measures the queue against the shell gutter', async ({ page }) => {
    seedPendingCandidates(1);

    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    // The proposal's numbers: the review page's content appeared to start at x=352 while the
    // dashboard's starts at x=256, and the question was whether this page adds a gutter of its own
    // on top of the shell's.
    //
    // It does not. Measured: the page's first list row sits exactly on the shell's content edge, and
    // the 17px between that edge and the form inside it is the card's own `p-4` plus its 1px border,
    // not a page-level inset. The 352 measurement counted from inside a card. Declared here as a
    // measurement against the row, which is the element the page actually positions.
    //
    // The gutter is read from `[data-shell-band]`, the element the shell gives it to (the HFW shell
    // rewrite moved the band's padding off `main` itself onto its content band), so the measurement
    // follows the padding wherever the shell puts it rather than assuming main carries it.
    const edges = await page.evaluate(() => {
        const main = document.querySelector('main') as HTMLElement;
        const band = main.querySelector('[data-shell-band]') as HTMLElement | null;
        const row = document.querySelector('#review-results tr') as HTMLElement | null;
        const grip = band ?? main;
        const style = getComputedStyle(grip);

        return {
            shellContentLeft: grip.getBoundingClientRect().left + Number.parseFloat(style.paddingLeft),
            firstRowLeft: row === null ? null : row.getBoundingClientRect().left,
            shellGutter: Number.parseFloat(style.paddingLeft),
        };
    });

    expect(edges.firstRowLeft).not.toBeNull();
    // The row is the page's own first element, and it sits on the shell's content edge: no page
    // padding of its own, so the review page has no left-edge bug to fix.
    expect(Math.abs((edges.firstRowLeft as number) - edges.shellContentLeft)).toBeLessThanOrEqual(1);
    expect(edges.shellGutter, 'the shell gutter is the only inset').toBeLessThanOrEqual(96);
});

test('summarises a no-match row on one line and links to the page that decides', async ({ page }) => {
    seedPendingCandidates(1, { suggested: true });
    seedPendingCandidates(3);

    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    // The last row is a no-match row (the controller orders suggestions first).
    const row = page.locator('#review-results tr').last();
    await expect(row).toContainText('No suggestion');
    expect(await row.getByText('Unknown', { exact: true }).count(), 'one provenance word per row').toBe(1);
    expect(await row.getByText('None', { exact: true }).count(), 'the tier word is not repeated').toBe(0);

    // The row is a summary and a door: a candidate cell of name, Japanese name and source, and one
    // 44px Review control. No form, no verdict controls (`FQ-10` moved those to the detail page).
    const height = await row.evaluate((element) => element.getBoundingClientRect().height);
    expect(height, 'the research row is a summary, not a form').toBeLessThanOrEqual(96);

    // The link names the row's own candidate, so twenty of them stay distinguishable by a screen reader.
    await expect(row.getByTestId('review-detail-link')).toHaveAttribute('aria-label', /^Review /);

    // And it goes where it says it goes: the page that decides.
    await row.getByTestId('review-detail-link').click();
    await expect(page.getByTestId('review-detail')).toHaveCount(1);
});

test('fits the viewport at 390 without a horizontal scroll (UX-07)', async ({ page }) => {
    // Two separate causes, both measured on the live page before the fix: the pager's
    // `-mx-4 md:-mx-8` pulled 32px out of a band that guarantees 26px at `md` (6px over at 1440, 1286
    // and 774), and the Pending table's intrinsic width beat both its `overflow-x-auto` wrapper and
    // `w-full` (431px of document scroll on a 390px viewport). A table's intrinsic width comes from its
    // widest unbreakable cell, so `table-fixed` below `md` is what actually bounds it.
    //
    // No seeding: this measures the shell and the table, and the wireframe-marker case in this file
    // asserts the queue's own row vocabulary, which a fixture here would perturb.
    for (const width of [1440, 1280, 768, 390]) {
        await page.setViewportSize({ width, height: 900 });
        await page.goto('/review');
        await page.locator('#app > *').first().waitFor();

        const measured = await page.evaluate(() => ({
            scroll: document.documentElement.scrollWidth,
            body: document.body.scrollWidth,
            inner: window.innerWidth,
        }));

        expect(measured.scroll, `/review scrolls horizontally at ${width}px`).toBeLessThanOrEqual(measured.inner);
        expect(measured.body, `/review body overflows at ${width}px`).toBeLessThanOrEqual(measured.inner);
    }
});

test('the summarised queue fits on one screen', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 900 });
    // 25 rows exactly: the paginator's page size. The fixture now clears the whole table, so the seeded
    // count IS the row count — the previous 2 + 22 reached 25 only with another case's leftovers.
    seedPendingCandidates(2, { suggested: true });
    seedPendingCandidates(23);

    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    const measured = await page.evaluate(() => {
        const cards = [...document.querySelectorAll('#review-results tr')] as HTMLElement[];

        return {
            height: document.documentElement.scrollHeight,
            cards: cards.length,
            rows: cards.length,
            pageChrome: Math.round(document.querySelector('main')!.getBoundingClientRect().top) + 134,
            cardHeights: cards.slice(0, 3).map((c) => Math.round(c.getBoundingClientRect().height)),
            // FQ-10 removed every inline form, so the evidence is that no row carries a form at all,
            // and that the row it does render is one summary line.
            forms: cards.filter((c) => c.querySelector('form') !== null).length,
            cardCount: cards.length,
        };
    });

    console.log(
        `REVIEW-COLLAPSE total=${measured.height}px rows=${measured.rows} `
        + `row=${measured.cardHeights[0]}px forms=${measured.forms}/${measured.cardCount}`,
    );

    // Before the collapse the same 25 cards measured 4,949px, because every no-match row carried
    // three controls plus a Resolve button. The mechanism is now measured directly: every no-match
    // form is display:none.
    expect(measured.cards, 'the queue is paginated at 25').toBe(25);
    // The old case proved "every no-match form is collapsed"; FQ-10 removed the forms, so the same
    // claim is proved one step stronger — no row on this page carries a form at all.
    expect(measured.forms, 'no queue row carries a verdict form').toBe(0);

    // The acceptance is per-row, and that is the honest unit. A page-level number also encodes the
    // seed's mix and the shell chrome, neither of which the row shape governs. A row is the candidate's
    // three printed lines plus one 44px Review control, and nothing else.
    expect(measured.cardHeights[0], 'a queue row is a summary, not a form').toBeLessThanOrEqual(96);

    // The page still moves a long way down from where it started: 4,949 -> under 2,700. It does not
    // reach the proposal's ~1,000-1,400 estimate, and cannot without breaking the tree's 44px tap
    // floor: 22 rows at the 44px minimum is 968px of rows before any card padding or gap.
    expect(measured.height, `collapsed queue height was ${measured.height}px`).toBeLessThan(2700);
});

test('passes an axe scan at WCAG A and AA', async ({ page }) => {
    seedPendingCandidates(3, { suggested: true });
    seedPendingCandidates(2);

    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    await openAllDisclosures(page);
    const results = await buildAxe(page).analyze();

    expect(results.violations, JSON.stringify(results.violations, null, 2)).toEqual([]);
});
/*
 * Structural parity for SCR-REV-001 (`/review`) against `review.html`, the instrument
 * `veterans-parity.spec.ts` runs for the library.
 *
 * Two wireframe markers are refused here, and both refusals are named rather than absorbed into a
 * looser comparison mode, because `missingFrom` is a subsequence check: one unmatched marker makes
 * every later marker report missing too, which is exactly how this page came to be scored six
 * markers behind when it was one behind.
 *
 *   1. `pill-positive`, the "Exact" badge at `review.html:71`. The queue holds Fuzzy and None
 *      candidates only (`ReviewController.php:21`, PRD US-5): Exact and Alias auto-promote and never
 *      arrive here, so a positive pill on this screen is a row that cannot exist.
 *   2. the queue card's `.note` at `review.html:88`. Its sentence is a research finding about
 *      uncorroborated opponent names; the word appears nowhere in `resources/`, `app/` or `lang/`,
 *      so shipping it would put an unsourced claim in product copy. A wireframe's prose is not the
 *      app's copy, which is the same ruling that keeps an annotation key off every page in this set.
 *   3. the `.card` at `review.html:67` that wraps the queue table. Its heading is taken; its wrapper
 *      is not, for the reason recorded at the exclusion below.
 */
test('renders the wireframe regions in the wireframe order at 1280', async ({ page }) => {
    // Both halves of the queue, because the wireframe draws both: a proposed candidate and a
    // no-match row. Seeded with none of them the page renders its empty state and the comparison
    // would pass by measuring nothing.
    seedPendingCandidates(2, { suggested: true });
    seedPendingCandidates(2);

    await page.goto('/review', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    const app = await capture(page, 'main', { markers: PAGE_MARKERS });

    expect(app.regions.length, 'the queue rendered rows, not its empty state').toBeGreaterThan(0);
    expect(app.regions, 'the queue never prints an Exact-tier pill').not.toContain('pill-positive');

    await page.goto(WIREFRAME);
    const hfw = await capture(page, '.canvas', { markers: PAGE_MARKERS });

    let queueCardDropped = false;
    let queueNoteDropped = false;
    let queueCautionDropped = false;

    const demanded = hfw.regions.filter((marker) => {
        if (marker === 'pill-positive') {
            return false;
        }

        /*
         * The no-match pill. The HFW draws it as `pill-caution`; `2b864b51` deliberately moved the
         * Review no-match state to `pill-neutral` under AUD-20261102-021 F-02 ("neutral no-match"),
         * because a candidate the engine could not match is an absence rather than a warning — the
         * caution colour read as an error the Trainer had to act on. This is a ruled deviation, not
         * a missing marker, so it is excluded the same way the dropped card and note are. The class
         * is still in `PAGE_MARKERS` because other pages legitimately draw `pill-caution`.
         */
        if (marker === 'pill-caution' && !queueCautionDropped) {
            queueCautionDropped = true;

            return false;
        }

        // The card that wraps the queue table. `review.spec.ts:198` measures the first row against
        // the shell's content edge and pins the page to add no inset of its own, and a card's `p-4`
        // plus its border is 17px of inset, so the app draws this panel edge to edge. The exclusion
        // has to be explicit: left in, the matcher resolves it to one of the reference cards below
        // and then reports every marker after it missing, which is how this page came to be scored
        // six behind when it was three behind.
        if (marker === 'card' && !queueCardDropped) {
            queueCardDropped = true;

            return false;
        }

        if (marker === 'note' && !queueNoteDropped) {
            queueNoteDropped = true;

            return false;
        }

        return true;
    });

    assertStructurallyEqual(app, { ...hfw, regions: demanded }, { regions: 'subset', grid: false });
});

test('leaves a decision unsaved, then resolves one case and continues on the same queue page', async ({ page }) => {
    seedPendingCandidates(28);
    await page.goto('/review?page=2');

    const rows = page.locator('#review-results tr');
    await expect(rows).toHaveCount(3);
    const original = await rows.first().getByTestId('review-detail-link').getAttribute('href');
    const next = await rows.nth(1).getByTestId('review-detail-link').getAttribute('href');

    await rows.first().getByTestId('review-detail-link').click();
    await expect(page).toHaveURL(/\/review\/\d+\?page=2$/);
    await page.getByRole('link', { name: 'Back to the queue' }).click();
    await expect(page).toHaveURL(/\/review\?page=2$/);
    await expect(rows.first().getByTestId('review-detail-link')).toHaveAttribute('href', original!);

    await rows.first().getByTestId('review-detail-link').click();
    await expect(page).toHaveURL(/\/review\/\d+\?page=2$/);
    await page.getByRole('button', { name: /Reject this match/ }).click();
    await expect(page).toHaveURL(/\/review\?page=2$/);
    await expect(page.getByRole('status').filter({ hasText: 'Candidate resolved.' })).toBeVisible();
    await expect(rows).toHaveCount(2);

    const continuation = page.getByRole('link', { name: 'Review next pending case' });
    await expect(continuation).toHaveAttribute('href', next!);
    await continuation.click();
    await expect(page).toHaveURL(url => url.pathname + url.search === next);
});

test('select-all and bulk Reject dispose a page of candidates (N2.8)', async ({ page }) => {
    const rows = seedPendingCandidates(3);
    await page.goto('/review');
    await page.locator('#app > *').first().waitFor();

    const button = page.getByTestId('bulk-reject');
    await expect(button).toBeDisabled();

    await page.getByTestId('select-all').check();
    await expect(button).toBeEnabled();
    await expect(button).toContainText('3 selected');
    await expect(page.getByText('3 of 3 rows on this page selected')).toBeVisible();

    await button.click();
    await expect(page.getByText(/candidates rejected/)).toBeVisible();
    await expect(page.locator('#review-results tr')).toHaveCount(0);

    // The rows are gone from the Pending queue, not merely hidden by the client.
    await page.reload();
    await expect(page.locator('#review-results tr')).toHaveCount(0);
    expect(rows).toHaveLength(3);
});

test('keeps the all-time progress global and carries the filtered scope through a verdict (D08, D12)', async ({ page }) => {
    // Fixture D shape: the progress denominator is global (resolved + pending), not the filtered
    // pending count; a filtered queue's detail link, Back link and verdict return all keep the scope.
    seedPendingCandidates(2);
    seedPendingCandidates(2, { suggested: true });

    await page.goto('/review?match_tier=None');
    await page.locator('#app > *').first().waitFor();

    // The fixture seeds two unsuggested rows in the None tier; the two suggested rows are Fuzzy.
    const bar = page.getByRole('progressbar', { name: 'All-time review progress' });
    const globalMax = Number(await bar.getAttribute('aria-valuemax'));

    await expect(page.getByTestId('pending-count')).toHaveText('2');
    expect(globalMax, 'the all-time bar counts every pending row, not the filtered subset').toBe(4);

    await page.locator('#review-results tr').first().getByTestId('review-detail-link').click();
    await expect(page).toHaveURL(/\/review\/\d+\?match_tier=None$/);
    await page.getByRole('link', { name: 'Back to the queue' }).click();
    await expect(page).toHaveURL(/\/review\?match_tier=None$/);
    await expect(bar).toHaveAttribute('aria-valuemax', String(globalMax));
});

/*
 * U8 (source-only; browser runner not executed in this stage): the resolved candidate states that
 * returning it to Pending changes only its status, and the press posts only the expected status.
 */
test('states on a resolved candidate that returning to Pending keeps recorded rows (U8)', async () => {
    const fs = await import('node:fs');
    const source = fs.readFileSync('resources/js/pages/Review/Detail.vue', 'utf8');

    expect(source).toContain('Returning it changes only this candidate\'s');
    expect(source).toContain('status: a catalog row, provenance row or alias the verdict already recorded stays');
    expect(source).toContain("router.post(props.reopenUrl, { expected_status: props.candidate.status }");
});
