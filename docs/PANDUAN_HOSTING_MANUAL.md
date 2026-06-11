# 📖 Panduan Hosting Manual Website BUMNag Lubas Mandiri Menggunakan Docker

Dokumen ini berisi panduan lengkap untuk melakukan hosting website BUMNag Lubas Mandiri secara manual menggunakan Docker, tanpa menggunakan deploy script otomatis.

---

## 📋 Daftar Isi

1. [Prasyarat Sistem](#prasyarat-sistem)
2. [Persiapan Server](#persiapan-server)
3. [Kloning Project](#kloning-project)
4. [Konfigurasi Environment](#konfigurasi-environment)
5. [Setup Docker](#setup-docker)
6. [Setup Database](#setup-database)
7. [Install Dependencies](#install-dependencies)
8. [Build Frontend Assets](#build-frontend-assets)
9. [Menjalankan Aplikasi](#menjalankan-aplikasi)
10. [Konfigurasi Domain & DNS](#konfigurasi-domain--dns)
11. [SSL/HTTPS Setup](#ssltls-setup)
12. [Monitoring & Maintenance](#monitoring--maintenance)
13. [Troubleshooting](#troubleshooting)
14. [Backup & Recovery](#backup--recovery)

---

## 🔧 Prasyarat Sistem

Sebelum memulai, pastikan server Anda memiliki:

### Minimum Requirements:
- **OS**: Linux (Ubuntu 20.04 LTS atau lebih baru) atau Windows Server dengan WSL2
- **RAM**: 2 GB minimum (disarankan 4 GB)
- **CPU**: 2 vCPU
- **Storage**: 20 GB (untuk project + database)
- **Internet**: Connection yang stabil

### Software yang Harus Diinstal:
- **Docker**: versi 20.10 atau lebih baru
- **Docker Compose**: versi 1.29 atau lebih baru
- **Git**: untuk clone project
- **Curl/Wget**: untuk download files

### Verifikasi Instalasi:
```bash
docker --version
docker-compose --version
git --version
```

---

## 🖥️ Persiapan Server

### 1. Update System
```bash
sudo apt update
sudo apt upgrade -y
```

### 2. Install Docker dan Docker Compose

**Untuk Ubuntu/Debian:**

```bash
# Install Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh

# Install Docker Compose
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose

# Verifikasi instalasi
docker --version
docker-compose --version
```

### 3. Setup User untuk Docker
```bash
# Tambahkan user ke group docker (opsional, untuk menjalankan tanpa sudo)
sudo usermod -aG docker $USER
newgrp docker

# Test docker tanpa sudo
docker ps
```

### 4. Install Git (jika belum ada)
```bash
sudo apt install -y git
```

### 5. Install curl (untuk utilities)
```bash
sudo apt install -y curl wget
```

---

## 📥 Kloning Project

### 1. Tentukan Lokasi Project
```bash
# Buat direktori untuk project
sudo mkdir -p /home/www
cd /home/www

# Ganti ownership ke user
sudo chown -R $USER:$USER /home/www
```

### 2. Clone Repository
```bash
git clone https://github.com/febryanalza/openbumnag.git bumnag
cd bumnag
```

### 3. Verifikasi Struktur Project
```bash
# Pastikan direktori penting ada
ls -la

# Pastikan file-file ini ada:
# - docker-compose.yml
# - .env (atau .env.example)
# - composer.json
# - package.json
# - docker-compose/nginx/bumnag.conf
```

---

## ⚙️ Konfigurasi Environment

### 1. Copy File .env
```bash
# Jika belum ada .env, copy dari .env.example
cp .env.example .env

# Atau buat file .env baru
touch .env
```

### 2. Edit File .env
```bash
nano .env
# atau gunakan editor lain yang Anda sukai
```

### 3. Konfigurasi Parameter Penting

Pastikan konfigurasi di bawah sudah diatur dengan benar:

```env
# ============= APPLICATION =============
APP_NAME=BUMNag
APP_ENV=production          # Ubah ke production untuk live server
APP_KEY=base64:YOUR_KEY_HERE  # Biarkan kosong, akan di-generate
APP_DEBUG=false             # false untuk production
APP_URL=http://yourdomain.com  # Sesuaikan dengan domain Anda

# ============= DATABASE =============
DB_CONNECTION=mysql
DB_HOST=db                  # Nama service di docker-compose
DB_PORT=3306
DB_DATABASE=bumnag
DB_USERNAME=bumnag_user     # Ubah username untuk security
DB_PASSWORD=secure_password_here  # Ubah password yang aman

# ============= CACHE & SESSION =============
CACHE_STORE=database        # Bisa juga redis jika tersedia
SESSION_DRIVER=database
QUEUE_CONNECTION=database

# ============= MAIL =============
MAIL_MAILER=smtp            # Sesuaikan dengan email provider
MAIL_HOST=smtp.mailtrap.io  # Contoh Mailtrap
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@bumnag.com
MAIL_FROM_NAME="${APP_NAME}"

# ============= AUTRES =============
APP_LOCALE=id               # Locale bahasa Indonesia
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID
LOG_CHANNEL=stack
LOG_LEVEL=info              # Untuk production
```

### 4. Generate Application Key
Langkah ini akan dilakukan nanti setelah Docker container berjalan.

---

## 🐳 Setup Docker

### 1. Persiapan Docker Compose

Verifikasi file `docker-compose.yml` sudah ada di root project:

```bash
cat docker-compose.yml
```

File seharusnya berisi 3 service:
- **app**: PHP-FPM 8.1
- **webserver**: Nginx
- **db**: MySQL 8.0

### 2. Modifikasi docker-compose.yml untuk Production (Opsional)

Jika ingin mengubah konfigurasi database:

```bash
nano docker-compose.yml
```

Ubah bagian database:
```yaml
db:
  image: mysql:8.0
  container_name: bumnag-db
  restart: unless-stopped
  ports:
    - "3306:3306"  # Jangan expose port di production
  environment:
    MYSQL_DATABASE: bumnag
    MYSQL_ROOT_PASSWORD: change_me_to_secure_password
    MYSQL_USER: bumnag_user
    MYSQL_PASSWORD: secure_db_password
  volumes:
    - dbdata:/var/lib/mysql
    - ./database/backups:/backups
  networks:
    - bumnag-network
```

### 3. Build Docker Images
```bash
# Build images dari docker-compose.yml
docker-compose build

# Proses ini akan memakan waktu beberapa menit
# Tunggu hingga selesai tanpa error
```

### 4. Verify Images
```bash
docker images | grep bumnag
```

---

## 🗄️ Setup Database

### 1. Start Container
```bash
# Jalankan container
docker-compose up -d

# Verifikasi container berjalan
docker-compose ps
```

Output seharusnya menunjukkan 3 container dalam status "Up":
```
NAME                    STATUS
bumnag-app              Up
bumnag-webserver        Up
bumnag-db               Up
```

### 2. Tunggu Database Siap
```bash
# Tunggu beberapa detik agar MySQL fully ready
sleep 10

# Test koneksi database
docker-compose exec db mysql -u bumnag_user -pchange_password -D bumnag -e "SELECT 1;"
```

### 3. Run Database Migrations
```bash
# Jalankan migrations
docker-compose exec app php artisan migrate

# Jika ada seeder, jalankan juga
docker-compose exec app php artisan db:seed

# Atau keduanya sekaligus (recommended untuk first time)
docker-compose exec app php artisan migrate:fresh --seed
```

### 4. Verifikasi Database
```bash
# Check tables yang sudah dibuat
docker-compose exec db mysql -u root -proot -D bumnag -e "SHOW TABLES;"
```

---

## 📦 Install Dependencies

### 1. Install PHP Dependencies (Composer)
```bash
# Jalankan composer install
docker-compose exec app composer install --no-interaction --prefer-dist --optimize-autoloader

# Tunggu hingga selesai (bisa 2-5 menit)
```

### 2. Install Frontend Dependencies (NPM)
```bash
# Install npm packages
docker-compose exec app npm install

# Atau jika menggunakan yarn
docker-compose exec app yarn install
```

### 3. Generate Application Key
```bash
# Generate APP_KEY otomatis
docker-compose exec app php artisan key:generate

# Verify key sudah ada di .env
grep APP_KEY .env
```

### 4. Publish Assets (jika ada)
```bash
# Publish assets dari package
docker-compose exec app php artisan storage:link

# Create symbolic link untuk storage public
```

---

## 🎨 Build Frontend Assets

### 1. Build CSS & JavaScript
```bash
# Build untuk production
docker-compose exec app npm run build

# Atau untuk development
docker-compose exec app npm run dev
```

Output seharusnya:
```
✓ 23 modules transformed
Build complete in 2.34s
```

### 2. Verify Build Output
```bash
# Check apakah file sudah dibuat
ls -la public/build/

# Seharusnya ada:
# - manifest.json
# - assets/app-xxx.js
# - assets/app-xxx.css
```

---

## ▶️ Menjalankan Aplikasi

### 1. Verifikasi Semua Container Berjalan
```bash
docker-compose ps

# Semua container seharusnya status "Up"
```

### 2. Check Log Container
```bash
# Lihat log dari semua container
docker-compose logs -f

# Atau specific container
docker-compose logs -f app
docker-compose logs -f webserver
docker-compose logs -f db
```

### 3. Clear Cache (Important!)
```bash
# Clear application cache
docker-compose exec app php artisan cache:clear

# Clear config cache
docker-compose exec app php artisan config:clear

# Clear view cache
docker-compose exec app php artisan view:clear

# Clear semua cache sekaligus
docker-compose exec app php artisan optimize:clear
```

### 4. Test Akses Website
```bash
# Test dengan curl
curl http://localhost:8080

# Seharusnya return HTML dari website
```

### 5. Akses via Browser
Buka browser dan kunjungi: `http://localhost:8080` (lokal) atau `http://server_ip:8080`

---

## 🌐 Konfigurasi Domain & DNS

### 1. Update APP_URL di .env
```bash
# Edit .env
nano .env

# Ubah APP_URL
APP_URL=https://yourdomain.com
```

### 2. Konfigurasi DNS

**Di provider DNS (Contoh: Cloudflare, IDCloudHost, etc.):**

Tambahkan A record:
```
Type: A
Name: yourdomain.com (atau @)
Content: XXX.XXX.XXX.XXX (IP server Anda)
TTL: Auto
```

Untuk subdomain www (opsional):
```
Type: CNAME
Name: www
Content: yourdomain.com
TTL: Auto
```

### 3. Tunggu DNS Propagate
```bash
# Test DNS propagation
nslookup yourdomain.com

# Seharusnya return IP server Anda
```

### 4. Update Nginx Configuration
```bash
# Edit file nginx config
nano docker-compose/nginx/bumnag.conf

# Tambahkan server_name
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    ...
}
```

### 5. Reload Nginx
```bash
docker-compose exec webserver nginx -s reload

# Verify reload berhasil
docker-compose logs webserver
```

---

## 🔒 SSL/TLS Setup

### Opsi 1: Menggunakan Certbot (Let's Encrypt) - RECOMMENDED

#### 1. Install Certbot
```bash
sudo apt install -y certbot python3-certbot-nginx
```

#### 2. Generate Certificate
```bash
# Generate SSL certificate
sudo certbot certonly --standalone -d yourdomain.com -d www.yourdomain.com

# Ikuti instruction yang diberikan
# Certificate akan disimpan di: /etc/letsencrypt/live/yourdomain.com/
```

#### 3. Copy Certificate ke Project
```bash
# Copy cert files
sudo cp /etc/letsencrypt/live/yourdomain.com/fullchain.pem /home/www/bumnag/certs/
sudo cp /etc/letsencrypt/live/yourdomain.com/privkey.pem /home/www/bumnag/certs/

# Change ownership
sudo chown -R $USER:$USER /home/www/bumnag/certs/
```

#### 4. Update Nginx Configuration
```bash
nano docker-compose/nginx/bumnag.conf

# Ganti dengan konfigurasi SSL:
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    
    # Redirect HTTP ke HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;
    
    # SSL Configuration
    ssl_certificate /var/www/certs/fullchain.pem;
    ssl_certificate_key /var/www/certs/privkey.pem;
    
    # SSL Best Practices
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;
    ssl_session_cache shared:SSL:10m;
    ssl_session_timeout 10m;
    
    # Security Headers
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    
    # Rest of configuration...
    index index.php index.html;
    error_log  /var/log/nginx/error.log;
    access_log /var/log/nginx/access.log;
    root /var/www/public;
    
    location ~ \.php$ {
        try_files $uri =404;
        fastcgi_split_path_info ^(.+\.php)(/.+)$;
        fastcgi_pass app:9000;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_param PATH_INFO $fastcgi_path_info;
    }
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
        gzip on;
    }
}
```

#### 5. Reload Nginx
```bash
docker-compose exec webserver nginx -s reload
```

#### 6. Setup Auto-Renewal
```bash
# Buat renewal script
sudo cat > /usr/local/bin/renew-ssl.sh << 'EOF'
#!/bin/bash
certbot renew --quiet
cp /etc/letsencrypt/live/yourdomain.com/fullchain.pem /home/www/bumnag/certs/
cp /etc/letsencrypt/live/yourdomain.com/privkey.pem /home/www/bumnag/certs/
docker-compose -f /home/www/bumnag/docker-compose.yml exec -T webserver nginx -s reload
EOF

# Make executable
sudo chmod +x /usr/local/bin/renew-ssl.sh

# Setup cron job (jalankan setiap hari)
sudo crontab -e

# Tambahkan baris ini:
0 3 * * * /usr/local/bin/renew-ssl.sh >> /var/log/ssl-renewal.log 2>&1
```

### Opsi 2: Menggunakan Docker-based SSL (Alternative)

Jika ingin setup SSL di dalam Docker, gunakan `Traefik` atau `Nginx Proxy`:

```yaml
# Tambahkan ke docker-compose.yml
reverse-proxy:
  image: traefik:latest
  ports:
    - "80:80"
    - "443:443"
  volumes:
    - /var/run/docker.sock:/var/run/docker.sock
    - ./traefik.yml:/traefik.yml
    - ./acme.json:/acme.json
```

---

## 📊 Monitoring & Maintenance

### 1. Daily Health Checks

```bash
# Check container status
docker-compose ps

# Check disk usage
df -h

# Check database size
docker-compose exec db mysql -u bumnag_user -ppassword -e "SELECT table_schema, SUM(data_length + index_length) / 1024 / 1024 AS size_mb FROM information_schema.tables WHERE table_schema = 'bumnag' GROUP BY table_schema;"

# Check app logs
docker-compose logs --tail=50 app
```

### 2. Performance Monitoring

```bash
# Monitor CPU and Memory usage
docker stats

# Check database connections
docker-compose exec db mysql -u bumnag_user -ppassword -e "SHOW PROCESSLIST;"
```

### 3. Regular Maintenance

```bash
# Clear old logs
docker-compose exec app php artisan optimize

# Clear storage
docker-compose exec app php artisan storage:clear

# Update packages (monthly)
docker-compose exec app composer update

# Restart containers untuk memastikan fresh start
docker-compose restart
```

### 4. Setup Monitoring Tools (Optional)

```bash
# Install htop untuk monitoring real-time
sudo apt install -y htop

# Monitor services
htop

# Or check specific container
docker stats bumnag-app
```

---

## 🐛 Troubleshooting

### Problem 1: Container Tidak Bisa Start

**Symptom:** `docker-compose up` error atau container status "Exited"

**Solution:**
```bash
# Lihat detailed log
docker-compose logs app

# Common issues:
# - Port sudah digunakan: change port di docker-compose.yml
# - Memory tidak cukup: check available memory dengan 'free -h'
# - Database sudah ada: remove volume lama dan restart
docker-compose down -v
docker-compose up -d
```

### Problem 2: Database Connection Error

**Symptom:** "SQLSTATE[HY000]: General error: 2006 MySQL has gone away"

**Solution:**
```bash
# Check database status
docker-compose logs db

# Restart database
docker-compose restart db

# Tunggu beberapa detik kemudian reconnect
sleep 5
docker-compose exec app php artisan tinker
```

### Problem 3: Website Blank/500 Error

**Symptom:** Akses website tapi blank atau error 500

**Solution:**
```bash
# Check app logs
docker-compose logs -f app

# Clear cache
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear

# Check file permissions
docker-compose exec app ls -la storage/
docker-compose exec app chmod -R 775 storage/

# Restart app
docker-compose restart app
```

### Problem 4: Nginx Not Working

**Symptom:** Connection refused atau 502 Bad Gateway

**Solution:**
```bash
# Check nginx logs
docker-compose logs webserver

# Check nginx config syntax
docker-compose exec webserver nginx -t

# Reload nginx
docker-compose exec webserver nginx -s reload
```

### Problem 5: Assets Not Loading (CSS/JS)

**Symptom:** Website loading tapi CSS/JS tidak muncul

**Solution:**
```bash
# Rebuild assets
docker-compose exec app npm run build

# Clear view cache
docker-compose exec app php artisan view:clear

# Check file permissions
ls -la public/build/

# Restart nginx
docker-compose restart webserver
```

### Problem 6: SSL Certificate Error

**Symptom:** "SSL_ERROR_RX_RECORD_TOO_LONG" atau certificate not trusted

**Solution:**
```bash
# Verify certificate
openssl x509 -in /home/www/bumnag/certs/fullchain.pem -text -noout

# Test SSL
curl -vI https://yourdomain.com

# Renew certificate if needed
sudo certbot renew --force-renewal

# Reload nginx after update
docker-compose exec webserver nginx -s reload
```

---

## 💾 Backup & Recovery

### 1. Database Backup

```bash
# Manual backup database
docker-compose exec db mysqldump -u bumnag_user -ppassword bumnag > backup-$(date +%Y%m%d-%H%M%S).sql

# Or with gzip compression
docker-compose exec db mysqldump -u bumnag_user -ppassword bumnag | gzip > backup-$(date +%Y%m%d-%H%M%S).sql.gz

# Store backup di safe location
mkdir -p /home/www/backups
mv backup-*.sql.gz /home/www/backups/
```

### 2. Full Project Backup

```bash
# Backup entire project
tar -czf /home/www/project-backup-$(date +%Y%m%d-%H%M%S).tar.gz /home/www/bumnag/

# List backups
ls -lh /home/www/project-backup-*.tar.gz
```

### 3. Automated Daily Backup

```bash
# Create backup script
cat > /usr/local/bin/backup-bumnag.sh << 'EOF'
#!/bin/bash

BACKUP_DIR="/home/www/backups"
TIMESTAMP=$(date +%Y%m%d-%H%M%S)

# Database backup
cd /home/www/bumnag
docker-compose exec -T db mysqldump -u bumnag_user -ppassword bumnag | gzip > $BACKUP_DIR/db-backup-$TIMESTAMP.sql.gz

# Keep only last 7 days of backups
find $BACKUP_DIR -name "db-backup-*.sql.gz" -mtime +7 -delete

echo "Backup completed: $TIMESTAMP"
EOF

# Make executable
chmod +x /usr/local/bin/backup-bumnag.sh

# Add to crontab (run daily at 2 AM)
sudo crontab -e

# Tambahkan:
0 2 * * * /usr/local/bin/backup-bumnag.sh >> /var/log/bumnag-backup.log 2>&1
```

### 4. Database Restore

```bash
# List available backups
ls -lh /home/www/backups/

# Restore from backup
cd /home/www/bumnag
gunzip < /home/www/backups/db-backup-20240101-120000.sql.gz | docker-compose exec -T db mysql -u bumnag_user -ppassword bumnag

# Verify restore
docker-compose exec db mysql -u bumnag_user -ppassword bumnag -e "SELECT COUNT(*) as table_count FROM information_schema.tables WHERE table_schema = 'bumnag';"
```

### 5. Full Project Recovery

```bash
# Stop containers
docker-compose down

# Restore project backup
tar -xzf /home/www/project-backup-20240101-120000.tar.gz -C /home

# Restore database if needed (use step above)

# Start containers
docker-compose up -d

# Verify all is working
docker-compose logs -f
```

---

## 📝 Checklist Deployment

Sebelum website go live, pastikan semua item di bawah sudah dicek:

```
Domain & DNS Setup:
□ Domain sudah registered
□ DNS A record sudah pointing ke server IP
□ DNS propagation complete (check dengan nslookup)

SSL/HTTPS:
□ SSL Certificate sudah installed
□ HTTPS redirect working (HTTP → HTTPS)
□ Certificate valid dan trusted

Application Configuration:
□ APP_ENV = production
□ APP_DEBUG = false
□ APP_URL = https://yourdomain.com
□ Database credentials aman
□ Database migrations sudah run

Performance:
□ Assets (CSS/JS) sudah di-build
□ Cache configured properly
□ Database indexes optimal

Security:
□ Strong passwords untuk database & admin
□ File permissions correct (storage/logs writable)
□ .env file permissions 600
□ Unnecessary routes disabled

Backups:
□ Database backup strategy in place
□ Backup automation configured
□ Recovery procedure tested

Monitoring:
□ Error logging configured
□ Access logs enabled
□ Monitoring system ready

Testing:
□ Website accessible via HTTPS
□ Mobile responsive checked
□ Admin panel login working
□ Forms & submissions tested
□ Database operations tested
```

---

## 📞 Support & Resources

### Useful Commands Reference

```bash
# Container Management
docker-compose up -d              # Start all containers
docker-compose down               # Stop all containers
docker-compose restart            # Restart all containers
docker-compose logs -f            # View live logs

# Laravel Commands
docker-compose exec app php artisan migrate           # Run migrations
docker-compose exec app php artisan cache:clear      # Clear cache
docker-compose exec app php artisan optimize         # Optimize app
docker-compose exec app php artisan storage:link     # Create storage symlink
docker-compose exec app php artisan tinker           # Interactive shell

# Database Commands
docker-compose exec db mysql -u root -p              # MySQL console
docker-compose exec db mysqldump -u root -p db > backup.sql  # Backup

# Frontend Commands
docker-compose exec app npm run build                # Build assets
docker-compose exec app npm run dev                  # Dev mode

# System Commands
docker-compose ps                 # Check container status
docker stats                       # Monitor resources
df -h                             # Check disk space
free -h                           # Check memory
```

### Documentation Links

- [Laravel Documentation](https://laravel.com/docs)
- [Docker Documentation](https://docs.docker.com)
- [Nginx Documentation](https://nginx.org/en/docs)
- [MySQL Documentation](https://dev.mysql.com/doc)
- [Let's Encrypt](https://letsencrypt.org)

---

## 📄 Changelog

- **v1.0** - Initial version of manual hosting guide (11 Juni 2025)

---

**Last Updated:** 11 Juni 2025  
**Author:** BUMNag Development Team  
**Status:** Production Ready
