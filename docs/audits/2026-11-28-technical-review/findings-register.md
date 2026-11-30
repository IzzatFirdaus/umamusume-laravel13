# Canonical technical findings | TECH-20261128-001

Independent technical implementation audit. Source revision `cae5068e17fd310861e0f13cf9138358b3856b48` (working tree dirty; 10 modified, 26 untracked files, none in inspected paths).

Every entry below was substantiated by reading the source at the cited line and, where stated, by executing a read-only static gate. No application source was modified, no mutation-dependent test was run, and no rendered UI/UX inspection was repeated.

Confidence vocabulary: **High** = the defect is visible in the source text and its consequence follows mechanically; **Medium** = the mechanism is proven but the user-visible consequence depends on data or runtime state not exercised here; **Low** = the mechanism is proven and the consequence is cosmetic or copy-level.

Deduplication note: findings that share one root cause are merged and the shared cause is named once. Cross-references to the completed frontend audit `AUD-20261128-002` are recorded as *corresponds to*, not as authority. The frontend audit was treated as a target inventory only.

---

## TECH-001 | Delete-confirmation Cancel double-appends the cockpit segment and 404s

**Classification:** Independently confirmed technical defect (producer–consumer contract defect).
**Corresponds to:** AUD-20261128-002-F04 (frontend observation of the 404). This audit independently establishes the mechanism from source and adds the missing regression gap.
**Severity:** High. **Confidence:** High.

**Location**

- `app/Http/Controllers/TrainingRunController.php:931` — `'run_url' => route('runs.cockpit', $run)`.
- `routes/web.php:149` — `Route::get('/training-runs/{run}/cockpit', …)->name('runs.cockpit')`.
- `resources/js/pages/Career/ConfirmDelete.vue:65` — `:href="props.run.run_url + '/cockpit'"`.

**Mechanism.** `run_url` is already the cockpit URL, including its `/cockpit` segment. The template appends the segment a second time, producing `/training-runs/{run}/cockpit/cockpit`, which matches no route and returns 404. The prop is named `run_url` and is consumed elsewhere in the same file as a run base (line 57 passes it to `CareerLayout`), so the template's assumption is locally plausible and the defect is invisible to type checking: both operands are `string`.

**Contract defect.** One prop (`run_url`) carries two incompatible meanings across the codebase. In `Result.vue` the same prop is documented as ending in `/cockpit` and is stripped with `replace(/\/cockpit$/, '')` (line 124). In `ConfirmDelete.vue` it is treated as a prefix. The producer sends one value; consumers disagree about its shape. There is no type-level or test-level guard on that shape.

**Affected contract.** `TrainingRunController::confirmDelete` → `Career/ConfirmDelete.vue` props `run.run_url`.

**Proposed correction.** Use the supplied URL unchanged: `:href="props.run.run_url"`. Do not rename the prop in this change; the naming ambiguity is a separate, wider refactor (see TECH-016 and the maintainability section of `README.md`).

**Acceptance criteria.**

1. Pointer activation of Cancel returns HTTP 200 and renders the cockpit for the same run.
2. Keyboard activation (focus + Enter) returns the same.
3. No `DELETE` request is issued by either path.
4. A regression test asserts the rendered Cancel `href` equals `route('runs.cockpit', $run)` exactly.

**Regression gap.** `tests/Feature/RunDeleteTest.php:35` asserts the confirmation page renders and that `destroy_url` is correct. It does not assert `run_url`, and no test asserts the Cancel link target. The defect was therefore reachable with the suite green.

**Suggested responsible Expert.** Frontend Developer (one-line template fix) with Laravel Backend Developer for the regression test.

---

## TECH-002 | Guest-parent checkbox is a `<label>` inside a `<label>`, so it has no accessible name

**Classification:** Independently confirmed technical defect (accessibility contract defect).
**Corresponds to:** AUD-20261128-002-F08. This audit establishes the precise mechanism, which is narrower and more mechanical than "text sits outside the labelled control".
**Severity:** High. **Confidence:** High.

**Location**

- `resources/js/pages/Legacy/Builder.vue:621-626`:

```html
<label class="mt-3 flex min-h-11 items-center gap-2">
    <BaseCheckbox
        v-model="form.legacies[index].is_guest"
    />
    <span class="text-xs text-ink">Rented from a friend</span>
</label>
```

- `resources/js/components/Form/BaseCheckbox.vue:67-80` — `BaseCheckbox` renders its **own** `<label>` element when `label` is absent, and a second `<label>` when `label` is present.

**Mechanism.** The caller wraps `BaseCheckbox` in a `<label>`. `BaseCheckbox` with no `label` prop takes its `v-else` branch and renders `<label><input …><slot /></label>`. The slot is empty at this call site, so the inner label contains only the input. The result is `<label><label><input></label><span>Rented from a friend</span></label>`.

Nested labels are invalid HTML. Browsers do not merge the two label scopes, so the outer `<label>` does not name the input. The inner `<label>` has no text content. The checkbox therefore has **no accessible name at all** — not merely a poor one. The adjacent visible text is a sibling of the inner label, not a descendant of it, so it contributes nothing.

