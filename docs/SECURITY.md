# Security model

Status: Draft
Owner: none (documentation of current design; no security review has been commissioned)
Applies to: TrainerDesk application, local-only single-Trainer build
Last reviewed: 2026-12-04 (documentation currency only; not a security sign-off)
Related documents: `ARCHITECTURE.md` §8, `PRD.md` §6, `CONTRIBUTING.md` §Documentation gates

## Model

Trainer Desk is a local-only, single-Trainer tool for the Global English release of *Umamusume Pretty Derby*:

- **No auth surface.** No registration, login, sessions, or password handling. The framework-default `users` table and `User` model exist but are unused.
- **No multi-user.** One Trainer, one machine.
- **No public deploy.** Loopback only (`PRD.md` §6.10): the Electron/NativePHP API server binds `127.0.0.1` (`nativephp/electron/electron-plugin/src/server/api.ts:35` sets `API_HOST = '127.0.0.1'`; `httpServer.listen(port, API_HOST)` at line 73), and the packaged build writes `APP_URL=http://127.0.0.1` plus `INERTIA_SSR_ENABLED=false` into `.env` via `tools/build-nativephp-windows.ps1`. There is no hosting, deployment, or cloud path. The SSR flag and any route definition are configuration, not binding proof; the listener bind is `api.ts:35,73`.
- **No telemetry.** Nothing is sent to any remote service except the deliberate fetch of game data from allowlisted sources.
- **No image uploads.** The Trainer never supplies a file (`PRD.md` §6.13 cuts it). Game art is mirrored by the tool itself (`uma:fetch-art`) from an allowlisted asset host; nothing is written to the database and no provenance row is created (`ADR-0021`).

## Data

- SQLite only: `database/database.sqlite`, gitignored, WAL mode with `busy_timeout`.
- Backups: `php artisan uma:backup [path]` runs `VACUUM INTO` against the live database. Recovery is restore of the SQLite file; there is no point-in-time recovery.
- Test/fixture boundaries: Pest forces `DB_DATABASE=:memory:`; the browser suite uses a session-private scratch database under `.scratch-uma/<session>/`. Real training records never enter fixtures or examples.

## Trust boundaries

| Boundary | Control |
|---|---|
| App → network | `SourceFetcher` is the only outbound HTTP path. Hosts are allowlisted in `config('uma.sources')`; any URL outside the list is an SSRF-floor violation. Redirects are re-checked per hop. Fetch URLs never originate from Trainer input. |
| Fetched bodies | Stored raw under `storage/app/private/snapshots` (gitignored), hashed; unchanged hash short-circuits the run and writes nothing. Parsed as data, never rendered unescaped. |
| Trainer input | Form Requests validate every HTTP write/search route in `routes/web.php` handled by controllers; controllers never call `$request->validate()` inline (verified zero inline calls in `app/Http/Controllers`). Blade auto-escapes output; no `{!! !!}` on source data. Scope: HTTP layer only — Artisan commands (fetch, pipeline, backup, import) are a separate surface validated inside their own command classes, not via Form Requests. |
| App → browser | JSON is read-only `/api/v1` (3 controllers). Inertia props are server-shipped; pages own empty/loading/error states. Artwork is served through the loopback `artwork.show` route (`bootstrap/app.php:31-33`, outside the web group), never directly from the asset host; the route's existence is not binding proof — binding is `api.ts:35,73`. |
| Engine vs Trainer rows | The promote step never overwrites `is_manual = true` rows, and writes one `data_sources` provenance row per fact inside `DB::transaction`. Matching is on normalized `match_key`, never on display strings. |
| Secrets | Phase 1 has no secrets. Any future key goes through `.env` only; `env()` is allowed only inside `config/`. |

## Out of scope

Authentication, authorization, multi-tenancy, cloud deployment, image uploads, race-outcome prediction, image-based inputs, dual storage, and browser-side authoritative data are all cut by `PRD.md` §6 and are not security controls of this application.

## Operational notes

- `composer audit` and `npm audit --omit=dev` must be clean of reachable critical/high advisories before tagging.
- Static gates (Pint, PHPStan level 6, typecheck, lint, lore gates, citation ratchet ≤ 708) are local; no CI runs them (see `CONTRIBUTING.md`).
- Known limitations are recorded in `KNOWN-ISSUES.md`; do not silently repair defects found during documentation work.

## Gaps — owner decisions needed

- Supported versions: no statement of which TrainerDesk releases are supported. `VERSION.md` self-declares `3.0.0` pre-release but is internally contradictory and no `3.0.*` tag exists. This is a gap, not NOT APPLICABLE: the security-policy role applies to this application, and the owner must declare supported TrainerDesk releases (not a PHP/Laravel compatibility matrix).
- Vulnerability reporting: no private vulnerability-reporting route is established (no `SECURITY.md` advisory process, no GitHub security advisories enabled, no support contact). This is a gap, not NOT APPLICABLE. No reporting route, support promise, or enabled GitHub feature is invented here.
