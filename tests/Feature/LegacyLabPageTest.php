<?php

declare(strict_types=1);

use App\Enums\RunStatus;
use App\Models\TrainingRun;
use App\Models\Umamusume;
use App\Models\Veteran;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * The Legacy Lab's three surfaces and its one write (SCREEN-006; PRD FR-G, ADR-0020 §3, ADR-0010).
 *
 * These assert the props the Inertia pages receive, not the markup they render: the pages are Vue
 * components now (ADR-0020 §1), so the server contract is the payload. The copy, the 44px targets, the
 * keyboard path and the compare alignment are asserted against the rendered DOM in
 * `tests/browser/legacy.spec.ts`.
 *
 * The cases below are the slice's acceptance: the filters C3 actually answers, the six-node graph with
 * its six names in the client's order, and the "Confirm Inheritance" write round-tripping through
 * `LegacySelectionPayload`. They also pin the record-only boundary as a *behaviour* rather than as a
 * comment, because that is the line this screen fails on if it is ever crossed: the probability and
 * affinity props are asserted to be null with a reason, so a future slice that turns one of them into
 * a number has to delete a test rather than slip past a code review.
 *
 * Rows come from factories, never the seeder, so each case names the data it asserts on.
 */

/**
 * A completed run recorded as a Veteran, with a selectable name.
 */
function legacyVeteran(string $name = 'Special Week'): Veteran
{
    return Veteran::factory()->create([
        'training_run_id' => TrainingRun::factory()->create([
            'umamusume_id' => Umamusume::factory()->create(['name' => $name])->id,
            'status' => RunStatus::Completed,
        ])->id,
    ]);
}

/**
 * The payload a Trainer records: two parents, four ancestors, one Spark each, one Affinity grade.
 *
 * @return array<string, mixed>
 */
function sixNodePayload(): array
{
    return [
        'legacies' => [
            [
                'rank' => 3,
                'is_guest' => false,
                'ancestors' => ['Grass Wonder', 'El Condor Pasa'],
                'sparks' => [
                    ['kind' => 'blue', 'target' => 'Speed', 'stars' => 2],
                    ['kind' => 'white', 'target' => null, 'stars' => 1],
                ],
            ],
            [
                'rank' => 1,
                'is_guest' => true,
                'ancestors' => ['Tokai Teio', 'Gold Ship'],
                'sparks' => [
                    ['kind' => 'pink', 'target' => 'Mile', 'stars' => 3],
                ],
            ],
        ],
        'affinity' => '◎',
    ];
}

/**
 * An `Active` run the builder will accept.
 */
function activeRun(string $name = 'Symboli Rudolf', array $attributes = []): TrainingRun
{
    return TrainingRun::factory()->create([
        'umamusume_id' => Umamusume::factory()->create(['name' => $name])->id,
        'status' => RunStatus::Active,
        ...$attributes,
    ]);
}

it('lists saved legacies as one row per pair, with both parent columns', function (): void {
    $parentA = Umamusume::factory()->create(['name' => 'Special Week']);
    $parentB = Umamusume::factory()->create(['name' => 'Tokai Teio']);

    $run = activeRun('Symboli Rudolf', [
        'inheritance_parent_a_id' => $parentA->id,
        'inheritance_parent_b_id' => $parentB->id,
        'legacy_selection' => sixNodePayload(),
    ]);

    // A run with no Legacy Select is not a saved pair, so it is not a row.
    activeRun('Silence Suzuka');

    test()->get('/legacy')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Legacy/Index')
            ->has('pairs', 1)
            ->where('pairs.0.run_id', $run->id)
            ->where('pairs.0.parent_a', 'Special Week')
            ->where('pairs.0.parent_b', 'Tokai Teio')
            // The blue column is the star count read off the payload, not a computed price.
            ->where('pairs.0.blue_grades', 'Speed ★2')
            // No Veteran rows in this fixture: the live parent count is zero, not the pair count.
            ->where('totalCount', 0)
            ->where('notice', 'Record only. This screen stores and compares what you enter. It does not compute inheritance.')
            // Owner ruling 2026-10-28: the veteran library's list, its filters and its pager moved to
            // `/veterans`; this page does not carry a second copy of them.
            ->missing('veterans')
            ->missing('filters')
            ->missing('trainees')
            ->missing('scenarios'));
});

