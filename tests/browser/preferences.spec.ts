import { test, expect } from './support/base-test';
import { buildAxe } from '../utils/accessibility';

// Rendered-copy evidence for the Preferences screen (SCR-SYS-002), rewritten against the HFW
// (preferences.html): one page head with one save verb, then a two-column card grid. The
// server-side PreferenceControlsTest asserts the props; this asserts what the browser shows.

async function ready(page: import('@playwright/test').Page): Promise<void> {
    await page.goto('/preferences');
    await page.locator('#app > *').first().waitFor();
}

test('Preferences renders its heading, the savebar and the shell nav', async ({ page }) => {
    await ready(page);

    await expect(page.getByRole('heading', { name: 'Preferences', level: 1 })).toBeVisible();
    await expect(page.getByText(/Settings are stored|Layout, language, theme/)).toBeVisible();

    // The savebar carries the screen's state line beside the one primary. Unedited, the form is
    // clean, so the line says so and the control is disabled (preferences.html:62-63).
    await expect(page.getByText('All changes saved', { exact: true })).toBeVisible();
    const save = page.getByRole('button', { name: 'Save changes' });
    await expect(save).toBeVisible();
    await expect(save).toBeDisabled();

    await expect(page.getByRole('link', { name: 'Dashboard' })).toBeVisible();
});

test('the screen is the wireframe card grid, in its reading order', async ({ page }) => {
    await ready(page);

    // SCR-SYS-002 (approved 2026-12-07) replaces the wireframe's two domain columns with one flat
    // sequence of seven semantic cards. This is the DOM, reading and keyboard order in every
    // composition: the bento spans change, the sequence never does.
    const headings = await page.locator('.prefs-bento > section > h2').allTextContents();
    expect(headings).toEqual([
        'Layout width',
        'Theme',
        'Character accent',
        'Dashboard',
        'Target defaults',
        'General preferences',
        'Data',
    ]);

    // Seven sections, each tagged with a stable identifier so the composition never depends on
    // positional selectors.
    const keys = await page.locator('.prefs-bento > section').evaluateAll((els) =>
        els.map((el) => el.getAttribute('data-prefs-section')),
    );
    expect(keys).toEqual(['layout', 'theme', 'accents', 'dashboard', 'targets', 'general', 'data']);

    // The wireframe's annotation key is a document artifact, not a screen (plan rule 9).
    await expect(page.getByText('Annotation key')).toHaveCount(0);
});

