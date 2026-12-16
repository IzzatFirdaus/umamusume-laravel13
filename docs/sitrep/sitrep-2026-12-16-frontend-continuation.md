# Trainer Desk v3.0.0 · frontend continuation · 16 December 2026

**PARTIAL — HOLD — DO NOT INTEGRATE — NOT RELEASE QUALIFIED**

## Reconciled checkpoint

Cloud remains sole writer per owner and [mcode handoff](sitrep-2026-12-16-mcode-to-cloud-handoff.md). One clean checkout advanced from d08487a7b4812e37aad712c1d723aa3bc3ff6b83 to GitHub 90fc8900e3c071b83318efda0b2360a1b6cb868a, tree 4a3216e37a40006c75448eab4c64345b13d0d2f7. Last application change 8d5806c625657660a2950f50d87d4185abc21272, tree 64f4136fda6a0b68985305c88098e606cf10f479. The next commit only normalized the inventory verifier. [Eight commit and tree pairs](../audits/2026-12-16-continuation/identities.txt).

The transcript's 183 mounts, 19 targets and 99 scans have no recovered aggregate in the available checkout or scratch lab. Retain as unverified. The separate [fresh ledger](../audits/2026-12-16-continuation/baseline/coverage.tsv) counts primary mounts only. Do not add prior sweeps, reviewer reproductions or linked destinations.

### Build and replay for Main and mcode

- [Regression output](../audits/2026-12-16-continuation/regression.txt). Standalone 20/20 in isolated archive with matching Composer lock, registered MJS 5/5, framework 9/9, IME and strict Vue/TS passed. UI lint 448. Node 24.22.3, Linux Chromium 156.0.8078.79. No kernel or server.
- In an isolated checkout with matching installed npm dependencies and vendor Laravel pagination views, run `npm run build`, then `node tools/check-frontend-build.mjs ../new-disposable-directory`. All 129 outputs matched a fresh export and a generated-view/docs perturbation. Four app-source controls changed CSS. Never ship the checker's final mutated output. The workspace manifest is 9160e48a21a2f2efc82469cab9fc8959a97ed2cfbe44863c492e6095dd0fb20c. The [inventory](../audits/2026-12-16-continuation/baseline/inventory.json) records every hash.
- Run `CHROMIUM=/usr/bin/chromium node tools/frontend-lab.mjs` with each [command](../audits/2026-12-16-continuation/baseline/commands.txt) after stripping its first word, the case key. Each case gets an exclusive directory. Match inputs.json, manifest and actual response hashes in runs.jsonl. Filenames bind case and frame to viewport, layout, theme, rail and action. Full-resolution images are selected samples. Run `sha256sum -c SHA256SUMS` in the [evidence directory](../audits/2026-12-16-continuation/).
- Windows separator normalization does not demonstrate Windows execution. mcode must stage the real application build including manifest, lazy chunks and CSS together. Build with matching pagination views and real dependency paths. Compare installed responses against that inventory under E1 authority. No additional NativePHP API or package required by these frontend changes. Windows junction permissions, packaging, APP_KEY, installer identity, restart persistence, signing and containment remain unverified.

### Fresh evidence and review

41 commands, 137 direct mounts on 17 targets, 42 native profile zoom mounts at 100%, 200% and 400%, 60 distinct browser asset hashes matched. 95 axe scans, 84 contrast incomplete, 4 flagged, no reported table or Snapshot ARIA issues. Zero integrated acceptances.

- 6eefea09 and ae9d2e9d distinguish current, saved, incomplete and unstarted marks across seven setup pages. Independent review scrolled the current chip into the center before 400% capture. The three centerline hits (top +2, middle, bottom −2) reached each chip, 21/21. See [independent frames](../audits/2026-12-16-continuation/independent/). This is deliberate scrolling. Tab traversal and AT remain separate.
- The forced states command exited 1. In dark forced colors at 320 and 1280, axe reported 12 pill failures on ScenarioSelect and DeckSelect. Independent inspection matched all four PNGs and measured white glyphs on black (21:1). Axe used retained WebKit text-fill values #050a1b and #121212 (1.06 and 1.12). Preserve the failures and inspect real Windows forced colors before acceptance. No palette change or threshold relaxation.
- Snapshot empty fields and disconnect preserve zero, unknown and absent distinctions. Independent visual review confirmed heading and region, table variants, mobile Support Cards page two and provenance Back restoration. 3fc701c2 retains scroll and filters. The enlarged transfer refusal outline cleared navigation in both 200% and 400% samples. Skills legend overstates marked rows. Long mobile table navigation remains demanding.
- 0908c4c8 Team Add exercised matching append, repeated refusal, identity mismatch, competing append, stale URL and removed rows. 8d5806c6 exercised interruption, contradictory returns, upload replacement, pasted line endings, retry and source identity. New adversarial controls outside these totals reproduced stale card retry, editable pending fields and CSV remap loss. Backend transaction identity, persistence and real file handling remain open.

### A1 and C2

Independent review reconciled [75 changes across 41 paths](../audits/2026-12-16-continuation/convergence.tsv) from 8541f7e4 through 90fc8900. First 36 agree with the prior implementation ledger. Columns compare endpoint blobs with the [preserved tips](../audits/2026-12-15-roadmap/refs.tsv). Same equals endpoint, base equals master, absent means missing, variant requires manual comparison. Refresh before Main selects a candidate. Combine wizard CSS with utility discovery and shared tokens, Team Add with Unity Cup and roster contracts, entry feedback with Cockpit, and lab probes with their fixtures and dispatchers. Preserve PRs #30 and #31, separate #28 and #29 and the approved Preferences composition. No freeze.

C2 remains partial. Retain the [prior qualification dependencies](sitrep-2026-12-16-c2-close.md), 35 requirements, 19 checkpoints and eight B1 cases. P0 and Slice 1 HOLD, #234 and #294 active, Model B unproven, B1 0/8, Decision D excluded. Dependency adoption, case 8, migration, appearance and release decisions unchanged. No integration or operational action.
