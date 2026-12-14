import { test, expect } from './support/base-test';
import { deleteRun } from '../utils/delete-run';
import { startCareer } from '../utils/start-career';

/*
 * The `Team setup` door (`v3.0.0`).
 *
 * The cockpit's inline `Edit team state` disclosure retires in the same release, so this walks the
 * replacement path end to end: Cockpit → `Where to go` → the team page → back. The seven scalar fields
 * and the five grade selects are asserted by id because the editor owns them; this case proves the page
 * mounts the editor with its action and run identity, not that the editor's own form works (that is
 * `career-cockpit.spec.ts`'s team-state coverage, retargeted with it).
 */
const createdRunUrls: string[] = [];

test.afterEach(async ({ page }) => {
    for (const url of createdRunUrls.splice(0)) {
        await deleteRun(page, url);
    }
});

test('shows all five Unity Cup team races in order with no results on a fresh run', async ({ page }) => {
    const runUrl = await startCareer(page, 'unity_cup');
    createdRunUrls.push(runUrl);
    await page.getByRole('link', { name: 'Team setup' }).click();
    await expect(page).toHaveURL(`${runUrl}/team`);

    // D-8: database/seeders/data/unity-cup-team-races.json supplies slots, never run results.
    const expected = [
        ['round_1', 'Round 1'],
        ['round_2', 'Round 2'],
        ['round_3', 'Round 3'],
        ['round_4', 'Round 4'],
        ['finals', 'Finals'],
    ] as const;
    const slots = page.getByRole('region', { name: 'Team race calendar', exact: true }).getByRole('listitem');
    await expect(slots).toHaveCount(expected.length);
    for (const [index, [key, label]] of expected.entries()) {
        const slot = slots.nth(index);
        await expect(slot).toHaveAttribute('data-slot', key);
        await expect(slot.getByText(label, { exact: true })).toBeVisible();
        await expect(slot).toHaveAttribute('data-recorded', 'false');
        const absence = slot.locator('summary');
        await expect(absence).toBeVisible();
        await expect(absence).toHaveText(/^N\/A, No entry has been recorded against this slot\./);
    }
});

test('walks from the cockpit door to the team page and back', async ({ page }) => {
    // `startCareer` leaves the browser on the Cockpit, so the door is already in view.
    createdRunUrls.push(await startCareer(page, 'unity_cup'));

    await page.getByRole('link', { name: 'Team setup' }).click();
    await expect(page).toHaveURL(/\/training-runs\/\d+\/team$/);
    await expect(page.getByRole('heading', { level: 1, name: 'Team workspace' })).toBeVisible();

    // The page reads first: overview and roster are above the fold and the seven scalar fields sit
    // behind `Team state form`, which is the delivered bento shape. Opening it is part of the walk.
    // The overview is a named `region` rather than a heading — the card carries its title in the
    // landmark name so a screen reader reaches it by role, and this asserts the same handle.
    await expect(page.getByRole('region', { name: 'Team overview' })).toBeVisible();
    await expect(page.getByRole('region', { name: 'Recorded team roster, scrollable' })).toBeVisible();

    await page.getByText('Team state form').click();

    for (const field of [
        'team_name',
        'team_motto',
        'team_league_placement',
        'team_preseason_wins',
        'unity_trainings_count',
        'spirit_bursts_count',
        'extreme_bursts_count',
    ]) {
        await expect(page.locator(`#${field}`), `${field} is missing from the team page`).toBeVisible();
    }

    await expect(page.getByText('Team stat grades')).toBeVisible();

    await page.getByRole('link', { name: 'Back to Cockpit' }).click();
    await expect(page).toHaveURL(/\/cockpit$/);
    await expect(page.getByRole('heading', { name: 'Where to go' })).toBeVisible();
});

test('records one preseason round without touching its siblings, and a blank round is never a loss (D-10)', async ({ page }) => {
    // `D-10`: the four preseason rounds are separate records, so entering one round's result must not
    // write the other three. The fixture opens on a run with no round recorded at all, which is the
    // state where a write-everything form would fabricate three losses in one save.
    const runUrl = await startCareer(page, 'unity_cup');
    createdRunUrls.push(runUrl);

    await page.getByRole('link', { name: 'Team setup' }).click();
    await expect(page).toHaveURL(/\/training-runs\/\d+\/team$/);

    // The rounds live in the write form, which the bento keeps behind its disclosure.
    await page.getByText('Team state form').click();

    for (const round of [1, 2, 3, 4]) {
        const select = page.locator(`#preseason_round_${round}`);
        await expect(select, `round ${round} has no select`).toBeVisible();
        // Every round starts unrecorded: a fresh run records nothing, and a default of "Loss" would
        // be the fabricated reading this case exists to catch.
        await expect(select).toHaveValue('');
    }

    await page.selectOption('#preseason_round_2', { label: 'Win' });
    await page.getByRole('button', { name: 'Save team state' }).click();
    await expect(page.getByText('Saved.')).toBeVisible();

    await page.reload({ waitUntil: 'domcontentloaded' });
    await page.locator('#app > *').first().waitFor();

    // Round 2 kept its win; rounds 1, 3 and 4 are still unrecorded, never losses.
    await page.getByText('Team state form').click();
    await expect(page.locator('#preseason_round_2')).toHaveValue('WIN');
    for (const round of [1, 3, 4]) {
        await expect(page.locator(`#preseason_round_${round}`)).toHaveValue('');
    }

    // A later save must preserve both a recorded sibling and the two untouched blanks.
    await page.selectOption('#preseason_round_4', { label: 'Loss' });
    await page.getByRole('button', { name: 'Save team state' }).click();
    await expect(page.getByText('Saved.')).toBeVisible();
    await page.reload({ waitUntil: 'domcontentloaded' });
    await expect(page).toHaveURL(`${runUrl}/team`);
    await page.getByText('Team state form').click();
    await expect(page.locator('#preseason_round_1')).toHaveValue('');
    await expect(page.locator('#preseason_round_2')).toHaveValue('WIN');
    await expect(page.locator('#preseason_round_3')).toHaveValue('');
    await expect(page.locator('#preseason_round_4')).toHaveValue('LOSS');
});
