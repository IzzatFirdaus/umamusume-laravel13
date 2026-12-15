<script setup lang="ts">
import AppLayout from '../../../layouts/AppLayout.vue';
import PageHeader from '../../../components/ui/PageHeader.vue';
import StatBadge from '../../../components/StatBadge.vue';
import { BaseButton, BaseCheckbox, BaseInput, BaseSelect, BaseTextarea } from '../../../components/Form';
import Combobox from '../../../components/ui/Combobox.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { useImeSafeSubmit } from '../../../composables/useImeSafeSubmit';
import { computed, nextTick, reactive, ref } from 'vue';

/*
 * The snapshot form. One pass, not a wizard: a Trainer holding a client partway through a career
 * reads it top to bottom once, and the run that comes out of it stands where the client says.
 *
 * What this form does not collect is deliberate. A run's Legacy and its support deck already have one
 * write path each - the Legacy Lab and the Support deck screens - and re-entering them here would
 * give the same fact two writers, which is the shape the remediation's D9 spent a slice removing. So
 * those two sections link to the surfaces that own the write instead of repeating it.
 *
 * Every state field carries a confidence, and the three are distinct on purpose: a number the Trainer
 * typed is Known, ticking "I don't know this value" is Unknown, and leaving it blank without ticking
 * is Not provided. The review screen reads those three back as three different sentences.
 *
 * The submit opens the review rather than the commit: this form's data is read back and confirmed
 * before anything is written.
 */
const props = defineProps<{
    /*
     * N3.31 / TD-07: the searchable trainee picker's own roster, which the controller has shipped
     * since the create screen grew one (`SnapshotController`'s `'roster' => comboboxRoster()`). It was
     * never declared here, so the payload arrived and nothing rendered it, and the Trainee field
     * stayed a native select over the whole roster.
     *
     * Only the trainee half is read. `TraineeCombobox` is the wrong control for this form: its
     * committed label is always "Trainee · Card", and the create screen needs that because it stores
     * `character_card_id`. A snapshot names the trainee the client is mid-career with and stores
     * `umamusume_id` alone, so showing a costume here would promise a field the form does not write.
     */
    roster: {
        umamusumeId: number;
        trainee: string;
        traineeJa: string | null;
        cards: { selectionId: number; sourceCardId: number; title: string; titleKey: string; releaseDate: string; debut: boolean; cardless?: boolean }[];
    }[];
    scenarios: Record<string, string>;
    years: { value: number; label: string }[];
    phases: { value: string; label: string }[];
    review: string;
    /**
     * N3.32: the readable position for every year/month/half these three selects can produce, keyed
     * `<year>:<month>:<phase>` by `SnapshotController::positionLabels()`. The server owns the
     * calendar (`CareerCalendar`/`CareerPositionLabel`), so this page looks its selection up and
     * never derives a turn of its own.
     */
    position_labels: Record<string, string>;
    /** The payload the review screen confirmed, so Back re-hydrates this form. Null on a first visit. */
    draft?: Record<string, unknown> | null;
}>();

type StateField = 'speed' | 'stamina' | 'power' | 'guts' | 'wit' | 'energy' | 'fans' | 'skill_points';

/** The five stat keys StatBadge accepts — the subset of StateField that names a discipline. */
type StatBadgeStat = 'speed' | 'stamina' | 'power' | 'guts' | 'wit';

const STAT_FIELDS: { key: StateField; label: string }[] = [
    { key: 'speed', label: 'Speed' },
    { key: 'stamina', label: 'Stamina' },
    { key: 'power', label: 'Power' },
    { key: 'guts', label: 'Guts' },
    { key: 'wit', label: 'Wit' },
];

const META_FIELDS: { key: StateField; label: string }[] = [
    { key: 'energy', label: 'Energy' },
    { key: 'fans', label: 'Fans' },
    { key: 'skill_points', label: 'Skill Points' },
];

// The draft the review screen parked, read as a string per field: the inputs are text controls and a
// number that arrives as `5` must still render as `5`. An absent draft is a first visit and every
// field opens empty.
const seeded = (key: string): string => {
    const value = (props.draft ?? {})[key];

    return value === null || value === undefined ? '' : String(value);
};

/*
 * TD-07 / N3.31: the roster as the shared combobox's option shape, trainee-level only. The Japanese
 * name rides as `sublabel` with its own `lang` so a reader announces it in Japanese rather than
 * reading kana with an English voice — the convention `ComboboxOption` exists to carry.
 *
 * The value is the stored `umamusume_id` as a string, which is what the form field already holds and
 * what the draft's read-back compares against.
 */
