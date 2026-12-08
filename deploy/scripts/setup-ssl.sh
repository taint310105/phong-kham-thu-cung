#!/bin/bash
# SSL Certificate Setup with Let's Encrypt (Certbot)
# Run as root: sudo bash setup-ssl.sh

set -e

DOMAIN="phongkhamthucung.nauto.io.vn"
EMAIL="admin@nauto.io.vn"  # Change to your email
WEBROOT="/var/www/letsencrypt"
NGINX_CONF="/etc/nginx/sites-available/phongkhamthucung.nauto.io.vn"

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

log() { echo -e "\033[0;34m[$(date '+%H:%M:%S')]\033[0m $1"; }
success() { echo -e "\033[0;32m✅ $1\033[0m"; }
warning() { echo -e "\033[1;33m⚠️  $1\033[0m"; }
error() { echo -e "\033[0;31m❌ $1\033[0m"; exit 1; }

log "🔐 Setting up SSL for ${DOMAIN}..."

# 1. Install certbot if not present
if ! command -v certbot &> /dev/null; then
    log "📦 Installing certbot..."
    apt-get update && apt-get install -y certbot python3-certbot-nginx
fi

# 2. Create webroot directory
mkdir -p ${WEBROOT}

# 3. Temporarily configure nginx for HTTP challenge
log "🔧 Configuring temporary nginx for ACME challenge..."
cat > /etc/nginx/sites-available/${DOMAIN}-temp <<EOF
server {
    listen 80;
    listen [::]:80;
    server_name ${DOMAIN} www.${DOMAIN};

    location /.well-known/acme-challenge/ {
        root ${WEBROOT};
        try_files \$uri =404;
    }

    location / {
        return 301 https://\$server_name\$request_uri;
    }
}
EOF

ln -sf /etc/nginx/sites-available/${DOMAIN}-temp /etc/nginx/sites-enabled/${DOMAIN}
nginx -t && systemctl reload nginx

# 4. Obtain certificate
log "📜 Obtaining SSL certificate from Let's Encrypt..."
certbot certonly \
    --webroot \
    --webroot-path=${WEBROOT} \
    --email ${EMAIL} \
    --agree-tos \
    --no-eff-email \
    --domains ${DOMAIN},www.${DOMAIN} \
    --non-interactive

# 5. Deploy production nginx config
log "🔧 Deploying production nginx configuration..."
if [ -f "deploy/nginx/phongkhamthucung.nauto.io.vn.conf" ]; then
    cp deploy/nginx/phongkhamthucung.nauto.io.vn.conf ${NGINX_CONF}
else
    warning "Production nginx config not found at deploy/nginx/phongkhamthucung.nauto.io.vn.conf"
fi

# Remove temp config
rm -f /etc/nginx/sites-enabled/${DOMAIN}
rm -f /etc/nginx/sites-available/${DOMAIN}-temp

# Enable production config
ln -sf ${NGINX_CONF} /etc/nginx/sites-enabled/${DOMAIN}

# 6. Test and reload nginx
nginx -t && systemctl reload nginx

# 7. Setup auto-renewal
log "🔄 Setting up auto-renewal..."
cat > /etc/cron.d/certbot-renew <<EOF
# Certbot auto-renewal for ${DOMAIN}
0 0,12 * * * root certbot renew --quiet --post-hook "systemctl reload nginx" --webroot-path=${WEBROOT}
EOF

# 8. Test renewal
log "🧪 Testing certificate renewal..."
certbot renew --dry-run

success "✅ SSL setup completed for ${DOMAIN}"
echo ""
echo "📋 Certificate info:"
certbot certificates -d ${DOMAIN}

echo ""
echo "🔗 Test your site: https://${DOMAIN}"
echo "🔒 SSL Labs test: https://www.ssllabs.com/ssltest/analyze.html?d=${DOMAIN}"