<?php

namespace App\Http\Requests\Admin;

use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\SchoolYear;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Inscribir y modificar una inscripción. El cupo lo comprueba EnrollmentService.
 */
class EnrollmentRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $enrollment = $this->route('enrollment');
        $yearId = $enrollment instanceof Enrollment ? $enrollment->school_year_id : SchoolYear::activeOrFail()->id;

        return [
            'course_id' => ['required', 'integer', Rule::exists(Course::class, 'id')->where('school_year_id', $yearId)],
            ...($enrollment ? ['status' => ['required', Rule::enum(EnrollmentStatus::class)]] : []),
        ];
    }
}
