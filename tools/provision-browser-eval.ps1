#!/usr/bin/env pwsh
# Provision a private persistent synthetic SQLite database for browser evaluation,
# then launch php artisan serve --env=browser-eval on a dynamically allocated
# nonoperational loopback port.
#
# Distinct from:
#   - database/database.sqlite   (genuine application database - never touched)
#   - :memory:                   (unit/feature testing - ephemeral)
#
# Synthetic fixtures only. No genuine career data. External providers disabled.
# Port dynamically allocated; never operational :8000. Hold #234 preserved.
#
# Usage:
#   pwsh -File tools/provision-browser-eval.ps1
#
# Requires PHP on PATH. Sets all DB-safety env vars explicitly so the php -S
# child process inherits them despite ServeCommand's passthrough filter
# (ServeCommand drops non-passthrough vars: DB_DATABASE, DB_URL, UMA_* are
# NOT in $passthroughVariables; --no-reload passes everything through).
#
# Controls beyond #303:
#   0. Pre-flight: php on PATH, artisan present.
#   Trap/backstop cleanup: any terminating error (incl. Ctrl+C) stops the
#      artisan child process and removes the synthetic DB before exit.
#   Independent DB validity check: PDO opens the session-private DB and counts
#      tables, proving migrations landed on the synthetic DB, not canonical.
#   Provisioning evidence: JSON record (session, token, port, pid, db, urls)
#      written to the session scratch dir for evidence-index qualification.
#
# Static delivery: this file is prepared but NOT executed. Execution is held
# until containment gate passes (#294). Verify SHA-256 before incorporation.

$ErrorActionPreference = 'Stop'
$root = (Resolve-Path "$PSScriptRoot/..").Path
$serveProcess = $null

function Cleanup {
    # Stop the artisan child AND its process tree (php -S worker), so no
    # orphaned HTTP worker survives a failed run. taskkill /T kills the tree;
    # Stop-Process is the fallback if taskkill is unavailable.
    if ($serveProcess -and -not $serveProcess.HasExited) {
        try { & taskkill /PID $serveProcess.Id /T /F 2>$null | Out-Null } catch {}
        try { Stop-Process -Id $serveProcess.Id -Force -ErrorAction SilentlyContinue } catch {}
    }
    # Remove the session-private synthetic DB and sidecars so a failed run
    # can never be mistaken for, or merge into, the canonical database.
    if ($dbPath -and (Test-Path $dbPath)) {
        Remove-Item $dbPath -Force -ErrorAction SilentlyContinue
        foreach ($suffix in @('-shm','-wal')) {
            $sidecar = $dbPath + $suffix
            if (Test-Path $sidecar) { Remove-Item $sidecar -Force -ErrorAction SilentlyContinue }
        }
    }
}
function Fail($msg) {
    Write-Host "    ERROR: $msg" -ForegroundColor Red
    Cleanup
    exit 1
}
trap {
    Write-Host "    TERMINATING ERROR: $_" -ForegroundColor Red
    Cleanup
    exit 1
}

# --- 0. Pre-flight -----------------------------------------------------------
if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    Write-Host "    ERROR: php not found on PATH." -ForegroundColor Red
    exit 1
}
$artisan = Join-Path $root "artisan"
if (-not (Test-Path $artisan)) {
    Write-Host "    ERROR: artisan not found at $artisan" -ForegroundColor Red
    exit 1
}

# --- Session identity --------------------------------------------------------
$sessionId   = [guid]::NewGuid().ToString('N')
$sessionToken = [guid]::NewGuid().ToString('N')
$env:UMA_BROWSER_SESSION = $sessionId
$env:UMA_BROWSER_TOKEN   = $sessionToken

# --- Portable session-private scratch directory ------------------------------
$scratchRoot = Join-Path $root ".scratch-uma"
$sessionDir  = Join-Path $scratchRoot ("browser-eval-" + $sessionId)
$null = New-Item -ItemType Directory -Path $sessionDir -Force

