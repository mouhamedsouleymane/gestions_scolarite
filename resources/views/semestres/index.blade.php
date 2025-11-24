<!-- resources/views/semestres/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Semestres')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Semestres</h2>
        <a href="{{ route('semestres.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouveau Semestre
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semestres as $semestre)
                            <tr>
                                <td>{{ $semestre->id }}</td>
                                <td>{{ $semestre->nom }}</td>
                                
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('semestres.edit', $semestre->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('semestres.destroy', $semestre->id) }}" method="POST"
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
                                <td colspan="4" class="text-center">Aucun semestre enregistré</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
