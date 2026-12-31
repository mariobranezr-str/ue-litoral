<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SubjectColor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubjectRequest;
use App\Models\SchoolYear;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SubjectController extends Controller
{
    public function index(): Response
    {
        $year = SchoolYear::activeOrFail();

        return Inertia::render('admin/subjects', [
            'subjects' => Subject::query()
                ->withCount(['courseSubjects as courses_count' => fn (Builder $query) => $query
                    ->whereHas('course', fn (Builder $query) => $query->where('school_year_id', $year->id))])
                ->orderByDesc('is_active')
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'color', 'is_active']),
            'colors' => SubjectColor::cases(),
        ]);
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        Subject::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.subjects.created')]);

        return to_route('admin.subjects.index');
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.subjects.updated')]);

        return to_route('admin.subjects.index');
    }
}
