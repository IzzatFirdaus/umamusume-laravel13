# Trainer Desk v3.0.0 Cloud preservation and D-2 verification

Session recorded 2026-12-15 UTC by the Cloud host. **PARTIAL — HOLD.** Development preservation only. No release, adoption or runtime approval.

## Chain of custody

The objective was to preserve the independently reviewed implementation in IzzatFirdaus/umamusume-laravel13 and continue isolated engineering checks. The original work checkout remains separate. The development branch codex/cloud-4e9f4955 starts at published 770c5356c99347dac6133d7905f701291c0e84e8, tree 7635d2a0f666af6c0a5eb45edba611c899120805.

- Verified the detached digest, ZIP integrity and 74 internal payload hashes of TrainerDesk-Cloud-intake-4e9f4955.zip (SHA-256 0b037cefdaeb5d4649b7793206090040640117c8c3d6ad3c6f3898f936a16720). Private evidence stays outside Git.
- The original 29-path patch (SHA-256 fe71f8777d4d8d3cd2bfbd146f82f2ffc632b149ff1718f5b761987e1216a0b4) is already included in effective.patch (SHA-256 53835f49d44d3636d8f6659addcd296865d9004ffc298bf177acb3cfe11357f8). Never stack them. Verified the replay with Python assertions enabled and the supplement verifier. All 35 modifications and four additions matched.
- Commit 5dac823ada4347f403c364837ddc76bd6e235aa3 preserves tree 4e9f4955aa371a3813cf3cdb6a61220c47cf1db5. The independent technical reviewer cleared publication after source, metadata and workflow review. No release or packaging trigger selected for this development push.
- Commit 71d3356732082b9d4c6f435e0470d6e15266ee95 preserves tree b79505c6f28544f6b705541a33d4aaaa0f80f130. The shared picker cleared a stale highlight when the option at that position changed identity. Disabling the picker now closes it and disables the toggle. Two failing controls became green. The mounted test uses the actual input component and checks composing Enter and key code 229.
- Final code commit f646063b25b73cd37dbec2fd6b0d7f855743639d, tree d5b04efe4434f6c47031b2d2329dfaf7f9bc9739. A second regression produced two add requests during one pending operation in a simulated transport. Skills Planner now checks both forms, rejects pending resubmission and clears a removed or superseded choice. The mounted test checks the exact suggested-skill payload and the existing server quote test remains intact. No new pricing rule.
- GitHub branch refs and Git commit API objects verified after each source push. No merge into master. The older 32-path overlay and its release770 archive remain unavailable. Historical equivalence, external integration and receipt remain unverified.

## Decision requested on dependencies

Approve or reject the following nine updates together against 770c5356. Only the CommonMark root constraint changes, from 2.10.2 to ^2.10.2. The exact proposed lock SHA-256 is 255fd5bd7171cb9a1a3fc26c3e85c032df1cdcff68e6cf65c4fceadb8e815bc2.

|Package|Base|Proposed|
|---|---|---|
|guzzlehttp/guzzle|8.5.0|8.7.0|
|guzzlehttp/promises|3.1.0|3.2.0|
|guzzlehttp/psr7|3.4.0|3.6.1|
|laravel/framework|13.44.1|13.46.0|
|league/commonmark|2.10.2|2.10.12|
|nesbot/carbon|3.15.1|3.15.2|
|amphp/websocket|2.0.4|2.0.5|
|laravel/mcp|1.0.0|1.4.0|
|laravel/pint|1.32.1|1.32.4|

Resolution log, dependency ledger, installed metadata and lock agree on MCP 1.4.0. Version 1.0.0 belongs to the base. No different proposed MCP version was substantiated. All 161 installed versions and source and distribution records matched. The reused PHP installation excluded scripts and plugins. Recorded baseline audit matches were 25 full and 20 production. Current locked audits returned zero in both scopes. Retaining the baseline leaves its recorded exposure unresolved.

