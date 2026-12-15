<?php

declare(strict_types=1);

use App\Services\Advisor\RaceOutcomeClaim;
use App\Services\DataPipeline\SnapshotReference;

it('exposes only recognized snapshot identities', function (): void {
    expect(SnapshotReference::label('database/seeders/data/gametora-characters.897e63ea.json'))->toBe('seed:trainees-897e63ea')
        ->and(SnapshotReference::label('/private/database/seeders/data/gametora-characters.897e63ea.json'))->toBeNull();
    $hash = str_repeat('f', 64);
    expect(SnapshotReference::digest("snapshots/cards/{$hash}.html"))->toBe('sha256:'.$hash);
    foreach ([null, 'snapshots/cards/abc.html', "/private/{$hash}.html", "snapshots/../{$hash}.html"] as $path) {
        expect(SnapshotReference::digest($path))->toBeNull();
    }
});

it('rejects forecasts but preserves historical results and goals', function (): void {
    expect(RaceOutcomeClaim::boundedExplanation('Speed closes the largest deficit.'))->toBeTrue()
        ->and(RaceOutcomeClaim::boundedExplanation('Speed closes the largest deficit. The trophy is hers.'))->toBeFalse();
    foreach (['She will win.', 'Victory is guaranteed.', 'Win probability: 82%', 'Expect a podium finish.'] as $text) {
        expect(RaceOutcomeClaim::detected($text))->toBeTrue();
    }
    foreach (['She won yesterday.', 'The goal is to win.', 'Winning is not guaranteed.'] as $text) {
        expect(RaceOutcomeClaim::detected($text))->toBeFalse();
    }
});
