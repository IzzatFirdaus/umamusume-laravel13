# Scenario Slot Seeding — Four Contracts

Status: draft for review — reconciled 2026-12-12 against six review findings.
Not implementation-ready. No implementation is proposed here.

Scope: `scenario_slots` seeding for `ura_finale`, `unity_cup`, and
`grand_masters` once that extension is built.

## Authority

- **Inclusion.** Grandmasters: Legacies Immortal is in v3.0.0 by owner-directed
  scope amendment (`project-status.md` §S8a): the fifth permanent Global
  scenario. Release remains **NOT QUALIFIED**.
- **Seeding approach.** ADR-0009, extended by Amendment R1 (owner ruling),
  recorded at commit `56b65710` — `docs(adr): record Grandmasters slot-seeding
  ruling under ADR-0009`, 2026-12-12. R1 approves Options **1a** (reuse
  `source_key`, no new migration), **2b** (committed export plus
  `ScenarioSlotSeeder` extension) and **3a** (`tier` stays nullable and
  source-derived from `gradeName`).
- **What that authority is not.** ADR-0009 authorises an approach. It does not
  promote unverified export rows or guide-reported mechanics into application
  data, and it does not record the extension as built. `run()` still calls
  `seedUraFinale()` then `seedUnityCup()`, and no Grandmasters seed file exists.
  No other authority is claimed for anything below.

## Canonical scenario key

The key is **`grand_masters`**, snake_case like the four registered keys
(`ura_finale`, `unity_cup`, `trackblazer`, `our_grand_concert`) and matching
the committed guide `docs/scenarios/08-grand-masters.md` (hyphenated filename,
snake_case key). It is the only spelling this document uses; `grandmasters`,
`grand-masters` and `Grand Masters` are not keys.

`grand_masters` is **not yet registered** in `config/scenarios.php`, which holds
four keys. Registration is a build prerequisite for writing rows under §3 rule 1;
its absence does not make another spelling canonical. Three feature test files
already post `grand_masters` as a scenario key.

Every statement below was read from `database/seeders/ScenarioSlotSeeder.php`,
the two migrations, `config/scenarios.php` and the committed exports. Where the
code does not yet enforce a rule, the rule is marked **contract** and the gap is
stated.

---

## 1. Slot identity

**A row is identified by the tuple**

```
(scenario_key, month, half, kind, source_key)
```

enforced by the unique index `scenario_slots_composite_unique` added in
`2026_09_28_180544_add_source_key_to_scenario_slots.php`, which replaced the
original `scenario_slots_scenario_key_month_half_kind_unique`. The seeder writes
through `updateOrCreate` on the same five columns.

Identity is **not** `id` (surrogate) and **not** `title` (display text, repeats).

`source_key` is the export's race id: `(string) ($uraRow['instance'] ?? $instanceId)`.
It is not a slug, despite the migration comment saying "instance id or a slug
derived from the title" — that comment describes the intent, the code uses the
race id.

### 1.1 Identity carries no year or season

`scenario_slots` has no `year`, `season`, `turn` or `year_label` column, and none
of them is in the key. Identity must stay that way: no contract, reader or later
migration may add a year or season component to slot identity.

A row is **one calendar position within one scenario**, not a race edition.
November Early is a position the career passes through once per year; the slot is
that position. Two export rows that resolve to the same tuple are therefore the
same slot even when they came from different career years.

`ura-races.json` carries year-2/year-3 pairs that share month, half and instance:

```
1,77,11,g,2,101801,31,10000,101701     year 2
1,77_2,11,g,3,101801,31,10000,101701   year 3
```

Both resolve to `(ura_finale, 11, Early, goal_race, 101701)` because `source_key`
is the instance id, which the pair shares. The same holds for `78/78_2`,
`85/85_2`, `88/88_2` and the rest of the `_2` family.

Grandmasters makes the rule load-bearing rather than incidental. Its three annual
trials fall in Late December of three different career years — Growth Race
(Junior), World Breeders' Cup (Classic), Super World Breeders' Cup (Senior), per
`docs/scenarios/08-grand-masters.md`. They are distinct slots only because each
race carries a distinct `source_key`. No year value distinguishes them, and none
may be introduced to do so; a slot's year, where a surface needs one, is derived
from the run's own calendar, never from slot identity.

