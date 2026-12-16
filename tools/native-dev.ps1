[CmdletBinding()]
param(
    [switch] $CheckOnly
)

$ErrorActionPreference = 'Stop'

if (!$IsWindows) { throw 'NativePHP development requires PowerShell 7 on Windows.' }

function Get-Checked([string] $Name) {
    $command = Get-Command $Name -CommandType Application -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($null -eq $command) { throw "$Name was not found on PATH." }
    $command.Source
}

function Get-Shown([string] $Text) {
    if ($null -eq $Text) { '<unset>' } elseif ($Text -ceq '') { '<set, empty>' } else { $Text }
}

$root = Split-Path -Parent $PSScriptRoot
Push-Location -LiteralPath $root
try {
    $php = Get-Checked 'php.exe'
    $node = Get-Checked 'node.exe'
    $npm = Get-Checked 'npm.cmd'

    $phpLine = (& $php -r 'echo PHP_MAJOR_VERSION,".",PHP_MINOR_VERSION," ",PHP_INT_SIZE === 8 ? "x64" : "x86";')
    if ($LASTEXITCODE -ne 0) { throw 'php.exe did not run.' }
    $nodeLine = (& $node --version).Trim()
    $npmLine = (& $npm --version).Trim()
    $electronAsNode = [Environment]::GetEnvironmentVariable('ELECTRON_RUN_AS_NODE', 'Process')

    "php      $php  ($phpLine)"
    "node     $node  ($nodeLine)"
    "npm      $npm  ($npmLine)"
    "electron-node ELECTRON_RUN_AS_NODE=$(Get-Shown $electronAsNode)"
    "scaffold $root\nativephp\electron  ($(@(Test-Path -LiteralPath 'nativephp/electron/node_modules') ? 'dependencies present' : 'FIRST RUN: native:run installs dependencies'))"

    if ($phpLine -ne '8.5 x64') { throw 'NativePHP development on Windows uses PHP 8.5 x64.' }
    if ($nodeLine -notmatch '^v2[4-9]\.') { throw 'NativePHP development uses Node 24 or newer.' }
    if (Test-Path -LiteralPath 'nativephp/electron/node_modules') {
        # A half-finished electron install still exits 0 from npm, then electron-vite reports
        # "Electron uninstall" because path.txt and the binary are missing.
        $marker = 'nativephp/electron/node_modules/electron/path.txt'
        $binary = if (Test-Path -LiteralPath $marker) {
            Join-Path 'nativephp/electron/node_modules/electron/dist' (Get-Content -LiteralPath $marker -Raw).Trim()
        }
        if (!$binary -or !(Test-Path -LiteralPath $binary)) {
            Write-Warning 'The Electron runtime is incomplete (path.txt or the binary is missing). Remove nativephp/electron/node_modules/electron and rerun so npm reinstalls it.'
        }
    }
    if (!(Test-Path -LiteralPath 'public/build/manifest.json')) {
        Write-Warning 'public/build/manifest.json is missing; run npm run build first if the window renders unstyled.'
    }
    if ($CheckOnly) { 'Ready: prerequisites checked, nothing launched.'; return }

    if ($null -ne $electronAsNode) {
        Remove-Item -LiteralPath 'Env:ELECTRON_RUN_AS_NODE'
        'Removed ELECTRON_RUN_AS_NODE from this process only.'
    }
    # electron-vite resolves "#plugin" to electron-plugin/dist/index.js; native:run installs
    # dependencies but never compiles the plugin, so a fresh scaffold dies before Electron starts.
    if (!(Test-Path -LiteralPath 'nativephp/electron/electron-plugin/dist/index.js')) {
        'Compiling the Electron plugin (npm run plugin:build)...'
        Push-Location -LiteralPath 'nativephp/electron'
        try {
            & $npm run plugin:build
            if ($LASTEXITCODE -ne 0) { throw "plugin:build exited with $LASTEXITCODE." }
        } finally { Pop-Location }
    }
    & $php artisan native:run @args
    $exit = $LASTEXITCODE
    if ($exit -ne 0) { throw "native:run exited with $exit." }
} finally { Pop-Location }
