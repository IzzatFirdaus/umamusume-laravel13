<?php

declare(strict_types=1);

namespace App\Services\DataPipeline;

final class SnapshotReference
{
    /** Allow only the relative snapshot namespace, including dated legacy card references. */
    public static function relative(?string $path): ?string
    {
        return preg_match('~\Asnapshots/[a-zA-Z0-9_-]+/(?:\d{4}-\d{2}-\d{2}/)?[a-f0-9]{1,64}\.(?:html|json)\z~', $path ?? '') === 1 ? $path : null;
    }

    /** Seed records identify a committed document, without attesting to its current bytes. */
    public static function label(?string $path): ?string
    {
        return match ($path) {
            'database/seeders/data/gametora-characters.897e63ea.json' => 'seed:trainees-897e63ea',
            'database/seeders/data/gametora-characters.e9e9ee6d.json' => 'seed:trainees-e9e9ee6d',
            'database/seeders/data/characters.c6676539.json' => 'seed:forms-c6676539',
            'database/seeders/data/skills.609afe88.json' => 'seed:skills-609afe88',
            'database/seeders/data/support-cards.88dea522.json' => 'seed:support-88dea522',
            default => self::digest($path),
        };
    }

    public static function digest(?string $path): ?string
    {
        return preg_match('~/([a-f0-9]{64})\.html\z~', self::relative($path) ?? '', $match) === 1
            ? 'sha256:'.$match[1]
            : null;
    }
}