**Second defect at the same site.** `BaseCheckbox`'s `Props` interface declares `id: string` and `name: string` as **required** (lines 6-7). This call site supplies neither, and supplies no `label`. The component is therefore used outside its own declared contract.

**Why the build gate did not catch it.** `npm run typecheck:vue` (`vue-tsgo -p tsconfig.vue.json`) completes with exit code 0 on this revision. The missing required props are not reported, so the declared contract is not enforced for Vue SFC templates in this configuration. This is a tooling gap, not a one-line oversight, and it is the reason the defect reached a rendered audit at all.

**Affected contract.** `BaseCheckbox` required props `id`, `name`; and the labelling contract of any `<label>` wrapper around a component that renders its own `<label>`.

**Proposed correction.** Give the control its own name and drop the wrapper:

```html
<BaseCheckbox
    :id="`guest-${parent.slot}`"
    :name="`legacies.${index}.is_guest`"
    :label="`${parent.label} is rented from a friend`"
    v-model="form.legacies[index].is_guest"
/>
```

The `id` must be slot-scoped because the control is rendered once per parent; a fixed id would produce duplicates.

**Acceptance criteria.**

1. Each guest checkbox has a non-empty accessible name that identifies both the purpose (rented from a friend) and the parent slot.
2. No `<label>` element is nested inside another `<label>` anywhere in the rendered Legacy builder.
3. An axe `label`/`form-field-multiple-labels` run over the populated builder reports zero violations.
4. `BaseCheckbox`'s required props are supplied at every call site, or the interface is amended so the requirement is truthful.

**Regression gap.** No test asserts accessible names on the Legacy builder's guest controls. `tests/browser/legacy.spec.ts` and `legacy-index.spec.ts` exercise the builder without asserting control names.

**Suggested responsible Expert.** Frontend Developer, with a Tooling/Build owner for the typecheck gap.

---

## TECH-003 | Ancestry node emits `<li>` into a host that already supplies `<li>`

**Classification:** Independently confirmed technical defect (component contract defect).
**Corresponds to:** AUD-20261128-002-F09. The frontend audit recorded orphan list items but advised checking hosts individually. This audit resolves it: there is exactly one host and one mechanism.
**Severity:** Medium. **Confidence:** High.

**Location**

- `resources/js/components/legacy/AncestryNode.vue:87` — the component's root element is `<li class="card …">`.
- `resources/js/pages/Legacy/Builder.vue:526-530` — the only host wraps the component in its own `<li>`:

```html
<ul class="grid gap-4 g-2">
    <li v-for="(parent, index) in graph.parents" :key="parent.slot">
        <AncestryNode … />
```

**Mechanism.** The rendered tree is `<ul><li><li class="card">…</li></li>…</ul>`. A list item nested directly inside a list item, with no intervening list, is not a valid list structure. The inner `<li>` loses its list context, so the outer `<li>` becomes the list's item and the ancestry node is not an item of any list. The accessibility tree therefore exposes one list whose item count does not match the number of parents, and the node's own content is not announced as a list item.

The component's own docblock (line 85-86) states the `<li>` is correct *because* "every node in this graph is one item of the parent's list". That reasoning is sound for the component and wrong for this host: the host already provides the item. The defect is in the composition, not in either file alone.

**Scope check.** `AncestryNode` has exactly one host in the repository (`Legacy/Builder.vue`). `Legacy/Compare.vue` does not mount it. So this is a single site, not a shared-component bug.

**Nested spark list is correct.** `AncestryNode.vue:107` emits `<li>` inside its own `<ul>` (line 106). That is well-formed and is not part of this defect.

**Affected contract.** `AncestryNode`'s implicit contract "renders one list item, to be placed in a list" — undocumented and unenforced.

**Proposed correction.** Either (a) change `AncestryNode`'s root to `<div>` and let the host's `<li>` remain the item, or (b) remove the host's `<li>` and let the component be the item. Option (a) is the smaller diff and keeps the host's `v-for` key where it is. Whichever is chosen, the component docblock must state which side owns the item.

**Acceptance criteria.**

1. No `<li>` is a direct child of another `<li>` in the rendered builder.
2. The ancestry list's item count equals the number of parents.
3. Each parent node is announced as a list item.
4. Spark lists remain intact lists with their own item counts.

**Regression gap.** `tests/browser/ancestry-node-picker.spec.ts` and its fixture assert the picker's behaviour, not list structure. No test inspects list parentage.

**Suggested responsible Expert.** Frontend Developer.

---

## TECH-004 | Result definition lists place `<p>` and `<div>` as siblings of `dt`/`dd`

**Classification:** Independently confirmed technical defect (markup contract defect).
**Corresponds to:** AUD-20261128-002-F05, extended. The frontend audit named lines 282 and 334. This audit confirms both and adds a third instance at line 530 that the frontend register does not list.
**Severity:** Medium. **Confidence:** High.

**Location**

- `resources/js/pages/Career/Result.vue:282-289` — `<dl>` group `<div>` contains `<dt>`, `<dd>`, then `<p>`.
- `resources/js/pages/Career/Result.vue:334-358` — `<dl>` group `<div>` contains `<dt>`, `<dd>`, `<div class="track">`, `<p>`, `<p>`.
- `resources/js/pages/Career/Result.vue:530-541` — **additional instance.** `<dl>` group `<div>` contains `<dt>`, `<dd>`, then `<p v-if="period.unpriced > 0">`.

