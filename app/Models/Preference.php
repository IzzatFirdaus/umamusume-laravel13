<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\PreferenceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use JsonException;

/**
 * One Trainer UI preference, one row per key (PRD US-11).
 *
 * A key-value store on purpose: the set of preferences is a contract that changes
 * with rulings, not a schema, and there is no `user_id` because a single-Trainer
 * local tool has no accounts to scope one to (PRD §6 non-goal 1).
 *
 * SQLite is the only store. PRD §6 non-goal 12 cuts browser-side authoritative
 * data, so nothing here may be mirrored to `localStorage` (research D-104) —
 * reading a preference from the browser would reintroduce the second source of
 * truth this table exists to end.
 *
 * @property string $key
 * @property string $value
 */
#[Fillable(['key', 'value'])]
class Preference extends Model
{
    /** @use HasFactory<PreferenceFactory> */
    use HasFactory;

    /**
     * The keys PRD US-11 authorizes (SCREEN_SPEC.md §7-5). One list for the store, the writer's
     * validation and the screen that reads them back, so a third key is added in the one place
     * the ruling lives rather than in three.
     *
     * `settings` is the structured preferences' one key: a JSON object in `value` whose own key
     * set is `SETTINGS_KEYS`, so the table stays one-row-per-key and the blob is one preference
     * among them rather than a second storage shape.
     */
    public const KEYS = ['theme', 'failure_estimate', 'settings'];

    /**
     * The keys the `settings` blob carries (SCREEN-024, the D18b slice plan). One list for the
     * writer's validation, the screen that renders them and every reader that pre-fills from
     * them, for the same reason `KEYS` exists.
     *
     * `units` is deliberately absent: `RaceCatalogSlot::distanceLabel()` prints metres because
     * the client does, no source publishes an imperial rendering, and a key with no reader is
     * the drift `KEYS` exists to refuse. `race_risk_thresholds` is held on `ADR-0016`.
     *
     * `character_accent` is separate from these six ordinary reset keys: one of the ten
     * allowed identifiers, or null/absent for no character. Stored as a leaf in the
     * settings blob; omission preserves the existing selection, explicit null removes only it.
     */
    public const SETTINGS_KEYS = ['default_scenario', 'recommendation_aggressiveness', 'stat_target_defaults', 'language', 'dashboard_layout', 'dashboard_hidden_cards'];

    public const REQUEST_SETTINGS_KEYS = [...self::SETTINGS_KEYS, 'character_accent'];

    public const THEMES = ['light', 'dark', 'eva01', 'dreamers-dawn'];

    /**
     * The recommendation-aggressiveness values the screen offers. Stored now; `TrainerAdvisor`
     * reads it in a follow-up slice, which the control's own `title` says.
     */
    public const AGGRESSIVENESS = ['conservative', 'balanced', 'aggressive'];

    /**
     * The ten character accent identifiers in the current appearance contract. A stored
     * value outside this list is not an allowed character selection; the reader returns null for it.
     */
    public const CHARACTER_ACCENTS = ['special-week', 'rice-shower', 'gold-ship', 'silence-suzuka', 'tokai-teio', 'mejiro-mcqueen', 'symboli-rudolf', 'mayano-top-gun', 'haru-urara', 'agnes-tachyon'];

    /** @return list<array{value: string, label: string, hint: string}> */
    public static function characterAccentOptions(): array
    {
        $names = ['Special Week', 'Rice Shower', 'Gold Ship', 'Silence Suzuka', 'Tokai Teio', 'Mejiro McQueen', 'Symboli Rudolf', 'Mayano Top Gun', 'Haru Urara', 'Agnes Tachyon'];
        $identities = ["Dreamer's Dawn", 'Midnight Rose', 'Crimson Voyage', 'Emerald Horizon', 'Imperial Blue', 'Noble Elegance', 'Imperial Authority', 'Sunset Squadron', 'Spring Blossom', 'Quantum Circuit'];

        return array_map(static fn (string $id, string $name, string $identity): array => [
            'value' => $id,
            'label' => $name,
            'hint' => $identity,
        ], self::CHARACTER_ACCENTS, $names, $identities);
    }

    /**
     * The languages this build can render. The corpus is Global-labelled, so there is one.
     */
    public const LANGUAGES = ['en'];

    public $incrementing = false;

    protected $keyType = 'string';

    protected $primaryKey = 'key';

    /**
     * The private concurrency-metadata row (OD-CAS P2, accepted #959). Not a Trainer setting:
     * it carries the monotonic epoch+counter opaque token that fences stale writes. Excluded
     * from export automatically (export reads the `settings` key only). No DDL — the table is
     * key string PK / value text, so this is one more row of its own.
     */
    public const REVISION_KEY = '__preferences_revision';

