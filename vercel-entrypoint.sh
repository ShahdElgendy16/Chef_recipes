#!/bin/sh
set -e
cd /app

if [ ! -f .env ]; then cp .env.example .env; fi

export APP_NAME="${APP_NAME:-Chef Recipes}"
export APP_ENV=${APP_ENV:-production}
export APP_DEBUG=${APP_DEBUG:-false}
export APP_URL=${APP_URL:-https://chef-recipes-shahd.vercel.app}
export ASSET_URL=${ASSET_URL:-$APP_URL}
export DB_CONNECTION=${DB_CONNECTION:-sqlite}
export DB_DATABASE=${DB_DATABASE:-/tmp/database.sqlite}
export SESSION_DRIVER=${SESSION_DRIVER:-cookie}
export CACHE_DRIVER=${CACHE_DRIVER:-array}
export QUEUE_CONNECTION=${QUEUE_CONNECTION:-sync}
export LOG_CHANNEL=${LOG_CHANNEL:-stderr}
export VIEW_COMPILED_PATH=${VIEW_COMPILED_PATH:-/tmp/views}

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

set_env APP_NAME "\"$APP_NAME\""
set_env APP_ENV "$APP_ENV"
set_env APP_DEBUG "$APP_DEBUG"
set_env APP_URL "$APP_URL"
set_env ASSET_URL "$ASSET_URL"
set_env APP_KEY "$APP_KEY"
set_env DB_CONNECTION "$DB_CONNECTION"
set_env DB_DATABASE "$DB_DATABASE"
set_env SESSION_DRIVER "$SESSION_DRIVER"
set_env CACHE_DRIVER "$CACHE_DRIVER"
set_env QUEUE_CONNECTION "$QUEUE_CONNECTION"
set_env LOG_CHANNEL "$LOG_CHANNEL"
set_env VIEW_COMPILED_PATH "$VIEW_COMPILED_PATH"

mkdir -p /tmp/views storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
if [ -z "$APP_KEY" ]; then php artisan key:generate --force; fi
touch "$DB_DATABASE"
php artisan migrate --force
php artisan db:seed --force
php artisan config:clear
php artisan view:clear
exec "$@"