it('names an empty parent slot rather than labelling the pair without it', function (): void {
    activeRun('Symboli Rudolf', [
        'inheritance_parent_a_id' => Umamusume::factory()->create(['name' => 'Special Week'])->id,
        'legacy_selection' => sixNodePayload(),
    ]);

    test()->get('/legacy')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('pairs.0.parent_a', 'Special Week')
            ->where('pairs.0.parent_b', null));
});

it('states the no-saved-pairs absence and keeps the live parent count', function (): void {
    test()->get('/legacy')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Legacy/Index')
            ->has('pairs', 0)
            ->where('totalCount', 0));

    legacyVeteran('Special Week');

    test()->get('/legacy')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('pairs', 0)
            ->where('totalCount', 1));
});

it('draws the six-node graph in the client order, from the run and its payload', function (): void {
    $run = activeRun('Symboli Rudolf', [
        'inheritance_parent_a_id' => Umamusume::factory()->create(['name' => 'Special Week'])->id,
        'inheritance_parent_b_id' => Umamusume::factory()->create(['name' => 'Tokai Teio'])->id,
        'legacy_selection' => sixNodePayload(),
    ]);

    test()->get("/legacy/{$run->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Legacy/Builder')
            ->where('hasSelection', true)
            ->where('trainee.name', 'Symboli Rudolf')
            // Six nodes: the trainee, two parents, four grandparents. The trainee and the two parents
            // are read from the run's own columns (ADR-0010 kept those foreign keys as the parents'
            // identity); the four grandparents are the payload's `ancestors` names, which is the
            // shape D-268 specified and the reason there is no ancestor table.
            ->where('graph.trainee.name', 'Symboli Rudolf')
            ->where('graph.parents.0.slot', 'parent_a')
            ->where('graph.parents.0.name', 'Special Week')
            ->where('graph.parents.0.rank', 3)
            ->where('graph.parents.0.is_guest', false)
            ->where('graph.parents.0.ancestors.0.name', 'Grass Wonder')
            ->where('graph.parents.0.ancestors.1.name', 'El Condor Pasa')
            ->where('graph.parents.1.slot', 'parent_b')
            ->where('graph.parents.1.name', 'Tokai Teio')
            ->where('graph.parents.1.rank', 1)
            ->where('graph.parents.1.is_guest', true)
            ->where('graph.parents.1.ancestors.0.name', 'Tokai Teio')
            ->where('graph.parents.1.ancestors.1.name', 'Gold Ship')
            // The Spark list as recorded, each with the client kind's own label and its star count.
            ->where('graph.parents.0.sparks.0.kind_label', 'Blue')
            ->where('graph.parents.0.sparks.0.target', 'Speed')
            ->where('graph.parents.0.sparks.0.stars', 2)
            ->where('graph.parents.0.sparks.1.kind_label', 'White')
            ->where('graph.parents.1.sparks.0.kind_label', 'Pink')
            ->where('graph.parents.1.sparks.0.stars', 3)
            // The stored Affinity grade travels as its own prop, because `Legacy/Builder.vue` seeds its
            // edit form from the payload. The graph is read-only display; the form is what a re-confirm
            // posts, and a form that opened blank would write blank over a recorded selection.
            ->where('affinity', '◎')
            // The preview table's `Scenario cap` column. Five stat rows, each carrying the ceiling
            // `ScenarioCaps::forRun()` owns — the same source the compare page's starting-cap cards
            // read (`LegacyController:300`), so the two screens cannot disagree about a cap. A null
            // `value` always comes with a `note`, which is how the page prints an absence instead of a
            // bare dash.
            ->has('caps', 5)
            ->has('caps.0.stat')
            ->has('caps.0.label')
            ->has('caps.0.value')
            ->has('caps.0.note')
        );
});

it('reports no Legacy selection as a named absence rather than an empty graph', function (): void {
    $run = activeRun();

    test()->get("/legacy/{$run->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // D-220: "you never opened this screen" is a disclosure, and two empty parent records
            // would be a claim about a client screen that cannot be completed that way.
            ->where('hasSelection', false)
            ->where('graph.parents.0.name', null)
            ->where('graph.parents.0.rank', null)
            ->where('graph.parents.0.ancestors.0.name', null)
            ->where('graph.parents.0.sparks', [])
            // No payload, so no grade to seed: the select opens on "Not recorded".
            ->where('affinity', null)
        );
});

