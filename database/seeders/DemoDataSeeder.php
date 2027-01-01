<?php

namespace Database\Seeders;

use App\Enums\Level;
use App\Enums\Role;
use App\Enums\SubjectColor;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\GradeLevel;
use App\Models\NewsPost;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role as RoleModel;

/**
 * El colegio ficticio completo: 642 estudiantes, 38 docentes y 24 cursos (brief §11). Solo en local o con APP_DEMO=true.
 * Completa lo que falta para llegar a esas cifras; no borra ni modifica lo que ya existe.
 */
class DemoDataSeeder extends Seeder
{
    private const TEACHERS = 38;

    /** Nombre, código, color, horas en primaria y horas en secundaria. */
    private const SUBJECTS = [
        ['Matemáticas', 'MAT', SubjectColor::Blue, 5, 5],
        ['Lenguaje', 'LEN', SubjectColor::Turquoise, 5, 5],
        ['Ciencias Sociales', 'SOC', SubjectColor::Brown, 4, 4],
        ['Inglés', 'ING', SubjectColor::Navy, 3, 3],
        ['Ciencias Naturales', 'NAT', SubjectColor::Teal, 4, null],
        ['Educación Física', 'EDF', SubjectColor::Graphite, 2, null],
        ['Física', 'FIS', SubjectColor::Graphite, null, 3],
        ['Química', 'QUI', SubjectColor::Teal, null, 3],
    ];

    /** Lo que dicta Luis Rocha en el diseño del docente. */
    private const ROCHA = ['MAT 3A', 'MAT 3B', 'FIS 3A', 'FIS 4A'];

    /** Seis materias en 24 cursos, menos las cuatro de Luis Rocha. */
    private const SLOTS = 140;

    /** Estudiantes que nombran los diseños: nivel, grado, paralelo y si recibieron sus credenciales. */
    private const STUDENTS = [
        ['Bruno Choque', Level::Secondary, 3, 'A', true],
        ['Diego Vargas', Level::Secondary, 3, 'A', true],
        ['Sofía Ramos', Level::Secondary, 5, 'B', true],
        ['Mateo Cruz', Level::Primary, 2, 'A', true],
        ['Tomás Arce', Level::Primary, 1, 'A', false],
        ['Lucía Torrez', Level::Secondary, 6, 'A', true],
        ['Joaquín Paz', Level::Primary, 4, 'B', false],
        ['Valeria Huanca', Level::Secondary, 1, 'A', true],
    ];

    private const NEWS = [
        ['2027-02-01', 'Estrenamos nuestra plataforma educativa', 'Estudiantes y docentes ya pueden revisar notas, tareas y horarios desde el celular.'],
        ['2027-03-23', 'Acto por el Día del Mar', 'La banda y la escolta encabezaron el acto cívico en el patio del colegio.'],
        ['2027-04-05', 'Campeonato interno de fútsal', 'Los cursos de secundaria se enfrentan en la cancha polifuncional durante todo el mes.'],
    ];

    private const FIRST_NAMES = [
        'Adriana', 'Alejandro', 'Andrea', 'Ariel', 'Belén', 'Camila', 'Carlos', 'Carla', 'Cristian', 'Daniela',
        'David', 'Elena', 'Emilio', 'Erika', 'Fabiola', 'Fernando', 'Gabriel', 'Gabriela', 'Hugo', 'Isabel',
        'Iván', 'Javier', 'Jimena', 'José', 'Karen', 'Laura', 'Leonel', 'Lizeth', 'Marco', 'María',
        'Martín', 'Micaela', 'Natalia', 'Nicolás', 'Óscar', 'Paola', 'Ramiro', 'Rodrigo', 'Samuel', 'Ximena',
    ];

