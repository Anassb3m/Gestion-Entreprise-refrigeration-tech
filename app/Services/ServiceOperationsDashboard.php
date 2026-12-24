<?php

namespace App\Services;

use App\Models\User;
use App\Models\WorkOrder;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;

class ServiceOperationsDashboard
{
    public function forManager(User $manager): array
    {
        if ($manager->role !== 'manager') {
            throw new AuthorizationException;
        }

        $organization = $manager->organization;
        if ($organization === null) {
            throw new AuthorizationException;
        }

        $timezone = $organization->timezone;
        $localNow = CarbonImmutable::now($timezone);
        $utcNow = $localNow->utc();
        $todayEnd = $localNow->endOfDay()->utc();
        $activeStatuses = ['new', 'scheduled', 'in_progress'];

        return [
            'timezone' => $timezone,
            'counts' => [
                'unassigned' => WorkOrder::query()
                    ->where('status', 'new')
                    ->whereNull('assigned_employee_id')
                    ->count(),
                'scheduled_today' => WorkOrder::query()
                    ->where(function ($query) use ($utcNow, $todayEnd): void {
                        $query->where('status', 'in_progress')
                            ->orWhere(function ($query) use ($utcNow, $todayEnd): void {
                                $query->where('status', 'scheduled')
                                    ->whereBetween('scheduled_at', [$utcNow, $todayEnd]);
                            });
                    })
                    ->count(),
                'overdue' => WorkOrder::query()
                    ->where('status', 'scheduled')
                    ->where('scheduled_at', '<', $utcNow)
                    ->count(),
                'in_progress' => WorkOrder::query()
                    ->where('status', 'in_progress')
                    ->count(),
                'completed_without_report' => WorkOrder::query()
                    ->where('status', 'completed')
                    ->whereDoesntHave('rapports')
                    ->count(),
                'emergency_open' => WorkOrder::query()
                    ->where('priority', 'emergency')
                    ->whereIn('status', $activeStatuses)
                    ->count(),
            ],
            'priority_work_orders' => WorkOrder::query()
                ->with(['site.client', 'assignedEmployee'])
                ->whereIn('status', $activeStatuses)
                ->where(function ($query) use ($utcNow): void {
                    $query->where('priority', 'emergency')
                        ->orWhere(function ($query) use ($utcNow): void {
                            $query->where('status', 'scheduled')
                                ->where('scheduled_at', '<', $utcNow);
                        });
                })
                ->orderByRaw("CASE WHEN priority = 'emergency' THEN 0 ELSE 1 END")
                ->orderBy('scheduled_at')
                ->limit(8)
                ->get(),
            'missing_reports' => WorkOrder::query()
                ->with(['site.client', 'assignedEmployee'])
                ->where('status', 'completed')
                ->whereDoesntHave('rapports')
                ->orderBy('completed_at')
                ->limit(3)
                ->get(),
            'today_work_orders' => WorkOrder::query()
                ->with(['site.client', 'assignedEmployee'])
                ->where(function ($query) use ($utcNow, $todayEnd): void {
                    $query->where('status', 'in_progress')
                        ->orWhere(function ($query) use ($utcNow, $todayEnd): void {
                            $query->where('status', 'scheduled')
                                ->whereBetween('scheduled_at', [$utcNow, $todayEnd]);
                        });
                })
                ->orderBy('scheduled_at')
                ->limit(8)
                ->get(),
        ];
    }
}
