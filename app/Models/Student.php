<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }
}
