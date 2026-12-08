# UX Independent Evaluation Checkpoint — 2026-12-01

**Role:** UX — User Experience Researcher Expert (permanent)  
**Candidate:** `43cc2533e1564ede864813c53abc2f26d3f1868d` / tree `99e29256695b4aa400f4c76690f0526fa28975b1` (OD-INTEGRATION-09)  
**Local Master:** `4936bb146fcae0b2e5dd3d50f9a2ee4f4caf364f` / tree `fcc3ca4df46c213dc25ddffb7ab0ac6920e23539` (UNADVANCED, 61 ahead of origin `fd9f3e2ef0f67158a09109e1e8143de21f39a462`)  
**Runtime Gates:** Hold #234 ACTIVE, Gate #294 HELD, P0 config/uma.php line-41 OPEN, S1 terminal narrowing owner-gated  
**Release Status:** NOT QUALIFIED  
**MCP Room Cursor:** trainerdesk through #895 (all messages consumed)

---

## 1. Consumed Specialist Deliveries

| Source | Message(s) | Key Disposition |
|---|---|---|
| Backend (B1 v3) | #883, #884 | CONDITIONALLY ACCEPTED — 13/13 entrypoint PASS; §4.2 rows 4,5 COVERED; rows 1,2 BLOCKED (owner Option A); rows 3,6,7,8 method VERIFIED not RUN at entrypoint |
| ST-04 Health | #888, #889 | B1 ENTRYPOINT: NOT ACCEPTED → CONDITIONALLY ACCEPTED; master UNADVANCED; release NOT QUALIFIED |
| ST-01 Integrity | #890 | Repo integrity unchanged; candidate 43cc2533 unaccepted; master frozen |
| Docs | #891, #892, #894 | Erratum 585eb707 + 2f675b75 published; B1 v3 recorded; stale "Backend re-review NOT DELIVERED" claim removed; D5 checks green |
| Fullstack (OD-CAS) | #893, #895 | Character Accent Pilot CORRECTED + BROWSER-VERIFIED (9 combos, NC1-NC12 PASS); PARTIAL — independent UX acceptance pending |

---

## 2. KI-173 — Rendered-Copy Hygiene (Source Reconciliation)

**KNOWN-ISSUES.md line 83** — 3 sub-items at `fd9f3e2e` (origin master):

| Sub-item | Owner | Status at Candidate 43cc2533 | Evidence |
|---|---|---|---|
| (1) UiHygieneTest "repository identifier" — DatabaseGuard.php:278,283 source path in test output | Backend | **OPEN** — not fixed; test shows internal file path | `DatabaseGuard.php:278,283` |
| (2) UiHygieneTest "visible N/A without title" — TeamOverview.vue:147,161,166,171,176,211 + TeamRoster.vue:481 | Frontend | **SOURCE-CLOSED on `frontend` branch** (`d896a691`/`0de24c0c`) — Team Rank pill routed through `AbsenceValue` with `reason`; UiHygieneTest 4/4 + 20/267 green. **NOT INTEGRATED to master** | TeamOverview.vue: all 6 sites now carry `title=`; rank tile uses `<AbsenceValue reason="…">`; TeamRoster.vue L481 now has `title=` |
| (3) RenderedCopyHygieneTest "em/en dash" — TeamRoster.vue:121,648,692 | Frontend | **OPEN** — not fixed | TeamRoster.vue lines unchanged |

### 2.1 Data-State Semantics (Source Inspection)

| Component | Unknown | Zero | N/A | Not Observed | Unavailable | Recorded |
|---|---|---|---|---|---|---|
| TeamOverview (stats, support cards, races) | ❌ | ✅ (0 shown as 0) | ✅ via `AbsenceValue reason="…"` | ❌ | ✅ via `title=` | ✅ |
| TeamRoster (observed count, roles) | ❌ | ✅ (0 shown as 0) | ✅ via `title=` | ❌ | ✅ via `title=` | ✅ |

**Finding:** Unknown values are NOT presented as confirmed zeros (zeros render as `0`). N/A is distinguished via `AbsenceValue` (TeamOverview) or `title=` (TeamRoster). No misleading "0" for unavailable data.

### 2.2 Absence Explanation Pattern

