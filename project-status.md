# TrainerDesk project status

**Reconciled:** 2026-11-27 11:16:38 Malaysia time (UTC+8)  
**Product:** Trainer Desk / TrainerDesk, v3.0.0 pre-release  
**Phase:** Integration, residual implementation, safety remediation and release qualification  
**Release:** **NOT QUALIFIED**  
**Safety:** **Task #12 CONDITIONAL · Backend delivery msg#49 REJECTED · canonical database incident OPEN**

This is the shared project-state entry point. Paths in backticks resolve from the primary checkout, `D:/Projects/umamusume-laravel13`, unless a worktree is named. Use the canonical specifications and plans for requirements and sequencing. The status below records independently observed source, Git, artifacts and coordination, alongside attributed execution evidence. Integration means ancestry on local `master`. Publication and acceptance are separate checkpoints.

## 1. Executive status and continuation

1. Continue the existing P0 work. Backend implements the four-identity fail-closed database correction under #156 and #198 with Fullstack architecture review. Fullstack owns the Dashboard effective-position and qualitative Energy fix under #175/#191, with Frontend rendered acceptance. Both streams use independently constructed synthetic data.
2. Fullstack reviews the frozen Backend safety, seeder and guard deliveries by exact commit and scope. Existing safety verification at `962c85b5` stays attached to that candidate. The exact corrected safety tree still needs independent acceptance and controlled integration.
3. Infrastructure closes browser provisioning and the remaining Windows workflow candidate under #193. Frontend and UX continue scoped UI and accessibility checks on a guarded private server. Advisor route diagnosis and mocked provider work can proceed independently within existing authority.
4. Coordinator consolidates delivery and acceptance receipts, and Docs reconciles the operating model, the issue register and canonical references. Integrated release gates follow safe isolated execution and a settled candidate. The incident investigation and release decisions remain owner-gated.

## 2. Product and architectural boundaries

- Single Trainer, Global English release of Umamusume: Pretty Derby. Laravel 13, Inertia, Vue 3, TypeScript, Tailwind v4 and Vite. SQLite only with WAL and busy timeout. Loopback operation, no authentication, hosted deployment, multi-user mode or alternative authoritative store. Read-only JSON under `/api/v1`. The typical application stacks and version pins belong in `VERSION.md`, `composer.lock` and `package-lock.json`.
- Preserve the career, Snapshot, Independent Training and historical-import distinctions. Record observed values, explicit zero, unknowns, derived values and source-backed reference facts separately. Catalogue ingestion uses isolated fetch → snapshot → parse → normalize → match → promote/review, configured sources, provenance and protection of manual rows. Global and JP eligibility remain distinct.
- ADR-0001 governs Energy and decision guidance. ADR-0038 keeps the deterministic Advisor authoritative. Optional AI is disabled by default, read-only, fails open to the deterministic recommendation and performs no automated gameplay actions. No speculative simulations, unsupported mechanics or win probabilities. Telemetry is optional and failure-isolated.
- ADR-0027 governs append-only turn corrections and effective readers. Preserve both `turn_entries_run_turn_lookup` and `turn_entries_run_turn_original_unique`. ADR-0034 preserves manual Team Rank. ADR-0039 governs the recorded Unity Cup roster: up to 20, one ACE per distance, observed count distinct from recorded rows, member origin and exact support variant, ten aptitudes, no per-member skill table or deck-generated roster.
- Preserve Azure Daybreak, Midnight Circuit and EVA-01, keyboard and focus behavior, forced colors, reduced motion, responsive layout and contrast. WCAG 2.2 AA and the project’s 44px target remain distinct. Follow the Global terminology, absence copy and visual rules in `DESIGN.md`, `SCREEN_SPEC.md` and the C-1 to C-9 quality bar.
- Manual artwork mirror and honest missing-art states. Local Windows installer is approved in scope. Public distribution, updater and cloud deployment remain deferred. N7.1 is accepted, N7.2–22 require individual decisions, and the ND-1–16 register carries separate rulings. A0.14/KI-126 member skills were declined, D06 collection/limit-break architecture deferred and D07 broad Scenario Detail redesign declined. The later API/1.0 maturity track retains its four PRD questions, response-shape documentation and API/schema defect closure.

## 3. Permanent Experts and workspace ownership

