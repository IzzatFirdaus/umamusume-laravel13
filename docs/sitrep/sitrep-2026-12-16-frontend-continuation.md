# Trainer Desk v3.0.0 · frontend continuation · 16 December 2026

**PARTIAL — HOLD — DO NOT INTEGRATE — NOT RELEASE QUALIFIED**

## Reconciled checkpoint

Cloud remains sole writer per owner and [mcode handoff](sitrep-2026-12-16-mcode-to-cloud-handoff.md). One clean checkout advanced from d08487a7b4812e37aad712c1d723aa3bc3ff6b83 to GitHub 90fc8900e3c071b83318efda0b2360a1b6cb868a, tree 4a3216e37a40006c75448eab4c64345b13d0d2f7. Last application change 8d5806c625657660a2950f50d87d4185abc21272, tree 64f4136fda6a0b68985305c88098e606cf10f479. The next commit only normalized the inventory verifier. [Eight commit and tree pairs](../audits/2026-12-16-continuation/identities.txt).

The transcript's 183 mounts, 19 targets and 99 scans have no recovered aggregate in the available checkout or scratch lab. Retain as unverified. The separate [fresh ledger](../audits/2026-12-16-continuation/baseline/coverage.tsv) counts primary mounts only. Do not add prior sweeps, reviewer reproductions or linked destinations.

### Build and replay for Main and mcode

- [Regression output](../audits/2026-12-16-continuation/regression.txt). Standalone 20/20 in isolated archive with matching Composer lock, registered MJS 5/5, framework 9/9, IME and strict Vue/TS passed. UI lint 448. Node 24.22.3, Linux Chromium 156.0.8078.79. No kernel or server.
- In an isolated checkout with matching installed npm dependencies and vendor Laravel pagination views, run `npm run build`, then `node tools/check-frontend-build.mjs ../new-disposable-directory`. All 129 outputs matched a fresh export and a generated-view/docs perturbation. Four app-source controls changed CSS. Never ship the checker's final mutated output. The workspace manifest is 9160e48a21a2f2efc82469cab9fc8959a97ed2cfbe44863c492e6095dd0fb20c. The [inventory](../audits/2026-12-16-continuation/baseline/inventory.json) records every hash.
- Run `CHROMIUM=/usr/bin/chromium node tools/frontend-lab.mjs` with each [command](../audits/2026-12-16-continuation/baseline/commands.txt) after stripping its first word, the case key. Each case gets an exclusive directory. Match inputs.json, manifest and actual response hashes in runs.jsonl. Filenames bind case and frame to viewport, layout, theme, rail and action. Full-resolution images are selected samples. Run `sha256sum -c SHA256SUMS` in the [evidence directory](../audits/2026-12-16-continuation/).
- Windows separator normalization does not demonstrate Windows execution. mcode must stage the real application build including manifest, lazy chunks and CSS together. Build with matching pagination views and real dependency paths. Compare installed responses against that inventory under E1 authority. No additional NativePHP API or package required by these frontend changes. Windows junction permissions, packaging, APP_KEY, installer identity, restart persistence, signing and containment remain unverified.

### Fresh evidence and review

41 commands, 137 direct mounts on 17 targets, 42 native profile zoom mounts at 100%, 200% and 400%, 60 distinct browser asset hashes matched. 95 axe scans, 84 contrast incomplete, 4 flagged, no reported table or Snapshot ARIA issues. Zero integrated acceptances.

- 6eefea09 and ae9d2e9d distinguish current, saved, incomplete and unstarted marks across seven setup pages. Independent review scrolled the current chip into the center before 400% capture. The three centerline hits (top +2, middle, bottom −2) reached each chip, 21/21. See [independent frames](../audits/2026-12-16-continuation/independent/). This is deliberate scrolling. Tab traversal and AT remain separate.
- The forced states command exited 1. In dark forced colors at 320 and 1280, axe reported 12 pill failures on ScenarioSelect and DeckSelect. Independent inspection matched all four PNGs and measured white glyphs on black (21:1). Axe used retained WebKit text-fill values #050a1b and #121212 (1.06 and 1.12). Preserve the failures and inspect real Windows forced colors before acceptance. No palette change or threshold relaxation.
- Snapshot empty fields and disconnect preserve zero, unknown and absent distinctions. Independent visual review confirmed heading and region, table variants, mobile Support Cards page two and provenance Back restoration. 3fc701c2 retains scroll and filters. The enlarged transfer refusal outline cleared navigation in both 200% and 400% samples. Skills legend overstates marked rows. Long mobile table navigation remains demanding.
- 0908c4c8 Team Add exercised matching append, repeated refusal, identity mismatch, competing append, stale URL and removed rows. 8d5806c6 exercised interruption, contradictory returns, upload replacement, pasted line endings, retry and source identity. New adversarial controls outside these totals reproduced stale card retry, editable pending fields and CSV remap loss. Backend transaction identity, persistence and real file handling remain open.

