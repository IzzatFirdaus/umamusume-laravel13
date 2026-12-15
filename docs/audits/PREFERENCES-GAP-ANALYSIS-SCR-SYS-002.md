# Preferences Gap Analysis — SCR-SYS-002

Scope: review the theme-then-accent flow acceptance criteria against DESIGN.md §2.4 (Character accents, OD-CAS) and SCREEN_SPEC.md SCR-SYS-002 (Preferences). Report gaps in four categories — (1) missing interaction states, (2) misleading success/failure feedback, (3) persistence expectations, (4) accessibility considerations — without introducing new design requirements.

This is a source-grounded gap analysis only. No design changes are proposed, no new requirements are introduced, and no code is modified.

## Source evidence

- SCREEN_SPEC.md §1344–1432 — SCR-SYS-002 Preferences acceptance criteria; States table (§1401–1412); Validation & Error Handling (§1416–1418); Gaps (§1428–1433)
- DESIGN.md §820–879 — §2.4 Character accents (OD-CAS); §2.5 Responsive settings composition
- resources/js/pages/Preferences/Edit.vue — theme/accents cards, appliedTheme/appliedAccentLabel, baselineDraft, groupRefusalKeys, submit flow
- resources/js/pages/Preferences/preferencePayload.ts — buildPreferencePayload, committedReceipt
- resources/css/app.css — container-name: prefs (:1282), @container prefs (:1313, :1324), html[data-theme='dark'] (:476), character-accent selectors (:1161+)

## System-reminder completion criteria

| Criterion | Result | Evidence |
|---|---|---|
| C1 — Dark-theme treatment exact declaration/value | CONFIRMED | DESIGN.md §2.4: html[data-theme='dark'] gates the dark ramp; app.css :476 `html[data-theme='dark']`. "Dark no-accent action boundary" values recorded (page 4.87506:1, panel 3.799331:1, raised 3.163275:1, sunken 5.01708:1, brand-accent-soft 3.699439:1). |
| C2 — Measured ratio recorded as defect, not risk | PARTIAL / GAP | Near-threshold combinations are not tracked as defects in acceptance criteria; only ratios above 3:1 are recorded, so near-threshold combos lack a defect record. |
| C3 — Two geometry decisions confirmed against CSS source | CONFIRMED | app.css:1282 `container-name: prefs`; :1313 `@container prefs (min-width: 760px)`; :1324 `@container prefs (min-width: 1280px)` matches DESIGN.md §2.5 Standard/Compact usable widths (1100/716) and Wide active from 1280px usable. |

## 1. Missing interaction states

The SCREEN_SPEC.md States table (§1401–1412) names: Default (clean), Form dirty, Named absence, Constrained control, Form error, Export, Backup, Loading (submit). It does not name states specific to the theme-then-accent flow:

### 1.1 Accent-suppressed state (unnamed)

When the theme is `eva01` or `dreamers-dawn`, the effective accent is suppressed while the requested accent identifier is retained (DESIGN.md §2.4, SCREEN_SPEC §1376–1383). Edit.vue renders this at line 797–798 ("No accent is applied: this standalone appearance carries none") but the state is not named in the SCREEN_SPEC States table, so a Trainer has no named acceptance state for "accent present but suppressed".

### 1.2 Theme→accent restoration (unnamed)

DESIGN.md §2.4 states the stored selection "returns when the theme leaves either standalone base." Edit.vue line 835–838 warns "Your selection is kept, not cleared, and comes back when you save Azure Daybreak, Midnight Circuit or Follow the system." The restoration behaviour is described in prose/warning but has no named state in the acceptance criteria.

### 1.3 Dirty standalone warning (unnamed)

Edit.vue line 835–839 shows an inline warning ("Saving this theme turns character accents off") when a dirty draft pairs a standalone theme with any accent selection. This warning state is not named in the States table.

### 1.4 Accent-only vs full save not distinguished

`buildPreferencePayload` (preferencePayload.ts:29–31) returns an accent-only partial payload `{ settings: { character_accent: accent } }` when only the accent changed and everything else matches baseline; otherwise it sends the full payload. Both paths write through the single `preferences.update` endpoint, but SCREEN_SPEC does not distinguish an "accent-only save" from a "full save" as separate acceptance states.

### 1.5 committedReceipt failure state (unnamed)

Edit.vue lines 625–629 set saveError when committedReceipt returns false ("This save could not be confirmed. Your draft is retained. Reload the saved preferences before trying again."), but SCREEN_SPEC §1409 Form error names only field/group/whole-blob refusals. A revision-protection receipt mismatch (concurrency or receipt failure) has no named state.

## 2. Misleading success/failure feedback

