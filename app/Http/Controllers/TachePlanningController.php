<?php

namespace App\Http\Controllers;

use App\Models\TachePlanning;
use App\Rules\ExistsInCurrentOrganization;
use Illuminate\Http\Request;

class TachePlanningController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // accessible aux managers et techniciens
        $this->middleware('role:manager,technicien');
    }

    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'technicien') {
            $taches = TachePlanning::where('employe_id', $user->employe_id)->latest()->paginate(15);

            return view('tache_planning.index', compact('taches'));
        } else {
            $totalTaches = TachePlanning::count();
            $tachesTerminees = TachePlanning::where('statut', 'Terminé')->count();
            $tachesEnCours = TachePlanning::where('statut', 'En cours')->count();
            $taches = TachePlanning::latest()->paginate(15);

            return view('tache_planning.index', compact('taches', 'totalTaches', 'tachesTerminees', 'tachesEnCours'));
        }
    }

    public function create()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $employes = \App\Models\Employe::all();

        return view('tache_planning.create', compact('employes'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'date' => 'required|date',
            'client' => 'required|string',
            'lieu' => 'required|string',
            'technicien' => 'nullable|string',
            'tache' => 'required|string',
            'statut' => 'nullable|string',
            'employe_id' => ['required', new ExistsInCurrentOrganization('employes')],
        ]);

        \App\Models\TachePlanning::create($request->all());

        return redirect()->route('tache_plannings.index')->with('success', 'Tâche ajoutée');
    }

    public function edit(TachePlanning $tachePlanning)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $employes = \App\Models\Employe::all();

        return view('tache_planning.edit', compact('tachePlanning', 'employes'));
    }

    public function update(Request $request, TachePlanning $tachePlanning)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'date' => 'required|date',
            'client' => 'required|string',
            'lieu' => 'required|string',
            'technicien' => 'nullable|string',
            'tache' => 'required|string',
            'statut' => 'nullable|string',
            'employe_id' => ['required', new ExistsInCurrentOrganization('employes')],
        ]);

        $tachePlanning->update($request->all());

        return redirect()->route('tache_plannings.index')->with('success', 'Tâche mise à jour');
    }

    public function destroy(TachePlanning $tachePlanning)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $tachePlanning->delete();

        return redirect()->route('tache_plannings.index')->with('success', 'Tâche supprimée');
    }

    public function finish($id)
    {
        $user = auth()->user();
        $tache = TachePlanning::findOrFail($id);
        // Only allow the assigned technicien to finish their own tache
        if ($user->role !== 'technicien' || $tache->employe_id !== $user->employe_id) {
            abort(403);
        }
        $tache->statut = 'Terminé';
        $tache->save();

        return redirect()->route('tache_plannings.index')->with('success', 'Tâche marquée comme terminée.');
    }
}
