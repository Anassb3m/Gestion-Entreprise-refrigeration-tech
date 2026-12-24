@extends('layouts.app')
@section('title','Paramètres de l’entreprise')
@section('content')
<header class="app-page-header">
    <div><div class="app-eyebrow">Gestion commerciale</div>
        <h1 class="app-page-title">Identité de l’entreprise</h1>
        <p class="app-page-description">Ces informations figurent sur les devis, factures, bons de commande et de livraison.</p>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('factures.index') }}">Voir les factures</a>
</header>
@if(session('success'))<div role="status" class="alert alert-success">{{ session('success') }}</div>@endif
<form action="{{ route('company.update') }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach([
                'Coordonnées'=>['name'=>'Raison sociale','mark'=>'Monogramme','address'=>'Adresse','phone'=>'Téléphone','email'=>'E-mail commercial'],
                'Identifiants'=>['ice'=>'ICE','if'=>'Identifiant fiscal','rc'=>'Registre de commerce','tp'=>'Taxe professionnelle','cnss'=>'CNSS'],
                'Règlement et documents'=>['bank'=>'Banque','rib'=>'RIB','vat'=>'TVA par défaut (%)','terms'=>'Conditions de règlement','footer'=>'Pied de page']
            ] as $group=>$fields)
                <section class="card mb-3">
                    <header class="panel-heading"><h2>{{ $group }}</h2></header>
                    <div class="row g-3 p-3 pt-0">
                    @foreach($fields as $key=>$label)
                        <label class="form-label {{ in_array($key,['address','terms','footer']) ? 'col-12':'col-md-6' }}">
                            {{ $label }}
                            <input class="form-control mt-1" name="{{ $key }}" value="{{ old($key,$profile[$key]) }}"
                                @required(in_array($key,['name','mark','address','email','phone','ice','vat','terms']))
                                @if($key==='mark') maxlength="4" @elseif($key==='email') type="email" @elseif($key==='vat') type="number" min="0" max="100" step="0.01" @endif>
                        </label>
                    @endforeach
                    </div>
                </section>
            @endforeach
            <button class="btn btn-primary">Enregistrer les modifications</button>
        </div>
        <aside class="col-lg-4">
            <div class="card p-4">
                <div class="app-eyebrow">En-tête enregistré</div>
                <div class="d-flex align-items-center gap-2 my-3"><span class="app-brand-mark text-white">{{ $profile['mark'] }}</span><strong>{{ $profile['name'] }}</strong></div>
                <p class="small">{{ $profile['address'] }}<br>{{ $profile['phone'] }}<br>{{ $profile['email'] }}</p>
                <hr>
                <p class="small">Devise · {{ $profile['currency'] }}<br>TVA par défaut · {{ $profile['vat'] }} %</p>
                @if($profile['demo'])<span class="signal">Démonstration</span>@endif
                <p class="small mt-2 mb-0">@if($profile['demo'])Utilisez des données fictives. @endif Les documents déjà émis conservent leur en-tête enregistré.</p>
            </div>
        </aside>
    </div>
</form>
@endsection
