# Security remediation trial 2026-12-16

ISOLATED TRIAL ONLY. Nothing adopted into the repository. Production dependency adoption
remains withheld (separate decision).

## Context

- Candidate: `f7406113` (branch `nativephp/local-dev-20261216`, after the approved mixed
  constraint change and lock metadata refresh).
- Trial location: `.scratch-uma/security-trial-20261216/repo`, a local `git clone --no-hardlinks`
  of this repository checked out at `f7406113`. Its only remote is the local repository path;
  nothing was pushed.
- Lock before: `d0fd6afa5825b757becc2905d26152c47c60c2dd73e6a0cf9a99ff4a20b5d0e3`
  (content-hash `5a46f1a3...`). Lock after: `6f43de8aa1026667ef14c95539a4933d889e3a635380bcfa8191278305d11a5c`.
- Command: `composer update <targets> --with-all-dependencies --no-install --no-scripts
  --no-plugins --no-interaction`. No install, no lifecycle scripts, no plugins.

## Targets and verified advisory ranges

Each target was checked against the audit's affected ranges before selection. Symfony 8.1.15
clears all 26 Symfony advisories (8.2.2 also clears all 26), so the smaller supported line was
preferred: 8.1.15.

## Result

- `Lock file operations: 0 installs, 48 updates, 1 removal`.
- `symfony/polyfill-uuid v1.43.0` removed (no longer required by the newer Symfony set).
- Production 82 -> 81, development 79 -> 79.
- `composer audit --locked`: **0 remaining advisories**. `--no-dev`: **0 remaining**.
- `composer check-platform-reqs --no-dev`: 16 success, no failures.
- `validate --strict`: exit 0 (the trial manifest is unchanged from `f7406113`).

## Principal version changes

guzzlehttp/guzzle 8.6.4, laravel/framework v13.46.0, league/commonmark 2.10.13,
nesbot/carbon 3.15.2, vlucas/phpdotenv 5.8.1, amphp/http-server v3.4.9, amphp/websocket v2.0.5,
laravel/mcp v1.4.0, laravel/pint v1.32.4, symfony/http-foundation v8.1.15, http-kernel v8.1.15,
mime v8.1.15, mailer v8.1.15, routing v8.1.15, error-handler v8.1.15. Symfony dependants moved to
8.2.x on their own constraints (console v8.2.2, finder v8.2.2, process v8.2.2, string v8.2.2,
translation v8.2.2, yaml v8.2.2, event-dispatcher v8.2.1, clock v8.2.0, css-selector v8.2.1,
uid v8.2.1, var-dumper v8.2.1). Transitive companions: guzzle promises/psr7, amphp stack,
league/uri*, monolog, nette/schema+utils, phpstan/phpdoc-parser, revolt/event-loop, egulias
email-validator, laravel/prompts, webmozart/assert, polyfills.

## Compatibility assessment

- Platform requirements: satisfied on PHP 8.5.8 x64 (measured).
- Laravel 13.46.0 requires CommonMark `^2.8.1`, satisfied by 2.10.13; Inertia v3.5.1 accepts
  Laravel `^13.0`.
- NativePHP 2.3.0 requires `illuminate/contracts ^10..^13`, satisfied by framework 13.46.0;
  php-bin unchanged at 1.2.0.
- Not verified in this trial: regression suite, Windows packaging and packaged acceptance. These
  are required before adoption.

## Remaining advisories

Zero at the trial resolution. This is a snapshot: new advisories appear (26 Symfony advisories
were published on 2026-12-16 alone).

## Adoption proposal (separately reviewable, not adopted)

1. Owner approves the lock change represented by `6f43de8a...` (or re-runs the same targeted
   resolution).
2. Run the full Pest suite and `npm run build`.
3. Run the Windows packaging and packaged acceptance gates (E1) because framework, Symfony and
   the amphp stack all moved.

## Unresolved notes

- The eight original advisories on Symfony were the 2026-12-16 batch; the fixed patch line
  differs per package (8.1.15 for the six targeted, 8.2.2 for two dependants), which is why both
  lines appear.
- The nine-package proposal from `42f00d19` is superseded in coverage by this trial (25/56
  covered there). Its historical identity is preserved in the advisory ledger record.
