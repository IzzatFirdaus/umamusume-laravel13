# Advisor Evidence Matrix

## Purpose
Traceable research matrix classifying each advisor opportunity as: existing defect, evidence gap, approved enhancement, proposed expansion, or unsupported mechanic. Each row includes source URLs, retrieval dates, Global/JP applicability, and observable acceptance criteria.

## Row Format
| Decision-Rule ID | Applicable Scenario | Required Input Observations | Existing Implementation Relationship | Source URLs & Retrieval Dates | Global / JP Applicability | Evidence Classification | Known Disagreements | Expected Recommendation Behaviour | Missing-Data Behaviour | Observable Acceptance Criteria | Responsible Implementation Expert | Required Owner Decisions |
|---|---|---|---|---|---|---|---|---|---|---|---|---|

## Existing Rows

### RD-001: Energy Below Advisory Line => Rest
- **Decision-rule ID**: RD-001
- **Applicable scenario**: All scenarios with Energy < 50 and build target
- **Required input observations**: Energy state (exact/band/unknown), Energy value (if exact), build_target, deficits per stat
- **Existing implementation**: `TrainerAdvisor::bandAdvice()` — low band => Rest + (witHasDeficit ? WIT : null)
- **Source URLs**: 
  - `config/advisor.php` advisory_threshold=50, source=GameWith 2023-02-25/verified_at=2026-11-02, confidence=current
  - `docs/adr/0001-lift-no-prediction-nongoal-for-energy-guidance.md` §2, §3
  - `docs/UMAMUSUME_REFERENCE.md` §1.1.5, §2.4
- **Retrieval dates**: 2026-11-02 (config), 2026-09-27 (ADR), 2026-11-12 (REFERENCE)
- **Global / JP applicability**: Global (config is framework-default); JP observations noted separately
- **Evidence classification**: Corroborated — config constant + ADR §2 + REFERENCE §1.1.5 all support
- **Known disagreements**: Rest modal: GameWith n=3833 modal +50 vs Kamigame different figure; maintained as separate source attribution
- **Expected recommendation behaviour**: Rest advised when Energy < 50 advisory line; Wit as alternative when witHasDeficit true
- **Missing-data behaviour**: If Energy === null => no band/no recommendation/no Energy-containing absence; if EnergyState::Band => bandAdvice path; if EnergyState::Unknown => absence explained, options still offered
- **Observable acceptance criteria**: Low band => Rest labeled; band text "Low band" renders; absence null but options non-empty; reason sentences name the band
- **Responsible implementation Expert**: Docs (Technical Documentation Engineer)
- **Required owner decisions**: None — behavior is established and versioned via config constants

### RD-002: Energy At/Above Advisory Line with Target => Largest Deficit
- **Decision-rule ID**: RD-002
- **Applicable scenario**: All scenarios with Energy >= 50 and build_target set
- **Required input observations**: Energy value, energy_state, build_target targets per stat, latest TurnEntry stats, deficits
- **Existing implementation**: `TrainerAdvisor::rank()` rule 4 + `largestDeficit()` + `bandAdvice()` at/above branch
- **Source URLs**: 
  - `config/advisor.php` advisory_threshold=50, rest_recovery [50/70/30], session_cost [17,28], wit_cost 0, source dates as above
  - `docs/adr/0001-lift-no-prediction-nongoal-for-energy-guidance.md` §4 (target-based recommendation via ADR-0020)
  - `docs/UMAMUSUME_REFERENCE.md` §1.1.5, §2.4
- **Retrieval dates**: same as RD-001
- **Global / JP applicability**: Global default; JP stat caps differ (Speed 1200/Stamina 1900/Power 1200/Guts 1200/Wisdom 1500 vs Global 1400×5)
- **Evidence classification**: Corroborated — config constants + ADR §4 + REFERENCE §1.1.5 all support
- **Known discrepancies**: 
  - Stat caps differ: Global 1400×5 vs Trackblazer non-Global cap values per UMAMUSUME_REFERENCE.md §2.2.1
  - Rest recovery: GameWith modal +50 vs Kamigame different; maintained as separate source
- **Expected recommendation behaviour**: At/above advisory line => largest deficit against target ranks first; tie broken by stat matrix order (Speed > Stamina > Power > Guts > Wit)
- **Missing-data behaviour**: If target === null => no ranking, return "No build target is set" absence; if Energy === null => no band, "Energy is not recorded" prose; if band === 'low' => Rest despite being >= numeric threshold (band takes precedence per UMAMUSUME_REFERENCE.md)
- **Observable acceptance criteria**: Largest deficit stat named; deficit closed value printed; reason sentence "X is Y below target"; options ship with reason lines for each stat
- **Responsible implementation Expert**: Docs
- **Required owner decisions**: None — behavior established via config + code

