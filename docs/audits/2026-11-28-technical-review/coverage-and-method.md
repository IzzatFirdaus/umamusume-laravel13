# Coverage and method | TECH-20261128-001

What was inspected, how, and what was not. Every count below is derived from an executed enumeration, not estimated.

---

## 1. Revision and environment

| Item | Value |
|---|---|
| Commit | `cae5068e17fd310861e0f13cf9138358b3856b48` |
| Commit subject | `Revert "fix(career): give the six team tiles and the roster count a stated absence (KI-173 item 2)"` |
| Working tree | Dirty: 10 modified, 26 untracked files. **None in an inspected path.** |
| Branch state | Audited as found; no checkout, stash or reset performed |
| Frontend audit reference | `docs/audit/2026-11-28-trainerdesk-m4-002/` — read only, not modified |

The dirty files are tooling and CI configuration (`.tooling/*`, `.github/workflows/*`, `project-status.md`, `tools/*`) plus untracked `app/Services/Advisor/*` providers and `docs/*` notes. No inspected controller, Vue page, component, layout, route, model or test was modified or untracked. The audit therefore describes the committed source, not a working-tree variant.

---

## 2. Inspection counts

| Category | Count | Method |
|---|---|---|
| Inertia render sites enumerated | 53 | Parsed every `Inertia::render(` in `app/Http/Controllers` |
| Unique pages receiving props | 52 | Same |
| Pages with prop drift | 11 | Automated diff of produced keys against page references |
| Setup wizard pages inspected | 7 of 7 | Full source read |
| Setup wizard shared dependencies | 4 | `SetupLayout.vue`, `SetupDraft.php`, `AbsenceValue.vue`, `Flash.vue` |
| Controllers read in full | 8 | `TrainingRunController` (partial, cited range), `ScenarioSelectController`, `CockpitController` (cited ranges), `SnapshotController` (cited ranges), `CatalogController` (cited range), plus per-line verification in `LegacySelectController`, `RaceDecisionController`, `TimelineController`, `BuildTargetController`, `TraineeProfileController` |
| Vue files read (full or cited range) | 26 | Listed in §4 |
| PHP service files read | 3 | `TeamPanelBuilder.php`, `VeteranRow.php`, `SetupDraft.php` |
| Test files read | 8 | Listed in §5 |
| Static gates executed | 2 | `php artisan test --filter` (one case), `npm run typecheck:vue` |
| Repository-wide structural scans written and run | 4 | Nested `<label>`, orphan `<li>`, `<dl>` content model, prop drift |
| Mutation-dependent tests executed | **0** | Prohibited by scope |
| Rendered UI/UX inspections performed | **0** | Prohibited by scope; frontend audit used as inventory only |

---

## 3. Method

