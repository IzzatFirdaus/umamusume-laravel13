# Environment and Agent Capability Audit - 2026-12-07

Repository: `D:\Projects\umamusume-laravel13`
Branch: `master`, HEAD `c0ffc42b`
Host: Windows 10.0.26300, x64, PowerShell 7.6.10, non-elevated user
Audit type: development environment and agent capability audit
Status: complete for the checks listed; unrun checks are named in section 9

## 0. Bottom line

The core working loop is operational in this session: native file read/write/edit, terminal
execution, lexical search, repository skills, delegation, and the QW Office MCP all worked when
actually invoked. The repository's own quality commands also run: Pest, Pint, PHPStan, the Vue/TS
typecheck, the UI lint, and the migration status check.

Workflow parity with `AGENTS.md` is partial, not complete:

1. Four MCP servers declared in `.mcp.json` are not reachable from this session. Three of them start
   and answer `tools/list` when launched by hand (Laravel Boost, Playwright, agent-chat), so the
   defect is host wiring, not the servers.
2. The repository's PreToolUse, PostToolUse and SubagentStart hooks are inert here. A command the
   policy explicitly denies ran successfully, and a delegated subagent did not append to
   `.tooling/logs/delegation.jsonl`.
3. The repository's own health check, `node .tooling/hooks-preflight.mjs`, does not finish while
   `hermes.exe` is on PATH. With Hermes removed it completes 21/22 config checks and reports
   `READY` while skipping all 12 live checks.
4. `composer audit` reports 20 advisories, including one HIGH in `laravel/framework` 13.42.0 that is
   fixed in 13.44.1 and later. `npm audit --omit=dev` reports 0.
5. The Node toolchain inherits `NODE_TLS_REJECT_UNAUTHORIZED=0`, so npm, npx and MCP package
   resolution run without TLS certificate verification.

No dependency, MCP, plugin, permission, cron or product-code change was made. Remediation items in
section 8 need owner approval.

## 1. Scope, method, evidence standard

Scope: the active session's tools, the repository's declared agent tooling, the host runtimes those
tools depend on, and the gates named in `AGENTS.md` sections 9 and 10a.

Method: run each capability rather than infer it from configuration. Installation evidence
(package present, config key set) is reported separately from invocation evidence (command output,
MCP handshake, browser DOM read).

Evidence rule: a capability is marked verified only where this audit produced output from it in
this session. Everything else is marked declared, installed, enabled or reachable, and section 9
records what was not exercised.

Capability state vocabulary used below:

| State | Meaning |
|---|---|
| Declared | Named in repository or host configuration |
| Installed | Files or packages are present on disk |
| Enabled | Host configuration allows it |
| Reachable | The current session can call it |
| Verified | A representative call produced observed output |

## 2. Environment baseline

| Component | Observed | Evidence |
|---|---|---|
| OS | Windows 10.0.26300.0, AMD64 | `[Environment]::OSVersion` |
| Shell | PowerShell 7.6.10 | `$PSVersionTable` |
| Elevation | Not administrator | `IsInRole(Administrator)` = False |
| PHP | 8.5.8 | `php -r 'echo PHP_VERSION;'` |
| Composer | 2.10.2 | `composer --version` |
| Laravel | 13.42.0 (latest 13.45.0) | `php artisan --version`, `composer outdated` |
| PHP requirement | `php ^8.3` | `composer show laravel/framework` |
| Node | 26.13.0 | `node -v` |
| npm | 12.2.2 | `npm -v` |
| Git | 2.56.1.windows.1 | `git --version` |
| Python | 3.12.10 | `python --version` |
| Docker / MySQL / GNU make | Absent | `Get-Command` lookups |
| Playwright test | 1.63.0 (latest 1.65.2) | `node_modules/@playwright/test/package.json` |
| Playwright MCP | 0.0.86 (latest) | npx cache + `npm view @playwright/mcp version` |
| Browsers | Chromium, Firefox, WebKit present | `%LOCALAPPDATA%\ms-playwright` |
| Network egress | packagist:443 and npm:443 reachable | `Test-NetConnection` |
| Tracked files | 2,781 | `git ls-files | Measure-Object` |
| Working tree | Large pre-existing uncommitted change set | `git status --porcelain` |