it('passes the career-start projection when a selection is recorded', function (): void {
    // `StartingCapProjection` is the one owner of the cap arithmetic (`ADR-0020` §3 amendment,
    // `ADR-0025` amendment), so the page receives the rows rather than deriving them: five stats, each
    // with the base ceiling, the raise the recorded parents imply, and the sum.
    $run = activeRun('Symboli Rudolf', [
        'scenario' => 'ura_finale',
        'legacy_selection' => sixNodePayload(),
    ]);

    test()->get("/legacy/{$run->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('projection', 5)
            ->where('projection.0.stat', 'Speed')
            ->where('projection.0.base', 1400)
            ->where('projection.0.raise', 0)
            ->where('projection.0.ceiling', 1400)
            ->has('projection.0', fn (Assert $row) => $row
                ->hasAll(['stat', 'label', 'base', 'raise', 'ceiling'])));
});

it('passes no projection when the run records nothing', function (): void {
    // A run with no Legacy Select has no recorded factors, so there is no sum to state. Null is the
    // absence: the preview card prints what it does not know rather than a ceiling equal to the base,
    // which would read as "your parents add nothing".
    $run = activeRun('Symboli Rudolf');

    test()->get("/legacy/{$run->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('projection', null));
});

it('carries the JP-sourced stale provenance beside the projected ceiling', function (): void {
    // The figure's own sourcing (`GP-2`, `D-256`, `TOG-3`): the +16 row is `[JP]` and cited to one
    // guide marked stale, so the cell cannot print the number without the caveat. Asserted on the page
    // prop rather than on the service, because the obligation is that the screen carries it.
    $run = activeRun('Symboli Rudolf', ['legacy_selection' => sixNodePayload()]);

    test()->get("/legacy/{$run->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where(
            'projectionNote',
            fn (mixed $note): bool => is_string($note)
                && str_contains($note, 'Game8')
                && str_contains($note, 'stale'),
        ));
});

it('projects 1432 for a pair of ★3 Blue Speed parents against a 1400 cap', function (): void {
    // The wireframe's own figure (`legacy-builder.html:105`: `1400 | +32 | 1432`), reached by the app's
    // arithmetic rather than copied: two parents each carrying a ★3 Blue Speed factor at +16
    // (`ScenarioCaps::capRaise`), against URA Finale's Speed ceiling of 1400 (the 1200 base cap plus the
    // scenario's own +200 Speed bonus). A run with no scenario named starts from the base cap alone, so
    // the scenario is part of the figure and is set here rather than assumed.
    $run = activeRun('Symboli Rudolf', [
        'scenario' => 'ura_finale',
        'legacy_selection' => [
            'legacies' => [
                [
                    'rank' => 3, 'is_guest' => false, 'ancestors' => [null, null],
                    'sparks' => [['kind' => 'blue', 'target' => 'Speed', 'stars' => 3]],
                ],
                [
                    'rank' => 3, 'is_guest' => false, 'ancestors' => [null, null],
                    'sparks' => [['kind' => 'blue', 'target' => 'Speed', 'stars' => 3]],
                ],
            ],
            'affinity' => null,
        ],
    ]);

    test()->get("/legacy/{$run->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('projection.0.stat', 'Speed')
            ->where('projection.0.base', 1400)
            ->where('projection.0.raise', 32)
            ->where('projection.0.ceiling', 1432)
            // The other four stats carry no Blue factor here, so the projection does not inflate them.
            ->where('projection.1.raise', 0));
});

