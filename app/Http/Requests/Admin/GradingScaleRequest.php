<?php

namespace App\Http\Requests\Admin;

use App\Enums\Rounding;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GradingScaleRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'min_score' => ['required', 'numeric', 'decimal:0,2', 'between:0,999'],
            'max_score' => ['required', 'numeric', 'decimal:0,2', 'between:0,999', 'gt:min_score'],
            'passing_score' => ['required', 'numeric', 'decimal:0,2', 'gt:min_score', 'lte:max_score'],
            'decimals' => ['required', 'integer', 'between:0,2'],
            'rounding' => ['required', Rule::enum(Rounding::class)],
        ];
    }
}