No migration is needed for this reading, which is why ruling 1a holds.

### 1.2 Duplicate tuples — one policy

Identity is the tuple. A second export row that resolves to the same tuple is the
same slot, and exactly one of two things happens:

| Payload of the later row | Outcome |
|---|---|
| Agrees with the row already produced in this run | **Collapse.** One row, no error, no second insert. |
| Differs from it in any stored column | **Reject and report.** The later row is not written; the tuple and the differing columns are reported. |

Silent overwrite is permitted in neither branch. There is no second duplicate rule
in this document: §3 rule 8 and §4.1 restate this one.

Current code applies `updateOrCreate` in both branches, so the differing-payload
branch overwrites instead of rejecting. That is defect 3 in §6, not a licence, and
the agreeing branch's one-row outcome is the contract outcome.

### 1.3 Manual rows are not identified by the index

Manual rows carry `source_key IS NULL`, and SQL unique indexes treat NULLs as
distinct. **The database does not enforce identity for manual rows.** Several may
sit at the same `(scenario_key, month, half, kind)`. Identity for manual rows is
application-enforced only, and readers must not assume the index protects them.

That absence says nothing about whether a reseed preserves a manual row; §4.1
records what actually happens.

---

## 2. Provenance

### 2.1 Export-derived rows

Every export-derived row carries:

| Column | Value |
|---|---|
| `source_url` | `https://gametora.com/umamusume`, or the tier-label row's own URL when a label matched |
| `snapshot_path` | `database/seeders/data/races.json` when no tier label matched, else `.../race-tier-labels-2026-09-29.json` |
| `fetched_at` | the tier-label document's `fetched_at` when a label matched, otherwise `now()` |
| `source_timezone` | `Asia/Tokyo` |
| `source_key` | the export race id |
| `is_manual` | `false` |

**Defect.** `fetched_at = now()` on every row whose tier label did not match. Those
rows change value on every re-seed, so **content idempotency does not hold** for
them, even though row count does. Idempotency as currently tested (row count, no
duplicates) cannot see this. Contract: `fetched_at` must derive from a committed
document, never from `now()`. The full definition is in §4.1.

### 2.2 Manual rows

`is_manual = true` and `source_key IS NULL`, with `source_url`, `snapshot_path`,
`fetched_at` and `source_timezone` left NULL. The schema does not require those
NULLs, so that is the expected shape of a manual row rather than an enforced one.

So "every row carries provenance" is **false as stated**. Correct statement:
every export-derived row carries full provenance; a manual row carries none, and
that absence is the intended signal that it is manual.

### 2.3 What an unresolved value looks like

**Unresolved is SQL NULL.** Never an empty string, never `0`, never `'N/A'`, never
a fabricated default. A reader seeing NULL must read "not recorded", and must not
read it as "none", "false" or "zero".

**Known violation.** The Unity Cup path writes
`'source_url' => (string) ($doc['source_url'] ?? '')` and
`'source_timezone' => (string) ($doc['source_timezone'] ?? self::SOURCE_TIMEZONE)`.
An unresolved `source_url` becomes `''`, not NULL. Either the document always
supplies it — then assert, do not default — or it must be NULL.

### 2.4 Fields the seeder never populates

`is_maiden_gated` is never written; it holds the schema default `false`.
Therefore `false` means "not recorded as maiden-gated", **not** "verified not
maiden-gated". No reader may infer maiden gating from this column.

`fans_needed` is written from `$uraRow['fans_needed'] ?? null` and may be NULL.
`description` is NULL when the export has none. `tier` is NULL when no label
matched — ruling 3a keeps it free text, so its value set is open-ended.

---

## 3. Validation — what admits and what rejects

Contract rule, with what the code does today:

