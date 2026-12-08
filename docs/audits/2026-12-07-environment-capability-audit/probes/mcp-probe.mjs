// Minimal MCP stdio probe: initialize -> tools/list -> report.
// Read-only: starts the server, lists tools, then terminates it.
// Usage: node mcp-probe.mjs <command> [args...]
import { spawn } from "node:child_process";

const [cmd, ...args] = process.argv.slice(2);
if (!cmd) {
  console.error("usage: node mcp-probe.mjs <command> [args...]");
  process.exit(2);
}

const timeoutMs = Number(process.env.PROBE_TIMEOUT_MS || 60000);
const started = Date.now();

const child = spawn(cmd, args, {
  stdio: ["pipe", "pipe", "pipe"],
  windowsHide: true,
  env: process.env,
});

let buffer = "";
let stderr = "";
let stage = "spawn";
let settled = false;
const noise = [];

function finish(code, payload) {
  if (settled) return;
  settled = true;
  clearTimeout(timer);
  try {
    child.kill();
  } catch {}
  const out = {
    command: [cmd, ...args].join(" "),
    ok: code === 0,
    stage,
    elapsedMs: Date.now() - started,
    stderrTail: stderr.trim().slice(-600),
    nonJsonLines: noise.slice(0, 5),
    ...payload,
  };
  console.log(JSON.stringify(out, null, 2));
  process.exit(code);
}

const timer = setTimeout(() => {
  finish(3, { error: `timeout after ${timeoutMs}ms at stage=${stage}` });
}, timeoutMs);

function send(message) {
  child.stdin.write(JSON.stringify(message) + "\n");
}

function handle(message) {
  if (message.id === 1 && message.result) {
    stage = "initialized";
    send({ jsonrpc: "2.0", method: "notifications/initialized", params: {} });
    stage = "listing";
    send({ jsonrpc: "2.0", id: 2, method: "tools/list", params: {} });
    return;
  }
  if (message.id === 2) {
    if (message.error) {
      finish(1, { error: message.error });
      return;
    }
    const tools = message.result?.tools ?? [];
    finish(0, {
      serverInfo: serverInfo,
      protocolVersion: protocolVersion,
      toolCount: tools.length,
      tools: tools.map((t) => t.name),
    });
  }
}

let serverInfo = null;
let protocolVersion = null;

child.stdout.on("data", (chunk) => {
  buffer += chunk.toString("utf8");
  let index;
  while ((index = buffer.indexOf("\n")) >= 0) {
    const line = buffer.slice(0, index).trim();
    buffer = buffer.slice(index + 1);
    if (!line) continue;
    let message;
    try {
      message = JSON.parse(line);
    } catch {
      noise.push(line.slice(0, 200));
      continue;
    }
    if (message.id === 1 && message.result) {
      serverInfo = message.result.serverInfo ?? null;
      protocolVersion = message.result.protocolVersion ?? null;
    }
    handle(message);
  }
});

child.stderr.on("data", (chunk) => {
  stderr += chunk.toString("utf8");
});

child.on("error", (error) => {
  finish(4, { error: String(error?.message || error) });
});

child.on("exit", (code, signal) => {
  if (!settled) {
    finish(5, { error: `server exited before handshake (code=${code}, signal=${signal})` });
  }
});

stage = "initialize";
send({
  jsonrpc: "2.0",
  id: 1,
  method: "initialize",
  params: {
    protocolVersion: "2024-11-05",
    capabilities: {},
    clientInfo: { name: "env-audit-probe", version: "1.0.0" },
  },
});