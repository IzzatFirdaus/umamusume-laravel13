<?php

declare(strict_types=1);

use App\Models\Preference;
use App\Services\Career\SetupDraft;
use App\Services\ScenarioCaps;
use Inertia\Testing\AssertableInertia as Assert;

// SCREEN-002 (`ADR-0020` §1). The props are asserted here; rendered copy, the keyboard path, the
// 44px sweep and 320px reflow live in `tests/browser/career-scenario-select.spec.ts`
// (plan §2 convention 2). The wizard writes to the session draft, never to a run, so no case here
// needs a `TrainingRun` row at all.

it('renders one card per scenario the matrix composes, each derived from config', function (): void {
    /** @var array<string, array<string, mixed>> $scenarios */
    $scenarios = config('scenarios.scenarios');

    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/ScenarioSelect')
            ->has('scenarios', count($scenarios))
            ->where('scenarios.0.key', array_key_first($scenarios))
            ->where('scenarios.0.label', config('scenarios.scenarios.ura_finale.label'))
            ->where('selected', null)
            // A ruleset version is not sourced, so the card carries the absence and its reason.
            ->where('ruleset.value', null)
            ->has('ruleset.title')
            // The two fields render where a scenario guide sources them and stay a named absence
            // where it does not, so both ends are pinned: URA Finale and Trackblazer each state a
            // description and a recommended use.
            ->where('scenarios.0.description', config('scenarios.scenarios.ura_finale.metadata.description'))
            ->where('scenarios.0.recommended_use', config('scenarios.scenarios.ura_finale.metadata.recommended_use'))
            ->where('scenarios.2.description', config('scenarios.scenarios.trackblazer.metadata.description'))
            ->where('scenarios.2.recommended_use', config('scenarios.scenarios.trackblazer.metadata.recommended_use'))
            // The scenario's own ruleset date (2026-10-15 artifact): launch when the date is the
            // entry's own availability date, rework otherwise. NOT `app.ruleset`, whose null the
            // `ruleset` prop above still carries.
            ->where('scenarios.0.ruleset_date.value', '2026-07-01 (rework)')
            ->where('scenarios.1.ruleset_date.value', '2026-07-01 (rework)')
            ->where('scenarios.2.ruleset_date.value', '2026-03-12 (launch)')
            ->where('scenarios.3.ruleset_date.value', '2026-07-22 (launch)')
            // The rule family is the entry's `facility_level_source`, rendered as the humanized
            // label the row prints, never the snake_case taxonomy key (owner ruling, 2026-10-16).
            ->where('scenarios.0.rule_family', 'Repetition')
            ->where('scenarios.1.rule_family', 'Team rank')
            ->where('scenarios.2.rule_family', 'Repetition + purchases')
            ->where('scenarios.3.rule_family', 'Repetition')
            // Five of the six cells the artifact recorded as searched-and-not-found were recovered by
            // the 2026-10-16 publisher pass. A recovered cell carries its value and its source and
            // drops the reason, so the row prints a published line and names where it came from.
            ->where('scenarios.1.metadata.recommended_use', 'The July 2026 guide recommended this scenario for competitive aces before the next scenario launched.')
            ->where('scenarios.1.metadata.recommended_use_source', 'Game8, Unity Cup Update Guide (archives/545572), page updated 2026-07-07')
            ->where('scenarios.1.metadata.recommended_use_reason', null)
            ->where('scenarios.2.metadata.planning_focus', 'Its guide has the player focus the training strategy around Races and the Pro Shop to reach the best results.')
            ->where('scenarios.2.metadata.recommended_use', 'Its guide calls it a more open career with no race goal restrictions.')
            ->where('scenarios.3.metadata.recommended_use', 'The launch guide recommended this scenario for Speed training during its first four months.')
            ->where('scenarios.3.metadata.planning_focus', 'Its guide says to focus on training rather than stacking races.')
            ->where('scenarios.3.metadata.planning_focus_source', 'Game8, Grand Live (Grand Concert) Scenario Guide (archives/607337), page updated 2026-07-26')
            // The one cell no publisher names stays an absence, and it carries the recorded search
            // verbatim; the exact file citations live in the config comment above the value.
            ->where('scenarios.0.metadata.planning_focus', null)
            ->where('scenarios.0.metadata.planning_focus_reason', 'No repository guide names a planning focus for this scenario. The scenario guides and the mechanics reference were searched. The 2026-10-16 publisher pass found none either: Game8\'s URA Finale guide states a scenario comparison and a Summer camp tip, and the plan\'s advisor hierarchy is this tool\'s own decision order, not a published planning focus.')
            ->where('scenarios.1.metadata.planning_focus', config('scenarios.scenarios.unity_cup.metadata.planning_focus')));
});

