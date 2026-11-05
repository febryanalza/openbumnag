# 📋 Deployment Checklist untuk BUMNag

Gunakan checklist ini untuk memastikan deployment berjalan dengan lancar.

## Pre-Deployment Checklist

### Environment Setup
- [ ] Docker Desktop sudah diinstall dan berjalan
- [ ] Docker Compose sudah diinstall
- [ ] Git sudah diinstall
- [ ] User 'deployer' sudah dibuat di server
- [ ] SSH key sudah dikonfigurasi untuk user deployer

### Code & Configuration
- [ ] Repository sudah di-clone ke server
- [ ] `.env.production` sudah dibuat dari `.env.production.example`
- [ ] APP_KEY sudah di-generate
- [ ] APP_URL sudah di-set ke domain yang benar
- [ ] Database credentials sudah di-update (BUKAN default!)
- [ ] Mail configuration sudah dikonfigurasi
- [ ] Midtrans credentials sudah diset (jika menggunakan payment)

### Security
- [ ] Strong database password sudah diset (minimal 16 karakter)
- [ ] APP_DEBUG = false untuk production
- [ ] APP_ENV = production
- [ ] Firewall sudah dikonfigurasi (allow 22, 80, 443)
- [ ] SSH hanya allow key-based authentication

### Server Resources
- [ ] Server memiliki minimal 2GB RAM
- [ ] Server memiliki minimal 10GB storage
- [ ] Server memiliki stable internet connection
- [ ] Disk space cukup untuk database growth

## Deployment Process

### Step 1: Preparation (5 menit)
- [ ] SSH ke server: `ssh deployer@your-server-ip`
- [ ] Navigate ke project: `cd bumnag`
- [ ] Verify docker running: `docker ps`
- [ ] Check storage directory: `ls -la storage/`

### Step 2: Setup (2 menit)
- [ ] Copy environment: `cp .env.production.example .env.production`
- [ ] Edit configuration: `nano .env.production`
- [ ] Verify all critical settings diupdate

### Step 3: Deploy (10-15 menit)
- [ ] Run deploy script: `./deploy.sh --environment production`
- [ ] Verify all steps berhasil (JANGAN interrupt!)
- [ ] Check logs: `docker-compose -f docker-compose.prod.yml logs`

### Step 4: Verification (5 menit)
- [ ] Check containers: `docker-compose -f docker-compose.prod.yml ps`
- [ ] Test HTTP connection: `curl http://localhost/`
- [ ] Check Laravel logs: `docker-compose exec app tail -f storage/logs/laravel.log`
- [ ] Test database: `docker-compose exec db mysqladmin ping -h localhost`

## Post-Deployment Checklist

### Testing
- [ ] Homepage accessible di browser
- [ ] Admin panel login working
- [ ] Database connection OK
- [ ] Storage/File upload working
- [ ] API endpoints responding

### Monitoring
- [ ] Setup log monitoring: `docker-compose logs -f`
- [ ] Monitor disk space: `df -h`
- [ ] Monitor memory: `docker stats`
- [ ] Setup alerts untuk error logs

### Security Final Check
- [ ] SSL certificate installed
- [ ] HTTPS redirect configured
- [ ] Database accessible hanya dari app container
- [ ] File permissions correct
- [ ] SSH port 22 restricted
- [ ] API rate limiting configured

### Backup & Recovery
- [ ] Database backup sudah dilakukan
- [ ] Backup script dijalankan daily
- [ ] Recovery procedure sudah ditesting
- [ ] Backup storage location aman

### Maintenance
- [ ] Setup log rotation
- [ ] Setup auto-backup cronjob
- [ ] Setup monitoring alerts
- [ ] Document access credentials (di password manager)
- [ ] Create deployment runbook

## Troubleshooting Checklist

Jika ada masalah, cek berikut:

### Container Issues
- [ ] Docker daemon running: `sudo service docker status`
- [ ] Check docker logs: `docker logs container-name`
- [ ] Check compose file: `docker-compose -f docker-compose.prod.yml config`
- [ ] Restart containers: `docker-compose -f docker-compose.prod.yml restart`

### Database Issues
- [ ] Check DB container: `docker-compose logs db`
- [ ] Test connection: `docker-compose exec db mysqladmin ping -u root`
- [ ] Check credentials di .env.production
- [ ] Check disk space: `docker exec db df -h /var/lib/mysql`

### Application Issues
- [ ] Check app logs: `docker-compose logs app`
- [ ] Check Laravel logs: `docker-compose exec app tail -f storage/logs/laravel.log`
- [ ] Run migrations: `docker-compose exec app php artisan migrate --force`
- [ ] Clear cache: `docker-compose exec app php artisan cache:clear`

### Nginx/Web Server Issues
- [ ] Check nginx logs: `docker-compose logs webserver`
- [ ] Test nginx config: `docker-compose exec webserver nginx -t`
- [ ] Check port availability: `netstat -tlnp | grep :80`
- [ ] Restart nginx: `docker-compose restart webserver`

## Performance Optimization

Setelah deployment, lakukan optimization:

- [ ] Enable query cache di database
- [ ] Setup Redis untuk cache (optional)
- [ ] Enable gzip compression di Nginx
- [ ] Setup CDN untuk static files (optional)
- [ ] Enable database backups
- [ ] Monitor slow queries

## Documentation

- [ ] Create/update runbook untuk:
  - [ ] Deployment procedure
  - [ ] Emergency procedures
  - [ ] Recovery procedure
  - [ ] Maintenance schedule
- [ ] Document sistem architecture
- [ ] Document access credentials (secure storage)
- [ ] Create monitoring dashboard

## Regular Maintenance Schedule

### Daily
- [ ] Monitor error logs
- [ ] Check disk space

### Weekly
- [ ] Verify backups completed
- [ ] Check database size
- [ ] Review security logs

### Monthly
- [ ] Database optimization: `OPTIMIZE TABLE *`
- [ ] Update Docker images
- [ ] Test backup restore
- [ ] Update security patches

### Quarterly
- [ ] Full security audit
- [ ] Performance review
- [ ] Disaster recovery drill

---

**Deployment Date:** _________________
**Deployed By:** _________________
**Notes:** _________________________________________________

---

✅ Setelah semua checklist selesai, deployment dianggap COMPLETE dan STABLE!
