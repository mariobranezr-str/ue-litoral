# Plataforma U.E. Litoral

Sistema web para la **U.E. Litoral**, unidad educativa privada de primaria y secundaria.
Une la parte académica (cursos, materias, horarios, notas y pensiones) con un LMS (clases,
material, tareas y evaluaciones) en una PWA con apoyo de IA.

> Colegio ficticio, usado como piloto y para portafolio.
> Los pagos son **solo interfaz**: no hay cobros reales en esta versión.

- **Qué hace y para quién:** `BRIEF.md` — fuente de verdad del proyecto
- **Cómo está organizado:** `docs/estructura.md`
- **Modelo de datos:** `docs/modelo-datos.md`
- **Decisiones tomadas:** `docs/decisiones.md`
- **Reglas de trabajo:** `CLAUDE.md`
- **Diseños aprobados:** `design/` — abre `design/landing/index.html` en el navegador

## Stack

Laravel 13 (PHP 8.4) · Inertia 3 · React 19 + TypeScript · Tailwind 4 · shadcn/ui · Vite · PostgreSQL 16 · Docker

Autenticación con Fortify, **sin registro público**: las cuentas las crea la administración.

## Requisitos

- **Docker Desktop** con el backend de WSL2 activado
- **Git**
- En Windows: WSL2 con una distribución Linux (`wsl --install` desde PowerShell como
  administrador)

El proyecto se trabaja **dentro del sistema de archivos de la distribución**
(`~/proyectos/ue-litoral`), no en `C:\...`. Docker monta las rutas de Windows a través de
un puente de archivos, y PHP —que abre miles de archivos de `vendor/` en cada petición—
lo paga caro. No edites el proyecto desde programas de Windows vía `\\wsl$\`.

No hace falta instalar PHP, Composer, Node ni PostgreSQL en el equipo: todo vive en los
contenedores.

## Puesta en marcha

```bash
git clone <url-del-repositorio> ue-litoral
cd ue-litoral
cp .env.example .env          # completa DB_PASSWORD y SUPERADMIN_PASSWORD
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec node npm ci
docker compose exec node npm run dev
```

La aplicación queda en <http://localhost:8080> y el correo de prueba (Mailpit) en
<http://localhost:8025>.

El seeder crea los cuatro roles y la cuenta del **superadmin** con los valores `SUPERADMIN_*`
de `.env` (usuario `director` si no se cambia). Repetirlo no modifica una cuenta ya creada.

También carga la gestión 2027 con sus trimestres, la escala de notas y los 12 grados.

Para trabajar con el colegio ficticio completo (642 estudiantes, 38 docentes y 24 cursos), define
`DEMO_USERS_PASSWORD` en `.env` y ejecuta, **solo en local**:

```bash
docker compose exec app php artisan db:seed --class=DemoDataSeeder
```

Para mostrar el sistema a un cliente, sin doble factor y con acceso rápido por rol: `docs/demo.md`.
Para publicarlo en un servidor: `docs/despliegue.md`.

Cómo comprobar que todo funciona y qué hacer si algo falla: `docs/entorno-local.md`.

## Comandos de uso diario

Hay un `Makefile` con atajos. Funciona desde WSL o Linux; en Windows, PowerShell no trae
`make`, así que aquí va el equivalente directo de cada atajo:

| Atajo | Equivalente en `docker compose` | Qué hace |
|---|---|---|
| `make up` | `docker compose up -d` | Levanta los contenedores |
| `make down` | `docker compose down` | Los detiene |
| `make build` | `docker compose up -d --build` | Reconstruye las imágenes |
| `make logs` | `docker compose logs -f` | Sigue los registros |
| `make shell` | `docker compose exec app bash` | Entra al contenedor de PHP |
| `make psql` | `docker compose exec postgres psql -U litoral -d ue_litoral` | Abre la consola de PostgreSQL |
| `make migrate` | `docker compose exec app php artisan migrate` | Aplica las migraciones |
| `make fresh` | `docker compose exec app php artisan migrate:fresh --seed` | Recrea la base y la siembra |
| `make seed` | `docker compose exec app php artisan db:seed` | Siembra datos de ejemplo |
| `make test` | `docker compose exec app php artisan test` | Corre las pruebas |
| `make dev` | `docker compose exec node npm run dev` | Vite en modo desarrollo |
| `make assets` | `docker compose exec node npm run build` | Compila para producción |

En PowerShell los comandos se escriben igual, sin el `make`.

## Flujo de trabajo

- Rama `main` protegida en GitHub, también para administradores: los cambios entran **solo por
  pull request** (sin aprobaciones requeridas) y no se admite force push ni borrarla. Una rama por función: `feature/<sprint>-<tema>`.
- **Merges a `main`:** durante el MVP los hace Claude Code al cerrar cada fase, si se cumplen
  las condiciones de `CLAUDE.md` (§3). Después del MVP, solo el dueño del proyecto.
- Commits pequeños y descriptivos.
- Los secretos van solo en `.env`, que nunca se sube. Toda clave nueva se documenta en
  `.env.example`.

Las reglas completas están en `CLAUDE.md`.

## Avance

| Sprint | Estado |
|---|---|
| Sprint 0 — brief, estructura, modelo de datos, entorno Docker | terminado |
| Sprint 1 — landing, ingreso y roles, administración | terminado |
| Siguientes — docente, estudiante, pagos, IA, PWA y despliegue | pendiente |

---

Imágenes generadas con IA. No se usan fotografías de estudiantes reales.
