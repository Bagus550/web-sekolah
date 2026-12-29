#!/usr/bin/env bash
set -e

mkdir -p /var/www/html/storage/framework/{cache,sessions,views} /var/www/html/storage/logs
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# [OPSIONAL] Hapus jika tidak pakai public storage
php artisan storage:link || true

# [OPSIONAL] Optimasi cache di production
if [ "${APP_ENV}" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

# [OPSIONAL] Migrasi otomatis hanya jika RUN_MIGRATIONS=true di env
if [ "${RUN_MIGRATIONS}" = "true" ]; then
    php artisan migrate --force
fi

exec /usr/bin/supervisord -c /etc/supervisord.conf
