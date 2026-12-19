import { test, expect } from './support/base-test';
import { buildAxe } from '../utils/accessibility';
import { deleteRun } from '../utils/delete-run';
import { recordTurns } from '../utils/record-turns';

/*
 * Rendered-copy, region-separation and accessibility evidence for D14a, the run-scoped race strip
 * (`SCREEN_SPEC.md` SCR-CAR-011, interim before D14). `RunRaceStripTest` asserts the resolved props;
 * these cases assert what only a browser reaches: that the 2.0.0 catalogue grid is gone from the
 * Cockpit's left column, that a race the run already entered is never reprinted as something still to
 * come, that the three regions carry accessible names, and that the strip renders no percentage and no
 * derived distance band.
 *
 * Fixture strategy. The run is created through `/training-runs/create` and its turns are logged over
 * `runs.turns.store` — no rendered surface creates a turn since the run screen became a redirect — and
 * the run is deleted over HTTP in `afterEach` through the shared `tests/utils/delete-run.ts`, which is
 * also what `career-race-decision.spec.ts` uses.
 *
 * Eleven turns is the cheapest fixture that puts a decision on a turn the calendar carries. Year 1 of
 * the seeded catalogue begins at turn 12 (the Junior Make Debut) and holds nothing before it, so fewer
 * writes land the decision on an empty turn. The writes get 60s rather than the config's 15s for the
 * reason that file records: `php artisan serve` is a single-process `php -S`.
 */

const WRITE = { timeout: 60_000 } as const;

const createdRunUrls: string[] = [];

test.afterEach(async ({ page }) => {
    for (const url of createdRunUrls.splice(0)) {
        await deleteRun(page, url);
    }
});

