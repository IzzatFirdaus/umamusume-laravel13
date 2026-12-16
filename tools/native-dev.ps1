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
    if (Test-Path -LiteralPath 'nativephp/electron/node_modules/electron') {
        # A half-finished electron install still exits 0 from npm, then electron-vite reports
        # "Electron uninstall" because path.txt or the binary is missing. Report the exact state;
        # repairing it is left to an authorised dependency operation.
        $electronDir = 'nativephp/electron/node_modules/electron'
        $marker = Join-Path $electronDir 'path.txt'
        $state = if (!(Test-Path -LiteralPath $marker)) {
            'path.txt missing'
        } else {
            $target = "$(Get-Content -LiteralPath $marker -Raw)".Trim()
            if ($target -ceq '') {
                'path.txt empty'
            } elseif ([IO.Path]::IsPathRooted($target)) {
                # Upstream writes a bare relative name (electron.exe); a rooted target is never
                # combined with or resolved against dist, even when it would land inside it.
                "path.txt invalid ($target is rooted)"
            } else {
                $resolved = [IO.Path]::GetFullPath((Join-Path (Join-Path $electronDir 'dist') $target))
                # Compare with a trailing separator so a sibling directory sharing the
                # dist prefix (dist-other\) cannot pass as a descendant of dist\.
                $distRoot = [IO.Path]::GetFullPath((Join-Path $electronDir 'dist')).TrimEnd([IO.Path]::DirectorySeparatorChar, [IO.Path]::AltDirectorySeparatorChar) + [IO.Path]::DirectorySeparatorChar
                if ($resolved -eq $distRoot) {
                    "path.txt invalid ($target does not name a file under dist)"
                } elseif (!$resolved.StartsWith($distRoot, [StringComparison]::OrdinalIgnoreCase)) {
                    "path.txt invalid ($target escapes dist)"
                } elseif (!(Test-Path -LiteralPath $resolved -PathType Leaf)) {
                    "executable missing ($target)"
                }
            }
        }
        if ($state) {
            Write-Warning "The Electron runtime is incomplete: $state. Repair it with an authorised dependency operation (npm ci in nativephp/electron); the launcher does not modify dependencies."
        }
    } else {
        Write-Warning 'nativephp/electron/node_modules/electron is absent; native:run installs dependencies on launch.'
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
