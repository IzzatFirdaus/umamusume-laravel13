<?php

namespace App\Http\Middleware;

use App\Enums\RunStatus;
use App\Models\Preference;
use App\Models\TrainingRun;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        // One read of the appearance store, shared by `app` and `preferences` below: each accessor
        // used to query for itself, and seven extra queries per page broke the cockpit and
        // catalogue budgets.
        $appearance = Preference::appearanceSnapshot();

        return [
            ...parent::share($request),
            'app' => Inertia::always([
                'name' => config('app.name'),
                'version' => $this->appVersion(),
                // No source defines a Global ruleset version (docs/proposals/design-2.0.md §48),
                // so this is a named absence, never an invented number.
                'ruleset' => null,
                // The Blade shell writes `data-theme` on the first paint, and an Inertia visit never
                // re-renders it. Shared so `useAppearance` can move the attribute with the stored value
                // instead of waiting for a full reload. Null means follow-the-OS.
                'theme' => $appearance['theme'],
                // OD-CAS P2: the authoritative appearance snapshot. `characterAccent` is the
                // effective value (null under either standalone theme). `requestedCharacterAccent` is the
                // retained selection. The client applies these rather than re-reading the blob, so
                // first paint and navigation cannot diverge.
                'characterAccent' => $appearance['characterAccent'],
                'requestedCharacterAccent' => $appearance['requestedCharacterAccent'],
                'characterAccents' => Preference::CHARACTER_ACCENTS,
                // OD-CAS P3: the opaque revision the client orders responses by (delayed-response
                // rejection). Null pre-cutover.
                'preferencesRevision' => $appearance['preferencesRevision'],
            ]),
            // The one confirmation surface (the Blade shell's `session('status')`), shared so
            // ported pages and the layout render it the same way.
            'flash' => [
                'status' => fn () => $request->session()->get('status'),
                'error' => fn () => $request->session()->get('error'),
                'preferencesOutcome' => fn () => $request->session()->get('preferencesOutcome'),
                'appearanceReadId' => fn () => $request->session()->get('appearanceReadId'),
                'preferencesSavedRevision' => fn () => $request->session()->get('preferencesSavedRevision'),
            ],
            // Shared so every page can read display preferences without each controller
            // re-querying the store (PLAN 6B.14, 6B.15).
            'preferences' => [
                'settings' => $appearance['settings'],
            ],
            // The Dashboard's layout gate (DL.14): a config fact shared so the page's `wide_bento`
            // branch and the Settings radio read one flag rather than two.
            'dashboard' => [
                'wide_bento_enabled' => (bool) config('dashboard.wide_bento_enabled'),
            ],
            // The shell's active-career pill (HFW `.topbar > .who`). Shared rather than passed by each
            // controller: the bar renders on every screen and the count is one indexed COUNT, so the
            // alternative is the same query duplicated in eleven controllers.
            'activeCareerCount' => fn (): int => TrainingRun::query()
                ->where('status', RunStatus::Active)
                ->count(),
        ];
    }

    /**
     * The application version, read from `VERSION.md` (its single source). A missing file or an
     * unparseable line yields null, which the shell renders as an absence rather than a guess.
     */
    private function appVersion(): ?string
    {
        $path = base_path('VERSION.md');

        if (! is_file($path)) {
            return null;
        }

        $contents = (string) file_get_contents($path);

        if (preg_match('/Current version:\s*`([^`]+)`/', $contents, $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }
}
