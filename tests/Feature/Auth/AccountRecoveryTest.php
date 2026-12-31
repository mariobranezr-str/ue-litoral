<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AccountRecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_active_staff_receive_the_recovery_email(): void
    {
        Notification::fake();
        $teacher = User::factory()->withRole(Role::Teacher)->create();
        $student = User::factory()->withRole(Role::Student)->create();
        $inactive = User::factory()->withRole(Role::Teacher)->inactive()->create();

        // La respuesta es la misma para todos, exista o no la cuenta.
        foreach ([$teacher->email, $student->email, $inactive->email, 'nadie@example.com'] as $email) {
            $this->post(route('password.email'), ['email' => $email])
                ->assertSessionHasNoErrors()
                ->assertSessionHas('status', __('passwords.sent'));
        }

        Notification::assertSentTo($teacher, ResetPassword::class);
        Notification::assertNotSentTo([$student, $inactive], ResetPassword::class);
    }

    public function test_recovery_replaces_the_initial_password(): void
    {
        $user = User::factory()->withRole(Role::Teacher)->withInitialPassword()->create();

        $this->post(route('password.update'), [
            'token' => Password::createToken($user),
            'email' => $user->email,
            'password' => 'otra-clave-larga',
            'password_confirmation' => 'otra-clave-larga',
        ])->assertSessionHasNoErrors();

        $this->assertFalse($user->refresh()->must_change_password);
    }

    public function test_the_command_resets_two_factor_and_passkeys(): void
    {
        $user = User::factory()->withRole(Role::Superadmin)->withTwoFactor()->create(['username' => 'director']);
        $user->passkeys()->forceCreate(['user_id' => $user->id, 'name' => 'Celular', 'credential_id' => 'x', 'credential' => []]);

        $this->artisan('account:reset-two-factor', ['username' => 'Director'])
            ->expectsConfirmation("¿Quitar el doble factor y las passkeys de {$user->name} (director)?", 'yes')
            ->assertSuccessful();

        $this->assertFalse($user->refresh()->hasEnabledTwoFactorAuthentication());
        $this->assertSame(0, $user->passkeys()->count());

        // Al volver a entrar debe activarlo de nuevo.
        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('two-factor.setup'));
        $this->artisan('account:reset-two-factor', ['username' => 'nadie'])->assertFailed();
    }

    public function test_too_many_attempts_show_a_message_instead_of_an_error_page(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 6) as $attempt) {
            $response = $this->from(route('login'))->post(
                route('login.store'),
                ['username' => $user->username, 'password' => 'incorrecta'],
                ['X-Inertia' => 'true'],
            );
        }

        $response->assertRedirect(route('login'));
        $this->assertStringContainsString('Demasiados intentos', json_encode(session()->all(), JSON_UNESCAPED_UNICODE));
    }
}
