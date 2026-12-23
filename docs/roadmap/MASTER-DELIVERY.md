# Trainer Desk | Master delivery roadmap

**Owner baseline 1.0 · Stable outcomes · No progress tracking**

## Final product

One Trainer on one machine can browse a provenance-aware Global English catalogue offline, resolve uncertain matches, start and maintain training runs, compare options with reasons, record outcomes and reuse history. The Trainer controls every gameplay decision. Preferences, corrections and history survive restart and supported upgrades. The deliverable is a local Laravel 13, Inertia, Vue and SQLite application with independently verified NativePHP Windows packaging. A browser development server alone is insufficient.

### End-to-end acceptance journey

Start with an isolated empty store. Provision migrations and seed data. Browse a released trainee in both supported name forms. Refresh using a fake declared source, inspect an ambiguous match, preserve a manual correction and disconnect. Pick a trainee, scenario or independent path, deck and targets. Log turns, decisions, skills and race gates. Recover from validation and a lost response. Close and reopen, compare the timeline and saved appearance, complete the run, create a reusable veteran and export the records. Verify the supported restore path on a separate synthetic profile. Repeat the required native journeys against the packaged candidate.

### Product boundaries

Respect all thirteen PRD §6 exclusions. Single user, no account or separate SPA. No computed inheritance, race simulation or race-day prediction. Fixed data model, SQLite as sole durable authority, no alternate server or browser store. CSV and JSON only for the defined exports. No legacy database conversion, separate collection manager, user portrait upload or hosted product. Event/calendar expansion requires a later decision. Use only separately authorised outbound purposes under NFR-1 and source policy. No new service access follows from this baseline.

## Dependency map

IDs are stable references. Dependencies constrain final acceptance. Isolated development may proceed earlier when safe. Each row requires independent evidence on the relevant candidate, even when implementation predates this map.

| Phase | Outcome | Entry dependency | Responsible role | Exit condition |
|---|---|---|---|---|
| TD-00 · Recover ownership and protect the baseline | A reproducible starting point with no overlapping writers | Entry | Main and independent reviewer | All applicable TD-00 slices accepted |
| TD-01 · Setup, storage and recovery | A new installation works and old Trainer data survives maintenance | 00 | Laravel and data integrity reviewers | All applicable TD-01 slices accepted |
| TD-02 · Reference catalogue and provenance | A Trainer can identify the right Global records offline | 01 | Data engineer and frontend writer | All applicable TD-02 slices accepted |
| TD-03 · Acquisition, matching and review | Trusted reference updates preserve manual decisions and work offline | 01,02 | Pipeline owner and independent data reviewer | All applicable TD-03 slices accepted |
| TD-04 · Run lifecycle and training history | A Trainer can start, maintain and revisit a complete run | 01,02 | Laravel and training-domain writers | All applicable TD-04 slices accepted |
| TD-05 · Scenarios, racing and decisions | A Trainer can navigate actual constraints without fabricated predictions | 04 | Scenario specialist and independent QA | All applicable TD-05 slices accepted |
| TD-06 · Inheritance, veterans and portability | Run history is reusable and portable without predicting inheritance | 04,05 | Domain and persistence reviewers | All applicable TD-06 slices accepted |
| TD-07 · Preferences, interaction and accessibility | Predictable accessible interactions across browser and desktop | 01,04; journey checks after 05–06 | Frontend writer and independent UI reviewer | All applicable TD-07 slices accepted |
| TD-08 · Reliability, performance and automation | Reliable gates detect defects on the right candidate | 00 onward; close after affected surfaces | Infrastructure, security and QA | All applicable TD-08 slices accepted |
| TD-09 · Independent qualification and integration | A single combined candidate satisfies its own acceptance criteria | 01–08 applicable gates | Independent acceptance and integration owner | All applicable TD-09 slices accepted |
| TD-10 · Native Windows acceptance and release | An identifiable installable artifact operates locally and is recoverable | 09 | Desktop QA, release owner | All applicable TD-10 slices accepted |
| TD-11 · Maintenance and separately approved extensions | Existing guarantees survive future work | 10 or approved independent boundary | Owner and designated maintainers | All applicable TD-11 slices accepted |

## Requirements coverage

| Phase | PRD story coverage | Functional requirements |
|---|---|---|
| 01, 07 | US-11 | Preference provisioning, appearance and persistence under PRD §9 |
| 02 | US-1, US-7 | FR-A including goals, portraits, profiles and supports. FR-D reference data |
| 03 | US-2, US-5, US-8 | FR-B matching, locking, timestamps, review and source integrity |
| 04, 06 | US-3, US-4, US-6, US-12 | FR-C run and deck records, turn history, skill status and exports |
| 05 | US-10, US-13, US-14 | FR-F, A-10 and approved race scheduling rules |
| 06 | US-9, US-15 | FR-E read-only API and FR-G record-only veteran library |

Keep US-1 through US-3 as P0, US-9 as P2 and the remaining stories at P1. Protect existing shipped P2 behaviour without treating proposed expansions as mandatory. Apply the complete PRD text and scenario-specific rules, including exceptions. Requirement prefixes below refer to PRD domains, not quality gate numbers.