### A1 and C2

Independent review reconciled [75 changes across 41 paths](../audits/2026-12-16-continuation/convergence.tsv) from 8541f7e4 through 90fc8900. First 36 agree with the prior implementation ledger. Columns compare endpoint blobs with the [preserved tips](../audits/2026-12-15-roadmap/refs.tsv). Same equals endpoint, base equals master, absent means missing, variant requires manual comparison. Refresh before Main selects a candidate. Combine wizard CSS with utility discovery and shared tokens, Team Add with Unity Cup and roster contracts, entry feedback with Cockpit, and lab probes with their fixtures and dispatchers. Preserve PRs #30 and #31, separate #28 and #29 and the approved Preferences composition. No freeze.

C2 remains partial. Retain the [prior qualification dependencies](sitrep-2026-12-16-c2-close.md), 35 requirements, 19 checkpoints and eight B1 cases. P0 and Slice 1 HOLD, #234 and #294 active, Model B unproven, B1 0/8, Decision D excluded. Dependency adoption, case 8, migration, appearance and release decisions unchanged. No integration or operational action.

## 16 December follow-up · withdrawn choices and import recovery

**PARTIAL — HOLD — DO NOT INTEGRATE — NOT RELEASE QUALIFIED**

Cloud published 59ddbd820819bd16a300d961f48c2ba082d482ea, tree b67cc8d62dcf7e4852cb1bceb76260b4dfef56bb, directly above f5f138cbc5ef08b9c97729dd5a3d66923940f723, tree e6eaaff8d04d05d4de64d7c553e05359c10a909d on codex/roadmap-workflows-20261215. Git and GitHub API agreed. The earlier 156 checksums verified. Used an isolated source export in /workspace/scratch/next with matching locks and an alternate index. Preserved the 40 dirty paths and empty index on work at 770c5356c99347dac6133d7905f701291c0e84e8.

The surviving scratch/road and roadlogs contained earlier Review drafts and successful queue and reopen runs. Published b5bb6782c1ee35c175c262f1965e15e79ad5c6ca already implements page-local selection and pending guards with a different receipt helper. Fresh review-stale, queue and reopen probes confirmed no hidden rejection, one dispatch per tested attempt and feedback after refusals. No Review files restored. The controller redirects past the last page. Neither a redirect nor a matching flash proves transactional identity, concurrent safety or exactly-once writes.

### C2 synthetic evidence

- [Failing probes](../audits/2026-12-16-continuation/retry/reproductions.txt) use f5f138cb assets (manifest 9160e48a21a2f2efc82469cab9fc8959a97ed2cfbe44863c492e6095dd0fb20c) with evolving tests. Last merged-header failure used the intermediate parser on manifest 7111a618626c595945de63b828b2e403408c721cdc70e07bea1596b86f03dff1. Earlier probe versions stopped before recovery. These are defect observations, not equal test denominators.
- [Final runs](../audits/2026-12-16-continuation/retry/runs.jsonl) record exit code then command. Run with CHROMIUM=/usr/bin/chromium after npm run build. Linux Node 24.22.3, Vite 7.3.7, Chromium 156.0.8078.79. All ten commands exited 0. 20 primary mounts across five of 58 targets, 390 dark and 1440 light. Four form or queue targets exercised intercepted requests. Skills exercised keyboard focus and comparison table checks. 174 explicit positive checks plus geometry and other diagnostics. No horizontal page overflow. All 20 axe scans left color contrast incomplete, none reported violations. No broader inventory rerun or AT claim.
- [Withdrawal](../audits/2026-12-16-continuation/retry/withdrawal.png) cleared card 71, blocked stale retry and focused the picker. Keyboard selection sent 72 and retained corrected notes. Pending notes locked for creation, preview and commit. Remapping survived pasted row edits through both intercepted requests, reset on changed headers and respected quoted commas. The server remains authoritative for CSV validity. The [Skills legend](../audits/2026-12-16-continuation/retry/legend.png) names only the six properties with difference markers.
- npm run build, npm run typecheck, npm run test:ime (nine checks) and npm run lint:ui (448 findings) exited 0. Git diff check passed. doc_census.dead_links on implementation tree yielded 706/708 and zero unreadable. [Build inventory](../audits/2026-12-16-continuation/retry/build.json) covers 129 files including manifest ffecb491ab774fcde5a05e3c3ae80adcd5cd1a377850c3edb3e1e5b1759fbbf8. Verified manifest references and all 31 distinct loaded asset hashes. Verify the separate retry/SHA256SUMS from its directory.
- Independent scoped reviewer /root/picker traced withdrawn pairs, pending edits and quoted headers, then caught joined column names hiding an omitted column. The final review matched all five [blob changes](../audits/2026-12-16-continuation/retry/paths.txt) and inspected 42 passing checks for withdrawal and remapping. No scoped blocker. No independent rerun or release assessment verdict received.

