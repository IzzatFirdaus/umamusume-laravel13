#!/usr/bin/env node
// QwenWork native delegation lifecycle adapter for Trainer Desk.
//
// QwenWork native hooks expose SubagentStart and SubagentStop events. The
// payloads carry agent identity ({ agent_id, agent_type }) plus the common
// fields (session_id, cwd, hook_event_name). The existing Trainer Desk
// delegation hooks were written for the Claude/Copilot payload shape, so this
// adapter forwards them with the one field they key on (tool_name) supplied.
//
//   SubagentStart -> .claude/hooks/delegation-log.mjs  (append one JSONL record)
//   SubagentStop  -> .claude/hooks/delegate-release.mjs (decrement depth counter)
//
// Both scripts are reused as-is: this adapter owns no policy and no state
// format, it only normalizes the payload and enforces the repository scope.
//
// Scope: registered at USER level, so it only acts when the payload cwd is
// inside the Trainer Desk repository (linked worktrees included). Out-of-scope
// sessions exit 0. This event never blocks: it only records and releases.
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { join, resolve, sep } from 'node:path';
import { spawnSync } from 'node:child_process';

const REPO = resolve(fileURLToPath(new URL('../..', import.meta.url)));
const DELEGATION_LOG = join(REPO, '.claude', 'hooks', 'delegation-log.mjs');
const DELEGATE_RELEASE = join(REPO, '.claude', 'hooks', 'delegate-release.mjs');

function readStdinMs(timeoutMs) {
  return new Promise((resolvePromise) => {
    let data = '';
    let settled = false;
    const settle = () => { if (!settled) { settled = true; resolvePromise(data); } };
    const timer = setTimeout(settle, timeoutMs);
    const stdin = process.stdin;
    stdin.setEncoding('utf8');
    stdin.on('data', (c) => { data += c; });
    stdin.on('end', () => { clearTimeout(timer); settle(); });
    stdin.on('error', () => { clearTimeout(timer); settle(); });
  });
}

function normalizePath(p) {
  try {
    const abs = resolve(String(p));
    return process.platform === 'win32' ? abs.toLowerCase() : abs;
  } catch {
    return '';
  }
}

function inScope(cwd) {
  if (!cwd || typeof cwd !== 'string') return false;
  const c = normalizePath(cwd);
  const root = normalizePath(REPO);
  if (!c) return false;
  return c === root || c.startsWith(root + sep);
}

function forward(script, payload) {
  const r = spawnSync(process.execPath, [script], {
    input: JSON.stringify(payload),
    encoding: 'utf8',
    timeout: 5000
  });
  if (r.stderr && String(r.stderr).trim()) process.stderr.write(String(r.stderr).trim() + '\n');
  // This event never blocks the agent; a failed log/release must not stop the
  // subagent from starting or finishing.
  process.exit(0);
}

async function main() {
  const input = await readStdinMs(2000);

  let p = {};
  try {
    p = JSON.parse(input);
  } catch {
    process.exit(0);
  }

  const event = String(p?.hook_event_name ?? '');
  if (event !== 'SubagentStart' && event !== 'SubagentStop') process.exit(0);
  if (!inScope(p?.cwd)) process.exit(0);

  if (event === 'SubagentStart') {
    forward(DELEGATION_LOG, p);
  }

  // delegate-release.mjs keys on tool_name; the QwenWork SubagentStop payload
  // carries agent identity instead, so the field it needs is supplied here.
  forward(DELEGATE_RELEASE, { ...p, tool_name: 'Task' });
}

main().catch(() => process.exit(0));
