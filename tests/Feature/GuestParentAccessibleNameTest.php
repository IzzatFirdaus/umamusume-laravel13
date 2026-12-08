<?php

declare(strict_types=1);

use App\Services\Legacy\AncestryGraph;

/*
 * AUD-20261128-002-F08 — the two guest-parent checkboxes must not share an accessible name.
 *
 * The defect, as filed: Legacy/Builder.vue rendered "Rented from a friend" as the visible label on
 * BOTH guest checkboxes, so neither said which parent slot it belonged to (WCAG 4.1.2). A Trainer
 * using assistive technology heard the same name twice and could not tell the options apart.
 *
 * **Why this is a server test for a frontend defect.** The correction appends the parent's slot
 * label to the accessible name, and `parent.label` is not chosen by the Vue file:
 * `AncestryGraph::build()` supplies it. So the half that makes the two names distinct is decided
 * here, and it is testable without a browser. The other half — that the attribute reaches the
 * `<input>` in both of `BaseCheckbox`'s render branches — is a component contract, pinned
 * separately below by reading the SFC.
 *
 * **What this does not prove.** No browser and no axe run exists for this, and gate #294 forbids one.
 * A passing case here means the payload carries distinct slot labels and the component publishes
 * them; it does not mean a screen reader announces them well, which is the acceptance criterion
 * still outstanding.
 */

it('gives each parent slot its own label, so the two guest names cannot collide', function (): void {
    $graph = AncestryGraph::build(null, 'Vodka', null, null);

    expect($graph['parents'])->toHaveCount(2);

    $labels = array_map(static fn (array $parent): mixed => $parent['label'], $graph['parents']);

    // The whole defect in one assertion: two slots, two different labels.
    expect($labels)->toBe(['Parent A', 'Parent B'])
        ->and(array_unique($labels))->toHaveCount(2);
});

it('keeps each parent label distinct on its own node, not only in list order', function (): void {
    $graph = AncestryGraph::build(null, 'Vodka', null, null);

    foreach ($graph['parents'] as $index => $parent) {
        // The slot is on the node itself: a checkbox rendered per parent reads only its own row.
        expect($parent['slot'])->not->toBe('')
            ->and($parent['label'])->not->toBe('')
            ->and($parent['label'])->toContain('Parent');

        // And the slot id is what makes the two checkboxes separate controls at all.
        $other = $graph['parents'][1 - $index];
        expect($parent['slot'])->not->toBe($other['slot'])
            ->and($parent['label'])->not->toBe($other['label']);
    }
});

it('names the guest checkbox from the parent slot, not from the shared visible words', function (): void {
    $builder = (string) file_get_contents(base_path('resources/js/pages/Legacy/Builder.vue'));

    // The correction: the accessible name appends the slot label the payload supplies.
    expect($builder)->toContain('Rented from a friend, ${parent.label}');

    /*
     * WCAG 2.5.3 (Label in Name): "Rented from a friend" must remain a substring of the accessible
     * name, so the visible wording still matches what assistive technology announces. The prefix is
     * therefore load-bearing and may not be reworded to something the eye does not see.
     */
    expect($builder)->toContain('label="Rented from a friend"');
});

it('binds the ariaLabel prop on the checkbox in both render branches', function (): void {
    $checkbox = (string) file_get_contents(base_path('resources/js/components/Form/BaseCheckbox.vue'));

    // One declaration on the props interface.
    expect($checkbox)->toContain('ariaLabel?: string;');

    /*
     * Two bindings, one per template branch. `BaseCheckbox` renders a `<label>` wrapper when it has a
     * `label` prop and a bare wrapper when it does not; a single binding would leave the other branch
     * announcing the visible text alone, which is the defect returning for half the call sites.
     */
    expect(substr_count($checkbox, ':aria-label="ariaLabel"'))->toBe(2);
});
