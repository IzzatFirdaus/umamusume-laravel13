# Trainer Desk UX roadmap

**18 December 2026 MYT · Proposed work for umamusume-laravel13 · No release decision**

Start with **Support Cards → Compare** and **Training → More**. Both fail ordinary, reversible interactions. They can be fixed independently of the career calculation engine. The next priority is to protect the Trainer's decisions during setup, saving and return navigation.

[Read the screen inventory and findings](../audits/2026-12-18-trainer-desk-ux/TRAINER-DESK-UX-AUDIT-2026-12-18.md) · [Frontend work already on record](FRONTEND-AND-UX-ROADMAP.md) · [Execution plan](../plan/PLAN-TRAINER-DESK-UX-2026-12-18.md)

## What needs to change

The recurring problem is that the text a Trainer acts on and the state the next control uses can disagree. The comparison button counts selected IDs while the comparison reads only current rows. More handles Escape while Training also handles it. A layout reset uses the whole preference draft. Each has a small, local solution. Derive the text, permitted action and result from the same state, then verify what the Trainer can see on the next screen.

| What the Trainer expects | What the review established | Simplest effective change |
|---|---|---|
| Compare the cards I picked | Two selections can become zero columns. A correct comparison also opened far below the viewport. | Keep at most three selected card records for this visit. Bring the inline comparison into view and return focus on close. |
| Close this menu and stay here | One Escape returned to Cockpit from Training. | Let the open menu consume the event. Scope the page shortcut to its chooser. |
| Know what will be saved | A priority-only draft can be interpreted as empty. Layout reset can submit other edits. | Use the existing validation and receipt paths. Test the precise contents before and after each action. |
| Continue where I left off | Review drops the filter and Timeline offers an unavailable result. | Preserve allowed list parameters and reuse the career status rule. |
| Compare two parents while editing | On one 320 px builder the assignment fields were 10,184 px apart. | Add a two-parent summary with in-page links and direct returns. Preserve the full editor. |

**Baseline** · Local source `3746916f`, live site reviewed separately. All 58 Vue page routes were opened at four widths in Dreamer's Dawn. The 23 findings comprise 14 rendered observations and nine source traces. Ten have severity 3 and thirteen have severity 2. No severity 4 is asserted. These are initial review counts. A one-theme sample does not establish full M4 coverage.

## Work sequence

The IDs below are local to this review. They supplement the canonical frontend roadmap. No historical ID has been reassigned. “Required” describes the proposed acceptance scope for this UX work. It confers no implementation or release authority.

| Sequence | Work and outcome | IDs | Owner and dependencies | Evidence to exit |
|---|---|---|---|---|
| UX0 · establish the baseline | Reconcile the chosen commit, local changes, running assets, scenario fixtures and outstanding C2 evidence. Reproduce the first two task failures. | All 23, U1–U9 | Fullstack and QA. First step for each candidate. | Route/component census, build identity, isolated data receipt, failing examples and unchanged reference cases. |
| UX1 · keep users in the task | Restore selection, reveal the comparison, return focus and isolate shortcuts. | D01, D02, D03, D21 | Frontend and accessibility reviewer after UX0. Two independent changes. | Same two or three identities before and after paging. Open panel in view. First Escape stays in Training. Number keys outside the chooser do nothing. |
| UX2 · protect edits | Make selection, required fields, save scope, uncertainty, visibility and export wording match the actual contract. | D04, D05, D07, D09, D18, D20, D22, D23 | Frontend with Laravel owner after UX0. Can run alongside UX1 on separate files. Write cases require disposable data. | Test priority-only, alternate form, optional Choice, refusal, interrupted response, layout-only reset, old preference keys and export scope. Assert persisted results. |
| UX3 · preserve context | Fix the frozen ancestry destination, queue scope, list returns, history controls and misleading labels. | D08, D10, D11, D12, D13, D14, D15, D16, D17 | Frontend and Laravel owner. Start D13 and review independently after UX0. Coordinate catalog changes after UX1. | Real navigation into a useful destination and back to the same record, query and page. No misleading active action. |
| UX4 · reduce unnecessary scrolling | Make parent decisions available together and compress repeated race-policy wording. | D06, D19 | UX and Frontend after UX0. Coordinate Legacy changes with D13. | At 320 and 390 reach either assignment and preview directly. Keyboard and validation still reach every expanded editor. Prediction remains unavailable. |
| UX5 · verify the whole experience | Exercise states, themes and journeys on one candidate. Resolve or explicitly disposition all retained questions. | D01–D23, U1–U9 | QA with a separate reviewer after relevant fixes. Repeat shared tests on the combined build. | Tagged evidence by route, state and theme, before/after reproductions, rejected or deferred items named, no unsupported pass. |

