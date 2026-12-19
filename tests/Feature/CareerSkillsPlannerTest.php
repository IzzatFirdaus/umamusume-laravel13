<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ReleaseStatus;
use App\Enums\SkillAcquisition;
use App\Models\CharacterCard;
use App\Models\Skill;
use App\Models\SkillLevel;
use App\Models\TrainingRun;
use App\Models\TurnEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * The Skills Planner's resolved props (plan §8 D13, `Career/SkillsPlanner.vue`). The four skill
 * states and their precedence, the Skill Point coverage warning, the race-fit cells and the reorder
 * write. Rendered copy, keyboard reorder and the 44px sweep are the browser spec's; the reasons a
 * figure is absent are asserted here beside the figure.
 *
 * The hint-discount ladder is NOT asserted here, and it was not removed. This comment used to claim that
 * "the hint-discount ladder was removed on the owner's ruling (A5)" and that "no ladder survives on the
 * props"; measurement on 2026-11-07 found both claims false. `SkillsPlannerController.php:54` still sends
 * `'hint_discount' => HintDiscount::ladder()`, `SkillsPlanner.vue:109` still declares the prop and `:587`
 * and `:818` still render it, and `SkillSpendCoverageTest:112` asserts the key is present with five rows.
 *
 * The accurate statement is narrower: `SkillSpendCoverageTest` owns the ladder's own assertions -- the
 * per-level percentages, the five captions and the absence of pricing on a row with no recorded hint
 * level -- so this file does not restate them. Nothing was withdrawn from the product.
 *
 * Top-level helpers carry the file's own prefix on purpose: a bare `eventRun()` in another slice's
 * untracked test file collides with the same name in `TurnEventTypePayloadsTest` and aborts the
 * whole suite at load time, so nothing here declares an unprefixed global function.
 */
