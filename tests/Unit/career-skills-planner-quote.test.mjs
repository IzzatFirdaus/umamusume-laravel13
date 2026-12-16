// Mounts the real SkillsPlanner.vue SFC without a DOM, browser or Laravel server.
// Run: node --test tests/Unit/career-skills-planner-quote.test.mjs
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { mkdir, mkdtemp, rm } from 'node:fs/promises';
import { dirname, isAbsolute, resolve } from 'node:path';
import { test } from 'node:test';
import { pathToFileURL } from 'node:url';
import { build } from 'esbuild';
import { parse, compileScript } from '@vue/compiler-sfc';
import { createRenderer, h, nextTick, reactive } from 'vue';

const ROOT = process.cwd();
const COMPONENT = resolve(ROOT, 'resources/js/pages/Career/SkillsPlanner.vue');

const stubComponent = `
import { defineComponent, h } from 'vue';

export default defineComponent({
    name: 'SkillsPlannerChildStub',
    setup(_, { slots }) {
        return () => h('div', Object.values(slots).map((slot) => slot()));
    },
});
`;

const inertiaStub = `
import { defineComponent, h, reactive } from 'vue';

export const Head = defineComponent({
    setup(_, { slots }) {
        return () => h('div', slots.default?.());
    },
});

export const router = {
    post() {},
    put() {},
    on() { return () => {}; },
};

export const posts = [];
export function useForm(initial = {}) {
    const form = reactive({ ...initial, errors: {}, processing: false, hasErrors: false });
    form.clearErrors = () => { form.errors = {}; };
    form.post = (url, options) => {
        form.processing = true;
        posts.push({ url, skills: form.skills, refuse() {
            form.processing = false;
            form.errors = { 'skills.0.skill_id': 'Rejected purchase' };
        }, finish() {
            form.processing = false;
            options.onSuccess();
        } });
    };
    form.put = () => {};
    return form;
}
`;

const visitStateStub = `
import { ref } from 'vue';

export function useVisitState() {
    return { visiting: ref(false), visitFailed: ref(false) };
}
`;

const formStub = `
import { defineComponent, h } from 'vue';

const Stub = defineComponent({
    setup(_, { slots }) {
        return () => h('div', Object.values(slots).map((slot) => slot()));
    },
});

export const BaseButton = Stub;
export const BaseSelect = Stub;
`;

function fixture() {
    const row = {
        id: 1,
        name: 'Fixture Skill',
        name_ja: null,
        is_unique: false,
        sp_cost: 300,
        export_id: null,
        cost: 300,
        prerequisite_export_id: null,
        prerequisite_cost: 0,
        type: 'normal',
        hint_level: null,
        recorded: null,
        conditions: null,
        fit: [],
        note: null,
        in_pool: true,
    };

    return {
        run: {
            id: 7,
            trainee: 'Fixture Trainee',
            trainee_ja: null,
            scenario_label: 'Fixture scenario',
            status_label: 'Active',
            run_url: '/training-runs/7',
            skills_sync_url: '/training-runs/7/skills',
        },
        target: null,
        quote_url: '/training-runs/7/skills/quote',
        coverage: {
            available: 700,
            sp: 700,
            sp_title: 'Server-recorded Skill Points',
            state: 'cost',
            total: 431,
            total_title: 'Server whole-plan quote',
            remaining: 319,
            available_remaining: 269,
            absent: null,
            warn: false,
            text: 'Server-priced whole plan',
        },
        purchasable: {
            rows: [{
                id: 1,
                name: 'Fixture Skill',
                sp_cost: 300,
                hint_adjusted_cost: 300,
                rarity: null,
                is_gold: false,
                affordable: true,
            }],
            total: 300,
            count: 1,
            sp: 700,
            available: 700,
            available_shortfall: 0,
            shortfall: 0,
        },
        recommended: {
            rows: [],
            total: 0,
            count: 0,
            sp: 700,
            available: 700,
            available_shortfall: 0,
            shortfall: 0,
        },
        groups: [{
            key: 'available',
            label: 'Available',
            glyph: 'A',
            rows: [row],
            absent: 'No absent skills',
        }],
        acquisition_options: [{ value: 'Suggested', label: 'Suggested' }],
        hint_discount: [],
        picker_skills: [],
    };
}

