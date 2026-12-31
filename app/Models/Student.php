<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $student_code
 * @property Carbon|null $birth_date
 * @property string|null $guardian_name
 * @property string|null $guardian_phone
 */
#[Fillable(['birth_date', 'guardian_name', 'guardian_phone'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory, SoftDeletes;

    /**
     * El código sale del número de cuenta: es único y no revela ningún dato personal.
     */
    protected static function booted(): void
    {
        static::creating(function (Student $student) {
            $student->student_code ??= sprintf('EST-%05d', $student->user_id);
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Enrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function currentEnrollment(): ?Enrollment
    {
        return $this->enrollments()->where('school_year_id', SchoolYear::active()?->id)->with('course.gradeLevel')->first();
    }

    /**
     * Estudiantes con cuenta activa que no tienen inscripción en la gestión activa.
     *
     * @return Builder<self>
     */
    public static function unenrolled(): Builder
    {
        return self::query()
            ->whereHas('user', fn (Builder $query) => $query->where('is_active', true))
            ->whereDoesntHave('enrollments', fn (Builder $query) => $query->where('school_year_id', SchoolYear::active()?->id));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }
}
