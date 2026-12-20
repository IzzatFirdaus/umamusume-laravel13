<?php

declare(strict_types=1);

/*
 * A11y-1: focus restoration after a dialog is dismissed, pinned as a static source contract.
 *
 * What this is: a read of the component, composable and page source, asserting the exact wiring
 * that moves focus on close. The wiring is a `nextTick` or `@close` handler calling `.focus()` on
 * an element ref, and none of that can be observed without a browser. Gate #294 keeps real browser
 * verification blocked, so this file is NOT rendered evidence and NOT an accessibility acceptance:
 * it says the code says the right thing, not that the browser does it. The browser specs remain
 * pending under that gate.
 *
 * One dialog is recorded as a gap rather than asserted into a contract it does not hold:
 * `TeamRoster.vue`'s `editorClosed` clears editor state and calls no focus move, and the component
 * has no opener ref. What it does is pinned below so the gap is visible, and the finding is in the
 * batch receipt.
 */

use Illuminate\Support\Str;

/** Read a source file from the tree under test. */
function b06DialogSource(string $relativePath): string
{
    return (string) file_get_contents(base_path($relativePath));
}

/**
 * The body of a TS function, arrow function or method, given a prefix that starts its declaration.
 *
 * Opens the body at the first `{` outside the parameter parentheses and closes at the matching
 * `}`, so an inline object type in the parameter list is not mistaken for the body.
 */
function b06DialogFunctionBody(string $source, string $prefix): ?string
{
    $start = strpos($source, $prefix);

    if ($start === false) {
        return null;
    }

    $depth = 0;
    $open = null;

    for ($i = $start + strlen($prefix); $i < strlen($source); $i++) {
        $char = $source[$i];

        if ($char === '(') {
            $depth++;
        } elseif ($char === ')') {
            $depth--;
        } elseif ($char === '{' && $depth === 0) {
            $open = $i;

            break;
        }
    }

    if ($open === null) {
        return null;
    }

    $depth = 0;

    for ($i = $open; $i < strlen($source); $i++) {
        if ($source[$i] === '{') {
            $depth++;
        } elseif ($source[$i] === '}') {
            $depth--;

            if ($depth === 0) {
                return substr($source, $open + 1, $i - $open - 1);
            }
        }
    }

    return null;
}

it('returns focus to the opener when the RaceCard dialog closes', function (): void {
    $source = b06DialogSource('resources/js/components/career/RaceCard.vue');

    // The opener ref has the button element type and is bound on the button that opens the dialog.
    expect($source)
        ->toContain('const opener = ref<HTMLButtonElement | null>(null);')
        ->toContain('ref="opener"')
        ->toContain('@click="open"');

    // The dialog ref is the one handed to `showModal()` and its close handler is `closed`.
    expect($source)
        ->toContain('const dialog = ref<HTMLDialogElement | null>(null);')
        ->toContain('dialog.value?.showModal();')
        ->toContain('ref="dialog"')
        ->toContain('@close="closed"');

    // The handler body itself moves focus back to the opener, in one exact statement.
    expect($source)->toContain("function closed(): void {\n    opener.value?.focus();\n}");

    // No direct assignment of activeElement: the ref call is the contract.
    expect($source)->not->toContain('document.activeElement =');
});

it('returns focus to the stored opener when the CardPicker dialog closes', function (): void {
    $source = b06DialogSource('resources/js/components/support/CardPicker.vue');

    // Six openers share one dialog, so the opener element is captured when the dialog opens.
    expect($source)
        ->toContain('const opener = ref<HTMLElement | null>(null);')
        ->toContain('opener.value = element;');

    $openAt = b06DialogFunctionBody($source, 'function openAt');

    expect($openAt)
        ->not->toBeNull()
        ->toContain('opener.value = element;')
        ->toContain('dialog.value?.showModal();');

    // The close handler waits one tick (the slot button re-renders on equip) then focuses opener.
    expect($source)->toContain('function closed(): void {');
    expect(b06DialogFunctionBody($source, 'function closed'))
        ->not->toBeNull()
        ->toContain('nextTick(() => opener.value?.focus());');

    // The dialog element carries the handler.
    expect($source)
        ->toContain('ref="dialog"')
        ->toContain('@close="closed"');

    expect($source)->not->toContain('document.activeElement =');
});

