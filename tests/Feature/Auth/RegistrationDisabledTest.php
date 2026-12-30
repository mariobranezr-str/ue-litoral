<?php

namespace Tests\Feature\Auth;

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Tests\TestCase;

/**
 * Las cuentas las crea la administración (brief §3). Estas pruebas evitan que una
 * actualización del starter kit reponga el registro público en silencio.
 */
class RegistrationDisabledTest extends TestCase
{
    public function test_registration_feature_and_routes_are_absent(): void
    {
        $this->assertFalse(Features::enabled(Features::registration()));
        $this->assertFalse(Route::has('register'));
        $this->assertFalse(Route::has('register.store'));
    }

    public function test_register_urls_respond_not_found(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Intruso',
            'email' => 'intruso@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();
    }
}
