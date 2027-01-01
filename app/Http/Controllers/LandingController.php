<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;
use App\Models\SchoolProfile;
use App\Models\SchoolYear;
use App\Services\SchoolFigures;
use App\Support\Format;
use Inertia\Inertia;
use Inertia\Response;

class LandingController extends Controller
{
    private const NEWS = 3;

    /**
     * Página pública: solo salen totales y datos del colegio, nunca de una persona.
     */
    public function __invoke(SchoolFigures $figures): Response
    {
        $school = SchoolProfile::current();
        $year = SchoolYear::active();
        $calendarYear = $year->starts_on->year ?? today()->year;

        return Inertia::render('welcome', [
            'school' => $school->only(['name', 'motto', 'founded_year', 'address', 'phone', 'contact_email']),
            'year' => $calendarYear,
            'figures' => [
                ...$figures->for($year),
                'years' => $calendarYear - $school->founded_year,
            ],
            'news' => NewsPost::query()
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(self::NEWS)
                ->get()
                ->map(fn (NewsPost $post) => [
                    'id' => $post->id,
                    'title' => $post->title,
                    'excerpt' => $post->excerpt,
                    'date' => Format::date($post->published_at),
                ]),
        ]);
    }
}
