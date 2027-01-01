<?php

namespace Tests\Feature\Database;

use App\Models\Enrollment;
use App\Models\NewsPost;
use App\Models\SchoolProfile;
use App\Models\User;
use Database\Seeders\SchoolProfileSeeder;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResetDemoCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'school.demo' => true,
            'school.demo_password' => 'clave-de-ejemplo',
            'school.superadmin' => ['username' => 'director', 'email' => null, 'password' => 'clave-de-director'],
        ]);
    }

    public function test_it_restores_the_sample_school_in_production(): void
    {
        $this->app['env'] = 'production';

        // Una instalación vacía no tiene nada que perder.
        $this->artisan('demo:reset')->assertSuccessful();
        $this->assertSchool();

    }

    public function test_every_night_it_undoes_what_the_visitors_did(): void
    {
        $this->artisan('demo:reset')->assertSuccessful();

        NewsPost::query()->forceDelete();
        User::where('username', 'luis.rocha')->update(['name' => 'Otro nombre', 'is_active' => false]);
        User::factory()->create(['username' => 'visita']);

        $this->artisan('demo:reset', ['--no-interaction' => true])->assertSuccessful();

        $this->assertSchool();
        $this->assertSame('Luis Rocha', User::where('username', 'luis.rocha')->value('name'));
        $this->assertFalse(User::where('username', 'visita')->exists());
    }

    public function test_it_erases_nothing_with_the_demo_off(): void
    {
        $this->seed(SchoolProfileSeeder::class);
        SchoolProfile::query()->update(['is_demo' => true]);
        $user = User::factory()->create();
        config(['school.demo' => false]);

        $this->artisan('demo:reset')->assertFailed();

        $this->assertModelExists($user);
    }

    public function test_it_erases_nothing_in_a_base_that_is_not_a_demo(): void
    {
        $user = User::factory()->create();

        $this->artisan('demo:reset', ['--no-interaction' => true])->assertFailed();
        $this->artisan('demo:reset')->expectsConfirmation(
            sprintf('La base «%s» ya tiene 1 cuentas y no está marcada como demo. ¿Borrar TODO su contenido?', config('database.connections.pgsql.database')),
        )->assertFailed();

        $this->assertModelExists($user);
    }

    public function test_it_is_not_scheduled_with_the_demo_off(): void
    {
        $this->assertSame([], $this->app->make(Schedule::class)->events());
    }

    private function assertSchool(): void
    {
        $this->assertSame([642 + 38 + 2, 642, 3], [User::count(), Enrollment::count(), NewsPost::count()]);
        $this->assertTrue(SchoolProfile::query()->sole()->is_demo);
    }
}