function element(tag) {
    return {
        nodeType: 1,
        tag,
        childNodes: [],
        parentNode: null,
        text: null,
        addEventListener() {},
        removeEventListener() {},
    };
}

function textNode(text) {
    return { nodeType: 3, tag: '#text', childNodes: [], parentNode: null, text };
}

function renderer() {
    const nodeOps = {
        createElement: (tag) => element(tag),
        createText: (text) => textNode(text),
        createComment: (text) => ({ ...textNode(''), nodeType: 8, text }),
        setText: (node, text) => { node.text = text; },
        setElementText: (node, text) => { node.text = text; node.childNodes = []; },
        insert(child, parent, anchor) {
            const index = anchor ? parent.childNodes.indexOf(anchor) : -1;
            if (index >= 0) {
                parent.childNodes.splice(index, 0, child);
            } else {
                parent.childNodes.push(child);
            }
            child.parentNode = parent;
        },
        remove(child) {
            const parent = child.parentNode;
            if (!parent) {
                return;
            }
            const index = parent.childNodes.indexOf(child);
            if (index >= 0) {
                parent.childNodes.splice(index, 1);
            }
            child.parentNode = null;
        },
        parentNode: (node) => node.parentNode ?? null,
        nextSibling(node) {
            const parent = node.parentNode;
            if (!parent) {
                return null;
            }
            const index = parent.childNodes.indexOf(node);
            return parent.childNodes[index + 1] ?? null;
        },
        patchProp(node, key, _old, value) { (node.props ??= {})[key] = value; },
        querySelector: () => null,
        setScopeId() {},
        cloneNode: (node) => node,
        insertStaticContent(_content, parent, anchor) {
            const start = textNode('');
            const end = textNode('');
            nodeOps.insert(start, parent, anchor);
            nodeOps.insert(end, parent, anchor);
            return [start, end];
        },
    };

    return createRenderer(nodeOps);
}

function ownText(node) {
    if (node.nodeType === 3 || node.nodeType === 8) {
        return node.text;
    }
    if (node.text !== null && node.text !== undefined) {
        return node.text;
    }
    return node.childNodes
        .filter((child) => child.nodeType === 3)
        .map((child) => child.text)
        .join('');
}

function descendants(node) {
    return [node, ...node.childNodes.flatMap(descendants)];
}

function valueAfterLabel(root, label) {
    const labelNode = descendants(root).find((node) => node.nodeType === 1 && ownText(node) === label);
    if (!labelNode?.parentNode) {
        return null;
    }
    const siblings = labelNode.parentNode.childNodes;
    const labelIndex = siblings.indexOf(labelNode);
    const valueNode = siblings.slice(labelIndex + 1).find((node) => node.nodeType === 1 && ownText(node) !== '');
    return valueNode ? ownText(valueNode) : null;
}

