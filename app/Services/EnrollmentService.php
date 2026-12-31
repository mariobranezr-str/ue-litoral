<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentService
{
    public function enroll(Student $student, int $courseId, User $registeredBy): Enrollment
    {
        return DB::transaction(function () use ($student, $courseId, $registeredBy) {
            $course = $this->courseWithRoom($courseId);

            if ($student->enrollments()->where('school_year_id', $course->school_year_id)->exists()) {
                throw ValidationException::withMessages(['course_id' => __('ui.enrollments.already')]);
            }

            return Enrollment::forceCreate([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'school_year_id' => $course->school_year_id,
                'enrolled_on' => today(),
                'created_by' => $registeredBy->id,
            ]);
        });
    }

    /**
     * Cambia de curso, retira o vuelve a activar. Solo ocupa cupo quien queda activo.
     */
    public function update(Enrollment $enrollment, int $courseId, EnrollmentStatus $status): void
    {
        DB::transaction(function () use ($enrollment, $courseId, $status) {
            if ($status === EnrollmentStatus::Active) {
                $this->courseWithRoom($courseId, $enrollment);
            }

            $enrollment->update(['course_id' => $courseId, 'status' => $status]);
        });
    }

    /**
     * Bloquea el curso mientras cuenta, para que dos inscripciones a la vez no pasen del cupo.
     */
    private function courseWithRoom(int $courseId, ?Enrollment $except = null): Course
    {
        $course = Course::query()->lockForUpdate()->findOrFail($courseId);
        $taken = $course->activeEnrollments()->whereKeyNot($except?->id)->count();

        if ($course->capacity !== null && $taken >= $course->capacity) {
            throw ValidationException::withMessages([
                'course_id' => __('ui.enrollments.full', ['course' => $course->shortName(), 'capacity' => $course->capacity]),
            ]);
        }

        return $course;
    }
}
