<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class UserPasswordController extends Controller
{
    public function __invoke(User $user, AccountService $accounts): RedirectResponse
    {
        $password = $accounts->resetPassword($user);

        Inertia::flash('credentials', ['name' => $user->name, 'username' => $user->username, 'password' => $password]);

        return to_route('admin.users.edit', $user);
    }
}
