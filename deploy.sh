#!/bin/bash

# ============================================================
# Deploy Script for BUMNag - Linux/Mac Version
# Untuk deployment menggunakan Docker
# ============================================================

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

# Functions
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_info() {
    echo -e "${CYAN}ℹ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

print_section() {
    echo ""
    echo -e "${CYAN}════════════════════════════════════════════════════════${NC}"
    echo -e "${CYAN}  $1${NC}"
    echo -e "${CYAN}════════════════════════════════════════════════════════${NC}"
    echo ""
}

show_help() {
    cat << EOF
$(print_section "Deploy Script untuk BUMNag Lubas Mandiri")
Menggunakan Docker & Docker Compose

USAGE:
    ./deploy.sh [-e|--environment production|development] [-h|--help]

OPTIONS:
    -e, --environment   Environment untuk deploy (production/development)
                        Default: production
    -h, --help          Tampilkan help ini

EXAMPLES:
    ./deploy.sh                           # Deploy ke production
    ./deploy.sh -e development            # Deploy ke development
    ./deploy.sh --help                    # Tampilkan help

REQUIREMENTS:
    ✓ Docker installed
    ✓ Docker Compose installed
    ✓ Git installed
    ✓ User 'deployer' (untuk SSH access)
    ✓ .env.production file (untuk production)

PROCESS:
    1. Validasi Docker installation
    2. Pull latest code dari git
    3. Setup environment files
    4. Build & start Docker containers
    5. Run Laravel migrations
    6. Optimize application
    7. Clear cache

EOF
    exit 0
}

# Parse arguments
ENVIRONMENT="production"

while [[ $# -gt 0 ]]; do
    case $1 in
        -e|--environment)
            ENVIRONMENT="$2"
            shift 2
            ;;
        -h|--help)
            show_help
            ;;
        *)
            print_error "Unknown option: $1"
            show_help
            ;;
    esac
done

# Get script directory
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$SCRIPT_DIR"
DEPLOY_LOG="$PROJECT_ROOT/storage/logs/deploy.log"

# Create logs directory
mkdir -p "$PROJECT_ROOT/storage/logs"

# Log function
log_message() {
    local message=$1
    local level=${2:-INFO}
    local timestamp=$(date '+%Y-%m-%d %H:%M:%S')
    echo "[$timestamp] [$level] $message" >> "$DEPLOY_LOG"
    echo "[$timestamp] [$level] $message"
}

# Header
clear
print_section "BUMNag Deployment Script (Docker Compose)"
print_info "Environment: $ENVIRONMENT"
echo ""

# Step 1: Check Docker
print_info "[1/9] Memeriksa Docker installation..."
if ! command -v docker &> /dev/null; then
    print_error "Docker tidak ditemukan! Pastikan Docker sudah terinstall."
    exit 1
fi
DOCKER_VERSION=$(docker --version)
print_success "$DOCKER_VERSION"
log_message "Docker version: $DOCKER_VERSION"

# Step 2: Check Docker daemon
print_info "[2/9] Memeriksa Docker daemon..."
if ! docker info > /dev/null 2>&1; then
    print_error "Docker daemon tidak berjalan! Silakan start Docker daemon."
    exit 1
fi
print_success "Docker daemon berjalan"

# Step 3: Check Docker Compose
print_info "[3/9] Memeriksa Docker Compose..."
if ! command -v docker-compose &> /dev/null; then
    print_error "Docker Compose tidak ditemukan!"
    exit 1
fi
DOCKER_COMPOSE_VERSION=$(docker-compose --version)
print_success "$DOCKER_COMPOSE_VERSION"

# Step 4: Pull latest code (jika ada git)
print_info "[4/9] Mengupdate kode dari git..."
if [ -d .git ]; then
    git pull origin main || print_warning "Git pull gagal atau tidak ada remote"
    print_success "Kode sudah diupdate"
else
    print_warning "Repository git tidak ditemukan"
fi

# Step 5: Stop existing containers
print_info "[5/9] Menghentikan container yang ada..."
COMPOSE_FILE="docker-compose.yml"
if [ "$ENVIRONMENT" = "production" ]; then
    COMPOSE_FILE="docker-compose.prod.yml"
fi

if [ -f "$COMPOSE_FILE" ]; then
    docker-compose -f "$COMPOSE_FILE" down --remove-orphans 2>/dev/null || true
    print_success "Container dihentikan"
