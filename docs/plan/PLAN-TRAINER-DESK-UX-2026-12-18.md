# PLAN-TRAINER-DESK-UX — task continuity and recovery
<!-- PLAN-CONTRACT
plan: trainer-desk-ux-2026-12-18
status: drafted
slices: UX0, UX1, UX2, UX3, UX4, UX5
superseded-by: —
amended-by: —
open: Candidate identity, isolated fixture authority, implementation, full state and theme evidence, independent verification and integration
-->

**Date:** 2026-12-18 (MYT)

[Roadmap](../roadmap/TRAINER-DESK-UX-ROADMAP-2026-12-18.md) · [Evidence and reproduction register](../audits/2026-12-18-trainer-desk-ux/TRAINER-DESK-UX-AUDIT-2026-12-18.md)

## Intent

A Trainer must be able to pick a card, inspect it, return to the same task and tell what was saved. Preserve the current Vue, Inertia and Laravel boundaries. Change the smallest control or request contract that makes the action and its outcome agree. Begin with the three live failures D01–D03. Keep separate test evidence for UI behavior, persisted data and integration.

This is a dated implementation brief. It does not change application behavior, authorize a release or reopen closed visual work. The product constraints are [SCREEN_SPEC](../../SCREEN_SPEC.md), [DESIGN](../../DESIGN.md), the [quality bar](../research-scratch/GOVERNANCE.md) and the [framework procedure](../framework-ui-ux/_audit-prompt.md). Preserve supported Global labels, the no-prediction decision, unknown values and the existing four-width review standard.

The V5 collection was applied as a review and planning task. Prompt 9 governs sequencing, with codebase and evidence checks from 5–8, 18, 21 and 26. The relevant frontend, UX, research, documentation, local terminal, Git, web, browser and validation modules support that work. Sections 12 and 15 supply status and receipt discipline. The outcome ledger and counterexamples apply 31, 34 and 35 proportionately. The redesign prompt supplies evaluation questions only. Implementation, release, optimization experiments and an independent qualification verdict are outside this assignment.

## UX0 · Reproduce before editing

**Owner** · Fullstack and QA. **Inputs** · current Git checkout, approved candidate, locally built assets and isolated fixture proof. **Risk** · testing different artifacts or exposing operational data.

- [ ] Record the exact SHA, tree, branch, altered paths, lockfiles, build manifest and served chunks. Compare against the source references in AUD-20261218-001. Identify work already present on the candidate before applying a fix. The live walkthrough was not tied to a release binary.
- [ ] Verify the approved isolated environment, per-session port and scratch database, token and server identity, expected noncanonical database match, build root and cleanup owner. Respect Hold #234, Gate #294 and the existing browser lock. Do not reuse port 8000 for an automated suite. If isolation is unverified, continue source and unit-test design and mark the runtime cases BLOCKED.
- [ ] Recount GET handlers, Inertia render targets and exceptional states. For every case record route, prior action, fixture, width, layout, theme and observed outcome. Capture failures before correction and a nearby case that already works.
- [ ] Use existing Vue components, Laravel form requests and established browser specs. No package installation or service activation is needed for this design. Confirm actual tools on the implementation host before running them.

| Fixture | Minimum contents and purpose |
|---|---|
| A · catalog | More than one page of distinct cards with known effect anchors. A two-form trainee. Filters that match several records and one that matches none. |
| B · progression | A fresh draft without defaults, a separate draft with defaults, a populated snapshot, an active career with recorded history, an active career without turns, completed and retired cases. Include a stale draft. |
| C · Legacy | One compact pair and one long pair with recorded ancestors and many sparks. Two similar Veteran labels, a frozen selection, a record without ancestry and more than one page of offers. |
| D · review | Two resolved cases and four pending across two entities. A second set spanning multiple pages, including a final one-row page. Distinct aliases and rejection-only cases. |
| E · recovery | Two settings revisions, a pending unrelated edit and a previous hidden-section value. Controlled refusal, interrupted request and committed-but-lost-reply variants. Never inject these on the running user site. |

**Exit** · The fixture owner demonstrates isolation and supplies baseline failures against the nominated build. No baseline drift is silently accepted.

## UX1 · Keep comparison and keyboard focus in the current task

**Owner** · Frontend, then a keyboard reviewer. **Depends on** UX0. **Risk** · stale records after a query change or key handling invading the rest of the application.

### D01 and D02 · Support cards

