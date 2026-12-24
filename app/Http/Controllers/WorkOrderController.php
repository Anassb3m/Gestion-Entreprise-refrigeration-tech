<?php

namespace App\Http\Controllers;

use App\Models\CustomerSite;
use App\Models\Employe;
use App\Models\EquipmentAsset;
use App\Models\WorkOrder;
use App\Rules\EquipmentAssetAtSite;
use App\Rules\ExistsInCurrentOrganization;
use App\Services\WorkOrderService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function __construct(private WorkOrderService $workOrders) {}

    public function index(): View
    {
        $this->authorize('viewAny', WorkOrder::class);
        $user = request()->user();
        $filters = request()->validate([
            'status' => ['nullable', Rule::in(WorkOrder::STATUSES)],
            'priority' => ['nullable', Rule::in(['low', 'normal', 'high', 'emergency'])],
            'search' => ['nullable', 'string', 'max:100'],
            'assignment' => ['nullable', Rule::in(['unassigned'])],
            'active' => ['nullable', Rule::in(['1'])],
            'date' => ['nullable', Rule::in(['today', 'overdue'])],
            'report' => ['nullable', Rule::in(['missing'])],
        ]);
        $query = WorkOrder::query()
            ->with(['site.client', 'asset', 'assignedEmployee'])
            ->latest();

        if ($user->role === 'technicien') {
            $query->where('assigned_employee_id', $user->employe_id ?? 0)
                ->reorder()
                ->orderByRaw("CASE status WHEN 'in_progress' THEN 0 WHEN 'scheduled' THEN 1 ELSE 2 END")
                ->orderBy('scheduled_at')
                ->orderBy('id');
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }
        if (($filters['assignment'] ?? null) === 'unassigned') {
            $query->whereNull('assigned_employee_id');
        }
        if (($filters['active'] ?? null) === '1') {
            $query->whereIn('status', ['new', 'scheduled', 'in_progress']);
        }
        if (($filters['report'] ?? null) === 'missing') {
            $query->where('status', 'completed')->whereDoesntHave('rapports');
        }
        if (($filters['date'] ?? null) === 'overdue') {
            $query->where('status', 'scheduled')
                ->where('scheduled_at', '<', now('UTC'));
        } elseif (($filters['date'] ?? null) === 'today') {
            $localNow = Carbon::now($user->organization->timezone);
            $todayEnd = $localNow->copy()->endOfDay()->utc();
            $utcNow = $localNow->copy()->utc();
            $query->where(function ($query) use ($utcNow, $todayEnd): void {
                $query->where('status', 'in_progress')
                    ->orWhere(function ($query) use ($utcNow, $todayEnd): void {
                        $query->where('status', 'scheduled')
                            ->whereBetween('scheduled_at', [$utcNow, $todayEnd]);
                    });
            });
        }
        if (! empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where('reference', 'like', $like)
                    ->orWhere('title', 'like', $like)
                    ->orWhereHas('site.client', fn ($client) => $client->where('nom', 'like', $like))
                    ->orWhereHas('site', fn ($site) => $site->where('name', 'like', $like))
                    ->orWhereHas('asset', fn ($asset) => $asset->where('serial_number', 'like', $like));
            });
        }

        return view('work_orders.index', [
            'workOrders' => $query->paginate(20)->withQueryString(),
            'organizationTimezone' => $user->organization->timezone,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', WorkOrder::class);

        return view('work_orders.create', [
            'sites' => CustomerSite::query()->with('client')->orderBy('name')->get(),
            'assets' => EquipmentAsset::query()->with('site')->orderBy('asset_type')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', WorkOrder::class);
        $validated = $request->validate([
            'customer_site_id' => ['required', new ExistsInCurrentOrganization('customer_sites')],
            'equipment_asset_id' => [
                'nullable',
                new EquipmentAssetAtSite((int) $request->input('customer_site_id')),
            ],
            'category' => ['required', 'in:corrective,maintenance,installation,inspection'],
            'priority' => ['required', 'in:low,normal,high,emergency'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $workOrder = $this->workOrders->create($validated, $request->user());

        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Intervention créée.');
    }

    public function show(WorkOrder $workOrder): View
    {
        $this->authorize('view', $workOrder);
        $workOrder->load([
            'site.client',
            'asset',
            'assignedEmployee',
            'events.actor',
            'parts',
            'rapports.client',
            'rapports.technicians',
        ]);

        return view('work_orders.show', [
            'workOrder' => $workOrder,
            'articles' => $workOrder->status === 'in_progress' ? \App\Models\Article::where('quantite', '>', 0)->whereNotIn('id', $workOrder->parts->pluck('article_id'))->orderBy('designation')->get() : collect(),
            'employees' => request()->user()->role === 'manager'
                ? Employe::query()->orderBy('nom')->get()
                : collect(),
            'allowedNextStatuses' => $this->allowedNextStatuses($workOrder),
            'organizationTimezone' => request()->user()->organization->timezone,
        ]);
    }

    public function schedule(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $this->authorize('schedule', $workOrder);
        $validated = $request->validate([
            'assigned_employee_id' => ['required', new ExistsInCurrentOrganization('employes')],
            'scheduled_at' => ['required', 'date'],
        ]);
        $scheduledAt = Carbon::parse(
            $validated['scheduled_at'],
            $request->user()->organization->timezone
        );

        if ($scheduledAt->isPast()) {
            throw ValidationException::withMessages([
                'scheduled_at' => 'The scheduled visit must be in the future.',
            ]);
        }

        $this->workOrders->schedule(
            $workOrder,
            (int) $validated['assigned_employee_id'],
            $scheduledAt->toDateTimeString(),
            $request->user()
        );

        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Visite planifiée.');
    }

    public function changeStatus(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:in_progress,completed,canceled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $this->authorize('changeStatus', [$workOrder, $validated['status']]);

        $this->workOrders->changeStatus(
            $workOrder,
            $validated['status'],
            $request->user(),
            $validated['notes'] ?? null
        );

        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Statut mis à jour.');
    }

    private function allowedNextStatuses(WorkOrder $workOrder): array
    {
        $statuses = match ($workOrder->status) {
            'scheduled' => ['in_progress', 'canceled'],
            'in_progress' => ['completed', 'canceled'],
            'new' => ['canceled'],
            default => [],
        };

        return array_values(array_filter(
            $statuses,
            fn (string $status): bool => request()->user()->can('changeStatus', [$workOrder, $status])
        ));
    }
}
