import { randomUUID } from 'node:crypto';
import { createServer } from 'node:http';
import { join } from 'node:path';
import { expectedDatabaseDigest, IDENTITY_PATH, IDENTITY_PROBE } from '../support/server-identity';

/** Exercise the real Playwright auto-fixture without booting PHP or opening SQLite. */
export default async function refusalSetup(): Promise<() => Promise<void>> {
    const dir = process.env.REFUSAL_PROOF_DIR;
    if (!dir) {
        throw new Error('The refusal proof requires an invocation directory.');
    }
    const port = Number(process.env.REFUSAL_PROOF_PORT ?? 8199);
    const baseURL = `http://127.0.0.1:${port}`;
    const scratchDatabase = join(dir, 'identity-only.sqlite');
    const expected = { port, baseURL, scratchDatabase, runToken: randomUUID(), serverPid: process.pid };
    const response = {
        probe: IDENTITY_PROBE,
        available: true,
        role: 'browser',
        runToken: randomUUID(),
        targetsCanonical: false,
        expectedMatches: true,
        dbDigest: expectedDatabaseDigest(scratchDatabase),
        serverPid: process.pid,
    };
    const server = createServer((request, reply) => {
        if (request.method !== 'GET' || request.url !== IDENTITY_PATH) {
            reply.writeHead(404).end();
            return;
        }
        reply.writeHead(200, { 'Content-Type': 'application/json' }).end(JSON.stringify(response));
    });
    await new Promise<void>((ready, reject) => {
        server.once('error', reject);
        server.listen(port, '127.0.0.1', () => {
            server.removeListener('error', reject);
            ready();
        });
    });
    process.env.PLAYWRIGHT_SCRATCH_DB = scratchDatabase;
    process.env.PLAYWRIGHT_HARNESS_IDENTITY = JSON.stringify(expected);
    return () => new Promise<void>((done, reject) => {
        const timer = setTimeout(() => reject(new Error('Refusal stub did not close; scratch retained.')), 5_000);
        server.close((error) => {
            clearTimeout(timer);
            if (error) {
                reject(error);
            } else {
                done();
            }
        });
        server.closeAllConnections();
    });
}
