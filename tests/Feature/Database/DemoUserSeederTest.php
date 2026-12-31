<?php

namespace Tests\Feature\Database;

use App\Enums\Role;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DemoUserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_one_account_per_role_once(): void
    {
        config(['school.demo_password' => 'clave-de-ejemplo']);

        $this->seed(DemoUserSeeder::class);
        User::where('username', 'ana.quispe')->sole()->changePassword('otra-clave');
        $hash = User::where('username', 'ana.quispe')->value('password');
        $this->seed(DemoUserSeeder::class);

        $this->assertSame(3, User::count());
        $this->assertSame($hash, User::where('username', 'ana.quispe')->value('password'));
        $this->assertSame(1, Student::count());
        $this->assertSame(1, Teacher::count());
        $this->assertSame(Role::Teacher, User::where('username', 'luis.rocha')->sole()->role());
    }

    public function test_it_needs_a_password(): void
    {
        config(['school.demo_password' => null]);

        $this->expectException(RuntimeException::class);
        $this->seed(DemoUserSeeder::class);
    }

    public function test_it_refuses_to_run_outside_local(): void
    {
        config(['school.demo_password' => 'clave-de-ejemplo']);
        $this->app['env'] = 'production';

        try {
            $this->app->make(DemoUserSeeder::class)->run();
            $this->fail('Debió negarse.');
        } catch (RuntimeException) {
            $this->assertSame(0, User::count());
        }
    }
}
