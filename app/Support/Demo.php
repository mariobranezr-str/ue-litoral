<?php

namespace App\Support;

use App\Enums\Role;

/**
 * Modo demostración (APP_DEMO). Apaga el doble factor, las passkeys y el cambio obligatorio de
 * contraseña, sin quitarlos del código, y abre el acceso rápido por rol. Nunca con datos reales.
 */
class Demo
{
    public static function enabled(): bool
    {
        return config('school.demo') === true;
    }

    /**
     * La cuenta de ejemplo a la que entra cada botón de acceso rápido.
     */
    public static function username(Role $role): string
    {
        return match ($role) {
            Role::Superadmin => (string) config('school.superadmin.username'),
            Role::Administrator => 'secretaria',
            Role::Teacher => 'luis.rocha',
            Role::Student => 'ana.quispe',
        };
    }
}
