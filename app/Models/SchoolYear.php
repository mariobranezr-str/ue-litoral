<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property Carbon $starts_on
 * @property Carbon $ends_on
 * @property int $grading_scale_id
 * @property bool $is_active
 * @property bool $is_closed
 */
#[Fillable(['name', 'starts_on', 'ends_on', 'grading_scale_id', 'is_active'])]
class SchoolYear extends Model
{
    /**
     * La gestión en curso. La base de datos garantiza que haya una sola.
     */
    public static function active(): ?self
    {
        return self::query()->where('is_active', true)->first();
    }

    /**
     * Para las páginas que no tienen sentido sin una gestión: responde 404 si falta.
     */
    public static function activeOrFail(): self
    {
        return self::query()->where('is_active', true)->firstOrFail();
    }

    /**
     * @return HasMany<Term, $this>
     */
    public function terms(): HasMany
    {
        return $this->hasMany(Term::class)->orderBy('number');
    }

    /**
     * @return HasMany<Course, $this>
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    /**
     * @return BelongsTo<GradingScale, $this>
     */
    public function gradingScale(): BelongsTo
    {
        return $this->belongsTo(GradingScale::class);
    }

    public function currentTerm(): ?Term
    {
        $today = today()->toDateString();

        return $this->terms()->where('starts_on', '<=', $today)->where('ends_on', '>=', $today)->first();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date', 'is_active' => 'boolean', 'is_closed' => 'boolean'];
    }
}
