# VERSION

Current version: `3.0.0`, pre-release. Tagged: `0.1.0`, `2.0.1`, `2.0.2`, `2.1.0`, `2.1.1`.

Every figure in this file was re-measured on 2026-12-03 at candidate HEAD `a25210f5`, and each names the
command that produces it. Nothing here is aspirational: a row that cannot be re-derived from a command
printed beside it does not belong in this file.

The composed candidate this file describes is published as `refs/composed-candidates/20261203-c4`. A tree
cannot contain a hash of itself, so the identity lives in that ref and in the candidate dossier under
`.scratch-uma/recovery-20261203/`, never in this row: the c4 tree is the c3 tree
`a806550bfd7e4d9af919d61b0b0d0ae1f4eb6f31` plus a docs-only delta to `CHANGELOG.md`, `KNOWN-ISSUES.md`
and this file.

| Field | Value | Measured |
| --- | --- | --- |
| Version | `3.0.0` | MAJOR for the HFW-parity landing (2026-10-27): the frontend was re-shaped slice by slice against the wireframes, which changes every screen's composition, while the three public surfaces named below are untouched (no route, schema or `lang/en/uma.php` change in the release). `ADR-0019` is **Advisory**; labelling is owner-directed. `2.1.1` was the 2026-10-24 PATCH; `2.1.0` was MINOR for the `review-detail` route; `2.0.1`/`2.0.2` were the 2026-10-22 UX-audit fixes |
| Pre-release | yes | GitHub Release flag, not a semver hyphen identifier |
| Git tags | `0.1.0`, `2.0.1`, `2.0.2`, `2.1.0`, `2.1.1` | `git tag -l` -> those five, and no `3.0.*`. No `2.0.0` tag exists locally or on the remote |
| Release commit | not fixed | `git tag -l 'v3*'` is empty. The tag cannot be cut until the divergence row below reaches `0 0` and the owner authorises it (docs/roadmap/MASTER-IMPLEMENTATION-ROADMAP-2026-11-18.md section S4.4) |
| Framework | `laravel/framework` **13.42.0** | `composer.lock` (locked `v13.42.0`), constraint `^13.0`; `composer show laravel/framework` -> `versions : * v13.42.0` |
| Inertia (server) | `inertiajs/inertia-laravel` **3.5.1** | `composer.lock` |
| Pest | `pestphp/pest` **4.7.8** | `composer.lock`; the PHP floor was raised to `^8.4.1` on 2026-11-20 (`37320f35`) and the tree is built/tested on 8.5.8 |
| PHP | **8.5.8** | `php -v` -> `PHP 8.5.8 (cli)`, against `require.php: ^8.4.1` |
| Divergence from `origin/master` | **0 behind / 82 ahead** | `git rev-list --left-right --count origin/master...HEAD` -> `0	82` at `a25210f5` (2026-12-03). Not pushed; the candidate is local-only by standing order |

## Suite baselines

The PHP and browser baselines below are the 2026-11-18/20 measurements at `HEAD fc05ba39` and are kept as
that pass's record. The two tool rows were re-measured at the 2026-12-03 candidate and are the current
values. A baseline that has not been re-run at the candidate is labelled with the HEAD it belongs to
rather than presented as current.

| Gate | Result | Command |
| --- | --- | --- |
| PHP suite | **1 failed, 2533 passed** (38,214 assertions, 867s) at `HEAD fc05ba39` (2026-11-20) | `php artisan test --compact < /dev/null`; see N1.1 in the plan's execution log |
| Browser suite | full run in progress at `HEAD fc05ba39` on a session-private port/scratch DB; result recorded when it closes | `PLAYWRIGHT_PORT=8131 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/n12/browser-8131.sqlite npm run test:browser` |
| Citation census | **690 dead links against a 708 baseline** (the ratchet is closed, not raised) | `python tools/doc_census.py` -> `ratchet: 690 <= 708`, re-measured at the 2026-12-03 candidate |
| ADR checker | 0 findings | `python tools/adr-check.py docs/adr` -> `0 finding(s)` |

