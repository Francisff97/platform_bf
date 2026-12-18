#!/bin/sh
set -e
cd /var/www/html

# Storage dirs can be empty when a volume is mounted on storage/
mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan package:discover --ansi >/dev/null
php artisan storage:link >/dev/null 2>&1 || true
php artisan config:clear >/dev/null
php artisan route:clear >/dev/null
php artisan view:clear >/dev/null

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
  php artisan migrate --force
fi

exec "$@"
