<?php

namespace App\Services;

use App\Models\CustomerSite;
use App\Models\Employe;
use App\Models\EquipmentAsset;
use App\Models\User;
use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WorkOrderService
{
    private const TRANSITIONS = [
        'new' => ['scheduled', 'canceled'],
        'scheduled' => ['in_progress', 'canceled'],
        'in_progress' => ['completed', 'canceled'],
        'completed' => [],
        'canceled' => [],
    ];

    public function create(array $attributes, User $actor): WorkOrder
    {
        return DB::transaction(function () use ($attributes, $actor): WorkOrder {
            $site = CustomerSite::query()->findOrFail($attributes['customer_site_id']);
            if (! empty($attributes['equipment_asset_id'])) {
                EquipmentAsset::query()
                    ->where('customer_site_id', $site->id)
                    ->findOrFail($attributes['equipment_asset_id']);
            }

            $workOrder = WorkOrder::create([
                'reference' => 'WO-'.Str::upper((string) Str::ulid()),
                ...$attributes,
                'created_by_user_id' => $actor->id,
                'status' => 'new',
            ]);
            $workOrder->events()->create([
                'actor_user_id' => $actor->id,
                'to_status' => 'new',
            ]);

            return $workOrder;
        });
    }

    public function schedule(
        WorkOrder $workOrder,
        int $employeeId,
        string $scheduledAt,
        User $actor
    ): WorkOrder {
        return DB::transaction(function () use ($workOrder, $employeeId, $scheduledAt, $actor): WorkOrder {
            $workOrder = WorkOrder::query()
                ->lockForUpdate()
                ->findOrFail($workOrder->id);

            if (! in_array($workOrder->status, ['new', 'scheduled'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Only new or scheduled work can be assigned or rescheduled.',
                ]);
            }

            Employe::query()->findOrFail($employeeId);
            $previousStatus = $workOrder->status;
            $workOrder->assigned_employee_id = $employeeId;
            $workOrder->scheduled_at = Carbon::parse(
                $scheduledAt,
                $actor->organization->timezone
            )->utc();
            $workOrder->status = 'scheduled';
            $workOrder->save();
            $workOrder->events()->create([
                'actor_user_id' => $actor->id,
                'from_status' => $previousStatus,
                'to_status' => 'scheduled',
                'notes' => $previousStatus === 'scheduled' ? 'Visit rescheduled.' : null,
            ]);

            return $workOrder;
        });
    }

    public function changeStatus(WorkOrder $workOrder, string $nextStatus, User $actor, ?string $notes): WorkOrder
    {
        return DB::transaction(function () use ($workOrder, $nextStatus, $actor, $notes): WorkOrder {
            $workOrder = WorkOrder::query()
                ->lockForUpdate()
                ->findOrFail($workOrder->id);
            $previousStatus = $workOrder->status;

            \Illuminate\Support\Facades\Gate::forUser($actor)->authorize('changeStatus', [$workOrder, $nextStatus]);
            if (! in_array($nextStatus, self::TRANSITIONS[$previousStatus] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => "Transition from {$previousStatus} to {$nextStatus} is not allowed.",
                ]);
            }

            if ($nextStatus === 'canceled' && $workOrder->parts()->exists()) {
                throw ValidationException::withMessages(['status' => 'Des pièces ont déjà été consommées sur cette intervention.']);
            }
            $workOrder->status = $nextStatus;
            $workOrder->completed_at = $nextStatus === 'completed' ? now() : null;
            $workOrder->save();
            $workOrder->events()->create([
                'actor_user_id' => $actor->id,
                'from_status' => $previousStatus,
                'to_status' => $nextStatus,
                'notes' => $notes,
            ]);

            return $workOrder;
        });
    }
}