### Restart

A1 remains unfrozen. All five paths extend existing convergence rows. Carry the Runs changes with 8d5806c6 and its harness, and the legend with 3fc701c2 and table probes. Reconcile Runs against candidate, Cloud and specialist variants and Skills against visual before repeating the ten commands on a settled tree. Main controls integration. Next, the independent assessment should replay the exact branch evidence and report discrepancies. The prior Preflight review stays scoped. No held kernel, database, integrated browser, Windows, packaging or release execution. mcode retains Windows forced colors, AT and NativePHP. P0, Slice 1, #234, #294, B1 0/8 and the 35/19/8 denominators remain unchanged. Case 8, nine-package adoption and stripe choice (711/713) remain with the owner.

## Receipt contracts and A1 correction for Main

**PARTIAL — HOLD — DO NOT INTEGRATE — NOT RELEASE QUALIFIED**

Source and evidence pin 68084cadcb1fe98df62aa80160fd9d562dc25626, tree 56f46b70bd6869b52005cbf1e5452d985e72720f. Implementation 59ddbd820819bd16a300d961f48c2ba082d482ea. The external assessment reported by the coordinator confirmed the published evidence and scoped corrections including Review b5bb6782c1ee35c175c262f1965e15e79ad5c6ca by inspection. No independent Chromium run or qualification. This follow-up checked Git objects, all six retry checksums, both ends of five changes and 20 existing records. It did not execute an application, browser or negative probe. No new reproducible frontend defect established.

### Receipt gaps

Paths below are relative to resources/js, app/Http/Controllers, app/Http/Requests and app/Actions as appropriate. Routes are in routes/web.php lines 133–149 and 266–272. HandleInertiaRequests.php lines 70–75 exposes session status and error. Review uses components/review/reviewReceipt.ts lines 15–44. CockpitController.php lines 399–406, 470–484, 553 and 623 supply run fields, import label, turn count and costume title. Career/Cockpit.vue lines 244 and 883–885 focus and render entry warnings.

| Consumer and request | Server source | Expected receipt | Ambiguity or contradiction | Evidence at pin | Smallest remaining check and authority |
|---|---|---|---|---|---|
| Review/Index.vue 105–117, POST /review/bulk | BulkRejectRequest 27–44, ReviewController 304–315, ResolveMatchCandidate 74–75 | Unfiltered Review/Index page 1, exact “N candidates rejected.”, no refusal and none of those IDs visible. UI attributes count to server. | Count uses submitted IDs. Validation checks existence without distinct or pending requirement. Locked query uses IDs alone. Absence on one page cannot prove each transition. Returned target contradicts success. | queue covers repeated refusal and contradictory ID 26. review-stale covers paging. | After isolation clearance, compare submitted, locked and changed IDs for duplicate IDs and a competing verdict. Read status and rollback per row. Backend owner must define stale verdict policy. |
| components/review/CandidateForm.vue 82–94, POST /review/{candidate} with Rejected | ReviewController 158 and 274–293, ResolveMatchCandidate 74–75 | Unfiltered queue, requested page clamped to last, “Candidate resolved.”, target absent. Continuation identifies next candidate. | Generic status and next ID do not identify the saved verdict. A competing resolution can also remove the row. | Source trace only for single rejection in this set. Bulk tests are separate. | Independent synthetic race-review and review-page cases if separately selected. Cleared backend test must read actual verdict and provenance after last-page shrink. |
| Review/Detail.vue 66–73, POST /review/{candidate}/reopen | ReviewController 32, 67–72, 266–271 and 323–329 | Pending save redirects to unfiltered page 1 with “Candidate returned to Pending.” and visible target for positive UI feedback. | Ordering by suggestion availability, fetch time and ID can put a successful reopen beyond 25. Missing row warrants uncertainty. An already pending row cannot prove this request caused the change. | reopen covers refusal then visible return. | Reviewer can model a page-one omission. After clearance, reopen a lower-ranked item among 26 and independently read its resulting status. |
| Runs/Create.vue 146–190, POST /training-runs | StoreTrainingRunRequest 47–48, 75–76 and 219, TrainingRunController 239–252 | Transaction creates run and prepopulates skills. Direct Cockpit URL must match positive run ID, “Run created.”, zero logged turns, same trainee, title, scenario, status, trimmed notes, objective and null import label. | Wrong URL or disagreeing values produce a warning. Matching title is weaker than card ID. Parent IDs, shop reset, seeded skills and unique write identity are unverified. | create-direct and create-withdrawn exercise client requests and synthetic returns. | Cleared fixture with two same-title cards. Read card and parent IDs, reset value and seeded skills by returned ID. Verify rollback on seeding failure. |
| Runs/Import.vue 434–437, POST /training-runs/import/preview | ImportHistoricalRunRequest 85–115 and 297–306, TrainingRunController 1448–1489 | Same component with preview CSV, parsed turns, mapping, run fields and source. No run receipt. | Null preview can accompany refusal. Identical source label cannot bind content. Preview is a reading aid. | file-source, file-switch and file-remap use simulated multipart parsing. | Cleared request test compares parsed rows and mapping and verifies no inserted run. Malformed or multiline input remains unassessed. |
| Runs/Import.vue 439–510, POST /training-runs/import | TrainingRunController 1498–1509 and 288–290, ImportHistoricalRunRequest 104–115 and 182, ImportHistoricalRun 33–64 | Reparse and transact. runs.show redirects again to Cockpit. “Imported N turns.” may expire. Match URL and ID, trainee, scenario, status, notes, count and dated source suffix. Reject conflicts and error returns. | Same filename or short paste hash plus count cannot prove row identity. A different nonempty status contradicts success. Upload name is supplied again by the client. | file-remap checks outgoing mapping and text. file-refuse checks recovery. No actual redirect chain executed. | After clearance follow both redirects and compare every stored turn including null versus zero. Test changed CSV with same name and count, and a failed row with zero partial writes. |

