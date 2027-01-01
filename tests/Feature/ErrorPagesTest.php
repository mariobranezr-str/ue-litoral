<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith([403])]
    #[TestWith([404])]
    #[TestWith([429])]
    #[TestWith([500])]
    public function test_errors_use_the_school_page(int $status): void
    {
        config(['app.debug' => false]);
        Route::get('prueba-error', fn () => abort($status))->middleware('web');

        $this->get('prueba-error')
            ->assertStatus($status)
            ->assertInertia(fn (Assert $page) => $page->component('error')->where('status', $status));
    }

    public function test_the_simple_page_covers_a_failure_of_the_main_one(): void
    {
        config(['app.debug' => false]);
        Route::get('prueba-error', fn () => abort(500));
        $this->app->bind(HandleInertiaRequests::class, fn () => throw new RuntimeException('Sin base de datos'));

        $this->get('prueba-error')
            ->assertStatus(500)
            ->assertSee('Algo salió mal')
            ->assertSee('Volver al sitio de la U.E.')
            ->assertDontSee('Sin base de datos');
    }

    public function test_an_expired_form_returns_with_a_notice(): void
    {
        Route::post('prueba-vencida', fn () => throw new TokenMismatchException)->middleware('web');

        $this->from('/login')
            ->post('prueba-vencida', [], ['X-Inertia' => 'true'])
            ->assertRedirect('/login');
        $this->assertSame(__('ui.errors.419_toast'), session('inertia.flash_data.toast.message'));

        $this->post('prueba-vencida')->assertStatus(419)->assertSee('La página caducó');
    }
}
