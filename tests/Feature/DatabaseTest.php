<?php

declare(strict_types=1);

use App\Models\RaceCatalogSlot;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * SCREEN-023: Database hub and its eight reference-data areas (plan §8 D17; completed by
 * `SCR-SYS-008` to `010`).
 *
 * Three areas are the ported catalog surfaces: Trainees, Support Cards and Skills render the same
 * shared list components the originals use. Two are DB- and config-derived: Races from RaceCatalogSlot,
 * Scenarios from config/scenarios.php. Four are transcribed from `docs/UMAMUSUME_REFERENCE.md` into
 * `config/reference.php`: Events, Shop Items, Sparks, and the Races view's payout card, whose figures are
 * transcribed even though the table beside it is fetched. All read-only; no redirects, no forms.
 *
 * Slice 3.1: Config → badge index validation. Every `state` value in config/reference.php must be one
 * of the four ProvenanceBadge states: confirmed, calculated, estimated, unknown.
 */
it('renders the Database hub with links to the nine areas', function (): void {
    $this->get('/database')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Index')
            // Nine since 2026-10-22 (UX audit F-14): `GET /database/sources` was registered and served
            // and had no door, so the hub — the only index of Database screens — could not reach it.
            ->has('areas', 9)
            // The three areas that were once "Not in this build" are live destinations now, in the
            // brief's own order (Trainees, Support Cards, Skills, Races, Events, Scenarios, Shop
            // Items, Sparks), with Data sources appended last.
            ->where('areas.4.label', 'Events')
            ->where('areas.6.label', 'Shop Items')
            ->where('areas.7.label', 'Sparks')
            ->where('areas.8.label', 'Data sources')
            // Each door carries the source arm its own view states (Slice 3.2): the fetched catalog
            // tables, the config matrix, or the reference-guide transcriptions.
            ->where('areas.0.source', 'Fetched')
            ->where('areas.4.source', 'Transcribed')
            ->where('areas.5.source', 'Config')
            ->where('areas.8.source', 'Config'));
});

it('validates the config → badge index for reference views', function (): void {
    $config = config('reference');

    $validStates = ['confirmed', 'calculated', 'estimated', 'unknown'];

    // Events rows
    foreach ((array) ($config['events']['rows'] ?? []) as $row) {
        expect($validStates)->toContain($row['state'] ?? null);
    }

    // Shop Items rows
    foreach ((array) ($config['shop_items']['rows'] ?? []) as $row) {
        expect($validStates)->toContain($row['state'] ?? null);
    }

    // Sparks categories
    foreach ((array) ($config['sparks']['categories'] ?? []) as $category) {
        expect($validStates)->toContain($category['state'] ?? null);
    }
});

it('renders the Trainees area with the shared catalog list', function (): void {
    $this->get('/database/trainees')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Trainees')
            ->has('umamusumes')
            ->has('statuses')
            ->has('allStatusesLabel'));
});

it('renders the Supports area with the shared support-card list', function (): void {
    $this->get('/database/supports')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Supports')
            ->has('cards')
            ->has('rarityWords')
            ->has('availabilities'));
});

it('renders the Skills area with the shared skill list', function (): void {
    $this->get('/database/skills')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Skills')
            ->has('skills')
            ->has('types')
            ->has('totalCount'));
});

it('renders the Races offline state when the catalog is empty', function (): void {
    $this->get('/database/races')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Races')
            ->where('slots.data', [])
            ->where('slots.total', 0)
            ->where('totalCount', 0));
});

it('renders the Races table with N/A for unrecorded values when populated', function (): void {
    RaceCatalogSlot::factory()->debut()->create();
    RaceCatalogSlot::factory()->create();

    $this->get('/database/races')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Races')
            ->where('slots.total', 2)
            ->where('totalCount', 2)
            ->has('slots.data.0.title')
            ->has('slots.data.0.year_label')
            ->has('slots.data.0.tier')
            ->has('slots.data.0.turn')
            ->has('slots.data.0.distance')
            ->has('slots.data.0.distance_band')
            ->has('slots.data.0.surface')
            ->has('slots.data.0.fans_needed')
            ->has('slots.data.0.distance_band_conflict')
            ->has('slots.data.0.is_mandatory')
            ->has('slots.data.0.is_special_race'));
});

it('flags the 1,400 m band conflict server-side and not otherwise', function (): void {
    RaceCatalogSlot::factory()->create(['distance' => 1400, 'distance_band' => 'Sprint', 'scenario_key' => 'test-sprint', 'turn' => 91, 'slot_label' => 'Conflict Test Sprint']);
    RaceCatalogSlot::factory()->create(['distance' => 1600, 'distance_band' => 'Mile', 'scenario_key' => 'test-mile', 'turn' => 92, 'slot_label' => 'Conflict Test Mile']);

    $this->get('/database/races')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('slots.data.0.distance_band_conflict', true)
            ->where('slots.data.1.distance_band_conflict', false));
});

