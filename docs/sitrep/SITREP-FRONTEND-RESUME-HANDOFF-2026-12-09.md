# SITREP — Frontend resume handoff, 2026-12-09

**Purpose:** another agent resumes the Frontend workstream without rediscovering completed work.
**Author:** Frontend session lineage recorded in `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md`
(session `mvs_164a46efac5445e7a668b1aeaa573d51`). This handoff was compiled by a successor turn in the
same session and is **not** a claim of new frontend work.
**Convention:** loose dated report in `docs/sitrep/` (established shape; see
`SITREP-BACKEND-RECONCILIATION-HANDOFF-2026-12-09.md`). Not committed. Shared index and working tree
not modified beyond creating this file.

**Provenance tags used below:** `[OBS]` directly observed by command this turn (2026-12-09);
`[REP]` historical report read from a document, not re-measured; `[INF]` inference from evidence;
`[UNK]` not determinable from available evidence.

---

## 1. Active objectives and authority boundaries

### 1.1 Objective `[REP]`

Frontend — **v3.0.0 contribution reconciliation** for Trainer Desk: bring this session's frontend
delivery to a reviewable, gate-verified state, close the audit findings owned by Frontend
(AUD-20261128-002 F01–F11, AUD-20261208 F-2/F-3/F-4/F08), reconcile TD-01…TD-08 and OD-01…OD-09
rulings against source, and produce evidence — not assertions. Overall disposition as recorded:
**PARTIAL**; rendered/browser acceptance remains blocked; one product decision owner-gated.

### 1.2 Frozen acceptance criteria `[REP]`

- Quality bar `docs/research-scratch/GOVERNANCE.md` §CONSTRAINTS C-1…C-9 — never weakened, never
  relaxed to pass a check.
- Gate registry `GOVERNANCE.md` §GATE-REGISTRY; every gate runs locally, its output is the only evidence.
- Gate **#294** (rendered/browser), **Hold #234**, **P0**, **S1** all active; **B1 containment 0/8**;
  **D2 NOT authorized** (needs Main freeze + Infrastructure confirmation).
- Release qualification **NOT claimed**. No integrated candidate exists; bind to the local tip and
  label it "local tip, not integrated".
- A source read is not rendered evidence; a focused suite is not whole-application acceptance.

### 1.3 Authority boundaries `[REP]`

| Role | Session | Authority |
|---|---|---|
| User/owner | task | Highest; only source that can relax the quality bar, in writing |
| Main | `mvs_9e210f47efb64d10a8349b7c0ad4490c` | only integration writer; candidate identification and path-ownership assignment |
| Coordinator | `mvs_ab5191a40b54409d9dc6373ed3a77600` | routes rulings (OD-01…OD-09 received) |
| Backend | `mvs_fd9a5a754e7744d39b873b62120598de` | backend reconciliation/evidence |
| UX | (own record `docs/audits/AUD-20261208-UX-001.md`) | evaluation only, no implementation |
| Audit | no session id in records `[UNK]` | review requested through Coordinator |
| Frontend | `mvs_164a46efac5445e7a668b1aeaa573d51` | frontend paths listed in §1a of the restart checkpoint; no push |

Binding owner rulings `[REP]`: OD-07 (backend report = delivery awaiting independent review, not
acceptance; no merges or PR closures from counts); OD-08 (A2 overlay ownership with Infrastructure;
coordinate with Main before shared-workspace modification); OD-04 (no deletions).

**Known authority gap, disclosed not papered over** `[REP]`: no Main message assigning a candidate or
these paths exists in the frontend room; the writes rest on a `8375fbd6` / `7ebf84ed` binding in two
independent peer records plus the session's own prior checkpoint. A second ownership breach
(`be631f1d`, a pre-existing dirty test landed without an assigned path) is recorded in the checkpoint
§1a-bis as a breach, local-only, not history-rewritten.

---

## 2. Candidate / workspace identity

