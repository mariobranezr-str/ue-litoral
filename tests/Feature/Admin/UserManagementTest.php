<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    private function actingAsRole(Role $role): User
    {
        $user = User::factory()->withRole($role)->withTwoFactor()->create(['name' => 'Quien Gestiona']);
        $this->actingAs($user);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function store(array $data): TestResponse
    {
        return $this->post(route('admin.users.store'), ['name' => 'Ana Quispe', 'username' => 'ana.quispe', ...$data]);
    }

    public function test_a_student_account_is_created_with_profile_and_initial_password(): void
    {
        $this->actingAsRole(Role::Administrator);

        $response = $this->store([
            'role' => 'student',
            'username' => 'Ana.Quispe',
            'birth_date' => '2014-05-20',
            'guardian_name' => 'Rosa Mamani',
            'guardian_phone' => '71234567',
        ]);

        $user = User::where('username', 'ana.quispe')->sole();
        $response->assertRedirect(route('admin.users.edit', $user));
        $this->assertSame(Role::Student, $user->role());
        $this->assertTrue($user->must_change_password);
        $this->assertSame(sprintf('EST-%05d', $user->id), $user->student?->student_code);
        $this->assertSame('2014-05-20', $user->student->birth_date?->toDateString());

        $password = session('inertia.flash_data')['credentials']['password'];
        $this->assertGreaterThanOrEqual(Role::STUDENT_PASSWORD_LENGTH, strlen($password));
        $this->assertTrue(Hash::check($password, $user->password));

        // Se muestra al guardar y no vuelve a aparecer.
        $this->get(route('admin.users.edit', $user))->assertOk()->assertSee($password);
        $this->get(route('admin.users.edit', $user))->assertOk()->assertDontSee($password);
    }

    public function test_staff_accounts_get_a_longer_password_and_their_own_profile(): void
    {
        $this->actingAsRole(Role::Superadmin);

        $this->store(['role' => 'teacher', 'email' => 'Ana@Example.com', 'hired_on' => now()->addMonth()->toDateString()])
            ->assertSessionHasNoErrors();
        $this->store(['role' => 'administrator', 'username' => 'secretaria'])->assertSessionHasNoErrors();

        $teacher = User::where('username', 'ana.quispe')->sole();
        $this->assertSame('ana@example.com', $teacher->email);
        $this->assertSame(sprintf('DOC-%05d', $teacher->id), $teacher->teacher?->employee_code);
        $this->assertSame(1, Teacher::count());
        $this->assertSame(0, Student::count());
        $this->assertGreaterThanOrEqual(
            Role::STAFF_PASSWORD_LENGTH,
            strlen(session('inertia.flash_data')['credentials']['password']),
        );
    }

    /**
     * La contraseña inicial pasa un momento por la sesión, que se guarda en la base de datos.
     */
    public function test_sessions_are_encrypted(): void
    {
        $this->assertTrue(config('session.encrypt'));
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidData(): array
    {
        return [
            'usuario con arroba' => [['role' => 'student', 'username' => 'ana@quispe'], 'username'],
            'usuario con tilde' => [['role' => 'student', 'username' => 'josé.quispe'], 'username'],
            'usuario repetido, en mayúsculas' => [['role' => 'student', 'username' => 'TOMADO'], 'username'],
            'correo de estudiante' => [['role' => 'student', 'email' => 'ana@example.com'], 'email'],
            'nacimiento futuro' => [['role' => 'student', 'birth_date' => '2999-01-01'], 'birth_date'],
            'teléfono inválido' => [['role' => 'student', 'guardian_phone' => 'llamar a Rosa'], 'guardian_phone'],
            'rol inexistente' => [['role' => 'director'], 'role'],
            'sin rol' => [[], 'role'],
            'rol que no puede crear' => [['role' => 'administrator'], 'role'],
            'superadmin' => [['role' => 'superadmin'], 'role'],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    #[DataProvider('invalidData')]
    public function test_invalid_accounts_are_rejected(array $data, string $field): void
    {
        $this->actingAsRole(Role::Administrator);
        User::factory()->create(['username' => 'tomado']);

        $this->store($data)->assertSessionHasErrors($field);
        $this->assertSame(2, User::count());
    }

    public function test_nobody_can_create_another_superadmin(): void
    {
        $this->actingAsRole(Role::Superadmin);

        $this->store(['role' => 'superadmin'])->assertSessionHasErrors('role');
    }

    /**
     * @return array<string, array{Role, Role, bool}>
     */
    public static function permissions(): array
    {
        return [
            'superadmin a superadmin' => [Role::Superadmin, Role::Superadmin, false],
            'superadmin a administración' => [Role::Superadmin, Role::Administrator, true],
            'superadmin a docente' => [Role::Superadmin, Role::Teacher, true],
            'superadmin a estudiante' => [Role::Superadmin, Role::Student, true],
            'administración a superadmin' => [Role::Administrator, Role::Superadmin, false],
            'administración a administración' => [Role::Administrator, Role::Administrator, false],
            'administración a docente' => [Role::Administrator, Role::Teacher, true],
            'administración a estudiante' => [Role::Administrator, Role::Student, true],
            'docente a estudiante' => [Role::Teacher, Role::Student, false],
            'estudiante a estudiante' => [Role::Student, Role::Student, false],
        ];
    }

    #[DataProvider('permissions')]
    public function test_every_action_respects_the_role_hierarchy(Role $actor, Role $target, bool $allowed): void
    {
        $this->actingAsRole($actor);
        $user = User::factory()->withRole($target)->withTwoFactor()->create();
        $hash = $user->password;

        $edit = $this->get(route('admin.users.edit', $user));
        $actions = [
            $this->put(route('admin.users.update', $user), ['name' => 'Otro Nombre', 'username' => 'otro.nombre']),
            $this->put(route('admin.users.status', $user), ['is_active' => false]),
            $this->post(route('admin.users.password', $user)),
        ];
        $user->refresh();

        if ($allowed) {
            $edit->assertOk();
            foreach ($actions as $response) {
                $response->assertRedirect(route('admin.users.edit', $user));
            }
            $this->assertSame('otro.nombre', $user->username);
            $this->assertFalse($user->is_active);
            $this->assertNotSame($hash, $user->password);

            return;
        }

        foreach ([$edit, ...$actions] as $response) {
            $response->assertForbidden();
        }
        $this->assertNotSame('otro.nombre', $user->username);
        $this->assertTrue($user->is_active);
        $this->assertSame($hash, $user->password);
    }

    public function test_nobody_manages_their_own_account_here(): void
    {
        foreach ([Role::Superadmin, Role::Administrator] as $role) {
            $self = $this->actingAsRole($role);

            $this->put(route('admin.users.status', $self), ['is_active' => false])->assertForbidden();
            $this->delete(route('admin.users.two-factor', $self))->assertForbidden();
            $this->assertTrue($self->refresh()->is_active);
        }
    }

    public function test_only_the_superadmin_resets_two_factor(): void
    {
        $administrator = User::factory()->withRole(Role::Administrator)->withTwoFactor()->create();
        $teacher = User::factory()->withRole(Role::Teacher)->withTwoFactor()->create();

        $this->actingAsRole(Role::Administrator);
        foreach ([$administrator, $teacher] as $user) {
            $this->delete(route('admin.users.two-factor', $user))->assertForbidden();
            $this->assertNotNull($user->refresh()->two_factor_secret);
        }
        $this->assertCanResetTwoFactor($teacher, false);

        $this->actingAsRole(Role::Superadmin);
        $this->assertCanResetTwoFactor($administrator, true);
        foreach ([$administrator, $teacher] as $user) {
            $this->delete(route('admin.users.two-factor', $user))->assertRedirect();
            $this->assertNull($user->refresh()->two_factor_secret);
        }
        $this->assertCanResetTwoFactor($administrator, false);
    }

    private function assertCanResetTwoFactor(User $user, bool $expected): void
    {
        $this->get(route('admin.users.edit', $user))
            ->assertInertia(fn (Assert $page) => $page->where('canResetTwoFactor', $expected));
    }

    public function test_editing_keeps_role_code_status_and_password(): void
    {
        $this->actingAsRole(Role::Administrator);
        $student = Student::factory()->create();
        $user = $student->user;

        $this->put(route('admin.users.update', $user), [
            'name' => 'Ana Quispe',
            'username' => $user->username,
            'role' => 'administrator',
            'student_code' => 'OTRO',
            'is_active' => false,
            'guardian_name' => '',
            'guardian_phone' => '',
            'birth_date' => '',
        ])->assertSessionHasNoErrors();

        $fresh = User::findOrFail($user->id);
        $this->assertSame('Ana Quispe', $fresh->name);
        $this->assertSame(Role::Student, $fresh->role());
        $this->assertTrue($fresh->is_active);
        $this->assertSame($user->password, $fresh->password);
        $this->assertSame($student->student_code, $fresh->student?->student_code);
        $this->assertNull($fresh->student->guardian_name);
        $this->assertNull($fresh->student->birth_date);
    }

    public function test_resetting_a_password_forces_a_change_and_voids_recovery_links(): void
    {
        $this->actingAsRole(Role::Administrator);
        $user = Teacher::factory()->create()->user;
        $token = Password::createToken($user);

        $this->post(route('admin.users.password', $user))->assertRedirect();

        $password = session('inertia.flash_data')['credentials']['password'];
        $user->refresh();
        $this->assertTrue(Hash::check($password, $user->password));
        $this->assertTrue($user->must_change_password);
        $this->assertFalse(Password::tokenExists($user, $token));
    }

    public function test_a_deactivated_account_cannot_log_in_until_it_is_activated(): void
    {
        $user = Student::factory()->create()->user;

        foreach ([false, true] as $active) {
            $this->actingAsRole(Role::Administrator);
            $this->put(route('admin.users.status', $user), ['is_active' => $active])->assertRedirect();
            $this->post(route('logout'));
            $this->post(route('login.store'), ['username' => $user->username, 'password' => 'password']);

            $active ? $this->assertAuthenticatedAs($user) : $this->assertGuest();
        }
    }

    /**
     * @param  array<string, string>  $filters
     * @return list<string>
     */
    private function listed(array $filters = []): array
    {
        $names = [];

        $this->get(route('admin.users.index', $filters))->assertOk()
            ->assertInertia(function (Assert $page) use (&$names) {
                $names = array_column($page->toArray()['props']['users']['data'], 'name');
            });

        return $names;
    }

    public function test_the_list_shows_only_manageable_accounts_and_filters_them(): void
    {
        $student = User::factory()->withRole(Role::Student)->create(['name' => 'José Ñuflo', 'username' => 'jose']);
        $code = Student::factory()->for($student)->create()->student_code;
        $teacher = User::factory()->withRole(Role::Teacher)->inactive()->create(['name' => 'Luis Rocha', 'username' => 'luis_x']);
        Teacher::factory()->for($teacher)->create();
        User::factory()->withRole(Role::Administrator)->withInitialPassword()->create(['name' => 'Secretaría', 'username' => 'secretaria']);

        $this->actingAsRole(Role::Administrator);
        $this->assertSame(['José Ñuflo', 'Luis Rocha'], $this->listed());
        // Pedir un rol que no gestiona no lo muestra.
        $this->assertSame(['José Ñuflo', 'Luis Rocha'], $this->listed(['role' => 'administrator']));

        $this->actingAsRole(Role::Superadmin);
        $this->assertContains('Secretaría', $this->listed());
        $this->assertSame(['José Ñuflo'], $this->listed(['search' => 'JOSE nuflo']));
        $this->assertSame(['José Ñuflo'], $this->listed(['search' => 'ñuflo']));
        $this->assertSame(['José Ñuflo'], $this->listed(['search' => $code]));
        $this->assertSame(['Luis Rocha'], $this->listed(['search' => '_']));
        $this->assertSame(['Luis Rocha'], $this->listed(['status' => 'inactive']));
        $this->assertSame(['Secretaría'], $this->listed(['status' => 'pending']));
        $this->assertSame([], $this->listed(['role' => 'student', 'search' => 'Rocha']));
    }

    public function test_the_list_is_paginated_and_keeps_the_filters(): void
    {
        $this->actingAsRole(Role::Administrator);
        User::factory(21)->withRole(Role::Student)->create();

        $this->get(route('admin.users.index', ['role' => 'student']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('users.data', 20)
                ->where('users.total', 21)
                ->where('users.next_page_url', fn (string $url) => str_contains($url, 'role=student') && str_contains($url, 'page=2')));
    }
}