async function loadPlanner(context) {
    await mkdir('.scratch-uma', { recursive: true });
    const directory = await mkdtemp(resolve('.scratch-uma/skills-planner-quote-'));
    context.after(() => rm(directory, { recursive: true, force: true }));

    const output = resolve(directory, 'skills-planner.mjs');
    await build({
        entryPoints: [COMPONENT],
        outfile: output,
        bundle: true,
        format: 'esm',
        platform: 'node',
        external: ['vue'],
        plugins: [{
            name: 'skills-planner-mounted-sfc',
            setup(builder) {
                builder.onResolve({ filter: /^@inertiajs\/vue3$/ }, () => ({ path: 'inertia', namespace: 'fixture' }));
                builder.onResolve({ filter: /useVisitState$/ }, () => ({ path: 'visit-state', namespace: 'fixture' }));
                builder.onResolve({ filter: /components\/Form$/ }, () => ({ path: 'form', namespace: 'fixture' }));
                builder.onResolve({ filter: /\.vue$/ }, (args) => ({
                    path: isAbsolute(args.path) ? args.path : resolve(args.resolveDir, args.path),
                    namespace: 'vue-sfc',
                }));
                builder.onLoad({ filter: /.*/, namespace: 'fixture' }, (args) => ({
                    contents: {
                        inertia: inertiaStub,
                        'visit-state': visitStateStub,
                        form: formStub,
                    }[args.path],
                    loader: 'js',
                }));
                builder.onLoad({ filter: /.*/, namespace: 'vue-sfc' }, async (args) => {
                    const filename = resolve(args.path);
                    if (filename !== COMPONENT) {
                        return { contents: stubComponent, loader: 'js' };
                    }

                    const source = await import('node:fs/promises').then((fs) => fs.readFile(filename, 'utf8'));
                    const { descriptor, errors } = parse(source, { filename });
                    if (errors.length > 0) {
                        throw new Error(errors.map((error) => error.message).join('\n'));
                    }
                    const id = createHash('sha256').update(filename).digest('hex').slice(0, 8);
                    const script = compileScript(descriptor, { id, inlineTemplate: true });

                    return { contents: script.content + "\nexport { posts } from '@inertiajs/vue3';", loader: 'ts', resolveDir: dirname(filename) };
                });
            },
        }],
    });

    return import(pathToFileURL(output).href);
}

test('SkillsPlanner renders the server whole-plan quote instead of recomputing it on the client', async (context) => {
    const { default: SkillsPlanner } = await loadPlanner(context);
    const app = renderer().createApp(SkillsPlanner, fixture());
    const root = element('#root');
    app.mount(root);
    await nextTick();
    await nextTick();
    context.after(() => app.unmount());

    assert.equal(
        valueAfterLabel(root, 'Planned spend'),
        '431',
        'planned spend must render the server-provided whole-plan quote, not a client-side row-cost sum',
    );
    assert.equal(
        valueAfterLabel(root, 'Remaining'),
        '269',
        'remaining Skill Points must render the server-provided whole-plan balance',
    );
});

test('SkillsPlanner only posts a current selection once while adding a skill', async (context) => {
    const { default: Planner, posts } = await loadPlanner(context);
    const props = reactive(fixture());
    const skill = { id: 42, name: 'Café' };
    props.picker_skills = [skill];
    const root = element('#root');
    const app = renderer().createApp({ render: () => h(Planner, { ...props }) });
    app.mount(root);
    context.after(() => app.unmount());

    const picker = () => descendants(root).find((node) => node.props?.label === 'Skill to add');
    const submit = () => picker().parentNode.props.onSubmit({ preventDefault() {} });
    const button = () => picker().parentNode.childNodes.find((node) => node.props?.type === 'submit');
    const selectionVisible = () => descendants(root).some((node) => ownText(node).includes('Selected: Café'));
    picker().props.onSelect(skill);
    await nextTick();
    assert.equal(selectionVisible(), true);
    assert.equal(button().props.disabled, false);
    submit();
    await nextTick();
    submit();
    assert.equal(posts.length, 1, 'repeat submit while pending');
    assert.equal(button().props.disabled, true);
    assert.equal(picker().props.disabled, true);
    assert.equal(posts[0].url, props.run.skills_sync_url);
    assert.deepEqual(posts[0].skills, [{ skill_id: 42, status: 'Suggested', add_only: true, turn_acquired: null }]);
    posts[0].finish();
    await nextTick();
    assert.equal(button().props.disabled, true);
    picker().props.onSelect(skill);
    props.picker_skills = [{ id: 43, name: 'Other' }];
    await nextTick();
    assert.equal(selectionVisible(), false);
    submit();
    assert.equal(posts.length, 1, 'removed option');
    picker().props.onSelect(skill);
    submit();
    assert.equal(posts.length, 1, 'late selection from the previous catalogue');
    picker().props.onSelect(props.picker_skills[0]);
    picker().props.onSearchChange();
    await nextTick();
    submit();
    assert.equal(posts.length, 1, 'editing the query invalidates the old selection');
});

