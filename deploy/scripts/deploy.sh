#!/bin/bash
# Production Deployment Script for Phòng Khám Thú Cưng
# Usage: sudo bash deploy.sh [branch] (default: main)

set -e

# Configuration
APP_NAME="phongkhamthucung"
APP_DIR="/var/www/phongkhamthucung.nauto.io.vn"
REPO_URL="https://github.com/taint310105/phong-kham-thu-cung.git"
BRANCH="${1:-main}"
PHP_BIN="/usr/bin/php"
COMPOSER_BIN="/usr/local/bin/composer"
NODE_BIN="/usr/bin/node"
NPM_BIN="/usr/bin/npm"
USER="www-data"

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

log() {
    echo -e "${BLUE}[$(date '+%Y-%m-%d %H:%M:%S')]${NC} $1"
}

success() {
    echo -e "${GREEN}✅ $1${NC}"
}

warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

error() {
    echo -e "${RED}❌ $1${NC}"
    exit 1
}

# Check if running as root
if [[ $EUID -ne 0 ]]; then
   error "This script must be run as root"
fi

log "🚀 Starting deployment of ${APP_NAME} (branch: ${BRANCH})"

# 1. Create directory if not exists
if [ ! -d "${APP_DIR}" ]; then
    log "📁 Creating application directory..."
    mkdir -p "${APP_DIR}"
    chown ${USER}:${USER} "${APP_DIR}"
fi

cd "${APP_DIR}"

# 2. Clone or pull repository
if [ ! -d ".git" ]; then
    log "📥 Cloning repository..."
    sudo -u ${USER} git clone --branch ${BRANCH} ${REPO_URL} .
else
    log "🔄 Pulling latest changes..."
    sudo -u ${USER} git fetch origin
    sudo -u ${USER} git checkout ${BRANCH}
    sudo -u ${USER} git pull origin ${BRANCH}
fi

# 3. Install/Update PHP dependencies
log "📦 Installing PHP dependencies..."
sudo -u ${USER} ${COMPOSER_BIN} install --no-dev --optimize-autoloader --no-interaction

# 4. Install/Update Node dependencies & Build assets
log "📦 Installing Node dependencies & building assets..."
sudo -u ${USER} ${NPM_BIN} ci --production=false
sudo -u ${USER} ${NPM_BIN} run build

# 5. Environment file
if [ ! -f ".env" ]; then
    warning "No .env file found! Copying from .env.production..."
    cp .env.production .env
    warning "⚠️  Please edit .env with your production credentials!"
    exit 1
fi

# 6. Generate app key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    log "🔑 Generating application key..."
    sudo -u ${USER} ${PHP_BIN} artisan key:generate --force
fi

# 7. Storage link
log "🔗 Creating storage link..."
sudo -u ${USER} ${PHP_BIN} artisan storage:link

# 8. Database migrations
log "🗄️ Running database migrations..."
sudo -u ${USER} ${PHP_BIN} artisan migrate --force

# 9. Clear and cache config
log "⚡ Optimizing application..."
sudo -u ${USER} ${PHP_BIN} artisan config:clear
sudo -u ${USER} ${PHP_BIN} artisan route:clear
sudo -u ${USER} ${PHP_BIN} artisan view:clear
sudo -u ${USER} ${PHP_BIN} artisan event:clear

sudo -u ${USER} ${PHP_BIN} artisan config:cache
sudo -u ${USER} ${PHP_BIN} artisan route:cache
sudo -u ${USER} ${PHP_BIN} artisan view:cache
sudo -u ${USER} ${PHP_BIN} artisan event:cache

# 10. Optimize autoloader
log "🚀 Optimizing Composer autoloader..."
sudo -u ${USER} ${COMPOSER_BIN} dump-autoload --optimize --classmap-authoritative

# 11. Set permissions
log "🔐 Setting permissions..."
chown -R ${USER}:${USER} "${APP_DIR}"
chmod -R 755 "${APP_DIR}"
chmod -R 775 "${APP_DIR}/storage"
chmod -R 775 "${APP_DIR}/bootstrap/cache"

# 12. Restart services
log "🔄 Restarting services..."
systemctl reload nginx
supervisorctl reread
supervisorctl update
supervisorctl restart phongkhamthucung:*

# 12. Run tests
log "🧪 Running tests..."
sudo -u ${USER} ${PHP_BIN} artisan test --parallel 2>&1 | tail -20

success "🎉 Deployment completed successfully!"
echo ""
echo "📋 Post-deployment checklist:"
echo "  1. Verify .env has correct production values"
echo "  2. Check SSL certificate: certbot certificates"
echo "  3. Test website: https://phongkhamthucung.nauto.io.vn"
echo "  4. Test admin panel: https://phongkhamthucung.nauto.io.vn/admin"
echo "  5. Test Reverb: Check browser console for WebSocket connection"
echo "  6. Check logs: tail -f storage/logs/laravel.log"
echo "  7. Verify scheduler: crontab -u www-data -l"
echo "  8. Verify queue workers: supervisorctl status phongkhamthucung:*"
echo ""
echo "🔗 Application URL: https://phongkhamthucung.nauto.io.vn"