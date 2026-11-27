<?php

namespace App\Services\Advisor;

/**
 * An explanation provider restates a validated decision as a single sentence a Trainer can read.
 *
 * It explains; it does not decide. The action is already chosen and validated by the time this
 * runs. A response that contradicts the decision or trips the lore gate is discarded — the
 * deterministic template takes over.
 */
interface ExplanationProvider
{
    /**
     * Turns a validated decision into a grounded sentence.
     *
     * Never returns null: when the provider is unavailable, untrusted or over budget the
     * deterministic template is returned instead (`source` => 'deterministic').
     *
     * @return array{text: string, source: string, degraded: bool}
     * @param  list<Evidence>  $evidence
     */
    public function explain(
        AdvisorSnapshot $snapshot,
        CandidateActions $candidates,
        string $chosenId,
        array $evidence,
        ?string $engineReason,
        ?float $deadline = null,
    ): array;
}
