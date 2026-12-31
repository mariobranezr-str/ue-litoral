<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\CourseSubject;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        return Inertia::render('teacher/dashboard', [
            'courses' => $request->user()->teacher?->currentAssignments()->map(fn (CourseSubject $item) => [
                'id' => $item->id,
                'subject' => $item->subject->name,
                'color' => $item->subject->color,
                'course' => $item->course->shortName(),
                'weekly_hours' => $item->weekly_hours,
            ]) ?? [],
        ]);
    }
}
