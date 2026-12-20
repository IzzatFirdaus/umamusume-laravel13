<?php

declare(strict_types=1);

use App\Enums\BuildPurpose;
use App\Enums\RunStatus;
use App\Models\Advisor\BuildTargetPayload;
use App\Models\TrainingRun;
use App\Services\Career\SetupDraft;
use Inertia\Testing\AssertableInertia as Assert;

// SCREEN-005 (`ADR-0020` §1; plan §8 D4). Step 3 of the setup wizard: the build target entered
// before a run exists, written to the same session draft as steps 1 and 2. Props, the draft
// round-trip, the ceiling clamp and the glyph-uniqueness sweep live here; rendered copy, the
// keyboard reorder path, the 44px sweep and 320px reflow live in
// `tests/browser/career-build-target.spec.ts`.

/**
 * A valid draft-target payload. Named apart from the run-scoped helper in
 * `StoreBuildTargetRequestTest` because Pest loads every test file into one process and a second
 * `targetPayload()` would be a fatal redeclare.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function draftTargetPayload(array $overrides = []): array
{
    return array_merge([
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => ['Speed' => 900, 'Stamina' => 800, 'Power' => 700, 'Guts' => 600, 'Wit' => 500],
        'skill_priorities' => ['Corner Adept'],
        'hint_levels' => [],
    ], $overrides);
}

/**
 * A draft carrying URA Finale, so the scenario's own published caps differ from the entered ones.
 */
function buildTargetScenarioDraft(): void
{
    SetupDraft::write(['scenario' => 'ura_finale']);
}

/**
 * A run carrying its own entered ceilings, so `ScenarioCaps::forRun()` and
 * `ScenarioCaps::scenarioCaps()` answer different numbers.
 *
 * @param  array<string, int>  $caps
 */
function buildTargetCockpitRun(array $caps): TrainingRun
{
    return TrainingRun::factory()->create([
        'scenario' => 'ura_finale',
        'status' => RunStatus::Active,
        'build_target' => BuildTargetPayload::fromArray([
            'purpose' => 'StoryClear',
            'distance' => 'Medium',
            'surface' => 'Turf',
            'style' => 'Pace Chaser',
            'targets' => ['Speed' => 1200, 'Stamina' => 1100, 'Power' => 1000, 'Guts' => 900, 'Wit' => 800],
            'skill_priorities' => [],
        ])->toArray(),
        'cap_speed' => $caps['cap_speed'] ?? null,
        'cap_stamina' => $caps['cap_stamina'] ?? null,
        'cap_power' => $caps['cap_power'] ?? null,
        'cap_guts' => $caps['cap_guts'] ?? null,
    ]);
}