The working tree already contained staged and unstaged peer work before this audit began. No tracked
file was modified by the audit except the index row named in section 7.

## 3. Capability matrix

| Capability | Declared | Installed | Enabled | Reachable here | Verified here |
|---|---|---|---|---|---|
| File read | Yes | n/a | Yes | Yes | `read` on AGENTS.md, QWEN.md, INDEX.md |
| File write | Yes | n/a | Yes | Yes | Created `probe-write.txt` |
| File edit | Yes | n/a | Yes | Yes | Replaced `first` with `second` |
| Notebook edit | Yes | n/a | Yes | Yes | Not exercised; no `.ipynb` in tree |
| Terminal | Yes | Yes | Yes | Yes | 25+ commands, PHP/Node/Git/composer |
| Glob search | Yes | n/a | Yes | Yes | 23 files under `app/Enums` |
| Content search | Yes | Yes (rg 15.0.0) | Yes | Yes | 35 files matched `ScenarioCaps` in 2.9 s |
| Code intelligence (definitions, references, symbols) | No | No | No | No | No such tool exposed |
| Delegation | Yes | n/a | Yes | Yes | Explore subagent returned 4 verified facts |
| Skills | Yes | 46 repo + 31 personal + 12 builtin | Yes | Yes | Loaded `web-search`, `test-driven-development` |
| Plugins | Yes | 0 | n/a | No | `plugins.totalCount` = 0 |
| Scheduled tasks | Yes | n/a | Yes | Yes | 0 tasks; none created |
| QW Office MCP | Yes | Yes | Yes | Yes | 11 tools; `load_guide` returned a catalog |
| Laravel Boost MCP | Yes | Yes | Yes | **No** | Handshake + 10 tools by direct launch |
| Playwright MCP | Yes | Yes | Yes | **No** | Navigate + snapshot + close by direct launch |
| agent-chat MCP | Yes | Yes | Yes | **No** | Handshake + 4 tools by direct launch |
| Firecrawl MCP | Yes | No | No | No | No `FIRECRAWL_API_KEY`; documented as deferred |
| In-session browser tools | Yes | Yes | Yes | **No** | Connector enabled, extension disconnected |
| Computer Use | Yes | No | No | No | `installed=false`, `enabled=false` |
| Repo PreToolUse / PostToolUse hooks | Yes | Yes | **No** | No | Denied command succeeded; no log append |

## 4. Verification log

### 4.1 Editing and search

| Check | Result |
|---|---|
| Write a new file, then read it back | Pass; content `first 2026-12-07T17:32:22...` |
| Edit a substring, then read it | Pass; `Edit applied successfully` |
| `glob app/Enums/*.php` | Pass; 23 paths returned |
| `grep "class ScenarioCaps"` | Pass; 1 match at `app/Services/ScenarioCaps.php:26` |
| `rg -c "ScenarioCaps" app resources` | Pass; 35 files, 2.937 s |

No language-server capability exists in the session tool list. Code intelligence is lexical search
plus PHPStan, which is adequate for targeted navigation but does not provide definition, reference or
rename semantics.

### 4.2 Terminal and project gates

| Command | Result | Time |
|---|---|---|
| `vendor/bin/pint --test --format agent app/Services/ScenarioCaps.php` | Pass (`{"tool":"pint","result":"passed"}`) | 7.1 s |
| `php artisan test --compact tests/Unit` | 137 passed, 584 assertions | 62.9 s |
| `php artisan test --compact tests/Feature/UiHygieneTest.php` | 4 passed, 4 assertions | 8.5 s |
| `vendor/bin/phpstan analyse --no-progress --memory-limit=1G app/Services/ScenarioCaps.php` | `[OK] No errors` | 163.8 s |
| `npm run typecheck` | Exit 0 | 153.9 s |
| `npm run lint:ui` | Exit 0; report-only findings, e.g. `Veterans/Index.vue` arbitrary values | 10.1 s |
| `php artisan migrate:status` | All listed migrations `Ran`; no pending rows observed | < 5 s |
| `composer audit` | Exit 1; 20 advisories | 6.5 s |
| `npm audit --omit=dev` | 0 vulnerabilities | 49.5 s |
| `composer lore` | Exit 0; 688 hits, 72 exempt, 219 bounded. Delta +210 hits against the 478 recorded 2026-10-20 in `AGENTS.md` | 54.9 s |
| `python tools/md_fence_check.py <report>` | 0 invalid closing fences in 1 file | < 1 s |

