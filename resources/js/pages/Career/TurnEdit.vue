<script setup lang="ts">
/**
 * The turn-correction door (`C6b.2`, KI-144).
 *
 * The Cockpit used to host this form inside its `Career tools` disclosure. That disclosure was the
 * interim home for writes the retired record screen owned, and it cannot retire until each write
 * has a door of its own. This is the turn-correction one.
 *
 * The form PUTs to `runs.turns.update` — the route and validator that already own a turn's
 * columns — so the door adds a page and no write path. Validation feedback therefore lands where
 * it always did: `form.errors` from that request.
 */
import { computed, nextTick, ref, watch } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

import CareerLayout from '../../layouts/CareerLayout.vue';
import BaseInput from '../../components/Form/BaseInput.vue';
import StatBadge from '../../components/StatBadge.vue';
import BaseSelect from '../../components/Form/BaseSelect.vue';
import LinkButton from '../../components/Form/LinkButton.vue';
import PageHeader from '../../components/ui/PageHeader.vue';

const props = defineProps<{
    run: {
        id: number;
        trainee: string;
        trainee_ja: string | null;
        status: string;
        status_label: string;
        scenario_label: string;
        run_url: string;
    };
    turn: {
        id: number;
        turn: number;
        speed: number;
        stamina: number;
        power: number;
        guts: number;
        wit: number;
        sp: number | null;
        energy: number | null;
        energy_state: string;
        energy_band: string | null;
        fans: number | null;
        mood: string | null;
        condition: string | null;
    };
    update_url: string;
    timeline_url: string;
    energy_states: string[];
    moods: string[];
}>();

const str = (value: number | string | null): string => (value === null ? '' : String(value));

/** What this page is for, in one line, under the one `h1`. */
const lede = computed(() => `${props.run.trainee}'s recorded reading for turn ${props.turn.turn}.`);

const alertRef = ref<HTMLElement | null>(null);

const form = useForm({
    turn: String(props.turn.turn),
    speed: String(props.turn.speed),
    stamina: String(props.turn.stamina),
    power: String(props.turn.power),
    guts: String(props.turn.guts),
    wit: String(props.turn.wit),
    sp: str(props.turn.sp),
    energy: str(props.turn.energy),
    energy_state: props.turn.energy_state,
    energy_band: props.turn.energy_band ?? '',
    fans: str(props.turn.fans),
    mood: props.turn.mood ?? '',
    condition: props.turn.condition ?? '',
});

/*
 * R2-16, carried across from the Cockpit form this replaces: the band travels with the state that
 * names it. A state of `exact` keeps no band, and any state but `band` clears it, so a correction
 * that switches the state to `unknown` cannot leave the old band on the row for the next reader to
 * take as a reading nobody made.
 */
watch(
    () => form.energy_state,
    (state: string) => {
        if (state !== 'exact') {
            form.energy = '';
        }

        if (state !== 'band') {
            form.energy_band = '';
        }
    },
);

/**
 * An empty field is "not recorded" and `0` is a real reading, so the two stay apart rather than
 * being collapsed by `Number('')`. The five stats are required by the request, so they always
 * travel as numbers; the rest travel as `null` when the Trainer cleared them.
 */
// A correction appends a revision. The redirect can still display the superseded row.
const outcome = ref<'editing' | 'uncertain' | 'accepted'>('editing');
const focusAlert = () => void nextTick(() => alertRef.value?.focus());
const interrupted = (): false => {
    outcome.value = 'uncertain';
    focusAlert();
    return false;
};

const submit = (): void => {
    if (form.processing || outcome.value !== 'editing') return;
    const run = props.run.id;
    const { id, turn } = props.turn;
    const expected = 'Turn ' + turn + ' updated.';
    form.clearErrors();
    form
        .transform((data) => ({
            ...data,
            sp: data.sp === '' ? null : Number(data.sp),
            energy: data.energy === '' ? null : Number(data.energy),
            energy_band: data.energy_band === '' ? null : data.energy_band,
            fans: data.fans === '' ? null : Number(data.fans),
            mood: data.mood === '' ? null : data.mood,
            condition: data.condition === '' ? null : data.condition,
        }))
        .put(props.update_url, {
            preserveScroll: true,
            onBeforeUpdate: page => {
                const data = page.props as unknown as typeof props;
                const editor = page.component === 'Career/TurnEdit';
                const matches = data.run?.id === run && (editor
                    ? data.turn?.id === id && data.turn?.turn === turn
                    : page.component === 'Career/Cockpit');
                if (!matches || page.props.flash?.error || Object.keys(page.props.errors ?? {}).length
                    || page.props.flash?.status !== expected) {
                    page.props.flash = { ...page.props.flash, status: editor ? null : 'Correction not confirmed. Check Career Timeline.' };
                }
            },
            onSuccess: page => {
                if (page.props.flash?.status === expected) outcome.value = 'accepted';
                else interrupted();
            },
            onError: focusAlert,
            onCancel: interrupted,
            onNetworkError: interrupted,
            onHttpException: interrupted,
        });
};
</script>