**Mechanism.** In HTML, a `<dl>` may contain `<dt>`/`<dd>` groups, optionally wrapped in `<div>`. Inside such a `<div>`, only `<dt>` and `<dd>` are valid. A `<p>` or a bare `<div>` is not. The browser's parser does not repair this into a valid definition group, so the association between a term and its explanatory text is not expressed in the accessibility tree. Assistive technology that enumerates definition lists (or that relies on `dt`→`dd` association) cannot reliably bind the note to its term.

**Why the third instance matters.** Line 530's note is conditional (`v-if="period.unpriced > 0"`), so the markup is malformed only for runs that have at least one unpriced finish. A single-fixture test would miss it. This is a data-conditional validity defect, not a static one.

**Affected contract.** HTML content model for `<dl>`; WCAG 1.3.1 structure.

**Proposed correction.** Move each note inside the `<dd>` it qualifies, or outside the `<dl>` entirely with an explicit association. Moving inside the `<dd>` is preferred: it keeps the note adjacent to the value it explains and requires no new ARIA.

**Acceptance criteria.**

1. All three `<dl>` blocks parse with only `<dt>`/`<dd>` (optionally `<div>` group wrappers) as group children.
2. An axe `definition-list` run on a completed-run result page reports zero violations, for both a run with and a run without unpriced finishes.
3. Every note remains visually adjacent to the figure it explains.
4. No numeric value changes.

**Regression gap.** No test asserts `dl` content-model validity. `RenderedCopyHygieneTest` and `UiHygieneTest` scan copy, not structure.

**Suggested responsible Expert.** Frontend Developer.

---

## TECH-005 | Training card repeats the same malformed definition-list pattern

**Classification:** Independently confirmed technical defect. **New — not in AUD-20261128-002 F01–F11.**
**Severity:** Medium. **Confidence:** High.

**Location**

- `resources/js/components/career/TrainingCard.vue:322-379` — `<dl>`; group `<div>`s at 323, 334, 369 each contain `<dt>`, `<dd>`, and (in the first two) additional `<p>`/`<div>` content as group-level siblings.
- `resources/js/components/career/TrainingCard.vue:413-…` — a second `<dl>` in the details panel with the same shape.

**Mechanism.** Identical to TECH-004. This is the same authoring pattern applied in a second component, which is why it is recorded separately rather than merged: the fix in `Result.vue` will not fix this file, and a reviewer who treats TECH-004 as a one-file defect will leave this one in place.

**Relationship to TECH-004.** Shared root cause (a repeated local convention of putting explanatory prose beside a `<dt>`/`<dd>` pair rather than inside the `<dd>`). Deduplicated at the cause level, separate at the fix level.

**Affected contract.** HTML content model for `<dl>`.

**Proposed correction.** Same as TECH-004: nest the explanatory content inside the `<dd>`.

**Acceptance criteria.** As TECH-004, applied to the training decision card in both its collapsed and expanded states.

**Regression gap.** None — no structural test exists for this component either.

**Suggested responsible Expert.** Frontend Developer.

---

## TECH-006 | Seven bare `N/A` markers, and the guard that exists to catch them is failing

**Classification:** Independently confirmed technical defect, plus a confirmed failing quality gate.
**Corresponds to:** AUD-20261128-002-F01.
**Severity:** High. **Confidence:** High (gate failure executed, not inferred).

**Location**

- `resources/js/components/career/TeamOverview.vue:147, 161, 166, 171, 176, 211` — `<div v-else class="v na">N/A</div>`, no `title`, no disclosure, no adjacent reason.
- `resources/js/components/career/TeamRoster.vue:481` — `<span class="text-ink-muted">N/A</span>`, same.
- `tests/Feature/UiHygieneTest.php:249-338` — the rule that forbids exactly this.

**Executed evidence.** `php artisan test --filter="never renders a visible N/A"` on this revision fails with seven violations, naming all seven lines above. The gate is **red at HEAD**. This is not an inference from reading the rule; it is the rule's own output.

**Mechanism.** The component docblock at `TeamOverview.vue:10-13` states the contract: "Null is 'not stated' and never a zero … The tiles print `N/A` plus a sentence for the three states a reader actually needs to tell apart". Two tiles in the same block (`Team race in`, `Current Spirit (proxy)`) honour that contract using `AbsenceValue`. Six do not. The defect is an incomplete application of the file's own stated rule, not a missing rule.

**Provenance.** The fix existed and was reverted. Commit `1eb09bae` converted all seven markers to `AbsenceValue`/`title` + `sr-only`; commit `cae5068e` (the audited HEAD) reverts it. The revert is the direct cause of the current state and of the red gate.

**Why this is the highest-value finding.** A red gate means the repository cannot currently distinguish new violations from this known set. Every subsequent change that adds a bare `N/A` is invisible until this is green again. The defect's user-facing cost is modest; its cost as a broken gate is not.

**Affected contract.** `AGENTS.md` §5/§13 copy rule, enforced by `UiHygieneTest`; `AbsenceValue` as the sanctioned explained-absence pattern.

