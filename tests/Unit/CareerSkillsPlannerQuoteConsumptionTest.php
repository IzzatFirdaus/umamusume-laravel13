<?php

declare(strict_types=1);

/*
 * Source-level guard for the Frontend half of the Skills Planner quotation contract.
 *
 * The rendered page is browser-covered elsewhere. This test pins the ownership boundary that
 * source inspection can prove without a rendered run: the page reads Backend whole-plan quotes
 * and never reconstructs them from row fields.
 */
it('consumes backend whole-plan quotes without recomputing the plan price', function (): void {
    $source = file_get_contents(dirname(__DIR__, 2).'/resources/js/pages/Career/SkillsPlanner.vue');

    expect($source)->toBeString();
    assert(is_string($source));

    expect($source)
        ->toContain('const plannedSpend = computed(() => planned.value.length ? selection.value?.total ?? null : props.coverage.total);')
        ->toContain('const remaining = computed(() => planned.value.length ? selection.value?.remaining ?? null : props.coverage.available_remaining);')
        ->toContain('selection.value?.refusal === null')
        ->toContain('controller.signal.aborted')
        ->toContain('row.cost === null')
        ->toContain('props.coverage.total !== null')
        ->toContain('props.coverage.available_remaining !== null')
        ->toContain('unpricedPlanned.value.length === 0')
        ->not->toContain('rowCost')
        ->not->toContain('plannedExportIds')
        ->not->toContain('unmetPrerequisites')
        ->not->toContain('plannedRows.value.reduce')
        ->not->toContain('cost - row.prerequisite_cost')
        ->not->toContain('props.coverage.sp - plannedSpend.value');
});
