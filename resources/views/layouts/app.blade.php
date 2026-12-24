<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#132735">
    <title>@yield('title', 'Gestion du service') · {{ auth()->user()?->organization?->name ?? 'Réfrigération TECH' }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @auth
        @php
            $currentUser = auth()->user();
            $isManager = $currentUser->role === 'manager';
            $currentOrganization = $currentUser->organization;
            $displayName = $currentUser->employe?->nom ?? $currentUser->username;
            $initial = mb_strtoupper(mb_substr($displayName, 0, 1));
        @endphp
        <a class="visually-hidden-focusable" href="#main-content">Aller au contenu</a>
        <div class="app-shell">
            <button type="button" class="app-sidebar-backdrop" id="app-sidebar-backdrop" aria-label="Fermer le menu"></button>
            <aside class="app-sidebar" id="app-sidebar" aria-label="Navigation principale">
                <a class="app-brand" href="{{ $isManager ? route('dashboard') : route('work-orders.index') }}">
                    <span class="app-brand-mark" aria-hidden="true">{{ $currentOrganization?->issuer()['mark'] ?? 'AF' }}</span>
                    <span>
                        <span class="app-brand-name">{{ $currentOrganization->name }}</span>
                        <span class="app-brand-caption">Opérations de service</span>
                    </span>
                </a>

                <div class="app-nav-label">Espace de travail</div>
                <nav class="app-nav">
                    @if($isManager)
                        <a class="app-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                            <span class="app-nav-icon" aria-hidden="true"><x-symbol name="overview"/></span> Vue d’ensemble
                        </a>
                    @endif
                    <a class="app-nav-link {{ request()->routeIs('work-orders.*') ? 'active' : '' }}" href="{{ route('work-orders.index') }}" @if(request()->routeIs('work-orders.*')) aria-current="page" @endif>
                        <span class="app-nav-icon" aria-hidden="true"><x-symbol name="jobs"/></span> {{ $isManager ? 'Interventions' : 'Mes interventions' }}
                    </a>
                    @if($isManager)
                        <a class="app-nav-link {{ request()->routeIs('service-catalog.*') ? 'active' : '' }}" href="{{ route('service-catalog.index') }}" @if(request()->routeIs('service-catalog.*')) aria-current="page" @endif>
                            <span class="app-nav-icon" aria-hidden="true"><x-symbol name="catalog"/></span> Clients & équipements
                        </a>
                    @else
                        <a class="app-nav-link {{ request()->routeIs('tache_plannings.*') ? 'active' : '' }}" href="{{ route('tache_plannings.index') }}" @if(request()->routeIs('tache_plannings.*')) aria-current="page" @endif>
                            <span class="app-nav-icon" aria-hidden="true"><x-symbol name="calendar"/></span> Mon planning
                        </a>
                        <a class="app-nav-link {{ request()->routeIs('rapport.create') ? 'active' : '' }}" href="{{ route('rapport.create') }}" @if(request()->routeIs('rapport.create')) aria-current="page" @endif>
                            <span class="app-nav-icon" aria-hidden="true"><x-symbol name="plus"/></span> Nouveau rapport
                        </a>
                    @endif
                </nav>

                @if($isManager)
                    <div class="app-nav-label">Gestion</div>
                    <nav class="app-nav">
                        <a class="app-nav-link {{ request()->routeIs('devis.*') ? 'active' : '' }}" href="{{ route('devis.index') }}">
                            <span class="app-nav-icon" aria-hidden="true"><x-symbol name="quote"/></span> Devis
                        </a>
                        <a class="app-nav-link {{ request()->routeIs('factures.*') ? 'active' : '' }}" href="{{ route('factures.index') }}">
                            <span class="app-nav-icon" aria-hidden="true"><x-symbol name="invoice"/></span> Factures
                        </a>
                        <a class="app-nav-link {{ request()->routeIs('employes.*') ? 'active' : '' }}" href="{{ route('employes.index') }}">
                            <span class="app-nav-icon" aria-hidden="true"><x-symbol name="team"/></span> Équipe
                        </a>
                        <a class="app-nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.index') }}">
                            <span class="app-nav-icon"><x-symbol name="stock"/></span> Articles & stock
                        </a>
                    </nav>

                    <details class="app-nav-more mt-2">
                        <summary class="app-nav-link">
                            <span class="app-nav-icon" aria-hidden="true"><x-symbol name="more"/></span> Autres outils
                        </summary>
                        <nav class="app-nav app-nav-nested mt-1">

                            <a class="app-nav-link" href="{{ route('fournisseurs.index') }}">Fournisseurs</a>
                            <a class="app-nav-link" href="{{ route('mouvement_stocks.index') }}">Mouvements de stock</a>
                            <a class="app-nav-link" href="{{ route('rapport.index') }}">Rapports</a>
                            <a class="app-nav-link" href="{{ route('bon_commandes.index') }}">Bons de commande</a>
                            <a class="app-nav-link" href="{{ route('bon_livraisons.index') }}">Bons de livraison</a>
                            <a class="app-nav-link" href="{{ route('cheques.index') }}">Chèques</a>
                            <a class="app-nav-link" href="{{ route('encaissement_clients.index') }}">Encaissements</a>
                            <a class="app-nav-link" href="{{ route('operation_caisses.index') }}">Caisse</a>
                            <a class="app-nav-link" href="{{ route('gazoils.index') }}">Carburant</a>
                            <a class="app-nav-link" href="{{ route('reparations.index') }}">Réparations</a>
                            <a class="app-nav-link" href="{{ route('tache_plannings.index') }}">Tâches planning</a>
                        </nav>
                    </details>
                @endif

                <div class="app-sidebar-spacer"></div>
                @if($currentOrganization)
                    <div class="app-organization">
                        <div class="app-organization-label">Votre organisation</div>
                        <div class="app-organization-name">{{ $currentOrganization->name }}</div>
                        @if($isManager)
                            <a class="small text-white" href="{{ route('company.edit') }}">Paramètres de l’entreprise</a>
                        @endif
                    </div>
                @endif
                <div class="app-profile">
                    <span class="app-avatar" aria-hidden="true">{{ $initial }}</span>
                    <div class="app-profile-meta">
                        <div class="app-profile-name">{{ $displayName }}</div>
                        <div class="app-profile-role">{{ $isManager ? 'Gestionnaire' : 'Technicien' }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="app-logout" type="submit" aria-label="Se déconnecter" title="Se déconnecter">Quitter</button>
                    </form>
                </div>
            </aside>

            <div class="app-main">
                <header class="app-topbar">
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" class="app-menu-toggle" id="app-menu-toggle" aria-controls="app-sidebar" aria-expanded="false" aria-label="Ouvrir le menu">
                            <span aria-hidden="true">☰</span>
                        </button>
                        <strong>{{ $currentOrganization?->name }}</strong>
                        <div class="app-topbar-date">
                            {{ now($currentOrganization?->timezone ?? config('app.timezone'))->format('d/m/Y') }}
                        </div>
                    </div>
                    <div class="app-topbar-user">
                        <span class="app-avatar" aria-hidden="true">{{ $initial }}</span>
                        <span class="d-none d-sm-inline">{{ $displayName }}</span>
                    </div>
                </header>
                <main class="app-content" id="main-content">
                    @if($errors->any() && !request()->routeIs('work-orders.*', 'employes.index'))
                        <div class="alert alert-danger" role="alert">
                            @foreach($errors->all() as $message)
                                <div>{{ $message }}</div>
                            @endforeach
                        </div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <main class="app-auth-shell">
            <div class="app-auth-content">
                <a class="app-brand justify-content-center mb-3 text-decoration-none" href="{{ route('login') }}">
                    <span class="app-brand-mark"><x-symbol name="snow"/></span>
                    <span>
                        <span class="app-brand-name text-dark">Réfrigération TECH</span>
                        <span class="app-brand-caption text-secondary">Opérations de service</span>
                    </span>
                </a>
                @yield('content')
            </div>
        </main>
    @endauth
    @stack('scripts')
</body>
</html>
