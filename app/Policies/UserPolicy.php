<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;

/**
 * El superadmin gestiona administradores, docentes y estudiantes; la administración, solo
 * docentes y estudiantes. Nadie gestiona al superadmin ni a alguien de su propio rol, así que
 * tampoco puede desactivarse a sí mismo.
 */
class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $this->manageableRoles($actor) !== [];
    }

    public function create(User $actor): bool
    {
        return $this->viewAny($actor);
    }

    public function update(User $actor, User $user): bool
    {
        return in_array($user->role(), $this->manageableRoles($actor), true);
    }

    /**
     * Quitar el segundo factor debilita una cuenta del personal: queda solo para el superadmin.
     */
    public function resetTwoFactor(User $actor, User $user): bool
    {
        return $actor->role() === Role::Superadmin
            && $user->allowsTwoFactor()
            && $this->update($actor, $user);
    }

    /**
     * @return list<Role>
     */
    private function manageableRoles(User $actor): array
    {
        return $actor->role()?->manageableRoles() ?? [];
    }
}
