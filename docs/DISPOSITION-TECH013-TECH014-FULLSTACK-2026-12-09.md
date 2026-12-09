# Disposition — TECH-013 / TECH-014 / TECH-015 cross-layer position (Fullstack)

Owner: Fullstack agent. Date 2026-12-09. Status: recommendation only, nothing edited, nothing committed.
Scope: the three unconsumed Inertia props the Frontend disposition puts in front of the owner.
I verified each claim against primary source rather than adopting the Frontend disposition.

## Verified facts (source read this review)

1. `statusNotice` — `app/Http/Controllers/Career/ScenarioSelectController.php:55`
   value is `session('status')` cast to string. That is the *same* flashed string `AppLayout.vue:86`
   (`page.props.flash?.status`) hands `<Flash :status="flashStatus" />` at `AppLayout.vue:653`, and
   `SetupLayout.vue:173/321` wraps `AppLayout`, so `Flash` is mounted on the ScenarioSelect page.
   Consuming the prop would therefore print the identical sentence in a second live region on the
   same render. Zero consumers: `grep statusNotice resources/js` = no matches.
2. `position_labels` — `SnapshotController.php:107`, table built at `:252-267`
   (`CareerYear::cases()` x 12 months x `CareerPhase::cases()` = 72 keys). Zero consumers.
   Deleting it does **not** touch the live singular prop: `positionLabel()` (`:190-199`) derives its
   own turn via `CareerCalendar::turnIndexFor` + `CareerPositionLabel::forTurn`, and `hasPosition()`
   (`:179-182`) is separate. `positionLabels()` has exactly one caller (`:107`).
3. `scenario_full_label` — `SnapshotController.php:144`, produced by `scenarioFullLabel()` (`:417`).
   Zero consumers; `scenarioFullLabel()` has exactly one caller (`:144`), so the prop and the method
   go together. Value is asserted by `SnapshotTraineeIdentityTest.php:76`.
4. Frontend claim "no page-side label computation to replace" — confirmed. `ScenarioSelect.vue`
   imports `SetupLayout`, `AbsenceValue`, `Form`, `@inertiajs/vue3`, `vue` only; no calendar or
   label module. Nothing on the page derives a position but the server table it never reads.

## Cross-layer corrections to the Frontend disposition

- Row 6 "delete both halves" is correct on the frontend axis, but incomplete server-side: the
  docblock at `SnapshotController.php:102-106` states the setup screen "prints the same sentence the
  review prints for the same selection ... before reading it back". That claim is already false and
  becomes unrepairable after the delete, because the map was the only mechanism. The comment block
  must be deleted with the method, not left standing.
- Same pattern for `statusNotice`: the docblock at `ScenarioSelectController.php:52-54` says "the page
  prints it beside the card" and that this avoids "SetupLayout gaining flash plumbing". The plumbing
  the comment claims to avoid already exists (facts 1). So the delete is not merely a dead-prop
  cleanup; it removes a stale premise. Delete the comment block with the prop.
- `scenario_full_label`: docblock at `SnapshotController.php:141-143` claims it is "printed under the
  read-back as a subtitle". Also false. Delete block with prop and method.
- The three docblocks are the reason these props survived review. Leaving them would make the next
  reader re-derive the same false belief from the code's own prose.

## Owner-facing position per prop

| Prop | Backend cost | Compat / regression risk | Position |
| --- | --- | --- | --- |
| `statusNotice` | 1 line + 3-line docblock at controller :52-55 | `CareerScenarioSelectTest.php:400,420,423,428` (two tests) must be deleted in the same change or suite goes red | Delete. Value is already announced by `Flash`; no information lost. |
| `position_labels` | 1 line, docblock :102-106, method :252-267 | `SnapshotEntryTest.php:49-52` (count 72 + three key/value samples) deleted in same change | Delete. No consumer, singular prop unaffected. Re-add only when an owner-funded step-4 readable position is actually specified. |
| `scenario_full_label` | 1 line, docblock :141-143, method :417 | `SnapshotTraineeIdentityTest.php:76` deleted in same change | Delete. Scenario subtitle is a UI decision not taken; prop anticipated it. |

Compatibility surface: all three are Inertia page props, not an API or persisted shape, and no
non-Vue reader exists. Removing them cannot break a client outside this repo. The only real
regression risk is the stale test halves above — a delete that leaves them is a red suite, not a
contract break. Each half is a single assertion chain in an existing test file; deletion is
mechanical.

## OD-09 obligations for this boundary

- No action is assigned to Fullstack. This document supplies facts only; the choice to delete or keep
  remains the owner's.
- The three props are not defects with an owner on the cross-layer side: each is a server-side guess
  about a frontend step that was never built. Nothing in the backend is wrong today for a working
  screen; the code is only ahead of a specification that does not exist.
- If the owner keeps any prop, the honest minimum is leaving the docblock and opening a spec line for
  the step it describes. If the owner deletes any prop, the docblock, method and test half travel in
  the same change. Mixed states (prop kept, comment corrected) are also acceptable cross-layer; mixed
  states that keep the false comment are not.
- Nothing here authorises editing, committing or merging. Uncommitted working tree is untouched by
  this review.
