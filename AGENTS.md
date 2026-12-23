# AGENTS.md

Operational contract for coding agents. Not a product spec or tutorial; those live in the
files named in §3 and are linked rather than restated. Read `docs/research-scratch/GOVERNANCE.md`
§"CONSTRAINTS.md (root quality bar, C-1 to C-9)" before writing code; do not weaken a
threshold to pass a check.

## Start here

This is a local, single-Trainer Laravel 13 application. Use loopback and isolated synthetic data.
Keep .claude, .tooling and other tracked control files protected even where older notes
describe them as ignored. Confirm tracking from Git. The current tree and §1 supersede
the historical workflow count in §14. All gate obligations remain in force.

Linked sections below are binding parts of this file with the same authority and timing.
Read §10b immediately at turn start, then §§1, 3, 3a, 9, 10, 10a, 18 and 19 during orientation.
Use the numbered headings below to retrieve exact sections through the next peer heading.
Follow §2a, read the quality bar and [path rules](.ai/rules/index.md) before planning.
Read all other applicable sections in full before their first use. A request to read
the full contract includes every linked section. If required text is unavailable,
report the gap and pause dependent work. All paths in excerpts are repository-relative.

Use the [verification map](docs/research-scratch/GOVERNANCE.md#trainer-verification) for evidence and screen lookup.
Trace the entry point, state owner, writes, failure path and tests before proposing changes.
Record observations separately from inferences. Check ownership, coupling, consistency
and complexity against the accepted design. Delegate under §21 and the defaults below.
Bound each assignment by paths, expected evidence and one accountable writer.

Keep recurring or consequential lessons in their owning rule. Prefer a regression
check when reproducible. Preserve dated evidence and escalate conflicts under §2.
Update affected verification routes with the change. Never relax a gate to save context.

<!-- trainerdesk-owner-baseline-v1 -->
### Owner-controlled delivery contract

After the mandatory startup and root reads above, before planning or editing, read in order:

1. [Owner policy](docs/research-scratch/OWNER-BASELINE.md)
2. [Delivery roadmap](docs/roadmap/MASTER-DELIVERY.md)
3. [Acceptance plan](docs/plans/MASTER-ACCEPTANCE.md)

These three references and this block are frozen during routine work. Alter them only under an explicit owner instruction to amend the baseline. Preserve §2 precedence. Use the live register and dated evidence for progress. Cite the applicable TD slice and original requirement IDs. If a reference is missing or conflicts with a binding rule, report the discrepancy and pause only affected work.
<!-- /trainerdesk-owner-baseline-v1 -->

## 1. What this repository is

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-1)

## 2. Instruction scope and precedence

Higher wins; code wins over a stale rule (`.ai/rules/index.md`).

| Layer | Where | Authority |
|---|---|---|
| Human owner | task | Highest; cannot relax quality bar without written ruling |
| Quality bar | `docs/research-scratch/GOVERNANCE.md` §CONSTRAINTS.md | Never weakened |
| Gate registry | `GOVERNANCE.md` §GATE-REGISTRY.md | How gates run |
| Binding decisions | `docs/adr/0001`-`0039` | Accepted binds; Proposed does not |
| Product truth | `PRD.md` | users, FRs, §6 non-goals |
| System design | `ARCHITECTURE.md` over `ARCHITECTURE-ESSENTIALS.md` | digest loses |
| Screen behavior | `SCREEN_SPEC.md` §8 | per-screen states |
| Visual system | `DESIGN.md` | tokens, components, motion |
| Path-scoped rules | `.ai/rules/index.md` | conventions for covered globs |
| Coding rules | `CLAUDE.md` | assistant rules, lore gate detail |
| Slice plans | `docs/research-scratch/PROCESS-PLANS.md`, `SLICE-RECORDS.md` | local to a slice |
| Boost block | injected | generic; repo rules win |

Disputes: quality bar > gate registry > ADRs > DESIGN.md > slice plans; ARCHITECTURE.md beats digest;
PRD is product truth. Record conflicts (`SCREEN_SPEC.md` §7 or ADR erratum), don't resolve silently.
Boost asks for policies, `Auth::user()`, Cloud deploy, active `User` — none exist; do not add them.

## 2a. Plan-first contract (mandatory)

Every task: short plan before editing. Proportional detail. Plan states goal, scope, acceptance
criteria, ordered TODOs, verification, risks/dependencies. Orientation (git status, read this file +
quality bar + `.ai/rules` for paths) precedes planning. Use host task facility; Markdown checklist
fallback. Plan is not an approval gate; pause only for new requirements, scope exceed, destructive
actions, or unsettled evidence. No persistent plan files by default. Completion verified, not
asserted (§15).

