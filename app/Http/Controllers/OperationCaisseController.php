<?php

namespace App\Http\Controllers;

use App\Models\OperationCaisse;
use Illuminate\Http\Request;

class OperationCaisseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:manager'); // seuls les managers peuvent gérer la caisse
    }

    public function index()
    {
        $totalOperations = OperationCaisse::count();
        $totalEncaissement = OperationCaisse::where('type', 'encaissement')->sum('montant');
        $totalDecaissement = OperationCaisse::whereIn('type', ['decaissement', 'décaissement'])->sum('montant');
        $operations = OperationCaisse::latest()->paginate(15);

        return view('operation_caisse.index', compact('operations', 'totalOperations', 'totalEncaissement', 'totalDecaissement'));
    }

    public function create()
    {
        return view('operation_caisse.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required',
            'type' => 'required|in:encaissement,decaissement,décaissement',
            'montant' => 'required|numeric|min:0',
            'mode_paiement' => 'nullable|string',
            'categorie' => 'nullable|string',
            'responsable' => 'nullable|string',
        ]);

        $validated['type'] = $validated['type'] === 'décaissement' ? 'decaissement' : $validated['type'];
        \App\Models\OperationCaisse::create($validated);

        return redirect()->route('operation_caisses.index')->with('success', 'Opération ajoutée');
    }

    public function edit($id)
    {
        $operationCaisse = OperationCaisse::find($id);

        return view('operation_caisse.edit', compact('operationCaisse'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required',
            'type' => 'required|in:encaissement,decaissement,décaissement',
            'montant' => 'required|numeric|min:0',
            'mode_paiement' => 'nullable|string',
            'categorie' => 'nullable|string',
            'responsable' => 'nullable|string',
        ]);
        $validated['type'] = $validated['type'] === 'décaissement' ? 'decaissement' : $validated['type'];
        $operationCaisse = OperationCaisse::find($id);

        $operationCaisse->update($validated);

        return redirect()->route('operation_caisses.index')->with('success', 'Mise à jour réussie');
    }

    public function destroy(OperationCaisse $operationCaisse)
    {
        $operationCaisse->delete();

        return redirect()->route('operation_caisses.index')->with('success', 'Supprimé avec succès');
    }
}
