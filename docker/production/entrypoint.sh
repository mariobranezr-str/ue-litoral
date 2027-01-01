#!/bin/sh
# Las variables llegan al arrancar, no al construir: la configuración se guarda en caché aquí.
set -e
php artisan optimize --quiet
exec "$@"
