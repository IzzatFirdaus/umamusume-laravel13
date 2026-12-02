<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\BackupDatabase;
use App\Http\Requests\UpdatePreferenceRequest;
use App\Models\Preference;
use App\Services\ScenarioCaps;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * The only writer for the `preferences` table (PRD US-11, SCREEN_SPEC.md §7-5).
 *
 * Two scalar keys, one row each, and one structured blob in a row of its own. The theme's third
 * authorized value, follow the OS, is stored as the absence of a row rather than as the word
 * `system`, because that is what the composer in `AppServiceProvider` already resolves; the
 * settings blob resolves "nothing stored" the same way, by dropping its row.
 *
 * The Data actions are the two the app can actually perform (SCREEN-024, the D18b slice plan):
 * Export streams this tool's own data as JSON, and Backup writes a server-side snapshot. Restore
 * and Reset are destructive and owner-scoped, so they are absences on the screen rather than
 * routes that would need a ruling this slice does not carry.
 */
class PreferenceController extends Controller
{
    public function edit(): Response
    {
        // The same rule the layout composer applies: a stored value outside the resolved
        // themes is not a theme, so it must not come back preselected as if it were.
        // `eva01` is a resolved theme (owner request 2026-10-24).
        $theme = Preference::get('theme');
        $settings = Preference::settings();

        return Inertia::render('Preferences/Edit', [
            'theme' => in_array($theme, ['light', 'dark', 'eva01', 'dreamers-dawn'], true) ? $theme : null,
            'failureEstimate' => Preference::get('failure_estimate') ?? 'off',
            // D18b (SCREEN-024): the stored structured preferences, normalised so the page never
            // tests for a missing offset. `stat_target_defaults` carries the matrix's own stat
            // names as keys, exactly as the blob was validated to.
            'settings' => [
                'default_scenario' => isset($settings['default_scenario']) && is_string($settings['default_scenario'])
                    ? $settings['default_scenario']
                    : null,
                'recommendation_aggressiveness' => isset($settings['recommendation_aggressiveness']) && is_string($settings['recommendation_aggressiveness'])
                    ? $settings['recommendation_aggressiveness']
                    : null,
                'stat_target_defaults' => $this->statTargetDefaults(
                    isset($settings['stat_target_defaults']) && is_array($settings['stat_target_defaults'])
                        ? $settings['stat_target_defaults']
                        : [],
                ),
                'language' => isset($settings['language']) && is_string($settings['language'])
                    ? $settings['language']
                    : null,
                'dashboard_layout' => isset($settings['dashboard_layout']) && is_string($settings['dashboard_layout'])
                    ? (match ($settings['dashboard_layout']) {
                        'compact', 'focused' => 'compact',
                        'wide' => 'wide',
                        default => 'standard',
                    })
                    : null,
                'dashboard_hidden_cards' => isset($settings['dashboard_hidden_cards']) && is_array($settings['dashboard_hidden_cards'])
                    ? $settings['dashboard_hidden_cards']
                    : null,
                // OD-CAS P1: the character accent leaf. A stored value outside the pilot list
                // resolves as null (no character), never as a preselected character.
                'character_accent' => isset($settings['character_accent']) && is_string($settings['character_accent'])
                    && in_array($settings['character_accent'], Preference::CHARACTER_ACCENTS, true)
                    ? $settings['character_accent']
                    : null,
            ],
            // The Default-scenario control reads the matrix as a whole — one option per entry the
            // config composes — and never branches on one of them (D-240, gate G-33).
            'scenarioOptions' => collect((array) config('scenarios.scenarios'))
                ->map(static fn (mixed $definition, string $key): array => [
                    'value' => $key,
                    'label' => (string) ($definition['label'] ?? $key),
                ])
                ->values()
                ->all(),
            'statOrder' => array_values((array) config('scenarios.stat_order')),
            'hardCap' => ScenarioCaps::hardCap(),
            'exportUrl' => route('preferences.export'),
            'backupUrl' => route('preferences.backup'),
            // DL.14: the Wide Bento gate, so the Settings radio is disabled (and the writer guards)
            // while the DESIGN.md:210-221 ruling is outstanding.
            'wideBentoEnabled' => (bool) config('dashboard.wide_bento_enabled'),
            // OD-CAS P2: the current private revision token (null = pre-cutover legacy mode). The
            // form echoes it as the X-TrainerDesk-Preferences-Baseline header on save post-cutover.
            'preferencesRevision' => Preference::revision(),
        ]);
    }

