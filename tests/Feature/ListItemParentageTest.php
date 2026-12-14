<?php

declare(strict_types=1);

/*
 * AUD-20261208-UX-001 F09 — the ancestry graph's orphan \`<li>\` (20 axe hits) has no structural guard.
 *
 * The defect, as filed: \`AncestryNode.vue\` rendered its own \`<li>\` while \`Legacy/Builder.vue\` already
 * wrapped that component in one, so the ancestry graph shipped a list item inside a list item. The fix
 * moved the item to the parent and left the node as a container. Nothing in the suite notices if the
 * \`<li>\` comes back — the audit records F09 as "no list-parentage test", and that is still true.
 *
 * **Why this is a template scan rather than a rendered check.** Whether axe reports an orphan list item
 * is a rendered observation and gate #294 keeps the browser specs off this candidate. Whether a template
 * *emits* a list item outside a list is decidable from the source, exactly, and it is the half the fix
 * touched.
 *
 * **What the rule is, and what it deliberately allows.** A \`<li>\` is legal in two places: as the root
 * element of an SFC (the component *is* a row, and its caller supplies the \`<ul>\`/\`<ol>\` — \`SkillRow\`,
 * \`RaceCard\`, \`ObjectiveRow\` and \`SupportSlot\` are all that shape), or inside a \`<ul>\`/\`<ol>\`. A
 * \`<template>\` wrapper is transparent, because \`v-for\` on a \`<template>\` is how Vue emits one item per
 * iteration. Everything else — \`<li>\` under a \`<div>\`, or a \`<li>\` directly inside another \`<li>\` — is a
 * defect.
 *
 * **What this does not prove.** That the nesting reads correctly to a screen reader, or that axe agrees.
 * Both are rendered and remain under gate #294. A passing case here means the markup cannot regress into
 * the shape the audit filed without a red test.
 */

final class ListItemParentage
{
    /** @var list<string> */
    private const VOID = ['area', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'];

    /**
     * Every \`<li>\` in this template that is neither the root element nor inside a list.
     *
     * @return list<string> human-readable "line N: li under <parent>" findings, empty when clean
     */
    public static function offenders(string $template): array
    {
        // Comments carry prose: AncestryNode's own explanation says "one \`<li>\` and not two siblings",
        // and a scan that reads comments reports the documentation as markup.
        $template = self::stripComments($template);

        preg_match_all(
            '~<(/?)([A-Za-z][A-Za-z0-9-]*)((?:"[^"]*"|\'[^\']*\'|[^>"\'])*?)(/?)>~',
            $template,
            $tags,
            PREG_SET_ORDER | PREG_OFFSET_CAPTURE,
        );

        $stack = [];
        $found = [];

        foreach ($tags as $tag) {
            $name = strtolower($tag[2][0]);

            if ($tag[1][0] === '/') {
                for ($i = count($stack) - 1; $i >= 0; $i--) {
                    if ($stack[$i] === $name) {
                        $stack = array_slice($stack, 0, $i);
                        break;
                    }
                }

                continue;
            }

            if ($tag[4][0] === '/' || in_array($name, self::VOID, true)) {
                continue;
            }

            if ($name === 'li') {
                $parent = null;

                for ($i = count($stack) - 1; $i >= 0; $i--) {
                    if ($stack[$i] !== 'template') {
                        $parent = $stack[$i];
                        break;
                    }
                }

                if ($parent !== null && $parent !== 'ul' && $parent !== 'ol') {
                    $line = substr_count(substr($template, 0, $tag[0][1]), "\n") + 1;
                    $found[] = 'line '.$line.': li under <'.$parent.'>';
                }
            }

            $stack[] = $name;
        }

        return $found;
    }

    /** The template with its \`<!-- ... -->\` comments removed, so prose cannot pass for markup. */
    public static function stripComments(string $template): string
    {
        return preg_replace('~<!--.*?-->~s', '', $template) ?? '';
    }

    /** The \`<template>\` block of an SFC, or null when the file has none. */
    public static function templateBlock(string $source): ?string
    {
        return preg_match('~<template>(.*)</template>~s', $source, $match) === 1 ? $match[1] : null;
    }
}

it('keeps every list item in the application either a component root or inside a list', function (): void {
    // RecursiveDirectoryIterator, not glob('**'): PHP's glob does not expand `**`, so glob-based
    // walk scans one directory and passes without having looked — measured 31 of 195 on 2026-12-09.
    $files = [];

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path('js'), FilesystemIterator::SKIP_DOTS)) as $file) {
        if ($file->getExtension() === 'vue') {
            $files[] = $file->getPathname();
        }
    }

    // A scan that finds no templates passes vacuously; the count is the control.
    expect(count($files))->toBeGreaterThan(150);

    $offenders = [];

    foreach ($files as $file) {
        $block = ListItemParentage::templateBlock((string) file_get_contents($file));

        if ($block === null) {
            continue;
        }

        foreach (ListItemParentage::offenders($block) as $finding) {
            $offenders[] = str_replace(resource_path('js').DIRECTORY_SEPARATOR, '', $file).' '.$finding;
        }
    }

    expect($offenders)->toBe([]);
});

it('flags a list item under a div, and one list item inside another', function (): void {
    // The exact shape F09 filed: the node renders an item while its caller already supplies one.
    expect(ListItemParentage::offenders('<div class="card"><li>x</li></div>'))
        ->toBe(['line 1: li under <div>'])
        ->and(ListItemParentage::offenders('<ul><li><li>x</li></li></ul>'))
        ->toBe(['line 1: li under <li>'])
        ->and(ListItemParentage::offenders('<div><ul><template v-for="a in b"><li>x</li></template></ul></div>'))
        ->toBe([])
        ->and(ListItemParentage::offenders('<li>x</li>'))
        ->toBe([])
        ->and(ListItemParentage::offenders('<!-- one \`<li>\` is not two --><ul><li>x</li></ul>'))
        ->toBe([]);
});

it('keeps the ancestry node a container, so the builder owns the list item', function (): void {
    $node = (string) file_get_contents(resource_path('js/components/legacy/AncestryNode.vue'));
    $block = ListItemParentage::templateBlock($node);

    // Read through the leading comment, or this guard is dead: the block's first line is a comment
    // that itself contains `<li>`, so a raw `^\s*<li` can never match and a root `<li>` regresses green.
    $markup = ListItemParentage::stripComments((string) $block);

    expect($block)->not->toBeNull()
        ->and($markup)->not->toMatch('~^\s*<li[\s>]~')
        ->and(ListItemParentage::stripComments('<!-- x --><li>y</li>'))->toMatch('~^\s*<li[\s>]~')
        ->and(ListItemParentage::offenders((string) $block))->toBe([]);

    // And the caller still supplies the item the node used to duplicate.
    $builder = (string) file_get_contents(resource_path('js/pages/Legacy/Builder.vue'));

    expect($builder)->toMatch('~<ol[^>]*>\s*<li~')
        ->and($builder)->toMatch('~<li[^>]*>\s*<AncestryNode~s');
});
