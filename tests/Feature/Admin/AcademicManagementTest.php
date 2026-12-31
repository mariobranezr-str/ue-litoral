<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\Course;
use App\Models\CourseSubject;
use App\Models\GradeLevel;
use App\Models\SchoolYear;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SchoolYear2027Seeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AcademicManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, SchoolYear2027Seeder::class]);
        $this->actingAsRole(Role::Administrator);
    }

    private function actingAsRole(Role $role): void
    {
        $this->actingAs(User::factory()->withRole($role)->withTwoFactor()->create());
    }

    private function grade(int $number = 3): int
    {
        return GradeLevel::query()->where('level', 'secondary')->where('number', $number)->sole()->id;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function dates(array $data = []): array
    {
        return [
            'starts_on' => '2027-02-08', 'ends_on' => '2027-12-03',
            'term_1_starts_on' => '2027-02-08', 'term_1_ends_on' => '2027-05-07',
            'term_2_starts_on' => '2027-05-10', 'term_2_ends_on' => '2027-08-20',
            'term_3_starts_on' => '2027-08-23', 'term_3_ends_on' => '2027-12-03',
            ...$data,
        ];
    }

    public function test_the_seeder_prepares_2027_and_respects_later_changes(): void
    {
        $year = SchoolYear::activeOrFail();
        $this->assertSame('2027', $year->name);
        $this->assertSame(3, $year->terms()->count());
        $this->assertSame(12, GradeLevel::count());
        $this->assertSame([0.0, 100.0, 51.0, 0], array_values($year->gradingScale->only(['min_score', 'max_score', 'passing_score', 'decimals'])));

        $year->update(['starts_on' => '2027-02-08']);
        $this->seed(SchoolYear2027Seeder::class);

        $this->assertSame('2027-02-08', $year->refresh()->starts_on->toDateString());
        $this->assertSame(1, SchoolYear::count());
        $this->assertSame(12, GradeLevel::count());
    }

    public function test_the_database_allows_a_single_active_year(): void
    {
        $year = SchoolYear::activeOrFail();

        $this->expectException(UniqueConstraintViolationException::class);
        $year->replicate()->fill(['name' => '2028'])->save();
    }

    public function test_only_the_administration_reaches_academic_management(): void
    {
        $course = Course::factory()->create();
        $subject = Subject::factory()->create();

        foreach ([Role::Teacher, Role::Student] as $role) {
            $this->actingAsRole($role);

            foreach (['courses.index', 'courses.create', 'subjects.index', 'school-year.edit'] as $route) {
                $this->get(route("admin.{$route}"))->assertForbidden();
            }
            $this->post(route('admin.courses.store'))->assertForbidden();
            $this->put(route('admin.courses.subjects', $course))->assertForbidden();
            $this->delete(route('admin.courses.destroy', $course))->assertForbidden();
            $this->put(route('admin.subjects.update', $subject))->assertForbidden();
            $this->put(route('admin.school-year.update'), $this->dates())->assertForbidden();
        }

        foreach ([Role::Superadmin, Role::Administrator] as $role) {
            $this->actingAsRole($role);

            foreach (['courses.index', 'courses.create', 'subjects.index', 'school-year.edit'] as $route) {
                $this->get(route("admin.{$route}"))->assertOk();
            }
        }
    }

    public function test_school_year_dates_can_be_corrected(): void
    {
        $this->put(route('admin.school-year.update'), $this->dates())->assertSessionHasNoErrors();

        $year = SchoolYear::activeOrFail();
        $this->assertSame('2027-12-03', $year->ends_on->toDateString());
        $this->assertSame('2027-05-10', $year->terms[1]?->starts_on->toDateString());

        $this->travelTo('2027-05-10 08:00');
        $this->assertSame('Segundo trimestre', $year->currentTerm()?->name);
        $this->travelTo('2027-05-08 08:00');
        $this->assertNull($year->currentTerm());
    }

    public function test_terms_cannot_overlap_or_leave_the_year(): void
    {
        foreach ([
            'term_1_starts_on' => '2027-02-01',
            'term_2_starts_on' => '2027-05-07',
            'term_3_ends_on' => '2027-12-04',
            'ends_on' => '2027-01-01',
        ] as $field => $date) {
            $this->put(route('admin.school-year.update'), $this->dates([$field => $date]))->assertSessionHasErrors($field);
        }

        $this->assertSame('2027-02-01', SchoolYear::activeOrFail()->starts_on->toDateString());
    }

    public function test_only_the_superadmin_changes_the_grading_scale(): void
    {
        $scale = ['min_score' => 1, 'max_score' => 7, 'passing_score' => 4, 'decimals' => 1, 'rounding' => 'down'];

        $this->put(route('admin.school-year.grading-scale'), $scale)->assertForbidden();
        $this->get(route('admin.school-year.edit'))
            ->assertInertia(fn (Assert $page) => $page->where('canUpdateScale', false));

        $this->actingAsRole(Role::Superadmin);
        $this->put(route('admin.school-year.grading-scale'), [...$scale, 'passing_score' => 8])->assertSessionHasErrors('passing_score');
        $this->put(route('admin.school-year.grading-scale'), $scale)->assertSessionHasNoErrors();
        $this->assertSame(4.0, SchoolYear::activeOrFail()->gradingScale->passing_score);
    }

    public function test_subjects_are_created_edited_and_deactivated(): void
    {
        $this->post(route('admin.subjects.store'), ['name' => 'Matemáticas', 'code' => 'mat', 'color' => 'blue'])->assertSessionHasNoErrors();
        $subject = Subject::query()->sole();
        $this->assertSame('MAT', $subject->code);
        $this->assertTrue($subject->refresh()->is_active);

        $this->post(route('admin.subjects.store'), ['name' => 'Matemáticas', 'code' => 'MAT', 'color' => 'pink'])
            ->assertSessionHasErrors(['name', 'code', 'color']);
        $this->post(route('admin.subjects.store'), ['name' => 'Física', 'code' => 'FÍS', 'color' => 'blue'])
            ->assertSessionHasErrors('code');

        $this->put(route('admin.subjects.update', $subject), ['name' => 'Matemáticas', 'code' => 'MAT', 'color' => 'teal', 'is_active' => '0'])
            ->assertSessionHasNoErrors();
        $this->assertFalse($subject->refresh()->is_active);
    }

    public function test_a_course_is_unique_per_grade_and_parallel(): void
    {
        $data = ['grade_level_id' => $this->grade(), 'parallel' => 'a', 'capacity' => 30];

        $this->post(route('admin.courses.store'), $data)->assertSessionHasNoErrors();
        $course = Course::query()->sole();
        $this->assertSame('3.º Sec. A', $course->shortName());

        $this->post(route('admin.courses.store'), $data)->assertSessionHasErrors('parallel');
        $this->post(route('admin.courses.store'), [...$data, 'parallel' => 'AB'])->assertSessionHasErrors('parallel');
        $this->post(route('admin.courses.store'), [...$data, 'parallel' => 'B'])->assertSessionHasNoErrors();
        $this->put(route('admin.courses.update', $course), [...$data, 'capacity' => 25])->assertSessionHasNoErrors();
        $this->put(route('admin.courses.update', $course), [...$data, 'parallel' => 'B'])->assertSessionHasErrors('parallel');
        $this->assertSame(25, $course->refresh()->capacity);
    }

    public function test_course_subjects_are_saved_together_and_keep_their_record(): void
    {
        $course = Course::factory()->create();
        [$math, $physics, $music] = Subject::factory(3)->create();
        $teacher = Teacher::factory()->create();
        $save = fn (array $subjects) => $this->put(route('admin.courses.subjects', $course), ['subjects' => $subjects]);

        $save([
            ['subject_id' => $math->id, 'teacher_id' => $teacher->id, 'weekly_hours' => 5],
            ['subject_id' => $physics->id, 'teacher_id' => null, 'weekly_hours' => 3],
        ])->assertSessionHasNoErrors();
        $mathRecord = CourseSubject::query()->where('subject_id', $math->id)->sole()->id;

        $save([
            ['subject_id' => $music->id, 'teacher_id' => null, 'weekly_hours' => 2],
            ['subject_id' => $math->id, 'teacher_id' => null, 'weekly_hours' => 6],
        ])->assertSessionHasNoErrors();

        $math = CourseSubject::query()->findOrFail($mathRecord);
        $this->assertSame([null, 6], [$math->teacher_id, $math->weekly_hours]);
        $this->assertSame(2, $course->courseSubjects()->count());
        $this->assertDatabaseMissing('course_subjects', ['subject_id' => $physics->id]);

        $save([])->assertSessionHasNoErrors();
        $this->assertSame(0, $course->courseSubjects()->count());
    }

    public function test_only_active_subjects_and_teachers_can_be_newly_assigned(): void
    {
        $course = Course::factory()->create();
        $subject = Subject::factory()->create();
        $teacher = Teacher::factory()->create();
        $row = ['subject_id' => $subject->id, 'teacher_id' => $teacher->id, 'weekly_hours' => 4];
        $save = fn (array $row, ?Course $target = null) => $this->put(route('admin.courses.subjects', $target ?? $course), ['subjects' => [$row]]);

        $save([...$row, 'weekly_hours' => 0])->assertSessionHasErrors('subjects.0.weekly_hours');
        $save($row)->assertSessionHasNoErrors();

        $subject->update(['is_active' => false]);
        $teacher->user->forceFill(['is_active' => false])->save();

        // Lo ya asignado se conserva al guardar; en otro curso se rechaza.
        $save([...$row, 'weekly_hours' => 5])->assertSessionHasNoErrors();
        $save($row, Course::factory()->create(['parallel' => 'B']))
            ->assertSessionHasErrors(['subjects.0.subject_id', 'subjects.0.teacher_id']);
    }

    public function test_a_new_course_copies_subjects_and_hours_without_teachers(): void
    {
        $source = Course::factory()->create();
        $teacher = Teacher::factory()->create();
        $inactive = Subject::factory()->create(['is_active' => false]);
        $source->courseSubjects()->create(['subject_id' => Subject::factory()->create()->id, 'teacher_id' => $teacher->id, 'weekly_hours' => 5]);
        $source->courseSubjects()->create(['subject_id' => $inactive->id, 'weekly_hours' => 1]);

        $this->post(route('admin.courses.store'), ['grade_level_id' => $this->grade(), 'parallel' => 'B', 'copy_from' => $source->id])
            ->assertSessionHasNoErrors();

        $copied = Course::query()->where('parallel', 'B')->sole()->courseSubjects()->sole();
        $this->assertSame(5, $copied->weekly_hours);
        $this->assertNull($copied->teacher_id);
    }

    public function test_deleting_a_course_keeps_subjects_and_teachers(): void
    {
        $course = Course::factory()->for(Teacher::factory(), 'homeroomTeacher')->create();
        $course->courseSubjects()->create(['subject_id' => Subject::factory()->create()->id, 'teacher_id' => $course->homeroom_teacher_id, 'weekly_hours' => 5]);

        $this->delete(route('admin.courses.destroy', $course))->assertRedirect(route('admin.courses.index'));

        $this->assertSame([0, 0, 1, 1], [Course::count(), CourseSubject::count(), Subject::count(), Teacher::count()]);
    }

    public function test_assignments_reach_the_panels(): void
    {
        $teacher = Teacher::factory()->create();
        $course = Course::factory()->create();
        $subject = Subject::factory()->create(['name' => 'Física']);
        $course->courseSubjects()->create(['subject_id' => $subject->id, 'teacher_id' => $teacher->id, 'weekly_hours' => 4]);
        $other = Teacher::factory()->create();

        $this->get(route('admin.dashboard'))->assertInertia(fn (Assert $page) => $page->where('courses', 1));
        $this->get(route('admin.courses.index'))->assertInertia(fn (Assert $page) => $page
            ->where('courses.0.name', '3.º Sec. A')
            ->where('courses.0.subjects_count', 1)
            ->where('courses.0.unassigned_count', 0));
        $this->get(route('admin.users.edit', $teacher->user))
            ->assertInertia(fn (Assert $page) => $page->where('assignments.0.subject', 'Física'));

        $this->actingAs($teacher->user)->get(route('teacher.dashboard'))->assertInertia(fn (Assert $page) => $page
            ->has('courses', 1)
            ->where('courses.0.course', '3.º Sec. A'));
        $this->actingAs($other->user)->get(route('teacher.dashboard'))
            ->assertInertia(fn (Assert $page) => $page->has('courses', 0));
    }
}
