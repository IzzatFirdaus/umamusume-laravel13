<?php

declare(strict_types=1);

use App\Enums\ReleaseStatus;
use App\Http\Requests\CatalogSearchRequest;
use App\Models\Skill;
use App\Models\SupportCard;
use App\Models\Umamusume;
use App\Services\PageSize;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * SCREEN_SPEC.md §7-9: three filter surfaces, two contracts. The catalog answered an unknown
 * `status` with the GlobalReleased default and no signal; skills and support cards refused theirs
 * and redirected. `pageSize` was clamped 1..100 on two surfaces and a fixed 25 on the third.
 *
 * ADR-0018 picks one contract: a facet value outside the accepted set is refused and lands on the
 * canonical route, and a page size is honoured and clamped, never refused. These cases are the
 * contract, stated once for all three surfaces, because the failure mode of a shared rule is a
 * surface drifting back to its old local behaviour while its own tests still pass.
 */

it('clamps every page size into the one window', function (mixed $raw, int $expected): void {
    expect(PageSize::clamp($raw))->toBe($expected);
})->with([
    'absent is the default' => [null, 25],
    'blank is the floor, as it was on both surfaces' => ['', 1],
    'non numeric is the floor' => ['banana', 1],
    'zero is the floor' => [0, 1],
    'negative is the floor' => ['-4', 1],
    'in range passes through' => ['3', 3],
    'above the ceiling is the ceiling' => ['500', 100],
    'the ceiling itself passes' => ['100', 100],
]);

it('refuses an unknown catalog status and lands on the canonical catalog', function (): void {
    Umamusume::factory()->create(['release_status' => ReleaseStatus::GlobalReleased]);

    $this->get('/umamusume?status=Bogus')
        ->assertRedirect(route('catalog.index'))
        ->assertSessionHasErrors('status');

    $this->followingRedirects()->get('/umamusume?status=Bogus')
        ->assertOk()
        // The field-naming copy is client-rendered now; the server contract is the error on the page.
        ->assertInertia(fn (Assert $page) => $page->has('errors.status'));
});

it('still accepts every status the picker offers, including the unfiltered token', function (string $status): void {
    $this->get("/umamusume?status={$status}")->assertOk()->assertSessionHasNoErrors();
})->with(['all', 'GlobalReleased', 'GlobalAnnounced', 'JapanOnly']);

it('treats an empty status as no filter chosen rather than a bad value', function (): void {
    $this->get('/umamusume?status=')
        ->assertOk()
        ->assertSessionHasNoErrors();
});

/*
 * The three aptitude facets (R6). ADR-0018's contract, per facet: an unknown value is REFUSED and the
 * refusal lands on the canonical catalog URL, with the field error beside the picker that caused it.
 *
 * The vocabulary is read off the request's own constants rather than restated here, which is the
 * ADR's own requirement — the list a test asserts against must be the list the rule validates with,
 * or the two drift and the test starts pinning yesterday's columns.
 */
it('refuses an unknown catalog surface and lands on the canonical catalog', function (): void {
    $this->get('/umamusume?surface=Bogus')
        ->assertRedirect(route('catalog.index'))
        ->assertSessionHasErrors('surface');
});

it('refuses an unknown catalog distance and lands on the canonical catalog', function (): void {
    $this->get('/umamusume?distance=Bogus')
        ->assertRedirect(route('catalog.index'))
        ->assertSessionHasErrors('distance');
});

it('refuses an unknown catalog running style and lands on the canonical catalog', function (): void {
    $this->get('/umamusume?style=Bogus')
        ->assertRedirect(route('catalog.index'))
        ->assertSessionHasErrors('style');
});

it('accepts every aptitude value the catalog picker offers', function (string $facet, string $value): void {
    $this->get("/umamusume?{$facet}={$value}")
        ->assertOk()
        ->assertSessionHasNoErrors();
})->with([
    ...array_map(static fn (string $value): array => ['surface', $value], CatalogSearchRequest::SURFACES),
    ...array_map(static fn (string $value): array => ['distance', $value], CatalogSearchRequest::DISTANCES),
    ...array_map(static fn (string $value): array => ['style', $value], CatalogSearchRequest::STYLES),
]);

