<!-- resources/views/inscriptions/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Inscriptions')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Inscriptions Académiques</h2>
        <a href="{{ route('inscriptions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouvelle Inscription
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('inscriptions.index') }}">
                <div class="row g-3">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Rechercher par matricule, nom, prénom..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Rechercher</button>
                    </div>
                </div>
                @if(request('search'))
                    <div class="mt-2">
                        <a href="{{ route('inscriptions.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Effacer
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    @if ($inscriptions->count() > 0)
        @foreach($inscriptionsGroupees as $groupe => $inscriptionsGroupe)
            @php
                $groupeInfo = explode('|', $groupe);
                $filiere = $groupeInfo[0];
                $niveau = $groupeInfo[1];
            @endphp
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        {{ $filiere }} - {{ $niveau }}
                        <span class="badge bg-light text-dark ms-2">{{ $inscriptionsGroupe->count() }} étudiant(s)</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Nom & Prénom</th>
                                    <th>Année Acad.</th>
                                    <th>Boursier</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inscriptionsGroupe as $inscription)
                                    <tr>
                                        <td>{{ $inscription->matricule }}</td>
                                        <td>{{ $inscription->nom }} {{ $inscription->prenom }}</td>
                                        <td>{{ $inscription->anneeAcademique->annee }}</td>
                                        <td>
                                            @if ($inscription->boursier)
                                                <span class="badge bg-success">Oui</span>
                                            @else
                                                <span class="badge bg-secondary">Non</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('inscriptions.show', $inscription->id) }}"
                                                    class="btn btn-sm btn-outline-info">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('inscriptions.edit', $inscription->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('inscriptions.destroy', $inscription->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Êtes-vous sûr?')">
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
        
        <!-- Pagination -->
        <div class="mt-4">
            {{ $inscriptions->appends(request()->query())->links('pagination.custom') }}
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <div class="text-center py-4">
                    <i class="bi bi-person-x display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">Aucune inscription enregistrée</h4>
                </div>
            </div>
        </div>
    @endif
@endsection