test('checked purchases require a fresh matching quote, independent of priority coverage', async (context) => {
    const { default: Planner, posts } = await loadPlanner(context);
    const requests = [];
    // The transport intentionally ignores cancellation so late responses reach the consumer.
    context.mock.method(globalThis, 'fetch', (url) => new Promise((resolve, reject) => {
        requests.push({ url, resolve, reject });
    }));
    const props = reactive(fixture());
    Object.assign(props.coverage, { sp: 120, available: 70 });
    props.groups[0].rows.push({ ...props.groups[0].rows[0], id: 2, name: 'Second' });
    const app = renderer().createApp({ render: () => h(Planner, { ...props }) });
    const root = element('#root');
    app.mount(root);
    context.after(() => app.unmount());
    const learn = () => descendants(root).find((node) => ownText(node).trim() === 'Learn planned skills' && node.tag === 'button');
    const toggle = async (name) => {
        descendants(root).find((node) => node.props?.['aria-label'] === 'Plan ' + name).props.onChange();
        await nextTick();
    };
    const answer = async (index, payload) => {
        requests[index].resolve({ ok: true, json: async () => payload });
        await new Promise((done) => setImmediate(done));
    };
    const quote = { skill_ids: [1, 2], total: 70, available: 70, remaining: 0, refusal: null };
    await toggle('Fixture Skill');
    assert.equal(valueAfterLabel(root, 'Planned spend'), 'N/A');
    await toggle('Second');
    assert.equal(requests.length, 2);
    assert.deepEqual(new URL(requests[1].url, 'https://example.test').searchParams.getAll('skill_ids[]'), ['1', '2']);
    assert.equal(learn().props.disabled, true);
    await answer(1, quote);
    assert.equal(valueAfterLabel(root, 'Skill Points'), '120');
    assert.equal(valueAfterLabel(root, 'Available'), '70');
    assert.equal(valueAfterLabel(root, 'Planned spend'), '70');
    assert.equal(valueAfterLabel(root, 'Remaining'), '0');
    assert.equal(learn().props.disabled, false);
    await answer(0, { ...quote, skill_ids: [1], total: 11, remaining: 59 });
    assert.equal(valueAfterLabel(root, 'Planned spend'), '70');
    await toggle('Second');
    requests[2].reject(new Error('offline'));
    await new Promise((done) => setImmediate(done));
    assert.equal(learn().props.disabled, true);
    assert.equal(valueAfterLabel(root, 'Remaining'), 'N/A');
    learn().props.onClick();
    assert.equal(posts.length, 0);
    await toggle('Second');
    await answer(3, { ...quote, skill_ids: [1] });
    assert.equal(learn().props.disabled, true);
    await toggle('Second');
    await answer(4, { ...quote, skill_ids: [1], refusal: 'Refused' });
    assert.equal(learn().props.disabled, true);
    await toggle('Second');
    await answer(5, quote);
    learn().props.onClick();
    assert.deepEqual(posts[0].skills, [1, 2].map((skill_id) => ({ skill_id, status: 'Acquired', turn_acquired: null, purchase: true })));
    posts[0].refuse();
    await nextTick();
    const budget = descendants(root).find(node => node.props?.['aria-labelledby'] === 'skills-budget-heading');
    const alerts = () => descendants(budget).filter(node => node.props?.role === 'alert');
    assert.deepEqual(alerts().map(ownText), ['Rejected purchase']);
    assert.equal(learn().props['aria-describedby'], alerts()[0].props.id);
    await toggle('Second');
    assert.equal(alerts().length, 0);
});
