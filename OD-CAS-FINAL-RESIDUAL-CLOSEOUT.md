# OD-CAS — Final Residual Closeout Evidence

Candidate worktree: `.scratch-uma/worktrees/integration-od09`
Branch: `integration/od-integration-09-20261201`
Base master: `4936bb14` / tree `fcc3ca4d` (UNCHANGED, ancestor verified)

## 1. Corrective commit

| Field | Value |
|---|---|
| Commit | `fa97cd01335f7c0ccda51e8424deeec0ba87eaea` |
| Tree | `3d5acc0dbe5341a847d2318e6458a1a330095bc2` |
| Parent | `1a100cb441213f61984e31fc9fdbb58df1a4628a` |
| Files | 6 changed, 353 insertions, 67 deletions |

Scoped paths only:
- `app/Models/Preference.php`
- `app/Http/Middleware/HandleInertiaRequests.php`
- `app/Providers/AppServiceProvider.php`
- `tests/Feature/PreferenceAppearanceSnapshotTest.php`
- `tests/Feature/CopyDensityTest.php`
- `tests/browser/character-accent-appearance.spec.ts`

Untracked, uncommitted, unrelated: `OD-CAS-OPTION-D-RUNTIME-QUALIFICATION-REPORT.md` (pre-existing).

## 2. Request-lifecycle memoisation

Implementation (`Preference::appearanceSnapshot()`): memo keyed on the container's `request`
object identity (`$appearanceMemoOwner`), cleared by `put()` and `advanceRevision()`. Outside a
request (`app()->bound('request')` false) the owner is `null` and no memo is served across
process boundaries.

Four lifecycle cases added to `PreferenceAppearanceSnapshotTest.php`:

| Case | Assertion | Result |
|---|---|---|
| same-request reuse | first call = 3 queries, second call = 0 queries | PASS |
| distinct-request isolation | value written behind the writers is seen by request 2 | PASS |
| `put()` invalidation | new settings visible on next snapshot | PASS |
| `advanceRevision()` invalidation | `epoch-0` → `epoch-1` visible on next snapshot | PASS |

## 3. Inertia contract (structured assertions)

`assertInertia` replaces the JSON-regex over the response body:

- `app.characterAccent` = effective accent (`null` under EVA-01)
- `app.requestedCharacterAccent` = retained selection
- `app.preferencesRevision` = opaque revision (`epoch-0` until advanced)

Both the light case (`rice-shower`) and the EVA-01 case (`null` effective, `gold-ship` retained)
are asserted structurally.

## 4. Browser persistence + accent binding (authorised synthetic runtime)

Command (session-private, port 8174, never port 8000, never dev DB):

```
PLAYWRIGHT_PORT=8174 PLAYWRIGHT_SCRATCH_DB=.scratch-uma/sqlite/odcas-final-8174.sqlite \
  npx playwright test character-accent-appearance --reporter=list --timeout=90000
```

Result: **7 passed (35.1s), EXIT 0**.

Coverage now non-vacuous:
- served HTML (response body, pre-hydration) carries `data-character-accent="gold-ship"`
- EVA-01: served HTML carries `data-theme="eva01"` and no `data-character-accent`
- leaving EVA-01 restores `gold-ship` in served HTML
- each of the three accents applies `--color-brand-accent`, `--color-brand-accent-ink`,
  `--color-primary-action`, `--color-on-primary-action`; protected roles
  (`--color-brand-accent-soft` `#DCEBFC`, `--color-ring` `#2455C9`) must NOT change
- WCAG contrast `on-primary-action` vs `primary-action` ≥ 4.5:1 per accent (measured in-page)
- keyboard: focus + Space operates the radio
- 44px tile height
- forced-colours + reduced-motion: token still resolves

## 5. CopyDensityTest

`78ef0ea7` reworded "fuzzy-match any trainee" → "fuzzy-match any record". The assertion follows
the copy; the density invariant (one sentence, above the list, not per-card) is unchanged.

## 6. Static / build gates

