<?php

declare(strict_types=1);

use App\Models\MatchCandidate;
use App\Models\Preference;
use App\Models\Umamusume;
use Illuminate\Support\Facades\Schema;
use Pest\Browser\Playwright\Browser;

/*
 * G-18 / G-19 for the application's two source trees.
 *
 * G-19 is a grep gate, and this is that grep run against rendered HTML rather
 * than the source, so a value smuggled in through a Blade expression is caught
 * too. Two things must not appear: a `dark:` utility, because the theme forks by
 * flipping custom properties and nothing else (D-101), and any skeleton palette
 * class, which is what left the dark theme with a white page and zinc borders
 * while the shell still rendered on the skeleton palette (B1 retired that shell).
 *
 * The measured half of G-18 — every text/background pair clearing 4.5:1 in both
 * themes — is a browser check against resolved custom properties, and the corpus
 * already records it as passing (FRONTEND-SPEC-DIVERGENCE.md §5: 19 text pairs
 * and the 9 grade-badge fills, both themes, worst light 4.74, worst dark 5.48).
 * What this file proves is the mechanical precondition for that result: these
 * four pages reference tokens and nothing else, so one set of classes serves both
 * themes.
 */

/**
 * Pages the design audit found on the skeleton palette. Every one of them is an Inertia page now, so
 * what the response still carries from the server is the shell and the resolved props, and both are
 * read here: the shell for its own classes, the props for a class smuggled in through an expression.
 * The markup the components render is swept from source by the gate below, where it can be seen whole.
 *
 * @return array<string, string>
 */
function shellPageUrls(): array
{
    return [
        'catalog index' => '/umamusume',
        'catalog show' => '/umamusume/tokai-teio',
        'review index' => '/review',
        'run create' => '/training-runs/create',
    ];
}

it('renders each legacy shell page from tokens, with no theme fork and no skeleton palette class', function (string $url): void {
    Umamusume::factory()->create(['name' => 'Special Week', 'slug' => 'special-week']);
    Umamusume::factory()->japanOnly()->create(['name' => 'Tokai Teio', 'slug' => 'tokai-teio']);
    MatchCandidate::factory()->create(['proposed_name' => 'Unmatched One']);

    $html = test()->get($url)->assertOk()->getContent();

    expect($html)
        ->toContain('bg-page')
        ->not->toMatch('/\bdark:/')
        ->not->toMatch('/\b(?:zinc|gray|neutral|stone|slate|amber|red|blue|emerald)-[0-9]/')
        ->not->toMatch('/\b(?:bg|text|border)-white\b/');
})->with(shellPageUrls());

/**
 * Every source that can put a class on an element a Trainer sees: the Blade that is left, and the
 * Vue components and pages that replaced most of it (ADR-0020 §1).
 *
 * RecursiveDirectoryIterator, not glob('**'): PHP's glob does not expand `**`, so a glob-based sweep
 * reads one directory and passes without having looked at the rest. A gate that reads only one of the
 * two trees goes quiet as the port advances, which is how a sweep ends up proving nothing.
 *
 * @return array<string, string>
 */
function styleSources(): array
{
    $sources = [];

    foreach (['resources/views', 'resources/js'] as $root) {
        $walk = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(base_path($root), FilesystemIterator::SKIP_DOTS),
        );

        foreach ($walk as $file) {
            // getExtension() answers "php" for foo.blade.php, so the suffix is matched on the
            // whole filename.
            if (preg_match('/(\.blade\.php|\.vue|\.ts)$/', $file->getFilename()) === 1) {
                $sources[str_replace([DIRECTORY_SEPARATOR, base_path().DIRECTORY_SEPARATOR], ['/', ''], $file->getPathname())] =
                    (string) file_get_contents($file->getPathname());
            }
        }
    }

    return $sources;
}

/**
 * The comments out of a source file, leaving the code.
 *
 * Comments are where a rule is documented by naming the form it rejects, which is
 * precisely the shape this gate is meant to forbid in markup. DESIGN.md and the
 * test prose that guards it both name the withdrawn pairs so nobody reintroduces
 * them; matching those would make the gate fail the prose that keeps the rule
 * alive, so the class scan reads only what can reach an element.
 *
 * ponytail: line comments are found by `//` not preceded by `:`, which covers a URL in a string but
 * would also cut a trailing double slash inside one. Upgrade path is a real tokenizer, worth it only
 * if a class ever hides behind that shape.
 *
 * @param  array<string, string>  $sources
 * @return array<string, string>
 */
function withoutComments(array $sources): array
{
    $patterns = ['/\{\{--.*?--\}\}/s', '/<!--.*?-->/s', '/\/\*.*?\*\//s', '/(?<!:)\/\/[^\n]*/'];

    return array_map(
        static function (string $source) use ($patterns): string {
            foreach ($patterns as $pattern) {
                $source = (string) preg_replace($pattern, '', $source);
            }

            return $source;
        },
        $sources,
    );
}

it('keeps every class the Trainer will see on tokens, in either source tree', function (): void {
    /*
     * G-19 run against both trees. The page that used to anchor this claim called `->links()` and
     * rendered the framework's published pagination view; every page that paginates is a Vue component
     * now, so the pager's classes live in `resources/js` and that published override renders nowhere.
     * Sweeping the sources rather than one rendered page is what keeps the gate biting as the port
     * advances instead of narrowing it to whatever Blade happens to be left.
     */
    $offenders = [];

    foreach (withoutComments(styleSources()) as $path => $source) {
        $hits = [];

        if (preg_match('/\bdark:/', $source) === 1) {
            $hits[] = 'a dark: utility (theme forks by flipping custom properties only, D-101)';
        }

        if (preg_match('/\b(?:zinc|gray|neutral|stone|slate|amber|red|blue|emerald)-[0-9]/', $source) === 1) {
            $hits[] = 'a skeleton palette class';
        }

        if (preg_match('/\b(?:bg|text|border)-white\b/', $source) === 1) {
            $hits[] = 'a hardcoded white';
        }

        if ($hits !== []) {
            $offenders[] = $path.': '.implode(', ', $hits);
        }
    }

    expect($offenders)->toBe([]);
});

it('keeps preferences in one keyed table with no per-user column', function (): void {
    Preference::put('theme', 'light');

    $row = Preference::whereKey('theme')->sole();

    expect($row->value)->toBe('light')
        // A third key is a PRD change; a `user_id` would contradict §6 non-goal 1.
        ->and(Schema::hasTable('preferences'))->toBeTrue()
        ->and(Schema::hasColumn('preferences', 'user_id'))->toBeFalse()
        ->and(Schema::getColumnListing('preferences'))->toBe(['key', 'value', 'created_at', 'updated_at']);

    // This case is about the table. `failure_estimate` used to be its subject, which left the key
    // with a schema test and no behavior test at all while §7-5 said no control could set it;
    // the behavioral half now lives in PreferenceControlsTest.
});

it('renders a stored theme into the document and drops the pre-paint script', function (): void {
    Preference::put('theme', 'dark');

    $html = test()->get('/umamusume')->assertOk()->getContent();

    // D-104 / PRD US-11: the server-rendered attribute means the first paint is
    // already dark, so the head script is not emitted at all. Emitting both would
    // leave the script free to overwrite the Trainer's stored choice.
    expect($html)
        ->toMatch('/<html[^>]*\bdata-theme="dark"/')
        ->not->toContain('prefers-color-scheme')
        ->not->toContain('uma-theme');
});

it('falls back to the system setting when no theme is stored', function (): void {
    $html = test()->get('/umamusume')->assertOk()->getContent();

    expect($html)
        ->not->toContain('data-theme=')
        ->toContain('prefers-color-scheme: dark');
});

it('ignores a stored theme it cannot honour rather than writing a dead attribute', function (): void {
    // US-11 authorizes light, dark, and follow-the-OS, and the third is expressed
    // as the absence of a row. Any other stored value is not a theme, and a
    // `data-theme="system"` would match no stylesheet and silently pin light.
    Preference::put('theme', 'system');

    $html = test()->get('/umamusume')->assertOk()->getContent();

    expect($html)->not->toContain('data-theme=')->toContain('prefers-color-scheme: dark');
});

/**
 * The token inventory, measured from the stylesheet rather than remembered.
 *
 * The browser gate below names a count, and that count went stale twice: the
 * suite said 41, then 43, while the tree had already grown past both. Counting
 * the declarations here means a new token has to move this number, and a stale
 * documented figure fails a test instead of sitting in a comment.
 */
it('draws every selection boundary with the line token, never the fill token', function (): void {
    // KI-9 / R15. `--color-pick` is the gold used to paint a selection, and on a
    // `raised` surface in the light theme it measures 1.59:1 — fine as a fill behind
    // dark ink, useless as a 2px outline someone must see to know which row is live.
    // So boundaries take `--color-pick-line` and the fill keeps `--color-pick`.
    //
    // Asserted across both source trees because the failure mode is one component
    // drifting back to the prettier token, not all of them being wrong at once.
    $offenders = [];

    foreach (withoutComments(styleSources()) as $path => $source) {
        // `border-pick-line` is allowed; `border-pick` followed by anything but a
        // hyphen is the fill token used as a boundary.
        if (preg_match('/border-pick(?![-\w])/', $source) === 1) {
            $offenders[] = $path;
        }
    }

    expect($offenders)->toBe([]);
});