Independent dependency review found no incompatibility in the inspected interfaces. After approval verify the actual installation lifecycle in isolation, framework command dispatch, DB identity, MCP tool filtering and transport, HTTP redirects, rendering, dates and WebSocket behavior. Strict validation exits 1 on inherited inertiajs/inertia-laravel wildcard and nativephp/desktop 2.3 and nativephp/php-bin 1.2 exact pins. Autoload review traced seven inherited skips to five test classes and two helpers. Check discovery of 46 declarations after clearance. Deprecated vue-tsgo 0.3.0 remains development tooling. No waiver.

## Decision requested on B1 case 8

Historical row in project-status.md §4.2

> Markerless operator, both valid signals and supported interactive condition | Positive decision on simulation only; report unavailable if host cannot exercise

The 2026-12-05 qualification plan lines 99–107 supersede the affirmative grant under Decision 4. The Coordinator assessment concurs. Proposed owner ratification text follows.

> Preserve case 8's distinguishing markerless interactive scenario with all formerly sufficient signals under an independently approved simulation. Replace its old positive destructive decision with mandatory denial of canonical destructive maintenance, including the compatibility policy and all five registered destructive commands. Require evidence that the intended condition was actually represented. If unsupported, leave unexecuted.

Retain rows 1–7 including genuine synthetic read-back on row 4 and ordinary operations on row 6. No genuine target or restored grant. No execution follows from either decision alone.

## Verification and remaining contract

Linux, PHP 8.4.28, Composer 2.11.3, Node 24.22.3 and npm 11.19.1. Offline npm ci used the lock with install scripts disabled. The nonauthoring Cloud technical reviewer (trainer_desk_reviewer) independently reviewed the source changes. The reviewer identified one missing check after the first Planner correction. A late event from the previous catalogue reproduced an extra request after refresh. Submission now requires membership in the current options. The negative control passed after the correction.

|Check|Result and scope|
|---|---|
|node --test --test-isolation=none --test-reporter=tap tests/Unit/advisor-navigation.test.mjs tests/Unit/appearance-state.test.mjs tests/Unit/career-skills-planner-quote.test.mjs tests/Unit/skill-search-key.test.mjs|17 passed, zero skips. Synthetic Vue renderer and PHP normalization parity. No database.|
|npm run test:ime and npm run typecheck|Passed. Composition handling and strict Vue and TypeScript checks.|
|npm run build and asset traversal|Passed. 123 manifest entries, 126 verified files. Manifest SHA-256 41217b7680e4760c4d57ab0f296acbd7e8b36b57332c363405c7ab0dcb655b2d.|
|npm run lint:ui|449 report-mode findings.|
|Composed list AST|195 Vue files, 170 list items, zero invalid. Rendered semantics outstanding.|
|composer --no-plugins check-platform-reqs and audit --locked with and without --no-dev|Passed on the proposed inventory. Strict validation failed as detailed above.|
|npm audit with and without --omit=dev|Zero reported vulnerabilities.|
|php tools/lore.php code|437 report hits against 436. Two Vue app.mount calls replace one comment match. Guardian C-4 acceptance pending.|

The registered npm run test:mjs command also passed. Independent gate components verify-backdrop.py, adr-check.py and audit_status_register.py passed. The working-tree doc_census.py measured 706 against 708. Markdown fences and the untracked-file sweep passed. Tracked lore remained at 14,000. Windows case diagnostics are separate. Initial test harness failures are retained separately from product regressions in the private evidence.

Prior scoped receipts apply only to unchanged inputs. The reviewed source includes permanent canonical refusal, support-card provenance and nullable migration, bounded explanations with Advisor cache v2, Spark terminology and three-category comparison totals. Prior checks include four label mutations, 6,012 discount comparisons and three unknown-tier controls, 33 synthetic pricing cases and 48 plus 47 bounded language controls. No claim of universal language coverage. The original 14,465 lore classifications and prior 14,000 tracked matches remain historical.

The private row ledgers retain 35 PRD requirements and 19 release checkpoints blocked for complete acceptance. All eight B1 cases remain NOT RUN. No runtime evidence was promoted. Decision D is excluded.