### RD-003: Energy At/Above Advisory Line with No Target => No Ranking
- **Decision-rule ID**: RD-003
- **Applicable scenario**: All scenarios with Energy >= 50 but no build_target
- **Required input observations**: Energy value, energy_state, no build_target
- **Existing implementation**: `TrainerAdvisor::rank()` rule 3 => return [$band, null, null, "No build target is set"]
- **Source URLs**: same as RD-002
- **Retrieval dates**: same
- **Global / JP applicability**: Global default
- **Evidence classification**: Corroborated
- **Known disagreements**: None specific
- **Expected recommendation behaviour**: "No build target is set for this run, so there is no target to rank the options against."
- **Missing-data behaviour**: If target entered later => recommendation re-evaluated; if never entered => absence stands for run duration
- **Observable acceptance criteria**: Advisory threshold printed; "No build target is set" absence text; no options with deficit-based reasons
- **Responsible implementation Expert**: Docs
- **Required owner decisions**: None

### RD-004: Energy Not Recorded => No Band, No Recommendation
- **Decision-rule ID**: RD-004
- **Applicable scenario**: All scenarios where Energy was not recorded for the turn
- **Required input observations**: energy === null, energy_state may be Unknown, no energy_band
- **Existing implementation**: `TrainerAdvisor::rank()` rule 1 + `advise()` band-check + `NextDecision::refusal()` Energy missing
- **Source URLs**: 
  - `app/Enums/EnergyState.php` Exact/Band/Unknown enum
  - `docs/adr/0024-energy-state-exact-band-unknown.md`
  - `docs/UMAMUSUME_REFERENCE.md` §1.1.6 (Energy recording convention)
- **Retrieval dates**: EnergyState enum 2026-09-27; ADR-0024 2026-10-09; REFERENCE ongoing
- **Global / JP applicability**: Global mechanic; JP client may show band where tool reads unknown
- **Evidence classification**: Corroborated — EnergyState enum + ADR-0024 + REFERENCE §1.1.6 all support three-way distinction
- **Known disagreements**: 
  - Prior to ADR-0024: every absence collapsed to N/A; walk (2026-10-09) measured consequence of that assumption
  - Band vs numeric: "I read 66" vs "I read a level near a third" vs "I did not read it" are three different statements
- **Expected recommendation behaviour**: "Energy is not recorded for this run, so there is no band to read." Options still offered; absence explained, not refused
- **Missing-data behaviour**: If energy recorded later => bandAdvice or rank path engages; if unknown persists => "Energy: Not recorded" label; options always non-empty per test assertions
- **Observable acceptance criteria**: Energy label "Not recorded"; state "unknown"; advisor absence non-null; options non-empty; reasons for each action where applicable
- **Responsible implementation Expert**: Docs
- **Required owner decisions**: None — ADR-0024 owner ruling 2026-10-09 closed the §11 compliance gap

### RD-005: Wit as Alternative Below Advisory Line
- **Decision-rule ID**: RD-005
- **Applicable scenario**: Energy < 50, witHasDeficit true, no Extreme Spirit Burst/race alternatives
- **Required input observations**: Energy < 50, energy_state, deficits including wit deficit, witHasDeficit true
- **Existing implementation**: `TrainerAdvisor::bandAdvice()` => Rest + WIT; `rank()` => [$band, self::REST, self::WIT, null]; options ship Wit with RiskNotMeasured band
- **Source URLs**: 
  - `config/advisor.php` wit_cost 0, source Game8 2026-09-10
  - `docs/adr/0001-lift-no-prediction-nongoal-for-energy-guidance.md` §3 (Wit band = RiskNotMeasured, not Safe/Danger)
  - `docs/UMAMUSUME_REFERENCE.md` §1.1.5 (priority cascade: Extreme Spirit Burst > Wit training > Scheduled race > Rest)
  - `tests/Feature/TrainerAdvisorTest.php` wit band test cases
- **Retrieval dates**: config 2026-11-02; ADR-0001 2026-09-27; REFERENCE 2026-11-12; tests ongoing
- **Global / JP applicability**: Global mechanic; Wit discipline identical across servers
- **Evidence classification**: Corroborated — config + ADR §3 + REFERENCE §1.1.5 + test assertions all support
- **Known disagreements**: 
  - Wit band: RiskNotMeasured not Safe/Danger; sources leave exemption unsettled per ADR-0001 §3
  - Wit tile renders percentage only when non-zero per client observation; blank is rendering fact not zero
  - Per-discipline failure rates (Guts 5%/Speed 3%/Power 2%/Stamina 1%) from single turn capture 2026-07-18; one read only
