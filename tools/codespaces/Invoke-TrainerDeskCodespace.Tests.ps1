# Regression tests for Invoke-TrainerDeskCodespace.ps1. Real remote shell checks
# run against the live Codespace; transport and record-shape cases use a fake
# `gh` that decodes the utility's own payload, so the marker nonce is real.
# Usage: pwsh -NoProfile -File tools/codespaces/Invoke-TrainerDeskCodespace.Tests.ps1 [-Codespace <name>]
param(
    [string] $Codespace = 'trainerdesk-laravel13-4j75496grrqwh79r5',
    [string] $Repository = 'IzzatFirdaus/umamusume-laravel13'
)
$ErrorActionPreference = 'Continue'
$util = Join-Path $PSScriptRoot 'Invoke-TrainerDeskCodespace.ps1'
$script:pass = 0
$script:fail = 0

function Case([string] $name, [bool] $ok, [string] $detail = '') {
    if ($ok) { $script:pass++ } else { $script:fail++ }
    '{0} {1} {2}' -f ($(if ($ok) { 'PASS' } else { 'FAIL' })), $name, $detail
}

function Run-Util {
    param([string[]] $Arguments, [string] $PathPrefix = '')
    if ($PathPrefix) {
        $old = $env:PATH
        $env:PATH = $PathPrefix + [IO.Path]::PathSeparator + $old
        try { $out = & pwsh -NoProfile -File $util @Arguments 2>&1; $code = $LASTEXITCODE }
        finally { $env:PATH = $old }
    } else {
        $out = & pwsh -NoProfile -File $util @Arguments 2>&1; $code = $LASTEXITCODE
    }
    [pscustomobject]@{ Out = (@($out | ForEach-Object { "$_" }) -join "`n"); Code = $code }
}

# Fake gh: a Node script sees arguments intact (a PowerShell shim misbinds
# `-c`/`--`), and decodes the utility's own payload to learn the real nonce.
$shim = Join-Path ([IO.Path]::GetTempPath()) ("fake-gh-" + [guid]::NewGuid().ToString('N'))
New-Item -ItemType Directory -Path $shim | Out-Null
Copy-Item -LiteralPath (Join-Path $PSScriptRoot 'fake-gh.test.js') -Destination $shim
Set-Content -LiteralPath (Join-Path $shim 'gh.cmd') -Value '@node "%~dp0fake-gh.test.js" %*'

function Run-Fake {
    param([string[]] $Arguments, [hashtable] $Env = @{})
    foreach ($k in $Env.Keys) { Set-Item -Path "Env:$k" -Value $Env[$k] }
    try { Run-Util -Arguments $Arguments -PathPrefix $shim }
    finally { foreach ($k in $Env.Keys) { Remove-Item "Env:$k" -ErrorAction SilentlyContinue } }
}

try {
    # --- Real remote shell ---
    # (exit N) returns N from a subshell and also proves a direct exit cannot
    # terminate the completion protocol.
    foreach ($rc in 0, 1, 7, 42) {
        $r = Run-Util @('-Codespace', $Codespace, '-Command', "(exit $rc)")
        Case "direct-exit-$rc" ($r.Code -eq $rc) "observed=$($r.Code)"
    }
    $r = Run-Util @('-Codespace', $Codespace, '-Command', 'bash -c "exit 42"')
    Case 'child-process-42' ($r.Code -eq 42) "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-Command', 'false | tail -1')
    Case 'pipefail-false-tail' ($r.Code -eq 1) "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-Command', "printf 'no-newline'")
    Case 'no-trailing-newline' ($r.Code -eq 0 -and $r.Out -match 'no-newline') "observed=$($r.Code)"
    # Exit status of a failing command with stderr output. gh relays remote
    # stderr only intermittently (measured 1 of 4 runs), so the text is not
    # asserted; the status is.
    $r = Run-Util @('-Codespace', $Codespace, '-Command', 'echo to-stderr >&2; exit 3')
    Case 'stderr-exit-status' ($r.Code -eq 3) "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-Command', "printf '%s|' 'a b' ""c d"" ""it's""")
    Case 'quoted-and-apostrophe' ($r.Code -eq 0 -and $r.Out -match "a b\|c d\|it's") "observed=$($r.Code) out=$($r.Out)"
    $r = Run-Util @('-Codespace', $Codespace, '-Command', 'ls /nonexistent-td-path')
    Case 'remote-failure' ($r.Code -eq 2) "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-Workdir', '/nonexistent', '-Command', 'true')
    Case 'invalid-workdir' ($r.Code -eq 125) "observed=$($r.Code)"
    $r = Run-Util @('-Codespace', $Codespace, '-Identity', '-Command', 'true')
    Case 'identity' ($r.Code -eq 0 -and $r.Out -match 'HEAD=' -and $r.Out -match 'TREE=') 'HEAD/TREE printed'
    $r = Run-Util @('-Codespace', $Codespace, '-Command', 'kill -9 $$')
    Case 'missing-marker-real' ($r.Code -ne 0 -and $r.Out -match 'No completion record') "observed=$($r.Code)"

    # --- Fake transport (record shapes) ---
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
    Remove-Item Env:FAKE_MODE, Env:FAKE_REPO, Env:FAKE_STATE, Env:FAKE_LIST -ErrorAction SilentlyContinue
}

"RESULT pass=$script:pass fail=$script:fail"
exit $(if ($script:fail) { 1 } else { 0 })
