# Image Vercel builds to run the site (Container Runtime, FrankenPHP).
FROM dunglas/frankenphp:1-php8.4-bookworm AS base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions pdo_pgsql intl zip opcache
# photos and receipts up to 4 MB (Vercel takes requests up to 4.5 MB)
RUN printf "upload_max_filesize=4M\npost_max_size=4M\nmemory_limit=256M\n" > "$PHP_INI_DIR/conf.d/uploads.ini"
WORKDIR /app

FROM base AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist
COPY . .
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --optimize --no-dev

FROM base AS runtime
COPY --from=dependencies --chown=www-data:www-data /app /app
COPY Caddyfile /etc/frankenphp/Caddyfile
RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy
ENV PORT=80
USER www-data
# new migrations run by themselves on each deploy
CMD ["sh", "/app/start.sh"]
