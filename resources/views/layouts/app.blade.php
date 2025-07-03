<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Fractal Tech</title>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body { background: #f8f9fa; font-family: 'Poppins', 'Segoe UI', Arial, sans-serif; }
        .navbar-brand { font-weight: bold; letter-spacing: 1px; }
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        }
        .card, .table, .dropdown-menu {
            border-radius: 1rem !important;
        }
        .card {
            transition: box-shadow 0.2s;
        }
        .card:hover {
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
        }
        .btn, .nav-link {
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        }
        .table-hover tbody tr:hover {
            background: #f1f3f6;
        }
        .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: #f8fafc;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        @media (max-width: 767px) {
            .navbar-brand { font-size: 1.2rem; }
            .table th, .table td { font-size: 0.95rem; }
        }
        @media (max-width: 575px) {
            .navbar-brand { font-size: 1rem; }
            .table th, .table td { font-size: 0.9rem; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center text-primary fw-bold" href="/">
            Réfrigération TECH
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                @auth
                    @if(auth()->user()->role === 'manager')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDocsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Documents
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDocsDropdown">
                                <li><a class="dropdown-item" href="{{ route('factures.index') }}">Factures</a></li>
                                <li><a class="dropdown-item" href="{{ route('devis.index') }}">Devis</a></li>
                                <li><a class="dropdown-item" href="{{ route('bon_commandes.index') }}">Bons de Commande</a></li>
                                <li><a class="dropdown-item" href="{{ route('bon_livraisons.index') }}">Bons de Livraison</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarAdminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Administration
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarAdminDropdown">
                                <li><a class="dropdown-item" href="{{ route('articles.index') }}">Articles</a></li>
                                <li><a class="dropdown-item" href="{{ route('gazoils.index') }}">Gazoils</a></li>
                                <li><a class="dropdown-item" href="{{ route('employes.index') }}">Employés</a></li>
                                <li><a class="dropdown-item" href="{{ route('fournisseurs.index') }}">Fournisseurs</a></li>
                                <li><a class="dropdown-item" href="{{ route('cheques.index') }}">Chèques</a></li>
                                <li><a class="dropdown-item" href="{{ route('encaissement_clients.index') }}">Encaissement Clients</a></li>
                                <li><a class="dropdown-item" href="{{ route('mouvement_stocks.index') }}">Mouvements de Stock</a></li>
                                <li><a class="dropdown-item" href="{{ route('operation_caisses.index') }}">Opérations de Caisse</a></li>
                                <li><a class="dropdown-item" href="{{ route('reparations.index') }}">Réparations</a></li>
                                <li><a class="dropdown-item" href="{{ route('tache_plannings.index') }}">Tâches Planning</a></li>
                                <li><a class="dropdown-item" href="{{ route('rapport.index') }}">Rapports</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                <i class="bi bi-bar-chart-fill me-1"></i> Tableau de bord
                            </a>
                        </li>
                    @elseif(auth()->user()->role === 'technicien')
                        <li class="nav-item"><a class="nav-link" href="{{ route('tache_plannings.index') }}">Mes Tâches</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('rapport.create') }}">Ajouter Rapport</a></li>
                    @endif
                    <li class="nav-item ms-lg-3">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm ms-lg-2"><i class="bi bi-box-arrow-right"></i> Déconnexion</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
<div class="container-fluid px-2 px-md-4">
    @yield('content')
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Enable dropdowns for all devices
        var dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        dropdownToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                var menu = toggle.nextElementSibling;
                if (menu.classList.contains('show')) {
                    menu.classList.remove('show');
                } else {
                    document.querySelectorAll('.dropdown-menu.show').forEach(function(openMenu) {
                        openMenu.classList.remove('show');
                    });
                    menu.classList.add('show');
                }
            });
        });
        // Hide dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(function(openMenu) {
                    openMenu.classList.remove('show');
                });
            }
        });
    });
</script>
</body>
</html>
