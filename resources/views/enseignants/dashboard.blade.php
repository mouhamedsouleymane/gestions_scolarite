@extends('layouts.app')

@section('title', 'Dashboard Enseignant')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Mon Espace Enseignant</h1>
    </div>

    @if (!empty($notFound))
        <div class="alert alert-warning">Aucun profil enseignant associé à votre compte. Contactez l'administrateur.</div>
        @return
    @endif

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Classes assignées</h6>
                <p class="display-6 mb-0">{{ count($classes) }}</p>
                @if (!empty($classes->first()))
                    <small>{{ $classes->first()['filiere'] ?? '-' }} / {{ $classes->first()['niveau'] ?? '-' }}</small>
                @endif
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Étudiants</h6>
                <p class="display-6 mb-0">{{ $studentsCount ?? 0 }}</p>
                <small>Année en cours</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Tâches</h6>
                <p class="display-6 mb-0">{{ $pendingNotes ?? 0 }}</p>
                <small>Notes à saisir</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Contact</h6>
                <p class="mb-0">{{ $enseignant->nom }} {{ $enseignant->prenom }}</p>
                <small>{{ $enseignant->email }}</small>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-3">
        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Séances</h6>
                <p class="display-6 mb-0">{{ $seancesCount ?? 0 }}</p>
                <small><a href="{{ route('enseignants.cahier.index') }}">Voir le cahier</a></small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 h-100">
                <h6>Tâches actives</h6>
                <p class="display-6 mb-0">{{ $tachesCount ?? 0 }}</p>
                <small><a href="{{ route('enseignants.taches.index') }}">Gérer mes tâches</a></small>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Emploi du temps (année actuelle)</h5>
        </div>
        <div class="card-body">
            @if ($emplois->isEmpty())
                <p class="text-muted">Aucun créneau planifié pour l'instant.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Jour</th>
                                <th>Heure</th>
                                <th>Matière</th>
                                <th>Filière / Niveau</th>
                                <th>Salle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($emplois as $e)
                                <tr>
                                    <td>{{ $e->jour_semaine }}</td>
                                    <td>{{ optional($e->heure_debut)->format('H:i') }} -
                                        {{ optional($e->heure_fin)->format('H:i') }}</td>
                                    <td>{{ $e->matiere->nom ?? '-' }}</td>
                                    <td>{{ $e->filiere->nom ?? '-' }} / {{ $e->niveau->nom ?? '-' }}</td>
                                    <td>{{ $e->salle->nom ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

@endsection
