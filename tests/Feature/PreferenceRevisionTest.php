<?php

declare(strict_types=1);

use App\Models\Preference;

/**
 * OD-CAS P2 regression coverage: private __preferences_revision row + atomic compare-and-advance.
 *
 * Contract (accepted #959/#963/#966):
 * - Revision row is private metadata, excluded from export.
 * - advanceRevision(expected) advances exactly once; a stale/foreign expected value is a conflict
 *   (returns false, no mutation).
 * - Monotonic advance defeats ABA (A→B→A: B advances, delayed A matches 0 rows).
 * - initializeRevision is idempotent (a second call does not rotate/revalidate).
 */
it('advances the revision exactly once on a matching baseline', function (): void {
    Preference::initializeRevision('epoch-0');

    expect(Preference::advanceRevision('epoch-0'))->toBeTrue();
    expect(Preference::revision())->toBe('epoch-1');
});

it('refuses a stale baseline without mutation', function (): void {
    Preference::initializeRevision('epoch-0');
    Preference::advanceRevision('epoch-0'); // now epoch-1

    expect(Preference::advanceRevision('epoch-0'))->toBeFalse();
    expect(Preference::revision())->toBe('epoch-1');
});

it('defeats ABA: a delayed write with an old baseline matches zero rows', function (): void {
    Preference::initializeRevision('epoch-0');
    Preference::advanceRevision('epoch-0'); // A→B, now epoch-1
    Preference::advanceRevision('epoch-1'); // B→C, now epoch-2

    // Delayed A (baseline epoch-0) must not match.
    expect(Preference::advanceRevision('epoch-0'))->toBeFalse();
    expect(Preference::revision())->toBe('epoch-2');
});

it('initializes idempotently without rotating an existing row', function (): void {
    Preference::initializeRevision('epoch-0');
    Preference::initializeRevision('epoch-0');

    expect(Preference::revision())->toBe('epoch-0');
});

it('treats a missing revision row as an unavailable editor', function (): void {
    expect(Preference::revision())->toBeNull();
    expect(Preference::advanceRevision('anything'))->toBeFalse();
});

it('increments large decimal counters without machine integer overflow', function (): void {
    expect(Preference::successor('epoch-9007199254740993'))->toBe('epoch-9007199254740994')
        ->and(Preference::successor('epoch-9999999999999999999999999999999'))->toBe('epoch-10000000000000000000000000000000')
        ->and(Preference::successor('epoch-99999999999999999999999999999999'))->toBeNull();
});

it('keeps corrupt revision state intact when initialization is requested again', function (): void {
    Preference::put(Preference::REVISION_KEY, 'corrupt');
    Preference::initializeRevision('fresh-0');
    expect(Preference::revision())->toBe('corrupt');
});
