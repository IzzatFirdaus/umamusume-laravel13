<?php

declare(strict_types=1);

it('registers Grandmasters under the seeding contract key with its own verification date', function (): void {
    /** @var array<string, array<string, mixed>> $matrix */
    $matrix = (array) config('scenarios.scenarios');

    // The key is the seeding contract's key, not a label-derived alias: a second spelling would
    // make one scenario addressable by two names on the seeding side.
    expect($matrix)->toHaveKey('grand_masters');

    $grandmasters = $matrix['grand_masters'];

    expect($grandmasters['full_label'])->toBe('Grandmasters: Legacies Immortal')
        ->and($grandmasters['live_on_global'])->toBe('2026-12-01')
        // A per-scenario date shape, not a second contract: `ScenarioSectionBuilder::capsSection()`
        // reads it before the shared `scenarios.verified_at`, so it is live rather than inert.
        ->and($grandmasters['verified_at'])->toBe('2026-12-11');
});
