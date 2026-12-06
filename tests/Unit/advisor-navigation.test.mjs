// Run without a Laravel server: node --test tests/Unit/advisor-navigation.test.mjs
import assert from 'node:assert/strict';
import { mkdir, mkdtemp, rm } from 'node:fs/promises';
import { resolve } from 'node:path';
import { test } from 'node:test';
import { pathToFileURL } from 'node:url';
import { build } from 'esbuild';
import { createRenderer } from 'vue';

test('an Advisor request survives prefetch and can be retried after real navigation', async (context) => {
    await mkdir('.scratch-uma', { recursive: true });
    const directory = await mkdtemp(resolve('.scratch-uma/advisor-unit-'));
    context.after(() => rm(directory, { recursive: true }));

    const output = resolve(directory, 'advisor.mjs');
    await build({
        entryPoints: ['resources/js/composables/useAdvisorAnalysis.ts'],
        outfile: output,
        bundle: true,
        format: 'esm',
        platform: 'node',
        external: ['vue'],
        plugins: [{
            name: 'inertia-navigation-fixture',
            setup(builder) {
                builder.onResolve({ filter: /^@inertiajs\/vue3$/ }, () => ({
                    path: 'router',
                    namespace: 'fixture',
                }));
                builder.onLoad({ filter: /^router$/, namespace: 'fixture' }, () => ({
                    contents: `
                        export const router = {
                            on(name, callback) {
                                if (name !== 'start') throw new Error('Unexpected event');
                                globalThis.dispatchAdvisorVisit = callback;
                                return () => { delete globalThis.dispatchAdvisorVisit; };
                            },
                        };
                    `,
                }));
            },
        }],
    });

    const { useAdvisorAnalysis } = await import(pathToFileURL(output).href);
    const requests = [];
    globalThis.window = {
        axios: {
            get(url, { signal }) {
                assert.equal(url, '/training-runs/1/advisor-analysis');
                return new Promise((fulfill) => requests.push({ signal, fulfill }));
            },
        },
    };
    context.after(() => { delete globalThis.window; });

    let advisor;
    const renderer = createRenderer({
        createComment: () => ({}),
        insert() {},
        remove() {},
    });
    const app = renderer.createApp({
        setup() {
            advisor = useAdvisorAnalysis('/training-runs/1/cockpit', 1, 'revision-1');
            return () => null;
        },
    });
    app.mount({});
    context.after(() => app.unmount());

    const dispatchVisit = (prefetch) => globalThis.dispatchAdvisorVisit({ detail: { visit: { prefetch } } });
    const first = advisor.request();
    assert.equal(advisor.state.value, 'loading');
    dispatchVisit(true);
    assert.equal(requests[0].signal.aborted, false);
    assert.equal(advisor.state.value, 'loading');

    dispatchVisit(false);
    assert.equal(requests[0].signal.aborted, true);
    assert.equal(advisor.state.value, 'idle');

    const retry = advisor.request();
    const response = { turn: 1, career_revision: 'revision-1' };
    requests[1].fulfill({ status: 200, data: response });
    await retry;
    requests[0].fulfill({ status: 200, data: { ...response, obsolete: true } });
    await first;
    assert.equal(advisor.state.value, 'ready');
    assert.deepEqual(advisor.analysis.value, response);
});