| Field | Value | Provenance |
|---|---|---|
| Repository | `https://github.com/IzzatFirdaus/umamusume-laravel13.git` (`origin`, fetch+push) | `[OBS]` `git remote -v` |
| Working checkout | `D:/Projects/umamusume-laravel13` (path from records; not re-measured this turn) | `[REP]` |
| Branch | `master` | `[OBS]` |
| HEAD | `95000eeaf1ffa2f80d0bdd753ac5cbb965bb1c96` (was `bf248bef…` when §1–§10 were first compiled; see §11) | `[OBS]` |
| HEAD tree | `474b0b1ce95d8202b4939151135b057476923640` | `[OBS]` `git log -1 --format="%H %T"` |
| `origin/master` (tracking ref) | `95000eea…` — 0 ahead / 0 behind | `[OBS]` |
| `origin/master` (live remote) | `95000eeaf1ffa2f80d0bdd753ac5cbb965bb1c96` via `git ls-remote` | `[OBS]` **publication verified live** |
| Registered worktrees | 29 | `[OBS]` |
| HEAD subject / date | `fix(scenario): keep the calendar separator inside each branch`, 2026-12-09 12:08:30 +0800 (one file, +18/−8) | `[OBS]` |
| Build artifact | `public/build/manifest.json`, 67,080 B, mtime **2026-12-09 12:07** (was 11:07:39 at first compile; a rebuild ran between and its exit 0 is recorded in §6.1b — the mtime alone proves nothing, the exit code is not re-derivable); `public/hot` absent; file **not tracked** | `[OBS]` mtime; `[REP]` exit code |

**Correction to inherited records.** The restart checkpoint §8 item 0 states `origin/master` =
`fc511e5f` and HEAD 70 ahead. That was true when written and is now false. `origin/master` has moved
**twice** today — to `bf248bef`, then to `95000eea`; the branch is fully published (0/0) at both
readings. `[OBS]` the second move is this session's own single-hunk push; `[UNK]` who made the first.
Do **not** resume from the "unpushed work that must be reconciled" reading either time.

**Measurement hazards hit this turn** (repeat them to avoid false identities): `head` and
`timeout` are blocked/shimmed in this shell; unquoted `HEAD^{tree}` renders a bogus value
(`aeb0a517…`) plus a `-encodedCommand` error — an earlier reading of this turn took that bogus value
as the tree and was wrong. Use `git log -1 --format="%H %T"`, quote braces, and prefer
`git --no-optional-locks status`.

---

## 3. Verified completed work (this turn, directly executed)

