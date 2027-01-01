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

*Confirmado el 2026-12-29:* `birth_date` y el contacto del tutor **se mantienen**. Son los
dos campos personales más discutibles y quedan porque el expediente académico necesita la
fecha y secretaría necesita avisar sobre pensiones vencidas.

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

## 2026-12-29 · Sprint 0, Fase 3 — Correcciones al modelo tras revisión

Seis observaciones del dueño del proyecto sobre la primera versión del modelo.

### Entregas en grupo: una entrega, una nota por integrante
La primera versión decía que «la nota se replica a los integrantes», lo cual era
incompatible con el único sobre `grades.submission_id`. Se resuelve **ajustando la
restricción**: una sola fila de `submissions` por grupo y el único de `grades` pasa de
`(submission_id)` a `(submission_id, student_id)`.

*Descartado:* una fila de `submissions` por integrante. Duplicaría `submission_files`
sobre el mismo archivo, dejaría el estado de la entrega ambiguo entre cuatro filas, y no
aporta nada: la nota diferenciada por integrante ya sale de tener una fila de `grades` por
cada uno.

Se agrega `submissions.submitted_by_student_id` (qué integrante subió el archivo, distinto
de a quién se califica) y una restricción `check`: exactamente una de `student_id` y
`student_group_id` es no nula. Los únicos de `submissions` pasan a ser dos índices
parciales.

### Asistencia por bloque de horario
`attendance_sessions` gana `schedule_slot_id` y su único pasa a
`(course_subject_id, session_date, schedule_slot_id)`.

*Motivo:* una misma materia puede tener dos bloques el mismo día, y cada uno se pasa por
separado. La columna es nullable para la clase de recuperación fuera de horario; como en
PostgreSQL dos `NULL` se consideran distintos y el índice no bloquearía duplicados, se
declara con `UNIQUE NULLS NOT DISTINCT` (PostgreSQL 15 o superior).

### `overdue` deja de ser un estado guardado
`ChargeStatus` queda en `pending`, `partially_paid`, `paid` y `cancelled`. Vencido se
calcula al consultar: `due_on < CURRENT_DATE` y el cobro sin saldar.

*Motivo:* guardarlo obligaría a una tarea programada que recorriera la tabla cada
medianoche para cambiar filas que nadie tocó, y entre la medianoche y esa tarea la base
mentiría. «Por vencer» es la misma lectura con la comparación al revés.

### `topics` sin único sobre la posición
Se quita el único sobre `(course_subject_id, position)`.

*Motivo:* reordenar los temas rompería la restricción a mitad de camino; haría falta
liberar posiciones en pasos intermedios para algo que no lo necesita. El orden se mantiene
con `position` a secas y se desempata por `id`.

### Al proveedor de IA no se le envían nombres
Regla del proyecto: hacia la API sale el `student_code` y nada más. Nunca `name`,
`username`, `email`, `birth_date` ni el contacto del tutor. El proveedor devuelve el
código, y **el backend reasocia** con `students.id` al guardar las alertas. `reason` se
guarda tal como vuelve, así que tampoco contiene nombres: la interfaz los compone al
mostrar. Un código que vuelva y no exista en la gestión analizada descarta esa alerta.

*Motivo:* son datos de menores (brief §13). El código interno no identifica a nadie fuera
de esta base: una filtración del lado del proveedor expondría rendimiento y asistencia,
pero no de quién son.

### Componentes de evaluación: pendiente opcional
Queda documentado, **sin entrar al modelo ni al conteo de tablas**: `evaluation_components`
(dimensiones tipo ser / saber / hacer / decidir, con su peso, configurables por gestión) y
una columna nullable `grades.evaluation_component_id`.

*Por qué no ahora:* el brief no lo pide, ningún diseño aprobado muestra el desglose por
dimensiones, y el peso de cada una es una decisión pedagógica del colegio que no está
tomada. Añadirlo después cuesta dos migraciones y una columna nullable.

---

## 2026-12-30 · Sprint 0, Fase 4 — Decisiones del entorno

### PHP 8.4 en el contenedor
Laravel 13 admite de PHP 8.3 a 8.6. Se elige **8.4**: es hoy la versión con extensiones e
imágenes oficiales más rodadas, y queda dentro del rango soportado por la 13 durante toda
la vida del proyecto. La 8.5 tendría un año más de soporte, a cambio de ser más nueva para
extensiones como `redis` o `imagick`.

### Se conserva shadcn/ui y se sobreescriben los tokens
El starter kit oficial de React trae shadcn/ui, que el brief no menciona. Se conserva.

