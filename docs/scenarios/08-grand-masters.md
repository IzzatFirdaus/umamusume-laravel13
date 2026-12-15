# Grand Masters — `Grandmasters: Legacies Immortal` reference

**Server:** `[Global]` (released); `[JP]` launch history retained where relevant
**Status:** Released and active in the `[Global]` game; not currently available in Trainer Desk
**Last verified:** 2026-12-11 (source reconciliation; no owner-captured client frames)
**Superseded by:** none. This document was reconciled row by row against
`docs/UMAMUSUME_REFERENCE.md` §2.2.5. Rows marked **guide-reported** are not client measurements.

## Read this first: status and evidence boundary

`Grandmasters: Legacies Immortal` is the fifth permanent Career scenario. It released on
`[Global]` on **2026-12-01 at 22:00 UTC** (**2026-12-02 06:00 MYT**) in collaboration with
StarHorse4. Its `[JP]` launch date was 2023-02-24. Use the official Global title; the older
JP-guide title is historical research wording.

The Satono Group training technology introduces three support AIs: Darley Arabian, Godolphin Barb
and Byerley Turk. The trainee keeps her own Career objectives and ultimately races the three
goddesses.

Game release does not establish Trainer Desk delivery. Trainer Desk currently exposes no
Grandmasters scenario through `config/scenarios.php`, cap support, seeded slot rows, cockpit UI,
scenario selection or matching.

Evidence classes:

- Reproduced Cygames notice: release boundary, official title, named core systems.
- Tier B GameTora Global-language revision indexed December 2026: detailed mechanics and labels.
- Tier A Umamusume Wiki and tier B Umamusume Hub: corroboration.
- No owner-captured Grandmasters frames or fresh client export. Version-sensitive figures remain
  guide-reported. The old pre-December screenshot corpus and Rice Shower Unity Cup report are not
  Grandmasters evidence.

This closes game-release availability only. It does not close Trainer Desk delivery, every
mechanic, probability, exact English label or UI state.

## Lore framing

The three support AIs carry Cygames' goddess names. Cygames' own wording is 「三女神」. Use the
official AI premise and the §2.2.5 vocabulary. Legacy fan translations of the premise, reward titles
or pedigree-style framing are not approved `[Global]` copy.

## Global vocabulary

| Concept | `[JP]` wording | `[Global]` wording | Evidence |
| --- | --- | --- | --- |
| Scenario | グランドマスターズ -継ぐ者達へ- | Grandmasters: Legacies Immortal | Reproduced Cygames notice |
| Fragment | 知識の欠片 | Insight Fragment | Reproduced Cygames notice |
| Crystal | 知識の結晶 | Insight Crystal | Reproduced Cygames notice |
| Tree | 知識表 | Insight Tree | December GameTora Global-language revision; first-party client capture pending |
| Goddess Wisdom | 女神の叡智 | Divine Wisdom | Reproduced Cygames notice |
| Goddess level | 知識Lv | Insight Level | December GameTora Global-language revision; first-party client capture pending |
| Linked Group support | 祖にして導く者 | Progenitors and Guides | Reproduced Cygames anniversary Scout notice |
| Skill evolution | 進化スキル | Skill Evolution / Evolved Skill | Reproduced Cygames anniversary Part 2 notice |
| Story-event unlock item | JP term not re-checked | Memory Marker | Reproduced Cygames Memory Markers notice |

Older translations such as *Knowledge Fragment*, *Knowledge Table*, *Goddess' Wisdom* and
*Ancestors & Guides* remain search aliases only. Never infer a numeric enum from this map.

## Base caps

These are pre-breakthrough scenario limits, not target values, starting allocations or absolute
ceilings.

| Speed | Stamina | Power | Guts | Wit |
| ---: | ---: | ---: | ---: | ---: |
| 1500 | 1400 | 1500 | 1300 | 1300 |

Historical export array `[300, 200, 300, 100, 100]` added to the 1200 base reproduces all five
values. Umamusume Hub independently publishes the Global-facing figures. Effective caps in an
individual Career may differ because of additional cap effects. No fresh export or client cap panel
was captured.

## Insight Fragments, Insight Crystals and Insight Tree

This resource cycle is separate from Grand Concert Performance Points, Trackblazer Shop Coins and
Unity Cup's charge counter.

- From the third turn, training, Rest, Recreation and races can provide Fragments.
- Each Fragment has one goddess colour (red, blue, yellow) and one of six types (Speed, Stamina,
  Power, Guts, Wit, Skill Points): 18 possible combinations. The action preview indicates the
  expected piece or pieces; record the actual ordered acquisition separately.
- Fragments fill eight slots in acquisition order. Pairwise fusion produces four first-layer
  Crystals, then two merged Crystals; these lead to one Divine Wisdom.
