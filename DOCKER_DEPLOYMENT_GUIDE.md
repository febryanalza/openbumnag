# 🐳 Panduan Deploy BUMNag dengan Docker

Panduan lengkap untuk melakukan deployment website BUMNag menggunakan Docker Compose.

---

## 📋 Requirements

Sebelum melakukan deployment, pastikan Anda sudah memiliki:

### Server/Machine Requirements
- ✅ **Docker** - [Install Docker](https://docs.docker.com/get-docker/)
- ✅ **Docker Compose** - [Install Docker Compose](https://docs.docker.com/compose/install/)
- ✅ **Git** (optional, untuk auto pull code)
- ✅ **User 'deployer'** - Untuk SSH access
- ✅ **Minimal 2GB RAM** dan **10GB Storage** untuk production

### System Requirements
- OS: Linux (Ubuntu 20.04+), macOS, atau Windows dengan WSL2
- PHP 8.1 (via Docker)
- MySQL 8.0 (via Docker)
- Nginx (via Docker)

---

## 🚀 Quick Start Deployment

### Step 1: Persiapan Awal

```bash
# 1. SSH ke server sebagai user 'deployer'
ssh deployer@your-server-ip

# 2. Clone repository
git clone https://github.com/febryanalza/openbumnag.git bumnag
cd bumnag

# 3. Buat logs directory
mkdir -p storage/logs
chmod 755 storage/logs
```

### Step 2: Setup Environment

**Untuk Production:**

```bash
# Copy file konfigurasi production
cp .env.production.example .env.production

# Edit file .env.production dengan nilai yang sesuai
nano .env.production
# PENTING: Update nilai-nilai berikut:
# - APP_URL=https://your-domain.com
# - DB_PASSWORD=STRONG_PASSWORD_HERE
# - MIDTRANS_SERVER_KEY
# - MIDTRANS_CLIENT_KEY
# - MAIL_* configuration
```

**Untuk Development:**

```bash
# Copy file konfigurasi development
cp .env.example .env

# Update jika perlu
nano .env
```

### Step 3: Deploy Menggunakan Script

**Di Linux/Mac:**

```bash
# Berikan permission executable ke script
chmod +x deploy.sh

# Jalankan deployment untuk production
./deploy.sh --environment production

# Atau untuk development
./deploy.sh --environment development
```

**Di Windows (PowerShell):**

```powershell
# Set execution policy (jika perlu)
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser

# Jalankan deployment
.\deploy.ps1 -Environment production

# Atau untuk development
.\deploy.ps1 -Environment development
```

---

## 🔧 Konfigurasi Detail

### Docker Compose Files

Project ini menggunakan dua Docker Compose configuration:

#### `docker-compose.yml` (Development)
Untuk development environment dengan:
- Binding port 8080 untuk Nginx
- Full source code volume mounting
- Debug mode enabled
- Database accessible di port 3307

#### `docker-compose.prod.yml` (Production)
Untuk production environment dengan:
- Binding port 80/443 untuk Nginx
- Optimized volume mounting
- Debug mode disabled
- Security best practices
- Scheduler service untuk queue jobs
- Health checks untuk semua services

### Environment Variables

**Critical Variables untuk Production:**

```env
# Application
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com  # PENTING!

# Database
DB_HOST=db  # Docker service name
DB_USERNAME=bumnag
DB_PASSWORD=STRONG_PASSWORD_MINIMUM_16_CHARS

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.provider.com
MAIL_USERNAME=your-email@provider.com
MAIL_PASSWORD=your-app-password

# Payment (Midtrans)
MIDTRANS_ENVIRONMENT=production
MIDTRANS_SERVER_KEY=your-production-server-key
MIDTRANS_CLIENT_KEY=your-production-client-key
```

---

## 📊 Arsitektur Docker

```
┌─────────────────────────────────────────────┐
│         Nginx Web Server (Port 80/443)      │
│  - Reverse proxy ke PHP-FPM                 │
│  - Handle static files                      │
└────────────┬────────────────────────────────┘
             │
     ┌───────┴────────┐
     │                │
┌────▼──────┐   ┌─────▼──────┐
│  PHP-FPM  │   │ Scheduler  │
│ (App)     │   │ (for jobs) │
└────┬──────┘   └─────┬──────┘
     │                │
     └───────┬────────┘
             │
         ┌───▼─────┐
         │ MySQL   │
         │ (Port   │
         │  3306)  │
         └─────────┘
```

### Services:

1. **app (PHP-FPM)**
   - Container: bumnag-app-prod
   - Menjalankan kode Laravel
   - Dipasang ke Nginx via PHP-FPM socket

2. **webserver (Nginx)**
   - Container: bumnag-webserver-prod
   - Serving static files
   - Reverse proxy ke PHP-FPM
   - Port: 80 (HTTP), 443 (HTTPS jika SSL)

3. **db (MySQL)**
   - Container: bumnag-db-prod
   - Database storage
   - Port: 3306 (internal)

4. **scheduler (PHP CLI)**
   - Container: bumnag-scheduler-prod
   - Menjalankan Laravel scheduler
   - Untuk queue jobs dan scheduled tasks

---

## 🛠️ Useful Docker Commands

### Manage Services

```bash
# Lihat status container
docker-compose -f docker-compose.prod.yml ps

# Lihat logs real-time
docker-compose -f docker-compose.prod.yml logs -f

# Lihat logs specific service
docker-compose -f docker-compose.prod.yml logs -f app

# Restart services
docker-compose -f docker-compose.prod.yml restart

# Stop services
docker-compose -f docker-compose.prod.yml down

# Start services
docker-compose -f docker-compose.prod.yml up -d

# Rebuild containers
docker-compose -f docker-compose.prod.yml build --no-cache
```

### Interact with Containers

```bash
# SSH ke container app
docker-compose -f docker-compose.prod.yml exec app bash

# SSH ke container database
docker-compose -f docker-compose.prod.yml exec db bash

# Run artisan command
docker-compose -f docker-compose.prod.yml exec app php artisan <command>

# Run migration
docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force

# Clear cache
docker-compose -f docker-compose.prod.yml exec app php artisan cache:clear

# View logs dalam container
docker-compose -f docker-compose.prod.yml exec app tail -f storage/logs/laravel.log
```

### Database Operations

```bash
# Backup database
docker-compose -f docker-compose.prod.yml exec db mysqldump \
  -u bumnag -p[PASSWORD] bumnag > backup.sql

# Restore database
docker-compose -f docker-compose.prod.yml exec db mysql \
  -u bumnag -p[PASSWORD] bumnag < backup.sql

# Access MySQL CLI
docker-compose -f docker-compose.prod.yml exec db mysql \
  -u bumnag -p[PASSWORD]
```

---

## 🔒 Security Best Practices

### 1. **Change Default Passwords**

JANGAN gunakan password default! Update di `.env.production`:

```env
DB_USERNAME=bumnag          # Change if needed
DB_PASSWORD=YOUR_STRONG_PASSWORD  # REQUIRED
MYSQL_ROOT_PASSWORD=ROOT_STRONG_PASSWORD  # REQUIRED
```

### 2. **Setup Firewall**

```bash
# Hanya allow HTTP/HTTPS
ufw allow 22/tcp   # SSH
ufw allow 80/tcp   # HTTP
ufw allow 443/tcp  # HTTPS
ufw enable
```

### 3. **Setup SSL Certificate**

Gunakan Let's Encrypt untuk SSL gratis:

```bash
# Install Certbot
sudo apt-get install certbot python3-certbot-nginx

# Generate certificate
sudo certbot certonly --standalone -d your-domain.com

# Update Nginx config
# Edit docker-compose/nginx/default.conf untuk HTTPS
```

### 4. **Database Access**

Database HANYA accessible dari app container:

```bash
# ✓ Accessible (dari app container)
docker-compose exec app mysql -h db -u bumnag -p bumnag

# ✗ NOT recommended (expose port)
# mysql -h 127.0.0.1 -P 3306 -u bumnag -p
```

### 5. **Set Proper Permissions**

```bash
# Storage directory
sudo chown -R deployer:deployer storage/
sudo chmod -R 755 storage/

# Bootstrap cache
sudo chown -R deployer:deployer bootstrap/cache/
sudo chmod -R 755 bootstrap/cache/
```

---

## 🚨 Troubleshooting

### Issue: Container tidak start

```bash
# Check logs
docker-compose -f docker-compose.prod.yml logs app

# Solusi:
# 1. Pastikan port 80/443 tidak terpakai
# 2. Pastikan Docker daemon running
# 3. Check disk space: df -h
```

### Issue: Database connection error

```bash
# Check database container
docker-compose -f docker-compose.prod.yml logs db

# Verify credentials di .env.production
# Pastikan DB_HOST=db (bukan localhost)
```

### Issue: Permission denied pada storage

```bash
# Fix permissions
docker-compose exec app chown -R www-data:www-data storage/
docker-compose exec app chmod -R 755 storage/
```

### Issue: Nginx error 502 Bad Gateway

```bash
# Check PHP-FPM
docker-compose logs app

# Restart PHP-FPM
docker-compose restart app

# Check Nginx config
docker-compose exec webserver nginx -t
```

---

## 📈 Monitoring & Maintenance

### Regular Maintenance

```bash
# Weekly: Clear old logs
find storage/logs -name "*.log" -mtime +30 -delete

# Weekly: Clear old cache
docker-compose exec app php artisan cache:clear

# Monthly: Database optimization
docker-compose exec db mysqlcheck -u bumnag -p bumnag --optimize --all-databases
```

### Monitoring Commands

```bash
# Check CPU/Memory usage
docker stats

# Check disk space
df -h

# Check inodes
df -i

# Monitor real-time logs
docker-compose logs -f --tail=100
```

### Backup Strategy

```bash
# Daily backup script
#!/bin/bash
BACKUP_DIR="/home/deployer/backups"
DATE=$(date +%Y%m%d_%H%M%S)

# Database backup
docker-compose -f docker-compose.prod.yml exec db mysqldump \
  -u bumnag -p[PASSWORD] bumnag > $BACKUP_DIR/db_$DATE.sql

# File backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz \
  storage/ bootstrap/cache/ public/storage/
```

---

## 🔄 Update/Redeploy

```bash
# 1. Pull latest code
git pull origin main

# 2. Rebuild containers
docker-compose -f docker-compose.prod.yml build

# 3. Update containers
docker-compose -f docker-compose.prod.yml up -d

# 4. Run migrations (jika ada)
docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force

# 5. Clear cache
docker-compose -f docker-compose.prod.yml exec app php artisan cache:clear
docker-compose -f docker-compose.prod.yml exec app php artisan view:cache
```

---

## 📞 Support & Documentation

- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)
- [Laravel Documentation](https://laravel.com/docs)
- [Nginx Documentation](https://nginx.org/en/docs/)

---

## 📝 Checklist Pre-Production

- [ ] Database password diubah dari default
- [ ] APP_URL diset ke domain yang benar
- [ ] APP_DEBUG = false
- [ ] APP_ENV = production
- [ ] SSL certificate sudah setup
- [ ] Backup strategy sudah diatur
- [ ] Firewall sudah dikonfigurasi
- [ ] Mail configuration sudah valid
- [ ] Midtrans credentials sudah diset
- [ ] Logs directory writable
- [ ] Storage directory writable
- [ ] Database backup sudah dilakukan
- [ ] Admin user sudah dibuat
- [ ] Email notification sudah ditest

---

**Last Updated:** 2024
**Version:** 1.0
**Environment:** Docker Compose v3.8+
