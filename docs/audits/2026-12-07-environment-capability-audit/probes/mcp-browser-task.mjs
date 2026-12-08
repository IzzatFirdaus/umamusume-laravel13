// Representative Playwright MCP task: navigate -> snapshot -> close.
// Uses a data: URL only, so no app server or database is touched.
// Kills the whole process tree on Windows to avoid orphaned browsers.
import { spawn, spawnSync } from "node:child_process";

const child = spawn("node", ["tools/mcp/launch-mcp.cjs", "@playwright/mcp@0.0.86"], {
  stdio: ["pipe", "pipe", "pipe"],
  windowsHide: true,
});

let buffer = "";
let stderr = "";
let stage = "initialize";
const transcript = [];
const started = Date.now();
let done = false;

function cleanup(code, payload) {
  if (done) return;
  done = true;
  clearTimeout(timer);
  spawnSync("taskkill", ["/pid", String(child.pid), "/T", "/F"], { stdio: "ignore" });
  console.log(
    JSON.stringify(
      {
        ok: code === 0,
        elapsedMs: Date.now() - started,
        stage,
        stderrTail: stderr.trim().slice(-400),
        transcript,
        ...payload,
      },
      null,
      2,
    ),
  );
  process.exit(code);
}

const timer = setTimeout(() => cleanup(3, { error: `timeout at ${stage}` }), 90000);

function send(message) {
  child.stdin.write(JSON.stringify(message) + "\n");
}

const pending = new Map();

function request(id, method, params) {
  stage = method;
  pending.set(id, method);
  send({ jsonrpc: "2.0", id, method, params });
}

function textOf(result) {
  const parts = result?.content ?? [];
  return parts
    .filter((p) => p.type === "text")
    .map((p) => p.text)
    .join("\n");
}

function onMessage(message) {
  if (message.id === 1) {
    send({ jsonrpc: "2.0", method: "notifications/initialized", params: {} });
    request(2, "tools/call", {
      name: "browser_navigate",
      arguments: { url: "data:text/html,<title>env-audit-probe</title><h1 id=ok>QWENWORK-BROWSER-OK</h1>" },
    });
    return;
  }
  if (message.id === 2) {
    transcript.push({ step: "navigate", isError: Boolean(message.result?.isError), text: textOf(message.result).slice(0, 300) });
    request(3, "tools/call", { name: "browser_snapshot", arguments: {} });
    return;
  }
  if (message.id === 3) {
    const text = textOf(message.result);
    transcript.push({
      step: "snapshot",
      isError: Boolean(message.result?.isError),
      containsMarker: text.includes("QWENWORK-BROWSER-OK"),
      chars: text.length,
    });
    request(4, "tools/call", { name: "browser_close", arguments: {} });
    return;
  }
  if (message.id === 4) {
    transcript.push({ step: "close", isError: Boolean(message.result?.isError) });
    cleanup(0, {});
  }
}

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
      continue;
    }
    onMessage(message);
  }
});

child.stderr.on("data", (chunk) => {
  stderr += chunk.toString("utf8");
});

child.on("error", (error) => cleanup(4, { error: String(error?.message || error) }));
child.on("exit", (code) => {
  if (!done) cleanup(5, { error: `server exited early code=${code}` });
});

request(1, "initialize", {
  protocolVersion: "2024-11-05",
  capabilities: {},
  clientInfo: { name: "env-audit-browser", version: "1.0.0" },
});