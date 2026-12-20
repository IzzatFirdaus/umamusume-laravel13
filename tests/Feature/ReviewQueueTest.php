<?php

declare(strict_types=1);

use App\Actions\ResolveMatchCandidate;
use App\Enums\AliasLanguage;
use App\Enums\CandidateStatus;
use App\Enums\MatchTier;
use App\Models\MatchCandidate;
use App\Models\Umamusume;
use App\Models\UmamusumeAlias;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * D-2 / D-56 for the review queue's verdict form.
 *
 * The form validates three fields: `status`, `umamusume_id` (must exist) and
 * `alias_language` (required when the verdict is Aliased). Two failures a Trainer can reach -
 * an alias with no language, and an id not in the catalog - used to fail silently.
 *
 * After the Vue port (ADR-0020 §1) the message reaches the page as Inertia's shared `errors`
 * prop. That the prop is populated is asserted here; that it renders, and that every control
 * carries an accessible name, is asserted in tests/browser/review.spec.ts.
 */

it('reports the missing alias language on an Aliased verdict', function (): void {
    $candidate = MatchCandidate::factory()->create();

    test()->post("/review/{$candidate->id}", ['status' => CandidateStatus::Aliased->value])
        ->assertSessionHasErrors('alias_language');

    test()->withHeader('referer', url('/review'))
        ->followingRedirects()
        ->post("/review/{$candidate->id}", ['status' => CandidateStatus::Aliased->value])
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('errors.alias_language'));
});

it('stacks the unknown id and the missing language rather than showing one', function (): void {
    $candidate = MatchCandidate::factory()->create();

    test()->withHeader('referer', url('/review'))
        ->followingRedirects()
        ->post("/review/{$candidate->id}", [
            'status' => CandidateStatus::Aliased->value,
            'umamusume_id' => 999999,
        ])
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('errors.umamusume_id')
            ->has('errors.alias_language'));
});

it('reports the enum failure on a verdict that is not one of the three', function (): void {
    $candidate = MatchCandidate::factory()->create();

    test()->post("/review/{$candidate->id}", ['status' => 'Merged'])
        ->assertSessionHasErrors('status');

    test()->withHeader('referer', url('/review'))
        ->followingRedirects()
        ->post("/review/{$candidate->id}", ['status' => 'Merged'])
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('errors.status'));
});

it('accepts a complete Aliased verdict with no errors', function (): void {
    $umamusume = Umamusume::factory()->create();
    $candidate = MatchCandidate::factory()->create();

    test()->post("/review/{$candidate->id}", [
        'status' => CandidateStatus::Aliased->value,
        'umamusume_id' => $umamusume->id,
        'alias_language' => AliasLanguage::Japanese->value,
    ])->assertSessionHasNoErrors();
});

/*
 * S1.11: the three verdicts the queue offered and could not honour.
 *
 * Each of these used to answer success while writing nothing, which is worse than a refusal: the row
 * left the queue and the Trainer had no reason to look again.
 */

it('refuses a Pending verdict, because Pending is the absence of a verdict', function (): void {
    $candidate = MatchCandidate::factory()->create(['status' => CandidateStatus::Pending]);

    // `handle()` mapped Pending to `null` work and then stamped and saved the row, so this posted a
    // success flash for a request that decided nothing. Reopen is the door back to Pending.
    test()->post("/review/{$candidate->id}", ['status' => CandidateStatus::Pending->value])
        ->assertSessionHasErrors('status');

    expect($candidate->fresh()->status)->toBe(CandidateStatus::Pending);
});

it('refuses an Aliased verdict when there is no trainee to hang the alias on', function (): void {
    // No suggestion and no id posted: `alias()` returned early while `handle()` stamped the row
    // `Aliased`, so the queue's only non-Reject door for these rows reported a success that recorded
    // no alias anywhere.
    $candidate = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'suggested_umamusume_id' => null,
    ]);

    test()->withHeader('referer', url('/review'))
        ->followingRedirects()
        ->post("/review/{$candidate->id}", [
            'status' => CandidateStatus::Aliased->value,
            'alias_language' => AliasLanguage::English->value,
        ])
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('errors.umamusume_id'));

    // Still in the queue, still unaliased.
    expect($candidate->fresh()->status)->toBe(CandidateStatus::Pending)
        ->and(UmamusumeAlias::query()->count())->toBe(0);
});

