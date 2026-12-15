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

## DECK-01 and DECK-02 · Deck Select · corrected after b8558d9e

[Mobile comparison](../audits/2026-12-15-frontend-boundaries/deck-mobile.webp) · [tablet and desktop](../audits/2026-12-15-frontend-boundaries/deck-desktop.webp) · [geometry and axe](../audits/2026-12-15-frontend-boundaries/deck.json)

- DECK-01 high. Both native buttons were inside the summary trigger even with no cards. Actual Expand all and Collapse all targets were 58×16 and 64×16 with an 8px gap. The surrounding trigger occupied the same area, so spacing did not isolate them. Axe flagged nested-interactive and target-size at 390 and 1440. Populated cards also nested tier selectors in disclosure triggers. Now the buttons are in the opened content when cards exist, 98×44 and 105×44. Tier selectors sit in their respective card content. Bulk operations set native open states even after individual toggles. No changes to slot writes, deck ownership, pricing or #31 focus handling.
- DECK-02 medium. At 320 the five-tier table painted beyond its card and viewport. Restored named focusable overflow regions per career-deck-summary.spec.ts. Keyboard scrolling moves the table while document scrollX stays zero. UX-R03/04/05/07/08/09, WCAG 1.4.10, 2.1.1, 2.5.8 and 4.1.2. 44px remains the stronger house target.

Build and typecheck passed. Run node tools/frontend-lab.mjs --summary --axe and --wizard --axe separately. Populated two-card fixture at 320×568, 390×900, 768×1024 and 1440×900, Standard light. Original nested and size probes failed all four. Final mouse, touch, Enter, Space, focus, independent disclosure, filter retention, arrow scroll at 320 and overflow checks passed. 14 wizard entry and four populated scans reported zero axe violations. Contrast incomplete. Reviewer /root/review inspected before and after 320 and 1440, approved scope and requested an immediate touch expansion assertion. Added and reran all four. Desktop filter remains wide. Card replacement with an active filter untested. Integrated tests remain held.

Final DeckSummary.vue SHA-256 0098b6e220274a5369ff5a78bb35303e1c4b1817f982b8332ccb1e4ab8449ea8. Lab e6d207b38aed7ee161a7ee4abc368851861d37fca047900ec1ffc2ce4c65ed8f. Manifest ed9fc7756eba5aa9c59f856bd4b05f2d290d3e713fa802f6de295da6deb942aa. Source change isolated to resources/js/components/support/DeckSummary.vue. Separate from either PR review branch.

## Restart after 8b9a6e132c20b83d8a0eea7c904e698571b9de0f

Git merge-tree identified a future dispatcher conflict between this separate branch and PR 28 at d429e1f6. Moved the two new CLI cases away from the purchase insertion point. No UI or integration change. Lab SHA-256 5cd3ff706e25a650947e216559e52abdefdf0387b2e58f3b007e31a852b208bf. Independent /root/review confirmed isolated branch ordering and journey receipts. Repeated four populated summary cases, four edge renders, 713 checks (same two open stripes), and four Support Builder --deck-focus cases at 320/390/768/1440. Both --journey keyboard paths passed at 320/1440, including refusal, retry, roster/profile, target validation focus, Legacy, pending Deck save and disabled incomplete Preflight. No run creation. Product inventory unchanged at 62 page files including four nested panels, 58 targets, 130 components and three layouts. These are targeted synthetic probes only.

## Owner decision · STRIPE-01 · open

DESIGN §2.4 and the pilot palette disagree on two pairs. UX-R02. The framework WCAG 1.4.11 test concerns necessary information. Dashboard and Help are independently labelled, the static edge has no target, selection, status or instruction. This decorative edge is subject to the separate 1.2 house test. No change to text, action, control or focus requirements.

[Actual bars](../audits/2026-12-15-frontend-boundaries/stripe-options.png) in order, Special Week current then proposal, Gold Ship current then proposal. Chromium Dashboard 1440×900 light Standard expanded, compiled 65ae1fb0 assets, manifest ed9fc7756eba5aa9c59f856bd4b05f2d290d3e713fa802f6de295da6deb942aa. Run node tools/frontend-lab.mjs --edges --stripe-options. Probe SHA-256 59e96ee5551746e7f5e60249f2548d904d0949a1910bd2384a0c7d248eb11299. Only the inline border changes between captures and is restored. PNG 507a63b67c8069ec9aabe9b35479d13f9db0196a7fe784e5707defe767fb4ebd. Captured pixels x32 y65 match inputs, x32 y4 is #2455C9. Independent /root/review checked both full 1204×2 stripes and ratios.

| Light | Pilot | Proposal | Contrast from pixels |
|---|---|---|---|
| Special Week | #9C287E | #8F2573 | 1.066079 → 1.200628 |
| Gold Ship | #AB2340 | #9C203A | 1.056398 → 1.200104 |