test('the bento composition follows the committed layout mode and the real usable width', async ({ page }) => {
    await ready(page);
    await page.setViewportSize({ width: 1920, height: 1080 });
    await ready(page);

    const form = page.locator('.prefs-bento');

    // The card measured below is the one the container query measures: the shell's padded content
    // box. The shell cap differs per mode, so the composition must follow the committed mode.
    const measure = async () =>
        form.evaluate((el) => {
            const secs = [...el.querySelectorAll(':scope > section')];
            const accents = el.querySelector('[data-prefs-section="accents"] > [role="radiogroup"]');
            return {
                mode: el.getAttribute('data-prefs-layout'),
                tracks: getComputedStyle(el).gridTemplateColumns.split(' ').length,
                widths: secs.map((s) => Math.round(s.getBoundingClientRect().width)),
                accentCols: accents ? getComputedStyle(accents).gridTemplateColumns.split(' ').length : 0,
                // The bento's own content box and gap, so a card's width can be predicted from its
                // declared track span instead of only compared against a sibling's.
                formWidth: el.getBoundingClientRect().width,
                gap: parseFloat(getComputedStyle(el).columnGap) || 0,
                overflow: document.documentElement.scrollWidth > document.documentElement.clientWidth,
            };
        });

    // Wide: the 12-track bento, accents spanning 8 of 12 so four tiles fit.
    await page.getByLabel(/^Wide/).check();
    await page.getByRole('button', { name: 'Save changes' }).click();
    await expect(page.getByText('All changes saved')).toBeVisible();
    const wide = await measure();
    expect(wide.mode).toBe('wide');
    expect(wide.tracks).toBe(12);
    expect(wide.accentCols).toBe(4);
    // Row 1 is 4/8: Theme is exactly twice Layout width.
    expect(wide.widths[1]).toBeGreaterThan(wide.widths[0] * 1.9);
    // Row 3 is 6/3/3, asserted as the declared spans rather than as a ratio: a ratio of the three
    // widths also accepts 8/2/2, so it cannot tell the committed composition from a wrong one.
    const track = (wide.formWidth - 11 * wide.gap) / 12;
    const spanWidth = (span: number) => span * track + (span - 1) * wide.gap;
    expect(Math.abs(wide.widths[4] - spanWidth(6))).toBeLessThanOrEqual(1);
    expect(Math.abs(wide.widths[5] - spanWidth(3))).toBeLessThanOrEqual(1);
    expect(Math.abs(wide.widths[6] - spanWidth(3))).toBeLessThanOrEqual(1);
    expect(wide.overflow).toBe(false);

    // Standard: two tracks, and Character accents owns the full row.
    await page.getByLabel(/^Standard/).check();
    await page.getByRole('button', { name: 'Save changes' }).click();
    await expect(page.getByText('All changes saved')).toBeVisible();
    const standard = await measure();
    expect(standard.mode).toBe('standard');
    expect(standard.tracks).toBe(2);
    expect(standard.accentCols).toBe(3);
    expect(standard.widths[2]).toBeGreaterThan(standard.widths[0] * 1.9);
    expect(standard.overflow).toBe(false);

    try {
        // Compact: one track, seven full-width cards, accents capped at two columns.
        await page.getByLabel(/^Compact/).check();
        await page.getByRole('button', { name: 'Save changes' }).click();
        await expect(page.getByText('All changes saved')).toBeVisible();
        const compact = await measure();
        expect(compact.mode).toBe('compact');
        expect(compact.tracks).toBe(1);
        expect(compact.accentCols).toBe(2);
        expect(new Set(compact.widths).size).toBe(1);
        expect(compact.overflow).toBe(false);

        // The narrowest width the composition must serve, and the exact width where the accent
        // cap and the narrow-stack rule once collided and Compact silently kept two columns.
        // Asserted last so the Compact store is already committed and no extra save is needed.
        await page.setViewportSize({ width: 320, height: 800 });
        await ready(page);
        const narrow = await measure();
        expect(narrow.mode).toBe('compact');
        expect(narrow.accentCols).toBe(1);
        expect(narrow.overflow).toBe(false);
    } finally {
        // Whatever happened above, neither the store nor the viewport may be left behind: the
        // scratch database is shared across the spec and the portrait width belongs to one case.
        // Each step is guarded because a throw inside finally would discard the try's own
        // exception and report only the restore failure.
        try {
            await page.setViewportSize({ width: 1920, height: 1080 });
            await ready(page);
            const standardRadio = page.getByLabel(/^Standard/);
            if (!(await standardRadio.isChecked())) {
                await standardRadio.check();
                await page.getByRole('button', { name: 'Save changes' }).click();
                await expect(page.getByText('All changes saved')).toBeVisible();
            }
        } catch {
            // A failed restore must not replace the assertion failure that caused it.
        }
    }
});

test('layout width is three stated options with their widths', async ({ page }) => {
    await ready(page);

    // preferences.html:78-98: each option names its measure, because the three words alone do not.
    const card = page.locator('.card', { has: page.getByRole('heading', { name: 'Layout width', exact: true }) }).first();
    await expect(card.getByText(/1152px/)).toBeVisible();
    await expect(card.getByText(/1536px/)).toBeVisible();
    // The Compact option reads the way the wireframe reads.
    await expect(card.locator('label', { hasText: 'Compact' })).toContainText(
        'Focused composition. A single reading column, best for forms and long copy.',
    );
    // And the note states the three measures the options are named after.
    await expect(card.getByText(/768 \/ 1152 \/ 1536/)).toBeVisible();

    const radios = page.locator('input[name="settings[dashboard_layout]"]');
    await expect(radios).toHaveCount(3);

    await page.getByLabel(/^Wide/).check();
    await expect(page.getByRole('button', { name: 'Save changes' })).toBeEnabled();
    await expect(page.getByText('Unsaved changes')).toBeVisible();

    await page.getByLabel(/^Standard/).check();
    await expect(page.getByRole('button', { name: 'Save changes' })).toBeDisabled();
    await expect(page.getByText('All changes saved')).toBeVisible();
});