All persistence checks require explicit held-runtime clearance, independently verified disposable identity and synthetic fixtures. None of these contracts proves exactly-once delivery. No backend change requested or made.

### A1 addendum

Correction to the preceding restart paragraph. The [pinned comparison](../audits/2026-12-16-continuation/convergence.tsv) places the Skills variant on **Cloud**, not visual. Cloud Skills blob 8a872590c06dae06c159fd18a560c3c3bc8c6395 differs from master. GitHub at visual ed0d700b8d5e260a73fe38ec6cb42c1e08da5aac matches master. Both Cloud Runs pages match master. The [earlier path matrix](../audits/2026-12-15-roadmap/paths.tsv) marks Runs as changed on both lines for frontend, behind for candidate, backend, fullstack and docs. Do not restore older snapshots. Preserve the 8d5806c6 creation and import contracts and 3fc701c2 comparison semantics. Keep both test modules with their consumers. Refresh these five paths against any eventual Main selection and repeat affected probes there. No candidate frozen.

| Path | Before | After | Master |
|---|---|---|---|
| `resources/js/pages/Runs/Create.vue` | `8ea40b205f55ae0256b5c4ae2425c3852caf57fa` | `8653b0b1c270e9c996e28fd52248457b365df2d5` | `7a7f790a3827c9a74dde7d23a92341b5f5117bc9` |
| `resources/js/pages/Runs/Import.vue` | `e250929365b8b54e699312fc2aae28f8b74fefb1` | `a4107a8d79702a1ea7c83badb20b12c44a85ece6` | `e6d66f6c0b5bd3071b6d594657a0c5de9123d5d0` |
| `resources/js/pages/Skills/Show.vue` | `9950ff060112d90a5bc5930287e9dae4a0e007d2` | `e19f3d73edfe6f52fd0a95a8985b2b8a54ef45d4` | `a07471afa500594d49dbbacfacbd50562639f7c3` |
| `tools/frontend-run-input.mjs` | `65ff040ebc7d00523fd9bf3db56da29a8e1e4213` | `2ee0ca2350d48a5fe42c86d1b9c4e72ddf8a1dc9` | Absent |
| `tools/frontend-tables.mjs` | `038bb417bbe42230d64c96de9f1f091c1be067c8` | `ae2e209ace98eda6770b2c55d0124037f07f9ed2` | Absent |

Coupled inputs at the evidence commit. Keep the lab dispatchers with their workflow modules. Import uses the creation preview and Cockpit fixture. Skills uses the reference fixture. Review shares the lab but its receipt logic is unchanged.

| Dependency | Git blob |
|---|---|
| `tools/frontend-lab.mjs` | `85ed2840a77d5be7eb3248a55635241fd682b5ab` |
| `tools/frontend-workflows.mjs` | `904081b6394b3f02b4302e455eff65bd4a153463` |
| `tools/frontend-lab-fixtures.mjs` | `e4a624ad0de48ba88d8a9d557448c35faf80c3de` |
| `tools/frontend-lab-career.mjs` | `3a803a8b0c9f3786ac84f49d6c33a5c63226fe1d` |
| `tools/frontend-creation.mjs` | `07afbd64cfafa9afaf06e964d73c0cf8804675b9` |
| `tools/frontend-reference.mjs` | `8ef497fcd7126fb9f637e9c255a044bfd010665d` |
| `tools/frontend-capture.mjs` | `dd51a513b960bbc58f7facecdc2828a999078674` |
| `tools/frontend-review.mjs` | `a1d1fd2310ff5f6fd963e016369111ff1b991772` |
| `resources/js/components/TraineeCombobox.vue` | `d8e60245b572fbcf4a1488e2a65e0e7bb251e91b` |
| `resources/js/pages/Career/Cockpit.vue` | `8d73b5f2e0b7b3210c09d5dd6efc31caaf31285c` |
| `resources/js/components/review/reviewReceipt.ts` | `40444cd434db139783b6477c18f38913e711b14f` |
| `package-lock.json` | `7c632bc69f507f3ec5e1084a9ba91df2e4aca54d` |
| `composer.lock` | `8358416f1d617bc1811b23cedc949fa651545853` |
| `tools/frontend-lab-pages.json` | `d2b98eca5b41f38861fdac44248583bbeface6e6` |

