import { execFileSync, spawn } from 'node:child_process';
import { createHash, randomUUID } from 'node:crypto';
import { lstatSync, mkdirSync, mkdtempSync, readFileSync, readdirSync, realpathSync, rmSync, statSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, isAbsolute, join, relative, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

/**
 * The browser suite's data contract (KI-69).
 *
 * Five cases assert empty-state surfaces — `runs.spec.ts:41` and `career-legacy-deck-steps.spec.ts:268`
 * expect `No runs yet`, and three dashboard cases expect the no-active-career state — while other cases
 * need the seeded reference data the wizard's roster reads. Both halves point at one thing: the suite owns
 * a scratch database that it builds from nothing. Until now nothing did that. `playwright.config.ts` had
 * the server take its database from `.env`, which is the shared dev file, so `npm run test:browser`
 * followed the config and read whatever rows other sessions and earlier specs had left behind — the class
 * KI-69 records, and the reason a green suite proved nothing about the empty-state surfaces.
 *
 * Deleting a file is not weakening an assertion: the tests still require an empty runs table, and now
 * that requirement is established rather than assumed. Nothing here writes to `database/database.sqlite`;
 * the dev file is a different path and is never named.
 *
 * The path is absolute and reaches the server as `DB_DATABASE`. That holds while `bootstrap/cache/config.php`
 * is absent, which is the state on this tree; a cached config would win over the environment and silently
 * point the suite back at the dev file.
 *
 * Guardrail additions (2026-10-08 incident): the harness must prove the application will open the scratch
 * database, not the canonical one. This setup runs the `uma:db-guard` command with the same environment the
 * server receives and asserts the identity is safe and the expected database matches the scratch file.
 */
const repoRoot = join(dirname(fileURLToPath(import.meta.url)), '..', '..');

/**
 * One path per invocation (KI-80). With a fixed path, a second session's `globalSetup` deletes the data
 * the first one has just seeded and its server still holds open, so neither run's numbers are real.
 * `PLAYWRIGHT_SCRATCH_DB` names the path when set; the default carries the pid and the load-time
 * millisecond, because a recycled pid alone could match a peer's stale file.
 *
 * The path targets `.scratch-uma/sqlite/` (git-ignored scratch workspace) rather than `database/`,
 * keeping the project's `database/` directory clean for the canonical application database and migrations.
 * See AGENTS.md §6 ".scratch-uma/ = investigation scratch space" and `.scratch-uma/sqlite/INDEX.md`.
 */
export function scratchDatabasePath(env: NodeJS.ProcessEnv = process.env): string {
    const named = env.PLAYWRIGHT_SCRATCH_DB;

    if (named !== undefined && named !== '') {
        return isAbsolute(named) ? named : resolve(repoRoot, named);
    }

    return join(repoRoot, '.scratch-uma', 'sqlite', `browser-scratch-${process.pid}-${Date.now()}.sqlite`);
}

/** Removes exactly this path and its write-ahead siblings. Never a glob: a pattern reaches a peer's file. */
export function removeScratchDatabase(path: string): void {
    // The write-ahead siblings go with the main file. WAL is on for this connection, so a leftover
    // -wal beside a deleted database reads as `file is not a database` rather than as an empty schema.
    // `maxRetries` because Windows answers EPERM for a file a dying process still holds a handle to, and
    // a gate that aborts on that reads as a broken harness rather than as a slow one.
    for (const suffix of ['', '-wal', '-shm']) {
        rmSync(`${path}${suffix}`, { force: true, maxRetries: 10, retryDelay: 500 });
    }
}

export function reserveBrowserOutput(): string {
    if (process.argv.some((argument) => argument === '--output' || argument.startsWith('--output='))) {
        throw new Error('browser identity: the runner output directory is managed by the harness.');
    }
    const root = resolve(repoRoot, '.scratch-uma');
    if (process.env.TEST_WORKER_INDEX === undefined) {
        mkdirSync(root, { recursive: true });
        if (!lstatSync(root).isDirectory() || realpathSync(root) !== root) {
            throw new Error('browser identity: scratch root must not be redirected.');
        }
        process.env.PLAYWRIGHT_OUTPUT_RESERVATION = mkdtempSync(join(root, 'browser-output-'));
    }
    const reservation = process.env.PLAYWRIGHT_OUTPUT_RESERVATION;
    if (!reservation || dirname(reservation) !== root || !/^browser-output-[a-z0-9]+$/i.test(reservation.slice(root.length + 1))
        || !lstatSync(reservation, { throwIfNoEntry: false })?.isDirectory() || realpathSync(reservation) !== reservation) {
        throw new Error('browser identity: missing invocation output reservation.');
    }
    return join(reservation, 'results');
}

export function assignBrowserTarget(): void {
    const requested = process.env.PLAYWRIGHT_SCRATCH_DB ?? scratchDatabasePath({});
    if (!isAbsolute(requested) || requested.split(/[\\/]/).some((part) => part === '..' || part === '.')) {
        throw new Error('browser identity: expected an absolute scratch path without traversal.');
    }
    process.env.PLAYWRIGHT_SCRATCH_DB = resolve(requested);
    if (process.env.TEST_WORKER_INDEX === undefined) {
        delete process.env.PLAYWRIGHT_HARNESS_IDENTITY;
    }
}

export function validateBrowserDatabase(path: string): string {
    const scratch = resolve(repoRoot, '.scratch-uma');
    const target = resolve(path);
    if (!isAbsolute(path) || path.split(/[\\/]/).some((part) => part === '..' || part === '.')
        || !target.startsWith(scratch + (process.platform === 'win32' ? '\\' : '/'))
        || !/^[a-z0-9_-]+\.sqlite$/i.test(target.slice(dirname(target).length + 1))
        || /(?:^|[\\/])(?:con|prn|aux|nul|com[0-9]|lpt[0-9])(?:\.|[\\/]|$)/i.test(target)) {
        throw new Error('browser identity: expected an absolute SQLite target under the checkout scratch directory.');
    }
    // Create one directory at a time. Do not follow junctions or accept path aliases.
    const parent = dirname(target);
    for (const part of parent.slice(resolve(repoRoot).length + 1).split(/[\\/]/)) {
        if (!/^[a-z0-9_-]+(?:\.[a-z0-9_-]+)*$/i.test(part) && part !== '.scratch-uma') {
            throw new Error('browser identity: invalid scratch directory component.');
        }
    }
    return target;
}

function claimBrowserDatabase(path: string): string {
    const target = validateBrowserDatabase(path);
    const createDirectory = (dir: string): void => {
        if (dir === resolve(repoRoot)) {
            return;
        }
        createDirectory(dirname(dir));
        try {
            mkdirSync(dir);
        } catch (error) {
            if ((error as NodeJS.ErrnoException).code !== 'EEXIST') {
                throw error;
            }
        }
        if (!lstatSync(dir).isDirectory() || realpathSync(dir) !== dir) {
            throw new Error('browser identity: scratch directory is not a real directory in this checkout.');
        }
    };
    createDirectory(dirname(target));
    // An exclusive directory belongs to exactly one invocation. Never reuse or unlink an old claim.
    const claim = `${target}.owner`;
    mkdirSync(claim);
    for (const suffix of ['-wal', '-shm', '-journal']) {
        if (lstatSync(`${target}${suffix}`, { throwIfNoEntry: false }) !== undefined) {
            throw new Error('browser identity: SQLite sidecar already exists. Choose a fresh target.');
        }
    }
    writeFileSync(target, '', { flag: 'wx' });
    return claim;
}

/** Workers inherit the assigned target; never consult a checkout-wide scratch pointer. */
export function resolvedScratchDatabase(env: NodeJS.ProcessEnv = process.env): string {
    const named = env.PLAYWRIGHT_SCRATCH_DB;

    if (named !== undefined && named !== '') {
        return isAbsolute(named) ? named : resolve(repoRoot, named);
    }

    throw new Error('browser identity: no invocation scratch database was assigned.');
}

/**
 * The build directory this run measures, and where its snapshot id is recorded.
 *
 * `PLAYWRIGHT_BUILD_DIR` and `PLAYWRIGHT_ARTIFACT_DIR` exist so the build-snapshot regression case
 * can point at a temp fixture instead of the real `public/build`; an ordinary run leaves them unset
 * and gets the checked-out bundle plus the OS temp directory.
 */
function buildDirectory(env: NodeJS.ProcessEnv): string {
    const named = env.PLAYWRIGHT_BUILD_DIR;

    return named !== undefined && named !== '' ? (isAbsolute(named) ? named : resolve(repoRoot, named)) : resolve(repoRoot, 'public/build');
}

function buildSnapshotPath(env: NodeJS.ProcessEnv): string {
    const named = env.PLAYWRIGHT_ARTIFACT_DIR;
    const dir = named !== undefined && named !== '' ? (isAbsolute(named) ? named : resolve(repoRoot, named)) : tmpdir();
    const runId = env.PLAYWRIGHT_RUN_ID ?? 'run';

    return join(dir, `trainer-desk-build-snapshot-${runId}.json`);
}

/**
 * Name the exact bytes `public/build` holds at setup time, and publish that id.
 *
 * A concurrent `npm run build` can replace the assets between setup and the last spec, so a green
 * report could describe a bundle nobody tested (KI-101). Global setup calls this once and teardown
 * calls `assertBuildSnapshot()` once; a swap in between fails the run instead of passing quietly.
 * The id is a hash of the manifest plus every asset it names, so an edit to any shipped file changes
 * it, and only 12 hex characters are kept because the value is an identity, not a signature.
 */
export function captureBuildSnapshot(env: NodeJS.ProcessEnv = process.env): { id: string } {
    const buildDir = buildDirectory(env);
    const manifestPath = join(buildDir, 'manifest.json');
    const hash = createHash('sha256').update(readFileSync(manifestPath));

    let manifest: Record<string, { file?: string }>;

    try {
        manifest = JSON.parse(readFileSync(manifestPath, 'utf8')) as Record<string, { file?: string }>;
    } catch {
        throw new Error(`assertBuildSnapshot: ${manifestPath} is not readable JSON.`);
    }

    // Asset order must not depend on JSON key order: sort the files so two runs of the same bundle
    // agree on the id regardless of how Vite happened to emit the manifest.
    const files = Object.values(manifest)
        .map((entry) => entry.file)
        .filter((file): file is string => typeof file === 'string' && file !== '')
        .sort();

    for (const file of files) {
        hash.update(file).update(readFileSync(join(buildDir, file)));
    }

    const id = hash.digest('hex').slice(0, 12);

    mkdirSync(dirname(buildSnapshotPath(env)), { recursive: true });
    writeFileSync(buildSnapshotPath(env), JSON.stringify({ id }), 'utf8');
    env.PLAYWRIGHT_BUILD_ID = id;

    return { id };
}

/**
 * Re-read the build and fail if the bytes changed during this run.
 *
 * A missing snapshot is not a failure: the setup step may not have run (a unit test importing this
 * module, or a spec run through another config), and a teardown that aborted on that would report a
 * harness fault for a condition no bundle caused.
 */
export function assertBuildSnapshot(env: NodeJS.ProcessEnv = process.env): void {
    const recorded = env.PLAYWRIGHT_BUILD_ID;

    if (recorded === undefined || recorded === '') {
        return;
    }

    const buildDir = buildDirectory(env);
    const hash = createHash('sha256').update(readFileSync(join(buildDir, 'manifest.json')));
    const manifest = JSON.parse(readFileSync(join(buildDir, 'manifest.json'), 'utf8')) as Record<string, { file?: string }>;
    const files = Object.values(manifest)
        .map((entry) => entry.file)
        .filter((file): file is string => typeof file === 'string' && file !== '')
        .sort();

    for (const file of files) {
        hash.update(file).update(readFileSync(join(buildDir, file)));
    }

    const actual = hash.digest('hex').slice(0, 12);

    if (actual !== recorded) {
        throw new Error(
            `assertBuildSnapshot: build snapshot changed during this Playwright run `
            + `(setup ${recorded}, now ${actual}). Re-run the suite against one bundle.`,
        );
    }
}

/**
 * The browser role runs with Inertia DevTools switched off (R3-32).
 *
 * `DevToolsServiceProvider::register()` flushes and then prunes its entry cache inside the handled
 * request, walking `storage/inertia-devtools` and unlinking expired entries synchronously. Past roughly
 * 28k files that loop outlives `max_execution_time`, `/up` never answers clean, and a browser run aborts
 * with zero tests — which does not fail loudly, it silently stops being evidence.
 *
 * The flag lives here rather than in `playwright.config.ts` so the assertion below and the server the
 * harness starts cannot drift apart: both read this one constant. `DevTools::enabled()` falls back to
 * `environment('local')` when the config value is null, and the harness server boots as local, so an
 * unset flag means recording is on.
 */
export const DEVTOOLS_ENV = { INERTIA_DEVTOOLS_ENABLED: 'false' } as const;

/**
 * The newest mtime under a source tree, for the staleness refusal in `globalSetup()` (KI-101).
 * Walks the tree once; directory mtimes are not read (a directory's own mtime moves on rename
 * operations that leave file content unchanged, which would refuse an honest bundle).
 */
 // Freshness tolerance for filesystem mtime resolution (KI-101 gate). A source
 // file edited in the same millisecond as the build, or a clock step between the
 // build process and this setup process, can place the newest source mtime a
 // fraction of a second ahead of a manifest that is genuinely fresh. Allow the
 // source to lead the manifest by up to 2s before refusing; a bundle that is
 // genuinely stale (source older than its own build output) still trips the gate.
 // ponytail: 2s absorbs ms-resolution noise on this host; raise only if a slower
 // filesystem shows systematic false positives — never to skip a real rebuild.
 const FRESHNESS_TOLERANCE_MS = 2_000;

function newestSourceMtime(root: string): number {
    let newest = -1;

    const walk = (dir: string): void => {
        for (const entry of readdirSync(dir, { withFileTypes: true })) {
            const full = join(dir, entry.name);

            // `._DS_Store`-class noise and Vite's own caches never ship; reading them would make
            // the check refuse on files no bundle carries.
            if (entry.isDirectory()) {
                if (entry.name === 'node_modules' || entry.name === '.vite') {
                    continue;
                }

                walk(full);

                continue;
            }

            newest = Math.max(newest, statSync(full).mtimeMs);
        }
    };

    walk(root);

    return newest;
}

export default async function globalSetup(): Promise<() => Promise<void>> {
    // KI-101 (2026-10-16 half, S-RS-COMPLETE-1 slice B.1): refuse to run against a stale bundle.
    // The harness serves whatever `public/build` holds; a Vue change that lands after the last
    // `npm run build` is invisible to every spec, which then report the old bundle's behaviour as
    // green (measured 2026-11-10: a mutated pager line passed its own spec against a pre-mutation
    // bundle). The refusal costs only the session that needed the rebuild — an in-harness rebuild
    // would serialise every concurrent session behind one Vite build, which is the KI-70 hazard.
    // `PLAYWRIGHT_FRESH_BUILD=1` skips the check for a session that just rebuilt and knows it.
    if (process.env.PLAYWRIGHT_FRESH_BUILD !== '1') {
        const manifestPath = resolve(repoRoot, 'public/build/manifest.json');

        let manifestTime = -1;

        try {
            manifestTime = statSync(manifestPath).mtimeMs;
        } catch {
            throw new Error(
                'public/build is absent; run npm run build before the browser suite'
                + ' (or set PLAYWRIGHT_FRESH_BUILD=1 to override).',
            );
        }

        // The newest source file under resources/js decides staleness. A peer's in-flight edit is
        // exactly the case this check exists for: the bundle cannot contain it either.
        const newest = newestSourceMtime(resolve(repoRoot, 'resources/js'));

        if (newest > manifestTime + FRESHNESS_TOLERANCE_MS) {
            throw new Error(
                `public/build is older than resources/js (manifest ${Math.round(manifestTime)}, `
                + `newest source ${Math.round(newest)}); run npm run build `
                + '(or set PLAYWRIGHT_FRESH_BUILD=1 to override).',
            );
        }
    }

    for (const dependency of ['vendor', 'node_modules']) {
        const directory = resolve(repoRoot, dependency);
        if (!lstatSync(directory, { throwIfNoEntry: false })?.isDirectory() || realpathSync(directory) !== directory) {
            throw new Error(`browser identity: ${dependency} must be private to this checkout.`);
        }
    }

    const { assertHarnessBaseUrl, assertPortAvailable, fetchIdentity, assertIdentity } = await import('./support/server-identity');
    const port = Number(process.env.PLAYWRIGHT_PORT ?? 8123);
    const baseURL = process.env.PLAYWRIGHT_BASE_URL ?? `http://127.0.0.1:${port}`;
    assertHarnessBaseUrl(baseURL, port);
    await assertPortAvailable(port);

    const requested = process.env.PLAYWRIGHT_SCRATCH_DB;
    if (!requested) {
        throw new Error('browser identity: no invocation database was assigned.');
    }
    const claim = claimBrowserDatabase(requested);
    const scratchDatabase = resolve(requested);
    const runToken = randomUUID();
    writeFileSync(join(claim, 'token'), runToken, { flag: 'wx' });
    const identity = { port, baseURL, scratchDatabase, runToken };
    const isolatedVariables = /^(?:APP_CONFIG_CACHE|DB_.*|UMA_DATABASE_ROLE|UMA_EXPECTED_DATABASE|UMA_BROWSER_IDENTITY_TOKEN|UMA_BROWSER_BOOTSTRAP|NATIVEPHP_.*|INERTIA_DEVTOOLS_ENABLED|PHP_CLI_SERVER_WORKERS)$/i;
    const harnessEnv = {
        ...Object.fromEntries(Object.entries(process.env).filter(([key]) => !isolatedVariables.test(key))),
        ...DEVTOOLS_ENV,
        APP_CONFIG_CACHE: relative(repoRoot, join(claim, 'unused-config.php')),
        UMA_BROWSER_BOOTSTRAP: '1',
        NATIVEPHP_RUNNING: 'false',
        DB_CONNECTION: 'sqlite',
        DB_URL: '',
        DB_DATABASE: scratchDatabase,
        UMA_DATABASE_ROLE: 'browser',
        UMA_EXPECTED_DATABASE: scratchDatabase,
        UMA_BROWSER_IDENTITY_TOKEN: runToken,
    };
    const options = { cwd: repoRoot, env: harnessEnv, encoding: 'utf8' } as const;
    const output = execFileSync('php', ['artisan', 'uma:db-guard', '--no-ansi'], options);
    const value = (name: string): string | undefined => output.split(/\r?\n/)
        .map((line) => line.split(/\s*:\s*/, 1)[0].trim() === name ? line.slice(line.indexOf(':') + 1).trim() : undefined)
        .find((line) => line !== undefined);
    const resolved = value('resolved');
    if (value('role') !== 'browser' || value('targets canonical') !== 'no' || !resolved
        || resolve(resolved) !== scratchDatabase || value('expected') !== scratchDatabase
        || !output.includes('Database identity is safe.')) {
        throw new Error('browser identity: application did not resolve the claimed browser database.');
    }
    const devtoolsState = execFileSync('php', ['artisan', 'config:show', 'inertia.devtools.enabled'], options);
    if (!devtoolsState.includes('false')) {
        throw new Error('browser identity: Inertia DevTools must be disabled.');
    }
    // Keep the database and claim as evidence. No setup or teardown path may replace them.
    execFileSync('php', ['artisan', 'migrate', '--seed', '--no-interaction'], { ...options, stdio: 'inherit' });

    const child = spawn('php', ['-S', `127.0.0.1:${port}`, '-t', 'public', 'tests/browser/server-router.php'],
        { cwd: repoRoot, env: harnessEnv, stdio: 'ignore' });
    let startupError: Error | undefined;
    child.once('error', (error) => { startupError = error; });
    const killOwnedChild = (): void => {
        if (child.exitCode === null && child.signalCode === null && child.pid) {
            child.kill();
        }
    };
    const hasExited = (): boolean => child.exitCode !== null || child.signalCode !== null;
    const stop = async (): Promise<void> => {
        delete process.env.PLAYWRIGHT_HARNESS_IDENTITY;
        try {
            if (child.pid && !hasExited()) {
                await new Promise<void>((done, reject) => {
                    const onExit = (): void => {
                        clearTimeout(timer);
                        done();
                    };
                    const timer = setTimeout(() => {
                        child.removeListener('exit', onExit);
                        reject(new Error(`browser identity: exit not confirmed for owned PHP PID ${child.pid}; scratch retained.`));
                    }, 5_000);
                    child.once('exit', onExit);
                    killOwnedChild();
                });
            }
        } finally {
            if (!child.pid || hasExited()) {
                process.removeListener('exit', killOwnedChild);
            }
        }
    };
    process.once('exit', killOwnedChild);
    try {
        const deadline = Date.now() + 60_000;
        while (Date.now() < deadline) {
            if (startupError || child.exitCode !== null || child.signalCode !== null) {
                throw startupError ?? new Error('browser identity: owned server exited during startup.');
            }
            const actual = await fetchIdentity(baseURL).catch(() => undefined);
            if (actual) {
                assertIdentity(actual, identity);
                if (actual.serverPid !== child.pid) {
                    throw new Error('browser identity: server PID does not match the owned child.');
                }
                process.env.PLAYWRIGHT_HARNESS_IDENTITY = JSON.stringify({ ...identity, serverPid: child.pid });
                process.env.PLAYWRIGHT_ARTIFACT_DIR = claim;
                process.env.PLAYWRIGHT_BUILD_ID = captureBuildSnapshot().id;
                return stop;
            }
            await new Promise((done) => setTimeout(done, 100));
        }
        throw new Error('browser identity: owned server did not become ready.');
    } catch (error) {
        try {
            await stop();
        } catch (shutdownError) {
            throw new AggregateError([error, shutdownError], 'Browser startup failed and server exit was not confirmed.');
        }
        throw error;
    }
}