*Motivo:* shadcn/ui no es una biblioteca de estilos ajena, son componentes Tailwind que se
copian al proyecto y se configuran con variables CSS. Los colores, radios y tipografías del
brief (§11) se aplican sobreescribiendo esas variables en `resources/css/app.css`, y lo que
se gana a cambio es accesibilidad y manejo de foco ya resueltos en diálogos, menús, tablas
y formularios — justamente lo que exige el brief con las áreas táctiles de 44 px y el
contraste mínimo.

### Sin registro público: se desactiva en Fortify
En el colegio **las cuentas las crea el administrador**; nadie se registra por su cuenta
(brief §3: «No hay registro público»). Al instalar el starter kit hay que:

1. Desactivar `Features::registration()` en `config/fortify.php`.
2. Quitar la página de registro del frontend (`resources/js/pages/auth/register.tsx` o
   equivalente) y cualquier componente que solo use ella.
3. Quitar el enlace «Registrarse» del formulario de ingreso y de donde aparezca.
4. Añadir una prueba que verifique que `POST /register` responde 404 y que la ruta no está
   registrada, para que una actualización del starter kit no la reponga en silencio.

*Motivo:* dejar la ruta viva pero sin enlace no es desactivarla. Son datos de menores
(brief §13) y un endpoint de registro abierto permitiría crear cuentas sin pasar por
secretaría.

*A revisar al instalar:* el starter kit activa por defecto doble factor (TOTP) y passkeys.
Ninguno de los dos estorba, pero hay que decidir si se dejan activos para estudiantes o
solo para administración y docentes. Queda anotado para el Sprint 1, cuando se construya
el ingreso.

### Pruebas sobre PostgreSQL, en una base aparte
El kit prueba con SQLite en memoria. Se cambia a la base `ue_litoral_test`, que se crea sola
al inicializar el volumen.

*Motivo:* el modelo usa `UNIQUE NULLS NOT DISTINCT` (PostgreSQL 15 o superior). Va en base
aparte porque las pruebas borran las tablas. Por lo mismo, `.env` no se inyecta con
`env_file`: esas variables ganarían a las de `phpunit.xml` y se borraría la de desarrollo.

### Orden alfabético en español
La base se crea con el proveedor ICU y la configuración `es-BO`, para que las listas pongan
Álvarez junto a Aguilar y la ñ después de la n. Se fija al crear la base: **producción debe
crearse igual**.

### PHP también en el contenedor de Node
El kit usa Wayfinder, que ejecuta `php artisan` desde Vite para generar las rutas tipadas.

### `localhost:8080` en vez de `litoral.test` — reemplaza lo dicho en la Fase 1
`APP_URL` pasa a `http://localhost:8080`, que ya era la dirección del README.

*Motivo:* no obliga a editar el archivo `hosts` ni a ocupar el puerto 80, y las passkeys
solo funcionan con HTTPS o en `localhost`.

### Ajustes al starter kit
- Registro retirado con `install:features`, más `RegistrationDisabledTest`.
- Se quitan `laravel/sail` (descartado) y `laravel/chisel` (solo servía al instalar).
- `vite-plus` sube de 1.8.0 a 1.12.0 por avisos de seguridad de gravedad alta, que afectan a
  la herramienta de desarrollo y no a lo que llega al navegador. La 1.12.0 exige exactamente
  `vite-plus-core` 8.4.5000, que el kit fija en `dependencies` y en `overrides`: **las tres
  líneas de `package.json` se suben siempre juntas**.
- `resources/js/pages` pasa a `Pages`, como fija `CLAUDE.md`. Las demás carpetas de
  `resources/js` conservan la minúscula del kit, de la que depende shadcn/ui.
- El seeder del kit creaba un usuario con contraseña conocida; se quita.
- `design/` y los `.md` quedan fuera del formateador (`npm run check:fix`).
- No se incorpora el flujo de GitHub Actions del kit: usa SQLite y PHP 8.3.

### A resolver en el Sprint 1
- El perfil del kit deja que **cada usuario borre su propia cuenta**. El brief (§5 y §6) pide
  una solicitud que aprueba la administración.
- El ingreso del kit es por correo; el modelo lo define por `username`.
- Los textos del kit están en inglés y falta `lang/es`.
- El doble factor y las passkeys siguen activos, a la espera de decidir para qué roles.

## 2026-12-30 · Sprint 1 — Plan aprobado

Ocho fases, una rama y un pull request cada una: cuentas y roles, diseño base y español,
seguridad del acceso, paneles por rol, usuarios, cursos y materias, inscripciones y landing.
La landing va al final porque sus cifras se calculan de la base. Los horarios quedan fuera:
el brief (§10) no los pone en este sprint.

