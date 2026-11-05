#!/bin/bash

# ============================================================
# Backup Script for BUMNag Database & Files
# ============================================================

set -e

BACKUP_DIR="${1:-.}"
COMPOSE_FILE="${2:-docker-compose.prod.yml}"
DATE=$(date +%Y%m%d_%H%M%S)

echo "🔄 Starting backup process..."
echo "Backup directory: $BACKUP_DIR"
echo "Date: $DATE"
echo ""

# Ensure backup directory exists
mkdir -p "$BACKUP_DIR"

# Get database credentials from docker-compose
DB_CONTAINER=$(grep "container_name.*db" "$COMPOSE_FILE" | grep -o "bumnag-db[^ ]*" | head -1)
DB_NAME=$(grep "MYSQL_DATABASE:" "$COMPOSE_FILE" -A1 | grep -o "bumnag" | head -1)

if [ -z "$DB_NAME" ]; then
    DB_NAME="bumnag"
fi

echo "Database container: $DB_CONTAINER"
echo "Database name: $DB_NAME"
echo ""

# 1. Database Backup
echo "1️⃣ Backing up database..."
if docker-compose -f "$COMPOSE_FILE" exec -T db mysqldump \
    -u bumnag -proot "$DB_NAME" > "$BACKUP_DIR/db_$DATE.sql"; then
    echo "   ✓ Database backed up: db_$DATE.sql"
else
    echo "   ✗ Database backup failed!"
    exit 1
fi

# 2. Storage Directory Backup
echo "2️⃣ Backing up storage files..."
if tar -czf "$BACKUP_DIR/storage_$DATE.tar.gz" storage/ bootstrap/cache/ 2>/dev/null; then
    echo "   ✓ Storage backed up: storage_$DATE.tar.gz"
else
    echo "   ⚠ Storage backup skipped or partial"
fi

# 3. Create backup manifest
echo "3️⃣ Creating backup manifest..."
cat > "$BACKUP_DIR/backup_manifest_$DATE.txt" << EOF
Backup Date: $(date)
Backup Type: Full
Environment: $(grep APP_ENV docker-compose/$COMPOSE_FILE 2>/dev/null | grep -o "[^ ]*$" || echo "unknown")
Database: $DB_NAME
Files Included:
  - database.sql
  - storage/
  - bootstrap/cache/

To restore:
  Database: mysql -u bumnag -p bumnag < db_$DATE.sql
  Files: tar -xzf storage_$DATE.tar.gz

Backup size:
$(du -sh "$BACKUP_DIR"/db_$DATE.sql "$BACKUP_DIR"/storage_$DATE.tar.gz 2>/dev/null | awk '{print "  " $0}')
EOF

echo "   ✓ Manifest created: backup_manifest_$DATE.txt"

# 4. Summary
echo ""
echo "✓ Backup completed successfully!"
echo ""
echo "📊 Backup files:"
ls -lh "$BACKUP_DIR"/db_$DATE.sql "$BACKUP_DIR"/storage_$DATE.tar.gz 2>/dev/null | awk '{print "   " $9 " (" $5 ")"}'
echo ""
echo "💾 Total backup size:"
du -sh "$BACKUP_DIR" | awk '{print "   " $1}'
