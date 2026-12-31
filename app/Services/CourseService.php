<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseSubject;
use App\Models\SchoolYear;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CourseService
{
    /**
     * Cursos de la gestión con sus totales, de 1.º de primaria a 6.º de secundaria.
     *
     * @return Collection<int, Course>
     */
    public function forYear(SchoolYear $year): Collection
    {
        return $year->courses()
            ->with(['gradeLevel', 'homeroomTeacher.user'])
            ->withCount([
                'courseSubjects',
                'courseSubjects as unassigned_count' => fn (Builder $query) => $query->whereNull('teacher_id'),
                'activeEnrollments',
            ])
            ->get()
            ->sortBy(fn (Course $course) => sprintf('%02d%s', $course->gradeLevel->position, $course->parallel))
            ->values();
    }

    /**
     * Para elegir curso en una lista. `available` es nulo si el curso no tiene cupo definido.
     *
     * @return Collection<int, array{id: int, name: string, available: int|null}>
     */
    public function options(?SchoolYear $year): Collection
    {
        return $year === null ? collect() : $this->forYear($year)->map(fn (Course $course) => [
            'id' => $course->id,
            'name' => $course->shortName(),
            'available' => $course->capacity === null
                ? null
                : max(0, $course->capacity - (int) $course->getAttribute('active_enrollments_count')),
        ]);
    }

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
