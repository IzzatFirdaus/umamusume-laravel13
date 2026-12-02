<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\PreferenceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
     * `character_accent` is the OD-CAS character appearance preference (P1): one of the three
     * pilot-qualified identifiers, or null/absent for no character. Stored as a leaf in the
     * settings blob; omission preserves the existing selection, explicit null removes only it.
     */
    public const SETTINGS_KEYS = ['default_scenario', 'recommendation_aggressiveness', 'stat_target_defaults', 'language', 'dashboard_layout', 'dashboard_hidden_cards', 'character_accent'];

    /**
     * The recommendation-aggressiveness values the screen offers. Stored now; `TrainerAdvisor`
     * reads it in a follow-up slice, which the control's own `title` says.
     */
    public const AGGRESSIVENESS = ['conservative', 'balanced', 'aggressive'];

    /**
     * The character accent identifiers the OD-CAS pilot authorizes (P1): the three
     * synthetically qualified palettes. A stored value outside this list is not a character
     * the pilot holds, so it must not resolve as one; the reader returns null for it.
     */
    public const CHARACTER_ACCENTS = ['special-week', 'rice-shower', 'gold-ship'];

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
        if (static::revision() === null) {
            static::put(self::REVISION_KEY, $token);
        }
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
        return static::query()
            ->whereKey(self::REVISION_KEY)
            ->where('value', $expected)
            ->update(['value' => self::successor($expected)]) === 1;
    }

    /**
     * The successor token: a fresh monotonic epoch+counter opaque value, server-owned (#959 clause 2).
     * Grammar/bounds are server-controlled; no wrap/reuse within an epoch. The value is opaque to
     * the client (ABA-admitted at value level, blocked by monotonic advance — clause 8).
     *
     * ponytail: counter is the trailing integer segment of the current token, incremented by one;
     * the epoch prefix is preserved. Upgrade path: a dedicated epoch table if an epoch ever needs
     * to rotate independently of the counter.
     */
    private static function successor(string $current): string
    {
        $epoch = $current;
        $counter = 0;

        if (preg_match('/^(?<epoch>.+)-(?<counter>\d+)$/', $current, $matches) === 1) {
            $epoch = $matches['epoch'];
            $counter = (int) $matches['counter'];
        }

        return $epoch.'-'.(string) ($counter + 1);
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

        return in_array($theme, ['light', 'dark', 'eva01'], true) ? $theme : null;
    }

    /**
     * The requested character accent: the stored `settings.character_accent`, or null when the
     * key is absent or holds a value outside the allowlist. This is the Trainer's selection,
     * retained even while EVA-01 suppresses it (so leaving EVA-01 restores it).
     */
    public static function requestedCharacterAccent(): ?string
    {
        $accent = static::settings()['character_accent'] ?? null;

        return is_string($accent) && in_array($accent, static::CHARACTER_ACCENTS, true) ? $accent : null;
    }

    /**
     * The effective character accent for first paint: the requested accent, or null under the
     * standalone EVA-01 base (which carries no accent). The server composes this so the document
     * root and the Inertia payload agree on one authoritative value — no independent client read
     * that could produce an inconsistent snapshot.
     */
    public static function effectiveCharacterAccent(): ?string
    {
        if (static::resolvedTheme() === 'eva01') {
            return null;
        }

        return static::requestedCharacterAccent();
    }

    public static function put(string $key, string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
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
            // the honest answer; the row stays so the Trainer can see and overwrite it.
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
        static::put('settings', (string) json_encode($blob, JSON_THROW_ON_ERROR));
    }
}
