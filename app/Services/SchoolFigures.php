<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\SchoolYear;
use App\Models\Teacher;

/**
 * Las cifras del colegio en la gestión activa. La landing y el panel leen las mismas.
 */
class SchoolFigures
{
    /**
     * @return array{students: int|null, teachers: int, courses: int|null}
     */
    public function for(?SchoolYear $year): array
    {
        return [
            'students' => $year === null ? null : Enrollment::query()
                ->where('school_year_id', $year->id)
                ->where('status', EnrollmentStatus::Active)
                ->count(),
            'teachers' => Teacher::assignable()->count(),
            'courses' => $year?->courses()->count(),
        ];
    }
}
