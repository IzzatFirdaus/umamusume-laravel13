# Audit report - Trainer Desk, from setup to a saved career

## 1. Identity

**AUD-20261218-001 · 18 December 2026 MYT · M4 product review with M2 screen checks, selected M3 journeys and accessibility checks · Rendered evidence PARTIAL**

The Trainer's questions guide the review. Can I resume the right career, tell what I picked, reach the next action on a phone, correct mistakes, and know whether a change stuck? Can I return to the same list or leave a menu without leaving my task?

The scope covers the local Laravel site at http://127.0.0.1:8000/, its 58 routed Vue pages, three error views, shared navigation and relevant nested states. The review examines UI and task continuity. It excludes data reconciliation, recommendation accuracy, destructive tests, source changes, packaging and release qualification. The notes in the inventory describe what was visible and what still needs testing.

Source reference is local `master` at `3746916ff1c61b1671cf68adb6036e6d67b4cc33`, tree `c83f8b4ea4524ba8c6a68b759028bd86711a71d9`. The pre-existing working tree has a modified bootstrap/app.php, two untracked 17 December reports and an untracked native PHP build directory. No association of the running server with a frozen build was established. The local public/build/manifest.json SHA-256 was `2F3677472633DB95B5C628C6F7978B53158D2B2C72D9F8FBF415E2249415892D`. This identifies the file on disk only.

## 2. Executive summary

- **Comparison can lose the task twice.** A valid comparison appears well below the button. Paging can then leave two selected IDs but zero comparison columns.
- **Escape leaves Training.** Dismissing More on mobile also went back to Cockpit. A user should be able to dismiss one layer at a time.
- **Some success and retry messages promise more than the response establishes.** A priority-only target can become null, and a lost event response cannot prove that nothing was saved. These are source findings.
- **Page width is only one test of usability.** At 320 px the two Legacy assignments were 10,184 px apart. Keep the detailed editor and give the Trainer a direct way between choices.
- **Largest unmeasured risk** is an interrupted write followed by a duplicate or unintended update. Use isolated fixtures to settle it. No lost or duplicate record was demonstrated here.

## 3. Scope and coverage

**First-pass notes.** The Dashboard puts Resume within the first phone screen and distinguishes imported position from the number of logged turns. The separate snapshot and CSV entries explain two different start paths. In the card library the meaning of the highlighted Support Cards tab was less clear because the comparison tools were on a different list. On Timeline a year looked expandable. Opening it changed the disclosure marker without showing its entries.

**Inventory rule.** In `routes/web.php` there are 63 top-level GET declarations. Remove the run redirect, two export handlers, the skill quote and Advisor analysis JSON endpoints. The remaining 58 page routes match the 62 Vue files under `resources/js/pages` after excluding four nested panels. Each line below represents one page, even when several records or empty states were visited. Component paths omit `resources/js/pages/` and `.vue`. `R` denotes `/training-runs/{run}`.

**Reading the measurements.** P is populated content or a ready reference view. E is an empty form, no selection, no matching rows or no result yet. P+E means both were inspected and the main sample supplies the heights. Document height is in CSS pixels at 1280×900 and 320×844. The same main samples were checked at 768×844 and 390×844. Heights depend on content, fonts and disclosure state. They are orientation aids, never target budgets. All 58 rows had zero measured document-level horizontal excess at all four widths in this sample. Local table overflow, truncation and reachability require separate checks.

For **every row**, loading, refusal, network error, alternate themes, full keyboard traversal, 200% text and 400% browser zoom are **UNMEASURED** unless specifically described. The unlisted P or E state is also unmeasured. Initial navigation may use native browser feedback under ADR-0007. Explicit waiting feedback is required for user-initiated async work. P is the applicable baseline for static reference text, for which a write refusal is N/A.

### Home and the three ways to start

| Page | Route | State | 1280 height | 320 height | Observation and next test |
|---|---|---|---|---|---|
| `Dashboard` | `/` | P | 1183 | 2915 | Resume is visible at 320. Recent veterans sends Open to the career. Check the zero-career invitation and hidden sections. D14, D18 |
| `Runs/Index` | `/training-runs` | P | 1700 | 2872 | Active and completed rows lead to different tasks. Retain the status filter and focused row after returning. |
| `Runs/Create` | `/training-runs/create` | E | 927 | 1531 | The short creation form still resolves directly. Test a withdrawn selection and an interrupted create before offering retry. |
| `Runs/Import` | `/training-runs/import` | E | 1034 | 2231 | Paste and Upload share a preview step. Keep the CSV visible after row errors and distinguish lost preview from uncertain import. |
| `Career/Snapshot/Entry` | `/career/snapshot` | E | 900 | 900 | Record your position gives a separate way in. Try a parked draft and distinguish resume from replacement. |
| `Career/Snapshot/Setup` | `/career/snapshot/setup` | E | 1855 | 3229 | Current position and current state have their own groups. Return from Review with missing fields and unknown values intact. |
| `Career/Snapshot/Review` | `/career/snapshot/review` | E | 917 | 1579 | Record snapshot was disabled and Edit remained available. Verify one creation after interruption and re-entry. |

