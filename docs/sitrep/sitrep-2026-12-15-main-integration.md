# Main integration handoff · Trainer Desk v3.0.0

**Ready for Main review. Master publication BLOCKED. No merge or release.** [Draft PR 30](https://github.com/IzzatFirdaus/umamusume-laravel13/pull/30) contains one isolated [candidate commit](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/afe937a9ff2aaea634437ae0c38db82205775b34).

| Ref | Observed SHA |
|---|---|
| origin/master before and after | 770c5356c99347dac6133d7905f701291c0e84e8 |
| Source codex/cloud-4e9f4955 | 00baac198f54adb59ebe88cb9788f1e05f93c56f |
| codex/ui-integration-770c5356 | afe937a9ff2aaea634437ae0c38db82205775b34 |

Git fetch and ls-remote confirmed the source was 23 ahead, zero behind. GitHub's PR API independently confirmed the unchanged base and exact head. Main is the [sole integration writer](SITREP-FRONTEND-RESUME-HANDOFF-2026-12-09.md#L43), identity mvs_9e210f47efb64d10a8349b7c0ad4490c. This Cloud writer has no channel to act as that session. The PR is the coordination handoff. No Main acceptance is claimed.

The GitHub branch API returned protected=false and no applicable branch rules. [NativePHP Windows Build](../../.github/workflows/nativephp-windows.yml) is active. Its master push gates job runs composer install, which invokes artisan package:discover through [Composer](../../composer.json), and the fast gates. The private switch at line 58 only controls the later build. Acceptance subscribes to completion with conditions. Packaging targets a different PR base and release targets version tags or manual dispatch. **Main must reconcile the held bootstrap with the workflow owner before any master push**, re-fetch, recheck path scope and approve the exact candidate. No bypass, workflow edit or suppression. The development line remains codex/cloud-4e9f4955. Master did not move. Retain both histories and reconcile equivalent paths when Main publishes.

## Scope and independent review

- From 5dac823a take only TeamRoster and UnityCupEditor comments, Preflight and Result wording, TraineeProfile list semantics, Database/Sparks, Legacy/Builder and Veterans/Compare terminology. Exclude all other paths from that mixed commit. Catalog/Show, Skills/Show and SupportCards/Show would depend on provenance additions including snapshot_ref, confidence and source_timezone and risk exposing an unnormalized path. Their existing master pages remain.
- 71d33567 and f646063b guard canonical skill IDs and pending changes. 28a9c031, 0e1a8e60, 2d6a512c and 03521c69 supply regression and browser tooling. c3938b3e, 720b9424 and da163bb6 refine Preferences, picker and setup. b09d9874, e0e2f060, f6e3611c and 3e015868 cover career interactions, shared controls and responsive layout. 8071df7a, 79dbf0df, f47ab129 and 32cf20be cover Training, objectives, Deck recovery, navigation and scenario presentation.
- Historical reports and evidence at 42f00d19, d26e9ebe, f22d7cb7, f11b571e and 00baac19 stay on the [Cloud source](https://github.com/IzzatFirdaus/umamusume-laravel13/tree/00baac198f54adb59ebe88cb9788f1e05f93c56f/docs/sitrep). No server, database guard, migration, Composer, configuration, provider, workflow, release or lockfile change. package.json only registers tests.
- Independent contract review confirmed master's SkillsPlannerController coverage total/remaining and picker IDs, StoreRunSkillRequest skills.id validation, BuildTargetController IDs, TrainingRunController string card IDs, CockpitController Mood table, TrackblazerPanelBuilder reset and existing routes. No client pricing or predictions. Independent visual review found no new Preferences or setup regression and caught early capture of a radio tile and menu bounds. Added settled-state waits and repeated both checks. A separate reviewer checked loopback restrictions. Windows execution remains unverified.

## Verification

Node 24.22.3, npm 11.19.1, Playwright 1.63.0, Chromium 156.0.8078.79. Native 20/20, registered 5/5, strict Vue and TypeScript and Vite passed. Both builds ran 27 grid/Dashboard cases including boundary controls, 11 career, 4 boards, 2 Deck, 6 spot, 2 setup and 3 text cases. Provisioned build also ran 3 Preferences recovery cases. Axe checks remain partial for contrast. [Checkout](../audits/2026-12-15-main-ui/checkout.jsonl) · [clean export](../audits/2026-12-15-main-ui/export.jsonl) · [Training](../audits/2026-12-15-main-ui/training.png) · [Preferences](../audits/2026-12-15-main-ui/preferences.png) · [integrity](../audits/2026-12-15-main-ui/SHA256SUMS).

The same UI evaluator measured master 449 and source 453. c3938b3e introduced Preferences lengths 4rem, 0.5rem, 2.75rem and 0.75rem. da163bb6 added 41rem while the old 760px finding disappeared across the series. Tailwind spacing functions and a named wizard container token remove all five additions. Candidate 448, no baseline modification. The unresolved backdrop warning comes from a generated utility matching an example in the visual proposal. The browser fetched real hashed Daybreak and Midnight artwork during preview. No missing backdrop request in sampled runs.

## Lenovo Windows inspection without Laravel

Leave the operational checkout, server and shared output untouched. Use PowerShell from the intended repository. The first block inspects identity and fetches refs. A dirty tree is a stop for in-place synchronization. A separate archive uses committed files only.

```powershell
git remote get-url origin
git status --short --branch
git worktree list --porcelain
git fetch origin master codex/ui-integration-770c5356 codex/cloud-4e9f4955
if ($LASTEXITCODE) { throw 'Fetch failed' }
git ls-remote origin refs/heads/master refs/heads/codex/ui-integration-770c5356 refs/heads/codex/cloud-4e9f4955
$expected = 'afe937a9ff2aaea634437ae0c38db82205775b34'
if ((git rev-parse origin/codex/ui-integration-770c5356) -ne $expected) { throw 'Candidate moved' }
Get-Item public,public/build,node_modules -Force -ErrorAction SilentlyContinue | Select-Object FullName,Attributes,LinkType,Target
Get-NetTCPConnection -State Listen -LocalPort 8000 -ErrorAction SilentlyContinue | ForEach-Object {
    Get-CimInstance Win32_Process -Filter "ProcessId=$($_.OwningProcess)" | Select-Object ProcessId,ExecutablePath,CommandLine
}
```

Inspect process details locally. Do not post command lines containing private arguments. A listening process does not identify its working directory. The normal port remains held. Do not visit it, restart it, or assume its build belongs to this checkout.

```powershell
$lab = Join-Path $env:TEMP ("TrainerDesk-" + [guid]::NewGuid())
New-Item -ItemType Directory -Path $lab | Out-Null
git archive --format=tar --output="$lab.tar" $expected
if ($LASTEXITCODE) { throw 'Archive failed' }
tar.exe -xf "$lab.tar" -C $lab
if ($LASTEXITCODE) { throw 'Extraction failed' }
Set-Location -LiteralPath $lab
if ((Test-Path public/build) -or (Test-Path public/hot) -or (Test-Path node_modules)) { throw 'Unexpected existing output or dependencies' }
if ((Get-Item public).Attributes -band [IO.FileAttributes]::ReparsePoint) { throw 'Shared public directory' }
node --version
npm.cmd --version
npm.cmd ci
if ($LASTEXITCODE) { throw 'Install failed' }
npm.cmd run build
if ($LASTEXITCODE) { throw 'Build failed' }
Get-FileHash public/build/manifest.json -Algorithm SHA256
$m = Get-Content public/build/manifest.json -Raw | ConvertFrom-Json
$m.'resources/css/app.css'.file
$m.'resources/js/spa.ts'.file
$m.'resources/js/pages/Preferences/Edit.vue'.file
Write-Output $lab
node tools/frontend-preview.mjs
```

Use a supported Windows Node installation matching the Cloud versions where practical. No Composer installation, .env, Laravel or database needed. Open only the printed 127.0.0.1 URL with its dynamically assigned port. Select Preferences, Dashboard, Career/Cockpit, TrainingDetail, SkillsPlanner or a setup screen from the 58-page index. Each opens a new tab. Writes return 405. Some synthetic pages are intentionally sparse and application links may return 404. Do not enter real data.

| Reference build | Manifest SHA-256 | CSS |
|---|---|---|
| Private clean tracked export | c95964e6dbcee54200491b47417159922663e166e2c929cf0c466e5904365370 | app-CaCLrhZZ.css |
| Provisioned Cloud checkout | 96c93569a5e5ebb08d5bb2c69af5c3472648df71363345c26a3f0d085a27ee9f | app-CsJABaPe.css |

Both used spa-_z2_1z0r.js, spa-CAmJNW_z.css, Edit-DDiTNyr6.js, Cockpit-B6GT2b-T.js, TrainingDetail-Dxptkore.js, SkillsPlanner-hWffk2qB.js, Builder-Zvo1jDZe.js and ScenarioDetail-Dv_Rq3bq.js. Tailwind source discovery differs between checkouts, including local vendor and compiled view paths. The precise causes of every CSS difference are unisolated. Treat any mismatch as a diagnostic lead. Verify against the **local manifest and response bytes**. [Export HTTP receipt](../audits/2026-12-15-main-ui/export-preview.txt) · [provisioned HTTP receipt](../audits/2026-12-15-main-ui/checkout-preview.txt).

Open Preferences, disable cache in DevTools Network and reload. Check exact origin, document, JS, CSS and Edit response URLs. In that preview tab's console, hash the same-origin loaded paths with a fresh fetch.

```js
for (const {name} of performance.getEntriesByType('resource')) {
    const url = new URL(name)
    if (url.origin !== location.origin || !url.pathname.startsWith('/build/assets/')) continue
    const response = await fetch(url, {cache:'no-store'})
    const digest = await crypto.subtle.digest('SHA-256', await response.arrayBuffer())
    console.log(response.status, url.pathname, Array.from(new Uint8Array(digest), b => b.toString(16).padStart(2,'0')).join(''))
}
```

In another PowerShell at the printed lab path, compare with `Get-ChildItem public/build/assets -File | Get-FileHash -Algorithm SHA256`. Confirm the local manifest, preview index digest and served paths all agree. If stale, stop only this preview with Ctrl+C, close its tabs and repeat in a new private folder. Do not delete shared output, reset a tree or kill a port owner. For a visual rollback use another archive of the old ref with compatible lab tooling. No production rollback is needed. After a future Main publication, verify the new approved master SHA with git ls-remote, use a clean nonoperational master checkout and run `git fetch origin master` then `git merge --ff-only origin/master` only on that branch and only after checking the exact approved ref. Stop on divergence. Any published rollback belongs to Main through a reviewed revert.

## Next

P0 and S1 HOLD, #234 and #294 active. 35 requirements, 19 checkpoints, eight B1 cases, 0/8 witnessed. Decision D excluded. Nine-package adoption, support-card migration and case 8 amendment remain outside authority. No Windows operational refresh or release. Continue on the Cloud branch with synthetic completed Preflight, repeat refusal, interruption, stale selection and retry.
