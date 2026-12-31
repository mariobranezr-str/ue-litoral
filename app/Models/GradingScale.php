<?php

namespace App\Models;

use App\Enums\Rounding;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property float $min_score
 * @property float $max_score
 * @property float $passing_score
 * @property int $decimals
 * @property Rounding $rounding
 * @property bool $is_default
 */
#[Fillable(['name', 'min_score', 'max_score', 'passing_score', 'decimals', 'rounding', 'is_default'])]
class GradingScale extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_score' => 'float',
            'max_score' => 'float',
            'passing_score' => 'float',
            'rounding' => Rounding::class,
            'is_default' => 'boolean',
        ];
    }
}