- **Expected recommendation behaviour**: Below advisory line => Rest primary, Wit as alternative when witHasDeficit; Wit band = RiskNotMeasured (not a third Energy band)
- **Missing-data behaviour**: If wit deficit = 0 => Wit alternative null; if Energy recorded as band 'low' => Wit still offered if witHasDeficit; if EnergyState::Unknown => Wit offered if witHasDeficit (absence explained)
- **Observable acceptance criteria**: Wit option ships with reason "Wit costs 0 Energy and you are at X"; band text "Risk not measured" on Wit option; no third Energy band ("highly dangerous below 30")
- **Responsible implementation Expert**: Docs
- **Required owner decisions**: None — behavior established; do not invent numerical Wit failure risk or present as bare UI copy

### RD-006: Extreme Spirit Burst Priority Over Wit Training
- **Decision-rule ID**: RD-006
- **Applicable scenario**: When Extreme Spirit Burst is available, takes priority over Wit training in evaluateAlternatives() cascade
- **Required input observations**: has_extreme_burst true, energy state, available_trainings, has_zero_energy_race
- **Existing implementation**: `TrainerAdvisor::evaluateAlternatives()` — first check: if $hasExtremeBurst return train/Extreme Spirit Burst
- **Source URLs**: 
  - `app/Services/Advisor/TrainerAdvisor.php` evaluateAlternatives() method, lines 113-116
  - `docs/adr/0001-lift-no-prediction-nongoal-for-energy-guidance.md` §2 (Extreme Spirit Burst 0% failure rate)
  - `docs/UMAMUSUME_REFERENCE.md` §1.1.5 (priority cascade order)
- **Retrieval dates**: code 2026-11-02 (current); ADR-0001 2026-09-27; REFERENCE 2026-11-12
- **Global / JP applicability**: Global mechanic; Extreme Spirit Burst availability may differ by scenario
- **Evidence classification**: Corroborated — code implementation + ADR §2 + REFERENCE §1.1.5 all support
- **Known disagreements**: 
  - eXtreme Spirit Burst / support effect ID 31 / Good-Luck Charm: three separate mechanics; do not connect (corrected deficiency)
  - evaluateAlternatives() is test-only; not called in application runtime code path (active flow uses advise() → rank() → bandAdvice()/options())
- **Expected recommendation behaviour**: If has_extreme_burst true => Extreme Spirit Burst recommended; cascade does not proceed to Wit/race/Rest
- **Missing-data behaviour**: If has_extreme_burst false => cascade proceeds to next rule; if variable per turn => evaluated from turn state each advisory cycle
- **Observable acceptance criteria**: "An Extreme Spirit Burst tile is available. It has a 0% failure rate regardless of energy." as reason line; Extreme Spirit Burst as recommended action; Wit/race/Rest not offered when Extreme Spirit Burst available
- **Responsible implementation Expert**: Docs (verified; code in TrainerAdvisor.php)
- **Required owner decisions**: None — cascade order is versioned in code and ADR

### RD-007: Rest Recovery Sentence Names Modal + Failure Tier
- **Decision-rule ID**: RD-007
- **Applicable scenario**: When Rest is recommended, recovery sentence must name both modal (+50) and failure (+30) tiers
- **Required input observations**: rest_recovery constant with tiers['modal'], tiers['big_success'], tiers['failure']
- **Existing implementation**: `TrainerAdvisor::reason()` REST branch + `NextDecision::restRecoveryRow()` — names modal first, then big_success, then failure
- **Source URLs**: 
  - `config/advisor.php` rest_recovery [50/70/30], source GameWith 2026-09-25, verified_at=2026-11-02
  - `docs/adr/0001-lift-no-prediction-nongoal-for-energy-guidance.md` §13.3 (sentence must name both modal and failure)
  - `docs/UMAMUSUME_REFERENCE.md` §1.1.6 (rest recovery convention)
- **Retrieval dates**: config 2026-11-02; ADR-0001 §13.3 2026-09-27; REFERENCE 2026-11-12
- **Global / JP applicability**: Global mechanic; JP rest recovery may differ (noted as separate source)
- **Evidence classification**: Corroborated — config + ADR §13.3 + REFERENCE §1.1.6 all support naming both tiers
- **Known deficiencies (corrected)**: Previously printed +30 as norm; corrected to +50 modal with +30 failure named alongside (per UMAMUSUME_REFERENCE.md:284 and test correction 2026-11-06)
- **Expected recommendation behaviour**: "Rest recovers +50 Energy in the common case, and +70 on a big success, and +30 on failure." — failure tier never quoted as norm
- **Missing-data behaviour**: If rest_recovery constant missing => fallback to oldest known values; if tiers map missing => single-modal sentence only
- **Observable acceptance criteria**: Sentence names all three: modal, big_success, failure; failure tier not presented as the common case; no "Rest recovers +30 Energy" as bare copy
- **Responsible implementation Expert**: Docs
- **Required owner decisions**: None — sentence format versioned via config rest_recovery tiers

