<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Fechas de la gestión y de sus tres trimestres, en orden y sin cruzarse.
 */
class SchoolYearRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'starts_on' => ['required', 'date_format:Y-m-d'],
            'ends_on' => ['required', 'date_format:Y-m-d', 'after:starts_on'],
            'term_1_starts_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
            'term_1_ends_on' => ['required', 'date_format:Y-m-d', 'after:term_1_starts_on'],
            'term_2_starts_on' => ['required', 'date_format:Y-m-d', 'after:term_1_ends_on'],
            'term_2_ends_on' => ['required', 'date_format:Y-m-d', 'after:term_2_starts_on'],
            'term_3_starts_on' => ['required', 'date_format:Y-m-d', 'after:term_2_ends_on'],
            'term_3_ends_on' => ['required', 'date_format:Y-m-d', 'after:term_3_starts_on', 'before_or_equal:ends_on'],
        ];
    }
}
