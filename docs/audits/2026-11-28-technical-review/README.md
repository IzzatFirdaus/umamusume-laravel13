# TrainerDesk independent technical implementation audit — final report

**TECH-20261128-001** · 2026-11-28 · revision `cae5068e17fd310861e0f13cf9138358b3856b48`

---

## 1. Identity and authority

Independent technical implementation audit of the TrainerDesk Laravel/Inertia/Vue application, conducted as a single autonomous primary agent. No subagents, delegations or additional sessions were created.

The completed frontend audit `AUD-20261128-002` (`docs/audit/2026-11-28-trainerdesk-m4-002/`) was used **solely** as a reference inventory and a source of investigation targets. Its directory was read and left byte-identical; its conclusions are neither repeated as authority nor amended. Every finding in this register was substantiated independently from source at the cited line.

Scope: the authorised B-01–B-08 implementation inspections, with emphasis on the seven source-only setup wizard pages (S-005–S-011) and their shared dependencies, plus the shared files behind the frontend register's targets.

| Document | Contents |
|---|---|
| [findings-register.md](findings-register.md) | 17 canonical findings, stable `TECH-0NN` identifiers |
| [root-cause-analysis.md](root-cause-analysis.md) | 8 root causes, deduplicated across findings |
| [regression-register.md](regression-register.md) | Per-finding test gap and smallest closing test |
| [coverage-and-method.md](coverage-and-method.md) | Counts, method, and stated limits |

---

## 2. Executive summary

**Seventeen findings. Eleven High or Medium severity. Six are not in the frontend register.**

The single most consequential fact is not a defect but a state: **`UiHygieneTest` is failing at HEAD.** The rule that forbids an unexplained `N/A` is correct, well-designed and currently red, naming seven sites. The fix exists in history (`1eb09bae`) and was reverted by the audited commit (`cae5068e`). While that gate is red, no new violation of the same rule can be detected — the defect's cost is small, the loss of the signal is not.

The second is a pattern rather than an instance: **ten Inertia props are computed server-side and never consumed by any page**, and every one of them passes its feature test. The suite proves the producer half of a contract and nothing proves the consumer half. This is how a route name came to live in two files (`LegacySelect.forwardUrl`), how a documented removal became a half-removal (`scenarioCaps`), and how a duplicated message channel appeared (`statusNotice`).

The third is a false claim in shipped copy: the roster tells a Trainer that the backend reconciles the recorded and observed member counts. Nothing in `app/` reconciles them.

Beyond that, the frontend register's targets are confirmed with more precise mechanisms than the frontend audit could establish from the rendered side — most importantly TECH-002, where the guest checkbox has *no* accessible name (not a poor one) because it is a `<label>` nested inside a `<label>`, and TECH-003, where the ancestry node is an `<li>` inside an `<li>`.

**No release qualification is offered. No remediation was implemented. No rendered inspection was repeated.**

---

## 3. Findings

Severity reflects user or engineering consequence. Confidence reflects how mechanically the defect follows from the source.

### 3.1 High severity

| ID | Finding | Confidence | Class |
|---|---|---|---|
| TECH-001 | Delete-confirmation Cancel appends `/cockpit` to a URL that already ends in `/cockpit`; returns 404 | High | Producer–consumer contract |
| TECH-002 | Guest-parent checkbox has no accessible name — `<label>` nested inside `<label>` | High | Accessibility contract |
| TECH-006 | Seven bare `N/A` markers; the guard forbidding them is failing at HEAD | High | Copy rule + broken gate |

### 3.2 Medium severity

| ID | Finding | Confidence | Class |
|---|---|---|---|
| TECH-003 | Ancestry node emits `<li>` into a host that already supplies `<li>` | High | Component contract |
| TECH-004 | Result `<dl>` groups contain `<p>`/`<div>` siblings of `dt`/`dd` (three sites, one data-conditional) | High | Markup contract |
| TECH-005 | Training card repeats the same `<dl>` defect (two blocks) — **new** | High | Markup contract |
| TECH-007 | Veteran label has no discriminator beyond trainee, scenario, calendar date | High / Medium | Identity contract |
| TECH-010 | Cockpit states a reward tier is "secured" under an interpretation the same payload disputes | High | Certainty overstatement |
| TECH-013 | Ten Inertia props produced and never consumed — **new** | High | Contract drift |
| TECH-014 | Feature tests pin payload keys no page consumes — **new** | High | False regression assurance |
| TECH-015 | Roster copy asserts a backend reconciliation that does not exist — **new** | High | False behavioural claim |
| TECH-017 | `typecheck:vue` passes despite missing required props — **new** | High | Tooling gap |