it('narrows the race calendar by the facets its own filter row offers', function (): void {
    // The wireframe draws Search, Grade, Surface and Distance over this table
    // (`database-races.html:72-77`), and each one reads a column the table already prints.
    RaceCatalogSlot::factory()->create(['title' => 'Hopeful Stakes', 'tier' => 'G1', 'surface' => 'Turf', 'distance_band' => 'Medium']);
    RaceCatalogSlot::factory()->create(['title' => 'Unicorn Stakes', 'tier' => 'G3', 'surface' => 'Dirt', 'distance_band' => 'Mile']);

    $this->get('/database/races?q=Hopeful')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('slots.total', 1)
            ->where('slots.data.0.title', 'Hopeful Stakes')
            // The facet is echoed so the picker paints the narrowing the Trainer chose.
            ->where('filters.q', 'Hopeful'));

    $this->get('/database/races?grade=G3')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('slots.data.0.title', 'Unicorn Stakes'));

    $this->get('/database/races?surface=Dirt&distance=Mile')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('slots.total', 1)->where('slots.data.0.title', 'Unicorn Stakes'));

    // `totalCount` stays the whole calendar: it is the table's size, not the answer's.
    $this->get('/database/races?grade=G3')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('totalCount', 2));
});

it('renders the Scenarios matrix with the config values and PARTIALLY DOCUMENTED badge', function (): void {
    $this->get('/database/scenarios')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Scenarios')
            ->has('baseCap')
            ->where('baseCap', 1200)
            ->has('verifiedAt')
            ->where('verifiedAt', '2026-11-02')
            // The matrix is the config's scenario list, read as it is (D-240): the count is its
            // size rather than a hardcoded four, so a registered entry is never silently dropped
            // from the reference screen and a removed one is not reported as present.
            ->has('scenarios', count((array) config('scenarios.scenarios')))
            ->where('scenarios.grand_masters.verified_at', '2026-12-11')
            ->where('hardCap', 2000)
            ->has('scenarios.unity_cup.key_mechanics', 3)
            ->has('scenarios.grand_masters.key_mechanics', 4)
            ->where('scenarios.ura_finale.key_mechanics', [])
            ->where('scenarios.unity_cup.verified_at', '2026-11-02')
            ->where('scenarios.ura_finale.label', 'URA Finale')
            ->where('scenarios.unity_cup.label', 'Unity Cup')
            ->where('scenarios.trackblazer.label', 'Trackblazer')
            ->where('scenarios.our_grand_concert.label', 'Our Grand Concert')
            ->where('scenarios.grand_masters.label', 'Grandmasters')
            ->where('scenarios.our_grand_concert.partially_documented', true)
            ->where('scenarios.ura_finale.caps.0.stat', 'Speed')
            ->where('scenarios.ura_finale.caps.0.bonus', 200)
            ->where('scenarios.ura_finale.caps.0.cap', 1400)
            ->where('scenarios.ura_finale.panels.0.enabled', true)
            ->where('scenarios.ura_finale.panels.0.label', 'Race calendar')
            ->where('scenarios.ura_finale.widgets.0.label', 'Turn'));
});

it('uses the same ordered and bounded caps as the Career when bonuses are sparse', function (): void {
    config(['scenarios.scenarios.unity_cup.cap_bonus' => ['Power' => 1000]]);

    $this->get('/database/scenarios')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('scenarios.unity_cup.caps', 5)
            ->where('scenarios.unity_cup.caps.0.stat', 'Speed')
            ->where('scenarios.unity_cup.caps.0.bonus', 0)
            ->where('scenarios.unity_cup.caps.0.cap', 1200)
            ->where('scenarios.unity_cup.caps.2.stat', 'Power')
            ->where('scenarios.unity_cup.caps.2.cap', 2000));
});

it('states the absence when no scenario matrix is configured', function (): void {
    // The page has no empty branch by accident: every block reads the matrix, so with an empty config
    // the caps card would print a two-column header over no rows. Reaching the branch needs
    // configuration, not a factory, so this is the only honest way to exercise it (ADR-0007).
    config(['scenarios.scenarios' => []]);

    $this->get('/database/scenarios')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Scenarios')
            ->has('scenarios', 0)
            ->where('scenarios', []));

    // The sentence is template-side and an Inertia Feature request never renders the Vue page
    // (`INERTIA_SSR_ENABLED=false`), so this pins the branch in the shipped source rather than claiming
    // a render the test cannot see. The browser pass reads the same file the payload drives.
    expect(str_contains(
        (string) file_get_contents(base_path('resources/js/pages/Database/Scenarios.vue')),
        'No scenario matrix is configured',
    ))->toBeTrue();
});

