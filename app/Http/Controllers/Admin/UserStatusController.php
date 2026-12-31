<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * Activa o desactiva una cuenta. Al desactivarla, EnsureAccountIsActive corta también las
 * sesiones abiertas; no se borra ningún dato.
 */
class UserStatusController extends Controller
{
    public function __invoke(Request $request, User $user): RedirectResponse
    {
        $request->validate(['is_active' => ['required', 'boolean']]);
        $active = $request->boolean('is_active');

        $user->forceFill(['is_active' => $active])->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __($active ? 'ui.users.activated' : 'ui.users.deactivated')]);

        return to_route('admin.users.edit', $user);
    }
}
