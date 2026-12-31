<?php

namespace App\Models;

use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Un estudiante en un curso durante una gestión.
 *
 * @property int $id
 * @property int $student_id
 * @property int $course_id
 * @property int $school_year_id
 * @property Carbon $enrolled_on
 * @property EnrollmentStatus $status
 * @property Carbon|null $credentials_delivered_at
 * @property int $created_by
 */
#[Fillable(['course_id', 'status', 'credentials_delivered_at'])]
class Enrollment extends Model
{
    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enrolled_on' => 'date',
            'status' => EnrollmentStatus::class,
            'credentials_delivered_at' => 'datetime',
        ];
    }
}
