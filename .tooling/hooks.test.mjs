#!/usr/bin/env node
// Regression tests for the agent hook layer. Run: node .tooling/hooks.test.mjs
// Covers the failure modes that produced the NonBlockingError storm:
//   1. hook commands must not depend on ${CLAUDE_PROJECT_DIR}
//   2. non-shell tools must not reach the policy classifier
//   3. both the Claude and Copilot payload shapes must be understood
//   4. delegation state must survive concurrent spawns and release correctly
//   5. the impeccable shim must skip non-frontend files
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import assert from 'node:assert';
import { parseHookList, consentProblems, matcherMatchesTool } from './hook-consent.mjs';

const REPO = join(dirname(fileURLToPath(import.meta.url)), '..');
const HOOK = join(REPO, '.claude', 'hooks', 'claude-pretooluse.mjs');
const CAP = join(REPO, '.claude', 'hooks', 'delegate-cap.mjs');
const RELEASE = join(REPO, '.claude', 'hooks', 'delegate-release.mjs');
const LOG = join(REPO, '.claude', 'hooks', 'delegation-log.mjs');
const IMPECCABLE = join(REPO, '.claude', 'hooks', 'impeccable-post.mjs');

// Run a hook with a JSON payload on stdin; return { code, stderr }.
function run(hook, payload) {
  try {
    execFileSync(process.execPath, [hook], {
      input: typeof payload === 'string' ? payload : JSON.stringify(payload),
      encoding: 'utf8', stdio: ['pipe', 'pipe', 'pipe'],
    });
    return { code: 0, stderr: '' };
  } catch (err) {
    return { code: err.status ?? 1, stderr: String(err.stderr ?? '') };
  }
}

function readFileSyncSafe(p) {
  try { return readFileSync(p, 'utf8'); } catch { return ''; }
}

function readNewRows(file, before) {
  const after = readFileSyncSafe(file);
  return after.startsWith(before) ? after.slice(before.length).trim().split('\n').filter(Boolean) : after.trim().split('\n').filter(Boolean);
}

const cwd = REPO;
const pre = (tool, input) => ({ hook_event_name: 'PreToolUse', tool_name: tool, tool_input: input, cwd });

// 1. settings.json is portable.
const settings = readFileSync(join(REPO, '.claude', 'settings.json'), 'utf8');
assert.ok(!settings.includes('CLAUDE_PROJECT_DIR'), 'settings.json must not use ${CLAUDE_PROJECT_DIR}');
assert.ok(!/[A-Za-z]:[\\/]{1,2}Users/.test(settings), 'settings.json must not hardcode a user path');

// 2. Non-shell tools pass without touching the policy table.
for (const tool of ['read_file', 'memory', 'list_dir', 'file_search', 'manage_todo_list', 'execution_subagent']) {
  const r = run(HOOK, pre(tool, { filePath: 'x' }));
  assert.strictEqual(r.code, 0, `${tool} must not be blocked (got ${r.code}: ${r.stderr})`);
}

// 3. Shell tools are still classified: allow trusted, deny destructive.
assert.strictEqual(run(HOOK, pre('run_in_terminal', { command: 'git status' })).code, 0, 'git status must pass');
assert.strictEqual(run(HOOK, pre('run_in_terminal', { command: 'rm -rf /' })).code, 2, 'rm -rf / must be denied');
assert.strictEqual(run(HOOK, pre('run_in_terminal', { command: 'cat .env' })).code, 2, 'cat .env must be denied');
assert.strictEqual(run(HOOK, pre('bash', { command: 'git push --force' })).code, 2, 'force-push must be denied');

// 4. Copilot camelCase payload shape is understood.
assert.strictEqual(
  run(HOOK, { toolName: 'bash', toolArgs: { command: 'git status' } }).code, 0,
  'Copilot shape: git status must pass'
);
assert.strictEqual(
  run(HOOK, { toolName: 'bash', toolArgs: { command: 'git push --force' } }).code, 2,
  'Copilot shape: force-push must be denied'
);

// 5. Malformed payload fails closed for shell tools.
assert.strictEqual(run(HOOK, 'not json').code, 2, 'malformed payload must exit 2 (fail closed)');

// 6. Delegation cap: non-delegation tools are ignored, depth cap still enforced.
assert.strictEqual(run(CAP, pre('read_file', { filePath: 'x' })).code, 0, 'read_file must not touch depth state');
const session = 'test-' + Date.now();
const spawn = { hook_event_name: 'PreToolUse', tool_name: 'Task', tool_input: { prompt: 'x' }, session_id: session, cwd };
assert.strictEqual(run(CAP, spawn).code, 0, 'spawn 1 allowed');
assert.strictEqual(run(CAP, spawn).code, 0, 'spawn 2 allowed');
assert.strictEqual(run(CAP, spawn).code, 2, 'spawn 3 denied by depth cap');

// 7. Release frees a level, so the next spawn is allowed again.
assert.strictEqual(run(RELEASE, spawn).code, 0, 'release must exit 0');
assert.strictEqual(run(CAP, spawn).code, 0, 'spawn after release allowed');

