<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Una materia concreta, en un curso concreto, a cargo de un docente. A ella se engancharán los
 * horarios, las tareas, la asistencia y las notas.
 *
 * @property int $id
 * @property int $course_id
 * @property int $subject_id
 * @property int|null $teacher_id
 * @property int $weekly_hours
 */
#[Fillable(['subject_id', 'teacher_id', 'weekly_hours'])]
class CourseSubject extends Model
{
    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return BelongsTo<Subject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * @return BelongsTo<Teacher, $this>
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