### 3.3 Low severity

| ID | Finding | Confidence | Class |
|---|---|---|---|
| TECH-008 | "Romanisation" row is populated from voice-actor columns | High | Semantic mislabelling |
| TECH-009 | Race-review detail emits trainee-specific costume guidance for race candidates | High | Conditional rendering |
| TECH-011 | Dashboard disclosure summary below the 44px house target | High | Design conformance |
| TECH-012 | Shop-rotation hint describes "the model layer" rather than the input constraint | High | User-facing copy |
| TECH-016 | Seven setup `GET` handlers write to the session — **new** | High | HTTP semantics |

### 3.4 Correspondence to the frontend register

| Frontend | Technical | Relationship |
|---|---|---|
| F01 | TECH-006 | Confirmed; adds the executed gate failure and the revert provenance |
| F02 | TECH-011 | Confirmed |
| F03 | TECH-012 | Confirmed |
| F04 | TECH-001 | Confirmed; adds the mechanism and the missing test |
| F05 | TECH-004 | Confirmed; **extends** to a third site at `Result.vue:530` |
| F06 | TECH-010 | Confirmed; game rule explicitly not adjudicated |
| F07 | TECH-007 | Confirmed |
| F08 | TECH-002 | Confirmed; **mechanism corrected** — no accessible name, not merely misplaced text |
| F09 | TECH-003 | Confirmed; **resolved** — one host, one mechanism |
| F10 | TECH-008 | Confirmed |
| F11 | TECH-009 | Confirmed |

No frontend finding was rejected. Three were sharpened, one was extended, and six technical findings have no frontend counterpart.

---

## 4. Root causes

Detailed in [root-cause-analysis.md](root-cause-analysis.md). Summary:

| Cause | Produces | One-line mechanism |
|---|---|---|
| RC-1 | TECH-001 | A prop named `run_url` is consumed as a run base in one file and a cockpit URL in another; nothing states which |
| RC-2 | TECH-002, TECH-017 | A shared component is used outside its declared contract and the typecheck does not object |
| RC-3 | TECH-003, 004, 005, 006 | Three incompatible conventions for "value plus its explanation" |
| RC-4 | TECH-006 | A correct gate is failing, so it cannot gate |
| RC-5 | TECH-013, 014 | Only the producer half of every contract is tested |
| RC-6 | TECH-010, 012, 015 | Copy asserts behaviour the code does not perform |
| RC-7 | TECH-007 | Identity derived from display fields instead of stored identity |
| RC-8 | TECH-016 | A `GET` mutates session state |

Five of the eight are contract failures between two parties that each behave correctly alone. The codebase's per-file documentation is unusually thorough — several findings required reading a docblock that correctly states a rule the same file then violates. The gap is enforcement across boundaries, not knowledge.

---

## 5. Severity and confidence distribution

| Severity | Count | IDs |
|---|---|---|
| High | 3 | TECH-001, 002, 006 |
| Medium | 9 | TECH-003, 004, 005, 007, 010, 013, 014, 015, 017 |
| Low | 5 | TECH-008, 009, 011, 012, 016 |

| Confidence | Count | Note |
|---|---|---|
| High | 17 | Every finding is visible in source text and its consequence follows mechanically |
| Medium | 0 standalone | TECH-007 and TECH-009 carry a Medium qualifier on *frequency/consequence*, not on mechanism |

No finding is rated Low confidence. Two findings (TECH-007, TECH-009) have a proven mechanism and a consequence that depends on data or reviewer behaviour not exercised here; that dependency is stated in the finding rather than lowering the mechanism's confidence.

