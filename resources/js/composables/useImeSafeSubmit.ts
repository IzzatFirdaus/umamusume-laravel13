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
import { onBeforeUnmount, onMounted, type Ref } from 'vue';

export function useImeSafeSubmit(form: Ref<HTMLFormElement | null>): void {
    let composing = false;

    /*
     * Safari's ordering inversion puts `compositionend` before the keydown, and the submit follows
     * that keydown. Deferring the close by one microtask keeps the window open across exactly that
     * gap. A later, genuine submit is unaffected because the microtask has long since run.
     */
    const markClosed = (): void => {
        queueMicrotask(() => {
            composing = false;
        });
    };

    const markOpen = (): void => {
        composing = true;
    };

    const onKeydown = (event: KeyboardEvent): void => {
        // The composing Enter itself, for engines that fire it after `compositionend`.
        if (event.isComposing || event.keyCode === 229) {
            composing = true;
        }
    };

    const onSubmit = (event: Event): void => {
        if (! composing) {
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

    onMounted(() => {
        const element = form.value;

        if (element !== null) {
            attach(element);
        }
    });

    onBeforeUnmount(() => {
        const element = form.value;

        if (element !== null) {
            detach(element);
        }
    });
}