    private const SURNAMES = [
        'Aguilar', 'Alarcón', 'Apaza', 'Arias', 'Blanco', 'Calle', 'Castro', 'Chambi', 'Condori', 'Copa',
        'Díaz', 'Escobar', 'Fernández', 'Flores', 'Gutiérrez', 'Herrera', 'Limachi', 'López', 'Machaca', 'Mamani',
        'Medina', 'Mendoza', 'Morales', 'Nina', 'Ortiz', 'Pinto', 'Poma', 'Quisbert', 'Rojas', 'Salazar',
        'Soliz', 'Tarqui', 'Ticona', 'Vega', 'Villca', 'Yujra', 'Zeballos',
    ];

    private int $person = 0;

    private string $password;

    /** @var array<string, true> */
    private array $usernames;

    public function run(): void
    {
        // Se niega a correr fuera de local o de la demo antes de crear nada.
        $this->call([DemoUserSeeder::class, SchoolYear2027Seeder::class, SchoolProfileSeeder::class]);

        // Una sola vez: cifrar 680 contraseñas por separado tardaría varios minutos.
        $this->password = Hash::make((string) config('school.demo_password'));

        DB::transaction(function () {
            $this->usernames = array_fill_keys(User::withTrashed()->pluck('username')->all(), true);

            $courses = $this->courses(SchoolYear::activeOrFail());
            $this->assignTeachers($courses);
            $this->enrollStudents($courses);
            $this->news();
        });
    }