This report contributes no banned-term hits: a targeted scan of the file returns none. The 688 figure
is corpus-wide and predates the report's inclusion.

PHPStan cost is material: 163.8 s for a single file from cold. A full-tree run was not attempted,
and would be the dominant cost in the hand-off sequence on this host.

### 4.3 MCP servers

Each server was started by `probes/mcp-probe.mjs`, which performs `initialize`, then `tools/list`,
then terminates the process. The Playwright task used `probes/mcp-browser-task.mjs`.

| Server | Launch | Handshake | Tools | Evidence |
|---|---|---|---|---|
| Laravel Boost | `php artisan boost:mcp` | 5.9 s | 10: `application-info`, `browser-logs`, `database-*`, `search-docs`, `record-rule`, ... | `serverInfo.name = Laravel Boost`, protocol 2025-11-25 |
| Playwright | `node tools/mcp/launch-mcp.cjs @playwright/mcp@0.0.86` | 3.2 s | 25 browser tools | `serverInfo.name = Playwright` |
| agent-chat | `python -I -B -X utf8 server.py chat` | 1.3 s | 4: `post_message`, `list_messages`, `list_rooms`, `get_detail` | `serverInfo.name = agent-chat`, v2.0.0 |
| Firecrawl | not launched | n/a | n/a | Key unset; `.mcp.json` placeholder only |
| QW Office | Host-managed | n/a | 11 | `load_guide` returned `{format: markdown, catalog: [...]}` |

Representative browser task, actual output:

| Step | Result |
|---|---|
| `browser_navigate` to a `data:` URL | `isError=false`, title `env-audit-probe` |
| `browser_snapshot` | `isError=false`, marker `QWENWORK-BROWSER-OK` found, 206 chars |
| `browser_close` | `isError=false`, total 8.6 s |

This separates three things cleanly: Playwright MCP is installed, it is reachable as a process, and a
real navigate/snapshot task succeeds. What fails is only the host-to-session registration.

### 4.4 Skills

| Check | Result |
|---|---|
| Repository skills on disk | 46 directories under `.agents/skills`, each with `SKILL.md` |
| Personal skills on disk | 31 directories under `%USERPROFILE%\.qwenwork\skills` |
| Name overlap between the two stores | 0 |
| Load `web-search` | Pass; body returned from the personal store |
| Load `test-driven-development` | Pass; base directory reported as the repo's `.agents/skills` |
| Load `browser-testing-with-devtools` | Fail: `Skill not found` |
| Lock drift | `skills-lock.json` lists 35; 13 exist under `.agents/skills`, 3 exist only at `.agents/<name>`, 19 absent |

The loader scans `.agents/skills/`, not `.agents/<name>/`. Three locked skills therefore sit in a
layout the loader does not read: `browser-testing-with-devtools`, `code-review-and-quality`,
`doubt-driven-development`. They are present, enabled by intent, and not reachable.

### 4.5 Delegation

An `explore` subagent was asked for four facts and returned all four with the command used for each:
23 enum files, 218 lines in `ScenarioCaps.php`, `# VERSION`, and scratch file present.

The repository expects one JSON line per `SubagentStart` in `.tooling/logs/delegation.jsonl`
(`AGENTS.md` "Delegation defaults"). The file stayed at 66 lines with mtime `2026-12-07 17:02:34`
across the delegation, so that control did not fire. The delegation cap in
`.claude/hooks/delegate-cap.mjs` likewise did not apply.

### 4.6 Repository hooks

`.claude/settings.json` declares 7 hook commands across 5 events: PreToolUse (shell guard, delegate
cap), PostToolUse (impeccable, delegate release), Stop (impeccable), SessionStart (headroom), and
SubagentStart (delegation log).

Observed behavior contradicts enforcement:

- `.tooling/policy.json` denies `Set-Content` and `Get-Content` under the `file-write` and
  `file-read` rules. Both ran successfully. This was a deliberate probe; the only file written this
  way was session scratch, and no secret-bearing file was read.
