#!/bin/sh
set -e
cd /var/www/html

if [ ! -f .env ]; then cp .env.example .env; fi

export APP_ENV=${APP_ENV:-production}
export APP_DEBUG=${APP_DEBUG:-false}
export DB_CONNECTION=${DB_CONNECTION:-sqlite}
export DB_DATABASE=${DB_DATABASE:-/var/www/html/database/database.sqlite}
export SESSION_DRIVER=${SESSION_DRIVER:-file}
export CACHE_DRIVER=${CACHE_DRIVER:-file}
export QUEUE_CONNECTION=${QUEUE_CONNECTION:-sync}
export LOG_CHANNEL=${LOG_CHANNEL:-stderr}
if [ -n "$RENDER_EXTERNAL_URL" ]; then export APP_URL=${APP_URL:-$RENDER_EXTERNAL_URL}; fi

set_env() {
  key="$1"; value="$2"
  if [ -n "$value" ]; then
    if grep -q "^$key=" .env; then
      sed -i "s|^$key=.*|$key=$value|" .env
    else
      echo "$key=$value" >> .env
    fi
  fi
}
set_env APP_NAME "${APP_NAME:-Chef Recipes}"
set_env APP_ENV "$APP_ENV"
set_env APP_DEBUG "$APP_DEBUG"
set_env APP_URL "$APP_URL"
set_env APP_KEY "$APP_KEY"
set_env DB_CONNECTION "$DB_CONNECTION"
set_env DB_DATABASE "$DB_DATABASE"
set_env SESSION_DRIVER "$SESSION_DRIVER"
set_env CACHE_DRIVER "$CACHE_DRIVER"
set_env QUEUE_CONNECTION "$QUEUE_CONNECTION"
set_env LOG_CHANNEL "$LOG_CHANNEL"

if [ -z "$APP_KEY" ]; then php artisan key:generate --force; fi
mkdir -p "$(dirname "$DB_DATABASE")" storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
touch "$DB_DATABASE"
chown -R www-data:www-data storage bootstrap/cache database
php artisan migrate --force
php artisan db:seed --force
php artisan config:clear
php artisan view:clear
chown -R www-data:www-data storage bootstrap/cache database

PORT_TO_USE=${PORT:-80}
sed -i "s|^Listen .*|Listen $PORT_TO_USE|" /etc/apache2/ports.conf
sed -i "s|<VirtualHost \*:.*>|<VirtualHost *:$PORT_TO_USE>|" /etc/apache2/sites-available/000-default.conf

exec "$@"
