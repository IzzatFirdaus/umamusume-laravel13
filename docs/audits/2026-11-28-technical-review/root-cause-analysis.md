# Root-cause analysis | TECH-20261128-001

Findings grouped by shared cause. This file exists so a remediator fixes a mechanism rather than seventeen symptoms. Where one cause produces several findings, that is stated, and the fix is described once.

---

## RC-1 | A URL- or identity-shaped prop carries no enforced meaning

**Produces:** TECH-001 (Cancel 404), and the `run_url` half of the maintainability risk in `README.md` §5.

**Mechanism.** `run_url` is a `string`. It is produced as `route('runs.cockpit', $run)` and consumed in two incompatible ways inside the same feature area:

- `Result.vue:124` treats it as a cockpit URL and strips the suffix: `props.run.run_url.replace(/\/cockpit$/, '')`.
- `ConfirmDelete.vue:65` treats it as a run base and appends: `props.run.run_url + '/cockpit'`.

Both are locally reasonable. Nothing in the type, the prop name, the docblock or the test suite states which is correct. The producer's docblock (`TrainingRunController.php:931`) says only `'run_url' => route('runs.cockpit', $run)`; the intent is visible in the expression and nowhere else.

**Why it survived.** `RunDeleteTest.php:35` asserts the page renders and that `destroy_url` is right. The one prop that is wrong is the one the test does not check. The name `run_url` reads as "the run's URL", which makes the append look correct to a reviewer who has not read the controller.

**Fix once.** Give the prop a name that states its shape (`cockpit_url`, matching the `cockpit_url` prop already used in `Result.vue:46`), or pass both a run base and a cockpit URL explicitly. Then assert the rendered `href` in a test.

**Sweep.** Any prop ending in `_url` in an Inertia payload should be checked for the same ambiguity. `Result.vue` already carries `run_url`, `cockpit_url` and `timeline_url` side by side, which is the shape that makes `run_url`'s meaning invisible.

---

## RC-2 | Shared form components are used outside their declared contract, and the gate does not say so

**Produces:** TECH-002 (unnamed guest checkbox), TECH-017 (typecheck passes on a contract violation).

**Mechanism.** `BaseCheckbox` declares `id: string` and `name: string` as required and renders its own `<label>`. `Legacy/Builder.vue:622` supplies neither prop, supplies no `label`, and wraps the component in an outer `<label>`. Three separate contract violations at one call site:

1. Required props omitted.
2. A component that renders `<label>` is placed inside `<label>`.
3. The component is used in its "no label" mode while the caller supplies adjacent text expecting it to label the control.

`npm run typecheck:vue` exits 0 on this revision. So the declared contract is documentation, not a constraint.

**Why it survived.** The rendered consequence is invisible to a sighted reviewer: the checkbox looks correctly labelled ("Rented from a friend" sits beside it) and behaves correctly on click — because the outer `<label>`'s click area still toggles the input. Only the accessible name is missing, and only an accessibility tree inspection or axe run reveals it. The frontend audit found it by that route.

