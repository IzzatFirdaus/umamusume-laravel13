<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\ListVeterans;
use App\Actions\ShowVeteran;
use App\Http\Requests\VeteranCompareRequest;
use App\Http\Requests\VeteranSearchRequest;
use App\Models\TrainingRun;
use App\Models\Umamusume;
use App\Models\Veteran;
use App\Services\Career\CareerReference;
use App\Services\Legacy\VeteranRow;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The Veteran library: the Trainer's own filed careers, browsed and opened (`SCREEN-021`, PRD FR-G-2,
 * `docs/research-scratch/PROCESS-PLANS.md` section `## frontend-development-plan.md` §8's D16).
 *
 * **The read half of D16, with its write half beside it.** Save Veteran (`SCREEN-020`) is
 * `Career\SaveVeteranController`, and it is the first caller of `RecordVeteran`, so a library that looks
 * empty is a library no career has been filed into yet. `filingNotice` says that in those words and names the
 * door. What this block used to record — that no route could file a career and the plan gated the screen
 * behind an unbuilt D15 — was true when it was written and is the kind of claim that goes false silently, so
 * it is corrected here rather than left standing: `tests/browser/veterans.spec.ts` asserts the copy, and the
 * copy and the spec travel together.
 *
 * **It computes nothing**, the same rule `LegacyController` states at length (FR-G-4, `ADR-0020` §3). The
 * row shape is `VeteranRow`, which the Legacy Lab's browse list reads through the identical call, so the
 * two surfaces cannot print different Veterans. `SCREEN-021`'s favorite, archive and delete are absent
 * because no column holds them; its Spark-quality, aptitude, skill-coverage, race-history and
 * overall-usefulness sorts are absent because no sourced table prices a Spark or scores a build. Both
 * screen's absences are rendered as named absences with their reason, not as empty controls a Trainer
 * would have to guess about.
 *
 * The detail screen reads through `ShowVeteran`, which is the one place this record's relations are
 * declared eager, so opening a Veteran is two queries and not one per skill and race row.
 */
final class VeteranController extends Controller
{
    /**
     * `GET /veterans`, the library list.
     *
     * Each row carries the C3 remainder's used-as-parent count beside its spark tallies. The count
     * is keyed on the trainee (`umamusume_id`), the same character-keyed read the detail screen's
     * trail takes below: the two stored parent columns hold Umamusume ids, so the figure answers
     * "how many careers named this character as a parent", not "this specific filing" - two filings
     * of one trainee carry the same count. It counts child runs, never column instances, so a run
     * naming the trainee in both parent columns contributes one.
     */
    public function index(VeteranSearchRequest $request, ListVeterans $veterans): Response
    {
        $filters = $request->filters();
        $order = $request->order();

        $paginator = $veterans
            ->handle($filters, $request->query('pageSize'), $order)
            ->withQueryString();

        /*
         * The count is one query for the page, not one per row. The trainee ids come from the
         * paginator's already-eager-loaded `trainingRun.umamusume`, so this adds exactly one read
         * of `training_runs`. An empty page skips the query entirely - a wasted-work guard, not an
         * error fix (the framework compiles an empty `whereIn` to `0 = 1`, so the query itself
         * would be safe either way).
         */
        $traineeIds = collect($paginator->items())
            ->map(static fn (Veteran $veteran): int => $veteran->trainingRun->umamusume_id)
            ->filter()
            ->unique()
            ->values();

        $usedAsParent = $traineeIds->isEmpty()
            ? collect()
            : TrainingRun::query()
                ->where(static fn ($query) => $query
                    ->whereIn('inheritance_parent_a_id', $traineeIds)
                    ->orWhereIn('inheritance_parent_b_id', $traineeIds))
                ->get(['inheritance_parent_a_id', 'inheritance_parent_b_id'])
                // Count runs, not column instances: a child run naming the trainee in both
                // columns is flattened to one contribution through per-row `unique()`.
                ->flatMap(static fn (TrainingRun $child) => collect([
                    $child->inheritance_parent_a_id,
                    $child->inheritance_parent_b_id,
                ])->filter()->unique())
                ->countBy();

        $rows = $paginator->through(static fn (Veteran $veteran): array => array_merge(
            VeteranRow::from($veteran),
            [
                // The used-as-parent tally, merged here rather than inside `VeteranRow::from()`:
                // the Legacy Lab's browse list reads the same row shape, and the count is the
                // Veteran library's column, not a property every surface must carry.
                'used_as_parent_count' => $usedAsParent[$veteran->trainingRun->umamusume_id] ?? 0,
            ],
        ));

        // Two careers filed the same day in the same scenario print the same label; the page's own
        // rows carry the discriminator so the checkbox a Trainer ticks names one career (TECH-007).
        $rows->setCollection(collect(VeteranRow::disambiguate($rows->getCollection()->all())));

        return Inertia::render('Veterans/Index', [
            'veterans' => $rows,
            'order' => $order,
            'filters' => [
                'search' => $filters['search'],
                'scenario' => $filters['scenario'],
                'tag' => $filters['tags'][0] ?? null,
            ],
            // The filter form's pick list. The trainee roster left with the name search (owner ruling
            // 2026-10-28: `veterans.html:71` draws a search box, not a roster select).
            'scenarios' => array_map(
                static fn (array $definition): string => $definition['label'],
                config('scenarios.scenarios'),
            ),
            'totalCount' => Veteran::query()->count(),
            'notice' => LegacyController::RECORD_ONLY_NOTICE,
            // True as of D16's write half: Save Veteran is a screen now, so the empty library is a library
            // nothing has been filed into yet, and the door to filing one is named rather than the absence.
            'filingNotice' => 'A Veteran is a completed career filed into the library. Nothing is filed here: a career is saved from its own Result screen, so open one that finished and choose Save Veteran.',
            'file_veteran_url' => route('runs.index'),
            // `SCREEN-021`'s "Find Parents for This Build". A search, not an optimizer: it carries the
            // library's own tag filter onto the Legacy Lab's browse list, because the tags are the distance,
            // surface and style facets a parent would need to match, and it applies no score to the result.
            // The trainee and scenario filters are deliberately not carried: one parent search does not
            // exclude a trainee by name, and the Lab's own scenario facet is where that belongs.
            'find_parents_url' => route('legacy.index', $filters['tags'] === [] ? [] : ['tags' => $filters['tags']]),
            'compare_url' => route('veterans.compare'),
            // U9: the offer board is a reachable screen, so the library carries its door rather than
            // leaving `/veterans/transfers` reachable only by typing the address.
            'transfer_board_url' => route('veterans.transfers'),
            // The picker on the library now owns the selection, so the page states the cap from the
            // same constant the request enforces rather than repeating a number.
            'compare_max' => VeteranCompareRequest::MAX_VETERANS,
            'absences' => self::absences(),
            'searchAction' => route('veterans.index'),
        ]);
    }

