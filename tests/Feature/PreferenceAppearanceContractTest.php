<?php

declare(strict_types=1);

use App\Models\Preference;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;

/** @param array<string, mixed> $payload */
function submitAppearanceContract(array $payload, ?string $baseline = 'epoch-0'): TestResponse
{
    $headers = ['Accept' => 'text/html'];
    if ($baseline !== null) {
        $headers['X-TrainerDesk-Preferences-Baseline'] = $baseline;
    }

    return test()->putJson(route('preferences.update'), $payload, $headers);
}

/** @return array<string, string> */
function appearanceStoredRows(): array
{
    return Preference::query()->orderBy('key')->pluck('value', 'key')->all();
}

beforeEach(function (): void {
    Preference::initializeRevision('epoch-0');
    Preference::put('theme', 'dark');
    Preference::put('failure_estimate', 'on');
    Preference::putSettings([
        'character_accent' => 'gold-ship',
        'language' => 'en',
        'dashboard_layout' => 'compact',
        'opaque' => ['enabled' => false, 'count' => 0, 'text' => 'keep'],
    ]);
});

it('rejects raw invalid accent values before Laravel normalization can clear the selection', function (mixed $accent): void {
    $before = appearanceStoredRows();

    submitAppearanceContract(['settings' => ['character_accent' => $accent]])
        ->assertSessionHasErrors('settings.character_accent');

    expect(appearanceStoredRows())->toBe($before);
})->with([
    'empty' => [''], 'spaces' => ['   '], 'padded' => [' gold-ship '], 'case' => ['Gold-Ship'],
    'unknown' => ['unknown'], 'number' => [0], 'true' => [true], 'false' => [false],
    'list' => [['gold-ship']], 'object' => [(object) ['id' => 'gold-ship']],
]);

it('rejects a malformed full form without changing any preference', function (array $payload): void {
    $before = appearanceStoredRows();
    submitAppearanceContract($payload)->assertSessionHasErrors();
    expect(appearanceStoredRows())->toBe($before);
})->with([
    'incomplete mixed request' => [['theme' => 'light', 'settings' => ['character_accent' => 'rice-shower']]],
    'ordinary sparse writer' => [['settings' => ['language' => 'en']]],
    'extra top-level key' => [['theme' => 'light', 'failure_estimate' => 'off', 'settings' => [], 'extra' => true]],
    'extra settings key' => [['theme' => 'light', 'failure_estimate' => 'off', 'settings' => ['opaque' => 'overwrite']]],
    'invalid accent with valid ordinary changes' => [['theme' => 'light', 'failure_estimate' => 'off', 'settings' => ['character_accent' => ' ']]],
]);

it('resets only the accent through the sparse null contract', function (): void {
    submitAppearanceContract(['settings' => ['character_accent' => null]])
        ->assertSessionHasNoErrors()->assertSessionHas('preferencesOutcome', 'committed');

    expect(Preference::get('theme'))->toBe('dark')
        ->and(Preference::get('failure_estimate'))->toBe('on')
        ->and(Preference::settings())->toBe([
            'language' => 'en', 'dashboard_layout' => 'compact',
            'opaque' => ['enabled' => false, 'count' => 0, 'text' => 'keep'],
        ])->and(Preference::revision())->toBe('epoch-1');
});

it('preserves the omitted accent and opaque keys when ordinary settings are reset', function (): void {
    submitAppearanceContract(['theme' => null, 'failure_estimate' => 'off', 'settings' => null])
        ->assertSessionHasNoErrors();

    expect(Preference::settings())->toBe([
        'character_accent' => 'gold-ship',
        'opaque' => ['enabled' => false, 'count' => 0, 'text' => 'keep'],
    ])->and(Preference::get('theme'))->toBeNull();
});

it('deletes the settings row only when no settings remain', function (): void {
    Preference::putSettings(['character_accent' => 'gold-ship']);
    submitAppearanceContract(['settings' => ['character_accent' => null]])->assertSessionHasNoErrors();
    expect(Preference::get('settings'))->toBeNull();
});

it('preserves corrupt stored bytes and rolls back revision advancement', function (string $raw): void {
    Preference::put('settings', $raw);
    $before = appearanceStoredRows();

    submitAppearanceContract(['theme' => 'light', 'failure_estimate' => 'off', 'settings' => null])
        ->assertSessionHasErrors('preferences');

    expect(appearanceStoredRows())->toBe($before);
})->with(['{"broken":', '[]', 'null', '"text"', '42']);

it('rejects invalid revision tokens without changing or repairing the stored token', function (string $token): void {
    Preference::put(Preference::REVISION_KEY, $token);
    $before = appearanceStoredRows();
    submitAppearanceContract(['settings' => ['character_accent' => 'rice-shower']], $token)
        ->assertSessionHasErrors('preferences');
    expect(appearanceStoredRows())->toBe($before);
})->with(['', 'epoch', 'epoch-01', 'epoch--1', 'epoch-99999999999999999999999999999999']);

it('refuses a missing revision for sparse saves without creating a cutover marker', function (): void {
    Preference::forget(Preference::REVISION_KEY);
    $before = appearanceStoredRows();
    submitAppearanceContract(['settings' => ['character_accent' => 'rice-shower']], null)
        ->assertSessionHasErrors('preferences');
    expect(appearanceStoredRows())->toBe($before);
});