- Fragment and Crystal training bonuses remain active concurrently until the cycle resets.

### Acquisition

**Guide-reported:**

| Action | Reported Fragment result |
| --- | --- |
| Objective race | Two identical Fragments |
| Friendship Training | Normally two; Wit is an exception where doubling is probabilistic |
| Ordinary non-friendship training | Normally one |
| Rest, Recreation and other races | May also double |
| Linked Group-card after-training event | Can add one further Fragment |

At seven occupied slots, only one more Fragment fits. At eight, ordinary acquisition is blocked.
The linked Group card means baseline one-to-two acquisition is not a universal maximum.

### Fusion and colour

The colour of each lower-layer fusion follows its left component. The first and fifth acquired
Fragments therefore control two candidate goddess colours. If candidates match, Wisdom matches;
otherwise the more numerous of those two colours among the eight wins, with a random tie-break.
This is a community-reconstructed rule, not an official algorithm disclosure.

Crystal stat type is not fixed by colour. The December GameTora revision estimates left/right
selection at roughly 80/20; older guides say random. Keep that probability non-authoritative until
measured, and store the actual resulting type when available.

Guide-reported passive bonuses:

- Each Fragment grants +1 of its stat or Skill Points type.
- Each Crystal grants +2 when its two components have matching colours, or +3 when they differ.
- Layers are cumulative, not replacements.

Do not turn these into guaranteed gains on another discipline or permanent account bonuses.

## Insight Levels and permanent bonuses

When the eight-slot tree is complete, manually absorb Divine Wisdom on the chosen turn. The chosen
goddess gains one Insight Level, its one-turn effect begins and its permanent Career-only bonus
ladder increases. After the action or turn, the temporary effect and tree inventory reset. New
Fragments cannot be collected until the next turn. Insight Levels remain for that Career only.

Level 0 has no bonus. Values below are totals at the stated level, not increments to sum.

**Guide-reported; not a Global client measurement:**

| Owner / effect | Lv1 | Lv2 | Lv3 | Lv4 | Lv5 |
| --- | ---: | ---: | ---: | ---: | ---: |
| Each goddess — Training Bonus | 5% | 8% | 11% | 13% | 15% |
| Darley — Energy cost reduction | 10% | 15% | 18% | 20% | 23% |
| Godolphin — Hint Frequency | 20% | 25% | 30% | 33% | 35% |
| Godolphin — after-training event chance | +20 | +25 | +30 | +33 | +35 |
| Byerley — support event effect | 10% | 15% | 20% | 23% | 25% |
| Byerley — support chain event chance | +20 | +40 | +60 | +80 | +90 |

The common Training Bonus ladder applies to each goddess. Numeric event-chance units and the
stacking formula need separate Global proof before exact calculation.

## One-turn goddess effects

| Goddess | Colour | Temporary effect when absorbed |
| --- | --- | --- |
| Darley Arabian | Red | Restores 50 Energy, brings Mood to GREAT, temporarily enhances training facilities; guide reports +35% race **stat** rewards for that turn, not a blanket SP, fans or currency multiplier. |
| Godolphin Barb | Blue | Participating support cards can provide skill hints and small additional gains; boosts after-training event opportunities and effects for Pal and Group supports. |
| Byerley Turk | Yellow | Participating eligible cards can trigger Friendship Training despite insufficient gauge or mismatched specialty for that turn. |

Exact special-card edge cases, failure-roll effects and calculation order are not established. The
ordinary Friendship Training rule still applies outside the stated temporary effect.

## Scenario races and rewards

Three trials run after the late-December turn of their respective years. They are separate from
trainee goals and optional scheduled races; losing one does not automatically terminate an otherwise
successful Career. The final race follows normal-goal completion in an extended phase; the URA
three-stage finale is not used. Race-distance selection depends on the Career's previous races.
Capture the actual Global extended phase before assigning absolute application turn numbers.

**Guide-reported:**

| Race | Timing | Base first-place reward | Goddess bonus threshold |
| --- | --- | --- | ---: |
| Growth Race | Junior Late Dec, after turn | +10 all stats, +50 SP | 1 |
| World Breeders' Cup (WBC) | Classic Late Dec, after turn | +15 all stats, +60 SP | 2 |
| Super World Breeders' Cup (SWBC) | Senior Late Dec, after turn | +20 all stats, +70 SP | 3 |
| Grandmasters | Extended-phase finale | +20 all stats, +80 SP | Separate skill-selection event |

For each annual trial, a goddess at or above the threshold independently contributes a bonus:
Godolphin gives 1/2/3 strategy-related hints; Darley adds 20/30/45 SP; Byerley adds +10 to 1/2/3
randomly selected stats respectively. Other modifiers and non-winning payout amounts are not
established.

## Skills, Spark and scenario-linked support

