# Brief — Plataforma U.E. Litoral v1.0 (MVP)

> Fuente de verdad del proyecto. Si algo no está aquí o está en "Pendientes", se pregunta antes de decidir.

## 1. Resumen
Sistema web para la **U.E. Litoral**, una unidad educativa privada (primaria y secundaria) de Ciudad Satélite.
Une la parte académica (cursos, materias, horarios, notas y pensiones) con un LMS (clases, material,
tareas y evaluaciones) en una **PWA** con apoyo de IA. Se usa desde la PC y el celular.

- Cliente: U.E. Litoral (colegio ficticio, usado como piloto y para portafolio)
- Nombre del sistema: no lleva marca propia; se presenta como **"la plataforma del colegio"**
- Arquitectura: cliente-servidor, código en MVC
- Modelo: una instalación por colegio; se personaliza a pedido

## 2. Problema que resuelve
La U.E. maneja inscripciones, horarios y personal docente en plantillas de Excel y formularios manuales.
Los docentes trabajan a mano y no tienen reportes del avance de sus estudiantes. Como estudiantes y docentes
tienen smartphone y el colegio cuenta con internet, la plataforma digitaliza esos procesos, genera reportes
de rendimiento durante la gestión escolar y centraliza el cobro de pensiones.

## 3. Roles
| Rol | Quién es | Qué puede hacer |
|---|---|---|
| Superadmin | Director (lo crea el equipo de desarrollo) | Configura la U.E., crea administradores y docentes, ve todos los reportes y pagos |
| Administrador | Secretaría / administración | Registra estudiantes, cursos, materias, horarios, inscripciones y pensiones |
| Docente | Profesor de la U.E. | Ver sección 6 |
| Estudiante | Alumno de la U.E. | Ver sección 7 |

Credenciales:
- El equipo de desarrollo crea la cuenta del superadmin (seeder o comando).
- El superadmin y el administrador crean las cuentas de los demás roles y las reparten.
- En el primer ingreso, el usuario debe cambiar su contraseña inicial.
- No hay registro público.

## 4. Navegación
1. El usuario entra a la landing de la U.E.
2. Pulsa "Ingresar" e inicia sesión con las credenciales que le dio el colegio.
3. Según su rol, entra a su panel.

## 5. Panel de administración (superadmin y administrador)
- Usuarios: crear, editar, desactivar y restablecer contraseñas
- Gestión académica: gestión escolar, cursos, paralelos, materias y horarios
- Inscripciones: registro de estudiantes en su curso (el trámite con la familia sigue siendo presencial)
- Asignar docentes a materias y cursos
- Pensiones: estado de pagos por estudiante y por curso (interfaz, ver sección 8)
- Reporte de IA de estudiantes en riesgo (solo superadmin)
- Aprobar solicitudes de eliminación de cuentas o contenidos

## 6. Panel del docente
- Ver sus cursos, materias y lista de estudiantes
- Subir clases y material de estudio, organizado por temas
- Asignar tareas a estudiantes o grupos
- Calificar entregas con comentario
- Subir notas y calificaciones
- Registrar asistencia
- Calendario de tareas y evaluaciones
- Perfil: editar datos, cambiar contraseña, solicitar eliminación de cuenta
- Después del MVP: mensajes y evaluaciones con Safe Exam Browser

## 7. Panel del estudiante
- Ver sus materias y su avance
- Ver calificaciones y horarios
- Descargar material de estudio
- Subir tareas y realizar evaluaciones
- Pagos: estado de cuenta y pago (interfaz, ver sección 8)
- Perfil: editar datos y cambiar contraseña
- Después del MVP: comentar y denunciar

## 8. Pagos (solo interfaz en el MVP)
Vista funcional sin conexión real con bancos ni pasarelas. Debe mostrar siempre el aviso
"Modo demostración · sin cobros reales".

- Estudiante: estado de cuenta (matrícula y mensualidades: pagadas, pendientes, por vencer), botón "Pagar"
  que muestra un QR de ejemplo y un comprobante simulado, historial de pagos.
- Administración: pagos por estudiante y por curso con filtros, resumen del mes (cobrado y pendiente),
  marcar un pago como recibido manualmente.
- Después del MVP: integración real con QR o pasarela (webhooks, idempotencia, conciliación),
  recibos o facturación electrónica, recordatorios de vencimiento.

## 9. Aporte de IA
- MVP: reporte automático de rendimiento y riesgo de abandono a partir de notas y asistencia.
  Cada alerta explica su motivo. Solo lo ve el superadmin, con el aviso "revisar antes de actuar".
- Después del MVP: asistente en la landing que responde sobre la U.E. y el uso de la plataforma,
  limitado a esa información y con límite de mensajes.
- La API de IA se llama solo desde el backend; la clave vive en variables de entorno.

## 10. Alcance por sprints
Sprint 0:
- Brief aprobado
- Estructura del proyecto y entorno local con Docker
- Modelo de datos (diagrama entidad-relación en `docs/`)

Sprint 1:
- Landing de la U.E. (según `design/landing/index.html`)
- Login, cambio de contraseña inicial y roles
- Administración: usuarios, cursos, materias e inscripciones

Siguientes sprints (MVP funcional):
- Docente: material, tareas, calificaciones y asistencia
- Estudiante: materias, notas, horarios y entregas
- Pagos: interfaz del estudiante y de administración
- IA: reporte de rendimiento y riesgo de abandono
- PWA instalable, despliegue en servidor real y tag `v1.0.0`

Queda para después:
- Integración real de pagos
- Evaluaciones con Safe Exam Browser
- Mensajería, comentarios y denuncias
- Asistente de IA en la landing
- Rol de padre o tutor

