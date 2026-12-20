<?php

/*
 * One absence channel, reachable without a mouse (`DESIGN.md` §5 (a), 2026-10-17).
 *
 * The rule: `N/A` carries its reason either through `AbsenceValue`'s disclosure or as visible prose
 * beside the marker. A `title` is the superseded idiom — reachable by a pointer and by nothing else —
 * and whenever it rides the same element that prints `N/A`, the component has two channels for one
 * absence and one of them is mouse-only.
 *
 * This scans the Vue tree because the defect is a shape, not a screen: the 2026-10-17 sweep found 17
 * single-line sites and could not see the multi-line ones (`RaceCard.vue:130`/`:132`, and five of the
 * six sites this gate was written for). A source scan is the only gate that covers a pattern across
 * files without a fixture per component.
 *
 * **What it deliberately does not flag.** A `title` on a *present* value (a provenance qualifier, a
 * `ProvenanceBadge` note) is a different question and is not an absence channel. So the scan keys on an
 * element that renders `N/A` itself — the literal, or a fallback expression producing it — and carries
 * an attribute literally named `title` or `:title`.
 *
 * The tag reader is a linear character scan rather than a regex: the obvious
 * `(?:[^>"']|"[^"]*"|'[^']*')*` form backtracks catastrophically on a 40 KB SFC full of apostrophes in
 * prose comments, which is how the first version of this file hung the suite instead of failing it.
 */

/**
 * Every start tag in a source file: `[offset, end, attributes, name]`, where `end` is the offset of
 * the tag's closing `>`.
 *
 * @return array<int, array{offset: int, end: int, attributes: string, name: string}>
 */
function vueStartTags(string $source): array
{
    $tags = [];
    $length = strlen($source);

    for ($i = 0; $i < $length; $i++) {
        if ($source[$i] !== '<') {
            continue;
        }

        $next = $source[$i + 1] ?? '';

        if (! ctype_alpha($next)) {
            continue;
        }

        $name = '';
        $j = $i + 1;

        while ($j < $length && (ctype_alnum($source[$j]) || in_array($source[$j], ['-', '_'], true))) {
            $name .= $source[$j];
            $j++;
        }

        // Attributes run to the closing `>`, skipping over quoted values so a `>` inside a string
        // does not end the tag early.
        $attributes = '';
        $quote = null;

        while ($j < $length) {
            $char = $source[$j];

            if ($quote !== null) {
                if ($char === $quote) {
                    $quote = null;
                }
            } elseif ($char === '"' || $char === "'") {
                $quote = $char;
            } elseif ($char === '>') {
                break;
            }

            $attributes .= $char;
            $j++;
        }

        $tags[] = ['offset' => $i, 'end' => $j, 'attributes' => $attributes, 'name' => $name];

        // Continue after the tag, so the closing `>` is not reconsidered as a new tag's start.
        $i = $j;
    }

    return $tags;
}

/** @return array<int, array{file: string, line: int, text: string}> */
function absenceTitleSites(): array
{
    $root = base_path('resources/js');
    $sites = [];

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
    );

    foreach ($iterator as $file) {
        if ($file->isDir() || ! in_array($file->getExtension(), ['vue', 'ts'], true)) {
            continue;
        }

        $path = $file->getPathname();
        $source = (string) file_get_contents($path);

        foreach (vueStartTags($source) as $tag) {
            // The element's OWN text: everything between this start tag's `>` and the next `<`.
            // Anything wider picks up a later sibling's `N/A` and reports innocent elements.
            $textStart = $tag['end'] + 1;
            $nextTag = strpos($source, '<', $textStart);
            $ownText = substr($source, $textStart, ($nextTag === false ? strlen($source) : $nextTag) - $textStart);

            if (! str_contains($ownText, 'N/A')) {
                continue;
            }

            if (preg_match('/(?:^|\s):?title\s*=/', $tag['attributes']) !== 1) {
                continue;
            }

            $sites[] = [
                // Normalised to `/` before it is compared. `getPathname()` yields the host separator, so
                // on Windows this key was `resources\\js\\...` while every entry in `$migrated` below is
                // written `resources/js/...`: `in_array()` matched nothing and the by-name half of this
                // gate was inert on this host, leaving only the count ratchet to speak. Found 2026-12-08
                // by reverting a single migrated site and watching the count assertion fire instead.
                'file' => str_replace('\\', '/', str_replace(base_path().DIRECTORY_SEPARATOR, '', $path)),
                'line' => substr_count(substr($source, 0, $tag['offset']), "\n") + 1,
                'text' => trim(substr($tag['attributes'], 0, 100)),
            ];
        }
    }

    return $sites;
}

