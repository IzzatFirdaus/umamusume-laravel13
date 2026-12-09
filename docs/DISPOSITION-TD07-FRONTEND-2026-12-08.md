# Disposition — TD-07 trainee combobox (frontend)

Date: 2026-12-08. Decided by coordinator. Subject: frontend delivery of TD-07 / N3.31 follow-up.

## State at decision

- `git ls-remote origin refs/heads/master` (live, not cached ref) = `94e5b04e2f04d78370b38d8ccae179ed7b76cced`.
  The push happened; it landed ahead of any recorded disposition. Published tip is NOT the reviewable tip.
- `94e5b04e` subject: "fix(snapshot): keep the required marker on the trainee combobox (TD-07 follow-up)".
  It ships `label="Trainee *"` on the Combobox: accessible name announces "Trainee star", marker is never
  visible (Combobox has no `<label>`, `label` reaches only `:aria-label`), and no `aria-required`.
- Correct state = `94e5b04e` + the uncommitted BO-010 patch.

## Uncommitted patch cleared as one unit (five files)

| file | change |
| --- | --- |
| `resources/js/components/ui/Combobox.vue` | props `required`, `showRequiredMarker`, `name`; `:name` on input; aria-hidden marker span; `:aria-required` |
| `resources/js/pages/Career/Snapshot/Setup.vue` | `name="umamusume_id"`, `label="Trainee"`, `required`, `show-required-marker` |
| `tests/Feature/BaseSelectAccessibleNameTest.php` | Trainee assertion: `label="Trainee"`, not-`label="Trainee *"`, `name="umamusume_id"`, `show-required-marker` |
| `tests/browser/career-snapshot.spec.ts` | `selectOption` -> `getByLabel('Trainee').fill` + option click |
| `tests/browser/pages/SnapshotSetupPage.ts` | same rewrite |

Five files, not the two ("+9 / +1") the delivery message claimed. Committing from recollection would drop
`showRequiredMarker` and re-ship the defect. The two browser specs must travel with the source: at
`94e5b04e` they still drive `select[name="umamusume_id"]`, a select that no longer exists.

## Conditions on the grant

1. `:aria-required="required ? 'true' : 'false'"` — siblings bind explicit `'false'`
   (`TextInput.vue:61`, `Textarea.vue:49`, `BaseSelect`), and `tests/browser/base-select.spec.ts:56`
   plus `form-field.spec.ts:99` pin `'false'` for optional and state why. `undefined` is the odd one out.
2. One runnable check on the fix itself: nothing pins `aria-required` on the trainee combobox
   (`tests/browser/combobox.spec.ts` has no required case; the PHP guard pins name / marker / label, not
   `required`). Add `await expect(page.getByLabel('Trainee')).toHaveAttribute('aria-required', 'true');`
   to `tests/browser/career-snapshot.spec.ts`. Otherwise the binding is deletable with the suite green.

## Held, not cleared

`resources/js/pages/Preferences/Edit.vue` (`groupRefusalKeys`, owner-gated);
`tests/browser/browser-isolation-contract.spec.ts`; every other dirty path in the tree.
No further push before disposition is recorded.

## Verification actually run against this tree

- `vendor/bin/pest tests/Feature/BaseSelectAccessibleNameTest.php` -> 3 passed, 21 assertions.
- `npm run typecheck` -> exit 0.
- Playwright NOT run. The combobox-driving spec change is SOURCE-PRESENT, NOT EXECUTED.
