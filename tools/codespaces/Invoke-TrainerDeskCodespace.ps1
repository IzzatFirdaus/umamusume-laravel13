#Requires -Version 7
<#
.SYNOPSIS
Run commands in the existing Trainer Desk Codespace and report the exact remote exit code.

.DESCRIPTION
`gh codespace ssh` does not propagate the remote process exit code: a remote
`exit 7` gives gh exit 1. This wrapper runs the command in a child shell that
prints a per-invocation completion record carrying the real status, then
validates that record.

  - Exactly one valid record            -> returns the remote exit code.
  - No record (transport or crash)      -> throws.
  - Malformed, duplicate or out of range -> throws.
  - Record contradicts transport exit  -> throws.

This is general remote command execution, not a read-only tool: whatever
Command does happens in the Codespace. It never creates, stops or rebuilds a
Codespace. It never changes billing settings; -Start may start a stopped
Codespace, which resumes compute billing.

.PARAMETER Codespace
Exact Codespace name. Omit to discover one matching -Repository only.
An explicit name is validated to belong to -Repository.

.PARAMETER Repository
Repository filter, default IzzatFirdaus/umamusume-laravel13.

.PARAMETER Workdir
Remote working directory, default /workspaces/umamusume-laravel13.

.PARAMETER Start
Permit starting a Codespace that is not Available. Without it a stopped
Codespace is refused (starting resumes compute billing).

.PARAMETER Interactive
Open an interactive SSH shell instead of running Command.

.PARAMETER Identity
Print the remote HEAD, tree and full `git status -sb` before Command.

.PARAMETER Command
Remote command to run (non-interactive).

.EXAMPLE
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Command "git status -sb"

.EXAMPLE
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Identity -Command "node -v"

.EXAMPLE
pwsh -File tools/codespaces/Invoke-TrainerDeskCodespace.ps1 -Interactive
#>
[CmdletBinding(DefaultParameterSetName = 'Command')]
param(
    [string] $Codespace,
    [string] $Repository = 'IzzatFirdaus/umamusume-laravel13',
    [string] $Workdir = '/workspaces/umamusume-laravel13',
    [switch] $Start,
    [switch] $Interactive,
    [switch] $Identity,
    # Non-interactive deadline in seconds; 0 means unbounded. Interactive
    # sessions ignore it and stay fully interactive.
    [int] $TimeoutSeconds = 0,
    [Parameter(ParameterSetName = 'Command', Position = 0)]
    [string] $Command
)

$ErrorActionPreference = 'Stop'

function Get-Gh {
    $gh = Get-Command gh -CommandType Application -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($null -eq $gh) { throw 'gh was not found on PATH.' }
    $gh.Source
}

function Resolve-Codespace {
    param([string] $Gh, [string] $Explicit, [string] $Repo)

    if ($Explicit) {
        $actual = (& $Gh codespace view -c $Explicit --json repository -q '.repository' 2>$null)
        if ($LASTEXITCODE -ne 0 -or -not $actual) { throw "Codespace '$Explicit' was not found." }
        if ([string]$actual -ne $Repo) { throw "Codespace '$Explicit' belongs to '$actual', not '$Repo'." }
        return $Explicit
    }

    $rows = & $Gh codespace list --repo $Repo --json name,state 2>$null | ConvertFrom-Json
    if ($LASTEXITCODE -ne 0) { throw "gh codespace list failed for $Repo." }
    $rows = @($rows)
    if ($rows.Count -eq 0) { throw "No Codespace found for $Repo. This utility never creates one." }
    if ($rows.Count -gt 1) {
        throw "Multiple Codespaces match ${Repo}: $(($rows.name) -join ', '). Pass -Codespace explicitly."
    }
    $rows[0].name
}

function Assert-CodespaceAvailable {
    param([string] $Gh, [string] $Name, [bool] $AllowStart)
    $state = [string](& $Gh codespace view -c $Name --json state -q '.state' 2>$null)
    if ($state -eq 'Available') { return }
    if (-not $AllowStart) {
        throw "Codespace '$Name' is '$state'. Pass -Start to start it (starting resumes compute billing)."
    }
}

