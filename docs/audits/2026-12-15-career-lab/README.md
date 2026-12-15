# Isolated Career and product evidence

[Executive report](../../sitrep/sitrep-2026-12-15-career-visual.md) · [58 targets](coverage.md) · [Measurements](measurements.jsonl) · [SHA-256](SHA256SUMS)

Synthetic test records only. Real production Vue chunks, intercepted Inertia data, a disabled telemetry status and no listening web server. No connection to a running application. Loading a page in this lab does not establish that the live controller supplies its fields. The data records exercise the fields used in these states. Some empty states are deliberately partial.

## Reproduction

Use a private checkout with isolated dependencies and output, no hot file and no operational storage. Run from its root. Run each command separately. No browser test config, PHP server or database is needed. The initial build directory must belong to this checkout.

```sh
npm run typecheck
npm run build
export CHROMIUM=/usr/bin/chromium
node tools/frontend-lab.mjs --career --axe
node tools/frontend-lab.mjs --remaining
node tools/frontend-lab.mjs --screens
node tools/frontend-lab.mjs --journey
node tools/frontend-lab.mjs --recovery
node tools/frontend-lab.mjs --spot --axe
node tools/frontend-lab.mjs
```

Use the printed private output path. The maintained [career fixture](../../../tools/frontend-lab-career.mjs), [setup interaction](../../../tools/frontend-lab-setup.mjs), [additional targets](../../../tools/frontend-lab-pages.json) and [original fixtures](../../../tools/frontend-lab-fixtures.mjs) feed the [lab](../../../tools/frontend-lab.mjs). Asset responses are hashed as received. Replaying with a different manifest requires its own hashes. The CSS rebuild at f22d7cb7 differs from the historical run. The six-revision prehistory is documented in the prior SITREP.

| Suite in measurements.jsonl | Runs | Interpretation |
|---|---:|---|
| c1 | 11 | Baseline f22d7cb7, bc1a2034432a3231de992a230f626379a09bce77d7f2fd10b3babde4ee1170b0. Early career collector, same scenario inputs. Expected wrong Mood, stale choice and attempted Training POST. The blocked request is a negative control. |
| c7 | 11 | 3e015868, --career --axe. Cockpit, Training and Event. |
| rem5 | 78 | --remaining, Standard 1440 and 320×900 light. 39 synthetic targets, including Event again. |
| screens5 | 30 | --screens, Standard 1440 and 390×900 light. 15 entry and partial states. |
| default5 | 27 | Dashboard and Preferences. Wide 1920 also includes 18 boundary probes and two separate scaling checks. |
| spot5 | 6 | --spot --axe, Preferences, Help and both picker consumers. |
| j6 | 2 | --journey, two 12-request setup flows at 320 and 1440×900. |
| r6 | 3 | --recovery, controlled validation, non-advancing success receipt and retry. |
| d5 | 3 | Isolated negative mutation. One injected connection reset per viewport. The console error and nonzero exit are expected and retained. |
| zlog5 | 4 | Headed Chromium with native keyboard zoom. Use state.zoom for each true client size. |

All rows except c1 use the final application manifest cc2245f0587d6d11c4437a6fc568ab7899c5a858c9fe7b3580dc038d598360f7. Each JSON line includes the component, browser, theme and viewport observations, frame stem, asset hashes, diagnostics, checks and raw screenshot hashes. A frame's suffix open denotes the default rail preference, not a popup. Rail means collapsed. Mobile widths use bottom navigation. Full-page capture can exceed the viewport. The PNGs retained here are a selection. Original hashes are preserved even when a frame was only retained as a sheet or crop. The WebP details show the top of the corresponding PNG at its original width. Sheet names beginning with rem5 show the first 900px of the 320px renders. screens5 sheets use 1440px.

## Matched fixtures and independent receipts

- Cockpit uses synthetic turn 28 with recorded Mood BAD at 1440 light, GOOD at 320 dark in Our Grand Concert, NORMAL at 1280 EVA-01, AWFUL at 1024 dark, GREAT at 768 light. The 390 light run has no logged turn. All heights 900. Training uses URA Finale and next turn 29. Prices and base training rows are fixture inputs. The comparison pair follows the same key 2 and disclosure Enter. Event pairs follow Space, ArrowDown and source edit. Standard, no accent, native zoom 100%, expanded desktop or mobile navigation.
- Selected Planner pairs use 1440×1450, dark, no accent, Standard, one skill checked. The baseline and final access JSONL include other themes, actual colors and AX role samples. For a repeat, copy the archived ax-lab script alongside the fixture module in a private checkout and run it with Node. Pass its printed directory to the archived Python minima script with Pillow. Samples use a separate background capture with text masked. Ratios are not the worst pixel of every glyph. The archived reviewer added five hint rows to the original baseline. The maintained fixture now includes them.
- Preferences comparison uses a 1440×900 top crop at Standard or 1920×1080 Wide. Base, compact-spacing prototype and implemented variant are distinct. The prototype was an isolated DOM styling experiment, never a product change. The retained width-prototype script documents the later note-placement experiment. The 320 and 390 end frames are baseline probes.
- Setup directory retains the original reviewer's f22d7cb7 and b09d9874 keyboard and double-click receipts. For the latter, the reviewer double-clicked the trainee card with a 250ms response delay. Setup PNGs in after are from j6. The [six-consumer comparison](consumers/receipt.md) records the intermediate builds. The [CSS follow-up](consumers/token/receipt.md) is the final comparison. Use a private copy of the f22d7cb7 lab for the archived consumer patch, and the current tools/frontend-lab-pages.json copied to pages.json. These historical scripts are evidence, not live application entry points.
- The disconnect and zoom diffs in checks apply separately to the maintained collector in a scratch copy. The former runs with --recovery. The zoom experiment used a dedicated empty Xvfb display at 1440×1080 with TCP disabled, a new headed Chromium window sized 1295×970, xdotool Ctrl+0 then Ctrl+=, and ImageMagick root captures. Never use the desktop key or capture sequence on a shared display. The initial 1295×883 inner viewport had a 1280px client width. The 200% and 400% screenshots include native browser chrome. DPR and inner dimensions were recorded before resetting the zoom. No CSS approximation.
- Playwright contexts block service workers and WebSockets. All unrecognized requests are rejected. The synthetic connection-reset run intentionally records the transport error. No observed browser response established Lenovo asset delivery or backend acceptance.

Verify with `sha256sum -c SHA256SUMS` from this directory. Fixture and production manifest identities are in [identities.json](identities.json).