**3.1 Source-first substantiation.** Each frontend finding F01–F11 was treated as a pointer, not a conclusion. The cited file and line were read, the mechanism was established from the code, and the finding was re-derived. Where the frontend audit's mechanism description was imprecise, this audit states the precise one (TECH-002, TECH-003). Where the frontend audit's line list was incomplete, this audit extends it (TECH-004's third site).

**3.2 Beyond the F01–F11 inventory.** Six findings (TECH-005, TECH-013, TECH-014, TECH-015, TECH-016, TECH-017) are not in the frontend register. They were found by:

- A repository-wide `<dl>` content-model scan (TECH-005).
- A full `Inertia::render` payload-key enumeration against page references (TECH-013).
- Tracing each unconsumed prop into the test suite (TECH-014).
- Reading the roster copy against the backend that is claimed to reconcile (TECH-015).
- Reading every setup `show` action for side effects (TECH-016).
- Running the declared typecheck gate against a known contract violation (TECH-017).

**3.3 Executed evidence.** Two gates were run, both read-only and both non-mutating:

- `php artisan test --filter="never renders a visible N/A"` — **fails**, naming all seven TECH-006 sites. The failure output is the evidence, not an inference.
- `npm run typecheck:vue` — **passes** (exit 0) despite the missing required props at `Builder.vue:622`. The pass is the evidence for TECH-017.

Neither command writes application data. The test suite's own database is the test connection, and the filter selects a static file scan that touches no records.

**3.4 Deduplication.** Findings sharing a root cause are merged at the cause level in `root-cause-analysis.md` and kept separate at the fix level in `findings-register.md` where they require separate edits. TECH-004 and TECH-005 share a cause and need two fixes; TECH-002 and TECH-017 share a cause and need two fixes. No finding was split to inflate the count.

**3.5 Stable identifiers.** `TECH-0NN` identifiers are assigned once and are not reused or renumbered. The correspondence to `AUD-20261128-002-FNN` is recorded per finding so the two registers can be joined without either being rewritten.

---

## 4. Vue files inspected

**Setup wizard pages (7/7):** `Career/ScenarioSelect.vue`, `Career/TraineeSelect.vue`, `Career/TraineeProfile.vue`, `Career/BuildTarget.vue`, `Career/LegacySelect.vue`, `Career/DeckSelect.vue`, `Career/Preflight.vue`.

**Setup shared dependencies (4):** `layouts/SetupLayout.vue`, `layouts/AppLayout.vue` (flash region), `components/AbsenceValue.vue`, `components/ui/Flash.vue`.

**Finding-linked pages (7):** `Career/ConfirmDelete.vue`, `Career/Result.vue`, `Career/Cockpit.vue`, `Legacy/Builder.vue`, `Legacy/Compare.vue`, `Veterans/Index.vue`, `Veterans/Compare.vue`.

**Finding-linked components and pages (13):** `career/TeamOverview.vue`, `career/TeamRoster.vue`, `career/TrainingCard.vue`, `legacy/AncestryNode.vue`, `legacy/AncestorEditor.vue`, `Form/BaseCheckbox.vue`, `Catalog/Show.vue`, `Review/Detail.vue`, `Review/Index.vue`, `Runs/Create.vue`, `Dashboard.vue`, `Snapshot/Setup.vue`, `Career/TeamEdit.vue`.

---

## 5. Test files inspected

| File | Purpose in this audit |
|---|---|
| `tests/Feature/UiHygieneTest.php` | The `N/A` rule; executed |
| `tests/Feature/RunDeleteTest.php` | TECH-001 regression gap |
| `tests/Feature/CareerRaceDecisionTest.php` | TECH-014 assertion |
| `tests/Feature/SnapshotEntryTest.php` | TECH-014 assertion |
| `tests/Feature/SnapshotTraineeIdentityTest.php` | TECH-014 assertion |
| `tests/Feature/CareerReferenceEnrichmentTest.php` | TECH-014 assertion |
| `tests/Feature/SeededProvenanceNoteRefreshTest.php` | TECH-014 assertion |
| `tests/Feature/TeamRaceCountdownTest.php` | TECH-014 assertion |

Browser specs were enumerated but not read in full; their filenames were used only to establish the absence of a structural assertion (TECH-003, TECH-002).

---

## 6. Coverage limits — stated, not glossed

**6.1 No rendered inspection.** This audit did not open a browser, take a screenshot, or measure a rendered element. Every finding is a source-level claim. Where a finding's user-visible consequence depends on runtime state (TECH-007's collision frequency, TECH-009's reviewer behaviour), that dependency is stated in the confidence column rather than resolved.

**6.2 No mutation.** No write route was exercised. TECH-016's GET side effect was established by reading `markVisited` and its seven callers, not by observing a session change. The consequence — that read-only inspection of the wizard is impossible — is inferred from the code and corroborated by the frontend audit's independent decision to leave the setup pages unmeasured for the same reason.

**6.3 Setup wizard pages: source-only.** All seven were read in full and their prop contracts verified. Their rendered behaviour was not observed. The frontend audit recorded them as `BLOCKED` for the same reason this audit did not attempt them.

**6.4 `TrainingRunController` read in cited ranges only.** It is a large controller; lines 900-970 were read for TECH-001 and lines 219, 720-721, 972 for prop tracing. A full read was not performed, so a defect elsewhere in that file would not have been found by this audit.

**6.5 The prop-drift scan's boundary.** The scan compares controller payload keys to page file references. It cannot see:

- A prop consumed by a child component through a `v-bind` spread (none was observed, but the scan does not prove absence).
- A prop consumed only by a type import rather than a runtime read.
- A prop whose name appears in a comment — the scan would mark it consumed. This is a false-negative direction, so the ten findings are a floor, not a ceiling.

**6.6 The structural scans' boundary.** The `<dl>`, nested-`<label>` and orphan-`<li>` scans are regex/token based and operate on Vue SFC source with `<template>` extracted. They do not parse Vue's compiler output, so a violation introduced by a child component's own template would be attributed to the child, not the host. Both directions were checked by hand for every reported site.

**6.7 Typecheck scope.** `npm run typecheck:vue` was run; `npm run typecheck:ts` (`tsc --noEmit`) was not. Whether the TypeScript half reports the missing props is unverified. TECH-017 is scoped to the Vue half accordingly.

**6.8 PHP static analysis not run.** `phpstan.neon` is present and was not executed. PHP-side type claims in this audit are from reading, not from analysis.

**6.9 Advisor providers untracked.** `app/Services/Advisor/Cloudflare*.php` and related providers are untracked in the working tree. They are outside the audited surface (the cockpit's advisor panel is a conditional JSON route, not a page) and were not inspected.

---

## 7. What this audit deliberately did not do

- Did not modify application source.
- Did not implement any remediation.
- Did not execute mutation-dependent tests.
- Did not repeat rendered UI/UX inspection.
- Did not alter, amend or contradict Astra's conclusions in `docs/audit/2026-11-28-trainerdesk-m4-002/`; that directory was read and left byte-identical.
- Did not create subagents, delegate work or open additional sessions.
- Did not begin combined findings reconciliation, implementation, v2.2 integration or release qualification.
