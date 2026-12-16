# Independent synthetic replay — V5 Prompt 36

**Verdict.** The four published workflows reproduced exactly on 68084cadcb1fe98df62aa80160fd9d562dc25626. This was an independent nonauthoring replay using the published harness. It establishes the sampled frontend behavior only. It does not constitute release acceptance.

## Identity and isolation

A private 0700 Git archive of the candidate differs from parent 59ddbd820819bd16a300d961f48c2ba082d482ea only in audit and sitrep documents. No shared checkout changes. Copied only node_modules and Laravel pagination views from the matching next scratch source. package.json, package-lock.json, and composer.lock compared equal. All 172 installed package records matched the root lock on version, resolved location and integrity metadata, and the corresponding installed package versions matched. No required package missing. This checks metadata, not every dependency byte. Laravel v13.44.1 is locked to 8a8c4a84852869e13190d89f9da873cd9a70f14c. Copied view bytes matched their source.

Linux, Node 24.22.3, npm 11.19.1, Vite 7.3.7, Chromium 156.0.8078.79, Playwright 1.63.0 and axe-core 4.13.0. Executables were accessible with mode 0755. Sanitized environment with private HOME and TMPDIR, offline npm, CHROMIUM=/usr/bin/chromium. Initial npm version lookup exited 1 when both config paths were /dev/null. Separate empty config paths fixed the lookup before building. No installs or lifecycle hooks beyond the published Vite build. Synthetic routes intercepted 127.0.0.1:4179 and blocked unexpected requests and sockets (tools/frontend-lab.mjs 617–648). No application server, PHP, database, live data, secrets or external service used.

## Execution and results

From the archive root, the following preconditions all exited 0 in sequence.

```sh
(cd docs/audits/2026-12-16-continuation/retry && sha256sum -c SHA256SUMS)
npm run build
echo 'ffecb491ab774fcde5a05e3c3ae80adcd5cd1a377850c3edb3e1e5b1759fbbf8  public/build/manifest.json' | sha256sum -c -
```

Six receipt files passed. All 129 production paths and SHA-256 hashes matched build.json before Chromium launched. Each row covers a 390×900 dark frame and 1440×900 light frame.

| Command | Exit | Passing checks | Asset responses |
|---|---:|---:|---:|
| node tools/frontend-lab.mjs --workflow queue --axe | 0 | 28 | 21 |
| node tools/frontend-lab.mjs --workflow reopen --axe | 0 | 8 | 39 |
| node tools/frontend-lab.mjs --workflow create-direct --axe | 0 | 20 | 39 |
| node tools/frontend-lab.mjs --workflow file-remap --axe | 0 | 20 | 45 |

Eight initial mounts on four frontend targets. All 76 checks passed. Each per-frame record matched the published command, frame, browser, manifest, state, checks, issues, errors, loaded path list and axe results. Every recorded browser response hash matched both rebuilt bytes and build.json (144 frame/path records, 29 distinct paths). Zero reported issues, errors, or axe violations. All eight axe scans marked color-contrast incomplete. Axe runs before interaction (tools/frontend-lab.mjs 1021–1035, 1150–1151). No post-interaction accessibility or contrast clearance follows.

## Claims and limits for this candidate

- Q1, supported in simulation (tools/frontend-review.mjs 61–118). Changing to a page with the same number of rows cleared selection. Repeated refusals retained the new selection and focused the corresponding alert. Three attempts each sent a single rejection for ID 26. A contradictory success flash with that ID still visible produced a focused uncertainty alert and suppressed the flash.
- R1, supported in simulation (tools/frontend-review.mjs 176–200). Reopen sent one request per attempt for candidate 7. The initial refusal focused its alert. The retry returned a visible seventh row without a warning. The row check alone is positional.
- C1, supported in simulation (tools/frontend-run-input.mjs 160–166, 189–209). Refusal retained the long note, and focus reached an alert or invalid element. Correction sent trainee 7 and card 71, and the fixture returned consistent visible state.
- I1, supported in simulation (tools/frontend-run-input.mjs 96–136). Row edits retained mapping, header changes reset it, and quoted and merged headings produced the expected column counts. The preview and commit each received the chosen mapping once and commit preserved the pasted CRLF CSV. No focus assertion on this path.

### Material evidence boundaries

- Q2, missing evidence. tools/frontend-review.mjs 89–118 and 176–200 simulate responses. A concurrently resolved ID submitted in a multi-ID batch could yield a partial change even if a fixture reports the expected count. The sample sends one ID and cannot establish eligibility, transaction rollback or competing verdict handling. A seventh row containing a different candidate would satisfy the positional check alone. Verify stable returned IDs and exact counts, and test a competing verdict plus a second-write failure with authorized isolated backend fixtures before asserting persistence.
- C2, missing evidence. resources/js/pages/Runs/Create.vue 166–180 compares a card title and returned fields. Another new run with matching fields and an identically titled card could look consistent. The submitted ID is verified but canonical persisted identity remains unproved. A server-bound creation receipt carrying run and card IDs would permit stronger reconciliation. Requires backend contract review.
- I2, missing evidence. tools/frontend-run-input.mjs 96–136 stubs parsing and returns early after the commit payload assertion. A backend that ignored the mapping or failed after one row could still pass this sample. Verify server parsing, committed rows and rollback against an authorized isolated backend fixture. No integrated execution was authorized here.

No confirmed sample failure. Windows behavior and general accessibility remain outside this replay. No extended workflows ran. Compact evidence is in evidence/replay.jsonl, evidence/assets.json, evidence/commands, evidence/checksums and the accompanying hash records.
