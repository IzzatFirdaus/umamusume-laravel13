# Global Gameplay Evidence for Recommendation Rules

## Overview
This document gathers independently sourced gameplay observations that inform the TrainerAdvisor recommendation engine's priority cascade and Energy/advisory logic. All entries are sourced with server, date, and confidence flags. No numeric estimates are presented as game facts per ADR-0001 §3-4.

## Energy Advisory Threshold (50)
- **Source**: `config/advisor.php` `advisory_threshold` = 50 (qualitative only, verified_at=2026-11-02, confidence=current)
- **Meaning**: Below 50 => Rest advised; at/above 50 => rank largest deficit against build target
- **Scope**: Energy guidance only per ADR-0001 §2; does not apply to race outcomes
- **Note**: Qualitative band label; no numeric curve or probability table published

## Rest Recovery
- **Modal (common case)**: +50 Energy per GameWith 2026-09-25 (n=3833), verified_at=2026-11-02, confidence=current
- **Big success**: +70 Energy per same source
- **Failure tier**: +30 Energy per same source, named alongside modal per UMAMUSUME_REFERENCE.md:284
- **Important**: Do not quote failure tier as the norm; the sentence must name both modal (+50) and failure (+30) (corrected deficiency: rest recovery display from failure tier as norm to modal +50 with +30 failure named alongside)
- **JP source (Kamigame 2026-07-20)**: Different modal figure; maintained as separate source attribution

## Wit Training
- **Energy cost**: 0 (Game8 2026-09-10, verified_at=2026-11-02, confidence=current)
- **Behavior**: Always enters at full Energy per UMAMUSUME_REFERENCE.md §1.1.5
- **Band**: `RiskNotMeasured` not Safe/Danger per ADR-0001 §3 test assertion; Wit tile renders percentage only when non-zero
- **Per-discipline failure rates (client-observed, single turn capture 2026-07-18)**: Guts 5%, Speed 3%, Power 2%, Stamina 1%
- **Important**: One turn is one read; does not establish per-discipline figure fixed for all runs or that Wit never fails
- **Wit enters at full Energy**: This means band would assert unwarranted exemption; sources leave exemption unsettled; Wit is `RiskNotMeasured`, not Safe

## Extreme Spirit Burst
- **0% failure rate on own facility per ADR-0001 §2**
- **Mechanic**: Separate from support effect ID 31 (Wit Friendship Recovery) and Good-Luck Charm (40 coins, sets failure rate to 0% for 1 turn)
- **Three separate mechanics documented distinctly**: Do not connect as supporting one another (corrected deficiency: Extreme Spirit Burst / support effect ID 31 / Good-Luck Charm: three separate mechanics, do not connect)

## Scheduled Race
- **0 energy cost** per evaluateAlternatives() cascade
- **Provides stat/fan gains** per gameplay observation
- **Not systematically supported** as a current-turn training opportunity without producer/persisted evidence

## session_cost
- **Range**: [17, 28] Energy per config/advisor.php
- **Source**: GameWith 2023-02-25, verified_at=2023-02-25, confidence=stale
- **Note**: Range stays one because it scales with facility level this tool does not track

## Wit Cost
- **Value**: 0 per config/advisor.php, Game8 2026-09-10, verified_at=2026-11-02, confidence=current

## Consecutive-Race Consequences
- **JP source (Kamigame 2026-07-20)**: STALE source; applies to independent training mode, not career training loop
- **Do not treat unverified threshold as maximum for career loop** (corrected deficiency: consecutive-race claim: verified JP STALE, applies to independent training mode only)

## Stat Caps and Build Targets
- **Post-rework flat cap**: 1400 base + 200 cap_bonus = 1400 across all five stats per UMAMUSUME_REFERENCE.md §2.2.1
- **URA Finale**: 1400×5
- **Grand Concert**: 1600/1300/1300/1500/1300 over 1200 base
- **Trackblazer**: 1200×5 Global (non-Global: Speed 1200, Stamina 1900, Power 1200, Guts 1200, Wisdom 1500)

## Priority Cascade (evaluateAlternatives)
1. Extreme Spirit Burst (0% failure rate)
2. Wit training (0 energy cost, recovers small amount)
3. Scheduled race (0 energy cost, provides stat/fan gains)
4. Rest (fallback when energy < 50 and no alternatives)

## Known Disagreements / Single-Source Flags
- Rest modal: GameWith n=3833 vs Kamigame (different figure); maintained as separate attributions
- Per-discipline failure rates: Single turn capture 2026-07-18; one read only
- Consecutive-race: JP STALE, applies to independent training mode only
- Extreme Spirit Burst / Support Effect ID 31 / Good-Luck Charm: three separate mechanics

## References
- `config/advisor.php` constant set with source and verified_at for each entry
- `docs/adr/0001-lift-no-prediction-nongoal-for-energy-guidance.md`
- `docs/adr/0024-energy-state-exact-band-unknown.md`
- `docs/UMAMUSUME_REFERENCE.md`
- `tests/Feature/TrainerAdvisorTest.php` (23 test cases)