import { createHash } from 'node:crypto';
import { realpathSync } from 'node:fs';
import { createServer } from 'node:net';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { resolvedScratchDatabase } from '../global-setup';

/**
 * Browser harness identity contract.
 *
 * The config, global setup, web server and every worker are separate Node/PHP
 * processes. A value computed from `process.pid` in one of them is not the
 * value another one sees, so the contract below is derived only from inputs
 * that are stable for one invocation: the repository root, the session port
 * and the session scratch path. The path is published by `globalSetup` and is
 * forced by `PLAYWRIGHT_SCRATCH_DB` in the supported invocation.
 *
 * Nothing here reads or prints the canonical database path. The probe returns
 * a digest and three booleans; the assertions compare those against values
 * this runner computed itself. A server that answered from a different
 * database, with a different role, or without this run's token cannot pass.
 */

const repoRoot = resolve(dirname(fileURLToPath(import.meta.url)), '..', '..', '..');

export const IDENTITY_PATH = '/__trainerdesk_browser_identity';
export const IDENTITY_PROBE = 'trainerdesk-browser-identity-v1';
export const IDENTITY_ENV_TOKEN = 'UMA_BROWSER_IDENTITY_TOKEN';

export interface ExpectedIdentity {
    port: number;
    baseURL: string;
    scratchDatabase: string;
    runToken: string;
    serverPid?: number;
}

export function readHarnessManifest(port: number): ExpectedIdentity {
    const owned = process.env.PLAYWRIGHT_HARNESS_IDENTITY;
    if (owned !== undefined) {
        const identity = JSON.parse(owned) as ExpectedIdentity;
        if (identity.port !== port || identity.scratchDatabase !== resolvedScratchDatabase()) {
            throw new Error('browser identity: worker target conflicts with the invocation identity.');
        }
        return identity;
    }

    throw new Error('browser identity: no invocation-owned server identity was published.');
}

export interface IdentityResponse {
    probe?: string;
    available?: boolean;
    role?: string;
    runToken?: string;
    dbDigest?: string;
    expectedMatches?: boolean;
    targetsCanonical?: boolean;
    serverPid?: number;
}

/** A per-invocation token shared by the harness server process and this runner. */
export function browserRunToken(env: NodeJS.ProcessEnv = process.env): string {
    const port = Number(env.PLAYWRIGHT_PORT ?? 8123);
    const seed = `${repoRoot}|${port}|${resolvedScratchDatabase(env)}`;

    return createHash('sha256').update(seed).digest('hex').slice(0, 24);
}

/**
 * Digest of the absolute, real-resolved database path. Must match PHP's
 * `DatabaseGuard::normalize()` followed by `hash('sha256', $resolved)`.
 */
export function expectedDatabaseDigest(databasePath: string): string {
    let normalized = resolve(databasePath);

    try {
        normalized = realpathSync(normalized);
    } catch {
        // A missing file is itself a failed identity; the digest still has a
        // deterministic value so the assertion reports the mismatch.
    }

    return createHash('sha256').update(normalized.replace(/\\/g, '/')).digest('hex');
}

/** A browser suite may only talk to its own loopback server on its own port. */
export function assertHarnessBaseUrl(baseURL: string, port: number): void {
    let url: URL;

    try {
        url = new URL(baseURL);
    } catch {
        throw new Error(`browser identity: PLAYWRIGHT_BASE_URL is not a URL: ${baseURL}`);
    }

    const host = url.hostname.replace(/^\[|\]$/g, '');
    const loopback = host === '127.0.0.1' || host === 'localhost' || host === '::1';
    const effectivePort = url.port === '' ? (url.protocol === 'https:' ? 443 : 80) : Number(url.port);

    if (url.protocol !== 'http:' || !loopback || effectivePort !== port) {
        throw new Error(
            `browser identity: base URL ${baseURL} is not the harness server on 127.0.0.1:${port}. `
            + 'Refusing to send browser tests to an application this run did not start.',
        );
    }
}

/** Fail before the harness starts a server if another process already owns the port. */
export async function assertPortAvailable(port: number): Promise<void> {
    await new Promise<void>((resolvePromise, rejectPromise) => {
        const server = createServer();

        server.once('error', (error: NodeJS.ErrnoException) => {
            if (error.code === 'EADDRINUSE') {
                rejectPromise(new Error(
                    `browser identity: port ${port} is already occupied. Refusing to reuse a server `
                    + 'whose database identity is not this run\'s scratch database.',
                ));

                return;
            }

            rejectPromise(error);
        });

        server.listen(port, '127.0.0.1', () => {
            server.close(() => resolvePromise());
        });
    });
}

/** Read-only probe. Never sends a request to an application path that can mutate data. */
export async function fetchIdentity(baseURL: string): Promise<IdentityResponse> {
    const response = await fetch(`${baseURL.replace(/\/$/, '')}${IDENTITY_PATH}`, {
        signal: AbortSignal.timeout(15_000),
        redirect: 'error',
        headers: { accept: 'application/json', 'cache-control': 'no-store' },
    });

    if (!response.ok) {
        throw new Error(
            `browser identity: probe answered HTTP ${response.status}. The server is not the harness `
            + 'server started with the browser role and this run\'s token.',
        );
    }

    return (await response.json()) as IdentityResponse;
}

/** Compare the probe answer against values computed by this runner. */
export function assertIdentity(actual: IdentityResponse, expected: ExpectedIdentity): void {
    if (actual.probe !== IDENTITY_PROBE || actual.available !== true) {
        throw new Error('browser identity: the server did not present the harness identity probe.');
    }

    if (actual.role !== 'browser') {
        throw new Error(`browser identity: expected role browser, probe reported ${String(actual.role)}.`);
    }

    if (expected.serverPid !== undefined && actual.serverPid !== expected.serverPid) {
        throw new Error('browser identity: serving PID does not match the invocation-owned child.');
    }

    if (actual.runToken !== expected.runToken) {
        throw new Error('browser identity: the server does not carry this run\'s identity token.');
    }

    if (actual.targetsCanonical !== false) {
        throw new Error('browser identity: the serving process resolves to the canonical development database.');
    }

    if (actual.expectedMatches !== true) {
        throw new Error('browser identity: the serving process does not match UMA_EXPECTED_DATABASE.');
    }

    const digest = expectedDatabaseDigest(expected.scratchDatabase);

    if (actual.dbDigest !== digest) {
        throw new Error('browser identity: the serving process opened a database other than this run\'s scratch database.');
    }
}

/** Full preflight used by the mandatory beforeEach hook. */
export async function verifyServerIdentity(
    baseURL: string,
    expected: ExpectedIdentity,
): Promise<IdentityResponse> {
    assertHarnessBaseUrl(baseURL, expected.port);
    const actual = await fetchIdentity(baseURL);
    assertIdentity(actual, expected);

    return actual;
}
