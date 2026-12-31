#!/bin/sh
set -eu
: "${APP_KEY:?Missing private application key}"
: "${DB_URL:?Missing dedicated PostgreSQL connection}"
DEMO_HOST="${RAILWAY_PUBLIC_DOMAIN:-${RENDER_EXTERNAL_HOSTNAME:-}}"
: "${DEMO_HOST:?Configure the public service domain}"
case "$DEMO_HOST" in *[!a-zA-Z0-9.-]*) exit 1 ;; esac
case "$DB_URL" in postgres://*|postgresql://*) ;; *) exit 1 ;; esac
export APP_ENV=production APP_DEBUG=false PORTFOLIO_DEMO=true
export APP_URL="https://$DEMO_HOST" ASSET_URL="https://$DEMO_HOST"
export DB_CONNECTION=pgsql DB_SSLMODE=require SESSION_DRIVER=database CACHE_STORE=database
export SESSION_SECURE_COOKIE=true SESSION_HTTP_ONLY=true SESSION_SAME_SITE=lax SESSION_LIFETIME=40
export QUEUE_CONNECTION=sync MAIL_MAILER=array LOG_CHANNEL=stderr LOG_LEVEL=warning
export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256",getenv("APP_KEY"),true));')"
php artisan migrate --force --no-interaction
php artisan db:seed --class=PortfolioSeeder --force --no-interaction
exec apache2-foreground
