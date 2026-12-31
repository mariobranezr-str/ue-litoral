<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\SchoolProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InitialPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_initial_password_must_be_changed_before_anything_else(): void
    {
        $user = User::factory()->withRole(Role::Student)->withInitialPassword()->create();

        foreach (['dashboard', 'profile.edit', 'security.edit', 'password.confirm'] as $route) {
            $this->actingAs($user)->get(route($route))->assertRedirect(route('initial-password.edit'));
        }

        $this->patch(route('profile.update'), ['name' => 'Otro nombre'])->assertRedirect(route('initial-password.edit'));
        $this->assertNotSame('Otro nombre', $user->refresh()->name);

        $this->getJson(route('two-factor.secret-key'))->assertForbidden();
        $this->seed(SchoolProfileSeeder::class);
        $this->get(route('home'))->assertOk();
        $this->get(route('initial-password.edit'))->assertInertia(fn (Assert $page) => $page
            ->component('auth/initial-password')
            ->where('minimumLength', 8));
        $this->post(route('logout'))->assertRedirect();
        $this->assertGuest();
    }

    public function test_changing_it_opens_the_platform(): void
    {
        $user = User::factory()->withRole(Role::Student)->withInitialPassword()->create();

        $this->actingAs($user)
            ->put(route('initial-password.update'), $this->passwords('mar-azul-27'))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $user->refresh();
        $this->assertTrue(Hash::check('mar-azul-27', $user->password));
        $this->assertFalse($user->must_change_password);
        $this->assertNotNull($user->password_changed_at);
        $this->get(route('student.dashboard'))->assertOk();
    }

    /**
     * @return array<string, array{Role, string, bool}>
     */
    public static function candidates(): array
    {
        return [
            'estudiante con 8' => [Role::Student, 'mar-azul', true],
            'estudiante con 7' => [Role::Student, 'mar-azu', false],
            'docente con 12' => [Role::Teacher, 'mar-azul-abc', true],
            'docente con 11' => [Role::Teacher, 'mar-azul-ab', false],
            'la misma contraseña inicial' => [Role::Student, 'password', false],
            'contiene el usuario' => [Role::Student, 'Ana.Quispe27', false],
        ];
    }

    #[DataProvider('candidates')]
    public function test_the_new_password_is_validated_by_role(Role $role, string $password, bool $accepted): void
    {
        $user = User::factory()->withRole($role)->withInitialPassword()->create(['username' => 'ana.quispe']);

        $response = $this->actingAs($user)->put(route('initial-password.update'), $this->passwords($password));

        $accepted ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('password');
        $this->assertSame(! $accepted, $user->refresh()->must_change_password);
    }

    public function test_it_cannot_be_used_to_skip_the_current_password_later(): void
    {
        $user = User::factory()->withRole(Role::Student)->create();

        $this->actingAs($user)->get(route('initial-password.edit'))->assertRedirect(route('dashboard'));
        $this->put(route('initial-password.update'), $this->passwords('mar-azul-27'))->assertForbidden();
        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_changing_the_password_closes_other_sessions(): void
    {
        $user = User::factory()->withRole(Role::Student)->create();
        $this->actingAs($user)->get(route('student.dashboard'))->assertOk();

        // Otro dispositivo cambia la contraseña.
        User::findOrFail($user->id)->changePassword('mar-azul-27');
        $this->app['auth']->forgetGuards();

        $this->get(route('student.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /**
     * @return array<string, string>
     */
    private function passwords(string $password): array
    {
        return ['password' => $password, 'password_confirmation' => $password];
    }
}
