# Early Local-Master Advancement Proposal — Documentation + NativePHP Tooling Only
<!-- PLAN-CONTRACT
plan: trainerdesk-early-advancement-docs-nativephp-2026-11-28
status: proposed
slices: —
superseded-by: —
amended-by: —
open: master advancement NOT authorised; Hold #234 active; owner authorisation required
-->

**Repository:** `D:\Projects\umamusume-laravel13`
**Prepared:** 2026-11-28 (Coordinator, V4 endgame)
**Base:** local `master` `cae5068e` (tree `29b15a41`, net-zero revert of `1eb09bae`; tree-identical to
`efc08ec3`), 17 ahead / 0 behind `origin/master` `fd9f3e2e`
**Rule:** nothing here authorises master advancement, hosted CI, provider activation, telemetry, tags or publication.

> **Docs correction (2026-11-28, #313 §3c).** The Coordinator original of this proposal (untracked in
> the primary checkout, preserved there unaltered as the historical artifact) said "five paths" in §1
> while listing 4+2=6 rows, and named base `efc08ec3`. This Docs copy corrects the header to **six
> paths** and records the new base `cae5068e`. Patch manifests are authoritative: six paths, zero
> overlap, zero forbidden paths. Fullstack regenerated the two scoped commits on `cae5068e` in #315
> (`352232ac` docs + `70828d45` ci/nativephp; combined 6 paths, +92/−23). Master is NOT advanced.

## 1. Scope (two patches, six paths, zero application code)

| Patch | SHA-256 | Paths | Insertions |
|---|---|---|---|
| `01-docs-research-ux.patch` | `6a2c7f0f93cb1e91af62bce5478f88998abdd7034a9c1327827388a8eab786bf` | `EXPERT-OPERATING-MODEL.md`, `KNOWN-ISSUES.md`, `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md`, `docs/sitrep/UIUX-REVISION-RECONCILIATION-2026-11-26.md` | 753 |
| `02-nativephp-environment.patch` | `05f0eca3873c0881fb23c88a0e9f8b397012c95222ec146b3e5a81dcb9c1ff46` | `.github/workflows/nativephp-windows.yml`, `tools/check-electron-env.php` | 190 |

Source report: `.scratch-uma/reconciliation-20261128/independent-handoff/RECONCILIATION-REPORT.md` (SHA-256 `6cfd861a…`); handoff `HANDOFF.txt`.

**Six allowlist blobs (exact, on regenerated tree `7ef3ebe1`):** `EXPERT-OPERATING-MODEL.md` `33e5392a`,
`KNOWN-ISSUES.md` `7e71a7d3`, `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` `051459bb`,
`docs/sitrep/UIUX-REVISION-RECONCILIATION-2026-11-26.md` `02a54472`, `tools/check-electron-env.php`
`6d2c0c41`, `.github/workflows/nativephp-windows.yml` `ddf1f23a`. `uniq -d = 0`; forbidden paths
(`app/`, `config/`, `routes/`, `database/`, `resources/`, `tests/`) = 0.

**Excluded:** `.env.browser-eval`, `tools/provision-browser-eval.ps1` (held, #294), all
`app/Services/Advisor/*` and `tests/Unit/Advisor/*` (disputed `5b9c5837`), `.tooling/*` (unrelated),
every `.scratch-uma/` / `.scratch/` artefact, both reverted Vue paths (`TeamOverview.vue`,
`TeamRoster.vue`).

## 2. No-application-regression evidence

`git apply --numstat` over both patches returns exactly the six paths above — no `app/`, `config/`,
`routes/`, `database/`, `resources/`, `tests/` or `docs/roadmap/` change. The independent private-index
application (patch-verification.json) produced trees differing from base only in those paths.
Documentation acceptance and tooling integration therefore carry no application runtime risk; release
qualification is unaffected and remains NOT QUALIFIED.

## 3. Dirty-checkout preservation (mandatory)

Primary checkout (do not touch, do not stage): `.github/workflows/nativephp-windows.yml`,
`.tooling/MAINTENANCE.md`, `.tooling/REVIEW-LOG.md`, `.tooling/code-exec-guard.mjs`,
`.tooling/hooks-preflight.mjs`, `.tooling/host-targets.json`, `.tooling/scripts/bootstrap-host.mjs`,
`project-status.md`, `tools/check-electron-env.php`, `tools/provision-browser-eval.ps1`; untracked
Advisor (6), `docs/EXPERT-OPERATING-MODEL.md`, `docs/HERMES_*`,
`docs/plan/LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md`, `docs/reconciliation-KI169-174-2026-11-28.md`,
`docs/research-scratch/*`, `tests/Unit/Advisor/*`, `tests/browser/backdrop-plates.spec.ts`.

Linked worktrees: `.worktrees/docs` (`3d59db3a`), `.worktrees/frontend` (`b1eedd38`),
`.worktrees/fullstack` (`5e3ad493`), `.worktrees/integ2` (`157af544` + 7 dirty paths incl.
containment/Advisor/Cockpit), `.worktrees/backend` (`4d769c40`). Stash `84d3a3eb` untouched.

Integration rule: apply the two patches in a **clean scoped worktree** created for the purpose, never
in the primary checkout and never by merging branch ancestry (`5b9c5837` is an ancestor of
`61b1eb9f`/`a2ab7e21` and must not arrive via ancestry).

## 4. Ordered steps

1. Docs review of the four-file documentation patch; adopt the status/advancement addendum through the
   Docs workflow; preserve competing copies (`ae02d895…` 51,258 B vs `73f59d4a…` 26,493 B).
2. Infrastructure review of the two-path NativePHP patch; Fullstack verifies effective tree and
   same-process child unset behaviour.
3. Fullstack applies both patches as **two separate scoped commits** on an approved parent, records
   commit/tree/blob hashes, confirms `git diff --stat` equals the table in §1.
4. Local gates on the resulting tree (no runtime provisioning).
5. Owner authorisation, then and only then, master advancement to the exact verified commit/tree.

## 5. Owner decisions still required

1. Symlink verification capability under host policy.
2. Operational `:8000` rebuild (timing).
3. Authorisation to advance local master to the exact verified commit/tree (step 5).
4. Any written stand-aside for residual R4 non-SQLite handling would need ratification — not requested here.

## 6. Preserved state

Hold #234; Hermes S1; eight permanent Experts; Task #12 CONDITIONAL; #42/#49 REJECTED; canonical
incident OPEN; release NOT QUALIFIED; disputed Advisor exclusion; cancelled preview assignment. Browser
provisioning and rendered acceptance held.