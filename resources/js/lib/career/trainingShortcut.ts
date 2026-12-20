/*
 * D21: the Training screen's keyboard rule as a pure function, so the node runner can prove the
 * positive and negative paths without a browser (tests/Unit/career-training-shortcut.test.mjs).
 *
 * The listener stands down on handled events (the shell's More disclosure consumes Escape first),
 * modifier chords, IME composition and text-entry targets. A radio or checkbox input is NOT typing:
 * the Disciplines chooser is a group of radio inputs, and the digit shortcuts only reach the page
 * while focus is inside the chooser (WCAG 2.1.4), so the guard has to let those through.
 *
 * Enter is the page-wide "record the held choice" shortcut. It must never fire on a control that
 * activates natively (radio, checkbox, button, link, summary), and never while typing or composing.
 */

export interface ShortcutEventLike {
    key: string;
    tag: string | null;
    inputType: string | null;
    contentEditable: boolean;
    defaultPrevented: boolean;
    metaKey: boolean;
    ctrlKey: boolean;
    altKey: boolean;
    isComposing: boolean;
    keyCode: number;
    repeat: boolean;
}

/** Input types that do not own a text cursor; a key on them is not typing. */
const NON_TEXT_INPUT_TYPES = new Set(['radio', 'checkbox', 'button', 'submit', 'reset']);

/** Whether the event target is a typing surface that must keep the key to itself. */
export function isTypingTarget(event: Pick<ShortcutEventLike, 'tag' | 'inputType' | 'contentEditable'>): boolean {
    const tag = event.tag?.toUpperCase() ?? '';

    if (tag === 'TEXTAREA' || tag === 'SELECT') {
        return true;
    }

    if (tag === 'INPUT') {
        return !NON_TEXT_INPUT_TYPES.has((event.inputType ?? 'text').toLowerCase());
    }

    return event.contentEditable;
}

export type ShortcutAction = 'digit' | 'enter' | 'escape' | null;

export function shortcutAction(
    event: ShortcutEventLike,
    context: { inChooser: boolean; choiceHeld: boolean; activated: boolean },
): ShortcutAction {
    if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.altKey || event.isComposing || event.keyCode === 229) {
        return null;
    }

    const typing = isTypingTarget(event);

    if (/^[1-5]$/.test(event.key)) {
        if (typing || !context.inChooser) {
            return null;
        }

        return 'digit';
    }

    if (typing) {
        return null;
    }

    if (event.key === 'Enter') {
        if (!context.choiceHeld || event.repeat || context.activated || event.inputType === 'radio' || event.inputType === 'checkbox') {
            return null;
        }

        return 'enter';
    }

    if (event.key === 'Escape') {
        return 'escape';
    }

    return null;
}
