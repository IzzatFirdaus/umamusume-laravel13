<?php

declare(strict_types=1);

/*
 * `components/ui/Flash.vue` — the one live region every page's status message goes through.
 *
 * Its six guarantees are all WCAG-shaped and all invisible to a payload test: the region is mounted
 * empty so it exists before its message (4.1.3), the dismiss control sits outside it so it does not
 * join the announcement, the accessible name is explicit because `role="status"` takes none from
 * content, and the timer is owned here rather than by each page.
 *
 * **Why a source guard and not a rendered one.** `flash-name-mechanism.spec.ts` owns the announcement
 * behaviour and is gate-blocked, and the timer is five seconds so any browser case that read it would
 * race. What can be settled exactly is the structure and the lifetime — and the lifetime is the part
 * that had a real defect: the timer was cleared on re-schedule and on dismiss but never on unmount, so
 * navigating away with a banner on screen left a callback holding an unmounted component.
 */
it('mounts the flash region before its message and never outlives the component', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/components/ui/Flash.vue'));

    // Always mounted: the region is the element, and only its text and paint classes are conditional.
    expect($source)->toContain(":class=\"visible ? 'text-sm text-ink' : 'sr-only'\"")
        ->and($source)->toContain("{{ visible ?? '' }}");

    // A name, because `role="status"` contributes none of its own.
    expect($source)->toContain('role="status"')
        ->toContain(':aria-label="visible ?? undefined"');

    // The dismiss control is a sibling of the region, never a child of it.
    $regionAt = strpos($source, 'role="status"');
    expect($regionAt)->not->toBeFalse();
    $afterRegion = substr($source, (int) $regionAt);
    $regionClose = strpos($afterRegion, '</');
    expect(substr($afterRegion, 0, (int) $regionClose))->not->toContain('<button');

    // The timer is cleared on every path that ends it: re-schedule, dismiss, and teardown.
    expect($source)->toContain('clearTimeout(timer)')
        ->toContain('onBeforeUnmount(')
        // Teardown must also drop the handle, or a later schedule() would clear a dead timer id.
        ->toMatch('/onBeforeUnmount\(\(\) => \{\s*if \(timer !== undefined\) \{\s*clearTimeout\(timer\);\s*timer = undefined;/s');
});
