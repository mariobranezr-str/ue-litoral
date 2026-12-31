<?php

namespace Tests\Feature\Database;

use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\CourseSubject;
use App\Models\Enrollment;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_builds_the_school_of_the_brief_once(): void
    {
        config(['school.demo_password' => 'clave-de-ejemplo']);

        foreach (range(1, 2) as $run) {
            $this->seed(DemoDataSeeder::class);

            $this->assertSame(642, Enrollment::query()->where('status', EnrollmentStatus::Active)->count(), "Corrida {$run}");
            $this->assertSame([642, 38, 24], [Student::count(), Teacher::count(), Course::count()]);
        }

        $this->assertSame(0, CourseSubject::query()->whereNull('teacher_id')->count());
        $this->assertSame(38, Teacher::query()->whereHas('courseSubjects')->count());
        $this->assertSame('3.º Sec. A', User::where('username', 'ana.quispe')->sole()->student?->currentEnrollment()?->course->shortName());
        $this->assertSame(
            ['3.º Sec. A Física', '3.º Sec. A Matemáticas', '3.º Sec. B Matemáticas', '4.º Sec. A Física'],
            User::where('username', 'luis.rocha')->sole()->teacher?->currentAssignments()
                ->map(fn (CourseSubject $item) => "{$item->course->shortName()} {$item->subject->name}")->all(),
        );
    }

    public function test_it_creates_nothing_in_production(): void
    {
        config(['school.demo_password' => 'clave-de-ejemplo']);
        $this->app['env'] = 'production';

        try {
            $this->app->make(DemoDataSeeder::class)->setContainer($this->app)->run();
            $this->fail('Debió negarse.');
        } catch (RuntimeException) {
            $this->assertSame([0, 0], [User::count(), SchoolYear::count()]);
        }
    }
}
