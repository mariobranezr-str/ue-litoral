<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Accounts\ResetTwoFactor;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class UserTwoFactorController extends Controller
{
    public function __invoke(User $user, ResetTwoFactor $resetTwoFactor): RedirectResponse
    {
        $resetTwoFactor($user);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.users.two_factor_reset')]);

        return to_route('admin.users.edit', $user);
    }
}