it('projects 1416 for a ★3 plus ★2 Blue pair and states the ★3-only basis', function (): void {
    // Ver 2 gap closure: the reference (§1.3.4, UMAMUSUME_REFERENCE.md:663) states +16 per ★3 Blue
    // factor and no ★1/★2 figure, so capRaise returns 16 only for stars === 3. A ★3/★2 pair projects
    // raise 16 (not 24, not the wireframe's +8 filler at legacy-builder.html:78), and projectionNote
    // states the conservative reading of silence so a Trainer is not shown an undercounted ceiling
    // as fact.
    $run = activeRun('Symboli Rudolf', [
        'scenario' => 'ura_finale',
        'legacy_selection' => [
            'legacies' => [
                [
                    'rank' => 3, 'is_guest' => false, 'ancestors' => [null, null],
                    'sparks' => [['kind' => 'blue', 'target' => 'Speed', 'stars' => 3]],
                ],
                [
                    'rank' => 3, 'is_guest' => false, 'ancestors' => [null, null],
                    'sparks' => [['kind' => 'blue', 'target' => 'Speed', 'stars' => 2]],
                ],
            ],
            'affinity' => null,
        ],
    ]);

    test()->get("/legacy/{$run->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('projection.0.stat', 'Speed')
            ->where('projection.0.base', 1400)
            ->where('projection.0.raise', 16)
            ->where('projection.0.ceiling', 1416)
            ->where('projectionNote', fn (mixed $note): bool => is_string($note)
                && str_contains($note, '★3 tier is stated')));
});

it('states no star-roll chance and no priced Affinity, and names both absences', function (): void {
    $run = activeRun(attributes: ['legacy_selection' => sixNodePayload()]);

    test()->get("/legacy/{$run->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // The record-only boundary as a behaviour. The corpus prices star-roll odds only as a wiki
            // pair flagged stale (§1.5.3) and nothing in this tree holds them as data, so the honest
            // answer is null plus a reason rather than an `Estimated` label on a number this tool
            // would have had to source from nowhere. Affinity is stored and never priced (ADR-0010).
            ->where('graph.parents.0.probability.value', null)
            ->where('graph.parents.1.probability.value', null)
            ->has('graph.parents.0.probability.title')
            ->count('affinityGrades', 3)
        );
});

it('sends a finished run\'s builder read to the record that owns its frozen Legacy (UX-22)', function (RunStatus $status): void {
    // D-260 fixes the Legacy Select result for the life of the run, so a finished career has no builder
    // to open: the page could only show a form whose write is refused. It answered 404, which reads as
    // "this career does not exist" for a run the Trainer can see in the library. The READ now lands on
    // the record that holds the frozen result, with the reason stated.
    $run = TrainingRun::factory()->create(['status' => $status]);

    $response = test()->get("/legacy/{$run->id}");

    $response->assertRedirect();
    $response->assertSessionHas('status', fn (string $message): bool => str_contains($message, 'Legacy is fixed'));
})->with([
    'Completed' => RunStatus::Completed,
    'Retired' => RunStatus::Retired,
]);

it('refuses a write to a run that is no longer being planned', function (RunStatus $status): void {
    // The WRITE keeps the 404. A 404 tells a caller the endpoint is not there, which is what a form
    // posting to a finished career should hear; nothing is silently dropped and no redirect invites a
    // second attempt at a field that cannot change.
    $run = TrainingRun::factory()->create(['status' => $status]);

    test()->put("/legacy/{$run->id}", [])->assertNotFound();
})->with([
    'Completed' => RunStatus::Completed,
    'Retired' => RunStatus::Retired,
]);

it('records a confirmed six-node selection and reads it back unchanged', function (): void {
    $run = activeRun();
    $parentA = legacyVeteran('Special Week');
    $parentB = legacyVeteran('Tokai Teio');

    $response = test()->put("/legacy/{$run->id}", [
        'affinity' => '◎',
        'legacies' => [
            [
                'legacy_id' => $parentA->id,
                'rank' => 3,
                'is_guest' => false,
                'ancestors' => ['Grass Wonder', 'El Condor Pasa'],
                'sparks' => [
                    ['kind' => 'blue', 'target' => 'Speed', 'stars' => 2],
                ],
            ],
            [
                'legacy_id' => $parentB->id,
                'rank' => 1,
                'is_guest' => true,
                'ancestors' => ['Tokai Teio', 'Gold Ship'],
                'sparks' => [
                    ['kind' => 'pink', 'target' => 'Mile', 'stars' => 3],
                ],
            ],
        ],
    ]);

    $response->assertRedirect(route('legacy.compare', ['runs' => [$run->id]]))
        ->assertSessionHas('status', 'Inheritance recorded.');

    // The column stores exactly the `LegacySelectionPayload` shape, so `legacySelection()` reads it
    // back with no translation. This is the D-260 / D-268 contract and the whole of the write's claim.
    expect($run->fresh()->legacy_selection)->toBe([
        'legacies' => [
            [
                'rank' => 3,
                'is_guest' => false,
                'ancestors' => ['Grass Wonder', 'El Condor Pasa'],
                'sparks' => [['kind' => 'blue', 'target' => 'Speed', 'stars' => 2]],
            ],
            [
                'rank' => 1,
                'is_guest' => true,
                'ancestors' => ['Tokai Teio', 'Gold Ship'],
                'sparks' => [['kind' => 'pink', 'target' => 'Mile', 'stars' => 3]],
            ],
        ],
        'affinity' => '◎',
    ])->and($run->fresh()->legacySelection()?->legacies)->toHaveCount(2);

    // The parent foreign keys travel in the same write, because ADR-0010 kept them as the parents'
    // identity and the graph's two parent names read from them.
    expect($run->fresh()->inheritance_parent_a_id)
        ->toBe($parentA->fresh()->trainingRun->umamusume_id)
        ->and($run->fresh()->inheritance_parent_b_id)
        ->toBe($parentB->fresh()->trainingRun->umamusume_id);
});

