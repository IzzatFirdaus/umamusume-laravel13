// Exit/success contract for the preflight report, split out so it is testable.
// A skipped live check is NOT a pass: a check that could not run is recorded as
// ok:false with skipped:true, so `ok` and the exit code mean success strictly:
// true/0 only when readiness is READY, never while it is UNVERIFIED or BLOCKED.
export function summarize(results) {
  const failed = results.filter((r) => !r.ok && !r.skipped);
  const ready = results.filter((r) => r.kind === 'operational-readiness');
  const blockers = ready.filter((r) => !r.ok && !r.skipped).map((r) => r.name + ': ' + r.detail);
  // R1/R4/R5: a skip is counted whatever its kind and whatever its `ok` value.
  // A skipped row is unverified work, so it must never fall between `failed` and
  // `skippedLive` - matching on r.skipped alone is the widest correct predicate.
  const skipped = results.filter((r) => r.skipped);
  const skippedLive = skipped.map((r) => r.name);
  // R2: zero readiness rows is not success either - nothing was verified.
  if (ready.length === 0) skippedLive.push('(no operational-readiness checks ran)');
  const readiness = blockers.length ? 'BLOCKED' : (skippedLive.length ? 'UNVERIFIED' : 'READY');
  const ok = failed.length === 0 && readiness === 'READY';
  return { ok, readiness, blockers, skippedLive, exitCode: ok ? 0 : 1 };
}
