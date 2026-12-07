# UX Independent Acceptance Amendment — candidate `88d52972` / tree `06af23de`

**Role:** UX Expert (OWNER-CONFIRMATION-PENDING authority — no canonical-doc or main-checkout modification authority)
**Purpose:** Revision-specific independent acceptance amendment for Frontend, Fullstack and Coordinator. Non-canonical report artifact. Does not modify or relocate `docs/sitrep/UX-RENDERED-ACCEPTANCE-MATRIX-2026-11-29.md` (preserved in place).
**Method:** Read-only source access via `git show <commit>:<path>` against local clone; no working-tree mutation, no runtime, no database access.

---

## 1. Revision attribution

| Item | Identity |
|---|---|
| Candidate commit | `88d52972` (branch `master-candidate`, local + origin) |
| Candidate tree | `06af23de9cad8e5ca89fa225ccb81fb3f1f185b1` (= `git rev-parse 88d52972^{tree}`) |
| Local master (defect baseline) | `cae5068e` (ahead 18 / behind 0 vs origin `fd9f3e2e`; working tree dirty: 18 modified, 36 untracked) |
| `06af23de` vs `88d52972` | Same revision: `06af23de` is the tree object of commit `88d52972` |

Master is **not** an ancestor of, nor descendant of, `88d52972`; they are separate lines. Findings below are bound to exact revision/tree.

---

## 2. Finding classification (KI-173 / KI-174)

Classification vocabulary per steering: Present on master · Corrected in candidate · Present in candidate · Unverified · Rendered acceptance outstanding.

| # | Finding (owner) | Master `cae5068e` | Candidate `88d52972` / tree `06af23de` | Classification |
|---|---|---|---|---|
| KI-173-1 | League-placement tile bare `N/A` w/o `title` (Frontend) | `TeamOverview.vue:147` `<div v-else class="v na">N/A</div>` | `:153` `title="The league standing ... has not been recorded."` | Present on master; **Corrected in candidate** |
| KI-173-2 | Preseason-wins tile bare `N/A` w/o `title` (Frontend) | `:161` bare N/A | `:160-161` `title="No band ... names this standing"` | Present on master; **Corrected in candidate** |
| KI-173-3 | Unity Trainings tile bare `N/A` w/o `title` (Frontend) | `:166` bare N/A | `:172` `title="No Unity Training tally ..."` | Present on master; **Corrected in candidate** |
| KI-173-4 | Spirit Bursts tile bare `N/A` w/o `title` (Frontend) | `:171` bare N/A | `:177` `title="No Spirit Burst tally ..."` | Present on master; **Corrected in candidate** |
| KI-173-5 | Extreme Bursts tile bare `N/A` w/o `title` (Frontend) | `:176` bare N/A | `:182` `title="No Extreme Burst count ..."` | Present on master; **Corrected in candidate** |
| KI-173-6 | Observed-members tile bare `N/A` w/o `title` (Frontend) | `:211` bare N/A | `:217` `title="... has not been recorded ..."` | Present on master; **Corrected in candidate** |
| KI-173-7 | Team-rank tile bare `N/A` w/o reason (Frontend) | `:130` `{{ props.team.rank ?? 'N/A' }}` bare | `:130-135` `<AbsenceValue compact reason="The team's ladder rank has not been recorded..."/>` when null | Present on master; **Corrected in candidate** |
| KI-173-8 | Roster observed-count bare `N/A` w/o `title` (Frontend) | `TeamRoster.vue:481` `<span class="text-ink-muted">N/A</span>` | `:482` `title="The client's own member count has not been recorded..."` | Present on master; **Corrected in candidate** |
| KI-173 item 1 | DatabaseGuard canonical path exposed in refusal text (Backend) | `canonicalPath()` interpolated into refusal msgs (`:270,:292,:346`) | `PROTECTED_LABEL = '<protected canonical database>'` used instead (`:43,:317,:447,:455,:512`) | Present on master; **Corrected in candidate (Backend-owned)** |
| KI-174-1 | `Inertia::defer` secondary `performance` region absent (Frontend/Fullstack) | `CockpitController.php:326` `'performance' => $this->performanceSection($run)` inline; `rg Inertia::defer app` = 0 | `:336` `'performance' => Inertia::defer(fn (), 'cockpit-secondary', true)` | Present on master; **Corrected in candidate** |
| KI-174-2 | `performance_input` capability-flag prop absent from Cockpit payload (Frontend/Fullstack) | No `performance_input` key; only a doc-comment reference (`:824`) | `:335` `'performance_input' => $run->acceptsPerformanceObservations(),` | Present on master; **Corrected in candidate** |
| KI-174-3 | Cockpit.vue `<Deferred>` consumer + rescue/retry | Not at HEAD (candidate/working tree only) | `Cockpit.vue:1089` `<Deferred data="performance">` (candidate) | Present on master (absent); **Corrected in candidate** |