- [ ] In `resources/js/components/support/SupportCardCatalog.vue`, replace the split between selected IDs and visible rows with one ordered collection of up to three selected card records. Key by ID, deduplicate, refresh matching rows on receipt and discard the collection on a true dataset change or page exit. Preserve it on Next and Previous. Count, eligibility and rendered columns come from this collection.
- [ ] In `CardCompare.vue` keep the existing table and caps. Open the labelled comparison as an in-page region, bring its heading into view and focus it after render. Close and Escape restore the triggering button or a valid fallback. Avoid both a full-page jump to the bottom and a dialog role with no focus entry.
- [ ] Extend `tests/Browser/support-cards.spec.ts`. Assert zero and one disable Compare, two and three open exact identities and values, a fourth is refused, and Next → Compare → Previous retains those identities. Change an applied filter and verify the chosen reset policy is announced. Draft text must not silently apply on page change.
- [ ] Repeat without paging at 1280 and 320. Assert the result heading is visible within the unobstructed viewport, focus enters the result and returns after Close and Escape. Confirm the table itself remains keyboard-scrollable.

### D03 and D21 · Training shortcuts

- [ ] In `resources/js/layouts/AppLayout.vue` let the open More disclosure handle Escape and consume the key. Keep the existing summary focus return. In `resources/js/pages/Career/TrainingDetail.vue` ignore handled events, modifiers, typing and IME composition before shortcut dispatch. Scope 1–5 to the chooser or provide remap/disable. Keep existing Enter guards.
- [ ] Extend `career-training-detail.spec.ts`, `navigation-focus.spec.ts` and `help.spec.ts` under `tests/Browser`. Start from Cockpit, select an unsaved choice, open More, Tab to a link and press Escape. Verify Training, the same choice and summary focus. Repeat from More itself. A later deliberate Back still works. Digits while focused in Help, the menu, a textbox or composition must not alter selection.

**Rollback** · Revert the card and shortcut changes separately. If a selection cannot be revalidated, visibly clear it and disable comparison rather than offering a misleading count. No database change.

## UX2 · Make selection and write outcomes trustworthy

**Owner** · Frontend with the Laravel request owner. **Depends on** UX0. Can proceed in parallel with UX1. **Risk** · success feedback for uncommitted state, unintended updates or invalid retries.

| IDs | Edit boundary and minimal change | Acceptance and regression location |
|---|---|---|
| D04 | EventDecision, InheritanceEvent and useVisitState must separate failed navigation from a save whose outcome is unknown. Give validation, explicit refusal, unconfirmed and confirmed states distinct messages. Review 500.blade.php and its existing copy contract. | Drop an answer before and after event creation. Retain input, provide a history check and prove one event after reconciliation. No automatic replay. Extend career-event-decision.spec.ts, career-inheritance-event.spec.ts, ErrorPageCopyTest.php and ErrorPageViewsTest.php. |
| D05 | In StoreBuildTargetRequest::isEmptyTarget include meaningful priority intent in the existing all-or-nothing check shared by both entry points. Keep ceilings independent. BuildTargetController should distinguish an intentionally unset target from a saved one. | Test a genuinely empty draft, ceilings only, priorities only, valid targets with priorities and missing stat. A refused draft keeps the chip and a correction survives Back and reload. Add request cases and extend career-build-target.spec.ts. |
| D07 | In InheritanceEvent align Choice with StoreInheritanceEventRequest, show it as optional, reveal the required fields before a blocked attempt and focus the invalid field on refusal. | Submit valid Turn and Source with blank Choice and verify one saved event with null Choice. Omit Source and verify visible correction. Extend career-inheritance-event.spec.ts beyond button eligibility. |
| D09 | TraineeSelect owns selection. TraineeProfile should use selectedCardId for the badge and form-specific facts. When absent, label the debut fallback “Preview”. Use “Review profile” on the roster. | Pick the second form, open profile, compare badge, base stats and growth to that ID, continue, reopen and switch trainee. Check a direct profile with no selection. Review debut assumptions in career-profile.spec.ts and career-trainee-select.spec.ts. |
| D18 | Share the dashboard visibility mapping between Preferences/Edit and Dashboard. Normalize legacy keys on read, use only accepted settings on write, and derive the all-hidden state from visible sections. | Toggle each region, hide all, restore and reload. Include older roster settings. Exercise preferences.spec.ts, dashboard.spec.ts and PreferenceControlsTest.php. |
| D20 | Give Purpose, Surface and Style one error source each through BaseSelect or an alert with the exact referenced ID. Set invalid state and focus the first failed control. | Trigger a partial target. Each described-by ID resolves exactly once, exposes the matching message and disappears on correction. Test keyboard and spoken feedback in career-build-target.spec.ts. |
| D22 | Change “Export everything” to “Download JSON export”. List careers, turns, Veterans and saved settings. Explain that full recovery uses a backup. Keep the existing payload. | Compare action copy with the four-key fixture contract in PreferenceControlsTest.php. Update preferences.spec.ts. No live download needed. |
| D23 | In Preferences/Edit, build the layout reset from the confirmed baseline plus layout fields. Preserve other unsaved edits locally. Retain request identity, revision and committedReceipt checks. Announce pending, then confirmed or unconfirmed. | Change an unrelated default without saving. Arm and cancel, then reset. Verify the request and persisted state exclude the edit, which remains dirty. Repeat with a stale response, refusal and lost reply. Extend preferences.spec.ts and PreferenceRevisionTest.php. |

