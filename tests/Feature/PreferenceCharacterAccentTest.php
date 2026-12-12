<?php

declare(strict_types=1);

use App\Models\Preference;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * OD-CAS P1/P2 regression coverage: character_accent persistence + revision transport.
 *
 * Contract (accepted #939/#959/#963/#966):
 * - Omitted character_accent preserves existing selection.
 * - Explicit null removes only character_accent.
 * - Each of the ten allowed identifiers persists through the HTTP boundary.
 * - Invalid value rejected without mutation.
 * - The six ordinary owned keys keep replacement semantics; opaque keys are retained.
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
        ->putJson('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['language' => 'en'],
        ], ['Accept' => 'text/html'])->assertRedirect();

    $settings = Preference::settings();
    expect($settings['character_accent'])->toBe('special-week');
});

it('removes only character_accent when explicitly null', function (): void {
    Preference::putSettings(['character_accent' => 'rice-shower', 'language' => 'en']);

    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'dark',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => null, 'language' => 'en'],
        ], ['Accept' => 'text/html'])->assertRedirect();

    $settings = Preference::settings();
    expect($settings)->not->toHaveKey('character_accent');
    expect($settings['language'])->toBe('en');
});

it('persists a valid character_accent identifier', function (): void {
    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'gold-ship'],
        ], ['Accept' => 'text/html'])->assertRedirect();

    $settings = Preference::settings();
    expect($settings['character_accent'])->toBe('gold-ship');
});

it('rejects an invalid character_accent without mutation', function (): void {
    Preference::putSettings(['character_accent' => 'special-week']);

    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'invalid-character'],
        ], ['Accept' => 'text/html'])->assertSessionHasErrors('settings.character_accent');

    $settings = Preference::settings();
    expect($settings['character_accent'])->toBe('special-week');
});

it('replaces ordinary settings keys with legacy whole-blob semantics', function (): void {
    Preference::putSettings(['language' => 'en', 'default_scenario' => 'ura-finale']);

    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['language' => 'en'],
        ], ['Accept' => 'text/html'])->assertRedirect();

    $settings = Preference::settings();
    expect($settings)->not->toHaveKey('default_scenario');
    expect($settings['language'])->toBe('en');
});

it('persists each of the ten character identifiers', function (string $id): void {
    $this->putJson('/preferences', ['settings' => ['character_accent' => $id]], [
        'Accept' => 'text/html',
        'X-TrainerDesk-Preferences-Baseline' => 'epoch-0',
    ])->assertSessionHasNoErrors()->assertSessionHas('preferencesOutcome', 'committed');

    expect(Preference::settings()['character_accent'])->toBe($id)
        ->and(Preference::revision())->toBe('epoch-1');
})->with(Preference::CHARACTER_ACCENTS);

it('rejects character identifiers outside the allowlist without mutation', function (): void {
    Preference::putSettings(['character_accent' => 'special-week']);
    $invalidIds = [
        'invalid', 'eva01', 'nonexistent',
        'specia-week', 'gold-shipper', 'rice-showerer',
    ];
    foreach ($invalidIds as $id) {
        $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
            ->putJson('/preferences', [
                'theme' => 'light',
                'failure_estimate' => 'off',
                'settings' => ['character_accent' => $id],
            ], ['Accept' => 'text/html'])->assertSessionHasErrors('settings.character_accent');
        $settings = Preference::settings();
        // Invalid character_accent values are rejected by validation;
        // the settings blob must retain the originally permitted key.
        expect($settings['character_accent'])->toBe('special-week');
    }
});