it('renders the target step with the base caps, the four purposes and nothing pre-filled', function (): void {
    $this->get(route('career.target'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Career/BuildTarget')
            // No scenario chosen yet, so the ceilings are the base cap with no scenario bonus:
            // `ScenarioCaps::forRun(null)`'s own answer, not a bonus the Trainer never picked.
            ->has('caps', 5)
            ->where('caps.Speed', 1200)
            ->where('caps.Wit', 1200)
            ->where('statOrder', ['Speed', 'Stamina', 'Power', 'Guts', 'Wit'])
            // The four stored cases, labelled through `uma.build_purpose` (the map the enum's
            // docblock owes and `HasLabel` looks up by case name), and nothing else.
            ->where('purposeOptions', [
                ['value' => 'StoryClear', 'label' => 'Story Clear'],
                ['value' => 'ChampionsMeeting', 'label' => 'Champions Meeting'],
                ['value' => 'ParentFarming', 'label' => 'Parent Farming'],
                ['value' => 'SkillFarming', 'label' => 'Skill Farming'],
            ])
            // The option vocabularies arrive from `BuildTargetPayload`'s constants rather than being
            // re-typed in the page, so the form and the payload's own reader cannot drift apart.
            ->where('distanceBands', BuildTargetPayload::DISTANCE_BANDS)
            ->where('surfaces', BuildTargetPayload::SURFACES)
            ->where('styles', BuildTargetPayload::STYLES)
            // Nothing entered yet: the page names the absence and pre-fills no zeroes.
            ->where('target', null)
            ->where('scenarioLabel', null)
            ->where('scenarioPending', true));

    expect(TrainingRun::count())->toBe(0);
});

it('reads the ceilings off the draft scenario, with no run row anywhere', function (): void {
    SetupDraft::write(['scenario' => 'trackblazer']);

    $this->get(route('career.target'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            // Trackblazer's own bonus row: Stamina +700, Wit +300, the rest on the base cap.
            ->where('caps.Stamina', 1900)
            ->where('caps.Wit', 1500)
            ->where('caps.Speed', 1200)
            ->where('scenarioLabel', 'Trackblazer')
            ->where('scenarioPending', false));

    // The whole reason the clamp reads `SetupDraft::planningRun()`: the ceiling is answered for a
    // career that does not exist in the database yet.
    expect(TrainingRun::count())->toBe(0);
});

it('stores the entered target in the setup draft and reads it back on the next render', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale']);

    $this->put(route('career.target.store'), draftTargetPayload())
        ->assertRedirect(route('career.legacy'));

    // `payload()`'s own key order, rebuilt from the stat matrix rather than from the post order.
    expect(SetupDraft::buildTarget())->toBe(draftTargetPayload());
    expect(TrainingRun::count())->toBe(0);

    $this->get(route('career.target'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('target.purpose', 'StoryClear')
            ->where('target.targets.Speed', 900)
            ->where('target.skill_priorities.0', 'Corner Adept'));
});

it('keeps the stored target when an earlier step writes the draft again', function (): void {
    // The draft is one session bag. A step 1 or 2 write must merge over it rather than rebuild it
    // from the two keys `read()` narrows to, or going back to re-pick a scenario would silently
    // drop the target step 3 recorded.
    SetupDraft::write(['scenario' => 'ura_finale']);

    $this->put(route('career.target.store'), draftTargetPayload())->assertRedirect();

    $this->put(route('career.scenario.store'), ['scenario' => 'trackblazer'])->assertRedirect();

    expect(SetupDraft::buildTarget())->toBe(draftTargetPayload());
    expect(SetupDraft::read())->toBe(['scenario' => 'trackblazer', 'umamusume_id' => null]);
});

it('labels the total and the helper by the ceiling they actually print (R6-04)', function (): void {
    // R6-04 facet (a): `BuildTarget.vue:446` prints `entered(stat) ?? '-'` over `cap(stat)`, and
    // `cap()` is `props.caps[stat]`, fed by `ScenarioCaps::forRun()` — the RUN's ceiling, which is the
    // entered one where the draft carries it. The total row then labelled that sum `Sum of the five
    // scenario caps`. The prop that would be the scenario's own figure, `scenarioCaps`, was declared
    // and never read.
    $fixture = buildTargetScenarioDraft();

    $this->put(route('career.target.store'), draftTargetPayload([
        // `postedCaps()` reads the four `cap_*` fields as TOP-LEVEL request keys, not a nested bag.
        'cap_speed' => 1325,
        'cap_stamina' => 1322,
        'cap_power' => 1368,
        'cap_guts' => 1308,
        'targets' => ['Speed' => 1200, 'Stamina' => 1200, 'Power' => 1200, 'Guts' => 1200, 'Wit' => 1200],
    ]))->assertRedirect(route('career.legacy'));

    $props = [];
    $this->get(route('career.target'))
        ->assertOk()
        ->assertInertia(function (Assert $page) use (&$props): void {
            $props = $page->toArray()['props'];
        });

    // The entered caps and the scenario's own figures are different numbers, so a label naming the
    // wrong one is visible rather than academic.
    expect($props['caps']['Speed'])->toBe(1325)
        ->and($props['scenarioCaps']['Speed'])->not->toBe(1325)
        // The entered sum the page prints, and the scenario sum it does not.
        ->and($props['caps'])->not->toBe($props['scenarioCaps']);

    // The page must carry the distinction the copy needs: which figures are the run's own, and which
    // are the scenario's published floor. `enteredCaps` is the draft's own `cap_*` key set.
    expect($props['enteredCaps'])->toHaveKeys(['cap_speed', 'cap_stamina', 'cap_power', 'cap_guts'])
        ->and($props['enteredCaps']['cap_speed'])->toBe(1325);
});

it('draws the cockpit bars against the ceiling its caption names (R6-04 facet b)', function (): void {
    // R6-04 facet (b): the Cockpit asserted `Bars are drawn against the scenario ceiling` while the
    // bars were bounded by `ScenarioCaps::forRun()` — the entered ceiling, where the run carries one.
    // §13.7's guard is the same point from the reference side: a run's own observed ceilings are "not
    // the scenario cap", and the tool must not print them as one.
    $run = buildTargetCockpitRun([
        'cap_speed' => 1325,
        'cap_stamina' => 1322,
        'cap_power' => 1368,
        'cap_guts' => 1308,
    ]);

    $props = [];
    $this->get(route('runs.cockpit', $run))
        ->assertOk()
        ->assertInertia(function (Assert $page) use (&$props): void {
            $props = $page->toArray()['props'];
        });

    // The bars' own cap is the entered one.
    expect($props['state']['stats'][0]['cap'])->toBe(1325);
});

it('accepts a wholly unset target and records no target at all (D4)', function (): void {
    // The message under every stat has always said "Enter a target for every stat, or leave the whole
    // target unset", but `purpose` and all five stats were `required`, so the branch it describes was
    // unreachable: saving with nothing entered answered six errors. The wizard's own model supports a
    // career with no target (Preflight warns about it rather than blocking), so the target is optional
    // as a whole and an empty save stores nothing. D05: the unset branch reports "left unset" rather
    // than claiming a target was saved.
    SetupDraft::write(['scenario' => 'ura_finale']);

    $stats = array_values((array) config('scenarios.stat_order'));

    $this->put(route('career.target.store'), [
        'purpose' => null,
        'distance' => null,
        'surface' => null,
        'style' => null,
        'targets' => array_fill_keys($stats, null),
        'skill_priorities' => [],
    ])->assertRedirect(route('career.legacy'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'Build target left unset.');

    expect(SetupDraft::buildTarget())->toBeNull();
});

it('refuses priorities alone as an incomplete target rather than storing nothing (D05)', function (): void {
    // D05: a priority names an intent, so priorities without purpose, band or stats is not an empty
    // target. It takes the all-or-nothing requirements with it, keeps the stored draft untouched,
    // and never reports a save.
    SetupDraft::write(['scenario' => 'ura_finale']);

    $stats = array_values((array) config('scenarios.stat_order'));

    $this->put(route('career.target.store'), [
        'purpose' => null,
        'distance' => null,
        'surface' => null,
        'style' => null,
        'targets' => array_fill_keys($stats, null),
        'skill_priorities' => ['Corner Adept'],
    ])->assertSessionHasErrors(['purpose', 'distance', 'surface', 'style', 'targets.Speed', 'targets.Wit'])
        ->assertSessionMissing('status');

    expect(SetupDraft::buildTarget())->toBeNull();
});

it('accepts a valid target with priorities and keeps the ceilings independent (D05)', function (): void {
    // Ceilings alone stay outside the empty-target check: an entered ceiling with no target is still
    // the unset-target branch (ADR-0025), while a real target carries its priorities.
    SetupDraft::write(['scenario' => 'ura_finale']);
    $stats = array_values((array) config('scenarios.stat_order'));

    $this->put(route('career.target.store'), [
        'purpose' => null,
        'distance' => null,
        'surface' => null,
        'style' => null,
        'targets' => array_fill_keys($stats, null),
        'skill_priorities' => [],
        'cap_speed' => 1325,
    ])->assertRedirect(route('career.legacy'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'Build target left unset.');

    expect(SetupDraft::buildTarget())->toBeNull()
        ->and(SetupDraft::caps())->toBe(['cap_speed' => 1325]);

    $this->put(route('career.target.store'), draftTargetPayload())
        ->assertRedirect(route('career.legacy'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'Build target saved.');

    expect(SetupDraft::buildTarget()['skill_priorities'])->toBe(['Corner Adept']);
});

it('still refuses a target that names a purpose and leaves the numbers out', function (): void {
    // All or nothing: the moment one field carries a value the target is a real one, and then every
    // field is required, which is exactly what the form's own message says.
    SetupDraft::write(['scenario' => 'ura_finale']);

    $stats = array_values((array) config('scenarios.stat_order'));

    $this->put(route('career.target.store'), [
        'purpose' => 'StoryClear',
        'distance' => 'Medium',
        'surface' => 'Turf',
        'style' => 'Pace Chaser',
        'targets' => array_fill_keys($stats, null),
        'skill_priorities' => [],
    ])->assertSessionHasErrors(['targets.Speed', 'targets.Wit']);

    expect(SetupDraft::buildTarget())->toBeNull();
});

it('clears a stored target when the whole target is unset again', function (): void {
    SetupDraft::write(['scenario' => 'ura_finale', 'build_target' => draftTargetPayload()]);

    $stats = array_values((array) config('scenarios.stat_order'));

    $this->put(route('career.target.store'), [
        'purpose' => null,
        'distance' => null,
        'surface' => null,
        'style' => null,
        'targets' => array_fill_keys($stats, null),
        'skill_priorities' => [],
    ])->assertRedirect(route('career.legacy'))->assertSessionHasNoErrors();

    expect(SetupDraft::buildTarget())->toBeNull();
});

it('refuses a stat above the draft ceiling and names the bound it enforced', function (): void {
    // URA Finale's Speed ceiling is 1,400 (1,200 base + 200): the same number the run-scoped write
    // enforces, because there is one rule set. Asserted from both sides so the rule cannot pass by
    // refusing everything or by accepting everything.
    SetupDraft::write(['scenario' => 'ura_finale']);

    $this->put(route('career.target.store'), draftTargetPayload(['targets' => [
        'Speed' => 1401, 'Stamina' => 800, 'Power' => 700, 'Guts' => 600, 'Wit' => 500,
    ]]))->assertSessionHasErrors(['targets.Speed' => 'Speed must be between 0 and 1400.']);

    expect(SetupDraft::buildTarget())->toBeNull();

    $this->put(route('career.target.store'), draftTargetPayload(['targets' => [
        'Speed' => 1400, 'Stamina' => 800, 'Power' => 700, 'Guts' => 600, 'Wit' => 500,
    ]]))->assertSessionHasNoErrors();

    // With no scenario chosen the ceiling is the base cap, and the refusal cites that number.
    SetupDraft::reset();

    $this->put(route('career.target.store'), draftTargetPayload(['targets' => [
        'Speed' => 1201, 'Stamina' => 800, 'Power' => 700, 'Guts' => 600, 'Wit' => 500,
    ]]))->assertSessionHasErrors(['targets.Speed' => 'Speed must be between 0 and 1200.']);
});

it('refuses a value vocabulary the payload does not store', function (): void {
    // The design target names a fifth purpose this tool does not record, and a hand-made POST
    // cannot widen the vocabulary past `BuildPurpose`'s four cases.
    $this->put(route('career.target.store'), draftTargetPayload(['purpose' => 'Competitive Build']))
        ->assertSessionHasErrors('purpose');

    $this->put(route('career.target.store'), draftTargetPayload(['distance' => 'Marathon']))
        ->assertSessionHasErrors('distance');

    $this->put(route('career.target.store'), draftTargetPayload(['surface' => 'Dirt Track']))
        ->assertSessionHasErrors('surface');

    $this->put(route('career.target.store'), draftTargetPayload(['style' => 'Betweener']))
        ->assertSessionHasErrors('style');

    expect(SetupDraft::buildTarget())->toBeNull();
});

it('refuses a target that is not the five stats', function (): void {
    // A sixth stat is refused by the key restriction, and a missing one is named rather than
    // reported against the whole map.
    $this->put(route('career.target.store'), draftTargetPayload([
        'targets' => ['Speed' => 900, 'Stamina' => 800, 'Power' => 700, 'Guts' => 600, 'Wit' => 500, 'Extra' => 1],
    ]))->assertSessionHasErrors('targets');

    $this->put(route('career.target.store'), draftTargetPayload([
        'targets' => ['Speed' => 900, 'Stamina' => 800, 'Power' => 700, 'Guts' => 600],
    ]))->assertSessionHasErrors('targets.Wit');

    expect(SetupDraft::buildTarget())->toBeNull();
});

it('leaves the run-scoped build target write exactly as it was', function (): void {
    // C1's boundary is untouched by the draft path: the same rule set resolves the clamp against
    // the run on `runs.build-target.update`, and `payload()` still writes the whole object.
    $run = TrainingRun::factory()->create(['scenario' => 'ura_finale']);

    $this->put(route('runs.build-target.update', $run), draftTargetPayload())
        ->assertRedirect(route('runs.cockpit', $run));

    expect($run->fresh()->buildTarget()?->toArray())->toBe(draftTargetPayload());
});

it('keeps the three trust glyphs in ProvenanceMark alone', function (): void {
    // Retitled with the contract it asserts. Plan 1.7 moved the render from `ProvenanceBadge` to
    // `ProvenanceMark` and made `confirmed` mark-free: a figure the tool is sure of does not need a
    // badge, so only the three exception states carry a glyph. `ProvenanceBadge` is now a thin alias,
    // which is why reading its source for glyphs could never pass again. The test was authored
    // against the four-glyph badge in `17b793a` and the contract changed underneath it.
    $mark = 'resources/js/components/ProvenanceMark.vue';
    $markSource = (string) file_get_contents(base_path($mark));

    // Each glyph as the map's own value, not merely "the character appears somewhere in the file":
    // `?` in particular is a ternary on two neighbouring lines of the same component, so a plain
    // `toContain('?')` passes even when the glyph has been removed. Asserting the map entry makes the
    // test able to fail, which is the point of a glyph test.
    foreach (["glyph: '∑'", "glyph: '~'", "glyph: '?'"] as $entry) {
        expect($markSource)->toContain($entry);
    }

    $others = [];

    // Help.vue documents the Calculated provenance mark, which IS the ∑ glyph. Excluded because the
    // glyph is the subject of the prose there, not an accidental character. The exclusion is
    // file-scoped: a ∑ in any other file still fails this sweep. Owner: Slice 11.2 (Help). Filed here
    // because the sweep lives here and Slice 11.2 is foreign — the exclusion is a scoped allowlist
    // plus this rationale, not a fix to Help.vue.
    $helpGlossary = 'resources/js/pages/Help.vue';

    $walk = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(base_path('resources/js'), FilesystemIterator::SKIP_DOTS),
    );

    foreach ($walk as $file) {
        // Relative, forward-slashed, taken by offset: `str_replace` on both needles at once would
        // rewrite the separators first and leave the absolute prefix standing, which is how an
        // exclusion keyed on the mark's own path silently stops excluding it.
        $path = str_replace('\\', '/', mb_substr($file->getPathname(), mb_strlen(base_path()) + 1));

        if (preg_match('/(\.vue|\.ts)$/', $file->getFilename()) !== 1 || $path === $mark || $path === $helpGlossary) {
            continue;
        }

        $source = (string) file_get_contents($file->getPathname());

        // Only `∑` is sweepable as a literal. `~` is a documented brief quote in two Legacy comments
        // and a common operator, and `?` is a ternary everywhere, so a raw sweep for either proves
        // nothing about duplication; requiring `∑` alone still catches a second copy of the marks.
        if (str_contains($source, '∑')) {
            $others[] = "{$path} carries ∑";
        }
    }

    expect($others)->toBe([]);
});

it('keeps every scenario name and target vocabulary out of the step-3 components', function (): void {
    // `config/scenarios.php` is the only source of scenario names in the layout path (AGENTS.md §7,
    // D-240, gate G-33), and the vocabularies ship from the controller so the page cannot drift
    // from `BuildTargetPayload`'s constants. The files that could carry either are the two SFCs
    // this slice adds.
    // The live component, not the alias: `de7dccb6` moved the trust mark out of
    // `ProvenanceBadge` (now a thin alias) into `ProvenanceMark`, and a scan of the alias proves
    // nothing about the vocabulary the live one holds.
    $sources = [
        'resources/js/pages/Career/BuildTarget.vue',
        'resources/js/components/ProvenanceMark.vue',
    ];

    $scenarioNames = array_map(
        static fn (array $definition): string => (string) $definition['label'],
        array_values((array) config('scenarios.scenarios')),
    );

    $vocabulary = array_merge(
        BuildTargetPayload::DISTANCE_BANDS,
        BuildTargetPayload::SURFACES,
        BuildTargetPayload::STYLES,
        array_map(static fn (mixed $order): string => (string) $order, (array) config('scenarios.stat_order')),
        array_map(static fn (BuildPurpose $case): string => $case->label(), BuildPurpose::cases()),
    );

    // Word-boundary matching, not a substring: one stat's name is a substring of ordinary JS
    // (`startsWith`), so `str_contains` would flag any page that mentions it. A quoted or standalone
    // value still matches, which is the shape a hardcoded option would take.
    $repeats = static fn (string $source, string $value): bool => preg_match(
        '/\b'.preg_quote($value, '/').'\b/',
        $source,
    ) === 1;

    foreach ($sources as $path) {
        $source = (string) file_get_contents(base_path($path));

        /*
         * The wireframe's own prose, subtracted before the scan.
         *
         * `career-target.html` titles one card "Stamina floor" and asks for the distance "before
         * recommending a Medium or Long race"; the 2026-10-27 parity audit made the page print both
         * sentences verbatim. They name a stat and two bands as English, not as option values, and the
         * gate's subject is the option values: a hardcoded list is what drifts from `BuildTargetPayload`.
         * Everything else in the file stays checked — the radios take their band names from
         * `props.distanceBands` and their sentences from `props.distanceBandNotes`.
         */
        $source = str_replace(
            [
                'Stamina floor',
                'What the advisor checks before recommending a Medium or Long race.',
            ],
            '',
            $source,
        );

        $violations = array_values(array_filter(
            $scenarioNames,
            static fn (string $name): bool => $repeats($source, $name),
        ));

        foreach (array_keys((array) config('scenarios.scenarios')) as $key) {
            if ($repeats($source, (string) $key)) {
                $violations[] = (string) $key;
            }
        }

        foreach ($vocabulary as $value) {
            if ($repeats($source, $value)) {
                $violations[] = $value;
            }
        }

        // Collected rather than asserted per value with a message argument: Pest 4's `toContain` is
        // variadic, so a trailing message would be read as a second needle and a negated assertion
        // would pass whatever the file held.
        expect($violations)->toBe([], "{$path} repeats: ".implode(', ', $violations));
    }
});

it('reports the run-scoped empty target write as left unset, not saved (D05)', function (): void {
    // The same shared request rule serves the run-scoped write; an intentionally unset target there
    // too must not answer "Build target saved.".
    $run = TrainingRun::factory()->create(['scenario' => 'ura_finale']);
    $stats = array_values((array) config('scenarios.stat_order'));

    $this->put(route('runs.build-target.update', $run), [
        'purpose' => null,
        'distance' => null,
        'surface' => null,
        'style' => null,
        'targets' => array_fill_keys($stats, null),
        'skill_priorities' => [],
    ])->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'Build target left unset.');

    expect($run->fresh()->buildTarget())->toBeNull();

    $this->put(route('runs.build-target.update', $run), draftTargetPayload())
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'Build target saved.');

    expect($run->fresh()->buildTarget()?->toArray())->toBe(draftTargetPayload());
});