## 11. Diseño
Los diseños aprobados están en `design/`:
- `design/landing/index.html` + `img/`: landing final en HTML estándar. Ábrela en el navegador.
- `design/pantallas/*.dc.html`: landing, ingreso y paneles (estudiante, pagos, docente, administración).
  Son componentes de diseño: HTML con estilos en línea, plantillas `{{ variable }}`, bucles
  `<sc-for list="{{items}}" as="item">` y condicionales `<sc-if value="{{cond}}">`. Los datos de ejemplo
  están en el script `renderVals()` al final de cada archivo. Úsalos como referencia visual y de contenido
  para reconstruir las vistas en el frontend; no se copian tal cual.

### Colores
| Uso | Color |
|---|---|
| Fondo oscuro (hero, barra lateral, footer) | `#0A1A2F` |
| Primario (botones, enlaces) | `#1F5BD8` · hover `#163F99` |
| Acento turquesa | `#1BC5C9` |
| Turquesa para texto sobre claro | `#0B7F86` |
| Texto sobre oscuro (acento) | `#8FE6E8` |
| Texto principal | `#1E2833` |
| Texto secundario | `#4A5563` |
| Fondos claros | `#F4F6F8`, `#EEF1F4` |
| Bordes | `#DDE2E8` |
| Estado pagado / ok | fondo `#D9F5F6`, texto `#0A5E63` |
| Estado pendiente / aviso | fondo `#FFF4E0`, texto `#6B4A06` |
| Estado neutro | fondo `#E6EAEE`, texto `#1E2833` |

### Tipografía y forma
- Títulos: Space Grotesk (500–700). Texto: Inter (400–700). Ambas de Google Fonts.
- Radios: 12 px en botones e inputs, 20–24 px en tarjetas, 28 px en bloques grandes.
- Áreas táctiles de al menos 44 px. Contraste de texto mínimo 4.5:1.
- Modo claro y oscuro (el oscuro queda para después del Sprint 1).

### Landing (orden de secciones)
1. Menú fijo con efecto vidrio (glassmorphism)
2. Portada: carrusel de fotos de fondo con capa azul, gradient mesh, título "Estudiar y trabajar para construir
   el futuro", globo terráqueo girando con anillo y tarjetas flotantes; parallax con el mouse y el scroll
3. Nosotros: historia, misión, visión y escudo
4. Vida en Litoral: bento grid con banda escolar, danzas típicas, campeones de fútsal, tecnología, el colegio y aulas
5. Franja parallax con cifras: 642 estudiantes, 38 docentes, 24 cursos y paralelos, 42 años
6. Niveles: primaria y secundaria
7. Vida estudiantil: fotos del grupo y del desfile, y cuatro actividades
8. Plataforma: fondo oscuro con gradient mesh y tarjetas de vidrio por rol
9. Noticias
10. Contacto y pie ("Colegio ficticio para demostración · Imágenes generadas con IA")

Todas las animaciones se detienen con `prefers-reduced-motion: reduce`.

### Identidad del colegio (ficticia)
- Nombre: U.E. Litoral · Ciudad Satélite · desde 1985
- Lema: «Estudiar y trabajar para construir el futuro»
- Escudo: blasón azul con ancla blanca y olas turquesas (SVG dentro de los diseños)
- Uniforme: chompa azul rey, camisa blanca, pantalón plomo o falda azul marino
- Imágenes: generadas con IA; no usar fotos de estudiantes reales

## 12. Tecnologías (propuestas, confirmar en Sprint 0)
- Frontend: React + TypeScript vía Inertia.js, Tailwind CSS, Framer Motion o GSAP
- PWA: manifest + service worker (vite-plugin-pwa)
- Backend (MVC): Laravel
- Base de datos: PostgreSQL
- Autenticación: Fortify (incluido en el starter kit oficial de React) con roles y permisos (spatie/laravel-permission)
- Archivos: disco del servidor o almacenamiento compatible con S3
- Servidor: VPS con Docker + Nginx + HTTPS

## 13. Seguridad
- Contraseñas cifradas y cambio obligatorio en el primer ingreso
- Cada rol solo accede a sus vistas y datos (políticas y middleware)
- Registro de quién crea o modifica notas y pagos
- Validación de archivos subidos (tipo y tamaño)
- Respaldos de la base de datos
- Secretos solo en `.env`, nunca en el repositorio
- Son datos de menores: mínimo de datos personales y acceso restringido

## 14. Flujo de trabajo
- Metodología: SCRUM, por sprints
- Git: rama `main` protegida (solo pull request, sin aprobaciones requeridas, sin force push ni
  borrado, también para administradores), una rama por función (`feature/...`) y commits pequeños
- Merges, solo durante el MVP (hasta el tag `v1.0.0`): al terminar cada fase, Claude Code hace
  push, abre el pull request y lo mergea, solo si se cumple todo esto:
  1. Pasan todas las pruebas y los análisis de PHP y TypeScript
  2. El pull request no incluye `.env` ni ningún secreto
  3. No hay conflictos con `main`
  4. La fase no necesita una decisión pendiente del dueño del proyecto

  Si algo falla, no mergea: se detiene y avisa
- Después del MVP, los merges vuelven a ser manuales y los hace el dueño del proyecto
- Claude Code trabaja por fases y entrega un resumen al final de cada una. Después del MVP
  vuelve a detenerse para revisión

## 15. Pendientes
- Confirmar el stack de la sección 12
- Definir cómo funcionarán los comentarios y las denuncias (quién las recibe, si serán anónimas)
- Nombre del repositorio y del dominio
