<!-- resources/views/niveaux/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Niveaux')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Niveaux d'Étude</h2>
        <a href="{{ route('niveaux.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouveau Niveau
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom du Niveau</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($niveaux as $niveau)
                            <tr>
                                <td>{{ $niveau->id }}</td>
                                <td>{{ $niveau->nom }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('niveaux.edit', $niveau->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('niveaux.destroy', $niveau->id) }}" method="POST"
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
                                <td colspan="3" class="text-center">Aucun niveau enregistré</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
