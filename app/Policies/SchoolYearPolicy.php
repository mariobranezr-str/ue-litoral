<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;

class SchoolYearPolicy extends AcademicPolicy
{
    /**
     * La escala decide quién aprueba: la cambia solo quien configura la U.E. (brief §3).
     */
    public function updateGradingScale(User $actor): bool
    {
        return $actor->role() === Role::Superadmin;
    }
}