**No finding is "Present in candidate" or "Unverified": every site was read at the exact candidate revision.**

---

## 3. Rendered acceptance

- Status: **NOT RUN / BLOCKED** (gate #294 holds; no infrastructure-qualified disposable runtime authorized; operational port 8000 and its database forbidden).
- Contract retained unchanged from the existing matrix: three themes (Azure Daybreak / Midnight Circuit / EVA-01), four viewports (1280 / 768 / 390 / 320), keyboard-only navigation, focus order/visibility, modal/error recovery, responsive overflow at 320px, reduced motion, contrast (WCAG 2.2 AA 1.4.3), target sizing (WCAG 2.2 AA 2.5.8 normative minimum; TrainerDesk 44px house bar separate/stricter).
- WCAG 2.2 reference: https://www.w3.org/TR/WCAG22/ (extracted; normative criteria distinguished from TrainerDesk house targets).
- No screenshots manufactured; no visual acceptance declared from source alone. Source-level copy defects (KI-173 bare N/A) are static FAILs independent of rendering.

---

## 4. Disposition / requests

**Frontend:** No new candidate defect exists. All KI-173 item 2 bare-`N/A`-without-title sites and KI-174 deferred-`Performance`/`performance_input` sites are corrected at `88d52972`/tree `06af23de`. **Do not request unnecessary implementation changes.** Re-verify at render once gate #294 releases a disposable runtime; bind to exact candidate revision/tree.

**Fullstack:** KI-173 item 1 (DatabaseGuard canonical-path exposure) is corrected in candidate and remains Backend-owned; no Fullstack action required from this amendment beyond confirming `assertWriteSafe` uses `PROTECTED_LABEL` at candidate.

**Coordinator:** This document is the pending Coordinator update (Kanban + trainerdesk-chat MCP unavailable in-session: native `kanban_*` tools not in schema; connector not connected). Rendered acceptance cannot proceed until gate #294 releases an infrastructure-qualified disposable runtime (private process/port, no port 8000, no genuine DB). Consolidate pending handoffs; do not duplicate tasks; do not mark complete on source edits alone.

---

## 5. Preservation statement

Existing artifact `docs/sitrep/UX-RENDERED-ACCEPTANCE-MATRIX-2026-11-29.md` is preserved in place: not deleted, not relocated, not edited. This amendment references it but does not supersede its master-state findings (which remain accurate for `cae5068e`).

---

## Capability usage (this cycle)

- Hermes native Kanban tools: UNAVAILABLE — not in schema; reported as pending Coordinator update.
- trainerdesk-chat MCP: UNAVAILABLE — connector not connected.
- Holographic `fact_store`/`fact_feedback`: USED — candidate-verified correction recorded below.
- Built-in memory: USED — role authority (OWNER-CONFIRMATION-PENDING) and gate status referenced; no durable entries deleted.
- Session-search: USED — recovered prior sitrep/finding context.
- Native file/search/patch/write: USED — read-only `git show` inspection + this amendment report.
- `.tooling` utilities: NOT REQUIRED — no build/lint/migration needed for a read-only source review.
- Playwright: NOT REQUIRED — rendered acceptance blocked by gate #294; cannot run.
- TinyFish / Firecrawl / Context7: NOT REQUIRED — verification performed via read-only git against the local clone; WCAG 2.2 criteria extracted from the W3C URL already provided.
