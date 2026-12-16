<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ReleaseStatus;
use App\Enums\SkillAcquisition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates a batch of run-skill status writes (PRD FR-C-3). Rows are
 * upserted per skill, so one entry per skill is enough; absent skills keep
 * their previous status.
 */
class StoreRunSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The form always ships one row nobody has filled in — that is how a Trainer adds the next
     * skill without a second submit. An empty picker is not a missing skill, so the row goes before
     * validation rather than turning every honest save into a `required` failure.
     *
     * `array_values` re-indexes, so a submit whose spare row was row 0 still validates its rows as
     * a list and `syncSkills` walks what actually arrived.
     */
    protected function prepareForValidation(): void
    {
        $skills = $this->input('skills');

        if (! is_array($skills)) {
            return;
        }

        $this->merge([
            'skills' => array_values(array_filter(
                $skills,
                static fn (mixed $row): bool => is_array($row) && ($row['skill_id'] ?? '') !== '',
            )),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'skills' => ['present', 'array'],
            // Scoped to the rows a Global Trainer can meet, using the same scope every read path
            // starts from (ADR-0011 §2). Unscoped, this accepted any id in the table, so a skill the
            // form can never offer could be pinned to a run by posting its id. The predicate is
            // repeated here rather than shared with the controller on purpose: a `Rule::exists`
            // cannot call a model scope, and a constraint extracted for two callers would be one
            // more place for the two to drift apart.
            'skills.*.skill_id' => [
                'required',
                'integer',
                Rule::exists('skills', 'id')->where(
                    fn ($query) => $query
                        ->where('release_status', ReleaseStatus::GlobalReleased->value)
                        ->where('name_is_client', true),
                ),
            ],
            'skills.*.hint_only' => ['sometimes', 'boolean'],
            'skills.*.previous_hint' => ['nullable', 'integer', 'between:1,5'],
            'skills.*.add_only' => ['sometimes', 'boolean'],
            'skills.*.purchase' => ['sometimes', 'boolean'],
            'skills.*.status' => ['required', Rule::enum(SkillAcquisition::class)],
            'skills.*.turn_acquired' => ['nullable', 'integer', 'min:1'],
            // The hint level a run holds for this skill, 1–5 (Lv Max). NULL = not recorded, so the
            // planner prices at full base cost. Validated against the ladder in config('uma.skills.hint_discount').
            'skills.*.hint_level' => ['nullable', 'integer', 'between:1,5'],
            // ADR-0029 D4: the level a skill reached in the run, 1..6. Hint levels are not this
            // table's fact (they are a support-card mechanic) and are not accepted here.
            'skills.*.current_level' => ['nullable', 'integer', 'between:1,6'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ((array) $this->input('skills', []) as $index => $row) {
                if (! is_array($row) || ! array_key_exists('current_level', $row) || $row['current_level'] === null) {
                    continue;
                }

                if (($row['status'] ?? null) !== SkillAcquisition::Acquired->value) {
                    $validator->errors()->add(
                        "skills.{$index}.current_level",
                        'A skill level is recorded only for an acquired skill.',
                    );
                }
            }
        });
    }

    /**
     * @param  array{status: string, turn_acquired?: int|null, hint_level?: int|null}  $entry
     */
    public function acquisitionFor(array $entry): SkillAcquisition
    {
        return SkillAcquisition::from($entry['status']);
    }
}
