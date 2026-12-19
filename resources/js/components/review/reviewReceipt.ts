import type { Page } from '@inertiajs/core';

export const uncertain = 'Review change not confirmed. Reload the queue and check the candidate before trying again.';

type Result = {
    candidates?: { data: { id: number }[]; current_page: number; last_page: number };
    filters?: { entity: string; match_tier: string };
    candidate?: { id: number };
    reviewFeedback?: string;
};

// All three writes redirect to the queue in the scope the Trainer was working in (D12). The flash
// describes the operation, not an ID-bound receipt. Absence from a paginated result alone proves
// nothing.
export function reviewReceipt(
    action: 'bulk' | 'resolve' | 'reopen',
    ids: number[],
    requestedPage = 1,
    expectedFilters: { entity: string; match_tier: string } = { entity: '', match_tier: '' },
) {
    return (page: Page): void => {
        const props = page.props as Result;
        const rows = props.candidates?.data;
        const expected = action === 'bulk' ? `${ids.length} candidates rejected.`
            : action === 'resolve' ? 'Candidate resolved.' : 'Candidate returned to Pending.';
        const refusal = page.props.flash?.error || Object.values(page.props.errors ?? {})[0];
        const expectedPage = props.candidates === undefined ? 1 : Math.min(requestedPage, props.candidates.last_page);
        const url = new URL(page.url, 'http://localhost');
        const scope = page.component === 'Review/Index' && props.filters?.entity === expectedFilters.entity
            && props.filters.match_tier === expectedFilters.match_tier && props.candidates !== undefined
            && props.candidates.current_page === expectedPage
            && url.pathname === '/review'
            && (url.searchParams.get('entity') ?? '') === expectedFilters.entity
            && (url.searchParams.get('match_tier') ?? '') === expectedFilters.match_tier
            && Number(url.searchParams.get('page') ?? 1) === expectedPage
            && Array.isArray(rows) && new Set(rows.map(row => row.id)).size === rows.length;
        const visible = rows?.some(row => ids.includes(row.id));
        const consistent = scope && !refusal && page.props.flash?.status === expected
            && visible === (action === 'reopen');
        if (consistent) {
            page.props.flash = { ...page.props.flash, status: `Server reports “${expected}” Check the updated queue.` };
            return;
        }

        const same = action === 'bulk' ? page.component === 'Review/Index'
            : page.component === 'Review/Detail' && props.candidate?.id === ids[0];
        const message = same && refusal ? String(refusal) : uncertain;
        if (page.component === 'Review/Index' || page.component === 'Review/Detail') {
            props.reviewFeedback = message;
            page.props.flash = { ...page.props.flash, status: null };
        } else {
            page.props.flash = { ...page.props.flash, status: uncertain };
        }
    };
}
