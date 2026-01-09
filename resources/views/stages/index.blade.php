@extends('layouts.app')

@section('header', 'Gestion des Stages')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Stages</h1>
            <a href="{{ route('stages.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Ajouter un Stage
            </a>
        </div>

        <!-- Barre de recherche -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('stages.index') }}">
                    <div class="row g-3">
                        <div class="col-md-10">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control"
                                    placeholder="Rechercher par matricule, nom, prénom, institution ou encadreur..."
                                    value="{{ $search ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Rechercher</button>
                        </div>
                    </div>
                    @if (request('search'))
                        <div class="mt-2">
                            <a href="{{ route('stages.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Effacer
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        @if ($stagesGrouped->count() > 0)
            @foreach ($stagesGrouped as $filiere => $niveaux)
                @foreach ($niveaux as $niveau => $stages)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Filière: {{ $filiere }} - Niveau: {{ $niveau }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Étudiant</th>
                                            <th>Institution d'Accueil</th>
                                            <th>Encadreur</th>
                                            <th>Année Académique</th>
                                            <th>Date Début</th>
                                            <th>Date Fin</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($stages as $stage)
                                            <tr>
                                                <td>
                                                    <strong>{{ $stage->inscription?->nom_complet ?? 'Étudiant inconnu' }}</strong><br>
                                                    <small
                                                        class="text-muted">{{ $stage->inscription?->matricule ?? '-' }}</small>
                                                </td>
                                                <td>{{ $stage->institution_accueil }}</td>
                                                <td>{{ $stage->enseignant?->nom_complet ?? 'Non assigné' }}</td>
                                                <td>{{ $stage->anneeAcademique?->annee ?? 'N/A' }}</td>
                                                <td>{{ $stage->date_debut ? $stage->date_debut->format('d/m/Y') : '-' }}
                                                </td>
                                                <td>{{ $stage->date_fin ? $stage->date_fin->format('d/m/Y') : '-' }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('stages.show', $stage) }}"
                                                            class="btn btn-sm btn-info" title="Voir">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('stages.edit', $stage) }}"
                                                            class="btn btn-sm btn-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="{{ route('stages.lettre-recommandation', $stage) }}"
                                                            class="btn btn-sm btn-success" title="Lettre de recommandation">
                                                            <i class="bi bi-file-earmark-pdf"></i>
                                                        </a>
                                                        <form action="{{ route('stages.destroy', $stage) }}" method="POST"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce stage ?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                title="Supprimer">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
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
            @endforeach

            <!-- Pagination Bootstrap -->
            <div class="d-flex justify-content-center mt-4">
                {{ $stagesPaginated->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-building display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun stage trouvé</h5>
                    <p class="text-muted">Commencez par ajouter un stage pour un étudiant.</p>
                    <a href="{{ route('stages.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Ajouter le premier stage
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
