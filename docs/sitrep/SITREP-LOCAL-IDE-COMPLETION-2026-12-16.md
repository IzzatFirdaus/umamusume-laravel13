# Local IDE completion SITREP 2026-12-16 (supersedes the 2026-12-16 local-dev SITREP as the session record)

Correction note 2026-12-16 (after independent review of commit `c7ed8921`): the "no further work"
conclusion was not accepted and the mixed Composer configuration had not been measured. That work
is recorded in `SITREP-LOCAL-IDE-COMPLETION-DELTA-2026-12-16.md`; this file keeps the original
session content unchanged below the note, with its claims marked where the delta corrected them.

Branch `nativephp/local-dev-20261216`. Checkpoint confirmed unchanged at session start:
`bdc2b824` (tree `e5efa88c`), origin master `9520fc7a`, master-candidate `581cef3a`,
roadmap `7a236890` (tree `997e3ac9`). Roadmap worktree clean and matching origin.
Seventeen stashes and all worktrees preserved. Holds unchanged:
PARTIAL - HOLD - DO NOT INTEGRATE - NOT RELEASE QUALIFIED.

## Composer comparison (Priority 1)

Full record: `SITREP-COMPOSER-COMPARISON-2026-12-16.md` (commit `66d365e6`). Summary:
A baseline strict exit 1 (four warnings); B caret and C tilde both reach strict exit 0 after a real
`update --lock` that changed no package identity (82/79 packages, same source/dist refs).
Recommended B, or the mixed `^3.5` / `^2.10.2` / `~2.3.0` / `~1.2.0`. CommonMark 2.10.2 is exposed
to three open advisories; all constraints above still admit only the 2.10 series fix. No repository
manifest or lockfile was modified.

## NativePHP / Windows (Priority 2, 3)

Electron startup limitation, evidence-bounded classification:
- Not the launcher, the plugin, the binary or the dependency graph: Electron 40.10.2 executes
  (`--version` with `--no-sandbox`), the main script loads, the dev PHP/Laravel half runs
  (`database/nativephp.sqlite`, 37 tables, 88 migrations; protected database untouched).
- A minimal `app.whenReady()` probe (no NativePHP, no Trainer Desk code) never reaches ready and
  exits 139, with `--no-sandbox`, GPU-disabled, software-rendering and single-process variants alike,
  and Electron's own `default_app` fails too. Without `--no-sandbox` the binary exits 3 immediately.
- Classification: process-level GUI initialisation failure observed in this session's environment.
  The underlying cause is NOT established; the agent environment is a plausible but unproven factor.
  No debugger or crash dump was captured. Sandbox helper exit code 3 suggests helper spawning is
  restricted here, which remains a hypothesis.
- Not established by this: Windows desktop compatibility in an ordinary interactive session.
  Needs the owner's desktop execution.

Launcher review (correction `436d647c` supersedes `27c6694e`): the incomplete-Electron diagnostic now
classifies missing, empty or whitespace-only `path.txt`, a missing executable and a path escaping
`dist`, is null-safe, and points to an authorised `npm ci` repair instead of suggesting directory
removal. Six fixture states exercised correctly. Existing behaviour kept: root discovery,
in-process `ELECTRON_RUN_AS_NODE` removal, plugin compilation, PHP 8.5 x64 and Node 24+ checks,
exit propagation, `finally` working-directory restore.

Packaging readiness (source-level): version propagates from `NATIVEPHP_APP_VERSION` (build script
sets 3.0.0; scaffold package.json 0.1.0 is the copied skeleton, not the app version); target
win x64 with the php-bin 8.5 zip present locally; NSIS per-user, directory choosable,
`deleteAppDataOnUninstall` false by default; signing only via environment, none present;
`app-update.yml` is emitted even without publishing (recorded); updater disabled by the build
script. Unverified remain: installer identity, packaged acceptance, signing, containment (E1).

## KI-174 (Priority 4)

- Existing records recovered: pre-fix failure receipts (`journeys-7be801cf.jsonl`
  retry-performance exit 1, "lost retry focus"), a post-fix screenshot with source inspection at
  `9d92b20d`, and zoom records. No recovered record contains a post-fix replay with command
  exits or focus assertions; earlier manifests do not transfer.
- The existing lab already replays focus retention, cancellation, stale-response rejection and
  recovery (`tools/frontend-rescue.mjs` `retryPerformance`, `startPerformanceLoad`).
