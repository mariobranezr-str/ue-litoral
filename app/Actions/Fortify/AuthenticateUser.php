<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthenticateUser
{
    /**
     * Acepta el usuario o el correo en el mismo campo. No hay ambigüedad posible: un
     * nombre de usuario nunca lleva «@».
     */
    public function __invoke(Request $request): ?User
    {
        $login = Str::lower($request->string('username')->trim()->value());

        $user = User::query()
            ->where(str_contains($login, '@') ? 'email' : 'username', $login)
            ->first();

        if ($user === null || ! Hash::check($request->string('password')->value(), $user->password)) {
            return null;
        }

        // Solo se dice que la cuenta está desactivada a quien acertó la contraseña.
        if (! $user->is_active) {
            throw ValidationException::withMessages(['username' => __('auth.inactive')]);
        }

        return $user;
    }
}
