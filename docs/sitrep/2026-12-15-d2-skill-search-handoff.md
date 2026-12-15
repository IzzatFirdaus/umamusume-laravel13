# SITREP — D-2 normalized skill search (handoff)

**Date:** 2026-12-15
**Workspace:** `D:\Projects\umamusume-laravel13`
**Branch:** `feat/payload-panel-gate-20261212`
**HEAD:** `a247a8da8514d7098f69589ade0f97cf5c9eed9a` (tree `e3feb3848f0828aaa04a40d5bfef72c2905d8557`)
**Local `master`:** tree `da69424ac808123e7bde48135317d8d7d5b92ffb`; `master...HEAD` = 0 behind / 25 ahead
**Index:** nothing staged (`git diff --cached --stat` empty)
**Release state:** v3.0.0 NOT QUALIFIED; no frozen candidate; B1 0/8; Hold #234, gate #294, P0, S1 active

## 1. Active objective and authority

- Programme objective: advance Trainer Desk v3.0.0 to a qualified, reproducible Windows release (roadmap `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md`, plan `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md`).
- Active bounded assignment: **Milestone 1 — resolve D-2 normalized skill search** (PRD `PRD.md:289`: "D-2: Skill search/autocomplete for the run UI, on normalized keys.").
- Authority: this session is an implementation executor in the VS Code Copilot harness. Main remains sole integration writer. No commit, push, tag, staging or integration performed. No new worktree, agent or dependency created.
- Boundaries honoured: no operational database access, no browser/Playwright run, no held-test execution, no destructive Git operations, no secrets read.

## 2. Verified completed work (directly observed)

### D-2 implementation (uncommitted, in primary checkout)

| Path | State | Blob |
|---|---|---|
| `resources/js/lib/skillSearchKey.ts` | new, untracked | `f9ddbe01b2b80c27b4934332ff1b56e3bdb823ac` |
| `tests/Unit/skill-search-key.test.mjs` | new, untracked | `9cba90792db1addfd61bb0c0f28889c936bd46ca` |
| `resources/js/components/Form/SearchableSkillPicker.vue` | modified | `3ebcccac3f82dccbeda36dd7ab220b95f9a27bb5` |
| `resources/js/pages/Career/SkillsPlanner.vue` | modified | `80938e3aa52854a820e454509d9b5f6f6fa0e50a` |

- `skillSearchKey.ts` mirrors `App\Services\DataPipeline\NameNormalizer::normalize()` (NFKD, lowercase, strip `\p{Mn}`, strip `・ ･ - space U+3000`) and exports `skillMatches(query, ...values)` (empty query matches all).
- `SearchableSkillPicker.vue`: `filteredOptions` now `props.options.filter((opt) => skillMatches(search.value, opt.name, opt.type ?? ''))`. Select payload unchanged (`{ id, name }`).
- `SkillsPlanner.vue`: `filteredRows` name filter now `skillMatches(search.value, row.name)`. Type/hint filters, pricing, disclosure, selection untouched.
- `BuildTarget.vue` consumes the same picker with `@select="onSkillPrioritySelect"` reading `payload.name`; payload shape unchanged, so BuildTarget compatibility preserved by construction (not runtime-verified).

### Verification executed

- `node --test tests/Unit/skill-search-key.test.mjs` → **2 pass, 0 fail** (last run 2026-12-15):
  - `the client search key is byte-for-byte equivalent to NameNormalizer on shared fixtures` — spawns `php -r` with `NameNormalizer` and compares 11 fixtures (case, spacing, hyphen, accents, katakana, full-width, `×`, `Stræight`, voiced kana).
  - `the shared picker filters on the normalized key and keeps its select payload` — mounts real `SearchableSkillPicker.vue` via esbuild + `@vue/compiler-sfc` + custom Vue renderer; types `  uMA  sTAN  `, asserts one option `Uma Stan`, asserts select payload `{ id: 1, name: 'Uma Stan' }`.
- Earlier ad-hoc PHP/JS comparison (before test file existed) matched on all fixtures.

### Preimages preserved

