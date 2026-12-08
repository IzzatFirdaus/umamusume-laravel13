# TrainerDesk — Local-Master Advancement Proposal (Backend containment candidate)
<!-- PLAN-CONTRACT
plan: trainerdesk-local-master-advancement-2026-11-28
status: proposed
slices: —
superseded-by: —
amended-by: —
open: master advancement NOT authorised; Hold #234 active; owner approval required at step 7
-->

**Repository:** `D:\Projects\umamusume-laravel13`
**Prepared:** 2026-11-28 (Coordinator, V4 endgame)
**Authority:** owner decision of 2026-11-28 (scoped checkpoint under #159–160; `environment()` private approved; no waiver of provenance, sidecar, destination-ownership or non-SQLite-content controls)
**Rule:** nothing in this proposal authorises master advancement, hosted CI, provider activation, telemetry transmission, tags or publication.

---

## 1. Identity of the change set (exact)

| Item | Value |
|---|---|
| Source worktree | `.worktrees/backend`, branch `backend` |
| Backend HEAD | `ad52b861` (`test(database-safety): cover triple/quad-slash file: URIs against canonical`) |
| Base for integration | local `master` = `efc08ec3` (16 ahead / 0 behind `origin/master` = `fd9f3e2e`) |
| Files | 4, unstaged, `+318 / −46` |
| `app/Services/DatabaseSafety/DatabaseGuard.php` | working-tree SHA-256 `2ed441b3…`, blob `b0352c9e` |
| `config/database-safety.php` | `74264b57…`, blob `47bbad62` (identical to `157af544`) |
| `tools/agent-run.php` | `64da8361…`, blob `99a2969d` |
| `tests/Feature/AgentSessionIsolationTest.php` | `80ace74b…`, blob `cbd62831` (identical to `157af544`) |
| Excluded | `5b9c5837` (not an ancestor), stash `84d3a3eb` (parents `efc08ec3` + `25688bab`, tree `825f8121`) |
| Supersedes | `157af544` (tree `02add5dc`) for containment scope only |

Final commit/tree are **not yet fixed**: they are computed at step 7 from the frozen blobs. Method: `git rev-parse <new-commit>^{tree}` and `git ls-tree -r <new-commit>` recorded in the sitrep; no hash is asserted in advance.

## 2. Effective changes

1. `DatabaseGuard::assertSyntheticFixtureSource()` — fail-closed source validation: present, absolute, synthetic-scoped, non-canonical (inode/device aware), `is_file()`, `is_readable()`.
2. `DatabaseGuard::sameFile()` — `stat()` inode + device comparison in addition to realpath normalisation; closes the hard-link alias gap left open by `157af544`.
3. `DatabaseGuard::environment()` — **private** (owner-approved); no external caller; `tools/agent-run.php` uses `envString()`.
4. `tools/agent-run.php` — `envString()` (`getenv()` `false` → `null`), session key `substr(marker,0,8)` or `pid-<pid>-<uniqid>`, provenance sidecar `sessionOwnsScratch()` / `writeProvenance()`, `is_link()` sidecar rejection, no canonical fallback.
5. `config/database-safety.php` — `synthetic_fixture_source` key.
6. `tests/Feature/AgentSessionIsolationTest.php` — negative controls for absent and canonical sources; synthetic fixtures written under `.scratch-uma/synthetic`.

## 3. Regression evidence (executed, not asserted)

| Run | Scope | Result |
|---|---|---|
| Coordinator, disposable copy | 4 containment test files | 70 passed / 153 assertions, exit 0, 77.65 s |
| Coordinator guard probe (no PDO, no launcher) | 9 source classes | absent/relative/outside/canonical/`file:`-URI/directory **REFUSED**; hard link to canonical **REFUSED**; authorised synthetic **ACCEPTED** |
| Backend #286/#287 | `AgentSessionIsolationTest`, `DatabaseSafetyTest` | 9/9 (26 assertions), 64/64 (141 assertions), Pint pass, `php -l` clean |
| Fullstack #282 (predecessor `157af544`) | 4 files | 80 passed / 529 assertions, Pint 6/6, Larastan 1 pre-existing error |

Copy integrity: copy DB stand-in 409,600 B, SHA-256 `f3c5b985…` (canonical 5,292,032 B never opened).

## 4. Data-safety controls and required fail-closed evidence

| Control | Requirement | Status |
|---|---|---|
| Canonical identity | hardcoded `database_path('database.sqlite')`, no env override | satisfied (`config/database-safety.php:67`) |
| Synthetic provenance | independently constructed source, not path-scope alone | implemented; **explicit fail-closed probe evidence still required** |
| Sidecar substitution | `is_link()` rejection | implemented; **probe evidence required** |
| Destination ownership | provenance sidecar required for reuse; `SELECT 1` is not proof | implemented; **refusal evidence required** |
| Non-SQLite content | safe handling, no waiver | **NOT fail-closed today** — a syntactically valid non-SQLite file in scope is accepted; content check or owner-ratified stand-aside required |
| Hard-link alias | inode/device identity | satisfied (REFUSED, verified) |
| Symlink creation | host policy blocks creation | recorded gap, not a waiver |

Final containment acceptance is blocked until the four "required" rows carry executed evidence in a sitrep.

## 5. Preservation of unrelated work (must survive the advance)

- Main checkout dirty: `.tooling/MAINTENANCE.md`, `.tooling/REVIEW-LOG.md`, `.tooling/code-exec-guard.mjs`, `.tooling/hooks-preflight.mjs`, `.tooling/host-targets.json`, `.tooling/scripts/bootstrap-host.mjs`, `project-status.md`, `tools/check-electron-env.php`, `tools/provision-browser-eval.ps1`.
- Main checkout untracked: 6 `app/Services/Advisor/*` provider files, `docs/EXPERT-OPERATING-MODEL.md`, `docs/HERMES_TERMINAL_RESPONSE.md`, `docs/HERMES_UNRESOLVED-CORRECTIONS.txt`, `docs/reconciliation-KI169-174-2026-11-28.md`, `docs/research-scratch/*` evidence matrices, `.scratch-uma/`.
- Backend worktree untracked: `project-status.md`, `test_out.txt`, `test_run_output.txt`.
- Other worktrees: `.worktrees/docs` (`8b42eb96`, dirty `KNOWN-ISSUES.md`), `.worktrees/frontend` (`b1eedd38`, 3 files +40/−18), `.worktrees/fullstack` (`5e3ad493`, dirty `project-status.md`), `.worktrees/integ2` (`71ab905d`, 2 dirty test files).
- Rule: integration touches only the 4 containment paths; no stash mutation, no rebase of peer work, no `reset --hard`.

## 6. Ordered steps (each with an evidence artefact)

1. **Freeze** — Backend commits the 4 blobs in `.worktrees/backend` (scoped checkpoint, #159–160). Evidence: commit id, `git ls-tree -r` hashes, `git status` clean for those paths.
2. **Independent acceptance** — Coordinator/auditor re-runs the 4-file suite and the guard probe against the frozen commit in a fresh disposable copy. Evidence: probe transcript + pest summary.
3. **Integration successor update** — Fullstack creates the successor on `integration-successor` (parent `71ab905d`), containment-only, `5b9c5837` excluded, stash untouched. Evidence: new commit id, tree, `merge-base --is-ancestor` checks.
4. **Provisioning correction integration** — Infrastructure's `tools/check-electron-env.php` + `.github/workflows/nativephp-windows.yml` + `.env.browser-eval` + `tools/provision-browser-eval.ps1` corrections integrated in Infrastructure scope, not master. Evidence: blob hashes, 3 guard controls, port-8001 identity record.
5. **Rendered acceptance** — Frontend `b1eedd38` + UX rendered walk on the session-private runtime (port 8001, synthetic DB only). Evidence: exact identity, screenshots, overflow/axe results.
6. **Gates** — local §9 gates on the successor tree; PHPStan/Larastan run in an authorised environment (Fullstack owns the `CockpitController` diagnostic). Evidence: gate log.
7. **Advancement proposal → owner** — record final commit/tree, effective diff, evidence index; owner authorises or refuses. **No advancement before that authorisation.**

## 7. Operational asset rebuild procedure (after advancement, owner-gated)

1. `npm run build` (Vite) → regenerate `public/build/manifest.json` + hashed assets.
2. `php artisan optimize:clear` then `php artisan config:cache` only if the operator wants cached config (the guard reads config at boot; cached config must include `database-safety.synthetic_fixture_source`).
3. Restart the local scheduler only on owner instruction (pid-file ownership, `storage/scheduler.pid`).
4. Do **not** touch `database/database.sqlite`; canonical DB remains closed.
5. Record new `manifest.json` hash and asset count in the sitrep.

## 8. Non-authorisations and preserved state

Hold #234 active until explicit subsequent owner approval. Task #12 CONDITIONAL; messages #42/#49 REJECTED; canonical database incident OPEN; release NOT QUALIFIED; Hermes S1; eight permanent Experts; disputed Advisor exclusions; consolidated preview assignment rescinded. No genuine database access, no operational `:8000` rebuild, no master advancement, no hosted CI, no provider activation, no telemetry transmission, no tags, no publication.

## 9. Open owner decisions

1. Non-SQLite fixture content: implement content validation (fail-closed) or ratify a written stand-aside.
2. PHPStan correction ownership for the pre-existing `CockpitController.php:952` diagnostic (assigned to Fullstack; environment access needed).
3. Whether NativePHP packaging / packaged-executable acceptance and telemetry privacy-quota-cost monitoring gate release (retained as distribution/provider qualification, not ordinary local integration).
4. Master advancement authorisation (step 7) — not granted by this proposal.