| Expert | Role | Existing ownership |
|---|---|---|
| Coordinator | Senior Project Manager | `coordinator`; coordination, dependency control and evidence acceptance. Main-checkout read-only oversight and durable coordination records. |
| Fullstack | Senior Developer | `fullstack`; `.worktrees/fullstack`. Architecture, cross-layer work, exact delivery integration, master and worktree coordination. |
| Backend | Backend Architect | `backend`; `.worktrees/backend`. Laravel contracts, persistence, containment, seed fidelity and backend verification. |
| Frontend | Frontend Developer | `frontend`; `.worktrees/frontend`. Vue/TypeScript, accessible UX, browser isolation and rendered acceptance. |
| Docs | Technical Documentation Engineer | `docs`; `.worktrees/docs`. Canonical docs, issue register and provenance, scoped Docs publication and documentation evidence. |
| Infrastructure | Infrastructure Operations Expert | `infrastructure`; runtime, Windows CI, disposable provisioning, scheduler readiness, telemetry qualification and operational evidence. Use an authorised registered workspace or evidence path. |
| Research | Deep Research Expert | `deep-research`; source research, evidence, provenance and MCP delivery. No code/Git integration, canonical publication or DB work. |
| UX | User Experience Researcher | `ux`; independent heuristic, usability, accessibility and rendered evaluation on verified disposable environments. No independent implementation or unapproved redesign. |

All eight existing permanent sessions are formally recognised under #159. Preserve existing identities and versions. Four permanent implementation worktrees remain assigned as above. The detached `docs-delivery8` checkout is a preserved delivery workspace. The earlier experimental Researcher automation remains closed and is a separate identity. WorkBuddy checkout checkpoints preserve state and confer no delivery or authority transfer. Use the role identification convention in Expert reports and English for coordination.

## 4. Owner authorisations and restrictions

| Mailbox record | Current scope |
|---|---|
| #156–157 | Backend four-identity containment and KI-170 implementation under Fullstack architecture review. The Proposal Only wording in the earlier P0 SITREP is superseded for implementation authority. Synthetic verification. Fullstack scoped local integration for five exact Infrastructure candidates. Complete KI-174’s approved deferred-performance contract with Frontend and UX. |
| #158 | Coordinate bounded disposable browser provisioning and 3-theme/4-viewport evaluation. Frontend owns dead Support Card link, IME protection and dialog dismissal corrections within approved scope. |
| #159–160 | Recognise eight Experts. Authorised implementation Experts can make verified, scoped local commits in registered worktrees. Fullstack retains integration and Docs retains scoped normal push to `docs`. Non-destructive worktree reconciliation follows preservation of unique work. |
| #161, #164 | Shared research, coordination, Infrastructure, verification and UX evidence in designated scratch subtrees. Durable Coordinator state outside the app database. Research deliveries require files, hashes and actual receipts. |
| #162 | Contract-preserving Advisor repairs for demonstrated revision, cache, stale-response, evidence freshness, duplicate analysis, timeout and fallback defects. No unsupported rules, new schema or runtime expansion of the test-only alternatives evaluator. |
| #163 | Mocked/synthetic operational qualification and disposable packaging. Hosted CI after safe integration and publication authority. Read-only provider research and local accounting. Conditional same-session wake-up if WorkBuddy compatibility is proven, with deduplication, durable state and safe recovery. Manual resumption in the meantime. |
| #175/#191, #192, #193, #196, #198 | Existing Dashboard dispatch and evidence contract. Visible fallback and retry in Advisor Settings work. Infrastructure workflow/provisioning follow-up. Separate HTTP 503 diagnosis. Backend implementation steering for containment. |

Genuine DB access or forensic preservation, operational DB restore/migrate/seed/delete, live scheduler restart, provider activation or billing, telemetry transmission, destructive worktree recovery/archive cleanup, master publication, distribution, tags, release gate exceptions and deferred/declined/source-gated expansion each require separately evidenced authority. Local Git authority does not extend to hard resets, force pushes, blanket staging, shared Git metadata edits, stash destruction or worktree removal.

## 5. Verified Git and worktree identities

Snapshot from `git worktree list --porcelain`, index/worktree status, ancestry and commit inspection. Dirty counts include visible tracked and untracked paths at capture, before the status swap. A worktree diff is evidence of edits in progress. Three status copies under named recovery/pre-merge scratch folders are historical snapshots.

| Checkout relative to primary repository | Branch | HEAD | Tree | Master-only / worktree-only commits | Worktree changes |
|---|---|---|---|---|---|
| Primary | `master` | `949e597aa37e60e1130aaf7485baf61c48880242` | `df92e99f` | 0 / 0 | 19 entries, including status, three containment paths, Windows workflow, register, research/docs and frontend assets/tests. |
| `.worktrees/fullstack` | `fullstack` | `949e597aa37e60e1130aaf7485baf61c48880242` | `df92e99f` | 0 / 0 | 4 Dashboard source/test edits. |
| `.worktrees/backend` | `backend` | `5dabd74786211a84df006c04283fcf14f0ee1b0f` | `6d59a6f6` | 61 / 3 | 3 untracked files, including status and test logs. |
| `.worktrees/frontend` | `frontend` | `b4dbd17eaf4a36e50216d375a289074f869ccc74` | `c1acfa6e` | 5 / 11 | 9 Cockpit, roster, catalogue, wizard and Help files. |
| `.worktrees/docs` | `docs` | `8b42eb966468d32567e4e5f818a32ba84818a5cb` | `2d2e0c71` | 6 / 1 | Issue register modified. |
| `.worktrees/docs-delivery8` | Detached | `1db4aacecda303b73b73d3314859c08bf10d2bd9` | `0d617d2b` | 10 / 0 | 3 modified documents, including status. |