### Independent replay handoff

Use an approved disposable Linux export of the evidence pin above with matching installed lockfile dependencies, real Laravel pagination views and private build output. No operational environment file or PHP startup. Node 24.22.3, Vite 7.3.7, Chromium 156.0.8078.79. Locked Playwright 1.63.0 and axe-core 4.13.0. The lab intercepts 127.0.0.1:4179. Do not start a server. From the export root, stop on any mismatch. First four workflows are the minimal receipt sample. For the exact ten-command set continue through the remaining six.

```bash
set -e
export CHROMIUM=/usr/bin/chromium
(cd docs/audits/2026-12-16-continuation/retry && sha256sum -c SHA256SUMS)
npm run build
echo 'ffecb491ab774fcde5a05e3c3ae80adcd5cd1a377850c3edb3e1e5b1759fbbf8  public/build/manifest.json' | sha256sum -c -
node tools/frontend-lab.mjs --workflow queue --axe
node tools/frontend-lab.mjs --workflow reopen --axe
node tools/frontend-lab.mjs --workflow create-direct --axe
node tools/frontend-lab.mjs --workflow file-remap --axe
node tools/frontend-lab.mjs --workflow create-withdrawn --axe
node tools/frontend-lab.mjs --workflow file-refuse --axe
node tools/frontend-lab.mjs --workflow file-source --axe
node tools/frontend-lab.mjs --workflow file-switch --axe
node tools/frontend-lab.mjs --workflow review-stale --axe
node tools/frontend-lab.mjs --workflow table-compare --axe
```

Preserve each printed lab directory. Match by command and frame, not filename alone. Check actual response digests against retry/build.json and compare checks against retry/runs.jsonl. Expect dark 390×900 and light 1440×900 per command, exit 0, no issues, errors or page overflow. Historical full set has 31 distinct loaded paths and 174 positive check records. All 20 scans leave contrast incomplete. Report source tree, versions, manifest, per-case exits, differences, focus observations, scan limitations and independent reviewer identity. A subset cannot inherit full-set results.

Main owns integration. mcode owns Windows and NativePHP. A1 unfrozen, C2 partial, P0 and Slice 1 HOLD, #234 and #294 active, B1 0/8, Model B unproven. Decision D excluded. No change to 35/19/8 or owner decisions.

## N2.8 owner ruling and frontend verification continuation

**PARTIAL — HOLD — DO NOT INTEGRATE — NOT RELEASE QUALIFIED**

On 16 December the owner directed “Reject the whole batch if any ID repeats, disappears or is no longer Pending. Preserve every existing verdict.” This governs bulk rejection. It does not authorise backend implementation or test execution. Preserve the original request-count observation in SCR-REV-001 as history. No waiver of ND-2 or ADR-0037.

### Receipt gap table supplement

Apply to f74523c8b60cbf977f4dce0af483190c374fada7, tree 037cfe2a9a6798ef1409f1fc0c30aabdcc0bc8d0 and the following frontend increments. Server blobs unchanged. Source disposition **FAILED** for N2.8 under the owner ruling. Backend execution **BLOCKED** throughout. Backend owner needs scoped code authority, then independent disposable runtime clearance including B1 and Gate #294. No live queue or career fixtures.

- US-5, N2.8 and plan19 S2.2 require manual Reject only, bounded selection, transaction, per-row provenance and no promotion. ReviewBulkRejectTest lines 16–56 covers normal, disallowed status and initially missing IDs. The missing-ID case can fail validation before transaction entry. It cannot prove rollback after the first row.
- BulkRejectRequest lines 30–44 accepts [7,7] and integer-normalizes the validated IDs. ReviewController lines 304–315 query by membership, returning one record for 7, then flash the submitted count of two. A second row vanishing after validation yields a subset. A competing Confirmed or Aliased row still matches the ID query and ResolveMatchCandidate lines 28–78 assigns Rejected without a Pending precondition. These are source counterexamples, no observed database writes. A prior promotion or alias could survive alongside a contradictory rejection.
- Smallest server correction for review: refuse duplicate numeric identities during validation, never silently deduplicate. In the existing transaction load the requested rows in stable ID order and compare the complete unique ID set and Pending status before invoking any action. Roll back with an IDs validation error if any check fails. Preserve the Reject-only action and provenance. Emit count only after all transitions succeed, using actual accepted transitions. Counting fetched rows alone still allows stale verdicts. Laravel SQLite does not provide a row lock from lockForUpdate. Verify real transaction mode, conditional Pending transition and contention handling on the selected driver. A lost condition or write conflict must abort the entire unit. Prevent stale individual decisions from bypassing the same invariant, keeping explicit reopen separate. No general receipt framework needed.

