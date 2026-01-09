@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-dark fw-bold">Tableau de Bord</h1>
    <div class="text-muted">
        <i class="bi bi-calendar3"></i> {{ now()->format('d/m/Y') }}
    </div>
</div>

<!-- Statistiques principales -->
<div class="row g-4 mb-4">
    @can('inscription-list')
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);">
            <div class="card-body p-4">
                <div class="text-center">
                    <div class="bg-gradient rounded-3 p-3 mx-auto mb-3" style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%); width: fit-content;">
                        <i class="bi bi-people text-white fs-4"></i>
                    </div>
                    <div class="text-light small text-uppercase fw-semibold">Étudiants</div>
                    <div class="fs-2 fw-bold text-white">{{ number_format($stats['etudiants']) }}</div>
                    <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                        <span class="badge text-white px-2 py-1" style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);"><i class="bi bi-people me-1"></i>Total</span>
                        <span class="badge bg-success px-2 py-1"><i class="bi bi-award me-1"></i>{{ $stats['boursiers'] }} boursiers</span>
                        <span class="badge bg-info px-2 py-1"><i class="bi bi-cash me-1"></i>{{ $stats['etudiants'] - $stats['boursiers'] }} payants</span>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('inscriptions.index') }}" class="btn btn-light btn-sm text-dark fw-semibold">
                            <i class="bi bi-eye me-1"></i>Voir en détails
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endcan

    @can('paiement-list')
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #8e44ad 0%, #9b59b6 100%);">
            <div class="card-body p-4">
                <div class="text-center">
                    <div class="bg-gradient rounded-3 p-3 mx-auto mb-3" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); width: fit-content;">
                        <i class="bi bi-cash-coin text-white fs-4"></i>
                    </div>
                    <div class="text-light small text-uppercase fw-semibold">Paiements</div>
                    <div class="fs-2 fw-bold text-white">{{ number_format($stats['paiements_total'], 0, ',', ' ') }}</div>
                    <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                        <span class="badge text-white px-2 py-1" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);"><i class="bi bi-currency-exchange me-1"></i>FCFA</span>
                        <span class="badge bg-success px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Collectés</span>
                        <span class="badge bg-warning px-2 py-1"><i class="bi bi-hourglass-split me-1"></i>En cours</span>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('paiements.index') }}" class="btn btn-light btn-sm text-dark fw-semibold">
                            <i class="bi bi-eye me-1"></i>Voir en détails
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endcan

    @can('user-list')
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #16a085 0%, #1abc9c 100%);">
            <div class="card-body p-4">
                <div class="text-center">
                    <div class="bg-gradient rounded-3 p-3 mx-auto mb-3" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); width: fit-content;">
                        <i class="bi bi-person-workspace text-white fs-4"></i>
                    </div>
                    <div class="text-light small text-uppercase fw-semibold">Enseignants</div>
                    <div class="fs-2 fw-bold text-white">{{ $stats['enseignants'] }}</div>
                    <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                        <span class="badge text-white px-2 py-1" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);"><i class="bi bi-person-check me-1"></i>Actifs</span>
                        <span class="badge bg-primary px-2 py-1"><i class="bi bi-diagram-3-fill me-1"></i>{{ $stats['filieres'] }} filières</span>
                        <span class="badge bg-secondary px-2 py-1"><i class="bi bi-mortarboard-fill me-1"></i>Qualifiés</span>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('enseignants.index') }}" class="btn btn-light btn-sm text-dark fw-semibold">
                            <i class="bi bi-eye me-1"></i>Voir en détails
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endcan

    @can('inscription-list')
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #d35400 0%, #e67e22 100%);">
            <div class="card-body p-4">
                <div class="text-center">
                    <div class="bg-gradient rounded-3 p-3 mx-auto mb-3" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); width: fit-content;">
                        <i class="bi bi-diagram-3 text-white fs-4"></i>
                    </div>
                    <div class="text-light small text-uppercase fw-semibold">Filières</div>
                    <div class="fs-2 fw-bold text-white">{{ $stats['filieres'] }}</div>
                    <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                        <span class="badge text-white px-2 py-1" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);"><i class="bi bi-diagram-3 me-1"></i>Total</span>
                        <span class="badge bg-success px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Actives</span>
                        <span class="badge bg-info px-2 py-1"><i class="bi bi-mortarboard-fill me-1"></i>Programmes</span>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('filieres.index') }}" class="btn btn-light btn-sm text-dark fw-semibold">
                            <i class="bi bi-eye me-1"></i>Voir en détails
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endcan
</div>

