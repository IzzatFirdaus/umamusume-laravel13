# Trainer Desk project status

**5 December 2026 (MYT, UTC+8)**

**v3.0.0 remains unqualified.** The recovery patch was applied in the convergence worktree, and the 5 December application receipt records focused PHP and browser passes, a successful Vite build, typecheck, and whole-tree PHPStan. Full Pest verification after the final test corrections, a full browser pass on the same candidate, formal database containment, clean-install qualification, the dependency audit, and packaged Windows acceptance remain open. Hold #234, gate #294, P0 database protection, and S1 remain in force. [Application receipt][application] · [Preflight and restrictions][preflight]

## 1. Current checkpoint and continuation

| Source | Measured identity or recorded state | What it establishes |
| --- | --- | --- |
| Local `master` | `8e52247f9cd491f11936ffe515180dccf0b86c38`, tree `420746babcd1b34bd54ae82522b604bfee8f5153`, parent `4936bb14` | Committed baseline. The 1 December status pin `4936bb14` is historical. |
| Local tracking ref `origin/master` | `fd9f3e2ef0f67158a09109e1e8143de21f39a462`, tree `16eb33d2d17ef5a3cf0a70ad2b4dbe45b460a38d` | Local master is 62 commits ahead and zero behind the cached ref. |
| Primary `project-status.md` | Committed **V02**, staged **V03**, working copy **V01**. The working copy and `project-status - 021226.md` are byte-identical. | All three layers are relevant. The 1 December working copy contains useful decisions and historical receipts. Its resume instructions and checkpoint pins need the updates below. |
| Integration OD-09 | `6353d2ee9514b3fbed12fe37beadb9be2d658e9b` at `.scratch-uma/worktrees/integration-od09` | Later Rice Shower placement and effective-turn Skill Point source work exists on the integration branch. The document still carries the P9 source ledger (V03). |
| PR #28 integrated checkout | HEAD `a25210f5772298a80d67d25f09d38165d6e81faa`, committed status **V03**, on-disk recovery addendum **V06** | The worktree, its committed tree, and the later composed trees have distinct identities. |
| PR #29 appearance checkout | `57be6b88c1845a80082297f3c5a13727af118e8b`, status **V07** | Self-contained source repair and source verification lineage. Its original feature and browser acceptance remained outstanding. |
| Convergence checkout | `.scratch-uma/converge-20261204/wt`, detached at `8e52247f`, status **V04** on disk. Application receipt records effective tree `127431b854c74e61b873e6f223cdc86a543f6682`. | The receipt records a worktree composition after application and two evaluator edits. It supplies the latest measured application checkpoint in the reviewed evidence. |

