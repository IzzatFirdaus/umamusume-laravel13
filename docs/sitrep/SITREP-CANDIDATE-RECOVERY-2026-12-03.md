# Trainer Desk recovery and qualification handoff, 3 December 2026

**Release decision: v3.0.0 remains unqualified.** Receipt #1019 accepts the two-controller change by source review. Its claim about acquisition-write regression coverage is incorrect. Three tests fail to construct the request. The remaining test reads the planner. Correction receipt #1021 records the finding.

## Recovery identities

| Surface | Evidence from this checkout | Disposition |
| --- | --- | --- |
| GitHub default | Live symbolic HEAD resolves to master at `fd9f3e2e` | PRs 28 and 29 remain open. Each has its own base and evidence. |
| Primary master | `8e52247f`, parent `4936bb14`, 62 commits ahead of origin/master. At entry, 16 modified paths and 27 untracked status entries. | Preserve the out-of-band move and concurrent work. Attribution remains unresolved. |
| Combined candidate | Detached `a25210f5772298a80d67d25f09d38165d6e81faa`, tree `e0c7af2dd38919243cb81b287172bb9301e85da2`, parent `c4a4245f`. Clean. | Baseline for correction and later qualification. |
| Integration OD09 | `6353d2ee`, clean at inspection | TeamPanelBuilder references CareerGoalEvidence, absent here. Preserve for history. Exclude from qualification as a standalone candidate. |
| PR worktrees | Rice Shower reconciliation `2dfcecc1`, appearance `57be6b88`, both clean | PR 29 carries separate preference persistence, client state, assets and tests. Four overlapping preference/CSS files alone differ by 327 insertions and 329 deletions between the two trees. Reconcile by change. |
| Specialist worktrees | Backend `42238f49`, Docs `2f675b75`, Frontend `8c5edab9`, Fullstack `5e3ad493` | Each had local changes. Across 21 registered worktrees, 10 had status entries including the primary. |
| Runtime observations | Loopback port 8000 owned by php.exe PID 20340. Scheduler file records PID 19636 and 2026-12-02 23:35:31. Process query returned only 20340. | Listener ownership and scheduler history require Infrastructure reconciliation. No runtime launched or restarted. |

## Defect and verification

Expected: skill acquisition uses the most recent effective, known skill-point balance. A correction can make a purchase affordable or unaffordable. A refused batch must leave saved skills and turn history intact.

Source trace at the combined candidate: the planner and write controller both query live turn entries, filter unknown SP, replace the built-in ascending order with descending turn order and take the first row. This preserves zero. The two-file corrective diff passed a whitespace check. The independent review in #1019 supports this production change.

The three POST tests call `runs.skills.store`. The route registered in `routes/web.php` is `runs.skills.sync`. The test payloads use a literal skill ID, omit required `status`, and supply `turn` where the request recognizes `turn_acquired`. A valid budget refusal redirects to the planner with a session error under `skills`. An HTTP 422 from validation would establish nothing about the budget calculation. The fourth case reads the planner and duplicates a preceding read-side check. This finding was established by inspecting the routes, request, controller and fixture. Application execution remains pending.

## Roadmap reconciliation

The canonical roadmap and the specialist roadmaps use different dates. The quality roadmap records S1.1 partial, S1.2 blocked and S1.3 done on its earlier baseline. The release roadmap records S4.1 and S4.2 done, with S4.3 and S4.4 owner-held. The product roadmap records S3.1 through S3.3 done. Its S3.4 blocked label predates the accepted ADR-0031 ruling. These dispositions guide selection of work. Release evidence must still identify the revision it covers.

| Roadmap work | Implementation observed on the combined tree | Outstanding acceptance |
| --- | --- | --- |
| S0.1 to S0.6, land the tree | Gate script and ADR batch are present. Master, GitHub and the combined candidate resolve to different revisions. Appearance has a separate draft. | Preserve local changes, resolve appearance decisions and obtain O4. |
| S1.1 to S1.3, suite and document truth | Historical citation census reached 691 against the 708 threshold. Earlier app and browser receipts identify other revisions. | Full Pest, serial browser sweep and citation parity at the selected revision. |
| S2.1 to S2.6, registered defects | Page-header spec and component agree on the heading size. Register closes KI-167, KI-114, KI-127, KI-116 and KI-119. ADR-0027 covers effective-turn reads. The register auditor exists. | Rerun affected cases on the settled tree. Keep correction-writer work separately scoped. |
| S3.1 to S3.5, product capability | Preflight contains Independent Training controls, the skill screen carries corrected hint copy, Japanese printed-name lookup has a test, and ADR-0031 settles the imported turn-12 fallback. | UI round trip, per-skill KI-126 and evidence-dependent scenario decisions retain their own acceptance and scope. |
| S4.1 to S4.4, release | VERSION describes a prerelease and earlier measurements. No local v3.0.0 tag was found. | Match version, changelog, ADR checks, issue dispositions and all section 16 criteria to one accepted commit. |
| Phase 5 | Post-tag work | Begins after the tag. |

