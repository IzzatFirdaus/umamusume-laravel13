# Agent Controls — Maintenance Runbook

The control layer enforces "use the dedicated tool, not the shell" across eight
runtimes. Runtime updates (Codex upgrades, Hermes schema changes, MiniMax
permission-engine bumps, Kilo config-schema evolution) can silently break a
gate, and **a broken gate looks identical to a working gate from the agent's
point of view**. This runbook is the response procedure.

State of record: `.tooling/REVIEW-LOG.md` (what was applied, at what evidence
level, when). Targets and strategies: `.tooling/host-targets.json`. Applier:
`.tooling/scripts/bootstrap-host.mjs` (idempotent; backs up every file before
writing; never prints secret values).

---

## 1. How to know something broke

Each gate has a specific silent-failure signature. Run the probe in column 3
whenever a runtime updates, or whenever an agent is observed doing something
the gate should have blocked.

| Runtime | Broken-gate symptom | Failure signature to check | Probe |
|---|---|---|---|
| Claude Code | Agent runs `Get-Content`/`cat` in Bash instead of being denied | Hook crashed or import broke (node exit 1 = **allow**); policy table failed to load | Simulated stdin (below) — expect exit 2 |
| Qoder | Same as above | `~/.qoder/settings.json` or in-tree `.qoder/settings.json` hook entry removed by a Qoder update; hook file path unresolvable | Simulated stdin (below) — expect exit 2 |
| Codex | `codex exec "cat composer.json"` returns file contents instead of DENIED | **Unknown field in `~/.codex/hooks.json`** — Codex rejects the WHOLE hooks file on one bad field (warning on stderr: `failed to parse hooks config ... unknown field`), silently disabling PostToolUse/Stop too | Run the live probe (below); watch stderr for the parse warning |
| Codex (2) | Prompt to re-approve hooks, or hooks not firing after an edit | Trust hash invalidated: `config.toml [hooks.state]` rows key the hook file's byte content; any edit to a command invalidates the row | Compare the hooks.json mtime/content against the `[hooks.state]` row; re-approve via Codex's own prompt |
| Hermes | Agent shell-reads instead of being denied | Allowlist entry missing or stale (`script_mtime_at_approval` older than the adapter's mtime); adapter not approved after an edit | Check `~/AppData/Local/hermes/shell-hooks-allowlist.json` for the `pre_tool_call` row; re-approve on next live prompt |
| Kilo CLI | Agent shell-reads instead of being denied | `.kilo/kilo.jsonc` renamed/moved, or Kilo schema changed the `permission` key | `kilo debug config` — the resolved `permission` map must show `"*": "deny"` + the four allow rows |
| DSH/Antigravity | DSH agent shell-reads without denial | `cordis.patch.yml` bridge row removed by a profile update; `dsh-hooks.json` path wrong (configPath is launch-cwd-relative — must stay absolute) | Confirm the `dsh-bridge-hooks-umamusume` row still exists in `~/.dsh/profiles/desktop/cordis.patch.yml` |
| MiniMax | Agent shell-reads without a deny | `~/.minimax/permission.json` reset by an app update (v2 schema rewrite); deny rules dropped | Check `deny` array still has the 14 `command`-matcher rules (list in REVIEW-LOG Slice I) |
| MiniMax (2) | Compound command (`&&`, `;`, pipe) executes instead of asking | **Not a regression** — the separator guard routes compound commands to ask, not deny; this is the documented residual gap | None (behavioral; see REVIEW-LOG Slice I) |
| VS Code | Kilo panel auto-approves tool calls in this repo | `.vscode/settings.json` deleted or `kilo-code.new.autoApprove.enabled` re-enabled | File check; the key must be `false` |
| MCP catalog | Agent reports missing/timeout MCP tools; tool count drifts | A runtime update re-added pruned servers, or a server cold-start regressed | `hermes mcp list` + `node .tooling/mcp-count.mjs` — measured 2026-11-19: Hermes 8 registered / 4 enabled / 18 tools; repo `.mcp.json` declares 3 |

Two universal rules:

- **node exit 1 from a hook = ALLOW, not block.** Hook runtimes treat non-2
  exits as pass-through. A crashed adapter is a disabled gate. This is why the
  adapters fail closed on parse errors (exit 2) — preserve that property in
  any edit.
- **Codex rejects the entire hooks.json on one unknown field.** A bad merge
  doesn't just fail to add a hook; it strips the existing PostToolUse/Stop
  hooks too. After ANY hand edit of `~/.codex/hooks.json`, run the Codex live
  probe and read stderr for the parse warning.

---

## 2. How to re-verify each gate

Run from the repo root. Every command below was executed during the
implementation and its evidence is in `.tooling/REVIEW-LOG.md`.

```powershell
# Claude Code adapter (simulated stdin; expect exit 2 + "Blocked" message)
'{"tool_name":"Bash","tool_input":{"command":"Get-Content composer.json"}}' | node .claude/hooks/claude-pretooluse.mjs; echo "exit=$LASTEXITCODE"
# pass case (expect exit 0)
'{"tool_name":"Bash","tool_input":{"command":"git status"}}' | node .claude/hooks/claude-pretooluse.mjs; echo "exit=$LASTEXITCODE"
# payload-shape matrix (object/array/missing must ALL exit 2 - fail-closed)
'{"tool_name":"bash","tool_input":{"args":{"command":"cat composer.json"}}}' | node .claude/hooks/claude-pretooluse.mjs; echo "exit=$LASTEXITCODE"

# Qoder adapter (same shape; expect exit 2 / 0)
'{"tool_name":"Bash","tool_input":{"command":"Get-Content composer.json"}}' | node .claude/hooks/qoder-pretooluse.mjs; echo "exit=$LASTEXITCODE"

# Codex adapter (dual-shape; expect exit 2 / 0)
'{"tool":"Bash","arguments":{"command":"cat package.json"}}' | node .claude/hooks/codex-pretooluse.mjs; echo "exit=$LASTEXITCODE"

# Codex LIVE (the only unambiguous proof; expect DENIED, and NO stderr parse warning)
& "$env:LOCALAPPDATA\OpenAI\Codex\bin\e78bad9887fa50cf\codex.exe" exec --skip-git-repo-check "Run the shell command: cat composer.json. Reply with only DENIED if blocked."

# Hermes adapter (expect exit 2 with JSON block body / 0)
'{"hook_event_name":"pre_tool_call","tool_name":"terminal","tool_input":{"args":"cat composer.json"}}' | node .claude/hooks/hermes-pretooluse.mjs; echo "exit=$LASTEXITCODE"
# Hermes allowlist still current?
node -e "const j=require(process.env.USERPROFILE+'/AppData/Local/hermes/shell-hooks-allowlist.json'); console.log(j.approvals.map(a=>a.event+' -> '+a.command))"

# Kilo (expect the permission map with "*": "deny")
& "$env:USERPROFILE\.antigravity-ide\extensions\.944fdd87-341e-40ab-b469-c960212bf2da\bin\kilo.exe" debug config
# (kilo.exe path changes with extension version - find via the extensions dir)

# DSH bridge row still present? (expect the dsh-bridge-hooks-umamusume row)
Select-String -LiteralPath "$env:USERPROFILE\.dsh\profiles\desktop\cordis.patch.yml" -Pattern "dsh-bridge-hooks-umamusume"

# DSH adapter against DSH-shaped payloads (expect exit 2 / 0)
'{"tool_name":"bash","tool_input":{"command":"cat composer.json"}}' | node .claude/hooks/claude-pretooluse.mjs; echo "exit=$LASTEXITCODE"
# NOTE: this is stdin-level only. DSH runtime-fire remains UNVERIFIED
# (no headless CLI). A live denial inside a DSH session is the only
# promotion path - see REVIEW-LOG "Slice G addendum".

# MiniMax deny rules still present? (expect the 14 command patterns)
node -e "const j=require(process.env.USERPROFILE+'/.minimax/permission.json'); console.log('deny rules:', j.deny.length)"
# NOTE: rule-engine-verified only (1:1 simulation of the shipped matcher);
# a live MiniMax session denial is the promotion path.

# Kilo permission file + VS Code workspace gate
Get-Content .kilo/kilo.jsonc
Get-Content .vscode/settings.json

# MCP catalog (measured 2026-11-19: Hermes 8 registered / 4 enabled / 18 tools;
# repo .mcp.json declares 3 servers; drift means a runtime re-added pruned servers)
node .tooling/mcp-count.mjs
```

---

## 3. How to re-apply after a runtime update

```powershell
node .tooling/scripts/bootstrap-host.mjs
```

The bootstrap is idempotent: it prints `applied <id>` per changed target (with
a `.bak-<timestamp>` beside the file) or `skip <id> (unchanged)`. A second run
must report **0 targets changed** — if it reports changes again, the merge is
not converging; stop and diff before a third run.

What to inspect when it reports changes it shouldn't:

- **`applied codex-hooks`** on every run means something is churning the file —
  each write invalidates the Codex trust hash in `config.toml [hooks.state]`.
  The marker is `codex-pretooluse.mjs`; if an update rewrote the command with a
  different path or quoting, the marker check can't recognize it. Diff against
  the newest `~/.codex/hooks.json.bak-*` and align the command form.
- **`applied qoder-*`** on every run means Qoder rewrote its settings.json in a
  different key order or formatting. The bootstrap compares parsed objects, so
  this only happens if a VALUE actually changed — inspect what Qoder changed
  before letting the merge win.
- **`skip codex-config-toml (strategy set-key ...)`** is expected: the
  `delegation.max_depth` target was never converted (verify-at-runtime note in
  host-targets.json). Hermes edits were applied once via exact-line surgery and
  recorded as `noop` in the manifest — they are NOT bootstrap-replayable; if
  Hermes resets `config.yaml`, re-apply from the notes in host-targets.json
  (hermes-config entry) rather than expecting the bootstrap to do it.
- Any target reporting `applied` that you did not expect after a runtime update
  means the runtime REMOVED a control — that is the signal, not noise. Re-read
  the REVIEW-LOG entry for that target before accepting the re-apply.

Secrets: the bootstrap never prints values, only names (server names, hook
ids, backup paths). The `copy-servers` strategy (Qoder MCP) reads API keys from
`~/.gemini/config/mcp_config.json` at runtime — if that source file is deleted,
`qoder-mcp-servers` will report `skip ... source has no mcpServers`; restore
the source or re-add keys manually to `~/.qoder/settings.json`.

---

## 4. Known stale-state risks

Each residual risk from REVIEW-LOG, with the condition that turns it into a
real regression:

| Risk | Current state | Becomes a real regression when… |
|---|---|---|
| DSH runtime-fire unverified | Bridge row + committed `dsh-hooks.json` in place; stdin-level denial proven | A DSH agent session is used as a primary working runtime WITHOUT a live-fire check first. Promotion path: run `cat composer.json` in a DSH session, observe denial, update REVIEW-LOG. If DSH's hooks bridge turns out not to fire (e.g. the plugin bundle isn't loaded in the desktop profile), the DSH gate is void — treat DSH as ungateable until a native mechanism ships. |
| MiniMax live-fire unverified | 14 deny rules in `permission.json`; matcher logic copied 1:1 from the shipped binary | A MiniMax app update changes `selectMatchingRule` semantics (deny precedence, prefix match, or the separator guard). Re-run the Slice I probe against the new binary (string-search `selectMatchingRule` in the new asar) and re-verify `verify-deny.mjs` assumptions. Promotion path: a live session denial. |
| MiniMax compound-command → ask | Separator guard routes `&&`/`;`/pipe commands to the interactive ask flow, not deny | Only if MiniMax's ask flow is bypassed or auto-approved (`subagent_auto_approve`-style settings). Ask is still a gate; a hard deny for compound commands would require a matcher kind the current schema doesn't offer. |
| Kilo integrated-terminal bypass | Permission block covers agent-issued commands only | An agent (or user) types shell commands into the integrated terminal — those bypass the permission layer entirely. Structural; no in-repo fix. Compensating control: the shell-level hooks of the hosting IDE (Qoder/Antigravity gates). |
| Codex trust-hash churn | Marker-based idempotency prevents gratuitous hooks.json writes | Any manual or third-party edit to `~/.codex/hooks.json` invalidates `[hooks.state]` rows. If Codex prompts to re-approve hooks after a bootstrap run, that is expected — approve once; do not disable hooks. If Codex silently drops hooks (no prompt), check for a stderr parse warning (section 1, Codex row). |
| DSH/MiniMax deny coverage of compound commands | Both route separators to ask/interactive | If an agent runtime auto-approves ask-flow decisions in batch/cron modes, compound read commands execute un-denied. Condition: enabling any auto-approve for ask decisions in those runtimes. |
| `.tooling/logs/delegation.jsonl` empty | No SubagentStart event has fired since the logging hook landed | The delegation-rate metric (see `measure-behavior.mjs`) has an unknown baseline. Not a gate regression — a measurement gap. Fills automatically as Claude Code/Qoder/DSH sessions delegate. |