### Six setup steps and profile

| Page | Route | State | 1280 height | 320 height | Observation and next test |
|---|---|---|---|---|---|
| `Career/ScenarioSelect` | `/career/setup/scenario` | E | 1509 | 3371 | The irreversible boundary is explained before choice. Test rapid arrow changes and refusal without losing the last choice. |
| `Career/TraineeSelect` | `/career/setup/trainee` | P | 1261 | 3416 | Rows distinguish released forms. The next-step wording sends form choice to the profile. Test two forms and name each Select control. D09 |
| `Career/TraineeProfile` | `/career/setup/trainee/{umamusume}` | P | 1562 | 3495 | A direct two-form profile labels debut Selected. Check the badge and stats against an explicit second form. D09 |
| `Career/BuildTarget` | `/career/setup/target` | E | 1844 | 4249 | Optional skill priorities sit after the stat fields. Test priorities alone and all three invalid selects. D05, D20 |
| `Career/LegacySelect` | `/career/setup/legacy` | E | 2849 | 6502 | Both optional parents start unchosen. Refuse Continue and check whether corrected Save and stay advances. U3 |
| `Career/DeckSelect` | `/career/setup/deck` | E | 1693 | 4260 | Zero of six slots on entry. Carry level edits through picker filtering and reserve Continue for a verified save. D16 |
| `Career/Preflight` | `/career/setup/preflight` | E | 1496 | 2717 | Missing fields are named even after visiting their steps. Verify acknowledgement expires when a reviewed choice changes. |

### Career decisions and history

| Page | Route | State | 1280 height | 320 height | Observation and next test |
|---|---|---|---|---|---|
| `Career/Cockpit` | `R/cockpit` | P | 2597 | 5557 | Stats precede Scenario and Advisor. Compare imported position with recorded count and check ended runs without turns. U4 |
| `Career/TrainingDetail` | `R/training` | P | 2678 | 5581 | Disciplines precede Other actions. At 320 the record button began near y 3738. Preserve a draft through menu dismissal. D03, D21 |
| `Career/RaceDecision` | `R/races` | P | 1704 | 3423 | The heading offers a skip. The alternative goes to Training. Inspect the lock explanation and alternative before entry. D17 |
| `Career/RacePlanner` | `R/races/planner` | P | 2865 | 4977 | An earlier unrecorded obligation sits above a later planning position. Separate known history from the next actionable race. D19 |
| `Career/SkillsPlanner` | `R/skills` | P | 2092 | 3220 | The balance heads the page. Retry an unchanged quote while a previous response is delayed. U5 |
| `Career/EventDecision` | `R/events` | P | 2194 | 3926 | Catalog, choice and recorded outcome share a long page. Lose a response, then record a different event without reusing a prior delta. D04, U6 |
| `Career/InheritanceEvent` | `R/inheritance` | P | 2148 | 4499 | The recording fields follow the action inside a disclosure. Check optional Choice, reveal and focus invalid input. D04, D07 |
| `Support/Builder` | `R/deck` | P | 2033 | 4097 | Six slots and support progress share the view. Cancel a replacement and confirm the saved deck is unchanged. |
| `Career/Timeline` | `R/timeline` | P | 1963 | 2867 | Filters work as navigation cues. Check phase summaries and the active career exit. D10, D11 |
| `Career/TurnEdit` | `R/turns/{turn}/edit` | P | 967 | 1546 | The correction is anchored to a specific turn. Preserve all entered fields on refusal, then land on the corrected entry. |
| `Career/RunSettings` | `R/settings` | P | 1037 | 1846 | Identity and status are editable. Recheck status after returning to Cockpit, including Retired with no turn. U4 |
| `Career/TeamEdit` | `R/team` | P | 1935 | 4131 | Summary, grades, formation and roster coexist. Expand the correct editor when a roster field fails. |
| `Career/ScenarioDetail` | `R/scenario` | P | 3753 | 6689 | Unity Cup exposes team and goal boards. Test configured panel order and absent values with other supported scenarios. |
| `Career/Result` | `R/result` | P+E | 2214 | 4588 | The completed page shows final stats. The active variant is an explanation with duplicate routes back to Cockpit. D11 |
| `Career/SaveVeteran` | `R/veteran` | P | 1747 | 2508 | Recorded facts, tags and note are separate. Exercise initial filing versus acknowledged overwrite on a fixture. |
| `Career/ConfirmDelete` | `R/delete` | P | 900 | 1040 | Irreversibility is visible. Verify Cancel, changed impact and reset acknowledgement using disposable data only. |

