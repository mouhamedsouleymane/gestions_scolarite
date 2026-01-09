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

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js" defer></script>

    <style>
        :root {
            --sidebar-width: 280px;
            --navbar-height: 70px;
            --primary-color: #0d6efd;
            --sidebar-bg: #1e293b;
        }

        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: url('https://images.pexels.com/photos/207692/pexels-photo-207692.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop') no-repeat center center fixed;
            background-size: cover;
            overflow-x: hidden;
        }

        /* Layout Structure */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: #fff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1050;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-closed .sidebar {
            transform: translateX(-100%);
        }

        /* Glassmorphism for main containers to ensure readability against background */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 0;
            display: flex;
            flex-direction: column;

        }

        .sidebar-closed .main-content {
            margin-left: 0;
        }

        /* Navbar Styling */
        .navbar {
            height: var(--navbar-height);
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1040;
        }

        /* Sidebar Items */
        .sidebar-nav {
            padding: 1.5rem 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: rgba(255, 255, 255, 0.7);
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            transition: all 0.2s;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .nav-link.active {
            color: #fff;
            background-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        .nav-link i {
            font-size: 1.25rem;
            margin-right: 0.75rem;
        }

        .section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255, 255, 255, 0.4);
            margin: 1.5rem 1rem 0.75rem;
            font-weight: 700;
        }

        /* Toggle Button */
        .menu-toggle {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            background: #f1f5f9;
            border: none;
            color: #475569;
            transition: all 0.2s;
        }

        .menu-toggle:hover {
            background: #e2e8f0;
            color: var(--primary-color);
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1045;
            display: none;
        }

        /* Responsive Adjustments */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar-open .sidebar {
                transform: translateX(0);
            }

            .sidebar-open .sidebar-overlay {
                display: block;
            }

            .main-content,
            .sidebar-closed .main-content {
                margin-left: 0;
            }
        }

        /* Page Transitions */
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Glassmorphism Cards */
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body x-data="{ sidebarOpen: window.innerWidth > 992 }" :class="sidebarOpen ? 'sidebar-open' : 'sidebar-closed'">

    <div class="app-wrapper">
        <!-- Sidebar Overlay (Mobile Only) -->
        <div class="sidebar-overlay" @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="d-flex align-items-center px-4 py-4 mb-2">
                <x-application-logo style="height: 2.5rem; filter: brightness(0) invert(1);" />
                <span class="ms-3 fs-5 fw-bold text-white">Gestion Scolarité</span>
            </div>

            <nav class="sidebar-nav">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2"></i> Tableau de bord
                </a>

                @can('inscription-list')
                <div class="section-title">Gestion Pédagogique</div>
                @can('inscription-list')
                <a class="nav-link {{ request()->routeIs('annee-academiques*') ? 'active' : '' }}"
                    href="{{ route('annee-academiques.index') }}">
                    <i class="bi bi-calendar3"></i> Années Académiques
                </a>
                @endcan
                @can('inscription-list')
                <a class="nav-link {{ request()->routeIs('filieres*') ? 'active' : '' }}"
                    href="{{ route('filieres.index') }}">
                    <i class="bi bi-journal-bookmark"></i> Filières
                </a>
                @endcan
                @can('inscription-list')
                <a class="nav-link {{ request()->routeIs('niveaux*') ? 'active' : '' }}"
                    href="{{ route('niveaux.index') }}">
                    <i class="bi bi-layers"></i> Niveaux
                </a>
                @endcan
                @can('inscription-list')
                <a class="nav-link {{ request()->routeIs('semestres*') ? 'active' : '' }}"
                    href="{{ route('semestres.index') }}">
                    <i class="bi bi-calendar-range"></i> Semestres
                </a>
                @endcan
                @can('note-list')
                <a class="nav-link {{ request()->routeIs('matieres*') ? 'active' : '' }}"
                    href="{{ route('matieres.index') }}">
                    <i class="bi bi-book"></i> Matières
                </a>
                @endcan
                @endcan

                @auth
                    @php
                        $user = auth()->user();
                        $isEnseignant = \App\Models\Enseignant::where('email', $user->email)->exists();
                    @endphp

                    @if ($isEnseignant || auth()->user()->hasRole('Admin'))
                        <div class="section-title">Espace Enseignant</div>
                        <a class="nav-link {{ request()->routeIs('enseignants.dashboard') ? 'active' : '' }}"
                            href="{{ route('enseignants.dashboard') }}">
                            <i class="bi bi-person-badge"></i> Mon Espace
                        </a>
                        @can('cahier-de-texte-list')
                        <a class="nav-link {{ request()->routeIs('enseignants.cahier*') ? 'active' : '' }}"
                            href="{{ route('enseignants.cahier.index') }}">
                            <i class="bi bi-journal-text"></i> Cahier de texte
                        </a>
                        @endcan
                        @can('cahier-de-texte-list')
                        <a class="nav-link {{ request()->routeIs('enseignants.taches*') ? 'active' : '' }}"
                            href="{{ route('enseignants.taches.index') }}">
                            <i class="bi bi-list-check"></i> Mes Tâches
                        </a>
                        @endcan
                    @endif
                @endauth

                @canany(['inscription-list', 'note-list', 'emploi-du-temps-list'])
                <div class="section-title">Scolarité</div>
                @can('user-list')
                <a class="nav-link {{ request()->routeIs('enseignants.index') ? 'active' : '' }}"
                    href="{{ route('enseignants.index') }}">
                    <i class="bi bi-people"></i> Enseignants
                </a>
                @endcan
                @can('inscription-list')
                <a class="nav-link {{ request()->routeIs('inscriptions*') ? 'active' : '' }}"
                    href="{{ route('inscriptions.index') }}">
                    <i class="bi bi-person-plus"></i> Inscriptions
                </a>
                @endcan
                @can('note-list')
                <a class="nav-link {{ request()->routeIs('notes*') ? 'active' : '' }}"
                    href="{{ route('notes.index') }}">
                    <i class="bi bi-patch-check"></i> Notes
                </a>
                @endcan
                @can('note-list')
                <a class="nav-link {{ request()->routeIs('bulletins*') ? 'active' : '' }}"
                    href="{{ route('bulletins.index') }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Bulletins
                </a>
                @endcan
                @can('emploi-du-temps-list')
                <a class="nav-link {{ request()->routeIs('emplois-du-temps*') ? 'active' : '' }}"
                    href="{{ route('emplois-du-temps.index') }}">
                    <i class="bi bi-calendar-week"></i> Emplois
                </a>
                @endcan
                @can('inscription-list')
                <a class="nav-link {{ request()->routeIs('stages*') ? 'active' : '' }}"
                    href="{{ route('stages.index') }}">
                    <i class="bi bi-building-gear"></i> Stages
                </a>
                @endcan
                @can('salle-list')
                <a class="nav-link {{ request()->routeIs('salles*') ? 'active' : '' }}"
                    href="{{ route('salles.index') }}">
                    <i class="bi bi-door-open"></i> Salles
                </a>
                @endcan
                @endcanany

                @canany(['paiement-list', 'rapport-list', 'role-list'])
                <div class="section-title">Administration</div>
                @can('paiement-list')
                <a class="nav-link {{ request()->routeIs('paiements*') ? 'active' : '' }}"
                    href="{{ route('paiements.index') }}">
                    <i class="bi bi-wallet2"></i> Paiements
                </a>
                @endcan
                @can('user-create')
                <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}"
                    href="{{ route('register') }}">
                    <i class="bi bi-person-plus-gear"></i> Nouvel Utilisateur
                </a>
                @endcan
                @can('user-list')
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                    href="{{ route('users.index') }}">
                    <i class="bi bi-people-fill"></i> Utilisateurs
                </a>
                @endcan
                @can('role-list')
                <a class="nav-link {{ request()->routeIs('admin.rbac.*') ? 'active' : '' }}"
                    href="{{ route('admin.rbac.index') }}">
                    <i class="bi bi-shield-check"></i> Rôles & Permissions
                </a>
                @endcan
                @can('rapport-list')
                <a class="nav-link {{ request()->routeIs('rapports*') ? 'active' : '' }}"
                    href="{{ route('rapports.index') }}">
                    <i class="bi bi-pie-chart"></i> Rapports
                </a>
                @endcan
                <a class="nav-link {{ request()->routeIs('alertes*') ? 'active' : '' }}"
                    href="{{ route('alertes.index') }}">
                    <i class="bi bi-bell"></i> Alertes
                    @if (isset($stats['alertes_non_lues']) && $stats['alertes_non_lues'] > 0)
                        <span class="ms-auto badge bg-danger rounded-pill">{{ $stats['alertes_non_lues'] }}</span>
                    @endif
                </a>
                @hasrole('Admin')
                <a class="nav-link {{ request()->routeIs('sauvegardes*') ? 'active' : '' }}"
                    href="{{ route('sauvegardes.index') }}">
                    <i class="bi bi-database-up"></i> Sauvegardes
                </a>
                @endhasrole
                @endcanany

                <div class="mt-4 pt-4 border-top border-secondary">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid p-0">
                    <button class="menu-toggle" @click="sidebarOpen = !sidebarOpen">
                        <i class="bi bi-list fs-4"></i>
                    </button>

                    <div class="ms-3 d-none d-sm-block">
                        <span class="text-muted small">GESTION SCOLAIRE</span>
                    </div>

                    <div class="ms-auto d-flex align-items-center">
                        <!-- Search or other items can go here -->
                        <div class="dropdown">
                            <button
                                class="btn btn-link link-dark text-decoration-none dropdown-toggle d-flex align-items-center"
                                type="button" data-bs-toggle="dropdown">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                                    style="width: 32px; height: 32px;">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i
                                            class="bi bi-person me-2"></i> Profil</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i
                                                class="bi bi-box-arrow-right me-2"></i> Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content Container -->
            <div class="container-fluid py-4 px-md-4 fade-in">
                <!-- Page Heading -->
                @if (isset($header))
                    <div class="mb-4">
                        <h1 class="h3 mb-1 fw-bold text-dark">{{ $header }}</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                                <li class="breadcrumb-item active">{{ $header }}</li>
                            </ol>
                        </nav>
                    </div>
                @endif

                <!-- Flash Messages -->
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <main>
                    @yield('content')
                </main>
            </div>

            <!-- Footer -->
            <footer class="mt-auto py-3 bg-white border-top text-center text-muted small">
                © {{ date('Y') }} ISET - Institut Supérieur d'Enseignement Technique. Tous droits réservés.
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('modals')
    @stack('scripts')

    <script>
        // Auto-close sidebar on mobile after clicking a link
        document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) {
                    // This will be handled by Alpine if we use x-on:click on links
                }
            });
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth < 992) {
                // Should we close it? Alpine usually handles state but let's be careful
            }
        });
    </script>
</body>

</html>
