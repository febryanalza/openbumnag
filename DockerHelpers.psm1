# PowerShell Helper Functions for Docker Deployment

# Colors
$Success = 'Green'
$Error = 'Red'
$Info = 'Cyan'
$Warning = 'Yellow'

function Write-Success {
    param([string]$Message)
    Write-Host "✓ $Message" -ForegroundColor $Success
}

function Write-Error {
    param([string]$Message)
    Write-Host "✗ $Message" -ForegroundColor $Error
}

function Write-Info {
    param([string]$Message)
    Write-Host "ℹ $Message" -ForegroundColor $Info
}

function Write-Warning {
    param([string]$Message)
    Write-Host "⚠ $Message" -ForegroundColor $Warning
}

# Docker Functions

function Get-DockerStatus {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml"
    )
    
    Write-Info "Getting Docker container status..."
    Write-Host ""
    
    & docker-compose -f $ComposeFile ps
}

function Invoke-DockerLogs {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml",
        [string]$Service = "app"
    )
    
    Write-Info "Displaying logs for $Service..."
    & docker-compose -f $ComposeFile logs -f $Service
}

function Invoke-DockerRestart {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml"
    )
    
    Write-Info "Restarting Docker services..."
    & docker-compose -f $ComposeFile restart
    Write-Success "Services restarted"
}

function Invoke-DockerStop {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml"
    )
    
    Write-Info "Stopping Docker services..."
    & docker-compose -f $ComposeFile down
    Write-Success "Services stopped"
}

function Invoke-DockerStart {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml"
    )
    
    Write-Info "Starting Docker services..."
    & docker-compose -f $ComposeFile up -d
    Write-Success "Services started"
}

# Laravel Functions

function Invoke-LaravelCommand {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml",
        [string]$Command,
        [string]$Container = "bumnag-app-prod"
    )
    
    Write-Info "Running: php artisan $Command"
    & docker-compose -f $ComposeFile exec $Container php artisan $Command
}

function Invoke-LaravelMigrations {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml",
        [string]$Container = "bumnag-app-prod"
    )
    
    Write-Info "Running migrations..."
    & docker-compose -f $ComposeFile exec $Container php artisan migrate --force
    Write-Success "Migrations completed"
}

function Invoke-LaravelOptimize {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml",
        [string]$Container = "bumnag-app-prod"
    )
    
    Write-Info "Optimizing Laravel..."
    
    & docker-compose -f $ComposeFile exec $Container php artisan config:cache
    & docker-compose -f $ComposeFile exec $Container php artisan route:cache
    & docker-compose -f $ComposeFile exec $Container php artisan view:cache
    & docker-compose -f $ComposeFile exec $Container php artisan optimize
    
    Write-Success "Optimization completed"
}

function Invoke-LaravelCacheClear {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml",
        [string]$Container = "bumnag-app-prod"
    )
    
    Write-Info "Clearing cache..."
    
    & docker-compose -f $ComposeFile exec $Container php artisan cache:clear
    & docker-compose -f $ComposeFile exec $Container php artisan view:clear
    & docker-compose -f $ComposeFile exec $Container php artisan queue:restart
    
    Write-Success "Cache cleared"
}

# Database Functions

function Invoke-DatabaseBackup {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml",
        [string]$OutputFile = "backup_$(Get-Date -Format 'yyyyMMdd_HHmmss').sql"
    )
    
    Write-Info "Creating database backup..."
    
    & docker-compose -f $ComposeFile exec db mysqldump `
        -u bumnag -proot bumnag | Out-File -FilePath $OutputFile -Encoding UTF8
    
    Write-Success "Database backed up to: $OutputFile"
}

function Invoke-DatabaseRestore {
    param(
        [string]$ComposeFile = "docker-compose.prod.yml",
        [string]$BackupFile
    )
    
    if (-not (Test-Path $BackupFile)) {
        Write-Error "Backup file not found: $BackupFile"
        return
    }
    
    Write-Warning "⚠️  This will overwrite current database!"
    $confirm = Read-Host "Are you sure? (yes/no)"
    
    if ($confirm -ne "yes") {
        Write-Info "Restore cancelled"
        return
    }
    
    Write-Info "Restoring database from: $BackupFile"
    
    Get-Content $BackupFile | & docker-compose -f $ComposeFile exec -T db mysql `
        -u bumnag -proot bumnag
    
    Write-Success "Database restored"
}

# Export functions
Export-ModuleMember -Function * -Alias *
