<script setup lang="ts">
/*
 * The Skills Planner (plan §8 D13, design-2.0 only). What the run's skills look like against the
 * build target: the four states, the Skill Point coverage of the skills still to learn, and each
 * skill's own recorded conditions set against the target.
 *
 * **Nothing on this screen recommends, ranks or scores a skill.** The one ordering is the Trainer's
 * own priority list, and the race-fit cells state agreement, never desirability (PRD OQ-5 stays
 * open, `ADR-0020` §2). The one write reorders that list, and it posts to the run-scoped build
 * target write whose Form Request already owns `skill_priorities`.
 *
 * The page pattern is `Career/RaceDecision.vue`'s: `CareerLayout`, page-level loading and error
 * roles, and every figure composed server-side. The hint-discount ladder (UMAMUSUME_REFERENCE.md
 * §1.1.4) renders from a server prop. A discount applies once a hint level sits on the skill, and
 * `run_skills.hint_level` records one per run, so a row that carries a level is re-priced from the
 * ladder and a row that carries none stays at its base price (ADR-0035).
 */
import { buttonClasses } from '../../components/Form/buttonStyles';
import CareerLayout from '../../layouts/CareerLayout.vue';
import AbsenceValue from '../../components/AbsenceValue.vue';
import PageHeader from '../../components/ui/PageHeader.vue';
import Note from '../../components/ui/Note.vue';
import SkillPlanRow from '../../components/career/SkillPlanRow.vue';
import ProvenanceBadge from '../../components/ProvenanceBadge.vue';
import AcquisitionStatusEditor from '../../components/career/AcquisitionStatusEditor.vue';
import { BaseButton, BaseSelect } from '../../components/Form';
import SearchableSkillPicker from '../../components/Form/SearchableSkillPicker.vue';
import { skillMatches } from '../../lib/skillSearchKey';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref, watch } from 'vue';
import { useVisitState } from '../../composables/useVisitState';

interface FitCell {
    key: string;
    label: string;
    state: 'matches' | 'mismatch' | 'unrecorded';
    title: string | null;
}

interface PlanRow {
    id: number | null;
    name: string;
    name_ja: string | null;
    is_unique: boolean;
    sp_cost: number | null;
    /** `RunSkillInventory`'s own export id — the key `prerequisite_export_id` points at. */
    export_id: string | null;
    /**
     * What the server charges for this row: this skill's own base with its hint discount applied,
     * plus an unowned prerequisite. Read, never re-derived — `HintDiscount::price()` floors with
     * `intdiv` precisely because the float form drifts by one SP (180 at Lv3 is 125.999…, and the
     * client prints 126).
     */
    cost: number | null;
    /** The prerequisite's export id where the source publishes one, else null. */
    prerequisite_export_id: string | null;
    /** The part of `cost` that is the prerequisite; 0 once it is acquired or already selected. */
    prerequisite_cost: number | null;
    /** Walk-8 F-29: `skills.type` as published, or null where the source states none. */
    type: string | null;
    /** Walk-8 F-29: `run_skills.hint_level` where recorded, else null. */
    hint_level: number | null;
    recorded: { status: string; turn: number | null; current_level: number | null; hint_level: number | null } | null;
    conditions: string | null;
    fit: FitCell[];
    note: string | null;
    /**
     * Whether this run's selected form publishes the skill. Sent on every row by
     * `SkillsPlannerController::row()` (`:643`) and forwarded to `SkillPlanRow`, which renders the hint
     * control only for a pool row. It was missing here while the child required it, so the row's own
     * pool flag was invisible to this page.
     */
    in_pool: boolean;
}

interface Group {
    key: 'required' | 'available' | 'learned' | 'inherited';
    label: string;
    glyph: string;
    rows: PlanRow[];
    absent: string;
}

interface RecommendedSection {
    rows: { id: number; name: string; sp_cost: number; hint_adjusted_cost: number }[];
    total: number;
    count: number;
    sp: number | null;
    available: number | null;
    shortfall: number | null;
    available_shortfall: number | null;
}

const props = defineProps<{
    run: { id: number; trainee: string; trainee_ja: string | null; scenario_label: string; status_label: string; run_url: string; skills_url: string; skills_sync_url: string };
    target: null | {
        purpose: string;
        purpose_label: string;
        distance: string;
        surface: string;
        style: string;
        targets: Record<string, number>;
        save_url: string;
    };
    quote_url: string;
    coverage: {
        available: number | null;
        sp: number | null;
        sp_title: string | null;
        state: 'no_priorities' | 'covered' | 'cost' | 'unpriced';
        total: number | null;
        total_title: string | null;
        remaining: number | null;
        available_remaining: number | null;
        absent: string | null;
        warn: boolean;
        text: string;
    };
/**
     * A-0.8: the priced skills the run has not acquired, sorted by cost, with the sum and the
     * shortfall against available SP (M-BM-'2.2/M-BM-'2.3).
     */
    purchasable: {
        rows: { id: number; name: string; sp_cost: number; hint_adjusted_cost: number; rarity: number | null; is_gold: boolean; affordable?: boolean }[];
        total: number;
        count: number;
        sp: number | null;
        available: number | null;
        shortfall: number | null;
        available_shortfall: number | null;
    };
    /** P4: budget-aware recommendation — covers priorities first, then cheapest remaining skills. */
    recommended: RecommendedSection;
    groups: Group[];
    acquisition_options: { value: string; label: string }[];
    /** UMAMUSUME_REFERENCE.md §1.1.4: the hint discount ladder, caption and percentage per row. */
    hint_discount: { key: number | string; label: string; discount: number }[];
    /** Slice 10: the Global catalogue skills this run does not hold yet, `{id, name}` each. */
    picker_skills: { id: number; name: string }[];
}>();

const { visiting, visitFailed, visitOutcome } = useVisitState();

/*
 * The HFW's planner surface: a budget bar, filters, one skills table, the hint ladder and the
 * savebar. Planning is local until "Learn planned skills" posts the checked rows through the
 * existing skills-sync route (status Learned); the build target, coverage, purchasable list and
 * recorded groups stay in one disclosure so no write surface is lost.
 */
const planned = ref<number[]>([]);
const search = ref('');
const page = ref(1);
const PAGE_SIZE = 10;

const allRows = computed<PlanRow[]>(() => props.groups.flatMap((group) => group.rows));

/**
 * Walk-8 F-29 (plan v2 slice 3.5): the two filters that were `disabled` with one inert option.
 * They act on what the payload actually carries: `type` (`skills.type`) and `hint_level`
 * (`run_skills.hint_level`). `canFilterType`/`canFilterHints` are false only when no row in the
 * pool carries a value, and the control then keeps its disabled state with the reason in `title`.
 */
const typeFilter = ref('');
const hintFilter = ref('');

const typeOptions = computed<string[]>(() =>
    [...new Set(allRows.value.map((row) => row.type).filter((type): type is string => type !== null && type !== ''))].sort(),
);

