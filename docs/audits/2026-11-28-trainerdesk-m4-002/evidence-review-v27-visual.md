# AUD-20261128-002 — V2.7 independent historical visual evidence review

Date: 2026-11-30. Reviewer: ChatGPT (owner-supplied archive; independent visual review).
Intended canonical placement: `docs/audits/2026-11-28-trainerdesk-m4-002/evidence-review-v27-visual.md`.
Companion to `conditional-closure.md`, `closure-memo.md`, `inventory-and-dispositions.md`, `evidence-review-v27-ux.md` and `evidence-review-v27-frontend.md`. Additive record; do not rewrite original observations.

## 1. Scope, identity and result

- Source: `2026-11-28-trainerdesk-m4-002.7z`, extracted without executing anything from it. Archive contains 211 regular files, including the 188 scoped historical artifacts and 23 root Markdown files. The earlier relocation count of 207 describes a different documentation snapshot; no claim of missing or added historical screenshots follows.
- All **64/64 PNGs were opened and visually inspected** (4 desktop at 1280×900, 60 mobile at 390×900). Images were viewed at their native resolution in labelled groups, not inferred from OCR, PNG signatures or filenames.
- All 64 byte counts and SHA-256 prefixes match the archived inventory; the inventory displays truncated hashes, so this is not a full-hash comparison against an external canonical manifest. Full SHA-256 values of the supplied images are recorded below.
- 46 captures contain exact RGB (255,0,255) pixels, 18 do not. The prominent magenta overlays are consistent with intentional screenshot masks; B-01 and B-02 READMEs explicitly document masking. Later batches do not all repeat the mask policy. Do not misclassify masks as application rendering defects or infer what they conceal.
- Disposition for every image: **VISUALLY-INSPECTED-HISTORICAL**. This supersedes only the NOT-INSPECTED status in the conditional closure; it does not mean that masked or offscreen material has been measured or accepted.
- New independently substantiated product defects: **0**. Three qualitative follow-up observations are noted in §4, without severity or implementation promotion.
- Historical baseline: master `cae5068e17fd310861e0f13cf9138358b3856b48`, historical served assets per batch, Chromium 153.0.8010.12. The integrated `ec08be7d` source correspondence is reported in companion records, not independently inspected in this review.

No application runtime, repository operation, DB query, scheduler, provider request or live navigation was performed. No current rendered verdict or WCAG conformance determination.

## 2. Coverage

| Batch | Inspected | Captured surfaces |
|---|---:|---|

| b01-render | 8/8 | S-002, S-001 |
| b02-render | 10/10 | S-003, S-004, S-012, S-013, S-014 |
| b03-render | 15/15 | S-015, S-016, S-017, S-019, S-020, S-021, S-022, S-023, S-024, S-025, S-026, S-027, S-028, S-029, S-030 |
| b04-render | 5/5 | S-018, S-044, S-043, S-045 |
| b05-render | 4/4 | S-055, S-054, S-053, S-056 |
| b06-render | 9/9 | S-031, S-032, S-033, S-034, S-035, S-036, S-037, S-038, S-039 |
| b07-render | 10/10 | S-040, S-041, S-042, S-046, S-047, S-048, S-049, S-050, S-051, S-052 |
| b08-render | 3/3 | S-058, E-01, S-057 |

| Total | 64/64 | 51 distinct pages plus E-01, with repeat themes/widths and scenario variants |

The 124/124 non-image review is adopted from #720/#721 and the supplied closure record, not repeated as a new comprehensive text audit. The combined review now accounts for all 188 scoped artifacts, within masks, viewports and other recorded limitations.

## 3. Screenshot-by-screenshot register

All rows have historical visual inspection complete; the final column limits the conclusions. Page IDs link to the corresponding page report; workflows follow those reports. Batch README/JSON records supply nonvisual facts. Mask percentage is exact pure-magenta pixel share, not a measure of missing information. No row asserts a current runtime pass.