### Doble factor y passkeys por rol (se aplica en la Fase 3)

| Rol | Doble factor | Passkeys |
|---|---|---|
| Superadmin y administrador | Obligatorio | Opcionales |
| Docente | Opcional | Opcionales |
| Estudiante | No | No |

*Motivo:* la administración ve los datos de todos los menores. Los estudiantes pueden
compartir equipo o no tener celular propio, y cada pérdida acabaría en secretaría.

### Otras decisiones del plan
- **Recuperación de contraseña:** por correo para el personal; en secretaría para estudiantes.
- **Longitud mínima:** 12 caracteres para el personal y 8 para estudiantes.
- **Paneles sin datos todavía:** se muestra «Aún no hay datos», nunca cifras inventadas.
- **Administrador:** gestiona docentes y estudiantes. Los administradores, solo el superadmin.
- **Contraseña inicial:** aleatoria por cuenta y visible una sola vez.
- **Datos de ejemplo:** 642 estudiantes, 38 docentes y 24 cursos ficticios, solo en local.

## 2026-12-30 · Sprint 1, Fase 1 — Cuentas y roles

### Ingreso con usuario o correo
Un solo campo acepta los dos, como en el diseño. Un nombre de usuario no lleva «@», así que no
hay ambigüedad; la validación al crear cuentas (Fase 5) debe impedirlo. El correo es opcional.

### Sin verificación de correo
Las cuentas las crea el colegio, y quien no tenga correo quedaría bloqueado.

### Superadmin inicial
`SuperadminSeeder` exige `SUPERADMIN_PASSWORD` con 12 caracteres o más. Si ya hay un superadmin
no hace nada, y nunca asciende una cuenta existente. `must_change_password` queda guardado,
pero **se empieza a exigir en la Fase 3**.

### Cuentas desactivadas
Se bloquean en el ingreso con contraseña, en las passkeys (que siguen otro camino) y en las
sesiones ya abiertas. El aviso de cuenta desactivada solo lo ve quien acierta la contraseña.

### El navegador recibe solo lo básico de la cuenta
El kit enviaba la cuenta entera en cada página. Ahora van `id`, `name`, `username` y `email`.

## 2026-12-30 · Regla de merges durante el MVP

Hasta el tag `v1.0.0`, Claude Code mergea el pull request de cada fase con
`gh pr merge --merge --delete-branch`, solo si pasan las pruebas y los análisis de PHP y
TypeScript, no hay `.env` ni secretos, no hay conflictos con `main` y no queda ninguna
decisión pendiente del dueño del proyecto. Si algo falla, no mergea y avisa.

*Motivo:* lo pidió el dueño del proyecto para avanzar más rápido en el MVP. Después vuelve la
regla original: él revisa y mergea. El detalle está en `CLAUDE.md` (§3 y §7).

`BRIEF.md` (§14) se actualizó con la misma regla, con el visto bueno del dueño del proyecto.

### Protección de `main`
La regla acordada: pull request obligatorio, sin aprobaciones requeridas y sin force push.

*Activada con `gh` el 2026-12-30*, a pedido del dueño del proyecto: tampoco se puede borrar la rama
y la regla vale también para los administradores del repositorio. GitHub no exige que pasen las
pruebas, porque no hay integración continua: eso lo comprueba quien mergea (`CLAUDE.md`, §3).

## 2026-12-30 · Sprint 1, Fase 2 — Diseño base y español

### Textos de la interfaz
Viven en `lang/es/ui.php` y React los lee con `useTranslations()`: `t('login.submit')`. Viajan
una sola vez por visita (`shareOnce`). `lang/es.json` traduce los mensajes de los paquetes, las
páginas de error y el correo de recuperación. Una prueba falla si React usa una clave que no
existe o si Laravel agrega un mensaje sin traducir.

### Colores y tipografías
Los tokens del brief (§11) reemplazan los de shadcn/ui en `resources/css/app.css`. El brief no
define un color de error: se usa `#B42318`, con contraste suficiente sobre blanco. Inter y Space
Grotesk quedan dentro del build: el navegador de los estudiantes no consulta a terceros.

### Sin modo oscuro
El kit lo activaba solo según el equipo. Se retiran la pantalla «Appearance», su middleware y su
cookie, porque el brief lo deja para después del Sprint 1.

### Pantalla de ingreso
Sigue `design/pantallas/Login.dc.html`, sin los enlaces «Vista demo por rol» y con un botón de
passkey que el diseño no tenía. En celular el panel azul se acorta para que el formulario se vea
sin desplazarse.

