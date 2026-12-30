# Estructura del proyecto

> Aprobada en el Sprint 0, Fase 2. Refleja el stack confirmado en la Fase 1.

## Stack

| Capa | Elección |
|---|---|
| Backend (MVC) | Laravel 13 · PHP 8.4 |
| Puente servidor-cliente | Inertia 3 |
| Frontend | React 19 + TypeScript · Vite |
| Estilos | Tailwind 4 y shadcn/ui, con los tokens del brief (§11) sobreescritos en `app.css` |
| Animación | Motion (Framer Motion) en los paneles; la landing conserva el CSS/JS del diseño aprobado |
| Base de datos | PostgreSQL 16 |
| Autenticación y roles | Starter kit oficial de React, con Fortify + `spatie/laravel-permission`. **Sin registro público:** `Features::registration()` desactivado |
| PWA | `vite-plugin-pwa` (sprint final) |
| Entorno local | Docker Compose: php-fpm, nginx, postgres, node, mailpit |

Verificado contra la documentación oficial el 2026-12-30 (`laravel.com/docs` 13.x):
Laravel 13 es la versión estable y el starter kit de React trae Inertia 3, React 19,
TypeScript, Tailwind 4 y shadcn/ui, con autenticación por Fortify. Breeze ya no figura en
la documentación. El detalle está en `docs/decisiones.md`.

El proyecto vive en **`~/proyectos/ue-litoral` dentro de Ubuntu (WSL2)**, no en el sistema
de archivos de Windows.

## Dónde está el MVC

El brief (§1) pide código en MVC. Con Laravel + Inertia queda así:

| Pieza | Ubicación |
|---|---|
| Model | `app/Models` |
| Controller | `app/Http/Controllers` |
| View | `resources/js/Pages` (React, servidas por Inertia sobre un único Blade) |

No es una API REST con SPA aparte: el controlador devuelve la página y sus datos en la
misma respuesta. La lógica que no pertenece ni al modelo ni al controlador vive en
`app/Services`.

## Árbol

```
ue-litoral/
├─ BRIEF.md                    fuente de verdad
├─ CLAUDE.md                   reglas del proyecto
├─ README.md                   qué es y cómo levantarlo
├─ .env.example                todas las claves, ningún secreto
├─ .gitignore
├─ .gitattributes              finales de línea LF en todo el repo
├─ docker-compose.yml
├─ Makefile                    atajos; el README trae su equivalente en docker compose
│
├─ docker/
│  ├─ php/        Dockerfile, php.ini
│  ├─ nginx/      default.conf
│  ├─ node/       Dockerfile (Node y PHP, que Wayfinder necesita)
│  └─ postgres/   script que crea la base de pruebas
│
├─ docs/
│  ├─ estructura.md            este documento
│  ├─ modelo-datos.md          diagrama ER en Mermaid y diccionario de datos
│  ├─ entorno-local.md         cómo levantar y verificar el entorno
│  └─ decisiones.md            bitácora de decisiones
│
├─ design/                     REFERENCIA APROBADA — no se edita ni se borra
│  ├─ landing/                 index.html + img/
│  └─ pantallas/               *.dc.html
│
├─ app/
│  ├─ Enums/                   Role, Level, Term, AttendanceStatus,
│  │                           PaymentStatus, RiskLevel, ReportStatus
│  ├─ Http/
│  │  ├─ Controllers/
│  │  │  ├─ Auth/              ingreso y cambio de contraseña inicial
│  │  │  ├─ Admin/             usuarios, cursos, materias, horarios,
│  │  │  │                     inscripciones, pensiones, reportes de IA
│  │  │  ├─ Teacher/           temas, material, tareas, entregas,
│  │  │  │                     calificaciones, asistencia
│  │  │  ├─ Student/           materias, notas, horario, entregas
│  │  │  ├─ Payments/          estado de cuenta y pago simulado
│  │  │  └─ LandingController.php
│  │  ├─ Middleware/
│  │  │  ├─ EnsurePasswordChanged.php    brief §3
│  │  │  └─ HandleInertiaRequests.php
│  │  ├─ Requests/             validación por acción
│  │  └─ Resources/
│  ├─ Models/
│  ├─ Policies/                cada rol accede solo a lo suyo (brief §13)
│  ├─ Services/
│  │  ├─ Ai/                   única puerta a la API de IA
│  │  └─ Payments/             pago simulado del MVP
│  └─ Support/
│
├─ database/
│  ├─ migrations/
│  ├─ seeders/
│  │  ├─ SuperadminSeeder.php          crea al director (brief §3)
│  │  ├─ SchoolYear2027Seeder.php      gestión 2027, Bs 450,00
│  │  └─ DemoDataSeeder.php            datos de ejemplo de los diseños
│  └─ factories/
│
├─ lang/
│  ├─ es/                      idioma de la interfaz
│  └─ en/
│
├─ resources/
│  ├─ css/app.css              tokens del brief: colores, radios, tipografía
│  ├─ js/
│  │  ├─ app.tsx
│  │  ├─ Pages/
│  │  │  ├─ Landing/           según design/landing/index.html
│  │  │  ├─ Auth/              Login, ChangePassword
│  │  │  ├─ Admin/  Teacher/  Student/  Payments/
│  │  ├─ layouts/              PublicLayout, DashboardLayout
│  │  ├─ components/
│  │  │  ├─ ui/                Button, Card, Badge, Table, StatTile…
│  │  │  └─ brand/             escudo SVG y marca del colegio
│  │  ├─ lib/
│  │  └─ types/                tipos compartidos con el backend
│  └─ views/app.blade.php
│
├─ routes/web.php
├─ storage/ · public/
└─ tests/
   ├─ Feature/                 acceso por rol, flujos completos
   └─ Unit/
```

## Correspondencia entre diseños y páginas

| Diseño | Página React |
|---|---|
| `design/landing/index.html` | `Pages/Landing/Index.tsx` |
| `design/pantallas/Login.dc.html` | `Pages/Auth/Login.tsx` |
| `design/pantallas/Estudiante.dc.html` | `Pages/Student/Dashboard.tsx` |
| `design/pantallas/Pagos.dc.html` | `Pages/Payments/Account.tsx` |
| `design/pantallas/Docente.dc.html` | `Pages/Teacher/Dashboard.tsx` |
| `design/pantallas/Admin.dc.html` | `Pages/Admin/Dashboard.tsx` |
| `design/pantallas/Main.dc.html` | referencia de la landing como componente |

## Orden de trabajo del Sprint 0

| Fase | Rama | Entrega |
|---|---|---|
| 2 | `feature/sprint0-estructura` | CLAUDE.md, README, .gitignore, .gitattributes, .env.example, docs/ |
| 3 | `feature/sprint0-modelo-datos` | `docs/modelo-datos.md` con el diagrama ER en Mermaid |
| 4 | `feature/sprint0-docker` | Dockerfiles, compose, Makefile y Laravel instalado y verificado |

El esqueleto de Laravel se genera en la Fase 4, dentro del contenedor: el instalador
exige un directorio casi vacío, así que no se pre-crean las carpetas de `app/`,
`config/` ni `routes/` en la Fase 2.
