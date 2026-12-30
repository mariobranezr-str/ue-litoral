# PHP-FPM para desarrollo local. La imagen de producción se define en el sprint de despliegue.
FROM php:8.4-fpm-trixie

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libicu-dev libpq-dev libzip-dev \
    && docker-php-ext-install -j"$(nproc)" bcmath intl opcache pcntl pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY php.ini /usr/local/etc/php/conf.d/zz-litoral.ini

# Mismo UID/GID que el usuario del equipo: lo que crea el contenedor no queda como root.
ARG HOST_UID=1000
ARG HOST_GID=1000
RUN groupadd --non-unique --gid "$HOST_GID" app \
    && useradd --non-unique --uid "$HOST_UID" --gid app --create-home --shell /bin/bash app

WORKDIR /var/www/html
USER app