**Proposed correction.** Re-land the `1eb09bae` change, or an equivalent. The reverted diff is the reviewed shape: `AbsenceValue` with a per-tile reason for the six tiles, and `title` + `sr-only` for the inline roster count (a `<details>` would break the sentence's line).

**Acceptance criteria.**

1. `php artisan test --filter="never renders a visible N/A"` passes.
2. All seven sites render a reason reachable by pointer, keyboard and screen reader.
3. A recorded zero still renders `0`, not `N/A`.
4. Populated values are unchanged.
5. Verified against an existing null/zero pair, not a manufactured fixture on the shared server.

**Regression gap.** The guard exists and is correct; it is simply failing and therefore not gating. The real gap is procedural: a revert was merged without the gate being re-run.

**Suggested responsible Expert.** Frontend Developer; Laravel Backend Developer for the gate run in CI.

---

## TECH-007 | Veteran label has no discriminator beyond trainee, scenario and calendar date

**Classification:** Independently confirmed technical defect (identity contract defect).
**Corresponds to:** AUD-20261128-002-F07.
**Severity:** Medium. **Confidence:** High (mechanism); Medium (frequency — depends on how often two runs share a date).

**Location**

- `app/Services/Legacy/VeteranRow.php:168-174`:

```php
public static function label(TrainingRun $run): string
{
    $date = $run->created_at?->format('Y-m-d') ?? 'unknown date';

    return "{$run->umamusume->name} · ".self::scenarioLabel($run)." · {$date}";
}
```

- Consumers: `resources/js/pages/Veterans/Index.vue` (selection label), `resources/js/pages/Veterans/Compare.vue:472, 777` (column headings).

**Mechanism.** The label's three components are trainee, scenario and the run's creation date at day resolution. Two careers started on the same day in the same scenario with the same trainee produce byte-identical labels. The `id` and `run_id` are present in the payload (`VeteranRow::from`, lines 57-61) but are not part of the label, so the identity that distinguishes the rows never reaches the text a Trainer reads or a screen reader announces.

The method's own docblock asserts the label "disambiguates careers trained in the same form" and that "the date is the only stored start marker". The first claim is false whenever the date collides; the second is a statement about stored columns, not about what a label needs.

**Affected contract.** `VeteranRow::label()` is a shared producer with at least three consumers. Changing it changes every consumer at once, which is correct here (the identity problem is the same on all three) but must be verified on all three.

**Proposed correction.** Add a discriminator only when it is needed, so the common case stays clean: append the source run's id (or an ordinal within the collision group) when two labels in the same payload collide. A stable, trainer-visible discriminator is preferable to a hidden `title`, because the collision is exactly the case where a pointer-only affordance fails.

**Acceptance criteria.**

1. Two runs sharing trainee, scenario and date produce two distinguishable labels in the library's selection controls and in the comparison headings.
2. Labels remain stable across reloads (no ordinal derived from sort order alone).
3. A non-colliding label is unchanged.
4. Keyboard selection and mobile navigation both announce the distinguishing part.

**Regression gap.** `tests/Feature/VeteranLibraryTest.php` and `VeteranLibraryScreenTest.php` reference `VeteranRow` but no test constructs two same-day runs and asserts distinct labels.

**Suggested responsible Expert.** Laravel Backend Developer (producer) with Frontend Developer (consumer verification).

---

## TECH-008 | "Romanisation" row is populated from voice-actor columns

**Classification:** Independently confirmed technical defect (semantic mislabelling).
**Corresponds to:** AUD-20261128-002-F10.
**Severity:** Low. **Confidence:** High.

**Location**

- `resources/js/pages/Catalog/Show.vue:277-283` — `<th scope="row">Romanisation</th>` whose cell renders `props.trainee.profile.va_ja` and `profile.va_en`.
- `app/Http/Controllers/CatalogController.php:662-663` — the payload keys are `va_ja` / `va_en`.

**Mechanism.** The row's heading names one fact (the trainee's romanised name) and the row's value is a different fact (the voice actor's name, in Japanese and romanised). The controller's key names (`va_*`) are correct; only the rendered heading is wrong. A reader who does not already know the voice actor's name cannot tell that the value is a credit rather than a romanisation — the two are visually indistinguishable in that row.

**Affected contract.** None at the code level. This is a copy/label defect with a data-provenance dimension: the row's heading makes a claim about the value's meaning that the value does not support.

**Proposed correction.** Rename the row to name the credit explicitly (for example "Voice actor"), and keep both the Japanese and romanised forms. Where no credit exists, keep the existing named absence.

**Acceptance criteria.**

1. The row is unambiguous without knowing either name.
2. Both the Japanese and romanised credit still render when present.
3. A missing credit still renders an explained absence, not a blank.

**Regression gap.** None. No test asserts row headings on the catalog detail page.

**Suggested responsible Expert.** Frontend Developer.

---

## TECH-009 | Race-review detail emits trainee-specific guidance for non-trainee candidates

**Classification:** Independently confirmed technical defect (conditional-rendering defect).
**Corresponds to:** AUD-20261128-002-F11.
**Severity:** Low. **Confidence:** High (mechanism); Medium (consequence — no wrong merge is demonstrated).

