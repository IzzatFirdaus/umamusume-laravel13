# Owner Approval Packet — Minimum Synthetic-Only Account-Boundary Pilot (Dedicated-Execution-Identity Option)

Date: 2026-12-13
Status: For owner approval — determination recorded, no execution
Scope: Minimum synthetic-only account-boundary pilot; dedicated-execution-identity option; agent execution chain
Project: umamusume-laravel13 (Trainer Desk), D:\projects\umamusume-laravel13

## 1. Determination

Enforceable identity separation across MCode and its complete execution chain (agents, MCP executors, all descendants) CANNOT be established within current capabilities.

Decision: Do not proceed with the dedicated-execution-identity pilot under current capabilities. Record the precise blocker and release lane below. No alternative design, partial test, or application-level workaround is substituted.

## 2. Evidence basis (read-only only; no live probe, no genuine Trainer DB)
- Identity: `whoami` = `lenovolegion\extremerazr`. `tasklist` shows every operational application process — MiniMax Code.exe (multiple PIDs), Code.exe, node.exe, php.exe, python.exe, chrome.exe, codex.exe, kilo.exe, gk.exe, ollama.exe, cloudflared.exe, headroom.exe — running as `extremerazr` in Console session 1. No separate service account or identity exists.
- Execution chain: `.mcp.json` spawns laravel-boost (`php.exe artisan boost:mcp`), trainerdesk-chat (`python.exe server.py chat`), playwright (`node tools/mcp/launch-mcp.cjs @playwright/mcp@0.0.86`) — all under the same interactive user identity, stdio, no run-as or separate-identity mechanism. MCode loads two MCP scopes (host profile + project `.mcp.json`) without deduplication; the same server can run twice under one identity.
- Permission surface: `~/.minimax/permission.json` (v2 allow/deny/ask) gates Bash by command prefix and fs/read by path; **MCP tool calls have no matcher kind and are not covered by these rules** — MCP-side write risk is a documented residual, not a gated path. No identity boundary is expressed anywhere.
- Product design: `ARCHITECTURE.md` §2/§8 and `PRD.md` §5 NFR-1 / §6 item 10 — Trainer Desk is local-only, single-Trainer, loopback only, no auth surface, no multi-user, no authorization layer by design, deployment is a non-goal. There is no authentication boundary.

## 3. Precise blocker
MCode and its complete execution chain (agents, MCP executors, all descendants) run under a single interactive user identity, `lenovolegion\extremerazr`. No separate service account or identity exists. Current capabilities cannot establish enforceable identity separation because the following are expressly prohibited by constraints: account creation, ACL change, elevation, session migration, operational database permission change, and destructive live probing. Because MCP tool calls fall outside the native permission matchers, the MCP layer supplies no identity boundary either. Therefore no enforceable separation between the pilot's execution identity and the Trainer's operational identity exists within current capabilities.

## 4. Release lane
Defer to a future release in which the owner/IT provisions a dedicated execution identity outside current capabilities: a separate service account (not `lenovolegion\extremerazr`), ACL boundaries around its working paths, and an elevation boundary so descendants cannot inherit the Trainer's interactive identity. This packet records the release lane only; it does not design, scope, or substitute that future mechanism.

## 5. Scope: what is covered and what is left open
Covered (determined): enforceable identity separation within current capabilities — NOT possible.

Left open (not claimed covered): the indirect localhost path. Trainer Desk is loopback-only, so even a separate account plus folder ACL would not by itself seal the localhost/loopback surface (listening ports, MCP stdio channels, SQLite mailbox and `.scratch-uma` artifacts, dev database) reachable by same-machine processes. Per constraints, no claim is made that a separate account plus folder ACL establishes the whole containment boundary. The indirect localhost path remains open for an owner exception or a future containment decision.

## 6. Constraints honored
English only; synthetic fixtures only; no genuine Trainer database; no destructive live probe; no permission workaround; no concurrent writer; no new dependency, worktree, or agent; no unrelated configuration change; no account creation, no ACL change, no elevation, no session migration, no operational database permission change. Disk headroom (D: 5.57 GB free, C: 75.33 GB free) not consumed for duplication. Preservation-recovery items (`.env` copy, batch removal, Recycle Bin) not reopened.

## 7. Owner decision requested
Approve recording this packet: blocker (single interactive identity, no separation mechanism within current capabilities) and release lane (future dedicated service account + ACL + elevation provisioned outside current capabilities). No alternative design is proposed or substituted.

