# MCode to Codex Cloud handoff · 16 December 2026

## 1. Disposition

**PARTIAL · HOLD · DO NOT INTEGRATE · NOT RELEASE QUALIFIED · B1 0/8.**

MCode produced no implementation. The bounded assignment stopped before editing to avoid becoming an overlapping writer while the environment transitioned. This SITREP is the only artifact added; it adds no partial fix and claims no progress beyond the contract verification recorded below.

## 2. Identities

Handoff baseline:

| Ref | Commit | Tree | Working tree |
|---|---|---|---|
| `master` | `9520fc7a0d02e20fa69430c6f3f5068e8c5cd277` | `3a055a5a0501d328822df446b5ee94d526a49a26` | Main repository clean, 0 dirty entries |
| `codex/roadmap-workflows-20261215` in `.worktrees/roadmap-workflows-20261215` | `caae98ec0f0baf8b3850ffc77d4f91010f9af1a7` | `9a8afd08831c099dbb09dcccc9e3c791402b9e09` | Clean, 0 dirty entries |
| `origin/codex/roadmap-workflows-20261215` at handoff | `caae98ec0f0baf8b3850ffc77d4f91010f9af1a7` | `9a8afd08831c099dbb09dcccc9e3c791402b9e09` | Identical to local; no drift at handoff |
| `master-candidate` | `581cef3a242e4908e78ff54abe4a4cbf7b928793` | `6fa07292fc372f0425947c6eec97ec6ad430ecf0` | Protected; unchanged |
| `codex/cloud-4e9f4955` | `3e7e2f9a7895d7562ed89ecf63c53302cced12a7` | — | Protected; unchanged |

`resources/js/pages/Career/Preflight.vue` at handoff: master blob `2c1c84ceae57953470ba7f4717da6868cec1eb87`; branch blob `f67c30c93e9d030421ee38bcc84fde1cdc21d662`; +60/−13.

Publish-time check before writing this SITREP: `git ls-remote` and fetch showed that the remote branch had advanced concurrently to `d08487a7b4812e37aad712c1d723aa3bc3ff6b83`, tree `f5e9c2ef01673929d7860876f81c62cf36c46fa9`, four commits above `caae98ec`: `3dfd5e2d74b7260384a473cfed3a44f08aa33544` (tree `b29380dcf588cd9daa9c2b5250293234afe9671e`), `9ec1a2e7215bcbfcbde8f932ab72041014a198e8`, `dd3ca541c67a4c6004d95408f381b6668adc6f57`, and `d08487a7b4812e37aad712c1d723aa3bc3ff6b83`. These are Codex Cloud commits made after authority transfer, including Preflight work with blob `b2da7b06b3701239571ea8ff4e671793c8070afc`. MCode did not create them. The worktree was fast-forwarded cleanly only so this docs-only SITREP could be published on top of the current remote without force-pushing or overwriting another writer's work.

## 3. Completed in this mcode window

Contract verification against `caae98ec` only; no implementation:

- **No server draft identity.** `app/Services/Career/SetupDraft.php:34-494` contains no `revision`, `version`, `updated_at`, `hash`, or `token`; a whole-file search for those terms returned no matches. The draft is the raw session bag read at `SetupDraft.php:392-397` and merge-written at `SetupDraft.php:100-109`; its deck entries carry only `position`, `support_card_id`, `ownership`, and `card_level` at `SetupDraft.php:207-213`, and its review marker is only a boolean at `SetupDraft.php:357-370`. No server-issued draft identity exists to compare.
- **`card_level` is absent from the review contract but validated at commit.** `resources/js/pages/Career/Preflight.vue:148-154` defines each deck `Slot` with only `position`, `label`, `is_friend`, `ownership`, and `card`; no `card_level` occurs anywhere in `Preflight.vue:1-1242`. Commit-time validation receives the session deck and checks `deck.*.card_level` at `app/Http/Requests/Career/StartCareerRequest.php:102-107`, reruns the deck rules with the level at `StartCareerRequest.php:311-318`, and writes it at `app/Http/Controllers/Career/PreflightController.php:204-216`.
- **Refusal leaves acknowledgement true while props refresh.** `routes/web.php:100-101` binds GET and PUT to the same `/career/setup/preflight` URI. `PreflightController.php:193-195` types `store()` with `StartCareerRequest` before the transaction; failed Form Request validation returns the 302 response to that GET with errors. Inertia keeps the same page component instance, so the client ref at `Preflight.vue:457` survives; the `form.hasErrors` watcher at `Preflight.vue:259-269` only focuses the alert, and `start()` at `Preflight.vue:545-549` checks only that `acknowledged` is true. The follow-up GET re-reads current draft props, but `acknowledged` remains true.
- **The shared session draft can change through another tab.** `SetupDraft::write()` calls are reachable from `app/Http/Controllers/Career/ScenarioSelectController.php:104`, `app/Http/Controllers/Career/TraineeSelectController.php:209` and `:258`, and `app/Http/Controllers/Career/DeckSelectController.php:165`.

