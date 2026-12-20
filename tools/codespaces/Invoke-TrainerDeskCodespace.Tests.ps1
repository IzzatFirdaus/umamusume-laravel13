# Regression tests for Invoke-TrainerDeskCodespace.ps1. Real remote shell checks
# run against the live Codespace; transport and record-shape cases use a fake
# `gh` that decodes the utility's own payload, so the marker nonce is real.
# Every case is bounded by -CaseTimeoutSeconds.
# Usage: pwsh -NoProfile -File tools/codespaces/Invoke-TrainerDeskCodespace.Tests.ps1 [-Codespace <name>]
param(
    [string] $Codespace = 'trainerdesk-laravel13-4j75496grrqwh79r5',
    [string] $Repository = 'IzzatFirdaus/umamusume-laravel13',
    [int] $CaseTimeoutSeconds = 120
)
$ErrorActionPreference = 'Continue'
$util = Join-Path $PSScriptRoot 'Invoke-TrainerDeskCodespace.ps1'
$script:pass = 0
$script:fail = 0
$script:results = @()

function Case([string] $name, [bool] $ok, [string] $detail = '') {
    if ($ok) { $script:pass++ } else { $script:fail++ }
    $line = '{0} {1} {2}' -f ($(if ($ok) { 'PASS' } else { 'FAIL' })), $name, $detail
    $script:results += $line
    $line
}

# Bounded child launch: kills only the pwsh child started here, never other
# gh/SSH/agent processes. Returns @{ Out; Code; TimedOut }.
function Invoke-Bounded {
    param([string[]] $Arguments, [string] $PathPrefix = '')
    $psi = [Diagnostics.ProcessStartInfo]::new('pwsh')
    $psi.ArgumentList.Add('-NoProfile'); $psi.ArgumentList.Add('-File'); $psi.ArgumentList.Add($util)
    foreach ($a in $Arguments) { $psi.ArgumentList.Add($a) }
    if ($PathPrefix) {
        $psi.Environment['PATH'] = $PathPrefix + [IO.Path]::PathSeparator + [Environment]::GetEnvironmentVariable('PATH')
    }
    foreach ($k in $script:caseEnv.Keys) { $psi.Environment[$k] = [string]$script:caseEnv[$k] }
    $psi.RedirectStandardOutput = $true
    $psi.RedirectStandardError = $true
    $psi.UseShellExecute = $false
    $proc = [Diagnostics.Process]::Start($psi)
    $outTask = $proc.StandardOutput.ReadToEndAsync()
    $errTask = $proc.StandardError.ReadToEndAsync()
    if (-not $proc.WaitForExit($CaseTimeoutSeconds * 1000)) {
        try { $proc.Kill($true) } catch { }
        return [pscustomobject]@{ Out = 'case timeout'; Code = -1; TimedOut = $true }
    }
    $proc.WaitForExit()
    $joined = @($outTask.Result, $errTask.Result) -join "`n"
    [pscustomobject]@{ Out = $joined.Trim(); Code = $proc.ExitCode; TimedOut = $false }
}

$script:caseEnv = @{}
function Run-Util {
    param([string[]] $Arguments, [string] $PathPrefix = '')
    Invoke-Bounded -Arguments $Arguments -PathPrefix $PathPrefix
}

$shim = Join-Path ([IO.Path]::GetTempPath()) ("fake-gh-" + [guid]::NewGuid().ToString('N'))
New-Item -ItemType Directory -Path $shim | Out-Null
Copy-Item -LiteralPath (Join-Path $PSScriptRoot 'fake-gh.test.js') -Destination $shim
Set-Content -LiteralPath (Join-Path $shim 'gh.cmd') -Value '@node "%~dp0fake-gh.test.js" %*'

function Run-Fake {
    param([string[]] $Arguments, [hashtable] $Env = @{})
    $script:caseEnv = $Env
    try { Run-Util -Arguments $Arguments -PathPrefix $shim }
    finally { $script:caseEnv = @{} }
}