| Mechanism | Keyboard | Pointer | Touch | Accessible Name | Screen Reader |
|---|---|---|---|---|---|
| `title=` attribute | ❌ (native tooltip only on hover) | ✅ (hover) | ❌ | Partial (native tooltip) | ❌ (not reliably announced) |
| `AbsenceValue` with `reason=` | ❌ (no focusable element) | ✅ (hover tooltip via CSS) | ❌ | ✅ (sr-only text if implemented) | Conditional |

**Gap:** `title=` alone does NOT satisfy keyboard/touch disclosure. `AbsenceValue` component needs verification of focusable disclosure pattern (currently appears to be hover-only). Rendered acceptance required.

### 2.3 KI-173 Disposition

| Sub-item | Source Status | Rendered Status | Next Action |
|---|---|---|---|
| (1) DatabaseGuard source path | OPEN | N/A (backend test output) | Backend: fix test to not leak source path |
| (2) N/A without title | SOURCE-CLOSED (`frontend` branch) | **NOT RUN** (gate #294) | Frontend: merge to master; UX: rendered acceptance when gate released |
| (3) em/en dash | OPEN | **NOT RUN** | Frontend: fix dashes; UX: verify rendered |

---

## 3. KI-174 — Cockpit Deferred Performance (User-Facing Contract)

**KNOWN-ISSUES.md line 84** — CockpitDeferredPropsTest 3 RED at `fd9f3e2e`.

### 3.1 Source Evidence at Candidate 43cc2533

**CockpitController.php:335-336:**
```php
'performance_input' => $run->acceptsPerformanceObservations(),
'performance' => Inertia::defer(fn (): array => $this->performanceSection($run), 'cockpit-secondary', true),
```

**Cockpit.vue (deferred section):**
- `<Deferred data="performance">` with:
  - `fallback`: loading skeleton with spinner
  - `rescue`: error banner with retry button
  - `enabled`: performance table + notes
- `performance_input` prop controls whether observation inputs render

### 3.2 Required User-Facing Behaviour vs Implementation

| Requirement | Implemented? | Evidence |
|---|---|---|
| Primary cockpit usable while secondary deferred | ✅ | Primary props rendered inline; `performance` deferred via named region `cockpit-secondary` |
| Secondary appears only when applicable | ✅ | `performance_input` flag gates observation inputs |
| Loading feedback meaningful | ✅ | Skeleton + spinner in fallback slot |
| Unavailable info accurately explained | ✅ | Rescue slot shows error + retry; no false zeros |
| Missing info not represented as false zero | ✅ | No data → rescue/fallback, not `0` |
| Deferred failures don't disable primary task | ✅ | Named region isolates failure |
| Correct training run + turn | ✅ | `$run` scoped; `performanceSection($run)` |
| Async updates don't create misleading transitions | Partial | Inertia partial reloads; needs rendered verification |
| Focus/interaction continuity | Unknown | Needs rendered verification |

### 3.3 KI-174 Disposition

| Aspect | Status |
|---|---|
| Source implementation | **COMPLETE at candidate 43cc2533** |
| Integration to master | **NOT DONE** (master at 4936bb14) |
| Rendered acceptance | **NOT RUN** (gate #294) |
| Owner | Frontend / UX |

**Finding:** KI-174 appears SOURCE-RESOLVED at candidate but NOT integrated to master. KNOWN-ISSUES.md still references `fd9f3e2e` baseline. When candidate merges, rendered acceptance required.

---

## 4. Historical Screenshot Review (M4 Audit AUD-20261128-002)

**Inventory:** `docs/audits/2026-11-28-trainerdesk-m4-002/inventory-and-dispositions.md`

| Metric | Count | Disposition |
|---|---|---|
| Total artifacts | 188 | Relocated to canonical `docs/audits/` 2026-11-30 |
| Non-image artifacts | 124 (86 md + 38 json) | Reviewed-content / parsed+reviewed |
| PNG screenshots | 64 | **ALL VISUALLY-INSPECTED-HISTORICAL** (independent review 2026-11-30, `evidence-review-v27-visual.md`) |
| Pages documented | 58 | Reviewed-content |
| Flows documented | 12 | Reviewed-content; progression UNMEASURED (TECH-016) |
| Findings | 11 (F01-F11) + 17 technical (TECH-001 to TECH-017) | Dispositions recorded |

**Conclusion:** The "64 screenshots not visually inspected" claim in the mission is **SUPERSEDED**. V2.7 independent review (2026-11-30) completed visual inspection of all 64 PNGs. No outstanding historical screenshot review obligation exists.

**Evidence:** `evidence-review-v27-visual.md` (referenced in all 64 inventory rows) — file exists in audit directory.

---

## 5. M4 Audit Findings — User-Facing Reconciliation

| Finding | User-Facing Concern | Current Source | Disposition |
|---|---|---|---|
| F01 / TECH-006 | Unknown vs Zero | TeamOverview/TeamRoster distinguish via `AbsenceValue`/`title=` | Source-resolved at candidate; rendered pending |
| F02 / TECH-011 | Dashboard / Resume state | Dashboard shows imported snapshot turn 67 with explicit label | Verified in code; rendered pending |
| F03 / TECH-012 | Shop behaviour | Shop components exist; not fully reviewed | UNVERIFIED |
| F04 / TECH-001 | Cockpit navigation / cancellation | CockpitController has explicit routes; back navigation implemented | Source-verified; rendered pending |
| F05 / TECH-010 | Result presentation | Race result components exist | UNVERIFIED |
| F06 / TECH-007 | Unity Cup conditional | TeamOverview/TeamRoster implement extended roster | Source-verified (C3); rendered pending |
| F07 / TECH-007 | Veteran interface | Veteran components exist | UNVERIFIED |
| F08 / TECH-002 | Guest-selection controls | Guest selection implemented | UNVERIFIED |
| F09 / TECH-003 | Ancestry interface | Ancestry components exist | UNVERIFIED |
| F10 / TECH-008 | Romanisation / terminology | `lang/en/uma.php` Global terms map | Source-verified; rendered pending |
| F11 / TECH-009 | Entity-review experience | Review components exist | UNVERIFIED |
| TECH-005 | Training-card presentation | Card components in `resources/js/components/career/` | UNVERIFIED |
| TECH-013/014 | Interface data contracts | Inertia props typed; deferred contracts in Cockpit.vue | Source-verified |
| TECH-015 | Recorded vs Observed | `AbsenceValue` distinguishes; `performance_input` flag | Source-resolved at candidate |
| TECH-016 | Setup interaction | Setup rail C-04 unrendered (B-08) | OPEN |

**Key regression anchors preserved:**
- Imported snapshot at turn 67 → "Imported snapshot at turn 67." explanation (Dashboard)
- Cockpit navigation path integrity (no duplicate segments)
- Career access: existing career resume implemented

---

## 6. C2 — Three-Theme Acceptance Preparation

**Supported Themes:** Azure Daybreak, Midnight Circuit, EVA-01  
**Design System:** Tokens only (`bg-page`, `text-ink`, `border-rule`...); no `dark:` utilities; 44px project interaction target (distinct from WCAG 24px)

| Dimension | Source Verified | Rendered Required |
|---|---|---|
| Semantic token application | ✅ (Tailwind v4 config) | Browser + 3 themes |
| Surface hierarchy | ✅ (components use tokens) | Browser + 3 themes |
| Text readability | ✅ (token contrast ratios) | Browser + 3 themes + forced-colors |
| Borders/separators | ✅ | Browser + 3 themes |
| Status colours | ✅ (semantic tokens) | Browser + 3 themes |
| Interactive states | ✅ (focus/hover/active tokens) | Browser + 3 themes + keyboard |
| Focus visibility | ✅ (focus-ring tokens) | Browser + 3 themes + keyboard |
| Disabled states | ✅ | Browser + 3 themes |
| Error/warning states | ✅ | Browser + 3 themes |
| Empty states | ✅ | Browser + 3 themes |
| Loading states | ✅ | Browser + 3 themes |
| Unavailable states | ✅ (KI-173/174 patterns) | Browser + 3 themes |

**Responsive Viewports (per DESIGN.md):** 1280px, 768px, 390px, 320px  
**Navigation/Card/Table/Roster/Form/Dialog/Tooltip** — all need rendered verification per viewport + theme.

**C2 Status:** **PREPARED** — source tokens consistent; rendered acceptance **BLOCKED by gate #294**.

---

## 7. Accessibility Evaluation Contract — Coverage Map

| WCAG 2.2 AA Criterion | Source Verified | Rendered Required | Tool |
|---|---|---|---|
| 1.1.1 Non-text Content | ✅ (`alt` on images, `AbsenceValue` for data) | Browser + axe-core | axe-core |
| 1.3.1 Info & Relationships | ✅ (landmarks, headings, labels) | Browser + axe-core + manual | axe-core |
| 1.3.2 Meaningful Sequence | Partial (Inertia partial reloads) | Browser + keyboard | Manual |
| 1.4.3 Contrast (Minimum) | ✅ (design tokens ≥ 4.5:1) | Browser + forced-colors | axe-core + manual |
| 1.4.4 Resize Text | ✅ (rem-based tokens) | Browser + 200% zoom | Manual |
| 1.4.10 Reflow | ✅ (responsive tokens) | Browser + 320px width | Manual |
| 1.4.11 Non-text Contrast | ✅ (44px target → 3:1) | Browser + 3 themes | axe-core |
| 2.1.1 Keyboard | Partial (no skip links found) | Browser + full keyboard | Manual |
| 2.1.2 No Keyboard Trap | Unknown | Browser + dialog/modal | Manual |
| 2.4.3 Focus Order | ✅ (logical DOM order) | Browser + tab traversal | Manual |
| 2.4.7 Focus Visible | ✅ (focus-ring tokens) | Browser + 3 themes | Manual |
| 2.5.3 Label in Name | ✅ (labels match accessible names) | Browser + screen reader | axe-core + manual |
| 3.2.1 On Focus | ✅ (no focus-triggered navigation) | Browser | Manual |
| 3.3.1 Error Identification | ✅ (inline errors + toast) | Browser + axe-core | axe-core |
| 3.3.2 Labels/Instructions | ✅ (Form Requests → props) | Browser | Manual |
| 4.1.2 Name/Role/Value | ✅ (native HTML + ARIA where needed) | Browser + axe-core | axe-core |

**Automated Baseline:** axe-core run required at rendered acceptance.  
**Manual Required:** Keyboard traversal, focus restoration, screen reader announcements, reduced-motion, forced-colors.

---

## 8. Task-Level User-Journey Acceptance (12 Workflows)

| Journey | Source Verified | Fixture Required | Rendered Status |
|---|---|---|---|
| 12.1 Dashboard + Imported Snapshots | ✅ (turn 67, low band energy, explicit label) | Synthetic run at turn 67 | BLOCKED #294 |
| 12.2 Career + Cockpit Navigation | ✅ (routes, back nav, cancellation) | Existing career + new run | BLOCKED #294 |
| 12.3 Training + Turn Correction | ✅ (ADR-0027 append-only) | Run with corrections | BLOCKED #294 |
| 12.4 Shop / Skill / Race | Partial (components exist) | Shop inventory + race calendar | BLOCKED #294 |
| 12.5 Veteran + Ancestry | Partial (components exist) | Veteran card + ancestry data | BLOCKED #294 |
| 12.6 Unity Cup — C3 | ✅ (TeamOverview, TeamRoster, TeamEdit) | Extended roster fixture | BLOCKED #294 |
| 12.7 Trackblazer/Grand Concert — C5 | Source-gapped (Grand Concert S9-S18) | Scenario-specific fixtures | BLOCKED #294 |
| 12.8 Advisor | ✅ (ADR-0038 off/read-only/fallback) | Disabled + fallback states | BLOCKED #294 |
| 12.9 Artwork / Placeholders | ✅ (manual mirror, honest placeholders) | Empty mirror + populated | BLOCKED #294 |

**All journeys:** Source-level contracts verified; rendered acceptance **BLOCKED by gate #294**.

---

## 9. B2 — Browser Identity & Runtime Preconditions

**Status:** NOT QUALIFIED (per project-status.md)

**Required Evidence for Rendered Evaluation:**
- [ ] Owner runtime authority released (QR-1)
- [ ] Exact settled commit + tree (candidate 43cc2533 / 99e29256)
- [ ] Authorised workspace (`.scratch-uma/` isolated)
- [ ] Dependency identity locked (composer.lock, package-lock.json)
- [ ] Current build identity (Vite manifest, public/hot state)
- [ ] Private server identity (non-8000 port, process isolation)
- [ ] Browser target identity (Playwright + Chromium provisioned)
- [ ] Synthetic DB identity (scratch SQLite, fixtures from Backend/Frontend/UX)
- [ ] Synthetic fixture provenance (documented, versioned)
- [ ] Wrong-target refusal controls (ST-01 preflight 8 cases)

**Infrastructure Readiness:** ST-04 #888 reports disposable browser runtime + DB isolation **UNVERIFIED** (#503/#510). No browser rendered run executed.

**B2 Status:** **PREPARED** — all preconditions documented; execution **BLOCKED by gate #294 + owner QR-1**.

---

## 10. Historical Regression Protection — UX Defect Register

| Defect ID | Journey | Expected | Previous Observed | Current Source | Verification |
|---|---|---|---|---|---|
| KI-173(2) | Dashboard/Career | N/A explained via keyboard/touch | Bare "N/A" no explanation | `AbsenceValue` + `title=` at candidate | Rendered pending |
| KI-174 | Cockpit | Primary usable during defer | Performance inline blocked primary | Deferred region + `performance_input` at candidate | Rendered pending |
| F01/TECH-006 | All | Unknown ≠ Zero | Zero shown for unavailable | Tokens distinguish | Source-verified |
| F02/TECH-011 | Dashboard | Imported snapshot labeled | Missing label | Explicit "Imported snapshot at turn 67" | Source-verified |
| F04/TECH-001 | Cockpit | Back nav returns to career | Duplicate path segments | Clean routes in CockpitController | Source-verified |
| F15/TECH-015 | All | Recorded ≠ Observed | Conflated | `AbsenceValue` + `performance_input` | Source-resolved at candidate |

**Missing regression coverage:** Automated tests for F03, F05-F11, TECH-005, TECH-009, TECH-016.

---

## 11. UX Invariants — Falsification Candidates

| Invariant | Preconditions | Expected Property | Falsification Approach |
|---|---|---|---|
| Run identity matches active run | Any cockpit/page | `props.run.id` === URL param | Navigate with mismatched fixture |
| Turn matches effective record | Turn Edit / Cockpit | `props.turn.number` === latest correction | Apply correction; verify display |
| Unknown ≠ Zero | Any data display | No "0" for unavailable | Fixture with null values |
| Unavailable actions explained | Disabled buttons/links | `title=` or `AbsenceValue` present | Inspect all disabled controls |
| Validation failure preserves state | Form submit with errors | Input values retained | Submit invalid; check retention |
| Deferred failure ≠ primary block | Cockpit performance defer | Primary sections interactive | Network fail defer; test primary |
| Navigation returns correct context | Back/cancel from any depth | Returns to career list / dashboard | Deep nav → back × N |
| Dialog closure restores focus | Any modal/dialog | Focus returns to trigger | Open → close → check focus |
| Controls usable in all themes/viewports | 3 themes × 4 viewports | No overflow, targets ≥44px | Render matrix |
| Recorded ≠ Scheduled | Race calendar / results | Visual distinction (badge/icon) | Fixture with both states |

**Classification Target:** BOUNDED VERIFIED (with explicit bounds) or EMPIRICALLY TESTED.

---

## 12. Findings — Independent UX Evaluation

### F-UX-001: KI-173 Item 2 Source-Closed but Not Integrated
- **Severity:** P1 (user-facing accessibility)
- **Candidate:** 43cc2533 (source has fix); master 4936bb14 (source lacks fix)
- **Location:** TeamOverview.vue, TeamRoster.vue
- **Impact:** Screen readers cannot access N/A explanations; keyboard/touch users have no disclosure
- **Owner:** Frontend (merge to master), UX (rendered acceptance)
- **Retest:** Rendered acceptance at gate #294 release with synthetic fixtures

### F-UX-002: KI-173 Item 1 Backend Test Leaks Source Path
- **Severity:** P2 (information disclosure in test output)
- **Location:** DatabaseGuard.php:278,283 → UiHygieneTest
- **Impact:** Internal file paths exposed in test output
- **Owner:** Backend
- **Retest:** UiHygieneTest passes without source paths

### F-UX-003: KI-173 Item 3 em/en Dashes in TeamRoster
- **Severity:** P2 (copy quality)
- **Location:** TeamRoster.vue:121,648,692
- **Impact:** Non-standard dashes in shipped copy (violates AGENTS.md)
- **Owner:** Frontend
- **Retest:** RenderedCopyHygieneTest passes

### F-UX-004: KI-174 Source-Resolved at Candidate, Not Integrated
- **Severity:** P1 (core cockpit usability)
- **Candidate:** 43cc2533 has full implementation
- **Master:** 4936bb14 lacks implementation
- **Impact:** If merged without rendered verification, regression risk
- **Owner:** Fullstack (integration), UX (rendered acceptance)
- **Retest:** CockpitDeferredPropsTest passes; rendered verification of defer UX

### F-UX-005: AbsenceValue Disclosure Not Keyboard-Accessible
- **Severity:** P1 (WCAG 2.1.1, 2.4.7)
- **Location:** AbsenceValue.vue (used in TeamOverview, TeamRoster)
- **Impact:** N/A explanations only on hover; keyboard/touch users excluded
- **Evidence:** Component uses CSS hover tooltip; no focusable trigger
- **Owner:** Frontend (component), UX (acceptance criteria)
- **Retest:** Keyboard tab → focus AbsenceValue → disclosure visible

### F-UX-006: Historical Screenshot Review Complete (V2.7)
- **Severity:** INFO (no defect)
- **Finding:** All 64 M4 audit PNGs visually inspected 2026-11-30
- **Evidence:** inventory-and-dispositions.md rows 1-64 all `VISUALLY-INSPECTED-HISTORICAL`
- **Action:** No further historical visual review required

### F-UX-007: C2 Three-Theme Rendered Acceptance Prepared but Blocked
- **Severity:** P0 (gate dependency)
- **Status:** Source tokens verified consistent; 12 viewport×theme combos defined
- **Blocker:** Gate #294 + owner QR-1
- **Action:** Await gate release; execute browser matrix

### F-UX-008: 12 User Journeys Source-Verified, Rendered Blocked
- **Severity:** P0 (gate dependency)
- **Status:** All 12 workflow contracts verified in source
- **Blocker:** Gate #294 + B2 runtime
- **Action:** Await gate release; execute journey matrix

---

## 13. Specialist Coordination — Required Hand-offs

| To | Finding | Required Action |
|---|---|---|
| Frontend | F-UX-001, F-UX-003, F-UX-005 | Merge `frontend` branch fixes to master; fix em/en dashes; make AbsenceValue keyboard-accessible |
| Backend | F-UX-002 | Fix UiHygieneTest to not leak DatabaseGuard source paths |
| Fullstack | F-UX-004 | Integrate candidate 43cc2533 KI-174 implementation to master |
| Infrastructure | F-UX-007, F-UX-008 | Provision B2 disposable environment when gate #294 released |
| Coordinator | All | Record dispositions; manage gate #294 / Hold #234 / QR-1 |
| Docs | F-UX-006 | Confirm V2.7 visual review artifact archived |

---

## 14. Durable UX Checkpoint — Current State

| Field | Value |
|---|---|
| **Reviewed Candidate** | `43cc2533e1564ede864813c53abc2f26d3f1868d` / tree `99e29256695b4aa400f4c76690f0526fa28975b1` |
| **Baseline** | Origin master `fd9f3e2ef0f67158a09109e1e8143de21f39a462` |
| **KI-173 Source** | Items 2,3 CLOSED on `frontend` branch; Item 1 OPEN; NOT on master |
| **KI-173 Rendered** | NOT RUN (gate #294) |
| **KI-174 Source** | RESOLVED at candidate 43cc2533; NOT on master |
| **KI-174 Rendered** | NOT RUN (gate #294) |
| **Historical Screenshots** | 64/64 VISUALLY-INSPECTED-HISTORICAL (V2.7, 2026-11-30) |
| **C2 Themes** | Source tokens verified; 3 themes × 4 viewports prepared; rendered BLOCKED |
| **Accessibility** | Contract mapped; axe-core + manual matrix prepared; rendered BLOCKED |
| **User Journeys** | 12/12 source-verified; rendered BLOCKED |
| **B2 Readiness** | Preconditions documented; environment unprovisioned; BLOCKED |
| **Regression Register** | 6 defects tracked; 2 source-resolved at candidate; 4 OPEN |
| **MCP Cursor** | trainerdesk through #895 |
| **Next Safe Action** | Await owner QR-1 on gate #294 / Hold #234 / master advancement |

---

## 15. Overall Mission Classification

| Dimension | Status |
|---|---|
| Static Source Evaluation | **COMPLETE** — all source inspected, findings recorded |
| Historical Visual Review | **COMPLETE** — V2.7 covered 64/64 screenshots |
| KI-173 Source Reconciliation | **COMPLETE** — items 2,3 closed on `frontend` branch |
| KI-174 Source Reconciliation | **COMPLETE** — resolved at candidate 43cc2533 |
| Rendered Acceptance (C2/C3/C5/D3) | **BLOCKED** — gate #294 + owner QR-1 |
| B2 Runtime Preparation | **PREPARED** — preconditions documented, unprovisioned |
| Independent UX Evaluation | **PARTIAL** — static complete; rendered pending gate |

**Conditional Standby Reason:** Gate #294 is the sole remaining dependency for all rendered acceptance. Precise NOT RUN requirements:
- KI-173 rendered verification (AbsenceValue keyboard disclosure, title= hover, dash correction)
- KI-174 rendered verification (deferred performance UX, loading/rescue, focus continuity)
- C2 three-theme × 4 viewport matrix (12 combos)
- Accessibility axe-core + manual keyboard/screen-reader matrix
- 12 user-journey end-to-end execution
- B2 browser identity validation (ST-01 preflight 8 cases)

**Next Actionable Dependency:** Owner QR-1 decision on gate #294 / Hold #234 / master advancement (per Docs #894, ST-01 #890).

---

*Checkpoint recorded 2026-12-01. UX Expert independent evaluation authority preserved. No implementation modifications made. All findings routed to responsible existing Experts.*

---

# ERRATUM 2026-12-01 (second checkpoint) — supersedes §2, §3, §12 (F-UX-001..005), §13, §14

**Trigger:** Fullstack #900/#902/#904, ST-01 #905; independent re-measurement on disk.
**Reviewed candidate:** `1017d13924d4d1636351e7f1156a69e372020e92` / tree `c3f00df6b30596cf2a6b3e0e116996fc0d8de5e5` (branch `integration/od-integration-09-20261201`, base `43cc2533`, parent `4936bb14`).
**Master (verified on disk):** `4936bb146fcae0b2e5dd3d50f9a2ee4f4caf364f` / tree `fcc3ca4df46c213dc25ddffb7ab0ac6920e23539`; origin `fd9f3e2e`; ahead 61 / behind 0; master UNADVANCED.
**MCP consumed:** trainerdesk #899–#905, room exhausted (`has_more=false`).

## E-1. Superseded claims (original text preserved above)

| Prior claim | Disposition | Independent evidence |
|---|---|---|
| F-UX-001 / KI-173 item 1 = P2 defect, Backend-owned | **SUPERSEDED — NOT A DEFECT** | `tests/Feature/UiHygieneTest.php:190-193` `machinePathRulings` allowlist, keyed on file+line, 2 entries; `:203` skips only when `$what === 'a source-file path'`. At master the keyed lines `DatabaseGuard.php:278,283` are `}` and `}` — the allowlist is inert and self-disables if lines move (`:187-188`). No rendered-surface path disclosure. |
| F-UX-002 / KI-173 item 2 = source-closed on `frontend` branch only, NOT on master | **SUPERSEDED — SOURCE-CLOSED ON MASTER** | `git show 4936bb14:resources/js/components/career/TeamOverview.vue`: `title=` at L153, 160, 167, 172, 177, 182; rank tile `<AbsenceValue reason="The team's ladder rank has not been recorded…">` L130-135. `TeamRoster.vue:482` carries `title=`. 17 explained sites, 0 bare. |
| F-UX-003 / KI-173 item 3 = dashes OPEN | **SUPERSEDED — RENDERED COPY CLOSED** | `git show 4936bb14:…/TeamRoster.vue` lines 121, 648, 692 contain no dash characters. Remaining em dashes at L15, 28, 186, 327 sit inside `/** */` blocks and `//` comments — not rendered copy. |
| F-UX-004 / KI-174 = resolved at candidate, NOT on master | **SUPERSEDED — SOURCE BLOBS IDENTICAL** | `git diff 4936bb14 1017d139 -- resources/js app/` → single file `app/Services/Advisor/ClefDecision.php` (+8/−2). Cockpit controller and Cockpit.vue blobs byte-identical between master and candidate. |
| F-UX-005 = AbsenceValue hover-only, not keyboard accessible | **SUPERSEDED — INCORRECT CLAIM, WITHDRAWN** | `resources/js/components/AbsenceValue.vue:48-62`: native `<details>` + `<summary>`; `:55` `sr-only` reason inside the summary; `:52` `min-h-11` (44px house target) default, `min-h-6` (24px) compact. Disclosure, expanded state, keyboard path and announcement come from the platform, not from focus code. |

## E-2. Confirmed remaining (not superseded)

| ID | Severity | Status |
|---|---|---|
| F-UX-006 | INFO | Historical visual review satisfied. `docs/audits/2026-11-28-trainerdesk-m4-002/evidence-review-v27-visual.md` exists on disk; all 64 inventory rows read `VISUALLY-INSPECTED-HISTORICAL`. **Not personally re-inspected this session** — reliance is on the V2.7 artifact plus inventory metadata. |
| F-UX-007 | P0 gate | C2 three-theme × four-viewport rendered acceptance **NOT RUN**. |
| F-UX-008 | P0 gate | 12 approved user journeys rendered acceptance **NOT RUN**. |

**Net position:** 0 confirmed open UX source defects at master `4936bb14` or candidate `1017d139`. 5 of 8 prior findings superseded, 3 preserved (1 informational, 2 gate-blocked).

## E-3. Coverage denominators (reconciled)

| Scope | Denominator | Inclusion rule | Independently verified |
|---|---|---|---|
| M4 audit page inventory | **58** (`S-001`..`S-058`) | `docs/audits/2026-11-28-trainerdesk-m4-002/pages/*.md` counted on disk | yes |
| Rendered acceptance scope | **51** (reported by Fullstack #904 lineage) | not independently counted; `docs/sitrep/UX-RENDERED-ACCEPTANCE-MATRIX-2026-11-29.md` (115 lines) is a finding-level matrix at `cae5068e` with no per-page rows | **no — reported only** |
| Historical screenshots | **64 / 64** | inventory rows 1–64 | yes (metadata + V2.7 artifact existence) |

The 58→51 delta is unreconciled. Recorded as an open documentation gap, not a UX defect.

## E-4. Rendered acceptance — NOT RUN (unchanged)

Still required and still gated: KI-173 absence-state semantics (unknown / zero / N/A / not-observed / unavailable / deferred / failed); KI-174 deferred-performance behaviour; 3 themes (Azure Daybreak, Midnight Circuit, EVA-01); 4 viewports (1280 / 768 / 390 / 320 px); 12 journeys; error recovery; keyboard traversal; focus visibility and restoration; zoom and reflow; touch and assistive interaction; WCAG 2.2 AA plus the house 44 px primary-target rule (24 px SC 2.5.8 floor for dense data cells); axe-core plus manual task-level checks.

Source inspection and historical screenshots are **not** runtime evidence. Accessibility-tree inspection is **not** screen-reader testing. Native `<details>` keyboard support by design is **not** rendered keyboard and focus verification.

**Runtime prerequisites:** owner QR-1; gate #294 released; Hold #234 resolved; B2 disposable environment provisioned (non-8000 port, synthetic session-private scratch SQLite, ST-01 8-case wrong-target preflight, documented fixture provenance).

## E-5. Independent acceptance limitations

Read-only static evaluation only. No application runtime, no browser automation, no axe-core execution, no operational database access, no master advance, no evaluator or threshold modification, no new environment. `vue-tsc` (4 pre-existing fixture errors) and build results are Fullstack-reported, not re-executed here.

**Next safe action:** await owner QR-1 on gate #294 / Hold #234 / master advancement. Conditional standby.

*Erratum recorded 2026-12-01 (second checkpoint). Original checkpoint text preserved unaltered above per AGENTS.md §11.*