- `.scratch-uma/d2-resolution-20261215/SearchableSkillPicker.vue.orig` — SHA-256 `6B0750B0D67AEC942780CD6ADA19F87D35345B0A4E40B08F496C97D63CC0E124`
- `.scratch-uma/d2-resolution-20261215/SkillsPlanner.vue.orig` — SHA-256 `EE5C6A1872089EB09315715DCEED1EB49FB42EC206F8D6204CF81D33261BE32E`
- `.scratch-uma/skill-diff.txt` — captured diff of the two Vue files.
- Existing proposals preserved untouched: `.scratch-uma/backend-dots-20261214-01a2708f/d2-backend.patch` (unapplied), Fullstack worktree `.worktrees/fullstack-td-impl-20261210` (untouched).

## 3. Decisions and deviations

- Chose **Option B/C hybrid**: client-side matching using a single shared TS module that mirrors the server `NameNormalizer`, pinned by a cross-language parity test. Rejected applying `d2-backend.patch` because its `name_match_key` fields are read by no consumer and would duplicate normalization policy.
- Did not modify `SkillsPlannerController.php` or `tests/Feature/CareerSkillsPlannerTest.php` (backend patch remains unapplied).
- Test file was found truncated mid-`baseInputStub` (invalid JS, 0 pass). Completed it; fixed fixture resolver (`onResolve` returns `path: pattern`), stubbed `document`/`HTMLInputElement` for the custom renderer, and made `allText` skip comment nodes (`v-if` leaked into option text).
- `ponytail:` comment in test notes globals are left installed for the process (single test file, own worker).

## 4. Uncommitted work and preservation

- 31 modified tracked files + 15 untracked entries in primary checkout (pre-existing peer work plus this session's 4 D-2 paths). Do not revert, reformat, stage or commit peer paths.
- This session touched only: `resources/js/lib/skillSearchKey.ts`, `tests/Unit/skill-search-key.test.mjs`, `resources/js/components/Form/SearchableSkillPicker.vue`, `resources/js/pages/Career/SkillsPlanner.vue`, `.scratch-uma/d2-resolution-20261215/*`, `.scratch-uma/skill-diff.txt`, and this sitrep + `docs/sitrep/INDEX.md` row.
- 17 stashes exist; none touched.

## 5. Outstanding / not verified

- No `npm run typecheck`, `npm run lint:ui`, `npm run build`, PHPStan, Pint, or Pest run for this change.
- No browser/Playwright verification (held: gate #294 / Hold #234).
- No runtime verification of `SkillsPlanner.vue` table filtering or `BuildTarget.vue` picker (only picker component mounted in unit test).
- D-2 not independently accepted; Main has not integrated.
- Milestones 2–7 of the original goal (A-4, F-4, evaluator decisions, remaining PRD requirements, containment, candidate convergence, release qualification) not started in this session.

## 6. Dependency-ordered next actions

1. Main: review D-2 diff (`git diff -- resources/js/components/Form/SearchableSkillPicker.vue resources/js/pages/Career/SkillsPlanner.vue` plus the two untracked files) and decide integration; preserve preimages.
2. Run `npm run typecheck` and `npm run lint:ui` on the D-2 change (not yet run).
3. Optionally extend `tests/Unit/skill-search-key.test.mjs` with a `SkillsPlanner.vue` table-filter mount test (the file already imports `PLANNER` and `bundleSfc`).
4. Then proceed to Milestone 2 (A-4 provenance, F-4 race-outcome prohibition) per the original goal.

## 7. Compact restart record

```
CURRENT OBJECTIVE   D-2 normalized skill search (Milestone 1), then v3.0.0 qualification programme.
FROZEN CRITERIA     PRD D-2; quality bar C-1..C-9; Hold #234, gate #294, P0, S1; B1 0/8; no frozen candidate.
LAST VERIFIED       HEAD a247a8da (tree e3feb384); node --test tests/Unit/skill-search-key.test.mjs -> 2 pass / 0 fail.
TASK LEDGER         D-2 implemented (4 paths, uncommitted); preimages in .scratch-uma/d2-resolution-20261215/.
OUTSTANDING OWNER   Main: integration of D-2 paths; owner: release gates.
NEXT SAFE ACTION    Main reviews D-2 diff; run npm run typecheck + npm run lint:ui.
BOUNDARIES         No commit/push/stage; no DB/browser/held tests; peer dirty paths read-only.
CHECKPOINT SAVED?   This sitrep written to docs/sitrep/2026-12-15-d2-skill-search-handoff.md and registered in docs/sitrep/INDEX.md.
```