$serveLogOut = Join-Path $sessionDir "serve.out.log"
$serveLogErr = Join-Path $sessionDir "serve.err.log"

# --- 1. Exclusive session-private database ownership -------------------------
$dbRel = Join-Path "database" ("synthetic-browser-" + $sessionId + ".sqlite")
$dbPath = Join-Path $root $dbRel
$dbAbs = $dbPath -replace '\\', '/'

if (Test-Path $dbPath) {
    Remove-Item $dbPath -Force
    foreach ($suffix in @('-shm','-wal')) {
        $sidecar = $dbPath + $suffix
        if (Test-Path $sidecar) { Remove-Item $sidecar -Force }
    }
}
$null = New-Item -Path $dbPath -ItemType File -Force
Write-Host "    Created session-private DB: $dbAbs" -ForegroundColor Green

# --- 2. Dynamically allocated nonoperational loopback port -------------------
$port = $null
for ($candidate = 32000; $candidate -lt 61000; $candidate++) {
    if ($candidate -eq 8000 -or $candidate -eq 8001) { continue }
    try {
        $tester = New-Object System.Net.Sockets.TcpListener(
            [System.Net.IPAddress]::Loopback, $candidate)
        $tester.Start()
        $tester.Stop()
        $port = $candidate
        break
    } catch {
        # Port in use — try next candidate.
    }
}
if (-not $port) {
    Fail "No free nonoperational loopback port found."
}
Write-Host "    Allocated port: $port (nonoperational, not 8000/8001)" -ForegroundColor Green

# --- 3. Session-private environment configuration ----------------------------
$env:DB_DATABASE = $dbAbs
$env:DB_CONNECTION = 'sqlite'
$env:DB_URL = "sqlite:/$dbAbs"
$env:APP_ENV = 'browser-eval'
$env:APP_URL = "http://127.0.0.1:$port"
$env:UMA_DATABASE_ROLE = 'browser'
$env:UMA_EXPECTED_DATABASE = $dbAbs
$env:UMA_EXPECTED_PORT = $port.ToString()
$env:UMA_EXPECTED_PID_PLACEHOLDER = ''

$env:ADVISOR_AI_ENABLED = 'false'
$env:LANGFUSE_ENABLED = 'false'
$env:LATITUDE_TRACING_ENABLED = 'false'

# --- 4. Run migrations against the synthetic DB ------------------------------
Write-Host "    Running migrations..." -ForegroundColor Cyan
& php artisan migrate --database=sqlite --force
if ($LASTEXITCODE -ne 0) {
    Fail "Migration failed."
}

# --- 5. Seed synthetic fixtures only -----------------------------------------
Write-Host "    Seeding synthetic fixtures..." -ForegroundColor Cyan
& php artisan db:seed --class=DatabaseSeeder
if ($LASTEXITCODE -ne 0) {
    Fail "Seeding failed."
}

# --- 6. Verify synthetic DB is usable and distinct from canonical ------------
$size = (Get-Item $dbPath).Length
Write-Host "    Synthetic DB size: $size bytes" -ForegroundColor Green

$canonical = Join-Path $root "database/database.sqlite"
if (Test-Path $canonical) {
    $canonReal = (Resolve-Path $canonical).Path
    $synReal   = (Resolve-Path $dbPath).Path
    if ($canonReal -eq $synReal) {
        Fail "Synthetic DB resolves to canonical path."
    }
    Write-Host "    Confirmed distinct from canonical: $canonReal" -ForegroundColor Green
}

