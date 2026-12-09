/*
 * IME-safe form submission.
 *
 * The five keydown handlers in this app already check `event.isComposing || event.keyCode === 229`
 * before acting, because a mid-composition Enter must not commit the candidate the reader is still
 * typing. A native `<form>` submit has no such handler: the browser fires `submit` when Enter is
 * pressed inside a text control, and during composition that Enter belongs to the IME, not the form.
 *
 * The failure is quiet and destructive on the screens that write. `SaveVeteran` has a free-text tag
 * field and a note textarea inside a `@submit.prevent="save"` form, so a Trainer typing a Japanese tag
 * and pressing Enter to accept the IME candidate would save the Veteran instead. Nothing errors; the
 * record is simply written before it was finished.
 *
 * **Why a composition flag rather than one check.** A `submit` event carries no `isComposing`, and the
 * engines disagree on ordering. Safari fires `compositionend` *before* the keydown that follows it, so
 * a flag cleared synchronously on `compositionend` would already be false when the submitting keydown
 * arrives. Chrome can end the composition before the submit in other orderings. Two signals cover
 * both: `compositionstart`/`compositionend` bound the window, and `keyCode === 229` marks a composing
 * Enter that survived the boundary.
 *
 * The close is deferred by one microtask so a `compositionend` that immediately precedes its own
 * Enter cannot re-open the hole. Nothing else is deferred: a genuine Enter after the composition has
 * settled submits normally.
 *
 * Usage:
 *
 *   const formElement = ref<HTMLFormElement | null>(null);
 *   useImeSafeSubmit(formElement);
 *
 *   <form ref="formElement" @submit.prevent="submit">
 *
 * The guard only ever cancels a submit while a composition is open, so Latin-script input cannot be
 * affected.
 */
import { onBeforeUnmount, watch, type Ref } from 'vue';

export function useImeSafeSubmit(form: Ref<HTMLFormElement | null>): void {
    let composing = false;

    /*
     * Two guards, and they answer different questions — conflating them was a defect in the first
     * version of this file.
     *
     * `open` tracks whether a composition is currently running. `compositionstart` sets it and
     * `compositionend` clears it, deferred one microtask so that Safari's ordering inversion —
     * `compositionend`, then the keydown, then the submit — cannot clear the flag before the submit
     * that the flag exists to stop.
     *
     * `suppressNextSubmit` is the second guard, and without it the composition window alone is wrong.
     * A composing Enter that arrives AFTER `compositionend` (keyCode 229) would otherwise leave
     * nothing set once the microtask has run, so that one Enter would submit. It is a ONE-SHOT latch:
     * set by the 229 keydown, consumed and cleared by the next submit. That is the whole difference
     * from the first version, which set the same flag the composition window used and then relied on
     * a `compositionend` that had already fired — leaving the flag stuck true and the form permanently
     * unsubmittable after the Trainer's first IME use.
     */
    let open = false;
    let suppressNextSubmit = false;

    const markOpen = (): void => {
        open = true;
    };

    const markClosed = (): void => {
        queueMicrotask(() => {
            open = false;
        });
    };

    const onKeydown = (event: KeyboardEvent): void => {
        if (event.isComposing) {
            open = true;

            return;
        }

        // The composing Enter that survived `compositionend`. One-shot, because it is evidence about
        // THIS Enter, not a state the form is in.
        if (event.keyCode === 229) {
            suppressNextSubmit = true;
        }
    };

    const onSubmit = (event: Event): void => {
        const suppressed = open || suppressNextSubmit;

        // Cleared either way: the latch describes one Enter, and a submit that was not suppressed
        // must not leave it armed for the next one.
        suppressNextSubmit = false;

        if (! suppressed) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();
    };

    const attach = (element: HTMLFormElement): void => {
        element.addEventListener('compositionstart', markOpen, true);
        element.addEventListener('compositionend', markClosed, true);
        element.addEventListener('keydown', onKeydown, true);
        element.addEventListener('submit', onSubmit, true);
    };

    const detach = (element: HTMLFormElement): void => {
        element.removeEventListener('compositionstart', markOpen, true);
        element.removeEventListener('compositionend', markClosed, true);
        element.removeEventListener('keydown', onKeydown, true);
        element.removeEventListener('submit', onSubmit, true);
    };

    /*
     * The ref is watched, not read once at mount.
     *
     * The first version attached in `onMounted` only, which is correct for a form that always
     * renders and wrong for the seven of the twelve wired instances that can be absent at mount,
     * enumerated and each read on 2026-12-09:
     *
     *   - `Runs/Import`'s confirm form, inside `<template v-if="preview !== null">`
     *   - `RaceDecision`'s result form, inside `<section v-if="selected !== null">` with
     *     `selectedId` starting `null`
     *   - `TeamRoster`'s add form and edit form, behind `v-if="adding"` (`false`) and
     *     `v-if="editing !== null"` (`null`)
     *   - `UnityCupRoster`'s add form and edit form, same two conditions
     *   - `TrackblazerPanel`'s purchase form, inside the `v-else-if="props.name === 'shop'"` arm —
     *     the shell mounts one panel at a time, so the shop form is absent whenever another panel is
     *     the active one
     *
     * At mount every one of those refs resolved to `null`, the guard returned early, and the
     * listeners were never attached. The defect was invisible in the source because the wiring looks
     * complete: the import, the ref, and the call are all present and correct. It only shows when the
     * form is conditionally rendered, which a source-scan guard cannot see — it asserts the call
     * exists, not that the call had a live element to bind.
     *
     * `flush: 'post'` so the element exists in the DOM when this runs (template refs are assigned
     * before post-flush callbacks), and the old element is detached before the new one is attached so
     * a re-render does not stack duplicate listeners.
     */
    let bound: HTMLFormElement | null = null;

    watch(
        form,
        (element) => {
            if (bound !== null) {
                detach(bound);
                bound = null;
            }

            if (element !== null) {
                attach(element);
                bound = element;
            }
        },
        { flush: 'post', immediate: true },
    );

    onBeforeUnmount(() => {
        if (bound !== null) {
            detach(bound);
            bound = null;
        }
    });
}
