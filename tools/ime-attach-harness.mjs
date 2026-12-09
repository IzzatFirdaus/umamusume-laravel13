#!/usr/bin/env node
/*
 * Behavioural check for the attach path in the IME submit composable.
 *
 * Why this exists and the Pest guards do not cover it: the source guards assert that a component
 * imports the composable, holds a ref, and calls it. All of that was true of the first version,
 * which attached only in onMounted - and every form behind a v-if that is false at mount therefore
 * never bound a listener and stayed unguarded for its whole life. Presence of a call cannot
 * establish that the call had an element to work with; only running the composable can.
 *
 * It runs the real Vue runtime through a custom renderer, so no DOM, no browser and no new
 * dependency are needed - which matters because rendered verification is gated (#294, B1 0/8).
 *
 * Usage:  npm run test:ime
 * Exit:   0 all cases pass, 1 any case fails (including against the old implementation).
 *
 * Against the pre-fix onMounted version this exits 1 with 3 failures; that is the point of it.
 */
import { createRequire } from 'node:module';
import { build } from 'esbuild';
import { pathToFileURL } from 'node:url';
import { mkdirSync } from 'node:fs';
import { join } from 'node:path';

const ROOT = process.cwd();
const SRC = process.env.IME_SRC ?? 'resources/js/composables/useImeSafeSubmit.ts';

const require = createRequire(join(ROOT, 'package.json'));
const vue = require('vue');
const { createRenderer, defineComponent, h, ref, nextTick } = vue;

const buildDir = join(ROOT, '.scratch-gates', 'ime-build');
mkdirSync(buildDir, { recursive: true });
const outfile = join(buildDir, 'ime.mjs');

await build({
    entryPoints: [join(ROOT, SRC)],
    bundle: true,
    format: 'esm',
    platform: 'neutral',
    external: ['vue'],
    outfile,
    logLevel: 'silent',
});

const { useImeSafeSubmit } = await import(pathToFileURL(outfile).href + '?v=' + Date.now());

/* A form stand-in that records which listeners are attached to it. */
function makeForm(id) {
    const listeners = new Map();

    return {
        id,
        nodeType: 1,
        childNodes: [],
        parentNode: null,
        addEventListener(type, fn) {
            if (! listeners.has(type)) {
                listeners.set(type, new Set());
            }
            listeners.get(type).add(fn);
        },
        removeEventListener(type, fn) {
            listeners.get(type)?.delete(fn);
        },
        count() {
            let total = 0;
            for (const set of listeners.values()) {
                total += set.size;
            }

            return total;
        },
        dispatch(type) {
            const event = {
                defaultPrevented: false,
                stopped: false,
                preventDefault() { this.defaultPrevented = true; },
                stopPropagation() { this.stopped = true; },
            };
            for (const fn of listeners.get(type) ?? []) {
                fn(event);
            }

            return event;
        },
    };
}

const created = [];
const nodeOps = {
    createElement(type) {
        const node = type === 'form'
            ? makeForm('form-' + created.length)
            : { nodeType: 1, tag: type, childNodes: [], parentNode: null };
        if (type === 'form') {
            created.push(node);
        }

        return node;
    },
    createText: (text) => ({ nodeType: 3, text }),
    createComment: (text) => ({ nodeType: 8, text }),
    setText(node, text) { node.text = text; },
    setElementText(node, text) { node.text = text; },
    insert(child, parent) {
        if (! parent.childNodes.includes(child)) {
            parent.childNodes.push(child);
        }
        child.parentNode = parent;
    },
    remove(child) {
        const parent = child?.parentNode;
        if (parent) {
            const index = parent.childNodes.indexOf(child);
            if (index >= 0) {
                parent.childNodes.splice(index, 1);
            }
            child.parentNode = null;
        }
    },
    parentNode: (node) => node.parentNode ?? null,
    nextSibling(node) {
        const parent = node.parentNode;
        if (! parent) {
            return null;
        }
        const index = parent.childNodes.indexOf(node);

        return parent.childNodes[index + 1] ?? null;
    },
    patchProp() {},
    querySelector: () => null,
    setScopeId() {},
    cloneNode: (node) => node,
    insertStaticContent: () => [null, null],
};

const renderer = createRenderer(nodeOps);
const failures = [];

function check(name, ok, detail) {
    if (ok) {
        console.log('  PASS  ' + name);
    } else {
        console.log('  FAIL  ' + name + (detail ? ' - ' + detail : ''));
        failures.push(name);
    }
}

const blankRoot = () => ({ nodeType: 1, childNodes: [], parentNode: null });

/* Case 1: a form that exists at mount, and its teardown. */
{
    const Comp = defineComponent({
        setup() {
            const element = ref(null);
            useImeSafeSubmit(element);

            return () => h('form', { ref: element });
        },
    });
    const app = renderer.createApp(Comp);
    app.mount(blankRoot());
    await nextTick();

    const form = created.at(-1);
    check('attaches when the form exists at mount', form.count() === 4, 'listeners=' + form.count());

    const event = form.dispatch('submit');
    check('a plain Enter is not suppressed', event.defaultPrevented === false);

    app.unmount();
    check('detaches on unmount', form.count() === 0, 'listeners=' + form.count());
}

/*
 * Case 2: the defect. The form does not exist at mount, which is the state of every write form
 * behind a v-if that starts false - the add/edit roster forms, the confirm form after a preview.
 */
{
    const render = ref(false);
    let holder = null;
    const Comp = defineComponent({
        setup() {
            const element = ref(null);
            holder = element;
            useImeSafeSubmit(element);

            return () => (render.value ? h('form', { ref: element }) : null);
        },
    });
    const app = renderer.createApp(Comp);
    app.mount(blankRoot());
    await nextTick();
    check('ref is null at mount (precondition)', holder.value === null);

    const before = created.length;
    render.value = true;
    await nextTick();
    await nextTick();

    const form = created.at(-1);
    check('the form appears only after the flip (precondition)', created.length > before);
    check('attaches to a form that appears AFTER mount', form.count() === 4, 'listeners=' + form.count());

    form.dispatch('compositionstart');
    const suppressed = form.dispatch('submit');
    check('a composing Enter on the late form is suppressed', suppressed.defaultPrevented === true);

    render.value = false;
    await nextTick();
    check('detaches when the form is removed', form.count() === 0, 'listeners=' + form.count());

    render.value = true;
    await nextTick();
    await nextTick();
    const again = created.at(-1);
    check('re-attaches on re-render without stacking', again.count() === 4, 'listeners=' + again.count());

    app.unmount();
}

console.log('');

if (failures.length > 0) {
    console.log('IME ATTACH: ' + failures.length + ' failed');
    process.exit(1);
}

console.log('IME ATTACH: all cases passed');