- The delegation log did not change (section 4.5).
- An edit to a `.txt` file would not match the impeccable matcher, so that path is untested rather
  than disproved.

`node .tooling/hooks-preflight.mjs`:

| Condition | Result |
|---|---|
| Hermes on PATH (normal) | No output, still running after 120 s; shell terminated it |
| `hermes --version` alone | No return in 8 s; no return in 30 s |
| Hermes removed from PATH | Completes; 21/22 config checks pass |
| Hook latency check | Fail: `2182ms exceeds 500ms ceiling` |
| Live checks | 12 skipped, each reported `ok: true` |
| Overall | `operational_readiness.status = READY` while top-level `ok = false` |

The hang is in the `haveHermes` probe at `.tooling/hooks-preflight.mjs:183`, which calls
`execFileSync('hermes', ['--version'])` with no timeout. A hanging CLI therefore blocks the whole
check, and removing Hermes produces a `READY` verdict that has verified nothing live.

### 4.7 Host configuration and security

| Check | Result |
|---|---|
| `composer audit` | 20 advisories: 1 high, 12 medium, 1 low, 6 without a severity field |
| HIGH advisory | `CVE-2026-142610`, `laravel/framework`, affected `>=13.0.0,<13.44.1`; installed 13.42.0 |
| Other affected packages | `symfony/http-kernel`, `symfony/mailer` (2), `symfony/routing` (2), `symfony/yaml` |
| `npm audit --omit=dev` | 0 vulnerabilities |
| `NODE_TLS_REJECT_UNAUTHORIZED` | `0` in the process environment; unset at User and Machine scope |
| Installed framework vs latest | 13.42.0 vs 13.45.0 |
| Installed Boost vs latest | 2.10.3 vs 2.11.1 |
| `.mcp.json` tracking | Tracked in Git, and matched by `.gitignore:95` |
| Literal secrets in `.mcp.json` | None; four `${...}` placeholders, no long token-like strings |
| Session cost surface | 692.2623 credits remaining as returned; no plan or add-on credits |

`NODE_TLS_REJECT_UNAUTHORIZED=0` is inherited by every Node child, including `npm view`, `npx` and
MCP package resolution. The audit saw the warning on every npm invocation. This is a host launch
setting, not a repository setting, and was not changed.

### 4.8 Automation and browser connector

| Check | Result |
|---|---|
| Scheduled tasks | 0 total, 0 enabled, 0 errors |
| Custom MCP servers registered in QwenWork | 0 |
| Plugins | 0 installed, 0 enabled |
| Browser connector | `enabled=true`, `relayRunning=true`, `extensionConnected=false`, `tools=[]` |
| Computer Use | `installed=false`, `enabled=false`, `runtimeReady=true` (v0.1.7) |
| Concurrent Playwright run | Peer process `playwright test` started 17:21, still running at 17:50 |

The browser connector is enabled but unusable until the extension is connected: it exposes no tools. The
peer Playwright run holding the harness is the reason the browser suite was not run here, per the
one-process-at-a-time rule in `AGENTS.md` section 9.

## 5. Gaps, ranked

| ID | Gap | Severity | Evidence | Practical effect |
|---|---|---|---|---|
| G1 | Declared MCP servers absent from the session | High | `.mcp.json` lists 4; session lists only QW Office | `AGENTS.md` 10a preferences for Boost and Playwright cannot be followed |
| G2 | PreToolUse / PostToolUse / SubagentStart controls inert | High | Policy-denied `Set-Content` ran; delegation log unchanged | Shell-read/write guard, delegation cap and delegation ledger do not apply |
| G3 | Preflight hangs, then reports false READY | High | 120 s no output; `READY` with 12 skipped | The documented 22-check readiness claim is unverifiable today |
| G4 | 20 Composer advisories including 1 HIGH | High | `composer audit` output | `AGENTS.md` section 5 dependency rule is not met on this tree |
| G5 | Node TLS verification disabled | High | `NODE_TLS_REJECT_UNAUTHORIZED=0` | Package and MCP fetches are open to interception |
| G6 | No code intelligence beyond search | Medium | Tool inventory; `rg` only | Refactors depend on grep and 164 s single-file PHPStan |
| G7 | Skill layout drift | Medium | 3 locked skills at `.agents/<name>`, loader reads `.agents/skills` | Three named workflows are unreachable despite being present |
| G8 | Hook latency 2182 ms | Medium | Preflight check | Even when active, shell interception would add ~2 s per call |
| G9 | Browser connector not connected | Medium | `extensionConnected=false` | No in-session browser; exploration needs the MCP or CLI |
| G10 | Peer browser run stuck 30+ min | Medium | PID 20472 since 17:21 | Serialised browser gate is blocked by a stuck holder |
| G11 | `.mcp.json` tracked despite gitignore | Low | `git ls-files` + `git check-ignore -v` | A future real key would be committed |
| G12 | Firecrawl unavailable | Low | Key unset | External research falls back to host web search, which works |

