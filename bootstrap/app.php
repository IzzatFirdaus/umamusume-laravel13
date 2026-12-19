<?php

use App\Http\Controllers\ArtworkAssetController;
use App\Http\Middleware\EnforceNativePHPSecret;
use App\Http\Middleware\HandleInertiaRequests;
use App\Services\LangfuseTraceService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // Registered outside the `web` group deliberately, and that group is why this route is not in
        // `routes/web.php` with the rest of the browser routes. `web` runs `StartSession`, so every
        // artwork request saves the session and Laravel's `ageFlashData()` forgets `_flash.old` on that
        // save; a screen carrying twelve portraits therefore loses a redirect's flash whenever one of
        // those requests lands between the redirect and the next page (R3-31, where the trainee
        // selection's confirmation never rendered). A static asset endpoint has no business in a session.
        then: function (): void {
            Route::get('/artwork/{kind}/{id}', [ArtworkAssetController::class, 'show'])
                ->whereNumber('id')
                ->name('artwork.show');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // NativePHP authenticates browser-window traffic with the plain
        // `_php_native` cookie (`electron-plugin/src/server/utils.ts`) or the
        // `X-NativePHP-Secret` header; `EnforceNativePHPSecret` reads both.
        // `EncryptCookies` runs first in the `web` group and nulls any cookie
        // it cannot decrypt, so without this exemption the cookie branch of
        // both gates can never authenticate.
        $middleware->encryptCookies(except: ['_php_native']);

        // Inertia needs its middleware on the web group to serve the SPA shell and
        // handle full-page reloads / version mismatches (ADR-0020 §1).
        $middleware->web(append: [
            HandleInertiaRequests::class,
            EnforceNativePHPSecret::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule): void {
        // Independent Training plays out with the app closed (§1.1.7), so the scheduler is the only
        // actor that closes a session whose 50-minute window has passed. The unique index stops two
        // overlay rows; the overlap guard stops two command invocations fighting over the same one.
        $schedule->command('independent-training:complete')
            ->everyMinute()
            ->withoutOverlapping()
            ->sendOutputTo(storage_path('logs/independent-training-last.log'));

        // Synthetic health heartbeat runs every five minutes regardless of browser state.
        // Exports a synthetic span to Langfuse and caches the result for the telemetry status
        // endpoint. Fail-open: never throws, never blocks other schedules.
        $schedule->call(function () {
            try {
                $exported = app(LangfuseTraceService::class)->heartbeat();
                Cache::put('telemetry.heartbeat.last', $exported, 900);
            } catch (Throwable $e) {
                Cache::put('telemetry.heartbeat.last', [
                    'status' => 'error',
                    'database' => null,
                    'exported' => false,
                    'error' => $e->getMessage(),
                    'at' => (new DateTimeImmutable)->format(DateTimeInterface::ATOM),
                ], 900);
            }
        })->everyFiveMinutes()->name('trainerdesk.health.synthetic')->withoutOverlapping();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Unified API error shape (ARCHITECTURE §4): { "error": { "code", "message" } }
        $exceptions->shouldRenderJsonWhen(
            fn ($request) => $request->is('api/*') || $request->expectsJson()
        );

        $exceptions->render(function (Throwable $e, $request) {
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            if ($e instanceof ValidationException) {
                // `message()` is not a method on ValidationException, so this branch 500s
                // instead of returning the envelope it means to. The first field error is
                // what a caller can act on; the field map stays out because ARCHITECTURE §4
                // defines this envelope as {code, message}.
                return response()->json([
                    'error' => [
                        'code' => 'VALIDATION_ERROR',
                        'message' => $e->validator->errors()->first() ?: 'The given data was invalid.',
                    ],
                ], 422);
            }

            if ($e instanceof NotFoundHttpException
                || $e instanceof ModelNotFoundException) {
                return response()->json([
                    'error' => ['code' => 'NOT_FOUND', 'message' => 'Resource not found.'],
                ], 404);
            }

            if ($e instanceof HttpException) {
                return response()->json([
                    'error' => ['code' => 'HTTP_ERROR', 'message' => $e->getMessage() !== '' ? $e->getMessage() : 'Request failed.'],
                ], $e->getStatusCode());
            }

            report($e);

            return response()->json([
                'error' => ['code' => 'INTERNAL', 'message' => 'Internal error. Check application logs.'],
            ], 500);
        });
    })->create();

if (getenv('UMA_BROWSER_BOOTSTRAP') !== false) {
    (require __DIR__.'/browser-containment.php')($app);
}

return $app;
