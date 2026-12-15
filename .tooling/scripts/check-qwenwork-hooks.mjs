#!/usr/bin/env node
// Self-check for the QwenWork hook adapters.
// Run: node .tooling/scripts/check-qwenwork-hooks.mjs
// Drives the real scripts over stdin, the way QwenWork invokes them.
import { spawnSync } from 'node:child_process';
import { readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { join, resolve } from 'node:path';
import assert from 'node:assert/strict';

const REPO = resolve(fileURLToPath(new URL('../..', import.meta.url)));
const PRE = join(REPO, '.claude', 'hooks', 'qwenwork-pretooluse.mjs');
const LIFE = join(REPO, '.claude', 'hooks', 'qwenwork-lifecycle.mjs');
const STATE = join(REPO, '.claude', 'state', 'subagent-depth.json');
const SESSION = 'qwenwork-hook-selfcheck';

function run(script, payload) {
  const input = typeof payload === 'string' ? payload : JSON.stringify(payload);
  const r = spawnSync(process.execPath, [script], { input, encoding: 'utf8', timeout: 20000 });
  assert.equal(r.error, undefined, 'spawn failed: ' + String(r.error));
  return { code: r.status, stderr: String(r.stderr || '') };
}

const pre = (extra) => run(PRE, {
  hook_event_name: 'PreToolUse',
  cwd: REPO,
  tool_name: 'Bash',
  tool_input: { command: 'git status --short' },
  ...extra
});

// --- fail closed on things it cannot verify
assert.equal(run(PRE, 'not json').code, 2, 'unparseable payload must fail closed');
assert.equal(pre({ cwd: undefined }).code, 2, 'payload without cwd must fail closed');

// --- scope guard: user-level hook must not police other repositories
assert.equal(pre({ cwd: resolve(REPO, '..') }).code, 0, 'out-of-scope cwd must pass');

// --- policy table reuse
assert.equal(pre({}).code, 0, 'read-only command must pass');
const deny = pre({ tool_input: { command: 'git reset --hard' } });
assert.equal(deny.code, 2, 'destructive command must block');
assert.match(deny.stderr, /destructive git operation/, 'block reason must come from policy.json');
assert.equal(pre({ tool_name: 'Read', tool_input: {} }).code, 0, 'unrelated tool must pass');

// --- delegation depth cap is reached through the adapter, not reimplemented
const stack = () => {
  try { return JSON.parse(readFileSync(STATE, 'utf8')); } catch { return {}; }
};
const spawn = () => pre({ tool_name: 'Task', session_id: SESSION, tool_input: { prompt: 'selfcheck' } });

try {
  assert.equal(spawn().code, 0, 'first spawn must pass');
  assert.equal(stack()[SESSION]?.depth, 1, 'spawn must increment depth');
  assert.equal(spawn().code, 0, 'second spawn (cap) must pass');
  assert.equal(stack()[SESSION]?.depth, 2, 'second spawn must reach the cap');
  const capped = spawn();
  assert.equal(capped.code, 2, 'spawn above the cap must block');
  assert.match(capped.stderr, /depth cap reached/, 'cap message must come from delegate-cap.mjs');

  const stop = (extra) => run(LIFE, {
    hook_event_name: 'SubagentStop',
    cwd: REPO,
    session_id: SESSION,
    agent_id: 'selfcheck-agent',
    agent_type: 'worker',
    ...extra
  });
  assert.equal(stop().code, 0, 'SubagentStop must never block');
  assert.equal(stack()[SESSION]?.depth, 1, 'stop must release depth');
  assert.equal(stop().code, 0, 'stop must be repeatable');
  assert.equal(stack()[SESSION]?.depth, 0, 'depth must return to zero');
  assert.equal(stop({ cwd: resolve(REPO, '..') }).code, 0, 'out-of-scope stop must pass');
  assert.equal(run(LIFE, 'not json').code, 0, 'lifecycle must tolerate bad payloads');

  // --- SubagentStart forwards to delegation-log.mjs (.tooling/logs/ is gitignored)
  const start = run(LIFE, {
    hook_event_name: 'SubagentStart',
    cwd: REPO,
    session_id: SESSION,
    agent_id: 'selfcheck-agent',
    agent_type: 'worker',
    description: 'selfcheck'
  });
  assert.equal(start.code, 0, 'SubagentStart must never block');
  assert.equal(
    run(LIFE, { hook_event_name: 'SubagentStart', cwd: resolve(REPO, '..') }).code,
    0,
    'out-of-scope start must pass'
  );
} finally {
  const s = stack();
  if (SESSION in s) {
    delete s[SESSION];
    writeFileSync(STATE, JSON.stringify(s) + '\n');
  }
}

console.log('qwenwork hooks: all checks passed');
