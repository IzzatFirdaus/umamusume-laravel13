<?php

declare(strict_types=1);

/*
 * A control whose SHAPE changed leaves behind every spec that drives the old shape.
 *
 * This is the sibling of `BrowserSpecClassAssertionsTest`, which catches a retired CSS class. That
 * guard would not have caught AUD-20261208-AUD-001 **F-3**: `umamusume_id` on the snapshot Setup
 * screen stopped being a `<select>` when N3.31 / TD-07 moved it to the shared searchable Combobox,
 * and every spec that called `selectOption('select[name="umamusume_id"]')` kept compiling and kept
 * failing at run time. Nothing in the suite noticed, because a selector is a string.
 *
 * `selectOption` on a missing element waits and then fails, so the damage is never silent in a real
 * run — but it lands on whoever runs the browser suite next, on a screen that is fine, which is the
 * same failure shape the retired-class guard was written to stop.
 *
 * **Why this is a declared list and not a derivation.** "Is this control still a native select" is
 * not a fact a regex can settle: `umamusume_id` is still a `<select>` on `Runs/Import.vue`, so a
 * global rule would flag a legitimate spec. What changed is a DECISION about one screen, so the
 * entry names both the field and the page it stopped being a select on.
 *
 * **Scoping.** An entry only bites in a spec or page object that actually names its page. A spec
 * driving a different route with the same field name is left alone, which is what keeps
 * `run-import.spec.ts`'s `select[name="umamusume_id"]` correct and unflagged.
 */

/**
 * Field name => the page fragment it is retired on, the replacement, and the decision record.
 *
 * Add a line the day a control stops being a native select. Removing one is a decision too.
 *
 * @var array<string, array{page: string, replaced_by: string, record: string}>
 */
const RETIRED_SELECT_CONTROLS = [
    'umamusume_id' => [
        'page' => '/career/snapshot/setup',
        'replaced_by' => 'the shared searchable Combobox',
        'record' => 'TD-07 / N3.31; defect filed as AUD-20261208-AUD-001 F-3',
    ],
];

it('drives no retired <select> in a spec that names the page where it changed', function (): void {
    $files = [];

    // RecursiveDirectoryIterator, not glob('**'): PHP's glob does not expand `**`, so a glob-based
    // walk would scan one directory and pass without having looked.
    $walk = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(base_path('tests/browser'), FilesystemIterator::SKIP_DOTS),
    );

    foreach ($walk as $file) {
        $name = $file->getFilename();

        // Page objects live beside the specs and are the more likely place for the stale call.
        if (! str_ends_with($name, '.spec.ts') && ! str_ends_with($name, '.ts')) {
            continue;
        }

        $files[str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname())] =
            (string) file_get_contents($file->getPathname());
    }

    // The floor separates "no spec drives a retired select" from "the walk found nothing". Measured
    // 2026-12-08: 57 spec files plus the page objects under `tests/browser`.
    expect(count($files))->toBeGreaterThanOrEqual(40)->and($files)->not->toBeEmpty();

    $offenders = [];

    foreach ($files as $path => $source) {
        foreach (RETIRED_SELECT_CONTROLS as $field => $entry) {
            // Only a spec that names the page is answerable for that page's control shape.
            if (! str_contains($source, $entry['page'])) {
                continue;
            }

            $selector = 'select[name="'.$field.'"]';

            foreach (preg_split('/\R/', $source) ?: [] as $index => $line) {
                if (str_contains($line, $selector)) {
                    $offenders[] = $path.':'.($index + 1).': '.trim($line);
                }
            }
        }
    }

    expect($offenders)->toBe([], "A spec still drives a <select> that this page no longer renders.\n"
        ."The field moved to a different control; drive that control instead of the old selector.\n"
        .'Retired shapes in this guard: '.implode(', ', array_map(
            static fn (string $field, array $entry): string => $field.' on '.$entry['page']
                .' -> '.$entry['replaced_by'].' ('.$entry['record'].')',
            array_keys(RETIRED_SELECT_CONTROLS),
            RETIRED_SELECT_CONTROLS,
        ))."\n"
        .implode("\n", $offenders));
});

/*
 * A second retired shape, found the hard way.
 *
 * `d298ca15` moved `Career/Timeline.vue`'s unrecorded Energy and SP cells from a `title` to
 * `AbsenceValue`'s disclosure. `career-timeline.spec.ts` still asserted the old shape — exact
 * `textContent === 'N/A'` plus a truthy `title` — so it would have redded at the next browser run on
 * a screen that was correct. That is the F-3 class again, this time introduced by the commit that
 * fixed the absence.
 *
 * `RETIRED_SPEC_SHAPES` names a spec assertion form that a component change invalidated, keyed on the
 * file that must no longer contain it. Same reasoning as the select list: this is a decision about
 * one surface, not a rule a regex can derive — "asserts N/A" is legitimate on dozens of specs that
 * never involved `AbsenceValue`.
 *
 * @var array<string, array{forbidden: string, replaced_by: string, record: string}>
 */
const RETIRED_SPEC_SHAPES = [
    'tests/browser/career-timeline.spec.ts' => [
        // The pre-OD-03 form: the reason lived on the cell's own `title`.
        'forbidden' => "title: node.getAttribute('title'),",
        'replaced_by' => 'reading the summary marker and its sr-only reason',
        'record' => 'OD-03; corrected in 91d77906',
    ],
];

it('asserts no retired shape in the spec whose surface was migrated', function (): void {
    $offenders = [];

    foreach (RETIRED_SPEC_SHAPES as $path => $entry) {
        $source = (string) file_get_contents(base_path($path));

        foreach (preg_split('/\R/', $source) ?: [] as $index => $line) {
            if (str_contains($line, $entry['forbidden'])) {
                $offenders[] = $path.':'.($index + 1).': '.trim($line);
            }
        }
    }

    expect($offenders)->toBe([], "A spec still reads a shape this surface no longer renders.\n"
        .implode("\n", array_map(
            static fn (string $path, array $entry): string => $path.' -> '.$entry['replaced_by']
                .' ('.$entry['record'].')',
            array_keys(RETIRED_SPEC_SHAPES),
            RETIRED_SPEC_SHAPES,
        ))."\n"
        .implode("\n", $offenders));
});