### Reference library and data sources

| Page | Route | State | 1280 height | 320 height | Observation and next test |
|---|---|---|---|---|---|
| `Database/Index` | `/database` | P | 900 | 1749 | The hub offers dedicated database lists. Check where equivalent tabs send users and keep the advanced support entry visible. D15 |
| `Catalog/Index` | `/umamusume` | P | 1027 | 2468 | Search leads to a trainee detail. Return to the same filter, page and row. D15 |
| `Database/Trainees` | `/database/trainees` | P | 1063 | 2510 | The database heading wraps a catalog. Preserve this origin when opening a form. D15 |
| `Catalog/Show` | `/umamusume/{slug}` | P | 3286 | 5606 | Base stats precede costume detail. Explain what Start career carries and restore list state on return. D15 |
| `SupportCards/Index` | `/support-cards` | P | 3828 | 12272 | Types and effects share the list. Offer a clear way to advanced comparison without adding more introductory text. D15 |
| `Database/Supports` | `/database/supports` | P | 4043 | 8972 | Selection survived Next but selected rows did not. A valid comparison was far below its trigger. D01, D02 |
| `SupportCards/Show` | `/support-cards/{card}` | P | 1515 | 3597 | The deck action opens an empty picker in a fresh draft. Say what it opens. D16 |
| `Skills/Index` | `/skills` | P | 2731 | 4159 | Skill search identifies its origin in detail links. Use this for other list round trips. D15 |
| `Database/Skills` | `/database/skills` | P | 2723 | 4173 | The database wrapper also offers the skill catalog. Preserve its distinct origin through comparison. D15 |
| `Skills/Show` | `/skills/{skill}` | P | 1777 | 3418 | Technical conditions and hint costs precede related choices. Check filtered Compare then View alone then Back. U7 |
| `Database/Races` | `/database/races` | P | 2600 | 3006 | Grade, surface and distance filters precede a wide table. Preserve the chosen order and focus on return. D15 |
| `Database/RaceDetail` | `/database/races/{id}` | P | 1883 | 2933 | Track and rewards are grouped clearly. Breadcrumb should restore the applied race query. D15 |
| `Database/Scenarios` | `/database/scenarios` | P | 4814 | 9142 | Caps and scenario panels need internal scrolling. Test a tie, a unique maximum and a non-colour explanation. |
| `Database/Events` | `/database/events` | P | 1528 | 3477 | Catalog and retry rules are distinct. Switch reference drawers and verify focus follows the new content. U7 |
| `Database/ShopItems` | `/database/shop-items` | P | 2402 | 4735 | Shop rules precede the catalog. Check Show all places focus at the newly revealed items. U7 |
| `Database/Sparks` | `/database/sparks` | P | 2614 | 5259 | Family and grade tables provide independent reference points. Return from a drawer to its trigger. U7 |
| `Database/Sources` | `/database/sources` | P | 3203 | 10007 | The verification date explains freshness. Reuse filter reset and announced counts. Test navigation around the long ledger. |

### Review, inheritance, Veterans and system

| Page | Route | State | 1280 height | 320 height | Observation and next test |
|---|---|---|---|---|---|
| `Review/Index` | `/review` | P+E | 2585 | 3738 | Empty filtering gives a way back. Compare filtered work with global totals and keep the chosen queue. D08, D12 |
| `Review/Detail` | `/review/{candidate}` | P | 900 | 1316 | A no-suggestion case offers a verdict. Preserve queue scope and explain the effect of reopening. D12, U8 |
| `Legacy/Index` | `/legacy` | P | 1062 | 1689 | Saved pairs and available parents are distinguished. Test a frozen entry and its read-only destination. D13 |
| `Legacy/Builder` | `/legacy/{run}` | P | 12594 | 31133 | Two assignments are separated by extensive ancestor editing. Add local jumps and retain the hierarchy. D06 |
| `Legacy/Compare` | `/legacy/compare` | E | 900 | 844 | No selection opens a picker. Clarify the single-record readback versus comparison and test a full selection. D13 |
| `Veterans/Index` | `/veterans` | P | 1632 | 2494 | Duplicate trainee records include identifiers. Two selections opened the correct two-record comparison. Expose the offer board. U9 |
| `Veterans/Show` | `/veterans/{veteran}` | P | 1158 | 2541 | The sample explained unrecorded ancestry. Test the alternate branch with a recorded pair. D13 |
| `Veterans/Compare` | `/veterans/compare` | P+E | 2030 | 2668 | Both empty and populated states rendered. Keep identity visible while paging on a phone and check graph exits. D13 |
| `Veterans/TransferRequests` | `/veterans/transfers` | E | 900 | 844 | The empty board distinguishes Withdraw and Complete. Verify switching from a second page to a short list. U9 |
| `Preferences/Edit` | `/preferences` | P | 1818 | 4232 | Layout and theme share a draft. Check reset isolation, export scope and each Dashboard toggle. D23, D18, D22 |
| `Help` | `/help` | P | 1984 | 4513 | Keyboard guidance names overlapping Escape actions. Align instructions after the Training fix. D03, D21 |

