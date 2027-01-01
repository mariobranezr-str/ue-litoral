# Despliegue

Guía para publicar la demo, o más adelante la versión segura, en **un servidor con Docker**. El
hosting todavía no está elegido: al final se comparan las dos opciones.

## Qué corre en el servidor

| Servicio | Qué hace |
|---|---|
| `caddy` | Única entrada desde internet. Consigue y renueva el certificado HTTPS |
| `web` | Nginx, con los archivos públicos y los assets ya compilados |
| `app` | PHP-FPM con el código dentro de la imagen |
| `scheduler` | Tareas programadas; en la demo, el reinicio de cada noche |
| `postgres` | PostgreSQL 16, sin puerto abierto al exterior |

No hay Vite ni Mailpit. `docker-compose.prod.yml` fija `APP_ENV=production` y `APP_DEBUG=false`,
aunque `.env.production` diga otra cosa.

## Antes de empezar

- Un servidor Linux con Docker y Git. La compilación pide unos 2 GB de memoria.
- Un dominio o subdominio que apunte a la IP del servidor. Sin él no hay certificado HTTPS.
- Los puertos 80 y 443 abiertos.

## Publicar por primera vez

1. Descarga el proyecto y crea la configuración:

   ```bash
   git clone <url-del-repositorio> ue-litoral
   cd ue-litoral
   cp .env.production.example .env.production
   chmod 600 .env.production
   ```

2. Completa `.env.production`:

   | Variable | Valor |
   |---|---|
   | `APP_KEY` | `base64:` seguido del resultado de `openssl rand -base64 32` |
   | `APP_URL` | La dirección completa, con `https://` |
   | `SITE_ADDRESS` | Solo el dominio |
   | `DB_PASSWORD` | El resultado de `openssl rand -hex 24` |
   | `SUPERADMIN_PASSWORD` | 12 caracteres o más |
   | `APP_DEMO` | `true` para la demo |
   | `DEMO_USERS_PASSWORD` | 12 caracteres o más; solo para la demo |

3. Para no repetir las opciones, define este atajo en la terminal:

   ```bash
   alias prod='docker compose --env-file .env.production -f docker-compose.prod.yml'
   ```

4. Compila, arranca y crea las tablas:

   ```bash
   prod up -d --build
   prod exec app php artisan migrate --force
   ```

5. Carga los datos:

   - **Demo:** `prod exec app php artisan demo:reset`
   - **Versión segura:** `prod exec app php artisan db:seed --force`

6. Comprueba:

   ```bash
   prod ps                              # todos en marcha; postgres y web "healthy"
   curl -I https://tu-dominio/up        # 200
   prod exec scheduler php artisan schedule:list   # en la demo, demo:reset a las 03:00
   ```

## Publicar una actualización

```bash
git pull
prod up -d --build
prod exec app php artisan migrate --force
```

Un cambio en `.env.production` se aplica con `prod up -d`.

## Mantenimiento

| Para | Comando |
|---|---|
| Ver errores | `prod logs -f app scheduler` |
| Reiniciar la demo ahora | `prod exec app php artisan demo:reset` |
| Respaldar la base | `prod exec -T postgres sh -c 'pg_dump -U "$POSTGRES_USER" -Fc "$POSTGRES_DB"' > respaldo.dump` |
| Detener todo | `prod down` (con `-v` **borra la base**) |

La demo no necesita respaldos. La versión segura sí: a diario y guardados fuera del servidor. Esa
automatización queda para cuando se venda.

## Ensayar en tu equipo

Funciona junto al entorno de desarrollo, con su propia base. En `.env.production`:

```bash
APP_URL=http://localhost:8081
SITE_ADDRESS=http://localhost
SESSION_SECURE_COOKIE=false
HTTP_PORT=8081
HTTPS_PORT=8444
```

Sigue los pasos 3 a 5 y abre <http://localhost:8081>. Para borrar el ensayo: `prod down -v`.

## Opción A: Oracle Cloud Always Free

Es un servidor propio, así que **esta guía sirve tal cual**.

- El plan gratuito ARM (Ampere A1) da 2 núcleos y 12 GB de memoria, y 200 GB de disco. Oracle lo
  redujo en agosto de 2026; las guías antiguas hablan de 4 núcleos y 24 GB.
- Las imágenes base y las herramientas de compilación tienen versión ARM.
- Abre los puertos 80 y 443 en la red de Oracle **y** en el cortafuegos del sistema.
- **Oracle puede recuperar un servidor gratuito inactivo**: si en 7 días la CPU, la red y la memoria
  quedan por debajo del 20 %. Una demo con pocas visitas puede caer ahí.

## Opción B: Render + Neon

Render ejecuta la aplicación y Neon aloja la base. No hay servidor que administrar, pero **no usa
`docker-compose.prod.yml`** y hay que adaptar lo siguiente:

| Tema | Qué cambia |
|---|---|
| Contenedor | Render publica un solo puerto por servicio: hace falta una imagen con Nginx y PHP-FPM juntos que escuche en `PORT`. Sobran `caddy`, `web` y `postgres` |
| HTTPS | Lo pone Render. Se mantiene `TRUSTED_PROXIES=*` |
| Variables | Se cargan en el panel de Render. `APP_ENV`, `APP_DEBUG`, `LOG_CHANNEL` y `TRUSTED_PROXIES` las fijaba el compose: hay que agregarlas |
| Base | `DB_URL` con la dirección de Neon y `DB_SSLMODE=require`. Créala con el orden alfabético en español (abajo) |
| Migraciones | El plan gratuito no da terminal: se ejecutan al arrancar el contenedor, o desde tu equipo apuntando a Neon |
| Reinicio nocturno | El plan gratuito no tiene tareas programadas: `demo:reset` se lanza desde fuera, por ejemplo con una tarea de GitHub Actions |
| Archivos subidos | El disco se borra en cada reinicio: cuando haya subidas hará falta almacenamiento S3 |
| Correo | El plan gratuito bloquea los puertos 25, 465 y 587. En la demo no importa (`MAIL_MAILER=log`) |

```sql
CREATE DATABASE ue_litoral TEMPLATE template0 ENCODING 'UTF8' LOCALE_PROVIDER icu ICU_LOCALE 'es-BO';
```

Límites gratuitos: Render se duerme tras 15 minutos sin visitas y tarda cerca de un minuto en
despertar; Neon se suspende a los 5 minutos, con 1 GB por proyecto.

## Cuál conviene para la demo

**Oracle**, si se acepta administrar el servidor: no se duerme, el reinicio nocturno ya funciona y
no hay nada que adaptar. Con Render gratuito, el cliente que abra la demo puede esperar un minuto
ante una página en blanco, y queda trabajo de adaptación.

Los planes gratuitos cambian seguido. Datos consultados el 2026-12-31; confírmalos antes de decidir:
[Oracle](https://docs.oracle.com/en-us/iaas/Content/FreeTier/freetier_topic-Always_Free_Resources.htm),
[Render](https://render.com/docs/free), [Neon](https://neon.com/docs/introduction/plans) y
[compatibilidad de Neon](https://neon.com/docs/reference/compatibility).