/*
 * The plan's third S1.11 item is measured false, and this case records that rather than pretending.
 *
 * S1.11 read `ReviewController::reopen()` as permitting a duplicate promotion: "Reopen then Confirm
 * creates a second `umamusume` row and a second provenance row". Measured through the real action
 * (`ResolveMatchCandidate::handle()` called twice on one candidate, inside a rolled-back transaction):
 *
 *   data_sources before=133  after first Confirm=134  after Reopen + Confirm=134
 *   umamusume rows named the trainee = 1
 *
 * `PromoteMatchedRecord` upserts by normalized `match_key` and `data_sources` is keyed on
 * (entity, key, field), so a second Confirm rewrites the same rows instead of adding them. There is no
 * duplicate to prevent, and adding a refusal in `reopen()` would have blocked a harmless action.
 *
 * The case stays because the PROPERTY is the thing worth protecting: if a future promotion path ever
 * starts inserting instead of upserting, this is where it shows up.
 */
it('re-promoting after a reopen rewrites the same catalog and provenance rows', function (): void {
    $umamusume = Umamusume::factory()->create(['name' => 'Rice Shower']);
    $candidate = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'proposed_name' => 'Rice Shower',
        'payload' => ['name' => 'Rice Shower', 'url' => 'https://example.test/rice'],
        'suggested_umamusume_id' => $umamusume->id,
    ]);

    $action = app(ResolveMatchCandidate::class);
    $trainessBefore = Umamusume::query()->count();
    $provenanceBefore = DB::table('data_sources')->count();

    $action->handle($candidate, ['status' => CandidateStatus::Confirmed->value, 'umamusume_id' => $umamusume->id]);

    $trainessAfter = Umamusume::query()->count();
    $provenanceAfter = DB::table('data_sources')->count();

    // Reopen is the door back to Pending, then Confirm again on the same candidate.
    $candidate->status = CandidateStatus::Pending;
    $candidate->save();

    $action->handle($candidate->fresh(), ['status' => CandidateStatus::Confirmed->value, 'umamusume_id' => $umamusume->id]);

    // Upsert, not insert: both counts are unchanged by the second promotion.
    expect(Umamusume::query()->count())->toBe($trainessAfter)
        ->and($trainessAfter)->toBe($trainessBefore)
        ->and(DB::table('data_sources')->count())->toBe($provenanceAfter)
        ->and($provenanceAfter)->toBe($provenanceBefore + 1);
});

/*
 * I-1 (UX audit U8): reopen is a status-only reversal. `ReviewController::reopen()` returns the
 * candidate to Pending (reversal for ReviewDetail-F-01) and deliberately leaves the effects of the
 * earlier verdict in place: a promotion keeps its promoted record and provenance, an alias keeps
 * the alias. These cases pin the current contract; they change no behaviour.
 */
it('reopening a confirmed candidate reverses only the status and keeps the promoted record', function (): void {
    $candidate = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'proposed_name' => 'Reopen Confirmed Trainee',
        'payload' => ['name' => 'Reopen Confirmed Trainee', 'entity' => 'umamusume', 'url' => 'https://example.test/reopen-confirmed'],
        'suggested_umamusume_id' => null,
    ]);

    test()->post(route('review.resolve', $candidate), [
        'status' => CandidateStatus::Confirmed->value,
    ])->assertRedirect();

    expect($candidate->fresh()->status)->toBe(CandidateStatus::Confirmed);
    $promoted = Umamusume::query()->where('name', 'Reopen Confirmed Trainee')->firstOrFail();
    $provenance = DB::table('data_sources')->where('umamusume_id', $promoted->id)->get();

    test()->post(route('review.reopen', $candidate), ['expected_status' => CandidateStatus::Confirmed->value])
        ->assertRedirect(route('review.index'))
        ->assertSessionHas('status', 'Candidate returned to Pending.');

    // Status is reversed; the promotion and its provenance row are still there.
    expect($candidate->fresh()->status)->toBe(CandidateStatus::Pending)
        ->and(Umamusume::query()->whereKey($promoted->id)->exists())->toBeTrue()
        ->and(DB::table('data_sources')->where('umamusume_id', $promoted->id)->get()->toJson())
        ->toBe($provenance->toJson());
});