| # | Condition | Contract | Current behaviour |
|---|---|---|---|
| 1 | `scenario_key` is a canonical key and is registered in `config/scenarios.php` | admit only | writes `ura_finale` and `unity_cup` as literals; no lookup. `grand_masters` is canonical but unregistered, so no `grand_masters` row may be written until it is |
| 2 | `kind` is one of `goal_race`, `team_race`, `grade_deadline`, `scripted_event` | admit only | writes `goal_race` and `team_race` as literals |
| 3 | `month` is an integer in 1..12 | admit only | **only `=== 99999` is rejected**; `0` and `13` would pass |
| 4 | `half` maps to `Early` or `Late` | admit only | enforced via `HALF_MAP = [1 => 'Early', 2 => 'Late']`; anything else rejected |
| 5 | The race resolves: `race_instances[uraRow.id]` exists **and** `races[uraRow.instance]` exists | admit only | enforced — either miss skips the row |
| 6 | The race is released on Global English | admit only | enforced — `unreleased_servers` containing `'en'` skips the row |
| 7 | `title` non-empty after trim | admit only | falls back to `"Race #{$instanceId}"` instead of rejecting |
| 8 | The tuple has not already been produced in this run | collapse if the payload agrees, reject and report if it differs (§1.2) | **not enforced** — `updateOrCreate` overwrites in both branches |

Rejection is a skip with no row written; it never inserts a placeholder, and it
never aborts the run — one bad export row must not stop the other scenario.

`did_not_exist` is **not consulted** by the seeder. The rows carrying it
(`final`, `final_mant`, `final_live`, `final_masters`, `final_aoharu`) are already
excluded by `month === 99999`, so the field is redundant rather than wrong. Any
future row that sets `did_not_exist` while keeping a real month would be admitted.

Nothing is inferred. A month is never guessed from `sort_order`, a `tier` is never
invented, and an unreleased race is never seeded as "coming soon".

---

## 4. Producer–consumer contract

### 4.1 The seeder guarantees

- **Idempotency of row set.** Re-running produces the same tuples, with no
  duplicates. This follows from identity (§1.2), not from overwrite.
- **Idempotency of content.** Reseeding unchanged committed content must leave
  every existing row the export still produces unchanged in every stored column —
  `slot_label`, `title`, `description`, `tier`, `fans_needed`, `is_mandatory`,
  `is_maiden_gated`, `sort_order`, `source_url`, `snapshot_path`, `fetched_at`,
  `source_timezone`, `is_manual` — and must not advance `updated_at`. Row count,
  primary keys and `source_key` values stay unchanged; no row is inserted,
  deleted or reordered.

  **Not guaranteed today.** Rows with no tier label take `fetched_at = now()`, and
  Unity Cup rows fall back to `now()` when the extract has no `fetched_at`, so
  those columns change on every run and Eloquent sees a dirty row. Where every
  value is identical, `save()` finds nothing dirty and issues no UPDATE, so
  `updated_at` holds — the defect is the clock, not the write path (§2.1, §6
  item 1).
- **Admission only.** Every written row passed the enforced checks in §3.
- **Scope.** A run writes `ura_finale` and `unity_cup` only; no other scenario's
  rows are touched. `grand_masters` joins this list when the extension is built.
- **Provenance** per §2.1 on every export-derived row.

#### Manual-row survival — measured

Two synthetic cases in `tests/Feature/ScenarioSlotSeederTest.php` run the real
seeder against the committed exports. Neither blanket statement holds: survival
depends on whether the manual row occupies an identity the seeder writes to.

| Case | Manual row identity | Observed after reseed |
|---|---|---|
| A, `:75` | `scenario_key = ura_finale`, `kind = free_race`, `month = 4`, `half = Late`, `source_key IS NULL` | **Preserved.** Every attribute identical to the pre-reseed snapshot; assertion at `:101` passes. |
| B, `:105` | a row already seeded as `ura_finale` / `goal_race`, keeping its seeded `source_key` and tuple, then edited | **Overwritten.** `slot_label`, `title`, `description`, `tier`, `fans_needed`, `is_mandatory` and `sort_order` replaced by export values, and `is_manual` flipped `true` to `false`; assertion at `:128` fails. |

