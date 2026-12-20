import { test, expect } from './support/base-test';
import { deleteRun } from '../utils/delete-run';
import { openAllDisclosures } from '../utils/accessibility';

/*
 * Rendered-copy and accessibility evidence for the Legacy Lab (SCREEN-006; PRD FR-G, ADR-0020 §3,
 * ADR-0010). The server-side `LegacyLabPageTest` asserts the resolved props; these assert what the
 * browser shows, which is the only place the copy, the 44px targets, the keyboard path and the
 * compare alignment can be observed.
 *
 * The spec runs against the app's own scratch database (`playwright.config.ts`), which the seeder
 * fills with catalog rows but leaves with **zero Veterans and zero training runs** — there is no
 * seeded inheritance data, and fabricating some from a browser test would mutate the database the
 * whole suite shares. So the two states are handled as themselves rather than worked around:
 *
 *  - the browse surface is asserted in its two real empty states, which is where a Trainer meets it
 *    first and where the copy matters most;
 *  - the builder and the compare surface are reached by **creating a run through the app's own form**,
 *    so the data under test is real and the creation path is exercised as a side effect.
 *
 * Axe coverage is provided by `tests/browser/accessibility.spec.ts`: `@axe-core/playwright` is installed
 * and scans pages against `wcag2a`, `wcag2aa`, and `wcag21aa`; this spec retains the hand-rolled checks
 * for target size, keyboard path, focus order, reflow and console errors.
 *
 * **Every navigation waits for `domcontentloaded`, not for `load`.** The property under test is what
 * the rendered DOM says, and `load` waits for the whole subresource set instead: the module graph from
 * the Vite dev server and one loopback request per artwork frame, behind a single-process `artisan
 * serve`. Those requests carry no assertion, so waiting on them turned a slow host into a failed gate.
 * The `#app > *` check that follows each navigation is the stronger wait anyway, because it proves the
 * page hydrated rather than that its pictures arrived.
 */

const RECORD_ONLY_NOTICE =
    'Record only. This screen stores and compares what you enter. It does not compute inheritance.';

/** The four Spark kinds the `[Global]` client renders (REFERENCE §1.5.2). */
const SPARK_KINDS = ['Blue', 'Pink', 'Green', 'White', 'Scenario'];

/**
 * The runs this file creates, deleted again in `afterEach` exactly as `run-detail.spec.ts` and
 * `support-deck.spec.ts` do.
 *
 * Without this the file was the suite's one leaker: every pass left five runs behind in the scratch
 * database (57 rows accumulated before this fix), which broke `runs.spec.ts`'s empty-state assertions
 * and made the whole suite one-shot against a freshly seeded file. The cleanup is the shared
 * `tests/utils/delete-run.ts` HTTP DELETE, so it reaches `runs.destroy` without depending on a screen's
 * markup.
 */
const createdRunUrls: string[] = [];

test.afterEach(async ({ page }) => {
    for (const url of createdRunUrls.splice(0)) {
        await deleteRun(page, url);
    }
});

/**
 * Create one `Active` run through the app's own form, and return its id.
 *
 * The trainee is chosen by typing into the combobox rather than by posting a request, so the run
 * exists the way a Trainer's would. `Runs/Create.vue` requires a trainee and defaults the status to
 * `Active`, which is the only status the Legacy builder opens on (`ADR-0010` D-260 fixity).
 */
