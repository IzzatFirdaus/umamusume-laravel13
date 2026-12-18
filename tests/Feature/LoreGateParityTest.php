<?php

declare(strict_types=1);
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

/*
 * The lore gates are one implementation now. The Makefile targets delegate to
 * tools/lore.php, so there is no second banned-pattern list to drift: the old
 * parity test compared two copies of the greps, and LORE-01 removed the copy
 * instead of teaching the test to tolerate it.
 *
 * What remains worth pinning is behaviour. These cases assert that the Makefile
 * target is the delegation line and nothing else, that the runner still declares
 * three sweeps per mode, and that invoking `make lore` produces byte-for-byte
 * the same report as invoking the PHP entrypoint directly. String inspection is
 * kept only for the parts that are genuinely source contracts (target shape,
 * marker guard); the parity claim itself is executed.
 */

/**
 * The recipe lines of a Makefile target, trimmed, without blank lines.
 *
 * @return list<string>
 */
function makefileTargetLines(string $target): array
{
    $make = (string) file_get_contents(base_path('Makefile'));

    if (preg_match('/^'.preg_quote($target, '/').':[ \t]*\n((?:[ \t]+.*\n?)*)/m', $make, $m) !== 1) {
        return [];
    }

    return array_values(array_filter(
        array_map('trim', explode("\n", trim($m[1]))),
        static fn (string $line): bool => $line !== '',
    ));
}

/**
 * Every single-quoted "-in…" flag entry in the given mode branch of tools/lore.php.
 *
 * @return list<string>
 */
function scriptPatterns(string $mode): array
{
    $php = (string) file_get_contents(base_path('tools/lore.php'));

    // The runner holds one ternary, so 'code' appears in the source and 'docs' does not:
    // the two branches are the whole block, split on the line that opens the false arm.
    if (preg_match('/\$runs = \$mode === \'code\'([\s\S]*?\n    \];)/', $php, $m) !== 1) {
        return [];
    }

    $branches = preg_split('/^[ \t]*:[ \t]*\[/m', $m[1], 2);
    $branch = $mode === 'code' ? ($branches[0] ?? '') : ($branches[1] ?? '');

    $patterns = [];

    if (preg_match_all("/\['-in[weE]+', '((?:[^']|\\\\')*)',/", $branch, $hits) > 0) {
        $patterns = array_map(
            static fn (string $p): string => str_replace("\\'", "'", $p),
            $hits[1],
        );
    }

    return $patterns;
}

/**
 * The first GNU make binary this host exposes, if any.
 */
function loreMakeBinary(): ?string
{
    static $binary = null;
    static $checked = false;

    if ($checked) {
        return $binary;
    }

    $checked = true;

    foreach (['make', 'mingw32-make', 'gmake'] as $candidate) {
        try {
            $process = new Process([$candidate, '--version']);
            $process->run();

            if ($process->isSuccessful()) {
                return $binary = $candidate;
            }
        } catch (Throwable) {
            // Not on PATH; try the next spelling.
        }
    }

    return null;
}

/**
 * Run a command from the repository root and return its observable result.
 *
 * @param  list<string>  $command
 * @param  array<string, string>|null  $env
 * @return array{0: int|null, 1: string, 2: string}
 */
function runLoreCommand(array $command, ?array $env = null, ?string $cwd = null): array
{
    $process = new Process($command, $cwd ?? base_path(), $env);
    $process->run();

    return [$process->getExitCode(), $process->getOutput(), $process->getErrorOutput()];
}

it('keeps both Makefile lore targets present, as T7 required', function (): void {
    $make = (string) file_get_contents(base_path('Makefile'));

    // If a later slice deletes the Makefile, the gate name CONSTRAINTS.md tells every
    // role to run stops resolving. That has to be a decision, not drift.
    expect($make)->toMatch('/^lore:/m')
        ->and($make)->toMatch('/^lore-code:/m');
});

it('delegates both Makefile lore targets to the authoritative PHP scanner', function (string $target, string $command): void {
    $lines = makefileTargetLines($target);

    // LORE-01: one evaluator. A copied grep pipeline here is the defect that let the
    // two implementations disagree about flags, exclusions, markers and exit status.
    expect($lines)->toBe([$command])
        ->and(implode("\n", $lines))->not->toContain('git grep')
        ->and(implode("\n", $lines))->not->toContain('cut -c1-300');
})->with([
    ['lore', 'php tools/lore.php'],
    ['lore-code', 'php tools/lore.php code'],
]);

