# B-05 | Completion and Veterans
2026-11-28T12:35:21.971Z, Chromium 153.0.8010.12, master `cae5068e17fd310861e0f13cf9138358b3856b48`. Direct local Playwright. Read handlers: VeteranController::index/show/compare; TransferRequestController::index. Selection/filter/tab changes local or GET only. No career completion, save, offer, withdrawal or completion of transfer.

|Surface|Result|
|---|---|
|S-026|B-03 result evidence and F05 retained. New same-record comparison: all five final stats agree with the Veteran reached via its linked career.|
|S-027|B-03 completed-career Save Veteran evidence reused. No new save or duplicate attempt. Eligibility after transitions remains unmeasured.|
|S-053|Eight filed records. Filtering by an unmatched trainee reported zero of eight. Two distinct selectable rows have identical accessible labels (F07).|
|S-054|Detail identifies originating career and distinguishes recorded stats from unrecorded parents, sparks and last-turn values. Five final stats match the linked result. No tag, transfer or record changes.|
|S-055|Empty comparison explains how to select up to six; one selection and two-column comparison rendered. Two distinct Vodka careers share identical column headings (F07).|
|S-056|Offered, Completed and Withdrawn tabs each showed zero and a status-specific empty message. UI explains completion permanently removes a Veteran and does not pay a wallet. No populated eligibility or outcome verified.|

**Verdicts:** S-026 retains FAIL (F05). S-053/S-055 FAIL on identity presentation (F07). S-027/S-054/S-056 BLOCKED for full acceptance; all partial. No wrong-record association established. Selected via distinct library records, not name matching. Linked URA result and Veteran show Speed 767, Stamina 410, Power 769, Guts 324, Wit 253. The absent parent/spark notice is not evidence that the game awarded none. No source from which to verify unrecorded ancestry. Published career reference is not trainer-recorded history.

**Responsive/accessibility:** four new screens × four widths × two computed themes, 900px height, DPR 1. No document overflow at default text size. Doubled root text at 320px: library 370px, detail 320px, compare 372px, transfers 342px; consolidate as enlarged reflow observations, not inferred loss. Four 390px light full-document axe scans (2A/AA, 2.1A/AA and 2.2AA tags), zero reported violations. Duplicate names evaluated manually on actual distinct records. No console errors, blocked requests or HTTP failures during sweep. Actual AT announcements, all focus/contrast and native zoom on these pages unmeasured. Filtered no-match state is not an empty library. Populated transfer tabs, reward calculation, irreversible outcomes and success feedback remain UNMEASURED.

[Measurements](measurements.json) · [Matched stats, selection labels and transfer states](paired.json) · [Filtered/single selection](recovery.json).
- [compare](compare.png)
- [detail](detail.png)
- [library](library.png)
- [transfers](transfers.png)