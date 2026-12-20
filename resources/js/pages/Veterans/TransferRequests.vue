<script setup lang="ts">
/*
 * The Transfer Requests board (`veterans.transfers`).
 *
 * One banked career offered for transfer, one row. The lifecycle is the model's own
 * (offered -> completed | withdrawn): completing permanently removes the Veteran and
 * records the reward for audit; withdrawing returns the Veteran to the library. No
 * wallet exists, so a reward is recorded, never paid out on this screen.
 *
 * Every url arrives server-side (`transfersUrl`, `transferUrls`, `veteransIndexUrl`): the shell carries
 * no Ziggy. The controller's success flash isn't shared. Only describe observed records.
 */
import { useTransfer, matchesRoute } from '../../composables/useTransfer';
import AppLayout from '../../layouts/AppLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';

interface TransferRequest {
    id: number;
    status: 'offered' | 'completed' | 'withdrawn';
    reward: { star_pieces?: number; monies?: number; support_points?: number } | null;
    /** Server-composed through `config('uma.display_timezone')` (C-09): the string the page prints. */
    created_at_display: string | null;
    completed_at_display: string | null;
    withdrawn_at_display: string | null;
    /** Who was transferred, stamped at completion because `veteran_id` nulls once the row goes. */
    veteran_label: string | null;
    veteran: {
        training_run: {
            umamusume: {
                name: string;
                name_ja: string | null;
            } | null;
        } | null;
    } | null;
}

interface Paginator<T> {
    data: T[];
    current_page: number;
    last_page: number;
    total: number;
}

interface Props {
    offered: Paginator<TransferRequest>;
    completed: Paginator<TransferRequest>;
    withdrawn: Paginator<TransferRequest>;
    /** Server-composed action urls, keyed by request id. */
    transferUrls: Record<string, { complete: string; withdraw: string }>;
    /** Server-composed door back to the library. */
    veteransIndexUrl: string;
    /** The board's own address, so a page move stays on the board. */
    transfersUrl: string;
}

const props = defineProps<Props>();

type State = TransferRequest['status'];
const page = usePage();
const query = new URL(page.url, location.origin).searchParams.get('tab');
const activeTab = ref<State>(query === 'completed' || query === 'withdrawn' ? query : 'offered');
const { locked, pending, feedback, notice, uncertain, submit } = useTransfer();

const tabs = [
    { key: 'offered' as const, label: 'Offered', count: computed(() => props.offered.total) },
    { key: 'completed' as const, label: 'Completed', count: computed(() => props.completed.total) },
    { key: 'withdrawn' as const, label: 'Withdrawn', count: computed(() => props.withdrawn.total) },
];

const currentList = computed(() => props[activeTab.value]);

/**
 * Who was transferred. The stamped label leads, because a completed row's `veteran` relation is
 * gone (the FK nulls `veteran_id` when the Veteran is deleted); the relation answers the live
 * states, and only a row that predates the corrective migration falls to the named absence.
 */
const veteranDisplay = (transfer: TransferRequest): string => {
    if (transfer.veteran_label !== null && transfer.veteran_label !== '') {
        return transfer.veteran_label;
    }

    const name = transfer.veteran?.training_run?.umamusume?.name ?? 'Removed Veteran';
    const ja = transfer.veteran?.training_run?.umamusume?.name_ja;

    return ja === null || ja === undefined || ja === name ? name : `${name} (${ja})`;
};

function choose(key: State) {
    if (pending.value) return;
    activeTab.value = key;
    // U9: keep the chosen tab in the address so a reload returns to it, as a pager move already does.
    const url = new URL(page.url, location.origin);
    url.searchParams.set('tab', key);
    window.history.replaceState(window.history.state, '', url.pathname + url.search);
    void nextTick(() => document.getElementById('tab-' + key)?.focus());
}

function navigate(event: KeyboardEvent, index: number) {
    const destinations: Record<string, number> = {
        Home: 0, End: tabs.length - 1,
        ArrowRight: (index + 1) % tabs.length,
        ArrowLeft: (index + tabs.length - 1) % tabs.length,
    };
    const tab = tabs[destinations[event.key]];
    if (tab) {
        event.preventDefault();
        choose(tab.key);
    }
}

type Operation = 'complete' | 'withdraw';
function actionUrl(row: TransferRequest, operation: Operation) {
    const url = props.transferUrls?.[row.id]?.[operation];
    return row.status === 'offered' && matchesRoute(url, '/transfers/' + row.id + (operation === 'complete' ? '/complete' : ''))
        ? url : null;
}

