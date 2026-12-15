# Browser evidence · 15 December 2026

[Executive report](../../sitrep/sitrep-2026-12-15-interaction-quality.md) · [Coverage](coverage.md) · [Checksums](SHA256SUMS) · [Production manifest](manifest.json) · [Response hashes](assets.json) · [Run records](runs.jsonl) · [Input hashes](inputs.json)

Each run line identifies a suite, frame name, browser measurements and observed assets. Join assetPaths to assets.json by exact path. The collector compared intercepted response bytes to disk and rejected unrecognized requests. The names encode component, committed layout, width, theme and sidebar. Open means expanded above the mobile breakpoint. Rail means collapsed. The menu's disclosure state is separate. Width and height are CSS pixels. The board cases and career cases use 900px height. Synthetic data only. Source hashes identify the maintained replay implementation. The historical negative runs used probes under development, including a fallback Race radio locator before the button existed. The retained negative issue lists are intentional.

| Suites | Product source | Manifest prefix | Meaning |
|---|---|---|---|
| pre | f11b571e | cc2245f0 | Career failure control, before images of Training and Cockpit |
| deck0 | 8071df7a | c77a7d24 | Interrupted replacement before correction, one simulated connection reset per width |
| txtpre | 79dbf0df | 24fab353 | Preferences title and menu failure controls |
| boards1, frem, fscreens, fgrid, fcareer | f47ab129 | ee1dda7f | Matched Shop baseline and all 58 shell consumers |
| boards2 and z-prefixed suites | 32cf20be | f6342e4c | All after images, scoped reruns and native zoom |

## Repeat in a private checkout

Use Node 24.22.3, npm 11.19.1, Playwright 1.63.0 and Chromium 156.0.8078.79. Use the existing lockfile and isolated dependencies. No hot file, web server, PHP bootstrap or browser test config. This cycle used an isolated final Vite output beneath .scratch-uma/final and ran a byte-identical copy of the tools there against public/build relative to that directory. A private checkout with its own public/build also works.

```sh
npm run build
export CHROMIUM=/usr/bin/chromium
node tools/frontend-lab.mjs --career --axe
node tools/frontend-lab.mjs --boards --axe
node tools/frontend-lab.mjs --deck --axe
node tools/frontend-lab.mjs --text
node tools/frontend-lab.mjs --journey
node tools/frontend-lab.mjs --recovery
node tools/frontend-lab.mjs --spot --axe
node tools/frontend-lab.mjs
node tools/frontend-lab.mjs --remaining
node tools/frontend-lab.mjs --screens
```

The two archived native scripts run as .mjs beside the collector modules. Both create fresh Chromium profiles and set the browser default zoom preference before startup. A 1280×960 outer window yielded 1280×873, 640×436 and 320×218 inner dimensions, with device pixel ratios 1, 2 and 4. Capture used CDP Page.captureScreenshot without clipping. Earlier Playwright viewport captures cropped the physical surface and were discarded. The links probe tabs through More and verifies focus and center hit before Escape. The separate text probe sets root font size and tabs from Layout through Save, omitting transitions to browser chrome. It does not test every possible starting focus.

[Contrast samples](contrast.jsonl) reuse the [prior collector](../2026-12-15-career-lab/checks/ax-lab.mjs.txt) and [pixel calculations](../2026-12-15-career-lab/checks/ax-minima.py.txt). These are minima by category of visible enabled text samples with effective opacity and masked text over actual artwork, plus sampled focus edges. They cannot bound all colors behind every glyph. The synthetic planner includes five hint rows. The 18 reports record CSS colors, background pixels, browser assets, and applicable role evidence. No browser automation asserted integrated acceptance.
