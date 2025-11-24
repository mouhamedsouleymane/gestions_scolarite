<!-- resources/views/filieres/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Filières')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Filières d'Étude</h2>
        <a href="{{ route('filieres.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouvelle Filière
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom de la Filière</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filieres as $filiere)
                            <tr>
                                <td>{{ $filiere->id }}</td>
                                <td>{{ $filiere->nom }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('filieres.edit', $filiere->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('filieres.destroy', $filiere->id) }}" method="POST"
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
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Aucune filière enregistrée</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
