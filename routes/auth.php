<?php

use App\Http\Controllers\Auth\DemoLoginController;
use App\Http\Controllers\Auth\InitialPasswordController;
use App\Http\Controllers\Auth\TwoFactorSetupController;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Support\Facades\Route;

// El resto de las rutas de ingreso las registra Fortify.
// En modo demo; con APP_DEMO=false responde 404.
Route::post('demo-login/{role}', DemoLoginController::class)
    ->middleware(['guest', 'throttle:30,1'])
    ->name('demo-login');

Route::middleware(['auth'])->group(function () {
    Route::get('initial-password', [InitialPasswordController::class, 'edit'])->name('initial-password.edit');
    Route::put('initial-password', [InitialPasswordController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('initial-password.update');

    Route::get('two-factor-setup', TwoFactorSetupController::class)
        ->middleware(RequirePassword::class)
        ->name('two-factor.setup');
});
