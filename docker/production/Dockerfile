# Imagen de producción. Se construye desde la raíz del proyecto:
#   docker compose --env-file .env.production -f docker-compose.prod.yml build
# No lleva Node, Vite, Composer, pruebas ni ningún .env.

# --- PHP con las mismas extensiones que en desarrollo ---------------------------------------
FROM php:8.4-fpm-trixie AS base
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip libicu-dev libpq-dev libzip-dev \
    && docker-php-ext-install -j"$(nproc)" bcmath intl opcache pcntl pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/html

# --- Dependencias de PHP, sin las de desarrollo ----------------------------------------------
FROM base AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist
COPY . .
RUN composer dump-autoload --no-dev --optimize --no-interaction

# --- Estilos y JavaScript compilados ----------------------------------------------------------
# Lleva PHP porque el plugin de Wayfinder ejecuta `php artisan` para generar las rutas tipadas.
FROM node:24-trixie-slim AS assets
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates php8.4-cli php8.4-bcmath php8.4-curl php8.4-intl php8.4-mbstring \
        php8.4-pgsql php8.4-xml php8.4-zip \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/html
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY --from=vendor /var/www/html ./
# El nombre que se ve en la pestaña del navegador queda fijo al compilar.
ARG APP_NAME="U.E. Litoral"
# Laravel exige una clave para arrancar: una al azar, que no pasa a la imagen final.
RUN APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')" \
    VITE_APP_NAME="$APP_NAME" npm run build

# --- Aplicación (PHP-FPM y programador de tareas) ---------------------------------------------
FROM base AS app
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-litoral.ini
COPY docker/production/php.ini /usr/local/etc/php/conf.d/zzz-production.ini
COPY docker/production/entrypoint.sh /usr/local/bin/entrypoint
COPY --from=vendor /var/www/html ./
COPY --from=assets /var/www/html/public/build public/build
RUN chmod +x /usr/local/bin/entrypoint \
    && mkdir -p storage/app/public storage/app/private storage/logs \
        storage/framework/cache/data storage/framework/sessions storage/framework/views \
    && ln -s ../storage/app/public public/storage \
    && chown -R www-data:www-data storage bootstrap/cache
USER www-data
ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]

# --- Nginx, solo con los archivos públicos ------------------------------------------------------
FROM nginx:1.30-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public