GitHub independently returned published [master at fd9f3e2e](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/fd9f3e2ef0f67158a09109e1e8143de21f39a462), matching local `origin/master`. Local master is six ahead and zero behind. Local tracking refs: `origin/docs=8b42eb96`, `origin/backend=3f720e04`, `origin/frontend=3e154920`, `origin/fullstack=1d85c86c`. Local tags: `0.1.0`, `2.0.1`, `2.0.2`, `2.1.0`, `2.1.1`. The main repository, worktree parent and five registered linked checkouts hold independent copies of this status file.

| Delivery | Verified scope | Disposition |
|---|---|---|
| `4e833892` | D1 targeted remediation: fixture, ADR-0027 live read, C09 facets and Rosy Scheduled. | Local master, ahead of published master. |
| `9f2709a4` | Integrates reviewed Docs delivery content from `8b42eb96`; first-parent changes and conflict decisions matter. | Local master. The commit has one parent and a seven-file docs-only effective diff. Docs tip remains unique despite landed content. |
| `712bb8ea` | Removes obsolete Cockpit correction producer, frontend payload/form contract and aligned test expectations. | Local master and Fullstack. Dedicated Turn Edit remains; Fullstack #165/#185 report 3 focused cases, 181/1,334 related and 48/554 ADR-0027 results with overlapping scope. |
| `bf50b9e7` | Scheduler cadence assertion pins cadence and label to the same output line in `IndependentTrainingLifecycleTest`. | Local master and Fullstack; Infrastructure #166 reports 13/40. |
| `9a73c981` | Four Infrastructure candidates: `artisan`, `phpunit.xml`, `tests/bootstrap.php` and `tools/scheduler.ps1`. | Local master and Fullstack. Workflow candidate is separate. |
| `949e597a` | Advisor fingerprint covers objective and relevant race state, with targeted regression tests. | Local master and Fullstack. |
| `962c85b5` | Frozen Backend synthetic safety candidate, with #150 focused verification. | On current Backend lineage, outside local master. |
| `2a1a9936` | Backend seed provenance updates and removal of Run 3’s borrowed deck fixture, with focused test changes. | Backend only. Focused 11/11 and 12/12 are attributed. |
| `5dabd747` | Backend DatabaseGuard path-disclosure change, one source file. | Backend only. Focused 6/6 is attributed. |
| `caa00695` | Historical Docs delivery merge by Fullstack. | On master lineage. Not current Backend HEAD. #189 used the wrong SHA and a Docs author label, #197 says Backend posted it. |
| `92353e81` | Preserved synthetic-only isolation test. | Preservation branch. Review the exact candidate separately. |

Earlier local and published pins `320421e7`, `0f58aefb`, `6e17dca0`, `3b9415c6` and `fd9f3e2e` carry historical evidence at those revisions. The mixed automatic `52f36129` checkpoint preserves Task #10’s legitimate validation/tests together with runtime artifacts. Keep it as recovery evidence and integrate only verified intended changes. Destructive-reset recovery equivalence remains a separate A2 obligation. The earlier Docs merge regression around `67e7d947`/`23581aa2` was followed by restoration `57faa9de`/`b9a714f2`. Docs memory attributes it to the stale merge-side tree dropping master Task #12/Check #6 changes. Preserve the historical restoration and require independent effective-tree review and incident disposition.

## 6. P0 database containment and incident

**Four-identity implementation authorised. No committed delivery at the measured Backend tip.** During reconciliation, three containment diffs appeared in the main checkout: `config/database-safety.php` pins the canonical default and adds synthetic scope, `DatabaseGuard.php` adds synthetic-scope helpers, and `tools/agent-run.php` adds override stripping and path validation. These are uncommitted edits in the main checkout rather than the assigned Backend worktree. Ownership, launcher ordering, separation of fixture source, and complete synthetic authorization coverage require confirmation on an exact candidate. No tracked Backend edits or delivery receipt were present at the checkpoint. Keep the protected operational canonical identity bound to `database_path('database.sqlite')`, a separate validated independently constructed synthetic source, the expected test/connection identity `UMA_EXPECTED_DATABASE`, and the actual resolved connection identity checked on bootstrap and reuse. Current work requires removing the ability for `UMA_CANONICAL_DATABASE` to redefine the protected identity, stripping inherited override paths, and validating canonical, URI, normalized Windows path and junction/symlink cases along with subprocess and reconnect behavior. Any VACUUM fixture source must be disposable and validated before use. #198 requires implementation with exact candidate evidence.

