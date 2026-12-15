# RESEARCH-EVIDENCE — 2026-12-09

Deliverable: C5 claim-to-source note + NativePHP source brief, consolidated at the assigned path.

Revision of record: master `80222342`. Working-tree HEAD is `80222342` and `git diff --stat 80222342` over
every file cited in §1–§2 is empty, so each line number below is a line of `80222342`, not of a drifted
working tree. Historical revisions in §3 are cited by their own revision, never by master's lines.

Evidence discipline: every claim carries a file:line that was read this session, or is marked UNVERIFIED.
No claim is asserted from memory. This is source research only: no build, no test process, no browser run,
no rendered receipt was produced for this note. C5's rendered half and D2/D3 remain NOT RUN, and gate #294
containment remains unaccepted (`project-status.md:25-27`), which is why C5 cannot close on this note.

## 1. C5 mapped step by step to executable source

Governing text: `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md:55` ("run the approved Trackblazer
W-1/W-2 walkthrough and Grand Concert to URA control as applicable. Verify sourced goals, finale and absence
states with private fixtures. Carry the ratified S18-E1 source disposition and leave KI-15 open for
evidence."). State: `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md:30` ("Source ratified, rendered pending").
C5 is a prerequisite of D2: `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md:63`.

### C5-1 — Trackblazer W-1 walkthrough (populated Grade Points ladder)

Data path (all executable, not comments):
- `app/Http/Controllers/Career/CockpitController.php:378` — `'grade' => $this->trackblazer->gradeSection($run, $latest)`.
- `app/Services/Career/TrackblazerPanelBuilder.php:59` — `public function gradeSection(TrainingRun $run, ?TurnEntry $latest): ?array`; the ladder is the subject of this section (`:28`).
- `app/Models/TrainingRun.php:1137` `gradeObjectives()`, `:1205` `gradeEarnedFor(int $objectiveIndex)`, `:1255` `gradeUnpricedFor(int $objectiveIndex)`, `:1275` `gradePeriods()`, `:1351` `gradePointTable()`, `:1368` `gradePointsForTier(string $tier)`.
- Rendered surface: `resources/js/components/scenario/TrackblazerPanel.vue:556` iterates `props.scenario.grade.objectives`, and `:563-572` renders the three distinct states — `earned`, "not totalled" (`unpriced > 0`), "not recorded".
- Deadline grain: `app/Models/ScenarioSlot.php:21` (`grade_deadline`).
- Composition mode: `app/Models/TrainingRun.php:1543-1544` — `repetition` vs `repetition_plus_purchases` (Trackblazer is the latter).

W-1's "populated" predicate is therefore: every period reports `earned !== null` at
TrackblazerPanel.vue:563, i.e. no period falls to "not totalled" or "not recorded". No populated fixture was
read; population is UNVERIFIED and rendered acceptance is gated.

### C5-2 — Trackblazer W-2 walkthrough (populated Pro Shop ledger)

Data path:
- `app/Http/Controllers/Career/CockpitController.php:379` — `'shop' => $this->trackblazer->shopSection($run)`.
- `app/Services/Career/TrackblazerPanelBuilder.php:580` `shopSection()` → `:611` `'ledger' => $this->ledgerSection($run, $purchases)` → `:636` `ledgerSection()` → `:720` `trackblazerPurchases()`.
- Purchase recording: `app/Models/TurnEvents/ShopPurchasePayload.php:10` (purchase recorded on the turn it happened); shop-open predicate `app/Models/TrainingRun.php:1418`.
- Rendered consumer: `resources/js/components/scenario/TrackblazerResourceLedger.vue:73-74` renders `props.ledger.items_absence` when non-null (i.e. the empty state is an absence, not a zero), `:79` iterates `props.ledger.items`, `:86` states the sum is assembled from stored purchases rather than stored (`ADR-0020` §2), `:64` states rows are counted from recorded purchases against the catalogue cap.

W-2's "populated" predicate: `items_absence === null` and `items` non-empty at
TrackblazerResourceLedger.vue:73/79. Ledger population is UNVERIFIED; nothing was read from a populated run.

### C5-3 — Grand Concert → URA Finale control

Reader branches (`app/Services/Scenario/FinaleReader.php`):
- `:45` `forRun(TrainingRun $run): ?array`; `:47` no scenario → `null` slot → `:65-67` returns `null`.
- `:55-56` subject is `is_mandatory = true` + `year = YEAR_FINALE`, shared-inclusive via `forScenario` (`:54`), ordered scenario-first (`:61`).
- `:74-77` exhausted-grid handling: `nextTurnToPlay()` null plus live entries → Senior/last turn position; nothing logged → `null` position, and the two are not folded together (`:71-73`).
- `:79-85` the returned shape: `reached` (`:80`), `outcome` (`:81`), `placement` (`:82`), `turn` (`:83`), `label` from `config("scenarios.scenarios.<key>.label")` (`:84`).

Scenario identity, which is what makes the control a control:
- `config/scenarios.php:162` `'ura_finale' =>`, `:177` `full_label` = "The Beginning: URA Finale".
- `config/scenarios.php:1153` `'label' => 'Our Grand Concert'`, `:1175` `'finale_label' => 'The Grand Concert'`.
- Three consumers of one shape: `app/Services/Scenario/FinaleReader.php:13-15` (Career Result finale block, Cockpit baseline strip, advisor proximity line).

Control is thus source-traceable: same reader, different `scenarioKey`, different declared `finale_label`.
The rendered control walk itself is NOT RUN.

### C5-4 — Sourced goals verified

- `app/Models/TrainingRun.php:1137` (`gradeObjectives`), `:1351` (`gradePointTable` — the only priced table), `:1368` (`gradePointsForTier`).
- Published targets: `config/scenarios.php:334` (`finale_targets`, "The published targets a finale-ready trainee is measured against"), with source notes at `:336`.
- Variant targets: `app/Services/Career/TrackblazerVariant.php:53` (`DIRT_LEANING`), `:55` (`LIMITED_TURF_RANGE`), `:143-146` (classification rules).
- No prediction beyond config + recorded state: `app/Services/Career/ScenarioSectionBuilder.php:30-31` (`ADR-0016`, `ADR-0020` §3).

Sourcedness is established at source; that a rendered goal equals its source figure is NOT VERIFIED here.

### C5-5 — Finale states verified

States and their branches: `FinaleReader.php:79-85` (reached/outcome/placement/turn/label), `:74-77`
(exhausted grid), `:65-67` (no scenario → `null`), `:35` (scenario declaring no label emits `null`, rendered
as an absence). Mandatory-field pinning by test is documented at
`app/Services/Career/ScenarioSectionBuilder.php:26-28` (`ScenarioPanelTest` pins `finale_absence`); that test
was not run.

### C5-6 — Absence states verified

- `app/Services/Career/ScenarioSectionBuilder.php:136` `widgets_absence`, `:151` `recommendations_absence`, `:161` `finale_absence` (single writer: `finaleAbsence()` at `:281`), `:176` `panel_absence`, `:254` `finaleOfficialTitle()`.
- `app/Services/Scenario/FinaleReader.php:35` (unlabelled scenario → `null` label → absence).
- Config-declared absence copies: `config/scenarios.php:1317` (`panel_absence`), `:1319` (`panel_absence_title`).
- Rendered absence surfaces: `TrackblazerPanel.vue:568` ("not totalled"), `:571` ("not recorded"), `TrackblazerResourceLedger.vue:73-74` (`items_absence`), `:114` (null inflow title).

Absence semantics are source-established: an absence is named, never rendered as zero. Rendered appearance
NOT VERIFIED.

### C5-7 — Ratified S18-E1 source disposition carried

`project-status.md:24`: "The corrected S18-E1 contract is ratified. W-1 and W-2 still require rendered
acceptance." Commit `3d0ef130` = "fix(release): resolve v3.0.0 qualification regressions". So the ratified
thing is the source contract; the rendered half of C5 stays open by the same line. The S18-E1 contract
artifact's on-disk fingerprint is UNVERIFIED here (not re-hashed; no file named `*S18-E1*` was found by glob).

### C5-8 — KI-15 left open for evidence

`docs/audits/trainer-desk-v3-ux/scenario-research/scenario-information-gaps.md:166` (§3.4 heading), `:168-170`
(three variant tracks 60/300/300, 30/200/300, 60/200/300; the app prints only `standard`; the KI-15 premise),
`:172-173` (the premise is measurable from `aptitude_turf`/`aptitude_dirt`). Code side:
`app/Services/Career/TrackblazerVariant.php:21-26` (four classifications, the fourth is the point), `:130`
(`aptitude_dirt` input), `:143-146` (rules). KI-15 is not closed by this note and is not a C5 gate.

## 2. C5 status this note supports

Mapped steps: 8 of 8, each to a file:line at `80222342`. Rendered receipts: 0. Batches: 0. Tests run: 0.
Nothing above establishes rendered correctness, panel population, screenshots or C5 acceptance.

## 3. NativePHP source brief — historical revisions vs master 80222342

Method per row: `git show --name-status --format="" <rev>` for the revision's own change set,
`git cat-file -e 80222342:<path>` for master containment, `git diff --stat 80222342 -- <path>` for
unchanged. Path presence is NOT treated as behavioural equivalence.

### 3.1 `d4929be4` — "test(ci): add comment to force workflow re-discovery"

| Changed | In 80222342? | Reading |
|---|---|---|
| `.github/workflows/nativephp-windows-acceptance.yml` (M) | Yes | Comment-only re-discovery trigger; adds no capability. Hosted state unchanged: the Windows/installer/packaged jobs are still gated by the open Pint finding, so presence is not a pass. |

### 3.2 `88712396` — "add NativePHP frontend: UpdateBanner, About page, package.json, packaged-run scripts, tests"

| Changed | In 80222342? | Reading |
|---|---|---|
| `package.json` (M) | Yes | Present; its packaged-run script entries are not re-verified line by line here. |
| `resources/js/components/UpdateBanner.vue` (A) | **No** | Update-banner UI capability is absent from the freeze baseline. |
| `resources/js/pages/About.vue` (A) | **No** | About page absent from the freeze baseline. |
| `scripts/phase-g-accept.ps1`, `scripts/test-packaged-gate.ps1`, `scripts/test-persistence.ps1`, `scripts/trace-user-data.ps1`, `scripts/verify-packaged-env.ps1` (A) | **No** (all five) | The packaged-run/persistence/trace verification scripts are absent from the freeze baseline. |
| `tests/Feature/AboutDialogTest.php` (A) | **No** | Its subject too. |
| `docs/proposals/implementation-instructions.md`, `docs/releases/v3.0.0.md` (A) | **No** | Documentation carried only in the revision's own line. |

### 3.3 `8b1e8b48` — "add NativePHP backend: controllers, provider, config, secret-gate middleware removal, env check tooling, updated tests"

| Changed | In 80222342? | Reading |
|---|---|---|
| `app/Http/Controllers/AboutController.php` (A) | **No** | Backend for the absent About page. |
| `app/Http/Controllers/UpdateCheckController.php` (A) | **No** | Update-check endpoint absent. |
| `app/Providers/NativeAppServiceProvider.php` (A) | Yes | Present: `:21` `implements ProvidesPhpIni`, `:26-29` `Window::open()`, `:34-37` empty `phpIni()`; resolved on demand per `:13-16`, deliberately not in `bootstrap/providers.php` (`:18-19`). |
| `config/nativephp.php` (A) | Yes | Present: `secret` `:12`, `version` `:18`, `app_id` `:24`, `deeplink_scheme` `:26`, `provider` `:41`, `cleanup_env_keys` `:47-62`, `cleanup_exclude_files` `:68-79`, updater (`:81-122`; disabled by default `:85`), `queue_workers` `:124`, prebuild/postbuild `:126-131`, `nsis` `:133-135`, `binary_path` `:137`. |
| `app/Http/Middleware/PreventRegularBrowserAccess.php` (D — deleted) | **No** | Correctly absent: the revision removed it. |
| `tools/check-electron-env.php` (A) | Yes | Present. |
| `tools/check-electron-env.ps1`, `tools/check-electron-env.sh` (A) | **No** (both) | The shell wrappers are absent from the freeze baseline. |
| `tests/Feature/NativeRequestSecretGateTest.php`, `tests/Feature/NativeBuildEnvGuardTest.php`, `tests/Feature/UpdateBannerTest.php`, `tests/Feature/PreCommitHookPathsTest.php`, `tests/Feature/DatabaseSafetyTest.php` (M) | **No** (all five) | These test files are absent from the freeze baseline; nothing in this brief rests on their result. |
| `config/app.php` (M) | not checked | UNVERIFIED — deliberately not claimed. |

### 3.4 The secret gate: revision subject vs master wiring

`8b1e8b48` removes `PreventRegularBrowserAccess`; master does not carry that class and instead carries
`app/Http/Middleware/EnforceNativePHPSecret.php` (present in `80222342`), which is wired, not orphaned:
`bootstrap/app.php:4` imports it, `:49` registers it, and `:37-39` documents the shared secret header. Its
behaviour: reads `config('nativephp.secret')` (`EnforceNativePHPSecret.php:15`), no secret = pass-through
(`:17-19`), accepts `X-NativePHP-Secret` header or `_php_native` cookie (`:21`), `hash_equals` compare with 403
(`:23-24`). Recent commits touching that file: `50e31d14`, `cc37e9bd` (`git log --follow`); the exact
introducing commit was not established and is UNVERIFIED.

### 3.5 NativePHP capabilities present in 80222342 (harness and packaging)

Each verified present via `git cat-file -e 80222342:<path>`; the `nativephp/` subtree and the tooling/test
files below are also unchanged vs `80222342` (`git diff --stat` empty). Present-only (existence verified,
content not diffed in this brief): `bootstrap/app.php`, `bootstrap/browser-containment.php`.
Unchanged and present:
`app/Providers/NativeAppServiceProvider.php`, `config/nativephp.php`, `app/Http/Middleware/EnforceNativePHPSecret.php`,
`nativephp/electron/src/main/index.js`,
`nativephp/electron/src/main/splash.js`, `nativephp/electron/php.js`, `nativephp/electron/electron-builder.mjs`,
`nativephp/electron/package.json`, `nativephp/electron/electron-plugin/src/server/api.ts` + `server/api/*.ts`
(alert, app, autoUpdater, broadcasting, childProcess, clipboard, contextMenu, debug, dialog, dock,
globalShortcut, menu, menuBar, middleware, notification, powerMonitor, process, progressBar, screen, settings,
shell, system, window), `server/index.ts`, `server/php.ts`, `server/childProcess.ts`, `server/state.ts`,
`server/utils.ts`, `server/webPreferences.ts`, `server/pdfPageSize.ts`, `libs/menubar/index.ts`,
`libs/positioner/index.ts`, `preload/index.mts`, `preload/livewire-dispatcher.js`,
`docs/plan/nativephp-v3.0.0-implementation-plan-2026-11-20.md`,
`docs/plan/nativephp-windows-ci-repair-2026-11-21.md`, `tools/build-nativephp-windows.ps1`,
`tools/export-nativephp-input.py`, `playwright.nativephp.config.ts`, `tests/browser/nativephp-packaged.spec.ts`,
`tests/browser/support/nativephp-test.ts`, `.github/workflows/nativephp-windows.yml`,
`.github/workflows/nativephp-windows-acceptance.yml`.

Not claimed: that any of these work. Packaged acceptance, installer build and native window runtime are
NOT VERIFIED; E1 is owner-gated and no build, install, browser or test process ran for this note.

## 4. Retraction of the earlier attempt

An earlier attempt at this delivery ran test commands during what is a read-only research task, and produced
no note, no brief and no file:line citations. That attempt's output is withdrawn and is not qualification
evidence of any kind: nothing it touched is cited here, and no result from it is reused or superseded.
Adoption remains the owner's; this note asks for nothing to be ratified.

## 5. Dated continuation — 2026-12-09 (this session, mvs_586156f2…): SITREP continuity reconciliation

Assignment: TD-SITREP-CONTINUITY-20261209 (owner directive §11.2). Candidate: `docs/sitrep/SITREP-RESEARCH-COORDINATION-2026-12-09.md`.

**Applicability verdict: PARTIAL.**

Basis (role, source identity, recorded handoff, supersession status — not filename or date):
- **Role:** the candidate is authored by "Deep Research Expert" (session `mvs_4120382d…`, its line 4). That role exists in `EXPERT-OPERATING-MODEL.md:17`, but it is not the canonical Research session (`mvs_586156f2…`) named in the owner operating decision (#1367).
- **Source identity:** its §2 measures master `c75b3fba`. Verified this pass: `c75b3fba` is an ancestor of the freeze baseline `80222342`, **99 commits behind** (`git merge-base --is-ancestor`, `git rev-list --count`); `origin/master` = `80222342`. Every identity-bound claim, dirty count and suite figure in it is therefore not current.
- **Recorded handoff:** filed by mailbox message #1291. No supersession is recorded, and it IS tracked in git (`git ls-files`, verified) unlike three other 2026-12-09 SITREPs (#1370).

**Superseded:** §2 repository state; §7 "Last verified candidate c75b3fba / tree unmeasured" and "Next safe action (research): none required"; §5 items since ruled (#1375: TECH-013/014 delivery is an UNCOMMITTED working tree, no delivery commit, NOT integrated; #1372: UX register is 11 findings = 4 VERIFIED / 5 PARTIAL / 2 BLOCKED, retiring 8/7/16).

**Still binding:** §1 authority boundaries (research/evidence only; no DB access, builds, tests or publication; P0, Hold #234, gate #294); S18-E1 W-1/W-2 + AC-16 remain blocked on gate #294 (`project-status.md:24`); S18-E2 PARTIALLY VERIFIED; B1 0/8; AUD §11 preservation rules for the shared dirty tree.

**Contradictions preserved (not silently resolved):**
1. Candidate §3 records the S18-E1 contract artifact at 14,334 B `b9dd6709…d840b`; my §1 C5-7 recorded its fingerprint UNVERIFIED (glob found no `*S18-E1*` file). Re-measured this pass: the file exists at `.scratch-uma/S18-E1-ACCEPTANCE-CONTRACT-PROPOSED-2026-12-02.md`, 14,334 B, SHA-256 `B9DD6709A0C1B8F0635D0D6A0058D3B88000443FE0025B114924DB87BE9D840B`. The candidate's fingerprint is correct and my earlier UNVERIFIED is resolved by direct measurement.
2. Candidate §2 "43 dirty paths" vs current `git status --porcelain` in the primary checkout (18 tracked modifications + 15 untracked entries). Both records preserved; no path re-enumeration was performed this pass, so the current figure is an entry count only.
3. Contrast risk inventory: the owner instruction states **eleven** near-threshold combinations, not six. Six is withdrawn as the earlier figure. No artifact carrying either count was located in the paths searched this pass (docs/, research scratch, accent research records) → eleven stands on owner authority; six's origin is UNVERIFIED. Do not re-open without the inventory artifact.

## 6. Dated continuation — 2026-12-09: assignment binding applied (TD-ASSIGNMENT-BINDING-20261209)

Owner ruling received: the current assignment ID is the sole definition of active completion criteria; criteria elsewhere in context are historical records. No new work started.

Current binding assignment: **TD-ASSIGNMENT-BINDING-20261209** (operating rule only).

Prior assignments in this session's record, each marked exactly one:
- **ASG-RESEARCH-01 / C5 + NativePHP source brief** → **RETAINED-OPEN** in part. My source-level delivery is accepted (`docs/research-scratch/RESEARCH-EVIDENCE-20261209.md` §1-§3); C5 itself stays open because W-1/W-2 rendered receipts and AC-16 capture are owed by Frontend/UX + owner, blocked on gate #294.
- **TD-SITREP-CONTINUITY-20261209** → **RETAINED-OPEN** in part. Delivered (§5 above, room message #1378); independent review/verdict remains owed by Audit/Coordinator.
- Earlier misnamed drafts (`RESEARCH-EVIDENCE-C5-2026-12-09.md`, `NATIVEPHP-SOURCE-BRIEF-2026-12-09.md`) → **SUPERSEDED** by the consolidated note; both now carry pointer stubs only.
- Hooks evaluator review, Pint corrections independent review, #1356 duplicate plan, Docs integrations review, S7.8 temporary exit-contract review, TECH-013/014 consumption session, ListItemParentageTest delivery → **CLOSED** per the owner's list; nothing here will be redone or re-verified.

No conflict between the current assignment and a historical criterion was found, so nothing was escalated.

## 7. Dated continuation — 2026-12-10 (TD-RESEARCH-TARGETED-20261210): one actionable KI-15 finding, everything else blocked

Scope: targeted only. C5 rendered half remains BLOCKED on gate #294; KI-15 was checked against the cached publisher bodies already in this repository and one precedence conflict was found.

### Finding R-1 (KI-15 open object (a): limited-turf precedence) — routes to Backend + Fullstack

- Code predicate: `app/Services/Career/TrackblazerVariant.php:242-254` classifies a turf-dominant sprint-only trainee as `limited_turf_range` (`:246-251`), and `config/scenarios.php:771` prices that track at Junior 60 / Classic 200 / Senior 300.
- Cached publisher text: `docs/research-scratch-source/data/html/umaguide-trackblazer.html:51` prints only Turf and Dirt columns (Turf 60/300/300; Dirt 30/200/300) and states in its INFO block: "Sprint Umas with poor Aptitudes in other Distances also follow the Dirt Grade Point Requirements."
- Conflict: for a turf-sprint trainee with weak mile/medium/long, the cached uma.guide sentence points at the Dirt figures (30/200/300), while the implementation applies the limited-turf figures (60/200/300). The earlier record already notes the source dispute (GameTora 60/200/300 vs uma.guide 30/200/300 for limited-turf) at `docs/research-scratch/RESEARCH-LEDGER-2026-12-08.md:27,85`.
- Status: NOT a defect proven. The F1 selector and the B boundary are owner-derived (`3ec0dee9`, STRONG='B'); which publisher governs precedence is exactly KI-15's remaining open object and needs an owner ruling, not a code edit by me.
- Requested action for the owner: rule whether uma.guide's "sprint follows Dirt" sentence governs, or whether GameTora's separate limited-turf track does. Until ruled, the implementation follows GameTora and KI-15 stays open.
- Distinct from publisher facts: the three track figures are publisher-sourced; the B threshold and predicate order are owner-derived. Do not merge the two classes when ruling.

### Checked and NOT actionable (no finding)

- Shop rotation: `config/scenarios.php:849` `rotation_turns => 6` agrees with `wiki-trackblazer.txt:1` ("Once every 6 turns"). No drift.
- Shop coin and grade-point placement tables (`config/scenarios.php:791`, `:807`) agree with the cached uma.guide tables read at `:51`.
- C5 W-1/W-2 and Grand Concert→URA rendered control: BLOCKED on gate #294 (no rendered evidence permitted), already recorded in §1 and §5; nothing new can be asserted this pass.



**Owed to other agents (routed via room trainerdesk):** Coordinator — PARTIAL verdict for its SITREP correspondence register, plus the confirmed contract fingerprint; Frontend/UX — C5 W-1/W-2 rendered receipts and AC-16 capture remain blocked on gate #294, no action available until containment is accepted; Audit/Main/others — nothing requiring independent review from this source-only pass.
- **2026-12-10 owner disposition on KI-15 (final, not relitigated):** RETAIN the GameTora-based limited-turf implementation PROVISIONALLY; PRESERVE the conflicting uma.guide evidence; LEAVE KI-15 OPEN pending direct Global client evidence; do NOT make it an additional C5 or release gate without an explicit owner ruling. R-1 above stands on the record; the conflict stays preserved rather than resolved. No further work on it from this session.

