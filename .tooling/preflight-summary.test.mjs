// Regression tests for the preflight success contract (S7.8).
// Run: node --test .tooling/preflight-summary.test.mjs
// The defect: a skipped live check recorded ok=true, so JSON ok and the exit
// code were success while readiness was UNVERIFIED.
import assert from 'node:assert/strict';
import { test } from 'node:test';
import { spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { summarize } from './preflight-summary.mjs';

const row = (name, ok, extra = {}) => ({ name, ok, skipped: false, detail: '', kind: 'operational-readiness', ...extra });

test('positive: every live check ran and passed -> READY, ok, exit 0', () => {
  const s = summarize([row('cli', true), row('toolset', true)]);
  assert.equal(s.readiness, 'READY');
  assert.equal(s.ok, true);
  assert.equal(s.exitCode, 0);
  assert.deepEqual(s.skippedLive, []);
  assert.deepEqual(s.blockers, []);
});

test('negative: a skipped live check -> UNVERIFIED, not ok, exit 1', () => {
  const s = summarize([row('cli', true), row('toolset', false, { skipped: true, detail: 'hermes absent from PATH: live check not run' })]);
  assert.equal(s.readiness, 'UNVERIFIED');
  assert.equal(s.ok, false);
  assert.equal(s.exitCode, 1);
  assert.deepEqual(s.skippedLive, ['toolset']);
  assert.deepEqual(s.blockers, []);
});

test('negative: a failed live check -> BLOCKED, not ok, exit 1', () => {
  const s = summarize([row('consent', false, { detail: 'hook consent not effective' })]);
  assert.equal(s.readiness, 'BLOCKED');
  assert.equal(s.ok, false);
  assert.equal(s.exitCode, 1);
  assert.equal(s.blockers.length, 1);
});

// R1: a skipped CONFIG-HEALTH row is not a pass. Before the fix it was in
// neither list, so the report said READY with ok true and exit 0.
test('R1: a skipped config-health row -> UNVERIFIED, not ok, exit 1', () => {
  const s = summarize([
    row('cli', true),
    row('future config check', false, { skipped: true, kind: 'config-health', detail: 'not run' }),
  ]);
  assert.equal(s.readiness, 'UNVERIFIED');
  assert.equal(s.ok, false);
  assert.equal(s.exitCode, 1);
  assert.deepEqual(s.skippedLive, ['future config check']);
});

// R2: an empty row set verified nothing, so it cannot be READY.
test('R2: empty results -> UNVERIFIED, not ok, exit 1', () => {
  const s = summarize([]);
  assert.equal(s.readiness, 'UNVERIFIED');
  assert.equal(s.ok, false);
  assert.equal(s.exitCode, 1);
});

// R2: rows of other kinds only - still zero readiness rows.
test('R2: no operational-readiness rows -> UNVERIFIED, not ok, exit 1', () => {
  const s = summarize([row('config', true, { kind: 'config-health' })]);
  assert.equal(s.readiness, 'UNVERIFIED');
  assert.equal(s.ok, false);
  assert.equal(s.exitCode, 1);
});

// R4: a readiness row that is skipped but whose ok is not literally false must
// still be a skip. Before the fix it matched no predicate and reached READY.
test('R4: skipped readiness row with ok undefined -> UNVERIFIED, not ok, exit 1', () => {
  const s = summarize([row('probe', true), { name: 'future', skipped: true, detail: 'not run', kind: 'operational-readiness' }]);
  assert.equal(s.readiness, 'UNVERIFIED');
  assert.equal(s.ok, false);
  assert.equal(s.exitCode, 1);
  assert.deepEqual(s.skippedLive, ['future']);
});

// R5: a skipped row that also carries ok true is still a skip, not a pass.
test('R5: skipped row with ok true -> UNVERIFIED, not ok, exit 1', () => {
  const s = summarize([row('probe', true), row('toolset', true, { skipped: true, detail: 'not run' })]);
  assert.equal(s.readiness, 'UNVERIFIED');
  assert.equal(s.ok, false);
  assert.equal(s.exitCode, 1);
  assert.deepEqual(s.skippedLive, ['toolset']);
});

test('integration: hermes absent from PATH -> the process exits non-zero', () => {
  const script = fileURLToPath(new URL('./hooks-preflight.mjs', import.meta.url));
  const path = String(process.env.PATH).split(';').filter((p) => !/hermes/i.test(p)).join(';');
  const r = spawnSync(process.execPath, [script, '--json'], { encoding: 'utf8', maxBuffer: 1e8, env: { ...process.env, PATH: path } });
  const j = JSON.parse(r.stdout);
  assert.equal(j.ok, false);
  assert.equal(j.operational_readiness.status, 'UNVERIFIED');
  assert.ok(j.operational_readiness.skipped_live_checks.length > 0);
  assert.equal(r.status, 1);
});
