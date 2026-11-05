# 🚀 Quick Start Guide - Deploy BUMNag dengan Docker

Panduan cepat untuk melakukan deployment website BUMNag menggunakan Docker.

---

## 📦 File-file yang Sudah Dibuat

```
bumnag/
├── docker-compose.prod.yml          # Production docker setup
├── deploy.ps1                        # Deploy script untuk Windows PowerShell
├── deploy.sh                         # Deploy script untuk Linux/Mac
├── healthcheck.sh                    # Script untuk check kesehatan container
├── backup.sh                         # Script untuk backup database & files
├── restore.sh                        # Script untuk restore dari backup
├── DockerHelpers.psm1               # PowerShell helper functions
├── .env.production.example          # Template .env untuk production
├── DOCKER_DEPLOYMENT_GUIDE.md       # Panduan lengkap Docker deployment
├── DEPLOYMENT_CHECKLIST.md          # Checklist untuk deployment
└── README_QUICK_DEPLOY.md           # File ini
```

---

## 🟢 START HERE - Windows User (PowerShell)

### Step 1: Persiapan (1 menit)

```powershell
# 1. Buka PowerShell sebagai Administrator
# 2. Navigate ke project folder
cd D:\Belajar_Bebas\Project\bumnag

# 3. Set execution policy untuk script
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
```

### Step 2: Setup Configuration (2 menit)

```powershell
# 1. Copy environment file
Copy-Item -Path ".env.production.example" -Destination ".env.production"

# 2. Edit .env.production dengan nilai production Anda
notepad .env.production

# JANGAN LUPA UPDATE:
# - APP_URL=https://your-domain.com
# - DB_PASSWORD=STRONG_PASSWORD_HERE  
# - MAIL_* configuration
# - MIDTRANS_* configuration (jika ada)
```

### Step 3: Deploy (10-15 menit)

```powershell
# Jalankan deploy script
.\deploy.ps1 -Environment production

# Atau untuk development
.\deploy.ps1 -Environment development
```

Tunggu sampai semua proses selesai. Script akan:
✓ Check Docker
✓ Build containers
✓ Setup Laravel
✓ Run migrations
✓ Optimize application

### Step 4: Verify ✅

```powershell
# Check status container
docker-compose -f docker-compose.prod.yml ps

# Test di browser
# http://localhost (atau domain Anda jika sudah setup)
```

---

## 🟠 FOR LINUX SERVER - SSH & Deploy

### Step 1: SSH & Clone

```bash
# SSH ke server
ssh deployer@your-server-ip

# Clone repository
git clone https://github.com/febryanalza/openbumnag.git bumnag
cd bumnag
```

### Step 2: Setup Configuration

```bash
# Copy environment file
cp .env.production.example .env.production

# Edit dengan nano atau vim
nano .env.production

# PENTING: Update semua nilai production!
```

### Step 3: Make Scripts Executable

```bash
chmod +x deploy.sh
chmod +x healthcheck.sh
chmod +x backup.sh
chmod +x restore.sh
```

### Step 4: Deploy

```bash
# Deploy ke production
./deploy.sh --environment production

# Atau untuk development
./deploy.sh --environment development
```

### Step 5: Setup Cronjob untuk Auto Backup

```bash
# Edit crontab
crontab -e

# Tambahkan line ini untuk daily backup jam 2 pagi:
0 2 * * * cd /home/deployer/bumnag && ./backup.sh /home/deployer/backups

# Atau weekly backup setiap hari Minggu jam 3 pagi:
0 3 * * 0 cd /home/deployer/bumnag && ./backup.sh /home/deployer/backups
```

---

## 📊 Common Commands (Semua User)

### Monitoring

```bash
# Lihat status container
docker-compose -f docker-compose.prod.yml ps

# Lihat logs real-time
docker-compose -f docker-compose.prod.yml logs -f

# Lihat logs app saja
docker-compose -f docker-compose.prod.yml logs -f app

# Health check
./healthcheck.sh docker-compose.prod.yml
```

### Maintenance

```bash
# Restart services
docker-compose -f docker-compose.prod.yml restart

# Stop services
docker-compose -f docker-compose.prod.yml down

# Start services
docker-compose -f docker-compose.prod.yml up -d

# Clear cache
docker-compose -f docker-compose.prod.yml exec app php artisan cache:clear

# Run migrations
docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force
```

