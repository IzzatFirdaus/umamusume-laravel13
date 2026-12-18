<?php

declare(strict_types=1);

use App\Enums\RunStatus;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\Umamusume;
use App\Models\Veteran;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * SCREEN-020, Save Veteran (plan §8 D16, the write half). The props and the write are asserted here;
 * the rendered copy, the keyboard tag toggle, the 44px sweep and the axe scan live in
 * `tests/browser/career-save-veteran.spec.ts`.
 *
 * **What this screen may not say.** No factor analysis, no legacy value and no best-use recommendation.
 * `screen-spec-2.0` §24's correction row asks for all three; `ADR-0020` §3 keeps them out of the record
 * screens and no column holds them either, so each arrives as a null with the reason beside it. Case (9)
 * asserts the two recommendation strings the brief itself writes are nowhere in the payload.
 *
 * **The run must be Completed**, which `RecordVeteran` already guards. The refusal is a validation error
 * rather than that guard escaping as a 500, because the Trainer who follows a stale link is the one who
 * has to be told what is wrong.
 */

function saveVeteranRun(string $name = 'Rice Shower', RunStatus $status = RunStatus::Completed, int $turns = 0): TrainingRun
{
    $run = TrainingRun::factory()->create([
        'status' => $status,
        'umamusume_id' => Umamusume::factory()->state(['name' => $name])->create()->id,
    ]);

    for ($turn = 1; $turn <= $turns; $turn++) {
        TurnEntry::factory()->create([
            'training_run_id' => $run->id,
            'turn' => $turn,
            'speed' => 300 + $turn,
            'stamina' => 200 + $turn,
            'power' => 150 + $turn,
            'guts' => 120 + $turn,
            'wit' => 100 + $turn,
        ]);
    }

    return $run->fresh();
}

