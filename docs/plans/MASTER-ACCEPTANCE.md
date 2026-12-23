# Trainer Desk | Master acceptance and execution plan

**Owner baseline 1.0 · Specification only**

Read the governing contract before use. These are durable acceptance slices. No checkbox here represents current progress. Existing equivalents may satisfy a slice without reimplementation. For dated plans retain the governed PLAN-CONTRACT format and existing historical identifiers. Record these TD identifiers as additional traceability, never as a silent rename.

## Execution method for every slice

1. Recover the current source requirement, role, candidate, gate rules, caller and downstream consumer. Resolve phase dependencies by ID. The phase owner supplies one accountable writer and an independent verifier for the actual scope.
2. Trace the narrowest relevant path. Use routes, controllers, Form Requests, actions, services, models and database migrations for writes. Trace actual Vue pages, shared components, tokens and emitted state for UI. Use project manifests, tests, packaging and CI definitions for verification. Paths are discovery hints, never blanket edit authority.
3. Capture preconditions and the smallest discriminating negative case. If already satisfied, preserve evidence and move on. Otherwise make a focused reversible change, isolate fixtures and verify the end user result. Preserve first failures and keep product failures separate from evaluator defects.
4. Use installed, locked tools and actual scripts. Check origin, permissions, writes and network effects before invocation. Use read-only discovery until correct targets are proven. Never test against genuine records. Destructive setup is restricted to a verified new disposable fixture. Preserve unrelated changes. If authority or identity is uncertain, suspend only dependent actions.
5. On failure isolate the cause and recover through an owned revert or fresh disposable fixture. Preserve prior evidence. Do not reset shared work or weaken discovery, assertions, fixture coverage or acceptance criteria. Recheck affected evidence after changes.
6. Record actual commands, versions, exits, counts, limitations, artifact hashes and independent verdict in a separate receipt. Use VERIFIED, FAILED, BLOCKED, NOT RUN or NOT APPLICABLE with justification per requirement. Distinguish implementation, verification, acceptance, integration, publishing and operational adoption.


## TD-00 · Recover ownership and protect the baseline

**Owner:** Main and independent reviewer. **Prerequisites:** Entry.

A reproducible starting point with no overlapping writers.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-00.01 | Identity | Resolve root, actual worktree, branch, base, working layers, locks, ignored artifacts, candidate manifest and current authority. | Recompute identities and identify drift. A second checkout or stale tracking ref must not change the target. |
| TD-00.02 | Assignment recovery | Read register tail, current inbox and latest results. Map each active task, writer and grant to the candidate. | Demonstrate that an accepted task is reused, an active one is left alone and uncertain consumption prevents relaunch. |
| TD-00.03 | Change isolation | Allocate an owned scratch lane, synthetic fixtures, private keys and local logs. Calculate peak storage before writes. | Verify resolved targets, processes and free-space reserve. Preserve dirty primary, databases, sidecars and stashes. |

## TD-01 · Setup, storage and recovery

**Owner:** Laravel and data integrity reviewers. **Prerequisites:** 00.

A new installation works and old Trainer data survives maintenance.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-01.01 | Fresh SQLite | Trace installation, migration and real seeding paths. Initialize private preference revision only in the supported fresh lifecycle. | Prove migration-only and seeded success after reopen. Never activate a restored store by inferring freshness from copied content. |
| TD-01.02 | Transaction integrity | Bind activation to original connection and transaction. Isolate nested console results and command options. | Inject failures at seed and activation. Show rollback, untouched alternate target, bounded WAL interleaving and same-process recovery. |
| TD-01.03 | Backup and upgrades | Trace backup, restore and schema upgrade on disposable representative copies. Include ownership and sidecar handling. | Reopen the restored copy, compare user records, foreign keys and history. Exercise interrupted recovery without overwriting source. |

## TD-02 · Reference catalogue and provenance

**Owner:** Data engineer and frontend writer. **Prerequisites:** 01.

