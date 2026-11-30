# Evidence review V2.7 — content-level (UX scope)

Date: 2026-11-30. Reviewer: UX (this session). Read-only. Source compared: `ec08be7d5613d34bc28110037eecbcb274d2e991`. Companion to `evidence-review-v27-frontend.md` (inventory + integrity, 188 artifacts); hashing and enumeration are not repeated here.

## 1. Capability blocker (reported, not worked around; no change)

Visual inspection of the 64 PNGs is **COMPLETE** (independent reviewer, 2026-11-30, `evidence-review-v27-visual.md`); the original blocker text below is retained as the historical record. This session has no image-analysis or vision tool: the toolset exposes file, search, web, kanban, MCP and code execution only, and `read_file` refuses binary. PNG signature/dimension validity from the Frontend pass is not a substitute and is not presented as inspection. Precise blocker: no vision-capable tool in this profile; requires a vision-enabled session or owner-supplied review. Screenshot-by-screenshot register therefore has 64 rows at UNMEASURED-NOT-INSPECTED, each still mapped to page/batch/finding from the Markdown and JSON evidence.

## 1. Counts actually reviewed (content)

| Material | Reviewed | Method |
|---|---|---|
| `pages/*.md` | 58/58 | full text read, observations extracted (subtotal 124 non-image) |
| `flows/*.md` | 12/12 | full text read |
| `shared/B-08.md`, `errors/B-08.md` | 2/2 | full text read |
| `evidence/**/*.md` | 14/14 | full text read (b01–b08 READMEs, `baseline.md`, `surface-map.md`, `b01-live-preflight.md`, `final/*`) |
| `evidence/**/*.json` | 38/38 | parsed, keys and measurement values read |
| `evidence/**/*.png` | 0/64 | blocked (see §0) |

## 2. Targeted resolutions

**W-03 acknowledgement vs missing draft — not a defect.** Approved wizard semantics: a snapshot is recordable only from a complete draft; the Review screen's acknowledgement is a UI confirmation, not an override. Source at `ec08be7d`: `SetupDraft` exposes `traineeRecorded()`, `scenarioRecorded()`, `buildTarget()`, `deck()`, `saved()` and the controllers gate on those; no code path lets an acknowledgement bypass a missing draft. The historical report's "acknowledgement cannot override missing draft" is correct behaviour and needs no change. Residual: end-to-end progression still UNMEASURED (blocked by TECH-016 GET mutation).

**E-02/E-03 (419/500) — limitation, not defect.** `resources/views/errors/419.blade.php` and `500.blade.php` exist at `ec08be7d`; the audit correctly recorded them source-only with no live verdict. Outstanding rendered acceptance, no source action.

**C-04 six-step rail — unrendered, blocked by TECH-016.** `S-005`–`S-011` are BLOCKED because each wizard GET calls `markVisited` (7 call sites, 6 steps). Rail coverage cannot be measured until OD-V27-06 implementation is authorised. No new requirement.

**Omitted-observation check.** No substantive observation in `pages/`, `flows/`, `shared/`, `errors/` lacks a home: each maps to F01–F11, to a recorded limitation (first-pass walkthrough A–H unmeasured, 419/500 source-only, EVA01 unmeasured), or to TECH-016. Two items are preferences/limitations rather than defects: the S-003 "source before import instructions" ordering note and the S-004 "combined trainee/costume control" note. Neither is promoted to a finding.

## 3. Screenshot register status

64 rows exist in the Frontend inventory with path, bytes, SHA-256, batch and dimension. Content columns (visible state, concern, finding, unregistered observation) are UNMEASURED-NOT-INSPECTED for all 64. Correlations that do exist come from the Markdown/JSON, e.g. `evidence/b03-render/S-015.png` ↔ S-015 F06 countdown certainty; `evidence/b02-render/*` ↔ S-003/S-004 F03 and import ordering.

## 4. Current-implementation correspondence

F01–F06 and F08–F11 source-corrected at `ec08be7d` (verified in the Frontend pass). F07 Backend-owned, still present. Historical screenshots are not evidence of current behaviour and are not used as such.

## 5. Outstanding acceptance (owners)

| Item | Owner | Status |
|---|---|---|
| 64-screenshot visual review | vision-capable session / UX | blocked, capability |
| Rendered acceptance 51 pages, 12 workflows, 3 error surfaces | UX + Infrastructure | gate #294 |
| 400% zoom, EVA01, screen reader | UX | gate #294 |
| Six-step rail coverage | UX | depends TECH-016 |
| Structural a11y assertions (F01/F02/F05/F08/F09) | Frontend | not authorised |

## 6. Executive summary

Content review covered 124 of 124 non-image artifacts (58 pages + 12 flows + 2 shared/error + 14 evidence Markdown + 38 JSON); 0 of 64 screenshots (no vision tool). Erratum to this file's earlier "92 of 92" and the interim "132": both were counting slips. Measured: evidence Markdown is 14 (not 22), so non-image = 58 + 12 + 2 + 14 + 38 = 124, and 124 + 64 = 188. W-03 is approved behaviour, E-02/E-03 are a recorded limitation, C-04 is blocked by TECH-016, and no unregistered requirement was substantiated. The only new demand this review creates is capability: a vision-enabled reviewer for the 64 historical captures.