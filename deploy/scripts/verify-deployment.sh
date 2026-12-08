#!/bin/bash
# Production Deployment Verification Script
# Run: bash verify-deployment.sh

set -e

DOMAIN="phongkhamthucung.nauto.io.vn"
APP_DIR="/var/www/phongkhamthucung.nauto.io.vn"

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
BLUE='\033[0;34m'
NC='\033[0m'

PASS=0
FAIL=0
WARN=0

check() {
    local description="$1"
    local command="$2"
    local expected="$3"
    
    echo -ne "🔍 ${description}... "
    if eval "${command}" > /dev/null 2>&1; then
        echo -e "${GREEN}✅ PASS${NC}"
        ((PASS++))
        return 0
    else
        echo -e "${RED}❌ FAIL${NC}"
        ((FAIL++))
        return 1
    fi
}

check_warn() {
    local description="$1"
    local command="$2"
    
    echo -ne "🔍 ${description}... "
    if eval "${command}" > /dev/null 2>&1; then
        echo -e "${GREEN}✅ PASS${NC}"
        ((PASS++))
        return 0
    else
        echo -e "${YELLOW}⚠️  WARN${NC}"
        ((WARN++))
        return 1
    fi
}

echo "============================================"
echo "🔍 Production Deployment Verification"
echo "🌐 Domain: https://phongkhamthucung.nauto.io.vn"
echo "============================================"
echo ""

log "📋 System Checks"
echo "------------------"

check "Nginx is running" "systemctl is-active --quiet nginx"
check "PHP-FPM is running" "systemctl is-active --quiet php8.3-fpm"
check "MariaDB is running" "systemctl is-active --quiet mariadb"
check "Redis is running" "systemctl is-active --quiet redis-server"
check "Supervisor is running" "systemctl is-active --quiet supervisor"

echo ""
log "🌐 HTTP/HTTPS Checks"
echo "--------------------"

check "HTTP redirects to HTTPS" "curl -s -o /dev/null -w '%{http_code}' http://${DOMAIN} | grep -q '301'"
check "HTTPS returns 200" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN} | grep -q '200'"
check "SSL certificate valid" "openssl s_client -connect ${DOMAIN}:443 -servername ${DOMAIN} </dev/null 2>/dev/null | openssl x509 -noout -checkend 86400"
check "HSTS header present" "curl -s -I https://${DOMAIN} | grep -qi 'strict-transport-security'"
check "Security headers present" "curl -s -I https://${DOMAIN} | grep -qi 'x-frame-options'"

echo ""
log "🔗 Application Routes"
echo "---------------------"

check "Homepage loads" "curl -s https://${DOMAIN} | grep -q 'Phòng khám Thú cưng'"
check "Sitemap accessible" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/sitemap.xml | grep -q '200'"
check "Robots.txt accessible" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/robots.txt | grep -q '200'"
check "Services page" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/dich-vu | grep -q '200'"
check "Doctors page" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/doi-ngu-bac-si | grep -q '200'"
check "Blog page" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/tin-tuc | grep -q '200'"
check "Gallery page" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/thu-vien-anh | grep -q '200'"
check "Contact page" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/lien-he | grep -q '200'"

echo ""
log "🔐 Auth & Admin"
echo "---------------"

check "Login page" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/login | grep -q '200'"
check "Register page" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/register | grep -q '200'"
check "Admin panel accessible" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/admin | grep -q '200'"

echo ""
log "📡 Realtime (Reverb)"
echo "--------------------"

check_warn "Reverb WebSocket endpoint" "curl -s -o /dev/null -w '%{http_code}' https://${DOMAIN}/app/ | grep -q '400'"

echo ""
log "🗄️ Database & Migrations"
echo "------------------------"

cd /var/www/phongkhamthucung.nauto.io.vn
check "Migrations up to date" "php artisan migrate:status | grep -q 'No migrations found'"
check "Database connection" "php artisan db:show 2>&1 | grep -q 'Connected'"

echo ""
log "⚙️ Services Status"
echo "------------------"

check "Queue workers running" "supervisorctl status phongkhamthucung-queue-worker | grep -q 'RUNNING'"
check "Reverb server running" "supervisorctl status phongkhamthucung-queue-reverb | grep -q 'RUNNING'"
check "Scheduler running" "supervisorctl status phongkhamthucung-scheduler | grep -q 'RUNNING'"
check "Crontab configured" "crontab -u www-data -l | grep -q 'schedule:run'"

echo ""
log "📝 Logs & Storage"
echo "-----------------"

check "Storage link exists" "[ -L /var/www/phongkhamthucung.nauto.io.vn/public/storage ]"
check "Storage writable" "[ -w /var/www/phongkhamthucung.nauto.io.vn/storage/logs ]"
check "Cache writable" "[ -w /var/www/phongkhamthucung.nauto.io.vn/bootstrap/cache ]"

echo ""
log "🧪 Application Tests"
echo "--------------------"

check "Laravel test suite passes" "cd /var/www/phongkhamthucung.nauto.io.vn && php artisan test --parallel 2>&1 | grep -q 'Tests:.*passed'"

echo ""
echo "============================================"
echo "📊 VERIFICATION SUMMARY"
echo "============================================"
echo -e "✅ Passed: ${GREEN}${PASS}${NC}"
echo -e "⚠️  Warnings: ${YELLOW}${WARN}${NC}"
echo -e "❌ Failed: ${RED}${FAIL}${NC}"
echo "============================================"

if [ ${FAIL} -eq 0 ]; then
    echo -e "${GREEN}🎉 All critical checks passed! Deployment is healthy.${NC}"
    exit 0
else
    echo -e "${RED}💥 Some checks failed. Please review and fix.${NC}"
    exit 1
fi