final class CareerSkillsPlannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_distinguishes_confirmed_availability_from_suggestions_and_owned_skills(): void
    {
        $run = $this->plannerRun();
        $withPivot = $this->skill('Required With Pivot', 100);
        $withoutPivot = $this->skill('Required No Pivot', 100);
        $markedOnly = $this->skill('Marked Only', 100);
        $learned = $this->skill('Wanted And Learned', 100);
        $skipped = $this->skill('Skipped Aside', 100);

        $run->update(['build_target' => $this->target([
            'skill_priorities' => ['Required With Pivot', 'Required No Pivot', 'Wanted And Learned'],
        ])]);
        $run->setSkillStatus($withPivot, SkillAcquisition::Suggested);
        $run->setSkillStatus($markedOnly, SkillAcquisition::Suggested);
        $run->setSkillStatus($learned, SkillAcquisition::Acquired, 7);
        $run->setSkillStatus($skipped, SkillAcquisition::Skipped);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Career/SkillsPlanner')
                // Required is the priority list's own order, not the catalogue's.
                ->where('groups.0.key', 'required')
                ->where('groups.0.label', 'Required')
                ->where('groups.0.rows.0.name', 'Required With Pivot')
                ->where('groups.0.rows.0.recorded.status', 'Suggested')
                ->where('groups.0.rows.1.name', 'Required No Pivot')
                ->where('groups.0.rows.1.recorded', null)
                // Learned wins over Required: the outcome is decisive, and a learned skill no
                // longer costs anything.
                ->where('groups.0.rows', fn (Collection $rows): bool => ! $rows->pluck('name')->contains('Wanted And Learned'))
                ->where('groups.1.key', 'available')
                ->where('groups.1.rows', [])
                ->where('groups.4.key', 'suggested')
                ->where('groups.4.rows.0.in_pool', false)
                ->where('groups.4.rows.0.name', 'Marked Only')
                ->where('groups.2.key', 'learned')
                ->where('groups.2.rows.0.name', 'Wanted And Learned')
                ->where('groups.2.rows.0.recorded.turn', 7)
                // No column holds the skills a Legacy configuration passes down, so the state
                // exists in the vocabulary and its list is the named absence.
                ->where('groups.3.key', 'inherited')
                ->where('groups.3.rows', [])
                ->where('groups.3.absent', fn (string $absent): bool => $absent !== '')
                // A Skipped row no priority names belongs to the run screen's own list. No type
                // hints on these closures: Inertia's macro hands nested values back as arrays
                // and Collections alternating by depth, and a hint fights the messenger.
                ->where('groups', fn ($groups): bool => ! $groups
                    ->flatMap(static fn ($group) => collect($group['rows']))
                    ->pluck('name')
                    ->contains('Skipped Aside'))
                // The one write: reordering persists through the run-scoped build target write.
                ->where('target.save_url', route('runs.build-target.update', $run)));
    }

    public function test_warns_when_the_skills_still_to_learn_cost_more_than_the_run_holds(): void
    {
        $run = $this->plannerRun();
        $high = $this->skill('Priced High', 200);
        $higher = $this->skill('Priced Higher', 160);
        $learned = $this->skill('Already Learned', 100);

        $run->update(['build_target' => $this->target([
            'skill_priorities' => ['Priced High', 'Priced Higher', 'Already Learned'],
        ])]);
        $run->setSkillStatus($learned, SkillAcquisition::Acquired, 3);
        TurnEntry::factory()->for($run)->create(['turn' => 12, 'sp' => 300]);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                // The learned skill is excluded: the money is spent, the sum covers what is left.
                ->where('coverage.total', 360)
                ->where('coverage.sp', 300)
                ->where('coverage.available', 200)
                ->where('coverage.available_remaining', -160)
                ->where('coverage.warn', true)
                ->where('coverage.text', fn (string $text): bool => str_contains($text, '360')
                    && str_contains($text, '300 recorded SP')
                    && str_contains($text, '200 SP remain available')));
    }

    public function test_does_not_warn_while_the_recorded_skill_points_cover_the_base_prices(): void
    {
        $run = $this->plannerRun();
        $first = $this->skill('Priced High', 200);
        $second = $this->skill('Priced Higher', 160);

        $run->update(['build_target' => $this->target([
            'skill_priorities' => ['Priced High', 'Priced Higher'],
        ])]);
        TurnEntry::factory()->for($run)->create(['turn' => 12, 'sp' => 400]);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('coverage.total', 360)
                ->where('coverage.sp', 400)
                ->where('coverage.warn', false));
    }

    public function test_renders_the_skill_point_total_as_na_while_no_turn_has_been_logged(): void
    {
        $run = $this->plannerRun();
        $run->update(['build_target' => $this->target(['skill_priorities' => ['Priced High']])]);
        $this->skill('Priced High', 200);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('coverage.sp', null)
                ->where('coverage.sp_title', fn (?string $title): bool => $title !== null && $title !== '')
                ->where('coverage.total', 200)
                ->where('coverage.warn', false));
    }

    public function test_cannot_state_the_required_total_when_a_priority_skill_carries_no_price(): void
    {
        $run = $this->plannerRun();
        $run->update(['build_target' => $this->target(['skill_priorities' => ['Unpriced Skill', 'Priced High']])]);
        $this->skill('Unpriced Skill', null);
        $this->skill('Priced High', 200);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                // A missing price is not a zero: the sum is refused, never silently shortened.
                ->where('coverage.total', null)
                ->where('coverage.total_title', fn (?string $title): bool => (string) $title !== ''
                    && str_contains((string) $title, 'Unpriced Skill')));
    }

    public function test_states_no_cost_at_all_when_no_skill_is_prioritized(): void
    {
        // R2-10. A sum over an empty set is arithmetically zero, and the screen printed that zero as
        // though it had priced something: with no priorities at all the page read "The skills still to
        // learn cost 0 SP, and the run holds 173, leaving 173", which is the audit's misleading
        // completed-plan. Nothing was configured, so no figure is a result of a calculation.
        $run = $this->plannerRun();
        $run->update(['build_target' => $this->target(['skill_priorities' => []])]);
        TurnEntry::factory()->for($run)->create(['turn' => 12, 'sp' => 173]);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('coverage.state', 'no_priorities')
                ->where('coverage.total', null)
                ->where('coverage.remaining', null)
                ->where('coverage.warn', false)
                ->where('coverage.text', '')
                ->where('coverage.absent', fn (?string $absent): bool => (string) $absent !== ''
                    && ! str_contains((string) $absent, '0')));
    }

    public function test_states_a_real_zero_when_every_prioritized_skill_is_already_learned(): void
    {
        // The other empty case, and it means the opposite: the Trainer did prioritize, the outcome is
        // recorded, and what still has to be bought is genuinely nothing. The zero here is an answer,
        // so it prints with the sentence that says why, and the run's SP stands unbilled beside it.
        $run = $this->plannerRun();
        $first = $this->skill('Priced High', 200);
        $second = $this->skill('Priced Higher', 160);

        $run->update(['build_target' => $this->target([
            'skill_priorities' => ['Priced High', 'Priced Higher'],
        ])]);
        $run->setSkillStatus($first, SkillAcquisition::Acquired, 9);
        $run->setSkillStatus($second, SkillAcquisition::Acquired, 11);
        TurnEntry::factory()->for($run)->create(['turn' => 12, 'sp' => 173]);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('coverage.state', 'covered')
                ->where('coverage.total', 0)
                ->where('coverage.remaining', 173)
                ->where('coverage.warn', false)
                ->where('coverage.absent', null)
                ->where('coverage.total_title', fn (?string $title): bool => (string) $title !== ''
                    && str_contains((string) $title, 'learned')));
    }

    public function test_compares_only_the_dimensions_a_source_lets_it_compare(): void
    {
        $run = $this->plannerRun();
        $fitSkill = $this->skill('Constrained Skill', 100, [
            ['base_time' => 30000, 'condition' => 'distance_type==3&ground_type==1&running_style==2&phase>=2&weather==3', 'precondition' => null, 'effects' => []],
        ]);

        $run->update(['build_target' => $this->target()]);
        $run->setSkillStatus($fitSkill, SkillAcquisition::Suggested);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                // R7-87: the row prints the client's words, not the source's predicate. Distance 3 is
                // Medium and ground 1 is Turf, both from the published maps the fit cells below cite;
                // `running_style`, `phase` and `weather` have no published client phrasing, so they are
                // named as an absence rather than decoded or echoed raw.
                ->where('groups.4.rows.0.conditions', "Distance Medium, Turf, and one further condition this tool cannot state in the client's words")
                // Distance and surface: both number maps are published, so every evaluated cell,
                // match or mismatch, cites the published map.
                ->where('groups.4.rows.0.fit.0', fn ($cell): bool => $cell['state'] === 'matches'
                    && str_contains((string) $cell['title'], 'Decoded by the published'))
                ->where('groups.4.rows.0.fit.1', fn ($cell): bool => $cell['state'] === 'matches'
                    && str_contains((string) $cell['title'], 'Decoded by the published'))
                // Style: the condition records a number, but no sourced map turns it into the
                // client's labels, so no comparison is claimed.
                ->where('groups.4.rows.0.fit.2', fn ($cell): bool => $cell['state'] === 'unrecorded'
                    && str_contains((string) $cell['title'], 'no source maps the numbers'))
                ->where('groups.4.rows.0.fit', fn (Collection $fit): bool => $fit->pluck('key')->all() === [
                    'distance', 'surface', 'style', 'course', 'weather', 'ground', 'phase',
                ])
                ->where('groups.4.rows.0.fit.5', fn ($cell): bool => $cell['state'] === 'unrecorded'
                    && str_contains((string) $cell['title'], 'build target')));
    }

    public function test_says_does_not_match_when_the_constraint_and_the_target_disagree(): void
    {
        $run = $this->plannerRun();
        $sprintSkill = $this->skill('Sprint Only Skill', 100, [
            ['base_time' => 30000, 'condition' => 'distance_type==1', 'precondition' => null, 'effects' => []],
        ]);

        $run->update(['build_target' => $this->target()]);
        $run->setSkillStatus($sprintSkill, SkillAcquisition::Suggested);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('groups.4.rows.0.fit.0', fn ($cell): bool => $cell['state'] === 'mismatch'
                    && str_contains((string) $cell['title'], 'Decoded by the published')));
    }

    public function test_keeps_a_priority_the_catalogue_has_no_row_for_and_states_it(): void
    {
        $run = $this->plannerRun();
        $run->update(['build_target' => $this->target(['skill_priorities' => ['Vanished Skill Name']])]);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('groups.0.rows.0.name', 'Vanished Skill Name')
                ->where('groups.0.rows.0.id', null)
                ->where('groups.0.rows.0.sp_cost', null)
                ->where('groups.0.rows.0.conditions', null)
                ->where('groups.0.rows.0.fit', fn (Collection $fit): bool => $fit->count() === 7
                    && $fit->pluck('state')->unique()->all() === ['unrecorded']));
    }

    public function test_renders_the_no_target_state_for_a_run_with_none(): void
    {
        $run = $this->plannerRun();

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('target', null)
                ->where('groups.0.rows', [])
                ->where('groups.0.absent', fn (string $absent): bool => str_contains($absent, 'build target')));
    }

    public function test_saves_a_reordered_priority_list_through_the_run_scoped_build_target_write(): void
    {
        $run = $this->plannerRun();
        $run->update(['build_target' => $this->target(['skill_priorities' => ['First Skill', 'Second Skill']])]);

        $this->from(route('runs.skills.planner', $run))
            ->put(route('runs.build-target.update', $run), $this->target([
                'skill_priorities' => ['Second Skill', 'First Skill'],
            ]))
            ->assertRedirect(route('runs.skills.planner', $run));

        expect($run->fresh()->buildTarget()?->skillPriorities)->toBe(['Second Skill', 'First Skill']);
    }

    public function test_or_merged_distance_atoms_match_both_medium_and_long_targets(): void
    {
        // A skill whose condition groups contain distance_type==3 @ distance_type==4 (Medium or Long)
        // must render "Matches" for either target, not drop one disjunct. Regression for the
        // last-wins bug where `$atoms[$key] = $value` kept only the final group's value.
        $skill = $this->skill('Dual Distance Skill', 500, [
            [
                'precondition' => '',
                'base_time' => 50000,
                'condition' => 'distance_type==3',
                'effects' => [['type' => 27, 'value' => 100]],
            ],
            [
                'precondition' => '',
                'base_time' => 50000,
                'condition' => 'distance_type==4',
                'effects' => [['type' => 27, 'value' => 100]],
            ],
        ]);

        $run = $this->plannerRun();
        $run->skills()->attach($skill);
        $run->update(['build_target' => $this->target(['distance' => 'Medium'])]);

        $response = $this->get(route('runs.skills.planner', $run));
        $response->assertOk();

        // Verify the skill remains in Suggested and its distance fit cell matches Medium (3)
        $response->assertInertia(fn (Assert $page) => $page
            ->where('groups.4.rows.0.name', 'Dual Distance Skill')
            ->where('groups.4.rows.0.fit', fn (Collection $fit): bool => count($fit) === 7 && $fit[0]['state'] === 'matches'));

        // Same skill against Long target — still matches via the second disjunct (4)
        $run->update(['build_target' => $this->target(['distance' => 'Long'])]);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('groups.4.rows.0.fit', fn (Collection $fit): bool => count($fit) === 7 && $fit[0]['state'] === 'matches'));
    }

    public function test_offers_the_three_acquisition_statuses_the_editor_renders(): void
    {
        // F2 (plan §9.6 ruling 5): the acquisition editor's status picker mirrors the record
        // screen's vocabulary rather than inventing one, so the planner ships the same three cases
        // and points its submit at the run-scoped sync route.
        $run = $this->plannerRun();

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('acquisition_options', fn (Collection $options): bool => $options
                    ->pluck('value')
                    ->sort()
                    ->values()
                    ->all() === ['Acquired', 'Skipped', 'Suggested'])
                ->where('skills_sync_url', route('runs.skills.sync', $run)));
    }

    public function test_offers_each_catalogue_backed_skill_once_with_its_recorded_status_and_turn(): void
    {
        $run = $this->plannerRun();
        $first = $this->skill('Row Skill First', 100);
        $second = $this->skill('Row Skill Second', 100);
        $third = $this->skill('Row Skill Third', 100);

        $run->setSkillStatus($first, SkillAcquisition::Acquired, 9);
        $run->setSkillStatus($second, SkillAcquisition::Suggested);
        $run->setSkillStatus($third, SkillAcquisition::Suggested);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                // Every catalogue-backed row is offered exactly once, so the editor posts each
                // skill under its own id rather than duplicating one. A row with no catalogue id
                // (a priority the catalogue cannot name) is not offered, so it is filtered here.
                ->where('groups', fn (Collection $groups): bool => $groups
                    ->flatMap(static fn (array $group): Collection => collect($group['rows']))
                    ->filter(static fn (array $row): bool => $row['id'] !== null)
                    ->pluck('id')
                    ->unique()
                    ->count() === 3)
                // The recorded status and turn ride on the learned row the status editor reads them
                // from; the two unconfirmed Suggested rows stay separate from Available.
                ->where('groups.2.rows', fn (Collection $rows): bool => $rows->contains(
                    static fn (array $row): bool => $row['id'] === $first->id
                        && $row['recorded']['status'] === 'Acquired'
                        && $row['recorded']['turn'] === 9
                ))
                ->where('groups.4.rows', fn (Collection $rows): bool => $rows->count() === 2));
    }

    public function test_saves_several_skill_statuses_in_one_submit_through_the_planner_write(): void
    {
        $run = $this->plannerRun();
        $first = $this->skill('Row Skill First', 100);
        $second = $this->skill('Row Skill Second', 100);
        $third = $this->skill('Row Skill Third', 100);

        foreach ([$first, $second, $third] as $skill) {
            $run->setSkillStatus($skill, SkillAcquisition::Suggested);
        }

        $this->post(route('runs.skills.sync', $run), [
            'skills' => [
                0 => ['skill_id' => $first->id, 'status' => 'Acquired', 'turn_acquired' => 4],
                1 => ['skill_id' => $second->id, 'status' => 'Skipped', 'turn_acquired' => null],
            ],
        ])->assertSessionHasNoErrors();

        $run->refresh();

        expect($run->skills()->count())->toBe(3)
            ->and($run->skills->firstWhere('id', $first->id)->pivot->status)->toBe('Acquired')
            ->and($run->skills->firstWhere('id', $first->id)->pivot->turn_acquired)->toBe(4)
            ->and($run->skills->firstWhere('id', $second->id)->pivot->status)->toBe('Skipped')
            // Untouched by the submit: the third skill keeps the state the pre-populate gave it.
            ->and($run->skills->firstWhere('id', $third->id)->pivot->status)->toBe('Suggested');
    }

    public function test_accepts_a_submit_where_the_spare_row_was_left_empty(): void
    {
        // The form always ships one row nobody has filled in. If the validator treated that as a
        // missing skill_id, every honest save would fail on the row the Trainer did not use.
        $run = $this->plannerRun();
        $first = $this->skill('Row Skill First', 100);
        $second = $this->skill('Row Skill Second', 100);
        $third = $this->skill('Row Skill Third', 100);

        foreach ([$first, $second, $third] as $skill) {
            $run->setSkillStatus($skill, SkillAcquisition::Suggested);
        }

        $this->post(route('runs.skills.sync', $run), [
            'skills' => [
                0 => ['skill_id' => $first->id, 'status' => 'Acquired', 'turn_acquired' => 2],
                1 => ['skill_id' => '', 'status' => 'Suggested', 'turn_acquired' => ''],
            ],
        ])->assertSessionHasNoErrors();

        expect($run->refresh()->skills()->count())->toBe(3)
            ->and($run->skills->firstWhere('id', $first->id)->pivot->turn_acquired)->toBe(2);
    }

    public function test_returns_the_trainer_to_the_planner_from_a_skill_write(): void
    {
        // The planner is this endpoint's only caller — `AcquisitionStatusEditor` is imported and
        // rendered nowhere else since the record screen retired — and the Trainer is mid-inventory
        // when they post. A write that landed on the Cockpit ended the session on a different
        // surface than the one being worked, which is one round trip per skill added.
        $run = $this->plannerRun();
        $skill = $this->skill('Return Target Skill', 100);

        $this->post(route('runs.skills.sync', $run), [
            'skills' => [['skill_id' => $skill->id, 'status' => 'Suggested', 'turn_acquired' => null]],
        ])->assertRedirect(route('runs.skills.planner', $run));
    }

    public function test_accepts_a_turn_acquired_that_arrived_as_a_form_string(): void
    {
        // An HTML form posts every field as a string, and `setSkillStatus()` takes `?int` under
        // `strict_types`. The validator's `integer` rule checks but never casts, so the boundary
        // cast belongs to the controller; this posts the string the browser sends and expects the
        // write to land rather than a 500 (found by the Rice Shower browser regression suite,
        // 2026-10-11).
        $run = $this->plannerRun();
        $first = $this->skill('Row Skill First', 100);

        $this->post(route('runs.skills.sync', $run), [
            'skills' => [
                0 => ['skill_id' => (string) $first->id, 'status' => 'Acquired', 'turn_acquired' => '67'],
            ],
        ])->assertSessionHasNoErrors();

        $run->refresh();

        expect($run->skills->firstWhere('id', $first->id)->pivot->status)->toBe('Acquired')
            ->and($run->skills->firstWhere('id', $first->id)->pivot->turn_acquired)->toBe(67);
    }

    public function test_adds_a_skill_through_the_spare_row_without_disturbing_the_rows_above(): void
    {
        $run = $this->plannerRun();
        $first = $this->skill('Row Skill First', 100);
        $second = $this->skill('Row Skill Second', 100);
        $third = $this->skill('Row Skill Third', 100);

        foreach ([$first, $second, $third] as $skill) {
            $run->setSkillStatus($skill, SkillAcquisition::Suggested);
        }

        // A brand new Global skill, not yet on the run, to be added through the spare row.
        $extra = $this->skill('Added Through Spare', 100);

        $this->post(route('runs.skills.sync', $run), [
            'skills' => [
                0 => ['skill_id' => $first->id, 'status' => 'Suggested', 'turn_acquired' => null],
                1 => ['skill_id' => $second->id, 'status' => 'Suggested', 'turn_acquired' => null],
                2 => ['skill_id' => $third->id, 'status' => 'Acquired', 'turn_acquired' => 11],
                3 => ['skill_id' => $extra->id, 'status' => 'Suggested', 'turn_acquired' => null],
            ],
        ])->assertSessionHasNoErrors();

        $run->refresh();

        expect($run->skills()->count())->toBe(4)
            ->and($run->skills->pluck('id')->all())->toBe($run->skills->pluck('id')->unique()->all())
            ->and($run->skills->firstWhere('id', $extra->id)->pivot->status)->toBe('Suggested')
            ->and($run->skills->firstWhere('id', $third->id)->pivot->turn_acquired)->toBe(11);
    }

    public function test_names_the_refused_row_in_the_error_envelope_and_half_writes_nothing(): void
    {
        // Row 0 is edited to a different skill and status, row 1 carries the refusal (`min:1`
        // refuses a turn of 0), so the rejection is genuine and row 0's edits are the input at
        // risk. The Referer is sent because a real browser sends one from the planner page and
        // `back()` has no other way to find it; one round trip with `followingRedirects()`, because
        // that is the only way the error bag reaches the page the redirect lands on.
        $run = $this->plannerRun();
        $first = $this->skill('Row Skill First', 100);
        $second = $this->skill('Row Skill Second', 100);
        $third = $this->skill('Row Skill Third', 100);

        foreach ([$first, $second, $third] as $skill) {
            $run->setSkillStatus($skill, SkillAcquisition::Suggested);
        }

        $response = $this->followingRedirects()
            ->post(
                route('runs.skills.sync', $run),
                [
                    'skills' => [
                        0 => ['skill_id' => $third->id, 'status' => 'Acquired', 'turn_acquired' => 17],
                        1 => ['skill_id' => $first->id, 'status' => 'Suggested', 'turn_acquired' => 0],
                        2 => ['skill_id' => $second->id, 'status' => 'Suggested', 'turn_acquired' => null],
                    ],
                ],
                ['HTTP_REFERER' => route('runs.skills.planner', $run)],
            );

        $response->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Career/SkillsPlanner')
                // The envelope is keyed by the field name verbatim, which is the key the editor
                // reads back; nothing re-indexes because no row was empty.
                ->where('errors', fn (Collection $errors): bool => str_contains($errors['skills.1.turn_acquired'] ?? '', 'at least 1')));

        // The refusal must not have half-written either: the row the edit was aimed at still holds
        // what the pre-populate gave it, because validation runs before the controller body.
        $run->refresh();

        expect($run->skills->firstWhere('id', $first->id)->pivot->status)->toBe('Suggested')
            ->and($run->skills->firstWhere('id', $first->id)->pivot->turn_acquired)->toBeNull();
    }

    public function test_marks_a_unique_skill_and_states_its_cost_in_the_recorded_groups(): void
    {
        // Ported from the retired `Runs/Show` `skillGroups` (F2, plan §9.6 ruling 5): the four state
        // groups moved to the planner, where a row carries the same `is_unique`, `sp_cost` and
        // recorded status/turn the run screen read from its own groups.
        $run = $this->plannerRun();
        $unique = $this->skill('Certain Victory', null, isUnique: true);
        $priced = $this->skill('Gourmand', 180);

        $run->setSkillStatus($unique, SkillAcquisition::Acquired, 12);
        $run->setSkillStatus($priced, SkillAcquisition::Suggested);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Career/SkillsPlanner')
                // Learned holds the outcome: the unique mark and the turn the run recorded.
                ->where('groups.2.rows.0.name', 'Certain Victory')
                ->where('groups.2.rows.0.is_unique', true)
                ->where('groups.2.rows.0.recorded.status', 'Acquired')
                ->where('groups.2.rows.0.recorded.turn', 12)
                // Suggested keeps the unconfirmed target and its catalog price visible.
                ->where('groups.4.rows.0.name', 'Gourmand')
                ->where('groups.4.rows.0.sp_cost', 180));
    }

    public function test_offers_only_client_named_global_skills_and_states_what_it_cannot_offer(): void
    {
        // Ported from the retired `Runs/Show` `skillCatalog` (F2, plan §9.6 ruling 5). The planner
        // renders no full catalogue: the status surface offers only rows the `availableOnGlobal`
        // scope resolves, and a priority that scope cannot name keeps its row with the figures
        // stated as the absence they are. The write gate is that same scope.
        $run = $this->plannerRun();
        $offered = $this->skill('Gourmand', 180);

        // A client-shaped English name on a row the server has not shipped is not client copy
        // (ADR-0011 §2), so the surface must not offer it.
        $unoffered = Skill::factory()->create([
            'name' => 'Off Global',
            'sp_cost' => 180,
            'release_status' => ReleaseStatus::GlobalAnnounced,
            'name_is_client' => true,
        ]);

        $run->update(['build_target' => $this->target([
            'skill_priorities' => ['Gourmand', 'Off Global'],
        ])]);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                // The Global row is offered, priced where the row states it.
                ->where('groups.0.rows.0.name', 'Gourmand')
                ->where('groups.0.rows.0.id', $offered->id)
                ->where('groups.0.rows.0.sp_cost', 180)
                // The row the scope cannot name is kept and states the absence, not a price.
                ->where('groups.0.rows.1.name', 'Off Global')
                ->where('groups.0.rows.1.id', null)
                ->where('groups.0.rows.1.sp_cost', null));

        // The same scope gates the write: an id the surface cannot offer is refused.
        $this->post(route('runs.skills.sync', $run), [
            'skills' => [
                0 => ['skill_id' => $offered->id, 'status' => 'Suggested', 'turn_acquired' => null],
                1 => ['skill_id' => $unoffered->id, 'status' => 'Suggested', 'turn_acquired' => null],
            ],
        ])->assertSessionHasErrors('skills.1.skill_id');
    }

    /**
     * A-0.8: the purchasable pool — priced skills the run has not acquired, sorted by cost, with the
     * sum and the shortfall against the run's SP (§2.2/§2.3).
     */
    public function test_lists_the_purchasable_pool_with_prices_and_the_shortfall(): void
    {
        $run = $this->plannerRun();
        $cheap = $this->skill('Cheap Buy', 30);
        $mid = $this->skill('Mid Buy', 100);
        $learned = $this->skill('Already Learned', 50);

        // An unpriced Global row is excluded rather than summed as zero (D-220).
        Skill::factory()->create([
            'name' => 'No Price',
            'sp_cost' => null,
            'release_status' => ReleaseStatus::GlobalReleased,
            'name_is_client' => true,
        ]);

        $run->setSkillStatus($learned, SkillAcquisition::Acquired, 1);

        // R7-85: these are the run's own pool. The panel listed the whole Global catalogue before, so
        // this case passed without ever stating which skills the run could learn -- and once the panel
        // was scoped to the pool, a fixture naming none of them read as an empty list.
        //
        // `plannerRun()` builds a run with no card at all (`character_card_id` is null), so a relation
        // update has nothing to update and silently does nothing. The card is attached here, then named.
        // `export_id` is the pool's own key and a factory row carries none, so the three skills are given
        // the ids the card names. The pool join is on `export_id`, never on the primary key.
        $cheap->update(['export_id' => 9001]);
        $mid->update(['export_id' => 9002]);
        $learned->update(['export_id' => 9003]);

        $card = CharacterCard::factory()->create([
            'skills_innate' => [9001, 9002, 9003],
        ]);
        $run->update(['character_card_id' => $card->id]);
        $run->refresh();

        TurnEntry::factory()->create([
            'training_run_id' => $run->id,
            'turn' => 1,
            'sp' => 120,
        ]);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                // Sorted ascending by base cost; the learned skill and the unpriced row are excluded.
                ->where('purchasable.rows.0.name', 'Cheap Buy')
                ->where('purchasable.rows.0.sp_cost', 30)
                ->where('purchasable.rows.1.name', 'Mid Buy')
                ->where('purchasable.rows', fn (Collection $rows): bool => $rows->pluck('name')->all() === ['Cheap Buy', 'Mid Buy'])
                ->where('purchasable.count', 2)
                ->where('purchasable.total', 130)
                ->where('purchasable.sp', 120)
                ->where('purchasable.shortfall', 10)
                ->where('coverage.sp', 120)
                ->where('coverage.available', 70)
                ->where('purchasable.available', 70)
                ->where('purchasable.available_shortfall', 60));

        $url = route('runs.skills.quote', $run);
        $this->getJson($url.'?'.http_build_query(['skill_ids' => [$cheap->id]]))
            ->assertOk()->assertExactJson([
                'skill_ids' => [$cheap->id],
                'available' => 70, 'total' => 30, 'remaining' => 40, 'refusal' => null,
            ]);
        $this->getJson($url.'?'.http_build_query(['skill_ids' => [$mid->id]]))
            ->assertOk()->assertJsonPath('remaining', -30)->assertJsonPath('total', 100)
            ->assertJsonPath('refusal', fn ($value): bool => is_string($value) && $value !== '');
        $this->getJson($url.'?'.http_build_query(['skill_ids' => [$cheap->id, $cheap->id]]))
            ->assertUnprocessable();
        $this->assertSame([$learned->id], $run->skills()->pluck('skills.id')->all());
    }

    public function test_purchasable_cost_quotes_the_recorded_hint_price(): void
    {
        // A recorded hint is not a priority-only fact. The fill panel already prices a Suggested
        // row through HintDiscount::price(); the purchasable panel quoted the base on the same row,
        // so the Cost column and the recommendation disagreed about what the run would pay.
        $run = $this->plannerRun();
        $hinted = $this->skill('Hinted Buy', 130);
        $hinted->update(['export_id' => 9101]);

        $card = CharacterCard::factory()->create(['skills_innate' => [9101]]);
        $run->update(['character_card_id' => $card->id]);
        $run->refresh();
        $run->setSkillHintLevel($hinted, 5);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('purchasable.rows.0.name', 'Hinted Buy')
                ->where('purchasable.rows.0.sp_cost', 130)
                ->where('purchasable.rows.0.hint_adjusted_cost', 78));
    }

    public function test_records_the_level_an_acquired_skill_reached(): void
    {
        $run = $this->plannerRun();
        $skill = $this->skill('Blue Rose Closer', 100, null, true);

        $this->post(route('runs.skills.sync', $run), [
            'skills' => [[
                'skill_id' => $skill->id,
                'status' => SkillAcquisition::Acquired->value,
                'turn_acquired' => 1,
                'current_level' => 3,
            ]],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('skill_levels', [
            'training_run_id' => $run->id,
            'skill_id' => $skill->id,
            'current_level' => 3,
        ]);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('groups', function (Collection $groups): bool {
                    $learned = $groups->firstWhere('key', 'learned');
                    $row = collect(data_get($learned, 'rows', []))->firstWhere('name', 'Blue Rose Closer');

                    return ($row['recorded']['current_level'] ?? null) === 3;
                }));

        // 6 is the top of the unique-skill ladder; 7 is refused.
        $this->post(route('runs.skills.sync', $run), [
            'skills' => [[
                'skill_id' => $skill->id,
                'status' => SkillAcquisition::Acquired->value,
                'turn_acquired' => 1,
                'current_level' => 6,
            ]],
        ])->assertSessionHasNoErrors();

        $this->post(route('runs.skills.sync', $run), [
            'skills' => [[
                'skill_id' => $skill->id,
                'status' => SkillAcquisition::Acquired->value,
                'turn_acquired' => 1,
                'current_level' => 7,
            ]],
        ])->assertSessionHasErrors('skills.0.current_level');

        // A planned skill has no reached level.
        $this->post(route('runs.skills.sync', $run), [
            'skills' => [[
                'skill_id' => $skill->id,
                'status' => SkillAcquisition::Suggested->value,
                'current_level' => 2,
            ]],
        ])->assertSessionHasErrors('skills.0.current_level');

        // The unique key holds one row for the run/skill pair, and the accepted 6 stands.
        $levels = SkillLevel::query()->where('training_run_id', $run->id)->where('skill_id', $skill->id);

        expect($levels->count())->toBe(1)
            ->and($levels->value('current_level'))->toBe(6);
    }

    private function plannerRun(): TrainingRun
    {
        return TrainingRun::factory()->create(['scenario' => 'unity_cup']);
    }

    private function skill(string $name, ?int $sp, ?array $conditionGroups = null, bool $isUnique = false): Skill
    {
        return Skill::factory()->create([
            'name' => $name,
            'sp_cost' => $sp,
            'condition_groups' => $conditionGroups,
            'is_unique' => $isUnique,
            'release_status' => ReleaseStatus::GlobalReleased,
            'name_is_client' => true,
        ]);
    }

    /**
     * A complete build target, the shape `StoreBuildTargetRequest::payload()` writes.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function target(array $overrides = []): array
    {
        return [
            'purpose' => 'StoryClear',
            'distance' => 'Medium',
            'surface' => 'Turf',
            'style' => 'Pace Chaser',
            'targets' => ['Speed' => 900, 'Stamina' => 800, 'Power' => 700, 'Guts' => 600, 'Wit' => 500],
            'skill_priorities' => [],
            ...$overrides,
        ];
    }

    /**
     * R7-87: a skill cell printed the raw condition predicate -- `distance_type==3&is_finalcorner==1
     * &overtake_target_time>=2` -- straight into the row sub-copy. The predicates are the SOURCE's
     * vocabulary, not the client's: `distance_type 3` is Medium and `ground_type 1` is Turf, both decoded
     * in `UMAMUSUME_REFERENCE.md` §1.2 and already mapped in `config('uma.skills.fit_*')` for the
     * race-fit cells on this same screen. The decoded words are what a Trainer reads; the predicate is
     * what the parser ate.
     */
    public function test_decodes_a_skill_condition_rather_than_printing_its_predicate(): void
    {
        $run = $this->plannerRun();
        $skill = $this->skill('Decoded Condition', 100, [
            ['condition' => 'distance_type==3&ground_type==1', 'precondition' => null],
        ]);

        // `conditionsLine()` feeds `requiredRows()` -- the run's planned skills -- not the purchasable
        // panel, which selects only id/name/sp_cost/rarity. So the skill is named as a priority, which
        // is what puts it in the section that prints conditions.
        $skill->update(['export_id' => 9101]);

        $card = CharacterCard::factory()->create(['skills_innate' => [9101]]);
        $run->update([
            'character_card_id' => $card->id,
            'build_target' => $this->target(['skill_priorities' => ['Decoded Condition']]),
        ]);
        $run->refresh();

        $response = $this->get(route('runs.skills.planner', $run));
        $response->assertOk();

        // The Required group is one of three `groups` entries, keyed by its own `key`.
        $groups = collect($response->viewData('page')['props']['groups'] ?? [])->keyBy('key');
        $rows = collect($groups['required']['rows'] ?? [])->keyBy('name');

        $this->assertTrue($rows->has('Decoded Condition'), 'the fixture skill did not reach the Required group');

        $conditions = (string) ($rows['Decoded Condition']['conditions'] ?? '');

        // The decoded words, in the client's vocabulary.
        $this->assertStringContainsString('Medium', $conditions);
        $this->assertStringContainsString('Turf', $conditions);

        // And the raw predicate tokens are gone. `distance_type`, `ground_type`, `==`, `&` are the
        // source's syntax, and none of them belongs in a Trainer's copy.
        $this->assertStringNotContainsString('distance_type', $conditions);
        $this->assertStringNotContainsString('ground_type', $conditions);
        $this->assertStringNotContainsString('==', $conditions);
    }

    /**
     * U5: quote recovery for an unchanged selection. The source watch aborts a superseded request,
     * discards a late response after abort, validates the quote shape, and gates purchase on a
     * verified selection with no refusal. The node runner (tests/Unit/career-skills-planner-quote.test.mjs)
     * proves the same flow against the real SFC; this source guard keeps the recovery rules visible here.
     */
    public function test_quote_recovery_drops_a_superseded_response_and_gates_purchase(): void
    {
        $source = (string) file_get_contents(base_path('resources/js/pages/Career/SkillsPlanner.vue'));

        $this->assertStringContainsString('const controller = new AbortController();', $source);
        $this->assertStringContainsString('onCleanup(() => controller.abort());', $source);
        $this->assertStringContainsString('if (controller.signal.aborted) {', $source);
        $this->assertStringContainsString("cache: 'no-store'", $source);
        $this->assertStringContainsString("quoteState.value = 'failed';", $source);
        $this->assertStringContainsString('selection.value?.refusal === null', $source);
        // The failed state never renders a stale total: spend and remaining stay N/A until a fresh quote lands.
        $this->assertStringContainsString('Could not price this selection. Change the selection to try again.', $source);
    }

    /**
     * F9: the Skills planner ships its own URL so an unconfirmed write's copy can point the Trainer
     * at the saved planner state without inventing a route on the client.
     */
    public function test_run_section_ships_the_planner_url_for_unconfirmed_write_verification(): void
    {
        $run = TrainingRun::factory()->create(['scenario' => 'trackblazer']);

        $this->get(route('runs.skills.planner', $run))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('run.skills_url', route('runs.skills.planner', $run)));
    }
}
