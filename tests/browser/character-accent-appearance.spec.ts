import { test, expect, type Page } from '@playwright/test';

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

type AccentId = 'special-week' | 'rice-shower' | 'gold-ship';

const ACCENTS: readonly AccentId[] = ['special-week', 'rice-shower', 'gold-ship'];

/*
 * The accepted light-ramp registry (app.css P4; frozen harness acceptance.json). Duplicated here on
 * purpose: a spec that read the expected value out of the same stylesheet it is measuring would
 * stay green for a registry that had been emptied.
 */
const LIGHT: Record<AccentId, { accent: string; ink: string; on: string }> = {
    'special-week': { accent: '#9C287E', ink: '#8C2471', on: '#FFFFFF' },
    'rice-shower': { accent: '#384A86', ink: '#384A86', on: '#FFFFFF' },
    'gold-ship': { accent: '#AB2340', ink: '#9A203A', on: '#FFFFFF' },
};

/** Roles the registry must leave at the theme value: they are the leak surface. */
const PRESERVED_LIGHT = { soft: '#DCEBFC', ring: '#2455C9' };

/**
 * The option ids `Edit.vue` assigns. The card label also carries the hint, so the input's
 * accessible name is "Gold Ship Crimson accent…" — `getByLabel` would need a substring match and
 * would then also match the hint text of a neighbour. The id is the stable handle.
 */
const accentInput = (accent: AccentId | null): string =>
    `#settings_character_accent_${accent ?? 'none'}`;

const themeInput = (theme: 'system' | 'light' | 'dark' | 'eva01'): string => `#field-theme_${theme}`;

/** `getComputedStyle` returns the literal token, so `#FFFFFF` can come back as `#FFF`. */
const hex = (value: string): string => {
    const digits = value.trim().toUpperCase().replace('#', '');

    return `#${digits.length === 3 ? digits.split('').map((c) => c + c).join('') : digits}`;
};

async function savePreferences(
    page: Page,
    accent: AccentId | null,
    theme: 'system' | 'light' | 'dark' | 'eva01',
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
        await savePreferences(page, 'gold-ship', 'eva01');

        // Suppression is the served document's, not a client-side removal after paint.
        const html = await (await page.request.get('/umamusume')).text();
        expect(html).toContain('data-theme="eva01"');
        expect(html).not.toContain('data-character-accent');

        await page.goto('/umamusume');
        await expect(page.locator('html')).not.toHaveAttribute('data-character-accent', /.+/);
    });

    test('leaving EVA-01 restores the retained accent', async ({ page }) => {
        await savePreferences(page, 'gold-ship', 'eva01');
        await savePreferences(page, 'gold-ship', 'dark');

        const html = await (await page.request.get('/umamusume')).text();
        expect(html).toContain('data-theme="dark"');
        expect(html).toContain('data-character-accent="gold-ship"');

        await page.goto('/umamusume');
        await expect(page.locator('html')).toHaveAttribute('data-character-accent', 'gold-ship');
    });

    test('each qualified accent applies its roles without leaking to protected roles', async ({ page }) => {
        for (const accent of ACCENTS) {
            await savePreferences(page, accent, 'system');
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

            const expected = LIGHT[accent];

            expect(hex(applied.accent), `${accent}: brand-accent`).toBe(expected.accent);
            expect(hex(applied.ink), `${accent}: brand-accent-ink`).toBe(expected.ink);
            expect(hex(applied.action), `${accent}: primary-action`).toBe(expected.accent);
            expect(hex(applied.on), `${accent}: on-primary-action`).toBe(expected.on);

            // The leak surface: these two roles the registry must NOT touch.
            expect(hex(applied.soft), `${accent}: brand-accent-soft leaked`).toBe(PRESERVED_LIGHT.soft);
            expect(hex(applied.ring), `${accent}: ring leaked`).toBe(PRESERVED_LIGHT.ring);

            const ratio = await contrastRatio(page, expected.on, expected.accent);
            expect(ratio, `${accent}: on-primary-action contrast`).toBeGreaterThanOrEqual(4.5);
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
    });
});