it('reopening an aliased candidate reverses only the status and keeps the alias', function (): void {
    $trainee = Umamusume::factory()->create(['name' => 'Reopen Alias Trainee']);
    $candidate = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'proposed_name' => 'Reopen Alias Alias',
        'payload' => ['name' => 'Reopen Alias Trainee', 'entity' => 'umamusume'],
        'suggested_umamusume_id' => $trainee->id,
    ]);

    test()->post(route('review.resolve', $candidate), [
        'status' => CandidateStatus::Aliased->value,
        'umamusume_id' => $trainee->id,
        'alias_language' => AliasLanguage::English->value,
    ])->assertRedirect();

    expect($candidate->fresh()->status)->toBe(CandidateStatus::Aliased)
        ->and(UmamusumeAlias::query()->where('umamusume_id', $trainee->id)->where('alias', 'Reopen Alias Alias')->exists())->toBeTrue();

    test()->post(route('review.reopen', $candidate), ['expected_status' => CandidateStatus::Aliased->value])
        ->assertRedirect(route('review.index'))
        ->assertSessionHas('status', 'Candidate returned to Pending.');

    expect($candidate->fresh()->status)->toBe(CandidateStatus::Pending)
        ->and(UmamusumeAlias::query()->where('umamusume_id', $trainee->id)->where('alias', 'Reopen Alias Alias')->exists())->toBeTrue();
});

it('continues at the next pending case on the page of the manual verdict', function (): void {
    $candidates = MatchCandidate::factory()->count(28)->create([
        'status' => CandidateStatus::Pending,
        'suggested_umamusume_id' => null,
        'created_by_fetch_at' => now()->subDay(),
    ]);
    $selected = $candidates[2];
    $next = $candidates[1];
    $queueUrl = route('review.index', ['page' => 2]);
    $detailUrl = route('review.detail', ['candidate' => $selected->id, 'page' => 2], absolute: false);

    test()->get($queueUrl)
        ->assertInertia(fn (Assert $page) => $page
            ->where('candidates.total', 28)
            ->has('candidates.data', 3)
            ->where('candidates.data.0.review_url', $detailUrl)
            ->where('nextReviewUrl', null));

    test()->get($detailUrl)
        ->assertInertia(fn (Assert $page) => $page->where('queueUrl', '/review?page=2'));

    test()->post(route('review.resolve', ['candidate' => $selected->id, 'page' => 2]), [
        'status' => CandidateStatus::Rejected->value,
    ])->assertRedirect($queueUrl)->assertSessionHas('status', 'Candidate resolved.');

    test()->get($queueUrl)
        ->assertInertia(fn (Assert $page) => $page
            ->where('candidates.total', 27)
            ->has('candidates.data', 2)
            ->where('resolvedCount', 1)
            ->where('resolvedToday', 1)
            ->where('nextReviewUrl', route('review.detail', ['candidate' => $next->id, 'page' => 2], absolute: false)));

    expect($next->fresh()->status)->toBe(CandidateStatus::Pending);
});

it('names the entity kind on each queue row', function (): void {
    // ADR-0037: the source key IS the entity discriminator, and config('uma.sources') declares
    // each key's kind. The Index renders a kind word from it so a race candidate cannot be
    // mistaken for a trainee whose Confirm would 500. (Amended 2026-11-22, owner-approved: the
    // assertion previously read payload.entity, which historical rows predate.)
    $candidate = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-races',
        'payload' => ['name_en' => 'February Stakes'],
    ]);

    test()->get(route('review.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('candidates.data.0.id', $candidate->id)
            ->where('candidates.data.0.entity', 'race'));
});

it('classifies historical rows by source key when the payload predates the entity field (TR-01)', function (): void {
    // The 304 live candidates are gametora-races rows whose payload carries no entity: the
    // runner began writing that field after they landed. The payload fallback classified them
    // all as trainees — the Race filter (payload.entity = race) returned zero, and the queue
    // offered the one verdict that would misfile a race. Classification now reads source_key.
    $historicalRace = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-races',
        'proposed_name' => 'February Stakes',
        'payload' => ['name_en' => 'February Stakes'],
    ]);
    $historicalTrainee = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-characters',
        'proposed_name' => 'Rice Shower',
        'payload' => ['name' => 'Rice Shower'],
    ]);

    // The Race filter now returns the actual race candidates.
    test()->get(route('review.index', ['entity' => 'race']))
        ->assertOk()
        ->assertInertia(function (Assert $page) use ($historicalRace, $historicalTrainee): void {
            $page->component('Review/Index');

            $ids = collect($page->toArray()['props']['candidates']['data'])->pluck('id');

            expect($ids)->toContain($historicalRace->id)
                ->and($ids)->not->toContain($historicalTrainee->id);
        });

    // And the trainee filter still finds the trainee, not the race.
    test()->get(route('review.index', ['entity' => 'umamusume']))
        ->assertOk()
        ->assertInertia(function (Assert $page) use ($historicalRace, $historicalTrainee): void {
            $ids = collect($page->toArray()['props']['candidates']['data'])->pluck('id');

            expect($ids)->toContain($historicalTrainee->id)
                ->and($ids)->not->toContain($historicalRace->id);
        });
});

