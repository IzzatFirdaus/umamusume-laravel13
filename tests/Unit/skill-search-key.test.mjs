// D-2 regression protection. Runs without Laravel, a browser or a database:
// node --test tests/Unit/skill-search-key.test.mjs
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { mkdir, mkdtemp, readFile, rm } from 'node:fs/promises';
import { dirname, isAbsolute, resolve } from 'node:path';
import { test } from 'node:test';
import { pathToFileURL } from 'node:url';
import { build } from 'esbuild';
import { compileScript, parse } from '@vue/compiler-sfc';
import { createRenderer, h, nextTick, reactive } from 'vue';

const ROOT = process.cwd();
const SKILL_SEARCH_KEY = resolve(ROOT, 'resources/js/lib/skillSearchKey.ts');
const PICKER = resolve(ROOT, 'resources/js/components/Form/SearchableSkillPicker.vue');
const PLANNER = resolve(ROOT, 'resources/js/pages/Career/SkillsPlanner.vue');

const PARITY_FIXTURES = [
    'Uma Stan',
    '  uMA  sTAN  ',
    'Up-Tempo',
    'Café',
    'ウオカ・インター',
    'ﾌ',
    'ＵＰ　ｔｅｍｐｏ',
    'Corner Adept ×',
    'タイクロー',
    'Stræight',
    'が',
];

function phpNormalize(values) {
    const php = `require 'vendor/autoload.php';
$n = new App\\Services\\DataPipeline\\NameNormalizer();
foreach (json_decode(stream_get_contents(STDIN), true) as $s) {
    echo json_encode($n->normalize($s), JSON_UNESCAPED_UNICODE), "\\n";
}`;
    const result = spawnSync('php', ['-r', php], {
        cwd: ROOT,
        input: JSON.stringify(values),
        encoding: 'utf8',
    });
    assert.equal(result.status, 0, result.stderr);
    return result.stdout.trim().split(/\r?\n/).map((line) => JSON.parse(line));
}

test('the client search key is byte-for-byte equivalent to NameNormalizer on shared fixtures', async () => {
    const directory = await mkdtemp(resolve('.scratch-uma/skill-search-key-'));
    const output = resolve(directory, 'skill-search-key.mjs');
    try {
        await build({
            entryPoints: [SKILL_SEARCH_KEY],
            outfile: output,
            bundle: true,
            format: 'esm',
            platform: 'node',
        });
        const { skillSearchKey } = await import(pathToFileURL(output).href);
        assert.deepEqual(PARITY_FIXTURES.map(skillSearchKey), phpNormalize(PARITY_FIXTURES));
    } finally {
        await rm(directory, { recursive: true, force: true });
    }
});

const element = (tag) => ({
    nodeType: 1,
    tag,
    childNodes: [],
    parentNode: null,
    text: null,
    props: {},
    addEventListener() {},
    removeEventListener() {},
});
const textNode = (text) => ({ nodeType: 3, tag: '#text', childNodes: [], parentNode: null, text });
const renderer = () =>
    createRenderer({
        createElement: element,
        createText: textNode,
        createComment: (text) => ({ ...textNode(''), nodeType: 8, text }),
        setText(node, text) {
            node.text = text;
        },
        setElementText(node, text) {
            node.text = text;
            node.childNodes = [];
        },
        insert(child, parent, anchor) {
            const index = anchor ? parent.childNodes.indexOf(anchor) : -1;
            if (index >= 0) parent.childNodes.splice(index, 0, child);
            else parent.childNodes.push(child);
            child.parentNode = parent;
        },
        remove(child) {
            const parent = child.parentNode;
            if (!parent) return;
            const index = parent.childNodes.indexOf(child);
            if (index >= 0) parent.childNodes.splice(index, 1);
            child.parentNode = null;
        },
        parentNode: (node) => node.parentNode ?? null,
        nextSibling(node) {
            const parent = node.parentNode;
            if (!parent) return null;
            return parent.childNodes[parent.childNodes.indexOf(node) + 1] ?? null;
        },
        patchProp(node, key, _prev, next) {
            node.props[key] = next;
        },
        querySelector: () => null,
        setScopeId() {},
        cloneNode: (node) => node,
        insertStaticContent(_content, parent, anchor) {
            const start = textNode('');
            const end = textNode('');
            this.insert(start, parent, anchor);
            this.insert(end, parent, anchor);
            return [start, end];
        },
    });