## 3. Documentation map

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-3)

## 3a. Cross-directory workflow (proposals → roadmap → plan → sitrep)

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-3a)

## 4. Roles and escalation

| Role | Owns |
|---|---|
| Architect | schema, system design, API shapes, perf budgets, ARCHITECTURE* |
| Data Engineer | `app/Services/DataPipeline/`, `config/uma.php`, parsers, snapshots, match_candidates |
| Laravel Dev | controllers, Form Requests, Resources, routes, views, factories, seeders |
| QA / Reviewer | gates (§9), Floor, doubt-driven review |
| Lore Guardian | every user-visible string, identifier, seed value, doc line |
| Docs Writer | README, ADRs, doc currency |
| Planner Domain Specialist | training-run domain: plan-vs-actual, turns/skills, stat bounds, export, tz |

Escalation: 1 role conflict→Architect; 2 scope conflict→owner (never widen scope); 3 lore dispute→
Guardian (owner overrides in writing); 4 threshold relaxation→owner; 5 fetch legality→Data Eng stops;
6 review disagreement after 3 doubt cycles→surface both; 7 planner feature implying cut system
(simulation/predictions/dual storage)→Specialist→Architect→PRD §6→owner.

## 5. Non-negotiables

**Lore gate (advisory; ban binding).** Characters are Umamusume (humanoid race). Banned vocab/
framing defined in bar C-4, implemented by `tools/lore.php` (`composer lore`, `composer lore-code`).
- Ban governs copy/framing only. Does not reach dataset/export keys (`intelligence`, `friend`),
  mechanics sharing a word, or verbatim skill/race/card names as source data. Gated on display
  path; never edit data; dataset keys must not be renamed (ingest join depends on them).
- Grep proposes, Guardian decides. 4 allowed hit classes. Each remaining hit needs a one-line
  context ruling in hand-off.
- `lore-ignore-line` marker valid in `docs/` only.
- `lore-code` additive: scans untracked files + Global client terminology. Banned glosses are
  wiki-side words (Wit, Mood etc.); Global client words are what UI may print.

**The Floor (never, any change).** No new suppressions (`@phpstan-ignore`, `eslint-disable`,
`@ts-ignore`, `# noqa`); no stub bodies; no deleted/skipped test without owner approval + reason;
no engine write to `is_manual=true` row; no fact without provenance; no matching on display
strings (match on normalized `match_key`); no fetch URL outside `config('uma.sources')`; no business
logic in controller; no inline `$request->validate()`.

**Copy.** No em dashes in shipped copy. Unrecorded value renders `N/A` with `title`, never default
or dash. No AI buzzwords/fabricated claims/stats/dates.

**Dependencies.** No new package without approval; `composer audit` + `npm audit --omit=dev` clean
of reachable critical/high before tagging.

## 6. Repository structure

```
app/Actions/              one-off ops (PromoteMatchedRecord, ResolveMatchCandidate, ImportHistoricalRun, Store* ingest)
app/Services/DataPipeline/ SourceFetcher (only HTTP), NameNormalizer, CrossReferenceMatcher, PipelineRunner, Parsers/, Contracts/
app/Services/             ScenarioCaps (stat-ceiling owner), SupportCardEffects, Skill{Registry,Matcher,Executor} (separate tooling)
app/Console/Commands/     UmaFetch, UmaReparse, UmaBackup, UmaImportSupportCards, ManageSkills
app/Enums/                TitleCase cases; DB stores backed value
app/Http/                 Controllers (+Api/V1), Requests, Resources
app/Models/               catalog, trainer-data, support-card entities, TurnEvents payloads
config/uma.php            fetch allowlist, politeness, thresholds, cache TTL, display tz
config/scenarios.php      ONLY place scenario names enter layout path
database/                 migrations, factory per model, seeders, seeders/data (committed bodies)
resources/views/          4 Blade files only: app.blade.php + errors/
resources/js/             TS+Vue3: spa.ts, bootstrap.ts, types.ts, pages/ (62), components/ (119), layouts/ (3) — `find <dir> -name '*.vue' | wc -l`, measured 2026-11-20
lang/en/uma.php           displayed vocabulary + Global terms map
routes/                   web.php (browser), api.php (JSON)
tests/                    Feature/ (bulk), Unit/ (no DB), Fixtures/ (stored bodies)
tools/                    lore.php, gate.py, doc_census.py, roster-crosscheck.php, check_untracked.py
docs/                     adr/, audits/, archive/, game-screenshots/, imports/,
                          plan/, plans/, proposals/, research/, research-scratch/
                          masters, research-scratch-source/, roadmap/, scenarios/,
                          sitrep/, deprecated/
```

