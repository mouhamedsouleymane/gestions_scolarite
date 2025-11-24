@extends('layouts.app')

@section('title', 'Rapport Bulletins')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Rapport des Bulletins</h1>
        <div>
            <a href="{{ route('rapports.bulletins', ['export' => 1]) }}" class="btn btn-danger">
                <i class="bi bi-file-pdf me-2"></i>Exporter PDF
            </a>
            <a href="{{ route('rapports.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['total'] }}</h3>
                    <p class="mb-0">Total Bulletins</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['admis'] }}</h3>
                    <p class="mb-0">Admis</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['echecs'] }}</h3>
                    <p class="mb-0">Échecs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>{{ number_format($stats['moyenne_generale'], 2) }}</h3>
                    <p class="mb-0">Moyenne Générale</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des bulletins groupés -->
    <!-- Graphique: Taux de réussite par filière -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Taux de réussite par filière</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="filter-annee" class="form-label small">Année académique</label>
                    <select id="filter-annee" class="form-select">
                        <option value="">Toutes les années (actuelle)</option>
                        @foreach ($annees as $annee)
                            <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filter-filiere" class="form-label small">Filière</label>
                    <select id="filter-filiere" class="form-select">
                        <option value="">Toutes les filières</option>
                        @foreach ($filieres as $f)
                            <option value="{{ $f->id }}">{{ $f->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button id="filter-reset" class="btn btn-outline-secondary ms-auto">Réinitialiser</button>
                </div>
            </div>

            <div id="chart-container" class="position-relative">
                <div id="chart-loader" class="position-absolute top-50 start-50 translate-middle text-center d-none"
                    style="z-index:10;">
                    <div class="spinner-border text-primary" role="status" style="width:3rem;height:3rem;">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <div class="mt-2 small text-muted">Chargement des statistiques...</div>
                </div>

                <div id="chart-error" class="alert alert-danger d-none" role="alert">
                    Impossible de charger les statistiques. Réessayez ou contactez l'administrateur.
                </div>

                <canvas id="chart-bulletins" height="120"></canvas>
            </div>
        </div>
    </div>

    @foreach ($groupedBulletins as $filiere => $niveaux)
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-book me-2"></i>{{ $filiere }}</h5>
            </div>
            <div class="card-body p-0">
                @foreach ($niveaux as $niveau => $bulletins)
                    <div class="border-bottom">
                        <div class="bg-light p-3">
                            <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>{{ $niveau }}
                                ({{ $bulletins->count() }} bulletins)
                            </h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Matricule</th>
                                        <th>Nom & Prénom</th>
                                        <th>Semestre</th>
                                        <th>Moyenne</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bulletins as $bulletin)
                                        <tr>
                                            <td>{{ $bulletin->matricule }}</td>
                                            <td>{{ $bulletin->nom }} {{ $bulletin->prenom }}</td>
                                            <td>{{ $bulletin->semestre }}</td>
                                            <td>{{ number_format($bulletin->moyenne, 2) }}</td>
                                            <td>
                                                @if ($bulletin->moyenne >= 10)
                                                    <span class="badge bg-success">Admis</span>
                                                @else
                                                    <span class="badge bg-danger">Échec</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    @push('scripts')
        <!-- Chart.js via CDN pour éviter modification npm immédiate -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            let bulletinsChart = null;

            function buildChart(ctx, labels, dataValues) {
                if (bulletinsChart) {
                    bulletinsChart.data.labels = labels;
                    bulletinsChart.data.datasets[0].data = dataValues;
                    bulletinsChart.update();
                    return;
                }

                bulletinsChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Taux de réussite (%)',
                            data: dataValues,
                            backgroundColor: 'rgba(75, 192, 192, 0.6)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            }

            async function fetchAndRender(annee = '', filiere = '') {
                // UI elements
                const selectAnnee = document.getElementById('filter-annee');
                const selectFiliere = document.getElementById('filter-filiere');
                const loader = document.getElementById('chart-loader');
                const errorBox = document.getElementById('chart-error');

                // show loader, hide error, disable controls
                loader.classList.remove('d-none');
                errorBox.classList.add('d-none');
                selectAnnee.disabled = true;
                selectFiliere.disabled = true;

                try {
                    const params = new URLSearchParams();
                    if (annee) params.append('annee', annee);
                    if (filiere) params.append('filiere', filiere);

                    const url = '{{ route('rapports.bulletins.stats') }}' + (params.toString() ? ('?' + params
                        .toString()) : '');
                    const res = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (!res.ok) throw new Error('Erreur réseau');
                    const data = await res.json();

                    const labels = data.by_filiere.map(i => i.filiere);
                    const taux = data.by_filiere.map(i => i.taux_reussite);

                    const ctx = document.getElementById('chart-bulletins').getContext('2d');
                    buildChart(ctx, labels, taux);
                } catch (err) {
                    console.error('Impossible de charger les statistiques des bulletins', err);
                    // show error message
                    errorBox.classList.remove('d-none');
                } finally {
                    // hide loader and enable controls
                    loader.classList.add('d-none');
                    selectAnnee.disabled = false;
                    selectFiliere.disabled = false;
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                const selectAnnee = document.getElementById('filter-annee');
                const selectFiliere = document.getElementById('filter-filiere');
                const resetBtn = document.getElementById('filter-reset');

                // initial load
                fetchAndRender(selectAnnee.value, selectFiliere.value);

                selectAnnee.addEventListener('change', () => fetchAndRender(selectAnnee.value, selectFiliere.value));
                selectFiliere.addEventListener('change', () => fetchAndRender(selectAnnee.value, selectFiliere.value));
                resetBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    selectAnnee.value = '';
                    selectFiliere.value = '';
                    fetchAndRender('', '');
                });
            });
        </script>
    @endpush

@endsection
