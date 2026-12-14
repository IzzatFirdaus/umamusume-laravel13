<?php

declare(strict_types=1);

use App\Services\Career\SetupDraft;

it('refuses an unknown scenario with the exact validation message and preserves the draft', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);
    $before = session(SetupDraft::SESSION_KEY);

    $response = $this->put(route('career.scenario.store'), ['scenario' => 'not_a_composed_scenario']);

    $response->assertRedirect(route('career.scenario'))
        ->assertSessionHasErrors([
            'scenario' => 'That is not one of the Global scenarios this tool composes.',
        ]);

    expect(session(SetupDraft::SESSION_KEY))->toBe($before)
        ->and(SetupDraft::read()['scenario'])->toBe('ura_finale');
});

it('accepts a declared scenario and an explicit null scenario', function (): void {
    $this->put(route('career.scenario.store'), ['scenario' => 'trackblazer'])
        ->assertRedirect(route('career.scenario'));

    expect(SetupDraft::read()['scenario'])->toBe('trackblazer');

    $this->put(route('career.scenario.store'), ['scenario' => null])
        ->assertRedirect(route('career.scenario'));

    expect(SetupDraft::read()['scenario'])->toBeNull();
});

it('refuses an omitted scenario key with the required-field message', function (): void {
    $response = $this->put(route('career.scenario.store'), []);

    $response->assertRedirect(route('career.scenario'))
        ->assertSessionHasErrors([
            'scenario' => 'Choose a scenario to continue.',
        ]);

    expect(SetupDraft::read()['scenario'])->toBeNull();
});
