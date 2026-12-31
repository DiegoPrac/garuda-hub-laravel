#!/bin/sh
set -eu
: "${APP_KEY:?Missing private application key}"
: "${DB_URL:?Missing dedicated PostgreSQL connection}"
: "${RENDER_EXTERNAL_HOSTNAME:?Missing Render hostname}"
case "$DB_URL" in postgres://*|postgresql://*) ;; *) exit 1 ;; esac
export APP_ENV=production APP_DEBUG=false PORTFOLIO_DEMO=true
export APP_URL="https://$RENDER_EXTERNAL_HOSTNAME" ASSET_URL="https://$RENDER_EXTERNAL_HOSTNAME"
export DB_CONNECTION=pgsql DB_SSLMODE=require SESSION_DRIVER=database CACHE_STORE=database
export SESSION_SECURE_COOKIE=true SESSION_HTTP_ONLY=true SESSION_SAME_SITE=lax SESSION_LIFETIME=40
export QUEUE_CONNECTION=sync MAIL_MAILER=array LOG_CHANNEL=stderr LOG_LEVEL=warning
export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256",getenv("APP_KEY"),true));')"
php artisan migrate --force --no-interaction
php artisan db:seed --class=PortfolioSeeder --force --no-interaction
exec apache2-foreground
