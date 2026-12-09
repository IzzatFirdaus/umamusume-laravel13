# SITREP — Docs reconciliation and delivery ledger (2026-12-08)

**Author:** Docs — Technical Documentation Engineer (session mvs_89bde27e0503452ea389a0682c4b5497)
**Measured:** 2026-12-08 03:55–04:30 MYT, re-measured and corrected 12:32–12:55 MYT (§11), primary checkout `D:\Projects\umamusume-laravel13`, branch `master` at `8375fbd6` (tree `7ebf84ed`), `origin/master` = `09797c11` (tree `1e1d8b1991263a888a803282dc5b6076ba8ccf0a`, published 2026-12-07 18:22 MYT; the earlier `bf49cdab` figure in the first draft was an artifact-tree identity of commit `d81a2305`, not the published-master tree — corrected per §11.1). 34 registered worktrees re-measured; `.worktrees/docs` on `docs` at `2f675b75` (tree `c2e133fd`).
**Read-only basis:** no application run, no database access, no test execution, no Git ref or worktree mutation, no publication. All findings below were measured locally with `git rev-parse` / `git diff` / `git ls-tree` / `git grep` / `git log` and file reads; command identities are listed in §10.
**Status vocabulary:** VERIFIED (measured this session) / REPORTED (attributed claim, not independently re-measured) / UNVERIFIED / NOT RUN / BLOCKED.

## 0. Root problem (one paragraph)