it('declares three greps in each mode in the authoritative runner', function (): void {
    expect(scriptPatterns('docs'))->toHaveCount(3)
        ->and(scriptPatterns('code'))->toHaveCount(3);
});

it('exposes both gates as composer scripts pointing at the runner', function (): void {
    $composer = json_decode((string) file_get_contents(base_path('composer.json')), true);

    expect($composer['scripts']['lore'] ?? null)->toBe('@php tools/lore.php')
        ->and($composer['scripts']['lore-code'] ?? null)->toBe('@php tools/lore.php code');
});

it('prints a hit count, so silence cannot read as a pass', function (string $mode): void {
    $output = (string) shell_exec('php '.escapeshellarg(base_path('tools/lore.php')).' '.$mode.' 2>&1');

    // The bug this guards: cmd.exe leaves the single quotes on a pathspec, git errors,
    // `|| true` swallows it, and the gate prints nothing and exits 0.
    expect($output)->toMatch('/lore-'.$mode.': \d+ hit\(s\)/')
        ->and($output)->not->toContain('outside repository');
})->with(['docs', 'code']);

it('pins every banned term the sweeps declare, so a deletion has to be a decision', function (): void {
    // The old parity test compared two copies of the term lists; LORE-01 removed the
    // copy. Counting sweeps is not the same guard: dropping one alternative leaves three
    // sweeps and the gate silently stops detecting that term. The terms are not spelled here
    // because `tests/` is inside the lore-code paths, so a literal list would be a
    // self-hit. A per-sweep digest pins the exact text and points at the sweep that
    // moved. A deliberate term change updates the values from the failure diff.
    $digest = static fn (string $mode): array => array_map(
        static fn (string $pattern): string => substr(hash('sha256', $pattern), 0, 12),
        scriptPatterns($mode),
    );

    expect($digest('docs'))->toBe(['6d5ceb8c058a', '40ea8d2b7042', 'f2f1a9006ff5'])
        ->and($digest('code'))->toBe(['310bbaf6dd86', '9ac4b4846495', '5042b8b49e69']);
});

it('reports a clean checkout as zero hits instead of failing silently', function (string $mode): void {
    $dir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lore-clean-'.bin2hex(random_bytes(4));
    mkdir($dir);

    try {
        // Ambient GIT_* (worktrees, CI) would aim git at another repo; the gate must see only $dir.
        $ambient = getenv();
        $env = array_filter(
            is_array($ambient) ? $ambient : [],
            static fn (string $key): bool => ! str_starts_with($key, 'GIT_'),
            ARRAY_FILTER_USE_KEY,
        );

        runLoreCommand(['git', 'init', '-q'], $env, $dir);

        // The real tree always has hits, so `prints a hit count` above cannot tell
        // "scanned and found nothing" from "scanned nothing". An empty repository is the
        // only input that separates those, and it must exit 0 with a zero count.
        $env['LORE_ROOT'] = $dir;

        [$code, $out, $err] = runLoreCommand(
            ['php', base_path('tools/lore.php'), ...($mode === 'code' ? ['code'] : [])],
            $env,
        );

        expect($code)->toBe(0)
            ->and($err)->toBe('')
            ->and(trim($out))->toBe("lore-{$mode}: 0 hit(s)".($mode === 'docs' ? ', 0 exempt line(s)' : ''));
    } finally {
        File::deleteDirectory($dir);
    }
})->with(['docs', 'code']);

it('runs the same report through make and the PHP entrypoint', function (string $target, string $mode): void {
    $make = loreMakeBinary();

    if ($make === null) {
        $this->markTestSkipped('GNU make is unavailable here; CI runs this parity check.');
    }

    $phpArgs = $mode === 'code' ? ['code'] : [];
    [$phpCode, $phpOut, $phpErr] = runLoreCommand(['php', base_path('tools/lore.php'), ...$phpArgs]);
    [$makeCode, $makeOut, $makeErr] = runLoreCommand([$make, '-s', $target]);

    // LORE-05: parity is an execution claim. The Makefile is a one-line delegation, so
    // any difference here is a real entrypoint defect, not a cosmetic source diff.
    expect($makeCode)->toBe($phpCode)
        ->and($makeOut)->toBe($phpOut)
        ->and($makeErr)->toBe($phpErr);
})->with([
    ['lore', 'docs'],
    ['lore-code', 'code'],
]);

