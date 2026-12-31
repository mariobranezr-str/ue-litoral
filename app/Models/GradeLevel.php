<?php

namespace App\Models;

use App\Enums\Level;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Los 12 grados: de 1.º a 6.º de primaria y de secundaria.
 *
 * @property int $id
 * @property Level $level
 * @property int $number
 * @property string $name
 * @property int $position
 */
#[Fillable(['level', 'number', 'name', 'position'])]
class GradeLevel extends Model
{
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['level' => Level::class];
    }
}
