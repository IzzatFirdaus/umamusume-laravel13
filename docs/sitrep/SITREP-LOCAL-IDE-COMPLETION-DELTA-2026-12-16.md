# SITREP local IDE completion delta 2026-12-16

Corrective delta after independent review of `c7ed8921`. Prior full reports are kept as history
and corrected only where noted; corrected values appear here with the evidence that produced them.
PARTIAL - HOLD - DO NOT INTEGRATE - NOT RELEASE QUALIFIED.

## A. Candidate identities

| Point | Identity |
| --- | --- |
| Start of this round | `c7ed8921` (tree `34f355ba`) |
| End of this round | see section H (committed record) |
| Roadmap | `7a236890` (tree `997e3ac9`), unchanged; no newer published evidence |
| Master / master-candidate | `9520fc7a` / `581cef3a`, unchanged |
| Local unique changed paths | seven: `README.md`, `tools/native-dev.ps1`, five `docs/sitrep/SITREP-*2026-12-16*.md` (the count of six was taken before this delta record was committed) |
| Overlap with Cloud changed paths | 0 |

Seven commits existed at `c7ed8921`; this round adds two (launcher correction, this record).

## B. Mixed Composer comparison (executed, scratch only)

Scratch `.scratch-uma/composer-constraints-20261216/mixed` from the verified pair
(`composer.json` `d0af0efb...`, `composer.lock` `8358416f...`).

| Value | Result |
| --- | --- |
| Manifest SHA-256 | `fa8dbe47300bdbe7d97645ecd82510fddbca62182498c08d8966ecfc456fe563` |
| Lock SHA-256 before / after refresh | `a8c83f2acc9a4f52655d5f9968c647fd91f6abef2c79fdd7d50e099749085915` / `d0fd6afa5825b757becc2905d26152c47c60c2dd73e6a0cf9a99ff4a20b5d0e3` |
| Strict before refresh | exit 2 (lock content-hash only; all four warnings gone) |
| `composer update --lock --no-install` | exit 0, "Nothing to modify in lock file" |
| Strict after refresh | exit 0 |
| Packages / packages-dev | 82 -> 82, 79 -> 79 |
| Package identity (name, version, source ref/url, dist ref/url/shasum) | equal |
| content-hash | `82ef5573...` -> `5a46f1a39758c2a8c40b003e6f5662f2` |
| plugin-api-version | 2.11.0 -> 2.9.0 |
| `published-time` dropped | six packages (same as B and C) |
| platform / platform-dev | unchanged |

Effective ranges (Composer semver library): Inertia `^3.5` = 3.5.x-3.x; CommonMark `^2.10.2` =
2.10.x fix; `~2.3.0` = 2.3.0 <= v < 2.4.0; `~1.2.0` = 1.2.0 <= v < 1.3.0.

Mixed versus B and C: identical strict results, identical package identity, identical metadata
classes. Mixed differs from B only in NativePHP exposure (2.3.x versus admitting 2.4-2.6) and from
C only in Inertia/CommonMark patch eligibility. Material benefit of broader NativePHP minors is
NOT established while Windows qualification is pending: 2.5.0+ adds a guzzle requirement and
upstream 2.x carries API deprecations for v3, so a routine `composer update` under `^2.3` could
move packaging-relevant code before E1 re-verification. Mixed is therefore the defensible choice
if containment of NativePHP change is preferred; caret remains acceptable with mandatory E1
re-runs. Repository manifest/lockfile still unmodified.

## C. Security advisory reconciliation

Machine-readable capture: `.scratch-uma/nativephp-20261216/audit-full.json`
(`composer audit --no-plugins --format=json`, 2026-12-16).

- With dev packages: 56 advisories over 15 packages. Production-only (`--no-dev`): 48 over 11.
  The difference is exactly the four dev packages: amphp/http-server v3.4.7 (3),
  amphp/websocket v2.0.4 (1), laravel/mcp v1.0.0 (3), laravel/pint v1.32.1 (1).
- CommonMark contributes 3 of the 48, so the other ten production packages carry 45.