**A, recommended.** “Approve #8F2573 for Special Week and #9C203A for Gold Ship exclusively on the opaque light chrome decorative stripe. Keep all other roles, pilot tokens and thresholds.” These are the first passing rounded sRGB triples scaling all channels down together in 0.001 steps. The change is subtle and preserves hue closely. Require exact rendered pixels, no blending, and unrounded verification with tools/verify-appearance.py before acceptance. Very little margin.

**B.** “Exempt only the static decorative light stripe pairs #9C287E and #AB2340 on #2455C9 from the 1.2 house rule while the stripe carries no necessary information. Log both measurements as approved exceptions. Any other pairing, use or semantic change restores the rule.” This preserves exact identity but adds two exceptions to maintain in tools/verify-appearance.py. No decision adopted. Actual evaluator remains 711/713.

## DECK-03 and DECK-04 · 9d383a0646abb0c3241dd65c750057fa7baecaf1

[320 replacement before, after and refusal](../audits/2026-12-15-frontend-boundaries/replacement.webp) · [browser receipts](../audits/2026-12-15-frontend-boundaries/replacement.json). SCR-CAR-009, ADR-0029 D1, UX-R04/05/07/08/09. M2/M3 on 58529bad with the new probe, then 9d383a06. Light Standard 320×568, 390×900, 768×1024 and 1440×900, synthetic Inertia, real Chromium. Run --summary --replace-card --axe. No protected server.

- DECK-03 high. A refused replacement left the old card with blank level because Equip changed the live form before the PUT. Only the proposal travels in the request now. Rejection retains the existing slot and level 30 and displays its alert. Success sets the new card with its level unknown.
- DECK-04 medium. An existing tier index filtered the new card even when that index did not exist, hiding its published effect behind a disabled blank selector. Reset on a change of card ID. Same-card disclosure toggles preserve selection, the other slot retains tier 2 and both ladders stay open. The original focus return already worked. The new probe distinguishes level absence disclosures from ladders.

All four original cases failed both checks. All four final cases passed including keyboard refusal, touch replacement, pending identity, both headers, deck-slot-1 focus, table scroll at 320 and reflow. Initial axe scans clear with contrast incomplete. Independent /root/review inspected both ends at 320 and 1440, refusal at 390 and all four receipts. Scope excludes refusal of removal and ownership changes. Build, typecheck, registered Node and --journey 320/1440 passed. --edges --stripe-options still yields the same two open conflicts under tools/verify-appearance.py. New manifest 83022d9e7419647a3d908423213e90d18a60f4a8a9a358ee958d9df1e67832bb. Lab e0338f645a8206f82fd7325c11a46e0d00c526faa2a35960083f0f10a10d7df6. Pairwise forecasts with f03a4bd2 and 584af05f produced 0f5b537d and b5748221 without conflicts. No integration.

## 16:22 UTC · Deck removal and ownership

Continue from d856a740 without reopening DECK-03/04. Implementation [c812d4c4](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/c812d4c467e01d2858870397a5b5d24dc3e4bd7e), tree 7c59121b5e95ef7607a99fb15f5a10726029239b. Separate from the C3 review. [Run summaries and screenshot hashes](../audits/2026-12-15-frontend-boundaries/slot-writes.json).

- DECK-05 high. A refused rent still submitted RENTED on the next sibling write, despite the visible Owned state. DECK-06 high. Removal emptied the level before the server answered, even on refusal. Both changed the shared six-slot payload prematurely. DeckSelect now sends a per-request change and updates the slot on confirmation. Ownership changes leave other fields alone.
- M1–M3, UX-R04/05/07/08/09. On a private build run node tools/frontend-lab.mjs --summary --slot-writes --axe. At 320, 390, 768 and 1440 the red run exited 1 with seven related symptoms per case. All four successor cases exited cleanly. Keyboard refusals, sibling submission, touch confirmation, retained 30, empty slot after removal and slot focus were exercised. Visual comparison at 390 confirmed Owned and level 30 alongside the rejection. Independent planner28 reviewed the two paths and 320 captures. No proof of overlapping requests, next save after successful removal, assistive speech or actual persistence.
- The shared save change justified rerunning --summary --replace-card --axe. All four passed, as did both --journey --axe cases. npm run build, typecheck, test:mjs and lint:ui exited zero. 448 report findings on this branch. Manifest c2bc6b29293c5d7d67d8543c53026733097926ea3c9977f1803db347f087d502, 123 entries and 126 files.
- M4 remains the existing 58-target inventory. The pre-correction --career --axe run covered 11 intercepted Cockpit, event and training views. Desktop inspection showed separate stat and Advisor regions. At 320 the long name and navigation wrap above the stats. Training keyboard selection, wrapping and restored focus have scoped receipts. No integrated or product-wide approval. Axe leaves manual contrast work. An isolated native zoom probe could not attach a zoom worker and Chromium blocked extension navigation. No native zoom result. Do not substitute CSS zoom.
- Keep both stripe decisions open at 711/713, with the recorded narrow margins. Preserve the retry branch for later reconciliation. Next verify private integrated persistence after the sequential approval gates. No PR changes, protected execution, master update or release action. HOLD.
