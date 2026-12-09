# SCR-SYS-002 Preferences — research-to-implementation ledger

Approved implementation: 2026-12-07. This supersedes the 2026-12-03 proposal's
"owner decision pending; not implemented" preamble; that text is preserved in
`SCREEN_SPEC.md` history at `57be6b88`, not deleted.

Status vocabulary: VERIFIED / FAILED / BLOCKED / NOT RUN / NOT APPLICABLE.

| ID | Source | Provenance | Finding | Evidence type | Applicability | Authority | Existing implementation | Disposition | Acceptance evidence | Status |
|---|---|---|---|---|---|---|---|---|---|---|
| R-01 | `SCREEN_SPEC.md:1390-1428` @ `57be6b88` | Docs Expert, 2026-12-03 | Seven-card order Layout/Theme/Accents/Dashboard/Targets/General/Data; Wide 12-track 4-8-8-4-6-3-3; Standard two-column with full-width accents; Compact stacked | Source inspection | Preferences | **Approved** by this assignment | Implemented in `Edit.vue` + `.prefs-bento` | Implemented | Seven sections measured in rendered DOM; determinant test asserts tracks and spans | VERIFIED |
| R-02 | `docs/audits/2026-11-22-bento-design-language-review/02-screen-by-screen-layout-resolutions.md:1335-1355` | Bento review, 2026-11-22 | Preferences classified **Conventional settings form**; compliant; "No change"; priority P3 | Source inspection | Preferences | Descriptive, superseded in part | Preserved: the form remains one save verb, one endpoint, a flat card sequence | Preserve classification | Single Save action, no tabs, no per-card saves | VERIFIED |
| R-03 | Same audit, `00-coverage.md` / `03-remediation-priorities.md` | Bento review | Bento-primary vs bento-hybrid vs conventional screens are distinct; do not apply Dashboard composition indiscriminately | Source inspection | Cross-screen | Descriptive house rule | Preferences uses bento for **composition only**, not for data density or decorative cards | Preserve | No Dashboard widgets, no previews of training data on Preferences | VERIFIED |
| R-04 | `docs/sitrep/UIUX-REVISION-RECONCILIATION-2026-11-26.md` UX-R01 | UX Expert | Typography hierarchy: complete character identities, readable option names, label/hint relationships | Source inspection | Preferences | Approved revision area | Accent tiles carry full name + approved subtitle from `Preference::characterAccentOptions()` | Implemented | 11 tiles render name + subtitle measured in DOM | VERIFIED |
| R-05 | Same, UX-R02 | UX Expert | Semantic colours: selection not by colour alone; previews use authoritative palette values | Source inspection | Preferences | Approved | Swatch resolves from live registry via `--color-brand-accent`; checked state also carried by border rule; swatch `aria-hidden` | Implemented | 10 distinct swatch values match `app.css` Light palette exactly | VERIFIED |
| R-06 | Same, UX-R03 | UX Expert | Spacing and surfaces: consistent card padding, natural heights, no forced symmetry | Source inspection | Preferences | Approved | Grid gap 14px from existing tokens; `align-items: start`; no fixed row heights | Implemented | Measured gap 14px; card heights natural | VERIFIED |
| R-07 | Same, UX-R04 | UX Expert | Action hierarchy: one primary Save, Export and Backup distinct, no competing emphasis | Source inspection | Preferences | Approved | Preserved unchanged from pre-amendment implementation | Preserve | Data card holds 1 export link + 1 backup button; one Save in head | VERIFIED |
| R-08 | Same, UX-R05 | UX Expert | Perceptual grouping must match semantic and keyboard grouping | Source inspection | Preferences | Approved | Three conceptual groups (appearance / behaviour / data) without a navigation layer | Implemented | Focus sequence measured: layout→theme→accents→dashboard→targets→general→data | VERIFIED |
| R-09 | Same, UX-R06 | UX Expert | Purposeful motion; resizing must not animate distractingly | Source inspection | Preferences | Approved | No transitions or animations on the grid | Preserve | `animation-name: none`, no grid transition | VERIFIED |
| R-10 | Same, UX-R07 | UX Expert | 44px targets, whole-tile selection, unobscured focus, full accessible names | Source inspection | Preferences | **House rule** (stronger than WCAG minimum) | Card radio is the whole tile as a `<label>`; focus ring from existing component | Preserve | All 11 accent tiles 61px; 33 focusables in section order | VERIFIED |
| R-11 | Same, UX-R08 | UX Expert | Dominant tasks: locate appearance, change theme, choose accent, understand save state | Source inspection | Preferences | Approved | Appearance sections lead the sequence; save state line unchanged | Implemented | Genuine save: accent null→haru-urara, receipt shown, revision advanced | VERIFIED |
| R-12 | Same, UX-R09 | UX Expert | Stat identity: preserve Speed/Stamina/Power/Guts/Wit meaning, order, null/zero semantics | Source inspection | Preferences | Approved | Five stat inputs and scenario select preserved verbatim by the reorder | Preserve | 5 number inputs + 1 select measured | VERIFIED |
| R-13 | TinyFish report `01a25067-c06e-7c33-a003-da73157aaedb` | External research, 2026-12-07 | Task-grouped responsive composition, explicit save, conventional semantics, content-driven tiles, local previews | Peer report — **not independently inspected** | Preferences | Descriptive recommendation | Adopted where it matches R-01; not adopted where it conflicts | Partially adopted | Width policy kept at 4/3/2/1 rather than a universal three-column cap | NOT RUN (report text not read directly) |
| R-14 | TinyFish report, width model | External | Suggests subtracting sidebar from shell cap before sizing | Peer report | Preferences | **Rejected** — contradicts measured behaviour | Trainer Desk applies the cap inside the content column | Reject | Measured: Wide shell 1536, content 1484; Standard 1152/1100 | VERIFIED (contradiction demonstrated) |
| R-15 | TinyFish report, interaction extras | External | Sticky save bar, Discard action, sidebar collapse | Peer report | Preferences | **Not authorised** by this assignment | Not implemented | Defer | n/a | NOT APPLICABLE |
| R-16 | `SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` | Docs Expert | Messages #70-73, #81-84 are Deep Research; #101-110 are Docs, not Research; UX identity is `ux` | Source inspection | Cross-project | Binding attribution record | Respected: no research artifact here is attributed to a non-existent identity | Preserve | This ledger cites document provenance, not inferred authorship | VERIFIED |

