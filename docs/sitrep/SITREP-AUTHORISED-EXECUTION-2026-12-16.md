# Authorised local execution SITREP 2026-12-16

PARTIAL - HOLD - DO NOT INTEGRATE - NOT RELEASE QUALIFIED. Executed under the owner's explicit
approval for mixed constraints, controlled lock refresh, security trials, KI-174 replay,
Appearance A/B/C and local commits.

## A. Git candidate and accounting

| Point | Value |
| --- | --- |
| Start | `4b3b7ef5` (tree `e6009ead`) |
| Final | `351430de` (tree `aca896a9`) |
| New commits this pass | `bdbc6766` launcher rooted target, `f7406113` mixed constraints + lock, `e7df23db` records, `85946f5d` security trial, `351430de` KI-174/Appearance |
| Local-only commits | 11 at start, 16 now (plus this record) |
| Cloud-only / overlap | 70 / 0, unchanged; roadmap `7a236890`, master `9520fc7a`, candidate `581cef3a` untouched |
| Stashes / worktrees | 17 preserved; one new detached scratch worktree under `.scratch-uma/` |

## B. Applied Composer constraints and lock proof

`composer.json`: inertia `^3.5`, commonmark `^2.10.2`, nativephp/desktop `~2.3.0`, php-bin `~1.2.0`.
Lock refresh (`update --lock --no-install --no-plugins --no-scripts`): "Nothing to modify in lock
file"; production 82->82, development 79->79; every name/version/source/dist identity equal;
content-hash `82ef5573...` -> `5a46f1a3...`; plugin-api-version 2.11.0 -> 2.9.0; six
`published-time` keys dropped; platform unchanged; `validate --strict` exit 0. No dependency
version changed (commit `f7406113`).

## C. Security remediation trial (isolated clone, NOT adopted)

- Location `.scratch-uma/security-trial-20261216/repo` (local clone at `f7406113`).
- Targeted resolution: 48 updates, 1 removal (`symfony/polyfill-uuid`), production 82->81,
  development 79->79.
- `audit --locked`: 0 remaining advisories (was 56); `--no-dev`: 0 (was 48).
- Platform requirements 16 success, 0 failure; `validate --strict` exit 0; trial lock
  `6f43de8a...`.
- Symfony 8.1.15 clears all 26 Symfony advisories; 8.2.2 also clears all 26, so the smaller line was
  preferred. Record: `SITREP-SECURITY-TRIAL-2026-12-16.md`.
- Carbon 3.15.2 confirmed published and fixing both CVEs; the earlier "no fix" statement was
  corrected in `e7df23db`.
- Not verified: Pest suite, Windows packaging, E1. Adoption remains a separate owner decision.

## D. KI-174 replay and execution

- Executed `node tools/frontend-lab.mjs --workflow retry-edge` in the isolated export
  (`7a236890`), Chromium 154.0.8037.0, both widths, exit 0.
- Execution exposed four replay defects (a wrong call pattern that hung every wait, a counter
  reset by navigation, non-deterministic Tab reachability, a wrong disconnected-state focus
  expectation); all corrected, then re-run green.
- Six uncovered scenarios passed: pointer retry, disconnected Retry, failed retry, repeated
  attempts (2 GETs), unmount during pending, keyboard activation. Cases 1, 2, 4, 6, 8, 11, 12 are
  covered by the existing pair but not executed in this run; 13 and 14 only partly.
- Producer evidence only; no independent acceptance. Record: `SITREP-KI174-REPLAY-EXECUTION-2026-12-16.md`.

## E. NativePHP launcher

`bdbc6766`: rooted `path.txt` targets rejected before dist resolution; directory boundary kept.
Eleven isolated fixtures verified: missing/empty/whitespace marker, missing and malformed
executable, valid relative, sibling prefix, parent traversal, absolute inside and outside dist,
directory root. `-CheckOnly` exit 0.

## F. Interactive Windows development

Not executed: the established limitation (minimal Electron probe never reaches ready in this
session) was not re-probed. Smallest owner action: run
`pwsh -NoProfile -File tools/native-dev.ps1` from a desktop session; `-CheckOnly` prints the
environment first. Prior evidence: dev DB `database/nativephp.sqlite` (37 tables) is the
development target; the protected `database/database.sqlite` was never opened by this session,
but its mtime changed to `2026-12-16T19:30:23` from an external process, which is worth the owner
knowing.

## G. Appearance

A/B/C measured against the 1.2:1 guard (current 1.06608 / 1.05640 reproduces the baseline). A
clears by 0.0001, C by ~0.034. Implementation would amend DESIGN §2.4's preserved pilot palettes,
so it is the owner's decision; nothing changed. Record: `SITREP-APPEARANCE-PROPOSALS-2026-12-16.md`.

## H. New local commits and paths

`bdbc6766` `tools/native-dev.ps1`; `f7406113` `composer.json` + `composer.lock`; `e7df23db`
`ADVISORY-LEDGER` + `SITREP-FINAL-LOCAL-CORRECTIVE`; `85946f5d` security trial record;
`351430de` KI-174 and Appearance records. Untracked: `nativephp/electron/build/php/` (generated).

## I. Remaining dependencies

- Owner: security remediation adoption, appearance stripe choice, Composer constraints already
  applied locally but pending any further decision, desktop launch.
- Runtime: KI-174 remaining cases need the same lab run with the existing pair; packaged
  acceptance needs E1 authority.
- Independent acceptance of this record and the replay.

## J. Handoff

To Codex Cloud / Release Assessment / Main: mcode branch `nativephp/local-dev-20261216` at
`351430de` (tree `aca896a9`). Mixed constraints and the metadata-only lock refresh are applied
locally (`f7406113`), launcher path check hardened (`bdbc6766`), a security trial in an isolated
clone reaches zero advisories without being adopted, and the corrected KI-174 replay passed at
both widths as producer evidence. Roadmap `7a236890`, master and candidate untouched; no push,
integration, packaging or publication. Main holds integration; Cloud holds roadmap.
