@extends('layouts.app')

@section('title', 'Modifier séance')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Modifier séance</h1>
        <a href="{{ route('enseignants.cahier.index') }}" class="btn btn-secondary">Retour</a>
    </div>

    <form method="POST" action="{{ route('enseignants.cahier.update', $cahier) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input id="titre" name="titre" class="form-control" value="{{ old('titre', $cahier->titre) }}" required>
        </div>
        <div class="mb-3">
            <label for="date_seance" class="form-label">Date</label>
            <input id="date_seance" name="date_seance" type="date" class="form-control"
                value="{{ old('date_seance', $cahier->date_seance?->format('Y-m-d')) }}">
        </div>
        <div class="mb-3">
            <label for="matiere_id" class="form-label">Matière</label>
            <select id="matiere_id" name="matiere_id" class="form-select">
                <option value="">--</option>
                @foreach ($matieres as $m)
                    <option value="{{ $m->id }}" @if (old('matiere_id', $cahier->matiere_id) == $m->id) selected @endif>
                        {{ $m->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="contenu" class="form-label">Contenu</label>
            <textarea id="contenu" name="contenu" rows="6" class="form-control">{{ old('contenu', $cahier->contenu) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="devoirs" class="form-label">Devoirs</label>
            <textarea id="devoirs" name="devoirs" rows="3" class="form-control">{{ old('devoirs', $cahier->devoirs) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="ressources" class="form-label">Ajouter des ressources (fichiers)</label>
            <input id="ressources" name="ressources[]" type="file" class="form-control" multiple>
            <div class="form-text">Les ressources existantes ne seront pas remplacées — elles seront ajoutées.</div>
        </div>
        <button class="btn btn-primary">Mettre à jour</button>
    </form>
@endsection