| # | Evidence path | Surface / workflow | Size | Magenta % | Visible state | Finding correspondence / limitation |
|---:|---|---|---|---:|---|---|
| 1 | [`evidence/b01-render/careers-dark-1280.png`](evidence/b01-render/careers-dark-1280.png) | [S-002](pages/S-002.md) / W-01, W-05 | 1280×900 | 49.62 | Training runs; dark desktop rail, three entry actions, scenario/status/sort filters and table heading. | No new issue; search/table rows masked. Cannot verify row identity or energy. |
| 2 | [`evidence/b01-render/careers-dark-390.png`](evidence/b01-render/careers-dark-390.png) | [S-002](pages/S-002.md) / W-01, W-05 | 390×900 | 37.36 | Training runs; dark mobile actions wrap, filters stacked, table heading extends laterally. | Rows and search masked; table scroll/reachability needs existing measurements, not a new overflow finding. |
| 3 | [`evidence/b01-render/careers-light-1280.png`](evidence/b01-render/careers-light-1280.png) | [S-002](pages/S-002.md) / W-01, W-05 | 1280×900 | 49.62 | Training runs; light desktop same entry actions and filter grouping. | Masked search and table prevent row-level comparison. |
| 4 | [`evidence/b01-render/careers-light-390.png`](evidence/b01-render/careers-light-390.png) | [S-002](pages/S-002.md) / W-01, W-05 | 390×900 | 37.36 | Training runs; light mobile filters wrap; table header wider than visible area. | Masked table and search; cannot establish inaccessible columns from a still. |
| 5 | [`evidence/b01-render/dashboard-dark-1280.png`](evidence/b01-render/dashboard-dark-1280.png) | [S-001](pages/S-001.md) / W-01 | 1280×900 | 7.02 | Dark desktop resume panel: Rice Shower, Unity Cup, Turn 1 of 72, Energy not recorded, Rank S; imported at turn 67 note. | F02 linked, but summary is below captured viewport. Recent Veterans rows masked. |
| 6 | [`evidence/b01-render/dashboard-dark-390.png`](evidence/b01-render/dashboard-dark-390.png) | [S-001](pages/S-001.md) / W-01 | 390×900 | 0.00 | Dark mobile resume panel stacks identity, Open cockpit, turn, energy and rank; imported-turn note visible. | F02 linked; target not in view. Logged count and imported position explicitly distinct. |
| 7 | [`evidence/b01-render/dashboard-light-1280.png`](evidence/b01-render/dashboard-light-1280.png) | [S-001](pages/S-001.md) / W-01 | 1280×900 | 7.02 | Light desktop resume card, four KPI cards, Needs you and Quick actions; same Turn 1/imported 67 distinction. | F02 linked, summary not visible; recent Veterans masked. |
| 8 | [`evidence/b01-render/dashboard-light-390.png`](evidence/b01-render/dashboard-light-390.png) | [S-001](pages/S-001.md) / W-01 | 390×900 | 0.00 | Light mobile resume card: Turn 1, not recorded Energy, S rank and imported 67 note. | F02 linked; summary below viewport. No evidence of incorrect stored energy. |
| 9 | [`evidence/b02-render/S-003-dark.png`](evidence/b02-render/S-003-dark.png) | [S-003](pages/S-003.md) / W-02 | 390×900 | 20.55 | Dark create-career form: required trainee, optional scenario, status and inheritance; combined trainee/costume explanation. | F03 linked; shop hint below viewport. Controls masked; cannot infer validation. |
| 10 | [`evidence/b02-render/S-003-light.png`](evidence/b02-render/S-003-light.png) | [S-003](pages/S-003.md) / W-02 | 390×900 | 20.55 | Light create-career form; same explanatory text and required/optional labels. | F03 linked, hint not visible. No new defect from combined control. |
| 11 | [`evidence/b02-render/S-004-dark.png`](evidence/b02-render/S-004-dark.png) | [S-004](pages/S-004.md) / W-04 | 390×900 | 30.64 | Dark historical CSV import: Paste/Upload, preview-before-confirm explanation, trainee/scenario/status. | Inputs masked; no preview or submit shown. Ordering/combined control preferences not new defects. |
| 12 | [`evidence/b02-render/S-004-light.png`](evidence/b02-render/S-004-light.png) | [S-004](pages/S-004.md) / W-04 | 390×900 | 30.64 | Light historical CSV import; Paste selected; same confirmation boundary. | Masked form; no populated preview or validation evidence. |
| 13 | [`evidence/b02-render/S-012-dark.png`](evidence/b02-render/S-012-dark.png) | [S-012](pages/S-012.md) / W-03 | 390×900 | 0.00 | Dark snapshot Entry step; explains actual run position and absent versus guessed values. | W-03 related; no write, review state or validation shown. |
| 14 | [`evidence/b02-render/S-012-light.png`](evidence/b02-render/S-012-light.png) | [S-012](pages/S-012.md) / W-03 | 390×900 | 0.00 | Light snapshot Entry step; enter snapshot and back-to-dashboard actions visible. | W-03 related; explicit no guessing, no transition proven. |
| 15 | [`evidence/b02-render/S-013-dark.png`](evidence/b02-render/S-013-dark.png) | [S-013](pages/S-013.md) / W-03 | 390×900 | 16.15 | Dark Snapshot Setup step; Review snapshot action, scenario and trainee required fields. | W-03; masked controls; no populated draft or commit demonstrated. |
| 16 | [`evidence/b02-render/S-013-light.png`](evidence/b02-render/S-013-light.png) | [S-013](pages/S-013.md) / W-03 | 390×900 | 16.15 | Light Snapshot Setup step; explains empty fields as not provided; visible step rail. | W-03; field values masked; no proof of successful validation. |
| 17 | [`evidence/b02-render/S-014-dark.png`](evidence/b02-render/S-014-dark.png) | [S-014](pages/S-014.md) / W-03 | 390×900 | 0.00 | Dark review with empty-draft notice and Not provided rows for trainee/scenario/stats. | W-03; confirms visible distinction of Unknown vs Not provided in explanation, not gate enforcement. |
| 18 | [`evidence/b02-render/S-014-light.png`](evidence/b02-render/S-014-light.png) | [S-014](pages/S-014.md) / W-03 | 390×900 | 0.00 | Light empty snapshot review; same no-snapshot notice and repeated Not provided rows. | W-03; no confirmation outcome; not the six-step setup rail. |
| 19 | [`evidence/b03-render/S-015.png`](evidence/b03-render/S-015.png) | [S-015](pages/S-015.md) / W-05 | 390×900 | 0.00 | Rice Shower Unity Cup cockpit, header Turn 67 logged, stats/caps, no build target explanation. | F06 linked; reward headline below viewport. Screenshot supports position and ceiling framing only. |
| 20 | [`evidence/b03-render/S-016.png`](evidence/b03-render/S-016.png) | [S-016](pages/S-016.md) / W-05 | 390×900 | 3.82 | Run settings for same active Unity Cup career; status/scenario selects and distinct change actions. | Potential/growth inputs masked. No save/validation result shown. |
| 21 | [`evidence/b03-render/S-017.png`](evidence/b03-render/S-017.png) | [S-017](pages/S-017.md) / W-05 | 390×900 | 0.00 | Blue Bloom Rank S, league 8, bonus +30, trainings 55, bursts 6 and 5, combined 11; Observed members N/A. | F01 directly visible: observed-member tile is bare N/A, unlike adjacent disclosure-marked tiles; accessible title/behavior requires DOM. F06 counts only, not payout. |
| 22 | [`evidence/b03-render/S-019.png`](evidence/b03-render/S-019.png) | [S-019](pages/S-019.md) / W-05 | 390×900 | 0.10 | Training choice page; Energy not recorded, Speed card explicitly refuses to invent a facility level. | Long monospaced/right-aligned explanatory paragraph is visually dense; note for existing readability/reflow verification, not confirmed defect. |
| 23 | [`evidence/b03-render/S-020.png`](evidence/b03-render/S-020.png) | [S-020](pages/S-020.md) / W-05 | 390×900 | 25.99 | Race decision with return link, career tabs and Available this turn table header. | Rows masked; no race eligibility, selection or skip outcome established. |
| 24 | [`evidence/b03-render/S-021.png`](evidence/b03-render/S-021.png) | [S-021](pages/S-021.md) / W-05 | 390×900 | 0.00 | Race planner: Junior Make Debut due/not recorded, Planning from Senior Year Turn 19. | Year-relative position not proof of inconsistency with absolute turn 67; no recorded race or deadline changed. |
| 25 | [`evidence/b03-render/S-022.png`](evidence/b03-render/S-022.png) | [S-022](pages/S-022.md) / W-05 | 390×900 | 2.70 | Event decision; Source not set, trainer transcription explanation and option heading. | Lower option area partly masked; cannot verify event choice, source or result. |
| 26 | [`evidence/b03-render/S-023.png`](evidence/b03-render/S-023.png) | [S-023](pages/S-023.md) / W-05 | 390×900 | 0.00 | Inheritance event with grandparent cards, Parent A Vodka and six-ancestor rule. | Recorded hierarchy visible; not proof of activated inheritance or accessible list semantics. |
| 27 | [`evidence/b03-render/S-024.png`](evidence/b03-render/S-024.png) | [S-024](pages/S-024.md) / W-05 | 390×900 | 3.08 | Skills planner: 173 SP, planned 0, remaining 173; discount ladder and budget explanation. | Visible arithmetic consistent; search masked, no nonzero plan or commit evidence. |
| 28 | [`evidence/b03-render/S-025.png`](evidence/b03-render/S-025.png) | [S-025](pages/S-025.md) / W-05 | 390×900 | 0.00 | Career timeline: 8 entries, 1 turn, 5 races, 2 events, finale Not reached, Undo turn 67 text. | Counts agree visibly; no undo interaction or correction persistence established. |
| 29 | [`evidence/b03-render/S-026.png`](evidence/b03-render/S-026.png) | [S-026](pages/S-026.md) / W-06 | 390×900 | 0.00 | Completed Matikanefukukitaru URA result, turn 73, finale reached/not recorded, 1 of 3 races won, SP 4. | F05 linked: visual cards do not establish dl markup validity; rely on DOM evidence. Final stats partly below fold. |
| 30 | [`evidence/b03-render/S-027.png`](evidence/b03-render/S-027.png) | [S-027](pages/S-027.md) / W-06 | 390×900 | 0.00 | Save Veteran: recorded stats and sparks; missing parent/spark values, Not computed section. | Distinguishes unavailable analysis from recorded facts; no bank/duplicate prevention outcome. |
| 31 | [`evidence/b03-render/S-028.png`](evidence/b03-render/S-028.png) | [S-028](pages/S-028.md) / W-05 | 390×900 | 1.00 | Six-slot run deck, Tokai Teio card and slot-specific ownership/replace/remove controls; 6/6 filled footer. | Level masked, remaining slots below viewport; no deck mutation or footer focus-obstruction conclusion. |
| 32 | [`evidence/b03-render/S-029.png`](evidence/b03-render/S-029.png) | [S-029](pages/S-029.md) / W-05 | 390×900 | 0.05 | Delete career confirmation; Cancel, warning, item list, acknowledgement and muted delete control. | F04 linked; Cancel destination/status not observable from still, acknowledgement masked. No deletion proof. |
| 33 | [`evidence/b03-render/S-030.png`](evidence/b03-render/S-030.png) | [S-030](pages/S-030.md) / W-05 | 390×900 | 13.78 | Correct turn 67 by hand, explicit writes on submit and no preview notice; stat fields. | Inputs masked. No correction/history or refusal demonstrated. |
| 34 | [`evidence/b04-render/board-unity.png`](evidence/b04-render/board-unity.png) | [S-018](pages/S-018.md) / W-05 | 390×900 | 0.00 | Unity Cup board: no recorded team races, 55 trainings, 6/5 Extreme; Burst count bands Estimated. | F06 partial visual corroboration: estimated wording visible, payout table and cockpit secured headline not in image. |
| 35 | [`evidence/b04-render/board-ura.png`](evidence/b04-render/board-ura.png) | [S-018](pages/S-018.md) / W-05 | 390×900 | 0.00 | URA board: trainee goals distinguish Recorded, Not reached, Due now; Satsuki Sho due. | Only visible portion of goal list; no verification of all nine goals or result transitions. |
| 36 | [`evidence/b04-render/events.png`](evidence/b04-render/events.png) | [S-044](pages/S-044.md) / W-10 | 390×900 | 0.00 | Event catalog: JP/Global tags, cadence and mechanics columns, not live schedule explanation. | Right columns extend beyond visible mobile table; existing contained-scroll/reflow check, no proven content loss. |
| 37 | [`evidence/b04-render/matrix.png`](evidence/b04-render/matrix.png) | [S-043](pages/S-043.md) / W-10 | 390×900 | 0.00 | Scenario matrix: four Global scenarios, partial cap columns and verification/source explanation. | Right-side columns outside viewport; no inference that unavailable or current live caps verified. |
| 38 | [`evidence/b04-render/shop.png`](evidence/b04-render/shop.png) | [S-045](pages/S-045.md) / W-10 | 390×900 | 0.00 | Pro Shop catalog: cost/effect and Rating (one guide); long Royal Kale Juice rating wraps in pill. | Dense pill is a visible readability observation for existing mobile reflow check, not distinct confirmed defect. |
| 39 | [`evidence/b05-render/compare.png`](evidence/b05-render/compare.png) | [S-055](pages/S-055.md) / W-07 | 390×900 | 47.38 | Vodka comparison, 2 careers side by side, previous/next controls and Vodka (1 of 2). | F07 linked; second record and full heading masked/offscreen. Duplicate labels require paired JSON, not this image. |
| 40 | [`evidence/b05-render/detail.png`](evidence/b05-render/detail.png) | [S-054](pages/S-054.md) / W-07 | 390×900 | 25.27 | Vodka detail, Banked, Open Cockpit, Offer for Transfer; completed URA and one logged turn. | Several values masked. Visible fans N/A explanation; no transfer or paired stat equality verified by image. |
| 41 | [`evidence/b05-render/library.png`](evidence/b05-render/library.png) | [S-053](pages/S-053.md) / W-07 | 390×900 | 18.09 | Veteran library, eight registered, 0 selected, compare 2–6 and filters. | F07 linked; library rows masked/out of viewport; names not visually verifiable. |
| 42 | [`evidence/b05-render/transfers.png`](evidence/b05-render/transfers.png) | [S-056](pages/S-056.md) / W-07 | 390×900 | 15.30 | Transfer requests, Offered/Completed/Withdrawn each 0, back to Veterans. | Empty-message body masked. No populated transfers or completion outcome. |
| 43 | [`evidence/b06-render/31.png`](evidence/b06-render/31.png) | [S-031](pages/S-031.md) / W-07, W-08 | 390×900 | 35.76 | Legacy Lab index, Compare two pairs and Saved legacies table header. | Rows/reference copy masked; cannot corroborate individual parent/run identity from still. |
| 44 | [`evidence/b06-render/32.png`](evidence/b06-render/32.png) | [S-032](pages/S-032.md) / W-08 | 390×900 | 17.03 | Legacy builder for Rice Shower; visible spark badges, saved footer and compare action. | F08/F09 linked; checkboxes/list ancestry semantics not discernible from masked still; use axe/DOM. |
| 45 | [`evidence/b06-render/33.png`](evidence/b06-render/33.png) | [S-033](pages/S-033.md) / W-08 | 390×900 | 17.50 | Compare two legacies; one visible Rice Shower run #54 choice and Compare action. | Other content and checkbox masked; one-record sample not proof multi-run behavior. |
| 46 | [`evidence/b06-render/34.png`](evidence/b06-render/34.png) | [S-034](pages/S-034.md) / W-09 | 390×900 | 10.75 | Trainee catalog filters, Show unconfirmed cards, visible [Starry Nocturne] two forms/Global release/aptitudes. | Trainee label and other contents masked; no claim all forms are Global. |
| 47 | [`evidence/b06-render/35.png`](evidence/b06-render/35.png) | [S-035](pages/S-035.md) / W-09 | 390×900 | 29.36 | Admire Vega detail, Japanese name, Base stats and growth, Profile card heading. | F10 linked; profile rows including Romanisation/voice credit masked or below viewport. |
| 48 | [`evidence/b06-render/36.png`](evidence/b06-render/36.png) | [S-036](pages/S-036.md) / W-09 | 390×900 | 23.92 | Skill search, Global scope and unique/type/distance filters, Release counts and sources disclosure. | List masked; no search result/empty recovery established by still. |
| 49 | [`evidence/b06-render/37.png`](evidence/b06-render/37.png) | [S-037](pages/S-037.md) / W-09 | 390×900 | 41.92 | #LookatCurren detail: no type word, no stated SP cost, no running-style precondition; engine data heading. | Engine rows masked; no zero cost or discount calculation inferred. |
| 50 | [`evidence/b06-render/38.png`](evidence/b06-render/38.png) | [S-038](pages/S-038.md) / W-09 | 390×900 | 29.46 | Every support card: 559 catalogued; type/rarity/server/sort filters and table headings. | Rows masked; no identity or filter result proven. |
| 51 | [`evidence/b06-render/39.png`](evidence/b06-render/39.png) | [S-039](pages/S-039.md) / W-09 | 390×900 | 33.18 | Admire Vega [Aim for the Brightest] card detail with Add to a deck and stated effects table. | Effect values masked; no intermediate level inference or deck addition. |
| 52 | [`evidence/b07-render/40.png`](evidence/b07-render/40.png) | [S-040](pages/S-040.md) / W-10 | 390×900 | 10.00 | Database hub: fetched counts 68 of 135 trainees, 251 of 559 support cards, 623 of 1910 skills; source ledger. | Dashboard shows 133 trainees vs hub 135; scope/time/query may differ. Record as count-definition question only, not established defect. |
| 53 | [`evidence/b07-render/41.png`](evidence/b07-render/41.png) | [S-041](pages/S-041.md) / W-10 | 390×900 | 35.71 | Race catalog search/grade/surface/distance filters; race and grade table heading. | Rows and count masked; paging and sort need historical interaction evidence. |
| 54 | [`evidence/b07-render/42.png`](evidence/b07-render/42.png) | [S-042](pages/S-042.md) / W-10 | 390×900 | 43.30 | Junior Make Debut detail; Identity and Track and conditions sections. | Body masked; unknown-value explanations and race facts not visually verifiable. |
| 55 | [`evidence/b07-render/46.png`](evidence/b07-render/46.png) | [S-046](pages/S-046.md) / W-10 | 390×900 | 44.77 | Spark families and grades; intro distinguishes blue/pink effects; family table header. | Table masked; blue-star values and drawer behavior not established visually. |
| 56 | [`evidence/b07-render/47.png`](evidence/b07-render/47.png) | [S-047](pages/S-047.md) / W-10 | 390×900 | 25.78 | Source ledger: matrix verified 2026-11-02, explicitly not fetched today; Tiers heading. | Tier rows masked; provenance/date distinction visible, no fetch or promotion verified. |
| 57 | [`evidence/b07-render/48.png`](evidence/b07-render/48.png) | [S-048](pages/S-048.md) / W-10 | 390×900 | 24.73 | Database Skills view with filters and release-count disclosure. | Table masked; no acquired/planned career skill state asserted. |
| 58 | [`evidence/b07-render/49.png`](evidence/b07-render/49.png) | [S-049](pages/S-049.md) / W-10 | 390×900 | 0.33 | Database Support Cards view, multi-select effects and calculated deck-use/ownership filters. | Labels visible but checkbox states masked; no filter result or ownership inference. |
| 59 | [`evidence/b07-render/50.png`](evidence/b07-render/50.png) | [S-050](pages/S-050.md) / W-10 | 390×900 | 10.89 | Database Trainees catalog, release and aptitude filters, Global badge and form count. | Names and descriptive rows masked; no new F10 instance. |
| 60 | [`evidence/b07-render/51.png`](evidence/b07-render/51.png) | [S-051](pages/S-051.md) / W-11 | 390×900 | 33.31 | Review queue: 304 pending, 0 resolved today, 25 shown, All kinds filter; reject 0 selected. | F11 linked; queue introductory text masked; mixed-entity guidance requires walkthrough. |
| 61 | [`evidence/b07-render/52.png`](evidence/b07-render/52.png) | [S-052](pages/S-052.md) / W-11 | 390×900 | 23.37 | Review detail heading asks Is this the right trainee? while visible source is Hanshin Umamusume Stakes (Story Race Use); No match. | F11 directly corroborated in visible heading/entity mismatch; costume-specific instructions masked or offscreen. No wrong merge shown. |
| 62 | [`evidence/b08-render/help.png`](evidence/b08-render/help.png) | [S-058](pages/S-058.md) / W-12 | 390×900 | 20.37 | Help: How this works, four-step turn loop, back to dashboard and Keyboard section heading. | Lower content masked; shortcuts/links not proven by still. |
| 63 | [`evidence/b08-render/missing.png`](evidence/b08-render/missing.png) | [E-01](errors/B-08.md) / B-08 | 390×900 | 18.00 | Missing-page screen: That page does not exist; Dashboard, Careers, Database recovery options. | Visual recovery paths present; actual 404 status and destinations require walkthrough. E-02/E-03 absent. |
| 64 | [`evidence/b08-render/preferences.png`](evidence/b08-render/preferences.png) | [S-057](pages/S-057.md) / W-12 | 390×900 | 16.00 | Preferences: All changes saved, muted Save changes, Standard/Wide/Compact layout options. | Controls and some text masked; selection, theme changes and persistence not established. |

