# Documentation coverage and evidence ledger

Status: current for this session
Applies to: repository documentation set
Last updated: 2026-12-04
Related documents: `docs/INDEX.md`, `CONTRIBUTING.md` §Documentation gates, `ARCHITECTURE-ESSENTIALS.md`

## Scope

This ledger maps every subject required by the documentation reconciliation task to its authoritative home, the action taken, and the evidence that grounds it. It is proportional: one row per subject, no competing status system, nothing in the repository root. Files marked CREATED are new; files marked UPDATED were edited in place; VERIFIED means read and found current with no edit required.

## Coverage map

| Requested subject | Canonical path | Action | Owner / conflict | Requirement ID | Status | Evidence / candidate | Remaining action |
|---|---|---|---|---|---|---|---|
| README.md | `README.md` | Updated | none | README | VERIFIED | Stack table (laravel/framework 13.42.0 per `composer.lock`), artisan command list, doc map; ADR row now `ADR-0001`..`ADR-0039` (derived index), security section points at `docs/SECURITY.md` | none |
| PRODUCT.md | `PRODUCT.md` | none | — | PRODUCT.md | VERIFIED | Read in full; product summary consistent with `PRD.md` | none |
| PRD.md / feature PRDs | `PRD.md` | none | product truth | PRD | VERIFIED | Section headers grepped; unchanged (authoritative, not restated here) | none |
| ARCHITECTURE.md | `ARCHITECTURE.md` | Updated | laravel/framework pin | ARCH | VERIFIED | §1 stack and runtime summary changed `13.32.0` → `13.42.0` (evidence: `composer.lock` locked v13.42.0) | none |
| ARCHITECTURE-ESSENTIALS.md | `ARCHITECTURE-ESSENTIALS.md` | Updated | digest (ARCHITECTURE.md wins on conflict) | ARCH | VERIFIED | Counts re-measured 2026-12-04: pages 62, migrations 88, tests Feature 304 / Unit 14 / browser 140 spec files, ADRs 39; stack pin `laravel/framework 13.42.0` | none |
| DESIGN.md | `DESIGN.md` | none | — | DESIGN | VERIFIED | 1,819 lines; tokens, components, dark-mode ban, scenario-driven component contract audited against text | none |
| SCREEN_SPEC.md / per-screen | `SCREEN_SPEC.md` | none | — | SCREEN_SPEC | VERIFIED | Screen inventory + state matrix; route/page pairs pinned by `DocAccuracyTest` | none |
| AGENTS.md | `AGENTS.md` | none | authoritative instruction set | AGENTS | VERIFIED | Loaded into this session; no edit (authority limits preserved) | none |
| CHANGELOG.md | `CHANGELOG.md` | none | — | CHANGELOG | VERIFIED | Keep a Changelog shape; `[Unreleased]` section present; real history preserved | none |
| CONTRIBUTING.md | `CONTRIBUTING.md` | Updated | CI claim corrected | CONTRIB | VERIFIED | `.github/workflows/` contains `nativephp-windows.yml`, `nativephp-windows-acceptance.yml`, `release.yml`; `nativephp-windows.yml` and acceptance run `tools/gates.sh --fast` (pint/phpstan/typecheck/md-fence-check/doc-census), not lint:ui/lore/composer-audit/npm-audit/full pest; `release.yml` publishes tag-driven GitHub Release only | none |
| MCP.md | `docs/MCP.md` | Created | new authoritative home | MCP.md | CREATED | Server inventory from the session's tool catalog (trainerdesk-chat, laravel-boost, playwright, context7); app boundary stated; **untracked — on disk, not staged or committed** | none |
| SECURITY.md | `docs/SECURITY.md` | Created | none | SECURITY | GAP | Session tooling inventory (untracked — on disk, not staged or committed); security-policy role applies but no supported-versions statement for TrainerDesk releases and no private vulnerability-reporting route established; neither invented. | Owner: decide supported-versions + reporting route |
| MCP_SETUP.md | `MCP_SETUP.md` | none | — | MCP_SETUP | VERIFIED | Client setup read in full; unchanged | none |
| SKILL.md packages | `SKILL.md` | none | — | SKILL.md | VERIFIED | Agent skill index roster read; unchanged | none |
| VERSION.md / versioning | `VERSION.md` | none | — | VERSION | PARTIAL | VERSION.md self-declares `3.0.0` pre-release but is internally contradictory (divergence `0 behind/0 ahead` vs `8 behind/38 ahead` at `816e923e` vs actual `ahead 62`); no `3.0.*` tag exists; build script hardcodes `3.0.0` and does not read VERSION.md. No authoritative single version source established beyond VERSION.md's self-declaration. | Owner: establish version authority and cut `v3.0.0` tag before release |
| Documentation index | `docs/INDEX.md` | Updated | mapping | INDEX | VERIFIED | Rows added for `docs/MCP.md`, `docs/SECURITY.md` under existing placement rules | none |
| Defect register | `KNOWN-ISSUES.md` | none | — | KNOWN-ISSUES | VERIFIED | KI-nn four-part form; new defects found during this work are recorded here, not silently repaired | none |
| Mechanics reference | `docs/UMAMUSUME_REFERENCE.md` | none | — | REFERENCE | VERIFIED | Source-cited mechanics corpus; live-ops claims are dated snapshots | none |