| Requirement | Synthetic fixture and smallest decisive check after clearance | Protected outcome |
|---|---|---|
| N2.8 eligible | Pending 7, 8 and unrelated 9. Submit [7] then independently [7,8] from clean fixtures. Exercise empty, 500 and 501 entries. | Exactly one or two changed rows and correct receipt in small cases. Retain cap, no promotions or changes to 9. |
| N2.8 refusal | [7,7], [7,"7"], missing 8, or [7,8] with 8 separately Rejected, Confirmed or Aliased. Include repeat after success. | Whole submission refused with no success count. Compare every prior verdict, alias, catalog and provenance row. |
| N2.8 race | Two connections, pause after validation. Withdraw or resolve 8 before the bulk read, then repeat around the first mutation with independent observers. | Only a serializable winner. No partial batch, overwritten competing verdict or false success. A busy error alone proves no policy. |
| N2.8 rollback | Inject a failure on the second eligible action after the first mutation. Reopen an independent reader. | Both original statuses and provenance remain. No success flash. |
| SCR-REV-002 | Submit alternative 72 instead of 71, alias and reject separately. Race rows must refuse promotion. Reopen a low-ranked ID among 26 pending records and repeat against already Pending. | Check exact ID, target, language, verdict and side effects before and after. Off-page absence remains uncertain. Test last-page shrink and competing decision separately. |
| SCR-RUN-002 | Same-title cards with different local IDs, two parents, explicit shop reset, scenario and initial objective. Submit once and compare returned ID to the stored row and pivot set. Fail during seeding. | SeedRunSkills uses distinct innate and unique export IDs available on Global as Suggested, not Acquired. No card means no seed. Verify initial state, zero turns and transaction rollback including pivots. Compare duplicate attempt counts separately. |
| SCR-RUN-004 | Two different two-row files with identical name and count. Preview and post reordered mapped columns, empty readings, zero, quoted commas and doubled quotes. Change CSV between POSTs and separately tamper with turns. | Preview inserts nothing. ImportHistoricalRunRequest lines 85–115 reparses posted CSV, so compare every stored turn to the revalidated commit input. Preserve null and zero. A matching label does not bind content. |
| SCR-RUN-004 rollback | Duplicate turns, short row, invalid reading, then failure after row one of valid input. Follow both redirects on a separate valid control. | Refuse invalid data, preserve prior runs, no partial history. Verify source and flash expiry. No token needed for the present revalidation contract. |

### Review implementation

[Independent sample](../audits/2026-12-16-continuation/contracts/independent/replay.md) by picker on 68084cadcb1fe98df62aa80160fd9d562dc25626 verified the four published commands, 76 checks on eight frames, all 129 build hashes and 144 browser response records. Contrast incomplete. No transfer of that acceptance to later commits.

928dd36c6113fc49dcc820d5a4edc105a0a6ce81, tree 72d9dce532e763ff38e28c08eac353a49073e4a5. A malformed synthetic page repeated an ID and select-all submitted it twice. A response with page-two URL and page-one props could acknowledge a rejection. Block ambiguous pages, validate the redirect scope and attribute feedback to the server. Reopen now tests the submitted and visible ID after reordering. Off-page uncertainty already worked. Picker reviewed the three paths and the added valid-request/duplicate-return case. Production manifest 431acc916a70067cc75898fbadc491a37a803e8c5c6d69f0d3f37a7d5549f4d8. Fourteen synthetic commands passed across 28 frames with 126 positive checks. See red-runs and g-runs in the contracts directory. The copy assertion is a new wording contract. UI lint 448, strict types, 9 IME checks, 5 MJS tests and Vite passed.

### SCR-RUN-004 and shared input revalidation

Published and verified dd34780a49a0610f60ced16dd840a89dd5727dc8, tree 6c37559cbd31f3abe53b3166b80f85b27b86b656, on codex/roadmap-workflows-20261215 after the Review increment. The private Git index and source export left work and its 40 dirty paths untouched. This receipt adds documentation only.