## Provenance gaps

- The TinyFish report is cited from the assignment's summary of it. Its source text was not
  retrieved in this session, so R-13 is recorded as peer-reported, not independently verified.
  R-14's contradiction is established against the **measured application**, which is stronger
  evidence for the layout question than the report's model.
- Historical Research and UX worktrees were not enumerated for this ledger. Their material
  conclusions reach the implementation through `UIUX-REVISION-RECONCILIATION-2026-11-26.md`
  and the bento audit, both inspected above. Any artifact reachable only from an unvisited
  worktree is an evidence limitation, recorded rather than assumed.

## Supersession

The 2026-12-03 proposal's own preamble, "owner decision pending; not implemented", is superseded
by the 2026-12-07 approval. The two historical findings it must not silently override are preserved:
the November audit's "conventional settings form, no change" verdict (R-02) remains true of the
interaction model, and the frozen palette findings remain untouched.


## Cross-screen findings (FE-10)

The 2026-11-22 browser review produced eight technical defects, TD-01 to TD-08. Its own
**rendered re-validation of 2026-11-24 supersedes** the earlier read-only table and is the
authority cited here. That re-validation measured the rendered pages with Playwright against
session-private SQLite databases (6 passed on `review-findings-regression.spec.ts`; 41 passed
across `dashboard`, `catalog-detail` and `career-snapshot`).

| ID | Severity | Rendered verdict | Disposition for this assignment |
|---|---|---|---|
| TD-01 | High | FIXED — Back/Cancel address `{run_url}/cockpit` | Verified upstream; regression spec named |
| TD-02 | High | FIXED — race imports use race language | Verified upstream |
| TD-03 | Medium | PARTIALLY FIXED — label correct, destination unresolved | **Owner decision.** `veteran_url` now exists in the Dashboard payload, so the rebind is unblocked on the backend, but changing what a Veteran row opens is a product ruling, not a defect fix. Not implemented here. |
| TD-04 | Medium | FIXED — completed career keeps the nine-step spine | Verified upstream |
| TD-05 | Medium | FIXED — `Voice actor` label | Verified upstream |
| TD-06 | Medium | FIXED — absence sentence de-duplicated | Verified upstream |
| TD-07 | Medium | FIXED — searchable trainee picker | Verified upstream |
| TD-08 | Medium | PARTIALLY FIXED — filters shipped, conflict facet unbuilt | **Backend dependency D-2.** `DatabaseController::sources()` sends no dataset identity on conflict rows, so no frontend can filter on it. Not implementable here. |

### Why nothing was reimplemented

Six of the eight are fully fixed with named regression specs; TD-03 and TD-08 are partial, not
fixed. Both remainders are an owner ruling and a backend field, neither of which a frontend change
can legitimately supply. Rebuilding
them would have meant inventing a product decision or fabricating a filter over data the server
does not send.

### The nine revision areas vs the ND set

`docs/sitrep/UIUX-REVISION-RECONCILIATION-2026-11-26.md` §1 establishes that the "nine UI/UX
revisions" are nine **revision areas**, not the ND-1..ND-16 owner-decision set, and that no
authoritative mapping equates the two. §4 records all ND packets as awaiting owner ruling.

Consequence for this assignment: auditing other screens against the nine areas is authorised, since
they are house rules applied continuously. **Reversing a current layout or behaviour is not** — that
is the ND set and is owner-gated. Any cross-screen finding that would reverse behaviour is therefore
recorded, never implemented. The Preferences redesign was authorised by an explicit approval naming
that screen; no equivalent approval exists for other screens.
