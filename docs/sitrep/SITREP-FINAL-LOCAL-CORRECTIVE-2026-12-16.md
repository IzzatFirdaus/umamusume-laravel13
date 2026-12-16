# Final local corrective pass 2026-12-16

PARTIAL - HOLD - DO NOT INTEGRATE - NOT RELEASE QUALIFIED. Continues `2df907d6` (tree `97bb5954`).
Composer comparison is accepted and not repeated.

## Accounting (corrected)

| Measure | Value | How |
| --- | --- | --- |
| Local-only commits before this pass | 9 | `git log --oneline 9520fc7a..HEAD` |
| Local-only commits after `c5384a04` | 10 | plus this record |
| Cloud-only commits | 70 | `git rev-list --left-right --count` at last measure |
| Unique local changed paths | 7 at `2df907d6` (6 earlier + delta record); 8 after `c5384a04` adds no path | `git diff --name-only 9520fc7a HEAD` |
| Overlapping changed paths | 0 | `comm -12` against the Cloud branch |
| Local SITREP documents | 5 at `2df907d6` | `docs/sitrep/SITREP-*2026-12-16*` |
The earlier "six paths" figure was taken before the delta record was committed and is corrected in
`SITREP-LOCAL-IDE-COMPLETION-DELTA-2026-12-16.md` A.

## Security advisory reconciliation (completed)

Ledger: `ADVISORY-LEDGER-2026-12-16.md` (56 rows), machine source
`.scratch-uma/nativephp-20261216/advisory-ledger.json`.

| Scope | High | Medium | Low | Total |
| --- | --- | --- | --- | --- |
| Production | 7 | 31 | 10 | 48 |
| Development | 3 | 3 | 2 | 8 |
| Combined | 10 | 34 | 12 | 56 |

High by package: symfony/http-foundation 3, symfony/mime 3, amphp/http-server 2,
symfony/http-kernel 1, amphp/websocket 1. `symfony/http-kernel` is a production dependency
(transitive via laravel/framework); only the two amphp packages are development-only.

Applicability versus exposure: every row is package-level applicability against the locked
version. Demonstrated application exposure is established only where code uses the package:
`guzzlehttp/guzzle` in `app/Services/DataPipeline/SourceFetcher.php` (outbound fetch) and ten files
using `Http::`; Laravel/Symfony HTTP and MIME reach every web request. No `League\CommonMark`
consumer was found in `app/`, so CommonMark advisories are applicability-only unless a framework
markdown path invokes them. Severity is the audit's own field; no exploitability judgement.

Historical versus current: 30 advisories predate 2026-12-16; **26 Symfony advisories were
published on 2026-12-16**, after the nine-package proposal was authored. Fixed releases exist:
Symfony v8.1.15 and v8.2.2, vlucas/phpdotenv 5.8.1, amphp/http-server 3.4.9, guzzle 8.6.4, commonmark
2.10.13, framework 13.46.0+, amphp/websocket 2.0.5, mcp 1.4.0, pint 1.32.4, and nesbot/carbon
3.15.2 (released 2026-12-02; addresses CVE-2026-140253 and CVE-2026-141398; an earlier statement
that no fix was published was wrong).

Nine-package proposal recovered from commit `42f00d19` (proposal against `770c5356`, lock
`255fd5bd...`): guzzle 8.7.0, promises 3.2.0, psr7 3.6.1, framework 13.46.0, commonmark 2.10.12,
carbon 3.15.2, amphp/websocket 2.0.5, mcp 1.4.0, pint 1.32.4. It clears **25 of 56** current
advisories; the unresolved remainder is amphp/http-server (3), all six Symfony packages (26),
phpdotenv (2, package vlucas/phpdotenv). It is not complete coverage.

