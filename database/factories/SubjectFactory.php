<?php

namespace Database\Factories;

use App\Enums\SubjectColor;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 99999);

        return [
            'name' => "Materia {$number}",
            'code' => "M{$number}",
            'color' => SubjectColor::Blue,
            'is_active' => true,
        ];
    }
}
