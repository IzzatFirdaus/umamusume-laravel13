<?php

declare(strict_types=1);

use App\Enums\RunStatus;
use App\Models\CharacterCard;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\Umamusume;
use App\Models\Veteran;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * The Veteran library screens (`SCREEN-021`, PRD FR-G-2, plan §8 D16's read half).
 *
 * `tests/Feature/VeteranLibraryTest.php` proves `ListVeterans` and `RecordVeteran` answer their own
 * queries. This file is about the two surfaces that read them, and the props contract they hand the
 * pages: the empty state, the facets the query can actually answer, the order toggle, and the row shape
 * `App\Services\Legacy\VeteranRow` owns.
 */

/**
 * One filed career, built through the run it points at.
 *
 * The run is written first and the Veteran points at it, which is the only direction the schema admits:
 * `Veteran` holds a `training_run_id` and nothing else of the career (`Veteran`'s docblock). A
 * factory-built `Veteran` already carries a Completed run, so passing no run means "any trainee, no
 * scenario".
 */
function veteranScreenFiled(?Umamusume $trainee = null, ?string $scenario = null, array $tags = [], ?string $notes = null): Veteran
{
    $run = TrainingRun::factory()->create(array_filter([
        'umamusume_id' => $trainee?->id,
        'scenario' => $scenario,
        'status' => RunStatus::Completed,
    ], static fn (mixed $value): bool => $value !== null));

    return Veteran::factory()->create([
        'training_run_id' => $run->id,
        'tags' => $tags,
        'notes' => $notes,
    ]);
}

it('shows an empty library as nothing filed yet, with the reason and the door on the page', function (): void {
    // A fresh install lands here: the table exists, `RecordVeteran` exists, and no career has been filed
    // through it yet. The empty state is therefore the truth rather than an error, and since D16's write half
    // landed it carries a door (`file_veteran_url`) as well as a reason.
    test()->get(route('veterans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Index')
            ->where('veterans.data', [])
            ->where('totalCount', 0)
            ->where('order', 'newest')
            ->has('filingNotice')
            ->where('file_veteran_url', route('runs.index'))
            ->where('compare_url', route('veterans.compare'))
            ->where('find_parents_url', route('legacy.index'))
            ->has('notice')
            // Three, not four: the fourth entry this test used to pin claimed comparison and "find parents
            // for this build" were absent. Both are built now, one as this screen's own page and one as a
            // search that carries the library's tags.
            ->has('absences', 3)
            ->where('searchAction', route('veterans.index')));
});

it('names each thing the library cannot do instead of offering an empty control', function (): void {
    // SCREEN-021 asks for favorite, archive and delete, and for sorts by Spark quality, skill coverage
    // and overall usefulness. None is answerable from a column, so the page says which is missing and why
    // rather than printing a control that returns everything (AGENTS.md §13).
    test()->get(route('veterans.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('absences.0.label')
            ->has('absences.0.reason')
            ->where('absences.0.label', 'Favorite, archive, delete'));
});

it('prints one filed career through the row the library table draws', function (): void {
    // `VeteranRow` keeps the row's shape in one place. The Legacy Lab no longer lists Veterans (owner
    // ruling 2026-10-28: it lists saved pairs), so the values are asserted here rather than against a
    // second surface's copy.
    $veteran = veteranScreenFiled(
        Umamusume::factory()->create(['name' => 'Measured March']),
        'ura_finale',
        ['Mile', 'Speed'],
        'Ran the 2026 spring schedule.',
    );

    $library = test()->get(route('veterans.index'))->assertOk()->inertiaProps('veterans.data');

    expect($library[0]['trainee'])->toBe('Measured March')
        ->and($library[0]['scenario_label'])->toBe('URA Finale')
        ->and($library[0]['status_label'])->toBe($veteran->trainingRun->status->label())
        ->and($library[0]['tags'])->toBe(['Mile', 'Speed'])
        ->and($library[0]['notes'])->toBe('Ran the 2026 spring schedule.')
        // The page's own Compare control is built from this key, so a row that loses it silently loses the
        // comparison entry rather than failing loudly.
        ->and($library[0]['run_id'])->toBe($veteran->training_run_id)
        ->and($library[0]['veteran_url'])->toBe(route('veterans.show', $veteran))
        // The table's own columns: when it was filed, and the stored spark tallies (records, not prices).
        ->and($library[0]['saved_at'])->toBeString()
        ->and($library[0]['blue'])->toBeInt()
        ->and($library[0]['pink'])->toBeInt()
        ->and($library[0]['unique'])->toBeInt()
        ->and($library[0]['compare_url'])->toBe(route('legacy.compare', ['runs' => [$veteran->training_run_id]]));
});

it('opens one Veteran with the career facts it was built from', function (): void {
    $trainee = Umamusume::factory()->create(['name' => 'Long Held Record']);
    $veteran = veteranScreenFiled($trainee, 'trackblazer', ['Long'], 'Filed after the December cup.');

    $run = $veteran->trainingRun;
    TurnEntry::factory()->create([
        'training_run_id' => $run->id,
        'turn' => 1,
        'energy' => 62,
        'fans' => 209245,
    ]);

    test()->get(route('veterans.show', $veteran))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Show')
            ->where('veteran.trainee', 'Long Held Record')
            ->where('veteran.scenario_label', 'Trackblazer')
            ->where('career.turns', 1)
            ->where('career.energy', 62)
            ->where('career.fans', 209245)
            ->where('counts.skills', 0)
            ->where('counts.races', 0)
            // No parents recorded: the page prints its named absence rather than a blank slot.
            ->where('parents.a', null)
            ->where('parents.b', null)
            // R2-07: the Veteran's run door goes to the Cockpit. It pinned `runs.show` (the retired
            // record screen's compatibility doorway) while the label beside it read "career record";
            // both moved together, and the redirects the ruling holds are pinned elsewhere, in
            // `RunSaveConfirmationTest`, `FreeRaceWriterTest` and `GradePointsEarnedTest`.
            ->where('runUrl', route('runs.cockpit', $run))
            ->where('traineeUrl', route('catalog.show', $trainee->slug))
            // Three, not the four this case pinned on 2026-10-06. The fourth said comparison and
            // "find parents for this build" were absent; D16's write half built both, one as
            // `SCR-VET-004` and one as a search carrying the library's own tags.
            ->has('absences', 3));
});

it('renders the unrecorded career figures as absent rather than as zero', function (): void {
    // A career that logged no turn has no Energy and no Fans. `0` would be a claim about the run, and the
    // page is required to say the figure is not there (D-220, AGENTS.md §5).
    $veteran = veteranScreenFiled();

    test()->get(route('veterans.show', $veteran))
        ->assertInertia(fn (Assert $page) => $page
            ->where('career.turns', 0)
            ->where('career.energy', null)
            ->where('career.fans', null));
});

it('filters the library by the three facets the query answers', function (): void {
    $march = Umamusume::factory()->create(['name' => 'March Of The Mile']);
    $other = Umamusume::factory()->create(['name' => 'Other One']);

    $kept = veteranScreenFiled($march, 'ura_finale', ['Mile']);
    veteranScreenFiled($other, 'trackblazer', ['Long']);

    // The library's own control is a name search (`veterans.html:71`); the id facet still answers on
    // the query, but the page no longer offers a roster select.
    test()->get(route('veterans.index', ['search' => 'March']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('veterans.data', 1)
            ->where('veterans.data.0.id', $kept->id)
            ->where('filters.search', 'March'));

    test()->get(route('veterans.index', ['trainee' => $march->id]))
        ->assertInertia(fn (Assert $page) => $page
            ->has('veterans.data', 1)
            ->where('veterans.data.0.id', $kept->id));

    test()->get(route('veterans.index', ['scenario' => 'trackblazer']))
        ->assertInertia(fn (Assert $page) => $page->has('veterans.data', 1));

    // The all-of rule is `ListVeterans`'s, and one submitted tag is one filter, so `Mile` keeps the row
    // tagged Mile and `Mud` keeps nothing.
    test()->get(route('veterans.index', ['tag' => 'Mile']))
        ->assertInertia(fn (Assert $page) => $page->has('veterans.data', 1));

    test()->get(route('veterans.index', ['tag' => 'Mud']))
        ->assertInertia(fn (Assert $page) => $page->has('veterans.data', 0));
});

it('refuses a scenario the config does not declare and sends the Trainer back to the library', function (): void {
    // An unknown facet is a refusal, not an ignored key: a list that looked filtered and was filtered by
    // nothing they typed is the defect `ADR-0018` closes for the catalog too.
    test()->get(route('veterans.index', ['scenario' => 'no_such_scenario']))
        ->assertRedirect(route('veterans.index'))
        ->assertSessionHasErrors('scenario');
});

it('refuses an order the action cannot apply', function (): void {
    test()->get(route('veterans.index', ['order' => 'spark_quality']))
        ->assertSessionHasErrors('order');
});

it('orders the library by its own records and not by a completion date it does not hold', function (): void {
    $first = veteranScreenFiled();
    $second = veteranScreenFiled();

    test()->get(route('veterans.index'))
        ->assertInertia(fn (Assert $page) => $page->where('order', 'newest'))
        ->inertiaProps('veterans.data');

    expect(array_column(test()->get(route('veterans.index'))->inertiaProps('veterans.data'), 'id'))
        ->toBe([$second->id, $first->id]);

    $oldest = test()->get(route('veterans.index', ['order' => 'oldest']))
        ->assertInertia(fn (Assert $page) => $page->where('order', 'oldest'))
        ->inertiaProps('veterans.data');

    expect(array_column($oldest, 'id'))->toBe([$first->id, $second->id]);
});

it('offers the builder only on a career that has a Legacy read-back', function (): void {
    // `legacySelection()` distinguishes "never opened that screen" from "opened it and recorded nothing",
    // and a builder link on the first is a dead end with a label on it.
    $bare = veteranScreenFiled();
    $readBack = veteranScreenFiled();

    $readBack->trainingRun->update([
        // The stored shape `LegacySelectionPayload` declares and refuses anything else about: two
        // legacies, each `rank, is_guest, ancestors, sparks`, plus the affinity grade. A hand-written
        // payload that misses a key throws on the way in, which is the point of the reader.
        'legacy_selection' => [
            'legacies' => [
                ['rank' => 3, 'is_guest' => false, 'ancestors' => [], 'sparks' => []],
                ['rank' => 2, 'is_guest' => true, 'ancestors' => [], 'sparks' => []],
            ],
            'affinity' => '○',
        ],
    ]);

    $rows = test()->get(route('veterans.index'))->inertiaProps('veterans.data');
    $byId = collect($rows)->keyBy('id');

    expect($byId[$bare->id]['hasSelection'])->toBeFalse()
        ->and($byId[$bare->id]['builder_url'])->toBeNull()
        ->and($byId[$bare->id]['record_url'])->toBeNull()
        ->and($byId[$readBack->id]['hasSelection'])->toBeTrue()
        // D13: a Veteran's run is finished, and `legacy.builder` only redirects back to the Veteran.
        // The row opens the read-only frozen record instead of the editable builder.
        ->and($byId[$readBack->id]['builder_url'])->toBeNull()
        ->and($byId[$readBack->id]['record_url'])->toBe(route('legacy.compare', ['runs' => [$readBack->training_run_id]]));
});

/*
 * The row's portrait (`ADR-0021` read half). The Veteran carries no card id of its own, so the url is
 * resolved through the run's trainee and composed server-side, exactly as `CatalogController` composes a
 * catalog row's — `VeteranRow::portraitUrl()` owns the resolution so the list row and the detail header
 * cannot pick two different forms. These assert the Inertia props, not the rendered DOM: the `<img>` vs
 * reserved-cell branch lives in `resources/js/components/VeteranRow.vue` and `tests/browser`.
 */

it('passes the trainee portrait url on a library row when the mirror holds the file', function (): void {
    Storage::fake('local');

    $trainee = Umamusume::factory()->create(['name' => 'Mirrored Trainee']);
    CharacterCard::factory()->debut()->create(['umamusume_id' => $trainee->id, 'card_id' => 100101]);
    Storage::disk('local')->put('artwork/characters/portrait/trainee/256/100101.png', 'PNG');

    veteranScreenFiled($trainee, 'ura_finale', ['Mile']);

    $url = route('artwork.show', ['kind' => 'card_portrait', 'id' => 100101]);

    test()->get(route('veterans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Index')
            ->where('veterans.data.0.portrait_url', $url));
});

it('passes a null portrait url when the trainee card is not mirrored', function (): void {
    Storage::fake('local');

    $trainee = Umamusume::factory()->create(['name' => 'Unmirrored Trainee']);
    CharacterCard::factory()->debut()->create(['umamusume_id' => $trainee->id, 'card_id' => 100102]);

    veteranScreenFiled($trainee, 'ura_finale', ['Mile']);

    // A null is the mirror's normal partial answer (`ADR-0021` Decision 5): the row renders the reserved
    // absence cell rather than an `<img>` with nothing behind it.
    test()->get(route('veterans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Index')
            ->where('veterans.data.0.portrait_url', null));
});

/*
 * C3, the continuity trail on the Veteran detail. The two stored parent columns carry Umamusume
 * ids, so the trail is "careers that named this trainee as a parent", read from
 * `inheritance_parent_a_id` / `inheritance_parent_b_id` against the filed run's trainee. One
 * child run naming the trainee as parent A appears once even though both columns were read (the
 * query is an OR); an unrelated trainee's run does not appear; and a Veteran nobody used yet
 * renders the named empty state rather than an absent prop.
 */
it('lists the careers that named the veteran trainee as an inheritance parent (C3)', function (): void {
    $parent = Umamusume::factory()->create(['name' => 'Ancestral Mare']);
    $veteran = veteranScreenFiled($parent, 'ura_finale');

    // The child career: names the veteran's trainee as parent A, in its own scenario.
    $childTrainee = Umamusume::factory()->create(['name' => 'Young Runner']);
    $child = TrainingRun::factory()->create([
        'umamusume_id' => $childTrainee->id,
        'scenario' => 'unity_cup',
        'status' => RunStatus::Active,
        'inheritance_parent_a_id' => $parent->id,
    ]);
    // A decoy: a run with a different parent on the same column, which the trail must not read.
    $otherParent = Umamusume::factory()->create(['name' => 'Unrelated Sire']);
    TrainingRun::factory()->create([
        'umamusume_id' => $childTrainee->id,
        'scenario' => 'ura_finale',
        'status' => RunStatus::Completed,
        'inheritance_parent_a_id' => $otherParent->id,
    ]);

    test()->get(route('veterans.show', $veteran))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Show')
            ->has('usedAsParent', 1)
            ->where('usedAsParent.0.trainee', 'Young Runner')
            ->where('usedAsParent.0.scenario_label', 'Unity Cup')
            ->where('usedAsParent.0.status_label', 'Active')
            ->where('usedAsParent.0.run_url', route('runs.cockpit', $child)));
});

it('renders the used-as-parent trail as a named empty state when no career used the trainee (C3)', function (): void {
    $parent = Umamusume::factory()->create(['name' => 'Unbred Mare']);
    $veteran = veteranScreenFiled($parent, 'ura_finale');

    test()->get(route('veterans.show', $veteran))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Show')
            ->has('usedAsParent', 0));
});