it('rejects non-JSON accent values while keeping legacy ordinary form saves', function (): void {
    $before = appearanceStoredRows();
    $this->withHeader('X-TrainerDesk-Preferences-Baseline', 'epoch-0')->put('/preferences', [
        'theme' => 'light', 'failure_estimate' => 'off', 'settings' => ['character_accent' => 'rice-shower'],
    ])->assertSessionHasErrors('settings.character_accent');
    expect(appearanceStoredRows())->toBe($before);

    $this->put('/preferences', ['theme' => '', 'failure_estimate' => 'off', 'settings' => ['language' => 'en']])
        ->assertSessionHasNoErrors();
    expect(Preference::get('theme'))->toBeNull()
        ->and(Preference::requestedCharacterAccent())->toBe('gold-ship');
});

it('rejects malformed JSON before any preference mutation', function (): void {
    $before = appearanceStoredRows();
    $this->call('PUT', '/preferences', [], [], [], [
        'CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'text/html',
        'HTTP_X_TRAINERDESK_PREFERENCES_BASELINE' => 'epoch-0',
    ], '{"settings":')->assertSessionHasErrors('preferences');
    expect(appearanceStoredRows())->toBe($before);
});

it('does not fill missing ordinary body fields from query parameters', function (): void {
    $before = appearanceStoredRows();
    $this->putJson('/preferences?theme=light&failure_estimate=off', ['settings' => ['language' => 'en']], [
        'Accept' => 'text/html', 'X-TrainerDesk-Preferences-Baseline' => 'epoch-0',
    ])->assertSessionHasErrors(['theme', 'failure_estimate']);
    expect(appearanceStoredRows())->toBe($before);
});

it('rolls back theme settings and revision when a later write fails', function (): void {
    $before = appearanceStoredRows();
    Preference::saving(static function (Preference $preference): void {
        if ($preference->key === 'failure_estimate') {
            throw new RuntimeException('Synthetic preference write failure');
        }
    });

    $this->withoutExceptionHandling();
    try {
        submitAppearanceContract(['theme' => 'light', 'failure_estimate' => 'off', 'settings' => []]);
        test()->fail('The synthetic failing write must throw.');
    } catch (RuntimeException $exception) {
        expect($exception->getMessage())->toBe('Synthetic preference write failure');
    }

    expect(appearanceStoredRows())->toBe($before);
});

it('echoes the current dispatch receipt into the redirected Inertia response', function (): void {
    $id = str_repeat('a', 32);
    $this->from('/preferences')->putJson('/preferences', ['settings' => ['character_accent' => 'rice-shower']], [
        'Accept' => 'text/html', 'X-TrainerDesk-Preferences-Baseline' => 'epoch-0',
        'X-TrainerDesk-Preferences-Request' => $id,
    ])->assertRedirect('/preferences')->assertSessionHas('appearanceReadId', $id);

    $this->get('/preferences')->assertInertia(fn (Assert $page) => $page
        ->where('flash.appearanceReadId', $id)
        ->where('flash.preferencesOutcome', 'committed')
        ->where('flash.preferencesSavedRevision', 'epoch-1')
        ->where('app.preferencesRevision', 'epoch-1')
        ->where('app.requestedCharacterAccent', 'rice-shower'));
});

it('returns the complete appearance snapshot through nested partial projections', function (string $header, string $projection): void {
    Preference::put('theme', 'dreamers-dawn');

    // The Inertia middleware compares `X-Inertia-Version` against a hash of
    // `public/build/manifest.json`, and answers a GET that disagrees with a 409. A local build
    // makes that hash non-empty; a checkout without one leaves it empty. Sending whatever it is
    // keeps this case about partial projection instead of about which machine ran it.
    $manifest = public_path('build/manifest.json');
    $version = file_exists($manifest) ? hash_file('xxh128', $manifest) : '';

    $this->get('/preferences', [
        'X-Inertia' => 'true', 'X-Inertia-Version' => $version,
        'X-Inertia-Partial-Component' => 'Preferences/Edit', $header => $projection,
    ])->assertOk()
        ->assertJsonPath('props.app.theme', 'dreamers-dawn')
        ->assertJsonPath('props.app.characterAccent', null)
        ->assertJsonPath('props.app.requestedCharacterAccent', 'gold-ship')
        ->assertJsonPath('props.app.preferencesRevision', 'epoch-0')
        ->assertJsonCount(10, 'props.app.characterAccents');
})->with([
    ['X-Inertia-Partial-Data', 'app.theme'],
    ['X-Inertia-Partial-Data', 'settings.language'],
    ['X-Inertia-Partial-Except', 'app.requestedCharacterAccent'],
    ['X-Inertia-Partial-Except', 'app'],
]);

it('preserves a numeric-only settings object through accent removal and another save', function (): void {
    Preference::put('settings', '{"0":{"flags":[false,0,null,{},[]]},"character_accent":"gold-ship"}');
    submitAppearanceContract(['settings' => ['character_accent' => null]])->assertSessionHasNoErrors();
    expect(Preference::get('settings'))->toBe('{"0":{"flags":[false,0,null,{},[]]}}');
    submitAppearanceContract(['settings' => ['character_accent' => 'rice-shower']], 'epoch-1')->assertSessionHasNoErrors();
    expect(Preference::get('settings'))->toBe('{"0":{"flags":[false,0,null,{},[]]},"character_accent":"rice-shower"}');
});

it('refuses to round an opaque integer and rolls back the revision', function (): void {
    Preference::put('settings', '{"opaque":{"id":9223372036854775808}}');
    $before = appearanceStoredRows();
    submitAppearanceContract(['settings' => ['character_accent' => 'rice-shower']])->assertSessionHasErrors('preferences');
    expect(appearanceStoredRows())->toBe($before);
});