**Functional ID inventory**  
A-1, A-2, A-3, A-4, A-5, A-6, A-7, A-8, A-9, A-10, A-11, B-1, B-2, B-3, B-4, B-5, B-6, C-1, C-2, C-3, C-4, C-5, C-6, D-1, D-2, D-3, E-1, F-1, F-2, F-3, F-4, G-1, G-2, G-3, G-4.

### Non-functional obligations across all phases

Apply each relevant NFR to its affected services and screens. Close the set across TD-08 through TD-10. Use the PRD for binding measurements and exceptions.

- NFR-1 Locality
- NFR-2 Offline resilience
- NFR-3 Performance (local budget)
- NFR-4 Data integrity
- NFR-5 Durability of Trainer data
- NFR-6 Lore integrity
- NFR-7 Maintainability
- NFR-8 Runtime responsiveness and navigation
- NFR-9 Inertia/Vue navigation determinism
- NFR-10 Bounded page payloads
- NFR-11 Query boundedness and N+1 prevention
- NFR-12 Background-work isolation
- NFR-13 Loading and error state termination
- NFR-14 SQLite concurrency
- NFR-15 Client-side reactivity budget
- NFR-16 Resource lifecycle cleanup
- NFR-17 Asset and artwork loading resilience
- NFR-18 Build and bundle discipline
- NFR-19 Local observability
- NFR-20 Regression protection

## Original roadmap crosswalk

Source snapshot 2f21fa6ae53764af15fc172e7ff86cc6e7d2b1b1, November 2026 implementation sequence. These abbreviated topics preserve historical routing only. Reconcile later receipts first. Original ordering and separate decisions still govern the original slices. No historical task title authorises a commit or tag.

| Original | Topic | TD phase |
|---|---|---|
| S0.1 | Commit the UI/UX accessibility batch | 00 |
| S0.2 | Commit and repair the gate (`tools/gates.sh`) | 08 |
| S0.3 | Commit the ADR drafts and the document batch | 10 |
| S0.4 | Clear the empty-diff status noise | 00 |
| S0.5 | Reconcile `master` with `origin/master` (owner-gated) | 09 |
| S0.6 | Re-tune light/dark to Azure Daybreak / Midnight Circuit (owner-gated) | 07 |
| S1.1 | Quiet-box full Pest baseline | 09 |
| S1.2 | Full browser sweep at the landed HEAD | 09 |
| S1.3 | Citation ratchet | 08 |
| S2.1 | `page-header.spec.ts` asserts a superseded tier (6 cases) | 07 |
| S2.2 | KI-167 Scenario Selection focus round trip | 05 |
| S2.3 | KI-114 deck-picker specs drive retired controls | 04 |
| S2.4 | KI-127 Team Race Facility panel has no card wrapper | 05 |
| S2.5 | KI-104 browser half and ADR-0027 | 07 |
| S2.6 | Register closeout for KI-116 and KI-119 (and vendor the auditor) | 08 |
| S3.1 | Restore the Independent Training door (the one real functional gap) | 04 |
| S3.2 | Correct the shipped hint-level copy | 04 |
| S3.3 | Confirm the Japanese search key is populated | 02 |
| S3.4 | Decide the maiden-lock fallback for imported runs | 05 |
| S3.5 | Owner-gated capability register (no agent code until ruled) | 11 |
| S4.1 | Re-baseline `VERSION.md` | 10 |
| S4.2 | Complete the CHANGELOG for the 3.0.0 range | 10 |
| S4.3 | ADR hygiene, signatures and index | 10 |
| S4.4 | Cut `v3.0.0` (owner only) | 10 |
| S5.1 | Provenance backfill | 03 |
| S5.2 | `match_candidates` entity discriminator + race review queue, so 304 Pending race rows can be disposed of | 03 |
| S5.3 | Close OQ-2 (source legality/refresh) and OQ-3 (scheduler vs manual) in `PRD.md` and `config/uma.php` | 03 |
| S5.4 | ADR-0028 primitive layer | 07 |
| S5.5 | ADR code gaps | 11 |
| S5.6 | Artwork coverage (OQ-6) | 02 |
| S5.7 | Performance budgets | 08 |
| S5.8 | MWG accessibility items still unimplemented (IME-safe Enter, `<search>`, popover tooltips, LCP images, dialog overscroll, `BaseInput` props, `<fieldset>`, `closedby`, `content-visibility`); MWG #5 stays excluded | 07 |
| S5.9 | 1.0 gate | 11 |

## Release boundary

The owner-defined Phase 1 exit, release-candidate qualification, final release authority and subsequent API stability obligations are separate. Verify seeded US-1–3, known-gap records, ADR-0025 and the current citation ratchet alongside PRD §8 and VERSION.md. Never infer completion from version strings or assume historical tag numbering is a new release order. Close every applicable release blocker, obtain independent evidence on the actual combined tree and packaged artifact, and record explicit owner disposition before distribution. Conditional features stay outside the committed end state until authorised.
