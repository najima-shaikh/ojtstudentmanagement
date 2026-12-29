#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Bind Apache dynamically to Render's assigned $PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Suppress Apache ServerName warning
echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf
a2enconf servername >/dev/null 2>&1 || true

# Ensure storage link and writable permissions
php artisan storage:link >/dev/null 2>&1 || true
chown -R www-data:www-data storage bootstrap/cache || true

# Warm caches using production environment variables
php artisan config:clear >/dev/null 2>&1 || true
php artisan config:cache || true
php artisan view:cache || true

exec apache2-foreground
