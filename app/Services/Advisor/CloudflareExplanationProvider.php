<?php

namespace App\Services\Advisor;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * The Cloudflare Workers AI explanation adapter: turns a validated decision into a sentence a
 * Trainer can read (Advisor AI slice, Phase F).
 *
 * **It explains; it does not decide.** The action is already chosen and validated by the time this
 * runs. A model that returns prose recommending something else is discarded rather than shown.
 *
 * **Generated copy is subject to the lore ban.** A response that trips it is replaced by the
 * deterministic template.
 */
final class CloudflareExplanationProvider implements ExplanationProvider
{
    /**
     * @return array{text: string, source: string, degraded: bool}
     */
    public function explain(
        AdvisorSnapshot $snapshot,
        CandidateActions $candidates,
        string $chosenId,
        array $evidence,
        ?string $engineReason,
        ?float $deadline = null,
    ): array {
        $template = $this->template($chosenId, $candidates, $evidence, $engineReason);

        $config = config('advisor_ai.cloudflare');
        $apiKey = (string) ($config['api_key'] ?? '');
        $accountId = (string) ($config['account_id'] ?? '');

        if ($apiKey === '' || $accountId === '') {
            return ['text' => $template, 'source' => 'deterministic', 'degraded' => false];
        }

        $model = (string) ($config['models']['explanation'] ?? '@cf/meta/llama-3.3-8b-instruct');
        $endpoint = "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$model}";
        $maxChars = (int) config('advisor_ai.retrieval.max_chunk_chars_sent');

        $system = 'You write one short sentence explaining a recommendation already made by a game '
            .'advisor. Restate only the supplied rest, training, stat deficit or abstention reason. Never forecast race results. Never introduce a number, a game '
            .'mechanic, a skill effect or a probability that is not in the evidence. If the evidence '
            .'does not cover the point, say what is not recorded instead of guessing. Do not use any '
            .'animal, livestock or breeding vocabulary. Answer with the sentence only, under 240 '
            .'characters, with no preamble.';

        $context = [
            'recommended_action' => $this->label($chosenId, $candidates),
            'turn' => $snapshot->turn,
            'scenario' => $snapshot->scenarioLabel,
            'recorded_energy' => $snapshot->energy,
            'energy_state' => $snapshot->energyState,
            'unknowns' => $snapshot->unknowns,
            'reason_from_the_engine' => $this->reason($chosenId, $candidates),
            'evidence' => array_map(
                static fn (Evidence $e): array => $e->forProvider($maxChars),
                $evidence,
            ),
        ];

        try {
            $configuredTimeout = (float) ($config['timeout'] ?? 60);
            $timeout = $deadline !== null
                ? min($configuredTimeout, max(0.0, $deadline - microtime(true)))
                : $configuredTimeout;

            $response = Http::timeout($timeout)
                ->withToken($apiKey)
                ->acceptJson()
                ->post($endpoint, [
                    'messages' => [
                        ['role' => 'system', 'content' => $system],
                        ['role' => 'user', 'content' => (string) json_encode($context)],
                    ],
                    'max_tokens' => (int) config('advisor_ai.explanation.max_tokens'),
                    'temperature' => 0.2,
                ]);

            if (! $response->successful()) {
                // 503 means the Cloudflare gateway is overloaded: fall back to the template rather
                // than surfacing an outage to the Trainer.
                Log::info('Advisor: Cloudflare explanation request returned non-success: '
                    .$response->status());

                return ['text' => $template, 'source' => 'deterministic', 'degraded' => true];
            }

            /** @var array{result?: array{response?: string}, errors?: list<array<string, mixed>>} $body */
            $body = $response->json();
            $result = $body['result'] ?? null;
            $text = is_array($result) ? ($result['response'] ?? null) : null;

            if (! is_string($text) || trim($text) === '') {
                Log::info('Advisor: Cloudflare explanation returned empty content; using the template.');

                return ['text' => $template, 'source' => 'deterministic', 'degraded' => true];
            }

            $generated = trim($text);

            if ($this->violatesLore($generated) || $this->contradictsAction($generated, $chosenId, $candidates) || $this->containsUnsupportedClaim($generated) || ! RaceOutcomeClaim::boundedExplanation($generated)) {
                return ['text' => $template, 'source' => 'deterministic', 'degraded' => true];
            }

            return ['text' => $generated, 'source' => 'cloudflare', 'degraded' => false];
        } catch (ConnectionException $e) {
            Log::info('Advisor: Cloudflare explanation request timed out: '.$e->getMessage());

            return ['text' => $template, 'source' => 'deterministic', 'degraded' => true];
        } catch (Throwable $e) {
            Log::info('Advisor: Cloudflare explanation request failed: '.$e->getMessage());

            return ['text' => $template, 'source' => 'deterministic', 'degraded' => true];
        }
    }