it('renders the save screen with the career it is filing', function (): void {
    $run = saveVeteranRun(turns: 2);

    $this->get(route('runs.veteran', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/SaveVeteran')
            ->where('run.id', $run->id)
            ->where('run.trainee', 'Rice Shower')
            ->where('run.status', 'Completed')
            ->where('run.recordable', true)
            ->where('blocked', null)
            // The latest logged turn, never a sum of deltas (ADR-0003). Turn 2 of the fixture.
            ->where('stats', ['Speed' => 302, 'Stamina' => 202, 'Power' => 152, 'Guts' => 122, 'Wit' => 102])
            ->has('suggested_tags', 5)
            ->where('suggested_tags.Stat', ['Speed', 'Stamina', 'Power', 'Guts', 'Wit'])
            ->where('saved', null)
            ->where('notice', fn (string $notice): bool => str_contains($notice, 'Record only'))
        );
});

it('shows the recorded sparks read-only so the Trainer reviews them before tagging', function (): void {
    $run = saveVeteranRun();
    $run->update([
        'legacy_selection' => [
            'affinity' => '◎',
            'legacies' => [
                ['rank' => 3, 'is_guest' => false, 'ancestors' => ['Grass Wonder', 'Mill Raptor'], 'sparks' => [['kind' => 'blue', 'target' => 'Speed', 'stars' => 2]]],
                ['rank' => null, 'is_guest' => true, 'ancestors' => ['Mayano Top Gun', ''], 'sparks' => []],
            ],
        ],
    ]);

    $this->get(route('runs.veteran', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('graph.parents', 2)
            ->where('graph.parents.0.sparks', fn ($sparks): bool => count($sparks) === 1
                && $sparks[0]['kind'] === 'blue'
                && $sparks[0]['target'] === 'Speed'
                && $sparks[0]['stars'] === 2)
            ->where('graph.parents.1.is_guest', true)
            ->where('graph.parents.1.rank', null)
            ->has('spark_kinds', 5));
});

it('states the three held figures as null with the ruling beside each, and carries no recommendation', function (): void {
    $run = saveVeteranRun();

    $response = $this->get(route('runs.veteran', $run));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('held.factor_analysis.value', null)
        ->where('held.legacy_value.value', null)
        ->where('held.best_use.value', null)
        ->where('held.factor_analysis.title', fn (string $title): bool => str_contains($title, 'held computation'))
        ->where('absences', fn ($absences): bool => count($absences) >= 1));

    // The two strings `screen-spec-2.0` §24 asks the screen to print must not appear anywhere in it.
    $payload = json_decode($response->getContent(), true);
    expect(json_encode($payload))->not->toContain('Excellent Medium parent')
        ->and(json_encode($payload))->not->toContain('Best used for');
});

it('prefills the form from a Veteran row that already exists for the run', function (): void {
    $run = saveVeteranRun();
    Veteran::factory()->create([
        'training_run_id' => $run->id,
        'tags' => ['Mile', 'Turf'],
        'notes' => 'Ran the spring tour twice.',
    ]);

    $this->get(route('runs.veteran', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('saved.tags', ['Mile', 'Turf'])
            ->where('saved.notes', 'Ran the spring tour twice.'));
});

it('refuses a run that is not Completed instead of offering a form that cannot save', function (): void {
    $run = saveVeteranRun(status: RunStatus::Active);

    $this->get(route('runs.veteran', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('run.recordable', false)
            ->where('blocked', fn (?string $blocked): bool => is_string($blocked) && str_contains($blocked, 'Completed')));
});

it('files the run as a Veteran with the tags and notes the Trainer entered', function (): void {
    $run = saveVeteranRun();

    $response = $this->post(route('runs.veteran.store', $run), [
        'tags' => ['Medium', 'Pace Chaser', 'Custom: quiet early pace'],
        'notes' => 'Ran the autumn route.',
    ]);

    $veteran = Veteran::query()->where('training_run_id', $run->id)->sole();

    $response->assertRedirect(route('veterans.show', $veteran));

    expect($veteran->tags)->toBe(['Medium', 'Pace Chaser', 'Custom: quiet early pace'])
        ->and($veteran->notes)->toBe('Ran the autumn route.');
});

it('trims and de-duplicates tags and drops the blanks, so one tag is not stored three ways', function (): void {
    $run = saveVeteranRun();

    $this->post(route('runs.veteran.store', $run), [
        'tags' => ['  Turf  ', 'turf', '', '   ', 'Speed'],
    ])->assertSessionHasNoErrors();

    expect(Veteran::query()->where('training_run_id', $run->id)->sole()->tags)->toBe(['Turf', 'Speed']);
});

it('rewrites the same row on a second save rather than filing the career twice', function (): void {
    $run = saveVeteranRun();

    $this->post(route('runs.veteran.store', $run), ['tags' => ['Mile']])->assertSessionHasNoErrors();
    $first = Veteran::query()->where('training_run_id', $run->id)->sole()->id;
    $this->post(route('runs.veteran.store', $run), ['tags' => ['Long'], 'notes' => 'Rewritten.'])->assertSessionHasNoErrors();

    expect(Veteran::query()->where('training_run_id', $run->id)->count())->toBe(1)
        ->and(Veteran::find($first)->tags)->toBe(['Long'])
        ->and(Veteran::find($first)->notes)->toBe('Rewritten.');
});

it('prints no stat at all for a completed run that logged no turn, rather than five zeros', function (): void {
    $run = saveVeteranRun('Agnes Tachyon');

    $this->get(route('runs.veteran', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('stats', ['Speed' => null, 'Stamina' => null, 'Power' => null, 'Guts' => null, 'Wit' => null])
            ->where('counts.skills', 0)
            ->where('counts.races', 0));
});

it('refuses a run that is not Completed at the write boundary and files nothing', function (): void {
    $run = saveVeteranRun(status: RunStatus::Retired);

    $this->post(route('runs.veteran.store', $run), ['tags' => ['Mile']])
        ->assertSessionHasErrors('run');

    expect(Veteran::query()->where('training_run_id', $run->id)->count())->toBe(0);
});

it('refuses oversized, malformed and overflowing tag and note input', function (string $field, array $data, string $error): void {
    $run = saveVeteranRun("Refusal $field");

    $this->post(route('runs.veteran.store', $run), $data)->assertSessionHasErrors($error);

    expect(Veteran::query()->where('training_run_id', $run->id)->count())->toBe(0);
})->with([
    'a tag longer than 40 characters' => ['tags', ['tags' => [str_repeat('t', 41)]], 'tags.0'],
    'more than twenty tags' => ['tags', ['tags' => array_map(fn (int $i): string => "Tag $i", range(1, 21))], 'tags'],
    'a control character inside a tag' => ['tags', ['tags' => ["Bad\x07tag"]], 'tags.0'],
    'a note longer than 2000 characters' => ['notes', ['notes' => str_repeat('n', 2001)], 'notes'],
    'a non-string tag' => ['tags', ['tags' => [['nested']]], 'tags.0'],
]);

it('accepts a tag at the exact bound of every limit, so the bounds are the tested ones', function (): void {
    $run = saveVeteranRun();

    $this->post(route('runs.veteran.store', $run), [
        'tags' => array_map(fn (int $i): string => "Tag $i", range(1, 20)),
        'notes' => str_repeat('n', 2000),
    ])->assertSessionHasNoErrors();

    $veteran = Veteran::query()->where('training_run_id', $run->id)->sole();
    expect($veteran->tags)->toHaveCount(20)->and(strlen((string) $veteran->notes))->toBe(2000);
});

/*
 * F-08's IME half on the one form that WRITES recorded data.
 *
 * Five keydown handlers in this app already guard `event.isComposing || keyCode === 229` before
 * committing a candidate. A native `<form>` submit has no handler to guard, and this form has a
 * free-text tag field plus a note textarea behind `@submit.prevent="save"` — so a Trainer typing a
 * Japanese tag and pressing Enter to accept the IME candidate would save the Veteran before finishing
 * naming it. Nothing errors; the record is simply written early.
 *
 * Asserted at source because a rendered composition event cannot be driven under gate #294, and
 * because the wiring is decidable from the code exactly. The behavioural half — that a composing
 * Enter does not submit — belongs to the browser suite.
 */
it('guards the save form against a mid-composition Enter submitting it', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Career/SaveVeteran.vue'));

    // The composable is imported and attached to a form element ref.
    expect($source)
        ->toContain("import { useImeSafeSubmit } from '../../composables/useImeSafeSubmit';")
        ->toContain('const saveForm = ref<HTMLFormElement | null>(null);')
        ->toContain('useImeSafeSubmit(saveForm)');

    // And the form carries that ref, so the listeners have something to bind to. Without this the
    // composable is inert: it attaches in onMounted only if the ref resolves. The spacing sits on
    // the fieldset inside the form (`mt-4` on the form, `space-y-4` on the fieldset): the fieldset
    // is also what disables the whole step while saving, so it is the layout block, not the form.
    expect($source)
        ->toContain('<form ref="saveForm" class="mt-4" @submit.prevent="save">')
        ->toContain('<fieldset :disabled="saving.busy" class="min-w-0 space-y-4">');

    // The composable itself must keep both signals: the composition window and the 229 key.
    $composable = (string) file_get_contents(base_path('resources/js/composables/useImeSafeSubmit.ts'));

    expect($composable)
        ->toContain("element.addEventListener('compositionstart', markOpen, true)")
        ->toContain("element.addEventListener('compositionend', markClosed, true)")
        ->toContain('event.isComposing')
        ->toContain('event.keyCode === 229')
        // The close is deferred, or Safari's compositionend-before-keydown ordering re-opens the hole.
        ->toContain('queueMicrotask(')
        // And a non-suppressed submit is never touched.
        ->toContain('if (! suppressed) {');

    /*
     * The two flags must stay separate. The first version of this composable set ONE flag from both
     * \`compositionstart\` and the 229 keydown, and cleared it only on \`compositionend\`. Safari fires
     * \`compositionend\` before that keydown, so the flag latched true with nothing left to clear it and
     * every later submit was cancelled — the form became permanently unsubmittable after one IME use.
     *
     * So: a composition-window flag, and a ONE-SHOT latch for the Enter that outlived the window. The
     * latch must be cleared on every submit, or it suppresses the next genuine press instead.
     */
    expect($composable)
        ->toContain('let open = false;')
        ->toContain('let suppressNextSubmit = false;')
        // The latch is consumed unconditionally, before the early return.
        ->toContain('suppressNextSubmit = false;');
});

/*
 * The same class, enumerated: every write form with a free-text control must attach the guard.
 *
 * IME protection is not a per-screen decision — it is a property of "this form can be submitted by
 * Enter while a composition is open". The scan that found SaveVeteran also found nine more, and the
 * difference between an ad-hoc fix and a contract is this list: a form added later with a free-text
 * field is invisible to a one-off patch, and its author has no reason to know the convention exists.
 *
 * The list is declared rather than derived because "does this form take free text" is not a fact a
 * regex settles — `type="number"` forms legitimately need nothing, and a search form wants Enter to
 * submit. These ten were each read.
 *
 * @var list<string> path => the element ref bound to the guard
 */
it('attaches the IME guard to every write form with free-text entry', function (): void {
    $guarded = [
        'resources/js/pages/Career/SaveVeteran.vue' => 'saveForm',
        'resources/js/pages/Career/Snapshot/Setup.vue' => 'setupForm',
        'resources/js/pages/Runs/Import.vue' => 'confirmForm',
        'resources/js/pages/Career/RaceDecision.vue' => 'resultFormElement',
        'resources/js/components/career/TeamRoster.vue' => 'addForm',
        'resources/js/components/career/UnityCupEditor.vue' => 'teamForm',
        'resources/js/components/career/UnityCupRoster.vue' => 'addForm',
        'resources/js/components/scenario/TrackblazerPanel.vue' => 'purchaseFormElement',
        'resources/js/pages/Legacy/Builder.vue' => 'builderForm',
        // Found on 2026-12-09 by enumerating write forms for free-text controls, not by trusting
        // this list. Both post to the server through useForm and both carry their event's own words.
        'resources/js/pages/Career/InheritanceEvent.vue' => 'eventForm',
        'resources/js/pages/Career/EventDecision.vue' => 'choiceForm',
        'resources/js/pages/Career/TrainingDetail.vue' => null,
    ];

    foreach ($guarded as $path => $ref) {
        $source = (string) file_get_contents(base_path($path));

        // TrainingDetail's submission is a keydown handler, already guarded by isComposing; it has no
        // form element to bind. Every other entry must import the composable, hold the ref, and bind it.
        if ($ref === null) {
            expect($source)->toContain('event.isComposing || event.keyCode === 229');

            continue;
        }

        expect($source)->toContain('composables/useImeSafeSubmit');
        expect($source)->toContain('useImeSafeSubmit('.$ref.');');
        expect($source)->toContain('ref="'.$ref.'"');
    }

    // Import.vue carries two writing forms; both must be bound.
    expect(substr_count((string) file_get_contents(base_path('resources/js/pages/Runs/Import.vue')), 'useImeSafeSubmit('))->toBe(2);
    expect(substr_count((string) file_get_contents(base_path('resources/js/components/career/TeamRoster.vue')), 'useImeSafeSubmit('))->toBe(2);
    expect(substr_count((string) file_get_contents(base_path('resources/js/components/career/UnityCupRoster.vue')), 'useImeSafeSubmit('))->toBe(2);
    expect(substr_count((string) file_get_contents(base_path('resources/js/pages/Career/RaceDecision.vue')), 'useImeSafeSubmit('))->toBe(2);

    // The manual race form and the two event pages were each a whole write path that the first
    // sweep missed. Pinned by count so a rewrite that drops one is caught.
    expect(substr_count((string) file_get_contents(base_path('resources/js/pages/Career/InheritanceEvent.vue')), 'useImeSafeSubmit('))->toBe(1);
    expect(substr_count((string) file_get_contents(base_path('resources/js/pages/Career/EventDecision.vue')), 'useImeSafeSubmit('))->toBe(1);
});

/*
 * The census above proves the call is present. It cannot prove the call has an element to bind.
 *
 * The first version of `useImeSafeSubmit` attached only in `onMounted`, and this list contained
 * seven entries whose form is behind a `v-if` that is false at mount — `Runs/Import`'s confirm form
 * inside `<template v-if="preview !== null">`, `TeamRoster`'s edit form behind
 * `v-if="editing !== null"`, `TeamRoster`/`UnityCupRoster`'s add forms behind `v-if="adding"` with
 * `adding` starting `false`, `SaveVeteran` behind `<template v-else>` on `props.blocked`, and
 * `TrackblazerPanel`'s purchase form inside a `v-else-if` panel arm. Every one of those passed the
 * census above while never attaching a single listener: the ref was `null` at mount, the guard
 * returned early, and the form stayed unguarded for its whole life.
 *
 * So the composable is pinned to attach REACTIVELY. This is a source assertion because the real
 * behaviour needs a Vue runtime, and the runnable proof lives in
 * `tools/ime-attach-harness.mjs` — which fails 3 cases against the `onMounted` version and passes 9
 * against this one. Both are needed: the harness proves the mechanism works, this pins that the
 * mechanism is still the one shipped.
 */
it('attaches the IME guard reactively, so a v-if form is still guarded', function (): void {
    $composable = (string) file_get_contents(base_path('resources/js/composables/useImeSafeSubmit.ts'));

    expect($composable)
        // The ref is watched rather than read once.
        ->toContain('watch(')
        // Post-flush, or the element does not yet exist when the callback runs.
        ->toContain("flush: 'post'")
        // Immediate, so a form present at mount is still bound without waiting for a change.
        ->toContain('immediate: true');

    // And the one-shot mount hook must not come back alongside it: two attach paths would bind a
    // form twice. Matched as the imported hook rather than the word, because the file documents the
    // defect it replaced by name — a bare substring match fails on its own explanation.
    expect($composable)->not->toContain('onMounted(');
    expect($composable)->not->toContain('onMounted,');
    expect($composable)->not->toContain('{ onMounted');
});