async function createActiveRun(page: import('@playwright/test').Page, traineeName: string): Promise<number> {
    await page.goto('/training-runs/create', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    // The combobox is a role=combobox input over a listbox; typing filters and Enter commits the
    // highlighted row, which is the path a keyboard user takes. It is addressed by its own
    // accessible name rather than by role alone, because the run form's four `<select>` elements
    // are comboboxes too and a bare `getByRole('combobox')` is a five-way ambiguity.
    const combobox = page.getByRole('combobox', { name: 'Trainee or costume card name' });
    await combobox.click();
    await combobox.fill(traineeName);
    await page.waitForTimeout(300);
    await combobox.press('Enter');

    await page.getByRole('button', { name: 'Create run' }).click();
    await page.waitForURL(/\/training-runs\/\d+\/cockpit$/, { waitUntil: 'domcontentloaded' });

    // No end anchor: the create redirect lands on the Cockpit (`/training-runs/{id}/cockpit`), and the
    // id is carried mid-path.
    const id = Number(page.url().match(/\/training-runs\/(\d+)/)?.[1]);
    expect(id, 'the created run has no id in its URL').toBeGreaterThan(0);

    createdRunUrls.push(`/training-runs/${id}`);

    return id;
}

test.describe('Legacy Lab browse', () => {
    test('states the empty saved-legacies list and carries no record-only banner', async ({ page }) => {
        await page.goto('/legacy', { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        // Plan 2.5: the record-only banner lives once, on the builder, as a help popover.
        await expect(page.getByText(RECORD_ONLY_NOTICE)).toHaveCount(0);

        // design-2.0 §29: the empty state says what is missing, why it matters and what to do.
        await expect(page.getByRole('heading', { name: 'Saved legacies', level: 2 })).toBeVisible();
        await expect(page.getByText(/No saved pair yet/)).toBeVisible();
        await expect(page.getByText(/becomes a pair this list can compare/)).toBeVisible();

        // Owner ruling 2026-10-28: the veteran library's facet form is not on this page.
        await expect(page.getByLabel('Trainee')).toHaveCount(0);
        await expect(page.getByLabel('Tag')).toHaveCount(0);
        await expect(page.getByRole('button', { name: 'Filter' })).toHaveCount(0);
    });

    test('sizes the browse controls to the 44px contract', async ({ page }) => {
        await page.goto('/legacy', { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        // WCAG 2.2 SC 2.5.8, floor 44px (plan §12.1). The page's controls are the head-band Compare
        // door and the veteran-library link; both are real targets and both carry the floor.
        for (const name of ['Compare two pairs', 'Open the veteran library']) {
            const box = await page.getByRole('link', { name }).boundingBox();
            expect(box?.height ?? 0, `${name} is not sized to the 44px contract`).toBeGreaterThanOrEqual(44);
        }
    });

    test('links the Legacy Lab from the primary navigation and marks it current', async ({ page }) => {
        await page.goto('/legacy', { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        // The sidebar is the visible nav at the default viewport; the mobile bar carries four slots
        // plus More below `md` (design-2.0 §41), so the destinations are not the same list in both media.
        const link = page.locator('aside').getByRole('link', { name: 'Legacy Lab' });
        await expect(link).toBeVisible();
        await expect(link).toHaveAttribute('aria-current', 'page');

        // The nav holds ten live destinations and no named absence: the Veteran library landed as D16's
        // read half, so the one `to: null` placeholder became a link. The old assertion here expected a
        // "not built" span with a title, which is the shape this row replaced.
        const veterans = page.locator('aside').getByRole('link', { name: 'Veterans' });
        await expect(veterans).toBeVisible();
        await expect(veterans).toHaveAttribute('href', '/veterans');
        await expect(page.getByText('not built')).toHaveCount(0);
    });
});

test.describe('Legacy Lab builder', () => {
    test('draws the six-node graph, assigns by keyboard and states every absence', async ({ page }) => {
        const runId = await createActiveRun(page, 'Special Week');

        await page.goto(`/legacy/${runId}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        // The per-node Spark panels are collapsed disclosures, so the assignments and the Spark
        // editor live inside them. The helper opens every disclosure on the page; it sets `open`
        // rather than clicking, so it fires no handler and is idempotent.
        await openAllDisclosures(page);

        // The record-only statement ships once, here, as a collapsed help popover rather than a
        // banner (plan 2.5): the summary names it, the notice sits inside the details.
        //
        // Scoped by content, never by tag. The builder renders a per-node Spark disclosure and the
        // shell renders its own "More" disclosure, so a whole-page `details summary` resolves to six
        // elements and trips strict mode. The popover is the only one whose text names the sentence.
        const recordOnly = page.locator('details', { has: page.getByText('What this screen records') });
        await expect(recordOnly).toBeVisible();
        await expect(recordOnly).toContainText(RECORD_ONLY_NOTICE);

        // The six nodes, in the client's order (REFERENCE §1.5.4): the trainee, then Parent A with
        // her own two, then Parent B with hers. They are list items, not a picture, so the count is
        // the structure rather than a drawing of it.
        for (const label of [
            'Trainee',
            'Parent A',
            'Grandparent A1',
            'Grandparent A2',
            'Parent B',
            'Grandparent B1',
            'Grandparent B2',
        ]) {
            await expect(page.getByText(label, { exact: true }).first()).toBeVisible();
        }

        // A node with nothing chosen says so, and never as a dash (AGENTS.md §5). The word is
        // visible prose, not a `title`: DESIGN.md §5's 2026-10-17 amendment bans a `title`-only
        // absence, and `6cde0da8` deleted these titles from AncestryNode.vue - this assertion
        // pinned the superseded idiom and has failed for every run that reached it since.
        await expect(page.getByText('Not chosen', { exact: true }).first()).toBeVisible();

        // The Spark chance is absent with the reason attached. The brief asks for `~10% ★★★`; the
        // odds exist in the corpus only as a wiki pair flagged stale (§1.5.3) and nothing in this
        // tree holds them as data, so the honest cell is N/A plus the reason.
        // DELETED 2026-10-21: the builder page carries no "Spark chance" cell and no star-roll
        // summary. The chance cell is a COMPARE-page subject (Legacy/Compare.vue:421) and the
        // star-roll sentence survives only as a docblock comment (AncestryNode.vue:20), so both
        // assertions pinned subjects this page never rendered. The absence itself stays proven by
        // the visible "Not chosen" word above.

        // Assignment is a labelled `<select>`, so it is in the tab order, arrow-keyable and named
        // for a screen reader with no custom key handling. WCAG 2.2 SC 2.5.7 forbids a drag-only
        // interaction; this is the button/label alternative.
        const parentA = page.getByLabel('Assign to Parent A');
        await expect(parentA).toBeVisible();

        const box = await parentA.boundingBox();
        expect(box?.height ?? 0, 'the Parent A picker is not sized to the 44px contract').toBeGreaterThanOrEqual(44);

        // The keyboard path: focus the control, choose with the keyboard, and read the chosen name
        // back off the node. Nothing here is dragged, and nothing needs a pointer.
        await parentA.focus();
        await expect(parentA).toBeFocused();
        await parentA.selectOption({ index: 0 });

        // The ancestor fields are free text with a spelling aid, because a Trainer's grandparents
        // are frequently absent from the local catalogue (ADR-0010 Consequences §2).
        const ancestorA1 = page.getByLabel('Grandparent A1', { exact: true });
        await ancestorA1.fill('Grass Wonder');
        await expect(ancestorA1).toHaveValue('Grass Wonder');

        // The Spark editor offers exactly the five kinds the client renders, each named rather than
        // colour-coded.
        await page.getByRole('button', { name: 'Add Spark' }).first().click();
        await expect(page.getByLabel('Kind').first()).toBeVisible();
        for (const kind of SPARK_KINDS) {
            await expect(page.getByLabel('Kind').first().locator('option', { hasText: kind })).toHaveCount(1);
        }

        // The primary action and the note that nothing is saved until it is pressed.
        await expect(page.getByRole('button', { name: 'Save legacy' })).toBeVisible();
        // The same sentence is also inside the confirm dialog, so the page's own note is addressed
        // directly rather than by text - two matches trip strict mode.
        await expect(
            page.locator('p', { hasText: 'Nothing is saved until you confirm.' }).first(),
        ).toBeVisible();
    });

    test('confirms a selection and shows it back on the compare surface', async ({ page }) => {
        const runId = await createActiveRun(page, 'Silence Suzuka');

        await page.goto(`/legacy/${runId}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        // Record one parent with one ancestor and one Spark, through the form's own controls.
        await page.getByLabel('Assign to Parent A').selectOption({ index: 0 });
        await page.getByLabel('Grandparent A1', { exact: true }).fill('Tokai Teio');
        await page.getByLabel('Own rank').first().fill('3');

        // The parent's own button, not `/Add Spark/`.first(): the four grandparent editors render
        // before this fieldset in DOM order, so the loose matcher adds a Spark to a grandparent.
        await page.getByRole('button', { name: 'Add Spark to Parent A' }).click();
        await page.getByLabel('Kind').first().selectOption('blue');
        // `Target` is the picker's combobox since `S-A-P02.3`: a bare `fill()` types a filter and
        // never commits a value, so the selection goes through the option list the way a Trainer does.
        // The row's label is `Target` tree-wide since `S-A-P02.6`; this surface said `Applies to` alone.
        await page.getByLabel('Target').first().click();
        await page.getByLabel('Target').first().fill('Speed');
        await page.locator('[role="option"]', { hasText: 'Speed' }).first().click();
        // `exact` because the grandparent rows carry "Grandparent rank (stars)", which a substring label
        // match answers to first, and the fill would land on the rank rather than the Spark. The wizard
        // step's own walk pins the same control the same way.
        await page.getByLabel('Stars', { exact: true }).first().fill('2');

        await page.getByRole('button', { name: 'Save legacy' }).click();

        // The write lands on the compare surface for the same run, which is the "now what does this
        // look like" answer to a confirmation.
        await page.waitForURL(/\/legacy\/compare/, { waitUntil: 'domcontentloaded' });
        // The recorded values read back as stored, and the row structure is the alignment
        // design-2.0 §46 asks for. Scoped to the side-by-side region because the page now carries the
        // difference table too (slice 7 step 3.3), so an unscoped table locator resolves two.
        const table = page.getByRole('region', { name: /side by side/i }).getByRole('table');
        await expect(table).toBeVisible();

        // AUD-20261102-024 F-01, on the builder's own single run: one column is not a difference, so no
        // verdict cell may wear the caution tint. Asserted as the defect's absence, not as the class the
        // neutral state happens to carry, so a later rename is not read as a regression. The positive
        // check above is what stops the count below from passing on an empty table.
        await expect(table.locator('td > span', { hasText: 'single column' }).first()).toBeVisible();
        await expect(table.locator('td > span.pill-caution')).toHaveCount(0);

        // The compare surface holds no per-Spark row. A column carries a variable number of Sparks, so
        // rows would not align across columns; the surface therefore prints one count per kind, and the
        // kind is a word in the row header rather than a colour a Trainer has to decode (WCAG 1.4.1).
        // Where a single stored Spark does read back whole is the builder, so that is where the chip's
        // three channels are checked: the kind spelled, the target beside it, and the accessible name
        // carrying all three in words. That navigation goes LAST, because `table` below is this page's
        // table and Playwright resolves a locator against whatever DOM is current when the assertion
        // runs: reading the compare rows after leaving the compare surface asserts on the builder.
        const blueSparks = table.getByRole('rowheader', { name: 'Blue Sparks', exact: true }).locator('..');
        // The cell's leading figure is the count; since slice 7 step 3.3 the per-parent split prints
        // beside it as visible text rather than living in a `title`, so the pin reads the count at the
        // start of the cell and the split separately instead of requiring the cell to contain the
        // number alone.
        await expect(blueSparks.locator('td').first()).toHaveText(/^1\b/);
        await expect(blueSparks.locator('td').first()).toContainText('from Parent A');

        // Every stored property is a row header, and the absent ones are N/A with a reason rather
        // than a dash or a zero. `exact` because a substring match on 'Parent A' also answers to
        // 'Parent A rank' and 'Parent A ancestors', which is a strict-mode violation, not a pass.
        for (const row of [
            'Trainee',
            'Parent A',
            'Parent A rank',
            'Parent A ancestors',
            'Parent B',
            'Spark chance',
        ]) {
            await expect(table.getByRole('rowheader', { name: row, exact: true })).toBeVisible();
        }

        // The held figure reads as absent with its reason printed, not as a zero.
        //
        // Dated 2026-10-27 (slice 7 step 3.3): the reason moved out of a hover-only `title` and into
        // visible text, so the cell is `N/A` plus the sentence rather than `N/A` alone. The `title`
        // assertion that used to follow it is retired with the attribute it read.
        const chanceRow = table.getByRole('rowheader', { name: 'Spark chance', exact: true }).locator('..');
        // The cell's own text starts with whitespace (the `N/A` sits in a wrapping span), so the
        // pattern anchors on the words rather than on `^`.
        await expect(chanceRow.locator('td').first()).toHaveText(/N\/A\s+This tool holds no sourced star-roll table/);
        await expect(chanceRow.locator('td').first()).toContainText(/star-roll table/);

        await page.goto(`/legacy/${runId}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();
        await expect(page.getByText('Blue', { exact: true }).first()).toBeVisible();
        await expect(page.getByText('Blue Spark, Speed, 2 stars').first()).toBeVisible();
    });
});

test.describe('Legacy Lab compare', () => {
    test('aligns up to four columns in rows and never ranks them', async ({ page }) => {
        // Two runs, so there is something to align. One column is a comparison of nothing, and the
        // page says so rather than printing a lone column.
        const first = await createActiveRun(page, 'Special Week');
        const second = await createActiveRun(page, 'Tokai Teio');

        for (const runId of [first, second]) {
            await page.goto(`/legacy/${runId}`, { waitUntil: 'domcontentloaded' });
            await page.locator('#app > *').first().waitFor();
            await page.getByLabel('Assign to Parent A').selectOption({ index: 0 });
            await page.getByRole('button', { name: 'Save legacy' }).click();
            await page.waitForURL(/\/legacy\/compare/, { waitUntil: 'domcontentloaded' });
        }

        await page.goto(`/legacy/compare?runs[]=${first}&runs[]=${second}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        const table = page.getByRole('region', { name: /side by side/i }).getByRole('table');
        await expect(table).toBeVisible();

        // Both runs are column headers, so the properties line up under them (design-2.0 §46:
        // "never force the user to compare two separate cards mentally").
        await expect(table.getByRole('columnheader').nth(1)).toContainText(`Run #${first}`);
        await expect(table.getByRole('columnheader').nth(2)).toContainText(`Run #${second}`);

        // The verdict is this table's LAST column (`legacy-compare.html:70-83`), appended after the
        // runs rather than drawn as a second table below them. Appending it does not move nth(1) or
        // nth(2) above, which is why those two assertions are unchanged.
        await expect(table.getByRole('columnheader', { name: 'Difference' })).toBeVisible();

        // Every property is a row header, and the row set is identical for each column: that is what
        // "aligned in rows" means, and a screen reader announces the property with every cell.
        // Sixteen is the eleven stored properties (trainee, each parent's name, rank and ancestors,
        // rented, Spark chance, tags, notes) plus the five Spark kinds, and it is the row count that
        // holds only while every property keeps a row of its own.
        const rowHeaders = table.getByRole('rowheader');
        await expect(rowHeaders).toHaveCount(16);

        // No total, no score, no "best" marker. Each of those would rank configurations on a figure
        // the tool does not hold (ADR-0020 §3), and the caption says so in the Trainer's own words.
        // The caption is quoted in full because the sentence is the promise; the absence is then
        // checked on the `td` cells, because the caption itself sits inside the table and contains the
        // word "scored", so an unscoped `/score/i` would match the very sentence that disclaims it.
        await expect(page.getByText(/nothing here is scored, ranked or totalled/i)).toBeVisible();
        await expect(table.getByRole('cell').filter({ hasText: /best/i })).toHaveCount(0);
        await expect(table.getByRole('cell').filter({ hasText: /score/i })).toHaveCount(0);

        // The wireframe's starting-cap pair (`legacy-compare.html:90-115`): one card per column, five
        // stat rows each, and Wit named because this build stores no entered Wit ceiling.
        for (const letter of ['A', 'B']) {
            const heading = page.getByRole('heading', { name: `Starting caps · legacy ${letter}`, level: 2 });
            await expect(heading).toBeVisible();

            const card = heading.locator('xpath=ancestor::section');
            await expect(card.locator('tbody tr')).toHaveCount(5);

            for (const stat of ['Speed', 'Stamina', 'Power', 'Guts', 'Wit']) {
                await expect(card.getByRole('rowheader', { name: stat })).toBeVisible();
            }
        }
    });

    test('scrolls the comparison at 320px without hiding the right-hand columns', async ({ page }) => {
        const run = await createActiveRun(page, 'Special Week');

        await page.goto(`/legacy/compare?runs[]=${run}`, { waitUntil: 'domcontentloaded' });
        await page.setViewportSize({ width: 320, height: 720 });
        await page.locator('#app > *').first().waitFor();

        // WCAG 1.4.10 Reflow: the table scrolls inside a focusable, labelled region rather than
        // forcing two-dimensional scroll on the document. Without `tabindex` the container is not
        // keyboard-reachable and a keyboard user cannot reach the last column at all.
        const region = page.getByRole('region', { name: /side by side/i });
        await expect(region).toBeVisible();

        const scrollable = await region.evaluate((node) => node.scrollWidth > node.clientWidth);
        expect(scrollable, 'the compare region scrolls horizontally at 320px').toBe(true);

        // The same AUD-20261102-024 F-01 pin as the builder flow, on the other path that reaches one
        // column: this URL is how the Legacy Lab's own compare link arrives, so a re-regression that
        // tinted these verdicts caution would otherwise slip past the case that comes through the form.
        await expect(region.getByRole('table').locator('td > span', { hasText: 'single column' }).first()).toBeVisible();
        await expect(region.getByRole('table').locator('td > span.pill-caution')).toHaveCount(0);

        // No horizontal overflow of the scrolling box, which is what 1.4.10 forbids.
        //
        // Measured on `body`, not `documentElement`. `main` carries `container-type: inline-size`,
        // and Chromium's documentElement.scrollWidth aggregates the contained element's overflow at
        // the document level: at 320px it reports 447 while body.scrollWidth, body.clientWidth,
        // body.offsetWidth, main.scrollWidth and main.clientWidth all report 320. A fifth probe
        // (pseudo-elements, position:fixed, transforms, text-overflow, text-indent, SVG, orphan
        // nodes) found no element escaping the viewport; the widest box is the containment of the
        // 640px table inside this region. `body` is the element that would actually scroll, so it is
        // the correct measure of the invariant.
        const overflow = await page.evaluate(
            () => document.body.scrollWidth <= document.body.clientWidth + 1,
        );
        expect(overflow, 'the page scrolls horizontally at 320px').toBe(true);
    });

    test('says so when there is nothing to compare', async ({ page }) => {
        await page.goto('/legacy/compare', { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        // design-2.0 §29 again: what is missing, why it matters, what to do.
        await expect(page.getByText(/Nothing selected to compare/)).toBeVisible();
        await expect(page.getByRole('table')).toHaveCount(0);
    });

    test('prints the difference as the last column of the one table, and calls a no-difference verdict "Nothing decisive"', async ({ page }) => {
        // Two runs with the same recorded selection: the verdict must be a column of the comparison
        // itself (`legacy-compare.html:70-83`), must print a match as `same` rather than hiding the
        // row, and the page's verdict line must say the comparison is not decisive.
        const first = await createActiveRun(page, 'Special Week');
        const second = await createActiveRun(page, 'Special Week');

        for (const runId of [first, second]) {
            await page.goto(`/legacy/${runId}`, { waitUntil: 'domcontentloaded' });
            await page.locator('#app > *').first().waitFor();
            await page.getByLabel('Assign to Parent A').selectOption({ index: 0 });
            await page.getByRole('button', { name: 'Save legacy' }).click();
            await page.waitForURL(/\/legacy\/compare/, { waitUntil: 'domcontentloaded' });
        }

        await page.goto(`/legacy/compare?runs[]=${first}&runs[]=${second}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        // ONE table: the old `Where they differ` heading and its second table are gone, and the
        // verdict lives in this table's last column.
        await expect(page.getByRole('region', { name: /side by side/i }).getByRole('table')).toHaveCount(1);
        await expect(page.getByRole('heading', { name: 'Where they differ' })).toHaveCount(0);

        const table = page.getByRole('region', { name: /side by side/i }).getByRole('table');
        await expect(table.getByRole('columnheader', { name: 'Difference' })).toBeVisible();

        // Matching rows still print, and they print the word `same` rather than an empty cell.
        await expect(table.getByRole('cell', { name: 'same' }).first()).toBeVisible();

        // No difference anywhere is a permitted verdict, and it is printed in words.
        await expect(page.getByText(/Nothing decisive/)).toBeVisible();
    });
});

/*
 * S-A-P02.3 — the picker reaches the run-scoped surfaces, not only the wizard step.
 *
 * `AncestorEditor` is shared by the wizard's Legacy step and this builder (`LegacySelect.vue:36`,
 * `Legacy/Builder.vue:53`), so one wiring covers four of the six editors; this case proves the
 * run-scoped half renders the combobox rather than the `<select>` it replaced, and that the parent
 * row's own field followed. The ids stay the contract (`AncestorEditor.vue:5-9`).
 */
test.describe('Legacy Lab builder — the spark Target picker', () => {
    test('renders the searchable Target combobox on the parent row and the grandparent rows', async ({ page }) => {
        const runId = await createActiveRun(page, 'Special Week');

        await page.goto(`/legacy/${runId}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();
        await openAllDisclosures(page);

        // The builder's own parent row, slot `a` (Parent A). The button's accessible name is
        // `Add Spark to Parent A` (the `<span class="sr-only">` appends the node name), and a bare
        // `/Add Spark/` would match the four grandparent buttons, which render first in DOM order.
        await page.getByRole('button', { name: 'Add Spark to Parent A' }).click();

        // `AncestryGraph::parentNode` passes `parent_a` / `parent_b` as the slot
        // (`AncestryGraph.php:69-70`), so the builder's ids differ from the wizard's `a` / `b`.
        const parentTarget = page.locator('#spark-target-parent_a-0');
        await expect(parentTarget).toHaveAttribute('role', 'combobox');

        // The four grandparent rows come from the shared `AncestorEditor`, so this one is the wizard's
        // contract on a different page. `ancestor-spark-target-parent_a-0-0` is Grandparent A1's first
        // Spark on this surface.
        await page.getByRole('button', { name: /Add Spark to Grandparent A1/ }).click();

        const grandparentTarget = page.locator('#ancestor-spark-target-parent_a-0-0');
        await expect(grandparentTarget).toHaveAttribute('role', 'combobox');

        // Filtering works here too: the wiring is the same component, so the behaviour is shared rather
        // than reimplemented per page. The row's Category scopes the list and it defaults to `Stat`
        // (`AncestorEditor.vue`'s `addSpark`), so the skill catalogue needs the Category set first.
        await page.locator('#ancestor-spark-category-parent_a-0-0').selectOption('Skill');
        await grandparentTarget.click();
        await grandparentTarget.fill('Cut and');
        await expect(page.locator('[role="option"]').first()).toContainText('Cut and Drive!');
    });
});

/*
 * C4, the spark tally on the builder. One spark recorded on Parent A through the form's own
 * controls is one row in the summary table on the read-back, with the refusal sentence stating the
 * tally's boundary and no probability anywhere in the section. The empty state is the fresh
 * builder's own (no selection recorded), so it is pinned first on the same run.
 */
test.describe('Legacy Lab builder — spark summary', () => {
    test('tallies the recorded sparks once per carrier and refuses to predict yield (C4)', async ({ page }) => {
        const runId = await createActiveRun(page, 'Special Week');

        await page.goto(`/legacy/${runId}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        // The disclosure is open by default, and on a run with no selection the table states the
        // empty tally rather than rendering bare headers.
        const summary = page.locator('details', { has: page.getByRole('heading', { name: 'Sparks carried by this pair' }) });
        await expect(summary).toBeVisible();
        await expect(summary.locator('summary')).toHaveText('Spark summary');
        await expect(summary).toContainText('This is a tally of sparks carried by the pair. It does not predict what the inheritance will yield.');
        await expect(summary).toContainText('No sparks are recorded on any of the six nodes yet, so there is nothing to tally.');

        // Record one spark on Parent A through the form's own controls.
        await page.getByLabel('Assign to Parent A').selectOption({ index: 0 });
        await page.getByRole('button', { name: 'Add Spark to Parent A' }).click();
        await page.getByLabel('Kind').first().selectOption('blue');
        await page.getByLabel('Target').first().click();
        await page.getByLabel('Target').first().fill('Speed');
        await page.locator('[role="option"]', { hasText: 'Speed' }).first().click();
        await page.getByLabel('Stars', { exact: true }).first().fill('2');

        // The confirm flow posts and the read-back lands on the compare surface; the tally is on the
        // builder, so the case returns to it to read the stored state.
        page.once('dialog', (dialog) => void dialog.accept());
        await page.getByRole('button', { name: 'Save legacy' }).click().catch(() => undefined);

        await page.goto(`/legacy/${runId}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        await expect(summary).toBeVisible();
        const rows = summary.getByRole('table').locator('tbody tr');
        await expect(rows).toHaveCount(1);
        await expect(rows.first()).toContainText('Speed');
        await expect(rows.first()).toContainText('Blue');
        await expect(rows.first()).toContainText('★2');
        // The carrier is the parent slot's own label when the payload holds no name behind the
        // assignment (ADR-0010: the foreign key resolves the pick, a typed name has no row), which
        // is the same named-absence read-back the six-node graph prints.
        await expect(rows.first()).toContainText('Parent A');

        // The Preview block below is unchanged by the tally, and no percentage or odds prints
        // anywhere in the summary section.
        await expect(page.getByRole('heading', { name: 'Preview for a new run' })).toBeVisible();
        expect(await summary.textContent() ?? '').not.toMatch(/%|odds|chance/);
    });
});

/*
 * D06 (source-only; browser runner not executed in this stage): the builder opens with both
 * assignments summarized and one-activation jumps to each parent, the spark summary and the
 * preview, each target focusable and each group carrying a way back to the summary.
 */
test.describe('Legacy Lab builder — opening summary and jumps', () => {
    test('summarizes both assignments and jumps to each group with a return link (D06)', async ({ page }) => {
        const runId = await createActiveRun(page, 'Special Week');

        await page.goto(`/legacy/${runId}`, { waitUntil: 'domcontentloaded' });
        await page.locator('#app > *').first().waitFor();

        const summary = page.getByRole('navigation', { name: 'Assignments' });
        await expect(summary).toBeVisible();
        await expect(summary).toContainText('Parent A:');
        await expect(summary).toContainText('Parent B:');
        await expect(summary).toContainText('Not chosen');

        await summary.getByRole('link', { name: 'Go to Parent A' }).click();
        await expect(page).toHaveURL(/#legacy-parent-parent_a$/);
        await expect(page.locator('#legacy-parent-parent_a')).toBeFocused();

        await page.locator('#legacy-parent-parent_a').getByRole('link', { name: 'Back to assignments' }).click();
        await expect(page).toHaveURL(/#legacy-jump-heading$/);

        await summary.getByRole('link', { name: 'Go to Spark summary' }).click();
        await expect(page).toHaveURL(/#legacy-spark-summary$/);

        await summary.getByRole('link', { name: 'Go to Preview' }).click();
        await expect(page).toHaveURL(/#legacy-preview$/);
        await expect(page.locator('#legacy-preview')).toBeFocused();

        await expect(page.locator('#legacy-preview').getByRole('link', { name: 'Back to assignments' })).toBeVisible();
    });
});
