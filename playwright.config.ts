import { defineConfig, devices } from '@playwright/test';
import { assignBrowserTarget, reserveBrowserOutput } from './tests/browser/global-setup';
import { assertHarnessBaseUrl } from './tests/browser/support/server-identity';

// Rendered-copy evidence for the ported Vue screens (ADR-0020 §1): once a screen renders
// client-side, the server response no longer carries its markup, so the copy and
// accessibility the repo asserts on are checked in a real browser here. Runs against a scratch
// database the harness builds (`tests/browser/global-setup.ts`, KI-69) through a harness-owned
// PHP server that also answers an identity probe; run with `npm run test:browser`.
//
// Fixed default port; a second invocation on the same port refuses at setup rather than
// sharing a server — that is the intended serial contract (workers: 1, retries: 0).
// `PLAYWRIGHT_PORT` still wins when a session names its own.
const port = Number(process.env.PLAYWRIGHT_PORT ?? 8123);
const baseURL = process.env.PLAYWRIGHT_BASE_URL ?? `http://127.0.0.1:${port}`;

if (!Number.isInteger(port) || port < 1024 || port > 65535 || port === 8000 || port === 8001) {
    throw new Error('browser identity: a private browser port is required.');
}
assertHarnessBaseUrl(baseURL, port);
assignBrowserTarget();

export default defineConfig({
    outputDir: reserveBrowserOutput(),
    testDir: './tests/browser',
    // The packaged-app spec needs NATIVEPHP_EXE_PATH and a built Windows binary; the dedicated
    // config `playwright.nativephp.config.ts` runs it in the acceptance workflow. Keep it out of
    // the default sweep so `npm run test:browser` measures the app, not the packaging harness.
    testIgnore: ['**/nativephp-packaged.spec.ts', '**/harness/refusal-proof.spec.ts'],
    // The suite owns its data: five cases assert empty-state surfaces and the rest read the seeded
    // reference data, so the database is built from nothing before the first test (KI-69).
    globalSetup: './tests/browser/global-setup.ts',
    globalTeardown: './tests/browser/global-teardown.ts',
    // The mandatory identity preflight is an `auto: true` fixture in
    // `tests/browser/support/base-test.ts`. Playwright 1.63 has no `setupFiles` option (verified
    // against the installed `@playwright/test` types), so a file exporting a `beforeEach` protects
    // only the specs that import it; the fixture is requested for every test in a file that imports
    // that `test`, and `mandatory-preflight-coverage.spec.ts` fails the run if a spec bypasses it.
    // Serial: the dev server compiles modules on first request, so parallel workers
    // contend on a cold cache and hydrate slowly. One worker keeps the runs honest.
    fullyParallel: false,
    workers: 1,
    forbidOnly: !!process.env.CI,
    retries: 0,
    reporter: 'list',
    // Raised to 180s on measurement: a document on a quiet host costs 5-6s in Laravel's hot-file path
    // (`/preferences` 6.34s with `public/hot`, 0.56s on the built manifest, 0.21s for a 404), and this
    // worktree is not usually quiet. `php -S` is single-process, so a document queued behind another
    // session's page (or behind `php artisan test`, which is CPU-bound here) costs what that request
    // costs — 11-16s each, observed at `:8141` while a suite ran elsewhere on the box. A test that
    // creates a run and then reads four documents is therefore four requests deep before its first
    // assertion, and 60s stopped the run at `page.goto` rather than at a wrong value. The assertions
    // keep their own 15s, so a real defect still fails fast; only the host's queue gets the longer
    // budget.
    timeout: 180_000,
    expect: { timeout: 15_000 },
    use: {
        baseURL,
        trace: 'off',
    },
    projects: [{ name: 'chromium', use: { ...devices['Desktop Chrome'] } }],
});