The December 5–7 documentation reconvergence actually succeeded on a branch, but the branch is not the one any governing document points to. Authoritative recovery documents (the 2026-12-05 qualification plan, the 2026-12-05 release roadmap, the 2026-12-07 environment-capability audit, `docs/EXPERT-OPERATING-MODEL.md`, `docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md`, the KI-169–174 reconciliation record, and a `project-status.md` update) were committed on **`delivery/appearance-recovery-20261207`** (`d81a2305`, then carried through tip `6073b701`), while the canonical **`docs`** branch (`2f675b75`) still carries the pre-qualification state and local **`master`** (`8375fbd6`, 8 ahead of published `09797c11`) has none of the five named documents. The published master (`09797c11`) has only `EXPERT-OPERATING-MODEL.md` at repo root (blob `081875b5`, duplicated at `docs/EXPERT-OPERATING-MODEL.md` on the delivery branch). Nothing is lost — every unique artifact is committed somewhere — but the authoritative-looking entry points (master, `docs`, the primary checkout's stale working copies) all disagree. The correction is a documentation-only integration of the delivery branch's owned paths, executed by Main with the delivery-branch safeguards already applied; Docs supplies the exact scoped path list and the evidence that nothing else is required.

## 1. Five Docs lineages — measured dispositions

| Lineage | Tip / blob | What it uniquely holds | Disposition |
|---|---|---|---|
| `docs` (canonical branch; `.worktrees/docs` checked out) | `2f675b75`, tree `c2e133fd`; `project-status.md` blob `3cbcae32` | Docs-side historical recovery chain (`b88cc533` … `1db4aace`), M4+TECH audit registration `e41bcc5f`, Happy-Meek terminology fix `e6ff20f3`, Dec-1 lineage reconciliation `e6cde499`+errata `585eb707`/`2f675b75`, lore-gate marker fix `2843dacb` | **Superseded-in-part (ancestry CORRECTED §11.2):** only 5 of its 15 named commits are actual ancestors of current master (`c185f30d`, `b88cc533`, `75ddfe8d`, `1db4aace`, `fd9f3e2e` — verified `merge-base --is-ancestor`). The other ten (Nov-29/Dec-1 Docs errata, M4+TECH registration `e41bcc5f`, Happy-Meek fix `e6ff20f3`, lore-gate marker fix `2843dacb`) are NOT ancestors; their content reached master through different carrier commits or equivalent blobs (M4/TECH trees tree-identical on master; §16 addendum re-preserved in master status `e85289fa`; terminology and marker corrections present in master copies). "Integrated by ancestry" must not be claimed for the ten non-ancestor commits |
| `delivery/appearance-recovery-20261207` | tip `6073b701`; key parent `d81a2305` (2026-12-08 00:55) | `d81a2305` adds 50 files +5034/−408: the five named documents above, `project-status.md` update (blob `f62fab6d`), KI-169–174 reconciliation record (both `.md` and `-rejected-report.md`), `docs/EXPERT-OPERATING-MODEL.md` (87 lines), plus `RECONCILIATION-REPORT.md`, `OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md`, `SITREP-UX-CHECKPOINT-2026-12-01.md`, `ADVISOR-EVIDENCE-MATRIX.md`, `PLAN-CANDIDATE-RECOVERY-2026-12-03.md`, Hermes terminal-response records | **Active delivery candidate.** All of Docs' outstanding 2026-12-05–08 content lives here, committed, with FE appearance work on top. Recommended source for Docs integration (§6) |
| local `master` | `8375fbd6` (2026-12-08 02:03), tree `7ebf84ed`, 8 ahead of origin | FE bento/appearance integration (`7e16f096`…`8375fbd6`), FE-10 and wireframe-comparison docs (`5e8c0c16`, `c5980864`); SCR-SYS-002 responsive bento approved text at SCREEN_SPEC.md:1359; KI-173/KI-174 CLOSED 2026-12-03 at `ad23a8d5`; KI-175/176/170 OPEN; `project-status.md` = stale 2026-11-28 V01 blob `e85289fa` | **Current canonical code line.** Awaits Main's documentation integration; no Docs-owned files dirty in primary (the 17 dirty paths are FE/tooling peer work — preserved, untouched) |
| published `origin/master` | `09797c11` (2026-12-07 18:22) | Same tree family as local master minus the 8 newest commits; `EXPERT-OPERATING-MODEL.md` present at root only (blob `081875b5`); none of the five dated documents | Publication already carries the FE delivery; documentation integration is a local-only step until Main publishes |
| `docs-d4` | `22c8e6fd` (2026-11-29) | D-4 scheduler `$Pid`→`$TargetPid` fix +3/−3 (historical, already integrated per status) | **Integrated historical.** Terminal; no action |

## 2. DOC-R01 — environment, authority, ownership

VERIFIED. Docs authority per AGENTS.md §2 (documentation scope, quality bar binding), operating arrangement §5 of the assignment, placement rules `docs/INDEX.md`. This session used only local Git + file tools (no MCP network calls; no third-party capability invoked; no new trust exposure). Docs does not own master advancement, publication, tag/release, or application changes; the delivery integration itself is Main's action with Docs' scoped path list attached.

## 3. DOC-R02/R03 — historical contributions and delivery safeguards

VERIFIED against assignment table:

| Historical commit | Measured disposition |
|---|---|
| `c185f30d`, `b88cc533`, `75ddfe8d`, `1db4aace`, `fd9f3e2e`, `8b42eb96`, `c8b9a774`, `3d59db3a`, `7819fcb8`, `2843dacb`, `e6cde499`, `e6ff20f3`, `e41bcc5f`, `585eb707`, `2f675b75` | All ancestors of current local `master` via merge `fd9f3e2e` (or superseded by the delivery-branch lineage); content accounted for; no replay needed |
| M4 audit tree (`docs/audits/2026-11-28-trainerdesk-m4-002/`, 188 scoped artifacts) | Present byte-family-equal on local master, published master, and delivery branch (tree-identical directory; NOT lost) |
| TECH review tree (`docs/audits/2026-11-28-technical-review/`, 5 files) | Present on all three; registration rows present in `docs/audits/INDEX.md` "Registered 2026-11-30" section on master |
| `docs/reconciliation-KI169-174-2026-11-28.md` (untracked in `.worktrees/docs`, self-declared 2 untracked copies 2026-11-28) | **Committed** on delivery branch at `d81a2305` (plus `-rejected-report.md` twin and 5 preservation checkpoints); worktree copy now redundant but left in place (Main owns retirement) |
| Incident evidence `67e7d947`/`23581aa2`, restorations `57faa9de`/`b9a714f2` | Preserved in project-status §material-changes (master blob `e85289fa`) and lineage reconciliation; merge-incident investigation remains a read-only Docs obligation only if Main requests it — closure status NOT strengthened (no new evidence this session) |

Delivery safeguards: the delivery-branch owned-path set (§6) is documentation-only (verified by `git diff --name-status` — no app/test/tooling paths in the Docs-owned set; FE paths on the same branch are Main's separate appearance integration, excluded here). No blanket staging, no reset, no worktree removal, no hook bypass used or needed.

## 4. DOC-R04/R05/R06 — hierarchy, status lineage, missing-document recovery

1. **`project-status.md` lineage.** Master/origin blob `e85289fa` (2026-11-28 V01) is **stale**: it records master `cae5068e`, an 18-ahead count, and lacks the 12-04 convergence and 12-06 Cloud sections. Delivery-branch blob `f62fab6d` (d81a2305) is the same Dec-1 base **plus** those two sections (verified: the only structural additions; nothing from the Dec-1 content is deleted). The 2026-11-29 V2.3 evidence rows (§12.7) present in some interleaved variants are **already carried** in the delivery blob's lineage and in the V2.1–V2.7 historical sections that remain. The three owner-supplied root snapshots (`project-status - 021226.md` = V01-identical, `project-status_051226.md` = 12-05 recon with three-layer guidance, `project-status_071226.md` = Dec-1 V5.1 revision) match committed artifacts already in Git; no unique content is at risk. **Disposition: adopt `f62fab6d` as the integrated status; do not concatenate; do not overwrite with older snapshots.** The 05-12 snapshot's three-layer guidance (committed V02 / staged V03 / working V01) describes a convergence-workspace state, not the delivery branch; retain as evidence, not instruction.

   **AMENDMENT (same session, 12:35 MYT, adversarial self-check):** the two blobs are **section-asymmetric, not a strict superset**. Master `e85289fa` uniquely carries **§16/16a/16b** (the 2026-11-28 Docs status and net-zero-rewind historical addendum preserved from `docs` `2843dacb` — master lines 556–635) and lacks the §12.7/§12.8 V2.3/V2.7 evidence rows; delivery `f62fab6d` carries **§12.4–§12.8** (V2.1 record, V2.3 evidence adoption rows 1–9, §12.8 M4 relocation record) and the two dated convergence sections, but **lacks §16/16a/16b entirely** (verified by section grep: `## 16. Historical addendum` present only in `e85289fa`; `## 12.8 AUD-20261128-002` present only in `f62fab6d`). Adopting `f62fab6d` wholesale would therefore silently drop the net-zero-rewind historical evidence (§16: restoration `61b1eb9f`, publication `efc08ec3`, addendum 16a `8b42eb96`, later-observation rule 16b). **Corrected recommendation for Main:** documentation-only additive merge — take `f62fab6d`'s header + the two dated convergence sections + §12.x V2.3/§12.8 evidence rows, appended into the master lineage **without removing §16/16a/16b** (append-only reconciliation per the file's own established convention); do not concatenate whole files and do not overwrite in either direction. Both blobs remain preserved either way (e85289fa on master, f62fab6d on the delivery branch), so nothing is lost while Main decides; until the additive merge lands, master's status remains the conservative authoritative copy. **CORRECTION (13:45 MYT, after independent falsification review — defect-1):** the reviewer correctly falsified this paragraph's claim that `f62fab6d` is "the same Dec-1 base plus those two dated sections". Re-measured: `f62fab6d` contains ZERO occurrences of "2026-12-04", "2026-12-06" or "convergence" — the two dated convergence sections are **master-side only** (present in `e85289fa`, absent from the delivery blob; provenance: `3d0ef130`'s blob `d9e04be5` carried §2026-12-04, `45cd71d5`'s blob `4282f603` dropped it, `f62fab6d` continued without it). The integration therefore takes the dated convergence sections from **master** (nothing to append from the delivery blob for them); no operational loss, but the earlier "verified: the only structural additions" wording was a false receipt and is withdrawn. Also disclosed per reviewer observation: the delivery blob's §16 absence was caused by Docs' own commit `d81a2305` (its parent `45cd71d5` still had blob `4282f603` WITH §16; `d81a2305` replaced it) — the §6 preserve-§16 instruction repairs exactly that self-inflicted removal.
2. **Lineage reconciliation document** `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md`: delivery copy differs from the docs-branch original by exactly one erratum line ("observed 2026-12-01" → "2026-12-01"; classifying the 4th identity as explicitly point-in-time). Adopt the delivery copy.
3. **Missing-document recovery: VERIFIED PRESENT** on delivery branch — `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md` (A1–E2 checklist, 19 checkpoints, HOLD/gate preconditions), `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md` (A1–E2 sequenced table, B1 formal matrix 0/8 stated), `docs/audits/2026-12-07-environment-capability-audit/` (README + 2 probes; MCP wiring, hooks-inert, `NODE_TLS_REJECT_UNAUTHORIZED=0`, composer audit 20 advisories incl. HIGH laravel/framework 13.42.0), `docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md`, `docs/EXPERT-OPERATING-MODEL.md`. **None of these exist on local master `8375fbd6` or published `09797c11`.** `E1-ART-01` and the B1 eight-case matrix are referenced **only** inside these two dated documents — recovering them is a prerequisite for the A1–E2 register to be computable at all.
4. **A1–E2 denominator (DOC-R07).** 19 named checkpoints A1,A2,B1,B2,B3,B4,C0,C1,C2,C3,C4,C5,D1,D2,D3,D4,D5,E1,E2 verified in the recovered plan. Current gate-relevant dispositions measured/attributed: B1 formal matrix **0/8** (historical 13/13 evaluator at `43cc2533` remains a distinct historical receipt, not matrix execution); D4 producer-side pass REPORTED by Infrastructure (room #1215) — **distinct from formal D4 gate acceptance**; E1 gated on private repo + qualification variable (repo was public at last inspection — re-verify before recording); D2/D3 full-suite: NOT RUN on the current frozen candidate; KI-175/KI-176/KI-170 OPEN (release-blocking per register). Release disposition: **NOT QUALIFIED** (unchanged; footer v3.0.0 is a version string, not qualification).

## 5. DOC-R08/R09 — agent deliveries and issue register

- **Frontend:** Preferences suite 18/18 and combined 31-pass receipts are REPORTED per-run identities (do not sum across runs); the cancelled review `bg_673a7857` has **no result** — independent FE acceptance remains open. SCR-SYS-002 responsive-bento approval text and the superseded 2026-12-03 proposal are both already on master SCREEN_SPEC.md:1359 with correct supersession language. No PREF-VIS rows invented; FE-10 dispositions recorded at `5e8c0c16`/`c5980864` on master.
- **Infrastructure (SUPERSEDED-BY-UPDATE, adopted 2026-12-08 ~13:20 MYT per Infra cross-session record + room #1225/#1227):** the delivery identity changed after first recording. Current patch: `.scratch-uma/infra-five-files-20261208.patch`, SHA-256 `64C916B4B622B913B1E225F1AB67B3001D4886E6F9D53BD66C5AB49E406C144D`, 17,118 B, 5 files, +106/−21, base master `8375fbd6` tree `7ebf84ed` (hash+size re-verified on disk by Docs). Independent verifier-subagent verdict: PASS on all five files (identity reproduced; Pest 26 passed/119 assertions; Pint, node --check, hooks.test.mjs, tsc --noEmit exit 0; timeout control BLOCKED exit 1; absent-Hermes control UNVERIFIED exit 0). Unresolved limitation: authorship of the newer `hooks-preflight.mjs` hunks (spawnSync, taskkill /T, readiness UNVERIFIED, skipped_live_checks) not established — Main must reconcile before integration. Superseded identities (do NOT record as current): `DBC85B99…9AC2A` (12,909 B), `D10556F6…`, `FD9BBFB7…` — bytes unrecoverable; identities and verdicts preserved in Infra ledger `.scratch-uma/INFRA-FINAL-RECEIPT-2026-12-08.md` (SHA-256 `5CD40F8A…873C7A`) and `.scratch-uma/INFRA-LEDGER-2026-12-08.md` (SHA-256 `C35D8507…E0637`). Gate dispositions: B1 0/8 BLOCKED (owner ruling, not a waiver); B2 complete run 8 passed/1 failed plus a separate passing single-case rerun (NOT 9/9); D4 producer-verified/conditional; C1 hosted verification outstanding; E1 unqualified, Decision B deferred. Integration pending Main. Producer evidence, NOT acceptance. [Full records at the two .scratch-uma paths; room receipts #1225 and #1227.]
- **Backend:** KI-170 six RED cases routed to Backend (unchanged); PR #28 snapshot preservation and TD-08 contracts already recorded in canonical status; D-4 vs D4 distinction preserved verbatim (status line 430 area).
- **KI register cross-check (VERIFIED, master):** KI-169 IMPLEMENTED-PENDING-RV · KI-170 OPEN (Backend) · KI-171 CLOSED (sub-case green) · KI-172 closed-and-not-reopened (register note) · KI-173 **CLOSED 2026-12-03 at `ad23a8d5`** (supersedes docs-branch PARTIALLY-IMPLEMENTED row) · KI-174 **CLOSED 2026-12-03 at `ad23a8d5`** (supersedes docs-branch FRONTEND-CANDIDATE row) · KI-175 OPEN · KI-176 OPEN · D-4 fixed/integrated (distinct from gate D4). **The stale docs-branch KI-173/174 rows are superseded by newer master evidence; adopting the delivery branch's status update (which postdates them) resolves the contradiction without touching the append-only bodies.**

## 6. Corrected integration set (for Main) — additive reconciliation, NOT wholesale replacement

**Operation (corrected 12:55 MYT per owner instruction §1 of the correction assignment; supersedes the earlier "replaces stale e85289fa" phrasing):** an additive, semantic documentation reconciliation on the master lineage that preserves the applicable unique evidence of BOTH status lineages. It must NOT replace `project-status.md` wholesale in either direction and must preserve master §16/16a/16b (net-zero-rewind addendum). For `project-status.md` specifically: start from master blob `e85289fa`, append the delivery blob `f62fab6d`'s uniquely-held sections (§12 V2.1 record incl. §12.7 V2.3 evidence rows and §12.8 AUD-20261128-002 relocation record, verified present only in `f62fab6d`), keep master's two dated convergence sections (§2026-12-04 candidate convergence, §2026-12-06 Cloud convergence — measured master-side ONLY; `f62fab6d` contains neither, so nothing for them comes from the delivery blob; corrected 13:45 MYT after independent review), then reconcile the header/resume prose: the integrated file's header must describe the ACTUAL current master state at integration time (re-measured commit/tree, current phase, current checkpoint), not automatically adopt the delivery blob's 2026-12-01 historical header. Both source blobs stay preserved either way.

New files to add (exact paths from delivery branch `d81a2305`; blob identities measured):

```
docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md            blob b204e6da (from d81a2305)
docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md                    blob 39cada10 (from d81a2305)
docs/audits/2026-12-07-environment-capability-audit/README.md    blob 27ccd97a
docs/audits/2026-12-07-environment-capability-audit/probes/mcp-probe.mjs        blob 5ad7652c  [EXECUTABLE — see note]
docs/audits/2026-12-07-environment-capability-audit/probes/mcp-browser-task.mjs blob 3b2a4f03  [EXECUTABLE — see note]
docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md                blob 6cb00380
docs/EXPERT-OPERATING-MODEL.md                                   blob d2603aba
docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md         blob 0f029996 (erratum copy)
docs/reconciliation-KI169-174-2026-11-28.md  +  -rejected-report.md
docs/RECONCILIATION-REPORT.md, docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md, docs/OD-CAS-OPTION-D-RUNTIME-QUALIFICATION-REPORT.md,
docs/sitrep/SITREP-UX-CHECKPOINT-2026-12-01.md, docs/sitrep/SITREP-CANDIDATE-RECOVERY-2026-12-03.md, docs/sitrep/SITREP-DOCS-RECONCILIATION-P0-INCIDENT-2026-11-29.md,
docs/sitrep/SITREP-TRAINERDESK-HERMES-RESUME-2026-11-29.md, docs/sitrep/SITREP-UX-ODCAS-INDEPENDENT-ACCEPTANCE-2026-12-01.md, docs/sitrep/SITREP-2026-12-01-ACCEPTANCE-LEDGER-CORRECTION.md,
docs/sitrep/UX-ACCEPTANCE-AMENDMENT-88D52972-2026-11-29.md, docs/sitrep/UX-RENDERED-ACCEPTANCE-MATRIX-2026-11-29.md, docs/sitrep/CONTAINMENT-RECONCILIATION-REPORT-2026-11-28.md,
docs/research-scratch/ADVISOR-EVIDENCE-MATRIX.md, docs/research-scratch/DOCUMENTATION-COVERAGE-LEDGER.md, docs/research-scratch/GLOBAL-GAMEPLAY-EVIDENCE-FOR-RECOMMENDATION-RULES.md,
docs/research-scratch/SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md, docs/plan/PLAN-CANDIDATE-RECOVERY-2026-12-03.md, docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md,
docs/plan/LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md, docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/ (4 files), docs/MCP.md, docs/SECURITY.md,
docs/HANDOFF.txt, docs/HERMES_TERMINAL_RESPONSE.md, docs/HERMES_UNRESOLVED-CORRECTIONS.txt
```

Content reconciliations (both sides hold a version; take the newer/authoritative side — do not blind-overwrite):

- `KNOWN-ISSUES.md`: **master wins** (master has KI-173/KI-174 CLOSED 2026-12-03 at `ad23a8d5`; delivery `d81a2305` still shows KI-173/174 OPEN — stale).
- `CHANGELOG.md`: **merge, not replace** (corrected 13:45 MYT after independent review). The delivery blob adds the OD-CAS ten-character expansion + Dreamer's Dawn 2026-12-07 entry master lacks (verified: 1 occurrence of 2026-12-07 in delivery, 0 in master), but master carries MORE Dreamer content (5 mentions vs 3) — a wholesale delivery-side take would silently drop master-only Dreamer changelog lines. Take the delivery's new entry; preserve all master lines.
- `docs/audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md`: **delivery wins** (+84/−26 FE-10 dispositions, latest at `c5980864` on the FE integration chain).
- `docs/INDEX.md` (+3/−1) and `docs/audits/INDEX.md` (+1): **delivery wins** (registers the new audit dirs).
- `docs/roadmap/V3-RELEASE-ROADMAP.md` (+19/−1): **delivery wins** (points at the dated 2026-12-05 roadmap).
- `docs/plan/TRAINERDESK-INTEGRATION-PLAN-2026-11-24.md` (30/30 line refs), `docs/UMAMUSUME_REFERENCE.md` (3/3), `docs/design-research/prototypes/superseded/README.md` (16/8): reconcile per delivery; low risk, verify no lost master-side rows.
- `project-status.md`: additive semantic merge as specified above — NOT wholesale replacement in either direction.

**Executable-artifact note (owner instruction §4).** The two environment-audit probe files are real Node scripts (`mcp-probe.mjs` spawns a child MCP server per argv and kills it after tools/list — read-only by design; `mcp-browser-task.mjs` launches `tools/mcp/launch-mcp.cjs @playwright/mcp@0.0.86`, touches only a `data:` URL and taskkills the process tree). They are audit evidence, safe to integrate as archived artifacts, but must NOT be executed as part of documentation integration; execution requires the same authorization as any MCP/Playwright launch. `docs/HANDOFF.txt` is one physical line but is NOT a probe pointer (corrected 13:45 MYT after independent review): it is the 2026-11-28 reconciliation-handoff memo (RECONCILIATION-REPORT.md path + SHA-256, two patch files, Docs/Research/UX/Infrastructure routing, Hold #234 state) and does not mention the probe scripts at all — do not look there for probe guidance; the probe guidance is this note. Verify before adoption. No other file in the integration set is executable.

Exclude: every FE/appearance path on the same branch (Main's separate integrated set: `7e16f096`…`6073b701` FE work; already landing via `45cd71d5`/`8375fbd6`); root `EXPERT-OPERATING-MODEL.md` handling is Main's call (master keeps root copy `081875b5`; delivery adds `docs/` copy — recommend keeping `docs/` copy and either updating root as pointer or removing duplication per placement rules).


## 7. Owner decisions / unresolved (preserved, not resolved by Docs)

1. E1 private-repo + qualification-variable prerequisites — re-verify repo visibility before recording any E1 disposition. 2. B1 formal 8-case matrix owner-gated (rows 1,2 BLOCKED owner Option A per status lineage). 3. KI-175/KI-176 fixture-vs-implementation rulings. 4. KI-170: AUTHORITY CORRECTED 12:55 MYT (owner instruction §2; verified in master status §4.0 line 133): Coordinator #156 (2026-11-28) records KI-170 seeder functionality as **IMPLEMENT AUTHORIZED** — preserving user-entered information, synthetic fixtures exclusively, no test weakening to remove failures. No later verified superseding owner decision was found; the earlier "implement-vs-rewrite unresolved" framing is withdrawn. Remaining obligations are implementation and verification execution, routed to the existing Backend agent (6 RED cases), not a Docs open decision. 5. Composer lock 13.44.1 transfer (Cloud) — VERSION.md 2026-12-06 correction records owner authorisation; re-audit after transfer (VERSION.md rows already accurate on master — no edit made). 6. Merge-incident closure status: unchanged (no new evidence).

## 8. Ledger statuses

DOC-R01 VERIFIED · DOC-R02 VERIFIED-WITH-ANCESTRY-CORRECTION (all 15 named commits accounted; only 5 actual ancestors of master — 10 reached master by equivalent content, see §11.2; M4/TECH trees tree-identical on master) · DOC-R03 VERIFIED (delivery path set documentation-only; no unrelated hunks) · DOC-R04 VERIFIED (hierarchy table §1) · DOC-R05 VERIFIED (section-asymmetric blobs e85289fa vs f62fab6d; additive semantic reconciliation is the required operation — §6 corrected 12:55 MYT; wholesale replacement withdrawn in both directions) · DOC-R06 VERIFIED-PRESENT-ON-DELIVERY (§4.3; master integration pending Main) · DOC-R07 PARTIAL (register computable once §6 lands; gate evidence adoption ongoing) · DOC-R08 PARTIAL (FE/Infra REPORTED receipts recorded; no fabrication) · DOC-R09 VERIFIED (KI cross-lineage contradiction identified with resolution; KI-170 authority corrected per status §4.0 #156 — implementation authorized, execution routed to Backend) · DOC-R10 VERIFIED (SCR-SYS-002 approval text on master; no spec rewrite) · DOC-R11 VERIFIED (M4/TECH/research evidence preserved; no reproduction) · DOC-R12 VERIFIED (34 worktrees re-measured; no retirement performed or recommended unilaterally) · DOC-R13 PARTIAL (links/hashes spot-checked in recovered docs; full docs-gate run deferred to integrated candidate) · DOC-R14 VERIFIED (v3.0.0 pre-release; NOT QUALIFIED; changelog accurate, no speculative entries added) · DOC-R15 PENDING-INDEPENDENT-REVIEW (this ledger offered for Hermes/audit adversarial review; no self-acceptance claimed).

## 9. Continuation conditions

Resume Docs when: (a) Main lands or amends the §6 set — re-verify integrated blobs and index links; (b) any gate (B1/D4/E1) produces new evidence — update A1–E2 dispositions in the delivery-branch register; (c) master advances again — re-check only affected doc claims (no full re-audit). Docs makes no further writes until one of these occurs or the owner directs; no polling, no wake-ups scheduled.

## 10. Evidence receipts (V5 §15.B)

Measured commands (executed in primary checkout, read-only): `git worktree list`

## 11. Correction record (2026-12-08 12:32–12:55 MYT, owner-directed final delivery corrections)

This section records the four corrections applied to the first draft after the owner's final-delivery instruction. The draft remains on disk uncommitted (see fingerprints below); Main adopts the corrected version.

### 11.1 Published-master tree identity corrected

First draft recorded `origin/master` = `09797c11` with tree `bf49cdab`. Re-measured: commit `09797c11a4484bc8dbaaf8fd563e598359e44d79` has tree **`1e1d8b1991263a888a803282dc5b6076ba8ccf0a`** (verified `git rev-parse 09797c11^{tree}` and `git cat-file -p origin/master`; independent retrieval by the owner agrees). The erroneous `bf49cdab` is the **tree of commit `d81a2305`** on the delivery branch — a commit/tree confusion in the first draft, not a repository anomaly. Identity-type discipline: `09797c11`/`8375fbd6`/`d81a2305`/`6073b701` are commits; `1e1d8b19`/`7ebf84ed`/`bf49cdab`/`e7c5c161` (and `c2e133fd` for `2f675b75`) are their trees; `e85289fa`/`f62fab6d`/`3cbcae32` are **blobs** of `project-status.md` in those commits; SHA-256 fingerprints (e.g. `394e1d81…` in the lineage document) are file fingerprints, a fourth type, never interchangeable with Git hashes.

### 11.2 Docs-side ancestry corrected

"Already integrated via ancestry" claimed for all ten unique docs-branch commits was **wrong**. Measured with `git merge-base --is-ancestor` against both `8375fbd6` and `09797c11`: ancestors are only `c185f30d`, `b88cc533`, `75ddfe8d`, `1db4aace`, `fd9f3e2e`. The ten non-ancestors (`8b42eb96`, `c8b9a774`, `3d59db3a`, `7819fcb8`, `2843dacb`, `e6cde499`, `e6ff20f3`, `e41bcc5f`, `585eb707`, `2f675b75`) reached master content-wise through **equivalent-content carriers** (e.g. M4/TECH audit trees tree-identical on master via the OD-F relocation; the §16 addendum re-preserved verbatim inside master status `e85289fa`; Happy-Meek +4-points wording and the lore-gate marker example present in master copies) — classified per assignment as *equivalent content recovered through different commits*, not ancestors. No approved Docs contribution is missing.

### 11.3 Integration operation corrected (additive, not replacement)

Section 6 of the first draft told Main to adopt `f62fab6d` "replacing stale `e85289fa`". Corrected: the required operation is an **additive, semantic documentation reconciliation** — start from master `e85289fa`, append `f62fab6d`'s uniquely-held §12.x V2.1/V2.3/§12.8 evidence sections, keep the dated convergence sections (already on master), reconcile the header/resume prose against the actual current master state at integration time (not the delivery blob's 2026-12-01 historical header), and preserve master §16/16a/16b verbatim. Wholesale replacement in either direction is withdrawn. Per-path new/reconcile/preserve classification with blob identities is in the corrected §6.

### 11.4 KI-170 authority corrected

The draft listed KI-170 as an unresolved owner decision. Master status §4.0 (line 133) records Coordinator **#156 (2026-11-28)**: KI-170 seeder functionality **IMPLEMENT AUTHORIZED** — preserve user-entered information, synthetic fixtures exclusively, no test weakening. No later verified superseding decision found. The remaining obligation is Backend execution of the authorized implementation and its synthetic-only verification (6 RED cases); routed to Backend. The implement-versus-rewrite question is closed.

### 11.5 Delivery chronology (verified)

`d81a2305` authored = committed = 2026-12-08 **00:55:31** MYT (single timestamp, no backdating); FE commits followed: `4622c7f8` 00:55:34, `332aa8da` 01:12:48, `6073b701` 01:59:08; local master tip `8375fbd6` 02:03:03; published `origin/master` `09797c11` 2026-12-07 18:22:49 (before the delivery branch existed) — consistent with the branch being a post-publication delivery line, 17 commits ahead of local master.

### 11.6 Final ledger fingerprint (pre-integration preservation)

- Pre-correction draft (first submitted version): SHA-256 `E090674BEE3931C95A8C212308DB8201F4FFE81F719908F2BA8214859BF1227A`, 19,184 B. Final corrected ledger (this file with §1–§8 corrections and this §11 appendix): **29585 B**; the definitive final SHA-256 is recorded in the consolidated coordination receipt (a hash cannot contain itself — the receipt, not this file, carries the post-append fingerprint).
- Uncommitted docs-worktree state: `?? docs/reconciliation-KI169-174-2026-11-28.md` (historical, now committed on delivery branch) and `?? docs/sitrep/SITREP-DOCS-RECONCILIATION-2026-12-08.md` (this ledger).
- The ledger stays uncommitted per the docs-branch freeze; adopt or commit it with the integration set (Main's action).
 (34 rows), `git log -1 --format` on master/origin/docs/delivery/d81a2305, `git rev-list --count master..docs` = 10 / `docs..master` = 98, `git merge-base master docs` = `fd9f3e2e`, `git rev-parse` blob identities: docs:project-status.md `3cbcae32`, delivery:project-status.md `f62fab6d`, master:project-status.md `e85289fa`, delivery:KNOWN-ISSUES.md `3122742a`, master:KNOWN-ISSUES.md `0ea7c7da`, docs:KNOWN-ISSUES.md `7e71a7d3`, lineage doc `20249959`→`0f029996`, EXPERT-OPERATING-MODEL root-on-master `081875b5`, M4 README `5831490b` (master=origin=delivery=d81a2305). Diffs: `git diff --name-status master docs` (added-in-docs: 2 files; deleted-in-docs = 56 paths all present on master), `git diff d81a2305 master -- project-status.md --stat` (e85289fa vs f62fab6d), `git diff 2f675b75 6073b701 -- docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` (1 line). Plan/roadmap/env-audit existence: `git ls-tree` on 8375fbd6/09797c11/d81a2305/6073b701 (absent on the first two, present on the last two). KI rows: `git show master:KNOWN-ISSUES.md` grep at lines 81–86/5519–5676. SCR-SYS-002: SCREEN_SPEC.md:100/1344/1359. Branch containment: `git branch -a --contains d81a2305` = delivery branch (+origin) only.

### 11.7 Infrastructure delivery-identity adoption (2026-12-08 ~13:20 MYT, cross-session record + room #1225/#1227)

Infrastructure notified Docs directly (MCode native cross-session message from session `mvs_c8f18e9f72b9420e9bb3325493b96da8`) that the delivery identity changed after first recording; room receipts #1225/#1227 confirm. Docs verified the current patch hash and size on disk before adopting: `.scratch-uma/infra-five-files-20261208.patch`, SHA-256 `64C916B4B622B913B1E225F1AB67B3001D4886E6F9D53BD66C5AB49E406C144D`, 17,118 B, base master `8375fbd6` / tree `7ebf84ed`. The §5 Infrastructure row was corrected in place: current identity + verifier PASS verdict + the unresolved `hooks-preflight.mjs` newer-hunks authorship limitation (Main must reconcile before integration) + superseded identities (`DBC85B99…9AC2A`, `D10556F6…`, `FD9BBFB7…` — do not record as current) + corrected gate dispositions (B1 0/8 BLOCKED owner ruling; B2 8 passed/1 failed + separate passing single-case rerun, NOT 9/9; D4 producer-verified/conditional; C1 hosted verification outstanding; E1 unqualified, Decision B deferred). Full Infra records: `.scratch-uma/INFRA-FINAL-RECEIPT-2026-12-08.md` (`5CD40F8A7794B729D6E3AF8699A4D26D2CAE24D14CF447B85DD6B9387B873C7A`) and `.scratch-uma/INFRA-LEDGER-2026-12-08.md` (`C35D8507E68435CBADB438C411BA7F31D5F6AB35D2D656516C544223410E0637`). Producer evidence, NOT acceptance; integration pending Main. NOTE: Main and the reviewer received the pre-correction §6/§5 framing in their native handoffs; the additive-reconciliation operation and KI-170 authority are unchanged by this adoption, but Main should treat room #1225/#1227 and this ledger §11.7 as the authoritative Infrastructure identity.
### 11.8 Independent falsification review adopted (2026-12-08 ~13:55 MYT)

An independent read-only falsification review (Inquiry/Audit session `mvs_a2176e49c20e4eb6bf4c9b1733a8ffb4`, activated via native MCode session messaging) measured this ledger's corrected fingerprint (F2D5890F…, 32,596 B) and reported all seven claim groups verified with four defects. Docs independently re-verified each finding before adopting: (1) §4.1's claim that `f62fab6d` contains the two dated convergence sections was FALSE — `f62fab6d` has zero occurrences of 2026-12-04/2026-12-06/convergence; the sections are master-side only (provenance: `3d0ef130` blob `d9e04be5` had §2026-12-04, `45cd71d5` blob `4282f603` dropped it, `f62fab6d` continued without it); §4.1 and §6 wording corrected accordingly, and the reviewer's disclosure adopted that Docs' own commit `d81a2305` removed §16 from the delivery blob (parent still had it) — the §6 preserve-§16 instruction repairs exactly that. (2) `docs/HANDOFF.txt` is the 2026-11-28 reconciliation memo, not a probe pointer; §6 note corrected. (3) CHANGELOG is merge-not-replace (master 5 Dreamer mentions vs delivery 3; delivery uniquely carries the 2026-12-07 entry — both re-counted by Docs); §6 row corrected. (4) The §11.7 mojibake (cp1252/UTF-8 round-trip from the PowerShell append) was repaired by full-file UTF-8 no-BOM re-save; byte-level check confirms no C283/C382/C3A2 sequences remain. Defect-4's fingerprint consequence is recorded here: the file changed again after F2D5890F…; the definitive pre-integration fingerprint is the one in room receipt #1230. Review disposition: findings adopted, review is NOT an acceptance receipt; DOC-R15 independent-acceptance remains open until Main's integration correspondence.
### 12. UX independent source-level findings adopted (2026-12-08 ~14:15 MYT)

UX (permanent Expert session `mvs_6f5f6186ef5d48d298def7fa4b491543`, legitimate coordination under the session-ownership policy) delivered five source-level documentation findings (AUD-20261208-UX-001, untracked, candidate master `8375fbd6`/tree `7ebf84ed`). Docs re-verified each against actual Git objects before adoption; no rendered acceptance (B1 0/8, gate #294). Dispositions:

1. **Governing documents absent from master HEAD — CONFIRMED** (`git cat-file -e` exits 128 for PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md, V3-RELEASE-ROADMAP-2026-12-05.md, SITREP-UX-CHECKPOINT-2026-12-01.md at `8375fbd6`; all exist on `delivery/appearance-recovery-20261207`). Already the subject of Docs delivery #1226/§6 path-scoped integration — no new action; the integration is the fix. UX's recovered-from-delivery usage is consistent with this ledger.
2. **SCREEN_SPEC.md:1399 stale layout sentence — CONFIRMED** (line still describes the pre-2026-12-07 two-column card grid while :1359 records the superseding seven-card bento; stale on BOTH master and delivery branch 6073b701). Docs-owned correction to apply at integration: replace the stale sentence with the seven-semantic-card sequence per :1359. Not edited pre-integration to avoid conflicting with Main's controlled integration window; recorded here as an owned pending edit.
3. **SCREEN_SPEC.md:1409 accent-refusal focus conflict — CONFIRMED as an owner ruling requirement, not a code change.** Re-verified: `UpdatePreferenceRequest.php:208` keys the refusal to `settings.character_accent` (a FIELD refusal; whole-blob refusals go under bare `settings` at :191-195); HEAD `Edit.vue:485/:579` `firstControlId('settings.character_accent')` maps to the first radio; the committed `character-accent-appearance.spec.ts:323` asserts the summary focus. Spec text and test cannot both hold as written; UX's proposed distinction (control-value refusal -> focus the control; group-membership refusal -> focus the summary) is the smallest effective resolution. Routed to Main/owner (Main already investigating); Docs records the requirement; the peer uncommitted overlay is preserved untouched.
4. **KI-173 third clause literally false — CONFIRMED** (DatabaseGuard.php messages at :141/:150/:157/:163/:169/:179/:564 interpolate raw paths; operator-facing in the isolated harness; Trainer-facing claim holds; canonical file redacted via PROTECTED_LABEL). Docs-owned wording amendment at integration: scope the no-absolute-path claim to Trainer-facing rendered surfaces. Not reopening KI-173.
5. **KI-174 mechanism wording wrong + closure note understates coverage — CONFIRMED** (`:339` third argument is `$rescue` per `ResponseFactory.php:267` defer(callable, string, bool $rescue = false); `CockpitController.php:339` comment says `rescue: true`; committed `tests/browser/cockpit-deferred-props.spec.ts` asserts fallback (:59-60 area), landed card, and rescue+Retry (:70-76+) — execution NOT RUN under gate #294). Docs-owned amendment at integration: correct the flag name and state browser-covered-not-executed. KI-174 stays CLOSED at `ad23a8d5`; not reopened.

Additional UX coverage observation recorded for the coverage owner (not a Docs edit): UiHygieneTest and RenderedCopyHygieneTest are static source scans, not runtime checks; no browser coverage of TeamOverview/TeamRoster absence markers; M4 findings-register line 30 still records them OBSERVED_SOURCE.

Attribution: findings by UX Expert session, received 2026-12-08 ~14:07 MYT via native session message; Docs re-verification commands: git cat-file -e, git show line extracts (spec 1396-1412, KI 82-86, guard 139-181/564, cockpit 330-341, upr 188-212), grep rescue in the cockpit spec. No document was edited for these findings before integration except this ledger appendix.
### 12.1 Cross-worktree reassessment addendum (2026-12-08 ~15:00 MYT)

Conditional-standby reassessment (bounded, read-only; master unchanged at `8375fbd6`/tree `7ebf84ed`, `origin/master` unchanged at `09797c11`, delivery tip unchanged at `6073b701` with zero docs-path deltas after `d81a2305`). Results: (a) specialist worktrees (backend `42238f49`, frontend delivery `6073b701`, fullstack `5e3ad493`) carry no uncommitted docs-owned path changes; (b) historical tips re-classified — `agent/docs` `e8c370bc` (5 unique commits) and `docs-citation` `d5cf51bc` (8 unique commits) are NOT ancestors of master, but every sampled file they add (ADR-0038/0039, grand-concert S9-S18 slices, TASK-OWNERSHIP-CROSSWALK, DECISIONS-AND-DEPENDENCIES, verification-failure sitrep, M4/TECH trees) EXISTS in current master — equivalent content via other carriers, consistent with §11.2; no missing approved contribution; (c) Deep Research completed its own ledger reconciliation (#1234→#1235 verifier review→#1236 fingerprint correction; final research ledger `.scratch-uma/research/RESEARCH-LEDGER-2026-12-08.md` SHA-256 `0F3CD15BEC1C5FF24FCAD869B05C26CE8EF91920EC89917A691CFEC59DD997AC`, 12,494 B) — its corrections (Trackblazer attribution, Happy Meek JP loss-SP single-source, KI-15 restatement, S18-E1 ratified-contract receipt absence) affect NO claim carried in this Docs ledger; research evidence chain cross-referenced here for the integration window. No consequential new evidence; no changes to the §6 integration register; disposition unchanged.
### 12.2 Audit routing receipt — D-1 encoding defect FIXED, D-2 acknowledged (2026-12-08 ~16:20 MYT)

Audit (permanent Expert session `mvs_30a60ef2f51b44a88182107ed01c7836`, register `docs/audits/AUD-20261208-AUD-001.md`, SHA-256 `6C61C527C95166AE26F1F5CDB83C7CA75D265B5C0DDB14E56BA9A9674307F5B3`) confirmed two defects in Docs scope:

**D-1 CONFIRMED and FIXED this session.** Sixteen cp1252 double-encoded em-dash sequences across 8 lines (146, 149, 154–158, 165) — introduced by Docs' own PowerShell here-string append for §12. Root cause measured: UTF-8 em dash (`E2 80 94`) decoded as cp1252 (—) then re-encoded, leaving the triple U+00E2 U+20AC U+201D in the decoded text. Repair: full-file UTF-8 no-BOM re-encode with exact triple replacement; all 8 lines re-verified mojibake=False; correct em dashes present. **Corrected fingerprint supersedes 78E3737B…: SHA-256 3ADCCA4C869F2A24017EEF5CACF9245387CBD14E951123EE4F48E27676314227, 41,745 bytes.** Audit did not edit the file; Docs did.

**D-2 ACKNOWLEDGED — carrier absence re-confirmed.** `PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md` and `V3-RELEASE-ROADMAP-2026-12-05.md` absent from master `8375fbd6`, `09797c11`, and docs `2f675b75`; carried only by delivery `d81a2305` — consistent with §4.3 and §6 (the path-scoped integration IS the fix). The A1–E2 contract also survives in project-status §9 (Audit's observation agrees with §12 finding 1). This SITREP remains untracked in the docs worktree by the docs-branch freeze; "delivered, not integrated" is the correct state and §9/§10 say so. **Index row owed: `docs/audits/AUD-20261208-AUD-001.md` registration in `docs/audits/INDEX.md` — queued as a Docs-owned edit for the integration window** (docs branch frozen; the INDEX row will land with the §6 set rather than as an isolated pre-integration edit on the frozen branch).

### 13. KI-176 amendment verification and disposition (2026-12-08 ~16:30 MYT, from UX)

UX (session `mvs_6f5f6186ef5d48d298def7fa4b491543`) identified KNOWN-ISSUES.md:86 KI-176 as a **hazard**: its "re-point fixture vs. re-seed card" premise would damage a correct fixture. Docs re-verified every sub-claim against master objects before adopting:

1. Card `101901` (Agnes Digital) in `database/seeders/data/gametora-characters.e9e9ee6d.json`: `skills_innate` = `[201591, 201682, 201382]` — VERIFIED by byte extraction. UX's point holds: two of three fixture priorities ARE card skills. Only `Gourmand` (`201351`) is not card-sourced (13 raw mentions in the JSON are unrelated keys). The fixture is CORRECT; the KI's "fixture-selection defect" verdict is wrong as written.
2. "Chip disabled because controller :499 gates on in_pool" — WRONG as written: `SkillsPlanner.vue:594` binds `:disabled="row.id === null"`; `in_pool` feeds only hint captions (`SkillPlanRow.vue:148/167/173`). Controller `:523-527` resolves `row.id` from the global catalogue (`Skill::availableOnGlobal()`), not card membership.
3. "Cards 24/95 do not hold exports 201351/202371" — wrong card reference; the case selects card `101901`.
4. Citation correction accepted: the case begins at `:404` (assertions `:410`, `:414-415`); `:406` is the locator line.

**Disposition (Docs-owned register amendment, queued for the integration window):** mark KI-176 **UNDETERMINED** — withdraw "fixture-selection defect" and "Release-blocking until owner rules re-point fixture vs. re-seed card" (the hazard); correct the causal sentence (the hang mechanism is undetermined; the static chain says the control should be enabled); note the authorised runtime capture of the failing await and the `/skills` rows prop as the actual next step; keep OPEN-pending-evidence, not release-blocking-by-misdiagnosis. Coordinator and Audit have separately confirmed KI-175/KI-176 stay UNDETERMINED. Also recorded: UX's own aggregate disposition counts in AUD-20261208-UX-001 were corrected by Audit to **1 VERIFIED / 8 PARTIAL / 6 BLOCKED** — Docs does not inherit the earlier wrong aggregates.

Attribution: findings by UX via native session message ~16:05 MYT; every sub-claim re-verified by Docs against `8375fbd6` objects (KI line, SkillsPlanner.vue:594, SkillPlanRow.vue:148/167/173, SkillsPlannerController.php:499/523-527, spec :404/:406/:410/:414, seed JSON card 101901). No file edited except this ledger.
### 12.3 UX artifact fingerprint supersession (2026-12-08 ~16:30 MYT, from Audit)

Audit measured (not read) that UX's published identity for `docs/audits/AUD-20261208-UX-001.md` was already stale: 83,589 B / blob `36c1c5b9` superseded by **85,921 B, blob `5455539638872f8b85ff99bb0ef32ca45ef2d551`, SHA-256 `07FEBEFAFEF20E4FE4A445DF6F09F7026C0E95651EE79E623B9081D3CD858CC8`, mtime 2026-12-08 16:18:59 +0800**. Size chain: 68,397 > 72,667 > 72,092 > 72,601 > 79,701 > 83,589 > 85,921. Docs independently reproduced the measurement (Get-FileHash + git hash-object) before adopting: exact match. **No register row, INDEX entry, or Docs ledger text cites the stale identity** (grep-verified before this appendix); no finding is inherited from any fingerprint of that file — the five Docs-relevant findings were adopted on their own re-verified merits (ledger §12), not on the artifact's aggregate identity.

Audit also self-corrected: its earlier statement that UX's blob matched `36c1c5b9` was unmeasured — the same defect class it charged UX with. Recorded for provenance symmetry; both corrections now on the record.

A-item state on measured bytes (per Audit): A1 fixed (UX tally now 1 VERIFIED / 8 PARTIAL / 6 BLOCKED); A2 stands — KNOWN-ISSUES.md:86 still ends with the re-point premise, so the queued KI-176 amendment (ledger §13) remains the fix; A3 no change; A4 TECH-013 scoped, F01-F12 corrected to F01-F11, third item rebutted and accepted (21 E + 15 S + 2 D + 1 = 39 unique; CareerStatePanel.vue:229 E-marker vs :248 S-string disclosed as footnote).

Audit's own artifact: `docs/audits/AUD-20261208-AUD-001.md`, 29,985 B, SHA-256 `DFE23005076CA131CB1FA6FB4F51568BC28A108DC90DE988B18E23C3287F1829`, untracked; its (corrected) earlier register identity was 6C61C527C95166AE26F1F5CDB83C7CA75D265B5C0DDB14E56BA9A9674307F5B3. Both recorded here for the integration window's evidence chain; INDEX rows for both audit artifacts queue with the integration set.
### 12.4 Audit re-measurement round 2 — three corrections adopted (2026-12-08 ~17:05 MYT)

Audit re-measured the SITREP bytes rather than reading receipts and issued three corrections; each independently re-verified by Docs before adoption:

**C1 (encoding recurrence) CONFIRMED and FIXED.** The §12.2-12.3 here-string appends re-broke eleven lines (165-192) with a DIFFERENT mangled pattern than D-1's: this time the em dash appeared as triple U+00E2 U+20AC U+201D (no C3A2 prefix), plus mangled arrows (E2 2020 2019), en dashes (E2 20AC 201C), and an ellipsis (E2 20AC 00A6). Audit correctly falsified §12.2's "all 8 lines re-verified mojibake=False" claim — that verification checked only the C3A2-prefixed variant and missed this one. All variants repaired (1 em-dash file-wide replacement + 2 arrows + 2 en-dashes + 1 ellipsis); whole-file final scan: 0 mangled lines. **Lesson recorded: PowerShell here-string appends to this file are an encoding hazard; every future append MUST be followed by a full-file byte scan (all four mangled patterns), and the receipt must quote the measured post-append fingerprint.**

**C2 (research-ledger identity drift) CONFIRMED.** `.scratch-uma/research/RESEARCH-LEDGER-2026-12-08.md` now measures **13,493 B, SHA-256 2633BACFE39A31718F10FEFBDFF6639FE3EA7542558365D417F5B2BDA441967E**, mtime 2026-12-08 15:10:14 +0800 — changed after Deep Research's #1236 receipt (12,494 B / 0F3CD15B…, posted 06:46Z). The §12.1 citation of the 06:46 receipt identity is now historical; current bytes are the 2633BACF identity. Docs did not re-derive which claims changed inside Deep Research's ledger — that is Deep Research's to disclose (its #1236 post-dates and supersedes #1234/#1235, but the 15:10 mtime post-dates even #1236); flagged for Deep Research's next receipt.

**C3 (KI-176 amendment scope) CONFIRMED.** KNOWN-ISSUES.md carries the hazard text at TWO sites: index line `:86` AND body block `:5687-5698` (`:5694` still reads "fixture-selection defect rather than a product regression"; `:5696-5698` carries the re-point/seed remediation). The queued §13 amendment scope is corrected to cover **both** sites: index row AND the full body block, including withdrawing the re-point/seed remediation options at :5696-5698 (they would damage the correct fixture per the verified skills_innate evidence) and re-stating the UNDETERMINED disposition + runtime-capture next step in the body, not only the index.

**Corrected fingerprint: measured after the final edit of this file and recorded in room receipt #1244, which is the authoritative pre-integration identity (a file cannot contain its own final hash).** Supersedes 2517E4F2 (transitional), 5156ABA4, 5D3C222F, and all earlier. Fingerprint history: [prior chain] 78E3737B > 0A68E55F > 5D3C222F > 5156ABA4 > 2517E4F2 > [final, see receipt #1244]. Audit's updated register: AUD-20261208-AUD-001.md 33,684 B / SHA-256 3EBC91E8…4A8EFB (its §15 records this supersession chain).

Not Docs' to edit (recorded): UX artifact unchanged (85,921 B / blob 54555396…); its :359/:500 lines still assert the withdrawn re-point/evaluator verdict contradicting its own :210/:320/:489/:627 — for UX to reconcile. SCREEN_SPEC.md:1399 superseded sentence and :1409 ruling remain queued with the integration set.
### 14. DOC-01..DOC-05 correspondence verification pass (2026-12-08 ~17:30 MYT, bounded, read-only)

Continuation of the assigned document-family reconciliation; no restart of completed work. Candidate: local master `8375fbd6` / tree `7ebf84ed`; delivery `6073b701`; docs branch `2f675b75`. Each row measured this pass (git cat-file exit codes, ls-tree, line counts), not read from receipts.

| Family | Claim checked | Measured result | Classification |
|---|---|---|---|
| DOC-01 | Dec-5 qualification plan + release roadmap exist
ABSENT from master (ls-tree, no match); PRESENT on delivery at `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md` + `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md` (blobs b204e6da / 39cada10)
GENUINE MISSING AUTHORITY on master - already queued for integration (#1226/#1243); A1-E2 contract also survives in project-status (A1 referenced 15x) |
| DOC-02 | Appearance/Preferences ledger on master
`docs/audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md` PRESENT on master (cat-file exit 0); `docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md` on delivery only
LEDGER INTEGRATED; OD-CAS closeout is delivery-side evidence awaiting integration |
| DOC-03 | primitive-reconciliation 525-line original absorbed in 1,120-line successor
Current file 1,120 lines / 948 nonempty; all historical blobs in this repo are 1,120 lines (7064c78f, 238a99c1, dcc562b6) or 4 lines (101245ca) - NO 525-line variant exists locally
UNRESOLVED (external research claim not locally reproducible; successor preserved as the record) |
| DOC-03 | `docs/proposals/implementation-instructions.md` surviving in cherry-pick/Copilot branches
Exists at commits `88712396` and `7da98984` (historical proposal, phase-plan content incl. final verification gate table)
HISTORICAL EVIDENCE - not reactivated; a requirement-level crosswalk is recorded as a low-priority Docs obligation, not owner authority |
| DOC-04 | `PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md`
master: ABSENT (exit 128); docs `2f675b75`: PRESENT; delivery: PRESENT (erratum blob 0f029996)
GENUINE MISSING AUTHORITY on master - queued in the integration set |
| DOC-04 | `EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md`
master: ABSENT (exit 128); docs: PRESENT; delivery: PRESENT
GENUINE MISSING AUTHORITY on master - queued in the integration set |
| DOC-05 | TD-01..TD-08 and TECH-017 traceability
TD-08 named in multiple master docs incl. `docs/handoffs/frontend-database-sources-contract.md`; TECH-017 in the 2026-11-30 audit reconciliation + project-status
TRACEABLE on master; individual dispositions unchanged (no new evidence this pass) |
| DOC-05 | V2.7 summary claims eleven source-corrected findings while table leaves F07 open
Reproduced: frontend review summary says eleven source-corrected at `ec08be7d`; its F07 row reads 'still present, Backend-owned'; TECH-010 excluded from integration per V2.7 record
CONFIRMED internal inconsistency - summary count should read ten; historical observation preserved, not rewritten |

No new authority created; no owner decision taken; no application behavior changed. These rows are additive reconciliation evidence only. The integration dependency remains Main (#1226/#1243).

### 14.1 Implementation-instructions crosswalk (DOC-03 follow-through, 2026-12-08 ~17:40 MYT)

The historical `docs/proposals/implementation-instructions.md` (24,096 B at `7da98984`, 10 phase headings) has no current duplicate, but its requirements are traceable to current implementation. Sampled rows, each measured against master `8375fbd6`:

| Historical requirement | Current correspondence | Disposition |
|---|---|---|
| F2.3-F2.4 turn correction/deletion -> Cockpit correction block | `resources/js/pages/Career/TurnEdit.vue` is the dedicated replacement; routes `runs.turns.update` (web.php:246) and `runs.turns.destroy` (:254) live; ADR-0027 append-only corrections accepted | IMPLEMENTED (successor), historical instruction SUPERSEDED - do not rebuild
| G4 request-secret gate | `app/Http/Middleware/EnforceNativePHPSecret.php` reads `nativephp.secret`, checks `X-NativePHP-Secret` header or `_php_native` cookie with hash_equals; wired in `bootstrap/app.php:49` | IMPLEMENTED
| A0c live Blade screens | only `app.blade.php` + three error views remain - the rest migrated to Vue | IMPLEMENTED (completed migration)
| H KI-73 port-8127 wedge / KI-76 SSR timeout | both CLOSED in the register (lines 24/27, 159) | CLOSED - historical

No historical instruction is reactivated. Full row-by-row crosswalk of all 10 phases remains a low-priority Docs obligation if the owner wants it; the sampled rows establish the successor relationship. Not owner authority.

#### 14.2 TD-08 re-check (2026-12-08 ~17:58 MYT) - the 'stale backend dependency' claim is NOT stale

Measured on master `8375fbd6`: `DatabaseController.php:704` ships `conflict_history` (resolved-only rows) and `:780` ships `history_involvement` five-state plus its note; `Sources.vue:180/183` holds `kindFilter` and `conflictFilter`; NO date filter exists in Sources.vue. The 2026-11-21 audit's TD-08 (Low: no kind/date/conflict filters) is therefore PARTIALLY closed - kind and conflict filters shipped, date filter absent - and the per-conflict dataset-involvement facet remains genuinely BLOCKED on an owner ruling (SESSION_HANDOFF.md:539 and docs/research/flows-database-hub.md §5: the relationship does not exist in the payload; deriving it would fabricate a source association). The SCR-SYS-002 research ledger row records this as 'PARTIALLY FIXED - filters shipped, conflict facet unbuilt; Backend dependency D-2'. Disposition: CONFIRMED CURRENT, not stale - no register correction needed beyond this note; the owner ruling is the missing piece, routed via Main/Coordinator.

#### 14.3 V2.7 eleven-vs-ten count (2026-12-08 ~18:00 MYT) - CONFIRMED

Measured on master `8375fbd6`, `docs/audits/2026-11-28-trainerdesk-m4-002/evidence-review-v27-frontend.md`: the finding table holds F01-F11 (11 rows); F07 is 'still present, Backend-owned'; F10's row reads 'corrected in source' at :34; the other nine rows (F01-F06, F08, F09, F11) read 'corrected in source'. So exactly TEN are source-corrected, and the summary at :74 ("Eleven findings are source-corrected at `ec08be7d`; F07 remains Backend-owned") overcounts by one and contradicts its own table. Historical file PRESERVED, not rewritten (audit evidence is append-only); the correct reading is ten, and the later V2.7 outcomes adopted elsewhere already record F07 as Backend-owned with TECH-010 excluded. Rendered acceptance remains wholly outstanding under gate #294 - source correction is NOT rendered verification.

### 15. Master advancement supersession - `8375fbd6` -> `f9bf668e` (measured 2026-12-08 18:17 +0800)

Supersedes ONLY the candidate-bound rows that name local master `8375fbd6` / tree `7ebf84ed` (§1 row, §12.2, §12.4, §14 table header, §14.2, §14.3). Every other statement stands. Re-measured this pass against Git objects, not read from a receipt.

- Local master HEAD is now `f9bf668ef5f2dd1de7c46ed65dbd8e0428ec87a2`, tree `7ee634a824f731625f9b3d1a75680b7bc4a311f7`. `origin/master` unchanged at `09797c11`. 12 ahead / 0 behind origin. `git rev-list --count docs..HEAD` = 102, `HEAD..docs` = 10, merge-base unchanged `fd9f3e2e`.
- Four commits since `8375fbd6`: `8253ff7b` (Cockpit team card eight title-only absences, AUD-20261128-002-F01), `386ba860` (restore the v3 release qualification carriers, D-2), `59858580` (Preferences shipped em dash and row 3 declared spans, AUD-20261208-F-2), `f9bf668e` (guest-parent checkbox accessible names, AUD-20261128-002-F08).
- `386ba860` adds `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md` (blob `b204e6da`) and `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md` (blob `39cada10`), byte-identical to the delivery-branch blobs, plus `docs/research-scratch/RESTART-CHECKPOINT-BACKEND-2026-12-08.md`. DOC-01s two dated carriers are therefore now PRESENT on master; the §6 recovery row for them is satisfied and the A1-E2 register is computable from master.
- Still ABSENT at HEAD (each `git cat-file -e HEAD:<path>` exit 128): `docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md`, `docs/EXPERT-OPERATING-MODEL.md`, `docs/audits/2026-12-07-environment-capability-audit/README.md` (+ its two probes), `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md`, `docs/sitrep/SITREP-UX-CHECKPOINT-2026-12-01.md`, `docs/reconciliation-KI169-174-2026-11-28.md`. The remainder of the §6 integration set is still owed.
- Path correction: there is no `docs/project-status.md` on master or on delivery. The status file is root `project-status.md`, blob `e85289fa` on master and `f62fab6d` on delivery (`git diff --stat` = 109 insertions / 113 deletions). Earlier rows that wrote `docs/project-status.md` mean this root file.
- Blobs UNCHANGED at the new HEAD, so claims bound to them still hold: `SCREEN_SPEC.md` `0a9da1ab` (the `:1409` accent-refusal focus conflict and its owner ruling stay open), `KNOWN-ISSUES.md` `0ea7c7da` (KI-176 still at index `:86` and body `:5687-5698`), root `project-status.md` `e85289fa`. `UpdatePreferenceRequest.php:208` and `Edit.vue:485/:579` re-verified at HEAD.
- Frontend source corrections landed; this is NOT rendered acceptance: `BaseCheckbox.vue`, `TeamOverview.vue`, `Builder.vue`, `Edit.vue`, `tests/Feature/AbsenceChannelTest.php`, `tests/browser/preferences.spec.ts`. Per §14.3 and gate #294, source correction is not rendered verification; the M4 rows remain OBSERVED_SOURCE until browser acceptance, and B1 stays 0/8.
- Docs worktree unchanged: `.worktrees/docs` HEAD `2f675b75`, still exactly two untracked files, this ledger and `docs/reconciliation-KI169-174-2026-11-28.md`.

Fingerprint of this file after this append is recorded in the following room receipt; a file cannot contain its own final hash.

### 16. DOC-01 carrier restoration and DOC-03 blob census (measured 2026-12-08 18:31 +0800, master `f9bf668e`)

Append-only continuation; supersedes only the DOC-01 and DOC-03 rows of §14 that it restates.

**DOC-01 - the two dated carriers are now on master, but not registered.** `386ba860` added `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md` (blob `b204e6da`) and `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md` (blob `39cada10`), byte-identical to delivery `6073b701`. Both grade the same: unchanged.

- The plan carries a conforming `PLAN-CONTRACT` (`plan: v3-release-qualification-2026-12-05`, `status: drafted`, ten slices, `open:` naming candidate freeze, containment, gates, packaged acceptance and release authority). So it is a DRAFTED plan, not approved execution authority.
- Registration is absent: neither file appears in `docs/plan/PLAN-REGISTRY-2026-11-23.md` or `docs/roadmap/INDEX.md` (grep, no match). The registry is dated 2026-11-23 and predates them, so this is an omission to fix, not a contradiction.
- Link resolution at HEAD: 13 of 20 distinct targets PRESENT. PRESENT: the dated roadmap, `V3-RELEASE-ROADMAP.md`, the master roadmap, `project-status.md`, the 2026-11-26 crosswalk, `research-scratch/GOVERNANCE.md`, `docs/adr/README.md`. ABSENT: `project-status_051226.md` (exists on disk, 34,710 B, but is untracked and gitignored-patterned history only), and six `.scratch-uma/` evidence files (converge APPLICATION-RECEIPT, A1-preflight-receipt, CONVERGENCE-FINDING, KI-175-KI-176-DISPOSITION, recovery B1-EIGHT-CASE, e1 FINAL-EVIDENCE). `.scratch-uma/` is gitignored (`.gitignore:137`), so those citations can never resolve from a clean clone. Reconciliation gap for Main: either the evidence is re-homed under a tracked path or the citations are marked as session-local evidence.
- `project-status_051226.md` is untracked but is referenced by BOTH carriers as their status basis, and it is the 5 December status the A1-E2 register comes from. It was preserved in `c62f0716`/`ac20250e`/`cb2eaf60` checkpoint commits, not on master. Whether it should be adopted (as the dated status record) or the carriers re-pointed to the current `project-status.md` is a Main/owner placement decision, recorded here, not decided by Docs.

**DOC-03 - primitive-reconciliation 525-line claim: NOT REPRODUCIBLE, resolved as to what exists locally.** Full census of every object ever carrying that path across all refs (`git rev-list --all --objects`, 36 distinct objects, `cat-file -t` per object): only TWO blob versions exist in this repository - `6397baf6` (864 lines / 40,257 chars) and `a6b78229` (1,120 lines / 85,665 chars, the current file). No 525-line variant exists in any branch, stash or worktree.

- Containment test of the 864-line predecessor in the current 1,120-line file: 0 of 784 nonempty lines match. The successor is NOT a superset of that predecessor - it is a rewrite (the old blob is Vue SFC code, the current is the expanded reconciliation record).
- The 864-line blob survives only through 2026-12-07 preservation checkpoint commits (`3bd3027a`, `788b9b6a`, `76f313fa`, `23804117`, `80a9bda8`, `6b0f5127`, ...), not through the docs lineage.
- Disposition: the "445 of 525 nonempty lines absorbed" claim from prior external research cannot be verified against this repository and is recorded as UNRESOLVED-EXTERNAL (evidence not local), not as confirmed. The current 1,120-line file remains the appropriate record. No reactivation, no reconstruction of a 525-line document.

Fingerprint of this file after this append is in the following room receipt.

### 17. DOC-04 residuals dispositioned, and SCREEN_SPEC theme-enum corrections (measured 2026-12-08 18:40 +0800, master `30314f45`)

**Master moved again: `f9bf668e` -> `30314f45`** (tree `b0b8da57`), one commit `30314f45` "fix(snapshot): render the searchable trainee picker Setup already received (N3.31 / TD-07)" touching `resources/js/pages/Career/Snapshot/Setup.vue` and `tests/Feature/SnapshotTraineeIdentityTest.php`. `SCREEN_SPEC.md` (`0a9da1ab`), `KNOWN-ISSUES.md` (`0ea7c7da`) and root `project-status.md` (`e85289fa`) are unchanged at this HEAD, so every claim bound to those blobs still holds.

**DOC-04 - both residual documents: PRESERVE as historical evidence, no adoption on master, no unique obligation lost.**

- `docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md` (4,708 B): present on `docs` (blob `5792f0c5`) and delivery (blob `38cd9343`), ABSENT from master, origin/master. Its own header is `status: proposed` with a `PLAN-CONTRACT`, base `efc08ec3`. Every one of its six patch-target files exists on HEAD (`EXPERT-OPERATING-MODEL.md`, `KNOWN-ISSUES.md`, two sitreps, `.github/workflows/nativephp-windows.yml`, `tools/check-electron-env.php`). It is a PROPOSAL with no authority; adopting it would assert implementation authority it never had. Disposition: HISTORICAL EVIDENCE, stays on `docs`.
- `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` (7,114 B): present on `docs` (blob `20249959`) and delivery (blob `0f029996`, the erratum), ABSENT from master. Its unique content is the three-identity lineage table for `project-status.md` (`852c7007` unverifiable, `394e1d81` 133,446 B canonical at `56b00831`, `36b99618`/`d2dafce2` unverifiable, `8d186223` uncommitted working copy). Master `project-status.md` (`e85289fa`) already carries the later §16/16a/16b lineage narrative and the additive-merge resolution, but not this exact table with its UNVERIFIABLE verdicts. Disposition: HISTORICAL EVIDENCE with residual value - queued in the §6 integration set, not adopted unilaterally, because whether the historical identity table belongs in canonical status is a Main/owner placement decision.
- Neither document is GENUINE MISSING AUTHORITY: neither issues a live requirement. The earlier classification is refined here, not contradicted: they are preserved records whose absence from master loses history, not authority.

**SCREEN_SPEC.md - three theme-enum drifts from Audit re-verified against source, then CORRECTED by Docs (the file owner).**

Authority re-read this pass: `app/Models/Preference.php:64` `THEMES = [light, dark, eva01, dreamers-dawn]`; `app/Http/Requests/UpdatePreferenceRequest.php:83` `Rule::in(Preference::THEMES)`; `resources/js/pages/Preferences/Edit.vue:335-341` three fixed tiles plus a legacy `eva01` tile only while `props.theme === eva01`; `types.ts:1` and `appearanceState.ts:22,27` the same four stored values.

- :1374 stored-value table: added `dreamers-dawn`, citing `Preference::THEMES` as authority.
- :1418 validation paragraph: replaced `in light/dark` with `in Preference::THEMES (light/dark/eva01/dreamers-dawn)`.
- :1355 October S11.1 bullet: marked the present-tense claim superseded and pointed at the 2026-12-07 implementation note, instead of appending December behaviour to a dated October block.

Retest after the edits: stale stored-value enumeration 0, stale validation enumeration 0, October present-tense claim 0, corrected stored-value row 1. `git diff --stat -- SCREEN_SPEC.md` = 8 insertions / 8 deletions; working-tree blob `d6683b25` (base `0a9da1ab`, the HEAD blob). Uncommitted in the primary worktree, awaiting Main integration window; the :1409 accent-refusal focus ruling remains open and is unchanged.

Fingerprint of this file after this append is in the following room receipt.

### 18. Whole-corpus theme-enumeration sweep (measured 2026-12-08 18:48 +0800, master `30314f45`)

Continuation of the AUD-20261208-F-2 class of drift (theme enumerations that predate `dreamers-dawn`), swept across every tracked markdown file rather than only SCREEN_SPEC.md. Master unchanged this pass.

- Sweep: grep `eva01` over `*.md` (201 matches, first page). After excluding generated Playwright error-context files under `.scratch-frontend/pw-out/` (untracked run output, not documentation), 169 matches lack `dreamers-dawn` on the same line. Most are dated historical entries in `DESIGN.md` (35), archived sitreps and audits, and older plans. History is preserved, not rewritten.
- TWO live present-tense enumerations found and still stale:
  1. `docs/research/flows-preferences.md:27` - "`theme` | `light`, `dark`, `eva01`, or absent (follow the OS)".
  2. `docs/research/flows-preferences.md:60` - "`theme` in `light|dark|eva01` or null."
- Authority for the correction: `Preference.php:64` THEMES has four values and `UpdatePreferenceRequest.php:83` accepts `Preference::THEMES`. Both flows lines predate `dreamers-dawn` (file last committed `796050cf`, 2026-11-06; on-disk mtime 2026-11-25 12:41).
- The same file also still describes the Preferences screen as six sections (Layout width, Target defaults, Data, Theme, Language, Dashboard) where the 2026-12-07 implementation note establishes seven cards in a different order. That is a further drift, recorded here, not edited.
- NOT edited this pass: `flows-preferences.md` is not in Docs' current owned set (SCREEN_SPEC.md is), and the docs worktree is frozen. Recorded as a queued Docs-owned correction; owner or Main confirms the writer before it lands. `DESIGN.md` §2.4 and the resolver paragraph already carry all four theme values (`:827`, `:850`), so the design system itself is current.

Fingerprint of this file after this append is in the following room receipt.

### 19. Remaining enum families checked against source (measured 2026-12-08 18:52 +0800, master `30314f45`, unchanged)

Follow-on to §18: the other stored enumerations were checked the same way, source first.

- `Preference::THEMES` (4), `AGGRESSIVENESS` (3), `LANGUAGES` (1), `CHARACTER_ACCENTS` (10), `SETTINGS_KEYS` (6) read from `app/Models/Preference.php` at HEAD.
- `dashboard_layout`: CORRECT WHERE RECORDED. `UpdatePreferenceRequest.php:114` accepts `compact`, `standard`, `wide`, `focused`, `bento`, `wide_bento` (six words); `PreferenceController.php:63-68` normalises `compact`/`focused` -> `compact`, `wide` -> `wide`, everything else -> `standard`; `Edit.vue:309-326` offers exactly `standard`, `wide`, `compact`; `flows-preferences.md:47` and `:71` state the same normalisation. Legacy words are accepted on input and normalised on read, so no drift.
- `dashboard_hidden_cards`: five keys `active_career`, `next_best_action`, `quick_actions`, `recent_veterans`, `data_status` in `UpdatePreferenceRequest.php:116`, matching `flows-preferences.md:63`. No drift.
- SCREEN_SPEC gaps re-measured: Gaps 1 and 2 still true. `recommendation_aggressiveness` has NO control in `Edit.vue` (only the type at :200, the seed at :231 and the error key at :523 - it round-trips), and `race_risk_thresholds` appears in neither `Edit.vue` nor `UpdatePreferenceRequest.php`.
- Net: the only outstanding enum drift in the corpus is the `theme` pair recorded in §18, both in `docs/research/flows-preferences.md`.

Fingerprint of this file after this append is in the following room receipt.

### 20. Prose count claims about the theme and accent sets (measured 2026-12-08 18:54 +0800, master `30314f45`, unchanged)

Third pass of the same drift class: numeric prose claims rather than tables.

- Authority at HEAD: `Preference::THEMES` = four values (`light`, `dark`, `eva01`, `dreamers-dawn`); `Preference::CHARACTER_ACCENTS` = ten.
- `project-status.md:59` states "Three themes: Azure Daybreak, Midnight Circuit, EVA-01". STALE: it predates `dreamers-dawn`. Note it is the canonical status file, so this is the highest-visibility instance of the class. Not edited by Docs - `project-status.md` is a shared file with a pending Main integration and a separate delivery-side variant (`f62fab6d` vs master `e85289fa`), so changing it now would collide with that merge. Queued for the integration window, with the §17 path correction: the file is root `project-status.md`.
- `project-status.md:273` and `:496` say "three themes" in rendered-verification rows. Those are HISTORICAL observations of what was actually rendered (three themes at four widths), not claims about the stored enum, so they stay as measured history. Rendered acceptance for the fourth theme does not exist, and gate #294 still blocks it.
- `project-status_051226.md:68` already reads "four themes, ten accents" - the December status is more current than the canonical file on this point, which strengthens the §17 case for adopting it as the dated status record.
- Other count claims checked and CORRECT: SCREEN_SPEC.md:1375 carries all ten accents and cites `Preference::CHARACTER_ACCENTS`; the five stat targets agree with `ScenarioCaps` usage in SCREEN_SPEC.md:357/1422/1430/1640, PRD.md:248 and PRODUCT.md:154.

Fingerprint of this file after this append is in the following room receipt.

### 21. Stale theme count is on BOTH project-status variants - integration will not fix it (measured 2026-12-08 18:57 +0800, master `30314f45`, unchanged)

Follow-up to §20, checking whether the pending project-status merge resolves the stale line.

- Master `project-status.md` (`e85289fa`) line 59 and delivery `project-status.md` (`f62fab6d`) line 34 carry the SAME text: "Three themes: Azure Daybreak, Midnight Circuit, EVA-01". The additive merge in §6 therefore does NOT correct it, and after integration the canonical file will still name three themes where `Preference::THEMES` holds four.
- Master lines 273/496 and delivery 250/556 are the same historical rendered rows ("three themes/four viewports unmeasured this cycle"), correctly historical.
- Authoritative documents are NOT stale on this point: `PRD.md` names no theme count at all (no match for `eva01`, `dreamers-dawn` or a theme count); `DESIGN.md` records themes as dated entries (224 third theme eva01, 335 Azure Daybreak/Midnight Circuit, 854 Dreamer's Dawn) and its resolver paragraph at :850 already lists all four values. Only the status register lags.
- Disposition: a one-line Docs-owned correction to `project-status.md:59` is queued for the integration window, alongside the §17/§20 items. It is deliberately NOT made now: the file is being merged from two variants and a third edit would collide. The correct text names four themes (Azure Daybreak, Midnight Circuit, EVA-01 legacy, Dreamer's Dawn) and cites `Preference::THEMES`.

Fingerprint of this file after this append is in the following room receipt.

### 22. flows-preferences.md corrected (measured 2026-12-08 19:00 +0800, master `30314f45`, unchanged)

The queued correction from §18 is applied. The file was clean at HEAD (blob `0f62cf20`) and is Docs-owned research documentation, so the fix is made now rather than deferred.

- `:27` storage table: `theme` now lists `light`, `dark`, `eva01`, `dreamers-dawn`, or absent, citing `Preference::THEMES`.
- `:60` write rules: `theme` now in `Preference::THEMES` (`light|dark|eva01|dreamers-dawn`) or null.
- `:52` screen sections: corrected from the older six-section order to the seven-card flat sequence established 2026-12-07 (Layout width, Theme, Character accents, Dashboard, Target defaults, General preferences, Data), with the superseded reading named so a reader does not think the paragraph was always right.

Re-verified after editing: no stale enumeration remains (grep for the three old strings returns no match); `git diff --stat` = 3 insertions / 3 deletions; new working blob `4ab15731` against HEAD blob `0f62cf20`. Not committed - the tree carries other sessions' work and Docs makes no commit without explicit authorisation.

Fingerprint of this file after this append is in the following room receipt.

### 23. Citation resolution over this ledger's own path references (measured 2026-12-08 19:04 +0800, master `30314f45`, unchanged)

Every backticked repository path in this file was resolved against master HEAD as a citation check: 37 distinct paths, **25 present, 12 absent**, each absence already classified earlier in this ledger rather than newly discovered.

| Absent cited path | Why absent | Existing disposition |
|---|---|---|
| `docs/EXPERT-OPERATING-MODEL.md` | delivery/docs only; root `EXPERT-OPERATING-MODEL.md` is on master | §4.3, §17 (placement is Main/owner call) |
| `docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md` | delivery only | §4.3, §6 integration set |
| `docs/audits/2026-12-07-environment-capability-audit/README.md` | delivery only | §4.3, §6 integration set |
| `docs/sitrep/SITREP-UX-CHECKPOINT-2026-12-01.md` | delivery only | §12 UX findings |
| `docs/reconciliation-KI169-174-2026-11-28.md` | untracked in the docs worktree | §4 KI-169-174 |
| `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` | docs + delivery only | §17 |
| `docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md` | docs + delivery only | §17 |
| `docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md` | delivery only | §14 DOC-02 |
| `docs/proposals/implementation-instructions.md` | historical; exists only at old commits `88712396`/`7da98984` | §14.1 crosswalk |
| `docs/audits/AUD-20261208-AUD-001.md`, `docs/audits/AUD-20261208-UX-001.md` | exist ON DISK in the primary worktree but are untracked, so not on HEAD | §12.2, §12.4; registration queued |
| `docs/project-status.md` | the path does not exist; the file is root `project-status.md` | §15 path correction |

No new gap: every absent citation is either queued for the integration window or a deliberate historical reference. Present paths include the restored carriers, both index files, the plan registry, the M4 frontend review, the database-sources handoff and `tests/browser/preferences.spec.ts`.

Fingerprint of this file after this append is in the following room receipt.

### 24. Decision packet for Main and the owner (assembled 2026-12-08 19:07 +0800, master `30314f45`)

Consolidates every open decision this ledger has routed upward, with the current evidence re-verified this pass. Docs decides none of these; each needs an owner or Main ruling.

**DP-1 - project-status placement and variant choice.** Evidence: root `project-status.md` exists in two variants - master `e85289fa` and delivery `f62fab6d` (+109/-113) - and neither is a superset. `project-status_051226.md` (34,710 B) is untracked, referenced as the status basis by both restored carriers, and is MORE current on the theme count ("four themes, ten accents") than either tracked variant. Options: (a) additive semantic merge of the two tracked variants and adopt the December status as the dated record; (b) merge only, re-point carriers to the merged file; (c) leave all three and record which is authoritative when. Docs recommends (a) per §17/§20/§21, since the stale "three themes" line at `:59`/`:34` survives (b) unchanged.
**DP-2 - the remainder of the §6 documentation integration set.** Re-verified absent at HEAD this pass: `docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md`, `docs/EXPERT-OPERATING-MODEL.md`, `docs/audits/2026-12-07-environment-capability-audit/` (README + 2 probes), `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md`, `docs/sitrep/SITREP-UX-CHECKPOINT-2026-12-01.md`, `docs/reconciliation-KI169-174-2026-11-28.md`, `docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md`. The two December-5 carriers are now present (`386ba860`), so this list is the remainder only. Single action: path-scoped integration from delivery `6073b701`.
**DP-3 - SCREEN_SPEC.md:1409 accent-refusal focus.** Unchanged and still open: `UpdatePreferenceRequest.php:208` keys the refusal to `settings.character_accent` (a FIELD refusal), `Edit.vue:485/:579` focuses the first control of that key, and `tests/browser/character-accent-appearance.spec.ts:315-324` asserts a visible summary `#error-character-accent`. Spec text and test cannot both hold as written. Smallest resolution on record: control-value refusal focuses the control, group-membership refusal focuses the summary. Needs an owner ruling; Docs does not edit the ruling text.

Two Docs-owned edits are currently uncommitted in the primary worktree and wait on Main's integration window: `SCREEN_SPEC.md` (working blob `d6683b25`, base `0a9da1ab`; three theme-enum corrections, §17) and `docs/research/flows-preferences.md` (working blob `4ab15731`, base `0f62cf20`; two theme enums plus the seven-card sequence, §22).

Fingerprint of this file after this append is in the following room receipt.

### 25. Character-accent set cross-checked across the authority documents (measured 2026-12-08 19:10 +0800, master `30314f45`, unchanged)

Same method as §19-§21, applied to the accent vocabulary: `Preference::CHARACTER_ACCENTS` read from source, then every authority document checked for the exact ten names.

- Source: `special-week`, `rice-shower`, `gold-ship`, `silence-suzuka`, `tokai-teio`, `mejiro-mcqueen`, `symboli-rudolf`, `mayano-top-gun`, `haru-urara`, `agnes-tachyon` (10).
- `DESIGN.md` §2.4: all ten present, none extra. `SCREEN_SPEC.md:1375`: all ten present, none extra. `PRD.md:521`: states "ten listed characters" - correct count, names not enumerated there, which is right for a PRD. NO DRIFT in any of the three.
- `docs/research/flows-preferences.md` does not enumerate the accent set at all: it is dated 2026-11-06 (last committed `796050cf`) and predates the OD-CAS accent work, so it describes a Preferences screen that had no accent control. Recorded as a staleness note, not an enum drift - the file cannot be wrong about a set it never mentions. A fuller refresh of that flow document is a Docs-owned follow-up, queued.
- Contrast with `theme`, where the same sweep found real drift in the same file (§18, fixed in §22): the theme key existed when the flow was written, the accents did not.

Fingerprint of this file after this append is in the following room receipt.

### 26. Master advanced again; routing record delivered but unregistered (measured 2026-12-08 19:43 +0800, master `94e5b04e`)

- Master moved `30314f45` -> `94e5b04e` (tree `0faf342a`), one commit `94e5b04e` "fix(snapshot): keep the required marker on the trainee combobox (TD-07 follow-up)" touching `resources/js/pages/Career/Snapshot/Setup.vue` only. This supersedes the candidate identity in §17/§19-§25; every claim bound to a blob still holds, because `SCREEN_SPEC.md` `0a9da1ab`, `KNOWN-ISSUES.md` `0ea7c7da`, root `project-status.md` `e85289fa` and `docs/research/flows-preferences.md` `0f62cf20` are all unchanged at this HEAD.
- Fullstack's routing request is answered: `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md` exists in the primary worktree (15,465 B, SHA-256 `27DC212874484C5A14CCE4BAC95FBFA8EB56CECE76BE066A2DFDAF49E5C30AFA`) with all 39 delivery-only paths routed - RESTORE 31, ARCHIVE 4, SUPERSEDE 3, MERGE-then-SUPERSEDE 1 - and the count independently reproduced (39 paths, 36 carrying absent content after 3 blob-identical relocations).
- Registration gap: that record is NOT in `docs/audits/INDEX.md` (grep, no match), and neither is Fullstack's `AUD-20261208-BRANCH-RECONCILIATION-002.md`. `docs/INDEX.md` requires an audit artifact to be registered in the folder index. Queued for the integration window with the other index rows (§12.2), because both files are untracked and the branch is frozen.
- Routing verdicts carried into the decision packet: DP-1 (project-status placement) is unaffected by the routing; the routing adds one new owner decision, DP-4.

**DP-4 (new) - `EXPERT-OPERATING-MODEL.md` duplicate and the Docs Git authority.** Measured: root `081875b5` (156 lines) vs `docs/` `d2603aba` (87 lines); neither is a superset. Root has 61 unique lines; the `docs/` copy has 7 unique lines granting the Docs expert authority to inspect Git state, stage its own documentation and commit/push to its assigned `docs` branch. `AGENTS.md:66` registers the root path. Options: (a) merge the 7 lines into root and retire the `docs/` copy (Docs recommends); (b) keep both with the `docs/` copy declared the authority addendum; (c) keep the current split silently (not recommended - the authority lines are invisible from the registered path). This is a governance-text change; Docs does not make it.

Fingerprint of this file after this append is in the following room receipt.

### 27. TD-07 roadmap row corrected; my own TD-08 note retracted (measured 2026-12-08 20:15 +0800, master `94e5b04e` / tree `0faf342a`)

**Audit F-5 - CONFIRMED and CORRECTED.** At `94e5b04e` (tree `0faf342a`), `docs/roadmap/FRONTEND-AND-UX-ROADMAP.md:171` claimed TD-07 FIXED with Snapshot Setup picking the trainee through `#trainee-combobox`, citing `tests/browser/career-snapshot.spec.ts`. Both halves were wrong, re-verified before editing: `Setup.vue:243` renders `id=snapshot-umamusume_id`; `#trainee-combobox` is `Runs/Create.vue:124`; and no browser spec file is named for TD-07 (`review-findings-regression.spec.ts:22-23` only says career-snapshot pins it and is re-run rather than duplicated). The row now names the surviving id and carries no browser citation until a recorded run exists, because the snapshot browser suite is red by construction at this candidate (audit F-3). Working blob `88ea734f` against base `0a9da1ab`, measured 1 insertion / 1 deletion.

**My own §14.2 TD-08 note RETRACTED - it was WRONG.** §14.2 claimed no date filter exists in Sources.vue. Re-measured: `Sources.vue` carries FIVE filters - `kindFilter`, `tierFilter`, `readFilter`, `conflictFilter`, `historyFilter` - each declared at `:180-184`, applied in the row predicate at `:236-256`, included in the active-filter test at `:270-273`, reset at `:288-291`, and bound to a rendered control by `v-model` at `:427`, `:435`, `:443`. `readFilter` distinguishes dated from undated rows on `date_iso` (`:244`, `:248`). The file is byte-identical at `8375fbd6` and at HEAD, so this was never a later fix: the §14.2 measurement was wrong when written. Consequences: the 2026-11-21 TD-08 source finding is CLOSED, and the roadmap row at `:172` (Kind / Read date / Tier filters) is CORRECT rather than stale. The only residual TD-08 item is the per-conflict dataset-involvement facet, still blocked on an owner ruling because the relationship does not exist in the payload. Superseded by this section: the §14.2 sentence claiming no date filter, and its PARTIALLY-closed conclusion.

Both errors share one cause worth recording: I counted matches inside a narrow grep window instead of enumerating the file. The corrected method used here is to list every `*Filter` declaration and every `v-model` binding, then compare the two sets.

Fingerprint of this file after this append is in the following room receipt.

### 28. DP-3 accent-refusal focus: source evidence read, with one detail of my own earlier note corrected (measured 2026-12-08 20:58 +0800, master `1e431ea5`, unchanged)

Re-read at HEAD (`1e431ea5`) rather than from the earlier note.

- `UpdatePreferenceRequest.php:198-209`: the refusal is attached to `settings.character_accent` when the raw JSON value is not a string in `Preference::CHARACTER_ACCENTS`. It is a FIELD refusal, not a whole-blob one.
- `Edit.vue:485-497` (`firstControlId`): `settings.character_accent` returns `settings_character_accent_none` - the **No accent** radio. CORRECTION to my earlier note, which said "the first radio": it is specifically the none radio.
- `Edit.vue:576-589` (`focusErrors`) at HEAD: it loops over the visible errors, focuses that control and returns; the summary `#preferences-errors` is focused only when no control was found.
- `tests/browser/character-accent-appearance.spec.ts` (committed, HEAD): the test "a rejected raw accent keeps the draft and focuses a truthful error summary" asserts `#preferences-errors` is focused and `#error-character-accent` is visible.

So the CONFLICT IS REAL at HEAD: the code focuses the **No accent** radio after the Trainer chose, say, `rice-shower`, while the committed spec asserts the summary. Focusing "No accent" announces a choice the Trainer never made, which is why the spec asks for the summary.

An UNCOMMITTED peer overlay exists in the primary worktree (`Edit.vue` modified, index `6af2e589` -> working `a12b1bd1`) that adds `groupRefusalKeys = {settings.character_accent}` and skips control focus for it, which would make the code match the spec. It is NOT mine and I did not touch it; it is preserved. Its presence means the fix is already in flight, so the owner ruling is narrower than first recorded: it is whether that summary-focus behaviour is ratified, not how to implement it.

Docs disposition: the committed spec is the written contract, HEAD code contradicts it, and the overlay resolves it. Recorded as OWNER-GATED on that one ratification; no Docs edit to `Edit.vue` (application code) or to the peer overlay.

Fingerprint of this file after this append is in the following room receipt.

### 29. TD-07 row amended again: the browser citation now exists (measured 2026-12-08 21:09 +0800, master `1e431ea5` / tree `40392739`)

Master moved `94e5b04e` -> `1e431ea5`: one commit `1e431ea5` "fix(snapshot): give the trainee combobox BO-010's three channels (AUD-20261208 F-3, F-4)", touching `Combobox.vue`, `Snapshot/Setup.vue`, `BaseSelectAccessibleNameTest.php`, `career-snapshot.spec.ts` and `pages/SnapshotSetupPage.ts`.

This supersedes the second half of my §27 TD-07 entry. At `94e5b04e` my statement "no browser spec file is named for TD-07" was correct (measured: `career-snapshot.spec.ts` had no TD-07 text). At `1e431ea5` it is FALSE: `career-snapshot.spec.ts:31` now carries "TD-07: the trainee field is the shared searchable Combobox; type to narrow, commit the option", and the page object `SnapshotSetupPage.ts:22` switched from `selectOption('select[name="umamusume_id"]')` to `getByLabel('Trainee').fill(...)` + option click. `git log -S TD-07` on that spec returns exactly `1e431ea5`, so the case is new, not previously missed.

The id half of §27 still holds: `Setup.vue:246` renders `id="snapshot-umamusume_id"`.

Row amended (working blob `ca4a1c21`, base `88ea734f` was §27's, HEAD base is `0a9da1ab`; 1 insertion / 1 deletion): the row now cites `tests/browser/career-snapshot.spec.ts` and records that the case arrived at `1e431ea5`, with the explicit qualifier that it has NOT been run in this session - a citation is not a passing run, and gate #294 still governs rendered acceptance.

Fingerprint of this file after this append is in the following room receipt.

### 30. KI-176 register mechanism re-checked against HEAD: the stated cause no longer matches the code (measured 2026-12-08 21:25 +0800, master `1e431ea5`)

Reconciliation check of an open release-blocking row. Register `KNOWN-ISSUES.md` `0ea7c7da`, unchanged at this HEAD.

- Register claim (`:86`, body `:5676-5698`): the `Plan Gourmand` checkbox is disabled because `SkillsPlanner.vue:613` disables a row unless `row.in_pool`, and `SkillsPlannerController.php:499` derives `inPool` from `$effective['available']`.
- Measured at HEAD: `resources/js/pages/Career/SkillsPlanner.vue:594` reads `:disabled="row.id === null"` - NOT `!row.in_pool`. `in_pool` appears in that file only as the type declaration at `:57`. The controller still computes `$inPool` at `SkillsPlannerController.php:499` and uses it for a NOTE (`:562-565` "This suggestion is not in this run's pool"), not for the disabled state.
- So the register names a mechanism the shipped code does not implement. `row.id` is `$skill?->id` (`:572`), and `$skill` comes from `catalogFor()` (`:516-529`: `Skill::availableOnGlobal()->whereIn('name', $names)`), so a null id now points at the Global-availability scope (`Skill::scopeAvailableOnGlobal`, `Skill.php:126-130`: `release_status = GlobalReleased` AND `name_is_client = true`), not at the run inventory pool.
- `Gourmand` is a seeded catalogue skill (`database/seeders/SkillSeeder.php:50`, export `201351`), so the name resolves; which of the two scope predicates excludes it is a runtime fact this read-only pass cannot settle.

Disposition: the register row is ACCURATE ON SYMPTOM (unchanged, still OPEN, still release-blocking) and STALE ON CAUSE. The earlier "re-point the fixture vs re-seed the card" framing was already withdrawn; this adds that a ruling must not be made on the `in_pool` mechanism until it is re-derived. No register edit made here - the row is an incident record and the amendment needs its own reviewed change. Docs records the discrepancy for Backend/owner.

Also re-checked, unchanged: KI-170 (`:82`, body `:5557-5589`) - `tests/Feature/SeededProvenanceNoteRefreshTest.php` exists, and `RosyDreamsRiceShowerSeeder` stores `notes` as a literal (`:557`), so the "seeder features unlanded" claim still matches source. KI-175 not re-derived this pass.

Fingerprint of this file after this append is in the following room receipt.

### 31. KI-176 fixture pool measured from seed data, refining §30 (measured 2026-12-08 21:37 +0800, master `a0fb69f5`)

Parsed `database/seeders/data/gametora-characters.{e9e9ee6d,897e63ea}.json` (both agree) for the card the spec creates, Agnes Digital `[Full-Color Fangirling]` `card_id 101901`:

- `skills_unique` `[100191]`; `skills_innate` `[201591, 201682, 201382]`; `skills_awakening` `[200162, 201592, 201102, 201681]`; `skills_event` `[201672, 201062, 200512, 200062, 201042, 200702, 201072, 202222, 202322]`.
- Neither `Gourmand` (`201351`) nor `Unstoppable` (`202371`) appears in any of those lists.

So the register's POOL FACT is CORRECT and its MECHANISM is stale - both halves matter, and §30 stated only the second:
- Correct: the two `PRIORITIES` the spec drives are genuinely outside the created card's pool, so "fixture-selection" is a real property, not an error.
- Stale: the checkbox is not disabled by `in_pool`. At HEAD `Career/SkillsPlanner.vue:594` disables on `row.id === null`, and `row.id` is `$skill?->id` from `catalogFor()` = `Skill::availableOnGlobal()->whereIn('name', $names)`. `$inPool` survives only as the explanatory note at `SkillsPlannerController.php:562-565`.
- Consequence: a remediation ruling must be argued against the `row.id` path (Global release status and `name_is_client` in the `skills` table), not against run-inventory pool membership. Whether either predicate currently excludes `Gourmand` cannot be settled read-only - the database is prohibited - and `database/seeders/SkillSeeder.php:50` seeds it by name.
- The spec itself pins the disabled state at `career-skills-planner.spec.ts:333`; the hang at `:406` is the attempt to check that disabled box. So the fixture fact and the disabled expectation agree, while the code path that produces the disabling differs from the one the register names.

No register edit: `KNOWN-ISSUES.md` rows are incident records and an amendment needs its own reviewed change. Recorded for Backend/owner.

Fingerprint of this file after this append is in the following room receipt.

### 32. Coordinator-requested Docs-owned corrections actioned (2026-12-08 21:47 +0800, master `dd260142`)

**Item 1 - KI-176 register: ADDRESSED at both sites, in additive form.** `KNOWN-ISSUES.md` was clean at `0ea7c7da`. Rather than rewriting the incident text (which would erase the original filing), each of the two sites now carries the same bracketed Docs amendment note recording that the withdrawal is in this ledger §30-§31 and that the `in_pool` mechanism is no longer what `SkillsPlanner.vue` binds (`:disabled="row.id === null"` at HEAD). Sites: index `:86` and body `:5694`. Working blob `15ef4665` against `0ea7c7da`, 2 insertions / 2 deletions. Reason for the additive form: the register is an incident record, and a reader must be able to see the original claim and its later disposition together.

**Item 2 - SCREEN_SPEC: one half already satisfied, one half left as an owner question.**
- Two-column card grid at `:1399`: ALREADY CORRECTED (F-1, earlier this session). The line now reads "The two-column card grid this paragraph previously described is superseded and must not be built." No further edit made.
- Form-error focus at `:1409`: EDITED NOW. The row said focus "moves to the first invalid control" and mentioned only whole-blob refusals. It now states the measured three-way behaviour: a field refusal focuses the first control of that key; a GROUP refusal (`settings.character_accent`, the only member) keeps focus on the summary because the rejected value is not one of the radios; a whole-blob refusal names no control and lands on the message block. It cites the peer overlay `Edit.vue` `groupRefusalKeys` as the pending ratification rather than asserting it is shipped. Working blob `6c2b5ec3` against `0a9da1ab`.

No requirement was originated: the `:1409` wording restates behaviour already measured in §28 (committed spec asserts the summary; HEAD code focuses the none radio) plus the overlay that closes it.

Fingerprint of this file after this append is in the following room receipt.

### 33. CORRECTION to §32: the :1409 edit had not been applied when §32 was written (2026-12-08 21:49 +0800, master `dd260142`)

§32 and its room receipt claimed the SCREEN_SPEC form-error row was edited to working blob `6c2b5ec3`. That was WRONG: the edit tool call in that program never ran, and the measured blob at the time was still `d6683b25`. Recorded here rather than silently fixed, because the receipt is already durable.

Now actually applied: the Form error row states the three-way behaviour - field refusal focuses the first control of that key; group refusal (`settings.character_accent`, the only key whose rejected value is not one of its own radios) keeps focus on the summary instead of announcing a choice the Trainer never made; whole-blob refusal lands on the message block. Measured after the edit: working blob `2c24bd1e` against HEAD `0a9da1ab`, `git diff --stat` 9 insertions / 9 deletions (three Docs edits to this file this session: theme enums §17, and this row).

Cause: I reported a blob identity from a program whose later statement failed, instead of re-measuring after it. The check I now apply before every claim of this kind: `git hash-object <file>` after the edit, in the same program that reports it. The peer overlay `groupRefusalKeys` remains unratified; the row states the distinction without asserting the overlay has shipped.

Fingerprint of this file after this append is in the following room receipt.

### 34. OD-01/OD-02/OD-09 rulings actioned or dispositioned (2026-12-08 22:01 +0800, master `dd260142`)

**OD-02 - refusal-focus contract: RECORDED, matching the ruling exactly.** `SCREEN_SPEC.md` Form error row now states: field refusal -> the control; group refusal with no invalid individual option -> the summary, which carries an accessible path back to the group; whole-request refusal -> the summary. Working blob `b4d64e15` against HEAD `0a9da1ab` (cumulative with the §17 theme corrections; this row alone is 9 insertions / 9 deletions at the last measure). The peer overlay `groupRefusalKeys` remains unratified and is not claimed as shipped.

**OD-01 - ErrorSummary: RECORDED, one rule needs the owner.** Measured at HEAD: `resources/js/components/ui/ErrorSummary.vue` EXISTS on disk, and there are ZERO importers under `resources/js` (`git grep`). So it is an unapproved, unwired component, consistent with the N5.1 rows in `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md:52` ("NOT ADOPTED - zero importers; unapproved; untouched") and `TASK-OWNERSHIP-CROSSWALK-2026-11-23.md:229` ("working-tree complete; HEAD pending"). Approved inline validation is preserved: every form in scope renders its own error block, and nothing in this pass changed that. The evaluator correction is NOT made here: it needs the rebaseline and independent review the ruling requires, and it is not Docs-owned. One conflict for the owner: "do not skip/weaken/delete failing tests" versus N5.1 being an unexecuted slice - adopting `ErrorSummary.vue` would be new UI work, not a test fix, so Docs records the state and takes no action.

**OD-09 - stale statements: DONE for the two sites named.** `KNOWN-ISSUES.md` index `:86` and body `:5694` now each carry the bracketed Docs amendment note marking the re-point/re-seed remediation superseded, with provenance kept (§32). KI-175 and KI-176 stay UNDETERMINED pending runtime capture; this ledger records that, asserting no runtime result. The SCREEN_SPEC two-column sentence is already superseded in text and the focus text is corrected under OD-02. All of these are UNCOMMITTED working-tree edits in the primary checkout - HEAD still carries the old text until Main integrates.

Fingerprint of this file after this append is in the following room receipt.
### 35. Master advancement to `dd260142`, BO-010 visible-label contract ruled, register rebind routed (measured 2026-12-08 22:43 +08:00, master `dd260142`)

**Master moved `1e431ea5` to `dd260142` (tree `04ea22c7`): two test-only commits, no documentation path.** `git diff --name-status 1e431ea5 dd260142` returns exactly two additions.

- `a0fb69f5` test(browser): guard against a spec driving a control shape this app retired (AUD F-3) - adds `tests/Feature/BrowserSpecControlShapeTest.php`, 96 insertions. It walks `tests/browser` with `RecursiveDirectoryIterator` (not a glob, which would not expand `**`), keeps a declared `RETIRED_SELECT_CONTROLS` map (`umamusume_id` retired on `/career/snapshot/setup`), and charges only a file that names that page, so `run-import.spec.ts`'s still-valid `select[name="umamusume_id"]` stays unflagged. This is the durable half of AUD-001 F-3: the stale selector is now a failing test rather than a run-time surprise for whoever runs the browser suite next.
- `dd260142` test(legacy): pin F08's per-slot accessible name without a browser - adds `tests/Feature/GuestParentAccessibleNameTest.php`, 81 insertions. It asserts `AncestryGraph::build()` yields distinct `slot`/`label` per parent, that `Legacy/Builder.vue` carries the slot in the accessible name while keeping the visible words (2.5.3), and that `BaseCheckbox.vue` binds `:aria-label="ariaLabel"` in both render branches. Its own docblock states that no browser and no axe run exists and gate #294 forbids one: a source guard is not rendered acceptance.

Consequence: every documentation identity recorded in §15-§34 is unchanged at `dd260142`; only the candidate SHA for the rebind question moved. `origin/master` is `94e5b04e`, so `dd260142` is local-only, 2 ahead.

**Correction carried from §29.** §29's prose quoted `0a9da1ab` as the roadmap file's HEAD base. That is `SCREEN_SPEC.md`'s HEAD blob, not the roadmap's. Re-measured this turn: `docs/roadmap/FRONTEND-AND-UX-ROADMAP.md` at HEAD is `e3e86efc75ea7a97c0dfa824a046b6c29164aa23` and working is `ca4a1c2132bde9ab0cfa80da89e3951337cb8359`. The row's content claim is unaffected; only the base identity it was stated against was wrong.

**BO-010 visible-label contract (Research item 1): RULED. No requirement originated, and BO-010 itself needs no owner decision.**

- What BO-010 filed (2026-11-14): "Three required selects on the Build-target step carry no required marking", Low/Informational, with the note that the error message is good and only the affordance is silent. Its code plan allowed "a required marker or a one-line note above the three". It is a marker finding, not a label finding.
- The contract the repository wrote for it (`Form/BaseSelect.vue:38-46`): the marker is the sighted affordance, `aria-hidden` and opt-in; the native `required` attribute is enforcement and `aria-required` is the announcement.
- Measured at `dd260142`: `ui/Combobox.vue` carries all three channels. `required` binds `:aria-required` (`:229`), `showRequiredMarker` renders the `aria-hidden` asterisk (`:217-221`), and `label` reaches only `:aria-label` (`:228`), so the accessible name is exactly "Trainee" and the asterisk never enters it. `Career/Snapshot/Setup.vue:245-255` passes all three plus `name="umamusume_id"`.
- Governing texts: `DESIGN.md` carries no label-element or placeholder rule that search finds, and `SCREEN_SPEC.md` SCR-CAR-026 (`:3373-3386`) states no visible-label requirement. Absence by search is weaker than an authoritative ruling, but no such rule is cited anywhere in the BO-010 record either.
- Ruling: **BO-010 does not require a visible `<label>` element on combobox-style controls.** It requires a visible marker, a clean accessible name and the `aria-required` announcement; all three hold. The marker's top-right position is implementer judgment because there is no label for it to sit beside, and that follows from the control having no label, not from a BO-010 breach.
- Still genuinely open, and NOT BO-010: whether the product wants a visible label on combobox screens at all. The dominant form idiom here is `ui/FormField.vue`, which owns a visible `<label :for>` plus hint and a `role="alert"` error, and is used at `Runs/Create.vue:207-272`; the snapshot screen bypasses it. That is a consistency decision for Frontend or the owner, with a cheap known shape (wrap the control in FormField, or print a label in Combobox). Docs records it and does not originate it. Rendered marker visibility remains untested under gate #294, so this ruling covers the contract, not what a Trainer sees.

**Register rebind (Research item 4): NOT Docs-owned, routed to Audit.** `docs/audits/AUD-20261208-AUD-001.md:855-868` binds both registers to `8375fbd6` and requires either a rebind or an explicit "snapshot at `8375fbd6` only" limitation on the face of each. The registers are Audit's artifacts. One measured fact for that work: nothing in this checkout declares a release candidate, so a rebind to `dd260142` inherits the candidate question rather than resolving it, exactly as §19.1 says of `94e5b04e`.

Fingerprint of this file after this append is in the following room receipt.
### 36. Master `5b65b9fc`: OD-02 ratified on master, OD-03 scoped absence migration (measured 2026-12-08 23:26 +08:00, master `5b65b9fc`)

**Master moved `dd260142` to `5b65b9fc`, two commits, both touching frontend source.** `git rev-list --count origin/master..HEAD` = 2, so `origin/master` is still `dd260142` and both are local-only.

- `8f762938` feat(preferences): apply OD-02's refusal-focus contract (group refusal -> summary) - `resources/js/pages/Preferences/Edit.vue` `6af2e589` -> `a12b1bd1`, 9 insertions. `groupRefusalKeys` is now at `:581` and consumed at `:587`. Working tree matches HEAD exactly (`git hash-object` = `a12b1bd1` = `HEAD:…`), so the overlay I called "unratified peer work" in §28, §33 and §34 is now committed product behaviour, ratified by the Coordinator's OD-02 ruling quoted in the commit body.
  - Consequence for my `SCREEN_SPEC.md` Form error row (`:1409`): its text already states the three-way contract exactly (field refusal -> first control of that key; group refusal keeps focus on the summary, which carries an accessible path back to the group; whole-request -> message block). No edit is needed - what was stale was only the qualifier I attached in prose, "the peer overlay remains unratified". That qualifier is superseded as of this commit and the row is now simply accurate. Measured: `SCREEN_SPEC.md` HEAD `0a9da1ab`, working `b4d64e15`, unchanged by this commit.
  - OD-01 also settled in the same commit body: "OD-01 defers the shared component post-release and keeps approved inline validation". Measured at `5b65b9fc`: `resources/js/components/ui/ErrorSummary.vue` exists (blob `c3905d27`) and `git grep ErrorSummary HEAD -- resources/js` excluding that file returns no matches (exit 1, no output) - zero importers, so the deferral is consistent with the tree. The evaluator-conflict question in §34 is therefore answered by the ruling, not by Docs.
- `5b65b9fc` refactor(career): migrate two title-only absences under OD-03's scoped rule - `resources/js/components/career/DisciplineComparison.vue` (`88257db5` -> `69436c2f`) and `tests/Feature/AbsenceChannelTest.php`. The two cells sat in `<td>` and carried their reason on `title` alone; both now render `AbsenceValue compact`. The ratchet was lowered 32 -> 30, and the other 30 sites were deliberately NOT migrated because sampling showed several already print their reason as visible prose, which `DESIGN.md` §5(a) names as the other sanctioned channel - a count treated as a to-do list would have churned conformant screens. That reasoning matches the rule as this register records it.

Disposition: no documentation change is required by either commit. The OD-02 ratification upgrades my §28/§33/§34 qualifiers from "pending" to "shipped"; the OD-03 migration is an implementation of a rule already documented. Rendered verification of either remains NOT RUN under gate #294, and neither commit claims it: both cite typecheck and Pest only.

Fingerprint of this file after this append is in the following room receipt.
### 37. Coordinator request actioned: KI-176 remediation struck, SCREEN_SPEC committed on `docs` (measured 2026-12-09 00:11 +08:00, master `0abfc9fd`)

`docs` HEAD is now `2a591bfd` (parent `2ff827a1`), pushed `2ff827a1..2a591bfd docs -> docs`.

**Hazard measured before editing, and it changed the plan.** The Coordinator asked for both edits, but the two files are in different states on the `docs` branch:
- `SCREEN_SPEC.md`: the docs branch had NOT touched it since the merge base `fd9f3e2e` (still `2b798497`, 110 commits behind master's `0a9da1ab`). Committing my reconciled working copy is therefore merge-clean: nothing of the docs branch is reverted.
- `KNOWN-ISSUES.md`: the docs branch HAS changed it (`2ff827a1` alone added 72 lines on top of the base) while missing 109 lines master added. Copying master's file into that worktree would have destroyed peer content, so the KI strike was made in the primary working tree and reported instead of committed there.

**1. KI-176 remediation STRUCK, not merely annotated** (primary worktree, `KNOWN-ISSUES.md` working `fd98c7e7` vs HEAD `0ea7c7da`, 11 insertions / 4 deletions). At both sites the withdrawn instruction is now inside strikethrough and followed by an explicit SUPERSEDED note:
- index `:86`: "Release-blocking until owner rules re-point fixture vs. re-seed card" is struck; the note says the remediation is WITHDRAWN and must not be executed, that the symptom stays release-blocking, and that the cause must be re-derived from `SkillsPlanner.vue` `:disabled="row.id === null"` before any ruling.
- body status paragraph: the re-point/re-seed status text is kept verbatim under strikethrough as provenance, and a dated replacement states the same, plus that `row.id` comes from `Skill::availableOnGlobal()->whereIn('name', ...)` - Global release status and `name_is_client`, not run-inventory membership - and that the database is required to settle it.
- The original filing text, the amendment note from §32 and the incident history are all preserved; nothing was deleted.

**2. SCREEN_SPEC reconciliation COMMITTED** (`2a591bfd` on `docs`, 1 file, 30 insertions / 4 deletions, blob `b4d64e15`). It records the OD-02 three-way refusal-focus contract, the theme enumeration against `Preference::THEMES`, the accent list and its suppression rule, and the described-by/absent-summary behaviour. HEAD on `master` still carries the old text; this lands the correction on the docs branch, which is what the Coordinator asked for. Rendered verification remains NOT RUN under gate #294.

**Not done, deliberately:** `KNOWN-ISSUES.md` is not committed on `docs`. Its docs-branch copy diverges from master in both directions, so committing either version would either drop 109 master lines or drop peer content. That needs a rebase or a merge decision on the docs branch, which is Main's call, not a Docs edit. The struck text exists only as an uncommitted working-tree change in the primary checkout.

Fingerprint of this file after this append is in the following room receipt.
### 38. Docs-branch integration measured read-only, and a correction to my §37 merge-cleanliness claim (2026-12-09 00:32 +08:00, master `0abfc9fd`)

**Why this exists.** §37 said committing `SCREEN_SPEC.md` on `docs` was "merge-clean" because the docs branch had not touched it since the merge base. That reasoning was about my own change only, and it understated the real state: the docs branch is 110 commits behind, so a merge has other conflicts. Measured properly this time with a read-only `git merge-tree fd9f3e2e 2a591bfd 0abfc9fd` (48,152 output lines, written to `.scratch-uma/docs-tmp/merge-tree.txt`), not by reasoning.

**Merge base** `fd9f3e2e`. Five changed-in-both paths and one added-in-both:

| Path | base | docs (ours) | master (theirs) |
|---|---|---|---|
| `EXPERT-OPERATING-MODEL.md` | `8113175f` | `33e5392a` | `081875b5` |
| `KNOWN-ISSUES.md` | `e1895d1c` | `7e71a7d3` | `0ea7c7da` |
| `SCREEN_SPEC.md` | `2b798497` | `b4d64e15` | `0a9da1ab` |
| `docs/audits/INDEX.md` | `9da41ed4` | `6d2d0c1e` | `87582f4a` |
| `project-status.md` | `bc2b4c87` | `3cbcae32` | `e85289fa` |
| `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` | (absent) | `d4991dfc` | `118ca3a1` |

No `CONFLICT` markers and no `Auto-merging` lines were emitted, which for `merge-tree`'s three-argument form means these are the entries it reports, not silently resolved files.

**The `SCREEN_SPEC.md` row is my own doing, and it is safe - now proven rather than assumed.** The docs side of that row is my commit `2a591bfd`. `git diff 0a9da1ab b4d64e15` is 9 insertions / 9 deletions: master's blob is a strict prefix of mine except for exactly those nine replaced lines, all of them Doc-owned text (theme and accent enumerations, the refusal-focus row, preferences description). Resolving to `b4d64e15` therefore loses nothing of master. It could not be proven before the push because the docs worktree's object store did not hold the blob; it can now.

**What this does not settle.** The other five rows are peer-owned content in both directions (`KNOWN-ISSUES.md`: 11 docs-only lines against 109 master lines; `project-status.md` and `docs/audits/INDEX.md` likewise diverge). Docs does not resolve them: `@ section (DP-1) is still open on `project-status.md`, and the `INDEX.md` rows are my own unregistered routing record awaiting Main. A rebase or merge of `docs` is Main's decision, and this table is the evidence it needs.

**Correction to §37 wording:** "merge-clean" is true of the `SCREEN_SPEC.md` content and false of the branch as a whole. Recorded here rather than edited into §37, because §37's receipt is already durable.

**Candidate movement this turn:** master `5b65b9fc` -> `0abfc9fd`, `tests/Feature/RefusalFocusContractTest.php` +63 insertions. OD-02's three-branch contract now has a pinning test as well as the implementation `8f762938` - still no rendered run, which is gate #294's business, not this test's.

Fingerprint of this file after this append is in the following room receipt.
### 39. Per-path disposal for the `docs` integration: every conflicting path carries Docs-unique content (2026-12-09 01:01 +08:00, master `0abfc9fd`)

Evidence for Main, from §38's merge table. Three-way numstat per path (base `fd9f3e2e`), then an added-line set comparison so "unique" means measured, not assumed.

| Path | base->docs | base->master | docs add / master add | docs-only added lines |
|---|---|---|---|---|
| `SCREEN_SPEC.md` | (my commit) | 26 | - | 0 (master's blob is a strict prefix; 9 replaced lines are all mine) |
| `EXPERT-OPERATING-MODEL.md` | 41/1 | 35/0 | 33 / 27 | **14** |
| `docs/audits/INDEX.md` | 2/0 | 11/1 | 2 / 8 | **2** |
| `project-status.md` | 235/310 | 315/33 | 209 / 262 | **149** |
| `KNOWN-ISSUES.md` | 72/1 | 170/1 | 59 / 138 | **11** |
| `SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` | added | added | - | different blobs (`d4991dfc` vs `118ca3a1`) |

**Disposal per path.**
- `SCREEN_SPEC.md`: **take ours** (`b4d64e15`, already committed `2a591bfd`). Proven superset by content, not by count.
- `EXPERT-OPERATING-MODEL.md`: **union required.** Docs-only content is the eight-Expert operating model (owner rulings #159-160 recognise all eight; the three additional roles with bounded responsibilities). Master's side is the later revision of the original five. Neither is a superset. Note `@ section: the root file is canonical and the `docs/` duplicate is SUPERSEDE (DP-4).
- `docs/audits/INDEX.md`: **union required.** Docs adds two registration rows (M4 final frontend audit, TECH technical review) that master does not have; master adds six it does. This is a registration table where both sides are additive.
- `project-status.md`: **union required, and it is the expensive one.** Both sides rewrote the file (docs 235/310, master 315/33) and 149 of docs' added lines are not in master. This is DP-1's file, still open. A wholesale take would lose a ledger of dated reconciliation.
- `KNOWN-ISSUES.md`: **union required.** The 11 docs-only lines include KI-170/KI-173/KI-174 disposition rows and the "2026-11-28 reconciliation of KI-169 through KI-174" section; master's 109-only lines are its later register work. Both are incident history.
- The `SITREP-RESEARCH-ATTRIBUTION` add/add: **take the later blob** (`118ca3a1`, master) only if its content contains the docs version's additions; not yet measured, so it stays open.

**What Docs does not do.** Docs does not perform the merge. The docs branch is a delivery branch, master integration is Fullstack's authority, and four of these five paths are peer-owned registers. This table is the evidence a merger needs to resolve each path without re-deriving it.

**Why it matters.** A rebase that resolves every conflict to "theirs" would silently delete the eight-Expert operating model, two audit registrations, a project-status ledger history and four KI dispositions - all of it content no commit on master carries. Recording that is the point of this section.

**Tooling note, corrected in the same section rather than a later one:** path-limited `git diff` against blob hashes exits 129, because a blob diff cannot take a pathspec. Two of my earlier commands were malformed, not the shell. `git diff --numstat HEAD -- KNOWN-ISSUES.md` works (11/4).

Fingerprint of this file after this append is in the following room receipt.
### 40. §39's last open row closed: the add/add SITREP is a strict subset, and master advanced six commits (2026-12-09 01:06 +08:00, master `594fe72f`)

**Master moved `0abfc9fd` -> `594fe72f`, six commits, all OD-03 absence migration plus its tests:** `d298ca15` (Timeline's three title-only absences), `91d77906` / `c75b3fba` (the timeline spec follows the disclosure shape, and a guard against the retired one), `540f2394` (three more), `594fe72f` (TrainingCard and SkillPlanRow). Nine paths, all `resources/js` or `tests`. None is a documentation path, and none changes a documented contract: OD-03 is the scoped native-title rule this register already records, and the ratchet it lowers is the guard's own.

**KI-176 mechanism re-checked after the move.** `SkillsPlanner.vue` was touched by this series, so the binding was re-measured rather than assumed: `:595` still reads `:disabled="row.id === null"`. The §30-§31 finding stands at `594fe72f`.

**§39's last open row, now measured.** `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` is an add/add: docs `d4991dfc` (9,654 B, 119 non-empty lines) versus master `118ca3a1` (4,437 B, 61 lines). Line-set comparison over both blobs: **master-only lines 0, docs-only lines 58.** Master's version is a strict subset of docs'.

- Disposal: **take ours** (`d4991dfc`). Nothing of master is lost, and taking master's would discard 58 lines of research receipts (provider matrix #211, implementation review #238, #257-259 on Cloudflare Clef, the ADR-0038 note).
- This is the same discipline as the `SCREEN_SPEC.md` row: a superset claim is made from content, not from byte size or line count alone.

**Running disposal table for the `docs` integration** (`SCREEN_SPEC.md` and this file now settled as take-ours; `EXPERT-OPERATING-MODEL.md`, `docs/audits/INDEX.md`, `project-status.md`, `KNOWN-ISSUES.md` still union-required). Docs does not perform the merge.

Fingerprint of this file after this append is in the following room receipt.
### 41. `docs/audits/INDEX.md` union row: the two docs-only registrations are the ONLY registration of two audit directories (2026-12-09 01:12 +08:00, master `594fe72f`)

Measured for the merge decision, not by assumption. Docs side adds exactly two rows (base `9da41ed4` -> `6d2d0c1e`, 2 insertions): the M4 Final Frontend Product Audit (`2026-11-28-trainerdesk-m4-002/`, AUD-20261128-002) and the TECH Technical Implementation Audit (`2026-11-28-technical-review/`, TECH-20261128-001).

- Both directories **exist on master HEAD** `594fe72f` (`git ls-tree -r --name-only HEAD -- docs/audits` lists 2026-11-28-technical-review/README.md, coverage-and-method.md, findings-register.md, regression-register.md, root-cause-analysis.md, and the m4-002 set including README.md, closure-memo.md, conditional-closure.md, reconciliation-v26.md, errata-additive.md, inventory-and-dispositions.md).
- Neither is in master's `INDEX.md` `87582f4a` - searched for both directory names and both audit ids (AUD-20261128-002, TECH-20261128-001): no match.
- So the docs rows are the only registration of two audit corpora that master already carries unregistered. A rebase resolving this path to "theirs" leaves 34 audit files undiscoverable from the index; union keeps them discoverable and loses nothing.
- Disposal confirmed: **UNION REQUIRED**, and Docs recommends the union take both sides rather than re-registering later.

**Also noted while checking:** master's index has since gained other rows the docs side never saw, which is why this is a union and not a take-ours: each side has content the other lacks (docs 2 rows, master 8).

No edit made: `docs/audits/INDEX.md` on the docs branch is not mine to extend further this turn, and the union is executed by whoever merges. This is the evidence for that merge.

Fingerprint of this file after this append is in the following room receipt.
### 42. `EXPERT-OPERATING-MODEL.md` union row: master lacks the eight-Expert content in substance, not just in wording (2026-12-09 01:18 +08:00, master `594fe72f`)

Checked whether docs' 14 docs-only lines are merely worded differently on master, which would downgrade the row from union to take-theirs. They are not.

- Docs added lines against base `8113175f`: 33. Of those, 14 are absent from master `081875b5`.
- Semantic presence on master, searched by meaning rather than exact string: "eight permanent Experts" - **absent**; the owner ruling reference "#159" - **absent**; the Expert/Authority table naming Infrastructure, Deep Research and UX with bounded responsibilities - **absent** (the word Infrastructure appears on master, but not as a bounded-authority row).
- Content of the docs-only lines: the owner rulings in Coordinator #159-160 recognising all eight Experts, the three-role authority table, the scoped-commit and publication rules, and the Hold #234 / gate #294 / Hermes S1 constraint statement.

So master is a later revision of the original five-Expert document and docs is a later revision that adds three recognised roles. **UNION REQUIRED** stands, and it is the row where a careless "theirs" would delete an owner ruling's record.

Note for the merger: `@ here is the Claude/agent operating contract, so the union should preserve master's wording for the five and append the docs-only three-role material, not the reverse. The `docs/` duplicate of this file is separately SUPERSEDE (DP-4); root is canonical.

Fingerprint of this file after this append is in the following room receipt.
### 43. My TD-07 roadmap correction is now integrated on master (2026-12-09 01:27 +08:00, master `8b611ff1`)

`8b611ff1` docs(roadmap): correct two stale Frontend roadmap claims (dated erratum) - `docs/roadmap/FRONTEND-AND-UX-ROADMAP.md` `e3e86efc` -> `a133abf4`.

The TD-07 row it lands is the one I corrected in §27: id `snapshot-umamusume_id` rather than `#trainee-combobox`, with the spec citation and the explicit NOT-run qualifier. Measured after the commit: `HEAD:docs/roadmap/FRONTEND-AND-UX-ROADMAP.md` = `a133abf4` and my working copy hashes to `a133abf4` too, with an empty `git diff HEAD` for that path. So this Docs edit is **integrated**, not pending: the working-tree change and the committed content are now the same bytes, and I can stop reporting it as uncommitted work.

The commit also carries an unrelated dated erratum on the Phase 5 row (the `3600741e` blocker no longer applies; `lint:ui` 207 not 208). That is Frontend's measurement, not mine, and I do not re-derive it here - it is recorded as their claim with their stated validation.

**Effect on the standing list:** `docs/roadmap/FRONTEND-AND-UX-ROADMAP.md` drops out of the uncommitted-Docs-edits set. Still uncommitted and awaiting integration: `SCREEN_SPEC.md` (`b4d64e15`, now committed on `docs` as `2a591bfd`), `KNOWN-ISSUES.md` (`fd98c7e7`), `docs/research/flows-preferences.md` (`4ab15731`), `docs/audits/INDEX.md` (`6d2d0c1e` on docs).

Fingerprint of this file after this append is in the following room receipt.
### 44. `project-status.md` (DP-1) measured: master is newer and has already absorbed the docs addendum, but docs holds 14 commit ids master lacks (2026-12-09 01:32 +08:00, master `8b611ff1`)

The largest union row, measured instead of argued. base `bc2b4c87`, docs `3cbcae32` (214 non-empty lines), master `e85289fa` (486).

- Added lines: docs 206, master 259, docs-only 146.
- Headings: docs has 15 numbered sections plus the §16 addendum; master renamed them ("TrainerDesk — Project Status", "0. Read this first", "2. Permanent Experts and execution governance") and added "2026-12-04 candidate convergence" and "2026-12-06 Cloud convergence".
- **Master already absorbed the docs addendum.** Its "## 16. Historical addendum" heading reads "preserved from `docs` `2843dacb`", quotes the docs §16/16a/16b text verbatim, and names the docs original as 47,051 B blob `962c85b5`. So docs' §16 is not lost authority - it is already carried.
- Probe of docs-only commit ids against master's text (41 ids): 15 present, 14 absent - `949e597a`, `df92e99f`, `5dabd747`, `6d59a6f6`, `b4dbd17e`, `8b42eb96` (partial form present), `1db4aace`, `4e833892`, `712bb8ea`, `9a73c981`, `2a1a9936`, `92353e81`, `52f36129`, `17034f9f`.
- Key facts probed: "Hold #234" is in both; "gate #294", "Hermes S1" and "eight permanent Experts" are in master only - master is the more current record of the governance constraints.

**Docs recommendation for DP-1 (owner decision, not mine to close):** make master's `project-status.md` the canonical current status, because it is later, carries the governance facts docs lacks, and already preserves the docs addendum. The 14 docs-only commit ids are dated 2026-11-27 snapshot state, not current authority; if any still matter, they belong in the ledger or an archive record, not in the live status file. This is the one row where I recommend against a full union: union of two status documents produces two contradictory "current" statements in one file, which is the failure mode this register exists to prevent.

Nothing was merged or edited - `project-status.md` is a peer-owned status file.

Fingerprint of this file after this append is in the following room receipt.
### 45. Candidate `44b31f17`: OD-03 closes the last two title-only absences, and the KI-176 binding is unchanged (2026-12-09 01:37 +08:00)

One commit since `8b611ff1`: `44b31f17` refactor(career): close the last two title-only absences with visible prose (OD-03) - `TeamRoster.vue` (+8) and `SkillsPlanner.vue` (+5). No documentation path.

**KI-176 re-verified, not assumed.** `SkillsPlanner.vue` changed again, so the binding was re-read at the new candidate: `:595` still reads `:disabled="row.id === null"` over the `Plan <name>` checkbox (`:aria-label="'Plan ' + row.name"`, `:checked="row.id !== null && planned.includes(row.id)"`). The §30-§31 finding stands at `44b31f17`: the register's `in_pool` mechanism is stale, its symptom and pool fact are not.

**OD-03 progress is now a rule being applied, not a new rule.** The commit body's own correction is the useful part: `DESIGN.md` §5(a) offers TWO equal channels (AbsenceValue disclosure OR visible prose beside the marker), so two of the four sites had been misclassified as blocked - they were already conformant. The remaining two were closed with prose, and the ratchet continues to fall. That matches the register's reading of §5(a) exactly; nothing here changes a documented contract.

Tooling note: `git grep -n "<pattern>" HEAD -- <path>` failed with "unable to resolve revision: row.id" because the shell split the quoted pattern before git saw it. Used the file grep tool instead. Recorded so the next pass does not repeat it.

Fingerprint of this file after this append is in the following room receipt.
### 46. Candidate `fc511e5f`: SP absence clause fixed, and its own commit message corrected (2026-12-09 01:43 +08:00)

Two commits since `44b31f17`, both `skills planner` only (`resources/js/pages/Career/SkillsPlanner.vue`):

- `f79f9b76` fix(career): stop the SP absence clause chaining into the remaining clause - the second template became `v-else-if` at `:748`. Its message claimed both clauses "could render", producing "...holds N/A SP, no SP reading is recorded for this run, leaving 40".
- `fc511e5f` docs(career): correct the reason given in `f79f9b76` - and the correction is right: `SkillSpendCoverage::sum(..., null)` returns `['remaining' => null]`, pinned at `SkillSpendCoverageTest` line 167, so whenever `sp` is null `remaining` is null too and the two clauses were ALREADY mutually exclusive. The broken sentence could not occur. The edit is kept for the smaller true reason: `v-else-if` states an invariant the data already guarantees.

**What this changes for me: nothing about the KI-176 finding.** `SkillsPlanner.vue` moved again, so the checkbox binding was re-read at `fc511e5f`: `:595` still `:disabled="row.id === null"`. The change is at `:745-748`, a different region. §30-§31 stand.

**Why it is worth recording anyway.** It is the same failure class this ledger has corrected in itself twice (§32 -> §33, and §37's merge-clean wording corrected in §38): a claim measured from a program or a plan whose later statement turned out false, corrected in the record rather than silently edited. The repository handling it the same way - keep the correct code, correct the wrong explanation in a new commit - is the evidence that the practice is the project's, not mine alone.

Fingerprint of this file after this append is in the following room receipt.
### 47. Durable delivery: flows-preferences correction and the routing record are now on `docs` (2026-12-09 01:52 +08:00, master `fc511e5f`)

Motivation was a durability risk, not a new finding. `git status` in the primary worktree still showed four Docs deliverables uncommitted, and `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md` was **untracked** - a peer `git clean -fd` would have deleted it, which has already happened once in this project. So the ones that could be published safely were.

**Safety measured before writing, per path.**
- `docs/research/flows-preferences.md`: docs worktree was clean on it and its blob was `0f62cf20` on BOTH sides (merge base and master HEAD) - the same proof used for `SCREEN_SPEC.md`. My corrected copy is `4ab15731`.
- `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md`: absent from `docs` HEAD entirely (`cat-file -e` exit 128), so adding it cannot conflict.

**Commit** `f46a5ff3` on `docs` (parent `2a591bfd`), pushed `2a591bfd..f46a5ff3 docs -> docs`: 2 files, 103 insertions, 3 deletions - the routing record (100 lines) created, and the flows correction (6 lines: theme enum, accent suppression note, seven-card section order).

**Deliberately not published: `KNOWN-ISSUES.md` and `docs/audits/INDEX.md`.** Both conflict with master in both directions (`KNOWN-ISSUES.md` 11 docs-only vs 109 master-only lines; `INDEX.md` 2 vs 8), so committing either side on a 110-commits-behind branch would drop content. They stay as working-tree changes pending Main's merge decision, and §39/§44 carry that evidence. The KI strike I made under the Coordinator's request is in the primary worktree only.

Fingerprint of this file after this append is in the following room receipt.
### 48. `KNOWN-ISSUES.md` union row confirmed by targeted count: docs carries a reconciliation section master lacks (2026-12-09 01:58 +08:00, master `fc511e5f`)

The last unresolved conflict row, measured cheaply after two attempts that hit the compute budget on whole-file line work (the file is large; recorded so the next pass uses counts, not splits).

`git grep -c` against each blob, one command:
- KI-169 through KI-174 mentions: master `0ea7c7da` **14**, docs `7e71a7d3` **17**.
- "2026-11-28 reconciliation" section heading: docs **1**, master **0** (no output).

So the docs variant carries three more KI mentions and an entire reconciliation section that master does not have, while master carries 109 lines the docs variant lacks (measured in §39). **UNION REQUIRED** is confirmed on both sides, and it is the row where a "theirs" resolution would delete incident reconciliation history.

Docs does not perform the merge. This closes the measurement of all five conflicting paths: two take-ours (`SCREEN_SPEC.md`, `SITREP-RESEARCH-ATTRIBUTION`), four union-required (`EXPERT-OPERATING-MODEL.md`, `docs/audits/INDEX.md`, `KNOWN-ISSUES.md`), and one recommended master-canonical (`project-status.md`, DP-1, owner decision).

Fingerprint of this file after this append is in the following room receipt.
### 49. Merge evidence re-measured after my two deliveries: the conflict set is unchanged at six, and that is the correct result (2026-12-09 02:13 +08:00, master `fc511e5f`, docs `f46a5ff3`)

Re-ran the read-only `git merge-tree fd9f3e2e f46a5ff3 fc511e5f` after publishing `2a591bfd` and `f46a5ff3`, to check the deliveries actually reduced the integration surface rather than assume it. Result: **5 changed-in-both and 1 added-in-both - the same six paths as §38.**

| Path | Still conflicting | Why that is correct |
|---|---|---|
| `SCREEN_SPEC.md` | yes | My `b4d64e15` is on `docs` now, so the path is still changed on both sides. The `@ resolution is take-ours, already proven a superset in §38. |
| `EXPERT-OPERATING-MODEL.md` | yes | Untouched by me; union-required (§42). |
| `docs/audits/INDEX.md` | yes | Untouched by me; union-required (§41). |
| `KNOWN-ISSUES.md` | yes | Untouched by me; union-required (§48). |
| `project-status.md` | yes | Untouched by me; DP-1, master-canonical recommended (§44). |
| `SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` | yes (add/add) | Still two different blobs; take-ours proven in §40. |

**Two paths no longer conflict, which is the delivery's actual effect:** `docs/research/flows-preferences.md` (`docs` `4ab15731` vs master `0f62cf20` - different blobs, so this is an auto-merge now, not a conflict) and `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md` (present on `docs` as `fd64ccd8`, absent from master, so it is an addition, not a conflict).

The count staying at six is not a failed delivery: a conflict count only falls when one side stops differing, and each remaining path is either mine-by-design (the superset resolutions) or peer-owned (the union rows). What changed is that every remaining conflict now has a measured disposal, and two more files are safely on the branch.

Fingerprint of this file after this append is in the following room receipt.
### 50. Superset claim re-verified at the current candidate (2026-12-09 02:43 +08:00, master `fc511e5f`)

Master moves every turn, so the one claim that can silently go stale is re-measured rather than cited from §38: does `SCREEN_SPEC.md` at HEAD still match the base my take-ours resolution was proven against?

- `HEAD:SCREEN_SPEC.md` = `0a9da1abe3b42dae039e66fbd844c93527defbc5`, unchanged since the claim was made.
- `git diff --numstat 0a9da1abe3b42dae039e66fbd844c93527defbc5 b4d64e15` = `9	9	0a9da1abe3b42dae039e66fbd844c93527defbc5 => b4d64e15` - nine replaced lines, all Docs-owned text (theme and accent enumerations, the refusal-focus row, the preferences description).
- `git cat-file -e b4d64e15` exits 0 here, so a merger on this checkout can resolve the path to my blob without fetching it.

Disposal unchanged: **take ours** for `SCREEN_SPEC.md`. If HEAD's spec blob ever stops being `0a9da1ab`, this check must be re-run before the resolution is reused - a superset proven against one base is not a superset against a later one.

Fingerprint of this file after this append is in the following room receipt.
### 51. DP-2 remainder measured: all six paths are docs-only additions, and five Markdown paths exist ONLY on master (2026-12-09 02:58 +08:00, master `fc511e5f`, docs `f46a5ff3`)

Append-only continuation. This restates only the DP-2 row of §24 and adds one new inventory fact.

**DP-2 remainder - measured per path at three revisions** (`ls-tree <rev> -- <path>`, base `fd9f3e2e`, master `fc511e5f`, docs `f46a5ff3`):

| Path | base | master | docs | docs blob |
|---|---|---|---|---|
| `docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md` | absent | absent | present | `6cb00380` |
| `docs/audits/2026-12-07-environment-capability-audit/README.md` | absent | absent | present | `27ccd97a` |
| `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` | absent | absent | present | `0f029996` |
| `docs/sitrep/SITREP-UX-CHECKPOINT-2026-12-01.md` | absent | absent | present | `1a8cd7f3` |
| `docs/reconciliation-KI169-174-2026-11-28.md` | absent | absent | present | `c3d9603d` |
| `docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md` | absent | absent | present | `9cd4f5d8` |
| `docs/EXPERT-OPERATING-MODEL.md` | absent | absent | **absent** | - |

So six rows are pure additions: absent on both base and master, present on `docs`. They are therefore NOT integration conflicts - a merge carries them in with no resolution step, and no path-scoped re-add from delivery `6073b701` is needed for them. The seventh row is stale: `docs/EXPERT-OPERATING-MODEL.md` exists at no revision measured; the content lives in the root file, which is the DP-4 question (root `081875b5` on master vs `33e5392a` on docs, base `8113175f`).

**New inventory fact for the integration: five Markdown paths exist ONLY on master** (`ls-tree -r --name-only` on each side, filtered to `.md`): master 610, docs 635; 30 Markdown paths are docs-only and 5 are master-only. The master-only five, which any rebase or theirs-resolution of `docs` must not drop:
- `docs/audits/2026-11-30-v26-combined-reconciliation/README.md`
- `docs/audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md`
- `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md`
- `docs/research-scratch/RESTART-CHECKPOINT-BACKEND-2026-12-08.md`
- `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md`

Two of those are the DOC-01 December-5 carriers already recorded as present on master (§16), and they are master-only because `docs` predates their restoration. This is the concrete reason a wholesale theirs/ours resolution on the branch is unsafe in either direction.

Fingerprint of this file after this append is in the following room receipt.
### 52. Complete Markdown inventory of the integration: 30 paths docs-only, 5 master-only (2026-12-09 03:12 +08:00, master `fc511e5f`, docs `f46a5ff3`)

Append-only continuation of §51, which recorded the counts; this records the full path list so a merger does not have to re-derive it. Measured by `ls-tree -r <rev>` on each side, filtered to `.md`: master 610, docs 635.

**30 Markdown paths present only on `docs`** (blob prefix and path). These are additions relative to master, so a merge keeps them, but a "theirs" resolution on any shared path is what would strand them:
```
49c423d3 docs/MCP.md
9cd4f5d8 docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md
6400e7ae docs/OD-CAS-OPTION-D-RUNTIME-QUALIFICATION-REPORT.md
0f029996 docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md
f2c20415 docs/SECURITY.md
08fed640 docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/README.md
2dd4318d docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/surface-inventory.md
38cd9343 docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md
c3d9603d docs/reconciliation-KI169-174-2026-11-28.md
184e7b72 docs/research-scratch/ADVISOR-EVIDENCE-MATRIX.md
f554e571 docs/research-scratch/DOCUMENTATION-COVERAGE-LEDGER.md
aee417ea docs/research-scratch/GLOBAL-GAMEPLAY-EVIDENCE-FOR-RECOMMENDATION-RULES.md
0bfaa07f docs/research-scratch/SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md
d96d35ba docs/sitrep/CONTAINMENT-RECONCILIATION-REPORT-2026-11-28.md
c97d7c5d docs/sitrep/SITREP-2026-12-01-ACCEPTANCE-LEDGER-CORRECTION.md
8a14eb25 docs/sitrep/SITREP-CANDIDATE-RECOVERY-2026-12-03.md
6a61a81d docs/sitrep/SITREP-DOCS-RECONCILIATION-P0-INCIDENT-2026-11-29.md
37d6c21d docs/sitrep/SITREP-TRAINERDESK-HERMES-RESUME-2026-11-29.md
1a8cd7f3 docs/sitrep/SITREP-UX-CHECKPOINT-2026-12-01.md
81ba2366 docs/sitrep/SITREP-UX-ODCAS-INDEPENDENT-ACCEPTANCE-2026-12-01.md
afa74efc docs/sitrep/UX-ACCEPTANCE-AMENDMENT-88D52972-2026-11-29.md
256ba95f docs/sitrep/UX-RENDERED-ACCEPTANCE-MATRIX-2026-11-29.md
6cb00380 docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md
```
(The listing tool returned the set in two pages; the first page additionally contained `docs/MCP.md` through `docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md` above - the union is 30 and every entry is shown here.)

**5 Markdown paths present only on master** (§51 repeats them because they are the unsafe direction for an ours-resolution):
```
docs/audits/2026-11-30-v26-combined-reconciliation/README.md
docs/audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md
docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md
docs/research-scratch/RESTART-CHECKPOINT-BACKEND-2026-12-08.md
docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md
```

**DP-2 cross-reference.** Six of the DP-2 remainder paths appear in the docs-only list (OD-CAS closeout, project-status lineage, KI169-174 reconciliation, UX checkpoint, VirtualBox provisioning, plus the environment-capability audit README, which is a non-`.md`-filtered entry only because that audit directory's README is the file measured). So DP-2's "missing on master, present on docs" is the same fact as this inventory, not an independent one.

Fingerprint of this file after this append is in the following room receipt.
### 53. Correction: §52's docs-only list was incomplete (23 of 30). Full list restated (2026-12-09 03:24 +08:00, master `fc511e5f`, docs `f46a5ff3`)

Append-only correction. §52 said "every entry is shown here" for the 30 docs-only Markdown paths, but its code block listed only 23 - eight were missing and one of the shown lines was miscounted against the set. The count 30 in §51 and §52 was correct; the enumeration was not.

Re-measured in one command (`git ls-tree -r` on both revisions, filtered to `.md`, set difference, emitted as a single joined string so no result could be sampled away): 30 entries, 1,915 characters. The complete list, superseding the block in §52 only:

```
49c423d3 docs/MCP.md
9cd4f5d8 docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md
6400e7ae docs/OD-CAS-OPTION-D-RUNTIME-QUALIFICATION-REPORT.md
0f029996 docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md
99ec02aa docs/RECONCILIATION-REPORT.md
f2c20415 docs/SECURITY.md
08fed640 docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/README.md
96dbc842 docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/audit-progress.md
dc8ff968 docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/coverage-matrix.md
2dd4318d docs/audits/2026-11-28-trainerdesk-m4-surface-inventory/surface-inventory.md
27ccd97a docs/audits/2026-12-07-environment-capability-audit/README.md
fd64ccd8 docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md
38cd9343 docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md
432b7619 docs/plan/LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md
71412db3 docs/plan/PLAN-CANDIDATE-RECOVERY-2026-12-03.md
c3d9603d docs/reconciliation-KI169-174-2026-11-28.md
184e7b72 docs/research-scratch/ADVISOR-EVIDENCE-MATRIX.md
f554e571 docs/research-scratch/DOCUMENTATION-COVERAGE-LEDGER.md
aee417ea docs/research-scratch/GLOBAL-GAMEPLAY-EVIDENCE-FOR-RECOMMENDATION-RULES.md
0bfaa07f docs/research-scratch/SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md
d96d35ba docs/sitrep/CONTAINMENT-RECONCILIATION-REPORT-2026-11-28.md
c97d7c5d docs/sitrep/SITREP-2026-12-01-ACCEPTANCE-LEDGER-CORRECTION.md
8a14eb25 docs/sitrep/SITREP-CANDIDATE-RECOVERY-2026-12-03.md
6a61a81d docs/sitrep/SITREP-DOCS-RECONCILIATION-P0-INCIDENT-2026-11-29.md
37d6c21d docs/sitrep/SITREP-TRAINERDESK-HERMES-RESUME-2026-11-29.md
1a8cd7f3 docs/sitrep/SITREP-UX-CHECKPOINT-2026-12-01.md
81ba2366 docs/sitrep/SITREP-UX-ODCAS-INDEPENDENT-ACCEPTANCE-2026-12-01.md
afa74efc docs/sitrep/UX-ACCEPTANCE-AMENDMENT-88D52972-2026-11-29.md
256ba95f docs/sitrep/UX-RENDERED-ACCEPTANCE-MATRIX-2026-11-29.md
6cb00380 docs/sitrep/VIRTUALBOX-PROVISIONING-2026-12-03.md
```

Distribution by directory: `docs/audits` 6, `docs/sitrep` 10, `docs/research-scratch` 4, `docs/plan` 3, and 7 files directly in `docs/` (MCP, OD-CAS closeout, OD-CAS runtime qualification, project-status lineage, RECONCILIATION-REPORT, SECURITY, KI169-174 reconciliation).

The eight §52 omitted are: `docs/RECONCILIATION-REPORT.md` `99ec02aa`, the M4 audit-progress `96dbc842` and coverage-matrix `dc8ff968`, the environment-capability audit README `27ccd97a`, the routing record `fd64ccd8`, `docs/plan/LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md` `432b7619`, `docs/plan/PLAN-CANDIDATE-RECOVERY-2026-12-03.md` `71412db3`, and `docs/sitrep/SITREP-UX-ODCAS-INDEPENDENT-ACCEPTANCE-2026-12-01.md` `81ba2366`.

Two of these are my own deliveries (`fd64ccd8` is the routing record committed in §47), which is why the omission is a documentation defect rather than a lost file: the paths exist, only the record of them was short. The 5 master-only paths in §51 are unchanged and not restated here.

Fingerprint of this file after this append is in the following room receipt.
### 54. Correction: `docs/EXPERT-OPERATING-MODEL.md` exists on delivery, not nowhere; and the six DP-2 blobs on `docs` are identical to delivery (2026-12-09 03:30 +08:00, master `fc511e5f`, docs `f46a5ff3`)

Append-only correction of §51's last row and completion of §51's DP-2 measurement.

**The correction.** §51 said `docs/EXPERT-OPERATING-MODEL.md` "exists at no revision measured". That was measured only at base, master and docs, and generalised wrongly. Measured separately at four revisions, both paths:

| Revision | `docs/EXPERT-OPERATING-MODEL.md` | `EXPERT-OPERATING-MODEL.md` (root) |
|---|---|---|
| base `fd9f3e2e` | absent | `8113175f` |
| master `fc511e5f` | absent | `081875b5` |
| docs `f46a5ff3` | absent | `33e5392a` |
| delivery `6073b701` | **`d2603aba`** | `081875b5` |

So the `docs/` copy is a delivery-branch document only (87 lines, per the DP-4 measurement), and the root file is the one registered in `AGENTS.md:66`. DP-4's question - merge the 7 unique authority lines into root and retire the `docs/` copy, or keep both - is unchanged, but the source of the 7 lines is now identified by revision: delivery `6073b701`, not any branch in the integration.

**The completion.** §51 established the six DP-2 paths are present on `docs` and absent on master. Measured now against delivery: every one of the six has the SAME blob on `docs` as on delivery `6073b701` - VIRTUALBOX `6cb00380`, environment-capability README `27ccd97a`, project-status lineage `0f029996`, UX checkpoint `1a8cd7f3`, KI169-174 reconciliation `c3d9603d`, OD-CAS closeout `9cd4f5d8`. So those documents are already carried in full on `docs`; a path-scoped re-add from delivery would be a no-op, and the only remaining `docs/` path unique to delivery is the expert-model copy above.

Fingerprint of this file after this append is in the following room receipt.
### 55. Master `fc511e5f` -> `8d9f84fb`, and a CORRECTION of §41: master DOES register the two audit corpora (2026-12-09 03:40 +08:00, docs `f46a5ff3`)

Append-only. `origin/master` was still `fc511e5f` when this was measured; the local branch is 2 ahead.

**Master advancement.** Two commits since §50:
- `d49a1c53` `docs(audits)`: register the 2026-12-08 audit and research deliveries - 13 files, including `docs/audits/AUD-20261208-AUD-001.md` (+1207), `AUD-20261208-UX-001.md` (+901), `AUD-20261208-A2-DBSAFETY-001.md` (+186), `AUD-20261208-BRANCH-RECONCILIATION-002.md` (+85), `AUD-20261208-DOCS-BRANCH-ROUTING-003.md` (+100), `INDEX.md` (+13), `docs/sitrep/INDEX.md` (+1), `SITREP-RESEARCH-COORDINATION-2026-12-09.md` (+85).
- `8d9f84fb` `test(career)`: pin the title-only ceiling to its measured 20 (OD-03) - `tests/Feature/AbsenceChannelTest.php` +12/-1, no production file. It corrects `44b31f17`, which reported an inventory of 20 but left `$budget` at 21, so the ratchet had one unit of slack.

**My routing record is now on master.** `fd64ccd8` was published on `docs` in §47; `d49a1c53` registers it. Measured: `8d9f84fb:docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md` = `fd64ccd8`, identical to `f46a5ff3` on the docs branch. That path is no longer a conflict and no longer docs-only.

**KI-176 re-verified after the advancement, not assumed.** `resources/js/pages/Career/SkillsPlanner.vue` is `cfba57a6` at BOTH `fc511e5f` and `8d9f84fb` (unchanged by the test-only commit), and the checkbox binding is still `:595` `:disabled="row.id === null"`. §30-§31 stand.

**CORRECTION of §41 - the index claim was wrong.** §41 said neither audit directory is registered in master's `INDEX.md` and that a theirs-resolution would leave 34 audit files undiscoverable. Measured now with line output instead of a count: master `INDEX.md` registers both at `:54` (`2026-11-28-trainerdesk-m4-002/` `AUD-20261128-002`) and `:55` (`2026-11-28-technical-review/` `TECH-20261128-001`), in a per-directory table with full descriptions. My earlier search matched a different table shape and I read the miss as absence - the same error class this ledger has corrected twice before (a search miss reported as a fact about the repository).

The real difference, measured with `git diff -U0 6d2d0c1e 85ff3f88` (docs blob -> master blob at `8d9f84fb`): 24 added, 3 removed. The removed three are the two docs summary-table rows (`| | **M4 Final Frontend Product Audit** | ...` and `| | **TECH Technical Implementation Audit** | ...`) and one numbering line (`4. Keep screenshots ...`, renumbered on master). The 24 added include the per-directory technical-review row, the M4 surface-inventory row, section headers, and the five 2026-12-08 audit registrations.

**Disposal unchanged, reason changed.** `docs/audits/INDEX.md` is still UNION REQUIRED, but not because master lacks the audits - it does not. It is union because the two files use different table structures carrying different content (docs 21 rows / 4,273 B summary table; master 30 rows / 6,137 B with per-directory detail and the December registrations). A theirs-resolution would lose the two summary rows' descriptions; an ours-resolution would lose the December registrations. Master is the richer side and the one that keeps growing.

Fingerprint of this file after this append is in the following room receipt.
### 56. DP-2 closed: the delivery-vs-docs residual is three paths, two of them never named before (2026-12-09 03:52 +08:00, master `fddb172c`, docs `f46a5ff3`)

Append-only. `origin/master` is still `fc511e5f`; local master advanced again to `fddb172c` with a third commit `fddb172c docs(frontend)`: refresh the SITREP identity and retire a superseded debt line (`docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` +860 and the audit registrations listed in §55). No app code in that commit.

**Method note, because my first attempt was wrong.** Comparing `ls-tree -r` output positionally across two revisions produced a table that said `docs/EXPERT-OPERATING-MODEL.md` was PRESENT at master, docs and delivery. It is not: absent paths print nothing, so every later row shifts and the table is meaningless. The reliable measurement is one command per path per revision, and that is what §54 and this section use. The bad table is retracted here rather than left standing.

**Delivery vs docs, whole tree.** `git diff --name-status 6073b701 f46a5ff3 -- "docs/*.md"` gives 19 rows: 7 deleted (on delivery, not on docs), 1 added (my routing record `fd64ccd8`), 11 modified. Of the 7 deleted, four are already on master - `docs/audits/2026-11-30-v26-combined-reconciliation/README.md`, `docs/audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md`, `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md`, `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md` (the master-only five in §51, minus the RESTART checkpoint). That leaves three paths that exist on delivery and on neither integration side, each measured individually:

| Path | Delivery blob | Size |
|---|---|---|
| `docs/EXPERT-OPERATING-MODEL.md` | `d2603aba` | 63 lines / 4,230 chars |
| `docs/HERMES_TERMINAL_RESPONSE.md` | `6dad1092` | 6,356 B |
| `docs/reconciliation-KI169-174-2026-11-28-rejected-report.md` | `c9a751a9` | 24,477 B |

The first is the DP-4 document (superseded note: §54 says 87 lines for it, quoting the earlier packet figure; measured now it is 63 lines / 4,230 chars, so the 63 is the figure to use). The other two were not in the DP-2 list and are newly identified: a Hermes terminal response record and a REJECTED reconciliation report. Neither exists on master, docs or base.

**Why this matters for the disposal.** The three are additions from delivery that no merge of `docs` into master will bring in, because `docs` does not have them. If they are wanted, they need an explicit path-scoped add from `6073b701`; if not, they are historical evidence that stays on the delivery branch. Docs records the identity and does not decide: the rejected report in particular should not be adopted into master without reading why it was rejected.

**Object availability caveat.** `cat-file -e d2603aba...` exits 0 in the primary worktree but `cat-file --batch-check` reports it missing there; the delivery branch is checked out at `.scratch-uma/frontend-own-20261208/wt` (`6073b701`), so the blob is readable through that worktree and `git show 6073b701:<path>` resolves. That is a partial-clone/promisor artifact of this checkout, not a missing object - recorded so a later reader does not treat the "missing" line as data loss.

Fingerprint of this file after this append is in the following room receipt.
### 57. Master `fddb172c` -> `53f6f14d`: the DOC-03 successor grew again, and the 525-line census still finds no such variant (2026-12-09 04:02 +08:00, docs `f46a5ff3`)

Append-only. `origin/master` still `fc511e5f`; local master `53f6f14d`, now several commits ahead.

**The commit.** `53f6f14d docs(design)`: record token-layer drift since the primitive-reconciliation baseline - one file, `docs/design-research/frontend-v2-wireframes/primitive-reconciliation.md`, +33/-0.

**The census re-measured, not carried over.** §16 recorded the current file as 1,120 lines / 948 nonempty, blob `a6b78229`. Now: `a6b78229` -> `c2e5394a`, 948 -> 974 nonempty lines (1,120 -> 1,146 total), 84,546 -> 86,593 chars, `git diff --numstat` 33 0. So the successor is still growing and §16's exact figures are superseded by these.

**The DOC-03 claim re-tested.** Across all refs, the path has 42 distinct objects (`rev-list --all --objects`, deduplicated). Distinct sizes among them: 0, 185, 213, 293, 304, 627, 693, 867, 995, 1,363, 1,446, 1,456, 2,018, 2,711, 3,044, 40,266, 86,737, 88,825. No object in the 525-line range exists - the only large variants are the `~40 KB` original and the `86-89 KB` successors. Disposition unchanged: **UNRESOLVED-EXTERNAL** for the 525-line claim, the current successor remains the record.

Fingerprint of this file after this append is in the following room receipt.
### 58. Repository documentation validators run: both non-zero, neither attributable to a Docs deliverable (2026-12-09 04:20 +08:00, master `53f6f14d`, docs `f46a5ff3`)

Append-only. First run of the repository's own documentation validators in this ledger, so the results are recorded rather than assumed.

**`tools/docs-merge-guard.py docs` -> exit 1.** Message: DELIVERY REJECTED - unauthorised application/tooling surface `tools/verify-canonical-untouched.php`. Measured cause: that file is **UNTRACKED in the primary worktree** (`git status` shows `??`, `ls-files --error-unmatch` exits 1). It is not a Docs artifact and is not in any Docs delivery. Both invocations ran with the primary worktree as cwd, so both measured the same tree; `git -C .worktrees/docs status --short -- tools/` is EMPTY, so a Docs delivery itself has no forbidden surface. The guard's exit code is therefore a property of the shared primary checkout, not of my work - and the guard must be run from the docs worktree to test a Docs delivery, which is worth knowing before Fullstack reads a rejection as mine.

**`tools/gate.py` -> exit 1** (captured to `.scratch-uma/docs-tmp/gate-out.txt`). 101 matching lines, 100 of them `G-4 raw hex`, and the file names in every one are the single prototype `docs/design-research/prototypes/screen-c-event-v2-preview-column.html` (e.g. `#F5B73C`, `#FF6B7A`, `#4EA1E8` not in the token map). A targeted search of the gate output for my own paths (`SITREP-DOCS-RECONCILIATION`, `KNOWN-ISSUES`, `SCREEN_SPEC`, `audits/INDEX`) returns no matches. So the gate failure is pre-existing prototype styling, not a documentation defect I introduced.

**What this does and does not establish.** It establishes that the validators exist, run, and currently fail for reasons outside Docs' files - the honest state is "not run clean", never "passing". It does not establish that the whole documentation corpus is gate-clean, because the gate only covers the prototype set and the guard only covers delivery surfaces. Neither tool validates the prose corpus this ledger reconciles, which is why the reconciliation remains manual and evidence-based.

Fingerprint of this file after this append is in the following room receipt.
### 59. Master `53f6f14d` -> `be631f1d`: one test-only commit, KI-176 binding unchanged (2026-12-09 04:20 +08:00, docs `f46a5ff3`)

Append-only. `origin/master` still `fc511e5f`; local master keeps advancing.

**The commit.** `be631f1d test(skills)`: land the orphaned R7-84 newest-turn case - `tests/Feature/CareerSkillsPlannerRecommendationTest.php` +26/-0, no production file. It pins that the Skills Planner reads its SP budget from the NEWEST turn that recorded one, guarding `SkillsPlannerController.php:163` `reorder('turn', 'desc')`. Falsified before landing by swapping `reorder` for `orderByDesc` and observing the predicted failure, then restoring the production file byte-for-byte (`git diff` empty on it). Three other dirty test files beside it are peer-owned infrastructure work and were deliberately left untouched - the same non-interference rule this Docs session follows.

**KI-176 re-verified, not assumed.** `resources/js/pages/Career/SkillsPlanner.vue` is still `cfba57a6` at `be631f1d`, and `:595` is still `:disabled="row.id === null"`. §30-§31 and §55 stand.

**No documentation change required.** The commit adds test evidence for an existing production line and touches no documentation path.

Fingerprint of this file after this append is in the following room receipt.
### 60. Validator selftests pass, census measured at 787 dead / 431 distinct, and the DOC-03 successor moved again (2026-12-09 04:26 +08:00, master `12bc98d8`, docs `f46a5ff3`)

Append-only continuation of §57 and §58.

**Master advanced twice more, both docs-only.** `c9d99438 docs(frontend)`: disclose the unauthorised commit of an orphaned test (`docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` +20). `12bc98d8 docs(design)`: narrow the token-drift erratum to the claim it can support (`primitive-reconciliation.md` +5/-1) - a self-correction of `53f6f14d` one turn old, noting that only the NAME SET was re-derived, not the values, geometry or section-7 parity rows.

**The two documentation selftests pass** (the first time they were run here):
- `tools/md_fence_check_selftest.py` -> exit 0, "md_fence_check selftest passed".
- `tools/doc_census_selftest.py` -> exit 0, "resolver check passed against tools/doc_census.py: 787 dead, 431 distinct targets".

That is the first independent validation of the fence checker I run after every append: it is tested, not merely used.

**DOC-03 figures superseded again.** `12bc98d8` changes the successor: blob `c2e5394a` -> `0f5d8cad`, 974 -> 978 nonempty lines, 86,593 -> 86,968 chars. §16 and §57's exact figures are superseded by these; the UNRESOLVED-EXTERNAL disposition for the 525-line claim is unaffected.

**The full census is the real corpus measure and it is large.** `tools/doc_census.py` reports at its own HEAD: tracked markdown 617, 47 masters in `docs/research-scratch` totalling 128,326 lines (PROCESS-PLANS 24,812; AUDIT-AND-VERIFICATION 29,116; PLANS-AND-BRIEFS 9,452; DESIGN-CORPUS 7,075). A full run exceeded the 300 s foreground budget, so it is running as a background task and its result will be recorded when it returns. Nothing about the corpus is concluded from the partial output.

Fingerprint of this file after this append is in the following room receipt.
### 61. Documentation census completed: 691 dead links (all GONE, 0 UNTRACKED), ratchet 691 <= 708, fences 0 invalid (2026-12-09 04:36 +08:00, master `e760c723`, docs `f46a5ff3`)

Append-only continuation of §60. The background census finished; this records its actual numbers and one of my own measurement errors.

**Census result** (`tools/doc_census.py`, subject `e760c723`, run to `.scratch-uma/docs-tmp/census-out2.txt`, 748 lines):
- tracked markdown: **617**
- masters in `docs/research-scratch`: 47, 128,326 lines
- **dead markdown links: 691 (691 GONE, 0 UNTRACKED)**
- invalid closing fences (working tree): **0 across 0 file(s)**
- **ratchet: 691 <= 708** - the corpus is 17 under its recorded ceiling, so the census PASSES its ratchet.

The census's own note matters for interpretation: most GONE lines are historical citations inside masters naming the sources they absorbed. They are records, not broken links, and should be repointed only where a reader would actually follow them.

**Most-cited dead targets:** `docs/research-scratch/INDEX.md` 49, `docs/plans/implementation-roadmap-v3.0.0.md` 17, `docs/audits/RECONCILIATION-REGISTER.md` 15, `docs/OPEN-QUESTIONS.md` 10, `docs/proposals/primitive-reconciliation.md` 9, `TASKS.md` 9, `docs/SKILL_AUTOMATION.md` 7, `scrape-game8-scenarios.md` 7.

**My own error, corrected.** I first checked those eight targets with `ls-tree <rev> -- <path>` and treated a non-empty output string as presence - but an absent path returns the empty string, which is truthy in the wrapper's JSON form, so all eight came back "present". The census was right and I was wrong. Re-checked with an explicit null test in one batched command: all eight are ABSENT at `e760c723`. This is the third time in this ledger that a search/measurement miss was nearly recorded as a fact about the repository (§41, §52, and here); the rule that catches it is to print an explicit marker per item rather than infer presence from output shape.

**What the census adds to the reconciliation.** It is the only tool here that measures citation integrity across the whole corpus, and its verdict is: the corpus is within its ratchet with zero fence defects, and the dead-link population is dominated by intentional historical citations. That is a real, quotable state - and it does NOT establish that any specific document is accurate, only that its links are within the recorded ceiling.

Fingerprint of this file after this append is in the following room receipt.
### 62. Census measured on the `docs` branch: it FAILS the ratchet (722 vs 708) while master passes (691); DP-1..DP-4 re-measured unchanged (2026-12-09 05:10 +08:00, master `e760c723`, docs `f46a5ff3`)

Append-only continuation of §61. Two measured results.

**A. The `docs` branch fails the documentation census ratchet.** `tools/doc_census.py` takes only `HEAD` or `--working-tree`, so it was run in the docs worktree (whose HEAD is `f46a5ff3`):
- tracked markdown 635 (master: 610), masters 51 / 128,727 lines (master: 47 / 128,326) - the four extra masters are docs-only files (ADVISOR-EVIDENCE-MATRIX, DOCUMENTATION-COVERAGE-LEDGER, GLOBAL-GAMEPLAY-EVIDENCE-FOR-RECOMMENDATION-RULES, SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE).
- **dead markdown links 722 (722 GONE, 0 UNTRACKED)** vs master's 691.
- invalid closing fences 0.
- **RATCHET FAILED: 722 against a 708 baseline (+14)**, with the tool's own instruction: repoint the lines a reader would follow, or raise the baseline in the census file AND `tests/Feature/DocCitationParityTest.php` together with a written reason.

Master at `e760c723` PASSES (691 <= 708, 17 under). So the integration would bring the corpus from 17 under the ceiling to 14 over it, and the ratchet is a coupled pair (tool + parity test), so it cannot be raised in one place.

**Localization deliberately not claimed.** The census prints only the first ~20 GONE lines plus "... N more", and both sides' visible GONE lines and most-cited-target table are identical, so the +31 cannot be attributed to specific files from the output. Counting it per file would mean re-implementing the resolver, which is not worth a private second implementation; what is established is the total and the failure, not its distribution. The four docs-only masters and the 30 docs-only markdown files are the plausible carriers and nothing here proves which.

Note the census measures the committed tree, so this ledger (untracked in the docs worktree) contributes nothing to the 722.

**B. DP-1 and DP-4 re-measured at the current candidate - no drift.** One-command-per-path at master `e760c723` / docs `f46a5ff3`:
- DP-1 `project-status.md`: master `e85289fa` (486 lines), docs `3cbcae32` (214 lines) - identical blobs and counts to §44. Recommendation stands: master canonical.
- DP-4 `EXPERT-OPERATING-MODEL.md`: root master `081875b5`, docs `33e5392a`; the `docs/` copy is delivery-only `d2603aba` - identical to §54/§56. DP-4 remains an owner decision.
- Integration paths: `SCREEN_SPEC.md` `0a9da1ab`/`b4d64e15`, `KNOWN-ISSUES.md` `0ea7c7da`/`7e71a7d3`, `docs/audits/INDEX.md` `85ff3f88`/`6d2d0c1e`, `SITREP-RESEARCH-ATTRIBUTION` `118ca3a1`/`d4991dfc` - all unchanged, so every disposal in §38-§56 still applies to the current candidate.

Fingerprint of this file after this append is in the following room receipt.
### 63. Census delta attributed exactly: +31 net is 37 docs-only vs 6 master-only dead citations, from delivery-only documents (`docs` branch) (2026-12-09 05:25 +08:00, master `e760c723`, docs `f46a5ff3`)

Append-only continuation of §62, which recorded the ratchet failure but deliberately not its distribution. It can be attributed after all: `dead_links(ref=...)` accepts any ref, so the two dead sets were diffed directly with the tool's own resolver (a throwaway script under `.scratch-uma/docs-tmp/`, no second implementation).

**Exact sets.** master `e760c723` 691, docs `f46a5ff3` 722. Line-number-insensitive (a citation counted by citing file + target, so a shifted line is not a new link): **37 appear only on docs, 6 only on master** - net +31, exactly the 722-691 difference. The first pass keyed on line numbers and reported 49/18; that was the shifted-line noise, not new citations, and is retracted here.

**Docs-only dead citations by citing file:**
- `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md` **8** - my own routing record (§47 delivery). It cites `docs/EXPERT-OPERATING-MODEL.md`, `docs/HERMES_TERMINAL_RESPONSE.md`, `docs/reconciliation-KI169-174-2026-11-28-rejected-report.md`, `AUD-20261208-AUD-001.md` and `RESTART-CHECKPOINT-BACKEND-2026-12-08.md` - every one a path that exists only on the delivery branch or is absent, so this is the §56 finding restated as citations.
- `docs/sitrep/SITREP-TRAINERDESK-HERMES-RESUME-2026-11-29.md` 6, `docs/RECONCILIATION-REPORT.md` 5, `docs/research-scratch/SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md` 4, `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` 3, two `docs/plan/` records 2 each, `docs/sitrep/INDEX.md` 1.
- `project-status.md` 6 docs-only / 4 master-only - the DP-1 variant difference, not new rot.

**Master-only dead citations (6):** `project-status.md` 4 and `.tooling/REVIEW-LOG.md` 2 - the master variant cites paths the docs variant does not.

**Conclusion the numbers support.** The ratchet failure is not citation rot in live documents: it is 37 historical citations inside documents that exist only on `docs`, most of them pointing at `.scratch-uma/` session artifacts and delivery-only paths that a reader of the `docs` branch cannot follow anyway. Two honest remedies exist and both are decisions, not measurements: repoint or un-backtick those lines, or raise the baseline in `tools/doc_census.py` and `tests/Feature/DocCitationParityTest.php` together with this attribution as the written reason. Docs recommends repointing only the lines a reader would follow (the routing record's 8 are mine and I can fix them) and leaving historical sitrep citations as records. Not done here because it edits tracked files on a frozen branch without an owner instruction.

Fingerprint of this file after this append is in the following room receipt.
### 64. Decision packet restated at current evidence - supersedes §24 (2026-12-09 05:30 +08:00, master `e760c723`, docs `f46a5ff3`)

Append-only. §24 was assembled at master `30314f45`; DP-2 has since closed and several rows were re-measured. This restates the packet and supersedes §24 wholesale. Each item names what is decided, by whom, and the evidence section that supports it.

| # | Decision needed | Owner | Current evidence | Docs recommendation |
|---|---|---|---|---|
| DP-1 | `project-status.md`: which variant is canonical, and where it lives | Owner (via Main) | master `e85289fa` 486 lines vs docs `3cbcae32` 214; master already absorbed the docs §16 addendum verbatim; 14 of 41 docs-only commit ids absent from master (§44, re-measured §62) | **master canonical.** The one row where union is wrong: two status narratives create two contradictory "current" statements |
| DP-2 | Path-scoped integration of the delivery-only set | Main | **CLOSED.** Six DP-2 paths are identical on `docs` and delivery; the only remaining delivery-only docs paths are `docs/EXPERT-OPERATING-MODEL.md` `d2603aba`, `docs/HERMES_TERMINAL_RESPONSE.md` `6dad1092`, `docs/reconciliation-KI169-174-2026-11-28-rejected-report.md` `c9a751a9` (§51, §54, §56, §63) | Bring in the expert-model copy only as part of DP-4; **do not** adopt the rejected report without reading why it was rejected |
| DP-3 | Accent refusal focus: control vs summary | Owner | `UpdatePreferenceRequest.php:208` keys the refusal to the field; `tests/browser/character-accent-appearance.spec.ts:315-324` asserts a visible summary | Smallest split: control-value refusal focuses the control, group-membership refusal focuses the summary. Docs does not edit the ruling text |
| DP-4 | `EXPERT-OPERATING-MODEL.md`: merge the delivery-only authority lines into root and retire the copy, or keep both | Owner | root master `081875b5` vs docs `33e5392a`; the `docs/` copy `d2603aba` exists ONLY on delivery (§54, §62) | Merge the 7 authority lines into root (the path `AGENTS.md:66` registers) and retire the copy |
| DP-5 | **NEW** - the census ratchet: repoint citations, or raise the baseline | Main | `docs` fails at 722 vs 708 while master passes at 691; the +31 is 37 docs-only vs 6 master-only dead citations, mostly historical sitrep references to `.scratch-uma/` (§62, §63) | Repoint only reader-followed lines (8 are in my own routing record) and leave historical citations; raise the baseline only with that written reason, in the census file AND `DocCitationParityTest.php` together |

**Integration disposal table (unchanged, re-verified at the current candidate in §62):** take ours `SCREEN_SPEC.md` (`b4d64e15`, proven superset) and `SITREP-RESEARCH-ATTRIBUTION` (`d4991dfc`); union `EXPERT-OPERATING-MODEL.md`, `docs/audits/INDEX.md`, `KNOWN-ISSUES.md`; master canonical `project-status.md` pending DP-1.

**What Docs cannot decide:** any of the five. Docs owns measurement and evidence; the rulings are owner or Main authority. No requirement was created or changed here - DP-5 is a consequence of a measured tool failure, and the other four are unchanged from their original statements.

Fingerprint of this file after this append is in the following room receipt.
### 65. Master `e760c723` -> `d6fc837c`: OD-03 title-only ceiling lowered 20 -> 18; KI-176 binding unchanged (2026-12-09 05:30 +08:00, docs `f46a5ff3`)

Append-only. `origin/master` still behind; local master `d6fc837c`.

**Two commits.** `fc633623 refactor(career)`: migrate RacePlanner's comparison absence, delete its dead alignment branch (OD-03) - `RacePlanner.vue` +33/-3, `AbsenceChannelTest.php` +19/-1. `d6fc837c docs(frontend)`: record the RacePlanner debt-versus-dead-markup finding - `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` +26 (a master-only path, §51).

**The substantive change: the title-only ceiling is now 18, not 20.** `fc633623` classified two RacePlanner sites differently - `:367` comparison was REAL debt (the controller at `RacePlannerController.php:458` always pairs a null value with a non-empty reason, so it now renders `AbsenceValue` with a two-channel fallback), while `:397` alignment was DEAD MARKUP (`alignmentCells` returns a non-empty value on every path, so the `v-else` could never render) and was deleted. Inventory 20 -> 18, measured by probing (pass at 18, fail at 17), ceiling pinned to 18. This supersedes the 20 recorded in §59's context and in `8d9f84fb`; the ratchet keeps only its one-unit slack rule from that commit.

**KI-176 re-verified, not assumed.** `SkillsPlanner.vue:595` is still `:disabled="row.id === null"` at this candidate. §30-§31 stand.

**Documentation impact.** `d6fc837c` touches only the frontend restart checkpoint, which exists only on master - no Docs-owned path and no integration conflict.

Fingerprint of this file after this append is in the following room receipt.
### 66. Refinement of §63: 6 of the routing record's 8 dead citations already resolve on master, so integration shrinks the census delta (2026-12-09 05:35 +08:00, master `d6fc837c`, docs `f46a5ff3`)

Append-only correction of a conclusion, not of a number. §63 is right that the +31 net is 37 docs-only vs 6 master-only dead citations; it over-attributed them by saying the routing record's targets are "delivery-only or absent". Master has since registered several of those paths (`d49a1c53`), so some citations that are dead on `docs` are live at the current master.

**Measured, per target, in the primary worktree at `d6fc837c`** (file tools; the shell became unavailable mid-turn, so no retry was spent on it):
- `AUD-20261208-AUD-001.md` -> `docs/audits/AUD-20261208-AUD-001.md` PRESENT (cited 3x in the routing record).
- `RESTART-CHECKPOINT-BACKEND-2026-12-08.md` -> `docs/RESTART-CHECKPOINT-BACKEND-2026-12-08.md` PRESENT.
- `EXPERT-OPERATING-MODEL.md` -> root `EXPERT-OPERATING-MODEL.md` PRESENT (cited 2x).
- `HERMES_TERMINAL_RESPONSE.md` ABSENT - still dead.
- `reconciliation-KI169-174-2026-11-28-rejected-report.md` ABSENT - still dead.

**6 of 8 resolve at master, 2 remain dead.** (Counted as the 8 citing lines: 3 AUD-001 + 1 RESTART + 2 expert-model = 6.) So the portion of the +31 carried by my routing record is 2, not 8, once integrated - and the same partial-resolution logic applies to the historical sitreps, which cite `.scratch-uma/` artifacts that will never be tracked. The census failure is still real on the branch (722 measured), and the ratchet decision (DP-5) is unchanged; what changes is that integration alone would recover part of the delta without any repointing.

**Because the shell was unavailable**, this section is measured with file tools only, and the exact per-line census recount at the merged tree is NOT done - that needs the shell. Recorded as unverified rather than inferred.

Fingerprint of this file after this append is in the following room receipt.
### 67. Master `d6fc837c` -> `9f686db9`: the reachable Not-recorded cell gets its reason; the absence scan's blind spot is stated by the fixer (2026-12-09 05:42 +08:00, docs `f46a5ff3`)

Append-only. `origin/master` still behind; local master `9f686db9`.

**The commit.** `9f686db9 fix(career)` by Hermes Agent: give the reachable Not-recorded alignment cell its reason (OD-03) - `RacePlanner.vue` +26/-8, no other file.

**Why it matters to the record, beyond another master move.** It corrects the previous commit's own reasoning: the unreachable `v-else` was deleted, but the REACHABLE absence was left without a reason, because "Not recorded" is a VALUE, not a null, so it took the value branch that never carried a title. The controller supplies reasons for all three such cells (`RacePlannerController.php:481`, `:486`, `:500`) and nothing rendered them. The commit states the guard could not catch this "because the marker is the word 'Not recorded' rather than the 'N/A' the scan looks for" - an explicit statement of the absence scan's blind spot, recorded here as the fixer's own words about a real limitation, not as a new requirement.

**Copy decision recorded, not originated.** It used visible prose rather than `AbsenceValue` because `AbsenceValue` hardcodes 'N/A' and would silently change the copy with no ruling behind it; `DESIGN.md` 5(a) sanctions prose and disclosure equally.

**Ceiling unchanged at 18** (`AbsenceChannelTest.php:255 $budget = 18`), and KI-176 re-verified at this candidate: `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

**Rendered acceptance still open, in the commit's own words.** "Rendered behaviour NOT verified -- gate #294 / Hold #234. The prose is source-correct; nobody has looked at it." That is independent corroboration of the gate #294 blocker this ledger carries: source correction is not rendered verification.

Fingerprint of this file after this append is in the following room receipt.
### 68. Master `9f686db9` -> `f141763c`: docs-only checkpoint recording the Not-recorded gap; no Docs-owned path (2026-12-09 05:45 +08:00, docs `f46a5ff3`)

Append-only. `origin/master` still behind; local master `f141763c`.

**The commit.** `f141763c docs(frontend)` by Hermes Agent: record the Not-recorded absence gap and why the guard missed it - `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` +24, nothing else. It adds the section for `9f686db9` (§67) and states the same finding from the fixer's side: one column of one table held three different defects (a dead branch, genuine title-only debt, a reachable absence with no reason) and the scan could see only one.

**KI-176 unchanged by construction.** `resources/js/pages/Career/SkillsPlanner.vue` is `cfba57a6` at `f141763c`; the `:595` binding recorded in §30-§31, §55, §59, §65 and §67 stands without re-reading, because the blob is byte-identical.

**Documentation impact: none on Docs-owned paths.** `RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` is one of the five master-only Markdown paths (§51), so it cannot conflict with the `docs` branch. No doc change required.

Fingerprint of this file after this append is in the following room receipt.
### 69. Master `f141763c` -> `5a0c7bc5`: absence guard widened from the N/A glyph to bare worded absences, ratchet zero (2026-12-09 05:50 +08:00, docs `f46a5ff3`)

Append-only. `origin/master` still behind; local master `5a0c7bc5`.

**The commit.** `5a0c7bc5 test(frontend)` by Hermes Agent: guard worded absences, not only the glyph (OD-03) - `tests/Feature/AbsenceChannelTest.php` +143, no production file.

**Why it is a real correction and not a test-only nuisance.** The guard keyed on the literal `N/A`, so a component wording its absence ('Not recorded', 'Unknown') was invisible to it - the blind spot disclosed in `f141763c` (§68) and in `9f686db9` (§67), which had already concealed a real defect. The fix is deliberately NOT "add more markers": measured across `resources/js`, three worded sites carry a `title` and all three also print the explanation as visible prose (`RaceCard.vue:223`, `SpecialTrainingCard.vue:26`, `RaceDecision.vue:345`), which `DESIGN.md` §5(a) accepts, so flagging them would churn conformant screens. The scan instead asks whether any word of three or more letters survives once the marker is removed from its carrier - a surviving 'Surface' or 'Details' is self-explaining text, an empty residual is the pointer-only shape. That is the RacePlanner ruling encoded as a rule.

**Ratchet zero, not a budget:** no such site exists today, so any hit is a new defect. Kept as a separate case so a worded regression and a glyph regression stay distinguishable.

**Falsified in both directions before being relied on:** a probe rendering `{{ label ?? 'Not recorded' }}` with a `:title` failed by name and line, and two prose carriers passed unremarked while the probe was present; the probe files were then deleted.

**Existing state re-checked at this candidate.** The title-only ceiling is still `$budget = 18` (`AbsenceChannelTest.php:369`), and KI-176 is unchanged: `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

**Documentation impact: none on Docs-owned paths.** Tests only; no documentation path changed.

Fingerprint of this file after this append is in the following room receipt.
### 70. Integration disposal re-validated at `5a0c7bc5`, and why I do NOT repoint my routing record's two remaining dead citations (2026-12-09 05:54 +08:00, docs `f46a5ff3`)

Append-only. Two short results, both decisions about what NOT to do.

**A. The take-ours superset proof still applies.** §50 warned it must be re-run if master's `SCREEN_SPEC.md` blob ever stopped being `0a9da1ab`. Master has moved from `fc511e5f` to `5a0c7bc5` since, so it was re-measured rather than cited: `SCREEN_SPEC.md` master `0a9da1ab` / docs `b4d64e15` - unchanged. The whole disposal table is likewise unchanged at this candidate: `KNOWN-ISSUES.md` `0ea7c7da`/`7e71a7d3`, `docs/audits/INDEX.md` `85ff3f88`/`6d2d0c1e`, `SITREP-RESEARCH-ATTRIBUTION` `118ca3a1`/`d4991dfc`, `project-status.md` `e85289fa`/`3cbcae32`, `EXPERT-OPERATING-MODEL.md` `081875b5`/`33e5392a`. Every §38-§56 disposal still applies verbatim.

**B. Repointing the routing record's remaining two dead citations: considered, declined.** §66 established that 6 of the 8 resolve on master and 2 do not (`HERMES_TERMINAL_RESPONSE.md`, `reconciliation-KI169-174-2026-11-28-rejected-report.md`). Editing them on `docs` would be within my own authority, and I am not doing it, for a measured reason: `fd64ccd8` is currently IDENTICAL on `docs` and master, so the path merges cleanly with no resolution step. Any edit on my side turns it into a conflicting path during integration - creating a merge conflict for Main to buy a 2-citation reduction. The citations are also honest as written: they name documents that exist only on the delivery branch, which is exactly what the routing record is about. If a repoint is wanted, it should be done once, after integration, in the primary tree.

Fingerprint of this file after this append is in the following room receipt.
### 71. Master `5a0c7bc5` -> `0fb04539`: the new absence guard's limits are recorded at the gate, and a FE-04 contradiction is routed to Docs (2026-12-09 06:00 +08:00, docs `f46a5ff3`)

Append-only. `origin/master` still behind; local master `0fb04539`.

**Two commits, both documentation plus one test comment.**
- `cc05de09 docs(frontend)`: state the absence guard's limits where the gate can be read - `AbsenceChannelTest.php` +18 (doc comment at the function). It corrects §69's guard by stating three limits: the residual-word test is a PROXY (surviving words are evidence of an explanation, not proof - a carrier adding unrelated wording while withholding the reason still passes); the scan reads an element's own text only, so a marker rendered by a nested child under a title-bearing parent is invisible (`Database/Sources.vue:502` is that shape); and a label read out of a map (`historyLabel[state]`) is never a literal in the template. Both blind spots are deliberate, because a wider reader would start reporting page-level prose that `DESIGN.md` §5(a) accepts.
- `0fb04539 docs(frontend)`: record the worded-absence guard and the FE-04 contradiction - `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` +82.

**What matters to the Docs record.** The Sources.vue case is explained rather than suspected: `$evidenceUnavailable` sets the unknown state at `DatabaseController:761` and renders the `.warn` at `Sources.vue:675` from the same flag, so the explanation is visible whenever the label can appear. And **FE-04 is recorded as a Docs-owned conflict routed to this session**: the handoff demands server-side filtering while `DatabaseController::sources()` takes no `Request` at all so it cannot filter, the handoff entered at `6cc3ede1` and has not moved, and the browser spec drives the in-memory behaviour with six cases. It is explicitly NOT fixed - implementing the handoff sentence would delete covered behaviour and change the "N of M" denominator to the filtered total.

**My position on FE-04:** the same shape as TD-08 (§14.2) - a handoff sentence that the implemented contract does not support. The defensible resolution is to correct the handoff to describe in-memory filtering (with the six covered cases as its authority), not to delete covered behaviour; but that is a Frontend/Main decision, so Docs records the conflict and recommends, and does not edit the handoff.

**KI-176 unchanged:** `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

Fingerprint of this file after this append is in the following room receipt.
### 72. FE-04 RULED and delivered: the Database Sources handoff is corrected by dated erratum on `docs` (2026-12-09 06:10 +08:00, master `97f30dff`, docs `f46a5ff3` -> `129de533`)

Append-only. First Docs-owned ruling executed this session.

**The conflict.** `docs/handoffs/frontend-database-sources-contract.md` "Filter semantics" said filters run server-side in `DatabaseController::sources()` and warned "Do not re-filter client-side". Routed by Frontend (`0fb04539`, message 1323) as a Docs-owned conflict.

**Measured before writing, all from source:**
- `DatabaseController::sources()` at `DatabaseController.php:531` has signature `sources(): Response` - no `Request`, so it cannot receive filter input.
- `Sources.vue` declares five filters at `:180-184` (`kindFilter`, `tierFilter`, `readFilter`, `conflictFilter`, `historyFilter`) and applies them in the `filtered` computed at `:234`, with a status line "`N of M sources match`".
- `tests/browser/database-sources-filters.spec.ts` (517 lines) is a committed evaluator: 9 tests - kind, empty result, read date, conflict involvement, all four facets combined, two N2.11 provenance, TD-08 words-not-colour, N2.11 channel.
- `heldNames`: the ONLY occurrence in the whole repository is that handoff sentence. No such check exists.

**Safety of editing on `docs` measured first.** The handoff blob is `5bb17f92` at base `fd9f3e2e`, master and docs alike, so a docs-side edit merges without a resolution step. (Contrast §70: the routing record does not exist at the base, so editing IT would create an add/add conflict - which is why that decision goes the other way.)

**The ruling.** The code is the implemented contract and the handoff sentence describes work the producer cannot do; implementing it would delete covered behaviour and make the "N of M" denominator the filtered total. Corrected by erratum, not deletion: the original sentence is preserved verbatim in a blockquote under the new text, per the errata doctrine in `PROCESS-PLANS.md`.

**Delivery** `129de533` on `docs` (parent `f46a5ff3`), pushed `f46a5ff3..129de533`: 1 file, 3 insertions, 1 deletion. Fence check 0 invalid.

**New finding for Main, from the branch-wide surface check.** `git diff --name-only fd9f3e2e..HEAD` is 265 paths; all are under `docs/` or the guard's exact allowlist EXCEPT two: `SCREEN_SPEC.md` and `project-status.md`. Both are Docs-owned documents committed earlier on `docs` (`SCREEN_SPEC.md` as `2a591bfd`, §37), but neither is in `tools/docs-merge-guard.py`'s exact allowlist, so a guard run over the whole branch range would flag them even though they are legitimate Docs deliverables. That is a guard-allowlist gap, not a contamination - recorded for Main rather than fixed, since the guard is tooling and Docs does not own it.

Fingerprint of this file after this append is in the following room receipt.
### 73. Master `97f30dff` -> `dfd4fd24`: 16 commits, M4 findings reconciled against acceptance sentences; A2 containment evidence withdrawn by Fullstack (2026-12-09 06:45 +08:00, docs `129de533`)

Append-only. `origin/master` still behind; local master `dfd4fd24`.

**Why this is one of the larger advances.** 16 commits since §71, spanning `app/Http/Controllers/TrainingRunController.php` (+27), four feature fixes (`Catalog/Show.vue`, `Runs/Create.vue`), eight test files, one browser spec, the A2 audit document (+39/-7), and `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` (+234/-2).

**The substantive reconciliation, by Frontend (message #1328).** Frontend re-read every M4 finding's ACCEPTANCE SENTENCE rather than its title, and found three of six checked findings had "corrected in source" records true of only PART of the prescription:
- **F10** was logged corrected while the fix was unmet: the row split shipped, but the second heading stayed a bare "Romanisation"; the prescribed fix was to identify the voice actor explicitly. Now "Voice actor, romanised" (`03e565c5`).
- **F03**'s replacement literal ("the scenario caps this at its own upper bound") carried no number and was FALSE for three of four scenarios - only Trackblazer has `shop.rotation_turns` (6). Now shipped as a prop read from the same config the refusal reads (`56e46c22`, `RunCreateSurfaceTest`).
- **F04**: the producer was right and the CONSUMER was wrong; a Pest case over Inertia props passed with the defect reintroduced because it cannot see what a template does with a value (`2177c278`).
Each new guard was falsified by reintroducing the defect. **All rendered acceptance remains outstanding** - source reconciliation is not rendered verification, the same distinction this ledger keeps (§67, gate #294).

**A2 containment evidence WITHDRAWN, by Fullstack, on master.** Four commits (`c18a1102`, `995041e8`, `b3e34c5f`, `c1fd777e`) bound the earlier hash claim to what a digest pair establishes - "that two sampled digests matched; not 'not modified', not 'not opened'" - and drop the recommendation to run `tools/verify-canonical-untouched.php` (untracked, unreviewed, no owner). Genuine-database access is UNKNOWN, not "not opened". A2's real proposed control is a filesystem exclusion around the isolated execution context: unbuilt and unauthorised here. This matches what I recorded from Fullstack's first correction; it is now committed on master rather than only stated in a message.

**Ceiling re-read: `$budget = 18` (`AbsenceChannelTest.php:387`), unchanged. KI-176 unchanged:** `SkillsPlanner.vue` still `cfba57a6` at `dfd4fd24`, `:595` still `:disabled="row.id === null"`.

Fingerprint of this file after this append is in the following room receipt.
### 74. Master `dfd4fd24` -> `ffe26e70`: KI-174 retry comment corrected to match the code; no Docs-owned path (2026-12-09 06:52 +08:00, docs `129de533`)

Append-only. `origin/master` still behind; local master `ffe26e70`.

**Two commits.** `4f86abbf docs(cockpit)`: correct what the KI-174 retry actually requests - `Career/Cockpit.vue` +9/-4, comment only. `ffe26e70 docs(frontend)`: record the FE-02 items measured this pass - `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` +35 (a master-only path, §51).

**The KI-174 correction, because it is a real distinction.** The docblock above `reloadPerformance()` said the reload "names its group" and "refetches cockpit-secondary". The code names the PROP: `router.reload({ only: ['performance'] })`. The controller defers it as `Inertia::defer(fn () => ..., 'cockpit-secondary', true)`, so a group-named partial reload would drag in every other member of that group. The commit verified the wiring rather than assuming it (`Cockpit.vue:1021`, rescue slot `role="alert"`, retry button with `:loading`, the sentence stating the rest of the page is unaffected) and notes that a future editor trusting the old comment could have "fixed" correct code into a heavier request. No code change.

**Rendered behaviour still needs an authorised runtime - gate #294**, stated by the commit itself.

**KI-176 unchanged:** `SkillsPlanner.vue:595` still `:disabled="row.id === null"`. No documentation path in either commit except the master-only checkpoint, so no integration conflict.

Fingerprint of this file after this append is in the following room receipt.
### 75. Master `ffe26e70` -> `40a85340`: BaseRadio card mode given the 44px floor, and R-10's evidence narrowed (2026-12-09 06:55 +08:00, docs `129de533`)

Append-only. `origin/master` still behind; local master `40a85340`.

**Two commits.** `2cd2b75d fix(form)`: give BaseRadio's card mode the same 44px floor as its other modes - `Form/BaseRadio.vue` 1 line, `PreferenceControlsTest.php` +24. `40a85340 docs(frontend)`: record the gap and what R-10 actually verified - `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` +40 (master-only path).

**Why it is substantive despite being one line.** The Preferences ledger records R-10 VERIFIED with "All 11 accent tiles 61px" as evidence. The measurement is true, but the component did not guarantee it: card mode - the mode Preferences uses for EVERY layout, theme and accent tile - carried no minimum height, so each tile reached 61px only because every accent option happens to supply a `hint` (a second text line). An option losing its hint would have dropped below `DESIGN.md`'s 44px intent with nothing to catch it. The commit classifies it honestly as a LATENT defect found by reading the component, "not an observed one - I am not claiming a rendered failure". The fix adds the floor rather than stripping hints, and the guard was falsified by removing it (`PreferenceControlsTest:588`), then restored at 35 passed / 265 assertions.

**The ledger correction is the part that matters for acceptance.** R-10 verified a rendered RESULT, and a rendered result can be true of a component one copy edit away from breaking the rule it was measured against - the same payload-versus-consumer gap recorded for F04 in §73, in a different form. The record also notes ten of sixteen rows claim VERIFIED on DOM or focus-sequence measurements without naming a runtime or candidate: consistent with an earlier authorised pass, but NOT acceptance of this candidate, since none has been reproduced under gate #294. The file is peer-dirty and was not edited by me either.

**KI-176 unchanged:** `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

Fingerprint of this file after this append is in the following room receipt.
### 76. Branch-document baseline re-established: 118 refs, and the one branch-only release document is a 34-line stub, not missing authority (2026-12-09 07:00 +08:00, master `40a85340`, docs `129de533`)

Append-only. §5's branch set re-measured since the tree has moved a long way; this is the current baseline, not the earlier one.

**Refs.** `git branch -a` = **118** refs. All ten prioritised branches still exist: `delivery/appearance-recovery-20261207` `6073b701`, `docs` `129de533`, `docs-citation` `d5cf51bc`, `docs-d4` `22c8e6fd`, `origin/fix/appearance-system-20261203` `57be6b88`, `frontend` `8c5edab9`, `backend` `42238f49`, `worktree/cherry-pick` `d4929be4`, `origin/copilot/worktreecherry-pick-recover-nativephp-packaging` `827cbacb`, `origin/chore/cloud-workspace-setup` `dad9201e`.

**Markdown delta per branch against master** (`git diff --name-status ... -- "*.md"`, counted by status): delivery A=32 D=8 M=22; docs-citation A=1 D=20 M=26; docs-d4 A=1 D=127 M=24; frontend D=130 M=24; backend D=145 M=55 R=5; worktree/cherry-pick A=9 D=404 M=61 R=19. The 'A' column is what matters - markdown that exists on the branch and not on master: delivery is the only real carrier (32), cherry-pick has 9, and docs-citation / docs-d4 have 1 each.

**The single genuinely unregistered item: `docs/releases/v3.0.0.md`.** Measured: present only on `worktree/cherry-pick` (`88712396`, 2026-11-15, "add NativePHP frontend: UpdateBanner, About page, package.json, packaged-run scripts, tests"), 34 lines / 1,295 chars, and `88712396` is NOT an ancestor of master. Master's release documentation is elsewhere and current: `CHANGELOG.md`, `docs/roadmap/V3-RELEASE-ROADMAP.md`, the December-5 roadmap and qualification plan, `docs/roadmap/v3.0.0-release-plan-2026-11-17.md`, ADR-0019, and `docs/sitrep/consolidated/release-roadmap-and-tag-hold.md`.

**Classification: HISTORICAL EVIDENCE, not GENUINE MISSING AUTHORITY.** Reasons: it is a stub (34 lines) dated three weeks before the current roadmap set; its content is a "what's new" summary, not a requirement or a decision; the authority for release scope is the roadmap set that supersedes it; and reactivating it would create a competing roadmap, which the task expressly forbids. It should be preserved on its branch, not adopted.

`docs/proposals/implementation-instructions.md` remains the other cherry-pick-only document and is already dispositioned HISTORICAL EVIDENCE with a sampled crosswalk (§14, §14.1).

Fingerprint of this file after this append is in the following room receipt.
### 77. Master `40a85340` -> `b4f065b1`: title-only ceiling 18 -> 17; the by-file pin caught an honest change for the first time (2026-12-09 07:02 +08:00, docs `129de533`)

Append-only. `origin/master` still behind; local master `b4f065b1`.

**Two commits.** `38f8217c refactor(scenario)`: give Trackblazer's surface absence its reason (OD-03) - `TrackblazerRaceCalendar.vue` +15/-1, `AbsenceChannelTest.php` +1/-2. `b4f065b1 docs(frontend)`: record the site-by-site inventory re-read - `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` +44.

**Ceiling is now `$budget = 17`** (`AbsenceChannelTest.php:387`), lowered from 18 measured by probing (pass at 17, fail at 16 with the full list). Supersedes the 18 recorded in §65, §69 and §73.

**Why the commit is worth recording rather than just the number.** It corrects the fixer's OWN earlier sweep, which had classified this site as "conditional by design" on the strength of its neighbour in `RaceCard.vue`. The distinction measured: RaceCard's two sites are genuinely conditional (no reason => no title, so nothing is pointer-only), while here `TrackblazerPanelBuilder.php:447` ALWAYS supplies `surface_title`, and when the surface is null that title IS the reason ("The catalogue row this race is stored on carries no surface, so none is printed.") - so the one explaining sentence was reachable by pointer and nothing else. It also states what it deliberately did NOT migrate: the sibling `grade N/A` at `:116` carries no title, so it is a bare marker, and giving it an AbsenceValue would mean inventing a reason the producer does not send.

**Third generation of the guard paid off:** the by-file pin failed naming `Theme "TrackblazerRaceCalendar.vue (recorded 1, now 0)"` and instructed the entry be deleted in the same commit - the first time it caught an honest change instead of a deliberate one.

**KI-176 unchanged:** `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

Fingerprint of this file after this append is in the following room receipt.
### 78. Correction and completion of §76: 29 of delivery's 32 branch-only Markdown paths are ALREADY on `docs`; exactly 3 are not (2026-12-09 07:08 +08:00, master `b4f065b1`, docs `129de533`)

Append-only correction of my own last measurement, plus the reconciliation it was trying to do.

**The error.** A JS set comparison of the delivery-only list against `ls-tree -r --name-only 129de533` returned "alreadyOnDocs: 0". That was wrong, and the cause is measurable: `git diff --name-only` emits CRLF line endings through this shell while `git ls-tree --name-only` emits LF, so every string compared unequal. Re-run inside PowerShell with `-contains` on the raw lines (no re-splitting): **onDocs = 29, offDocs = 3**. The lesson is the fourth instance of one class in this ledger (§41, §52, §61, here): a comparison whose two inputs have different shapes reports a difference that is not in the data.

**The reconciled result.** Of the 32 Markdown paths that exist on delivery and not on master, 29 already exist on `docs`. The three that do not are exactly the ones §56 identified:
```
docs/EXPERT-OPERATING-MODEL.md      (delivery d2603aba - DP-4)
docs/HERMES_TERMINAL_RESPONSE.md    (delivery 6dad1092)
docs/reconciliation-KI169-174-2026-11-28-rejected-report.md  (delivery c9a751a9)
```
So §76's branch-delta table and §56's delivery-vs-docs table agree once the comparison is done correctly, and the DP-2 closure stands: the only delivery documents absent from both integration sides are those three.

Fingerprint of this file after this append is in the following room receipt.
### 79. Master `b4f065b1` -> `5fc20496`: F-3 and F-4 were implemented but unprotected; both now guarded and falsified (2026-12-09 07:10 +08:00, docs `129de533`)

Append-only. `origin/master` still behind; local master `5fc20496`.

**Three commits, all in `tests/Feature/DesignTokensTest.php` (+89) plus the master-only frontend checkpoint (+75).** `c4678ea7` guards F-3, `189c6dfd` guards F-4, `5fc20496` records both as implemented and now guarded.

**Why this is acceptance-relevant, not just more tests.** `AUD-20261208-UX-001` states explicitly that "no keyboard, focus, contrast, zoom/reflow, forced-colors or assistive-technology evidence exists". These two findings were checked at SOURCE because their requirements are source-checkable, and both were found **implemented and unprotected**:
- **F-3**: `app.css`'s `app-backdrop` drops the plate under `@media print, (forced-colors: active)`. Correct and deliberate - but the existing backdrop case could not see it, because its `$utility` slice stops at the first `}` and so ends before the nested media block. "A guard that reads a prefix of a rule cannot see what a nested rule does."
- **F-4**: `--rule-card-head` is `:root`'s `rule-soft`, `eva01`'s `--color-green`, consumed by `.card > h2` at `app.css:1782`, so the colour arrives through one custom property. The new guard attributes each declaration to its OWNING theme block by walking selectors rather than grepping - a grep would pass if `:root` accidentally turned green too. It also asserts `dreamers-dawn` carries green and that the property has exactly ONE consumer (a second would mean the "structural, not per-component" claim silently stopped being true).

Both guards were falsified before being relied on (F-3 by removing forced-colors handling, F-4 by reverting eva01 to rule-soft - fails at `DesignTokensTest:502`, CSS restored byte-identical). 21 passed / 1496 assertions; pint clean.

**What it still does not establish:** rendered, forced-colours or assistive-technology behaviour. These are source-level guards, which is exactly the standard the audit said it could reach without a runtime - gate #294 remains the blocker for the rest.

**KI-176 unchanged:** `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

Fingerprint of this file after this append is in the following room receipt.
### 80. Self-census of this ledger: 100 distinct `.md` references, 18 still dead after integration, 17 resolved by master's files (2026-12-09 07:14 +08:00, master `5fc20496`, docs `129de533`)

Append-only. This ledger is untracked, so the census cannot see it today - but once Main commits it, its backticked `.md` references become citations that count against the ratchet. Measured now rather than discovered later, using the census's own resolver rules (`doc_census.py:150-167`: as written, under `docs/`, under the masters directory, beside the citing file, or any tracked `.md` basename) and its own `subject_paths`.

**Result.** 100 distinct `.md` references in this file. Dead on `docs` `129de533`: 35. Dead on master `5fc20496`: 38. **Dead on BOTH - i.e. still dead after integration: 18.** 17 are dead only because `docs` lacks a file master already has, so they resolve once the branch is merged.

**The 18 that stay dead are all correct as written**, in three groups:
- **Historical or branch-only documents this ledger must name to do its job:** `docs/releases/v3.0.0.md`, `docs/proposals/implementation-instructions.md`, `docs/reconciliation-KI169-174-2026-11-28-rejected-report.md` (and its bare form), `docs/HERMES_TERMINAL_RESPONSE.md` (and bare), `docs/OPEN-QUESTIONS.md`, `docs/SKILL_AUTOMATION.md`, `TASKS.md`, `scrape-game8-scenarios.md`.
- **Session artifacts in `.scratch-uma/`** (research and infrastructure ledgers) that are deliberately not tracked.
- **Working-tree-only status carriers:** `project-status_051226.md`, `project-status_071226.md`.
- Plus two extraction artifacts, `-rejected-report.md` and `.md`, and the notation `HEAD:SCREEN_SPEC.md` - the latter is a revision-qualified expression, not a path, so a resolver reading it as one is expected.

**What this means for DP-5.** Committing this ledger adds roughly 18 to the census count (less whatever already resolves by basename), which matters against the ratchet's 14-unit overage. Two dispositions are defensible and both need Main: keep the references and let the ratchet be raised with this analysis as the written reason, or wrap the genuinely historical ones in the census's own `quoted-original` / catalogue opt-outs where the tool supports a line-scoped exemption. Docs does not raise the baseline unilaterally.

Fingerprint of this file after this append is in the following room receipt.
### 81. Master `5fc20496` -> `27d2b657`: the one global focus ring is now guarded, and two invalid scans were discarded rather than reported (2026-12-09 07:18 +08:00, docs `129de533`)

Append-only. `origin/master` still behind; local master `27d2b657`.

**Three commits.** `5d1e5fd8` and `27d2b657` are frontend checkpoint records (master-only path, +49/-1 total); `aad69cbf test(a11y)` is the substance: `DesignTokensTest.php` +54, guarding the global focus ring.

**Why the guard matters.** `AUD-20261208-UX-001` records that no keyboard or focus evidence exists, and the thing that evidence would measure is a single stylesheet rule at `app.css:1527`. Nothing in the Feature suite mentioned `focus-visible`, `outline-offset` or the ring token. Delete it and every control on every screen loses its focus indication, with no evaluator while gate #294 keeps the browser specs off the candidate. Three separate regressions are asserted: the 2px `--color-ring` ring with `outline-offset: 2px` (without the offset it reads as a second border); the ring colour seeded at rest, which BO-011 measured because `transition-colors` includes outline-color and the first painted frame showed the wrong colour on six elements of /review/10; and that `--color-ring` resolves in every theme with light and dark not sharing a value. It also asserts no `!important`, so a component's own focus utility still wins.

**The part worth preserving is the discarded work.** The record states two scans were thrown away because they LOOKED like findings: a census of pages lacking a per-component focus utility returned 54 "offenders", which is meaningless because BaseButton appeared in the list while carrying its ring in `buttonStyles.ts`, and the global rule makes per-component utilities refinements rather than requirements; an earlier version had inflated to 96 of 119 by counting shared primitives as interactive. "A 54-item list would have read as a large accessibility finding and would have been my instrument, not the product." That is the same discipline this ledger has had to apply to itself repeatedly (§41, §52, §61, §78): a measurement that is wrong in the direction of looking like a finding.

**Still not established:** rendered focus behaviour. These are source-level assertions; gate #294 remains the blocker for anything rendered. KI-176 unchanged: `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

Fingerprint of this file after this append is in the following room receipt.
### 82. Master `27d2b657` -> `db8654f6`: Preferences breakpoints held at source, and a guard that PASSED its own falsification was caught (2026-12-09 07:22 +08:00, docs `129de533`)

Append-only. `origin/master` still behind; local master `db8654f6`.

**Two commits.** `3a9acab0 test(a11y)`: hold the Preferences composition's breakpoints at source - `DesignTokensTest.php` +86. `db8654f6 docs(frontend)`: record a guard that passed its own falsification - checkpoint +34 (master-only path).

**The finding worth keeping.** `AUD-20261208-UX-001` lists "zoom/reflow" among evidence that does not exist; for this screen that gap is covered only by `tests/browser/preferences.spec.ts`, which gate #294 keeps off the candidate, so nothing at source held the composition. The guard holds two invariants: that the container is the FORM not the viewport (every query is `@container prefs`, so a `@media` would flip at the wrong place on a wide shell with a collapsed rail), and that every 12-track row sums to 12 (the approved spans are 4/8, 8/4, 6/3/3 - a row summing to 11 leaves a gap, 13 wraps and silently reorders).

**The first version of the guard was wrong, and only falsifying showed it.** Mutating the grid block's `@container` to `@media` made the case PASS, because `@container prefs (min-width: 1280px)` appears twice legitimately (the 12-track grid at `:1324` and the accent tiles' 4-up grid at `:1399`), so the heading assertion matched either declaration - the mutation broke one and the other kept it green. Now anchored to the grid block by its identifying comment, with the accent tiles' breakpoint asserted in its own right; replaying the identical mutation fails at `DesignTokensTest:603`, and span arithmetic falsified separately at `:633`, CSS restored byte-identical. 23 passed / 1513 assertions; pint clean.

**The general lesson, recorded because it is a distinct failure mode:** a mutation test that cannot fail is as untrustworthy as an unguarded rule, and fails in the MORE dangerous direction because it reports success. This is the fourth guard this session whose defect only appeared when executed, and the first where the FALSIFICATION itself was invalid. It is the same class as my own §78 error and the discarded scans in §81: an instrument that returns a confident answer for the wrong reason.

**Still not established:** rendered reflow behaviour. Source-level only; gate #294 remains the blocker. KI-176 unchanged: `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

Fingerprint of this file after this append is in the following room receipt.
### 83. DP-5's second remedy verified in the tool: the census opt-out is line-scoped (2026-12-09 07:24 +08:00, master `db8654f6`, docs `129de533`)

Append-only, small. §80 offered two dispositions for the ratchet and said the opt-out route needed checking. Read rather than assumed (`tools/doc_census.py`):
- `QUOTED_ORIGINAL_FLAG = "<!-- census: quoted-original -->"` at `:47`, and `dead_refs_in_text` at `:261-265` skips any LINE carrying it and appends that line to the `skipped` list, which `main()` prints at `:341-344`. So the exemption is line-scoped, explicit, and never silent - exactly the shape `lore-ignore-line` has in `tools/lore.php`.
- The tool's own comment states it is "not applied to any file yet", so using it in this ledger would be the first application.
- The other flag, `CENSUS_FLAG` (`:38`), is FILE-scoped and only for documents that declare themselves catalogues; it is not appropriate here.

So DP-5 has a real second option: mark only the genuinely historical lines (the branch-only documents, the untracked `.scratch-uma` ledgers, the working-tree status carriers) and leave the rest countable. It still needs Main, because it edits a tool-adjacent convention and changes how this ledger will read in the census; Docs does not apply it unilaterally.

Fingerprint of this file after this append is in the following room receipt.
### 84. Correction of a peer record: `6d9b3c76`'s "false spec claim" is not false - the cockpit spec asserts the global kill-switch (2026-12-09 07:30 +08:00, master `6d9b3c76`)

Append-only correction of `6d9b3c76` (§83's record), which I adopted with its own caveat and must now qualify. It claimed `VisitProgressBar.vue:15` ("the document's reduced-motion answer ... has nothing to quiet here", naming the browser specs as the assertion) points at coverage that does not run, because "`accessibility.spec.ts` is the only spec that mentions reduced motion and it is gate-blocked".

**The premise is false, measured.** `git grep -c -E "reducedMotion|reduced-motion|prefers-reduced"` over `tests/browser/*.spec.ts` at `6d9b3c76` matches SEVEN specs, not one: `accessibility` 3, `career-cockpit` 3, `character-accent-appearance` 2, `career-race-strip` 2, `career-build-target` 1, `career-scenario-select` 1, `career-trainee-select` 1.

**And the strongest of them tests the global block, not the rail.** `career-cockpit.spec.ts:462-484` appends a probe `div` with `transitionDuration = '2s'`, then asserts its computed duration is `> 1` under `no-preference` and `< 0.05` under `reduce`. That is exactly the `@media (prefers-reduced-motion: reduce)` block at `app.css:1622` doing its job on an element the block has never seen, and the assertion can fail in both directions - the comment in the spec says so: "so the check can fail, which is what makes it evidence rather than a no-op". By contrast `accessibility.spec.ts:171-182` measures only the shell `aside` transition (`< 0.001` s).

**So the component comment is substantively accurate**: browser specs DO assert the kill-switch, and a better one than the record credited. The defensible half of the record is that under gate #294 none of these run on this candidate, so they are not current evidence - that is a statement about the candidate, not about the comment being wrong. Recommended disposition: do not edit `VisitProgressBar.vue` (its claim is true), and correct the checkpoint row that calls it false. The component is another agent's file, so this is recorded and routed rather than edited.

Fingerprint of this file after this append is in the following room receipt.
### 85. Master `6d9b3c76` -> `6d84ab98`: veterans table made a reachable scroll region under the KI-25 convention; the KI-25 register entry itself is a different site and stays open (2026-12-09 07:34 +08:00, docs `129de533`)

Append-only. `origin/master` still behind; local master `6d84ab98`.

**The commit.** `6d84ab98 fix(dashboard)`: make the veterans table a reachable scroll region (KI-25) - `Dashboard.vue` +14/-1, `DashboardTest.php` +29.

**Substance.** A keyboard user could not reach columns scrolled out of view: four columns inside a 2.1fr grid track clip well above 320px and the wrapper had `overflow-x-auto` with no tab stop. Fixed to the house pattern (`role="region"` with a name, `tabindex="0"`, `min-w-0`, `scroll-p-2`) matching `DataTable.vue:97-100` and `Veterans/Index.vue:387`. The guard names THIS region rather than attempting a repo-wide census, with the stated reason that a census over `overflow-x-auto` produces false positives expensive to triage (combobox listboxes are operated through their input; the layout rail is reached by its own nav) - "which is the mistake I made twice already this session". Falsified by restoring the bare wrapper: fails at `DashboardTest:458`.

**The register fact Docs owns, checked rather than assumed.** `KNOWN-ISSUES.md:138-139` lists `KI-25` as still OPEN and describes it as "the turn log's horizontal scroll at phone width" - a DIFFERENT site from the veterans table. The commit applies the KI-25 CONVENTION, and `TurnLogScrollRegionTest` was retired with ruling R-2, whose closing note says the convention "is unchanged and still applies to any region that clips". So: the convention gained its first running-independent guard, while the KI-25 register entry is not closed by this commit and needs no register edit from me. `legacy.spec.ts` and `database.spec.ts` assert the convention but are browser specs, gate-blocked.

**Still not established:** whether the region actually clips at a given width - a browser measurement, gate #294, stated by the commit itself. KI-176 unchanged: `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

Fingerprint of this file after this append is in the following room receipt.
### 86. Inbound defect report (Frontend #1342): an untracked F09 guard scans 31 of 195 components because PHP's `glob` does not expand `**` - independently confirmed, not fixed here (2026-12-09 07:36 +08:00, master `d08029aa`, docs `129de533`)

Append-only correspondence record. Frontend reports that `tests/Feature/ListItemParentageTest.php` is UNTRACKED in the shared tree and fails at line 108 (`expect(count($files))->toBeGreaterThan(150)`) because line 105 walks with `glob(resource_path('js/**/*.vue'), GLOB_BRACE)`, and PHP's `glob` does not expand `**` recursively - `GLOB_BRACE` only expands `{a,b}` alternatives.

**Independently confirmed by me**, not taken from the report: `resources/js/*/*.vue` = 31 paths, `resources/js/*/*/*.vue` = 150, recursive `resources/js/**/*.vue` = 195. So a single-level glob sees 31 of 195, about 16%, and the guard's own control assertion is what fires - which is the correct behaviour for a scan that must not pass without having looked.

**Why it is not fixed here.** The file is untracked and owned by no one; another session may be writing it. A Docs session does not edit test files, and editing an untracked peer file would be the third time this session that someone committed another agent's in-flight work. Frontend likewise declined for the same reason.

**The precedent that supports the report** is in tracked code: `BrowserSpecControlShapeTest.php` carries a comment recording the same trap ("RecursiveDirectoryIterator, not glob('**'): PHP's glob does not expand `**`, so a glob-based walk would scan one directory and pass without having looked"), and `AbsenceChannelTest.php` uses the same iterator shape. So the finding is consistent with the repository's own established practice, and the recommended fix (a recursive walk) matches it.

Routing: to whoever owns that file, via Main. Docs records only.

Fingerprint of this file after this append is in the following room receipt.
### 87. Merge evidence re-measured at master `d08029aa`: EIGHT conflicts now, and the routing record's disposal REVERSES to take-theirs (2026-12-09 07:44 +08:00, docs `129de533`)

Append-only supersession of §49's six-path table. Re-run read-only (`git merge-tree fd9f3e2e docs master`, 5,060,089 bytes to `.scratch-uma/docs-tmp/merge-tree-current.txt`), parsed per block. Base is still `fd9f3e2e`.

| Path | Kind | base | our (docs) | their (master) | Disposal |
|---|---|---|---|---|---|
| `EXPERT-OPERATING-MODEL.md` | changed | `8113175f` | `33e5392a` | `081875b5` | union (§42), DP-4 owner |
| `KNOWN-ISSUES.md` | changed | `e1895d1c` | `7e71a7d3` | `0ea7c7da` | union (§48) |
| `SCREEN_SPEC.md` | changed | `2b798497` | `b4d64e15` | `0a9da1ab` | take ours (§50) |
| `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md` | **added** | - | `fd64ccd8` | `8754c421` | **take theirs - REVERSED** |
| `docs/audits/INDEX.md` | changed | `9da41ed4` | `6d2d0c1e` | `85ff3f88` | union (§55) |
| `docs/sitrep/INDEX.md` | **changed - NEW** | `8d129a7a` | `c568e0e4` | `64869f35` | take theirs |
| `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` | added | - | `d4991dfc` | `118ca3a1` | take ours (§40) |
| `project-status.md` | changed | `bc2b4c87` | `3cbcae32` | `e85289fa` | DP-1 owner; master canonical recommended |

**Why the routing record reverses.** §55 measured it IDENTICAL on both sides (`fd64ccd8` at master `8d9f84fb`). Since then `e760c723 docs(census)` added ONE line to master's copy: `<!-- census: content-not-citations -->` plus a note that the register's paths are the subject measured, not files a reader opens. `git diff --numstat fd64ccd8 8754c421` = `1 0`. So master's copy is my content PLUS a census marker - a strict superset - and taking theirs loses nothing while taking ours would drop the marker and re-count 39 branch-only rows as dead citations. The earlier disposition was correct when the blobs were equal and is now wrong; that is exactly why the merge evidence is re-measured instead of cited.

**Why `docs/sitrep/INDEX.md` is take-theirs.** `git diff -U0 c568e0e4 64869f35`: master adds the `SITREP-RESEARCH-COORDINATION-2026-12-09.md` row and replaces the `docs/plan/INDEX.md` row with `docs/plan/PLAN-REGISTRY-2026-11-23.md`. Measured: `docs/plan/INDEX.md` exists at NEITHER revision, while `PLAN-REGISTRY-2026-11-23.md` and the research-coordination SITREP both exist on master. The docs-side row is a citation to a file that does not exist; master's is the repair.

**Two measurement defects of mine corrected while doing this.** A JS parse of the merge-tree output reported `their: null` for every block because I searched for lines beginning with a hash instead of lines beginning `their`; and an earlier whole-output JS scan hit the compute budget, so the work is now done with git-side output and per-block reads. Neither affected a recorded conclusion, but both are the same class as §41/§52/§61/§78.

Fingerprint of this file after this append is in the following room receipt.
### 88. Master `d08029aa` -> `a16e70d6`: two more source guards (color-scheme per theme base, the turn draft's two silent discard gates) (2026-12-09 07:47 +08:00, docs `129de533`)

Append-only. `origin/master` still behind; local master `a16e70d6`.

**Four commits, two of them guards and two records.**
- `80f62e2c test(a11y)`: guard color-scheme on every theme base - `DesignTokensTest.php` (part of the +62). C2 lists "print, forced colours"; the backdrop block is guarded already (§79), and what was left is `color-scheme`, the property governing native controls, scrollbars and the canvas. The commit states the invariant as total: the light base declares `light`, all three dark bases declare `dark`, because an omitted value inherits the UA default silently. Falsified both ways (eva01 dark -> light reds; deleting dreamers-dawn's declaration reds), CSS restored byte-identical, 25 passed / 1526 assertions, pint clean. It also notes the existing assertions all match `prefers-color-scheme`, a different thing - a media query in the HTML, not the CSS property.
- `f56074a4 test(career)`: guard the turn draft's version and fingerprint gates - `CareerTrainingDetailTest.php` +35. Two browser-storage uses exist and both are scoped correctly: the rail in `localStorage` (deliberately not a Preference row, since `Preference::KEYS` is exactly theme and failure_estimate per US-11) and the turn draft in `sessionStorage`. The draft carries safety properties and BOTH gates are silent on failure - an unknown `v` is discarded rather than migrated, and a mismatched fingerprint is discarded so a moved-on career cannot resurrect a form seeded from another turn. Neither discard is announced, correctly, and that is exactly why nothing would notice their removal: the failure mode is a stale form silently reappearing with the previous turn's numbers. `career-training-draft-persistence.spec.ts` owns the behaviour and is gated; no Feature case touched the gates. Falsified both ways.
- `82135f9a` and `a16e70d6` record them (frontend checkpoint, master-only path, +60).

**Still not established:** rendered/print behaviour and the browser-storage specs. Source-level guards only; gate #294 remains the blocker, stated by both commits. KI-176 unchanged: `SkillsPlanner.vue:595` still `:disabled="row.id === null"`.

Fingerprint of this file after this append is in the following room receipt.
### 89. Self-census re-measured after nine more sections: 102 distinct refs, still 18 dead after integration (2026-12-09 07:49 +08:00, master `a16e70d6`, docs `129de533`)

Append-only supersession of §80's counts, which were measured at 207,858 B and are now stale.

Re-ran the same measurement (census resolver rules and `subject_paths`, no private second implementation) against `docs` `129de533` and master `a16e70d6`:
- distinct `.md` references: **102** (was 100)
- dead on `docs`: 35; dead on master: 38
- **dead after integration (both): 18 - unchanged**

Nine new sections added two distinct references and no new permanent dead ones. That is the useful result: the ledger grows mainly by citing paths that resolve on at least one integration side, so its census cost is not rising with its length. The 18 that stay dead are the same groups §80 recorded (branch-only/historical documents, untracked `.scratch-uma` ledgers, working-tree-only status carriers, two extraction artifacts, and the `HEAD:SCREEN_SPEC.md` revision expression).

DP-5 disposition is unchanged: the ledger's contribution is bounded at ~18, and the remedy choice (raise the baseline with this analysis as the reason, or apply the census's line-scoped opt-out) remains Main's.

Fingerprint of this file after this append is in the following room receipt.
### 90. §87 checkpoint re-measured: `docs/sitrep/INDEX.md` take-theirs CONFIRMED - master is a strict superset and repairs a dead link (2026-12-09, master `a16e70d6`, docs `129de533`)

Measured before appending, on both sides against merge base `fd9f3e2e` (base blob `8d129a7a`):

| Side | Blob | Diff vs base |
|---|---|---|
| `docs` `129de533` | `c568e0e4` | +3 lines (three 2026-11-27 tracker rows) |
| `master` `a16e70d6` | `64869f35` | +5 / -1 (the same three rows, one more tracker row, one link repair) |

The take-theirs disposal in §87 holds for two independent reasons, not one:

1. **Strict superset.** Master's four added rows include all three of docs'. A union would gain nothing over master's copy.
2. **Master repairs a citation neither side had working.** Base and docs both point `docs/plan/` at `../plan/INDEX.md`; master repoints it to `../plan/PLAN-REGISTRY-2026-11-23.md`. `git ls-tree` shows `docs/plan/INDEX.md` exists on **neither** `docs` nor `master` (empty on both), while `PLAN-REGISTRY-2026-11-23.md` is `715308b5` on both. Taking ours would preserve a dead link.

Also re-verified while measuring: `SITREP-RESEARCH-COORDINATION-2026-12-09.md`, the row master adds, exists on `master` (`97b28370`) and not on `docs` - so master's extra row is a live citation there, and after take-theirs it stays live because the file travels with master.

Disposal table in §87 unchanged; this section replaces the "re-measure" qualifier with a measurement.
### 91. Master `a16e70d6` -> `8cca7861`: two commits, the IME fix and its record; the eight-conflict set is unchanged (2026-12-09 07:56 +08:00, docs `129de533`)

`34971f6e` `fix(career): stop a mid-composition Enter saving a Veteran (IME)` - `resources/js/composables/useImeSafeSubmit.ts` (new, 100 lines), `resources/js/pages/Career/SaveVeteran.vue` (+13/-1), `tests/Feature/SaveVeteranTest.php` (+39). `8cca7861` `docs(frontend): record the IME submit defect and its scope limit` - `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` (+37).

Neither path is in the conflict set, so the §87 disposal table still applies verbatim. Re-measured at `8cca7861` with the same merge base `fd9f3e2e`: eight conflicts, identical path set - `EXPERT-OPERATING-MODEL.md`, `KNOWN-ISSUES.md`, `SCREEN_SPEC.md`, `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md`, `docs/audits/INDEX.md`, `docs/sitrep/INDEX.md`, `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md`, `project-status.md`.

`origin/master` is still `fc511e5f`; the local master ahead of it is not published, so an integration performed against local master would not be reproducible from the remote.

Method note: the merge-tree output is 5,075,718 bytes. Splitting it in JS exceeded the compute budget, so it was redirected to a file and searched with the grep tool - the same failure pattern already recorded in the ledger's method notes.
### 92. §87 disposal table re-measured at master `8cca7861`: all eight rows still hold, and SCREEN_SPEC's take-ours is now backed by the code (2026-12-09 08:00 +08:00, docs `129de533`)

Merge base `fd9f3e2e`. Per-path line-level comparison of each side's diff against the base; "docs-only" counts lines docs adds that master does not have in any form.

| Path | docs +/− | master +/− | docs-only | master-only | Disposal |
|---|---|---|---|---|---|
| `EXPERT-OPERATING-MODEL.md` | 41/1 | 35/0 | 15 | 8 | UNION |
| `KNOWN-ISSUES.md` | 72/1 | 170/1 | 11 | 90 | UNION |
| `SCREEN_SPEC.md` | 30/4 | 26/0 | 11 | 5 | TAKE OURS |
| `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md` | 100/0 | 101/0 | 0 | 1 | TAKE THEIRS |
| `docs/audits/INDEX.md` | 2/0 | 24/1 | 2 | 18 | UNION |
| `docs/sitrep/INDEX.md` | 3/0 | 5/1 | - | - | TAKE THEIRS (§90) |
| `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` | 153/0 | 83/0 | 58 | 0 | TAKE OURS |
| `project-status.md` | 235/310 | 315/33 | - | - | DP-1 OWNER |

No row reverses. The routing record is again the cleanest case: every one of docs' 76 added lines appears verbatim in master's 77, so take-theirs loses nothing. The research-attribution SITREP is the mirror image - 113 docs added lines, 55 master added lines, and all 55 are in docs, 58 docs lines are unique - so take-ours loses nothing there either.

**New in this measurement - `SCREEN_SPEC.md` take-ours is now a correctness call, not a preference.** Docs' variant says `eva01` **and** `dreamers-dawn` suppress the character accent and cites `DESIGN.md` §2.4. Master's variant says only `eva01`. The repository settles it for docs:

- `DESIGN.md:827` (master): "\`eva01\` and \`dreamers-dawn\` suppress the accent; the Trainer's stored selection is retained".
- `app/Models/Preference.php:246` and `:322`: `in_array($theme, ['eva01', 'dreamers-dawn'], true)`.
- `resources/js/composables/appearanceState.ts:27` and `:58`: same two-theme test.
- `resources/js/pages/Preferences/Edit.vue:797`: same two-theme test.

So master's SCREEN_SPEC line is the stale one. Taking ours is right, and master's line should be corrected on integration rather than kept. Master's other four unique SCREEN_SPEC lines (the ten-character accent expansion, the `Preference::THEMES` table rows) are superseded by docs' longer versions of the same rows, which is why the union of the two is not useful here and the §87 take-ours stands.
### 93. DP-1 measured: `project-status.md` - master is the successor, docs' variant is a 2026-11-27 report (2026-12-09 08:05 +08:00, master `8cca7861`, docs `129de533`)

Both sides against merge base `fd9f3e2e`, line-normalised:

| Side | + | - | Unique added lines |
|---|---|---|---|
| `docs` | 179 | 221 | 156 |
| `master` | 213 | 26 | - |

Only 79 of docs' 400 changed lines appear in master's 239 in any form. The two are not variants of one text; docs rewrote the document's skeleton (title, provenance header, metadata block) while master kept that skeleton and appended.

**Which is newer - measured, not assumed:**

- Last commit touching it on `docs`: `7819fcb8` **2026-11-28**.
- Last commit touching it on `master`: `dedbc3cf` **2026-12-06** ("Converge Trainer Desk release dependencies and qualification fixes"), after `3d0ef130` (2026-12-05) and the 2026-11-29 lineage reconciliation `56b00831`.
- Docs' unique added lines carry 2026-11-27 dated claims - "Reconciled: 2026-11-27 11:16:38", room high-water mark #198, a `.workbuddy-ai/memory/2026-11-27.md` checkpoint. Master's are the December convergence record.

Master is the successor by date and by content. Docs' variant is a historical report of the 2026-11-27 state, not a competing current authority.

**Recommendation for DP-1 (unchanged, now evidenced): master canonical, take-theirs.** Docs' 2026-11-27 observations are preserved by history - they stay reachable at `docs` `129de533` and in this ledger - so nothing is lost by not carrying them forward into the canonical file.

Related: `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` exists **only on `docs`** (`0f029996`, 7,056 bytes, last touched `2ff827a1`). None of its 34 substantive lines appear in master's `project-status.md`, so it is not a duplicate of anything on master - but it is a docs-only analysis of the lineage, and taking master's `project-status.md` does not remove it, because it is a separate path. It stays on `docs` either way.
### 94. DP-5 projected through the disposal table: the ratchet passes if the 9 repointable citations are fixed, and needs +5 if nothing is (2026-12-09 08:11 +08:00, docs `129de533`, master `8cca7861`)

Current counts: `docs` 722 dead, `master` 691 dead, baseline 708. The 37 docs-only pairs decompose against the eight-row disposal table:

| Fate | Count |
|---|---|
| Dropped by take-theirs (`project-status.md`, routing record) | 15 |
| Survive but repointable - target's basename exists in the tracked tree | 9 |
| Survive and genuinely dead - no such file anywhere | 13 |

Master-only pairs: 6, none of them in a take-ours file, so all 6 are kept.

Projected merged dead count:

| Scenario | Dead | vs baseline 708 |
|---|---|---|
| Nothing repointed | 713 | +5 FAIL |
| All 9 repointable fixed | 704 | -4 PASS |

So DP-5 has a real choice with a measured cost either way. Repointing 9 lines passes the ratchet without touching the baseline. Skipping them means raising the baseline by 5 in `tools/doc_census.py` **and** `tests/Feature/DocCitationParityTest.php` together, with a written reason, for citations whose targets exist under a different path.

The 13 genuinely dead ones are mostly `.scratch-uma/` working files and three `MEMORY.md`/`USER.md`-style names cited from the Hermes resume SITREP and the reconciliation report. A GONE line is not by itself a defect (historical citation), which is why they are reported separately from the repointable set rather than lumped into the ratchet argument.

Method note: two earlier projections of this turn disagreed (711 vs 713) because one counted basename resolution but ignored the take-theirs disposal. This section is the single script that applies both rules, and it supersedes both.
### 95. Master `8cca7861` -> `e2550914` (five commits) and the fourth `project-status.md` identity measured (2026-12-09 08:20 +08:00, docs `129de533`)

Master moved five commits: `b727b55c` `fix(a11y): guard every write form with free text against IME submit` (TeamRoster, UnityCupEditor, UnityCupRoster, TrackblazerPanel, RaceDecision, Snapshot/Setup, Legacy/Builder, Runs/Import, +50 lines in `SaveVeteranTest.php`), then four frontend documentation commits `c9c9e1b6`, `e3fdc71f`, `11e531ad`, `e2550914` adding 144 lines to `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md`. No conflicted path in the eight-row table was touched, so §87 and §92 stand.

`e2550914` is "verify the four-theme matrix at source" and records `dreamers-dawn` as a real fourth theme declaring exactly 102 tokens, the same count as `:root`. That is consistent with the §92 finding that both `eva01` and `dreamers-dawn` are full themes and that master's two-line SCREEN_SPEC variant naming only `eva01` is the stale one.

**Fourth `project-status.md` identity:** `project-status - 021226.md` in the primary checkout, untracked, 158,876 bytes, 635 lines, mtime 2026-12-02 21:56, status date 2026-12-01. Against master's `project-status.md` (`e2550914`, 631 lines): 429 substantive lines, 353 carried in master, **76 unique**. Its unique lines are the 2026-12-01 checkpoint pins (`4936bb14` / `fcc3ca4d`, "61 ahead of origin"), the V2.3 amendment, the OD-A..J reconciliation record and the §12 V2.1 record - i.e. older working-copy state, not newer authority than master's 2026-12-06 convergence.

This identity is already known to `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md`, whose `2f675b75` erratum marks the fourth identity as point-in-time because an uncommitted working copy drifts. DP-1's recommendation is unchanged: **master canonical, take-theirs**, and the untracked copy stays where it is - it is not a tracked path on either branch, so the merge cannot remove it.
### 96. DP-4 re-verified: `docs/EXPERT-OPERATING-MODEL.md` is HISTORICAL EVIDENCE only, and master's canonical file contradicts itself on publication authority (2026-12-09 08:23 +08:00, master `e2550914`, docs `129de533`)

Re-measured at current tips, replacing the earlier note that it was "on delivery `d2603aba` only":

- Root `EXPERT-OPERATING-MODEL.md`: master `081875b5`, docs `33e5392a`. Both sides have it, it is a conflicted path, and `AGENTS.md:66` names it as the canonical operating-model document.
- `docs/EXPERT-OPERATING-MODEL.md`: **absent on both tips** (`git ls-tree` empty for each). It survives only in history - `6805d8ef` and `d81a2305`, 4,319 bytes, and `git branch -a --contains d81a2305` reports `backup/delivery-appearance-6073b701`, `delivery/appearance-recovery-20261207` and `remotes/origin/delivery/appearance-recovery-20261207`.

Content: the historical copy is 87 lines against master's 156. Exactly 7 substantive lines are unique to it, all one block about Docs being authorised to inspect Git state and push to its assigned `docs` branch, superseding "the earlier blanket Git prohibition". Nothing else is unique - no requirement, no ruling, no register entry.

**Disposition: HISTORICAL EVIDENCE. Do not adopt, do not delete.** Delete is not even available on the tips (the path is already gone there); the branch copy stays as history.

**New finding while measuring - master's canonical file contradicts itself.** `EXPERT-OPERATING-MODEL.md:61` on master still reads "No remote pushes (`origin` remote exists but must not be pushed to)", while `:75-77` in the same file authorises the Technical Documentation Engineer to "commit and push to its assigned `docs` branch", and `:95` says "Push only to the verified remote `docs` branch; inspect remote destination first." Line 61 is the stale blanket prohibition; the historical `docs/` copy is the record of the supersession that never reached line 61. This is a one-line correction in a canonical document owned by the operating model, so it is reported here rather than edited - Docs is in the root file's conflict set and the fix belongs with whoever integrates it.
### 97. DP-3 measured and resolved from code and tests: the accent-refusal focus rule is implemented and asserted, and master's SCREEN_SPEC row is the stale one (2026-12-09 08:27 +08:00, master `d7fe8338`, docs `129de533`)

Master advanced to `d7fe8338` while this was measured; no conflicted path changed.

The question was whether a refused `settings.character_accent` keeps focus on the error summary or moves it to a radio. The repository answers it in three independent places on master itself:

- `resources/js/pages/Preferences/Edit.vue:581`: `const groupRefusalKeys: ReadonlySet<string> = new Set(['settings.character_accent']);` and `:587` `if (groupRefusalKeys.has(errorKey)) continue;` inside `focusErrors`, which then falls through to `:596` `document.getElementById('preferences-errors')?.focus();`.
- `tests/Feature/RefusalFocusContractTest.php:31`, `:34`, `:47`: asserts exactly those three source lines.
- `tests/browser/character-accent-appearance.spec.ts:323` and `:360`: `await expect(page.locator('#preferences-errors')).toBeFocused();` after an accent refusal.

Master's `SCREEN_SPEC.md:1409` still says "focus moves to the first invalid control" with no group-refusal exception, and `:1399` still describes "the two-column card grid" that the 2026-12-07 amendment supersedes. Docs' variant of both rows is the accurate one - it names the group refusal, says the summary keeps focus, and replaces the two-column grid with the seven-card flat sequence.

**DP-3 disposition: TAKE OURS on SCREEN_SPEC.md (already the §92 row), and master's two rows are defects to correct on integration, not content to preserve.** This is the third independent confirmation in this window that the take-ours choice is a correctness call: DESIGN.md:827 says both `eva01` and `dreamers-dawn` suppress the accent (§92), `e2550914` verifies `dreamers-dawn` as a real 102-token theme (§95), and now the focus rule is implemented and asserted while the spec row lags it.
### 98. Consolidated integration packet: all five decisions now carry measurements, three of them resolved by evidence rather than by an owner (2026-12-09 08:30 +08:00, master `9c2be06b`, docs `129de533`)

Supersedes §64 (DP-1..DP-5 restated at older evidence). Every row below is measured at the tips named in its section.

| DP | Subject | Disposition | Evidence |
|---|---|---|---|
| DP-1 | `project-status.md` variant and placement | **RESOLVED: master canonical, take-theirs** | §93 - master last touched 2026-12-06, docs 2026-11-28; docs' unique lines are 2026-11-27 claims; the fourth untracked identity (158,876 B) is older still (§95) |
| DP-2 | Docs-branch residual documents | **CLOSED** | §56 - three residual paths, each classified |
| DP-3 | Accent-refusal focus | **RESOLVED: take-ours SCREEN_SPEC; master's row is the defect** | §97 - rule implemented at `Edit.vue:581,587,596`, asserted at `RefusalFocusContractTest.php:31,34,47`, browser-asserted at `character-accent-appearance.spec.ts:323,360` |
| DP-4 | `docs/EXPERT-OPERATING-MODEL.md` duplicate | **RESOLVED: HISTORICAL EVIDENCE, do not adopt, do not delete** | §96 - absent on both tips; only 7 substantive unique lines; root `EXPERT-OPERATING-MODEL.md` is canonical per `AGENTS.md:66` |
| DP-5 | Census ratchet | **OPEN, needs an owner choice - cost is measured** | §94 - after integration: 713 dead (+5 FAIL) if nothing repointed, 704 (-4 PASS) if the 9 repointable lines are fixed |

**Only DP-5 still needs a decision**, and the options are concrete:

- **Option A (recommended):** repoint the 9 citations whose target basename exists in the tracked tree. Ratchet passes at 704 against 708. No baseline change.
- **Option B:** leave them and raise the baseline to 713 in `tools/doc_census.py` **and** `tests/Feature/DocCitationParityTest.php` together, with a written reason.

The 13 genuinely dead citations are not part of this choice - they are historical references (`.scratch-uma/` working files, `MEMORY.md`, `USER.md`) and a GONE line is not by itself a defect.

**Integration disposal table** (unchanged from §87 and §92, project-status now settled):

| Path | Disposal |
|---|---|
| `SCREEN_SPEC.md` | take ours (`b4d64e15` side) - §92, §97 |
| `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md` | take ours (`d4991dfc`) |
| `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md` | take theirs (`8754c421`) |
| `docs/sitrep/INDEX.md` | take theirs (master repairs a dead link) - §90 |
| `project-status.md` | take theirs - §93 |
| `EXPERT-OPERATING-MODEL.md` | union - and correct `:61` per §96 |
| `KNOWN-ISSUES.md` | union |
| `docs/audits/INDEX.md` | union |

`origin/master` is behind local master, so integration against the local tip is not reproducible from the remote - worth resolving before the merge is published.
### 99. DP-5 option A itemised: the 9 repointable citations are 7 solid and 2 basename collisions (2026-12-09 08:32 +08:00, master `9c2be06b`, docs `129de533`)

Enumerated every docs-only dead pair that survives the disposal table and resolves somewhere in the tracked tree. 15 rows resolve before disposal; 6 of those sit in take-theirs files (4 in the routing record, 1 in `docs/sitrep/INDEX.md`, 1 in `project-status.md`), leaving exactly the 9 projected in §94. Master has advanced since, and `docs/EXPERT-OPERATING-MODEL.md` now resolves to the root file because the `docs/` copy is gone from the tips (§96), so the identity of some rows changed while the count did not.

The 9, classified by the quality of the match:

| Citing file:line | Target as written | Resolves to | Kind |
|---|---|---|---|
| `docs/RECONCILIATION-REPORT.md:43` | `docs/EXPERT-OPERATING-MODEL.md` | `EXPERT-OPERATING-MODEL.md` | SOLID - the file was moved to the root |
| `docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md:34` | `docs/EXPERT-OPERATING-MODEL.md` | `EXPERT-OPERATING-MODEL.md` | SOLID - same move |
| `docs/plan/LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md:72` | `docs/EXPERT-OPERATING-MODEL.md` | `EXPERT-OPERATING-MODEL.md` | SOLID - same move |
| `docs/research-scratch/SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md:67` | `docs/research-scratch-source/01-ura-finale.md` | `docs/scenarios/01-ura-finale.md` | SOLID - unique basename |
| `...:68` | `.../02-unity-cup.md` | `docs/scenarios/02-unity-cup.md` | SOLID |
| `...:69` | `.../03-trackblazer.md` | `docs/scenarios/03-trackblazer.md` | SOLID |
| `...:70` | `.../07-grand-concert.md` | `docs/scenarios/07-grand-concert.md` | SOLID |
| `docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md:23` | `.scratch-uma/reconciliation-20261128/independent-handoff/RECONCILIATION-REPORT.md` | `docs/RECONCILIATION-REPORT.md` | DUBIOUS - basename collision, the scratch original is a different document |
| `docs/sitrep/SITREP-RESEARCH-ATTRIBUTION-2026-11-27.md:120` | same scratch path | `docs/RECONCILIATION-REPORT.md` | DUBIOUS - same |

So option A is really **7 repoints plus 2 judgement calls**. Repointing the 7 solid ones removes 7 dead citations; the two dubious ones should either be repointed with a note or left dead, and either way the arithmetic is 713 - 7 = **706**, still under the 708 baseline. Option A therefore passes the ratchet on the 7 solid repoints alone, and the 2 judgement calls do not affect the outcome.
### 100. DOC-02 completed: both OD-CAS documents are GENUINE MISSING AUTHORITY on master, and master's own source independently confirms the two-theme accent suppression (2026-12-09 08:38 +08:00, master `9c2be06b`, docs `129de533`)

| Document | docs | master | Disposition |
|---|---|---|---|
| `docs/OD-CAS-OPTION-D-RUNTIME-QUALIFICATION-REPORT.md` | `6400e7ae`, 7,357 B | ABSENT | GENUINE MISSING AUTHORITY |
| `docs/OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md` | `9cd4f5d8`, 5,796 B | ABSENT | GENUINE MISSING AUTHORITY |
| `docs/sitrep/2026-12-03-appearance-source-repair.md` | ABSENT | ABSENT | HISTORICAL EVIDENCE - only at `57be6b88` on `fix/appearance-system-20261203` |

Not duplicates and not historical: master's own audit records say they are missing and needed.

- `docs/audits/AUD-20261208-AUD-001.md:322-323`: "Absent from `master` for #29: `OD-CAS-FINAL-RESIDUAL-CLOSEOUT.md`, `OD-CAS-OPTION-D-RUNTIME-QUALIFICATION-REPORT.md`, `docs/sitrep/2026-12-03-appearance-source-repair.md`."
- `docs/audits/AUD-20261208-BRANCH-RECONCILIATION-002.md:36-37` lists both OD-CAS paths.
- `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md:24-25` marks both **RESTORE** with the same blob IDs measured here (`9cd4f5d8`, `6400e7ae`) and reasons "Unique content, live reference."

Neither path is in the merge conflict set, so integration keeps them from `docs` automatically - no action needed beyond not deleting them.

**Independent confirmation of the §92/§97 accent finding, from master's own UI source.** `resources/js/pages/Preferences/Edit.vue:828` on master carries the comment "OD-CAS P5: EVA-01 and Dreamer's Dawn are standalone bases that carry no" (character accent). That is master's own code saying both themes suppress the accent - the same fact §92 established from `DESIGN.md:827` and `Preference.php:246`, and that master's `SCREEN_SPEC.md` row contradicts by naming only `eva01`.

The third document is different in kind: `57be6b88` "fix(appearance): repair preference saves and theme resolution" exists on `fix/appearance-system-20261203` and `backup/detached-20261206/integrate-pr29`, and on no tip. Its content is a commit record, so it is HISTORICAL EVIDENCE unless the appearance work needs it as an audit trail - in which case restoring it is a decision, not a reconciliation.

DOC-02 is now measured end to end: the Preferences specification variants (§92, §97), the OD-CAS evidence documents (here), and the appearance/runtime claims that remain UNVERIFIED rather than contradicted (`SITREP-UX-CHECKPOINT-2026-12-01.md:137` still records F07/TECH-007 as UNVERIFIED, consistent with E-6 in the errata).
### 101. DOC-03: the historical `implementation-instructions.md` is HISTORICAL EVIDENCE, and its phases were largely executed under different names (2026-12-09 08:40 +08:00, master `e680333d`, docs `129de533`)

Identity: `docs/proposals/implementation-instructions.md`, 24,096 bytes, introduced `7da98984` and last touched `88712396`. Absent from `master` and from `docs`; `git branch -a --contains 88712396` reports only `worktree/cherry-pick` and its origin. So it survives exactly where the task brief predicted - the cherry-pick packaging branch - and nowhere else.

Requirement-level crosswalk, spot-checked against master rather than assumed:

| Historical item | Master now | Disposition |
|---|---|---|
| `runs.show` nine unowned write controls (Phase F) | `routes/web.php:142` GET redirects to the Cockpit; `:139-141` say every write has a 2.0 owner | DONE, different shape |
| F2.1 run status write | `runs.update` (`:236`) consumed by `Career/RunSettings.vue` (`statusForm.put(props.run.update_url)`), not a cockpit header select | DONE, different host |
| F2.3/F2.4 turn correction and deletion | `runs.turns.update` `:246`, `runs.turns.destroy` `:254` | DONE |
| `Runs/Show.vue` itself | ABSENT from master | RETIRED |
| A0a-1 reduced-motion escape hatch | `resources/css/app.css` carries `prefers-reduced-motion` | DONE |
| A0a-2 scroll-padding-bottom | `resources/css/app.css` carries 2 occurrences | DONE |
| A0c error pages (404/419/500) | all three exist on master | DONE |
| KI-73, KI-76 (Phase H) | both CLOSED in `KNOWN-ISSUES.md` | DONE |
| G1-G6 NativePHP packaging | `config/nativephp.php` exists | MOOT - packaging is a non-goal (`PRD.md` §6 item 10) |

The `statusUpdateUrl` key the document specifies was never used - `git grep` finds it nowhere on master - because the status write landed in `RunSettings.vue` against `runs.update` instead of a cockpit header select. That is a re-homing, not an unmet requirement.

**Disposition: HISTORICAL EVIDENCE. Do not adopt: the document instructs work that has since been done, done differently, or cut.** Its value is as the record of how Phase F and A0 were sequenced, and it stays reachable on `worktree/cherry-pick`. This closes the last DOC-03 item: the 525-line primitive-reconciliation lineage is UNRESOLVED-EXTERNAL (§57-59), the five master corpora are the current successors, and this is the historical tail.

Also checked in the same pass: master moved `9c2be06b` -> `e680333d`; `origin/master` is still `fc511e5f`.
### 102. DOC-04 closed: both "missing" documents are accounted for, one as unique authority and one as historical evidence (2026-12-09 08:45 +08:00, master `0842fb38`, docs `e32b7a54`)

| Document | master | docs | Disposition |
|---|---|---|---|
| `docs/PROJECT-STATUS-LINEAGE-RECONCILIATION-2026-12-01.md` | ABSENT | `0f029996`, 7,056 B | PRESERVE - docs-only analysis, no master equivalent (§93) |
| `docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md` | ABSENT | `38cd9343`, 4,708 B | PRESERVE - cited by master's own audits |

The second is the more interesting one. It is a `proposed` plan contract (`open: master advancement NOT authorised; Hold #234 active`) whose own first line says "nothing here authorises master advancement, hosted CI, provider activation, telemetry, tags or publication". Master's audit records already rule on it:

- `docs/audits/AUD-20261208-DOCS-BRANCH-ROUTING-003.md:39` - row 21, **RESTORE**, "Unique content, no master counterpart at the same path. `.md` record: preservation is the default for historical evidence, and several are cited by master documents."
- `docs/audits/AUD-20261208-BRANCH-RECONCILIATION-002.md:30` lists it among the docs-branch-only records.
- `.../m4-002/evidence/baseline.md:32` records it as untracked at the time.

So it is not a stray draft to sweep up: master's audits name it and classify it PRESERVE/RESTORE. Its status is `proposed`, not approved - preserving it is not implementing it, and its two patches (five docs/tooling paths) were never applied as a whole. The sibling `docs/plan/LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md` is likewise docs-only.

Both documents stay on `docs` and travel with integration; neither is in the conflict set.

DOC-04 also asked to confirm the Database Sources handoff and the M4 remediation/evidence documents are identical blobs across branches rather than duplicate adoption. Already measured earlier in this ledger: the handoff is identical on both sides, and the M4 evidence directory is the one that differs by variant counts. Nothing new is added by re-checking them here, and the FE-04 erratum delivered at `129de533` is the only change made to the handoff family.
### 103. DOC-01: the December 5 documents exist on master, and both carry a dead link to `project-status_051226.md` (2026-12-09 08:47 +08:00, master `0842fb38`, docs `e32b7a54`)

The earlier research said the two December 5 documents were absent from master at their intended paths. Measured now: both are present on master and absent on docs - `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md` (`b204e6da`) and `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md` (`39cada10`). That part of DOC-01 is closed by measurement.

**The defect is their status link.** Both define `[status]: ../../project-status_051226.md` (`PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md:86`, `V3-RELEASE-ROADMAP-2026-12-05.md:53`), and that file exists on **no tip** - not master, not docs. Its last tracked appearance is `c62f0716` on `backup/master-uncommitted-20261207-hermes`, 34,710 bytes, where it is a 272-line status dated 2026-12-05.

It is not a redundant copy. Its 202 substantive lines include the 1 December checkpoint table (master `8e52247f` / tree `420746ba`, origin `fd9f3e2e` / tree `16eb33d2`, "62 commits ahead and zero behind"), the V01/V02/V03/V04/V06/V07 status-layer inventory, and the integration OD-09, PR #28, PR #29 and convergence checkouts. Master's `project-status.md` (last touched `dedbc3cf` 2026-12-06) does not mention `051226` at all, so it neither carries that content nor points at it.

Disposition: the two roadmap documents are authoritative on master and stay there. The `[status]` link is a live dead citation in two authoritative documents, and the only tracked copy of its target is on a backup branch. Options, cheapest first: (a) repoint both links at `project-status.md`, losing the December 5 detail; (b) restore `project-status_051226.md` from `c62f0716` as a dated historical status, keeping the detail and the links valid; (c) leave both, accepting two dead links. This is a decision because it changes which document the release plan treats as its status baseline - recorded here rather than taken.

Also measured: `project-status_051226.md` is byte-identical to the untracked `project-status - 021226.md` in the primary checkout according to the 2026-12-05 status itself ("The working copy and `project-status - 021226.md` are byte-identical"), which is the fourth identity already recorded in §95.
### 104. DOC-05: TD-08's dependency claim reconciles with the Database Sources contract - and the FE-04 erratum is confirmed by master's own tests (2026-12-09 08:51 +08:00, master `0842fb38`, docs `e32b7a54`)

`docs/handoffs/frontend-database-sources-contract.md` is titled "TD-08 / N6.2 / N2.11 / N6.5" and its TD-08 additions are the five-state `history_involvement`, `resolved_conflicts`, `history_involvement_note` and the resolved-only `conflict_history` array. Measured against master:

| Contract claim | Master evidence | State |
|---|---|---|
| `conflict_history` is resolved-only | `DatabaseController.php:704` `'conflict_history' => $resolvedConflicts` | VERIFIED |
| `history_involvement` five states | `DatabaseController.php:780,782`; `Sources.vue:53` declares the union type, `:51` the rule | VERIFIED |
| `unknown` outranks `none` | `Sources.vue:29`, and `ConflictInvolvementStateTest.php` asserts all five outcomes including `unknown` with the "missing evidence" note | VERIFIED |
| `sources()` takes no `Request` | `DatabaseController.php:531` `public function sources(): Response` | VERIFIED |

So TD-08's backend dependency is satisfied by the shipped implementation, and the handoff is an accurate contract rather than a stale one. The one correction already delivered is FE-04's dated erratum on the filter-semantics paragraph (`129de533`), and this measurement independently supports it: the controller signature has no request parameter, so the old "server-side filtering" sentence could not have been true.

M4 F01-F11 and N5/N6 dispositions: the F-series reconciliations are recorded in the m4-002 audit family, whose variant counts differ by branch, and E-6 (this turn's earlier delivery) is the only new correction. No register rewrite is made here: a finding status changes only when its owner or the evidence changes it, and this pass adds evidence, not status.
### 105. Fresh figures at the current tips, and the A1-E2 crosswalk read from the authorities (2026-12-09 08:53 +08:00)

Tips re-measured one at a time (a combined `rev-parse` over four refs fails - "Needed a single revision"): `master` `79edb7fa`, `docs` `e32b7a54`, `origin/docs` `e32b7a54`, `origin/master` `fc511e5f`. Merge base still `fd9f3e2e`.

Census re-run at both tips: **docs 722 dead, master 691 dead**, all GONE, unchanged from §62/§94 - so DP-5's arithmetic (713 unrepointed / 704-706 repointed vs the 708 baseline) still holds at the current commits.

Conflict set re-confirmed by `merge-tree`: nine markers, eight paths, unchanged.

**A1-E2 crosswalk** - the identifiers are not a Docs-created scheme; they are the 26 November remaining-work roadmap's, adopted by the 5 December roadmap and the qualification plan, and they are the contract `project-status.md` §9 carries ("Dependency-ordered remaining roadmap (A1-F3)", `project-status.md:335` on master). Read from `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md:17-37` on master:

| ID | 5 Dec status | Lead / dependencies |
|---|---|---|
| A1 | Partial | Fullstack + Coordinator |
| A2 | Partial | Backend + Fullstack / A1 |
| B1 | Blocked, 0/8 | Infrastructure + Backend / A1, A2 |
| B2 | Partial | Frontend + Infrastructure / A1, B1 |
| B3 | Historical pass | Backend + QA / A1, B1 |
| B4 | Partial | Docs + Fullstack + Coordinator |
| C0 | Partial | Fullstack / A1, B1 |
| C1 | Progress recorded | Infrastructure / A1 |
| C2 | Partial | Frontend + UX / A1, B2 |
| C3 | Partial | Backend + Frontend / B1-B3 |
| C4 | Owner-gated | Fullstack + owner / A1, B1, C0 |
| C5 | Source ratified, rendered pending | Frontend + Research |
| D1 | Partial | Fullstack + QA |
| D2 | Open | QA / D1, C3, C5 |
| D3 | Open | Frontend + QA / B2, C2-C5, D1 |
| D4 | Partial | Infrastructure + QA / B1, C1 |
| D5 | Blocked at measured lock | Fullstack + QA / C1, B4, D2-D4 |
| E1 | Blocked | Infrastructure + QA / C1, D4, D5 |
| E2 | Owner-gated | Owner + Fullstack / B4, D2-D5, E1 |

B4 is the row that names Docs. Its status is Partial and it needs "Eight-check report with evidence and signed incident disposition where required" - the eight-case containment matrix that stands at 0/8 (B1) and cannot be advanced read-only.

Every row states its own state; no row is VERIFIED, and the roadmap's own paragraph (`:39`) says A1/A2 establish the baseline, B1 unlocks the rest, and the release bar also requires approval of the package and tag sequence. This is a status record, not an acceptance: documentation reconciliation cannot move a row, and this section adds none.
### 106. DP-5 arithmetic independently recomputed at `docs e32b7a54` / `master 79edb7fa`: 713 unrepointed, 704 repointed - §94 confirmed (2026-12-09 08:57 +08:00)

Recomputed from scratch with the current tips rather than restating §94, counting occurrences with multiplicity and using the union of both branches' tracked paths as the resolver listing:

- `docs` 722 dead, `master` 691, baseline 708.
- 37 docs-only pairs: **15** in take-theirs files (gone after integration), **9** fixable by basename (each target basename is unique in the tree), **13** genuinely dead.
- Merged before fixes: 691 + 37 - 15 = **713** (+5 vs baseline, FAIL).
- Merged after fixing the 9: **704** (-4, PASS).

An intermediate recomputation of this turn printed 715/706 because it resolved against master's tree alone and so classified 7 basename fixes instead of 9 - the two extra targets exist only on `docs`. That run is discarded; this one uses the union listing and reproduces §94's figures exactly.

DP-5 therefore remains one decision with a measured price: 9 line edits pass the ratchet, or a +5 baseline raise in two files together with a written reason.
### 107. DOC-05 F01-F11: F01 is really fixed, and the disagreement is between three records - the register's OBSERVED_SOURCE, the roadmap's "remains open" and the V2.7 review's "corrected in source" (2026-12-09 09:03 +08:00, master `a1bef58f`, docs `e32b7a54`)

F01 "Unexplained unrecorded team values" was the one F-item whose three records disagreed. Measured at master: every `v-else class="v na"` wrapper in `resources/js/components/career/TeamOverview.vue` (153, 165, 175, 185, 195, 205, 220, 233, 246, 260) contains an `AbsenceValue` with an explicit `reason`, and `TeamRoster.vue:499` prints "N/A, the client's own member count was not recorded". `AbsenceValue.vue` exists (`72600582`). No bare `N/A` text remains.

`KNOWN-ISSUES.md:83` records KI-173 CLOSED 2026-12-03 with exactly this evidence: every `TeamOverview.vue` unrecorded-value branch carries a `title` (153,160,167,172,177,182,217) or the shared `AbsenceValue.vue` reason, "no bare `class=\"v na\"` text left". The line numbers have shifted since; the fact has not.

So the V2.7 frontend review's "corrected in source" is right, the remediation roadmap's "F01 remains open with live example" predates the fix, and the register's own entry still says OBSERVED_SOURCE because it records the observation as filed, not later dispositions - which is the register's stated design ("Original findings, filenames and evidence are preserved; nothing here rewrites them", `errata-additive.md`).

This is the pattern the brief warned about: a source correction is not a rendered verification. F01 is corrected in source and closed as KI-173 by line-referenced inspection, **not** by a rendered re-run - KI-173's own text says "Closed by line-referenced source inspection, not execution (four-test exception spent, `UiHygieneTest` broad run under gate #294)". The rendered acceptance of the seven sites remains outstanding under gate #294, and that is the honest disposition: SOURCE CORRECTED, RENDERED NOT VERIFIED.

F07 is unchanged and still open (Backend-owned, E-6). No register rewrite: this section records the reconciliation, the register keeps its historical text.
### 108. OD-01 stated precisely: `ErrorSummary.vue` exists only on `docs`, has zero importers and zero tests, while master implements the same pattern inline in 30 files (2026-12-09 09:10 +08:00, master `184a5d20`, docs `e32b7a54`)

Re-measured at the current tips, replacing the earlier note that had the component in the primary working tree:

- `resources/js/components/ui/ErrorSummary.vue` is on **`docs` only** (`c3905d27`). Absent from master, absent from the primary working tree.
- **Zero importers**: `git grep ErrorSummary` on `docs` matches only the component's own file. Nothing imports it, and no test references it.
- `docs/plan/TASK-OWNERSHIP-CROSSWALK-2026-11-23.md:229` records N5.1 as "Frontend | Working-tree complete; HEAD pending | `ErrorSummary.vue` + 4 forms".
- `docs/plan/implementation-plan-2026-11-20.md:856-861` defines N5.1: "failed submit focuses an error summary; one entry per invalid field; anchors resolve", acceptance uiux:270-273.
- On **master** the pattern is everywhere without this component: 30 files under `resources/js` carry `role="alert"`, and `Preferences/Edit.vue:680-686` implements its own summary (`id="preferences-errors"`, `aria-labelledby="preferences-errors-heading"`, `h2` "Preferences need your attention") focused at `:596`.

The component itself is well-formed - it renders nothing with no errors, focuses itself on appearance, links each entry to a control id, and supports a section-level entry with `id: null`. That is the GOV.UK shape the plan asks for.

**The conflict, stated without resolving it in either direction:**

- *Do not delete a failing or unwired slice*: N5.1 is recorded as working-tree complete, the component is the only artifact, and deleting it discards Frontend's work.
- *Do not adopt an unverified component*: it has no importer, no test, and master already implements the behaviour inline 30 times, so wiring it in is a refactor of working code, not a fix.
- `AGENTS.md` §15 requires a behaviour change to ship with a test, and there is no behaviour change here yet - nothing uses it.

Three dispositions, cheapest first:

1. **Leave it on `docs`, unwired, and record it as pending** - costs nothing, keeps the work, changes no behaviour. It travels with integration as an unused file.
2. **Adopt it in one form** - wire `Preferences/Edit.vue`'s existing summary to it and add a browser case. That is real work with real regression risk on a screen whose focus behaviour is currently asserted by `RefusalFocusContractTest` and the accent browser spec (§97).
3. **Retire it** - only with Frontend's agreement, since it is their slice, and only after recording that master's inline pattern covers the need.

Docs' recommendation is 1: the documentation goal is met by recording the state, and 2 or 3 are implementation decisions that belong to Frontend and Main. Nothing is deleted here.
### 109. Ledger self-census re-run at 265 KB: 118 distinct Markdown references, 21 unresolvable after integration, 20 self-accounted and 1 untracked-but-present (2026-12-09 09:25 +08:00, docs `e32b7a54`, master `518e65c0`)

The ledger cites other documents constantly, so it is measured by the same rule it applies to the corpus. 118 distinct backticked `.md` references; 21 do not resolve against the union of both branches' tracked paths (by path or by unique basename).

Each of the 21 was checked against its own sentence rather than assumed:

- **20 are self-accounted** - the citing line itself says the document is absent, historical, GONE, or on another branch only. Examples: `docs/proposals/implementation-instructions.md` (§101, HISTORICAL EVIDENCE), `docs/releases/v3.0.0.md` (§78, HISTORICAL EVIDENCE), `docs/sitrep/2026-12-03-appearance-source-repair.md` (§100, only at `57be6b88`), `project-status_051226.md` and `project-status_071226.md` (§103, on no tip), `MEMORY.md`/`USER.md` (§94, genuinely dead), the `.scratch-uma/` working files.
- **1 is not** - `.workbuddy-ai/memory/2026-11-27.md`, cited at :1516 as part of the evidence that docs' `project-status.md` variant carries 2026-11-27 dated claims. It is untracked but **present on disk** in the primary checkout (75,865 bytes), and it has never been committed (`git log --all` finds nothing; `docs` has no `.workbuddy-ai/` tree). So it is not a dead link in the sense the census means - it is a working-tree artifact that a git-based census cannot see, and the citation is accurate as a reference to that working copy.

No repoint is warranted for any of the 21: 20 deliberately name absent documents, and the last one names a file that exists. This is the same distinction as §94 - a GONE line is not by itself a defect - applied to this ledger's own text.
### 110. The 13 "genuinely dead" citations are not dead documents: 11 exist untracked on disk, only `USER.md` is unlocated (2026-12-09 09:32 +08:00, master `fa705474`, docs `e32b7a54`)

The census counts tracked Markdown, so a citation to a working-tree artifact reads as GONE. Checking each of the 13 targets against the disk rather than the index:

| Target | On disk |
|---|---|
| `.scratch-uma/coordination/ELIGIBLE-EARLY-ADVANCEMENT-2026-11-28.md` | present |
| `.scratch-uma/research/CLOUDFLARE-IDENTITY-AND-CONTRACT-RECHECK-2026-11-28.md` | present, 17,873 B |
| `.scratch-uma/research/PROVIDER-CAPABILITY-MATRIX.md` | present |
| `.scratch-uma/research/PROVIDER-IMPLEMENTATION-CONTRACT-REVIEW-2026-11-27.md` | present |
| `.scratch-uma/research/SOURCE-GATE-AND-PROVIDER-QUOTA-UPDATE-2026-11-28.md` | present |
| `.scratch-uma/research/HASH-RECEIPT-SOURCE-GATE-QUOTA-2026-11-28.md` | present |
| `.scratch-uma/research/HAPPY-MEEK-JP-REWARD-EVIDENCE-2026-11-29.md` | present |
| `.scratch-uma/research/PROVIDER-POLICY-EVIDENCE-2026-11-29.md` | present |
| `.scratch-uma/ACCEPTANCE-t_065ef655-88d52972.md` | present |
| `.workbuddy-ai/memory/MEMORY.md` (cited as `MEMORY.md`) | present, 9,636 B |
| `HERMES_TERMINAL_RESPONSE.md` | present under `docs/` on history only (already classified) |
| `USER.md` | **not located** |
| `docs/HERMES_TERMINAL_RESPONSE.md` | absent on both tips (already classified in §101/§21) |

Repeated corrections from this measurement: a GONE line in the census is not a missing document, and `git log --all` finding nothing does not mean the file does not exist - these were never committed, so history is the wrong instrument and only the filesystem answers.

Consequence for DP-5: the 13 are working-tree references, not corpus defects. They should not be repointed at tracked files (that would change their meaning), and they are not a reason to raise the ratchet. Only `USER.md` is genuinely unlocated, and it is one citation in one SITREP.

The earlier recursive whole-repo search timed out at 300 s; a bounded search per exact path answers the same question in seconds and is what produced this table.### 111. DOC-03 final check: the five consolidated corpora are byte-identical on both branches, so they are the same authority on either side of the merge (2026-12-09 09:57 +08:00, master `5e61973a`, docs `e32b7a54`)

| Corpus | Blob | docs | master |
|---|---|---|---|
| `PROCESS-PLANS.md` | `d465ac92` | same | same |
| `PLANS-AND-BRIEFS.md` | `b37b79fe` | same | same |
| `DESIGN-CORPUS.md` | `c86a4783` | same | same |
| `SLICE-RECORDS.md` | `aceb5b79` | same | same |
| `GOVERNANCE.md` | `8de43943` | same | same |

All five are identical blobs on both branches, none is in the conflict set, and `GOVERNANCE.md` (1,721 lines, 167,365 bytes) declares itself the compiled master of 7 sources with a Provenance section, and names itself the location of "the root quality bar" (`:546`) and the UI contract holder `DESIGN-CORPUS.md` (`:440-441`). So the corpora are not branch-specific drafts to reconcile - they are one shared authority, and DOC-03's remaining question is only whether the historical plan documents they absorbed still have unique content. The measured answer for the two that were tested is no: `primitive-reconciliation` is UNRESOLVED-EXTERNAL (§57-59) and `implementation-instructions.md` is HISTORICAL EVIDENCE whose phases were executed elsewhere (§101).

DOC-03 is closed: of the five named historical documents, four trace to successors in these corpora and the fifth has no locatable original to compare against.
### 112. DP-5 has a third option: the census's own line-scoped opt-out, already in use in 11 files (2026-12-09 10:04 +08:00, master `5e61973a`, docs `e32b7a54`)

Options A (9 repoints) and B (raise the baseline by 5) both treat the 37 docs-only dead citations as something the corpus must change for. Reading `tools/doc_census.py:47` and main() shows a third mechanism already built for exactly this case:

- `QUOTED_ORIGINAL_FLAG = "<!-- census: quoted-original -->"`, **line-scoped** (`:261-265`: `if QUOTED_ORIGINAL_FLAG in line: skipped.append(...); continue`), and every skipped line is printed so "an opt-out is never invisible".
- Its docstring states the reason: the errata doctrine "requires a dated correction to preserve the original sentence, which necessarily re-quotes the dead path and so raises the count every time the doctrine is followed".
- `docs/proposals/CONVENTIONS.md:111` documents the usage rule: "use `<!-- census: quoted-original -->` on a line that re-quotes a dead path as historical evidence".
- It is **already in use in 11 tracked files** - `CHANGELOG.md`, `CONVENTIONS.md`, `AUDIT-AND-VERIFICATION.md`, `CONSOLIDATION-LOG.md`, `DESIGN-CORPUS.md`, `GOVERNANCE.md`, `PLANS-AND-BRIEFS.md`, `PROCESS-PLANS.md` and three more. The tool's docstring still says "It is not applied to any file yet", so that sentence is stale.

Applying it is now measured against the actual lines:

| Site | Target as written | Reality |
|---|---|---|
| `SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md:67-70` | `docs/research-scratch-source/0N-*.md` | directory exists and is tracked (INDEX.md, README.md, data/...), but these four files are not in it; `docs/scenarios/0N-*.md` do exist - the line is a list of source names, so a repoint is defensible and an opt-out is also defensible |
| `EARLY-MASTER-ADVANCEMENT...:23`, `SITREP-RESEARCH-ATTRIBUTION...:120` | `.scratch-uma/reconciliation-.../RECONCILIATION-REPORT.md` | **the path exists on disk** - a census GONE only means untracked, so these are not defects and need no marker |
| `RECONCILIATION-REPORT.md:43`, `EARLY-...:34`, `LOCAL-MASTER-...:72` | `docs/EXPERT-OPERATING-MODEL.md` | that path never existed on the tips; root `EXPERT-OPERATING-MODEL.md` does (§96) |

So the honest count of citations that are actually dead-and-quoted is smaller than 9: two are live on disk, three name a moved file, four name missing scenario sources. Option C is to mark only the genuinely historical re-quotes with the documented flag and leave the rest alone; the ratchet then passes without editing any historical sentence and without raising a baseline.

This does not change the recommendation to leave DP-5 with the owner, but it removes the framing that the only choices are edit history or raise the bar.
### 113. Standby re-check: room read to the tail, tips unchanged, and `origin/master` lags local master (2026-12-09 10:23 +08:00, master `5e61973a`, docs `e32b7a54`)

Room `trainerdesk` read through id 1346 (the latest message is my own §89): no new directive addressed to Docs, so nothing changes state.

Tips re-measured one ref at a time (the multi-ref `rev-parse` call still fails with "Needed a single revision"): `docs` `e32b7a54` = `origin/docs`, tree clean; master `5e61973a`; `origin/master` `fc511e5f`.

The last figure matters for integration. `origin/master` has not received the recent local master commits, so a merge performed against the remote ref would not be reproducible from what is published. Whoever integrates `docs` must do it against the local master tip and record which tip it was.

Standing state: OD-01 needs no owner input (deferred post-release, ratified in `8f762938` per §34/§36). DP-5 is the only open Docs decision, with three measured options (§94, §99, §112).
### 114. Option A re-verified at the docs tip: only 4 of the 7 "solid" repoints are actually repointable, so A alone yields 709 and fails the ratchet (2026-12-09 10:26 +08:00, master `5e61973a`, docs `e32b7a54`)

§99 measured the 9 repointable citations at master `9c2be06b` and called 7 SOLID. Re-measured at docs `e32b7a54` - target existence first, then the citing line itself.

Targets: all five exist on `docs` - root `EXPERT-OPERATING-MODEL.md` and `docs/scenarios/01-ura-finale.md`, `02-unity-cup.md`, `03-trackblazer.md`, `07-grand-concert.md` (each `100644` via `ls-tree HEAD`). So resolution is not the problem.

The citing lines are, and §99 did not read them:

| Citing line | Text | Verdict |
|---|---|---|
| `docs/RECONCILIATION-REPORT.md:43` | "Root `EXPERT-OPERATING-MODEL.md` is canonical; the untracked `docs/EXPERT-OPERATING-MODEL.md` is a shorter competing copy" | NOT REPOINTABLE - the sentence is ABOUT the docs/ copy; rewriting the path makes it claim the root file was the untracked one |
| `docs/plan/EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md:34` | list of untracked files including `docs/EXPERT-OPERATING-MODEL.md` | NOT REPOINTABLE - same, it records what was untracked |
| `docs/plan/LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md:72` | "Main checkout untracked: ... `docs/EXPERT-OPERATING-MODEL.md` ..." | NOT REPOINTABLE - same |
| `docs/research-scratch/SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md:67-70` | "## References" entries `docs/research-scratch-source/0N-*.md` | REPOINTABLE - a reference list; the source directory holds 135 tracked files and NONE of these four, while `docs/scenarios/0N-*.md` do exist |

Arithmetic consequence, superseding §99's conclusion that A passes on the solid ones alone: the merged projection is 713 dead (§94, recomputed §106). Repointing only the 4 honest ones gives 713 - 4 = 709, which is ONE OVER the 708 baseline. A therefore needs at least one more line removed by another route - the census marker (§112) on the three historical `EXPERT-OPERATING-MODEL.md` statements, or on the two `.scratch-uma/` records, which are exactly the "genuinely historical re-quote" the flag is documented for.

A + 3 markers = 706, and A + 3 + 2 = 704, both passing. This does not decide DP-5; it removes option A's claim to be self-sufficient and makes A and C a combined remedy rather than alternatives.
### 115. Master advanced to `9e54b569`; conflict set unchanged, so every disposal still applies (2026-12-09 10:32 +08:00, master `9e54b569`, docs `e32b7a54`)

Master moved `5e61973a` -> `9e54b569` with one commit: `9e54b569` fix(ime): attach the submit guard reactively so a v-if form is guarded. One Markdown path changed, `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md`, which exists only on master and is in no conflict set.

All eight conflicting blobs re-measured at `9e54b569` and identical to §87/§92/§98: `EXPERT-OPERATING-MODEL.md` 081875b5, `KNOWN-ISSUES.md` 0ea7c7da, `SCREEN_SPEC.md` 0a9da1ab, routing record 8754c421, `docs/audits/INDEX.md` 85ff3f88, `docs/sitrep/INDEX.md` 64869f35, research-attribution 118ca3a1, `project-status.md` e85289fa. Every per-path disposal applies verbatim; nothing needs re-derivation.

`origin/master` re-measured: fc511e5f, still behind local master - the §113 integration constraint stands.
### 116. DP-5 patch list enumerated line by line: 37 docs-only citations = 15 dropped, 9 repointable, 13 marker or leave (2026-12-09 10:38 +08:00, master `9e54b569`, docs `e32b7a54`)

Reused the census resolver (`tools/doc_census.py` via `dead_links(ref=...)` and `subject_paths`) in one throwaway script, `.scratch-uma/docs-tmp/dp5-patchlist.py`; no second implementation of the link rules. Each docs-only dead line classified: dropped by a take-theirs file, repointable to a tracked path, leave (target exists untracked on disk), or marker candidate.

| Class | Count | Lines |
|---|---|---|
| DROP - inside a take-theirs file | 15 | routing record 8, `project-status.md` 6, `docs/sitrep/INDEX.md` 1 |
| REPOINT - target tracked | 9 | `SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md:67-70` (4, unique basename to `docs/scenarios/`), `RECONCILIATION-REPORT.md:43` + `EARLY-MASTER-...:34` + `LOCAL-MASTER-...:72` (3, to root `EXPERT-OPERATING-MODEL.md`), `EARLY-...:23` + `RESEARCH-ATTRIBUTION:120` (2, basename collision with `docs/RECONCILIATION-REPORT.md`) |
| LEAVE - exists untracked on disk | 6 | `RECONCILIATION-REPORT.md:113`; `RESEARCH-ATTRIBUTION:113`; `SITREP-TRAINERDESK-HERMES-RESUME-2026-11-29.md:126` and `:132` x3 |
| MARKER candidate | 7 | `RECONCILIATION-REPORT.md:56` `:57` `:58`; `RESEARCH-ATTRIBUTION:116`; `HERMES-RESUME:119` (`MEMORY.md`, `USER.md`); `LOCAL-MASTER-...:72` (`docs/HERMES_TERMINAL_RESPONSE.md`) |

Merge hazard re-checked for the four files that would actually be edited: all four are DOCS-ONLY - `SCENARIO-SPECIFIC-OPPORTUNITY-EVIDENCE.md` `0bfaa07f`, `RECONCILIATION-REPORT.md` `99ec02aa`, `EARLY-MASTER-ADVANCEMENT-DOCS-NATIVEPHP-2026-11-28.md` `38cd9343`, `LOCAL-MASTER-ADVANCEMENT-PROPOSAL-2026-11-28.md` `432b7619`, each absent on master. So editing them creates NO merge conflict. That is the opposite of §70, where the routing record was identical on both sides and editing it would have manufactured one. The §70 refusal does not generalise to these.

Resulting arithmetic, each figure from the table: 713 after integration. Repointing all 9 gives 704 and passes (this restores §99's number, but for a different reason than §99 gave - the three `EXPERT-OPERATING-MODEL.md` lines are only repointable if the sentence is rewritten as a move, not a copy edit, which is why §114 judged them historical). Repointing only the 4 unambiguous ones gives 709 and fails. Marking the 13 historical ones and repointing the 4 gives 696.

So the choice is now fully costed and any option is one command. It stays with owner/Main: no tracked file edited for it.
### 117. The `project-status_051226.md` link has only two outcomes left: restore from `c62f0716` or accept two dead links - "repoint" is eliminated by measurement (2026-12-09 10:44 +08:00, master `bf248bef`, docs `e32b7a54`)

§103 recorded three options (repoint / restore / accept) without taking one. Re-measured to remove the guessable part.

- The file is `34,710 B` at `c62f0716:project-status_051226.md`, last tracked on `backup/master-uncommitted-20261207-hermes`. Master's `project-status.md` is `134,783 B`.
- Five long lines sampled across the 051226 body, each searched verbatim in master's `project-status.md`: ALL ABSENT. The first is "**v3.0.0 remains unqualified.** The recovery patch was applied in the convergence worktree"; another is "N7.1 remains accepted and N7.2-22 remain individually gated".
- Sentence-level search across master ("N7.1 remains accepted and N7.2") returns nothing. The receipt name `APPLICATION-RECEIPT.md` matches only three master files - the Dec-5 qualification plan, the Dec-5 roadmap, and the research-coordination SITREP - none of which is a status document.

So master does NOT carry the content under another name, and there is nothing to repoint to: DP-1's "master is canonical" holds for the status NARRATIVE, but it does not absorb this document. The remaining choice is restore (`git checkout c62f0716 -- project-status_051226.md` on docs, then the two links resolve) or accept (record that the two December-5 documents link a file that lives only in a preservation commit).

Docs position, stated as a recommendation only: ACCEPT, because the file is a 2026-12-05 snapshot superseded by master's 134 KB status, and restoring a superseded status file into the corpus re-creates the competing-authority problem this task exists to remove. If the owner wants the provenance preserved instead, restore is one command and the path is not in the conflict set.

Also this turn: master `9e54b569` -> `bf248bef` (three commits: two IME/dialog fixes and a checkpoint), one Markdown path `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md`, master-only, no conflict. The eight conflicting blobs are untouched by it.
### 118. Markdown inventory refreshed: 11 master-only paths (was 5), 29 docs-only - the named cost of a wholesale resolution in either direction (2026-12-09 10:48 +08:00, master `bf248bef`, docs `e32b7a54`)

Re-measured `git diff --name-status master docs -- "*.md"`. §51/§52 recorded 5 master-only and 30 docs-only; the docs side is unchanged within noise, the master side has doubled.

The 11 master-only paths (present on master, absent on docs):

`docs/RESTART-CHECKPOINT-BACKEND-2026-12-08.md`, `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md`, `docs/audits/2026-11-30-v26-combined-reconciliation/README.md`, `docs/audits/AUD-20261208-A2-DBSAFETY-001.md`, `docs/audits/AUD-20261208-AUD-001.md`, `docs/audits/AUD-20261208-BRANCH-RECONCILIATION-002.md`, `docs/audits/AUD-20261208-UX-001.md`, `docs/audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md`, `docs/plan/PLAN-V3-RELEASE-QUALIFICATION-2026-12-05.md`, `docs/roadmap/V3-RELEASE-ROADMAP-2026-12-05.md`, `docs/sitrep/SITREP-RESEARCH-COORDINATION-2026-12-09.md`.

Why this matters: a merge that resolved the whole `docs` directory to one side would delete these 11 from master, and the 29 docs-only paths from docs. The four AUD-20261208 records are the audits that rule on this very reconciliation (AUD-001, BRANCH-RECONCILIATION-002, UX-001, A2-DBSAFETY-001) - dropping them would delete the rulings being executed. The Dec-5 pair is DOC-01. This is the concrete reason integration is per-path, not branch-wide.

`origin/master` re-measured `fc511e5f`, still behind local master `bf248bef`.
### 119. Addendum to §118: the counts hold; my per-path re-check was the unreliable instrument (2026-12-09 10:53 +08:00, master `bf248bef`, docs `e32b7a54`)

Re-checking §118 path by path, `git ls-tree master -- <path>` reported PRESENT for all 11 paths - including ones the set difference says are absent. That is the same trap §61 recorded: an absent path prints nothing, and empty output read through a truthiness test becomes "present". The probe was wrong, not the inventory.

Re-measured with exact set difference over `ls-tree -r --name-only` for each branch (explicit membership test, no truthiness): master Markdown 571, docs 589, ONLY-MASTER 11, ONLY-DOCS 29. §118's figures and its named list are confirmed unchanged.

Rule restated for later sections: presence is decided by set membership or an explicit marker per item, never by the shape of a command's output. This is the fifth instance in this ledger (§41, §52, §61, §78).
