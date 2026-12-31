<?php

use App\Enums\Role;
use App\Http\Controllers\Admin;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;

Route::inertia('/', 'welcome')->name('home');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Cada rol entra solo a su zona (brief §13). Toda ruta nueva de un panel va en su grupo.
    Route::prefix('admin')->name('admin.')
        ->middleware(RoleMiddleware::using([Role::Superadmin, Role::Administrator]))
        ->group(function () {
            Route::get('/', Admin\DashboardController::class)->name('dashboard');
        });

    Route::prefix('teacher')->name('teacher.')
        ->middleware(RoleMiddleware::using(Role::Teacher))
        ->group(function () {
            Route::get('/', Teacher\DashboardController::class)->name('dashboard');
        });

    Route::prefix('student')->name('student.')
        ->middleware(RoleMiddleware::using(Role::Student))
        ->group(function () {
            Route::get('/', Student\DashboardController::class)->name('dashboard');
        });
});

require __DIR__.'/auth.php';
require __DIR__.'/settings.php';

// Con sesión y datos compartidos, para que el error 404 muestre la página del colegio.
Route::any('{path}', fn () => abort(404))->where('path', '.*')->fallback();
