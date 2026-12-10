#!/usr/bin/env node
// Expert Session Preflight: validates the agent hook environment before work.
// Checks hook file existence, path portability, harness compatibility, registry
// integrity, payload compatibility, latency and safeguard operation.
// Exit 1 on any failure. No dependencies.
// Usage: node .tooling/hooks-preflight.mjs [--json]
import { readFileSync, existsSync, readdirSync } from 'node:fs';
import { execFileSync, spawnSync } from 'node:child_process';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { classify } from './policy.mjs';
import { parseHookList, consentProblems, matcherMatchesTool } from './hook-consent.mjs';
import { summarize } from './preflight-summary.mjs';

const REPO = join(dirname(fileURLToPath(import.meta.url)), '..');
const JSON_OUT = process.argv.includes('--json');
const results = [];
// Checks are tagged so operators can tell static repository health apart from
// live operational controls. A synthetic adapter test is never proof of dispatch,
// and a mandatory control whose consent is pending blocks readiness.
let DEFAULT_KIND = 'config-health';
const check = (name, fn, kind = DEFAULT_KIND) => {
  try { const detail = fn(); results.push({ name, ok: true, skipped: false, detail: detail ?? '', kind }); }
  catch (err) { const skipped = err && err.skip === true; results.push({ name, ok: false, skipped, detail: String(err && err.message ? err.message : err), kind }); }
};
const fail = (msg) => { throw new Error(msg); };
// A live check that cannot run is SKIPPED, never a pass: recorded as ok:false
// with skipped:true, so neither `ok` nor the exit code can read it as success.
const skip = (why) => { const e = new Error(why); e.skip = true; throw e; };

// 1. Hook scripts exist and parse.
const HOOKS = [
  'claude-pretooluse.mjs', 'delegate-cap.mjs', 'delegate-release.mjs',
  'delegation-log.mjs', 'impeccable-post.mjs', 'impeccable-stop.mjs', 'headroom-session.mjs',
];
for (const h of HOOKS) {
  check(`hook exists: ${h}`, () => {
    const p = join(REPO, '.claude', 'hooks', h);
    if (!existsSync(p)) fail(`missing ${p}`);
    execFileSync(process.execPath, ['--check', p], { stdio: 'pipe' });
    return 'syntax ok';
  });
}

