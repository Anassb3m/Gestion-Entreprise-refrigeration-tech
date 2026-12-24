<?php

namespace App\Http\Controllers;

use App\Models\Gazoil;
use App\Rules\ExistsInCurrentOrganization;
use Illuminate\Http\Request;

class GazoilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:manager,technicien');
    }

    public function index()
    {
        $totalGazoil = Gazoil::sum('montant');
        $totalGazoilMonth = Gazoil::whereMonth('date', now()->month)->whereYear('date', now()->year)->sum('montant');
        $gazoils = Gazoil::latest()->paginate(15);

        return view('gazoil.index', compact('gazoils', 'totalGazoil', 'totalGazoilMonth'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        // Pass employes for dropdown selection
        $employes = \App\Models\Employe::all();

        return view('gazoil.create', compact('employes'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'date' => 'nullable|date',
            'numero' => 'nullable|string',
            'montant' => 'nullable|numeric',
            'technicien' => 'nullable|string',
            'deplacement' => 'nullable|string',
            'vehicule' => 'nullable|string',
            'kilometre' => 'nullable|integer',
            'remarque' => 'nullable|string',
            'employe_id' => ['required', new ExistsInCurrentOrganization('employes')],
        ]);

        Gazoil::create($request->only(['date', 'numero', 'montant', 'technicien', 'deplacement', 'vehicule', 'kilometre', 'remarque', 'employe_id']));

        return redirect()->route('gazoils.index')->with('success', 'Consommation ajoutée');
    }

    public function edit(Gazoil $gazoil)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $employes = \App\Models\Employe::all();

        return view('gazoil.edit', compact('gazoil', 'employes'));
    }

    public function update(Request $request, Gazoil $gazoil)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'date' => 'nullable|date',
            'numero' => 'nullable|string',
            'montant' => 'nullable|numeric',
            'technicien' => 'nullable|string',
            'deplacement' => 'nullable|string',
            'vehicule' => 'nullable|string',
            'kilometre' => 'nullable|integer',
            'remarque' => 'nullable|string',
            'employe_id' => ['required', new ExistsInCurrentOrganization('employes')],
        ]);

        $gazoil->update($request->only(['date', 'numero', 'montant', 'technicien', 'deplacement', 'vehicule', 'kilometre', 'remarque', 'employe_id']));

        return redirect()->route('gazoils.index')->with('success', 'Consommation modifiée');
    }

    public function destroy(Gazoil $gazoil)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $gazoil->delete();

        return redirect()->route('gazoils.index')->with('success', 'Consommation supprimée');
    }
}
