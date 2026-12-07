#!/usr/bin/env node
// Hermes pre_tool_call hook adapter for Trainer Desk.
// Reads Hermes' payload (hook_event_name, tool_name, tool_input.args) and
// classifies shell commands against the shared .tooling/policy.json table.
// Blocks via exit code 2 with a Hermes-native JSON block body on stdout.
// Fail-closed: classify() returns a deny rule if the policy table cannot load.
// Stdin read is bounded (2s): if Hermes does not pipe a payload, the hook
// treats input as empty and fails closed (exit 2) instead of hanging until the
// 15s hook timeout kills the process with exit 1 and "no directive".
//
// The directive goes to STDOUT on purpose: Hermes parses stdout as one JSON
// object (`{"action":"block","message":...}`). A directive written to stderr
// is only read as a fallback message, so the agent would see the raw directive
// JSON nested inside the block message.
import { classify } from '../../.tooling/policy.mjs';
import { logDenial } from '../../.tooling/denial-log.mjs';

// Bounded stdin read. On Windows / MSYS, readFileSync(0) can block indefinitely
// when no stdin pipe is supplied. This reads with a deadline so the hook never
// hangs past the timeout; missing input yields exit 2 (fail closed).
function readStdinMs(timeoutMs) {
  return new Promise((resolve) => {
    let data = '';
    let settled = false;
    const settle = () => { if (!settled) { settled = true; resolve(data); } };
    const timer = setTimeout(settle, timeoutMs);
    const stdin = process.stdin;
    stdin.setEncoding('utf8');
    stdin.on('data', (c) => { data += c; });
    stdin.on('end', () => { clearTimeout(timer); settle(); });
    stdin.on('error', () => { clearTimeout(timer); settle(); });
  });
}

async function main() {
  const input = await readStdinMs(2000);

  let p = {};
  try { p = JSON.parse(input); } catch { process.exit(2); }

  if ((p?.hook_event_name ?? '') !== 'pre_tool_call') { process.exit(0); return; }

  const tool = p?.tool_name ?? '';
  if (tool !== 'terminal' && tool !== 'process') { process.exit(0); return; }

  const ti = p?.tool_input ?? {};
  const args = ti.command ?? ti.cmd ?? ti.args;
  let cmd = null;
  if (typeof args === 'string') {
    cmd = args;
  } else if (Array.isArray(args)) {
    cmd = args.map((x) => String(x)).join(' ');
  } else if (args !== null && typeof args === 'object') {
    const inner = args.command ?? args.args ?? args.cmd;
    if (typeof inner === 'string') cmd = inner;
    else if (Array.isArray(inner)) cmd = inner.map((x) => String(x)).join(' ');
  }
  if (cmd === null) {
    process.stdout.write(JSON.stringify({
      action: 'block',
      message: 'Blocked: unrecognized terminal/process payload shape; failing closed.'
    }) + '\n');
    process.exit(2);
  }

  // The shared table matches on Bash|PowerShell transport names; Hermes uses
  // terminal/process, so map before classifying.
  const result = classify('Bash', cmd);

  if (!result || !result.deny) { process.exit(0); return; }

  const first = String(cmd).split(/\s+/)[0] ?? cmd;
  const message = (result.message || 'Blocked command.').replace('{cmd}', first);
  process.stdout.write(JSON.stringify({ action: 'block', message }) + '\n');
  logDenial({ runtime: 'hermes', tool, command: cmd, rule: result.id, replacement: result.replacement ?? '' });
  process.exit(2);
}

main().catch(() => process.exit(2));