- An interrupted preview needs a focused retry message. A commit may have written and must remain uncertain. The native file control could show no file during a disabled-state update while the model retained it. BaseInput now omits the file value binding entirely. Import retains the source and notes, and handles CR-only input and quoted headers. The independent picker reviewer checked the new controls and matching build, including 34 assertions over four frames. See before-runs, before2-runs and v-runs in the [receipt directory](../audits/2026-12-16-continuation/contracts/).
- [Gates](../audits/2026-12-16-continuation/contracts/gates.txt) list exit first, in Review, intermediate and corrected Import order. The intermediate duplicate binding failed compilation at BaseInput line 154. Discarded stale probes, fixed the binding and rebuilt. Both published increments passed build, typecheck, lint at 448, IME 9 and MJS 5 with no test failures or skips. Citation census 706 against 708. Linux, Node 24.22.3, Vite 7.3.7, Chromium 156.0.8078.79, Playwright 1.63 and axe 4.13. No application bootstrap.
- Fresh manifest SHA-256 d0c428199676ae6b9c9041eb2a7485ce2b5bd67937f0e9b60c6ef37b982f51c5. Checked manifest references and 129 build files in assets.json. Fifteen focused commands, 30 frames, 294 successful checks. Fourteen additional lab commands for shared-input regression. All 29 exited zero. Across 183 frames, 117 distinct loaded paths matched build hashes. No reported errors, issues or page overflow. All 44 axe samples left color-contrast incomplete and reported no violations. Other frames had no axe run.
- [58-target ledger](../audits/2026-12-16-continuation/contracts/coverage.tsv) and [frame records](../audits/2026-12-16-continuation/contracts/frames.jsonl) bind direct mounts and sampled checks to dd34780a. Credit 18 targets with specific interactions conservatively. NOT RUN gives no credit for adjacent or historical observations. Synthetic success is limited to the individual assertion, including correctly handled refusals. Standard light Dashboard and Preferences and desktop light/mobile dark Import were inspected at thumbnail scale. Desktop Import placed guidance beside the form and mobile stacked it below. Preferences still has unequal card endings. No design amendment, native zoom or assistive technology signoff. The independent historical replay files are adjacent to replay.md here, originally under evidence/.

### Skills pricing observation and acceptance boundary

In a disposable export concatenate tests/Unit/career-skills-planner-quote.test.mjs and the [probe suffix](../audits/2026-12-16-continuation/contracts/selection-probe.txt) into tests/Unit/scratch-coverage.mjs. Running node --test --test-name-pattern="selection quote observation" tests/Unit/scratch-coverage.mjs exited 0, one observation, no failures or skips. The synthetic renderer logged unchecked 431/269 disabled, then checked 431/269 enabled, zero posts before Learn. Learn submitted ID 1 Acquired with null hint and turn to the stub. The checkbox remained enabled pending. No live write. The fixture supplies 431 and 269. This does not demonstrate an actual price or prove that the checked set was priced.

Career/SkillsPlanner.vue lines 192–213 and 250–277 use a local selection and independent coverage. Career/SkillsPlannerController.php lines 43–49 and 331–387 derive coverage from priority rows. No checked-set quote response was established. Backend and Frontend must establish selected IDs, hints, stale-response identity, unknown and balance handling under the held C3 contract. Do not substitute client arithmetic or treat the display test as repricing evidence.

### Convergence and independent disposition

Master 9520fc7a0d02e20fa69430c6f3f5068e8c5cd277, tree 3a055a5a0501d328822df446b5ee94d526a49a26, includes #30/#31 and is the merge base. From 51 ahead at f74523c8 to 53 ahead at dd34780a, zero behind. See ancestry.txt, changes.txt (six cycle paths), and [full master delta](../audits/2026-12-16-continuation/contracts/master-delta.txt) with 587 paths, 539 added and 48 modified. Name-status SHA-256 7f893b089a25dae0e05a2bee86bae6c15b1bca474be862fd51be03848becde25. Preserve the prior branch matrix. Recompare BaseInput, Import, Review and the two harnesses on convergence. Keep the separate Skills variant, C3 cb99cc76, appearance 584af05f, retry f17dddc0 and the existing boundaries and visual branches separate. No historical tree adopted or conflicts resolved.

Picker independently checked all 66 changed application and tool paths against the export, plus the inventory of 519 documentation paths and two root documents. No backend, dependency or build configuration adoption. Scoped publication accepted. Full acceptance **withheld** on dd34780a. The reviewer inspected producer results without replaying all final frames. The owner’s N2.8 rule is unmet. Runs/Create.vue lines 170–178 compare a card title and Runs/Import.vue lines 503–510 compare provenance and counts. Neither proves persisted identity or exact rows. Protected Deck behavior, complete journeys and manual accessibility remain open.

No source PR, merge, post-merge checks or source check runs observed at the implementation tip. No transfer of #30 CI authority. Main must withhold integration. Keep P0, Slice 1, #234, #294, Model B, B1 0/8 witnessed, Decision D exclusion and separate 35 PRD and 19 qualification denominators. No Pest, Laravel, real database, Windows, NativePHP or operational browser execution. Owner decisions remain on B1 case 8, nine packages and decorative stripe (711/713). Next, owner to authorise Backend for the narrow N2.8 correction above. Require separate disposable runtime clearance, negative controls, independent review and fresh candidate verification before Main reassesses. Release remains on HOLD.

### C2 bounded continuation — DeckSelect overlap

