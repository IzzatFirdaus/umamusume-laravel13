<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2).'/tools/preflight-qualification.php';

/*
 * B02-08 qualification pre-flight policy: classification thresholds and exit
 * codes only. No database is opened and no PDO call is made here; the CLI main
 * is guarded so requiring the tool file does not execute it.
 */

it('classifies a sample at or below the qualification ceiling', function (float $ms): void {
    expect(preflight_classify($ms))->toBe('qualified')
        ->and(preflight_exit_code(preflight_classify($ms)))->toBe(0);
})->with([
    'exactly 500.0' => 500.0,
    'below ceiling' => 0.1,
    'zero' => 0.0,
]);

it('classifies a sample above the qualification ceiling and below contention', function (float $ms): void {
    expect(preflight_classify($ms))->toBe('unqualified')
        ->and(preflight_exit_code(preflight_classify($ms)))->toBe(1);
})->with([
    'just above ceiling' => 500.01,
    'just below contention' => 1999.99,
    'mid range' => 1000.0,
]);

it('classifies a sample at or above the contention threshold', function (float $ms): void {
    expect(preflight_classify($ms))->toBe('contended')
        ->and(preflight_exit_code(preflight_classify($ms)))->toBe(4);
})->with([
    'exactly 2000.0' => 2000.0,
    'historical 3417' => 3417.0,
]);

it('takes the worst sample as the overall classification', function (): void {
    expect(preflight_worst_classification([0.2, 500.0, 1999.99]))->toBe('unqualified')
        ->and(preflight_worst_classification([0.2, 1999.99, 2000.0]))->toBe('contended')
        ->and(preflight_worst_classification([0.2, 500.0]))->toBe('qualified');
});

it('publishes the qualification and contention thresholds', function (): void {
    expect(PREFLIGHT_QUALIFICATION_MS)->toBe(500.0)
        ->and(PREFLIGHT_CONTENTION_MS)->toBe(2000.0);
});
