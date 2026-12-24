<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Rules\ExistsInCurrentOrganization;
use Illuminate\Http\Request;

class ReparationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:manager,technicien');
    }

    public function index()
    {
        $reparations = Reparation::all();

        return view('reparation.index', compact('reparations'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $employes = \App\Models\Employe::all();
        // If you want to link to an article, also fetch articles
        $articles = \App\Models\Article::all();

        return view('reparation.create', compact('employes', 'articles'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'date' => 'required|date',
            'operation' => 'nullable|string',
            'debit' => 'nullable|numeric',
            'credit' => 'nullable|numeric',
            'employe_id' => ['required', new ExistsInCurrentOrganization('employes')],
            'article_id' => ['nullable', new ExistsInCurrentOrganization('articles')],
        ]);

        \App\Models\Reparation::create($request->all());

        return redirect()->route('reparations.index')->with('success', 'Réparation ajoutée');
    }

    public function edit(Reparation $reparation)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $employes = \App\Models\Employe::all();
        $articles = \App\Models\Article::all();

        return view('reparation.edit', compact('reparation', 'employes', 'articles'));
    }

    public function update(Request $request, Reparation $reparation)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'date' => 'required|date',
            'operation' => 'nullable|string',
            'debit' => 'nullable|numeric',
            'credit' => 'nullable|numeric',
            'employe_id' => ['required', new ExistsInCurrentOrganization('employes')],
            'article_id' => ['nullable', new ExistsInCurrentOrganization('articles')],
        ]);

        $reparation->update($request->all());

        return redirect()->route('reparations.index')->with('success', 'Mise à jour réussie');
    }

    public function destroy(Reparation $reparation)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $reparation->delete();

        return redirect()->route('reparations.index')->with('success', 'Réparation supprimée');
    }
}
