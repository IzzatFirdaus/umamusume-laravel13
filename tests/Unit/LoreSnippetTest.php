<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2).'/tools/lore-snippet.php';

/*
 * L1/L3: bounding a hit line must not cost the evidence a ruling needs. These cases pin
 * the renderer directly, so the boundary (a term past column 300 of a minified capture)
 * is checked without a 5.96 MB fixture and without touching the tree the sweep reads.
 *
 * The banned words are assembled at runtime: `tests/` is inside the `lore-code` path
 * list, and a marker is legal in `docs/` only, so a literal here would be a self-hit.
 */
$banned = 'hor'.'se';
$dam = 'd'.'am';
$stable = 'sta'.'ble';
$emoji = "\u{1F3C7}";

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

it('centres on a prohibited term at character 4,000', function () use ($banned): void {
    $line = 'docs/capture.json:1:'.str_repeat('a', 4000).$banned.str_repeat('b', 4000);

    [$out, $truncated] = lore_snippet($line, $banned);

    expect($truncated)->toBeTrue()
        ->and($out)->toContain($banned)
        ->and($out)->toContain('[+7705 chars]')
        ->and(mb_strlen($out, 'UTF-8'))->toBeLessThan(420);
});

it('centres on an emoji term at character 4,000 without word-boundary assumptions', function () use ($emoji): void {
    $line = 'docs/capture.json:1:'.str_repeat('a', 4000).$emoji.str_repeat('b', 4000);

    [$out, $truncated] = lore_snippet($line, $emoji);

    expect($truncated)->toBeTrue()
        ->and($out)->toContain($emoji)
        ->and($out)->toContain('[+7701 chars]')
        ->and(mb_strlen($out, 'UTF-8'))->toBeLessThan(420);
});

it('reports how much of the line it dropped, so the bound is visible not silent', function () use ($banned): void {
    $content = str_repeat('x', 5000).$banned.str_repeat('y', 5000);
    $line = 'docs/capture.json:9:'.$content;

    [$out] = lore_snippet($line, $banned);

    // Match at char 5000, window opens at 4940 and is 300 wide, so 4940 leading plus
    // 4765 trailing characters are dropped: 10005 - 300 = 9705.
    expect($out)->toContain('[+9705 chars]')
        ->and($out)->toContain($banned);
});

it('counts a leading-only omission, when the window reaches the end of the line', function () use ($banned): void {
    $content = str_repeat('x', 5000).$banned;

    [$out] = lore_snippet('docs/capture.json:9:'.$content, $banned);

    expect($out)->toContain('[+4940 chars]')
        ->and($out)->toContain($banned);
});

it('counts a trailing-only omission, when the match opens the line', function () use ($banned): void {
    $content = $banned.str_repeat('y', 5000);

    [$out] = lore_snippet('docs/capture.json:9:'.$content, $banned);

    expect($out)->toContain('[+4705 chars]')
        ->and($out)->toContain($banned);
});

it('counts Unicode characters, not bytes, in the omission report', function () use ($banned): void {
    $content = str_repeat('界', 5000).$banned.str_repeat('界', 5000);

    [$out] = lore_snippet('docs/capture.json:9:'.$content, $banned);

    // 10005 characters, 300 retained: the byte count would be far larger.
    expect($out)->toContain('[+9705 chars]')
        ->and($out)->toContain($banned)
        ->and(mb_strlen($out, 'UTF-8'))->toBeLessThan(420);
});

it('honours whole-word semantics when a substring match comes first', function () use ($dam): void {
    $line = 'docs/capture.json:1:'.str_repeat('a', 3000).'damaged'.str_repeat('b', 3000).' '.$dam.' '.str_repeat('c', 3000);

    [$substring] = lore_snippet($line, $dam);
    [$wholeWord] = lore_snippet($line, $dam, true);

    expect($substring)->toContain('damaged')
        ->and($wholeWord)->toContain(' '.$dam.' ')
        ->and($wholeWord)->not->toContain('damaged');
});

it('keeps substring matching for patterns that are not word-bounded', function (): void {
    $line = 'docs/capture.json:1:'.str_repeat('a', 3000).'foo bar'.str_repeat('b', 3000);

    [$out, $truncated] = lore_snippet($line, 'foo bar');

    expect($truncated)->toBeTrue()
        ->and($out)->toContain('foo bar');
});

it('positions a multi-match line on its first whole-word match', function () use ($banned): void {
    $content = str_repeat('x', 1000).' '.$banned.' '.str_repeat('y', 1000).' '.$banned.' '.str_repeat('z', 1000);

    [$out] = lore_snippet('docs/capture.json:1:'.$content, $banned, true);

    // 1000 x + space + term + space + 1000 y + space + term + space + 1000 z = 3014.
    expect($out)->toContain($banned)
        ->and($out)->toContain('[+2714 chars]');
});

it('throws on an invalid regular expression instead of rendering an unmatched head', function () use ($banned): void {
    $line = 'docs/capture.json:1:'.str_repeat('a', 400).$banned;

    expect(fn () => lore_snippet($line, '['))->toThrow(RuntimeException::class);
});

it('leaves a binary-match line alone, since it has no path:line: shape', function () use ($stable): void {
    $line = 'Binary file docs/x.png matches';

    expect(lore_snippet($line, $stable))->toBe([$line, false]);
});