A Trainer can identify the right Global records offline.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-02.01 | Trainees | Implement or verify FR-A 1–7 and 11 through roster, profile, aliases, card variants and portrait selection. | US-1 and US-7. Exercise EN/JP search, Global filtering, unknown dates, timezone boundaries and unavailable images. |
| TD-02.02 | Supports and effects | Trace FR-A 8–9 through reference cards, effects and comparison. Compute scenario links at read time. | Check two scenarios on the same card, missing effects, stable IDs and no invented ownership or stored scenario link. |
| TD-02.03 | Skills and goals | Trace FR-D and A-10 through lookup, autocomplete and trainee goals. | Verify normalized aliases, unavailable skills, correct trainee objectives and an empty result with a recovery route. |

## TD-03 · Acquisition, matching and review

**Owner:** Pipeline owner and independent data reviewer. **Prerequisites:** 01,02.

Trusted reference updates preserve manual decisions and work offline.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-03.01 | Acquisition | Use declared adapters with faked local HTTP and captured synthetic fixtures. Trace fetch, locking, snapshot, parse and persistence. | US-2. Show same-source exclusion, provenance, bounded retry, invalid-document refusal and last-known-good reads offline. |
| TD-03.02 | Review queue | Route Exact/Alias through approved matching and Fuzzy/None to explicit review. Confirm, alias and reject independently. | US-5 and US-8. Re-fetch after correction and prove manual rows survive. Refuse ambiguous promotion and duplicate writes. |
| TD-03.03 | Catalogue integrity | Check complete documents, grain and ID requirements, duplicate equality and conflicting records. Close cycle state after failure. | Use mixed valid/invalid data and cross-cycle replay. Prove atomic refusal and isolate sibling parser coverage from the character pilot. |
| TD-03.04 | Operational policy | Resolve source rights, retention, new IDs, checkpoint design, cooldown, revocation, byte ceilings and raw/parsed counts against approved decisions. | Exercise policy boundaries with fakes. No invented thresholds, live calls, migration or scheduling until explicitly authorised. |

## TD-04 · Run lifecycle and training history

**Owner:** Laravel and training-domain writers. **Prerequisites:** 01,02.

A Trainer can start, maintain and revisit a complete run.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-04.01 | Run setup | Trace trainee selection, scenario, optional targets and independent training through validation and persistence. | US-3. Create seeded and scenario-free examples, revisit cockpit and reload. Abort invalid input without a partial run. |
| TD-04.02 | Turn history | Record stats, SP and turns, including supported edits, corrections and deletion guards. Apply the correct ceiling precedence. | Reject duplicate current turns and values above the active ceiling. Verify exact boundary, no SP stat ceiling and durable ordering. |
| TD-04.03 | Skills and deck | Trace planned/acquired/skipped skill state and six deck positions through writes and rereads. | US-4 and US-12. Reject duplicate positions, preserve unknown values and prove per-run isolation after restart. |

## TD-05 · Scenarios, racing and decisions

**Owner:** Scenario specialist and independent QA. **Prerequisites:** 04.

A Trainer can navigate actual constraints without fabricated predictions.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-05.01 | Schedule | Resolve goals, scenario slots, race entries, fan, maiden and grade gates from authoritative data. | US-10. Test required and optional entries, missing references, gate boundaries and imported-run fallback under its ruling. |
| TD-05.02 | Scenario journeys | Inventory every supported scenario from the approved catalogue. Exercise each applicable entry, cap, event and exit including Unity Cup roster. | Compare saved roster and transitions after refresh. Unsupported data remains visibly unknown. Never extrapolate one scenario to all. |
| TD-05.03 | Advisor | Trace FR-F build targets, entered choices, deficits and recommendation reasons. Preserve Trainer control. | US-13 and US-14. Verify reasons against inputs, ties, missing values and refusal of invalid targets. Advice alone performs no write. |
| TD-05.04 | Event decisions | Exercise validation, lost replies, recovery navigation, training detail and timeline across a real run. | Demonstrate no double entry after uncertainty, visible recovery, correct run link, preserved values and keyboard focus. |

## TD-06 · Inheritance, veterans and portability

**Owner:** Domain and persistence reviewers. **Prerequisites:** 04,05.