### RD-008: Wit Cost 0, Always Full Energy
- **Decision-rule ID**: RD-008
- **Applicable scenario**: Wit training always enters at full Energy; 0 Energy cost
- **Required input observations**: wit_cost = 0, Energy state, trainee Energy before/after
- **Existing implementation**: `TrainerAdvisor::witCost()` => 0; `energyAfter(WIT)` => min(100, energy + 0) = energy; `options()` => band = RiskNotMeasured for Wit
- **Source URLs**: 
  - `config/advisor.php` wit_cost 0, source Game8 2026-09-10, verified_at=2026-11-02
  - `app/Services/Advisor/TrainerAdvisor.php` witCost() method, energyAfter() WIT branch
  - `docs/UMAMUSUME_REFERENCE.md` §1.1.5 (Wit training 0 energy cost)
  - `tests/Feature/TrainerAdvisorTest.php` Wit cost and band tests
- **Retrieval dates**: config 2026-11-02; code 2026-11-02; tests ongoing
- **Global / JP applicability**: Global mechanic; Wit discipline identical
- **Evidence classification**: Corroborated — config + code + REFERENCE + tests all support 0 cost and full Energy entry
- **Known disagreements**: 
  - "Wit entering at full Energy = proof of zero failure risk": incorrect; Wit band = RiskNotMeasured, exemption unsettled per ADR-0001 §3
  - Numerical failure rate for Wit per discipline: client-observed single-turn rates only (Guts 5%/Speed 3%/Power 2%/Stamina 1%), not fixed for all runs
- **Expected recommendation behaviour**: Wit cost 0 Energy; enters at full Energy; band = RiskNotMeasured; recommended when Energy < 50 and witHasDeficit true
- **Missing-data behaviour**: If wit_cost constant missing => undefined; if EnergyState::Unknown => Wit still evaluable if wit in deficits
- **Observable acceptance criteria**: Wit option shows cost "0 Energy"; reason includes "Wit costs 0 Energy"; band text "Risk not measured"; no claim that Wit always recovers full Energy (it enters at full, not recovers)
- **Responsible implementation Expert**: Docs
- **Required owner decisions**: None — behavior established via config + code + tests

## Missing-Data Behaviour Summary
| Rule | Energy null | EnergyState::Band | EnergyState::Unknown |
|---|---|---|---|
| rank() | no band, absence prose | band comparison proceeds | "Energy is not recorded" prose |
| bandAdvice() | N/A (band required) | low/high band logic | Rest advised, options offered |
| advise() | bandAdvice path | bandAdvice path | absence explained, options non-empty |
| NextDecision::refusal() | NOT_ENOUGH: ['Energy'] | NO_SUITABLE if all deficits 0 | NOT_ENOUGH: ['Energy'] |
| energyAfter() | null returned | min(100, energy + cost) | depends on energy_state |

## Acceptance Criteria Matrix
| RD-ID | Low band | At/above + target | At/above + no target | Energy null | Wit deficit below line |
|---|---|---|---|---|---|
| RD-001 | Rest advised | N/A | N/A | N/A | Rest + WIT alternative |
| RD-002 | N/A | largest deficit | N/A | N/A | N/A |
| RD-003 | N/A | N/A | "No build target" | N/A | N/A |
| RD-004 | N/A | N/A | N/A | "No band to read" | N/A |
| RD-005 | Rest + WIT | N/A | N/A | N/A | Rest + WIT |
| RD-006 | EB if available | N/A | N/A | N/A | N/A |
| RD-007 | modal+failure sentence | N/A | N/A | N/A | N/A |
| RD-008 | Wit cost 0 | N/A | N/A | N/A | Wit evaluable |

## References
- `config/advisor.php` constant set with source and verified_at for each entry
- `app/Services/Advisor/TrainerAdvisor.php` — advise(), rank(), bandAdvice(), evaluateAlternatives(), witCost(), restRecovery(), sessionCost(), thresholds
- `app/Services/Advisor/NextDecision.php` — build(), refusal(), priority(), recommended(), alternatives(), why(), switchIf()
- `app/Enums/EnergyState.php` — Exact/Band/Unknown enum
- `docs/adr/0001-lift-no-prediction-nongoal-for-energy-guidance.md`
- `docs/adr/0024-energy-state-exact-band-unknown.md`
- `docs/UMAMUSUME_REFERENCE.md`
- `tests/Feature/TrainerAdvisorTest.php` — 23 test cases
- `docs/research-scratch-source/` scenario-specific references