it('renders the Events reference view with the ten recurring types', function (): void {
    $this->get('/database/events')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Events')
            ->has('rows', 10)
            ->where('rows.0.name', 'Champions Meeting')
            ->where('rows.0.servers', ['JP', 'Global'])
            ->where('rows.0.state', 'confirmed')
            // The one row the guide marks unverified carries the `unknown` state, so the badge is
            // reachable from the payload rather than only in a comment.
            ->where('rows.5.name', 'Season pass')
            ->where('rows.5.state', 'unknown')
            ->has('recheck.url')
            ->has('recheck.text')
            // The provenance row names a dataset and a date; it no longer ships the guide's file path
            // (slice 2.2 moved that to /database/sources).
            ->where('source.section', 'Recurring event types')
            ->where('source.anchor', '2026-10-02')
            ->missing('source.doc')
            ->where('totalCount', 10));
});

it('ships the short cadence summary beside the observation, and null where no pattern was observed (S2.5)', function (): void {
    // The reference doc gives seven of the ten rows a one-word cadence summary. The payload carries it
    // through so the table can lead with the pattern and keep the long observation as the detail — but
    // only where the doc states one. The three rows whose evidence is a single window or no export at
    // all (Champions Meeting, Story event, the special event) must arrive as null rather than as an
    // invented pattern: a summary nobody transcribed is not a schedule.
    $this->get('/database/events')
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $rows = $page->toArray()['props']['rows'];
            $byName = collect($rows)->keyBy('name');

            // Transcribed summaries match the doc's own words.
            expect($byName['Legend Race']['cadence_summary'])->toBe('Monthly')
                ->and($byName['Masters Challenge']['cadence_summary'])->toBe('At least five weeks (observed)')
                ->and($byName['Story-unlock campaign']['cadence_summary'])->toBe('As long as paired debut Scout window');

            // And the honest absence: single-observation or exportless rows carry null, with the long
            // cadence text still present as the detail.
            expect($byName['Champions Meeting']['cadence_summary'])->toBeNull()
                ->and($byName['Story event']['cadence_summary'])->toBeNull()
                ->and($byName['Special event (Spark and item research)']['cadence_summary'])->toBeNull()
                ->and($byName['Special event (Spark and item research)']['cadence'])
                ->toContain('One observed window');
        });
});

it('renders the Shop Items view and reuses the scenario Pro Shop block rather than retyping it', function (): void {
    $this->get('/database/shop-items')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/ShopItems')
            ->has('rows', 10)
            ->where('rows.0.name', 'Alarm Clock')
            ->where('rows.0.spend_site', 'Career')
            ->where('rows.0.kind', 'consumable')
            // The two currency items the section describes in prose are carried as `currency`.
            ->where('rows.8.kind', 'currency')
            ->where('rows.9.name', 'Goddess Statue')
            // The scenario block is read from config/scenarios.php, not restated in reference.php.
            ->where('scenarioShop.label', 'Trackblazer')
            ->where('scenarioShop.rotation_turns', 6)
            ->has('scenarioShop.items', 19)
            ->where('scenarioShop.items.0.name', 'Speed Notepad')
            ->where('scenarioShop.items.0.cost', 10)
            ->where('totalCount', 10));
});

it('renders the Sparks view with six categories and the star-roll odds table', function (): void {
    $this->get('/database/sparks')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Sparks')
            ->has('categories', 6)
            ->where('categories.0.category', 'Stat')
            ->where('categories.0.global_name', 'Blue Sparks')
            ->where('categories.0.records', 5)
            ->where('categories.2.category', 'Unique skill')
            ->where('categories.2.records', 268)
            ->has('rollOdds', 3)
            ->where('rollOdds.0.band', 'Below 600')
            ->where('rollOdds.0.three_stars', '0%')
            ->has('rollOddsNote')
            ->where('totalCount', 6));
});

it('sums the Spark category counts to the guide total', function (): void {
    $this->get('/database/sparks')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('categories', function (Collection $categories): bool {
                // 5 + 10 + 268 + 452 + 37 + 34 = 806, the figure the reference guide §1.5.2 states.
                expect($categories->sum('records'))->toBe(806);

                return true;
            }));
});