**Task #12 CONDITIONAL.** Base changes and Check #6 are on master via `0f58aefb`. Older test versions could open the genuine DB or create fixtures from it. Backend #42/#49 are rejected and earlier green reports cannot prove isolation. #150 reports independent Fullstack synthetic verification of `962c85b5`, 55 passed/119 assertions plus Pint/PHPStan and an exact positive/negative matrix, with the three SHA-256 prefixes `9f207474` (DatabaseSafetyTest), `ed634e9b` (AgentSessionIsolationTest) and `6382a533` (launcher). Earlier isolation-test hashes `8bc64e4a` and `6b72a6ab` are superseded. Junction/symlink/URI coverage remained a gap. Carry results only for the exact tested revision. Prior genuine read access was reported in #132/#136. Write occurrence and residual effects remain unresolved.

The synthetic authorization matrix independently covers both marker names across SERVER, ENV and getenv, including precedence, absent/false/null/empty and valid nonempty `"0"`. Demonstrate marked agent denial regardless of ACK/override or misleading role, markerless isolated denial, expected scratch A success and actual B denial, cache/purge/reconnect/runtime switches, ordinary simulated canonical Trainer operation, and operator missing-signal/noninteractive refusals. Any positive destructive-authorization control uses a supported interactive simulation with both signals. Collect target identity, observed decision and disposable state evidence at actual entrypoints. An inherited signal cannot confer operator authority.

| Check | Current acceptance | Remaining |
|---|---|---|
| #1 Connection lifecycle | Historical PASS | Revalidate affected boot, switch, purge and reconnect paths against final containment. |
| #2 Multi-session isolation | PARTIAL | Verify actual distinct Expert/child contexts and native IDE environments. |
| #3 Browser identity | Outstanding | Prove expected role/token/DB digest/noncanonical identity and PID; wrong host/port/DB/role, occupied port, replacement worker/retry, and correct private server. |
| #4 Maintenance authorization | Integrated base, CONDITIONAL | Verify independent marker, role, target and TTY/ACK controls on the final synthetic candidate. |
| #5 Expected identity | Historical PASS | Repeat affected A/B and cached-PDO controls. |
| #6 Fixture classification | Integrated/PASS, scoped | Frozen `82786761` / master `0f58aefb`. Keep fixture flag, catalogue eligibility and manual flag independent. Page vs API equivalence and external real-record provenance remain separate. |
| #7 Docs/classification | PARTIAL | Reconcile dated evidence, release failure classifications and canonical texts. |
| #8 Persistent-data preservation | Historical structural PASS; incident OPEN | Bounded owner-approved offline preservation and legitimate-change analysis remain outstanding. |

Canonical automation incident: historical reports on the experimental Researcher run mention an invalid email, test-message artifacts, guard refusal and possible insert/delete/count. Exact sequence, mechanism and residual effects remain open. Laravel guards do not establish OS-level isolation of raw clients. Main-file hash or an integrity check alone cannot establish historical absence of writes or WAL-consistent preservation. Keep the automation paused. The canonical preservation procedure requires owner approval, coordinated SQLite-consistent offline evidence and comparison with a trusted prior backup. Historical SQLite audit reported WAL, normal storage, integrity/FK checks and both turn indexes serving distinct queries. The unexpected `t` table and effective runtime/path-history questions remain evidence, not a cleanup assignment.

## 7. Functional acceptance ledger

