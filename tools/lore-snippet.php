<?php

declare(strict_types=1);

/*
 * Bounds one `git grep` hit line before it reaches a terminal.
 *
 * L1: `docs/research-scratch-source/data/html/umaguide-umadata.js` carries 5.96 MB on a
 * single line, and the docs sweep echoed whole hit lines, so a scan produced 33.7 MB and
 * overran the 4 MiB output buffer. Detection is unaffected here — this file only
 * renders, and the caller still counts every hit.
 *
 * The window is centred on the first match rather than cut at column 300, because a
 * blind prefix prints an unreadable head for a term at byte 4,000,000 and hides the
 * evidence the Guardian's ruling needs. The `path:line:` prefix stays verbatim so the
 * hit remains locatable without re-running the scan.
 *
 * @return array{0: string, 1: bool} rendered line, and whether anything was dropped
 */
function lore_snippet(string $hit, string $pattern, int $max = 300, int $lead = 60): array
{
    $first = strpos($hit, ':');
    $second = $first === false ? false : strpos($hit, ':', $first + 1);

    // "Binary file ... matches", or any shape without `path:line:`: nothing to bound.
    if ($second === false || ! ctype_digit(substr($hit, $first + 1, $second - $first - 1))) {
        return [$hit, false];
    }

    $head = substr($hit, 0, $second + 1);
    $content = substr($hit, $second + 1);

    if (mb_strlen($content, 'UTF-8') <= $max) {
        return [$hit, false];
    }

    $offset = 0;

    if (@preg_match('#'.$pattern.'#i', $content, $m, PREG_OFFSET_CAPTURE) === 1) {
        $offset = mb_strlen(substr($content, 0, $m[0][1]), 'UTF-8');
    }

    $start = max(0, $offset - $lead);
    $snippet = mb_substr($content, $start, $max, 'UTF-8');
    $dropped = mb_strlen($content, 'UTF-8') - $start - mb_strlen($snippet, 'UTF-8');

    return [$head.($start > 0 ? '…' : '').$snippet.'… [+'.$dropped.' chars]', true];
}