/**
 * The absence vocabulary that is a *word* rather than a glyph.
 *
 * The scan above keys on `N/A`, so a site that words its absence -- `Not recorded`, `Unknown` -- is
 * invisible to it. That gap was disclosed in `f141763c` and it concealed a real gap once already
 * (`RacePlanner.vue`, whose absent cells read `Not recorded`). This is the second half of the gate.
 *
 * **Why a bare-marker test, and not just the marker list.** Broadening the marker set naively reports
 * every sentence that mentions an absence, and those are not defects: `DESIGN.md` §5 (a) accepts
 * visible prose beside the marker as the other sanctioned channel. Measured 2026-12-09, three worded
 * sites exist and all three are prose -- `RaceCard.vue:223` ("Details not recorded for this race."),
 * `SpecialTrainingCard.vue:26` ("Per-facility levels and per-member training state are not recorded
 * here.") and `RaceDecision.vue:345` ("Surface not recorded" / "band not recorded"). Flagging those
 * would churn conformant screens and teach the next reader to raise the ceiling.
 *
 * What is a defect is a *bare* worded marker with its reason on a `title` alone: the text says that
 * something is missing without saying why, and the why is pointer-only. So a site counts only when,
 * with the marker removed, no word of three or more letters is left in its own text. A carrier that
 * still has subject words (`Surface`, `Details`) is explaining itself in visible text and is left
 * alone. That is the same distinction the `RacePlanner` ruling turned on, encoded so it is enforced
 * rather than remembered.
 *
 * **Three limits, stated so this is not read as stronger than it is.** The residual-word test is a
 * proxy: surviving words are *evidence* that the carrier explains itself, not proof, and a carrier
 * that adds unrelated wording while still withholding the reason would pass. Second, the scan reads
 * an element's own text and only that, so a marker rendered by a nested child under a `title`-bearing
 * parent is invisible to it -- `Database/Sources.vue:502` is that shape, and it is conformant for a
 * reason this gate cannot see (below). Third, a label read out of a map -- `historyLabel[state]` --
 * is never a literal in the template, so no worded marker exists in the source for a scan to find.
 *
 * Both of the last two are deliberate: a reader wide enough to follow children and resolve maps
 * without a Vue parser would start reporting the page-level prose that `DESIGN.md` §5 (a) accepts,
 * which is how a ratchet gets raised instead of lowered. `Sources.vue` is the worked example. Its
 * `Not established` label carries its reason on a `title`, which looks like debt and is not: the
 * `unknown` state is set by `$evidenceUnavailable` and the `.warn` block at `:675` renders on the
 * same flag, so the sentence explaining that missing evidence is not a clean bill of health is
 * always visible on the page whenever the label can appear. A row-level channel would duplicate it.
 * The guard does not certify that; the review did, and it is recorded here because a green gate over
 * an invisible site is exactly the shape that reads as coverage it does not have.
 *
 * @return array<int, array{file: string, line: int, text: string}>
 */