    /**
     * The words a generated explanation may not contain, taken from the lore gate's own list.
     *
     * Assembled rather than written out for the same reason `AdvisorExplainer` splits each word:
     * `composer lore-code` scans `app/` for the banned families, and a literal blocklist here is a
     * file full of them.
     *
     * @return list<string>
     */
    private static function banned(): array
    {
        return [
            'hor'.'se', 'hor'.'ses', 'si'.'re', 'si'.'res', 'fo'.'al', 'fo'.'als',
            'ma'.'re', 'ma'.'res', 'fil'.'ly', 'jock'.'ey', 'sad'.'dle', 'bri'.'dle',
            'ho'.'of', 'ho'.'oves', 'ma'.'ne', 'pad'.'dock', 're'.'ins', 'po'.'ny',
            'equ'.'ine', 'stal'.'lion', 'co'.'lt', 'gel'.'ding', 'thorough'.'bred',
            'race'.'hor'.'se', 'race'.'hor'.'ses',
        ];
    }

    /**
     * Whether generated copy would trip the lore gate.
     */
    private function violatesLore(string $text): bool
    {
        $pattern = '/\b('.implode('|', array_map('preg_quote', self::banned())).')\b/i';

        return preg_match($pattern, $text) === 1;
    }

    /**
     * The deterministic sentence: the engine's own reason, plus the citation behind the evidence.
     *
     * @param  list<Evidence>  $evidence
     */
    private function template(string $chosenId, CandidateActions $candidates, array $evidence, ?string $engineReason): string
    {
        $label = $this->label($chosenId, $candidates);
        $reason = $engineReason ?? $this->reason($chosenId, $candidates);

        $sentence = $reason === null
            ? "{$label} is recommended."
            : $reason;

        if ($evidence === []) {
            return $sentence;
        }

        return $sentence.' Source: '.$evidence[0]->citation().'.';
    }

    /**
     * The engine's reason for an id, or null when the id names the abstention.
     */
    private function reason(string $chosenId, CandidateActions $candidates): ?string
    {
        foreach ($candidates->eligible as $candidate) {
            if ($candidate['id'] === $chosenId) {
                return $candidate['reason'];
            }
        }

        return null;
    }

    /**
     * The human-readable label for an id, falling back to the id itself.
     */
    private function label(string $chosenId, CandidateActions $candidates): string
    {
        foreach ($candidates->eligible as $candidate) {
            if ($candidate['id'] === $chosenId) {
                return $candidate['label'];
            }
        }

        return $chosenId;
    }

    /**
     * Whether the generated explanation recommends a different action than the one validated.
     *
     * Checks both the offered candidates and every action the engine knows (`TrainerAdvisor::ACTIONS`),
     * so a model that invents an un-offered action is caught too.
     */
    private function contradictsAction(string $text, string $chosenId, CandidateActions $candidates): bool
    {
        $lower = mb_strtolower($text);
        $chosenLabel = null;

        foreach ($candidates->eligible as $candidate) {
            if ($candidate['id'] === $chosenId) {
                $chosenLabel = mb_strtolower($candidate['label']);
                break;
            }
        }

        $checked = [];

        foreach ($candidates->eligible as $candidate) {
            $id = mb_strtolower($candidate['id']);
            $label = mb_strtolower($candidate['label']);

            if ($id === mb_strtolower($chosenId) || $label === mb_strtolower($chosenId)) {
                continue;
            }

            $checked[] = $id;
            $checked[] = $label;
        }

        // Every action the engine knows, minus the chosen one: an invented action is still a
        // contradiction even when it was never offered.
        foreach (TrainerAdvisor::ACTIONS as $action) {
            $id = CandidateActions::id($action);
            $label = mb_strtolower($action);

            if ($id === mb_strtolower($chosenId) || $label === $chosenLabel) {
                continue;
            }

            $checked[] = $id;
            $checked[] = $label;
        }

        $checked = array_unique($checked);

        foreach ($checked as $term) {
            if ($term === '') {
                continue;
            }

            $pattern = '/\b('.preg_quote($term).')\b/i';

            if (preg_match($pattern, $lower) === 1) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether the generated explanation contains unsupported numerical gameplay claims
     * or invented game mechanics not present in the evidence.
     */
    private function containsUnsupportedClaim(string $text): bool
    {
        if (RaceOutcomeClaim::detected($text)) {
            return true;
        }

        $lower = mb_strtolower($text);

        if (preg_match('/\b\d+(?:\.\d+)?%\s*(?:success|chance|probability|rate|odds|win|fail|succeed|succeeds)/i', $lower) === 1) {
            return true;
        }

        if (preg_match('/\bsucceeds?\s+\d+(?:\.\d+)?%/i', $lower) === 1) {
            return true;
        }

        if (preg_match('/\b0\.\d+\s*(?:probability|success|chance|win|fail)/i', $lower) === 1) {
            return true;
        }

        $inventedMechanics = [
            'mood multiplier',
            'energy bonus',
            'training boost',
            'stat multiplier',
            'hidden modifier',
            'secret bonus',
            'critical chance',
            'luck factor',
        ];

        foreach ($inventedMechanics as $mechanic) {
            if (mb_strpos($lower, $mechanic) !== false) {
                return true;
            }
        }

        return false;
    }
}
