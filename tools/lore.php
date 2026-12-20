<?php

declare(strict_types=1);

/*
 * The lore gates, runnable without GNU make.
 *
 * KI-4 exists because `make lore` and `make lore-code` are the recorded way to run
 * these greps, and `make` is absent on this project's Windows hosts — every slice has
 * so far had to say "make is not available, the recipe bodies were run by hand".
 *
 * A composer script holding the same command strings does not work: composer hands the
 * string to cmd.exe on Windows, and cmd does not treat single quotes as quoting, so
 * `-- ':!vendor'` reaches git still wearing its quotes. git then fails with
 * "':!vendor' is outside repository", `|| true` swallows it, and the gate prints
 * nothing and exits 0. A gate that reports clean while matching nothing is worse than
 * no gate, because it reads as a pass.
 *
 * So the greps run here, through Process with an argument array: no shell, no quoting
 * layer, identical behaviour on sh and cmd.
 *
 * Usage:  php tools/lore.php          repo-wide, tracked files   (mirrors `make lore`)
 *         php tools/lore.php code     app paths, untracked too   (mirrors `make lore-code`)
 *
 * Both stay report-only: the Lore Guardian decides whether a hit is a violation
 * (CONSTRAINTS.md §3, AGENTS.md), so a completed sweep exits 0 even when it prints hits.
 * A git, pattern or diagnostic-rendering failure exits 2: that is not a clean sweep and
 * must not be read as one. The hit count is printed so a caller can assert on it.
 *
 * Every rendered line is bounded by tools/lore-snippet.php (L1): the match window is
 * centred on the hit, so a term at byte 4,000,000 of a minified capture still prints as
 * readable evidence while the report stays inside the host's output buffer. Bounding is
 * presentation only - the count printed last covers every match the greps returned.
 *
 * Line marker (R51). A hit line carrying a `<!-- lore-ignore-line ... -->` comment is
 * skipped and counted separately, which is what stops the gate's own ruling tables from
 * inflating the total every time a slice records a new itemization row. The comment
 * opener is part of the needle so prose about the mechanism is not mistaken for a
 * directive. The marker is line-scoped, not file- or block-scoped: one marked row
 * exempts that row and nothing else. It carries the allowed-sense class and the ruling
 * it answers to, and `LoreGateParityTest` holds both halves of that shape plus the rule
 * that markers live in `docs/` only. The `make lore` recipes filter the same literal, so
 * the two runners cannot disagree about what was skipped. `lore-code` deliberately does
 * not: a marker outside `docs/` is against the rule, and the hit it tried to hide still
 * prints.
 *
 * Report shape (Batch 05, diagnostic-output efficiency). The docs sweep over this
 * repository's committed audit evidence repeats the same lines many times (the
 * `docs/audits/2026-12-11-lore-rulings-e8baeb44/` ledger prints one finding in several
 * serializations), so printing every occurrence verbatim produced a 3.5 MB report against
 * a 2 MB ceiling. Each distinct diagnostic text is now printed ONCE, followed by every
 * `<file-id>:<line>` location it was found at (`xN` when one location matched N times),
 * with a compact file-id legend above. Nothing is dropped: the hit total still counts
 * every occurrence, every distinct text still prints its full bounded snippet, and every
 * location is listed; the summary line is unchanged so the count is still the last line.
 * Bounding stays per occurrence — one long captured line is still windowed by
 * `lore_snippet()` and still counts toward `bounded line(s)`.
 */

use Symfony\Component\Process\Process;

require dirname(__DIR__).'/vendor/autoload.php';
require __DIR__.'/lore-snippet.php';

$mode = ($argv[1] ?? '') === 'code' ? 'code' : 'docs';

// LORE-05: the scanner can be pointed at another checkout. The parity test uses this to
// run a genuinely clean sweep (0 hits, exit 0) instead of asserting the shape of the
// always-hit real tree. Absent the variable, the gate scans the repository it lives in.
$root = getenv('LORE_ROOT') ?: dirname(__DIR__);

