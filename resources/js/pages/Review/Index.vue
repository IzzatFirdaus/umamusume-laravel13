<script setup lang="ts">
import ReviewFeedback from '../../components/review/ReviewFeedback.vue';
import { reviewReceipt } from '../../components/review/reviewReceipt';
import AppLayout from '../../layouts/AppLayout.vue';
// FQ-10: `CandidateForm` renders on `Review/Detail.vue`; the queue links to it instead.
import ProvenanceBadge from '../../components/ProvenanceBadge.vue';
import Pagination from '../../components/ui/Pagination.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

interface Candidate {
    id: number;
    proposed_name: string;
    proposed_name_ja: string | null;
    match_tier: string;
    match_tier_label: string;
    entity: string;
    source_key: string;
    created_at: string;
    suggestion: string | null;
    review_url: string;
}

interface Paginator<T> {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
}

const props = defineProps<{
    candidates: Paginator<Candidate>;
    filters: { entity: string; match_tier: string };
    neverFetched: boolean;
    queueUrl: string;
    databaseUrl: string;
    nextReviewUrl: string | null;
    /** Candidates whose verdict landed today (`status` left `Pending`, counted on `updated_at`). */
    resolvedToday: number;
    /** Total candidates resolved (all-time, non-Pending). */
    resolvedCount: number;
    /** Pending candidates across the whole queue (all-time), unaffected by the applied filters (D08). */
    pendingCount: number;
}>();

function goToPage(page: number): void {
    if (pending.value) return;
    pending.value = true;
    router.get(props.queueUrl, { ...props.filters, page }, {
        preserveState: true, preserveScroll: true, onFinish: () => { pending.value = false; },
    });
}

/*
 * Progress is measured against the whole queue, not the page.
 *
 * `candidates.total` is every Pending row the paginator counts, so "resolved" is the complement of
 * what is still pending: the queue this screen lists IS the unresolved set, which is why the count
 * runs downward as verdicts land rather than upward. Reported as resolved-of-total so the bar fills
 * as the Trainer works, which is the reading a progress bar invites.
 */
const resolvedCount = computed<number>(() => props.resolvedCount);
// D08: the all-time total is global pending + global resolved; the filtered `candidates.total` only
// drives the visible page and the selected pending tile, never the progress denominator.
const totalCount = computed<number>(() => props.resolvedCount + props.pendingCount);
const progressPercent = computed<number>(() => (totalCount.value === 0 ? 0 : Math.round((resolvedCount.value / totalCount.value) * 100)));

const th = 'border-b border-rule px-2 py-2 text-left text-xs font-semibold text-ink-strong';
const thNum = 'border-b border-rule px-2 py-2 text-right text-xs font-semibold text-ink-strong';
const td = 'border-b border-rule px-2 py-2 align-top text-sm text-ink';

function badgeFor(tier: string, sourceKey: string): { state: 'estimated' | 'unknown'; title: string } {
    return tier === 'Fuzzy'
        ? { state: 'estimated', title: `Fuzzy match from ${sourceKey}` }
        : { state: 'unknown', title: `No match from ${sourceKey}` };
}

// ADR-0037: the entity travels in the candidate payload, not in a schema column. Name the kind in
// the client's own vocabulary so a race row cannot read as a trainee whose Confirm would 500.
function entityLabel(entity: string): string {
    return entity === 'race' ? 'Race' : entity === 'umamusume' ? 'Trainee Umamusume' : 'Unknown kind';
}

// N2.8: the 304-row backlog is disposable without a Confirm button. Selection is local to this page;
// the write is one Reject-only POST with a Form Request and a transaction on the server.
const feedback = ref<InstanceType<typeof ReviewFeedback> | null>(null);
const pending = ref(false);
function interrupted(): false {
    feedback.value?.interrupted();
    return false;
}

const selected = ref<number[]>([]);
const visible = computed(() => props.candidates.data.map(row => row.id));
// A repeated identity makes even one checkbox refer to multiple rows. Never silently deduplicate.
const ambiguous = computed(() => new Set(visible.value).size !== visible.value.length);
const allSelected = computed(() => visible.value.length > 0 && visible.value.every(id => selected.value.includes(id)));

watch([() => props.candidates.current_page, () => props.filters.entity, () => props.filters.match_tier, visible],
    ([page, entity, tier, ids], [oldPage, oldEntity, oldTier]) => {
        selected.value = !ambiguous.value && page === oldPage && entity === oldEntity && tier === oldTier
            ? selected.value.filter(id => ids.includes(id)) : [];
    });

