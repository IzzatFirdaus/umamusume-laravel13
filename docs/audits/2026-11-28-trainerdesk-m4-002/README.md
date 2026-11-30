# TrainerDesk frontend product audit — final report
## 1. Identity
AUD-20261128-002 · 2026-11-28 UTC · M4 with A11y, M2 screens and M3 workflows. Local TrainerDesk on `http://127.0.0.1:8000`; master `cae5068e17fd310861e0f13cf9138358b3856b48`. Direct Playwright Chromium 153.0.8010.12; compiled Vite assets, initial served manifest matched disk. Working tree shared and dirty. Findings refer to observed builds and fixtures, not a clean release artifact. [Baseline](evidence/baseline.md) · [Reference register](reference-register.md).
## 2. Executive summary
**Authorised audit complete. Product acceptance withheld.** Eleven confirmed findings, all High confidence: eight Nielsen 2, three Nielsen 1; none 3 or 4. First fix Cancel on the delete screen: it returns 404 instead of returning the Trainer to the career. Then fix inaccessible Legacy controls and list structure, unreliable reward certainty and ambiguous record identity. No domain mutation, provisioning, remediation or release qualification performed.
## 3. Scope and coverage
|Item|Final accounting|
|---|---|
|Pages|58/58 accounted for; 51 rendered at least once; seven wizard pages S-005–S-011 source-only. 11 FAIL, 47 BLOCKED for full acceptance, no PASS.|
|Shared surfaces|5/6 observed, setup shell C-04 blocked.|
|Workflows|12/12 mapped and partially assessed; no end-to-end write-dependent acceptance.|
|Error documents|404 rendered and recovery links tested; 419 and 500 source-only.|
|Themes and sizes|Batch light/dark, 320/390/768/1280; EVA01 sampled only on Dashboard. State coverage varies.|
[Individual dispositions](evidence/final/dispositions.md) · [Coverage matrix](coverage-matrix.md). Do not sum overlapping batches as unique pages.
## 4. Evidence status and limits
RENDERED_EVIDENCE = PARTIAL. Batch evidence supersedes dated source-only checkpoints only for measured states. F01 has both source and rendered evidence, not seven verified live manifestations. F02–F11 have rendered evidence. Historical reports, passing scans and current source alone do not prove fixes. [Accessibility conclusion](evidence/final/accessibility.md). Sixty-four retained PNGs; no previous screenshots replaced in consolidation.
## 5. Findings
All entries below refer to the single [canonical register](findings-register.md) for reproduction, scope, rules, cause, ownership and acceptance tests.

|ID|Observed issue|Severity|
|---|---|---:|
|F01|Unexplained unrecorded team values|2|
|F02|Dashboard disclosure target only 16px high|1|
|F03|Shop-rotation hint describes software, not the input constraint|1|
|F04|Cancel on delete confirmation returns 404|2|
|F05|Malformed result term/value groups|2|
|F06|Unity Cup countdown calls estimated reward secured|2|
|F07|Distinct Veterans share selection names and comparison headings|2|
|F08|Guest-parent checkboxes have no accessible name|2|
|F09|Builder ancestry and spark items lack list context|2|
|F10|Voice actor appears under ambiguous Romanisation heading|1|
|F11|Race review presents trainee-specific match instructions|2|

**Positive evidence:** mobile More restored focus; normal-size page sweeps and sampled native zoom showed no document-wide horizontal overflow; no-match searches gave recovery guidance. Matching linked completed career and Veteran agreed on all five final stats. One logged turn and imported standing at turn 67 describe different facts. Six normal plus five Extreme bursts equals eleven; the disputed point is eligibility, not addition. [Cross-page analysis](cross-page-analysis.md) · [Domain checks](domain-accuracy.md).
## 6. Unmeasured register
Setup GETs themselves write `career.setup.visited`; none opened. Other gaps: absent live Trackblazer/Concert careers, nonempty transfers, multi-run Legacy comparison, real save/undo/recovery, full AT/contrast/focus and EVA01 journey. [Outstanding checks](unmeasured-register.md).
## 7. Conflict and gap log (not findings)
House 44px targets are not WCAG 2.5.8. Extra scrolling with enlarged text is not proof of lost function. Domain corpus is a dated reference; publisher disagreements remain explicit. F07 not extended to Legacy without matching evidence. Similar surface symptoms do not establish a common component cause. [Conflict register](conflict-and-gap-register.md).
## 8. Recommendations
First repair F04; prioritise F08/F09/F05 accessibility and F06/F07 decision/identity, then F01/F11, then minor F02/F03/F10. See [roadmap](remediation-roadmap.md) and [historical status](regression-register.md). Require independent retests at the delivered build and authorised disposable records before claiming flow closure. No broad redesign justified.
## 9. Change-audit re-check (M1 only)
N/A: independent product audit, not remediation verification.
## V2.6-AUD reconciliation (2026-11-30)

Candidate-relative disposition of F01–F11 and the separate TECH-017 evidence: [reconciliation-v26.md](reconciliation-v26.md). Historical findings are not candidate acceptance; master is unchanged at `cae5068e`.

## 10. Exit checklist

Scope accounting, canonical deduplication, measured evidence and links reconciled. Historical material retained in [pre-final master](README-before-final.md). Assignment closed with declared limitations. Neither all M2/M3 acceptance checks nor WCAG 2.2 AA conformance established. No release sign-off.
