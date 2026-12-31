<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorSetupController extends Controller
{
    /**
     * Activación obligatoria al ingresar. Al terminar muestra los códigos de recuperación.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('auth/two-factor-setup', [
            'twoFactorEnabled' => $request->user()->hasEnabledTwoFactorAuthentication(),
        ]);
    }
}