it('withholds the trainee verdict from a historical race row on the detail page (TR-01, ND-2)', function (): void {
    // The classification fix must hold on the detail surface too: a race candidate whose payload
    // predates the entity field still cannot reach the trainee promotion path (ND-2's prohibition
    // on unauthorized Race confirmation).
    $candidate = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-races',
        'payload' => ['name_en' => 'February Stakes'],
    ]);

    test()->get(route('review.detail', $candidate))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('candidate.entity', 'race'));
});

it('keeps the all-time progress global while the filtered pending count changes (D08)', function (): void {
    // Fixture D: 2 resolved and 4 pending across two entities. Restricting to two pending must not
    // rewrite 2 of 6 into 2 of 4: resolvedCount and pendingCount stay global; only candidates.total
    // (the filtered pending list) changes.
    MatchCandidate::factory()->count(2)->create([
        'status' => CandidateStatus::Confirmed,
        'source_key' => 'gametora-characters',
        'match_tier' => MatchTier::Fuzzy,
    ]);
    MatchCandidate::factory()->count(2)->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-characters',
        'match_tier' => MatchTier::Fuzzy,
    ]);
    MatchCandidate::factory()->count(2)->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-races',
        'match_tier' => MatchTier::None,
    ]);

    test()->get(route('review.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('resolvedCount', 2)
            ->where('pendingCount', 4)
            ->where('candidates.total', 4));

    test()->get(route('review.index', ['entity' => 'race']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('resolvedCount', 2)
            ->where('pendingCount', 4)
            ->where('candidates.total', 2)
            ->where('filters.entity', 'race'));
});

it('carries the validated queue scope through detail, back, next and verdict (D12)', function (): void {
    $race = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-races',
        'match_tier' => MatchTier::None,
        'suggested_umamusume_id' => null,
        'created_by_fetch_at' => now()->subDay(),
    ]);
    $raceNext = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-races',
        'match_tier' => MatchTier::None,
        'suggested_umamusume_id' => null,
        'created_by_fetch_at' => now()->subHour(),
    ]);
    MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-characters',
        'match_tier' => MatchTier::Fuzzy,
    ]);

    $queueUrl = route('review.index', ['match_tier' => 'None', 'page' => 1]);
    $scoped = ['match_tier' => 'None'];

    test()->get(route('review.index', $scoped))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('candidates.total', 2)
            ->where('candidates.data.0.review_url', route('review.detail', ['candidate' => $raceNext->id, ...$scoped], absolute: false))
            ->where('nextReviewUrl', null));

    test()->get(route('review.detail', ['candidate' => $race->id, ...$scoped]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('queueUrl', '/review?match_tier=None')
            ->where('resolveUrl', '/review/'.$race->id.'?match_tier=None')
            ->where('reopenUrl', '/review/'.$race->id.'/reopen?match_tier=None')
            ->where('filters.match_tier', 'None'));

    test()->post(route('review.resolve', ['candidate' => $race->id, ...$scoped]), [
        'status' => CandidateStatus::Rejected->value,
    ])->assertRedirect(route('review.index', $scoped))
        ->assertSessionHas('status', 'Candidate resolved.');

    test()->get(route('review.index', $scoped))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('candidates.total', 1)
            ->where('candidates.data.0.id', $raceNext->id)
            ->where('filters.match_tier', 'None')
            ->where('nextReviewUrl', route('review.detail', ['candidate' => $raceNext->id, ...$scoped], absolute: false)));

    // A value outside the allowlist falls back to the unfiltered queue rather than echoing.
    test()->get(route('review.index', ['entity' => 'bogus', 'match_tier' => 'Exact-ish']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('filters.entity', '')
            ->where('filters.match_tier', '')
            ->where('candidates.total', 2));
});