<!-- Graphiques et données -->
<div class="row g-4">
    @can('inscription-list')
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);">
            <div class="card-header border-0 py-3" style="background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);">
                <h5 class="card-title mb-0 fw-bold text-white">
                    <i class="bi bi-pie-chart text-light me-2"></i>
                    Répartition des Étudiants (Année Actuelle)
                </h5>
            </div>
            <div class="card-body text-center">
                @if($repartition->count() > 0)
                    <div style="height: 300px; position: relative;">
                        <canvas id="repartitionChart"></canvas>
                    </div>
                    <div class="mt-3">
                        @foreach($repartition as $index => $filiere)
                            <span class="badge me-2 mb-1" style="background-color: {{ ['#667eea', '#f093fb', '#4facfe', '#fa709a', '#36d1dc', '#5ee7df'][$index % 6] }}">
                                {{ $filiere->nom }} ({{ $filiere->total }})
                            </span>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-light py-4">
                        <i class="bi bi-inbox fs-1"></i>
                        <p class="mt-2">Aucune donnée disponible</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endcan

    @can('emploi-du-temps-list')
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
            <div class="card-header border-0 py-3" style="background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);">
                <h5 class="card-title mb-0 fw-bold text-white">
                    <i class="bi bi-calendar-week text-light me-2"></i>
                    Emplois du Temps Récents
                </h5>
            </div>
            <div class="card-body">
                @forelse($activites as $filiere => $niveaux)
                    @foreach($niveaux as $niveau => $creneaux)
                        <div class="mb-3">
                            <div class="fw-bold text-white mb-2">
                                <i class="bi bi-diagram-3 me-1"></i>{{ $filiere }} - {{ $niveau }}
                            </div>
                            @foreach($creneaux->take(2) as $creneau)
                                <div class="d-flex align-items-center mb-2 p-2 rounded" style="background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);">
                                    <div class="flex-shrink-0">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                             style="width: 35px; height: 35px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <i class="bi bi-book text-white small"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <div class="fw-semibold text-white small">{{ $creneau->matiere->nom ?? 'N/A' }}</div>
                                        <small class="text-light">{{ $creneau->enseignant->nom ?? '' }} {{ $creneau->enseignant->prenom ?? '' }}</small>
                                        <div class="text-light small">{{ ucfirst($creneau->jour_semaine) }} {{ $creneau->heure_debut->format('H:i') }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                @empty
                    <div class="text-center text-light py-4">
                        <i class="bi bi-calendar-x fs-1"></i>
                        <p class="mt-2">Aucun emploi du temps configuré</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endcan
</div>

<!-- Actions rapides -->
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);">
            <div class="card-header border-0 py-3" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
                <h5 class="card-title mb-0 fw-bold text-white">
                    <i class="bi bi-lightning text-light me-2"></i>
                    Actions Rapides
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @can('inscription-create')
                    <div class="col-md-3">
                        <a href="{{ route('inscriptions.create') }}" class="btn btn-light w-100 py-3 text-dark fw-semibold">
                            <i class="bi bi-person-plus fs-4 d-block mb-2"></i>
                            Nouvelle Inscription
                        </a>
                    </div>
                    @endcan
                    @can('paiement-create')
                    <div class="col-md-3">
                        <a href="{{ route('paiements.create') }}" class="btn btn-light w-100 py-3 text-dark fw-semibold">
                            <i class="bi bi-cash-stack fs-4 d-block mb-2"></i>
                            Nouveau Paiement
                        </a>
                    </div>
                    @endcan
                    @can('emploi-du-temps-create')
                    <div class="col-md-3">
                        <a href="{{ route('emplois-du-temps.create') }}" class="btn btn-light w-100 py-3 text-dark fw-semibold">
                            <i class="bi bi-calendar-week fs-4 d-block mb-2"></i>
                            Nouvel Emploi du Temps
                        </a>
                    </div>
                    @endcan
                    @can('note-list')
                    <div class="col-md-3">
                        <a href="{{ route('bulletins.index') }}" class="btn btn-light w-100 py-3 text-dark fw-semibold">
                            <i class="bi bi-file-earmark-text fs-4 d-block mb-2"></i>
                            Voir Bulletins
                        </a>
                    </div>
                    @endcan
                </div>
                <div class="row g-3 mt-2">
                    @hasrole('Admin')
                    <div class="col-md-6">
                        <a href="{{ route('sauvegardes.index') }}" class="btn btn-light w-100 py-2 text-dark fw-semibold">
                            <i class="bi bi-archive me-2"></i>
                            Gérer Sauvegardes
                        </a>
                    </div>
                    @endhasrole
                    <div class="col-md-6">
                        <a href="{{ route('alertes.index') }}" class="btn btn-light w-100 py-2 text-dark fw-semibold">
                            <i class="bi bi-bell me-2"></i>
                            Voir Alertes
                            @if($stats['alertes_non_lues'] > 0)
                                <span class="badge bg-danger ms-1">{{ $stats['alertes_non_lues'] }}</span>
                            @endif
                        </a>
                    </div>
                </div>
                @if($stats['alertes_non_lues'] > 0)
                <div class="row g-3 mt-2">
                    <div class="col-12">
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div>
                                <strong>{{ $stats['alertes_non_lues'] }} alerte(s) non lue(s)</strong> - 
                                <a href="{{ route('alertes.index') }}" class="alert-link">Voir les alertes</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@if($repartition->count() > 0)
const ctx = document.getElementById('repartitionChart').getContext('2d');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: [
            @foreach($repartition as $filiere)
                '{{ $filiere->nom }}',
            @endforeach
        ],
        datasets: [{
            data: [
                @foreach($repartition as $filiere)
                    {{ $filiere->total }},
                @endforeach
            ],
            backgroundColor: [
                '#667eea', '#f093fb', '#4facfe', '#fa709a', '#36d1dc', '#5ee7df'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
@endif
</script>
@endpush