### Portada provisional
`/` muestra escudo, lema y botón «Ingresar» en lugar de la página de Laravel, hasta la landing
(Fase 8).

## 2026-12-30 · Sprint 1, Fase 3 — Seguridad del acceso

### Cambio de la contraseña inicial
Con `must_change_password` la cuenta solo puede cambiarla, salir o ver la portada; lo impone un
middleware en todas las rutas. La nueva no puede repetir la anterior ni contener el nombre de
usuario. Cambiar la contraseña cierra las sesiones abiertas en otros dispositivos.

### Reglas de contraseña
*Aceptadas por el dueño del proyecto el 2026-12-30, junto con la política por rol.* 12 caracteres
para el personal y 8 para estudiantes, iguales en local y en producción. Se quita la
exigencia del kit de mayúsculas, números y símbolos en producción: en estudiantes acaba en claves
anotadas en papel. En producción se rechazan, además, las aparecidas en filtraciones.

### Doble factor y passkeys
Los permisos de cada rol están en `App\Enums\Role` y se aplican en el servidor, no solo ocultando
botones. La administración no puede usar nada hasta activarlo, ni desactivarlo después. Una passkey
entra sin pedir el código porque ya exige huella, rostro o PIN además del dispositivo.

### Recuperación
- El correo solo sale para personal activo, pero la respuesta es igual para cualquier dirección:
  así nadie averigua qué correos están registrados.
- `php artisan account:reset-two-factor <usuario>` quita el doble factor y las passkeys, que
  podrían estar en el celular perdido. Es la salida del superadmin. El botón para que el superadmin
  lo haga con un administrador llega con la pantalla de usuarios (Fase 5) y usará la misma acción.

## 2026-12-30 · Sprint 1, Fase 4 — Paneles por rol

### Una zona por rol
`/admin` (superadmin y administrador), `/teacher` y `/student`, cada una en un grupo de
`routes/web.php` con su middleware de rol. `/dashboard` solo reparte. Una prueba falla si se agrega
una ruta a una zona sin el control de rol. Una cuenta sin rol no entra a ningún panel.

### Menú solo con lo que funciona
Por ahora cada rol ve «Inicio». Las demás secciones del diseño se agregan en la fase que las
construye. También se omiten los botones de acciones rápidas, notificaciones y modo oscuro.

### Cifras reales o «Aún no hay datos»
El panel de administración cuenta las cuentas activas de estudiantes y docentes. El resto queda
vacío hasta que existan sus tablas. El reporte de riesgo solo aparece para el superadmin (brief §5).

### Un solo color de barra lateral
El diseño de administración usa `#1E2833` y los otros `#0A1A2F`. Se usa `#0A1A2F` en todos, que es
el que fija el brief (§11). **Aceptado por el dueño del proyecto**
para todos los paneles el 2026-12-31.

### Páginas de error
Los errores 403 y 404 (y 500 y 503 en producción) usan el diseño del colegio y llevan de vuelta al
panel.

### Usuarios de ejemplo
`DemoUserSeeder` crea una cuenta ficticia por rol, solo en local, con la contraseña de
`DEMO_USERS_PASSWORD`. Entran sin cambiar la contraseña inicial, para llegar directo al panel.

## 2026-12-31 · Sprint 1, Fase 5 — Usuarios

### Las cuentas de ejemplo nunca llegan a producción
`secretaria`, `luis.rocha` y `ana.quispe` se crean **solo en el entorno local** (y en las pruebas
automáticas, que usan su propia base). Lo garantizan cuatro cosas:

- `DemoUserSeeder` se detiene con un error si `APP_ENV` no es `local` ni `testing`, incluso con
  `--force`.
- Si `APP_ENV` falta, Laravel asume `production`, así que un servidor mal configurado también se
  niega.
- `DatabaseSeeder` no lo llama: `php artisan db:seed` nunca crea estas cuentas.
- Una prueba automática simula producción y comprueba que no se crea ninguna.

En el servidor, `APP_ENV` debe ser `production`: es lo que activa esta protección.

### Quién gestiona a quién
El superadmin gestiona administradores, docentes y estudiantes; la administración, solo docentes y
estudiantes. Nadie gestiona al superadmin ni su propia cuenta desde «Usuarios», y cada quien ve en la
lista solo las cuentas que puede gestionar. Lo aplica `UserPolicy` en cada ruta.

### Doble factor
Solo el superadmin lo restablece, tanto a administradores como a docentes. Quita también las
passkeys.