const canFilterType = computed<boolean>(() => typeOptions.value.length >= 2);
const canFilterHints = computed<boolean>(() => allRows.value.some((row) => row.hint_level !== null));

const filteredRows = computed<PlanRow[]>(() => {
    return allRows.value.filter((row) => {
        if (!skillMatches(search.value, row.name)) {
            return false;
        }

        if (typeFilter.value !== '' && row.type !== typeFilter.value) {
            return false;
        }

        if (hintFilter.value === 'hinted' && row.hint_level === null) {
            return false;
        }

        if (hintFilter.value === 'not_hinted' && row.hint_level !== null) {
            return false;
        }

        return true;
    });
});

const pageCount = computed(() => Math.max(1, Math.ceil(filteredRows.value.length / PAGE_SIZE)));

const visibleRows = computed(() => filteredRows.value.slice((page.value - 1) * PAGE_SIZE, page.value * PAGE_SIZE));

const plannedRows = computed<PlanRow[]>(() => allRows.value.filter((row) => row.id !== null && planned.value.includes(row.id)));

/** Planned rows the server did not price. Their presence blocks commitment; null is never zero. */
const unpricedPlanned = computed<PlanRow[]>(() => plannedRows.value.filter((row) => row.cost === null));

interface SelectionQuote {
    total: number | null;
    available: number | null;
    remaining: number | null;
    refusal: string | null;
    skill_ids: number[];
}

const selection = ref<SelectionQuote | null>(null);
const quoteState = ref<'idle' | 'pending' | 'failed'>('idle');

// Invalidate immediately, including when Inertia updates the run without changing checked ids.
watch([planned, () => props.run, () => props.quote_url, () => props.groups, () => props.coverage], async (_, __, onCleanup) => {
    selection.value = null;
    quoteState.value = 'idle';
    if (planned.value.length === 0) {
        return;
    }

    const ids = plannedRows.value.map((row) => row.id as number);
    if (ids.length !== planned.value.length) {
        quoteState.value = 'failed';
        return;
    }

    const controller = new AbortController();
    onCleanup(() => controller.abort());
    quoteState.value = 'pending';
    const query = new URLSearchParams();
    ids.forEach((id) => query.append('skill_ids[]', String(id)));

    try {
        const response = await fetch(props.quote_url + '?' + query, {
            headers: { Accept: 'application/json' },
            signal: controller.signal,
            cache: 'no-store',
        });
        if (!response.ok) {
            throw new Error('Quote unavailable');
        }
        const quote: SelectionQuote = await response.json();
        if (controller.signal.aborted) {
            return;
        }
        if (!Array.isArray(quote.skill_ids) || quote.skill_ids.length !== ids.length ||
            ids.some((id, index) => id !== quote.skill_ids[index]) ||
            ![quote.total, quote.remaining, quote.available].every((value) => value === null || Number.isSafeInteger(value)) ||
            (quote.refusal !== null && typeof quote.refusal !== 'string')) {
            throw new Error('Invalid quote');
        }

        selection.value = quote;
        quoteState.value = 'idle';
    } catch {
        if (!controller.signal.aborted) {
            quoteState.value = 'failed';
        }
    }
}, { flush: 'sync', deep: true });

const plannedSpend = computed(() => planned.value.length ? selection.value?.total ?? null : props.coverage.total);
const remaining = computed(() => planned.value.length ? selection.value?.remaining ?? null : props.coverage.available_remaining);
const available = computed(() => selection.value ? selection.value.available : props.coverage.available);

const budgetTitle = computed(() => (available.value === null ? 'Spend Skill Points' : `Spend ${available.value} Skill Points`));

const canCommit = computed(
    () =>
        plannedRows.value.length > 0 &&
        plannedRows.value.every(row => !planRestriction(row)) &&
        selection.value?.refusal === null &&
        available.value !== null &&
        !pickerBusy.value &&
        !addingRecommendation.value &&
        unpricedPlanned.value.length === 0 &&
        plannedSpend.value !== null && plannedSpend.value >= 0 &&
        remaining.value !== null &&
        remaining.value >= 0,
);

/** Slice 3.1: Gold skill warning — warn when White skills are selected but a Gold skill is within 50 SP of budget. */
const goldSkillWarning = computed((): number | null => {
    if (available.value === null) {
        return null;
    }

    // Check if any White skill is selected (planned)
    const hasWhiteSelected = plannedRows.value.some((row) => {
        if (row.id === null) {
            return false;
        }
        // Find the skill in purchasable rows to check is_gold
        const purchasableSkill = props.purchasable.rows.find((s) => s.id === row.id);
        return purchasableSkill !== undefined && purchasableSkill.is_gold === false;
    });

    if (!hasWhiteSelected) {
        return null;
    }

    // Find the cheapest Gold skill
    const cheapestGold = props.purchasable.rows
        .filter((s) => s.is_gold === true)
        .sort((a, b) => (a.hint_adjusted_cost ?? a.sp_cost) - (b.hint_adjusted_cost ?? b.sp_cost))[0];

    if (!cheapestGold) {
        return null;
    }

    const goldCost = cheapestGold.hint_adjusted_cost ?? cheapestGold.sp_cost;
    const diff = goldCost - available.value;

    // Warn if the Gold skill is within 50 SP of current budget
    return diff > 0 && diff <= 50 ? diff : null;
});

function planRestriction(row: PlanRow): string | null {
    if (row.recorded?.status === 'Acquired') return 'Already learned';
    if (row.id === null) return 'No linked skill';
    return row.in_pool ? null : 'Availability unconfirmed';
}

function togglePlan(id: number | null): void {
    if (id === null || purchasePending.value) {
        return;
    }

    planned.value = planned.value.includes(id) ? planned.value.filter((chosen) => chosen !== id) : [...planned.value, id];
}

function commitPlan(): void {
    if (!canCommit.value) {
        return;
    }

    pickerForm.clearErrors();
    pickerForm.skills = plannedRows.value.map((row) => ({
        skill_id: row.id as number,
        // "Learned" is the screen's word; the enum's case for a spent, acquired skill is
        // `Acquired`, and the Form Request validates against the enum (`SkillAcquisition`).
        status: 'Acquired',
        turn_acquired: null,
        purchase: true,
    }));

    pickerForm.post(props.run.skills_sync_url, {
        preserveScroll: true,
        onNetworkError: purchaseUnconfirmed,
        onHttpException: purchaseUnconfirmed,
        onSuccess: () => {
            planned.value = [];
        },
    });
}

/*
 * The hint ladder is a server prop (`HintDiscount::ladder()`), not a table this page owns.
 *
 * This page used to carry its own map — `{1:10, 2:20, 3:30, 4:35, 5:40}` — and re-derive the price
 * as `Math.floor(base * (100 - discount) / 100)`. That is the defect this slice removes: the server
 * floors with `intdiv` for a measured reason, because the float form drifts. At 180 SP and Lv3,
 * `180 * (1 - 0.3)` evaluates to 125.99999999999999 and a float floor prints 125 where the client
 * prints 126. A local re-derivation reintroduces exactly that one-SP error, so every figure below
 * is the server's own integer and nothing here multiplies a percentage.
 */

