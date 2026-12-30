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

## 2026-12-29 · Sprint 0, Fase 3 — Modelo de datos

### Escala de notas configurable
El brief no fija escala de calificación. Se modela como dato, no como constante:
`grading_scales` (rango, nota de aprobación, decimales, redondeo) con
`grading_scale_bands` para escalas cualitativas. Se resuelve en cascada: la materia anula
al año, y el año anula a la escala por defecto de la instalación.

*Motivo:* el brief dice que el sistema se personaliza a pedido y se instala una vez por
colegio (§1). Cambiar de 0–100 a 1–7 no debería tocar código.

*Consecuencia:* `grades` guarda la nota cruda (`score` y `max_score` de la actividad), sin
convertir. Un cambio de escala no reescribe el histórico.

Para la gestión 2027 se siembra **0 a 100, aprobación en 51, sin decimales**, que es la
escala de las notas que aparecen en los diseños.

### Los cobros van separados de los pagos
Tres tablas en vez de una: `charges` (lo que se debe), `payments` (lo que entró) y
`payment_allocations` (qué parte de qué pago salda qué cobro), más `fee_concepts` como
plan de cobros de la gestión.

*Motivo:* una sola tabla no resuelve el pago que cubre dos meses, el pago parcial, ni la
deuda impaga — que sin tabla de cobros no existiría en la base, y es justamente lo que el
panel de administración necesita para el «78% cobrado». También deja lista la conciliación
cuando llegue la pasarela real: el webhook crea el pago y la aplicación es un paso
posterior y auditable.

### Mínimo de datos personales
De los estudiantes se guarda nombre, código interno, fecha de nacimiento (nullable) y un
solo contacto familiar (nombre y teléfono). `users.email` es **nullable**: el ingreso es
por `username`, porque los estudiantes pueden no tener correo.

**Fuera del modelo a propósito:** dirección, carnet o documento de identidad, fotografía,
lugar de nacimiento, datos médicos, datos de hermanos, ocupación o ingresos de la familia,
y cualquier dato biométrico.

*Motivo:* brief §13. Son datos de menores y cada campo tiene que justificar su existencia;
lo que no se guarda no se puede filtrar.

*A confirmar:* `birth_date` y el contacto del tutor son los dos campos más discutibles.
Están porque el expediente académico necesita la fecha y secretaría necesita avisar sobre
pensiones vencidas. Si no hacen falta, se quitan.

### Una sola tabla de notas
`grades` cubre tanto la calificación de una entrega (con `assignment_id` y
`submission_id`) como la nota suelta de un examen presencial (sin ellos). `submissions`
guarda el estado de la entrega, nunca el puntaje.

*Motivo:* evitar dos cifras que puedan contradecirse.

### `term_results` como tabla calculada
Guarda el resultado del trimestre por estudiante y materia, aunque se derive de `grades`.

*Motivo:* el cierre de notas tiene que congelar el resultado con la escala vigente en ese
momento; el panel muestra promedios sobre 642 estudiantes en cada carga; y el reporte de
IA compara un trimestre contra el anterior.

### Asistencia por sesión de clase, no por día
Un estudiante puede estar presente en Matemáticas y ausente en Física el mismo día. La
enumeración incluye `late` y `excused` además de los dos botones del diseño, para que el
reporte de riesgo no cuente como abandono a quien presentó licencia.

### La identidad del denunciante es cuestión de política, no de columna
`abuse_reports.reporter_id` nunca es nulo; que solo el superadmin pueda verlo se aplica en
`AbuseReportPolicy`.

*Motivo:* una columna «anónimo» obligaría a decidir en el momento de guardar; la política
permite cambiar quién puede ver qué sin migrar datos.

### Contenido de la landing en traducciones, no en tablas
Historia, misión, visión, niveles y vida estudiantil viven en `lang/es` y
`school_profile`. Solo las noticias tienen tabla.

*Motivo:* es contenido que cambia una vez al año; un gestor completo sería trabajo sin
beneficio para el MVP. Las cifras de la franja parallax sí se calculan de la base.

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
