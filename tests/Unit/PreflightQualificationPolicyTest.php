<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2).'/tools/preflight-qualification.php';

/*
 * B02-08 / B02-C04 qualification pre-flight policy: deterministic source-level
 * tests only. No database is opened, no PDO call is made, no subprocess is
 * started; the CLI main is guarded so requiring the tool file does not execute
 * it. Technical timing classification is tested separately from the overall
 * qualification disposition.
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

it('takes the worst sample as the overall technical classification', function (): void {
    expect(preflight_worst_classification([0.2, 500.0, 1999.99]))->toBe('unqualified')
        ->and(preflight_worst_classification([0.2, 1999.99, 2000.0]))->toBe('contended')
        ->and(preflight_worst_classification([0.2, 500.0]))->toBe('qualified');
});

it('publishes the qualification and contention thresholds', function (): void {
    expect(PREFLIGHT_QUALIFICATION_MS)->toBe(500.0)
        ->and(PREFLIGHT_CONTENTION_MS)->toBe(2000.0);
});

it('marks an empty sample set as invalid and refuses it fail-closed', function (): void {
    expect(preflight_classify(0.1))->not->toBe('invalid')
        ->and(preflight_worst_classification([]))->toBe('invalid')
        ->and(preflight_exit_code('invalid'))->toBe(3);
});

it('rejects non-finite, negative and failed timing measurements', function (): void {
    expect(preflight_validate_timing(0.0))->toBeTrue()
        ->and(preflight_validate_timing(499.9))->toBeTrue()
        ->and(preflight_validate_timing(-0.001))->toBeFalse()
        ->and(preflight_validate_timing(INF))->toBeFalse()
        ->and(preflight_validate_timing(-INF))->toBeFalse()
        ->and(preflight_validate_timing(NAN))->toBeFalse();

    expect(preflight_classify(-0.001))->toBe('invalid')
        ->and(preflight_classify(INF))->toBe('invalid')
        ->and(preflight_classify(NAN))->toBe('invalid')
        ->and(preflight_classify('not-a-number'))->toBe('invalid')
        ->and(preflight_classify(null))->toBe('invalid')
        ->and(preflight_exit_code('invalid'))->toBe(3);

    expect(preflight_worst_classification([0.1, NAN]))->toBe('invalid')
        ->and(preflight_worst_classification([0.1, -1.0]))->toBe('invalid');
});

it('parses positive sample counts within the bounded range and refuses invalid input', function (?string $raw, int $expected): void {
    expect(preflight_parse_samples($raw))->toBe($expected);
})->with([
    'default null' => [null, 5],
    'default empty' => ['', 5],
    'one' => ['1', 1],
    'default five' => ['5', 5],
    'upper bound' => ['10000', 10000],
    'leading zeros' => ['007', 7],
]);

it('rejects invalid sample input fail-closed', function (string $raw): void {
    expect(fn () => preflight_parse_samples($raw))->toThrow(InvalidArgumentException::class);
})->with([
    'zero' => '0',
    'negative' => '-1',
    'float' => '1.5',
    'whitespace' => ' 5',
    'non-digit' => 'abc',
    'numeric overflow' => '99999999999999999999',
    'over cap' => '10001',
]);

it('checks the fetch result and treats a failed fetch as invalid', function (): void {
    expect(preflight_fetch_ok(['id' => 1]))->toBeTrue()
        ->and(preflight_fetch_ok(false))->toBeFalse()
        ->and(preflight_fetch_ok([]))->toBeFalse()
        ->and(preflight_fetch_ok(null))->toBeFalse();
});

it('verifies the training_runs(id) schema and refuses missing tables or columns', function (array $columns, bool $ok): void {
    expect(preflight_schema_ok($columns))->toBe($ok);
})->with([
    'id column present' => [['id', 'name'], true],
    'id column absent' => [['name', 'slug'], false],
    'missing table (empty pragma)' => [[], false],
]);

it('validates expected sha256 provenance', function (?string $expected, ?string $actual, bool $ok): void {
    expect(preflight_sha256_ok($expected, $actual))->toBe($ok);
})->with([
    'matching lowercase hex' => [str_repeat('a', 64), str_repeat('a', 64), true],
    'mismatch' => [str_repeat('a', 64), str_repeat('b', 64), false],
    'uppercase rejected' => [str_repeat('A', 64), str_repeat('A', 64), false],
    'short invalid format' => ['abc', 'abc', false],
    'empty' => ['', str_repeat('a', 64), false],
]);

it('rejects a failed hash calculation fail-closed', function (): void {
    expect(preflight_hash_ok(str_repeat('a', 64)))->toBeTrue()
        ->and(preflight_hash_ok(false))->toBeFalse()
        ->and(preflight_hash_ok(null))->toBeFalse()
        ->and(preflight_hash_ok('not-a-hash'))->toBeFalse();
});

it('compares fixture identity before and after the measurement', function (): void {
    $before = ['sha256' => str_repeat('a', 64), 'size' => 10, 'ino' => 1, 'dev' => 2];
    expect(preflight_identity_unchanged($before, $before))->toBeTrue()
        ->and(preflight_identity_unchanged($before, ['sha256' => str_repeat('b', 64), 'size' => 10, 'ino' => 1, 'dev' => 2]))->toBeFalse()
        ->and(preflight_identity_unchanged($before, ['sha256' => str_repeat('a', 64), 'size' => 11, 'ino' => 1, 'dev' => 2]))->toBeFalse()
        ->and(preflight_identity_unchanged($before, ['sha256' => str_repeat('a', 64), 'size' => 10, 'ino' => 9, 'dev' => 2]))->toBeFalse()
        ->and(preflight_identity_unchanged($before, ['sha256' => str_repeat('a', 64), 'size' => 10, 'ino' => 1, 'dev' => 9]))->toBeFalse()
        ->and(preflight_identity_unchanged(['sha256' => null, 'size' => 10, 'ino' => 1, 'dev' => 2], $before))->toBeFalse();
});

it('checks measurement completeness against the requested sample count', function (): void {
    expect(preflight_measurement_complete(5, 5))->toBeTrue()
        ->and(preflight_measurement_complete(5, 4))->toBeFalse()
        ->and(preflight_measurement_complete(5, 6))->toBeFalse()
        ->and(preflight_measurement_complete(0, 0))->toBeFalse();
});

it('compares same-file identity on normalised paths and refuses sibling prefixes and relative paths', function (): void {
    expect(preflight_same_file('D:/a/b/c.sqlite', 'D:\\a\\b\\c.sqlite'))->toBeTrue()
        ->and(preflight_same_file('D:/a/b/../b/c.sqlite', 'D:/a/b/c.sqlite'))->toBeTrue()
        ->and(preflight_same_file('D:/a/b-synthetic/c.sqlite', 'D:/a/b/c.sqlite'))->toBeFalse()
        ->and(preflight_same_file('relative/c.sqlite', 'D:/a/b/c.sqlite'))->toBeFalse()
        ->and(preflight_same_file('D:/a/b/c.sqlite', 'relative/c.sqlite'))->toBeFalse();
});

it('normalises forward-slash and backslash paths to the same value', function (): void {
    expect(preflight_normalize_path('D:\\a\\b\\c.sqlite'))->toBe('D:/a/b/c.sqlite')
        ->and(preflight_normalize_path('D:/a/./b/../b/c.sqlite'))->toBe('D:/a/b/c.sqlite')
        ->and(preflight_normalize_path('/tmp/x/../y.sqlite'))->toBe('/tmp/y.sqlite');
});

it('derives overall disposition only when timing is qualified and every prerequisite holds', function (string $timing, bool $witness, bool $comparability, bool $identity, bool $complete, string $expected, int $exit): void {
    $disposition = preflight_disposition($timing, $witness, $comparability, $identity, $complete);

    expect($disposition)->toBe($expected)
        ->and(preflight_disposition_exit_code($disposition))->toBe($exit);
})->with([
    'all prerequisites met' => ['qualified', true, true, true, true, 'qualified', 0],
    'missing witness' => ['qualified', false, true, true, true, 'blocked_no_witness', 1],
    'comparability unsupported' => ['qualified', true, false, true, true, 'blocked_comparability_unsupported', 1],
    'identity changed' => ['qualified', true, true, false, true, 'blocked_identity_changed', 1],
    'measurement incomplete' => ['qualified', true, true, true, false, 'blocked_measurement_incomplete', 1],
    'unqualified timing blocked by missing witness' => ['unqualified', false, true, true, true, 'blocked_no_witness', 1],
    'contended timing' => ['contended', true, true, true, true, 'contended', 4],
    'contended timing without witness' => ['contended', false, true, true, true, 'blocked_no_witness', 1],
    'invalid timing' => ['invalid', true, true, true, true, 'invalid', 3],
]);

it('refuses qualification when no witness and comparability is at its default unsupported', function (): void {
    expect(preflight_disposition('qualified', false, false, true, true))->toBe('blocked_comparability_unsupported')
        ->and(preflight_disposition('qualified', false, true, true, true))->toBe('blocked_no_witness');
});

it('refuses an unresolvable repository root and invalid fixture validation inputs', function (): void {
    expect(preflight_validate_fixture(dirname(__DIR__, 2).'/missing-root-'.bin2hex(random_bytes(4)), 'D:/scope/x.sqlite'))
        ->toHaveKey('error');
    expect(preflight_validate_fixture(dirname(__DIR__, 2), 'relative/fixture.sqlite'))
        ->toBe(['error' => 'fixture must be an absolute path']);
    expect(preflight_validate_fixture(dirname(__DIR__, 2), dirname(__DIR__, 2).'/composer.json'))
        ->toBe(['error' => 'fixture resolves outside the synthetic fixture scope']);
    expect(preflight_validate_fixture(dirname(__DIR__, 2), dirname(__DIR__, 2).'/database/database.sqlite'))
        ->toHaveKey('error');
});
