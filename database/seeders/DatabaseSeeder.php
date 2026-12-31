<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([SuperadminSeeder::class, SchoolYear2027Seeder::class, SchoolProfileSeeder::class]);
    }
}