// 2. settings.json is valid, portable, and every command resolves.
let settings = null;
check('settings.json parses', () => {
  settings = JSON.parse(readFileSync(join(REPO, '.claude', 'settings.json'), 'utf8'));
  return `${Object.keys(settings.hooks ?? {}).length} events`;
});
check('no ${CLAUDE_PROJECT_DIR} in hook commands', () => {
  const raw = readFileSync(join(REPO, '.claude', 'settings.json'), 'utf8');
  if (raw.includes('CLAUDE_PROJECT_DIR')) fail('unexpanded ${CLAUDE_PROJECT_DIR} breaks under the Copilot harness');
  return 'portable';
});
check('no absolute machine paths in hook commands', () => {
  const raw = readFileSync(join(REPO, '.claude', 'settings.json'), 'utf8');
  const m = raw.match(/[A-Za-z]:[\\/]{1,2}(Users|Projects)[^"]*/);
  if (m) fail(`hardcoded path: ${m[0]}`);
  return 'repo-relative';
});
check('every registered hook script exists', () => {
  const cmds = [];
  for (const ev of Object.values(settings.hooks ?? {})) {
    for (const group of ev) for (const h of group.hooks ?? []) cmds.push(h.command);
  }
  for (const c of cmds) {
    const m = c.match(/node\s+(\S+\.mjs)/);
    if (!m) continue;
    if (!existsSync(join(REPO, m[1]))) fail(`registered but missing: ${m[1]}`);
  }
  return `${cmds.length} commands`;
});

// 3. No duplicate hook command across configuration sources.
check('no duplicate hook commands across sources', () => {
  const sources = ['.claude/settings.json', '.claude/settings.local.json', '.codex/hooks.json', '.cursor/hooks.json'];
  const seen = new Map();
  for (const s of sources) {
    const p = join(REPO, s);
    if (!existsSync(p)) continue;
    const raw = readFileSync(p, 'utf8');
    for (const m of raw.matchAll(/node\s+([^\s"\\]+\.mjs)/g)) {
      const key = m[1];
      if (seen.has(key)) fail(`${key} registered in both ${seen.get(key)} and ${s}`);
      seen.set(key, s);
    }
  }
  return `${seen.size} unique`;
});

// 4. Safeguard operation: positive and negative policy tests.
check('policy denies destructive command', () => {
  const r = classify('Bash', 'rm -rf /');
  if (!r || !r.deny) fail('rm -rf / was not denied');
  return r.id;
});
check('policy allows trusted command', () => {
  const r = classify('Bash', 'git status');
  if (r && r.deny) fail(`git status denied by ${r.id}`);
  return 'allowed';
});
check('policy denies file read via shell', () => {
  const r = classify('Bash', 'cat .env');
  if (!r || !r.deny) fail('cat .env was not denied');
  return r.id;
});

// 5. Payload compatibility: the adapter must accept both the Claude
// (tool_name/tool_input) and Copilot (toolName/toolArgs) shapes, and must not
// block non-shell tools. A hook that loads but misreads the payload is the
// failure mode that config discovery cannot catch.
const runHook = (hook, payload) => {
  try {
    execFileSync(process.execPath, [join(REPO, '.claude', 'hooks', hook)], {
      input: typeof payload === 'string' ? payload : JSON.stringify(payload),
      encoding: 'utf8', stdio: ['pipe', 'pipe', 'pipe'],
    });
    return 0;
  } catch (err) { return err.status ?? 1; }
};
check('payload: non-shell tool passes', () => {
  const code = runHook('claude-pretooluse.mjs', { tool_name: 'read_file', tool_input: { filePath: 'x' } });
  if (code !== 0) fail(`read_file blocked (exit ${code})`);
  return 'exit 0';
});
check('payload: Claude shape denies cat .env', () => {
  const code = runHook('claude-pretooluse.mjs', { tool_name: 'Bash', tool_input: { command: 'cat .env' } });
  if (code !== 2) fail(`expected exit 2, got ${code}`);
  return 'exit 2';
});
check('payload: Copilot shape denies force-push', () => {
  const code = runHook('claude-pretooluse.mjs', { toolName: 'bash', toolArgs: { command: 'git push --force' } });
  if (code !== 2) fail(`expected exit 2, got ${code}`);
  return 'exit 2';
});
check('payload: malformed input fails closed', () => {
  const code = runHook('claude-pretooluse.mjs', 'not json');
  if (code !== 2) fail(`expected exit 2, got ${code}`);
  return 'exit 2';
});

// 6. Hook latency: a hook that runs on every tool call must stay well under
// its registered timeout. 500ms is the ceiling for the classifier path.
check('hook latency under 500ms', () => {
  const start = process.hrtime.bigint();
  runHook('claude-pretooluse.mjs', { tool_name: 'Bash', tool_input: { command: 'git status' } });
  const ms = Number(process.hrtime.bigint() - start) / 1e6;
  if (ms > 500) fail(`${ms.toFixed(0)}ms exceeds 500ms ceiling`);
  return `${ms.toFixed(0)}ms`;
});

// 7. Skills registry integrity. Discovery reads directories with a SKILL.md;
// the lock file is a marketplace manifest and may legitimately list skills that
// are not installed, so drift is reported as a warning, not a failure.
const warnings = [];
check('skill directories are discoverable', () => {
  const dir = join(REPO, '.agents', 'skills');
  if (!existsSync(dir)) return 'absent (optional)';
  const dirs = readdirSync(dir, { withFileTypes: true }).filter((d) => d.isDirectory()).map((d) => d.name);
  const broken = dirs.filter((n) => !existsSync(join(dir, n, 'SKILL.md')));
  if (broken.length) fail(`${broken.length} skill dir(s) without SKILL.md: ${broken.slice(0, 5).join(', ')}`);
  return `${dirs.length} skills`;
});
check('skills-lock.json parses', () => {
  const p = join(REPO, '.agents', 'skills-lock.json');
  if (!existsSync(p)) return 'absent (optional)';
  const lock = JSON.parse(readFileSync(p, 'utf8'));
  const names = Object.keys(lock.skills ?? {});
  const missing = names.filter((n) => !existsSync(join(REPO, '.agents', 'skills', n)));
  if (missing.length) warnings.push(`skills-lock drift: ${missing.length}/${names.length} locked skills not installed (${missing.slice(0, 3).join(', ')}...)`);
  return `${names.length} locked`;
});

// 8. Live Hermes runtime — verify the ACTUAL effective configuration, not just
// repo declarations. These are tagged operational-readiness, not config-health.
// gate; a toolset narrowing that a runtime update reverted is no narrowing. These
// checks shell out to the `hermes` CLI (the supported surface) and fail if the
// live state disagrees with the intended posture. Skipped (pass) when `hermes`
// is not on PATH so the preflight still runs on a machine without Hermes.
DEFAULT_KIND = 'operational-readiness';
// Every Hermes probe is bounded AND its whole process tree is reaped on expiry.
// execFileSync(timeout, killSignal) kills only the direct child: hermes.exe is
// a launcher that spawns a node grandchild, which survived the kill and kept
// holding the pipe (measured 2026-12-08). spawnSync exposes the pid, so the
// tree is reaped with `taskkill /T`. A timeout kill throws, so the probe is
// reported unresponsive rather than silently counted as a pass.
const HERMES_PROBE_TIMEOUT_MS = Number(process.env.HERMES_PROBE_TIMEOUT_MS) || 15000;
function hermesRun(args, options = {}) {
  // The bound is applied after `options` so a caller cannot accidentally override it.
  const r = spawnSync('hermes', args, {
    encoding: 'utf8',
    windowsHide: true,
    ...options,
    timeout: HERMES_PROBE_TIMEOUT_MS,
    killSignal: 'SIGKILL',
  });
  if (r.error && r.error.code === 'ETIMEDOUT' && r.pid) {
    // Reaping is best-effort: a taskkill failure must not mask the probe error.
    try {
      spawnSync('taskkill', ['/PID', String(r.pid), '/T', '/F'], { stdio: 'ignore', windowsHide: true });
    } catch {}
  }
  if (r.error) throw r.error;
  if (r.status !== 0) {
    const err = new Error(`hermes exited ${r.status}${r.signal ? ' on ' + r.signal : ''}`);
    err.status = r.status;
    err.killed = r.killed;
    err.signal = r.signal;
    throw err;
  }
  return r.stdout;
}
function hermesConfigGet(key) {
  try {
    return hermesRun(['config', 'get', key, '--json'], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'pipe'] }).trim();
  } catch { return null; }
}
let hermesProbeError = null;
const haveHermes = (() => { try { hermesRun(['--version'], { stdio: 'ignore' }); return true; } catch (err) { hermesProbeError = err; return false; } })();
check('hermes CLI available', () => {
  if (!haveHermes) {
    // A timeout is not absence: the CLI exists but did not answer, so no live check ran.
    const timedOut = hermesProbeError && (hermesProbeError.code === 'ETIMEDOUT' || hermesProbeError.killed === true || hermesProbeError.signal != null);
    if (timedOut) fail(`hermes did not answer within ${HERMES_PROBE_TIMEOUT_MS}ms - live checks unverified, not absent`);
    // A crashed CLI is not absence either: only ENOENT proves there is nothing to run.
    if (hermesProbeError && hermesProbeError.code !== 'ENOENT') fail(`hermes probe failed (${hermesProbeError.code ?? hermesProbeError.message}) - live checks unverified, not absent`);
    return 'absent (skipped live checks)';
  }
  return 'on PATH';
});
check('hermes effective toolset narrowed (no terminal)', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const cli = hermesConfigGet('platform_toolsets.cli');
  if (cli === null) fail('platform_toolsets.cli not set');
  const tools = JSON.parse(cli);
  if (tools.includes('terminal')) fail('terminal still in cli toolset: ' + cli);
  for (const t of ['file', 'web', 'search', 'code_execution']) if (!tools.includes(t)) fail(`missing ${t} in cli toolset: ${cli}`);
  return tools.join(',');
});
check('hermes pre_tool_call hooks registered', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const hooks = hermesConfigGet('hooks.pre_tool_call');
  if (hooks === null) fail('hooks.pre_tool_call not set');
  const entries = JSON.parse(hooks);
  const cmds = entries.map((e) => e.command).join(' | ');
  if (!cmds.includes('hermes-pretooluse.mjs')) fail('terminal hook not registered');
  if (!cmds.includes('code-exec-guard.mjs')) fail('code_execution guard not registered');
  return `${entries.length} hooks`;
});
check('hermes mcp servers lazy (laravel-boost, playwright)', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const mcp = hermesConfigGet('mcp_servers');
  if (mcp === null || mcp === 'null') fail('no mcp_servers configured');
  const servers = JSON.parse(mcp);
  for (const name of ['laravel-boost', 'playwright']) {
    if (!servers[name]) fail(`missing mcp server ${name}`);
    if (servers[name].lazy !== true) fail(`${name} not lazy`);
  }
  return Object.keys(servers).join(',');
});
check('hermes laravel-boost uses absolute paths + cwd', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const mcp = hermesConfigGet('mcp_servers');
  if (mcp === null || mcp === 'null') fail('no mcp_servers configured');
  const boost = JSON.parse(mcp)['laravel-boost'];
  if (!boost) fail('laravel-boost not configured');
  if (!boost.cwd) fail('laravel-boost missing cwd (subprocess spawns in Hermes launch dir)');
  if (!boost.command || !boost.command.includes('php')) fail('laravel-boost command not absolute php path');
  if (!boost.args || !boost.args[0] || !boost.args[0].includes('artisan')) fail('laravel-boost args[0] not absolute artisan path');
  return 'cwd + absolute paths ok';
});
check('trainerdesk profile S1 narrowing', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const raw = hermesRun(['-p', 'trainerdesk', 'config', 'get', 'platform_toolsets.cli', '--json'], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'pipe'] }).trim();
  const tools = JSON.parse(raw);
  for (const t of ['terminal', 'code_execution']) if (tools.includes(t)) fail('trainerdesk still exposes ' + t);
  return tools.join(',');
});
check('trainerdesk Boost allowlist excludes record-rule', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const raw = hermesRun(['-p', 'trainerdesk', 'config', 'get', 'mcp_servers.laravel-boost', '--json'], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'pipe'] }).trim();
  const boost = JSON.parse(raw);
  const inc = boost?.tools?.include;
  if (!Array.isArray(inc) || inc.length === 0) fail('no Boost tool include allowlist');
  if (inc.includes('record-rule')) fail('record-rule still allowed');
  if (inc.length > 9) fail('unexpected extra Boost tools: ' + inc.slice(9).join(','));
  return `${inc.length} read-only tools`;
});
check('trainerdesk outbound A2A parked', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const raw = hermesRun(['-p', 'trainerdesk', 'config', 'get', 'plugins.disabled', '--json'], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'pipe'] }).trim();
  const disabled = JSON.parse(raw);
  if (!Array.isArray(disabled) || !disabled.includes('a2a-platform')) fail('a2a-platform not parked');
  return 'a2a-platform disabled';
});
// Consent is read from Hermes' own hooks list output, which reports the
// per-command approval AND the script-mtime drift that makes an approval stale.
// A hook that is not allowlisted never fires; a hook whose script changed after
// approval is approved against content that no longer exists. Both are consent
// failures, so both block readiness. Unreadable output is a failure too: an
// unknown consent state is never a pass.
const hookListCache = new Map();
function hermesHookRows(profile) {
  if (!haveHermes) return null;
  if (hookListCache.has(profile)) return hookListCache.get(profile);
  let out = '';
  try {
    const args = profile ? ['-p', profile] : [];
    out = hermesRun([...args, 'hooks', 'list'], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'pipe'] });
  } catch { out = ''; }
  const rows = parseHookList(out);
  hookListCache.set(profile, rows);
  return rows;
}
check('hermes hooks consent (individual, per command)', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const rows = hermesHookRows('default');
  const problems = consentProblems(rows);
  if (problems.length) fail('hook consent not effective: ' + problems.join(', '));
  return `${rows.length} hooks allowlisted and current`;
});
check('hermes trainerdesk hooks consent (individual, per command)', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const rows = hermesHookRows('trainerdesk');
  const problems = consentProblems(rows);
  if (problems.length) fail('hook consent not effective: ' + problems.join(', '));
  return `${rows.length} hooks allowlisted and current`;
});
check('hermes pre_tool_call matchers match Hermes tool names', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const raw = hermesConfigGet('hooks.pre_tool_call');
  if (raw === null) fail('hooks.pre_tool_call not set');
  const entries = JSON.parse(raw);
  // Hermes matches the matcher against the TOOL name with fullmatch. The
  // code_execution TOOLSET name never matches a tool name, so a guard
  // registered under it silently never fires.
  const guard = entries.find((e) => String(e.command).includes('code-exec-guard.mjs'));
  if (!guard) fail('code_execution guard not registered');
  if (!matcherMatchesTool(guard.matcher, 'execute_code')) fail(`guard matcher "${guard.matcher}" does not match the Hermes tool name execute_code`);
  if (matcherMatchesTool(guard.matcher, 'code_execution')) fail(`guard matcher "${guard.matcher}" matches the code_execution TOOLSET name, not a tool name - it never fires`);
  const terminal = entries.find((e) => String(e.command).includes('hermes-pretooluse.mjs'));
  if (!terminal) fail('terminal hook not registered');
  if (!matcherMatchesTool(terminal.matcher, 'terminal')) fail(`terminal hook matcher "${terminal.matcher}" does not match the Hermes tool name terminal`);
  return `${entries.length} hooks, matchers verified`;
});
check('hermes pre_tool_call hook scripts exist', () => {
  if (!haveHermes) skip('hermes absent from PATH: live check not run');
  const raw = hermesConfigGet('hooks.pre_tool_call');
  if (raw === null) fail('hooks.pre_tool_call not set');
  for (const e of JSON.parse(raw)) {
    const m = String(e.command).match(/(\S+\.mjs)\s*$/);
    if (!m) continue;
    if (!existsSync(m[1])) fail(`registered hook script missing: ${m[1]}`);
  }
  return 'all registered hook scripts present';
});

