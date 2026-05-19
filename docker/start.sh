#!/usr/bin/env sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    php artisan key:generate --force --no-interaction
fi

touch "${DB_DATABASE:-/app/database/database.sqlite}"

php artisan migrate --force --seed
php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
