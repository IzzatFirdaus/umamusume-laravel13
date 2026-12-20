<script setup lang="ts">
/*
 * Review a match (`review-detail.html`), HFW-aligned 2026-10-31.
 *
 * HFW-OVERRIDE (copy: "Proposed", not the wireframe's "Chosen") — the wireframe marks this row
 * pill-positive `Chosen`; this page prints `Proposed`, because the engine's proposal is not the
 * Trainer's decision until Confirm, and this screen exists because those two differ.
 *
 * Two markers were drafted here and withdrawn before landing, because neither was a divergence:
 * the `.g-2` band is the sanctioned container-query port of the wireframe's own `grid g-2`
 * (`layout-grid.css:8-10`), and the back link now sits in the head band, which is where
 * `review-detail.html:61-63` puts it. An override records a deviation, not a translation.
 */
import ReviewFeedback from '../../components/review/ReviewFeedback.vue';
import { reviewReceipt } from '../../components/review/reviewReceipt';
import AppLayout from '../../layouts/AppLayout.vue';
import CandidateForm from '../../components/review/CandidateForm.vue';
import AbsenceValue from '../../components/AbsenceValue.vue';
import PageHeader from '../../components/ui/PageHeader.vue';
import ProvenanceBadge from '../../components/ProvenanceBadge.vue';
import StatusPill from '../../components/StatusPill.vue';
import { LinkButton } from '../../components/Form';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Candidate {
    id: number;
    proposed_name: string;
    proposed_name_ja: string | null;
    entity: string;
    match_tier: string;
    match_tier_label: string;
    source_key: string;
    external_ref: string | null;
    created_at: string;
    suggestion: string | null;
    suggested_umamusume_id: number | null;
    status: string;
}

const props = defineProps<{
    candidate: Candidate;
    bestMatch: BestMatch | null;
    otherForms: OtherForm[];
    hasAlias: boolean;
    aliasLanguages: { value: string; label: string }[];
    queueUrl: string;
    resolveUrl: string;
    reopenUrl: string;
    /** The validated queue scope (D12): entity and match tier carried through back, next and verdict. */
    filters: { entity: string; match_tier: string };
}>();

/*
 * The form owns the `useForm`, so the other-candidate row's "Use this" action calls into it rather
 * than carrying a second copy of the submit contract (`CandidateForm`'s exposed `chooseRecord`).
 * Typed narrowly to the one method the page uses.
 */
const candidateForm = ref<{ processing: boolean; chooseRecord: (id: number) => void } | null>(null);

const feedback = ref<InstanceType<typeof ReviewFeedback> | null>(null);
const pending = ref(false);
const currentQueuePage = (): number => {
    const page = Number(new URL(props.queueUrl, window.location.href).searchParams.get('page') ?? 1);

    return Number.isFinite(page) && page > 0 ? page : 1;
};
function interrupted(): false {
    feedback.value?.interrupted();
    return false;
}

const reopen = (): void => {
    if (pending.value || props.candidate.status === 'Pending') return;
    pending.value = true;
    router.post(props.reopenUrl, { expected_status: props.candidate.status }, {
        onBeforeUpdate: reviewReceipt('reopen', [props.candidate.id], currentQueuePage(), props.filters),
        onCancel: interrupted, onHttpException: interrupted, onNetworkError: interrupted,
        onFinish: () => { pending.value = false; },
    });
};


interface BestMatch {
    id: number;
    slug: string;
    name: string;
    name_ja: string | null;
    costume: string | null;
    catalog_url: string;
    aliases: { id: number; name: string; language: string }[];
    aptitudes: { key: string; label: string; letter: string | null }[];
    /**
     * The rarity mark the HFW draws on this card (`review-detail.html:90`). Derived server-side from
     * the trainee's own character cards (`ReviewController@show()`, the same expression
     * `CatalogController` uses). Null when the trainee has no card row — the card then states the
     * absence in words rather than printing a zero-star mark.
     */
    max_rarity: { label: string; stars: number } | null;
}

interface OtherForm {
    id: number;
    name: string;
    costume: string | null;
    slug: string;
}

/*
 * The question the page asks, so the head and the document title read the same.
 *
 * It follows the candidate's entity, which is the same field the queue uses to label the row
 * (`Review/Index.vue`: entity === 'race' ? 'Race' : 'Trainee Umamusume'). A hardcoded "trainee"
 * asked the wrong question on every race-origin candidate while the queue row above it said
 * "Race" - TD-02 in the 2026-11-22 browser review, still present at the 2026-12-07 baseline.
 */
