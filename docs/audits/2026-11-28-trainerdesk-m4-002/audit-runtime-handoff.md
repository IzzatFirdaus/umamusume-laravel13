# TrainerDesk Audit Runtime Handoff — AUD-20261128-002

**Recipient:** Hermes audit agent (independent)
**Audit directory:** `docs/audit/2026-11-28-trainerdesk-m4-002/`
**Repository:** `D:/Projects/umamusume-laravel13`
**Status:** NOT PROVISIONED — containment gate #294 held. Owner authorization required before any provisioning or execution.

---

## Determination

The dedicated audit runtime is **configured but not established**. Containment gate #294 is held (Backend Task#12 pending; owner authorization required; hold #234 preserved). No authorised application target exists. Per the audit mandate, the provisioner is **not executed**, port **8000 is not touched**, and the operational application on `http://127.0.0.1:8000` is **not modified or restarted**.

Exact outstanding requirement: **owner authorization to lift containment gate #294 / hold #234 and approve provisioning of the disposable audit runtime.** Until that lands, no running instance exists to hand off.

---

## 1. Authorised application URL

None established. No authorised application target.

- Operational app (do not touch): `http://127.0.0.1:8000`
- Audit runtime URL: pending authorization. Provisioner allocates a dynamic nonoperational loopback port in `32000-61000`, explicitly excluding `8000` and `8001`, once approved.

---

## 2. Repository revision & frontend asset identity

- HEAD: `cae5068e17fd310861e0f13cf9138358b3856b48` — `Revert "fix(career): give the six team tiles and the roster count a stated absence (KI-173 item 2)"`
- Working tree: 11 modified files, 24 untracked files (includes `tools/provision-browser-eval.ps1` rewrite).
- Frontend manifest: `public/build/manifest.json` exists (asset revision identity pending manifest hash read; not required to block handoff).

---

## 3. HTTP worker identity

No worker is running (provisioner not executed). When authorized, the provisioner will:

- Launch `php artisan serve --env=browser-eval --port=<allocated> --no-reload` from repo root.
- Record artisan PID, allocated port, session token, and DB path in `provisioning-evidence.json` under `.scratch-uma/browser-eval-<session-id>/`.
- Verify port ownership (`Get-NetTCPConnection` LISTEN owned by artisan PID, not 8000), `UMA_DATABASE_ROLE=browser`, `DB_DATABASE == UMA_EXPECTED_DATABASE`, `UMA_EXPECTED_PORT == allocated port`, and session token match.

---

## 4. Effective session/cache configuration

Planned (encoded in provisioner env, not yet active):

- `APP_ENV=browser-eval`, `APP_URL=http://127.0.0.1:<port>`
- `ADVISOR_AI_ENABLED=false`, `LANGFUSE_ENABLED=false`, `LATITUDE_TRACING_ENABLED=false`
- `UMA_DATABASE_ROLE=browser`, `UMA_EXPECTED_DATABASE=<absolute synthetic DB path>`
- Case-variant env vars deduplicated before child spawn (Windows env-block case-insensitivity).
- Session/cache storage isolated to the session-private synthetic DB; no scheduler or queue workers started.

Gap: `tools/.env.browser-eval` **does not exist** in the working tree (memory referenced it, but it is absent). Provisioner sets all required env vars explicitly in-process, so this is not a blocker, but it should be reconciled if a persisted env file is desired.

---

## 5. Disposable database identity & isolation evidence

Planned (not yet created by this session):

- Path: `database/synthetic-browser-<session-id>.sqlite` (session-private, distinct from canonical `database/database.sqlite`).
- Note: a stale `database/synthetic-browser.sqlite` (3,432,448 bytes) already exists from prior Delivery #283/#303 work; it is git-status-clean (tracked or ignored). The new provisioner creates a **new session-private** file and removes it on cleanup, so the stale file is not reused and not confused with the active one.
- Isolation proof points (provisioner steps):
  - Pre-flight: `php` on PATH, `artisan` present.
  - Migrations + seed run against the synthetic DB only; canonical `database/database.sqlite` never touched.
  - Independent PDO validity check: opens `$dbAbs` directly and requires ≥1 table, proving migrations landed on the synthetic DB, not canonical.
  - Path comparison: synthetic DB realpath != canonical DB realpath.
  - Trap/backstop cleanup: any terminating error (incl. Ctrl+C) stops the artisan child and removes the synthetic DB + `-shm`/`-wal` sidecars before exit.

---

## 6. DevTools, SSR & provider containment evidence

Planned via env (not yet active):

- Inertia DevTools recording: disabled (`APP_ENV=browser-eval`; Inertia DevTools gate on non-production/dev as applicable).
- Inertia SSR: disabled.
- External Advisor providers & outbound integrations: disabled (`ADVISOR_AI_ENABLED=false`, `LANGFuse_ENABLED=false`, `LATITUDE_TRACING_ENABLED=false`).
- No scheduler or queue workers: scheduler not invoked; no queue worker processes started.

---

## 7. Permitted audit operations

Once authorized and provisioned, the Hermes agent may:

- Render frontend states (empty, populated, loading, validation, refusal, error) against the disposable synthetic DB.
- Exercise workflows via the audit runtime URL (allocated port) and `/up` health endpoint.
- Use direct local Playwright measurement capability (already verified).
- Test without modifying genuine Trainer records (canonical DB untouched).

Must NOT:
- Modify or restart the app on port 8000.
- Write to `database/database.sqlite`.
- Re-enable Advisor/Langfuse/Latitude or scheduler/queue workers.
- Execute the provisioner without owner authorization lifting gate #294 / hold #234.

---

## 8. Fixture inventory

Synthetic fixtures only, loaded via `php artisan db:seed --class=DatabaseSeeder` against the session-private DB (provisioner step 5). No genuine career data. Specific fixture dataset identity pending seed inspection (not required to block handoff).

---

## 9. Reset & cleanup procedure

- Stop: `Stop-Process -Id <artisan PID> -Force`
- Clean: `Remove-Item -Recurse -Force .scratch-uma\browser-eval-<session-id>\`
- The provisioner's `Cleanup` function auto-runs on any failure: stops artisan, removes synthetic DB and sidecars.
- Stale `database/synthetic-browser.sqlite` (prior delivery) is left untouched; not part of this session's lifecycle.

---

## 10. Remaining limitations

1. **Containment gate #294 held** — Backend Task#12 pending; owner authorization required. This is the exact outstanding requirement; nothing else blocks.
2. **Provisioner execution held** (#294). The script is statically remediated and AST-parse clean (SHA-256 `AE78224FF48099E557775EC4634C00D594DBF0A6681BF6D73E57EE3DEADF8DD2`) but must not be run until authorized.
3. **`tools/.env.browser-eval` absent** — env is set in-process by the provisioner; persisted file not required but unreconciled.
4. **Frontend asset manifest hash not read** — asset identity pending, non-blocking.
5. **No running instance exists** to hand off until authorization lands. This document is the handoff artifact; the live instance follows authorization.

---

## Next step (owner)

Authorize lifting containment gate #294 / hold #234 and approve provisioning. On approval, execute `tools/provision-browser-eval.ps1` once, capture the `provisioning-evidence.json` (URL, PID, port, DB path, session token), and hand the running instance to the Hermes audit agent.
