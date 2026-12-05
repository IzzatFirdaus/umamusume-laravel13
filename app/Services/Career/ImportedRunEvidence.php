<?php

declare(strict_types=1);

namespace App\Services\Career;

use App\Models\TrainingRun;

/** Read-only observations, scoped by provenance and canonical trainee/scenario identity. */
final class ImportedRunEvidence
{
    /** @return array<string, mixed>|null */
    public static function forRun(TrainingRun $run): ?array
    {
        if ($run->import_source === null) {
            return null;
        }

        /** @var array<string, array<string, mixed>> $records */
        $records = config('imported_run_evidence', []);

        foreach ($records as $record) {
            $source = implode('/', $record['source_path']).' (Run '.$record['run_label'].')';

            if ($run->import_source !== $source
                || $run->scenarioKey() !== ($record['scenario'] ?? null)) {
                continue;
            }

            $run->loadMissing('characterCard');

            if ($run->characterCard?->card_id === ($record['character_card_id'] ?? null)) {
                return $record;
            }
        }

        return null;
    }

    /** @return array<int, array<string, mixed>> */
    public static function skills(TrainingRun $run): array
    {
        return self::forRun($run)['skills'] ?? [];
    }
}
