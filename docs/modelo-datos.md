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
        bigint student_id FK "nullable: individual"
        bigint student_group_id FK "nullable: grupal"
        bigint submitted_by_student_id FK "quién subió"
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

### Entregas en grupo: una entrega, una nota por integrante

Con `is_group = true` la entrega es **una sola fila** de `submissions`, con
`student_group_id` apuntando al grupo y `student_id` nulo. La calificación produce **una
fila de `grades` por integrante**, todas apuntando a esa misma entrega.

Eso obliga a cambiar la restricción de `grades`: el único deja de ser `(submission_id)` y
pasa a ser **`(submission_id, student_id)`**.

La alternativa era crear una fila de `submissions` por integrante, todas con el mismo
`student_group_id`. Se descarta por tres razones:

1. **Los archivos se duplicarían.** `submission_files` cuelga de la entrega; con cuatro
   integrantes habría cuatro juegos de filas apuntando al mismo archivo, o habría que
   decidir arbitrariamente que los archivos son los del integrante que subió. Un trabajo
   grupal es un solo documento.
2. **El estado de la entrega sería ambiguo.** Cuatro filas podrían quedar con `status`
   distinto para un mismo trabajo, y no hay respuesta correcta a «¿este grupo entregó?».
3. **La nota diferenciada igual se puede dar.** Una fila de `grades` por integrante
   permite al docente bajarle la nota a quien no participó, que es el caso real que
   motiva el reclamo en cualquier trabajo grupal, sin fingir que hubo cuatro entregas.

`submitted_by_student_id` deja constancia de qué integrante subió el archivo, que es un
dato distinto de a quién se le califica.

### Archivos subidos

Ni `materials` ni `submission_files` guardan el archivo en la base: guardan la ruta en el
disco configurado (`FILESYSTEM_DISK`) más el tipo y el tamaño, que es lo que hace falta
para validar la subida (brief §13) y para mostrar «5 archivos» en el panel del docente.
`UPLOAD_MAX_SIZE_KB` fija el límite.

### Índices únicos compuestos

| Tabla | Único sobre |
|---|---|
| `submissions` | `(assignment_id, student_id)` para entregas individuales e `(assignment_id, student_group_id)` para grupales. Son dos índices únicos **parciales** (`WHERE ... IS NOT NULL`), porque cada fila usa una columna u otra |
| `student_group_members` | `(student_group_id, student_id)` |
| `assignment_assignees` | `(assignment_id, assignee_type, assignee_id)` |

