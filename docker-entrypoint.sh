#!/bin/sh
set -e

cd /var/www/html

# Create a key on first boot if one wasn't supplied in the deployment environment.
if [ -z "$APP_KEY" ]; then
  php artisan key:generate --force --no-interaction
fi

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/private bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

php artisan config:clear
php artisan route:clear
php artisan view:clear

exec "$@"