it('exits nonzero when git grep fails, instead of reporting a clean sweep', function (): void {
    $dir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lore-invalid-git-dir-'.bin2hex(random_bytes(4));
    mkdir($dir);

    try {
        // Force the git calls inside the runner to fail without replacing the executable:
        // GIT_DIR points at a directory that is not a repository. This is portable and
        // exercises the actual Process failure path, not a source string.
        $env = getenv();

        if (! is_array($env)) {
            $env = [];
        }

        $env['GIT_DIR'] = $dir;

        [$code, , $err] = runLoreCommand(['php', base_path('tools/lore.php')], $env);

        expect($code)->toBe(2)
            ->and($err)->toContain('git grep failed');

        // The recorded way to run the gate is `make lore`, so the failure has to survive
        // that entrypoint too: a recipe that swallows exit 2 reports a clean sweep.
        $make = loreMakeBinary();

        if ($make !== null) {
            [$makeCode, , $makeErr] = runLoreCommand([$make, '-s', 'lore'], $env);

            expect($makeCode)->toBe(2)
                ->and($makeErr)->toContain('git grep failed');
        }
    } finally {
        @rmdir($dir);
    }
});

/**
 * Every `<!-- lore-ignore-line ... -->` directive the tracked tree carries.
 *
 * The comment opener is part of the needle, so a heading or a sentence that only names
 * the mechanism is not mistaken for a directive - and the three files that implement or
 * enforce it must spell its name to do so, so they are excluded on the same grounds as
 * class 4 of the gate registry. That registry is a section of
 * `docs/research-scratch/GOVERNANCE.md` - "GATE-REGISTRY.md" - and the classes it lists
 * are in that file's "C-4 allowed hit classes (grep proposes, Guardian decides)" section.
 * A gate's own source is a permanent self-hit.
 * Nothing else is exempt, and `docs/` files are not in that list: a `docs/` line opening
 * the comment is required to be a well-formed marker.
 *
 * @return list<array{path: string, line: int, text: string}>
 */
function loreMarkers(): array
{
    $process = new Process([
        'git', 'grep', '-nF', '<!-- lore-ignore-line', '--',
        ':(exclude)tools/lore.php',
        ':(exclude)Makefile',
        ':(exclude)tests/Feature/LoreGateParityTest.php',
    ], base_path());
    $process->run();

    // git grep exits 1 when nothing matched; that is empty, not an error.
    if (! in_array($process->getExitCode(), [0, 1], true)) {
        throw new RuntimeException("loreMarkers: git grep failed: {$process->getErrorOutput()}");
    }

    $output = trim($process->getOutput());

    if ($output === '') {
        return [];
    }

    $markers = [];

    foreach (explode("\n", $output) as $hit) {
        [$path, $line, $text] = explode(':', $hit, 3);
        $markers[] = ['path' => $path, 'line' => (int) $line, 'text' => $text];
    }

    return $markers;
}

it('filters marked lines in the docs gate and refuses to in the code gate', function (): void {
    $runner = (string) file_get_contents(base_path('tools/lore.php'));

    // R51 puts markers in `docs/` and nowhere else, so only the docs gate honours one.
    // The Makefile now delegates, so there is no second filter to compare; the runner's
    // mode guard is the only place the exemption can live.
    expect(makefileTargetLines('lore'))->toBe(['php tools/lore.php'])
        ->and(makefileTargetLines('lore-code'))->toBe(['php tools/lore.php code'])
        ->and($runner)->toMatch("/\\\$mode === 'docs' && str_contains\\(\\\$hit, '<!-- lore-ignore-line'\\)/");
});

it('keeps every line marker inside docs/', function (): void {
    $offenders = array_map(
        static fn (array $m): string => $m['path'].':'.$m['line'],
        array_values(array_filter(
            loreMarkers(),
            static fn (array $m): bool => ! str_starts_with($m['path'], 'docs/'),
        )),
    );

    // The escape hatch stays narrow on purpose: a marker in app code, a view, or a root
    // planning file would let the surface that ships copy silence its own grep.
    expect($offenders)->toBeEmpty();
});

it('requires a class and a citation on every line marker', function (): void {
    $malformed = array_values(array_filter(
        loreMarkers(),
        static fn (array $m): bool => preg_match('/\bclass=[1-4]\b/', $m['text']) !== 1
            || preg_match('/\bcite=\S+/', $m['text']) !== 1,
    ));

    expect(array_map(
        static fn (array $m): string => $m['path'].':'.$m['line'],
        $malformed,
    ))->toBeEmpty();
});

it('has the marker actually in use, so the guards above are not reading an empty list', function (): void {
    expect(loreMarkers())->not->toBeEmpty();
});