**Location**

- `resources/js/pages/Review/Detail.vue:171-174` — the costume note renders unconditionally inside the source panel, with no branch on `props.candidate.entity`.
- `resources/js/pages/Review/Index.vue:117` — queue help describes unmatched trainees only.

**Mechanism.** `Candidate` carries an `entity` field (`Review/Detail.vue:28`). The detail page already branches on entity elsewhere (the heading computed at line 88 is trainee-specific). The costume note at 171-174 does not branch, so a race candidate is shown instructions about bracketed costume tags — guidance that applies to trainee names, not to races. The note sits adjacent to the source identity, which is where a reviewer forms the judgment the note is meant to inform.

**Why the severity is Low.** No incorrect merge or wrong domain data is demonstrated. The cost is a reviewer applying the wrong criterion, which is a judgment cost, not a data-integrity cost.

**Affected contract.** `Candidate.entity` is available and used for the heading but not for the guidance. The page has the information needed to branch and does not use it.

**Proposed correction.** Branch the note on `entity`; for a race candidate, state nothing or state the race-relevant criterion. Make the queue help entity-neutral, or branch it the same way.

**Acceptance criteria.**

1. A pending race candidate shows no trainee costume advice.
2. A trainee candidate with costume context still shows it.
3. Source identity and verdict controls are unchanged.

**Regression gap.** No test asserts guidance copy per entity kind.

**Suggested responsible Expert.** Frontend Developer.

---

## TECH-010 | Cockpit states a reward tier as "secured" under an interpretation the same product disputes

**Classification:** Independently confirmed technical defect (certainty overstatement in a producer).
**Corresponds to:** AUD-20261128-002-F06.
**Severity:** Medium. **Confidence:** High (the string is emitted as described); the underlying game rule is explicitly **not** adjudicated here.

**Location**

- `app/Services/Career/TeamPanelBuilder.php:1010-1014`:

```php
$secured = $this->burstTierLabel($active['band'], $bands);
…
$headline = "{$count} combined ({$secured} secured; {$needed} more for {$target})";
```

**Mechanism.** The word "secured" asserts that the tier is already earned. The count it is derived from is the *combined* normal-plus-Extreme tally, and the same payload immediately prints an alternative normal-only reading (`$warningMessage`, lines 1024-1026) which yields a different tier. The scenario detail board labels its equivalent table *Estimated*. So one surface states a certainty and another states an estimate for the same fact, and the cockpit is the surface a Trainer reads first.

The arithmetic is correct. The defect is the modal verb: a figure that depends on an unresolved counting rule is presented as settled.

**Affected contract.** `TeamPanelBuilder::teamSection()` → `warning_message` → `TeamOverview`/cockpit burst panel. The payload carries both readings; only the copy asserts certainty.

**Proposed correction.** Make the tier conditional in wording under the stated counting rule, and keep both readings visible. Do not change thresholds or arithmetic.

**Acceptance criteria.**

1. No surface states a tier is secured while the counting rule is unresolved.
2. The combined and normal-only readings both remain visible.
3. Threshold arithmetic is byte-identical to the current implementation.

**Regression gap.** No test asserts the certainty of the copy; tests assert the numbers.

**Suggested responsible Expert.** Laravel Backend Developer (producer copy) with Frontend Developer (rendered wording).

---

## TECH-011 | Dashboard disclosure summary has no minimum activation height

**Classification:** Independently confirmed technical defect (house design requirement).
**Corresponds to:** AUD-20261128-002-F02.
**Severity:** Low. **Confidence:** High.

**Location**

- `resources/js/pages/Dashboard.vue:779-782` — `<summary class="cursor-pointer list-none text-xs font-semibold text-ink-strong">`, no `min-h-*`, no vertical padding.

**Mechanism.** The summary's height is its text line box (measured by the frontend audit at 16 CSS px). Every other interactive control in the shell carries `min-h-11` (44px). The house target in `DESIGN.md` is 44px. This summary is the only control in the observed set that does not meet it, so the defect is a local omission rather than a systemic style.

**Note on standards.** This is a house-requirement defect, not a WCAG 2.5.8 failure, because the spacing exception was not analysed. It is recorded at Low severity accordingly.

**Affected contract.** `DESIGN.md` target-size rule.

**Proposed correction.** Add `min-h-11` and vertical padding to the summary, preserving the native disclosure and its focus behaviour.

**Acceptance criteria.**

1. The summary's activation box is at least 44px high at 320px and 1280px, in both themes.
2. Enter still toggles it; focus remains visible.
3. Adjacent controls do not overlap the enlarged box.

**Regression gap.** No test measures control heights.

**Suggested responsible Expert.** Frontend Developer.

---

## TECH-012 | Shop-rotation hint describes the implementation layer, not the input constraint

**Classification:** Independently confirmed technical defect (user-facing copy).
**Corresponds to:** AUD-20261128-002-F03.
**Severity:** Low. **Confidence:** High.

**Location**

- `resources/js/pages/Runs/Create.vue:234` — `hint="Turns until the shop rotation as you read it. The scenario's own upper bound applies at the model layer."`