## Decisions for the first implementation

1. **Keep selections through pagination.** Use the existing request's card records in a bounded, visit-local selection. On applied query changes, define and announce a reset if those selections are no longer valid. A label that says “Compare (2)” must always open the two named cards. A second fetch or a global store adds little value to the first fix.
2. **Retain inline comparison.** Use a labelled region with deliberate focus and a return path. If the team chooses a modal, implement the whole modal interaction including focus containment and restoration. Avoid mixing the two patterns.
3. **Keep layout reset immediate and narrow.** Start from confirmed preferences, update only layout fields and leave unrelated draft edits pending. If the product instead wants reset to stage changes until Save, obtain that interaction decision and update the wording and tests together.
4. **Preserve screen roles.** Keep the Dashboard link to completed career facts with a truthful label. Keep closed runs read-only. Verify the existing comparison view can show the promised ancestry before pointing a user there.
5. **Keep detail available.** Start with jumps, summaries and working returns. Expanding the navigation system, changing the data model or introducing a new visual theme would increase scope without fixing these failures.

## Constraints and trade-offs

| Boundary | Treatment |
|---|---|
| Existing UX work | Preserve the previous F-1 and F-2 absence disclosures, KI-166 overflow correction and KI-167 focus work. D19 concerns repetitive wording. Preserve explicit reasons. F-3 and F-4 remain design decisions. F-5 needs isolated verification. F-6 needs a real composed scenario. |
| Source and ownership | Check C2 variants and the latest integration candidate before touching shared files. The [16 December continuation](../sitrep/sitrep-2026-12-16-frontend-continuation.md) is useful prior evidence. Local master, a successor and isolated UI builds are distinct. Do not port a patch twice. |
| Data and qualification | Retain P0, Slice 1, Hold #234 and Gate #294 for controlled testing and integration. Ordinary review of the supplied URL does not satisfy containment, browser-suite, packaging or publication requirements. No seed, migration, save test or failpoint against the live site. |
| Product and visual guardrails | Preserve Global terminology, five stats, truthful N/A and provenance, existing settings and tokens, keyboard access, grouped navigation and the Database density exception. No predictive feature, rule change, dependency, schema change or new remote service. |
| Optional decisions | Suggested-card handoff, a broader export, reversal of catalog side effects and a new mobile editor structure are separate choices. The wording, navigation and error handling work can proceed without approving them. |

## Accountability

| Requirement | Review status on 18 December | Next evidence |
|---|---|---|
| Every routed page accounted for | VERIFIED for 58/58 pages in this run. Four panel sources and three error views are separate. | Repeat the census when routes change. |
| Task continuity and focus | FAILED in the reproduced cases. | UX1, UX3 and UX4 paired demonstrations. |
| Write and recovery safety | Source risks found. Persisted behavior NOT RUN. | UX2 fixture records before and after interruption, independent of toast text. |
| Visual and accessibility coverage | PARTIAL, one theme and selected interactions. | UX5 state matrix, manual assistive technology and accessible-name checks. |
| Implementation, integration, publishing | NOT RUN in this documentation task. | Separate scoped implementation, verification and owner decisions. |

Track acceptance by finding ID in a dated handoff. Close a finding only when the original example and a nearby valid case both pass. A corrected label cannot close an unresolved data outcome.
