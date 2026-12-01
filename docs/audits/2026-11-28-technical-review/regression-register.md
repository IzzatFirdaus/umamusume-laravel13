# Regression coverage register | TECH-20261128-001

For each finding: what test would have caught it, whether such a test exists, and the smallest test that would close the gap. "Exists" means a test that would fail if the defect were introduced.

| ID | Defect | Test that would catch it | Exists? | Smallest closing test |
|---|---|---|---|---|
| TECH-001 | Cancel `href` = cockpit + `/cockpit` | Assert rendered Cancel `href` equals `route('runs.cockpit', $run)` | **No** — `RunDeleteTest.php:35` asserts `destroy_url`, not `run_url` | One Inertia assertion: `->where('run.run_url', route('runs.cockpit', $run))` plus a template assertion on the anchor |
| TECH-002 | Guest checkbox has no accessible name | axe `label` on the populated builder, or a DOM assertion on the input's computed name | **No** — `legacy.spec.ts` exercises the builder without name assertions | One browser assertion: each `is_guest` checkbox has a non-empty accessible name containing its parent slot |
| TECH-003 | `<li>` inside `<li>` | Count list items vs parents; assert no `li > li` | **No** — `ancestry-node-picker.spec.ts` tests the picker, not structure | DOM query: `document.querySelectorAll('li > li')` is empty on the builder |
| TECH-004 | `<dl>` group contains `<p>`/`<div>` | axe `definition-list` on the result page | **No** | axe run on `/training-runs/{run}/result`, plus a fixture with `unpriced > 0` for the conditional site |
| TECH-005 | Same `<dl>` defect in `TrainingCard` | axe `definition-list` on the training decision page, expanded | **No** | Same axe rule, expanded state |
| TECH-006 | Seven bare `N/A` | `UiHygieneTest` visible-`N/A` case | **Exists and fails** | Already written. Re-land the fix; the test is the gate |
| TECH-007 | Veteran label collision | Two same-day same-scenario runs produce distinct labels | **No** — `VeteranLibraryTest` references `VeteranRow` but never constructs a collision | Fixture: two runs, same trainee/scenario/date; assert the two `label` values differ |
| TECH-008 | "Romanisation" row holds `va_*` | Assert the row heading names the voice credit | **No** | One Inertia/browser assertion on the profile table's row headings |
| TECH-009 | Race candidate shows trainee guidance | Assert no costume note on a race candidate | **No** | One browser assertion with a race-entity candidate fixture |
| TECH-010 | "secured" for a disputed tier | Assert the copy does not assert certainty while the rule is unresolved | **No** — `TeamRaceCountdownTest` asserts numbers | One assertion on `warning_message` wording |
| TECH-011 | Summary below 44px | Measured box height at 320 and 1280 | **No** | One Playwright `boundingBox()` assertion |
| TECH-012 | "model layer" in hint | Copy scan for implementation vocabulary | **No** — `UiHygieneTest` scans identifiers and bare `N/A` only | Extend `UiHygieneTest`'s vocabulary list, or one rendered assertion |
| TECH-013 | Ten unconsumed props | Produced-key vs consumed-key scan | **No** | The ~40-line scan used here, as a test |
| TECH-014 | Tests pin unconsumed props | — | **The gap itself** | Resolve per TECH-013: pair each producer assertion with a rendered assertion, or delete both |
| TECH-015 | Roster copy asserts reconciliation | — | **No**, and no plausible mechanical check | Manual copy review; if reconciliation is implemented, a differing-counts test |
| TECH-016 | Setup GET writes session | Assert session unchanged after a bare GET of each step | **No** | One feature test per step (or one parameterised over the seven routes) |
| TECH-017 | Typecheck passes on contract violation | Remove a required prop, expect `typecheck:vue` to fail | **No** | A fixture component with a deliberate violation in a checker self-test |

---

## Coverage by class

| Class | Findings | Existing coverage |
|---|---|---|
| Copy / hygiene | TECH-006, TECH-012, TECH-015 | One gate exists (TECH-006) and is red; the other two are unscanned |
| Structural markup | TECH-003, TECH-004, TECH-005 | None |
| Accessibility naming | TECH-002 | None |
| Producer–consumer contract | TECH-001, TECH-013, TECH-014 | Producer half only, which is the defect |
| Identity / semantics | TECH-007, TECH-008, TECH-009, TECH-010 | Partial (numbers asserted, meaning not) |
| Design conformance | TECH-011 | None |
| HTTP semantics | TECH-016 | None |
| Tooling | TECH-017 | None |

---

## Two systemic gaps

**G1 — No structural markup assertions anywhere.** Twelve browser specs cover the builder, the result page and the training card. None asserts document structure. TECH-003, TECH-004 and TECH-005 are all invisible to every existing test and all detectable by a single axe rule each.

**G2 — Producer assertions outnumber consumer assertions.** Six feature tests assert Inertia payload keys (TECH-014). No test asserts that a page renders a produced key. This asymmetry is the mechanism by which ten dead props accumulated, and it is why the suite reports green on a contract whose second half does not exist.

Both gaps are cheap to close: G1 is an axe run on three existing fixtures; G2 is the scan in TECH-013 promoted to a test.