**Mechanism.** "At the model layer" is internal vocabulary. It names where validation happens, not what a Trainer may enter. The hint occupies the position that should state the constraint, so a Trainer looking for the limit finds a statement about the software instead.

**Affected contract.** Copy contract (`AGENTS.md` §5): no implementation vocabulary in shipped copy.

**Proposed correction.** Replace with the actual constraint for the selected scenario, or with a plain statement that the scenario's limit applies. Do not change the validator.

**Acceptance criteria.**

1. No "model layer" in the rendered hint.
2. If a number is displayed, it equals the validator's bound for the selected scenario.
3. Cap logic unchanged.

**Regression gap.** `UiHygieneTest` scans for repository identifiers and bare `N/A`; it does not scan for implementation vocabulary such as "model layer". The phrase passed the gate.

**Suggested responsible Expert.** Frontend Developer.

---

## TECH-013 | Ten Inertia props are produced and never consumed

**Classification:** Independently confirmed technical defect (producer–consumer contract drift). **New — not in AUD-20261128-002 F01–F11.**
**Severity:** Medium. **Confidence:** High (mechanically enumerated).

**Method.** Every `Inertia::render()` call in `app/Http/Controllers` was parsed for its top-level prop keys, and each key was tested for any reference in the corresponding page file. Keys with zero references anywhere in the page (script or template) are listed below. This is a whole-repository scan, not a sample.

**Findings**

| Page | Controller | Prop never referenced by the page |
|---|---|---|
| `Career/Cockpit` | `CockpitController.php:286` | `team_race_countdown` |
| `Career/Cockpit` | `CockpitController.php:290` | `finals_countdown` |
| `Career/LegacySelect` | `LegacySelectController.php:229` | `forwardUrl` |
| `Career/RaceDecision` | `RaceDecisionController.php:94` | `raceFatigue` |
| `Career/ScenarioSelect` | `ScenarioSelectController.php:55` | `statusNotice` |
| `Career/Snapshot/Setup` | `SnapshotController.php:107` | `position_labels` |
| `Career/Snapshot/Setup` | `SnapshotController.php:81` | `roster` |
| `Career/Snapshot/Review` | `SnapshotController.php:144` | `scenario_full_label` |
| `Career/Timeline` | `TimelineController.php:83` | `standard_schedule` |
| `Career/TraineeProfile` | `TraineeProfileController.php` | `scenarioLabel`, `scenarioPending` |
| `Career/BuildTarget` | `BuildTargetController.php` | `scenarioCaps` |

**Mechanism.** Each key is computed server-side (some at real cost — `rosterSection()` and `raceFatigueSection()` are dedicated private methods, `standard_schedule` is a reference sub-shape) and shipped in the Inertia payload, then never read. The page therefore does not render what the controller believes it renders. This is the same class of defect as TECH-001 (one value, two assumptions) in its benign form: it wastes payload and, more importantly, it makes every one of these props a false statement about the page's contract.

**`BuildTarget.scenarioCaps` is documented as already removed.** `BuildTarget.vue:71` states "R6-04 removed the sibling `scenarioCaps` declaration: it was declared and never read". The page's declaration was removed; the controller's production was not. The comment is accurate about the page and incomplete about the system.

**`ScenarioSelect.statusNotice` is redundant rather than broken.** `AppLayout.vue:653` renders `<Flash :status="flashStatus">` from the shared `flash.status` prop for every page (`HandleInertiaRequests.php:56-58`). The controller's `statusNotice` duplicates that path. The page correctly ignores it. This is dead payload, not a lost message — but it is a second, divergent channel for the same fact and will drift.

**`LegacySelect.forwardUrl` is the most consequential instance.** The controller sends `route('career.deck')` as `forwardUrl`; the page ignores it and hardcodes the destination as `form.next = 'deck'` (`LegacySelect.vue:418`), with the controller branching on the literal `'deck'` (`LegacySelectController.php:272`). The route name therefore lives in two places and the prop that was meant to be the single source is unused. A route rename would leave the prop correct and the behaviour broken.

**Affected contract.** Every listed controller→page prop. No type-level or test-level check enforces that a produced prop is consumed.