Source 66a9209ded690b4dfd2ea7468735ac1355af3560, tree 56ff65c8b495f21792ad4cf61a4e4278b4f8e748. Master unchanged at 9520fc7a0d02e20fa69430c6f3f5068e8c5cd277. Documentation only. The two refreshed coverage rows use this pin. Deck direct mounts count only these four frames. Earlier 58/18 totals remain historical.

**Skills Planner — C3 dependency.** Repeated the selection observation above from the identical concatenated test. One observation passed. Fixture values explain the numbers. Selection independence follows from the actual code. GET runs.skills.planner prices required priorities. Checking changes local IDs, not coverage. Learn posts Acquired IDs and recorded hints. POST runs.skills.sync invokes TrainingRunController::budgetRefusal using latest live non-null recorded SP (including zero), then redirects on refusal. This write check provides no fresh available balance for the checked set before purchase. Target saves and other skill mutations do not supply a preview. The enabled pending checkbox was reproduced. No delayed quote response exists to challenge here. Held cb99cc76fb3142d59e4c64d2c9aad505263fe283 already couples runs.skills.quote to cancellation, identity guards and pending purchase handling. Keep those changes together pending whole-C3 clearance. No pricing, selection or server changes.

**DECK-07/08 — scoped pass.** Linux Node 24.22.3 in the existing isolated front2 export, synthetic intercepted requests only. [Command exits](../audits/2026-12-16-continuation/contracts/bounded-gates.txt) and [four frames](../audits/2026-12-16-continuation/contracts/deck-overlap.jsonl). Used the unchanged dd34780a production build after checking all 129 hashes against assets.json. Chromium 156.0.8078.79 light 320, 390, 768 and 1440. All 76 loaded asset records matched 19 unique paths. No harness errors, issues or page overflow.

Each frame delayed rental, blocked competing removal, preserved the confirmed rental on clearing slot 2 and kept slot 2 empty through three subsequent requests. All five payloads retained slot 1 ID 1 at level 30. Three confirmations returned focus to slots 1, 2 and 1. The fourth response contradicted ownership and produced an alert without saved status. Recovery cleared the alert and restored slot 1 focus. No product correction required. Picker independently inspected the pinned harness, source, assets and saved results, without rerunning or witnessing process exits. Exits recorded by producer.

Validation refusal is distinct from contradictory success. Prior [confirmserial evidence](../audits/2026-12-15-frontend-boundaries/overlap.json) covers refused rent and removal with retained level and ownership. DeckSelect and SupportSlot unchanged from d44382e7. No current refusal-focus, all-slot keyboard visibility, dark, axe, AT, persistence or competing-client acceptance. Next Frontend check is focus visibility after validation refusal in the existing intercepted slot-writes flow. N2.8 remains FAILED at source pending separate Backend authority and independently cleared runtime. Prior holds and independent integration refusal remain binding.

### C2 Deck refusal and N2.8 intake · 16 December UTC

- VERIFIED within the intercepted light keyboard scenario at 0c1778b1cedd61dde21caf07197d7614330e5b41, tree 850734416b10683897fd1de818f2314baa7dfa12. [Refusal and next focus](../audits/2026-12-16-continuation/contracts/deck-refusal.png) rows 320, 390, 768 and 1440. Columns rental, Tab to Replace, removal, Shift+Tab to Replace. Level 30 and Owned retained with card 1, alert visible, no false success. Recovered TrainerDesk-C2-focus-0c1778b1.zip SHA-256 1246923922cb7d9068e9dfcceeea47b06b5c56bef33c7ea23973671b34f82fa6. All 129 build files and 76 served observations matched the original pin.
- The first observer in --summary --slot-writes exited 1 on points outside rounded corners. Revised observer checked viewport bounds including outline, five compulsory interior hits and obstruction across integer points within the actual hit shape before test scrolling. Exit 0. Independent planner28 verified the 50 evidence checksums and byte equality of all 16 paired screenshots. Scoped technical recommendation only. Neither observer is a formally rebaselined gate. Original failures retained privately. No rerun or Deck change. Separate from overlap, real persistence, speech or whole-C2 approval. The historical 40 paths remain unresolved.
- N2.8 FAILED at source, BLOCKED at runtime. Owner decision requested for Backend to change only BulkRejectRequest, ReviewController::bulk, ResolveMatchCandidate and focused tests. Reject repeated numeric identities after normalization. Compare exact requested and returned IDs and require each transition from Pending inside one transaction. Abort the entire batch on any miss, conflict or unexpected transition count. Preserve verdicts, aliases, catalog and provenance. Report only confirmed transitions after commit. No frontend substitution.
- Configured default SQLite uses DEFERRED transactions. The matching locked Laravel SQLiteGrammar::compileLock emits an empty string. A read followed by lockForUpdate alone cannot secure the set. Require conditional Pending transitions with checked affected counts, rollback on conflict or busy failure, and a separate reader verifying the existing two-connection and injected-second-failure controls above. Actual production driver and execution remain unverified. No Backend implementation or execution authority inferred.