function wordedAbsenceTitleSites(): array
{
    $root = base_path('resources/js');
    $sites = [];

    // Worded absence tokens only. `N/A` is the other function's job; dashes and blanks are left out
    // until something in the tree actually uses them, so this list tracks the tree rather than guesses.
    $markers = [
        'Not recorded',
        'Not set',
        'Not available',
        'Not applicable',
        'Not yet',
        'Unknown',
        'Unavailable',
        'No data',
    ];

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
    );

    foreach ($iterator as $file) {
        if ($file->isDir() || ! in_array($file->getExtension(), ['vue', 'ts'], true)) {
            continue;
        }

        $path = $file->getPathname();
        $source = (string) file_get_contents($path);

        foreach (vueStartTags($source) as $tag) {
            $textStart = $tag['end'] + 1;
            $nextTag = strpos($source, '<', $textStart);
            $ownText = substr($source, $textStart, ($nextTag === false ? strlen($source) : $nextTag) - $textStart);

            if (preg_match('/(?:^|\s):?title\s*=/', $tag['attributes']) !== 1) {
                continue;
            }

            // Isolate the string that carries the marker: a quoted fallback inside `{{ }}` when there is
            // one, otherwise the element's own literal text. Without this, `{{ a ?? 'N/A' }} text` would
            // be scored by the trailing prose rather than by the value expression.
            $carrier = $ownText;

            if (preg_match_all('/\'([^\']*)\'/', $ownText, $quoted) > 0) {
                foreach ($quoted[1] as $candidate) {
                    foreach ($markers as $marker) {
                        if (stripos($candidate, $marker) !== false) {
                            $carrier = $candidate;
                            break 2;
                        }
                    }
                }
            }

            $bare = false;

            foreach ($markers as $marker) {
                $position = stripos($carrier, $marker);

                if ($position === false) {
                    continue;
                }

                // Remove this occurrence and ask what explanatory text survives. Punctuation, operators
                // and mustache/quote scaffolding do not count; a subject word does.
                $residual = substr($carrier, 0, $position).substr($carrier, $position + strlen($marker));

                if (preg_match_all('/[A-Za-z]{3,}/', $residual, $words) === 0) {
                    $bare = true;
                }

                break;
            }

            if (! $bare) {
                continue;
            }

            $sites[] = [
                'file' => str_replace('\\', '/', str_replace(base_path().DIRECTORY_SEPARATOR, '', $path)),
                'line' => substr_count(substr($source, 0, $tag['offset']), "\n") + 1,
                'text' => trim(preg_replace('/\s+/', ' ', $ownText) ?? ''),
            ];
        }
    }

    return $sites;
}

