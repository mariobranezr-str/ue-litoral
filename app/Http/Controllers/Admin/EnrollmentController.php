<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EnrollmentRequest;
use App\Models\Enrollment;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\User;
use App\Services\CourseService;
use App\Services\EnrollmentService;
use App\Support\Format;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class EnrollmentController extends Controller
{
    public function index(Request $request, CourseService $courses): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'course' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::enum(EnrollmentStatus::class)],
            'credentials' => ['nullable', 'in:delivered,pending'],
        ]);
        $year = SchoolYear::activeOrFail();

        $enrollments = Enrollment::query()
            ->with(['student.user', 'course.gradeLevel'])
            ->where('school_year_id', $year->id)
            ->when($filters['search'] ?? null, fn (Builder $query, string $search) => $query
                ->whereHas('student.user', fn (Builder $query) => User::search($query, $search)))
            ->when($filters['course'] ?? null, fn (Builder $query, int|string $course) => $query->where('course_id', $course))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['credentials'] ?? null, fn (Builder $query, string $credentials) => $credentials === 'delivered'
                ? $query->whereNotNull('credentials_delivered_at')
                : $query->whereNull('credentials_delivered_at'))
            ->orderByDesc('enrolled_on')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Enrollment $enrollment) => self::summary($enrollment));

        return Inertia::render('admin/enrollments', [
            'year' => $year->name,
            'enrollments' => $enrollments,
            'courses' => $courses->options($year),
            'unenrolled' => Student::unenrolled()->count(),
            'filters' => [
                'search' => $filters['search'] ?? '',
                'course' => (string) ($filters['course'] ?? ''),
                'status' => $filters['status'] ?? '',
                'credentials' => $filters['credentials'] ?? '',
            ],
        ]);
    }

    public function store(EnrollmentRequest $request, Student $student, EnrollmentService $enrollments): RedirectResponse
    {
        $enrollments->enroll($student, $request->integer('course_id'), $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.enrollments.created')]);

        return to_route('admin.users.edit', $student->user_id);
    }

    public function update(EnrollmentRequest $request, Enrollment $enrollment, EnrollmentService $enrollments): RedirectResponse
    {
        $enrollments->update(
            $enrollment,
            $request->integer('course_id'),
            EnrollmentStatus::from($request->validated('status')),
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.enrollments.updated')]);

        return to_route('admin.users.edit', $enrollment->student->user_id);
    }

    /**
     * Marca si la familia ya recibió el usuario y la contraseña inicial.
     */
    public function updateCredentials(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $request->validate(['delivered' => ['required', 'boolean']]);

        $enrollment->update(['credentials_delivered_at' => $request->boolean('delivered') ? now() : null]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.enrollments.credentials_updated')]);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    public static function summary(Enrollment $enrollment): array
    {
        return [
            'id' => $enrollment->id,
            'user_id' => $enrollment->student->user_id,
            'name' => $enrollment->student->user->name,
            'course' => $enrollment->course->shortName(),
            'enrolled_on' => Format::date($enrollment->enrolled_on),
            'status' => $enrollment->status,
            'credentials_delivered' => $enrollment->credentials_delivered_at !== null,
        ];
    }
}