Prioritised remediation (recommendation only; nothing adopted):
1. Symfony security set to 8.2.2 (clears 26, all six packages, includes 7 production highs).
2. laravel/framework 13.46.0+ (clears 10 medium).
3. guzzle 8.6.4+ (clears 5) with its promises/psr7 dependants.
4. league/commonmark 2.10.13 under the approved constraint change.
5. vlucas/phpdotenv 5.8.1 (2).
6. Dev-only: amphp/http-server 3.4.9, amphp/websocket 2.0.5, laravel/mcp 1.4.0, laravel/pint 1.32.4.
7. nesbot/carbon: no fix published; monitor.
Each step needs owner approval, a lock refresh, full regression and E1 re-verification.

## KI-174 corrected implementation matrix

Replay: `.scratch-uma/nativephp-20261216/ki174-replay/retry-edge-cases.mjs` (`node --check` ->
parse-ok; NOT EXECUTED).

| # | Case | Implementation | Trigger | Assertion |
| --- | --- | --- | --- | --- |
| 1 | keyboard retry focus | existing lab (`retryPerformance`) | Enter on Retry | Retry refocused |
| 2 | cancellation | existing lab (`startPerformanceLoad`) | cancelAll during retry | focus retained, no successor change |
| 3 | pointer retry | extension `pointer-retry` | real pointer click | focus never moves to heading |
| 4 | deliberate focus movement | existing lab (`retryPerformance` moved step) | focus elsewhere before finish | focus stays elsewhere |
| 5 | disconnected Retry | extension `disconnected-retry` | Enter, element removed pending | heading focused, alert kept |
| 6 | successful recovery | existing lab (`retryPerformance` success) | recovered response | `+3 at turn 27`, no alert |
| 7 | failed retry | extension `failed-retry` | Enter, still rescued | Retry enabled and focused, alert |
| 8 | stale response | existing lab (`startPerformanceLoad`, +99 guard) | late cancelled response | `+99` never shown |
| 9 | multiple attempts | extension `repeated-attempts` | two independent Enters | 2 GETs, second settles after first |
| 10 | unmount pending | extension `unmount-pending` | Inertia navigation away while pending | no page error; BLOCKED without a second route |
| 11 | delayed response timing | existing lab (`startPerformanceLoad` holds) | held route | deterministic via holds |
| 12 | heading recovery | existing lab + extension `keyboard-access` | recovered response | heading focused |
| 13 | prevention of focus theft | extension `pointer-retry` + existing moved step | pointer / moved focus | heading not stolen |
| 14 | keyboard navigation | extension `keyboard-access` | Tab to Retry, Enter | reachable within 10 hops and recovers |

Aggregate: FAIL if any scenario fails, INCOMPLETE if any is blocked, PASS only if all six extension
scenarios pass and none is blocked. `unmount-pending` is BLOCKED until the harness serves a second
Inertia route. Cases 1, 2, 4, 6, 8, 11, 12 remain unexecuted acceptance evidence.

## Launcher fixture results

`tools/native-dev.ps1` boundary fix `c5384a04`: empty and whitespace-only `path.txt` -> "path.txt
empty"; `electron.exe` absent -> "executable missing"; `../../outside.exe`, sibling `dist-other`,
absolute `C:\Windows\notepad.exe` and `.` -> "path.txt invalid"; valid install -> ok. Eight fixtures
verified; `-CheckOnly` exit 0; no cleanup recommendation.

## Owner decisions

| Decision | Recommendation |
| --- | --- |
| Composer constraint set | Mixed or B (accepted comparison) |
| Lock metadata refresh | after manifest approval |
| Security remediation set | Symfony 8.2.2 first (section above) |
| Nine-package proposal | superseded in coverage; re-scope |
| Stripe A/B/C, B1 case 8 | owner |
| Desktop launch, KI-174 replay execution | owner execution / clearance |

## Handoff

To Codex Cloud / Release Assessment / Main: mcode branch `nativephp/local-dev-20261216`, latest
code commit `c5384a04` plus this record. New work: launcher path-boundary fix; complete 56-entry
advisory ledger; nine-package proposal recovered and shown to cover 25/56; KI-174 replay rewritten
(six uncovered scenarios, aggregate non-pass on blocked). Roadmap `7a236890`, master and candidate
untouched; no dependency adoption, runtime, browser, database, integration or publication.