// 8. Delegation log always exits 0 and never blocks. Fixture rows are
// redirected to a scratch file (DELEGATION_LOG_FILE) so the production
// ledger .tooling/logs/delegation.jsonl holds only real dispatches
// (regression: the suite itself wrote the historical s/unknown/x rows).
const LOG_TMP = join(REPO, '.scratch-uma', `delegation-log-test-${Date.now()}.jsonl`);
const runLog = (payload, extraEnv = {}) => {
  try {
    const stdout = execFileSync(process.execPath, [LOG], {
      input: typeof payload === 'string' ? payload : JSON.stringify(payload),
      encoding: 'utf8', stdio: ['pipe', 'pipe', 'pipe'],
      env: { ...process.env, DELEGATION_LOG_FILE: LOG_TMP, ...extraEnv },
    });
    return { code: 0, stdout: stdout ?? '' };
  } catch (err) {
    return { code: err.status ?? 1, stdout: String(err.stdout ?? '') };
  }
};
assert.strictEqual(runLog({ session_id: 's', agent_name: 'x' }).code, 0, 'delegation-log must exit 0');
assert.strictEqual(runLog('not json').code, 0, 'delegation-log must tolerate malformed input');

// 8a. Qoder Desktop SubagentStart shape (captured live 2026-12-09, Phase 2):
// schema 2 records session_id as the parent SESSION (never labelled an agent
// identity), child_id from agent_id, and unavailable fields explicitly null.
{
  const before = readFileSyncSafe(LOG_TMP);
  runLog({
    session_id: 'sess-qoder', agent_id: 'agent-q1', agent_type: 'Explore',
    cwd: REPO, hook_event_name: 'SubagentStart',
  });
  const rows = readNewRows(LOG_TMP, before);
  assert.strictEqual(rows.length, 1, 'Qoder SubagentStart must append one row');
  const e = JSON.parse(rows[0]);
  assert.strictEqual(e.schema, 2, 'schema must be 2');
  assert.strictEqual(e.session_id, 'sess-qoder', 'session_id holds the parent session');
  assert.strictEqual(e.child_id, 'agent-q1');
  assert.strictEqual(e.agent_type, 'Explore');
  assert.strictEqual(e.task, '', 'Qoder payload has no prompt; task must not be fabricated');
  assert.strictEqual(e.parent_id, undefined, 'schema v2 removed parent_id');
  assert.strictEqual(e.source, 'qoder-subagentstart');
}

// 8a-ii. Missing identity fields are explicit nulls, never fabricated values.
{
  const before = readFileSyncSafe(LOG_TMP);
  runLog({ hook_event_name: 'SubagentStart', cwd: REPO });
  const rows = readNewRows(LOG_TMP, before);
  const e = JSON.parse(rows[0]);
  assert.strictEqual(e.session_id, null, 'absent session_id records null');
  assert.strictEqual(e.child_id, null, 'absent agent_id records null');
  assert.strictEqual(e.agent_type, null, 'absent agent_type records null');
}

// 8b. Claude/Copilot PreToolUse(Task) shape still records the prompt excerpt.
{
  const before = readFileSyncSafe(LOG_TMP);
  runLog({
    hook_event_name: 'PreToolUse', tool_name: 'Task', session_id: 'sess-cl',
    tool_input: { prompt: 'Investigate the flaky spec', subagent_type: 'Explore' }, cwd,
  });
  const rows = readNewRows(LOG_TMP, before);
  assert.strictEqual(rows.length, 1, 'PreToolUse Task must append one row');
  const e = JSON.parse(rows[0]);
  assert.strictEqual(e.session_id, 'sess-cl');
  assert.strictEqual(e.agent_type, 'Explore');
  assert.ok(e.task.startsWith('Investigate the flaky spec'), `task excerpt wrong: ${e.task}`);
  assert.strictEqual(e.source, 'claude-pretooluse-task');
}

// 9. Impeccable shim skips non-frontend files (the check costs ~3.7s).
const phpEdit = run(IMPECCABLE, pre('Edit', { file_path: 'app/Models/Foo.php' }));
assert.strictEqual(phpEdit.code, 0, 'PHP edit must exit 0');
assert.strictEqual(run(IMPECCABLE, pre('Edit', { file_path: 'resources/js/Pages/Home.vue' })).code, 0, 'Vue edit must exit 0');
assert.strictEqual(run(IMPECCABLE, 'not json').code, 0, 'impeccable must tolerate malformed input');


