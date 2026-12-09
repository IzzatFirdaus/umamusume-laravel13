# Additive errata — AUD-20261128-002 and TECH-20261128-001

Date: 2026-11-30. Original findings, filenames and evidence are preserved; nothing here rewrites them. Each entry states the original claim, the verified correction, and the check used.

## Genuine reporting discrepancies (5)

**E-1 — severity tally.** `TECH-20261128-001/README.md` states eleven High or Medium findings. Counted from the register: High = TECH-001, 002, 006 (3); Medium = 003, 004, 005, 007, 010, 013, 014, 015, 017 (9). Total 12.

**E-2 — TECH-013 property count.** Title says ten Inertia props; the table enumerates 12 props; 11 are genuinely unconsumed. `BuildTarget.vue:71` mentions `scenarioCaps` only in a comment, which is not consumption. README's "eight pages" is 9 enumerated pages; `coverage-and-method.md` says 11 pages with prop drift.

**E-3 — TECH-014 assertion claim.** "Every one of them passes its feature test" and "eight pages" overstate the evidence: 6 assertions across 5 props are enumerated (`CareerRaceDecisionTest`, `SnapshotEntryTest`, `SnapshotTraineeIdentityTest`, `CareerReferenceEnrichmentTest`, `SeededProvenanceNoteRefreshTest`, `TeamRaceCountdownTest`).

**E-4 — Vue inspection count.** `coverage-and-method.md` §2 claims 26 Vue files read; §4 enumerates 31 (7 setup + 4 shared + 7 finding-linked + 13 finding-linked components).

**E-5 — TECH-016 handler count.** "GET safety for the six setup steps" lists 7 `markVisited` call sites. Six distinct steps; step 2 is written by both `TraineeSelectController:78` and `TraineeProfileController:82`.

## Retractions (2)

**R-1 — "F10 cites a non-existent path".** Raised 2026-11-30 in `evidence-review-v27-frontend.md` and MCP #708/#709. Verified false: `AUD-20261128-002-F10` cites `Catalog/Show.vue`, and TECH-008 cites `resources/js/pages/Catalog/Show.vue:277-283`, which exists. No erratum. The claim is withdrawn.

**R-2 — "TECH-010 cites a non-existent path".** Raised 2026-11-30 (MCP #672/#674). Verified false: TECH-010 cites `app/Services/Career/TeamPanelBuilder.php:1010-1014`, which exists and matches. The `careerCountdownCopy.ts` path came from my own note, not from either register. Withdrawn.

## Standing corrections (unchanged, restated for the relocated record)

- TECH-010 disposition: candidate `88d52972` carries the R05 wording (`reached`, both readings); frontend `4c11f4f4` predates it. Do not port the older `secured` wording.
- TECH-017 acceptance #657 is bound to `4488d5c8` / tree `c9a17fa2`; later deliveries `190ece24` and `8c5edab9` required their own verification (granted by #682 and the OD-V27-09 reproduction).
- `project-status.md` had no V2.6/V2.7 section before this relocation; adoption is additive at §12.8.

**E-6 - evidence-review-v27-frontend.md summary overstates its own table.** Line 74 states "Eleven findings are source-corrected at `ec08be7d`" and in the same sentence says "F07 remains Backend-owned". The table at :23-35 has eleven rows, ten marked corrected in source and F07 marked "still present". `evidence-review-v27-ux.md:36` states it correctly: "F01-F06 and F08-F11 source-corrected at `ec08be7d`. F07 Backend-owned, still present." The correct count is ten; the :74 sentence should read ten. The section heading at :21, "the eleven historical findings", is correct and unchanged - it counts findings, not corrections. No finding status changes: F07 stays open and Backend-owned.
