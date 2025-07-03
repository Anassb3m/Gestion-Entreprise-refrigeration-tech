<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:manager,technicien');
    }

    public function index()
    {
        $fournisseurs = Fournisseur::all();
        return view('fournisseur.index', compact('fournisseurs'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        return view('fournisseur.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'nom' => 'required|string',
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string',
        ]);

        Fournisseur::create($request->only(['nom', 'adresse', 'telephone']));
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur ajouté');
    }

    public function edit(Fournisseur $fournisseur)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        return view('fournisseur.edit', compact('fournisseur'));
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'nom' => 'required|string',
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string',
        ]);

        $fournisseur->update($request->only(['nom', 'adresse', 'telephone']));
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur modifié');
    }

    public function destroy(Fournisseur $fournisseur)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $fournisseur->delete();
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur supprimé');
    }
}
