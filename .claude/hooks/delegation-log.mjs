#!/usr/bin/env node
// Delegation log hook (Claude Code + Copilot + Qoder Desktop harnesses).
// Wired to SubagentStart (Qoder project settings) and PreToolUse Task/Agent
// (Claude settings, dsh-hooks.json). Appends one JSONL line per delegation.
// Always exits 0. Paths are module-relative, never ${CLAUDE_PROJECT_DIR}
// (unset under the Copilot harness; an empty value resolves to the drive root).
//
// Payload shapes, verified 2026-12-09 (Phase 2/3 of the agent environment audit):
// - Qoder Desktop SubagentStart: {session_id, agent_id, agent_type, cwd,
//   hook_event_name, ...} — session_id is the PARENT SESSION, not an agent;
//   there is no prompt/task field. Schema v2 records session_id as its own
//   field and leaves unavailable fields explicitly null.
// - Claude/Copilot PreToolUse(Task): {session_id, tool_name, tool_input:
//   {prompt, subagent_type, ...}} — prompt excerpt lands in task.
//
// Schema v2 (2026-12-09, Phase 3): parent_id removed. The row identifies:
//   schema: 2
//   session_id: harness session UUID (parent conversation), null if absent
//   child_id:   the spawned subagent's id, null if the payload lacks it
//   agent_type: subagent type when known, else null (never guessed)
//   depth, task, source: as before; task is '' when the payload has no prompt
// Tests redirect output via DELEGATION_LOG_FILE; fixture pollution of the
// production ledger was the Phase-2 root cause and is fixed in hooks.test.mjs.
import { readFileSync, appendFileSync, mkdirSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const REPO = fileURLToPath(new URL('../..', import.meta.url));
const logDir = join(REPO, '.tooling', 'logs');
const logFile = process.env.DELEGATION_LOG_FILE || join(logDir, 'delegation.jsonl');

let input = '';
try { input = readFileSync(0, 'utf8'); } catch {}
let p = {};
try { p = JSON.parse(input); } catch { process.exit(0); }

const entry = {
  ts: new Date().toISOString(),
  schema: 2,
  event: 'SubagentStart',
  session_id: p?.session_id ?? p?.sessionId ?? null,
  child_id: p?.agent_id ?? p?.child_id ?? p?.tool_input?.child_id ?? null,
  agent_type: p?.agent_type ?? p?.tool_input?.subagent_type ?? p?.tool_input?.agent_type ?? null,
  depth: p?.depth ?? p?.tool_input?.depth ?? 0,
  task: String(p?.tool_input?.prompt ?? p?.toolArgs?.prompt ?? p?.prompt ?? p?.agent_name ?? p?.description ?? '').slice(0, 300),
  source: p?.hook_event_name === 'SubagentStart' ? 'qoder-subagentstart' : (p?.tool_name ? 'claude-pretooluse-task' : 'unknown')
};

try {
  mkdirSync(logDir, { recursive: true });
  appendFileSync(logFile, JSON.stringify(entry) + '\n');
} catch {}
process.exit(0);