// This is the only copy of the flags and patterns. The Makefile delegates here, so a
// change lands in one place; LoreGateParityTest executes both entrypoints and compares
// their reports. Dropping `-E` while keeping `-w` would turn the pattern into a basic
// regex, where `|` is a literal bar and the whole alternation matches nothing — a
// clean sweep that means nothing. The fifth element tells the renderer whether `-w`
// applies; it is not inferred from the pattern, because emoji and phrase patterns are
// deliberately not word-bounded.
// L1/L2: captured source data is C-4 class 3 (verbatim game/client source where the term
// is data, not framing), and the docs sweep used to print it whole: one 5.96 MB minified
// line under here made a 33.7 MB report. The exclusion is by path because the data
// directory is the captured corpus, not authored prose; the reports beside it stay in
// scope. `database/seeders/data/` is the same ruling (R62) and the same overflow risk.
$excluded = [':!vendor', ':!node_modules', ':!docs/research-scratch-source/data/**', ':!database/seeders/data/**'];
$appPaths = ['app/**', 'config/**', 'resources/**', 'routes/**', 'database/**', 'tests/**', 'lang/**'];
// R62: committed client-export prose inside database/seeders/data/ is source data,
// exempt under C-4 class 3 (verbatim game/client source data where the term is data,
// not framing). Excluding the whole directory rather than per-hit prose exemptions,
// which would bury real hits — the failure the baseline exists to prevent.
$appExcluded = [':!database/seeders/data/**'];

$runs = $mode === 'code'
    ? [
        ['-inwE', 'horse|horses|sire|sires|foal|foals|mare|mares|filly|jockey|saddle|bridle|hoof|hooves|mane|paddock|tack|reins|herd|mount', array_merge($appPaths, $appExcluded), true, true],
        ['-inwE', 'dam|stable|wisdom|motivation|strength|endurance|luck|agility|charisma|gacha|jewel|factor|grass|sand|friend|planned|archived|account|login', array_merge($appPaths, $appExcluded), true, true],
        ['-inE', 'condition gauge|pick-?up banner|share link', array_merge($appPaths, $appExcluded), true, false],
    ]
    : [
        ['-inE', 'horse|sire|foal|🏇', $excluded, false, false],
        ['-inwE', 'dam|mare|stable', $excluded, false, true],
        ['-inwE', 'stallion|colt|filly|gelding|equine|pony|thoroughbred|breeding|pairing|bloodline|pedigree|lineage|hoof|mane|tail|withers', $excluded, false, true],
    ];

$total = 0;
$exempt = 0;
$truncated = 0;

/*
 * Dedupe by diagnostic text (Batch 05). Each distinct bounded diagnostic line is stored
 * once with every location it matched: `locations[path][line] = multiplicity`. Binary /
 * non-location lines (`Binary file ... matches`) keep their own verbatim bucket because
 * they have no `path:line:` to split.
 *
 * @var array<string, array{locations: array<string, array<int, int>>}> $findings
 * @var list<string> $order
 * @var array<string, int> $binary
 */
$findings = [];
$order = [];
$binary = [];

foreach ($runs as [$flags, $pattern, $paths, $untracked, $wholeWord]) {
    $command = ['git', 'grep', $flags];

    if ($untracked) {
        $command[] = '--untracked';
    }

    $command[] = $pattern;
    $command[] = '--';

    foreach ($paths as $path) {
        $command[] = $path;
    }

    $process = new Process($command, $root);
    $process->run();

    // git grep exits 1 when it matched nothing and 0 when it did; anything else is a
    // real failure and must not be mistaken for a clean sweep.
    if (! in_array($process->getExitCode(), [0, 1], true)) {
        fwrite(STDERR, "lore: git grep failed (exit {$process->getExitCode()}): {$process->getErrorOutput()}\n");
        exit(2);
    }

    $output = trim($process->getOutput());

    if ($output !== '') {
        foreach (explode("\n", $output) as $hit) {
            // A marked line is a ruling already on the page, not a new hit. Counted
            // apart so the exemption is visible in the summary rather than silent, and
            // only in docs mode: markers belong in `docs/` (R51), and a marker planted
            // outside must buy nothing, so `code` mode never filters. The comment opener
            // is part of the needle so prose and headings that merely name the directive
            // are not mistaken for one.
            if ($mode === 'docs' && str_contains($hit, '<!-- lore-ignore-line')) {
                $exempt++;

                continue;
            }

            $total++;

            try {
                [$line, $wasTruncated] = lore_snippet($hit, $pattern, $wholeWord);
            } catch (RuntimeException $e) {
                // A diagnostic that cannot locate the matched term is a scanner failure,
                // not a hit to print and not a clean run. Exit 2 so the caller can tell
                // this apart from report-only completion (0) and from findings (0).
                fwrite(STDERR, "lore: diagnostic render failed: {$e->getMessage()}\n");
                exit(2);
            }

            if ($wasTruncated) {
                $truncated++;
            }

            $first = strpos($line, ':');
            $second = $first === false ? false : strpos($line, ':', $first + 1);

            // Same shape test lore_snippet() uses: a `path:line:` prefix has a numeric
            // second field. Anything else (a `Binary file ... matches` line) is kept
            // verbatim; it cannot be attributed to a line, so it is never merged.
            if ($second === false || ! ctype_digit(substr($line, $first + 1, $second - $first - 1))) {
                $binary[$line] = ($binary[$line] ?? 0) + 1;

                continue;
            }

            $path = substr($line, 0, $first);
            $number = (int) substr($line, $first + 1, $second - $first - 1);
            $content = substr($line, $second + 1);

            if (! isset($findings[$content])) {
                $findings[$content] = ['locations' => []];
                $order[] = $content;
            }

            $findings[$content]['locations'][$path][$number] = ($findings[$content]['locations'][$path][$number] ?? 0) + 1;
        }
    }
}

