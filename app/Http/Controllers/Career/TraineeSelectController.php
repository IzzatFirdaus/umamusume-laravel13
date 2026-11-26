<?php

declare(strict_types=1);

namespace App\Http\Controllers\Career;

use App\Enums\ReleaseStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Career\StoreTraineeRequest;
use App\Http\Requests\Career\TraineeSearchRequest;
use App\Models\CharacterCard;
use App\Models\Skill;
use App\Models\SupportCard;
use App\Models\Umamusume;
use App\Services\Career\SetupDraft;
use App\Services\DataPipeline\ArtworkMirror;
use App\Services\PageSize;
use App\Support\FormCount;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Trainee Selection, `SCREEN-003` (PRD FR-A-1, `ADR-0020` §1). Step 2 of the setup wizard.
 *
 * **Reads the catalog, writes the session draft, creates nothing.** The choice goes through `SetupDraft`
 * exactly as the scenario choice does, so no run row appears before Preflight: an `Active` run made here
 * would surface as a phantom career on SCR-CAR-001 and as a phantom inheritance target in SCR-CAR-006,
 * which is the reasoning `SetupDraft`'s own docblock carries. `store()` redirects back to this step so the
 * pressed state on the next render is read from stored data, not from what the client still holds.
 *
 * **Every filter is a real column, and the two brief filters that are not are named below.**
 * `TraineeSearchRequest::FACETS` maps Surface, Distance and Running style onto the ten
 * `umamusume.aptitude_*` columns, and the letter domain comes from
 * `GametoraCharacterParser.php:143` (`preg_match('/^[SABCDEFG]$/')`), which is why `S` is offered although
 * the seeded roster peaks at `A`: the parser can write it. Omitted, with their citations:
 *
 * - **Growth rate.** No column on any table holds one. `docs/research-scratch/GOVERNANCE.md:600` defers
 *   `growth_rates` ("No column added now"), and `docs/research-scratch/DESIGN-CORPUS.md:727-728` forbids
 *   the figure on a rendered surface ("no effect magnitude, level, rarity or growth rate may appear …
 *   since the tool holds none of those"). The brief's card mock prints "Speed +20%"; there is no such datum.
 * - **Scenario suitability.** No table holds it. `config/scenarios.php`'s `scenario_links` is a
 *   per-scenario *cast list*, not a ranking: URA's one entry names a staff member who has no `umamusume`
 *   row, and Trackblazer's list is empty with a note saying so. Reading a cast list as suitability would
 *   turn a listing into a judgement this repository holds no source for.
 *
 * **Not cached** (`AGENTS.md` §8: trainer-data reads are never cached), and the catalog counter is not
 * this screen's to borrow: a wizard list has no promotion version to invalidate against. N+1 is handled by
 * eager loading the card tree once per page instead.
 */
class TraineeSelectController extends Controller
{
    /**
     * The ten aptitude axes in `ADR-0004`'s element order, each carrying the family it belongs to.
     * The roster card's disclosure split is server knowledge, and `sortKeys` derives from this one
     * list so the label map cannot drift between the filter bar and the cards.
     */
    private const APTITUDE_AXES = [
        ['value' => 'turf', 'label' => 'Turf', 'axis' => 'surface'],
        ['value' => 'dirt', 'label' => 'Dirt', 'axis' => 'surface'],
        ['value' => 'sprint', 'label' => 'Sprint', 'axis' => 'distance'],
        ['value' => 'mile', 'label' => 'Mile', 'axis' => 'distance'],
        ['value' => 'medium', 'label' => 'Medium', 'axis' => 'distance'],
        ['value' => 'long', 'label' => 'Long', 'axis' => 'distance'],
        ['value' => 'front_runner', 'label' => 'Front runner', 'axis' => 'style'],
        ['value' => 'pace_chaser', 'label' => 'Pace Chaser', 'axis' => 'style'],
        ['value' => 'late_surger', 'label' => 'Late surger', 'axis' => 'style'],
        ['value' => 'end_closer', 'label' => 'End closer', 'axis' => 'style'],
    ];

    public function show(TraineeSearchRequest $request, ArtworkMirror $mirror): Response
    {
        SetupDraft::markVisited(2);
        $draft = SetupDraft::read();

        // Only rows a source document published. `external_ref` is the source's own character id and the
        // sentinel `StoreTraineeGoals` already reads; a trainee without one came from no document, so
        // offering her here would start a career on a row the engine never wrote.
        $query = Umamusume::query()
            ->where('release_status', ReleaseStatus::GlobalReleased->value)
            ->whereNotNull('external_ref')
            ->where('external_ref', '!=', '')
            ->with(['cards' => $this->cardScope()]);

        $this->applySearch($query, $request);
        $this->applyFacets($query, $request);
        $this->applySort($query, $request);

        // Six rows, and never more. This step is a picker, so the roster is read a page at a time and
        // the pager carries the rest; `?pageSize=` still honours a smaller ask, which is why the cap is
        // a `min` over the shared clamp rather than a second page-size constant.
        $perPage = min(6, PageSize::clamp($request->query('pageSize'), 6));

        $trainees = $query->paginate($perPage, ['*'], 'page')
            ->withQueryString()
            ->through(fn (Umamusume $umamusume): array => $this->row($umamusume, $mirror));

        /*
         * F-02: the lede says "N trainees are catalogued", and `$trainees->total()` is the FILTERED
         * paginator's total — so a search re-worded the catalogue's own size as the result count, and a
         * Trainer arriving on a filtered URL was told the catalogue held two trainees. The sentence
         * needs the catalogue's size, which no filtered query can answer, so it is counted here from
         * the same base the roster is built on: published rows only, and the filter deliberately NOT
         * applied.
         */
        $catalogueTotal = Umamusume::query()
            ->where('release_status', ReleaseStatus::GlobalReleased->value)
            ->whereNotNull('external_ref')
            ->where('external_ref', '!=', '')
            ->count();

        return Inertia::render('Career/TraineeSelect', [
            'visited' => SetupDraft::visited(),
            'choices' => SetupDraft::summary(),
            'saved' => SetupDraft::saved(),
            'trainees' => $trainees,
            // F-02: the catalogue's own size, unfiltered, so the lede's "N trainees are catalogued"
            // states a catalogue figure rather than the filtered result count.
            'catalogueTotal' => $catalogueTotal,
            'selected' => $draft['umamusume_id'],
            // The form the draft already names, so a Trainer who returns to this step sees the choice they
            // made rather than a picker reset to the debut form (the same read-back rule as `selected`).
            'selectedCard' => SetupDraft::characterCardId(),
            // The stored trainee's name, sent with the selection rather than looked up in the roster.
            // The list is paginated and filtered, so the chosen trainee is frequently not on the page
            // shown, and reading her name from that list answered `N/A` beside a flash that said she
            // was set (D5).
            'selectedName' => $draft['umamusume_id'] === null
                ? null
                : Umamusume::query()->whereKey($draft['umamusume_id'])->value('name'),
            // The chosen trainee as the roster renders her, so the echo card can picture her and offer her
            // forms even when the page shown is filtered or paginated past her. `row()` is the one builder,
            // so the echo card and the roster card cannot disagree about the portrait or the form order.
            'selectedTrainee' => $this->selectedTrainee($draft['umamusume_id'], $mirror),
            // The wizard carries the scenario forward instead of asking again, so the step names it. The
            // label comes from `SetupDraft`, which reads `config/scenarios.php`, so no scenario name is
            // written into this page or this controller (D-240, gate G-33).
            'scenarioLabel' => SetupDraft::scenarioLabel(),
            'scenarioPending' => $draft['scenario'] === null,
            // Fresh install (UX-23): the empty roster's recovery depends on why it is empty, so the
            // page reads the same loaded flag the Dashboard composes - one owner for the read, and
            // `Skill::exists()`/`SupportCard::exists()` are the catalogue's own truth here too.
            'catalogueLoaded' => Umamusume::query()->whereNotNull('external_ref')->exists()
                && Skill::exists()
                && SupportCard::exists(),
            'filters' => [
                'search' => $request->validated('search'),
                'surface' => $request->validated('surface'),
                'distance' => $request->validated('distance'),
                'style' => $request->validated('style'),
            ],
            'sortBy' => $request->sortKey(),
            'direction' => $request->input('direction') === 'desc' ? 'desc' : 'asc',
            // The facet vocabulary the filter form offers, sent rather than typed into the page so the
            // column groups and the letter domain have exactly one owner: `TraineeSearchRequest`.
            'facets' => [
                ['param' => 'surface', 'label' => 'Surface', 'letters' => TraineeSearchRequest::LETTERS],
                ['param' => 'distance', 'label' => 'Distance', 'letters' => TraineeSearchRequest::LETTERS],
                ['param' => 'style', 'label' => 'Running style', 'letters' => TraineeSearchRequest::LETTERS],
            ],
            'aptitudeAxes' => self::APTITUDE_AXES,
            'sortKeys' => [['value' => 'name', 'label' => 'Name'], ...array_map(
                static fn (array $axis): array => ['value' => $axis['value'], 'label' => $axis['label']],
                self::APTITUDE_AXES,
            )],
            // The step's read and write URLs, supplied server-side the way CareerLayout.vue:11 and
            // UnityCupEditor.vue:20 already receive URLs. No Ziggy dependency is introduced.
            'action' => route('career.trainee.store'),
            'rosterUrl' => route('career.trainee'),
            // The two other doors on this step. They were literals in the page, which is the one place on
            // the screen a route rename would not survive: the head band's back door and the selected
            // card's profile link now resolve here, where the route table is the only owner.
            'scenarioUrl' => route('career.scenario'),
            'profileUrl' => $draft['umamusume_id'] === null
                ? null
                // The route binds `{umamusume}` by slug (`Umamusume::getRouteKeyName()`), so a URL
                // built from the draft's id resolves to a 404. Look the row up and name its slug.
                : route('career.trainee.profile', [
                    'umamusume' => Umamusume::whereKey($draft['umamusume_id'])->value('slug') ?? $draft['umamusume_id'],
                ]),
        ]);
    }

    /**
     * Writes the trainee to the draft and returns to this step, so the selection the Trainer sees is the
     * stored one. Mirrors `ScenarioSelectController::store()`.
     */
    public function store(StoreTraineeRequest $request): RedirectResponse
    {
        $traineeId = $request->validated('umamusume_id');
        $cardId = $request->validated('character_card_id');

        // A present-and-null id is the deliberate clear of this step. The keys are still written, because
        // `SetupDraft::traineeRecorded()` reads their presence, and the nulls go through untouched: the
        // `(int)` cast below would turn a clear into trainee 0.
        if ($traineeId === null) {
            SetupDraft::write(['umamusume_id' => null, 'character_card_id' => null]);

            return redirect()->route('career.trainee', $this->filterQuery($request))->with('status', 'Trainee cleared.');
        }

        // The form travels with the trainee it belongs to, so re-picking a trainee without naming a form
        // clears the previous choice rather than leaving a card from the old one on the draft (R3-06).
        SetupDraft::write([
            'umamusume_id' => (int) $traineeId,
            'character_card_id' => $cardId === null ? null : (int) $cardId,
        ]);

        // "Chosen", not "Selected", because the state word on the card is the one the wizard's own
        // vocabulary uses, and the message names the trainee rather than an id.
        $trainee = Umamusume::find((int) $traineeId);
        $status = $trainee === null ? 'Trainee set.' : "Trainee set: {$trainee->name}.";

        // The profile read screen is part of step 2, so its own primary advances to step 3 rather
        // than returning to the roster. Every other caller (a roster card click, the catalog carry)
        // keeps the read-back redirect, where the stored choice is what the screen states.
        if ($request->validated('next') === 'target') {
            return redirect()->route('career.target')->with('status', $status);
        }

        return redirect()
            ->route('career.trainee', $this->filterQuery($request))
            ->with('status', $status);
    }

    /**
     * The picker's own filter, carried through the write's redirect (R4-23).
     *
     * Selecting a trainee used to send the Trainer back to the bare picker route, discarding the search
     * and sort they had narrowed the roster with and reloading all 67 rows. The three keys are the ones
     * the picker's GET states; empty and absent values are dropped so a clear still lands on the bare
     * route.
     *
     * @return array<string, string>
     */
    private function filterQuery(Request $request): array
    {
        /** @var array<string, string|null> $query */
        $query = $request->only(['search', 'sortBy', 'direction', 'surface', 'distance', 'style']);

        return array_filter($query, static fn (?string $value): bool => $value !== null && $value !== '');
    }

    /**
     * The catalog detail's "New run" action (plan Slice 4.3): the trainee the Trainer was reading
     * enters the draft and the wizard opens at its first step, so the flow stays scenario first. The
     * route's own binding is the whole validation — the carry's only input is the trainee, resolved
     * or 404ed — and the write is the one `store()` makes, creating nothing: the run is born at
     * Preflight (`SetupDraft`'s contract).
     */
    public function carry(Umamusume $umamusume): RedirectResponse
    {
        SetupDraft::write([
            'umamusume_id' => $umamusume->id,
            // A carry names no costume form, so a previous pick's card is cleared with it (the same
            // R3-06 rule `store()` applies: the form travels with the trainee it belongs to).
            'character_card_id' => null,
        ]);

        return redirect()
            ->route('career.scenario')
            ->with('status', "Trainee set: {$umamusume->name}.");
    }

    /**
     * The chosen trainee as the roster renders her, or null before a pick.
     *
     * `row()` is called rather than a second shape being built here, so the echo card at the top of the
     * step and the roster card below it cannot disagree about the portrait or the form order. The lookup
     * is by key and ignores the page's own filters: a Trainer who filters the roster away from her still
     * sees the pick she made (the D5 rule that `selectedName` already carries, widened to the frame and
     * the form list).
     *
     * @return array<string, mixed>|null
     */
    private function selectedTrainee(?int $umamusumeId, ArtworkMirror $mirror): ?array
    {
        if ($umamusumeId === null) {
            return null;
        }

        $umamusume = Umamusume::query()
            ->whereKey($umamusumeId)
            ->with(['cards' => $this->cardScope()])
            ->first();

        return $umamusume === null ? null : $this->row($umamusume, $mirror);
    }

    /**
     * One row of the roster list. Every value is read off a column; nothing here is inferred.
     *
     * Rarity is printed **per costume form** and never as one trainee fact, because there is no
     * trainee-level rarity column to read: `character_cards.rarity` is the only rarity in the schema, and
     * an aggregate over it (a "max rarity" badge) would state a trainee property the data does not carry.
     * The aptitude letters are the trainee's own ten columns and appear once, not per form (ADR-0008).
     *
     * @return array<string, mixed>
     */
    private function row(Umamusume $umamusume, ArtworkMirror $mirror): array
    {
        /** @var Collection<int, CharacterCard> $cards */
        $cards = $umamusume->cards;

        // The frame is identity, and identity is the debut form (`DESIGN.md` §4.7, `ADR-0021`); the
        // `?? first()` branch is the same fallback the catalog list uses, so the two screens cannot
        // disagree about which form a trainee is pictured by.
        $headerCard = $cards->first(static fn (CharacterCard $card): bool => $card->is_debut_form)
            ?? $cards->first();

        return [
            'id' => $umamusume->id,
            'slug' => $umamusume->slug,
            'name' => $umamusume->name,
            'name_ja' => $umamusume->name_ja,
            'release_status_label' => $umamusume->release_status->label(),
            'form_count' => $cards->count(),
            // R7-02 (b3): the count says what it counts. This surface filters to forms with a Global
            // release date, so "2 forms" read as a total when it was a scope. See `FormCount::label()`.
            'form_count_label' => FormCount::label($cards),
            'artworkURL' => $headerCard === null
                ? null
                : $mirror->url('card_portrait', (int) $headerCard->card_id),
            'aptitudes' => $this->aptitudes($umamusume),
            'forms' => $cards->map(static fn (CharacterCard $card): array => [
                'id' => $card->id,
                'title' => $card->title,
                'rarity_label' => $card->rarity->label(),
                'rarity_stars' => $card->rarity->stars(),
                'rarity_word' => $card->rarity->word(),
                'is_debut_form' => $card->is_debut_form,
            ])->values()->all(),
        ];
    }

    /**
     * The trainee's ten aptitude letters, or null when the source published none.
     *
     * `aptitude_turf` is the sentinel, the same one `CatalogController::aptitudes()` reads: the parser
     * writes all ten columns or none, so a null there means the whole set is absent and the page states
     * that in words rather than drawing an empty grid (D-220).
     *
     * @return array<string, string>|null
     */
    private function aptitudes(Umamusume $umamusume): ?array
    {
        if ($umamusume->aptitude_turf === null) {
            return null;
        }

        return [
            'turf' => $umamusume->aptitude_turf,
            'dirt' => $umamusume->aptitude_dirt,
            'sprint' => $umamusume->aptitude_sprint,
            'mile' => $umamusume->aptitude_mile,
            'medium' => $umamusume->aptitude_medium,
            'long' => $umamusume->aptitude_long,
            'front_runner' => $umamusume->aptitude_front_runner,
            'pace_chaser' => $umamusume->aptitude_pace_chaser,
            'late_surger' => $umamusume->aptitude_late_surger,
            'end_closer' => $umamusume->aptitude_end_closer,
        ];
    }

    /**
     * Name or slug substring. `match_key` is the catalog's normalized search column and would be the
     * tidier read, but the brief's Character filter is stated on the display name, and a Trainer typing
     * "teio" expects the name they can see.
     *
     * The `addcslashes()` is load-bearing, and copied from `CatalogController::index()`: `normalize()`
     * and LIKE both leave `%` and `_` alone, so without the escape a Trainer typing `%` gets a wildcard
     * and the whole roster back, which reads as a filter that matched everything.
     *
     * @param  Builder<Umamusume>  $query
     */
    private function applySearch(Builder $query, TraineeSearchRequest $request): void
    {
        $search = $request->validated('search');

        if (! is_string($search) || $search === '') {
            return;
        }

        $like = '%'.addcslashes($search, '%_\\').'%';

        $query->where(static fn (Builder $sub): Builder => $sub
            ->where('name', 'like', $like)
            ->orWhere('slug', 'like', $like));
    }

    /**
     * The three aptitude facets. A trainee matches a facet when **any** column in that facet's group
     * holds the letter, so `distance=A` asks "A on some distance" and leaves the reading of which one to
     * the row's own grid. The column list comes from `TraineeSearchRequest::FACETS`, so the request that
     * validates the letter and the query that filters on it cannot disagree about which columns a facet
     * owns.
     *
     * The OR is written per column rather than as `whereIn($columns, …)`, because a multi-column
     * `whereIn` compiles to a tuple `IN`, which SQLite does not support: passing the column group to it
     * asks for `(aptitude_turf, aptitude_dirt) IN (('A'))`, not for either column equalling the letter.
     *
     * @param  Builder<Umamusume>  $query
     */
    private function applyFacets(Builder $query, TraineeSearchRequest $request): void
    {
        foreach (TraineeSearchRequest::FACETS as $param => $columns) {
            $letter = $request->validated($param);

            if (! is_string($letter)) {
                continue;
            }

            $query->where(static function (Builder $sub) use ($columns, $letter): void {
                foreach ($columns as $column) {
                    $sub->orWhere($column, $letter);
                }
            });
        }
    }

    /**
     * The allowlisted sort. `TraineeSearchRequest::SORTS` is the only set of column names that can reach
     * `orderBy()`, which is what makes degrading an unknown key safe rather than merely quiet: the key
     * never becomes SQL.
     *
     * An aptitude sort is **not** an alphabetical sort. The letters run S (best) through G (worst), and
     * ASCII order would put A first and leave S at the end, so ordering `aptitude_long` directly would
     * present a G trainee as the best long-distance choice in the list. The rank expression below is the
     * fix, and it is one expression rather than a per-column case because the seven letters are one
     * domain. A trainee with no letter in the column ranks last, which is the honest position for an
     * unpublished aptitude.
     *
     * @param  Builder<Umamusume>  $query
     */
    private function applySort(Builder $query, TraineeSearchRequest $request): void
    {
        $column = $request->sortColumn() ?? TraineeSearchRequest::SORTS[TraineeSearchRequest::DEFAULT_SORT];
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        if ($column === 'name') {
            $query->orderBy('name', $direction);
        } else {
            $query->orderByRaw($this->rankExpression($column).' '.$direction);
            // The name is the tiebreak, and it is always needed: 67 trainees share seven letters, so a
            // sort on one column without a deterministic tie moves a trainee across a page boundary
            // between two loads of the same data (KI-41's shape).
            $query->orderBy('name');
        }

        $query->orderBy('id');
    }

    /**
     * Raw SQL ranking a letter column best-to-worst, so `ORDER BY` follows the client's scale instead of
     * the alphabet's.
     *
     * `$column` is interpolated because SQL takes identifiers where a placeholder cannot go. It is a
     * value out of `TraineeSearchRequest::SORTS`, never request input, and there is no binding to speak
     * of; the same shape and the same reasoning as `CatalogController::normalizedColumn()`.
     */
    private function rankExpression(string $column): string
    {
        $ranked = '';

        foreach (TraineeSearchRequest::LETTERS as $index => $letter) {
            $ranked .= " when '{$letter}' then {$index}";
        }

        // The fallthrough is the null case: no letter published ranks past every letter that is.
        return "case {$column}{$ranked} else 99 end";
    }

    /**
     * Which costume forms a row shows, in the catalog's own order: debut first, then the Global release
     * date, then the source's card id as the tiebreak two same-dated forms need to keep a page
     * repeatable.
     *
     * `CatalogController::cardScope()` owns that ordering and is `private`, so this is the same rule
     * restated rather than the same code called; unlike its version there is no `show_unconfirmed` lever
     * here, because a wizard step that let a Trainer start a career on a form no second source has
     * confirmed would be a second opinion on disclosure the catalog already owns.
     *
     * @return Closure(Relation<*, *, *>): mixed
     */
    private function cardScope(): Closure
    {
        return static function (Relation $cards): void {
            $cards->where('unconfirmed', false)
                ->whereNotNull('global_release_date')
                ->orderBy('is_debut_form', 'desc')
                ->orderBy('global_release_date')
                ->orderBy('card_id');
        };
    }
}
