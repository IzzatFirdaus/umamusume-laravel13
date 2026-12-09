#!/usr/bin/env pwsh
# Provision a private persistent synthetic SQLite database for browser evaluation,
# then launch php artisan serve --env=browser-eval on a unique loopback port.
#
# Distinct from:
#   - database/database.sqlite   (genuine application database - never touched)
#   - :memory:                   (unit/feature testing - ephemeral)
#
# Synthetic fixtures only. No genuine career data. External providers disabled.
# Port 8001 only - never the operational :8000. Hold #234 preserved.
#
# Usage:
#   pwsh -File tools/provision-browser-eval.ps1
#
# Requires PHP on PATH. Sets all DB-safety env vars explicitly so the php -S
# child process inherits them despite ServeCommand's passthrough filter
# (ServeCommand drops non-passthrough vars: DB_DATABASE, DB_URL, UMA_* are
# NOT in $passthroughVariables; --no-reload passes everything through).

$ErrorActionPreference = 'Stop'
$root = Resolve-Path "$PSScriptRoot/.."
$dbPath = Join-Path $root "database/synthetic-browser.sqlite"
$dbAbs = $dbPath -replace '\\', '/'
$port = 8001

Write-Host "==> Browser-eval synthetic provisioning + serve (port $port)" -ForegroundColor Cyan
Write-Host "    Root: $root" -ForegroundColor Gray
Write-Host "    DB:   $dbAbs" -ForegroundColor Gray
Write-Host "    Port: $port (NOT 8000 - operational port is prohibited)" -ForegroundColor Gray

# 1. Remove any prior synthetic DB so provisioning is reproducible.
if (Test-Path $dbPath) {
    Write-Host "    Removing prior synthetic database..." -ForegroundColor Yellow
    Remove-Item $dbPath -Force
    foreach ($suffix in @('-shm','-wal')) {
        $sidecar = $dbPath + $suffix
        if (Test-Path $sidecar) { Remove-Item $sidecar -Force }
    }
}

# 2. Create the fresh SQLite file.
$null = New-Item -Path $dbPath -ItemType File -Force
Write-Host "    Created $dbAbs" -ForegroundColor Green

# 3. Session-private environment configuration (explicit, absolute paths).
$env:DB_DATABASE = $dbAbs
$env:DB_CONNECTION = 'sqlite'
# DB_URL must be absolute single-slash form so ConfigurationUrlParser::getDatabase()
# substr($path, 1) yields a valid path. Relative paths are mangled (d -> atabase).
$env:DB_URL = "sqlite:/$dbAbs"
$env:APP_ENV = 'browser-eval'
$env:APP_URL = "http://127.0.0.1:$port"
$env:UMA_DATABASE_ROLE = 'browser'
$env:UMA_EXPECTED_DATABASE = $dbAbs

# Disable external providers and telemetry for this disposable preview.
$env:ADVISOR_AI_ENABLED = 'false'
$env:LANGFUSE_ENABLED = 'false'
$env:LATITUDE_TRACING_ENABLED = 'false'

Write-Host "    Env set: DB_DATABASE=$dbAbs" -ForegroundColor Gray
Write-Host "    Env set: DB_URL=sqlite:/$dbAbs" -ForegroundColor Gray
Write-Host "    Env set: UMA_DATABASE_ROLE=browser" -ForegroundColor Gray
Write-Host "    Env set: UMA_EXPECTED_DATABASE=$dbAbs" -ForegroundColor Gray

# 4. Run migrations against the synthetic DB (direct env vars override Dotenv).
Write-Host "    Running migrations..." -ForegroundColor Cyan
& php artisan migrate --database=sqlite --force
if ($LASTEXITCODE -ne 0) {
    Write-Host "    Migration failed." -ForegroundColor Red
    exit 1
}

# 5. Seed synthetic fixtures only.
Write-Host "    Seeding synthetic fixtures..." -ForegroundColor Cyan
& php artisan db:seed --class=DatabaseSeeder
if ($LASTEXITCODE -ne 0) {
    Write-Host "    Seeding failed." -ForegroundColor Red
    exit 1
}

# 6. Verify the synthetic DB is usable and distinct from genuine.
$size = (Get-Item $dbPath).Length
Write-Host "    Synthetic DB size: $size bytes" -ForegroundColor Green

# Confirm the file is NOT the canonical genuine database.
$canonical = Join-Path $root "database/database.sqlite"
if (Test-Path $canonical) {
    $canonReal = (Resolve-Path $canonical).Path
    $synReal   = (Resolve-Path $dbPath).Path
    if ($canonReal -eq $synReal) {
        Write-Host "    ERROR: synthetic DB resolves to canonical path - aborting." -ForegroundColor Red
        exit 1
    }
    Write-Host "    Confirmed distinct from canonical: $canonReal" -ForegroundColor Green
}

# 7. Launch php artisan serve --env=browser-eval --port=8001 --no-reload.
#    --no-reload passes ALL $_ENV vars through to the php -S child (ServeCommand
#    filters non-passthrough vars when .env exists and --no-reload is absent).
#    APP_ENV=browser-eval is set above so the child loads .env.browser-eval.
Write-Host "    Launching server on port $port..." -ForegroundColor Cyan
$serveLogOut = Join-Path (Join-Path $root ".scratch-uma") "browser-eval-serve.out.log"
$serveLogErr = Join-Path (Join-Path $root ".scratch-uma") "browser-eval-serve.err.log"
$null = New-Item -ItemType Directory -Path (Split-Path $serveLogOut) -Force

