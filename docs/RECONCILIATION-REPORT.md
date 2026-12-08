# TrainerDesk independent deliverable reconciliation

**Date:** 28 November 2026, Malaysia time  
**Review base:** local master `efc08ec39cd1ad347829e6403f7711af1dccb59f`  
**Disposition:** Hold #234 active. Task #12 CONDITIONAL. Messages #42 and #49 REJECTED. Canonical database incident OPEN. Release NOT QUALIFIED.

## Deliverables and review status

| Class | Exact proposal | Disposition |
|---|---|---|
| Documentation, Research and UX | [01-docs-research-ux.patch](01-docs-research-ux.patch), four existing Markdown files | Ready for Docs review and controlled Fullstack incorporation after the owner authorises the exact integration target. No runtime dependency. |
| Windows build tooling | [02-nativephp-environment.patch](02-nativephp-environment.patch), `tools/check-electron-env.php` and `.github/workflows/nativephp-windows.yml` | Independently reviewable. Uses the #285 intent with the correction applied where the processes are actually launched. Guard/process controls are separate from installation and packaged acceptance. |
| Browser provisioning | #283/#285 `.env.browser-eval` and `tools/provision-browser-eval.ps1` | **Blocked.** Preserve the delivery as evidence. Source needs correction, and #294 holds all provisioning execution and rendered acceptance. |
| Backend/Frontend/Advisor | Frozen Backend `61b1eb9f`, Frontend `b1eedd38`, Fullstack `5e3ad493` and integration successor `157af544` | No patch from these layers. Backend owns R1–R5; Fullstack owns the next exact successor. Exclude `5b9c5837` and preserve stash `84d3a3eb`. |

[Repository evidence](repository-evidence.json) records full commit/tree/parent IDs, earlier incident path deltas, nine worktree inventories, staged path lists, ancestry, equivalent-patch comparisons, and divergence. [Source identities](source-identities.json) records exact worktree byte sizes, raw Git blob IDs, SHA-256 hashes and committed blobs separately. [Patch verification](patch-verification.json) records patch hashes, exact resulting tree IDs and changed paths from independent application to fresh private indexes. These private trees were prepared in the scratch object store. They are review artifacts, and the shared Git object store, indexes and refs were kept out of the operation.

## 1. Verified repository and ownership

| Role/ref | Local | Published GitHub |
|---|---|---|
| master | `efc08ec3` (tree `29b15a41`), 16 ahead / 0 behind | `fd9f3e2e` |
| Docs | `8b42eb96` | `8b42eb96` |
| Backend | `61b1eb9f`, tree `9cf0a546`, parent `ad52b861` | `3f720e04` |
| Frontend | `b1eedd38` | `3e154920` |
| Fullstack | `5e3ad493` | `1d85c86c` |
| Integration successor | `157af544`, tree `02add5dc`, parent `71ab905d` | Local evidence only |