it('never adds a new N/A whose reason is only on a title', function (): void {
    $sites = absenceTitleSites();

    // A floor on the scan itself: a reader that found no tags would pass on a tree full of the defect.
    expect(count(vueStartTags((string) file_get_contents(base_path('resources/js/components/AbsenceValue.vue')))))
        ->toBeGreaterThan(0);

    /*
     * The six sites the UX audit's F-11 named are migrated and must stay migrated. This half is the
     * assertion that fails if any of them is reverted to the hover-only shape.
     */
    $migrated = [
        'resources/js/components/scenario/TrackblazerFatiguePanel.vue',
        'resources/js/components/scenario/TrackblazerRoutePlanner.vue',
        // FQ-12 (2026-10-23): UraMilestoneTracker.vue was deleted; its entry left this list
        // with it. The disclosure channel it was migrated to is unchanged on every other site.
        'resources/js/pages/Career/Cockpit/Panels/CareerGoalsPanel.vue',
        'resources/js/pages/Career/Cockpit/Panels/TeamRankLadderPanel.vue',
        // UraMandatoryLadder.vue was deleted with the three other orphaned cockpit panels
        // (CareerMilestonesPanel, HappyMeekPanel, PreFinalReviewPanel): no route, panel map or
        // import reached any of them, and `spa.ts`'s page glob alone made them buildable.
        // Its migrated-site guard leaves this list with it.
        // Already migrated before this pass; listed so the same regression is caught here.
        'resources/js/components/ui/DataTable.vue',
        'resources/js/components/SubCell.vue',
        // AUD-20261128-002-F01: the Cockpit's team card. Its eight unrecorded tiles printed `N/A` with a
        // `title` alone, so the reason was pointer-only; the finding's acceptance criterion asks for an
        // explanation reachable by keyboard, pointer and touch, and `DESIGN.md` §5 (a) calls the
        // `title`-only shape migration debt. Migrated to `AbsenceValue`; listed so a revert of any of the
        // eight fails here by name rather than only by count.
        'resources/js/components/career/TeamOverview.vue',
        'resources/js/components/scenario/ScenarioPanel.vue',
        'resources/js/components/ProvenanceMark.vue',
    ];

    $regressed = array_values(array_filter(
        $sites,
        static fn (array $site): bool => in_array($site['file'], $migrated, true),
    ));

    expect($regressed)->toBe([], "A migrated site went back to a `title`-only reason:\n"
        .implode("\n", array_map(static fn (array $s): string => $s['file'].':'.$s['line'], $regressed)));

    /*
     * And the remaining inventory may not grow. It is measured, not guessed: **74 sites** when this
     * gate landed on 2026-10-22. The audit report `F-12` estimated 20 across 10 files; the measured
     * figure is 74, because a single-line sweep cannot see the multi-line shape and this reader can.
     *
     * This is a ratchet, not an endorsement. It exists so the migration that is not done today cannot
     * get quietly larger while it waits, and the failure message is the work list for the next pass.
     * Lowering the number is the point of that pass; raising it needs the migration, not an edit here.
     *
     * Lowered from 74 to 32 on 2026-12-08 with the F01/TeamOverview migration: the measured inventory
     * was 40 before that pass and is 32 after it. The ceiling tracks the measurement, so the eight sites
     * that pass closed cannot come back through a different file without failing here.
     *
     * Lowered again 32 -> 30 under OD-03, which directs a SCOPED migration rather than a blanket
     * replacement. The two `DisciplineComparison.vue` cells were the clean case: each sat in a `<td>`
     * (a legal container for `<details>`) and carried its reason on a `title` alone.
     *
     * The rest of the 30 are NOT interchangeable and were deliberately left: several already print the
     * reason as visible prose beside the marker, which `DESIGN.md` §5 (a) accepts as the other
     * sanctioned channel, and the guard's `N/A`-plus-`title` pattern cannot tell those apart from a
     * genuine title-only absence. Migrating them would churn conformant screens. That is the shape of
     * OD-03's "refresh the inventory first" instruction, and it is why this number is not a to-do list.
     *
     * Lowered 30 -> 27 on 2026-12-09 having sampled the inventory rather than assuming it uniform.
     * Five of seven samples already printed their reason as visible prose (`DESIGN.md` §5 (a)'s other
     * channel) and were left alone. `Career/Timeline.vue`'s three cells were genuine: each sat in a
     * `<td>` and carried its reason on a `title` alone, so all three moved to `AbsenceValue`.
     *
     * `Career/RacePlanner.vue` was left deliberately, and it is the case that shows why a blanket
     * sweep is wrong: its `title` comes from `cell(...)?.title ?? undefined`, so a row whose data has
     * no title would render an `AbsenceValue` with nothing to say. Swapping it would trade a
     * pointer-only reason for no reason at all.
     *
     * Lowered 27 -> 24 on 2026-12-09, second scoped pass. Three more genuine sites, each verified to
     * sit in a `<td>` first: `SparkSummary.vue`'s star count, `SkillsPlanner.vue`'s hint discount and
     * `InheritanceEvent.vue`'s change column. Six further samples in the same pass were conformant --
     * `Result.vue` (three sites) and `TrackblazerRaceCalendar.vue` all print the reason as visible
     * prose beside the marker.
     *
     * Lowered 24 -> 21 on 2026-12-09, third pass. `TrainingCard.vue`'s two target-impact cells and
     * `SkillPlanRow.vue`'s learn cost were genuine. `TrainingCard`'s titles carried two facts each --
     * the absence reason when the value was null, a provenance note otherwise -- so the absence moved
     * into the disclosure and the provenance note stayed on the value. `RaceCard.vue` supplies the
     * precedent: it already renders `AbsenceValue` when it has a reason and falls back to a
     * `title`-bearing span when it does not, which is why its two sites remain in this count without
     * being defects.
     */
    /*
     * Lowered 21 -> 20 on 2026-12-09, measured not assumed. `44b31f17` closed `TeamRoster.vue` and
     * `SkillsPlanner.vue`'s SP clause and reported "inventory after: 20 (was 21)", but left this
     * ceiling at 21 — so the pass that did the work left one unit of slack, and a *new* title-only
     * site could have been added without reddening this gate. A ratchet whose value exceeds the
     * measurement is not a ratchet.
     *
     * The exact figure was obtained by probing: at 20 the case passes, at 19 it fails and prints the
     * full list, which is how this number and every site below were re-derived rather than inherited
     * from the commit message.
     */
    /*
     * Lowered 20 -> 18 on 2026-12-09. Both `RacePlanner.vue` sites are gone, and for two different
     * reasons that are worth keeping apart:
     *
     *  :367 was genuine debt. I had left it claiming a swap would "trade a pointer-only reason for no
     *       reason" -- wrong, because `RacePlannerController.php:458` pairs a null comparison value
     *       with a non-empty sentence from the table at :400-451, so the reason is always there. It is
     *       now `AbsenceValue`, with a two-channel fallback that only fires if the controller
     *       regresses and stops supplying one.
     *
     *  :397 was dead markup, not debt. `alignmentCells` returns a non-empty value for all three rows
     *       on every path ('Not recorded' / 'Matches' / 'Does not match') and every ALIGNMENT_ROWS key
     *       is present in its table, so the `v-else` could never render. A dead N/A branch reads as
     *       debt to this scan and invites someone to "fix" markup nothing reaches, so it is deleted
     *       with the reasoning recorded at the call site.
     *
     * Measured by probing, as before: pass at 18, fail at 17 with the full list.
     *
     * Lowered 17 -> 16 on 2026-12-18 (Batch 05). `RunRaceStrip.vue`'s title-only `N/A` site is gone:
     * `5e5003da` restored the cockpit strip from the career-frontend-ux worktree, which moved the
     * goal reason to a visible `sr-only` paragraph beside the heading and dropped the bare
     * `<span :title="…">N/A</span>`. The stale `$measured` entry was the only remaining count for
     * that file, so the ceiling drops with it; the file's absence inventory is now 0.
     */
    $budget = 16;

    $inventory = implode("\n", array_map(
        static fn (array $site): string => sprintf('%s:%d', $site['file'], $site['line']),
        $sites,
    ));

    expect(count($sites))->toBeLessThanOrEqual(
        $budget,
        "The title-only `N/A` inventory grew past its measured ceiling of {$budget}.\n"
        ."A new site may not be added while the migration is outstanding; fix the new one, or migrate and lower the ceiling.\n"
        ."Current inventory:\n".$inventory,
    );

    /*
     * The ceiling above is a COUNT, and a count alone can be fooled: migrate one site and add another
     * in the same pass, and the total does not move. I proved that on 2026-12-09 rather than assuming
     * it -- neutralising `RunRaceStrip.vue`'s `title` while adding a fresh
     * `{{ value ?? 'N/A' }}` under a `title` in a probe component left the count at 18 and this case
     * PASSED with a brand-new defect in the tree. That is the third time in this gate's history that a
     * count spoke while the names stayed silent, so the count is no longer the only assertion.
     *
     * This pins WHERE the 18 are. Adding a site anywhere new fails here even when the total is
     * unchanged; migrating a site also fails here, which is correct -- it means the list below is stale
     * and the pass that removed it must come and delete the entry. Removing a line without changing the
     * tree fails too, so the pin cannot drift away from the code.
     *
     * Keyed by file, deliberately, not file:line. A line number moves whenever anything above it in the
     * file changes, which is most commits, and a guard that reds on unrelated edits gets deleted rather
     * than fixed. What this asserts is "these files carry the remaining debt", not "at these offsets".
     *
     * @var array<string, int> file => how many title-only absences it still carries
     */
    $measured = [
        'resources/js/components/TeamRacePanel.vue' => 1,
        'resources/js/components/career/CareerStatePanel.vue' => 1,
        'resources/js/components/career/RaceCard.vue' => 2,
        'resources/js/pages/Career/Result.vue' => 5,
        'resources/js/pages/Career/SkillsPlanner.vue' => 1,
        'resources/js/pages/Database/Scenarios.vue' => 1,
        'resources/js/pages/Legacy/Compare.vue' => 2,
        'resources/js/pages/SupportCards/Index.vue' => 1,
        'resources/js/pages/Veterans/Show.vue' => 2,
    ];

    $actual = [];

    foreach ($sites as $site) {
        $actual[$site['file']] = ($actual[$site['file']] ?? 0) + 1;
    }

    ksort($actual);
    ksort($measured);

    // Separated so the failure says WHICH of the two things went wrong: a new file appearing, a file
    // carrying more than it did, or a file that has been migrated but not struck from the list.
    $appeared = array_diff_key($actual, $measured);
    $vanished = array_diff_key($measured, $actual);
    $grew = [];

    foreach (array_intersect_key($actual, $measured) as $file => $count) {
        if ($count > $measured[$file]) {
            $grew[$file] = $measured[$file].' -> '.$count;
        }
    }

    expect($appeared)->toBe([], "A component not in the measured inventory now carries a title-only absence:\n"
        .implode("\n", array_map(
            static fn (string $file, int $count): string => $file.' ('.$count.')',
            array_keys($appeared),
            $appeared,
        )));

    expect($grew)->toBe([], "A file carries more title-only absences than it did at the last measurement:\n"
        .implode("\n", array_map(
            static fn (string $file, string $delta): string => $file.' '.$delta,
            array_keys($grew),
            $grew,
        )));

    expect($vanished)->toBe([], "A file no longer carries the absences this list records, so the list is stale.\n"
        ."Delete its entry here in the same commit that migrated it -- that is what lowers the ceiling.\n"
        .implode("\n", array_map(
            static fn (string $file, int $count): string => $file.' (recorded '.$count.', now 0)',
            array_keys($vanished),
            $vanished,
        )));
});

