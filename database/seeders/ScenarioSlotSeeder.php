<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ScenarioSlot;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * Seeds scenario_slots from the committed client export (R55).
 *
 * Tier-1: URA Finale goal_race rows from ura-races + race_instances + races.
 * Tier-2: rows that carry a per-row server qualifier and date (none yet).
 * Trackblazer: zero rows (D-220 disclosure at render time).
 * Unity Cup: five team_race rows from unity-cup-team-races.json at the month+half anchors.
 *
 * Provenance: every row carries source_url, snapshot_path, fetched_at.
 * Tier: read per race from the dated two-publisher extraction, never derived from the export's
 * numeric grade code (R72). Idempotent via updateOrCreate on (scenario_key, month, half, kind, source_key).
 */
class ScenarioSlotSeeder extends Seeder
{
    /**
     * R72: a tier is a per-race claim, so it is read per race from a dated two-publisher
     * extraction rather than derived here from the export's numeric grade code. The file records
     * for each row what uma.guide and Game8 said, each page's own date, and the scope the label
     * was earned at.
     *
     * R75: a row the publishers do not settle is null. There is no disclosed-generalisation tier
     * and no flag beside one; the absence of a label is the disclosure.
     *
     * There is deliberately no grade-code to label constant in this class. That is what G-16c
     * guards, and `TierLabelJoinTest` fails the file if one reappears.
     */
    private const string TIER_LABELS_FILE = 'race-tier-labels-2026-09-29.json';

    private const array HALF_MAP = [
        1 => 'Early',
        2 => 'Late',
    ];

    private const string SOURCE_URL = 'https://gametora.com/umamusume';

    private const string SNAPSHOT_PATH = 'database/seeders/data';

    private const string SOURCE_TIMEZONE = 'Asia/Tokyo';

    private const string UNITY_CUP_FILE = 'unity-cup-team-races.json';

    public function run(): void
    {
        $this->seedUraFinale();
        $this->seedUnityCup();
    }

    /**
     * @return array<string, array<string, mixed>> keyed by normalized race name
     */
    private function tierLabels(): array
    {
        /** @var array{rows?: list<array<string, mixed>>, fetched_at?: string} $doc */
        $doc = $this->loadJson(self::TIER_LABELS_FILE);

        if ($doc === []) {
            // R76: the extraction is evidence, not a dependency. Without it no row earns a label,
            // which is the honest state rather than a failure — but 155 labels going missing in
            // silence is the same outcome as a crash wearing a green exit code, so it is said out
            // loud. The schedule, the fan figures and the ordering all come from the client export
            // and are unaffected.
            Log::warning(
                'The tier-label extraction '.self::TIER_LABELS_FILE.' is missing or unreadable, so every '
                .'scenario slot is seeded with a null tier. Re-run the join to get the labels back; the '
                .'race schedule itself is unaffected (R76).'
            );

            return [];
        }

        $map = [];

        foreach ($doc['rows'] ?? [] as $row) {
            $map[$this->normalizeName((string) ($row['name'] ?? ''))] = $row;
        }

        return $map;
    }

