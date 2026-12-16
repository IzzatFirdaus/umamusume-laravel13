# Composer constraint comparison 2026-12-16

COMPARISON ONLY. No repository manifest or lockfile was modified. No approval granted.

## Source and toolchain

- Candidate: roadmap branch `7a2368905249a236673a3628901439cda4b9a72d`, tree
  `997e3ac996e0414345182efb9690d0935a16c5ea`.
- Manifest pair (git blobs): `composer.json` `d0af0efbb4a1029b21a3f0d20b34b9571348b08d`,
  `composer.lock` `8358416f1d617bc1811b23cedc949fa651545853`. File SHA-256:
  `36f15cc2eaec27e08e34a5ae5c3c3ed88cd56bcea9f4ac78aa55c06920f39f52` and
  `a8c83f2acc9a4f52655d5f9968c647fd91f6abef2c79fdd7d50e099749085915`.
- Toolchain: Composer 2.10.2 (phar at `C:/Users/exatf/AppData/Local/ComposerSetup/bin/composer.phar`),
  PHP 8.5.8 NTS x64. Scratch copies under `.scratch-uma/composer-constraints-20261216/{base,caret,tilde}`,
  plugins, scripts and installation disabled throughout.

## Configurations

| Package | A baseline | B caret | C tilde | Locked |
| --- | --- | --- | --- | --- |
| inertiajs/inertia-laravel | `*` | `^3.5` | `~3.5.1` | v3.5.1 |
| league/commonmark | `2.10.2` | `^2.10.2` | `~2.10.2` | 2.10.2 |
| nativephp/desktop | `2.3` | `^2.3` | `~2.3.0` | 2.3.0 |
| nativephp/php-bin | `1.2` | `^1.2` | `~1.2.0` | 1.2.0 |

## Strict validation (measured)

| Config | `validate --strict` before refresh | After `update --lock` |
| --- | --- | --- |
| A baseline | exit 1, four general warnings | n/a |
| B caret | exit 2, lock content-hash only | exit 0, valid |
| C tilde | exit 2, lock content-hash only | exit 0, valid |

## Lock identity after real `composer update --lock --no-install` (B and C identical)

- `Nothing to modify in lock file`. Packages 82 -> 82, packages-dev 79 -> 79.
- Package identity equal: every name, version, source reference/url, dist reference/url/shasum.
- `platform` and `platform-dev` unchanged. Top-level keys unchanged.
- content-hash: A `82ef55732f18a7a361d3364645d56db9`, B `4b851f9225c9cf5cc796bac2052b5529`,
  C `2cb1caa682a918b27e317ecc7e96550d` (expected change).
- plugin-api-version `2.11.0` -> `2.9.0`: Composer-version-dependent metadata (lock written by
  Composer 2.11.4 per the Cloud record; local tool is 2.10.2). Non-semantic.
- Six packages lost `published-time` (laravel/framework, symfony/http-foundation, http-kernel,
  mailer, routing, yaml). The value equals the `published-time` the registry gives for the same
  release (e.g. laravel/framework v13.44.1 `2026-11-24T16:10:17+00:00`), so no identity is lost.
- Hash-only alternative rewrites `stability-flags` `{}` to `[]`; the real refresh does not. Prefer
  the real refresh, never a hand-edited hash.
- Composer 2.x normalizes these fields on rewrite, so exact byte identity with the old lock is not
  expected. Package identity is.

## Effective bounds (measured with Composer's semver library)

| Package | B admits | C admits |
| --- | --- | --- |
| inertiajs/inertia-laravel | 3.5.1, 3.5.2, 3.6.0, 3.7.0, 3.8.0 | 3.5.1, 3.5.2 |
| league/commonmark | 2.10.2, 2.10.3 ... 2.10.13 | same within 2.10 |
| nativephp/desktop | 2.3.0, 2.3.1, 2.4.0, 2.5.0, 2.6.0 | 2.3.0, 2.3.1 |
| nativephp/php-bin | 1.2.0 (latest) | 1.2.0 |

Published NativePHP desktop versions also require guzzle from 2.5.0 (`guzzlehttp/guzzle ^7.8|^8.0`),
so a caret admits a new transitive dependency on a routine `composer update`.

## Security

- league/commonmark has three open advisories affecting `<= 2.10.8` (DoS via inefficient regex,
  `max_delimiters_per_line` undercount, AttributesExtension backtracking). The locked 2.10.2 is
  exposed; B and C both admit the fixed 2.10.13. Baseline `2.10.2` pins the exposure.
- inertia-laravel, nativephp/desktop, nativephp/php-bin: no Packagist advisories.
- `composer audit --locked --no-dev` reports 48 advisories across 11 other packages; that is the
  separate nine-package adoption decision, untouched here.

## Requirements compatibility

- inertia-laravel v3.5.1: `php ^8.2`, `laravel/framework ^11.35|^12.0|^13.0`; Laravel 13 and PHP 8.5 satisfied.
- nativephp/desktop 2.3.0: `php ^8.3`, `illuminate/contracts ^10..^13`, `nativephp/php-bin ^1.0`, `ext-zip`.
- league/commonmark: `php ^7.4 || ^8.0`, `ext-mbstring`; php-bin: no requirements.

## Recommendation

Primary: B (caret) as the conventional, maintenance-friendly set, which is what upstream semver
supports for Inertia and CommonMark. Defensible alternative: mixed
`^3.5` / `^2.10.2` / `~2.3.0` / `~1.2.0`, which contains NativePHP minors (measured dependency-graph
change at 2.5.0) until Windows packaging re-verification exists. C is tighter but requires explicit
bumps for every CommonMark security patch and Inertia fix; it is not automatically superior.

Rejected: leaving A (strict fails; CommonMark pinned to a vulnerable version). No constraint may be
used to justify an upgrade now: adoption decisions stay separate.

## Proposed manifest diff (caret, for owner review; not applied)

```diff
-        "inertiajs/inertia-laravel": "*",
+        "inertiajs/inertia-laravel": "^3.5",
 ...
-        "league/commonmark": "2.10.2",
-        "nativephp/desktop": "2.3",
-        "nativephp/php-bin": "1.2"
+        "league/commonmark": "^2.10.2",
+        "nativephp/desktop": "^2.3",
+        "nativephp/php-bin": "^1.2"
```

## Required subsequent verification

After an approved manifest change: authorised lock refresh, strict validation, full package
identity comparison against this record, `composer audit` recheck, and Pest suite plus
`npm run build` before any packaging. NativePHP package adoption (2.4+) additionally requires the
Windows packaging and packaged acceptance gates (E1).

## Approval dependencies (separate)

A. Four-constraint manifest change. B. Repository lock metadata refresh. C. Actual dependency
version upgrades. D. The nine-package security adoption.