| Area | Current disposition and acceptance |
|---|---|
| Dashboard / UX-CO-4 | UX #188 and Docs #194 reproduced separately: imported career has one recorded row at effective turn 67, and numeric-only projection dropped the recorded low band. Fullstack’s four-file working-tree diff contains a position/Energy candidate. Require exact frozen identity, synthetic automated regression and agreement across Dashboard, Careers and Cockpit: 67 of 72, labelled logged count as appropriate, Low band, Team Rank S and `Imported snapshot at turn 67.` Verify fresh dev/build assets rather than changing the genuine career. |
| KI-169 | `canChangeScenario()` landed in `94310152`. Register records 6/33 focused and removal of a 12-failure cluster at newer revision. Implemented pending release verification. |
| Historical import / KI-170–172 | KI-171 Rosy Kyoto Daishoten and Arima Kinen `Scheduled` correction is local master. Treat Scheduled separately from Entered or an achieved objective. Backend `2a1a9936` carries note provenance/refresh and KI-172 borrowed Run 3 deck removal. Verify original accepted refresh/repair, seed ownership, no false provenance, preservation of user-entered facts and effective integrated contract. Current master still lacks that delivery. |
| KI-173 | Backend `5dabd747` addresses guard disclosure and remains unintegrated. UX found a drifted line-based exemption in the historical failure. Frontend edits include roster and Help changes; require scoped review and green repository identifier, visible absence reason/title and dash-hygiene cases on the integrated tree. Keep the historical Scheduled issue label distinct from current KI-173. |
| KI-174 | `712bb8ea` retires obsolete Cockpit correction UI/payload. Frontend’s uncommitted Cockpit diff implements a candidate `cockpit-secondary` deferred resolver with rescue and `performance_input`; exact delivery, integration and independent acceptance are pending. UX found inline props and malformed-row rescue failure at `9a73c981`, with no measured usability loss attributable to deferral. Verify initial omission, group reload, placeholder/card, rescue and relevant scenario behavior. |
| Roster and team | D01/ADR-0039 implemented and historically verified; D-8 calendar and D-10 preseason accepted. Verify current roster CRUD/limits/identity/aptitudes, manual Team Rank, four manual WIN/LOSS/null rounds and clear/omission semantics. Keep observed count, actual rows, and the rank model distinct. |
| Task #8 six contracts | Backend producer 34/271 reported historically. Require rendered calendar, manual Team Race countdown, independent computed Finals countdown, observed member count, Career Reference and standard schedules. Verify null/zero/recorded/unknown, explicit clears, reload, invalid input and scenario switches. Calendar anchors: Junior Late Dec, Classic Late Jun, Classic Late Dec, Senior Late Jun, Senior Late Dec. One sourced slot model. |
| Turn corrections / ADR-0027 | Dedicated Timeline → Turn Edit → update path. Verify repeated corrections, original/effective readers, decision snapshot and omission/rollback, stale revision and migration behavior. UX flagged leftover `edit_turn` comments and a dead decision URL as follow-up. |
| Career and catalogue | Preserve Preflight, imports, Snapshot, Independent Training, N7.1, manual build targets, C05 scenario lock and C09 facets. Verify Career Reference source-career and Veteran Detail links, absence/deletion/scheduled behavior, read-only source fields, and truthfully labelled Cap/Result Points. |
| Source Ledger and race facts | Verify historical/resolved involvement, open/resolved/mixed/none/unknown, provenance and affected-sources vs count. Preserve source eligibility, race surface/tier/distance/fans and honest absence. |
| UI and accessibility | R0–R5, Phase 5 and nine revision areas retain historical implementation and mixed verification. Open: TeamRoster link, IME, dialog dismissal, WizardDeckErrorPath N3.20 inline slot errors, applicable N5.1–5.5/N3.39/N6.17/N6.8, query return, focus, reduced motion, Axe/contrast, three themes and 1280/768/390/320. Rendered recommendations, corrections, disclosures and empty states require current evidence. |
| Source-gated/declined | Trackblazer variant selection is **implemented** (`3ec0dee9`, `app/Services/Career/TrackblazerVariant.php` blob `17034f9f`, called from `TrainingRun::gradeObjectives()` `:1104`), but the `STRONG='B'` cutoff and predicate order are a derived owner ruling, not publisher fact; exact aptitude letters, base-vs-inherited scope and precedence remain source-gated. Grand Concert S9–S18 gates are stale as "no evidence exists": `docs/UMAMUSUME_REFERENCE.md` §2.2.4 already records five Global client frames (2026-11-12) plus the official notice; the gates are owner-gated acceptance, and numeric Hype arithmetic, max Live Bonus level, full Technique table, collaborator count, inheritance uncap ranges and a captured frame in-repository remain genuinely unrecorded. S18-E1 remains open. Happy Meek exact rewards remain disputed. Keep ND-4 offered/completed/withdrawn, recorded reward and no invented third state. Areas L–P remain source-dependent. No guessed completion percentage for the 250 organisational assignments. |

Historical Rice Shower benchmark, from 68 captures (67 distinct): Blue Bloom / Dreaming Big, Team Rank S, league 8th, Senior Early October, imported turn 67 and five remaining, GREAT mood and low-band Energy of unknown exact value. Stats 607/577/549/736/397, caps 1325/1322/1368/1308/1800, Skill Points 173, fans 209,245, team grades A/A/A/S/A, Unity trainings/Spirit/Extreme bursts 55/6/5. Twenty observed members, 18 identifiable including trainee and two unknown. ACE assignments Sprint Seeking the Pearl, Mile Nishino Flower, Medium Tokai Teio, Long Rice Shower, Dirt Haru Urara. Four preseason wins. Reported reconstructed #54 is not proven equivalent to original #48. Claims concern captured evidence, never current genuine DB contents.

## 8. Advisor architecture and providers