function toggleAll(): void {
    if (!pending.value && !ambiguous.value) selected.value = allSelected.value ? [] : [...visible.value];
}

function bulkReject(): void {
    const ids = selected.value.filter(id => visible.value.includes(id));
    if (pending.value || ambiguous.value || !ids.length || ids.length !== selected.value.length) return;
    pending.value = true;
    router.post('/review/bulk', { ids, status: 'Rejected', ...props.filters, page: props.candidates.current_page }, {
        preserveScroll: true,
        onBeforeUpdate: reviewReceipt('bulk', ids, props.candidates.current_page, props.filters),
        onSuccess: page => {
            if (page.component === 'Review/Index' && !page.props.reviewFeedback) selected.value = [];
        },
        onCancel: interrupted, onHttpException: interrupted, onNetworkError: interrupted,
        onFinish: () => { pending.value = false; },
    });
}

function applyFilters(event: Event): void {
    if (pending.value) return;
    const data = new FormData(event.target as HTMLFormElement);
    pending.value = true;
    router.get(props.queueUrl, {
        entity: String(data.get('entity') ?? ''),
        match_tier: String(data.get('match_tier') ?? ''),
    }, { preserveState: true, onFinish: () => { pending.value = false; } });
}
</script>

<template>
    <AppLayout>
        <Head title="Confirm or reject matches" />
        <template #eyebrow>Review queue</template>
        <template #title>Confirm or reject matches</template>

        <p class="mt-1 max-w-3xl text-sm text-ink-muted">
            Compare the imported name with the catalog and record a verdict for each case.
            If the importer cannot fuzzy-match any record, the row has no suggestion.
        </p>
        <dl class="mt-4 grid grid-cols-3 gap-2 rounded-md border border-rule-soft bg-panel p-3">
            <div>
                <dt class="text-xs text-ink-muted">{{ filters.entity || filters.match_tier ? 'Pending in this view' : 'Pending' }}</dt>
                <dd class="font-mono text-lg font-semibold tabular-nums text-ink-strong" data-testid="pending-count">{{ candidates.total }}</dd>
            </div>
            <div>
                <dt class="text-xs text-ink-muted">Resolved today</dt>
                <dd class="font-mono text-lg font-semibold tabular-nums text-ink-strong">{{ resolvedToday }}</dd>
            </div>
            <div>
                <dt class="text-xs text-ink-muted">Rows shown</dt>
                <dd class="font-mono text-lg font-semibold tabular-nums text-ink-strong">{{ candidates.data.length }}</dd>
            </div>
        </dl>

        <ReviewFeedback ref="feedback" />
        <p v-if="pending" role="status" class="mt-3 text-sm text-ink">Updating queue…</p>
        <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
            <form :key="JSON.stringify(props.filters)" class="flex w-full flex-wrap items-end gap-3 sm:w-auto" @submit.prevent="applyFilters">
                <label class="grid grow gap-1 text-xs font-medium text-ink-muted">
                    Entity
                    <select :disabled="pending" name="entity" class="min-h-11 rounded-md border border-rule bg-raised px-2 text-sm text-ink">
                        <option value="">All kinds</option>
                        <option value="race" :selected="props.filters.entity === 'race'">Race</option>
                        <option value="umamusume" :selected="props.filters.entity === 'umamusume'">Trainee Umamusume</option>
                    </select>
                </label>
                <label class="grid grow gap-1 text-xs font-medium text-ink-muted">
                    Match tier
                    <select :disabled="pending" name="match_tier" class="min-h-11 rounded-md border border-rule bg-raised px-2 text-sm text-ink">
                        <option value="">All tiers</option>
                        <option value="Fuzzy" :selected="props.filters.match_tier === 'Fuzzy'">Fuzzy</option>
                        <option value="None" :selected="props.filters.match_tier === 'None'">None</option>
                    </select>
                </label>
                <button :disabled="pending" type="submit" class="min-h-11 grow rounded-md border border-rule bg-raised px-3 text-sm font-semibold text-ink hover:bg-panel sm:grow-0">Apply filters</button>
            </form>

            <Link
                :inert="pending"
                v-if="nextReviewUrl"
                :href="nextReviewUrl"
                class="primary-action-inset-border inline-flex min-h-11 w-full items-center justify-center rounded-full bg-primary-action px-4 text-sm font-semibold text-on-primary-action hover:bg-primary-action/90 sm:w-auto"
            >
                Review next pending case
            </Link>
        </div>

        <!-- Two different absences. A queue someone has worked through is empty for a reason, and a
             database nobody has ever fetched has never had anything to review; telling a Trainer to run
             the fetch when they cleared six candidates an hour ago is the wrong instruction (R-27). -->
         <p
             v-if="candidates.data.length === 0 && neverFetched"
             class="mt-8 rounded-md border border-dashed border-rule bg-panel p-6 text-sm text-ink-muted"
         >
            Nothing pending. This database has never been fetched, so there is nothing here yet. Run
            <code>php artisan uma:fetch</code> to populate.
        </p>
        <p
             v-else-if="!candidates.data.length && (filters.entity || filters.match_tier)"
             class="mt-4 text-sm text-ink-muted"
        >
            No pending candidates match these filters. Choose all kinds and tiers to see the full queue.
        </p>
        <p
             v-else-if="candidates.data.length === 0"
             class="mt-8 rounded-md border border-dashed border-rule bg-panel p-6 text-sm text-ink-muted"
         >
            Nothing pending. Every match the engine could not decide has had your verdict. The rows it
            promoted are on the <Link :href="databaseUrl" class="inline-flex min-h-11 items-center underline">Database screens</Link>.
        </p>

        <template v-else>
            <div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1">
                <div
                    class="h-2 min-w-16 flex-1 overflow-hidden rounded-full bg-sunken"
                    role="progressbar"
                    aria-label="All-time review progress"
                    :aria-valuenow="resolvedCount"
                    :aria-valuemin="0"
                    :aria-valuemax="totalCount"
                >
                    <div
                        class="h-full rounded-full bg-green-deep transition-[width] duration-150 ease-out motion-reduce:transition-none"
                        :style="{ width: `${progressPercent}%` }"
                    />
                </div>
                <p class="text-xs text-ink-muted">{{ resolvedCount }} of {{ totalCount }} resolved, all time</p>
            </div>

            <h2 class="mt-5 text-lg font-semibold text-ink-strong">Pending cases</h2>

            <p v-if="ambiguous" role="alert" class="mt-3 text-sm text-risk">
                This page lists the same candidate more than once. Selection is unavailable.
                <a href="/review" class="inline-flex min-h-11 items-center underline">Reload queue</a>
            </p>
            <!-- Reject is the only bulk verdict: a race candidate cannot be promoted by this queue. -->
            <div class="mt-3 flex flex-wrap items-center gap-3 rounded-md border border-rule bg-panel px-3 py-2">
                <button
                    type="button"
                    class="min-h-11 rounded-md border border-risk sm:order-last bg-raised px-3 text-sm font-semibold text-risk disabled:cursor-not-allowed disabled:border-rule-soft disabled:bg-panel disabled:text-ink-muted"
                    :disabled="pending || ambiguous || selected.length === 0"
                    data-testid="bulk-reject"
                    @click="bulkReject"
                >
                    {{ selected.length ? `Reject ${selected.length} selected` : 'Reject selected' }}
                </button>
                <p v-if="selected.length > 0" role="status" class="text-xs text-ink-muted">
                    {{ selected.length }} of {{ candidates.data.length }} rows on this page selected.
                </p>
            </div>

            <!-- The region is the scrollport (KI-150): main carries `container-type`, so a page-level
                 sticky header is a no-op, while a sticky header inside this capped region pins against
                 the region's own scroll and keeps the column headings beside every row. -->
            <div class="review-region mt-3 min-w-0 max-h-128 overflow-auto scroll-p-2 rounded-md border border-rule bg-raised" role="region" tabindex="0" aria-label="Pending match candidates, scrollable">
                <table class="review-queue w-full min-w-2xl border-collapse md:min-w-0">
                    <caption class="sr-only">Pending candidates and their match evidence</caption>
                    <thead>
                        <tr>
                            <th scope="col" :class="th">
                                <!-- The label is the 44px house hit area; the native box stays 20px. -->
                                <label class="inline-flex h-11 w-11 cursor-pointer items-center justify-center">
                                    <input :disabled="pending || ambiguous" type="checkbox" data-testid="select-all" :checked="allSelected" @change="toggleAll" aria-label="Select all rows on this page" class="size-5 shrink-0 cursor-pointer rounded border border-rule accent-chrome focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring disabled:cursor-not-allowed" />
                                </label>
                                <span class="sr-only">Select</span>
                            </th>
                            <th scope="col" :class="th">Imported record</th>
                            <th scope="col" :class="th">Suggested match</th>
                            <th scope="col" :class="th">Evidence</th>
                            <th scope="col" :class="thNum"><span class="sr-only">Review</span></th>
                        </tr>
                    </thead>
                    <tbody id="review-results">
                        <tr v-for="(candidate, index) in props.candidates.data" :key="ambiguous ? `row-${index}` : candidate.id">
                            <td :class="td">
                                <label class="inline-flex h-11 w-11 cursor-pointer items-center justify-center">
                                    <input :disabled="pending || ambiguous" type="checkbox" :value="candidate.id" v-model="selected" :aria-label="`Select ${candidate.proposed_name}`" class="size-5 shrink-0 cursor-pointer rounded border border-rule accent-chrome focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring disabled:cursor-not-allowed" />
                                </label>
                            </td>
                            <td :class="td" data-label="Imported record">
                                <b class="text-ink-strong">{{ candidate.proposed_name }}</b>
                                <span v-if="candidate.proposed_name_ja" lang="ja" class="block text-xs text-ink-muted">
                                    {{ candidate.proposed_name_ja }}
                                </span>
                                <span class="mt-0.5 block text-xs text-ink-muted">
                                    {{ entityLabel(candidate.entity) }} · from {{ candidate.source_key }}
                                    <time :datetime="candidate.created_at"> · {{ candidate.created_at }}</time>
                                </span>
                            </td>
                            <td :class="td" data-label="Suggested match">{{ candidate.suggestion ?? 'No suggestion' }}</td>
                            <td :class="td" data-label="Evidence">
                                <!-- DESIGN.md §5(b): the badge owns the one state word. "None" beside
                                     "Unknown" named one absent match twice, so it is printed only on
                                     the suggested rows; the no-suggestion row keeps "No suggestion"
                                     in its match column and the badge in Evidence. -->
                                <span v-if="candidate.match_tier === 'Fuzzy'" class="mr-1">{{ candidate.match_tier_label }}</span>
                                <ProvenanceBadge
                                    :state="badgeFor(candidate.match_tier, candidate.source_key).state"
                                    :title="badgeFor(candidate.match_tier, candidate.source_key).title"
                                />
                            </td>
                            <td :class="[td, 'text-right']">
                                <Link
                                    :inert="pending"
                                    :href="candidate.review_url"
                                    :aria-label="`Review ${candidate.proposed_name}`"
                                    data-testid="review-detail-link"
                                    class="inline-flex min-h-11 items-center rounded-md border border-rule px-3 text-sm font-medium text-ink hover:text-ink-strong transition-colors duration-150 ease-out"
                                >Review</Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- The pager travels with the queue and sits directly under the results, before the two
                 reference cards, so a Trainer pages without scrolling past the explanation. It used to
                 carry a bare `sticky bottom-0`, which is a no-op here: `main` sets `container-type:
                 inline-size` for the responsive grid (AppLayout.vue:616) and containment ends
                 `position: sticky` for every descendant. The declaration promised a pin the browser
                 never painted, so it is gone rather than left as a false expectation. Filed as KI-150.
                 (AUD-20261102-021 F-04) -->
            <!-- Full-bleed across the shell band, without negative margins. The band sets
                 `px-4 md:px-[26px]`, so `-mx-4 md:-mx-8` pulled 32px out at `md` where only 26px of
                 padding existed — 6px of overflow per side, which is what the v3 audit measured as
                 `/review` scrolling to 1446px in a 1440px viewport (UX-07). The divider and the panel
                 background still run the band's full inner width; they stop at the padding the shell
                 actually guarantees. -->
            <fieldset :disabled="pending"
                class="min-w-0 z-10 mt-4 border-t border-rule bg-panel py-3"
                data-testid="review-pager"
            >
                <Pagination
                    :page="props.candidates.current_page"
                    :pages="props.candidates.last_page"
                    :from="props.candidates.from ?? 0"
                    :to="props.candidates.to ?? 0"
                    :total="props.candidates.total"
                    noun="candidates"
                    @navigate="goToPage"
                />
            </fieldset>

            <!-- The wireframe's two reference cards, side by side (`review.html:103-135`). They
                 are open on the page below the queue and its pager; the 2,700px ceiling
                 `review.spec.ts` measures still holds with them visible. -->
            <div class="mt-4 grid gap-4 g-side">
                <section class="card" aria-labelledby="review-signals-heading">
                    <h2 id="review-signals-heading">How a match is decided</h2>

                    <div class="mt-3 overflow-x-auto" role="region" tabindex="0" aria-label="How a match is decided, scrollable">
                        <table class="t w-full text-sm">
                            <caption class="sr-only">The signals a match is decided on and what each is worth</caption>
                        <thead>
                            <tr class="text-left text-xs text-ink-muted">
                                <th scope="col" class="pb-1 font-semibold">Signal</th>
                                <th scope="col" class="pb-1 font-semibold">Weight</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rule">
                            <tr>
                                <td class="py-2">Exact name match</td>
                                <td class="py-2 text-ink-muted">Eligible for automatic matching</td>
                            </tr>
                            <tr>
                                <td class="py-2">Japanese name match</td>
                                <td class="py-2 text-ink-muted">Decisive when the romanised form differs</td>
                            </tr>
                            <tr>
                                <td class="py-2">Known alias</td>
                                <td class="py-2 text-ink-muted">Eligible for automatic matching</td>
                            </tr>
                            <tr>
                                <td class="py-2">Fuzzy spelling</td>
                                <td class="py-2 text-ink-muted">Suggested for manual review</td>
                            </tr>
                        </tbody>
                    </table>
                    </div>

                    <p class="note mt-3 text-xs text-ink-muted">
                        A fuzzy match is <b>never</b> applied automatically. The importer may offer it;
                        only a Trainer may accept it.
                    </p>
                </section>

                <section class="card" aria-labelledby="review-why-heading">
                    <h2 id="review-why-heading">Why this exists</h2>

                    <p class="mt-2 text-sm text-ink-muted">
                        Careers and Veterans use the matched catalog record for the trainee's aptitudes,
                        growth rates and unique skill. Check the specific form before you confirm.
                    </p>

                </section>
            </div>
        </template>
    </AppLayout>
