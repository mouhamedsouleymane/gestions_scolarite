<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Gestion Scolarité</title>



    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js" defer></script>



    <style>
        [x-cloak] {
            display: none !important;
        }

        .sidebar-nav .nav-link.active {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
            font-weight: 500;
        }
    </style>
</head>

<body
    style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: url('https://images.pexels.com/photos/207692/pexels-photo-207692.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop') no-repeat center center fixed; background-size: cover; min-height: 100vh;">
    <div class="min-h-screen">
        <!-- Navigation Bar -->
        <nav x-data="{ open: false }" class="navbar navbar-expand-lg navbar-white bg-white border-bottom shadow-sm">
            <div class="container-fluid">
                <!-- Logo -->
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <x-application-logo class="d-inline-block align-text-top" style="height: 2rem;" />
                    <span class="ms-2">Gestion Scolarité</span>
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-2 col-md-3 d-none d-md-block bg-dark sidebar"
                    style="min-height: calc(100vh - 76px);">
                    <div class="position-sticky pt-3">
                        <ul class="nav flex-column sidebar-nav">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                    href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a>
                            </li>

                            <li class="nav-item mt-3 border-top pt-3">
                                <h6 class="nav-link text-white-50 text-uppercase">Gestion Pédagogique</h6>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('annee-academiques*') ? 'active' : '' }}"
                                    href="{{ route('annee-academiques.index') }}">
                                    <i class="bi bi-calendar-event me-2"></i> Années Académiques
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('filieres*') ? 'active' : '' }}"
                                    href="{{ route('filieres.index') }}">
                                    <i class="bi bi-book me-2"></i> Filières
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('niveaux*') ? 'active' : '' }}"
                                    href="{{ route('niveaux.index') }}">
                                    <i class="bi bi-bar-chart me-2"></i> Niveaux
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('semestres*') ? 'active' : '' }}"
                                    href="{{ route('semestres.index') }}">
                                    <i class="bi bi-calendar-range me-2"></i> Semestres
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('matieres*') ? 'active' : '' }}"
                                    href="{{ route('matieres.index') }}">
                                    <i class="bi bi-journal me-2"></i> Matières
                                </a>
                            </li>
                            @auth
                                @php
                                    $user = auth()->user();
                                    $isEnseignant = $user->enseignant ?? false;
                                    $isAdmin = false;
                                    if (method_exists($user, 'hasRole')) {
                                        $isAdmin = $user->hasRole('Admin') || $user->hasRole('admin');
                                    } elseif (method_exists($user, 'isAdmin')) {
                                        $isAdmin = $user->isAdmin();
                                    }
                                @endphp
                                @if ($isEnseignant || $isAdmin)
                                    <li class="nav-item">
                                        <a class="nav-link text-white {{ request()->routeIs('enseignants.cahier*') ? 'active' : '' }}"
                                            href="{{ route('enseignants.cahier.index') }}">
                                            <i class="bi bi-journal-text me-2"></i> Cahier de texte
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link text-white {{ request()->routeIs('enseignants.taches*') ? 'active' : '' }}"
                                            href="{{ route('enseignants.taches.index') }}">
                                            <i class="bi bi-list-task me-2"></i> Tâches
                                        </a>
                                    </li>
                                @endif
                            @endauth
                            @auth
                                @php
                                    $user = auth()->user();
                                    $isEnseignant = $user->enseignant ?? false;
                                    $isAdmin = false;
                                    if (method_exists($user, 'hasRole')) {
                                        $isAdmin = $user->hasRole('Admin') || $user->hasRole('admin');
                                    } elseif (method_exists($user, 'isAdmin')) {
                                        $isAdmin = $user->isAdmin();
                                    }
                                @endphp
                                @if ($isEnseignant || $isAdmin)
                                    <li class="nav-item">
                                        <a class="nav-link text-white {{ request()->routeIs('enseignants.dashboard') ? 'active' : '' }}"
                                            href="{{ route('enseignants.dashboard') }}">
                                            <i class="bi bi-house-door me-2"></i> Mon espace enseignant
                                        </a>
                                    </li>
                                @endif
                            @endauth

                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('enseignants*') ? 'active' : '' }}"
                                    href="{{ route('enseignants.index') }}">
                                    <i class="bi bi-person-workspace me-2"></i> Enseignants
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('emplois-du-temps*') ? 'active' : '' }}"
                                    href="{{ route('emplois-du-temps.index') }}">
                                    <i class="bi bi-calendar-week me-2"></i> Emplois du Temps
                                </a>
                            </li>

                            <li class="nav-item mt-3 border-top pt-3">
                                <h6 class="nav-link text-white-50 text-uppercase">Gestion des Étudiants</h6>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('inscriptions*') ? 'active' : '' }}"
                                    href="{{ route('inscriptions.index') }}">
                                    <i class="bi bi-person-plus me-2"></i> Inscriptions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('notes*') ? 'active' : '' }}"
                                    href="{{ route('notes.index') }}">
                                    <i class="bi bi-pencil-square me-2"></i> Notes
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('bulletins*') ? 'active' : '' }}"
                                    href="{{ route('bulletins.index') }}">
                                    <i class="bi bi-clipboard-data me-2"></i> Bulletins
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('stages*') ? 'active' : '' }}"
                                    href="{{ route('stages.index') }}">
                                    <i class="bi bi-person-workspace me-2"></i> Stages
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('salles*') ? 'active' : '' }}"
                                    href="{{ route('salles.index') }}">
                                    <i class="bi bi-building me-2"></i> Salles
                                </a>
                            </li>

                            <li class="nav-item mt-3 border-top pt-3">
                                <h6 class="nav-link text-white-50 text-uppercase">Finances</h6>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('paiements*') ? 'active' : '' }}"
                                    href="{{ route('paiements.index') }}">
                                    <i class="bi bi-cash-coin me-2"></i> Paiements
                                </a>
                            </li>

                            <li class="nav-item mt-3 border-top pt-3">
                                <h6 class="nav-link text-white-50 text-uppercase">Administration</h6>
                            </li>
                            @role('Admin')
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ request()->routeIs('admin.rbac.*') ? 'active' : '' }}"
                                        href="{{ route('admin.rbac.index') }}">
                                        <i class="bi bi-shield-lock me-2"></i> Rôles & Permissions
                                    </a>
                                </li>
                            @endrole
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('rapports*') ? 'active' : '' }}"
                                    href="{{ route('rapports.index') }}">
                                    <i class="bi bi-file-text me-2"></i> Rapports
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('alertes*') ? 'active' : '' }}"
                                    href="{{ route('alertes.index') }}">
                                    <i class="bi bi-bell me-2"></i> Alertes
                                    @if (isset($stats['alertes_non_lues']) && $stats['alertes_non_lues'] > 0)
                                        <span class="badge bg-danger ms-1">{{ $stats['alertes_non_lues'] }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('sauvegardes*') ? 'active' : '' }}"
                                    href="{{ route('sauvegardes.index') }}">
                                    <i class="bi bi-archive me-2"></i> Sauvegardes
                                </a>
                            </li>

                            <li class="nav-item mt-3 border-top pt-3">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="nav-link text-white bg-transparent border-0 w-100 text-start">
                                        <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Main content -->
                <div class="col-lg-10 col-md-9 ms-sm-auto px-md-4 pt-3">
                    <!-- Page Heading -->
                    @if (isset($header))
                        <header class="bg-white shadow-sm rounded mb-4">
                            <div class="container-fluid py-3">
                                <h1 class="h3 mb-0">{{ $header }}</h1>
                            </div>
                        </header>
                    @endif

                    <!-- Session Messages -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Page Content -->
                    <main>
                        @yield('content')
                    </main>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



    @stack('modals')
    @stack('scripts')



    <script>
        // Fermer le sidebar sur mobile après clic sur un lien
        document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    const navbarToggler = document.querySelector('.navbar-toggler');
                    if (navbarToggler) {
                        navbarToggler.click();
                    }
                }
            });
        });
    </script>
</body>

</html>
