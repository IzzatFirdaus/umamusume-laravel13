# docs/audits — Audit Index

Central index for all audit artifacts in this repository. Organized by audit type and date.

## 18 December 2026 · Trainer Desk UX

[Audit AUD-20261218-001](2026-12-18-trainer-desk-ux/TRAINER-DESK-UX-AUDIT-2026-12-18.md) covers all 58 routed Vue pages at four widths in one theme. Full state and accessibility verification remains open.

## Directory Structure

| Category | Path | Description |
|----------|------|-------------|
| **Reconciliation Register** | [`reconciliation-register/`](reconciliation-register/) | Master register of all reconciliation rounds |
| **Reconciliation Rounds** | [`reconciliation-rounds/`](reconciliation-rounds/) | Individual Rice Shower Unity Cup reconciliation reports (rounds 2–7) |
| **UX Walkthroughs** | [`ux-walkthroughs/`](ux-walkthroughs/) | Step-by-step UX walkthroughs and resolutions for Rice Shower Unity Cup |
| **Capability Matrix** | [`capability-matrix/`](capability-matrix/) | Capability matrix for Rice Shower Unity Cup |
| **MWG Audit** | [`mwg-audit/`](mwg-audit/) | Modern Web Guidance audit report |
| **Grey Parity** | [`grey-parity/`](grey-parity/) | Grey/parity color audit (executive summary, measurements, recommendations) |
| **Browser Observations** | [`browser-observation-2026-11-14/`](browser-observation-2026-11-14/) | Browser test observation — 2026-11-14 |
| | [`browser-observation-2026-11-15/`](browser-observation-2026-11-15/) | Browser test observation — 2026-11-15 |
| | [`browser-observation-2026-11-15-followup/`](browser-observation-2026-11-15-followup/) | Follow-up corrections & verification — 2026-11-15 |
| **RS-UC Dated Audits** | [`RS-UC-2026-10/`](RS-UC-2026-10/) | Rice Shower Unity Cup audit — October 2026 (screenshots) |
| | [`RS-UC-2026-11-snapshot-door/`](RS-UC-2026-11-snapshot-door/) | Snapshot Door feature audit — November 2026 |
| | [`RS-UC-2026-12/`](RS-UC-2026-12/) | Rice Shower Unity Cup audit — December 2026 |
| | [`RS-UC-2026-13/`](RS-UC-2026-13/) | Rice Shower Unity Cup audit — January 2027 |
| **Scenario Detail** | [`RS-UC-SCENARIO-DETAIL-2026-11-09/`](RS-UC-SCENARIO-DETAIL-2026-11-09/) | Scenario detail audit — 2026-11-09 |
| **Trainer Desk v3 UX** | [`trainer-desk-v3-ux/`](trainer-desk-v3-ux/) | Trainer Desk v3 UX audit with scenario research |
| | [`trainer-desk-v3-ux-retest/`](trainer-desk-v3-ux-retest/) | Retest screenshots for v3 UX |
| **Advisor AI** | [`2026-11-22-advisor-ai-audit/`](2026-11-22-advisor-ai-audit/) | Advisor integration audit and [JSON response contract](2026-11-22-advisor-ai-audit/advisor-api-contract.json) |
| **TrainerDesk M4 Product Audit** | [`2026-11-28-trainerdesk-m4-surface-inventory/`](2026-11-28-trainerdesk-m4-surface-inventory/) | Task 01 — frontend surface inventory and initialized coverage matrix (`AUD-20261128-001`) |
| **Agent Environment Audit** | [`2026-12-09-agent-environment-audit/`](2026-12-09-agent-environment-audit/) | Qoder Desktop session capability audit vs AGENTS.md §9/§10a/§10b (`AUDIT.md`, evidence-backed, lettered recommendations) — **Phase 2** approved-items execution + root-cause corrections in [`PHASE-2.md`](2026-12-09-agent-environment-audit/PHASE-2.md); **Phase 3** integration remediation + readiness matrix in [`PHASE-3.md`](2026-12-09-agent-environment-audit/PHASE-3.md) with prepared diffs ([P0](2026-12-09-agent-environment-audit/P0-PLAYWRIGHT-DIFF.md), [P1](2026-12-09-agent-environment-audit/P1-BOOST-DIFF.md), [P4](2026-12-09-agent-environment-audit/P4-SKILL-DISPOSITION.md)) and the [delegation-ledger bootstrap](2026-12-09-agent-environment-audit/DELEGATION-LEDGER-BOOTSTRAP.md); **Phase 4 (closure)** 49-path restoration, runtime-regression fix (MissingAppKey → header errors), connector remediation verified through Qoder's layer, final verdict in [`PHASE-4.md`](2026-12-09-agent-environment-audit/PHASE-4.md) + [P0 evidence & closure addendum](2026-12-09-agent-environment-audit/P0-EVIDENCE.md) — handback to Main recorded (mailbox 1351) |

