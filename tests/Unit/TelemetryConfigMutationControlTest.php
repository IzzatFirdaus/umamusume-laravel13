<?php

declare(strict_types=1);

use App\Http\Middleware\LangfuseTraceMiddleware;
use App\Http\Middleware\LatitudeTraceMiddleware;
use Illuminate\Events\Dispatcher;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

uses(TestCase::class)->in(__FILE__);

beforeEach(function (): void {
    Http::fake();
});

function assertTelemetryRouteBoundary(Router $router): void
{
    $route = $router->getRoutes()->getByName('api.v1.telemetry.status');

    if ($route === null) {
        throw new RuntimeException('route identity failure: api.v1.telemetry.status is missing');
    }

    if ($route->getName() !== 'api.v1.telemetry.status'
        || $route->uri() !== 'api/v1/telemetry/status'
        || ! in_array('GET', $route->methods(), true)) {
        throw new RuntimeException('route identity failure: telemetry status route shape is wrong');
    }

    foreach ($router->gatherRouteMiddleware(clone $route) as $middleware) {
        if (! is_string($middleware)) {
            continue;
        }

        $class = explode(':', $middleware, 2)[0];

        if ($class === LangfuseTraceMiddleware::class) {
            throw new RuntimeException('middleware failure: inherited LangfuseTraceMiddleware');
        }

        if ($class === LatitudeTraceMiddleware::class) {
            throw new RuntimeException('middleware failure: inherited LatitudeTraceMiddleware');
        }
    }
}

it('accepts correct route with no inherited tracing middleware', function (): void {
    expect(fn () => assertTelemetryRouteBoundary($this->app->make('router')))->not->toThrow(Throwable::class);
});

it('distinguishes missing route from middleware failures', function (): void {
    $router = new Router(new Dispatcher);

    expect(fn () => assertTelemetryRouteBoundary($router))
        ->toThrow(RuntimeException::class, 'route identity failure: api.v1.telemetry.status is missing');
});

it('rejects inherited Langfuse tracing on the registered status route', function (): void {
    $router = clone $this->app->make('router');
    $router->pushMiddlewareToGroup('api', LangfuseTraceMiddleware::class);

    expect(fn () => assertTelemetryRouteBoundary($router))
        ->toThrow(RuntimeException::class, 'middleware failure: inherited LangfuseTraceMiddleware');
});

it('rejects inherited Latitude tracing on the registered status route', function (): void {
    $router = clone $this->app->make('router');
    $router->pushMiddlewareToGroup('api', LatitudeTraceMiddleware::class);

    expect(fn () => assertTelemetryRouteBoundary($router))
        ->toThrow(RuntimeException::class, 'middleware failure: inherited LatitudeTraceMiddleware');
});
