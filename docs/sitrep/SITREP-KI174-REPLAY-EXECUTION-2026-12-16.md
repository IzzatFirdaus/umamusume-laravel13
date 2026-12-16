# KI-174 replay execution 2026-12-16

Producer evidence, not independent acceptance.

## Environment

- Export: detached worktree at roadmap `7a236890` (tree `997e3ac9`), under
  `.scratch-uma/ki174-exec-20261216/wt`; Vite production build made there; Playwright Chromium
  154.0.8037.0 (`ms-playwright/chromium-1244`); lab intercepts `127.0.0.1:4179`, no server, no
  database, synthetic fixtures only.
- Replay: `tools/frontend-ki174-edge.mjs` in the export (integration lines in the export copy of
  `frontend-workflows.mjs` and `frontend-lab.mjs` only). Command:
  `node tools/frontend-lab.mjs --workflow retry-edge`.

## Result (final run `run-1797426173316-B6Uq5r`, exit 0)

| Scenario | 1440 light | 390 dark | Observed |
| --- | --- | --- | --- |
| pointer-retry | passed | passed | focus body, recovered, 1 GET |
| disconnected-retry | passed | passed | focus body, alert kept, 1 GET |
| failed-retry | passed | passed | focus Retry, alert, 1 GET |
| repeated-attempts | passed | passed | focus heading, recovered, 2 GETs |
| unmount-pending | passed | passed | navigated away, no page error |
| keyboard-access | passed | passed | focus heading, recovered, 1 GET |

## Defects found by execution and corrected in the replay

1. `finishes(n)` returned a function that scenarios called as `done()`; every wait then hung.
   Corrected to await the returned promise, with early rejection marking so a later page close
   cannot surface an unhandled rejection.
2. The unmount case waited on a counter the navigating document resets; replaced by a bounded
   frames wait plus page-error assertion.
3. Tab-based reachability of Retry was not deterministic in this harness; replaced with a
   contract check (native enabled button with `tabIndex >= 0`) plus focus and Enter activation.
4. `disconnected-retry` expected heading focus, but in the still-rescued state the heading has no
   `tabindex`/ref, so the documented fallback is a no-op and focus settles on body. The assertion
   now matches the contract (no detached focus, no exception); heading recovery after real
   recovery is covered by `repeated-attempts` and `keyboard-access`.

## Coverage of the fourteen required cases

Executed here: 3, 5, 7, 9, 10 (6 scenarios, both widths). Covered by the existing lab pair but not
executed in this run: 1, 2, 4, 6, 8, 11, 12. Partly executed: 13 (pointer focus) and 14 (Enter
activation; Tab traversal replaced by the contract check). No case is claimed beyond its
observation.

## Limitations

- Two widths only (the lab's standard matrix); no zoom cases.
- Single producer run; independent review required.
- `--axe` was not passed; no accessibility scan is claimed.
