import { onBeforeUnmount, watch, type Ref } from 'vue';

/**
 * MWG F9 fallback for `closedby="any"`.
 *
 * `closedby` is Limited availability (Chrome 134+, Firefox 141+; not Safari), so a modal `<dialog>`
 * carrying only that attribute behaves as `"closerequest"` where it is absent: Escape still closes
 * it, but a backdrop click does nothing. The guidance marks the fallback **mandatory** and prescribes
 * this pointer-position check, gated on `'closedBy' in HTMLDialogElement.prototype`.
 *
 * No-op where `closedby` is native, so the two paths never both act on one click. Call from the
 * component that owns the dialog ref; the listener is bound once on mount and removed on unmount.
 */
export function useDialogLightDismiss(dialog: Ref<HTMLDialogElement | null>): void {
    if ('closedBy' in HTMLDialogElement.prototype) {
        return;
    }

    function onBackdropClick(event: MouseEvent): void {
        const el = dialog.value;

        if (el === null) {
            return;
        }

        const rect = el.getBoundingClientRect();
        const insideDialog =
            rect.top <= event.clientY
            && event.clientY <= rect.bottom
            && rect.left <= event.clientX
            && event.clientX <= rect.right;

        // A click whose point falls outside the dialog's own box landed on the backdrop, which is
        // exactly what `closedby="any"` would have treated as light dismiss.
        if (!insideDialog) {
            el.close();
        }
    }

    /*
     * Watched rather than read once at mount, for the same reason the IME guard is: a `<dialog>` that
     * is mounted lazily, or swapped on re-render, has a null ref when `onMounted` runs, and the
     * fallback then never binds. The element that was actually bound is remembered so teardown
     * removes the listener from that node even after the ref has moved on or gone null — the earlier
     * version read `dialog.value` at unmount, which is the wrong node whenever the ref changed.
     */
    let bound: HTMLDialogElement | null = null;

    watch(
        dialog,
        (element) => {
            if (bound !== null) {
                bound.removeEventListener('click', onBackdropClick);
                bound = null;
            }

            if (element !== null) {
                element.addEventListener('click', onBackdropClick);
                bound = element;
            }
        },
        { flush: 'post', immediate: true },
    );

    onBeforeUnmount(() => {
        if (bound !== null) {
            bound.removeEventListener('click', onBackdropClick);
            bound = null;
        }
    });
}