/**
 * The paragraph above is the tripwire: this count moved three times, and every move was
 * someone writing the number by hand while the tree had already grown past it.
 */
it('counts every colour token the static theme declares', function (): void {
    // 53 through Slice 5, plus the five mood fills and `--color-on-mood` from
    // Slice 6. The count is a tripwire for an undeclared token, not a budget: a
    // new colour role is added here and in DESIGN.md §3.1 together, and this row
    // moves with it. `--color-on-green` was retired 2026-10-09 with the last
    // consumer of its `text-on-green` utility, the low-Energy advisory badge on
    // the guided rail that owner ruling R-2 retired; a declaration cites a use,
    // and no plan or design document names one for it. `DESIGN.md` §2.1 still says
    // 60 because that row predates R-2; the stylesheet is the authority and it
    // declares 59, which is also what `TokenPairHygieneTest` records.
    //
    // 2026-10-14: 59 -> 66. The seven `--color-type-*` support-type glyph fills
    // (`SupportTypeMark.vue`) are the client's own chip colours, added so the seven
    // types read apart instead of washing to one ink (UMAMUSUME_REFERENCE.md §1.4.7,
    // DESIGN-CORPUS.md §6.0b). They fill a glyph, not a text/background pair, so no
    // G-18 contract row is owed; they are declared here because every colour role is.
    //
    // 2026-10-15: 66 -> 79. Track 2-D owns nine brand and status rows declared as
    // amendments to the marketing palette: chrome, on-chrome, accent, accent-ink,
    // accent-soft, status-positive, status-positive-ink, status-caution,
    // status-caution-ink. Phase 11.18 adds four more so the glyph artwork in
    // `SupportTypeMark.vue` carries no hex of its own: mark-ink, mark-pal,
    // mark-group-soft, mark-group-line. They fill a glyph, not a text/background
    // pair, so no G-18 contract row is owed for the four.
    //
    // 2026-10-15: 79 -> 81. The primary action fill split from the chrome role it aliased:
    // `--color-primary-action` and `--color-on-primary-action` are declared as aliases of the
    // brand-chrome pair, so both resolve in both themes with no dark re-declaration of their own.
    //
    // 2026-10-27: 94 -> 95. Measured, not assumed. The stylesheet at `d55927cd` already declares 95
    // unique `--color-*` names while this row still pinned 94, so the pin had drifted behind the
    // tree — the same failure this comment's history describes three times. The drift is not caused
    // by any 2026-10-27 mechanics work: `resources/css/app.css` is byte-identical to `d55927cd`
    // (no diff against HEAD), and the baseline run in the `td-wedge` worktree at that commit could
    // not reach this assertion because it dies earlier on the sandbox's Playwright temp-file write.
    // The number is therefore reconciled to what the stylesheet declares; the row is a tripwire for
    // an undeclared token, and a stale pin defeats it.
    $tokens = themeStaticColorTokens();

    // 2026-11-14 stat Slice A: +7 --color-stat-*-ink text-tier tokens (95 -> 102), each minted
    // at the lightest black-mix of its game base that clears 4.5:1 on panel and both tint fills.
    expect($tokens)->toHaveCount(102)
        ->and($tokens)->toContain('--color-goal')
        ->and($tokens)->toContain('--color-goal-line')
        ->and($tokens)->toContain('--color-on-risk')
        ->and($tokens)->toContain('--color-stat-speed')
        ->and($tokens)->toContain('--color-stat-group')
        ->and($tokens)->toContain('--color-stat-speed-ink')
        ->and($tokens)->toContain('--color-stat-group-ink');
});

/*
 * Rule 36 (primitive-reconciliation.md section 5): every `var(--...)` in app.css names a
 * custom property app.css declares. An undefined custom property inherits rather than
 * errors, so this is a source-level guard for the same failure the rendered gate catches
 * for declared names. Added 2026-10-22 (Phase 2.4).
 */
it('resolves every var() reference in app.css to a declared custom property', function (): void {
    $css = (string) file_get_contents(base_path('resources/css/app.css'));
    $css = (string) preg_replace('#/\*.*?\*/#s', '', $css);

    preg_match_all('/--([a-z0-9-]+)\s*:/', $css, $declared);
    preg_match_all('/var\(\s*(--[a-z0-9-]+)/', $css, $used);

    $declaredNames = array_unique($declared[1]);
    $usedNames = array_unique(array_map(static fn (string $name): string => substr($name, 2), $used[1]));

    $unresolved = array_values(array_diff($usedNames, $declaredNames));

    expect($unresolved)->toBe([], 'app.css references a custom property it never declares: '.implode(', ', $unresolved));
});

/*
 * OD-CAS P4: the character-accent registry keys on `data-theme` values the resolver actually writes.
 *
 * The registry shipped naming the palettes (`data-theme='daybreak'`, `data-theme='midnight'`) while
 * `useAppearance()` and `app.blade.php` write `light` / `dark` / `eva01` or nothing at all. No
 * document ever carried those two strings, so all six blocks were dead and a Trainer's accent
 * changed nothing on screen. A source-level gate is the cheap half: the attribute values are a
 * closed set, and the set is the resolver's, not the palette's.
 */
it('keys the character-accent registry on a theme value the resolver writes', function (): void {
    $css = (string) file_get_contents(base_path('resources/css/app.css'));
    $css = (string) preg_replace('#/\*.*?\*/#s', '', $css);

    // Every accent block is `html[...][data-character-accent=...]`. Take the attribute selectors off
    // the front of each rule and read the `data-theme` value out of them, if any.
    preg_match_all('/^html([^{]*)\[data-character-accent=/m', $css, $prefixes);

    $named = [];
    foreach ($prefixes[1] as $prefix) {
        if (preg_match_all("/data-theme='([a-z0-9-]+)'/", $prefix, $m) > 0) {
            $named = array_merge($named, $m[1]);
        }
    }
    $named = array_values(array_unique($named));

    // The resolver's closed set: `Preference::resolvedTheme()` allows these, and null means the
    // attribute is absent, which is the light ramp. Neither standalone base may match an overlay.
    $unknown = array_values(array_diff($named, ['light', 'dark']));

    expect($prefixes[1])->toHaveCount(20, 'each of the ten accents must have one light and one dark selector')
        ->and($unknown)->toBe([], 'the accent registry keys on a theme value the resolver never writes: '.implode(', ', $unknown));
});

/**
 * The non-colour scale tokens (plan 1.1).
 *
 * The count gate above reads `--color-*` only, so the ratified radius scale and the overlay
 * shadow were declared but unprotected: deleting `--radius-md` left the suite green while every
 * card lost its corner. Values are quoted from the owner amendment `DESIGN.md` §2.3 signed
 * 2026-10-14 and from Phase 11.14's shadow, so a drift fails a test instead of a screen.
 *
 * No `--text-*` or `--spacing-*` scale is asserted here because none exists and declaring one is
 * not this slice's to make: `DESIGN.md` §2.2 signs Body `text-sm` (14px) and Critical
 * `text-3xl` (30px), and §2.3 signs "Tailwind default 0.25rem increments" for spacing. A type or
 * spacing token at the plan's 16/20/28 would re-litigate a signed amendment, which
 * `docs/research-scratch/PROCESS-PLANS.md` section `## implementation-backlog-2026-10-17.md`
 * §C leaves to the owner.
 */
it('declares the ratified radius scale and the overlay shadow in the static theme', function (): void {
    $block = themeStaticBlock();

    expect($block)
        ->toContain('--radius-sm: 6px')
        ->toContain('--radius-md: 16px')
        ->toContain('--radius-lg: 24px')
        ->toContain('--radius-xl: 16px')
        ->toContain('--radius-pill: 999px')
        ->toContain('--shadow-overlay');
});

/**
 * The decorative identity backdrop (2026-11-19, DESIGN.md §2.1).
 *
 * Three things can silently break it, and each has already broken it once:
 *
 * 1. The utility must paint the page fill, because the Inertia shell's root element used to
 *    re-paint `--color-page` opaquely above `body`, which made the whole slice inert in the app
 *    while the error blades (no such wrapper) still showed it.
 * 2. Light and dark must each resolve an `image-set`, and eva01 must resolve `none`: the light
 *    plate is wrong against the eva01 purple, so that theme is deliberately flat.
 * 3. No `mask` may return. A mask on `body` clips every descendant, so text inside the shell is
 *    faded with the art: measured, the dark rail labels fell to 1.05:1. The plate carries its own
 *    contrast instead (see tools/verify-backdrop.py), which is why there is nothing to mask.
 */
