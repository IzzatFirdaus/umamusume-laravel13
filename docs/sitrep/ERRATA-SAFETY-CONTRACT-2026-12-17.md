# Errata — Safety Contract (2026-12-17)

Owner directive: `TrainerDesk-v3.0.0-Qoder-Forge-Batch-02-v2.md` (17 Dec 2026). This file records
dated corrections to previously recorded safety-contract evidence. It does not change any
acceptance verdict by itself; remediation is applied on branch
`forge/v3.0.0-qualification-02`.

Dated erratum — 2026-12-17 — **O-3 amended B1 case 8.** Owner decision O-3 amends the B1 case-8
criterion and supersedes the positive-expectation row in `project-status.md` (§4.2, line 470:
"Markerless operator, both valid signals and supported interactive condition → Positive decision
on simulation only; report unavailable if host cannot exercise"). That positive row is no longer
the criterion. Canonical destructive maintenance is refused for all five registered commands
(`migrate:fresh`, `migrate:refresh`, `migrate:reset`, `migrate:rollback`, `db:wipe`) for every role
and shell, including a markerless interactive process that carries both former signals
(`UMA_ALLOW_CANONICAL_DESTRUCTIVE=true` and `UMA_OPERATOR_ACKNOWLEDGED=yes`). No override or bypass
is honoured, and no interactive-terminal positive condition exists for credit.

Dated erratum — 2026-12-17 — **positive controls are B1-4 and B1-6 only.** The distinct positive
controls are B1-4 (correct isolated role with matching expected/resolved disposable scratch A) and
B1-6 (markerless non-isolated Trainer ordinary use against the simulated canonical). They are
distinct controls; neither is a substitute for the B1 case-8 decision. Case 8 is now a refusal
case, not a positive case.

Dated erratum — 2026-12-17 — **Check #8 Decision 5 scope.** The Check #8 Decision 5 closes only the
historical evidence-recovery question. It does not award any B1 credit. It is distinct from
Decision 4 and from B1 case 8, and it does not close the canonical-database incident itself.

Dated erratum — 2026-12-17 — **pre-flight latency thresholds.** Historical measured pre-flight
latency was 3417 ms. The qualification ceiling is 500 ms and the legacy `tools/gate-preflight.php`
threshold is 2000 ms (contended). The legacy tool reads the development database; it is subordinate
to the AGENTS 2026-12-10 erratum. `tools/gates.sh --fast` does not call the pre-flight tool (it
only omits the PHP suite). `tools/preflight-qualification.php` (B02-08) is the qualification
pre-flight: it targets only an explicit synthetic fixture, opens read-only, never writes, and
documents exit codes 0/1/2/3/4. Its technical timing classification (qualified <= 500 ms,
unqualified, contended >= 2000 ms, invalid) is reported separately from the overall qualification
disposition, which requires a witness (`--witness`), verified comparability
(`--comparability=verified`, default unsupported), unchanged fixture identity (sha256 + stat before
and after), a complete sample set, a schema check on `training_runs(id)`, and an optional
`--expected-sha256` provenance match. Without those prerequisites the overall disposition is
blocked/unqualified even when timing is within the ceiling.

Dated erratum — 2026-12-17 — **O-6c and master.** The verified zero-advisory trial lock
(SHA-256 `6f43de8aa1026667ef14c95539a4933d889e3a635380bcfa8191278305d11a5c`) reached `master`
through merge `3746916f` as Batch 01 material. That merge is not protected O-6c adoption. The
zero-advisory result belongs to the historical isolated dependency trial (trial lock `6f43de8a`,
2026-12-16 no-install trial); it is not a candidate-specific result. A fresh candidate-specific
audit remains outstanding and has not been performed. No fresh platform, install, Pest, build, or
packaged evidence exists yet for the trial lock.

Dated erratum — 2026-12-17 — **positive-operator wording superseded.** Positive-operator wording in
source comments, configuration comments, test titles, and prior records is superseded by O-3.
Remediation is applied on branch `forge/v3.0.0-qualification-02`: `allowsCanonicalDestructive()`
and `isOperatorAuthorised()` always deny; the `allow_canonical_destructive` config key is removed;
the former interactive-shell helper is removed; refusal messages offer no override.

Dated erratum — 2026-12-17 — **B1 case 8 markerless interactive simulation (owner correction).**
Markerless interactive simulation both formerly valid signals. Refuse all five registered canonical
destructive commands. If the supported interactive condition cannot be exercised, record the
case as unavailable and unaccepted. The refusal assertions cover all five registered commands; the interactive-positive
condition is not exercised and the case is recorded as unavailable and unaccepted, not as a
positive decision.

Dated erratum — 2026-12-17 — **Model B Windows realpath defect (correction cycle).** The Model B
boundary harness (`tests/Support/ModelBBoundary.php`) compared a raw `realpath()` result against a
forward-slash path, which fails on Windows where `realpath()` returns backslash separators. Fixed
in the corrective commit(s) on `forge/v3.0.0-qualification-02`: both sides are normalised with
`normalize()` before comparison, the newly created boundary root is removed on a failed check, and
an unresolvable fixture path now fails closed. The pre-flight tool's realpath comparisons were
audited for the same defect and normalised on both sides as well.

## Proposed shared-register patch (not applied)

Not applied by this batch. Proposed wording for `project-status.md` §4.2 and the roadmap register:

- §4.2 case 8 row → "Markerless interactive simulation both formerly valid signals. Refuse all
  five registered canonical destructive commands. If the supported interactive condition cannot be
  exercised, record the case as unavailable and unaccepted. Interactive escape hatch retired under Decision 4 / O-3
  (2026-12-17)."
- §4.2 note → "B1-4 and B1-6 are distinct positive controls and are not substitutes for case 8;
  case 8 is a refusal case."
- §4.3 Check #8 row → keep incident OPEN; note "Decision 5 closes only historical evidence
  recovery; no B1 credit."
- Roadmap B1 row → note O-3 amendment applied on `forge/v3.0.0-qualification-02`; trial lock
  reached `master` via merge `3746916f`, not protected O-6c adoption.