## 4. Cross-evidence findings and review observations

| Finding | What images actually support | Companion evidence needed / preserved |
|---|---|---|
| F01 | S-017 visibly prints Observed members N/A without adjacent disclosure marker; other tiles have disclosure markers. | `evidence/b03-render/verification.json` records the bare div; remaining source-only branches and null/zero tests still need current qualification. |
| F02 | Dashboard captures show the resume/Quick actions layout, not the target summary. | `evidence/b01-render/disclosure.json` records 16px height in both desktop themes; historical house requirement, not independent WCAG failure. |
| F03 | Create career screenshots show initial form and explanatory copy, not shop hint. | `evidence/b02-render/resize.json` records exact model-layer wording. |
| F04 | S-029 shows Cancel and irreversible action warning. | `evidence/b03-render/cancel.json`: GET, 404, duplicate cockpit path; still image cannot test navigation. |
| F05 | S-026 shows result summary and stat cards. | `evidence/b03-render/verification.json` records malformed dl groups; DOM/axe, not a pixel diagnosis. |
| F06 | S-017 and board-unity show 6+5=11 and Estimated on the board; secured headline absent from cockpit viewport. | `evidence/b04-render/observations.json` and findings register retain paired certainty claim. Not a reward-mechanics verdict. |
| F07 | Library and compare states visible but rows/full comparison labels masked or offscreen. | `evidence/b05-render/paired.json` contains identical selection labels and headings; Backend-owned residual, no wrong association established. |
| F08 | Legacy builder present. | `evidence/b06-render/verification.json`: two checkbox label violations; accessible name not ascertainable from still. |
| F09 | Legacy builder spark badges visible. | Same JSON records 20 listitem violations; visual layout does not determine DOM semantics. |
| F10 | Admire Vega profile heading visible; credit rows not readable. | `pages/S-035.md`, B-06 README and canonical register retain finding. Respect R-1 retraction in errata; do not invent a missing path. |
| F11 | S-052 heading 'Is this the right trainee?' visibly conflicts with race source; S-051 mixed queue state visible. | `evidence/b07-render/walkthrough.json` records queue/costume text; no wrong merge established. |

