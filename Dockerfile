FROM composer:2 AS vendor

WORKDIR /app
COPY composer.json composer.lock ./
# L'image Composer récente est en PHP 8.5. On ignore la plateforme ici,
# le site tourne ensuite sur PHP 8.3.
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader --ignore-platform-reqs

COPY . .
RUN composer dump-autoload --optimize --no-dev --no-interaction --no-scripts

FROM node:22-bookworm-slim AS assets

WORKDIR /app
COPY --from=vendor /app /app
RUN npm ci && npm run build && rm -rf node_modules

FROM php:8.3-fpm-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        nginx \
        libsqlite3-dev \
        libzip-dev \
        libicu-dev \
        unzip \
    && docker-php-ext-install pdo_sqlite zip intl \
    && rm -rf /var/lib/apt/lists/* \
    && echo 'clear_env = no' > /usr/local/etc/php-fpm.d/zz-env.conf \
    && rm -f /etc/nginx/sites-enabled/default

WORKDIR /var/www/html
COPY --from=assets /app /var/www/html
COPY docker/nginx.conf /etc/nginx/templates/laravel.conf.template
COPY docker/entrypoint.sh /entrypoint.sh

RUN chmod +x /entrypoint.sh \
    && chmod -R a+rX /var/www/html \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache database

ENV PORT=8000
EXPOSE 8000

ENTRYPOINT ["/entrypoint.sh"]
