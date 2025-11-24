@extends('layouts.app')

@section('title', 'Nouvelle séance')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Nouvelle séance</h1>
        <a href="{{ route('enseignants.cahier.index') }}" class="btn btn-secondary">Retour</a>
    </div>

    <form method="POST" action="{{ route('enseignants.cahier.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input id="titre" name="titre" class="form-control" value="{{ old('titre') }}" required>
        </div>
        <div class="mb-3">
            <label for="date_seance" class="form-label">Date</label>
            <input id="date_seance" name="date_seance" type="date" class="form-control" value="{{ old('date_seance') }}">
        </div>
        <div class="mb-3">
            <label for="matiere_id" class="form-label">Matière</label>
            <select id="matiere_id" name="matiere_id" class="form-select">
                <option value="">--</option>
                @foreach ($matieres as $m)
                    <option value="{{ $m->id }}">{{ $m->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="contenu" class="form-label">Contenu</label>
            <textarea id="contenu" name="contenu" rows="6" class="form-control">{{ old('contenu') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="devoirs" class="form-label">Devoirs</label>
            <textarea id="devoirs" name="devoirs" rows="3" class="form-control">{{ old('devoirs') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="ressources" class="form-label">Ressources (fichiers)</label>
            <input id="ressources" name="ressources[]" type="file" class="form-control" multiple>
            <div class="form-text">Formats autorisés: tout type (contrôlez côté serveur).</div>
        </div>
        <button class="btn btn-primary">Enregistrer</button>
    </form>
@endsection