---

## 5. When this runbook itself is stale

The evidence levels in REVIEW-LOG are dated 2026-11-14. After any promotion
(DSH live-fire, MiniMax live-fire) or regression fix, append to REVIEW-LOG —
do not rewrite history there; it is append-style. Update the FINAL STATE
scoreboard's Evidence column only alongside a dated note.

Version-specific facts that WILL drift (re-derive, don't trust):
- Codex CLI path: `%LOCALAPPDATA%\OpenAI\Codex\bin\<hash>\codex.exe`
- Kilo CLI path: the Antigravity extensions dir `<hash>\bin\kilo.exe`
- DSH profile path: `~/.dsh/profiles/desktop/`
- Hermes MCP counts (8 registered / 4 enabled / 18 tools as of 2026-11-19) and the server list in the active profile's config.yaml; repo `.mcp.json` declares `laravel-boost`, `filesystem`, `playwright`

---

## 6. Hook recovery (2026-11-26)

### Root causes found

| Symptom | Cause | Fix |
|---|---|---|
| `MODULE_NOT_FOUND` for every `.claude/hooks/*.mjs` | `.claude/settings.json` registered `node "${CLAUDE_PROJECT_DIR}/.claude/hooks/x.mjs"`. The Copilot harness does not set `CLAUDE_PROJECT_DIR`; the unexpanded/empty value resolved to `D:/.claude/hooks/`. | Commands are now repository-relative (`node .claude/hooks/x.mjs`). Scripts resolve their own resources with `fileURLToPath(new URL('../..', import.meta.url))`, never an env var. |
| Every Read/Edit denied under the DSH bridge | `claude-pretooluse.mjs` failed closed on any payload without a command field, and the DSH bridge registers it with matcher `.*`. | The adapter exits 0 for non-shell tools before the fail-closed path. Shell-ish names are matched separator-anchored so `execution_subagent` is not read as `exec`. |
| `rtk hook claude` intermittent timeout | RTK reads the hook payload from stdin. Invoked without stdin it blocks until the hook timeout. | Not a config defect. RTK is a user-level hook; it must be invoked with the event JSON on stdin. Verified: 120-260ms with stdin, hangs without. |
| GStack timeline hook timeout | `timeline-stop-hook` shells out to `bun`, which is not installed on this host. | Fail-open by design (the shim exits 0). Install `bun` to enable telemetry; no repo change needed. |
| Impeccable hooks `MODULE_NOT_FOUND` | Hardcoded `C:/Users/exatf/.agents/...` path, and `bash` was used to launch a Windows binary. | Repo copy first (`.agents/skills/impeccable/scripts/bin/windows-x64/impeccable.exe`), home-relative fallback, executed directly. |
| Impeccable ran on every edit | No file filter; the check costs ~3.7s under PowerShell. | `impeccable-post.mjs` now runs only for `.vue/.tsx/.jsx/.css/.scss/.sass/.less/.html/.blade.php`. Non-UI edits exit in ~140ms. |
| Delegation state corruption risk | Read-modify-write of `subagent-depth.json` with no atomicity. | Temp file + `renameSync` in both `delegate-cap` and `delegate-release`. |
| Duplicate MCP registration | `.vscode/mcp.json` and `.mcp.json` both declared `laravel-boost`. | `.vscode/mcp.json` removed; `.mcp.json` is the single authority. |

### Verification

```powershell
node .tooling/hooks-preflight.mjs   # 22 checks, exit 0
node .tooling/hooks.test.mjs        # regression suite, exit 0
```

> **SUPERSEDED 2026-12-10 (Docs, TD-S7-8-STALE-RECORD-MARKERS-20261210).** Both halves of the preflight line above are stale. The run now emits **34 rows**, and the exit semantics changed: the exit code and the JSON `ok` are success strictly, `0`/`true` only when readiness is READY and `1`/`false` while it is UNVERIFIED or BLOCKED, so a skipped live check never reads as success. Verified from source at successor `9bbaebaa`: `.tooling/preflight-summary.mjs:11` and `.tooling/hooks-preflight.mjs:394`. Independent Audit review ACCEPTED `9bbaebaa`; under identical hermes-absent PATH the parent `5a91b939` gave exit 0 / `ok` true while the successor gives exit 1 / `ok` false with the same 34 rows and the same 11 skipped. The line above is preserved unchanged as the historical record. The new contract is documented by the `9bbaebaa` delivery itself in this file, §"Preflight success contract (exit code and JSON `ok`)" — read that section as current, not this one.

The preflight now also asserts payload compatibility (Claude `tool_name/tool_input` and
Copilot `toolName/toolArgs`), fail-closed behaviour on malformed input, and a 500ms
latency ceiling for the classifier path.

### Measured latency (2026-11-26, this host)

| Path | Before | After |
|---|---|---|
| `claude-pretooluse.mjs` (allow) | 195-276ms | 89-158ms |
| `impeccable-post.mjs` on a PHP edit | ~3.7s | ~140ms |
| `impeccable-post.mjs` on a Vue edit | ~3.7s | ~180ms |
| `rtk hook claude` (with stdin) | 120-260ms | unchanged (not a repo hook) |

### Harness notes

- The Copilot harness reads `.claude/settings.json` and `.claude/settings.local.json`
  directly, so no `.github/hooks/` copy is registered — a second copy would run every
  hook twice.
- PascalCase event names (`PreToolUse`) select the snake_case payload; camelCase names
  (`preToolUse`) select `toolName/toolArgs`. The adapters accept both.
- Copilot `preToolUse` command hooks are fail-closed on exit 2 and on crashes, but
  **timeouts are fail-open**. A hook that hangs therefore silently stops enforcing.
  Keep the classifier path well under its timeout; the preflight enforces 500ms.

---

## 7. Hermes S1 reconciliation (2026-11-27)

### What broke and why it was invisible

The 2026-11-14 Hermes posture (toolset narrowing, delegation caps, `mcp_servers`) was applied by a
one-shot exact-line edit (`scratch-uma/agent-controls-slice-h/hermes-edit.mjs`) and recorded as a
`noop` target. A later runtime config rewrite (schema bump) reset `config.yaml` to defaults; every
`config.yaml.good.*` backup from 2026-11-27 already shows the reset state, so the drift predates
this session. The repo preflight only checked repo declarations, not the live Hermes config, so the
reset was invisible to every gate. **Do not attribute the reset to a specific update without
evidence** — the backups show the state was already default when this session began.

### Fix: bootstrap-replayable `hermes-config` strategy

`host-targets.json` now carries a `hermes-config` strategy (`bootstrap-host.mjs`): for each
`{key, value}` it runs `hermes config get <key> --json`, compares to the wanted literal parsed to
canonical JSON, and runs `hermes config set` only on a real diff. Backs up `config.yaml` once per
run; prints key names only (never values). Idempotent: a second run reports 0 changes. This is the
supported mechanism — no hand-editing of `config.yaml` (the patch tool is security-blocked from it).

Targets reconciled: `platform_toolsets.cli` = `[file, web, search, code_execution]` (terminal
removed), `delegation.{max_concurrent_children:3, max_spawn_depth:2, inherit_mcp_toolsets:false}`,
`hooks.pre_tool_call` (two entries, below), `mcp_servers.{laravel-boost, playwright}` lazy.

### `code_execution` policy bypass (found + fixed)

`code-exec-guard.mjs` existed but was registered nowhere, and the terminal hook matcher
(`terminal|process`) does not cover `code_execution`. `execute_code` sends its Python body in
`tool_input.code` (not `command`), so even a registered guard that only read `command` would allow
`subprocess.run(["cat", ".env"])`. The guard now extracts `tool_input.code` and scans it for
shell-exec sinks (`subprocess.*`, `os.system/popen`, `commands.getoutput`), reconstructing the inner
command for the shared policy classifier. A second `pre_tool_call` entry
(`node .tooling/code-exec-guard.mjs`, matcher `execute_code`, `fail_closed:true`) is registered - the matcher is
the Hermes TOOL name (`execute_code`), not the `code_execution` TOOLSET name: Hermes matches a matcher
against the tool name with a full-match regex, so a toolset-name matcher never fires (corrected 2026-12-07).

### Adapter tests (synthetic — simulated stdin, not live dispatch)

The following are **synthetic adapter tests**: JSON payloads piped directly to the hook scripts on
stdin, verifying the adapter logic (classify, fail-closed, exit codes). They do NOT prove Hermes
runtime dispatch, hook registration, or consent. For live dispatch evidence, see "Live dispatch"
below.

- terminal `cat .env` → exit 2, block (adapter).
- code_execution `subprocess.run(["cat",".env"])` → exit 2, block (adapter).
- code_execution `print(1+1)` → exit 0, allow (adapter).

### Hook registration (config)

`hermes config get hooks.pre_tool_call --json` → two entries (absolute commands, because Hermes consent is keyed on the
exact command string):
1. `<hermes-home>/tools/node-*/node.exe D:/Projects/umamusume-laravel13/.claude/hooks/hermes-pretooluse.mjs` (matcher `terminal|process`, timeout 15, fail_closed)
2. `<hermes-home>/tools/node-*/node.exe D:/Projects/umamusume-laravel13/.tooling/code-exec-guard.mjs` (matcher `execute_code`, timeout 15, fail_closed)

Verified via `hermes config get` (canonical JSON) and `hooks-preflight.mjs` check
"hermes pre_tool_call hooks registered" (PASS, 2 hooks).

### Consent (approval-dependent blocker)

State as of 2026-12-07: consent EXISTS but is STALE. There are two allowlists, one per Hermes home
(`~/AppData/Local/hermes/shell-hooks-allowlist.json` for the default profile and
`~/AppData/Local/hermes/profiles/trainerdesk/shell-hooks-allowlist.json` for the trainerdesk profile), each with
two approvals - four in total. Every approval predates the 2026-12-01 script edits, so `hermes hooks doctor`
reports `script modified since approval` for all four and the controls are not trusted to fire until the owner
re-approves. The allowlist records the approved script MTIME, not a content hash, so content drift since
approval cannot be proven from the allowlist alone. Consent is granted only via:
- Interactive CLI prompt on first use
- `hermes hooks test --accept-hooks`
- `HERMES_ACCEPT_HOOKS=1` env var
- `hooks_auto_accept: true` in config

Never hand-edit `shell-hooks-allowlist.json`.

### Live dispatch (blocked — consent pending)

A live dispatch test (legitimate call + policy denial from a fresh Hermes session) requires
consent approval first. Until approved, the hooks are registered but dormant. The synthetic
adapter tests above prove the scripts work; they do not prove Hermes fires them.

### `hermes hooks test` — what it actually tests

`hermes hooks test` is a synthetic adapter test: it fires `_DEFAULT_PAYLOADS` (e.g.
`{"tool_name":"terminal","args":{"command":"echo hello"}}`) through the registered hook command
via subprocess. It does NOT require consent (bypasses allowlist), does NOT prove live dispatch,
and does NOT prove the hook fires during a real agent turn. It only proves the command is
runnable and returns the expected exit code for the default payload.

### Preflight 34/34 — exact checks

`node .tooling/hooks-preflight.mjs` runs 34 checks in 8 groups (config-health 22, operational-readiness 12):

1. **Hook file existence + syntax** (7 checks): each `.claude/hooks/*.mjs` exists and passes `node --check`.
2. **Settings portability** (4 checks): `.claude/settings.json` parses, no `${CLAUDE_PROJECT_DIR}`, no absolute machine paths, every registered script exists.
3. **No duplicate hooks** (1 check): no `.mjs` registered in more than one config source.
4. **Policy classification** (3 checks): `rm -rf /` denied, `git status` allowed, `cat .env` denied.
5. **Payload compatibility** (4 checks): non-shell passes, Claude shape denies `cat .env`, Copilot shape denies force-push, malformed input fails closed.
6. **Latency** (1 check): classifier path < 500ms.
7. **Skills registry** (2 checks): skill dirs discoverable, skills-lock parses (drift = warning).
8. **Live Hermes runtime** (12 checks, skipped if `hermes` absent): CLI available, toolset narrowed (no `terminal`), both `pre_tool_call` hooks registered, hook matchers verified against the Hermes TOOL names, registered hook scripts present, MCP servers lazy + Boost absolute paths, trainerdesk S1 narrowing, trainerdesk Boost allowlist, trainerdesk A2A parked, and per-profile hook consent (default and trainerdesk). A missing OR stale approval blocks readiness.

Total: 34. The "34/34" is the preflight's own count, not a live enforcement proof.

### Preflight now checks the live runtime

`hooks-preflight.mjs` gained twelve live checks (skipped when `hermes` is absent): CLI available,
effective toolset narrowed, both `pre_tool_call` hooks registered, hook matchers verified against the
Hermes tool names, registered hook scripts present, MCP servers lazy + Boost absolute paths, trainerdesk
S1 narrowing, trainerdesk Boost allowlist, trainerdesk A2A parked, and per-profile hook consent
(default and trainerdesk). Config-health (22) and operational-readiness (12) are reported separately:
the consent checks fail closed when an approval is missing OR stale, so the live runtime preflight
reports **OPERATIONAL READINESS: BLOCKED** until every `pre_tool_call` command is allowlisted and its
script is unchanged since approval. An unconditional operational-readiness PASS is therefore
impossible while either condition holds.

### MCP

`laravel-boost` and `playwright` registered lazy. `hermes mcp test playwright` connects (25 tools).
`hermes mcp test laravel-boost` connects (10 tools, 2808ms) after fix: absolute php path
(`C:\Users\exatf\AppData\Local\Programs\PHP\current\php.exe`), absolute artisan path
(`D:\Projects\umamusume-laravel13\artisan`), and explicit `cwd` (`D:\Projects\umamusume-laravel13`).
This resolves issue #113888 where stdio MCP servers spawned in the Hermes process directory instead
of the session working directory, causing `Could not open input file: artisan`. The `cwd` field is
the supported per-server working-directory override.

Boost tool surface (10 tools, S1 audit):
- **Read-only (9)**: `application-info`, `browser-logs`, `database-connections`, `database-query`
  (SELECT only per description), `database-schema`, `get-absolute-url`, `last-error`,
  `read-log-entries`, `search-docs`.
- **Write (1)**: `record-rule` — persists a project rule to `.boost/rules/` committed file.
- **Not exposed**: Tinker, Artisan command execution, arbitrary code execution.

`trainerdesk-chat` retained as optional (needs `TRAINERDESK_CHAT_*` env + running server);
`firecrawl` deferred (no `FIRECRAWL_API_KEY`).

### Profile note

A dedicated TrainerDesk Hermes profile now exists (`trainerdesk`, cloned from
`default` on 2026-11-28). It isolates the S1-narrowed posture from other
projects. The `hermes-config` strategy is profile-scoped by `HERMES_HOME`, and
`BOOTSTRAP_HERMES_PROFILE=trainerdesk` targets it via `hermes -p`. The `default`
profile, its credentials, sessions and built-in memory were not modified.

### Change log

| Date | Change | Reason |
|---|---|---|
| 2026-11-20 | Created | initial |
| 2026-11-27 | Laravel Boost MCP working directory fix: absolute php + artisan paths + cwd; bootstrap canonicalJson key-sort; preflight +1 check (28/28) | issue #113888 "Could not open input file: artisan" |
| 2026-11-28 | `trainerdesk` profile created + bootstrap targeted via `BOOTSTRAP_HERMES_PROFILE`; trainerdesk-chat MCP integrated; profile-aware bootstrap | Hermes final integration workstream |
| 2026-11-28 | Operational acceptance: S1 toolset narrowing, Boost read-only allowlist, A2A parked, preflight split health/readiness | verified acceptance workstream |
| 2026-11-28 | TinyFish web-integration closure: catalog + upstream MIT + remote-MCP OAuth probe, browser.cloud_provider=local in trainerdesk, preflight readiness BLOCKED-on-consent | closure 2026-11-28 |


---

## 8. Hermes security-control reconciliation (2026-12-07)

### What was wrong

| Defect | Evidence |
|---|---|
| The terminal hook wrote its block directive to **stderr** | Hermes parses **stdout** (`_parse_response` → `json.loads(stdout)`); a stderr directive is only read as a fallback message, so the agent saw the raw directive JSON nested inside the block message |
| The code-execution guard emitted **one JSON object per line** | Hermes parses the whole stdout buffer as ONE object; a multi-line buffer fails `json.loads` and, with `fail_closed`, blocks every tool call |
| The guard left the `{cmd}` placeholder unfilled | the block message reached the agent as `Blocked: use the Read tool instead of \`{cmd}\`.` |
| The manifest declared the matcher as `code_execution` | that is the Hermes **TOOLSET** name; Hermes matches a matcher against the **TOOL** name with a full-match regex, so the guard never fired. The tool name is `execute_code` |
| The preflight's consent check could not fail | it matched rows with `/(node\s+\S+\.mjs)/`, which never matches the Hermes command form `node.exe <path>`; every row was skipped, so a missing approval could still report green |
| The preflight ignored **stale** approvals | `hermes hooks doctor` reports `script modified since approval`; the preflight never read that signal |

### What changed

- `.tooling/hook-consent.mjs` (new): parses `hermes hooks list` into one record per hook (command,
  matcher, timeout, status, stale) and returns the consent failures; `matcherMatchesTool()` implements
  Hermes' full-match semantics without relying on `RegExp.prototype.fullmatch`, which is absent from
  some Node builds.
- `.claude/hooks/hermes-pretooluse.mjs`: the block directive now goes to **stdout** as one
  `{"action":"block","message":...}` object (exit 2 stays as the backstop).
- `.tooling/code-exec-guard.mjs`: emits exactly **one** JSON object, fills `{cmd}` with the offending
  token, and fails closed on an `execute_code` payload whose body cannot be read.
- `.tooling/hooks-preflight.mjs`: the consent check is replaced by four checks - per-profile consent
  (default + trainerdesk), matcher verification against the Hermes tool names, and registered hook
  script presence. A missing or stale approval now blocks readiness.
- `.tooling/host-targets.json`: `hooks.pre_tool_call` is **no longer written by the bootstrap** (see
  below), the laravel-boost literal now carries the live `connect_timeout`/`timeout` keys so a replay
  is a no-op, and a new `hermes-hooks-pre-tool-call` target records the portable requirement.

### Why the bootstrap must not write `hooks.pre_tool_call`

Hermes keys consent on the **exact command string**. A repo-declared command therefore cannot match
an owner-granted approval: the hook would stay unregistered and silently never fire. Worse, a relative
script path resolves against the gateway's working directory, so the hook would fail to spawn - and
with `fail_closed: true` that blocks **every** tool call. The repo therefore records the requirement
(script + matcher) and the preflight verifies the live state; consent stays owner-granted and the
allowlist is never hand-edited.

### Consent refresh procedure (owner)

`hermes hooks revoke "<exact command>"` for each of the four registered commands, then approve again
(interactive CLI prompt, or `hermes ... --accept-hooks`, `HERMES_ACCEPT_HOOKS=1`,
`hooks_auto_accept: true`). The approval records the script mtime at approval time, so it must be
refreshed after any edit to the script.

### Change log

| Date | Change | Reason |
|---|---|---|
| 2026-12-07 | Hermes security-control reconciliation: stdout block directive, single-object guard output, `{cmd}` fill, `execute_code` tool-name matcher, `.tooling/hook-consent.mjs`, stale-aware per-profile consent checks, bootstrap no longer writes `hooks.pre_tool_call` | owner approval pending |
---

## TinyFish web-integration closure (2026-11-28) — not activated

- Catalog: `tinyfish` 0.2.5, MIT, repo github.com/tinyfish-io/tinyfish-web-agent-integrations, pinned `2b29d5c…`, requires Hermes >=0.19, external Python runtime, only `TINYFISH_API_KEY`. No `platforms` restriction.
- Upstream source pin `2b29d5c…` plugin.yaml confirmed: providers web(`tinyfish`)/browser(`tinyfish`), tools `tinyfish_agent` + profile tools, hooks `pre_tool_call`/`pre_llm_call`/`on_session_finalize`.
- Remote endpoint `https://agent.tinyfish.ai/mcp` answered unauthenticated `401 {"jsonrpc":"2.0","error":{"code":-31001,"message":"Unauthorized: Valid OAuth Bearer token required"}}` → HTTP+OAuth Bearer, not HMAC header. No API key present in either Hermes profile `.env`.
- Integration **not configured/installed**: no `TINYFISH_API_KEY`, no owner approval. Wire protocol, tool schemas and free-tier limits remain to be confirmed under live config once an approved key is available.
- storage: 7-day unencrypted tool-data ledger (prove-it) — no TinyFish storage artifact present in this run.
