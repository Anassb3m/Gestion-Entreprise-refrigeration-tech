<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:manager,technicien');
    }

    public function index()
    {
        $employes = Employe::all();
        return view('employe.index', compact('employes'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        return view('employe.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'nom' => 'required|string',
            'fonction' => 'nullable|string',
            'salaire' => 'nullable|numeric',
            'salaire_jour' => 'nullable|numeric',
            'voiture' => 'nullable|string',
            'gazoil' => 'nullable|string',
            'ropa' => 'nullable|string',
            'charge_directe' => 'nullable|numeric',
            'total' => 'nullable|numeric',
        ]);

        Employe::create($request->only(['nom', 'fonction', 'salaire', 'salaire_jour', 'voiture', 'gazoil', 'ropa', 'charge_directe', 'total']));
        return redirect()->route('employes.index')->with('success', 'Employé ajouté');
    }

    public function edit(Employe $employe)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        return view('employe.edit', compact('employe'));
    }

    public function update(Request $request, Employe $employe)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'nom' => 'required|string',
            'fonction' => 'nullable|string',
            'salaire' => 'nullable|numeric',
            'salaire_jour' => 'nullable|numeric',
            'voiture' => 'nullable|string',
            'gazoil' => 'nullable|string',
            'ropa' => 'nullable|string',
            'charge_directe' => 'nullable|numeric',
            'total' => 'nullable|numeric',
        ]);

        $employe->update($request->only(['nom', 'fonction', 'salaire', 'salaire_jour', 'voiture', 'gazoil', 'ropa', 'charge_directe', 'total']));
        return redirect()->route('employes.index')->with('success', 'Employé modifié');
    }

    public function destroy(Employe $employe)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $employe->delete();
        return redirect()->route('employes.index')->with('success', 'Employé supprimé');
    }
}