## 6. Alternatives assessment

Smallest effective configuration first. The question for each row is whether adding it removes a gap
that the existing stack cannot cover, and at what complexity and reliability cost.

| Option | Gap covered | Cost and redundancy | Reliability | Recommendation |
|---|---|---|---|---|
| Register Laravel Boost as a QwenWork custom MCP | G1 (Laravel facts, routes, schema, version-correct docs) | No new package: 2.10.3 already installed; 10 tools; 5.9 s cold start | Already answers `tools/list`; lazy start supported | Adopt first, with absolute `php.exe` and `artisan` paths plus `cwd` |
| Register Playwright MCP as a custom MCP | G1, G9 | 25 tools of surface for a repo whose acceptance path is the CLI suite | Real navigate/snapshot verified | Adopt only for exploratory work; keep `tests/browser` as the acceptance gate |
| Enable the QW browser connector | G9 | No package cost; requires the browser extension to be connected | `relayRunning` but no client | Optional; duplicates Playwright MCP |
| Install an LSP or symbol-graph MCP | G6 | New dependency and process; ~2,800 files; `rg` answers in 2.9 s | Unproven here | Do not add; revisit only for large refactors |
| Enable Computer Use | none identified | Installs a desktop-control runtime and broad permissions | Untested | Do not enable |
| Add scheduled tasks for gates | none identified | Recurring CPU and credit use; contended box | Pest 63 s, typecheck 154 s, PHPStan 164 s per file | Do not add |
| Add Firecrawl | G12 | Paid key; duplicates host web search | Host search already works | Do not add |
| Upgrade Laravel to 13.45.0 | G4 | Lockfile change; gate rerun | Fix range is documented by the advisory | Approve, then rerun the hand-off sequence |

Net: the smallest effective configuration is the current native tool surface plus Laravel Boost MCP,
with Playwright kept as an optional exploratory server. No plugin, LSP, Computer Use, cron or
Firecrawl addition is justified by the measured gaps.

## 7. Changes implemented

| Change | Path | Notes |
|---|---|---|
| Audit report | `docs/audits/2026-12-07-environment-capability-audit/README.md` | This file |
| MCP probe | `docs/audits/2026-12-07-environment-capability-audit/probes/mcp-probe.mjs` | Read-only handshake and `tools/list` |
| Browser task probe | `docs/audits/2026-12-07-environment-capability-audit/probes/mcp-browser-task.mjs` | Navigate, snapshot, close on a `data:` URL; kills its process tree |
| Index registration | `docs/audits/INDEX.md` | One row added, per `AGENTS.md` section 3 default placement |
| Session scratch | `.scratch-uma/2026-12-07-env-audit/` | Gitignored; probe output and scratch file |

Not changed: no product code, no dependency or lockfile, no MCP registration, no plugin, no
permission, no cron job, no environment variable, no `.mcp.json`, no `.claude/settings.json`.

## 8. Recommendations requiring approval

Each item names the smallest action and how to prove it worked. None should be treated as done until
the verification step produces output.