# Runs one remote command and returns @{ Output; ExitCode; GhExit }. ExitCode is
# the validated remote status, never gh's own process exit code. With
# -TimeoutSeconds the gh child is killed on deadline. Killing the local SSH
# client does NOT prove the remote children stopped: a remote process can
# outlive the client, so a timeout is reported as TIMEOUT, distinct from a
# remote failure.
function Invoke-Remote {
    param([string] $Gh, [string] $Name, [string] $Script, [int] $TimeoutSeconds = 0)

    $nonce = [guid]::NewGuid().ToString('N')
    $done = "__TD_DONE_$nonce"
    # Single-quoted here-string: no local expansion. The command runs in a
    # subshell, so its own `exit` cannot end the completion protocol. The
    # leading newline keeps a final line without a trailing newline from
    # swallowing the record. pipefail is the GitHub Actions bash default and
    # surfaces a failing pipeline stage instead of only the last one.
    $wrapped = @"
set -o pipefail
(
$Script
)
__td_rc=`$?
printf '\n%s %s\n' '$done' "`$__td_rc"
"@
    # Base64 avoids every layer of quoting between PowerShell, gh and the remote shell.
    $payload = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes($wrapped))
    $remote = "printf '%s' '$payload' | base64 -d | bash"

    if ($TimeoutSeconds -gt 0) {
        $psi = [Diagnostics.ProcessStartInfo]::new($Gh)
        foreach ($a in @('codespace', 'ssh', '-c', $Name, '--', $remote)) { $psi.ArgumentList.Add($a) }
        $psi.RedirectStandardOutput = $true
        $psi.RedirectStandardError = $true
        $psi.UseShellExecute = $false
        $psi.StandardOutputEncoding = [Text.Encoding]::UTF8
        $psi.StandardErrorEncoding = [Text.Encoding]::UTF8
        # Own process group is not available cross-platform; only this child is killed.
        $proc = [Diagnostics.Process]::Start($psi)
        $outTask = $proc.StandardOutput.ReadToEndAsync()
        $errTask = $proc.StandardError.ReadToEndAsync()
        if (-not $proc.WaitForExit($TimeoutSeconds * 1000)) {
            try { $proc.Kill($true) } catch { }
            throw "TIMEOUT: remote command exceeded $TimeoutSeconds s. The local SSH client was killed; this does not prove every remote child process stopped."
        }
        $proc.WaitForExit()
        $lines = @((($outTask.Result + "`n" + $errTask.Result) -split "`r?`n") | Where-Object { $_ -ne '' })
        $ghExit = $proc.ExitCode
    } else {
        $lines = & $Gh codespace ssh -c $Name -- $remote 2>&1
        $ghExit = $LASTEXITCODE
    }

    $body = @($lines | ForEach-Object { [string] $_ })
    $prefix = "__TD_DONE_$nonce"
    $valid = @()
    $malformed = @()
    foreach ($line in $body) {
        $trimmed = $line.Trim()
        if (-not $trimmed.StartsWith($prefix)) { continue }
        if ($trimmed -match "^$prefix (\d{1,3})$" -and [int]$Matches[1] -le 255) {
            $valid += $trimmed
        } else {
            $malformed += $trimmed
        }
    }

    if ($malformed.Count -gt 0) {
        throw "Malformed completion record(s): $($malformed -join '; '). Output:`n$($body -join "`n")"
    }
    if ($valid.Count -eq 0) {
        $kind = if ($ghExit -ne 0) { "transport failure or remote crash (gh exit $ghExit)" } else { "remote shell ended without a completion record (gh exit 0: remote crash or abort)" }
        throw "No completion record: $kind. Output:`n$($body -join "`n")"
    }
    if ($valid.Count -gt 1) {
        throw "Completion record appears $($valid.Count) times; status cannot be attributed. Output:`n$($body -join "`n")"
    }

    $code = [int]([regex]::Match($valid[0], "^$prefix (\d{1,3})$").Groups[1].Value)
    # The record is the only carrier of the remote status: the remote pipeline
    # exits with its last stage (bash, which normally ends 0), and gh collapses
    # every remote failure to 1 (measured: remote 2, 7, 42, 255 all give gh 1).
    # So gh 0 with a nonzero record is normal. A nonzero transport exit WITH a
    # complete record is contradictory (truncated stream or partial delivery)
    # and fails closed; a nonzero transport exit without a record is a
    # transport failure, handled above.
    if ($ghExit -ne 0) {
        throw "Completion record says $code but the transport exited $ghExit; evidence is contradictory. Output:`n$($body -join "`n")"
    }

    $markerAt = [array]::IndexOf($body, ($body | Where-Object { $_.Trim() -eq $valid[0] } | Select-Object -First 1))
    $output = if ($markerAt -gt 0) { $body[0..($markerAt - 1)] } else { @() }
    # Drop the one separator newline the protocol added.
    if ($output.Count -gt 0 -and $output[-1] -eq '') { $output = if ($output.Count -gt 1) { $output[0..($output.Count - 2)] } else { @() } }

    [pscustomobject]@{ Output = $output; ExitCode = $code; GhExit = $ghExit }
}

$gh = Get-Gh
$name = Resolve-Codespace -Gh $gh -Explicit $Codespace -Repo $Repository
Assert-CodespaceAvailable -Gh $gh -Name $name -AllowStart ([bool]$Start)

if ($Interactive) {
    & $gh codespace ssh -c $name
    exit $LASTEXITCODE
}

if (-not $Command) { throw 'Pass -Command or -Interactive.' }

$quotedWorkdir = "'" + ($Workdir -replace "'", "'\''") + "'"
$script = "cd $quotedWorkdir || { echo 'WORKDIR-MISSING: $Workdir' >&2; exit 125; }"
if ($Identity) {
    $script += "`nprintf 'HEAD=%s\n' `"`$(git rev-parse HEAD)`""
    $script += "`nprintf 'TREE=%s\n' `"`$(git rev-parse HEAD^{tree})`""
    $script += "`ngit status -sb"
}
$script += "`n$Command"

$result = Invoke-Remote -Gh $gh -Name $name -Script $script -TimeoutSeconds $TimeoutSeconds
$result.Output
exit $result.ExitCode