**Fix once.** Correct the call site (TECH-002's proposed correction) and establish whether the typecheck gap is configuration or checker behaviour (TECH-017). Until the second is answered, every other shared form component's contract should be treated as unverified.

**Sweep.** `BaseCheckbox` has thirteen call sites across five files. Only this one violates the contract, so the defect is local — but the *detection* gap is global.

---

## RC-3 | One authoring convention for "value plus its explanation" is applied in three incompatible ways

**Produces:** TECH-003 (nested `<li>`), TECH-004 (malformed `<dl>`), TECH-005 (same `<dl>` defect in a second component), TECH-006 (bare `N/A`).

**Mechanism.** The product needs to print a value together with an explanation of what it means or why it is absent. Three different conventions exist in the codebase, and each is correct in isolation:

| Convention | Where it is right | Where it goes wrong |
|---|---|---|
| `AbsenceValue` (`<details>` with the reason as the summary's accessible name) | `TeamOverview.vue:199, 221`; `ScenarioSelect.vue:330` | Not used at the seven sites in TECH-006 |
| `title` + `sr-only` | `TeamRoster.vue` (in the reverted fix) | Not applied at HEAD |
| Prose sibling beside the value | `Result.vue`, `TrainingCard.vue` | Placed as a sibling of `<dt>`/`<dd>`, which the `<dl>` content model forbids |

`AbsenceValue`'s own docblock states the rule the codebase intends: "This replaces `N/A` with a `title`: a `title` is reachable with a mouse and by nothing else". That reasoning is correct and is why `AbsenceValue` exists. The three prose-sibling sites are the ones that predate or bypass it.

For TECH-003 the same question appears in list form: the component owns the `<li>` and the host also supplies one, because neither side's docblock says which owns the item.

**Why it survived.** Each file is internally consistent. `TeamOverview`'s docblock *describes* the correct rule and then violates it in six of eight tiles — the docblock was written for the two that comply. A reviewer reading one file sees a coherent story.

**Fix once.** Pick one convention and state where it applies:

- A value with an explanation inside a `<dl>` → the explanation goes inside the `<dd>`.
- An absent value → `AbsenceValue`, or `title` + `sr-only` where an inline `<details>` would break a sentence.
- A list item → the component that renders the item documents whether it owns the item or the host does.

**Sweep.** The depth-aware scan used here found all `<dl>` violations in the repository: `Result.vue:282, 334, 530` and `TrainingCard.vue:322, 413`. There are no others. The nested-`<li>` scan found one host.

---

## RC-4 | A quality gate exists, is correct, and is failing

**Produces:** TECH-006 only — but it is the highest-leverage finding in this audit.

**Mechanism.** `UiHygieneTest.php:249` forbids a visible `N/A` without a reason. It accepts four shapes (a `title`, `sr-only` text, an interpolated `*_title`/`*_reason`/`*_absence` binding nearby, or a table-level sentence below). It is well-designed and its own docblock records the two rounds of false positives that shaped it.

It fails at HEAD with exactly the seven violations TECH-006 lists. The fix that would make it pass exists in the repository's history (`1eb09bae`) and was reverted by `cae5068e`, the audited revision.

**Why this matters more than the seven markers.** A red gate cannot gate. While it is red, a new bare `N/A` anywhere in the repository is indistinguishable from the seven known ones, so no one will notice it. The defect's user-facing cost is small; its cost as a broken signal is not.

**Fix once.** Re-land the reverted change. Then the gate protects the property again.

**Process gap, separately.** A revert was merged without the gate being re-run. That is a review-process observation, not a code defect, and it is recorded here rather than as a finding because no source location expresses it.

---

## RC-5 | The producer–consumer contract is asserted on one side only

**Produces:** TECH-013 (ten unconsumed props), TECH-014 (tests pinning them), and it is the reason RC-1 and TECH-015 were invisible.

**Mechanism.** The codebase has good coverage of what controllers *produce*. Six feature tests assert specific payload keys and values (TECH-014's table). There is no coverage of what pages *consume*. The two halves are tested independently, and only one half is tested at all.

The consequence is a class, not an instance: ten props are computed server-side and never rendered, and every one of them passes its tests. `BuildTarget.vue:71` even documents that `scenarioCaps` "was declared and never read" — the page's declaration was removed and the controller's production was not, and no test noticed because the test asserts the controller.

The most consequential instance is `LegacySelect.forwardUrl`: the controller sends the correct route, the page ignores it and hardcodes the destination as the string `'deck'`, and the controller then branches on that literal. The prop that exists to be the single source of truth is dead, and the route name lives in two files.

**Why it survived.** A prop that is produced and not consumed causes no error, no warning, no type failure and no test failure. It is the one contract violation that is completely silent.

**Fix once.** Add an enforcement rule: a scan of `Inertia::render` payload keys against page references, failing on an unconsumed key unless the production site carries an explicit "reserved" annotation. The scan used for this audit is roughly forty lines and found all ten mechanically.

**Sweep.** The scan covered every `Inertia::render` call in `app/Http/Controllers` — 53 render sites across 52 pages. The ten findings are complete for this revision.

---

## RC-6 | Copy makes claims about system behaviour that the code does not implement

**Produces:** TECH-015 (roster reconciliation), TECH-012 (model layer), and the certainty half of TECH-010.

**Mechanism.** Three variants of one problem:

- **False claim.** `TeamRoster.vue:493-498` states "Reconciliation between the two is performed by the backend." No reconciliation exists anywhere in `app/`. This is the strongest form: a specific assertion about behaviour, which is false.
- **Implementation vocabulary.** `Runs/Create.vue:234` states the bound "applies at the model layer". Not false, but it describes the software to a Trainer who asked what they may type.
- **Unearned certainty.** `TeamPanelBuilder.php:1014` states a tier is "secured" for a figure the same payload disputes.

**Why it survived.** `UiHygieneTest` scans for repository identifiers and bare `N/A`. It cannot detect a sentence that is grammatical, contains no identifier, and is simply untrue. No test compares copy to behaviour, and none plausibly could in general.

**Fix once.** There is no mechanical fix. The practical rule is procedural: when copy describes what the system does, the sentence should name an operation that exists. For TECH-015 specifically, the honest version is shorter than the false one.

**Note on the revert.** `TeamRoster.vue:465-469` and `493-498` both assert reconciliation. The reverted commit `1eb09bae` touched line 481 only (the `N/A` marker) and did not touch the reconciliation claim — so this defect predates and outlives the revert, and re-landing the revert will not fix it.

---

## RC-7 | Identity is derived from display fields rather than from stored identity

**Produces:** TECH-007 (Veteran label collision).

**Mechanism.** `VeteranRow::label()` composes a human label from trainee name, scenario label and creation date. All three are display values. The record's actual identity — `id` and `run_id` — is present in the same array (`VeteranRow::from`, lines 57-61) and is excluded from the label.

This is correct for the common case and fails precisely when it matters: two records that are genuinely distinct but agree on all three display fields. The label then cannot distinguish them, and the payload that could have distinguished them is one key away.

The docblock asserts the label "disambiguates careers trained in the same form". It disambiguates same-form-different-date. It does not disambiguate same-form-same-date, which is the case the frontend audit observed with two existing records.

**Fix once.** Add the discriminator conditionally, only when labels collide within a payload. Unconditional inclusion (always appending the run id) would also fix it and is simpler, at the cost of a noisier label in the common case.

**Sweep.** Any other derived label built from display fields has the same property. `VeteranRow::scenarioLabel` is a single field and cannot collide with itself; the composite `label()` is the only multi-field identity in this file.

---

## RC-8 | A read endpoint mutates state

**Produces:** TECH-016.

**Mechanism.** Seven `GET` handlers call `SetupDraft::markVisited()`, which writes to the session. The write is small, bounded and to the wizard's own draft, so the practical consequence is not data damage — it is that the setup wizard cannot be inspected without being modified. The frontend audit recorded the seven setup pages as unmeasured for exactly this reason, and this audit confirmed the mechanism from source.

**Fix once.** Derive "started" from stored draft keys (`SetupDraft::saved()` already does this for "saved") rather than maintaining a parallel `visited` list written on read.

---

## Cross-cutting observation

Five of the eight causes (RC-1, RC-2, RC-5, RC-6, RC-7) are contract failures between two parties that each behave correctly in isolation: producer and consumer, component and caller, copy and code, label and identity. The codebase's per-file documentation is unusually thorough — several findings here required reading a docblock that correctly describes a rule the same file then violates. The gap is not knowledge; it is enforcement across boundaries.