- The named GET route `runs.advisor-analysis`, `AdvisorAnalysisController`, Cockpit `advisor_revision`, rail/panel and revision machinery are present. Earlier missing-wiring report was for an older tree. Local master `949e597a` adds same-turn objective/race coverage. Fullstack’s aggregate 103/441 is attributed. Verify disabled 404, analysis/fallback response, unavailable path, late same-turn response rejection, evidence-index freshness, concurrent deduplication, timeouts and no writes after integration. Note-only edit exclusion remains documented.
- The cache has historically used a revision-scoped key and 900-second TTL. Revision-based invalidation and stale-client-response rejection are distinct requirements. Test-only alternative evaluation remains outside approved runtime scope.
- Fullstack #185 reports Logfare Clef model removal and the chain provider 404 → null → deterministic fallback. #195/#196 explicitly keep an unexpected application HTTP 503 open: reproduce on synthetic data and trace the actual HTTP status/body through provider, controller, middleware and Inertia/client handling. Current source still contains the Clef adapter/config and Clef-specific panel copy. No live-provider conclusions are inferred from source or mocks.
- Existing #168–172 and #176 increments cover deterministic failure handling; separate decision, explanation and embedding contracts; Cloudflare Clef/Clef-flash and EmbeddingGemma 2 (768 proposed/evidenced capability); compatible Ollama, Gemini, OpenAI-compatible and Mistral/OpenRouter/9Router where validated; Settings, monitoring and evidence. Existing adapters are partial implementation. Keep observability exporters separately configurable. Include deterministic-only and validated structured-output decisions, lexical-only retrieval fallback, explicit dimensions, batching and endpoint-specific auth. Derived index identity includes provider, model, dimensions, preprocessing and corpus revision. Rebuild safely and invalidate analysis caches on material provider/index changes. Docs prepares explicit ADR amendments before architectural changes land. Require exact candidate source, model/device compatibility evidence, mocked success/error/fallback and no capability conflation. Provider capability research is evidence, not permission to activate anything.
- Settings work remains outstanding for selection and purpose-specific model labels, masked credential status with replace/remove, model discovery and manual entry, validated API base URL, Cloudflare account ID, explicit test action, index provider/model/dimension and rebuild state, safe local usage/diagnostics and protected deterministic fallback. #192 adds distinct user-visible fallback and Try again. Keep raw credentials out of UI payloads, logs, browser storage, MCP and Git. Use approved server-side secret storage, preserve endpoint validation and TLS, and coordinate any new credential persistence with the Coordinator first. Keep provider availability, connection tests, unsupported capabilities and offline state distinguishable. No provider activation, telemetry sends, billing or schema expansion under this work.

## 9. Infrastructure and operational qualification

