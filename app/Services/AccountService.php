<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\Auth\PasswordBroker;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Random\Randomizer;

/**
 * Altas, cambios y contraseñas iniciales de las cuentas que gestiona la administración.
 */
class AccountService
{
    /** Sin 0, o, 1, l ni i, que se confunden al copiar la contraseña a mano. */
    private const PASSWORD_CHARACTERS = 'abcdefghjkmnpqrstuvwxyz23456789';

    private const STUDENT_FIELDS = ['birth_date', 'guardian_name', 'guardian_phone'];

    private const TEACHER_FIELDS = ['hired_on'];

    public function __construct(private readonly PasswordBroker $passwords) {}

    /**
     * Devuelve también la contraseña inicial, que no se puede recuperar después.
     *
     * @param  array<string, mixed>  $data
     * @return array{User, string}
     */
    public function create(Role $role, array $data): array
    {
        $password = $this->initialPassword($role);

        $user = DB::transaction(function () use ($role, $data, $password) {
            $user = User::create([...$this->accountData($data), 'password' => $password]);
            $user->assignRole($role);
            $this->saveProfile($user, $data);

            return $user;
        });

        return [$user, $password];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, array $data): void
    {
        DB::transaction(function () use ($user, $data) {
            $user->update($this->accountData($data));
            $this->saveProfile($user, $data);
        });
    }

    /**
     * Crea el perfil del rol si falta. Los administradores no llevan perfil.
     *
     * @param  array<string, mixed>  $data
     */
    public function saveProfile(User $user, array $data = []): void
    {
        match ($user->role()) {
            Role::Student => $user->student()->updateOrCreate([], Arr::only($data, self::STUDENT_FIELDS)),
            Role::Teacher => $user->teacher()->updateOrCreate([], Arr::only($data, self::TEACHER_FIELDS)),
            default => null,
        };
    }

    /**
     * Da una contraseña inicial nueva. El cambio de contraseña cierra las sesiones abiertas, y los
     * enlaces de recuperación enviados antes dejan de servir.
     */
    public function resetPassword(User $user): string
    {
        $password = $this->initialPassword($user->role());

        DB::transaction(function () use ($user, $password) {
            $user->forceFill([
                'password' => $password,
                'must_change_password' => true,
                'password_changed_at' => null,
                'remember_token' => Str::random(60),
            ])->save();

            // Hay una contraseña nueva que entregar a la familia.
            $user->student?->currentEnrollment()?->update(['credentials_delivered_at' => null]);

            if ($user->email !== null) {
                $this->passwords->deleteToken($user);
            }
        });

        return $password;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function accountData(array $data): array
    {
        return Arr::only($data, ['name', 'username', 'email']);
    }

    /**
     * Grupos de cuatro: dos para estudiantes, tres para el personal.
     */
    private function initialPassword(?Role $role): string
    {
        $randomizer = new Randomizer;
        $groups = $role === Role::Student ? 2 : 3;

        return implode('-', array_map(
            fn () => $randomizer->getBytesFromString(self::PASSWORD_CHARACTERS, 4),
            range(1, $groups),
        ));
    }
}
