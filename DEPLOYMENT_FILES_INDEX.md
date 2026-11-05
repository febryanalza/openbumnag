# 📁 Deployment Files Index

Daftar lengkap semua file yang telah dibuat untuk deployment BUMNag dengan Docker.

---

## 🎯 START HERE

Mulai dari sini sesuai dengan sistem operasi Anda:

### 👤 Windows User
1. Baca: [README_QUICK_DEPLOY.md](README_QUICK_DEPLOY.md) - Panduan cepat
2. Jalankan: `.\deploy.ps1 -Environment production`
3. Referensi: Gunakan [DOCKER_DEPLOYMENT_GUIDE.md](DOCKER_DEPLOYMENT_GUIDE.md) untuk detail

### 🐧 Linux Server User
1. Baca: [README_QUICK_DEPLOY.md](README_QUICK_DEPLOY.md) - Panduan cepat  
2. Jalankan: `./deploy.sh --environment production`
3. Referensi: Gunakan [DOCKER_DEPLOYMENT_GUIDE.md](DOCKER_DEPLOYMENT_GUIDE.md) untuk detail

---

## 📋 File Descriptions

### Deployment Scripts

| File | Purpose | Usage | OS |
|------|---------|-------|-----|
| [deploy.ps1](deploy.ps1) | Main deployment script | `.\deploy.ps1 -Environment production` | Windows |
| [deploy.sh](deploy.sh) | Main deployment script | `./deploy.sh --environment production` | Linux/Mac |

### Docker Configuration

| File | Purpose | Note |
|------|---------|------|
| [docker-compose.prod.yml](docker-compose.prod.yml) | Production Docker setup | Includes 4 services: app, webserver, db, scheduler |
| [docker-compose.yml](docker-compose.yml) | Development Docker setup | Already exists - unchanged |

### Environment Configuration

| File | Purpose | Action |
|------|---------|--------|
| [.env.production.example](.env.production.example) | Template for production config | Copy to `.env.production` and edit |

### Utility Scripts

| File | Purpose | Usage |
|------|---------|-------|
| [healthcheck.sh](healthcheck.sh) | Check container health | `./healthcheck.sh docker-compose.prod.yml` |
| [backup.sh](backup.sh) | Backup database & files | `./backup.sh ./backups docker-compose.prod.yml` |
| [restore.sh](restore.sh) | Restore from backup | `./restore.sh ./backups docker-compose.prod.yml` |

### Helper Libraries

| File | Purpose | Usage |
|------|---------|-------|
| [DockerHelpers.psm1](DockerHelpers.psm1) | PowerShell helper functions | Import with: `Import-Module .\DockerHelpers.psm1` |

### Documentation

| File | Purpose | Read When |
|------|---------|-----------|
| [README_QUICK_DEPLOY.md](README_QUICK_DEPLOY.md) | Quick start guide | First! - Panduan cepat 5 menit |
| [DOCKER_DEPLOYMENT_GUIDE.md](DOCKER_DEPLOYMENT_GUIDE.md) | Complete deployment guide | Need details & troubleshooting |
| [DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md) | Pre/post deployment checklist | Before & after deployment |
| [DEPLOYMENT_FILES_INDEX.md](DEPLOYMENT_FILES_INDEX.md) | This file - index of all files | Reference guide |

---

## 🔄 Deployment Workflow

### 1. Pre-Deployment (5 menit)

```
✓ Install Docker & Docker Compose
✓ Clone/update repository
✓ Create .env.production from template
✓ Update configuration values
```

Files: `.env.production.example`, `README_QUICK_DEPLOY.md`

### 2. Deployment (10-15 menit)

```
✓ Run deployment script
✓ Monitor script output
✓ Verify all steps completed
✓ Check container status
```

Files: `deploy.ps1` / `deploy.sh`, `docker-compose.prod.yml`

### 3. Post-Deployment (5 menit)

```
✓ Verify website accessible
✓ Test database connection
✓ Run health check
✓ Setup backup schedule
```

Files: `healthcheck.sh`, `backup.sh`, `DEPLOYMENT_CHECKLIST.md`

---

## 🏗️ Architecture Overview

```
┌─────────────────────────────────────────────────────────┐
│                    Docker Compose                       │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │    Nginx     │  │   PHP-FPM    │  │  Scheduler   │  │
│  │  (bumnag-    │  │   (bumnag-   │  │  (bumnag-    │  │
│  │ webserver)   │  │  app-prod)   │  │scheduler-prod)  │
│  │ Port 80/443  │  │ Port 9000    │  │ Background   │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
│         ▼                 ▼                    ▼         │
│  ┌─────────────────────────────────────────────────┐   │
│  │           MySQL (bumnag-db-prod)               │   │
│  │           Port 3306 (internal)                 │   │
│  │           Database: bumnag                     │   │
│  └─────────────────────────────────────────────────┘   │
│         ▲                                               │
│         └──────────────────────────────────────────────│
│         (Persistent Volume: dbdata-prod)               │
└─────────────────────────────────────────────────────────┘

Configuration: docker-compose.prod.yml
```

### Services:

1. **Nginx (bumnag-webserver-prod)**
   - Web server on port 80/443
   - Reverse proxy to PHP-FPM
   - Serves static files
   - Health check enabled

2. **PHP-FPM (bumnag-app-prod)**
   - Laravel application server
   - Communicates with Nginx via socket
   - Executes PHP code
   - Connected to MySQL

3. **Scheduler (bumnag-scheduler-prod)**
   - Background job processor
   - Runs Laravel scheduler every minute
   - Handles queue jobs
   - Optional but recommended

