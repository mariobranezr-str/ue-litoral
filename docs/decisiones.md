# Bitácora de decisiones

Decisiones que no estaban resueltas en `BRIEF.md`, con su fecha y su motivo.
Las que afectan al brief se trasladan a él cuando el dueño del proyecto lo apruebe.

---

## 2026-12-29 · Sprint 0, Fase 1 — Pendientes de la sección 15

### Stack confirmado
Se confirma la sección 12 del brief: **Laravel + Inertia.js + React/TypeScript**, Tailwind
y Vite, con **PostgreSQL**.

*Motivo:* mantiene el MVC que pide el brief en un solo repositorio, sin API separada, y es
lo que ya suponen los diseños aprobados. PostgreSQL por lo que vendrá en el reporte de IA
(consultas sobre notas y asistencia) y por el despliegue en VPS.

*Descartado:* Blade + Livewire (la landing necesita JS a mano igual y las vistas ricas de
asistencia y calificación resultan incómodas) y Node/NestJS + SPA (más piezas y pierde el
MVC de Laravel).

### Base de datos
**PostgreSQL 16**, dentro de un contenedor. El equipo de desarrollo tiene MySQL 8 instalado,
pero no se usa: el brief pide PostgreSQL y en Docker da igual que no esté en la máquina.

### Comentarios y denuncias (brief §15)
Las recibe **solo el superadmin** (director). El autor queda **identificado para él**, pero
**nunca visible para el docente** involucrado.

*Motivo:* son datos de menores. Hace falta poder dar seguimiento y descartar denuncias
falsas, y a la vez proteger al estudiante frente al denunciado. Es funcionalidad posterior
al MVP, pero el modelo de datos ya la contempla.

### Nombre del repositorio
**`ue-litoral`**.

### Dominio
**No se registra ninguno por ahora.** En local se usa `litoral.test`; la elección del dominio
público queda pendiente para el sprint de despliegue.

### Idioma del código
**Código en inglés** (tablas, modelos, variables, rutas) e **interfaz en español** mediante
`lang/es`. No estaba en el brief.

*Motivo:* es la convención de Laravel, que crea por su cuenta tablas como `users`, `jobs` y
`cache`; nombrar el resto en español dejaría un esquema a dos idiomas.

### Datos de la gestión escolar
**Gestión 2027**, matrícula y pensión mensual de **Bs 450,00**, con vencimiento el día 10,
tal como aparece en los diseños. Se usan en los seeders.

---

## 2026-12-29 · Sprint 0, Fase 2 — Estructura

### Identidad de Git
Los commits se firman como `Mario Brañez <mariobranezr@gmail.com>`, configurado en el Git
global. Antes estaba el correo institucional del TECBA, que no corresponde a un repositorio
de portafolio.

### Finales de línea
`.gitattributes` con `* text=auto eol=lf` desde el primer commit, más las extensiones
binarias marcadas. Se trabaja desde Windows y los contenedores son Linux: sin esto, los
archivos entrarían al repositorio con CRLF y romperían scripts dentro de los contenedores.

### El esqueleto de Laravel se genera en la Fase 4
No se pre-crean las carpetas de `app/`, `config/` ni `routes/`. El instalador de Laravel
exige un directorio casi vacío y los `.gitkeep` chocarían con él. En la Fase 2 se entrega el
árbol documentado en `docs/estructura.md`; el andamiaje real lo crea el contenedor.

---

## Pendientes para la Fase 4

### Versión de Laravel y starter kit
**Antes de instalar**, verificar en la documentación oficial de Laravel cuál es la versión
estable vigente y cuál es el starter kit actual para **React + Inertia + TypeScript**. Laravel
Breeze, que menciona el brief (§12), pudo haber sido reemplazado por los starter kits nuevos.
El resultado de esa verificación se anota aquí.

### Mover el proyecto al sistema de archivos de WSL
Evaluar trasladar el repositorio a `~/proyectos/ue-litoral` dentro de WSL2, en lugar de
dejarlo en `C:\Users\...\Desktop`.

*Motivo:* Docker Desktop en Windows monta las rutas de Windows a través de un puente de red
(9p/virtiofs). Para un proyecto PHP, que lee miles de archivos de `vendor/` en cada petición,
eso hace la diferencia entre una respuesta en decenas de milisegundos y una en segundos. Los
archivos que viven en el sistema de archivos de WSL se leen de forma nativa.

*A tener en cuenta:* el traslado cambia la ruta del proyecto en el editor, y los archivos
dejan de verse desde el Explorador de Windows salvo por `\\wsl$\`. La decisión se toma y se
registra en la Fase 4.

### Comandos sin `make`
En Windows no hay `make` instalado. El `Makefile` se entrega igual (funciona desde WSL), pero
`README.md` documenta el equivalente en `docker compose` de cada atajo.
