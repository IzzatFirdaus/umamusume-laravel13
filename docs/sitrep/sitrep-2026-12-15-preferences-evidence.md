# Trainer Desk v3.0.0 · Preferences evidence and frontend inventory · 2026-12-15

**PARTIAL — HOLD — NOT RELEASE QUALIFIED.** No UI change or visual acceptance. The GitHub connection recovered. Cloud reported a running machine but the task executor failed its configuration capability query and rejected even a working-directory probe. No desktop browser control was exposed. No local checkout, build, live assets, screenshot or Windows filesystem was examined.

## Identity and scope

GitHub ref `codex/cloud-4e9f4955` verified at `42f00d19ed71e24a93f97187a05e1d647e023c54`, tree `0fd4087ad64b04cb2c7cf02a16cafdd56e831196`. Verified first parents back through f646063b (tree d5b04efe4434f6c47031b2d2329dfaf7f9bc9739), 71d33567 and 5dac823a to 770c5356c99347dac6133d7905f701291c0e84e8. See [previous checkpoint](sitrep-2026-12-15-codex-cloud-4e9f4955.md). Diagnostic [28a9c031](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/28a9c03126bf4e1855e820476b6186da42444cc6) adds only tools/preferences-evidence.mjs and tests/Unit/preferences-evidence.test.mjs. GitHub comparison and file read-back verified. No dependency, D-2, CSS, persistence or revision changes.

M4 source inventory, M2 source triage for SCR-SYS-002 with SCR-CAR-001 as reference, M1 offline evaluator. M3 journeys WF-001 through WF-007 remain unexercised. No claim of complete framework, governance or product audit.

## M4 coverage at 42f00d19

Read-only inventory reviewer `/root/inventory` enumerated resources tree 8d5968864858265dd134fac064e35b4ed4319db5. All 195 Vue files scanned for interaction patterns. 130 components, App/Career/Setup layouts and 62 page-directory files including four nested Career/Cockpit/Panels. Across 31 GET controllers, 52 literal Inertia targets plus six renderPage targets account for 58 pages. To reproduce, enumerate resources/js/pages/**/*.vue excluding Career/Cockpit/Panels and compare with controller render calls.

| Page family | Page targets | Evidence |
|---|---:|---|
| Career including Snapshot | 25 | Source inventory only |
| Database | 11 | Source inventory only |
| Veterans | 4 | Source inventory only |
| Legacy, Runs | 3 each | Source inventory only |
| Catalog, Review, Skills, SupportCards | 2 each | Source inventory only |
| Help, Support | 1 each | Source inventory only |
| Dashboard, Preferences | 1 each | Targeted source inspection |

Web routes contain 62 GET, 21 POST, 13 PUT and four DELETE declarations. Other GETs include a Runs redirect, advisor JSON and two exports. Seven API GETs plus artwork and health are separate. SCREEN_SPEC §3 has 66 rows. Subtract retired RUN-003, Blade 404/419/500 and nested CAR-019/020/021/022/024, subtract one for shared Runs/Import and add two for Legacy CAR-006. WF-001 still references RUN-003 where the controller redirects to CAR-011. Reconcile before tracing that journey.

Source indicators include 43 forms, 52 details, four native dialogs (RaceCard, TeamRoster, CardPicker, Legacy/Builder), two role dialogs (ReferenceDrawer, CardCompare), VisitProgressBar Teleport, nine confirm calls and four combobox/listbox pairs. AppLayout groups ten destinations into Play, My data, Library and System. Check Settings → /preferences and mobile More in the next walkthrough. Counts describe markup, not reachable states.

**Current rendered, visually inspected, functionally exercised and independently visually accepted page counts are each 0/58.** No combinations of the requested viewport, zoom, sidebar, accent or theme matrix executed. Empty, populated, loading, saving, refusal, disabled, selected, stale, partial, unavailable and held states all remain unmeasured. No accessibility conformance result.

## Authority and provenance

