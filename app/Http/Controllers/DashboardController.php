<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Lleva a cada persona al panel de su rol (brief §4).
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $role = $request->user()->role();

        abort_if($role === null, 403);

        return to_route($role->homeRoute());
    }
}
