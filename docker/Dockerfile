FROM dunglas/frankenphp:latest-php8.3

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN install-php-extensions \
    opcache \
    intl \
    pdo_pgsql \
    pdo_mysql

WORKDIR /app

COPY Caddyfile /etc/caddy/Caddyfile
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["entrypoint.sh"]
