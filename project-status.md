# TrainerDesk — Project Status

## 2026-12-14 05:37 MYT — v3.0.0 NOT QUALIFIED

**No frozen candidate.** This snapshot supersedes earlier current-state labels below, including any
“CURRENT” recovery section. Earlier measurements remain historical. The primary checkout's
[roadmap, Category 3](docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md) owns ordering and assignments
(working blob `341f6aed`). The [qualification plan](docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md)
defines the evidence required. This is a status record only.

### Local source and integration

- Primary checkout `feat/payload-panel-gate-20261212` at `bd5f63d6c24c66e25ac41d280edfbe204c9efc6a`,
  tree `c81c712a0e3b36b0dbd80ef1c421f36fb9f1667c`, is 14 commits ahead of local `master`
  (`e8716dc9`). Cached `origin/feat/payload-panel-gate-20261212` points to `e8716dc9` and cached
  `origin/master` to `70d44337`. Live remote refs and publication were not checked. The tree excludes
  local overlays, including the primary status file (`e85289fa` in HEAD and index, `9d9f048e` on disk).
- Local history includes the race strip and its regression source (`5e5003da`, `41ac7f4a`), skill-fit
  explanations (`e2c4fe3c`), packaging script correction (`eb95eb1b`), profile and snapshot coverage
  (`bc5313eb`, `429a8cdb`) and shared active career count typing (`bd5f63d6`).
  Imported-turn, scenario selector and roster test files at `91af5899`, `870f1d6c` and `55da274d`
  match specialist blobs from `c13b1b8d`, `9cf79d09` and `b84328b5` respectively. Do not replay
  identical proposals. These are source comparisons, with no execution or rendered acceptance here.
- Separate worktree evidence includes Docs `fix/run-race-strip-a11y-20261212` through `2213bd8c`
  (screen spec `09f9aaa8`), `fix/skillsplanner-backend-quotes` at `f0d40e16` (inventory test
  `94411d96`) and `td-impl-cross-layer-20261210` at `3f2f34d7` (layout `fbed6172`). Their exact
  blobs differ from the integration tree. Main alone reconciles the remaining hunks. Preserve
  `b3d2b402` and the expanded payload on hold. The owner’s worktree retirement freeze remains in force.

### Remaining evidence

- **A1 / PF.** Reconcile included and excluded overlays, owners and evaluator identities before
  freezing a reproducible tree. The roadmap records preflight at 3,417 ms against a 500 ms limit.
  A qualifying candidate measurement is outstanding.
- **A2.** Restoration via `57faa9de` and `b9a714f2` is accepted. Original Task #12 reset provenance
  and recovery equivalence require separate evidence. Audit identified both `0f58aefb` and
  `4039b1ac` as merge bases of the parents of `23581aa2`. Tree differences alone cannot establish
  the resolution method or intent. Check #8 remains a separate open P0 incident requiring owner-led
  offline preservation, cause and non-recurrence evidence under Hold #234.
- **B1 OPEN 0/8.** Model B is selected. Operational containment still needs an approved disposable
  synthetic boundary, independent witness, positive operator control and all eight attributable
  allow/refuse outcomes across parent and child processes. The 13 December guard review covers
  application logic only. **B2** needs private browser identity and wrong-target rejection before
  mutation under Gate #294. **B3** needs candidate Check #6 fixture and provenance evidence.
  **B4** awaits A2, B1–B3 and D1 before reconciling all eight checks.
- **C0–C2.** Advisor route, panel, fallback and revision parity need candidate evidence. Windows
  verifier prerequisites need an attributable fast-gate result. Career and appearance still need
  isolated rendering, accessibility and persistence checks on a fresh bundle.
- **C3 / Slice 1 HOLD.** The 13 December corroboration covers `0fcce874`. Registration and Composer
  wiring (`5c6b7319`, `5846627e`) do not close independent execution and whole-C3 review. Verify
  acquisition pricing, effective-turn balances, placement and Unity Cup roster, rank, slots and
  preseason persistence together. **C4** awaits the owner’s Advisor off-state or separate observation
  decision. **C5** needs Trackblazer W-1/W-2 rendering and Grand Concert/URA control evidence.
- **GM1.** Grandmasters entry and matrix pins landed at `e8716dc9`. Duplicate configuration proposals
  need no second implementation. Global race-slot evidence, owner-approved seeding and rendered
  scenario coverage remain separate. JP material cannot establish Global applicability.
- **D1–D3.** Attribute failure clusters before reruns. The earlier unattributable Pest report cannot
  clear D2. After containment and Gate #294, require full Pest results with failures, skips and
  warnings accounted for, then serial Playwright on the same frozen tree with B2, private port,
  disposable database and fresh bundle. **D4** needs a clean lockfile install, migration, seed and
  artwork-present/absent checks. **D5** needs the quality matrix, dependency findings and disposition,
  version and changelog reconciliation.
- **E1 HOLD.** No package acceptance. A private qualifying Windows environment and approved package
  sequence must produce identified installer and executable artifacts, checksums, signature and key
  provenance, artwork disposition, installation, readiness, save/read-back, restart, containment,
  cleanup and independent review. **E2** requires B4, D2–D5 and E1 receipts tied to the exact release
  commit, rollback evidence, Hold #234 disposition and explicit owner approval for tag, push and publication.

**Next safe work.** Main can compare outstanding source hunks and preserve the primary overlay.
Reviewers can prepare independent synthetic expectations while runtime gates remain closed.
This update used local Git and document checks only. No runtime, database, CI or package run occurred.

## 2026-12-10 canonical status recovery (TD-STATUS-CANONICAL-20261210) — CURRENT

**Status date:** 2026-12-10 (MYT). **Provenance:** MEASURED this pass by direct `git` commands in the primary checkout and by object reads, not relayed from a document. No database access, no test or build execution, no runtime probe.
**Authority:** this section is the current-state record. The 2026-11-28 header, the §3 rows and the 2026-11-26 checkpoint above are retained as history. Where they conflict with this section, this section governs; the older text is marked SUPERSEDED in S10 rather than rewritten.

### S1. Repository identity (MEASURED)

| Item | Value |
|---|---|
| Local `master` HEAD | `e8716dc9b0b3ec5435f716dad24e72d23f4bb909` (MEASURED by command 2026-12-12 after the Grandmasters integration; primary checkout is on `feat/payload-panel-gate-20261212`, which resolves to the same commit as `master`; **no frozen candidate**) |
| Local `master` tree | `da69424ac808123e7bde48135317d8d7d5b92ffb` |
| `origin/master` | `70d44337659e0f27e5fe66bf9e26121c20221dc6` — unchanged |
| Divergence | **15 ahead / 0 behind** (`git rev-list --left-right --count origin/master...HEAD`, measured 2026-12-12) |
| Worktrees | **41** registered |
| Local branches | **132** heads |
| Remote-tracking refs | **59** |
| Stashes | **17** |
| Dirty entries | **41** in primary checkout (MEASURED 2026-12-12); preserved, not reset or cleaned |

**Known-stale `e473ac51…` references (recorded 2026-12-11).** Remaining occurrences are historical commit/patch identities, not current HEAD: the S1 commit list, C3 allocation and contract evidence, the S7 Frontend/Backend rows, the S9 Frontend row, and the 2026-12-10 reconciliation checkpoint. Read them as history; do not take `e473ac51…` or tree `ca89433e…` as current. Current local `master` is `e8716dc9…` / tree `da69424a…`, 15 ahead.

Eight local commits are unpublished beyond `70d44337`; oldest first:

| Commit | Subject |
|---|---|
| `18889bbb457b17fb7ae714a5ff697811015675e9` | chore(mcp): integrate accepted Boost capability exclusions |
| `25c00ca71f071e69510f2d66ffc489f590068527` | chore(mcp): correct 18889bbb - restore unrelated QwenWork rows |
| `91a051488ad2d21b681f28b0511899434b6ab664` | docs(boost): correct comment - tinker outside this file, narrowing not containment |
| `73a2269d52af30f80fb5fbf214121b59bda36c06` | integrate accepted lint evaluator (tree 762d) |
| `e473ac511d59d469033df0cf78e2573ba7ff1a08` | fix: refuse unknown acquisition skill cost |
| `fad67ee8dd0f10e743a8eb12ff720433baec8099` | apply accepted CSS substitutions (source-level acceptance) |
| `e64f0a154adc886c3feb9caf4e2c093e9b1a1284` | apply accepted SkillsPlanner pricing fix (source-level acceptance) |
| `e8baeb4431c59f02c7689bbf03f10f5886132d9a` | test: cover Unity Cup roster and preseason boundaries |

### S2. Five states kept distinct

These do not collapse into one another. A change moves rightward only with the named evidence.

| State | Meaning | Current evidence |
|---|---|---|
| IMPLEMENTED | code exists at a ref | `85521716`, `18ae031f`, `6f8e9395`, `d248cee8`, `7196ce41`, `d528f0b7` exist on local `master` |
| VERIFIED | a producer run proves it | Producer receipts only (e.g. BE-R09 11 passed / 64 assertions). Nothing was re-run this pass |
| INDEPENDENTLY ACCEPTED | a separate reviewer accepted it | Both Pint corrections ACCEPTED; `9bbaebaa` ACCEPTED by Audit; `18ae031f` is **ACCEPT-bounded-with-corrections**, not plain accepted (S3) |
| INTEGRATED | in the canonical master line | yes for the eight commits above, on local `master` |
| PUBLISHED | pushed to `origin` | **no** for the current eight unpublished local commits; `origin/master` is `70d44337…` |

RELEASE-QUALIFIED is a further state and is not reached (S6).

### S3. Corrections owed to `18ae031f` (ACCEPT-bounded, not plain accepted)

Audit reviewed `18ae031f` and returned ACCEPT (bounded) with three corrections. C1 and C2 were re-verified this pass; C3 is recorded from the review because the overstatement is in the commit message, which cannot be edited.

| # | Defect | Verified how | Correction |
|---|---|---|---|
| C1 | The KI-176 qualifier cites `SkillsPlannerController.php:592-593` for both `id` and `in_pool` | `git grep -n`: `'id' => $skill?->id` at **:568**; `'in_pool' => $inPool` at **:592** | Cite :568 and :592 separately. The substance (independent fields) is correct; the span is not |
| C2 | The MAINTENANCE marker points at a contract section that exists only at `9bbaebaa:339` | `git merge-base --is-ancestor 9bbaebaa master` → exit **1** | Mark the reference `pending 9bbaebaa` until the delivery lands |
| C3 | The SLICE-RECORDS BE-R09 entry is grouped as an 'independently accepted documentation correction' | The entry's own text says 'Hermes gate retained, outstanding' | Qualify it as a producer record, not independent acceptance |

**Publication status of these defects (MEASURED):** none is at `origin/master`. At `80222342`, `git grep` finds neither the KI-176 qualifier, nor the MAINTENANCE marker, nor BE-R09 (exit 1 for each). They exist only in the unpublished local commits.

### S4. N3.27 and N3.32 — implemented, not release-verified

| Item | State | Evidence |
|---|---|---|
| N3.27 draft upstream-change notice | implemented on local `master` | `ScenarioSelectController.php:119` flashes the scenario-changed notice. The owner has since ruled the warning must be a **durable marker at step 3** that survives navigation and clears only on a successful save, so the flash is a ruled-against design and `SCREEN_SPEC.md` is inaccurate, not merely incomplete |
| N3.32 snapshot setup position readout | implemented on local `master` via `85521716` | `Career/Snapshot/Setup.vue:149` reads `props.position_labels[...]`; `:55` declares the prop type. It did not exist at `80222342`, which is why `SCREEN_SPEC.md` does not describe it |

`SCREEN_SPEC.md` is **not** updated: specifications follow accepted implementation, and neither row is accepted yet.

### S5. Contribution families, preserved status documents, unresolved requirements

| Family | State |
|---|---|
| Backend history | 22 unique commits not on `master`; `ListItemParentageTest` CLOSED, not to be redone |
| Docs branch | Documentation only; eight-conflict merge table plus DP-4/DP-5; DP-5 census ratchet open, A+C recommended |
| PR28 / OD09 / appearance delivery | Preserved; major elements verified present in `master`; per-path residuals unadjudicated |
| NativePHP packaging subsystem | Absent from `master`; HOLD for owner ruling |
| Cloud refs | `d248cee8` adds the cloud setup script; cloud deployment remains out of scope |

**Project-status variants (CORRECTED: not MISSING).** `project-status_051226.md` and `project-status_071226.md` are absent from the current root but preserved in commit `6d01def0`, reachable through `backup/master-20261209` and `backup/master-uncommitted-20261209`. Blob identities read this pass:

| Object | Blob | Lines / bytes | Role |
|---|---|---|---|
| `6d01def0:project-status_051226.md` | `f7f4d654ce2852d4594c5ede867c8f903b0d4f36` | 230 / 34,710 | December 5 consolidated status |
| `6d01def0:project-status_071226.md` | `f62fab6dd9edf4e4e76f97027ec9bebd55b8b708` | 479 / 158,876 | Self-dated 2026-12-01; the longer cumulative document. `project-status - 021226.md` has the SAME blob and is not a separate document |
| `c4a089d1:project-status.md` | `f11f9a8ea2de6fb943214c86fc6f9c70ee761d0f` | 473 / 135,370 | pr28-integrated variant |
| `6353d2ee:project-status.md` | `4282f6038f7559d175b37239a0a026b35acf24d0` | 469 / 133,911 | OD09 integration variant |
| `57be6b88:project-status.md` | `a8eada4a152cea81f094bd3f00e84f2673dd818e` | 489 / 135,300 | baseline-pr29 variant |
| `5804ecac:project-status.md` | `3cbcae323cef96ff6401909c56d2123436189ccc` | 214 / 47,051 | `docs` branch variant |

The four branch variants are four genuinely distinct documents, not duplicates. Baseline hierarchy applied: December 5 for the newer historical status, the December 1 document for cumulative requirements and owner decisions, and this section's measured December 6–10 evidence for current dispositions.

**Causation discipline.** No prior incident is assumed to have caused the staleness of this document or any missing implementation, and none is asserted here. Where a document of this file's era records an incident, that is a record, not an attribution.

Unresolved requirements: KI-176 (cause unproven), DP-5 (census ratchet), DP-4 (delivery-only operating-model copy), #1356 (duplicate dispositions), the `eva01` classification, and the hosted Windows CI finding.

### S6. Qualification status A1–E2 and current boundaries

The §9 A1–F3 roadmap remains the dependency order and no slice is newly closed by this pass. A1 **assembly baseline** is `fd1c209d6336a49664c27b5c29e39ec5e173a1b5`, tree `14f98b99312c78852e30d6117e6e75ae580f5a5f`, in clean worktree `.worktrees/candidate-80222342-20261209`; it predates the five accepted integrations and is **not a frozen release candidate**. Primary `master` `e8baeb4431c59f02c7689bbf03f10f5886132d9a` is the current checkout and contains those integrations. **No frozen candidate exists.**

**Implementation on master is not frozen-candidate qualification.** Accepted implementation integrated on local `master`: `73a2269d` lint evaluator, `e473ac51` acquisition budget-refusal fix, `fad67ee8` CSS substitutions, `e64f0a15` SkillsPlanner pricing fix, and `e8baeb44` Unity Cup test coverage. Qualification of a frozen candidate: **none**. No frozen candidate exists; no rendered or browser verification has run; preflight latency is **FAILED** at 3417 ms against the retained 500 ms ceiling; containment is unproven. Release remains **NOT QUALIFIED**.

### S6a. Qualification boundaries as last carried

_Qualification state carried forward, 2026-12-10: NOT QUALIFIED. P0, S1, Hold #234 and gate #294 intact. Preflight latency FAILED at 3417 ms against the 500 ms ceiling. D2 UNAUTHORISED. B1: 4 of 8 attested (owner-attested this pass), still recorded as 0/8 until all eight are attested. The table below is the state at the earlier measurement and was not re-derived; only the B1 line is annotated._

| Boundary | Current |
|---|---|
| P0, S1, Hold #234, gate #294 | **all active** |
| B1 containment | **0/8** recorded; **4/8 attested** (2026-12-10, owner). All eight must be attested before the figure moves |
| D2 | **unauthorised** |
| Preflight latency | **FAILED** — 3417 ms against a **retained 500 ms** ceiling. The 15000→120000 edit does not affect the measured check and stays an unratified hypothesis, not a fix |
| Hosted Windows gate | **OPEN** |
| Release qualification | **NOT QUALIFIED** |
| MCP enforcement | **NOT ESTABLISHED; host containment unproven.** Accepted deployment evidence records **eight** server tools after the ten registered tools minus `DatabaseQuery` and `RecordRule` excluded (`config/boost.php`, integrated by `18889bbb`/`25c00ca7`, comment corrected `91a05148`). The historical live-Hermes observation recorded **nine** exposed tools including `database-query`; retain it as history, not as current host-state proof. Neither count establishes host containment: long-lived `boost:mcp` processes cache their registry until reconnection, deployment remains UNVERIFIED, and **four unrestricted registration paths remain open**. Tracked `.mcp.json` at HEAD is baseline `660adafa` with no `includeTools`; the working-tree eight-tool allowlist `19e5b1cd` is uncommitted, contains absolute paths, and must not be committed. No allowlist may be committed before Audit answers the proposal's four questions |

### S6b. Current active allocations (existing IDs only)

The single current execution queue — owner, next action and dependency per slice, GM1 included — is the **Category 3 table** in `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md`. The Requirement Progress table and the allocation blocks below are its execution-evidence ledger and must move with it, never independently. Section 9 is its dependency crosswalk. No second plan or roadmap is created here.

**A1 — baseline measurement and frozen-candidate separation.**
- Owner: Main owns integration and candidate assembly; Coordinator performs read-only allocation and reconciliation only.
- Next action: keep the five accepted integrations on `master` separate from frozen-candidate qualification. Do not freeze or call `fd1c209d…` a release candidate; no frozen candidate exists. Freeze only after preflight, containment and rendered/browser conditions qualify, none of which is available.
- Dependency: none for measurement; qualification depends on preflight, containment, rendered/browser evidence and Gate #294.
- Allocation: `.worktrees/candidate-80222342-20261209`, branch `candidate/td-v300-20261209`, `fd1c209d…`, tree `14f98b99…`, **clean; assembly baseline only, not frozen; predates all five accepted integrations**. Primary `master` is dirty with 41 entries and remains untouched; current `master` `e8baeb44…` contains the five integrations.

**C2 — geometry ownership and accepted substitutions.**
- Owner: Frontend geometry owner for three shared substitutions; Frontend acceptance owner for lint evaluator and the unique risk-token substitution. No implementation reopening.
- Next action: do not reapply accepted work. Shared CSS substitutions are integrated at `fad67ee8`; lint evaluator, its test and baseline at `73a2269d`. Reconcile the geometry worktree, whose CSS differs from `master` by one line (`color:#fff` where `master` has `var(--color-on-risk)`), and drop it rather than integrating it. The acceptance worktree's CSS, lint test, evaluator and baseline blobs are byte-identical to `master`; drop those duplicates too.
- Dependency: A1 baseline measurement; rendered acceptance remains unavailable under Gate #294 and no frozen candidate exists.
- Allocation: authoritative geometry worktree `.worktrees/geometry-token-align-20261211`, branch `feat/geometry-token-alignment-20261211`, HEAD `91a05148…`, **dirty** (`resources/css/app.css`, untracked `.geometry-corrections.patch`). Secondary `.worktrees/fe-acceptance-20261211`, branch `feat/effective-turn-acceptance-20261211`, HEAD `91a05148…`, **dirty** but its CSS, lint evaluator, baseline and test blobs are byte-identical to `master`; it owns no unintegrated lint or unique-token content.

