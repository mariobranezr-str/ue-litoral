<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Los datos del colegio que muestra la landing. La base de datos garantiza una sola fila.
 *
 * @property int $id
 * @property string $name
 * @property string $motto
 * @property int $founded_year
 * @property string $address
 * @property string $phone
 * @property string $contact_email
 * @property string $currency
 * @property string $timezone
 * @property bool $is_demo
 */
#[Table('school_profile')]
#[Fillable(['name', 'motto', 'founded_year', 'address', 'phone', 'contact_email', 'currency', 'timezone'])]
class SchoolProfile extends Model
{
    /** Los datos del diseño aprobado. Con ellos se siembra la tabla. */
    public const DEFAULTS = [
        'name' => 'U.E. Litoral',
        'motto' => 'Estudiar y trabajar para construir el futuro',
        'founded_year' => 1985,
        'address' => 'Av. del Litoral s/n, Ciudad Satélite',
        'phone' => '+591 2 000 0000',
        'contact_email' => 'contacto@uelitoral.example',
    ];

    /**
     * Si falta la fila, la portada se ve igual con los valores por defecto. El aviso sale en el
     * log una vez por hora, no en cada visita.
     */
    public static function current(): self
    {
        $profile = self::query()->first();

        if ($profile === null && Cache::add('school-profile-missing', true, now()->addHour())) {
            Log::warning('Faltan los datos del colegio (school_profile): la portada usa los valores por defecto. Ejecuta `php artisan db:seed --class=SchoolProfileSeeder`.');
        }

        return $profile ?? new self(self::DEFAULTS);
    }
}