it('paints the identity backdrop from one body utility and keeps it unmasked', function (): void {
    $css = (string) file_get_contents(base_path('resources/css/app.css'));
    $shell = (string) file_get_contents(base_path('resources/views/app.blade.php'));
    $layout = (string) file_get_contents(base_path('resources/js/layouts/AppLayout.vue'));

    // One hook: the Blade body, which every entry document shares.
    expect($shell)->toContain('app-backdrop');

    // The plate is the page fill, and the shell wrapper must not re-paint over it.
    $utility = substr($css, (int) strpos($css, '@utility app-backdrop'));
    $utility = substr($utility, 0, (int) strpos($utility, '}'));
    expect($utility)
        ->toContain('background-color: var(--color-page)')
        ->toContain('background-image: var(--backdrop-image)')
        ->not->toContain('mask-image')
        ->not->toContain('opacity:');

    // The shell root: `text-ink` stays, an opaque `bg-page` would hide the art again.
    expect($layout)->toContain('flex min-h-screen text-ink');

    // Per-theme resolution: four plates, one per theme. eva01 used to opt out (`none`); the
    // 2026-11-19 Unit-01 commission gave it its own plate, so the opt-out is gone. The fourth is
    // `dreamers-dawn`, which paints the supplied original under a plum scrim rather than a webp.
    preg_match_all('/--backdrop-image:\s*([^;]+);/', $css, $matches);
    $resolved = array_map(static fn (string $value): string => trim($value), $matches[1]);

    expect($resolved)->toHaveCount(4);
    expect(implode(' ', $resolved))->toContain('backdrop-daybreak-1920.webp');
    expect(implode(' ', $resolved))->toContain('backdrop-midnight-1920.webp');
    expect(implode(' ', $resolved))->toContain('backdrop-eva01-1920.webp');
    // The fourth plate is the commissioned original, scrimmed, so its name is the png.
    expect(implode(' ', $resolved))->toContain('backdrop-dreamers-dawn.png');
    expect($resolved)->not->toContain('none');

    /*
     * AUD-20261208-UX-001 F-3: the plate must not survive print or a forced-colours mode.
     *
     * This is a FOURTH way to break the backdrop, and the `$utility` slice above cannot see it: that
     * slice stops at the first `}`, so it ends before the nested `@media` block that carries the
     * suppression. The rule shipped and nothing tested it, which is why it is asserted here.
     *
     * Two facts, both required. The plate drops in BOTH conditions — a printed page has no use for a
     * decorative duotone, and a forced-colours user has told the OS to replace the author's palette, so
     * repainting a photograph over their chosen colours is the one thing the mode exists to prevent.
     * And `background-color: var(--color-page)` is deliberately NOT inside the media query: the page
     * fill must survive, because a body with the art removed and no fill would fall back to the
     * user-agent canvas and break the G-18 pairs that were measured against `page`.
     */
    $mediaAt = strpos($css, '@media print, (forced-colors: active)');
    expect($mediaAt)->not->toBeFalse();

    $media = substr($css, (int) $mediaAt, 160);
    expect($media)
        ->toContain('background-image: none')
        ->toContain('background-attachment: scroll');

    // The fill stays outside the query, so it survives both conditions.
    $utilityFull = substr($css, (int) strpos($css, '@utility app-backdrop'));
    $fillAt = strpos($utilityFull, 'background-color: var(--color-page)');
    expect($fillAt)->not->toBeFalse();
    expect((int) $fillAt)->toBeLessThan((int) strpos($utilityFull, '@media print, (forced-colors: active)'));
});

/*
 * AUD-20261208-UX-001 F-4: EVA-01's signature colour must reach every card structurally.
 *
 * The requirement is not "the accent is green somewhere" -- it is that the theme's own colour shows
 * up on every card regardless of which component drew it, so it cannot be lost by editing a
 * component. `--rule-card-head` is that channel: `.card > h2` borders with it (app.css:1782), so the
 * colour arrives structurally through one custom property rather than through per-component styling.
 *
 * Two themes carry it, and both are asserted by NAME rather than by count: `eva01` because that is
 * what F-4 asked for, and `dreamers-dawn` because it is the second green-based base and would
 * otherwise silently lose the treatment. The base `:root` block must stay `rule-soft` -- if it
 * turned green, every light-theme card would inherit a signature colour its palette does not contain.
 *
 * Reading the file rather than the computed style is what is available under gate #294; the rendered
 * question ("is the h2 underline actually green in eva01") remains outstanding.
 */
it('routes each theme\'s signature card colour through one custom property', function (): void {
    $css = (string) file_get_contents(base_path('resources/css/app.css'));
    $lines = preg_split('/\R/', $css) ?: [];

    // Walk the top-level theme selectors so each declaration is attributed to its own block.
    $marks = [];

    foreach ($lines as $index => $line) {
        if (preg_match('/^\s*(:root|html\[data-theme=.[a-z0-9-]+.\])/', $line, $match) === 1) {
            $marks[] = ['line' => $index + 1, 'selector' => trim($match[1])];
        }
    }

    $owners = [];

    foreach ($lines as $index => $line) {
        if (! str_contains($line, '--rule-card-head:')) {
            continue;
        }

        $owner = '(none)';

        foreach ($marks as $mark) {
            if ($mark['line'] <= $index + 1) {
                $owner = $mark['selector'];
            }
        }

        // Split on the FIRST colon only, then drop the declaration's trailing semicolon. The value
        // itself contains no colon, but it does end in ';', which would otherwise be compared.
        $value = explode(':', $line, 2)[1] ?? '';
        $owners[$owner] = rtrim(trim($value), ';');
    }

    // Base stays neutral; the two green bases carry green.
    expect($owners[':root'] ?? null)->toBe('var(--color-rule-soft)');
    expect($owners["html[data-theme='eva01']"] ?? null)->toBe('var(--color-green)');
    expect($owners["html[data-theme='dreamers-dawn']"] ?? null)->toBe('var(--color-green)');

    // The channel has exactly one consumer: the card header rule. A second consumer would mean the
    // property is doing two jobs and the "structural, not per-component" claim would stop being true.
    expect(substr_count($css, 'var(--rule-card-head)'))->toBe(1)
        ->and($css)->toContain('border-bottom:1px solid var(--rule-card-head)');
});

/*
 * The surfaces nobody drew: the global focus ring, selection fill and caret.
 *
 * AUD-20261208-UX-001 records that "no keyboard, focus, contrast ... evidence exists", and nothing in
 * the Feature suite mentioned `focus-visible`, `outline-offset` or the ring token before this case.
 * Every keyboard path in the application depends on the block below, and it is a single stylesheet
 * rule: delete or weaken it and every control on every screen loses its focus indication, with no
 * evaluator to notice under gate #294.
 *
 * Three things are asserted, because three different regressions are possible.
 *
 * 1. The ring exists, is 2px, uses `--color-ring`, and carries a positive offset. An outline with no
 *    offset sits flush against the control's own border and reads as a second border rather than as
 *    a focus state; the offset is what separates them.
 * 2. The ring colour is seeded at rest on the focusable set. BO-011 measured this: `transition-colors`
 *    includes `outline-color`, so without the seed the ring animated from `currentColor` over 150ms
 *    and the first painted frame showed the wrong colour on six elements of /review/10.
 * 3. The ring token resolves in every theme, and differs between light and dark. A ring equal to the
 *    page fill would be invisible on exactly the surfaces it exists for.
 *
 * All of it is a source contract. Whether the ring is actually perceivable on a given surface is a
 * contrast measurement, and the G-18 pairs in this file cover the tokens it is drawn from.
 */
it('keeps one global focus ring, seeded at rest, resolving per theme', function (): void {
    $css = (string) file_get_contents(base_path('resources/css/app.css'));

    // 1. The ring itself.
    expect($css)->toMatch('/@layer base \{\s*:focus-visible \{\s*outline: 2px solid var\(--color-ring\);\s*outline-offset: 2px;/s');

    // 2. Seeded at rest, on the focusable set, in the base layer so a utility can still win.
    expect($css)->toMatch('/:where\(a, button, input, select, textarea, summary, \[tabindex\]\) \{\s*outline-color: var\(--color-ring\);/s');

    // No `!important` on the ring: a component's own focus utility must be able to override it.
    $baseAt = (int) strpos($css, ':focus-visible {');
    expect($baseAt)->toBeGreaterThan(0);
    expect(substr($css, $baseAt, 120))->not->toContain('!important');

    // 3. The token resolves per theme, and light and dark do not share a value.
    preg_match_all('/--color-ring:\s*([^;]+);/', $css, $matches);
    $values = array_map(static fn (string $v): string => trim($v), $matches[1]);

    expect($values)->not->toBeEmpty();

    foreach ($values as $value) {
        // A ring defined as an alias must still point at a declared token, never at a bare word.
        if (str_starts_with($value, 'var(')) {
            expect($css)->toContain(str_replace(['var(', ')'], '', $value).':');
        }
    }

    $distinct = array_values(array_unique($values));
    expect(count($distinct))->toBeGreaterThan(1, 'light and dark must not share one ring colour');
});