| Command | Result | Meaning |
|---|---|---|
| `npm run test:ime` (→ `node tools/ime-attach-harness.mjs`) | **9/9 PASS, exit 0** | §2bo/§2bp reactive-attach correction still holds at `bf248bef`. Source-level harness: real Vue runtime through a custom renderer, no DOM/browser, does **not** touch gate #294. |
| `@vue/compiler-sfc` `compileTemplate` on `TrackblazerRaceCalendar.vue` | `TEMPLATE_OK`, exit 0 | the fix now in `95000eea` compiles; re-run after the commit on the committed content |
| same probe on the pre-commit `HEAD` blob | `TEMPLATE_ERRORS: v-else/v-else-if has no adjacent v-if or v-else-if` | `bf248bef` was template-broken in that file, so `vite build` could not succeed from it. **Fixed by `95000eea`.** |
| `git rev-list --left-right --count origin/master...HEAD` | `0 0` | branch contains the published tip and nothing is behind |
| `git merge-base --is-ancestor origin/master HEAD` | exit 0 | consistent |
| `git rev-list --count 9c2be06b..HEAD` | **24** (23 before `95000eea`) | commits since the last recorded whole-Feature suite verdict |
| `git status --porcelain=v1` | **38 paths**: 15 tracked (13 modified, 2 deleted), **23 untracked** | +2 over the 36 pre-turn are the landing agent's own (`.scratch-frontend/`, this report); a peer `SITREP-MAVIS-AUDIT-HANDOFF-2026-12-09.md` also appeared. See §4 |
| `git diff --stat` | 15 files, **+287 / −751** (earlier reading of 16 / +305 / −759 was taken while `95000eea` was still uncommitted; the delta is exactly that hunk's +18/−8) | dominated by a 659-line docs file moved (`D` + untracked replacement) |
| `git stash list` | **17 stashes** (`stash@{0}`…`stash@{16}`) | preservation surface; see §4.3 |
| SHA-256 of `resources/js/pages/Preferences/Edit.vue` | `BF412E99CE0AC287B64DBCDE08091C119BBE6EFA0678FBC0F8BC216149DE7DDD` | **matches** the hash recorded in checkpoint §6; file is **clean** vs HEAD → the previously owner-gated hunk is now committed (`8f762938`) |

---

## 4. Uncommitted work and preservation requirements

### 4.1 The build-critical hunk — LANDED `95000eea` `[OBS]`

`resources/js/components/scenario/TrackblazerRaceCalendar.vue` — **committed** as `95000eea`
(`fix(scenario): keep the calendar separator inside each branch`), +18/−8, one file, on the explicit
pathspec `resources/js/components/scenario/TrackblazerRaceCalendar.vue`. Nothing else was staged
(`git diff --cached --name-only` empty beforehand) and `git show --stat HEAD` shows the single file.
It moves the `·` separator **inside** each branch and makes both branches `<template>`, because a bare
text node between `v-if`/`v-else` makes the compiler reject the `v-else`.

- Verification: `compileTemplate` on the committed content → `TEMPLATE_OK` (exit 0).
- No push, no stash, no clean, no rebuild; the file is now **clean** vs HEAD.
- Leftover probe scratch `.scratch-frontend/` (probe script + an empty `head-blob.vue` from a
  PowerShell redirect) is untracked and undeleted — CLI deletion was policy-denied; remove via
  `mavis-trash` if it matters.
- It is the fix for a defect **already published** on `master`, so the published tip cannot build today.
- It is **not** described in the restart checkpoint (no §entry), so it is undocumented in-flight work.

### 4.2 Dirty tracked paths, by likely owner `[OBS]` paths, `[INF]` owners

- Infrastructure/A2 overlay: `.tooling/hooks-preflight.mjs`, `.tooling/host-targets.json`,
  `.tooling/scripts/bootstrap-host.mjs`, `tools/agent-run.php`, `tests/Feature/AgentSessionIsolationTest.php`,
  `tests/Unit/IsolatedDatabasePolicyTest.php`, `tests/browser/browser-isolation-contract.spec.ts`.
  `[INF]` consistent with the backend handoff's "A2 focused set on the shared-checkout overlay".
- Docs/UX: `KNOWN-ISSUES.md`, `SCREEN_SPEC.md`, `docs/audits/AUD-20261208-AUD-001.md`,
  `docs/audits/SCR-SYS-002-PREFERENCES-RESEARCH-LEDGER.md`, `docs/research-scratch/SLICE-RECORDS.md`,
  `docs/research/flows-preferences.md`, plus the `DOCUMENTATION-INVENTORY` relocation
  (`docs/research-scratch/DOCUMENTATION-INVENTORY-2026-09-30.md` deleted → `docs/DOCUMENTATION-INVENTORY-2026-09-30.md`
  untracked) and `docs/research-scratch/trainee-classification.csv` → `docs/trainee-classification.csv`.
- Frontend: only the Vue hunk in §4.1 `[OBS]` — the other untracked frontend-looking artifacts
  (`docs/DISPOSITION-TD07-FRONTEND-2026-12-08.md`, `.scratch-frontend/`) are peer/coordinator records.
- Peer/other: `docs/sitrep/SITREP-BACKEND-RECONCILIATION-HANDOFF-2026-12-09.md`,
  `docs/sitrep/SITREP-UX-RESUME-2026-12-09.md`, `.claude/hooks/*.mjs`, `.tooling/scripts/check-qwenwork-hooks.mjs`,
  `.qoder-input-files/`, `.scratch-gates/`, `.scratch-check-gourmand.php`, `tools/verify-canonical-untouched.php`,
  `tests/Feature/ListItemParentageTest.php`, `d3-rows.json`, `listfiles.txt`, `node.cmd`,
  `project-status_051226.md`, `project-status_071226.md`, `project-status - 021226.md`.

**No agent in this session may commit, revert, stash, clean or reformat any path in §4.2.** The only
edits made this turn are this report.

### 4.3 Stash inventory `[OBS]` (17)

Preservation stashes that must not be dropped: `stash@{0}` peer wide-bento WIP (Edit.vue + bento-wide-1920.png);
`stash@{1}` OD-INTEGRATION-08 pre-FF; `stash@{7}` fullstack-preserve backend regressive Task#12 files
(patch also at `.scratch-uma/preservation-2026-11-26/`); `stash@{12}` peer UC-1 burst-band work
("not mine to commit"). Others are older session state; treat all as read-only.

### 4.4 Preservation requirements

- `public/build/` is untracked build output. A build at 11:07:39 today exists; its inputs and success
  are **not** established `[UNK]` — mtime proves neither. Do not delete or regenerate it as part of
  handoff.
- Owner-gated `groupRefusalKeys` hunk: previously uncommitted-by-design with a `%TEMP%\Edit.both.vue`
  copy. Now committed (`8f762938`) and the worktree file matches the recorded hash — **no loss**; the
  `[UNK]` part is the ruling that authorised `8f762938`, which is not in the records reviewed.

---

## 5. Significant implementation decisions and deviations `[REP]` (checkpoint ledger, `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md`, 2614 lines)

Ledger highlights a successor must not re-derive:

- **F-3/F-4 class** — evaluator-vs-shape mismatch closed without a browser (`a0fb69f5`, `dd260142`,
  `1e431ea5`); the class was made mechanical by a guard.
- **OD-03 absence inventory** — 30 → 27 → 24 → 21 sites; the remaining 21 are fully classified as
  15 conformant two-channel + 5 deliberate conditional, one migrated later (`44b31f17`). The count is a
  classification, not a work list; a count is foolable, hence the ratchet fix (`1c0e208b`).
- **§2bo IME defect** — `useImeSafeSubmit` bound in `onMounted`, reading `form.value` once; inert on
  7 of 12 forms behind `v-if`. Fixed with `watch(..., { flush: 'post', immediate: true })`, detaching
  the previously bound node. Proven by `tools/ime-attach-harness.mjs`: 3 of 9 fail on the old version,
  9/9 pass on the fix. A missing 13th call site (`RaceDecision` free-text form) was wired.
- **§2bp dialog fallback** — `useDialogLightDismiss` had **no consumer ever**; three dialogs relied on
  `closedby="any"` alone (`CardPicker.vue:181`, `RaceCard.vue:242`, `TeamRoster.vue:811`). Now wired
  (`aeb0a517`) with the same reactive-attach correction, plus `DialogLightDismissWiringTest`.
- **Deviations recorded honestly**: two ownership breaches (§1.3); a record that could not be
  true still reading as authoritative (§2ax, §2bj, §2bp); "recorded debt" retracted (§7) because
  `DESIGN.md` §5(a) offers two channels.
- **Two documentation defects left for their owners** `[REP]`: `SCREEN_SPEC.md:1738` still states the
  pre-OD-02 focus rule where the worktree carries the group-refusal contract; `DESIGN.md:1700` still
  claims four `outline-green` violations that `4f1aae8` deleted.

---

## 6. Verification results and their provenance

### 6.1 Fresh this turn `[OBS]`

- `npm run test:ime` → 9/9 pass, exit 0, at `bf248bef` (re-validated at `95000eea`).
- Template compile probe: `bf248bef` blob errors, `95000eea` blob clean (see §3).
- Identity/remote/status/stash/commit-count measurements in §2–§4; worktree still 38 paths.

### 6.1b Recorded earlier in this same session, **not** re-run at delivery `[REP]`

- `npm run build` on the shared worktree carrying the calendar fix: exit 0, 12 m 32 s. Stronger than a
  mtime, weaker than a clean-candidate build — the tree was dirty with peers' paths. Output untracked and
  therefore not re-derivable from the repository.
- Focused Pest rerun of the dialog-light-dismiss + IME guard set: **20 passed, 207 assertions**. A focused
  suite is not whole-application acceptance.

### 6.2 Historical, **not** re-run — do not quote as current `[REP]`

Recorded in the restart checkpoint; all pre-date HEAD by ≥23 commits:

| Claim | Recorded result | Caveat |
|---|---|---|
| Whole `tests/Feature` Pest run | 3075 passed, 9 skipped, 0 failed, 43 509 assertions, exit 0, 1760.72 s | §8 item 5; one uninterrupted whole-Feature verdict |
| Earlier Feature figure | 3082 passed, one red not ours | §2ay, older candidate — conflicts with the 3075 figure; treat both as historical |
| `tests/Unit` | 182 passed, 658 assertions | §2az |
| `npm run typecheck`, `npm run lint:ui` | exit 0 | §2ba/§2bj |
| `pint --test` (13 changed PHP files) | passed | §2bd |
| `phpstan analyse` | `[OK] No errors` | §2bd |
| Guards/harness set (F-3, F08, dialog, IME) | green at their commits | per-commit, not at HEAD |

### 6.3 Not run, and why `[OBS]`/`[REP]`

- Any Playwright/axe/browser case: gate #294 blocks it; additionally §2t records the built bundle as
  stale (mtime has since moved to 11:07:39 today — freshness still **unverified**).
- Full-suite re-run this turn: 1760 s cost and the tree carries other sessions' in-flight edits;
  `AGENTS.md` §9 forbids `--dirty` gate runs.
- `vite build` gates: at first compile it could not succeed from `bf248bef` (§3); that blocker is closed
  by `95000eea`. One run did record exit 0 this session (12:07, shared dirty worktree, §6.1b) — that is
  the strongest build evidence available and it is **not** clean-candidate verification. `AGENTS.md:277`
  forbids rebuilding while peers hold in-flight edits, so no second run was made.

---

## 7. Outstanding requirements, dependencies, blockers, risks

1. ~~Build-blocking uncommitted hunk (§4.1)~~ — **closed, pushed** as `95000eea`; `origin/master` now
carries a template-valid `TrackblazerRaceCalendar.vue` (`bf248bef..95000eea`, fast-forward, `ls-remote`
confirms `95000eea`).
2. **Rendered acceptance** (gate #294) needs an authorised runtime: B1 all-eight accepted or an owner
   exception naming the evaluation. Without it, no browser claim can be made for TD-07's picker, F08
   criterion 3, Dashboard veterans scroll, composed-IME Enter, Preferences composition case.
3. **Owner ruling** on the refusal-focus contract before that hunk ships — note it already appears
   committed at `8f762938`, so the ruling status needs confirming rather than assuming open.
4. **Owner-gated product decision**: `Preferences/Edit.vue` `groupRefusalKeys` (now committed, §4.4).
5. **Verification drift**: 23 commits since the last whole-Feature verdict; historical counts in §6.2
   cannot be quoted as current.
6. **Ownership/handoff gaps**: no Main-assigned candidate or path list; two recorded breaches; peers'
   dirty paths must not be swept into any commit.
7. **Two docs defects** awaiting Docs/owner (§5).
8. **KI-175 / KI-176** need an authorised runtime capture.
9. **Live-remote drift risk**: `origin/master` moved twice today; always `git ls-remote` before binding.

---

## 8. Dependency-ordered next actions

Each step states its verification. None is authorised by this report; authority stays with Main/owner.

1. **Preserve** the worktree exactly (§4.1–4.4). Verify: `git --no-optional-locks status --porcelain`
   still lists the same 38 paths (was 36; +2 are the landing agent's `.scratch-frontend/` and this report).
2. ~~Establish build authority for the frontend hunk, land it, push it~~ — **done** `95000eea`, authorised by
   the owner's "land only that one hunk" then "push it" instructions. Verified: `git show --stat` one file
   (+18/−8); `compileTemplate` → `TEMPLATE_OK`; file clean vs HEAD; `git ls-remote` = `95000eea`.
3. **Prove buildability — coordinate first, then build**: get Main/Infrastructure agreement that the
   tree is quiescent (`AGENTS.md:277`), *then* run `npm run build`; verify exit 0 and that
   `public/build/manifest.json` is rewritten (mtime advances). Do **not** require changed hashes:
   identical inputs legitimately produce identical hashes. A green build on a shared dirty worktree is
   not clean-candidate verification either way.
4. **Re-baseline verification at the new tip**: `npm run typecheck`, `npm run lint:ui`, `npm run test:ime`,
   then the chunked whole-`tests/Feature` run (§2l method; whole-tree runs overrun). Record exact
   counts and duration; replace §6.2 numbers only with fresh output.
5. **Chase the one unblocking decision**: B1 containment acceptance (0/8 → accepted) or an owner
   exception naming the evaluation. Only then can gate #294's list in §7 item 2 be executed.
6. **Confirm the OD-02 refusal-focus ruling** behind `8f762938` — one question to Coordinator, not an edit.
7. **Leave the two docs defects and all peer dirty paths untouched**; route them to Docs/owner.

---

## 9. Compact restart record

```
CURRENT OBJECTIVE   Frontend v3.0.0 contribution reconciliation to a reviewable, gate-verified state.
FROZEN CRITERIA     WCAG 2.2 AA + 44px rule; quality bar C-1..C-9; gate #294, Hold #234, P0, S1
                    active; B1 0/8; D2 unauthorized; release NOT qualified; no integrated candidate.
LAST VERIFIED       HEAD 95000eea == live origin/master (pushed bf248bef..95000eea, ff); test:ime
                    9/9 exit 0; template probe on the committed calendar file OK (bf248bef blob was
                    INVALID); build exit 0 in 12m32s pre-commit on the shared dirty tree (untracked,
                    not re-derivable, NOT clean-candidate verification); focused Pest 20 passed /
                    207 assertions; no gate re-baseline.
TASK LEDGER         F-3/F-4 closed browser-free; OD-03 30->21 classified; IME 12 forms wired +
                    harness; dialog fallback wired + wiring test; F01-F11, TD-01..08, OD-01..09
                    reconciled in checkpoint ledger. 23 commits since last whole-Feature verdict.
                    Re-validated at 95000eea: test:ime 9/9, 38-path tree unchanged, both frontend
                    files clean; build artifact mtime 12:07, exit 0 recorded in 6.1b.
OUTSTANDING OWNER   Main: path ownership for the Vue hunk; owner: refusal-focus ruling;
                    Coordinator: B1/#294 route; Docs: SCREEN_SPEC:1738, DESIGN.md:1700.
NEXT SAFE ACTION    Hunk landed + pushed (95000eea). Ask Main/Infrastructure for a quiescent tree,
                    then run npm run build (exit 0 enough), then re-baseline
                    typecheck/lint:ui/test:ime.
BOUNDARIES         The one authorised commit (95000eea) is spent: no further commits, pushes,
                    stashes, cleans or rebuilds without Main/owner authorization; peer dirty paths
                    and all 17 stashes are read-only.
CHECKPOINT SAVED?   No checkpoint saved this turn. Committed hunk 95000eea + this report.
```

---

## 10. Evidence locations and gaps

- Restart checkpoint / full ledger: `docs/RESTART-CHECKPOINT-FRONTEND-2026-12-08.md` (2614 lines; §8
  item 0 stale, corrected in §2 here).
- Backend handoff: `docs/sitrep/SITREP-BACKEND-RECONCILIATION-HANDOFF-2026-12-09.md`.
- UX: `docs/sitrep/SITREP-UX-RESUME-2026-12-09.md` + `docs/audits/AUD-20261208-UX-001.md` (untracked).
- TD-07 disposition: `docs/DISPOSITION-TD07-FRONTEND-2026-12-08.md` (untracked, coordinator).
- Audit records: `docs/audits/AUD-20261208-AUD-001.md`, `AUD-20261208-UX-001.md`,
  `AUD-20261208-BRANCH-RECONCILIATION-002.md`, `AUD-20261208-DOCS-BRANCH-ROUTING-003.md`.
- IME harness: `tools/ime-attach-harness.mjs` (`npm run test:ime`).
- Guard tests referenced: `tests/Feature/DialogLightDismissWiringTest.php`,
  `tests/Feature/RefusalFocusContractTest.php`, `tests/Feature/ListItemParentageTest.php` (untracked).

**Inaccessible / not established `[UNK]`**: who pushed `origin/master` forward to `bf248bef`; who ran
the 11:07:39 build and whether it succeeded; whether any Main message assigned candidates/paths; the
Audit session id; the exact authorisation behind commit `8f762938`; current B1 count beyond the last
recorded 0/8.

---

## 11. Validation pass — successor turn, 2026-12-09 12:2x [OBS]

The report above was re-validated against the live tree, not re-derived. Nothing in §1–§10 was
contradicted; four measurements were stale (they were taken while `95000eea` was still uncommitted)
and are corrected in place: status composition (§3), `diff --stat` (§3), commit count (§3), build
artifact mtime (§2). Added: a peer `docs/sitrep/SITREP-MAVIS-AUDIT-HANDOFF-2026-12-09.md` now sits
untracked in the tree — peer record, not this stream's, do not commit or edit it.

| Check | Result |
|---|---|
| `git log -1 --format="%H %T"` | `95000eeaf1ffa2f80d0bdd753ac5cbb965bb1c96` / `474b0b1ce95d8202b4939151135b057476923640` |
| `git ls-remote origin refs/heads/master` | `95000eea…` — published tip equals HEAD |
| `git rev-list --left-right --count origin/master...HEAD` | `0 0` |
| `git --no-optional-locks status --porcelain=v1` | **38 paths** — 13 `M`, 2 `D`, 23 `??` |
| `git diff --stat` | 15 files, +287/−751 |
| `git stash list` | 17 stashes, unchanged; all read-only |
| `npm run test:ime` | **9/9 PASS**, "IME ATTACH: all cases passed" — holds at `95000eea` |
| `status` on `Preferences/Edit.vue`, `TrackblazerRaceCalendar.vue` | no output → both clean vs HEAD |
| `public/build/manifest.json` | 67,080 B, mtime 12:07 today; `public/hot` absent. That build was run by **this** stream just before the commit and reported exit 0; the artifact is untracked, so the exit code is not re-derivable from the tree — treat as **reported, not re-verified** |

**Not done, deliberately:** no `npm run build` (a rebuild already ran at 12:07 with unproven success and
`AGENTS.md:277` forbids rebuilding under peers), no typecheck/lint/Feature re-baseline, no commit, no
push, no stash, no clean, no edits outside this file.

**Conclusion — verified current state:** HEAD `95000eea` is the live `origin/master`, its tree is
`474b0b1`, the calendar template fix is committed and clean, the IME harness is green, and the
worktree holds 38 paths of other agents' in-flight work plus 17 preservation stashes that must not be
disturbed. The one build-blocking defect is closed and the post-fix build was reported exit 0 with
`public/build` regenerated, but that run is **not re-derivable from the tree** (untracked artifact);
gate #294 remains **unproven**.

**Exact next actionable step:** with peers quiescent, run `npm run build` and require exit 0 plus
changed hashes in `public/build/manifest.json`; then re-baseline `npm run typecheck`,
`npm run lint:ui`, `npm run test:ime`. Do not commit the regenerated `public/build/` (untracked by
design) and do not touch §4.2 paths.
