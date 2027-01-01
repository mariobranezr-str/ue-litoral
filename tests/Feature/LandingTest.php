<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\NewsPost;
use App\Models\SchoolProfile;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SchoolProfileSeeder;
use Database\Seeders\SchoolYear2027Seeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RoleSeeder::class, SchoolYear2027Seeder::class, SchoolProfileSeeder::class]);
    }

    public function test_anyone_sees_the_school_data(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('welcome')
                ->where('year', 2027)
                ->where('school.name', 'U.E. Litoral')
                ->where('school.motto', 'Estudiar y trabajar para construir el futuro')
                ->missing('school.currency'));
    }

    public function test_the_figures_are_counted_in_the_database(): void
    {
        $this->assertFigures(['students' => 0, 'teachers' => 0, 'courses' => 0, 'years' => 42]);

        $course = Course::factory()->create();
        Course::factory()->create(['parallel' => 'B']);
        Teacher::factory()->create();
        $this->enroll($course, 'active');
        $this->enroll($course, 'active');
        $this->enroll($course, 'withdrawn');

        $this->assertFigures(['students' => 2, 'teachers' => 1, 'courses' => 2, 'years' => 42]);
    }

    public function test_it_works_without_an_active_school_year(): void
    {
        SchoolYear::query()->update(['is_active' => false]);
        $this->travelTo('2030-06-01');

        $this->assertFigures(['students' => null, 'teachers' => 0, 'courses' => null, 'years' => 45]);
    }

    public function test_it_shows_the_three_latest_published_news(): void
    {
        foreach (['2027-02-01', '2027-03-23', '2027-04-05', '2027-05-10', '2027-06-10', '2027-07-10'] as $date) {
            $this->publish($date);
        }

        NewsPost::query()->where('slug', '2027-06-10')->update(['is_published' => false]);
        NewsPost::query()->where('slug', '2027-07-10')->sole()->delete();

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->has('news', 3)
            ->where('news.0.date', '10 de mayo de 2027')
            ->where('news.1.date', '5 de abril de 2027')
            ->where('news.2.date', '23 de marzo de 2027')
            ->missing('news.0.author_id'));
    }

    public function test_without_school_data_it_shows_the_defaults_and_warns_once(): void
    {
        SchoolProfile::query()->delete();
        Log::spy();

        foreach (range(1, 2) as $visit) {
            $this->get(route('home'))->assertOk()->assertInertia(fn (Assert $page) => $page
                ->where('school.name', 'U.E. Litoral')
                ->where('school.founded_year', 1985)
                ->where('figures.years', 42));
        }

        Log::shouldHaveReceived('warning')->once();
        $this->assertSame(0, SchoolProfile::count());
    }

    public function test_the_school_has_a_single_profile(): void
    {
        $this->seed(SchoolProfileSeeder::class);
        $this->assertSame(1, SchoolProfile::count());

        $this->expectException(UniqueConstraintViolationException::class);
        SchoolProfile::current()->replicate()->save();
    }

    /**
     * @param  array{students: int|null, teachers: int, courses: int|null, years: int}  $figures
     */
    private function assertFigures(array $figures): void
    {
        $this->get(route('home'))->assertOk()->assertInertia(fn (Assert $page) => $page->where('figures', $figures));
    }

    private function enroll(Course $course, string $status): void
    {
        Enrollment::forceCreate([
            'student_id' => Student::factory()->create()->id,
            'course_id' => $course->id,
            'school_year_id' => $course->school_year_id,
            'enrolled_on' => '2027-01-15',
            'status' => $status,
            'created_by' => User::factory()->create()->id,
        ]);
    }

    private function publish(string $date): void
    {
        NewsPost::create([
            'title' => "Noticia del {$date}",
            'slug' => $date,
            'excerpt' => 'Resumen',
            'body' => 'Texto',
            'published_at' => $date,
            'is_published' => true,
            'author_id' => User::factory()->create()->id,
        ]);
    }
}