/** The published discount for a recorded hint level, or null when the ladder has no such row. */
function discountFor(level: number): number | null {
    // `HintDiscount::ladder()` keys the top step as the string `max`, not the number 5.
    const key = level === 5 ? 'max' : level;
    const step = props.hint_discount.find((row) => String(row.key) === String(key));

    return step === undefined ? null : step.discount;
}

// The reorder is a local edit to the Trainer's list until it is saved, so it lives outside the
// props; a props change (the save's own response among them) re-syncs it to what the server
// resolved. The group array is fixed in shape, so the required group is found by key.
const requiredGroup = computed(() => props.groups.find((group) => group.key === 'required') ?? null);

const ordered = ref<PlanRow[]>([]);

watch(
    () => props.groups,
    () => {
        ordered.value = [...(requiredGroup.value?.rows ?? [])];
    },
    { immediate: true },
);

const announcement = ref('');

/**
 * ADR-0029 D4: save the level an acquired skill reached. The row's status and turn travel with it
 * because the sync rewrites the pivot row and the level together.
 */
function saveLevel(row: PlanRow, value: string): void {
    if (row.id === null || row.recorded === null) {
        return;
    }

    router.post(props.run.skills_sync_url, {
        skills: [{
            skill_id: row.id,
            status: row.recorded.status,
            turn_acquired: row.recorded.turn,
            current_level: value === '' ? null : Number(value),
        }],
    }, { preserveScroll: true });
}

const hintPending = ref(false);
const hintError = ref<{ id: number; message: string } | null>(null);

function saveHint(row: PlanRow, value: number | null): void {
    const id = row.id;
    if (id === null || row.recorded === null || hintPending.value) {
        return;
    }

    hintPending.value = true;
    hintError.value = null;
    const unconfirmed = () => {
        hintError.value = { id, message: 'Hint change not confirmed. Refresh the planner before retrying.' };
        return false;
    };
    router.post(props.run.skills_sync_url, {
        skills: [{
            skill_id: id,
            status: row.recorded.status === 'Available' ? 'Suggested' : row.recorded.status,
            hint_only: true,
            previous_hint: row.recorded.hint_level,
            hint_level: value,
        }],
    }, {
        preserveScroll: true,
        onError: (errors) => {
            hintError.value = { id, message: Object.values(errors)[0] || 'Hint change refused.' };
        },
        onNetworkError: unconfirmed,
        onHttpException: unconfirmed,
        onFinish: () => { hintPending.value = false; },
    });
}

function move(index: number, delta: number): void {
    const to = index + delta;

    if (to < 0 || to >= ordered.value.length) {
        return;
    }

    const [row] = ordered.value.splice(index, 1);
    ordered.value.splice(to, 0, row);
    announcement.value = `${row.name} moved to position ${to + 1} of ${ordered.value.length}.`;
}

const form = useForm({
    purpose: '',
    distance: '',
    surface: '',
    style: '',
    targets: {} as Record<string, number>,
    skill_priorities: [] as string[],
});

// A refused save answers in its own alert, and focus moves there rather than staying on the press
// target (WCAG 2.2 SC 3.3.1, the idiom TrainingDetail's guided form owns).
const alertRef = ref<HTMLElement | null>(null);

watch(
    () => form.hasErrors,
    async (hasErrors: boolean) => {
        if (!hasErrors) {
            return;
        }

        await nextTick();
        alertRef.value?.focus();
    },
);

function save(): void {
    if (props.target === null) {
        return;
    }

    // ponytail: the other fields ride along from this page's props, so a save from a stale render
    // overwrites a concurrent edit of the target; single-Trainer loopback makes that a ceiling
    // worth naming rather than a check worth building (upgrade path: an updated_at echo in the
    // Form Request).
    form.purpose = props.target.purpose;
    form.distance = props.target.distance;
    form.surface = props.target.surface;
    form.style = props.target.style;
    form.targets = props.target.targets;
    form.skill_priorities = ordered.value.map((row) => row.name);
    form.put(props.target.save_url, { preserveScroll: true });
}

/*
 * Slice 10, the add affordance. The editor below changes the status of a row that already exists in
 * one of the four groups, so a run with no build target and no rows had no way to gain its first
 * skill. This posts the same payload shape the editor's rows use, to the same run-scoped endpoint,
 * so there is one write path and one vocabulary.
 */
const pickedSkillId = ref<number | null>(null);

const pickerForm = useForm<{ skills: { skill_id: number | string; status: string; turn_acquired: number | null; purchase?: true; add_only?: true }[] }>({
    skills: [],
});

// The enum's default, read the way the editor reads it: the first acquisition option, which is
// `Suggested`. `StoreRunSkillRequest` requires a status on every row, so the client sends it.
const pickerStatus = computed(() => props.acquisition_options[0]?.value ?? 'Suggested');

// A refusal is keyed by the row that failed (`skills.0.skill_id`), so the flat map is scanned for the
// first key under `skills` rather than read as `errors.skills`. Silent failure would be worse than the
// refusal: the picker offers only ids the server just sent, so a rejection means a stale render.
// The bag is indexed as a record because Inertia types it from the form's own shape, whose only key is
// `skills`: the server keys row failures `skills.<n>.<field>`, which those types cannot express.
const pickerError = computed(() => {
    const errors = pickerForm.errors as Record<string, string | undefined>;
    const key = Object.keys(errors).find((name) => name.startsWith('skills'));

    return key === undefined ? null : errors[key] ?? null;
});

// The shared form posts two actions. Keep each refusal beside the action that sent it.
const purchasing = computed(() => pickerForm.skills[0]?.purchase === true);
const purchasePending = computed(() => purchasing.value && pickerForm.processing);
const purchaseAlert = ref<HTMLElement | null>(null);

function purchaseUnconfirmed(): false {
    // A lost response cannot tell us whether the server committed the purchase.
    pickerForm.setError('skills', 'Purchase not confirmed. Check your learned skills and available Skill Points before trying again.');
    return false;
}

watch(planned, () => {
    if (purchasing.value) pickerForm.clearErrors();
}, { deep: true });

watch(purchaseAlert, (alert) => {
    alert?.scrollIntoView?.({ block: 'nearest' });
}, { flush: 'post' });

const pickerBusy = computed(() => form.processing || pickerForm.processing);
const pickedSkill = computed(() => props.picker_skills.find((skill) => skill.id === pickedSkillId.value));
const canAddSkill = computed(() => !pickerBusy.value && pickedSkill.value !== undefined);

watch(() => props.picker_skills.map((skill) => skill.id), (ids) => {
    if (pickedSkillId.value !== null && !ids.includes(pickedSkillId.value)) {
        pickedSkillId.value = null;
    }
});

function onSkillPicked(payload: { id: number; name: string }): void {
    pickedSkillId.value = payload.id;
}

