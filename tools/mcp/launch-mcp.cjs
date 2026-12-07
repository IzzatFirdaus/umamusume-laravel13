#!/usr/bin/env node
// tools/mcp/launch-mcp.cjs - start an MCP server package directly from the npm npx cache.
// Usage: node tools/mcp/launch-mcp.cjs <pkg>[@version] [args...]
// Why: "npx -y <pkg>" costs 50-140 s on Windows, which exceeds the MCP client's
// 30 s connect budget and starves every other server started alongside it.
// Portable: resolves %LOCALAPPDATA%\npm-cache\_npx, falls back to npx when the
// package is not cached yet. Stores no absolute user paths and no credentials.
// The path to this script is relative in .mcp.json, so the client must spawn it
// with the working directory set to the project root.
const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const spec = process.argv[2];
const passthrough = process.argv.slice(3);
if (!spec) { console.error('launch-mcp: missing package spec'); process.exit(2); }

const at = spec.lastIndexOf('@');
const name = at > 0 ? spec.slice(0, at) : spec;
const wantVersion = at > 0 ? spec.slice(at + 1) : null;

const cacheRoots = [
  path.join(process.env.LOCALAPPDATA || '', 'npm-cache', '_npx'),
  path.join(process.env.USERPROFILE || '', 'AppData', 'Local', 'npm-cache', '_npx')
];
const roots = cacheRoots.filter((p) => p && fs.existsSync(p));

let best = null;
for (const root of roots) {
  let dirs = [];
  try { dirs = fs.readdirSync(root); } catch { continue; }
  for (const dir of dirs) {
    const pkgDir = path.join(root, dir, 'node_modules', ...name.split('/'));
    const manifest = path.join(pkgDir, 'package.json');
    if (!fs.existsSync(manifest)) continue;
    let m;
    try { m = JSON.parse(fs.readFileSync(manifest, 'utf8')); } catch { continue; }
    if (wantVersion && m.version !== wantVersion) continue;
    const mtime = fs.statSync(manifest).mtimeMs;
    if (!best || mtime > best.mtime) best = { pkgDir, manifest: m, mtime };
  }
}

function run(command, args) {
  const child = spawn(command, args, { stdio: 'inherit', windowsHide: true });
  child.on('exit', (code) => process.exit(code === null ? 0 : code));
  child.on('error', (e) => { console.error('launch-mcp: spawn failed: ' + e.message); process.exit(6); });
}

if (!best) {
  // Not cached yet: fall back to npx so a clean machine still starts.
  console.error('launch-mcp: no cached copy of ' + spec + '; falling back to npx');
  if (process.platform === 'win32') run('cmd.exe', ['/d', '/s', '/c', 'npx', '-y', spec, ...passthrough]);
  else run('npx', ['-y', spec, ...passthrough]);
  return;
}

const bin = best.manifest.bin;
let entry = null;
if (typeof bin === 'string') entry = path.join(best.pkgDir, bin);
else if (bin && typeof bin === 'object') {
  const first = Object.keys(bin)[0];
  entry = first ? path.join(best.pkgDir, bin[first]) : null;
}
if (!entry || !fs.existsSync(entry)) {
  const main = best.manifest.main;
  entry = main ? path.join(best.pkgDir, main) : null;
}
if (!entry || !fs.existsSync(entry)) { console.error('launch-mcp: no entry point for ' + spec); process.exit(5); }

run(process.execPath, [entry, ...passthrough]);
