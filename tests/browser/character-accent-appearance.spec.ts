import { test, expect, getLastVerifiedIdentity } from './support/base-test';
import type { Page } from '@playwright/test';
import { DatabaseSync } from 'node:sqlite';
import { randomUUID } from 'node:crypto';
import { existsSync } from 'node:fs';
import { resolvedScratchDatabase } from './global-setup';
import { expectedDatabaseDigest } from './support/server-identity';

/*
 * OD-CAS P7 — character-accent appearance & accessibility (BROWSER).
 *
 * The controls live on `/preferences`; the accent is *observed* on a content page (`/umamusume`)
 * because the contract is that a full page load carries the stored accent in the served HTML, so
 * there is no flash before the client boots. Every case therefore saves on `/preferences` and
 * asserts against a fresh document (and, for the first-paint cases, against the response body).
 *
 * Session-private (KI-73/KI-80):
 *   PLAYWRIGHT_PORT=<port> PLAYWRIGHT_SCRATCH_DB=.scratch-uma/<session>/browser-<port>.sqlite
 *     npm run test:browser -- character-accent-appearance
 * Never port 8000, never the dev DB.
 */

type AccentId = 'special-week' | 'rice-shower' | 'gold-ship' | 'silence-suzuka' | 'tokai-teio' | 'mejiro-mcqueen' | 'symboli-rudolf' | 'mayano-top-gun' | 'haru-urara' | 'agnes-tachyon';

const ACCENTS: readonly AccentId[] = ['special-week', 'rice-shower', 'gold-ship', 'silence-suzuka', 'tokai-teio', 'mejiro-mcqueen', 'symboli-rudolf', 'mayano-top-gun', 'haru-urara', 'agnes-tachyon'];

/*
 * The accepted light-ramp registry (app.css P4; frozen harness acceptance.json). Duplicated here on
 * purpose: a spec that read the expected value out of the same stylesheet it is measuring would
 * stay green for a registry that had been emptied.
 */
type Palette = { accent: string; ink: string; action: string; on: string };
const LIGHT: Record<AccentId, Palette> = {
    'special-week': { accent: '#9C287E', ink: '#8C2471', action: '#9C287E', on: '#FFFFFF' },
    'rice-shower': { accent: '#384A86', ink: '#384A86', action: '#384A86', on: '#FFFFFF' },
    'gold-ship': { accent: '#AB2340', ink: '#9A203A', action: '#AB2340', on: '#FFFFFF' },
    'silence-suzuka': { accent: '#087A46', ink: '#065F37', action: '#087342', on: '#FFFFFF' },
    'tokai-teio': { accent: '#366CB1', ink: '#1F5294', action: '#245EAA', on: '#FFFFFF' },
    'mejiro-mcqueen': { accent: '#00787F', ink: '#005C62', action: '#006F75', on: '#FFFFFF' },
    'symboli-rudolf': { accent: '#1C7763', ink: '#165D4D', action: '#1A6F5D', on: '#FFFFFF' },
    'mayano-top-gun': { accent: '#AB5120', ink: '#8A3A0F', action: '#A64612', on: '#FFFFFF' },
    'haru-urara': { accent: '#B44366', ink: '#922C4C', action: '#AE345A', on: '#FFFFFF' },
    'agnes-tachyon': { accent: '#1A777B', ink: '#115A5E', action: '#156E73', on: '#FFFFFF' },
};
const DARK: Record<AccentId, Palette> = Object.fromEntries(Object.entries({
    'special-week': '#EE6DCB', 'rice-shower': '#A6B6F5', 'gold-ship': '#FF8098',
    'silence-suzuka': '#29BD70', 'tokai-teio': '#79AFFF', 'mejiro-mcqueen': '#44D7DE',
    'symboli-rudolf': '#66D5B7', 'mayano-top-gun': '#FFAC72', 'haru-urara': '#FA7395', 'agnes-tachyon': '#61D8DC',
}).map(([id, fill]) => [id, { accent: fill, ink: fill, action: fill, on: '#050A1B' }])) as Record<AccentId, Palette>;

