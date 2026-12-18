<?php

declare(strict_types=1);

namespace App\Http\Controllers\Career;

use App\Enums\BuildPurpose;
use App\Http\Controllers\Controller;
use App\Http\Requests\Career\StoreDraftBuildTargetRequest;
use App\Models\Advisor\BuildTargetPayload;
use App\Models\Preference;
use App\Models\Skill;
use App\Models\Umamusume;
use App\Services\Career\SetupDraft;
use App\Services\HintDiscount;
use App\Services\ScenarioCaps;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Build Target, `SCREEN-005` (PRD FR-F-1, `ADR-0020` §1). Step 3 of the setup wizard, headed
 * "Your target".
 *
 * **The target is enterable before a run exists.** This step reads and writes the same session draft
 * as steps 1 and 2 (`SetupDraft`'s class docblock carries the reasoning), and the stat ceilings come
 * from `ScenarioCaps::forRun(SetupDraft::planningRun())`: a saved=false `TrainingRun` carrying the
 * draft's scenario, which is all `forRun()` reads. When the draft has no scenario yet the ceilings
 * are the base cap with no bonus, which is `forRun(null)`'s own answer, and the page states that the
 * scenario is not chosen rather than lending a bonus nobody picked.
 *
 * **The server is the authority on the clamp** (`ScenarioCaps::forRun`, `ADR-0015`, KI-47). The page's
 * `max` attribute and its bar mirror the same ceiling as a convenience; the write is refused by
 * `StoreDraftBuildTargetRequest` (one rule set with the run-scoped write) when a number is above it,
 * with the bound named (D-56).
 *
 * **Everything the form offers comes from an owner, not from this file.** The purpose options are
 * `BuildPurpose`'s four cases labelled through `uma.build_purpose` (the map the enum docblock owes),
 * and the distance, surface and style vocabularies are `BuildTargetPayload`'s constants, so the form
 * and the payload's own reader cannot drift. The design brief also names a fifth purpose,
 * "Competitive Build", which has no `BuildPurpose` case: the page discloses that gap in one line
 * rather than offering an option the write would refuse or adding a case (a stored-vocabulary change
 * needing owner approval). Risk tolerance and per-skill marks (Required / High / Optional / Ignore)
 * are not recorded either, for the same reason: `BuildTargetPayload::KEYS` is exactly six keys and
 * `assertKeys()` refuses an unknown one.
 *
 * **The bar is not a readiness verdict.** Whether a target is reachable in the turns left is held
 * computation in this repository; the bar is the entered number against the config cap and nothing
 * more, and it never renders without the number printed beside it.
 */
class BuildTargetController extends Controller
{
    public function show(): Response
    {
        SetupDraft::markVisited(3);
        $planning = SetupDraft::planningRun();

        return Inertia::render('Career/BuildTarget', [
            'visited' => SetupDraft::visited(),
            'choices' => SetupDraft::summary(),
            'saved' => SetupDraft::saved(),
            // The stored payload as entered, or null before one exists: the page names the absence
            // rather than inventing a target. _Dated note 2026-10-08 (D18b): the page now pre-fills
            // the five stat inputs from the Trainer's stored defaults where no target is stored —
            // `statDefaults` below — which is a preference standing in for nothing, because there
            // is nothing stored to stand in for. The sentence above keeps its original wording.
            'target' => SetupDraft::buildTarget(),
            // D18b (SCREEN-024): the Trainer's stored stat-target defaults. The page applies them
            // only where no stored target exists, so a career's own target is never overwritten
            // by a preference.
            'statDefaults' => $this->statDefaults(),
            // The bound each stat is clamped against right now: an entered ceiling where the draft carries
            // one, the scenario's own figure where it does not. This is what the validator refuses a
            // target above, so the page's `max` and the server's clamp are the same number.
            'caps' => ScenarioCaps::forRun($planning),
            // The published arithmetic beside it, so an entered ceiling is visibly the Trainer's own
            // reading rather than a figure the matrix states (`ADR-0025`, D-220).
            'scenarioCaps' => ScenarioCaps::scenarioCaps($planning),
            'enteredCaps' => SetupDraft::caps(),
            // The stats that may carry an entered ceiling, in the matrix's own order. The page iterates
            // this rather than naming a stat, so a fifth entered ceiling shows up without an edit here.
            // D05: the store() redirect flash separates a target that was saved from one left
            // unset, so a null payload never reads as an acknowledged save.
            'capStats' => array_keys(ScenarioCaps::ENTERED_CAPS),
            // The engine ceiling an entered figure may not pass. The page states it as an input's `max`;
            // the request enforces it, because the page's own bound is never the trust boundary.
            'hardCap' => ScenarioCaps::hardCap(),
            'statOrder' => array_values((array) config('scenarios.stat_order')),
            'purposeOptions' => $this->purposeOptions(),
            'distanceBands' => BuildTargetPayload::DISTANCE_BANDS,
            // Each band's coaching emphasis, as the wireframe prints it beside the radio
            // (`career-target.html:147-156`). It arrives from the server because the page holds no
            // band vocabulary of its own: `CareerBuildTargetTest` refuses a scenario or stat name in
            // the component, and these sentences name both the band and the stat the band leans on.
            'distanceBandNotes' => [
                'Sprint' => '1400 m and under · Speed-first',
                'Mile' => '1401–1800 m · Speed-first, stamina as insurance',
                'Medium' => '1801–2400 m · Speed plus the stamina to finish',
                'Long' => '2401 m and up · all five stats high',
            ],
            'surfaces' => BuildTargetPayload::SURFACES,
            'styles' => BuildTargetPayload::STYLES,
            'scenarioLabel' => SetupDraft::scenarioLabel(),
            'scenarioPending' => SetupDraft::read()['scenario'] === null,
            'reviewRequired' => SetupDraft::reviewRequired(),
            // The wireframe's back door returns to the trainee profile (`career-target.html:63`), which
            // is now the step before this one. The roster is the fallback for a draft with no trainee,
            // so a direct visit still has a way back.
            'backUrl' => $this->backUrl(),
            'forwardUrl' => route('preferences.edit'),
            // The step's write URL, supplied server-side the way CareerLayout.vue:11 and
            // UnityCupEditor.vue:20 already receive URLs. No Ziggy dependency is introduced.
            'action' => route('career.target.store'),
            // The stanza's own finale floors, read from the config entry the scenario's caps already come
            // from rather than restated on the page: Sprint 400 / Mile 500 / Medium 600 / Long 700. A
            // second table on the page would be one more place for a published figure to drift.
            'finaleTargets' => [
                'staminaByDistance' => (array) config(
                    'scenarios.scenarios.'.(SetupDraft::read()['scenario'] ?? '').'.finale_targets.stamina_by_distance',
                    [],
                ),
            ],
            // Skill catalogue for the searchable priority picker (P1): the Global scope every read
            // path starts from (ADR-0011 §2), filtered to skills not already in the draft target.
            'picker_skills' => $this->pickerSkills(),
        ]);
    }

    /**
     * The catalogue skills a Trainer can add to the draft target's priority list: the Global scope
     * every read path starts from (ADR-0011 §2), less the skills already named in the draft.
     * `{id, name, sp_cost}` is the whole shape. The picker posts a name and the page accumulates names;
     * the payload expects a list of names. The hint-adjusted cost is included for display.
     *
     * @return list<array{id: int, name: string, sp_cost: int, hint_level: string|null, hint_adjusted_cost: int}>
     */
    private function pickerSkills(): array
    {
        $target = SetupDraft::buildTarget();
        $existingNames = array_values(array_filter(
            (array) ($target['skill_priorities'] ?? []),
            static fn (mixed $name): bool => is_string($name) && $name !== '',
        ));
        $hintLevels = (array) ($target['hint_levels'] ?? []);

        return array_values(Skill::query()
            ->availableOnGlobal()
            ->whereNotIn('name', $existingNames)
            ->orderBy('name')
            ->get(['id', 'name', 'sp_cost'])
            ->map(static function (Skill $skill) use ($hintLevels): array {
                $base = (int) $skill->sp_cost;
                $hintLevel = $hintLevels[$skill->name] ?? null;
                $adjusted = $hintLevel !== null ? HintDiscount::price($base, $hintLevel) : $base;

                return [
                    'id' => (int) $skill->id,
                    'name' => (string) $skill->name,
                    'sp_cost' => $base,
                    'hint_level' => $hintLevel,
                    'hint_adjusted_cost' => $adjusted,
                ];
            })
            ->values()
            ->all());
    }

    /**
     * Writes the target to the draft and returns to this step, so the form reads back stored data
     * rather than what the client still holds. The run-scoped write (`runs.build-target.update`)
     * is untouched and keeps writing `training_runs.build_target` through the same rule set.
     */
    public function store(StoreDraftBuildTargetRequest $request): RedirectResponse
    {
        $payload = $request->payload();

        // The target whole, the ceilings beside it whole. A ceiling is a run column, not a payload key
        // (`BuildTargetPayload::assertKeys()` refuses a seventh), so it goes under its own draft key and
        // Preflight writes it onto the run it creates (`ADR-0025`).
        SetupDraft::write([
            'build_target' => $payload,
            'caps' => $request->postedCaps(),
        ]);

        SetupDraft::clearReviewRequired();

        // D05: a null payload is an intentionally unset target, not a saved one. Acknowledging it as
        // "saved" told the Trainer something was stored when the draft holds nothing.
        $status = $payload === null ? 'Build target left unset.' : 'Build target saved.';

        return redirect()->route('career.legacy')->with('status', $status);
    }

    /**
     * The screen the back door returns to: the stored trainee's profile, or the roster before a pick.
     *
     * The profile route binds `{umamusume}` by slug, so the draft's stored id is resolved to its
     * slug here; a draft naming a trainee the catalog no longer holds has no slug to build from and
     * the roster is the honest fallback.
     */
    private function backUrl(): string
    {
        $umamusumeId = SetupDraft::read()['umamusume_id'];

        if (! is_int($umamusumeId)) {
            return route('career.trainee');
        }

        // The route binds `{umamusume}` by slug (`Umamusume::getRouteKeyName()`), so the id the draft
        // stores is not a URL key. A row the catalog no longer holds falls back to the roster rather
        // than to a slug-less URL that would 404 on the way back.
        $slug = Umamusume::whereKey($umamusumeId)->value('slug');

        return is_string($slug)
            ? route('career.trainee.profile', ['umamusume' => $slug])
            : route('career.trainee');
    }

    /**
     * The Default-scenario preference's stat map (SCREEN-024), or null when none is stored.
     *
     * Only integers survive: a hand-edited blob cannot reach the page as a half-number the form
     * would then render as zero, which is the invented value this screen refuses.
     *
     * @return array<string, int>|null
     */
    private function statDefaults(): ?array
    {
        $stored = Preference::settings()['stat_target_defaults'] ?? null;

        if (! is_array($stored)) {
            return null;
        }

        $defaults = array_filter(
            array_map(static fn (mixed $value): ?int => is_int($value) ? $value : null, $stored),
            static fn (?int $value): bool => $value !== null,
        );

        return $defaults === [] ? null : $defaults;
    }

    /**
     * One option per stored case, labelled through the `uma.build_purpose` map. The value is the
     * enum's backing value, which is what the payload stores and what a form field submits.
     *
     * @return list<array{value: string, label: string}>
     */
    private function purposeOptions(): array
    {
        return array_map(
            static fn (BuildPurpose $case): array => ['value' => $case->value, 'label' => $case->label()],
            BuildPurpose::cases(),
        );
    }
}