### Additional surfaces and paths

| Surface | Evidence and follow-up |
|---|---|
| Global navigation and More | Desktop grouping and phone shortcuts were visible. More exposed six more destinations. Test every close path with the active page shortcut enabled. |
| Four Cockpit panel files | C/scenario/ScenarioPanel.vue:70–101 is the routing evidence. CareerGoalsPanel is registered. TeamRaceFacilityPanel needs an enabled configuration for a composed check. SpiritBurstsPanel and TeamRankLadderPanel have replacement rendering paths. Inspect the active widget and UnityCupPanel before counting coverage. |
| 404, 419, 500 | Source only, resources/views/errors/404.blade.php:44–64, 419.blade.php:44–68 and 500.blade.php:43–44,78–79. Check exit links, expired-session recovery and a missing referrer. Remove blanket “unchanged” assurance where commit state is unknown. See D04 and U2. |
| Journey boundaries | Dashboard → active Cockpit → Training → More → Escape was exercised. Page-to-page selection → comparison and Veterans → two selected records → comparison were exercised. Several other pages were entered by direct GET. Viewing six setup steps does not establish that a draft was saved or creation succeeded. |
| Secondary states | Viewed an ended Cockpit, active Result, empty comparison, a no-match Review and a filtered Review. One extra lower-case tier query was outside the offered values. Exclude it from user-flow conclusions. All 64 distinct measured URLs, including that probe, had four width readings. Only the 58 page templates count toward inventory. |

### Framework routing

Read the [framework index](../../framework-ui-ux/design-framework-index-2026-10-21.md) and [audit procedure](../../framework-ui-ux/_audit-prompt.md). Each dated module below supplies the local rule text. A primary rule is assigned once per issue. Unlisted rules were not evaluated exhaustively. No change-specific M1 rule applies to this documentation pass.

| Framework | What it decided | Limit or N/A |
|---|---|---|
| [Nielsen](../../framework-ui-ux/usability-heuristics-2026-10-21.md) | H1, H2, H3, H4, H5, H6, H8, H9 for progress, wording, error prevention and recovery | H7 and H10 sampled through Help, shortcut coverage incomplete |
| [Shneiderman](../../framework-ui-ux/shneiderman-golden-rules-2026-10-21.md) | SHR-7 for choices needed together. SHR-4 and SHR-5 guide receipt tests | Committed reversal untested |
| [Norman](../../framework-ui-ux/norman-interaction-principles-2026-10-21.md) | NRM-3 constraints and NRM-6 action versus perceivable result | Continuous write feedback awaits fixtures |
| [Tognazzini](../../framework-ui-ux/tognazzini-first-principles-2026-10-21.md) | TOG-3 selection status and TOG-7 resumption | TOG-1 latency and TOG-2 repeated clicks unmeasured |
| [Information architecture](../../framework-ui-ux/information-architecture-principles-2026-10-21.md) | IA-1 route entry and return, IA-2 groups, IA-3 browse axes, IA-4 density | IA-6 configuration expansion N/A to this walkthrough |
| [Gestalt](../../framework-ui-ux/gestalt-principles-2026-10-21.md) | GT-4 similar disclosures, GT-6 step order | GT-5 motion unmeasured |
| [Gerhardt-Powals](../../framework-ui-ux/gerhardt-powals-principles-2026-10-21.md) | GP-1 and GP-3 check arithmetic and count labels. Review total already filed under H1 | No independent arithmetic audit of game rules |
| [Laws of UX](../../framework-ui-ux/laws-of-ux-2026-10-21.md) | UX-1 action distance, UX-3 unfinished versus saved, UX-9 meaning of figures | No blanket 44 px verdict |
| [Laws of UI](../../framework-ui-ux/uilaws-2026-10-21.md) | UI-3 non-colour labels, UI-4 partial indicators, UI-6 grouping | Full type and palette measurements outstanding |
| [WCAG](../../framework-ui-ux/wcag-2.2-accessibility-2026-10-21.md) | WCAG-3 shortcut scope and WCAG-8 evidence limits. SC 1.3.1, 1.4.10, 2.1.4, 2.4.3, 2.4.11, 3.3.1, 4.1.3 guide tests | Document width alone cannot establish reflow. No accessibility conformance claim |

