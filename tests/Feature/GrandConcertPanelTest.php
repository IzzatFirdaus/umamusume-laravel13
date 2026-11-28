<?php

declare(strict_types=1);

use App\Enums\RunStatus;
use App\Models\TrainingRun;
use App\Models\Umamusume;
use App\Services\ScenarioCaps;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * SCR-017, the baseline strip the panel region draws when a scenario composes no panel (plan §9 E6,
 * D-241, gate G-41). This is the fourth `[Global]` scenario's whole surface: it composes no panel of
 * its own, so what it draws is the shell's empty branch.
 *
 * *Dated correction 2026-10-13 (`ADR-0026`):* the sentence above holds for everything the concert itself
 * is on. It no longer holds whole: the trainee's own objective ladder draws here, because the scenario
 * returns the standard career goals, so exactly one flag is on.
 *
 * `ScenarioPanelTest` owns the shell's payload contract; this file owns the strip's content and the
 * G-41 property. The rendered copy, the 44px sweep, the 320px reflow and the axe scan live in
 * `tests/browser/grand-concert-panel.spec.ts`.
 */

function grandConcertRun(string $scenario = 'our_grand_concert'): TrainingRun
{
    return TrainingRun::factory()->create([
        'scenario' => $scenario,
        'status' => RunStatus::Active,
        'umamusume_id' => Umamusume::factory()->state([
            'name' => 'Rice Shower',
            'name_ja' => 'ライスシャワー',
        ])->create()->id,
    ]);
}

it('turns every panel flag off but the one the sourced ladder earns, the state gate G-41 is about', function (): void {
    $run = grandConcertRun();

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $page->where('scenario.panels', function (Collection $panels): bool {
                // The flag set is read from the matrix rather than repeated here, so a seventh flag
                // cannot rot this case.
                expect(array_keys($panels->all()))->toBe(array_keys(config('scenarios.panel_labels')));

                // G-41's premise was that this scenario composes no panel of its own. `ADR-0026` changes
                // one half of that: Our Grand Concert "returns the standard trainee career features of
                // race goals and career events" (docs/scenarios/07-grand-concert.md:92-95), so the ladder
                // draws. Everything the concert itself is on - the lives, the songs, the finale title -
                // still has no client capture and still draws nothing.
                expect($panels->filter(fn (array $panel): bool => $panel['on'] === true)->keys()->all())
                    ->toBe(['career_goals']);

                return true;
            });

            // The other half of G-41: the strip is there, with its own name, its caps and its reason.
            $page->where('scenario.label', 'Our Grand Concert')
                ->where('scenario.declared', true)
                ->has('scenario.caps.rows', 5)
                ->where('scenario.panel_absence', fn ($absence): bool => is_string($absence) && $absence !== '')
                ->where('scenario.panel_absence_title', fn ($title): bool => is_string($title) && $title !== '');
        });
});

it('prints the five published caps as base plus bonus, read through the same owner the validator uses', function (): void {
    $run = grandConcertRun();
    $caps = ScenarioCaps::caps('our_grand_concert');

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(function (Assert $page) use ($caps): void {
            $page->where('scenario.caps.verified_at', config('scenarios.verified_at'))
                ->where('scenario.caps.base', 1200)
                ->where('scenario.caps.rows', function (Collection $rows) use ($caps): bool {
                    expect($rows)->toHaveCount(5);

                    foreach ($rows as $row) {
                        // The arithmetic the strip prints, and the same ceiling the stat bars and the
                        // turn validator read (ADR-0015), so the two cannot disagree about a stat.
                        expect($row['base'] + $row['bonus'])->toBe($row['cap']);
                        expect($row['cap'])->toBe($caps[$row['key']]);
                    }

                    return true;
                });
        });
});

it('cites where the caps come from rather than printing numbers with no provenance', function (): void {
    $run = grandConcertRun();

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // The provenance sentence names where the caps come from in a Trainer's words. It no
            // longer carries a repository path: `91a6047` moved the path-bearing half to
            // `ProvenanceMark`, because `UiHygieneTest` forbids a repository identifier reaching
            // shipped copy. The pin follows the sentence that ships.
            ->where('scenario.caps.source_title', fn (string $title): bool => str_contains($title, 'Published caps from the scenario reference'))
        );
});

