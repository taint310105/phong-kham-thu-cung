# 🚀 Production Deployment Checklist - Phòng Khám Thú Cưng

## 📋 Pre-Deployment Requirements

### Server Specifications (Minimum)
- [ ] **OS**: Ubuntu 22.04 LTS / 24.04 LTS
- [ ] **CPU**: 2+ vCPUs
- [ ] **RAM**: 4GB+ (8GB recommended)
- [ ] **Storage**: 50GB+ SSD
- [ ] **Network**: Public IPv4, IPv6 support

### Software Stack
- [ ] **Web Server**: Nginx 1.24+
- [ ] **PHP**: 8.3+ with extensions: bcmath, ctype, curl, dom, fileinfo, gd, iconv, mbstring, openssl, pdo, pdo_mysql, tokenizer, xml, xmlwriter, zip, redis, imagick
- [ ] **Database**: MariaDB 10.6+ / MySQL 8.0+
- [ ] **Cache**: Redis 7+
- [ ] **Queue/Reverb**: Node.js 20+ (for Reverb), Supervisor
- [ ] **SSL**: Certbot (Let's Encrypt)
- [ ] **Composer**: 2.6+
- [ ] **Node.js**: 20+ LTS

### Domain & DNS
- [ ] **Domain**: `phongkhamthucung.nauto.io.vn`
- [ ] **Subdomain**: `www.phongkhamthucung.nauto.io.vn`
- [ ] **A Record**: Point to server IP
- [ ] **AAAA Record**: Point to server IPv6 (if available)
- [ ] **CA Record**: For Let's Encrypt (optional)

---

## 🔧 Server Setup

### 1. System Updates & Packages
```bash
apt-get update && apt-get upgrade -y
apt-get install -y nginx mariadb-server redis-server php8.3-fpm php8.3-{bcmath,ctype,curl,dom,fileinfo,gd,iconv,mbstring,openssl,pdo,pdo_mysql,tokenizer,xml,xmlwriter,zip,redis,imagick,cli,common} certbot python3-certbot-nginx supervisor git composer nodejs npm
```

### 2. MariaDB Secure Installation
```bash
mysql_secure_installation
# Set root password, remove anonymous users, disallow remote root login, remove test database

# Create application database & user
mysql -u root -p -e "
CREATE DATABASE phong_kham_thu_cung CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'phongkham_user'@'localhost' IDENTIFIED BY 'SECURE_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON phong_kham_thu_cung.* TO 'phongkham_user'@'localhost';
FLUSH PRIVILEGES;
"
```

### 3. Redis Configuration
```bash
# /etc/redis/redis.conf
# bind 127.0.0.1
# requirepass SECURE_REDIS_PASSWORD
# maxmemory 256mb
# maxmemory-policy allkeys-lru
systemctl restart redis-server
```

### 4. PHP-FPM Tuning
```ini
; /etc/php/8.3/fpm/pool.d/www.conf
pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35
pm.max_requests = 500

; php.ini
memory_limit = 512M
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
opcache.enable = 1
opcache.memory_consumption = 256
opcache.interned_strings_buffer = 16
opcache.max_accelerated_files = 20000
opcache.validate_timestamps = 0
opcache.save_comments = 1
```

---

## 🚀 Application Deployment

### 1. Clone Repository
```bash
mkdir -p /var/www/phongkhamthucung.nauto.io.vn
cd /var/www/phongkhamthucung.nauto.io.vn
git clone --branch main https://github.com/taint310105/phong-kham-thu-cung.git .
chown -R www-data:www-data .
```

### 2. Environment Configuration
```bash
cp .env.production .env
# Edit .env with production values:
# - APP_KEY (run: php artisan key:generate)
# - DB_PASSWORD
# - REDIS_PASSWORD
# - MAIL_* credentials
# - REVERB_* keys
# - ADMIN_EMAIL
```

### 3. Install Dependencies & Build
```bash
# PHP dependencies
composer install --no-dev --optimize-autoloader --no-interaction

# Node dependencies & build
npm ci --production=false
npm run build

# Laravel setup
php artisan key:generate --force
php artisan storage:link
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
composer dump-autoload --optimize --classmap-authoritative
```

### 3. Permissions
```bash
chown -R www-data:www-data /var/www/phongkhamthucung.nauto.io.vn
chmod -R 755 /var/www/phongkhamthucung.nauto.io.vn
chmod -R 775 storage bootstrap/cache
```

---

## 🔐 SSL & Nginx

### 1. SSL Certificate (Let's Encrypt)
```bash
# Temporary config for ACME challenge
# Then obtain certificate
certbot certonly --webroot -w /var/www/letsencrypt \
    -d phongkhamthucung.nauto.io.vn -d www.phongkhamthucung.nauto.io.vn \
    --email admin@nauto.io.vn --agree-tos --non-interactive
```

### 2. Deploy Production Nginx Config
```bash
cp deploy/nginx/phongkhamthucung.nauto.io.vn.conf /etc/nginx/sites-available/phongkhamthucung.nauto.io.vn
ln -sf /etc/nginx/sites-available/phongkhamthucung.nauto.io.vn /etc/nginx/sites-enabled/
nginx -t && systemctl reload nginx
```

### 3. Auto-renewal
```bash
# /etc/cron.d/certbot-renew
0 0,12 * * * root certbot renew --quiet --post-hook "systemctl reload nginx"
```

---

## ⚙️ Services Configuration

### 1. Supervisor (Queue Workers, Reverb, Scheduler)
```bash
cp deploy/supervisor/phongkhamthucung.conf /etc/supervisor/conf.d/
supervisorctl reread && supervisorctl update
supervisorctl status phongkhamthucung:*
```

### 2. Cron Jobs
```bash
# Run as root
bash deploy/scripts/setup-cron.sh
```

### 3. Systemd Services
```bash
systemctl enable nginx mariadb redis-server php8.3-fpm supervisor
systemctl start nginx mariadb redis-server php8.3-fpm supervisor
```

---

## 🔍 Verification

### Run Verification Script
```bash
bash deploy/scripts/verify-deployment.sh
```

### Manual Checks
- [ ] **Homepage**: https://phongkhamthucung.nauto.io.vn
- [ ] **Admin Panel**: https://phongkhamthucung.nauto.io.vn/admin
- [ ] **Login/Register**: https://phongkhamthucung.nauto.io.vn/login
- [ ] **Services**: https://phongkhamthucung.nauto.io.vn/dich-vu
- [ ] **Doctors**: https://phongkhamthucung.nauto.io.vn/doi-ngu-bac-si
- [ ] **Blog**: https://phongkhamthucung.nauto.io.vn/tin-tuc
- [ ] **Gallery**: https://phongkhamthucung.nauto.io.vn/thu-vien-anh
- [ ] **Contact**: https://phongkhamthucung.nauto.io.vn/lien-he
- [ ] **Sitemap**: https://phongkhamthucung.nauto.io.vn/sitemap.xml
- [ ] **Robots**: https://phongkhamthucung.nauto.io.vn/robots.txt
- [ ] **SSL Test**: https://www.ssllabs.com/ssltest/analyze.html?d=phongkhamthucung.nauto.io.vn

### API/Realtime
- [ ] **Reverb WebSocket**: Check browser console for connection
- [ ] **Booking flow**: Test complete booking with time slots
- [ ] **Admin dashboard**: Real-time stats updates
- [ ] **Email test**: Trigger vaccine reminder manually

---

## 📊 Monitoring & Maintenance

### Log Rotation
```bash
# /etc/logrotate.d/phongkhamthucung
/var/www/phongkhamthucung.nauto.io.vn/storage/logs/*.log {
    daily
    missingok
    rotate 30
    compress
    delaycompress
    notifempty
    create 640 www-data www-data
}
```

### Backup Strategy
```bash
# Daily database backup (2 AM)
0 2 * * * cd /var/www/phongkhamthucung.nauto.io.vn && php artisan backup:run --only-db

# Weekly full backup (Sunday 3 AM)
0 3 * * 0 tar -czf /backups/phongkham-$(date +\%Y\%m\%d).tar.gz /var/www/phongkhamthucung.nauto.io.vn --exclude=node_modules --exclude=vendor --exclude=.git
```

### Health Checks
```bash
# Uptime monitoring (add to uptime robot / betteruptime)
# - https://phongkhamthucung.nauto.io.vn/up (Laravel health endpoint)
# - SSL expiry monitoring
# - Disk space monitoring
```

---

## 🚨 Rollback Plan

```bash
# Quick rollback to previous commit
cd /var/www/phongkhamthucung.nauto.io.vn
git log --oneline -10
git checkout <previous-commit-hash>
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
supervisorctl restart phongkhamthucung:*
systemctl reload nginx
```

---

## 📞 Emergency Contacts

- **Server Provider**: [Your VPS Provider Support]
- **Domain Registrar**: [Your Domain Provider]
- **SSL/Let's Encrypt**: https://letsencrypt.org/docs/
- **Laravel Docs**: https://laravel.com/docs/deployment

---

## ✅ Final Sign-off

| Check | Status | Verified By | Date |
|-------|--------|-------------|------|
| Server provisioned | ☐ | | |
| Database created | ☐ | | |
| Application deployed | ☐ | | |
| SSL configured | ☐ | | |
| Nginx configured | ☐ | | |
| Supervisor running | ☐ | | |
| Cron jobs active | ☐ | | |
| All routes accessible | ☐ | | |
| SSL Labs A+ rating | ☐ | | |
| Tests passing | ☐ | | |
| Backup configured | ☐ | | |
| Monitoring active | ☐ | | |
| **Go Live** | ☐ | | |

---

**Deployment Complete! 🎉**

> **Next Steps**: Monitor logs for first 24h, verify email delivery, test booking flow end-to-end, confirm realtime updates work across devices.