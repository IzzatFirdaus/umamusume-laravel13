# Trainer Desk v3.0.0 · Career, deck recovery and mobile reflow

**PARTIAL — HOLD — NOT RELEASE QUALIFIED.** A Trainer can now arrow through turn choices without leaving Training. Failed card replacements retain the edited level. Enlarged mobile labels stay legible. The Pro Shop distinguishes the published rotation from a missing countdown.

## A–B · Reconciliation and delivery

[Development branch](https://github.com/IzzatFirdaus/umamusume-laravel13/tree/codex/cloud-4e9f4955) · [Previous cycle](sitrep-2026-12-15-career-visual.md) · [Earlier baseline](sitrep-2026-12-15-frontend-rendered.md) · [Reproduction and integrity](../audits/2026-12-15-interaction-lab/README.md)

The clean initial checkout was work at 770c5356. Remote HEAD f11b571e218380654d928f1445b88297315c6ac4 already included six commits after f22d7cb7. Switched to that fetched candidate. Both earlier checksum lists verified. The baseline build reproduced cc2245f0. No change to the lockfile or qualification gates. The V5 attachment pointer had no readable file in the workspace. The explicit task and accessible repository governance supplied the working instructions.

| Pushed increment | Scope |
|---|---|
| 8071df7a | Training keyboard behavior and Cockpit objective headers |
| 79dbf0df | Deck interruption and rapid replacement |
| f47ab129 | Shared heading and navigation reflow |
| 32cf20bec07393c29a3417e293cf47507a9b0167 | Scenario board fixtures and Pro Shop display, final product source |

The evidence commit is the first commit containing this report. Final private manifest SHA-256 **f6342e4c27f3097d9a80c05a49ae931df5c22ad386b237868b975dcf21ed1b17**. Observed entries include app-DMZJFzzc.css, spa-DuxhVQO1.js, Cockpit-B8guI5nE.js, TrainingDetail-D9bd9d7D.js, ScenarioDetail-BDxmloP3.js, Builder-CMowrK4o.js and Edit-C1M55zvh.js. [Response digests](../audits/2026-12-15-interaction-lab/assets.json) and [run records](../audits/2026-12-15-interaction-lab/runs.jsonl) identify individual samples. All 62 distinct paths in the final run records matched the private build. The original ignored public/build was restored. The measured assets remain under .scratch-uma/final/public/build in Cloud. These do not diagnose the Lenovo on port 8000. The [existing Windows checks](sitrep-2026-12-15-preferences-evidence.md#verification-and-windows-handoff) still apply.

## C–F · Screen findings and full-resolution comparisons

All paired after frames use 32cf20be, Standard, no character accent and native 100% zoom. Azure Daybreak is light and Midnight Circuit is dark. Desktop sidebar expanded. Mobile uses the fixed bottom navigation. All values are synthetic fixture inputs.

| Task and baseline | Before | After | Observed result |
|---|---|---|---|
| URA turn 29, 320×900 dark, f11b571e, Space on Speed then two ArrowDown presses | [Outcome](../audits/2026-12-15-interaction-lab/arrows-before.png) | [Power](../audits/2026-12-15-interaction-lab/arrows-after.png) | Focus used to jump to the outcome heading. It now follows native selection through Stamina to Power. The Race destination is a button outside the radio group. |
| Same Training fixture, 1440×900 light, initially unselected | [Actions](../audits/2026-12-15-interaction-lab/training-before.png) | [Actions](../audits/2026-12-15-interaction-lab/training-after.png) | Five training options, absent Guts level, comparison, Rest, required totals and the guarded race destination. The outcome stays in flow. |
| URA turn 28, BAD, 64 Energy and 375 SP, 1440×900 light, f11b571e | [Advisor](../audits/2026-12-15-interaction-lab/cockpit-before.png) | [Advisor](../audits/2026-12-15-interaction-lab/cockpit-after.png) | More space separates the action and obligations. The named table now relates each value to its column and row group. |
| Equip Card Two after editing Slot 1 from 32 to 35, connection reset, 8071df7a, light | [320×900](../audits/2026-12-15-interaction-lab/deck-320-before.png) · [1440×900](../audits/2026-12-15-interaction-lab/deck-1440-before.png) | [320×900](../audits/2026-12-15-interaction-lab/deck-320-after.png) · [1440×900](../audits/2026-12-15-interaction-lab/deck-1440-after.png) | Empty level and silent failure became retained 35 and a focused recovery message. Pending Save is disabled. |
| Preferences, 200% root font stress, 79dbf0df | [320×568 light](../audits/2026-12-15-interaction-lab/text-before.png) · [320×210 dark More](../audits/2026-12-15-interaction-lab/menu-before.png) | [Title and labels](../audits/2026-12-15-interaction-lab/text-after.png) · [More](../audits/2026-12-15-interaction-lab/menu-after.png) | Document width 380→320. The shared title can break a word. Navigation wraps onto two rows with 44px targets and the open list fits above it. |
| Trackblazer partial catalogue, turn 24 purchase, unknown reset, f47ab129 dark | [320×900](../audits/2026-12-15-interaction-lab/shop-320-before.png) · [1440×900](../audits/2026-12-15-interaction-lab/shop-1440-before.png) | [320×900](../audits/2026-12-15-interaction-lab/shop-320-after.png) · [1440×900](../audits/2026-12-15-interaction-lab/shop-1440-after.png) | Previously adjacent words now separate the six-turn cycle and missing reading. The panels keep their measured document heights. |

Other states include a [390px fresh run](../audits/2026-12-15-interaction-lab/new.png), [Our Grand Concert observation](../audits/2026-12-15-interaction-lab/concert.png), [two obligation groups at 1280 EVA-01](../audits/2026-12-15-interaction-lab/both-groups.png) and [Unity Cup team race, progress, grades and rank](../audits/2026-12-15-interaction-lab/unity.png). An exploratory fixture paired C with a missing level, which the component reads as above the ladder. Discarded that invalid input and supplied C, level 3 and the flattened config ladder. Neither the fixture nor the app introduces outcome predictions.

[Wide Preferences at 1920×1080](../audits/2026-12-15-interaction-lab/preferences.png) retains the seven cards, committed caps, natural heights, tile floor and single Save. Prior spacing and explanation variants remain documented in the previous cycle. Review found no reason to change spans. Uneven lower card edges and scrolling back to Save remain trade-offs. A wrap-only mobile trial obscured focused content. The implemented variant uses a fixed target floor and positions More relative to the actual bar. No new composition approval requested.

## G–H · Coverage and journeys

[58-target matrix](../audits/2026-12-15-interaction-lab/coverage.md). 195 Vue files, 130 shared components, 62 page-directory files less four nested Cockpit panels. All 58 rendered again at f47ab129. The matrix distinguishes cumulative human samples from the latest scoped reruns. **Zero integrated acceptances.** The final product change was confined to Trackblazer and the lab.

- Training at 320, 390 and 1440 verified that arrows wrap from Rest without a prompt. Explicit Race activation and [dismissal](../audits/2026-12-15-interaction-lab/cancel.png) left Speed selected and focus on Race. Earlier arrow navigation itself opened the prompt. Number 2 still moves focus to Recorded outcome from the page. Enter on comparison opens it. Enter from the heading now runs native required-field checks. Existing page shortcuts stand down while input elements including radios have focus.
- Deck replacement now clears a level only when the returned card identity changes. [Retry](../audits/2026-12-15-interaction-lab/retry.png) cleared the previous card's level and focused Slot 1. Immediate Equip during Slot 2 targeting preserved both card IDs. No save was posted. [Shop input](../audits/2026-12-15-interaction-lab/purchase.png) took Vita 20 and Tab reached cost. No purchase was submitted.
- Repeated the synthetic six-stage setup, refusal, validation and retry through [incomplete Preflight](../audits/2026-12-15-interaction-lab/preflight.png) at 320 and 1440. Preferences replayed pending, validation, non-advancing receipt and retry at 320, 390 and 1440. Also exercised event invalidation, planner selection and clearing, target removal, and Help disclosure. Setup creation, cancellation, full draft resumption and real persistence remain open.

## I–J · Accessibility, framework and research

The final 23 axe scans returned no violations. All left color contrast incomplete. Five populated Cockpit cases cleared the prior table finding. The dual-group case includes an undated objective. Six Planner AX samples contain two tables, ten column headers and six row headers. [18 pixel and semantic samples](../audits/2026-12-15-interaction-lab/contrast.jsonl) cover Preferences, Build Target and Planner across four themes plus two accent combinations. Minimum sampled enabled text ratios were 4.733 light, 5.550 dark, 4.537 Dreamer's Dawn and 5.100 EVA-01 rounded. Minimum sampled ring ratio was 5.133. Compare unrounded ordinary text with 4.5 and large text and applicable indicators with 3. Inactive controls are exempt. Center sampling cannot certify every translucent surface, backdrop, state or disabled control's legibility.

Native Chromium zoom via profile preferences produced DPR 1, 2 and 4 with CSS widths 1280, 640 and 320. Preferences, Training, Cockpit and Planner each fit at all three levels. [200%](../audits/2026-12-15-interaction-lab/Preferences-Edit-x2.png) · [400% Training](../audits/2026-12-15-interaction-lab/Career-TrainingDetail-x4.png) · [400% More](../audits/2026-12-15-interaction-lab/Preferences-Edit-x4-more.png) · [last link](../audits/2026-12-15-interaction-lab/more-last.png). All six links received focus and center hits at both enlarged levels. Escape returned focus. Separately, 100%, 150% and 200% root text at 320×568, 390×844 and 320×210 yielded 24 in-document Tab stops per case through Save. A short viewport leaves little initially visible content. Center hits do not guarantee every label is wholly visible.

M1 results are in each commit body. M2 measured screens, M3 exercised recovery and M4 reconciled unique targets. Applied the [framework index](../framework-ui-ux/design-framework-index-2026-10-21.md), [audit prompt](../framework-ui-ux/_audit-prompt.md), PRD career scope, SCR-CAR-007/011/012 and SCR-SYS-002, DESIGN tokens, ADRs 0007, 0020 and 0023 and [revision record](UIUX-REVISION-RECONCILIATION-2026-11-26.md). R01/R03 cover heading and card rhythm, R02 color, R04/R08 selection and recovery, R05 grouping, R06 reduced-motion contexts, R07 target geometry, R09 recorded versus unknown values. The 44px house floor is separate from WCAG 2.2 AA 2.5.8's 24px criterion with exceptions. [WAI table guidance](https://www.w3.org/WAI/tutorials/tables/multi-level/) and [radio guidance](https://www.w3.org/WAI/ARIA/apg/patterns/radio/) are implementation references. No new framework or owner policy was needed.

## K–L · Review and regression

Independent reviewers inspected actual frames and measurements. Accessibility review caught misclassified group headers, verified the corrected roles and flagged the Shop wording. The deck reviewer reproduced lost levels and found that the first pending guard dropped rapid Equip. The corrected request ordering and matched frames were rechecked. Preferences review rejected the wrap-only alternative and caught cropped zoom images. Replaced those with full browser-surface captures. Reviews were scoped to the relevant increments. No independent release sign-off.

[Native 20/20](../audits/2026-12-15-interaction-lab/native-tests.txt), registered 5/5 including Preferences negative controls, strict vue-tsc and tsc passed. Vite 7.3.7 compiled 996 modules with the inherited unresolved backdrop URL warning. UI lint exited zero with 453 inherited findings. Working-tree citation census 706 of 708, zero untracked citations. No changes to thresholds, assertion floors, citation allowlist or dependency identities. Isolated PHP was used only by the pre-existing pure normalization parity test. No application kernel, database, migration, protected records, scheduler, live provider, integrated browser suite or operational refresh.

## M–N · Hold and next executable work

P0 and S1 HOLD. Hold #234 and Gate #294 active. All 35 PRD requirements, 19 checkpoints and eight B1 cases retained. B1 **0/8 witnessed**. Decision D excluded. Exact nine-package adoption and case 8 amendment await ratification.

1. Supply complete synthetic Preflight and draft payloads. Probe cancellation, resumption, field correction and the creation boundary without creating a run.
2. Populate RaceDecision and Trackblazer grade and rival panels. Verify stale selections, removed cards, purchase validation, pending controls and retry. Exercise Timeline and Result actions.
3. Extend background sampling to multiple glyph positions on Career and deck cards. Test sticky action bars and dialogs with native zoom, long labels and artwork failures. Keep Windows verification, real writes and B1 witnessing separately gated.
