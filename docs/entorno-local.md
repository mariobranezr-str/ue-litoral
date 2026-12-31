# Entorno local

La puesta en marcha está en el `README.md`. Aquí: qué corre, cómo comprobarlo y qué hacer si
algo falla.

## Servicios

| Servicio | Qué es | En el equipo |
|---|---|---|
| `nginx` | Servidor web; solo ve `public/` y los archivos públicos | <http://localhost:8080> (`APP_PORT`) |
| `app` | PHP 8.4 FPM y Composer | sin puerto |
| `postgres` | PostgreSQL 16, con las bases `ue_litoral` y `ue_litoral_test` | sin puerto; `make psql` |
| `node` | Node 24 para Vite, con PHP para Wayfinder | <http://localhost:5173> |
| `mailpit` | Recibe el correo de prueba, no envía nada | <http://localhost:8025> (`MAILPIT_PORT`) |

Los puertos se publican solo en `127.0.0.1`: no se llega a ellos desde otro equipo de la red.

## Comprobar

```bash
docker compose ps                                 # todos en marcha, postgres "healthy"
curl -I http://localhost:8080/up                  # 200
docker compose exec app php artisan test          # pruebas, sobre ue_litoral_test
docker compose exec app composer types:check      # análisis de PHP
docker compose exec app composer lint:check       # formato de PHP
docker compose exec node npm run check            # formato y reglas del frontend
docker compose exec node npm run types:check      # tipos de TypeScript
```

Las pruebas necesitan los estilos compilados (`npm run build`) o Vite en marcha.

## Si algo falla

- **«completa DB_PASSWORD en .env»**: falta ese valor en `.env`.
- **`password authentication failed`**: la contraseña se fija al crear el volumen; cambiarla
  después en `.env` no la cambia en la base. Vuelve a la anterior o recrea el volumen.
- **`Vite manifest not found`**: arranca Vite (`npm run dev`) o compila (`npm run build`).
- **La página carga sin estilos y Vite está apagado**: quedó el archivo `public/hot`. Bórralo.
- **Puerto ocupado**: cambia `APP_PORT` (y `APP_URL`) o `MAILPIT_PORT` en `.env`. El 5173 es fijo.
- **Archivos de otro dueño**: pon tu `id -u` e `id -g` en `HOST_UID` y `HOST_GID`, y reconstruye.

## Empezar de cero

`docker compose down` conserva la base. Con `-v` **borra todos sus datos**:

```bash
docker compose down -v
```

## Límite de subida

El máximo es 20 MB por archivo y se define en tres sitios que deben coincidir:
`UPLOAD_MAX_SIZE_KB` en `.env`, `docker/php/php.ini` y `docker/nginx/default.conf`.

## Primer ingreso y doble factor

La primera vez que entra, `director` debe cambiar la contraseña de `SUPERADMIN_PASSWORD` y activar
el doble factor con una aplicación de autenticación. Desde ese momento el valor de `.env` ya no sirve
para entrar.

Si se pierde el celular y los códigos de recuperación:

```bash
docker compose exec app php artisan account:reset-two-factor director
```

## Usuarios de ejemplo

Define `DEMO_USERS_PASSWORD` en `.env` (12 caracteres o más) y ejecuta:

```bash
docker compose exec app php artisan db:seed --class=DemoUserSeeder
```

| Usuario | Rol | Panel |
|---|---|---|
| `secretaria` | Administrador (pide activar el doble factor) | `/admin` |
| `luis.rocha` | Docente | `/teacher` |
| `ana.quispe` | Estudiante | `/student` |