/*
 * The Preferences composition's breakpoints, which are zoom/reflow behaviour expressed as CSS.
 *
 * AUD-20261208-UX-001 §"What this audit does NOT establish" lists "zoom/reflow" among the evidence
 * that does not exist. For this screen that gap is entirely covered by `tests/browser/preferences.spec.ts`,
 * which gate #294 keeps off this candidate — so nothing at source held the composition at all.
 *
 * What is worth holding is not the pixel values but the two invariants a redesign can break silently:
 *
 * 1. **The container is the form, not the viewport.** `container-name: prefs` on `.prefs-bento-shell`
 *    and every query written `@container prefs`. A plain `@media` would measure the window instead of
 *    the usable content width, so the layout would flip at the wrong place on a wide shell with a
 *    collapsed rail — the reason the comment says "not the viewport".
 * 2. **Every 12-track row sums to 12.** The approved spans are 4/8, 8/4 and 6/3/3. A row that sums to
 *    11 leaves a gap; one that sums to 13 wraps and silently reorders the cards. Neither is visible
 *    without measuring, and both are arithmetic.
 *
 * The spans are read off the source and grouped by the rows the stylesheet's own comment declares, so
 * a card added to the wide layout has to be accounted for here rather than just appearing.
 */
it('keeps the Preferences composition on a container query with 12-track rows that sum to 12', function (): void {
    $css = (string) file_get_contents(base_path('resources/css/app.css'));

    // 1. The named container, and the wide query written against it.
    expect($css)->toContain('container-name: prefs');
    expect($css)->toContain('@container prefs (min-width: 1280px)');
    expect($css)->toContain('@container prefs (min-width: 760px)');

    /*
     * No viewport-based query may govern the bento: that is the distinction the comment records.
     *
     * This has to be anchored to the GRID block, not to the first occurrence of the query. Two
     * unrelated rules legitimately share the `@container prefs (min-width: 1280px)` heading — the
     * 12-track grid at :1324 and the accent tiles' 4-up grid at :1399 — and an assertion that matched
     * either one stayed green while the grid block was rewritten to `@media`. I found that by
     * falsifying, not by reading: the mutation changed one declaration and the other kept the case
     * passing. The comment below the heading is what identifies the grid block.
     */
    expect($css)->toMatch('/\/\* Wide: the 12-track bento[^*]*\*\/\s*@container prefs \(min-width: 1280px\) \{/s');

    $gridAt = (int) strpos($css, '@container prefs (min-width: 1280px)');
    expect($gridAt)->toBeGreaterThan(0);
    expect(substr($css, $gridAt, 1400))->not->toContain('@media');

    // The accent tiles' own 4-up breakpoint, which is a separate container rule on the same heading.
    expect($css)->toContain("@container prefs (min-width: 1280px) {\n    .prefs-bento[data-prefs-layout='wide'] [data-prefs-section='accents'] > [role='radiogroup'] {");

    // 2. Seven sections, spans summing to 12 per declared row.
    preg_match_all(
        "/\[data-prefs-section='([a-z]+)'\] \{ grid-column: span (\d+); \}/",
        $css,
        $matches,
        PREG_SET_ORDER,
    );

    $spans = [];

    foreach ($matches as $match) {
        // Only the wide block's declarations reach here; the array is keyed by section so a duplicate
        // declaration shows up as an overwrite rather than as a second entry.
        $spans[$match[1]] = (int) $match[2];
    }

    expect(array_keys($spans))->toBe(
        ['layout', 'theme', 'accents', 'dashboard', 'targets', 'general', 'data'],
        'the wide layout declares seven sections, in the order the composition draws them',
    );

    // The three rows the stylesheet's own comment names: 4/8, 8/4, 6/3/3.
    $rows = [
        ['layout', 'theme'],
        ['accents', 'dashboard'],
        ['targets', 'general', 'data'],
    ];

    foreach ($rows as $index => $row) {
        $sum = 0;

        foreach ($row as $section) {
            $sum += $spans[$section];
        }

        expect($sum)->toBe(12, 'wide row '.($index + 1).' must fill the 12-track grid exactly');
    }
});

/*
 * The global reduced-motion kill-switch (WCAG 2.2 AA, design-2.0 §43).
 *
 * C2 of PLAN-V3-RELEASE-QUALIFICATION asks for reduced motion to be verified. The rail's own width
 * transition carries `motion-reduce:transition-none` and KeyboardPathTest pins that, but the rule that
 * covers *everything else* — every transition and animation any component adds — is one media block at
 * app.css:1622 and it had no evaluator at all.
 *
 * Four declarations are required together, and each does a different job:
 *
 *  - `animation-duration` and `transition-duration` at 0.01ms rather than 0: a true zero makes
 *    `transitionend`/`animationend` behaviour differ across engines and can strand a listener waiting
 *    for an event that never fires.
 *  - `animation-iteration-count: 1` because a looping animation at 0.01ms still loops forever, and a
 *    perpetual repaint is exactly what the setting exists to stop.
 *  - `scroll-behavior: auto` because a smooth scroll is motion too, and it is the one motion this rule
 *    would otherwise miss entirely — `scroll-behavior` is an inherited property, not a transition.
 *
 * The `*` selector matters as much as the declarations: scoping this to a list of known components
 * would leave every future component uncovered, which is the failure mode the stylesheet's own
 * comment names ("the guard for any transition a later slice adds").
 */
it('keeps a global reduced-motion kill-switch covering every element', function (): void {
    $css = (string) file_get_contents(base_path('resources/css/app.css'));

    $at = (int) strpos($css, '@media (prefers-reduced-motion: reduce)');
    expect($at)->toBeGreaterThan(0);

    $block = substr($css, $at, 420);

    // Universal coverage: the element, and both pseudo-element families.
    expect($block)->toContain('*,')
        ->and($block)->toContain('*::before,')
        ->and($block)->toContain('*::after');

    // The four declarations, each required for a different reason (see the case comment).
    expect($block)
        ->toContain('animation-duration: 0.01ms !important')
        ->toContain('animation-iteration-count: 1 !important')
        ->toContain('transition-duration: 0.01ms !important')
        ->toContain('scroll-behavior: auto !important');
});

/*
 * `color-scheme`, which is the declaration C2's "print" half actually depends on.
 *
 * C2 lists "print, forced colours" beside overflow, and the shipped answer to that pair is the
 * backdrop's `@media print, (forced-colors: active)` block, which §2aj guards. There is deliberately no
 * print stylesheet — building one would be an unapproved redesign — so what is left to hold is the
 * property that tells the browser how to render its OWN surfaces: native form controls, scrollbars and
 * the canvas it paints behind the page.
 *
 * That matters most when printing a dark theme. Without `color-scheme: dark` on the dark bases the UA
 * paints light controls over a dark page; with it, the UA knows the page expects a dark scheme and a
 * print renderer has a stated scheme to fall back from. Getting it wrong is invisible on screen and
 * obvious on paper, which is exactly the kind of defect no source evaluator was watching for.
 *
 * The invariant is simple and total: the light base declares `light`, and every dark base declares
 * `dark`. Nothing may omit it, because an omitted `color-scheme` inherits the UA default silently.
 */
it('declares a color-scheme on every theme base', function (): void {
    $css = (string) file_get_contents(base_path('resources/css/app.css'));
    $lines = preg_split('/\R/', $css) ?: [];

    $marks = [];

    foreach ($lines as $index => $line) {
        if (preg_match('/^\s*(:root|html\[data-theme=.[a-z0-9-]+.\])/', $line, $match) === 1) {
            $marks[] = ['line' => $index + 1, 'selector' => trim($match[1])];
        }
    }

    $schemes = [];

    foreach ($lines as $index => $line) {
        if (preg_match('/^\s*color-scheme:\s*(\w+)/', $line, $match) !== 1) {
            continue;
        }

        $owner = '(none)';

        foreach ($marks as $mark) {
            if ($mark['line'] <= $index + 1) {
                $owner = $mark['selector'];
            }
        }

        $schemes[$owner] = $match[1];
    }

    // The light base, then the three dark bases it overrides.
    expect($schemes[':root'] ?? null)->toBe('light');
    expect($schemes["html[data-theme='dark']"] ?? null)->toBe('dark');
    expect($schemes["html[data-theme='eva01']"] ?? null)->toBe('dark');
    expect($schemes["html[data-theme='dreamers-dawn']"] ?? null)->toBe('dark');

    // No theme block may be missing one: an omitted declaration inherits the UA default silently.
    $themed = array_filter(
        array_keys($schemes),
        static fn (string $selector): bool => str_starts_with($selector, 'html[data-theme='),
    );

    expect(count($themed))->toBe(3, 'every data-theme block declares its own color-scheme');
});

/**
 * Every `--color-*` token the static theme block declares is read from the stylesheet
 * via themeStaticColorTokens() (tests/Pest.php), shared with DesignDocEnforcementTest.
 */

