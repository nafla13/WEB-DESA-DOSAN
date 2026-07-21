#!/bin/bash
set -e

# If Render provides $PORT env, update Apache port
if [ -n "$PORT" ]; then
    sed -i "s/80/$PORT/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf
fi

# Ensure .env file exists
if [ ! -f /var/www/html/.env ]; then
    if [ -f /var/www/html/.env.example ]; then
        cp /var/www/html/.env.example /var/www/html/.env
    else
        touch /var/www/html/.env
    fi
fi

# Ensure storage & database directories exist with proper permissions
mkdir -p /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache \
         /var/www/html/database

# Ensure database.sqlite exists if using sqlite
if [ ! -f /var/www/html/database/database.sqlite ]; then
    touch /var/www/html/database/database.sqlite
fi

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database /var/www/html/.env
chmod -R 777 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database /var/www/html/.env

# Storage link
php artisan storage:link --no-interaction || true

# Generate APP_KEY if empty or default
php artisan key:generate --force || true

# Auto migrate database
echo "Running database migrations..."
php artisan migrate --force --no-interaction || true

# Seed database only if admin user does not exist yet (prevent duplicate seed on every deploy)
echo "Checking if seed is needed..."
ADMIN_EXISTS=$(php artisan tinker --execute="echo App\Models\User::where('email','admin@dosan.desa.id')->count();" 2>/dev/null | tail -1 | tr -d '[:space:]')

if [ "$ADMIN_EXISTS" = "0" ] || [ -z "$ADMIN_EXISTS" ]; then
    echo "Seeding database..."
    php artisan db:seed --force --no-interaction || true
else
    echo "Database already seeded, skipping."
fi

# Optimization caches
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Start Apache
exec apache2-foreground