it('records a half-read selection rather than refusing it', function (): void {
    // A Trainer who has read one parent's rank and nothing else has a real screen state, and every
    // figure in the payload is nullable for that reason (ADR-0010, `keeps a payload with an unread
    // figure out of the exception path`).
    $run = activeRun();

    test()->put("/legacy/{$run->id}", [
        'affinity' => null,
        'legacies' => [
            [
                'legacy_id' => null,
                'rank' => null,
                'is_guest' => false,
                'ancestors' => [null, null],
                'sparks' => [],
            ],
        ],
    ])->assertSessionHasNoErrors();

    expect($run->fresh()->legacySelection()?->legacies[0])->toBe([
        'rank' => null,
        'is_guest' => false,
        'ancestors' => [null, null],
        'sparks' => [],
    ])->and($run->fresh()->inheritance_parent_a_id)->toBeNull();
});

it('keeps the letter ranks and grandparent details a builder-shaped save carries', function (): void {
    // The builder posts every key the request validates, so a routine confirm can no longer drop a
    // recorded rank letter, a grandparent's rank or a grandparent's Sparks on the way through
    // `payload()`. Explicit nulls for the blanks must store exactly what an omitted key stores: the
    // reader drops an absent figure, it does not widen the record with one.
    $run = activeRun();
    $parentA = legacyVeteran('Special Week');
    $parentB = legacyVeteran('Tokai Teio');

    test()->put("/legacy/{$run->id}", [
        'affinity' => null,
        'legacies' => [
            [
                'legacy_id' => $parentA->id,
                'rank' => 3,
                'rank_letter' => 'B+',
                'is_guest' => false,
                'ancestors' => ['Grass Wonder', 'El Condor Pasa'],
                'ancestors_rank_letters' => ['A', null],
                'ancestors_rank' => [2, null],
                'ancestors_sparks' => [
                    [['kind' => 'blue', 'category' => 'Stat', 'target' => 'Speed', 'stars' => 1]],
                    [],
                ],
                'sparks' => [
                    ['kind' => 'blue', 'category' => 'Stat', 'target' => 'Speed', 'stars' => 2],
                ],
            ],
            [
                'legacy_id' => $parentB->id,
                'rank' => null,
                'rank_letter' => null,
                'is_guest' => true,
                'ancestors' => [null, null],
                'ancestors_rank_letters' => [null, null],
                'ancestors_rank' => [null, null],
                'ancestors_sparks' => [[], []],
                'sparks' => [],
            ],
        ],
    ])->assertSessionHasNoErrors();

    expect($run->fresh()->legacySelection()?->legacies)->toBe([
        [
            'rank' => 3,
            'is_guest' => false,
            'ancestors' => ['Grass Wonder', 'El Condor Pasa'],
            'sparks' => [['kind' => 'blue', 'target' => 'Speed', 'stars' => 2]],
            'rank_letter' => 'B+',
            'ancestors_sparks' => [
                [['kind' => 'blue', 'target' => 'Speed', 'stars' => 1]],
                [],
            ],
            'ancestors_rank_letters' => ['A', null],
            'ancestors_rank' => [2, null],
        ],
        [
            'rank' => null,
            'is_guest' => true,
            'ancestors' => [null, null],
            'sparks' => [],
        ],
    ]);
});