Additional review observations, **not new confirmed defects**:

1. S-040 database hub shows 135 total trainees, whereas S-001 Dashboard shows 133 catalogued trainees. Both show 68 Global; source semantics, scope, and capture times differ or are unverified. Coordinator may route a small count-definition check to Backend if not already covered. Do not infer stale or corrupt data or change counts from this comparison.
2. S-019 Training displays a long monospaced, right-aligned missing-facility explanation. S-045 Royal Kale Juice rating wraps densely inside a pill. Preserve as qualitative readability observations for the existing mobile/reflow acceptance work, not separate tickets or a redesign mandate.
3. S-044, S-043 and other catalog captures show table/tab content extending beyond the visible viewport. Prior measurements report no normal-size document-wide overflow; a still cannot establish scrollability or lost content. Retain existing reflow and keyboard reachability criteria.

Positive corroboration: Dashboard explicitly distinguishes logged turn count from imported turn 67 and Energy not recorded; S-015 shows the turn-67 career; S-025 shows one recorded turn, five races and two events. These do not prove actual stored energy or a live regression. S-014 distinguishes Not provided from Unknown, supporting the W-03 explanation but not proving server gating. E-01 shows three recovery choices; `evidence/b08-render/walkthrough.json` separately records their HTTP 200 destinations. E-02/E-03 and C-04 remain unrendered. No new domain or product requirement established.

