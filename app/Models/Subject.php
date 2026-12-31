<?php

namespace App\Models;

use App\Enums\SubjectColor;
use Database\Factories\SubjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property SubjectColor $color
 * @property bool $is_active
 */
#[Fillable(['name', 'code', 'color', 'is_active'])]
class Subject extends Model
{
    /** @use HasFactory<SubjectFactory> */
    use HasFactory;

    /**
     * @return HasMany<CourseSubject, $this>
     */
    public function courseSubjects(): HasMany
    {
        return $this->hasMany(CourseSubject::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['color' => SubjectColor::class, 'is_active' => 'boolean'];
    }
}
