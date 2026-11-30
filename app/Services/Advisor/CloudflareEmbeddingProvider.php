<?php

namespace App\Services\Advisor;

use App\Services\LangfuseTraceService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * The Cloudflare Workers AI embedding adapter: `@cf/google/embeddinggemma-2` (Advisor AI slice,
 * Phase D).
 *
 * **It fails open, and says so.** A dead gateway, a missing model or a timeout returns null rather
 * than throwing, because semantic retrieval is an enhancement.
 *
 * **Model identity is part of the contract.** `identity()` reports `@cf/google/embeddinggemma-2`
 * and the Cloudflare provider, and the index stores it beside every vector. Vectors from this
 * provider are never mixed with Ollama vectors.
 */
final class CloudflareEmbeddingProvider implements EmbeddingProvider
{
    public function __construct(
        private readonly LangfuseTraceService $telemetry,
    ) {}

    /**
     * Embeds a batch of texts through Cloudflare Workers AI, or returns null when the provider is
     * unusable.
     *
     * @param  list<string>  $texts
     * @param  ?float  $deadline  Absolute microtime deadline (seconds); returns null immediately if passed.
     * @return list<list<float>>|null
     */
    public function embed(array $texts, ?float $deadline = null): ?array
    {
        if ($texts === [] || ! (bool) config('advisor_ai.embeddings.enabled')) {
            return null;
        }

        $config = config('advisor_ai.cloudflare');
        $apiKey = (string) ($config['api_key'] ?? '');
        $accountId = (string) ($config['account_id'] ?? '');

        if ($apiKey === '' || $accountId === '') {
            Log::info('Advisor: no Cloudflare key or account id configured for embeddings; returning null.');

            return null;
        }

        $model = (string) ($config['models']['embedding'] ?? '@cf/google/embeddinggemma-2');
        $endpoint = "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$model}";

        // Deadline check before making the HTTP call.
        if ($deadline !== null && microtime(true) >= $deadline) {
            $this->recordEmbedTrace($model, count($texts), 0, 'skipped_deadline');

            return null;
        }

        $startNs = $this->nanoTime();

        try {
            $configuredTimeout = (float) ($config['timeout'] ?? 60);
            $timeout = $deadline !== null
                ? min($configuredTimeout, max(0.0, $deadline - microtime(true)))
                : $configuredTimeout;

            $response = Http::timeout($timeout)
                ->withToken($apiKey)
                ->acceptJson()
                ->post($endpoint, [
                    'input' => $texts,
                ]);

            if (! $response->successful()) {
                $this->recordEmbedTrace($model, count($texts), 0, 'http_error');

                return null;
            }

            /** @var array{success?: bool, result?: array{data?: list<array{embedding?: list<list<float|int>>}>, vectors?: list<list<float|int>>, shape?: list<int>}, errors?: list<mixed>} $payload */
            $payload = $response->json();

            if ($payload['success'] !== true || ! isset($payload['result']['data'])) {
                $this->recordEmbedTrace($model, count($texts), 0, 'missing_embeddings');

                return null;
            }

            // Official Workers AI envelope: `result.data[].embedding`, one entry per input, in
            // order (Research #238 finding 3). The adapter sent `text` and read `result.vectors`,
            // which the current documentation does not define.
            $vectors = [];

            foreach ($payload['result']['data'] as $entry) {
                $vector = $entry['embedding'] ?? null;

                if (! is_array($vector) || $vector === []) {
                    $this->recordEmbedTrace($model, count($texts), 0, 'empty_vector');

                    return null;
                }

                /** @var list<float|int> $vector */
                $vectors[] = array_map(static fn (float|int $v): float => (float) $v, $vector);
            }

            $outcome = count($vectors) === count($texts) ? 'ok' : 'count_mismatch';

            $this->recordEmbedTrace($model, count($texts), count($vectors), $outcome);

            return count($vectors) === count($texts) ? $vectors : null;
        } catch (ConnectionException $e) {
            Log::info('Advisor Cloudflare embedding request timed out: '.$e->getMessage());

            $this->recordEmbedTrace($model, count($texts), 0, 'exception');

            return null;
        } catch (Throwable $e) {
            Log::info('Advisor Cloudflare embedding request failed: '.$e->getMessage());

            $this->recordEmbedTrace($model, count($texts), 0, 'exception');

            return null;
        }
    }

    /**
     * Record an embedding trace span to Langfuse.
     *
     * Fail-open: a telemetry failure must never affect embedding results.
     */
    private function recordEmbedTrace(string $model, int $inputCount, int $vectorCount, string $outcome): void
    {
        $this->telemetry->trace([
            'name' => 'cloudflare.embed',
            'kind' => 3, // SPAN_KIND_INTERNAL
            'startTimeUnixNano' => $this->nanoTime(),
            'endTimeUnixNano' => $this->nanoTime(),
            'attributes' => [
                ['key' => 'gen_ai.system', 'value' => ['stringValue' => 'cloudflare']],
                ['key' => 'gen_ai.request.model', 'value' => ['stringValue' => $model]],
                ['key' => 'gen_ai.operation.name', 'value' => ['stringValue' => 'embed']],
                ['key' => 'gen_ai.request.input_count', 'value' => ['intValue' => (string) $inputCount]],
                ['key' => 'gen_ai.response.vector_count', 'value' => ['intValue' => (string) $vectorCount]],
                ['key' => 'langfuse.name', 'value' => ['stringValue' => 'cloudflare.embed']],
                ['key' => 'langfuse.type', 'value' => ['stringValue' => 'span']],
                ['key' => 'embed.outcome', 'value' => ['stringValue' => $outcome]],
                ['key' => 'embed.provider', 'value' => ['stringValue' => 'cloudflare']],
            ],
        ]);
    }

    /**
     * Whether the gateway answers and holds the configured embedding model.
     */
    public function available(): bool
    {
        return $this->embed(['probe']) !== null;
    }

    /**
     * The provider and model this instance speaks as, recorded beside every vector it stores.
     *
     * @return array{model: string, provider: string}
     */
    public function identity(): array
    {
        return [
            'model' => (string) (config('advisor_ai.cloudflare.models.embedding') ?? '@cf/google/embeddinggemma-2'),
            'provider' => 'cloudflare',
        ];
    }

    /**
     * Current time as Unix-epoch OTLP nanoseconds.
     */
    private function nanoTime(): int
    {
        $now = new \DateTimeImmutable;

        return (int) $now->format('U') * 1_000_000_000 + (int) $now->format('u') * 1_000;
    }
}
