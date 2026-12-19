#Requires -Version 7
<#
.SYNOPSIS
Run commands in the existing Trainer Desk Codespace and report the exact remote exit code.

.DESCRIPTION
`gh codespace ssh` does not propagate the remote process exit code: a remote
`exit 7` gives gh exit 1. This wraps the remote command so it prints a unique
completion marker carrying the real status, then validates that marker.

  - Exactly one valid marker  -> returns the remote exit code.
  - No marker / malformed     -> throws (transport failure or remote crash).
  - Duplicate marker          -> throws (cannot attribute the status).

It never creates, stops or rebuilds a Codespace, and never changes billing.

.PARAMETER Codespace
Exact Codespace name. Omit to discover one matching -Repository only.

.PARAMETER Repository
Repository filter, default IzzatFirdaus/umamusume-laravel13, for discovery.

.PARAMETER Workdir
Remote working directory, default /workspaces/umamusume-laravel13.

.PARAMETER Interactive
Open an interactive SSH shell instead of running Command.

.PARAMETER Identity
Prefix output with the remote HEAD, tree and short status before Command.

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
    [switch] $Interactive,
    [switch] $Identity,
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
    if ($Explicit) { return $Explicit }
    $rows = & $Gh codespace list --repo $Repo --json name,state 2>$null | ConvertFrom-Json
    if ($LASTEXITCODE -ne 0) { throw "gh codespace list failed for $Repo." }
    $rows = @($rows)
    if ($rows.Count -eq 0) { throw "No Codespace found for $Repo. This utility never creates one." }
    if ($rows.Count -gt 1) {
        throw "Multiple Codespaces match ${Repo}: $(($rows.name) -join ', '). Pass -Codespace explicitly."
    }
    $rows[0].name
}

# Runs one remote command and returns @{ Output; ExitCode }. ExitCode is the
# validated remote status, never gh's own process exit code.
function Invoke-Remote {
    param([string] $Gh, [string] $Name, [string] $Script)

    $nonce = [guid]::NewGuid().ToString('N')
    $done = "__TD_DONE_$nonce"
    # Single-quoted here-string: no local expansion. The trailing sentinel
    # carries $? (the last command's status) exactly once.
    $wrapped = @"
$Script
__td_rc=`$?
printf '%s %s\n' '$done' "`$__td_rc"
"@
    # Base64 avoids every layer of quoting between PowerShell, gh and the remote shell.
    $payload = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes($wrapped))
    $lines = & $Gh codespace ssh -c $Name -- "printf '%s' '$payload' | base64 -d | bash" 2>&1
    $ghExit = $LASTEXITCODE

    $text = @($lines | ForEach-Object { [string] $_ })
    $body = $text
    $markers = @($body | Where-Object { $_.Trim() -match "^$done (\d+)$" })
    if ($markers.Count -eq 0) {
        throw "Remote completion marker missing (transport failure or remote crash; gh exit $ghExit). Output:`n$($body -join "`n")"
    }
    if ($markers.Count -gt 1) {
        throw "Remote completion marker appears $($markers.Count) times; status cannot be attributed. Output:`n$($body -join "`n")"
    }
    $markerAt = [array]::IndexOf($body, $markers[0])
    $output = if ($markerAt -gt 0) { $body[0..($markerAt - 1)] } else { @() }
    $code = [int]([regex]::Match($markers[0].Trim(), "^$done (\d+)$").Groups[1].Value)

    [pscustomobject]@{ Output = $output; ExitCode = $code }
}

$gh = Get-Gh
$name = Resolve-Codespace -Gh $gh -Explicit $Codespace -Repo $Repository

if ($Interactive) {
    & $gh codespace ssh -c $name
    exit $LASTEXITCODE
}

if (-not $Command) { throw 'Pass -Command or -Interactive.' }

$quotedWorkdir = "'" + ($Workdir -replace "'", "'\''") + "'"
$script = "cd $quotedWorkdir || exit 125"
if ($Identity) {
    $script += "`nprintf 'HEAD=%s\n' `"`$(git rev-parse HEAD)`""
    $script += "`nprintf 'TREE=%s\n' `"`$(git rev-parse HEAD^{tree})`""
    $script += "`ngit status -sb | head -5"
}
$script += "`n$Command"

$result = Invoke-Remote -Gh $gh -Name $name -Script $script
$result.Output
exit $result.ExitCode