/** Fixture writes are restricted to the already identity-verified, existing harness DB. */
function seedAppearance(theme: 'light' | 'eva01' = 'light', accent: AccentId | null = null): void {
    const identity = getLastVerifiedIdentity();
    if (identity === undefined) throw new Error('The browser identity preflight must run before any appearance fixture write.');
    const path = resolvedScratchDatabase();
    if (!existsSync(path) || !path.replaceAll('\\', '/').includes('/.scratch-uma/')) throw new Error('Appearance fixture requires an existing scratch database.');
    if (identity.dbDigest !== expectedDatabaseDigest(path)) throw new Error('Appearance fixture path differs from the verified server database.');
    const db = new DatabaseSync(path);
    try {
        const row = db.prepare("SELECT value FROM preferences WHERE key = 'settings'").get() as { value: string } | undefined;
        const settings = row ? JSON.parse(row.value) : {};
        if (accent === null) delete settings.character_accent;
        else settings.character_accent = accent;
        const put = db.prepare('INSERT INTO preferences (key, value, created_at, updated_at) VALUES (?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP) ON CONFLICT(key) DO UPDATE SET value = excluded.value');
        db.exec('BEGIN IMMEDIATE');
        put.run('theme', theme);
        put.run('settings', JSON.stringify(settings));
        put.run('__preferences_revision', `${randomUUID()}-0`);
        db.exec('COMMIT');
    } finally { db.close(); }
}

/** Roles the registry must leave at the theme value: they are the leak surface. */
const PRESERVED_LIGHT = { soft: '#DCEBFC', ring: '#2455C9' };

/**
 * The option ids `Edit.vue` assigns. The card label also carries the hint, so the input's
 * accessible name is "Gold Ship Crimson accent…" — `getByLabel` would need a substring match and
 * would then also match the hint text of a neighbour. The id is the stable handle.
 */
const accentInput = (accent: AccentId | null): string =>
    `#settings_character_accent_${accent ?? 'none'}`;

const themeInput = (theme: 'system' | 'light' | 'dark' | 'eva01' | 'dreamers-dawn'): string => `#field-theme_${theme}`;

/** `getComputedStyle` returns the literal token, so `#FFFFFF` can come back as `#FFF`. */
const hex = (value: string): string => {
    const digits = value.trim().toUpperCase().replace('#', '');

    return `#${digits.length === 3 ? digits.split('').map((c) => c + c).join('') : digits}`;
};

async function savePreferences(
    page: Page,
    accent: AccentId | null,
    theme: 'system' | 'light' | 'dark' | 'eva01' | 'dreamers-dawn',
): Promise<void> {
    await page.goto('/preferences');

    const accentBox = page.locator(accentInput(accent));
    const themeBox = page.locator(themeInput(theme));

    // The scratch DB is shared by the whole spec, so a case can start from the state its
    // predecessor saved. Save is disabled until the form is dirty; nothing to do if it is not.
    if ((await accentBox.isChecked()) && (await themeBox.isChecked())) {
        return;
    }

    await themeBox.check();
    await accentBox.check();
    await page.getByRole('button', { name: 'Save changes' }).click();

    await expect(page.getByText('All changes saved').first()).toBeVisible();
}