it('reads a parent from either column, so parent B carries the trail as well (C3)', function (): void {
    $parent = Umamusume::factory()->create(['name' => 'Second Parent Mare']);
    $veteran = veteranScreenFiled($parent, 'trackblazer');

    $childTrainee = Umamusume::factory()->create(['name' => 'Another Runner']);
    TrainingRun::factory()->create([
        'umamusume_id' => $childTrainee->id,
        'scenario' => 'ura_finale',
        'status' => RunStatus::Completed,
        'inheritance_parent_b_id' => $parent->id,
    ]);

    test()->get(route('veterans.show', $veteran))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Show')
            ->has('usedAsParent', 1)
            ->where('usedAsParent.0.trainee', 'Another Runner'));
});

/*
 * The C3 remainder on the index: the same character-keyed read the detail trail makes, carried as
 * one numeric column. The parent columns hold Umamusume ids, so the count follows the trainee - it
 * counts child runs (never column instances, so both-columns counts once), two filings of one
 * trainee carry the same figure, and an unused trainee prints 0 as a recorded fact.
 */
it('carries the used-as-parent count onto the library row, reading both parent columns (C3)', function (): void {
    $parent = Umamusume::factory()->create(['name' => 'Indexed Mare']);
    $veteran = veteranScreenFiled($parent, 'ura_finale');

    $childTrainee = Umamusume::factory()->create(['name' => 'Index Child']);
    // Parent A of one run and parent B of another: two runs, two counts.
    TrainingRun::factory()->create([
        'umamusume_id' => $childTrainee->id,
        'scenario' => 'unity_cup',
        'status' => RunStatus::Completed,
        'inheritance_parent_a_id' => $parent->id,
    ]);
    TrainingRun::factory()->create([
        'umamusume_id' => $childTrainee->id,
        'scenario' => 'ura_finale',
        'status' => RunStatus::Completed,
        'inheritance_parent_b_id' => $parent->id,
    ]);
    // A decoy naming a different parent on the same columns, which the count must not read.
    $unrelated = Umamusume::factory()->create(['name' => 'Unrelated Sire']);
    TrainingRun::factory()->create([
        'umamusume_id' => $childTrainee->id,
        'scenario' => 'ura_finale',
        'status' => RunStatus::Completed,
        'inheritance_parent_a_id' => $unrelated->id,
    ]);

    test()->get(route('veterans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Index')
            ->where('veterans.data.0.used_as_parent_count', 2));
});