/**
 * G-18's contract: the text/background combinations this system paints, and the
 * threshold each one owes.
 *
 * `text` marks a pair that carries copy, which owes WCAG 2.1 AA at 4.5:1 (D-10). The
 * pairs that do not carry copy owe 1.4.11's 3:1 instead: a selection boundary, a
 * progress fill and a state outline are information, but they are not text, and
 * holding them to 4.5:1 would fail every hairline in the system. A third threshold —
 * `hairline` at 1.2:1 — covers decorative overlays and brand-tint fills that are
 * neither text nor boundary: they owe no WCAG threshold but must not be invisible.
 *
 * Membership is the recovered R9 browser pass: the pairs `DESIGN-CORPUS.md` §3.4
 * and §3.7 list as approved, the calendar, capsule and stat-band rows measured in
 * the slice-2 and slice-3 verification records, and the energy-band, advisory,
 * delta and failure-chip rows measured in slice-5. Ratios were transcribed there
 * from `getComputedStyle` on the rendered element per D-288, not from a source
 * hex. The retired `on-green` pair is absent because owner ruling R-2 retired
 * `--color-on-green` with its only consumer on 2026-10-09, so what this list
 * counted was 19 rather than 20; 2026-10-13 adds `ink-muted on raised` and
 * `ink-muted on panel` (cockpit/wizard UI audit 2026-10-12 §2.9), making it 21.
 *
 * 2026-10-22: FQ-01..FQ-05 extend the list. FQ-01 (re-spell) adds no new pair —
 * `rule on page` is already here at 3:1. FQ-02 adds `pick-line on raised` at 3:1
 * (boundary). FQ-04 adds `on-risk on risk` at 4.5:1 (text; `--color-on-risk` is
 * minted in step 2.2). FQ-05 adds seven `stat-* on raised` pairs at 3:1 (boundary;
 * the seven `--color-stat-*` tokens are minted in step 2.2). Two hairline rows are
 * added: `brand-accent on brand-chrome` at 1.2:1 and `scrim on page` at 1.2:1.
 *
 * @return array<string, array{foreground: string, background: string, type: string}>
 */
function g18ContractPairs(): array
{
    return [
        // Body ink on the surfaces it is set on.
        'ink on panel' => ['foreground' => 'ink', 'background' => 'panel', 'type' => 'text'],
        'ink on raised' => ['foreground' => 'ink', 'background' => 'raised', 'type' => 'text'],
        'ink-muted on sunken' => ['foreground' => 'ink-muted', 'background' => 'sunken', 'type' => 'text'],
        // 2026-10-13: the muted tier's heaviest consumers print on raised and panel
        // (raised-cell labels, panel sub-copy), so both pairings join the contract
        // (cockpit/wizard UI audit 2026-10-12 §2.9) instead of staying hand-computed.
        'ink-muted on raised' => ['foreground' => 'ink-muted', 'background' => 'raised', 'type' => 'text'],
        'ink-muted on panel' => ['foreground' => 'ink-muted', 'background' => 'panel', 'type' => 'text'],

        // Per-stat band tints: wayfinding, never identity (D-113, D-114).
        'ink on tint-speed' => ['foreground' => 'ink', 'background' => 'tint-speed', 'type' => 'text'],
        'ink on tint-stamina' => ['foreground' => 'ink', 'background' => 'tint-stamina', 'type' => 'text'],
        'ink on tint-power' => ['foreground' => 'ink', 'background' => 'tint-power', 'type' => 'text'],
        'ink on tint-guts' => ['foreground' => 'ink', 'background' => 'tint-guts', 'type' => 'text'],
        'ink on tint-wit' => ['foreground' => 'ink', 'background' => 'tint-wit', 'type' => 'text'],
        'ink on tint-sp' => ['foreground' => 'ink', 'background' => 'tint-sp', 'type' => 'text'],

        // Fills with their own ink, the pair each one exists for.
        'ink on green-tint' => ['foreground' => 'ink', 'background' => 'green-tint', 'type' => 'text'],
        // 2026-11-19: StatusPill's soft tier is `bg-green-tint text-green-deep`, so the pair that
        // actually prints on that fill is green-deep, not ink. eva01 measured 3.49:1 here while the
        // list carried only the `ink` row (6.41:1) and reported a pass on a pill nobody can read.
        // The token was stepped to #254A29 and this row is what keeps it honest.
        'green-deep on green-tint' => ['foreground' => 'green-deep', 'background' => 'green-tint', 'type' => 'text'],
        'ink-strong on raised' => ['foreground' => 'ink-strong', 'background' => 'raised', 'type' => 'text'],
        'on-chrome on chrome' => ['foreground' => 'on-chrome', 'background' => 'chrome', 'type' => 'text'],
        'on-pick on pick' => ['foreground' => 'on-pick', 'background' => 'pick', 'type' => 'text'],
        'on-pick on green' => ['foreground' => 'on-pick', 'background' => 'green', 'type' => 'text'],

        // FQ-04: white ink on the themed risk fill. `--color-on-risk` is minted in
        // step 2.2; in light it is #FFFFFF (10.89:1 on dark --risk) and in dark it
        // is #121013 (on light --risk #FF7E8C). Both clear 4.5:1 once the token exists.
        'on-risk on risk' => ['foreground' => 'on-risk', 'background' => 'risk', 'type' => 'text'],

        // Deltas and the goal cell: never colour-only (D-12, §6.16b).
        'up on panel' => ['foreground' => 'up', 'background' => 'panel', 'type' => 'text'],
        'down on raised' => ['foreground' => 'down', 'background' => 'raised', 'type' => 'text'],
        'goal on raised' => ['foreground' => 'goal', 'background' => 'raised', 'type' => 'boundary'],
        'goal-line on raised' => ['foreground' => 'goal-line', 'background' => 'raised', 'type' => 'boundary'],

        // The progress fill on its own track, the one repair the pass caught.
        'green-deep on sunken' => ['foreground' => 'green-deep', 'background' => 'sunken', 'type' => 'boundary'],

        // Card boundary: border-rule on page (WCAG 1.4.11 non-text, 3:1).
        'rule on page' => ['foreground' => 'rule', 'background' => 'page', 'type' => 'boundary'],

        // FQ-02: the selection boundary on a raised surface. `--color-pick-line` is
        // the gold hairline that marks the live pick; it is a non-text boundary at 3:1.
        'pick-line on raised' => ['foreground' => 'pick-line', 'background' => 'raised', 'type' => 'boundary'],

        // FQ-05: seven stat-colour boundaries on a raised surface. The seven
        // `--color-stat-*` tokens are minted in step 2.2 at the §3 values; each is
        // a non-text boundary at 3:1 (computed 4.24–6.23:1 in §3).
        'stat-speed on raised' => ['foreground' => 'stat-speed', 'background' => 'raised', 'type' => 'boundary'],
        'stat-stamina on raised' => ['foreground' => 'stat-stamina', 'background' => 'raised', 'type' => 'boundary'],
        'stat-power on raised' => ['foreground' => 'stat-power', 'background' => 'raised', 'type' => 'boundary'],
        'stat-guts on raised' => ['foreground' => 'stat-guts', 'background' => 'raised', 'type' => 'boundary'],
        'stat-wit on raised' => ['foreground' => 'stat-wit', 'background' => 'raised', 'type' => 'boundary'],
        'stat-pal on raised' => ['foreground' => 'stat-pal', 'background' => 'raised', 'type' => 'boundary'],
        'stat-group on raised' => ['foreground' => 'stat-group', 'background' => 'raised', 'type' => 'boundary'],

        // 2026-11-14 stat Slice A: the stat text tier on its own tint fills. Each
        // --color-stat-*-ink was minted at the lightest black-mix of its game base
        // hex that clears 4.5:1 on panel, its --color-tint-* fill and its
        // --color-stat-*-bg fill (computed 4.53-5.33:1 at minting); the five tint
        // rows here are the binding pairs. pal/group have no tint token, so their
        // rows measure on the panel.
        'stat-speed-ink on tint-speed' => ['foreground' => 'stat-speed-ink', 'background' => 'tint-speed', 'type' => 'text'],
        'stat-stamina-ink on tint-stamina' => ['foreground' => 'stat-stamina-ink', 'background' => 'tint-stamina', 'type' => 'text'],
        'stat-power-ink on tint-power' => ['foreground' => 'stat-power-ink', 'background' => 'tint-power', 'type' => 'text'],
        'stat-guts-ink on tint-guts' => ['foreground' => 'stat-guts-ink', 'background' => 'tint-guts', 'type' => 'text'],
        'stat-wit-ink on tint-wit' => ['foreground' => 'stat-wit-ink', 'background' => 'tint-wit', 'type' => 'text'],
        'stat-pal-ink on panel' => ['foreground' => 'stat-pal-ink', 'background' => 'panel', 'type' => 'text'],
        'stat-group-ink on panel' => ['foreground' => 'stat-group-ink', 'background' => 'panel', 'type' => 'text'],

        // Track 2-D brand and status additions (Phase 11.16). Each new role owes a
        // measured G-18 pair; values are the ruling's starting draft and these rows
        // are the gate. Failures here mean a token needs stepping, never that a row
        // is removed (addendum prohibition 1).
        'on-brand-chrome on brand-chrome' => ['foreground' => 'on-brand-chrome', 'background' => 'brand-chrome', 'type' => 'text'],
        'brand-accent-ink on page' => ['foreground' => 'brand-accent-ink', 'background' => 'page', 'type' => 'text'],
        'brand-accent-ink on raised' => ['foreground' => 'brand-accent-ink', 'background' => 'raised', 'type' => 'text'],
        'brand-accent-ink on sunken' => ['foreground' => 'brand-accent-ink', 'background' => 'sunken', 'type' => 'text'],
        'brand-accent-ink on brand-accent-soft' => ['foreground' => 'brand-accent-ink', 'background' => 'brand-accent-soft', 'type' => 'text'],
        'status-positive-ink on status-positive' => ['foreground' => 'status-positive-ink', 'background' => 'status-positive', 'type' => 'text'],
        'status-caution-ink on status-caution' => ['foreground' => 'status-caution-ink', 'background' => 'status-caution', 'type' => 'text'],
        'ink-muted on brand-accent-soft' => ['foreground' => 'ink-muted', 'background' => 'brand-accent-soft', 'type' => 'text'],
        'ink-strong on brand-accent-soft' => ['foreground' => 'ink-strong', 'background' => 'brand-accent-soft', 'type' => 'text'],

        // Hairline row (1.2:1): a decorative brand-tint fill on a chrome surface
        // that is neither text nor boundary. It owes no WCAG threshold but must not
        // vanish against the chrome it sits on.
        'brand-accent on brand-chrome' => ['foreground' => 'brand-accent', 'background' => 'brand-chrome', 'type' => 'hairline'],

    ];
}

