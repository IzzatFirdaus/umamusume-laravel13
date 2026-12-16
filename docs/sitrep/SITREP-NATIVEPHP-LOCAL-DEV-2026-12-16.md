# SITREP NativePHP local development 2026-12-16

Branch `nativephp/local-dev-20261216`, created from verified master
`9520fc7a0d02e20fa69430c6f3f5068e8c5cd277` (tree `3a055a5a0501d328822df446b5ee94d526a49a26`).
Primary repo `D:/Projects/umamusume-laravel13`. Owner directive this session:
local NativePHP desktop development first, IDE-independent.

## Environment (measured)

| Item | Value |
| --- | --- |
| PHP | 8.5.8 NTS x64 (`C:/Users/exatf/AppData/Local/Programs/PHP/current/php.exe`) |
| Composer | 2.10.2 |
| Node / npm | v26.13.0 / 12.2.2 (`C:/Program Files/nodejs`) |
| PowerShell | 7.6.11 |
| nativephp/desktop / php-bin | 2.3 / 1.2 |
| Electron / electron-builder | 40.10.2 / 26.8.1 (from `nativephp/electron/package-lock.json`) |
| ELECTRON_RUN_AS_NODE | absent in a plain shell; **set to empty in the agent host environment** |
| Port 8787 | `headroom` agent tool, not Trainer Desk (earlier attribution corrected) |

## Confirmed defects and corrections

1. **Electron plugin never compiled for `native:run`.** `electron-vite` resolves
   `#plugin` to `electron-plugin/dist/index.js`; `native:run` installs dependencies
   but does not build the plugin, so a fresh scaffold died with
   `Rollup failed to resolve import "#plugin"` before Electron started.
   Fixed in `tools/native-dev.ps1` (runs `npm run plugin:build` when `dist` is
   missing), commit `1d1fa49e`.
2. **IDE-independent launcher.** `tools/native-dev.ps1` removes
   `ELECTRON_RUN_AS_NODE` from the process only (never globally), verifies PHP 8.5
   x64, Node 24+, npm, reports the variable as unset / empty / value, and launches
   `php artisan native:run`. README documents it. Commit `d510127a`.
3. **Incomplete Electron binary in the local scaffold.** `node_modules/electron`
   had only `dist/locales` and no `path.txt`; `extract-zip` stalls on this host.
   Repaired by extracting the cached `electron-v40.10.2-win32-x64.zip` with
   `yauzl` and writing `path.txt` (what `install.js` would do). Machine-local
   install state, not committed.

## Data boundary (verified, not assumed)

In development (`APP_DEBUG=true`) `NativeServiceProvider::rewriteDatabase()`
targets `database/nativephp.sqlite` and auto-migrates it on first launch;
`native:migrate` now reports "Nothing to migrate", 37 tables, 88 migrations.
`database/database.sqlite` (protected) has the same mtime before and after:
`2026-12-15T20:31:46`. Packaged runs use Electron userData instead. Electron
dev also writes `storage`/`database` copies under its userData directory.

## Blocked: genuine desktop window

A minimal Electron probe (`main.js` only logging `app.isReady()`) loads the main
script, then the process exits 139 before `whenReady` resolves; `--no-sandbox`
is required to get that far, and software-rendering, GPU-disabled and
single-process variants all fail identically. Electron's own `default_app`
also fails. Conclusion: **Electron GUI startup does not complete in this agent
session** (even though the session is interactive, session 1). The PHP/Laravel
half is verified above; the window half needs the owner's interactive desktop
session. No Trainer Desk process or listener was found attributable to these
runs (the earlier 8787 listener belongs to `headroom`).

## Milestone table

| ID | Status |
| --- | --- |
| N0 / LD-01 | partial: toolchain reconciled and documented; Electron GUI blocked in agent session |
| N1 / LD-03 | blocked: Electron cannot reach `whenReady` here |
| N2 / LD-04 | partial: dev DB migrates and Laravel runs; live HTTP not witnessed |
| N3 / LD-06 | unexecuted (needs a window) |
| N5 / LD-05 | verified: private dev database target, protected DB untouched |
| N9 / LD-11 | no attributable orphan left; one probe process terminated by verified identity |

## Next executable action

Owner runs `pwsh -NoProfile -File tools/native-dev.ps1` from an interactive
desktop session (any IDE terminal or PowerShell) and reports the window/log
outcome; this session then diagnoses from the captured
`%APPDATA%/<app>/nativephp-main.log` and Electron output.

## Holds retained

Hold #234, gate #294, P0/Slice 1, Model B, protected database, packaged install,
tag and publication all unchanged. Nothing was installed, packaged or released.
