@extends('layouts.app')

@section('title', 'Nouvelle intervention')

@section('content')
<section class="work-order-create">
    <header class="app-page-header">
        <div>
            <div class="app-eyebrow">Nouvelle demande</div>
            <h1 class="app-page-title">Créer une intervention</h1>
            <p class="app-page-description">Décrivez le besoin et rattachez-le au bon site et équipement.</p>
        </div>
        <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">Retour aux interventions</a>
    </header>

    @if($sites->isEmpty())
        <div class="card">
            <div class="card-body p-4 p-lg-5 text-center">
                <div class="app-eyebrow">Avant de commencer</div>
                <h2 class="h4">Ajoutez d’abord un client et un site</h2>
                <p class="text-muted">Chaque intervention doit être rattachée à un lieu de service pour conserver son historique.</p>
                <a href="{{ route('service-catalog.index') }}" class="btn btn-primary">Ouvrir clients & équipements</a>
            </div>
        </div>
    @else
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="fw-semibold mb-1">Vérifiez les informations ci-dessous.</div>
                <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-3 p-md-4 p-xl-5">
                        <form method="POST" action="{{ route('work-orders.store') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="customer-site" class="form-label">Client et site <span class="text-danger">*</span></label>
                                <select id="customer-site" name="customer_site_id" class="form-select form-select-lg" required>
                                    <option value="">Choisir un site</option>
                                    @foreach($sites as $site)
                                        <option value="{{ $site->id }}" @selected(old('customer_site_id') == $site->id)>{{ $site->client->nom }} — {{ $site->name }}</option>
                                    @endforeach
                                </select>
                                @error('customer_site_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-4">
                                <label for="equipment-asset" class="form-label">Équipement concerné <span class="text-muted fw-normal">(facultatif)</span></label>
                                <select id="equipment-asset" name="equipment_asset_id" class="form-select">
                                    <option value="">Aucun équipement sélectionné</option>
                                    @foreach($assets as $asset)
                                        <option value="{{ $asset->id }}" @selected(old('equipment_asset_id') == $asset->id)>{{ $asset->site->name }} — {{ $asset->asset_type }} {{ $asset->manufacturer }} {{ $asset->model }} ({{ $asset->serial_number }})</option>
                                    @endforeach
                                </select>
                                @error('equipment_asset_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="category" class="form-label">Type de demande</label>
                                    <select id="category" name="category" class="form-select" required>
                                        <option value="corrective" @selected(old('category', 'corrective') === 'corrective')>Dépannage</option>
                                        <option value="maintenance" @selected(old('category') === 'maintenance')>Maintenance</option>
                                        <option value="installation" @selected(old('category') === 'installation')>Installation</option>
                                        <option value="inspection" @selected(old('category') === 'inspection')>Inspection</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="priority" class="form-label">Priorité</label>
                                    <select id="priority" name="priority" class="form-select" required>
                                        <option value="normal" @selected(old('priority', 'normal') === 'normal')>Normale</option>
                                        <option value="low" @selected(old('priority') === 'low')>Faible</option>
                                        <option value="high" @selected(old('priority') === 'high')>Haute</option>
                                        <option value="emergency" @selected(old('priority') === 'emergency')>Urgence</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="title" class="form-label">Que se passe-t-il ? <span class="text-danger">*</span></label>
                                <input id="title" name="title" class="form-control" value="{{ old('title') }}" required maxlength="160" placeholder="Ex. Chambre froide ne descend plus en température">
                                @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Détails et symptômes</label>
                                <textarea id="description" name="description" class="form-control" rows="5" placeholder="Depuis quand ? Quels symptômes ou messages d’erreur ? Y a-t-il un impact sur l’activité ?">{{ old('description') }}</textarea>
                            </div>
                            <div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top">
                                <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">Annuler</a>
                                <button class="btn btn-primary px-4" type="submit">Créer l’intervention</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <aside class="col-lg-4">
                <div class="card bg-white">
                    <div class="card-body p-4">
                        <div class="app-eyebrow">À savoir</div>
                        <h2 class="h5">Après la création</h2>
                        <ol class="small text-muted ps-3 mb-0">
                            <li class="mb-2">La demande apparaît dans votre liste d’interventions.</li>
                            <li class="mb-2">Vous pourrez ensuite affecter un technicien et choisir une date.</li>
                            <li>Les urgences peuvent être enregistrées même sans devis préalable.</li>
                        </ol>
                    </div>
                </div>
            </aside>
        </div>
    @endif
</section>
@endsection
