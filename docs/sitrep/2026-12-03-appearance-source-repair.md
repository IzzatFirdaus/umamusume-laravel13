# TrainerDesk appearance source repair

Role: Fullstack / Senior Developer. Date: 2026-12-03, Asia/Kuala_Lumpur.

## Outcome and authority

The supplied worktree source has been repaired and packaged as a reviewable candidate. The repair
covers the backend request/write path, client save confirmation and appearance lifecycle, all ten
accent palettes, the complete Dreamer's Dawn semantic palette, supplied-artwork source registration,
accessibility corrections, regression authoring and canonical documentation. The current HFW layout
is retained. A complete seven-card bento specification is prepared in SCREEN_SPEC.md and awaits the
required owner amendment.

This is source implementation with bounded static verification. O3 application execution,
independent acceptance, master-incident reconciliation and O4 integration remain held or unverified.
Production adoption of the artwork remains a separate decision. No operational database, running
application, process on port 8000, primary master checkout, remote branch, tag or release was changed.
Only one implementation agent was used, as instructed.

## Exact input and recoverability

| Input | Verified identity |
|---|---|
| Worktree archive | `integration-od09.7z`, SHA-256 `249c1978e6fc06c1b4d1acce4e783449620b065eda5309d0e4766feb43dc7643` |
| Dawn original | `bg-dawn_uma_specialweek.png`, PNG/RGBA, 1672 × 941, 2,832,040 bytes |
| Dawn SHA-256 | `021f2ebbd9bc85f5f9fbd2e69d9d93261752b03b0e240c959dff355a928ae56a` |
| Master brief | Owner-supplied `Pasted text.txt`; current repair scope and approval boundaries |

The archive was read as 7-Zip using the installed libarchive implementation. The original archive
and image are preserved. Source extraction excluded databases, runtime storage, dependency trees,
generated builds and the archive's Windows `.git` pointer. That pointer references a common Git
object store absent from the upload. Therefore a historical HEAD/tree/ancestry cannot be established
from this archive. No synthetic Git history or commit was substituted for that missing evidence.

The handoff uses a before/after SHA-256 manifest and a text patch against the uploaded source. Its
`files/` overlay contains only the 32 changed/new project files, including the two byte-identical PNG
copies. It excludes dependency trees, operational files and unrelated work. The included helper is
read-only by default and refuses diverged files; applying requires its explicit `--apply` flag,
a real linked worktree on `integration/od-integration-09-20261201`, a complete hash match and backups.
It never commits, pushes, starts the application or changes a database. Review the manifest and patch
before using it in the actual worktree. An archive-only snapshot cannot provide a trustworthy local
Git commit, so the manifest/patch is the recoverable checkpoint for this session.

## Findings and repairs

### Request validation and atomic persistence

The archive combined `character_accent` with the ordinary replacement-key list and accepted only the
full form. Its request path could normalize an empty/whitespace accent into null, and its replacement
writer discarded opaque stored settings. The new boundary separates the six ordinary keys from the
accent and examines the original JSON body before accepting its exact string or literal null.
Query parameters and uploaded files cannot supply missing fields. The exact sparse accent body and
the full ordinary form share the existing named PUT endpoint.

`app/Actions/UpdatePreferences.php` now owns one transaction. It compares/advances the private revision
before applying settings, theme and failure-estimate changes, refuses corrupt stored JSON without
replacing its bytes, preserves opaque keys, and rolls everything back on later write failure. Full
resets replace only six ordinary keys; an omitted accent survives and explicit null removes only
that leaf. The row disappears only when nothing remains. Decimal revision arithmetic avoids integer
overflow and invalid/exhausted tokens are refusals. The pre-cutover full-form path is retained behind
a SQLite writer reservation; sparse updates require an existing revision. Cutover is never silently
initialized by a save.

The owner's earlier exact validation failure cannot be attributed to a running build from this
archive alone. The uploaded source already listed the accent key, so a stale backend/frontend pair
or different checkout remains possible. No operational write was issued to reproduce it. This repair
addresses demonstrable source defects while leaving runtime provenance explicitly unresolved.

### Snapshot, form and lifecycle

The appearance snapshot's three reads now share a SQLite read transaction and a Request-scoped memo.
`HandleInertiaRequests` sends a complete `Inertia::always()` app object, using effective null under
both standalone themes while retaining requested accent. The installed Inertia 3.11 source was read
to confirm nested partial-projection and callback semantics. First-paint composition and error-view
scope are preserved; the 500 view remains outside the database-backed composer.

