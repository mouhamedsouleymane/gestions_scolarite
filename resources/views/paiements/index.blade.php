@extends('layouts.app')

@section('title', 'Gestion des Paiements')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des Paiements</h2>
        <a href="{{ route('paiements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouveau Paiement
        </a>
    </div>

    <!-- Barre de recherche -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('paiements.index') }}">
                <div class="row g-3">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control"
                                placeholder="Rechercher par nom, prénom, matricule, mode ou statut..."
                                value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Rechercher</button>
                    </div>
                </div>
                @if (request('search'))
                    <div class="mt-2">
                        <a href="{{ route('paiements.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Effacer la recherche
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    @if ($paiements->count() > 0)
        @php
            $paiementsGroupes = $paiements->groupBy(function ($paiement) {
                return ($paiement->inscription->filiere->nom ?? 'Sans filière') .
                    ' - ' .
                    ($paiement->inscription->niveau->nom ?? 'Sans niveau');
            });
        @endphp
        @foreach ($paiementsGroupes as $filiereNiveau => $paiementsGroupe)
            @php
                $paiementsParEtudiant = $paiementsGroupe->groupBy('inscription_id');
            @endphp
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">
                        {{ $filiereNiveau }}
                        <span class="badge bg-light text-dark ms-2">{{ $paiementsGroupe->count() }} paiement(s)</span>
                    </h6>
                    @php
                        [$filiere, $niveau] = explode(' - ', $filiereNiveau, 2);
                    @endphp
                    <a href="{{ route('paiements.exportGroupPdf') }}?filiere={{ urlencode($filiere) }}&niveau={{ urlencode($niveau) }}"
                        class="btn btn-danger btn-sm" 
                        title="Exporter PDF pour {{ $filiereNiveau }}">
                        <i class="bi bi-file-earmark-pdf"></i> Exporter PDF
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Étudiant</th>
                                    <th>Matricule</th>
                                    <th>Montant</th>
                                    <th>Date Paiement</th>
                                    <th>Mode Paiement</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($paiementsParEtudiant as $inscriptionId => $paiementsEtudiant)
                                    @php
                                        $etudiant = $paiementsEtudiant->first()->inscription;
                                        $totalMontantAPayer = $paiementsEtudiant->sum('montant_a_payer');
                                        $totalMontantPaye = $paiementsEtudiant->sum('montant_paye');
                                        $totalRestant = max(0, $totalMontantAPayer - $totalMontantPaye);
                                        
                                        // Déterminer le statut global
                                        if ($totalMontantPaye == 0) {
                                            $statutGlobal = 'en_attente';
                                        } elseif ($totalMontantPaye < $totalMontantAPayer) {
                                            $statutGlobal = 'partiel';
                                        } else {
                                            $statutGlobal = 'complet';
                                        }
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $etudiant->nom ?? 'N/A' }}
                                            {{ $etudiant->prenom ?? '' }}
                                        </td>
                                        <td>{{ $etudiant->matricule ?? 'N/A' }}</td>
                                        <td>
                                            <strong>À payer: {{ number_format($totalMontantAPayer, 0, ',', ' ') }} FCFA</strong><br>
                                            <small class="text-success">Payé: {{ number_format($totalMontantPaye, 0, ',', ' ') }} FCFA</small><br>
                                            <small class="{{ $totalRestant > 0 ? 'text-danger' : 'text-success' }}">Restant: {{ number_format($totalRestant, 0, ',', ' ') }} FCFA</small>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($paiementsEtudiant->max('date_paiement'))->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($statutGlobal == 'complet')
                                                <span class="badge bg-success">Complet</span>
                                            @elseif($statutGlobal == 'partiel')
                                                <span class="badge bg-warning">Partiel</span>
                                            @else
                                                <span class="badge bg-danger">En attente</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('paiements.show', $paiementsEtudiant->first()) }}"
                                                    class="btn btn-info btn-sm">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('paiements.edit', $paiementsEtudiant->first()) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="{{ route('paiements.exportPdf', $paiementsEtudiant->first()->id) }}"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="bi bi-file-earmark-pdf"></i> Exporter PDF
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Pagination -->
        <div class="mt-4">
            {{ $paiements->appends(request()->query())->links('pagination.custom') }}
        </div>
    @else
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle me-2"></i>
                    Aucun paiement enregistré pour le moment.
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        // Script pour la confirmation de suppression
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('form[action*="destroy"]');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endpush