it('renders the Data sources page with one row per dataset', function (): void {
    $this->get('/database/sources')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Database/Sources')
            ->has('fetched')
            ->has('transcribed')
            // The wireframe states the matrix's verification date beside the ledger
            // (`database-sources.html:74`), read from the one place it is recorded.
            ->where('matrixVerifiedAt', (string) config('scenarios.verified_at'))
            // A fetched dataset names its URL, never a repository path.
            ->where('fetched.0.name', 'gametora-characters')
            ->where('fetched.0.url', fn (string $url): bool => str_starts_with($url, 'https://'))
            ->where('fetched.0.fetched_at', null)
            // A transcribed dataset is named by its subject, not by a section number.
            ->where('transcribed', function (Collection $rows): bool {
                $names = $rows->pluck('name')->all();

                expect($names)->toContain('Recurring event types');
                expect($names)->toContain('Spark categories');
                // The races payout card names the dataset its figures came from, so the ledger has to
                // list that dataset or the card points at a row that does not exist.
                expect($names)->toContain('Race payouts by grade');
                expect(collect($names)->every(fn (string $n): bool => ! str_contains($n, '§')))->toBeTrue();

                return true;
            }));
});

it('ships the open conflict records with the shape bidirectional navigation needs (S2.1)', function (): void {
    // N6.3: the four conflicts travel as payload rows, not a Vue const, so the ledger's count tile and
    // any per-route link derive from the same list the backend owns. Every record carries a stable id
    // (the join key for a per-conflict deep link), the question, the competing claims, the open state,
    // and the routes the disagreement shows on. All four stay open by ruling: nothing here resolves one.
    $this->get('/database/sources')
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $conflicts = $page->toArray()['props']['conflicts'];

            expect($conflicts)->toHaveCount(4);

            foreach ($conflicts as $conflict) {
                expect($conflict['id'])->toStartWith('conflict-')
                    ->and($conflict['question'])->toBeString()
                    ->and($conflict['claims'])->toBeArray()
                    ->and(count($conflict['claims']))->toBeGreaterThanOrEqual(2)
                    ->and($conflict['state'])->toBe('open')
                    ->and($conflict['affected_routes'])->toBeArray();
            }

            // The two conflicts the ledger names as route-reaching carry the exact frontend paths.
            $byId = collect($conflicts)->keyBy('id');
            expect($byId['conflict-distance-band-1400m']['affected_routes'])->toContain('/database/races')
                ->and($byId['conflict-artisan-cleat-hammer-price']['affected_routes'])->toContain('/database/shop-items')
                // And no record claims a resolution the ruling has not made.
                ->and($byId['conflict-wit-training-failure']['state'])->toBe('open');
        });
});

it('carries each source\'s tier from the corpus\'s own classification (N6.5, ND-14(b))', function (): void {
    // The per-source tier owner ruling landed 2026-11-22: the weight class is the corpus's own
    // answer (UMAMUSUME_REFERENCE.md source list), recorded per config entry — GameTora data
    // export is Tier B, the official news index Tier S, the Game8 wikis Tier A. The conflict log
    // carries NO tier on purpose: its rows aggregate claims from sources of different weights, so
    // one tier on the record would misattribute them.
    $this->get('/database/sources')
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $page->component('Database/Sources');

            $props = $page->toArray()['props'];

            // Every fetched source is the GameTora export the corpus classes as Tier B.
            foreach ((array) $props['fetched'] as $row) {
                expect($row['tier'])->toBe('B');
            }

            // Transcribed datasets name their own recheck source's class.
            $transcribed = collect($props['transcribed'])->keyBy('name');
            expect($transcribed['Recurring event types']['tier'])->toBe('S')
                ->and($transcribed['Consumables, and where each is actually spent']['tier'])->toBe('A')
                ->and($transcribed['Spark categories']['tier'])->toBe('A')
                ->and($transcribed['Race payouts by grade']['tier'])->toBe('A');

            // The conflict log aggregates mixed-weight claims and ships no tier of its own.
            foreach ((array) $props['conflicts'] as $row) {
                expect($row)->not->toHaveKey('tier');
            }
        });
});

it('keeps the guide path off every reference view it used to ship on', function (): void {
    foreach (['/database/events', '/database/shop-items', '/database/sparks', '/database/races'] as $url) {
        $this->get($url)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->missing('source.doc'));
    }
});

it('round-trips the race list query through the detail breadcrumb (D15)', function (): void {
    $races = (string) file_get_contents(base_path('resources/js/pages/Database/Races.vue'));
    $detail = (string) file_get_contents(base_path('resources/js/pages/Database/RaceDetail.vue'));

    expect($races)->toContain('detailHrefWithOrigin(`/database/races/${id}`, page.url, \'/database/races\')')
        ->and($races)->toContain(':href="detailHref(slot.id)"')
        ->and($detail)->toContain("returnHref(page.url, ['/database/races'], '/database/races')")
        ->and($detail)->toContain("{ label: 'Races', href: racesHref }");
});