function addPickedSkill(): void {
    if (!canAddSkill.value || pickedSkillId.value === null) {
        return;
    }

    pickerForm.clearErrors();
    pickerForm.skills = [{ skill_id: pickedSkillId.value, status: pickerStatus.value, add_only: true, turn_acquired: null }];

    pickerForm.post(props.run.skills_sync_url, {
        preserveScroll: true,
        onSuccess: () => {
            pickedSkillId.value = null;
        },
    });
}

const addingRecommendation = ref(false);
const recommendationError = ref<string | null>(null);

function addRecommendation(): void {
    if (addingRecommendation.value || purchasePending.value) {
        return;
    }

    const recommendedIds = props.recommended.rows.map((r) => r.id);
    const newIds = recommendedIds.filter((id) => !planned.value.includes(id));

    if (newIds.length === 0) {
        return;
    }

    // A plan entry is a `run_skills` row: the write goes through the one sync endpoint, which
    // upserts, so a double submit cannot create a second entry per skill (the guard here is the
    // second line, not the first). The row then renders in Available with its hint selector, and
    // the local `planned` marks it for "Learn planned skills".
    addingRecommendation.value = true;
    recommendationError.value = null;

    router.post(props.run.skills_sync_url, {
        skills: newIds.map((id) => ({
            skill_id: id,
            status: pickerStatus.value,
            add_only: true,
            turn_acquired: null,
        })),
    }, {
        preserveScroll: true,
        onSuccess: () => {
            planned.value = [...new Set([...planned.value, ...newIds])];
        },
        onError: (errors) => {
            recommendationError.value = Object.values(errors)[0] || 'Could not add the recommendation.';
        },
        onFinish: () => {
            addingRecommendation.value = false;
        },
    });
}

// ADR-0001 §2 wants the constants behind a number visible wherever the number appears, so the two
// provenance strings these figures carry print as a line rather than only on hover. An absence's
// reason stays in the `title`: an unlogged Skill Point total is a gap, not a sourced figure.
const coverageConstants = computed(() =>
    [
        props.coverage.total !== null ? props.coverage.total_title : null,
        props.coverage.sp !== null ? props.coverage.sp_title : null,
    ]
        .filter((t): t is string => t !== null)
        .join(' · '),
);
</script>