it('refuses a selection the client would refuse', function (): void {
    // Both rules are `REFERENCE` §1.5.4, enforced at the boundary rather than stored as a
    // configuration the game rejects: a run may not name its own trainee as a parent, and the two
    // parents must be different Umamusume.
    $trainee = Umamusume::factory()->create(['name' => 'Symboli Rudolf']);
    $run = TrainingRun::factory()->create([
        'umamusume_id' => $trainee->id,
        'status' => RunStatus::Active,
    ]);

    $ownRun = TrainingRun::factory()->create([
        'umamusume_id' => $trainee->id,
        'status' => RunStatus::Completed,
    ]);
    $ownVeteran = Veteran::factory()->create(['training_run_id' => $ownRun->id]);

    $otherVeteran = legacyVeteran('Special Week');

    test()->put("/legacy/{$run->id}", [
        'legacies' => [[
            'legacy_id' => $ownVeteran->id,
            'is_guest' => false,
            'ancestors' => [],
            'sparks' => [],
        ]],
    ])->assertSessionHasErrors('legacies.0.legacy_id');

    test()->put("/legacy/{$run->id}", [
        'legacies' => [
            ['legacy_id' => $otherVeteran->id, 'is_guest' => false, 'ancestors' => [], 'sparks' => []],
            ['legacy_id' => $otherVeteran->id, 'is_guest' => false, 'ancestors' => [], 'sparks' => []],
        ],
    ])->assertSessionHasErrors('legacies.1.legacy_id');

    expect($run->fresh()->legacy_selection)->toBeNull();
});

it('refuses a Spark outside the five the Global client renders, and stars past the ceiling', function (): void {
    $run = activeRun();

    test()->put("/legacy/{$run->id}", [
        'legacies' => [[
            'legacy_id' => null,
            'is_guest' => false,
            'ancestors' => [],
            'sparks' => [['kind' => 'gold', 'target' => null, 'stars' => 1]],
        ]],
    ])->assertSessionHasErrors('legacies.0.sparks.0.kind');

    // Three is the ceiling and the count is rolled rather than chosen (§1.5.3).
    test()->put("/legacy/{$run->id}", [
        'legacies' => [[
            'legacy_id' => null,
            'is_guest' => false,
            'ancestors' => [],
            'sparks' => [['kind' => 'blue', 'target' => 'Speed', 'stars' => 4]],
        ]],
    ])->assertSessionHasErrors('legacies.0.sparks.0.stars');

    expect($run->fresh()->legacy_selection)->toBeNull();
});

it('aligns up to four recorded selections in rows and never ranks them', function (): void {
    $first = activeRun('Symboli Rudolf', ['legacy_selection' => sixNodePayload()]);
    $second = activeRun('Kitasan Black', [
        'legacy_selection' => [
            'legacies' => [[
                'rank' => 2,
                'is_guest' => false,
                'ancestors' => ['Mejiro McQueen'],
                'sparks' => [['kind' => 'green', 'target' => 'Marching Twinkle', 'stars' => 1]],
            ]],
            'affinity' => null,
        ],
    ]);

    $response = test()->get("/legacy/compare?runs[]={$first->id}&runs[]={$second->id}");

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Legacy/Compare')
            ->count('columns', 2)
            // The Trainer's own order, not the database's: `runsInOrder()` re-keys `whereIn`, because
            // a shuffled column set is a comparison of the wrong two things.
            ->where('columns.0.run_id', $first->id)
            ->where('columns.0.trainee', 'Symboli Rudolf')
            ->where('columns.1.run_id', $second->id)
            ->where('columns.1.trainee', 'Kitasan Black')
            // Per-kind counts, straight off the recorded list. A sum across kinds would be a number
            // this tool invented, so the props carry the per-kind counts and nothing else.
            ->where('columns.0.graph.parents.0.spark_counts.0.kind', 'blue')
            ->where('columns.0.graph.parents.0.spark_counts.0.count', 1)
            ->where('columns.0.graph.parents.0.spark_counts.0.kind_label', 'Blue')
            ->where('columns.0.graph.parents.1.spark_counts.0.count', 0)
            ->where('columns.0.graph.parents.1.spark_counts.2.kind_label', 'Green')
            ->where('columns.1.graph.parents.0.spark_counts.2.count', 1)
            // The same null-plus-reason on the compare surface as on the builder.
            ->where('columns.0.graph.parents.0.probability.value', null)
        );
});