const traineeOptions = computed(() =>
    props.roster.map((row) => ({
        value: String(row.umamusumeId),
        label: row.trainee,
        ...(row.traineeJa === null ? {} : { sublabel: row.traineeJa, lang: 'ja' }),
    })),
);

/*
 * IME-safe submission. This form writes a career snapshot and carries a free-text notes field, so a
 * composing Enter — accepting an IME candidate — would submit the snapshot before the Trainer finished
 * writing it. `useImeSafeSubmit` only cancels a submit while a composition is open; a genuine Enter
 * afterwards is unaffected.
 */
const setupForm = ref<HTMLFormElement | null>(null);
useImeSafeSubmit(setupForm);

const form = useForm({
    umamusume_id: seeded('umamusume_id'),
    scenario: seeded('scenario'),
    career_year: seeded('career_year'),
    career_month: seeded('career_month'),
    career_phase: seeded('career_phase'),
    // U-03 / R8 (E-04): the two identity facts `RunSettings` already edits, collected here so a Trainer
    // entering a snapshot never has to save it and then go and find them on another screen.
    trainee_rarity: seeded('trainee_rarity'),
    potential_level: seeded('potential_level'),
    speed: seeded('speed'),
    stamina: seeded('stamina'),
    power: seeded('power'),
    guts: seeded('guts'),
    wit: seeded('wit'),
    energy: seeded('energy'),
    fans: seeded('fans'),
    skill_points: seeded('skill_points'),
    notes: seeded('notes'),
});

/*
 * N3.32: what the Year/Month/Half selection currently names, read from the server's own table rather
 * than computed here — the review prints the same sentence for the same selection because both read
 * `CareerCalendar`/`CareerPositionLabel`'s derivation, and a turn formula in this page would be the
 * second one. A selection missing any of the three has no key, so it reads as `null` and the
 * readout states the absence: half a selection names no position, and inventing one here would put a
 * place the Trainer never chose in front of the run it is saved to.
 */
const positionReadout = computed<string | null>(() => {
    const { career_year, career_month, career_phase } = form;

    if (career_year === '' || career_month === '' || career_phase === '') {
        return null;
    }

    return props.position_labels[`${career_year}:${career_month}:${career_phase}`] ?? null;
});

const unknown = reactive<Record<StateField, boolean>>({
    speed: false,
    stamina: false,
    power: false,
    guts: false,
    wit: false,
    energy: false,
    fans: false,
    skill_points: false,
});

// The parked payload carries the per-field states as well as the values, so Back restores the
// "Unknown" toggles rather than only the text the Trainer typed.
for (const key of Object.keys(unknown) as StateField[]) {
    unknown[key] = (props.draft?.field_states as Record<string, string> | undefined)?.[key] === 'unknown';
}

const toggleUnknown = (field: StateField, checked: boolean | string | number): void => {
    unknown[field] = checked === true;

    if (checked) {
        form[field] = '';
    }
};

const fieldStates = computed<Record<string, string>>(() => {
    const states: Record<string, string> = {};

    for (const { key } of [...STAT_FIELDS, ...META_FIELDS]) {
        if (unknown[key]) {
            states[key] = 'unknown';
        } else {
            states[key] = form[key] === '' || form[key] === null ? 'not_provided' : 'known';
        }
    }

    return states;
});

const alertRef = ref<HTMLElement | null>(null);
const uncertain = ref(false);
const focusAlert = () => void nextTick(() => alertRef.value?.focus());
const interrupted = (): false => {
    uncertain.value = true;
    focusAlert();
    return false;
};

