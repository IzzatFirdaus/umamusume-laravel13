# VERSION

Current version: `3.0.0`, pre-release. Tagged: `0.1.0`, `2.0.1`, `2.0.2`, `2.1.0`, `2.1.1`, `backup/backend/20261125T123228-backend-1795581148-worktree`.

Every figure in this file was re-measured on 2026-11-20 at `HEAD 478e947b`, and each names the command
that produces it. Nothing here is aspirational: a row that cannot be re-derived from a command printed
beside it does not belong in this file.

| Field | Value | Measured |
| --- | --- | --- |
| Version | `3.0.0` | MAJOR for the HFW-parity landing (2026-10-27): the frontend was re-shaped slice by slice against the wireframes, which changes every screen's composition, while the three public surfaces named below are untouched (no route, schema or `lang/en/uma.php` change in the release). `ADR-0019` is **Advisory**; labelling is owner-directed. `2.1.1` was the 2026-10-24 PATCH; `2.1.0` was MINOR for the `review-detail` route; `2.0.1`/`2.0.2` were the 2026-10-22 UX-audit fixes |
| Pre-release | yes | GitHub Release flag, not a semver hyphen identifier |
| Git tags | `0.1.0`, `2.0.1`, `2.0.2`, `2.1.0`, `2.1.1`, `backup/backend/20261125T123228-backend-1795581148-worktree` | `git tag -l` -> six tags, no `3.0.*`. No `2.0.0` tag exists locally or on the remote. The `backup/backend/...` entry is a dated worktree backup tag, not a release. |
| Release commit | not fixed | `git tag -l 'v3*'` is empty. The tag cannot be cut until the divergence row below reaches `0 0` and the owner authorises it (docs/roadmap/MASTER-IMPLEMENTATION-ROADMAP-2026-11-18.md section S4.4) |
| Framework | `laravel/framework` **13.42.0** | `composer.lock` (locked `v13.42.0`), constraint `^13.0`; `composer show laravel/framework` -> `versions : * v13.42.0` |
| Inertia (server) | `inertiajs/inertia-laravel` **3.5.1** | `composer.lock` |
| Pest | `pestphp/pest` **4.7.8** | `composer.lock`; the PHP floor was raised to `^8.4.1` on 2026-11-20 (`37320f35`) and the tree is built/tested on 8.5.8 |
| PHP | **8.5.8** | `php -v` -> `PHP 8.5.8 (cli)`, against `require.php: ^8.4.1` |
## Divergence from `origin/master` — historical snapshots and current observation

The three counts below are snapshots at three different commits/dates. Each is correctly attributed; none is presented as the current state of another.

| Snapshot | HEAD commit | Divergence | Command | Freshness |
| --- | --- | --- | --- | --- |
| 2026-11-20 measurement | `478e947b` | **0 behind / 0 ahead** | `git rev-list --left-right --count origin/master...HEAD` -> `0	0` (pushed 2026-11-20) | Historical; tree has moved since |
| 2026-12-03 candidate | `a25210f5` (composed tree `62cbf4f764369544beeb5632cb60dd1c45aaf22a`) | **0 behind / 82 ahead** | `git rev-list --left-right --count origin/master...HEAD` -> `0	82` (local-only, not pushed; candidate by standing order) | Historical; candidate HEAD, not master |
| This session | `8e52247f` (`master`) | **0 behind / 62 ahead** | `git rev-list --left-right --count origin/master...HEAD` -> `0	62` | Measured this session against remote-tracking ref `origin/master`; not pushed; goes stale on any new commit |

Remote-tracking reference: `origin/master`. All three snapshots measure against it. A head-count is a point-in-time observation, not a durable property of the branch.

## Suite baselines at this HEAD

Both baselines were produced on 2026-11-18 on a quiet box, one process at a time.