const heading = computed<string>(() =>
    props.candidate.entity === 'race' ? 'Is this the right race?' : props.candidate.entity === 'umamusume'
        ? 'Is this the right trainee?' : 'Review an unknown record type',
);

/**
 * What the page costs if it is answered wrong, stated once, next to the decision.
 *
 * A matched name propagates: the catalog row it resolves to is what the career, the veteran record
 * and every screen downstream name the trainee by, so a wrong answer is not a wrong word on this
 * page - it is a wrong trainee on four.
 */
const consequence =
    'Careers, Veteran records and the Legacy Lab use the catalog entry you confirm.';

/** The queue's own pill mapping, kept in step with it by a spec rather than by an import. */
function pillFor(tier: string): { label: string; variant: 'warning' | 'neutral' } {
    return tier === 'Fuzzy' ? { label: 'Fuzzy', variant: 'warning' } : { label: 'No match', variant: 'neutral' };
}

/** A suggestion the engine could not confirm is `estimated`; no suggestion at all is `unknown`. */
function badgeFor(tier: string, sourceKey: string): { state: 'estimated' | 'unknown'; title: string } {
    const estimated = tier === 'Fuzzy';

    return {
        state: estimated ? 'estimated' : 'unknown',
        title: estimated
            ? `Fuzzy match from ${sourceKey}.`
            : `No catalog row fuzzy-matches this name (source ${sourceKey}).`,
    };
}
</script>

