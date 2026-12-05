#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"
if [ ! -f .env ]; then
    cp .env.example .env
fi
if [ ! -f vendor/autoload.php ]; then
    composer install
fi
mkdir -p storage/framework/{sessions,views,cache/data} bootstrap/cache
if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate
fi
if grep -q '^DB_CONNECTION=sqlite$' .env; then
    touch database/database.sqlite
fi
php artisan config:clear
php artisan migrate --seed --no-interaction
php artisan serve --host=127.0.0.1 --port=8000
