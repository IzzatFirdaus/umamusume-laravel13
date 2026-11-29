# Coverage — AUD-20261128-002

Final per-surface [acceptance ledger](evidence/final/dispositions.md) supersedes initial pending descriptions.

**Current disposition:** B-01 resize/zoom cells measured for both routes; broader state and interaction coverage remains partial. [B-01 closeout](evidence/b01-render/closeout.md).

Source inventory IDs retained from AUD-20261128-001. PEND = NOT_STARTED, originally all rendered dimensions UNMEASURED. Per-surface checkpoints below supersede initial status only where explicitly measured.

Batch membership follows evidence/surface-map.md §9, including overlapping scenario and closure checks. Per-page checkpoints retain their original capture labels; this matrix governs scheduling. B-01 pilot only: S-001/S-002 and applicable C-01/C-02. Pilot now rendered under expanded ordinary-browsing authority. Earlier blocker below is historical. See [pre-flight](evidence/b01-live-preflight.md). Synthetic browser measurements do not advance any product row.

## Required inspection dimensions

For every page, record applicable empty, loading/refresh, populated and error/refusal states; light and dark theme; widths 320, 390, 768 and 1280 px; keyboard-only operation; 200% text resize; 400% zoom where required; open/closed tabs, dialogs, drawers, disclosures and popovers; dynamic route and scenario/feature variants; route entry/deep-link behavior; and rendered evidence reference. Error templates and non-page transitions are included in the inventory but do not pretend to be Vue pages.

Matrix state columns group related tests for compactness: **states** = empty/loading/populated/error; **themes** = light/dark; **widths** = 320/390/768/1280; **keyboard** = keyboard-only route and control operation; **resize/zoom** = 200% text / 400% zoom; **overlays** = tabs/dialogs/drawers/disclosures/popovers; **variants** = dynamic and conditional scenario/feature branches; **rendered** = direct browser evidence. Only explicitly measured pilot rows advanced.

| Surface | Batch | Source route/component | Navigation & deep link | States | Themes | Widths | Keyboard | Resize/zoom | Overlays | Variants | Rendered evidence |
|---|---|---|---|---|---|---|---|---|---|---|---|
| S-001 Dashboard | B-01 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-002 Career list | B-01 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-003 Compatibility run create | B-02 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | MEASURED | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-004 Historical import | B-02 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | MEASURED | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-005 Setup scenario | B-02/B-04 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | COND | UNMEASURED |
| S-006 Setup trainee | B-02 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | COND | UNMEASURED |
| S-007 Trainee profile | B-02 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | COND | UNMEASURED |
| S-008 Setup build target | B-02 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | COND | UNMEASURED |
| S-009 Setup legacy | B-02 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | COND | UNMEASURED |
| S-010 Setup deck | B-02 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | COND | UNMEASURED |
| S-011 Setup preflight | B-02 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | COND | UNMEASURED |
| S-012 Snapshot entry | B-02 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | MEASURED | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-013 Snapshot form | B-02 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | MEASURED | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-014 Snapshot review | B-02 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | MEASURED | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-015 Career Cockpit | B-03/B-04 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-016 Run settings | B-03 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-017 Team editor | B-03 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-018 Scenario detail | B-04 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-019 Training decision | B-03/B-04 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-020 Race decision | B-03/B-04 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-021 Race planner | B-03/B-04 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-022 Event decision | B-03 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-023 Inheritance event | B-03 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-024 Skill planner | B-03 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-025 Career timeline | B-03 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-026 Career result | B-03/B-04/B-05 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-027 Save Veteran | B-03/B-05 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-028 Run deck builder | B-03 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-029 Delete confirmation | B-03 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-030 Turn correction | B-03 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-031 Legacy index | B-06 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-032 Legacy builder | B-06 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-033 Legacy compare | B-06 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-034 Trainee catalog (`/umamusume`) | B-06 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-035 Trainee detail | B-06 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-036 Skill catalog | B-06 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-037 Skill detail | B-06 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-038 Support-card catalog | B-06 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-039 Support-card detail | B-06 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-040 Database hub | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-041 Race catalog | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-042 Race detail | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-043 Scenario matrix | B-07/B-04 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-044 Event reference | B-04/B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-045 Shop-item reference | B-07/B-04 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-046 Spark reference | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-047 Source directory | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-048 Database skill reference | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-049 Database card reference | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-050 Trainee database area (`/database/trainees`) | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-051 Review queue | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-052 Review detail | B-07 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-053 Veteran library | B-05 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-054 Veteran detail | B-05 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-055 Veteran comparison | B-05 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-056 Transfer requests | B-05 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-057 Preferences | B-08 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| S-058 Help | B-01/B-08 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| C-01 Global shell | B-01 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| C-02 Mobile navigation / More | B-01 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| C-03 Career shell | B-01 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| C-04 Setup shell | B-01 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | COND | UNMEASURED |
| C-05 Scenario panel shell | B-04 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| C-06 Embedded Cockpit panels | B-04 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| E-01 404 document | B-08 | OBSERVED_SOURCE | PARTIAL | PARTIAL | BOTH | ALL FOUR | PARTIAL | PARTIAL | PARTIAL | PARTIAL | OBSERVED_RENDERED |
| E-02 419 document | B-08 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | N/A | N/A | UNMEASURED |
| E-03 500 document | B-08 | OBSERVED_SOURCE | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | BLOCKED | N/A | N/A | UNMEASURED |