The form uses `useForm` for processing/errors, captures an immutable dispatched draft and baseline,
and sends JSON through the named route. Accent-only edits send only the sparse leaf; full ordinary
edits omit an unchanged accent. A CSPRNG request identity must match the server's receipt, which must
also match the committed snapshot and immediate successor revision. Only then does the baseline
advance. Mid-flight edits, rejected drafts and uncertain outcomes remain dirty. HTTP/network failures
state that the save was not confirmed and do not invent a database outcome.

The single root resolver refuses incomplete, stale, equal or foreign-epoch responses. Explicit null
in a newer complete snapshot still resets correctly. OS changes render independently of that revision
gate, with one listener only while following the system and cleanup at disposal. Pure tests exercise
the actual Vue composable, not only a reimplemented version of its logic.

The normal picker now shows Follow the system, Azure Daybreak, Midnight Circuit and Dreamer's Dawn.
Legacy EVA-01 is visible only while already stored. Ten accent choices plus No accent come from the
backend. Errors are summarized before the cards, focused on rejection and linked to the accent field.
The broader page arrangement is unchanged. Export, Backup, five stat targets, null/zero semantics,
scenario/language constraints, dashboard visibility and layout flag remain intact.

### Palettes, artwork and accessibility

All twenty overlays define exactly the four permitted roles; neither standalone selector can match
an ordinary overlay. Frozen pilot values and all ordinary protected roles are unchanged. The seven
new dark palettes use dark action-label ink instead of failing white labels. Light accent text and
four primary fills were adjusted for the actual text/hover surfaces. Four additional accent fills
were stepped slightly to pass the project decorative stripe target without altering brand chrome.
DESIGN.md §2.4 contains all twenty four-role rows and their measured minima.

Dawn now explicitly declares all 102 existing colour roles. Its new header/stripe separation and
completed dark semantic roles eliminate light-palette inheritance. The supplied PNG is copied
unchanged into design-source and runtime paths and referenced behind a 92% plum scrim. Vite emits
`backdrop-dreamers-dawn-CTJXSFXH.png`; its bytes match the supplied original. Source identity is verified;
the reported external image-generation provenance is not independently substantiated by a receipt.
No image was regenerated and no image-provider charge was incurred.

The backdrop retains cover sizing, top-centre positioning, no tiling and fixed viewport placement.
Print and forced-colour modes suppress decoration. Shared primary buttons gain a double border in
forced colours so they remain distinguishable from secondary buttons while resting. Existing reduced
motion rules, error-page fallback and ordinary artwork are preserved. These are authored behaviour
plus source checks; visual quality, cropping, responsive reflow and rendered accessibility remain
acceptance work under O3.

## Verification actually executed

| Check | Result and limits |
|---|---|
| PHP syntax | PASS: 11 production/test PHP files, PHP 8.5.13, `-n -l`; no application bootstrap. |
| Scoped Pint | PASS on the 11 explicit PHP paths. Only two files required formatting during this session. |
| Pure frontend tests | PASS: 11 cases, zero skips. Covers all IDs/bases, null/omission, stale/foreign revisions, large counters, sparse/full payloads, correlated receipts and real resolver listener lifecycle. |
| TypeScript-only | PASS: `tsc --noEmit` with available TypeScript 7.0.2. The archive pins 6.0.3, so this is not an exact-lockfile gate. |
| Configured Vue typecheck | BLOCKED: configured `vue-tsc` executable absent. No package was installed to substitute for it. |
| Available Vue checker | `vue-tsgo` reports 18 errors in unchanged `Database/Scenarios.vue`, `ShopItems.vue` and `Sparks.vue`; zero errors in modified appearance files. Full Vue gate is not green. |
| Vite production build | PASS: Vite 7.3.7, private output directory; supplied Dawn asset resolved and packaged. Build success is not runtime acceptance. |
| UI lint | Exit 0 in report/ratchet mode, 708 reported findings on the recorded run, 207 arbitrary-value findings within the existing 209 baseline. No debt baseline or threshold changed. This is not a clean lint result. |
| Original backdrop verifier | PASS: all six existing day/night/EVA image files remain within their established luminance bands. |
| Appearance verifier | 622 source checks, 612 pass, 10 protected-palette diagnostics below the tested targets; exits 1 honestly. Details below. |
| PHPStan/Larastan | NOT RUN: configured bootstrap reaches the application; O3 held. |
| Pest/PHPUnit/Playwright | NOT RUN: application/runtime containment and exact execution authority not established. No passing counts claimed. |