<template>
    <CareerLayout
        :trainee="props.run.trainee"
        :trainee-ja="props.run.trainee_ja"
        :scenario-label="props.run.scenario_label"
        :status-label="props.run.status_label"
        :status="props.run.status"
        :position="null"
        :run-url="props.run.run_url"
        current="cockpit"
    >
        <Head :title="`Turn ${props.turn.turn}: ${props.run.trainee}`" />

        <!-- Page-load status (AUD-20261102-009 F-01): the screen's only previous announcement was the
             post-save "Saved.", so arriving on the page said nothing about whose turn this is. -->
        <p role="status" class="sr-only">Correcting turn {{ props.turn.turn }} of {{ props.run.trainee }}'s career.</p>

        <template #head>
            <PageHeader eyebrow="Correct turn" :title="`Turn ${props.turn.turn}`" :description="lede">
                <template #actions>
                    <LinkButton :href="props.run.run_url" variant="secondary" size="sm">
                        Back to Cockpit
                    </LinkButton>
                </template>
            </PageHeader>
        </template>

        <section aria-labelledby="turn-edit-heading" class="card mt-4">
            <h2 id="turn-edit-heading" class="text-lg font-semibold text-ink-strong">
                Correct turn {{ props.turn.turn }} by hand
            </h2>
            <p class="sub">
                Every field of the turn the app is reading. It writes on submit and shows no preview,
                so use it to fix a mistyped reading rather than to log a new turn.
            </p>

            <div
                v-if="form.hasErrors || outcome === 'uncertain'"
                ref="alertRef"
                role="alert"
                tabindex="-1"
                class="mt-3 rounded-md border border-risk bg-raised p-3 text-sm text-risk"
            >
                <p v-if="outcome === 'uncertain'">Correction not confirmed. Check Career Timeline before correcting the latest reading.</p>
                <p v-else class="font-semibold">The correction was not saved.</p>
                <ul class="mt-1 list-disc pl-5">
                    <li v-for="(message, key) in form.errors" :key="key">{{ message }}</li>
                </ul>
            </div>

            <form class="mt-3 grid grid-cols-2 gap-3 text-sm @4xl:grid-cols-3" @submit.prevent="submit">
                <fieldset class="contents" :disabled="form.processing || outcome !== 'editing'">
                <BaseInput id="turn" v-model="form.turn" type="number" label="Turn" min="1" />
                <div class="flex flex-col gap-1">
                    <StatBadge stat="speed" variant="plain" />
                    <BaseInput id="speed" v-model="form.speed" type="number" label="Speed" min="0" />
                </div>
                <div class="flex flex-col gap-1">
                    <StatBadge stat="stamina" variant="plain" />
                    <BaseInput id="stamina" v-model="form.stamina" type="number" label="Stamina" min="0" />
                </div>
                <div class="flex flex-col gap-1">
                    <StatBadge stat="power" variant="plain" />
                    <BaseInput id="power" v-model="form.power" type="number" label="Power" min="0" />
                </div>
                <div class="flex flex-col gap-1">
                    <StatBadge stat="guts" variant="plain" />
                    <BaseInput id="guts" v-model="form.guts" type="number" label="Guts" min="0" />
                </div>
                <div class="flex flex-col gap-1">
                    <StatBadge stat="wit" variant="plain" />
                    <BaseInput id="wit" v-model="form.wit" type="number" label="Wit" min="0" />
                </div>
                <BaseInput id="sp" v-model="form.sp" type="number" label="Skill points" min="0" />
                <BaseInput id="energy" v-model="form.energy" type="number" label="Energy" min="0" />
                <BaseSelect
                    id="energy_state"
                    v-model="form.energy_state"
                    label="Energy state"
                    :options="props.energy_states.map(state => ({ value: state, label: state }))"
                />
                <BaseInput id="energy_band" v-model="form.energy_band" label="Energy band" />
                <BaseInput id="fans" v-model="form.fans" type="number" label="Fans" min="0" />
                <BaseSelect
                    id="mood"
                    v-model="form.mood"
                    label="Mood"
                    :options="[{ value: '', label: 'Not recorded' }, ...props.moods.map(mood => ({ value: mood, label: mood }))]"
                />
                <BaseInput id="condition" v-model="form.condition" label="Condition" />

                </fieldset>
                <div class="col-span-2 flex flex-wrap items-center gap-3 @4xl:col-span-3">
                    <button
                        type="submit"
                        class="inline-flex min-h-11 items-center rounded-full border-2 border-rule px-4 font-bold text-ink-strong disabled:opacity-60"
                        :disabled="form.processing || outcome !== 'editing'"
                    >
                        {{ form.processing ? 'Saving…' : 'Save correction' }}
                    </button>
                    <LinkButton :href="props.timeline_url" variant="secondary" size="sm">
                        Career Timeline
                    </LinkButton>
                    <p v-if="outcome === 'accepted'" role="status" class="text-sm text-ink-muted">Correction accepted. Open Career Timeline for the latest reading before editing again.</p>
                </div>
            </form>
        </section>
    </CareerLayout>
</template>