    /**
     * `GET /veterans/{veteran}`, one filed career and the ancestry it was built from.
     *
     * The turn-by-turn record stays on the run and this screen links to it rather than restating it: a
     * Veteran is a pointer plus the Trainer's own metadata (`Veteran`'s docblock), and a second reading of
     * the same turns would be a second place for the two to disagree.
     */
    public function show(Veteran $veteran, ShowVeteran $show): Response
    {
        $veteran = $show->handle($veteran);
        $run = $veteran->trainingRun;
        $strip = $run->stripValues();
        // The last logged turn's five totals, the same read `compare()` takes and never a sum of deltas
        // (ADR-0003). `turnEntries` is eager-loaded by `ShowVeteran`, so this is one in-memory sort, not a
        // query. A career that logged no turn has no final stats, and each row then states the absence
        // rather than printing a zero that would read as a real finishing total (Slice 7, HFW
        // veteran-detail annotation 2).
        $latest = $run->turnEntries->sortByDesc('turn')->first();

        return Inertia::render('Veterans/Show', [
            'veteran' => VeteranRow::from($veteran),
            'career' => [
                'turns' => $strip['turn'],
                'energy' => $strip['energy'],
                'fans' => $strip['fans'],
            ],
            'stats' => [
                'Speed' => $latest?->speed,
                'Stamina' => $latest?->stamina,
                'Power' => $latest?->power,
                'Guts' => $latest?->guts,
                'Wit' => $latest?->wit,
            ],
            'counts' => [
                'skills' => $run->skills->count(),
                'races' => $run->raceEntries->count(),
            ],
            // Published reference for this career: card, profile, skills, schedule, mechanics, events.
            // Labelled as reference, never observed history; null fields are named absences.
            'reference' => CareerReference::forRun($run),
            // The two parents, as the run records them. The six-node graph is not re-rendered here:
            // `components/legacy/AncestryNode.vue` is an editable node (pick control, options, field
            // errors) and mapping it read-only would be a second copy of `Legacy/Builder.vue`'s shape.
            // `ponytail:` the frozen graph is read at `legacy.compare` for this one run (`record_url`,
            // read-only), which this row prints when a read-back exists; promote it to a shared
            // read-only renderer when a second screen needs the nodes.
            'parents' => [
                'a' => $run->inheritanceParentA?->name,
                'b' => $run->inheritanceParentB?->name,
            ],
            /*
             * C3, the continuity trail. Which careers named this Veteran's trainee as an inheritance
             * parent, read from the two stored columns a run owns. The columns carry Umamusume ids,
             * not Veteran ids (`inheritance_parent_a_id` -> `umamusume.id`), so the trail follows the
             * trainee this Veteran was filed from rather than the Veteran row itself: two filed
             * careers of one trainee would be one Legacy answer, and the record the Trainer reads is
             * "used this trainee", not "used this filing". Every cell is a stored column - trainee
             * name, the scenario label the config resolves, the run status - and nothing here
             * computes a "value as parent", which `compare()`'s absence row already refuses.
             */
            'usedAsParent' => TrainingRun::query()
                ->with('umamusume')
                ->where(fn ($query) => $query
                    ->where('inheritance_parent_a_id', $run->umamusume_id)
                    ->orWhere('inheritance_parent_b_id', $run->umamusume_id))
                ->orderBy('id')
                ->get()
                ->map(fn (TrainingRun $child): array => [
                    'trainee' => $child->umamusume->name,
                    'scenario_label' => VeteranRow::scenarioLabel($child),
                    'status_label' => $child->status->label(),
                    'run_url' => route('runs.cockpit', $child),
                ])
                ->all(),
            'runUrl' => route('runs.cockpit', $run),
            // The two doors the detail page carries, supplied server-side so the page spells no URL.
            // (AUD-20261102-028 F-01)
            'libraryUrl' => route('veterans.index'),
            // U9: the board the Offer for Transfer action feeds, reachable from the Veteran's page.
            'transferBoardUrl' => route('veterans.transfers'),
            'sourcesUrl' => route('database.sources'),
            'traineeUrl' => route('catalog.show', $run->umamusume->slug),
            // The frame of the form this career was trained in — the run's own chosen costume, falling back
            // to the trainee's debut when the run recorded none — and no frame at all when the mirror holds
            // no file (`ADR-0021`, the `DESIGN.md` §4.7 absence rule - a reserved cell, never a grey box).
            // `VeteranRow::portraitUrl()` owns the resolution so the detail header and the library row
            // cannot pick two different forms.
            'artworkURL' => VeteranRow::portraitUrl($run),
            'notice' => LegacyController::RECORD_ONLY_NOTICE,
            'absences' => self::absences(),
            // Transfer Request door: offered only when this Veteran has no active offer.
            'transferUrl' => $veteran->transferRequest?->isOffered()
                ? null
                : route('veterans.transfers.store', $veteran),
        ]);
    }