it('marks the steps a session has opened as visited, including one left unsaved', function (): void {
    // The owner ruled 2026-10-13 that "completed" means visited: opening a step's screen and
    // leaving without saving is still the visit the step bar marks. Step 1's screen carries no
    // save at all, so its visit is the plain GET below.
    $this->get('/career/setup/scenario')->assertOk();

    $this->get('/career/setup/trainee')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('visited', [1, 2]));
});

it('reads the optimization focus off cap_bonus and calls a tie a tie', function (): void {
    // URA Finale is +200 across all five stats. Naming one "primary" among five equal bonuses would
    // be inventing a preference the matrix does not express, so the derivation says "uniform".
    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('scenarios.0.optimizes.kind', 'uniform')
            ->where('scenarios.0.optimizes.bonus', 200)
            ->where('scenarios.0.optimizes.stats', ['Speed', 'Stamina', 'Power', 'Guts', 'Wit'])
            // Unity Cup pays +600 Wit against +100 elsewhere, so Wit is the one peak.
            ->where('scenarios.1.optimizes.kind', 'peaked')
            ->where('scenarios.1.optimizes.stats', ['Wit'])
            ->where('scenarios.1.optimizes.bonus', 600)
            // Trackblazer pays Stamina highest, Our Grand Concert Speed highest.
            ->where('scenarios.2.optimizes.stats', ['Stamina'])
            ->where('scenarios.3.optimizes.stats', ['Speed']));
});

it('names each scenario systems and resources from the matrix rather than from a scenario name', function (): void {
    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // E2 turns the career goals flag on for URA, so the matrix now names two systems here.
            // This is the same read the Cockpit's panel takes: the list is derived from the flags,
            // never kept beside the scenario as prose.
            ->where('scenarios.0.systems', ['Race calendar', 'Career goals'])
            // URA composes exactly the baseline widget set, so it claims no scenario resource.
            ->where('scenarios.0.resources', [])
            // The goals flag turned on for Unity Cup too (8668d9d), so the matrix names four systems.
            ->where('scenarios.1.systems', ['Race calendar', 'Team races', 'Team Rank ladder', 'Career goals'])
            ->where('scenarios.1.resources', ['Team Rank', 'Spirit Bursts (combined)'])
            ->where('scenarios.2.systems', ['Result Point objectives', 'Pro Shop', 'Epithet routes'])
            ->where('scenarios.2.resources', ['Result Points', 'Shop Coins'])
            ->where('scenarios.2.loop', ['training', 'shop', 'outcome', 'skill'])
            ->where('scenarios.2.live_on_global', '2026-03-12'));
});

