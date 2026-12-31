# Reglas del proyecto — Plataforma U.E. Litoral

Estas reglas valen para todo el trabajo en este repositorio.

## 1. Fuente de verdad

`BRIEF.md` es la fuente de verdad del proyecto. Si algo no está ahí, o figura en su
sección 15 (Pendientes), **se pregunta antes de decidir**. El brief no se modifica sin
el visto bueno del dueño del proyecto.

Los diseños aprobados están en `design/`. **No se borran ni se editan**: son referencia
visual y de contenido. Las vistas se reconstruyen en el frontend a partir de ellos, no
se copian tal cual.

## 2. Idioma

- **Código en inglés**: tablas, columnas, modelos, variables, rutas, nombres de archivo.
- **Interfaz en español**: todo texto visible sale de `lang/es`.
- Nunca mezclar los dos idiomas en un mismo identificador.

## 3. Git

- Rama `main` protegida en GitHub, también para administradores: los cambios entran **solo por
  pull request** (sin aprobaciones requeridas) y no se admite force push ni borrarla. Una rama por función: `feature/<sprint>-<tema>`.
  Ejemplo: `feature/sprint0-modelo-datos`.
- **Merges, solo durante el MVP** (hasta el tag `v1.0.0`): al terminar cada fase, Claude Code
  hace push, abre el pull request y lo mergea con `gh pr merge --merge --delete-branch`,
  **solo si se cumple todo esto**:
  1. Pasan todas las pruebas y los análisis de PHP y TypeScript.
  2. El pull request no incluye `.env` ni ningún secreto.
  3. No hay conflictos con `main`.
  4. La fase no necesita una decisión pendiente del dueño del proyecto.

  Si algo falla, **no se mergea**: se detiene y avisa. Después de cada merge se actualiza
  `main` local y se crea la rama de la siguiente fase.
- **Después del MVP** vuelve la regla original: Claude Code nunca hace merge a `main`; el
  dueño del proyecto revisa el pull request y mergea.
- Commits pequeños, descriptivos y en español, con prefijo: `feat:`, `fix:`, `docs:`,
  `chore:`, `test:`, `refactor:`.
- Un commit hace una sola cosa.

## 4. Secretos

- Los secretos viven solo en `.env`, que está en `.gitignore` y nunca se sube.
- Toda clave nueva se documenta en `.env.example`, con valor vacío o de ejemplo.
- La API de IA se llama **solo desde el backend**; la clave jamás llega al navegador.

## 5. Seguridad y datos

- Son datos de menores de edad: se guarda el mínimo de datos personales y el acceso va
  siempre por política de rol (`app/Policies`) y middleware.
- Cada rol accede solo a sus vistas y a sus datos.
- Se registra quién crea o modifica notas y pagos.
- Los archivos subidos se validan por tipo y tamaño.
- Contraseñas cifradas y cambio obligatorio en el primer ingreso.

## 6. Arquitectura

Cliente-servidor con código en MVC sobre Laravel + Inertia:

- **Model** → `app/Models`
- **Controller** → `app/Http/Controllers`
- **View** → `resources/js/Pages` (React + TypeScript, servidas por Inertia)

La lógica que no es ni de modelo ni de controlador va en `app/Services`.

## 7. Forma de trabajar

- Metodología SCRUM, por sprints. El alcance de cada sprint está en la sección 10 del brief.
- Claude Code trabaja **por fases**. Al final de cada una entrega un resumen corto con el
  enlace del pull request y lo que se puede probar en el navegador. Durante el MVP no espera
  aprobación para mergear si se cumplen las condiciones de la sección 3; después del MVP se
  detiene y espera aprobación antes de seguir.
- Las decisiones que no estaban en el brief se anotan en `docs/decisiones.md`.