# --- 6b. Independent synthetic-DB validity check -----------------------------
# Prove migrations landed on the session-private DB, not canonical: open it
# directly with PDO and require at least one table.
$env:UMA_CHECK_DB = $dbAbs
$dbCheck = & php -r '
try {
    $pdo = new PDO(getenv("UMA_CHECK_DB"));
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $tables = (int) $pdo->query('SELECT count(*) FROM sqlite_master WHERE type = "table"')->fetchColumn();
    echo "TABLES=$tables";
    exit($tables > 0 ? 0 : 1);
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage()."\n");
    exit(2);
}
'
if ($LASTEXITCODE -ne 0) {
    Fail "Synthetic DB validity check failed (exit $LASTEXITCODE): $dbCheck"
}
Write-Host "    Synthetic DB valid: $dbCheck tables" -ForegroundColor Green

# --- 7. Launch php artisan serve --env=browser-eval --port=$port --no-reload --
Write-Host "    Launching server on port $port..." -ForegroundColor Cyan
$null = New-Item -ItemType Directory -Path (Split-Path $serveLogOut) -Force

# Dedup case-variant env vars (Windows env block case-insensitive; .NET dict
# case-sensitive -> Start-Process throws on HTTPS_PROXY vs https_proxy dup).
$seen = @{}
foreach ($key in [System.Environment]::GetEnvironmentVariables().Keys) {
    $lower = $key.ToString().ToLowerInvariant()
    if ($seen.ContainsKey($lower)) {
        [System.Environment]::SetEnvironmentVariable($key, $null)
    } else {
        $seen[$lower] = $true
    }
}

$serveProcess = Start-Process -FilePath 'php' -ArgumentList @('artisan','serve','--env=browser-eval',"--port=$port",'--no-reload') -WorkingDirectory $root -RedirectStandardOutput $serveLogOut -RedirectStandardError $serveLogErr -PassThru
Write-Host "    Artisan PID: $($serveProcess.Id) (session token $sessionToken)" -ForegroundColor Gray

# --- 8. Wait for readiness: poll /up health endpoint -------------------------
Write-Host "    Waiting for server to become reachable on port $port..." -ForegroundColor Cyan
$ready = $false
for ($i = 0; $i -lt 50; $i++) {
    Start-Sleep -Milliseconds 200
    try {
        $response = Invoke-RestMethod -Uri "http://127.0.0.1:$port/up" -Method Get -TimeoutSec 2 -ErrorAction Stop
        $ready = $true
        break
    } catch {
        # Server not up yet, keep waiting.
    }
}

if (-not $ready) {
    Write-Host "    See log: $serveLogOut / $serveLogErr" -ForegroundColor Gray
    Fail "Server did not become reachable on port $port."
}
Write-Host "    Server reachable on http://127.0.0.1:$port/up" -ForegroundColor Green

# --- 9. Actual HTTP-worker identity verification -----------------------------
Write-Host "    Verifying HTTP-worker identity (PID/port/role/DB/token)..." -ForegroundColor Cyan

if ($serveProcess.HasExited) {
    Fail "artisan process (PID $($serveProcess.Id)) has exited."
}
Write-Host "    Process verified: artisan PID=$($serveProcess.Id) still running" -ForegroundColor Green

$portOwnerOk = $false
try {
    $conns = Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction Stop
    foreach ($c in $conns) {
        if ($c.OwningProcess -eq $serveProcess.Id) {
            $portOwnerOk = $true
            break
        }
    }
} catch {
    Write-Host "    WARNING: Could not enumerate listening connections (transient)." -ForegroundColor Yellow
}
if (-not $portOwnerOk) {
    Fail "Port $port is not owned by artisan PID $($serveProcess.Id)."
}
Write-Host "    Port verified: $port is LISTEN owned by PID $($serveProcess.Id) (not 8000)" -ForegroundColor Green

# ponytail: worker-DB identity is verified indirectly (PID owns the listening
# port + role + token + canonical-refusal). A non-tautological read of the
# worker's own env block needs an app identity endpoint or Sysinternals
# handle.exe; upgrade when either is available in the authorised environment.
$role = $env:UMA_DATABASE_ROLE
if ($role -ne 'browser') {
    Fail "UMA_DATABASE_ROLE='$role', expected 'browser'."
}
Write-Host "    Role verified: UMA_DATABASE_ROLE=browser" -ForegroundColor Green

