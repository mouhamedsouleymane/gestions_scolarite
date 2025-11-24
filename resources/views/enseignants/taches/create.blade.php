@extends('layouts.app')

@section('title', 'Nouvelle tâche')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Nouvelle tâche</h1>
        <a href="{{ route('enseignants.taches.index') }}" class="btn btn-secondary">Retour</a>
    </div>

    <form method="POST" action="{{ route('enseignants.taches.store') }}">
        @csrf
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input id="titre" name="titre" class="form-control" value="{{ old('titre') }}" required>
        </div>
        <div class="mb-3">
            <label for="date_echeance" class="form-label">Date d'échéance</label>
            <input id="date_echeance" name="date_echeance" type="date" class="form-control"
                value="{{ old('date_echeance') }}">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
        </div>
        <button class="btn btn-primary">Créer</button>
    </form>
@endsection
