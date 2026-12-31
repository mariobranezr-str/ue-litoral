<?php

namespace App\Http\Requests\Admin;

use App\Models\Course;
use App\Models\GradeLevel;
use App\Models\SchoolYear;
use App\Models\Teacher;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('parallel'))) {
            $this->merge(['parallel' => Str::upper(trim($this->input('parallel')))]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $course = $this->route('course');
        $course = $course instanceof Course ? $course : null;
        $yearId = $course->school_year_id ?? SchoolYear::activeOrFail()->id;

        return [
            'grade_level_id' => ['required', 'integer', Rule::exists(GradeLevel::class, 'id')],
            'parallel' => [
                'required',
                'string',
                'regex:/^[A-Z]$/',
                Rule::unique(Course::class)
                    ->where('school_year_id', $yearId)
                    ->where('grade_level_id', $this->integer('grade_level_id'))
                    ->ignore($course),
            ],
            'capacity' => ['nullable', 'integer', 'between:1,99', 'min:'.max(1, $course?->activeEnrollments()->count() ?? 1)],
            'homeroom_teacher_id' => ['nullable', 'integer', Rule::in(Teacher::assignableIds([$course?->homeroom_teacher_id]))],
            // Solo al crear: trae las materias y horas de otro curso, sin sus docentes.
            'copy_from' => ['nullable', 'integer', Rule::exists(Course::class, 'id')->where('school_year_id', $yearId)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'capacity.min' => __('ui.courses.capacity_taken'),
            'parallel.regex' => __('ui.courses.parallel_format'),
            'parallel.unique' => __('ui.courses.parallel_taken'),
        ];
    }
}