## 4. Evidence status and limits

**R = OBSERVED_RENDERED** means a screenshot, DOM reading or keyboard interaction in the running in-app browser. **S = OBSERVED_SOURCE** means the code path was inspected. The stated consequence of an unrun interaction remains a prediction. Severity 3 means a major interruption or substantial risk of the wrong outcome. Severity 2 means avoidable friction with a way around it. Confidence describes the observation. Effort is estimated separately. No severity 4 is asserted.

The active display was Dreamer's Dawn, Wide. The local site was viewed in temporary tabs using normal navigation, query filters, temporary selections, focus, disclosure and viewport controls. The app may update session, visited-step and cache state during GETs. No record-changing submission, export, preference update, fault injection or database inspection was performed. Temporary size overrides were cleared. Navigation timeouts were checked against the eventual URL, page heading and DOM. No latency rating was inferred. Width readings that failed to match the intended viewport were repeated. The check compares documentElement.scrollWidth with documentElement.clientWidth at the actual innerWidth. Height and keyboard observations are samples. No browser images or user records are bundled.

The [16 December continuation](../../sitrep/sitrep-2026-12-16-frontend-continuation.md) reports isolated mounts and incomplete contrast checks. Its results are historical and excluded from this coverage. The UI roadmap closes earlier disclosure and race overflow issues. This review supplies no basis to reopen them.

**Source boundaries.** Gerhardt-Powals relies on a secondary nine-item list, with items 5 and 6 uncertain as separate principles. Brown's names and short descriptions are mirrored, not his full discussion. The Norman summary uses an encyclopedia and convention. The Tognazzini reference is the original sixteen, with an incomplete 2014 revision. The UX index lists 28 plus Zeigarnik on a separate page. The 13 Laws of UI include Closure and Continuity. Common Fate belongs to Gestalt. Local applications are design guidance.