</template>

<style scoped>
/*
 * Column headings stay with their rows while the queue scrolls. The wrapper is the scrollport
 * (KI-150): `main` carries `container-type: inline-size`, so a page-level sticky header is a no-op,
 * while a header inside this capped, overflowing region pins against the region's own scroll.
 * `--color-raised` is the opaque table surface in both themes, so rows never read through the header.
 */
.review-region thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    background-color: var(--color-raised);
}

/* The 20px box sits in a 44px label; the label carries the visible focus ring. */
.review-region label:has(input:focus-visible) {
    outline: 2px solid var(--color-ring);
    outline-offset: 2px;
    border-radius: var(--radius-md);
}

/*
 * Below md the wide queue table cannot fit 320/390px: `min-w-2xl` (672px) pushed the Review action
 * out of the scrollport, so the primary control read as clipped until a horizontal swipe. The rows
 * stack instead: each row keeps the table/row/cell roles (so headings, row labelling and the bulk
 * scope are unchanged) and prints its own short field label above each cell. The region keeps its
 * cap and scrolls only vertically; no horizontal scroll is needed to reach Review.
 */
@media (max-width: 767px) {
    .review-queue {
        min-width: 0;
    }

    .review-queue,
    .review-queue tbody {
        display: block;
    }

    /* Select-all stays visible (and pinned) above the stacked rows; the text headings are
       visually hidden but remain in the accessibility tree, and each cell prints its own label. */
    .review-queue thead {
        position: sticky;
        top: 0;
        z-index: 10;
        display: block;
        background-color: var(--color-raised);
    }

    .review-queue thead tr {
        display: flex;
        align-items: center;
        border-bottom: 1px solid var(--color-rule-soft);
    }

    .review-queue thead th {
        position: static;
        border-bottom: 0;
        padding: 0;
    }

    /* Visually hidden, still named for assistive tech: font-size 0 keeps the 1px box from
       reporting an overflowing scrollWidth to the cell-clipping check. */
    .review-queue thead th:not(:first-child) {
        position: absolute;
        width: 1px;
        height: 1px;
        margin: -1px;
        overflow: hidden;
        clip-path: inset(50%);
        white-space: nowrap;
        font-size: 0;
        line-height: 0;
    }

    /* Checkbox, imported record and the Review action share the first row, so the primary
       action sits beside the row it serves instead of under the evidence. */
    .review-queue tbody tr {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: start;
        column-gap: 0.25rem;
        border-bottom: 1px solid var(--color-rule-soft);
    }

    .review-queue td {
        display: block;
        min-width: 0;
        border-bottom: 0;
        overflow-wrap: anywhere;
    }

    .review-queue td:first-child {
        grid-column: 1;
        grid-row: 1;
    }

    .review-queue td:nth-child(2) {
        grid-column: 2;
        grid-row: 1;
    }

    .review-queue td:nth-child(5) {
        grid-column: 3;
        grid-row: 1;
    }

    .review-queue td:nth-child(3),
    .review-queue td:nth-child(4) {
        grid-column: 2 / -1;
    }

    .review-queue td[data-label]::before {
        content: attr(data-label);
        display: block;
        margin-bottom: 0.125rem;
        font-size: var(--text-xs);
        line-height: 1.25rem;
        color: var(--color-ink-muted);
    }
}
</style>