function act(row: TransferRequest, operation: Operation) {
    const url = actionUrl(row, operation);
    if (locked.value || !url || activeTab.value !== 'offered' || !props.offered.data.includes(row)) return;
    const { id, reward } = row;
    const complete = operation === 'complete';
    const state = complete ? 'completed' : 'withdrawn';
    const subject = (complete ? 'Complete' : 'Withdraw') + ' request #' + id;
    const sameRecord = (data: Props, expected: State) => {
        const matches = tabs.flatMap(({ key }) => (data[key]?.data ?? []).filter(item => item.id === id));
        const found = matches[0];
        return matches.length === 1 && found?.status === expected && data[expected]?.data.includes(found)
            && ['monies','star_pieces','support_points'].every(field => {
                const key = field as keyof NonNullable<TransferRequest['reward']>;
                return found.reward?.[key] === reward?.[key];
            })
            && (expected === 'completed' ? !!found.completed_at_display?.trim() && found.veteran === null : found.completed_at_display === null)
            && (expected === 'withdrawn' ? !!found.withdrawn_at_display?.trim() : found.withdrawn_at_display === null);
    };
    submit({
        method: complete ? 'put' : 'delete', url, subject, destination: 'Veterans/TransferRequests',
        reward: complete ? reward ?? {} : undefined,
        prompt: subject + ' for "' + veteranDisplay(row) + '"? ' + (!row.veteran
            ? 'No Veteran is linked to this request. This changes its recorded status.'
            : complete
            ? 'This permanently removes the Veteran from your library. Rewards are recorded only.'
            : 'Withdrawal keeps the Veteran in your library.'),
        unchanged: result => {
            const data = result.props as unknown as Props;
            return result.url === page.url && sameRecord(data, 'offered') && data.transferUrls?.[id]?.[operation] === url;
        },
        observed: result => {
            const data = result.props as unknown as Props;
            if (!matchesRoute(result.url, '/veterans/transfers') || !sameRecord(data, state)
                || !tabs.every(({ key }) => data[key]?.current_page === 1 && data[key].total >= data[key].data.length)) return null;
            activeTab.value = state;
            return 'Request #' + id + ' is marked ' + state + '.';
        },
    });
}

function goToPage(pageNum: number) {
    if (pending.value) return;
    router.get(props.transfersUrl, { tab: activeTab.value, page: pageNum }, {
        onSuccess: () => { document.getElementById('tab-' + activeTab.value)?.focus(); },
    });
}

/** The recorded reward, printed as amounts, or the named absence with its reason. */
const rewardText = (transfer: TransferRequest): { text: string; absent: boolean } => {
    const reward = transfer.reward;

    if (reward === null || typeof reward !== 'object') {
        return { text: 'N/A', absent: true };
    }

    const parts: string[] = [];
    if (typeof reward.star_pieces === 'number' && reward.star_pieces >= 0) {
        parts.push(`${reward.star_pieces} Star Piece${reward.star_pieces === 1 ? '' : 's'}`);
    }
    if (typeof reward.monies === 'number' && reward.monies >= 0) {
        parts.push(`${reward.monies.toLocaleString('en-US')} Monies`);
    }
    if (typeof reward.support_points === 'number' && reward.support_points >= 0) {
        parts.push(`${reward.support_points} Support Point${reward.support_points === 1 ? '' : 's'}`);
    }

    return parts.length === 0 ? { text: 'N/A', absent: true } : { text: parts.join(', '), absent: false };
};

const formatDate = (value: string | null): { text: string; absent: boolean } => ({
    // The server composed the string through `config('uma.display_timezone')`; the page prints it
    // verbatim instead of re-parsing a timestamp in whatever zone the browser runs in (C-09).
    text: value ?? 'N/A',
    absent: value === null,
});
</script>

