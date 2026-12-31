<?php

use App\Enums\Role;
use App\Http\Controllers\Admin;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Teacher;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\SchoolYear;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;

Route::get('/', LandingController::class)->name('home');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Cada rol entra solo a su zona (brief §13). Toda ruta nueva de un panel va en su grupo.
    Route::prefix('admin')->name('admin.')
        ->middleware(RoleMiddleware::using([Role::Superadmin, Role::Administrator]))
        ->group(function () {
            Route::get('/', Admin\DashboardController::class)->name('dashboard');

            Route::controller(Admin\SchoolYearController::class)->prefix('school-year')->name('school-year.')->group(function () {
                Route::get('/', 'edit')->can('viewAny', SchoolYear::class)->name('edit');
                Route::put('/', 'update')->can('update', SchoolYear::class)->name('update');
                Route::put('grading-scale', 'updateGradingScale')->can('updateGradingScale', SchoolYear::class)->name('grading-scale');
            });

            Route::controller(Admin\SubjectController::class)->prefix('subjects')->name('subjects.')->group(function () {
                Route::get('/', 'index')->can('viewAny', Subject::class)->name('index');
                Route::post('/', 'store')->can('create', Subject::class)->name('store');
                Route::put('{subject}', 'update')->can('update', 'subject')->name('update');
            });

            Route::controller(Admin\CourseController::class)->prefix('courses')->name('courses.')->group(function () {
                Route::get('/', 'index')->can('viewAny', Course::class)->name('index');
                Route::get('create', 'create')->can('create', Course::class)->name('create');
                Route::post('/', 'store')->can('create', Course::class)->name('store');
                Route::get('{course}/edit', 'edit')->can('update', 'course')->name('edit');
                Route::put('{course}', 'update')->can('update', 'course')->name('update');
                Route::put('{course}/subjects', 'updateSubjects')->can('update', 'course')->name('subjects');
                Route::delete('{course}', 'destroy')->can('delete', 'course')->name('destroy');
            });

            Route::controller(Admin\EnrollmentController::class)->group(function () {
                Route::get('enrollments', 'index')->can('viewAny', Enrollment::class)->name('enrollments.index');
                Route::post('students/{student}/enrollment', 'store')->can('create', Enrollment::class)->name('enrollments.store');
                Route::put('enrollments/{enrollment}', 'update')->can('update', 'enrollment')->name('enrollments.update');
                Route::put('enrollments/{enrollment}/credentials', 'updateCredentials')->can('update', 'enrollment')->name('enrollments.credentials');
            });

            Route::prefix('users')->name('users.')->group(function () {
                Route::get('/', [Admin\UserController::class, 'index'])->can('viewAny', User::class)->name('index');
                Route::get('create', [Admin\UserController::class, 'create'])->can('create', User::class)->name('create');
                Route::post('/', [Admin\UserController::class, 'store'])->can('create', User::class)->name('store');
                Route::get('{user}/edit', [Admin\UserController::class, 'edit'])->can('update', 'user')->name('edit');
                Route::put('{user}', [Admin\UserController::class, 'update'])->can('update', 'user')->name('update');
                Route::put('{user}/status', Admin\UserStatusController::class)->can('update', 'user')->name('status');
                Route::post('{user}/password', Admin\UserPasswordController::class)->can('update', 'user')->name('password');
                Route::delete('{user}/two-factor', Admin\UserTwoFactorController::class)->can('resetTwoFactor', 'user')->name('two-factor');
            });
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
