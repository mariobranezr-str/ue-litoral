<?php

namespace App\Models;

use Database\Factories\TeacherFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $user_id
 * @property string $employee_code
 * @property Carbon|null $hired_on
 */
#[Fillable(['hired_on'])]
class Teacher extends Model
{
    /** @use HasFactory<TeacherFactory> */
    use HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (Teacher $teacher) {
            $teacher->employee_code ??= sprintf('DOC-%05d', $teacher->user_id);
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
     * @return HasMany<CourseSubject, $this>
     */
    public function courseSubjects(): HasMany
    {
        return $this->hasMany(CourseSubject::class);
    }

    /**
     * Lo que dicta en la gestión activa, ordenado por curso.
     *
     * @return Collection<int, CourseSubject>
     */
    public function currentAssignments(): Collection
    {
        return $this->courseSubjects()
            ->whereHas('course.schoolYear', fn (Builder $query) => $query->where('is_active', true))
            ->with(['course.gradeLevel', 'subject'])
            ->get()
            ->sortBy(fn (CourseSubject $item) => sprintf(
                '%02d%s%s',
                $item->course->gradeLevel->position,
                $item->course->parallel,
                Str::ascii($item->subject->name),
            ))
            ->values();
    }

    /**
     * Docentes con cuenta activa, más los que ya estaban asignados aunque se hayan desactivado.
     *
     * @param  array<int|null>  $current
     * @return Builder<self>
     */
    public static function assignable(array $current = []): Builder
    {
        return self::query()->where(fn (Builder $query) => $query
            ->whereHas('user', fn (Builder $query) => $query->where('is_active', true))
            ->orWhereIn('id', array_filter($current)));
    }

    /**
     * @param  array<int|null>  $current
     * @return list<int>
     */
    public static function assignableIds(array $current = []): array
    {
        return array_values(self::assignable($current)->pluck('id')->all());
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['hired_on' => 'date'];
    }
}
