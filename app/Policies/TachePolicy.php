<?php

namespace App\Policies;

use App\Models\Tache;
use App\Models\User;

class TachePolicy
{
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
    public function viewAny(User $user): bool
    {
        return (bool) $user;
    }

    public function view(User $user, Tache $tache): bool
    {
        if ($this->isAdmin($user)) return true;
        return $user->enseignant && $user->enseignant->id === $tache->enseignant_id;
    }

    public function create(User $user): bool
    {
        return (bool) $user->enseignant || $this->isAdmin($user);
    }

    public function update(User $user, Tache $tache): bool
    {
        if ($this->isAdmin($user)) return true;
        return $user->enseignant && $user->enseignant->id === $tache->enseignant_id;
    }

    public function delete(User $user, Tache $tache): bool
    {
        if ($this->isAdmin($user)) return true;
        return $user->enseignant && $user->enseignant->id === $tache->enseignant_id;
    }
}