GitHub branch identities were retrieved independently of local tracking refs. [Published master](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/fd9f3e2ef0f67158a09109e1e8143de21f39a462) · [Published Docs](https://github.com/IzzatFirdaus/umamusume-laravel13/commit/8b42eb966468d32567e4e5f818a32ba84818a5cb)

The main checkout has dirty Infra tooling, Hermes tooling, status and untracked Advisor/research/Docs work. It was inspected as a mixed working copy. Backend and `integ2` both have later uncommitted guard/launcher edits. Docs has issue-register and status edits and an untracked corrected reconciliation artifact. Frontend and Fullstack retain dirty status records; `integ-tmp` retains a staged isolation test. The full inventory includes the detached `accept-157af544`, `docs-delivery8` and `verify-master` identities and paths. An uncommitted difference supplies no delivery SHA.

Hold #234 describes a dangerous earlier pre-integration index. The current index state is recorded independently in the JSON; a changed index observation does not lift the hold. Preserve all eight sessions and four assigned implementation worktrees, existing dirty and untracked work, stash `84d3a3eb`, both `turn_entries` indices and incident evidence. No new worktree, preview or permanent session was created.

**Ancestry conflict:** `git merge-base --is-ancestor 5b9c5837 61b1eb9f` returns 0. The same check returns 1 for local master and `157af544`. The exclusion in the earlier advancement proposal does not hold for the Backend checkpoint’s ancestry. Preserve that ref and bind the independently accepted containment file delta by exact blob on a clean approved parent. A branch merge or wholesale promotion would import disputed ancestry. This pass created no such merge.

## 2. Docs, evidence packaging and source ownership

- Published Docs `8b42eb96` has one unique published commit beyond GitHub master. Local `9f2709a4` already integrated most of that delivery via scoped content. The two branch trees differ across application, tests and tooling, so a branch replacement or wholesale incoming tree would regress real code. The verification manifest fixes an exact path allowlist.
- Earlier `67e7d947` / `23581aa2` and `57faa9de` / `b9a714f2` are historical, separate from the DB incident. The recorded first-parent deltas and restoration comparison show the effective-tree risk. Review the staged path list against local master again at integration. No application source, config, tests, migrations, native sources or Hermes controls differ in either proposed tree.
- Docs #274 and #275 refer to successive untracked worktree artifacts. The later Docs artifact reports 51,258 bytes and `ae02d895…`; the primary copy reports 26,493 bytes and `73f59d4a…`. Verify using the exact identity manifest. The two files and receipts remain separate. Neither has a delivery commit, and the long artifact includes outdated intermediate findings. Use the scoped patch and ledger corrections below rather than publishing either draft wholesale.
- The issue index and dated issue body serve different purposes. Only one KI-170 body exists in the measured master and Docs copies. Reconcile the duplicate narrative and stale index without deleting the original filing or creating another issue identifier. KI-169 is implemented pending a current release gate. KI-170 and KI-172 landed locally via `cd3ea8a4`. KI-171 Scheduled semantics landed in `4e833892`. KI-173(a) has a local `7ae83247` correction, but validate exact subsequent Backend/Fullstack source and hygiene. KI-173(b/c) and KI-174 are candidate-specific Frontend work. KI-174's test alignment at `b1eedd38` is separate from the production deferred behavior and separate again from the retired Cockpit correction payload.
- Root `EXPERT-OPERATING-MODEL.md` is canonical; the untracked `docs/EXPERT-OPERATING-MODEL.md` is a shorter competing copy. The patch restores the recorded #159–160 eight-role authority in the root file and reconciles the old blanket push sentence with authorised Docs-branch publication. All eight assignments remain bounded, with Fullstack owning integration. Retain the competing file for its owner to reconcile.
- D-8 (Unity Cup calendar) and D-10 (per-round preseason recording) are accepted. ADR-0038 is accepted and keeps AI optional, read-only and off by default. ADR-0039 is accepted and keeps recorded roster and support deck separate. The generated ADR index already contains both. Older plan language claiming a dedicated D-8 team-races table, a D-10 TeamRaceController, missing index rows or a proposed ADR-0038 is stale. Use `docs/roadmap/DECISIONS-AND-DEPENDENCIES.md` and the ADRs. Preserve historical plan text and add a dated correction through Docs where necessary.

### Addendum for the Docs-owned status and advancement proposal

The main status contains older identities, a Hermes integration checkpoint and earlier acceptance language. The proposal still describes the Backend candidate as four unstaged files at `ad52b861`. Both affected files are active or untracked owner-managed drafts. Apply this scoped addendum through Docs, preserve the existing contents and do not synchronise unrelated temporary copies:

> Local master remains `efc08ec3`, published `fd9f3e2e`. Backend froze `61b1eb9f` / tree `9cf0a546` in #291–292. Coordinator #294 reverified its identity and recorded independent disposable evidence of 70 passed / 153 assertions, including hard-link and directory source refusals. Non-SQLite input still passed the guard. That evidence is not final containment acceptance. #293 rejection applies to `157af544` / `02add5dc`. Source and runtime acceptance are candidate-specific. Retain R1–R5 and the separate exact-successor gate. Frontend is `b1eedd38`, Dashboard delivery `5e3ad493` with local equivalent `d1d4457c`, Docs `8b42eb96`. Hold #234 controls operational work, and #294 holds both Infrastructure runtime and UX rendered work. D-8, D-10 and ADR-0038/0039 remain accepted. NativePHP and telemetry remain distribution and provider qualification gates respectively. No advance is authorised.

## 3. Research artifact decisions

| Receipt | Evidence and routing |
|---|---|
| #211, corrected canonical-room delivery | `PROVIDER-CAPABILITY-MATRIX.md`, 21,539 bytes, `ecc0c41b…`. #213 resolves the earlier room mismatch. Reference capability evidence only. |
| #238 | `PROVIDER-IMPLEMENTATION-CONTRACT-REVIEW-2026-11-27.md`, 16,167 bytes, `083bfee1…`. Preserve as historical analysis subject to #257–259. No adapter implementation is included. |
| #257–259 | `CLOUDFLARE-IDENTITY-AND-CONTRACT-RECHECK-2026-11-28.md`, 17,873 bytes, `4106f9ce…`. Clef is a native Cloudflare decision capability. Separate native decision request/response, explanation model/scheme and embedding envelope/preprocessing. F1–F6 go to Backend/Fullstack with mock-only evidence. Preserve disputed Advisor exclusion. |
| #279/#281 | One active path, superseding byte versions. #279 reported 3,952 bytes / `2d792a62…`. Current raw bytes are 9,236 / `032232b0…`, matching persisted #281 and the named hash receipt. The receipt's “#279-r1” label maps to message #281. An independently preserved 3,952-byte original was not established. The older receipt preserves its identity, not its bytes. |
| #217 Happy Meek | Source disagreement remains open. No unsupported JP/Global attribution and no reward promoted to rules or config. |
| #221 Trackblazer | `3ec0dee9` is already published; `17034f9f` classifier is in the actual model path. The B threshold is a project rule. Publisher threshold, precedence, and base/inherited applicability remain source-gated. |
| #223 Grand Concert | Global frames and official notice support text and structure already represented in the reference. S9–S18 remain gated in the decision packet. Numeric Hype, bonus levels, Technique details and other unmeasured mechanics stay unresolved. |

#281 corrects the example to 768→512; vector length checks skip cross-dimension rows. Equal dimensions establish no model/provider/preprocessing compatibility. Its containment aside calling hard-link acceptance safe conflicts with #293/#294 and is excluded from the patch. On the older candidate a hard-link stand-in was actually modified. This finding does not transfer to `61b1eb9f`, where Coordinator observed source refusal but residual destination and provenance controls remain open.

## 4. UX static and rendered evidence

- #268 evaluates `9ee3c5d4` and `5e3ad493`; #280 evaluates `b1eedd38`. Existing product/spec coverage carries Dashboard effective position, qualitative Energy, absence semantics, deferred Performance, Support Card fallback, chronology and accessibility. The scoped SITREP adds the evidenced candidate-specific dispositions without reopening specifications.
- KI-173(b/c) has titled absence states and corrected copy in the evaluated Frontend lineage. KI-174 has capability, deferred placeholder and rescue/retry. The #272 21/418 run used a two-file overlay on `71ab905d`, and Frontend's own reports bind to its delivery. Other exact trees need their own acceptance.
- Dashboard UX-CO-4 keeps logged count separate from effective career turn and treats a band as a recorded Energy reading. Support Card fallback is plain text when the URL is absent. IME handling and dialog dismissal have static evidence; D-8/D-10 and Task #8 still need rendered assertions on the integrated identity.
- Rendered qualification covers three themes × four viewport widths, keyboard, focus, overflow, contrast and Axe, candidate assets and authenticated synthetic server identity. Previous Advisor Settings claims remain withdrawn. Distinguish an existing HTTP 503 retry UI from visible provider fallback and working Settings. No browser was started.

## 5. Infrastructure delivery and tooling separation

Exact #285 raw hashes for the four delivered files are in the manifest. Historical #284 short IDs are Git blobs, while #285 hashes raw worktree bytes. The guard and provisioner at `efc08ec3` and `157af544` share the old committed blobs. `fe08ed8e` removes an earlier empty job override; #285 would reintroduce it and remove the variable in a separate PowerShell step. That step cannot unset the variable in a later plugin or installer process. An empty job-level override and a passing PHP guard do not prove true unsetting in Electron.

The prepared Windows patch keeps the previous job-override removal, clears the process variable before the plugin, clears and asserts absence in the installer step, and runs the guard in the same step before invoking `native:build`. The guard accepts unset and empty values and rejects a nonempty value in any of its three input sources. A failure in the guard prevents the installer invocation. The patch is scoped to two paths and requires Infrastructure and Fullstack review because it adjusts the exact #285 submission.

GitHub job details show [Build #45871111400](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/45871111400) passed fast gates but failed at the pre-build environment guard. Installer, plugin and artifact upload were skipped. [Acceptance #45871634008](https://github.com/IzzatFirdaus/umamusume-laravel13/actions/runs/45871634008) passed fast gates and skipped the packaged executable job. Neither qualifies Windows packaging.

**Keep the browser delivery out of integration.** The local environment file contains machine-specific database settings. The script resolves an absolute Windows path and sets env before child launch, but uses a fixed DB and port, can delete/recreate a shared path before an adequate ownership check, and writes shared scratch logs. `--no-reload` is a plausible inheritance correction. The current assertions compare parent environment strings, artisan-parent liveness and an unbound listener. HTTP `/up` does not prove the listening worker owns the database. A successful launch leaves the server running, and failure paths lack reliable child cleanup. File creation time does not establish frontend asset freshness. The current proof therefore does not justify #283's “resolved” label for integration.

Infrastructure should use the existing browser harness as the reference: exclusive session identity and an independently created scratch DB, nonoperational free/owned loopback port, checks before any open/delete, child PID/token/role/path digest and canonical flag from the actual HTTP process, fresh candidate assets, fail-closed identity mismatch and exact process-tree cleanup on success/failure. Do static review while held. No live browser, extra preview or DB subprocess is authorised in this pass.

## 6. Sequencing and owner decisions

1. Docs reviews the four-file documentation patch and adopts the addendum into its designated status and proposal workflow, preserving competing copies. Fullstack refreshes the patch-base check if ownership or master identity changes. This lane can be reviewed without the containment runtime gate.
2. Infrastructure reviews the two-file Windows patch. Fullstack verifies the changed paths and same-process child behavior. A separate packaging run and executable acceptance follow only once the applicable runtime and publication gates allow them.
3. Backend completes R1 full marker/provenance bindings, R2 atomic exclusive destination claim, R3 destination alias refusal, R4 non-SQLite content handling, and R5 nonzero failure exit with no sidecar publication on failure. Coordinator obtains independent candidate-bound acceptance. Fullstack assembles the exact successor from `71ab905d`, preserving Frontend/Dashboard changes and exclusions. Avoid claiming the dirty Backend or integration worktree equals the frozen ref.
4. Only after #294's containment dependency clears, rerun corrected provisioning, fresh-asset private rendered UX, and local gates. The existing advancement proposal governs; this report supplies scoped evidence rather than a new execution plan.
5. The owner still needs to decide how to obtain symlink verification under host policy, whether and when to rebuild operational `:8000`, and whether to authorise advance of local master to the exact verified final commit/tree. Any written stand-aside for R4 would require owner ratification. Master publication, hosted CI, provider activation, telemetry transmission, tags and release distribution require their respective separate authority. None was triggered.

## Verification limits

The report binds Git and byte evidence to the inspected snapshot. Historical Expert test counts remain attributed. This pass did not run Laravel, browser, containment, installer, hosted CI or release gates, and accessed no genuine, historical or disposable application database. The mailbox inspected is the separate coordination store. No shared refs, index, source, WorkBuddy configuration or runtime settings were changed.


## Measured identity details

- GitHub-side to local commit counts (remote-only/local-only) were master 0/16, Docs 0/0, Backend 5/43, Frontend 1/104 and Fullstack 0/95. Against local master, Docs has 16/1 unique commits, Backend 71/9, Frontend 15/14, Fullstack 10/1 and the integration successor 0/4 (master-only/candidate-only).
- Main `project-status.md` was 69,075 bytes, hash `c612ec34…`. The worktree parent and five established linked status copies checked against earlier reconciliation carry `dd11cb68…`. The four detached or successor verification checkouts in scope carry `c27ab42e…`. These are competing snapshots. This task supplied an addendum and did not replace them.
- The prior regression `23581aa2` changes 19 first-parent paths, including 12 in application/config/resources/routes/tests/tools/database. The restoration `b9a714f2` is byte-equivalent to `6e17dca0` over the reviewed protected path set. The later local incorporation `9f2709a4` changed seven documentation paths only. This is scoped source comparison evidence, and incident closure remains a separate decision.
- In the Backend chain, `5b9c5837` precedes `0e24e6bb`, `ad52b861` and `61b1eb9f`. The Backend-to-master tree comparison includes multiple Advisor provider paths and configuration changes. A candidate description or identical containment blob does not establish a clean ancestry.
- The four #285 SHA-256 claims match current raw files. The earlier guard/provisioner identities `690e0920…` and `1c583f65…` and environment identity `3a6fba92…` match raw Git object IDs for those same deliveries. The independently prepared NativePHP patch deliberately differs from the working delivery because it binds removal to the actual child process scope.


The final tooling patch uses same-step `Remove-Item Env:ELECTRON_RUN_AS_NODE`. An initial local probe did not establish true unsetting with the draft setter, so that draft was replaced before handoff. The final [guard verification](nativephp-guard-verification.json) records seven passing standalone PHP controls, both PowerShell run blocks parsing, and a passing inherited-value child-process unset probe. Neither run block performed packaging. The report passed the repository Markdown fence check. Exact path lists and patch hashes are in [patch verification](patch-verification.json).



## Subsequent Coordinator disposition #295

The persisted early-advancement proposal and `.scratch-uma/coordination/ELIGIBLE-EARLY-ADVANCEMENT-2026-11-28.md` were reviewed before handoff. The list's raw SHA-256 is `cc575d9520b6f291ff7a0d3f05706c4272f172efcc48f53013b7d81d436ec51c`. It authorises scoped preparation in the existing Expert workflow and leaves local-master advancement owner-gated.

- E1 and E2 go to Docs as designated writer. The tracked root operating-model patch is a canonical recommendation. Keep both untracked Hermes evidence files and the competing operating-model copy pending Docs' ownership and placement decision. No Hermes launcher or S1 control appears in either patch.
- E3 is eligible for independent tooling review. Static review distinguishes the two-path Windows correction from the portable provisioning rewrite required before the other two paths should be incorporated. The exact Infra delivery hashes also match the three dirty files in `integ2`. That checkout now shows seven modified paths, including containment, Advisor and Cockpit changes. Fullstack must consume frozen scoped inputs and exclude unrelated working-tree content.
- E4 deferred-test blobs are already present on the predecessor successor; do not replay a duplicate patch. #295 reports a separate current N/A hygiene failure (1 failed / 1 assertion). Keep Frontend-owned correction and rendered acceptance open. E5 Research and UX evidence travels through Docs; static acceptance remains distinct from runtime.

