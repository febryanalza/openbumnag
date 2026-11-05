# ============================================================
# Deploy Script for BUMNag - Windows PowerShell Version
# Untuk deployment menggunakan Docker
# ============================================================

param(
    [string]$Environment = "production",
    [switch]$Help
)

# Colors for output
function Write-Success { Write-Host $args -ForegroundColor Green }
function Write-Error { Write-Host $args -ForegroundColor Red }
function Write-Info { Write-Host $args -ForegroundColor Cyan }
function Write-Warning { Write-Host $args -ForegroundColor Yellow }

# Show help
if ($Help) {
    Write-Info @"
╔════════════════════════════════════════════════════════╗
║    Deploy Script untuk BUMNag Lubas Mandiri           ║
║         Menggunakan Docker & Docker Compose           ║
╚════════════════════════════════════════════════════════╝

USAGE:
    .\deploy.ps1 [-Environment production|development] [-Help]

EXAMPLES:
    .\deploy.ps1                          # Deploy ke production
    .\deploy.ps1 -Environment development # Deploy ke development
    .\deploy.ps1 -Help                    # Tampilkan help ini

REQUIREMENTS:
    ✓ Docker Desktop installed
    ✓ Git installed
    ✓ .env.production file (untuk production)
    ✓ User 'deployer' (untuk SSH access)

PROCESS:
    1. Validasi Docker installation
    2. Pull latest code dari git
    3. Setup environment files
    4. Build & start Docker containers
    5. Run Laravel migrations
    6. Optimize application
    7. Clear cache

"@
    exit 0
}

# Get current directory
$PROJECT_ROOT = Get-Location
$DEPLOY_LOG = Join-Path $PROJECT_ROOT "storage/logs/deploy.log"

# Ensure logs directory exists
if (-not (Test-Path "storage/logs")) {
    New-Item -ItemType Directory -Path "storage/logs" -Force | Out-Null
}

function Log-Message {
    param([string]$Message, [string]$Level = "INFO")
    $timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
    $logLine = "[$timestamp] [$Level] $Message"
    Add-Content -Path $DEPLOY_LOG -Value $logLine
    Write-Host $logLine
}

function Exec {
    param([string]$Command)
    Log-Message "Executing: $Command"
    Invoke-Expression $Command
    if ($LASTEXITCODE -ne 0) {
        Write-Error "Command failed with exit code $LASTEXITCODE"
        Log-Message "Command failed: $Command" "ERROR"
        exit 1
    }
}

Write-Info @"
╔════════════════════════════════════════════════════════╗
║     BUMNag Deployment Script (Docker Compose)         ║
║              Environment: $Environment                          ║
╚════════════════════════════════════════════════════════╝
"@

# Step 1: Check Docker
Write-Info "`n[1/8] Memeriksa Docker installation..."
try {
    $dockerVersion = docker --version
    Write-Success "✓ Docker ditemukan: $dockerVersion"
    Log-Message "Docker version: $dockerVersion"
} catch {
    Write-Error "✗ Docker tidak ditemukan! Pastikan Docker Desktop sudah terinstall."
    exit 1
}

# Step 2: Check Docker daemon
Write-Info "[2/8] Memeriksa Docker daemon..."
try {
    docker info | Out-Null
    Write-Success "✓ Docker daemon berjalan"
} catch {
    Write-Error "✗ Docker daemon tidak berjalan! Silakan start Docker Desktop."
    exit 1
}

# Step 3: Stop existing containers
Write-Info "[3/8] Menghentikan container yang ada..."
$composeFile = if ($Environment -eq "production") { "docker-compose.prod.yml" } else { "docker-compose.yml" }

if (Test-Path $composeFile) {
    docker-compose -f $composeFile down --remove-orphans
    Write-Success "✓ Container dihentikan"
} else {
    Write-Warning "⚠ File $composeFile tidak ditemukan"
}

