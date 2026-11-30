<?php

declare(strict_types=1);

use App\Services\Advisor\AdvisorIndex;
use App\Services\Advisor\CloudflareEmbeddingProvider;
use App\Services\LangfuseTraceService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

/*
 * Provider contract remediation (Research #238 findings 3 and 9, accepted as actionable in #239).
 *
 * Every call is faked: no provider is contacted, no key is read, no quota is spent.
 */

it('sends the documented Workers AI embedding request and reads data[].embedding', function (): void {
    Config::set('advisor_ai.embeddings.enabled', true);
    Config::set('advisor_ai.cloudflare.api_key', 'test-token');
    Config::set('advisor_ai.cloudflare.account_id', 'test-account');
    Config::set('advisor_ai.cloudflare.models.embedding', '@cf/google/embeddinggemma-2');

    Http::fake([
        'api.cloudflare.com/*' => Http::response([
            'success' => true,
            'result' => ['data' => [['embedding' => [0.1, 0.2, 0.3]], ['embedding' => [0.4, 0.5, 0.6]]]],
        ]),
    ]);

    $vectors = (new CloudflareEmbeddingProvider(app(LangfuseTraceService::class)))->embed(['first', 'second']);

    expect($vectors)->toBe([[0.1, 0.2, 0.3], [0.4, 0.5, 0.6]]);

    Http::assertSent(fn ($request): bool => $request->url() === 'https://api.cloudflare.com/client/v4/accounts/test-account/ai/run/@cf/google/embeddinggemma-2'
        && $request['input'] === ['first', 'second']
        && ! array_key_exists('text', $request->data()));
});

it('fails open when the embedding envelope is not the documented one', function (): void {
    Config::set('advisor_ai.embeddings.enabled', true);
    Config::set('advisor_ai.cloudflare.api_key', 'test-token');
    Config::set('advisor_ai.cloudflare.account_id', 'test-account');

    Http::fake([
        'api.cloudflare.com/*' => Http::response([
            'success' => true,
            'result' => ['vectors' => [[0.1, 0.2]]],
        ]),
    ]);

    expect((new CloudflareEmbeddingProvider(app(LangfuseTraceService::class)))->embed(['first']))->toBeNull();
});

it('refuses a dimension change for a chunk already stored under a model', function (): void {
    $directory = base_path('.scratch-uma');

    if (! is_dir($directory)) {
        mkdir($directory, 0775, true);
    }

    $path = $directory.'/advisor-index-'.bin2hex(random_bytes(6)).'.sqlite';

    try {
        // Constructed directly: the container singleton is built with the configured path at first
        // resolution, which is not this test's scratch file.
        $index = new AdvisorIndex($path);
        $index->putVector('chunk-a', 'nomic-embed-text', [0.1, 0.2, 0.3]);

        // Same width again is an update, not a conflict. Values are exact binary fractions because
        // the index packs 32-bit floats.
        $index->putVector('chunk-a', 'nomic-embed-text', [0.5, 0.25, 0.125]);

        $stored = $index->vectors('nomic-embed-text');
        expect($stored['chunk-a'])->toBe([0.5, 0.25, 0.125]);

        // A different width under the same model id would mix two vector spaces.
        expect(fn () => $index->putVector('chunk-a', 'nomic-embed-text', [0.1, 0.2]))
            ->toThrow(RuntimeException::class, 'Refusing to store a 2-dimension vector');
    } finally {
        @unlink($path);
    }
});
