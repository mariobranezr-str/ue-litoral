<?php

namespace App\Http\Controllers\Teacher;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\CourseSubject;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $assignments = $request->user()->teacher?->currentAssignments() ?? collect();
        $students = Enrollment::query()
            ->where('status', EnrollmentStatus::Active)
            ->whereIn('course_id', $assignments->pluck('course_id'))
            ->pluck('course_id')
            ->countBy();

        return Inertia::render('teacher/dashboard', [
            // Un estudiante con dos materias del mismo docente cuenta una vez.
            'students' => $students->sum(),
            'courses' => $assignments->map(fn (CourseSubject $item) => [
                'id' => $item->id,
                'subject' => $item->subject->name,
                'color' => $item->subject->color,
                'course' => $item->course->shortName(),
                'students' => $students->get($item->course_id, 0),
                'weekly_hours' => $item->weekly_hours,
            ]),
        ]);
    }
}