Run history is reusable and portable without predicting inheritance.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-06.01 | Veterans | Create a veteran from a completed run. Reopen, filter by recorded attributes and verify the original reference. | US-15. Reject ineligible creation. Verify search and parent selection with zero, one and two supported references. |
| TD-06.02 | Legacy and inheritance | Trace selection, preview, assignment return and observed event recording. Separate observed data from collapsed milestones. | Verify correct focus and link scope, D04 lost-reply recovery and both D07 cases. No affinity or outcome calculation. |
| TD-06.03 | Portability | Exercise CSV and JSON export plus established supported imports. Preserve encoding, identities, unknowns and time interpretation. | US-6. Verify output using independent parsing, supported round-trip fields, malformed input refusal and original record preservation. |
| TD-06.04 | Local API | Preserve FR-E read-only v1 resources under the P2 contract. Compare documented schema with actual payloads. | US-9. Check pagination, filters, unknown IDs and private-field exclusion. No write endpoint or public listener. |

## TD-07 · Preferences, interaction and accessibility

**Owner:** Frontend writer and independent UI reviewer. **Prerequisites:** 01,04; journey checks after 05–06.

Predictable accessible interactions across browser and desktop.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-07.01 | Appearance | Trace theme, accent-only changes, clear, system preference and reload through the actual save guard. | US-11. Verify persistence after restart, correct revision advancement, stale and missing token refusal and semantic colour independence. |
| TD-07.02 | Interaction states | Trace initial load, refresh, empty, filtered-empty, loading termination, offline, error, retry and navigation restoration on every affected view. | Test keyboard order, focus return, live announcements, zoom, narrow viewport, reduced motion, contrast and distinct recovery actions. |
| TD-07.03 | Target sizes | Inspect nested disclosures, scoped controls, links and ordinary controls against DESIGN.md. Exercise actual visible targets. | Observe nonempty compact coverage where intended, approved 24px exception only, 44px ordinary floor and actual axe assertions. Record manual gaps. |
| TD-07.04 | MWG and UI SDK pilot | Compare native HTML and current picker with a reviewed Vue adapter. Contain a justified improvement in one real consumer. | Require before/after evidence, version provenance, real import and no double handling. Test IME, arrows, Enter, Tab, Escape, disabled/empty and one commit. Dismissal must not commit accidentally. |

## TD-08 · Reliability, performance and automation

**Owner:** Infrastructure, security and QA. **Prerequisites:** 00 onward; close after affected surfaces.

Reliable gates detect defects on the right candidate.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-08.01 | Performance | Trace queries, payloads, bundle loading, navigation, obsolete requests, resource disposal and CPU use. Run quiet-box measurements. | Compare fixed workloads to binding budgets. Show cache and cold conditions separately, detect N+1 and no page-triggered background processing. |
| TD-08.02 | Dependencies and CI | Pin PHP/Node toolchains and locks. Trace C20–C23, gate scripts, CI triggers, hosted ref, Linux and Windows jobs. | Challenge failure propagation, missing checks, stale revisions and job skips. Verify Node 24 and Linux F1 on real matching environments. Enforcement remains separately controlled. |
| TD-08.03 | Regression quality | Map known issues to deterministic negative cases, including existing P0/S1, U1/U2/U7, D-08I-3 and applicable accessibility work. | Preserve first failures and expected case inventories. Verify fixes under original conditions, count skips explicitly and retain unmatched obligations. |

## TD-09 · Independent qualification and integration

**Owner:** Independent acceptance and integration owner. **Prerequisites:** 01–08 applicable gates.

A single combined candidate satisfies its own acceptance criteria.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-09.01 | Focused browser gate | Reconcile MF-08K, G3, H4 and G294 evidence. Freeze the five-spec workload under its approved grant. | Show all 72 passes on one candidate with verified teardown and independent verdict. Retain remaining Gate 294 obligations independently. |
| TD-09.02 | Combination | When expressly authorised, freeze the integration base, compare cumulative diffs and adopt each accepted hunk once. | Protect dynamic N6.1, exclude duplicate conflicting hunks, include U3 once. Review changes against the new tree. Never aggregate component passes into a combined pass. |
| TD-09.03 | Full regression | Run required full suites and gates on the settled tree, including seeded US-1 to US-3, faked fetch, browser, desktop prerequisites and nonfunctional checks. | Publish exact counts and exceptions in evidence only. No silent exclusions, stale builds or inherited green status. Verify scope of each hold. |

## TD-10 · Native Windows acceptance and release

**Owner:** Desktop QA, release owner. **Prerequisites:** 09.