it('derives the documentation badge from the matrix flag, not from a scenario name', function (): void {
    // The card's baseline state for Our Grand Concert is a derivation, not a branch: its entry composes
    // no panel beyond the baseline and no widget beyond the baseline three, so the resource list comes
    // back empty on its own (D-241, gate G-41). Its systems list is no longer empty because the
    // career-goals flag turned on for it too (8668d9d) — the one system the derivation now names.
    //
    // `documented` is read as it is stored. It is `true` here because commit `ab53861` recovered the
    // 2026-10-05 primary read for the scenario, which is what flipped the flag; the slice brief was
    // written while it read `false`. The badge mechanism is therefore proven against a falsified copy
    // of the matrix below rather than against the contested current value, so the component contract
    // holds whichever way the owner rules on the flag.
    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('scenarios.3.key', 'our_grand_concert')
            ->where('scenarios.3.documented', true)
            ->where('scenarios.3.partially_documented', true)
            ->where('scenarios.3.verified_at', '2026-11-02')
            ->where('scenarios.4.verified_at', '2026-12-11')
            ->where('scenarios.3.systems', ['Career goals'])
            ->where('scenarios.3.resources', []));

    /** @var array<string, array<string, mixed>> $matrix */
    $matrix = config('scenarios.scenarios');
    config(['scenarios.scenarios.our_grand_concert.documented' => false]);

    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('scenarios.3.documented', false));

    config(['scenarios.scenarios' => $matrix]);
});

it('stores the chosen scenario in the draft and reads it back on the next render', function (): void {
    $this->put('/career/setup/scenario', ['scenario' => 'trackblazer'])
        ->assertRedirect(route('career.scenario'));

    expect(SetupDraft::read()['scenario'])->toBe('trackblazer')
        ->and(SetupDraft::scenarioLabel())->toBe('Trackblazer');

    // The page re-reads the draft, so the radio reflects stored state rather than client memory.
    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('selected', 'trackblazer'));
});

it('carries the chosen scenario across navigation to another screen and back', function (): void {
    // WCAG 3.3.7 redundancy and the slice acceptance in one move: leaving the wizard for the
    // Dashboard and returning must not ask the Trainer to choose again.
    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])->assertRedirect();
    $this->get('/')->assertOk();

    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('selected', 'unity_cup'));

    // And the draft is still intact after the trip, which is the property a client-only selection
    // would not have.
    expect(SetupDraft::read()['scenario'])->toBe('unity_cup');
});

it('refuses a scenario the matrix does not compose and leaves the draft untouched', function (): void {
    $this->put('/career/setup/scenario', ['scenario' => 'no_such_scenario'])
        ->assertSessionHasErrors('scenario');

    expect(SetupDraft::read()['scenario'])->toBeNull();

    $this->put('/career/setup/scenario', [])->assertSessionHasErrors('scenario');
});

it('clears the stored choice when the scenario is sent as null', function (): void {
    $this->put('/career/setup/scenario', ['scenario' => 'trackblazer'])->assertRedirect();
    expect(SetupDraft::read()['scenario'])->toBe('trackblazer')
        ->and(SetupDraft::saved())->toContain(1);

    $this->put('/career/setup/scenario', ['scenario' => null])
        ->assertRedirect()
        ->assertSessionHas('status', 'Scenario cleared.');

    // Stored as null rather than as an empty string, because `saved()` looks for a real value: the
    // step bar drops step 1 with it, which is the visible half of the undo.
    expect(SetupDraft::read()['scenario'])->toBeNull()
        ->and(SetupDraft::saved())->not->toContain(1);

    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('selected', null));
});

it('refuses a body that omits the scenario key while accepting an explicit null', function (): void {
    // The guard the old `required` provided and `present` keeps: a request with no key at all is
    // malformed, while a key present and null is the deliberate clear the case above covers. The two
    // must stay separate, or the fix loses the refusal it was never meant to remove.
    $this->put('/career/setup/scenario', [])->assertSessionHasErrors('scenario');

    expect(SetupDraft::scenarioRecorded())->toBeFalse();
});

it('keeps a cleared scenario cleared even when a default scenario is configured', function (): void {
    // F3 = 3a. The screen's own empty state is the requirement: an intentional clear outranks the
    // Trainer's stored default, so `Stored choice` renders the absence rather than the preference.
    Preference::putSettings(['default_scenario' => 'unity_cup']);

    $this->put('/career/setup/scenario', ['scenario' => 'trackblazer'])->assertRedirect();
    $this->put('/career/setup/scenario', ['scenario' => null])->assertRedirect();

    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('selected', null));

    expect(SetupDraft::scenarioRecorded())->toBeTrue();
});

