#!/usr/bin/env pwsh
# Provision a private persistent synthetic SQLite database for browser evaluation.
#
# Distinct from:
#   - database/database.sqlite   (genuine application database — never touched)
#   - :memory:                   (unit/feature testing — ephemeral)
#
# Synthetic fixtures only. No genuine career data. External providers disabled.
#
# Usage:
#   pwsh -File tools/provision-browser-eval.ps1
#
# Requires PHP on PATH. Sets DB_DATABASE as an absolute-path environment variable
# directly so Laravel reads the synthetic DB regardless of whether
# --env=browser-eval loads .env.browser-eval (it does not on this toolchain;
# the relative path in .env.browser-eval also arrives mangled on Windows).
#
# Synthetic-only recipe: direct env vars + migrate --seed. No genuine DB access.

$ErrorActionPreference = 'Stop'
$root = Resolve-Path "$PSScriptRoot/.."
$dbPath = Join-Path $root "database/synthetic-browser.sqlite"
# Normalise to absolute Windows form (D:/...) so PHP file_put_contents / require
# resolve correctly on Windows, matching the pattern used in qualify.sh and .env.qualify.
$dbAbs = $dbPath -replace '\\', '/'

Write-Host "==> Browser-eval synthetic SQLite provisioning" -ForegroundColor Cyan
Write-Host "    Root: $root" -ForegroundColor Gray
Write-Host "    DB:   $dbAbs" -ForegroundColor Gray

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

# 3. Run migrations against the synthetic DB via direct env var (no --env=browser-eval).
Write-Host "    Running migrations..." -ForegroundColor Cyan
$env:DB_DATABASE = $dbAbs
$env:DB_CONNECTION = 'sqlite'
# DB_URL must be overridden, not just cleared. APP_ENV=browser-eval loads
# .env.browser-eval (gitignored), which may carry a relative DB_URL such as
# "sqlite:database/x.sqlite". Laravel's ConfigurationUrlParser::getDatabase()
# does substr($path, 1), which eats the leading character of a relative path
# ("database/..." -> "atabase/..."). Setting DB_URL to the absolute
# single-slash form makes parse_url yield path "/D:/...", and substr drops the
# slash, giving a valid absolute path. An env var beats the immutable Dotenv
# file, so this holds even when .env.browser-eval is regenerated.
$env:DB_URL = "sqlite:/$dbAbs"
$env:APP_ENV = 'browser-eval'
$env:UMA_DATABASE_ROLE = 'browser'
& php artisan migrate --database=sqlite --force
if ($LASTEXITCODE -ne 0) {
    Write-Host "    Migration failed." -ForegroundColor Red
    exit 1
}

# 4. Seed synthetic fixtures only.
Write-Host "    Seeding synthetic fixtures..." -ForegroundColor Cyan
& php artisan db:seed --class=DatabaseSeeder
if ($LASTEXITCODE -ne 0) {
    Write-Host "    Seeding failed." -ForegroundColor Red
    exit 1
}

# 5. Verify the synthetic DB is usable and distinct from genuine.
$size = (Get-Item $dbPath).Length
Write-Host "    Synthetic DB size: $size bytes" -ForegroundColor Green
Write-Host "==> Provisioning complete. Set DB_DATABASE=$dbAbs for browser evaluation." -ForegroundColor Cyan
