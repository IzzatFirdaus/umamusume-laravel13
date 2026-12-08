<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    modelValue: boolean | string | number;
    id: string;
    /**
     * `id`-or-`name`, matching `BaseInput`/`BaseSelect`: the `name` attribute is what a native form
     * submit would read, and no in-tree form relies on it (every write goes through Inertia's
     * `useForm`), so requiring it rejected call sites the component already supports.
     */
    name?: string;
    label?: string;
    value?: string | number;
    hint?: string;
    required?: boolean;
    disabled?: boolean;
    ariaDescribedby?: string;
    /**
     * Overrides the accessible name while the visible `label` stays as written, matching
     * `BaseInput`/`BaseSelect`. Used where the same visible wording repeats once per slot and the
     * accessible name has to say which slot the control belongs to.
     */
    ariaLabel?: string;
    error?: string;
    /** Keeps the label as the control's accessible name while printing the row's own text once. */
    srOnlyLabel?: boolean;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    'update:modelValue': [value: boolean | string | number];
    blur: [event: FocusEvent];
    focus: [event: FocusEvent];
}>();

const checkboxId = props.id;
const describedBy = computed(() => {
    const ids = [props.ariaDescribedby];
    if (props.error) {
        ids.push(`${props.id}-error`);
    }
    return ids.filter(Boolean).join(' ') || undefined;
});

const isChecked = computed(() => {
    if (typeof props.modelValue === 'boolean') {
        return props.modelValue;
    }
    return props.modelValue === props.value;
});

function onChange(event: Event): void {
    const target = event.target as HTMLInputElement;
    if (props.value !== undefined) {
        emit('update:modelValue', target.checked ? props.value : false);
    } else {
        emit('update:modelValue', target.checked);
    }
}

function onBlur(event: FocusEvent): void {
    emit('blur', event);
}

function onFocus(event: FocusEvent): void {
    emit('focus', event);
}
</script>

<template>
    <label v-if="label" :for="checkboxId" class="inline-flex min-h-11 items-center gap-2 cursor-pointer">
        <input
            :id="checkboxId"
            type="checkbox"
            :name="name"
            :value="value"
            :checked="isChecked"
            :required="required"
            :disabled="disabled"
            :aria-describedby="describedBy"
            :aria-label="ariaLabel"
            :aria-invalid="error !== undefined"
            @change="onChange"
            @blur="onBlur"
            @focus="onFocus"
            class="size-6 rounded-md border-rule bg-raised text-chrome focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring transition-colors duration-150 ease-out disabled:opacity-60 disabled:cursor-not-allowed"
        />
        <span :class="srOnlyLabel ? 'sr-only' : 'font-medium text-ink'">{{ label }}</span>
    </label>
    <label v-else class="inline-flex min-h-11 items-center gap-2 cursor-pointer">
        <input
            :id="checkboxId"
            type="checkbox"
            :name="name"
            :value="value"
            :checked="isChecked"
            :required="required"
            :disabled="disabled"
            :aria-describedby="describedBy"
            :aria-label="ariaLabel"
            :aria-invalid="error !== undefined"
            @change="onChange"
            @blur="onBlur"
            @focus="onFocus"
            class="size-6 rounded-md border-rule bg-raised text-chrome focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring transition-colors duration-150 ease-out disabled:opacity-60 disabled:cursor-not-allowed"
        />
        <slot />
    </label>
    <p v-if="hint" class="mt-1 text-sm text-ink-muted">{{ hint }}</p>
    <p v-if="error" :id="`${checkboxId}-error`" class="mt-1 text-sm text-risk" role="alert">{{ error }}</p>
</template>