<?php

declare(strict_types=1);

use App\Models\TrainingRun;
use App\Models\TurnEntry;
use App\Models\Umamusume;
use Illuminate\Support\Facades\Http;

it('returns the catalog list with the documented pagination shape', function (): void {
    Umamusume::factory()->catalogue()->count(2)->create();

    $response = test()->getJson('/api/v1/umamusume');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [['id', 'slug', 'name', 'releaseStatus']],
            'pagination' => ['page', 'pageSize', 'totalItems', 'totalPages'],
        ])
        ->assertJsonPath('pagination.totalItems', 2)
        ->assertJsonPath('pagination.page', 1);
});

it('returns the not found error shape for an unknown slug', function (): void {
    test()->getJson('/api/v1/umamusume/does-not-exist')
        ->assertNotFound()
        ->assertJsonPath('error.code', 'NOT_FOUND');
});

it('includes aliases and sources on the detail endpoint', function (): void {
    $umamusume = Umamusume::factory()->create(['slug' => 'detail-check']);
    $umamusume->aliases()->create(['alias' => 'ディテール', 'language' => 'Japanese']);
    $umamusume->dataSources()->create([
        'url' => 'https://example.test/detail',
        'source_key' => 'test',
        'fetched_at' => now(),
    ]);

    test()->getJson('/api/v1/umamusume/detail-check')
        ->assertOk()
        ->assertJsonPath('data.aliases.0.alias', 'ディテール')
        ->assertJsonPath('data.sources.0.sourceKey', 'test');
});

it('returns a run detail with turns and skills', function (): void {
    $run = TrainingRun::factory()->create();
    TurnEntry::factory()->create(['training_run_id' => $run->id, 'turn' => 5, 'speed' => 400]);

    test()->getJson("/api/v1/training-runs/{$run->id}")
        ->assertOk()
        ->assertJsonPath('data.turns.0.turn', 5)
        ->assertJsonPath('data.turns.0.speed', 400);
});

it('renders the validation envelope for a JSON request that fails a form rule, not a 500', function (): void {
    $run = TrainingRun::factory()->create(['scenario' => 'trackblazer']);

    // Only GET endpoints exist under /api, so the JSON branch of the exception handler had no
    // caller at all: a validation failure over an `expectsJson` request reached it and died on
    // a method that does not exist. This is the cheapest request that gets there.
    test()->postJson("/training-runs/{$run->id}/purchases", [])
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'VALIDATION_ERROR');
});

it('returns a validation error shape when the API receives bad JSON expectations', function (): void {
    // Unknown route under /api must render the same error envelope, not HTML.
    test()->getJson('/api/v1/nope')
        ->assertNotFound()
        ->assertJsonStructure(['error' => ['code', 'message']]);
});

it('sends no outbound telemetry from the read-only API surface', function (): void {
    // NFR-1: the read-only JSON surface must stay offline. This guard makes a future HTTP client
    // wired into the API path fail a test instead of passing a review. Http::fake() records every
    // outbound request while letting the in-process request complete normally.
    Http::fake();

    test()->getJson('/api/v1/umamusume')->assertOk();

    Http::assertNothingSent();
});