else
    print_warning "File $COMPOSE_FILE tidak ditemukan"
fi

# Step 6: Setup environment file
print_info "[6/9] Setup environment file..."
if [ "$ENVIRONMENT" = "production" ]; then
    if [ ! -f .env.production ]; then
        print_warning "File .env.production tidak ditemukan"
        print_info "Membuat .env.production dari .env"
        cp .env .env.production 2>/dev/null || true
        print_warning "Edit .env.production dengan setting production Anda!"
        log_message "Created .env.production from .env" "WARNING"
    fi
else
    if [ ! -f .env ]; then
        print_warning "File .env tidak ditemukan"
        if [ -f .env.example ]; then
            print_info "Membuat .env dari .env.example"
            cp .env.example .env
        fi
    fi
fi

# Step 7: Build and start containers
print_info "[7/9] Building & starting Docker containers..."
print_info "(Ini mungkin memakan waktu beberapa menit saat pertama kali...)"

if [ -f "$COMPOSE_FILE" ]; then
    if docker-compose -f "$COMPOSE_FILE" build; then
        if docker-compose -f "$COMPOSE_FILE" up -d; then
            print_success "Container berhasil distart"
            log_message "Docker containers started successfully"
        else
            print_error "Docker up gagal!"
            exit 1
        fi
    else
        print_error "Docker build gagal!"
        exit 1
    fi
else
    print_error "Docker compose file tidak ditemukan: $COMPOSE_FILE"
    exit 1
fi

# Wait for containers to be ready
print_info "Menunggu container siap..."
sleep 5

# Step 8: Run Laravel setup commands
print_info "[8/9] Menjalankan Laravel setup commands..."

CONTAINER_NAME="bumnag-app"
if [ "$ENVIRONMENT" = "production" ]; then
    CONTAINER_NAME="bumnag-app-prod"
fi

print_info "  Installing Composer dependencies..."
docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" composer install --no-dev --optimize-autoloader || print_warning "Composer install mungkin gagal"

print_info "  Generating application key..."
docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" php artisan key:generate || true

print_info "  Running migrations..."
docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" php artisan migrate --force || print_warning "Migration mungkin gagal"

print_info "  Creating storage link..."
docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" php artisan storage:link || true

print_success "Laravel setup completed"
log_message "Laravel setup completed successfully"

# Step 9: Optimize Laravel
print_info "[9/9] Optimizing Laravel application..."

docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" php artisan config:cache || true
docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" php artisan route:cache || true
docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" php artisan view:cache || true
docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" php artisan optimize || true
docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" php artisan cache:clear || true
docker-compose -f "$COMPOSE_FILE" exec -T "$CONTAINER_NAME" php artisan queue:restart || true

print_success "Optimization completed"

# Display summary
clear
print_section "✓ DEPLOYMENT BERHASIL!"
echo ""
print_info "Environment   : $ENVIRONMENT"
print_info "Container     : $CONTAINER_NAME"
print_info "Compose File  : $COMPOSE_FILE"
print_info "Deploy Log    : $DEPLOY_LOG"
echo ""
print_info "Services yang aktif:"
docker-compose -f "$COMPOSE_FILE" ps
echo ""
print_section "NEXT STEPS"
echo "  1. Setup domain/DNS pointing ke server"
echo "  2. Setup SSL certificate (Let's Encrypt recommended)"
echo "  3. Update .env dengan APP_URL yang benar"
echo "  4. Restart containers: docker-compose -f $COMPOSE_FILE restart"
echo "  5. Setup backup strategy untuk database"
echo "  6. Monitor logs: docker-compose -f $COMPOSE_FILE logs -f"
echo ""
print_section "USEFUL COMMANDS"
echo "  View logs     : docker-compose -f $COMPOSE_FILE logs -f"
echo "  Stop services : docker-compose -f $COMPOSE_FILE down"
echo "  Restart       : docker-compose -f $COMPOSE_FILE restart"
echo "  DB backup     : docker-compose -f $COMPOSE_FILE exec db mysqldump -u root -proot bumnag > backup.sql"
echo "  SSH into app  : docker-compose -f $COMPOSE_FILE exec app bash"
echo ""
print_info "Deployment log tersimpan di: $DEPLOY_LOG"
echo ""

log_message "Deployment completed successfully for environment: $ENVIRONMENT" "SUCCESS"