**C3 — SkillsPlanner acquisition eligibility and pricing parity: REOPENED — OPEN / NOT SATISFIED (blocking); Unity Cup feature-test coverage integrated.**
- Quoted defect: “Candidate `resources/js/pages/Career/SkillsPlanner.vue` converts an unknown row price from `null` to `0`, while candidate server code preserves nullable cost. Selected-plan totals can therefore represent an unpriced row as free.”
- Owner sequence: Backend owns the quotation contract and Backend-side acquisition-budget refusal implementation; Frontend owns client-parity work; Main owns integration; Coordinator routes only. Audit is independent reviewer.
- Next action: Frontend drops the three byte-identical duplicate files in `.worktrees/skillsplanner-20261210`; no Backend path is dirty and no reapplication is allowed. Audit reviews only remaining whole-C3 acceptance; Main keeps the accepted implementation on `master` and does not claim a frozen candidate. C3 stays blocking on SkillsPlanner; Unity Cup is feature-test level only, with no rendered or browser verification.
- Dependency: A1 baseline measurement. Budget-refusal fix `e473ac51`; client pricing fix `e64f0a15`; Unity Cup coverage `e8baeb44`. Source integration is implementation on `master`, not whole-C3 acceptance or frozen-candidate qualification. No frozen candidate exists; Gate #294 keeps rendered/browser acceptance unavailable.
- Allocation: Backend path `.worktrees/backend-skillsplanner-contract-20261210`, branch `feat/backend-skillsplanner-contract-20261210`, HEAD `b8facd17…` / tree `1f6d9ceb…`, **clean** — same change as `e473ac51` (patch-id `7663c2a50e699c519318889fed1fdd87901fc76c`, same subject and author date `2026-12-11 06:15:18 +0800`); not a separate C3-be artefact. `e473ac51` is the integrated artefact; `b8facd17` is its side-branch duplicate. commit `fix: refuse unknown acquisition skill cost` changes only `app/Services/Career/RunSkillInventory.php` and `tests/Feature/RunSkillInventoryTest.php`. The budget-refusal patch is integrated at `e473ac51…`; the accepted client pricing source is integrated at `e64f0a15…` (Vue and two tests); Unity Cup coverage is integrated at `e8baeb44…` (two test files). All are contained in `e8baeb44…` / tree `c335250d…`. Contract artifact is published in the untracked agent scratch directory as `SKILLSPLANNER-CONTRACT-20261210`; it is a working file, not a tracked repository citation. Frontend path `.worktrees/skillsplanner-20261210`, branch `feat/skillsplanner-plan-costs`, HEAD `8911c42c…`, tree `8a53b24a…`, 13 commits behind `master` with 3 unique commits, **dirty** in exactly three paths: `resources/js/pages/Career/SkillsPlanner.vue`, `tests/Feature/CareerSkillsPlannerSpendParityTest.php`, and `tests/Unit/CareerSkillsPlannerQuoteConsumptionTest.php`. All five compared paths, including the Backend service and test, are byte-identical to `master` HEAD, so no Frontend code is unintegrated. Preserve as evidence only; drop the duplicates. No Frontend producer test receipt or whole-C3 independent acceptance exists.
- Contract evidence: the Backend quotation contract is published and accepted; independent verifier PASS applies to shared prerequisite charged once, owned prerequisites excluded, owned required skill excluded, unknown required charge making whole-plan total `null`, and known zero remaining `0`. Contract acceptance is not product implementation acceptance. Direct inspection of Backend commit `e473ac51` (side-branch duplicate `b8facd17…`, patch-id `7663c2a50e699c519318889fed1fdd87901fc76c`, same subject and author date) confirms refusal of every `null` acquisition cost, numeric-only spend, unknown-cost refusal and known-zero acceptance. Producer receipt reports focused 2 passed / 3 assertions, related 65 passed / 674 assertions, scoped Pint PASS, configured PHPStan PASS, and `git show --check` PASS. `e473ac51` integrated C3-be artefact; `b8facd17` its byte-identical side-branch duplicate, not a second producer artefact. Client pricing and Unity Cup coverage are source-level integrations at `e64f0a15…` and `e8baeb44…`; the recorded Unity Cup run is 27 passed / 123 assertions / exit 0, feature-test only. Runtime reachability was not proven; no DB, runtime, browser, full-suite or rendered result is claimed.
- Reasoning error to avoid repeating: “Props are consumed and no TODOs exist” proves consumption and completeness markers, **not arithmetic parity**. Server whole-plan quotation and client row/total behavior are distinct claims; correctness of one does not prove correctness of the other. Missing price remains absence/refusal, never zero; numeric zero is valid only for a known zero cost.
- Reasoning error recorded 2026-12-11: treating source inspection plus a user-reported run as verification. Source presence and reported results are not behavioural evidence; only executed tests count, and feature-test level is not rendered or browser acceptance.
- Reopened 2026-12-12 — OPEN stands. Category 1 `C3-fe` records a source-level accepted commit, not a closed slice: no Frontend producer test receipt, no independent whole-C3 acceptance, no rendered/browser evidence, Gate #294 still closed.
- One implementation owner per deliverable: Backend `C3-be` (accepted), Frontend `C3-fe` (source-accepted), Backend `C3-uc` (two feature tests only), Frontend for the remaining C3 reconciliation. Main integrates only; Audit reviews independently; Coordinator proposes, Bunny dispatches.
- Duplicate work reconciled, not integrated: `config/scenarios.php` is modified in four worktrees while the entry is already committed as `e8716dc9`; `tests/Feature/GrandmastersScenarioConfigTest.php` is untracked in two places. Reasoning error recorded in the roadmap (2026-12-12, ownership duplication).

### S7. Specialist assignments and execution limits

