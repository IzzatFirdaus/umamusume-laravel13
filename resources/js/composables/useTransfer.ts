import { router, usePage } from '@inertiajs/vue3';
import type { Page } from '@inertiajs/core';
import { computed, nextTick, onMounted, onUnmounted, ref } from 'vue';

interface Veteran {
    id: number;
    run_id: number;
    trainee: string;
    veteran_url: string;
    transfer_url?: string | null;
}

// Check the server's link against the named route contract. Never construct a fallback destination.
export function matchesRoute(url: string | null | undefined, suffix: string): url is string {
    if (!url) return false;
    try {
        const target = new URL(url, location.origin);
        return target.origin === location.origin && !target.search && !target.hash
            && !target.username && !target.password && target.pathname.endsWith(suffix);
    } catch {
        return false;
    }
}

export function useTransfer() {
    const page = usePage();
    const pending = ref(false);
    const uncertain = ref(false);
    const locked = computed(() => pending.value || uncertain.value);
    const notice = ref<HTMLElement | null>(null);
    const feedback = ref('');
    function announce(message: string, hold = false) {
        uncertain.value = hold;
        feedback.value = message;
        void nextTick(() => {
            const alert = notice.value;
            if (!alert) return;
            alert.focus();
            // Repeated refusals can leave an already focused outline just above the viewport.
            const rect = alert.getBoundingClientRect();
            if (rect.top < 8 || rect.bottom > window.innerHeight - 8) {
                alert.scrollIntoView({ block: 'center', behavior: 'instant' });
            }
        });
    }

    // Inertia cancels the previous write when a second visit starts. Block competing visits
    // from the shell while the request is in flight, including filter and pagination links.
    const stop = router.on('before', () => {
        if (pending.value) return false;
    });
    function protectLinks(event: MouseEvent) {
        if (pending.value && event.target instanceof Element && event.target.closest('a[href]')) {
            event.preventDefault();
            event.stopPropagation();
        }
    }
    onUnmounted(() => {
        stop();
        document.removeEventListener('click', protectLinks, true);
    });

    onMounted(() => {
        document.addEventListener('click', protectLinks, true);
        const receipt = page.props.transferReceipt as { message: string; hold: boolean } | undefined;
        if (receipt) requestAnimationFrame(() => announce(receipt.message, receipt.hold));
    });

    function submit(options: {
        url: string;
        method: 'put' | 'delete' | 'post';
        reward?: Record<string, number>;
        subject: string;
        prompt: string;
        destination: string;
        observed: (result: Page) => string | null;
        unchanged?: (result: Page) => boolean;
    }) {
        if (locked.value || !confirm(options.prompt)) return;
        const warning = options.subject + ' not confirmed. Check the latest records before trying again.';
        const interrupt = () => {
            announce(warning, true);
            return false;
        };
        let outcome = warning;
        let hold = true;
        router.visit(options.url, {
            method: options.method,
            data: options.reward ? { reward: options.reward } : {},
            preserveState: true,
            preserveScroll: true,
            onStart: () => {
                pending.value = true;
                feedback.value = options.subject + ' pending…';
            },
            onBeforeUpdate: result => {
                const errors = Object.entries(result.props.errors ?? {});
                const { flash } = result.props;
                if (result.component === options.destination && !flash?.error && !flash?.status) {
                    if (!errors.length) {
                        const observed = options.observed(result);
                        if (observed) {
                            outcome = observed;
                            hold = false;
                        }
                    } else if (errors.every(([key]) => key === 'reward' || key.startsWith('reward.'))
                        && options.unchanged?.(result)) {
                        outcome = options.subject + ' refused. ' + errors.map(([,error]) => error).join(' ');
                        hold = false;
                    }
                }
                // The library redirects to a fresh Show instance. Carry a local observation,
                // never a synthetic success flash. Other destinations only receive a warning.
                if (result.component !== page.component) {
                    if (result.component === 'Veterans/Show') result.props.transferReceipt = { message: outcome, hold };
                    else result.props.flash = { ...flash, status: warning };
                }
                if (hold && flash?.status) flash.status = null;
            },
            onSuccess: () => announce(outcome, hold),
            onError: () => announce(outcome, hold),
            onCancel: interrupt,
            onNetworkError: interrupt,
            onHttpException: interrupt,
            onFinish: () => { pending.value = false; },
        });
    }

    function offer(veteran: Veteran, url: string | null) {
        if (locked.value) return;
        const { id, run_id, trainee, veteran_url } = veteran;
        if (veteran.transfer_url !== url || !matchesRoute(url, '/veterans/' + id + '/transfers') || !matchesRoute(veteran_url, '/veterans/' + id)) {
            announce('Offer unavailable. Reload the library to check this Veteran.', true);
            return;
        }
        submit({
            url, method: 'post', subject: 'Offer for Veteran #' + id, destination: 'Veterans/Show',
            prompt: 'Offer "' + trainee + '" (Veteran #' + id + ', run #' + run_id + ')? This creates a transfer request. Completion permanently removes the Veteran.',
            observed: result => {
                const row = result.props.veteran as Veteran | undefined;
                return row?.id === id && row.run_id === run_id && row.trainee === trainee && result.props.transferUrl === null
                    && row.veteran_url === veteran_url && row.transfer_url === null && matchesRoute(result.url, '/veterans/' + id)
                    ? 'Veteran #' + id + ' now has an active offer.' : null;
            },
        });
    }
    return { locked, pending, notice, feedback, uncertain, offer, submit };
}