it('lets a configured default supply the scenario for a draft that recorded no choice', function (): void {
    Preference::putSettings(['default_scenario' => 'unity_cup']);

    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('selected', 'unity_cup'));

    // `show()` writes the visited step into the same bag before it renders, so key presence is not
    // polluted by that write. This is the case that goes red if `scenarioRecorded()` ever reads a
    // key some other step put there, and it is why the marker is the key and not a second flag.
    expect(SetupDraft::scenarioRecorded())->toBeFalse();
});

it('reads a stale draft key as no scenario rather than as a blank card', function (): void {
    // A config change can leave a stored key that composes nothing. Rendering it would print a card
    // with no label, so `SetupDraft::read()` validates the key against the matrix on the way out.
    session([SetupDraft::SESSION_KEY => ['scenario' => 'withdrawn_scenario', 'umamusume_id' => null]]);

    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('selected', null));

    expect(SetupDraft::scenarioLabel())->toBeNull();
});

it('adds a fifth scenario with one config entry and no component edit', function (): void {
    /** @var array<string, array<string, mixed>> $matrix */
    $matrix = config('scenarios.scenarios');

    // The gate G-33 claim made testable: a scenario nobody wrote a branch for still renders, with a
    // peak, a system list and a resource list read from its own entry.
    config(['scenarios.scenarios.fifth_scenario' => [
        'label' => 'Fifth Scenario',
        'live_on_global' => '2027-01-01',
        'cap_bonus' => ['Speed' => 100, 'Stamina' => 100, 'Power' => 500, 'Guts' => 100, 'Wit' => 100],
        'widgets' => ['turn', 'energy', 'fans', 'shop_coins'],
        'steps' => ['training', 'outcome', 'skill'],
        'panels' => [
            'race_calendar' => false,
            'team_race' => false,
            'grade_objectives' => false,
            'shop' => true,
            'epithet_routes' => false,
            'team_rank_ladder' => false,
        ],
        'scenario_links' => [],
        'facility_level_source' => 'repetition',
        'notes' => 'A test fixture, not a shipped scenario.',
    ]]);

    // The append index follows the matrix rather than a hard-coded four: registering a scenario
    // must not silently retarget which card this test claims to read.
    $appended = count($matrix);

    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('scenarios', $appended + 1)
            ->where("scenarios.{$appended}.key", 'fifth_scenario')
            ->where("scenarios.{$appended}.label", 'Fifth Scenario')
            ->where("scenarios.{$appended}.optimizes.stats", ['Power'])
            ->where("scenarios.{$appended}.optimizes.bonus", 500)
            ->where("scenarios.{$appended}.systems", ['Pro Shop'])
            ->where("scenarios.{$appended}.resources", ['Shop Coins'])
            ->where("scenarios.{$appended}.documented", null));

    config(['scenarios.scenarios' => $matrix]);
});

it('word-forms a rule family the display map does not already name', function (): void {
    /** @var array<string, array<string, mixed>> $matrix */
    $matrix = config('scenarios.scenarios');

    // The match in `ScenarioSelectController::ruleFamilyLabel()` names the three taxonomy values the
    // matrix holds today. A scenario entering with a fourth must not reach the card as a snake_case
    // config key, so the fallback is pinned here rather than left to the map's own coverage.
    config(['scenarios.scenarios.unseen_family' => [
        'label' => 'Unseen Family',
        'cap_bonus' => ['Speed' => 100, 'Stamina' => 100, 'Power' => 100, 'Guts' => 100, 'Wit' => 100],
        'facility_level_source' => 'some_new_value',
    ]]);

    $appended = count($matrix);

    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('scenarios', $appended + 1)
            ->where("scenarios.{$appended}.key", 'unseen_family')
            ->where("scenarios.{$appended}.rule_family", 'Some New Value'));

    config(['scenarios.scenarios' => $matrix]);
});