Exa was used for public W3C guidance only. The normative source is [WCAG 2.2, W3C Recommendation, 12 December 2024](https://www.w3.org/TR/2024/REC-WCAG22-20241212/). [Error identification](https://www.w3.org/WAI/WCAG22/Understanding/error-identification.html), [status messages](https://www.w3.org/WAI/WCAG22/Understanding/status-messages.html) and [minimum targets](https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html) are explanatory guidance checked 18 December 2026. These sources support acceptance criteria, not claims about this application.

## 5. Findings

Paths use J for `resources/js`, P for `resources/js/pages`, C for `resources/js/components`, H for `app/Http/Controllers` and Q for `app/Http/Requests`. Line references identify the source checkout above. Effort S is a local control or wording change, M is a coordinated component or contract change. UX1–UX4 identify work packages. D20 and D21 are accessibility risks awaiting rendered assessment. Other rows are usability findings, even where an accessibility check is useful.

| ID | Rule ID | Framework | Surface and state | Observation | Evidence | Location | Severity | Confidence | Change and proof |
|---|---|---|---|---|---|---|---|---|---|
| D01 | H1 | Nielsen | Database Supports · populated | Select two cards on page 1, choose Next, then Compare (2). The heading reads “Compare 0 cards” and asks for two. The trigger counts retained IDs and the panel filters only the current page. | R | 1280, page 2 of 11. C/support/SupportCardCatalog.vue:127–165,200–218,445–448 and C/support/CardCompare.vue:106–124 | 3 | High | UX1 · M · Derive both from one bounded set. Two chosen IDs must render two corresponding columns after Next. |
| D02 | NRM-6 | Norman | Database Supports · populated | Compare two on page 1 without paging. The panel starts 3,844 px below the viewport origin. Focus stays on Compare. Close leaves focus on body. | R | 1280×900, DOM bounds and active element. C/support/SupportCardCatalog.vue:152–160,445–448 and C/support/CardCompare.vue:106–119 | 3 | High | UX1 · S · Reveal and focus the labelled panel on open. Close or Escape must return to its trigger. |
| D03 | H3 | Nielsen | Training · populated, More open | From Cockpit enter Training, open More and press Escape on the summary. The URL changes back to Cockpit and its heading receives focus. The menu handler and window handler both run. | R | 390×844. J/layouts/AppLayout.vue:112–120,699–710 and P/Career/TrainingDetail.vue:468–512 | 3 | High | UX1 · S · Consume the first Escape in More. Keep URL, draft and focus on More. |
| D04 | H9 | Nielsen | Event and Inheritance · error | Both write flows show “Nothing was saved” on transport failure. The event can already have been created before the redirect fails. No duplicate was observed. | S | J/composables/useVisitState.ts:24–45, P/Career/EventDecision.vue:171–184,269–270, P/Career/InheritanceEvent.vue:289–294,379–380 and H/Career/{EventDecisionController.php:63–79, InheritanceEventController.php:113–127} | 3 | High | UX2 · M · Report an unconfirmed outcome, retain fields and offer a history check. Losing a reply must never imply safe replay. |
| D05 | H5 | Nielsen | Build target · partial input | With no defaults, priorities alone pass the empty-target branch. The payload is null and the next step receives “Build target saved.” The emptiness check ignores priority names. | S | P/Career/BuildTarget.vue:143–157,303–307,387,655–697, Q/StoreBuildTargetRequest.php:70–87,164–193, Q/Career/StoreDraftBuildTargetRequest.php and H/Career/BuildTargetController.php:171–184 | 3 | High | UX2 · M · Treat priorities as intent. Retain chips on refusal and still allow an entirely empty target. |
| D07 | NRM-3 | Norman | Inheritance · empty Choice | Turn and Source satisfy the button gate. Choice is still a native required input even though the server permits null. The inputs follow the submit area inside a disclosure. | R | 320 DOM, required input IDs turn, source_name, choice_label. P/Career/InheritanceEvent.vue:248–258,383,529–559 and Q/StoreInheritanceEventRequest.php:32–36 | 3 | High | UX2 · S · Match the server rule and bring missing required fields into view. A valid blank Choice must save once. |
| D09 | TOG-3 | Tognazzini | Trainee profile · populated, two forms | A direct profile marks the debut form Selected. The badge always tests debut and the base stats use the debut fallback even when a different ID is passed forward. The roster offers form choice before a CTA promising it again. | R | 320, profile 19. P/Career/TraineeSelect.vue:567–568,676–700, P/Career/TraineeProfile.vue:127–140,213–217,439 and H/Career/TraineeProfileController.php:166–170. Non-debut persistence untested. | 3 | High | UX2 · M · Use selected ID for badge and figures. Label a default as a preview. Test both forms, no selected ID and reload. |
| D13 | IA-1 | Information architecture | Veteran detail and comparison · saved ancestry | The graph link targets the builder. A finished run with a Veteran redirects to that Veteran, so the detail link returns to its starting point. The live example had no recorded pair. | S | P/Veterans/Show.vue:273–295, P/Veterans/Compare.vue:715, app/Services/Legacy/VeteranRow.php:73–85 and H/LegacyController.php:224–233 | 3 | High | UX3 · M · Show the frozen record through a read-only route. Assert actual ancestor content and preserve the closed-run guard. |
| D23 | H5 | Nielsen | Settings · unsaved changes, reset | Confirming a layout reset calls the ordinary save with the entire current draft. An unrelated pending default can be submitted too. The live message declares a reset before the matching response. | S | P/Preferences/Edit.vue:425–435,541–549,605–646,888–891 and P/Preferences/preferencePayload.ts:17–36 | 3 | High | UX2 · M · Reset layout and cards against the confirmed baseline only. Keep other edits dirty and announce success only after the receipt. |
| D06 | SHR-7 | Shneiderman | Legacy builder · populated | Assign to Parent A starts at y 891 and Parent B at 11,075. The shared spark summary starts at 25,949 and preview at 28,834. Comparing choices requires traversing expanded detail. | R | 320×844, 31,133 px document. P/Legacy/Builder.vue:495–550,765–800. This distance depends on the pair. | 3 | Medium | UX4 · M · Expose both choices, jump links and return links together. Reach either editor and summary directly without losing values. |
| D08 | H1 | Nielsen | Review · populated, filtered | All-time progress adds globally resolved cases to only the filtered pending total. In a synthetic two-resolved, four-pending case, limiting to two pending would change 2/6 to 2/4 without a decision. | S | H/ReviewController.php:39–68,126–128 and P/Review/Index.vue:62–64,217–228. Live data did not provide this contrast. | 2 | High | UX3 · S · Calculate the all-time total globally. Only the filtered count should change. |
| D10 | GT-4 | Gestalt | Timeline · populated | Expand Classic Year · 5 entries. The open details element contains just one summary. Senior and finale use the same empty structure. Junior exposes explanatory copy. | R | 320. P/Career/Timeline.vue:425–440, expanded DOM and child count | 2 | High | UX3 · S · Replace empty disclosures with text counts or working year filters. Every disclosure must reveal matching content. |
| D11 | H4 | Nielsen | Timeline · active career | The Result tab says to wait for completion while a separate Career result link opens an active-career explanation. The two exits disagree on availability. | R | 320, Timeline to Result. P/Career/Timeline.vue:215,265, C/career/CareerSectionNav.vue:61–90 and P/Career/Result.vue:216–232 | 2 | High | UX3 · S · Share the status rule. Show the completed result action only when available and preserve a direct-entry explanation. |
| D12 | TOG-7 | Tognazzini | Review · populated, filtered | Open the None tier. The detail URL for the first row drops the tier. Controller navigation also constructs next and return paths without that selection. | R | 320, /review?match_tier=None to /review/304. H/ReviewController.php:97,107,150–159,276,282–305. No decision submitted. | 2 | High | UX3 · M · Carry validated filters through Back, next and decisions. Clamp page within that same queue. |
| D14 | H2 | Nielsen | Dashboard · recent veterans | The column names the Veteran as destination. Three “Open” links point to career cockpits. The first led to a completed career while the library has a distinct Veteran detail. | R | 1280 and 320, H/DashboardController.php:400–421 and P/Dashboard.vue:728–760 | 2 | High | UX3 · S · Keep the intended destination and name it “Open career”. Give each link its record label. |
| D15 | IA-1 | Information architecture | Catalog and race detail · filtered list | The Database tab strip leads to the library paths for three lists. Trainee, card and race detail returns rebuild a default list location. The specialized database views have their own URLs. | S | C/database/DatabaseNav.vue:19–38, C/catalog/TraineeCatalog.vue:287–312, P/Catalog/Show.vue:207, P/SupportCards/Show.vue:165 and P/Database/RaceDetail.vue:118 | 2 | High | UX3 · M · Retain the exact allowed origin, applied filters, order and page. Expose advanced comparison from the library. |
| D16 | H6 | Nielsen | Card detail · populated, fresh deck | “Add to a deck” links to bare setup. No card ID travels with the link and the new deck shows zero slots. Users have to find the card again. | R | 1280 detail, 320 setup. P/SupportCards/Show.vue:165–178 and H/Career/DeckSelectController.php:69–71,261–274 | 2 | High | UX3 · S · Rename to “Open deck setup” and explain selection. Only add a suggested card if separately approved. |
| D17 | H2 | Nielsen | Race decision · populated | “Enter a race, or skip the turn” introduces a choice between entering and training instead. The alternative is navigation to training. | R | 1280 heading. P/Career/RaceDecision.vue:353,592–599 | 2 | High | UX3 · S · Use “Enter a race or train instead”. The alternative must open Training without advancing a turn. |
| D18 | H1 | Nielsen | Settings and Dashboard · hidden sections | The Needs you control writes data_status. The group also tests roster and the all-hidden check requires both. The current request does not accept roster as a new hidden key. | S | P/Preferences/Edit.vue:364–369,541–549, P/Dashboard.vue:144–153,522–576 and Q/UpdatePreferenceRequest.php:115–116 | 2 | High | UX2 · M · Map one visible section to one canonical visibility decision. Test each toggle, hide all and restore with older settings. |
| D20 | WCAG 1.3.1 | WCAG 2.2 | Build target · error | Purpose, Surface and Style supply error IDs to aria-describedby. Their adjacent alerts lack those IDs and the shared select receives no error prop to create them. | S | P/Career/BuildTarget.vue:183–199,420–456 and C/Form/BaseSelect.vue:83–89,135–136,178. Rendered error state unmeasured. | 2 | High | UX2 · S · Bind each alert once. Every invalid select must resolve its own description and expose invalid state. |
| D22 | H2 | Nielsen | Settings · Data | “Export everything as JSON” exceeds the four exported groups. A separate backup explanation already exists, making the difference worth stating directly. | R | 1280 link, P/Preferences/Edit.vue:978–985 and H/PreferenceController.php:170–182. Payload read from code, no download. | 2 | High | UX2 · S · Name the four groups and point to backup for complete recovery. Do not expand the export. |
| D19 | H8 | Nielsen | Race planner · populated, held figures | Separate Win probability and Expected risk blocks repeat internal prediction policy before the comparison. Readiness adds another explanation. The supplied reason is important but displaces the task. | R | 320 and 1280. P/Career/RacePlanner.vue:271–280 and ADR-0016 | 2 | Medium | UX4 · S · Keep a visible reason beside each N/A, explain the shared limit once and bring comparison earlier. |
| D21 | WCAG 2.1.4 | WCAG 2.2 | Training · shell focus | Window-level digits 1–5 are handled outside the discipline chooser after a typing/modifier guard. The handler chooses an option and moves focus. Shortcut preference and real assistive input need verification. | S | P/Career/TrainingDetail.vue:468–512 and P/Help.vue:92–96. Scope risk, no conformance verdict. | 2 | Medium | UX1 · S · Scope digits to the chooser or expose disable/remap. Verify shell, composition, number fields and chooser separately. |

## 6. Unmeasured register

| ID | Unsettled question and reason | What would settle it |
|---|---|---|
| U1 | One live theme and selected states only. No claim about complete M2, M3, native shell, AT, contrast, timing or zoom. | UX5 runs a state-by-page grid with genuine theme switching on isolated data, manually checks keyboard, screen reader, touch and zoom, and records unavailable cells. |
| U2 | No interrupted writes or forced errors on the live site. | In disposable data lose the reply before and after commit, verify stored count, retained fields, refusal and reconciliation. Check 404, 419, 500 without exposing technical information. |
| U3 | Save and stay after refused Continue may reuse next=deck. P/Career/LegacySelect.vue:201–204,418,784–786. | Refuse Continue, correct a field and choose Save and stay. Check route and payload. If reproduced, pass the next action per click. |
| U4 | P/Career/Cockpit.vue:811,917–940 contains separate empty and ended branches. | Cross Active, Completed and Retired with zero and one recorded turn. Count and position must be distinguishable. Require one appropriate next action. |
| U5 | Quote recovery with an unchanged selection was not interrupted. P/Career/SkillsPlanner.vue:216–262,701–702. | Drop the latest response, deliver an older one, then retry the same IDs. Preserve the selection and prevent purchase against an unverified quote. |
| U6 | P/Career/EventDecision.vue:173–182,416 clears the card on success but leaves bond_delta in the form. | Submit one fixture event with a value and one without. Inspect the second event and reset per-choice fields if the old value is reused. |
| U7 | Detail context and focus on a second drawer need interactive coverage. | Skills Compare → View alone → Back, Events and Sparks drawer A → B → close, Shop items Show all → first new item. Check URL, active element and announcement. |
| U8 | Reopening a review changes status. It may leave a promoted match or alias. H/ReviewController.php:266–276 and app/Actions/ResolveMatchCandidate.php:109–155. | Use separate synthetic confirm, alias and reject records. State what remains before reopening. No change to reversal semantics without a decision. |
| U9 | The board rendered by direct entry. Discoverability after an offer and tab paging were not tested. | Offer → detail → board → Withdraw. Switch Offered page 2 to a short Completed list and reload. Verify tab, page, focus and a visible board link. No live removal. |

## 7. Conflict and gap log

- Preserve dense Database tables within locally scrollable regions. The Advisor may provide detail on demand. Neither exception justifies hiding the result of a new action.
- Keep the house 44 px goal separate from SC 2.5.8's 24 CSS px minimum with exceptions, including spacing. Native checkboxes need measurement of the associated clickable label. A small glyph alone is inconclusive.
- The 50 ms acknowledgement target and 400 ms response guidance concern different events. Neither was timed. Keep the documented theme exceptions and use text alongside colour.
- Help and keyboard paths exist. Reversal is action-specific. The board's direct route proves the feature exists. No product-wide absence is inferred from a viewport, hidden branch or missing fixture. No operational data layer was inspected.
- The existing design and screen contracts govern. Preserve the no-prediction decision, named unknowns, permanent boundaries and the Legacy editor order. Do not infer a missing capability from a design exception.

## 8. Recommendations

Fix D01–D03 first because they are reproducible without changing a record. Prepare D04, D05, D07, D09, D13 and D23 as focused fixture tests before changing write or routing logic. Validate D06 with the same long record shape. Follow with severity 2 work in the owning packages. The final column of each finding gives the small or medium change and its acceptance check. UX5 owns cross-screen verification. A clean width check does not close a task failure.

## 9. Change-audit re-check

M1 is N/A. No application change was delivered in this review. Apply all ten questions in the framework index to each later change and record evidence for every answer.

## 10. Exit checklist

- [x] Defined scope, candidate, states, themes, widths, questions, framework routing and provenance.
- [x] Matched 58 page components to 58 GET surfaces and enumerated non-page routes, panels and error views separately.
- [x] Kept one primary rule per finding, separated severity from confidence and effort, and recorded a test for each recommendation.
- [x] Kept unmeasured outcomes, prior receipts and framework settlements separate. No inferred loss or WCAG pass.
- [ ] Finish M2 state and theme coverage and full M3 exit, correction, reversal and resume checks on authorized fixtures.
- [ ] Reproduce the findings against an identified candidate and obtain a separate acceptance review.

**Disposition** · Route census and initial browser review VERIFIED. Ten severity-3 and thirteen severity-2 items remain open. Fourteen rendered findings and nine source findings. Product-wide qualification PARTIAL. Fault injection, integration and publication NOT RUN.