Guides associate each goddess with paired normal and Rare skills. Rare versions are **Wisdom of the
Sun** (Darley), **Wisdom of the Sea** (Godolphin) and **Wisdom of the Earth** (Byerley). The
late-Career choice differs from Skill Evolution: selected-goddess level controls whether the hint is
normal or Rare (reported threshold Lv4; Lv5 grants both), and a combined 12 levels reportedly grants
a higher hint level.

Winning all three trials reportedly grants an In Body and Mind hint; all three at Lv3 reportedly
grants a Firm Course Menace hint. Exact normal-skill names, IDs, event titles, Spark name and
effect, and Global client conditions need a fresh catalogue or client read. A skill hint does not
grant the skill for free.

SSR `[Chasing Eternal Glory] Progenitors and Guides` (Group) is the reported unique
scenario-linked support and debuted with the Global scenario. Its after-training event can supply an
extra Fragment during Friendship Training; its Recreation sequence provides additional support. The
card is not required to enter Grandmasters. Other supports, including SSR `[Radiant] Mejiro
Ramonu` (Wit), remain normal cards unless a sourced link says otherwise. Do not guess exact
activation frequency, card ID, uncap-dependent effects or Group-card compatibility exclusions.

## Player heuristics, not engine guarantees

Fill the tree consistently; avoid leaving it full for multiple turns without a reason; seek the
year-specific goddess thresholds for rewards; and time Red Wisdom around the December trial when
appropriate. Choose Blue for useful hints and event opportunities, or Yellow for a high-value
training tile. Best activation depends on displayed turn, Energy, card distribution, goals and actual
tree. No goddess is universally optimal.

## Not established

- Owner-captured Career start/goal view, cap strip, action previews, partial/full Insight Tree,
  ready/absorbed/reset states, goddess ladders, Group event, annual race results, late-Career skill
  choice, finale or Skill Evolution completion UI.
- Exact training base values, facility-level progression, Global exception and race-selection rules,
  Fragment probability and third-Fragment conditions.
- Exact Spark details and exact English labels not confirmed by current notices.
- Whether one Godolphin ladder is fully published in a single current source; earlier JP guides
  corroborate the goddess-to-effect mapping but do not close all magnitude rows.

Do not import unresolved rows as exact calculations, client labels or app data.

## Sources

### December 2026 Global sources

- [Cygames scenario announcement, reproduced by Umamusume.gg, 2026-12-01](https://umamusume.gg/the-new-career-scenario-grandmasters-legacies-immortal-is-here/) — release boundary, official title, core systems.
- [Cygames anniversary Scout notice, reproduced by Umamusume.gg, 2026-12-01](https://umamusume.gg/2nd-anniversary-pretty-derby-and-2nd-anniversary-support-card-scouts-out-now/) — `Progenitors and Guides`.
- [Cygames anniversary Part 2 notice, reproduced by Umamusume.gg, 2026-12-01](https://umamusume.gg/2nd-anniversary-celebration-part-2-now-available/) — Skill Evolution / Evolved Skill.
- [Cygames Memory Markers notice, reproduced by Umamusume.gg, 2026-12-01](https://umamusume.gg/introducing-memory-markers/) — Memory Marker.
- [GameTora Grandmasters guide, Global-language revision indexed December 2026](https://gametora.com/umamusume/grand-masters) — acquisition, fusion, Insight Levels, Group-card rules. Direct open returned stale 2023-02-26 JP edition; keep vintages distinct.
- [Umamusume Wiki Grandmasters, read 2026-12-11](https://umamusu.wiki/Game:Grand_Masters) — annual race rewards and skill-name mapping.
- [Uma Musume Hub Grandmasters guide, read 2026-12-11](https://mihonostudios.com/scenarios/grandmasters) — caps and tutorial corroboration.

### Historical JP evidence

- [Umamusume JP official scenario page](https://umamusume.jp/contents/game/scenario/grandmasters/)
- [GameWith 388788](https://gamewith.jp/uma-musume/article/show/388788)
- [Game8 510269](https://game8.jp/umamusume/510269)
- [Game8 375145](https://game8.jp/umamusume/375145)
- [Game8 518990](https://game8.jp/umamusume/518990)
- [Kamigame scenario guide](https://kamigame.jp/umamusume/page/251718874821586120.html)
- [Kamigame 「叡智」](https://kamigame.jp/umamusume/page/251958908782950284.html) and
  [「欠片」](https://kamigame.jp/umamusume/page/251963810783478794.html)
- [umamusume.wikiru.jp](https://umamusume.wikiru.jp/)
- [4Gamer](https://www.4gamer.net/games/414/G041434/20230215083/) and
  [Impress](https://game.watch.impress.co.jp/docs/kikaku/1478459.html)

Compiled 2026-09-27 from a JP mechanics pass; reconciled against Global sources on 2026-12-11.
