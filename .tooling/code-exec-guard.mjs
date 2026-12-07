#!/usr/bin/env node
// Code-execution deny-list guard for Hermes.
// Reads a Hermes pre_tool_call payload (JSON on stdin), extracts the Python body
// (tool_input.code) or a terminal-style command, classifies it against
// .tooling/policy.json (shared deny list via policy.mjs) and prints ONE JSON
// directive on stdout: {"decision":"block","reason":...} or {"decision":"allow"}.
// Hermes parses stdout as a single JSON object, so one directive per line would
// break json.loads() on the whole buffer and (with fail_closed) block every
// tool call. Exit 2 if any command is denied; exit 0 if all allowed.
import { classify } from './policy.mjs';

// Extract a shell command from common Python shell-exec sinks so the
// command-anchored policy patterns can see it. Returns the first inner command
// found (string form), or '' if none. Covers the realistic smuggling forms:
//   subprocess.run(["cat", ".env"]) / subprocess.call("rm -rf /", shell=True)
//   os.system("cat .env") / os.popen("...") / commands.getoutput("...")
// The inner command is reconstructed from a string literal or an argv list.
function extractShellSink(code) {
  const s = String(code);
  // os.system("...") / os.popen("...") / commands.getoutput("...")
  let m = s.match(/(?:os\.(?:system|popen)|commands\.getoutput)\s*\(\s*(['"])([\s\S]*?)\1/);
  if (m) return m[2];
  // subprocess.run/call/Popen/check_output/check_call([...]) or ("...")
  m = s.match(/subprocess\.\w+\s*\(\s*(\[[^\]]*\]|['"][\s\S]*?['"])/);
  if (m) {
    const arg = m[1];
    if (arg.startsWith('[')) {
      // argv list: pull the first string element as the command token
      const first = arg.match(/\[\s*(['"])([\s\S]*?)\1/);
      return first ? first[2] : '';
    }
    const str = arg.match(/['"]([\s\S]*?)['"]/);
    return str ? str[1] : '';
  }
  return '';
}

// The policy messages carry a {cmd} placeholder for the offending token; the
// agent must see the real token, not the placeholder.
function fillMessage(message, subject) {
  const first = String(subject).split(/\s+/)[0] || String(subject);
  return String(message || 'Blocked command.').replace('{cmd}', first);
}

// Pull the command out of the payload without coercing an object into
// "[object Object]" (which matches no rule and would silently allow).
function commandText(payload, ti) {
  const candidates = [ti?.command, ti?.cmd, payload?.command, payload?.cmd];
  for (const c of candidates) if (typeof c === 'string') return c;
  for (const c of [ti?.args, payload?.args]) {
    if (typeof c === 'string') return c;
    if (c && typeof c === 'object') {
      const inner = c.command ?? c.cmd ?? c.args;
      if (typeof inner === 'string') return inner;
      if (Array.isArray(inner)) return inner.map((x) => String(x)).join(' ');
    }
  }
  return '';
}

let stdin = '';
process.stdin.on('data', chunk => { stdin += chunk; });
process.stdin.on('end', () => {
  const lines = stdin.split('\n').filter(l => l.trim().length > 0);
  let decision = { decision: 'allow' };
  for (const line of lines) {
    let payload;
    try {
      payload = JSON.parse(line);
    } catch {
      // Fail-closed: malformed JSON input blocks.
      decision = { decision: 'block', reason: 'malformed hook payload; failing closed.' };
      break;
    }
    const ti = payload?.tool_input ?? {};
    const tool = payload?.tool_name ?? '';
    // execute_code sends its Python body in `code`; terminal-style tools send
    // `command`/`cmd`/`args`. Extract whichever is present and classify it.
    const code = typeof ti?.code === 'string' ? ti.code : null;
    if (code === null && tool === 'execute_code') {
      // A code-execution call with no readable body cannot be classified, and
      // a control that cannot classify must not pass it.
      decision = { decision: 'block', reason: 'unrecognized execute_code payload shape; failing closed.' };
      break;
    }
    // For execute_code, also scan the body for shell-exec sinks that would
    // smuggle a denied command past the command-anchored policy patterns
    // (e.g. subprocess.run(["cat", ".env"])). The policy patterns anchor on the
    // command token, so a bare `cat` inside a Python string is not matched;
    // this extracts the inner command for classification.
    const inner = code ? extractShellSink(code) : '';
    const subject = inner || (code ?? commandText(payload, ti));
    try {
      const result = classify('code_execution', subject);
      if (result && result.deny === true) {
        decision = { decision: 'block', reason: fillMessage(result.message, subject) };
        break;
      }
    } catch {
      // Fail-closed: any classification error blocks.
      decision = { decision: 'block', reason: 'guard classification error; failing closed.' };
      break;
    }
  }
  process.stdout.write(JSON.stringify(decision) + '\n');
  process.exit(decision.decision === 'block' ? 2 : 0);
});