# Step 4: Setup environment file
Write-Info "[4/8] Setup environment file..."
if ($Environment -eq "production") {
    if (-not (Test-Path ".env.production")) {
        Write-Warning "⚠ File .env.production tidak ditemukan"
        Write-Info "   Membuat .env.production dari .env..."
        Copy-Item -Path ".env" -Destination ".env.production"
        Write-Info "   Edit .env.production dengan setting production Anda sebelum menjalankan script ini lagi!"
        Log-Message "Created .env.production from .env" "WARNING"
    }
} else {
    if (-not (Test-Path ".env")) {
        Write-Warning "⚠ File .env tidak ditemukan, membuat dari .env.example..."
        Copy-Item -Path ".env.example" -Destination ".env"
    }
}

# Step 5: Build and start containers
Write-Info "[5/8] Building & starting Docker containers..."
Write-Info "   (Ini mungkin memakan waktu beberapa menit saat pertama kali...)"

if (Test-Path $composeFile) {
    docker-compose -f $composeFile build
    if ($LASTEXITCODE -ne 0) {
        Write-Error "✗ Docker build gagal!"
        exit 1
    }
    
    docker-compose -f $composeFile up -d
    if ($LASTEXITCODE -ne 0) {
        Write-Error "✗ Docker up gagal!"
        exit 1
    }
    
    Write-Success "✓ Container berhasil distart"
    Log-Message "Docker containers started successfully"
    
    # Wait for containers to be ready
    Write-Info "   Menunggu container siap..."
    Start-Sleep -Seconds 5
} else {
    Write-Error "✗ Docker compose file tidak ditemukan: $composeFile"
    exit 1
}

# Step 6: Run Laravel setup commands
Write-Info "[6/8] Menjalankan Laravel setup commands..."

$containerName = if ($Environment -eq "production") { "bumnag-app-prod" } else { "bumnag-app" }

Write-Info "   Installing Composer dependencies..."
docker exec $containerName composer install --no-dev --optimize-autoloader

Write-Info "   Generating application key..."
docker exec $containerName php artisan key:generate

Write-Info "   Running migrations..."
docker exec $containerName php artisan migrate --force

Write-Info "   Creating storage link..."
docker exec $containerName php artisan storage:link

Write-Success "✓ Laravel setup completed"
Log-Message "Laravel setup completed successfully"

# Step 7: Optimize Laravel
Write-Info "[7/8] Optimizing Laravel application..."

docker exec $containerName php artisan config:cache
docker exec $containerName php artisan route:cache
docker exec $containerName php artisan view:cache
docker exec $containerName php artisan optimize

Write-Success "✓ Laravel optimization completed"
Log-Message "Laravel optimization completed"

# Step 8: Clear cache
Write-Info "[8/8] Clearing cache..."

docker exec $containerName php artisan cache:clear
docker exec $containerName php artisan queue:restart

Write-Success "✓ Cache cleared"

# Display summary
Write-Success @"

╔════════════════════════════════════════════════════════╗
║             ✓ DEPLOYMENT BERHASIL!                    ║
╚════════════════════════════════════════════════════════╝

Environment   : $Environment
Container     : $containerName
Compose File  : $composeFile
Deploy Log    : $DEPLOY_LOG

Services yang aktif:
"@

docker-compose -f $composeFile ps

Write-Info @"

📋 NEXT STEPS:
  1. Setup domain/DNS pointing ke server
  2. Setup SSL certificate (Let's Encrypt recommended)
  3. Update .env dengan APP_URL yang benar
  4. Restart containers: docker-compose -f $composeFile restart
  5. Setup backup strategy untuk database
  6. Monitor logs: docker-compose -f $composeFile logs -f

📚 USEFUL COMMANDS:
  View logs     : docker-compose -f $composeFile logs -f
  Stop services : docker-compose -f $composeFile down
  Restart       : docker-compose -f $composeFile restart
  DB backup     : docker-compose -f $composeFile exec db mysqldump -u root -proot bumnag > backup.sql
  SSH into app  : docker-compose -f $composeFile exec app bash

Deployment log tersimpan di: $DEPLOY_LOG

"@

Log-Message "Deployment completed successfully for environment: $Environment" "SUCCESS"
