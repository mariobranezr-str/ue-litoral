<?php

namespace App\Http\Controllers\Student;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\CourseSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $enrollment = $request->user()->student?->currentEnrollment();
        $course = $enrollment?->status === EnrollmentStatus::Active ? $enrollment->course : null;

        return Inertia::render('student/dashboard', [
            'course' => $course === null ? null : [
                'grade' => $course->gradeLevel->name,
                'parallel' => $course->parallel,
            ],
            'subjects' => $course?->courseSubjects()->with(['subject', 'teacher.user'])->get()
                ->map(fn (CourseSubject $item) => [
                    'id' => $item->id,
                    'name' => $item->subject->name,
                    'color' => $item->subject->color,
                    'teacher' => $item->teacher?->user->name,
                ])
                ->sortBy(fn (array $item) => Str::lower(Str::ascii($item['name'])))
                ->values() ?? [],
        ]);
    }
}
