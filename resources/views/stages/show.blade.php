@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Détails du Stage</h4>
                        <div>
                            <a href="{{ route('stages.edit', $stage) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil me-1"></i>Modifier
                            </a>
                            <a href="{{ route('stages.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Étudiant</h6>
                                <p class="mb-0">
                                    <strong>{{ $stage->inscription?->nom_complet ?? 'Étudiant inconnu' }}</strong><br>
                                    <small class="text-muted">Matricule:
                                        {{ $stage->inscription?->matricule ?? '-' }}</small>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Institution d'Accueil</h6>
                                <p class="mb-0">{{ $stage->institution_accueil }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Encadreur</h6>
                                <p class="mb-0">{{ $stage->enseignant?->nom_complet ?? 'Non assigné' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Année Académique</h6>
                                <p class="mb-0">{{ $stage->anneeAcademique?->annee ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Date de Début</h6>
                                <p class="mb-0">
                                    {{ $stage->date_debut ? $stage->date_debut->format('d/m/Y') : 'Non définie' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Date de Fin</h6>
                                <p class="mb-0">{{ $stage->date_fin ? $stage->date_fin->format('d/m/Y') : 'Non définie' }}
                                </p>
                            </div>
                        </div>

                        @if ($stage->date_debut && $stage->date_fin)
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <h6 class="text-muted">Durée du Stage</h6>
                                    <p class="mb-0">
                                        @php
                                            $duree = $stage->date_debut->diff($stage->date_fin);
                                            $mois = $duree->m + $duree->y * 12;
                                            $jours = $duree->d;
                                        @endphp
                                        {{ $mois > 0 ? $mois . ' mois' : '' }} {{ $jours > 0 ? $jours . ' jours' : '' }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