---

## 6. Affected contracts

**6.1 Controller → page props.** `run.run_url` (TECH-001); ten unconsumed keys (TECH-013); the producer-only test pattern (TECH-014).

**6.2 Component → caller.** `BaseCheckbox` required props and its self-rendered `<label>` (TECH-002, TECH-017); `AncestryNode`'s implicit "I am a list item" contract (TECH-003).

**6.3 Markup content models.** `<dl>` (TECH-004, TECH-005); `<li>` (TECH-003).

**6.4 Copy vs behaviour.** Roster reconciliation claim (TECH-015); "model layer" (TECH-012); "secured" (TECH-010); "Romanisation" heading (TECH-008).

**6.5 Shared producers with multiple consumers.** `VeteranRow::label()` — three consumers, one producer (TECH-007). `TeamPanelBuilder::teamSection()` — the `warning_message` reaches both cockpit and board (TECH-010).

**6.6 Quality gates.** `UiHygieneTest` (TECH-006, red); `typecheck:vue` (TECH-017, passing on a violation).

---

## 7. Regression gaps

Full table in [regression-register.md](regression-register.md). Two systemic gaps:

**G1 — No structural markup assertions anywhere.** Twelve browser specs cover the builder, result page and training card. None asserts document structure. TECH-003, 004 and 005 are each detectable by one axe rule and invisible to every existing test.

**G2 — Producer assertions outnumber consumer assertions.** Six feature tests assert payload keys; none asserts a page renders one. This asymmetry is the mechanism behind TECH-013 and TECH-014.

Cheapest high-value closures, in order:

1. Re-land the TECH-006 fix — the gate is already written and would then protect the rule again.
2. Promote the TECH-013 scan to a test — roughly forty lines, closes a whole class.
3. One axe run over three existing fixtures — closes TECH-003, 004, 005.
4. One assertion on Cancel's `href` — closes TECH-001.

---

## 8. Proposed corrections, ordered

Sequenced by risk reduction per unit of change, not by severity alone.

**8.1 Stop the bleeding (one commit each).**

1. **TECH-006** — re-land `1eb09bae`. Restores a working gate. No new code.
2. **TECH-001** — remove the `+ '/cockpit'` in `ConfirmDelete.vue:65`. One line.
3. **TECH-002** — supply `id`, `name` and `label` to the guest checkbox; drop the outer `<label>`. Four lines.

**8.2 Close the class.**

4. **TECH-013 / TECH-014** — decide per prop: consume or delete. Add the scan as a test.
5. **TECH-003 / 004 / 005** — apply one markup convention; add axe assertions.
6. **TECH-017** — determine why the checker is silent; fix or document.

**8.3 Correct the claims.**

7. **TECH-015** — either implement reconciliation or remove the sentence. Removal is smaller and honest.
8. **TECH-010, 012, 008, 009** — copy corrections; no logic change.

**8.4 Design and semantics.**

9. **TECH-007** — conditional discriminator in `VeteranRow::label()`.
10. **TECH-011** — `min-h-11` on the summary.
11. **TECH-016** — derive `visited` from stored draft keys.

**8.5 Explicitly not proposed.** No broad redesign. No restructuring of the prop layer beyond the specific keys listed. No change to threshold arithmetic, validation bounds or domain data.

---

## 9. Acceptance criteria

Per-finding criteria are in [findings-register.md](findings-register.md). The conditions for accepting the remediation of this register as a whole:

1. `php artisan test --filter="never renders a visible N/A"` passes, and a deliberately introduced bare `N/A` makes it fail again.
2. No `Inertia::render` payload key is unreferenced by its page, or each exception is annotated at the production site.
3. No test asserts a payload key that no page consumes.
4. No `<dl>` group contains a non-`dt`/`dd` child; no `<li>` is a direct child of another `<li>`; no `<label>` is nested in another `<label>` — each verified by an automated assertion, not by reading.
5. Cancel on the delete confirmation returns HTTP 200 to the cockpit by pointer and keyboard, with no `DELETE` issued.
6. Every guest-parent checkbox has a non-empty accessible name identifying purpose and parent slot.
7. Two distinct Veterans sharing trainee, scenario and date produce distinguishable labels in both selection controls and both comparison headings.
8. No shipped copy asserts behaviour the code does not perform.
9. A bare `GET` of each setup step leaves the session unchanged.
10. `npm run typecheck:vue` fails on a removed required prop of a shared form component, or the reason it cannot is documented.

