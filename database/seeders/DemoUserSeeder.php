<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use App\Services\AccountService;
use App\Support\Demo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Una cuenta ficticia por rol para probar los paneles, en local o en la demo. No repone cuentas ya creadas.
 */
class DemoUserSeeder extends Seeder
{
    private const ACCOUNTS = [
        ['secretaria', 'Secretaría Litoral', Role::Administrator],
        ['luis.rocha', 'Luis Rocha', Role::Teacher],
        ['ana.quispe', 'Ana Quispe', Role::Student],
    ];

    public function __construct(private readonly AccountService $accounts) {}

    public function run(): void
    {
        if (! app()->environment('local', 'testing') && ! Demo::enabled()) {
            throw new RuntimeException('Los usuarios de ejemplo solo se crean en local o con APP_DEMO=true.');
        }

        $password = (string) config('school.demo_password');

        if (mb_strlen($password) < Role::STAFF_PASSWORD_LENGTH) {
            throw new RuntimeException(sprintf(
                'Define DEMO_USERS_PASSWORD en .env con al menos %d caracteres.',
                Role::STAFF_PASSWORD_LENGTH,
            ));
        }

        $this->call(RoleSeeder::class);

        foreach (self::ACCOUNTS as [$username, $name, $role]) {
            DB::transaction(function () use ($username, $name, $role, $password) {
                $user = User::withTrashed()->where('username', $username)->first();

                if ($user === null) {
                    $user = User::create(['name' => $name, 'username' => $username, 'password' => $password]);
                    // Entran directo a su panel; el cambio inicial se prueba con el director.
                    $user->forceFill(['must_change_password' => false])->save();
                    $user->assignRole($role);
                }

                $this->accounts->saveProfile($user);
            });
        }
    }
}