/** WCAG 2.1 relative luminance and contrast ratio, computed in the page. */
async function contrastRatio(page: Page, foreground: string, background: string): Promise<number> {
    return page.evaluate(([fg, bg]) => {
        const luminance = (hex: string): number => {
            const h = hex.replace('#', '');
            const full = h.length === 3 ? h.split('').map((c) => c + c).join('') : h;
            const [r, g, b] = [0, 2, 4].map((i) => {
                const c = parseInt(full.slice(i, i + 2), 16) / 255;

                return c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4;
            });

            return 0.2126 * r + 0.7152 * g + 0.0722 * b;
        };
        const a = luminance(fg);
        const b = luminance(bg);

        return (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
    }, [foreground, background]);
}

test.describe('OD-CAS character accent appearance', () => {
    test.beforeEach(() => seedAppearance());
    test('first paint carries the stored accent in the served document (no flash)', async ({ page }) => {
        await savePreferences(page, 'gold-ship', 'system');

        // The no-flash contract is about the HTML the server sends, before any script runs, so the
        // assertion is made against the response body rather than the hydrated DOM.
        const response = await page.request.get('/umamusume');
        expect(response.status()).toBe(200);

        const html = await response.text();
        expect(html).toContain('data-character-accent="gold-ship"');

        await page.goto('/umamusume');
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'gold-ship');
    });

    test('EVA-01 base suppresses the accent attribute', async ({ page }) => {
        seedAppearance('eva01', 'gold-ship');
        await savePreferences(page, 'gold-ship', 'eva01');

        // Suppression is the served document's, not a client-side removal after paint.
        const html = await (await page.request.get('/umamusume')).text();
        expect(html).toContain('data-theme="eva01"');
        expect(html).not.toContain('data-character-accent');

        await page.goto('/umamusume');
        await expect(page.locator('html')).not.toHaveAttribute('data-character-accent', /.+/);
    });

    test('leaving EVA-01 restores the retained accent', async ({ page }) => {
        seedAppearance('eva01', 'gold-ship');
        await savePreferences(page, 'gold-ship', 'eva01');
        await savePreferences(page, 'gold-ship', 'dark');

        const html = await (await page.request.get('/umamusume')).text();
        expect(html).toContain('data-theme="dark"');
        expect(html).toContain('data-character-accent="gold-ship"');

        await page.goto('/umamusume');
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'gold-ship');
    });

    test('each qualified accent applies its roles without leaking to protected roles', async ({ page }) => {
        for (const base of ['light', 'dark'] as const) {
          for (const accent of ACCENTS) {
            await savePreferences(page, accent, base);
            await page.goto('/umamusume');
            await expect(page.locator('html')).toHaveAttribute('data-character-accent', accent);

            const applied = await page.evaluate(() => {
                const style = getComputedStyle(document.documentElement);
                const read = (name: string): string => style.getPropertyValue(name).trim().toUpperCase();

                return {
                    accent: read('--color-brand-accent'),
                    ink: read('--color-brand-accent-ink'),
                    action: read('--color-primary-action'),
                    on: read('--color-on-primary-action'),
                    soft: read('--color-brand-accent-soft'),
                    ring: read('--color-ring'),
                };
            });

            const expected = (base === 'light' ? LIGHT : DARK)[accent];

            expect(hex(applied.accent), `${accent}: brand-accent`).toBe(expected.accent);
            expect(hex(applied.ink), `${accent}: brand-accent-ink`).toBe(expected.ink);
            expect(hex(applied.action), `${accent}: primary-action`).toBe(expected.action);
            expect(hex(applied.on), `${accent}: on-primary-action`).toBe(expected.on);

            // The leak surface: these two roles the registry must NOT touch.
            expect(hex(applied.soft), `${accent}: brand-accent-soft leaked`).toBe(base === 'light' ? PRESERVED_LIGHT.soft : '#1D1D62');
            expect(hex(applied.ring), `${accent}: ring leaked`).toBe(base === 'light' ? PRESERVED_LIGHT.ring : '#22C8FF');

            const ratio = await contrastRatio(page, expected.on, expected.action);
            expect(ratio, `${accent}: on-primary-action contrast`).toBeGreaterThanOrEqual(4.5);
          }
        }
    });

    test('keyboard operation reaches and operates the accent selector', async ({ page }) => {
        await page.goto('/preferences');

        const radio = page.locator('#settings_character_accent_special-week');
        await radio.focus();
        await expect(radio).toBeFocused();

        await page.keyboard.press('Space');
        await expect(radio).toBeChecked();
    });

    test('44px interaction target on the accent controls', async ({ page }) => {
        await page.goto('/preferences');

        // The tile is the target, not the 16px input inside it: the label is what a pointer hits.
        const tile = page.locator('label:has(> input#settings_character_accent_gold-ship)');
        await expect(tile).toBeVisible();

        const box = await tile.boundingBox();
        expect(box).not.toBeNull();
        expect(box!.height).toBeGreaterThanOrEqual(44);
    });

    test('forced-colours and reduced-motion do not break the accent', async ({ page }) => {
        await savePreferences(page, 'special-week', 'system');

        await page.emulateMedia({ forcedColors: 'active', reducedMotion: 'reduce' });
        await page.goto('/umamusume');

        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'special-week');

        // The registry still resolves under forced colours: the accent is a token, not an image or
        // a filter, so the attribute keeps selecting a value.
        const accent = await page.evaluate(() =>
            getComputedStyle(document.documentElement).getPropertyValue('--color-brand-accent').trim(),
        );
        expect(hex(accent)).toBe(LIGHT['special-week'].accent);

        await page.goto('/preferences');
        await page.locator(accentInput('gold-ship')).check();
        const primary = page.getByRole('button', { name: 'Save changes' });
        const secondary = page.getByRole('button', { name: 'Write a backup', exact: true });
        const primaryStyle = await primary.evaluate((element) => {
            const style = getComputedStyle(element);
            return { border: style.borderTopStyle, width: style.borderTopWidth, duration: style.transitionDuration };
        });
        expect(primaryStyle.border).toBe('double');
        expect(parseFloat(primaryStyle.width)).toBeGreaterThanOrEqual(3);
        expect(await secondary.evaluate((element) => getComputedStyle(element).borderTopStyle)).toBe('solid');
        expect(parseFloat(primaryStyle.duration)).toBeLessThanOrEqual(0.00001);
        expect(await page.locator('body').evaluate((body) => getComputedStyle(body).backgroundImage)).toBe('none');

    });

    test('Dawn has its own backdrop, suppresses the retained accent and restores it on return', async ({ page }) => {
        await savePreferences(page, 'rice-shower', 'dreamers-dawn');
        const html = await (await page.request.get('/umamusume')).text();
        expect(html).toContain('data-theme="dreamers-dawn"');
        expect(html).not.toContain('data-character-accent=');
        await page.goto('/umamusume');
        const background = await page.locator('body').evaluate((body) => getComputedStyle(body).backgroundImage);
        expect(background).toContain('backdrop-dreamers-dawn');
        expect(background).toContain('linear-gradient');
        await savePreferences(page, 'rice-shower', 'light');
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'rice-shower');
        await page.emulateMedia({ media: 'print' });
        expect(await page.locator('body').evaluate((body) => getComputedStyle(body).backgroundImage)).toBe('none');
    });

    test('a same-URL accent save uses the exact sparse JSON contract and current dispatch headers', async ({ page }) => {
        await page.goto('/preferences');
        const baseline = await page.evaluate(() => JSON.parse(document.querySelector('script[data-page="app"]')!.textContent!).props.app.preferencesRevision);
        await page.locator(accentInput('agnes-tachyon')).check();
        const request = page.waitForRequest((value) => value.method() === 'PUT' && new URL(value.url()).pathname === '/preferences');
        await page.getByRole('button', { name: 'Save changes' }).click();
        const sent = await request;
        expect(sent.postDataJSON()).toEqual({ settings: { character_accent: 'agnes-tachyon' } });
        expect(sent.headers()['content-type']).toContain('application/json');
        expect(sent.headers()['x-trainerdesk-preferences-baseline']).toBe(baseline);
        expect(sent.headers()['x-trainerdesk-preferences-request']).toMatch(/^[a-f0-9]{32}$/);
        await expect(page.getByText('All changes saved').first()).toBeVisible();
        await expect(page.getByRole('button', { name: 'Save changes' })).toBeDisabled();
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'agnes-tachyon');
    });

    test('Follow the system reacts to OS changes without a preference write', async ({ page }) => {
        await savePreferences(page, 'special-week', 'system');
        const writes: string[] = [];
        page.on('request', (request) => { if (request.method() === 'PUT') writes.push(request.url()); });
        await page.emulateMedia({ colorScheme: 'dark' });
        await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
        await page.emulateMedia({ colorScheme: 'light' });
        await expect(page.locator('html')).not.toHaveAttribute('data-theme');
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'special-week');
        expect(writes).toEqual([]);
    });

    test('a rejected raw accent keeps the draft and puts focus on the refusing control', async ({ page }) => {
        await savePreferences(page, 'gold-ship', 'light');
        await page.locator(accentInput('rice-shower')).check();
        await page.route('**/preferences', async (route) => {
            if (route.request().method() !== 'PUT') return route.continue();
            await route.continue({ postData: JSON.stringify({ settings: { character_accent: ' ' } }) });
        });
        await page.getByRole('button', { name: 'Save changes' }).click();
        // SCREEN_SPEC.md SCR-PREF, "Form error": focus moves to the first invalid control, and the
        // block below the cards is the answer only for a refusal that names no control. The accent's
        // first control is the radio group's own first option (`firstControlId`). The 503 case below
        // asserts the other half: a refusal naming no control focuses `#preferences-errors`.
        await expect(page.locator('#settings_character_accent_none')).toBeFocused();
        await expect(page.locator('#error-character-accent')).toBeVisible();
        await expect(page.locator(accentInput('rice-shower'))).toBeChecked();
        await expect(page.getByRole('button', { name: 'Save changes' })).toBeEnabled();
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'gold-ship');
        const html = await (await page.request.get('/umamusume')).text();
        expect(html).toContain('data-character-accent="gold-ship"');
    });

    test('a stale form cannot overwrite another tab and retains its unsaved selection', async ({ page, context }) => {
        await page.goto('/preferences');
        const second = await context.newPage();
        try {
            await second.goto('/preferences');
            await page.locator(accentInput('gold-ship')).check();
            await page.getByRole('button', { name: 'Save changes' }).click();
            await expect(page.getByText('All changes saved').first()).toBeVisible();
            await second.locator(accentInput('rice-shower')).check();
            await second.getByRole('button', { name: 'Save changes' }).click();
            await expect(second.locator('#preferences-errors')).toContainText('have changed');
            await expect(second.locator(accentInput('rice-shower'))).toBeChecked();
            await expect(second.getByRole('button', { name: 'Save changes' })).toBeEnabled();
            const html = await (await page.request.get('/umamusume')).text();
            expect(html).toContain('data-character-accent="gold-ship"');
        } finally { await second.close(); }
    });


    test('an unavailable save leaves the draft dirty and never claims confirmation', async ({ page }) => {
        await savePreferences(page, 'gold-ship', 'light');
        await page.locator(accentInput('rice-shower')).check();
        await page.route('**/preferences', async (route) => {
            if (route.request().method() !== 'PUT') return route.continue();
            await route.fulfill({ status: 503, contentType: 'text/plain', body: 'Temporarily unavailable' });
        });
        await page.getByRole('button', { name: 'Save changes' }).click();
        await expect(page.locator('#preferences-errors')).toContainText('did not confirm');
        await expect(page.locator('#preferences-errors')).toBeFocused();
        await expect(page.locator(accentInput('rice-shower'))).toBeChecked();
        await expect(page.getByRole('button', { name: 'Save changes' })).toBeEnabled();
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'gold-ship');
    });

});
