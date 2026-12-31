<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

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
 */
#[Table('school_profile')]
#[Fillable(['name', 'motto', 'founded_year', 'address', 'phone', 'contact_email', 'currency', 'timezone'])]
class SchoolProfile extends Model
{
    public static function current(): self
    {
        return self::query()->firstOrFail();
    }
}
