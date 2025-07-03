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
        $totalDecaissement = OperationCaisse::where('type', 'decaissement')->sum('montant');
        $operations = OperationCaisse::latest()->paginate(15);
        return view('operation_caisse.index', compact('operations', 'totalOperations', 'totalEncaissement', 'totalDecaissement'));
    }

    public function create()
    {
        $employes = \App\Models\Employe::all();
        return view('operation_caisse.create', compact('employes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required',
            'type' => 'required',
            'montant' => 'required|numeric',
            'mode_paiement' => 'nullable|string',
            'categorie' => 'nullable|string',
            'responsable' => 'nullable|string',
            'employe_id' => 'required|exists:employes,id',
        ]);

        \App\Models\OperationCaisse::create($request->all());
        return redirect()->route('operation-caisses.index')->with('success', 'Opération ajoutée');
    }

    public function edit($id)
    {
        $operationCaisse = OperationCaisse::find($id);
        return view('operation_caisse.edit', compact('operationCaisse'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required',
            'type' => 'required',
            'montant' => 'required|numeric',
            'mode_paiement' => 'nullable|string',
            'categorie' => 'nullable|string',
            'responsable' => 'nullable|string',
        ]);
        $operationCaisse= OperationCaisse::find($id);

        $operationCaisse->update($request->all());
        return redirect()->route('operation_caisses.index')->with('success', 'Mise à jour réussie');
    }

    public function destroy(OperationCaisse $operationCaisse)
    {
        $operationCaisse->delete();
        return redirect()->route('operation-caisses.index')->with('success', 'Supprimé avec succès');
    }
}