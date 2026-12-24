<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Employe;
use App\Models\Rapport;
use App\Models\WorkOrder;
use App\Rules\ExistsInCurrentOrganization;
use App\Support\CurrentOrganization;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class RapportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        Gate::authorize('viewAny', Rapport::class);
        $query = Rapport::with(['client', 'technicians', 'creator', 'creatorUser', 'workOrder'])
            ->latest();

        if ($user->role === 'technicien') {
            $query->whereHas('technicians', function ($technicians) use ($user): void {
                $technicians->where('employes.id', $user->employe_id ?? 0);
            });
        }

        return view('rapport.index', ['rapports' => $query->get()]);
    }

    public function show($id)
    {
        $rapport = Rapport::with([
            'client',
            'technicians',
            'creator',
            'creatorUser',
            'workOrder',
        ])->findOrFail($id);
        Gate::authorize('view', $rapport);

        return view('rapport.show', compact('rapport'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        Gate::authorize('create', Rapport::class);
        if (! in_array($user->role, ['manager', 'admin', 'technicien'], true)) {
            abort(403);
        }

        $workOrderQuery = WorkOrder::query()
            ->where('status', '!=', 'canceled')
            ->with(['site.client', 'assignedEmployee']);
        if ($user->role === 'technicien') {
            $workOrderQuery->where('assigned_employee_id', $user->employe_id ?? 0);
        }
        $selectedWorkOrder = $request->filled('work_order_id')
            ? (clone $workOrderQuery)->findOrFail($request->integer('work_order_id'))
            : null;

        $clients = Client::query()->orderBy('nom')->get();
        $technicians = Employe::query()->orderBy('nom')->get();
        $workOrders = $workOrderQuery->orderByDesc('scheduled_at')->get();
        $reasons = ['Maintenance', 'Réparation', 'Installation', 'Autre'];
        $components = ['Régulateur', 'Circuit froid', 'Compresseur', 'Evaporateur', 'Condenseur', 'Autre'];

        return view('rapport.create', compact(
            'clients',
            'technicians',
            'workOrders',
            'selectedWorkOrder',
            'reasons',
            'components'
        ));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Rapport::class);
        $user = $request->user();
        $rules = [
            'client_id' => ['required', new ExistsInCurrentOrganization('clients')],
            'work_order_id' => [
                $user->role === 'technicien' ? 'required' : 'nullable',
                new ExistsInCurrentOrganization('work_orders'),
            ],
            'start_date' => 'required|date',
            'end_time' => 'required',
            'reason' => 'required|string',
            'components' => 'nullable|array',
            'work_report' => 'nullable|string',
            'materials' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'photo' => 'nullable|image|max:10240',
            'acknowledged_by' => 'nullable|string|max:150',
        ];
        if ($user->role !== 'technicien') {
            $rules['technicians'] = ['required', 'array', 'min:1'];
            $rules['technicians.*'] = [
                'required',
                'integer',
                'distinct',
                new ExistsInCurrentOrganization('employes'),
            ];
        }
        $validated = $request->validate($rules);

        $workOrder = null;
        if (! empty($validated['work_order_id'])) {
            $workOrder = WorkOrder::query()->with('site')->findOrFail($validated['work_order_id']);
            Gate::authorize('view', $workOrder);

            if ($workOrder->status === 'canceled') {
                throw ValidationException::withMessages([
                    'work_order_id' => 'A canceled work order cannot receive a report.',
                ]);
            }
            if ((int) $workOrder->site->client_id !== (int) $validated['client_id']) {
                throw ValidationException::withMessages([
                    'work_order_id' => 'The selected work order belongs to a different customer.',
                ]);
            }
        }

        if ($user->role === 'technicien') {
            if ($user->employe_id === null) {
                abort(403, 'A technician employee record is required to create a report.');
            }

            $technicianIds = [Employe::query()->findOrFail($user->employe_id)->id];
        } else {
            $technicianIds = array_map('intval', $validated['technicians']);
        }
        if ($workOrder?->assigned_employee_id !== null) {
            Employe::query()->findOrFail($workOrder->assigned_employee_id);
            $technicianIds[] = (int) $workOrder->assigned_employee_id;
        }
        $technicianIds = array_values(array_unique($technicianIds));
        $creatorEmployeeId = $user->employe_id === null
            ? null
            : Employe::query()->findOrFail($user->employe_id)->id;
        $creatorEmployeeId ??= $workOrder?->assigned_employee_id ?? $technicianIds[0];

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $organizationId = app(CurrentOrganization::class)->id();
            $photoPath = $request->file('photo')->store(
                "organizations/{$organizationId}/reports",
                'local'
            );
            if ($photoPath === false) {
                throw new RuntimeException('Unable to store the report photo.');
            }
        }
        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($workOrder, $validated, $user, $photoPath, $creatorEmployeeId, $technicianIds) {
                if ($workOrder) {
                    $locked = WorkOrder::lockForUpdate()->findOrFail($workOrder->id);
                    Gate::authorize('view', $locked);
                    if ($locked->status === 'canceled' || $locked->assigned_employee_id !== $workOrder->assigned_employee_id) {
                        throw ValidationException::withMessages(['work_order_id' => 'Intervention modifiée. Actualisez le rapport.']);
                    }
                }
                $rapport = Rapport::create([
                    'client_id' => $validated['client_id'],
                    'work_order_id' => $workOrder?->id,
                    'start_date' => $validated['start_date'],
                    'end_time' => $validated['end_time'],
                    'reason' => $validated['reason'],
                    'components' => $validated['components'] ?? null,
                    'work_report' => $validated['work_report'] ?? null,
                    'materials' => $validated['materials'] ?? null,
                    'recommendations' => $validated['recommendations'] ?? null,
                    'photo' => $photoPath,
                    'acknowledged_by' => $validated['acknowledged_by'] ?? null,
                    'created_by' => $creatorEmployeeId,
                    'created_by_user_id' => $user->id,
                ]);
                $rapport->technicians()->syncWithPivotValues(
                    $technicianIds,
                    ['organization_id' => app(CurrentOrganization::class)->id()]
                );

            });
        } catch (\Throwable $error) {
            if ($photoPath) {
                Storage::disk('local')->delete($photoPath);
            }
            throw $error;
        }

        if ($workOrder !== null) {
            return redirect()->route('work-orders.show', $workOrder)
                ->with('success', 'Rapport enregistré pour cette intervention.');
        }

        return redirect()->route('rapport.index')->with('success', 'Rapport créé avec succès.');
    }

    public function pdf($id)
    {
        $rapport = Rapport::with([
            'client',
            'technicians',
            'creator',
            'creatorUser',
            'workOrder',
        ])->findOrFail($id);
        Gate::authorize('view', $rapport);
        $photoDataUri = null;
        if ($rapport->photo) {
            $disk = $this->photoStorage($rapport->photo);
            $mimeType = $disk->mimeType($rapport->photo);
            if ($mimeType === null) {
                abort(404);
            }

            $photoDataUri = 'data:'.$mimeType.';base64,'.base64_encode(
                $disk->get($rapport->photo)
            );
        }

        $pdf = Pdf::loadView('rapport.pdf', compact('rapport', 'photoDataUri'));

        return $pdf->download('rapport_'.$rapport->id.'.pdf');
    }

    public function photo(\App\Models\Rapport $rapport)
    {
        Gate::authorize('view', $rapport);
        if ($rapport->photo === null) {
            abort(404);
        }

        return $this->photoStorage($rapport->photo)->response($rapport->photo);
    }

    private function photoStorage(string $path)
    {
        $disks = config('filesystems.disks.local.root') === storage_path('app') ? ['local', 'public'] : ['local'];
        foreach ($disks as $diskName) {
            $disk = Storage::disk($diskName);
            if ($disk->exists($path)) {
                return $disk;
            }
        }

        abort(404);
    }
}