Verification provenance: the coordinator independently verified and supplied the repository/branch identities, both clean working trees, the handoff-time remote match, the protected `master-candidate` and Cloud commit identities, and the Preflight blob pair with +60/−13. MCode rechecked those identities and the four contract findings above against `caae98ec`. No separate coordinator attestation for the four contract findings was supplied with this handoff; they are recorded as MCode-verified. The publish-time remote advance is MCode-observed.

## 4. The three-part correction, unimplemented by mcode

At `caae98ec`, MCode applied none of this and added no partial fix:

1. Reset `acknowledged` when `form.hasErrors` becomes true, rather than only moving focus (`Preflight.vue:259-269`).
2. Invalidate acknowledgement on a fingerprint of the reviewed material, including `card_level`, or explicitly state that `card_level` is unobservable through this contract. At baseline, `card_level` is absent from the contract (`Preflight.vue:148-154`) while affecting commit validation (`StartCareerRequest.php:102-107`).
3. Guard `start()` itself at call time (`Preflight.vue:545-549`), not merely the button's disabled attribute (`Preflight.vue:719`).

Without a server-issued draft/acknowledgement token, a race between acknowledgement and commit still passes: the session draft can change between review and PUT, and the commit handler has no server identity that proves what was acknowledged. Adding such a token requires separate authority.

Publish-time observation only: Codex Cloud's later `3dfd5e2d74b7260384a473cfed3a44f08aa33544` changes `Preflight.vue` to bind consent to a visible-review fingerprint, invalidate on change, consume consent when `start()` runs, and state that SetupDraft has no revision and `card_level` is absent from the contract. This is not MCode implementation or MCode verification; its evidence is in `docs/sitrep/sitrep-2026-12-16-c2-close.md` and the accompanying audit directory. No server token was added in that runtime diff.

## 5. Branch reconciliation

At handoff baseline, master versus `caae98ec` by runtime path:

| Runtime path | Branch versus master |
|---|---|
| `app/` | Identical |
| `bootstrap/` | Identical |
| `config/` | Identical |
| `database/` | Identical |
| `public/` | Identical |
| `routes/` | Identical |
| `resources/js/` | 39 changed paths: 36 modified, 3 added (`components/review/ReviewFeedback.vue`, `components/review/reviewReceipt.ts`, `composables/useTransfer.ts`) |

Outside runtime paths, the branch also changes `SCREEN_SPEC.md`, audit/SITREP documentation, and `tools/`. `Preflight.vue` differs: master blob `2c1c84ceae57953470ba7f4717da6868cec1eb87` versus branch blob `f67c30c93e9d030421ee38bcc84fde1cdc21d662`, +60/−13. The branch holds the newer Preflight work and must not be replaced with master's blob. At publish-time tip `d08487a7`, runtime paths still differ only under `resources/js/`; `Preflight.vue` is now blob `b2da7b06b3701239571ea8ff4e671793c8070afc` from Codex Cloud's `3dfd5e2d`, so the branch continues to hold newer work.

## 6. Writing authority

The roadmap branch's implementation-writing responsibility is released by MCode and assumed by Codex Cloud. One writer at a time; no overlap. MCode retains local specialist support, contract analysis, authorised Windows verification, and Main coordination only. The concurrent Codex Cloud commits observed at publication are consistent with that single-writer transfer; MCode did not write implementation files.

## 7. Exact resume point

Handoff resume base: `caae98ec0f0baf8b3850ffc77d4f91010f9af1a7`, tree `9a8afd08831c099dbb09dcccc9e3c791402b9e09`, worktree clean. The first action instructed for Codex Cloud at release was to reproduce the stale-acknowledgement failure against the roadmap baseline, then apply the three-part correction.

At publication, the remote had already advanced to `d08487a7b4812e37aad712c1d723aa3bc3ff6b83` with production runtime tip `3dfd5e2d74b7260384a473cfed3a44f08aa33544`; the existing Cloud SITREP records that work. MCode did not duplicate it. This SITREP commit is documentation-only on top of the current remote tip.

## 8. Boundaries preserved

No advance of `master`; no change to `master-candidate`; no PR merge; no hold crossed; no migrations; no live providers; no scheduler. Only this SITREP file is committed by MCode.