### Contraseña inicial
Se genera al azar, sin caracteres que se confundan: 8 letras y números para estudiantes, 12 para el
personal, en grupos de cuatro. Se muestra una sola vez. Para eso pasa un momento por la sesión, que
se guarda en la base de datos; por eso las sesiones ahora se cifran (`config/session.php`).
Restablecerla cierra las sesiones abiertas y anula los enlaces de recuperación pendientes.

### Rol y borrado
El rol se elige al crear la cuenta y no cambia, porque cada rol tiene su propio perfil. Las cuentas se
desactivan, no se borran: la eliminación irá por solicitud aprobada (brief §5 y §6).

### Códigos
`EST-00012` y `DOC-00012` se generan con el número de la cuenta. No revelan datos personales.

### Correo solo para el personal
Los estudiantes no llevan correo, ni al crear la cuenta ni en «Mi cuenta», como indica el modelo de
datos.

## 2026-12-31 · Sprint 1, Fase 6 — Gestión académica

### Aceptado de la Fase 5
El dueño del proyecto aceptó el 2026-12-31: el director restablece también el doble factor de los
docentes, el rol no cambia después de crear la cuenta, los estudiantes no llevan correo y los códigos
se generan solos.

### Fechas de la gestión 2027 — PROVISIONALES
El brief no las fija. Se cargan del 1 de febrero al 30 de noviembre, el periodo de las diez pensiones
del modelo de datos, y se corrigen en «Gestión escolar» sin tocar código:

| Trimestre | Inicio | Fin |
|---|---|---|
| Primero | 01/02/2027 | 14/05/2027 |
| Segundo | 17/05/2027 | 27/08/2027 |
| Tercero | 30/08/2027 | 30/11/2027 |

`SchoolYear2027Seeder` forma parte de `db:seed` también en el servidor. Si la gestión ya existe, no
cambia nada de lo que el colegio haya corregido.

### Quién cambia qué
El superadmin y la administración gestionan fechas, cursos, materias y docentes. **La escala de notas
la cambia solo el superadmin**, porque decide quién aprueba y el brief (§3) le da a ese rol la
configuración de la U.E.

### Materias y cursos
- El colegio crea sus materias; no se siembra ninguna. Se desactivan, no se borran. Una materia
  desactivada sigue en los cursos donde ya se dicta, pero no se agrega a otros.
- Las materias de un curso se guardan juntas en una sola pantalla. Un curso nuevo puede copiar las
  materias y horas de otro, sin los docentes.
- Una cuenta de docente desactivada conserva sus asignaciones, pero no recibe otras.
- Un curso se puede eliminar para corregir errores. Cuando existan inscripciones, la base de datos
  impedirá borrar un curso con estudiantes.

### Lo que queda para la fase de notas
Las escalas cualitativas (`grading_scale_bands`), la escala propia de una materia
(`course_subjects.grading_scale_id`) y el cierre de trimestres se agregan cuando existan las notas que
los usan. Abrir una gestión nueva (2028) tampoco está en esta fase.

## 2026-12-31 · Fechas de los trimestres: solo de referencia

Decisión del dueño del proyecto, al estilo de Moodle:

- **Las fechas no bloquean nada.** Sirven para mostrar el trimestre en curso y para proponer o
  clasificar el trimestre de notas y asistencia. Que una fecha pase no impide ninguna acción.
- **Solo bloquea el cierre manual del director** (`terms.is_closed`). Un trimestre no se cierra solo,
  y la administración no puede cerrarlo.

También aceptado por el dueño del proyecto:

- **Reabrir** un trimestre cerrado lo puede hacer solo el director, y queda registrado quién y cuándo.
- La asistencia de una clase entre dos trimestres cuenta para el **trimestre anterior**.

Se aplica al construir notas y asistencia. El cierre deberá comprobarse en el servidor, en cada acción
que cambie notas o asistencia de ese trimestre, y ninguna de esas comprobaciones podrá usar
`starts_on` ni `ends_on`.

## 2026-12-31 · Sprint 1, Fase 7 — Inscripciones

### Inscribir
Se elige el curso al registrar al estudiante, en un solo paso, o después desde su ficha. Un estudiante
tiene una sola inscripción por gestión. Queda guardado quién la registró. «Inscripciones» avisa cuántas
cuentas activas de estudiante aún no tienen curso.

### Cupo
Si el curso tiene cupo, **no se puede inscribir a nadie más allá de él**: hay que ampliarlo en el curso.
El cupo tampoco puede bajar de los ya inscritos. Un curso sin cupo no tiene límite.

### Retiros y traslados
La inscripción no se borra: pasa a «Retirado» o «Trasladado» y libera su lugar. La cuenta no se
desactiva sola, porque el estudiante puede volver; se desactiva aparte. Sin inscripción activa, el
estudiante entra a su panel pero no ve materias.