    private function normalizeName(string $name): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $name) ?? $name));
    }

    /**
     * Where a label came from, stated per row rather than assumed from the file's existence.
     *
     * An unlabelled row is still an export row, so the default is the export: the absence of a
     * tier says nothing was sourced about the tier, not that the row has no provenance.
     * `ScenarioSlotSeederTest`'s completeness check is what enforces that distinction.
     *
     * @param  array<string, mixed>  $row
     */
    private function tierSourceUrl(array $row): string
    {
        return match ($row['scope'] ?? null) {
            'two-publishers' => 'https://game8.co/games/Umamusume-Pretty-Derby/archives/536131'
                .' + https://uma.guide/agenda-planner/',
            default => self::SOURCE_URL,
        };
    }

    private function seedUraFinale(): void
    {
        $uraRaces = $this->loadJson('ura-races.json');
        $instances = $this->indexById($this->loadJson('race_instances.json'));
        $races = $this->indexByIntId($this->loadJson('races.json'));
        $labels = $this->tierLabels();

        /** @var array{fetched_at?: string} $labelDoc */
        $labelDoc = $this->loadJson(self::TIER_LABELS_FILE);
        $fetchedAt = now();
        $evidenceFetchedAt = isset($labelDoc['fetched_at'])
            ? Carbon::parse((string) $labelDoc['fetched_at'])
            : $fetchedAt;
        $sortOrder = 0;

        foreach ($uraRaces as $uraRow) {
            if (($uraRow['month'] ?? 0) === 99999) {
                continue;
            }

            $instanceId = (string) ($uraRow['id'] ?? '');
            $instance = $instances[$instanceId] ?? null;
            if ($instance === null) {
                continue;
            }

            $raceId = $uraRow['instance'] ?? null;
            $race = $raceId !== null ? ($races[$raceId] ?? null) : null;
            if ($race === null) {
                continue;
            }

            if (in_array('en', $race['unreleased_servers'] ?? [], true)) {
                continue;
            }

            $half = self::HALF_MAP[$uraRow['half'] ?? 0] ?? null;
            if ($half === null) {
                continue;
            }

            $title = $instance['details']['name_en']
                ?? $race['name_en']
                ?? "Race #{$instanceId}";
            $sourceKey = (string) ($uraRow['instance'] ?? $instanceId);

            // Joined on the race's own name, which is the identity both publishers publish under.
            // The export's numeric grade is never consulted for a label.
            $labelRow = $labels[$this->normalizeName($title)] ?? null;
            $tier = $labelRow['tier'] ?? null;
            $tierSourceUrl = $labelRow === null ? self::SOURCE_URL : $this->tierSourceUrl($labelRow);
            $tierFetchedAt = $tier === null ? $fetchedAt : $evidenceFetchedAt;

            $description = ! empty($instance['description'])
                ? implode(' ', $instance['description'])
                : null;

            $manualUraSlot = ScenarioSlot::where([
                'scenario_key' => 'ura_finale',
                'month' => $uraRow['month'],
                'half' => $half,
                'kind' => 'goal_race',
                'source_key' => $sourceKey,
            ])->where('is_manual', true)->first();

            if ($manualUraSlot !== null) {
                $sortOrder++;

                continue;
            }

            ScenarioSlot::updateOrCreate(
                [
                    'scenario_key' => 'ura_finale',
                    'month' => $uraRow['month'],
                    'half' => $half,
                    'kind' => 'goal_race',
                    'source_key' => $sourceKey,
                ],
                [
                    'slot_label' => $tier ?? 'Race',
                    'title' => $title,
                    'description' => $description,
                    'tier' => $tier,
                    'fans_needed' => $uraRow['fans_needed'] ?? null,
                    'is_mandatory' => false,
                    'sort_order' => $sortOrder++,
                    'source_url' => $tierSourceUrl,
                    'snapshot_path' => self::SNAPSHOT_PATH.'/'.($tier === null ? 'races.json' : self::TIER_LABELS_FILE),
                    'fetched_at' => $tierFetchedAt,
                    'source_timezone' => self::SOURCE_TIMEZONE,
                    'is_manual' => false,
                ],
            );
        }
    }

    private function seedUnityCup(): void
    {
        $doc = $this->loadJson(self::UNITY_CUP_FILE);
        if ($doc === []) {
            Log::warning('Unity Cup extract '.self::UNITY_CUP_FILE.' is missing or unreadable; no team-race slots seeded.');

            return;
        }

        $fetchedAt = isset($doc['fetched_at'])
            ? Carbon::parse((string) $doc['fetched_at'])
            : now();

        foreach ($doc['rows'] ?? [] as $row) {
            $manualUnitySlot = ScenarioSlot::where([
                'scenario_key' => $doc['scenario_key'] ?? 'unity_cup',
                'month' => (int) $row['month'],
                'half' => (string) $row['half'],
                'kind' => $doc['kind'] ?? 'team_race',
                'source_key' => (string) $row['source_key'],
            ])->where('is_manual', true)->first();

            if ($manualUnitySlot !== null) {
                continue;
            }

            ScenarioSlot::updateOrCreate(
                [
                    'scenario_key' => $doc['scenario_key'] ?? 'unity_cup',
                    'month' => (int) $row['month'],
                    'half' => (string) $row['half'],
                    'kind' => $doc['kind'] ?? 'team_race',
                    'source_key' => (string) $row['source_key'],
                ],
                [
                    'slot_label' => (string) ($row['slot_label'] ?? ''),
                    'title' => (string) ($row['title'] ?? ''),
                    'description' => (string) ($row['description'] ?? ''),
                    'tier' => null,
                    'fans_needed' => null,
                    'is_mandatory' => false,
                    'sort_order' => (int) ($row['sort_order'] ?? 0),
                    'source_url' => (string) ($doc['source_url'] ?? ''),
                    'snapshot_path' => (string) ($doc['snapshot_path'] ?? self::SNAPSHOT_PATH.'/'.self::UNITY_CUP_FILE),
                    'fetched_at' => $fetchedAt,
                    'source_timezone' => (string) ($doc['source_timezone'] ?? self::SOURCE_TIMEZONE),
                    'is_manual' => false,
                ],
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadJson(string $filename): array
    {
        $path = database_path('seeders/data/'.$filename);
        if (! file_exists($path)) {
            return [];
        }

        return json_decode(file_get_contents($path), true) ?? [];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<string, array<string, mixed>>
     */
    private function indexById(array $rows): array
    {
        $indexed = [];
        foreach ($rows as $row) {
            $indexed[(string) ($row['id'] ?? '')] = $row;
        }

        return $indexed;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, array<string, mixed>>
     */
    private function indexByIntId(array $rows): array
    {
        $indexed = [];
        foreach ($rows as $row) {
            if (isset($row['id'])) {
                $indexed[(int) $row['id']] = $row;
            }
        }

        return $indexed;
    }
}
