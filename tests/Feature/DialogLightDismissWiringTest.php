<?php

declare(strict_types=1);

/*
 * MWG F9's fallback actually reaches the dialogs it was written for.
 *
 * `closedby` is Limited availability — Chrome 134+, Firefox 141+, not Safari. Where it is absent a
 * modal `<dialog>` carrying only the attribute behaves as `closerequest`: Escape still closes it but
 * a backdrop click does nothing, and the published guidance marks the pointer-position fallback
 * MANDATORY. `useDialogLightDismiss` is that fallback.
 *
 * It was written and then never called. Measured 2026-12-09: `grep -r useDialogLightDismiss` over
 * `resources/js` returned the composable's own definition and nothing else, and
 * `git log --all -S 'useDialogLightDismiss' -- resources/js/components` returned no commit at all,
 * so no consumer had ever existed on any branch. Three dialogs meantime carried `closedby="any"` and
 * relied on an attribute Safari does not implement.
 *
 * The browser spec `dialog-light-dismiss.spec.ts` drives the behaviour correctly and is not at
 * fault — but its own header claims it "asserts the wiring on all three where the wiring is what can
 * silently rot", and it asserts no such thing. It could not: it is a rendered check that runs in
 * Chromium, and the rankest form of this defect is "no consumer imports the composable", which the
 * page cannot observe. This case covers exactly that gap.
 */
it('wires the light-dismiss fallback into every dialog that uses closedby', function (): void {
    /** @var array<string, string> dialog-bearing component => the ref it owns */
    $dialogs = [
        'resources/js/components/support/CardPicker.vue' => 'dialog',
        'resources/js/components/career/RaceCard.vue' => 'dialog',
        'resources/js/components/career/TeamRoster.vue' => 'dialog',
    ];

    foreach ($dialogs as $path => $ref) {
        $source = (string) file_get_contents(base_path($path));

        // The dialog must still ask the browser to light-dismiss...
        expect($source)->toContain('closedby="any"');

        // ...and must carry the fallback for the engines that ignore the request.
        expect($source)->toContain("import { useDialogLightDismiss } from '../../composables/useDialogLightDismiss';");
        expect($source)->toContain('const '.$ref.' = ref<HTMLDialogElement | null>(null);');
        expect($source)->toContain('useDialogLightDismiss('.$ref.');');
    }

    /*
     * And the composable must attach reactively, for the same reason the IME guard does: a dialog
     * mounted lazily or swapped on re-render has a null ref when `onMounted` runs, so a mount-only
     * read leaves the fallback unbound. Its teardown must also remove the listener from the element
     * it actually bound rather than re-reading the ref, which may have moved on or gone null.
     */
    $composable = (string) file_get_contents(base_path('resources/js/composables/useDialogLightDismiss.ts'));

    expect($composable)
        ->toContain('watch(')
        ->toContain("flush: 'post'")
        ->toContain('immediate: true')
        ->toContain('bound.removeEventListener')
        ->toContain("if ('closedBy' in HTMLDialogElement.prototype)");

    expect($composable)->not->toContain('onMounted(');
});