### Entrega de credenciales
Se marca a mano, con opción de deshacer. Restablecer la contraseña la devuelve a «Por entregar», porque
hay una contraseña nueva que entregar.

### Cifras del panel
«Estudiantes inscritos» cuenta inscripciones activas de la gestión, no cuentas. «Docentes» cuenta
cuentas activas.

### Datos de ejemplo
`DemoDataSeeder` crea el colegio ficticio: 642 estudiantes, 38 docentes y 24 cursos. Tiene la misma
protección que las cuentas de ejemplo: fuera de local se niega antes de crear nada, `db:seed` no lo
llama y una prueba lo comprueba. Solo completa lo que falta; no cambia ni borra lo existente. Los
nombres son combinaciones inventadas y no se cargan teléfonos, para no usar el número de nadie.

## 2026-12-31 · Sprint 1, Fase 8 — Landing

El dueño del proyecto aceptó las decisiones de la Fase 7.

### Fotos en WebP y en tres tamaños
Los originales siguen intactos en `design/landing/img`. Las versiones que usa la web están en
`resources/images/landing`, a 480, 768 y 1152 px de ancho; el navegador elige una según la
pantalla. Se generaron una sola vez con `sharp` (WebP, calidad 76 y 74 la mayor), que no queda
como dependencia del proyecto. Si cambia una foto, se vuelven a generar sus tres versiones con
el mismo nombre.

Los originales miden 1152 px de ancho: en monitores grandes la portada se estira. La capa azul
lo disimula, pero para ganar nitidez harían falta originales de unos 1920 px.

### Carga de las fotos
- La primera foto de la portada se pide de inmediato, antes que el JavaScript.
- Las otras cinco del carrusel se piden de a una, tres segundos antes de su turno.
- Las demás usan la carga diferida del navegador, que las pide al acercarse a ellas.

### Cifras de la franja
Salen de la base, en la gestión activa, y son las mismas del panel de administración
(`App\Services\SchoolFigures`): estudiantes con inscripción activa, docentes activos y cursos.
Los años se cuentan desde 1985 hasta la gestión activa. Una cifra en cero no se muestra.

### Datos del colegio y noticias
`school_profile` y `news_posts` siguen el modelo de datos aprobado. Los datos del colegio se
siembran también en el servidor (`SchoolProfileSeeder`): sin ellos la portada responde 404. Las
tres noticias del diseño son de ejemplo y solo se crean en local; donde no hay noticias, la
sección lo dice. Se muestran las tres más recientes, la última primero, con la fecha completa.

**Todavía no hay pantalla para editar noticias ni datos del colegio**: el brief no la asigna a
ningún sprint, así que queda como pregunta para el dueño del proyecto.

### Diferencias con el diseño
- La barra superior se oscurece al bajar de la portada: al 55 % sobre las secciones blancas el
  texto no llegaba al contraste de 4.5:1 que pide el brief. Por lo mismo, los rótulos de vidrio
  sobre las fotos son algo más oscuros.
- En pantallas de menos de 1120 px el menú se abre con un botón.
- En pantallas táctiles, la foto de la franja de cifras se mueve con la página, como en el diseño.
- Con una sesión abierta, los botones de ingreso dicen «Ir a mi panel».

### Menos movimiento
Con `prefers-reduced-motion: reduce` se detienen el carrusel, el globo, el anillo, las tarjetas,
los fondos, los efectos con el mouse y el scroll, y el desplazamiento suave de los enlaces.

## 2026-12-31 · Versión beta de demostración

Pedida por el dueño del proyecto antes del Sprint 2, para mostrar el sistema a posibles clientes.
Cómo se usa: `docs/demo.md`.

### La seguridad se apaga con una variable
`APP_DEMO` se consulta en `App\Support\Demo`. Las rutas, las pantallas y las reglas de seguridad
siguen en el código. Un valor mal escrito cuenta como apagado.

### Acceso rápido sin contraseñas en el navegador
Los botones envían un rol, no un usuario ni una contraseña, y el servidor abre la cuenta de ejemplo.
Si una visita desactivó esa cuenta, el botón la reactiva.

### El reinicio no puede borrar una base real por descuido
`demo:reset` exige `APP_DEMO=true` y una base vacía o marcada como demo (`school_profile.is_demo`).
Si no, pide confirmación a una persona; la tarea de cada noche se niega.

### Portada sin datos del colegio
Ya no responde 404: usa los valores del diseño y deja una advertencia en el log, una vez por hora.
Esto reemplaza lo anotado en la Fase 8.