it('gives a planning run to the ceiling owner only once a scenario is chosen', function (): void {
    // The Build Target step clamps against the chosen scenario before any run exists.
    // `ScenarioCaps::forRun()` reads only `hasScenario()` and `scenarioKey()`, so an unsaved model
    // answers it. Null when no scenario is chosen, which refuses to lend any scenario's cap bonus.
    expect(SetupDraft::planningRun())->toBeNull();

    SetupDraft::write(['scenario' => 'trackblazer']);

    $run = SetupDraft::planningRun();

    expect($run)->not->toBeNull()
        ->and($run?->exists)->toBeFalse()
        ->and($run?->scenarioKey())->toBe('trackblazer')
        ->and(ScenarioCaps::forRun($run)['Stamina'])->toBe(1900);
});

it('carries the scenario full label where a source states one (U-01/R7-63)', function (): void {
    // Walk-8 U-01: the client's own full scenario label never reached a surface, so a card (and a
    // run built from it) could only ever be named by the short key's label. The four strings are
    // verbatim from `UMAMUSUME_REFERENCE.md` section 1.6.1 — rows 1 and 2 carry their own
    // "(full: …)" forms, and rows 3 and 4 take the tier-A available-scenarios list in the same
    // section ("Brighter Together: Our Grand Concert, Trackblazer: Start of the Climax, Unity Cup:
    // Shine On, Team Spirit!, and URA Finale"). The short `label` stays what every other surface
    // prints; nothing here renames a key or a panel.
    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $byKey = collect($page->toArray()['props']['scenarios'])->keyBy('key');

            expect($byKey['ura_finale']['full_label'])->toBe('The Beginning: URA Finale')
                ->and($byKey['unity_cup']['full_label'])->toBe('Unity Cup: Shine On, Team Spirit!')
                ->and($byKey['trackblazer']['full_label'])->toBe('Trackblazer: Start of the Climax')
                ->and($byKey['our_grand_concert']['full_label'])->toBe('Brighter Together: Our Grand Concert');
        });
});

it('names the stale build target in the flash when the scenario changes under one (N3.27)', function (): void {
    // The wizard keeps the downstream steps' answers on a scenario change (`write()` merges,
    // D2 contract), so a target entered against the first scenario's caps rides along silently.
    // The flash is the one channel this screen owns; the notice names what went stale and the
    // step that owns it, instead of pretending the stored target still matches the new caps.
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])
        ->assertRedirect(route('career.scenario'))
        ->assertSessionHas('status', 'Scenario changed. The build target you entered was read against the previous scenario, so review it at step 3.');

    // The draft contract is untouched: the changed scenario AND the target both survive.
    expect(SetupDraft::read()['scenario'])->toBe('unity_cup')
        ->and(SetupDraft::buildTarget())->not->toBeNull();
});

it('keeps the plain confirmation when the scenario changes with no build target stored (N3.27)', function (): void {
    // Nothing downstream exists to go stale, so the change is just a set.
    SetupDraft::write(['scenario' => 'ura_finale']);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])
        ->assertRedirect(route('career.scenario'))
        ->assertSessionHas('status', 'Scenario set.');
});

it('does not flag a re-post of the same scenario as a change (N3.27)', function (): void {
    SetupDraft::write(['scenario' => 'unity_cup']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])
        ->assertRedirect(route('career.scenario'))
        ->assertSessionHas('status', 'Scenario set.');
});

it('flashes the stale-target warning when the scenario changes under one (N3.27)', function (): void {
    // N3.27: a scenario change while a build target is stored means the target's figures were
    // read against the previous scenario's caps. The warning travels through the shared
    // flash.status contract instead of a dedicated prop.
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])
        ->assertRedirect(route('career.scenario'))
        ->assertSessionHas('status', 'Scenario changed. The build target you entered was read against the previous scenario, so review it at step 3.');
});