test('theme is a choice of options, not a two-way switch', async ({ page }) => {
    await ready(page);

    // preferences.html:137-159 draws three. This build stores a fourth resolved palette (`eva01`,
    // owner request 2026-10-24), and a stored value a Trainer may already have selected cannot be
    // dropped from the only control that sets it, so the fourth option renders too.
    const radios = page.locator('input[name="theme"]');
    await expect(radios).toHaveCount(4);
    // Scoped to the Theme radiogroup: "Dreamer's Dawn" is also Special Week's approved accent
    // identity subtitle, so an unscoped getByText matches twice and resolves ambiguously.
    const themeGroup = page.getByRole('radiogroup', { name: 'Theme' });
    for (const label of ['Follow the system', 'Azure Daybreak', 'Midnight Circuit', "Dreamer's Dawn"]) {
        await expect(themeGroup.getByText(label, { exact: true })).toBeVisible();
    }
    // The legacy standalone palette is retained for a stored value, but it is not offered as a new
    // ordinary choice. Restored from 50c36ae7 after cbc57055 swept in a peer's working-tree edit.
    await expect(page.locator('input[name="theme"][value="eva01"]')).toHaveCount(0);
    await expect(page.getByText('Follow your operating system colour preference.')).toBeVisible();
    await expect(page.getByText('Changes take effect after Save changes and apply throughout the app.')).toBeVisible();
});