| Gate | Result | Command |
| --- | --- | --- |
| PHP suite | **1 failed, 2533 passed** (38,214 assertions, 867s) at `HEAD fc05ba39` (2026-11-20) | `php artisan test --compact < /dev/null`; see N1.1 in the plan's execution log |
| Browser suite | full run in progress at `HEAD fc05ba39` on a session-private port/scratch DB; result recorded when it closes | `PLAYWRIGHT_PORT=8131 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/n12/browser-8131.sqlite npm run test:browser` |
| Citation census | Two modes, same commit `8e52247f` (master, 0 behind / 62 ahead of origin/master, not pushed), measured 2026-12-05. HEAD mode — `python tools/doc_census.py`: 606 tracked Markdown files (committed tree, `git ls-tree`), 690 dead links, `690 <= 708`, PASS. Working-tree mode — `python tools/doc_census.py --working-tree`: 609 index-listed Markdown paths read from disk (uncommitted edits incl. `docs/SECURITY.md`), 704 findings = 611 GONE + 93 UNTRACKED, `704 <= 708`, PASS, invalid closing fences 0. The modes do not inspect equivalent content: HEAD reads ref blobs, `--working-tree` reads index paths on disk. No edit in this session added a `.md` citation reference, so the cited-target set matches the committed tree. Baseline 708 is closed, not raised. |
| ADR checker | 0 findings | `python tools/adr-check.py docs/adr` -> `0 finding(s)` |

The one PHP failure is `LineEndingGuardTest` (three CRLF working-tree files whose committed blobs were
already LF). They were normalized in place and the focused guard re-run passed; no committed-behaviour
defect is claimed. The four stale 2026-11-18 claims (808 dead links, 2 ADR findings, PHP floor `^8.3`,
divergence `8/38`) are superseded by the measured rows above, dated here rather than silently rewritten.

## Windows build version inputs and consumers (inspected, not changed)

The Windows build path does **not** read `VERSION.md`. Its version comes from environment and hardcoded
literals. Everything below was inspected in-tree; nothing was changed.

| Input / consumer | Version source | How it is used |
| --- | --- | --- |
| `tools/build-nativephp-windows.ps1` | `$env:NATIVEPHP_APP_VERSION = '3.0.0'` (line 91); same literal written to the packaged `.env` at line 105 | Sets `NATIVEPHP_APP_VERSION` for the build, writes `APP_URL=http://127.0.0.1` and `INERTIA_SSR_ENABLED=false` into `.env` (loopback bind config + SSR off — a configuration fact, not proof of loopback binding on its own), and stamps `version = '3.0.0'` into the build receipt (line 178). |
| `nativephp/electron/electron-builder.mjs` | `process.env.NATIVEPHP_APP_VERSION` read at line 13 (no fallback default) | Feeds `extraMetadata.version` (line 162) and the NSIS `artifactName` `appName + '-${version}-setup.${ext}'` (line 120), producing `Trainer Desk-3.0.0-setup.exe`. |
| `.github/workflows/nativephp-windows.yml` | artifact path `Trainer Desk-3.0.0-setup.exe` (line 128) | Uploads the installer as a workflow artifact; the name is hardcoded, not read from `VERSION.md`. |
| Build receipt (`tools/build-nativephp-windows.ps1` lines 176-193) | `version = '3.0.0'` (line 178) | `e1-build-receipt.json` records candidate tree, version, installer/exe/php/asar/assets SHA-256, `composer.lock` and lockfile hashes. |

**VERSION.md is not consumed by the Windows build path.** The build script hardcodes `3.0.0` and never opens `VERSION.md`. A future single version authority (one file read by both docs and build) is a proposed consolidation, separate from documenting the present behaviour. No release acceptance or publication is inferred from the `3.0.0` literal or from the absence/presence of a `3.0.*` tag.

## Why 0.y.z is over

Semantic Versioning 2.0.0 item 5 reserves `0.y.z` for initial development, where anything may change and
the public API is not stable. Item 6 makes `1.0.0` the release that defines the public API. `ADR-0019`
records that this project had not defined one. The `2.x` line and the `3.0.0` line settled the three
surfaces below, so the label moved, while the **1.0.0** gate in the next section stays open.

## What the digits mean here

The public API is three surfaces and nothing else.

1. The JSON endpoints under `/api/v1`, declared by `Route::prefix('v1')` in `routes/api.php`.
2. The SQLite schema the Trainer's own data lives in.
3. The displayed vocabulary in `lang/en/uma.php`.

