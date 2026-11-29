#requires -Version 5.1
<#
Self-check for tools/scheduler.ps1 duplicate-instance prevention (D-4).

Regression guard for the $Pid / automatic $PID collision: PowerShell variable
names are case-insensitive, so a parameter named $Pid shadows the read-only
automatic $PID and throws 'Cannot overwrite variable Pid' the moment a live PID
file exists. That made duplicate-instance prevention crash-loop instead of exit.

Runs the real script against an isolated temp PID/log path and a PHP shim, so the
real storage/scheduler.pid, storage/logs/scheduler.log and the real scheduler are
never touched. Exit 0 = all assertions hold.

    powershell.exe -NoProfile -ExecutionPolicy Bypass -File tools/verify-scheduler-pid.ps1
#>
$ErrorActionPreference = 'Stop'
$script = Join-Path $PSScriptRoot 'scheduler.ps1'
$tmp = Join-Path ([System.IO.Path]::GetTempPath()) ("scheduler-selfcheck-" + [guid]::NewGuid().ToString('N'))
New-Item -ItemType Directory -Path $tmp -Force | Out-Null

$shim = Join-Path $tmp 'php-shim.cmd'
"@echo off`r`necho shim-ok`r`nexit /b 0" | Set-Content -Path $shim -Encoding ASCII
$artisan = Join-Path $tmp 'artisan'
'<?php // shim' | Set-Content -Path $artisan -Encoding ASCII

$failures = @()

function Invoke-Scheduler {
    param([string]$Case, [scriptblock]$SeedPidFile)
    $dir = Join-Path $tmp $Case
    New-Item -ItemType Directory -Path $dir -Force | Out-Null
    $pidPath = Join-Path $dir 'scheduler.pid'
    $logPath = Join-Path $dir 'scheduler.log'
    $holder = & $SeedPidFile $pidPath
    $out = & powershell.exe -NoProfile -ExecutionPolicy Bypass -File $script `
        -PhpPath $shim -ArtisanPath $artisan -PidPath $pidPath -LogPath $logPath 2>&1
    $code = $LASTEXITCODE
    if ($holder) { Stop-Process -Id $holder.Id -Force -ErrorAction SilentlyContinue }
    [pscustomobject]@{
        Case = $Case
        Exit = $code
        Output = (([string]$out) -replace '\s+', ' ').Trim()
    }
}

function New-Holder {
    $p = Start-Process -FilePath 'powershell.exe' `
        -ArgumentList '-NoProfile', '-Command', 'Start-Sleep -Seconds 120' -PassThru -WindowStyle Hidden
    Start-Sleep -Milliseconds 700
    return $p
}

$cases = @(
    @{ Name = 'fresh'; Seed = { param($p) $null }; ExpectExit = 0; Expect = 'scheduler starting' }
    @{ Name = 'live'; Seed = {
            param($p)
            $h = New-Holder
            $start = (Get-Process -Id $h.Id).StartTime.ToString('yyyy-MM-dd HH:mm:ss')
            "$($h.Id)|$start" | Set-Content -Path $p   # Set-Content adds trailing CRLF on purpose
            $h
        }; ExpectExit = 0; Expect = 'already running as PID' }
    @{ Name = 'stale'; Seed = {
            param($p) "999999|2020-01-01 00:00:00" | Set-Content -Path $p; $null
        }; ExpectExit = 0; Expect = 'Reclaiming stale PID file' }
    @{ Name = 'reuse'; Seed = {
            param($p)
            $h = New-Holder
            "$($h.Id)|2020-01-01 00:00:00" | Set-Content -Path $p   # live PID, foreign StartTime
            $h
        }; ExpectExit = 0; Expect = 'Reclaiming stale PID file' }
)

foreach ($c in $cases) {
    $r = Invoke-Scheduler -Case $c.Name -SeedPidFile $c.Seed
    if ($r.Output -match 'Cannot overwrite variable Pid') {
        $failures += "$($c.Name): the read-only automatic PID variable is still being shadowed"
    }
    if ($r.Exit -ne $c.ExpectExit) {
        $failures += "$($c.Name): exit $($r.Exit), expected $($c.ExpectExit)"
    }
    if ($r.Output -notmatch [regex]::Escape($c.Expect)) {
        $failures += "$($c.Name): output missing '$($c.Expect)' -- got: $($r.Output)"
    }
    Write-Output ("[{0}] exit={1} {2}" -f $c.Name, $r.Exit, $r.Output)
}

Remove-Item $tmp -Recurse -Force -ErrorAction SilentlyContinue

if ($failures) {
    Write-Output ''
    $failures | ForEach-Object { Write-Output "FAIL: $_" }
    exit 1
}
Write-Output ''
Write-Output 'PASS: scheduler PID-file cases fresh/live/stale/reuse all behave.'
exit 0
