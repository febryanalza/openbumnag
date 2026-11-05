#!/bin/bash

# ============================================================
# Restore Script for BUMNag Database & Files
# ============================================================

set -e

BACKUP_DIR="${1:-.}"
COMPOSE_FILE="${2:-docker-compose.prod.yml}"

echo "🔄 Starting restore process..."
echo "Backup directory: $BACKUP_DIR"
echo ""

# Find latest backup
LATEST_DB=$(ls -t "$BACKUP_DIR"/db_*.sql 2>/dev/null | head -1)
LATEST_STORAGE=$(ls -t "$BACKUP_DIR"/storage_*.tar.gz 2>/dev/null | head -1)

if [ -z "$LATEST_DB" ] && [ -z "$LATEST_STORAGE" ]; then
    echo "✗ No backup files found in $BACKUP_DIR"
    exit 1
fi

if [ -n "$LATEST_DB" ]; then
    echo "Found database backup: $(basename $LATEST_DB)"
fi

if [ -n "$LATEST_STORAGE" ]; then
    echo "Found storage backup: $(basename $LATEST_STORAGE)"
fi

echo ""
echo "⚠️  WARNING: This will overwrite current data!"
read -p "Are you sure you want to restore? (yes/no): " CONFIRM

if [ "$CONFIRM" != "yes" ]; then
    echo "Restore cancelled"
    exit 0
fi

# 1. Restore Database
if [ -n "$LATEST_DB" ]; then
    echo ""
    echo "1️⃣ Restoring database..."
    
    if docker-compose -f "$COMPOSE_FILE" exec -T db mysql \
        -u bumnag -proot < "$LATEST_DB"; then
        echo "   ✓ Database restored"
    else
        echo "   ✗ Database restore failed!"
        exit 1
    fi
fi

# 2. Restore Storage
if [ -n "$LATEST_STORAGE" ]; then
    echo "2️⃣ Restoring storage files..."
    
    # Backup current storage first
    if tar -czf "storage_backup_before_restore_$(date +%s).tar.gz" storage/ 2>/dev/null; then
        echo "   ℹ Current storage backed up"
    fi
    
    # Restore
    if tar -xzf "$LATEST_STORAGE"; then
        echo "   ✓ Storage restored"
    else
        echo "   ✗ Storage restore failed!"
        exit 1
    fi
fi

# 3. Clear cache
echo "3️⃣ Clearing cache..."
docker-compose -f "$COMPOSE_FILE" exec -T app php artisan cache:clear || true
docker-compose -f "$COMPOSE_FILE" exec -T app php artisan view:clear || true

echo ""
echo "✓ Restore completed successfully!"
echo ""
echo "Next steps:"
echo "  1. Verify data is correct"
echo "  2. Check if migrations need to run: docker-compose exec app php artisan migrate"
echo "  3. Restart services: docker-compose -f $COMPOSE_FILE restart"
