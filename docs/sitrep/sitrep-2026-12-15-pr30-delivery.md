# Trainer Desk · PR 30 integration and frontend delivery · 2026-12-15

**Merged on GitHub. Windows delivery pending. Release on HOLD.** This receipt records an independent recheck after the merges. The Cloud task found both changes already integrated. No duplicate merge or workflow dispatch was required.

## Integration history

- The old tracking reference and local work branch were at `770c5356c99347dac6133d7905f701291c0e84e8`. Live master was already at `9520fc7a0d02e20fa69430c6f3f5068e8c5cd277` on first inspection and remained there at final verification. Git and GitHub agree on tree `3a055a5a0501d328822df446b5ee94d526a49a26`.
- [PR 30](https://github.com/IzzatFirdaus/umamusume-laravel13/pull/30) merged at 12:36:15 UTC in [fdf0a4dac15439d7fee327c1288d5aeeb9ade07b](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/fdf0a4dac15439d7fee327c1288d5aeeb9ade07b). The original 38 paths at `afe937a9ff2aaea634437ae0c38db82205775b34` became 41 at `58189c50817f63a98c305808927888237592e588`. Its head tree matches the merge tree `d3a6179b1662e6040e25d0d973f9b26c49bec331`.
- Accepted scope includes Preferences, mobile navigation, shared styles and controls, setup, Career Cockpit, Training, events, skill identity, planner interactions, Deck recovery, regression checks and the isolated lab. Final corrections included roadmap citations, test commentary and formatting. The Boost exclusions still resolve to the same classes and the PHP test changed quote style only.
- [PR 31](https://github.com/IzzatFirdaus/umamusume-laravel13/pull/31) merged at 12:41:13 UTC in [9520fc7a0d02e20fa69430c6f3f5068e8c5cd277](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/9520fc7a0d02e20fa69430c6f3f5068e8c5cd277). Its tree matches `73ca7ed3835d13a199929116ce9a6fefc993696b`. Deck actions stay in flow so focused slots remain visible.
- No application PHP, routes, database migration, database safety policy, workflow, Composer or lockfile adoption. The three detail pages depending on new provenance fields remain excluded. Both PRs had zero inline threads. The PR descriptions record prior nonauthoring clearances. Copilot reported quota exhaustion on both, so its comments confer no approval.
- The [handoff](https://github.com/IzzatFirdaus/umamusume-laravel13/blob/8cd7ec1bf550ddae8790bbea1cba7c0c75d82d46/docs/sitrep/sitrep-2026-12-15-main-integration.md) and [continuation](https://github.com/IzzatFirdaus/umamusume-laravel13/blob/3e7e2f9a7895d7562ed89ecf63c53302cced12a7/docs/sitrep/sitrep-2026-12-15-workflows.md) remain separate. The continuing codex/cloud-4e9f4955 tip was `3e7e2f9a7895d7562ed89ecf63c53302cced12a7`. Review the Pro Shop and Preflight recovery, calendar duplicate prevention, comparison and deletion safeguards and zoom fixes separately against current master. Include their harness changes and repeat the interrupted-write controls. No whole-branch integration.

## Git and independent review

The Windows lock error reported the reference already at the live Cloud branch tip while a fetch expected its previous value. That fits competing updates. Cloud had only one registered worktree and a master-only fetch refspec. Normal `git fetch --all` succeeded repeatedly. Explicit non-forced fetches populated both Codex tracking refs without changing the refspec. All 40 pre-existing local status entries remained intact, with an empty index diff. No metadata repair. The Windows common directory, processes, editor auto-fetch, worktrees, checkout and port owner were inaccessible. No inference of local repair.

Independent Cloud reviewers examined the merged source. The safety reviewer verified the public repository conditions and identified that Composer runs before explicit environment preparation. Deterministic isolation before bootstrap remains a hardening opportunity. The frontend reviewer confirmed canonical picker IDs and pending guards. Follow up on inherited risks in Support/Builder.vue lines 154–184 and 347–351 and TrainingRunController.php lines 347–390. Check level and ownership after pagination or replacement and explicit clearing of stored slots. SkillsPlanner.vue lines 143–211 and SkillsPlannerController.php lines 331–348 distinguish priority coverage from all checked purchases. Verify the quote scope before changing copy or server contracts. Check rapid picker refocus after the blur timer. These are source findings awaiting runtime reproduction.

## Hosted CI

The owner authorised normal merge-triggered disposable GitHub-hosted gates including Composer installation and package discovery, subject to independent safety checks. Public visibility, hosted Windows job metadata, read-only repository permissions and the workflow conditions separate this scope from packaging. The final job log confirms package discovery. The workflow does not explicitly pin memory SQLite before that step. No protected owner resources were supplied by this task. The separate manual packaging workflow was not invoked.

| Merge | Build workflow | Completion workflow |
| --- | --- | --- |
| PR 30 | [Success](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/49541433015) | [Success](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/49541956253) |
| PR 31 | [Success](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/49542319209) | [Success](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/49543000500) |

All four fast jobs passed. Both installer jobs, packaged executable tests and qualification jobs were skipped. Job 152536878956 reported zero PHPStan errors, zero invalid closing fences and 706 dead citations. Composer reported 25 advisories affecting seven packages. The advisory-only fast gate does not dispose of release security.

## Fresh frontend evidence

Linux, Node 24.22.3, npm 11.19.1, PHP 8.4.27, Playwright 1.63.0 and Chromium 156.0.8078.79. Private export of the master frontend and verification inputs. No shared build, hot file, Laravel application or database. The initial export lacked PHP parity dependencies and test utilities. Restoring the matching normalizer, 161 locked Composer package versions and tests/utils resolved those harness errors. Vite ran before vendor was added. Tailwind scans additional files when vendor or compiled views are present, so bind each build to its own manifest.

| Check | Observed result |
| --- | --- |
| node --test tests/Unit/*.test.mjs | 20 passed, zero skipped |
| npm run test:mjs | 5 passed, zero skipped. The standalone skill-search-key evaluator is outside this subset |
| npm run test:ime | 9 passed |
| npm run typecheck / npm run build | Both passed |
| npm run lint:ui | Exit zero with 448 findings |
| Pinned doc_census.dead_links / adr-check.py | 706 of 708 maximum across 651 tracked Markdown files. Zero ADR findings |
| node tools/frontend-lab.mjs | 27 grid and Dashboard cases. Separate --boundary run with 20 probes |
| --deck-focus / --deck | 18 controls each at 320, 390, 768 and 1440 px. Two interrupted Deck cases |
| --career / --spot / --journey / --recovery / --boards / --text | 11 / 6 / 2 / 3 / 4 / 3 synthetic cases passed |

Manifest SHA-256 `1ac46864fafd9a8c8379582732c2a461ad4b0970bcaf413bff5f4d4819e0cd96`. Resolved all 123 entries, import links and 125 distinct files. Assets include app-D5TfT2Ql.css, spa-CAmJNW_z.css, spa-DU37fI9w.js, Edit-B7Ah4zSt.js, Cockpit-CZk6bDf5.js, TrainingDetail-DlOR8M9j.js, SkillsPlanner-yERmCz08.js and Builder-XpEumijm.js.

A fresh Chromium context with service workers blocked loaded the read-only loopback preview. All 40 unique observed build response bodies matched local SHA-256 values. Zero observed HTTP errors, console errors, page exceptions or horizontal viewport overflow. Screenshot review covered Dashboard, Cockpit, Skills Planner and Deck at 1440, setup and Training at 390 and Preferences at 1440 Standard light, 1920 Wide dark and 390 Compact eva01. The local nine-view contact sheet hashes to `a85d67812fd924a5ff687c425aee5a9694d1f8ef3bf2de9b1ccf7c7d6973f434`. Synthetic props cannot establish persistence, actual Windows rendering or port 8000 freshness.

## Lenovo handoff

The Windows Main operator should coordinate a single fetch with VS Code and other agents. Inspect Git output for overlapping auto-fetch. Run the following in the intended Windows master checkout. Stop on an unexpected path, change, branch, upstream, active writer, divergence or newer remote until reconciled.

```powershell
git status -sb --untracked-files=all
git branch -vv
git worktree list --porcelain
git rev-parse --show-toplevel --git-common-dir
git fetch --all
if ($LASTEXITCODE) { throw 'Inspect competing fetches before retrying' }
git rev-parse origin/codex/cloud-4e9f4955
git ls-remote origin refs/heads/codex/cloud-4e9f4955 refs/heads/master
Get-NetTCPConnection -LocalPort 8000 -State Listen -ErrorAction SilentlyContinue |
    Select-Object LocalAddress, OwningProcess
Get-Item public,public/build,public/hot,node_modules -Force -ErrorAction SilentlyContinue |
    Select-Object FullName,Attributes,LinkType,Target
```

Verify the serving checkout independently. Never replace shared or linked output. After confirming clean exclusive ownership and matching upstream, fast-forward only.

```powershell
$expected = '9520fc7a0d02e20fa69430c6f3f5068e8c5cd277'
if ((git branch --show-current) -ne 'master' -or (git status --porcelain) -or $LASTEXITCODE) { throw 'Check branch and changes' }
if ((git rev-parse --abbrev-ref '@{u}') -ne 'origin/master' -or (git rev-parse origin/master) -ne $expected) { throw 'Reconcile upstream' }
git merge --ff-only $expected
if ($LASTEXITCODE -or (git rev-parse HEAD) -ne $expected) { throw 'Verify master before continuing' }
```

The private preview can also run from a repository containing the verified commit without switching its branch. Use a fresh private directory, then open only the printed loopback URL.

```powershell
$expected = '9520fc7a0d02e20fa69430c6f3f5068e8c5cd277'
$lab = Join-Path $env:TEMP ('trainer-ui-' + [guid]::NewGuid())
New-Item -ItemType Directory -Path $lab -ErrorAction Stop | Out-Null
git archive --format=tar --output="$lab.tar" $expected resources tools package.json package-lock.json vite.config.js tsconfig.json tsconfig.vue.json
if ($LASTEXITCODE) { throw 'Export failed' }
tar.exe -xf "$lab.tar" -C $lab
if ($LASTEXITCODE) { throw 'Extraction failed' }
Set-Location -LiteralPath $lab
npm.cmd ci
if ($LASTEXITCODE) { throw 'Install failed' }
npm.cmd run build
if ($LASTEXITCODE) { throw 'Build failed' }
Get-FileHash public/build/manifest.json -Algorithm SHA256
node tools/frontend-preview.mjs
```

For actual port 8000, require a named Gate 294 clearance for that checkout, verified disposable runtime and approved read-only journeys. Confirm the listener, effective document root, build directory and any Vite hot marker before refreshing. A hot marker can cause the Blade Vite directive to use a dev server instead of the manifest. Preserve it and coordinate with its owner. With browser caching disabled, capture the document, JS and CSS response URLs and compare their bytes with the effective build. Return the exact commit, manifest hash, loaded asset hashes, viewport, theme, screenshots and any errors. No operational restart, account, scheduler or data change is authorised by this receipt.

P0, Slice 1, Hold 234 and Gate 294 remain active. Decision D remains excluded. Preserve the 35 PRD requirements, 19 release checkpoints and eight B1 cases. B1 case 8, witnessing, migrations, package adoption, Lenovo packaging, freeze and publication remain separate decisions.