it('pins what the TeamRoster close handler actually does: state reset, no focus move', function (): void {
    $source = b06DialogSource('resources/js/components/career/TeamRoster.vue');

    // The dialog's close handler is `editorClosed`; the component holds no opener ref.
    expect($source)
        ->toContain('@close="editorClosed"')
        ->not->toContain('const opener');

    $body = b06DialogFunctionBody($source, 'const editorClosed');

    expect($body)->not->toBeNull();

    // Actual behaviour: three state resets that close the editor, and nothing else.
    expect($body)
        ->toContain('editing.value = null;')
        ->toContain('rowError.value = null;')
        ->toContain('removing.value = false;')
        ->not->toContain('.focus()');

    // Where focus does move in this component: into the editor's name field on open (and the
    // alerts), never back to the row that opened the editor on close. Pinned as the gap finding.
    expect($source)
        ->toContain("dialog.value?.querySelector<HTMLInputElement>('#roster_edit_name')?.focus();")
        ->not->toContain('document.activeElement =');
});

it('focuses the transfer notice inside announce() after the next render tick', function (): void {
    $source = b06DialogSource('resources/js/composables/useTransfer.ts');

    expect($source)
        ->toContain('const notice = ref<HTMLElement | null>(null);')
        ->toContain('function announce(message: string, hold = false) {');

    $announce = b06DialogFunctionBody($source, 'function announce');

    expect($announce)->not->toBeNull();

    // The focus call is inside announce(), guarded on the notice element, and scheduled in nextTick.
    expect($announce)
        ->toContain("    const alert = notice.value;\n            if (!alert) return;\n            alert.focus();");

    // Ordering: the focus happens inside the nextTick callback, not before it.
    $tickAt = strpos($announce, 'void nextTick(() => {');
    $focusAt = strpos($announce, 'alert.focus();');

    expect($tickAt)->not->toBeFalse();
    expect($focusAt)->not->toBeFalse();
    expect($focusAt)->toBeGreaterThan($tickAt);

    // Notice and feedback are exposed for the pages' template refs.
    expect($source)->toContain('return { locked, pending, notice, feedback, uncertain, offer, submit };');
    expect($source)->not->toContain('document.activeElement =');
});

it('wires a focusable notice target into every page that calls useTransfer', function (): void {
    $pages = [
        'resources/js/pages/Veterans/Show.vue',
        'resources/js/pages/Veterans/Index.vue',
        'resources/js/pages/Veterans/TransferRequests.vue',
    ];

    foreach ($pages as $path) {
        $source = b06DialogSource($path);

        // The page imports the composable and takes `notice` out of its return value.
        expect($source)->toContain('useTransfer');
        expect($source)->toContain('feedback, notice');
        expect($source)->toContain('= useTransfer();');

        // The template element the composable focuses carries the ref, is programmatically
        // focusable (`tabindex="-1"`) and is a live status region.
        expect($source)->toContain('<p ref="notice" data-transfer-notice tabindex="-1" role="status"');

        expect($source)->not->toContain('document.activeElement =');
    }

    // No other resources/js file imports useTransfer, so the three pages above are the full wiring.
    $callers = [];

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path('resources/js'))) as $file) {
        if (! $file->isFile() || ! Str::endsWith($file->getFilename(), ['.vue', '.ts'])) {
            continue;
        }

        $contents = (string) file_get_contents($file->getPathname());

        if (str_contains($contents, 'useTransfer') && ! str_contains($file->getPathname(), 'composables')) {
            $callers[] = str_replace('\\', '/', substr($file->getPathname(), strlen(base_path('resources/js')) + 1));
        }
    }

    sort($callers);

    expect($callers)->toBe([
        'pages/Veterans/Index.vue',
        'pages/Veterans/Show.vue',
        'pages/Veterans/TransferRequests.vue',
    ]);
});