Available dependencies were reused without installation or lockfile modification. Inertia core/Vue
3.11.0, Vue 3.5.43, Vite 7.3.7 and Tailwind 4.3.3 were available. PHP was 8.5.13. Reused Composer
packages do not exactly match the uploaded lock: symfony/http-foundation 8.1.11 versus 8.2.0,
http-kernel 8.1.11 versus 8.1.13, mailer 8.1.10 versus 8.1.12, routing 8.1.11 versus 8.1.12, yaml
8.1.6 versus 8.1.13, and polyfill-deepclone 1.43.2 was absent. None of these mismatches was hidden
behind a claim of candidate-bound application qualification.

The revised HTTP tests assert stored-state preservation, exact raw invalid-value refusal, sparse
set/reset, opaque-key preservation, corrupt-JSON refusal, rollback, revision failure, real receipt
transport and nested partial projections. Browser tests now import the mandatory identity preflight,
seed only an identity-verified existing scratch database, retain legacy EVA journeys, cover all twenty
role combinations, Dawn, OS changes without writes, same-URL sparse saves, rejection, two-tab conflicts
and unavailable saves. They are authored future checks, not executed evidence.

## Numerical contrast and explicit exceptions

All twenty character combinations pass normal action text, 90%-hover label text, accent text and the
conservative solid/hover fill boundary checks over five semantic surfaces. The fourteen new-character
rows also pass the decorative stripe target. The two unchanged No-accent bases pass their text/hover
label checks. Full-source accessibility acceptance is not asserted because these diagnostics remain:

| Preserved case | Measured result | Disposition |
|---|---|---|
| Light Special Week stripe / brand chrome | 1.066:1 versus project decorative 1.2:1 | Frozen pilot value retained; owner disposition required. |
| Light Gold Ship stripe / brand chrome | 1.056:1 versus project decorative 1.2:1 | Frozen pilot value retained; owner disposition required. |
| Dark No-accent fill/hover boundary samples | Eight samples below 3:1; worst 1.962:1 on raised | Existing base unchanged. Confirm actual consumers and decide an authorized treatment. Bordered buttons keep their opaque border during hover. |

The two decorative rows are project-specific criteria, not WCAG text failures. Boundary calculations
cover conservative semantic surface pairs; runtime consumer applicability remains to be checked.
Thresholds were not relaxed, source values were not secretly exempted and the verifier returns a
nonzero exit while these diagnostics remain.

Dawn passes all 105 measured checks: 49 G-18 semantic pairs, 30 controls, 9 grade badges, 5 mood badges,
5 stat-ink pairs and 7 backdrop checks. Every one of the 1,573,352 decoded image pixels was composited
with the actual CSS scrim. Minimum body text is 12.445:1, muted text 4.656:1, accent text 4.880:1, rule
4.656:1, focus 6.390:1 and primary hover text 5.215:1. These are numerical source results, not a rendered
WCAG conformance statement.

The handoff includes `evidence/contrast.json`, `contrast-matrix.csv`, the complete static logs and
build/source identities. `tools/verify-appearance.py` reproduces the matrix without booting Laravel.

## Documentation and remaining decisions

PRD.md, DESIGN.md, SCREEN_SPEC.md, ARCHITECTURE.md, CHANGELOG.md and project-status.md are reconciled.
The current screen table's invalid patch markers are repaired. Historical reports receive dated
corrections rather than having their earlier claims erased. In particular, the Option D document's
claim that infrastructure was already qualified conflicts with its own statement that containment
execution never ran; it cannot release O3.

The owner-reviewable bento proposal has explicit Wide 12-track spans (4/8, 8/4, 6/3/3), Standard
rows, Compact order, adaptive 4/3/2/1-column accent groups, all controls preserved, no CSS keyboard
reordering, 44px targets and a 320px-through-desktop/zoom acceptance matrix. Approval amends the
existing HFW arrangement; it does not silently follow from accepting accent repairs.

Remaining dispositions:

1. Review the supplied Dawn source candidate and approve its production artwork adoption.
2. Approve or decline the concrete SCR-SYS-002 bento amendment.
3. Resolve the preserved pilot/base contrast diagnostics without violating frozen-value constraints.
4. Restore the real linked-worktree Git metadata and bind the source manifest to an actual candidate.
   Reconcile `8e52247f` and inherited integration changes separately; this archive cannot prove them.
5. Establish the exact O3 containment/execution scope, recreate matching locked tooling, and run the
   authored feature/browser/quality checks against the exact candidate. Existing broad historical
   authorization language does not itself demonstrate containment.
6. Obtain independent acceptance and the separate O4 integration decision before master/push/tag work.

No production integration, master recovery action or broader redesign is claimed complete.
