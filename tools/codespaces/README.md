# Codespaces remote execution

`Invoke-TrainerDeskCodespace.ps1` runs commands in the existing Trainer Desk
Codespace and reports the exact remote exit code. It is a general remote
execution tool: it is not read-only, and whatever `-Command` does happens in
the Codespace.

## Why a wrapper exists

`gh codespace ssh` does not carry the remote process exit code. Measured:
remote 0 gives gh 0; remote 1, 2, 7, 42 and 255 all give gh 1. The wrapper
runs the command in a remote subshell, appends a per-invocation completion
record with the real status and validates it:

- exactly one valid record: the remote exit code is returned
- no record (transport failure, remote crash, aborted shell): throws
- malformed record or status above 255: throws
- duplicate records: throws
- a complete record together with a nonzero transport exit: throws as
  contradictory evidence

The command travels as a base64 payload, so quoting survives PowerShell, gh
and bash, and local variables cannot expand into the remote script. The
payload runs under `set -o pipefail`, so a failing pipeline stage is surfaced
rather than only the last stage.

Limitation: `gh codespace ssh` relays the remote stdout reliably but remote
stderr only intermittently (measured 1 of 4 runs). The exit status is always
correct; stderr text may be absent from the captured output.

`-TimeoutSeconds N` (non-interactive only) bounds a run: the local gh child is
killed on deadline and the result is reported as `TIMEOUT`, distinct from a
remote failure. Killing the local SSH client does not prove every remote child
process has stopped. Interactive sessions ignore the deadline.

The utility never creates, stops or rebuilds a Codespace. It never changes
billing settings. `-Start` may start a stopped Codespace, which resumes
compute billing; without it a stopped Codespace is refused.

## Usage

PowerShell 7 on Windows:

```powershell
# identity and status
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Command "git status -sb"

# HEAD, tree and full status before the command
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Identity -Command "node -v"

# quality gate in the Codespace
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Command "php vendor/bin/phpstan analyse --no-progress --memory-limit=1G"

# interactive shell
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Interactive
```

Qoder Desktop or another local agent: run the same command through its
PowerShell tool, for example
`pwsh -NoProfile -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Command "php artisan test --compact"`.

Parameters: `-Codespace` (exact name; omit to discover one matching
`-Repository`), `-Repository` (default `IzzatFirdaus/umamusume-laravel13`),
`-Workdir` (default `/workspaces/umamusume-laravel13`), `-Start`, `-Command`,
`-Interactive`, `-Identity`. An explicit `-Codespace` is validated to belong
to `-Repository`.

## Verification

`Invoke-TrainerDeskCodespace.Tests.ps1` covers direct exits 0/1/7/42, a child
process exit, `false | tail -1` under pipefail, output without a trailing
newline, stderr capture, quoted arguments and apostrophes, a failed remote
command, an invalid workdir, identity output, a real missing record, and
fake-transport cases for duplicate, malformed and out-of-range records,
transport failure, contradictory evidence, discovery (none, multiple,
foreign repository) and stopped-Codespace handling. Run it with
`pwsh -NoProfile -File tools/codespaces/Invoke-TrainerDeskCodespace.Tests.ps1`.

A remote test result is evidence for the remote commit only. Print the remote
HEAD/tree (`-Identity`) and never attribute it to a different local checkout.