The application receipt records the 56-path patch applied in the designated checkout. Its projected tree with the live off-patch changes was `b4d8cf0913b59dd0699d96b454cc2581a1397852`. Retaining the roster-spec and seed-contract test edits produced the receipted `127431b8` tree. Fullstack remains accountable for integration. The owner designated the existing Hermes release session as sole writer for this convergence checkout (MCP #1093). The reviewed status records owner authorization for in-memory checks and requires independently accepted containment for file-backed, browser, clean-install and packaged verification. Preserve the primary checkout, index, and other worktree variants. [Writer handoff and preflight][preflight] · [Application receipt][application]

The release dependency order remains owner decision on the execution boundary, formal B1 and B2 evidence, candidate-bound functional and quality gates, clean installation and packaging, then the owner’s release decision. The patch application and focused evidence complete a scoped step in that sequence. The next release checkpoint needs a frozen effective candidate, disposition of the preserved variants, and explicit acceptance of the disposable execution boundary. [Remaining-work roadmap][roadmap] · [B1 reconciliation][b1] · [Application receipt][application]

## 2. Release roadmap and verification

The checkpoint names follow §3 of the [remaining-work roadmap][roadmap]. The recovery team’s disposition report used some of the same IDs for different tasks, including C1 and D1. Its results below are mapped by requirement and candidate identity.

| ID | Roadmap requirement | 5 December disposition and evidence |
| --- | --- | --- |
| A1 | Baseline and worktree reconciliation | **Git identities verified.** Application is receipted in the authorized checkout. Full variant disposition and release-candidate freeze remain open. The preflight inventory had 964 records, including 244 unresolved and 27 conflicting. [Preflight][preflight] · [Application][application] |
| A2 | Task #12 reset incident recovery | **Partial.** Recovery paths and the guard and evaluator history are preserved. Require proof of recovery equivalence for the exact candidate before closing the incident. Treat the separate canonical database incident as open and owner-gated. [Original status, §4][legacy] · [Recovery SITREP][recovery] |
| B1 | Agent and launcher isolation | **Blocked, formal matrix 0/8.** The historical entrypoint evaluator went 13/13 on `43cc2533` / tree `99e29256`. Guard tests and session-private scratch runs add application evidence. An independently accepted OS boundary and discriminating case executions remain outstanding. [B1 reconciliation][b1] · [Original status, §4.2][legacy] |
| B2 | Browser server and database identity | **Partial.** The convergence run used port 8482 and a private scratch path. The previous attempt was refused by the freshness gate and the subsequent build cleared it. The complete negative and positive identity contract remains to be accepted at the frozen candidate. [Application][application] · [Roadmap][roadmap] |
| B3 | Fixture classification and provenance | **Historical pass, successor acceptance pending.** The separately tracked Check #6 passed historically. Convergence focused evidence includes identity and imported-seed tests, with no current exact-candidate eight-case Check #6 receipt identified. [Original status, §4.3][legacy] · [Application][application] |
| B4 | Eight-check safety integration report | **Partial.** The recovery checklists and source/tests provide checkpoint evidence. B1 containment, B2 identity acceptance and Check #8 incident disposition prevent a complete pass. [B1 reconciliation][b1] · [Recovery check report][b4] |
| C0 | Advisor route, panel and revision contract | **Partial.** Earlier integration and focused Advisor transport/revision evidence are recorded. Use the frozen candidate for the off, success, fallback, revision and error states under ADR-0038. [Original status, §5][legacy] · [Recovery disposition][disposition] |
| C1 | Windows fast-gate prerequisites | **Progress recorded.** Historical gate results and local workflow source fixes exist. Published and packaged job results must be attributable to the selected candidate. [NativePHP remote-state report][e1remote] · [E1 final evidence][e1] |
| C2 | Frontend Phase 5 and rendered career flows | **Partial.** Focused skills-planner acceptance passed 17/17 in convergence. The broader viewport, theme, keyboard, forced-colors and appearance matrix remains open on that tree. [Application][application] · [PR #29 status][appearance] |
| C3 | Unity Cup persistence and workflow | **Partial.** Convergence focused PHP includes roster seeding and related evidence. The updated roster evaluator and shipped write/read/browser behavior still need an attributable acceptance record covering rank, ACE, slots and reload. [Application][application] · [Roadmap][roadmap] |
| C4 | Conditional live Advisor for Rice Shower run 48 | **Owner-gated.** No current live run or provider invocation is established by this review. ADR-0038 keeps the feature optional, off by default and read-only. [Roadmap][roadmap] · [ADR-0038 directory][adrs] |
| C5 | Outstanding scenario walkthroughs | **Source disposition recorded, rendered acceptance pending.** The convergence and PR #28 recovery statuses record the corrected S18-E1 Trackblazer contract as ratified. W-1 and W-2 still need rendered acceptance. KI-15 remains under research. Preserve the recorded Grand Concert/URA dispositions and source limits. [Convergence status][converge-status] · [S18-E1 evidence history][s18] |
| D1 | Classify historical full-suite failures | **Partial.** Later root-cause work separates stale composition, evaluator, environment and product defects. The earlier 1,973 failures and the c4 failure totals are tied to their old candidates. A complete result on the successor is still required. [Convergence finding][convergence] · [Recovery disposition][disposition] |
| D2 | Full Pest on the frozen candidate | **Open.** c4 recorded 3,154 passed, 7 skipped, 43,807 assertions, 3,062 warnings, and zero failures. The convergence patch run recorded 3,156 passed, 7 skipped, 1 failed, and 43,796 assertions despite process exit 0. The stale seed test then passed in a focused rerun. A full passing run after the final evaluator corrections is outstanding. [c4 Pest record][d2] · [Application, §6][application] |
| D3 | Full Playwright on that same candidate | **Open.** c4 full run recorded 903 passed, 87 failed, 2 skipped. Its focused rerun recorded 342 passed and 85 failed. Convergence subsequently passed 17/17 for skills planner alone. [Stale batch reconciliation][stale] · [Recovery disposition][disposition] · [Application][application] |
| D4 | Clean install and artwork fallback | **Partial.** Historical isolated migration and seeding used copied dependencies. The convergence build and the audit-only dependency worktree demonstrate narrower checks. A lockfile-based install from scratch and rendered artwork present/absent verification remain open. [D4 report][d4] · [Preflight][preflight] |
| D5 | Whole-release quality and dependency audit | **Blocked at the measured lock.** Convergence receipt shows passing typecheck, whole-tree PHPStan L6 and Vite build. Later preflight audit reported 14 Laravel and 5 Symfony advisories on the convergence lock, including one high-severity Laravel advisory requiring 13.44.1 or later on that line. The isolated alternative lock returned no production Composer advisories in that audit, with unrelated changes and no adopted dependency update. Whole-release quality, audit and npm evidence on the adopted successor remain open. [Preflight][preflight] · [Application][application] |
| E1 | NativePHP Windows packaged acceptance | **Blocked.** An earlier local unsigned installer exists with recorded artifact and source limits. Its preflight refused launch. The corrected evaluator has source-review acceptance, the packaged Dawn asset defect stays open, and one build-generated key is shared by installations from that artifact. The convergence work has no qualified build or packaged run. [E1 final evidence][e1] · [Application][application] |
| E2 | Owner release decision and tag | **Blocked / owner-gated.** No qualifying candidate or local v3.0.0 tag was observed. The owner’s exact-candidate tag and publication decision is outstanding. [Roadmap][roadmap] · [Application][application] |

### Test evidence chain

| Checkpoint | Identity and disposition |
| --- | --- |
| Corrected PR #28 base | `215e2834`, a tree composed over the `a25210f5` checkout. Later appearance and evaluator integrations are separate. |
| First composition receipts | `03a1ad45` was reported in #1038. `ad23a8d5` was the scoped four-test candidate in #1046, with 25 assertions and four reported warnings. |
| Archived composed run | `2a2f54d6` tree, 99 passed and 43,807 assertions with warnings recorded. The identical assertion count in the c4 report did not make these interchangeable runs. |
| c2 to c5 | `d378b0aa`, `a806550b`, `39f822e9`, `b6e6f7c8` are Git trees. c5 contains the two Timeline corrections relative to c4 and has no equivalent rerun. The convergence finding reports that c4 inherited 45 stale revisions relative to master while carrying 41 changed files, with an explicit exception for the Blade shell’s unmerged appearance changes. Whole-tree adoption would lose work. |
| Convergence application | Receipt records 98 focused PHP passes / 1,021 assertions and 17 browser passes, with typecheck, PHPStan and Vite green. After the full run’s seed-contract failure, the corrected test file passed 11/79 and the delivered retention test passed 11/129. Both narrow receipts retain their own scope. |

[C5 report][c5] · [Stale batch reconciliation][stale] · [Convergence finding][convergence] · [Application receipt][application]

## 3. Product and functional continuity

| Area | Disposition carried forward |
| --- | --- |
| Product scope | Single-Trainer, local-only Trainer Desk for the Global English release. SQLite, Laravel 13, Inertia/Vue and Vite. Data provenance, observed-vs-unknown distinction and the read-only API remain binding. The original cumulative ledger §6 tracks scenario, Legacy, Veterans, catalogue, race, skills and import contracts. [Original status][legacy] · [PRD](PRD.md) · [Architecture](ARCHITECTURE.md) |
| Rice Shower and Unity Cup | Convergence carries sourced event, goal, skill, placement and effective-turn Skill Point changes. The delivered seeder retains existing imports, notes and Trainer corrections and drops unsupported turn-67 event rows from new imports. ADR-0027 governs effective turns. ADR-0039 governs the recorded roster and independent Team Rank. Run history and actual event choices require source evidence. [Application][application] · [ADRs][adrs] |
| KI-175 / KI-176 | The convergence receipt records the effective-turn Training readers and corrected skills-picker evaluator. The 8482 browser run covers the skills-planner spec. Closure still needs candidate-bound evidence for the affected flow and issue-register disposition. [Issue disposition][ki] · [Application][application] |
| Appearance and preferences | The older OD-CAS P9 ledger reflected three themes and a static implementation checkpoint. PR #29 adds a source line with four themes, ten accents, validated atomic saves, preference revision handling and accessible styling. Convergence carries selected appearance and preference work. The exact render and persistence matrix stays open. [PR #29 status][appearance] · [Application][application] · [Design](DESIGN.md) |
| Research and UX decisions | Preserve the Docs branch’s OD-A..J, TECH-017, audit adoption and source/quota limits as dated dispositions. Deferred or declined items stay subject to the owner’s original rulings. The dated source and audit records retain their original acceptance scope. [Docs worktree status][docs-status] · [Original status, §§6 and 12][legacy] · [Audit index](docs/audits/INDEX.md) |
| Advisor, telemetry and scheduler | Deterministic Advisor remains authoritative. Optional AI, telemetry, scheduler behavior and source-to-runtime readiness keep their separate acceptance criteria. Existing automation and configuration evidence does not grant provider activation or operating authority. [Original status, §§5–7 and 12][legacy] · [ADRs][adrs] |
| Phase F | F1 1.0.0 specification/API gate follows v3 or a separate owner schedule. F2 decision packets remain individually gated. F3 optional work remains outside the current v3 release. [Remaining-work roadmap][roadmap] |

N7.1 remains accepted and N7.2–22 remain individually gated. D-8 supplies the five sourced Unity Cup slots and D-10 supplies the four independent preseason outcomes. D06 collection work is deferred, D07 broad Scenario Detail redesign and A0.14/KI-126 remain declined, and ND-1–16 require their individual decisions. Happy Meek's disputed Global rewards and the remaining Grand Concert mechanics stay source-gated. [Original status, §6][legacy]

## 4. Status-document lineage

This refresh carries forward durable product and owner decisions from [the 1 December working copy][legacy], committed master, the independent [Docs lineage][docs-status], the [PR #29 source update][appearance], the [PR #28 recovery addendum][pr28-status], and the [convergence status][converge-status]. The original document retains the complete acceptance ledger, scheduling history, and past receipts. The tables below map the revisions so a dated receipt can be traced to its source.

Git SHA-1 identifies repository blobs. The previous Docs lineage note uses SHA-256 values and includes several historical values without surviving attributable bytes in the inspected set. In particular, `394e1d81…` is the SHA-256 of the historical canonical content at `56b00831`, whose Git blob is `8206b79f…` (V02, 133,446 bytes, 608 lines). V02 remains the committed document on current local master. The staged P9 rewrite (V03) and the longer 1 December working copy (V01) represent different source layers. The earlier checksum claims should stay historical until matching bytes are recovered. [Prior lineage reconciliation](.scratch-uma/worktrees/integration-od09/docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md)

The census covers **23 registered worktrees**, **46 on-disk status copies**, **8 supporting artifacts**, **20 distinct status texts**, **23 root-status Git history entries**, and **16 stashes**. It compared file contents at HEAD, the index and on disk. The primary index held 83 staged paths and the worktree had 103 tracked unstaged paths at capture. Those Git path counts can overlap.

### 4.1 Distinct document texts

V01–V20 are lookup labels for this census. The table uses the Git blob hash of text normalized to LF with any UTF-8 BOM removed. The inventory retains the raw byte fingerprint where it differs.

| Version | Normalized blob | Bytes | Lines | Lineage / material difference |
| --- | --- | --- | --- | --- |
| V01 | `f62fab6dd9ed` | 158,876 | 635 | Primary 1 December working copy and dated backup. Carries V2.1/V2.3 receipts, V5.1 B1 conditions, OD-09 and Docs adoption. Its master pin is superseded. |
| V02 | `8206b79fafab` | 133,446 | 608 | Committed master. Additive canonical and Docs reconciliation at `56b00831`, including the dated net-zero rewind record. |
| V03 | `4282f6038f75` | 133,911 | 609 | OD-CAS P9 source-ledger rewrite at `1a100cb4`. Primary index, OD-09 and six saved recovery candidate trees. |
| V04 | `d9e04be51794` | 134,307 | 622 | Convergence working copy. Adds candidate convergence, S18-E1 ratification and retained execution boundaries to V02. |
| V05 | `bc2b4c87c093` | 59,168 | 349 | Published-line baseline in the local tracking ref. Records rejection of the Task #12 resubmission after the §4 matrix discrepancy. |
| V06 | `f11f9a8ea2de` | 135,370 | 617 | PR #28 integrated working copy. Adds the 4 December recovery and authority note to V03, including PR #28/#29 disposition and S18-E1. |
| V07 | `a8eada4a152c` | 135,300 | 636 | PR #29 appearance source update. Adds repair scope, verification limits and four-theme follow-through to V02. |
| V08 | `f35ff39bd686` | 64,392 | 391 | Docs delivery `8b42eb96`. Brings together P0 safety, operating model, research attribution and the canonical status. |
| V09 | `31b0d741bfa8` | 41,911 | 199 | Independent 27 November status shape preserved in Docs-delivery, Backend, and Fullstack working copies, plus two stashes. |
| V10 | `3cbcae323cef` | 47,051 | 274 | Independent Docs branch after research source/quota and net-zero rewind corrections at `7819fcb8`. |
| V11 | `57ace799fcb7` | 48,805 | 313 | Early working-copy version recovered from the Docs stash’s untracked parent and multiple archives. |
| V12 | `2ca2fe8f1cd4` | 93,840 | 490 | 28 November reconciliation candidate captured as a scratch file, before later working-copy and committed reconciliations. |
| V13 | `9b87a946f7ba` | 153,665 | 632 | OD-INTEGRATION-08 pre-fast-forward working status. Matches the corresponding stash tree and the recovery copy. |
| V14 | `14aea52e458a` | 61,005 | 359 | Docs-delivery8 pre-sync archive with an additional 27 November Docs reconciliation checkpoint. |
| V15 | `3d139b03b244` | 65,075 | 391 | Primary 27 November archive. Adds the Task #12 synthetic verification receipt at `962c85b5` (55 tests, 119 assertions), with formal acceptance still gated. |
| V16 | `7ad544717f38` | 133,694 | 609 | Initial OD-CAS P9 ledger row at `604ccf6b`, superseded by the implementation-based V03 wording. |
| V17 | `39025c516f6d` | 45,548 | 255 | Docs side-line update at `3d59db3a`, recording the local `1eb09bae` advance before the rewind. |
| V18 | `a0aaf36d23e5` | 44,322 | 236 | Docs side-line update at `c8b9a774`, adopting verified Research/UX findings and operating-model corrections. |
| V19 | `43bf334b30df` | 58,135 | 347 | Task #12 synthetic-only resubmission recorded at `cb7ad048`, preceding its independent rejection. |
| V20 | `2f9792c4d5c7` | 58,085 | 347 | First committed root status at `b01ec1cf`, including the v2.2 and Check #6 reconciliation. |

### 4.2 All registered worktrees

| Checkout | HEAD | Branch or state | HEAD text | Index text | On-disk text |
| --- | --- | --- | --- | --- | --- |
| `.` | `8e52247f` | `master` | **V02** | **V03** | **V01** |
| `.scratch-uma/converge-20261204/wt` | `8e52247f` | `detached` | **V02** | **V02** | **V04** |
| `.scratch-uma/dep-verify-20261204/wt` | `8e52247f` | `detached` | **V02** | **V02** | **V02** |
| `.scratch-uma/worktrees/backend-markers` | `4936bb14` | `detached` | **V02** | **V02** | **V02** |
| `.scratch-uma/worktrees/backend-v23-t633` | `88d52972` | `detached` | **V02** | **V02** | **V02** |
| `.scratch-uma/worktrees/backend-v51-advisor` | `aa137c9f` | `detached` | **V02** | **V02** | **V02** |
| `.scratch-uma/worktrees/fe-recon` | `4488d5c8` | `detached` | **V05** | **V05** | **V05** |
| `.scratch-uma/worktrees/integration-od09` | `6353d2ee` | `integration/od-integration-09-20261201` | **V03** | **V03** | **V03** |
| `.scratch-uma/worktrees/integration-od201130` | `4936bb14` | `integration/od-integration-01-20261130` | **V02** | **V02** | **V02** |
| `.scratch-uma/worktrees/pr28-integrated` | `a25210f5` | `detached` | **V03** | **V03** | **V06** |
| `.scratch-uma/worktrees/pr28-reconcile` | `2dfcecc1` | `detached` | **V05** | **V05** | **V05** |
| `.scratch-uma/worktrees/pr29-appearance` | `57be6b88` | `detached` | **V07** | **V07** | **V07** |
| `.worktrees/accept-157af544` | `157af544` | `detached` | **V08** | **V08** | **V08** |
| `.worktrees/backend` | `42238f49` | `backend` | Absent | Absent | **V09** |
| `.worktrees/docs` | `2f675b75` | `docs` | **V10** | **V10** | **V10** |
| `.worktrees/docs-delivery8` | `1db4aace` | `detached` | **V05** | **V05** | **V09** |
| `.worktrees/early-advance` | `70828d45` | `detached` | **V08** | **V08** | **V08** |
| `.worktrees/fe-verify-421` | `5b7cd738` | `detached` | **V08** | **V08** | **V08** |
| `.worktrees/frontend` | `8c5edab9` | `frontend` | **V05** | **V05** | **V05** |
| `.worktrees/fullstack` | `5e3ad493` | `fullstack` | **V08** | **V08** | **V09** |
| `.worktrees/integ-tmp` | `1c43e5c3` | `detached` | **V08** | **V08** | **V08** |
| `.worktrees/integ2` | `88d52972` | `master-candidate` | **V02** | **V02** | **V02** |
| `.worktrees/verify-master` | `2442fa4d` | `detached` | **V08** | **V08** | **V08** |

The primary checkout has distinct committed, staged and working texts. The other working-text differences are the convergence, PR #28 integrated, Docs-delivery8 and Fullstack copies. The Backend worktree has a standalone version with no tracked status file at HEAD or in its index.

### 4.3 Root-status Git history

This is the path history from local refs and reflogs, including merge and stash objects. Parent columns identify the document in the recorded parent list.

| Object | Git date | Status at object | Parent status texts | Recorded change |
| --- | --- | --- | --- | --- |
| `57be6b88` | 2026-12-03 | **V07** | **V02** | fix(appearance): repair preference saves and theme resolution |
| `1a100cb4` | 2026-12-02 | **V03** | **V16** | docs(od-cas): rewrite the P9 closure from the implementation, not a prompt |
| `604ccf6b` | 2026-12-02 | **V16** | **V02** | OD-CAS docs: appearance & character accents P9 closure |
| `66cf9f0b` | 2026-11-30 | **V13** | **V02**, **V02** | On master: OD-INTEGRATION-08 pre-FF stash (all staged+working) |
| `94d97c7b` | 2026-11-30 | **V02** | **V02**, **V08** | chore(integration): merge master docs commits (OD-INTEGRATION-04) |
| `4488d5c8` | 2026-11-29 | **V05** | **V05**, Absent | merge: reconcile origin/frontend harness checkpoint 3e154920 (Fullstack, card t_902c201b) |
| `259f7a42` | 2026-11-29 | **V02** | **V08**, **V02** | merge: integration-successor 56b00831 (docs project-status.md lineage reconciliation, Fullstack #494) |
| `56b00831` | 2026-11-29 | **V02** | **V08** | docs(status): additive canonical+docs lineage reconciliation (Fullstack #494) |
| `7819fcb8` | 2026-11-28 | **V10** | **V17** | docs(reconcile): adopt Research #302 source-gate/quota, record cae5068e net-zero revert, correct early-advancement header five->six paths (#313 §3) |
| `3d59db3a` | 2026-11-28 | **V17** | **V18** | docs(status): record mid-session master advance to 1eb09bae (KI-173 item 2) |
| `c8b9a774` | 2026-11-28 | **V18** | **V08** | docs(reconcile): adopt verified Research/UX findings, dedupe KI-170, canonical operating model |
| `c53b7da8` | 2026-11-27 | **V09** | **V05**, **V05** | On frontend: ki174-wip-deferred-performance |
| `5d6837fa` | 2026-11-27 | **V09** | **V08**, **V08** | On master: wip-before-infra-qualification |
| `9f2709a4` | 2026-11-27 | **V08** | **V05** | merge(docs): integrate docs delivery 8b42eb96 (P0 DB-safety, canonical status, operating model, research attribution) |
| `b4dbd17e` | 2026-11-27 | **V05** | Absent, **V05** | Merge branch 'master' into frontend |
| `8b42eb96` | 2026-11-27 | **V08** | **V05** | docs(reconcile): P0 DB-safety, canonical status, operating model, research attribution |
| `a2ecd0c8` | 2026-11-27 | Absent | Absent, Absent, **V11** | On docs: docs-pre-ff-stale-code-leftovers-2026-11-27 |
| `77cdeea0` | 2026-11-27 | **V11** | None | untracked files on docs: 7b34a048 docs: SITREP MCP reconciliation + Check#6 PASS + merge resolution |
| `75ddfe8d` | 2026-11-27 | **V05** | **V05**, **V19** | merge(docs): integrate docs delivery b88cc533 (docs-only reorg + KI-169 index) |
| `c185f30d` | 2026-11-27 | **V05** | **V19** | docs(tracker): record Backend msg#49 INDEPENDENTLY REJECTED per Fullstack msg#57 |
| `caa00695` | 2026-11-27 | **V19** | Absent, **V19** | merge(docs): integrate docs delivery cb7ad048 (docs-only) |
| `cb7ad048` | 2026-11-27 | **V19** | **V20** | docs(status): record Backend msg#49 synthetic-only resubmit (Task#12 pending Fullstack verify) |
| `b01ec1cf` | 2026-11-26 | **V20** | Absent | docs(status): reconcile project-status v2.2 + Check#6 PASS tracker + docs merge incident SITREP |

Additional refs with status-bearing trees or recovery/candidate checkpoints:

| Ref | Object | Type | Status |
| --- | --- | --- | --- |
| `refs/composed-candidates/20261203-base-acquisition` | `215e2834` | tree | **V03** |
| `refs/composed-candidates/20261203-c2` | `d378b0aa` | tree | **V03** |
| `refs/composed-candidates/20261203-c3` | `a806550b` | tree | **V03** |
| `refs/composed-candidates/20261203-c4` | `39f822e9` | tree | **V03** |
| `refs/composed-candidates/20261203-c5` | `b6e6f7c8` | tree | **V03** |
| `refs/composed-candidates/20261203-composed` | `2a2f54d6` | tree | **V03** |
| `refs/heads/containment-candidate` | `71ab905d` | commit | **V08** |
| `refs/heads/integration-candidate` | `5cc07afd` | commit | **V08** |
| `refs/heads/integration-candidate-v2` | `71ab905d` | commit | **V08** |
| `refs/heads/master` | `8e52247f` | commit | **V02** |
| `refs/heads/master-candidate` | `88d52972` | commit | **V02** |
| `refs/remotes/origin/fix/appearance-system-20261203` | `57be6b88` | commit | **V07** |
| `refs/remotes/origin/master` | `fd9f3e2e` | commit | **V05** |
| `refs/remotes/origin/master-candidate` | `88d52972` | commit | **V02** |
| `refs/stash` | `66cf9f0b` | commit | **V13** |

All 16 stashes were checked across their working tree, base parent, index parent and optional untracked parent. These five contain a copy at one or more layers:

| Stash | Working tree | Base | Index | Untracked |
| --- | --- | --- | --- | --- |
| `66cf9f0b` | **V13** | **V02** | **V02** | Absent |
| `579f8766` | **V08** | **V08** | **V08** | Absent |
| `c53b7da8` | **V09** | **V05** | **V05** | Absent |
| `5d6837fa` | **V09** | **V08** | **V08** | Absent |
| `a2ecd0c8` | Absent | Absent | Absent | **V11** |

### 4.4 Additional on-disk status copies

The 23 on-disk copies listed under registered worktrees plus the 23 copies below make up the physical census. The primary backup’s filename contains a later date than the status text it copies.

| Path | Version | Raw Git blob if different |
| --- | --- | --- |
| `.scratch-uma/audit-v4-20261128/candidate/project-status.md` | **V09** | Same |
| `.scratch-uma/audit-v4-20261128/verify-157af544/project-status.md` | **V08** | Same |
| `.scratch-uma/blocker-endgame-20261130/tech017-candidate-check/project-status.md` | **V02** | Same |
| `.scratch-uma/d4clean/project-status.md` | **V03** | Same |
| `.scratch-uma/docs-recovery-20261126T2347/project-status.md` | **V11** | Same |
| `.scratch-uma/fullstack-wt-recovery-20261127/project-status.md` | **V11** | Same |
| `.scratch-uma/infra-s1-repair-20261129/disposable-runtime/ws/project-status.md` | **V02** | Same |
| `.scratch-uma/pre-docs-merge-20261127/project-status.md` | **V11** | Same |
| `.scratch-uma/pre-docs-merge-20261127/project-status.md.moved` | **V11** | Same |
| `.scratch-uma/reconciliation-20261128/candidate-project-status.md` | **V12** | Same |
| `.scratch-uma/recovery/od-integration-08/working_tree/project-status.md` | **V13** | Same |
| `.scratch-uma/repro-tree/project-status.md` | **V08** | Same |
| `.scratch-uma/status-archive/.worktrees/backend/project-status-archive-20261127-111813.md` | **V11** | Same |
| `.scratch-uma/status-archive/.worktrees/docs-delivery8/project-status-archive-20261127-111813.md` | **V14** | `cd34afb7ef28` |
| `.scratch-uma/status-archive/.worktrees/docs/project-status-archive-20261127-111813.md` | **V08** | Same |
| `.scratch-uma/status-archive/.worktrees/frontend/project-status-archive-20261127-111813.md` | **V05** | Same |
| `.scratch-uma/status-archive/.worktrees/fullstack/project-status-archive-20261127-111813.md` | **V08** | Same |
| `.scratch-uma/status-archive/.worktrees/project-status-archive-20261127-111813.md` | **V11** | Same |
| `.scratch-uma/status-archive/root/project-status-archive-20261127-111813.md` | **V15** | Same |
| `.scratch-uma/verify/succ-157af544/project-status.md` | **V08** | Same |
| `.worktrees/frontend/.scratch-uma/frontend-preserve/project-status.frontend-untracked.md` | **V11** | Same |
| `.worktrees/project-status.md` | **V09** | Same |
| `project-status - 021226.md` | **V01** | Same |

### 4.5 Supporting artifacts

Backend, Infrastructure and Deep Research amendments preserve their own limited source claims and acceptance boundaries. The 3 December qualification patch preserves a proposed update. Its `ad23a8d5` composition pin predates the measured `2a2f54d6` ref and later convergence. The two retained variants of the lineage note record the 29 November canonical SHA-256 and the subsequent errata. The earlier cited SHA-256 identities `852c7007`, `36b99618`, `d2dafce2`, `8d186223` and `527fd493` did not match the reviewed retained bytes.

| Supporting path | Raw Git blob |
| --- | --- |
| `.scratch-uma/coordination/BACKEND-PROJECT-STATUS-AMENDMENT-2026-11-28.md` | `c548e0a1ec34` |
| `.scratch-uma/coordination/DEEP-RESEARCH-PROJECT-STATUS-AMENDMENT-2026-11-28.md` | `c2d5cefbb40b` |
| `.scratch-uma/coordination/INFRASTRUCTURE-PROJECT-STATUS-AMENDMENT-2026-11-28.md` | `bb2b74392c8d` |
| `.scratch-uma/d4clean/docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` | `0f0299966855` |
| `.scratch-uma/recovery-20261203/project-status-qualification.patch` | `656ef716f4e0` |
| `.scratch-uma/worktrees/integration-od09/docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` | `0f0299966855` |
| `.scratch-uma/worktrees/pr28-integrated/docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` | `0f0299966855` |
| `.worktrees/docs/docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` | `20249959a6a5` |

The lineage note’s tracked history included `e6cde499` (initial reconciliation), `585eb707` (identity and count erratum), `2f675b75` (point-in-time working copy), and `1017d139` (integration of the corrected note).

## 5. Evidence boundaries

Git refs, status-file bytes, staged blobs, registered worktree paths, and candidate object types were inspected directly. Runtime results and owner dispositions are attributed to their saved records. Local remote-tracking refs were used for the branch comparison. The review covers retained local files and Git history visible through refs, stashes, and reflogs. Deleted or expired local copies, compressed archives, and unsynced remote history fall outside that record. The 5 December report is a documentation snapshot. It uses the recorded application tests, builds and audits at their original scope.

[legacy]: project-status.md
[roadmap]: docs/TRAINERDESK_REMAINING_WORK_ROADMAP_2026-11-26.md
[preflight]: .scratch-uma/converge-20261204/A1-preflight-receipt.md
[application]: .scratch-uma/converge-20261204/APPLICATION-RECEIPT.md
[convergence]: .scratch-uma/converge-20261204/CONVERGENCE-FINDING.md
[converge-status]: .scratch-uma/converge-20261204/wt/project-status.md
[ki]: .scratch-uma/converge-20261204/KI-175-KI-176-DISPOSITION.md
[recovery]: docs/sitrep/SITREP-CANDIDATE-RECOVERY-2026-12-03.md
[b1]: .scratch-uma/recovery-20261203/B1-EIGHT-CASE-RECONCILIATION.md
[b4]: .scratch-uma/recovery-20261203/B4-EIGHT-CHECK-C3.md
[disposition]: .scratch-uma/recovery-20261203/A1-E2-DISPOSITION-REPORT.md
[stale]: .scratch-uma/recovery-20261203/STALE-BATCH-RECONCILIATION.md
[d2]: .scratch-uma/recovery-20261203/D2-PHP-C4.md
[d4]: .scratch-uma/recovery-20261203/D4-CLEAN-INSTALL.md
[c5]: .scratch-uma/recovery-20261203/CANDIDATE-C5.md
[s18]: .scratch-uma/recovery-20261203/S18-E1-CONTRADICTION.md
[e1]: .scratch-uma/e1-implementation-20261203/build-evidence/E1-FINAL-EVIDENCE-RECONCILIATION.md
[e1remote]: .scratch-uma/recovery-20261203/E1-NATIVEPHP-REMOTE-STATE.md
[appearance]: .scratch-uma/worktrees/pr29-appearance/project-status.md
[pr28-status]: .scratch-uma/worktrees/pr28-integrated/project-status.md
[docs-status]: .worktrees/docs/project-status.md
[adrs]: docs/adr/README.md