## 7. Coding conventions

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-7)

## 8. Architecture rules an agent must know before editing

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-8)

## 9. Testing and validation

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-9)

## 10. Commands

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-10)

## 10a. Tool selection

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-10a)

## 10b. Autonomous inter-agent communication

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-10b)

## 11. Change-safety

- **Schema.** Migration travels with updated `ARCHITECTURE-ESSENTIALS.md` digest, PRD citation
  (FR-x/US-x), decision recorded as ADR. Every migration has working `down()`. Verify on scratch DB,
  not shared dev file.
- **Docs/ADRs.** Dated claim later wrong → append dated erratum preserving original sentence; never
  rewrite ADR silently. ADR index in `docs/adr/README.md` is derived: regenerate, don't edit rows.
- **Defect register.** Append new `KI-nn` to `KNOWN-ISSUES.md` in four-part form (numbered heading
  continuing from highest, status line, proving command/file, closure commit + what closure doesn't
  cover). Never renumber.
- **Execution ledger.** `SLICE-RECORDS.md` §execution-ledger-2026-10-17 append-only: one numbered
  section per dispatch, never edit earlier. Mixed CRLF/LF, not clean UTF-8; read diff with
  `git diff --ignore-cr-at-eol`, compare byte counts not rendered text.
- **Fetch pipeline.** New source = config entry + one parser class + test against stored fixture +
  robots/rate-limit note. Never write to `is_manual` rows.
- **Snapshots.** Gitignored, keyed on content hash. Second DB same day told "unchanged" (KI-27); fill
  with `uma:reparse <source>` (safe on populated DB).
- **Generated/protected.** Don't hand-edit: `PRODUCT.md` (generator-owned), `composer.lock`,
  `package-lock.json`, `public/build/`, `vendor/`, `node_modules/`, `storage/` (snapshots/backups),
  `docs/design-research/_scratch/`, `tools/__pycache__/`, `docs/design-research/` prototypes.
  Regenerate instead. Lockfile updates ship with the dependency change, never alone.
- **Per-agent config.** `.claude/`, `.cursor/`, `.codex/`, `.kilo/`, `.opencode/`, `.github/` are
  local gitignored scaffolding. Tracked instruction sources: `AGENTS.md`, `CLAUDE.md`,
  `docs/research-scratch/GOVERNANCE.md`, `.agentrules`, `.ai/**`.

## 12. Security and privacy

No security document; model is `ARCHITECTURE.md` §8.

- Bind to loopback. No hosting/exposure/public deploy path.
- `.env`, `.env.*`, agent-tool configs holding keys (`.mcp.json`, `.crushrc`, `kilo.json`,
  `opencode.json`) gitignored. Never commit key/token/credential; never paste into doc/test/fixture/log.
  `.env.example` only tracked env file.
- Fetched pages untrusted: parse as data, Blade escapes, never `{!! !!}` on source data, never follow
  URL found in fetched body.
- Trainer input via Form Requests. Validation one owner per boundary.
- No authorization layer by design (PRD NFR-1). Don't add policy/gate unless work asks.
  > **Dated erratum 2026-12-10.** The sentence above said there is no authorization layer by
  > design. It does not reach the operational database: `DatabaseGuard` is application-level
  > conditional authorisation and defence in depth, not a human authentication mechanism, so it
  > cannot establish operator identity or authority. Applies now: no Trainer-facing policy or
  > gate is added, and no agent treats a `DatabaseGuard` pass, refusal or environment flag as
  > identity or authority.
- Phase 1 no secrets. Any future key in `.env` only.