/**
 * The nine grade-badge fills, each measured against `ink-strong`.
 *
 * Nine letters, not seventeen: `config/scenarios.php` bands every stat at 50-point
 * half-steps and emits the nine letters these tokens are named for. White on the
 * light fills measures 1.20-1.44 and is banned (G-47), so the ink is `ink-strong`
 * in both themes.
 *
 * @return array<int, string>
 */
function g18GradeBadgeTokens(): array
{
    return [
        'grade-g', 'grade-f', 'grade-e', 'grade-d', 'grade-c',
        'grade-b', 'grade-a', 'grade-s', 'grade-ss',
    ];
}

/**
 * The script that resolves a token list in a given theme.
 *
 * `getPropertyValue` on `documentElement` returns the *specified* value, which can
 * be a hex, a `color-mix()` or a keyword, so it is normalised by routing it through
 * a probe element's `color` and reading the computed value back: that is the one
 * form the browser cannot leave half-resolved. An empty string is returned as an
 * empty string rather than by falling back to the probe's inherited colour, which
 * is the silent false pass D-288 was written about.
 */
function resolvedTokenScript(array $names, string $theme, ?string $accent = null): string
{
    return sprintf(
        '(() => {'
        .'document.documentElement.dataset.theme = %s;'
        .'if (%s === null) { delete document.documentElement.dataset.characterAccent; }'
        .'else { document.documentElement.dataset.characterAccent = %s; }'
        .'const root = getComputedStyle(document.documentElement);'
        .'const probe = document.createElement("span");'
        .'probe.style.cssText = "position:absolute;left:-9999px;top:0";'
        .'document.body.appendChild(probe);'
        .'const read = (name) => {'
        .'  const raw = root.getPropertyValue(name).trim();'
        .'  if (raw === "") { return { raw: "", resolved: "" }; }'
        .'  probe.style.color = ""; probe.style.color = raw;'
        .'  return { raw: raw, resolved: getComputedStyle(probe).color };'
        .'};'
        .'const out = {};'
        .'for (const name of %s) { out[name] = read(name); }'
        .'probe.remove();'
        .'return out;'
        .'})()',
        json_encode($theme),
        json_encode($accent),
        json_encode($accent),
        json_encode(array_values($names)),
    );
}

/**
 * An `rgb()` / `rgba()` computed value as its three channels, or null if it is not
 * a colour at all.
 *
 * @return array<int, int>|null
 */
function parseComputedColor(string $value): ?array
{
    if (preg_match('/^rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)/i', $value, $matches) === 1) {
        return [
            (int) round((float) $matches[1]),
            (int) round((float) $matches[2]),
            (int) round((float) $matches[3]),
        ];
    }

    return null;
}

/**
 * WCAG 2.1 relative luminance, linearising each channel exactly as
 * `DESIGN-CORPUS.md` §3.4 states the formula.
 *
 * @param  array<int, int>  $rgb
 */
