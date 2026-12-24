@extends('layouts.app')

@section('content')
<div class="catalog">
    <div class="app-page-header">
        <div>
            <div class="app-eyebrow">Parc technique</div><h1 class="app-page-title">Clients, sites et équipements</h1>
            <p class="app-page-description">Conservez le contexte technique par site avant de planifier une intervention.</p>
        </div>
        <a href="{{ route('work-orders.create') }}" class="btn btn-primary">Créer une intervention</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <details class="filters mb-3" @if($errors->any() || $clients->isEmpty()) open @endif>
        <summary>+ Ajouter un client, un site ou un équipement</summary>
        <div class="row g-4 mt-0">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Nouveau client</h2>
                    <form method="POST" action="{{ route('service-catalog.customers.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="customer-name" class="form-label">Nom</label>
                            <input id="customer-name" name="nom" class="form-control" value="{{ old('nom') }}" required maxlength="160">
                            @error('nom') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="customer-address" class="form-label">Adresse</label>
                            <input id="customer-address" name="adresse" class="form-control" value="{{ old('adresse') }}">
                        </div>
                        <div class="mb-3">
                            <label for="customer-phone" class="form-label">Téléphone</label>
                            <input id="customer-phone" name="telephone" class="form-control" value="{{ old('telephone') }}">
                        </div>
                        <button class="btn btn-outline-primary" type="submit">Ajouter le client</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Nouveau site client</h2>
                    @if($clients->isEmpty())
                        <p class="text-muted">Ajoutez d'abord un client.</p>
                    @else
                        <form method="POST" action="{{ route('service-catalog.sites.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="site-client" class="form-label">Client</label>
                                <select id="site-client" name="client_id" class="form-select" required>
                                    <option value="">Choisir un client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->nom }}</option>
                                    @endforeach
                                </select>
                                @error('client_id') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label for="site-name" class="form-label">Nom du site</label>
                                <input id="site-name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="120">
                                @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label for="site-address" class="form-label">Adresse</label>
                                <input id="site-address" name="address" class="form-control" value="{{ old('address') }}">
                            </div>
                            <div class="mb-3">
                                <label for="site-city" class="form-label">Ville</label>
                                <input id="site-city" name="city" class="form-control" value="{{ old('city') }}">
                            </div>
                            <button class="btn btn-outline-primary" type="submit">Ajouter le site</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Nouvel équipement</h2>
                    @if($sites->isEmpty())
                        <p class="text-muted">Ajoutez d'abord un site client.</p>
                    @else
                        <form method="POST" action="{{ route('service-catalog.assets.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="asset-site" class="form-label">Site</label>
                                <select id="asset-site" name="customer_site_id" class="form-select" required>
                                    <option value="">Choisir un site</option>
                                    @foreach($sites as $site)
                                        <option value="{{ $site->id }}" @selected(old('customer_site_id') == $site->id)>{{ $site->client->nom }} — {{ $site->name }}</option>
                                    @endforeach
                                </select>
                                @error('customer_site_id') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label for="asset-type" class="form-label">Type d'équipement</label>
                                <input id="asset-type" name="asset_type" class="form-control" value="{{ old('asset_type') }}" placeholder="Chambre froide, climatiseur…" required maxlength="80">
                                @error('asset_type') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label for="asset-manufacturer" class="form-label">Marque</label>
                                <input id="asset-manufacturer" name="manufacturer" class="form-control" value="{{ old('manufacturer') }}">
                            </div>
                            <div class="mb-3">
                                <label for="asset-model" class="form-label">Modèle</label>
                                <input id="asset-model" name="model" class="form-control" value="{{ old('model') }}">
                            </div>
                            <div class="mb-3">
                                <label for="asset-serial" class="form-label">Numéro de série</label>
                                <input id="asset-serial" name="serial_number" class="form-control" value="{{ old('serial_number') }}">
                            </div>
                            <div class="mb-3">
                                <label for="asset-refrigerant" class="form-label">Fluide frigorigène</label>
                                <input id="asset-refrigerant" name="refrigerant" class="form-control" value="{{ old('refrigerant') }}">
                            </div>
                            <button class="btn btn-outline-primary" type="submit">Ajouter l'équipement</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    </details>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Clients ({{ $clients->count() }})</h2>
                    @forelse($clients as $client)
                        <div class="border-bottom py-2">
                            <strong>{{ $client->nom }}</strong>
                            <div class="small text-muted">{{ $client->telephone }}</div>
                        </div>
                    @empty
                        <p class="app-page-description">Aucun client enregistré.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Sites ({{ $sites->count() }})</h2>
                    @forelse($sites as $site)
                        <div class="border-bottom py-2">
                            <strong>{{ $site->name }}</strong>
                            <div class="small text-muted">{{ $site->client->nom }} · {{ $site->city }}</div>
                        </div>
                    @empty
                        <p class="app-page-description">Aucun site enregistré.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Équipements ({{ $assets->count() }})</h2>
                    @forelse($assets as $asset)
                        <div class="border-bottom py-2">
                            <strong>{{ $asset->asset_type }}</strong>
                            <div class="small text-muted">{{ $asset->site->name }} {{ $asset->manufacturer }} {{ $asset->model }}</div>
                            @if($asset->serial_number)
                                <details class="auxiliary"><summary>Numéro de série</summary>{{ $asset->serial_number }}</details>
                            @endif
                        </div>
                    @empty
                        <p class="app-page-description">Aucun équipement enregistré.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