/*
 * The worded half of the same rule.
 *
 * A ratchet of zero, not a budget: measured 2026-12-09 and there are none. Every worded absence
 * currently in the tree carries its explanation as visible prose, which `DESIGN.md` §5 (a) accepts
 * as the other sanctioned channel, and `wordedAbsenceTitleSites()` distinguishes that from the
 * pointer-only shape by asking whether any subject word survives the marker. So a non-zero result
 * here is a site whose text says something is missing and explains it only on hover -- the defect
 * this half exists to catch -- and it should be migrated rather than accommodated by a number.
 *
 * Why a separate case and not a bigger `$migrated` list above: the two scans answer different
 * questions and their counts move independently. Folding them together would make a `Not recorded`
 * regression and a glyph `N/A` regression indistinguishable in the failure output, and the first is
 * the shape that already slipped past this gate once.
 */
it('never adds a worded absence whose reason is only on a title', function (): void {
    $sites = wordedAbsenceTitleSites();

    $inventory = implode("\n", array_map(
        static fn (array $site): string => sprintf('%s:%d  %s', $site['file'], $site['line'], $site['text']),
        $sites,
    ));

    expect($sites)->toBe([], "A worded absence has its reason on a `title` alone.\n"
        ."The marker states that something is missing; the reason must be visible beside it or in an\n"
        ."`AbsenceValue` disclosure, not reachable by pointer only.\n"
        ."Sites:\n".$inventory);
});