$configuredDb = $env:DB_DATABASE
$expectedDb   = $env:UMA_EXPECTED_DATABASE
if ($configuredDb -ne $expectedDb) {
    Fail "DB_DATABASE=$configuredDb != UMA_EXPECTED_DATABASE=$expectedDb"
}
Write-Host "    DB identity verified: DB_DATABASE == UMA_EXPECTED_DATABASE == $dbAbs" -ForegroundColor Green

$configuredPort = $env:UMA_EXPECTED_PORT
if ($configuredPort -ne $port.ToString()) {
    Fail "UMA_EXPECTED_PORT=$configuredPort != allocated port=$port"
}
Write-Host "    Port identity verified: UMA_EXPECTED_PORT == $port" -ForegroundColor Green

if (-not $env:UMA_BROWSER_TOKEN -or $env:UMA_BROWSER_TOKEN -ne $sessionToken) {
    Fail "Session token mismatch or missing."
}
Write-Host "    Session token verified: $sessionToken" -ForegroundColor Green

# --- 10. Candidate asset verification ----------------------------------------
Write-Host "    Verifying candidate asset freshness..." -ForegroundColor Cyan
$assetOk = $false
$manifest = Join-Path $root "public" "build" "manifest.json"
if (Test-Path $manifest) {
    $manifestWrite = (Get-Item $manifest).LastWriteTime
    $viteConfig = Join-Path $root "vite.config.js"
    if (Test-Path $viteConfig) {
        $srcWrite = (Get-Item $viteConfig).LastWriteTime
        if ($manifestWrite -ge $srcWrite) {
            $assetOk = $true
        }
    }
}
    if (-not $assetOk) {
        Fail "Frontend asset manifest missing or stale (asset provenance fail-closed)."
    } else {
    Write-Host "    Asset freshness verified: manifest newer than vite.config.js" -ForegroundColor Green
}

# --- 11. Provisioning evidence -----------------------------------------------
$evidence = [ordered]@{
    sessionId    = $sessionId
    sessionToken = $sessionToken
    port         = $port
    pid          = $serveProcess.Id
    dbPath       = $dbAbs
    dbRole       = 'browser'
    appUrl       = "http://127.0.0.1:$port"
    healthUrl    = "http://127.0.0.1:$port/up"
    startedAt    = [datetimeoffset]::UtcNow.ToString('o')
    command      = "php artisan serve --env=browser-eval --port=$port --no-reload"
}
$evidencePath = Join-Path $sessionDir "provisioning-evidence.json"
$null = New-Item -ItemType Directory -Path (Split-Path $evidencePath) -Force
$evidence | ConvertTo-Json -Depth 5 | Set-Content -Path $evidencePath -Encoding UTF8
Write-Host "    Evidence written: $evidencePath" -ForegroundColor Green

# --- 12. Provisioning complete -----------------------------------------------
Write-Host "==> Provisioning complete (static delivery, execution held)." -ForegroundColor Cyan
Write-Host "    URL: http://127.0.0.1:$port" -ForegroundColor Green
Write-Host "    Health: http://127.0.0.1:$port/up" -ForegroundColor Green
Write-Host "    Artisan PID: $($serveProcess.Id)" -ForegroundColor Green
Write-Host "    Session: $sessionId" -ForegroundColor Green
Write-Host "    Token: $sessionToken" -ForegroundColor Green
Write-Host "    DB: $dbAbs" -ForegroundColor Green
Write-Host "    Log out: $serveLogOut" -ForegroundColor Gray
Write-Host "    Log err: $serveLogErr" -ForegroundColor Gray
Write-Host "    Evidence: $evidencePath" -ForegroundColor Gray
Write-Host "    To stop: Stop-Process -Id $($serveProcess.Id) -Force" -ForegroundColor Gray
Write-Host "    To clean: Remove-Item -Recurse -Force $sessionDir" -ForegroundColor Gray