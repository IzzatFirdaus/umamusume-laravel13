<?php

namespace App\Services\Advisor;

/**
 * A decision provider ranks the candidates the deterministic engine already validated.
 *
 * It answers with an option id and per-option scores. It never returns prose, never returns a
 * career value, and is never asked what is *possible* — that question is `TrainerAdvisor`'s and it
 * has already answered before this runs.
 *
 * Every failure returns null: closed switch, missing key, 403, 429, 5xx, timeout, malformed body.
 * The caller degrades to the deterministic recommendation.
 */
interface DecisionProvider
{
    /**
     * Asks the provider to rank the candidates, or returns null.
     *
     * `$revision` travels with the request and is echoed in the result so a caller can prove the
     * answer belongs to the state it asked about. The provider is not trusted to preserve it;
     * the caller compares against the snapshot it still holds.
     *
     * @param  list<Evidence>  $evidence
     */
    public function decide(
        AdvisorSnapshot $snapshot,
        CandidateActions $candidates,
        array $evidence,
        ?float $deadline = null,
    ): ?ClefDecision;
}
