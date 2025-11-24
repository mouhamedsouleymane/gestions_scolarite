@extends('layouts.app')

@section('title', 'Gestion des Notes')

@section('content')
    <div class="container-fluid">
        <!-- En-tête -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Gestion des Notes</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">Notes</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('notes.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Nouvelle Note
                        </a>
                        
                    </div>
                </div>
            </div>
        </div>



        <!-- Filtres -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-funnel me-2"></i>Filtres de recherche
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('notes.index') }}">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="filiere_id" class="form-label">Filière</label>
                                    <select name="filiere_id" id="filiere_id" class="form-select">
                                        <option value="">Toutes les filières</option>
                                        @foreach ($filieres as $filiere)
                                            <option value="{{ $filiere->id }}"
                                                {{ request('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                                {{ $filiere->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="niveau_id" class="form-label">Niveau</label>
                                    <select name="niveau_id" id="niveau_id" class="form-select">
                                        <option value="">Tous les niveaux</option>
                                        @foreach ($niveaux as $niveau)
                                            <option value="{{ $niveau->id }}"
                                                {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                                {{ $niveau->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="semestre_id" class="form-label">Semestre</label>
                                    <select name="semestre_id" id="semestre_id" class="form-select">
                                        <option value="">Tous les semestres</option>
                                        @foreach ($semestres as $semestre)
                                            <option value="{{ $semestre->id }}"
                                                {{ request('semestre_id') == $semestre->id ? 'selected' : '' }}>
                                                {{ $semestre->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-funnel me-2"></i>Filtrer
                                    </button>
                                    <a href="{{ route('notes.index') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes regroupées -->
        <div class="row">
            <div class="col-12">
                @if ($notes->count() > 0)
                    @foreach ($notesGroupees as $groupe => $notesGroupe)
                        @php
                            $groupeInfo = explode('|', $groupe);
                            $filiere = $groupeInfo[0];
                            $niveau = $groupeInfo[1];
                            $semestre = $groupeInfo[2];
                            $matiere = $groupeInfo[3];
                        @endphp
                        <div class="card shadow mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-collection me-2"></i>{{ $filiere }} - {{ $niveau }} - {{ $semestre }} - {{ $matiere }}
                                    <span class="badge bg-light text-dark ms-2">{{ $notesGroupe->count() }} note(s)</span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th width="30%">Étudiant</th>
                                                <th width="15%">Note</th>
                                                <th width="15%">Coefficient</th>
                                                <th width="20%">Date</th>
                                                <th width="20%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($notesGroupe as $note)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm bg-light rounded me-3">
                                                                <i class="bi bi-person-fill text-primary p-2"></i>
                                                            </div>
                                                            <div>
                                                                <strong class="d-block">{{ $note->inscription->matricule }}</strong>
                                                                <small class="text-muted">{{ $note->inscription->nom }} {{ $note->inscription->prenom }}</small>
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <span class="badge bg-{{ $note->moyenne >= 10 ? 'success' : 'danger' }} fs-6">
                                                            {{ $note->moyenne }}/20
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary">{{ $note->coefficient }}</span>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">{{ $note->updated_at->format('d/m/Y H:i') }}</small>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{ route('notes.show', $note) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="Voir détails">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="Modifier">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette note?')" data-bs-toggle="tooltip" title="Supprimer">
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
                @else
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="text-center py-5">
                                <i class="bi bi-journal-x display-1 text-muted"></i>
                                <h4 class="text-muted mt-3">Aucune note trouvée</h4>
                                <p class="text-muted">Aucune note ne correspond à vos critères de recherche.</p>
                                <a href="{{ route('notes.create') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-plus-circle me-2"></i>Créer la première note
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Activation des tooltips Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
@endpush