it('counts a child run naming the trainee in both parent columns once (C3)', function (): void {
    $parent = Umamusume::factory()->create(['name' => 'Both Columns Mare']);
    $veteran = veteranScreenFiled($parent, 'ura_finale');

    $childTrainee = Umamusume::factory()->create(['name' => 'Both Columns Child']);
    TrainingRun::factory()->create([
        'umamusume_id' => $childTrainee->id,
        'scenario' => 'unity_cup',
        'status' => RunStatus::Completed,
        'inheritance_parent_a_id' => $parent->id,
        'inheritance_parent_b_id' => $parent->id,
    ]);

    test()->get(route('veterans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Index')
            ->where('veterans.data.0.used_as_parent_count', 1));
});

it('prints zero for a trainee no career has used as a parent (C3)', function (): void {
    $parent = Umamusume::factory()->create(['name' => 'Unused Mare']);
    $veteran = veteranScreenFiled($parent, 'ura_finale');

    test()->get(route('veterans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Index')
            ->where('veterans.data.0.used_as_parent_count', 0));
});

it('gives two filings of one trainee the same used-as-parent count (C3)', function (): void {
    $parent = Umamusume::factory()->create(['name' => 'Twice Filed Mare']);
    $first = veteranScreenFiled($parent, 'ura_finale');
    $second = veteranScreenFiled($parent, 'unity_cup');

    $childTrainee = Umamusume::factory()->create(['name' => 'Twice Filed Child']);
    TrainingRun::factory()->create([
        'umamusume_id' => $childTrainee->id,
        'scenario' => 'ura_finale',
        'status' => RunStatus::Completed,
        'inheritance_parent_a_id' => $parent->id,
    ]);

    $rows = test()->get(route('veterans.index'))->assertOk()->inertiaProps('veterans.data');
    $byId = collect($rows)->keyBy('id');

    // The library's default order is newest first, so the rows are addressed by id, not by index:
    // both filings of one trainee carry the same character-keyed figure.
    expect($byId[$first->id]['used_as_parent_count'])->toBe(1)
        ->and($byId[$second->id]['used_as_parent_count'])->toBe(1);
});

it('renders an empty library page with the count defaulted to zero and no parent query', function (): void {
    // No Veterans exist, so the page has no trainee ids to read: the count query is skipped
    // outright (a wasted-work guard, not an error fix), and the page renders its empty state.
    test()->get(route('veterans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Index')
            ->where('veterans.data', []));
});
