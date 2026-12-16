<?php

declare(strict_types=1);

use App\Actions\ResolveMatchCandidate;
use App\Enums\CandidateStatus;
use App\Enums\MatchTier;
use App\Models\MatchCandidate;
use App\Models\Umamusume;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * N2.8: the 304-row Pending race backlog has to be disposable through the UI. A race candidate can
 * only be rejected (`ResolveMatchCandidate` refuses promotion), so bulk is Reject-only by contract;
 * this pins that no bulk path can promote, and that a failure rolls the whole batch back.
 */
it('rejects only the named candidates and promotes nothing', function (): void {
    $trainee = Umamusume::factory()->create();
    $ids = MatchCandidate::factory()->count(3)->create([
        'status' => CandidateStatus::Pending,
        'match_tier' => MatchTier::Fuzzy,
        'suggested_umamusume_id' => $trainee->id,
        'payload' => ['name' => 'Rice Shower', 'entity' => 'umamusume'],
    ])->pluck('id')->all();
    $kept = MatchCandidate::factory()->create(['status' => CandidateStatus::Pending]);

    $before = Umamusume::query()->count();

    test()->post(route('review.bulk'), ['ids' => $ids, 'status' => CandidateStatus::Rejected->value])
        ->assertRedirect(route('review.index'));

    foreach ($ids as $id) {
        expect(MatchCandidate::findOrFail($id)->status)->toBe(CandidateStatus::Rejected);
    }
    expect($kept->fresh()->status)->toBe(CandidateStatus::Pending)
        ->and(Umamusume::query()->count())->toBe($before);
});

it('refuses a bulk verdict that is not Reject', function (): void {
    $candidate = MatchCandidate::factory()->create(['status' => CandidateStatus::Pending]);

    test()->post(route('review.bulk'), [
        'ids' => [$candidate->id],
        'status' => CandidateStatus::Confirmed->value,
    ])->assertSessionHasErrors('status');

    expect($candidate->fresh()->status)->toBe(CandidateStatus::Pending);
});

it('rejects the whole batch when any id does not exist, changing nothing', function (): void {
    $first = MatchCandidate::factory()->create(['status' => CandidateStatus::Pending]);

    test()->post(route('review.bulk'), [
        'ids' => [$first->id, 999999],
        'status' => CandidateStatus::Rejected->value,
    ])->assertSessionHasErrors('ids.*');

    expect($first->fresh()->status)->toBe(CandidateStatus::Pending);
});

it('filters the queue by entity and match tier and echoes them in pagination links', function (): void {
    MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-races',
        'match_tier' => MatchTier::Fuzzy,
        'payload' => ['entity' => 'race'],
    ]);
    MatchCandidate::factory()->create([
        'status' => CandidateStatus::Pending,
        'source_key' => 'gametora-characters',
        'match_tier' => MatchTier::None,
        'payload' => ['entity' => 'umamusume'],
    ]);

    test()->get(route('review.index', ['entity' => 'race', 'match_tier' => 'Fuzzy']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('filters.entity', 'race')
            ->where('filters.match_tier', 'Fuzzy')
            ->where('candidates.total', 1));
});

it('rejects repeated numeric identities without closing the candidate', function (bool $string): void {
    $row = MatchCandidate::factory()->create(['status' => CandidateStatus::Pending]);

    test()->post(route('review.bulk'), [
        'ids' => [$row->id, $string ? (string) $row->id : $row->id],
        'status' => CandidateStatus::Rejected->value,
    ])->assertSessionHasErrors('ids.*')->assertSessionMissing('status');

    expect($row->refresh()->status)->toBe(CandidateStatus::Pending);
})->with([false, true]);

it('rolls back eligible rows if any requested verdict was decided', function (CandidateStatus $prior): void {
    $pending = MatchCandidate::factory()->create(['status' => CandidateStatus::Pending]);
    $decided = MatchCandidate::factory()->create(['status' => $prior]);
    $snapshot = static fn () => collect(['match_candidates', 'umamusume', 'umamusume_aliases', 'data_sources'])
        ->map(fn ($table) => DB::table($table)->orderBy('id')->get()->toJson())->all();
    $before = $snapshot();

    test()->post(route('review.bulk'), [
        'ids' => [$pending->id, $decided->id],
        'status' => CandidateStatus::Rejected->value,
    ])->assertSessionHasErrors('ids')->assertSessionMissing('status');

    expect($snapshot())->toBe($before);
})->with([CandidateStatus::Confirmed, CandidateStatus::Aliased, CandidateStatus::Rejected]);

it('rejects a disappearing id after request validation and refuses stale individual actions', function (): void {
    $action = app(ResolveMatchCandidate::class);
    $first = MatchCandidate::factory()->create(['status' => CandidateStatus::Pending]);
    $second = MatchCandidate::factory()->create(['status' => CandidateStatus::Pending]);
    $ids = [$first->id, $second->id];
    $second->delete();

    expect(fn () => $action->rejectBatch($ids))->toThrow(ValidationException::class);
    expect($first->fresh()->status)->toBe(CandidateStatus::Pending);
    expect($action->rejectBatch([$first->id]))->toBe(1);
    foreach (CandidateStatus::cases() as $status) {
        expect(fn () => $action->handle($first, ['status' => $status->value]))->toThrow(ValidationException::class);
    }

    expect($first->fresh()->status)->toBe(CandidateStatus::Rejected);
    test()->post(route('review.reopen', $first), ['expected_status' => 'Rejected'])->assertSessionHasNoErrors();
    expect($first->fresh()->status)->toBe(CandidateStatus::Pending);
});

it('reports only the committed transition count and refuses replay', function (): void {
    $rows = MatchCandidate::factory()->count(2)->create(['status' => CandidateStatus::Pending]);
    $payload = ['ids' => array_reverse($rows->modelKeys()), 'status' => CandidateStatus::Rejected->value];

    test()->post(route('review.bulk'), $payload)->assertSessionHas('status', '2 candidates rejected.');
    test()->post(route('review.bulk'), $payload)->assertSessionHasErrors('ids')->assertSessionMissing('status');
    expect(MatchCandidate::query()->whereKey($payload['ids'])->where('status', CandidateStatus::Rejected->value)->count())->toBe(2);
});

it('does not reopen a different verdict from the one displayed', function (): void {
    $row = MatchCandidate::factory()->create(['status' => CandidateStatus::Confirmed]);
    foreach ([[], ['expected_status' => 'Rejected']] as $payload) {
        test()->post(route('review.reopen', $row), $payload)->assertSessionHasErrors('status');
        expect($row->refresh()->status)->toBe(CandidateStatus::Confirmed);
    }
});