An identifiable installable artifact operates locally and is recoverable.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-10.01 | Windows build | Verify NativePHP runtime, packaging configuration, bundle, paths, isolated application storage and expected provenance. | Record source-to-artifact hashes and native launch. A web browser pass cannot establish desktop compatibility. |
| TD-10.02 | Installer and recovery | Use disposable clean-install and upgrade profiles. Exercise offline startup, preference and run persistence, restart, shutdown and rollback. | Verify original profile remains untouched. Record logs, recovery proof, packaged accessibility and failures across supported platforms. |
| TD-10.03 | Release decision | Reconcile versions, changelog, ADRs, signatures, audit results and every owner hold against the actual candidate. | Separate qualified, approved, tagged and distributed states. No tag, push, installer distribution or operational activation without the relevant authority. |

## TD-11 · Maintenance and separately approved extensions

**Owner:** Owner and designated maintainers. **Prerequisites:** 10 or approved independent boundary.

Existing guarantees survive future work.

| ID | Slice | Work and contract | Decisive check |
|---|---|---|---|
| TD-11.01 | Maintenance | Map new defects and dependencies to existing IDs. Reproduce, correct, verify and record affected consumers. | Demonstrate regression protection on the current release line. Roll back only owned changes under the approved recovery procedure. |
| TD-11.02 | Deferred decisions | Reconcile post-tag provenance, review queues, ADR gaps, artwork rights, API stability and open product questions. | Keep extensions conditional. Record explicit approvals and verified effects before turning a proposed capability into product scope. |

## Quality bar and evidence

| Gate | Minimum proof, subject to current stricter governance |
|---|---|
| C-1 | Full Pest pass plus a regression test for each behaviour change. Validate test discovery and required browser journeys independently. |
| C-2 | PHPStan with Larastan level 6, zero errors. |
| C-3 | Pint check clean, no unrelated autoformatting. |
| C-4 | Lore gate with every candidate hit adjudicated under repository policy. |
| C-5 | Fresh SQLite migration and real seeding, working down paths and recovery on disposable fixtures. |
| C-6 | Catalogue index under 200 ms at approximately 1,000 trainees and 2,000 skills. Record workload, machine, timings and applicable additional budgets. |
| C-7 | Every affected view demonstrates empty, loading or refresh, error and recovery states in addition to success. |
| C-8 | Approved dependencies only. Verify Composer and npm audit results for critical and high findings. |
| C-9 | Strict TypeScript zero errors including Vue templates with the actual application configuration. |

Use the live gate registry for commands, order and scope. Verify installed versions before using php artisan test --compact, Pint test mode, PHPStan, npm run typecheck, lint:ui, test:mjs, test:ime, build, test:a11y and test:browser. Use required documentation, ADR, lore, accessibility, dependency, native and installer gates as applicable. These names are lookup aids, not a batch command or grant. Preserve the required independent roles, holds and grant limits. A checker exit alone cannot establish path coverage.

## Existing workstream joins

- MF-08K and MF-G294 map to TD-05 through TD-09. Reconcile G3 inheritance 12, training detail 16, legacy 12, preferences 25 and Unity Cup 7. Preserve D04, D07, C2, U3 and N6.1 semantics. Reconcile H4, Batch 02, D-08I-3, U1/U2/U7 and the remaining Gate 294 stages. Separate targeted reproduction from adoption.
- MF-AU maps to TD-02 and TD-03. Resolve G-01 through G-08, source rights and retention, new IDs, correction policy, checkpoints, product scope and pilot authority. Keep source inspection distinct from runtime evidence. Policy approval does not establish a provider licence.
- MF-B06 maps to TD-08. Separate enforcement, compatibility, publication and rollback. An isolated patch may be locally verified while publication is held.
- MF-JOIN and MF-REL map to TD-09 and TD-10. Recheck pending holds, including Hold 234, against the actual register. No candidate may accept itself.

## Completion decision

Use a separate evidence row per stable ID with source revision, owner, precondition, action, expected and observed result, candidate and evaluator hashes, status, receipt, reviewer, blocker and next trigger. A release statement requires all applicable mandatory evidence on the integrated candidate. Unobserved paths remain open. Archive prior receipts rather than updating this document.