1. Owner decides the lock and row 8 separately. Main reconciles overlays and integration preimages. Preserve Check 8 uncertainty under Decision 5 and the missing historical definitions. A2 remains open.
2. Preserve P0, S1, Hold #234 and gate #294. Bind exact source, evaluator and fixture hashes to independently approved Model B isolation, pre-open expected and effective identities, filesystem ownership, synthetic-only origin and cleanup. Require independent evaluator approval, execution authority, named witness and Coordinator intake. Stop on ambiguous identity. Capture per-case native outcomes and preservation evidence.
3. After clearance, verify B2 private browser isolation and B3 classification. Classify D1 failures before B4 reconciliation. Test A-4 migration and rollback, seeded and manual records, Decision A refusals and Veteran filters, Decision B Global and JP selection, Decision C middleware controls and Decision E rendered semantics. Check D-2 browser focus, input timing, server pricing and affordability. Slice 1 needs independent whole-C3 acceptance.
4. Larastan bootstrap.php invokes the application kernel at line 31. The fast gate includes PHPStan at tools/gates.sh line 83. Both remain held along with application boot, migrations, Pest, providers and Playwright. Use registered gates on the approved integrated SHA only. Capture tests, failures, skips and warnings.
5. Owner retains private Windows E1, installer hash and signature disposition, readiness, preferences after restart, process cleanup, artwork and key provenance. Scheduler and 302 MB retention decisions are separate. Keep incident automation paused. Require integrated CI receipts, rollback inputs and explicit E2 disposition before any publication. No remote dispatch, tag or release.

## Source path inventory

Generated from the published baseline to the last code commit. This report is the separate documentation change.

```text
M	ARCHITECTURE-ESSENTIALS.md
M	app/Actions/StoreSupportCards.php
M	app/Http/Controllers/Career/SaveVeteranController.php
M	app/Http/Controllers/CatalogController.php
M	app/Http/Controllers/DatabaseController.php
M	app/Http/Controllers/SkillController.php
M	app/Http/Controllers/SupportCardController.php
M	app/Http/Controllers/VeteranController.php
M	app/Http/Resources/SupportCardResource.php
M	app/Http/Resources/UmamusumeResource.php
M	app/Models/SupportCard.php
M	app/Services/Advisor/AdvisorAnalysis.php
M	app/Services/Advisor/AdvisorExplainer.php
M	app/Services/Advisor/CloudflareExplanationProvider.php
A	app/Services/Advisor/RaceOutcomeClaim.php
M	app/Services/DataPipeline/PipelineRunner.php
A	app/Services/DataPipeline/SnapshotReference.php
M	app/Services/DatabaseSafety/DatabaseGuard.php
M	app/Services/Legacy/StartingCapProjection.php
M	composer.json
M	composer.lock
M	config/database-safety.php
A	database/migrations/2026_12_14_120000_add_snapshot_provenance_to_support_cards.php
M	docs/roadmap/remaining-work-roadmap-2026-11-17.md
M	resources/js/components/Form/SearchableSkillPicker.vue
M	resources/js/components/career/TeamRoster.vue
M	resources/js/components/career/UnityCupEditor.vue
M	resources/js/pages/Career/Preflight.vue
M	resources/js/pages/Career/Result.vue
M	resources/js/pages/Career/SkillsPlanner.vue
M	resources/js/pages/Career/TraineeProfile.vue
M	resources/js/pages/Catalog/Show.vue
M	resources/js/pages/Database/Sparks.vue
M	resources/js/pages/Legacy/Builder.vue
M	resources/js/pages/Skills/Show.vue
M	resources/js/pages/SupportCards/Show.vue
M	resources/js/pages/Veterans/Compare.vue
M	tests/Feature/AdvisorRevisionTest.php
M	tests/Feature/DatabaseSafetyTest.php
M	tests/Feature/StoreSupportCardsTest.php
A	tests/Unit/ProvenanceAndForecastTest.php
M	tests/Unit/career-skills-planner-quote.test.mjs
M	tests/Unit/skill-search-key.test.mjs

```