it('leaves the flash channel empty on a plain render (N3.27)', function (): void {
    // The statusNotice prop is gone: this page no longer consumes flash. A plain render leaves
    // the flash channel empty, and sets no review marker either — the two channels are
    // independent under the durable-marker ruling.
    $this->get('/career/setup/scenario')
        ->assertOk()
        ->assertSessionMissing('status');

    expect(SetupDraft::reviewRequired())->toBeFalse();
});

it('marks the draft review-required when the scenario changes under a stored target (N3.27 durable marker)', function (): void {
    // The build target entered against the old scenario goes stale when the scenario changes.
    // The marker survives in the session draft so step 3 can surface it.
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])
        ->assertRedirect(route('career.scenario'));

    expect(SetupDraft::reviewRequired())->toBeTrue();
});

it('does not mark review-required when the scenario changes without a stored target (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])
        ->assertRedirect(route('career.scenario'));

    expect(SetupDraft::reviewRequired())->toBeFalse();
});

it('does not mark review-required on a re-post of the same scenario (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'unity_cup']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])
        ->assertRedirect(route('career.scenario'));

    expect(SetupDraft::reviewRequired())->toBeFalse();
});

it('keeps the review-required marker across navigation to the scenario screen (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])->assertRedirect(route('career.scenario'));

    $this->get('/career/setup/scenario')->assertOk();

    expect(SetupDraft::reviewRequired())->toBeTrue();
});

it('clears the review-required marker on draft reset (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])->assertRedirect(route('career.scenario'));
    expect(SetupDraft::reviewRequired())->toBeTrue();

    SetupDraft::reset();

    expect(SetupDraft::reviewRequired())->toBeFalse();
});

it('keeps the review-required marker across repeated scenario changes (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])->assertRedirect(route('career.scenario'));
    $this->put('/career/setup/scenario', ['scenario' => 'our_grand_concert'])->assertRedirect(route('career.scenario'));

    expect(SetupDraft::reviewRequired())->toBeTrue();
});

it('keeps the review-required marker when the scenario is changed back to the previous one (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])->assertRedirect(route('career.scenario'));
    $this->put('/career/setup/scenario', ['scenario' => 'ura_finale'])->assertRedirect(route('career.scenario'));

    expect(SetupDraft::reviewRequired())->toBeTrue();
});

it('keeps the review-required marker across an unrelated draft write (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])->assertRedirect(route('career.scenario'));

    // An unrelated step's write merges into the same session bag; it must not wipe the marker.
    SetupDraft::write(['umamusume_id' => 1]);

    expect(SetupDraft::reviewRequired())->toBeTrue();
});

it('keeps the review-required marker across navigation away and back (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])->assertRedirect(route('career.scenario'));

    $this->get('/career/setup/trainee')->assertOk();
    $this->get('/career/setup/scenario')->assertOk();

    expect(SetupDraft::reviewRequired())->toBeTrue();
});

it('clears the review-required marker on a successful step-3 save (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])->assertRedirect(route('career.scenario'));
    expect(SetupDraft::reviewRequired())->toBeTrue();

    $this->put('/career/setup/target', [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [
            'Speed' => 100,
            'Stamina' => 100,
            'Power' => 100,
            'Guts' => 100,
            'Wit' => 100,
        ],
        'skill_priorities' => [],
    ])->assertRedirect(route('career.legacy'));

    expect(SetupDraft::reviewRequired())->toBeFalse();
});

it('does not clear the review-required marker on failed step-3 validation (N3.27 durable marker)', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);
    SetupDraft::write(['build_target' => [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [],
        'skill_priorities' => [],
    ]]);

    $this->put('/career/setup/scenario', ['scenario' => 'unity_cup'])->assertRedirect(route('career.scenario'));
    expect(SetupDraft::reviewRequired())->toBeTrue();

    $this->put('/career/setup/target', [
        'purpose' => 'NoSuchPurpose',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => [
            'Speed' => 100,
            'Stamina' => 100,
            'Power' => 100,
            'Guts' => 100,
            'Wit' => 100,
        ],
        'skill_priorities' => [],
    ])->assertSessionHasErrors();

    expect(SetupDraft::reviewRequired())->toBeTrue();
});
