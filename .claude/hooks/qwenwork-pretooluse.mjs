#!/usr/bin/env node
// QwenWork native PreToolUse hook adapter for Trainer Desk.
//
// QwenWork native hooks (https://docs.qwenwork.ai/desktop/hooks) deliver a JSON
// payload on stdin and use exit code 2 to block a tool call (stderr is injected
// back into the conversation). The payload shape is:
//   { hook_event_name, session_id, cwd, tool_name, tool_input: { ... } }
//
// This adapter reuses the canonical Trainer Desk policy table
// (.tooling/policy.json via .tooling/policy.mjs). It does NOT copy rules.
//
// Scope: this hook is registered at USER level (~/.qwenwork/settings.json), so
// it fires for every QwenWork session on this machine. It therefore only
// enforces when the payload cwd is inside the Trainer Desk repository (which
// also covers the linked worktrees under .worktrees/ and .scratch-uma/).
// Out-of-scope sessions exit 0 with no opinion.
//
// Fail-closed: an unreadable policy table (policy.mjs returns a deny rule) and
// an unresolvable scope both block rather than allow.
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { join, resolve, sep } from 'node:path';
import { spawnSync } from 'node:child_process';
import { classify } from '../../.tooling/policy.mjs';
import { logDenial } from '../../.tooling/denial-log.mjs';

const REPO = resolve(fileURLToPath(new URL('../..', import.meta.url)));
const DELEGATE_CAP = join(REPO, '.claude', 'hooks', 'delegate-cap.mjs');

// QwenWork exposes the terminal tool under these names across builds.
const SHELL_TOOLS = /^(bash|powershell|pwsh|shell|terminal|run_in_terminal|code_execution|execute_command)$/i;
// Subagent spawn tools.
const SUBAGENT_TOOLS = /task|agent|subagent/i;

// Bounded stdin read: on Windows a readFileSync(0) can block forever when no
// pipe is supplied. Bounded so the hook can never hang past its timeout.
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

// 'in' when cwd is the repo or below it, 'out' otherwise, 'unknown' when the
// payload carries no usable cwd.
function scopeOf(cwd) {
  if (!cwd || typeof cwd !== 'string') return 'unknown';
  const c = normalizePath(cwd);
  const root = normalizePath(REPO);
  if (!c) return 'unknown';
  if (c === root) return 'in';
  return c.startsWith(root + sep) ? 'in' : 'out';
}

function deny(message) {
  process.stderr.write(message + '\n');
  process.exit(2);
}

function extractCommand(ti) {
  const raw = ti?.command ?? ti?.cmd ?? ti?.args ?? ti?.script;
  if (typeof raw === 'string') return raw;
  if (Array.isArray(raw)) return raw.map((x) => String(x)).join(' ');
  if (raw && typeof raw === 'object') {
    const inner = raw.command ?? raw.cmd ?? raw.args;
    if (typeof inner === 'string') return inner;
    if (Array.isArray(inner)) return inner.map((x) => String(x)).join(' ');
  }
  return null;
}

// Reuse the canonical delegation depth cap without duplicating its logic:
// the payload is forwarded verbatim to the existing hook script.
function runDelegateCap(payload) {
  const r = spawnSync(process.execPath, [DELEGATE_CAP], {
    input: JSON.stringify(payload),
    encoding: 'utf8',
    timeout: 5000
  });
  if (r.error || r.status === null) {
    deny('Blocked: delegation depth-cap hook failed to run; failing closed.');
  }
  if (r.status === 2) {
    process.stderr.write(String(r.stderr || '').trim() + '\n');
    process.exit(2);
  }
  if (r.status !== 0) {
    deny('Blocked: delegation depth-cap hook exited ' + r.status + '; failing closed.');
  }
  process.exit(0);
}

async function main() {
  const input = await readStdinMs(2000);

  let p = {};
  try {
    p = JSON.parse(input);
  } catch {
    deny('Blocked: QwenWork hook payload was not valid JSON; failing closed.');
  }

  const event = String(p?.hook_event_name ?? 'PreToolUse');
  if (event !== 'PreToolUse') process.exit(0);

  const tool = String(p?.tool_name ?? '');
  const ti = p?.tool_input ?? {};

  const scope = scopeOf(p?.cwd);
  if (scope === 'out') process.exit(0);
  if (scope === 'unknown') {
    deny('Blocked: QwenWork hook payload carried no usable cwd, so the Trainer Desk policy scope could not be verified; failing closed.');
  }

  if (SUBAGENT_TOOLS.test(tool)) {
    runDelegateCap(p);
  }

  if (!SHELL_TOOLS.test(tool)) process.exit(0);

  const cmd = extractCommand(ti);
  if (cmd === null) {
    deny('Blocked: unrecognized terminal payload shape from QwenWork; failing closed.');
  }

  // The shared table matches Bash|PowerShell transport names, so classify under
  // the canonical transport name regardless of the host's native tool name.
  const result = classify('Bash', cmd);
  if (!result || !result.deny) process.exit(0);

  const first = String(cmd).split(/\s+/)[0] ?? cmd;
  process.stderr.write(String(result.message || 'Blocked command.').replace('{cmd}', first) + '\n');
  logDenial({ runtime: 'qwenwork', tool, command: cmd, rule: result.id, replacement: result.replacement ?? '' });
  process.exit(2);
}

main().catch(() => deny('Blocked: QwenWork PreToolUse adapter crashed; failing closed.'));
