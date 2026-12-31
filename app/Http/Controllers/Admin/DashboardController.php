<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\SchoolYear;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $year = SchoolYear::active();
        $enrollments = $year === null ? null : Enrollment::query()->where('school_year_id', $year->id);

        return Inertia::render('admin/dashboard', [
            'term' => $year?->currentTerm()?->name,
            'courses' => $year?->courses()->count(),
            'students' => $enrollments?->clone()->where('status', EnrollmentStatus::Active)->count(),
            'teachers' => Teacher::assignable()->count(),
            'enrollments' => $enrollments?->clone()
                ->with(['student.user', 'course.gradeLevel'])
                ->orderByDesc('enrolled_on')
                ->orderByDesc('id')
                ->limit(5)
                ->get()
                ->map(EnrollmentController::summary(...)) ?? [],
            // El reporte de IA es solo para el director (brief §5 y §9).
            'canSeeRiskReport' => $request->user()->role() === Role::Superadmin,
        ]);
    }
}