`submissions` lleva además una restricción `check`: exactamente una de `student_id` y
`student_group_id` es no nula. `topics` **no** lleva único sobre `(course_subject_id,
position)`: reordenar los temas obligaría a liberar posiciones en pasos intermedios y
cualquier reordenamiento rompería la restricción a mitad de camino. El orden se mantiene
con `position` a secas, y si dos temas empatan se desempata por `id`.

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
        bigint schedule_slot_id FK "nullable: clase fuera de horario"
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
    SCHEDULE_SLOTS ||--o{ ATTENDANCE_SESSIONS : "corresponde a"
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

### Pendiente opcional: componentes de evaluación

No entra en el MVP y **no está contado entre las tablas del modelo**. Queda anotado aquí
porque, si se decide más adelante, condiciona cómo se calcula `term_results`.

La idea es que la nota del trimestre no salga de un promedio ponderado plano, sino de
**dimensiones de evaluación** con su propio peso — en el currículo boliviano, *ser*,
*saber*, *hacer* y *decidir*. Serían dos tablas:

```
evaluation_components
  id · school_year_id · name ("Saber") · code · weight_percent · position · is_active

grades
  evaluation_component_id (nullable)
```

- Configurable **por gestión**, igual que la escala de notas: un año puede repartir
  35/35/20/10 y el siguiente otra cosa, sin tocar código ni el histórico.
- La suma de `weight_percent` de la gestión tiene que dar 100; se valida al guardar.
- `grades.evaluation_component_id` sería **nullable**, de modo que el esquema de hoy
  sigue siendo válido: una nota sin componente simplemente no entra en ese desglose.
- `term_results` pasaría a tener una fila de detalle por componente, o un `jsonb` con el
  desglose.

**Por qué no entra ahora:** el brief no lo pide, ninguno de los diseños aprobados muestra
un desglose por dimensiones —el panel del estudiante muestra una sola nota por materia— y
el peso por dimensión es una decisión pedagógica del colegio que todavía no está tomada.
Añadirlo luego cuesta dos migraciones y una columna nullable, así que esperar no sale
caro.

### Índices únicos compuestos

| Tabla | Único sobre |
|---|---|
| `attendance_sessions` | `(course_subject_id, session_date, schedule_slot_id)` |
| `attendance_records` | `(attendance_session_id, student_id)` |
| `term_results` | `(student_id, course_subject_id, term_id)` |
| `grades` | `(submission_id, student_id)` cuando `submission_id` no es nulo — una nota por integrante y entrega |

El único de `attendance_sessions` incluye `schedule_slot_id` porque una misma materia
puede tener **dos bloques el mismo día** (el horario del diseño muestra materias
repetidas en la semana), y cada bloque se pasa por separado. La columna es nullable, para
la clase de recuperación que no corresponde a ningún bloque del horario; como en
PostgreSQL dos `NULL` se consideran distintos y el índice no bloquearía nada, se declara
con **`UNIQUE NULLS NOT DISTINCT`**, disponible desde PostgreSQL 15.

---

## 8. Cobros y pagos

En el MVP los pagos son **solo interfaz** (brief §8), pero el modelo se diseña completo:
cuando llegue la integración real con banco o pasarela, no debería hacer falta rehacerlo.

La separación es deliberada: **un cobro es una obligación, un pago es un hecho**, y lo que
los une es una tercera tabla.

```mermaid
erDiagram
    FEE_CONCEPTS {
        bigint id PK
        bigint school_year_id FK
        string name "Pensión de abril"
        string kind "enrollment tuition other"
        smallint month "nullable: 1 a 12"
        decimal amount
        date due_on
        bigint grade_level_id FK "nullable: monto por nivel"
        boolean is_active
    }
    CHARGES {
        bigint id PK
        bigint student_id FK
        bigint school_year_id FK
        bigint fee_concept_id FK "nullable si es manual"
        string description "Matrícula 2027"
        decimal amount "lo que se debe"
        decimal paid_amount "suma de lo aplicado"
        date due_on
        string status "pending partially_paid paid cancelled"
        bigint created_by FK
    }
    PAYMENTS {
        bigint id PK
        bigint student_id FK
        decimal amount "lo que se recibió"
        timestamp paid_at
        string method "qr_demo cash_office transfer"
        string receipt_number UK "nullable"
        string reference "nullable"
        boolean is_demo "true en el MVP"
        bigint recorded_by FK "nullable si lo hizo el estudiante"
        text notes "nullable"
    }
    PAYMENT_ALLOCATIONS {
        bigint id PK
        bigint payment_id FK
        bigint charge_id FK
        decimal amount "parte aplicada a este cobro"
    }
    SCHOOL_YEARS ||--o{ FEE_CONCEPTS : "define"
    GRADE_LEVELS ||--o{ FEE_CONCEPTS : "diferencia monto por"
    FEE_CONCEPTS ||--o{ CHARGES : "genera"
    STUDENTS ||--o{ CHARGES : "debe"
    STUDENTS ||--o{ PAYMENTS : "paga"
    CHARGES ||--o{ PAYMENT_ALLOCATIONS : "se salda con"
    PAYMENTS ||--o{ PAYMENT_ALLOCATIONS : "se aplica a"
```

### Las tres tablas, y por qué son tres

| Tabla | Qué es | Ejemplo |
|---|---|---|
| `fee_concepts` | **El plan de cobros de la gestión.** Lo define la administración una vez | «Pensión de abril, Bs 450,00, vence el 10/04» |
| `charges` | **Lo que un estudiante concreto debe.** Una fila por estudiante y concepto | «Ana Quispe debe la pensión de abril» |
| `payments` | **El dinero que efectivamente entró.** Existe aunque todavía no se sepa a qué cobro aplicarlo | «Se recibieron Bs 900,00 por QR el 08/04» |
| `payment_allocations` | **Qué parte de qué pago salda qué cobro** | «De esos Bs 900,00, Bs 450,00 van a abril y Bs 450,00 a mayo» |

Juntar cobro y pago en una sola tabla parece más simple hasta el primer caso real, y
entonces deja de funcionar:

- **Un pago que cubre varios meses.** La familia paga abril y mayo juntos: un `payment`,
  dos filas en `payment_allocations`.
- **Un pago parcial.** Abonan Bs 200,00 de una pensión de Bs 450,00: el cobro queda en
  `partially_paid` y acepta otra aplicación después.
- **Una deuda que nunca se paga.** El cobro existe igual, vencido, y aparece en el
  informe de pendientes. Sin tabla de cobros, lo que nadie pagó sencillamente no existe
  en la base, y el «78% cobrado» del panel de administración no se podría calcular.
- **Un pago mal aplicado.** Se corrige moviendo la asignación, sin borrar el registro de
  que el dinero entró.
- **La conciliación futura.** Cuando llegue la pasarela real, el webhook crea un `payment`
  y la aplicación a cobros es un paso posterior y auditable.

### Reglas de integridad

- `charges.paid_amount` es la suma de sus `payment_allocations.amount` y se mantiene en la
  misma transacción que la asignación.
- La suma de las asignaciones de un pago nunca excede `payments.amount`; la de un cobro
  nunca excede `charges.amount`.
- `charges.status` se deriva del dinero aplicado: `paid_amount = 0` → `pending`;
  `0 < paid_amount < amount` → `partially_paid`; `paid_amount >= amount` → `paid`.
  `cancelled` es el único que se fija a mano.
- **`overdue` no se guarda.** Vencido no es un estado del cobro, es una lectura del
  calendario: `due_on < CURRENT_DATE` y `status IN (pending, partially_paid)`. Guardarlo
  obligaría a una tarea programada que recorriera la tabla cada medianoche para cambiar
  filas que nadie tocó, y entre la medianoche y esa tarea la base mentiría. Se calcula al
  consultar, con un `scope` del modelo (`Charge::overdue()`). «Por vencer» —el estado gris
  del estado de cuenta— es la misma lectura con la comparación al revés.
- Un cobro con pagos aplicados no se borra: se cancela (`cancelled`).
- Único sobre `(student_id, fee_concept_id)` en `charges`: un concepto se cobra una sola
  vez por estudiante.

### Qué significa «solo interfaz» en el MVP

`payments.is_demo` queda en `true` mientras `PAYMENTS_DEMO_MODE` lo esté, y la interfaz
muestra siempre «Modo demostración · sin cobros reales». El botón «Pagar» del estudiante
genera un `payment` con `method = qr_demo` y un `receipt_number` simulado — el
«Comprobante simulado N.º 000123» del diseño. «Marcar como recibido» en administración
crea uno con `method = cash_office` y `recorded_by` apuntando a quien lo registró.

Ninguna de las dos acciones contacta a un banco. Lo que falta para el cobro real es
exterior al modelo: webhooks, idempotencia y conciliación.

### Qué alimenta cada vista

| Vista del diseño | Consulta |
|---|---|
| «Pagado en la gestión» | Suma de `payment_allocations` del estudiante en la gestión |
| «Pendiente» | `SUM(amount - paid_amount)` de sus cobros no cancelados |
| «Próximo vencimiento» | El cobro impago con el `due_on` más cercano |
| Estado de cuenta | Sus `charges` ordenados por `due_on` |
| Historial de pagos | Sus `payments` con el concepto que vino por la asignación |
| «Pensiones de marzo cobradas: 78%» | Cobros del concepto de marzo: pagados sobre el total |
| «Pensiones por nivel» | Lo mismo, agrupado por `grade_levels` vía el curso inscrito |

---

## 9. Reportes de IA

El MVP genera un reporte de rendimiento y riesgo de abandono a partir de notas y
asistencia. **Cada alerta explica su motivo** y solo la ve el superadmin (brief §9).

```mermaid
erDiagram
    RISK_REPORTS {
        bigint id PK
        bigint school_year_id FK
        bigint term_id FK
        string status "queued completed failed"
        string model "modelo de IA utilizado"
        jsonb parameters "umbrales de la corrida"
        text summary "nullable"
        timestamp generated_at "nullable"
        bigint generated_by FK
    }
    RISK_ALERTS {
        bigint id PK
        bigint risk_report_id FK
        bigint student_id FK
        bigint course_id FK
        string level "high medium low"
        text reason "el motivo, en español"
        jsonb metrics "las cifras que lo sustentan"
        timestamp acknowledged_at "nullable"
        bigint acknowledged_by FK "nullable"
        text action_note "nullable"
    }
    SCHOOL_YEARS ||--o{ RISK_REPORTS : "se analiza en"
    TERMS ||--o{ RISK_REPORTS : "corresponde a"
    RISK_REPORTS ||--o{ RISK_ALERTS : "contiene"
    STUDENTS ||--o{ RISK_ALERTS : "señalada en"
    COURSES ||--o{ RISK_ALERTS : "ubica en"
```

- **`reason`** es el texto que muestra el panel: «Bajó 18 puntos en Matemáticas y faltó 4
  veces en marzo». Es obligatorio: una alerta sin motivo no se guarda.
- **`metrics`** guarda las cifras que sustentan ese texto (caída de promedio, faltas,
  tareas no entregadas). Separar el dato de la frase permite verificar la afirmación de
  la IA contra la base y detectar si se inventó algo.
- **`model` y `parameters`** dejan constancia de con qué se generó cada corrida, para que
  un reporte de marzo siga siendo interpretable cuando cambien el modelo o los umbrales.
- **`acknowledged_at` y `action_note`** registran que el director revisó la alerta y qué
  hizo. El aviso «revisar antes de actuar» del brief exige que la plataforma distinga una
  alerta vista de una no vista.
- Los datos que entran al análisis salen de `term_results`, `grades` y
  `attendance_records`. **La llamada a la API ocurre solo en el backend**
  (`app/Services/Ai`), con la clave en `.env`.

### Al proveedor de IA no se le envían nombres

**Regla del proyecto, no recomendación.** Lo que sale hacia la API identifica a cada
estudiante por su **`student_code`** y nada más. Nunca se envían `users.name`,
`username`, `email`, `birth_date`, `guardian_name` ni `guardian_phone`.

- El servicio arma el lote con `student_code`, las notas, la asistencia y el curso; el
  proveedor devuelve `student_code`, nivel de riesgo y motivo; **el backend reasocia** el
  código con `students.id` al guardar las alertas.
- `risk_alerts.reason` se guarda tal como vuelve del proveedor y por tanto **tampoco
  contiene nombres**: la interfaz compone «Bruno Choque · 3.º Sec. A» en el momento de
  mostrar, uniendo la alerta con el estudiante por `student_id`.
- El código interno no dice quién es la persona fuera de esta base de datos. Son datos de
  menores (brief §13): una filtración del lado del proveedor, o su uso para entrenar,
  expondría rendimiento y asistencia, pero no a quién pertenecen.
- La validación es doble: un `student_code` que vuelva y no exista en la gestión
  analizada descarta esa alerta en lugar de crearla.

---

## 10. Gobernanza: auditoría, eliminaciones y denuncias

```mermaid
erDiagram
    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK "quién lo hizo"
        string action "created updated deleted"
        string auditable_type "Grade Payment Charge"
        bigint auditable_id
        jsonb old_values "nullable"
        jsonb new_values "nullable"
        string ip_address
        timestamp created_at
    }
    DELETION_REQUESTS {
        bigint id PK
        bigint requested_by FK
        string subject_type "User o contenido"
        bigint subject_id
        text reason
        string status "pending approved rejected"
        bigint reviewed_by FK "nullable"
        timestamp reviewed_at "nullable"
        text review_note "nullable"
    }
    COMMENTS {
        bigint id PK
        string commentable_type "Material Assignment Topic"
        bigint commentable_id
        bigint author_id FK
        text body
        boolean is_hidden
        bigint hidden_by FK "nullable"
    }
    ABUSE_REPORTS {
        bigint id PK
        bigint reporter_id FK "siempre identificado"
        string target_type "Comment User Material"
        bigint target_id
        string category
        text body
        string status "open in_review closed"
        bigint reviewed_by FK "nullable"
        timestamp reviewed_at "nullable"
        text resolution_note "nullable"
    }
    USERS ||--o{ AUDIT_LOGS : "genera"
    USERS ||--o{ DELETION_REQUESTS : "solicita"
    USERS ||--o{ COMMENTS : "escribe"
    USERS ||--o{ ABUSE_REPORTS : "denuncia"
    COMMENTS ||--o{ ABUSE_REPORTS : "puede ser denunciado"
```

### Auditoría

El brief exige registrar quién crea o modifica **notas y pagos** (§13). `audit_logs` es
polimórfica y se aplica a `grades`, `term_results`, `charges`, `payments`,
`payment_allocations` y `attendance_records`. Guarda el antes y el después en `jsonb`, de
modo que una nota alterada se puede reconstruir.

Además, las tablas sensibles llevan su propia columna de autoría (`graded_by`,
`recorded_by`, `created_by`, `taken_by`): la auditoría responde «qué cambió», esas
columnas responden «de quién es esto» sin recorrer el historial.

### Solicitudes de eliminación

Un docente o estudiante puede **solicitar** la eliminación de su cuenta (§6), y el
superadmin o la administración **aprueba** (§5). Nadie borra directamente: la solicitud
queda registrada con su motivo y su resolución. Al aprobarse, la cuenta se marca con
`deleted_at` y pierde el acceso, pero las notas y los pagos asociados permanecen, porque
son parte del registro académico y contable del colegio.

### Comentarios y denuncias

Son **posteriores al MVP** (brief §7), pero el modelo ya los contempla para no migrar
después. Según lo decidido en la Fase 1:

- **`reporter_id` nunca es nulo.** La denuncia queda identificada, para poder dar
  seguimiento y descartar denuncias falsas.
- **Solo el superadmin ve `reporter_id`.** El docente involucrado nunca accede a la
  identidad del denunciante. Eso se aplica en la política (`AbuseReportPolicy`), no con
  una columna: la restricción es de acceso, no de dato.
- Un comentario denunciado se oculta con `is_hidden` en lugar de borrarse, para que quede
  evidencia de lo que se denunció.

---

## 11. Contenido público

La landing es mayormente estática, salvo las noticias (brief §11, sección 9 de la
landing).

```mermaid
erDiagram
    NEWS_POSTS {
        bigint id PK
        string title
        string slug UK
        string excerpt
        text body
        string cover_path "nullable"
        timestamp published_at "nullable"
        boolean is_published
        bigint author_id FK
        timestamp deleted_at "nullable"
    }
    SCHOOL_PROFILE {
        bigint id PK
        string name "U.E. Litoral"
        string motto
        smallint founded_year "1985"
        string address
        string phone
        string contact_email
        string currency "BOB"
        string timezone
        boolean is_demo "solo la escribe demo:reset"
    }
    USERS ||--o{ NEWS_POSTS : "publica"
```

El resto de la landing —historia, misión, visión, niveles, vida estudiantil, cifras—
vive en los archivos de traducción (`lang/es`) y en `school_profile`, no en tablas: es
contenido que cambia una vez al año, y darle un gestor completo sería trabajo sin
beneficio para el MVP.

Las cifras de la franja parallax (642 estudiantes, 38 docentes, 24 cursos, 42 años) se
calculan de la base en la gestión activa, no se escriben a mano.

---

## 12. Diccionario de enumeraciones

En PostgreSQL se implementan como `varchar` con restricción `check`, respaldadas por
enums de PHP en `app/Enums`. Es más fácil de migrar que un tipo enumerado nativo.

| Enum | Valores | Dónde |
|---|---|---|
| `Role` | `superadmin`, `administrator`, `teacher`, `student` | `roles.name` |
| `Level` | `primary`, `secondary` | `grade_levels.level` |
| `EnrollmentStatus` | `active`, `withdrawn`, `transferred` | `enrollments.status` |
| `MaterialType` | `file`, `link`, `video` | `materials.type` |
| `AssignmentType` | `homework`, `exam`, `project` | `assignments.type` |
| `SubmissionStatus` | `pending`, `submitted`, `late`, `graded` | `submissions.status` |
| `AttendanceStatus` | `present`, `absent`, `late`, `excused` | `attendance_records.status` |
| `FeeKind` | `enrollment`, `tuition`, `other` | `fee_concepts.kind` |
| `ChargeStatus` | `pending`, `partially_paid`, `paid`, `cancelled` | `charges.status` |
| `PaymentMethod` | `qr_demo`, `cash_office`, `transfer` | `payments.method` |
| `RiskLevel` | `high`, `medium`, `low` | `risk_alerts.level` |
| `ReportStatus` | `queued`, `completed`, `failed` | `risk_reports.status` |
| `RequestStatus` | `pending`, `approved`, `rejected` | `deletion_requests.status` |
| `AbuseStatus` | `open`, `in_review`, `closed` | `abuse_reports.status` |

Los valores se guardan en inglés y se traducen al mostrarlos, vía `lang/es`
(`CLAUDE.md` §2).

---

## 13. Tablas del framework

Las crea Laravel o `spatie/laravel-permission` y no se modifican: `sessions`,
`cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`,
`notifications` (la campana de los paneles), `roles`, `permissions`, `model_has_roles`,
`model_has_permissions`, `role_has_permissions`.

---

## 14. Resumen

**37 tablas propias**, repartidas así:

| Área | Tablas |
|---|---|
| Identidad | `users`, `students`, `teachers`, `school_profile` |
| Académico | `school_years`, `terms`, `grade_levels`, `courses`, `subjects`, `course_subjects`, `enrollments`, `schedule_slots` |
| Escala de notas | `grading_scales`, `grading_scale_bands` |
| Aula virtual | `topics`, `materials`, `assignments`, `assignment_assignees`, `student_groups`, `student_group_members`, `submissions`, `submission_files` |
| Evaluación | `grades`, `term_results`, `attendance_sessions`, `attendance_records` |
| Finanzas | `fee_concepts`, `charges`, `payments`, `payment_allocations` |
| IA | `risk_reports`, `risk_alerts` |
| Gobernanza | `audit_logs`, `deletion_requests`, `comments`, `abuse_reports` |
| Público | `news_posts` |

De esas, `comments` y `abuse_reports` corresponden a funcionalidad posterior al MVP: se
documentan ahora para no rehacer el esquema más adelante.

### Orden de creación de las migraciones

Por dependencias de clave foránea, el orden es: `school_profile` → `grading_scales` →
`grading_scale_bands` → `users` → `students` → `teachers` → `school_years` → `terms` →
`grade_levels` → `subjects` → `courses` → `course_subjects` → `enrollments` →
`schedule_slots` → `topics` → `materials` → `student_groups` →
`student_group_members` → `assignments` → `assignment_assignees` → `submissions` →
`submission_files` → `grades` → `term_results` → `attendance_sessions` →
`attendance_records` → `fee_concepts` → `charges` → `payments` →
`payment_allocations` → `risk_reports` → `risk_alerts` → `audit_logs` →
`deletion_requests` → `news_posts` → `comments` → `abuse_reports`.

### Qué sembrarán los seeders

- **`SuperadminSeeder`** — la cuenta del director, con `must_change_password = true`.
- **`SchoolYear2027Seeder`** — gestión 2027 con sus tres trimestres, los 12 niveles de
  grado (6 de primaria y 6 de secundaria), la escala 0–100 con aprobación en 51, y los
  conceptos de cobro: matrícula de Bs 450,00 y diez pensiones mensuales de Bs 450,00 con
  vencimiento el día 10.
- **`DemoDataSeeder`** — los datos de los diseños: Ana Quispe en 3.º Sec. A, el profesor
  Rocha con Matemáticas y Física, las seis materias, el horario y las notas de ejemplo.
  Solo en entorno local.
