<?php

namespace App\Services\Advisor;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * The Cloudflare Workers AI decision adapter: ranks candidates using `@cf/cloudflare/clef`
 * (Advisor AI slice, Phase E).
 *
 * **The boundary this class enforces.** Clef answers with an option id and per-option scores. It
 * never returns prose, never returns a career value. A response naming an id not in the supplied
 * set is discarded rather than repaired.
 *
 * **Every failure returns null.** A closed switch, a missing key, a 403, a 429, a 5xx, a timeout,
 * and a malformed body all produce the same outcome: no AI decision, deterministic recommendation
 * stands.
 */
final class CloudflareDecisionProvider implements DecisionProvider
{
    /**
     * What the one `choice` question asks the model, in the model's own terms.
     */
    private const INSTRUCTIONS = 'Choose the best defensible action using only the supplied facts. '
        .'Do not treat an unknown value as zero. Do not introduce a fact that is not in the supplied evidence. '
        .'Select insufficient_evidence when the recorded state does not support a reliable preference.';

    /**
     * Asks Cloudflare Workers AI to rank the candidates, or returns null.
     *
     * @param  list<Evidence>  $evidence
     */
    public function decide(
        AdvisorSnapshot $snapshot,
        CandidateActions $candidates,
        array $evidence,
        ?float $deadline = null,
    ): ?ClefDecision {
        if ($candidates->eligible === []) {
            return null;
        }

        $config = config('advisor_ai.cloudflare');
        $apiKey = $config['api_key'] ?? null;

        if (! is_string($apiKey) || $apiKey === '') {
            Log::info('Advisor: no Cloudflare API token configured; using the deterministic recommendation.');

            return null;
        }

        $accountId = $config['account_id'] ?? null;
        if (! is_string($accountId) || $accountId === '') {
            Log::info('Advisor: no Cloudflare account id configured; using the deterministic recommendation.');

            return null;
        }

        $endpoint = 'https://api.cloudflare.com/client/v4/accounts/'.$accountId.'/ai/run/'.($config['models']['decision'] ?? '@cf/cloudflare/clef');
        $payload = $this->payload($snapshot, $candidates, $evidence);
        $configuredTimeout = (float) ($config['timeout'] ?? 20);
        $attempts = max(0, (int) ($config['retries'] ?? 1)) + 1;

        for ($attempt = 1; $attempt <= $attempts; $attempt++) {
            if ($deadline !== null && microtime(true) >= $deadline) {
                return null;
            }
            $timeout = $deadline !== null
                ? min($configuredTimeout, max(0.0, $deadline - microtime(true)))
                : $configuredTimeout;

            try {
                $response = Http::timeout($timeout)
                    ->withToken($apiKey)
                    ->acceptJson()
                    ->post($endpoint, $payload);

                if ($response->successful()) {
                    return $this->parse($response->json(), $candidates, $snapshot->revision);
                }

                if (in_array($response->status(), [401, 403], true)) {
                    Log::warning('Advisor: Cloudflare refused the decision request.', [
                        'status' => $response->status(),
                        'body' => mb_substr($response->body(), 0, 300),
                    ]);

                    return null;
                }

                if ($response->status() === 429) {
                    Log::info('Advisor: Cloudflare rate-limited the decision request.', [
                        'retry_after' => $response->header('Retry-After'),
                    ]);

                    return null;
                }

                if ($response->serverError() && $attempt < $attempts) {
                    continue;
                }

                return null;
            } catch (ConnectionException $e) {
                if ($attempt < $attempts && ($deadline === null || microtime(true) < $deadline)) {
                    continue;
                }

                Log::info('Advisor: Cloudflare decision request timed out: '.$e->getMessage());

                return null;
            } catch (Throwable $e) {
                Log::warning('Advisor: Cloudflare decision request failed: '.$e->getMessage());

                return null;
            }
        }

        return null;
    }

    /**
     * The request body for Workers AI `@cf/cloudflare/clef`.
     *
     * The model page publishes the request contract, and it is not a chat prompt: `state` is
     * required (string or structured), `questions` is required with 1-64 entries whose ids are
     * returned back, and each question is typed `choice`/`score`/`nul` with `instructions` and
     * `criteria` (Research #468, developers.cloudflare.com/workers-ai/models/clef/). The previous
     * `{prompt, raw}` body could not have been read by the model at all.
     *
     * The response side is deliberately unchanged: the page lists `model`, `answers` and `usage` as
     * output parameters but publishes no REST response example, so the `/ai/run` envelope is
     * unconfirmed. `parse()` keeps its strict validation and the deterministic fallback, so an
     * envelope we cannot verify fails closed rather than being guessed at.
     *
     * @param  list<Evidence>  $evidence
     * @return array<string, mixed>
     */
    private function payload(AdvisorSnapshot $snapshot, CandidateActions $candidates, array $evidence): array
    {
        $maxChars = (int) config('advisor_ai.retrieval.max_chunk_chars_sent');

        $questions = [['id' => 'decision', 'type' => 'choice', 'instructions' => self::INSTRUCTIONS, 'criteria' => $candidates->criteria()]];

        return [
            'model' => (string) config('advisor_ai.cloudflare.models.decision'),
            'state' => [
                'career' => $snapshot->forProvider(),
                'candidates' => $candidates->forProvider(),
                'evidence' => array_map(
                    static fn (Evidence $e): array => $e->forProvider($maxChars),
                    $evidence,
                ),
            ],
            'questions' => $questions,
        ];
    }

    /**
     * Reads the Workers AI response envelope and rejects anything that does not fit it.
     *
     * Shape: `{"success": true, "result": {"response": "<choice>"}}`. A choice not in the supplied
     * set is discarded. The response text may carry reasoning before the option id; we strip
     * everything but the matched id.
     *
     * @param  array<string, mixed>  $body
     */
    private function parse(array $body, CandidateActions $candidates, string $revision): ?ClefDecision
    {
        if (($body['success'] ?? null) !== true) {
            return null;
        }

        $result = $body['result'] ?? null;

        if (! is_array($result)) {
            return null;
        }

        $response = $result['response'] ?? null;

        if (! is_string($response)) {
            return null;
        }

        // The model may echo reasoning or labels around the option id; extract the matching id.
        $choice = null;
        foreach ($candidates->selectableIds() as $id) {
            if (stripos($response, $id) !== false) {
                $choice = $id;
                break;
            }
        }

        if ($choice === null) {
            Log::info('Advisor: Cloudflare clef chose an option that was not offered.', ['response' => mb_substr($response, 0, 300)]);

            return null;
        }

        return new ClefDecision(
            choice: $choice,
            model: '@cf/cloudflare/clef',
            probabilities: [],
            confidence: null,
            revision: $revision,
        );
    }
}
