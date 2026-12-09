# TECH-013/014 — Revised dispositions, cross-layer review (Fullstack)

Requirement ID: TD-TECH013-014-REVISED-DISPOSITIONS-20261210
Role: Fullstack — cross-layer correspondence only. Reviewer, not implementer. Main is sole integration writer.
**Supersedes**: docs/DISPOSITION-TECH013-TECH014-FULLSTACK-2026-12-09.md — the delete recommendations for
position_labels and scenario_full_label are RETRACTED per owner ruling.
Qualification: NOT QUALIFIED. P0, S1, Hold #234, gate #294 unchanged. Nothing committed, no ref moved.

Governing principle applied: absence of a consumer is not authority to remove an approved requirement.
Three dispositions applied individually; no blanket eleven-prop cleanup.

---

## 1. statusNotice — REMOVE (confirms prior recommendation)

Sites (current tree, read directly):
- Producer: app/Http/Controllers/Career/ScenarioSelectController.php:55
- Consumer: none. grep -rn statusNotice resources/js = no matches. resources/js/pages/Career/ScenarioSelect.vue
  declares no such prop and renders no notice (:24 imports SetupLayout, :184 uses it).
- Tests: tests/Feature/CareerScenarioSelectTest.php:400-421 (prop carries the warning), :423-428 (null on
  plain render).