<template>
    <CareerLayout
        :trainee="props.run.trainee"
        :scenario-label="props.run.scenario_label"
        :status-label="props.run.status_label"
        :run-url="props.run.run_url"
        current="skills"
    >
        <Head :title="'Skills planner: ' + props.run.trainee" />
        <template #head>
            <PageHeader
                eyebrow="Skills planner"
                :title="budgetTitle"
                description="A hint lowers a skill's cost by the published ladder below. A hint you have not earned still buys the skill at full price, and a published prerequisite is charged beside the skill it opens."
            >
                <template #actions>
                    <a :href="props.run.run_url" class="inline-flex min-h-11 items-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:text-ink-strong">Back to cockpit</a>
                </template>
            </PageHeader>
        </template>

        <p v-if="visiting" role="status" class="mb-3 text-sm text-ink-muted">Loading…</p>
        <p v-if="visitFailed && visitOutcome === 'unknown'" role="alert" class="mb-3 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-risk">
            That screen did not load. If you were saving skills or the build target, their outcome is unknown: check
            <a class="underline" :href="props.run.skills_url">the skills planner</a>
            before trying again. Nothing was resent.
        </p>

        <section class="card" aria-labelledby="skills-budget-heading">
            <h2 id="skills-budget-heading" class="sr-only">Skill Point budget</h2>
            <div class="flex flex-wrap items-center gap-4">
                <div class="min-w-45 flex-1">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-ink-muted">Skill Points</div>
                    <div class="font-mono text-kpi font-extrabold leading-tight text-ink-strong">{{ props.coverage.sp ?? 'N/A' }}</div>
                </div>
                <div class="min-w-45 flex-1">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-ink-muted">Available</div>
                    <div class="font-mono text-kpi font-extrabold leading-tight text-ink-strong">{{ available ?? 'N/A' }}</div>
                </div>
                <div class="min-w-45 flex-1">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-ink-muted">Planned spend</div>
                    <div class="font-mono text-kpi font-extrabold leading-tight text-ink-strong">{{ plannedSpend ?? 'N/A' }}</div>
                    <div v-if="unpricedPlanned.length > 0" class="text-xs text-ink-muted">
                        {{ unpricedPlanned.map((row) => row.name).join(', ') }}
                        {{ unpricedPlanned.length === 1 ? 'has' : 'have' }} no quoted price, so the plan's total is unknown.
                    </div>
                </div>
                <div class="min-w-45 flex-1">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-ink-muted">Remaining</div>
                    <div class="font-mono text-kpi font-extrabold leading-tight" :class="remaining === null || remaining < 0 ? 'text-risk' : 'text-green-deep'">{{ remaining ?? 'N/A' }}</div>
                </div>
                <button type="button" class="btn btn-primary min-h-11" :class="buttonClasses('primary', 'sm')" :disabled="!canCommit || pickerForm.processing" :aria-describedby="purchasing && pickerError ? 'skills-purchase-error' : undefined" @click="commitPlan">
                    {{ purchasePending ? 'Learning…' : 'Learn planned skills' }}
                </button>
            </div>
            <p
                v-if="purchasing && pickerError"
                id="skills-purchase-error"
                ref="purchaseAlert"
                role="alert"
                class="mt-2 ml-auto max-w-prose scroll-mb-44 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-ink wrap-anywhere"
            >{{ pickerError }}</p>
            <Note class="mt-2.5">
                Skill Points shows the recorded total. Available accounts for existing purchases.
                {{ planned.length ? 'Planned spend covers the checked skills.' : 'Planned spend shows Build Target priorities until you check a skill.' }}
            </Note>
            <p v-if="quoteState === 'pending'" role="status">Checking the selected skills…</p>
            <p v-else-if="quoteState === 'failed'" role="alert">Could not price this selection. Change the selection to try again.</p>
            <p v-else-if="selection?.refusal" role="alert">{{ selection.refusal }}</p>
            <p
                v-if="remaining !== null && remaining < 0"
                role="status"
                class="mt-2.5 rounded-md border border-risk bg-raised px-3 py-2 text-sm text-ink"
            >
                <b>Not enough Skill Points.</b>
                This plan costs <span class="font-mono">{{ plannedSpend }}</span> SP and the available balance is
                <span class="font-mono">{{ available }}</span>, so it is
                <span class="font-mono">{{ -remaining }}</span> SP over. Remove a skill from the plan to continue.
            </p>
        </section>

        <div class="mt-3.5 flex flex-wrap items-end gap-2.5">
            <label class="flex min-w-[220px] flex-1 flex-col gap-1">
                <span class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Search</span>
                <input v-model="search" type="search" name="skill_search" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="search" placeholder="Skill name" class="min-h-11 rounded-md border border-rule bg-raised px-3 text-sm" @input="page = 1">
            </label>
            <label class="flex flex-col gap-1">
                <span class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Type</span>
                <!-- Walk-8 F-29: enabled when the pool carries two or more types; disabled with the
                     reason otherwise, never a control that looks actionable and does nothing. -->
                <BaseSelect
                    v-model="typeFilter"
                    name="skill_type"
                    :disabled="!canFilterType"
                    :options="[{ value: '', label: 'Any' }, ...typeOptions.map((type) => ({ value: type, label: type }))]"
                    :title="canFilterType ? undefined : 'The pool holds fewer than two skill types, so this filter cannot act.'"
                    @update:model-value="page = 1"
                />
            </label>
            <label class="flex flex-col gap-1">
                <span class="text-xs font-extrabold uppercase tracking-[0.06em] text-ink-muted">Hints</span>
                <!-- Walk-8 F-29: enabled when any pooled row records a hint level; the run's own
                     acquisition editor is the writer. Disabled with the reason otherwise. -->
                <BaseSelect
                    v-model="hintFilter"
                    name="skill_hints"
                    :disabled="!canFilterHints"
                    :options="[{ value: '', label: 'Any' }, { value: 'hinted', label: 'Hinted only' }, { value: 'not_hinted', label: 'Not hinted' }]"
                    :title="canFilterHints ? undefined : 'No skill on this run records a hint level, so this filter cannot act.'"
                    @update:model-value="page = 1"
                />
            </label>
            <button type="button" class="btn btn-quiet min-h-11" :class="buttonClasses('secondary', 'sm')" @click="search = ''; page = 1">Clear</button>
        </div>

        <section class="card mt-3" aria-labelledby="skills-table-heading">
            <h2 id="skills-table-heading" class="sr-only">Skills</h2>
            <p v-if="filteredRows.length === 0" class="text-sm text-ink">{{ search === '' ? 'No skill is recorded on this run yet.' : 'No skill matches that search.' }}</p>
            <template v-else>
                <div class="overflow-x-auto" role="region" tabindex="0" aria-labelledby="skills-table-heading">
                    <table aria-labelledby="skills-table-heading" class="t w-full min-w-[44rem] border-collapse text-sm">
                        <thead>
                            <tr>
                                <th scope="col" class="w-8"><span class="sr-only">Plan</span></th><th scope="col" class="text-left">Skill</th><th scope="col" class="text-left">Family</th>
                                <th scope="col" class="text-right">Base</th><th scope="col" class="text-right">Discount</th><th scope="col" class="text-right">Cost</th><th scope="col" class="text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in visibleRows" :key="row.id ?? row.name" :class="row.id !== null && planned.includes(row.id) ? 'is-current bg-green-tint' : ''" class="border-b border-rule-soft">
                                <td class="py-2 pr-2">
                                    <label class="inline-flex size-11 cursor-pointer items-center justify-center">
                                        <input type="checkbox" class="size-5" :aria-label="'Plan ' + row.name" :checked="row.id !== null && planned.includes(row.id)" :disabled="purchasePending || (!!planRestriction(row) && (row.id === null || !planned.includes(row.id)))" :aria-describedby="planRestriction(row) && row.id !== null ? 'plan-reason-' + row.id : undefined" @change="togglePlan(row.id)">
                                    </label>
                                </td>
                                <th scope="row" class="py-2 pr-3 font-normal">
                                    <b>{{ row.name }}</b>
                                    <span v-if="planRestriction(row)" :id="row.id === null ? undefined : 'plan-reason-' + row.id" class="block text-xs font-semibold text-ink">{{ planRestriction(row) }}</span>
                                    <span class="block text-xs text-ink-muted">{{ row.conditions ?? 'conditions not recorded' }}</span>
                                </th>
                                <td class="py-2 pr-3">{{ row.is_unique ? 'Unique' : 'Standard' }}</td>
                                <td class="py-2 pr-3 text-right font-mono">{{ row.sp_cost ?? 'N/A' }}</td>
                                <td class="py-2 pr-3 text-right font-mono">
                                    <!-- The ladder is the server's. A level it does not publish is an absence,
                                         never a 0% discount standing in for an unpublished step. -->
                                    <template v-if="row.recorded !== null && row.recorded.hint_level !== null && discountFor(row.recorded.hint_level) !== null">
                                        {{ discountFor(row.recorded.hint_level) }}%
                                    </template>
                                    <AbsenceValue
                                        v-else
                                        compact
                                        :reason="row.recorded === null || row.recorded.hint_level === null
                                            ? 'No hint level recorded; the full base cost applies.'
                                            : `Hint level ${row.recorded.hint_level} has no published discount, so none is applied.`"
                                    />
                                </td>
                                <td class="py-2 pr-3 text-right font-mono">
                                    <!-- The server's own price: this skill's base with its hint applied, plus an
                                         unowned prerequisite. Nothing here re-derives it. -->
                                    <b v-if="row.cost !== null">{{ row.cost }}</b>
                                    <AbsenceValue
                                        v-else
                                        compact
                                        reason="No quoted price: the server could not price this skill, so the cost is unknown rather than free."
                                    />
                                    <!-- What part of that price is the prerequisite. It is a component of `cost`,
                                         never an addition to it. -->
                                    <span
                                        v-if="row.prerequisite_cost !== null && row.prerequisite_cost > 0"
                                        class="block font-sans text-xs font-normal text-ink-muted"
                                    >
                                        of which <span class="font-mono">{{ row.prerequisite_cost }}</span> is the prerequisite
                                    </span>
                                </td>
                                <td class="py-2 text-right">
                                    <span v-if="row.recorded !== null" class="pill pill-neutral">{{ row.recorded.status }}</span>
                                    <span v-else-if="row.id !== null && planned.includes(row.id) && remaining !== null && remaining < 0" class="pill pill-caution">Too expensive</span>
                                    <span v-else-if="row.id !== null && planned.includes(row.id)" class="pill pill-caution">Planned</span>
                                    <span v-else-if="row.id === null" class="pill pill-neutral">Catalogue only</span>
                                    <span v-else class="text-xs text-ink-muted">Not planned</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-sm">
                    <span class="text-ink-muted">{{ filteredRows.length }} {{ filteredRows.length === 1 ? 'skill' : 'skills' }} · page {{ page }} of {{ pageCount }}</span>
                    <div class="flex gap-2">
                        <button type="button" class="btn btn-sm min-h-11" :class="buttonClasses('secondary', 'sm')" :disabled="page <= 1" @click="page = Math.max(1, page - 1)">Previous</button>
                        <button type="button" class="btn btn-sm min-h-11" :class="buttonClasses('secondary', 'sm')" :disabled="page >= pageCount" @click="page = Math.min(pageCount, page + 1)">Next</button>
                    </div>
                </div>
            </template>
        </section>

        <section class="card mt-3.5" aria-labelledby="skills-ladder-heading">
            <h2 id="skills-ladder-heading">Why the hint ladder is not linear</h2>
            <table aria-labelledby="skills-ladder-heading" class="t mt-1 w-full border-collapse text-sm">
                <thead><tr><th scope="col" class="text-left">Hint level</th><th scope="col" class="text-right">Discount</th><th scope="col" class="text-left">Client caption</th></tr></thead>
                <tbody>
                    <tr v-for="step in props.hint_discount" :key="step.key" class="border-b border-rule-soft">
                        <th scope="row" class="py-2 pr-3">{{ step.label }}</th>
                        <td class="py-2 pr-3 text-right font-mono">{{ step.discount }}%</td>
                        <td class="py-2 font-mono">{{ step.label }}</td>
                    </tr>
                </tbody>
            </table>
            <Note class="mt-2.5">
                The ladder steps +10, +10, +10, +5, +5, and it is not linear past Lv3. The measured sample reconciles
                exactly: 130 → 104 / 91 / 84, and 160 → 144 / 128 / 112 / 96. The one rounding case is
                130 × 0.65 = 84.5, floored to 84. "Lv Max" is a caption, not a fifth number.
            </Note>
        </section>

        <!-- A STATUS STRIP, NOT A SECOND COMMIT.
             `skills-planner.html` draws no savebar at all: its one primary is "Learn planned skills",
             in the budget card where the SP figure the decision needs sits (SHR-7). This bar used to
             carry a second `.btn-primary` bound to the same `commitPlan`, so the page offered the same
             write twice and spent the accent twice (UX-6, UX-7).

             The primary is gone; the bar keeps its class, its `role="status"` count and `Clear plan`.
             HFW-OVERRIDE (savebar: demoted to a status strip). The class name stays because
             `career-skills-planner.spec.ts:84` pins `.savebar` count 1, so the container is what the
             spec binds; the promise is carried by the words in it, not by the container. -->
        <div class="savebar">
            <span class="dirty" role="status">
                {{ planned.length === 0 ? 'No skill planned' : planned.length + (planned.length === 1 ? ' skill planned' : ' skills planned') }}
            </span>
            <button type="button" class="btn min-h-11" :class="buttonClasses('secondary', 'sm')" :disabled="purchasePending" @click="planned = []">Clear plan</button>
        </div>
        <p v-if="pickerError && !purchasing" role="alert" class="mt-2 text-sm text-risk">{{ pickerError }}</p>

        <!-- Slice 10: the add affordance, ON THE OPEN PAGE (plan v2 slice 2.2, F-12): it used to sit
             inside the disclosure below and was unreachable until a summary was clicked. The writes are
             the reason the screen exists; the read-backs stay disclosed. -->
        <section aria-labelledby="add-skill-heading" class="card mt-3.5">
            <h2 id="add-skill-heading" class="text-lg font-semibold text-ink-strong">Add a skill</h2>
            <p v-if="props.picker_skills.length === 0" class="mt-1 text-sm text-ink-muted">
                Nothing left to add: the catalogue offers no Global skill this run does not already hold.
            </p>
            <form v-else class="mt-3 flex max-w-3xl flex-wrap items-end gap-3 text-sm" @submit.prevent="addPickedSkill">
                <SearchableSkillPicker
                    :options="props.picker_skills.map(s => ({ id: s.id, name: s.name, type: '' }))"
                    label="Skill to add"
                    placeholder="Search and add a skill…"
                    hint="Type to filter, then select a skill and choose Add to run."
                    :disabled="pickerBusy"
                    @search-change="pickedSkillId = null"
                    @select="onSkillPicked"
                />
                <p role="status" class="min-w-0 self-center text-sm text-ink-strong" data-picked-skill>
                    <span v-if="pickedSkill" class="break-words">Selected: {{ pickedSkill.name }}</span>
                </p>
                <BaseButton type="submit" variant="secondary" size="md" :disabled="!canAddSkill">
                    Add to run
                </BaseButton>
            </form>
        </section>

        <details class="card mt-3.5">
            <summary class="flex min-h-11 cursor-pointer items-center text-sm font-semibold text-ink-strong">Build target and recorded skills</summary>
            <div class="mt-2">
                <section aria-labelledby="skills-target-heading" class="rounded-md border border-rule bg-panel p-4">
                            <h2 id="skills-target-heading" class="text-lg font-semibold text-ink-strong">Your target</h2>
                            <p v-if="props.target !== null" class="mt-1 flex flex-wrap gap-x-3 text-sm text-ink">
                                <span>{{ props.target.purpose_label }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ props.target.distance }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ props.target.surface }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ props.target.style }}</span>
                                <span
                                    v-for="(value, stat) in props.target.targets"
                                    :key="stat"
                                    class="font-mono tabular-nums text-ink-muted"
                                >{{ stat }} {{ value }}</span>
                            </p>
                            <p v-else class="mt-1 text-sm text-ink">
                                No build target is set on this run, so the fit cells below compare against nothing.
                                This screen reorders the priorities a target names; it does not add any.
                            </p>
                        </section>
                
                        <section aria-labelledby="skills-coverage-heading" class="mt-4 rounded-md border border-rule bg-panel p-4">
                            <h2 id="skills-coverage-heading" class="flex items-center gap-2 text-lg font-semibold text-ink-strong">
                                Skill Point coverage
                                <ProvenanceBadge state="calculated" title="The server quote for priority skills still to learn, against the available balance after purchases." />
                            </h2>
                            <!-- The computed line, or the named absence. A bare `N/A` here read as a panel that
                                 could never resolve; the total now prints whenever the catalogue prices every
                                 skill, and names the ones it cannot price when it does not. The fourth case is the
                                 one R2-10 added: with no priorities there is no sum to report, so the screen says
                                 that instead of printing the zero an empty list happens to add up to. -->
                            <p v-if="props.coverage.state === 'no_priorities'" class="mt-1 text-sm text-ink">
                                {{ props.coverage.absent }}
                            </p>
                            <p v-else-if="props.coverage.total !== null" class="mt-1 text-sm text-ink">
                                The skills still to learn cost
                                <span class="font-mono tabular-nums" :title="props.coverage.total_title ?? undefined">{{ props.coverage.total }}</span>
                                SP, and the recorded total is
                                <!-- OD-03 / §5(a): the absence reason becomes visible prose. The
                                     marker stays inline in this sentence, which is the channel the
                                     rule allows where a disclosure cannot go. -->
                                <span class="font-mono tabular-nums" :title="props.coverage.sp_title ?? undefined">{{ props.coverage.sp ?? 'N/A' }}</span>
                                SP<template v-if="props.coverage.sp === null">, no SP reading is recorded for this run</template><template v-else-if="props.coverage.available_remaining !== null">, with {{ props.coverage.available }} available after purchases, leaving
                                    <span class="font-mono tabular-nums">{{ props.coverage.available_remaining }}</span></template>.
                            </p>
                            <p v-else class="mt-1 text-sm text-ink">{{ props.coverage.absent }}</p>
                
                            <!-- UMAMUSUME_REFERENCE.md §1.1.4: the ladder renders below in the Hint discounts
                                 section. These figures are the server's own quotes, not a base cost: each row
                                 carries its recorded hint level's discount, and an unowned prerequisite is
                                 charged beside it. -->
                            <p class="mt-1 text-xs text-ink-muted">
                                Every figure above is the price the tool would charge for that skill: its own base
                                with the recorded hint level's discount applied, plus a published prerequisite where
                                one is neither acquired nor already selected. The ladder applied is the Hint
                                discounts section below.
                            </p>
                            <p v-if="coverageConstants !== ''" class="mt-1 text-xs text-ink-muted">
                                {{ coverageConstants }}
                            </p>
                            <p
                                v-if="props.coverage.warn"
                                role="status"
                                class="mt-2 rounded-md border-2 border-goal-line bg-raised p-3 text-sm font-semibold text-ink-strong"
                            >
                                <span aria-hidden="true" class="font-mono font-bold text-goal-line">!</span>
                                {{ props.coverage.text }} The sum prices every skill at what the tool would charge
                                for it: its recorded hint level's discount applied, plus a published prerequisite
                                where one is neither acquired nor already selected.
                            </p>
                            <p v-else-if="props.coverage.text !== ''" class="mt-2 text-sm text-ink">
                                {{ props.coverage.text }}
                            </p>
                        </section>
                
                        <!-- A-0.8: the priced skills the run has not acquired, sorted by cost, with the sum and the
                             shortfall against the run's SP (§2.2's "purchasable at or under N SP", §2.3's recommended
                             spend). Read-only; the catalogue carries every base price. -->
                        <section aria-labelledby="skills-purchasable-heading" class="mt-4 rounded-md border border-rule bg-panel p-4">
                            <h2 id="skills-purchasable-heading" class="flex items-center gap-2 text-lg font-semibold text-ink-strong">
                                Purchasable skills
                                <ProvenanceBadge state="calculated" title="Every priced skill the run has not acquired, sorted by individual learning cost, against the available balance after purchases." />
                            </h2>
                            <p class="mt-1 text-sm text-ink">
                                <span v-if="props.purchasable.count > props.purchasable.rows.length">Showing the cheapest </span>
                                <span class="font-mono tabular-nums">{{ props.purchasable.rows.length }}</span>
                                <span v-if="props.purchasable.count > props.purchasable.rows.length">
                                    of <span class="font-mono tabular-nums">{{ props.purchasable.count }}</span>
                                </span>
                                {{ props.purchasable.count === 1 ? 'priced skill not yet acquired costs' : 'priced skills not yet acquired cost' }}
                                <span class="font-mono tabular-nums">{{ props.purchasable.total }}</span> SP in total<template
                                    v-if="props.purchasable.available !== null"
                                >, and the available balance is <span class="font-mono tabular-nums">{{ props.purchasable.available }}</span> SP<template
                                    v-if="props.purchasable.available_shortfall !== null && props.purchasable.available_shortfall > 0"
                                >, a shortfall of <span class="font-mono tabular-nums">{{ props.purchasable.available_shortfall }}</span> SP</template></template>.
                            </p>
                            <p class="mt-1 text-xs text-ink-muted">
                                Each price includes recorded discounts and any required prerequisite. The total counts shared prerequisites once.
                            </p>
                            <!-- Gold skill warning: warn if any white skill is selected while a gold skill is within 50 SP.
                                 The surface is the caution pair from `app.css` -- `--color-status-caution` behind
                                 `--color-status-caution-ink`, a G-18 contract row at 4.5:1 in both themes -- rather
                                 than a raw amber palette shade: a hardcoded palette value cannot follow the theme,
                                 which forks by flipping custom properties only (D-101), and `DesignTokensTest`
                                 rejects palette classes outright. The shape follows the existing caution callout
                                 precedent (`Legacy/Compare.vue`, `Runs/Import.vue`): a rule border on the caution fill. -->
                            <div
                                v-if="goldSkillWarning"
                                class="mt-2 p-3 rounded-md border border-rule bg-status-caution text-status-caution-ink text-sm"
                                role="alert"
                            >
                                <strong>Gold skill within reach:</strong> You have selected White skills while a Gold skill costs only {{ goldSkillWarning }} SP more than your current budget. Consider saving SP for the Gold skill.
                            </div>
                            <!-- A capped scroll region is keyboard-reachable or it is not reachable (WCAG 2.1.1 and
                                 axe's `scrollable-region-focusable`): `tabindex` puts the list itself in the tab
                                 order and the name says what scrolling it reveals. -->
                            <ol
                                v-if="props.purchasable.rows.length > 0"
                                tabindex="0"
                                aria-label="Priced skills this run has not acquired"
                                class="mt-2 max-h-72 space-y-1 overflow-y-auto text-sm"
                            >
                                <li
                                    v-for="skill in props.purchasable.rows"
                                    :key="skill.id"
                                    class="flex items-baseline justify-between gap-3"
                                    :class="[
                                        skill.affordable === false ? 'opacity-50 pointer-events-none' : '',
                                        skill.is_gold ? 'bg-yellow-50 border-l-2 border-yellow-400 pl-2' : '',
                                    ]"
                                >
                                    <span class="text-ink">{{ skill.name }}</span>
                                    <span class="font-mono tabular-nums text-ink-strong">{{ skill.hint_adjusted_cost }} SP</span>
                                    <span v-if="skill.is_gold" class="pill pill-yellow text-xs">Gold</span>
                                </li>
                            </ol>
