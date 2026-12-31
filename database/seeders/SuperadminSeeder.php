<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SuperadminSeeder extends Seeder
{
    private const MIN_PASSWORD_LENGTH = 12;

    /**
     * Crea la cuenta del director (brief §3). Se puede ejecutar varias veces: si ya hay
     * un superadmin no toca nada, para no reponer la contraseña inicial.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        if (User::withTrashed()->role(Role::Superadmin)->exists()) {
            return;
        }

        /** @var array{username: string, email: string|null, password: string|null} $account */
        $account = config('school.superadmin');

        if (mb_strlen((string) $account['password']) < self::MIN_PASSWORD_LENGTH) {
            throw new RuntimeException(sprintf(
                'Define SUPERADMIN_PASSWORD en .env con al menos %d caracteres.',
                self::MIN_PASSWORD_LENGTH,
            ));
        }

        DB::transaction(function () use ($account) {
            // Si el usuario ya existe con otro rol, falla por el índice único: nunca se
            // asciende a superadmin una cuenta ajena.
            $user = User::create(['name' => 'Director', ...$account]);

            $user->assignRole(Role::Superadmin);
        });
    }
}