<template>
    <AppLayout>
        <Head :title="heading" />
        <ReviewFeedback ref="feedback" />
        <!--
            One `h1`, in the head band, with the way back in its action row.

            `review-detail.html:61-63` puts `Back to queue` inside `.hrow`, beside the title. The
            footer link this page used to carry is gone rather than duplicated: two ways out of one
            screen is H7's duplicate affordance, and NRM-4 wants the same position to mean the same
            thing, which on every other detail screen is the head band.
        -->
        <template #head>
            <PageHeader eyebrow="Review" :title="heading">
                <template #actions>
                    <LinkButton :href="props.queueUrl" variant="secondary">Back to the queue</LinkButton>
                </template>
            </PageHeader>
        </template>

        <div class="w-full">
            <!-- Source and candidate side by side in one row: the question this screen asks is a
                 comparison, so the two halves of it are read together rather than stacked.

                 `g-2` rather than `min-[1081px]:grid-cols-2`: the viewport query ignored the
                 shell-width preference and left the band two-up inside Compact. The container
                 primitive is the one every other page uses (`layout-grid.css:25-35`), and it still
                 stacks under 585px, which the wireframe's own 820px crossing does too. -->
            <div class="grid gap-4 g-2">
                <section class="card" aria-labelledby="review-source-heading">
                    <h2 id="review-source-heading" class="text-lg font-semibold text-ink-strong">Source</h2>
                    <p class="mt-1 text-xs text-ink-muted">What the text said, verbatim.</p>

                    <div
                        class="mt-3 rounded-md border border-rule-soft bg-raised px-3 py-2.5 text-sm"
                        data-testid="review-source-text"
                    >
                        <!-- The received name stays a heading: it is the subject of the page, and the
                             browser spec addresses it by role and name. -->
                        <h3 class="text-base font-semibold text-ink-strong">
                            {{ props.candidate.proposed_name }}
                        </h3>
                        <span v-if="props.candidate.proposed_name_ja" lang="ja" class="text-ink-muted">
                            {{ props.candidate.proposed_name_ja }}
                        </span>
                        <p class="mt-1 break-words font-mono text-xs text-ink-muted">
                            {{ props.candidate.source_key }} ·
                            <time :datetime="props.candidate.created_at">{{ props.candidate.created_at }}</time>
                        </p>
                        <p v-if="props.candidate.external_ref" class="mt-1 break-words text-xs text-ink-muted">
                            Source ID <span class="font-mono">{{ props.candidate.external_ref }}</span>
                        </p>
                    </div>

                    <!-- A costume tag is a trainee concept: it narrows a trainee record to one form.
                         A race candidate has no forms to narrow, so the advice would be about a field
                         that is not on the record at all. -->
                    <p v-if="props.candidate.entity === 'umamusume'" class="note mt-3 text-xs text-ink-muted">
                        A bracketed costume tag is part of the match: it narrows the record to one form.
                        Stripping it would leave a trainee with several costumes indistinguishable.
                    </p>
                </section>

                <!-- The wireframe gives the proposed record the page's one pick border
                     (`review-detail.html`); the border is the decision's target, not a selected state. -->
                <section class="card" :class="props.bestMatch ? 'is-picked' : ''" aria-labelledby="review-best-heading">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 id="review-best-heading" class="text-lg font-semibold text-ink-strong">
                            {{ props.bestMatch ? 'Best match' : 'No match' }}
                        </h2>
                        <StatusPill
                            v-if="props.candidate.match_tier === 'Fuzzy'"
                            :label="pillFor(props.candidate.match_tier).label"
                            :variant="pillFor(props.candidate.match_tier).variant"
                            size="sm"
                        />
                        <ProvenanceBadge
                            v-else
                            :state="badgeFor(props.candidate.match_tier, props.candidate.source_key).state"
                            :title="badgeFor(props.candidate.match_tier, props.candidate.source_key).title"
                        />
                    </div>

                    <template v-if="props.bestMatch">
                        <p class="mt-2 text-base font-semibold text-ink-strong">
                            <LinkButton :href="props.bestMatch.catalog_url" variant="secondary">
                                {{ props.bestMatch.name }}
                            </LinkButton>
                            <span v-if="props.bestMatch.name_ja" lang="ja" class="text-sm font-medium text-ink-muted">
                                {{ props.bestMatch.name_ja }}
                            </span>
                        </p>

                        <!-- The rarity mark the HFW draws beside the name (`review-detail.html:90`).
                             Present when the trainee has a character card; when none exists the mark
                             states the absence in words instead of printing a zero-star reading. -->
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <span v-if="props.bestMatch.max_rarity" class="pill pill-neutral">
                                {{ props.bestMatch.max_rarity.label }}
                            </span>
                            <template v-else>
                                <span class="pill pill-neutral">Rarity not recorded</span>
                                <p class="note mt-1 text-xs text-ink-muted">
                                    No character card is stored for this record, so the rarity mark states the
                                    absence.
                                </p>
                            </template>
                        </div>

                        <ul v-if="props.bestMatch.aptitudes.length > 0" class="mt-2 flex list-none flex-wrap gap-1.5">
                            <li
                                v-for="axis in props.bestMatch.aptitudes"
                                :key="axis.key"
                                class="pill pill-outline"
                            >
                                {{ axis.label }}
                                <AbsenceValue
                                    v-if="!axis.letter"
                                    compact
                                    reason="The catalog records no aptitude letter for this axis."
                                />
                                <span v-else>{{ axis.letter }}</span>
                            </li>
                        </ul>

                        <table class="t mt-3 w-full text-sm">
                            <caption class="sr-only">The proposed catalog record</caption>
                            <tbody class="divide-y divide-rule">
                                <tr>
                                    <th scope="row" class="py-1.5 text-left font-normal text-ink-muted">Costume</th>
                                    <td class="py-1.5">
                                        <AbsenceValue
                                            v-if="!props.bestMatch.costume"
                                            compact
                                            reason="The catalog records no costume tag for this record."
                                        />
                                        <span v-else>{{ props.bestMatch.costume }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" class="py-1.5 text-left font-normal text-ink-muted">Catalog ID</th>
                                    <td class="py-1.5 break-words font-mono text-xs">
                                        {{ props.bestMatch.id }} · {{ props.bestMatch.slug }}
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" class="py-1.5 text-left font-normal text-ink-muted">Matched on</th>
                                    <td class="py-1.5">{{ props.candidate.match_tier_label }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="py-1.5 text-left font-normal text-ink-muted">Known aliases</th>
                                    <td class="py-1.5">
                                        <ul v-if="props.bestMatch.aliases.length" class="list-none space-y-1">
                                            <li v-for="alias in props.bestMatch.aliases" :key="alias.id">
                                                <span :lang="alias.language === 'Japanese' ? 'ja' : undefined">{{ alias.name }}</span>
                                                <span class="ml-1 text-xs text-ink-muted">{{ alias.language }}</span>
                                            </li>
                                        </ul>
                                        <AbsenceValue v-else compact reason="No aliases are recorded for this catalog entry." />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </template>

                    <p v-else class="mt-2 text-sm text-ink-muted">
                        The importer did not find a close enough catalog name to suggest a match.
                    </p>
                </section>
            </div>

            <!-- The other forms of the same trainee. A costume is a bracketed prefix inside the name,
                 not a column, so two forms share a name and differ in growth. Listing them apart
                 rather than collapsing them is what makes the costume tag above mean anything. -->
            <section class="card mt-5" aria-labelledby="review-others-heading">
                <h2 id="review-others-heading" class="text-lg font-semibold text-ink-strong">
                    Other candidates
                </h2>

                <table class="t mt-3 w-full text-sm">
                    <caption class="sr-only">The records this name could refer to, and why each is listed</caption>
                    <thead>
                        <tr class="text-left text-xs text-ink-muted">
                            <th scope="col" class="pb-1 font-semibold">Record</th>
                            <th scope="col" class="pb-1 font-semibold">Kind</th>
                            <th scope="col" class="pb-1 font-semibold">Why it is listed</th>
                            <th scope="col" class="pb-1 text-right font-semibold"><span class="sr-only">State</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        <tr v-if="props.bestMatch">
                            <td class="py-2">
                                {{ props.bestMatch.name }}
                                <span v-if="props.bestMatch?.costume" class="text-ink-muted">
                                    · [{{ props.bestMatch.costume }}]
                                </span>
                            </td>
                            <td class="py-2">{{ props.candidate.match_tier_label }}</td>
                            <td class="py-2 text-ink-muted">
                                {{ badgeFor(props.candidate.match_tier, props.candidate.source_key).title }}
                            </td>
                            <td class="py-2 text-right">
                                <span class="pill pill-positive">Proposed</span>
                            </td>
                        </tr>
                        <tr v-for="form in props.otherForms" :key="form.id">
                            <td class="py-2">{{ form.name }}</td>
                            <td class="py-2">Same trainee</td>
                            <td class="py-2 text-ink-muted">
                                A different catalog form{{ form.costume ? ` ([${form.costume}])` : '' }}.
                            </td>
                            <td class="py-2 text-right">
                                <!-- "Use this" is a real action, not a state label: the HFW makes
                                     the other form an answer (`review-detail.html:109`). It adopts
                                     that record and commits in one press, through the form that owns
                                     the submit contract (`CandidateForm`'s exposed `chooseRecord`). -->
                                <button
                                    type="button"
                                    v-if="props.candidate.status === 'Pending' && props.candidate.entity === 'umamusume'"
                                    :disabled="candidateForm?.processing"
                                    :aria-label="`Confirm form ${form.name} as the match`"
                                    class="inline-flex min-h-11 items-center justify-center rounded-full border border-rule bg-raised px-3 text-sm font-semibold text-ink-strong transition-colors duration-150 ease-out hover:bg-panel"
                                    @click="candidateForm?.chooseRecord(form.id)"
                                >
                                    Confirm form
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-2">
                                <AbsenceValue
                                    compact
                                    reason="An alias is a name variant, so it has no record row of its own."
                                />
                            </td>
                            <td class="py-2">Alias</td>
                            <td class="py-2 text-ink-muted">
                                {{ props.hasAlias
                                    ? 'A registered alias matches this name exactly.'
                                    : 'No alias is registered for this name.' }}
                            </td>
                            <td class="py-2 text-right">
                                <!-- `Not registered` rather than the wireframe's lowercase `none`:
                                     this is a known answer, not an unrecorded value, so it reads as a
                                     value and keeps `Registered`'s case. The two words are the state
                                     pair the row's own sentence above states in full. -->
                                <span class="pill pill-neutral">{{ props.hasAlias ? 'Registered' : 'Not registered' }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <p v-if="props.candidate.entity === 'umamusume'" class="note mt-3 text-xs text-ink-muted">{{ consequence }}</p>
            </section>

            <!-- The verdict form is the screen's decision surface and appears once. The route exists
                 so the queue does not render a verdict form per row, and the browser spec pins the
                 count at one. -->
            <section
                aria-labelledby="review-detail-heading"
                data-testid="review-detail"
                class="card mt-5"
            >
                <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                    <h2 id="review-detail-heading" class="text-lg font-semibold text-ink-strong">
                        Your verdict
                    </h2>
                </div>

                <CandidateForm
                    @interrupted="interrupted"
                    v-if="props.candidate.status === 'Pending'"
                    :key="props.candidate.id"
                    ref="candidateForm"
                    :candidate="props.candidate"
                    :alias-languages="props.aliasLanguages"
                    :resolve-url="props.resolveUrl"
                    :filters="props.filters"
                />

                <div v-else class="mt-4">
                    <p class="text-sm text-ink-muted">
                        This candidate has been resolved ({{ props.candidate.status }}). You can return it to
                        Pending if the verdict was mistaken. Returning it changes only this candidate's
                        status: a catalog row, provenance row or alias the verdict already recorded stays
                        in place.
                    </p>
                    <button
                        type="button"
                        class="inline-flex min-h-11 items-center justify-center rounded-md border border-rule bg-raised px-4 text-sm font-semibold text-ink hover:bg-panel"
                        :disabled="pending"
                        @click="reopen"
                    >
                        {{ pending ? 'Returning…' : 'Return to Pending' }}
                    </button>
                </div>
            </section>

        </div>
    </AppLayout>
</template>
