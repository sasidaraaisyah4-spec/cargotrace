#!/bin/sh
set -e

echo "==> Running Wasmer Deploy / Startup Preparation for CargoTrace..."

# Check and execute migrations safely in production (force & no-interaction)
if [ -n "$DB_HOST" ] && [ "$DB_HOST" != "127.0.0.1" ]; then
    echo "==> Production Database detected ($DB_HOST). Running migrations with --force..."
    php artisan migrate --force --no-interaction || true
    echo "==> Running idempotent seeders..."
    php artisan db:seed --force --no-interaction || true
else
    echo "==> Standalone / SQLite container setup..."
    mkdir -p database
    touch database/database.sqlite
    php artisan migrate --force --no-interaction || true
    php artisan db:seed --force --no-interaction || true
fi

# In production, ensure storage and bootstrap cache directories are writable
mkdir -p storage/framework/views storage/framework/sessions storage/framework/cache
chmod -R 777 storage bootstrap/cache || true

# Clear and optimize configuration for production
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

echo "==> Starting web application..."
exec php -d variables_order=EGPCS -S 0.0.0.0:8080 -t public
