<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Passkeys\Passkey;
use Laravel\Passkeys\Passkeys;
use Tests\TestCase;

class AccountAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_log_in_with_their_username_or_email(): void
    {
        $user = User::factory()->create(['username' => 'ana.quispe', 'email' => 'ana@example.com']);

        foreach (['ana.quispe', ' Ana.Quispe ', 'ANA@example.com'] as $login) {
            $this->post(route('login.store'), ['username' => $login, 'password' => 'password'])
                ->assertSessionHasNoErrors();
            $this->assertAuthenticatedAs($user);
            $this->post(route('logout'));
        }
    }

    public function test_users_without_email_can_log_in_and_the_login_is_recorded(): void
    {
        $user = User::factory()->create(['email' => null]);

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password']);

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->refresh()->last_login_at);
    }

    public function test_inactive_users_cannot_log_in(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password'])
            ->assertSessionHasErrors(['username' => __('auth.inactive')]);
        $this->assertGuest();

        // Sin la contraseña correcta no se revela el estado de la cuenta.
        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'wrong'])
            ->assertSessionHasErrors(['username' => __('auth.failed')]);
    }

    public function test_deleted_users_cannot_log_in(): void
    {
        $user = User::factory()->create();
        $user->delete();

        $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_deactivating_an_account_closes_its_open_sessions(): void
    {
        $user = User::factory()->withRole(Role::Student)->create();
        $this->actingAs($user)->get(route('student.dashboard'))->assertOk();

        $user->forceFill(['is_active' => false])->save();

        $this->get(route('student.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_passkeys_only_let_active_staff_in(): void
    {
        $allows = fn (?User $user): bool => Passkeys::allowsLogin(
            new Request,
            (new Passkey)->setRelation('user', $user),
        );

        $this->assertTrue($allows(User::factory()->withRole(Role::Teacher)->create()));
        $this->assertFalse($allows(User::factory()->withRole(Role::Teacher)->inactive()->create()));
        $this->assertFalse($allows(User::factory()->withRole(Role::Student)->create()));
        $this->assertFalse($allows(null));
    }

    public function test_the_browser_only_receives_basic_account_data(): void
    {
        $this->actingAs(User::factory()->withRole(Role::Student)->create())
            ->get(route('student.dashboard'))
            ->assertInertia(fn (Assert $page) => $page->where('auth.role', 'student')->has('auth.user', fn (Assert $user) => $user
                ->hasAll(['id', 'name', 'username', 'email'])));
    }
}