const ownText = (node) => {
    if (node.nodeType === 3 || node.nodeType === 8) return node.text;
    if (node.text !== null && node.text !== undefined) return node.text;
    return node.childNodes.filter((child) => child.nodeType === 3).map((child) => child.text).join('');
};
const descendants = (node) => [node, ...node.childNodes.flatMap(descendants)];
const allText = (root) => descendants(root).filter((node) => node.nodeType !== 8).map(ownText).join(' ');
const findElement = (root, predicate) => descendants(root).find((node) => node.nodeType === 1 && predicate(node));

async function bundleSfc(entry, fixtures = {}) {
    await mkdir('.scratch-uma', { recursive: true });
    const directory = await mkdtemp(resolve('.scratch-uma/skill-search-component-'));
    const output = resolve(directory, 'component.mjs');
    await build({
        entryPoints: [entry],
        outfile: output,
        bundle: true,
        format: 'esm',
        platform: 'node',
        external: ['vue'],
        plugins: [{
            name: 'skill-search-sfc',
            setup(builder) {
                for (const [pattern, name] of Object.entries(fixtures)) {
                    // `path` doubles as the lookup key in `onLoad`, so it is the pattern itself and
                    // never the fixture's contents.
                    builder.onResolve({ filter: new RegExp(pattern) }, () => ({ path: pattern, namespace: 'fixture' }));
                }
                builder.onResolve({ filter: /\.vue$/ }, (args) => ({
                    path: isAbsolute(args.path) ? args.path : resolve(args.resolveDir, args.path),
                    namespace: 'vue-sfc',
                }));
                builder.onLoad({ filter: /.*/, namespace: 'fixture' }, (args) => ({
                    contents: fixtures[args.path],
                    loader: 'js',
                }));
                builder.onLoad({ filter: /.*/, namespace: 'vue-sfc' }, async (args) => {
                    const filename = resolve(args.path);
                    if (filename !== entry && filename !== resolve(dirname(PICKER), 'BaseInput.vue')) {
                        return {
                            contents: `import { defineComponent, h } from 'vue';
export default defineComponent({
    name: 'Stub',
    setup(_, { slots }) { return () => h('div', Object.values(slots).map((slot) => slot())); },
});`,
                            loader: 'js',
                        };
                    }
                    const source = await readFile(filename, 'utf8');
                    const { descriptor, errors } = parse(source, { filename });
                    if (errors.length > 0) throw new Error(errors.map((error) => error.message).join('\n'));
                    const id = createHash('sha256').update(filename).digest('hex').slice(0, 8);
                    const script = compileScript(descriptor, { id, inlineTemplate: true });
                    return { contents: script.content, loader: 'ts', resolveDir: dirname(filename) };
                });
            },
        }],
    });
    return { component: (await import(pathToFileURL(output).href)).default, directory };
}

function installPickerGlobals() {
    const restore = [];
    for (const key of ['document', 'HTMLInputElement']) {
        const previous = Object.getOwnPropertyDescriptor(globalThis, key);
        restore.push(() => {
            if (previous) Object.defineProperty(globalThis, key, previous);
            else delete globalThis[key];
        });
    }
    globalThis.document = {
        getElementById: () => null,
        addEventListener() {},
        removeEventListener() {},
    };
    globalThis.HTMLInputElement = class {};
    return () => restore.forEach((reset) => reset());
}

