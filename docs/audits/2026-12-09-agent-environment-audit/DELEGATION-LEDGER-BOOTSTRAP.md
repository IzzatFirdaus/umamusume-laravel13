# Delegation ledger bootstrap (reproducible)

The delegation ledger `.tooling/logs/delegation.jsonl` is written by
`.claude/hooks/delegation-log.mjs`. The hook registration lives in files that
are **gitignored or harness-local**, so a fresh clone or new worktree must
re-register it. This is the documented, reproducible procedure.

## Where the hook is registered, per runtime

| Runtime | Config file | Tracked? | Event + matcher |
|---|---|---|---|
| Qoder Desktop (this project) | `.qoder/settings.json` (repo-local, gitignored by `/.qoder/` at HEAD line 75) | No | `SubagentStart`, matcher `*` |
| Claude Code / Copilot | `.claude/settings.json` (repo-local, gitignored §11) | No | `PreToolUse`, matcher `Task\|Agent\|task\|runSubagent\|execution_subagent` |
| DSH bridge | `~/.dsh/profiles/desktop/cordis.patch.yml` row → `.claude/hooks/dsh-hooks.json` | Row is host-local; dsh-hooks.json is tracked-adjacent (`.claude/` gitignored) | `SubagentStart`, matcher `.*` |
| QwenWork | `%USERPROFILE%\.qwenwork\settings.json` (host-local, applied by `tools/agent-run.php` bootstrap via `host-targets.json` targets `qwenwork-*`) | No (host) | `SubagentStart`/`SubagentStop`, matcher `*` (via `qwenwork-lifecycle.mjs` forwarder) |

Qoder Desktop reads `~/.qoder/settings.json` (user), `.qoder/settings.json`
(project, gitignored), `.qoder/settings.local.json` (local), and project
`.mcp.json`. The project `.qoder/settings.json` is the chosen registration
point because it survives worktree sync (it is untracked, but present in the
main checkout and each linked worktree that owns its copy) and it does not
require host-global edits.

## Bootstrap procedure (fresh checkout or worktree)

1. Create `.qoder/settings.json` if absent, with exactly:

```json
{
  "hooks": {
    "SubagentStart": [
      {
        "matcher": "*",
        "hooks": [
          {
            "type": "command",
            "command": "node .claude/hooks/delegation-log.mjs",
            "timeout": 10
          }
        ]
      }
    ],
    "PreToolUse": [
      {
        "matcher": "Bash",
        "hooks": [
          {
            "type": "command",
            "command": "node .claude/hooks/qoder-pretooluse.mjs",
            "timeout": 15
          }
        ]
      }
    ]
  }
}
```

(The `PreToolUse` block is the repo guard; if the file already exists, merge
only the `SubagentStart` group into the existing `hooks` object — event groups
from all sources are additive per the Qoder hooks docs.)

2. Validate: `node -e "JSON.parse(require('fs').readFileSync('.qoder/settings.json','utf8'))"`.

3. Qoder loads hooks per session; the registration is visible under
   **Settings → Hooks** after reopening the settings page. A visible entry is
   configuration, not proof — verify with step 4.

4. Verify with a real dispatch (inside a Qoder session):

   - Dispatch any subagent (e.g. an Explore probe).
   - `tail -1 .tooling/logs/delegation.jsonl` → expect one schema-2 row with
     real `session_id` (the harness session UUID), a real `child_id`
     (`agent_id` from the payload), `agent_type` set, `task: ""`, and
     `"source":"qoder-subagentstart"`.
   - Absent row ⇒ the hook did not fire; check Settings → Hooks diagnostics.

5. Regression-test the hook without touching the ledger:
   `node .tooling/hooks.test.mjs` — fixtures write to a scratch file via
   `DELEGATION_LOG_FILE`; assert the production ledger row count is unchanged
   across the run.

## Ledger format (schema 2)

```json
{"ts":"…","schema":2,"event":"SubagentStart","session_id":"<parent session UUID|null>",
 "child_id":"<subagent id|null>","agent_type":"<type|null>","depth":0,
 "task":"<prompt excerpt or \"\">","source":"qoder-subagentstart|claude-pretooluse-task|unknown"}
```

- `session_id` is the **parent conversation's** harness session — it is not an
  agent identity and must not be relabelled `parent_id`.
- Unavailable fields are recorded as `null` (never fabricated, never defaulted
  to `"unknown"` strings — the historical `s`/`x`/`unknown` rows were test
  fixtures leaking into production data).
- `task` carries the prompt excerpt only where the runtime provides one
  (Claude/Copilot `PreToolUse`); Qoder's SubagentStart has no prompt field, so
  it stays `""`.

## Historical records (pre-schema rows)

Rows 1–80 use the v1 shape (`parent_id` holding either a session UUID or the
literal `"s"`, `child_id: "unknown"`, `task: "x"`). Classification, verified
2026-12-09 (Phase 2/3):

- Rows 1–79: **fixture contamination** — written by `node .tooling/hooks.test.mjs`
  before the isolation fix (the suite appended its `s`/`unknown`/`x` fixture to
  the production ledger on every run). 28 of them carry the literal fixture
  markers `parent_id:"s"` / `task:"x"`. No live dispatch produced them; no
  SubagentStart hook existed in any Qoder-read config before 2026-12-09.
- Row 80: first **verified live event** (Phase-2 real Explore dispatch).
- Row 81+: **schema 2** verified live events.

The v1 rows are preserved as history (no-deletion discipline); consumers must
treat rows without `"schema":2` as untrusted fixture output.
