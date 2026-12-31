<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private const PANELS = ['admin.dashboard', 'teacher.dashboard', 'student.dashboard'];

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        foreach (['dashboard', ...self::PANELS] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    /**
     * @return array<string, array{Role, string, string}>
     */
    public static function homes(): array
    {
        return [
            'superadmin' => [Role::Superadmin, 'admin.dashboard', 'admin/dashboard'],
            'administrator' => [Role::Administrator, 'admin.dashboard', 'admin/dashboard'],
            'teacher' => [Role::Teacher, 'teacher.dashboard', 'teacher/dashboard'],
            'student' => [Role::Student, 'student.dashboard', 'student/dashboard'],
        ];
    }

    #[DataProvider('homes')]
    public function test_each_role_reaches_only_its_own_panel(Role $role, string $home, string $component): void
    {
        $this->actingAs(User::factory()->withRole($role)->withTwoFactor()->create());

        $this->get(route('dashboard'))->assertRedirect(route($home));
        $this->get(route($home))->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component($component)
            ->where('auth.role', $role->value));

        foreach (array_diff(self::PANELS, [$home]) as $other) {
            $this->get(route($other))->assertForbidden()->assertInertia(fn (Assert $page) => $page
                ->component('error')
                ->where('status', 403));
        }
    }

    public function test_an_account_without_role_has_no_panel(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['dashboard', ...self::PANELS] as $route) {
            $this->get(route($route))->assertForbidden();
        }
    }

    public function test_the_admin_panel_counts_active_accounts(): void
    {
        User::factory(3)->withRole(Role::Student)->create();
        User::factory()->withRole(Role::Student)->inactive()->create();
        User::factory(2)->withRole(Role::Teacher)->create();

        $this->actingAs(User::factory()->withRole(Role::Administrator)->withTwoFactor()->create())
            ->get(route('admin.dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('students', 3)
                ->where('teachers', 2)
                ->where('canSeeRiskReport', false));

        $this->actingAs(User::factory()->withRole(Role::Superadmin)->withTwoFactor()->create())
            ->get(route('admin.dashboard'))
            ->assertInertia(fn (Assert $page) => $page->where('canSeeRiskReport', true));
    }

    public function test_every_panel_route_requires_its_role(): void
    {
        $checked = 0;

        foreach (app('router')->getRoutes() as $route) {
            if (! preg_match('#^(admin|teacher|student)(/|$)#', $route->uri())) {
                continue;
            }

            $checked++;
            $this->assertStringContainsString('RoleMiddleware', implode(' ', $route->gatherMiddleware()), $route->uri());
        }

        $this->assertGreaterThanOrEqual(3, $checked);
    }
}