it('caps the comparison at four and names the refusal', function (): void {
    $runs = collect(range(1, 5))->map(fn (int $index): TrainingRun => activeRun("Trainee {$index}"));

    $query = $runs->map(fn (TrainingRun $run): string => 'runs[]='.$run->id)->implode('&');

    test()->get("/legacy/compare?{$query}")
        ->assertRedirect(route('legacy.index'))
        ->assertSessionHasErrors('runs');
});

it('accepts three runs and renders the comparison without redirect', function (): void {
    $runs = collect(range(1, 3))->map(fn (int $index): TrainingRun => activeRun("Trainee {$index}", ['legacy_selection' => sixNodePayload()]));

    $query = $runs->map(fn (TrainingRun $run): string => 'runs[]='.$run->id)->implode('&');

    test()->get("/legacy/compare?{$query}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Legacy/Compare')
            ->count('columns', 3)
            ->where('columns.0.run_id', $runs[0]->id)
            ->where('columns.1.run_id', $runs[1]->id)
            ->where('columns.2.run_id', $runs[2]->id)
            // The wireframe's starting-cap cards: five rows per column, and Wit is the scenario's
            // published cap because this build stores no entered Wit ceiling (ADR-0025).
            ->has('columns.0.caps', 5)
            ->where('columns.0.caps.0.stat', 'speed')
            ->where('columns.0.caps.4.label', 'Wit')
            ->where('columns.0.caps.4.note', fn (mixed $note): bool => is_string($note) && $note !== '')
        );
});

it('accepts four runs and renders the comparison without redirect', function (): void {
    $runs = collect(range(1, 4))->map(fn (int $index): TrainingRun => activeRun("Trainee {$index}", ['legacy_selection' => sixNodePayload()]));

    $query = $runs->map(fn (TrainingRun $run): string => 'runs[]='.$run->id)->implode('&');

    test()->get("/legacy/compare?{$query}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Legacy/Compare')
            ->count('columns', 4)
            ->where('columns.0.run_id', $runs[0]->id)
            ->where('columns.1.run_id', $runs[1]->id)
            ->where('columns.2.run_id', $runs[2]->id)
            ->where('columns.3.run_id', $runs[3]->id)
        );
});

it('lists no comparable run when none carries a selection', function (): void {
    // A run with no payload would print a column of N/A, which is a screen that looks compared and
    // is not, so it is not offered at all.
    activeRun('Symboli Rudolf');
    $recorded = activeRun('Kitasan Black', ['legacy_selection' => sixNodePayload()]);

    test()->get('/legacy/compare')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->count('columns', 0)
            ->count('comparable', 1)
            ->where('comparable.0.id', $recorded->id)
        );
});

it('does not let the literal compare segment bind to the run route', function (): void {
    // `/legacy/compare` is declared first and `{run}` is `whereNumber`, the same pair of decisions
    // `runs.import` and `runs.{run}` already make. Without one of the two this is a 404 on a number
    // binding, which would read as "the screen is broken" rather than as a routing mistake.
    test()->get('/legacy/compare')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Legacy/Compare'));
});

