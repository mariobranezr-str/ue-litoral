# Modo demostración

Sirve para mostrar el sistema a posibles clientes. **No se usa nunca con datos reales**: con la
demo encendida, cualquiera entra como director con un clic.

La seguridad sigue en el código. `APP_DEMO` solo la apaga, y con `APP_DEMO=false` (el valor por
defecto) todo funciona completo.

## Qué cambia con `APP_DEMO=true`

| Con la demo encendida | Con la demo apagada |
|---|---|
| Sin doble factor ni passkeys, aunque la cuenta ya los tuviera | Según el rol, como siempre |
| No se exige cambiar la contraseña inicial | Obligatorio en el primer ingreso |
| El ingreso ofrece «Director», «Secretaría», «Docente» y «Estudiante» | Esos accesos responden 404 |
| Aviso «Versión de demostración · datos ficticios» en todas las páginas | Sin aviso |
| Los datos de ejemplo se pueden cargar en cualquier entorno | Solo en local |
| `demo:reset` funciona y corre cada noche a las 03:00 | `demo:reset` se niega |

Siguen activos: los permisos por rol, el límite de intentos de ingreso, las contraseñas cifradas y
las validaciones.

Para publicarla en un servidor: `docs/despliegue.md`.

## Encenderla en local

1. En `.env`: `APP_DEMO=true`, y `SUPERADMIN_PASSWORD` y `DEMO_USERS_PASSWORD` con 12 caracteres o más.
2. Aplica las migraciones y carga los datos:

   ```bash
   docker compose exec app php artisan migrate
   docker compose exec app php artisan demo:reset
   ```

   **`demo:reset` borra todo el contenido de la base.** La primera vez pide confirmación si ya hay
   cuentas. Para conservar tu base de desarrollo, no lo ejecutes: basta con `APP_DEMO=true` y los
   datos de ejemplo que ya tengas.
3. Entra en <http://localhost:8080/login>.

Para volver a la versión segura: `APP_DEMO=false`. Las cuentas recuperan sus exigencias de inmediato.

## El reinicio

`demo:reset` vacía todas las tablas y vuelve a cargar el colegio de ejemplo: 642 estudiantes, 38
docentes, 24 cursos y las noticias. Cierra todas las sesiones.

- Es una sola transacción: si algo falla, la demo queda como estaba.
- Solo borra sin preguntar una base vacía o una que él mismo haya cargado antes
  (`school_profile.is_demo`). La tarea de cada noche no puede confirmar, así que nunca borra otra.
- La hora es la de `APP_TIMEZONE`. Necesita el programador de tareas en marcha: el servicio
  `scheduler` de `docker-compose.prod.yml`, o `php artisan schedule:work` en local.

## Pasar a la versión segura

Se instala desde cero, **con una base de datos nueva**, `APP_DEMO=false` y claves nuevas. No se
reutiliza la base de la demo: sus cuentas de ejemplo tienen todas la misma contraseña.
