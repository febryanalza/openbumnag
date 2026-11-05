#!/bin/bash

# ============================================================
# Health Check Script for BUMNag Docker Deployment
# ============================================================

set -e

COMPOSE_FILE="${1:-docker-compose.prod.yml}"
MAX_RETRIES=30
RETRY_INTERVAL=2

echo "🔍 Checking health of Docker containers..."
echo "Compose file: $COMPOSE_FILE"
echo ""

# Get container names
CONTAINERS=(
    "bumnag-app-prod"
    "bumnag-webserver-prod"
    "bumnag-db-prod"
)

# If development mode, use different container names
if [[ "$COMPOSE_FILE" == "docker-compose.yml" ]]; then
    CONTAINERS=(
        "bumnag-app"
        "bumnag-webserver"
        "bumnag-db"
    )
fi

# Check each container
for container in "${CONTAINERS[@]}"; do
    echo "Checking $container..."
    
    if docker ps | grep -q "$container"; then
        echo "  ✓ Container is running"
        
        # Check for health status
        STATUS=$(docker inspect --format='{{.State.Health.Status}}' "$container" 2>/dev/null || echo "no healthcheck")
        
        if [[ "$STATUS" == "healthy" ]]; then
            echo "  ✓ Health status: healthy"
        elif [[ "$STATUS" == "starting" ]]; then
            echo "  ⏳ Health status: starting..."
        elif [[ "$STATUS" == "unhealthy" ]]; then
            echo "  ✗ Health status: unhealthy"
            docker logs $container | tail -5
        else
            echo "  ℹ Health status: $STATUS"
        fi
    else
        echo "  ✗ Container is NOT running"
        echo ""
        echo "Try to start containers with:"
        echo "  docker-compose -f $COMPOSE_FILE up -d"
        exit 1
    fi
    echo ""
done

echo "✓ All containers are running!"
echo ""
echo "Connection tests:"
echo ""

# Test HTTP connection
echo "Testing HTTP connection (Nginx)..."
if docker-compose -f "$COMPOSE_FILE" exec -T webserver wget --quiet --tries=1 --spider http://localhost/; then
    echo "  ✓ Nginx is responding"
else
    echo "  ⚠ Nginx response test failed"
fi

# Test PHP-FPM connection
APP_CONTAINER=$(if [[ "$COMPOSE_FILE" == "docker-compose.yml" ]]; then echo "bumnag-app"; else echo "bumnag-app-prod"; fi)
echo "Testing PHP-FPM..."
if docker-compose -f "$COMPOSE_FILE" exec -T "$APP_CONTAINER" php -v | grep -q "PHP"; then
    echo "  ✓ PHP is working"
else
    echo "  ✗ PHP test failed"
fi

# Test Database connection
DB_CONTAINER=$(if [[ "$COMPOSE_FILE" == "docker-compose.yml" ]]; then echo "bumnag-db"; else echo "bumnag-db-prod"; fi)
echo "Testing MySQL connection..."
if docker-compose -f "$COMPOSE_FILE" exec -T "$DB_CONTAINER" mysqladmin ping -h localhost >/dev/null 2>&1; then
    echo "  ✓ Database is running"
else
    echo "  ✗ Database connection failed"
fi

echo ""
echo "✓ Health check completed!"
