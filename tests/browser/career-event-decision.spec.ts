import { test, expect } from './support/base-test';
import { buildAxe } from '../utils/accessibility';
import { deleteRun } from '../utils/delete-run';
import { recordTurns } from '../utils/record-turns';

/*
 * Rendered evidence for SCREEN-012, the Event Decision, re-baselined at the HFW's region model after
 * the 2026-10-28 parity audit: What the event shows, Options, Record the outcome, This event's
 * provenance and the savebar. The event's own copy is the client's and is never transcribed by this
 * tool, so the option rows are the trainer's transcription (known choices become radios when the run
 * has any); that is the documented deviation in the page.
 */

const WRITE = { timeout: 60_000 } as const;
const createdRunUrls: string[] = [];

test.afterEach(async ({ page }) => {
    for (const url of createdRunUrls.splice(0)) {
        await deleteRun(page, url);
    }
});

async function openEventDecision(page: import('@playwright/test').Page): Promise<string> {
    await page.goto('/training-runs/create', { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await page.locator('#trainee-combobox').fill('Rice Shower');
    await page.keyboard.press('Enter');
    await page.selectOption('select[name="scenario"]', { value: 'trackblazer' });
    await page.getByRole('button', { name: 'Create run' }).click();
    await page.waitForURL(/\/training-runs\/\d+\/cockpit$/, WRITE);

    const runId = page.url().match(/\/training-runs\/(\d+)/)?.[1] ?? '';
    const runUrl = page.url().replace(/\/cockpit$/, '');
    createdRunUrls.push(page.url());

    await recordTurns(page, runId, 2);

    await page.goto(`${runUrl}/events`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    return runUrl;
}

test('renders the HFW region model with one savebar', async ({ page }) => {
    await openEventDecision(page);

    await expect(page.getByRole('heading', { name: 'A training event is asking', level: 1 })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'What the event shows', level: 2 })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Record the outcome', level: 2 })).toBeVisible();
    await expect(page.getByRole('heading', { name: "This event's provenance", level: 2 })).toBeVisible();
    await expect(page.locator('main table')).toHaveCount(1);
    await expect(page.locator('.savebar')).toHaveCount(1);
    await expect(page.locator('.savebar .btn-primary')).toHaveCount(1);
});

test('states the event-copy rule and keeps the keying fields behind one disclosure', async ({ page }) => {
    await openEventDecision(page);

    await expect(page.getByText(/Event text is the client's own copy/)).toBeVisible();
    await expect(page.getByText('No option predicts its outcome.')).toBeVisible();

    const details = page.locator('details').filter({ hasText: 'Where this event came from (required to record)' });

    await expect(details).not.toHaveAttribute('open', '');
    await expect(page.locator('input[name="source_name"]')).toBeHidden();
});

test('prints the provenance rows and the held outcome fields as absences', async ({ page }) => {
    await openEventDecision(page);

    await expect(page.getByText('Client screen')).toBeVisible();
    await expect(page.getByText('Not published')).toBeVisible();
    await expect(page.getByText(/Alarm Clock covers goal races only/)).toBeVisible();
    // Four marked absence cells, not every occurrence of the words: the card's own sentence quotes
    // them too, and a text count would read five.
    await expect(page.locator('[data-outcome="not-recorded"]')).toHaveCount(4);
});

test('records a transcribed choice and the run lists it afterwards', async ({ page }) => {
    const runUrl = await openEventDecision(page);

    await page.getByText('Where this event came from (required to record)').click();
    await page.selectOption('select[name="event_type"]', { value: 'SupportCard' });
    await page.locator('input[name="source_name"]').fill('The reporter asks for a quote');
    await page.locator('input[name="support_card_name"]').fill('Special Week');
    await page.locator('input[name="choice_label"]').fill('Say something kind.');

    await expect(page.locator('.savebar')).toContainText('Say something kind. selected');

    await page.getByRole('button', { name: 'Record event' }).click();
    await expect(page.getByText('Event choice recorded.')).toBeVisible(WRITE);

    await page.goto(`${runUrl}/events`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();
    await page.getByText('Recorded events on this run').click();

    await expect(page.getByText(/The reporter asks for a quote/)).toBeVisible();
});

test('sizes the event controls to the 44px contract', async ({ page }) => {
    await openEventDecision(page);

    const undersized = await page.locator('main a, main button, main select, main summary').evaluateAll((nodes) =>
        nodes.filter((node) => {
            const box = node.getBoundingClientRect();

            return box.width > 0 && box.height > 0 && box.height < 44;
        }).length,
    );

    expect(undersized).toBe(0);
});

test('reflows at 320px without pushing the page sideways', async ({ page }) => {
    await openEventDecision(page);
    await page.setViewportSize({ width: 320, height: 900 });

    expect(await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth + 1)).toBe(false);
});

test('passes an axe scan at WCAG A and AA', async ({ page }) => {
    await openEventDecision(page);

    const axe = await buildAxe(page);
    const results = await axe.analyze();

    expect(results.violations).toEqual([]);
});

test('holds the primary disabled until the required fields are filled (R7-31)', async ({ page }) => {
    // `StoreTurnEventRequest` requires turn, event_type, source_name and choice_label. The primary
    // carried only `:disabled="form.processing"`, so it invited a submit the server would reject — while
    // the group holding those fields is labelled "(required to record)" in the page's own copy.
    await openEventDecision(page);

    const primary = page.getByRole('button', { name: /Record event/ });

    // Nothing filled, and the disclosure that holds three of the four required fields is still shut.
    await expect(primary).toBeDisabled();

    // Open the disclosure and fill the required set one field at a time, proving the gate reads the
    // values rather than the disclosure's state.
    await page.getByText('Where this event came from (required to record)').click();
    await page.selectOption('select[name="event_type"]', { value: 'SupportCard' });
    await expect(primary).toBeDisabled();

    await page.locator('input[name="source_name"]').fill('The reporter asks for a quote');
    await expect(primary).toBeDisabled();

    // The last required field; now the primary is allowed.
    await page.locator('input[name="choice_label"]').fill('Say something kind.');
    await expect(primary).toBeEnabled();
});

test('prefills the same turn TrainingDetail names, on the same run (R7-32)', async ({ page }) => {
    // R7-32's claim is that the two halves of one convention print the same number. Both screens now
    // read that number from one owner -- the controllers ship it from `TrainingRun::nextTurnNumber()` --
    // so this is a cross-check of a single source rather than of two derivations. It exists because the
    // value had no rendered assertion at all: the sibling Feature case pinned the position and the turn
    // list and never the number (review finding 4).
    //
    // TrainingDetail takes its number from the server (`TrainingDecisionController:574` sends
    // `nextTurnNumber()`), so reading both screens on one run is a real cross-check of the helper the
    // Events and Inheritance forms use.
    const runUrl = await openEventDecision(page);
    const runId = runUrl.match(/\/training-runs\/(\d+)/)?.[1] ?? '';
    expect(runId).not.toBe('');

    const eventPrefill = Number(await page.locator('input[name="turn"]').inputValue());

    await page.goto(`/training-runs/${runId}/training`, { waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    const trainingPrefill = Number(await page.locator('#turn-turn').inputValue());

    // One run, one answer. The helper dropped the `+1` on the position branch (review finding 1), which
    // is what this catches: on a snapshot standing at turn 67 it prefilled 67 here and 68 there.
    expect(eventPrefill).toBe(trainingPrefill);
});

test('renders the undo disabled, matching what it says about itself (R7-21, walk-8 F-09)', async ({ page }) => {
    // R7-21 fixed Training detail, Race decision and the Timeline; the Event decision kept the
    // control live with the same title claiming the build has no undo. Walk 8 (F-09/F-32) is the
    // second occurrence. The binding matches its three siblings: disabled + the reason in `title`.
    await openEventDecision(page);

    const undo = page.getByRole('button', { name: /Undo turn \d+/ });
    await expect(undo).toBeVisible();
    await expect(undo).toBeDisabled();
    await expect(undo).toHaveAttribute('title', /no undo/);
});

test('the Alarm Clock explanation appears once at rest (N3.9)', async ({ page }) => {
    // Three copies used to print: the header lede, the Retryable row, and a standing Note. One
    // visible sentence sits by the decision; the longer form opens only on demand.
    await openEventDecision(page);

    const visible = await page.getByText(/Alarm Clock/).evaluateAll((nodes) =>
        nodes.filter((n) => {
            const style = getComputedStyle(n);
            return style.display !== 'none' && style.visibility !== 'hidden' && !n.closest('details:not([open])');
        }).map((n) => n.textContent?.trim()),
    );
    expect(visible).toHaveLength(1);
    expect(visible[0]).toContain('Alarm Clock covers goal races only');

    await page.getByText('Why an event cannot be retried').click();
    await expect(page.getByText(/does not re-open an event choice/)).toBeVisible();
});

/*
 * D04: a lost reply is not proof that nothing was saved. A validation refusal keeps its distinct
 * message; a transport/HTTP failure while recording shows the unconfirmed outcome, keeps every
 * entered field, offers the career timeline to check history, and never auto-replays the write.
 */
test('a lost write reply shows an unconfirmed outcome, keeps the entries and links the history check (D04)', async ({ page }) => {
    const runUrl = await openEventDecision(page);

    await page.getByText('Where this event came from (required to record)').click();
    await page.selectOption('select[name="event_type"]', { value: 'SupportCard' });
    await page.locator('input[name="source_name"]').fill('The reporter asks for a quote');
    await page.locator('input[name="choice_label"]').fill('Say something kind.');

    // Simulate a dropped reply on the write request only.
    const runId = runUrl.match(/\/training-runs\/(\d+)/)?.[1] ?? '';
    const writePattern = `**/training-runs/${runId}/events`;
    await page.route(writePattern, (route) => route.request().method() === 'POST' ? route.abort() : route.continue());

    await page.getByRole('button', { name: 'Record event' }).click();

    const alert = page.getByRole('alert').filter({ hasText: 'Event not confirmed. It may already be saved.' });
    await expect(alert).toBeVisible();
    await expect(alert.getByRole('link', { name: 'the career timeline' })).toHaveAttribute('href', `${runUrl}/timeline`);
    await expect(alert).toContainText('Your entries are still here');

    // The entered values are retained; nothing was cleared and nothing re-posted.
    await page.getByText('Where this event came from (required to record)').click();
    await expect(page.locator('input[name="source_name"]')).toHaveValue('The reporter asks for a quote');
    await expect(page.locator('input[name="choice_label"]')).toHaveValue('Say something kind.');

    await page.unroute(writePattern);
});

/*
 * U6 (browser runner not executed in this stage; Gate #294): the bond change clears with the other
 * per-choice fields only after a confirmed write. A server validation refusal arrives as the
 * Laravel redirect's Inertia page response (200, `X-Inertia: true`, props.errors with the field
 * error bag); a lost reply aborts the write request. Both keep every entered field, bond change
 * included.
 */
test('clears the bond change after a recorded event and keeps it on a refused or unconfirmed one (U6)', async ({ page }) => {
    const runUrl = await openEventDecision(page);
    const runId = runUrl.match(/\/training-runs\/(\d+)/)?.[1] ?? '';
    const writePattern = `**/training-runs/${runId}/events`;

    await page.getByText('Where this event came from (required to record)').click();
    await page.selectOption('select[name="event_type"]', { value: 'SupportCard' });
    await page.locator('input[name="source_name"]').fill('The reporter asks for a quote');
    await page.locator('input[name="choice_label"]').fill('Say something kind.');
    await page.locator('input[name="bond_delta"]').fill('5');

    // The validation refusal response Laravel's redirect lands on: a 200 Inertia page whose
    // props.errors carries the field error bag, built from the page's own data-page payload.
    const refusal = await page.evaluate(() => {
        const source = document.querySelector('script[data-page="app"][type="application/json"]')?.textContent ?? '{}';
        const payload = JSON.parse(source) as { props?: Record<string, unknown> };

        return {
            ...payload,
            props: { ...(payload.props ?? {}), errors: { bond_delta: 'The bond change must be a whole number.' } },
        };
    });

    await page.route(writePattern, (route) => route.request().method() === 'POST'
        ? route.fulfill({ status: 200, headers: { 'X-Inertia': 'true' }, json: refusal })
        : route.continue());

    await page.getByRole('button', { name: 'Record event' }).click();
    await expect(page.getByRole('alert').filter({ hasText: 'The server refused this event. Nothing was saved.' })).toBeVisible();
    await expect(page.locator('input[name="bond_delta"]')).toHaveValue('5');
    await expect(page.locator('input[name="bond_delta"]')).toHaveAttribute('aria-invalid', 'true');
    await expect(page.locator('input[name="bond_delta"]')).toHaveAttribute('aria-describedby', 'error-bond_delta');
    await expect(page.locator('#error-bond_delta')).toContainText('The bond change must be a whole number.');
    await expect(page.locator('input[name="choice_label"]')).toHaveValue('Say something kind.');

    await page.unroute(writePattern);

    // A lost reply is unconfirmed, not proof nothing was saved: fields stay, and no replay happens.
    let posts = 0;
    await page.route(writePattern, (route) => {
        if (route.request().method() === 'POST') {
            posts += 1;
            return route.abort();
        }

        return route.continue();
    });
    await page.getByRole('button', { name: 'Record event' }).click();
    await expect(page.getByRole('alert').filter({ hasText: 'Event not confirmed. It may already be saved.' })).toBeVisible();
    await expect(page.locator('input[name="bond_delta"]')).toHaveValue('5');
    await expect(page.locator('input[name="choice_label"]')).toHaveValue('Say something kind.');
    expect(posts).toBe(1);

    await page.unroute(writePattern);

    // A recorded event clears the per-choice fields, bond change included, and leaves no reuse.
    await page.getByRole('button', { name: 'Record event' }).click();
    await expect(page.getByText('Event choice recorded.')).toBeVisible(WRITE);
    await expect(page.locator('input[name="bond_delta"]')).toHaveValue('');
    await expect(page.locator('input[name="choice_label"]')).toHaveValue('');
    await expect(page.locator('input[name="bond_delta"]')).toHaveAttribute('aria-invalid', 'false');
});
