<?php

/*
 * Textos de la interfaz. Llegan a React con HandleInertiaRequests::shareOnce()
 * y se leen con el hook useTranslations(): t('login.submit').
 */
return [
    'common' => [
        'back' => 'Volver',
        'cancel' => 'Cancelar',
        'close' => 'Cerrar',
        'confirm' => 'Confirmar',
        'continue' => 'Continuar',
        'error_title' => 'Algo salió mal.',
        'more' => 'Más',
        'save' => 'Guardar',
    ],

    'school' => [
        'crest' => 'Escudo de la U.E. Litoral',
        'motto' => 'Estudiar y trabajar para construir el futuro',
        'name' => 'U.E. Litoral',
        'place' => 'Ciudad Satélite · desde 1985',
        'year' => 'U.E. Litoral · Gestión 2027',
    ],

    'home' => [
        'title' => 'Inicio',
        'description' => 'La plataforma del colegio para estudiantes, docentes y administración.',
        'login' => 'Ingresar',
        'panel' => 'Ir a mi panel',
        'disclaimer' => 'Colegio ficticio para demostración',
    ],

    'auth_layout' => [
        'back_to_site' => 'Volver al sitio de la U.E.',
        'heading' => 'Bienvenido a la plataforma',
        'text' => 'Ingresa con las credenciales que te entregó la U.E. El sistema te lleva a tu panel según tu rol.',
    ],

    'login' => [
        'title' => 'Iniciar sesión',
        'description' => 'Estudiantes, docentes y administración.',
        'username' => 'Usuario o correo',
        'username_placeholder' => 'ej. ana.quispe',
        'password' => 'Contraseña',
        'remember' => 'Recordarme',
        'forgot' => '¿Olvidaste tu contraseña?',
        'submit' => 'Ingresar',
        'help' => 'En tu primer ingreso deberás cambiar la contraseña inicial. Si la olvidaste, comunícate con secretaría.',
    ],

    'forgot_password' => [
        'title' => 'Recuperar contraseña',
        'description' => 'Te enviaremos un enlace al correo registrado en tu cuenta.',
        'email' => 'Correo electrónico',
        'email_placeholder' => 'nombre@ejemplo.com',
        'submit' => 'Enviar enlace',
        'help' => 'Si eres estudiante o tu cuenta no tiene correo, comunícate con secretaría.',
        'back_to_login' => 'Volver al ingreso',
    ],

    'reset_password' => [
        'title' => 'Nueva contraseña',
        'description' => 'Escribe la contraseña que usarás desde ahora.',
        'email' => 'Correo electrónico',
        'password' => 'Nueva contraseña',
        'password_confirmation' => 'Repite la contraseña',
        'submit' => 'Cambiar contraseña',
    ],

    'confirm_password' => [
        'title' => 'Confirma tu contraseña',
        'description' => 'Esta zona es privada. Confirma tu contraseña para continuar.',
        'password' => 'Contraseña',
        'submit' => 'Confirmar',
        'passkey' => 'Confirmar con passkey',
        'passkey_loading' => 'Confirmando…',
        'separator' => 'o con tu contraseña',
    ],

    'initial_password' => [
        'title' => 'Cambia tu contraseña inicial',
        'description' => 'Elige una que solo tú conozcas para continuar.',
        'password' => 'Nueva contraseña',
        'password_confirmation' => 'Repite la contraseña',
        'submit' => 'Guardar y continuar',
    ],

    'two_factor_setup' => [
        'title' => 'Protege tu cuenta',
        'description' => 'La administración necesita un segundo código para ingresar.',
        'steps' => 'Instala una aplicación de autenticación en tu celular, por ejemplo Google Authenticator. Después pulsa el botón y escanea el código QR.',
        'done' => 'Listo. Guarda tus códigos de recuperación antes de continuar: te servirán si pierdes el celular.',
        'continue' => 'Ir a mi panel',
    ],

    'two_factor_challenge' => [
        'page_title' => 'Doble factor',
        'code_title' => 'Código de verificación',
        'code_description' => 'Escribe el código que muestra tu aplicación de autenticación.',
        'code_label' => 'Código de verificación',
        'recovery_title' => 'Código de recuperación',
        'recovery_description' => 'Escribe uno de los códigos de recuperación que guardaste.',
        'recovery_label' => 'Código de recuperación',
        'use_code' => 'Usar un código de verificación',
        'use_recovery' => 'Usar un código de recuperación',
    ],

    'nav' => [
        'main' => 'Menú',
        'dashboard' => 'Inicio',
        'settings' => 'Mi cuenta',
        'logout' => 'Cerrar sesión',
        'toggle_sidebar' => 'Mostrar u ocultar el menú',
        'sidebar_title' => 'Menú',
        'sidebar_description' => 'Menú principal de la plataforma.',
        'breadcrumbs' => 'Ruta de navegación',
    ],

    'roles' => [
        'superadmin' => 'Superadmin',
        'administrator' => 'Administración',
        'teacher' => 'Docente',
        'student' => 'Estudiante',
    ],

    'panel' => [
        'title' => 'Inicio',
        'greeting' => 'Hola, :name',
        'year' => 'Gestión 2027',
        'empty' => 'Aún no hay datos',
    ],

    'admin_panel' => [
        'title' => 'Panel de administración',
        'students' => 'Estudiantes',
        'teachers' => 'Docentes',
        'courses' => 'Cursos y paralelos',
        'fees' => 'Pensiones cobradas',
        'risk' => 'Estudiantes que necesitan atención',
        'risk_empty' => 'El reporte se generará a partir de las notas y la asistencia.',
        'fees_by_level' => 'Pensiones por nivel',
        'fees_empty' => 'Aquí verás el estado de los pagos por nivel.',
        'enrollments' => 'Inscripciones recientes',
        'enrollments_empty' => 'Aquí aparecerán los estudiantes recién inscritos.',
    ],

    'teacher_panel' => [
        'students' => 'Estudiantes',
        'to_review' => 'Entregas por revisar',
        'assignments' => 'Tareas activas',
        'attendance' => 'Asistencia del mes',
        'courses' => 'Mis cursos',
        'courses_empty' => 'Aquí verás tus cursos cuando administración te los asigne.',
        'submissions_empty' => 'Aquí aparecerán las tareas que entreguen tus estudiantes.',
        'today' => 'Asistencia de hoy',
        'today_empty' => 'Aquí pasarás lista en cada clase.',
        'week' => 'Esta semana',
        'week_empty' => 'Aquí verás tus evaluaciones y entregas próximas.',
    ],

    'student_panel' => [
        'average' => 'Promedio general',
        'pending' => 'Tareas pendientes',
        'attendance' => 'Asistencia',
        'next_exam' => 'Próxima evaluación',
        'subjects' => 'Mis materias',
        'subjects_empty' => 'Aquí verás tus materias cuando estés inscrito en un curso.',
        'schedule' => 'Horario de hoy',
        'schedule_empty' => 'Aquí verás tus clases del día.',
        'tasks' => 'Próximas tareas',
        'tasks_empty' => 'Aquí aparecerán las tareas que te asignen.',
        'grades' => 'Calificaciones recientes',
        'grades_empty' => 'Aquí verás tus notas cuando tus docentes las publiquen.',
    ],

    'errors' => [
        '403_title' => 'No tienes permiso para ver esta página',
        '403_text' => 'Tu cuenta no tiene acceso a esta sección.',
        '404_title' => 'No encontramos esta página',
        '404_text' => 'Puede que la dirección esté mal escrita o que la página ya no exista.',
        '500_title' => 'Algo salió mal',
        '500_text' => 'El problema es nuestro. Vuelve a intentarlo en unos minutos.',
        '503_title' => 'Estamos en mantenimiento',
        '503_text' => 'La plataforma vuelve en unos minutos.',
    ],

    'settings' => [
        'title' => 'Mi cuenta',
        'description' => 'Tus datos y la seguridad de tu cuenta.',
        'profile' => 'Perfil',
        'security' => 'Seguridad',
    ],

    'profile' => [
        'page_title' => 'Perfil',
        'title' => 'Datos personales',
        'description' => 'Actualiza tu nombre y tu correo.',
        'username' => 'Usuario',
        'username_help' => 'Lo asigna el colegio y no se puede cambiar aquí.',
        'name' => 'Nombre completo',
        'email' => 'Correo electrónico (opcional)',
        'email_placeholder' => 'nombre@ejemplo.com',
        'updated' => 'Tus datos se guardaron.',
    ],

    'security' => [
        'page_title' => 'Seguridad',
        'title' => 'Cambiar contraseña',
        'description' => 'Usa una contraseña larga que no uses en otro sitio.',
        'current_password' => 'Contraseña actual',
        'password' => 'Nueva contraseña',
        'password_confirmation' => 'Repite la nueva contraseña',
        'password_help' => 'Mínimo :min caracteres. No uses tu nombre de usuario.',
        'updated' => 'Tu contraseña se cambió.',
    ],

    'password_input' => [
        'show' => 'Mostrar contraseña',
        'hide' => 'Ocultar contraseña',
    ],

    'two_factor' => [
        'title' => 'Doble factor',
        'description' => 'Pide un segundo código al ingresar.',
        'enabled_text' => 'Al ingresar te pediremos el código que muestra la aplicación de autenticación de tu celular.',
        'disabled_text' => 'Si lo activas, además de tu contraseña te pediremos un código que genera una aplicación de autenticación en tu celular.',
        'required_text' => 'Es obligatorio para tu rol. Si cambias de celular, pide ayuda para restablecerlo.',
        'enable' => 'Activar doble factor',
        'disable' => 'Desactivar doble factor',
        'continue_setup' => 'Continuar la activación',
        'setup_title' => 'Activa el doble factor',
        'setup_description' => 'Escanea el código QR con tu aplicación de autenticación o escribe la clave.',
        'enabled_title' => 'Doble factor activado',
        'enabled_description' => 'Escanea el código QR con tu aplicación de autenticación o escribe la clave.',
        'verify_title' => 'Comprueba el código',
        'verify_description' => 'Escribe el código de 6 dígitos que muestra tu aplicación.',
        'manual' => 'o escribe la clave a mano',
        'setup_key' => 'Clave de activación',
        'copy_key' => 'Copiar la clave',
        'qr_error' => 'No se pudo cargar el código QR.',
        'key_error' => 'No se pudo cargar la clave de activación.',
        'recovery_error' => 'No se pudieron cargar los códigos de recuperación.',
    ],

    'recovery_codes' => [
        'title' => 'Códigos de recuperación',
        'description' => 'Te permiten entrar si pierdes el celular. Guárdalos en un lugar seguro.',
        'show' => 'Ver códigos',
        'hide' => 'Ocultar códigos',
        'regenerate' => 'Generar códigos nuevos',
        'loading' => 'Cargando los códigos de recuperación',
        'help' => 'Cada código sirve una sola vez. Si se te acaban, genera otros: los anteriores dejan de funcionar.',
    ],

    'passkeys' => [
        'title' => 'Passkeys',
        'description' => 'Ingresa con tu huella, tu rostro o el PIN de tu dispositivo.',
        'empty_title' => 'Aún no tienes passkeys',
        'empty_text' => 'Agrega una para ingresar sin contraseña.',
        'add' => 'Agregar passkey',
        'name' => 'Nombre de la passkey',
        'name_placeholder' => 'ej. mi celular',
        'name_help' => 'Te servirá para reconocerla después.',
        'default_name' => ':browser en :os',
        'register' => 'Guardar passkey',
        'registering' => 'Guardando…',
        'added' => 'Agregada :time',
        'last_used' => 'Último uso :time',
        'remove' => 'Quitar passkey',
        'removing' => 'Quitando…',
        'remove_confirm' => '¿Quitar la passkey «:name»? Ya no podrás usarla para ingresar.',
        'login' => 'Ingresar con passkey',
        'login_loading' => 'Comprobando…',
        'login_separator' => 'o',
        'errors' => [
            'unsupported' => 'Este navegador no admite passkeys.',
            'cancelled' => 'Se canceló la operación.',
            'exists' => 'Este dispositivo ya tiene una passkey registrada.',
            'domain' => 'Las passkeys no funcionan en esta dirección.',
            'unknown' => 'No se pudo usar la passkey. Vuelve a intentarlo.',
        ],
    ],
];