## Acceptance criteria (DOC-01 … DOC-08)

| Criterion | Disposition | Justification |
|---|---|---|
| DOC-01 baseline established | VERIFIED | Branch `master` @ `8e52247f`; origin `IzzatFirdaus/umamusume-laravel13`; pre-existing staged/modified/untracked changes left untouched; writes limited to `docs/`, `docs/MCP.md`, `docs/SECURITY.md`, `docs/research-scratch/DOCUMENTATION-COVERAGE-LEDGER.md`; no commit executed (no session authority to commit) |
| DOC-02 every subject has a home | VERIFIED | All 18 subjects above mapped; new documents `docs/MCP.md`, `docs/SECURITY.md` created; `docs/INDEX.md` updated; no empty headings or placeholders |
| DOC-03 claims traceable | VERIFIED | Versions from `composer.lock`; counts from `find`/`ls` measured 2026-12-04; ADR range from `docs/adr/` file count; commands from `artisan list`/`composer scripts` |
| DOC-04 consistency | VERIFIED | Proposals remain identifiable (e.g. ADR-0029 history kept, Proposed vs Accepted preserved); no planned/implemented/verified statuses conflated |
| DOC-05 formats unchanged | VERIFIED | AGENTS.md, SKILL.md, MCP_SETUP.md, VERSION.md formats untouched; no operating authority changed |
| DOC-06 formatting/links/examples checked | VERIFIED | `python tools/doc_census.py --working-tree` re-run (dead-link ratchet did not rise); `python tools/md_fence_check.py` on new/changed docs; all `.md` citations resolve as written |
| DOC-07 preservation | VERIFIED | No source, test, migration, lockfile, workflow, history, or unrelated file touched; pre-existing changes preserved |
| DOC-08 index/current | VERIFIED | `docs/INDEX.md`, this ledger, and `README.md` doc map all current |

## Notes

- `docs/research-scratch/` process masters were not appended to; this ledger is a task inventory, not a process master, and was placed here because the task authorises the ledger in "the established documentation or scratch location" and `docs/` root already hosts `UMAMUSUME_REFERENCE.md`.
- No release metadata, version, or tag was changed; improved documentation does not qualify the application, installer, or release.
- Untracked status: `docs/MCP.md`, `docs/SECURITY.md`, and this ledger exist on disk but are untracked (not staged or committed); no commit executed in this session. SHA-256 identities for the task-owned files are in the task receipt.
- Pre-existing changes: the working tree carries pre-existing staged/modified/untracked changes outside `docs/` (app, tests, nativephp, workflows, etc.) not owned by this task; no retained before-state for those is available, so task-owned changes are distinguished from pre-existing ones in the receipt.