it('excludes database/seeders/data/ from lore-code in the authoritative runner (R62)', function (): void {
    $make = (string) file_get_contents(base_path('Makefile'));
    $php = (string) file_get_contents(base_path('tools/lore.php'));

    // R62: committed client-export prose is source data, exempt under C-4 class 3.
    // The exclusion lives in the runner now; the Makefile only delegates.
    expect($php)->toContain("':!database/seeders/data/**'")
        ->and(substr_count($php, "':!database/seeders/data/**'"))->toBeGreaterThanOrEqual(1)
        ->and($make)->toContain('php tools/lore.php code');
});

it('excludes captured source data and committed seed data from the docs sweep (L1/L2)', function (): void {
    $make = (string) file_get_contents(base_path('Makefile'));
    $php = (string) file_get_contents(base_path('tools/lore.php'));

    // C-4 class 3: captured game/client source is data, not framing. The docs sweep must
    // skip it by path - it holds a 5.96 MB single-line capture that once produced a 33.7 MB
    // report - while authored prose beside it stays in scope.
    expect($php)->toContain("':!docs/research-scratch-source/data/**'")
        ->and($php)->toContain("':!database/seeders/data/**'")
        ->and(makefileTargetLines('lore'))->toBe(['php tools/lore.php']);
});

it('bounds every diagnostic line, so a minified capture cannot overflow the buffer (L1)', function (): void {
    $output = (string) shell_exec('php '.escapeshellarg(base_path('tools/lore.php')).' 2>&1');

    $longest = 0;

    foreach (explode("\n", $output) as $line) {
        $longest = max($longest, strlen($line));
    }

    // 33.7 MB and a 5,957,985-byte line before the fix; every line is now a bounded
    // window, and the hit count on the last line still covers every match found.
    //
    // Batch 05: the report deduplicates by diagnostic text and lists every location per
    // text, which cut the docs report from ~3.5 MB to ~1.47 MB without dropping a hit.
    // The ceiling is unchanged; the summary is still the last line and still the total.
    expect(strlen($output))->toBeLessThan(2_000_000)
        ->and($longest)->toBeLessThan(600)
        ->and($output)->toMatch('/lore-docs: \d+ hit\(s\)/')
        ->and(trim(substr($output, strrpos(rtrim($output), "\n") + 1)))->toMatch('/^lore-docs: \d+ hit\(s\)/');
});

it('prints each distinct diagnostic once and still lists every location it matched (Batch 05)', function (): void {
    // The dedupe must lose nothing: every hit line the sweeps found is represented by one
    // of the distinct texts plus a location entry. A synthetic two-file repository with a
    // repeated line and a repeated location proves the multiplicity marker and the count.
    $dir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lore-dedupe-'.bin2hex(random_bytes(4));
    mkdir($dir.'/docs', 0777, true);

    try {
        $ambient = getenv();
        $env = array_filter(
            is_array($ambient) ? $ambient : [],
            static fn (string $key): bool => ! str_starts_with($key, 'GIT_'),
            ARRAY_FILTER_USE_KEY,
        );

        // The banned words are assembled at runtime so this test's own source is not a hit.
        // One line per file, identical text, matching two sweeps (`hor`+`se` in the first,
        // `d`+`am` as a whole word in the second): four hits total, one distinct text, two
        // locations, each recorded twice (the x2 multiplicity marker).
        $line = 'a hor'.'se and a d'.'am';
        file_put_contents($dir.'/docs/a.md', $line."\n");
        file_put_contents($dir.'/docs/b.md', $line."\n");

        runLoreCommand(['git', 'init', '-q'], $env, $dir);
        runLoreCommand(['git', 'add', 'docs'], $env, $dir);
        runLoreCommand(['git', '-c', 'user.name=t', '-c', 'user.email=t@local', 'commit', '-q', '-m', 'seed'], $env, $dir);

        $env['LORE_ROOT'] = $dir;
        [$code, $out, $err] = runLoreCommand(['php', base_path('tools/lore.php')], $env);

        expect($code)->toBe(0)
            ->and($err)->toBe('')
            ->and($out)->toContain('lore-docs file legend')
            ->and($out)->toContain('docs/a.md')
            ->and($out)->toContain('docs/b.md')
            ->and(substr_count($out, $line))->toBe(1)
            ->and($out)->toMatch('/\n {2}1:1x2 2:1x2\n/')
            ->and(substr_count($out, 'distinct diagnostic line(s)'))->toBe(1)
            ->and(trim(substr($out, strrpos(rtrim($out), "\n") + 1)))->toBe('lore-docs: 4 hit(s), 0 exempt line(s)');
    } finally {
        File::deleteDirectory($dir);
    }
});