    /**
     * The stored revision token, or null when the editor is unavailable (absent/corrupt row).
     * A missing token refuses all writes rather than implying an initial baseline (#959 clause 1).
     */
    public static function revision(): ?string
    {
        return static::get(self::REVISION_KEY);
    }

    /**
     * Activation-only initialization of the revision row (separately authorised; #959 clause 1).
     * Idempotent by contract: a second call must not rotate or revalidate an existing row.
     * The caller (activation) must prove re-seed/updateOrCreate never recreates or rotates it.
     */
    public static function initializeRevision(string $token): void
    {
        if (static::revision() !== null) {
            return;
        }

        if (self::successor($token) === null) {
            throw new InvalidArgumentException('A preference revision must contain an epoch and a bounded decimal counter.');
        }

        static::query()->insertOrIgnore([
            'key' => self::REVISION_KEY,
            'value' => $token,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        self::clearAppearanceMemo();
    }

    /**
     * Atomic write-first compare-and-advance in one transaction (#959 clause 3).
     *
     * The first statement conditionally updates the reserved row `WHERE key=? AND value=?`.
     * Exactly one affected row is required (feasible per `Builder::update`); zero rows = conflict
     * (a stale or foreign baseline), and no preference mutation is applied. On success the caller
     * re-reads/validates raw settings in the same transaction and applies mutations.
     *
     * Returns true when the revision advanced (caller may proceed), false on conflict.
     */
    public static function advanceRevision(string $expected): bool
    {
        $next = self::successor($expected);

        if ($next === null) {
            return false;
        }

        $advanced = static::query()
            ->whereKey(self::REVISION_KEY)
            ->where('value', $expected)
            ->update(['value' => $next]) === 1;

        self::clearAppearanceMemo();

        return $advanced;
    }

    /**
     * The successor token: a fresh monotonic epoch+counter opaque value, server-owned (#959 clause 2).
     * Grammar/bounds are server-controlled; no wrap/reuse within an epoch. The value is opaque to
     * the client (ABA-admitted at value level, blocked by monotonic advance — clause 8).
     *
     * The counter is the trailing decimal segment, incremented without machine-integer overflow;
     * the epoch prefix is preserved. Upgrade path: a dedicated epoch table if an epoch ever needs
     * to rotate independently of the counter.
     */
    public static function successor(string $current): ?string
    {
        if (preg_match('/\A(?<epoch>[A-Za-z0-9](?:[A-Za-z0-9._:-]{0,126}[A-Za-z0-9])?)-(?<counter>0|[1-9][0-9]{0,31})\z/', $current, $matches) !== 1) {
            return null;
        }

        $counter = $matches['counter'];
        for ($index = strlen($counter) - 1; $index >= 0; $index--) {
            if ($counter[$index] !== '9') {
                $counter[$index] = (string) ((int) $counter[$index] + 1);

                return $matches['epoch'].'-'.$counter;
            }

            $counter[$index] = '0';
        }

        return strlen($counter) < 32 ? $matches['epoch'].'-1'.$counter : null;
    }

    /**
     * The stored value for a key, or null when the Trainer has never set it.
     * Absence is the default: a preference that has no row is not a preference
     * holding an empty string.
     */
    public static function get(string $key): ?string
    {
        $value = static::query()->whereKey($key)->value('value');

        return $value === null ? null : (string) $value;
    }

    /**
     * The stored theme, or null when the stored value is not a theme. PRD US-11 authorises light,
     * dark and follow-the-OS, and the third is the absence of a row. The owner added the
     * standalone `eva01` palette on 2026-10-24, so it is a resolved value too; any other value
     * must not reach the document as `data-theme="system"`, which would match no stylesheet and
     * silently pin light.
     */
    public static function resolvedTheme(): ?string
    {
        $theme = static::get('theme');

        return in_array($theme, self::THEMES, true) ? $theme : null;
    }

    /**
     * The requested character accent: the stored `settings.character_accent`, or null when the
     * key is absent or holds a value outside the allowlist. This is the Trainer's selection,
     * retained while either standalone theme suppresses it and restored on returning to an ordinary base.
     */
    public static function requestedCharacterAccent(): ?string
    {
        $accent = static::settings()['character_accent'] ?? null;

        return is_string($accent) && in_array($accent, static::CHARACTER_ACCENTS, true) ? $accent : null;
    }

    /**
     * The effective character accent for first paint: the requested accent, or null under the
     * standalone themes (which carry no accent). The server composes this so the document
     * root and the Inertia payload agree on one authoritative value — no independent client read
     * that could produce an inconsistent snapshot.
     */
    public static function effectiveCharacterAccent(): ?string
    {
        if (in_array(static::resolvedTheme(), ['eva01', 'dreamers-dawn'], true)) {
            return null;
        }

        return static::requestedCharacterAccent();
    }

    /**
     * The request object that owns the current snapshot memo, or null outside a request.
     *
     * The container's `request` is a singleton per request and is rebound (a new object) for the
     * next one, so identity is enough to tell two requests apart. `app()` is guarded because the
     * model can be reached from a console command that has no request at all.
     */
    private static function currentRequest(): ?object
    {
        if (! function_exists('app') || ! app()->bound('request')) {
            return null;
        }

        return app('request');
    }

    /**
     * The per-request memo for `appearanceSnapshot()`, cleared by every writer below.
     *
     * The Inertia middleware and the Blade view composer both ask for the snapshot on a full page
     * load; without the memo that is six reads, and the shell budget is three. The memo is keyed on
     * the request object, not on the process, so a long-lived worker (and the test client, which
     * makes several requests in one process) cannot serve a stale snapshot to the next request.
     *
     * @var array{theme: ?string, settings: array<string, mixed>, failureEstimate: string, characterAccent: ?string, requestedCharacterAccent: ?string, preferencesRevision: ?string}|null
     */
    private static ?array $appearanceMemo = null;

    private static ?object $appearanceMemoOwner = null;

    /**
     * The whole appearance snapshot in three reads rather than six.
     *
     * The Inertia share and the Blade view composer both need theme, effective accent, requested
     * accent and revision. Asking each accessor for its own answer cost one query apiece and put
     * seven more on every page — enough to break the cockpit and catalogue query budgets, which
     * is how this was found. The settings blob and the theme row are read once here and the four
     * values are derived from them, so the snapshot is also internally consistent by construction:
     * no interleaved write can make `theme` and `characterAccent` disagree.
     *
     * @return array{theme: ?string, settings: array<string, mixed>, failureEstimate: string, characterAccent: ?string, requestedCharacterAccent: ?string, preferencesRevision: ?string}
     */
    public static function appearanceSnapshot(): array
    {
        $owner = self::currentRequest();

        if ($owner !== null && self::$appearanceMemo !== null && self::$appearanceMemoOwner === $owner) {
            return self::$appearanceMemo;
        }

        self::$appearanceMemoOwner = $owner;

        // A read transaction gives all editor reads the same SQLite snapshot. Memoisation alone
        // cannot prevent a concurrent commit between separately executed SELECT statements.
        [$theme, $settings, $scalars] = DB::transaction(static fn (): array => [
            static::resolvedTheme(),
            static::settings(),
            static::query()->whereKey([self::REVISION_KEY, 'failure_estimate'])->pluck('value', 'key'),
        ]);
        $stored = $settings['character_accent'] ?? null;

        $requested = is_string($stored) && in_array($stored, static::CHARACTER_ACCENTS, true)
            ? $stored
            : null;

        return self::$appearanceMemo = [
            'theme' => $theme,
            'settings' => $settings,
            'failureEstimate' => (string) ($scalars['failure_estimate'] ?? 'off'),
            // Standalone bases suppress the effective accent while retaining the requested selection.
            'characterAccent' => in_array($theme, ['eva01', 'dreamers-dawn'], true) ? null : $requested,
            'requestedCharacterAccent' => $requested,
            'preferencesRevision' => isset($scalars[self::REVISION_KEY]) ? (string) $scalars[self::REVISION_KEY] : null,
        ];
    }

    public static function put(string $key, string $value): void
    {
        self::clearAppearanceMemo();

        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function forget(string $key): void
    {
        self::clearAppearanceMemo();
        static::query()->whereKey($key)->delete();
    }

    public static function clearAppearanceMemo(): void
    {
        self::$appearanceMemo = null;
        self::$appearanceMemoOwner = null;
    }

    /**
     * The structured preferences, keyed by `SETTINGS_KEYS`, or an empty array when the Trainer has
     * never saved one.
     *
     * An empty array rather than null, so a reader never tests for a missing offset — the same
     * contract `SetupDraft::read()` states for its own bag. An empty array cannot be stored (the
     * writer drops the row instead, the way `theme`'s follow-the-OS does), so `[]` unambiguously
     * means "not set".
     *
     * @return array<string, mixed>
     */
    public static function settings(): array
    {
        $raw = static::get('settings');

        if ($raw === null) {
            return [];
        }

        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            // A blob that does not decode is not a preference the app can read, and inventing
            // defaults for it would be a second claim about what the Trainer chose. Absence is
            // the honest answer; the row stays; the writer refuses corrupt stored bytes instead of silently overwriting them.
            return [];
        }

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Writes the whole settings blob, replacing whatever was there.
     *
     * @param  array<string, mixed>  $blob
     */
    public static function putSettings(array $blob): void
    {
        static::put('settings', (string) json_encode((object) $blob, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION));
    }
}
