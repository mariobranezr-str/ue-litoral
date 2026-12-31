<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\GradeLevel;
use App\Models\SchoolYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Usa la gestión y los grados de SchoolYear2027Seeder, que debe haberse ejecutado antes.
 *
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'school_year_id' => fn () => SchoolYear::activeOrFail()->id,
            'grade_level_id' => fn () => GradeLevel::query()->where('level', 'secondary')->where('number', 3)->value('id'),
            'parallel' => 'A',
            'capacity' => 30,
        ];
    }
}
