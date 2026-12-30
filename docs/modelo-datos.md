# Modelo de datos

> Sprint 0, Fase 3. Documento de diseño: **todavía no hay migraciones**.
> Base de datos: PostgreSQL 16. Nombres de tablas y columnas en inglés (`CLAUDE.md` §2).

## Índice

1. [Criterios](#1-criterios)
2. [Mapa general](#2-mapa-general)
3. [Identidad y acceso](#3-identidad-y-acceso)
4. [Estructura académica](#4-estructura-académica)
5. [Escala de notas configurable](#5-escala-de-notas-configurable)
6. [Aula virtual: temas, tareas y entregas](#6-aula-virtual-temas-tareas-y-entregas)
7. [Calificaciones y asistencia](#7-calificaciones-y-asistencia)
8. [Cobros y pagos](#8-cobros-y-pagos)
9. [Reportes de IA](#9-reportes-de-ia)
10. [Gobernanza: auditoría, eliminaciones y denuncias](#10-gobernanza-auditoría-eliminaciones-y-denuncias)
11. [Contenido público](#11-contenido-público)
12. [Diccionario de enumeraciones](#12-diccionario-de-enumeraciones)
13. [Tablas del framework](#13-tablas-del-framework)
14. [Resumen](#14-resumen)

---

## 1. Criterios

Cuatro criterios gobiernan todo el modelo.

**Mínimo de datos personales.** Son datos de menores de edad (brief §13). Cada campo
personal tiene que justificar su existencia; lo que no se necesita, no se guarda. La
lista de lo que queda fuera está en la [sección 3](#3-identidad-y-acceso) y es tan
importante como la de lo que queda dentro.

**El cobro no es el pago.** Lo que un estudiante **debe** (`charges`) vive en una tabla
distinta de lo que **pagó** (`payments`), y una tercera tabla relaciona ambas
(`payment_allocations`). Ver la [sección 8](#8-cobros-y-pagos).

**La escala de notas se configura, no se programa.** El rango, los decimales, la nota de
aprobación y las bandas cualitativas son datos, no constantes en el código. Ver la
[sección 5](#5-escala-de-notas-configurable).

**Todo cuelga de una gestión escolar.** Cursos, inscripciones, cobros y reportes
pertenecen a un `school_year`. Al cerrar el año, el histórico queda intacto y el año
siguiente arranca limpio.

### Convenciones

- Claves primarias `bigint id` autoincremental. Claves foráneas `<entidad>_id`.
- `timestamps` (`created_at`, `updated_at`) en toda tabla que se edita.
- Borrado lógico (`deleted_at`) en `users`, `students`, `teachers` y `news_posts`;
  el resto se borra de verdad o no se borra.
- Dinero en `decimal(10,2)`. La moneda es única por instalación y vive en
  `school_profile.currency` (BOB).
- Notas en `decimal(5,2)`, para que la escala pueda tener decimales.
- `UK` marca índice único; los únicos compuestos se indican en el texto de cada tabla.

---

## 2. Mapa general

```mermaid
erDiagram
    USERS ||--o| STUDENTS : "perfil"
    USERS ||--o| TEACHERS : "perfil"
    SCHOOL_YEARS ||--o{ TERMS : "divide en"
    SCHOOL_YEARS ||--o{ COURSES : "abre"
    SCHOOL_YEARS ||--o{ FEE_CONCEPTS : "define"
    SCHOOL_YEARS }o--|| GRADING_SCALES : "usa"
    GRADE_LEVELS ||--o{ COURSES : "se dicta como"
    COURSES ||--o{ ENROLLMENTS : "recibe"
    COURSES ||--o{ COURSE_SUBJECTS : "dicta"
    SUBJECTS ||--o{ COURSE_SUBJECTS : "se dicta en"
    TEACHERS ||--o{ COURSE_SUBJECTS : "a cargo de"
    STUDENTS ||--o{ ENROLLMENTS : "se inscribe"
    COURSE_SUBJECTS ||--o{ SCHEDULE_SLOTS : "ocupa"
    COURSE_SUBJECTS ||--o{ TOPICS : "organiza"
    COURSE_SUBJECTS ||--o{ ASSIGNMENTS : "propone"
    COURSE_SUBJECTS ||--o{ ATTENDANCE_SESSIONS : "pasa lista"
    COURSE_SUBJECTS ||--o{ GRADES : "califica"
    TOPICS ||--o{ MATERIALS : "contiene"
    ASSIGNMENTS ||--o{ SUBMISSIONS : "recibe"
    STUDENTS ||--o{ SUBMISSIONS : "entrega"
    SUBMISSIONS ||--o| GRADES : "origina"
    STUDENTS ||--o{ GRADES : "obtiene"
    STUDENTS ||--o{ ATTENDANCE_RECORDS : "asiste"
    ATTENDANCE_SESSIONS ||--o{ ATTENDANCE_RECORDS : "agrupa"
    STUDENTS ||--o{ CHARGES : "debe"
    FEE_CONCEPTS ||--o{ CHARGES : "genera"
    STUDENTS ||--o{ PAYMENTS : "paga"
    CHARGES ||--o{ PAYMENT_ALLOCATIONS : "se salda con"
    PAYMENTS ||--o{ PAYMENT_ALLOCATIONS : "se aplica a"
    RISK_REPORTS ||--o{ RISK_ALERTS : "contiene"
    STUDENTS ||--o{ RISK_ALERTS : "señalada en"
```

Los atributos de cada entidad están en las secciones siguientes.

---

## 3. Identidad y acceso

Una sola tabla de cuentas (`users`) y un perfil por rol. El estudiante y el docente son
**perfiles** de una cuenta, no cuentas aparte: así el ingreso, el cambio de contraseña y
la desactivación funcionan igual para todos.

```mermaid
erDiagram
    USERS {
        bigint id PK
        string username UK "ej. ana.quispe"
        string email UK "nullable"
        string name "nombre completo"
        string password "hash"
        boolean must_change_password "true al crear la cuenta"
        timestamp password_changed_at "nullable"
        boolean is_active "desactivar sin borrar"
        timestamp last_login_at "nullable"
        timestamp deleted_at "nullable"
    }
    STUDENTS {
        bigint id PK
        bigint user_id FK UK
        string student_code UK "código interno"
        date birth_date "nullable"
        string guardian_name "nullable"
        string guardian_phone "nullable"
        timestamp deleted_at "nullable"
    }
    TEACHERS {
        bigint id PK
        bigint user_id FK UK
        string employee_code UK
        date hired_on "nullable"
        timestamp deleted_at "nullable"
    }
    ROLES {
        bigint id PK
        string name UK "superadmin administrator teacher student"
        string guard_name
    }
    MODEL_HAS_ROLES {
        bigint role_id FK
        string model_type
        bigint model_id
    }
    USERS ||--o| STUDENTS : "perfil"
    USERS ||--o| TEACHERS : "perfil"
    USERS ||--o{ MODEL_HAS_ROLES : "tiene"
    ROLES ||--o{ MODEL_HAS_ROLES : "asignado a"
```

### Qué se guarda y qué no

| Campo | Por qué está |
|---|---|
| `name` | Identificar a la persona en listas, notas y actas |
| `username` | Ingreso sin correo: los estudiantes pueden no tener uno (el diseño del login muestra `ej. ana.quispe`) |
| `email` | **Nullable.** Solo para docentes y administración, que sí necesitan recuperación de contraseña |
| `student_code` | Referencia interna para actas y boletines |
| `birth_date` | Nullable. Necesario para el expediente académico y para ubicar al estudiante en el nivel correcto |
| `guardian_name`, `guardian_phone` | Nullables. Un solo contacto familiar, porque secretaría necesita avisar sobre pensiones vencidas. El rol de tutor es posterior al MVP |

**Deliberadamente fuera del modelo:** dirección del domicilio, número de carnet o
documento de identidad, fotografía del estudiante, lugar de nacimiento, datos médicos o
de alergias, datos de los hermanos, ocupación o ingresos de la familia, y cualquier dato
biométrico. Nada de eso hace falta para lo que hace la plataforma, y guardarlo
multiplicaría el daño de una filtración de datos de menores.

### Credenciales y primer ingreso

`must_change_password` arranca en `true` para toda cuenta creada por el superadmin o la
administración. El middleware `EnsurePasswordChanged` desvía a la pantalla de cambio de
contraseña hasta que `password_changed_at` deja de ser nulo (brief §3).

### Roles

Los cuatro roles del brief (§3) se manejan con `spatie/laravel-permission`:
`superadmin`, `administrator`, `teacher`, `student`. Las tablas `roles`, `permissions`,
`model_has_roles`, `model_has_permissions` y `role_has_permissions` las crea el paquete
y no se modifican.

### Perfil del colegio

`school_profile` es una tabla de **una sola fila**: el brief establece una instalación
por colegio (§1). Guarda nombre, lema, año de fundación, dirección, teléfono, correo de
contacto, moneda y zona horaria — los datos del pie y la sección de contacto de la
landing, editables desde «Configuración de la U.E.» sin tocar el código.

---

## 4. Estructura académica

Esta es la parte que hoy vive en las plantillas de Excel del colegio (brief §2).

```mermaid
erDiagram
    SCHOOL_YEARS {
        bigint id PK
        string name UK "2027"
        date starts_on
        date ends_on
        bigint grading_scale_id FK
        boolean is_active "solo una activa"
        boolean is_closed "cierra el año"
    }
    TERMS {
        bigint id PK
        bigint school_year_id FK
        smallint number "1 2 3"
        string name "Primer trimestre"
        date starts_on
        date ends_on
        boolean is_closed "cierre de notas"
    }
    GRADE_LEVELS {
        bigint id PK
        string level "primary o secondary"
        smallint number "1 a 6"
        string name "3.º de Secundaria"
        smallint position "orden de despliegue"
    }
    COURSES {
        bigint id PK
        bigint school_year_id FK
        bigint grade_level_id FK
        string parallel "A B C"
        smallint capacity "nullable"
        bigint homeroom_teacher_id FK "nullable"
    }
    SUBJECTS {
        bigint id PK
        string name UK "Matemáticas"
        string code UK
        string color "para las tarjetas del panel"
        boolean is_active
    }
    COURSE_SUBJECTS {
        bigint id PK
        bigint course_id FK
        bigint subject_id FK
        bigint teacher_id FK "nullable hasta asignarlo"
        bigint grading_scale_id FK "nullable: anula la del año"
        smallint weekly_hours
    }
    ENROLLMENTS {
        bigint id PK
        bigint student_id FK
        bigint course_id FK
        bigint school_year_id FK
        date enrolled_on
        string status "active withdrawn transferred"
        timestamp credentials_delivered_at "nullable"
        bigint created_by FK "quién la registró"
    }
    SCHEDULE_SLOTS {
        bigint id PK
        bigint course_subject_id FK
        smallint weekday "1 a 5"
        time starts_at
        time ends_at
        string room "Aula 3A Laboratorio"
    }
    SCHOOL_YEARS ||--o{ TERMS : "divide en"
    SCHOOL_YEARS ||--o{ COURSES : "abre"
    GRADE_LEVELS ||--o{ COURSES : "se dicta como"
    COURSES ||--o{ COURSE_SUBJECTS : "dicta"
    SUBJECTS ||--o{ COURSE_SUBJECTS : "se dicta en"
    TEACHERS ||--o{ COURSE_SUBJECTS : "a cargo de"
    TEACHERS ||--o{ COURSES : "es tutor de"
    COURSES ||--o{ ENROLLMENTS : "recibe"
    STUDENTS ||--o{ ENROLLMENTS : "se inscribe"
    COURSE_SUBJECTS ||--o{ SCHEDULE_SLOTS : "ocupa"
```

### Cómo se lee «3.º Sec. A»

Un **curso** es la combinación de un nivel de grado y un paralelo dentro de una gestión:
`grade_levels` aporta «3.º de Secundaria», `courses.parallel` aporta la «A». Los 24
«cursos y paralelos» del panel de administración son 24 filas de `courses` de la gestión
2027.

`course_subjects` es la pieza central del horario y del aula virtual: **una materia
concreta, en un curso concreto, a cargo de un docente concreto**. Es lo que el diseño del
docente muestra como tarjeta («Matemáticas · 3.º Sec. A · 28 estudiantes») y a ella se
enganchan temas, tareas, asistencia y notas. Resuelve el punto «asignar docentes a
materias y cursos» del brief (§5).

### Índices únicos compuestos

| Tabla | Único sobre |
|---|---|
| `courses` | `(school_year_id, grade_level_id, parallel)` |
| `course_subjects` | `(course_id, subject_id)` |
| `enrollments` | `(student_id, school_year_id)` — un estudiante, un curso por gestión |
| `terms` | `(school_year_id, number)` |
| `grade_levels` | `(level, number)` |
| `schedule_slots` | `(course_subject_id, weekday, starts_at)` |

`credentials_delivered_at` es la columna «Credenciales: Entregadas / Por entregar» de la
tabla de inscripciones recientes del panel de administración.

---

## 5. Escala de notas configurable

El brief no fija una escala de calificación, y distintos colegios usan distintas. Aquí es
un dato configurable, no una constante en el código.

```mermaid
erDiagram
    GRADING_SCALES {
        bigint id PK
        string name UK "Escala 0-100"
        decimal min_score "0.00"
        decimal max_score "100.00"
        decimal passing_score "51.00"
        smallint decimals "0 1 o 2"
        string rounding "half_up o down"
        boolean is_default
    }
    GRADING_SCALE_BANDS {
        bigint id PK
        bigint grading_scale_id FK
        string label "Óptimo Satisfactorio"
        decimal min_score
        decimal max_score
        string color "para insignias"
        smallint position
    }
    SCHOOL_YEARS {
        bigint id PK
        bigint grading_scale_id FK "escala del año"
    }
    COURSE_SUBJECTS {
        bigint id PK
        bigint grading_scale_id FK "nullable: anula la del año"
    }
    GRADING_SCALES ||--o{ GRADING_SCALE_BANDS : "se divide en"
    GRADING_SCALES ||--o{ SCHOOL_YEARS : "rige"
    GRADING_SCALES ||--o{ COURSE_SUBJECTS : "anula en"
```

### Cómo se resuelve la escala de una nota

Se busca en este orden y gana la primera que exista:

1. `course_subjects.grading_scale_id` — la materia tiene su propia escala
2. `school_years.grading_scale_id` — la escala de la gestión
3. `grading_scales.is_default` — la escala por defecto de la instalación

### Qué significa cada campo

- **`min_score` / `max_score`** definen el rango. Cambiar la escala de 0–100 a 1–7 no
  obliga a tocar ni una línea de código.
- **`passing_score`** es el umbral de aprobación. Lo usan los boletines, el color de la
  nota en la interfaz y el reporte de riesgo de la IA.
- **`decimals` y `rounding`** gobiernan cómo se presenta y cómo se redondea el promedio
  del trimestre. Se guardan aquí para que el cálculo sea reproducible: una nota ya
  publicada no cambia porque alguien edite la configuración después.
- **`grading_scale_bands`** cubre las escalas cualitativas. Un colegio que califica con
  «Óptimo / Satisfactorio / En desarrollo» crea tres bandas sobre el mismo rango
  numérico, y la interfaz muestra la etiqueta en lugar del número.

### La nota cruda se guarda aparte de la escala

`grades` guarda `score` **y** `max_score` de la actividad: un examen sobre 20 puntos se
registra como `score = 17, max_score = 20`, no convertido. La escala interviene al
calcular el resultado del trimestre y al decidir si aprueba. Así, un cambio de escala no
reescribe el histórico de calificaciones.

La escala de la gestión 2027 que se siembra es **0 a 100, aprobación en 51, sin
decimales**, que es la que coincide con las notas de los diseños (82, 86, 90).

---

## 6. Aula virtual: temas, tareas y entregas

Cubre el panel del docente (brief §6) y las entregas del estudiante (§7).

```mermaid
erDiagram
    TOPICS {
        bigint id PK
        bigint course_subject_id FK
        string title "Unidad 1 · Funciones"
        text description "nullable"
        smallint position
        boolean is_published
    }
    MATERIALS {
        bigint id PK
        bigint topic_id FK
        string title
        string type "file link video"
        string file_path "nullable"
        string original_name "nullable"
        string mime_type "nullable"
        integer size_kb "nullable"
        string url "nullable"
        bigint uploaded_by FK
    }
    ASSIGNMENTS {
        bigint id PK
        bigint course_subject_id FK
        bigint topic_id FK "nullable"
        bigint term_id FK
        string title
        text instructions
        string type "homework exam project"
        decimal max_score
        timestamp available_from "nullable"
        timestamp due_at
        boolean is_group "entrega por grupo"
        timestamp published_at "nullable"
        bigint created_by FK
    }
    ASSIGNMENT_ASSIGNEES {
        bigint id PK
        bigint assignment_id FK
        string assignee_type "student o group"
        bigint assignee_id
    }
    STUDENT_GROUPS {
        bigint id PK
        bigint course_subject_id FK
        string name "Grupo 1"
    }
    STUDENT_GROUP_MEMBERS {
        bigint id PK
        bigint student_group_id FK
        bigint student_id FK
    }
    SUBMISSIONS {
        bigint id PK
        bigint assignment_id FK
        bigint student_id FK
        bigint student_group_id FK "nullable"
        timestamp submitted_at "nullable"
        string status "pending submitted late graded"
        text comment "nullable"
    }
    SUBMISSION_FILES {
        bigint id PK
        bigint submission_id FK
        string file_path
        string original_name
        string mime_type
        integer size_kb
    }
    COURSE_SUBJECTS ||--o{ TOPICS : "organiza"
    TOPICS ||--o{ MATERIALS : "contiene"
    COURSE_SUBJECTS ||--o{ ASSIGNMENTS : "propone"
    TOPICS ||--o{ ASSIGNMENTS : "pertenece a"
    ASSIGNMENTS ||--o{ ASSIGNMENT_ASSIGNEES : "dirigida a"
    COURSE_SUBJECTS ||--o{ STUDENT_GROUPS : "organiza en"
    STUDENT_GROUPS ||--o{ STUDENT_GROUP_MEMBERS : "integra"
    STUDENTS ||--o{ STUDENT_GROUP_MEMBERS : "pertenece a"
    ASSIGNMENTS ||--o{ SUBMISSIONS : "recibe"
    STUDENTS ||--o{ SUBMISSIONS : "entrega"
    STUDENT_GROUPS ||--o{ SUBMISSIONS : "entrega como"
    SUBMISSIONS ||--o{ SUBMISSION_FILES : "adjunta"
```

### A quién va dirigida una tarea

El brief pide asignar tareas «a estudiantes o grupos» (§6). `assignment_assignees` lo
resuelve con una relación polimórfica:

| Filas en `assignment_assignees` | Significado |
|---|---|
| Ninguna | La tarea es para **todo el curso** — el caso habitual |
| `assignee_type = student` | Solo para esos estudiantes |
| `assignee_type = group` | Para los integrantes de esos grupos |

Con `is_group = true`, la entrega es una sola por grupo y la nota se replica a sus
integrantes; `submissions.student_group_id` deja constancia de cuál fue.

### Archivos subidos

Ni `materials` ni `submission_files` guardan el archivo en la base: guardan la ruta en el
disco configurado (`FILESYSTEM_DISK`) más el tipo y el tamaño, que es lo que hace falta
para validar la subida (brief §13) y para mostrar «5 archivos» en el panel del docente.
`UPLOAD_MAX_SIZE_KB` fija el límite.

### Índices únicos compuestos

| Tabla | Único sobre |
|---|---|
| `submissions` | `(assignment_id, student_id)` |
| `student_group_members` | `(student_group_id, student_id)` |
| `assignment_assignees` | `(assignment_id, assignee_type, assignee_id)` |
| `topics` | `(course_subject_id, position)` |

---

## 7. Calificaciones y asistencia

```mermaid
erDiagram
    GRADES {
        bigint id PK
        bigint course_subject_id FK
        bigint student_id FK
        bigint term_id FK
        bigint assignment_id FK "nullable"
        bigint submission_id FK "nullable"
        string activity_label "Examen parcial"
        decimal score
        decimal max_score "máximo de la actividad"
        decimal weight "peso en el trimestre"
        date graded_on
        text comment "nullable"
        bigint graded_by FK
    }
    TERM_RESULTS {
        bigint id PK
        bigint student_id FK
        bigint course_subject_id FK
        bigint term_id FK
        decimal final_score "calculado"
        boolean is_passing
        decimal progress_percent "avance del trimestre"
        timestamp computed_at
        timestamp published_at "nullable"
    }
    ATTENDANCE_SESSIONS {
        bigint id PK
        bigint course_subject_id FK
        date session_date
        bigint taken_by FK "docente"
        timestamp taken_at
        text notes "nullable"
    }
    ATTENDANCE_RECORDS {
        bigint id PK
        bigint attendance_session_id FK
        bigint student_id FK
        string status "present absent late excused"
        string note "nullable"
    }
    COURSE_SUBJECTS ||--o{ GRADES : "califica"
    STUDENTS ||--o{ GRADES : "obtiene"
    TERMS ||--o{ GRADES : "corresponde a"
    ASSIGNMENTS ||--o{ GRADES : "origina"
    SUBMISSIONS ||--o| GRADES : "se califica en"
    STUDENTS ||--o{ TERM_RESULTS : "cierra con"
    COURSE_SUBJECTS ||--o{ TERM_RESULTS : "resume en"
    COURSE_SUBJECTS ||--o{ ATTENDANCE_SESSIONS : "pasa lista"
    ATTENDANCE_SESSIONS ||--o{ ATTENDANCE_RECORDS : "agrupa"
    STUDENTS ||--o{ ATTENDANCE_RECORDS : "registra"
```

### Una sola tabla de notas

`grades` cubre los dos caminos del brief sin duplicar columnas de puntaje:

- **Calificar una entrega** (§6): la fila lleva `assignment_id` y `submission_id`, y el
  comentario del docente va en `comment`. La entrega pasa a `status = graded`.
- **Subir notas sueltas** (§6): un examen oral o presencial se registra con
  `assignment_id` nulo y su propio `activity_label`. Es la tabla «Calificaciones
  recientes» del panel del estudiante: materia, actividad, fecha y nota.

El puntaje vive solo aquí. `submissions` guarda el estado de la entrega, no la nota, para
que no existan dos cifras que puedan contradecirse.

### Por qué existe `term_results`

Es una tabla de resultados calculados, no una duplicación. La justifican tres cosas:

1. El **cierre de notas** del trimestre (el diseño del docente lo muestra como evento del
   calendario). Al cerrar, el resultado queda congelado con la escala vigente en ese
   momento: `is_closed` en `terms` impide recalcularlo después.
2. El **rendimiento**. El panel del estudiante muestra promedio y avance por materia, y
   el del docente la media del curso; recalcularlo desde `grades` en cada carga sería
   caro sobre 642 estudiantes.
3. El **reporte de IA** compara el resultado de un trimestre contra el anterior. Con
   `term_results` esa comparación es una consulta directa.

`progress_percent` es el «Avance del trimestre: 70%» de las tarjetas de materias.

### Asistencia

La asistencia se toma por **sesión de clase**, no por día: un estudiante puede estar
presente en Matemáticas y ausente en Física el mismo día. `attendance_sessions` es la
lista pasada por el docente en una fecha; `attendance_records` tiene una fila por
estudiante.

El diseño del docente solo ofrece «Presente» y «Falta», pero la enumeración incluye
`late` y `excused` porque la secretaría necesita distinguir una falta justificada de una
injustificada, y el reporte de riesgo de la IA no debe contar como abandono a quien
presentó licencia médica.

### Índices únicos compuestos

| Tabla | Único sobre |
|---|---|
| `attendance_sessions` | `(course_subject_id, session_date)` |
| `attendance_records` | `(attendance_session_id, student_id)` |
| `term_results` | `(student_id, course_subject_id, term_id)` |
| `grades` | `(submission_id)` cuando no es nulo — una entrega, una nota |