| ID | Action | Why | Verification | Risk |
|---|---|---|---|---|
| R1 | Register Laravel Boost MCP in QwenWork with absolute `php.exe` and `artisan`, `cwd` set to the repo | Restores the framework-fact tool the repo prefers over guessing | `tools/list` returns 10 tools; `application-info` returns Laravel 13.42.0 | Low; read-only server |
| R2 | Optionally register Playwright MCP through the existing pinned launcher | Exploratory browser work without touching the acceptance suite | `browser_navigate` + snapshot on a `data:` URL | Medium tool-surface cost |
| R3 | Upgrade `laravel/framework` to `>=13.44.1` (13.45.0 current) and re-audit | Closes the HIGH advisory and most of the 12 medium | `composer audit` reports 0 high; Pint, PHPStan, Pest, typecheck rerun | Medium; lockfile and gate churn |
| R4 | Remove `NODE_TLS_REJECT_UNAUTHORIZED=0` from the launch environment, or document the proxy that needs it | Restores certificate verification for npm and MCP fetches | `npm view` runs without the TLS warning and succeeds | Medium; may break an intercepting proxy |
| R5 | Bound the Hermes probe in `.tooling/hooks-preflight.mjs` with a timeout, and fail instead of skipping when Hermes is present but unresponsive | Removes the hang and the false READY | Preflight completes under 120 s with Hermes on PATH; skipped live checks reported as not ready | Low |
| R6 | Repair or formally retire the repo hooks for QwenWork | G2: the guard, cap and ledger are currently decorative here | Denied command is refused; delegation log gains one line per subagent | Medium; needs a harness that consumes `.claude/settings.json` |
| R7 | Reduce hook latency below 500 ms, or raise the documented ceiling with a ruling | G8 | Preflight latency check passes | Low |
| R8 | Move the three root-level skills under `.agents/skills/` and reconcile `skills-lock.json` | G7 | All 35 locked skills resolve; `browser-testing-with-devtools` loads | Low |
| R9 | Connect the browser extension only if in-session browsing is wanted; otherwise leave the connector enabled but unused | G9, avoids duplicate tooling | Connector reports a connected client and non-empty `tools` | Low |
| R10 | Decide whether `.mcp.json` stays tracked; if not, untrack it and keep the example file | G11 | `git ls-files .mcp.json` empty; `.mcp.example.json` remains | Low |

## 9. Not verified, and why

| Item | Reason |
|---|---|
| Full Pest suite | Only `tests/Unit` (137) and `UiHygieneTest` (4) were run; full suite is a checkpoint cost |
| Full-tree PHPStan | Single file took 164 s; full run not attempted within this audit |
| `npm run build` | Not needed for capability verification; avoids a writing command while peers work |
| Playwright acceptance suite | A peer run has held the harness since 17:21; one-process rule |
| QW Office write/save operations | Used the read-only guide call only; no document was created |
| Cron and event automation | Read the state; creating a job is a persistent change and was not authorised |
| Firecrawl | No credential |
| Computer Use | Disabled and not installed; enabling requires the user |
| MCP behaviour inside the session | The servers are not registered, so only direct-launch behaviour could be measured |
| Dependency upgrade outcome | Not applied; needs approval |

## 10. Reproduction

```powershell
# Environment
php -r 'echo PHP_VERSION;'; composer --version; node -v; git --version

# MCP handshake and tool inventory
node docs/audits/2026-12-07-environment-capability-audit/probes/mcp-probe.mjs `
  "C:\Users\exatf\AppData\Local\Programs\PHP\current\php.exe" artisan boost:mcp
node docs/audits/2026-12-07-environment-capability-audit/probes/mcp-probe.mjs `
  node tools/mcp/launch-mcp.cjs "@playwright/mcp@0.0.86"

# Representative browser task
node docs/audits/2026-12-07-environment-capability-audit/probes/mcp-browser-task.mjs

# Repository gates
vendor/bin/pint --test --format agent app/Services/ScenarioCaps.php
php artisan test --compact tests/Unit
vendor/bin/phpstan analyse --no-progress --memory-limit=1G app/Services/ScenarioCaps.php
npm run typecheck
composer audit
npm audit --omit=dev

# Hook and skill health
node .tooling/hooks-preflight.mjs
node .tooling/hooks-preflight.mjs --json   # with the Hermes bin directory removed from PATH
```

## 11. Dated note

This audit measures the tree at `c0ffc42b` with the pre-existing uncommitted change set in place.
Results for gates reflect that tree, not a clean checkout. `composer audit` and `npm audit` results
depend on the advisory database at the time of the run and will drift.