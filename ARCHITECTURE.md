# ARCHITECTURE.md

Revision 0.2: sections changed by the fourth legacy repository (`uma_musume_race_planner`) are marked [rev 0.2 — repo #4]; everything else is unchanged from revision 0.1.

Consolidated Umamusume Trainer companion. Local-only Laravel 13 tool. Condensed version for agent context: `ARCHITECTURE-ESSENTIALS.md`. Decisions that cut legacy features: `PRD.md` §6 and `docs/research-scratch/GOVERNANCE.md` §"PRE-MORTEM.md" (§4 for repo #4).

## 1. Tech Stack (version pins)

Pinned from `composer.lock`, `php -v` and `package.json` as installed in this repository, re-read 2026-10-22 and unchanged since the 2026-09-27 reading. Per the foundation rules, APIs must match these installed versions; do not assume — and re-read the pins rather than trusting this table, because a pin is a snapshot and not a promise.

| Layer                | Package                      | Version                         | Notes                                                                                                                                                                          |
| -------------------- | ---------------------------- | ------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Runtime              | PHP                          | 8.5.8                           | `declare(strict_types=1)` everywhere; 8.4+ features allowed (readonly, promoted props, `#[Override]`).                                                                         |
| Framework            | laravel/framework            | 13.32.0                         | Laravel 13.                                                                                                                                                                    |
| Database             | SQLite                       | bundled with PHP (pdo_sqlite)   | Only supported driver. WAL mode, `busy_timeout` (see §3).                                                                                                                      |
| Cache/Queue          | `database` stores            | framework built-in              | No Redis. Queue worker runs via `composer run dev`.                                                                                                                            |
| Testing              | pestphp/pest                 | 4.7.8                           | + pest-plugin-laravel 4.1.0. Feature tests by default.                                                                                                                         |
| Static analysis      | larastan/larastan            | 3.12.1                          | Level 6 baseline, `phpstan.neon` already configured.                                                                                                                           |
| Formatting           | laravel/pint                 | 1.32.1                          | `pint.json` (laravel preset).                                                                                                                                                  |
| Frontend CSS         | tailwindcss                  | ^4.0.0                          | CSS-first config: theme lives in `resources/css/app.css` `@theme` block. There is deliberately no `tailwind.config.js`; Tailwind v4 ignores one unless loaded via `@config`.   |
| Bundler              | vite + laravel-vite-plugin   | ^7.0.7 / ^2.0.0                 | `@tailwindcss/vite` plugin.                                                                                                                                                    |
| Browser client       | @inertiajs/vue3 + vue        | ^2.3.28 / ^3.5.43               | The web surface is a server-driven SPA: Inertia serves the shell, Vue 3 owns every page under `resources/js/pages/`. `axios` is in `devDependencies` and is put on `window` by `resources/js/bootstrap.ts` for the legacy XHR calls; it is not the page client's transport. |
| Server adapter       | inertiajs/inertia-laravel     | 3.5.1                           | The Inertia server adapter. `HandleInertiaRequests` is the only middleware the `web` group adds.                                                                                       |
| HTTP (server side)   | `Http` facade                | framework built-in              | Fetch engine only. Timeouts, retries, rate limiting per §6. Ref: <https://laravel.com/docs/13.x/http-client>                                                                   |

Not installed, not to be added without approval: sanctum, breeze, maatwebsite/excel. The ban that once covered Inertia and SPAs is withdrawn (`ADR-0020` §1, `AGENTS.md` §7) — the shipped browser surface is Inertia + Vue 3, and nothing else is installed beside it.

**Revision 0.3, 2026-10-22.** This file was re-based on the tree as it stands, so the pre-2.0 statements
it carried and their dated corrections are replaced by the current text rather than stacked under them.
What changed: the browser surface is Inertia + Vue 3 (`ADR-0020` §1) and the "Blade"/vanilla-JS readings in
§1, §4 and §7 are gone; `axios` is exposed on `window` by `resources/js/bootstrap.ts` for the legacy XHR
calls and is not the page client's transport; §3 gained the tables the 2.0 build added; §9 and §10 name the
tree and the suite as they are. **The dated measurements inside §5, §6 and §12 keep their dates**, because
they are dated claims about a fetch run and not descriptions of the shape, and `AGENTS.md` §11 governs how a
dated claim is corrected.

## 2. System Design

```mermaid
flowchart LR
    subgraph Local["Trainer's machine (local-only)"]
        subgraph Web["Web (Inertia + Vue 3, Tailwind v4)"]
            UI[Vue pages<br/>resources/js/pages/]
        end
        subgraph API["/api/v1 (P2, read-only)"]
            RES[API Resources]
        end
        subgraph App["App layer (app/Actions, app/Services, app/Domain)"]
            ACT[Actions<br/>record, import, promote]
            ADV[TrainerAdvisor<br/>the next decision]
            DOM[CareerPosition, StatCeilings<br/>position and ceiling arithmetic]
        end
        CMD[artisan uma:fetch / uma:reparse / uma:backup]
        WORKER[queue worker (database driver)]
        ART[artwork asset route<br/>outside the web group]
        subgraph Engine["Data-fetching engine (app/Services/DataPipeline)"]
            FETCH[SourceFetcher] --> SNAP[(storage/app/private/snapshots)]
            FETCH --> PARSE[Source parser (per source)]
            PARSE --> NORM[NameNormalizer (NFKD)]
            NORM --> MATCH[CrossReferenceMatcher]
            MATCH -->|Exact / Alias| PROMOTE[Promote: upsert catalog]
            MATCH -->|Fuzzy / None| REVIEW[(match_candidates review queue)]
        end
        DB[(SQLite: WAL mode)]
    end
    SRC1[JP source sites] -->|HTTPS, throttled| FETCH
    SRC2[Global source sites] -->|HTTPS, throttled| FETCH
    UI --> DB
    UI --> ACT
    UI --> ART
    RES --> DB
    CMD --> Engine
    WORKER --> Engine
    PROMOTE --> DB
    REVIEW --> DB
    ACT --> DOM
    DOM --> UI
    DB --> ADV
    ADV --> UI
```

Trust boundaries (security-and-hardening §threat model): (1) fetched web content, untrusted, enters only through `SourceFetcher` + parser; (2) Trainer's browser input, validated by Form Requests; (3) everything inside `app/` after those boundaries is trusted. There is no authentication boundary because there is no auth surface (§8).

## 3. Database Schema & Eloquent Models

SQLite only. Migrations use anonymous classes (Laravel 13 default). All multi-row writes inside `DB::transaction`. Connection configured with `journal_mode=WAL` and `busy_timeout` via `PRAGMA` in the `sqlite` connection options so the web process and queue worker coexist. Ref: <https://laravel.com/docs/13.x/database#configuration>

Naming: `Umamusume` is the exclusive term for characters (singular and plural identical). Tables are snake_case plurals of models, with one deliberate exception: the characters table is `umamusume` (invariant plural), matching the race name.

### Catalog domain

```text
umamusume                     (the character catalog)
  id                bigint PK
  slug              string unique          (url-safe, from English name)
  name              string                 (Global English display name)
  name_ja           string nullable        (Japanese display name)
  match_key         string nullable index  (NFKD-normalized, case-folded, punctuation stripped; engine-owned unless is_manual)
  release_status    string enum-backed     (ReleaseStatus: GlobalReleased | GlobalAnnounced | JapanOnly)
  jp_debut_date     date nullable
  global_debut_date date nullable
  is_manual         bool default false     (human-edited: engine must never overwrite)
  external_ref      string nullable index  (the source's own character id, `gametora:char:{id}`; the link costume cards attach through. ADR-0008)
  timestamps

umamusume_aliases
  id, umamusume_id FK->umamusume cascade, alias string, language string enum-backed (AliasLanguage: Japanese | English | Romanized)
  unique(alias, language)

character_cards               (costume cards that reached [Global]; ADR-0008. Migrated as 2026_09_29_120100; empty until the card fetch lands)
  id, card_id unsigned int unique (the source's own card id, not this table's PK; a re-fetch is idempotent by identity, FR-B-5)
  umamusume_id FK->umamusume cascade
  title string            (verbatim [Global] client string, brackets included; source data, never normalized copy)
  rarity unsigned tinyint enum-backed (CardRarity: OneStar | TwoStar | ThreeStar)
  global_release_date date (required: a card with no Global date is not a row here)
  is_debut_form bool default false (derived: earliest JP release among that trainee's cards; the export has no debut field to copy)
  unconfirmed bool default false (Tier B stands alone behind it: stored flagged, hidden by default)
  source_url string          (not null: ADR-0003 Amendment R3 puts provenance on the reference row itself)
  snapshot_path string nullable
  fetched_at timestamp nullable
  source_timezone string nullable (IANA, e.g. Asia/Tokyo)
  is_manual bool default false (human-edited at card grain: fixing one card's title claims that card, not the whole trainee)
  timestamps

skills
  id, name string, name_ja string nullable, match_key string nullable index,
  sp_cost int nullable, type string nullable, is_unique bool default false, timestamps

data_sources                  (provenance, one row per fact-fetch)
  id, umamusume_id FK->umamusume cascade,
  url string, source_key string (config('uma.sources') key),
  fetched_at datetime, snapshot_path string nullable,
  confidence float nullable, source_timezone string nullable (IANA, e.g. Asia/Tokyo)

match_candidates              (review queue for Fuzzy/None matches)
  id, source_key, external_ref string nullable,
  proposed_name string, proposed_name_ja string nullable, proposed_match_key string nullable,
  suggested_umamusume_id FK->umamusume nullable (the fuzzy proposal),
  match_tier string enum-backed (MatchTier: Fuzzy | None),
  status string enum-backed (CandidateStatus: Pending | Confirmed | Aliased | Rejected),
  payload json (full parsed record), created_by_fetch_at datetime, timestamps
```

`character_cards` and `umamusume.external_ref` are authorized by
`docs/adr/0008-character-card-catalog-layer.md` and **are applied**: they landed with
`2026_09_29_120000_add_external_ref_to_umamusume_table` and
`2026_09_29_120100_create_character_cards_table` in the roster slice, together with
`App\Models\CharacterCard`, `App\Enums\CardRarity`, `CharacterCardFactory` and `Umamusume::cards()`.
`PromoteMatchedRecord` writes `external_ref` on both of its paths from this change onward, which is
what makes the source link durable; the card table stays empty until the card parser and its declared
source land, and `training_runs.character_card_id` has since landed as `2026_09_29_120200`, with
`TrainingRun::characterCard()` and a same-trainee `exists` rule on `StoreTrainingRunRequest`. A card
row's provenance **is** inline:
`source_url`, `snapshot_path`, `fetched_at`, `source_timezone` and the card's own `is_manual` sit on the
card, which is what `ADR-0003` Amendment R3 requires of a reference row and what `scenario_races`,
`scenario_slots` and `race_catalog_slots` each already do, while `scenarios` carries `source_url` and
`fetched_at` inline per `ADR-0004:49-51` plus its own `is_manual`. `data_sources` keeps its own meaning: it is
`umamusume_id`-scoped, the table behind FR-A-4 and the detail page's Provenance section, a trainee's fetch
history rather than a card's.

### Trainer-data domain

```text
training_runs
  id, umamusume_id FK->umamusume, scenario string nullable,
  character_card_id FK->character_cards nullable (ADR-0008: the form the run started on; umamusume_id
    stays the required owner. Migrated as 2026_09_29_120200_add_character_card_id_to_training_runs_table,
    with TrainingRun::characterCard() and the same-trainee exists rule on StoreTrainingRunRequest)
  status string enum-backed (RunStatus: Active | Completed | Retired) default Active,
  inheritance_parent_a_id FK->umamusume nullable, inheritance_parent_b_id FK->umamusume nullable,
  legacy_selection json nullable (ADR-0010: the Legacy Select read-back as the Trainer recorded it;
    see App\Models\Legacy\LegacySelectionPayload for the shape and what it deliberately omits),
  build_target json nullable (ADR-0020 §2 / PRD FR-F-1: the Trainer-entered build target, read back as
    App\Models\Advisor\BuildTargetPayload — purpose, distance, surface, style, five per-stat targets
    validated against ScenarioCaps::forRun, ordered skill_priorities. Migrated as
    2026_10_05_180000. Nullable with no default: "no target entered" and "an empty target" are different
    states, and a {} default would erase that difference),
  cap_speed unsigned smallint nullable, cap_stamina unsigned smallint nullable,
  cap_power unsigned smallint nullable, cap_guts unsigned smallint nullable
  -- ADR-0025 (Accepted 2026-10-12; migrated as 2026_10_12_140000_add_entered_caps_to_training_runs_table).
  -- The per-stat ceiling the Trainer read off the client for this run. Each is nullable with no default:
  -- null reverts the bound to the ADR-0015 scenario computation byte-identically. Bounded 1..hard_cap,
  -- with no floor at the scenario base, because no source claims a client ceiling can never sit below it.
  -- Trainer data, so the engine never writes these and no data_sources row is written for one.
  -- Wit carries no cap_wit column: its scenario base is 1800 and no ruled surface writes one.
  -- ScenarioCaps stays the single ceiling owner; a non-null entered cap outranks the arithmetic and
  -- ScenarioCaps reports which of the two answered.
  notes text nullable, timestamps

veterans
  id, training_run_id FK->training_runs unique cascade,
  tags json nullable (the Trainer's own facets, a flat list of strings),
  notes text nullable, timestamps
  -- PRD FR-G, ADR-0020 §3, under ADR-0010's recording allowance; migrated as
  -- 2026_10_05_120000_create_veterans_table. A Veteran is a completed run kept in the library:
  -- the run's recorded facts (trainee, final stats, skills, sparks, race record) are read back
  -- through training_run_id, and only the Trainer's tags and notes are stored here. Record-only
  -- (FR-G-4): nothing derives a Spark firing, an affinity payout or an offspring. The FK is
  -- unique (one run is one Veteran, so a re-save rewrites its tags and notes) and cascades (with
  -- the run gone there is nothing to read back). No is_manual write and no data_sources row:
  -- a Veteran is Trainer data, not a fetched fact. Actions RecordVeteran / ListVeterans /
  -- ShowVeteran are the record/list/show path; no routes or screens yet (slice D16 builds those).

turn_entries
  id, training_run_id FK->training_runs cascade, turn unsigned int,
  speed, stamina, power, guts, wit unsigned smallint,
  sp unsigned smallint nullable, condition string nullable
  energy unsigned smallint nullable,
  energy_state string nullable, energy_band string nullable
  -- energy_state: exact|band|unknown; energy_band: low|mid|high (used only when state=band)
  -- ADR-0024 (Accepted 2026-10-09); migrated 2026_10_09_170000
  mood string(20) nullable, fans unsigned int nullable
  facility_speed unsigned tinyint nullable,
  facility_stamina unsigned tinyint nullable,
  facility_power unsigned tinyint nullable,
  facility_guts unsigned tinyint nullable,
  facility_wit unsigned tinyint nullable
  -- UX walk Phase 12; write path not yet wired; no ADR
  failure_rate unsigned tinyint nullable,
  preview_gains json nullable
  -- UX walk Phase 12; readings the Trainer transcribes; ADR-0016, ADR-0020 §3; no ADR
  choice string(32) nullable,
  decision_snapshot json nullable,
  corrected_from unsigned bigint nullable FK->turn_entries set-null,
  superseded_by unsigned bigint nullable FK->turn_entries set-null
  -- Phase G ruling D-1a–D-1d; not yet filed as ADR (governance gap)
  -- unique(training_run_id, turn) replaced by partial unique index
  -- CREATE UNIQUE INDEX turn_entries_run_turn_original_unique
  --   ON turn_entries (training_run_id, turn) WHERE corrected_from IS NULL
  -- plus a lookup index: CREATE INDEX turn_entries_run_turn_lookup ON turn_entries (training_run_id, turn)
  -- stats validated 0..1200, turn >= 1 (StoreTurnEntryRequest) [rev 0.2 — repo #4]
  -- BOUND CORRECTED 2026-10-01, dated erratum; the line above stands as the state as written.
  -- ADR-0015 (owner decision 5, 2026-09-30, landed in 8bda7db) replaced the flat 0..1200 with the run's
  -- own per-stat scenario ceiling: base_cap (1200) + that scenario's cap_bonus for that stat, clamped to
  -- hard_cap (2000), read through App\Services\ScenarioCaps. So 1400 on URA Finale, 1800 on Unity Cup Wit,
  -- 1900 on Trackblazer Stamina, 1600 on Our Grand Concert Speed. The 1200 is the ceiling only where the run
  -- names no scenario, which is the one case the line above still states correctly. PRD.md carried this
  -- supersession from the start; the architecture documents did not. Both carriers are recorded as KI-48.

run_skills                    (pivot with payload)
  training_run_id FK cascade, skill_id FK,
  status string enum-backed (SkillAcquisition: Suggested | Acquired | Skipped),
  turn_acquired unsigned int nullable
  PK(training_run_id, skill_id)
  -- Suggested = planned pre-run; Acquired/Skipped = outcome [rev 0.2 — repo #4]
```

Planner-domain boundary [rev 0.2 — repo #4]: repo #4's career-run planner maps onto `training_runs` + `turn_entries` + `run_skills`. Its race-day snapshots, manual race predictions, dual localStorage/account storage, image uploads, and DB-level enum columns are cut (Pre-Mortem §4.1); no new tables are introduced for the planner. Growth-rate/aptitude/base-stat reference data (repo #4 hardcodes it in seeders) is deferred to PRD OQ-4; no columns added now, so no speculative planner subsystem enters the schema.

Framework defaults (`users`, `cache`, `jobs`) remain untouched; `users` is unused by design (no auth).

### Scenario reference data and the tables the 2.0 build added

The catalog and trainer-data blocks above are the 1.x shape. The 2.0 build added the scenario reference
tables and a set of trainer-data tables. They are named here with their grain; the column-level detail
lives in `ARCHITECTURE-ESSENTIALS.md`, which travels with the migrations.

| Table | Grain | Why it exists |
|---|---|---|
| `scenarios` | one row per career scenario | the matrix behind the layout path — its `widgets`, `steps` and `panels` |
| `scenario_races` | one row per race a scenario runs | the scenario's own race list, with its own `source_url` and `is_manual` |
| `scenario_slots` | one row per seeded slot | which member starts in which race |
| `race_catalog_slots` | one row per real race | the race catalog the calendar and the objective joins read |
| `race_entries` | one row per logged race | a race is authored four ways, so four nullable pointers and no required slot |
| `turn_events` | one row per recorded decision | the action noun the turn write used to drop (`ADR-0027`) |
| `trainee_goals` | one row per objective, per **trainee** | the same race carries a different placing for different trainees (`ADR-0026`) |
| `veterans` | one row per completed run, unique | the library: a pointer to the run plus the Trainer's own tags and notes |
| `umamusume_profiles` | one row per character profile | the profile the setup wizard's second step reads |
| `preferences` | one row per key | `theme` and `failure_estimate`; SQLite is the only preference store |

The scenario tables are **reference data** and carry inline provenance like every other reference row
(`ADR-0003` R3). The trainer-data tables are **the Trainer's own record** and carry none: the engine never
writes them, and no `data_sources` row is written for one.

### Support-card entities: built under `ADR-0014`

`support_cards`, `support_effects` and `deck_slots` exist, authorized 2026-09-30 by the owner's Slice 2
ruling recorded in `docs/adr/0014-support-card-entities.md`, which supersedes `ADR-0005` and lifts the
first half of `PRD.md` §6.9. Requirements: **FR-A-8** and **FR-A-9** for the reference data and the derived
badge, **FR-C-6** for the deck, **US-12** for the surface.

What §6.9 still forbids is the **collection**: there is no `user_support_cards` table, no card level, no
limit-break count and no Unique Perk state. A deck records card *identity*, not ownership. `ADR-0005`'s
corrections that were about the shape rather than the scope all stand, and were re-verified against the
559-record export during implementation; four of them produced schema corrections the first pass had got
wrong, listed in `ADR-0014` under "Corrections the data forced".

**The two card words are still not the same thing.** `character_cards`
(`docs/adr/0008-character-card-catalog-layer.md`) is the **costume-card** table: the outfits a trainee can
appear in, one row per card that reached `[Global]`, keyed by `umamusume_id`. `support_cards` is a training
companion, keyed by the source's `char_id` as a **plain column with no foreign key** — that id addresses the
source's character space, which includes 9000-block staff who are not trainees, while `umamusume.id` is a
local surrogate and the source id lives in `umamusume.external_ref`. `training_runs.character_card_id` names
a costume; `deck_slots.support_card_id` names a companion. Neither table authorizes the other, and neither
join is interchangeable with the other.

### Eloquent conventions (laravel-best-practices)

- `#[Fillable]` / `#[Hidden]` attributes, not legacy properties.
- `casts()` as a method; enums cast by class name; dates cast `date`.
- `HasFactory` on every model + factory under `database/factories/`.
- Relationships eager-loaded with `with`/`loadMissing` at call sites that render lists (catalog index loads aliases count only; run show loads `umamusume`, `turnEntries`, `runSkills.skill`).
- No soft deletes anywhere (domain rules); deletion of Trainer data is explicit and cascades from the run.

## 4. API Structure (REST, versioned, typed)

Web UI is Inertia + Vue 3, a server-driven SPA (`ADR-0020` §1). The JSON API is a read-only P2 surface for the Trainer's own scripts. Conventions per `api-and-interface-design`: plural nouns, no verbs; camelCase query params and response fields; one error shape; offset pagination on all lists; additive evolution only. Ref: <https://laravel.com/docs/13.x/eloquent-resources>

_The endpoints below are unchanged by the 2.0 build. `ADR-0020` §1 is the 2.0 surface's scope, and §7
describes the surface that replaced the 1.x Blade one._

```text
GET /api/v1/umamusume?status=&search=&page=&pageSize=   -> { data: [Umamusume], pagination: { page, pageSize, totalItems, totalPages } }
GET /api/v1/umamusume/{slug}                            -> { data: Umamusume } (includes aliases, sources)
GET /api/v1/training-runs?page=                         -> { data: [TrainingRunSummary], pagination }
GET /api/v1/training-runs/{id}                          -> { data: TrainingRun } (includes turns, skills)
GET /api/v1/support-cards?page=&search=&type=&rarity=   -> { data: [SupportCard], pagination }
GET /api/v1/support-cards/{supportCard}                 -> { data: SupportCard }
```

Error shape (every non-2xx):

```
{ "error": { "code": "NOT_FOUND", "message": "No umamusume with slug 'x'." } }
```

Status mapping: 400 bad input, 404 missing, 422 validation, 500 internal (generic message, details to log only). Type contracts are expressed as API Resource classes (`app/Http/Resources/`) with PHPDoc array-shapes; no schema-generation tooling (cut in Pre-Mortem §1).

Deliberately absent: auth endpoints, write endpoints, idempotency keys (single local consumer, read-only surface), cursor pagination.

Six endpoints is terminal (owner ruling 2026-11-16, ruling 9B): the three catalog/resource pairs
above (umamusume, training-runs, support-cards). The support-card pair is one of the six, not an
addition to them — `routes/api.php` has shipped both routes since before that ruling; this section
listed four and named the pair "deliberately absent", which contradicted both the route list and the
six-endpoint count (N4.3, re-measured 2026-11-20). `skills` and every other catalog table stay
browser-only. A new API resource is a PRD amendment first, not a controller.

## 5. Data-Fetching Engine (JP ↔ Global cross-reference)

### Pipeline stages

```
sequenceDiagram
    participant C as uma:fetch (console/queue job)
    participant F as SourceFetcher
    participant S as Source site
    participant P as Parser (per source)
    participant N as NameNormalizer
    participant M as CrossReferenceMatcher
    participant D as SQLite
    C->>C: Cache::lock("uma-fetch:{source}") atomic claim
    C->>F: fetch(source config)
    F->>S: HTTPS GET (timeout, up to 2 retries 500ms apart, delay between requests)
    S-->>F: body
    F->>F: write raw snapshot to storage/app/private/snapshots/{source}/{date}/{hash}.html
    F-->>P: body + snapshot path
    P-->>N: parsed records (names, dates, refs)
    N-->>M: records with match_key (NFKD, case-fold, strip ・/punct/combining)
    M->>D: lookup match_key, then aliases
    alt Exact or Alias tier
        M->>D: upsert catalog + data_sources provenance (skips is_manual rows)
    else Fuzzy or None tier
        M->>D: insert match_candidates (review queue)
    end
    C->>C: release lock, log summary (promoted/reviewed/skipped/failed)
```

### Design decisions

- **Search-based cross-reference:** a source parser may resolve a JP record to Global data by issuing a scoped web search (source declared in config, query template per source). Search results are treated exactly like fetched pages: untrusted, snapshotted, parsed, matched. The engine never invents a mapping it cannot cite.
- **Normalization (`NameNormalizer`, pure class):** `Normalizer::FORM_KD` via `intl` (folds full/half-width katakana and decomposes accents, then combining marks are dropped), `mb_strtolower`, strip `・`/`･`, `-`, spaces, then collapse what remains. Display names are never mutated; only `match_key` is.
- **Match tiers (`CrossReferenceMatcher`):** Exact = match_key equality; Alias = alias-table hit; Fuzzy = `similar_text`/`levenshtein` above configured threshold (default 85%), proposed but not applied; None = review row with full payload.
- **Promotion is upsert-with-protection:** existing row + `is_manual` → skip and log; existing row → update engine-owned columns only; new row → insert. One `DB::transaction` per record batch, one `data_sources` row per fetched fact.
- **Timezone:** JP-source datetimes parsed as `Asia/Tokyo` (`Carbon::createFromFormat(..., 'Asia/Tokyo')->utc()`), source timezone stored on `data_sources`. Date-only values stay `date`.
- **Idempotence:** snapshot content is hashed; an unchanged hash short-circuits parsing and writes nothing. Re-running a fetch is always safe.

### Scheduling & queueing

Default: manual `php artisan uma:fetch` (PRD OQ-3). Concurrency is controlled by `Cache::lock("uma-fetch:{source}")` in `UmaFetch::fetchOne()` (line 55) so web-triggered refresh and scheduled fetch cannot double-run. Ref: <https://laravel.com/docs/13.x/cache#atomic-locks>

## 6. Integration Pattern (scraping → normalization → storage → cache)

- **Politeness:** per-source `delay_ms` and `timeout_s` in `config/uma.php`; retry up to `uma.fetch.retry_times` (default 2) with a flat 500 ms pause between attempts, `throw: false` so an exhausted retry returns a failed response rather than an exception; a descriptive User-Agent identifying the tool; sources list is an allowlist, and every redirect hop is re-checked against it before it is requested (SSRF posture: the engine only ever requests hosts from config, never from user input or fetched content). This line said "exponential backoff" until E-1 measured it: `SourceFetcher::request()` passes a constant 500, and nothing in the client is told to grow it.
- **Snapshots:** raw bodies streamed to `storage/app/private/snapshots/` (local disk), path recorded in `data_sources`. Snapshots are the replay corpus: `uma:reparse {source}` re-runs parser→match→promote from disk with zero network.
- **Read cache:** catalog index/show wrapped in `Cache::remember` (database store, TTL from config, default 15 min). Invalidation is write-triggered: promotion bumps a `catalog:version` key used in cache keys (versioned-keys strategy, no per-row invalidation). The counter carries no TTL and a page read never writes it: an expiring counter restarts the numbering an hour later, and version 1 of hour two would reuse the page keys of version 1 of hour one (F-10). Trainer-data reads are never cached (cheap, must be fresh).
- **Stale-while-revalidate:** a manual refresh runs the fetch synchronously and returns; UI shows last-fetched time from `data_sources`.
- **Artwork mirror:** **built 2026-10-05 by `ADR-0021`, and run against the live host the same day.** `uma:fetch-art` (`app/Console/Commands/UmaFetchArt.php`) reads ids from `character_cards.card_id` and `support_cards.support_id`, asks `App\Services\DataPipeline\ArtworkMirror` for the path each id implies, and stores the bytes under `storage/app/private/artwork/` (gitignored) with a sibling `artwork/manifest.json` carrying url, sha256 and fetched-at. The first pass resolved all 665 ids into 45 MB with zero unresolved, so the falsifier `ADR-0012` Erratum 4 named did not fire (`ADR-0021` Erratum 1). It goes out through `SourceFetcher::fetchAsset()`, which reuses the same allowlist, per-request delay, retry ceiling and per-hop redirect re-check as `fetch()` and returns null on any non-2xx — the check that matters, because a miss on this host is 27,150 bytes of HTML at 404. Binaries are **not** snapshotted: the stored file is the body, so a snapshot would put the same bytes on disk twice with no reader. Nothing enters the database, so a rendered path is derived from the id and there is no second store for a fact the id already determines (`PRD.md` §6.12), and `data_sources` stays what it was: provenance for engine-owned facts, not for files. `uma:fetch` steps over any source entry declaring no parser, which is how the asset host can sit in the same allowlist without being parsed. A missing file is normal state: `resources/js/components/ArtworkSlot.vue` paints nothing, and a row reserves a transparent cell so its label holds one x either way (`DESIGN.md` §4.7). Four ported screens ask for a file now, the catalog index and detail and the support-card index and detail; what `PRD.md` OQ-6 still holds open is the pre-run picker, whose native `<select>` cannot host a frame, and skill icons, which need a column this tree does not have. Not to be confused with the cut upload surface (`PRD.md` §6.13): the tool fetches third-party art by id, a Trainer never supplies a file.

## 7. Frontend

The web surface is a **server-driven SPA**: Inertia serves the shell and the page props, and Vue 3 owns
every screen. `resources/views/` holds `app.blade.php` — the Inertia shell — and the three error documents
(404, 419, 500) and nothing else; there is no `resources/views/components/`.

- **Layouts:** `resources/js/layouts/` — `AppLayout` (catalog, runs, review, database), `SetupLayout` (the
  career setup wizard) and `CareerLayout` (the cockpit and its detail screens).
- **Pages:** `resources/js/pages/` — 49 single-file components across `Career/` (with `Cockpit/Panels/` and
  `Snapshot/`), `Catalog/`, `Database/`, `Legacy/`, `Preferences/`, `Review/`, `Runs/`, `Skills/`,
  `Support/`, `SupportCards/` and `Veterans/`.
- **Shared components:** `resources/js/components/` — `ui/` (FormField, DataTable, Combobox, Select,
  Pagination, PageHeader, Section, StatusBadge, StickyFooter, TextInput, Textarea, Checkbox, SegmentedControl,
  AbsenceNote, Card), `scenario/` (ScenarioPanel and the per-scenario panels, with `registry.ts` as their
  index), `career/`, `catalog/`, `database/`, `legacy/`, `review/`, `skills/`, `support/`, `Form/`, and the
  standalone pieces (ResourceStrip, AptitudeGrid, EnergyGauge, MoodPill, AbsenceValue, TeamRacePanel,
  TeamRankGauge, SpiritBurstRoster, …).
- **State:** `useVisitState` (`resources/js/composables/`) owns the "visited" flags; `useTheme`, `useRole` and
  `useLayout` own the rest. The pure field shapes live in `resources/js/domain/` (`turnEntryFields.ts`,
  `veteranNote.ts`), so a field list is defined once.
- **Page pattern:** every page receives its props from the server and owns its own empty, loading (fetch in
  flight) and error (fetch failed) states — per antislop R-27. A user-initiated async load announces itself
  with a `role="status"` line (ADR-0007).
- **Styling:** Tailwind v4 (CSS-first `@theme`), design tokens only, no `dark:` utilities and no skeleton
  palette classes. No chart library is installed.
- **Data fetching:** the page client is Inertia's. `axios` is in `devDependencies` and is put on `window` by
  `resources/js/bootstrap.ts` for the legacy XHR calls; it is not the page client's transport.
- **All strings pass the lore audit:** "Umamusume" only, never the animal-framing vocabulary, never animal
  framing.

## 8. Security Model

Local-only changes the threat list; it does not remove it.

| Concern                                                  | Posture                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
| -------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Auth surface                                             | None by design. No login, no sessions beyond the framework default, no exposed writes via API (read-only). The app must never be deployed publicly; README states `php artisan serve` on loopback.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |
| Untrusted fetched content                                | Parsed as data only. Parsers extract text fields; no HTML is ever rendered into Blade unescaped (auto-escaping stays on; no `{!! !!}` for source data). Prompt-injection-style text inside fetched pages cannot reach an LLM here (no LLM in the pipeline), but instruction-like strings are treated as plain text regardless.                                                                                                                                                                                                                                                                                                                                                               |
| SSRF                                                     | Fetch targets come exclusively from `config('uma.sources')` allowlist; redirects are followed by the fetcher itself, at most two hops, and every hop's host is re-checked against the same allowlist before it is requested (F-9); no user-supplied URLs.                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| Binary asset files (authorized by `ADR-0021`, unbuilt)   | An artwork host is declared in the same `config('uma.sources')` allowlist as an **asset** entry with no parser, so the single rule above stays true of every outbound request the tool makes. Request paths are a config constant plus an integer id read from a catalog row — never from a request, a form, or a fetched body — so there is no path to inject. Files land in gitignored `storage/app/private/artwork/` and are never served by a route the app exposes, which is also what keeps the copy a private one (`PRD.md` §6.10). The host answers a miss with 27,150 bytes of `text/html` at HTTP 404, so availability is judged on the status code, never on "bytes came back".   |
| Input validation                                         | Form Requests at every web write boundary; third-party parsed records validated against array-shape checks before storage.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   |
| Output encoding                                          | Blade `{{ }}` everywhere; JSON via API Resources.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| Secrets                                                  | None exist. No API keys in Phase 1 sources; if a source later needs one, it goes in `.env`, never in config defaults or snapshots.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |
| Data integrity                                           | WAL + transactions (§3); `is_manual` protection; Trainer data unreachable from the engine's write path.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
| Dependency supply chain                                  | `composer audit` / `npm audit` before release-tagging a local build; no new dependencies without approval (domain rules).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |

## 9. Directory Layout

```text
app/
  Actions/            15 verbs: RecordVeteran, ListVeterans, ShowVeteran, CreateSnapshotRun,
                      ImportHistoricalRun, PromoteMatchedRecord, ResolveMatchCandidate,
                      StoreCharacterCards, StoreCharacterProfiles, StoreRaceCatalogSlots, StoreSkills,
                      StoreSupportCards, StoreSupportEffects, StoreTraineeGoals, BackupDatabase
  Console/Commands/   UmaFetch, UmaReparse, UmaFetchArt, UmaImportSupportCards, UmaBackup,
                      UmaDbGuard, ManageSkills
  Domain/Career/      CareerPosition, CareerPositionCast
  Domain/Training/    StatCeilings
  Enums/              24 backed enums (ReleaseStatus, RunStatus, SkillAcquisition, MatchTier,
                      CandidateStatus, AliasLanguage, CardRarity, EnergyState, MoodTier, ...)
  Exceptions/
  Http/Controllers/   Catalog, Database, Dashboard, Legacy, Preference, Review, Skill, SupportCard,
                      TrainingRun, Veteran, ArtworkAsset + Career/ (18 career controllers)
  Http/Middleware/    HandleInertiaRequests
  Http/Requests/      25 Form Requests
  Http/Resources/     UmamusumeResource, TrainingRunResource, TurnEntryResource, SupportCardResource
  Models/             25 models: catalog, trainer data, scenario, legacy
  Providers/
  Services/           Advisor/ (TrainerAdvisor), Career/ (SetupDraft, CareerCalendar),
                      DataPipeline/ (+ Parsers/, Contracts/), DatabaseSafety/ (DatabaseGuard),
                      Legacy/ (AncestryGraph, VeteranRow), Scenario/ (FinaleReader),
                      SkillExecutor, SkillMatcher, SkillRegistry, ScenarioCaps, DeckAnalysis,
                      RaceFacts, FanLadder, PageSize, SupportCardEffects, SkillSpendCoverage
config/                15 files: scenarios.php, uma.php, advisor.php, database-safety.php, reference.php, ...
database/
  factories/          per model
  migrations/         62 files
  seeders/            catalog and trainer seeds
resources/
  css/app.css         Tailwind v4 @theme (design tokens)
  js/                 bootstrap.ts, spa.ts, types.ts
  js/components/      ui/, scenario/, career/, catalog/, database/, legacy/, review/, skills/,
                      support/, Form/ + the standalone pieces (ResourceStrip, AptitudeGrid, EnergyGauge, ...)
  js/composables/     useLayout, useRole, useTheme, useVisitState
  js/domain/          turnEntryFields, veteranNote
  js/layouts/         AppLayout, SetupLayout, CareerLayout
  js/pages/           49 Vue pages: Career/ (incl. Cockpit/Panels/ and Snapshot/), Catalog/,
                      Database/, Legacy/, Preferences/, Review/, Runs/, Skills/, Support/,
                      SupportCards/, Veterans/
  views/              app.blade.php (the Inertia shell) + errors/{404,419,500}.blade.php
routes/                web.php, api.php, console.php
storage/app/private/   snapshots/ and artwork/ (both gitignored)
tests/
  Feature/            201 files
  Unit/               8 files
  browser/            80 Playwright specs
  Fixtures/           stored source bodies
```

## 10. Testing Strategy

Pest 4, feature-first (repo test rules). HTTP faked (`Http::fake`) for all fetcher tests: no test touches the network. SQLite in-memory for tests (existing `phpunit.xml`). The pipeline is testable end-to-end: fake source body → snapshot → parse → match → assert promoted rows, review rows, `is_manual` protection, and idempotent re-run. Unicode edge cases are unit tests on `NameNormalizer` (full-width katakana, ・, prolonged sound mark). See `testing-best-practices` skill before writing any test. The suite spans five areas: `tests/Feature` (201 feature tests), `tests/Unit` (8), `tests/browser` (80 Playwright specs, run via `npm run test:browser`, session-private), `tests/Fixtures` (stored source bodies) and `tests/utils` (shared Playwright helpers). The browser specs run developer-locally only; the repository has no CI.

## 11. Source Citations

- HTTP client (timeouts, retries, fake): <https://laravel.com/docs/13.x/http-client>
- Atomic locks: <https://laravel.com/docs/13.x/cache#atomic-locks>
- Eloquent API Resources: <https://laravel.com/docs/13.x/eloquent-resources>
- Database configuration (SQLite): <https://laravel.com/docs/13.x/database#configuration>
- Queues, unique jobs: <https://laravel.com/docs/13.x/queues>
- Intl `Normalizer` (NFKD): <https://www.php.net/manual/en/normalizer.normalize.php>

Unverified at writing time (rev 0.1): exact robots.txt/rate-limit posture of candidate sources. Status 2026-09-28: the first source is owner-approved and configured (`gametora-characters`, `config/uma.php`, entry dated 2026-09-27, static JSON so one request per fetch plus lock and TTL); its robots/live-availability check is still outstanding, and PRD OQ-2 remains open for all further sources.

## 12. Runtime Performance and Reliability (NFR-8 to NFR-20)

Added 2026-10-08 (NFR hardening pass). `PRD.md` §5 owns the requirements; this section records the
mechanism and the measurements behind them, and what is still deferred.

**Why the two failures occurred.**

1. **A document load could block for thirty seconds and answer 500 (KI-76).** The app publishes no
   `config/inertia.php`, so the package default governs: `ssr.enabled` is `true` and `ssr.timeout` is
   `null` (`vendor/inertiajs/inertia-laravel/config/inertia.php:24,34`). `HttpGateway::dispatch()`
   skips its "no bundle" guard while Vite is hot (`Vite::isRunningHot()`, true whenever `public/hot`
   exists), so it posts the page to the hot origin's `/__inertia_ssr`, which no Vite dev server
   answers. With no timeout the request waits until PHP's `max_execution_time` fatals the script. Only
   **full document requests** render the root view, so client-side Inertia visits were unaffected —
   which is why the symptom read as intermittent and as "nothing renders after a refresh".
2. **A page could announce a load that had already ended (KI-79).** `Request::send()` fires the
   document `inertia:start` event before it looks at `prefetch`, and `Request::finish()` returns early
   once the request is `cancelled` or `interrupted`. A `Link` hover prefetch therefore set the current
   page's loading flag, and a prefetch superseded by the next one was cancelled without ever clearing
   it. Eleven pages each carried their own copy of that listener block.

**What was measured (2026-10-08, this worktree, seeded `database/database.sqlite`).**

| Surface                              | Before                                    | After           |
| ------------------------------------ | ----------------------------------------- | --------------- |
| `GET /` (full document)              | 500 after ~30 s (PHP execution limit)     | 200 in 0.69 s   |
| `GET /training-runs` (full document) | 500 after ~30 s                           | 200 in 0.88 s   |
| `public/build` entry chunk           | —                                         | 276 kB (96 kB gzip), one chunk per page |

The before figure is KI-76's own discriminating pair, reproduced here; the after figures are `curl -w`
on a fresh `php artisan serve`.

**What was changed.**

- `INERTIA_SSR_ENABLED=false` in `.env.example` (tracked) and the local `.env`, closing KI-76's remedy
  (b). The tool is local-only on loopback, has no crawler and no first-paint requirement, and has no
  SSR bundle or entry point, so SSR cannot work here; leaving it on only adds a failure mode. KI-76
  records the choice between this and a bounded timeout as the owner's, so this needs ratifying.
- `resources/js/composables/useVisitState.ts` — one owner of the page-level visit lifecycle, ignoring
  prefetch visits. The eleven pages that carried the duplicated block now call it (KI-79).

**Budgets selected.** Query ceilings, payload bounds and per-route latency budgets are specified in
`PRD.md` NFR-10, NFR-11 and NFR-8 but are **not yet pinned to numbers**: the audit measured the two
defects above and the build, not per-route query counts, and inventing ceilings without measuring them
would be the fabrication the PRD's own copy rules forbid. Pinning them is the next step, and it needs a
quiet worktree (KI-74).

**Automated tests that protect the behaviour.**

- `tests/browser/navigation-determinism.spec.ts` — a hover prefetch announces no load; an interrupted
  prefetch strands nothing; a settled navigation clears the state; a refresh renders in one navigation.
- `tests/browser/dashboard.spec.ts` — the in-flight and `invalid` states on the landing screen.
- `tests/browser/screen-speed.spec.ts` and the other migrated specs cover rendered copy per screen.

**Intentionally deferred.** Route-level query-count tests (NFR-11) are not built. The
development-only diagnostics surface (NFR-19) is a **terminal deferral: not in scope for 3.0.0**
(ruled 2026-11-16, ruling 10B) and is named on the release-bar exception list
(P7.1 condition 7). `CockpitController` still loads whole `race_catalog_slots` sets per
request (bounded by scenario, not by page) and `PreferenceController::backup()` runs `VACUUM INTO` on
the request thread; both are recorded here rather than changed, because neither is on the path that was
breaking and both need their own measurement.

## 13. Roadmap and open work

The live plan for what is still to be built is `docs/proposals/`. Two rules keep this section short: a plan
document is the authority for its own slices, and a slice is not done here until its acceptance record
says so.

- **The scenario programs.** `docs/proposals/{Our-Grand-Concert,URA-Finale,Trackblazer,Unity-Cup}-plan.md`
  carry the four career scenarios, each with a dated source list, a per-slice decision and a verification
  status.
- **The known defect register.** `KNOWN-ISSUES.md` is the live list of open defects. An architecture
  document never carries one: a defect has an owner and a closure test, and a document has neither.
- **Decision records.** `docs/adr/` holds the rulings and `docs/adr/CURRENT.md` holds what is true now. A
  session reads `CURRENT.md` before it opens a body, because a body's status line is a snapshot and it
  goes stale.
- **Reference facts.** `docs/UMAMUSUME_REFERENCE.md` is the authority for what the game does, and
  `docs/scenarios/` for each scenario's mechanics. This file describes the application, not the game.

## 14. Project Identification

| Field | Value |
|---|---|
| Project | Trainer Desk |
| Repository | `umamusume-laravel13` |
| Runtime | PHP 8.5.8, Laravel 13.32.0, SQLite only |
| Browser surface | Inertia v3 (`@inertiajs/vue3 ^3.11.0`) + Vue 3.5, Tailwind v4, Vite 7 |
| Deployment | **None.** Loopback only, by design (`PRD.md` §6) |
| Last updated | 2026-10-22 (revision 0.3) |

## 15. Appearance resolution (OD-CAS)

**Source repair contract, 2026-12-03.** Storage remains the existing key/value `preferences` table;
there is no new column, endpoint, account concept or browser persistence. `theme` is a separate row,
`settings.character_accent` is a leaf, and `__preferences_revision` is private metadata excluded from
the ordinary writable/exported keys. `Preference::CHARACTER_ACCENTS` owns ten identifiers and the
server derives picker options from it. TypeScript unions describe the transport; they are not a
second runtime allowlist.

`Preference::SETTINGS_KEYS` remains exactly the six ordinary replacement keys: `default_scenario`,
`recommendation_aggressiveness`, `stat_target_defaults`, `language`, `dashboard_layout` and
`dashboard_hidden_cards`. `REQUEST_SETTINGS_KEYS` adds the separately handled accent. Unknown stored
keys are retained as opaque values and cannot be overwritten through this request boundary.

### Request and transaction

`UpdatePreferenceRequest` accepts either the complete ordinary form (`theme`, `failure_estimate`,
`settings`) or exactly `{"settings":{"character_accent": value}}`. The latter is JSON-only and
requires a current revision. The original bound body must contain a top-level object and the exact
accent string or literal JSON null. Empty, whitespace, padded, wrong-case, wrong-type and unknown
values reject the entire request before a write. Malformed JSON, unsupported media, unknown keys and
uploaded files are refused; query parameters cannot complete a missing body. Ordinary fields retain
Laravel trimming and empty-string normalization. In particular, an empty theme still means system.

`UpdatePreferences` owns the mutation inside one SQLite transaction. With a baseline, its first write
is compare-and-advance on `__preferences_revision`; a mismatch, invalid token or exhausted counter
refuses mutation. Without a baseline it first obtains the writer reservation using a no-op UPDATE:
a legacy full form is allowed only while the revision row is absent, and a sparse request is refused.
No request initializes or repairs the revision marker. This preserves the existing pre-cutover full
writer while preventing a racing cutover from being bypassed. `initializeRevision()` remains explicit
and idempotent; an existing corrupt marker is left untouched.

The token grammar is an epoch of 1–128 ASCII characters (first/last alphanumeric, internal letters,
digits, dot, underscore, colon or hyphen), a separating hyphen, and a canonical nonnegative decimal
counter of at most 32 digits. Leading zeros, signs, surrounding whitespace and overflow are rejected.
Incrementing uses decimal string arithmetic; the client compares `bigint` counters within the same
epoch. A different epoch requires a fresh document rather than trusting unordered old/new epochs.

After acquiring the write reservation, the action decodes the stored settings as an object. Corrupt,
list or scalar JSON produces a refusal and leaves the original bytes and revision intact. Full forms
replace only the six ordinary keys; a missing accent is preserved, literal null removes only that
leaf, and a valid ID sets it. Sparse requests leave ordinary keys, theme and failure estimate alone.
The settings row is deleted only when no settings remain. Every subsequent write and revision advance
rolls back together on failure. Snapshot memo state is cleared even after a rolled-back attempt.

### Authoritative snapshot and save confirmation

`appearanceSnapshot()` reads theme, settings and revision inside one read transaction, so all three
SELECTs observe the same SQLite snapshot. It memoizes only for the current Request object. Both the
Inertia middleware and Blade composer use it; the Preferences editor also uses the same snapshot for
its appearance fields and baseline. Mutation invalidates the memo. Query-budget accounting remains
three appearance SELECTs per request, then zero for reuse.

`HandleInertiaRequests` shares `app` through `Inertia::always()`. The installed Inertia Laravel 3
resolver retains this complete object through nested `only` and `except` partial projections. It
contains `theme`, effective `characterAccent`, retained `requestedCharacterAccent`,
`preferencesRevision` and backend `characterAccents`. Both standalone themes return effective null.
The Blade shell emits matching first-paint attributes. 404/419 compose only their existing base
appearance; the 500 view stays outside the database-backed composer.

The root-mounted `useAppearance()` watches page props rather than relying on a `navigate` event for
same-URL replacements. It accepts only a complete consistent snapshot. Equal/older revisions,
missing fields, post-cutover null revisions and foreign epochs cannot replace a newer confirmed
appearance. Explicit nulls in a complete newer snapshot are resets. A separate render step handles
OS colour changes without passing the revision gate again. Exactly one media listener is attached
while following the system and removed for explicit themes or scope disposal. Prefetch does not
apply a snapshot until navigation; stale history then fails the same revision comparison.

`Edit.vue` submits with `useForm` and its processing/error lifecycle. Its immutable dispatch snapshot
uses the baseline revision captured with that draft. An accent-only edit sends the sparse body; an
ordinary edit omits an unchanged accent. The existing baseline header is
`X-TrainerDesk-Preferences-Baseline`. A new 32-character lowercase hex CSPRNG dispatch identity uses
`X-TrainerDesk-Preferences-Request`. The server echoes it as `flash.appearanceReadId`, alongside
`preferencesOutcome` and `preferencesSavedRevision`. The form becomes pristine only when the receipt
matches this request, the complete snapshot, and the immediate successor of its baseline. Mid-flight
edits remain dirty. Validation, conflict, HTTP and network failures retain the draft; an unknown
outcome never claims that storage was unchanged. Legacy full clients without the request-ID header
receive a server-generated receipt but gain no revision bypass.

### Scope and verification

The source retains light/dark base palettes and frozen pilot values. Dawn supplies all existing
semantic roles and a dedicated supplied-artwork candidate. The broader bento arrangement is proposed
in SCREEN_SPEC.md and remains unimplemented. Numerical contrast, pure frontend tests, syntax and
build checks can run without Laravel; Pest, Playwright, Larastan/application bootstrap and independent
acceptance remain held by O3. Master reconciliation, production artwork adoption and O4 integration
are separate dispositions. See [2026-12-03 source repair handoff](docs/sitrep/2026-12-03-appearance-source-repair.md).

## 16. Glossary

| Term | Meaning |
|---|---|
| Trainer | The single user. There is no account surface, and "the Trainer" is how a person is named throughout the docs |
| Umamusume | The characters. The word is exclusive, in singular and plural alike |
| Career | One playthrough of a scenario, and the run it produces |
| Run | The stored record of a career: `training_runs` plus its turns, races, events and skills |
| Veteran | A completed run kept in the library — a pointer to the run, with the Trainer's own tags and notes |
| Scenario | One of the four career scenarios: `ura_finale`, `unity_cup`, `trackblazer`, `our_grand_concert` |
| Legacy | The inheritance lab: which two parents a run used |
| Spirit Burst | A Unity Cup mechanic that spends a teammate's accumulated gauge for stats and a skill hint |
| Source | One publisher page, named by a `config('uma.sources')` key |
| Snapshot | The raw body a fetch stored, hashed, so a re-parse never needs the network again |
| Slice | One numbered unit of work in a plan document, with its own acceptance record |
