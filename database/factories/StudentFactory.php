<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->withRole(Role::Student)->state(['email' => null]),
            'birth_date' => fake()->dateTimeBetween('-18 years', '-6 years'),
            'guardian_name' => fake()->name(),
            'guardian_phone' => fake()->numerify('7#######'),
        ];
    }
}