**Exit** · For every write compare what was requested, what was stored and what the user was told. Confirm no extra row or unrelated update. **Rollback** · Keep the prior wire format. Revert a UI/request pair together and preserve the existing saved rows. Do not backfill historical values.

## UX3 · Make exits and return paths predictable

**Owner** · Frontend and controllers. **Depends on** UX0, plus UX1 for shared catalog files. **Risk** · invalid return paths, reopening a closed run or silently broadening a review queue.

- [ ] **D13** · VeteranRow, Veterans/Show, Veterans/Compare, Legacy/Index and LegacyController. Keep the closed-run redirect intact. Verify the existing single-run compare URL actually shows the promised parents and ancestors. If it lacks the detail, expose the frozen record in the current read view or describe only what is available. Do not send a finished run into the Active editor. Test destination content for a recorded pair and the unrecorded branch in LegacyLabPageTest.php, veterans.spec.ts and veteran-compare.spec.ts.
- [ ] **D08, D12** · ReviewController and Review/Index and Detail. Separate global resolved and pending totals from filtered page totals. Keep an allowlist of entity, match tier and page values. Use the same scope for detail, Back, next candidate, decision and bulk return. Clamp the final page after removal. No selection carries over to different rows. With fixture D, global progress stays 2/6 while the selected pending count changes. Assert the empty state, next ID and return URL in ReviewQueueTest.php, review.spec.ts and review-detail.spec.ts.
- [ ] **D10, D11** · Timeline and CareerSectionNav. Render noninteractive phase counts unless they lead to actual entries. If using filters, reset page and expose the active year and total scope. Do not present an empty disclosure. Apply one availability rule for active, completed and retired runs. Preserve helpful direct Result entry and one clear Cockpit return. Test the branch reached in career-timeline.spec.ts, career-section-nav.spec.ts and career-result.spec.ts.
- [ ] **D14, D17** · Dashboard and RaceDecision. Use “Open career” with a distinguishing row name and “Enter a race or train instead”. Keep the actual destinations unchanged. Verify duplicate-name routes and unchanged turn position with dashboard.spec.ts and career-race-decision.spec.ts.
- [ ] **D15, D16** · Reuse the SkillCatalog pattern for separately validated origin and applied filters. Round-trip both library and database entry paths for trainees and cards. Preserve race sort and page. Never accept arbitrary return URLs. Identify the advanced card comparison route and call the unscoped link “Open deck setup”. Check refresh, explicit return, browser Back, empty results and row focus in catalog.spec.ts, support-cards.spec.ts, skills.spec.ts and database-subpages.spec.ts.

**Exit** · Follow each action to real content and back. Assertions on href or header visibility alone are inadequate. **Rollback** · Remove additive query parameters without breaking previous links. Keep guarded destinations and allowlisted fallback routes.

## UX4 · Bring the next decision closer

**Owner** · UX and Frontend. **Depends on** UX0 and agreement with UX3's frozen-record behavior. **Risk** · hiding errors or losing position in long forms.