**Proposed correction.** Per prop, choose one: consume it (preferred where the controller's intent is the better design — `forwardUrl`, `statusNotice`), or stop producing it. Do not leave both. `scenarioCaps` should simply be deleted.

**Acceptance criteria.**

1. No `Inertia::render` payload key is unreferenced by its page, or the exception is documented at the production site with a reason.
2. `LegacySelect`'s forward destination is expressed once.
3. `ScenarioSelect`'s status message travels one channel.
4. A test or lint rule fails when a produced prop is unconsumed.

**Regression gap.** See TECH-014: several of these props are asserted by feature tests, which is why the drift survived. The tests prove the controller produces the key; nothing proves a page reads it.

**Suggested responsible Expert.** Laravel Backend Developer (producers) with Frontend Developer (consumers); Tooling owner for the enforcement rule.

---

## TECH-014 | Feature tests pin payload keys that no page consumes

**Classification:** Independently confirmed technical defect (false regression assurance). **New — not in AUD-20261128-002 F01–F11.**
**Severity:** Medium. **Confidence:** High.

**Location / evidence**

| Test | Assertion | Prop |
|---|---|---|
| `tests/Feature/CareerRaceDecisionTest.php:733, 752` | `$page->toArray()['props']['raceFatigue']` | `raceFatigue` |
| `tests/Feature/SnapshotEntryTest.php:49-51` | `->has('position_labels', 72)`, value checks | `position_labels` |
| `tests/Feature/SnapshotTraineeIdentityTest.php:75` | `inertiaProps('scenario_full_label')` | `scenario_full_label` |
| `tests/Feature/CareerReferenceEnrichmentTest.php:149` | `->where('standard_schedule.trainee.source', …)` | `standard_schedule` |
| `tests/Feature/SeededProvenanceNoteRefreshTest.php:294-295` | `->has('standard_schedule.trainee.milestones', 14)` | `standard_schedule` |
| `tests/Feature/TeamRaceCountdownTest.php:122-135` | `->where('finals_countdown', null)` | `finals_countdown` |

**Mechanism.** These tests assert that the server computes and ships a value. They pass whether or not any page renders it. The suite therefore reports green coverage of a contract whose consumer half does not exist. This is worse than no test: it converts "nobody checked" into "somebody checked", and it is the mechanism by which TECH-013 accumulated across eight pages without any signal.

Note the asymmetry with TECH-006: there, a gate existed and was failing; here, gates exist and pass while proving the wrong half.

**Affected contract.** The controller→page contract, as tested.

**Proposed correction.** For each key in TECH-013, either add the consumer and assert the rendered output, or remove the key and its test. A test that asserts a prop is produced should be paired with one that asserts it is used, or replaced by an end-to-end assertion on the rendered page.

**Acceptance criteria.**

1. No test asserts a prop that no page references.
2. Where a prop is retained, at least one test asserts its rendered effect.
3. The TECH-013 table is empty or fully documented.

**Regression gap.** This finding *is* the gap.

**Suggested responsible Expert.** Laravel Backend Developer (tests) with Frontend Developer (rendered assertions).

---

## TECH-015 | Roster copy asserts a backend reconciliation that does not exist

**Classification:** Independently confirmed technical defect (copy asserts non-existent behaviour). **New — not in AUD-20261128-002 F01–F11.**
**Severity:** Medium. **Confidence:** High.

**Location**

- `resources/js/components/career/TeamRoster.vue:493-498`:

```
The client's own team panel reports its member count separately from this list. That
reading is stored on the run, and this payload now carries the observed member count
alongside the recorded count. Reconciliation between the two is performed by the
backend.
```

- `resources/js/components/career/TeamRoster.vue:465-469` (docblock, same claim).

**Evidence that the claim is false.** `observed_member_count` appears in exactly three non-test places:

- `app/Http/Requests/StoreTrainingRunRequest.php:162, 348, 354-355` — input validation and a null reset when the scenario does not compose the team panel.
- `app/Models/TrainingRun.php:122` — the fillable list.
- `app/Services/Career/TeamPanelBuilder.php:684-685` — the payload read.

There is no comparison, difference, warning, or reconciliation output anywhere. The two numbers are read and printed side by side; nothing reconciles them.

**Mechanism.** The copy tells a Trainer that a discrepancy between "recorded" and "observed" has been resolved by the system. It has not been resolved, or even detected. A Trainer who sees 18 recorded and 20 observed is told, in the same paragraph, that the backend handles it — and will therefore not investigate a discrepancy that may matter.

This is a stronger defect than a wording infelicity: the sentence makes a factual claim about system behaviour, and the claim is false.

**Affected contract.** The roster's copy contract with the Trainer. Also `TeamOverview`'s parallel claim that the two counts "are never merged", which is true — but silence about reconciliation would have been the honest form.

**Proposed correction.** Either implement the reconciliation the copy describes (compute and state the difference, or state that the two figures are expected to differ and why), or remove the claim and state plainly that the two counts are recorded independently and not compared. Removing the claim is the smaller, honest change; implementing it is a product decision.

**Acceptance criteria.**

1. No shipped copy asserts behaviour the code does not perform.
2. If the claim is removed, the paragraph still explains why two counts exist.
3. If reconciliation is implemented, a test covers a run where the counts differ.

**Regression gap.** `UiHygieneTest` scans for identifiers and bare `N/A`; it cannot detect a false claim about behaviour. No test compares copy to implementation.

**Suggested responsible Expert.** Frontend Developer (copy) with Laravel Backend Developer (decision on whether to implement).

---

## TECH-016 | Setup wizard `GET` handlers write to the session

**Classification:** Independently confirmed technical defect (HTTP semantics / side effect on read).
**Severity:** Low. **Confidence:** High.

**Location**

- `app/Services/Career/SetupDraft.php:354` — `markVisited(int $step)` writes `session([self::SESSION_KEY => …])`.
- Callers, all on `show` (GET) actions: `ScenarioSelectController.php:48`, `TraineeSelectController.php:78`, `TraineeProfileController.php:82`, `BuildTargetController.php:55`, `LegacySelectController.php:59`, `DeckSelectController.php:64`, `PreflightController.php:74`.

**Mechanism.** Seven `GET` handlers mutate session state. Consequences, in order of practical impact:

1. **Read-only inspection is impossible.** Any audit, smoke test or crawler that fetches a setup step changes the draft's `visited` array. This is why the frontend audit recorded the setup wizard as unmeasured without writing; the constraint is architectural, not procedural.
2. **HTTP semantics.** A `GET` is expected to be safe. Caches, prefetchers and link previewers may issue it.
3. **It is not idempotent-by-accident.** `markVisited` early-returns when the step is already present, so repeated fetches converge — but the first fetch of a step always writes.

**Severity rationale.** The write is to session only, is bounded, and is the wizard's own draft. It is not a data-integrity risk. It is a Low-severity design defect with a real auditability cost.

**Affected contract.** GET safety for the six setup steps.

**Proposed correction.** Either record `visited` at the point of navigation (a `POST`/`PUT` the page already performs, or the step's own store action), or derive the "started" state from the draft's stored keys rather than from a separate visited list. `SetupDraft::saved()` already derives state from stored data; `visited` is the weaker parallel channel.

**Acceptance criteria.**

1. Fetching a setup step's URL issues no session write.
2. The step rail still distinguishes saved, started-unfinished and not-started.
3. A test asserts session is unchanged after a bare `GET` of each step.

**Regression gap.** No test asserts GET purity for these routes.

**Suggested responsible Expert.** Laravel Backend Developer.

---

## TECH-017 | `BaseCheckbox` required props are unenforced by the Vue typecheck

**Classification:** Independently confirmed technical defect (tooling gap). **New — not in AUD-20261128-002 F01–F11.**
**Severity:** Medium. **Confidence:** High (executed).

**Location**

- `resources/js/components/Form/BaseCheckbox.vue:4-17` — `id: string` and `name: string` declared required.
- `resources/js/pages/Legacy/Builder.vue:622-624` — neither supplied.
- `package.json` — `"typecheck:vue": "vue-tsgo -p tsconfig.vue.json"`.

**Executed evidence.** `npm run typecheck:vue` exits 0 on this revision, despite the missing required props at `Builder.vue:622`.

**Mechanism.** The declared prop contract is not enforced for this call site, so a component can be used outside its own interface without any signal from the gate that exists to prevent exactly that. TECH-002 is the consequence; this finding is the reason TECH-002 was invisible.

**Scope note.** Whether the gap is specific to `vue-tsgo`'s template checking or to this call site's shape was not determined — doing so is a tooling investigation, outside this audit's authorised scope. The confirmed fact is that the gate passes on a contract violation.

**Affected contract.** `BaseCheckbox`'s Props interface, as a guarantee.

**Proposed correction.** Determine why the missing props are not reported; either fix the checker configuration or add an explicit runtime/dev-time assertion for required props on shared form components. Until then, treat shared-component prop contracts as unenforced.

**Acceptance criteria.**

1. A deliberately removed required prop on a shared form component fails `npm run typecheck:vue`, or the reason it cannot is documented.
2. `BaseCheckbox` call sites all supply `id` and `name`, or the interface is corrected.

**Regression gap.** This finding is the gap.

**Suggested responsible Expert.** Tooling / Build owner with Frontend Developer.

---

## Summary table

| ID | Finding | Class | Severity | Confidence | New |
|---|---|---|---|---|---|
| TECH-001 | Cancel double-appends `/cockpit`, 404 | Confirmed defect | High | High | no (F04) |
| TECH-002 | Guest checkbox nested `<label>`, no accessible name | Confirmed defect | High | High | no (F08) |
| TECH-003 | `<li>` inside `<li>` in ancestry graph | Confirmed defect | Medium | High | no (F09) |
| TECH-004 | Result `<dl>` groups contain `<p>`/`<div>` | Confirmed defect | Medium | High | no (F05, +1 site) |
| TECH-005 | Training card repeats `<dl>` defect | Confirmed defect | Medium | High | **yes** |
| TECH-006 | Seven bare `N/A`; `UiHygieneTest` red at HEAD | Confirmed defect + failing gate | High | High | no (F01) |
| TECH-007 | Veteran label has no discriminator | Confirmed defect | Medium | High/Medium | no (F07) |
| TECH-008 | "Romanisation" row holds voice-actor credit | Confirmed defect | Low | High | no (F10) |
| TECH-009 | Race review shows trainee guidance | Confirmed defect | Low | High | no (F11) |
| TECH-010 | Cockpit states tier "secured" under disputed rule | Confirmed defect | Medium | High | no (F06) |
| TECH-011 | Dashboard summary below 44px target | Confirmed defect | Low | High | no (F02) |
| TECH-012 | "Model layer" hint | Confirmed defect | Low | High | no (F03) |
| TECH-013 | Ten Inertia props produced, never consumed | Confirmed defect | Medium | High | **yes** |
| TECH-014 | Tests pin unconsumed props | Confirmed defect | Medium | High | **yes** |
| TECH-015 | Roster copy asserts non-existent reconciliation | Confirmed defect | Medium | High | **yes** |
| TECH-016 | Setup GET handlers write session | Confirmed defect | Low | High | **yes** |
| TECH-017 | Required props unenforced by typecheck | Confirmed defect | Medium | High | **yes** |