## Workflow coverage register

| Workflow | Batch | Entry/exit and branch coverage | Status |
|---|---|---|---|
| W-01 Navigation | B-01 | Desktop rail, mobile bar/More, Help, direct entry, back/forward and route context | PARTIAL |
| W-02 New career wizard | B-02 | Six steps, draft continuity, profile detour, validation, preflight exit and resume | PARTIAL |
| W-03 Snapshot | B-02 | Entry, form, review with/without draft, create and resulting Cockpit | PARTIAL |
| W-04 Historical import | B-02 | File input, parse/validation, preview, confirm/cancel, resulting run | PARTIAL |
| W-05 Career workspace | B-03/B-04 | Cockpit entry, each decision branch, save/return, correction and safe exits | PARTIAL |
| W-06 Completion and Veteran save | B-05 | Eligibility/refusal, result, save, duplicate/existing record and return | PARTIAL |
| W-07 Veteran library and transfer | B-05 | List/detail/compare, request states, completion/withdrawal outcomes | PARTIAL |
| W-08 Legacy Lab | B-06 | Index, builder, dynamic run, compare, save/return and confirmation branch | PARTIAL |
| W-09 Catalog browsing | B-06 | Search/filter/detail, provenance, compare, database alias, carry into setup | PARTIAL |
| W-10 Database browsing | B-07 | Hub, eight reference areas, detail and row drawers | PARTIAL |
| W-11 Match review | B-07 | Queue filters, detail, resolve/reopen, bulk and empty states | PARTIAL |
| W-12 Preferences and Help | B-08 | Preference edit/save, export/backup, Help entry and jump/return paths | PARTIAL |

## Non-page route coverage

| Route family | Associated workflow/page | Required later treatment | Status |
|---|---|---|---|
| All write/mutation routes | Relevant S/W above | Observe outcomes only when the authorized workflow reaches them; do not independently count as screens | PEND |
| `runs.show` redirect | W-05 | Verify legacy deep-link redirect and destination | PEND |
| `runs.export`, `preferences.export` | W-05/W-06/W-12 | Verify initiating control and download response safely | PEND |
| `runs.advisor-analysis` JSON, feature-gated | S-015 | Verify whether any visible affordance exists, and treat JSON errors as conditional response states | PEND |
| `/api/v1/*`, artwork/storage, `/up`, Inertia devtools | Out of page scope | Keep as route boundaries; inspect only if later M4 scope explicitly includes APIs/assets/tooling | N/A |
