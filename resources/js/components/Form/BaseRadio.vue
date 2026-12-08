<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    modelValue: string | number | null;
    id: string;
    name: string;
    label?: string;
    value: string | number;
    hint?: string;
    required?: boolean;
    disabled?: boolean;
    ariaDisabled?: boolean;
    ariaDescribedby?: string;
    error?: string;
    title?: string;
    hintId?: string;
    /** Draws the option as its own bordered tile, the way preferences.html renders each choice. */
    card?: boolean;
    /**
     * An accepted semantic colour rendered as a small swatch beside the name. Opt-in: the accent
     * tiles use it, and no other card-mode consumer changes shape or colour because it is absent.
     * The swatch is decorative — the label and the checked rule carry the state (UX-R02, UX-R07).
     */
    swatch?: string;
    /**
     * A small CSS-only schematic of the composition the option selects. Opt-in like `swatch`: the
     * Layout width card uses it so the three words carry a shape, and no other consumer changes.
     * Purely decorative — the label and hint state the meaning, and the schematic is aria-hidden.
     */
    schematic?: 'compact' | 'standard' | 'wide';
}

const props = defineProps<Props>();

const emit = defineEmits<{
    'update:modelValue': [value: string | number];
    blur: [event: FocusEvent];
    focus: [event: FocusEvent];
}>();

const radioId = props.id;
const describedBy = computed(() => {
    const ids = [props.ariaDescribedby];
    if (props.error) {
        ids.push(`${props.id}-error`);
    }
    return ids.filter(Boolean).join(' ') || undefined;
});

const isChecked = computed(() => props.modelValue === props.value);

function onChange(event: Event): void {
    const target = event.target as HTMLInputElement;
    if (target.checked) {
        emit('update:modelValue', props.value);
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
    <!-- Card mode (preferences.html:78-98): the whole tile is the label, the caption sits under the
         name, and the checked tile is marked by its rule rather than by colour alone. -->
    <label
        v-if="card"
        :for="radioId"
        class="flex min-h-11 cursor-pointer items-start gap-2.5 rounded-md border px-3 py-2.5"
        :class="[
            isChecked ? 'border-pick-line bg-raised' : 'border-rule-soft',
            disabled ? 'cursor-not-allowed opacity-60' : '',
        ]"
    >
        <input
            :id="radioId"
            type="radio"
            :name="name"
            :value="value"
            :checked="isChecked"
            :required="required"
            :disabled="disabled"
            :aria-disabled="ariaDisabled"
            :aria-describedby="describedBy"
            :aria-invalid="error !== undefined"
            :title="title"
            @change="onChange"
            @blur="onBlur"
            @focus="onFocus"
            class="mt-0.5 size-4 shrink-0 rounded-full border-rule bg-raised text-chrome focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring disabled:cursor-not-allowed"
        />
        <span class="min-w-0">
            <span class="flex items-center gap-1.5">
                <span
                    v-if="swatch"
                    aria-hidden="true"
                    data-radio-swatch
                    class="size-2.5 shrink-0 rounded-full border border-rule-soft"
                    :style="{ backgroundColor: swatch }"
                ></span>
                <span class="block text-[13px] font-extrabold text-ink-strong">{{ label }}</span>
            </span>
            <span
                v-if="schematic"
                aria-hidden="true"
                data-radio-schematic
                class="mt-1.5 flex gap-0.5"
                :class="schematic === 'compact' ? 'flex-col' : 'items-stretch'"
            >
                <template v-if="schematic === 'compact'">
                    <span v-for="n in 3" :key="n" class="block h-1.5 w-full rounded-sm bg-rule-soft"></span>
                </template>
                <template v-else-if="schematic === 'standard'">
                    <span class="flex-1 space-y-0.5">
                        <span class="block h-1.5 w-full rounded-sm bg-rule-soft"></span>
                        <span class="block h-1.5 w-full rounded-sm bg-rule-soft"></span>
                    </span>
                    <span class="flex-1 space-y-0.5">
                        <span class="block h-1.5 w-full rounded-sm bg-rule-soft"></span>
                        <span class="block h-1.5 w-full rounded-sm bg-rule-soft"></span>
                    </span>
                </template>
                <template v-else>
                    <span class="w-1/3 space-y-0.5">
                        <span class="block h-1.5 w-full rounded-sm bg-rule-soft"></span>
                        <span class="block h-1.5 w-full rounded-sm bg-rule-soft"></span>
                    </span>
                    <span class="w-2/3 space-y-0.5">
                        <span class="block h-1.5 w-full rounded-sm bg-rule-soft"></span>
                        <span class="block h-1.5 w-full rounded-sm bg-rule-soft"></span>
                    </span>
                </template>
            </span>
            <span v-if="hint" class="mt-0.5 block text-[11.5px] text-ink-muted">{{ hint }}</span>
            <span v-if="error" :id="`${radioId}-error`" class="mt-0.5 block text-[11.5px] text-risk" role="alert">{{ error }}</span>
        </span>
    </label>
    <label v-else-if="label" :for="radioId" class="inline-flex min-h-11 items-center gap-2 cursor-pointer">
        <input
            :id="radioId"
            type="radio"
            :name="name"
            :value="value"
            :checked="isChecked"
            :required="required"
            :disabled="disabled"
            :aria-disabled="ariaDisabled"
            :aria-describedby="describedBy"
            :aria-invalid="error !== undefined"
            :title="title"
            @change="onChange"
            @blur="onBlur"
            @focus="onFocus"
            class="size-5 rounded-full border-rule bg-raised text-chrome focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring transition-colors duration-150 ease-out disabled:opacity-60 disabled:cursor-not-allowed"
        />
        <span class="font-medium text-ink">{{ label }}</span>
    </label>
    <label v-else class="inline-flex min-h-11 items-center gap-2 cursor-pointer">
        <input
            :id="radioId"
            type="radio"
            :name="name"
            :value="value"
            :checked="isChecked"
            :required="required"
            :disabled="disabled"
            :aria-disabled="ariaDisabled"
            :aria-describedby="describedBy"
            :aria-invalid="error !== undefined"
            :title="title"
            @change="onChange"
            @blur="onBlur"
            @focus="onFocus"
            class="size-5 rounded-full border-rule bg-raised text-chrome focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring transition-colors duration-150 ease-out disabled:opacity-60 disabled:cursor-not-allowed"
        />
        <slot />
    </label>
    <p v-if="hint && !card" :id="hintId" class="mt-1 text-sm text-ink-muted">{{ hint }}</p>
    <p v-if="error && !card" :id="`${radioId}-error`" class="mt-1 text-sm text-risk" role="alert">{{ error }}</p>
</template>