if ($total > 0) {
    // File ids are handed out in sorted path order: git grep emits a file's hits in
    // ascending line order, so first-seen order is deterministic too, but sorting keeps
    // the legend ordering fixed even if the three sweeps ever interleave differently.
    $paths = [];

    foreach ($order as $content) {
        foreach (array_keys($findings[$content]['locations']) as $path) {
            $paths[$path] = true;
        }
    }

    $paths = array_keys($paths);
    sort($paths, SORT_STRING);

    $fileIds = [];
    $next = 1;

    foreach ($paths as $path) {
        $fileIds[$path] = $next++;
    }

    echo "# lore-{$mode} file legend (<id> <path>): ".count($fileIds)." file(s)\n";

    foreach ($fileIds as $path => $id) {
        echo $id.' '.$path."\n";
    }

    echo '# '.count($order)." distinct diagnostic line(s); each printed once, followed by every <file-id>:<line> it matched (xN = matched N times there)\n";

    // One location line is kept within the same 560-byte budget as a diagnostic line, so no
    // output line can approach the 600-byte bound the parity test pins.
    $wrapAt = 556;

    foreach ($order as $content) {
        $line = '';

        foreach ($findings[$content]['locations'] as $path => $numbers) {
            ksort($numbers, SORT_NUMERIC);
            $parts = [];

            foreach ($numbers as $number => $count) {
                $parts[] = $count > 1 ? $number.'x'.$count : (string) $number;
            }

            $piece = $fileIds[$path].':'.implode(',', $parts);
            $candidate = $line === '' ? '  '.$piece : $line.' '.$piece;

            if (strlen($candidate) <= $wrapAt) {
                $line = $candidate;

                continue;
            }

            if ($line !== '') {
                echo $line."\n";
                $line = '';
            }

            // A single file with hundreds of line numbers is longer than one line: break
            // its number list on commas. Every number is still printed.
            $colon = (int) strpos($piece, ':');
            $head = substr($piece, 0, $colon + 1);
            $line = '  '.$head;
            $firstValue = true;

            foreach (explode(',', substr($piece, $colon + 1)) as $value) {
                $next = $firstValue ? $line.$value : $line.','.$value;

                if (strlen($next) > $wrapAt && ! $firstValue) {
                    echo $line."\n";
                    $line = '  '.$head.$value;
                } else {
                    $line = $next;
                }

                $firstValue = false;
            }
        }

        if ($line !== '') {
            echo $line."\n";
        }

        echo '    | '.$content."\n";
    }

    foreach ($binary as $line => $count) {
        echo $line.($count > 1 ? ' (x'.$count.')' : '')."\n";
    }
}

echo "lore-{$mode}: {$total} hit(s)".($mode === 'docs' ? ", {$exempt} exempt line(s)" : '').($truncated > 0 ? ", {$truncated} bounded line(s)" : '')."\n";

exit(0);