const submit = (): void => {
    if (form.processing) return;
    form.clearErrors();
    uncertain.value = false;
    // A POST, not a GET: the notes field takes 5000 characters, and a query string would carry them
    // into the address bar, the browser history and every request log between here and the review
    // (AUD-20261102-008 F-01).
    const submitted = { ...form.data(), field_states: fieldStates.value };
    form.transform((data) => ({ ...data, field_states: fieldStates.value }))
        .post(props.review, {
            preserveScroll: true,
            onBeforeUpdate: page => {
                // Laravel trims text and converts blank fields to null. Zero remains a reading.
                const normalized = (value: unknown) => String(value ?? '').trim();
                const returned = page.props.payload as Record<string, unknown> | undefined;
                const states = returned?.field_states as Record<string, unknown> | undefined;
                const matches = page.component === 'Career/Snapshot/Review' && page.props.has_draft === true
                    && !page.props.flash?.error && !Object.keys(page.props.errors ?? {}).length
                    && Object.entries(submitted).every(([key, value]) => key === 'field_states'
                        ? Object.entries(submitted.field_states).every(([field, state]) => states?.[field] === state)
                        : normalized(returned?.[key]) === normalized(value));
                if (page.component === 'Career/Snapshot/Review' && !matches) page.props.has_draft = false;
                if (page.component !== 'Career/Snapshot/Setup' && !matches) {
                    page.props.flash = { ...page.props.flash, status: 'Review not confirmed. Return to setup and check your entries.' };
                } else if (page.props.flash?.status === 'Snapshot recorded.') {
                    page.props.flash = { ...page.props.flash, status: null };
                }
            },
            onSuccess: page => {
                if (page.component !== 'Career/Snapshot/Review' || page.props.has_draft !== true) interrupted();
            },
            onError: focusAlert,
            onCancel: interrupted,
            onNetworkError: interrupted,
            onHttpException: interrupted,
        });
};

/*
 * Every position refusal, not just the first truthy one: a submit that leaves year, month and half
 * all unanswered must name all three, or the or-chain hides two of the three failures
 * (AUD-20261102-008 F-02).
 *
 * The refusal arrives as a redirect back to this screen, which remounts the page and leaves the
 * local `useForm` bag empty; the shared page props are where the server's bag lands, so both are
 * read. Without this the block rendered nothing at all after a refused submit.
 */
const page = usePage();

const positionErrors = computed<string[]>(() => {
    const shared = (page.props.errors ?? {}) as Record<string, string>;

    return [shared.career_year ?? form.errors.career_year, shared.career_month ?? form.errors.career_month, shared.career_phase ?? form.errors.career_phase].filter(
        (message): message is string => typeof message === 'string' && message !== '',
    );
});
</script>

