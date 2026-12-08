# TrainerDesk M4 Product Audit — Task 01

## Identity and purpose

- **Audit ID:** `AUD-20261128-001`
- **Task:** 01 — Frontend Surface Inventory
- **Mode:** M4 product audit scope establishment only
- **Repository:** `D:/Projects/umamusume-laravel13`
- **Revision:** `cae5068e17fd310861e0f13cf9138358b3856b48` (`master`)
- **Audit directory:** `docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/`
- **Output:** [surface-inventory.md](surface-inventory.md), [coverage-matrix.md](coverage-matrix.md), [audit-progress.md](audit-progress.md)

This task defines the future M4 scope. It inventories routes, page templates, shared chrome, workflows, dynamic instances, conditional variants, overlays and fallback surfaces. It does **not** assess usability, accessibility, mechanics, content quality or remediation.

The follow-on M4 assessment scope uses the repository's settled ten-framework set in `docs/framework-ui-ux/design-framework-index-2026-10-21.md`, routed by `_audit-prompt.md` §4. WCAG 2.2 AA is the normative accessibility overlay, reported separately from heuristic findings. M4 coverage is all inventoried screens, workflows, navigation and information architecture. Task 01 did not apply framework rules or report findings. Its future question set is: can a Trainer find and re-enter each major work area; can they complete and resume the documented cross-screen workflows; and how do route, state, scenario and feature conditions change the available surface?

## Baseline and findings of inventory

The read-only `php artisan route:list --json` snapshot returned **116 route records**. The Vue resolver in `resources/js/spa.ts` is a lazy glob over `resources/js/pages/**/*.vue`; that tree contains **58 top-level page components** and **4 Cockpit panel components**. Three shared layouts provide the application, career and setup shells. Three Blade error documents (`404`, `419`, `500`) are separately inventoried because they are not ordinary Vue page routes.

The product workflow index documents 11 system flows, including internal fetch-pipeline and API flows. This audit assigns **12 frontend workflow IDs** to the user-facing paths and cross-screen tasks in scope; internal API and fetch-pipeline flows are excluded from the browser UI surface count.

## Evidence status

- **Repository and implementation evidence:** source-mapped at the revision above; working tree was already dirty before this task. See `audit-progress.md` for counts and limitations.
- **Runtime:** `APP_URL` is `http://127.0.0.1:8000`. A read-only request to `/up` timed out after four seconds. No application page was opened. Database-backed sessions and cache are configured, so page GETs were not issued under the read-only boundary.
- **Asset delivery:** `resources/views/app.blade.php` uses Laravel `@vite` for `resources/css/app.css` and `resources/js/spa.ts`; `public/hot` was absent and `public/build/manifest.json` was present. This establishes the configured built-asset path from source and disk only; HTTP asset delivery was not observed.
- **Rendered inspection:** not performed. All state, viewport, theme, keyboard, zoom and overlay interaction checks remain pending in the coverage matrix (`UNMEASURED` at runtime).

## Stable identifiers and use

`S-001`–`S-058` identify page-template surfaces, not database rows. A route that shares a Vue template is recorded as an alias or dynamic route instance on the same surface. `W-01`–`W-12` identify user-facing workflows. `C-01`–`C-06` identify shared/conditional surfaces that do not own a standalone Vue page route. `E-01`–`E-03` identify framework error documents.

The proposed audit order is grouped into batches in `surface-inventory.md`. Subsequent M4 assignments should use this directory and these IDs, and update `audit-progress.md` as each authorized batch completes.

