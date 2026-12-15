#!/bin/sh
set -e

PORT="${PORT:-8000}"
sed "s/__PORT__/${PORT}/g" /etc/nginx/templates/laravel.conf.template > /etc/nginx/conf.d/laravel.conf

if [ -z "$APP_KEY" ]; then
    APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    export APP_KEY
fi

case "$APP_KEY" in
    base64:*) ;;
    *)
        APP_KEY="base64:${APP_KEY}"
        export APP_KEY
        ;;
esac

if [ -z "$APP_URL" ] && [ -n "$RENDER_EXTERNAL_URL" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi

export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
mkdir -p "$(dirname "$DB_DATABASE")" storage/app/public
touch "$DB_DATABASE"
chown -R www-data:www-data storage bootstrap/cache "$(dirname "$DB_DATABASE")"

php artisan package:discover --ansi
php artisan migrate --force
php artisan storage:link || true

USERS=$(php -r 'echo (int) (new PDO("sqlite:".getenv("DB_DATABASE")))->query("select count(*) from users")->fetchColumn();')
if [ "$USERS" = "0" ]; then
    php artisan db:seed --force
fi

chown www-data:www-data "$DB_DATABASE"

php-fpm -D
exec nginx -g 'daemon off;'