    /**
     * The five stat names the matrix holds, each with its stored default or null.
     *
     * A stat the Trainer never set is null rather than zero: a zero is a number nobody entered,
     * and the card's own line says an empty default leaves the build-target step blank. The keys
     * are the matrix's own names, so the screen reads five fields instead of testing for a
     * missing offset.
     *
     * @param  array<string, mixed>  $stored
     * @return array<string, int|null>
     */
    private function statTargetDefaults(array $stored): array
    {
        $defaults = [];

        foreach (array_values((array) config('scenarios.stat_order')) as $stat) {
            $value = $stored[$stat] ?? null;

            $defaults[$stat] = is_numeric($value) ? (int) $value : null;
        }

        return $defaults;
    }

    public function update(UpdatePreferenceRequest $request): RedirectResponse
    {
        $preferences = $request->validated();

        // OD-CAS P2 transport (#959/#962/#963): a fresh ≥128-bit CSPRNG request identity per
        // dispatch, never the Inertia visit ID/uid() (which can degrade to Math.random). Echoed
        // in full in `appearanceReadId` and `preferencesOutcome` so a foreign/missing receipt
        // stays unconfirmed rather than falsely confirming or denying an attempt.
        $requestId = bin2hex(random_bytes(16));

        // The private revision row is the cutover marker (O1: tokenless legacy write refusal only
        // *after* the approved cutover). Absent row = pre-cutover legacy mode: the ordinary settings
        // behaviour is preserved exactly (no header, no advance), so existing consumers keep working.
        $baseline = Preference::revision();

        if ($baseline === null) {
            $previousTheme = Preference::get('theme');
            $this->applyPreferences($preferences);

            $themeChanged = $previousTheme !== ($preferences['theme'] ?? null);

            return redirect()->back()->with('status', $themeChanged
                ? 'Preferences saved. The theme change shows on your next reload.'
                : 'Preferences saved.');
        }

        // Post-cutover: mandatory expected-revision precondition on every mutation (#959 clause 4).
        // Missing/duplicate/malformed/stale never chooses the current token or a legacy bypass.
        $expected = $request->header('X-TrainerDesk-Preferences-Baseline');
        if ($expected === null || $expected === '' || $expected !== $baseline) {
            return redirect()->back()->with([
                'error' => 'This form is out of date. Reload the page and try again.',
                'preferencesOutcome' => 'unconfirmed',
                'appearanceReadId' => $requestId,
            ]);
        }

        // Read before the write: the flash can then say whether the theme actually changed. First paint
        // is composed by the server, so a partial visit repaints nothing, and a Trainer who chose Dark
        // and read a bare "Preferences saved." on a still-light screen read two contradictory sentences.
        $previousTheme = Preference::get('theme');

        // Atomic write-first compare-and-advance in one transaction (#959 clause 3): the first
        // statement conditionally advances the reserved row; exactly one affected row is required.
        // Zero rows = conflict, and no preference mutation is applied. Determinate failure rolls the
        // whole attempt back; an unverified commit is unknown, never a terminal refusal or blind retry.
        $advanced = DB::transaction(function () use ($expected, $preferences): bool {
            if (! Preference::advanceRevision($expected)) {
                return false;
            }

            $this->applyPreferences($preferences);

            return true;
        });

        if (! $advanced) {
            return redirect()->back()->with([
                'error' => 'Another change was saved first. Reload the page and try again.',
                'preferencesOutcome' => 'unconfirmed',
                'appearanceReadId' => $requestId,
            ]);
        }

        // Back to wherever the Trainer was: the control sits in the shared nav, so a save that
        // landed them on a preferences screen would move them off the page they were working on.
        $themeChanged = $previousTheme !== ($preferences['theme'] ?? null);

        return redirect()->back()->with([
            'status' => $themeChanged
                ? 'Preferences saved. The theme change shows on your next reload.'
                : 'Preferences saved.',
            'preferencesOutcome' => 'committed',
            'appearanceReadId' => $requestId,
        ]);
    }