The one PHP failure is `LineEndingGuardTest` (three CRLF working-tree files whose committed blobs were
already LF). They were normalized in place and the focused guard re-run passed; no committed-behaviour
defect is claimed. The four stale 2026-11-18 claims (808 dead links, 2 ADR findings, PHP floor `^8.3`,
divergence `8/38`) are superseded by the measured rows above, dated here rather than silently rewritten.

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

**Published refs checked 2026-12-06.** GitHub `master` was
`ec477eb8d48bdcb1a31176deae4522701bf405c3`. The published tag query returned `0.1.0` and `2.1.0`.
There was no published `3.0.0` or `v3.0.0` tag. The local tag and divergence figures below describe
the earlier Windows candidate.

`master` is **0 behind and 82 ahead** of `origin/master` at `a25210f5`
(`git rev-list --left-right --count origin/master...HEAD` -> `0  82`). No `3.0.0` tag exists
(`git tag -l 'v3*'` is empty). The application runs on loopback and is not deployable: `AGENTS.md` §1 and
`PRD.md` §6.10 keep it there. Reconciling the divergence and cutting the tag are owner acts, recorded as
`D-3` and `D-12` in the roadmap's decision register.

## Dependency advisory assessment (2026-12-03)

`composer audit` was run against this candidate (`php "$HOME/AppData/Local/ComposerSetup/bin/composer.phar"
audit`, Composer 2.10.2 / PHP 8.5.8; on this host the `composer` shim resolves to that phar) and reports
**1 advisory, 0 critical, 0 high**:
`laravel/framework 13.42.0`, `PKSA-nbbk-znnv-3y2b` / `CVE-2026-142611` ("Empty array key validation
bypass"), severity medium, affected `<12.73.0|>=13.0.0,<13.43.0`, fixed in `13.43.0`. That result was
independently reproduced by reading the Packagist security-advisory endpoint `composer audit` queries and
range-evaluating every locked package; both methods agree on exactly one medium finding.

`symfony/http-foundation 8.2.0`, `symfony/http-kernel 8.1.13`, `symfony/routing 8.1.12`,
`symfony/yaml 8.1.13`, `symfony/mime 8.1.10` and `symfony/mailer 8.1.12` sit above every published fix
range affecting them; their older advisories are not reachable at these versions. The bar in `AGENTS.md`
§5 gates on reachable critical/high, which this candidate clears. The medium is recorded here rather than
silently ignored, and upgrading past `13.43.0` is a dependency change that needs owner approval, not an
autonomous act.

**Interim Cloud audit (2026-12-06).** The interim lock selected Laravel Framework 13.42.0.
Composer 2.11.3 `audit --locked --no-dev` exited 1 against that lock with 19 advisory matches,
including high-severity CVE-2026-142610. Its published Laravel 13 range ends before 13.44.1.
The exact approved lock containing 13.44.1 remains a required transfer input. Re-audit all
locked production dependencies after recovering it. The earlier zero-high finding above is
historical.

**Cloud dependency correction (2026-12-06).** The Cloud candidate uses Laravel Framework
13.44.1 and Symfony HTTP Foundation, HTTP Kernel, Mailer and Routing 8.1.12. The owner
authorised this exact replacement when the original approved lock proved unavailable.
The Composer lock is blob `ed3d8cbbfdaefc9614642b252e567637d9913013`, SHA-256
`ccaaeddfb3aa6f9d551b70f5bfccaa51f1b3721a152b7082e56b29ae736f6377`. Fresh isolated
production and development installs matched their locked packages. Composer and npm
production audits both returned zero findings. The separate audit including development
dependencies reported one unrated Symfony YAML advisory (CVE-2026-123792).

**Review remediation (2026-12-06).** The successor adopts the reviewed one-package update
to Symfony YAML 8.1.11 in the development dependency set. The production package set
retains Laravel 13.44.1 and the other previously approved versions. The successor lock
has SHA-256 `a8c83f2acc9a4f52655d5f9968c647fd91f6abef2c79fdd7d50e099749085915`.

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
