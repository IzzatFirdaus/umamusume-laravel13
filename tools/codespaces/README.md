# Codespaces remote execution

`Invoke-TrainerDeskCodespace.ps1` runs commands in the existing Trainer Desk
Codespace (`trainerdesk-laravel13-4j75496grrqwh79r5`) and reports the exact
remote exit code.

## Why a wrapper exists

`gh codespace ssh` does not propagate the remote process exit code: a remote
`exit 7` yields gh exit 1. The wrapper appends a per-invocation completion
marker carrying the remote status and validates it:

- exactly one valid marker: the remote exit code is returned
- no marker (transport failure, remote crash): the wrapper throws
- duplicate markers: the wrapper throws

The command travels to the remote shell as a base64 payload, so quoting
survives PowerShell, gh and bash, and local variables cannot be expanded into
the remote script.

The utility never creates, stops or rebuilds a Codespace and never changes
billing settings.

## Usage

PowerShell 7 on Windows:

```powershell
# identity and status
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Command "git status -sb"

# HEAD, tree, status before the command
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Identity -Command "node -v"

# quality gate in the Codespace
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Command "cd /workspaces/umamusume-laravel13 && php vendor/bin/phpstan analyse --no-progress --memory-limit=1G"

# interactive shell
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Interactive
```

Qoder Desktop or another local agent: run the same command through its
PowerShell tool, e.g.
`pwsh -NoProfile -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Command "php artisan test --compact"`.

Parameters: `-Codespace` (exact name; omit to discover one matching
`-Repository`), `-Repository` (default `IzzatFirdaus/umamusume-laravel13`),
`-Workdir` (default `/workspaces/umamusume-laravel13`), `-Command`,
`-Interactive`, `-Identity`.

## Verification performed

Against the live Codespace at `8774fcc6`: exit codes 0, 1, 7 and 42 round-trip
exactly; remote working directory, Node 24.24.0, PHP 8.5.13 and git SHA are
reported from the remote, not locally; quoted arguments with spaces survive;
a failing remote command returns its own code (2 for a missing path); a shell
that dies before the marker fails closed.

A remote test result is evidence for the remote commit only. Print the remote
HEAD/tree (`-Identity`) and never attribute it to a different local checkout.