test('the shared picker filters on the normalized key and keeps its select payload', async (context) => {
    const baseInputStub = `
import { defineComponent, h } from 'vue';
export default defineComponent({
    name: 'BaseInputStub',
    emits: ['update:modelValue'],
    setup(_, { emit }) {
        return () => h('input', { onInput: (event) => emit('update:modelValue', event.target.value) });
    },
});`;

    const restore = installPickerGlobals();
    const { component: Picker, directory } = await bundleSfc(PICKER, { 'BaseInput\\.vue$': baseInputStub });
    context.after(() => rm(directory, { recursive: true, force: true }));

    const selected = [];
    const app = renderer().createApp(Picker, {
        options: [
            { id: 1, name: 'Uma Stan', type: null },
            { id: 2, name: 'Up-Tempo', type: null },
            { id: 3, name: 'Corner Adept', type: null },
        ],
        label: 'Skill priority',
        'onSelect': (payload) => selected.push(payload),
    });
    const root = element('#root');
    app.mount(root);
    await nextTick();
    context.after(() => { app.unmount(); restore(); });

    const input = findElement(root, (node) => node.tag === 'input');
    assert.ok(input, 'the picker must render its input');

    // Loose typing: the folded key matches `Uma  Stan` without the reader spelling it exactly.
    input.props.onInput({ target: { value: '  uMA  sTAN  ' } });
    await nextTick();

    const options = descendants(root).filter((node) => node.nodeType === 1 && node.props.role === 'option');
    assert.deepEqual(
        options.map(allText).map((text) => text.trim()),
        ['Uma Stan'],
        'the picker must filter on the normalized key, not the raw query',
    );

    options[0].props.onClick();
    await nextTick();

    assert.deepEqual(
        selected,
        [{ id: 1, name: 'Uma Stan' }],
        'the select payload must keep the option id and canonical name, not the typed text',
    );
});

test('the shared picker keeps its keyboard selection bound to a visible enabled option', async (context) => {
    const { component: Picker, directory } = await bundleSfc(PICKER);
    context.after(() => rm(directory, { recursive: true, force: true }));
    const restore = installPickerGlobals();
    const selected = [];
    let edits = 0;
    const props = reactive({
        label: 'Skill priority',
        disabled: false,
        options: [{ id: 7, name: 'Café', type: null }, { id: 8, name: 'Up-Tempo', type: null }],
    });
    const app = renderer().createApp({
        render: () => h(Picker, { ...props, onSearchChange: () => edits++, onSelect: (value) => selected.push(value) }),
    });
    const root = element('#root');
    app.mount(root);
    context.after(() => { app.unmount(); restore(); });
    const input = findElement(root, (node) => node.props.role === 'combobox');
    const press = async (key, extra = {}) => {
        let prevented = false;
        input.props.onKeydown({ key, preventDefault() { prevented = true; }, ...extra });
        await nextTick();
        return prevented;
    };
    input.props.onInput({ target: { value: 'Cafe\u0301' } });
    await nextTick();
    await press('ArrowDown');
    assert.equal(input.props['aria-activedescendant'], findElement(root, (n) => n.props.role === 'option').props.id);
    assert.equal(await press('Enter', { isComposing: true }), false);
    assert.equal(await press('Enter', { keyCode: 229 }), false);
    assert.deepEqual(selected, []);
    assert.equal(await press('Enter'), true);
    assert.deepEqual(selected, [{ id: 7, name: 'Café' }]);
    assert.equal(input.props['aria-expanded'], false);
    assert.equal(input.props.value, '');
    assert.equal(edits, 1, 'only user input signals a query change');

    input.props.onFocus({});
    await nextTick();
    await press('ArrowDown');
    props.options = props.options.map((option) => ({ ...option }));
    await nextTick();
    assert.ok(input.props['aria-activedescendant'], 'same identities preserve the highlight');
    props.options = [props.options[1]];
    await nextTick();
    const activeAfterRefresh = input.props['aria-activedescendant'];
    await press('Enter');
    assert.equal(selected.length, 1, 'refresh must not substitute another skill at the same index');
    assert.equal(activeAfterRefresh, undefined);
    await press('Escape');
    assert.equal(input.props['aria-expanded'], false);
    await press('ArrowDown');
    assert.equal(input.props['aria-expanded'], true);
    props.disabled = true;
    await nextTick();
    assert.equal(input.props['aria-expanded'], false);
    assert.equal(findElement(root, (n) => n.props.role === 'option'), undefined);
    assert.equal(findElement(root, (n) => n.tag === 'button').props.disabled, true);
});