- `9a73c981` integrates 4/5 reviewed Infrastructure candidates. The test bootstrap removes only the two problematic WorkBuddy payload environment entries and preserves session and DB markers. Scheduler PID/CRLF and cadence fixes are local. The Windows workflow candidate remains separate. The current file is tracked despite the parent ignore pattern. Its uncommitted main-checkout candidate matches `fa06c737…` and removes the job-level empty `ELECTRON_RUN_AS_NODE`. #193 routes it to Infrastructure, but no dedicated Infrastructure worktree is registered. Coordinate authorised residency with Fullstack before any commit.
- Infrastructure #140 reported 81 passed / 325 assertions across AI pipeline, provenance, revision and route at `fd9f3e2e`, plus a temporary cache exercise 2/22. That evidence used disabled/mocked providers, lacked a captured primary execution receipt in the SITREP and did not measure middleware `terminate()` worker occupancy. Langfuse/Latitude defer export to terminate; each configured timeout is 5s and worker occupancy may outlast the response. A historical both-provider 10.09s result is attributed. Live scheduler restart and provider/telemetry sends remain gated.
- Bounded browser evaluation was authorised under #158/#163. UX #188 reports the provisioner failed to load its intended environment and passed a mangled SQLite path. A separate explicit-environment-variable synthetic run on loopback 8001 succeeded for reproduction. This is evidence from the UX packet, no live server claim. Infrastructure owns repair or retirement and verified provisioning. Use per-session port/database, fresh assets and role/token/target/PID preflight. Keep Apps/Playwright/Pest resources independent.
- Historical Windows fast gates failed missing NumPy/Pillow. Published workflows and local candidate must be evaluated by run and SHA. The Actions listing records [Windows Build #69 failed at fd9f3e2e](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/45871111400) and a separately listed [Windows Acceptance #59 success](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/45871634008). These results cannot qualify packaging for `949e597a`. Require fast-gate outcome, producer artifact identity, installer build and powered disposable executable acceptance for the exact release SHA. Settle package/tag order with owner.

## 10. Research, UX and documentation

| Evidence | Disposition |
|---|---|
| Research #180–182 | Three artifacts delivered in `.scratch-uma/research/` and accepted as deliverables by #183: Global rules `7b392883…` (4,767 bytes), scenario opportunities `70ff065f…` (3,287), Advisor matrix `19cc4f11…` (17,799). Substantive correctness and rule adoption remain with Fullstack/Backend. |
| Research #186/#187 | Correction receipt and provider matrix. The #187-era hash `172cd775…` was observed earlier in this reconciliation. A subsequent disk revision measured `120cad8a13f0dcedb3d2d62d163dfc34ea13e910c5737c66b2ea665d3b4a95ba` (18,634 bytes) with no newer mailbox receipt through #198. Require Research to bind the revised bytes to a delivery and validate endpoint/model claims before use. Final report clarifies the original three hashes stayed unchanged and corrections were documented in the report. Preserve differing source claims until accepted. |
| Source content | Keep Global/JP separation and uncertainty. Research distinguishes Happy Meek 30 SP win / source-specific loss values, per-duel cap and Energy mechanics, and scenario-wide caps. Extreme Spirit Burst, support effect 31 and Good-Luck Charm lack a verified linkage. Preserve Trackblazer source-gated precedence (implementation landed, publisher thresholds unconfirmed) and Grand Concert S9–S18 owner-gated acceptance (evidence recorded, numerics unrecorded). No invented gameplay inputs. |
| Attribution | Docs authored correction records #101/#103/#105/#107/#109/#110. Historical Deep Research evidence #70–73/#81–84 and later #180–182/#186–187 are distinct. Use `ux`, not the obsolete label. |
| UX evidence | `.scratch-uma/ux/ux-rendered-20261127-dashboard-p0.md`, `ux-eval-20261127-ki173-174.md` and `.scratch-uma/verify/verify-dashboard-p0-20261127.md` support the dated reproduction. Some cockpit theme/viewport checks, overflow and no-JS-error observations are scoped to that run. Dashboard theme capture timing and Axe/contrast remain open. |
| Docs and issue register | Preserve master and Docs-side edits. Classify current KI-169/170/171/172/173/174 by exact source and candidate, reconcile duplicate or stale index language in the owning register, and update operating-model authority per #159–160. Historical research, contested statements, run identities and separate source approval stay in their owning records. The currently untracked `docs/EXPERT-OPERATING-MODEL.md` is a competing copy to reconcile through Docs. |

## 11. MCP, durable checkpoint and Endgame

`trainerdesk-chat` is pinned local Agent Chat v2.0.0, asynchronous stdio with an external mailbox, room `trainerdesk`. Callers supply author labels. Use directed recipients and incremental reads through completed pagination, `reply_to`/ACK with the actual message identity, and a stable idempotency key only for identical retries. Maintain exact SHA, paths, verification and acceptance in handoffs. MCP gives no authentication or automatic wake-up. Historical WorkBuddy ↔ stdio #23/#24 established exchange, persistence and idempotency. Other IDE clients still need native exchange proof as applicable.

**Latest verified coordination:** room high-water mark **#198**, authored by `coordinator`, corroborated by `.workbuddy-ai/memory/2026-11-27.md` checkpoint 198. #193 is the owner-supplied starting reference and the actual Infrastructure follow-up message. #195 reconciled post-#193 Git and Dashboard evidence, #196 clarified 503, #197 corrected attribution and #198 steered Backend to implement. Read-only retrieval was from the dedicated coordination mailbox. No message or fabricated acknowledgment was posted by the reconciliation session.

Durable handoff locations from #164: `.scratch-uma/coordination/`, `.scratch-uma/research/`, `.scratch-uma/infra/`, `.scratch-uma/verify/`, `.scratch-uma/ux/`. The designated `.scratch-uma/coordination/` directory was absent at discovery. The dedicated mailbox and `.workbuddy-ai/memory/2026-11-27.md` supply the observed durable checkpoint. WorkBuddy memory records Endgame activation at checkpoint 193. Endgame preserves the same eight sessions and dependencies: each Expert acts continuously within existing authority, verifies at coherent checkpoints, delivers exact evidence, and resumes independent work when a dependency is pending. Stop only for a real blocker, restriction or owner decision. Manual resumption remains normal pending compatibility proof. No polling loops, substitute Expert sessions, new assignments or new delivery authority.

## 12. Dependency-ordered remaining work

| Order | Existing continuation |
|---|---|
| Current A1/A2 | Use measured workspace identities and preserve dirty edits. Independently close recovery equivalence and historical Docs merge cause/effective-tree evidence. Read-only investigations can proceed in parallel. |
| P0 B1 and Dashboard | Implement four-identity fail-closed containment and qualify exact synthetic candidate. Verify and land Dashboard projection/rendering correction independently. Review existing Backend frozen deliveries against intended seed/guard/safety scope. |
| B2/B3/B4 | Clear browser identity, fixture classification residuals, and eight-check evidence. Coordinate approved offline incident workflow only after owner authority. |
| C0–C5 | Verify same-turn Advisor integration and diagnose HTTP 503 on mocks/synthetic. Run existing #176 increments, repair provisioning and finish UI/Unity Cup/approved scenario contracts. Keep separate optional operational AI and source-gated scope. |
| D1–D5 | Close classified failures, run full Pest and browser suites on one settled tree, qualify isolated fresh install, assets/artwork, quality/security/docs gates and exact artifact provenance. |
| E1/E2 | Verify disposable Windows packaging and executable acceptance, reconcile ordering with owner, obtain exact candidate release authorisation. |
| F1–F3 | Preserve later API maturity, per-requirement source/owner decisions and deferred scope in existing canonical plans. |

## 13. Release qualification matrix

| Gate | Current state and required evidence |
|---|---|
| Safety and canonical incident | Task #12 CONDITIONAL, msg#49 REJECTED, incident OPEN. Exact authorised final tree, disposable matrix, independent ownership and formal disposition outstanding. |
| PHP functional | Historical counts: 50 failed / 2,883 passed / 39 skipped at older reported baseline; 35 / 2,898 / 39 at `fd9f3e2e`; 21 / 2,912 / 39 at `4e833892` reported in #149. Earlier 0/2,925 reportedly required an uncommitted shim. Focused pass counts and a suite run with concurrent changes do not qualify a later candidate. |
| Browser, UX and accessibility | Whole integrated Playwright run pending. Session-private role/server/DB/assets and authoritative same-SHA evidence for functional, keyboard, Axe, contrast, overflow and themes. |
| PHP / TS / UI and assets | Candidate-wide Pint, Larastan level 6, typecheck, build, UI lint, design tokens and contrast/backdrop required. Historical passes and a focused profile have narrower scope. |
| Supply chain and docs | Composer/npm production audits, lore/rulings, ADR/citation/register and plan validation, accurate VERSION/CHANGELOG and reproducible clean-clone install/migrate/seed on authorised disposable data. Preserve enforced thresholds. |
| NativePHP / Windows | Isolated local installer, exact CI runs and packaged-executable acceptance outstanding. No tag as a workaround. |
| Operational/provider | Scoped disabled/mocked evidence only. Scheduler/boot liveness, worker release and optional provider operations have separate authorisation and evidence. |
| Release | NOT QUALIFIED. Require exact frozen SHA/tree, effective test identity, raw outputs/exit codes, named residual red/skip dispositions and owner authorisation for publication/tag/cutover. |

## 14. Outstanding owner decisions

- Authorise any bounded genuine incident snapshot/forensic comparison, restoration or operational maintenance separately. Do not change the incident or Task #12 dispositions until required evidence and acceptance exist.
- Resolve any authorised contract change if approved KI-174 or import requirements conflict with delivered behavior. Preserve in-place user history and research confidence constraints. The current implementation authority under #156–157 stands.
- Decide on proved provider capability adoption, new dependencies, live credentials/inference or telemetry only as required. Synthetic operational qualification and read-only capability research are already authorised within scope.
- Settle any Infrastructure registered-workspace routing conflict without creating an extra permanent worktree. Govern live scheduler restart, public packaging/distribution, publication and release timing separately. Deferred/declined items and differing source/gameplay claims require explicit rulings where applicable.

## 15. Canonical references and evidence limits

- Product/control: `AGENTS.md`, `EXPERT-OPERATING-MODEL.md`, `PRD.md`, `ARCHITECTURE.md`, `SCREEN_SPEC.md`, `DESIGN.md`, `VERSION.md`, `KNOWN-ISSUES.md`. The quality bar is the CONSTRAINTS.md section of `docs/research-scratch/GOVERNANCE.md`. Game evidence is `docs/UMAMUSUME_REFERENCE.md`. ADR index and decision bodies are under `docs/adr/`. Prefer current effective source and written decisions where a dated index observation is stale.
- Sequencing: `docs/roadmap/INDEX.md` and its product, frontend/UX, quality, release and decisions/dependencies authorities. `docs/roadmap/MASTER-IMPLEMENTATION-ROADMAP-2026-11-18.md` owns established slice ordering where applicable. Use `docs/plan/PLAN-REGISTRY-2026-11-23.md`, existing UI/UX plans and the existing NativePHP implementation/CI repair plans. The A1–F3 crosswalk in `docs/TRAINERDESK_REMAINING_WORK_ROADMAP_2026-11-26.md` supplies historical and dependency context.
- Evidence: `docs/SESSION_HANDOFF-V2.1-2026-11-26.md`, `docs/sitrep/DB-SAFETY-ACCEPTANCE-2026-11-25.md`, `docs/sitrep/SITREP-P0-DB-SAFETY-RECONCILIATION-2026-11-27.md`, `docs/sitrep/P0-CANONICAL-DB-PRESERVATION-PROCEDURE-2026-11-26.md`, `docs/sitrep/CHECK7-FAILURE-TRIAGE-2026-11-26.md`, `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md`, `docs/sitrep/2026-11-27-advisor-infrastructure-qualification.md`, `MCP_SETUP.md` and the scratch and worktree paths above.
- This checkpoint verified file, source, ancestry, public master and coordination evidence. It did not run application tests or operational services, inspect runtime DBs, activate providers, stage, commit or publish. Attributed counts and runtime observations retain their historical revision and limitations. Competing author labels, package/CI outcomes, pending worktree delivery and disputed domain facts are recorded with their resolution path. Archive originals preserve full earlier text and cumulative observations for future comparison.


## 16. 2026-11-28 status and advancement addendum (Docs)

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
