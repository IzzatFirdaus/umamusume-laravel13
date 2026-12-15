# Workflow evidence · isolated Chromium

Each row of [runs.jsonl](runs.jsonl) identifies the suite, initial page, layout, CSS width, theme, nav preference, browser, manifest, observed paths and outcomes. Resolve response bytes through [assets.json](assets.json). The open preference leaves mobile navigation responsive. Standard paired views use 320×900 or 1440×900, open sidebar preference, no character accent, with Light for setup, deletion and races, Dark for purchases. Shop PNGs are crops of the actual form. Other frames include viewports, full pages and native browser surfaces. Names describe initial mount. Setup starts on ScenarioSelect and ends on Preflight. Keys in [inputs.json](inputs.json) identify the final harness and lock inputs.

| Prefix or suite | Product source | Scope |
|---|---|---|
| beforeSetup, beforeShop | 8cd7ec1b | New probes on historical production assets. Expected failures. Earlier shop collector used the first alert, so compare network counts and pixels for the refusal. |
| complete, purchase, zoom, journey, deck, spot | 66fd88a0 | Corrected setup and purchases, incomplete control, native setup zoom, prior regression probes |
| bounds | 66fd88a0 | Later boundary probe on earlier build. Expected failures. See negative.mjs.txt. |
| endchecked, endcomplete, endpurchase, endmagnify | 76417e6e | Corrected race and delete interactions. Two native zoom clearance failures retained. |
| last… | 3ee2c2b6 | Rebuilt after scoped Race Decision correction. Fresh mounts, controls and native clearance checks. |

## Matched frames

| Same state | Earlier | Corrected |
|---|---|---|
| Preflight second refusal, 320 | [Before](beforeSetup-Career-ScenarioSelect-standard-320-light-open-start2.png) | [After](complete-Career-ScenarioSelect-standard-320-light-open-start2.png) |
| Preflight reset, 320 | [Before](beforeSetup-Career-ScenarioSelect-standard-320-light-open-start3.png) | [After](complete-Career-ScenarioSelect-standard-320-light-open-start3.png) |
| Shop pending, 1440 | [Before](beforeShop-Career-ScenarioDetail-standard-1440-dark-open-pending-35.png) | [After](purchase-Career-ScenarioDetail-standard-1440-dark-open-pending-35.png) |
| Shop reset, 320 | [Before](beforeShop-Career-ScenarioDetail-standard-320-dark-open-result-35.png) | [After](purchase-Career-ScenarioDetail-standard-320-dark-open-result-35.png) |
| Delete refusal, 320 | [Before](bounds-Career-ConfirmDelete-standard-320-light-open-refused.png) | [After](endchecked-Career-ConfirmDelete-standard-320-light-open-refused.png) |
| Four selected, 1440 | [Before](bounds-Career-RacePlanner-standard-1440-light-open-four.png) | [After](endchecked-Career-RacePlanner-standard-1440-light-open-four.png) |
| Race entry pending, 320 | [Before](bounds-Career-RaceDecision-standard-320-light-open-pending.png) | [After](endchecked-Career-RaceDecision-standard-320-light-open-pending.png) |
| Race refusal, 200% | [Before](endmagnify-Career-RaceDecision-standard-640-light-open-surface.png) | [After](lastmagnify-Career-RaceDecision-standard-640-light-open-surface.png) |
| Race refusal, 400% | [Before](endmagnify-Career-RaceDecision-standard-320-light-open-surface.png) | [After](lastmagnify-Career-RaceDecision-standard-320-light-open-surface.png) |

## Reproduction

In a disposable copy with a private public/build, lockfile dependencies and laboratory Playwright 1.63.0, Chromium 156 and axe-core 4.13.0, set CHROMIUM to the executable. Keep all runtime services off. Run npm run build with the project configuration. Each command below needs the tools directory at its original location and runs at the private checkout root.

```sh
node tools/frontend-lab.mjs --complete
node tools/frontend-lab.mjs --journey
node tools/frontend-lab.mjs --boards --purchase --axe
node tools/frontend-lab.mjs --boundaries --axe
node tools/frontend-lab.mjs --career --axe
node tools/frontend-lab.mjs --deck --axe
node tools/frontend-lab.mjs --spot --axe
node tools/frontend-lab.mjs --recovery
node tools/frontend-lab.mjs --screens
node tools/frontend-lab.mjs --remaining
node tools/frontend-lab.mjs
```

Read the first output line for each run directory. For native zoom, copy enlarge.mjs.txt beside the matching 66fd88a0 harness as enlarge.mjs and run with --complete. Use magnify.mjs.txt as magnify.mjs with --boundaries on the two later builds. Each uses a fresh persistent Chromium profile with a native default zoom level, viewport null, inner width and devicePixelRatio checks and CDP surface capture. Planner hint is intentionally scrolled to center. Refusals rely on normal application focus. For composited text use ax-multi.mjs.txt beside the 66fd88a0 harness as ax-multi.mjs, run with Node and pass the output folder to Python 3 with Pillow and ax-multi.py.txt. Visible text mask compares normal pixels with text-hidden backgrounds. This excludes disabled and reduced-opacity samples and does not certify every pixel or state.

The [coverage matrix](coverage.md), [report](../../sitrep/sitrep-2026-12-15-workflows.md) and [checksums](SHA256SUMS) preserve the evidence limits. No live application was used.

## Additional controls

Use color.mjs.txt as color.mjs with --boundaries and color.py.txt with the resulting folder for the four-theme feedback sample. The recorded 320×900 views use dark, light, dreamers-dawn and eva01 with the standard open preference. The script filters visible alert and limit text only. See [results](color.jsonl).

The lastcomplete 320 trace is an intentional record of a failed timed test under load. Its first capture already showed the second refusal. The unchanged repeat passed. The original delay could expire between checking disabled and issuing a programmatic click. The later harness holds each response until the repeated activation finishes. lastgated and lastgated2 record concurrent replays with unchanged assertions. Independent review compared the first two shifted frames to their later equivalents. The final inputs ledger reflects that harness correction. Older runs used the setup collector from 3ee2c2b6 or the matching earlier revision. A click after a completed refusal is a new attempt.