**Mechanism.** `updateOrCreate` at `database/seeders/ScenarioSlotSeeder.php:171`
(URA Finale) and `:211` (Unity Cup) matches on `(scenario_key, month, half, kind,
source_key)` and never tests `is_manual`, so a manual row holding a seeded identity
matches and is rewritten. Case A escapes only because no write path produces
`kind = free_race`: the lookup cannot match it. That is incidental, not protection.
Neither path carries the `is_manual` guard the sibling importers use
(`StoreTraineeGoals`, `StoreRaceCatalogSlots`, `StoreSkills`, `EnrichRaces`).

**So:** a manual row outside every seeded identity survives a reseed; a manual row
at a seeded identity does not. This document asserts no broader guarantee, and it
may not be cited as one.

**Proposed correction — proposed, not implemented.** Skip any row whose existing
record has `is_manual === true`, before both `updateOrCreate` calls at
`ScenarioSlotSeeder.php:171` and `:211`. That is the smallest change that makes
case B preserve. No application code and no migration were changed in this
reconciliation.

### 4.2 The seeder does not guarantee

- **Deletion.** A row dropped from an export is **not** removed from the table.
  Stale rows persist and a reader may see a slot that no longer exists upstream.
  No prune step exists; accepted limitation until one is specified.
- **Completeness.** A slot absent from the table does not mean the race does not
  exist in the game. It may be unreleased on Global, or missing from the export.
- **Game fidelity** of `fans_needed`, `is_maiden_gated` or `tier`.
- **Year.** The table does not record which career year a slot belongs to.
  Year-2 and year-3 editions of one race are one row (§1.1).
- **Manual-row preservation.** A manual row that occupies an identity the seeder
  writes to is overwritten on the next run (§4.1).

### 4.3 Readers may assume

- A row exists only because it was admitted under §3.
- For export-derived rows, the five-column tuple identifies at most one row, and
  `source_key` distinguishes rows sharing month and half.
- `half` is `Early` or `Late`.
- NULL means "not recorded".
- A manual row is expected to carry no provenance, but that is not enforced (§2.2).

### 4.4 Readers must not assume

- That every month/half has a slot.
- That `month` is within 1..12 — §3 rule 3 is not enforced today.
- That `source_key` distinguishes year-2 from year-3 editions.
- That `tier` comes from a controlled vocabulary (ruling 3a).
- That `is_maiden_gated` reflects the game (§2.4).
- That the table matches the current export (§4.2 deletion).
- That the unique index protects manual rows (§1.3).
- That a manual row survives a reseed. Only one outside every seeded identity does
  (§4.1).

---

## 5. Preserved

- Existing scenario functionality: no schema change, no key rename, no migration.
- Manual records: no seeder write path guards on `is_manual`. A manual row outside
  every seeded identity survives a reseed; one at a seeded identity does not (§4.1).
- Explicit unknown values: NULL, never a placeholder.
- Row-set idempotency: unchanged. Content idempotency: now defined, and currently
  violated (§4.1).

## 6. Open items

| # | Item | Impact |
|---|---|---|
| 1 | `fetched_at = now()` on rows with no tier label | breaks content idempotency (§4.1) |
| 2 | `month` not range-checked (only `99999`) | admits `0`/`13` |
| 3 | Differing-payload duplicate overwrites instead of rejecting | §1.2, §3 rule 8 |
| 4 | `source_url` `?? ''` in Unity Cup path | empty string, not NULL |
| 5 | `title` fallback instead of rejection | fabricated label |
| 6 | No prune for rows dropped upstream | stale rows |
| 7 | `grand_masters` canonical but not registered in `config/scenarios.php` | key settled; registration open |
| 8 | Manual row at a seeded identity is overwritten on reseed | §4.1 measured; guard proposed at `ScenarioSlotSeeder.php:171`, `:211`, not implemented |

## Reconciliation record — 2026-12-12

| Finding | Settled in |
|---|---|
| Header claimed URA-only authority | Authority: Grandmasters in v3.0.0; ruling cited at `56b65710` |
| Scenario key spelling | Canonical scenario key: `grand_masters` |
| Two duplicate-handling policies | §1.2, restated in §3 rule 8 and §4.1 |
| Manual-row preservation overclaimed | §4.1 measured block, §4.2, §4.4, §5 |
| Content idempotency undefined | §4.1 definition |
| Slot identity had to be year-independent | §1.1 |
