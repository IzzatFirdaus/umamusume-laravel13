<?php

declare(strict_types=1);

use App\Models\Preference;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * OD-CAS P6 — first-paint authoritative appearance snapshot (lifecycle source proof).
 *
 * The document root must carry the effective `data-character-accent` at first paint, composed
 * server-side (AppServiceProvider + app.blade.php), so the initial render is already correct and
 * the client resolver only re-applies on navigation. These are SOURCE/RENDER assertions; rendered
 * accessibility and contrast remain P7 (browser, gate #294) and are NOT verified here.
 */
it('renders a stored character accent into the document at first paint', function (): void {
    Preference::put('settings', (string) json_encode(['character_accent' => 'special-week']));

    $html = test()->get('/umamusume')->assertOk()->getContent();

    expect($html)->toMatch('/<html[^>]*\bdata-character-accent="special-week"/');
});

it('suppresses the accent attribute under the standalone EVA-01 base', function (): void {
    Preference::put('theme', 'eva01');
    Preference::put('settings', (string) json_encode(['character_accent' => 'gold-ship']));

    $html = test()->get('/umamusume')->assertOk()->getContent();

    expect($html)
        ->toMatch('/<html[^>]*\bdata-theme="eva01"/')
        ->not->toContain('data-character-accent=');
});

it('retains the requested accent while EVA-01 suppresses the effective one', function (): void {
    Preference::put('theme', 'eva01');
    Preference::put('settings', (string) json_encode(['character_accent' => 'gold-ship']));

    // Requested = the Trainer's selection (kept); effective = null under EVA-01.
    expect(Preference::requestedCharacterAccent())->toBe('gold-ship')
        ->and(Preference::effectiveCharacterAccent())->toBeNull();
});

it('omits the attribute when the stored accent is outside the allowlist', function (): void {
    Preference::put('settings', (string) json_encode(['character_accent' => 'unknown-id']));

    $html = test()->get('/umamusume')->assertOk()->getContent();

    expect($html)->not->toContain('data-character-accent=');
});

it('shares the authoritative accent snapshot and revision with the page', function (): void {
    Preference::initializeRevision('epoch-0');
    Preference::put('settings', (string) json_encode(['character_accent' => 'rice-shower']));

    // Structured against the Inertia page payload, not a regex over the HTML: the client resolver
    // reads `page.props.app.characterAccent`, so the nesting is the contract. Matching the bare
    // `"characterAccent"` key in the document passed while the prop sat at the top level of
    // `share()` and every page read `undefined`.
    test()->get('/umamusume')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('app.characterAccent', 'rice-shower')
        ->where('app.requestedCharacterAccent', 'rice-shower')
        ->where('app.preferencesRevision', 'epoch-0'));
});

it('ships a null effective accent and the retained selection under EVA-01', function (): void {
    Preference::initializeRevision('epoch-0');
    Preference::put('theme', 'eva01');
    Preference::put('settings', (string) json_encode(['character_accent' => 'gold-ship']));

    test()->get('/umamusume')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('app.theme', 'eva01')
        ->where('app.characterAccent', null)
        ->where('app.requestedCharacterAccent', 'gold-ship'));
});

/*
 * Request-lifecycle regression coverage (OD-CAS P2/P3).
 *
 * An earlier memoisation keyed the snapshot on the process rather than the request and served a
 * stale appearance to the next request in a long-lived worker. The four cases below are the
 * lifecycle contract that keeps the query budget honest without that leak.
 */
it('reads the appearance store once per request and reuses the snapshot within it', function (): void {
    Preference::put('theme', 'dark');
    Preference::put('settings', (string) json_encode(['character_accent' => 'gold-ship']));

    DB::flushQueryLog();
    DB::enableQueryLog();
    $first = Preference::appearanceSnapshot();
    $reads = count(DB::getQueryLog());

    DB::flushQueryLog();
    $second = Preference::appearanceSnapshot();

    // Three reads (theme, settings blob, revision row), then none: the second call is the memo.
    expect($first)->toBe($second)
        ->and($reads)->toBe(3)
        ->and(count(DB::getQueryLog()))->toBe(0);
});

it('never serves one request the snapshot another request memoised', function (): void {
    Preference::put('settings', (string) json_encode(['character_accent' => 'special-week']));

    test()->get('/umamusume')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('app.characterAccent', 'special-week'));

    // Written behind the model's writers, so nothing clears the memo: only request identity can
    // keep the second request from reading the first request's answer.
    Preference::query()->whereKey('settings')->update([
        'value' => (string) json_encode(['character_accent' => 'gold-ship']),
    ]);

    test()->get('/umamusume')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('app.characterAccent', 'gold-ship'));
});

it('invalidates the memo when put() writes', function (): void {
    Preference::put('settings', (string) json_encode(['character_accent' => 'special-week']));
    expect(Preference::appearanceSnapshot()['characterAccent'])->toBe('special-week');

    Preference::put('settings', (string) json_encode(['character_accent' => 'rice-shower']));

    expect(Preference::appearanceSnapshot()['characterAccent'])->toBe('rice-shower');
});

it('invalidates the memo when the revision advances', function (): void {
    Preference::initializeRevision('epoch-0');
    expect(Preference::appearanceSnapshot()['preferencesRevision'])->toBe('epoch-0');

    expect(Preference::advanceRevision('epoch-0'))->toBeTrue();

    expect(Preference::appearanceSnapshot()['preferencesRevision'])->toBe('epoch-1');
});
