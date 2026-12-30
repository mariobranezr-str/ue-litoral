#!/bin/bash
# Solo corre al crear el volumen por primera vez. Base aparte para las pruebas:
# RefreshDatabase borra las tablas y no debe tocar los datos de desarrollo.
set -euo pipefail

createdb --username "$POSTGRES_USER" --owner "$POSTGRES_USER" "${POSTGRES_DB}_test"
