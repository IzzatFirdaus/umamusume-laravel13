import type { Page } from '@inertiajs/core';

export const uncertain = 'Review change not confirmed. Reload the queue and check the candidate before trying again.';

type Result = {
    candidates?: { data: { id: number }[]; current_page: number; last_page: number };
    filters?: { entity: string; match_tier: string };
    candidate?: { id: number };
    reviewFeedback?: string;
};

// All three writes redirect to the unfiltered queue. The flash describes the operation,
// not an ID-bound receipt. Absence from a paginated result alone proves nothing.
export function reviewReceipt(action: 'bulk' | 'resolve' | 'reopen', ids: number[], requestedPage = 1) {
    return (page: Page): void => {
        const props = page.props as Result;
        const rows = props.candidates?.data;
        const expected = action === 'bulk' ? `${ids.length} candidates rejected.`
            : action === 'resolve' ? 'Candidate resolved.' : 'Candidate returned to Pending.';
        const refusal = page.props.flash?.error || Object.values(page.props.errors ?? {})[0];
        const scope = page.component === 'Review/Index' && props.filters?.entity === ''
            && props.filters.match_tier === '' && props.candidates !== undefined
            && props.candidates.current_page === Math.min(requestedPage, props.candidates.last_page)
            && page.url === (props.candidates.current_page === 1 ? '/review' : '/review?page=' + props.candidates.current_page)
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
