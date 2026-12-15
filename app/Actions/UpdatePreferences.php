<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Preference;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use JsonException;
use stdClass;

/** Applies the two preference contracts inside one SQLite write transaction. */
class UpdatePreferences
{
    /**
     * @param  array<string, mixed>  $preferences
     * @return array{revision: ?string}
     */
    public function execute(array $preferences, bool $accentOnly, ?string $expected): array
    {
        try {
            return DB::transaction(function () use ($preferences, $accentOnly, $expected): array {
                if ($expected !== null) {
                    if (! Preference::advanceRevision($expected)) {
                        throw ValidationException::withMessages([
                            'preferences' => 'These preferences have changed or are unavailable. Reload the page before saving again.',
                        ]);
                    }
                } else {
                    // Acquire SQLite's writer reservation before checking the legacy cutover state.
                    // A concurrent activation cannot insert the revision between this check and save.
                    $hasRevision = DB::table('preferences')->where('key', Preference::REVISION_KEY)
                        ->update(['value' => DB::raw('value')]) > 0;

                    if ($hasRevision || $accentOnly) {
                        throw ValidationException::withMessages([
                            'preferences' => 'Character accent updates require a current preferences revision. Reload the page before saving again.',
                        ]);
                    }
                }

                $settings = $this->storedSettings();
                $submitted = (array) ($preferences['settings'] ?? []);

                if (! $accentOnly) {
                    foreach (Preference::SETTINGS_KEYS as $key) {
                        unset($settings[$key]);
                        if (isset($submitted[$key])) {
                            $settings[$key] = $submitted[$key];
                        }
                    }

                    if (isset($settings['stat_target_defaults']) && is_array($settings['stat_target_defaults'])) {
                        $settings['stat_target_defaults'] = array_filter(
                            $settings['stat_target_defaults'],
                            static fn (mixed $value): bool => $value !== null,
                        );
                    }

                    if (isset($settings['dashboard_layout'])) {
                        $settings['dashboard_layout'] = match ($settings['dashboard_layout']) {
                            'compact', 'focused' => 'compact',
                            'wide', 'wide_bento' => config('dashboard.wide_bento_enabled') ? 'wide' : 'standard',
                            default => 'standard',
                        };
                    }

                    if ($preferences['theme'] === null) {
                        Preference::forget('theme');
                    } else {
                        Preference::put('theme', (string) $preferences['theme']);
                    }

                    Preference::put('failure_estimate', (string) $preferences['failure_estimate']);
                }

                if (array_key_exists('character_accent', $submitted)) {
                    if ($submitted['character_accent'] === null) {
                        unset($settings['character_accent']);
                    } else {
                        $settings['character_accent'] = $submitted['character_accent'];
                    }
                }

                if ($settings === []) {
                    Preference::forget('settings');
                } else {
                    Preference::putSettings($settings);
                }

                return [
                    'revision' => $expected === null ? null : Preference::successor($expected),
                ];
            }, 3);
        } finally {
            // Never retain a snapshot of values from an attempt that rolled back.
            Preference::clearAppearanceMemo();
        }
    }

    /** @return array<string, mixed> */
    private function storedSettings(): array
    {
        $raw = Preference::get('settings');
        if ($raw === null) {
            return [];
        }

        try {
            $decoded = json_decode($raw, false, 512, JSON_THROW_ON_ERROR);
            // Do not silently round an opaque integer outside PHP's representable range.
            $lossless = json_decode($raw, false, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
            if ($decoded instanceof stdClass && json_encode($decoded, JSON_THROW_ON_ERROR) === json_encode($lossless, JSON_THROW_ON_ERROR)) {
                return get_object_vars($decoded);
            }
        } catch (JsonException) {
            // The refusal below preserves the original bytes and rolls back the revision advance.
        }

        throw ValidationException::withMessages([
            'preferences' => 'The saved settings could not be read. Nothing was changed; repair the saved settings before trying again.',
        ]);
    }
}