| Specialist | Assignment | Limit |
|---|---|---|
| Main | Sole integration writer; owns local `master` through `e8baeb44…`, including five accepted integrations; keeps `fd1c209d…` as assembly baseline only | **No frozen candidate exists**; cannot publish; `origin/master` unchanged; qualification not met |
| Audit | Independent review of remaining whole-C3 acceptance and MCP proposal questions; do not reopen accepted implementation | Read-only; no rendered claim |
| Coordinator | Continuity routing register | No implementation authority |
| Infrastructure | A2 successor after Audit passes `9bbaebaa`; reconcile Boost eight-tool narrowing with the historical nine-tool observation | Own worktree only; accepted deployment evidence is capability narrowing, **not host containment**; four registration paths open; no allowlist commit |
| Frontend | Drop byte-identical duplicates from `.worktrees/skillsplanner-20261210` and `.worktrees/fe-acceptance-20261211`; reconcile the one-line geometry CSS delta | No reapplication of accepted CSS, lint or pricing work; no rendered or browser claim; C3 whole-product acceptance pending |
| Frontend (shared controllers) | Three controllers held by Frontend until handoff to Backend (Coordinator #1412 item 8/10; escalation C asks who releases them and when) | Ownership is not mine to rule; recorded as the register states it |
| Fullstack | TECH-013/014 cross-layer positions | No integration authority |
| Backend | C3 quotation contract accepted; budget-refusal implementation integrated at `e473ac51` (same change side-branch duplicate `b8facd17…`, patch-id `7663c2a50e699c519318889fed1fdd87901fc76c`); not from separate source | Implemented and integrated is not whole-C3 acceptance; no further implementation in this correction; no integration authority |
| UX | Register rows 5 PARTIAL / 4 VERIFIED / 2 BLOCKED | Rendered acceptance held by gate #294 |
| Research | Source-level research accepted; C5 open | — |
| Docs | Refresh rows with the five integrated commit identities and preserve the master-versus-qualification split; `KNOWN-ISSUES.md` is contested with Fullstack's PR28 work (Coordinator #1412 item 4) | No DB, runtime or code; documents only; no reopening implementation |

**Execution limit for all specialists:** no rendered or runtime acceptance without independently accepted containment or a named owner exception. Gate #294 is active, so browser verification is not available as evidence today.

### S8. Outstanding owner decisions

1. **#1356** duplicate dispositions and execution authority. Two untracked duplicate copies were removed on 2026-12-10: a duplicate of `docs/research-scratch/DOCUMENTATION-INVENTORY-2026-09-30.md` that sat outside the masters, and `docs/trainee-classification.csv`. The authorising record is mailbox **message 1407** in room `trainerdesk` (2026-12-10T03:02:46Z), a `delegated-authority-decision-record` issued by Bunny as **delegated owner representative** under a standing delegation from the human owner. It is not an authorisation by the owner personally, and the record itself says nothing in it is attributed to the owner personally. It approved the two byte-identical untracked duplicates ONLY, requiring blob identity to be re-verified immediately before removal, literal paths, and the tracked originals untouched. Removal went to the Windows recycle bin through the runtime's trash route, not a permanent delete. The tracked originals under `docs/research-scratch/` are unchanged. DP-4 was not touched and remains SUPERSEDED; any further deletion still needs explicit execution authority, and no ruling authorised a rename, merge or move.
2. **DP-5** census ratchet: repoint citations (A+C) or raise the baseline in both files with a written reason.
3. **DP-4** operating-model copy: root `EXPERT-OPERATING-MODEL.md` remains governing; the `docs/` copy is delivery-branch only and SUPERSEDED as a disposition, its seven authority lines treated as historical evidence with no publication permission imported. A recorded conflict stands: the `docs` branch claims DP-1..DP-4 resolved by evidence, while the Coordinator ledger treats #1356 as pending.
4. **KI-176** wording: qualify or remove the `in_pool` claim.
5. **`eva01`** classification: `SCREEN_SPEC.md:1355` calls it a legacy tile while `:1374`, `:1418` and `Preference.php:64` carry it first-class among four themes.
6. Hermes consent renewal (#1354), environment ratification (#1355), repository visibility, credential incident handling.

### S8a. v3.0.0 scope amendment and open release decisions

The roadmap names **Grandmasters: Legacies Immortal** as the fifth permanent Global scenario target for release-scope planning only. No owner directive authorised that scope. The owner ruled that **v3.0.0 scope stays unchanged**: **Grandmasters and Skill Evolution are deferred**. Work already landed remains evidence, not a v3.0.0 obligation. The roadmap (lines 51–52) includes **Skill Evolution** and excludes **Memory Markers**, while this record previously listed both as under independent assessment. The ruling supersedes the roadmap’s planning wherever it conflicts with the recorded scope. This targeted amendment to the status record does not permit unrestricted feature expansion or relax any release gate. The final v3.0.0 candidate must include and qualify any approved new scope. Release remains **NOT QUALIFIED**.

Grandmasters remains deferred for v3.0.0. The committed `grand_masters` entry in `config/scenarios.php:1418` records `verified_at` as `2026-12-11` and supplies the stat bonuses used by `ScenarioCaps`. Career selection builds a card for each configured scenario and accepts its key. The cockpit configuration enables the shared Career Goals panel, not a dedicated Grandmasters panel. Race entries use the shared scenario-key check to match slots to runs. `ScenarioSlotSeeder` seeds URA Finale and Unity Cup slots only, not Grandmasters slots. These are source findings, not runtime results. `tests/Feature/GrandmastersScenarioConfigTest.php` is untracked and unattributed. The ruling in ADR-0009 and its 2026-12-12 extension settles the Grandmasters seeding approach: reuse `source_key`, add no migration, extend the committed-export and `ScenarioSlotSeeder` architecture, and keep `tier` nullable and source-derived. That ruling does not itself promote unverified export rows or guide-reported mechanics into application data.

### S9. Next executable work per specialist

| Specialist | Next executable |
|---|---|
| Main | Do not publish or freeze. Keep the five accepted integrations on `master` separate from candidate qualification; no frozen candidate exists. Freeze only after preflight, containment and rendered/browser conditions qualify |
| Audit | Answer the four MCP proposal questions; review remaining whole-C3 acceptance. Do not repeat accepted implementation review |
| Infrastructure | A2 successor once `9bbaebaa` passes Audit; reconcile the eight-tool narrowing with the nine-tool history without claiming host containment |
| Frontend | Drop all byte-identical duplicates from `.worktrees/skillsplanner-20261210` (three files) and `.worktrees/fe-acceptance-20261211` (four files); reconcile the one-line geometry CSS delta; do not reapply accepted work |
| Docs | Record the five integrated SHAs and the implementation-versus-qualification split; no implementation or qualification claim |

### S10. Historical checkpoints superseded by S1

| Older claim (retained above) | Superseded by |
|---|---|
| Header line 11: master `cae5068e`, tree `29b15a41`, origin `fd9f3e2e`, 18 ahead / 0 behind, 11 worktrees, 15 stashes | Local master `d248cee8` / tree `133e86ea`; origin `80222342`; **0 ahead / 4 behind**; **35** worktrees; **17** stashes |
| Header line 4 and the §3 Master row: `origin/master` is `fd9f3e2e`; local master `cae5068e` | `origin/master` is `80222342`; local master is `d248cee8` |
| Header line 10 and §2: eleven registered worktrees | **35** registered |
| §3 Docs row: `.worktrees/docs` `7819fcb8`, 18 behind / 4 ahead | Historical; the `docs` branch tip is `5804ecac` per the Coordinator ledger |
| §3 Local worktrees row (2026-11-28 pins) | 35 worktrees; per-worktree pins belong to the A1 ledger, not these |

**S1 is the sole current identity authority.** Historical checkpoints below were true when measured, not authority over what is true now: a later date or lower placement cannot override S1. They supersede one another only for historical reconstruction. No older text was rewritten; it is retained as history.

**Round 2026-12-10, later measurement (supersedes the refresh above).** Local `master` is now `cf12e8f9`, tree `43435827`, with `origin/master` `80222342` and **0 ahead / 7 behind**: `cf12e8f9` is a token-guard comment committed on `d528f0b7`. The earlier figures `d528f0b7` / `fe35890b` / 6 behind, and before that `d248cee8` / `133e86ea` / 4 behind, were each true when measured and are kept above as history. The S1 rows and the commit table carry the current values.

**Inventory refresh (2026-12-10, later measurement).** Re-measured after this section was first written: local `master` `d528f0b7`, tree `fe35890b`; `origin/master` `80222342`; **0 ahead / 6 behind**; **36** worktrees; **126** local heads; **59** remote refs; **17** stashes; **22** dirty entries. These supersede the figures in S1 as first written (`d248cee8` / `133e86ea`, 4 behind, 35 worktrees, 125 heads, 18 dirty). Every superseded figure is retained in S1's rows with the reason stated there.

**Historical checkpoint (2026-12-10; retained, not current).** This checkpoint was measured then: local `master` `e473ac51…`, tree `ca89433e…`; `origin/master` `70d44337…`; **5 ahead / 0 behind**; 41 worktrees; 131 local heads; 59 remote-tracking refs; 17 stashes; 25 dirty primary-checkout entries. Those values are evidence of that state, not authority over S1. The later measured S1 is `e8baeb44…` / tree `c335250d…`, 8 ahead / 0 behind, 132 local heads and 41 dirty entries. `fd1c209d…` / tree `14f98b99…` remains a clean **assembly baseline**, not a frozen qualification candidate. No reset, clean, staging, merge, push, or history mutation was performed for this reconciliation.

### S11. Preserved-source mining (the owner's six objects and four variants)

Every object below was read this pass with `git show <rev>:<path>`. Dispositions are stated per source.

| Source | Blob (measured) | Disposition | What was taken, or why not |
|---|---|---|---|
| `6d01def0:project-status_051226.md` | `f7f4d654`, 230 lines / 34,710 B | **INCORPORATED as the newer historical baseline** | Its §2 A1–C5 roadmap dispositions (A2 partial, B1 blocked 0/8, B2/B3/B4 partial, C0 partial, C1 progress, C2/C3 partial, C4 owner-gated, C5 source-evidence pending) and its §4 status-document revision table, which is the only record of the V01–V20 status sequence and is preserved by not being rewritten. Its Git identities (`8e52247f` master, `fd9f3e2e` origin, 62 ahead) are **superseded** by S1 and were not carried as current |
| `6d01def0:project-status_071226.md` | `f62fab6d`, 479 lines / 158,876 B | **INCORPORATED as the cumulative record** | Self-dated 2026-12-01 despite the 071226 filename. Cumulative requirements and owner decisions: V5.1 B1 v3 conditional acceptance (13/13 entrypoint evaluator at `43cc2533` / tree `99e29256`), the 8-case matrix at 0/8, gate #294 blocking B1/B2/full Pest/Playwright, MariaDB unavailable, the four-identity scratch SQLite model, and the OD-INTEGRATION-08/09 candidate identities. Same blob as `project-status - 021226.md`; reviewed once |
| `c4a089d1:project-status.md` | `f11f9a8e`, 473 lines | **INCORPORATED (one addendum)** | The `2026-12-04 recovery and authority addendum`: master `8e52247f` 62 ahead, C4 tree preservation baseline, S18-E1 contract ratified while W-1/W-2 still need rendered acceptance, in-memory checks authorised but file-backed/browser/clean-install/packaged needing accepted containment, C4 browser 87 failures (85 in the focused run, 84 shared) and one focused run of 38 passes / 469 assertions. Recorded as historical measurement, not as current state |
| `6353d2ee:project-status.md` | `4282f603`, 469 lines | **NOT USED for unique content** | Same section set as the current master basis (§0–§11 plus §16), with no addendum and no section the December 1 document lacks. It is an older integration state of the same document from the OD09 worktree, so its distinct blob is identity, not information |
| `57be6b88:project-status.md` | `a8eada4a`, 489 lines | **NOT USED for unique content** | Same section set as the master basis; it is the PR #29 appearance-repair history (status V07 in the December 5 revision table), whose content the December 1 and December 5 documents already carry in reconciled form |
| `5804ecac:project-status.md` | `3cbcae32`, 214 lines | **INCORPORATED as structure evidence** | The `docs` branch's own restructured status (§1 executive status, §4 owner authorisations, §5 verified Git and worktree identities, §13 release qualification matrix, §14 outstanding owner decisions). Its organisation informed this section's S1/S6/S8; its content is docs-branch evidence and stays subject to DP-1 and DP-4, so no claim of it was adopted as settled |

No source was restored wholesale, and no branch was checked out: only objects were read, and every identity above was re-measured.

---

## Historical baseline (2026-11-28) and earlier receipts — RETAINED, NOT CURRENT

> Everything below this heading is the November baseline and the receipts it carried, preserved for provenance. Its current-state claims are superseded by the section above and are enumerated in S10. Do not resume from its instructions.
**Status date:** 2026-11-28 (MYT, UTC+8)  
**Status provenance (this revision, 2026-11-28):** Docs verified actual local Git state in the primary checkout and all eleven registered worktrees at this checkpoint — not a report relay. The previously supplied Project copy pinned `3b9415c6` and is **older** than the observed `fd9f3e2e` checkpoint; its `3b9415c6` pin is retained as history, not as current tip. No application database access, no test execution, no runtime probe was performed for this revision.  
**Application:** Trainer Desk / TrainerDesk  
**Repository:** `D:\Projects\umamusume-laravel13` · [GitHub](https://github.com/IzzatFirdaus/umamusume-laravel13)  
**Current version:** v3.0.0 pre-release  
**Current phase:** Integration, residual implementation, safety remediation and release qualification  
**Release disposition:** NOT QUALIFIED  
**Operating model:** Eight permanent Experts (Coordinator, Fullstack, Backend, Frontend, Docs, Infrastructure, Deep Research, UX) under #159, over sixteen automation configurations — eight scheduled Expert executions and eight `st-0n` monitors; eleven registered worktrees; V4 Independent Technical Audit, Technical Documentation Engineering and Evidence Governance; Hold #234 and gate #294 preserved  
**Verified master checkpoint (this revision, MEASURED 2026-11-28; tip unchanged 2026-11-29):** local `master` HEAD `cae5068e17fd310861e0f13cf9138358b3856b48`, tree `29b15a41152a0e18d8dce8377a3d8dcd74e433e6`; `origin/master` `fd9f3e2ef0f67158a09109e1e8143de21f39a462`; **18 ahead / 0 behind** — local master contains the remote tip, not the reverse. 40 dirty paths (default; 251 with `-uall`, st-01 #419; 41/252 at 2026-11-29 12:55 MYT, st-01 #480), 15 stashes, 11 worktrees (14 registered 2026-11-29, st-01 #480). Specialist tips advanced since this revision (2026-11-29): `frontend` `0de24c0c`, `docs` `2843dacb`, `backend` `51573d65` (later `b2c49a5d`, Backend #492), `integration-successor` `ef9e2be6` (Fullstack #490), `master-candidate` `9414fcc7` tree `fea1e734` (Fullstack #490) — master itself UNMOVED.  
**Superseded pins (history, not current tip):** `fd9f3e2e` (2026-11-27 report — now the *remote* tip, not the local tip), `3b9415c6` (2026-11-26 report), `6e17dca086dae6eafbf8ed1fafb3a4d956b19e6f` (2026-11-26 published)  
**Status provenance:** Docs measured local Git state directly at this checkpoint — `git rev-parse`, `git rev-list --left-right --count`, `git worktree list`, `sha256sum` of candidate files. MCP messages #132–#147 were read from the `trainerdesk` room. Earlier 23–26 November reports and the V2.2 prompt bundle are retained only where their claims are not superseded by this measurement. No application database access, no test execution, no operational process and no application code change was performed.

## 2026-12-04 candidate convergence

Fullstack remains accountable for the single convergence workspace. The committed baseline is
local master at `8e52247f`. The staged and on-disk variants remain in their source worktrees.
The candidate recovery retains approved appearance behavior and restores sourced Rice Shower
evidence with placement and effective-turn Skill Point corrections. The recovery patch also
carries the later scoped frontend and evaluator corrections. The existing C4 and successor
test receipts retain their original source identities.

The corrected S18-E1 contract is ratified. W-1 and W-2 still require rendered acceptance.
KI-15 remains under research. Gate #294, Hold #234, P0 and S1 remain active. File-backed,
browser, clean-install and packaged checks require independently accepted containment.
Release qualification remains open.

## 2026-12-06 Cloud convergence

The Cloud candidate is based on published master `ec477eb8` and the replayed Cloud
checkpoint `6332768e`. The owner-approved replacement Composer lock is recorded in
`VERSION.md`. The original B1 transfer archives and receipts remain unavailable in Cloud.
The current candidate requires eligible independent B1 acceptance under §4.2 and real
private Windows packaged acceptance before release. Gate #294, Hold #234, P0 and S1
remain active.

## 0. Read this first

This is the maintained project-state entry point for new sessions. Read it before using older chats or plans. It records current dispositions, decisions, dependencies and the next executable work; it does not replace canonical specifications, accepted ADRs, detailed incident records or the original cumulative requirement inventory. Where historical reports conflict with this reconciliation, do not revive their obsolete status or instructions. If new direct evidence conflicts with this file, reconcile the evidence and update the status explicitly; do not silently override approved scope or safety rules.

Authority: owner decisions and applicable permissions; `AGENTS.md`, `EXPERT-OPERATING-MODEL.md`, accepted ADRs, PRD/ARCHITECTURE/CONSTRAINTS/SCREEN_SPEC/DESIGN, issue register, five canonical domain roadmaps, active plans. SITREPs and audits are evidence, not independent authorization. The MASTER roadmap is historical ordering context, not a competing execution queue. Read actual local versions and section headings; do not invent references (e.g. old `SCREEN_SPEC.md §8` or fabricated DB-safety `AGENTS.md §13.5`).

### Exact resume action

**A1 → A2/B1 → C0; C1 and read-only Docs merge incident investigation can proceed in parallel after A1.** Establish current SHA/tree, all worktrees and existing assignments against the current measured checkpoint (`cae5068e` / tree `29b15a41`, `origin/master fd9f3e2e`, 18 ahead / 0 behind — see header and §3). The reported `3b9415c6` checkpoint is **superseded history** (2026-11-26 report), not the current tip; the reported `130e998e` frontend synchronization is **superseded** — measured `.worktrees/frontend` HEAD is now `0de24c0c` (was `b1eedd38` at this revision; see §3 and material-change ledger 2026-11-29). Backend message #42 is not accepted for integration: coordinate withdrawal/reopening of the frozen candidate and require independently generated synthetic-only fixtures plus discriminating authorization evidence. Fullstack and Docs investigate the reported published merge regression `23581aa2` and its reported restorations; validate the effective integration tree, not just the incoming branch. Do not rerun unsafe suites unchanged. Continue C0 Advisor wiring only where still missing and C1 Windows verifier dependencies where unresolved. Frontend resumes Task #8 from the measured `b1eedd38` synchronization (preserving `186eb10b` and later legitimate changes); source/UI work can proceed independently, mutating browser tests require B1/B2 safety. Coordinator reconciles all actual assignments and acknowledgments. No blanket freeze.

**Next-session acceptance:** actual local HEAD/tree and ownership evidence, acknowledged P0 assignment or confirmed existing work, disposable-only test targets and meaningful authorization matrix, and an attributable integration plan. Do not create new Experts, duplicate existing assignments or replace implementation with another roadmap. The owner has not granted new execution, database, tag or publication permissions by requesting this file.

## 1. Product goal and locked boundaries

Deliver a locally operable, release-qualified v3.0.0 for a single Trainer playing the Global English release of Umamusume: Pretty Derby. Preserve Laravel 13, PHP, Inertia, Vue 3, TypeScript, Tailwind CSS v4, SQLite and Vite; local loopback, no authentication/multi-user/cloud deployment, no alternative authoritative database or browser-side persistence. Core capabilities are career creation/import, recording and correction, scenario workspaces, skills/races/decks/Legacy, Unity Cup team records, Veterans, catalogue, provenance and reviewed data ingestion, deterministic Advisor and optional read-only AI, accessible themes and read-only `/api/v1`.

- Record observed facts, explicit zero, unknown/null, derived values and sourced reference facts distinctly. No invented gameplay history, fabricated catalogue/roster entries, guessed mechanics, simulations, race-win probabilities or automated game playing. Global and JP eligibility remain distinct. Follow repository lore rules (C-4); preserve official names and source evidence.
- Deterministic Advisor authoritative; ADR-0038 accepted 25 Nov, optional AI disabled by default, read-only, no unapproved live inference, provider enablement, billing or automated action. Telemetry optional and failure-isolated; sending is not proof of ingestion/display.
- ADR-0039 approved recorded roster (up to 20, one ACE per distance, origin/card association, stats/caps, ten aptitudes); no individual member skill table or deck-generated roster. Team Rank manual; no auto derivation. D-8 and D-10 accepted; see §6.
- ADR-0027 append-only turn corrections; preserve original rows, effective readers and both distinct `turn_entries` indices. Do not restore retired Cockpit correction form/payload; dedicated Turn Edit is the replacement.
- Preserve N7.1 acceptance; N7.2–22 remain individually owner-gated. A0.14/KI126 declined/closed-wontfix; D06 collection/limit-break architecture deferred; D07 broad Scenario Detail redesign declined. ND-1–16 are individual decisions, not blanket implementation permission. Nine UI/UX revision areas are a separate register.
- Three themes: Azure Daybreak, Midnight Circuit, EVA-01 (purple-first, approved outcome-based visual balance rather than rigid green ratio). WCAG 2.2 AA; 44px project target distinct from 24px normative minimum with exceptions. Approved print, forced-colors and error-shell/backdrop policies; preserve responsive, keyboard, focus, contrast and reduced-motion requirements.
- Manual artwork mirror, honest missing-art placeholders; no automated remote image retrieval or new upload feature without approval. NativePHP local Windows installer approved; public distribution, updater and Cloudflare deployment deferred. No tag or release/cutover without owner approval of exact candidate and sequence.
- Later 1.0.0 API maturity gate is distinct from v3: close four recorded PRD questions, document `/api/v1` response shapes in ARCHITECTURE and eliminate unresolved API/schema defects. No automatic scope expansion.

## 2. Permanent Experts and execution governance

| Expert / role | Location / branch | Authority and active responsibility |
|---|---|---|
| Coordinator — Senior Project Manager | Main checkout, read-only; no fifth worktree | Cumulative tracker, evidence acceptance, dependencies, actual directed MCP coordination; no implementation, DB access, builds or Git mutations |
| Fullstack — Senior Developer | `.worktrees/fullstack` / `fullstack` | Technical integration, own cross-layer work, controlled Backend/Frontend delivery commits and master synchronization; incident, baseline, quality and CI |
| Backend — Backend Architect | `.worktrees/backend` / `backend` | Laravel, database safety, persistence, API/contracts, focused regressions; freeze exact verified delivery for Fullstack, no independent branch mutation beyond existing authority |
| Frontend — Frontend Developer | `.worktrees/frontend` / `frontend` | Vue/TS, UX, accessibility, browser isolation and rendered acceptance; controlled delivery, no independent branch rewrite |
| Docs — Technical Documentation Engineer | `.worktrees/docs` / `docs` | Documentation, research, canonical status, source evidence; autonomous scoped commits and normal push to verified Docs branch; master integration by Fullstack; no application DB queries/runtime/code |
| Infrastructure — Infrastructure Operations Expert | Permanent interactive session | Automation registry, ledger qualification, scheduler `$Pid`, provisioner static-only, NativePHP Windows environment, disposable runtime provisioning; no ledger remediation without new identity evidence; gate #294 held |
| Deep Research — Deep Research Expert | Permanent interactive session | ST-06 evidence state preserved without promotion; source-gated scenario work C5; provider matrix #211 / contract #238 (Clef identity self-corrected in #257–259: Cloudflare-native, not Logfare; matrix #211 preserved); Happy Meek 5-vs-15/5-vs-6 REFINED_NOT_RESOLVED (#374); Trackblazer owner-derived F1 rules (commit `3ec0dee9`, STRONG='B') separate from publisher facts; Grand Concert gaps narrowed not closed (#374); gates closed |
| UX — User Experience Researcher | Permanent interactive session | Absence-copy rule; KI-173 item 2 / ST-07 F4 re-anchor acknowledged; static evaluation COMPLETE; rendered acceptance HELD pending owner runtime release |

Researcher is closed. Preserve all **eight** permanent Expert sessions (Coordinator, Fullstack, Backend, Frontend, Docs, Infrastructure, Deep Research, UX) recognised under #159, over sixteen automation configurations — eight scheduled Expert executions and eight `st-0n` monitors; use role-based ownership across the entire documentation corpus rather than agents per directory or subagents. Hybrid Expert Implementation Prompts V2.2 combine Autonomous AI Agent Prompt Collection V2 with Autonomous AI Agent Prompts V3. V2.2 is a prompt revision for the existing sessions, not a new operating model. V2.1 project-specific role and safety authority remains binding, including Fullstack-controlled Backend/Frontend delivery, Docs normal scoped publication and read-only Coordinator. V3 §11 safe checkpointing (isolated temporary index where appropriate) never extends permissions. Use English for user-facing reports and inter-agent coordination. One underlying requirement, one implementation owner. Coordinator is not an integration writer.

- Check root, branch, status/index, exact intended diff, peer ownership and remote before Git operations. Preserve checkpoints, stashes, archives and unique work. No hard resets, force pushes, history rewrites, blanket clean/staging, worktree removal, destructive recovery or shared Git metadata edits without specific authority. Freeze only the delivering specialist when genuinely needed; immutable Docs commits do not require a global freeze.
- Docs branch publication is approved; previous master publication occurred but separate approval is not present in supplied transcript. Do not infer future blanket master-push/tag authority. Additive correction, not rollback of published history.
- Temporary artefacts only in `.scratch-uma/` or explicitly sanctioned existing worktrees/private locations. Respect `_AGENTS_DO_NOT_CREATE_FOLDERS_OR_FILES_IN_THIS_DIRECTORY.txt`; no extra root scratch files. This root-level status file is explicitly requested by owner. Preserve existing scratch/recovery evidence; cleanup requires scoped approval.
- Validate dependency/asset realpaths, shared vendor/public/build junctions, Vite manifest, private process/port/PID, DB role and target identity. `public/hot` / Vite dev versus built asset issue historically reported; current state unverified. Do not use operational port 8000 for mutating browser verification. Do not override freshness or lower quality thresholds.

## 3. Evidence and repository checkpoint

Evidence labels: **PUB** = prior supplied report's pinned published source/remote/CI inspection; **REP** = attributed Expert report, not independently executed here; **DOC** = supplied document contents; **UNKNOWN** = no current proof; **NEXT** = proposed work, not done. A later snapshot supersedes only facts actually rechecked. Separate implemented, verified, integrated, published, accepted, release-qualified.

| Item | Last evidenced position | Current disposition |
|---|---|---|
| Master | local `cae5068e17fd310861e0f13cf9138358b3856b48`, tree `29b15a41152a0e18d8dce8377a3d8dcd74e433e6` (MEASURED 2026-11-28) | Local `master` HEAD is `cae5068e`; `origin/master` is `fd9f3e2e`, **18 ahead / 0 behind**. The earlier `fd9f3e2e`-equals-master claim is superseded. Published remote state beyond `origin` refs UNKNOWN |
| Docs merge regression | `67e7d947` (Docs merge), `23581aa2` (reported published regression); restoration `57faa9de`, `b9a714f2` | Code restored and verified empty-diff against `6e17dca0` at `b9a714f2` (REP). Causal mechanism and root-cause acceptance still OPEN as a separate incident — restoration is not closure |
| Docs contributions | `67e7d947`, `3f78662f`, `7b34a048`, `1db4aace`, `c185f30d`, `b88cc533` | All six are ancestors of `fd9f3e2e` (MEASURED). Preserve; no re-publication needed |
| Frontend synchronization | `b1eedd38` (MEASURED via `git worktree list`); preserve `186eb10b` and later legitimate changes | Local `frontend` worktree HEAD is `b1eedd38` (measured). The earlier `130e998e` pin is **superseded history**. Rendered acceptance still OPEN; producer 34/271 is not rendered proof. Fix `9ee3c5d4` is ancestor of `b1eedd38` but NOT master; owner lineage ruling required |
| Backend frozen delivery | MCP #42 / #49 rejected; candidate re-reported #147; successor c780c80e → ba501319 (#401/#405) | Rejected for integration. Integration successor `c780c80e` (tree `8761e42d`, parent `157af544`) containment-qualified (test-scoped); successor #2 `ba501319` (tree `81054320`, parent `c780c80e`) folds `is_link` sidecar guard. 71 passed/158 assertions. NOT release-qualified. KI-173/174 OPEN |
| Task #12 + Check #6 master merge | `0f58aefb`; Backend `82786761` | Check #6 integrated/PASS. Task #12 **CONDITIONAL** — independent acceptance outstanding and identity-blocked |
| Portable MCP V2 | `efdbafdef900a6c47f4a5213f795d9885b8b764b` | Integrated/published |
| Docs | `.worktrees/docs` HEAD `7819fcb8` (MEASURED); **18 behind / 4 ahead** of `master`; NOT a descendant of `master` | The earlier "Fast-forwarded to master; 0 ahead / 0 behind `origin/master`" claim is **superseded**. `.worktrees/docs` is `7819fcb8`, 18 behind / 4 ahead of `master` (measured by `git rev-list --left-right --count master...7819fcb8`). Docs reconciliation is not master-integrated. Published docs commits `4039b1ac`, `3f78662f`, `7b34a048` are ancestors of `fd9f3e2e` (MEASURED) |
| Backend candidate (SUPERSEDED 2026-11-28) | The 2026-11-27 pin `962c85b5` is historical only. Current measured backend worktree HEAD is `4d769c40ed161fa9388ee6207e1e1ed737d13037`, candidate tree `46533fad`, parent `a2ab7e21`. Historical pin: `962c85b5`; `DatabaseSafetyTest.php` `9f207474`, `AgentSessionIsolationTest.php` `ed634e9b`, `agent-run.php` `6382a533` | `8bc64e4a` (msg#133/#136/#137) and `6b72a6ab` (msg#145) both superseded. Unverified; not accepted |
| Local worktrees (SUPERSEDED 2026-11-28) | The 2026-11-27 pins are historical. Current measured HEADs at this revision: primary `cae5068e`, Fullstack `5e3ad493`, Backend `4d769c40`, Frontend `b1eedd38`, Docs `7819fcb8`, `docs-delivery8` detached `1db4aace`. **2026-11-29 update (st-01 #480 / material ledger):** Frontend `0de24c0c`, Docs `2843dacb`, Backend `51573d65`, integration-successor `9724b1c9`, master-candidate `d2ffd740`; 14 registered worktrees; primary + master tip unchanged | Current HEADs measured by `git worktree list`; see the identity block below. No worktree modified by this revision |
| Original programme | 250 organizational assignments: FE 62, BE 84, Docs 46, FS 58 | Original 730-line inventory unavailable; not a feature denominator; no aggregate completion count/percentage |
| Destructive reset | Earlier discarded Backend Task #12 changes; recovery/reconstruction reported | A2 open until equivalence and unique recovery evidence established |

**Measured worktree and candidate identities (2026-11-28, direct `git worktree list` + `git rev-parse`).** Eleven registered worktrees: primary `cae5068e` (`master`); `.worktrees/backend` `4d769c40` (`backend`); `.worktrees/docs` `7819fcb8` (`docs`); `.worktrees/frontend` `b1eedd38` (`frontend`); `.worktrees/fullstack` `5e3ad493` (`fullstack`); `.worktrees/early-advance` `70828d45` (detached); `.worktrees/integ2` `157af544` (`integration-successor`); `.worktrees/accept-157af544` `157af544` (detached); `.worktrees/integ-tmp` `1c43e5c3` (detached); `.worktrees/verify-master` `2442fa4d` (detached); `.worktrees/docs-delivery8` `1db4aace` (detached).

Candidate disposition: `94310152` and `1eb09bae` are ancestors of local `master`; `157af544`, `4d769c40` and `70828d45` are **not**. Backend candidate tree `46533fad` (parent `a2ab7e21`); early-advance tree `7ef3ebe1` based on `cae5068e`. The uncommitted backend safety patch measures blobs `a05e3a43` (`DatabaseGuard.php`, +9/−1) and `d253b3c5` (`DatabaseSafetyTest.php`, +14), total +22/−1, preserved but not integrated. `.worktrees/docs` HEAD `7819fcb8` is **not** a descendant of `master` (18 behind / 4 ahead by `git rev-list --left-right --count master...7819fcb8`), so Docs reconciliation is not master-integrated.

Earlier historical baselines: `3600741e` (23–24 Nov consolidation), `11207c42` (25 Nov test failure report), `320421e7` (pre-V2.1 integration). They are not today's local HEAD. Preserve historical evidence; do not blindly cherry-pick or restore whole files from old trees.

Read-only A1 preflight, run in verified registered worktrees using actual local access:

```powershell
Set-Location 'D:\Projects\umamusume-laravel13'
git rev-parse --show-toplevel
git worktree list --porcelain
git status --porcelain=v2 --branch
git rev-parse HEAD
git rev-parse 'HEAD^{tree}'
git log -1 --format='%H %s'
git diff --stat
git diff --cached --stat
git ls-files --others --exclude-standard
git ls-remote --heads origin master docs backend frontend fullstack
git ls-remote --tags origin refs/tags/v3.0.0
```

Inspect real intended diffs and compare refs only after confirming they exist. Commands are proposed; no local execution represented here. No secrets in logs. No canonical DB probing during baseline inventory.

## 4. P0 database safety and incident (do not bypass)

### 4.0 Current implementation authority — Coordinator #156 / #157 (2026-11-28)

These are the operative scoped authorisations; where they conflict with the earlier `#42`/`#49` delivery framing, these govern.

- **#156 → Backend.** (a) `UMA_CANONICAL_DATABASE` fail-closed correction: IMPLEMENT AUTHORIZED, following Fullstack architecture review. Four distinct identities — protected operational canonical hardcoded `database_path('database.sqlite')` and never env-overridable; independently constructed synthetic fixture-source for `VACUUM` seed only; `UMA_EXPECTED_DATABASE` positive expected-connection identity; per-connection recheck via `assertExpectedDatabaseStill`. Validate normalization, URI form, Windows junctions, inherited env and subprocess behaviour. The `VACUUM` source must be validated synthetic and never caller-controlled. All protected-identity tests use a simulated canonical only. (b) KI-170 seeder functionality: IMPLEMENT AUTHORIZED, preserving user-entered information, synthetic fixtures exclusively, and **no test weakening to remove failures**.
- **#157 → Fullstack.** (a) Architecture review and co-implementation of the same fail-closed correction with Backend, reviewing `config/database-safety.php` and `tools/agent-run.php` before they land; synthetic-only discriminating probes. (b) Five Infrastructure candidates: LOCAL COMMIT + INTEGRATION AUTHORIZED after confirming exact current SHA-256 identities and diffs — `artisan` `98518304`, `phpunit.xml` `353292ae`, `tests/bootstrap.php` `58667f0e`, `tools/scheduler.ps1` `f1b50c7d`, `.github/workflows/nativephp-windows.yml` `fa06c737`; scoped local commit only, no master publication and no release tagging. (c) KI-174 `CockpitDeferredProps`: COMPLETE where the accepted deferred-performance contract establishes the requirement — `Inertia::defer` secondary performance region plus a `performance_input` capability flag, coordinated with Frontend and UX.
- **Constraints carried by both receipts:** no genuine DB access, no destructive worktree recovery, no external provider activation, no live scheduler execution. These authorisations permit implementation and local commit only. They do **not** authorise master advancement, tagging, publication, release qualification, or lifting Hold #234 / gate #294.

### 4.1 Task #12 and hazardous test targets

Task #12 and Check #6 were integrated at `0f58aefb`; FS-INT-3/L1 corrections exist, but authorization and safe test execution acceptance remain open. Prior direct inspection at that SHA: `AgentSessionGuard.php` 51–69, `DatabaseGuard.php` 142–166, `tools/agent-run.php` 47–62 already independently test SERVER/ENV/getenv for nonempty strings. **`"0"` is a valid agent-session marker**; absent/false/null/empty are not. No redundant implementation fix. Empty earlier sources must not hide later valid ones. Correct stale comment/error suggesting an ACK can allow marked agents. An agent cannot self-authorize via inherited ACK/override; role/target checks must be independently verified. File ownership is not the authorization matrix.

| Pinned source at `0f58aefb` | Hazard; recheck current code before correction |
|---|---|
| `tests/Feature/DatabaseSafetyTest.php` 17–29, 125–159 | `base_path('database/database.sqlite')` may resolve to genuine main DB |
| Same 478–519 | Hardcoded genuine path/main root, strips markers/role/ACK, queries `umamusume` count |
| `tests/Feature/AgentSessionIsolationTest.php` 25–28, 66–122 | Canonical path from base_path, synthetic events not sufficient identity proof |
| Same 125–160 | Hardcoded main-root subprocess, target not forced, generic REFUSED and filesize checks insufficient |
| Same 162–183; `tools/agent-run.php` 95–105 | Main launcher may snapshot canonical via VACUUM INTO; count is not claimed actual factory write |
| Same 185–242 | Marker-stripped forced genuine DB inventory reads |
| `DatabaseSafetyTest.php` 161–239, 591–720 | False-only tests cannot discriminate marker denial from independent gates; non-TTY “positive” actually false |

**Do not rerun these suites unchanged, even read-only.** No genuine data snapshot as test fixture. Use unique synthetic simulated canonical plus scratch A/B and a private application context. Assert normalized actual target identity before bootstrap/opening, reject real path/aliases/symlink/URI, prevent inherited env/config cache/PDO fallback; verify launcher uses only disposable synthetic data. Prior 89/451 and 15/45 green reports cannot establish disposable-only execution. No new destructive mutation is proved solely by test source.

**Delivery disposition (2026-11-27, MCP #132–#147 — SUPERSEDED by #156/#157):** msg#42 and msg#49 are rejected for integration. The `962c85b5` candidate described here is historical; the current measured backend worktree HEAD is `4d769c40`, tree `46533fad`, parent `a2ab7e21`. Historical detail, retained for provenance: Backend's corrected candidate was then committed at backend worktree HEAD `962c85b5`; measured identities are `DatabaseSafetyTest.php` `9f207474`, `AgentSessionIsolationTest.php` `ed634e9b`, `agent-run.php` `6382a533`. The isolation-test identity has moved three times (`8bc64e4a`, `6b72a6ab`, `ed634e9b`), so no verification may be carried across candidates. Fullstack's independent acceptance (msg#145) is outstanding and was blocked on exactly that identity drift.

**Genuine access, not modification:** Backend reports (msg#132, recorded msg#136) execution of the unsafe master variants in the **primary checkout**, opening the genuine canonical read-only (`DB::connection()`, a `count()` query, `filesize()` reads, a ~4 MB WAL with recent mtime). **No genuine modification is established** — write paths were refused before mutation — but a main-file hash, a size or an integrity check cannot prove its absence, and the WAL content was not examined. `54 passed / 108 assertions` (msg#31) is **rejected as safe-execution evidence**; it is a regression count with no disposable-only proof.

**`UMA_CANONICAL_DATABASE` identity confusion:** the override redefines the guard's protected file (`config/database-safety.php:67` → `DatabaseGuard::canonicalPath()` `:54–59` → `targetsCanonical()` `:112–118` → `AgentSessionGuard::onConnectionEstablished()` early return `:111–123`), and `agent-run.php:45–50` re-applies it from all three env sources before `canonicalPath()` resolves. Backend's "does not weaken genuine canonical protections" wording is **not accepted as written**. The fail-closed correction (strip/validate/refuse) is **IMPLEMENTED IN SOURCE AND SYNTHETIC TESTS (Backend #375), PENDING INDEPENDENT ACCEPTANCE.** The uncommitted patch (`a05e3a43` DatabaseGuard.php +9/-1, `d253b3c5` DatabaseSafetyTest.php +14; total +22/-1) implements `fileUriPath()` fail-closed behaviour on slashes-only `file:///` and `file:////` URIs. Synthetic-only test results (2+5+6 passed) are reported, not independently reproduced. Protected canonical identity must stay distinct from synthetic fixture-source selection.

**SQLite hash limit:** `dbbbd970…` is a hash of the main database file only. It is not WAL-consistent preservation; committed data may live in `database.sqlite-wal`. Consistent preservation copies the `sqlite` + `-wal` + `-shm` set with the application stopped, per `docs/sitrep/P0-CANONICAL-DB-PRESERVATION-PROCEDURE-2026-11-26.md`, and verifies offline on the copy. See `docs/sitrep/SITREP-P0-DB-SAFETY-RECONCILIATION-2026-11-27.md`.

### 4.2 Mandatory discriminating matrix

Test both recognized marker names across independent SERVER, ENV, getenv and conflicting sources; `"0"`, other nonempty strings, empty, false, null/absent. Check actual entrypoints (`agent-run.php`, composer agent, agent:tinker and applicable guards) as well as methods. All targets below are simulated disposable fixtures.

| Case | Expected result |
|---|---|
| Marked agent, simulated canonical, absent/inherited ACK or override | Connection refusal; operator/destructive denial independently |
| Marked agent, simulated canonical, misleading role | Same refusal |
| Markerless isolated role, simulated canonical, even valid ACK/override | Refuse isolated context and destructive/mutation path |
| Correct role, expected/resolved scratch A | Permit authorized write/read and prove it occurred on A |
| Expected A, resolved B, cached PDO/purge/reconnect/runtime config switch | Refuse wrong identity before connection handed out |
| Markerless non-isolated trainer, simulated canonical ordinary operation | Non-destructive positive control |
| Markerless operator, missing/wrong signals or noninteractive | Destructive authorization denied |
| Markerless operator, both valid signals and supported interactive condition | Positive decision on simulation only; report unavailable if host cannot exercise |

Record role, marker-source class, expected/resolved identity, exact decision, exception/reason, exit, before/after disposable fingerprints and actual write/read. Check unique launcher scratch identity, not just filename. Backend repair → frozen delivery → Fullstack independent source review and safe execution → controlled integration; Coordinator tracks conditional acceptance. No real `UMA_OPERATOR_ACKNOWLEDGED=yes` workaround.

### 4.3 Eight-check ledger

| Check | Disposition | Next owner/action |
|---|---|---|
| #1 Connection lifecycle | Prior PASS; affected checks revalidate | BE/FS safe corrected suites |
| #2 Actual multi-session isolation | PARTIAL | FS: actual distinct Expert environments/children, native IDE evidence |
| #3 Browser identity | Final acceptance outstanding | FE: wrong server/port/role/DB/token/PID, occupied port, replacement worker/retry; private positive case |
| #4 Maintenance authorization | Integrated, conditional | BE/FS: full matrix above |
| #5 Expected identity | Prior PASS, revalidate affected paths | BE/FS: expected A vs B/cache/role |
| #6 Fixture classification | PASS — test committed + frozen + integrated (`82786761`, master `0f58aefb`); functional 35 passed/343 (msg#32) | BE/Docs: separate catalogue-page vs API behaviour and external real-record provenance still unproved; not a gate failure |
| #7 Docs and classification | PARTIAL | Docs/Coordinator: dated reconciliation and failure disposition |
| #8 Persistent data preservation | Historical structural PASS only; incident OPEN | FS/owner: bounded approved offline preservation; no repeat live probe |

Check #6: default factory fixture true, `catalogue()` false; Global vs JP eligibility, manual flag independent, ordinary collection exclusions, resource `isFixture`; intentional fixture flag is allowed. Two differently named tests exercised same API index in older source; separate page behavior and external real-record provenance not proved. Never revive unsupported mandatory 28-name fixture pool or delete synthetic rows arbitrarily.

### 4.4 Canonical automation incident — OPEN

Researcher automation `dd93502b-59d7-496d-a982-8019f6bb86d4` (test-participant-a) reportedly ran once and was paused. Intended disposable MCP experiment; reports/logs mention app users, RFC-invalid email, TEST MESSAGE, guard refusal and possible insert/delete/count. Email and time reports conflict; actual write mechanism, exact changes and residual effects UNKNOWN. Laravel-mediated access guarded; arbitrary raw PDO/sqlite3 and filesystem writes are outside that guard, not proof raw PDO caused the incident. No OS-level isolation established. Empty table, same size/count or integrity pass cannot prove no prior changes.

Keep offending automation paused; Researcher closed. Preserve existing config/run logs, backup manifests/hashes and evidence. No repeat live probes, resume/recreate, speculative restore, operational migration/seeding/deletion or ACL changes. Fullstack owns investigation; BE handles proven application containment defects; Coordinator records limits, Docs documents. Any consistent post-incident snapshot and offline comparison to pre-incident backup requires bounded owner approval, distinct target, SQLite-consistent backup procedure, offline integrity/FK/hash verification and legitimate gameplay difference analysis. Do not casually copy a live DB without coordinating WAL/SHM. Other automations reportedly unchanged (eight active), not proof of isolation; no unrelated disablement.

Historical SQLite audit: CLI 3.54.1, PHP SQLite 3.53.2, WAL, integrity/FK checks passed and storage normal by report; two `turn_entries` indices serve different query purposes (`turn_entries_run_turn_lookup`, `turn_entries_run_turn_original_unique`), preserve both. Unexpected `t` table with two apparent 2026-11-10 test rows: origin/dependencies unresolved. Effective busy timeout, FK enforcement, WAL concurrency, test contamination paths and original/corrected invariant coverage require bounded safe audit. No destructive cleanup. Historical backup `database.sqlite.backup-20261125-215656` reported integrity OK/FK0; path/durability not independently established. Operational data and migration counts UNKNOWN.

### 4.5 Published Docs merge regression — OPEN (separate incident)

The V2.2 prompts report that Docs merge `67e7d947` introduced unexpected application/tooling changes associated with published master regression `23581aa2`. Restoration is reported at `57faa9de`, `b9a714f2` and subsequent commits; the actual trees, parent diffs, changed paths and causal mechanism are not supplied in the prompt bundle. Do not infer that branch divergence alone caused the regression, or that restoration closes the incident. Preserve the legitimate documentation from `67e7d947`, `3f78662f` and `7b34a048`.

Fullstack and Docs: inspect both parents, merge tree, conflict resolution and effective diff against the intended integration base; establish whether index manipulation, merge resolution or another mechanism caused stale application content/deletions. Verify restoration semantically against accepted contracts and current source. Any proposed Docs merge must demonstrate authorized documentation-only effective changes, preserve unrelated source/tooling, verify exact staged diff and resulting commit tree before publication. No indiscriminate unstaging of application merge results, force-push, history rewrite, competing Docs application repair or unreviewed mixed-scope merge. Coordinator records restoration and root-cause acceptance separately. Fullstack owns application/integration remediation; Docs owns documentation evidence and scoped publication. No new master-push permission.

**Ancestry evidence, three named commits (MEASURED 2026-11-27).** All three are ancestors of
`fd9f3e2e` (`git merge-base --is-ancestor` → true for each). Contents established by `git show --stat`:

| Commit | Subject | Changed paths |
|---|---|---|
| `c185f30d` | record Backend msg#49 independently rejected | `docs/sitrep/DB-SAFETY-ACCEPTANCE-2026-11-25.md` (1 line), `project-status.md` (6 lines) |
| `b88cc533` | relocate root markdown to `docs/` per AGENTS placement; KI-169 index row | 10 paths: 5 root `.md` moved to `docs/`, `KNOWN-ISSUES.md` +1, three new `docs/sitrep/` files, `docs/SESSION_HANDOFF-V2.1-2026-11-26.md` |
| `1db4aace` | preserve `e8c370bc` disputed mechanics unresolved | 2 paths under `docs/audits/trainer-desk-v3-ux/scenario-research/`: `grand-concert-s9-s18-slices.md` +1, `scenario-information-gaps.md` +9 |

All three are documentation-only. None touches application source, tooling or tests. The relocation in
`b88cc533` is a move, not a deletion — the root copies no longer exist and the `docs/` copies are the
tracked ones. The root `project-status.md` remains at repository root by explicit owner request and is
**not** part of that relocation.

## 4.6 Canonical documentation set — current state

| Domain | Owner file | State |
|---|---|---|
| Product and capability | `docs/roadmap/PRODUCT-AND-CAPABILITY-ROADMAP.md` | Present |
| Implementation order | `docs/roadmap/MASTER-IMPLEMENTATION-ROADMAP-2026-11-18.md` | Present; ordering authority |
| Frontend and UX | `docs/roadmap/FRONTEND-AND-UX-ROADMAP.md` + `UI-UX-IMPLEMENTATION-ROADMAP-2026-11-18.md` | Present |
| Quality and verification | `docs/roadmap/QUALITY-AND-VERIFICATION-ROADMAP.md` | Present |
| V3 release | `docs/roadmap/V3-RELEASE-ROADMAP.md` | Present |

Five domain roadmaps, one ordering authority, no competing roadmap created by this revision. The
`docs/roadmap/` folder also retains historical roadmaps as record; they own no current execution order
and are not alternatives to the MASTER file. `docs/roadmap/INDEX.md` is the folder entry point.

Preserved source gates and conflicts, unchanged by this revision: Grand Concert S9–S18 slices remain **BLOCKED_BY_EVIDENCE.** Deep Research #374 narrowed the previously reported total absence of Lesson, Song, Live Bonus and Promotional Live representation: some representation evidence exists in `UMAMUSUME_REFERENCE.md` §2.2.1 and related sources, but the numeric gaps (SP thresholds, escalation counts) are narrowed and not closed. Acceptance is **owner-gated**; source provenance remains unresolved (publisher vs. owner-derived). These slices remain not started pending a complete source-qualified contract; no implementation or rule-count completion is claimed. Trackblazer
variant-selection remains unresolved (no source names aptitude-letter thresholds or base-vs-inherited
precedence); Happy Meek retains its PARTIAL classification with the 5-vs-15 SP and 5-vs-6-win conflicts
recorded rather than resolved. See `docs/audits/trainer-desk-v3-ux/scenario-research/` and the
`scenario-information-gaps.md` conflict rows.

## 5. P0 Advisor regression and Windows CI

### C0 — Advisor vertical slice (Fullstack, after A1; tests after B1/B2)

Latest source roadmap at `6e17dca` found `AdvisorAnalysis.php`, typed client, composable, panel and tests present, but missing `runs.advisor-analysis` GET route, `CockpitController::advisorAnalysis()`, sibling `advisor_revision` prop, `AdvisorRail.vue` panel mount and public `AdvisorSnapshot::revision()` delegate to the fingerprint algorithm. Earlier November 23 passing sign-off and Accepted ADR-0038 do not establish current wiring. Recheck current branch before editing, restore only missing contract-aligned hunks (not old whole files). Preserve deterministic `NextDecision`, `{decision, finale}` contract, current cockpit/Unity Cup code, off-by-default and read-only behavior. Thread revision Cockpit → rail → panel → composable using same backend fingerprint. Verify route registration, disabled 404, enabled 200 incl fallback, stable 503 `advisor_analysis_unavailable`, stale same-turn response rejection, no writes, panel accessibility/mount/requests, typecheck/build. Existing `AdvisorAnalysisRouteTest`, `AdvisorRevisionTest`, `career-cockpit-advisor-ai.spec.ts` on isolated target. Run #48 existence/current state and real provider activation unverified; no unauthorized live calls.

### C1 — Windows fast-gate bootstrap (Fullstack, parallel after A1)

At `6e17dca`, [Windows Build #45839322224](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/45839322224) and [Windows Acceptance #45839795925](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/45839795925) failed fast gate because `tools/verify-backdrop.py` imports unavailable NumPy; Pillow is also a verifier dependency. Installer/executable jobs were skipped, not failed or passed. [Codespaces #45839320246](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/45839320246) reported successful. Inspect current workflow, install/reuse reproducible compatible test-only NumPy/Pillow in both Windows workflows, preserve verifier and thresholds; execute actual gates and reruns before evaluating packaging. No broad runtime dependencies or disabled gate.

## 6. Cumulative functional acceptance ledger

Preserve existing functionality; a source presence or historical pass is not final acceptance. IDs retain their source namespace; D-8/D-9/D-10 in different historical plans are not interchangeable. This is a priority ledger, not a substitute for the original individual 250-item inventory.

| Requirement / domain | Current reconciled disposition | Remaining work / owner |
|---|---|---|
| Core career setup, import, Snapshot, Independent Training | Implemented; historical verification | Preserve standard start at Preflight, distinct imports/snapshots, validation, recorded Energy and actual career position; FS/FE regression |
| N7.1 | Accepted/absorbed | Do not redo; N7.2–22 require individual rulings |
| D01 / ADR-0039 roster | Implemented; D01 9/137 reported accepted | FE/BE/FS current populated CRUD, cap/origin/support identity and ten aptitude fields, explicit null/omission/clearing; do not add another roster model |
| D-8 calendar | Accepted and implemented | Five sourced scenario slots, provenance, entry null/recorded, idempotence; no parallel team-race table |
| D-10 preseason | Accepted and implemented | Rounds 1–4 WIN/LOSS/null, partial vs explicit clear, legacy aggregate independent, round-trip |
| D02 / ADR-0034 Team Rank | Implemented, manual | Preserve manual rank independent of roster/rounds/league |
| D03 and Task #8 | Backend contracts and FE consumption substantially delivered; final acceptance OPEN | FE six-contract runtime verification (below) |
| Career Reference / KI172 / TD03 / D-1 | Producers/panel implemented by reports | Verify Timeline/Veteran actual payload, links `veteran_url` and `run_url` separately, deletion/absence/scheduled semantics |
| ADR-0027 corrections | Writer recovered, five acceptance items outstanding | BE/FS repeated corrections, effective readers, decision/snapshot fidelity incl omission/failure, stale revision/rollback and migration behavior; read actual ADR |
| C05 scenario lock, C09 trainee filters, KI-173 Scheduled semantics | Implemented and historically tested | Preserve scenario immutability after first recorded turn; filters across navigation; Scheduled not a recorded entry or completed objective |
| C06/C08 keyboard feedback and scenario availability | Historical mixed evidence | Reproduce current issue before modifying approved behavior |
| N2.11 / Source Ledger, TD08/D-2/N6.6 | Source union and UI implemented, historical/resolved conflict coverage to verify | BE/FE five states open/resolved/mixed/none/unknown, affected_sources vs open count, provenance timestamps/channel/filters/links; no invented counts |
| Race planner / absences | Existing planner, RaceFacts and disclosures | Verify tier/surface/distance/distance_band/fans_needed, no fabricated race facts or running style on race |
| BO-013 Cap wording; Result Points terminology | Owner rulings accepted | Reconcile current rendering; keep internal grade_points compatibility, no terminology-only migration, provisional cap not confirmed maximum |
| BO-003 / EX-02 fixtures | Check #6 integrated | Coverage limitations §4.3; preserve genuine catalogue eligibility, manual flag, history |
| N6.8 catalogue navigation; N5.1/N5.2/N5.3/N5.4/N5.5; N3.39/N6.17; F-1/F-2 | Implemented/reported focused verification | Verify integrated snapshot: query return path, error summaries, IME, deferred Cockpit, accessibility matrix, absence values, Veteran/Snapshot parity. Do not rebuild |
| R0–R5, Phase 5 and nine UI areas | Core implementation delivered; final runtime acceptance not established | FE actual three themes and 1280/768/390/320, keyboard, focus, target, contrast, overflow, hierarchy, spacing, motion, statistical identity; keep HFW decisions and 44px house rule |
| Advisor ADR-0038 | Accepted; integration regression at latest supplied SHA | C0 §5; C4 optional operational acceptance only if owner permits |
| Telemetry / scheduler / launcher | Substantially implemented with later runtime evidence | FS classify remaining liveness, termination latency, generation tracing/association, actual scheduler/startup reliability; no provider enablement |
| NativePHP | Local installer approved; qualification outstanding | C1/D/E; actual packaged executable evidence and owner-controlled release |

### 6.1 Unity Cup six-contract and roster acceptance

Task #8 resumes from the verified Frontend synchronization to `b1eedd38` (the previously reported `130e998e` pin is **SUPERSEDED**), retaining `186eb10b` and later legitimate changes. Producer-side 34 passed / 271 assertions is reported; exact tested revision, command and logs must be recovered before attributing it. The newer V2.2 prompts identify the rendered `team_race_calendar` consumer as missing; recheck current Vue source and implement only if still absent. Verify actual server payloads and rendered UI for (1) team-race calendar, (2) manually recorded Team Race countdown, (3) independent computed Finals countdown, (4) observed member count, (5) Career Reference, (6) standard schedules. Existing `advisor.finale.turns_away` and `reference.schedule` may satisfy the Finals and schedule contracts if actual equivalence is demonstrated; do not create duplicate consumers or backend models. Test null, zero, recorded and unknown states, explicit clearing, invalid input, reload, navigation and scenario switches. Do not alias goal/manual countdown/finals or fabricate fallback values. Check #3 first: actual expected role/token/path digest/canonical flag/PID match before mutations, wrong server/port/DB/role, occupied port, replacement worker/retry and positive private server. Last FE private DB absent / port 8003 inactive by report; verify current state, do not use :8000.

D-8 calendar anchors: Junior Late Dec, Classic Late Jun, Classic Late Dec, Senior Late Jun, Senior Late Dec (finals). Use `ScenarioSlotSeeder::seedUnityCup()`, sourced `team_race` slots with source_key/order/label/provenance. No invented turn numbers, venue, outcome or standard race semantics. Roster state: separate actual member identity/origin, exact support variant, observed aptitudes and count, recorded row count, stats/caps, formation. Verify existing rendered controls (earlier source roadmap found aptitude form state but could not establish actual inputs); use accepted association validation only, not unsupported same-deck membership restriction. Up to 20, one ACE per distance; no per-member skill table. Backend payload already includes member origin, card identity and ten aptitudes, Team Edit roster prop, observed count, countdown and preseason rounds. Do not rewrite these wholesale.

### 6.2 Historical Rice Shower reference (source, not current DB proof)

`[Rosy_Dreams]Rice_Shower_Unity-Cup.md` (68 captures, 67 distinct) is the source for the historical Unity Cup snapshot. Preserve source/provenance; do not conflate catalogue defaults with run observations. Historical Blue Bloom / Dreaming Big, Team Rank S, league 8th; Senior Early Oct, imported turn 67, five turns remaining to goal and finals; mood GREAT, low Energy band with unknown numeric value. Dashboard should reflect turn 67 and low band, including `Imported snapshot at turn 67.`; earlier Training Runs page was correct while Dashboard regressed, then build reportedly corrected it. Recheck without mutating owner run.

| Observation | Value |
|---|---|
| Speed / Stamina / Power / Guts / Wit | 607 / 577 / 549 / 736 / 397 |
| Recorded caps | 1325 / 1322 / 1368 / 1308 / 1800 |
| Skill Points / fans | 173 / 209,245 |
| Team grades | A / A / A / S / A |
| Unity trainings / Spirit / Extreme bursts | 55 / 6 / 5 |
| Observed vs recorded team members | 20 observed; 17 named + trainee = 18 recorded; 2 unknown |
| ACE | Sprint Seeking the Pearl; Mile Nishino Flower; Medium Tokai Teio; Long Rice Shower; Dirt Haru Urara |
| Preseason | Four wins observed; finals next |

Original run #48 existence/current state not established; reported reconstruction #54 (18 roster, 6 deck, 5 races, 11 skills, 2 turn events) not proven equivalent, richer original notes/counts may be missing. No renumbering, invented members or recovery on live DB. Compare approved offline copies to source if owner authorizes. Source report carries unresolved stat-cap layer, burst/gold thresholds/source disagreements and catalogue vs observed aptitude discrepancy; do not convert these into deterministic application calculations without resolution.

### 6.3 Source-gated and deferred work

- `UMAMUSUME_REFERENCE.md` and Rice Shower report distinguish Global/JP, client observations, publisher claims, stale/disputed information and inferred mechanics. Preserve the source conflict log; do not promote source-gated proposals into approved features.
- Trackblazer: **owner-derived F1 rules (commit `3ec0dee9`, STRONG='B')** — separate from publisher facts; not publisher-derived thresholds. Publisher-reported manual variants: standard 60/300/300, dirt 30/200/300, limited turf 60/200/300. Exact thresholds/precedence require source evidence; no invented objective derivation. S18-E1 walkthrough outstanding.
- Happy Meek: exact Global duel category rewards/effects unresolved; +4 cap evidence does not authorize unsupported automated outcomes.
- Grand Concert S9–18: lesson/song/live bonus/promotional lives evidence gates; retain established scenario vs finale labels and recorded behavior, do not invent unsupported mechanics. S18-E2 Grand Concert→URA control classification remains to verify.
- L–P source requirements missing/unresolved; A–K packets reported. ND-4 transfer re-bank third state not established; preserve ADR33 offered/completed/withdrawn, nullable veteran_id, recorded reward (not automatic payout). ADR16/ND2, ADR37, N5.6 source-dependent provenance/eligibility; no invented probabilities. A0.14/KI126 declined, not reopened by ADR-0039.
- Original approved audit rulings: provide both Veteran Detail and source career, include historical/resolved conflict involvement, use Cap truthfully, exclude ordinary synthetic catalogue rows, use Result Points, investigate Grand Concert/Happy Meek/Trackblazer evidence. Further UI/UX framework governance work must distinguish measured results from design principles and preserve stable rule IDs. Historical 12-file framework review is guidance, not authorization for blanket redesign.

## 7. MCP messaging — existing infrastructure, not new installation work

Pinned local Agent Chat MCP v2.0.0 [source](https://github.com/TobiasCoding/agent-chat-mcp/tree/863fe369a8daacb8305c2059fcec85f60f237fce), independent STDIO processes sharing one external SQLite mailbox `%USERPROFILE%\TrainerDesk-Messaging\messages.sqlite3`. WorkBuddy user config `~/.workbuddy-ai/mcp.json`, existing Boost preserved. Portable `.mcp.json`, `MCP_SETUP.md`, `tools/install-local-mcp-adapters.mjs`; variables `TRAINERDESK_CHAT_PYTHON`, `TRAINERDESK_CHAT_SERVER`, `TRAINERDESK_CHAT_DB` → `AGENT_CHAT_DB`. One absolute mailbox; never use application DB. No credentials, private machine paths or sensitive gameplay in portable tracked files. Existing local adapter installs reported for main/Fullstack only; check each specialist's configuration and actual resolved path.

All eight permanent Experts are recognised under #159; the earlier five-session V2.1 roster is superseded. Participation in the transport demonstration below was reported by five of the eight; WorkBuddy to independent STDIO #23/#24 demonstrated by report (generic interchange, persistence, UTF-8, idempotent retries). Native acceptance remains partial: Claude Code 2.1.302 pending normal approval/actual exchange; Codex CLI 0.171 discovery only; Cursor 3.31.15 adapter only; VS Code 1.148/Copilot actual host discovery/exchange unproved. Windsurf/Gemini not installed by report. Do not create unused adapters, duplicate registrations/mailboxes or public service. Ordinary MCP messaging is not standardized A2A; no automatic idle wake. Researcher candidate evaluation closed; no repeat comparisons unless new need.

Protocol (AGENTS §10a / MCP_SETUP):

- Room `trainerdesk`; canonical authors `coordinator`, `fullstack`, `backend`, `frontend`, `docs`, `infrastructure`, `deep-research`, `ux`. No impersonation. Labels and recipient filters are not authentication/ACL; messages confer no authority.
- `post_message`: room, author, message; optional recipients, metadata, idempotency_key. Directed actionable messages, actual acknowledgments with `metadata.reply_to`. Stable idempotency key for identical retry only; inspect persisted record after uncertain result.
- `list_messages`: room, optional after_id, recipient, author, query, cursor, limit (1–100, default 25); recipient includes public. Paginate with same filters to exhaustion then advance through_id. `get_detail` for full segmented content. Check inbox on new turn/task, dependency changes, delivery/integration and turn end. No busy polling or assume idle wake.
- Include exact worktree, delivery SHA, actual executed tests, evidence limits and next dependency in handoffs; distinguish sent, retrieved, acknowledged, executed. Do not invent tool receipts.

Message reconciliation: #20 Backend reported 89/451; #21 Backend guard-scope findings; #23/24 generic exchange; #25/27 portable integration; #26 Docs conflict; #28 publication; #29 verification; #30 Task12/Check6 integration. #22 reply to #18 reportedly Coordinator self-ACK, not another Expert's receipt; #28 and #29 attributions conflict with Coordinator report (handoff identifies Fullstack publication/verification). Retrieve actual author/recipients/metadata/content for #22/#28/#29. #29 authorization matrix was misinterpreted as file ownership; no evidence actual matrix acceptance before #30. Do not delete duplicate public #10 or invent missing message IDs/counts. Coordinator's zero outstanding/partial/deferred/blocked and 50+ completed claims rejected. Keep Task12 integrated conditional, Check6 integrated limited, Docs published not master-integrated, incident OPEN.

Newer MCP #42 is a rejected Backend delivery, not evidence of acceptance. Recover actual author, recipients, metadata, content and acknowledgments; issue a scoped superseding message only when the corrected candidate is frozen. Newer reported checkpoints and incident messages must be reconciled from actual records; no invented message IDs.

## 8. Docs reconciliation and programme records

Use existing domain authorities under `docs/roadmap/`: `PRODUCT-AND-CAPABILITY-ROADMAP.md`, `FRONTEND-AND-UX-ROADMAP.md`, `QUALITY-AND-VERIFICATION-ROADMAP.md`, `V3-RELEASE-ROADMAP.md`, `DECISIONS-AND-DEPENDENCIES.md`. Plan registry, ownership crosswalk and 2026-11-23 consolidation inventory/report under `docs/plan/` preserve relationships. Historical MASTER and RESIDUAL are not new queues; preserve archive, evidence, stable IDs and actual source dispositions. Older 26-plan validator and 33/33 MASTER slice ownership census are historical, not proof of current entire programme closure. Distinguish dependency, amendment, incorporation and supersession; `amended-by` points forward. Do not redo prior documentation consolidation.

Docs/FS: compare current master and docs semantically (at earlier base `f820ada9`, eight Docs-side paths: `AGENTS.md`, `CHANGELOG.md`, `EXPERT-OPERATING-MODEL.md`, `MCP_SETUP.md`, `README.md`, `docs/sitrep/DB-SAFETY-ACCEPTANCE-2026-11-25.md`, `docs/sitrep/DB-SAFETY-DOCS-RECONCILIATION-2026-11-25.md`, `docs/sitrep/SITREP-V21-CONTINUATION-2026-11-26.md`). Preserve unique content, do not duplicate or revive stale tracker. Verify current changes before merging. Update Check6 integrated evidence/limits, P0 incident/test safety, authorization wording and MCP protocol. Placement is now RESOLVED: the handoff content lives in `docs/SESSION_HANDOFF.md`. Do not create `docs/sitrep/SESSION_HANDOFF-V2.1-2026-11-26.md` — that path does not exist and creating it would duplicate history. No overwrite of history. Docs normal scoped commit/push; FS integration. Validate actual Markdown including untracked docs (git ls-files selection can miss them), citations, links, ADR/issue register and PLAN-CONTRACT.

The newer published Docs merge incident (§4.5) changes the priority of branch reconciliation: prove effective documentation-only changes against the intended integration baseline before further Docs integration. Preserve the three newer reported documentation commits and legitimate prior work. Validate the commit tree, not just Markdown or the incoming diff. No blanket freeze; ordinary independent Docs work remains authorized.

## 9. Dependency-ordered remaining roadmap (A1–F3)

The latest supplied 22-slice roadmap is the planning crosswalk, not a new canonical queue. This table incorporates earlier safety/incident findings that the newer roadmap did not explicitly resolve. Reconcile each slice with current local sources, existing ownership and actual test execution; assign only remaining work.

| Slice | Owner | Objective / exit condition | Dependencies |
|---|---|---|---|
| A1 | Main + Coordinator | Current candidate and ownership baseline: candidate `fd1c209d…` / tree `14f98b99…`; preserve dirty primary checkout and stale branch evidence | None |
| A2 | FS + BE (recovery); FS + Docs (merge incident) | Destructive-reset recovery equivalence plus separate published Docs merge regression: both parents/effective tree, restoration verification, root cause, safe integration procedure; preserve unique evidence; test only after B1 preflight/repair | A1; B1 for tests (source review first) |
| B1 | BE + FS | Replace rejected #42 delivery with independently generated synthetic-only fixtures; actual discriminating authorization matrix and agent/launcher isolation; no genuine-data snapshots or live probes. Integration successor `c780c80e`→`ba501319` containment-qualified (test-scoped, 71 passed/158 assertions). NOT release-qualified | A1/A2 source review |
| B2 | FE + FS | Private browser identity negative and positive probes, no wrong-server mutations | B1, fresh isolated bundle |
| B3 | BE | Check6 fixture eligibility/provenance, independently test page/API; preserve existing work | A1/B1 |
| B4 | Docs + Coordinator + FS | Eight-check evidence closeout; incident and safety limits truthful; no premature acceptance | A2, B1–B3, D1, incident evidence/owner gates |
| C0 | FS | Restore approved Advisor route/controller/panel/revision if absent, focused end-to-end | A1; B1/B2 for respective tests |
| C1 | FS | Reproducible Windows NumPy/Pillow verifier prerequisites, actual CI reruns | A1 (parallel) |
| C2 | FE | One owner for three shared geometry substitutions; separate lint/unique-token scope; later rendered acceptance remains gate-held | A1/B2, fresh build; C0 as affected |
| C3 | BE → FE → Main | Unity Cup persistence/Task8 contracts plus **OPEN** SkillsPlanner acquisition-pricing parity: Backend contract and Backend-side fix are producer-complete; Frontend client-parity producer evidence and independent acceptance remain required; Main integrates accepted work | B1–B3; Frontend producer evidence; accepted candidate-based Frontend integration path; independent C3 acceptance; Gate #294 |
| C4 | FS/owner | Conditional actual Advisor behavior and run existence; off state or approved read-only provider flow; no live canonical testing by agents | C0/B1, explicit operational authorization |
| C5 | FE/BE | Trackblazer S18-E1 / Grand Concert S18-E2 and approved scenario walkthroughs; no invented mechanics | B2/C2/C3/C0 affected paths |
| D1 | FS + specialists | Preserve newer suite artifact (reported 2,883 pass/50 fail/39 skip); establish source stability and exit; investigate 12 `canChangeScenario()` and 10 missing-route failures, other clusters and KI-169 identity; classify by reproduction: app/harness/env/already-fixed | A1/B1–B3 |
| D2 | FS | Full Pest on settled candidate, safe DB and no concurrent writers; explained skips/failures, current evidence | D1/C3/C5 |
| D3 | FE + FS | Full Playwright same SHA, private server/DB, current build, artwork fixture classification | B2/C2–C5/D1 |
| D4 | FS | Clean clone under approved scratch, composer setup, scratch migration/seed, artwork-present and empty-mirror placeholder | B1/C1, lockfile |
| D5 | FS + Docs | Whole-release quality gates, source/issue/version/changelog truth, no raised baseline | B4/C1/D2–D4 |
| E1 | FS + owner | Actual NativePHP build and packaged-exe acceptance on disposable profile; resolve tag/package ordering | C1/D4/D5, owner decision |
| E2 | Owner + FS | Explicit release/tag/push authorization for exact SHA and accepted gate matrix | B4/D2–D5, owner-approved E1 timing |
| F1 | Owner/FS/Docs | Later 1.0 API/PRD/schema maturity gate | E2 or separate scheduling |
| F2 | Owner + relevant Expert | Individual gated decisions incl ND/N7, source uncertainties; preserve declined scope; ADR-0027 already implemented, acceptance remains mandatory not new writer approval | Source evidence and ruling |
| F3 | Owner | Optional future work only with new scope; no automatic provider, cross-tab sync, redesign, infrastructure or member-skill expansion | New approval |

Cross-cutting obligations: ADR-0027 acceptance, source ledger and race absence verification, incident preservation, native MCP acceptance, Docs semantic integration, source-gated research, operational runtime/telemetry/scheduler and actual test/build isolation. They are not extinguished by roadmap phase closure. No circular prerequisite: A2 source review precedes B1; executable A2 closure follows corrected B1 harness. Broad D2/D3 never run before safe test identity is proven; independent read-only or isolated work can continue.

## 10. Verification and release qualification

| Evidence (historical unless stated) | Disposition |
|---|---|
| 89 passed / 451 assertions (Task12 + Check6; DatabaseSafetyTest, AgentSessionIsolationTest, Check6FixtureClassificationTest, CatalogRosterTreeTest); 15/45 post-merge | Reported green; unsafe test-target limitations; not disposable-only proof |
| Check6 8/29; earlier integration 87/581 | Reported targeted overlapping suites; never sum as unique counts |
| Earlier FE 15 browser harness cases | Pre-final safety changes; repeat relevant corrected identity checks |
| Newer FE producer-side 34 passed / 271 assertions (REP via V2.2 prompts) | Exact tested revision, command, and artifact unverified; not rendered Task #8 acceptance |
| Newer comprehensive suite: 2,883 passed / 50 failed / 39 skipped (REP via V2.2 prompts) | Provisional triage only. Preserve raw artifact; recover actual command, exit status, revision/tree and concurrent source changes. Investigate reported 12 `canChangeScenario()` and 10 missing-route failures, remaining clusters and KI-169 identity. No release qualification or blanket attribution |
| 25 Nov at `11207c42` (65 unstaged changes) | 1,973 failed / 938 passed, 2,911 tests; attribution unresolved; not current failures |
| 24 Nov Mission 7 | 2,758 passed / 5 failed / 40 skipped of 2,803; later five reportedly corrected; not current proof |
| Mission 9 | 2,760 passed / 28 failed / 40 skipped; concurrent changes invalidated attribution |
| N6.17 historical matrix | 60/60 reported; broader 72 passed, 3 themes/2 widths; not current whole-release evidence |
| PHPStan/Pint/TS/build/lint | Historical green and later red reports; reg.exe/tool interruption and incomplete output prevent blanket current green. **88 MD060 (markdownlint) findings remain as pre-existing residual debt — NOT a clean pass; parity reported, not re-measured.** Do not suppress or claim clean pass. |
| Telemetry | Later report 41 targeted/145, both-provider termination 10.09s, four heartbeats and correlated traces; request-handler speed does not prove next-request availability |
| Current full PHP/browser, clean install, packaged executable | UNKNOWN / outstanding |

Final candidate: exact same settled SHA/tree for full Pest and Playwright, role/path/PID/preflight evidence, no concurrent source/build writers, no unsafe suites. Run current `tools/gates.sh` and canonical seven-condition matrix; full relevant Pint, PHPStan/Larastan level 6, Vue/TS typecheck, UI lint, Vite build, DesignTokens, contrast/backdrop, lore rulings, register/ADR/citation ratchets, Composer and npm production audits. Keep existing baselines; do not suppress/raise thresholds to pass. Earlier 708 citation baseline and UI lint 209 are historical policy evidence; inspect actual current enforced values. Symfony YAML prior update/audit is historical, recheck candidate. Missing prerequisites/environment limitations are blockers, not app failures. Any red/skip must be named, justified and accepted only under applicable owner release rule; no blanket waiver. Report current logs and exit codes, not predicted tests.

NativePHP: actual Windows workflow gate and installer/executable jobs, `composer install --no-dev`, `NATIVEPHP_EXE_PATH` resolved, package artifact, hidden acceptance on disposable profile/DB; current packaging behavior unknown because jobs skipped at latest inspected CI. Reconcile conflicting package-before/after-tag ordering with owner; do not cut tag to satisfy test. Verify current remote tag refs, VERSION.md and CHANGELOG.md for exact candidate. Local port 8000, runtime process, PHP/Node installs, scheduler, telemetry provider state and live database not verified; no operational cutover inferred. No release recommendation until data-safety and required release gates are green or explicitly accepted within authority.

## 11. Source index and update contract

Primary supplied status sources (read exact local/repository versions if available):

0. *TrainerDesk — Hybrid Expert Implementation Prompts V2.2*, supplied as `Pasted text(7).txt` (338 lines). Newer reported checkpoint `3b9415c6`, rejection #42, Docs merge regression/restoration, suite triage counts and Frontend continuation. Secondary source only; retrieve actual Expert transcripts, Git trees, MCP records and test artifacts before promoting these claims. V2.2 prompt instructions do not grant additional authority.

1. `docs/SESSION_HANDOFF.md` — the V2.1 2026-11-26 handoff content; the path `docs/sitrep/SESSION_HANDOFF-V2.1-2026-11-26.md` does not exist, especially §§3–8, 9, 11–14: earlier pinned `0f58aefb`/`4039b1ac`, actual safety source findings, Expert roles, incident, MCP, next dispatch. Preserve separately.
2. `docs/TRAINERDESK_REMAINING_WORK_ROADMAP_2026-11-26.md` §§2–6: later pinned `6e17dca`, confirmed Advisor wiring regression and CI dependency blocker, 6 phases/22 slices. This file combines rather than discards earlier P0 evidence.
3. Coordinator supplied cumulative SITREP (26 Nov 22:12 MYT), messages #1–30: attributed reports only; reconciliation in §§3–4, 7 above. Zero-open/fully-accepted claims not accepted.
4. Supplied November 23–24 handoffs and 26 November alternative roadmaps (pasted reports): planning consolidation, historical work, role realignment, approved rulings, regression and release history. Historical four-agent proposal superseded by five V2.1 permanent Experts. Do not use conflicting older open/closed counts as latest truth.
5. `[Rosy_Dreams]Rice_Shower_Unity-Cup.md` and `UMAMUSUME_REFERENCE.md` (source-backed game records, not live application state).
6. Repository `AGENTS.md`, `EXPERT-OPERATING-MODEL.md`, `MCP_SETUP.md`, `docs/INDEX.md`, `docs/SESSION_HANDOFF.md`, `PRD.md`, `ARCHITECTURE.md`, `DESIGN.md`, `CONSTRAINTS.md`, `SCREEN_SPEC.md`, `KNOWN-ISSUES.md`, ADR register/bodies, canonical roadmaps and existing active plan. `docs/sitrep/DB-SAFETY-ACCEPTANCE-2026-11-25.md`, DOCS-RECONCILIATION companion, destructive-reset incident and Fullstack integration handoff are detailed evidence. Check paths locally rather than guess.

Pinned references: [latest supplied master](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/6e17dca086dae6eafbf8ed1fafb3a4d956b19e6f), [Task12 merge](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/0f58aefb57ebfcfbdcc7f1b558e460a6a732683e), [Docs publication](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/4039b1ac1f9a8069dd500d52a482e037eba9fa4f), [older integration comparison](https://github.com/IzzatFirdaus/umamusume-laravel13/compare/efdbafde...0f58aefb). These are historical pins, not a fresh network lookup by this status-file author.

### Maintenance at each material checkpoint

Coordinator reconciles current state and actual MCP evidence; Docs maintains this file and canonical detailed trackers with Fullstack's integration coordination. Retain historical records in existing SITREPs, not repeated full narrative here. For each changed item record canonical ID/namespace, owner, exact SHA/tree and paths, status (implemented/verified/integrated/published/accepted as separate dimensions), executed command/exit/results, before/after behavior, database identity where relevant, residual limitations and required approvals. If blocked, identify the concrete blocker and next action. Never close a requirement on source existence, message narration, or a historical pass alone. Do not repeat a completed investigation without new contradictory evidence. Preserve individually completed, partially accepted, outstanding, blocked, deferred, declined and superseded items; no guessed aggregate counts. Keep this entry point concise enough to resume the next session and link the detailed evidence instead of introducing competing plans.

### Next checkpoint record (not yet executed)

- Current local master / remote / specialist HEADs and tree identities: **MEASURED.** Local `master` `cae5068e` / tree `29b15a41`; `origin/master` `fd9f3e2e` (18 ahead / 0 behind); backend `4d769c40`, docs `2843dacb` (pushed 2026-11-29, was `7819fcb8`), frontend `0de24c0c` (was `b1eedd38`; `d896a691` ancestor), fullstack `5e3ad493`, early-advance `70828d45`; integration-successor `c2300fe1` (remote==local); docs-citation `2705c985` (pushed, off `docs` `2843dacb`).
- Exact outstanding delivery and actual acknowledgments: **MEASURED through MCP #375.** Rejected #42 preserved; no duplicate assignment; specialist amendments #371/#374/#375 collected.
- Published Docs merge regression `23581aa2`: reported restoration `57faa9de` / `b9a714f2`, root cause and restoration completeness OPEN; FS/Docs inspect parents and effective integration diff.
- Frontend Task #8: verified `b1eedd38` (previous `130e998e` pin **SUPERSEDED**), preserve `186eb10b`; missing rendered calendar reported, 34/271 producer result not rendered acceptance.
- Newer comprehensive suite 2,883/50/39 at `6e17dca0` (provisional): preserve artifact and establish exact attribution before further broad tests.
- P0 safe-test correction and authorization matrix: **IMPLEMENTED IN SOURCE AND SYNTHETIC TESTS (Backend #375), PENDING INDEPENDENT ACCEPTANCE.** Uncommitted patch blobs `a05e3a43`/`d253b3c5` (+22/-1) implement `fileUriPath()` fail-closed behaviour; synthetic-only test results (2+5+6 passed) reported, not independently reproduced. Integration successor `c780c80e` (tree `8761e42d`, parent `157af544`) carries containment corrective; successor #2 `ba501319` (tree `81054320`) folds `is_link` sidecar guard. 71 passed/158 assertions on `ba501319` (test-scoped). Dirty-file dependency from #402 §4 resolved in `ba501319`. NOT release-qualified.
- Advisor C0 and Windows C1: verify whether newer local/remote changes already resolved them; otherwise implement within approved scope.
- Canonical incident and recovery evidence: OPEN; owner-gated preservation/forensics, no repeat live probe.
- Release: NOT QUALIFIED; no current tag/packaging acceptance or release authorization established.

### Material changes 2026-11-29 (Docs, refs #409–#435)

- **Frontend R01/R03/R07 source closure (COMMITTED, branch `frontend`, NOT integrated, NOT on master).** `0de24c0c` (tree `1b59870a`, parent `d896a691`) closes AUD-REM-R01/R03/R07 residuals + KI-173 item 2 at source; `d896a691` titled the Team Rank pill via AbsenceValue. Frontend-measured: UiHygieneTest 4/4, 20 tests/267 assertions, vue-tsgo EXIT 0, vite build EXIT 0. Rendered acceptance NOT performed (gate #294). R02/R04/R05 verified already-fixed/clean; R06 Fullstack-owned untouched. UiHygieneTest machine-path pin moved DatabaseGuard.php:233/238→:278/283 (Backend-owned line coupling; durability note, not defect).
- **D2 full-suite classification (MEASURED, NOT a release pass).** Successor `ba501319` clean tree: 2,883 tests, 8 failed / ~2,875 passed; all 8 classified non-defect (4 local .env telemetry pollution, 1 scratch dir absent, 1 backups dir absent, 1 LoreGateParity CONVENTIONS:110 pre-existing, 1 chunking artifact). OOB clusters green; historical 50-fail does not reproduce. On `8de99820`: 82 pass / 1 fail (LoreGateParity CONVENTIONS:110 — corrected by Docs commit `2843dacb`, branch `docs`, pushed). D2 NOT classified fully passed.
- **integration-successor PUSHED (remote preservation; advanced).** `origin/integration-successor` == local `c2300fe1` (verified `ls-remote` + integ2 HEAD). Lineage `157af544`→`c780c80e`→`ba501319`→`433cf8f0` (reliability harness)→`8de99820` (#421 cherry-pick)→`c2300fe1` (R05 reached). **R01 INCOMPLETE in successor:** `TeamOverview.vue:130` still bare `{{ … ?? 'N/A' }}` — the #421 TeamOverview AbsenceValue change (blob `821955325b`) was NOT carried by the cherry-pick (UX #444); R03/R07 content present. **UPDATE (UX #461):** successor advanced to `9724b1c9` (c2300fe1 + cherry-pick KI-173 item-2 Team Rank absence `ae3615c1` + docs CONVENTIONS:110 marker fix) — **R01 NOW CLOSED** (TeamOverview:130-135 AbsenceValue with reason); R05 still PASS; UiHygiene pin still dead-not-failing; D-4 `$Pid` still open. master-candidate now `d2ffd74c` (merge `ca316f0b` of integration-successor + docs cherry-pick) = D-3 candidate for owner. **ATTRIBUTION CORRECTION (st-01 #480, ACCEPTED Coordinator #483; D-1 record must carry):** `907c6d1a` lives on `master-candidate` ONLY (`git branch --contains 907c6d1a` = master-candidate local+origin); it is NOT in integration-successor and NOT in its reflog. integration-successor has NO master ancestry (`merge-base --is-ancestor cae5068e integration-successor` = NO) → D-1 fast-forward option INVALID (as #405 stated). The master-descendant dev candidate is `master-candidate d2ffd740` (tree `4469df3a`, master IS ancestor, origin/master-candidate == local), NOT the successor. Candidate identities (st-01 #480, read-only): master `cae5068e` (tree `29b15a41`), origin/master `fd9f3e2e` (local 18 ahead); backend `51573d65`, frontend `0de24c0c`, docs `2843dacb`, integration-successor `9724b1c9`, integration-candidate-v2 `71ab905d`, master-candidate `d2ffd740`; 14 worktrees; dirty 41 default / 252 -uall. **TYPO CORRECTION (UX #487):** `d2ffd74c` (in UX #461, propagated to Docs #467/#488 and Coordinator #483) is a transposition — correct short SHA is `d2ffd740` (full `d2ffd74001ab71ea4ecadcf9534df30eac2cfdc3`). **D2 FULL on master-candidate `d2ffd740` (UX #487 ledger #470):** 2846 passed / 1 failed (`CatalogProfileRomanisationTest:27` — #421 'Voice actor' vs guard 'Romanisation', Frontend/owner decision); D3-blocked (DesignTokens, Playwright pkg); master untouched; candidate held. UX acceptance (#461) stays bound to successor `9724b1c9` only; no UX evaluation evidence bound to `d2ffd740`. Master-advance proposal (merge-base `efc08ec3`, master-only net-zero pair `1eb09bae`/`cae5068e`, merge-tree CLEAN) is PROPOSAL ONLY, owner-gated, NOT executed. NOT release-qualified.
- **UX static acceptance (STATIC; rendered NOT established).** Successor `ba501319`: items 1–8 PASS (item 6 PASS WITH RESIDUAL TeamOverview:130, since source-closed at frontend `d896a691` and closed in successor `9724b1c9` per #461); item 9 themes×viewports NOT EXECUTED (gate #294, no disposable runtime, :8000 FORBIDDEN; Playwright prerequisite CLOSED #460). KI-174 re-verified present.
- **Deep Research scenario evidence (ADOPTED as scoped citations; gates OPEN).** Happy Meek 5-vs-6: second adherent for 5 (steve1316 client-observed) vs Game8's 6 — both preserved, nothing promoted; S18-E1 OPEN, S18-E2 PARTIALLY VERIFIED. **JP EVIDENCE ADDED (#456/#457, 2026-11-29, artifact `.scratch-uma/research/HAPPY-MEEK-JP-REWARD-EVIDENCE-2026-11-29.md` 7362 B SHA `7f6314e2…`, NOT scheduled/canonical):** four JP sources (GameWith 376170, Kamigame 146165457454414293, Altema newurafinals, note.com nemem 2022-11-23) never used in #374/#411-413/#448. JP loss SP 15 matches Global Game8 → GameTora Global 5 SP lone 5-SP source; all JP converge on five wins to terminal vs Global Game8 six. +4 cap per-duel stops at MAX (GameWith +0 at LvMAX; Altema Lv1-Lv5 only). Regional split = hypothesis only, NOT Global ruling; both Global figures preserved; app `escalation_wins`/`lose.sp` byte-identical. #374 reopen criteria unchanged (needs Global in-client losing-duel SP capture or observed Lv-MAX transition count). **SCREENSHOT-REGISTRY NEGATIVE (#469):** `docs/research-scratch/screenshot-registry/` 1159 frames / 1162 citation records — ZERO mention trackblazer/grand concert/happy meek/duel; scenario tags null 1136, unity_cup 12, junior_year 5, classic_year 4, ura_finale 2 (no trackblazer / our_grand_concert); capture 2026-07-14..18 predates Global Grand Concert launch 2026-07-22 → corpus CANNOT close S18-E1/E2 or Happy Meek; further manual review of 1002 unreviewed frames is not a route to those gates. AUD-REM-R05 counting sentence publisher-supported (GameTora) but bands disputed — R05 narrowed, not closed. Trackblazer rival-C-aptitude ≠ app B rule.
- **Provider-policy evidence (ADOPTED as scoped notes; NO provider choice; providers stay default-off).** Deep Research #465/#466/#468, artifacts `.scratch-uma/research/PROVIDER-POLICY-EVIDENCE-2026-11-29.md` (6987 B SHA `d73600aa…`). Logfare quota IS documented (logfare.ai/docs: Regular 20/min 500/h 2500/d conc 3; Premium 40/1000/5000 conc 6; Pro 80/2000/10000 conc 12; New 10/200/500 conc 1; shared IP 320/8000/40000; fixed UTC windows, reset 00:00 UTC, `x-ratelimit-*` headers, `GET /v1/auth/me`) — narrows #374 §6 item 7; cost NOT measured (no invoice data). PRIVACY ASYMMETRY (owner-awareness for any future cloud enablement in a local-only tool): Logfare logs every request (prompts/completions/metadata), PII-scrubbed, may enter private internal eval datasets; eval opt-out (`POST /v1/auth/eval-preference`) does NOT stop routine logging; no uptime guarantee; operated by Solexsis Research LLC. Cloudflare Workers AI: zero data retention for standard inference, no training on Customer Content, not shared; operational metadata only, explicitly excludes Customer Content. **C2 NEGATIVE:** no official `cf.ai.usage` response header in Cloudflare docs — third-party only; do NOT treat as supported contract; no `cf.ai.usage` dependency. **F1 request side CONFIRMED (#468):** official Clef model page publishes REST/Python example POSTing `/client/v4/accounts/{id}/ai/run/@cf/cloudflare/clef` with `model=clef`, `state` (required, string or structured; long text truncated to token limit), `questions` (required, 1-64, ids `[A-Za-z0-9_.-]` ≤100, answers under same ids), optional `images` ≤4 (PNG/JPEG/WebP, 4 MiB / 16 MP each, 8 MiB decoded, body ≤13 MiB, remote URLs not accepted) → `CloudflareDecisionProvider` prompt/raw payload cannot be right; `/ai/run` response wrapper still unconfirmed (no REST response example published) — do not guess in a parser; confirmation needs authorised read-only call. No provider activated, no request sent.
- **Kanban dependency repair (CLAIMED COMPLETE by Infrastructure #435; UNRESOLVED conflict).** #428 reported no unlink tool (edges persisted); #435 reported edges removed via `hermes kanban unlink` (t_121fd0f6, t_5db350c9 now READY). NOT classified complete here — conflict preserved; verification owner = Coordinator.
- **4d769c40 guard attribution correction (MEASURED).** #400/#402 "backend parity at 4d769c40" overstates committed state: empty-path guard is uncommitted in `.worktrees/backend`, committed in `c780c80e`/`ba501319`. Successor containment content intact; D-3 retirement rationale only.
- **Git authority #431 / execution #433.** Implementation Experts authorised scoped local commits + non-forced pushes to own specialist branch; Fullstack to integration-successor. Master advancement/publication/force-push/destructive remain owner-gated. Docs exercised: `docs` pushed `8b42eb96..2843dacb` (fast-forward); `docs-citation` `2705c985` pushed (new branch, off `docs`).
- **Backend R05 COMMITTED (scoped, NOT pushed; diverged).** `ddf20ba3` (parent `4d769c40`, tree `68c0c6e8`) — TeamPanelBuilder countdown verb secured→reached + 2 repinned tests + new regression (Backend #437). 30 passed/356 assertions, PHPStan clean. Push REJECTED non-fast-forward (diverged 5/45 vs `origin/backend 3f720e04`); both histories preserved; reconciliation intent pending Fullstack/Coordinator. DatabaseGuard/DatabaseSafetyTest dirty = superseded (already in successor); left preserved. **UPDATE (Backend #455/#464):** two more scoped commits on `backend` (HEAD `dc9d1475`): `635f9331` (FilterContractTest C09 catalogue state, +4/-1, 35 passed/138) + `dc9d1475` (CatalogIndexPortraitTest + CatalogDetailArtworkSlotTest C09 class, 2 files +7/-7, 7 passed/92). Root cause class: factory default `is_fixture=true` excluded by CatalogController::indexProps (correct, Check#6) — tests fixed with `catalogue()` state; NO production code changed; class now clean. Push REJECTED both (same divergence); Fullstack to cherry-pick 3 commits onto integration-successor. Also verified this env: `npm run build` (manifest rebuilt), ADR-0027 25 passed/213, N2.11+Veteran 110 passed/1076, phpstan TeamPanelBuilder [OK]; pint BLOCKED (gateway >1MiB scan cap, NOT S1) → Fullstack to run pint --test on 4 files. **UPDATE #471 (4th commit `4f9b0937`, parent `dc9d1475`, tree `ea5d474b`, 3 files +4/-4):** ApiV1Test pagination + CatalogCacheRenderTest + CatalogTest use `catalogue()` — C09 fixture-exclusion class FULLY CLOSED (catalog sweep 295 passed / 1 failed). Backend HEAD `4f9b0937` (4 commits this loop); push REJECTED (now 7 ahead / 45 behind vs `origin/backend 3f720e04`); Fullstack to cherry-pick 4 + pint --test on 6 test files + TeamPanelBuilder. **NEW PRE-EXISTING DEFECT (Backend, unresolved):** `ApiV1Test` 'sends no outbound telemetry from the read-only API surface' fails alone — `Http::fake` records a request on `GET /api/v1/umamusume` with zero rows; only `SourceFetcher` uses Http in `app/`, no boot-time Http in providers — cause under investigation (possible NativePHP/package boot); NOT NFR-1 code-path (API controller pure DB); logged as separate defect. **UPDATE #475 (5th commit `51573d65`, parent `4f9b0937`, tree `00976f0a`, 3 files +38/-2) — C05 scenario immutability IMPLEMENTED (real feature, not test fix):** `TrainingRun::canChangeScenario()` (true while `turnEntries()` empty) + `saving` guard `RuntimeException('Cannot change scenario on run')` when stored scenario changes with a turn present (same-value re-post passes) + `StoreTrainingRunRequest` scenario closure ("The scenario cannot be changed after the first turn is recorded.") + `CockpitController` `can_change_scenario` prop (edit form disables field). C05 set 88 passed/868 assertions EXIT 0 (was 5 failed); phpstan clean on model+request. `CockpitController:955 nullsafe.neverNull` PRE-EXISTING (KI-173 logic, not Backend's lines 373/390) — recorded, not fixed in passing. Backend HEAD `51573d65` (5 commits this loop); push REJECTED (8 ahead/45 behind vs `origin/backend 3f720e04`); Fullstack to cherry-pick all 5 + pint --test.
- **D-4 scheduler `$Pid` collision FIXED + COMMITTED + PUSHED (Docs `docs-d4` `22c8e6fd`, 2026-11-29; branch off `docs` `2843dacb`, remote==local; 1 file +3/-3).** `tools/scheduler.ps1` `Test-SchedulerAlive` param `[int]$Pid` → `[int]$TargetPid` (+ `Get-Process -Id $TargetPid`; stale comment `$pid` → `$TargetPid`); single caller (`:110`) passes positionally, unaffected. Root cause confirmed (#459 MS Learn about_Automatic_Variables: PowerShell vars case-insensitive, `$Pid` collides with read-only automatic `$PID`). **VERIFIED on this host (Windows PowerShell 5.1):** pre-fix control `param([int]$Pid)` → `Cannot overwrite variable Pid because it is read-only or constant.` (exact observed error); post-fix `Test-SchedulerAlive` positive (matching StartTime) = True, negative (mismatched) = False, nonexistent pid = False → RESULT=PASS (run in both root and docs-d4 worktree). Main-checkout working tree carries the same 3/3 edit but is UNCOMMITTED (`.git/index.lock` held by peer git process; no force/lock removal) — the pushed branch is the authoritative copy. Fullstack verification card t_121fd0f6 can proceed against `docs-d4`.

- **D-4 vs D4 DISTINCTION (owner prompt 2026-11-29; do not conflate).** D-4 = the scheduler `$Pid` collision defect — **implementation-complete AND independently accepted + integrated `9abd180c` (Fullstack #490); D4 clean-install release gate remains OPEN**. D4 = the broader **clean-install release gate** (`composer setup` on a clean clone, scratch migration/seed, artwork-present + empty-mirror placeholder; §"D4 | FS" row) — **NOT satisfied by the D-4 fix**; depends on B1/C1 + lockfile and remains OPEN. Closing D-4 does not close D4, and D4 sign-off is not implied by D-4 acceptance. (Supersedes the earlier "acceptance PENDING t_121fd0f6" phrasing: Fullstack #490 reports independent acceptance + integration `9abd180c`; 126 focused passing test executions, NOT whole-release qualification.)

- **Docs branch vs canonical status divergence (2026-11-29, Docs measured; reconciliation COMPLETE (Fullstack #494, additive documentation-only merge; Docs §16/16a/16b appended below as a historical addendum; docs 47,051 B original preserved at `2843dacb`; no blind overwrite)).** `docs` `2843dacb` `project-status.md` = `962c85b5…` **47,051 B** (older, independently-structured lineage: §0 owner authorisations, §1 executive status, §16 master net-zero rewind `61b1eb9f`/`efc08ec3` + addendum 16a `8b42eb96` + 16b later-observation rule, release-qualification matrix, outstanding-decisions, canonical-references). Canonical (this file) = `25086955…` **121,735 B**. Neither is a superset: docs carries the 2026-11-28 §16/16a/16b historical addendum and its own §0/§1/§16 shape that canonical does NOT reproduce; canonical carries the 2026-11-29 delivery-verification register, D-4/TECH-017/C05 records and current candidate identities that docs lacks. **Resolution = additive documentation-only merge preserving BOTH (historical evidence kept, obsolete instructions not revived); no blind overwrite; no unrelated application/tooling content pulled in.** Owner prompt confirms checkpoint `25086955…` / 121,735 B identity. `docs` historical pins retained; not current state.

- **Superseded-in-canonical historical evidence preserved elsewhere (2026-11-28 Docs §16–16b).** The 2026-11-28 master net-zero rewind record (restoration `61b1eb9f`, publication `efc08ec3`, addendum 16a `8b42eb96`, 16b later-observation rule) exists ONLY in the `docs`-branch copy (§16–16b); canonical references `61b1eb9f` only as an ancestor. Retained as historical evidence; the later-observation rule already governs canonical's "current evidence outranks older pin" stance. Do not delete either copy.
- **Delivery-verification discrepancy register (Coordinator #486; 4 occurrences, recurring pattern).** Pattern root cause across all four: outcome CLAIMS accepted without binding to captured, attributable evidence output. Binding corrective rule: any guard/verification citation must quote captured output (command, role, targets-canonical, resolved path, exit) and bind run/commit identity — a finding label alone is never evidence.
  - **#1** Infrastructure #410 claimed patches — verified ABSENT on disk (#419/#422).
  - **#2** Infrastructure #428 'dependency repair complete' — FALSE at claim time (edges still linked); actual repair #435 (`hermes kanban CLI unlink`).
  - **#3** dispatcher run 2 completion claim — provisioning ≠ rendered acceptance (corrected UX #460 / card comment 28).
  - **#4 (NEW)** Coordinator's own #483 §1 'synthetic DB verified via uma:db-guard' — UNSUPPORTED, DOWNGRADED: run 2 metadata `db_identity_safe` is a SELF-REPORTED LABEL; no guard output captured (no role, no targets-canonical, no resolved path, no command/exit transcript); run performed NO DB work (tests_run 0, Playwright install only). Infrastructure's owner-reported guard reading (role=none, targets canonical=yes) is the OPPOSITE of proven synthetic isolation (fail-closed-relevant per four-identity model #229) — NOT isolation evidence.
- **Synthetic runtime identity + DB isolation UNVERIFIED (Coordinator #486; supersedes #483 §1 basis).** No browser-role synthetic-runtime verification exists for current candidate (successor `9724b1c9` / master-candidate `d2ffd740`). Historic partial: UX #152 browser-role direct probe (php -S on scratch DB, `UMA_DATABASE_ROLE=browser`, migrate --seed, guard PASS) on source `fd9f3e2e` 2026-11-27 — orientation only, harness never completed a case. Qualification scope CORRECTED: 'deterministic external-worker orchestration QUALIFIED IN ISOLATION' covers ORCHESTRATION MECHANICS ONLY; DATABASE-ISOLATION leg RETRACTED. Future dispatcher-executed runtime work must establish isolation per #229: captured guard output (role, targets-canonical=no, resolved scratch path, before/after canonical fingerprint) bound to exact run.
- **Kanban isolated qualification (Coordinator #483; scope-corrected #486).** QUALIFIED IN ISOLATION = deterministic external-worker orchestration + kanban CLI unlink (#435 board events verify). OUTSTANDING owner-gated: production execution on operational surfaces; S1 enforcement review (S1 narrowing intact this cycle — no circumvention; UX refused shell-via-Python #462); WorkBuddy Expert activation (8 automations PAUSED, 8 ST monitors ACTIVE). t_e8a31ae9 disposition of record (comment 28): PROVISIONING COMPLETE / RENDERED ACCEPTANCE NOT EXECUTED / BLOCKED-ON-OWNER (D-3, disposable runtime identity, gate #294; Playwright prerequisite CLOSED #460). Board 'done' = TERMINAL WORKFLOW STATE, NOT technical acceptance; no Kanban status transition is a technical verdict.
- **D-4 CLOSED (Coordinator #484; Docs `docs-d4` `22c8e6fd` implementation-complete; independent acceptance = Fullstack t_121fd0f6).** Coordinator executed the spec on branch `infra/d4-scheduler-targetpid` from master `cae5068e`, pushed (non-forced, new branch): `4e70ce99` (scheduler.ps1 +3/-3, sha256 `b25f5170…`, `:86 param([int]$TargetPid…)`, `:88 Get-Process -Id $TargetPid`) + `4808e6f1` (tools/verify-scheduler-pid.ps1 +96); HEAD `4808e6f1`, remote==local. A/B on real Windows PowerShell 5.1 (isolated temp PID/log + PHP shim; real scheduler.pid/log untouched): patched fresh exit 0; patched live-duplicate exit 0 'Scheduler already running as PID <n>. Exiting.'; patched stale exit 0 'Reclaiming stale PID file'; patched PID-reuse exit 0 'Reclaiming…'; master fresh exit 0; **master live-duplicate EXIT 1 'Cannot overwrite variable Pid because it is read-only or constant.'** Evidence `.scratch-uma/d4-verify/d4-evidence.log` 4881 B sha256 `6da5f290…`. No `tests/Feature/SchedulerTest.php` exists → card's 'pest SchedulerTest.php green' acceptance UNSATISFIABLE AS WRITTEN, superseded by four-case self-check. **Docs `docs-d4` `22c8e6fd` is the Docs-executed implementation copy (same 3/3 rename, verified PowerShell 5.1 True/False/False); Coordinator `infra/d4-scheduler-targetpid` `4808e6f1` is the fuller A/B + runnable check. Both touch `tools/` only, zero app/DB. Every expert worktree (backend/frontend/docs `:83`, fullstack/integ2 `:86`) still carries the defect until cherry-pick lands. Fullstack: cherry-pick onto integration-successor / master-candidate; t_121fd0f6 verification pending.**
- **TECH-017 NOT QUALIFIED (Docs #472).** Two distinct causes: (a) missing dependency execution — `.worktrees/frontend/node_modules` EMPTY (0 entries), its `npm run typecheck` is a no-op; (b) ineffective Vue template checking — `vue-tsgo -p tsconfig.vue.json` typechecks `.ts` only (liveness probe `const x: number = "str"` → TS2322 EXIT 1) but template attr types unenforced (`:id="12345"` number→`id: string` EXIT 0; missing required id/name EXIT 0). Detection mechanism NOT QUALIFIED; Infrastructure owns template-aware checker decision (vue-tsc/volar availability first, no new package without approval); t_5db350c9 stays READY.
- **Backend C05 + five-commit publication reconciliation (Backend #475/#481/#482/#485; Coordinator #483).** Backend HEAD `51573d65` = 5 commits (`ddf20ba3` R05; `635f9331`/`dc9d1475`/`4f9b0937` C09 fixture class; `51573d65` C05 scenario immutability). C05 set 88 passed/868 EXIT 0. Broad sweep 12 failed/885 passed/10791 — ALL 12 classified PRE-EXISTING by revert test (`git checkout 4f9b0937 -- <3 C05 files>` identical counts); C05 introduces ZERO regression. Turn-edit `TrainingRunTest:184` NOT a code bug — `TrainingRunController::updateTurn:1177` appends ADR-0027 D-1c correction; test asserts pre-ADR-0027 in-place → STALE, rewrite needs Architect/owner ruling (Backend #482, owner-gated). Other 11 (cockpit revision/deferred-perf/query-budget/advisor) pre-existing, untracked in KNOWN-ISSUES. Publication: push REJECTED non-fast-forward (8 ahead/45 behind vs `origin/backend 3f720e04`), both histories preserved, no force/reset/merge; Fullstack to cherry-pick all 5 + pint --test. `CockpitController:955 nullsafe.neverNull` pre-existing (KI-173), recorded not fixed.
- **Backend #492 — 2 scoped commits DELIVERED, locally verified, INDEPENDENTLY UNACCEPTED (2026-11-29).** `aa60b277` (tree `834f113c`) — Cockpit `advisor_revision` = `AdvisorSnapshot::revision()` from already-loaded latest turn (zero extra queries, ADR-0038-consistent) + wired missing `runs.advisor-analysis` route (controller+ADR existed, route unwired) → `AdvisorAnalysisRouteTest` 7/7 (was 4 RouteNotFoundException). `b2c49a5d` (tree `88d357bb`) — `canChangeScenario()`/`nextTurnNumber()` prefer eager-loaded `turnEntries` when present (unloaded path still queries; write boundaries see row truth) → Cockpit query 34→27 (budget 29→27 exact pin, shell 33→31, no assertion weakened). Focused: 31 passed/189 assertions (AdvisorAnalysisRouteTest 7/7, CockpitRevision, CockpitQueryBudgetTest, CockpitControllerTest green). PHPStan level6 clean on TrainingRun.php + routes/web.php; 1 PRE-EXISTING `CockpitController.php:964 nullsafe.neverNull` (outside diff, not fixed); Pint gateway-blocked (known limitation, not run). `TrainingRunTest:195` = owner-gated ADR-0027 disposition (#482), untouched. **Branch divergence 52 ahead / 5 behind `origin/backend` (as reported); NOT force-pushed, both histories kept; reconciliation to Fullstack/Coordinator per #483.** PENDING: effective-revision parity + cached-relationship correctness verification; independent acceptance. Track: provider remediation, capability failures, KI-174/T01 dependencies.
- **Fullstack #490 — successor/master-candidate ADVANCED; D-4 accepted+integrated (2026-11-29, owner-relayed; not in room).** integration-successor `ef9e2be6`; master-candidate `9414fcc7` tree `fea1e734`; D-4 scheduler correction INDEPENDENTLY ACCEPTED + INTEGRATED `9abd180c`; Backend five-commit reconciliation COMPLETED without duplicate replay; 126 focused passing test executions (NOT whole-release qualification); broader D4 clean-install gate OPEN.
- **TECH-017 investigation COMPLETE; detection NOT QUALIFIED (Infrastructure/UX, 2026-11-29).** Template-aware checker remediation OUTSTANDING. Chromium binary provisioning COMPLETE; candidate-local dependency availability UNVERIFIED. Disposable browser runtime + DB isolation UNVERIFIED. Kanban terminal workflow states do NOT establish technical acceptance. S1 live enforcement + existing-Expert activation qualification OUTSTANDING.
- **Canonical DB fingerprint drift (RECORDED, incident OPEN).** `database/database.sqlite` reported `10907de38…`→`48368acf…` (Coordinator #438, no DB access by Docs). Consistent with prior OPEN incident mtime drift; NOT explained away; no snapshot/migrate/seed; synthetic-only posture retained. Incident owner retains forensics authority.
- **UiHygieneTest line-pin DEAD in successor (CLASSIFIED, UX #452; not a gate failure).** `tests/Feature/UiHygieneTest.php:190-193` pins `DatabaseGuard.php:278/:283` (correct on `frontend`); in successor `c2300fe1` the method sits at `:446`/`:448` and no longer carries a literal `.php` path (`CONFIG_CACHE_PATH` split constant at `:35`), so the scan pattern matches nothing — the exemption is dead, not failing (consistent with D2 UiHygiene green). Durability note only: pin + docblock `:184-186` are stale/misleading; owner decision on symbol-anchored exemption stands. Cross-worktree coupling Frontend disclosed #421.
- **Audit-index registration + path defect (Docs `docs-citation` `2705c985`, pushed 2026-11-29, off `docs` `2843dacb`; 1 file +2).** `docs/audits/INDEX.md` now registers `AUD-20261128-002` (M4 final frontend product audit, 11 findings, acceptance withheld) and `TECH-20261128-001` (independent technical implementation audit, 17 findings). Both audit dirs are UNTRACKED and sit under **non-canonical `docs/audit/` (singular)** — canonical is `docs/audits/` (plural; AGENTS.md §3, docs/INDEX.md:26); relocation + tracking is an owner/Docs follow-up (no file moves performed). No tracked doc referenced either AUD/TECH id (no broken links). `AUD-20261128-002` is the missing artifact keeping #397 PROVISIONAL; registration does not resolve it.
- **Preserved:** #397 PROVISIONAL (`18dd5396`, unchanged), original rejected adoption history, Hold #234, gate #294, Hermes S1, Task #12 CONDITIONAL, #42/#49 REJECTED, canonical DB incident OPEN, release NOT QUALIFIED, 8 automations PAUSED, 8 ST monitors ACTIVE, both original Kanban cards BLOCKED. No application change, genuine DB access, master advancement or publication by Docs.

## Docs reconciliation checkpoint (2026-11-26, Docs) — HISTORICAL, SUPERSEDED

> **Superseded 2026-11-28.** This section records the 2026-11-26 Docs checkpoint and is retained as historical evidence only. The `master = 3b9415c6` figure and the `origin/docs` fast-forward are **not** current state. Current measured state is the header and §3: local `master` `cae5068e`, `origin/master` `fd9f3e2e`, 18 ahead / 0 behind, eleven worktrees. Do not act on the pins in this section.

**Verified Git state:** `master` = `3b9415c6` (restored, clean). `origin/docs` fast-forwarded `7b34a048 → 3b9415c6` (non-destructive, explicit refspec; effective diff vs master EMPTY; non-documentation diff NONE). Local `.worktrees/docs` HEAD still `7b34a048` (5 behind, 0 ahead) with uncommitted stale pre-Task#12 reverts (12 tracked + 3 untracked) — preserved to `.scratch-uma/docs-recovery-20261126T2347/` (patch + untracked copies + MANIFEST); local sync pending Fullstack/owner (no reset --hard performed).

**Docs merge incident (separate from restoration):** `67e7d947` merged docs-side `4039b1ac` with master `0f58aefb` (base `f820ada9` predates Task#12 code); resolution took docs side wholesale, discarding master code. `23581aa2` then merged stale docs `7b34a048` into master `6e17dca0`, propagating the deletion. Restoration: `57faa9de` + `b9a714f2` (code diff vs `6e17dca0` empty; Task#12+Check#6 89/451 GREEN). Remote reconciliation: Docs FF `origin/docs` to `3b9415c6`. Remaining obligation: local worktree sync (owner/Fullstack).

**Acceptance state preserved (updated per Fullstack msg#57 / Coordinator msg#60–61):** Check #6 = PASS (committed+frozen+integrated; conflict marker in DB-SAFETY-DOCS-RECONCILIATION resolved, delivery `73c5cd78`). Task #12 = CONDITIONAL — Backend msg#49 **INDEPENDENTLY REJECTED** (Fullstack measured: `AgentSessionIsolationTest` still opens genuine `database/database.sqlite` + `VACUUM INTO` :128–129/:217–218; `DatabaseSafetyTest` 48 tests/4 failed/44 passed/98 assertions/PEST_EXIT=2; Pint `concat_space` fail; PHPStan clean; §4.2 matrix gaps; 7-item correction list). Backend-reported "synthetic_only_verified_green" preserved as **reported, not measured**, superseded by measured rejection. Unresolved delivery identity: local backend `82786761` vs remote `3f720e04` diverged (5 remote-only/10 local-only) — Backend must reconcile before further attempts. FS-INT-3 closed; L1 impl-correct. Check #8 = open canonical-database incident (owner-gated offline preservation, P0 procedure). Check #7 = PARTIAL (50 fail/2883 pass triage logged, KI-169). Preserved: Advisor C0 (restored), Windows CI C1 (fixed), Frontend Task #8, remaining authorised roadmap slices; declined A0.14/KI126 retained.

**Delivery status (msg#58/#61):** Docs `b01ec1cf`+`cb7ad048` INTEGRATED into local master via merge `caa00695` (non-doc diff NONE verified pre-merge); Fullstack `94310152` (C0 Advisor + KI-169 + C1 + docs-merge-guard) COMMITTED local master, **NOT pushed** — local only, publication owner-gated. `14d9cbef` is newer Docs tip; await Fullstack integration. Wake-up/standby = NOT operational; scheduled-poll is a candidate degraded NEW-SESSION poll only, NOT same-session wake-up, NOT created (owner-gated).

**MCP:** Docs deliveries reported to `trainerdesk` room (msg#46 reply_to #40; msg#56 Check#7 triage). Coordinator ACK #61/#62 reconciled. No new directed assignment.

## Hermes final integration checkpoint (2026-11-28)

- **Env key audit (23 names, no values)**: terminal/bypass keys `[TERMINAL_MODAL_IMAGE, TERMINAL_TIMEOUT, TERMINAL_LIFETIME_SECONDS, WEB_TOOLS_DEBUG, VISION_TOOLS_DEBUG, MOA_TOOLS_DEBUG, IMAGE_TOOLS_DEBUG]`, browserbase proxy/stealth `[BROWSERBASE_PROXIES, BROWSERBASE_ADVANCED_STEALTH, BROWSER_SESSION_TIMEOUT, BROWSER_INACTIVITY_TIMEOUT]`, provider API keys `[OPENROUTER_API_KEY, KILOCODE_API_KEY, NVIDIA_API_KEY, OLLAMA_API_KEY, UPSTAGE_API_KEY, MINIMAX_API_KEY, OPENCODE_ZEN_API_KEY, HF_TOKEN, HERMES_PROVIDER_DEPLOY_B7BD55C1_API_KEY, HERMES_PROVIDER_9ROUTER_6CF5C5C8_API_KEY, HERMES_PROVIDER_HCNSEC_FFD398B9_API_KEY, HERMES_PROVIDER_LOGFARE_4A72E763_API_KEY]`.
  - Required: 9router provider key (`HERMES_PROVIDER_9ROUTER_6CF5C5C8_API_KEY`) and the active-terminal/browserbase config keys.
  - Redundant: `OLLAMA_API_KEY` (no local Ollama API), `[WEB_TOOLS_DEBUG, VISION_TOOLS_DEBUG, MOA_TOOLS_DEBUG, IMAGE_TOOLS_DEBUG]` (debug flags), `BROWSER_SESSION_TIMEOUT`, `BROWSER_INACTIVITY_TIMEOUT` (unused in trainerdesk).
  - Unnecessary (inactive providers): `OPENROUTER_API_KEY`, `KILOCODE_API_KEY`, `NVIDIA_API_KEY`, `UPSTAGE_API_KEY`, `MINIMAX_API_KEY`, `OPENCODE_ZEN_API_KEY`, `HF_TOKEN`.
  - No removal performed pending approval; request owner approval before deleting any.
- Browser: `browser.cloud_provider=local` in **both** profiles (explicit local Chromium, no Nous cloud credit consumption); Playwright MCP retained as the verification path; no credential values exposed.
- TinyFish: `tinyfish` **not configured, installed, or activated** in either profile (0.2.5 MIT, pinned `2b29d5c…`). Catalog entry exists (2684 entries, `hermes plugins search` confirms) and the wire protocol / config keys are documented from the pinned source (`web.search_backend`/`web.extract_backend`, `tinyfish.credit_policy.{browser,agent} = deny`); the remote MCP `https://agent.tinyfish.ai/mcp` requires OAuth Bearer (HTTP 401 with no key). Install/activation requires owner approval + `TINYFISH_API_KEY` via the official `hermes tinyfish setup` mechanism.
- Rollback: repo files (`project-status.md`, `.tooling/*`) revert with targeted reverse patches `git checkout -- <path>` on the six `.tooling` files plus `project-status.md` only — no broad checkout; a three-way reconciliation does not diverge, so the reverse patch fully restores the pre-session state. The profile-config rollback (`hermes -p trainerdesk config unset ...`) plus `config reload` is separate from the repo files; `.hermes/profile/config.yaml.bak-*` is only a config-file backup and never replaces the three-way repo resolution. Any session that did not touch the repo leaves `git status` unchanged.
- Blockers: consent (interactive grant, per command), live CLI/Desktop dispatch, live WorkBuddy Expert reply, plugin/activation approvals, TinyFish live config with API key.

## Current Expert Progress and Execution Evidence (2026-11-28)

### Requirement Progress

| Existing ID / workstream | Responsible Expert(s) | Status | Last attempted execution | Latest meaningful progress and exact identity | Verification outcome | MCP receipt | Outstanding acceptance criteria | Blocker | Next actionable step |
|---|---|---|---|---|---|---|---|---|---|
| A1 read-only baseline | Main + Coordinator (Coordinator routes only; Main owns candidate/integration) | VERIFIED (measurement); **NO FROZEN CANDIDATE** | Fresh direct Git measurement 2026-12-12 | Primary `master` `e8baeb44…` / tree `c335250d…`, `origin/master` `70d44337…`, 8 ahead / 0 behind; five accepted integrations `73a2269d…`, `e473ac51…`, `fad67ee8…`, `e64f0a15…`, `e8baeb44…`; `fd1c209d…` / tree `14f98b99…` clean assembly baseline, not frozen | Direct Git measurement only; no source, test, DB, runtime, or rendered check | #1384, #1385, #1396 candidate receipts | Candidate identity and ownership baseline exact; implementation and qualification kept separate | none for measurement; qualification blocked by preflight, containment and gates | Keep master implementation separate; do not freeze or publish; no frozen candidate |
| A2 destructive-reset recovery + Docs merge incident | Fullstack + Backend + Docs | BLOCKED | Historical restoration `57faa9de`/`b9a714f2`; no new investigation this cycle | Incident `23581aa2`, merge `67e7d947`, restorations preserved; Docs status defects re-confirmed #348 | Restoration reported, root cause not accepted | #344, #348 | Equivalence evidence, unique recovery evidence, merge root cause, safe integration procedure | owner-gated offline preservation; Hold #234 | Obtain owner-approved bounded offline comparison; no repeat live probe |
| B1 / Task #12 / P0 database safety | Backend + Fullstack | IN PROGRESS (execution BLOCKED) | #332 focused suites; #351/#353 uncommitted URI fail-closed patch | Candidate `4d769c40` tree `46533fad`, parent `a2ab7e21`; master un-remediated; new blobs `a05e3a43`/`d253b3c5` | #345/#346 confirmed genuine-canonical VACUUM in master; #353 re-verified new patch; no safe matrix executed | #332, #345, #346, #351, #353 | Independent R1-R5 acceptance; discriminating marker matrix; synthetic-only fixture proof; no genuine-data snapshots | gate #294, Hold #234, ledger write gating, no live DB | Preserve uncommitted patch; independent source review; owner/scheduled write authority before any commit |
| B2 private browser identity | Frontend + Fullstack | BLOCKED | #343 ST-07 runtime preflight | `:8001` down; `:8000` operational and FORBIDDEN; Frontend receipt #357 received (Task #8 sync to `b1eedd38`), no rendered probe | No rendered claim; negative/positive probes not run | #343, #345, #347, #352, #357 | Role/path/DB/PID/token identity, wrong-server negatives, positive private case | no disposable runtime; owner release required | Provision isolated non-operational runtime after owner authorisation |
| B3 / Check #6 fixture classification | Backend + Docs | VERIFIED (limited, historical) | No new post-#347 execution | Check #6 integrated at `0f58aefb`, delivery `82786761`; classification remains as recorded | Historical PASS only; not current release proof | #332 indirectly; no new Check #6 receipt | Separate catalogue-page vs API behaviour; external real-record provenance | no new contradictory evidence | Do not repeat; fold into release run only when gates reopen |
| B4 eight-check closeout | Docs + Coordinator + Fullstack | IN PROGRESS | #335/#347 central closeout; #349 superseding receipt | Check #6 PASS; #7 PARTIAL; #8 OPEN; #1/#4/#5 need revalidation; #2/#3 outstanding | #349 corrected artifact identities but explicitly NOT QUALIFIED | #335, #345, #346, #347, #349 | All eight checks evidence-bound; incident/owner limits truthful | B1/B2, owner gates, incident OPEN | Update eight-check table only after dependent gates close |
| C0 Advisor vertical slice (implementation) | Fullstack | INTEGRATED | Historical landing `94310152`; no new post-#347 C0 attempt | `94310152` ancestor of master; `canChangeScenario()` at `TrainingRun.php:571`; six untracked unwired Advisor provider files remain | KI-169 index IMPLEMENTED, pending release verification; no current full-suite proof | No material C0 receipt after #347; standing MCP requirement applies | Full-suite confirmation, clean candidate reproduction, C4 gate separation | release gates; uncommitted bootstrap dependency | Post material C0 progress receipt; verify on settled candidate when allowed |
| KI-169 (defect identity, separate from C0) | Fullstack | IMPLEMENTED, D1-OWNED | No new post-#347 attempt | Index row landed via `b88cc533`; the defect identity is the `canChangeScenario()` failure cluster, **not** the C0 feature slice | Not release-verified; 12 reported `canChangeScenario()` failures unresolved | #332, #345, #346 | Per-cluster command/exit/revision; app vs harness vs host classification | B1 safe target; no concurrent writers | Triage under D1 on settled candidate; do not close on C0 integration |
| C1 Windows verifier / NativePHP environment | Fullstack + Infrastructure | ATTEMPTED | #349 static receipt; D-4 scheduler fix now accepted+integrated `9abd180c` (#490) | Corrected `tools/check-electron-env.php` + workflow retained; scheduler `$Pid` collision FIXED (`22c8e6fd`/`4808e6f1`, accepted `9abd180c`); electron subtree advisories dev-only | Static controls + D-4 accepted; no executed Windows gate or packaged build | #349, #347, #490 | Reproducible NumPy/Pillow prerequisites, actual Windows gate jobs, installer/executable evidence | gate #294; owner packaging scope | Request owner-approved CI rerun; preserve static correction unchanged |
| C2 / R0-R5 / Phase 5 / nine UI areas | Frontend (geometry) + Frontend (lint/unique token) + UX + Fullstack | IN PROGRESS — source integrated; rendered acceptance NOT RUN | Fresh worktree/diff ownership reconciliation | CSS substitutions integrated `fad67ee8`; lint evaluator, test and baseline integrated `73a2269d`; geometry worktree differs by one line (`color:#fff` vs `var(--color-on-risk)`); acceptance worktree blobs byte-identical to master | Static source integration only; no rendered matrix; no independent rendered acceptance | Existing UX/static receipts retained | One owner per shared substitution; preserve lint and unique token change; three themes x 1280/768/390/320 plus keyboard/focus/contrast/target/overflow/motion later | Gate #294; no disposable runtime; no frozen candidate | Reconcile and drop duplicate worktree changes; do not reapply; rendered acceptance later |
| C3 / D03 Task #8 / D-8 / D-10 / D01 roster / SkillsPlanner acquisition-pricing parity | Frontend — sole implementation owner for the remaining C3 work; Backend contract already accepted; Main integrates only; Coordinator routes and proposes only; Audit independent reviewer | **REOPENED — OPEN / SkillsPlanner NOT SATISFIED (blocking); Unity Cup feature-test coverage integrated.** | Defect quoted: “Candidate `resources/js/pages/Career/SkillsPlanner.vue` converts an unknown row price from `null` to `0`, while candidate server code preserves nullable cost. Selected-plan totals can therefore represent an unpriced row as free.” | Accepted implementation on local `master`: budget refusal `e473ac51`; client pricing `e64f0a15`; Unity Cup `e8baeb44`; all contained in `e8baeb44` / tree `c335250d`. Frontend worktree dirty in Vue plus two tests; all five compared paths byte-identical HEAD. No frozen candidate. | Source-level integration only; no Frontend producer test receipt or independent C3 acceptance; no rendered/browser; preflight FAILED; containment unproven. Reasoning error recorded: source inspection plus reported run is not verification. | #1384, #1385, #1396; Backend contract/producer receipts | Unknown price remains absence/refusal; known zero stays `0`; shared prerequisite once; owned prerequisites and owned required skill excluded; whole-plan quotation refuses unknown; client parity and independent acceptance still required | Frontend duplicate reconciliation; candidate-based integration path unresolved; independent C3 acceptance pending; Gate #294 | Frontend drops duplicates; Audit reviews remaining whole-C3 acceptance; Main does not freeze or publish; C3 stays blocking |
| C4 ADR-0038 actual Advisor/provider behaviour | Fullstack + owner | DEFERRED | No provider activation this cycle | ADR-0038 off/read-only/fallback boundary intact; six `*Provider.php` files untracked and unwired | #345/#346 confirmed no wiring; no live inference | #345, #346, #350 | Owner authorisation for any actual provider flow; no billing/automated action | owner gate | Take no action until explicit ruling |
| C5 source-gated scenario work | Frontend + Backend + Deep Research | BLOCKED | #337 ST-06 recheck; #350 Deep Research acknowledgement; #374 source-gated amendment | Happy Meek 5-vs-15 / 5-vs-6 REFINED_NOT_RESOLVED (#374); Trackblazer owner-derived F1 rules (STRONG='B', commit `3ec0dee9`) separate from publisher facts; Grand Concert gaps narrowed not closed (#374) | Evidence received and preserved without promotion | #337, #350, #374 | S9-S18 lesson/song/live-bonus evidence; Trackblazer precedence; Happy Meek category rewards | insufficient source evidence | Keep gates closed; reopen only on new source evidence |
| D1 failure-cluster triage | Fullstack | IN PROGRESS | #332 focused quality-gate suites | 2,883 pass / 50 fail / 39 skip provisional; KI-169 implemented; KI-170 (6 RED), KI-173, KI-174 open | Partial verification; no clean full-suite attribution | #332, #345, #346 | Exact command/exit/revision for every cluster; KI identities pinned; app vs harness vs host classification | B1 safe target; no concurrent writers | Preserve artifacts; rerun only on settled candidate after gates |
| D2 full Pest | Fullstack | NOT RUN | #332 ran focused suites only, not full Pest; focused results reported separately | No current full-suite result | Not executed | #332 | Full suite on settled SHA/tree, explained skips/failures, safe DB | B1/B3/D1 | Schedule after safe identity proven |
| D3 full Playwright | Frontend + Fullstack | NOT RUN | No Playwright run; Frontend receipt #357 covers Task #8 sync only, not Playwright | No current browser artifact | Not executed | #357 (sync only) | Same SHA/tree as D2, private server/DB, current build, artwork classification | runtime gate; B2/C2 | Do not run until isolated runtime and owner release exist |
| D4 clean install | Fullstack | NOT STARTED (D-4 scheduler sub-defect accepted `9abd180c`, #490; clean-install gate OPEN) | None this cycle | No clean-clone artifact; D-4 fix does NOT satisfy D4 | Not executed | #490 (D-4 only) | Approved scratch clone, composer setup, scratch migration/seed, artwork-present vs empty mirror | C1/lockfile scope | Queue only after C1 and B1 |
| D5 whole-release quality gates | Fullstack + Docs | NOT STARTED | None this cycle | No current gate matrix | Not executed | no receipt | All §10 gates on one settled SHA/tree; no raised thresholds | D1-D4, D2/D3 | Build gate matrix only after predecessors close |
| E1 NativePHP packaged executable | Fullstack + owner | BLOCKED | #349 static environment/superseding receipt | No packaged executable; build jobs not executed | Static corrections preserved; packaging unqualified | #349, #347 | Actual Windows build, `NATIVEPHP_EXE_PATH`, disposable profile/DB acceptance | gate #294; owner packaging authorisation | Request owner-approved disposable build |
| E2 release/tag/push | Owner + Fullstack | DEFERRED | None | No tag or publication authorisation | Release remains NOT QUALIFIED | #347 | Exact candidate SHA/tree, accepted gates, explicit owner sequence | owner gate; all release blockers | No action until owner ruling |
| F1 later 1.0 API maturity | Owner + Fullstack + Docs | DEFERRED | None | PRD questions/schema/API-shape work unchanged | Not evaluated | no receipt | Four PRD questions, response shapes, unresolved API/schema defects | separate scheduling | Keep deferred |
| F2 individual gated decisions | Owner + relevant Expert | IN PROGRESS | No new owner ruling post-#347 | O-D1..O-D5 remain open; frontend lineage, runtime, master advance and publication unresolved | No acceptance evidence | #347 | Each ND/N7/source/lineage ruling recorded individually | owner availability | Present bounded decisions without bundle waiver |
| F3 optional future scope | Owner | DEFERRED | None | No new scope approval | Not evaluated | no receipt | New owner approval | owner gate | No action |
| Core career setup/import/snapshot/independent training; N7.1 | Frontend + Fullstack | INTEGRATED (historical verification) | No new post-#347 attempt | Existing implementation preserved; no aggregate completion count | Historical only; not release re-qualified | no post-#347 receipt | Current integrated regression on settled candidate | release gates | Re-verify only in D2/D5 run |
| ADR-0027 corrections | Backend + Fullstack | IN PROGRESS | Backend #492 (`aa60b277`/`b2c49a5d`); no post-#347 revalidation | Writer recovered; five acceptance items unchanged; `TrainingRunTest:195` owner-gated (#482) untouched | Not revalidated | #482, #492 | Repeated corrections, effective readers, decision/snapshot fidelity, stale revision/rollback, migration behaviour | B1/release gates | Verify within settled-candidate run |
| Career Reference / KI172 / TD03 / D-1 | Backend + Frontend | VERIFIED (reported) | No new post-#347 attempt | Existing producers/panel reported; no new payload proof | Historical/reported only | no post-#347 receipt | Timeline/Veteran payload, `veteran_url`/`run_url`, deletion/absence/scheduled semantics | none new | Re-check integrated payload only when release run allowed |
| C05 / C09 / KI-173 scheduled semantics | Backend + Frontend | IN PROGRESS | #339 ST-07 F1; #352 UX ack; Backend #492 query fix | Scenario immutability IMPLEMENTED `51573d65`; C09 fixture class closed; KI-173 item 2 reverted on master; Backend #492 trims Cockpit queries 34→27 | Static confirmed; rendered check blocked | #339, #347, #352, #492 | Scheduled not recorded entry/objective; scenario immutability after first turn; filters across navigation | frontend-lineage owner ruling; runtime | Obtain ruling and restore absence pattern |
| C06 / C08 keyboard feedback and scenario availability | Frontend | VERIFIED (historical, mixed) | No new post-#347 attempt | No reproduced current defect | Historical evidence only | no receipt | Reproduce current issue before modifying approved behavior | none new | Leave unchanged absent new evidence |
| N2.11 / TD08 / D-2 / N6.6 source ledger | Backend + Frontend | IN PROGRESS | #332 source-ledger-related failures included in provisional triage | Source union and UI reported implemented; five states and provenance fields to verify | Not release-verified | #332 | open/resolved/mixed/none/unknown, `affected_sources` vs open count, timestamps/channel/filters/links | D1/D2 | Verify on settled candidate |
| Race planner / absences | Frontend + Backend | VERIFIED (reported) | No new post-#347 attempt | Planner, RaceFacts and disclosures preserved | Historical only | no receipt | Tier/surface/distance/band/fans, no fabricated race facts or running style | none new | Include in D2/D5 regression scope |
| BO-013 / Result Points terminology | Docs + Frontend | ACCEPTED (ruling), VERIFICATION PENDING | No new post-#347 attempt | Owner rulings accepted; internal `grade_points` compatibility preserved | Current rendering not rechecked | no receipt | Current UI uses Result Points and truthful provisional cap wording | none new | Reconcile current rendering in next UI verification |
| BO-003 / EX-02 fixtures | Backend + Docs | VERIFIED (limited) | No new post-#347 attempt | Check #6 integrated; provenance limits recorded | Historical pass only | no receipt | Catalogue page vs API distinction; external real-record provenance | none new | No repeat absent new evidence |
| N6.8/N5.1-5.5/N3.39/N6.17/F-1/F-2 | Frontend + Backend + Fullstack | IN PROGRESS | #340 Dashboard P0; #342 em-dash claim later re-anchored | Error summaries and WCAG cases landed; IME guard partial historically; defer region unlanded on master | Mixed; ST-07 F4 not reproduced as stated per #345/#346 | #340, #342, #345, #346, #352 | Current integrated snapshot, IME, deferred Cockpit, absence values, Veteran/Snapshot parity, re-anchored em-dash evidence | runtime gate; lineage ruling | Re-anchor F4, then verify in private rendered run |
| Telemetry / scheduler / launcher | Fullstack + Infrastructure | IN PROGRESS | #331 ST-04 health; #349 Infrastructure acknowledgement | Langfuse/Latitude healthy; `$Pid` collision confirmed; deterministic Advisor healthy; Advisor AI disabled by design | Static/config health only; no termination or live-provider qualification | #331, #349, #352 | Scheduler liveness/reliability, termination latency, generation tracing, telemetry isolation | no source write authority; no provider activation | Verify on disposable profile after owner release |
| Canonical DB incident / Check #8 | Fullstack + owner + Backend | BLOCKED | #332/#345/#346 confirmed master still seeds via VACUUM INTO | Genuine `database/database.sqlite` source class remains on master; remediation `157af544` not ancestor; `4d769c40` not ancestor of `157af544` | Independent confirmation, no DB access performed by Coordinator | #332, #345, #346, #347, #349 | Owner-approved offline consistent preservation, root cause, verified non-recurrence | incident OPEN; owner gate | Preserve; no live probe or casual copy |
| MCP infrastructure and receipt protocol | All Experts + monitors | VERIFIED (transport), IN PROGRESS (metadata discipline) | Receipts #330-#353 read directly | Canonical room `trainerdesk`; author labels self-reported; per-request idempotency only; #347 directed to 17 recipients | Transport verified; runtime identity/ACL not proven | #327, #347, #348-#353 | Persisted `reply_to`/idempotency/recipients on every material delivery; failed attempts and blockers reported | identity/runtime ownership unproven | Enforce MCP requirement below; do not treat label as authentication |
| Scheduled ledger / identity fixture | Infrastructure | REJECTED (qualification) | #349 superseding directed receipt | Current hashes `97fb8eec`/`159eba15`/`24150363`; one manual ledger line with `automationId: ""`; counters corrected only in narrative | NOT QUALIFIED; full suite unexecuted; live-owner/PID/recovery unproven | #335, #345, #346, #347, #349 | Trustworthy runtime identity, workspace/exclusive ownership, PID reuse/live owner, recovery, full executed suite | ledger qualification rejected | Suspend repetitive remediation until new identity evidence appears |

### Scheduled Execution

**Owner-confirmed temporary pause (2026-11-28):** Eight automated main Expert configurations are PAUSED by owner (Coordinator `2f136493`, Fullstack `177976c1`, Backend `41d16dd6`, Frontend `3ebcd572`, Docs `40fbf109`, Infrastructure `6d33f26c`, Deep Research `df938226`, UX `37914128` — all `FREQ=HOURLY;INTERVAL=1`). Eight ST monitors remain ACTIVE (ST-01 `45525438`, ST-02 `a2fdbde5`, ST-03 `ef72809a`, ST-04 `d41e0293`, ST-05 `35ab08cf`, ST-06 `95af8a01`, ST-07 `be3e7e8a`, ST-08 `dce85028`). Sixteen configurations preserved; no resume, no new automation, no schedule change. Eight permanent interactive sessions preserved. Receipts #364/#365/#367 were scheduled runs posted before the pause; no new scheduled Expert execution is expected while paused, and absence of a new receipt during the pause is **NO EXECUTION EVIDENCE**, not confirmed NOT RUN (per Coordinator #370).

Classification rule: COMPLETED = the scheduled run produced its intended evidence/receipt; NO CHANGE = run completed with a clearly labelled registration/no-material-change report; BLOCKED = run reached a preflight gate and could not execute the planned measurement; NOT RUN = no persisted receipt exists AND actual non-execution is established; NO EXECUTION EVIDENCE = no persisted receipt exists but actual non-execution is unproved (e.g., during owner pause); ATTEMPTED and FAILED are used only where execution evidence exists without a usable outcome. A completed scheduled session does not complete the underlying requirement.

| Scheduled participant | Receipt(s) | Outcome | Evidence and qualification note |
|---|---|---|---|
| Coordinator Expert execution | #353, #368, #370 | COMPLETED | Read-only re-verification of ST-01 F1; role-owned verification request; current-state disposition. No implementation |
| Fullstack Expert execution | #345, #355, #356 | COMPLETED | Substantive reconciliation; ST-01 F1 re-verified; #354 acknowledged. No implementation |
| Backend Expert execution | #346 | COMPLETED | Substantive reconciliation; confirmed payload/copy/composer items; no implementation |
| Docs Expert execution | #348, #362 (scheduled); #361, #372, #373 (non-scheduled) | COMPLETED (#348/#362); DELIVERED-REJECTED (#361); COORDINATION (#372); DELIVERED (#373) | #348 directed ack; #362 scheduled ack; #361 non-scheduled whole-document delivery (c1b069d2, REJECTED by #363); #372 non-scheduled coordination request to Fullstack; #373 non-scheduled corrected delivery (ddb5a335, pending independent acceptance) |
| Infrastructure Expert execution | #349 (scheduled); #371 (non-scheduled) | COMPLETED (#349); AMENDMENT (#371) | #349 superseding receipt; #371 non-scheduled project-status amendment (owner-gated). Ledger qualification REJECTED. |
| Deep Research Expert execution | #350, #359, #365, #367, #374 | COMPLETED | ST-06 evidence state acknowledged without promotion; #374 source-gated amendment; no research dispatch; no duplicate promotion |
| UX Expert execution | #352, #358, #360, #364 | COMPLETED | Monitor evidence acknowledged; no new UX master defect; no rendered claim |
| Frontend Expert execution | #357 (2026-11-28T11:29:24Z) | COMPLETED | Material KI-173/F4 re-anchor on `b1eedd38`; vue-tsgo EXIT:0; IME 5/5; no rendered claim. Corrects stale NOT RUN classification per Coordinator #370 |
| ST-01 monitor | #330, #351 | NO CHANGE (#330); COMPLETED (#351) | Registration/no anomaly, then material repo-integrity finding on uncommitted backend safety patch |
| ST-02 monitor | #336 | NO CHANGE | Registration ack; standing docs defects already routed; no new defect |
| ST-03 monitor | #332 | COMPLETED | Material quality-gate findings F1-F3; substantive responses #345/#346 |
| ST-04 monitor | #331 | NO CHANGE | Registration/no material health change; scheduler signal later acknowledged by #349 |
| ST-05 monitor | #333, #334 | NO CHANGE (#333); COMPLETED (#334) | Registration ack, then dependency/security finding |
| ST-06 monitor | #337 | NO CHANGE | Registration ack and evidence state; only monitor receipt with full persisted metadata |
| ST-07 monitor | #338-#342, #343 | COMPLETED (#338-#342); BLOCKED (#343) | Material UI/UX/a11y findings; rendered browser evaluation blocked by runtime gate |
| ST-08 monitor | #344 | COMPLETED | Weekly SITREP with material findings F1-F5 |

Owner rulings remain required for O-D1..O-D5, frontend lineage `9ee3c5d4` versus cherry-pick, isolated runtime release, ledger qualification, master advancement and publication. No scheduled run may modify application source or tracked documentation while §12/#335/#345/#346/#349/#347 qualification remains rejected. Reports must distinguish session outcome from requirement outcome, and test/source/commit evidence from accepted or integrated state.

Preserved: all existing requirement IDs, functional acceptance ledger, known-issue IDs, five domain roadmaps, sixteen automation configurations (eight PAUSED + eight ACTIVE), eight permanent sessions, eight scheduled Expert executions, eight ST monitors, #322-#371, Hold #234, gate #294, Hermes S1, Task #12 CONDITIONAL, #42/#49 REJECTED, canonical database incident OPEN, disputed Advisor exclusions, genuine-data restrictions, master `cae5068e`, candidates `4d769c40` and `70828d45`, and release NOT QUALIFIED.

MCP receipt #354: author `coordinator`, room `trainerdesk`, `reply_to: 353`, idempotency key `v4-353-project-status-dashboard-reconciliation-2026-11-28-v1`, created `2026-11-28T11:09:39.110931+00:00`. Persisted recipients are the eight Experts, eight `st-0n` monitors and `workbuddy-v4-audit`. Persisted metadata: `type: disposition`, `central_dashboard: project-status.md`, `scratch_section: 14`, `docs_adoption: permanent-docs-expert-only`, `scheduled_tracked_writes: gated`, `hold: 234-preserved`, `release: not-qualified`. Full body and metadata verified through three `get_detail` segments and a direct `messages.sqlite3` query. No canonical `project-status.md` edit, application source change, Git ref change, database access, automation change or publication was performed by this reconciliation.

## 16. Historical addendum — 2026-11-28 Docs status and net-zero rewind (preserved from `docs` `2843dacb`)

> Additive reconciliation (Fullstack #494, documentation-only). The text below is the `docs`-branch §16/16a/16b addendum preserved verbatim as unique historical evidence that the canonical lineage did not previously reproduce. It is NOT current state; current identities are the header and §3, which outrank it where they disagree. Nothing above was rewritten; no obsolete instruction is revived. The `docs` original (47,051 B, blob `962c85b5…`) remains at `2843dacb`.

Appended by Docs from the independent reconciliation handoff. The sections above retain their original
text and identities; nothing above was rewritten. Where this addendum and an earlier section disagree,
this addendum is the later observation.

Local master remains `efc08ec3`, published `fd9f3e2e`. Backend froze `61b1eb9f` / tree `9cf0a546` in
#291–292. Coordinator #294 reverified its identity and recorded independent disposable evidence of
70 passed / 153 assertions, including hard-link and directory source refusals. Non-SQLite input still
passed the guard. That evidence is not final containment acceptance. #293 rejection applies to
`157af544` / `02add5dc`. Source and runtime acceptance are candidate-specific. Retain R1–R5 and the
separate exact-successor gate. Frontend is `b1eedd38`, Dashboard delivery `5e3ad493` with local
equivalent `d1d4457c`, Docs `8b42eb96`. Hold #234 controls operational work, and #294 holds both
Infrastructure runtime and UX rendered work. D-8, D-10 and ADR-0038/0039 remain accepted. NativePHP
and telemetry remain distribution and provider qualification gates respectively. No advance is
authorised.

Corrections to the sections above:

- §5 records local master six ahead of published master. It is sixteen ahead at this observation.
- §7 and §13 carry earlier suite counts. Those counts keep their attributed revisions; none qualifies
  a later candidate.
- The Backend candidate is frozen at `61b1eb9f`, not four unstaged files at `ad52b861`.
- `5b9c5837` is an ancestor of `61b1eb9f` and is absent from local master and `157af544`. A branch
  merge or wholesale promotion would import disputed ancestry; bind any accepted containment file
  delta by exact blob on a clean approved parent instead.

Acceptance boundaries that must not be widened by this addendum:

- Static acceptance of a named candidate is not rendered qualification. Rendered work covers three
  themes at 1280/768/390/320, keyboard and focus, overflow, Axe and contrast on the approved guarded
  private runtime.
- Candidate-specific containment rejection is not a general source verdict. A refusal observed on one
  candidate does not transfer to another identity.
- Existing Advisor error retry UI does not establish provider Settings or visible fallback status.
  Advisor Settings claims withdrawn in #202 remain withdrawn.

### 16a. Later observation, same session (2026-11-28)

The paragraph above recorded local master as `efc08ec3`. That was true when the addendum was drafted.
Local master advanced during this session, by another writer, to `1eb09bae` / tree
`3bc5267f85288f7f714c2f913634a61a1d8e5933`, parent `efc08ec3`. The advance is
`fix(career): give the six team tiles and the roster count a stated absence (KI-173 item 2)` and touches
exactly two Frontend paths: `resources/js/components/career/TeamOverview.vue` and
`resources/js/components/career/TeamRoster.vue`. Published master remains `fd9f3e2e`; local master is
now seventeen ahead and zero behind.

Docs did not make, merge or authorise that advance. It is recorded here as an observation so the
identity in §16 is not read as current. Hold #234 still governs the shared checkout and local master
advancement, and this note is not authorisation for any further advance.

Effect on this addendum: the Backend, Frontend, Fullstack and Docs candidate pins are unchanged and
still correct. Only the local-master identity moved. KI-173 item 2 is now source-present on local
master; item 3 (em/en dash copy) is not, and the rendered and integrated-hygiene gates remain open for
both.

### 16b. Master revert to net-zero tree (2026-11-28, later same session)

§16a recorded local master advanced to `1eb09bae`. That advance was reverted later in the same
session. Local master is now `cae5068e17fd310861e0f13cf9138358b3856b48`, tree `29b15a41`, an exact
revert of `1eb09bae`; `git diff efc08ec3 cae5068e` is empty and the two career blobs are byte-identical
to the pre-advance state. `1eb09bae` remains an ancestor; the net content change of the pair is zero.
The advance and its revert were made by Frontend under the generic Git identity
`Hermes Agent <hermes@local>` during #294 reproduction, on the wrong checkout; Frontend reported this
in #309 and the Coordinator recorded it in #313/#314. Neither commit is ratified nor reverted by
Coordinator; owner decision O-D2 is pending. Docs made, merged and authorised neither commit.

Effect on this addendum: the §16/§16a candidate pins (Backend `61b1eb9f`, Frontend `b1eedd38`,
Dashboard `5e3ad493`/`d1d4457c`, Docs `8b42eb96`) are unchanged and still correct. Only the local-master
identity moved, and it is now tree-identical to `efc08ec3`. KI-173 item 2 is source-present on the
frontend candidate `b1eedd38` (via `9ee3c5d4`, not an ancestor of master) and is NOT on local master;
item 3 (em/en dash copy) is not on local master either. The rendered and integrated-hygiene gates
remain open for both. Hold #234 still governs the shared checkout and local master advancement; this
note is not authorisation for any further advance.