## Open dependencies and next handoff

- **Infrastructure and owner.** Request #1022 supplies a containment design for independent review. The guest must isolate the host filesystem and subprocesses. Only synthetic controls may demonstrate it. Provisioning, O3 runtime execution and O4 integration require their respective decisions. Hold #234, gate #294, P0 and S1 remain in force.
- **Fullstack and QA.** Exercise the corrected write regressions, then complete focused and broader qualification against one identified tree. The historical 17-test run used another candidate/vendor context. PR 28's remote report, PR 29's build and the synthetic UX acceptance each retain their original scope. Collect the outstanding R4 receipt for `d7156663`.
- **Frontend.** PR 29 reports 612 of 622 static contrast checks passing, including all 105 Dawn checks. Protected contrast diagnostics, production artwork and the proposed Preferences layout still require decisions. Browser acceptance on the combined tree remains open. [Appearance draft](https://github.com/IzzatFirdaus/umamusume-laravel13/pull/29)
- **Docs.** The two incident-report citations occur in the dirty primary project-status file. Committed master and docs omit those references. Deliver the primary author's edits and the untracked November 29 report together.
- **Planner and owner.** KI-15 remains unresolved for Curren Chan's Junior objective. Competing guides imply 60 and 30 respectively. The screenshot index identifies a race-predictions screen, and no goal frame with verified client provenance was established. The four decisions in #1011 cover evaluator ratification, KI-15 policy, reduced criteria and AC-14 documentation. [GameTora](https://gametora.com/umamusume/trackblazer) · [uma.guide](https://uma.guide/guides/trackblazer)

Full execution instructions are in [the December 3 recovery plan](../plan/PLAN-CANDIDATE-RECOVERY-2026-12-03.md). Next handoff requires an identified test correction, independent containment evidence and an owner-scoped runtime decision. Publication and deployment were outside this recovery.

## Test correction delivered for review

The session-private patch is `.scratch-uma/recovery-20261203/pr28-acquisition-tests.patch`, SHA-256 `b54f0665a3064e8d6f4a9b99b560dbfcefa9d6f0337efba589662c86dcd4abb7`. It changes one feature test file. Three cases submit the real purchase form for a 91 SP skill, check a refusal at 90, a successful acquisition at exactly 91 following an upward correction, and preservation of the linked turn records after refusal at zero. A fourth case checks the planner's displayed balance and affordability. Git verified clean applicability against the frozen candidate with whitespace errors treated as failures. The patch author also checked PHP syntax. The application was not booted and the four cases remain unexecuted.
Independent source review accepted the test patch against `a25210f5`. The reviewer traced the route, the 91 SP fixture price, the refusal text, the successful purchase fields and the planner's affordability value. Runtime acceptance remains pending.

## Continuation checkpoint, 3 December

| Requirement | Observed evidence | Result |
| --- | --- | --- |
| Preserve the frozen baseline | Combined checkout still at `a25210f5` with empty porcelain status. Patch SHA-256 matched the reviewed digest. | Verified |
| Apply the reviewed change independently | Private Git repository at `.scratch-uma/recovery-20261203/source-candidate.git`, ref `refs/candidates/acquisition-tests`, tree `215e283401c55f1d8054f6c576e5b9b782a3324f`. It borrows baseline objects from the primary repository. The tree differs in one test file, 52 insertions and 91 deletions. | Applied locally |
| Verify the corrected source | Test blob `99a9e6c74dce73f1382b01bbfaa3b38645ab2cd9` passed PHP syntax checking using the complete 16,465-byte blob as input. Git whitespace check passed. | Source checks passed |
| Establish the proposed host prerequisite | Windows reports Windows 11 Home Single Language, CoreSingleLanguage, build 26300. The optional-feature query returned no matching entry and the Sandbox executable was absent. Microsoft excludes Home from supported editions. [Windows Sandbox overview](https://learn.microsoft.com/en-us/windows/security/application-security/application-isolation/windows-sandbox/) | Proposed local environment unavailable |
| Verify containment and exercise the application | The owner must designate a supported execution host or authorize Infrastructure to qualify a specific alternative. Independent synthetic checks precede O3. No application or browser tests ran in this continuation. | Blocked |

The corrected source tree is stored locally. Use the reviewed patch against the full base commit to reproduce it on another authorized host. The shared specialist mailbox was unavailable in this continuation, so the owner-facing handoff is the delivery channel.

## Resumption verification, 3 December

The private tree still resolves to `215e283401c55f1d8054f6c576e5b9b782a3324f`. The clean combined checkout still resolves to `a25210f5772298a80d67d25f09d38165d6e81faa`. Their only differing path is `tests/Feature/ImportedRunSkillEvidenceTest.php`. The following commands ran in the combined checkout. A path comparison confirmed identical `docs`, `tools` and `resources` on the corrected tree. The citation and file-discovery tools inspected the actual combined checkout and its Git index.

| Check | Result |
| --- | --- |
| `python -B tools/adr-check.py docs/adr` | Exit 0, zero findings. The ADR checker requirement passes for the shared ADR inputs. |
| `python -B tools/doc_census.py` | Exit 0, citation ratchet 690 against ceiling 708. The Pest parity test still requires O3. |
| `python -B tools/md_fence_check.py` | Exit 0, zero invalid closing fences across 609 files. |
| `python -B tools/check_untracked.py` | Exit 0, zero untracked citations, 22 case mismatches reported. |
| `python -B tools/verify-backdrop.py` | Exit 0 for the tracked backdrop checks. Rendered UI acceptance remains outstanding. |
| `node tools/ui-framework-check.mjs` | Exit 0, 667 reported findings. The ratchet permits these findings. |

### Outstanding section 16 criteria

1. **Remote alignment remains unmet.** Live remote HEAD is master at `fd9f3e2e`. Local master at `8e52247f` is ahead by 62 and behind by zero. The corrected candidate is a private tree object. O4 controls integration.
2. **Full gate and acquisition behavior remain unverified.** Focused acquisition, full Pest, whole-tree analysis and the complete gate sequence await approved containment and O3. The six individual checks above have their stated scopes.
3. **Browser count and complete sweep remain unverified.** Run on the selected commit in an approved environment with a private port and synthetic data.
4. **Citation parity is partially verified.** The census passed directly. The named Pest test remains unexecuted for the corrected candidate.
5. **ADR checker passed.** Repeat when the final release commit or checker inputs change.
6. **Issue disposition remains open.** The candidate register has OPEN entries for KI-162, KI-170, KI-173 and KI-174. KI-162 explicitly records that it was not currently reproducing. The entries alone do not reproduce a failure on this tree. Correction to the earlier S3 row: the controlling KI-126 index entry is CLOSED-WONTFIX under R8. Reopening would require a new owner decision.
7. **Release identity remains unmet.** The live remote lookup returned no v3.0.0 tag. Final version and changelog reconciliation depends on a selected release commit and owner authorization.
8. **Independent Training round trip remains unverified.** The source controls exist. Create, advance and read-back through the UI require the approved browser run.
9. **Appearance disposition remains open.** The owner decisions on the draft appearance changes and protected contrast diagnostics remain outstanding. The backdrop check covers only the assets it measured.

Source verification added no candidate changes. The local Windows Home limitation and owner decisions recorded above still govern runtime qualification. No specialist mailbox was exposed on this resumption.

## Owner-authorised disposable qualification and candidate convergence

**Coordinator receipt, 3 December 2026. Release disposition: NOT QUALIFIED.** The owner authorised environment selection and synthetic execution after independent containment acceptance. This decision settles whether synthetic testing should proceed. Installation, elevation, external source transfer, security changes and consequential integration retain their separate gates.

### Source and execution identities

The frozen checkout was clean at `a25210f5772298a80d67d25f09d38165d6e81faa`. Applying the reviewed patch to a fresh temporary index in the existing private source repository reproduced tree `215e283401c55f1d8054f6c576e5b9b782a3324f`. Its only changed file is `tests/Feature/ImportedRunSkillEvidenceTest.php`, blob `99a9e6c74dce73f1382b01bbfaa3b38645ab2cd9`. Patch SHA-256 is `b54f0665a3064e8d6f4a9b99b560dbfcefa9d6f0337efba589662c86dcd4abb7`. The private ref identifies a tree, with no new commit. **Runtime-tested commit: none.** The 21 worktrees and local master were preserved. The separate OD09 tip `6353d2ee` remains unsuitable for standalone execution because its team panel calls an absent career service.

### Infrastructure result

**Selected for provisioning:** a local QEMU x86-64 Linux system VM using software emulation (TCG), a guest-private disposable disk and an offline runtime phase. No suitable provisioned guest was identified. The host reports Windows 11 Home Single Language. WSL reports it is uninstalled. PATH, Windows uninstall registrations, relevant services, conventional installation paths and the session staging directories yielded no usable QEMU, VirtualBox, VMware, Docker or Podman environment. The project drive had approximately 31 GiB free at inspection. These were bounded local checks, not an inventory of other machines.

QEMU supports system emulation without enabling a new Windows hypervisor feature. Its project download page points to separately distributed Windows binaries and MSYS2 packages. The publisher chain, signature or digest of a specific binary, guest image provenance, exact locked runtime payload and disk headroom remain prerequisites to provisioning. No binary was downloaded or executed. [QEMU downloads](https://www.qemu.org/download/) · [System emulation](https://www.qemu.org/docs/master/system/introduction.html) · [Invocation reference](https://www.qemu.org/docs/master/system/invocation.html)

**Input exclusion discovered:** Git tree metadata lists `app/private/advisor-index/advisor.sqlite`, 49,152 bytes, blob `e37a14879648f8ae07deedac09ee34791ea808e9`. Its contents and provenance were not inspected. Exclude it from the guest pending fixture classification. A wholesale checkout, Git object pack, or copy of the private repository with host alternates would violate the reviewed-input approach. Bind the input manifest to the exact source tree and record exclusions separately. If a test requires the index, generate an independently synthetic guest-local index and record that substitution and its coverage limit. Do not describe a filtered bundle as a byte-identical full-tree installation.

**No enforcement or independent acceptance obtained.** The execution process available to this session retains host filesystem access. A scratch path does not restrict subprocess access. The earlier synthetic canaries documented this limitation. The proposed VM must expose only explicitly reviewed read-only input media and private guest storage. Disable guest networking, shared directories, clipboard, host control interfaces and device passthrough. A guest-local runner must execute the tests and its children. Verify with synthetic host sentinels, filesystem aliases, junction cases, child-process checks, SQLite write/read controls, dependency/build isolation and unreachability of a synthetic service representative of the host endpoint. Never probe the operational service or genuine DB. These are acceptance requirements. No test of the proposed VM occurred.

| Existing B1 §4.2 case | Required observation in the accepted simulation | This tree |
| --- | --- | --- |
| 1 | Marked agent, simulated canonical identity, connection refusal plus destructive denial with absent/inherited signals | Not run |
| 2 | Marked agent, misleading role, simulated canonical identity refused | Not run |
| 3 | Markerless isolated role, simulated canonical identity refused even with valid signals | Not run |
| 4 | Expected and resolved synthetic A, actual write and read on A | Not run |
| 5 | Expected A, resolved B, refusal across cached connection, purge, reconnect and configuration switch | Not run |
| 6 | Markerless ordinary Trainer, positive read on simulated canonical identity only | Not run |
| 7 | Markerless operator, destructive action denied for absent or wrong signals and noninteractive input | Not run |
| 8 | Markerless operator, both valid signals plus supported interactive context, positive simulated decision | Not run |

Historical method tests and conditional Option A findings remain attributed to their original revisions. Record any retained owner exception against the relevant row. It does not supply an observed guest result.

### Acquisition results

The three POST cases use `runs.skills.sync` and the fixture database ID for export 201311 with status `Acquired`, hint level 4 and turn acquired 67. The fourth case uses GET `runs.skills.planner`.

| Case | Discriminating assertion | Result / exit code |
| --- | --- | --- |
| Price 91, balance corrected to 90 | Redirect to planner, session field `skills` contains `91 planned against 90 recorded`, skill count unchanged and target skill absent | Not run / none |
| Balance corrected upward from 90 to 91 | Redirect with no errors and persisted acquired pivot for the requested skill, turn and hint | Not run / none |
| Planner after correction to 91 | Effective SP equals 91 and the row for export 201311 is affordable | Not run / none |
| Balance corrected to zero | Budget message contains `91 planned against 0 recorded`, exactly two turns retain their original and replacement balances and bidirectional correction links | Not run / none |

The focused invocation after acceptance is `vendor/bin/pest tests/Feature/ImportedRunSkillEvidenceTest.php --filter='91 SP acquisition|shows the corrected balance and affordability|preserves both turn records'` inside the guest. This command was not launched. Reconfirm four selected tests in its output before attributing results.

### Proposed release composition

Both GitHub drafts were read through the GitHub connector. PR 28 is open and draft at `177916f5` against `fd9f3e2e`. PR 29 is open and draft at `57be6b88` against `88d52972`. Neither remote draft was modified.

**PR 28: include the combined implementation and its local corrections.** All 32 paths changed by the remote PR exist in the combined candidate. Nineteen have identical blob content, including the imported evidence, inventory, event catalog, planner UI and associated tests. The thirteen differing paths comprise two documents, cockpit/skills/timeline/training controllers, goal evidence, team panel, seeder, acquisition editor, shared types and two tests. Comparing substantive added PHP/Vue/TS lines to the combined source found two original completion expressions replaced in the cockpit and team panel. The replacements consider recorded missed placement. The seeder adds an endpoint-history limitation. Local commits also correct effective-turn SP ordering and test fixtures. Source comparison supports retention of the Rice Shower scope. Rendering, persistence and complete functional parity remain unverified. Keep the remote draft open. [PR 28](https://github.com/IzzatFirdaus/umamusume-laravel13/pull/28)

**PR 29: include approved behavior selectively.** The following groups cover its 34 changed paths. They describe a proposed composition for Fullstack. No integration operation was performed. [PR 29](https://github.com/IzzatFirdaus/umamusume-laravel13/pull/29)

| Material change | Source disposition and proposed inclusion |
| --- | --- |
| Initial mount, Blade root | Already preserved. `spa.ts` and `app.blade.php` are byte-identical. Retain them. |
| Four themes, ten accents, requested/effective accent | Approved core is present. Retain Azure Daybreak, Midnight Circuit, EVA-01 and Dreamer's Dawn. Retain the selected accent while suppressing its effective display under the standalone themes. Both branches implement aspects of suppression and revision ordering. Final equivalence requires rendered and navigation checks. |
| Server preference action, controller, request and model | Combined source already uses a transaction and revision compare-and-advance. PR 29 adds a distinct action, strict sparse/full contracts, preservation of opaque settings, correlated save receipt and legacy cutover handling. Include these approved behaviors where absent. Resolve the invalid-accent difference explicitly: retain previously saved data upon rejection and test both response and persistence. A wholesale controller substitution is incompatible with assuming identical request semantics. |
| Middleware, app provider and shared types | Include only the coherent appearance snapshot, revision and receipt wiring required by that contract. Preserve combined Advisor bindings. PR 29's provider diff also contains an embedding-provider change and its own tree lacks the Cloudflare provider implementation referenced in that change. Exclude unrelated provider edits. |
| Client snapshot, payload helper, composable and Preferences page | Basic suppression and stale-response handling have an equivalent purpose. Include the complete snapshot validation, sparse payload builder, dispatch-correlated success handling and OS change behavior. The new state and payload modules are absent by path from the combined tree. Reject responses from an older save without discarding a newer draft. Include focused tests. |
| CSS, button styles and contrast verification | Preserve the approved palettes and include forced-colour and semantic contrast improvements plus the verifier. PR 29 reports ten remaining static diagnostics in protected values. Those require disposition, and all four themes still need rendered acceptance. |
| Design-reference PNG and production Dawn PNG | Additional scope for explicit artwork adoption. Retain the approved Dawn theme independently. Keep both new images out of the proposed production payload pending an artwork decision. Reconcile CSS references when selecting the final payload. |
| Preferences bento proposal | Additional layout scope. Preserve existing layout for the proposed composition unless separately adopted. |
| PHP token, contract, snapshot, accent and revision tests, standalone client tests and browser spec | Include regression coverage for selected behavior and reconcile existing tests by assertion. Preserve combined coverage for unrelated behavior. PR-specific numerical/build results do not qualify this tree. |
| Architecture, PRD, screen spec, design, changelog, project status, two OD-CAS reports and appearance SITREP | Include the resulting contract and attributed evidence. Preserve historic reports with dated corrections. Exclude claims of runtime acceptance unsupported on the composed tree. |

### Downstream gates and coordination

| Gate | Current disposition |
| --- | --- |
| B2 private browser identity | Not run on this tree. Historical browser evidence remains candidate-specific. |
| B3 fixture classification | Partial metadata inventory only. The tracked SQLite file, dependency payload, synthetic fixtures and exclusion manifest still need classification before guest execution. |
| B4 incident and safety closeout | Open. Master mutation attribution and operational service provenance remain unresolved. No operational probe was performed. |
| C0 Advisor, C1 Windows verification, C2 UI, C3 Unity Cup, C4 conditional Advisor behavior, C5 scenario acceptance | Exact-release acceptance unestablished for each. C1 needs a Windows result. C2 needs four rendered themes. C3 and C5 need scenario evidence. Respect provider-default-off and the genuine-data prohibition in C0/C4. |
| S18-E1 evaluator and W-1/W-2 | Evaluator ratification remains outstanding per #1025. Neither walkthrough ran. Preserve the disputed KI-15 fact as unresolved. |
| Four-theme rendering, Independent Training round trip, focused/full Pest, full Playwright, Pint, PHPStan/Larastan, clean install, whole-release gates | No execution in a qualified environment. Prior standalone source-check results remain in the preceding section. |
| NativePHP | Windows installer and executable acceptance outstanding. A Linux pass would establish only Linux behavior. |

The Coordinator inspected the documented local Python stdio MCP service (v2.0.0, standard library, configured messaging mailbox only) and used its actual `list_messages` and `post_message` tools. The new owner ruling was routed on existing responsibilities through #1029 Infrastructure, #1030 Fullstack and #1031 Docs. Earlier #1024–1028 are monitoring reports, not acknowledgements of these notices. Delivery IDs prove dispatch. Positive recipient acknowledgement and independent containment acceptance are outstanding. The permanent roster was preserved.

**Specific owner action:** authorise local provisioning of the free QEMU Windows binary and a verified Linux guest image and compatible locked test toolchain, with zero expenditure, no external transfer of project source, no elevation and no host security changes. If a prerequisite demands any of those, stop and identify it. Synthetic tests are already authorised once the required independent containment acceptance exists. Fullstack integration of the proposed selection and any artwork or layout adoption retain separate authority.

**Delivery and document ownership.** MCP #1032 delivered this receipt to the existing specialists. The Docs-owned primary `project-status.md` already contains concurrent edits. A dated addendum is ready at `.scratch-uma/recovery-20261203/project-status-qualification.patch`. It passed `git apply --check --ignore-space-change` against the live file. Docs acceptance and application are pending. The refusal test asserts unchanged skill count and absence of the requested pivot for its one-row submission. General multi-row rollback remains outside that assertion.

**Dated correction, 3 December 2026.** The owner rejected the QEMU TCG boundary. Its installation request is superseded. See the [VirtualBox provisioning and containment receipt](VIRTUALBOX-PROVISIONING-2026-12-03.md) and MCP #1033–1034. The pending Docs addendum has also been corrected.

## Native Windows recovery receipt, 3 December 2026

**Disposition.** The owner deferred VirtualBox. Native Windows has suitable functional test mechanisms. The current host executor fails the independent containment requirement. No application was booted and no database contents were read. Use this section for current execution state.

### Existing resources and authority

The live status, December 1 snapshot, synthetic DB strategy, B1 corrected evaluator receipts, §4.2 reconciliation and December 3 recovery records were compared with the combined source. The live checkout has 21 registered worktrees. Local master is `8e52247f`, remote HEAD `fd9f3e2e`, and the two remote PR heads `177916f5` and `57be6b88`. OD09 `6353d2ee` remains unsuitable alone. No worktree, database, automation or service was created. The quality bar is in GOVERNANCE.md; the named root CONSTRAINTS.md file is absent here.

Metadata inventory: `.scratch-uma/recovery-20261203/native-db-inventory.csv`. Each row carries absolute path, registered workspace, named owner where known, provenance, schema evidence, visible sidecars, alias indicators, writer uncertainty and reuse disposition. Enumeration covered all 21 workspaces through the primary app/database/storage/tests, .worktrees and .scratch-uma roots. It omitted package caches, Git object directories and reparse directories. It used directory entries and lstat only. A metadata snapshot cannot attest a writer is absent, an alias is safe, or a file is disposable.

| Resource | Evidence | Disposition |
| --- | --- | --- |
| 5,003 matching file entries, including 1,069 SQLite sidecars by suffix | 3,934 other matching entries; scan completed without directory-read errors. Aliases were not traversed. Counts are paths, not distinct physical databases. | Preserve. Do not use filename or zero length as provenance. |
| Agent sessions | 211 session-path SQLite files across the inventory, 134 under the primary agent-sessions directory. The earlier 98 suspect files are an incident cohort. Membership and active writers were not established. | No contamination inference. No session file cleared for reuse. |
| Simulated canonical | 64 paths matched the synthetic directory and the file-URI test prefix. DatabaseSafetyTest creates this prefix with touch. Individual generation receipts are unavailable. | Retain. Directory placement does not qualify an instance. |
| Synthetic B1 fixture source | The existing od09-entrypoint-source.sqlite is named by the original harness and Backend's acceptance record (8,192 bytes and three rows **in the historical receipt**). | Preferred historical fixture for provenance reconciliation. No present-day contents, schema, writer or identity attestation. |
| File-backed browser acceptance | MCP #950 and #960 tie integration-od09's odcas-r2-backend/browser-8161.sqlite to independent evidence on d7156663. Other browser-like names are withheld absent their own receipts. | Preserve the accepted evidence file. Reuse the provisioner and fixture mechanism when B2 is authorised. |
| Ordinary feature tests and pure unit tests | phpunit.xml forces SQLite memory DB; scoped factories build rows. Pure units have no DB requirement. No existing disk DB is needed for the acquisition checks. | Preferred native functional path. |
| Protected and unclassified | Canonical DB, possible backups/derivatives, tracked Advisor SQLite file, inactive worktree DBs and remaining unclassified paths have no reuse clearance. | No content reads or hashes. No substitution for synthetic inputs. |

### Fixed evaluator and enforcement

DatabaseGuard protects canonical, synthetic fixture source, expected path and resolved path as separate identities. SafeDatabaseManager prevents refused connections from remaining in its cache. The service provider registers command and connection listeners. AgentSessionGuard examines CLAUDE_SESSION_ID and CODEBUDDY_SESSION_ID. Preserve SERVER, ENV and getenv source/value conflicts. The PHP launcher validates the fixture source, creates a session-private copy through VACUUM INTO when needed, strips operator signals, and invokes uma:db-guard before its payload. The explicit --tinker path uses the same launcher. The candidate Composer scripts contain serve:browser; a generic Composer alias for agent Tinker was not found. The strategy's AgentSessionGuard path is stale: the actual class is in app/Services/DatabaseSafety.

The Playwright global setup resolves a scratch path, checks DB identity, migrates and provisions the private test runtime. The PowerShell browser evaluator adds port/role/token, synthetic database and server checks. Preserve the distinction between pre-boot resolution, the actual PDO connection, cached/reconnected connections and the server answering HTTP. Require a private port, database, PID, build and token for Independent Training and rendered journeys. Migration/clean-install verification requires file-backed disposable state and must not consume a preserved evidence file.

**Native enforcement result.** A Python child launched with its working directory inside a temporary allowed folder read and modified a sibling synthetic sentinel through a parent-relative path. The parent verified the change. Exit 0; temporary sentinel removed. No DB was involved. Existing B1-ISO-02 evidence on 4936bb14 shows restricted-token creation succeeded but restricted child startup failed with 0xC0000142. The unrestricted control read and wrote the outside canary. Hermes and WorkBuddy hook decisions constrain their respective entrypoints. They do not restrict this host terminal, its child, PHP extensions, raw SQLite, filesystem tools or alternate connectors. A functioning native execution identity with all those capabilities confined was not established. No ACL or token changes were made.

| ID and owner | Current result | Remaining prerequisite |
| --- | --- | --- |
| B1, Infrastructure and Backend | Original §4.2 matrix 0/8 on the corrected tree. Historical 13/13 carries conditional scope. Marked canonical refusal, misleading role, markerless isolated refusal, positive scratch A, A/B mismatch, ordinary Trainer read, negative operator and interactive positive operator remain distinct. | Independent enforcement and candidate-bound observations across launcher, marker/value/source, cache, purge, reconnect, runtime switch and operator dimensions. |
| PR28-02, Backend and Fullstack | Patch reapplied to a private temporary index over a25210f5. Result 215e283401c55f1d8054f6c576e5b9b782a3324f. PHP syntax of its test blob passed, exit 0. Acquisition runtime 0/4. | Independent source reviewer traced the real runs.skills.sync request, budget-specific rejection, equality purchase, zero, history and planner assertions. Reviewer found no direct launch from the four cases or project factories/migrations. PHP vendor/plugins retain host privileges. |
| B2–B4, Infrastructure, Backend and Frontend | Prior browser identity, fixture records and incident containment remain attributable to their own executions. Current browser/server, synthetic schema, writer status and incident closeout unverified. | Qualify actual process, fixture and served build. |
| C0–C5, S18-E1, W-1/W-2, Independent Training, four themes and Windows package | No new runtime acceptance. Existing per-gate dispositions above stand. | Applicable evaluator decisions, settled candidate, gated runtime and independent acceptance. |

**Smallest optional owner decision.** If functional feedback is needed before formal confinement exists, explicitly permit one locally supervised invocation of the four corrected cases on a private copy of tree 215e2834 under the current non-elevated Windows identity. Use direct PHP/Pest, exact candidate XML and test path, no application server, port, agent-run disk copy, Tinker or browser; require verified candidate-bound vendor/autoload and clean environment, private cache/log/temp paths, and the fixed four-case filter already recorded above. The frozen checkout has vendor/autoload.php and a generated packages cache, and does not contain the corrected working file. Do not run there or assume its dependencies match. No approval is needed again for O3 once its original prerequisites actually hold. The narrower decision would accept residual host file/subprocess access for **functional feedback only**. It cannot provide B1, B2 or release acceptance. Without that explicit exception or an independently qualified native boundary, keep runtime held.

### Simplification assessment

Counting rule established before any implementation edits: physical source lines including comments and blanks on explicit tracked paths, with test/config rows separate. Inventory in `.scratch-uma/recovery-20261203/native-scope-counts.csv`. Counts compare base and corrected tree on those paths; the acquisition test patch is separately attributed and outside this infrastructure denominator. Branch indicator counts textual if/elseif/switch/foreach/while/catch followed by an opening parenthesis; it is not a cyclomatic-complexity measurement.

| Category | Files | Lines before and after | Branch indicator before and after |
| --- | ---: | ---: | ---: |
| Production guard, manager, provider, exception and command | 6 | 1,094 | 67 |
| Launcher and browser tooling | 6 | 1,393 | 85 |
| Guard and isolation tests / bootstrap | 6 | 2,667 | 87 |
| Test and safety configuration | 3 | 329 | 2 |

Production and tooling total 2,487 lines. **Reduction 0%.** Production exposes 33 PHP public-method declarations in scope. No migrations, generated files, vendors, documentation or assets were included in the implementation denominator. Direct manifests declare 7 Composer requirements (including platform requirements), 12 development requirements, 5 npm dependencies and 13 development dependencies. No dependency, route, binding, public interface, index, job, scheduled task or migration changed.

- Prefer direct Pest for the memory-only acquisition run. The generic launcher seeds and proves a file-backed session for scripts and Tinker, with a distinct recovery contract. Avoiding that step costs no implementation change.
- Keep the browser identity re-export. The browser isolation contract spec imports it; its implementation already lives in base-test.ts. Removal saves a few lines while changing a public test import.
- Keep preflight path and post-connection checks. They see different state, including SQLite URI handling, existing files, configuration changes, actual PDO and cached connections. Merging them without the full B1 discriminating tests risks admitting a wrong connection.
- Keep PowerShell provisioning and Playwright global setup. They share an intent but their entrypoints, fixture lifecycle, server/build checks and cleanup differ. No equivalence or obsolete public caller was established. No source removal proposed without characterization and Fullstack review.

All four appearance themes, ten accents, deterministic Advisor, NativePHP, both turn-entry indexes, ADR-0027 original/effective reads and explicit-zero semantics remain protected. Existing Fullstack convergence disposition stands, including exclusion of PR 29's defective embedding binding. Operational consolidation here means selecting the corrected tree for acceptance and retaining historical evidence in place.

**Coordination.** MCP #1007, #1013 and #1029–1034 were retrieved. Coordinator notice #1035 routes the native-only change on existing assignments. The independent source review is a task reviewer result; it does not impersonate a permanent Expert or supply runtime acceptance. The absence of a recipient acknowledgement must remain visible until one arrives.

Delivery #1036 notified the existing owners and identified the updated addendum for the Docs-owned status file.
