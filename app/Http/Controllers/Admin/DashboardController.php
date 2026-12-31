<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\SchoolYear;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $year = SchoolYear::active();

        return Inertia::render('admin/dashboard', [
            'term' => $year?->currentTerm()?->name,
            'courses' => $year?->courses()->count(),
            'students' => $this->activeAccounts(Role::Student),
            'teachers' => $this->activeAccounts(Role::Teacher),
            // El reporte de IA es solo para el director (brief §5 y §9).
            'canSeeRiskReport' => $request->user()->role() === Role::Superadmin,
        ]);
    }

    private function activeAccounts(Role $role): int
    {
        return User::query()
            ->where('is_active', true)
            ->whereHas('roles', fn (Builder $query) => $query->where('name', $role->value))
            ->count();
    }
}