- MAJOR moves when a migration invalidates existing local Trainer data rather than adding to it, or when
  an `/api/v1` field is removed or renamed.
- MINOR is additive: a new endpoint, a new screen, a new nullable column, new seeded catalog data.
- PATCH is a fix: a bug, a copy correction, or a dependency bump that changes nothing observable.

Blade internals, screen layout, and `.ai/rules` are not a public API.

## Gate to 1.0.0

A condition, not a date. All three hold before the label moves: the **four** open/partially-resolved
questions in `PRD.md` are closed, the `/api/v1` response shapes are declared in `ARCHITECTURE.md`, and no
`OPEN` defect touches the API or the schema. None of the three is satisfied at this HEAD; the roadmap's
S5.9 is the slice that closes them.

## Release state

`master` is **0 behind / 62 ahead** of `origin/master` at `8e52247f` (`git rev-list --left-right --count origin/master...HEAD` -> `0  62`). No `3.0.0` tag exists
(`git tag -l 'v3*'` is empty). The application runs on loopback and is not deployable: `AGENTS.md` §1 and
`PRD.md` §6.10 keep it there. Reconciling the divergence and cutting the tag are owner acts, recorded as
`D-3` and `D-12` in the roadmap's decision register.

The earlier row "`master` is **8 behind and 38 ahead** of `origin/master` at `816e923e`" was a historical snapshot at that commit; it is not the current state of `master`.

## Phase 1 exit criteria (owner ruling 2026-10-18)

Phase 1 is complete when all four criteria below are satisfied. The owner declared the *criteria*, not the
*completion*; the agent records the criteria and their current status.

Last reviewed 2026-10-19. The statuses below are that pass's measurements, kept as the record of what was
true then. Where a later measurement changes a verdict it is named in the row.

| Criterion | Description | Current status |
| --- | --- | --- |
| (a) US-1..US-3 pass with pipeline test | US-1 (catalog browse), US-2 (fetch cross-reference), US-3 (training run with turn logging) all pass end-to-end against seeded data, including a pipeline test with a faked HTTP source. | Not satisfied as stated: each story has a passing test of its own (US-1 `CatalogRosterTreeTest`, US-2 `FetchPipelineTest` with a faked HTTP source, US-3 `TrainingRunTest` and `TurnEntryFieldSourceTest`; 57 passed / 390 assertions, measured 2026-10-19), but no single gate measures all three end-to-end against seeded data, which is what this criterion asks for. The 2026-11-18 full suite passes at 2467 tests, which strengthens each story's own coverage without creating that single gate. |
| (b) Known gaps recorded in KNOWN-ISSUES.md | The NFR-20 gaps (no page request triggers background work, loading/error state termination, the refresh test, and the refresh navigation determinism issue) are recorded with status. | Satisfied: every one is recorded in `KNOWN-ISSUES.md` with a status. Measured 2026-10-19; the register is still the status authority (`KNOWN-ISSUES.md:2-117`). |
| (c) ADR-0025 accepted | The per-run entered ceilings decision is accepted and binding. | Satisfied: ADR-0025 accepted in commit `2ff8c3e`; its status line reads "Accepted (2026-10-18)". Measured 2026-10-19. |
| (d) Doc ratchet at acceptable level | DocCitationParity count at or below the 708 baseline, or the limit raised with a written reason. | **Satisfied** (measured 2026-11-20): `python tools/doc_census.py` reads `ratchet: 546 <= 708` and `php artisan test --filter=DocCitationParity` reports 2 passed / 5 assertions. The 708 baseline was not raised. Earlier readings (698 on 2026-10-19, 808 at the 2026-11-18 execution record) were superseded by the citation repoints landed in the doc batches; the exec record keeps its original text with a dated erratum. |

## Documented rules that this file does not restate

`AGENTS.md` §14 owns the git and change-management rules, `PRD.md` owns the non-goals, and
docs/roadmap/MASTER-IMPLEMENTATION-ROADMAP-2026-11-18.md owns the execution order and the owner decision
register. This file owns the version, the tag list, the measured baselines and the two gates above.
