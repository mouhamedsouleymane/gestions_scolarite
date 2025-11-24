<nav x-data="{ open: false }" class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <x-application-logo class="d-inline-block align-text-top" style="height: 2rem;" />
            <span class="ms-2 d-none d-md-inline">Gestion Scolarité</span>
        </a>

        <!-- Hamburger Menu Button -->
        <button class="navbar-toggler" type="button" @click="open = !open" aria-controls="navbarNav"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="nav-link">
                        <i class="bi bi-speedometer2 me-1"></i> {{ __('Dashboard') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('annee-academiques.index')" :active="request()->routeIs('annee-academiques*')" class="nav-link">
                        <i class="bi bi-calendar-event me-1"></i> Années Académiques
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('filieres.index')" :active="request()->routeIs('filieres*')" class="nav-link">
                        <i class="bi bi-book me-1"></i> Filières
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('niveaux.index')" :active="request()->routeIs('niveaux*')" class="nav-link">
                        <i class="bi bi-bar-chart me-1"></i> Niveaux
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('semestres.index')" :active="request()->routeIs('semestres*')" class="nav-link">
                        <i class="bi bi-calendar-range me-1"></i> Semestres
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('matieres.index')" :active="request()->routeIs('matieres*')" class="nav-link">
                        <i class="bi bi-journal me-1"></i> Matières
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('inscriptions.index')" :active="request()->routeIs('inscriptions*')" class="nav-link">
                        <i class="bi bi-person-plus me-1"></i> Inscriptions
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('bulletins.index')" :active="request()->routeIs('bulletins*')" class="nav-link">
                        <i class="bi bi-clipboard-data me-1"></i> Bulletins
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('paiements.index')" :active="request()->routeIs('paiements*')" class="nav-link">
                        <i class="bi bi-cash-coin me-1"></i> Paiements
                    </x-nav-link>
                </li>
            </ul>

            <!-- Settings Dropdown -->
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li>
                            <x-dropdown-link :href="route('profile.edit')" class="dropdown-item">
                                <i class="bi bi-person me-2"></i> {{ __('Profile') }}
                            </x-dropdown-link>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i> {{ __('Log Out') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{ 'd-block': open, 'd-none': !open }" class="d-lg-none">
        <div class="bg-light pt-2 pb-3 border-top">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="nav-link">
                            <i class="bi bi-speedometer2 me-2"></i> {{ __('Dashboard') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('annee-academiques.index')" :active="request()->routeIs('annee-academiques*')" class="nav-link">
                            <i class="bi bi-calendar-event me-2"></i> Années Académiques
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('filieres.index')" :active="request()->routeIs('filieres*')" class="nav-link">
                            <i class="bi bi-book me-2"></i> Filières
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('niveaux.index')" :active="request()->routeIs('niveaux*')" class="nav-link">
                            <i class="bi bi-bar-chart me-2"></i> Niveaux
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('semestres.index')" :active="request()->routeIs('semestres*')" class="nav-link">
                            <i class="bi bi-calendar-range me-2"></i> Semestres
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('matieres.index')" :active="request()->routeIs('matieres*')" class="nav-link">
                            <i class="bi bi-journal me-2"></i> Matières
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('inscriptions.index')" :active="request()->routeIs('inscriptions*')" class="nav-link">
                            <i class="bi bi-person-plus me-2"></i> Inscriptions
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('bulletins.index')" :active="request()->routeIs('bulletins*')" class="nav-link">
                            <i class="bi bi-clipboard-data me-2"></i> Bulletins
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('paiements.index')" :active="request()->routeIs('paiements*')" class="nav-link">
                            <i class="bi bi-cash-coin me-2"></i> Paiements
                        </x-responsive-nav-link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-top bg-white">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="px-4">
                            <div class="fw-bold">{{ Auth::user()->name }}</div>
                            <div class="text-muted small">{{ Auth::user()->email }}</div>
                        </div>

                        <div class="mt-3">
                            <x-responsive-nav-link :href="route('profile.edit')" class="nav-link">
                                <i class="bi bi-person me-2"></i> {{ __('Profile') }}
                            </x-responsive-nav-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                                    <i class="bi bi-box-arrow-right me-2"></i> {{ __('Log Out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Include Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Include Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.5rem 1rem;
    }

    .navbar-nav .nav-item .nav-link.active {
        color: #0d6efd;
        font-weight: 500;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
    }
</style>
<nav x-data="{ open: false }" class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <x-application-logo class="d-inline-block align-text-top" style="height: 2rem;" />
            <span class="ms-2 d-none d-md-inline">Gestion Scolarité</span>
        </a>

        <!-- Hamburger Menu Button -->
        <button class="navbar-toggler" type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'"
            aria-controls="navbarNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="nav-link">
                        <i class="bi bi-speedometer2 me-1"></i> {{ __('Dashboard') }}
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('annee-academiques.index')" :active="request()->routeIs('annee-academiques*')" class="nav-link">
                        <i class="bi bi-calendar-event me-1"></i> Années Académiques
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('filieres.index')" :active="request()->routeIs('filieres*')" class="nav-link">
                        <i class="bi bi-book me-1"></i> Filières
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('niveaux.index')" :active="request()->routeIs('niveaux*')" class="nav-link">
                        <i class="bi bi-bar-chart me-1"></i> Niveaux
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('semestres.index')" :active="request()->routeIs('semestres*')" class="nav-link">
                        <i class="bi bi-calendar-range me-1"></i> Semestres
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('matieres.index')" :active="request()->routeIs('matieres*')" class="nav-link">
                        <i class="bi bi-journal me-1"></i> Matières
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('inscriptions.index')" :active="request()->routeIs('inscriptions*')" class="nav-link">
                        <i class="bi bi-person-plus me-1"></i> Inscriptions
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('bulletins.index')" :active="request()->routeIs('bulletins*')" class="nav-link">
                        <i class="bi bi-clipboard-data me-1"></i> Bulletins
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :href="route('paiements.index')" :active="request()->routeIs('paiements*')" class="nav-link">
                        <i class="bi bi-cash-coin me-1"></i> Paiements
                    </x-nav-link>
                </li>
            </ul>

            <!-- Settings Dropdown -->
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i> {{ __('Profile') }}
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i> {{ __('Log Out') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div x-show="open" x-cloak class="d-lg-none bg-light border-top">
        <div class="container-fluid py-2">
            <div class="row">
                <div class="col-12">
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="nav-link">
                        <i class="bi bi-speedometer2 me-2"></i> {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('annee-academiques.index')" :active="request()->routeIs('annee-academiques*')" class="nav-link">
                        <i class="bi bi-calendar-event me-2"></i> Années Académiques
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('filieres.index')" :active="request()->routeIs('filieres*')" class="nav-link">
                        <i class="bi bi-book me-2"></i> Filières
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('niveaux.index')" :active="request()->routeIs('niveaux*')" class="nav-link">
                        <i class="bi bi-bar-chart me-2"></i> Niveaux
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('semestres.index')" :active="request()->routeIs('semestres*')" class="nav-link">
                        <i class="bi bi-calendar-range me-2"></i> Semestres
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('matieres.index')" :active="request()->routeIs('matieres*')" class="nav-link">
                        <i class="bi bi-journal me-2"></i> Matières
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('inscriptions.index')" :active="request()->routeIs('inscriptions*')" class="nav-link">
                        <i class="bi bi-person-plus me-2"></i> Inscriptions
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('bulletins.index')" :active="request()->routeIs('bulletins*')" class="nav-link">
                        <i class="bi bi-clipboard-data me-2"></i> Bulletins
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('paiements.index')" :active="request()->routeIs('paiements*')" class="nav-link">
                        <i class="bi bi-cash-coin me-2"></i> Paiements
                    </x-responsive-nav-link>
                </div>
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-3 border-top">
                <div class="px-4">
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                    <div class="text-muted small">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3">
                    <x-responsive-nav-link :href="route('profile.edit')" class="nav-link">
                        <i class="bi bi-person me-2"></i> {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                            <i class="bi bi-box-arrow-right me-2"></i> {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Include Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Include Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    [x-cloak] {
        display: none !important;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
    }

    .navbar-nav .nav-item .nav-link.active {
        color: #0d6efd;
        font-weight: 500;
        background-color: rgba(13, 110, 253, 0.1);
    }

    .dropdown-item {
        display: flex;
        align-items: center;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
    }
</style>
