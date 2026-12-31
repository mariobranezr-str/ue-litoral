<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\InitialPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InitialPasswordController extends Controller
{
    public function edit(Request $request): Response|RedirectResponse
    {
        if (! $request->user()->must_change_password) {
            return to_route('dashboard');
        }

        return Inertia::render('auth/initial-password', [
            'passwordRules' => $request->user()->passwordRule()->toPasswordRulesString(),
            'minimumLength' => $request->user()->minimumPasswordLength(),
        ]);
    }

    public function update(InitialPasswordRequest $request): RedirectResponse
    {
        // Solo sirve para la contraseña inicial: después se pide siempre la actual.
        abort_unless($request->user()->must_change_password, 403);

        $request->user()->changePassword($request->validated('password'));

        // Acaba de escribirla: no hace falta volver a pedírsela para activar el doble factor.
        $request->session()->regenerate();
        $request->session()->passwordConfirmed();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.security.updated')]);

        return to_route('dashboard');
    }
}