test('the accent state line reports what is applied, not what is drafted', async ({ page }) => {
    await ready(page);

    const state = page.locator('[data-accent-state]');
    await expect(state).toBeVisible();
    const save = page.getByRole('button', { name: 'Save changes' });

    // The scratch database is shared by the whole run, so an earlier spec can have left an accent
    // applied. Normalise through the screen itself: no stored accent under an ordinary theme is the
    // state this line's third branch describes. Save only runs when the normalisation dirtied the form.
    await page.locator('#field-theme_system').check();
    await page.locator('#settings_character_accent_none').check();
    if (await save.isEnabled()) {
        await save.click();
        await expect(page.getByText('All changes saved').first()).toBeVisible();
    }

    // With no accent applied, the line says what is on screen: no accent applied.
    await expect(state).toHaveText(/No accent is applied/);

    // Choosing an accent changes the DRAFT only. Until a receipt comes back the page still renders
    // the old appearance, so the line must not start claiming the new choice is live. This is the
    // assertion the draft-reading version of this line failed.
    const accentGroup = page.getByRole('radiogroup', { name: 'Character accent' });
    await accentGroup.getByRole('radio').nth(1).check();
    await expect(page.getByText('Unsaved changes')).toBeVisible();
    await expect(state).toHaveText(/No accent is applied/);

    // A standalone theme carries no accent for as long as it is unsaved, so the line keeps
    // describing the current ordinary appearance rather than the pending one.
    const themeGroup = page.getByRole('radiogroup', { name: 'Theme' });
    await themeGroup.getByRole('radio', { name: /Dreamer's Dawn/ }).check();
    await expect(state).toHaveText(/No accent is applied/);
    // The draft-scoped note is what speaks about the pending choice, and it appears now.
    await expect(page.getByText(/Saving this theme turns character accents off/)).toBeVisible();

    // The saved branch. Without it, a line that always says "no accent is applied" satisfies every
    // assertion above for free. An ordinary theme plus a chosen accent makes the receipt name it.
    await page.locator('#field-theme_system').check();
    await accentGroup.getByRole('radio').nth(1).check();
    await save.click();
    await expect(page.getByText('All changes saved').first()).toBeVisible();
    await expect(state).toHaveText(/Applied now: /);

    // Leave the shared scratch database as the normalisation above found it.
    await page.locator('#settings_character_accent_none').check();
    await save.click();
    await expect(page.getByText('All changes saved').first()).toBeVisible();
});

test('the language control is the one language the corpus holds, and says why', async ({ page }) => {
    await ready(page);

    // preferences.html:167-173 draws a select with two languages. This build's corpus is
    // Global-labelled only and the writer refuses a second language, so the control carries the
    // one option that exists, disabled, and names the reason.
    const select = page.getByLabel('Interface language');
    await expect(select).toBeVisible();
    await expect(select).toBeDisabled();
    await expect(select.locator('option')).toHaveCount(1);
    await expect(page.getByText("the corpus holds no other language's strings")).toBeVisible();

    // The wireframe's own line about game vocabulary still reads on the card.
    await expect(
        page.getByText(/Game vocabulary is the client's own English either way/),
    ).toBeVisible();
});

test('the target defaults grid carries the five stats and the default scenario', async ({ page }) => {
    await ready(page);

    const card = page
        .locator('.card', { has: page.getByRole('heading', { name: 'Target defaults', exact: true }) })
        .first();

    for (const stat of ['Speed', 'Stamina', 'Power', 'Guts', 'Wit']) {
        await expect(card.getByLabel(stat, { exact: true })).toBeVisible();
    }

    // The wireframe's sixth cell is the default scenario, which is the preference this build
    // stores: one option per scenario the matrix composes, plus the empty state.
    const scenario = card.getByLabel('Default scenario');
    await expect(scenario).toBeVisible();
    const options = await scenario.locator('option').allTextContents();
    expect(options[0]).toBe('Not set');
    expect(options.length).toBeGreaterThan(1);
});

test('saving a preference confirms in place without a full reload', async ({ page }) => {
    await ready(page);

    await page.getByRole('checkbox', { name: 'Numeric failure estimate' }).check();
    await expect(page.getByRole('button', { name: 'Save changes' })).toBeEnabled();
    await page.getByRole('button', { name: 'Save changes' }).click();
    await expect(page.getByRole('status').filter({ hasText: 'Preferences saved.' })).toBeVisible();

    // The form returns to clean, so the control is disabled again.
    await expect(page.getByRole('button', { name: 'Save changes' })).toBeDisabled();
    await expect(page.getByText('All changes saved')).toBeVisible();

    await page.reload();
    await page.locator('#app > *').first().waitFor();
    await expect(page.getByRole('checkbox', { name: 'Numeric failure estimate' })).toBeChecked();

    // Leave it off: the browser suite shares the database with every other spec.
    await page.getByRole('checkbox', { name: 'Numeric failure estimate' }).uncheck();
    await page.getByRole('button', { name: 'Save changes' }).click();
    await expect(page.getByRole('status').filter({ hasText: 'Preferences saved.' })).toBeVisible();
});

test('a second save re-announces the flash after a real edit', async ({ page }) => {
    await ready(page);

    const save = page.getByRole('button', { name: 'Save changes' });
    const speed = page.getByLabel('Speed', { exact: true });
    const flash = page.getByRole('status').filter({ hasText: 'Preferences saved.' });

    // The screen starts clean, so the save verb is disabled: one save model, one verb, disabled
    // when clean (preferences.html:62-63).
    await expect(save).toBeDisabled();
    await expect(page.getByText('All changes saved')).toBeVisible();

    // A real edit, not a no-op submit: a stat target the Trainer typed. The control is disabled
    // while clean, so this also proves the nested write is seen by the clean/dirty comparison.
    await speed.fill('900');
    await expect(save).toBeEnabled();
    await expect(page.getByText('Unsaved changes')).toBeVisible();
    await save.click();
    await expect(flash).toBeVisible();

    // The dismiss affordance clears the message while the live region stays mounted (WCAG 4.1.3),
    // so the next announcement has to be a new one rather than the same sentence still on screen.
    await page.getByRole('button', { name: 'Dismiss' }).click();
    await expect(page.getByText('Preferences saved.')).toHaveCount(0);

    // A second genuine write re-announces: the layout watches the props object, not the text.
    await speed.fill('950');
    await expect(save).toBeEnabled();
    await save.click();
    await expect(flash).toBeVisible();

    // And the banner leaves on its own after five seconds (plan 6B.6).
    await page.waitForTimeout(5500);
    await expect(page.getByText('Preferences saved.')).toHaveCount(0);

    // Leave the store as it was found: a stored stat default pre-fills the build-target step, and
    // the suite shares one database.
    await speed.fill('');
    await expect(save).toBeEnabled();
    await save.click();
    await expect(flash).toBeVisible();
});

test('refuses a stat target above the engine ceiling and ties the message to its input', async ({ page }) => {
    await ready(page);

    const speed = page.getByLabel('Speed', { exact: true });
    await expect(speed).toBeVisible();
    // The ceiling is the range the field itself states, so the number the refusal is measured
    // against is the one the field carries.
    const hint = await page.locator('#hint-settings_stat_target_defaults_Speed').textContent();
    const cap = Number(hint?.split('-')[1]);
    expect(cap).toBeGreaterThan(0);

    await speed.fill(String(cap + 1));
    await expect(page.getByRole('button', { name: 'Save changes' })).toBeEnabled();
    await page.getByRole('button', { name: 'Save changes' }).click();

    // The refusal is referenced by the input that caused it (SCREEN_SPEC.md SCR-SYS-002).
    await expect(speed).toHaveAttribute('aria-invalid', 'true');

    // And focus lands on that input (WCAG 2.4.3). This is the key family `c2967b36` dropped from
    // `firstControlId()`, so it is the family a re-regression would silently take focus away from
    // again: the refusal renders on the control, and the `error-block-<key>` fallback has no element
    // here to focus. (AUD-20261102-003 F-03)
    await expect(speed).toBeFocused();

    // Read describedby only after the refusal has landed: before the response the input still
    // advertises its hint id, so a read taken straight after the click captures the wrong token.
    const describedBy = await speed.getAttribute('aria-describedby');
    expect(describedBy).toBeTruthy();
    const errorId = (describedBy ?? '').split(' ').find((id) => id.includes('error'));
    expect(errorId).toBeTruthy();
    await expect(page.locator(`#${errorId}`)).toBeVisible();

    // The refusal wrote nothing, so clearing the field returns the form to the state it loaded in and
    // the save control goes back to refusing to fire. Asserted rather than clicked: a second save here
    // would be a no-op write the disabled state deliberately prevents.
    await speed.fill('');
    await expect(page.getByRole('button', { name: 'Save changes' })).toBeDisabled();
});

test('a default-scenario refusal moves focus to the scenario select', async ({ page }) => {
    await ready(page);

    // The select's own options are the accepted values, so no UI path offers an out-of-list choice.
    // Add one and submit it: the refusal is the server's real rule, and the assertion is about
    // where focus lands after it (AUD-20261102-003 F-03, the family `c2967b36` dropped from
    // `firstControlId()`).
    await page.evaluate(() => {
        const select = document.querySelector('#field-settings_default_scenario') as HTMLSelectElement;
        const option = document.createElement('option');
        option.value = 'not-a-scenario';
        option.textContent = 'Not a scenario';
        select.appendChild(option);
        select.value = 'not-a-scenario';
        select.dispatchEvent(new Event('change', { bubbles: true }));
    });

    await expect(page.getByRole('button', { name: 'Save changes' })).toBeEnabled();
    await page.getByRole('button', { name: 'Save changes' }).click();

    // The select carries `controlId('settings.default_scenario')` from `BaseSelect`'s `:id`, so
    // focus landing here is the fix; before it, the fallback `error-block-<key>` had no element.
    const scenario = page.locator('#field-settings_default_scenario');
    await expect(scenario).toHaveAttribute('aria-invalid', 'true');
    await expect(scenario).toBeFocused();
});

test('the Data card offers the export and the backup, and the backup is a real write', async ({ page }) => {
    await ready(page);

    // preferences.html:119-128 draws the Data card: the two actions and the line that says what
    // each one is. This build's backup is server-side and reports the path it wrote, so the
    // control is never an inert button.
    const card = page.locator('.card', { has: page.getByRole('heading', { name: 'Data', exact: true }) }).first();
    const exportLink = card.getByRole('link', { name: 'Download JSON export' });
    await expect(exportLink).toHaveAttribute('href', /export/);
    await expect(card.getByRole('button', { name: 'Write a backup' })).toBeVisible();
    await expect(
        card.getByText('The JSON export lists your careers, turn entries, Veterans and saved settings.'),
    ).toBeVisible();
    await expect(
        card.getByText('Full recovery uses a backup: a complete copy you can restore from.'),
    ).toBeVisible();
    await expect(card.getByRole('link', { name: /Export everything/ })).toHaveCount(0);

    // The backup writes a snapshot and says where it went.
    await card.getByRole('button', { name: 'Write a backup' }).click();
    const flash = page.getByRole('status').filter({ hasText: 'Backup written to' });
    await expect(flash).toBeVisible();
    await expect(flash).toContainText('backups');
});

test('the Dashboard card states which cards are shown', async ({ page }) => {
    await ready(page);

    const card = page.locator('.card', { has: page.getByRole('heading', { name: 'Dashboard', exact: true }) }).first();
    await expect(card.getByRole('columnheader', { name: 'Card' })).toBeVisible();
    await expect(card.getByRole('columnheader', { name: 'Shown' })).toBeVisible();
    await expect(card.getByText('Hidden cards are excluded, not collapsed.')).toBeVisible();

    // The wireframe's four rows, each with the live control that shows whether it is hidden.
    // The Shown cell carries the control, whose own accessible name is the row's label, so the
    // label cell is the first of the two.
    for (const label of ['Active career', 'Needs you', 'Recent veterans', 'Quick actions']) {
        await expect(card.getByRole('cell', { name: label, exact: true }).first()).toBeVisible();
        await expect(card.getByRole('checkbox', { name: label })).toBeVisible();
    }
});

test('the saved dashboard layout and hidden cards survive a reload and reflect on the Dashboard', async ({ page }) => {
    await ready(page);

    await page.getByLabel(/^Compact/).check();
    await page.getByRole('button', { name: 'Save changes' }).click();
    await expect(page.getByRole('status').filter({ hasText: 'Preferences saved.' })).toBeVisible();

    await page.reload();
    await page.locator('#app > *').first().waitFor();
    await expect(page.getByLabel(/^Compact/)).toBeChecked();

    // The Dashboard honours it. The landing screen is `/`, not `/dashboard`.
    await page.goto('/');
    await page.locator('#app > *').first().waitFor();
    await expect(page.locator('[data-dashboard-root]')).toHaveAttribute('data-layout', 'compact');

    // Reset so the suite leaves the store as it found it.
    await ready(page);
    await page.getByLabel(/^Standard/).check();
    await page.getByRole('button', { name: 'Save changes' }).click();
    await expect(page.getByRole('status').filter({ hasText: 'Preferences saved.' })).toBeVisible();
});

test('Reset layout to defaults is a two-click confirm that commits', async ({ page }) => {
    await ready(page);

    // The reset only commits from a dirty draft, so the test plants one first and restores in a
    // finally: a mid-test failure must not leave the store in Compact for the cases after it.
    const compact = page.getByLabel(/^Compact/);
    const standard = page.getByLabel(/^Standard/);
    await expect(standard).toBeChecked();
    const save = page.getByRole('button', { name: 'Save changes' });
    const saved = page.getByRole('status').filter({ hasText: 'Preferences saved.' });

    try {
        await compact.check();
        await save.click();
        await expect(saved).toBeVisible();
        await ready(page);
        await expect(compact).toBeChecked();

        await page.getByRole('button', { name: 'Reset layout to defaults' }).click();
        const confirm = page.getByRole('button', { name: 'Reset?' });
        await expect(confirm).toBeVisible();

        // The arm is announced, not only re-labelled (AUD-20261102-003 F-06). The button's
        // `aria-label` carries the same sentence, but a label is read only when focus is on the
        // control; the live region is what tells a Trainer who activated the button by name that
        // its state changed.
        await expect(page.getByRole('status').filter({ hasText: 'Reset armed.' })).toBeVisible();
        await expect(confirm).toHaveAttribute('aria-label', /five seconds/);

        await confirm.click();
        // D23/F5c: the reset announces itself through its own dedicated status once the matching
        // receipt lands; it never sets the ordinary `Preferences saved.` flash.
        await expect(
            page.getByRole('status').filter({ hasText: 'Layout reset to defaults.' }),
        ).toBeVisible();
        // The committed state, not just the status: Standard is what reset restores, and it has to
        // survive a reload to prove the write rather than a client-only repaint.
        await ready(page);
        await expect(standard).toBeChecked();
    } finally {
        // Guarded: a throw here would discard the assertion failure that triggered the restore.
        try {
            await ready(page);
            if (await compact.isChecked()) {
                await standard.check();
                await save.click();
                await expect(saved).toBeVisible();
            }
        } catch {
            // A failed restore must not replace the assertion failure that caused it.
        }
    }
});

test('sizes the preferences controls to the 44px contract and refrains at 320px', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await ready(page);

    const overflow = await page.evaluate(
        () => document.documentElement.scrollWidth - document.documentElement.clientWidth,
    );
    expect(overflow).toBeLessThanOrEqual(1);

    await page.setViewportSize({ width: 1280, height: 800 });
    const box = await page.getByRole('button', { name: 'Save changes' }).boundingBox();
    expect(box!.height).toBeGreaterThanOrEqual(44);
});

test('passes an axe scan at WCAG A and AA', async ({ page }) => {
    await ready(page);
    const axe = await buildAxe(page);
    const results = await axe.analyze();
    expect(results.violations.map((v) => `${v.id}: ${v.nodes.length}`)).toEqual([]);
});

test('the Data card names the export groups and points full recovery at a backup (D22)', async ({ page }) => {
    await ready(page);

    const card = page.locator('.card', { has: page.getByRole('heading', { name: 'Data', exact: true }) }).first();
    const exportLink = card.getByRole('link', { name: 'Download JSON export' });
    await expect(exportLink).toHaveAttribute('href', /export/);
    await expect(card.getByText(/careers, turn entries, Veterans and saved settings/)).toBeVisible();
    await expect(card.getByText(/Full recovery uses a backup/)).toBeVisible();
    await expect(card.getByRole('link', { name: /Export everything/ })).toHaveCount(0);
});

test('a dashboard toggle writes its one canonical visibility key and the Dashboard honors it (D18)', async ({ page }) => {
    await ready(page);
    const needsYou = page.getByRole('checkbox', { name: 'Needs you' });

    try {
        await needsYou.uncheck();
        await page.getByRole('button', { name: 'Save changes' }).click();
        await expect(page.getByRole('status').filter({ hasText: 'Preferences saved.' })).toBeVisible();

        await page.goto('/');
        await page.locator('#app > *').first().waitFor();
        await expect(page.locator('[data-card="needs_you"]')).toBeHidden();

        await ready(page);
        await expect(needsYou).not.toBeChecked();
    } finally {
        try {
            await ready(page);
            if (!(await needsYou.isChecked())) {
                await needsYou.check();
                await page.getByRole('button', { name: 'Save changes' }).click();
                await expect(page.getByRole('status').filter({ hasText: 'Preferences saved.' })).toBeVisible();
            }
        } catch {
            // A failed restore must not replace the assertion failure that caused it.
        }
    }
});

test('a layout reset preserves unrelated unsaved edits and announces pending then confirmed (D23)', async ({ page }) => {
    await ready(page);
    const save = page.getByRole('button', { name: 'Save changes' });
    const saved = page.getByRole('status').filter({ hasText: 'Preferences saved.' });

    // Stage a dirty unrelated edit (a default scenario) and leave it unsaved.
    const scenario = page.locator('#field-settings_default_scenario');
    const original = await scenario.inputValue();
    await scenario.selectOption({ index: (await scenario.locator('option').count()) > 1 ? 1 : 0 });
    await expect(page.getByText('Unsaved changes')).toBeVisible();

    try {
        await page.getByRole('button', { name: 'Reset layout to defaults' }).click();
        await page.getByRole('button', { name: 'Reset?' }).click();

        // The confirmed reset is announced only after the matching receipt.
        await expect(page.getByRole('status').filter({ hasText: 'Layout reset to defaults.' })).toBeVisible();

        // The unrelated edit stays in the draft and dirty: the reset submitted only layout fields.
        await expect(scenario).not.toHaveValue(original);
        await expect(page.getByText('Unsaved changes')).toBeVisible();
    } finally {
        try {
            await ready(page);
            await expect(page.getByText('All changes saved', { exact: true })).toBeVisible();
            if ((await page.locator('#field-settings_default_scenario').inputValue()) !== original) {
                await page.locator('#field-settings_default_scenario').selectOption({ index: 0 });
                if (await save.isEnabled()) {
                    await save.click();
                    await expect(saved).toBeVisible();
                }
            }
        } catch {
            // A failed restore must not replace the assertion failure that caused it.
        }
    }
});


/*
 * F5c (authored; browser runner not executed in this stage, Gate #294): the layout reset announces
 * each failure path through its own `resetStatus`, never through the ordinary `Preferences saved.`
 * flash, and never claims a confirmed reset. The PUT is mocked at the Inertia response boundary:
 * missing receipt fields keep a 200 for `onSuccess` to reject, an HTTP exception and a dropped
 * connection take the error callbacks, and an unattended arm expires after five seconds.
 */
async function currentInertiaPage(page: import('@playwright/test').Page): Promise<Record<string, unknown>> {
    return page.evaluate(() => {
        const source = document.querySelector('script[data-page="app"][type="application/json"]')?.textContent ?? '{}';

        return JSON.parse(source) as Record<string, unknown>;
    });
}

test('expires an unconfirmed reset arm without changing anything (F5c)', async ({ page }) => {
    await page.clock.install();
    await ready(page);

    const compact = page.getByLabel(/^Compact/);
    await expect(page.getByLabel(/^Standard/)).toBeChecked();

    await page.getByRole('button', { name: 'Reset layout to defaults' }).click();
    await expect(page.getByRole('status').filter({ hasText: 'Reset armed.' })).toBeVisible();

    await page.clock.fastForward(5_000);
    await expect(page.getByRole('status').filter({ hasText: 'Reset not confirmed; nothing changed.' })).toBeVisible();
    await expect(page.getByRole('button', { name: 'Reset layout to defaults' })).toBeVisible();
    await expect(compact).not.toBeChecked();
});

test('announces an unconfirmed reset when the receipt does not match (F5c)', async ({ page }) => {
    await ready(page);

    const payload = await currentInertiaPage(page) as {
        props?: Record<string, unknown> & { app?: { preferencesRevision?: string | null } };
        [key: string]: unknown;
    };
    // Committed-shaped receipt whose request id belongs to another dispatch: the only failing check
    // is `flash.appearanceReadId !== requestId` inside `committedReceipt`. The shared prop
    // `props.flash` is what `Edit.vue` reads; top-level `flash` is kept identical for the banner.
    const receipt = {
        status: 'Preferences saved.',
        preferencesOutcome: 'committed',
        appearanceReadId: 'not-this-request',
        preferencesSavedRevision: payload.props?.app?.preferencesRevision ?? null,
    };
    let put = 0;
    await page.route('**/preferences', (route) => {
        if (route.request().method() !== 'PUT') {
            return route.continue();
        }

        put += 1;

        return route.fulfill({
            status: 200,
            headers: { 'X-Inertia': 'true' },
            json: {
                ...payload,
                props: {
                    ...(payload.props ?? {}),
                    flash: receipt,
                },
                flash: receipt,
            },
        });
    });

    await page.getByRole('button', { name: 'Reset layout to defaults' }).click();
    await page.getByRole('button', { name: 'Reset?' }).click();

    await expect(
        page.getByRole('status').filter({ hasText: 'Layout reset not confirmed. Your draft is retained.' }),
    ).toBeVisible();
    await expect(page.getByRole('status').filter({ hasText: 'Preferences saved.' })).toHaveCount(0);
    await expect(page.getByRole('status').filter({ hasText: 'Layout reset to defaults.' })).toHaveCount(0);
    expect(put).toBe(1);
});

test('announces a refused reset when the server answers with an HTTP exception (F5c)', async ({ page }) => {
    await ready(page);

    await page.route('**/preferences', async (route) => {
        if (route.request().method() === 'PUT') {
            await route.fulfill({ status: 500, contentType: 'text/plain', body: 'Server error' });

            return;
        }

        await route.continue();
    });

    await page.getByRole('button', { name: 'Reset layout to defaults' }).click();
    await page.getByRole('button', { name: 'Reset?' }).click();

    await expect(
        page.getByRole('status').filter({ hasText: 'The server did not confirm the layout reset. Your draft is retained.' }),
    ).toBeVisible();
    await expect(page.getByRole('status').filter({ hasText: 'Layout reset to defaults.' })).toHaveCount(0);
});

test('announces a lost reply on reset and never replays it (F5c)', async ({ page }) => {
    await ready(page);

    let put = 0;
    await page.route('**/preferences', (route) => {
        if (route.request().method() === 'PUT') {
            put += 1;

            return route.abort();
        }

        return route.continue();
    });

    await page.getByRole('button', { name: 'Reset layout to defaults' }).click();
    await page.getByRole('button', { name: 'Reset?' }).click();

    await expect(
        page.getByRole('status').filter({ hasText: 'The connection ended before the layout reset was confirmed. Your draft is retained.' }),
    ).toBeVisible();
    await expect(page.getByRole('status').filter({ hasText: 'Layout reset to defaults.' })).toHaveCount(0);
    expect(put).toBe(1);
});
