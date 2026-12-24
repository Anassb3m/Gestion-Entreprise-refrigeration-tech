<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkOrder;

class WorkOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['manager', 'technicien'], true);
    }

    public function view(User $user, WorkOrder $workOrder): bool
    {
        return $user->role === 'manager'
            || ($user->role === 'technicien'
                && $user->employe_id !== null
                && (int) $workOrder->assigned_employee_id === (int) $user->employe_id);
    }

    public function create(User $user): bool
    {
        return $user->role === 'manager';
    }

    public function schedule(User $user): bool
    {
        return $user->role === 'manager';
    }

    public function changeStatus(User $user, WorkOrder $workOrder, string $nextStatus): bool
    {
        if ($user->role === 'manager') {
            return true;
        }

        return $user->role === 'technicien'
            && $user->employe_id !== null
            && (int) $workOrder->assigned_employee_id === (int) $user->employe_id
            && in_array($nextStatus, ['in_progress', 'completed'], true);
    }
}
