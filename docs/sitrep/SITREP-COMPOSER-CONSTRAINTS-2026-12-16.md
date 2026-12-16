# Composer four-constraint proposal 2026-12-16

PROPOSAL ONLY. Not implemented. Source baseline: roadmap branch
`7a2368905249a236673a3628901439cda4b9a72d`, tree `997e3ac996e0414345182efb9690d0935a16c5ea`.
Manifest pair `composer.json` `d0af0efb...` / `composer.lock` `8358416f...`.

## Reproduction (local, read-only)

`composer --no-plugins --no-scripts validate --strict` (Composer 2.10.2, PHP 8.5.8):
schema valid, four general warnings, exit 1. Matches the Cloud report in
`sitrep-2026-12-16-convergence.md`.

## Provenance

| Package | Constraint | Origin |
| --- | --- | --- |
| inertiajs/inertia-laravel | `*` | inherited skeleton entry |
| league/commonmark | `2.10.2` | commit `1e58f352`, security fix GHSA-3q6v-r5mr-hxv8 (affected <= 2.10.1) |
| nativephp/desktop | `2.3` | commit `fdbec2cb` |
| nativephp/php-bin | `1.2` | commit `fdbec2cb` |

Bare `2.3` and `1.2` are exact pins: Composer's VersionParser normalizes them to
`== 2.3.0.0` and `== 1.2.0.0` (measured through the phar's semver library).

## Proposal

| Package | Existing | Proposed | Locked now | Still permitted |
| --- | --- | --- | --- | --- |
| inertiajs/inertia-laravel | `*` | `^3.5` | v3.5.1 | yes |
| league/commonmark | `2.10.2` | `^2.10.2` | 2.10.2 | yes |
| nativephp/desktop | `2.3` | `^2.3` | 2.3.0 | yes |
| nativephp/php-bin | `1.2` | `^1.2` | 1.2.0 | yes |

Reason: bound Inertia to the supported major; keep the CommonMark security fix as
a floor while permitting patches; turn the two exact NativePHP pins into ranges.

Compatibility: inertia-laravel needs `php ^8.2`, `laravel/framework ^11.35|^12.0|^13.0`;
nativephp/desktop needs `php ^8.3`, `illuminate/contracts ^10..^13`, `nativephp/php-bin ^1.0`,
`ext-zip`; commonmark needs `php ^7.4 || ^8.0`, `ext-mbstring`; php-bin requires nothing.
All satisfied by PHP 8.5.8 x64.

## Measured consequences (scratch copy, repo untouched)

- Proposed manifest alone: four warnings gone; only the lock content-hash mismatch remains.
- `composer update --lock --dry-run`: "Nothing to modify in lock file".
- Real `composer update --lock` in scratch: same message, package set unchanged, then
  `validate --strict` exit 0.
- Hash-only alternative (rewrite `content-hash` alone): strict exit 0, but the package
  metadata diff shows the real refresh also drops `published-time` keys and rewrites
  `stability-flags` `{}` to `[]`. Prefer the real refresh so metadata is not hand-edited.

## Risks and required verification

NativePHP publishes `2.4.0`-`2.6.0` and a `deprecate/methods-moved-in-v3` line; a future
`composer update` under `^2.3` could move NativePHP code and must re-run Windows packaging
verification (E1). CommonMark patches can change markdown rendering (career reference
imports) and need the related tests. Inertia `^3.5` admits v3.8.0; adoption is a separate
decision.

## Authority

Owner approval before any manifest change; separate approval for the lock metadata
refresh. Nine-package security adoption stays separate.
