<?php

namespace App\Policies;

use App\Models\User;

/**
 * El superadmin y la administración llevan la gestión académica (brief §3 y §5).
 */
abstract class AcademicPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->role()?->isAdministration() ?? false;
    }

    public function create(User $actor): bool
    {
        return $this->viewAny($actor);
    }

    public function update(User $actor): bool
    {
        return $this->viewAny($actor);
    }

    public function delete(User $actor): bool
    {
        return $this->viewAny($actor);
    }
}
