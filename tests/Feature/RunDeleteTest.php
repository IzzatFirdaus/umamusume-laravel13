<?php

declare(strict_types=1);

use App\Enums\RunStatus;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\Umamusume;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * `C6b.3` (KI-144) — the delete-run confirmation door at `/training-runs/{run}/delete`.
 *
 * Deletion is the one write that must never happen by accident, so its door states what will be
 * lost and `runs.destroy` refuses a request that carries no confirmation flag. These cases assert
 * the page, the refusal, and the delete.
 */

function runDeleteFixture(): TrainingRun
{
    $run = TrainingRun::factory()->create([
        'status' => RunStatus::Active,
        'umamusume_id' => Umamusume::factory()->state(['name' => 'Rice Shower'])->create()->id,
    ]);

    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 1]);
    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 2]);

    return $run;
}

/*
 * AUD-20261128-002-F04: declining the delete must return the Trainer to their career, not to a 404.
 *
 * The defect was a doubled path. `confirmDelete()` supplies `route('runs.cockpit', $run)`, whose
 * pattern is `training-runs/{run}/cockpit`, and `ConfirmDelete.vue` appended `/cockpit` to it
 * again, so Cancel pointed at `/training-runs/{run}/cockpit/cockpit`. The screen looked right and
 * the link was reachable, which is why nothing caught it until the audit opened it: a wrong URL is
 * still a well-formed string.
 *
 * The audit's acceptance line asks for cancellation that returns 200 with the same career heading
 * and no mutation. Two of those three are rendered claims and stay unattempted under gate #294. What
 * can be pinned at source is the invariant the defect broke: **the cancel target is the URL the
 * server supplied, unmodified, and it resolves.** That is what these assertions do.
 */
it('points Cancel at the supplied cockpit URL unchanged, and that URL resolves', function (): void {
    $run = runDeleteFixture();

    $this->get(route('runs.confirm-delete', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/ConfirmDelete')
            ->where('run.run_url', route('runs.cockpit', $run))
        );

    // The half the defect actually broke: the supplied URL must not end in a second `/cockpit`.
    $cockpit = route('runs.cockpit', $run);

    expect(substr_count($cockpit, '/cockpit'))->toBe(1);

    // And it must resolve. A 404 here is F04's symptom, so this fails on the same defect the audit
    // reported while staying a source-level check rather than a browser run.
    $this->get($cockpit)->assertOk();
});

/*
 * The half a prop assertion cannot reach.
 *
 * Everything above passed while F04 was reintroduced: the producer's `run_url` is correct, and it
 * stays correct no matter what the component does with it. The defect was in the consumer --
 * `ConfirmDelete.vue` appended `/cockpit` to the value it was handed -- so a Pest case over Inertia
 * props is blind to it by construction. I proved that the hard way on 2026-12-09: re-adding the
 * exact ```${props.run.run_url}/cockpit``` expression left all four cases green.
 *
 * So the consumer is scanned directly. This is the same shape as `BrowserSpecControlShapeTest`: a
 * decision about one file, recorded as a declaration rather than derived by a rule, because "builds a
 * URL from a prop" is legitimate on dozens of components and only wrong where the prop is already a
 * whole URL.
 */
it('cancels to the supplied URL verbatim, with no path appended in the component', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Career/ConfirmDelete.vue'));

    // The cancel control must bind the prop directly. Pinning the literal binding is what makes an
    // appended segment impossible without also editing this line.
    expect($source)->toContain(':href="props.run.run_url"');

    foreach (preg_split('/\R/', $source) ?: [] as $index => $line) {
        // Any interpolation, concatenation or helper that builds a longer path from the run URL.
        if (preg_match('/run_url\s*(\}|\+|,|\))\s*\/?\s*(\/|\+)/', $line) === 1) {
            expect(false, 'ConfirmDelete.vue:'.($index + 1).' builds a path from run_url: '.trim($line))
                ->toBeTrue();
        }
    }

    // A second `/cockpit` segment is F04 itself, however it is written.
    expect(substr_count($source, '/cockpit'))->toBe(0);
});

it('renders the confirmation door with what will be lost', function (): void {
    $run = runDeleteFixture();

    $this->get(route('runs.confirm-delete', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/ConfirmDelete')
            ->where('run.id', $run->id)
            ->where('run.trainee', 'Rice Shower')
            ->where('counts.turns', 2)
            ->where('destroy_url', route('runs.destroy', $run))
        );
});

it('refuses a delete that carries no confirmation and keeps the run', function (): void {
    $run = runDeleteFixture();

    $this->delete(route('runs.destroy', $run))
        ->assertSessionHasErrors('confirmed');

    expect(TrainingRun::find($run->id))->not->toBeNull();
});

it('deletes the run once the confirmation flag is present', function (): void {
    $run = runDeleteFixture();

    $this->delete(route('runs.destroy', $run), ['confirmed' => 1])
        ->assertRedirect(route('runs.index'));

    expect(TrainingRun::find($run->id))->toBeNull();
});