- Stale producer comment: ScenarioSelectController.php:52-54 ("the step renders its own notice without
  SetupLayout gaining flash plumbing").

Redundancy chain, verified at code rather than asserted:
- ScenarioSelect.vue:184 → SetupLayout.vue:173/:321 renders AppLayout around its slot.
- AppLayout.vue:653 mounts <Flash :status="flashStatus" :token="page.props" /> unconditionally;
  flashStatus = page.props.flash?.status ?? null (:86).
- HandleInertiaRequests.php:72-78 shares flash.status from session('status') — the same value the prop read.
- Flash.vue:15-17,55-61 keys the banner on page.props identity, not on text: two saves in a row that flash
  the same sentence are announced twice. So the prop did not cover a repeat case the shared flash misses.
  The redundancy is complete, including the single-notification property.

Cross-layer consequence to accept explicitly: the notice moves from an inline element beside the card (no
timer) to the shell banner, which auto-dismisses after FLASH_DISMISS_MS = 5000 (Flash.vue:24). Position and
lifetime change; the sentence, its trigger condition and its one-render scope do not. No new plumbing is
needed — the layout already has it.

Retarget, not drop — required assertions (CareerScenarioSelectTest.php):
- :400-421 → keep the same fixture (stored ura_finale + build target, POST unity_cup), assert
  assertSessionHas('status', <N3.27 sentence>) on the redirect AND flash.status on the subsequent GET
  (->where('flash.status', <N3.27 sentence>)), replacing ->where('statusNotice', ...).
- :423-428 → ->where('flash.status', null) on a plain render (plain-render absence preserved).
- Delete/replace the false test comment at :401-403 ("The wizard layout ships no flash banner") —
  empirically false: SetupLayout.vue:173 wraps AppLayout, which mounts Flash at :653.
- Docblock :52-54 dies with the prop. Do not leave a comment describing a removed mechanism.

Preserved and unchanged by this: N3.27 warning text (ScenarioSelectController.php:116-119), affected-step
identification ("review it at step 3"), draft retention (SetupDraft::write merge, pinned at test :370-372),
plain-render absence, single-notification behaviour.
**Rendered announcement remains GATED — not claimed.**

Doc debt (not mine to fix, flagged for Docs/Coordinator): docs/SESSION_HANDOFF.md:399,670 and the sitreps
still state the wizard layout has no flash surface. That stale claim is why the prop survived; the current
tree contradicts it at SetupLayout.vue:173.

---

## 2. position_labels — RETAIN AND CONSUME (prior delete REJECTED)

Authority: docs/plan/trainerdesk-complete-uiux-implementation-plan-2026-11-20.md:752-759 (N3.32) — readable
position summary on Snapshot Setup, "ship the same position_label to Setup", "no frontend turn formula",
risk line "null position (incomplete selection) renders absence, never a guessed turn".

Producer as shipped: SnapshotController.php:107, built at :252-267 by CareerCalendar::turnIndexFor +
CareerPositionLabel::forTurn; key "{year}:{month}:{phase}" (colons because Inertia reads dots as nested
paths), 3x12x2 = 72 entries. Pinned by SnapshotEntryTest.php:49-52 (count 72 + three key/value samples) —
retained.

Consumer gap (the only real defect): resources/js/pages/Career/Snapshot/Setup.vue has no position_labels in
its props type (:45-48: scenarios, years, phases, review) and renders no readout. Its selects accept '' for
unanswered (:308, :316, :324).

Cross-layer contract for the consumer:
1. Declare position_labels?: Record<string, string>; look up
   position_labels[`${form.career_year}:${form.career_month}:${form.career_phase}`].
2. Incomplete selection ⇒ no key ⇒ render nothing. No fallback label, no N/A sentence, no default turn.
   positionErrors (Setup.vue:185-189, :329-330) stays untouched: refusals are validation output, not
   position output.
3. Do not add a key for the absence case; the 72-entry pin must stay 72.
4. Parity is the cross-layer risk, and it is currently structural but unpinned. Both paths call the same two
   owners — positionLabel() at :190-199 and positionLabels() at :252-267 each go through
   CareerCalendar::turnIndexFor + CareerPositionLabel::forTurn — so Setup and Review cannot disagree today.
   The failure mode is a later one-sided edit (one path switched owner, or the singular gaining a suffix the
   map lacks), which no current test would catch: SnapshotReviewTest.php:167 pins only the singular,
   SnapshotEntryTest.php:49-52 pins only three map samples. N3.32's acceptance is "Setup readout equals
   Review label for the same selection", so the consumer change should pin map[key] against position_label for
   one shared payload — that is the assertion that keeps :756's "no frontend turn formula, one owner" true
   over time.
5. Docblock :102-106 and :243-248 assert "the setup screen prints the same sentence the review prints". That
   is false today and becomes true only when the reader lands. Correct the comment in the same tree as the
   consumer, never ahead of it — a comment must not describe an ongoing absence as a fact.

Test posture: SnapshotEntryTest.php:49-52 retained as-is. Consumer-level verification (Setup readout rendered
/ parity) added only when authorised; rendered announcement remains gated.

---

## 3. scenario_full_label — RETAIN AND CONSUME (prior delete REJECTED; U-03 stands)

Authority: docs/plan/implementation-plan-2026-11-17.md:60-71 (S1.4 step 3) — render
"Unity Cup: Shine On, Team Spirit!" from the scenario config block, "do not invent a config key"; plus the
Rice Shower R8 reconciliation.

Producer as shipped: SnapshotController.php:144, scenarioFullLabel() at :417-428: returns null for a
non-string or empty scenario, otherwise config('scenarios.scenarios.{key}.full_label'); null when that key is
not a non-empty string. Source values exist: config/scenarios.php:177, 439, 708, 1167. Pinned by
SnapshotTraineeIdentityTest.php:76 — retained.

Consumer gap: Review.vue props type (:31-34) has no scenario_full_label; nothing renders it.

Cross-layer contract for the consumer — placement is constrained, not free:
- The subtitle must render OUTSIDE props.fields. SnapshotReviewTest.php:192 pins has('fields', 12) and
  :249-252 pins the scenario row display as 'Known · Scenario '.<config label>. Putting the full label
  inside that row would change a pinned string and/or the row count. So: a separate element under the
  read-back, bound to the prop.
- null ⇒ render nothing. No placeholder, no substitute for the short scenario identity.
- Short scenario identity, review field order and the persisted snapshot contract are untouched. The prop is
  presentation-only: it must not enter fields, payload or the write.
- The two controller comments disagree about placement and both describe a consumer that does not exist:
  :141-143 says "printed under the read-back as a subtitle", :413 says "a subtitle on the same row rather
  than a replacement". Only the first is compatible with the pinned field order. Correct :413 to the
  under-the-read-back reading when the consumer lands; do not leave either comment claiming a render that is
  not in the tree.

Consumer-level rendered assertion when authorised; readable in the tree today: none. Not claimed.

---

## Cross-layer correspondence ledger (what this review verified, and how)

| Check | Evidence | Verdict |
|---|---|---|
| statusNotice has no reader | grep -rn statusNotice resources/js → no matches; ScenarioSelect.vue:24,184 | Confirmed absent |
| Shared flash reachable from setup step | ScenarioSelect.vue:184 → SetupLayout.vue:173,321 → AppLayout.vue:653; status :86; share HandleInertiaRequests.php:72-78 | Redundancy real in current tree |
| Repeat-status case covered by shared flash | Flash.vue:15-17,55-61 (token = page.props) | Yes — no coverage lost |
| Notice lifetime delta | Flash.vue:24 (5000 ms auto-dismiss) vs inline persistent | Presentation delta, accepted |
| position_labels producer / pins | :107, :252-267; SnapshotEntryTest.php:49-52 | Intact, 72 keys |
| position_labels consumer | Setup.vue props :45-48, no readout | Missing — Frontend owed |
| Position parity | :190-199 singular and :252-267 map share CareerCalendar + CareerPositionLabel; Review.vue:128-130; SnapshotReviewTest.php:167 | Shared today, unpinned against one-sided edit |
| scenario_full_label producer / null path | :144, :417-428; SnapshotTraineeIdentityTest.php:76 | Intact |
| scenario_full_label consumer | Review.vue:31-34, no render | Missing — Frontend owed |
| Placement must not touch fields | SnapshotReviewTest.php:192, :249-252 | Outside-fields required |
| False comments to correct alongside change | SnapshotController.php:102-106, :141-143, :413; ScenarioSelectController.php:52-54; CareerScenarioSelectTest.php:401-403 | 5 sites: 4 corrected, 1 dies with code |

Not verified here: no test run against these dispositions (no code change is landed to test), no browser
render, no rendered-announcement evidence. Both remain gated.

## Sequencing and ownership
- Backend: ScenarioSelectController.php (remove prop + comment), CareerScenarioSelectTest.php (retarget),
  SnapshotController.php comments :102-106 and :413 — corrected in the same tree as the consumer, not before.
- Frontend: Snapshot/Setup.vue (map readout, absence path), Snapshot/Review.vue (subtitle outside fields).
  One writer per path.
- Parity assertion at the boundary belongs with the consumer change; Backend retains SnapshotEntryTest.php.
- Coordination through trainerdesk room; Coordinator records the three dispositions individually. Main
  integrates. Nothing here authorises commit, merge or push.
