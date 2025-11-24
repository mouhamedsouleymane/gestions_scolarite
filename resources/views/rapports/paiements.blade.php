@extends('layouts.app')

@section('title', 'Rapport Paiements')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Rapport des Paiements</h1>
        <div>
            <a href="{{ route('rapports.paiements', ['export' => 1]) }}" class="btn btn-danger">
                <i class="bi bi-file-pdf me-2"></i>Exporter PDF Global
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
                    <h3>{{ $stats['total_paiements'] }}</h3>
                    <p class="mb-0">Total Paiements</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ number_format($stats['montant_total']) }} FCFA</h3>
                    <p class="mb-0">Montant Payé</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ number_format($stats['montant_attendu']) }} FCFA</h3>
                    <p class="mb-0">Montant Attendu</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3>{{ number_format($stats['montant_restant']) }} FCFA</h3>
                    <p class="mb-0">Montant Restant</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Groupement par filière et niveau -->
    @php
        $groupedPaiements = [];
        foreach ($paiements as $paiement) {
            $filiereNom = $paiement->inscription->filiere->nom;
            $niveauNom = $paiement->inscription->niveau->nom;
            $key = $filiereNom . '|' . $niveauNom;

            if (!isset($groupedPaiements[$key])) {
                $groupedPaiements[$key] = [
                    'filiere' => $filiereNom,
                    'niveau' => $niveauNom,
                    'paiements' => [],
                    'stats' => [
                        'total_paiements' => 0,
                        'montant_total' => 0,
                        'montant_attendu' => 0,
                        'montant_restant' => 0,
                    ],
                ];
            }

            $groupedPaiements[$key]['paiements'][] = $paiement;
            $groupedPaiements[$key]['stats']['total_paiements']++;
            $groupedPaiements[$key]['stats']['montant_total'] += $paiement->montant_paye;
            $groupedPaiements[$key]['stats']['montant_attendu'] += $paiement->montant_a_payer;
            $groupedPaiements[$key]['stats']['montant_restant'] += $paiement->montant_restant;
        }
    @endphp

    <!-- Cartes par groupe -->
    @foreach ($groupedPaiements as $key => $group)
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-building me-2"></i>{{ $group['filiere'] }} - {{ $group['niveau'] }}
                </h5>
                <div>
                    <a href="{{ route('rapports.paiements', ['export' => 1, 'filiere' => $group['filiere'], 'niveau' => $group['niveau']]) }}"
                        class="btn btn-sm btn-danger">
                        <i class="bi bi-file-pdf me-1"></i>Exporter PDF
                    </a>
                </div>
            </div>

            <!-- Statistiques du groupe -->
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-primary">{{ $group['stats']['total_paiements'] }}</h5>
                                <p class="mb-0 text-muted">Paiements</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-success">{{ number_format($group['stats']['montant_total']) }} FCFA</h5>
                                <p class="mb-0 text-muted">Payé</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-warning">{{ number_format($group['stats']['montant_attendu']) }} FCFA</h5>
                                <p class="mb-0 text-muted">Attendu</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-danger">{{ number_format($group['stats']['montant_restant']) }} FCFA</h5>
                                <p class="mb-0 text-muted">Restant</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tableau des paiements du groupe -->
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Matricule</th>
                                <th>Nom & Prénom</th>
                                <th>Montant à Payer</th>
                                <th>Montant Payé</th>
                                <th>Montant Restant</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($group['paiements'] as $paiement)
                                <tr>
                                    <td>{{ $paiement->inscription->matricule }}</td>
                                    <td>{{ $paiement->inscription->nom }} {{ $paiement->inscription->prenom }}</td>
                                    <td>{{ number_format($paiement->montant_a_payer) }} FCFA</td>
                                    <td>{{ number_format($paiement->montant_paye) }} FCFA</td>
                                    <td>{{ number_format($paiement->montant_restant) }} FCFA</td>
                                    <td>
                                        @if ($paiement->statut == 'complet')
                                            <span class="badge bg-success">Complet</span>
                                        @else
                                            <span class="badge bg-warning">Partiel</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
@endsection
