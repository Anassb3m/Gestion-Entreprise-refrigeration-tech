<?php

namespace App\Policies;

use App\Models\Rapport;
use App\Models\User;

class RapportPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['manager', 'admin', 'technicien'], true);
    }

    public function view(User $user, Rapport $rapport): bool
    {
        if (in_array($user->role, ['manager', 'admin'], true)) {
            return true;
        }

        return $user->role === 'technicien'
            && $user->employe_id !== null
            && $rapport->technicians()
                ->where('employes.id', $user->employe_id)
                ->exists();
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['manager', 'admin', 'technicien'], true);
    }
}
