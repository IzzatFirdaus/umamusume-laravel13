<?php

declare(strict_types=1);

namespace App\Services\Advisor;

/**
 * A validated Clef answer (Advisor AI slice, Phase E).
 *
 * `probabilities` and `confidence` are the provider's own preference figures, carried unchanged
 * where the provider publishes them in a form the adapter can read. A provider whose response
 * envelope is unpublished returns `[]` and `null` rather than guessing at a shape: the Cloudflare
 * Clef adapter is that case (Research #468 publishes no REST response example), so an answer it
 * validates carries no preference figures at all. **They are not game odds.** Nothing in this
 * application may render them as a chance of winning a race, of a training failure, or of a skill
 * activating — the only sourced statement about training failure is that it scales inversely with
 * Energy, and no source publishes a curve (`ADR-0001` §3).
 *
 * `model` is the identity of the contract the answer came through - the adapter's own model
 * identity - and not a value echoed from the upstream response, which the adapter does not read.
 *
 * `revision` is the snapshot fingerprint the request carried. The caller compares it against the
 * snapshot it still holds before using the answer; a provider that echoed a different revision is
 * answering about a different turn.
 */
final readonly class ClefDecision
{
    /**
     * @param  array<string, float>  $probabilities
     */
    public function __construct(
        public string $choice,
        public string $model,
        public array $probabilities,
        public ?float $confidence,
        public string $revision,
    ) {}

    /**
     * Whether the answer is an abstention rather than a ranked action.
     */
    public function abstained(): bool
    {
        return $this->choice === CandidateActions::ABSTAIN;
    }
}