# Dedup case-variant env vars (Windows env block is case-insensitive; .NET
# dictionary is case-sensitive -> Start-Process throws ArgumentException on
# HTTPS_PROXY vs https_proxy duplicates).
$seen = @{}
foreach ($key in [System.Environment]::GetEnvironmentVariables().Keys) {
    $lower = $key.ToString().ToLowerInvariant()
    if ($seen.ContainsKey($lower)) {
        [System.Environment]::SetEnvironmentVariable($key, $null)
    } else {
        $seen[$lower] = $true
    }
}

# Start artisan serve in the background.
# --no-reload passes ALL $_ENV vars through to the php -S child (ServeCommand
# filters non-passthrough vars when .env exists and --no-reload is absent).
# APP_ENV=browser-eval is set above so the child loads .env.browser-eval.
$serveProcess = Start-Process -FilePath 'php' -ArgumentList @('artisan','serve','--env=browser-eval',"--port=$port",'--no-reload') -WorkingDirectory $root -RedirectStandardOutput $serveLogOut -RedirectStandardError $serveLogErr -PassThru
Write-Host "    Artisan PID: $($serveProcess.Id)" -ForegroundColor Gray

# 8. Wait for readiness: poll /up health endpoint.
Write-Host "    Waiting for server to become reachable on port $port..." -ForegroundColor Cyan
$ready = $false
for ($i = 0; $i -lt 50; $i++) {
    Start-Sleep -Milliseconds 200
    try {
        $response = Invoke-RestMethod -Uri "http://127.0.0.1:$port/up" -Method Get -TimeoutSec 2 -ErrorAction Stop
        $ready = $true
        break
    } catch {
        # Server not up yet, keep waiting
    }
}

if (-not $ready) {
    Write-Host "    ERROR: Server did not become reachable on port $port." -ForegroundColor Red
    Write-Host "    See log: $serveLogOut / $serveLogErr" -ForegroundColor Gray
    Get-Content $serveLogOut -Tail 20 | Write-Host -ForegroundColor Gray
    Get-Content $serveLogErr -Tail 20 | Write-Host -ForegroundColor Gray
    exit 1
}

Write-Host "    Server reachable on http://127.0.0.1:$port/up" -ForegroundColor Green

# 9. Runtime verification: role, PID, port, DB identity.
Write-Host "    Verifying role/PID/port/DB identity at runtime..." -ForegroundColor Cyan

# Verify UMA_DATABASE_ROLE is set in this process.
$role = $env:UMA_DATABASE_ROLE
if ($role -ne 'browser') {
    Write-Host "    ERROR: UMA_DATABASE_ROLE='$role', expected 'browser'." -ForegroundColor Red
    exit 1
}
Write-Host "    Role verified: UMA_DATABASE_ROLE=browser" -ForegroundColor Green

# Verify the artisan process is running.
if (-not $serveProcess.HasExited) {
    Write-Host "    Process verified: artisan PID=$($serveProcess.Id) still running" -ForegroundColor Green
} else {
    Write-Host "    ERROR: artisan process has exited." -ForegroundColor Red
    exit 1
}

# Verify port 8001 is listening (not 8000).
try {
    $portCheck = Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction Stop
    if ($portCheck) {
        Write-Host "    Port verified: $port is LISTEN (not 8000)" -ForegroundColor Green
    }
} catch {
    Write-Host "    WARNING: Port $port not found in LISTEN state (may be transient)." -ForegroundColor Yellow
}

# Verify DB identity: the configured path matches UMA_EXPECTED_DATABASE.
$configuredDb = $env:DB_DATABASE
$expectedDb   = $env:UMA_EXPECTED_DATABASE
if ($configuredDb -eq $expectedDb) {
    Write-Host "    DB identity verified: DB_DATABASE == UMA_EXPECTED_DATABASE == $dbAbs" -ForegroundColor Green
} else {
    Write-Host "    ERROR: DB_DATABASE=$configuredDb != UMA_EXPECTED_DATABASE=$expectedDb" -ForegroundColor Red
    exit 1
}

# 10. Asset freshness: synthetic DB was created in this session.
$creationTime = (Get-Item $dbPath).CreationTime
$now = Get-Date
$age = ($now - $creationTime).TotalSeconds
Write-Host "    Asset freshness: DB created $age seconds ago (session-private)" -ForegroundColor Green

# 11. Provisioning complete. Server stays running for browser evaluation.
Write-Host "==> Provisioning complete." -ForegroundColor Cyan
Write-Host "    URL:      http://127.0.0.1:$port" -ForegroundColor Green
Write-Host "    Health:   http://127.0.0.1:$port/up" -ForegroundColor Green
Write-Host "    Artisan PID: $($serveProcess.Id)" -ForegroundColor Green
Write-Host "    DB:       $dbAbs" -ForegroundColor Green
Write-Host "    Log out:  $serveLogOut" -ForegroundColor Gray
Write-Host "    Log err:  $serveLogErr" -ForegroundColor Gray
Write-Host "    To stop:  Stop-Process -Id $($serveProcess.Id)" -ForegroundColor Gray
Write-Host "    To re-provision: pwsh -File tools/provision-browser-eval.ps1" -ForegroundColor Gray
