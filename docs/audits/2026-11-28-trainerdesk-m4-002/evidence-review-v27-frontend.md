# Evidence review V2.7 — AUD-20261128-002 (Frontend scope, file-level)

Date: 2026-11-30. Reviewer: Frontend. Read-only. Baseline of record `cae5068e`; compared source = integration branch `integration-v27-ec08be7d`, HEAD `ec08be7d5613d34bc28110037eecbcb274d2e991`, tree `2122133eb21b7c695f9015341afae6c2dbfd3a45`.

No OD-F relocation found: canonical material is still `docs/audit/2026-11-28-trainerdesk-m4-002/`; no `docs/audits/2026-11-28-trainerdesk-m4-002/` copy exists.

## A. Recursive inventory (188 files, counted not estimated)

| Directory | Files | Breakdown |
|---|---|---|
| `errors/` | 1 | 1 md (`B-08.md`) |
| `shared/` | 1 | 1 md (`B-08.md`) |
| `flows/` | 12 | 12 md (`W-01`..`W-12`) |
| `pages/` | 58 | 58 md (`S-001`..`S-058`) |
| `evidence/` | 116 | 14 md inside evidence + 64 png + 38 json; subdirs `b01-render` 20, `b02-render` 15, `b03-render` 21, `b04-render` 8, `b05-render` 8, `b06-render` 14, `b07-render` 14, `b08-render` 8, `final` 5, plus `b01-live-preflight.md`, `baseline.md`, `surface-map.md`. Tree-wide md is 86 = 58 pages + 12 flows + 2 shared/error + 14 evidence |

Integrity: 64/64 PNG carry valid signature; dimensions 390x900 (60) and 1280x900 (4). 38/38 JSON parse. 0 unreadable, 0 zero-byte, 0 duplicate SHA-256 within the set.

Limitation: this session has no image-analysis tool, so PNG *content* was not visually inspected here; integrity and dimensions were. Content-level screenshot review stays with UX/Infrastructure.

## B. Frontend disposition of the eleven historical findings at `ec08be7d`

| ID | Historical site (audit) | Current source evidence | Disposition |
|---|---|---|---|
| F01 | `TeamOverview.vue` bare N/A | `title=` on all absence sites | corrected in source |
| F02 | `Dashboard.vue:780` sub-44px summary | `inline-flex min-h-11 items-center` | corrected in source |
| F03 | `scenarios.ts` "model layer" | string absent | corrected in source |
| F04 | `ConfirmDelete.vue` Cancel URL | `run_url` present | corrected in source |
| F05 | `Result.vue` dl content model | 4 `<dl>`, 0 `<p>`/`<div>` siblings of `dt/dd` | corrected in source |
| F06 | countdown certainty | `TeamPanelBuilder` headline uses `reached`, both readings kept | corrected in source (Backend R05) |
| F07 | Veteran label collision | unchanged producer | still present, Backend-owned |
| F08 | guest checkbox accessible name | `label` + `:for="checkboxId"` + `:id` | corrected in source |
| F09 | `AncestryNode.vue` `li` in `li` | node body is `<div>` | corrected in source |
| F10 | "Romanisation row holds `va_*`" | `Catalog/Show.vue:289` own row, `va_ja`/`va_en` handled at 277-284 | corrected in source |
| F11 | race candidate trainee guidance | queue copy "any record", detail entity-neutral | corrected in source |

Regression coverage: none of F01-F06/F08-F11 has a structural or rendered assertion; F06 has numeric countdown assertions only. `UiHygieneTest` covers bare `N/A` and identifiers, not dl/list structure or target size.

## Erratum status (updated 2026-11-30, additive)

The seventh-erratum claim in this file (F10 citing `Legacy/RecordDetail.vue:63`) is **withdrawn**. Verification against `findings-register.md` and `TECH-20261128-001/findings-register.md` shows both cite `Catalog/Show.vue`, which exists. See `errata-additive.md` R-1. The F10 row in §B stands as corrected in source.

## C. Additional erratum (7th)

TECH-008/F10 cites `resources/js/pages/Legacy/RecordDetail.vue:63`. That file does not exist at `cae5068e`, `88d52972` or `ec08be7d`; the real site is `resources/js/pages/Catalog/Show.vue:277-289`. Original text preserved; additive correction only.

## D. Unregistered observations still relevant (from `flows/`, `pages/`)

1. `W-02`/`S-005..S-011`: setup GET mutates draft state — already TECH-016, held by OD-V27-06.
2. `W-03`: acknowledgement cannot override missing snapshot data — no finding id, source behaviour unchanged, needs UX ruling.
3. `W-11`: no-match branch observed, verdict never submitted — unmeasured acceptance, not a defect.
4. `errors/B-08.md`: E-02/E-03 (419/500) source-only, no rendered verdict — outstanding rendered acceptance.
5. `shared/B-08.md`: C-04 six-step rail unrendered — outstanding rendered acceptance.

## E. Outstanding rendered/runtime acceptance (unchanged)

Gate #294 and Hold #234 still block: all 51 rendered pages, 12 workflows, 3 error surfaces, 400% zoom, EVA01 theme, screen-reader behaviour. Source correction is not rendered acceptance and is not claimed as such.

## F. Residual action register (frontend-owned)

| Action | Owner | Status |
|---|---|---|
| Structural assertions for F01/F02/F05/F08/F09 (dl, list, target size, accessible name) | Frontend | not started, no authorisation |
| Copy/vocabulary assertion extension for F03/F12-class wording | Frontend | not started |
| Re-acceptance of `ec08be7d` | Fullstack | requested #705 |
| Producer contract for ShopItems/Sparks rows | Backend | open |
| TECH-007 discriminator | Backend | open, OD-V27-03 |
| TECH-013/014 contract remediation | Backend | open, OD-V27-04 |
| TECH-016 | Backend+Fullstack | held, OD-V27-06 |
| Rendered acceptance package | UX + Infrastructure | gated |

## G. Executive summary

188 artifacts, all readable, no duplicates, no broken references found within the five directories. Every material frontend observation maps to one of the seventeen deduplicated groups; no new frontend finding is substantiated. Eleven findings are source-corrected at `ec08be7d`; F07 remains Backend-owned; regression coverage for structural accessibility is absent; rendered acceptance remains wholly outstanding under gate #294. One new documentation erratum (F10 path) is reported without rewriting the original register.