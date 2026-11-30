<?php

namespace App\Services\Advisor;

/**
 * An embedding provider turns texts into vectors for semantic retrieval.
 *
 * Implementations fail open: a dead daemon, a missing model or a timeout returns null rather
 * than throwing, because semantic retrieval is an enhancement and an Advisor that refuses to answer
 * because a local model is not loaded would be strictly worse than the one that shipped before this
 * feature.
 *
 * Model identity is part of the contract. `identity()` reports what the provider actually speaks as,
 * and the index stores it beside every vector. Two different models produce vectors in incomparable
 * spaces, so the index refuses to mix them.
 */
interface EmbeddingProvider
{
    /**
     * Embeds a batch of texts, or returns null when the provider is unusable.
     *
     * @param  list<string>  $texts
     * @param  ?float  $deadline  Absolute microtime deadline (seconds); returns null immediately if passed.
     * @return list<list<float>>|null
     */
    public function embed(array $texts, ?float $deadline = null): ?array;

    /**
     * Whether the provider answers and holds the configured model.
     */
    public function available(): bool;

    /**
     * The provider and model this instance speaks as, recorded beside every vector it stores.
     *
     * @return array{model: string, provider: string}
     */
    public function identity(): array;
}
