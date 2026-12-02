<?php

declare(strict_types=1);

use App\Models\Preference;

/**
 * OD-CAS P1/P2 regression coverage: character_accent persistence + revision transport.
 *
 * Contract (accepted #939/#959/#963/#966):
 * - Omitted character_accent preserves existing selection.
 * - Explicit null removes only character_accent.
 * - Valid identifier (special-week/rice-shower/gold-ship) persists.
 * - Invalid value rejected without mutation.
 * - Ordinary settings keys keep legacy whole-blob replacement.
 * - Every mutation requires the current X-TrainerDesk-Preferences-Baseline header; a stale,
 *   missing, or foreign baseline is unconfirmed and mutates nothing.
 * - A committed save reports preferencesOutcome=committed with a full request identity.
 */
beforeEach(function (): void {
    Preference::initializeRevision('epoch-0');
});

it('preserves character_accent when omitted from settings submission', function (): void {
    Preference::putSettings(['character_accent' => 'special-week', 'language' => 'en']);

    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->put('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['language' => 'en'],
        ])->assertRedirect();

    $settings = Preference::settings();
    expect($settings['character_accent'])->toBe('special-week');
});

it('removes only character_accent when explicitly null', function (): void {
    Preference::putSettings(['character_accent' => 'rice-shower', 'language' => 'en']);

    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->put('/preferences', [
            'theme' => 'dark',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => null, 'language' => 'en'],
        ])->assertRedirect();

    $settings = Preference::settings();
    expect($settings)->not->toHaveKey('character_accent');
    expect($settings['language'])->toBe('en');
});

it('persists a valid character_accent identifier', function (): void {
    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->put('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'gold-ship'],
        ])->assertRedirect();

    $settings = Preference::settings();
    expect($settings['character_accent'])->toBe('gold-ship');
});

it('rejects an invalid character_accent without mutation', function (): void {
    Preference::putSettings(['character_accent' => 'special-week']);

    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->put('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'invalid-character'],
        ])->assertSessionHasErrors('settings.character_accent');

    $settings = Preference::settings();
    expect($settings['character_accent'])->toBe('special-week');
});

it('replaces ordinary settings keys with legacy whole-blob semantics', function (): void {
    Preference::putSettings(['language' => 'en', 'default_scenario' => 'ura-finale']);

    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->put('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['language' => 'en'],
        ])->assertRedirect();

    $settings = Preference::settings();
    expect($settings)->not->toHaveKey('default_scenario');
    expect($settings['language'])->toBe('en');
});

it('refuses a stale baseline without mutation and reports unconfirmed', function (): void {
    Preference::putSettings(['character_accent' => 'special-week']);

    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->put('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'gold-ship'],
        ])->assertRedirect();

    // A second save with the now-stale epoch-0 baseline must not mutate.
    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->put('/preferences', [
            'theme' => 'dark',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'rice-shower'],
        ])->assertSessionHas('preferencesOutcome', 'unconfirmed');

    $settings = Preference::settings();
    expect($settings['character_accent'])->toBe('gold-ship');
});

it('refuses a missing baseline header without mutation', function (): void {
    $this->put('/preferences', [
        'theme' => 'dark',
        'failure_estimate' => 'off',
        'settings' => ['character_accent' => 'gold-ship'],
    ])->assertSessionHas('preferencesOutcome', 'unconfirmed');

    expect(Preference::settings())->not->toHaveKey('character_accent');
});

it('treats a missing revision row as pre-cutover legacy mode (tokenless write allowed)', function (): void {
    Preference::query()->whereKey(Preference::REVISION_KEY)->delete();

    $this->put('/preferences', [
        'theme' => 'dark',
        'failure_estimate' => 'off',
        'settings' => ['character_accent' => 'gold-ship'],
    ])->assertRedirect();

    expect(Preference::settings()['character_accent'])->toBe('gold-ship');
});

it('reports committed with a full request identity on success', function (): void {
    $response = $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->put('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'special-week'],
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('preferencesOutcome', 'committed');
    $response->assertSessionHas('appearanceReadId');
});