4. **MySQL (bumnag-db-prod)**
   - Database server
   - Persistent storage
   - Accessible only from app container
   - Health check enabled

---

## 📊 Configuration Matrix

| Component | Development | Production |
|-----------|-------------|-----------|
| Compose File | `docker-compose.yml` | `docker-compose.prod.yml` |
| App Container | `bumnag-app` | `bumnag-app-prod` |
| DB Container | `bumnag-db` | `bumnag-db-prod` |
| Nginx Port | 8080 | 80/443 |
| DB Port | 3307 | 3306 (internal) |
| App Debug | true | false |
| Log Level | debug | error |
| Scheduler | No | Yes |
| Health Checks | No | Yes |

---

## 🔐 Security Checklist

✓ [DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md) - Complete security checklist

Key items:
- [ ] Change database passwords
- [ ] Set APP_DEBUG=false
- [ ] Setup SSL certificate
- [ ] Configure firewall
- [ ] Use strong credentials
- [ ] Setup backup schedule
- [ ] Monitor error logs

---

## 🛠️ Common Operations

### Start/Stop Services

```bash
# Start
docker-compose -f docker-compose.prod.yml up -d

# Stop
docker-compose -f docker-compose.prod.yml down

# Restart
docker-compose -f docker-compose.prod.yml restart
```

### View Logs

```bash
# All services
docker-compose -f docker-compose.prod.yml logs -f

# Specific service
docker-compose -f docker-compose.prod.yml logs -f app
docker-compose -f docker-compose.prod.yml logs -f webserver
docker-compose -f docker-compose.prod.yml logs -f db
```

### Database Operations

```bash
# Backup
./backup.sh ./backups docker-compose.prod.yml

# Restore
./restore.sh ./backups docker-compose.prod.yml

# Verify health
./healthcheck.sh docker-compose.prod.yml
```

### Laravel Commands

```bash
# Run migrations
docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force

# Clear cache
docker-compose -f docker-compose.prod.yml exec app php artisan cache:clear

# Run artisan command
docker-compose -f docker-compose.prod.yml exec app php artisan <command>
```

---

## 📞 Support Resources

### Documentation
- [README_QUICK_DEPLOY.md](README_QUICK_DEPLOY.md) - Quick start (5 min)
- [DOCKER_DEPLOYMENT_GUIDE.md](DOCKER_DEPLOYMENT_GUIDE.md) - Complete guide (30 min)
- [DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md) - Pre/post checklist
- [docs/README_DEPLOYMENT.md](docs/README_DEPLOYMENT.md) - Traditional deployment guide

### External Resources
- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)
- [Laravel Documentation](https://laravel.com/docs)
- [Nginx Documentation](https://nginx.org/en/docs/)

---

## 📈 File Structure

```
bumnag/
├── docker-compose.yml                 # Development (existing)
├── docker-compose.prod.yml            # Production (NEW)
│
├── deploy.ps1                         # Deploy script - Windows (NEW)
├── deploy.sh                          # Deploy script - Linux/Mac (NEW)
├── healthcheck.sh                     # Health check script (NEW)
├── backup.sh                          # Backup script (NEW)
├── restore.sh                         # Restore script (NEW)
├── DockerHelpers.psm1                 # PowerShell helpers (NEW)
│
├── .env.production.example            # Production config template (NEW)
│
├── README_QUICK_DEPLOY.md             # Quick start guide (NEW)
├── DOCKER_DEPLOYMENT_GUIDE.md         # Complete guide (NEW)
├── DEPLOYMENT_CHECKLIST.md            # Pre/post checklist (NEW)
├── DEPLOYMENT_FILES_INDEX.md          # This file (NEW)
│
├── docker-compose/
│   └── nginx/                         # Nginx config
└── docs/
    └── README_DEPLOYMENT.md           # Existing deployment docs
```

---

## ⚡ Quick Command Reference

```bash
# Deploy to production
./deploy.sh --environment production    # Linux
.\deploy.ps1 -Environment production    # Windows

# View status
docker-compose -f docker-compose.prod.yml ps

# View logs
docker-compose -f docker-compose.prod.yml logs -f

# Backup
./backup.sh ./backups docker-compose.prod.yml

# Health check
./healthcheck.sh docker-compose.prod.yml

# SSH into container
docker-compose -f docker-compose.prod.yml exec app bash
```

---

## 📝 Version Info

- **Created:** June 2024
- **Docker Compose Version:** 3.8+
- **PHP Version:** 8.1
- **MySQL Version:** 8.0
- **Nginx Version:** Alpine

---

## 🎯 Next Steps

1. **For First Time Deployment:**
   - Read [README_QUICK_DEPLOY.md](README_QUICK_DEPLOY.md) (5 min)
   - Copy `.env.production.example` → `.env.production`
   - Run deployment script
   - Verify with [DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md)

2. **For Maintenance:**
   - Use [healthcheck.sh](healthcheck.sh) for status
   - Use [backup.sh](backup.sh) for backups
   - Refer to [DOCKER_DEPLOYMENT_GUIDE.md](DOCKER_DEPLOYMENT_GUIDE.md) for commands

3. **For Troubleshooting:**
   - Check [DOCKER_DEPLOYMENT_GUIDE.md](DOCKER_DEPLOYMENT_GUIDE.md) - Troubleshooting section
   - Review container logs
   - Run health check script

---

**All files are ready to use! Start with [README_QUICK_DEPLOY.md](README_QUICK_DEPLOY.md)** ✨