it('treats an empty aptitude facet as no filter chosen', function (string $facet): void {
    $this->get("/umamusume?{$facet}=")
        ->assertOk()
        ->assertSessionHasNoErrors();
})->with(['surface', 'distance', 'style']);

it('refuses an unknown skill type and lands on the canonical skills screen', function (): void {
    $this->get('/skills?type=Debuff')
        ->assertRedirect(route('skills.index'))
        ->assertSessionHasErrors('type');
});

it('refuses an unknown support-card type and lands on the canonical card screen', function (): void {
    $this->get('/support-cards?type=turbo')
        ->assertRedirect(route('support-cards.index'))
        ->assertSessionHasErrors('type');
});

it('honours a page size on the surface that used to ignore it', function (): void {
    SupportCard::factory()->count(4)->create();

    /*
     * ADR-0018's rule, now actually implemented on this surface: `pageSize` is honoured and clamped to
     * 1..100, never refused and never snapped to the selector's {5, 25, 50, 100}.
     *
     * This case previously asserted the option-set narrowing — `3` resolving to `5` — and recorded in
     * its own comment that the narrowing contradicted the ADR, that `SupportCardPageTest` pinned it in
     * eight assertions, and that the conflict was filed rather than settled. It was settled on
     * 2026-11-05 in the ADR's favour: the only definitions of that narrowing were the gitignored
     * `.kilo/plans/` working notes, and `AGENTS.md` §2 ranks an accepted ADR above a slice plan.
     *
     * With four fixtures an ask of `3` and an ask of `5` are both satisfied by one page, so the size
     * itself is read off `cards.per_page` rather than the row count — otherwise this case would pass
     * under the narrowing it exists to exclude.
     */
    $this->get('/support-cards?pageSize=3')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('cards.data', 3)
            ->where('cards.per_page', 3));

    // The default stays where the deleted constant had it, so a filter nobody touched does not
    // change shape underneath SupportCardPageTest's own pagination case.
    $this->get('/support-cards')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('cards.per_page', 25));
});

it('keeps the catalog and skills page sizes on the same rule they already used', function (): void {
    Umamusume::factory()->count(3)->create();
    Skill::factory()->count(3)->create(['release_status' => 'GlobalReleased', 'name_is_client' => true]);

    $this->get('/umamusume?pageSize=2')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('umamusumes.per_page', 2));

    $this->get('/skills?pageSize=2')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('skills.per_page', 2));
});

/*
 * The roster's own default is six, and only its default (owner ask, 2026-10-30). ADR-0018's rule is
 * that a page size is honoured and clamped 1..100, never refused, and that the floor and ceiling are
 * the same on every surface; a surface may pass its own default, which is what `PageSize::clamp()`'s
 * second argument exists for. So the untouched page is six rows and `?pageSize=` still wins in both
 * directions — the case below would fail if a later session turned this into a `min(6, …)` cap, which
 * would silently break the contract on a pasted or restored URL.
 */
it('shows six roster rows a page by default and still honours a larger ask', function (): void {
    // `catalogue()` clears the factory's synthetic `is_fixture` default: the catalog query excludes
    // fixtures (`CatalogController::indexProps` `where('is_fixture', false)`), so rows created without
    // the state are correctly invisible here and the page would read zero of nine.
    Umamusume::factory()->count(9)->catalogue()->create(['release_status' => ReleaseStatus::GlobalReleased]);

    $this->get('/umamusume')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('umamusumes.data', 6)
            ->where('umamusumes.per_page', 6)
            // The count line still states the whole scope, not the page: six of nine.
            ->where('totalCount', 9));

    // The ceiling is ADR-0018's, untouched by the default above.
    $this->get('/umamusume?pageSize=100')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('umamusumes.data', 9)
            ->where('umamusumes.per_page', 100));
});