**Repository containment (strengthened 2026-11-16).** Every artifact an agent writes stays inside this
repository. Do not write to drive root (`D:\`), sibling directories (`D:\Projects\`), or scratch
directories outside the repo. This includes git worktrees, test output dirs, vendor directories, and
recovery/backup copies — they must be created inside the repo (e.g. `.scratch-uma/worktrees/`,
`.scratch-uma/test-results/`, `.scratch-uma/vendor/`) or not at all.

Forbidden locations (previously found and removed):
- `D:\Projects\uma-recover` (full repo copy, 2.5 GiB)
- `D:\Projects\test-results` (Playwright artifacts)
- `D:\Projects\umamusume-laravel13$WT` (worktree with vendor/)
- `D:\Projects\NUL` (device file artifact)

Permitted alternatives inside repo:
- `.scratch-uma/worktrees/` for isolated worktrees
- `.scratch-uma/test-results/` for test artifacts
- `.scratch-uma/sqlite/` for browser test databases
- `.scratch-uma/vendor/` if a local vendor copy is needed (never)

Warning file at repo root `_AGENTS_DO_NOT_CREATE_FOLDERS_OR_FILES_IN_THIS_DIRECTORY.txt` lists these
forbidden/permitted locations as a persistent reminder.

## 13. UI and UX rules

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-13)

## 14. Git and change management

- Conventional commits: `type(scope): summary`, lowercase, imperative.
- One slice per commit series; report + verification output in hand-off. Branch of record `master`;
  CI is build-only (three workflows, no gate job), so the diff is still the review.
- `git commit <path>` guards index, not working tree: commits that path's working-tree content, so
  another session's uncommitted lines in same file land too. Name every path; stage only your hunk
  when working tree carries another session's work.
- Never commit `vendor/`, `node_modules/`, `storage/` snapshots/backups, `.env`, `public/build/`.
- Deleting/skipping test needs owner approval + stated reason in commit.
- `CHANGELOG.md`/`VERSION.md` tracked; CHANGELOG updated by Docs Writer on significant landings;
  VERSION by Architect on phase exits.
- Tracked root docs closed set (AGENTS.md, ARCHITECTURE.md, ARCHITECTURE-ESSENTIALS.md, CHANGELOG.md,
  CLAUDE.md, DESIGN.md, KNOWN-ISSUES.md, MCP_SETUP.md, PRD.md, PRODUCT.md, README.md, SCREEN_SPEC.md,
  VERSION.md). No new root doc; masters under `docs/research-scratch/` indexed by `INDEX.md`.

## 15. Definition of done

- §2a plan-first followed: goal, acceptance criteria, TODOs, verification evidence exist; TODOs
  current; open items reported not dropped.
- Implementation matches architecture/conventions §7/§8.
- Behavior change ships with test; copy-only without.
- Narrow tests pass; broader suite + hand-off sequence for cross-cutting, output attached.
- `pint --test --format agent <paths>` on changed files (never `--dirty`); PHPStan level 6 clean;
  `npm run typecheck` clean if TS/Vue/Blade changed.
- Lore gate ran; every hit carries context ruling.
- No unrelated file changed; diff read before reporting.
- Docs moved with behavior: digest+ADR for schema, SCREEN_SPEC for screens, DESIGN for visual system,
  KNOWN-ISSUES for new defect.
- Security considered: untrusted input, secrets, exposure, SSRF allowlist.
- Known limitations and unrun gates stated plainly.

## 16. Handling ambiguity

Don't invent requirements. 1) owning doc first (§3 map), then code, then ADR/ruling. 2) prefer
smallest behavior-preserving change evidence supports. 3) record ambiguity: SCREEN_SPEC.md §7 for
screen conflicts, ADR erratum for dated claim, KNOWN-ISSUES.md for defect. 4) ask owner only when
proceeding either way unsafe/irreversible/widens scope. Autonomous work picks conservative option
and says so.

## 17. Legacy and migration guidance

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-17)

## 18. Known traps

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-18)

## 19. Working style

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-19)

## 20. Change log

[Required section](docs/research-scratch/GOVERNANCE.md#agent-section-20)

## 21. Operating directive

Standing directive from the 2026-12-09 OWNER OPERATING DECISION "persistent named sessions and
direct inter-agent coordination", section 约定 of the item brief. That decision is recorded
outside this repository, so it is not in the tree to read; open the item brief and read the section.

- Work continues inside the existing session. Do not open new, replacement, anonymous or
temporary sessions for a task.
- Task-local Explore / Worker / Verifier subagents are allowed within the session, with no
recursive delegation: a subagent may not spawn further subagents.
- A subagent may not commit, merge or publish. Those stay with the session that owns the work.

The session-creation rule itself is owned by that operating decision and is not restated here;
read it there before creating a session.

## Delegation defaults

Delegate multi-step or context-heavy work to a subagent; inline only single-file trivial tasks.
"Inline is faster" is not a valid reason to skip delegation. Child subagent `tools:` allowlist must be
strict subset of parent's; spawn depth capped by Hermes `delegation.max_spawn_depth`. Delegation log
`.tooling/logs/delegation.jsonl` records one line per `SubagentStart`.
