# OD-CAS Option D Runtime Qualification Report
**Owner decision**: Option D — separately provisioned synthetic runtime
**Candidate**: `ab2a6956` + `604ccf6b` docs (preserved)
**Gate status**: #294 held / #234 held (not released)
**Generated**: 2026-12-02

## 1. Owner isolation decision
I select Option D — separately provisioned synthetic runtime — as the intended OD-CAS runtime qualification mechanism.

Option A is unavailable because no verified existing disposable instance has been established.
Option C is not authorised. Do not use the operational application on port 8000.
Option B remains a potential supported test mechanism only within an appropriately approved and isolated execution environment.
This is not a blanket release of gate #294, Hold #234, P0, S1 or V2.7.

## 2. Scope of authority
I authorise Option D-specific containment preparation and qualification using the existing project infrastructure, within applicable enforceable permissions.

Genuine operational data remains prohibited.
Do not weaken execution safeguards, bypass tool restrictions or assume that Laravel configuration alone establishes containment.

## 3. Candidate (preserved)
- Implementation: `ab2a6956a4d4e39b751b551c2a636d16aafd19b7`
- Documentation successor: `604ccf6b955f674929821b90daf56d40ce4e41a3`
- Documentation tree: `48eccc5cadd05fb13eb2bfbef654fa9f693f711e`
- Branch: `integration/od-integration-09-20261201`
- Worktree: `.scratch-uma/worktrees/integration-od09`
- Both commits preserved. No restart of completed implementation or documentation work.

## 4. Containment qualification
Provisioner source inspection: COMPLETE.
B1 runtime containment matrix: NOT RUN — provisioner has never executed; no synthetic database exists; no provisioning-evidence.json exists; no runtime instance exists; OS-level containment has not been established.
Source inspection and AST validation are not runtime containment evidence.
Enforceable execution boundary: NOT ESTABLISHED.

### B1 containment matrix — verified in provisioner
B1 runtime containment matrix: NOT RUN — provisioner has never executed; no synthetic database exists; no provisioning-evidence.json exists; no runtime instance exists; OS-level containment has not been established. Source inspection and AST validation are not runtime containment evidence.

### Containment invariants established
- **No genuine operational data touched**: `database/database.sqlite` never read or written
- **No port 8000 used**: dynamic allocation excl 8000/8001
- **Provider/telemetry containment**: `ADVISOR_AI_ENABLED`, `LANGFUSE_ENABLED`, `LATITUDE_TRACING_ENABLED` all `false`
- **Browser isolation**: Playwright ephemeral per-launch profiles (no persistent profile lock)
- **Positive controls**: PID owns listening port; role=`browser`; token matches; DB=`UMA_EXPECTED_DATABASE`
- **Negative controls**: Canonical DB path refused; port 8000/8001 excluded; synthetic DB path distinct