| Package | Locked | Kind | Advisories | Affected (locked) | Fixed |
| --- | --- | --- | --- | --- | --- |
| laravel/framework | v13.44.1 | direct prod | 10 | < 13.45.0 or < 13.46.0 | 13.46.0+ |
| symfony/http-foundation | v8.1.12 | transitive prod | 8 | listed 8.1/8.2 ranges | 8.1.15 / 8.2.2+ |
| symfony/http-kernel | v8.1.12 | transitive prod | 7 | listed 8.1/8.2 ranges | 8.1.15 / 8.2.2+ |
| guzzlehttp/guzzle | 8.5.0 | transitive prod | 5 | < 8.6.4 etc. | 8.6.4 |
| symfony/mime | v8.1.10 | transitive prod | 5 | listed | per advisory |
| league/commonmark | 2.10.2 | direct prod | 3 | <= 2.10.8 | 2.10.9+ |
| symfony/routing | v8.1.12 | transitive prod | 3 | listed | per advisory |
| nesbot/carbon | 3.15.1 | transitive prod | 2 (CVE-2026-141398, -140253) | <= 3.15.1 | next release |
| symfony/mailer | v8.1.12 | transitive prod | 2 | listed | per advisory |
| vlucas/phpdotenv | v5.8.0 | transitive prod | 2 | < 5.8.1 | 5.8.1 |
| symfony/error-handler | v8.1.10 | transitive prod | 1 | listed | per advisory |

All are currently applicable (the audit evaluates the locked versions), not historical. Severity
is not authoritatively supplied in the audit output, so none is asserted. The nine-package
proposal's exact member list is not present in the current tree (only referenced in SITREPs); its
coverage cannot be confirmed for this list, and several entries (carbon, guzzle, phpdotenv,
framework, Symfony) have fixes only in newer releases than it may have targeted. Do not assume it
is complete.

Prioritised smallest compatible remediation (recommendation only, nothing adopted):
1. `league/commonmark` 2.10.13 under the approved constraint change (already admitted by B/C/mixed).
2. `laravel/framework` patch line to 13.46.0+ (clears 10).
3. `vlucas/phpdotenv` 5.8.1 (clears 2, likely via framework).
4. Symfony 8.1/8.2 patch set and `guzzle` 8.6.4+ (clears most of the remainder).
5. `nesbot/carbon` when a fixed release exists.
Each step requires owner approval, a lock refresh, and the full regression + packaging verification.

## D. KI-174 coverage matrix

Existing lab pair (`tools/frontend-rescue.mjs`) covers: keyboard retry focus, cancellation, deliberate focus movement, stale-response rejection, heading recovery, wrong-reload detection.
Corrected extension `.scratch-uma/nativephp-20261216/ki174-replay/retry-edge-cases.mjs`
(syntax-checked `node --check` -> parse-ok; NOT EXECUTED) covers:

| Scenario | Initial | Trigger | Expected request | Response | Focus | Visible | Assertion |
| --- | --- | --- | --- | --- | --- | --- | --- |
| pointer-retry | rescue fixture | pointer click Retry | 1 partial GET | recovered | not heading | recovered, no alert | focus not stolen |
| disconnected-retry | rescue fixture | Enter, Retry removed pending | 1 partial GET | rescued | heading | alert kept | uncancelled fallback |
| failed-retry | rescue fixture | Enter Retry | 1 partial GET | rescued | Retry enabled | alert | no false success |
| repeated-attempts | rescue fixture | two Enter retries | 2 partial GETs | rescued, recovered | heading | recovered | stale 1st cannot satisfy 2nd |
| unmount-pending | rescue fixture + route | Retry then navigate | 1 partial GET | recovered | none asserted | no page error | no unhandled rejection |
| keyboard-access | rescue fixture | Tab to Retry, Enter | 1 partial GET | recovered | heading | recovered | reachable and activates |

Failure conditions, 15 s bounded timeouts, per-scenario endpoint isolation, 599 for unexpected
requests, cleanup in `finally`, and `pageerror` capture are implemented. `unmount-pending` reports
BLOCKED unless the harness supplies a second Inertia route (`otherUrl`). Remaining gaps: cases
needing a real build (multiple attempts at 100/200/400% zoom) stay in the existing zoom workflow.

## E. Launcher review and corrections

`27c6694e` was reviewed and corrected by `436d647c`:
- It advised removing `node_modules/electron`, an unverified destructive cleanup. Now: report the
  state and point to an authorised `npm ci`.
