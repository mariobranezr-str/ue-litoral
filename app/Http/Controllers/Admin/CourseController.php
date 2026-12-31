<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseRequest;
use App\Http\Requests\Admin\CourseSubjectsRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\GradeLevel;
use App\Models\SchoolYear;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\CourseService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    public function index(CourseService $courses): Response
    {
        $year = SchoolYear::activeOrFail();

        return Inertia::render('admin/courses/index', [
            'year' => $year->name,
            'courses' => $courses->forYear($year)->map(fn (Course $course) => [
                'id' => $course->id,
                'name' => $course->shortName(),
                'level' => $course->gradeLevel->level,
                'capacity' => $course->capacity,
                'students_count' => $course->getAttribute('active_enrollments_count'),
                'homeroom_teacher' => $course->homeroomTeacher?->user->name,
                'subjects_count' => $course->getAttribute('course_subjects_count'),
                'unassigned_count' => $course->getAttribute('unassigned_count'),
            ]),
        ]);
    }

    public function create(CourseService $courses): Response
    {
        return Inertia::render('admin/courses/create', [
            ...$this->options(),
            'copyOptions' => $courses->forYear(SchoolYear::activeOrFail())
                ->filter(fn (Course $course) => $course->getAttribute('course_subjects_count') > 0)
                ->map(fn (Course $course) => ['id' => $course->id, 'name' => $course->shortName()])
                ->values(),
        ]);
    }

    public function store(CourseRequest $request, CourseService $courses): RedirectResponse
    {
        $course = $courses->create(SchoolYear::activeOrFail(), $request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.courses.created')]);

        return to_route('admin.courses.edit', $course);
    }

    public function edit(Course $course): Response
    {
        $course->load(['gradeLevel', 'courseSubjects']);
        $current = $course->courseSubjects->keyBy('subject_id');

        return Inertia::render('admin/courses/edit', [
            'students' => $course->activeEnrollments()->with('student.user')->get()
                ->map(fn (Enrollment $enrollment) => [
                    'user_id' => $enrollment->student->user_id,
                    'name' => $enrollment->student->user->name,
                ])
                ->sortBy(fn (array $item) => Str::lower(Str::ascii($item['name'])))
                ->values(),
            'canDelete' => $course->enrollments()->doesntExist(),
            ...$this->options([$course->homeroom_teacher_id, ...$current->pluck('teacher_id')]),
            'course' => [
                ...$course->only(['id', 'grade_level_id', 'parallel', 'capacity', 'homeroom_teacher_id']),
                'name' => $course->shortName(),
            ],
            'subjects' => Subject::query()
                ->where(fn (Builder $query) => $query->where('is_active', true)->orWhereIn('id', $current->keys()))
                ->orderBy('name')
                ->get()
                ->map(fn (Subject $subject) => [
                    ...$subject->only(['id', 'name', 'color', 'is_active']),
                    'included' => $current->has($subject->id),
                    'teacher_id' => $current->get($subject->id)?->teacher_id,
                    'weekly_hours' => $current->get($subject->id)?->weekly_hours,
                ]),
        ]);
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $course->update(Arr::except($request->validated(), 'copy_from'));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.courses.updated')]);

        return to_route('admin.courses.edit', $course);
    }

    public function updateSubjects(CourseSubjectsRequest $request, Course $course, CourseService $courses): RedirectResponse
    {
        $courses->syncSubjects($course, $request->validated('subjects'));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.courses.subjects_updated')]);

        return to_route('admin.courses.edit', $course);
    }

    public function destroy(Course $course): RedirectResponse
    {
        // Con estudiantes inscritos, aunque se hayan retirado, el curso es parte del registro.
        if ($course->enrollments()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => __('ui.courses.has_enrollments')]);

            return to_route('admin.courses.edit', $course);
        }

        $course->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.courses.deleted')]);

        return to_route('admin.courses.index');
    }

    /**
     * @param  array<int|null>  $currentTeachers
     * @return array<string, mixed>
     */
    private function options(array $currentTeachers = []): array
    {
        return [
            'gradeLevels' => GradeLevel::query()->orderBy('position')->get(['id', 'name', 'level']),
            'teachers' => Teacher::assignable($currentTeachers)
                ->with('user')
                ->get()
                ->map(fn (Teacher $teacher) => [
                    'id' => $teacher->id,
                    'name' => $teacher->user->name,
                    'is_active' => $teacher->user->is_active,
                ])
                ->sortBy(fn (array $item) => Str::lower(Str::ascii($item['name'])))
                ->values(),
        ];
    }
}
