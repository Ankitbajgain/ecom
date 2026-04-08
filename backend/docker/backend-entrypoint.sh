#!/bin/sh
set -eu

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

composer install --no-interaction

until mysqladmin ping -h"${DB_HOST}" -P"${DB_PORT}" -u"${DB_USERNAME}" -p"${DB_PASSWORD}" --silent; do
  echo "Waiting for MySQL to become available..."
  sleep 2
done

if grep -q '^APP_KEY=$' .env; then
  php artisan key:generate --force
fi

php artisan config:clear
php artisan migrate --force --seed
php artisan storage:link || true

exec php artisan serve --host=0.0.0.0 --port=8000