# Frontend boundary checks · 15 December 2026

PARTIAL · HOLD. Separate codex/frontend-boundaries-20261215 at master 9520fc7a, including #30/#31. No PR 28/29 acceptance. See the [sequential record](https://github.com/IzzatFirdaus/umamusume-laravel13/blob/09efa0e9/docs/sitrep/sitrep-2026-12-15-pr28-pr29-visual.md). No runtime authority. Keep P0, Slice 1, #234, #294, Decision D exclusion, 35/19 denominators and B1 0/8.

## EDGE-01 · medium · evaluator corrected, no palette change

UX-R02/07, DESIGN §2.4, WCAG 1.4.11. The original 622 checks (including assertions) tested dark unaccented primary fills against the surface. The visible identifying boundary is the opaque #547EC8 rule. In isolated Chromium the actual Race Decision primary button and Veterans empty-state link kept the rule on five controlled parent backgrounds. Both normal and hovered pixels were independently checked at the straight edge. Race Decision uses #164BFF at rest and 90% on hover. Veterans retains solid fill. Controlled backings do not establish every real placement.

[Pixels](../audits/2026-12-15-frontend-boundaries/edges.png) in table order, Race Decision normal/hover then Veterans normal/hover. [Individual failures and measurements](../audits/2026-12-15-frontend-boundaries/edges.json). Each numerical fill diagnostic below previously failed 3:1. The effective boundary passes for both states.

| Adjacent token | Normal fill failure | Hover fill failure | Edge |
|---|---:|---:|---:|
| page #050A1B | — | 2.84968 | 4.87506 |
| panel #12224F | 2.54824 | 2.31056 | 3.79933 |
| raised #1A2F66 | 2.12163 | 1.96168 | 3.16328 |
| sunken #02060F | — | 2.90955 | 5.01708 |
| brand-accent-soft #1D1D62 | 2.48124 | 2.25853 | 3.69944 |

Run node tools/frontend-lab.mjs --edges after a private build, then python3 tools/verify-appearance.py --edges RUN_DIRECTORY. 713 checks, exit 1 for the two open findings below. Retained fill diagnostics. Source class matching is a same-line heuristic. A scratch mutation replacing the dark rule with raised caused ten dark failures including both raised states at 1:1. Independent reviewer /root/inventory inspected both stripe captures and decoded all 20 control clips. Added explicit stripe-pixel checks on that advice.

## STRIPE-01 · low · owner decision required

[Dashboard light chrome](../audits/2026-12-15-frontend-boundaries/stripes.png) with Gold Ship #AB2340 at 1.05640 and Special Week #9C287E at 1.06608 against #2455C9. Both 2px stripes are decorative, with no necessary status or control information. Both fail DESIGN §2.1 decorative 1.2:1, independent of WCAG 1.4.11. DESIGN §2.4 locks the pilot colours. Recommend retaining the threshold and authorising two revised light stripe values after rendered comparison. Alternative is an explicit two-pair house exception. Neither is applied. Acceptance requires approved pilots, 1.2:1 or explicit exception, unchanged action/text roles and a fresh pixel run.