- Missing `path.txt`, empty `path.txt`, whitespace-only `path.txt`, missing executable, invalid
  (escaping) path and a healthy install are classified; an empty-file null crash found in the
  fixture exercise was fixed (`"$(...)"`). Six fixture states exercised with correct results.
- The absent-dependency case gets a distinct notice. No reinstall, no launch performed.

## F. Outstanding Windows preparation

- Interactive procedure: owner runs `pwsh -NoProfile -File tools/native-dev.ps1` from the desktop
  (any IDE terminal or PowerShell); `-CheckOnly` first prints the environment. Expected logs:
  `%APPDATA%/<app>/nativephp-main.log` plus the console; dev DB `database/nativephp.sqlite`;
  protected `database/database.sqlite` untouched.
- Packaging readiness matrix: see `SITREP-LOCAL-IDE-COMPLETION-2026-12-16.md` (version source,
  win x64 PHP 8.5, NSIS per-user, unsigned default, updater disabled, `app-update.yml` emitted).
  Unverified: installer identity, signing, packaged acceptance, containment (E1).
- Electron startup: session-environment GUI failure observed; underlying cause unproven; desktop
  evidence outstanding.
- 58-target frontend ledger exists at `docs/audits/2026-12-16-continuation/contracts/coverage.tsv`
  (Cloud-owned, not duplicated here).

## G. Documentation discrepancies resolved

- `SITREP-LOCAL-IDE-COMPLETION-2026-12-16.md`: correction note added; Electron classification
  restated as unproven underlying cause; launcher section now cites `436d647c`; KI-174 section now
  describes the full six-scenario extension.
- Earlier "no overlapping paths" statement: confirmed still true (intersection 0), and a
  "self-contained only" claim is absent from the current baseline (path matrix says "behind" for
  candidate/backend/fullstack/docs), so no correction is needed there.
- Six unique changed paths and seven (now eight) local commits: confirmed by `git diff --name-only`.
- CommonMark exposure remains until a version remediation is adopted: restated in section C.
- Historical Cloud convergence SITREP is not edited (branch ownership); its "no stashes"
  statement concerns Cloud's environment, not this repository, which has seventeen stashes.

## H. Changed paths and local commits

| Commit | Paths |
| --- | --- |
| `436d647c` | `tools/native-dev.ps1` |
| (this record) | `docs/sitrep/SITREP-LOCAL-IDE-COMPLETION-2026-12-16.md` (corrections), `docs/sitrep/SITREP-LOCAL-IDE-COMPLETION-DELTA-2026-12-16.md` (new) |

Generated and uncommitted: `nativephp/electron/build/php/`. Scratch, uncommitted:
`.scratch-uma/composer-constraints-20261216/{base,caret,tilde,mixed}`,
`.scratch-uma/nativephp-20261216/{ki174-replay,audit-full.json,electron-fixtures}`.

## I. Remaining owner decisions

| Decision | Recommendation | Permission |
| --- | --- | --- |
| Composer constraint set | Mixed or B (see B) | approve manifest change |
| Lock metadata refresh | after manifest approval | separate approval |
| Dependency upgrades (section C) | staged remediation 1-5 | separate approval each |
| Nine-package proposal | re-verify membership before use | separate approval |
| Stripe A/B/C | owner chooses | owner decision |
| Desktop launch | owner runs launcher | owner execution |
| KI-174 replay execution | after browser clearance | execution permission |

## J. Handoff

To Codex Cloud / Release Assessment / Main: mcode local work continues on
`nativephp/local-dev-20261216`. This round added `436d647c` (launcher diagnostic correction) and a
delta record. Mixed Composer configuration was measured: strict exit 2 -> refresh -> 0, package
identity unchanged, same metadata classes as B/C. Security audit reconciled: 48 production
advisories over 11 packages (CommonMark 3; the 56/15 figure includes four dev packages). KI-174
replay extension rewritten with six uncovered scenarios, syntax-checked, unexecuted. Roadmap
`7a236890` untouched; master and candidate untouched. No dependency adoption, runtime launch,
browser execution, database operation, integration or publication occurred. Main keeps sole
integration authority; Cloud keeps roadmap ownership.
