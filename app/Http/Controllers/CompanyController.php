<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function edit(Request $request)
    {
        return view('company', ['profile' => $request->user()->organization->issuer()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120', 'mark' => 'required|string|max:4',
            'address' => 'required|string|max:180', 'email' => 'required|email|max:120',
            'phone' => 'required|string|max:40', 'ice' => 'required|string|max:40',
            'if' => 'nullable|string|max:40', 'rc' => 'nullable|string|max:40', 'tp' => 'nullable|string|max:40',
            'cnss' => 'nullable|string|max:40', 'bank' => 'nullable|string|max:90', 'rib' => 'nullable|string|max:55',
            'terms' => 'required|string|max:220', 'footer' => 'nullable|string|max:160',
            'vat' => ['required', 'numeric', 'between:0,100', 'decimal:0,2'],
        ]);
        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $data) {
            $company = $request->user()->organization()->lockForUpdate()->firstOrFail();
            $company->snapshotMissingIssuers();
            $company->name = $data['name'];
            unset($data['name']);
            $company->billing_profile = $data;
            $company->save();
        });

        return back()->with('success', 'Informations enregistrées pour les prochains documents.');
    }
}