it('carries no invented mechanic: no song, lesson or token string reaches the payload', function (): void {
    $run = grandConcertRun();

    // A floor, not a proof. The scenario's mechanics are sourced (docs/scenarios/07-grand-concert.md,
    // refilled 2026-10-05), so the risk this guards is not "the guide is empty" but "someone rendered
    // the guide": these are the words a panel would need, and no measured client string supplies them.
    // The three bonus-layer names joined on 2026-10-09 with the Live Bonus gate (SCREEN_SPEC.md §7-22).
    // Cygames' notice 905 names neither layer, GameTora and Game8 disagree on all of them, and the app
    // already prints "Friendship Bonus" for a different domain, a support-card effect id from the
    // GameTora dictionary, so nothing here may let that word read as scenario copy.
    $unmeasured = [
        'song',
        'lesson',
        'performance token',
        'promotional live',
        'hype',
        'live bonus',
        'practice bonus',
        'mastery bonus',
    ];

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(function (Assert $page) use ($unmeasured): void {
            $payload = json_encode($page->toArray()['props'], JSON_THROW_ON_ERROR);

            foreach ($unmeasured as $word) {
                expect(stripos($payload, $word))->toBeFalse();
            }
        });
});

it('declares the absence only for the scenario that has one', function (): void {
    // The other three scenarios compose panels, so they have no line to print and the strip is not
    // reached for them. The keys travel null rather than absent, so the section keeps one shape.
    foreach (['ura_finale', 'unity_cup', 'trackblazer'] as $key) {
        $run = grandConcertRun($key);

        $this->get(route('runs.cockpit', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('scenario.panel_absence', null)
                ->where('scenario.panel_absence_title', null)
            );
    }
});

it('draws the strip for a fifth scenario from config alone', function (): void {
    // G-33's acceptance case, asserted at the strip rather than at the shell: one config entry with
    // every flag off and no component edit. The strip's keys arrive for the new entry and nothing
    // scenario-specific does.
    config()->set('scenarios.scenarios.fifth_scenario', [
        'label' => 'A Fifth Scenario',
        'live_on_global' => '2027-01-01',
        'cap_bonus' => ['Speed' => 0, 'Stamina' => 0, 'Power' => 0, 'Guts' => 0, 'Wit' => 0],
        'widgets' => ['turn', 'energy', 'fans'],
        'steps' => ['training', 'outcome', 'skill'],
        'panels' => array_fill_keys(array_keys(config('scenarios.panel_labels')), false),
        'scenario_links' => [],
        'facility_level_source' => 'repetition',
    ]);

    $run = grandConcertRun('fifth_scenario');

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $page->where('scenario.label', 'A Fifth Scenario')
                ->where('scenario.declared', true)
                ->where('scenario.documented', true)
                ->where('scenario.panel_absence', null)
                ->has('scenario.caps.rows', 5);

            $page->where('scenario.panels', function (Collection $panels): bool {
                expect(array_filter($panels->all(), fn (array $panel): bool => $panel['on'] === true))->toBe([]);

                return true;
            });
        });
});

it('ships the five Performance types and no invented reading for them', function (): void {
    // HFW parity ruling: the five tiles render as honest absences rather than being removed. The type
    // names are `PerformanceType`'s client strings (notice 905), not a copy in config or in the page,
    // and a run that has recorded no Performance observation ships an empty list rather than zeroes.
    //
    // KI-174: `performance` is a deferred prop (`Inertia::defer(..., 'cockpit-secondary', true)`), so
    // `DeferProp implements IgnoreFirstLoad` and the resolver drops it from every first payload. The
    // shape is therefore asserted where it actually arrives — the group's partial reload — exactly as
    // `CockpitDeferredPropsTest` does. Reading `performance.*` off the initial response asserts a key
    // that can never be there, which is why these three cases were RED rather than the contract broken.
    $run = grandConcertRun();

    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('performance_input', true)
            ->missing('performance')
            ->loadDeferredProps('cockpit-secondary', fn (Assert $deferred) => $deferred
                ->where('performance.enabled', true)
                ->where('performance.types', ['Dance', 'Passion', 'Vocals', 'Visuals', 'Composure'])
                ->where('performance.observations', [])));
});

it('answers the Performance prop for every other scenario with the flag off', function (): void {
    // The card draws from the matrix's own `performance_input` flag, so no scenario name reaches the
    // page (D-240, G-33). A third scenario that gains the field needs no edit in the Vue layer.
    //
    // KI-174: off-scenario runs still defer the region — the flag is what tells the page not to draw a
    // placeholder, so the payload is fetched and reports `enabled: false` with an empty type list.
    foreach (['ura_finale', 'unity_cup', 'trackblazer'] as $key) {
        $run = grandConcertRun($key);

        $this->get(route('runs.cockpit', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('performance_input', false)
                ->missing('performance')
                ->loadDeferredProps('cockpit-secondary', fn (Assert $deferred) => $deferred
                    ->where('performance.enabled', false)
                    ->where('performance.types', [])
                    ->where('performance.observations', [])));
    }
});