it('returns a bulk rejection to the same filtered scope and clamps the final page (D12)', function (): void {
    $rows = MatchCandidate::factory()->count(3)->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-races',
        'match_tier' => MatchTier::None,
    ]);

    test()->post(route('review.bulk'), [
        'ids' => [$rows[0]->id],
        'status' => CandidateStatus::Rejected->value,
        'match_tier' => 'None',
        'page' => 1,
    ])->assertRedirect(route('review.index', ['match_tier' => 'None']));

    test()->get(route('review.index', ['match_tier' => 'None']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('filters.match_tier', 'None')
            ->where('candidates.total', 2));

    // A page past the end of the filtered queue lands on its final page without dropping the scope.
    test()->post(route('review.resolve', ['candidate' => $rows[1]->id, 'match_tier' => 'None', 'page' => 3]), [
        'status' => CandidateStatus::Rejected->value,
    ])->assertRedirect(route('review.index', ['match_tier' => 'None']));
});

/*
 * U8: reopening a review changes only the candidate's status. A verdict that already wrote a catalog
 * row, a provenance row or an alias leaves those rows in place, so the screen says so before the
 * press and the action stays status-only (no reversal semantics invented).
 */
it('leaves a promoted catalog row and provenance in place when a confirmed candidate is reopened (U8)', function (): void {
    $umamusume = Umamusume::factory()->create(['name' => 'Rice Shower']);
    $candidate = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'proposed_name' => 'Rice Shower',
        'payload' => ['name' => 'Rice Shower', 'url' => 'https://example.test/rice'],
        'suggested_umamusume_id' => $umamusume->id,
    ]);

    $before = [
        'umamusume' => Umamusume::query()->count(),
        'sources' => DB::table('data_sources')->count(),
    ];

    test()->post(route('review.resolve', $candidate->id), [
        'status' => CandidateStatus::Confirmed->value,
        'umamusume_id' => $umamusume->id,
    ])->assertRedirect(route('review.index'));

    expect(Umamusume::query()->count())->toBe($before['umamusume'])
        ->and(DB::table('data_sources')->count())->toBe($before['sources'] + 1);

    $promoted = [
        'umamusume' => Umamusume::query()->count(),
        'sources' => DB::table('data_sources')->count(),
    ];

    test()->post(route('review.reopen', $candidate->id), ['expected_status' => CandidateStatus::Confirmed->value])
        ->assertRedirect(route('review.index'))
        ->assertSessionHas('status', 'Candidate returned to Pending.');

    expect($candidate->fresh()->status)->toBe(CandidateStatus::Pending)
        ->and(Umamusume::query()->count())->toBe($promoted['umamusume'])
        ->and(DB::table('data_sources')->count())->toBe($promoted['sources'])
        ->and(DB::table('data_sources')->where('url', 'https://example.test/rice')->exists())->toBeTrue();
});

it('leaves an alias in place when an aliased candidate is reopened (U8)', function (): void {
    $umamusume = Umamusume::factory()->create(['name' => 'Rice Shower']);
    $candidate = MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'proposed_name' => 'Rice Bloom',
        'suggested_umamusume_id' => $umamusume->id,
        'payload' => ['name' => 'Rice Bloom'],
    ]);

    test()->post(route('review.resolve', $candidate->id), [
        'status' => CandidateStatus::Aliased->value,
        'umamusume_id' => $umamusume->id,
        'alias_language' => AliasLanguage::English->value,
    ])->assertRedirect(route('review.index'));

    expect(UmamusumeAlias::query()->where('umamusume_id', $umamusume->id)->where('alias', 'Rice Bloom')->exists())->toBeTrue();

    test()->post(route('review.reopen', $candidate->id), ['expected_status' => CandidateStatus::Aliased->value])
        ->assertRedirect(route('review.index'));

    expect($candidate->fresh()->status)->toBe(CandidateStatus::Pending)
        ->and(UmamusumeAlias::query()->where('umamusume_id', $umamusume->id)->where('alias', 'Rice Bloom')->exists())->toBeTrue()
        ->and(UmamusumeAlias::query()->where('umamusume_id', $umamusume->id)->count())->toBe(1);
});

it('states on the resolved review that reopening keeps a recorded catalog row or alias (U8)', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Review/Detail.vue'));

    expect($source)->toContain('Returning it changes only this candidate\'s')
        ->and($source)->toContain('status: a catalog row, provenance row or alias the verdict already recorded stays')
        ->and($source)->toContain('in place.');

    // The reopen action itself posts only the expected status, never a reversal flag.
    expect($source)->toContain('router.post(props.reopenUrl, { expected_status: props.candidate.status }');
});