### Backup & Restore

```bash
# Backup database & files
./backup.sh ./backups docker-compose.prod.yml

# Restore dari backup
./restore.sh ./backups docker-compose.prod.yml

# Manual database backup
docker-compose -f docker-compose.prod.yml exec db mysqldump \
  -u bumnag -proot bumnag > backup.sql
```

### SSH Into Container

```bash
# SSH ke app container
docker-compose -f docker-compose.prod.yml exec app bash

# SSH ke database container
docker-compose -f docker-compose.prod.yml exec db bash

# Run single artisan command
docker-compose -f docker-compose.prod.yml exec app php artisan route:list
```

---

## 🐛 Troubleshooting

### Issue: Container tidak start

```bash
# Cek error
docker-compose -f docker-compose.prod.yml logs app

# Pastikan port 80 & 443 tidak terpakai
netstat -tlnp | grep :80

# Atau kill process yang pakai port 80
sudo lsof -i :80
```

### Issue: Permission denied

```bash
# Fix storage permissions
docker-compose -f docker-compose.prod.yml exec app chown -R www-data:www-data storage/
docker-compose -f docker-compose.prod.yml exec app chmod -R 755 storage/
```

### Issue: Database connection error

```bash
# Check DB container
docker-compose -f docker-compose.prod.yml logs db

# Verify credentials di .env.production
cat .env.production | grep DB_
```

### Issue: Nginx 502 Bad Gateway

```bash
# Restart PHP-FPM
docker-compose -f docker-compose.prod.yml restart app

# Verify PHP-FPM is running
docker-compose -f docker-compose.prod.yml exec app php -v
```

---

## 🛡️ Security Setup (WAJIB untuk Production!)

### 1. Setup SSL Certificate (Let's Encrypt)

```bash
# Install certbot (Linux only)
sudo apt-get install certbot python3-certbot-nginx

# Generate certificate
sudo certbot certonly --standalone -d your-domain.com

# Copy ke project (optional)
cp /etc/letsencrypt/live/your-domain.com/fullchain.pem ./certs/
cp /etc/letsencrypt/live/your-domain.com/privkey.pem ./certs/
```

### 2. Setup Firewall

```bash
# Ubuntu
sudo ufw allow 22/tcp   # SSH
sudo ufw allow 80/tcp   # HTTP
sudo ufw allow 443/tcp  # HTTPS
sudo ufw enable
```

### 3. Change Database Password

Edit `.env.production`:

```env
DB_PASSWORD=YOUR_STRONG_PASSWORD_16_CHARS_MINIMUM
MYSQL_ROOT_PASSWORD=ROOT_STRONG_PASSWORD_16_CHARS
```

### 4. Verify Security

```bash
# Check APP_DEBUG
grep APP_DEBUG .env.production

# Should be: APP_DEBUG=false

# Check APP_ENV
grep APP_ENV .env.production

# Should be: APP_ENV=production
```

---

## 📈 Performance Optimization

Setelah deployment berhasil, run ini untuk optimize:

```bash
# Clear cache
docker-compose -f docker-compose.prod.yml exec app php artisan config:cache
docker-compose -f docker-compose.prod.yml exec app php artisan route:cache
docker-compose -f docker-compose.prod.yml exec app php artisan view:cache

# Optimize autoloader
docker-compose -f docker-compose.prod.yml exec app composer install --no-dev --optimize-autoloader

# Full optimize
docker-compose -f docker-compose.prod.yml exec app php artisan optimize
```

---

## 📞 Need Help?

Lihat dokumentasi lengkap:
- [DOCKER_DEPLOYMENT_GUIDE.md](DOCKER_DEPLOYMENT_GUIDE.md) - Panduan detail
- [DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md) - Checklist pre/post deployment
- [docs/](docs/) - Dokumentasi project lainnya

---

## ✨ Summary

**3 Command Saja untuk Deploy:**

**Windows:**
```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
.\deploy.ps1 -Environment production
```

**Linux:**
```bash
chmod +x deploy.sh
./deploy.sh --environment production
```

That's it! 🎉

---

**Last Updated:** June 2024
**Version:** 1.0
**Status:** Production Ready
