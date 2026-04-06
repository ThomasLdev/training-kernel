#!/bin/sh
set -e

# Install/update dependencies if needed
if [ ! -d /app/vendor ]; then
    composer install --no-interaction
fi

# Start FrankenPHP
frankenphp run --config /etc/caddy/Caddyfile