### Despliegue en un servidor con Docker
La guía está en `docs/despliegue.md`. El hosting no está elegido: la configuración sirve para
cualquier VPS, y la guía anota qué cambiaría con Render + Neon.

- Delante de Nginx (brief §12) va **Caddy**, solo para conseguir y renovar el certificado HTTPS.
- El compose fija `APP_DEBUG=false`: un error en `.env.production` no puede mostrar detalles internos.
- La imagen no contiene secretos, pruebas ni herramientas de desarrollo, y PHP corre sin privilegios.
- Los respaldos automáticos (brief §13) quedan para la versión segura; la demo no los necesita.

### Pendiente para la versión segura (después de vender)
- Passkey como método principal del doble factor.
- La aplicación de autenticación como respaldo.
- «Recordar este dispositivo por 30 días».

### Respuestas del dueño del proyecto para el Sprint 2
- Habrá pantalla para editar noticias (con imagen, borrador o publicada) y datos del colegio, solo
  para superadmin y administrador, como una fase corta del Sprint 2.
- Las fechas de los trimestres de 2027 siguen provisionales hasta el calendario oficial.
- El plan del Sprint 2 está propuesto y **aún no aprobado**.

## 2026-12-31 · Versión beta — Auditoría de interfaz

### Diferencias con los diseños que se mantienen
Los paneles siguen `design/pantallas`, salvo:

- **Barra azul oscuro también en administración** (ya aprobada). Lo que cambia por panel es el
  color de la sección abierta: blanco en administración, turquesa en docente y azul en estudiante.
- **Solo se muestran secciones y botones que ya funcionan.** No están «Horarios», «Reportes IA»,
  «Nueva tarea», la campana ni el aviso de pensión pendiente: llegan con su sprint.
- **La etiqueta «Reporte generado con IA»** se pondrá cuando exista el reporte.
- Se conservan la ruta de navegación y el botón para contraer el menú, que el diseño no tenía.

### Fechas y montos
Todo sale como **dd/mm/aaaa** y **Bs 450,00**, desde `App\Support\Format`. El campo de fecha del
navegador usa el formato de su propio idioma, así que se reemplazó por `date-field.tsx`, que solo
toma de él el calendario. Al servidor sigue llegando `aaaa-mm-dd`.

### Turquesa para texto
`#0B7F86` daba un contraste de 4,41 sobre el fondo gris, menos que el 4,5 del brief. Para texto
se usa `#0A757C`; el turquesa de la marca no cambia.

### Velocidad de la primera carga
- El titular de la portada va en el HTML (`partials/landing-shell.blade.php`) y se lee antes de
  que cargue React. **Si cambia el texto o el espaciado de `hero.tsx`, hay que cambiar ese archivo.**
- El diseño de los paneles se descarga solo donde se usa (`layouts/lazy.tsx`).
- Solo se descargan los pesos de fuente que usan los diseños: 400, 600 y 700.
- Se quitó `AddLinkHeadersForPreloadedAssets`: al dividir el JavaScript en más archivos, sus
  cabeceras superaban el búfer de Nginx y el login respondía 502.

### Vista previa al compartir
WhatsApp lee los datos del HTML y necesita que `APP_URL` tenga el dominio público con `https`.

---

## 2027-01-01 · Próximo sprint — Rediseño de la interfaz

El próximo sprint se dedicará a **rediseñar la interfaz para hacerla más intuitiva**. Los mockups
de `design/pantallas` se actualizarán **antes de empezar**.

