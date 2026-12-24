<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\StaffInvitation;
use App\Models\WorkOrder;
use App\Services\EmployeeInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmployeController extends Controller
{
    public function __construct(private EmployeeInvitationService $invitations)
    {
        $this->middleware('auth');
        $this->middleware('role:manager');
    }

    public function index()
    {
        $employes = Employe::with([
            'user' => fn ($query) => $query->withTrashed(),
        ])->get();

        return view('employe.index', compact('employes'));
    }

    public function create()
    {
        return view('employe.create');
    }

    public function store(Request $request)
    {
        if ($request->filled('email')) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => [config('demo.hosted') ? 'prohibited' : 'nullable', 'email', 'max:254', Rule::unique('users', 'email')],
            'fonction' => ['nullable', 'string'],
            'salaire' => ['nullable', 'numeric'],
            'salaire_jour' => ['nullable', 'numeric'],
            'voiture' => ['nullable', 'string'],
            'gazoil' => ['nullable', 'string'],
            'ropa' => ['nullable', 'string'],
            'charge_directe' => ['nullable', 'numeric'],
            'total' => ['nullable', 'numeric'],
        ]);

        $employee = Employe::create(Arr::except($validated, 'email'));
        if (! empty($validated['email'])) {
            $this->invitations->send($employee, $validated['email'], $request->user());
        }

        return redirect()->route('employes.index')->with(
            'success',
            empty($validated['email'])
                ? 'Employé ajouté.'
                : 'Employé ajouté et invitation envoyée.'
        );
    }

    public function invite(Request $request, Employe $employe)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $existingUser = $employe->user()->withTrashed()->first();
        $emailRule = Rule::unique('users', 'email');
        if ($existingUser !== null) {
            $emailRule->ignore($existingUser->id);
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:254', $emailRule],
        ]);
        $this->invitations->send($employe, $validated['email'], $request->user());

        return redirect()->route('employes.index')
            ->with('success', 'Invitation envoyée à '.$validated['email'].'.');
    }

    public function edit(Employe $employe)
    {
        return view('employe.edit', compact('employe'));
    }

    public function update(Request $request, Employe $employe)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'fonction' => ['nullable', 'string'],
            'salaire' => ['nullable', 'numeric'],
            'salaire_jour' => ['nullable', 'numeric'],
            'voiture' => ['nullable', 'string'],
            'gazoil' => ['nullable', 'string'],
            'ropa' => ['nullable', 'string'],
            'charge_directe' => ['nullable', 'numeric'],
            'total' => ['nullable', 'numeric'],
        ]);

        $employe->update($validated);

        return redirect()->route('employes.index')->with('success', 'Employé modifié');
    }

    public function destroy(Employe $employe)
    {
        DB::transaction(function () use ($employe): void {
            if (WorkOrder::query()
                ->where('assigned_employee_id', $employe->id)
                ->whereIn('status', ['scheduled', 'in_progress'])
                ->exists()) {
                throw ValidationException::withMessages([
                    'employee' => 'Réaffectez les interventions en cours avant de désactiver cet employé.',
                ]);
            }

            StaffInvitation::query()
                ->where('organization_id', $employe->organization_id)
                ->where('employee_id', $employe->id)
                ->whereNull('accepted_at')
                ->where('expires_at', '>', now())
                ->update(['expires_at' => now()]);

            $user = $employe->user()->withTrashed()->first();
            if ($user !== null && ! $user->trashed()) {
                $user->delete();
            }

            $employe->delete();
        });

        return redirect()->route('employes.index')->with('success', 'Employé supprimé');
    }
}
