<?php

declare(strict_types=1);

use App\Enums\RunStatus;
use App\Models\RaceEntry;
use App\Models\TrainingRun;
use App\Models\Umamusume;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * C-5: four fields the request validates and the model persists, brought onto the
 * create form so a Trainer can record them while creating the run rather than
 * hand-editing the row afterwards. `docs/research-scratch/AUDIT-AND-VERIFICATION.md`, section `## UIX-AUDIT-TRAINING-RUNS.md` C-5 names them:
 * `inheritance_parent_a_id`, `inheritance_parent_b_id`, `current_objective_index`,
 * `shop_resets_in`. The shape is nullable on the request and unchanged on the schema,
 * so a run created before this change reads exactly as one created after with the
 * fields left on Not set.
 */

it('persists the four C-5 fields when the create form posts them', function (): void {
    $trainee = Umamusume::factory()->create();
    $parentA = Umamusume::factory()->create();
    $parentB = Umamusume::factory()->create();

    // Trackblazer composes `grade_objectives`, so `current_objective_index` is in
    // scope for the request's scenario closure (`StoreTrainingRunRequest:65-82`).
    test()->post('/training-runs', [
        'umamusume_id' => $trainee->id,
        'status' => 'Active',
        'scenario' => 'trackblazer',
        'inheritance_parent_a_id' => $parentA->id,
        'inheritance_parent_b_id' => $parentB->id,
        'current_objective_index' => 3,
        'shop_resets_in' => 5,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $run = TrainingRun::firstOrFail();
    expect($run->inheritance_parent_a_id)->toBe($parentA->id)
        ->and($run->inheritance_parent_b_id)->toBe($parentB->id)
        ->and($run->current_objective_index)->toBe(3)
        ->and($run->shop_resets_in)->toBe(5);
});

it('sends the ceiling the Grade Point period field states its bound from', function (): void {
    // The four C-5 fields are markup the component owns, so their captions are measured in
    // tests/browser/runs.spec.ts. What comes from the server is the one number in that block, and a
    // form that invented its own ceiling would drift from `RaceEntry` the moment the constant moved.
    test()->get('/training-runs/create')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Runs/Create')
            ->where('maxObjectiveIndex', RaceEntry::MAX_OBJECTIVE_INDEX));
});

it('leaves the four fields unset when the Trainer posts without them', function (): void {
    // The whole point of `nullable` on the request rules is that a Trainer who does not
    // know the answer is not forced to guess. This pins the surface against a change
    // that flips any of the four to `required`.
    $trainee = Umamusume::factory()->create();

    test()->post('/training-runs', [
        'umamusume_id' => $trainee->id,
        'status' => 'Active',
    ])->assertSessionHasNoErrors()->assertRedirect();

    $run = TrainingRun::firstOrFail();
    expect($run->inheritance_parent_a_id)->toBeNull()
        ->and($run->inheritance_parent_b_id)->toBeNull()
        ->and($run->current_objective_index)->toBeNull()
        ->and($run->shop_resets_in)->toBeNull();
});

it('refuses a shop countdown on a scenario that has no shop', function (): void {
    // The model guard refuses this combination with an exception (the 500 this slice fixes); the
    // boundary now refuses it as a field error first. Only Trackblazer composes a shop.
    $trainee = Umamusume::factory()->create();

    test()->post('/training-runs', [
        'umamusume_id' => $trainee->id,
        'status' => 'Active',
        'scenario' => 'ura_finale',
        'shop_resets_in' => 3,
    ])->assertSessionHasErrors('shop_resets_in');
});

it('refuses a countdown longer than the rotation the scenario allows', function (): void {
    $trainee = Umamusume::factory()->create();

    test()->post('/training-runs', [
        'umamusume_id' => $trainee->id,
        'status' => 'Active',
        'scenario' => 'trackblazer',
        'shop_resets_in' => 7,
    ])->assertSessionHasErrors('shop_resets_in');
});

it('clears the stored countdown when the scenario switches to one without a shop', function (): void {
    $run = TrainingRun::factory()->create([
        'scenario' => 'trackblazer',
        'status' => RunStatus::Active,
        'shop_resets_in' => 4,
    ]);

    test()->put(route('runs.update', $run), [
        'umamusume_id' => $run->umamusume_id,
        'status' => $run->status->value,
        'scenario' => 'ura_finale',
    ])->assertRedirect()->assertSessionHasNoErrors();

    $fresh = $run->fresh();

    expect($fresh->scenario)->toBe('ura_finale')
        ->and($fresh->shop_resets_in)->toBeNull();
});

/*
 * AUD-20261128-002-F03: the shop hint must state the limit the Trainer is actually held to.
 *
 * The shipped hint read "The scenario caps this at its own upper bound". Two things were wrong with
 * that. It gave no number, which is the audit's complaint — internal wording in place of an
 * actionable limit. And it was not true of every scenario: only Trackblazer composes a Pro Shop with
 * a published rotation, and `StoreTrainingRunRequest` refuses a countdown outright on the other
 * three rather than bounding it. A hint naming a cap that does not exist invites a number that can
 * only be rejected.
 *
 * These cases pin the payload the hint is built from, because that is where the form and the refusal
 * have to agree. The sentence itself is asserted at source: it is a Vue computed, and a Pest case over
 * Inertia props cannot see it — the same blind spot F04 documented.
 */
it('ships the real shop rotation per scenario, with 0 for a scenario that has no shop', function (): void {
    $this->get('/training-runs/create')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Runs/Create')
            ->where('shopRotationTurns.trackblazer', 6)
            // The three that compose no Pro Shop. Zero is the same sentinel the request reads.
            ->where('shopRotationTurns.ura_finale', 0)
            ->where('shopRotationTurns.unity_cup', 0)
            ->where('shopRotationTurns.our_grand_concert', 0)
        );
});

it('states the rotation in the hint, and never claims a cap that does not exist', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Runs/Create.vue'));

    // The claim that started F03 is gone, in both forms it shipped in.
    expect($source)
        ->not->toContain('at the model layer')
        ->not->toContain('at its own upper bound');

    // The hint is derived from the shipped bounds rather than being one fixed sentence.
    expect($source)
        ->toContain(':hint="shopResetHint"')
        ->toMatch('/shopResetHint\s*=\s*computed/')
        ->toContain('props.shopRotationTurns[form.scenario]')
        // And the no-shop branch says to leave it empty rather than naming a bound.
        ->toContain('no Pro Shop');
});