<template>
    <AppLayout>
        <Head title="Record an existing career" />
        <!-- The HFW's head band (`career-snapshot-setup.html:55-66`): an eyebrow, the title and its
             lede, and the pair of actions to the right. PageHeader draws the band inside the shell's
             banner, so the page keeps one `h1` and the actions sit where the wireframe puts them
             instead of only at the foot of the form. -->
        <template #head>
            <PageHeader
                eyebrow="Snapshot"
                title="Record an existing career"
                description="Enter what your client shows right now. The position becomes the run's own position, and a field you leave empty is recorded as not provided rather than guessed at. You will read the snapshot back before it is written."
            >
                <template #actions>
                    <Link
                        href="/career/snapshot"
                        class="inline-flex min-h-11 items-center justify-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:bg-panel"
                    >
                        Back
                    </Link>
                    <BaseButton type="submit" form="snapshot-form" variant="primary" :disabled="form.processing">
                        {{ form.processing ? 'Reading back…' : 'Review snapshot' }}
                    </BaseButton>
                </template>
            </PageHeader>
        </template>

        <!-- The wireframe's three-step readout (`career-snapshot-setup.html:68-72`). It is a status
             readout, not a second wizard: the keybox says this form is one pass, so the chips say
             which door the Trainer came through and nothing is clickable. -->
        <nav aria-label="Snapshot steps" class="stepper mb-4" role="list">
            <span class="step is-empty" role="listitem"><span class="n" aria-hidden="true">1</span>Entry</span>
            <span class="step" role="listitem" aria-current="step"><span class="n" aria-hidden="true">2</span>Setup</span>
            <span class="step is-empty" role="listitem"><span class="n" aria-hidden="true">3</span>Review</span>
        </nav>

        <div v-if="uncertain || form.hasErrors" ref="alertRef" role="alert" tabindex="-1"
            class="mb-4 max-w-3xl rounded-md border border-risk bg-raised p-3 text-sm text-risk">
            <p v-if="uncertain">Review not confirmed. Your entries are still here. Check them and choose Review snapshot again.</p>
            <ul v-else class="list-disc pl-5">
                <li v-for="(message, key) in form.errors" :key="key">{{ message }}</li>
            </ul>
        </div>
        <p v-if="form.processing" role="status" class="text-sm text-ink-muted">Reading the snapshot back…</p>
        <form :inert="form.processing" id="snapshot-form" ref="setupForm" class="max-w-3xl space-y-6" @submit.prevent="submit">
            <section aria-labelledby="snapshot-scenario-heading" class="card">
                <h2 id="snapshot-scenario-heading">Scenario</h2>
                <BaseSelect
                  v-model="form.scenario"
                  name="scenario"
                  label="Scenario *"
                  :options="[{ value: '', label: 'Choose a scenario' }, ...Object.keys(props.scenarios).map(key => ({ value: key, label: props.scenarios[key] }))]"
                  required
                  :error="form.errors.scenario"
                />
            </section>

            <section aria-labelledby="snapshot-trainee-heading" class="card">
                <h2 id="snapshot-trainee-heading">Trainee</h2>
                <!-- TD-07 / N3.31: the shared searchable control, not a native select over the whole
                     roster. Its accessible name begins with the same word the visible label prints, so
                     speech input still lands here (WCAG 2.5.3). -->
                <!-- BO-010, all three channels as `BaseSelect` carried them: `name` so the field posts
                     under its own key, `required` for the `aria-required` announcement, and
                     `showRequiredMarker` for the visible `*`. `label` is the plain field name, so the
                     accessible name reads "Trainee" and a speech-input user can say the word on screen
                     (WCAG 2.5.3). Putting the asterisk in `label` instead — as an earlier attempt here
                     did — left it invisible, because `label` reaches only `:aria-label`, and announced
                     it as "Trainee star". -->
                <Combobox
                  id="snapshot-umamusume_id"
                  name="umamusume_id"
                  :model-value="form.umamusume_id"
                  :options="traineeOptions"
                  label="Trainee"
                  placeholder="Trainee name"
                  required
                  show-required-marker
                  :described-by="form.errors.umamusume_id ? 'snapshot-umamusume_id-error' : undefined"
                  @update:model-value="(value) => (form.umamusume_id = value === null ? '' : String(value))"
                />
                <p v-if="form.errors.umamusume_id" id="snapshot-umamusume_id-error" role="alert" class="mt-1 text-xs font-semibold text-risk">{{ form.errors.umamusume_id }}</p>
                <!-- U-03 / R8 (E-04): the card's rarity and Potential Level, both printed by the client's
                     own trainee panel. They are the run's, not the catalogue card's, because a trained
                     copy can be awakened past what the collection screen shows. Bound to the validator's
                     own range (★1-★3, 1-5) so the form cannot offer what the request would refuse. -->
                <div class="mt-3 grid gap-3 g-3">
                    <BaseSelect
                      v-model="form.trainee_rarity"
                      name="trainee_rarity"
                      label="Rarity"
                      :options="[
                        { value: '', label: 'Not stated' },
                        { value: '1', label: '★1' },
                        { value: '2', label: '★2' },
                        { value: '3', label: '★3' },
                      ]"
                      :error="form.errors.trainee_rarity"
                    />
                    <BaseInput
                      v-model="form.potential_level"
                      name="potential_level"
                      label="Potential Level"
                      type="number"
                      min="1"
                      max="5"
                      :error="form.errors.potential_level"
                    />
                </div>
            </section>

            <section aria-labelledby="snapshot-position-heading" class="card">
                <h2 id="snapshot-position-heading">Career position</h2>
                <p class="mt-1 text-xs text-ink-muted">
                    Where the career stands, as the client spells it. This run starts from here; it does
                    not start from turn 1.
                </p>
                <div class="mt-3 grid gap-3 g-3">
                    <BaseSelect
                      v-model="form.career_year"
                      name="career_year"
                      label="Year *"
                      :options="[{ value: '', label: 'Year' }, ...props.years.map(year => ({ value: String(year.value), label: year.label }))]"
                      required
                      :error="form.errors.career_year"
                    />
                    <BaseSelect
                      v-model="form.career_month"
                      name="career_month"
                      label="Month *"
                      :options="[{ value: '', label: 'Month' }, ...Array.from({ length: 12 }, (_, month) => ({ value: String(month + 1), label: String(month + 1) }))]"
                      required
                      :error="form.errors.career_month"
                    />
                    <BaseSelect
                      v-model="form.career_phase"
                      name="career_phase"
                      label="Half *"
                      :options="[{ value: '', label: 'Half' }, ...props.phases.map(phase => ({ value: phase.value, label: phase.label }))]"
                      required
                      :error="form.errors.career_phase"
                    />
                </div>
                <!-- N3.32: the selection read back in the client's words, from the server's table. It
                     is a readout, not a control: nothing here is clickable and the three selects stay the
                     only writers. Absence is stated rather than filled, so a half-made selection cannot
                     look like a position. -->
                <p class="mt-2 text-sm" data-position-readout>
                    <span v-if="positionReadout !== null" class="font-medium text-ink-strong">Position: {{ positionReadout }}</span>
                    <span v-else class="text-ink-muted">Choose a year, month and half to see where this run stands.</span>
                </p>
                <ul v-if="positionErrors.length > 0" class="mt-2 space-y-1 text-xs text-risk">
                    <li v-for="(message, index) in positionErrors" :key="index">{{ message }}</li>
                </ul>
            </section>

            <section aria-labelledby="snapshot-state-heading" class="card">
                <h2 id="snapshot-state-heading">Current state</h2>
                <p class="mt-1 text-xs text-ink-muted">
                    The numbers the client shows now. Type a number when you have read it, tick "I don't
                    know this value" when the client does not show it, or leave it blank when you have not
                    filled it in. The review says which of the three each field is.
                </p>
                <div class="mt-3 grid grid-cols-2 gap-3 @3xl:grid-cols-3 @5xl:grid-cols-5">
                    <!-- One label per control: a wrapper label here made the number input's accessible
                         name the whole block ("Speed I don't know this value") and left the checkbox
                         unnamed. Each control now owns its label text. -->
                    <div v-for="field in STAT_FIELDS" :key="field.key" class="flex flex-col gap-1">
                        <!-- The badge names the stat visually; BaseInput's own :label keeps the
                             accessible name. Not required: these fields have the "I don't know"
                             escape, so no asterisk here. The cast narrows StateField to the five
                             stat keys — the loop iterates STAT_FIELDS, whose keys are exactly those. -->
                        <StatBadge :stat="field.key as StatBadgeStat" variant="plain" />
                        <BaseInput
                            :id="`snapshot-${field.key}`"
                            v-model.number="form[field.key]"
                            type="number"
                            :name="field.key"
                            min="0"
                            :disabled="unknown[field.key]"
                            :error="form.errors[field.key]"
                            :label="field.label"
                        />
                        <BaseCheckbox
                            :id="`snapshot-unknown-${field.key}`"
                            :model-value="unknown[field.key]"
                            :aria-describedby="`snapshot-${field.key}`"
                            @update:model-value="(v) => toggleUnknown(field.key, v)"
                            label="I don't know this value"
                            :disabled="form.errors[field.key] !== undefined"
                        />
                    </div>
                </div>
                <div class="mt-3 grid gap-3 g-3">
                    <div v-for="field in META_FIELDS" :key="field.key" class="flex flex-col gap-1">
                        <BaseInput
                            :id="`snapshot-${field.key}`"
                            v-model.number="form[field.key]"
                            type="number"
                            :name="field.key"
                            min="0"
                            :disabled="unknown[field.key]"
                            :error="form.errors[field.key]"
                            :label="field.label"
                        />
                        <BaseCheckbox
                            :id="`snapshot-unknown-${field.key}`"
                            :model-value="unknown[field.key]"
                            :aria-describedby="`snapshot-${field.key}`"
                            @update:model-value="(v) => toggleUnknown(field.key, v)"
                            label="I don't know this value"
                            :disabled="form.errors[field.key] !== undefined"
                        />
                    </div>
                    </div>
                </section>

            <section aria-labelledby="snapshot-notes-heading" class="card">
                <h2 id="snapshot-notes-heading">Notes</h2>
                <BaseTextarea
                  id="snapshot-notes"
                  v-model="form.notes"
                  name="notes"
                  label="Anything worth remembering about this career"
                  :rows="2"
                  maxlength="5000"
                  :error="form.errors.notes"
                />
            </section>

            <!-- `.card` + the wireframe's own inline dashed edge (`career-snapshot-setup.html:168`); the
             style is inline there because the unlayered `.card` border wins over a dashed utility. -->
        <section aria-labelledby="snapshot-later-heading" class="card" style="border-style: dashed">
                <h2 id="snapshot-later-heading">Recorded on their own screens</h2>
                <p class="sub">
                    A run's Legacy and its support deck have one write path each, and this form is not
                    it: re-entering them here would give the same fact two writers. Record them on the
                    screens that own the write.
                </p>
                <div class="mt-3 flex flex-wrap gap-3">
                    <Link href="/legacy" class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out">Legacy Lab</Link>
                    <Link href="/support-cards" class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out">Support Cards</Link>
                </div>
            </section>

            <!-- The submit lives once, in the head band (`DESIGN.md`: one accent per screen);
                 the foot keeps the exit and the write's own status line. -->
            <div class="flex flex-wrap items-center gap-3">
                <Link
                    href="/career/snapshot"
                    class="inline-flex min-h-11 items-center justify-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:bg-panel"
                >
                    Back
                </Link>
            </div>
        </form>
    </AppLayout>
</template>