    /**
     * Applies the validated preference mutations (theme, failure estimate, settings blob).
     *
     * The settings merge is the OD-CAS P1 leaf contract: ordinary keys keep legacy whole-blob
     * replacement (omitted or null → dropped); `character_accent` omission preserves the existing
     * selection, explicit null removes only that leaf, and a non-null value sets it.
     *
     * @param  array<string, mixed>  $preferences
     */
    private function applyPreferences(array $preferences): void
    {
        if ($preferences['theme'] === null) {
            Preference::query()->whereKey('theme')->delete();
        } else {
            Preference::put('theme', (string) $preferences['theme']);
        }

        Preference::put('failure_estimate', (string) $preferences['failure_estimate']);

        // The blob is stored whole and sparse: a key the form sent as null is an unset preference,
        // not a null to store — the model's own rule for absence, and the reason a saved-empty
        // blob drops the row the way the theme's follow-the-OS does.
        // OD-CAS P1: explicit null for character_accent removes only that leaf;
        // omission preserves the existing selection.
        $rawSettings = (array) ($preferences['settings'] ?? []);
        $currentSettings = Preference::settings();
        $newSettings = [];
        foreach (Preference::SETTINGS_KEYS as $key) {
            if ($key === 'character_accent') {
                if (array_key_exists('character_accent', $rawSettings)) {
                    // 8e52247f parity: an invalid non-null value preserves the existing
                    // selection rather than being stored; explicit null clears the leaf.
                    if (! is_null($rawSettings['character_accent'])
                        && in_array($rawSettings['character_accent'], Preference::CHARACTER_ACCENTS, true)) {
                        $newSettings['character_accent'] = $rawSettings['character_accent'];
                    } elseif (! is_null($rawSettings['character_accent'])) {
                        if (isset($currentSettings['character_accent'])) {
                            $newSettings['character_accent'] = $currentSettings['character_accent'];
                        }
                    }
                    // If null (explicit removal), do not add to newSettings — the leaf is cleared.
                    // Do not fall through to preserve existing value.
                } elseif (isset($currentSettings['character_accent'])) {
                    $newSettings['character_accent'] = $currentSettings['character_accent'];
                }
                // If key absent from rawSettings and absent from currentSettings: key omitted,
                // nothing stored (accent carried forward from prior save if one existed).
            } elseif (isset($rawSettings[$key])) {
                $newSettings[$key] = $rawSettings[$key];
            }
        }

        if (isset($newSettings['stat_target_defaults']) && is_array($newSettings['stat_target_defaults'])) {
            $newSettings['stat_target_defaults'] = array_filter(
                $newSettings['stat_target_defaults'],
                static fn (mixed $value): bool => $value !== null,
            );
        }

        // The vocabulary rename (2026-10-15) and the DL.12/DL.14 guard, both in the new names: a
        // legacy or hand-written value is stored canonical, and a `wide` that reaches the writer
        // while the flag is off is stored as `standard`, never as a layout the Trainer cannot pick.
        if (isset($newSettings['dashboard_layout']) && is_string($newSettings['dashboard_layout'])) {
            $newSettings['dashboard_layout'] = match ($newSettings['dashboard_layout']) {
                'compact', 'focused' => 'compact',
                'wide', 'wide_bento' => 'wide',
                default => 'standard',
            };

            if ($newSettings['dashboard_layout'] === 'wide' && ! config('dashboard.wide_bento_enabled')) {
                $newSettings['dashboard_layout'] = 'standard';
            }
        }

        if ($newSettings === []) {
            Preference::query()->whereKey('settings')->delete();
        } else {
            Preference::putSettings($newSettings);
        }
    }

    /**
     * The Data panel's Export (SCREEN-024): this tool's own data as one JSON download.
     *
     * Streamed, and to no temporary file — each table is echoed row by row through a cursor, so a
     * career's size costs memory proportional to one row, not to the whole table. The four keys
     * are the export's contract and `PreferenceDataActionsTest` pins them; anything else the
     * export later carries is an addition to that test, not a free key.
     */
    public function export(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            echo '{';
            self::streamRows('training_runs', DB::table('training_runs')->orderBy('id')->cursor());
            echo ',';
            self::streamRows('turn_entries', DB::table('turn_entries')->orderBy('id')->cursor());
            echo ',';
            self::streamRows('veterans', DB::table('veterans')->orderBy('id')->cursor());
            // The structured preferences: the decoded blob, or null when none was ever saved.
            echo ',"preferences":{"settings":'.json_encode(Preference::settings() ?: null, JSON_THROW_ON_ERROR).'}';
            echo '}';
        }, 'trainer-desk-export-'.now()->format('Ymd-His').'.json', ['Content-Type' => 'application/json']);
    }

    /**
     * Streams one table's rows into the export as a JSON array, without holding the table.
     *
     * @param  iterable<int, mixed>  $rows
     */
    private static function streamRows(string $key, iterable $rows): void
    {
        echo '"'.$key.'":[';

        $first = true;

        foreach ($rows as $row) {
            echo $first ? '' : ',';
            // Throw rather than fall silent: a row that does not encode would otherwise be emitted
            // as nothing, and a truncated export is a worse defect than a loud one.
            echo json_encode((array) $row, JSON_THROW_ON_ERROR);
            $first = false;
        }

        echo ']';
    }

    /**
     * The Data panel's Backup (SCREEN-024): a server-side snapshot, never a download.
     *
     * The mechanism is `VACUUM INTO`, which holds a consistent snapshot of a live WAL database;
     * the file lands under `storage/app/backups/` and the flash carries its path, because the
     * thing a Trainer needs to know about a server-side backup is where it went. A failure is
     * unhandled on purpose: there is no second feedback channel to invent, and the app's own 500
     * document is the error state the rest of this tool already uses.
     */
    public function backup(): RedirectResponse
    {
        $destination = BackupDatabase::to();

        return redirect()->back()->with('status', "Backup written to {$destination}.");
    }
}
