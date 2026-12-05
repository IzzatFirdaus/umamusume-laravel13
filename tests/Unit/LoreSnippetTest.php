<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2).'/tools/lore-snippet.php';

/*
 * L1/L3: bounding a hit line must not cost the evidence a ruling needs. These cases pin
 * the renderer directly, so the boundary (a term past column 300 of a minified capture)
 * is checked without a 5.96 MB fixture and without touching the tree the sweep reads.
 *
 * The banned word is assembled at runtime: `tests/` is inside the `lore-code` path list,
 * and a marker is legal in `docs/` only, so a literal here would be a self-hit.
 */
$banned = 'hor'.'se';

it('passes a short hit line through untouched', function () use ($banned): void {
    $line = 'docs/example.md:12:a sentence naming a '.$banned.' in passing';

    [$out, $truncated] = lore_snippet($line, $banned);

    expect($out)->toBe($line)->and($truncated)->toBeFalse();
});

it('keeps the path:line prefix and centres the window on a match past column 300', function () use ($banned): void {
    $line = 'docs/capture.json:1:'.str_repeat('a', 3000).$banned.str_repeat('b', 3000);

    [$out, $truncated] = lore_snippet($line, $banned);

    expect($truncated)->toBeTrue()
        ->and($out)->toStartWith('docs/capture.json:1:')
        ->and($out)->toContain($banned)
        ->and($out)->toContain('chars]')
        ->and(mb_strlen($out, 'UTF-8'))->toBeLessThan(420);
});

it('reports how much of the line it dropped, so the bound is visible not silent', function () use ($banned): void {
    $content = str_repeat('x', 5000).$banned.str_repeat('y', 5000);
    $line = 'docs/capture.json:9:'.$content;

    [$out] = lore_snippet($line, $banned);

    // Match at char 5000, window opens at 4940 and is 300 wide, so 10005-5240 is dropped.
    expect($out)->toContain('[+4765 chars]')
        ->and($out)->toContain($banned);
});

it('leaves a binary-match line alone, since it has no path:line: shape', function (): void {
    $line = 'Binary file docs/x.png matches';

    expect(lore_snippet($line, 'stable'))->toBe([$line, false]);
});