*Hasta entonces:* no se hacen cambios grandes de diseño en los paneles. Solo entran la auditoría
de interfaz (PR #15, ya en `main`) y el botón de WhatsApp.

---

## Pendientes para la Fase 4

### Versión de Laravel y starter kit — VERIFICADO el 2026-12-30

Consultado en la documentación oficial (`laravel.com/docs`, versión **13.x**): páginas
*Release Notes*, *Starter Kits*, *Installation* y *Sail*.

**Laravel 13 es la versión estable**, publicada el 17 de marzo de 2026. Requiere **PHP 8.3
a 8.6**. Correcciones de errores hasta el tercer trimestre de 2027 y parches de seguridad
hasta el 17 de marzo de 2028.

Laravel 12 ya salió de su ventana de corrección de errores (13 de agosto de 2026) y solo
recibe parches de seguridad hasta febrero de 2027. Arrancar un proyecto nuevo en 12 sería
empezar con menos de dos meses de soporte pleno.

**El starter kit oficial de React** trae exactamente lo que necesita el proyecto:
Inertia 3, React 19, TypeScript, Tailwind 4 y la biblioteca de componentes shadcn/ui. El
TypeScript viene por defecto, no es una opción. Se crea con `laravel new <app>`, que
pregunta de forma interactiva por el lenguaje y el starter kit; `--php` salta la pregunta
del lenguaje.

**Breeze ya no existe en la documentación.** Ni Breeze ni Jetstream aparecen en las
páginas de instalación, release notes o starter kits. La autenticación de los starter kits
la provee ahora **Laravel Fortify**, con login, registro, recuperación de contraseña,
verificación de correo, limitación de intentos y, activados por defecto, doble factor
(TOTP) y claves de acceso (passkeys). El brief (§12) decía «Breeze/Sanctum»; **esa línea se
corrigió** el 2026-12-30 a «Fortify (incluido en el starter kit oficial de React)», con la
aprobación del dueño del proyecto.

**Laravel Sail admite PostgreSQL, pero se descarta igual.** Existe en la versión 13 y
funciona en Windows vía WSL2.

*Corrección del 2026-12-30:* una versión anterior de esta bitácora decía que Sail no
soportaba PostgreSQL. **Era falso.** La página de documentación solo documenta MySQL,
Redis, Mailpit y unos pocos servicios más, y no menciona ni `--with` ni `pgsql`; pero el
código fuente del paquete sí. En
`laravel/sail:1.x/src/Console/InstallCommand.php` la firma del comando incluye
`{--with= : The services that should be included in the installation}`, y en el trait
`Concerns/InteractsWithDockerComposeServices.php` la lista `$services` contiene `pgsql`
junto a `mysql`, `mariadb`, `mongodb`, `redis`, `valkey`, `memcached`, `meilisearch`,
`typesense`, `rustfs`, `mailpit`, `mailtrap-local`, `rabbitmq`, `selenium` y `soketi`.
Hay un `stubs/pgsql.stub` y el instalador ajusta el entorno a `DB_CONNECTION=pgsql`,
`DB_HOST=pgsql` y `DB_PORT=5432`. Lo que ocurre es que `$defaultServices` es
`['mysql', 'redis', 'selenium', 'mailpit']`, y por eso la documentación solo habla de
MySQL. **`php artisan sail:install --with=pgsql` es válido.**

*La razón real del descarte:* **Sail sirve la aplicación con `artisan serve`**, el
servidor embebido de PHP, no con un servidor web de verdad. El despliegue previsto es VPS
con Docker + Nginx + HTTPS (brief §12), y queremos que el entorno local sea igual al de
producción. Con php-fpm + Nginx escritos a mano, las cabeceras, las reglas de reescritura,
el límite de subida de archivos y el manejo de estáticos se prueban en local tal como
correrán en el servidor. Con `artisan serve` esas diferencias aparecerían recién al
desplegar.

### Mover el proyecto al sistema de archivos de WSL — APROBADO el 2026-12-30
El proyecto se traslada a `~/proyectos/ue-litoral` dentro de Ubuntu (WSL2). Se hace por
clon nuevo desde GitHub, no moviendo archivos, y la carpeta de Windows se conserva hasta
verificar que el entorno levanta.

*Motivo:* Docker Desktop monta las rutas de Windows en los contenedores a través de un
puente de archivos. Para PHP eso pesa de forma particular, porque cada petición abre miles
de archivos de `vendor/` y cada apertura cruza el puente; lo que en ext4 nativo tarda
decenas de milisegundos puede tardar segundos. Afecta igual a `npm install` y al *file
watcher* de Vite, que en rutas de Windows a veces no detecta los cambios.

*Regla derivada:* no se edita el proyecto desde programas de Windows vía `\\wsl$\`, ni se
trabaja en `/mnt/c/...` desde Linux. Cruzar en cualquiera de los dos sentidos reintroduce
el mismo coste y puede dañar permisos.

*A tener en cuenta:* la ruta cambia en el editor; los archivos dejan de verse desde el
Explorador salvo por `\\wsl$`; y el disco virtual de la distro crece y no se encoge solo al
borrar archivos.

*Estado del entorno verificado el 2026-12-30:* WSL 3.0.5.0 con Ubuntu en versión 2,
Docker 29.10.2 y Compose v5.8.1 ya integrados dentro de la distro, 955 GB libres en ext4.
Dentro de Ubuntu hay `git` 2.53.0 pero **sin identidad configurada**, y **no hay `gh`**.

### Comandos sin `make`
En Windows no hay `make` instalado. El `Makefile` se entrega igual (funciona desde WSL), pero
`README.md` documenta el equivalente en `docker compose` de cada atajo.
