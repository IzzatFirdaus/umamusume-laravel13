<?php

declare(strict_types=1);

namespace Tests\Unit\Advisor;

use App\Services\Advisor\AdvisorSnapshot;
use App\Services\Advisor\CandidateActions;
use App\Services\Advisor\CloudflareExplanationProvider;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Cloudflare Workers AI explanation adapter: verifies fallback to the deterministic template
 * on every failure class, including 503 gateway overload, and rejection of generated prose that
 * names another action.
 */
class CloudflareExplanationProviderTest extends TestCase
{
    private CloudflareExplanationProvider $provider;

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
                    'explanation' => '@cf/meta/llama-3.3-8b-instruct',
                ],
            ],
            'advisor_ai.explanation.max_tokens' => 400,
        ]);

        $this->provider = new CloudflareExplanationProvider;
    }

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

    public function test_returns_deterministic_template_without_http_call_when_no_key(): void
    {
        config(['advisor_ai.cloudflare.api_key' => '']);

        Http::fake();

        $result = $this->provider->explain(
            $this->snapshot(),
            $this->candidates(),
            'rest',
            [],
            'Energy 30 is below the 50 advisory line; Rest recovers +20 and +10 on failure.',
        );

        Http::assertNothingSent();
        $this->assertSame('deterministic', $result['source']);
        $this->assertSame(false, $result['degraded']);
        $this->assertStringContainsString('Energy 30 is below', $result['text']);
    }

    public function test_returns_deterministic_template_on_503(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response(
                ['errors' => [['message' => 'overloaded']]],
                503,
            ),
        ]);

        $result = $this->provider->explain(
            $this->snapshot(),
            $this->candidates(),
            'rest',
            [],
            'Energy 30 is below the 50 advisory line.',
        );

        $this->assertSame('deterministic', $result['source']);
        $this->assertSame(true, $result['degraded']);
    }

    public function test_returns_deterministic_template_on_server_error(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response(
                ['errors' => [['message' => 'internal']]],
                500,
            ),
        ]);

        $result = $this->provider->explain(
            $this->snapshot(),
            $this->candidates(),
            'rest',
            [],
            'Energy 30 is below the 50 advisory line.',
        );

        $this->assertSame('deterministic', $result['source']);
        $this->assertSame(true, $result['degraded']);
    }

    public function test_returns_cloudflare_text_when_successful_and_safe(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response([
                'success' => true,
                'result' => [
                    'model' => '@cf/meta/llama-3.3-8b-instruct',
                    'response' => 'Rest is advised because Energy is below the advisory line.',
                ],
            ]),
        ]);

        $result = $this->provider->explain(
            $this->snapshot(),
            $this->candidates(),
            'rest',
            [],
            'Energy 30 is below the 50 advisory line; Rest recovers +20 and +10 on failure.',
        );

        $this->assertSame('cloudflare', $result['source']);
        $this->assertSame(false, $result['degraded']);
        $this->assertSame('Rest is advised because Energy is below the advisory line.', $result['text']);
    }

    public function test_falls_back_when_generated_text_names_another_action(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response([
                'success' => true,
                'result' => [
                    'model' => '@cf/meta/llama-3.3-8b-instruct',
                    'response' => 'Train Speed instead to close the largest deficit.',
                ],
            ]),
        ]);

        $result = $this->provider->explain(
            $this->snapshot(),
            $this->candidates(),
            'rest',
            [],
            'Energy 30 is below the 50 advisory line.',
        );

        $this->assertSame('deterministic', $result['source']);
        $this->assertSame(true, $result['degraded']);
    }

    public function test_falls_back_when_generated_text_is_empty(): void
    {
        Http::fake([
            'api.cloudflare.com/client/v4/accounts/test-account/ai/run/*' => Http::response([
                'success' => true,
                'result' => [
                    'model' => '@cf/meta/llama-3.3-8b-instruct',
                    'response' => '',
                ],
            ]),
        ]);

        $result = $this->provider->explain(
            $this->snapshot(),
            $this->candidates(),
            'rest',
            [],
            'Energy 30 is below the 50 advisory line.',
        );

        $this->assertSame('deterministic', $result['source']);
        $this->assertSame(true, $result['degraded']);
    }
}
