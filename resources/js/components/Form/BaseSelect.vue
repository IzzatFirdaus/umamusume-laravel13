<script setup lang="ts">
import { computed } from 'vue';

interface Option {
    value: string | number;
    label: string;
    disabled?: boolean;
}

interface Props {
    /**
     * An array is a real value here: the control declares `multiple` and its `update:modelValue` emits
     * `string[]`, so a multi-select bound to a `number[]` filter (the support-card effect picker) is
     * the shape this component already supports. Excluding it from the input type rejected the very
     * binding the `multiple` prop exists for.
     */
    modelValue: string | number | string[] | number[] | null;
    /**
     * Optional because most call sites pass only `name`, and the two are the same value. A select
     * that omits both still needs a stable id for its label, so `name` is the fallback and `id` is
     * the override. Required-when-present: an `id` that is passed is used verbatim.
     *
     * `id`-or-`name`, not `id`-and-`name`: `selectId` below already falls back from one to the
     * other, and the template renders `:name="name"`, so a call site that passes only `id` renders
     * correctly today (no `name` attribute). Requiring `name` therefore rejected twenty-seven call
     * sites the component already supports, which is a type that is stricter than the component it
     * describes. At least one of the two is still required at the call site, because `labelId`
     * needs an anchor; that invariant is documented rather than enforced, since a union prop type
     * is not expressible in `defineProps<Props>()` without changing how Vue resolves the prop list.
     */
    id?: string;
    name?: string;
    label?: string;
    options: readonly Option[];
    placeholder?: string;
    hint?: string;
    title?: string;
    ariaLabel?: string;
    required?: boolean;
    /**
     * BO-010: draw the visible `*` beside the label. The native `required` attribute is the
     * enforcement and `aria-required` is the announcement; this marker is the sighted affordance,
     * so it is `aria-hidden` and opt-in rather than a second accessible name on every required
     * select in the tree.
     */
    showRequiredMarker?: boolean;
    disabled?: boolean;
    multiple?: boolean;
    ariaDescribedby?: string;
    labelId?: string;
    error?: string;
    /**
     * Renders the select's own ink muted while it holds the unset value, and strong once a value is
     * chosen. Opt-in rather than the default: several call sites use an empty string as a real
     * value (a filter's "all"), where muting would read as "nothing chosen" when something is. The
     * review queue's two verdict selects are the case it exists for: "Not set" is the quietest
     * thing in the row and a chosen verdict is not.
     */
    mutedWhenEmpty?: boolean;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    'update:modelValue': [value: string | number | string[] | null];
    blur: [event: FocusEvent];
    focus: [event: FocusEvent];
    // Re-emitted so a caller's `@change` works. The component binds its own `onChange` to the native
    // element, which swallowed the event: three call sites relied on `@change` to clear a dependent
    // field (`spark.target = ''` when a spark's Category changes) and none of them ever fired.
    change: [event: Event];
}>();

const selectId = props.id ?? props.name;
const labelId = props.labelId ?? `${selectId}-label`;
// The select's own ink is what a closed native select paints, so "is it set?" has to be answered
// here rather than on the `<option>`: Chromium ignores colour on an option in the closed control.
const inkClass = computed(() =>
    props.mutedWhenEmpty && (props.modelValue === null || props.modelValue === '')
        ? 'text-ink-muted'
        : 'text-ink-strong',
);
const describedBy = computed(() => {
    // When there's an error, return ONLY the error ID to match the old inline behavior
    // where aria-describedby was exactly the error ID (e.g., "error-targets_Speed"). The id is
    // `selectId` so a select addressed by `name` alone points at the alert this component renders.
    if (props.error) {
        return `${selectId}-error`;
    }
    return props.ariaDescribedby;
});

function onChange(event: Event): void {
    const target = event.target as HTMLSelectElement;
    if (props.multiple) {
        const values = Array.from(target.selectedOptions).map((opt) => opt.value);
        emit('update:modelValue', values);
    } else {
        emit('update:modelValue', target.value || null);
    }
    // Re-emit the native event so a caller's `@change` runs. Emitted AFTER the value update so a
    // handler sees the new `modelValue` and can clear what depended on the old one.
    emit('change', event);
}

function onBlur(event: FocusEvent): void {
    emit('blur', event);
}

function onFocus(event: FocusEvent): void {
    emit('focus', event);
}
</script>

<template>
    <div v-if="label" class="flex flex-col gap-1">
        <div class="flex items-center gap-1">
            <label :for="selectId" :id="`${selectId}-label`" class="text-sm font-medium text-ink">
                <span data-testid="base-select-label">{{ label }}</span>
            </label>
            <!-- BO-010: outside the label so the control's accessible name stays exactly the label
                 word; the native `required` attribute and `aria-required` carry the announcement. -->
            <span v-if="showRequiredMarker" class="text-risk" aria-hidden="true">*</span>
        </div>
        <select
            :id="selectId"
            :name="name"
            :title="title"
            :aria-label="ariaLabel"
            :aria-labelledby="ariaLabel ? undefined : `${selectId}-label`"
            :value="modelValue"
            :required="required"
            :aria-required="required"
            :disabled="disabled"
            :multiple="multiple"
            :aria-describedby="describedBy"
            :aria-invalid="error !== undefined"
            @change="onChange"
            @blur="onBlur"
            @focus="onFocus"
            :class="['mt-1 block w-full min-h-11 rounded-md border border-rule bg-raised px-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring transition-colors duration-150 ease-out disabled:bg-sunken disabled:text-ink-muted disabled:cursor-not-allowed', mutedWhenEmpty ? inkClass : 'text-ink']"
        >
            <option v-if="placeholder" value="" disabled selected>{{ placeholder }}</option>
            <option
                v-for="option in options"
                :key="option.value"
                :value="option.value"
                :disabled="option.disabled"
            >{{ option.label }}</option>
        </select>
    </div>
    <select
        v-else
        :id="selectId"
        :name="name"
        :title="title"
        :aria-label="ariaLabel"
        :value="modelValue"
        :required="required"
        :aria-required="required"
        :disabled="disabled"
        :multiple="multiple"
        :aria-describedby="describedBy"
        :aria-invalid="error !== undefined"
        @change="onChange"
        @blur="onBlur"
        @focus="onFocus"
        :class="['mt-1 block w-full min-h-11 rounded-md border border-rule bg-raised px-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring transition-colors duration-150 ease-out disabled:bg-sunken disabled:text-ink-muted disabled:cursor-not-allowed', mutedWhenEmpty ? inkClass : 'text-ink']"
    >
        <option v-if="placeholder" value="" disabled selected>{{ placeholder }}</option>
        <option
            v-for="option in options"
            :key="option.value"
            :value="option.value"
            :disabled="option.disabled"
        >{{ option.label }}</option>
    </select>
    <p v-if="hint" class="mt-1 text-sm text-ink-muted">{{ hint }}</p>
    <p v-if="error" :id="`${selectId}-error`" class="mt-1 text-sm text-risk" role="alert">{{ error }}</p>
</template>