it('shows a frozen Veteran record through the read-only compare destination, not the closed builder (D13)', function (): void {
    // D13: a finished run's builder redirects back to the Veteran, so a graph link aimed at the builder
    // was a loop. The frozen record is the single-run compare page, which renders the six nodes from the
    // stored payload; the editable builder stays offered only for an Active run.
    $parentA = Umamusume::factory()->create(['name' => 'Special Week']);
    $parentB = Umamusume::factory()->create(['name' => 'Tokai Teio']);
    $run = TrainingRun::factory()->create([
        'umamusume_id' => Umamusume::factory()->create(['name' => 'Symboli Rudolf'])->id,
        'status' => RunStatus::Completed,
        'inheritance_parent_a_id' => $parentA->id,
        'inheritance_parent_b_id' => $parentB->id,
        'legacy_selection' => sixNodePayload(),
    ]);
    $veteran = Veteran::factory()->create(['training_run_id' => $run->id]);

    $show = test()->get(route('veterans.show', $veteran))->assertOk()->inertiaProps('veteran');
    expect($show['builder_url'])->toBeNull()
        ->and($show['record_url'])->toBe(route('legacy.compare', ['runs' => [$run->id]]));

    $compare = test()->get(route('veterans.compare', ['veterans' => [$veteran->id]]))->assertOk()->inertiaProps('columns.0');
    expect($compare['builder_url'])->toBeNull()
        ->and($compare['record_url'])->toBe(route('legacy.compare', ['runs' => [$run->id]]));

    // The builder read still keeps its closed-run guard.
    test()->get("/legacy/{$run->id}")->assertRedirect(route('veterans.show', $veteran));

    // The record destination prints the stored six nodes: both parents and all four ancestors.
    test()->get($show['record_url'])->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Legacy/Compare')
            ->count('columns', 1)
            ->where('columns.0.run_id', $run->id)
            ->where('columns.0.graph.parents.0.name', 'Special Week')
            ->where('columns.0.graph.parents.0.ancestors.0.name', 'Grass Wonder')
            ->where('columns.0.graph.parents.0.ancestors.1.name', 'El Condor Pasa')
            ->where('columns.0.graph.parents.1.name', 'Tokai Teio')
            ->where('columns.0.graph.parents.1.ancestors.0.name', 'Tokai Teio')
            ->where('columns.0.graph.parents.1.ancestors.1.name', 'Gold Ship'));
});

it('offers no record link for a Veteran whose run has no recorded ancestry (D13)', function (): void {
    $run = TrainingRun::factory()->create([
        'umamusume_id' => Umamusume::factory()->create(['name' => 'Rice Shower'])->id,
        'status' => RunStatus::Completed,
    ]);
    $veteran = Veteran::factory()->create(['training_run_id' => $run->id]);

    $show = test()->get(route('veterans.show', $veteran))->assertOk()->inertiaProps('veteran');
    expect($show['builder_url'])->toBeNull()
        ->and($show['record_url'])->toBeNull()
        ->and($show['hasSelection'])->toBeFalse();
});

it('keeps the Active-run builder door on the saved-pairs list and points a finished pair at its record (D13)', function (): void {
    $active = activeRun('Symboli Rudolf', ['legacy_selection' => sixNodePayload()]);
    $finished = TrainingRun::factory()->create([
        'umamusume_id' => Umamusume::factory()->create(['name' => 'Kitasan Black'])->id,
        'status' => RunStatus::Completed,
        'legacy_selection' => sixNodePayload(),
    ]);

    $pairs = test()->get('/legacy')->assertOk()->inertiaProps('pairs');
    $byRun = collect($pairs)->keyBy('run_id');

    expect($byRun[$active->id]['builder_url'])->toBe(route('legacy.builder', $active->id))
        ->and($byRun[$finished->id]['builder_url'])->toBe(route('legacy.compare', ['runs' => [$finished->id]]));
});

it('summarizes both assignments before the editor and offers in-page jumps with return links (D06)', function (): void {
    $builder = (string) file_get_contents(base_path('resources/js/pages/Legacy/Builder.vue'));

    // The opening summary states both parent labels and their assigned names, with jump links to
    // each parent editor, the spark summary and the preview.
    expect($builder)->toContain('aria-labelledby="legacy-jump-heading"')
        ->and($builder)->toContain('Go to {{ parent.label }}')
        ->and($builder)->toContain('href="#legacy-spark-summary"')
        ->and($builder)->toContain('href="#legacy-preview"')
        ->and($builder)->toContain('Back to assignments')
        ->and($builder)->toContain(':id="`legacy-parent-${parent.slot}`"')
        ->and($builder)->toContain('id="legacy-spark-summary" tabindex="-1"')
        ->and($builder)->toContain('id="legacy-preview" tabindex="-1"')
        ->and($builder)->toContain('assignedAncestors(index)')
        // The editor order and savebar are untouched: the confirmation sentence still ships once on
        // the bar beside the action.
        ->and($builder)->toContain('Nothing is saved until you confirm.');
});
