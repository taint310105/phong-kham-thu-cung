#!/bin/bash
# Cronjob Setup Script for Phòng Khám Thú Cưng
# Run as root: sudo bash setup-cron.sh

set -e

APP_DIR="/var/www/phongkhamthucung.nauto.io.vn"
PHP_BIN="/usr/bin/php"
USER="www-data"

echo "🔧 Setting up cronjobs for Phòng Khám Thú Cưng..."

# Create crontab for www-data user
cat > /tmp/phongkham-cron <<EOF
# Phòng Khám Thú Cưng - Cron Jobs
# Generated on $(date)

# Laravel Scheduler - Run every minute
* * * * * cd ${APP_DIR} && ${PHP_BIN} artisan schedule:run >> /dev/null 2>&1

# Daily backup at 2:00 AM
0 2 * * * cd ${APP_DIR} && ${PHP_BIN} artisan backup:run --only-db >> storage/logs/backup.log 2>&1

# Weekly cleanup - Remove old logs (keep 30 days)
0 3 * * 0 find ${APP_DIR}/storage/logs -name "*.log" -mtime +30 -delete

# Monthly database optimization
0 4 1 * * cd ${APP_DIR} && ${PHP_BIN} artisan db:optimize >> storage/logs/db-optimize.log 2>&1

# Daily SSL certificate check (Let's Encrypt auto-renewal handled by certbot)
# 0 0 * * * certbot renew --quiet --post-hook "systemctl reload nginx"
EOF

# Install crontab for www-data
crontab -u ${USER} /tmp/phongkham-cron
rm /tmp/phongkham-cron

echo "✅ Cronjobs installed for user: ${USER}"
echo ""
echo "📋 Current crontab:"
crontab -u ${USER} -l

echo ""
echo "🔍 Verifying Laravel scheduler commands..."
sudo -u ${USER} ${PHP_BIN} ${APP_DIR}/artisan schedule:list