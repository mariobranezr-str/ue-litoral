<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Demo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Botones «Entrar como…» del ingreso. Solo existen en modo demo y solo abren las cuentas de
 * ejemplo: el navegador elige un rol, nunca un usuario, y no recibe ninguna contraseña.
 */
class DemoLoginController extends Controller
{
    public function __invoke(Request $request, Role $role): RedirectResponse
    {
        abort_unless(Demo::enabled(), 404);

        $user = User::query()->where('username', Demo::username($role))->first();

        if ($user?->role() !== $role) {
            throw ValidationException::withMessages(['demo' => __('ui.demo.missing')]);
        }

        // Otra visita pudo desactivarla: la demo sigue abierta para la siguiente.
        if (! $user->is_active) {
            $user->forceFill(['is_active' => true])->save();
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        // Quien entra así no conoce la contraseña y no podría confirmarla.
        $request->session()->passwordConfirmed();

        return to_route('dashboard');
    }
}
