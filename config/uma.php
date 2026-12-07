<?php

declare(strict_types=1);
use App\Services\DataPipeline\Parsers\GametoraCharacterCardParser;
use App\Services\DataPipeline\Parsers\GametoraCharacterParser;
use App\Services\DataPipeline\Parsers\GametoraCharacterProfileParser;
use App\Services\DataPipeline\Parsers\GametoraRaceCatalogParser;
use App\Services\DataPipeline\Parsers\GametoraRaceFansParser;
use App\Services\DataPipeline\Parsers\GametoraRaceParser;
use App\Services\DataPipeline\Parsers\GametoraRaceRewardParser;
use App\Services\DataPipeline\Parsers\GametoraRacetrackParser;
use App\Services\DataPipeline\Parsers\GametoraSkillsParser;
use App\Services\DataPipeline\Parsers\GametoraSupportCardParser;
use App\Services\DataPipeline\Parsers\GametoraSupportEffectParser;
use App\Services\DataPipeline\Parsers\GametoraUraObjectivesParser;

return [

    /*
     * IANA timezone used to render datetimes for the Trainer. Storage is always UTC
     * (Pre-Mortem §4.2: never hardcode a locale zone in config/app.php).
     */
    'display_timezone' => env('UMA_DISPLAY_TIMEZONE', 'UTC'),

    'fetch' => [
        // Descriptive UA identifying this local tool; sources are allowlisted below.
        'user_agent' => env('UMA_FETCH_USER_AGENT', 'UmamusumeTrainerCompanion/0.2 (personal local tool)'),
        'retry_times' => 2,
        'lock_timeout' => 120,
    ],

    'match' => [
        // Fuzzy tier threshold (percent); below it a record goes to review as None.
        'fuzzy_threshold' => 85,
    ],

    'cache' => [
        'ttl' => 900,
    ],

    /*
     * Autonomous execution bridge enablement.
     * When true, the uma:exec-bridge command activates Hermes workers
     * mapped from Kanban card assignees to Hermes worker lanes, coordinates
     * via trainerdesk-chat MCP, and preserves all eight permanent WorkBuddy
     * Expert session identities.
     *
     * Set to false (default) to disable - bridge respects S1, gate #294,
     * and the eight permanent Experts without activating production workers.
     */
    'bridge_enabled' => env('UMA_BRIDGE_ENABLED', false),

    /*
     * Spark targets the Trainer reads off the Legacy screen but that are not rows in the skill
     * catalogue. Both doors build their target pickers from these lists; a target is stored verbatim
     * (`ADR-0010`), so the spelling here is the client's own and is never normalised.
     *
     * The race strings are the fifteen distinct competition-spark names in the canonical Rice Shower
     * tree (`docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md:246-252`): eighteen entries, of which Osaka Hai,
     * Japan C. and NHK Mile C. each appear twice. The catalogue's longer names (NHK Mile Cup,
     * Asahi Hai Futurity Stakes) are deliberately NOT substituted, because storing a different
     * spelling from the one read breaks the record-only contract. One guide's vocabulary is a known
     * ceiling: another sourced run's names are added here, never invented at runtime.
     */
    'legacy_spark_targets' => [
        'race' => [
            'Oka Sho',
            'Victoria Mile',
            'Shuka Sho',
            'Japan C.',
            'Osaka Hai',
            'Tenno Sho (Autumn)',
            'Kikuka Sho',
            'URA Finale',
            'Takarazuka Kinen',
            'Asahi Hai F.S.',
            'Tenno Sho (Spring)',
            'NHK Mile C.',
            'Sprinters S.',
            'JBC L. Classic',
            'Tokyo Daishoten',
        ],
        'skill' => [
            'Ignited Spirit: Guts +',
        ],
    ],

    /*
     * Adding a source requires a robots.txt/rate-limit review and one parser class
     * per source (PRD OQ-2, AGENTS.md Data Engineer rules).
     *
     * Re-checked 2026-11-18 (source research): gametora.com/robots.txt allows every path
     * except eight named exclusions (/404, /500, /patron-zone, two event paths,
     * /cdn-cgi/, /loc/ and /sitemap-lastmod.json); no GameTora terms page was found at
     * /terms or /privacy. The official umamusume.com host has no robots.txt (404) and
     * its Terms of Use, effective 2025-06-24, assert Cygames copyright over site content;
     * that host is not a configured source. This answers the robots half of the older
     * note below, not the rate-limit half: per-source delay_ms, the retry ceiling and
     * the fetch lock still bound request load.
     *
     * Shape:
     *   'key' => [
     *       'url' => 'https://example.org/list',
     *       'parser' => \App\Services\DataPipeline\Parsers\ExampleParser::class,
     *       'delay_ms' => 1000,
     *       'timeout_s' => 15,
     *       'timezone' => 'Asia/Tokyo', // source's announcement zone, recorded on provenance
     *       'seed_file' => 'example.json', // committed body under database/seeders/data/
     *   ],
     *
     * `seed_file` names the committed copy of this source's body, relative to
     * database/seeders/data/, so `migrate --seed` can rebuild the catalogue offline.
     * Fetched snapshots live in storage/app/private/snapshots and are gitignored by
     * design, so without this key a fresh clone has no body to seed from and the only
     * way to populate the reference tables is the network. Two sources may share one
     * file when the publisher ships one document at two grains.
     */
    'sources' => [
        /*
         * Owner approved this entry on 2026-09-27 with conservative politeness
         * defaults rather than a live robots.txt check, which was outside that
         * session's network scope. The dataset is a static JSON document, so one
         * request per fetch plus the per-source lock, `delay_ms` and the retry ceiling bound the load.
         * (`cache.ttl` is a read cache in front of the catalog pages and never touches this path; C-3
         * struck it from the five notes here that credited it with bounding fetch load.)
         *
         * The hash in the URL is a cache-busting token published in
         * https://gametora.com/data/manifests/umamusume.json ; it rotates when the
         * source republishes, so a stale hash surfaces as a fetch failure and not
         * as silently old data.
         */
        'gametora-characters' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/character-cards.897e63ea.json',
            'parser' => GametoraCharacterParser::class,
            'entity' => 'umamusume',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'gametora-characters.897e63ea.json',
        ],

        /*
         * The same document as gametora-characters, at card grain (FR-A-6, ADR-0008).
         *
         * Declared as its own source because the engine's contract is one parser per
         * source, and a trainee's rows and her cards have different identities: one
         * cross-references on name through the review queue, the other keys on the
         * source's own card id and never needs a guess. Keeping them apart is what
         * lets each stay independently lockable and idempotent under FR-B-5.
         *
         * Cost, stated: the same ~250 kB is fetched twice per full `uma:fetch`, one
         * second apart, against the host the owner approved on 2026-09-27. The robots
         * and rate-limit question AGENTS.md escalation 5 raises for this host stays
         * formally unanswered, exactly as the note above records it.
         *
         * Order matters: the character source is listed first, so its trainees exist
         * by the time the card source resolves char refs through external_ref.
         *
         * Hash: re-read from the manifest above on 2026-09-29, and `character-cards`
         * had moved from `679f7c2e` to `e9e9ee6d`. This entry and
         * `gametora-characters` above carry the same one, so the two grains of one
         * document cannot be read from two different revisions.
         *
         * KI-24, measured 2026-09-29: the withdrawn `679f7c2e` document still answers
         * 200 with its old content (251,242 bytes, 105 card records against 107 here),
         * so a stale hash serves silent stale data, not the loud failure the other two
         * notes in this file claim.
         */
        'gametora-character-cards' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/character-cards.897e63ea.json',
            'parser' => GametoraCharacterCardParser::class,
            'entity' => 'umamusume',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            // Same body as `gametora-characters` above, read at the other grain — hence the
            // same committed file rather than a second copy of it.
            'seed_file' => 'gametora-characters.897e63ea.json',
        ],

        /*
         * Career race catalogue: one row per race per turn, feeding
         * `race_catalog_slots` (ADR-0003 Amendment R3, which assigns reference data
         * to the fetch engine rather than to a seeder).
         *
         * Owner gate, stated rather than assumed: the review this entry needs is
         * the same one that approved `gametora-characters` above, and the reasons
         * are the same ones, not a fresh judgement.
         *   - Same host, same publisher, same path shape as the approved entry.
         *   - Same response class: a static JSON document. No HTML, no JS, no
         *     crawler directives to observe, no crawl budget consumed.
         *   - Same politeness class: one request per fetch, and the per-source
         *     lock, delay_ms and the retry ceiling already bound the load.
         *   - Same cache-busting hash convention, so a stale hash fails loudly
         *     instead of serving old data.
         *
         * Timezone is Asia/Tokyo because the dataset is published by the same
         * Japanese operator; the race calendar itself carries no wall-clock times,
         * so the zone is recorded for provenance and is not used in any date
         * arithmetic. `docs/scenarios/09-global-race-calendar.md` is the reading of
         * this dataset that was checked against [Global] client captures.
         */
        'gametora-race-catalog' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/race_instances.294424fc.json',
            /*
             * KI-67. The pin above matched the manifest when this entry was reviewed and was
             * withdrawn at the publisher's next republish — the exact stale-pin failure the
             * `ADR-0011` scope note predicted: `race_instances.294424fc.json` now answers 404,
             * so a pinned-only entry cannot refresh the career calendar at all. The resolution
             * route is the one already approved for `gametora-skills` above, re-used rather than
             * re-argued: the hash comes from the publisher's manifest per run, the pin stays as
             * the documented fallback (`uma:reparse` runs with zero network and a manifest
             * outage must not leave the source addressless), and the hash is shape-checked
             * before it reaches a URL.
             *
             * Like skills, this source now issues two requests per fetch, inside the same
             * politeness bounds (`delay_ms` is waited per request, not per fetch).
             */
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'race_instances',
            ],
            'parser' => GametoraRaceCatalogParser::class,
            'entity' => 'umamusume',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'race_instances.json',
        ],

        /*
         * The skill catalogue (PRD FR-D-1 as amended 2026-09-29; ADR-0011).
         *
         * Owner approval, stated rather than assumed: the same review that approved
         * `gametora-characters` above, re-used the way `gametora-race-catalog` re-used it.
         * Same host, same publisher, one static JSON document, no HTML, no JS, no crawler
         * directive to observe, no crawl budget consumed, and the politeness bounds already
         * set by `delay_ms`, the per-source lock and the retry ceiling.
         *
         * One difference is recorded instead of glossed: this source issues **two** requests
         * per fetch, because the document URL is resolved through `manifest` first. That is
         * the response to KI-24 — a pinned hash does not fail when it goes stale, it answers
         * `200` with the superseded document, which is the opposite of what the comment above
         * this block has been claiming since 2026-09-27.
         *
         * `url` stays declared as the fallback, because `uma:reparse` runs with zero network
         * and a manifest outage must not turn into a source with no address at all. The hash
         * read out of the manifest body is matched against `^[a-f0-9]{8}$` before it reaches a
         * request, so the one value this file does not control can carry neither a path nor a
         * host, and the SSRF floor (CONSTRAINTS.md: no fetch URL outside this allowlist) holds
         * for a resolved URL exactly as it does for a pinned one.
         */
        'gametora-skills' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/skills.609afe88.json',
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'skills',
            ],
            'parser' => GametoraSkillsParser::class,
            'entity' => 'umamusume',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'skills.609afe88.json',
        ],
        /*
         * The trainee profile block: Japanese name, voice actor, birthday, height and three
         * sizes — the "basic information" a character page shows.
         *
         * A **fourth document, not another grain of the card one.** Measured 2026-09-30 against
         * the body: 163 rows keyed by `char_id`, carrying `jp_name`, `va_ja` / `va_en`,
         * `birth_year` / `birth_month` / `birth_day`, `height` and a `three_sizes` object. It
         * holds no aptitude, no rarity, no release date and no stat array, so it overlaps the
         * card document on nothing but the trainee id. `ADR-0012` names it as unaddressed by any
         * of its three decisions, and the owner confirmed on 2026-09-30 that "basic information"
         * means this block rather than the card document's stat arrays.
         *
         * Owner approval, stated rather than assumed: the same review that approved
         * `gametora-characters` on 2026-09-27, re-used the way `gametora-skills` re-used it. Same
         * host, same publisher, one static JSON document, no HTML, no JS, no crawler directive to
         * observe, no crawl budget consumed, and the politeness bounds already set by `delay_ms`,
         * the per-source lock and the retry ceiling.
         *
         * **Resolves through the manifest, so it issues two requests per fetch** — the same
         * response to KI-24 that `gametora-skills` records. KI-24 measured that a pinned
         * cache-busting hash does not fail when it goes stale: the withdrawn `679f7c2e` document
         * still answered 200 with its old content, so a pinned URL serves silent stale data.
         * `url` stays declared as the documented fallback for the same reason.
         *
         * Robots and rate limit: the question AGENTS.md escalation 5 raises for this host is
         * still formally unanswered, exactly as the `gametora-characters` note records. What is
         * bounded is the load: two requests per full `uma:fetch`, one second apart, against a
         * static JSON document, with no crawl of the site itself. Re-measured 2026-09-30: the
         * manifest answers 200 to this tool's own user agent
         * (`UmamusumeTrainerCompanion/0.2`), so no browser-UA substitution was needed or used.
         *
         * `characters` is a near-miss of names in that same manifest, and the keys are not
         * interchangeable: `characters_extended` (934 rows) carries only `char_id`, `name_en` and
         * `name_ja`; `character_profiles` and `char_profiles` (173 rows each) carry only
         * `char_id` and the four localised long-form texts. None of them is this block, and none
         * is declared here. `meta/char_profile_art` (170 rows) is an art-existence index of
         * per-character booleans with no asset path and no card grain; it is named in the report
         * rather than declared, because `ADR-0012` Decision 2 defers images and a discovered art
         * source is a re-decision rather than a detail.
         *
         * Order: after the character and card sources, because every row resolves its trainee
         * through `umamusume.external_ref` and needs her to exist first.
         */
        'gametora-character-profiles' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/characters.c6676539.json',
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'characters',
            ],
            'parser' => GametoraCharacterProfileParser::class,
            'entity' => 'umamusume',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'characters.c6676539.json',
        ],

        /*
         * The support-card catalogue and its effect dictionary (ADR-0014, owner ruling 2026-09-30,
         * which lifted `PRD.md` §6.9 for reference data and run linkage while leaving collection
         * tracking out of scope).
         *
         * Two entries because the publisher ships two documents and the engine's contract is one parser
         * per source: the card rows are 559 records keyed on `support_id`, the dictionary 35 records
         * keyed on `id`. They are declared adjacently, dictionary second, because `support_cards.effects`
         * holds the ids the dictionary names and a Trainer reading a half-imported deck panel is better
         * served by a missing card than by an anchor that resolves to no label. There is no foreign key
         * between the two tables, so neither order is required by the schema; this one is required by
         * nothing but legibility, and it is stated so a later reader does not read a dependency into it.
         *
         * Owner approval, stated rather than assumed: the same review that approved
         * `gametora-characters` on 2026-09-27, re-used the way `gametora-skills` and
         * `gametora-character-profiles` re-used it. Same host, same publisher, two static JSON
         * documents, no HTML, no JS, no crawler directive to observe, no crawl budget consumed, and the
         * politeness bounds already set by `delay_ms`, the per-source lock and the retry ceiling. The
         * robots.txt and rate-limit question AGENTS.md escalation 5 raises for this host is still
         * formally unanswered, exactly as those entries record it.
         *
         * Both resolve through the manifest, so each issues two requests per fetch, and both keep a
         * pinned `url` as the documented fallback. That is the KI-24 reading, not a repeat of the
         * claim this file made before KI-24 measured it: a stale cache-busting hash answers `200` with
         * the superseded document, so a pin alone serves silent stale data.
         *
         * The hashes below were read out of `https://gametora.com/data/manifests/umamusume.json` as
         * captured in `research-scratch/data/json/manifest.live.json` (keys `support-cards` and
         * `support_effects`), and each committed body is byte-identical to the revision its pin names:
         * the first eight hex digits of the file's own sha256 are `88dea522` and `ca447e53`, the same
         * convention `skills.609afe88.json` and `gametora-characters.e9e9ee6d.json` follow. Note the
         * manifest's own key spelling differs between the two (`support-cards` hyphenated,
         * `support_effects` underscored); `SourceFetcher::fromManifest()` builds the file name from the
         * key, so the difference is load-bearing and neither entry may tidy it.
         *
         * Timezone is Asia/Tokyo for provenance only, as with every other entry here. This document
         * publishes `release` and `release_en` as `Y-m-d` strings rather than the epochs the scenario
         * document carries, so the parser passes the dates through and no zone is applied to them.
         */
        'gametora-support-cards' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/support-cards.88dea522.json',
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'support-cards',
            ],
            'parser' => GametoraSupportCardParser::class,
            'entity' => 'umamusume',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'support-cards.88dea522.json',
        ],

        /*
         * The support-effect dictionary: 35 rows naming the effect ids that appear at position 0 of
         * every anchor vector on `support_cards.effects`.
         *
         * Approval, manifest resolution, politeness and timezone are as stated on
         * `gametora-support-cards` immediately above; that comment is the one that reasons about this
         * host, and repeating it per entry is how a note like KI-24 ends up corrected in three files and
         * wrong in one.
         */
        'gametora-support-effects' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/support_effects.ca447e53.json',
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'support_effects',
            ],
            'parser' => GametoraSupportEffectParser::class,
            'entity' => 'umamusume',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'support_effects.ca447e53.json',
        ],

        /*
         * An ASSET host, not a document source: no `parser`, no `seed_file`, no manifest. That
         * missing `parser` is the whole discriminator, the same one SourceDocumentSeeder:56
         * already uses, so `uma:fetch` steps over this entry and `uma:fetch-art` is the only
         * reader of it (`ADR-0021`, accepted 2026-10-05, which authorizes the layer).
         *
         * It lives in `uma.sources` rather than in a key of its own because ARCHITECTURE §8's
         * rule is that every host this tool requests is one this array names, and
         * SourceFetcher::allowedHosts() derives that set from these entries. An asset host
         * declared anywhere else would either break the rule or break the redirect check.
         *
         * `url` is a directory prefix, not a document. A requested path is this base plus one
         * of the `paths` shapes with `{id}` replaced by an integer read from a catalog column
         * (`character_cards.card_id`, `support_cards.support_id`) and never by a request value.
         * Each shape was resolved by hand on 2026-10-05 and is recorded, with the sizes it
         * answers at, in `ADR-0021`'s Context table.
         *
         * Politeness, stated because there is no policy to read: `media.gametora.com` serves no
         * robots.txt at all (it answers 404), and `gametora.com/robots.txt` disallows only
         * /404, /500, /patron-zone, /cdn-cgi/, /loc/ and one event landing page, which covers
         * none of these paths. With no publisher rule to obey the bound is this tool's own: one
         * request per file with `delay_ms` in front of each, `uma.fetch.retry_times` at a flat
         * 500 ms, files already on disk skipped unless `--refetch`, and never a scheduled or
         * repeated run. A miss answers 404 with 27,150 bytes of HTML, so `SourceFetcher`'s
         * status check is what decides whether bytes are usable; nothing here treats a
         * non-empty body as success.
         */
        'gametora-artwork' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://media.gametora.com/umamusume/',
            'delay_ms' => 1000,
            'timeout_s' => 20,
            'paths' => [
                'card_portrait' => 'characters/portrait/trainee/256/{id}.png',
                'support_thumb' => 'supports/full/small/{id}.png',
            ],
        ],

        /*
         * Each trainee's own career objectives: one ladder per character, one row per objective,
         * feeding `trainee_goals` (PRD US-10, ADR-0026).
         *
         * Listed LAST on purpose. The ladder joins onto `race_catalog_slots` on
         * (year, month, half, title), so the calendar has to exist before this body is stored;
         * `SourceDocumentSeeder` walks `config('uma.sources')` in order, and a goal row inserted
         * before the race rows would resolve every race to null and silently store a ladder with
         * no calendar behind it.
         *
         * Robots and rate limit, the §11 package this entry needs. Read against
         * https://gametora.com/robots.txt on 2026-10-13: it disallows /404, /500, /patron-zone,
         * /loc/, /cdn-cgi/ and two event paths, publishes no crawl-delay, and does not disallow
         * /data/. So the bound this tool obeys is its own: one request per fetch, `delay_ms` in
         * front of it, the per-source lock and `uma.fetch.retry_times` ceiling already in place.
         *
         * The approval it inherits is stated rather than assumed, the way `gametora-character-cards`
         * states it: same host, same publisher, same static-JSON response class as the entry the
         * owner approved on 2026-09-27. That approval was given without a live robots check
         * (see the note at `gametora-characters`), and today's read above is the first one made —
         * it permits the path, and it is reported as a reading of the file, not as publisher consent.
         *
         * `manifest` is the KI-67 route, not a new idea: the hash is re-read from the publisher's
         * manifest each run, and the pinned `url` stays as the fallback because `uma:reparse` runs
         * with zero network. KI-24 is the reason both are here — a withdrawn hash answers 200 with
         * the superseded document, so a pin alone serves stale data quietly.
         *
         * Server qualifier, which D-227 demands of every stored game value: this is the publisher's
         * **Japan-side** document, and it is the only objectives export that exists. Rows the source
         * itself marks `unreleased_servers: ["en"]` are stored flagged and never rendered as a Global
         * obligation; the race names a Trainer reads come from `race_catalog_slots.title`, which is
         * already the Global-vetted client string, and not from this file. True as of 2026-10-13.
         */
        'gametora-racetracks' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/racetracks_extended.effe0119.json',
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'racetracks_extended',
            ],
            'parser' => GametoraRacetrackParser::class,
            // Read by `uma:enrich-races`, not `uma:fetch` (S1.5), and a race is not a trainee:
            // the review queue must never offer to promote one through the trainee path (S1.1).
            'entity' => 'race',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'racetracks_extended.json',
        ],

        'gametora-race-fans' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/race-fans.82ab7152.json',
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'race-fans',
            ],
            'parser' => GametoraRaceFansParser::class,
            // Read by `uma:enrich-races`, not `uma:fetch` (S1.5), and a race is not a trainee:
            // the review queue must never offer to promote one through the trainee path (S1.1).
            'entity' => 'race',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'race-fans.json',
        ],

        'gametora-races' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/races.51478888.json',
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'races',
            ],
            'parser' => GametoraRaceParser::class,
            // Read by `uma:enrich-races`, not `uma:fetch` (S1.5), and a race is not a trainee:
            // the review queue must never offer to promote one through the trainee path (S1.1).
            'entity' => 'race',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'races.json',
        ],

        'gametora-race-rewards' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/race-rewards.d95f3aa1.json',
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'race-rewards',
            ],
            'parser' => GametoraRaceRewardParser::class,
            // Read by `uma:enrich-races`, not `uma:fetch` (S1.5), and a race is not a trainee:
            // the review queue must never offer to promote one through the trainee path (S1.1).
            'entity' => 'race',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'race-rewards.json',
        ],

        'gametora-ura-objectives' => [
            // Tier B per the corpus's own source list (UMAMUSUME_REFERENCE.md, 'GameTora data export';
            // per-source tier owner-approved 2026-11-22, ND-14(b)): a data export or guide read, one
            // weight class below a maintained wiki.
            'tier' => 'B',
            'url' => 'https://gametora.com/data/umamusume/ura-objectives.ead4bbfe.json',
            'manifest' => [
                'url' => 'https://gametora.com/data/manifests/umamusume.json',
                'base' => 'https://gametora.com/data/umamusume/',
                'key' => 'ura-objectives',
            ],
            'parser' => GametoraUraObjectivesParser::class,
            'entity' => 'umamusume',
            'delay_ms' => 1000,
            'timeout_s' => 15,
            'timezone' => 'Asia/Tokyo',
            'seed_file' => 'ura-objectives.ead4bbfe.json',
        ],
    ],

    /*
     * Skill-planner constants (SCREEN plan D13). Versioned constants live in config, never
     * hardcoded (ADR-0001 §2's rule for the advisor's arithmetic, applied to the same class of
     * number here), and each carries its source beside it.
     */
    'skills' => [

        /*
         * The number maps the race-fit comparison is allowed to read. `distance_type` is decoded
         * 1..4 against the client's own band tags and `ground_type` 1 and 2 are pinned by the
         * client's own skill copy, both in `UMAMUSUME_REFERENCE.md` §1.2. The `running_style`
         * numbers have no sourced label map in this repository (PRD OQ-5), so no style comparison
         * is made anywhere below them.
         */
        'fit_distance_type' => [1 => 'Sprint', 2 => 'Mile', 3 => 'Medium', 4 => 'Long'],
        'fit_surface_type' => [1 => 'Turf', 2 => 'Dirt'],

        /*
         * The one prerequisite pair a source publishes: the gold "Burning Spirit" skills name an
         * "Ignited Spirit" skill as their prerequisite (run report §8.1, game8.co 2026-09-23 and
         * game8.jp 2026-10-02). Whether learning the gold suppresses or replaces the white in a
         * race is not established on either side, so the planner states the prerequisite and
         * leaves that question Unknown.
         */
        'gold_prerequisites' => ['Burning Spirit' => 'Ignited Spirit'],

        /*
         * The hint discount ladder, read off the `[Global]` Learn screen on `hint_discount_measured_at`
         * and printed in `UMAMUSUME_REFERENCE.md` §1.1.4: `Hint Lvl 1` 10%, Lv2 20%, Lv3 30%, Lv4 35%,
         * `Hint Lvl Max` 40%. Displayed cost is `floor(base × (1 − discount / 100))`; the one observed
         * rounding case is Pace Chaser Corners ○ at 84 against a base of 130 (130 × 0.65 = 84.5, floored).
         * The ladder is not linear past Lv3 (+5 then +5), so the percentages are stated per level rather
         * than derived from a step. `Lv Max` is a client caption, not a level number, so its key is the
         * string `max`.
         *
         * The discount applies when a hint level sits on a skill; a run that has recorded no hint level
         * prices the skill at its base, which is what the planner's own arithmetic states.
         *
         * @var array<int|string, int>
         */
        'hint_discount' => [1 => 10, 2 => 20, 3 => 30, 4 => 35, 'max' => 40],

        /*
         * The date the ladder above was read off the `[Global]` Learn screen (68 frames). One home for the
         * date: the skill detail's provenance row prints it, and the ladder's docblock reads it here
         * instead of repeating it.
         */
        'hint_discount_measured_at' => '2026-11-02',
    ],

    /*
     * Veteran-library constants (`SCREEN-020`, plan §8's D16).
     */
    'veteran' => [

        /*
         * The tag vocabulary the Save Veteran screen offers, group by group. `screen-spec-2.0` §24 lists
         * these eighteen as *suggestions* the Trainer toggles, and custom tags are allowed beside them, so
         * this is the picker's content, not an allow-list: `StoreVeteranRequest` bounds a tag's length and
         * shape and never its membership.
         *
         * It is grouped rather than flat because the page renders each group under its own label, and a
         * page that hardcoded the grouping would hold a second copy of the brief's vocabulary — the same
         * reason `config/scenarios.php` is the only place a scenario name enters the layout. Before this,
         * the pieces lived split across `lang/en/uma.php`'s `terms` and the two `skills.fit_*` maps above,
         * with no key holding the list at all.
         *
         * `ListVeterans` searches these through the `tags` json column, so a new entry here is searchable
         * the moment it is offered, with no query change.
         *
         * @var array<string, list<string>>
         */
        'suggested_tags' => [
            'Stat' => ['Speed', 'Stamina', 'Power', 'Guts', 'Wit'],
            'Distance' => ['Sprint', 'Mile', 'Medium', 'Long'],
            'Surface' => ['Turf', 'Dirt'],
            'Running style' => ['Front Runner', 'Pace Chaser', 'Late Surger', 'End Closer'],
            'Record kind' => ['Skill', 'Race', 'Scenario'],
        ],
    ],

    /*
     * The fan class ladder, from the client's own nine-step pyramid
     * (`docs/[Rosy_Dreams]Rice_Shower_Unity-Cup.md:531`; restated in
     * `docs/audits/ux-walkthroughs/rice-shower-unity-cup-ux-walk-9.md:194`, SR §1.15 frame-verified;
     * `docs/research-scratch/DESIGN-CORPUS.md:1388-1400`, rule D-272 — one scale, never merged with
     * race-entry gates). Half-open `[from, to)`, matching `FanLadder::bandFor()`.
     *
     * Each band's `from` is the tier's own published threshold: the client's pyramid prints a tier's
     * name beside the count that REACHES it (the audited run sits at 209,245 inside the pyramid's
     * 160,000..239,999 window and prints `Star` with a 30,755-fan gap to `Top Star` at 240,000, so
     * `Star` spans [160000, 240000)). The last documented threshold is `Legend` 320,000, so the
     * ceiling band's `to` is PHP_INT_MAX: `bandFor()` tests `< to`, and a finite pretend ceiling
     * would answer null for a legitimate reading above it. `next_class` for the ceiling is `Legend`
     * itself, which the renderer never prints because `gap` is null there and the gap template is
     * keyed on it.
     *
     * ponytail: `Beginner` (keyed on "1st place") and `Debut / Maiden` (keyed on an entry class)
     * are a known ceiling — neither has a fan count to key on, so a run below 5,000 fans answers
     * null and the renderer prints the bare number. Add them when a source states a fan count for
     * them, or when the reading needs a key other than a fan count (a schema question, not a
     * config edit).
     *
     * @var list<array{class: string, from: int, to: int, next_class: string}>
     */
    'fan_ladder' => [
        ['class' => 'Bronze',   'from' => 5000,        'to' => 20000,        'next_class' => 'Silver'],
        ['class' => 'Silver',   'from' => 20000,       'to' => 50000,        'next_class' => 'Gold'],
        ['class' => 'Gold',     'from' => 50000,       'to' => 100000,       'next_class' => 'Platinum'],
        ['class' => 'Platinum', 'from' => 100000,      'to' => 160000,       'next_class' => 'Star'],
        ['class' => 'Star',     'from' => 160000,      'to' => 240000,       'next_class' => 'Top Star'],
        ['class' => 'Top Star', 'from' => 240000,      'to' => 320000,       'next_class' => 'Legend'],
        ['class' => 'Legend',   'from' => 320000,      'to' => PHP_INT_MAX,  'next_class' => 'Legend'],
    ],

    /*
     * The client's Mood Effect table (UMAMUSUME_REFERENCE.md §1.1.6, client capture 2026-09-27): the
     * training bonus and the pre-race bonus at every tier, +20%/+4% at GREAT down to −20%/−4% at AWFUL.
     *
     * This array is the one owner of all ten cells. The cockpit ships the whole table to the page as
     * `moodEffectTable`, and `CareerStatePanel.vue` reads both columns off it rather than carrying a
     * second copy — the previous arrangement hardcoded the training column in the component and left
     * the running column off the screen entirely while this comment claimed otherwise.
     *
     * `moodEffect` on the payload keeps the one `GREAT` headline the older A-0.11 ruling pinned, so
     * that reading is unchanged; the table supersedes it wherever a per-tier figure is needed.
     *
     * The key is `running`, not `race`: `UMAMUSUME_REFERENCE.md` §1.1.6 words the second column as the
     * pre-race bonus, and the shipped payload, the tile copy and the browser spec all say "running".
     *
     * @var array<string, array{training: int, running: int}>
     */
    'mood_effect' => [
        'GREAT' => ['training' => 20, 'running' => 4],
        'GOOD' => ['training' => 10, 'running' => 2],
        'NORMAL' => ['training' => 0, 'running' => 0],
        'BAD' => ['training' => -10, 'running' => -2],
        'AWFUL' => ['training' => -20, 'running' => -4],
    ],

    /*
     * The post-race payout a first-place finish pays at 0% Race Bonus, per grade family. Source:
     * UMAMUSUME_REFERENCE.md's 2026-10-15 payout table (Game8.co "Race Bonus Explained", [Global],
     * fetched 2026-10-15). Standard careers pay G1 +10 stat / +45 SP, G2-G3 +8 / +35 and OP-Pre-OP
     * +5 / +30; Trackblazer pays the same stat at a lower SP (G1 +10 / +35, G2-G3 +10 / +25, OP-Pre-OP
     * +10 / +20). Second and third place are not published anywhere this repository reads, so no row
     * here carries them and the screen leaves those cells blank rather than extrapolating.
     *
     * @var array{source: string, verified_at: string, families: array<string, array<string, array{stat: int, sp: int}>>}
     */
    'race_payouts' => [
        'source' => 'Game8.co "Race Bonus Explained", 2026-06-26, [Global]; transcribed in UMAMUSUME_REFERENCE.md (2026-10-15 payout table)',
        'verified_at' => '2026-11-02',
        'families' => [
            'standard' => [
                'g1' => ['stat' => 10, 'sp' => 45],
                'g2_g3' => ['stat' => 8, 'sp' => 35],
                'op' => ['stat' => 5, 'sp' => 30],
            ],
            'trackblazer' => [
                'g1' => ['stat' => 10, 'sp' => 35],
                'g2_g3' => ['stat' => 10, 'sp' => 25],
                'op' => ['stat' => 10, 'sp' => 20],
            ],
        ],
    ],

];
