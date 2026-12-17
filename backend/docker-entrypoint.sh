#!/bin/sh
set -e

php artisan config:clear
php artisan migrate --force --seed

# --no-reload keeps the container/Railway environment variables (DB_*, APP_KEY, ...)
# instead of letting the .env file override them in the PHP server workers.
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}" --no-reload