## 5. Closure recommendation and remaining work

Recommend Coordinator adopt this as the missing historical visual-review delivery. Mark screenshot inspection 64/64 COMPLETE, with masks/viewport limitations explicit, and close the capability blocker after UX acceptance. Preserve historical verdicts and the separate current rendered acceptance gate. Do not reinterpret this as 64 passing screens or a new full audit.

- Docs: add this record under the canonical directory, update the disposition/closure records additively, preserve original files and hashes; use existing scope and verify actual commit.
- UX: accept the historical visual review and retain unmeasured interaction, accessibility, state, theme and viewport conditions.
- Coordinator: record evidence receipt and distinguish 188/188 combined artifact review from application acceptance.
- Backend: retain F07/TECH-007 and existing producer/contract obligations; optional count-definition question is not new implementation authority.
- Fullstack/Infrastructure: continue existing integration and disposable-runtime qualification; no change to Hold #234, gate #294, P0, S1, suspect-file preservation, scheduler, master or release restrictions.

## Appendix — full SHA-256 of inspected screenshots

| # | Path | Bytes | SHA-256 |
|---:|---|---:|---|
| 1 | `evidence/b01-render/careers-dark-1280.png` | 72560 | `faf56021ce0d721898421919d12dcae8dd26d744dc6b477c12f963cc300328c9` |
| 2 | `evidence/b01-render/careers-dark-390.png` | 35449 | `d92939569d35b8404d5bbfc2850e66e7319d916fd5de5f08f097ce3753f55362` |
| 3 | `evidence/b01-render/careers-light-1280.png` | 97184 | `a62a07bfaea1a4ccc896922ddf506e6c411e315a4c976f48fb70c615e06760b4` |
| 4 | `evidence/b01-render/careers-light-390.png` | 39822 | `f698544493c651257f0b0cafbcb9512e429ccc1abf6f18c9493ee38babca29cc` |
| 5 | `evidence/b01-render/dashboard-dark-1280.png` | 133502 | `7f95973a8ee1c3febf7ac8186c67cd79bda177e2a126a1bb259764beea8f3736` |
| 6 | `evidence/b01-render/dashboard-dark-390.png` | 51688 | `2e26f1ba733453e2446a3f155a10196e4385d2cc6f1e78be68c3a54c922f307f` |
| 7 | `evidence/b01-render/dashboard-light-1280.png` | 167501 | `16ef5fe46ea89e459e135cb16419047a16b89a13619300e51344f97c8589d481` |
| 8 | `evidence/b01-render/dashboard-light-390.png` | 56906 | `fbf7af28ee222362179e5415d2bf3a22f3c9353273d2ea4f695225805c498d9e` |
| 9 | `evidence/b02-render/S-003-dark.png` | 41391 | `a1c02e00f1bc89809be6657e39adfb85dbef1e68d7ab05360382172e0aa67178` |
| 10 | `evidence/b02-render/S-003-light.png` | 47682 | `baf41bcb7d325d0d5d20bcfca770c24ab15587cd59a6ebb07539ffdc25c78fa7` |
| 11 | `evidence/b02-render/S-004-dark.png` | 35894 | `120bfd232f4a2c072cb0c1a78efd04008a02c68ffc719fd363713477a30fa8e9` |
| 12 | `evidence/b02-render/S-004-light.png` | 40326 | `b4e0b53249431d46648b94d507133d0e3eac349ff172f5b0ebc1bde0c761b70d` |
| 13 | `evidence/b02-render/S-012-dark.png` | 69620 | `429da83c7941aa272fc9399ace723bb41ccdce52d5faea49635e80b48cbee110` |
| 14 | `evidence/b02-render/S-012-light.png` | 87511 | `5945d68678c05552ca25882663cd64be2b1efa0b66e59b801a9fdcfc55fff70b` |
| 15 | `evidence/b02-render/S-013-dark.png` | 45142 | `d4b5128c08c19c7cf6532659d559187ab90825acaa3e106ff38752d321908af5` |
| 16 | `evidence/b02-render/S-013-light.png` | 55259 | `e0c8242b8bbd402af175c9cb136d936619f99d1f166c80cec52ec36d31ef35bd` |
| 17 | `evidence/b02-render/S-014-dark.png` | 69633 | `254b48b41dbaaca2daf5765912fa3efd15e0f0d7a99ca80bbd74dfcafd8fa569` |
| 18 | `evidence/b02-render/S-014-light.png` | 74757 | `991a90d94c7048fc05f8cf70fee1bef88fcb8e3e0af8c8ff2ac485c9326b71a3` |
| 19 | `evidence/b03-render/S-015.png` | 70085 | `4325ee84379896e6480fb5be100010a1f11e1c6bb7281fb048eb9fb4310f2afd` |
| 20 | `evidence/b03-render/S-016.png` | 61544 | `21049b1c07f8a3b5c99c897bce7c31d8edf3c4309a1a830562aac9385f891c0b` |
| 21 | `evidence/b03-render/S-017.png` | 64136 | `94761bdf2f7fc15016ceb51a2e55c413b0ac9385363449b64638358205576dc9` |
| 22 | `evidence/b03-render/S-019.png` | 71180 | `3f2ba273315b1fa42daa46417c9be67f0ce708d5ba5919b1059d20cd8acae41e` |
| 23 | `evidence/b03-render/S-020.png` | 48081 | `7a5ca36646048f36f6ad7e9987d113b233bec8f99ea5285b6dc16e2b6de423b9` |
| 24 | `evidence/b03-render/S-021.png` | 69995 | `a379b2e67c2863d83841e9b09f8f3703a644c145688be67aca813d2e3d4181f4` |
| 25 | `evidence/b03-render/S-022.png` | 60414 | `553a2cb4cbe705b0b14d0e28bfb9785742b09e34c66a8d2e816b608ce6719fa8` |
| 26 | `evidence/b03-render/S-023.png` | 62933 | `3027d82877980ca8026581704bc8e21c9726fdc31f05d070f58154e4938f16ec` |
| 27 | `evidence/b03-render/S-024.png` | 64349 | `16c14eadff43f2da377b53e6fcc6b4ef90126d23d85e8c3a427e1c61712d4931` |
| 28 | `evidence/b03-render/S-025.png` | 68752 | `85428e5ccd7e27e5d8905461b1f9136b83730c404afe24eaf904effbcece122f` |
| 29 | `evidence/b03-render/S-026.png` | 52236 | `0119bf9ba85f139eb83e9b51f562719b78549c478cbb15bc619d58ab8aa5dc73` |
| 30 | `evidence/b03-render/S-027.png` | 55181 | `5c8c3af968cde49930e97dea835dcbd9b28186125b1f57b849b0bae0087d52aa` |
| 31 | `evidence/b03-render/S-028.png` | 77767 | `2463933db2c18a664d317152c6de929376950da28e092ac16f7eb32cf8a5a0b2` |
| 32 | `evidence/b03-render/S-029.png` | 63818 | `bfa2e72dd1fb5bdffd3b5e8c58c63752f11d3df44162b5ea9fadcd6d49762a8f` |
| 33 | `evidence/b03-render/S-030.png` | 54199 | `193c9383b8fcb3c4d8ba232aee8205ae50489e68ecebb6ae6c9d58740971e0de` |
| 34 | `evidence/b04-render/board-unity.png` | 73548 | `711d1b6a07f5ad8551b723c33a827c0f35eaf9537480ccb574e8fca03d6c47b3` |
| 35 | `evidence/b04-render/board-ura.png` | 80521 | `be2ed91e7197521aff8e4e6fd31524adf2d3160ab996ecd8cbd87644c3812175` |
| 36 | `evidence/b04-render/events.png` | 61077 | `23327b50f9e717cbfc43510c43e9756c0762f403893268efd49c0abdf1bbafa5` |
| 37 | `evidence/b04-render/matrix.png` | 62655 | `cf67bbd0c96dc4e9ca57a565e002c6ed161249dbb6413c0d7562cfa3eec46e5b` |
| 38 | `evidence/b04-render/shop.png` | 67569 | `ac8a855e0f7c76ac76f2a42ae2acaac9813e33dbfd257d3720a5e4baf6856ecf` |
| 39 | `evidence/b05-render/compare.png` | 33528 | `9fc93cd0b375b84171f1b47558894a4a8aadb2a4411d84b743b8427934ea02ab` |
| 40 | `evidence/b05-render/detail.png` | 43773 | `182c3df8a62ee2bf54ae8a0a78db33110bbf5a01aa37338aed0d03c5411b6652` |
| 41 | `evidence/b05-render/library.png` | 49063 | `fa9a77d7db242b197b4c9a8bf9bf650319b2977fb78dff1f38f273fb3c94698c` |
| 42 | `evidence/b05-render/transfers.png` | 77781 | `c8aba5f133a3b25b534ac27c84f50b0c5b37efe98536509dd9b9044accc2ee2a` |
| 43 | `evidence/b06-render/31.png` | 42449 | `63a6ec1d9c6b66c671fc1eca17a1a58fbd905284af9de9165a75185cd4179a4d` |
| 44 | `evidence/b06-render/32.png` | 51482 | `c6875279c183cf178a7f5a082a53bc1c8172f2b00dca54375ed501fb50a02d16` |
| 45 | `evidence/b06-render/33.png` | 75313 | `2e84adb731ca886655d4f0ed00d279ca9ac42eaae7716f3ba5e2f234acc4ff5d` |
| 46 | `evidence/b06-render/34.png` | 67204 | `6e9eae2e299d1f8978fc0655c9a46199745647a5f5a082a559de4454668b1fbd` |
| 47 | `evidence/b06-render/35.png` | 49629 | `f8ad688e94f8ce3952940fc454309074ba2686b315c20c1eeb284fbd9d228abc` |
| 48 | `evidence/b06-render/36.png` | 37294 | `04d30941e00cdee377380e4ea7b792d17840778f8e11fbcab7ba0bc3b6c12a5f` |
| 49 | `evidence/b06-render/37.png` | 34497 | `7c1fd972492ae836dba4088cf4ecc4c26136901ac7503b88723ddfb359875bfb` |
| 50 | `evidence/b06-render/38.png` | 48477 | `3b218006df41526cac68982f7f15305da926d143e61b2f7b616b1298e9c2f679` |
| 51 | `evidence/b06-render/39.png` | 50792 | `c141db5e3a571d5b7008af12eeb9adc575466d306bafae0eb63c6d2caf50ea63` |
| 52 | `evidence/b07-render/40.png` | 58688 | `7d4053e1b7dfbc76938fc3eebf32106bc3a2ff8014da79a2056ca9ca1b0ee52c` |
| 53 | `evidence/b07-render/41.png` | 35181 | `b664986f26e11cb5c04985139c968ab0375604224c0a8ed8e534db4b5618358b` |
| 54 | `evidence/b07-render/42.png` | 29899 | `855eeee5aaed52e45078f6ceec0ef626829803caa281bfaf01bf5722de7cb4aa` |
| 55 | `evidence/b07-render/46.png` | 36803 | `24b1bf4ded8ca2dc946191153336e4fa95b033148e3f847d59d32683c5c17cf0` |
| 56 | `evidence/b07-render/47.png` | 48683 | `fec1195dda9a0ed5110a7e81e923d2edff24d031eff9149be2d3a964ddc9cafe` |
| 57 | `evidence/b07-render/48.png` | 35821 | `af1f1705d85fe85dcf2b87e495a5f8e6433a484c3fd5ce8d939ce1bfd705d5b6` |
| 58 | `evidence/b07-render/49.png` | 53529 | `1b6dd514fa3ab047f776faa766eea0d70825e47964c65f337ed96fbeb78e7689` |
| 59 | `evidence/b07-render/50.png` | 64862 | `4c0605f0dd629d6d624dc7003590d375343cd074fd677148ddf3c6f798f09db5` |
| 60 | `evidence/b07-render/51.png` | 40791 | `fbd3b1b07e14a7241b1a9a15feafcae5e311d1cb55ec105d94f5a1e33e4d252e` |
| 61 | `evidence/b07-render/52.png` | 44122 | `f81e7d9ea5ce9661d48fc1057521b5e2e63da8949f770e1ad0d2e9cedf5d9fd5` |
| 62 | `evidence/b08-render/help.png` | 49655 | `82b578bfe2c93b4d3a4196f329ded1485a3e8759cc3f50f802fb9a6ddc8f3fcb` |
| 63 | `evidence/b08-render/missing.png` | 23546 | `4021b03bf61234f574ae610cd99c8b0632d9fdca1568293e5e6b92f5ccbc4bae` |
| 64 | `evidence/b08-render/preferences.png` | 50747 | `2ecb0afd92c8ac922e669314495dac6fb5898fbd365d26af3f36a9cf0ec86a24` |