---

## 10. Suggested responsible Experts

| Expert | Findings | Nature of work |
|---|---|---|
| Frontend Developer | TECH-001, 002, 003, 004, 005, 008, 009, 011, 012 | Template and component edits; copy |
| Laravel Backend Developer | TECH-007, 010, 013, 014, 016 | Producer fixes, test corrections, GET purity |
| Frontend Developer + Laravel Backend Developer (joint) | TECH-015 | Copy decision requires a product call on whether to implement reconciliation |
| Tooling / Build owner | TECH-017, and the TECH-013 enforcement rule | Checker configuration; the prop-consumption scan as a gate |
| QA / Test owner | G1, G2 in §7 | axe assertions; producer-consumer pairing |

TECH-006 is a Frontend Developer change with a Backend Developer gate run; it needs no new design decision, only the re-landing of a reviewed diff.

---

## 11. Unverified conditions

Stated so that no reader over-reads this register.

1. **No rendered inspection.** Every claim is source-level. Consequences that depend on runtime state (TECH-007's collision frequency, TECH-009's reviewer behaviour, TECH-011's measured height) are qualified in their findings.
2. **No mutation.** No write route was exercised. TECH-016's side effect is established from `markVisited` and its seven callers, not from an observed session change.
3. **Setup wizard rendered behaviour unobserved.** All seven pages were read in full and their prop contracts verified; none was rendered.
4. **`TrainingRunController` read in cited ranges only.** A defect elsewhere in that file was not sought.
5. **The prop-drift scan is a floor, not a ceiling.** It cannot see a prop consumed via `v-bind` spread, consumed only through a type import, or consumed only in a comment (the last would produce a false negative). No such case was observed.
6. **Structural scans are token-based on SFC source.** A violation introduced by a child's own template is attributed to the child. Every reported site was checked by hand in both directions.
7. **`typecheck:ts` not run.** TECH-017 is scoped to the Vue half.
8. **PHP static analysis not run.** `phpstan.neon` is present and was not executed; PHP-side claims are from reading.
9. **Untracked advisor providers not inspected.** `app/Services/Advisor/Cloudflare*.php` are outside the audited surface (the advisor is a conditional JSON route, not a page).
10. **The working tree is dirty.** Ten modified and twenty-six untracked files exist; none is in an inspected path. This audit describes the committed source.

---

## 12. Exit checklist

| Item | State |
|---|---|
| B-01–B-08 implementation inspections completed within authorised scope | Yes |
| Seven setup wizard pages inspected | 7 of 7, source-only |
| Setup shared dependencies inspected | 4 of 4 |
| Findings independently substantiated from source | Yes, every finding |
| Findings beyond F01–F11 identified | 6 new |
| Root causes deduplicated | 8 causes, 17 findings |
| Stable identifiers assigned and not reused | Yes, `TECH-001`–`TECH-017` |
| Regression gaps recorded per finding | Yes |
| Acceptance criteria stated per finding | Yes |
| Responsible Experts suggested per finding | Yes |
| Application source modified | **No** |
| Remediation implemented | **No** |
| Mutation-dependent tests executed | **No** |
| Rendered UI/UX inspection repeated | **No** |
| Frontend audit directory modified | **No** — byte-identical |
| Astra's conclusions altered or contradicted | **No** |
| Subagents, delegations or extra sessions created | **No** |
| Combined findings reconciliation begun | **No** |
| Implementation, v2.2 integration, release qualification begun | **No** |

**Audit complete. Product acceptance is not offered and release sign-off is not given.** Two conditions prevent it: a failing quality gate at HEAD (TECH-006) and ten unconsumed props whose tests report green (TECH-013, TECH-014). Neither is difficult to close; both are prerequisites for trusting any subsequent green result.
