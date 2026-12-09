[CmdletBinding()]
param(
    [Parameter(Mandatory)][string] $SourceRoot,
    [Parameter(Mandatory)][ValidatePattern('^[0-9a-f]{40}$')][string] $CandidateTree,
    [string] $NodeExecutable,
    [string] $NpmCli
)

$ErrorActionPreference = 'Stop'
$PSNativeCommandUseErrorActionPreference = $false
if (!$IsWindows) { throw 'NativePHP Windows packaging requires PowerShell 7 on Windows.' }

function Invoke-Checked([scriptblock] $Command) {
    & $Command
    if ($LASTEXITCODE -ne 0) { throw "Build dependency or command exited with $LASTEXITCODE." }
}

function Get-Sha256([string] $Path) {
    (Get-FileHash -LiteralPath $Path -Algorithm SHA256).Hash.ToLowerInvariant()
}

function Get-RegularTree([string] $Path) {
    $items = @(Get-ChildItem -LiteralPath $Path -Force -Recurse)
    if ($items | Where-Object { $_.Attributes -band [IO.FileAttributes]::ReparsePoint }) {
        throw 'A link or reparse point was found in the build input or package output.'
    }
    $items | Where-Object { !$_.PSIsContainer }
}

$root = Get-Item -LiteralPath $SourceRoot
for ($parent = $root; $null -ne $parent; $parent = $parent.Parent) {
    if ($parent.Attributes -band [IO.FileAttributes]::ReparsePoint) {
        throw 'Build source must be on a real path without reparse points.'
    }
}
$receiptPath = "$($root.FullName).source.json"
$receiptItem = Get-Item -LiteralPath $receiptPath
if ($receiptItem.Attributes -band [IO.FileAttributes]::ReparsePoint) { throw 'Source receipt is redirected.' }
$source = Get-Content -LiteralPath $receiptPath -Raw | ConvertFrom-Json -AsHashtable
if ($source.candidateTree -cne $CandidateTree) { throw 'Source receipt belongs to another candidate.' }
$files = @(Get-RegularTree $root.FullName)
if ($files.Count -ne $source.sourceFiles.Count) { throw 'Build input contains missing or unexpected files.' }
foreach ($file in $files) {
    $relative = [IO.Path]::GetRelativePath($root.FullName, $file.FullName).Replace('\', '/')
    if (!$source.sourceFiles.Contains($relative) -or (Get-Sha256 $file.FullName) -cne $source.sourceFiles[$relative]) {
        throw "Build input differs from source receipt at $relative."
    }
}

# Define the build environment before any framework bootstrap. No .env is read from the checkout.
$allowed = 'Path', 'SystemRoot', 'windir', 'ComSpec', 'PATHEXT', 'ProgramFiles', 'ProgramFiles(x86)',
    'ProgramW6432', 'SystemDrive', 'APPDATA', 'LOCALAPPDATA', 'USERPROFILE', 'TEMP', 'TMP',
    'OS', 'PROCESSOR_ARCHITECTURE', 'NUMBER_OF_PROCESSORS', 'GITHUB_RUN_ID'
Get-ChildItem Env: | Where-Object { $_.Name -notin $allowed } | ForEach-Object {
    Remove-Item -LiteralPath "Env:$($_.Name)"
}
$env:COMPOSER_HOME = Join-Path $root.Parent.FullName 'composer-home'
$env:NPM_CONFIG_USERCONFIG = Join-Path $root.Parent.FullName 'empty-npmrc'
$env:NPM_CONFIG_GLOBALCONFIG = Join-Path $root.Parent.FullName 'empty-global-npmrc'
$env:NPM_CONFIG_CACHE = Join-Path $root.Parent.FullName 'npm-cache'
$env:ELECTRON_CACHE = Join-Path $root.Parent.FullName 'electron-cache'
$env:ELECTRON_BUILDER_CACHE = Join-Path $root.Parent.FullName 'electron-builder-cache'
foreach ($path in @($env:COMPOSER_HOME, $env:NPM_CONFIG_USERCONFIG, $env:NPM_CONFIG_GLOBALCONFIG)) {
    if (Test-Path -LiteralPath $path) { throw 'Build tool configuration must use a fresh private location.' }
}
New-Item -ItemType Directory -Path $env:COMPOSER_HOME | Out-Null
New-Item -ItemType File -Path $env:NPM_CONFIG_USERCONFIG, $env:NPM_CONFIG_GLOBALCONFIG | Out-Null
if ([bool]$NodeExecutable -ne [bool]$NpmCli) { throw 'Supply both NodeExecutable and NpmCli to override Windows command resolution.' }
if ($NodeExecutable) {
    $nodeItem = Get-Item -LiteralPath $NodeExecutable
    $npmItem = Get-Item -LiteralPath $NpmCli
    if ($nodeItem.Name -cne 'node.exe' -or $npmItem.Name -cne 'npm-cli.js') { throw 'Unexpected Node or npm entry point.' }
    $shimDir = Join-Path $root.Parent.FullName 'tool-shims'
    New-Item -ItemType Directory -Path $shimDir | Out-Null
    $env:E1_NODE_EXE = $nodeItem.FullName
    $env:E1_NPM_CLI = $npmItem.FullName
    @('@echo off', '"%E1_NODE_EXE%" "%E1_NPM_CLI%" %*') |
        Set-Content -LiteralPath (Join-Path $shimDir 'npm.cmd') -Encoding ascii
    $env:Path = "$shimDir;$($nodeItem.DirectoryName);$env:Path"
}

Push-Location -LiteralPath $root.FullName
try {
    $node = Get-Command node.exe -CommandType Application | Select-Object -First 1
    $php = Get-Command php.exe -CommandType Application | Select-Object -First 1
    if ((& $node.Source --version) -notmatch '^v24\.' -or (& $php.Source -r 'echo PHP_MAJOR_VERSION,".",PHP_MINOR_VERSION,"-",PHP_INT_SIZE;') -ne '8.5-8') {
        throw 'The approved Windows build uses Node 24 and x64 PHP 8.5.'
    }
    if ((& npm.cmd --version) -notmatch '^11\.') { throw 'The locked NativePHP npm setup requires npm 11.' }

    $env:NATIVEPHP_APP_VERSION = '3.0.0'
    $env:NATIVEPHP_UPDATER_ENABLED = 'false'
    $key = [Convert]::ToBase64String([Security.Cryptography.RandomNumberGenerator]::GetBytes(32))
    @(
        'APP_NAME="Trainer Desk"'
        'APP_ENV=production'
        "APP_KEY=base64:$key"
        'APP_DEBUG=false'
        'APP_URL=http://127.0.0.1'
        'INERTIA_SSR_ENABLED=false'
        'DB_CONNECTION=sqlite'
        'SESSION_DRIVER=file'
        'CACHE_STORE=file'
        'QUEUE_CONNECTION=sync'
        'NATIVEPHP_APP_VERSION=3.0.0'
        'NATIVEPHP_UPDATER_ENABLED=false'
        'NATIVEPHP_NSIS_DELETE_APP_DATA=false'
    ) | Set-Content -LiteralPath .env -Encoding ascii

    Invoke-Checked { composer install --no-dev --prefer-dist --no-interaction --no-progress }
    Invoke-Checked { npm.cmd ci }
    Invoke-Checked { npm.cmd run build }
    if (!(Test-Path -LiteralPath 'public/build/manifest.json' -PathType Leaf)) { throw 'Vite manifest was not generated.' }

    Push-Location -LiteralPath 'nativephp/electron'
    try {
        Invoke-Checked { npm.cmd ci }
        Invoke-Checked { npm.cmd run plugin:build }
    } finally { Pop-Location }

    Remove-Item Env:ELECTRON_RUN_AS_NODE -ErrorAction SilentlyContinue
    if ($null -ne [Environment]::GetEnvironmentVariable('ELECTRON_RUN_AS_NODE', 'Process')) {
        throw 'ELECTRON_RUN_AS_NODE must be absent from the packaging process.'
    }
    Invoke-Checked { composer run pre-native-build --no-interaction }
    Invoke-Checked { & $php.Source artisan native:build win x64 --no-interaction }

    $dist = Join-Path $root.FullName 'nativephp/electron/dist'
    $unpacked = Join-Path $dist 'win-unpacked'
    # native:build runs the configured prebuild (config/nativephp.php 'npm run build'), which rewrites
    # public/build after line 112. Measure the assets from the final Vite output, not the earlier one.
    $assets = Get-Sha256 'public/build/manifest.json'
    $sourceAssets = [ordered]@{}
    foreach ($asset in @(Get-RegularTree (Join-Path $root.FullName 'public/build') | Sort-Object FullName)) {
        $relative = [IO.Path]::GetRelativePath((Join-Path $root.FullName 'public/build'), $asset.FullName).Replace('\', '/')
        $sourceAssets[$relative] = Get-Sha256 $asset.FullName
    }
    $installer = Get-Item -LiteralPath (Join-Path $dist 'Trainer Desk-3.0.0-setup.exe')
    $exe = Get-Item -LiteralPath (Join-Path $unpacked 'trainer-desk.exe')
    $bundledPhp = Get-Item -LiteralPath (Join-Path $unpacked 'resources/build/php/php.exe')
    $asar = Get-Item -LiteralPath (Join-Path $unpacked 'resources/app.asar')
    $manifest = Join-Path $unpacked 'resources/build/app/public/build/manifest.json'
    foreach ($binary in @($installer, $exe)) {
        if ($binary.Length -le 0 -or $binary.VersionInfo.ProductVersion -notmatch '^3\.0\.0(?:\.0)?$') {
            throw 'Expected a fresh Windows binary with product version 3.0.0.'
        }
    }
    if ($bundledPhp.Length -le 0 -or $asar.Length -le 0 -or (Get-Sha256 $manifest) -cne $assets) {
        throw 'Packaged PHP, Electron bundle or Vite manifest is missing or mismatched.'
    }
    $packagedAssets = @(Get-RegularTree (Split-Path -Parent $manifest))
    if ($packagedAssets.Count -ne $sourceAssets.Count) { throw 'Packaged asset set is incomplete or unexpected.' }
    foreach ($asset in $packagedAssets) {
        $relative = [IO.Path]::GetRelativePath((Split-Path -Parent $manifest), $asset.FullName).Replace('\', '/')
        if (!$sourceAssets.Contains($relative) -or (Get-Sha256 $asset.FullName) -cne $sourceAssets[$relative]) {
            throw 'Packaged production assets do not match the fresh Vite build.'
        }
    }
    $prohibited = '/(?:advisor-index|backups|snapshots|agent-sessions|\.scratch-uma|\.worktrees)(?:/|$)|/public/hot$|\.(?:sqlite[\w-]*|db(?:-\w+)?|bak|backup|pem|key|pfx|p12)$'
    $bundleFiles = @(Get-RegularTree $unpacked)
    foreach ($file in $bundleFiles) {
        $relative = [IO.Path]::GetRelativePath($unpacked, $file.FullName).Replace('\', '/')
        if ($relative -ceq 'resources/build/cacert.pem') { continue }
        if ($relative -match $prohibited -or
            $relative -match '(^|/)(app-update\.yml|\.env\..+|config\.php\.cached)$' -or
            $relative -ceq 'resources/build/app/bootstrap/cache/config.php' -or
            ($file.Name -eq '.env' -and $relative -cne 'resources/build/app/.env')) {
            throw "Prohibited package path: $relative"
        }
    }
    $packagedEnv = Get-Content -LiteralPath (Join-Path $unpacked 'resources/build/app/.env')
    if ($packagedEnv -notcontains 'NATIVEPHP_UPDATER_ENABLED=false' -or
        $packagedEnv -match '^(?:DATABASE_URL|DB_URL|DB_DATABASE|NATIVEPHP_SECRET|NIGHTWATCH_TOKEN)\s*=') {
        throw 'Packaged environment contains an unexpected database, secret, or updater setting.'
    }
    @{
        candidateTree = $CandidateTree
        version = '3.0.0'
        runId = $env:GITHUB_RUN_ID
        installerSha256 = Get-Sha256 $installer.FullName
        installerSize = $installer.Length
        executableSha256 = Get-Sha256 $exe.FullName
        executableSize = $exe.Length
        phpSha256 = Get-Sha256 $bundledPhp.FullName
        asarSha256 = Get-Sha256 $asar.FullName
        assetsSha256 = $assets
        assets = $sourceAssets
        appEnvSha256 = Get-Sha256 (Join-Path $unpacked 'resources/build/app/.env')
        sourceReceiptSha256 = Get-Sha256 $receiptPath
        composerLockSha256 = Get-Sha256 'composer.lock'
        appNpmLockSha256 = Get-Sha256 'package-lock.json'
        electronNpmLockSha256 = Get-Sha256 'nativephp/electron/package-lock.json'
    } | ConvertTo-Json | Set-Content -LiteralPath (Join-Path $dist 'e1-build-receipt.json') -Encoding utf8NoBOM
    Write-Host 'Trainer Desk 3.0.0 build artifacts and build receipt verified.'
} finally { Pop-Location }
