@extends('layouts.app')

@section('title', 'Modifier tâche')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Modifier tâche</h1>
        <a href="{{ route('enseignants.taches.index') }}" class="btn btn-secondary">Retour</a>
    </div>

    <form method="POST" action="{{ route('enseignants.taches.update', $tache) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input id="titre" name="titre" class="form-control" value="{{ old('titre', $tache->titre) }}" required>
        </div>
        <div class="mb-3">
            <label for="date_echeance" class="form-label">Date d'échéance</label>
            <input id="date_echeance" name="date_echeance" type="date" class="form-control"
                value="{{ old('date_echeance', $tache->date_echeance?->format('Y-m-d')) }}">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $tache->description) }}</textarea>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="termine" name="termine" value="1"
                @if (old('termine', $tache->termine)) checked @endif>
            <label class="form-check-label" for="termine">Terminé</label>
        </div>
        <button class="btn btn-primary">Mettre à jour</button>
    </form>
@endsection
