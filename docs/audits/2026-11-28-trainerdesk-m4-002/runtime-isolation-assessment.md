# AUD-20261128-002 | Runtime isolation decision
2026-11-28T07:49:00.854068+00:00, master `cae5068e17fd310861e0f13cf9138358b3856b48`. **No authorised application target established. Browser measurement capability established.** No app request, harness invocation or setup operation performed.

## Side effects by boundary
- `config/session.php:21`, `config/cache.php:18` and AGENTS.md §10: documented database stores. Actual worker overrides not introspected. `bootstrap/app.php:47` appends Inertia middleware to the web group, not a stateless route group. Laravel `StartSession.php:118,129,245` can collect expired sessions and saves a session even after ordinary page reads. Cache misses may insert values; not every GET writes cache. Isolated cookies do not isolate either table.
- Private browser history, cookies, viewport, client-only disclosures and emulated colour scheme are distinct from session-backed wizard choices. Scenario selection submits PUT before Continue. A session/cache exception does not permit setup, changes to preferences, run/turn mutations, import, backups or exports.
- Provider calls and telemetry can have effects outside SQLite. Browser request interception does not constrain server egress. Prove provider flags and server-side paths safe before enabling a target. Do not start scheduler or workers.

## Browser evidence, not application evidence
Connector snapshot worked on about:blank. Repeating static `/favicon.svg` reproduced `TimeoutError: page._snapshotForAI: Timeout 5000ms exceeded`. Despite that error, subsequent evaluate returned pathname `/favicon.svg`, document root `svg`, readyState `complete`, then timed out while snapshotting. Navigation succeeded; failure is in the connector snapshot step on this document. Not evidence that HTML application pages fail; underlying cause unknown.

Direct local Playwright 1.63.0, Chromium 153.0.8010.12, **resolved alternative**: launched fresh headless context with service workers blocked and browser temp under private scratch. Intercepted all page requests and fulfilled a single HTML document in memory (no DNS or external site required). Raw probe result:
```json
{"browser":"153.0.8010.12","dims":[390,120,"rgb(1, 2, 3)"],"width":320,"pngBytes":4833,"signature":"89504e470d0a1a0a","net":[200],"log":["audit-probe"],"snapshot":"- heading \"Audit probe\" [level=1]"}
```
Independent accessibility snapshot, geometry, style, viewport change, PNG signature, console and response events verified. PNG held in memory. HTTP 200 here is for the intercepted document, not Laravel. This enables real measurement later; it does not relax the write boundary.

## Continuation options
|Option|Evidence, prerequisites and decision|
|---|---|
|A. Existing disposable instance|No matching `.scratch-uma/browser-eval-*/provisioning-evidence.json`; default harness port 8123 not listening. A listening port or old scratch directory is not proof of ownership. No unrelated listener probed. Smallest safe path if owner supplies an already provisioned, exclusive loopback target, its approved session/worker identity, expected noncanonical DB digest, provider-off evidence, asset revision and permission for B-01. Reject on mismatch.|
|B. Repository test harness|`playwright.config.ts`, `tests/browser/global-setup.ts:330-382`, `support/server-identity.ts:163ff`: checks free port, refuses server reuse, binds scratch DB to browser role, checks token and DB digest before tests. **Do not invoke here**: config publishes a temp manifest; setup clears shared Laravel config cache, deletes/recreates its selected SQLite file, migrates and seeds; teardown removes artifacts. No guarantee of provider isolation from DB isolation. Requires approved private execution environment, unique port, private paths including temp/output, fresh existing build and explicit setup permission. Do not run full suite for pilot.|
|C. Narrow owner exception on :8000|Lowest setup cost, **no domain isolation**. Requires written authorisation for incidental session writes, expiry cleanup and cache writes on the operational instance, plus validation that allowlisted requests have no other persistent or outbound effects. Limit to the two pilot routes and reviewed assets; reject unknown requests. If runtime logging/devtools or provider behaviour exceeds the exception, stop. No permission granted here.|
|D. Separately provisioned synthetic runtime|`tools/provision-browser-eval.ps1` is modified locally and its header explicitly holds execution for containment gate #294; #234 preserved. Uses unique synthetic SQLite under `database/` (outside allowed audit write roots), migrations/seeding, separate port and worker verification, provider-disable flags, logs and identity record. Needs owner/containment clearance for exact reviewed script, paths, setup, cleanup and worker identity before browsing. Prefer receiving verified target to provisioning on shared checkout.|

`composer serve:browser` changes session/cache drivers to file but still launches a server and does not isolate the domain database, provider calls or shared storage. Not an alternative under present authority.