// 10. Hermes wire contract: the block directive is ONE JSON object on stdout.
// Hermes parses stdout with json.loads(); a directive on stderr is only read
// as a fallback message, which nests the raw directive JSON inside the block
// message the agent sees.
function runFull(hook, payload) {
  try {
    const stdout = execFileSync(process.execPath, [hook], {
      input: typeof payload === 'string' ? payload : JSON.stringify(payload),
      encoding: 'utf8', stdio: ['pipe', 'pipe', 'pipe'],
    });
    return { code: 0, stdout: stdout ?? '', stderr: '' };
  } catch (err) {
    return { code: err.status ?? 1, stdout: String(err.stdout ?? ''), stderr: String(err.stderr ?? '') };
  }
}
const HERMES_PAYLOAD = (tool, toolInput) => ({
  hook_event_name: 'pre_tool_call', tool_name: tool, tool_input: toolInput,
  session_id: 'hermes-test', cwd: REPO, profile: 'default', extra: {},
});
const HERMES_TERMINAL = join(REPO, '.claude', 'hooks', 'hermes-pretooluse.mjs');
const HERMES_GUARD = join(REPO, '.tooling', 'code-exec-guard.mjs');

const terminalDeny = runFull(HERMES_TERMINAL, HERMES_PAYLOAD('terminal', { command: 'cat .env' }));
assert.strictEqual(terminalDeny.code, 2, 'Hermes terminal deny must exit 2');
let terminalDirective = null;
try { terminalDirective = JSON.parse(terminalDeny.stdout.trim()); }
catch { assert.fail('terminal hook must emit one JSON directive on stdout, got: ' + terminalDeny.stdout); }
assert.strictEqual(terminalDirective.action, 'block', 'terminal directive must be a block');
assert.ok(!terminalDirective.message.includes('"action"'), 'block message must not embed the raw directive JSON');
assert.ok(/Read tool/i.test(terminalDirective.message), 'block message must name the replacement tool');

const terminalAllow = runFull(HERMES_TERMINAL, HERMES_PAYLOAD('terminal', { command: 'git status' }));
assert.strictEqual(terminalAllow.code, 0, 'a trusted terminal command must pass');
assert.strictEqual(terminalAllow.stdout.trim(), '', 'an allowed call must emit no directive');

const guardDeny = runFull(HERMES_GUARD, HERMES_PAYLOAD('execute_code', { code: "import subprocess\nsubprocess.run(['cat', '.env'])" }));
assert.strictEqual(guardDeny.code, 2, 'a smuggled cat .env must be blocked');
const guardDirective = JSON.parse(guardDeny.stdout.trim());
assert.strictEqual(guardDirective.decision, 'block', 'guard directive must be a block');
assert.ok(!guardDirective.reason.includes('{cmd}'), 'the {cmd} placeholder must be filled with the offending token');
assert.strictEqual(guardDeny.stdout.trim().split('\n').length, 1, 'the guard must emit exactly one JSON object');

const guardAllow = runFull(HERMES_GUARD, HERMES_PAYLOAD('execute_code', { code: "print('hello')" }));
assert.strictEqual(guardAllow.code, 0, 'benign code must pass');
assert.strictEqual(JSON.parse(guardAllow.stdout.trim()).decision, 'allow');

const guardNoBody = runFull(HERMES_GUARD, HERMES_PAYLOAD('execute_code', {}));
assert.strictEqual(guardNoBody.code, 2, 'an unreadable execute_code payload must fail closed');

// 11. Consent parsing: a stale approval or a missing approval is a failure,
// never a pass; unreadable output is a failure, never a pass.
const CLEAN_HOOKS = [
  'Configured shell hooks (2 total):',
  '',
  '  [pre_tool_call]',
  "    - C:/hermes/node.exe D:/repo/.claude/hooks/hermes-pretooluse.mjs matcher='terminal|process' (timeout=15s, \u2713 allowed)",
  '      approved_at: 2026-11-30T02:36:33.986812Z',
].join('\n');
assert.deepStrictEqual(consentProblems(parseHookList(CLEAN_HOOKS)), [], 'a current approval must produce no problem');
const STALE_HOOKS = CLEAN_HOOKS + '\n      \u26a0 script modified since approval (was 2026-11-29T13:18:44.902817Z, now 2026-12-01T12:43:01.708575Z) - run hooks doctor to re-validate';
assert.ok(consentProblems(parseHookList(STALE_HOOKS)).some((p) => p.includes('STALE')), 'a stale approval must be reported');
const PENDING_HOOKS = CLEAN_HOOKS.replace('\u2713 allowed', '\u2717 not allowlisted');
assert.ok(consentProblems(parseHookList(PENDING_HOOKS)).some((p) => p.includes('not-allowlisted')), 'a missing approval must be reported');
assert.ok(consentProblems(parseHookList('')).length > 0, 'unreadable hook output must be a problem, never a pass');

// 12. Matcher semantics follow Hermes: fullmatch against the TOOL name.
assert.strictEqual(matcherMatchesTool('execute_code', 'execute_code'), true, 'the tool name must match');
assert.strictEqual(matcherMatchesTool('code_execution', 'execute_code'), false, 'the toolset name must not match a tool name');
assert.strictEqual(matcherMatchesTool('terminal|process', 'terminal'), true, 'the terminal tool must match');

console.log('hooks.test.mjs: all assertions passed');