- Used [audit prompt](../framework-ui-ux/_audit-prompt.md) then [index](../framework-ui-ux/design-framework-index-2026-10-21.md). Retrieved the ten indexed texts and scoped review to applicable material. Laws of UX and Laws of UI remain separate. The [nine areas](UIUX-REVISION-RECONCILIATION-2026-11-26.md) do not equate to ND-1..16, UI identifiers or TOG policy. No external research amendment. PRD governs product scope, accepted ADRs 0006 and 0020 identify visual authority and SPA scope. DESIGN §§2.3–2.5 and SCREEN_SPEC SCR-SYS-002 decide layout. The [ledger](../audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md) R-06 supports natural heights, start alignment and 14px gaps. UX-R03 is the relevant area. UX-R01/05/07 need visual, grouping and interaction evidence. WCAG 1.4.10 needs actual reflow testing. The house 44px target exceeds WCAG 2.5.8's 24 CSS px criterion with exceptions.
- Source checks included AGENTS, the prior SITREP, the December 8 restart, gap analysis, AUD-20261208-UX-001, AUD-20261208-AUD-001, December 9 UX resume and targeted extracts of the November product audit and implementation plan. Root ALL-INSTRUCTION-PLANS-V5.md and DESIGN-CORPUS.md did not resolve. Full decision, plan and framework reconciliation remains open.
- Read-only reviewer `/root/history` found 67 tips. Framework tree 58f8cc9e matched across 14 inspected tips including master, checkpoint, frontend 8c5edab9, fullstack 39899682, docs 5804ecac, fix/appearance-system-20261203 57be6b88, delivery/appearance-recovery-20261207 6073b701, checkpoint/v5-appearance-e791c69d e791c69d and preserved worktrees. Master and checkpoint match on Edit, Dashboard, app.css, AppLayout and useLayout. Geometry backup 402f32d8 differs in two CSS colour declarations, Preferences backups 93bfdd78 and 8a9dfb6c in one. No missing layout fix there. Avoid importing the older receipt-handling variation.
- Historical references located only, no image review. See docs/design-research/frontend-v2-wireframes/preferences.html, docs/research-scratch/hfw-parity/s11 and s2, docs/audits/2026-11-28-trainerdesk-m4-002/evidence/b08-render/preferences.png and b01-render/dashboard-*.

## SCR-SYS-002 open evidence register

All entries concern /preferences at 42f00d19, unchanged by the diagnostic. Severity pending observation. Each is **NEEDS_MEASUREMENT**. No confirmed owner-machine cause.

| ID and authority | State, expected and source observation | Impact and acceptance |
|---|---|---|
| PREF-ASSET-01 · Vite entry contract | Initial load. Blade and vite.config.js agree on resources/css/app.css and resources/js/spa.ts. spa.ts lazily imports Edit.vue. Vite host and HMR use 127.0.0.1. Neither hot nor build is tracked under public. December 9 resume records manifest 06:53:16Z versus source 16:53:55Z on December 8 with no hot. December 8 UX audit observes a newer manifest in another sample. | Old output could mask a fix. Establish the effective root, hot target or manifest and response hashes against an isolated clean build. No timestamps alone. |
| PREF-GRID-01 · SCR-SYS-002, UX-R03 | Wide with 1280px usable width. At 16px root, (1280+14)×8/12−14 = 848.67px. Subtract 32px padding and 4px borders then three 10px gaps. Forced four tracks give about 195.67px per tile. This is source arithmetic. | Identity crowding risk. Measure actual radio boxes. Permit four only at ≥910px inner width with 10px gaps. Keep ≥220px when space allows and shrink a lone tile safely. |
| PREF-GRID-02 · SCR-SYS-002, UX-R03 | Wide below 1280 retains committed mode from useLayout. At 1279 the full-row accent auto-fit lacks Standard's three-column cap. Later outer queries also follow the 30rem safeguard at equal specificity. Reachability of a cascade collision needs measurement. | Unexpected density. Test 759/760/761 and 1279/1280/1281 usable widths. Cap effective Standard at three, Compact at two, narrow cards at one. Verify 352px theme pairing. |
| PREF-VIS-01 · R-06 recheck | Layout and Theme should share a row top. Scoped sibling margin reset exists in app.css. Natural heights may leave space. | Measure row tops and gaps, inspect matched Dashboard and Preferences frames. Keep seven cards in order, one form and Save action. No forced heights. |

Existing tests/browser/preferences.spec.ts checks the large Wide count, first-row ratio, last-row spans and other modes. It uses real saves. Do not run against the shared server. Next capture Dashboard and Preferences in an independently reviewed synthetic Vue mount with no PHP, provider calls or external network. Verify delivered assets, photograph the baseline, then adjust the inner grid if reproduced. Recheck keyboard, clipping, selected states, theme suppression, tab order and console before independent screenshot review. No speculative CSS landed.

## Verification and Windows handoff

The author and independent reviewer `/root/review` ran the three test bodies in V8 with import/export syntax removed and test/assertion shims. Synthetic passes include all six Wide widths, the 195.67px failure, excess fallback columns, shifted Theme, wrong row two, overflow, absent evidence, old CSS name and hot client. Initial review found collapsed rows escaped detection. The revised check uses the prior row's maximum bottom. Reviewer reproduced detection and checked that shortening one card still passes. No Node module execution, compilation, original 17-test rerun, actual stale build or browser acceptance. M1 §11 questions 1–10 N/A for offline checks and documentation. No product controls, density, palette, typography, actions, destinations, states, memory burden, landmarks or UI copy changed.

From the intended Windows checkout in PowerShell, inspect locally. Keep process arguments private. Do not start Laravel, reload a held application, change junctions, delete hot or write to shared build output.

