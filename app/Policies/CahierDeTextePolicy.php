<?php

namespace App\Policies;

use App\Models\CahierDeTexte;
use App\Models\User;

class CahierDeTextePolicy
{
    /**
     * Helper to detect admin role in a tolerant way.
     */
    protected function isAdmin($user): bool
    {
        if (method_exists($user, 'hasRole')) {
            if ($user->hasRole('Admin') || $user->hasRole('admin')) return true;
        }
        if (method_exists($user, 'isAdmin')) {
            return (bool) $user->isAdmin();
        }
        return false;
    }
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return (bool) $user;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CahierDeTexte $cahier): bool
    {
        if ($this->isAdmin($user)) return true;
        return $user->enseignant && $user->enseignant->id === $cahier->enseignant_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return (bool) $user->enseignant || $this->isAdmin($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CahierDeTexte $cahier): bool
    {
        if ($this->isAdmin($user)) return true;
        return $user->enseignant && $user->enseignant->id === $cahier->enseignant_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CahierDeTexte $cahier): bool
    {
        if ($this->isAdmin($user)) return true;
        return $user->enseignant && $user->enseignant->id === $cahier->enseignant_id;
    }
}
