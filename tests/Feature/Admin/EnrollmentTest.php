<?php

namespace Tests\Feature\Admin;

use App\Enums\EnrollmentStatus;
use App\Enums\Role;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Services\EnrollmentService;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SchoolYear2027Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    private User $secretary;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, SchoolYear2027Seeder::class]);
        $this->secretary = User::factory()->withRole(Role::Administrator)->withTwoFactor()->create();
        $this->actingAs($this->secretary);
    }

    private function enroll(Course $course, ?Student $student = null): Enrollment
    {
        return app(EnrollmentService::class)->enroll($student ?? Student::factory()->create(), $course->id, $this->secretary)->refresh();
    }

    public function test_a_student_is_registered_and_enrolled_in_one_step(): void
    {
        $course = Course::factory()->create();
        $data = ['role' => 'student', 'name' => 'Ana Quispe', 'username' => 'ana.quispe', 'course_id' => $course->id];

        $this->post(route('admin.users.store'), $data)->assertSessionHasNoErrors();

        $enrollment = Enrollment::query()->sole();
        $this->assertSame('ana.quispe', $enrollment->student->user->username);
        $this->assertSame($this->secretary->id, $enrollment->created_by);
        $this->assertSame(EnrollmentStatus::Active, $enrollment->status);
        $this->assertNull($enrollment->credentials_delivered_at);
    }

    public function test_a_full_course_rejects_the_enrollment_and_the_account(): void
    {
        $course = Course::factory()->create(['capacity' => 1]);
        $this->enroll($course);
        $users = User::count();

        $this->post(route('admin.users.store'), ['role' => 'student', 'name' => 'Ana', 'username' => 'ana', 'course_id' => $course->id])
            ->assertSessionHasErrors('course_id');

        $this->assertSame($users, User::count());
        $this->assertSame(1, Enrollment::count());
    }

    public function test_a_student_has_one_enrollment_per_year(): void
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create();

        $this->post(route('admin.enrollments.store', $student), ['course_id' => $course->id])->assertSessionHasNoErrors();
        $this->post(route('admin.enrollments.store', $student), ['course_id' => Course::factory()->create(['parallel' => 'B'])->id])
            ->assertSessionHasErrors('course_id');
        $this->post(route('admin.enrollments.store', Student::factory()->create()), ['course_id' => 0])->assertSessionHasErrors('course_id');

        $this->assertSame($course->id, Enrollment::query()->sole()->course_id);
    }

    public function test_leaving_frees_the_place_and_returning_needs_one(): void
    {
        $course = Course::factory()->create(['capacity' => 1]);
        $enrollment = $this->enroll($course);
        $update = fn (string $status) => $this->put(route('admin.enrollments.update', $enrollment), ['course_id' => $course->id, 'status' => $status]);

        // Guardar sin cambios no choca con su propio cupo.
        $update('active')->assertSessionHasNoErrors();
        $update('withdrawn')->assertSessionHasNoErrors();
        $this->enroll($course);
        $update('active')->assertSessionHasErrors('course_id');
        $update('expelled')->assertSessionHasErrors('status');

        $this->assertSame(EnrollmentStatus::Withdrawn, $enrollment->refresh()->status);
    }

    public function test_changing_course_respects_its_capacity(): void
    {
        $enrollment = $this->enroll(Course::factory()->create());
        $full = Course::factory()->create(['parallel' => 'B', 'capacity' => 1]);
        $this->enroll($full);
        $open = Course::factory()->create(['parallel' => 'C', 'capacity' => null]);

        $this->put(route('admin.enrollments.update', $enrollment), ['course_id' => $full->id, 'status' => 'active'])->assertSessionHasErrors('course_id');
        $this->put(route('admin.enrollments.update', $enrollment), ['course_id' => $open->id, 'status' => 'active'])->assertSessionHasNoErrors();
        $this->assertSame($open->id, $enrollment->refresh()->course_id);
    }

    public function test_credentials_are_marked_and_a_new_password_is_pending_again(): void
    {
        $enrollment = $this->enroll(Course::factory()->create());

        $this->put(route('admin.enrollments.credentials', $enrollment), ['delivered' => true])->assertRedirect();
        $this->assertNotNull($enrollment->refresh()->credentials_delivered_at);

        $this->post(route('admin.users.password', $enrollment->student->user))->assertRedirect();
        $this->assertNull($enrollment->refresh()->credentials_delivered_at);
    }

    public function test_a_course_with_enrollments_is_protected(): void
    {
        $course = Course::factory()->create(['capacity' => 30]);
        $this->enroll($course);
        $enrollment = $this->enroll($course);
        $data = ['grade_level_id' => $course->grade_level_id, 'parallel' => 'A'];

        $this->put(route('admin.courses.update', $course), [...$data, 'capacity' => 1])->assertSessionHasErrors('capacity');
        $this->put(route('admin.courses.update', $course), [...$data, 'capacity' => 2])->assertSessionHasNoErrors();

        $enrollment->update(['status' => EnrollmentStatus::Withdrawn]);
        $this->delete(route('admin.courses.destroy', $course))->assertRedirect(route('admin.courses.edit', $course));
        $this->assertModelExists($course);
    }

    public function test_only_the_administration_manages_enrollments(): void
    {
        $enrollment = $this->enroll(Course::factory()->create());
        $student = Student::factory()->create();

        foreach ([Role::Teacher, Role::Student] as $role) {
            $this->actingAs(User::factory()->withRole($role)->create());
            $this->get(route('admin.enrollments.index'))->assertForbidden();
            $this->post(route('admin.enrollments.store', $student), ['course_id' => $enrollment->course_id])->assertForbidden();
            $this->put(route('admin.enrollments.update', $enrollment))->assertForbidden();
            $this->put(route('admin.enrollments.credentials', $enrollment), ['delivered' => true])->assertForbidden();
        }

        $this->assertNull($enrollment->refresh()->credentials_delivered_at);
    }

    public function test_the_list_filters_and_reports_who_has_no_course(): void
    {
        $a = Course::factory()->create();
        $b = Course::factory()->create(['parallel' => 'B']);
        $jose = Student::factory()->for(User::factory()->withRole(Role::Student)->state(['name' => 'José Poma']))->create();
        $this->enroll($a, $jose)->update(['credentials_delivered_at' => now()]);
        $this->enroll($b)->update(['status' => EnrollmentStatus::Withdrawn]);
        $pending = Student::factory()->create();
        Student::factory()->for(User::factory()->withRole(Role::Student)->inactive())->create();

        $total = function (array $filters = []): int {
            $count = 0;
            $this->get(route('admin.enrollments.index', $filters))->assertOk()
                ->assertInertia(function (Assert $page) use (&$count) {
                    $page->where('unenrolled', 1);
                    $count = $page->toArray()['props']['enrollments']['total'];
                });

            return $count;
        };

        $this->assertSame(2, $total());
        $this->assertSame(1, $total(['search' => 'jose poma']));
        $this->assertSame(1, $total(['course' => (string) $b->id]));
        $this->assertSame(1, $total(['status' => 'withdrawn']));
        $this->assertSame(1, $total(['credentials' => 'delivered']));
        $this->assertSame(0, $total(['credentials' => 'delivered', 'status' => 'withdrawn']));

        $this->get(route('admin.users.index', ['status' => 'unenrolled']))->assertInertia(fn (Assert $page) => $page
            ->where('users.total', 1)
            ->where('users.data.0.id', $pending->user_id));
    }

    public function test_course_lists_sort_accented_names_alphabetically(): void
    {
        $course = Course::factory()->create();
        foreach (['Zulma', 'Óscar', 'Ana', 'Nicolás'] as $name) {
            $this->enroll($course, Student::factory()->for(User::factory()->withRole(Role::Student)->state(['name' => $name]))->create());
        }

        $this->get(route('admin.courses.edit', $course))->assertInertia(fn (Assert $page) => $this->assertSame(
            ['Ana', 'Nicolás', 'Óscar', 'Zulma'],
            array_column($page->toArray()['props']['students'], 'name'),
        ));
    }

    public function test_panels_show_real_figures(): void
    {
        $course = Course::factory()->create();
        $teacher = Teacher::factory()->create();
        foreach (Subject::factory(2)->create() as $subject) {
            $course->courseSubjects()->create(['subject_id' => $subject->id, 'teacher_id' => $teacher->id, 'weekly_hours' => 4]);
        }
        $enrollment = $this->enroll($course);
        $gone = $this->enroll($course);
        $gone->update(['status' => EnrollmentStatus::Transferred]);

        $this->get(route('admin.dashboard'))->assertInertia(fn (Assert $page) => $page
            ->where('students', 1)
            ->where('teachers', 1)
            ->has('enrollments', 2)
            ->where('enrollments.1.name', $enrollment->student->user->name));

        // Dos materias con el mismo curso: cada estudiante cuenta una vez.
        $this->actingAs($teacher->user)->get(route('teacher.dashboard'))->assertInertia(fn (Assert $page) => $page
            ->where('students', 1)
            ->where('courses.0.students', 1));

        $this->actingAs($enrollment->student->user)->get(route('student.dashboard'))->assertInertia(fn (Assert $page) => $page
            ->where('course.parallel', 'A')
            ->has('subjects', 2)
            ->where('subjects.0.teacher', $teacher->user->name));
        $this->actingAs($gone->student->user)->get(route('student.dashboard'))->assertInertia(fn (Assert $page) => $page
            ->where('course', null)
            ->has('subjects', 0));
    }
}
