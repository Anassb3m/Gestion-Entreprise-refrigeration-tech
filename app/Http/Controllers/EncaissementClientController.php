<?php

namespace App\Http\Controllers;

use App\Models\EncaissementClient;
use App\Rules\ExistsInCurrentOrganization;
use Illuminate\Http\Request;

class EncaissementClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // accessible aux managers et techniciens
        $this->middleware('role:manager,technicien');
    }

    public function index()
    {
        $totalEncaissements = EncaissementClient::count();
        $totalMontant = EncaissementClient::sum('montant_debit');
        $lastEncaissement = EncaissementClient::latest('date')->orderByDesc('id')->first();
        $encaissements = EncaissementClient::latest()->orderByDesc('id')->paginate(15);

        return view('encaissement_client.index', compact('encaissements', 'totalEncaissements', 'totalMontant', 'lastEncaissement'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $clients = \App\Models\Client::all();

        return view('encaissement_client.create', compact('clients'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'categorie_tier' => 'nullable|string',
            'numero_cheque' => 'nullable|string',
            'date' => 'nullable|date',
            'description' => 'nullable|string',
            'facture_associee' => 'nullable|string',
            'montant_debit' => 'nullable|numeric',
            'encaisse_par' => 'nullable|string',
            'regle' => 'boolean',
            'client_id' => ['required', new ExistsInCurrentOrganization('clients')],
        ]);

        EncaissementClient::create($request->all());

        return redirect()->route('encaissement_clients.index')->with('success', 'Encaissement ajouté');
    }

    public function edit(EncaissementClient $encaissementClient)
    {
        abort_if($encaissementClient->facture_id, 403);
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $clients = \App\Models\Client::all();

        return view('encaissement_client.edit', compact('encaissementClient', 'clients'));
    }

    public function update(Request $request, EncaissementClient $encaissementClient)
    {
        abort_if($encaissementClient->facture_id, 403);
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'categorie_tier' => 'nullable|string',
            'numero_cheque' => 'nullable|string',
            'date' => 'nullable|date',
            'description' => 'nullable|string',
            'facture_associee' => 'nullable|string',
            'montant_debit' => 'nullable|numeric',
            'encaisse_par' => 'nullable|string',
            'regle' => 'boolean',
            'client_id' => ['required', new ExistsInCurrentOrganization('clients')],
        ]);

        $encaissementClient->update($request->all());

        return redirect()->route('encaissement_clients.index')->with('success', 'Encaissement modifié');
    }

    public function destroy(EncaissementClient $encaissementClient)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        abort_if($encaissementClient->facture_id, 403);
        $encaissementClient->delete();

        return redirect()->route('encaissement_clients.index')->with('success', 'Encaissement supprimé');
    }
}