| Gate | Command | Result |
|---|---|---|
| Pint (scoped) | `php vendor/laravel/pint/builds/pint --test <5 php files>` | passed, EXIT 0 |
| PHPStan | `vendor/bin/phpstan analyse <3 app files>` | `[OK] No errors`, EXIT 0 |
| Typecheck | `npm run typecheck` (vue-tsc + tsc) | EXIT 0 |
| Build | `npm run build` | EXIT 0, 986 modules, `app-BM7H3NfF.css` 103.44 kB |

## 7. Targeted regression

`php artisan test --compact` on the five preference/copy tests: **62 passed, 746 assertions, EXIT 0**.

## 8. Full suite (settled tree only)

```
cd .scratch-uma/worktrees/integration-od09
git rev-parse HEAD   # fa97cd01335f7c0ccda51e8424deeec0ba87eaea
php artisan test --compact
```

Result: **3050 passed, 7 skipped, 42284 assertions, duration 612.07s, EXIT 0**.

Skipped cases (all 7 enumerated from a scoped re-run of the skipping suite; no second full-suite
execution was launched):

| Suite | Count | Skip reason |
|---|---|---|
| `Tests\Feature\SkillAutomationTest` | 7 | `.agents/skills.json` is excluded by `.gitignore:49`; KI-24b. Unrelated to OD-CAS. |

No OD-CAS test is skipped. The four lifecycle cases and both Inertia contract cases ran.

## 9. Excluded evidence

Two malformed `cd /d` invocations from earlier in the session are not test evidence and are not
counted anywhere above.

The earlier run `proc_f2610a8d337e` (3045 passed, 7 skipped, 42236 assertions, EXIT 0) is recorded
but NOT relied on for qualification: `app/Models/Preference.php` was modified mid-run
(mtime 18:19:22 vs run start ~17:47), so it did not test a settled tree. The §8 run on committed
`fa97cd01` with a clean `git status` supersedes it.

One duplicate full-suite invocation was started and killed before it consumed test time; it
contributed no evidence and is not counted.

## 10. Working-tree state at close

```
$ git status --porcelain
?? OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md
?? OD-CAS-OPTION-D-RUNTIME-QUALIFICATION-REPORT.md
```

Tracked files CLEAN at `fa97cd01`. Both untracked files are reports, not test inputs.
`public/build/` is gitignored (`.gitignore:8`) — the rebuilt assets do not appear as changes.

## 11. Qualification statement

Pest suite green, browser spec green, static gates green, build green. This is **NOT** a release
qualification: gate #294, Hold #234, P0/S1/V2.7 remain in force; master `4936bb14` is unadvanced;
no publication occurred.



## Dated correction: 2026-12-03 source repair

This report is preserved as historical evidence. Its commit identities, pass counts, infrastructure
claims and gate language have not been re-established for the owner-supplied archive candidate.
The archive has source files and a Windows worktree pointer, not the common Git object store; it does
not prove HEAD, tree, ancestry or closure of the disputed `8e52247f` master incident.

The new repair implements ten-accent/Dawn source work, strict raw JSON validation, a separate sparse
contract, transactional preservation and coherent response/receipt handling. An 11-case isolated
frontend suite and static source checks were run without launching Laravel. Pest/PHPUnit,
Playwright, migrations, Larastan/application bootstrap and operational application writes were NOT
RUN. Imported static passes do not qualify the new candidate. Token census and UI lint are not
contrast or rendered accessibility evidence.

In the Option D report specifically, section 4 says containment execution was NOT RUN while section
10 calls the infrastructure already qualified. The latter claim cannot establish containment or
release O3. The exact candidate, database, port/process identity, execution boundary and applicable
authority still need qualification. A single broad gate-lift phrase is not a substitute for those
conditions. O4, independent acceptance, artwork production adoption and the bento amendment retain
their separate dispositions.

Current results and the protected contrast diagnostics are recorded in
[the 2026-12-03 source handoff](docs/sitrep/2026-12-03-appearance-source-repair.md).
