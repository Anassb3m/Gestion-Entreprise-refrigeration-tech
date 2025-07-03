<?php
namespace App\Http\Controllers;

use App\Models\Rapport;
use App\Models\Client;
use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Barryvdh\DomPDF\Facade\Pdf;

class RapportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'technicien') {
            // Show only rapports where the technicien is assigned
            $rapports = \App\Models\Rapport::whereHas('technicians', function($q) use ($user) {
                $q->where('nom', $user->username);
            })->latest()->get();
        } else {
            $rapports = Rapport::with(['client', 'technicians'])->latest()->get();
        }
        return view('rapport.index', compact('rapports'));
    }

    public function show($id)
    {
        Gate::authorize('view', Rapport::class);
        $rapport = Rapport::with(['client', 'technicians', 'creator'])->findOrFail($id);
        return view('rapport.show', compact('rapport'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->role !== 'manager' && $user->role !== 'technicien') {
            abort(403);
        }
        $clients = \App\Models\Client::all();
        $technicians = \App\Models\Employe::all();
        $reasons = ['Maintenance', 'Réparation', 'Installation', 'Autre'];
        $components = ['Régulateur', 'Circuit froid', 'Compresseur', 'Evaporateur', 'Condenseur', 'Autre'];
        return view('rapport.create', compact('clients', 'technicians', 'reasons', 'components'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Rapport::class);
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'start_date' => 'required|date',
            'end_time' => 'required',
            'reason' => 'required|string',
            'components' => 'nullable|array',
            'work_report' => 'nullable|string',
            'materials' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'photo' => 'nullable|image|max:10240',
            'technicians' => 'required|array',
        ]);
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }
        $rapport = Rapport::create([
            'client_id' => $request->client_id,
            'start_date' => $request->start_date,
            'end_time' => $request->end_time,
            'reason' => $request->reason,
            'components' => $request->components,
            'work_report' => $request->work_report,
            'materials' => $request->materials,
            'recommendations' => $request->recommendations,
            'photo' => $photoPath,
            'created_by' => Auth::id(),
        ]);
        $rapport->technicians()->sync($request->technicians);
        return redirect()->route('rapport.index')->with('success', 'Rapport créé avec succès.');
    }

    public function pdf($id)
    {
        $rapport = Rapport::with(['client', 'technicians', 'creator'])->findOrFail($id);
        $pdf = Pdf::loadView('rapport.pdf', compact('rapport'));
        return $pdf->download('rapport_'.$rapport->id.'.pdf');
    }
}