/** A Unity Cup career with `$turns` logged turns, returning the run's record URL. */
async function newRun(page: import('@playwright/test').Page, turns: number): Promise<string> {
    await page.goto('/training-runs/create', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await page.locator('#trainee-combobox').fill('Agnes Digital');
    await page.keyboard.press('Enter');
    await page.selectOption('select[name="scenario"]', { value: 'unity_cup' });
    await page.getByRole('button', { name: 'Create run' }).click();
    await page.waitForURL(/\/training-runs\/\d+\/cockpit$/, WRITE);

    // The bare record URL, not the Cockpit the create redirect lands on: the cases below address
    // sub-screens by appending to it (`${runUrl}/cockpit`, `${runUrl}/races`).
    const runUrl = page.url().replace(/\/cockpit$/, '');
    createdRunUrls.push(runUrl);

    if (turns > 0) {
        const runId = runUrl.match(/\/training-runs\/(\d+)/)?.[1] ?? '';
        await recordTurns(page, runId, turns);
    }

    return runUrl;
}

const strip = (page: import('@playwright/test').Page) =>
    page.getByRole('region', { name: 'Races in this run' });

test('replaces the catalogue grid with three run-scoped regions', async ({ page }) => {
    const runUrl = await newRun(page, 11);
    await page.goto(`${runUrl}/cockpit`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    // The 2.0.0 calendar is not on this screen any more: its year tabs and its month grid are the
    // give-away, and neither is rendered.
    await expect(page.getByRole('heading', { name: 'Race calendar' })).toHaveCount(0);
    await expect(page.getByRole('link', { name: /Year$/ })).toHaveCount(0);

    await expect(strip(page)).toBeVisible();

    for (const name of ['Recorded in this run', 'This turn', 'Still to come']) {
        await expect(page.getByRole('region', { name })).toBeVisible();
    }

    // Nothing recorded yet, and the region says what is missing, why, and where to go.
    await expect(page.getByText('No race is recorded for this run yet')).toBeVisible();
    const options = page.getByRole('link', { name: 'View race options' });
    await expect(options).toBeVisible();
    await expect(options).toHaveAttribute('href', `${runUrl}/races`);

    // Turn 12 is the one the debut sits on, so the count reads one rather than the year's whole list.
    const turn = page.getByRole('region', { name: 'This turn' });
    await expect(turn.getByText('Junior Year, turn 12')).toBeVisible();
    await expect(turn.getByText('The calendar carries 1 race here.')).toBeVisible();
    await expect(turn.getByRole('link', { name: 'Open Race Decision for turn 12' })).toBeVisible();

    // Still to come holds the obligations ahead of turn 12, as mandatory, and never as a Goal. The
    // debut itself is the turn being decided, so it is not still to come, and the exact text of the
    // marker is the glyph plus the word (`career-race-decision.spec.ts` records the same trap).
    const ahead = page.getByRole('region', { name: 'Still to come' });
    await expect(ahead.getByText('Junior Make Debut')).toHaveCount(0);
    await expect(ahead.getByText('URA Finals Qualifier')).toBeVisible();
    await expect(ahead.getByText('URA Finals Final (Aoharu)')).toBeVisible();
    await expect(ahead.getByText('! Mandatory', { exact: true })).toHaveCount(3);
    await expect(ahead.getByText('Goal', { exact: true })).toHaveCount(0);
});

test('keeps an entered race in the run region and out of the list ahead of it', async ({ page }) => {
    const runUrl = await newRun(page, 11);

    // Enter the debut through the screen that owns the decision, leaving the turn link alone so the
    // recorded row has to print the KI-17 absence rather than a guessed turn. The R7 rewrite of the
    // Race Decision page replaced RaceCard's drawer with a direct `Enter` button on each row
    // (`enterFormFor`), so the case walks the shipped flow: the row button posts the calendar entry,
    // and the page's own `role="status"` visit line is the write's acknowledgment.
    await page.goto(`${runUrl}/races`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    const opener = page.getByRole('button', { name: 'Enter', exact: true }).first();
    await expect(opener).toBeVisible();
    await opener.click();
    // The R7 page never reprints a row's recorded status, so the case's write proof is the
    // request settling: networkidle is the calendar post finishing, and the cockpit region
    // below is the read-back that says the write landed.
    await page.waitForLoadState('networkidle', WRITE);

    await page.goto(`${runUrl}/cockpit`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    const recorded = page.getByRole('region', { name: 'Recorded in this run' });
    // Two layers on one row: the race the calendar carries, and the obligation her own ladder states
    // against it (ADR-0026). The title is matched exactly because the goal sentence repeats the race
    // name inside it, so a substring match reads the same row twice and stops being a locator for the
    // title.
    await expect(recorded.getByText('Junior Make Debut', { exact: true })).toBeVisible();
    await expect(recorded.getByText('· Participate in Junior Make Debut')).toBeVisible();
    await expect(recorded.getByText('Entered')).toBeVisible();
    // The turn the race was run on is not tied, so the row says N/A on a disclosure that names the
    // reason for a keyboard and a screen reader as well as a mouse. Located by the sentence the
    // Trainer now reads: this case used to match on `KI-17`, which meant it was asserting the
    // repository identifier rather than the reason, and it would have passed a regression that
    // replaced the sentence with the code back again.
    const unrecorded = recorded.locator('summary', { hasText: 'The turn was not recorded against this race' });
    await expect(unrecorded).toBeVisible();
    await expect(unrecorded).toContainText('N/A');

    // One race, one region: the debut is mandatory, it is entered, and it is not still to come.
    await expect(page.getByRole('region', { name: 'Still to come' }).getByText('Junior Make Debut')).toHaveCount(0);

    // And This Turn shows what the run has already done at the turn it is deciding, with her own
    // obligation on the same row: the turn being decided is where a Trainer needs both readings at once.
    const thisTurn = page.getByRole('region', { name: 'This turn' });
    await expect(thisTurn.getByText('Junior Make Debut', { exact: true })).toBeVisible();
    await expect(thisTurn.getByText('· Participate in Junior Make Debut')).toBeVisible();
});

test('says so when there is no turn being decided, and prints no figure it cannot source', async ({ page }) => {
    const runUrl = await newRun(page, 1);

    // Turn 2 of Junior: the seeded calendar holds nothing before turn 12, so This Turn is absent and
    // the strip explains it rather than borrowing a race from another turn.
    await page.goto(`${runUrl}/cockpit`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    await expect(page.getByText('No race on this scenario\'s calendar falls at turn 2.')).toBeVisible();
    await expect(page.getByRole('link', { name: 'Open Race Decision for turn 2' })).toHaveCount(0);

    // A title alone can supply the accessible description, so also check the explicit reference.
    const aheadHeading = strip(page).getByRole('heading', { name: 'Still to come', exact: true });
    await expect(aheadHeading).toHaveCount(1);
    await expect(aheadHeading).toHaveAttribute('title', /own ladder/);
    await expect(aheadHeading).toHaveAttribute('aria-describedby', 'race-strip-ahead-goal');
    await expect(aheadHeading).toHaveAccessibleDescription(/own ladder/);

    const goalDescription = page.locator('#race-strip-ahead-goal');
    await expect(goalDescription).toHaveCount(1);
    await expect(goalDescription).toHaveText(/own ladder/);
    const descriptionLayout = await goalDescription.evaluate((element) => {
        const style = getComputedStyle(element);

        return {
            height: parseFloat(style.height),
            position: style.position,
            width: parseFloat(style.width),
        };
    });
    expect(descriptionLayout.position, 'the accessible description is still in the visible flow').toBe('absolute');
    expect(descriptionLayout.width, 'the accessible description still occupies visible width').toBeLessThanOrEqual(1);
    expect(descriptionLayout.height, 'the accessible description still occupies visible height').toBeLessThanOrEqual(1);

    await expect(aheadHeading).toBeVisible();
    const headingLayout = await aheadHeading.evaluate((element) => {
        const style = getComputedStyle(element);

        return { display: style.display, position: style.position };
    });
    expect(headingLayout.display, 'the Still to come heading is not rendered').not.toBe('none');
    expect(headingLayout.position, 'the Still to come heading left normal flow').not.toBe('absolute');

    await expect(page.getByText('Goal races:')).toHaveCount(0);
    await expect(page.locator('summary', { hasText: 'KI-34' })).toHaveCount(0);

    // No percentage anywhere in the strip: readiness and win probability are held (`ADR-0016`).
    await expect(strip(page)).not.toContainText('%');

    // No distance band: the corpus disagrees at 1400 m and this slice derives nothing from metres.
    for (const band of ['Sprint', 'Mile', 'Medium', 'Long']) {
        await expect(strip(page).getByText(band, { exact: true })).toHaveCount(0);
    }

    // No em dash in shipped copy (AGENTS.md §5).
    await expect(strip(page)).not.toContainText('—');
});

test('walks the strip links from the keyboard with a visible focus ring', async ({ page }) => {
    const runUrl = await newRun(page, 11);
    await page.goto(`${runUrl}/cockpit`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    const decision = page.getByRole('link', { name: 'Open Race Decision for turn 12' });
    await decision.focus();
    await expect(decision).toBeFocused();
    await expect(decision).toBeInViewport();

    const outline = await decision.evaluate((el) => getComputedStyle(el).outlineWidth);
    expect(parseFloat(outline), 'the strip link has no focus ring').toBeGreaterThanOrEqual(2);

    // Every strip link is a 44px target (WCAG 2.2 SC 2.5.8).
    for (const target of [
        decision,
        page.getByRole('link', { name: 'View race options' }),
    ]) {
        const box = await target.boundingBox();
        expect(box?.height ?? 0, 'a strip link is not sized to the 44px contract').toBeGreaterThanOrEqual(44);
    }
});

test('holds the left column at 320px and at a 200-percent width without sideways scroll', async ({ page }) => {
    const runUrl = await newRun(page, 1);
    await page.goto(`${runUrl}/cockpit`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    // 320 is WCAG 1.4.10's reflow width. 640x512 is what a 1280x1024 display shows at 200 percent,
    // and it sits below the `md` breakpoint, so it is the same single-column regime rather than a
    // third layout. Each width is measured, not inferred from the other.
    for (const [width, height] of [[320, 900], [640, 512]] as const) {
        await page.setViewportSize({ width, height });
        await page.waitForTimeout(50);

        const overflow = await page.evaluate(
            () => document.documentElement.scrollWidth - document.documentElement.clientWidth,
        );
        expect(overflow, `the race strip scrolls sideways at ${width}px`).toBeLessThanOrEqual(1);

        for (const name of ['Recorded in this run', 'This turn', 'Still to come']) {
            await expect(page.getByRole('region', { name })).toBeVisible();
        }
    }

    await page.setViewportSize({ width: 320, height: 900 });

    /*
     * RETIRED 2026-11-17: this case used to assert that the `Actions` heading read above the
     * `Still to come` column on mobile. The subject no longer exists — the page-level `ActionGrid`
     * that rendered that heading was deleted by `202e8753` ("retire three v2.1.0 blocks for two
     * run-scoped doors") on 2026-11-01, and `grep -rn 'ActionGrid' resources/js` returns nothing
     * today. The assertion therefore waited 180s for a heading the page has not drawn for sixteen
     * days.
     *
     * No coverage is lost by removing it. The order property it claimed is carried by
     * `career-cockpit.spec.ts:318` ("puts the obligations table below the recommendation"), which
     * asserts the surviving two-block order in the same card. This is a claim about a retired
     * feature being retired, not a live claim being weakened, so it needs no screen-spec ruling: no
     * new claim is authored here.
     */

    // Reduced motion is the global block's, and the probe that proves it can fail is the reason this
    // case is here rather than a computed-style read of elements that never animate.
    const duration = async (): Promise<number> =>
        page.evaluate(() => {
            const probe = document.createElement('div');
            probe.style.transitionDuration = '2s';
            document.body.appendChild(probe);
            const computed = getComputedStyle(probe).transitionDuration;
            probe.remove();

            return parseFloat(computed);
        });

    await page.emulateMedia({ reducedMotion: 'no-preference' });
    expect(await duration()).toBeGreaterThan(1);

    await page.emulateMedia({ reducedMotion: 'reduce' });
    expect(await duration()).toBeLessThan(0.05);
});

test('passes an axe scan at WCAG A and AA', async ({ page }) => {
    const runUrl = await newRun(page, 11);
    await page.goto(`${runUrl}/cockpit`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    // `buildAxe` scopes to `#app`, which is what makes this deterministic (KI-63).
    const results = await buildAxe(page).analyze();

    expect(results.violations, JSON.stringify(results.violations, null, 2)).toEqual([]);
});