function relativeLuminance(array $rgb): float
{
    $channels = array_map(
        static function (int $channel): float {
            $component = $channel / 255;

            return $component <= 0.03928 ? $component / 12.92 : (($component + 0.055) / 1.055) ** 2.4;
        },
        $rgb,
    );

    return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * The WCAG 2.1 contrast ratio between two colours.
 *
 * @param  array<int, int>  $foreground
 * @param  array<int, int>  $background
 */
function contrastRatio(array $foreground, array $background): float
{
    $lighter = max(relativeLuminance($foreground), relativeLuminance($background));
    $darker = min(relativeLuminance($foreground), relativeLuminance($background));

    return ($lighter + 0.05) / ($darker + 0.05);
}

/**
 * Browser-based contrast and token-resolution gate (D-288, G-18).
 *
 * D-288 requires reading the resolved custom property rather than sampling through
 * an element that already has a colour, and treating empty as a failure: Tailwind
 * prunes an `@theme` token nothing references, an undefined `var()` then inherits
 * whatever the element had, and a naive probe reports a pass for a colour that was
 * never declared. The gate therefore reads every token off `documentElement` in
 * both themes and fails on the first empty one.
 *
 * G-18 is D-10 applied per theme (D-103): every pair in `g18ContractPairs()` clears
 * 4.5:1 for text or 3:1 for a non-text boundary in light *and* dark, with no
 * component that only works in one of them.
 */
/**
 * The themes the G-18 browser gate measures. `eva01` joined on 2026-10-24 when the owner
 * asked for the standalone third palette to be covered by the same gate. Its `rule on page`
 * row is omitted in the pair loop below: the request's exact rule #65508E measures 2.70:1
 * on the exact page #1A1025, and the owner accepted that value rather than step it.
 *
 * @return list<string>
 */
function contrastThemes(): array
{
    return ['light', 'dark', 'eva01', 'dreamers-dawn'];
}

describe('browser contrast and token resolution (D-288, G-18)', function (): void {
    beforeEach(function (): void {
        if (! class_exists(Browser::class)) {
            $this->markTestSkipped('Playwright browser driver not installed; skipping D-288/G-18 browser gate.');
        }

        /*
         * `tests/Pest.php` strips `@vite` from every Feature test so the suite
         * needs no build manifest. This gate reads resolved custom properties, so
         * it needs the real sheet: without it the rendered HTML carries no
         * stylesheet at all, every `getPropertyValue` returns an empty string, and
         * D-288's "fail on empty" fires on a missing asset rather than on a
         * missing token. Restoring the facade puts the built manifest back, and the
         * browser server serves `public/build` as a static file.
         */
        $this->withVite();
    });

    it('resolves every declared token in both themes and fails on empty', function (): void {
        $page = visit('/umamusume');
        $names = themeStaticColorTokens();

        // Same reconciled pin as the static count above (2026-10-27: 94 -> 95, measured against the
        // stylesheet, not against the tree's history; the two rows must not disagree.
        // 2026-11-14 stat Slice A: +7 --color-stat-*-ink tokens, 95 -> 102 in both rows).
        expect($names)->toHaveCount(102);

        foreach (contrastThemes() as $theme) {
            /** @var array<string, array{raw: string, resolved: string}> $resolved */
            $resolved = (array) $page->script(resolvedTokenScript($names, $theme));

            $empty = [];
            $unparsable = [];

            foreach ($names as $name) {
                $value = $resolved[$name]['raw'] ?? '';

                if ($value === '') {
                    $empty[] = $name;

                    continue;
                }

                if (parseComputedColor($resolved[$name]['resolved'] ?? '') === null) {
                    $unparsable[] = $name.' ('.$value.')';
                }
            }

            expect($empty)->toBe([], sprintf(
                '%s theme leaves %d declared token(s) unresolved. A token Tailwind pruned resolves to nothing,'
                .' and an undefined var() inherits silently, so a contrast probe would report someone else\'s colour.'
                .' @theme static is what prevents this (D-288).',
                $theme,
                count($empty),
            ));

            expect($unparsable)->toBe([], sprintf(
                '%s theme resolved %d token(s) to something that is not a colour.',
                $theme,
                count($unparsable),
            ));
        }
    });

    it('asserts the G-18 pair list matches the design contract', function (): void {
        $page = visit('/umamusume');

        $pairs = g18ContractPairs();
        $badges = g18GradeBadgeTokens();

        expect($pairs)->toHaveCount(49)
            ->and($badges)->toHaveCount(9)
            ->and(array_keys($pairs))->toBe([
                'ink on panel', 'ink on raised', 'ink-muted on sunken', 'ink-muted on raised', 'ink-muted on panel',
                'ink on tint-speed', 'ink on tint-stamina', 'ink on tint-power', 'ink on tint-guts', 'ink on tint-wit',
                'ink on tint-sp', 'ink on green-tint', 'green-deep on green-tint', 'ink-strong on raised', 'on-chrome on chrome',
                'on-pick on pick', 'on-pick on green', 'on-risk on risk', 'up on panel', 'down on raised',
                'goal on raised', 'goal-line on raised', 'green-deep on sunken', 'rule on page',
                'pick-line on raised',
                'stat-speed on raised', 'stat-stamina on raised', 'stat-power on raised',
                'stat-guts on raised', 'stat-wit on raised', 'stat-pal on raised', 'stat-group on raised',
                // 2026-11-14 stat Slice A: the stat text tier on its own tint fills. The five
                // tint pairs are the binding rows (4.56-4.98:1 computed at minting); pal/group
                // carry panel-only rows because those two types have no tint token.
                'stat-speed-ink on tint-speed', 'stat-stamina-ink on tint-stamina',
                'stat-power-ink on tint-power', 'stat-guts-ink on tint-guts',
                'stat-wit-ink on tint-wit',
                'stat-pal-ink on panel', 'stat-group-ink on panel',
                'on-brand-chrome on brand-chrome', 'brand-accent-ink on page',
                'brand-accent-ink on raised', 'brand-accent-ink on sunken',
                'brand-accent-ink on brand-accent-soft',
                'status-positive-ink on status-positive', 'status-caution-ink on status-caution',
                'ink-muted on brand-accent-soft', 'ink-strong on brand-accent-soft',
                'brand-accent on brand-chrome',
            ]);

        $roles = collect($pairs)
            ->flatMap(static fn (array $pair): array => [$pair['foreground'], $pair['background']])
            ->merge($badges)
            ->merge(['ink-strong'])
            ->unique()
            ->values()
            ->all();

        $names = array_map(static fn (string $role): string => '--color-'.$role, $roles);

        foreach (contrastThemes() as $theme) {
            /** @var array<string, array{raw: string, resolved: string}> $resolved */
            $resolved = (array) $page->script(resolvedTokenScript($names, $theme));

            $colors = [];

            foreach ($roles as $role) {
                $colors[$role] = parseComputedColor($resolved['--color-'.$role]['resolved'] ?? '');
            }

            expect(array_filter($colors, static fn (?array $rgb): bool => $rgb === null))->toBe([], sprintf(
                '%s theme left one or more contract roles unreadable; no ratio below it can be trusted.',
                $theme,
            ));

            foreach ($pairs as $label => $pair) {
                // 2026-11-19: the eva01 exemption that stood here (given `rule` #65508E at
                // 2.70:1 on the given page #1A1025) is retired with the purple-dominant ramp.
                // `rule` #8280AA on page #1B1B22 measures 4.63:1, so the row binds like any other.

                $ratio = contrastRatio($colors[$pair['foreground']], $colors[$pair['background']]);

                // Three-way threshold model (FQ-01..FQ-05, 2026-10-22):
                // text → 4.5:1 (WCAG 2.1 AA), boundary → 3:1 (WCAG 1.4.11 non-text),
                // hairline → 1.2:1 (decorative; owes no WCAG threshold but must not vanish).
                $threshold = match ($pair['type']) {
                    'text' => 4.5,
                    'boundary' => 3.0,
                    'hairline' => 1.2,
                };

                expect($ratio)->toBeGreaterThanOrEqual($threshold, sprintf(
                    '%s theme: the contract pair "%s" (--color-%s on --color-%s) measures %.2f:1, under the %.1f:1 %s'
                    .' threshold. Every ratio the corpus records for it clears this bar.',
                    $theme,
                    $label,
                    $pair['foreground'],
                    $pair['background'],
                    $ratio,
                    $threshold,
                    $pair['type'],
                ));
            }

            foreach ($badges as $badge) {
                $ratio = contrastRatio($colors[$badge], $colors['ink-strong']);

                expect($ratio)->toBeGreaterThanOrEqual(4.5, sprintf(
                    '%s theme: grade badge "%s" measures %.2f:1 against ink-strong, under the 4.5:1 the grade letter'
                    .' needs. White on these fills measures 1.20-1.44 and is banned (G-47).',
                    $theme,
                    $badge,
                    $ratio,
                ));
            }

            // D-2 (owner ruling A, 2026-10-22): #FFFFFF must fail on the nine grade
            // fills in light theme. White on these light fills measures 1.20–1.44:1,
            // far below the 4.5:1 text threshold, which is why the badge ink is
            // `ink-strong` and not white. In dark theme the grade fills darken and
            // some (e.g. grade-g) become dark enough that white passes — the ban is
            // still correct there because the badge ink is `ink-strong` for theme
            // consistency, not because white fails; the assertion only runs in light.
            if ($theme === 'light') {
                $whiteRgb = [255, 255, 255];

                foreach ($badges as $badge) {
                    $whiteRatio = contrastRatio($whiteRgb, $colors[$badge]);

                    expect($whiteRatio)->toBeLessThan(4.5, sprintf(
                        'light theme: white on grade badge "%s" measures %.2f:1, at or above 4.5:1. This would mean the'
                        .' G-47 ban on white ink is wrong and the badge ink should be revisited.',
                        $badge,
                        $whiteRatio,
                    ));
                }
            }
        }

        // Named-token coverage: --color-risk, --color-pick-line, and --color-ring
        // are referenced by the new pairs above and by the focus-ring base rule.
        // Each must resolve to a colour in both themes — an unresolved name would
        // inherit silently (D-288, rule 36), so these are resolved alongside the
        // contract pairs rather than assumed.
        $namedTokens = ['--color-risk', '--color-pick-line', '--color-ring'];

        foreach (contrastThemes() as $theme) {
            /** @var array<string, array{raw: string, resolved: string}> $resolved */
            $resolved = (array) $page->script(resolvedTokenScript($namedTokens, $theme));

            foreach ($namedTokens as $name) {
                $value = $resolved[$name]['raw'] ?? '';

                expect($value)->not->toBe('', sprintf(
                    '%s theme: %s resolved to an empty string. It is declared in app.css and must resolve.',
                    $theme,
                    $name,
                ));

                expect(parseComputedColor($resolved[$name]['resolved'] ?? ''))->not->toBeNull(sprintf(
                    '%s theme: %s resolved to "%s", which is not a colour.',
                    $theme,
                    $name,
                    $value,
                ));
            }
        }
    });

    /*
     * BO-004 (2026-11-15): `--color-risk` is set as *text* on three surfaces — the Dashboard's
     * `To do` pill sits on `panel`, the risk rail sits on `raised`, and the same token is printed
     * on `page`. The G-18 contract above pins `on-risk on risk` (ink on the fill) but never
     * measured the fill's own ink against the surfaces, so a risk colour could fail AA on every
     * one of them and the suite stayed green: `#FF4400` measured 3.66:1 on raised and 4.16:1 on
     * panel in dark before this row existed.
     *
     * This is a token-level invariant, not a browser behaviour, so it lives here rather than in a
     * Playwright spec: the ratio is a property of the two resolved values, and the page is only
     * the resolver. It is a separate case rather than three more rows in `g18ContractPairs()`
     * because that list's count and key order are themselves contracted (`:718-742`) and
     * `DesignDocEnforcementTest` re-reads them against DESIGN.md §10.
     */
    /*
     * OD-CAS P4 (2026-12-02): the character-accent registry changes four roles per (base, character)
     * and nothing measured them. G-18 covers the *base* `brand-accent-ink` on its surfaces, but an
     * accent block re-points `brand-accent-ink`, `brand-accent`, `primary-action` and
     * `on-primary-action`, so all twenty combinations require their own ink/fill measurements that no
     * contract row ever saw. The values are literal hex in app.css, so the ratio is a property of two
     * declared strings — but the *binding* one (which block wins for a given attribute pair) is only
     * answerable by the cascade, so this case drives the attributes on the live root and reads the
     * resolved properties back rather than diffing source text.
     *
     * `eva01` is absent by construction: the resolver removes `data-character-accent` under that
     * theme, so there is no accent/eva01 pair to measure.
     */
    it('keeps every character accent legible as text and as an action fill', function (): void {
        $page = visit('/umamusume');

        $combos = [
            'light' => Preference::CHARACTER_ACCENTS,
            'dark' => Preference::CHARACTER_ACCENTS,
        ];

        $surfaces = ['page', 'panel', 'raised', 'sunken', 'brand-accent-soft'];

        /*
         * Non-vacuity control. Every accent block falls back to the base theme value when the
         * attribute pair does not match, and the base pair also clears 4.5:1 (it is a contracted G-18
         * row), so a broken registry would pass a ratio-only gate. The base value is therefore read
         * with no attribute first, and each combination must move away from it.
         */
        $baseline = [];
        foreach (array_keys($combos) as $theme) {
            /** @var array<string, array{raw: string, resolved: string}> $base */
            $base = (array) $page->script(resolvedTokenScript(
                ['--color-brand-accent-ink', '--color-primary-action'],
                $theme,
            ));
            $baseline[$theme] = [
                'ink' => $base['--color-brand-accent-ink']['resolved'] ?? '',
                'action' => $base['--color-primary-action']['resolved'] ?? '',
            ];
        }

        foreach ($combos as $theme => $characters) {
            foreach ($characters as $character) {
                $names = array_merge(
                    [
                        '--color-brand-accent-ink', '--color-brand-accent',
                        '--color-primary-action', '--color-on-primary-action',
                    ],
                    array_map(static fn (string $role): string => '--color-'.$role, $surfaces),
                );

                /** @var array<string, array{raw: string, resolved: string}> $resolved */
                $resolved = (array) $page->script(
                    resolvedTokenScript($names, $theme, $character)
                );

                $accentInk = parseComputedColor($resolved['--color-brand-accent-ink']['resolved'] ?? '');
                $onAction = parseComputedColor($resolved['--color-on-primary-action']['resolved'] ?? '');
                $action = parseComputedColor($resolved['--color-primary-action']['resolved'] ?? '');

                expect($accentInk)->not->toBeNull(sprintf(
                    '%s/%s: --color-brand-accent-ink did not resolve to a colour, so the accent registry is dead for this pair.',
                    $theme,
                    $character,
                ));

                expect($onAction)->not->toBeNull(sprintf('%s/%s: --color-on-primary-action did not resolve.', $theme, $character));
                expect($action)->not->toBeNull(sprintf('%s/%s: --color-primary-action did not resolve.', $theme, $character));

                expect($resolved['--color-brand-accent-ink']['resolved'] ?? '')->not->toBe(
                    $baseline[$theme]['ink'],
                    sprintf(
                        '%s/%s: brand-accent-ink still resolves to the base theme value, so the accent block'
                        .' did not bind and the ratios below are measuring the base palette, not the accent.',
                        $theme,
                        $character,
                    ),
                );

                expect($resolved['--color-primary-action']['resolved'] ?? '')->not->toBe(
                    $baseline[$theme]['action'],
                    sprintf('%s/%s: primary-action still resolves to the base value; the accent block did not bind.', $theme, $character),
                );

                $actionRatio = contrastRatio($onAction, $action);
                expect($actionRatio)->toBeGreaterThanOrEqual(4.5, sprintf(
                    '%s/%s: on-primary-action on primary-action measures %.2f:1, under the 4.5:1 text ratio. '
                    .'That pair is button label ink on its own fill.',
                    $theme,
                    $character,
                    $actionRatio,
                ));

                foreach ($surfaces as $role) {
                    $surface = parseComputedColor($resolved['--color-'.$role]['resolved'] ?? '');

                    expect($surface)->not->toBeNull(sprintf('%s/%s: --color-%s did not resolve.', $theme, $character, $role));

                    $hover = array_map(
                        static fn (int $channel, int $background): int => (int) round($channel * 0.9 + $background * 0.1),
                        $action,
                        $surface,
                    );
                    expect(contrastRatio($onAction, $hover))->toBeGreaterThanOrEqual(4.5,
                        sprintf('%s/%s: action hover label on %s must remain legible.', $theme, $character, $role));
                    expect(contrastRatio($hover, $surface))->toBeGreaterThanOrEqual(3.0,
                        sprintf('%s/%s: action hover boundary on %s must remain distinguishable.', $theme, $character, $role));

                    $ratio = contrastRatio($accentInk, $surface);

                    expect($ratio)->toBeGreaterThanOrEqual(4.5, sprintf(
                        '%s/%s: brand-accent-ink on --color-%s measures %.2f:1, under the 4.5:1 WCAG AA text'
                        .' threshold. The accent ink is printed as text on this surface, so it owes the text'
                        .' ratio, not the 3:1 boundary ratio (G-18).',
                        $theme,
                        $character,
                        $role,
                        $ratio,
                    ));
                }
            }
        }
    });

    it('keeps --color-risk legible as text on every surface it is set on', function (): void {
        $page = visit('/umamusume');

        $surfaces = ['raised', 'panel', 'page'];
        $names = array_merge(
            ['--color-risk'],
            array_map(static fn (string $role): string => '--color-'.$role, $surfaces),
        );

        foreach (contrastThemes() as $theme) {
            /** @var array<string, array{raw: string, resolved: string}> $resolved */
            $resolved = (array) $page->script(resolvedTokenScript($names, $theme));

            $risk = parseComputedColor($resolved['--color-risk']['resolved'] ?? '');

            expect($risk)->not->toBeNull(sprintf(
                '%s theme: --color-risk did not resolve to a colour, so no ratio below it can be trusted.',
                $theme,
            ));

            foreach ($surfaces as $role) {
                $surface = parseComputedColor($resolved['--color-'.$role]['resolved'] ?? '');

                expect($surface)->not->toBeNull(sprintf(
                    '%s theme: --color-%s did not resolve to a colour.',
                    $theme,
                    $role,
                ));

                $ratio = contrastRatio($risk, $surface);

                expect($ratio)->toBeGreaterThanOrEqual(4.5, sprintf(
                    '%s theme: --color-risk on --color-%s measures %.2f:1, under the 4.5:1 WCAG AA text'
                    .' threshold. The risk hue is printed as text on this surface (BO-004), so it owes the'
                    .' text ratio, not the 3:1 boundary ratio.',
                    $theme,
                    $role,
                    $ratio,
                ));
            }
        }
    });

    /*
     * The card surface against the page behind it, measured and floored rather than
     * contracted at 3:1 (frontend-fidelity Slice 0.4, 2026-10-14).
     *
     * `app.css`'s dark override widened the `page`/`panel` step and this test is the
     * check that the widening holds and that the sanctioned separator still carries
     * WCAG 1.4.11. Three numbers matter here, and the third is the honest one:
     *
     *  1. `rule on page` clears 3:1 in both themes. That is the card boundary and the
     *     mechanism DESIGN.md §2.3 names first, and it is the row that actually owes the
     *     3:1 in the contract above.
     *  2. The dark `panel`/`page` step is floored at 1.25:1, up from the 1.04:1 the two
     *     surfaces read at before this slice. It is a floor, not the target, and moving
     *     it up requires a text token to move with it.
     *  3. The light step is floored at 1.05:1, which is where it was and stays. The
     *     light theme never had the dark theme's dissolution problem, and this slice did
     *     not touch its ramp.
     *
     * Why the surface step cannot be contracted at 3:1: a surface that carries
     * `--color-ink-muted` is already capped by the G-18 row `ink-muted on panel` at
     * 4.5:1, which bounds dark `panel` at a relative luminance of 0.0522. The contrast
     * formula's +0.05 floor means a pure black page against that bound still only
     * reaches 2.04:1, and light would have to be driven near-black to reach 3:1 against
     * its own panel. Reaching 3:1 on the surface means failing 4.5:1 on the text set on
     * it. So the target is recorded here as the arithmetic fact it is, and the rule
     * edge keeps the obligation it already clears.
     */
    it('measures the card surface step and keeps the rule edge above 3:1', function (): void {
        $page = visit('/umamusume');

        foreach (contrastThemes() as $theme) {
            /** @var array<string, array{raw: string, resolved: string}> $resolved */
            $resolved = (array) $page->script(resolvedTokenScript(
                ['--color-panel', '--color-page', '--color-rule'],
                $theme,
            ));

            $panel = parseComputedColor($resolved['--color-panel']['resolved'] ?? '');
            $pageColor = parseComputedColor($resolved['--color-page']['resolved'] ?? '');
            $rule = parseComputedColor($resolved['--color-rule']['resolved'] ?? '');

            expect($panel)->not->toBeNull()
                ->and($pageColor)->not->toBeNull()
                ->and($rule)->not->toBeNull();

            /** @var array<int, int> $panel */
            /** @var array<int, int> $pageColor */
            /** @var array<int, int> $rule */
            $surfaceStep = contrastRatio($panel, $pageColor);
            $boundaryStep = contrastRatio($rule, $pageColor);

            // The boundary, which is the part WCAG 1.4.11 asks about. Every theme binds since
            // 2026-11-19: eva01's old exemption (given `rule` at 2.70:1) died with the ramp change.
            expect($boundaryStep)->toBeGreaterThanOrEqual(3.0, sprintf(
                '%s theme: the card boundary (--color-rule on --color-page) measures %.2f:1, under the 3:1'
                .' WCAG 1.4.11 needs for the visual information identifying the component.',
                $theme,
                $boundaryStep,
            ));

            // The surface step, floored per theme at what each ramp was widened to.
            $floor = $theme === 'dark' ? 1.25 : 1.05;

            expect($surfaceStep)->toBeGreaterThanOrEqual($floor, sprintf(
                '%s theme: the card surface (--color-panel on --color-page) measures %.2f:1, under the %.2f:1'
                .' floor this slice widened the ramp to. 3:1 is not reachable here: a surface carrying'
                .' ink-muted is capped at 4.5:1 by the ink-muted contract row, which bounds dark panel at'
                .' a relative luminance of 0.0522, and even a pure black page against that bound only'
                .' reaches 2.04:1.',
                $theme,
                $surfaceStep,
                $floor,
            ));
        }
    });
});
