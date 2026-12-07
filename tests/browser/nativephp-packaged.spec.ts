import {
    expect, pathPresent, processTree, requirePackagedListener, samePath, snapshot,
    terminateVerifiedProcesses, test, verifyPath, type ProcessRow,
} from './support/nativephp-test';
import { _electron, type ElectronApplication, type Page } from 'playwright';
import { createHash, randomBytes } from 'node:crypto';
import { mkdirSync, readFileSync, statSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { DatabaseSync } from 'node:sqlite';

async function closeWithinDeadline(app: ElectronApplication): Promise<void> {
    let timer: ReturnType<typeof setTimeout> | undefined;
    try {
        await Promise.race([
            app.close(),
            new Promise<never>((_, reject) => {
                timer = setTimeout(() => reject(new Error('Graceful packaged shutdown timed out')), 25_000);
            }),
        ]);
    } finally {
        clearTimeout(timer);
    }
}

test.afterEach(async ({}, testInfo) => {
    const summary = testInfo.outputPath('e1-summary.json');
    mkdirSync(dirname(summary), { recursive: true });
    writeFileSync(summary, JSON.stringify({
        status: testInfo.status,
        criteria: testInfo.annotations.filter(({ type }) => type === 'E1').map(({ description }) => description),
    }) + '\n');
});

test('starts the installed app, authenticates requests and persists a synthetic preference across restart', async ({ packagedRuntime }, testInfo) => {
    const { exe, php, userDataCandidates, env } = packagedRuntime;
    const theme = 'dreamers-dawn';
    let runtimeDatabase: string | undefined;

    const run = async (check: (page: Page, origin: string, probe: () => void, secret: string) => Promise<void>): Promise<void> => {
        const secret = randomBytes(32).toString('hex');
        const before = snapshot();
        if (before.listeners.some(({ LocalPort }) =>
            (LocalPort >= 4000 && LocalPort <= 5000) || (LocalPort >= 8100 && LocalPort <= 9000))) {
            throw new Error('NativePHP listener ranges are already occupied');
        }
        let app: ElectronApplication | undefined;
        let appProcess: ReturnType<ElectronApplication['process']> | undefined;
        let root: ProcessRow | undefined;
        const owned = new Map<number, ProcessRow>();
        const recordOwned = (processes: ProcessRow[]) => {
            if (root) {
                processTree(processes, root).forEach((item) => owned.set(item.ProcessId, item));
            }
        };
        const newInstalledProcesses = (processes: ProcessRow[]) => processes.filter((item) =>
            item.ExecutablePath && [exe, php].some((path) => samePath(item.ExecutablePath!, path))
            && !before.processes.some((old) => old.ProcessId === item.ProcessId && old.CreationDate === item.CreationDate));
        try {
            app = await _electron.launch({
                executablePath: exe,
                cwd: dirname(exe),
                env: { ...env, NODE_ENV: 'production', NATIVEPHP_SECRET: secret },
                chromiumSandbox: true,
                timeout: 60_000,
            });
            appProcess = app.process();
            const activeApp = app;
            const details = await activeApp.evaluate(({ app: electronApp }) => ({
                pid: process.pid,
                packaged: electronApp.isPackaged,
                version: electronApp.getVersion(),
                profile: electronApp.getPath('userData'),
                executable: electronApp.getPath('exe'),
            }));
            const initial = snapshot();
            const launcher = initial.processes.find(({ ProcessId }) => ProcessId === appProcess?.pid);
            const main = launcher && processTree(initial.processes, launcher).find(({ ProcessId }) => ProcessId === details.pid);
            if (!main?.ExecutablePath || !samePath(main.ExecutablePath, exe)
                || before.processes.some((item) => item.ProcessId === main.ProcessId && item.CreationDate === main.CreationDate)) {
                throw new Error('Unexpected packaged process identity');
            }
            root = main;
            recordOwned(initial.processes);
            if (!details.packaged || details.version !== '3.0.0'
                || !userDataCandidates.some((path) => samePath(details.profile, path))
                || !samePath(details.executable, exe)) {
                throw new Error('Electron reported an unexpected package, executable, version or profile');
            }
            const database = join(details.profile, 'database', 'database.sqlite');
            if (runtimeDatabase && !samePath(database, runtimeDatabase)) {
                throw new Error('Restart selected a different SQLite target');
            }
            runtimeDatabase = database;

            // The splash page is a separate BrowserWindow. Only the application's live window counts.
            const appUrl = /^http:\/\/127\.0\.0\.1:(?:8\d{3}|9000)(?:\/|$)/;
            await expect.poll(() => activeApp.windows().some((page) => appUrl.test(page.url())), { timeout: 65_000 })
                .toBe(true);
            const pages = activeApp.windows().filter((page) => appUrl.test(page.url()));
            expect(pages).toHaveLength(1);
            const page = pages[0];
            const origin = new URL(page.url()).origin;
            const probe = (): void => {
                const live = snapshot();
                recordOwned(live.processes);
                requirePackagedListener(live, main, php, Number(new URL(origin).port));
                verifyPath(database);
                const info = statSync(database);
                if (!info.isFile() || info.nlink !== 1 || info.size === 0) {
                    throw new Error('Packaged application did not create its private SQLite database');
                }
            };
            probe();
            await expect(page.getByRole('heading', { level: 1 })).toBeVisible();
            expect(await activeApp.evaluate(({ BrowserWindow }, origin) =>
                BrowserWindow.getAllWindows().some((window: { isVisible(): boolean; webContents: { getURL(): string } }) =>
                    window.isVisible() && window.webContents.getURL().startsWith(origin + '/')), origin)).toBe(true);
            testInfo.annotations.push({ type: 'E1', description: 'Packaged window and PHP listener identified' });

            await check(page, origin, probe, secret);
        } finally {
            try {
                try {
                    recordOwned(snapshot().processes);
                } finally {
                    if (app) {
                        await closeWithinDeadline(app);
                    }
                }
            } finally {
                const remaining = snapshot();
                const stray = newInstalledProcesses(remaining.processes);
                if (stray.length) {
                    terminateVerifiedProcesses(stray);
                    await expect.poll(() => newInstalledProcesses(snapshot().processes).length, { timeout: 15_000 }).toBe(0);
                    throw new Error('Attributable processes required forced cleanup after packaged shutdown');
                }
                const stillOwned = remaining.processes.some((item) =>
                    owned.get(item.ProcessId)?.CreationDate === item.CreationDate);
                expect(stillOwned, 'All attributable Electron and embedded PHP processes exited').toBe(false);
                expect(remaining.listeners.some((item) => owned.has(item.OwningProcess)), 'No packaged listener is left behind')
                    .toBe(false);
                if (appProcess) {
                    expect(appProcess.exitCode, 'Electron exited normally').toBe(0);
                }
            }
        }
    };

    async function preferences(page: Page, origin: string) {
        const response = await page.goto(`${origin}/preferences`, { waitUntil: 'load' });
        expect(response?.status()).toBe(200);
        expect(page.url()).toBe(`${origin}/preferences`);
        await expect(page.getByRole('heading', { name: 'Preferences', level: 1 })).toBeVisible();
        return page.locator(`#field-theme_${theme}`);
    }

    expect(userDataCandidates.some(pathPresent), 'Each run starts without any installed application data').toBe(false);
    await run(async (page, origin, probe, secret) => {
        for (const { headers, status } of [
            { headers: {}, status: 403 },
            { headers: { 'X-NativePHP-Secret': 'wrong-secret' }, status: 403 },
            { headers: { 'X-NativePHP-Secret': secret }, status: 200 },
            { headers: { Cookie: `_php_native=${secret}` }, status: 200 },
        ]) {
            probe();
            const response = await fetch(origin, {
                headers: headers as HeadersInit,
                redirect: 'error',
                signal: AbortSignal.timeout(5_000),
            });
            expect(response.status).toBe(status);
            await response.body?.cancel();
        }
        testInfo.annotations.push({ type: 'E1', description: 'HTTP secret matrix returned 403, 403, 200, 200' });

        const appPublic = join(dirname(exe), 'resources', 'build', 'app', 'public');
        const manifest = JSON.parse(readFileSync(join(appPublic, 'build', 'manifest.json'), 'utf8'));
        const files = [manifest['resources/js/spa.ts']?.file, manifest['resources/css/app.css']?.file];
        for (const name of files) {
            if (typeof name !== 'string' || !/^assets\/[\w.-]+\.(?:js|css)$/.test(name)) {
                throw new Error('Installed Vite manifest lacks a production entry');
            }
            probe();
            const local = join(appPublic, 'build', name);
            verifyPath(local);
            const response = await fetch(`${origin}/build/${name}`, { redirect: 'error', signal: AbortSignal.timeout(5_000) });
            expect(response.status).toBe(200);
            const hash = (bytes: Buffer) => createHash('sha256').update(bytes).digest('hex');
            expect(hash(Buffer.from(await response.arrayBuffer()))).toBe(hash(readFileSync(local)));
        }
        const loaded = await page.evaluate(() => ({
            scripts: Array.from(document.scripts, (script) => script.src),
            styles: Array.from(document.styleSheets, (sheet) => sheet.href),
        }));
        expect(loaded.scripts).toContain(`${origin}/build/${files[0]}`);
        expect(loaded.styles).toContain(`${origin}/build/${files[1]}`);
        testInfo.annotations.push({ type: 'E1', description: 'Receipted production scripts and stylesheet rendered' });

        const radio = await preferences(page, origin);
        await expect(radio).not.toBeChecked();
        await radio.check();
        probe();
        const saved = page.waitForResponse((response) =>
            response.url() === `${origin}/preferences` && response.request().method() === 'PUT');
        await page.getByRole('button', { name: 'Save changes' }).click();
        const save = await saved;
        expect(save.ok() || save.status() === 303).toBe(true);
        await expect(page.getByText('All changes saved').first()).toBeVisible();
        await expect(await preferences(page, origin)).toBeChecked();
        testInfo.annotations.push({ type: 'E1', description: 'Synthetic preference created and read through the installed window' });
    });

    const database = runtimeDatabase;
    if (!database) {
        throw new Error('Packaged startup did not identify the private SQLite file');
    }
    verifyPath(database);
    if (!statSync(database).isFile() || statSync(database).nlink !== 1) {
        throw new Error('Expected an ordinary disposable SQLite file after shutdown');
    }
    // The profile was empty at launch. Check the row on disk, independently of browser state.
    for (const suffix of ['-shm', '-wal', '-journal']) {
        const sidecar = database + suffix;
        if (pathPresent(sidecar)) {
            verifyPath(sidecar);
            if (!statSync(sidecar).isFile() || statSync(sidecar).nlink !== 1) {
                throw new Error('Unexpected disposable SQLite sidecar identity');
            }
        }
    }
    const persisted = new DatabaseSync(database, { readOnly: true });
    try {
        expect(persisted.prepare("SELECT value FROM preferences WHERE key = 'theme'").get()?.value).toBe(theme);
    } finally {
        persisted.close();
    }
    testInfo.annotations.push({ type: 'E1', description: 'Synthetic preference read from SQLite after shutdown' });
    await run(async (page, origin, probe, secret) => {
        probe();
        const response = await fetch(origin, {
            headers: { 'X-NativePHP-Secret': secret },
            redirect: 'error',
            signal: AbortSignal.timeout(5_000),
        });
        expect(response.status, 'Restart uses the new launch secret').toBe(200);
        await response.body?.cancel();
        await expect(await preferences(page, origin)).toBeChecked();
        await expect(page.locator('html')).toHaveAttribute('data-theme', theme);
    });
    testInfo.annotations.push({ type: 'E1', description: 'Fresh process rendered the persisted preference and exited cleanly' });
});
