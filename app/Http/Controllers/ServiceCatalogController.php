<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\CustomerSite;
use App\Models\EquipmentAsset;
use App\Rules\ExistsInCurrentOrganization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceCatalogController extends Controller
{
    public function index(): View
    {
        $this->authorize('create', \App\Models\WorkOrder::class);

        return view('service.catalog', [
            'clients' => Client::query()->latest()->get(),
            'sites' => CustomerSite::query()->with('client')->latest()->get(),
            'assets' => EquipmentAsset::query()->with('site.client')->latest()->get(),
        ]);
    }

    public function storeCustomer(Request $request): RedirectResponse
    {
        $this->authorize('create', \App\Models\WorkOrder::class);
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:160'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:40'],
        ]);

        Client::create($validated);

        return redirect()->route('service-catalog.index')->with('success', 'Client ajouté.');
    }

    public function storeSite(Request $request): RedirectResponse
    {
        $this->authorize('create', \App\Models\WorkOrder::class);
        $validated = $request->validate([
            'client_id' => ['required', new ExistsInCurrentOrganization('clients')],
            'name' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'contact_name' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'access_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        CustomerSite::create($validated);

        return redirect()->route('service-catalog.index')->with('success', 'Site ajouté.');
    }

    public function storeAsset(Request $request): RedirectResponse
    {
        $this->authorize('create', \App\Models\WorkOrder::class);
        $validated = $request->validate([
            'customer_site_id' => ['required', new ExistsInCurrentOrganization('customer_sites')],
            'asset_type' => ['required', 'string', 'max:80'],
            'manufacturer' => ['nullable', 'string', 'max:120'],
            'model' => ['nullable', 'string', 'max:120'],
            'serial_number' => ['nullable', 'string', 'max:120'],
            'refrigerant' => ['nullable', 'string', 'max:40'],
            'installed_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        EquipmentAsset::create($validated);

        return redirect()->route('service-catalog.index')->with('success', 'Équipement ajouté.');
    }
}