<template>
    <AppLayout>
        <Head title="Transfer Requests" />

        <header class="flex flex-wrap items-baseline justify-between gap-2">
            <div class="min-w-0">
                <h1 class="text-3xl font-semibold text-ink-strong">Transfer Requests</h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Complete permanently removes a Veteran. Withdraw keeps them in your library.
                    Rewards are recorded only. No payout is made.
                </p>
            </div>
            <a
                :href="props.veteransIndexUrl"
                @click="pending && $event.preventDefault()"
                class="inline-flex min-h-11 items-center rounded-md disabled:opacity-50 disabled:cursor-not-allowed border border-rule px-3 text-sm font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out"
            >Back to Veterans</a>
        </header>

        <p ref="notice" data-transfer-notice tabindex="-1" role="status" :aria-label="feedback || undefined"
            :class="feedback ? 'mt-3 rounded-md border border-rule bg-raised p-3 text-sm text-ink-strong' : 'sr-only'">
            {{ feedback }}
            <a v-if="uncertain" :href="props.transfersUrl" class="inline-flex min-h-11 items-center underline">Check latest records</a>
        </p>

        <!-- The three lifecycle states as one tab row; each carries its own live count. -->
        <div class="mt-4 flex flex-wrap items-center gap-2" role="tablist" aria-label="Transfer request states">
            <button
                v-for="(tab, index) in tabs"
                :key="tab.key"
                type="button"
                role="tab"
                :id="'tab-' + tab.key"
                :aria-controls="'panel-' + tab.key"
                :disabled="pending"
                :tabindex="activeTab === tab.key ? 0 : -1"
                @keydown="navigate($event, index)"
                :aria-selected="activeTab === tab.key"
                class="inline-flex min-h-11 items-center gap-1.5 rounded-md border px-3 text-sm font-medium transition-colors duration-150 ease-out"
                :class="activeTab === tab.key
                    ? 'border-ink-strong bg-raised text-ink-strong'
                    : 'border-rule text-ink-muted hover:bg-raised hover:text-ink'"
                @click="choose(tab.key)"
            >
                {{ tab.label }}
                <span class="rounded-pill bg-sunken px-2 py-0.5 text-xs text-ink">{{ tab.count.value }}</span>
            </button>
        </div>

        <div v-for="tab in tabs" :key="tab.key" :id="'panel-' + tab.key" role="tabpanel"
            :aria-labelledby="'tab-' + tab.key" :hidden="activeTab !== tab.key" tabindex="0" class="mt-4">
            <template v-if="activeTab === tab.key">
                    <div v-if="currentList.current_page > currentList.last_page" class="text-sm text-ink">
                        Page {{ currentList.current_page }} is outside the {{ activeTab }} list. All lists share a page number.
                        <button type="button" class="inline-flex min-h-11 items-center underline" @click="goToPage(1)">Go to first page</button>
                    </div>
                    <p
                        v-else-if="currentList.data.length === 0"
                        class="rounded-md border border-dashed border-rule bg-raised p-6 text-sm text-ink-muted"
                        data-testid="no-transfers"
                    >
                        No {{ activeTab }} transfer requests. The list fills as offers are made from a Veteran's
                        own page.
                    </p>

                    <ul v-else class="space-y-2" :data-tab="activeTab">
                        <li
                            v-for="transfer in currentList.data"
                            :key="transfer.id"
                            class="rounded-md border border-rule bg-panel p-3"
                            :data-transfer-row="transfer.id"
                        >
                            <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1 min-w-0">
                                <p class="font-medium text-ink-strong wrap-anywhere">#{{ transfer.id }} · {{ veteranDisplay(transfer) }}</p>
                                <p class="text-sm text-ink-muted">
                                    <template v-if="activeTab === 'offered'">
                                        Offered {{ formatDate(transfer.created_at_display).text }}
                                    </template>
                                    <template v-else-if="activeTab === 'completed'">
                                        Completed
                                        <span
                                            :title="formatDate(transfer.completed_at_display).absent
                                                ? 'This record states no completion date.'
                                                : undefined"
                                        >{{ formatDate(transfer.completed_at_display).text }}</span>
                                    </template>
                                    <template v-else>
                                        Withdrawn
                                        <span
                                            :title="formatDate(transfer.withdrawn_at_display).absent
                                                ? 'This record states no withdrawal date.'
                                                : undefined"
                                        >{{ formatDate(transfer.withdrawn_at_display).text }}</span>
                                    </template>
                                </p>
                            </div>
                            <p class="mt-1 text-sm text-ink-muted">
                                Reward:
                                <span
                                    :title="rewardText(transfer).absent
                                        ? 'No reward was recorded on this request.'
                                        : undefined"
                                >{{ rewardText(transfer).text }}</span>
                            </p>

                            <div
                                v-if="activeTab === 'offered'"
                                class="mt-2 flex flex-wrap items-center gap-2"
                            >
                                <button
                                    type="button"
                                    class="inline-flex min-h-11 items-center rounded-md disabled:opacity-50 disabled:cursor-not-allowed primary-action-inset-border bg-primary-action px-3 text-sm font-semibold text-on-primary-action transition-colors duration-150 ease-out"
                                    :disabled="locked || !actionUrl(transfer, 'complete')"
                                    :aria-label="`Complete request #${transfer.id} for ${veteranDisplay(transfer)}`"
                                    @click="act(transfer, 'complete')"
                                >Complete</button>
                                <button
                                    type="button"
                                    class="inline-flex min-h-11 items-center rounded-md disabled:opacity-50 disabled:cursor-not-allowed border border-rule bg-sunken px-3 text-sm font-medium text-ink hover:bg-raised transition-colors duration-150 ease-out"
                                    :disabled="locked || !actionUrl(transfer, 'withdraw')"
                                    :aria-label="`Withdraw request #${transfer.id} for ${veteranDisplay(transfer)}`"
                                    @click="act(transfer, 'withdraw')"
                                >Withdraw</button>
                                <span v-if="!actionUrl(transfer, 'complete') || !actionUrl(transfer, 'withdraw')" class="text-sm text-ink">
                                    Action unavailable. Reload to check this request.
                                </span>
                            </div>
                        </li>
                    </ul>

                <!-- One in-card pager per tab; only the live tab's is reachable. -->
                <div
                    v-if="currentList.last_page > 1"
                    class="mt-3 flex flex-wrap items-center gap-2"
                >
                    <button
                        v-for="pageNum in currentList.last_page"
                        :key="pageNum"
                        type="button"
                        class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md border text-sm transition-colors duration-150 ease-out"
                        :class="pageNum === currentList.current_page
                            ? 'border-ink-strong bg-raised text-ink-strong'
                            : 'border-rule text-ink-muted hover:bg-raised'"
                        :disabled="pending"
                        :aria-current="pageNum === currentList.current_page ? 'page' : undefined"
                        @click="goToPage(pageNum)"
                    >{{ pageNum }}</button>
                </div>
            </template>
        </div>
    </AppLayout>
</template>
