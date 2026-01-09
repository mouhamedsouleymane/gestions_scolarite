<!-- resources/views/matieres/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Matières')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Matières</h2>
        <a href="{{ route('matieres.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouvelle Matière
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('matieres.index') }}">
                <div class="row g-3">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Rechercher par nom de matière, filière, niveau ou enseignant..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Rechercher</button>
                    </div>
                </div>
                @if(request('search'))
                    <div class="mt-2">
                        <a href="{{ route('matieres.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Effacer la recherche
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    @if($matieres->count() > 0)
        @foreach($matieres as $filiereNiveau => $matieresGroupe)
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-book me-2"></i>{{ $filiereNiveau }}
                            <span class="badge bg-light text-dark ms-2">{{ $matieresGroupe->count() }} matière(s)</span>
                        </h5>
                        <form action="{{ route('matieres.exportPdf') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="filiere_niveau" value="{{ $filiereNiveau }}">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-file-pdf"></i> Export PDF
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body p-0">
                    @php
                        $matieresParSemestre = $matieresGroupe->groupBy('semestre.nom');
                    @endphp
                    @foreach($matieresParSemestre as $semestre => $matieresSemestre)
                        <div class="border-bottom">
                            <div class="bg-light p-2">
                                <strong>{{ $semestre }}</strong>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Matière</th>
                                            <th>Coefficient</th>
                                            <th>Enseignant</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($matieresSemestre as $matiere)
                                            <tr>
                                                <td>{{ $matiere->nom }}</td>
                                                <td><span class="badge bg-secondary">{{ $matiere->coefficient }}</span></td>
                                                <td>
                                                    @if($matiere->enseignant)
                                                        <span class="badge bg-success">{{ $matiere->enseignant->nom }} {{ $matiere->enseignant->prenom }}</span>
                                                    @else
                                                        <span class="text-muted">Non assigné</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('matieres.edit', $matiere->id) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr?')">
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
                    @endforeach
                </div>
            </div>
        @endforeach
    @else
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-journal-x display-1 text-muted"></i>
                <h4 class="text-muted mt-3">Aucune matière enregistrée</h4>
            </div>
        </div>
    @endif
@endsection
