<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GradingScaleRequest;
use App\Http\Requests\Admin\SchoolYearRequest;
use App\Models\SchoolYear;
use App\Models\Term;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class SchoolYearController extends Controller
{
    public function edit(): Response
    {
        $year = SchoolYear::activeOrFail();

        return Inertia::render('admin/school-year', [
            'year' => [
                'name' => $year->name,
                'starts_on' => $year->starts_on->toDateString(),
                'ends_on' => $year->ends_on->toDateString(),
                'terms' => $year->terms->map(fn (Term $term) => [
                    'number' => $term->number,
                    'name' => $term->name,
                    'starts_on' => $term->starts_on->toDateString(),
                    'ends_on' => $term->ends_on->toDateString(),
                ]),
            ],
            'scale' => $year->gradingScale->only(['min_score', 'max_score', 'passing_score', 'decimals', 'rounding']),
            'canUpdateScale' => Gate::allows('updateGradingScale', SchoolYear::class),
        ]);
    }

    public function update(SchoolYearRequest $request): RedirectResponse
    {
        $year = SchoolYear::activeOrFail();

        DB::transaction(function () use ($request, $year) {
            $year->update($request->safe()->only(['starts_on', 'ends_on']));

            foreach ($year->terms as $term) {
                $term->update([
                    'starts_on' => $request->validated("term_{$term->number}_starts_on"),
                    'ends_on' => $request->validated("term_{$term->number}_ends_on"),
                ]);
            }
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.school_year.updated')]);

        return to_route('admin.school-year.edit');
    }

    public function updateGradingScale(GradingScaleRequest $request): RedirectResponse
    {
        SchoolYear::activeOrFail()->gradingScale->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.school_year.scale_updated')]);

        return to_route('admin.school-year.edit');
    }
}
