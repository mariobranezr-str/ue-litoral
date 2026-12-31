<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseSubject;
use App\Models\SchoolYear;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CourseService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(SchoolYear $year, array $data): Course
    {
        return DB::transaction(function () use ($year, $data) {
            $course = $year->courses()->create(Arr::except($data, 'copy_from'));

            if (isset($data['copy_from'])) {
                $source = CourseSubject::query()
                    ->where('course_id', $data['copy_from'])
                    ->whereHas('subject', fn (Builder $query) => $query->where('is_active', true))
                    ->get();

                $this->syncSubjects($course, $source->map->only(['subject_id', 'weekly_hours'])->all());
            }

            return $course;
        });
    }

    /**
     * Deja el curso con exactamente estas materias. Las que siguen conservan su registro, porque de
     * él dependerán horarios, tareas y notas.
     *
     * @param  array<int, array<string, mixed>>  $subjects
     */
    public function syncSubjects(Course $course, array $subjects): void
    {
        DB::transaction(function () use ($course, $subjects) {
            $course->courseSubjects()->whereNotIn('subject_id', array_column($subjects, 'subject_id'))->delete();

            foreach ($subjects as $subject) {
                $course->courseSubjects()->updateOrCreate(
                    ['subject_id' => $subject['subject_id']],
                    ['teacher_id' => $subject['teacher_id'] ?? null, 'weekly_hours' => $subject['weekly_hours']],
                );
            }
        });
    }
}
