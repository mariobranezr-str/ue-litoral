# Node para Vite. Lleva también PHP: el plugin de Wayfinder ejecuta `php artisan`
# para generar las rutas tipadas de TypeScript. Debian trixie trae PHP 8.4, la misma
# versión que el contenedor de la aplicación.
FROM node:24-trixie-slim

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates git \
        php8.4-cli php8.4-bcmath php8.4-curl php8.4-intl php8.4-mbstring \
        php8.4-pgsql php8.4-xml php8.4-zip \
    && rm -rf /var/lib/apt/lists/*

ARG HOST_UID=1000
ARG HOST_GID=1000
RUN groupmod --non-unique --gid "$HOST_GID" node \
    && usermod --non-unique --uid "$HOST_UID" --gid "$HOST_GID" node \
    && chown -R node:node /home/node

WORKDIR /var/www/html
USER node
