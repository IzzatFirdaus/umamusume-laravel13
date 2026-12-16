<script setup lang="ts">
import { computed } from 'vue';

defineOptions({ inheritAttrs: false });

interface Props {
    modelValue: string | number | File | null;
    type?: 'text' | 'number' | 'email' | 'password' | 'search' | 'file';
    /**
     * `name`-or-`id`, matching the shape `BaseSelect` already documents: a field that carries an
     * `id` and no `name` is a real call site in this tree (the turn-edit form's eleven inputs, for
     * one), and the template renders `:name="name"`, so omitting it yields no `name` attribute.
     * The `name` attribute is what a native form submit would read, and no in-tree form relies on
     * it (every write goes through Inertia's `useForm`, which posts the JS object), so requiring it
     * here was a type stricter than the component's own behaviour.
     *
     * `id`-or-`name`, not `id`-and-`name`: `inputId` below already falls back from `id` to `name`,
     * and seventeen call sites pass only `name`. Requiring `id` rejected those the component
     * already supports. At least one of the two is still required at the call site because the
     * label's `for` and the error/hint ids need an anchor; that invariant is documented rather than
     * enforced, since a union prop type is not expressible in `defineProps<Props>()`.
     */
    id?: string;
    name?: string;
    label?: string;
    placeholder?: string;
    hint?: string;
    required?: boolean;
    disabled?: boolean;
    readonly?: boolean;
    min?: string | number;
    max?: string | number;
    step?: string | number;
    autocomplete?: string;
    /**
     * Text-correction and on-screen-keyboard hints (`forms` guide §3). All optional and omitted from
     * the DOM when undefined, so a call site opts in per field semantics: search inputs and codes get
     * them, prose keeps the platform defaults.
     */
    autocorrect?: 'on' | 'off';
    autocapitalize?: 'none' | 'off' | 'characters' | 'words' | 'sentences';
    spellcheck?: boolean;
    enterkeyhint?: 'enter' | 'done' | 'go' | 'next' | 'previous' | 'search' | 'send';
    inputmode?: 'none' | 'text' | 'decimal' | 'numeric' | 'tel' | 'search' | 'email' | 'url';
    accept?: string;
    ariaDescribedby?: string;
    ariaLabel?: string;
    title?: string;
    error?: string;
    list?: string;
    /** Extra classes for the control itself; the legacy call sites pass these as `value-class`. */
    valueClass?: string;
    /** Declared only so `v-model.number`'s modifiers never render as a DOM attribute. */
    modelModifiers?: Record<string, boolean>;
}

const props = withDefaults(defineProps<Props>(), {
    // Boolean props absent from a call site default to `false` under Vue's boolean casting, and a
    // `false` binding renders `spellcheck="false"` (enumerated attribute, so unlike `disabled` it is
    // not removed when false). An explicit `undefined` default keeps "absent" absent: only call
    // sites that opt in render any hint attribute.
    spellcheck: undefined,
});

const emit = defineEmits<{
    'update:modelValue': [value: string | number | File | null];
    blur: [event: FocusEvent];
    focus: [event: FocusEvent];
    change: [event: Event];
    keydown: [event: KeyboardEvent];
}>();

const inputId = props.id ?? props.name ?? '';
const describedBy = computed(() => {
    // When there's an error, return ONLY the error ID to match the old inline behavior
    // where aria-describedby was exactly the error ID (e.g., "error-targets_Speed").
    if (props.error) {
        return `error-${inputId.replace(/^field-/, '')}`;
    }
    const ids = [props.ariaDescribedby];
    if (props.hint) {
        ids.push(`hint-${inputId.replace(/^field-/, '')}`);
    }
    return ids.filter(Boolean).join(' ') || undefined;
});

function onInput(event: Event): void {
    const target = event.target as HTMLInputElement;
    if (props.type === 'file') {
        emit('update:modelValue', target.files?.[0] ?? null);
        emit('change', event);
    } else {
        let value: string | number = target.value;
        if (props.type === 'number' && value !== '') {
            value = Number(value);
        }
        emit('update:modelValue', value);
    }
}

function onChange(event: Event): void {
    // File inputs must omit the value binding entirely. Even undefined clears
    // the native selection on a disabled-state patch while the parent still holds the File.
    if (props.type === 'file') {
        emit('change', event);
    }
}

function onBlur(event: FocusEvent): void {
    emit('blur', event);
}

function onFocus(event: FocusEvent): void {
    emit('focus', event);
}

function onKeydown(event: KeyboardEvent): void {
    emit('keydown', event);
}
</script>

<template>
    <label v-if="label" :for="inputId" class="block text-sm font-medium text-ink">
        {{ label }}
<input
                :id="inputId"
                :type="type ?? 'text'"
                :name="name"
                :placeholder="placeholder"
                :required="required"
                :disabled="disabled"
                :readonly="readonly"
                :min="min"
                :max="max"
                :step="step"
                :autocomplete="autocomplete"
                :autocorrect="autocorrect"
                :autocapitalize="autocapitalize"
                :spellcheck="spellcheck"
                :enterkeyhint="enterkeyhint"
                :inputmode="inputmode"
                :accept="accept"
                :list="list"
                :aria-label="ariaLabel"
                :title="title"
                :aria-describedby="describedBy"
                :aria-invalid="error !== undefined"
                @input="onInput"
                @change="onChange"
                @blur="onBlur"
                @focus="onFocus"
                @keydown="onKeydown"
                v-bind="type === 'file' ? $attrs : { value: modelValue, ...$attrs }"
                :class="valueClass"
                class="mt-1 block w-full min-h-11 rounded-md border border-rule bg-raised px-2 text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring transition-colors duration-150 ease-out disabled:bg-sunken disabled:text-ink-muted disabled:cursor-not-allowed"
            />
    </label>
    <input
        v-else
        :id="inputId"
        :type="type ?? 'text'"
        :name="name"
        :placeholder="placeholder"
        :required="required"
        :disabled="disabled"
        :readonly="readonly"
        :min="min"
        :max="max"
        :step="step"
        :autocomplete="autocomplete"
        :autocorrect="autocorrect"
        :autocapitalize="autocapitalize"
        :spellcheck="spellcheck"
        :enterkeyhint="enterkeyhint"
        :inputmode="inputmode"
        :accept="accept"
        :list="list"
        :aria-label="ariaLabel"
        :title="title"
        :aria-describedby="describedBy"
        :aria-invalid="error !== undefined"
        @input="onInput"
        @change="onChange"
        @blur="onBlur"
        @focus="onFocus"
        @keydown="onKeydown"
        v-bind="type === 'file' ? $attrs : { value: modelValue, ...$attrs }"
        :class="valueClass"
        class="mt-1 block w-full min-h-11 rounded-md border border-rule bg-raised px-2 text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring transition-colors duration-150 ease-out disabled:bg-sunken disabled:text-ink-muted disabled:cursor-not-allowed"
    />
    <p v-if="hint" :id="`hint-${inputId.replace(/^field-/, '')}`" class="mt-1 text-sm text-ink-muted">{{ hint }}</p>
    <p v-if="error" :id="`error-${inputId.replace(/^field-/, '')}`" class="mt-1 text-sm text-risk" role="alert">{{ error }}</p>
</template>