    /**
     * Las tres noticias del diseño de la landing.
     */
    private function news(): void
    {
        $author = User::query()->where('username', 'secretaria')->sole();

        foreach (self::NEWS as [$date, $title, $excerpt]) {
            NewsPost::withTrashed()->firstOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'excerpt' => $excerpt,
                'body' => $excerpt,
                'published_at' => $date,
                'is_published' => true,
                'author_id' => $author->id,
            ]);
        }
    }

    /**
     * @return array<string, Course>
     */
    private function courses(SchoolYear $year): array
    {
        $courses = [];

        foreach (GradeLevel::query()->orderBy('position')->get() as $grade) {
            foreach (['A', 'B'] as $parallel) {
                $courses[$this->key($grade->level, $grade->number, $parallel)] = $year->courses()->firstOrCreate(
                    ['grade_level_id' => $grade->id, 'parallel' => $parallel],
                    ['capacity' => 30],
                )->setRelation('gradeLevel', $grade);
            }
        }

        return $courses;
    }

    /**
     * @param  array<string, Course>  $courses
     */
    private function assignTeachers(array $courses): void
    {
        $rocha = User::query()->where('username', 'luis.rocha')->sole()->teacher;
        $others = Teacher::assignable()->whereKeyNot($rocha?->id)->get()->all();

        while (count($others) < self::TEACHERS - 1) {
            $others[] = $this->teacher();
        }

        $slot = 0;

        foreach (self::SUBJECTS as [$name, $code, $color, $primaryHours, $secondaryHours]) {
            $subject = Subject::query()->where('code', $code)->orWhere('name', $name)->first()
                ?? Subject::create(['name' => $name, 'code' => $code, 'color' => $color]);

            foreach ($courses as $course) {
                $secondary = $course->gradeLevel->level === Level::Secondary;
                $hours = $secondary ? $secondaryHours : $primaryHours;

                if ($hours === null) {
                    continue;
                }

                $isRocha = $secondary && in_array("{$code} {$course->gradeLevel->number}{$course->parallel}", self::ROCHA, true);
                // Reparte en bloques seguidos: cada docente lleva una materia en unos cuatro cursos.
                $teacher = $others[min(count($others) - 1, intdiv($slot * count($others), self::SLOTS))];
                $slot += $isRocha ? 0 : 1;

                $course->courseSubjects()->firstOrCreate(
                    ['subject_id' => $subject->id],
                    ['teacher_id' => $isRocha ? $rocha?->id : $teacher->id, 'weekly_hours' => $hours],
                );
            }
        }
    }

    /**
     * @param  array<string, Course>  $courses
     */
    private function enrollStudents(array $courses): void
    {
        $registeredBy = User::query()->where('username', 'secretaria')->sole()->id;
        $this->enroll(
            User::query()->where('username', 'ana.quispe')->sole()->student,
            $courses[$this->key(Level::Secondary, 3, 'A')],
            $registeredBy,
            true,
            20,
        );

        $named = array_filter(self::STUDENTS, fn (array $student) => ! isset($this->usernames[$this->baseUsername($student[0])]));
        $reserved = array_count_values(array_map(fn (array $student) => $this->key($student[1], $student[2], $student[3]), $named));

        foreach (array_keys($courses) as $position => $key) {
            $course = $courses[$key];
            $missing = $this->size($key, $position) - ($reserved[$key] ?? 0) - $course->activeEnrollments()->count();

            for ($i = 0; $i < $missing; $i++) {
                $delivered = $i % 3 !== 0;
                $this->enroll($this->student($course, $delivered), $course, $registeredBy, $delivered, 1 + $i % 15);
            }
        }

        // Al final y con fecha de hoy, para que el panel los muestre como en el diseño.
        foreach ($named as [$name, $level, $number, $parallel, $delivered]) {
            $course = $courses[$this->key($level, $number, $parallel)];
            $this->enroll($this->student($course, $delivered, $name), $course, $registeredBy, $delivered, 0);
        }
    }

    /**
     * Tamaños de los diseños para 3.º y 4.º de secundaria; el resto suma 642 en total.
     */
    private function size(string $key, int $position): int
    {
        return match ($key) {
            'secondary 3A' => 28,
            'secondary 3B' => 27,
            'secondary 4A' => 29,
            default => $position < 12 ? 27 : 26,
        };
    }

    private function enroll(?Student $student, Course $course, int $registeredBy, bool $delivered, int $daysAgo): void
    {
        if ($student === null || $student->enrollments()->where('school_year_id', $course->school_year_id)->exists()) {
            return;
        }

        $date = today()->subDays($daysAgo);

        Enrollment::forceCreate([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'school_year_id' => $course->school_year_id,
            'enrolled_on' => $date,
            'credentials_delivered_at' => $delivered ? $date : null,
            'created_by' => $registeredBy,
        ]);
    }

    private function student(Course $course, bool $hasLoggedIn, ?string $name = null): Student
    {
        $user = $this->account(Role::Student, ! $hasLoggedIn, $name);
        $age = 5 + $course->gradeLevel->position;

        return $user->student()->create([
            'birth_date' => today()->subYears($age)->subDays(($user->id * 37) % 365),
        ]);
    }

    private function teacher(): Teacher
    {
        return $this->account(Role::Teacher, true)->teacher()->create();
    }

    private function account(Role $role, bool $mustChangePassword, ?string $name = null): User
    {
        $name ??= $this->nextName();
        $user = User::forceCreate([
            'name' => $name,
            'username' => $this->uniqueUsername($name),
            'password' => $this->password,
            'must_change_password' => $mustChangePassword,
        ]);
        DB::table('model_has_roles')->insert([
            'role_id' => RoleModel::findByName($role->value)->getKey(),
            'model_type' => $user->getMorphClass(),
            'model_id' => $user->id,
        ]);

        return $user;
    }

    /**
     * Nombres combinados en orden fijo: siempre salen los mismos.
     */
    private function nextName(): string
    {
        $n = $this->person++;
        $surnames = count(self::SURNAMES);

        return implode(' ', [
            self::FIRST_NAMES[($n * 7) % count(self::FIRST_NAMES)],
            self::SURNAMES[($n * 11) % $surnames],
            self::SURNAMES[($n * 5 + intdiv($n, $surnames) + 3) % $surnames],
        ]);
    }

    private function uniqueUsername(string $name): string
    {
        $base = $this->baseUsername($name);
        $username = $base;

        for ($suffix = 2; isset($this->usernames[$username]); $suffix++) {
            $username = $base.$suffix;
        }

        $this->usernames[$username] = true;

        return $username;
    }

    private function baseUsername(string $name): string
    {
        return implode('.', array_slice(explode(' ', Str::lower(Str::ascii($name))), 0, 2));
    }

    private function key(Level $level, int $number, string $parallel): string
    {
        return "{$level->value} {$number}{$parallel}";
    }
}
