@extends('layouts.app')

@section('title', 'Gestion des Enseignants')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Enseignants</h2>
    <a href="{{ route('enseignants.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nouvel Enseignant
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('enseignants.index') }}">
            <div class="row g-3">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Rechercher par nom, prénom, email ou matière..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Rechercher</button>
                </div>
            </div>
            @if(request('search'))
                <div class="mt-2">
                    <a href="{{ route('enseignants.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Effacer la recherche
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

@if($enseignants->count() > 0)
    @foreach($enseignants as $filiereNiveauSemestre => $enseignantsGroupe)
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-workspace me-2"></i>{{ $filiereNiveauSemestre }}
                    <span class="badge bg-light text-dark ms-2">{{ $enseignantsGroupe->count() }} enseignant(s)</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Enseignant</th>
                                <th>Email</th>
                                <th>Matière</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enseignantsGroupe as $enseignant)
                                <tr>
                                    <td>
                                        <strong>{{ $enseignant->nom_complet }}</strong><br>
                                        <small class="text-muted">{{ $enseignant->telephone }}</small>
                                    </td>
                                    <td>{{ $enseignant->email }}</td>
                                    <td>{{ $enseignant->matiere->nom ?? 'N/A' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('enseignants.show', $enseignant) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('enseignants.edit', $enseignant) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('enseignants.destroy', $enseignant) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">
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
    <div class="card">
        <div class="card-body text-center">
            <i class="bi bi-person-x display-1 text-muted"></i>
            <h4 class="text-muted mt-3">Aucun enseignant enregistré</h4>
        </div>
    </div>
@endif
@endsection