#!/bin/sh
# runs every time a container starts on Vercel:
# add any new database columns first, then start the site
php artisan migrate --force --no-interaction || echo "migrate failed, starting anyway"
exec frankenphp run --config /etc/frankenphp/Caddyfile
