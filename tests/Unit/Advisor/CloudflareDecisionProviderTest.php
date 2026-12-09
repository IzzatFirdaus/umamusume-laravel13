<?php

declare(strict_types=1);

namespace Tests\Unit\Advisor;

use App\Services\Advisor\AdvisorSnapshot;
use App\Services\Advisor\CandidateActions;
use App\Services\Advisor\ClefDecision;
use App\Services\Advisor\CloudflareDecisionProvider;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Cloudflare Workers AI decision adapter: verifies the 503 retry path, closed-key null
 * fallback, and rejection of un-offered ids.
 *
 * No network: every Cloudflare call is faked. The provider is the sole system under test; it is
 * never wired into AdvisorAnalysis here, so a provider failure cannot cascade into the engine.
 */
class CloudflareDecisionProviderTest extends TestCase
{
    private CloudflareDecisionProvider $provider;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'advisor_ai.cloudflare' => [
                'api_key' => 'test-token',
                'account_id' => 'test-account',
                'timeout' => 10,
                'retries' => 2,
                'models' => [
                    'decision' => '@cf/meta/llama-3.3-70b-instruct',
                ],
            ],
        ]);

        $this->provider = new CloudflareDecisionProvider;
    }

    /**
     * Helper: one turn, one candidate (Rest), evidence absent.
     */
    private function snapshot(): AdvisorSnapshot
    {
        return new AdvisorSnapshot(
            careerId: 1,
            revision: 'rev-1',
            turn: 1,
            scenario: 'unity_cup',
            scenarioLabel: 'Unity Cup',
            stats: ['Speed' => 500],
            energy: 30,
            energyState: 'exact',
            energyBand: null,
            mood: 'NORMAL',
            skillPoints: 300,
            fans: null,
            resources: [],
            unknowns: [],
            finished: false,
        );
    }

    private function candidates(): CandidateActions
    {
        return new CandidateActions([
            [
                'id' => 'rest',
                'label' => 'Rest',
                'kind' => 'recovery',
                'reason' => 'Energy 30 is below the 50 advisory line; Rest recovers +20 and +10 on failure.',
                'evidence' => [],
                'deficit' => 20,
            ],
        ], [], null);
    }

    public function test_returns_null_without_http_call_when_no_key(): void
    {
        config(['advisor_ai.cloudflare.api_key' => '']);

        Http::fake();

        $result = $this->provider->decide($this->snapshot(), $this->candidates(), []);

        $this->assertNull($result);
        Http::assertNothingSent();
    }

    public function test_returns_null_without_http_call_when_no_account_id(): void
    {
        config(['advisor_ai.cloudflare.account_id' => '']);

        Http::fake();

        $result = $this->provider->decide($this->snapshot(), $this->candidates(), []);

        $this->assertNull($result);
        Http::assertNothingSent();
    }

    public function test_returns_null_without_http_call_when_no_candidates(): void
    {
        Http::fake();

        $result = $this->provider->decide($this->snapshot(), new CandidateActions([], [], null), []);

        $this->assertNull($result);
        Http::assertNothingSent();
    }

    public function test_returns_valid_decision_when_cloudflare_answers_successfully(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response([
                'success' => true,
                'result' => [
                    'model' => '@cf/meta/llama-3.3-70b-instruct',
                    'response' => json_encode([
                        'choice' => 'rest',
                        'probabilities' => ['rest' => 0.9],
                        'confidence' => 0.62,
                    ]),
                ],
            ]),
        ]);

        $result = $this->provider->decide($this->snapshot(), $this->candidates(), []);

        $this->assertInstanceOf(ClefDecision::class, $result);
        $this->assertSame('rest', $result->choice);
        $this->assertSame('@cf/cloudflare/clef', $result->model);
        $this->assertSame([], $result->probabilities);
        $this->assertNull($result->confidence);
        $this->assertSame('rev-1', $result->revision);
        $this->assertFalse($result->abstained());
    }

    public function test_returns_null_when_choice_not_in_offered_set(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response([
                'success' => true,
                'result' => [
                    'model' => '@cf/meta/llama-3.3-70b-instruct',
                    'response' => json_encode([
                        'choice' => 'teleport',
                        'probabilities' => ['teleport' => 0.9],
                        'confidence' => 0.5,
                    ]),
                ],
            ]),
        ]);

        $result = $this->provider->decide($this->snapshot(), $this->candidates(), []);

        $this->assertNull($result);
        $recorded = Http::recorded();
        $this->assertCount(1, $recorded);
    }

    public function test_retries_on_503_then_returns_null(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response(
                ['errors' => [['message' => 'overloaded']]],
                503,
            ),
        ]);

        $result = $this->provider->decide($this->snapshot(), $this->candidates(), []);

        $this->assertNull($result);
        // retries=2 means 3 total attempts (initial + 2 retries).
        $recorded = Http::recorded();
        $this->assertCount(3, $recorded);
    }

    public function test_returns_null_on_401_without_retry(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response(
                ['errors' => [['message' => 'unauthorized']]],
                401,
            ),
        ]);

        $result = $this->provider->decide($this->snapshot(), $this->candidates(), []);

        $this->assertNull($result);
        $recorded = Http::recorded();
        $this->assertCount(1, $recorded);
    }

    public function test_returns_null_on_malformed_envelope(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response([
                'success' => false,
            ]),
        ]);

        $result = $this->provider->decide($this->snapshot(), $this->candidates(), []);

        $this->assertNull($result);
        $recorded = Http::recorded();
        $this->assertCount(1, $recorded);
    }

    public function test_returns_null_when_response_text_not_json(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response([
                'success' => true,
                'result' => [
                    'model' => '@cf/meta/llama-3.3-70b-instruct',
                    'response' => 'not json at all',
                ],
            ]),
        ]);

        $result = $this->provider->decide($this->snapshot(), $this->candidates(), []);

        $this->assertNull($result);
        $recorded = Http::recorded();
        $this->assertCount(1, $recorded);
    }
}