- A scratch-only extension covering pointer retry, disconnected Retry, failed retry, repeated
  attempts, unmount during pending recovery and keyboard access was rewritten with explicit
  per-scenario contracts and syntax-checked:
  `.scratch-uma/nativephp-20261216/ki174-replay/retry-edge-cases.mjs`. NOT EXECUTED; browser
  execution is not authorised in this assignment.
- Disposition: IMPLEMENTATION PRESENT, SOURCE CONFIRMED, EXECUTION ACCEPTANCE UNVERIFIED.

## Cloud / local compatibility (Priority 7)

Source-level review of `9520fc7a..7a236890` against the local commits. Path intersection between
the branches is empty (local unique paths: `README.md`, `tools/native-dev.ps1`, three sitreps).

| Area | Cloud implementation | Local implementation | Assessment |
| --- | --- | --- | --- |
| Tailwind sources (`resources/css/app.css`) | `source(none)` + explicit globs `../**/*.{ts,blade.php,js,vue}` and pagination views | none | Source-compatible: `resources/views` (app shell, 404/419/500) use utility classes and are covered by the blade glob |
| `package.json` | adds `tests/Unit/appearance-state.test.mjs` to `test:mjs` | none | Source-compatible |
| `routes/web.php` | adds `runs.skills.quote` GET | none | Source-compatible |
| `config/imported_run_evidence.php` | +12 lines | none | Source-compatible (no local consumer change) |
| SQLite target / NativePHP bootstrap / secret middleware | not touched | not touching app code | No conflict observed |
| README | Cloud branch owns no README change; local adds a NativePHP dev section | README.md | Merge-clean (local-only) |

Runtime verification required: a desktop launch on the Cloud candidate (Electron asset loading of
the rebuilt CSS) - E1 authority. No trial integration was performed.

## Selective adoption inventory for Main

| Commit | Purpose | Paths | Depends on | Verification |
| --- | --- | --- | --- | --- |
| `d510127a` | IDE-independent launcher + README | `tools/native-dev.ps1`, `README.md` | none | `-CheckOnly` pass; full launch blocked |
| `1d1fa49e` | compile Electron plugin before `native:run` | `tools/native-dev.ps1` | `d510127a` | root cause reproduced |
| `5b2fb047` | NativePHP local dev SITREP | docs only | none | none needed |
| `bdc2b824` | four-constraint proposal | docs only | none | superseded below |
| `66d365e6` | B/C comparison + recommendation | docs only | `bdc2b824` | scratch validation |
| `27c6694e` | incomplete-Electron warning | `tools/native-dev.ps1` | `d510127a` | parse + `-CheckOnly` |
| (this commit) | local completion SITREP | docs only | all | none |

Recommended order: `d510127a`, `1d1fa49e`, `27c6694e` (one file), then the docs commits.

## Owner decision register

| Decision | Recommendation | Evidence | Risk | Permission required | If deferred |
| --- | --- | --- | --- | --- | --- |
| Composer constraints | Adopt B (caret) or mixed | comparison record | Low | Manifest change + lock refresh | Strict validation stays red; CommonMark exposure stays |
| Lock metadata refresh | Only after a manifest change | real refresh changed no identity | Low | Separate approval | Composer rewrites metadata unpredictably on next update |
| Interactive NativePHP launch | Run `pwsh -NoProfile -File tools/native-dev.ps1` from the desktop | Electron GUI blocked in agent session | Low | Owner execution on desktop | LD-03..LD-13 stay blocked |
| KI-174 replay | Execute the lab replay after browser clearance | records above | Low | Browser execution permission | Execution acceptance stays unverified |
| Appearance stripes A/B/C | Owner chooses | 711/713 record | Visual | Owner decision | Unchanged |
| Nine-package adoption | Separate decision | audit (48 advisories) | Medium | Owner approval | Unchanged |

## Next executable actions

1. mcode now: none beyond this record (browser and runtime execution not authorised).
2. Owner: desktop launch of the launcher; Composer decisions; browser clearance for the KI-174 replay.
3. Cloud: continues roadmap work on `codex/roadmap-workflows-20261215` (no handoff required beyond
   this record; Tailwind source change is the one item worth noting).
4. Main: selective adoption per the inventory above; integration unchanged.
5. E1: packaged acceptance remains blocked on private-build and disposable-environment authority.
