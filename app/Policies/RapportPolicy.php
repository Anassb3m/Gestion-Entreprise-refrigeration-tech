<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Rapport;

class RapportPolicy
{
    /**
     * Determine whether the user can view any rapports.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'manager' || $user->role === 'admin';
    }

    /**
     * Determine whether the user can view a rapport.
     */
    public function view(User $user, Rapport $rapport = null): bool
    {
        return $user->role === 'manager' || $user->role === 'admin';
    }

    /**
     * Determine whether the user can create rapports.
     */
    public function create(User $user): bool
    {
        return $user->role === 'manager' || $user->role === 'admin' || $user->role === 'technicien';
    }
}