- [ ] **D06** · In Legacy/Builder, add a short summary of both assignments before the existing editor. Link directly to Parent A, Parent B, combined sparks and preview. Add a return link after each group. Preserve parent and grandparent reading order, existing values, dirty state, correction focus and confirmation. Use the current spacing and focus tokens. Avoid another fixed bar over mobile navigation.
- [ ] **D19** · In Career/RacePlanner, keep each N/A next to a short visible reason. State shared limitations once, in plain language. Keep historical gaps distinct from a future obligation. Preserve ADR-0016 and the existing ban on unsupported predictions. Confirm explicit reasons are still available with no hover and no duplicate policy paragraph.
- [ ] Use legacy.spec.ts and career-race-planner.spec.ts. Repeat at 320 and 390 with both compact and long fixtures. From the opening summary, one activation reaches either parent, the combined summary or preview, with the target visible and focused. Move back without losing an edit. Check desktop, text enlargement and long names. Record interaction count and before/after positions. Shorter page height alone is not acceptance.

**Rollback** · Remove the new jumps or copy grouping independently. Retain visible constraints and the original editor.

## UX5 · Verify and hand over

**Owner** · QA and a reviewer other than the implementing author. **Depends on** the relevant UX1–UX4 changes on one identified build. **Risk** · combining isolated screenshots, unit tests and another checkout into one acceptance claim.

### Acceptance grid

| Axis | Procedure | Required evidence |
|---|---|---|
| Routes and states | For each inventory row exercise populated, empty, async pending and error where applicable. Include disabled, stale, unconfirmed, corrected and resumed work. Add the three Blade errors and enabled panels. | One row per route, state, viewport and theme with a fixture, expected and actual outcome. N/A needs a reason. A skipped cell cannot pass. |
| Viewports and themes | Run 320, 390, 768 and 1280 CSS px in light and dark, then Dreamer's Dawn and other supported variants on changed surfaces. Repeat the baseline layout. Test 200% text, 400% browser zoom, forced colours and reduced motion independently. | Actual innerWidth, clientWidth, scrollWidth, visible target bounds and clipped text. Check nested table scrolling with a keyboard and frozen navigation. Capture representative redacted frames. |
| Keyboard and assistive technology | Tab and Shift+Tab, Escape, Enter, composition, dialog close and return, skip and help order. Inspect labels, current steps, error relationships, status changes and focus. Use a screen reader on the supported host. | Expected and actual active element, spoken name or status, trigger on return and no hidden focus. Check SC 1.3.1, 2.1.1, 2.1.4, 2.4.3, 2.4.7, 2.4.11, 3.3.1, 3.3.3 and 4.1.3 as applicable. |
| Visual hierarchy | Read at first paint, after response and after a failed action. Distinguish selected, preview, missing and saved without hue alone. Check text 4.5:1, large text 3:1 and relevant non-text boundaries 3:1. | Record actual computed surfaces and exceptions. Apply the house 44 px target separately from SC 2.5.8 and its exceptions. Check real hit areas. |
| Journeys | Exercise setup → preflight → one career, snapshot → edit → resume, CSV → preview → refusal, training → correction → timeline, completed → Veteran → ancestry, filtered review → verdict → return, settings → reset → reload. | Same identities across steps, saved count, cancellation path, rollback or confirmation, and destination on resume. Confirm or retire U1–U9 in the audit. |
| Tools | Run the repository's scoped typecheck, UI lint, affected request and component tests, isolated browser specs, accessibility scan and applicable quality gates. Confirm scripts and private harness settings on the actual candidate. | Retain commands, versions, exit codes, failures, incomplete axe results, fixture identity and reviewer disposition. Never treat the automated scan as proof of full conformance. |

### Dispatch and stopping rules

1. Assign one writer per file group. Start with UX0 and the UX1 support comparison. Keep the failing case and one passing control. Do not resolve a failure by weakening a test or widening writes.
2. Use existing `tests/Browser` specs and `tests/Feature` cases above. Before modifying copy pinned by a test, reconcile the screen contract and update expected behavior together. Review the ten M1 questions after each change. Repeat affected checks on the combined build.
3. Write a dated receipt with candidate, finding ID, owner, test or interaction, actual result, evidence and next action. Use VERIFIED, FAILED, BLOCKED, NOT RUN or justified NOT APPLICABLE. Keep unrelated work intact and stop affected testing if identity, isolation or rollback is lost.
4. Return to the owning frontend roadmap with evidence. Product acceptance, integration and publication remain separate. A shared component change must pass its neighboring screens as well as the original reproduction.

## Ledger

- **2026-12-18 MYT** · Review and planning. Local source at 3746916f and the running loopback app were inspected separately. Three task-local reviewers supplied read-only source traces. Browser findings were checked by the coordinating reviewer. This is not independent release acceptance. The review covers 58 page templates with partial state coverage. Implementation and release actions remain outside this task.
