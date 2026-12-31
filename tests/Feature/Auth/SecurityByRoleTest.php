<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class SecurityByRoleTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith([Role::Superadmin])]
    #[TestWith([Role::Administrator])]
    public function test_administration_must_enable_two_factor_first(Role $role): void
    {
        $user = User::factory()->withRole($role)->create();
        $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);

        foreach (['dashboard', 'admin.dashboard', 'profile.edit', 'security.edit'] as $route) {
            $this->get(route($route))->assertRedirect(route('two-factor.setup'));
        }

        // Una passkey no sirve para esquivarlo.
        $this->getJson(route('passkey.registration-options'))->assertForbidden();

        $this->get(route('two-factor.setup'))->assertInertia(fn (Assert $page) => $page
            ->component('auth/two-factor-setup')
            ->where('twoFactorEnabled', false));

        // Generar el código QR sin confirmarlo todavía no cuenta como activado.
        $this->post(route('two-factor.enable'))->assertSessionHasNoErrors();
        $this->get(route('two-factor.qr-code'))->assertOk();
        $this->get(route('dashboard'))->assertRedirect(route('two-factor.setup'));
    }

    #[TestWith([Role::Superadmin])]
    #[TestWith([Role::Administrator])]
    public function test_administration_cannot_disable_two_factor(Role $role): void
    {
        $user = User::factory()->withRole($role)->withTwoFactor()->create();
        $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);

        $this->get(route($user->role()->homeRoute()))->assertOk();
        $this->delete(route('two-factor.disable'))->assertForbidden();
        $this->assertTrue($user->refresh()->hasEnabledTwoFactorAuthentication());
        $this->get(route('security.edit'))->assertInertia(fn (Assert $page) => $page
            ->where('twoFactorRequired', true)
            ->where('canManagePasskeys', true));
        $this->getJson(route('passkey.registration-options'))->assertOk();
    }

    public function test_for_teachers_two_factor_and_passkeys_are_optional(): void
    {
        $user = User::factory()->withRole(Role::Teacher)->create();
        $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);

        $this->get(route($user->role()->homeRoute()))->assertOk();
        $this->get(route('two-factor.setup'))->assertForbidden();
        $this->post(route('two-factor.enable'))->assertRedirect();
        $this->assertNotNull($user->refresh()->two_factor_secret);
        $this->delete(route('two-factor.disable'))->assertRedirect();
        $this->assertNull($user->refresh()->two_factor_secret);
        $this->getJson(route('passkey.registration-options'))->assertOk();
    }

    public function test_students_have_neither(): void
    {
        $user = User::factory()->withRole(Role::Student)->create();
        $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);

        $this->get(route($user->role()->homeRoute()))->assertOk();
        $this->get(route('security.edit'))->assertInertia(fn (Assert $page) => $page
            ->where('canManageTwoFactor', false)
            ->where('canManagePasskeys', false));
        $this->post(route('two-factor.enable'))->assertForbidden();
        $this->post(route('two-factor.confirm'))->assertForbidden();
        $this->getJson(route('passkey.registration-options'))->assertForbidden();
        $this->postJson(route('passkey.store'))->assertForbidden();
        $this->assertNull($user->refresh()->two_factor_secret);
    }
}