// Report. Config-health and operational-readiness are reported separately.
// A failed mandatory control (e.g. hook consent) blocks readiness outright.
// A skipped live check is not a pass: readiness can only be READY when every
// live check actually ran and passed, so a machine that cannot answer a
// mandatory probe reports UNVERIFIED rather than READY.
const { ok, readiness, blockers, skippedLive, exitCode } = summarize(results);
const failed = results.filter((r) => !r.ok && !r.skipped);
if (JSON_OUT) {
  const byKind = (k) => results.filter((r) => r.kind === k);
  console.log(JSON.stringify({
    ok,
    config_health: byKind('config-health'),
    operational_readiness: {
      status: readiness,
      blockers,
      skipped_live_checks: skippedLive,
      checks: byKind('operational-readiness')
    },
    results, warnings,
    note: 'readiness is BLOCKED while a mandatory control failed and UNVERIFIED while one is skipped; it is READY only when every live check ran and passed; ok and the exit code are true/0 only when readiness is READY'
  }, null, 2));
} else {
  for (const kind of ['config-health', 'operational-readiness']) {
    const rows = results.filter((r) => r.kind === kind);
    console.log(`\n[${kind}]`);
    const mark = (r) => (r.ok ? 'PASS' : r.skipped ? 'SKIP' : 'FAIL');
    for (const r of rows) console.log(`${mark(r)}  ${r.name}${r.detail ? '  (' + r.detail + ')' : ''}`);
    console.log(`${rows.filter((r) => r.ok).length}/${rows.length} passed${kind === 'operational-readiness' && skippedLive.length ? `, ${skippedLive.length} skipped` : ''}`);
  }
  for (const w of warnings) console.log(`WARN  ${w}`);
  if (skippedLive.length) console.log(`SKIP  ${skippedLive.length} live checks did not run: ${skippedLive.join(', ')}`);
  console.log(`\nTOTAL ${results.length - failed.length - results.filter((r) => r.skipped).length}/${results.length} checks passed`);
  console.log(`OPERATIONAL READINESS: ${readiness}${blockers.length ? ' — ' + blockers.join('; ') : ''}${skippedLive.length && !blockers.length ? ' — ' + skippedLive.length + ' live checks skipped, not verified' : ''}`);
  console.log('NOTE  synthetic adapter tests never prove live hook dispatch; consent is per command.');
}
process.exit(exitCode);