## Navigation

- **Start here**: [`reconciliation-register/RECONCILIATION-REGISTER.md`](reconciliation-register/RECONCILIATION-REGISTER.md) — master register linking all rounds
- **Latest reconciliation**: [`reconciliation-rounds/rice-shower-unity-cup-round7-reconciliation.md`](reconciliation-rounds/rice-shower-unity-cup-round7-reconciliation.md)
- **Latest UX walkthrough**: [`ux-walkthroughs/rice-shower-unity-cup-ux-walk-8.md`](ux-walkthroughs/rice-shower-unity-cup-ux-walk-8.md)
- **Grey parity decision**: [`grey-parity/06-final-signoff.md`](grey-parity/06-final-signoff.md)
- **README**: [`README.md`](README.md) — original directory overview

## Naming Convention

- Directory names use kebab-case with dates: `browser-observation-YYYY-MM-DD`
- Report files use descriptive names with round/version numbers
- Screenshot directories live inside their parent audit directory under `screens/` or `screenshots/`

## Maintenance

When adding new audits:
1. Create a dated directory under `docs/audits/`
2. Add an entry to this INDEX.md
3. Include a `00-coverage.md` or `README.md` inside the audit directory
4. Keep screenshots in `screens/` or `screenshots/` subdirectory

## Registered 2026-11-30 (OD-V27-07 relocation)

| Directory | Audit | Contents | Review state |
|---|---|---|---|
| [`2026-11-28-trainerdesk-m4-002/`](2026-11-28-trainerdesk-m4-002/README.md) | `AUD-20261128-002` frontend audit, baseline `cae5068e` | 188 scoped artifacts: errors 1, shared 1, flows 12, pages 58, evidence 116 (86 md, 64 png, 38 json) + 19 top-level reports | content reviewed; 64 PNG integrity-verified, visual review NOT-INSPECTED (no vision tool); rendered acceptance gated (#294) |
| [`2026-11-28-technical-review/`](2026-11-28-technical-review/README.md) | `TECH-20261128-001` V4 technical audit | 5 files, 17 finding groups | source dispositioned against `ec08be7d`; TECH-007 Backend-owned; TECH-016 implementation held |

Registration files inside the M4 directory: `inventory-and-dispositions.md` (188 rows, SHA-256), `errata-additive.md` (5 discrepancies, 2 retractions), `evidence-review-v27-frontend.md`, `evidence-review-v27-ux.md`, `reconciliation-v26.md`. Historical files retain original names and bytes.


## Registered 2026-12-08 (loose artifacts, per `README.md` rule 1)

| File | Audit | Owner | State |
|---|---|---|---|
| [`AUD-20261208-AUD-001.md`](AUD-20261208-AUD-001.md) | `AUD-20261208-AUD-001` independent technical audit register, initial cycle | Audit | register established; v3.0.0 NOT QUALIFIED |
| [`AUD-20261208-UX-001.md`](AUD-20261208-UX-001.md) | `AUD-20261208-UX-001` UX independent acceptance | UX | independent evaluation, no implementation |
| [`AUD-20261208-A2-DBSAFETY-001.md`](AUD-20261208-A2-DBSAFETY-001.md) | `AUD-20261208-A2-DBSAFETY-001` A2 database-safety recovery equivalence | Fullstack / Coordinator | plan row A2 of the 2026-12-05 qualification plan |
| [`AUD-20261208-BRANCH-RECONCILIATION-002.md`](AUD-20261208-BRANCH-RECONCILIATION-002.md) | `AUD-20261208-BRANCH-RECONCILIATION-002` appearance-delivery branch disposition | Main | deletion recommendation WITHDRAWN; branch non-deletable until routed |
| [`AUD-20261208-DOCS-BRANCH-ROUTING-003.md`](AUD-20261208-DOCS-BRANCH-ROUTING-003.md) | `AUD-20261208-DOCS-BRANCH-ROUTING-003` Docs routing of the 39 delivery-only paths | Docs | recommendation only; nothing executed |

All five are untracked working-tree artifacts awaiting the integration window; registration here is the index row `docs/INDEX.md` requires, not an acceptance of their content.
