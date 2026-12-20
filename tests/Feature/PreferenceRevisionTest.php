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

it('refuses a stale HTTP baseline with the visible message and leaves stored preferences untouched', function (): void {
    // P-1: the save route's stale-baseline refusal as the form observes it: redirect back, a
    // `preferences` validation error, the unconfirmed outcome and the error flash copy, with every
    // stored preference row (revision included) byte-for-byte unchanged.
    Preference::initializeRevision('epoch-0');
    Preference::put('theme', 'dark');
    Preference::put('failure_estimate', 'off');
    Preference::putSettings(['character_accent' => 'gold-ship', 'language' => 'en']);
    Preference::advanceRevision('epoch-0'); // now epoch-1

    $before = Preference::query()->orderBy('key')->pluck('value', 'key')->all();

    $response = $this->from('/preferences')
        ->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'on',
            'settings' => ['character_accent' => 'rice-shower'],
        ], ['Accept' => 'text/html']);

    $response->assertRedirect('/preferences')
        ->assertSessionHasErrors('preferences')
        ->assertSessionHas('preferencesOutcome', 'unconfirmed');

    // The controller flashes `preferencesSavedRevision => null`; `assertSessionHas(key, null)` only
    // checks presence, so the value is read directly.
    expect(session('preferencesSavedRevision'))->toBeNull()
        ->and(session('error'))->toBe('These preferences have changed or are unavailable. Reload the page before saving again.')
        ->and(Preference::query()->orderBy('key')->pluck('value', 'key')->all())->toBe($before)
        ->and(Preference::revision())->toBe('epoch-1');
});
