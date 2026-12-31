<?php

namespace App\Http\Requests\Admin;

use App\Models\Course;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Lista completa de materias del curso: las que no vienen, se quitan.
 */
class CourseSubjectsRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Course $course */
        $course = $this->route('course');
        $current = $course->courseSubjects;

        return [
            'subjects' => ['present', 'array', 'max:50'],
            'subjects.*' => ['array:subject_id,teacher_id,weekly_hours'],
            'subjects.*.subject_id' => [
                'required',
                'integer',
                'distinct',
                // Una materia desactivada se queda donde ya se dicta, pero no se agrega a otro curso.
                Rule::in([...Subject::query()->where('is_active', true)->pluck('id'), ...$current->pluck('subject_id')]),
            ],
            'subjects.*.teacher_id' => ['nullable', 'integer', Rule::in(Teacher::assignableIds($current->pluck('teacher_id')->all()))],
            'subjects.*.weekly_hours' => ['required', 'integer', 'between:1,40'],
        ];
    }
}
