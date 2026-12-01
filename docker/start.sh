#!/bin/sh
set -eu

cd /var/www/html

php artisan migrate --force
php artisan storage:link || true
php artisan config:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
