<?php

namespace App\Support;

use DateTimeInterface;

/** Formatos bolivianos: fechas dd/mm/aaaa y montos en bolivianos (Bs 1.450,00). */
class Format
{
    public static function date(?DateTimeInterface $date): ?string
    {
        return $date?->format('d/m/Y');
    }

    public static function dateTime(?DateTimeInterface $date): ?string
    {
        return $date?->format('d/m/Y H:i');
    }

    public static function money(float|int|string $amount): string
    {
        // Espacio duro: el monto no se separa de «Bs» al final de un renglón.
        return "Bs\u{00A0}".number_format((float) $amount, 2, ',', '.');
    }
}
