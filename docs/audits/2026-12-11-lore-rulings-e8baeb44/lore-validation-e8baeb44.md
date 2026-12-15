# Candidate-bound lore validation

- Candidate commit: `e8baeb4431c59f02c7689bbf03f10f5886132d9a`
- Candidate tree: `c335250d9701794f717a6865035b6e8d9f16d6d0`
- Validation: **PASSED**
- Checks passed: 32/32
- Qualification: report-only lore evidence; TrainerDesk release remains NOT QUALIFIED.

## Fresh gate evidence

| Mode | Exit | Hits | Exempt lines | Bounded lines | Report SHA-256 |
|---|---:|---:|---:|---:|---|
| docs | 0 | 695 | 72 | 218 | `91d19f3c674b0856620708c8fcf14503da56f25116de6afd9151010744449b73` |
| code | 0 | 451 | — | — | `e054dab42ad480d8ef60826d5f7291d1d29bf7dfa52d60b4dea66cdd388c7e6d` |

Fresh outputs match candidate-bound captures byte-for-byte.

## Count reconciliation

| Measure | Baseline/history | Current | Delta | Evidence class |
|---|---:|---:|---:|---|
| Docs hits vs AGENTS.md §9 baseline | 478 | 695 | +217 | historical baseline; current direct |
| Docs exempt lines vs AGENTS.md §9 baseline | 75 | 72 | -3 | historical baseline; current direct |
| Code hits vs AGENTS.md §9 baseline | 182 | 451 | +269 | historical baseline; current direct |
| Docs hits vs fad67ee8 candidate | 695 | 695 | 0 | historical/reconstructed |
| Code hits vs fad67ee8 candidate | 448 | 451 | +3 | historical/reconstructed |

## 448-to-451 attribution

| Path | Line | Term | Source |
|---|---:|---|---|
| `resources/js/pages/Career/SkillsPlanner.vue` | 194 | `planned` | Planned rows the server did not price. Their presence blocks commitment; null is never zero. |
| `tests/Feature/CareerSkillsPlannerSpendParityTest.php` | 167 | `planned` | assertStringContainsString eligible planned total |
| `tests/Feature/CareerSkillsPlannerSpendParityTest.php` | 183 | `planned` | preg_match planned refusal total |

Historical 448-row set was reconstructed from clean candidate Git tree; original historical report artifact was inaccessible.

## Ledger coverage

| Mode | Rows | Class 1 | Class 2 | Class 3 | Class 4 | UNEXPLAINED | Binary |
|---|---:|---:|---:|---:|---:|---:|---:|
| docs | 695 | 31 | 216 | 14 | 6 | 428 | 14 |
| code | 451 | 3 | 65 | 9 | 0 | 374 | 1 |

- Combined ledger: 1,146 exact report rows; duplicate positions preserved.
- Every row has one non-empty single-line ruling.
- Unsupported evidence remains `UNEXPLAINED: Guardian ruling required`.
- All 15 binary hits are compressed-byte collisions with direct byte/provenance evidence; none supports C-4 classes 1–4.

## Candidate and scope checks

- HEAD: `e8baeb4431c59f02c7689bbf03f10f5886132d9a`
- Tree: `c335250d9701794f717a6865035b6e8d9f16d6d0`
- Direct parent: `e64f0a154adc886c3feb9caf4e2c093e9b1a1284`
- `origin/master`: `70d44337659e0f27e5fe66bf9e26121c20221dc6` (unchanged)
- Integration worktree tracked status: empty.
- Commit paths: exactly `tests/Feature/PreseasonRoundTest.php` and `tests/Feature/RosterMemberTest.php`.
- Acceptance artifact names candidate commit and tree.

## Limits

- Lore gate is report-only and always exits 0; exit 0 is not zero hits and not C-4 acceptance.
- No rendered-behavior, accessibility-conformance, WCAG, containment, or release-qualification claim.
- TrainerDesk release remains NOT QUALIFIED.
