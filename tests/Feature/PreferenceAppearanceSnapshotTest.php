<?php

declare(strict_types=1);

use App\Models\Preference;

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

    $html = test()->get('/umamusume')->assertOk()->getContent();

    // The Inertia page payload is embedded in the root element's data-page attribute.
    expect($html)
        ->toContain('"characterAccent":"rice-shower"')
        ->toContain('"requestedCharacterAccent":"rice-shower"')
        ->toContain('"preferencesRevision":"epoch-0"');
});