it('sparse accent-only update preserves theme and other settings', function (): void {
    Preference::put('theme', 'dark');
    Preference::put('failure_estimate', 'on');
    Preference::putSettings(['character_accent' => 'gold-ship', 'language' => 'en', 'opaque' => ['keep' => 0]]);

    $this->putJson('/preferences', ['settings' => ['character_accent' => 'rice-shower']], [
        'Accept' => 'text/html',
        'X-TrainerDesk-Preferences-Baseline' => 'epoch-0',
    ])->assertSessionHasNoErrors()->assertSessionHas('preferencesOutcome', 'committed');

    expect(Preference::get('theme'))->toBe('dark')
        ->and(Preference::get('failure_estimate'))->toBe('on')
        ->and(Preference::settings())->toBe(['character_accent' => 'rice-shower', 'language' => 'en', 'opaque' => ['keep' => 0]]);
});

it('independent null reset removes character_accent while preserving theme', function (): void {
    Preference::put('theme', 'dark');
    Preference::putSettings(['character_accent' => 'silence-suzuka']);
    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'dark',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => null],
        ], ['Accept' => 'text/html'])->assertRedirect();
    $settings = Preference::settings();
    expect($settings)->not->toHaveKey('character_accent');
    expect(Preference::get('theme'))->toBe('dark');
});

it('refuses a stale baseline without mutation and reports unconfirmed', function (): void {
    Preference::putSettings(['character_accent' => 'special-week']);

    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'gold-ship'],
        ], ['Accept' => 'text/html'])->assertRedirect();

    // A second save with the now-stale epoch-0 baseline must not mutate.
    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'dark',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'rice-shower'],
        ], ['Accept' => 'text/html'])->assertSessionHas('preferencesOutcome', 'unconfirmed');

    $settings = Preference::settings();
    expect($settings['character_accent'])->toBe('gold-ship');
});

it('refuses a missing baseline header without mutation', function (): void {
    $this->putJson('/preferences', [
        'theme' => 'dark',
        'failure_estimate' => 'off',
        'settings' => ['character_accent' => 'gold-ship'],
    ], ['Accept' => 'text/html'])->assertSessionHas('preferencesOutcome', 'unconfirmed');

    expect(Preference::settings())->not->toHaveKey('character_accent');
});

it('treats a missing revision row as pre-cutover legacy mode (tokenless write allowed)', function (): void {
    Preference::query()->whereKey(Preference::REVISION_KEY)->delete();

    $this->putJson('/preferences', [
        'theme' => 'dark',
        'failure_estimate' => 'off',
        'settings' => ['character_accent' => 'gold-ship'],
    ], ['Accept' => 'text/html'])->assertRedirect();

    expect(Preference::settings()['character_accent'])->toBe('gold-ship');
});

it('reports committed with a full request identity on success', function (): void {
    $response = $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'special-week'],
        ], ['Accept' => 'text/html']);

    $response->assertRedirect();
    $response->assertSessionHas('preferencesOutcome', 'committed');
    $response->assertSessionHas('appearanceReadId');
});

it('renders Dreamer\'s Dawn first paint with retained accent', function (): void {
    Preference::put('theme', 'dreamers-dawn');
    Preference::put('settings', (string) json_encode(['character_accent' => 'silence-suzuka']));

    $html = test()->get('/umamusume')->assertOk()->getContent();

    // Accent is retained (requested) but suppressed (effective null) under Dreamer's Dawn
    expect($html)->not->toContain('data-character-accent')
        ->and($html)->not->toMatch('/effective.*silence-suzuka/');
});

it('restores requested accent returning to light theme', function (): void {
    Preference::put('theme', 'dreamers-dawn');
    Preference::put('settings', (string) json_encode(['character_accent' => 'haru-urara']));
    Preference::put('theme', 'light');

    expect(Preference::requestedCharacterAccent())->toBe('haru-urara')
        ->and(Preference::effectiveCharacterAccent())->toBe('haru-urara');
});

it('restores requested accent returning from Dreamer\'s Dawn to dark', function (): void {
    Preference::put('theme', 'dreamers-dawn');
    Preference::put('settings', (string) json_encode(['character_accent' => 'mayano-top-gun']));
    Preference::put('theme', 'dark');

    expect(Preference::requestedCharacterAccent())->toBe('mayano-top-gun')
        ->and(Preference::effectiveCharacterAccent())->toBe('mayano-top-gun');
});

