// Consent state for the Hermes shell hooks, parsed from Hermes' own output.
//
// `hermes hooks list` prints one row per configured hook:
//   - <command> matcher='<matcher>' (timeout=15s, ✓ allowed | ✗ not allowlisted)
//     approved_at: <iso timestamp>
//     ⚠ script modified since approval (was <iso>, now <iso>) — ...
//
// Two failure modes matter for a security control, and neither may be reported
// as a pass:
//   * not allowlisted — the hook never fires at runtime;
//   * script modified since approval — the approval covers content that no
//     longer exists, so what runs is not the approved script.
// The allowlist records the approved script MTIME, not a content hash, so the
// mtime comparison is the strongest statement Hermes itself can make; content
// drift cannot be proven from the allowlist alone.

const ROW = /^\s*-\s+(.+?)\s+matcher='([^']*)'\s+\(timeout=(\d+)s,\s*(.+?)\)\s*$/;
const APPROVED = /^\s*approved_at:\s*(\S+)\s*$/;
const DRIFT = /script modified since approval\s*\(was\s+(\S+?),\s*now\s+(\S+?)\)/;

// Parse the `hermes hooks list` output into one record per configured hook.
export function parseHookList(text) {
  const rows = [];
  let current = null;
  for (const line of String(text ?? '').split(/\r?\n/)) {
    const m = line.match(ROW);
    if (m) {
      const status = /not\s*allowlisted/i.test(m[4])
        ? 'not-allowlisted'
        : /allowlisted|allowed/i.test(m[4]) ? 'allowed' : 'unknown';
      current = {
        command: m[1].trim(),
        matcher: m[2],
        timeout: Number(m[3]),
        status,
        stale: false,
        approvedAt: null,
        mtimeAtApproval: null,
        mtimeNow: null,
      };
      rows.push(current);
      continue;
    }
    if (!current) continue;
    const approved = line.match(APPROVED);
    if (approved) { current.approvedAt = approved[1]; continue; }
    const drift = line.match(DRIFT);
    if (drift) {
      current.stale = true;
      current.mtimeAtApproval = drift[1];
      current.mtimeNow = drift[2];
    }
  }
  return rows;
}

// Consent failures that must block readiness. An empty list means every
// configured hook is allowlisted and its script is unchanged since approval.
export function consentProblems(rows) {
  if (!Array.isArray(rows) || rows.length === 0) {
    return ['no hook rows parsed - consent state unknown'];
  }
  const problems = [];
  for (const r of rows) {
    const label = hookLabel(r.command);
    if (r.status !== 'allowed') problems.push(`${label}=${r.status}`);
    else if (r.stale) problems.push(`${label}=STALE (script modified since approval)`);
  }
  return problems;
}

export function hookLabel(command) {
  const parts = String(command).split(/[\\/]/);
  return parts[parts.length - 1] || String(command);
}

// Hermes compiles the matcher as a regex and matches the tool name with
// fullmatch; a matcher that fails to compile degrades to literal equality.
export function matcherMatchesTool(matcher, toolName) {
  if (!matcher) return true;
  if (toolName === null || toolName === undefined) return false;
  try {
    // Hermes uses re.fullmatch: the pattern must span the WHOLE tool name.
    // RegExp.prototype.fullmatch is not available on every Node build, so the
    // same rule is applied explicitly: the match starts at 0 and ends at the
    // end of the string.
    const m = new RegExp(matcher).exec(String(toolName));
    return m !== null && m.index === 0 && m[0].length === String(toolName).length;
  } catch {
    return toolName === matcher;
  }
}