    /**
     * `GET /veterans/compare` — up to four filed careers, one property per row (`SCREEN-022`,
     * `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §46).
     *
     * **Why this exists beside the Legacy Lab's compare.** That surface refuses a run with no Legacy
     * read-back, on the reasoning that a column of absences looks compared and is not. The comparison the
     * library offers is between *careers*, and the career a Trainer most wants beside another is usually the
     * one they just filed and have built no Legacy on, so refusing it would delete the subject of the screen.
     * Different eligibility, so a different selector (`VeteranCompareRequest`), while the row itself is still
     * `VeteranRow` — one shape, so the list, the detail screen, both compare surfaces and the Legacy Lab
     * picker cannot print four different Veterans.
     *
     * **Every cell is a stored column, and the three rows the brief asks for that are not stored are named,
     * not scored.** `docs/research-scratch/DESIGN-CORPUS.md` section `## design-2.0.md` §46 and `SCREEN-022`'s correction row want inheritance usefulness, a
     * compatibility calculation and a factor comparison. `ADR-0020` §3 keeps those out of the record screens
     * and no table prices them, so they arrive in `absences` with their reason. `FR-G-4` is why nothing here
     * orders the columns by anything it derived.
     *
     * The eager load is the request's own (`veteransInOrder()`), so four careers cost three queries rather
     * than one per row.
     */
    public function compare(VeteranCompareRequest $request): Response
    {
        $veterans = $request->veteransInOrder();

        $columns = array_map(static function (Veteran $veteran): array {
            $run = $veteran->trainingRun;
            $latest = $run->turnEntries->sortByDesc('turn')->first();
            $strip = $run->stripValues();

            return array_merge(VeteranRow::from($veteran), [
                'career' => [
                    'turns' => $strip['turn'],
                    'energy' => $strip['energy'],
                    'fans' => $strip['fans'],
                ],
                // The last logged turn's totals, never a sum of deltas (ADR-0003).
                'stats' => [
                    'Speed' => $latest?->speed,
                    'Stamina' => $latest?->stamina,
                    'Power' => $latest?->power,
                    'Guts' => $latest?->guts,
                    'Wit' => $latest?->wit,
                ],
                'counts' => [
                    'skills' => $run->skills->count(),
                    'races' => $run->raceEntries->count(),
                ],
                'aptitudes' => $run->umamusume->aptitudeAxes(),
            ]);
        }, $veterans);

        // The column headings are the comparison's own selection labels, so a collision there is the
        // same defect the library's list has (TECH-007).
        $columns = VeteranRow::disambiguate($columns);

        // The selection list is gone: the library owns the checkboxes now, so this page no longer needs
        // every filed career to offer them. That removes a query that loaded every Veteran with its run
        // and trainee on a screen that only reads the ids the URL named.
        return Inertia::render('Veterans/Compare', [
            'columns' => $columns,
            'selected' => $request->veteranIds(),
            // The head band's `Back to library` door (`veterans-compare.html:57`). It belongs to the page
            // whether or not a career is selected, so it is not carried inside `empty`.
            'library_url' => route('veterans.index'),
            // The axis list travels once, beside the cells that read it. Deriving the rows from the first
            // column would make a career with no published letters decide the shape for every career, and
            // the ten axes are `Umamusume`'s own columns, not a property of whichever row came first.
            'aptitude_axes' => Umamusume::APTITUDE_AXES,
            'empty' => $columns === [] ? [
                // Rewritten with the picker's move. The old sentence pointed at careers "below" on this
                // screen and at a row's Compare link, and both halves became false: the selection lives on
                // the library now, and the row's own Compare door leads to the Legacy Lab's comparison of
                // recorded selections, which is a different question.
                'message' => 'Nothing is selected, so there is nothing to line up. Tick up to '
                    .VeteranCompareRequest::MAX_VETERANS.' careers on the library and open the comparison from there.',
                'library_url' => route('veterans.index'),
            ] : null,
            'notice' => LegacyController::RECORD_ONLY_NOTICE,
            'absences' => self::compareAbsences(),
        ]);
    }