### 2.1 onError does not set saveError

Edit.vue line 637: `onError: () => focusErrors(true)`. The generic Inertia `onError` path focuses the error summary but never assigns saveError, so no save-failure message appears even though the errors section is visible.

### 2.2 committedReceipt failure ambiguous

Edit.vue lines 625–629 set saveError to "This save could not be confirmed. Your draft is retained. Reload the saved preferences before trying again." when committedReceipt returns false. This conflates three distinct causes — revision mismatch (concurrency conflict), receipt mismatch, and save-not-committed — under one ambiguous message.

### 2.3 No concurrency conflict messaging

The revision baseline is carried by the `X-TrainerDesk-Preferences-Baseline` header (Edit.vue line 618) and committedReceipt validates `preferencesSavedRevision` (preferencePayload.ts:43–48). On conflict there is no user-facing conflict message; the Trainer sees the generic receipt failure from 2.2.

### 2.4 State line does not reflect save failure

Edit.vue line 669: the state line reads `form.processing ? 'Saving' : isDirty ? 'Unsaved changes' : 'All changes saved'`. After a failed save (saveError set), the line still reads based on dirty/processing state and never reflects that the save failed, so a Trainer may believe changes are saved when they are not.

### 2.5 "Turns character accents off" wording implies deletion

Edit.vue line 836: "Saving this theme turns character accents off." The very next lines (836–838) clarify "Your selection is kept, not cleared," but the headline wording "turns character accents off" reads as though the accent is deleted rather than suppressed-and-retained.

## 3. Persistence expectations

### 3.1 Failed saves do not state non-persistence

saveError messages (lines 626, 639, 644) say "Your draft is retained" but never explicitly state that nothing was persisted to the database on failure. A Trainer cannot tell whether the write rolled back or partially applied.

### 3.2 Follow-the-OS row deletion not explicit in UI

SCREEN_SPEC §1418: "Follow-the-OS deletes the row rather than storing the word `system`." The theme control offers "Follow the system" (Edit.vue line 336) but the UI never states that choosing it deletes the preferences row rather than storing a value.

### 3.3 Optimistic concurrency not user-facing

The `X-TrainerDesk-Preferences-Baseline` header (Edit.vue line 618) and committedReceipt revision check (preferencePayload.ts:43–48) are internal to the request/response flow. A Trainer submitting against a stale baseline sees no concurrency warning before or after submission.

### 3.4 Backup failure unhandled on purpose

SCREEN_SPEC §1411 explicitly states backup failure is "unhandled on purpose" with no second feedback channel and the app 500 document (SCR-SYS-004) as the error state. This is a documented deliberate gap, recorded here for completeness rather than proposed for change.

## 4. Accessibility considerations

### 4.1 Accent suppression not announced

The accent-suppressed state line (Edit.vue 796–805, `data-accent-state`) has no `aria-live` attribute. When a Trainer switches to a standalone theme, the change to "No accent is applied" is not announced to assistive technology.

### 4.2 Dirty warning not announced

The head state line (Edit.vue line 668–670) uses `role="status"` (polite live region), but the dirty/unsaved warning and the standalone-theme accent warning (line 835) are plain paragraphs without live-region semantics, so they are not announced on change.

### 4.3 Accent radios enabled under standalone theme (no aria-disabled)

Edit.vue lines 808–821 render accent radios without any `:disabled` binding when the theme is `eva01` or `dreamers-dawn`. The sub line (782–783) says "Standalone appearances retain your selection without applying it," but the radios remain operable, implying the accent can be applied when it cannot.

### 4.4 Applied line shows stale value during draft

The "Applied now" line (Edit.vue 800–802) reads `baselineDraft` (last committed state), not `form` (draft). While intentional per PREF-VIS-05 (a draft is not applied until a confirmed save), during an unsaved draft the displayed applied value is stale relative to what the Trainer has selected.

### 4.5 Reduced-motion / 320px / axe coverage not in acceptance criteria

SCREEN_SPEC §1422 references `tests/browser/preferences.spec.ts` covering rendered copy, clean/dirty savebar, real-edit save flow, card grid reading order, 44px, 320px, reduced motion, and axe. None of these responsive/accessibility executions appear in the States table or acceptance criteria (§1401–1412); they are test-scope only.

## 5. Summary

All five gaps listed in SCREEN_SPEC §1428–1433 remain valid (recommendation aggressiveness round-trip, race_risk_thresholds not rendered, Restore has no route, Export/Backup routes). This analysis adds the four category gaps above plus system-reminder criteria C1–C3 without proposing any new design requirement.

No code changed. No commits. No pushes.

--
End of report.