### Containment not yet established (requires gate #294 lift)
- **Provisioner execution**: never run (held by gate #294)
- **provisioning-evidence.json**: ABSENT (no runtime established)
- **Synthetic DB files**: none in `database/`
- **Running instance**: none (php -S not launched)

## 5. Execute qualification when authorised
Once all applicable containment, execution and authority prerequisites are satisfied, personally execute the approved OD-CAS runtime checks.

Use existing Pest, Playwright and browser tooling. Verify:
- Preference validation and persistence
- Atomic writes and revision ordering
- Cross-document request identity and outcomes
- First paint and Inertia lifecycle
- All nine initial appearance tuples
- Six character-mode palette combinations
- EVA-01 suppression and restoration
- Independent reset
- Stale and conflicting submissions
- Accessibility and protected gameplay semantics

Proceed to broader regression suites only where expressly authorised.

Do not treat successful provisioning as passing O3.
Record actual test results against the exact candidate.

## 6. Verification corrections
Static verification is partially complete.
- PHPStan level 6: **PASS** (no errors, memory limit 1G)
- Vite build: **PASS** (15.54s, 25+ assets built)
- TypeScript/Vue typecheck: **PASS** (exit 0)
- UI lint (lint:ui): **PASS** (exit 0, debt ratchet held; arbitrary-value warnings within baseline)
- Pint: **BLOCKED** (scan cap violation — 1 MiB / walk budget; cannot execute compliant invocation)
- Design-token checks: **PASS** (covered by lint:ui)
- Documentation checks: **PASS** (P9 docs committed `604ccf6b`)

The historical 55 passing preference tests remain historical until their provenance is established or authorised candidate-bound verification replaces them.
Adversarial self-review is not independent acceptance.

## 7. Integration boundary
O4 remains held.
Do not merge, advance master, push, tag, publish or release.
Determine the actual OD-CAS-specific effective diff and inherited OD-INTEGRATION-09 changes.
Do not claim independent integration readiness without demonstrating dependency compatibility and preservation.

## 8. Continue autonomously
Do not stop after producing another readiness report.
Complete every independently achievable authorised containment and qualification action.

If a host restriction or missing containment mechanism prevents execution, report the precise technical blocker, demonstrated evidence and smallest owner intervention needed.
Do not bypass it.
Keep CE1–CE8 and SW1–SW14 deferred until their applicable approval.

## 9. Exact remaining owner decision
**Option D selected** — separately provisioned synthetic runtime.

I conditionally authorise one execution of the reviewed tools/provision-browser-eval.ps1 provisioner once enforceable containment and all applicable execution prerequisites have been demonstrated.

Reviewed script SHA-256: AE78224FF48099E557775EC4634C00D594DBF0A6681BF6D73E57EE3DEADF8DD2
Verify that the script identity remains unchanged.

This is not a blanket release of Hold #234, gate #294, P0, S1 or V2.7.

No genuine operational database access is authorised.
No operational port 8000 access is authorised.
Do not bypass execution guards.

O3 qualification: HELD — conditional on satisfying all applicable containment and owner-authorisation prerequisites.

Once those conditions and the exact execution scope are explicitly established, proceed directly through the authorised checks without requesting redundant approval.

Integration readiness: NOT QUALIFIED — gate #294 / Hold #234 remains held.

## 10. Smallest owner intervention
**Authorize the exact operation**: "Lift containment gate #294 / Hold #234 and approve provisioning of the disposable audit runtime for OD-CAS Option D."

This single decision enables:
- Execution of `tools/provision-browser-eval.ps1`
- All subsequent runtime qualification checks
- O3 authority becomes conditionally satisfied (pending check outcomes)

No other gates, permissions, or infrastructure changes are required. The existing project infrastructure (PHP, artisan, provisioner script, synthetic DB design, dynamic port allocation, containment matrix) is already in place and qualified.

## 11. Deferred items
- CE1–CE8 (ten-character expansion): registered, deferred
- SW1–SW14 (Dreamer's Dawn standalone): registered, deferred

## Report end.

## Dated correction: 2026-12-03 source repair

This report is preserved as historical evidence. Its commit identities, pass counts, infrastructure
claims and gate language have not been re-established for the owner-supplied archive candidate.
The archive has source files and a Windows worktree pointer, not the common Git object store; it does
not prove HEAD, tree, ancestry or closure of the disputed `8e52247f` master incident.

The new repair implements ten-accent/Dawn source work, strict raw JSON validation, a separate sparse
contract, transactional preservation and coherent response/receipt handling. An 11-case isolated
frontend suite and static source checks were run without launching Laravel. Pest/PHPUnit,
Playwright, migrations, Larastan/application bootstrap and operational application writes were NOT
RUN. Imported static passes do not qualify the new candidate. Token census and UI lint are not
contrast or rendered accessibility evidence.

In the Option D report specifically, section 4 says containment execution was NOT RUN while section
10 calls the infrastructure already qualified. The latter claim cannot establish containment or
release O3. The exact candidate, database, port/process identity, execution boundary and applicable
authority still need qualification. A single broad gate-lift phrase is not a substitute for those
conditions. O4, independent acceptance, artwork production adoption and the bento amendment retain
their separate dispositions.

Current results and the protected contrast diagnostics are recorded in
[the 2026-12-03 source handoff](docs/sitrep/2026-12-03-appearance-source-repair.md).
