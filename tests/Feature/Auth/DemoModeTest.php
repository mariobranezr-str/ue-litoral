<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use App\Support\Demo;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    private const NOTICE = 'Versión de demostración · datos ficticios';

    private function enableDemo(): void
    {
        config(['school.demo' => true]);
    }

    private function demoUser(Role $role): User
    {
        return User::factory()->withRole($role)->create(['username' => Demo::username($role)]);
    }

    public function test_it_is_off_unless_it_is_asked_for(): void
    {
        $this->demoUser(Role::Superadmin);

        $this->assertFalse(Demo::enabled());
        $this->get(route('login'))->assertDontSee(self::NOTICE)->assertInertia(fn (Assert $page) => $page->where('demo', false));
        $this->post(route('demo-login', Role::Superadmin))->assertNotFound();
        $this->assertGuest();
    }

    public function test_the_notice_is_on_every_page(): void
    {
        $this->enableDemo();

        $this->get(route('home'))->assertOk()->assertSee(self::NOTICE);
        $this->get(route('login'))->assertOk()->assertSee(self::NOTICE)->assertInertia(fn (Assert $page) => $page->where('demo', true));
        $this->get('/no-existe')->assertNotFound()->assertSee(self::NOTICE);
        $this->actingAs($this->demoUser(Role::Student))->get(route('student.dashboard'))->assertOk()->assertSee(self::NOTICE);
    }

    public function test_each_button_opens_the_panel_of_its_role(): void
    {
        $this->enableDemo();

        foreach (Role::cases() as $role) {
            $user = $this->demoUser($role);

            $this->post(route('demo-login', $role))->assertRedirect(route('dashboard'));
            $this->assertAuthenticatedAs($user);
            $this->get(route('dashboard'))->assertRedirect(route($role->homeRoute()));
            $this->get(route($role->homeRoute()))->assertOk();
            $this->get(route('security.edit'))->assertOk();
            $this->post(route('logout'));
        }
    }

    public function test_the_buttons_only_open_the_sample_accounts(): void
    {
        $this->enableDemo();
        $this->seed(RoleSeeder::class);

        $this->post(route('demo-login', Role::Teacher))->assertSessionHasErrors('demo');

        // Una cuenta con ese usuario pero otro rol no es la de ejemplo.
        User::factory()->withRole(Role::Administrator)->create(['username' => Demo::username(Role::Teacher)]);
        $this->post(route('demo-login', Role::Teacher))->assertSessionHasErrors('demo');

        $this->post('/demo-login/otro')->assertNotFound();
        $this->assertGuest();
    }

    public function test_a_sample_account_deactivated_by_a_visitor_opens_again(): void
    {
        $this->enableDemo();
        $user = $this->demoUser(Role::Teacher);
        $user->forceFill(['is_active' => false])->save();

        $this->post(route('demo-login', Role::Teacher));

        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->refresh()->is_active);
    }

    public function test_it_skips_the_initial_password_and_the_second_factor(): void
    {
        $user = User::factory()->withRole(Role::Superadmin)->withTwoFactor()->withInitialPassword()->create();
        $credentials = ['username' => $user->username, 'password' => 'password'];

        // Apagado: la misma cuenta pasa por todos los controles.
        $this->post(route('login.store'), $credentials)->assertRedirect(route('two-factor.login'));
        $this->assertGuest();

        $this->enableDemo();
        $this->post(route('login.store'), $credentials)->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))->assertOk();

        // Y al volver a apagarlo, los recupera en la misma sesión.
        config(['school.demo' => false]);
        $this->get(route('admin.dashboard'))->assertRedirect(route('initial-password.edit'));
    }

    public function test_the_second_factor_and_passkeys_cannot_be_enabled(): void
    {
        $this->enableDemo();

        $this->actingAs($this->demoUser(Role::Teacher))->withSession(['auth.password_confirmed_at' => time()]);

        $this->post(route('two-factor.enable'))->assertForbidden();
        $this->get(route('passkey.registration-options'))->assertForbidden();
        $this->get(route('security.edit'))->assertInertia(fn (Assert $page) => $page
            ->where('canManageTwoFactor', false)
            ->where('canManagePasskeys', false));
    }

    public function test_a_wrong_password_is_still_rejected(): void
    {
        $this->enableDemo();
        $user = $this->demoUser(Role::Teacher);

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'incorrecta'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }
}
