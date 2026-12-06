import { defineConfig, devices } from '@playwright/test';
import { lstatSync, realpathSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';

const scratchDir = process.env.REFUSAL_PROOF_DIR;
const scratchRoot = resolve(import.meta.dirname, '../../../.scratch-uma');
if (!scratchDir || dirname(scratchDir) !== scratchRoot || !lstatSync(scratchDir).isDirectory() || realpathSync(scratchDir) !== scratchDir) {
    throw new Error('Run the refusal proof through run-refusal-proof.mjs with private scratch.');
}

const port = Number(process.env.REFUSAL_PROOF_PORT ?? 8199);
if (!Number.isInteger(port) || port < 1024 || port > 65535 || port === 8000 || port === 8001) {
    throw new Error('The refusal proof requires a private port.');
}
const baseURL = `http://127.0.0.1:${port}`;

export default defineConfig({
    testDir: import.meta.dirname,
    testMatch: 'refusal-proof.spec.ts',
    fullyParallel: false,
    workers: 1,
    retries: 0,
    reporter: [['list'], ['json', { outputFile: join(scratchDir, 'refusal-proof-report.json') }]],
    timeout: 60_000,
    expect: { timeout: 5_000 },
    use: { baseURL, trace: 'off' },
    projects: [{ name: 'chromium', use: { ...devices['Desktop Chrome'] } }],
    globalSetup: './refusal-setup.ts',
    outputDir: join(scratchDir, 'artifacts'),
});