```powershell
git status --short --branch
git rev-parse HEAD 'HEAD^{tree}'
git worktree list
Get-Item public,public/build,public/hot -Force -ErrorAction SilentlyContinue |
    Select-Object FullName,LinkType,Target,LastWriteTimeUtc
if (Test-Path public/hot) { Get-Content public/hot }
if (Test-Path public/build/manifest.json) {
    $m = Get-Item public/build/manifest.json
    Get-FileHash $m.FullName -Algorithm SHA256
    Get-ChildItem resources/js,resources/css,resources/views,vite.config.js,package-lock.json -File -Recurse |
        Where-Object LastWriteTimeUtc -gt $m.LastWriteTimeUtc |
        Sort-Object LastWriteTimeUtc -Descending | Select-Object -First 10 FullName,LastWriteTimeUtc
    $entries = Get-Content $m.FullName -Raw | ConvertFrom-Json
    foreach ($key in 'resources/css/app.css','resources/js/spa.ts','resources/js/pages/Preferences/Edit.vue') {
        $asset = $entries.$key.file
        if ($asset) { Get-FileHash (Join-Path public/build $asset) -Algorithm SHA256 }
        else { Write-Warning "Missing $key" }
    }
}
Get-NetTCPConnection -State Listen | Where-Object LocalPort -in 8000,5173,5174 |
    ForEach-Object { Get-CimInstance Win32_Process -Filter "ProcessId = $($_.OwningProcess)" } |
    Select-Object ProcessId,ExecutablePath,CommandLine
```

If hot exists, check the exact port it names too. Compare the document root and process working directory with the checkout using the server launcher configuration. In an already authorised Preferences tab, inspect Network origin, Status, Initiator and cache indicators for CSS, SPA and Edit. Compare the response bodies saved locally from DevTools with Get-FileHash on the corresponding files, allowing for compression and text re-encoding. Check for a stale Vite client or wrong worktree. Rebuild only in a separate approved clean frontend checkout after verifying its output path is private. Bind results to HEAD, tree, lock, tool versions and manifest. No corrected UI is available in this checkpoint.

Optional DevTools snapshot for an already loaded page at 16px root. This reads geometry and filtered paths without requests or form values. Inspect locally before use. Save the copied JSON outside the repository, for example as %TEMP%\prefs.json. No HAR or credentials needed.

```js
copy(JSON.stringify((() => {
    const form = document.querySelector('.prefs-bento');
    const group = form.querySelector('[data-prefs-section="accents"] > [role="radiogroup"]');
    const count = el => getComputedStyle(el).gridTemplateColumns.split(' ').filter(x => parseFloat(x) > 0).length;
    const box = el => el.getBoundingClientRect();
    const over = el => el.scrollWidth > el.clientWidth;
    if (getComputedStyle(document.documentElement).fontSize !== '16px') throw Error('Check root font');
    return {
        mode: form.dataset.prefsLayout, width: box(form).width, tracks: count(form),
        gap: parseFloat(getComputedStyle(form).columnGap), overflow: over(document.documentElement),
        cards: [...form.querySelectorAll(':scope > section')].map(el => {
            const { width, top, bottom } = box(el);
            return { id: el.dataset.prefsSection, width, top, bottom, overflow: over(el) };
        }),
        inner: box(group).width, columns: count(group),
        tiles: [...group.children].map(el => box(el).width),
        paths: performance.getEntriesByType('resource').map(r => new URL(r.name).pathname)
            .filter(p => p.endsWith('/@vite/client') || p.includes('/build/assets/'))
    };
})(), null, 2))
```

With the diagnostic commit checked out, use the second command only for manifest delivery.

```powershell
node --test tests/Unit/preferences-evidence.test.mjs
node --input-type=module -e "import {readFileSync} from 'node:fs'; import {compareEntries,checkPreferences} from './tools/preferences-evidence.mjs'; const read=p=>JSON.parse(readFileSync(p,'utf8').replace(/^\uFEFF/,'')); const s=read(process.argv[1]); console.log(checkPreferences(s), compareEntries(read('public/build/manifest.json'),s.paths))" "$env:TEMP\prefs.json"
```

An empty list only means no checked discrepancy. Resource Timing may contain old entries or omit loads. Matching paths cannot prove bytes, origin, freshness or source identity. Width checks assume the present unpadded form and radio grid. Inspect text, horizontal placement, focus and actual visual quality separately. Browser collection and Windows commands remain unexecuted here.

## Qualification

No change to 35 PRD requirements, 19 qualification checkpoints or eight B1 cases. P0, S1, Hold #234, Gate #294, B1 0/8 and Decision D exclusion remain. Nine-package adoption and B1 case 8 permanent refusal still require explicit owner decisions. No protected runtime or data access.