try {
    # --- Real remote shell, bounded by the utility's own deadline ---
    # Literal exits: the remote subshell returns N directly.
    foreach ($rc in 0, 1, 7, 42) {
        $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Command', "echo probe-$rc; exit $rc")
        # Corroborate remote execution: the probe text must be present, so a
        # utility/SSH failure returning the same code cannot satisfy the case.
        Case "direct-exit-$rc" ($r.Code -eq $rc -and $r.Out -match "probe-$rc") "observed=$($r.Code) out=$($r.Out)"
    }
    # Subshell form retained: a nested shell's exit cannot end the protocol.
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Command', 'echo sub-ok; (exit 7)')
    Case 'subshell-exit-7' ($r.Code -eq 7 -and $r.Out -match 'sub-ok') "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Command', 'echo child-ok; bash -c "exit 42"')
    Case 'child-process-42' ($r.Code -eq 42 -and $r.Out -match 'child-ok') "observed=$($r.Code)"
    # pipefail: tail succeeds, false fails. Expected 1 overlaps the utility's
    # own failure code, so the successful-remote marker must be corroborated.
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Command', 'echo pipe-run; false | tail -1')
    Case 'pipefail-false-tail' ($r.Code -eq 1 -and $r.Out -match 'pipe-run') "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Command', "printf 'no-newline'")
    Case 'no-trailing-newline' ($r.Code -eq 0 -and $r.Out -match 'no-newline') "observed=$($r.Code)"
    # gh relays remote stderr only intermittently (measured 1 of 4): the status
    # is asserted, the text is not (documented limitation).
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Command', 'echo stderr-run; echo to-stderr >&2; exit 3')
    Case 'stderr-exit-status' ($r.Code -eq 3 -and $r.Out -match 'stderr-run') "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Command', "printf '%s|' 'a b' ""c d"" ""it's""")
    Case 'quoted-and-apostrophe' ($r.Code -eq 0 -and $r.Out -match "a b\|c d\|it's") "observed=$($r.Code) out=$($r.Out)"
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Command', 'ls /nonexistent-td-path')
    Case 'remote-failure' ($r.Code -eq 2) "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Workdir', '/nonexistent', '-Command', 'true')
    Case 'invalid-workdir' ($r.Code -eq 125) "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Identity', '-Command', 'true')
    Case 'identity' ($r.Code -eq 0 -and $r.Out -match 'HEAD=' -and $r.Out -match 'TREE=') 'HEAD/TREE printed'
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '90', '-Command', 'kill -9 $$')
    Case 'missing-marker-real' ($r.Code -ne 0 -and $r.Out -match 'No completion record') "observed=$($r.Code)"
    # Production deadline: a hung remote command is cut off and classified as
    # TIMEOUT, not as a remote failure.
    $r = Run-Util @('-Codespace', $Codespace, '-TimeoutSeconds', '8', '-Command', 'sleep 300')
    Case 'timeout-classified' ($r.Code -ne 0 -and $r.Out -match 'TIMEOUT') "observed=$($r.Code) out=$($r.Out)"

    # --- Fake transport (record shapes), no Codespace dependency ---
    $r = Run-Fake @('-Codespace', $Codespace, '-Command', 'true') @{ FAKE_MODE = 'duplicate' }
    Case 'duplicate-marker' ($r.Code -ne 0 -and $r.Out -match 'appears 2 times') "observed=$($r.Code)"
    $r = Run-Fake @('-Codespace', $Codespace, '-Command', 'true') @{ FAKE_MODE = 'malformed' }
    Case 'malformed-marker' ($r.Code -ne 0 -and $r.Out -match 'Malformed completion record') "observed=$($r.Code)"
    $r = Run-Fake @('-Codespace', $Codespace, '-Command', 'true') @{ FAKE_MODE = 'outofrange' }
    Case 'out-of-range' ($r.Code -ne 0 -and $r.Out -match 'Malformed completion record') "observed=$($r.Code)"
    $r = Run-Fake @('-Codespace', $Codespace, '-Command', 'true') @{ FAKE_MODE = 'missing' }
    Case 'transport-failure' ($r.Code -ne 0 -and $r.Out -match 'No completion record') "observed=$($r.Code)"
    $r = Run-Fake @('-Codespace', $Codespace, '-Command', 'true') @{ FAKE_MODE = 'contradictory' }
    Case 'record-vs-transport' ($r.Code -ne 0 -and $r.Out -match 'contradictory') "observed=$($r.Code)"
    $r = Run-Fake @('-Codespace', $Codespace, '-Command', 'true') @{ FAKE_MODE = 'crash' }
    Case 'no-record-transport-0' ($r.Code -ne 0 -and $r.Out -match 'No completion record') "observed=$($r.Code)"
    # Simulated hung transport (fake sleeps past the deadline): bounded, classified.
    $r = Run-Fake @('-Codespace', $Codespace, '-TimeoutSeconds', '5', '-Command', 'true') @{ FAKE_MODE = 'hang' }
    Case 'hung-transport-bounded' ($r.Code -ne 0 -and $r.Out -match 'TIMEOUT') "observed=$($r.Code) timedOut=$($r.TimedOut)"

    # --- Discovery and state ---
    $r = Run-Fake @('-Codespace', $Codespace, '-Repository', 'IzzatFirdaus/other-repo', '-Command', 'true') @{}
    Case 'foreign-repo-rejected' ($r.Code -ne 0 -and $r.Out -match 'belongs to') "observed=$($r.Code)"
    $r = Run-Fake @('-Command', 'true') @{ FAKE_LIST = '' }
    Case 'no-codespace' ($r.Code -ne 0 -and $r.Out -match 'No Codespace found') "observed=$($r.Code)"
    $r = Run-Fake @('-Command', 'true') @{ FAKE_LIST = '[{"name":"a","state":"Available"},{"name":"b","state":"Available"}]' }
    Case 'multiple-codespaces' ($r.Code -ne 0 -and $r.Out -match 'Multiple Codespaces') "observed=$($r.Code)"
    $r = Run-Fake @('-Codespace', $Codespace, '-Command', 'true') @{ FAKE_STATE = 'Shutdown' }
    Case 'stopped-needs-start' ($r.Code -ne 0 -and $r.Out -match 'Pass -Start') "observed=$($r.Code)"
    $r = Run-Fake @('-Codespace', $Codespace, '-Start', '-Command', 'true') @{ FAKE_STATE = 'Shutdown' }
    Case 'start-opt-in-accepted' ($r.Code -eq 0) "observed=$($r.Code)"
}
finally {
    Remove-Item -Recurse -Force -LiteralPath $shim -ErrorAction SilentlyContinue
}

"RESULT pass=$script:pass fail=$script:fail"
exit $(if ($script:fail) { 1 } else { 0 })
