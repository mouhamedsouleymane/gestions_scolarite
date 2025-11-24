@extends('layouts.app')

@section('title', 'Gestion des Bulletins')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Bulletins de Notes</h2>
        <a href="{{ route('notes.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Saisir Notes
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('bulletins.index') }}">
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
                        <a href="{{ route('bulletins.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Effacer
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    @if ($bulletinsData->count() > 0)
        @foreach($bulletinsGroupes as $groupe => $bulletinsGroupe)
            @php
                $groupeInfo = explode('|', $groupe);
                $filiere = $groupeInfo[0];
                $niveau = $groupeInfo[1];
                $semestre = $groupeInfo[2];
            @endphp
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        {{ $filiere }} - {{ $niveau }} - {{ $semestre }}
                        <span class="badge bg-light text-dark ms-2">{{ $bulletinsGroupe->count() }} bulletin(s)</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Nom & Prénom</th>
                                    <th>Moyenne</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bulletinsGroupe as $bulletin)
                                    <tr>
                                        <td>{{ $bulletin->matricule }}</td>
                                        <td>{{ $bulletin->nom }} {{ $bulletin->prenom }}</td>
                                        <td>
                                            <span class="badge bg-{{ $bulletin->moyenne_generale >= 10 ? 'success' : 'danger' }}">
                                                {{ number_format($bulletin->moyenne_generale, 2) }}/20
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">Validé</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('notes.bulletin', [$bulletin->inscription_id, $bulletin->semestre_id]) }}" class="btn btn-sm btn-outline-info">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('notes.saisie-groupee', [$bulletin->inscription_id, $bulletin->semestre_id]) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="{{ route('notes.generer-pdf', [$bulletin->inscription_id, $bulletin->semestre_id]) }}" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-file-pdf"></i>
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
            {{ $bulletinsData->appends(request()->query())->links('pagination.custom') }}
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <div class="text-center py-4">
                    <i class="bi bi-clipboard-x display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">Aucun bulletin enregistré</h4>
                </div>
            </div>
        </div>
    @endif
@endsection