    /**
     * What `SCREEN-022` asks for that this build cannot give, each with the reason on the screen.
     *
     * @return list<array{label: string, reason: string}>
     */
    private static function compareAbsences(): array
    {
        return [
            [
                'label' => 'Inheritance usefulness and a compatibility calculation',
                'reason' => 'Held computation: the library stores and compares what was entered and derives no outcome, and this build holds no source that prices a parent combination.',
            ],
            [
                'label' => 'A factor comparison',
                'reason' => 'The factor inventory is the recorded Spark set. Two careers can be shown side by side and read, and no sourced table grades one against the other.',
            ],
            [
                'label' => 'Scenario fit',
                'reason' => 'A career records the scenario it ran in, which is a stored fact and is printed. Whether it suits another scenario is a judgement no column holds.',
            ],
        ];
    }

    /**
     * What `SCREEN-021` asks for that this build cannot give, each with the reason on the screen.
     *
     * @return list<array{label: string, reason: string}>
     */
    public static function absences(): array
    {
        return [
            [
                'label' => 'Favorite, archive, delete',
                'reason' => 'This build does not record any of the three on a library row, and adding one is a stored-shape change this build does not store yet.',
            ],
            [
                'label' => 'Sort by Spark quality, aptitude, skill coverage, race history or overall usefulness',
                'reason' => 'This build holds no source that prices a Spark or scores a build, so the library cannot order by a figure it does not hold.',
            ],
            [
                'label' => 'The Factors view',
                // Corrected at R3. The previous reason ("the factor inventory is the Spark set, which
                // is the same unsourced table the sort above names") described a missing source. The
                // binding reason is stronger and is a rule, not a gap: ADR-0020 §3 (with PRD FR-G-4
                // behind it) authorises the Veteran library as RECORDING and keeps the inheritance
                // engine banned — "Nothing computes a Spark firing, an affinity payout, an offspring,
                // or an 'expected inheritance' ... The library stores and searches what the trainer
                // entered; it does not derive an outcome." A per-factor grade is derived from stored
                // sparks, so it is that derivation. `Legacy\VeteranRow` says the same in its own
                // docblock ("It reads; it derives nothing") and carries only counts.
                'reason' => 'A factor grade would be derived from the stored sparks, and this library only records and searches what the Trainer entered: it does not derive an outcome. The record carries spark counts, not a graded inventory.',
            ],
            // The fourth absence this list carried — comparison and "find parents for this build" — is built
            // as of this slice's write half: `veterans.compare` lines careers up and `find_parents_url` runs
            // the Legacy Lab's search with the library's own tags. Neither is a score.
        ];
    }
}