<p v-else class="mt-1 text-sm text-ink">The catalogue prices no skill this run has not already acquired.</p>
                        </section>

                        <!-- P4: Budget-aware recommendation panel -->
                        <section aria-labelledby="skills-recommended-heading" class="mt-4 rounded-md border border-rule bg-panel p-4">
                            <h2 id="skills-recommended-heading" class="flex items-center gap-2 text-lg font-semibold text-ink-strong">
                                Recommended <span class="pill pill-neutral" aria-describedby="recommended-source">Calculated</span>
                            </h2>
                            <p class="sub mt-1">
                                Covers required priorities first at their hint-adjusted costs, then fills remaining SP
                                with the cheapest remaining skills. The rule is this tool's heuristic, not a client
                                mechanic.
                            </p>
                            <div v-if="props.recommended.rows.length > 0" class="mt-2">
                                <p class="text-sm text-ink">
                                    <span v-if="props.recommended.count > props.recommended.rows.length">Showing the first </span>
                                    <span class="font-mono tabular-nums">{{ props.recommended.rows.length }}</span>
                                    <span v-if="props.recommended.count > props.recommended.rows.length">
                                        of <span class="font-mono tabular-nums">{{ props.recommended.count }}</span>
                                    </span>
                                    {{ props.recommended.count === 1 ? 'recommended skill costs' : 'recommended skills cost' }}
                                    <span class="font-mono tabular-nums">{{ props.recommended.total }}</span> SP
                                    <template v-if="props.recommended.available !== null">
                                        , and the available balance is <span class="font-mono tabular-nums">{{ props.recommended.available }}</span> SP
                                        <template v-if="props.recommended.available_shortfall !== null && props.recommended.available_shortfall > 0">
                                            , a shortfall of <span class="font-mono tabular-nums">{{ props.recommended.available_shortfall }}</span> SP
                                        </template>
                                        <template v-else>
                                            , leaving <span class="font-mono tabular-nums">{{ props.recommended.available - props.recommended.total }}</span> SP unspent
                                        </template>
                                    </template>.
                                </p>
                                <p class="mt-1 text-xs text-ink-muted" id="recommended-source">
                                    (a) The rule is this tool's own heuristic, not a client mechanic. (b) The fill reuses the cheapest-first ordering. (c) The pool is the run's form's skill list, the trainee profile's "Skills on this form" (unique + innate + awakening, plus acquired event skills). (d) When the budget outlasts the pool, the residual is printed.
                                </p>
                                <ol tabindex="0" aria-label="Recommended skills for this run" class="mt-2 max-h-72 space-y-1 overflow-y-auto text-sm">
                                    <li v-for="skill in props.recommended.rows" :key="skill.id" class="flex items-baseline justify-between gap-3">
                                        <span class="text-ink">{{ skill.name }}</span>
                                        <span class="font-mono tabular-nums text-ink-strong">{{ skill.hint_adjusted_cost }} SP</span>
                                    </li>
                                </ol>
                                <button
                                    type="button"
                                    class="btn btn-primary min-h-11 mt-2" :class="buttonClasses('primary', 'sm')"
                                    :disabled="planned.some(p => props.recommended.rows.some(r => r.id === p)) || addingRecommendation || purchasePending"
                                    @click="addRecommendation"
                                >
                                    {{ addingRecommendation ? 'Adding…' : 'Add recommendation to plan' }}
                                </button>
                            </div>
                            <p v-else class="mt-1 text-sm text-ink-muted">
                                No recommendation is available for the recorded balance and eligible skills.
                            </p>
                            <p v-if="recommendationError" role="alert" class="mt-2 text-sm font-semibold">{{ recommendationError }}</p>
                        </section>

                        <!-- UMAMUSUME_REFERENCE.md §1.1.4: the hint discount ladder, read off the client Learn screen. -->
                        <section aria-labelledby="skills-hints-heading" class="mt-4 rounded-md border border-rule bg-panel p-4">
                            <h2 id="skills-hints-heading" class="text-lg font-semibold text-ink-strong">Hint discounts</h2>
                            <p class="mt-1 text-sm text-ink">
                                The client's Learn screen prints <code>Hint Lvl N</code> above <code>NN% OFF</code>. The
                                displayed cost is <code>base × (1 − discount)</code>, floored to the integer.
                            </p>
                            <ol class="mt-2 grid max-w-sm grid-cols-[1fr_auto] gap-x-6 gap-y-1 text-sm">
                                <li v-for="row in props.hint_discount" :key="String(row.key)" class="contents">
                                    <span class="text-ink">{{ row.label }}</span>
                                    <span class="font-mono tabular-nums text-ink-strong">{{ row.discount }}% off</span>
                                </li>
                            </ol>
                        </section>
                
                        <section
                            v-for="group in props.groups"
                            :key="group.key"
                            :aria-labelledby="`skills-${group.key}-heading`"
                            class="mt-4"
                        >
                            <h2 :id="`skills-${group.key}-heading`" class="text-lg font-semibold text-ink-strong">
                                <span aria-hidden="true" class="font-mono font-bold text-goal-line">{{ group.glyph }}</span>
                                {{ group.label }}
                            </h2>
                
                            <p v-if="group.rows.length === 0" class="mt-2 rounded-md border border-dashed border-rule bg-raised p-3 text-sm text-ink">
                                {{ group.absent }}
                            </p>
                
                            <ol v-else class="mt-2 flex flex-col gap-2">
                                <!-- The required group renders the reorderable local order; the other groups render
                                     the rows as resolved. -->
                                <SkillPlanRow
                                    v-for="(row, index) in (group.key === 'required' ? ordered : group.rows)"
                                    :key="row.id ?? `${group.key}-${row.name}`"
                                    :row="row"
                                    :position="group.key === 'required' ? index + 1 : 1"
                                    :count="group.key === 'required' ? ordered.length : 1"
                                    :hint-pending="hintPending"
                                    :hint-error="hintError && hintError.id === row.id ? hintError.message : null"
                                    :movable="group.key === 'required'"
                                    @move="(delta: number) => move(index, delta)"
                                    @level="(value: string) => saveLevel(row, value)"
                                    @hint="(value: number | null) => saveHint(row, value)"
                                />
                            </ol>
                        </section>
                
                        <!-- The reorder's announcement: the region exists from render, so a move is announced the
                             moment the text lands in it. -->
                        <p role="status" aria-live="polite" class="mt-2 text-sm text-ink-muted">{{ announcement }}</p>
                
                        <!-- The one write: the reordered list, saved through the build target's own Form Request.
                             The other target fields ride along unchanged because the write replaces the object
                             whole. -->
                        <form
                            v-if="props.target !== null && ordered.length > 0"
                            class="mt-4 flex max-w-3xl items-center gap-3"
                            :aria-busy="form.processing"
                            @submit.prevent="save"
                        >
                            <button
                                type="submit"
                                :aria-describedby="form.hasErrors ? 'skills-order-error' : undefined"
                                :disabled="form.processing"
                                class="inline-flex min-h-11 items-center rounded-md primary-action-inset-border bg-primary-action px-5 text-sm font-bold text-on-primary-action disabled:opacity-60"
                            >
                                {{ form.processing ? 'Saving…' : 'Save order' }}
                            </button>
                            <span class="text-xs text-ink-muted">The order above saves as the run's skill priorities.</span>
                            <p
                                v-if="form.hasErrors"
                                id="skills-order-error"
                                ref="alertRef"
                                role="alert"
                                tabindex="-1"
                                class="rounded-md border border-risk bg-raised px-2 py-1 text-sm text-risk"
                            >
                                <span v-for="(message, key) in form.errors" :key="key" class="block">{{ message }}</span>
                            </p>
                        </form>
                        <p v-else-if="props.target === null" class="mt-2 text-sm text-ink-muted" role="status">
                            Nothing to save: a run with no build target has no priority list to reorder.
                        </p>
                
<!-- The acquired/skipped status write (F2, plan §9.6 ruling 5). The build target is a plan;
                             the acquisition status is a record of what the run actually has. The two are separate
                             writes on separate routes so one cannot overwrite the other. This form POSTs through
                             `runs.skills.sync`, the same Form Request the 2.0.0 record screen used. -->
                        <AcquisitionStatusEditor
                            v-if="props.run.skills_sync_url !== ''"
                            class="mt-6"
                            :action="props.run.skills_sync_url"
                            :groups="props.groups"
                            :options="props.acquisition_options"
                        />
            </div>
        </details>
    </CareerLayout>
</template>
