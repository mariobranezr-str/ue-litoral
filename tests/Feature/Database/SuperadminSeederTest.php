<?php

namespace Tests\Feature\Database;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class SuperadminSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['school.superadmin' => [
            'username' => 'director',
            'email' => 'director@example.com',
            'password' => 'clave-inicial-1',
        ]]);
    }

    public function test_it_creates_the_roles_and_the_superadmin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertEqualsCanonicalizing(
            array_column(Role::cases(), 'value'),
            RoleModel::pluck('name')->all(),
        );

        $user = User::sole();
        $this->assertSame('director', $user->username);
        $this->assertTrue($user->hasRole(Role::Superadmin));
        $this->assertTrue($user->refresh()->must_change_password);
        $this->assertTrue(Hash::check('clave-inicial-1', $user->password));
    }

    public function test_running_it_again_does_not_reset_the_account(): void
    {
        $this->seed(DatabaseSeeder::class);
        User::sole()->update(['username' => 'maria.lopez', 'password' => 'otra-contraseña']);

        $this->seed(DatabaseSeeder::class);

        $user = User::sole();
        $this->assertSame('maria.lopez', $user->username);
        $this->assertTrue(Hash::check('otra-contraseña', $user->password));
    }

    #[TestWith([null])]
    #[TestWith([''])]
    #[TestWith(['corta'])]
    public function test_it_requires_a_long_enough_password(?string $password): void
    {
        config(['school.superadmin.password' => $password]);

        $this->expectException(RuntimeException::class);

        $this->seed(DatabaseSeeder::class);
    }

    public function test_it_never_promotes_an_existing_account(): void
    {
        User::factory()->create(['username' => 'director']);

        $this->expectException(UniqueConstraintViolationException::class);

        $this->seed(DatabaseSeeder::class);
    }
}