it('legacy eva01 compatibility: accent suppressed, requested retained', function (): void {
    Preference::put('theme', 'eva01');
    Preference::put('settings', (string) json_encode(['character_accent' => 'tokai-teio']));

    expect(Preference::requestedCharacterAccent())->toBe('tokai-teio')
        ->and(Preference::effectiveCharacterAccent())->toBeNull();
});

it('eva01 theme round-trip preserves identifier', function (): void {
    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')->putJson('/preferences', ['theme' => 'eva01', 'failure_estimate' => 'off', 'settings' => []], ['Accept' => 'text/html'])
        ->assertRedirect();

    expect(Preference::get('theme'))->toBe('eva01');
    expect(Preference::resolvedTheme())->toBe('eva01');
});

it('follow-system theme changes retain requested accent', function (): void {
    Preference::put('theme', 'light');
    Preference::put('settings', (string) json_encode(['character_accent' => 'gold-ship']));

    expect(Preference::requestedCharacterAccent())->toBe('gold-ship');

    Preference::put('theme', 'dark');
    expect(Preference::requestedCharacterAccent())->toBe('gold-ship');

    Preference::put('theme', 'system');
    expect(Preference::requestedCharacterAccent())->toBe('gold-ship');
});

it('authoritative Inertia synchronization retains characterAccent prop', function (): void {
    Preference::put('theme', 'dreamers-dawn');
    Preference::put('settings', (string) json_encode(['character_accent' => 'silence-suzuka']));

    test()->get('/umamusume')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('app.characterAccent', null)
        ->where('app.requestedCharacterAccent', 'silence-suzuka')
    );
});

it('Inertia synchronization suppresses effective accent under EVA-01', function (): void {
    Preference::put('theme', 'eva01');
    Preference::put('settings', (string) json_encode(['character_accent' => 'gold-ship']));

    test()->get('/umamusume')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('app.characterAccent', null)
        ->where('app.requestedCharacterAccent', 'gold-ship')
    );
});

it('error-page appearance respects stored theme', function (): void {
    Preference::put('theme', 'dreamers-dawn');

    $html = test()->get('/invalid-url')->assertNotFound()->getContent();

    expect($html)->toContain('data-theme="dreamers-dawn"')
        ->and($html)->not->toContain('data-character-accent');
});

it('protected semantic roles preserved in theme switching', function (): void {
    $css = (string) file_get_contents(resource_path('css/app.css'));
    $css = (string) preg_replace('#/\*.*?\*/#s', '', $css);
    preg_match_all("/html[^{}]*\[data-character-accent='[^']+'\]\s*\{([^}]+)\}/", $css, $blocks);
    expect($blocks[1])->toHaveCount(20);
    $permitted = ['brand-accent', 'brand-accent-ink', 'on-primary-action', 'primary-action'];
    foreach ($blocks[1] as $block) {
        preg_match_all('/--color-([a-z-]+)\s*:/', $block, $roles);
        sort($roles[1]);
        expect($roles[1])->toBe($permitted);
    }
});

it('allows a theme save followed by an accent save without reload', function (): void {
    // Theme save advances the baseline from epoch-0 to epoch-1.
    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')
        ->putJson('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => [],
        ], ['Accept' => 'text/html'])
        ->assertSessionHas('preferencesOutcome', 'committed');

    expect(Preference::revision())->toBe('epoch-1')
        ->and(Preference::get('theme'))->toBe('light');

    // Accent save without reload uses the new baseline (epoch-1) and must commit.
    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-1')
        ->putJson('/preferences', [
            'theme' => 'light',
            'failure_estimate' => 'off',
            'settings' => ['character_accent' => 'gold-ship'],
        ], ['Accept' => 'text/html'])
        ->assertSessionHas('preferencesOutcome', 'committed');

    expect(Preference::revision())->toBe('epoch-2')
        ->and(Preference::get('theme'))->toBe('light')
        ->and(Preference::settings()['character_accent'])->toBe('gold-ship');
});
