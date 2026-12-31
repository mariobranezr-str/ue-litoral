<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

/**
 * Los datos del colegio según el diseño aprobado. También se siembra en el servidor: la landing
 * los necesita. Si ya existen, no toca lo que el colegio editó.
 */
class SchoolProfileSeeder extends Seeder
{
    public function run(): void
    {
        if (SchoolProfile::query()->exists()) {
            return;
        }

        SchoolProfile::create([
            'name' => 'U.E. Litoral',
            'motto' => 'Estudiar y trabajar para construir el futuro',
            'founded_year' => 1985,
            'address' => 'Av. del Litoral s/n, Ciudad Satélite',
            'phone' => '+591 2 000 0000',
            'contact_email' => 'contacto@uelitoral.example',
        ]);
    }
}
