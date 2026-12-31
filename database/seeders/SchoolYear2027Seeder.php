<?php

namespace Database\Seeders;

use App\Enums\Level;
use App\Enums\Rounding;
use App\Models\GradeLevel;
use App\Models\GradingScale;
use App\Models\SchoolYear;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Gestión 2027, sus trimestres, la escala de notas y los 12 grados. No es un dato de ejemplo:
 * también se siembra en el servidor. Si la gestión ya existe, no toca lo que el colegio editó.
 */
class SchoolYear2027Seeder extends Seeder
{
    /** Fechas provisionales: el colegio las corrige en «Gestión escolar». */
    private const TERMS = [
        1 => ['Primer trimestre', '2027-02-01', '2027-05-14'],
        2 => ['Segundo trimestre', '2027-05-17', '2027-08-27'],
        3 => ['Tercer trimestre', '2027-08-30', '2027-11-30'],
    ];

    public function run(): void
    {
        DB::transaction(function () {
            $this->gradeLevels();

            if (SchoolYear::query()->where('name', '2027')->exists()) {
                return;
            }

            $scale = GradingScale::query()->firstOrCreate(['name' => 'Escala 0-100'], [
                'min_score' => 0,
                'max_score' => 100,
                'passing_score' => 51,
                'decimals' => 0,
                'rounding' => Rounding::HalfUp,
                'is_default' => true,
            ]);

            $year = SchoolYear::create([
                'name' => '2027',
                'starts_on' => self::TERMS[1][1],
                'ends_on' => self::TERMS[3][2],
                'grading_scale_id' => $scale->id,
                'is_active' => SchoolYear::active() === null,
            ]);

            foreach (self::TERMS as $number => [$name, $startsOn, $endsOn]) {
                $year->terms()->create(['number' => $number, 'name' => $name, 'starts_on' => $startsOn, 'ends_on' => $endsOn]);
            }
        });
    }

    private function gradeLevels(): void
    {
        foreach ([[Level::Primary, 'Primaria', 0], [Level::Secondary, 'Secundaria', 6]] as [$level, $label, $offset]) {
            foreach (range(1, 6) as $number) {
                GradeLevel::query()->firstOrCreate(
                    ['level' => $level, 'number' => $number],
                    ['name' => "{$number}.º de {$label}", 'position' => $offset + $number],
                );
            }
        }
    }
}
