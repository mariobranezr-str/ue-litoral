<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

/**
 * Los datos del colegio según el diseño aprobado. También se siembra en el servidor.
 * Si ya existen, no toca lo que el colegio editó.
 */
class SchoolProfileSeeder extends Seeder
{
    public function run(): void
    {
        if (SchoolProfile::query()->exists()) {
            return;
        }

        SchoolProfile::create(SchoolProfile::DEFAULTS);
    }
}
