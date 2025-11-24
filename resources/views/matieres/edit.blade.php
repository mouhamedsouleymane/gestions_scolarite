<!-- resources/views/matieres/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Modifier une Matière')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Modifier la Matière</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('matieres.update', $matiere->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom de la Matière</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom"
                        name="nom" value="{{ old('nom', $matiere->nom) }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="coefficient" class="form-label">Coefficient</label>
                    <input type="number" step="0.1" class="form-control @error('coefficient') is-invalid @enderror"
                        id="coefficient" name="coefficient" value="{{ old('coefficient', $matiere->coefficient) }}"
                        required>
                    @error('coefficient')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="filiere_id" class="form-label">Filière</label>
                    <select class="form-control @error('filiere_id') is-invalid @enderror" id="filiere_id" name="filiere_id"
                        required>
                        <option value="">Sélectionner une filière</option>
                        @foreach ($filieres as $filiere)
                            <option value="{{ $filiere->id }}"
                                {{ $matiere->filiere_id == $filiere->id ? 'selected' : '' }}>{{ $filiere->nom }}</option>
                        @endforeach
                    </select>
                    @error('filiere_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="niveau_id" class="form-label">Niveau</label>
                    <select class="form-control @error('niveau_id') is-invalid @enderror" id="niveau_id" name="niveau_id"
                        required>
                        <option value="">Sélectionner un niveau</option>
                        @foreach ($niveaux as $niveau)
                            <option value="{{ $niveau->id }}" {{ $matiere->niveau_id == $niveau->id ? 'selected' : '' }}>
                                {{ $niveau->nom }}</option>
                        @endforeach
                    </select>
                    @error('niveau_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="semestre_id" class="form-label">Semestre</label>
                    <select class="form-control @error('semestre_id') is-invalid @enderror" id="semestre_id"
                        name="semestre_id" required>
                        <option value="">Sélectionner un semestre</option>
                        @foreach ($semestres as $semestre)
                            <option value="{{ $semestre->id }}"
                                {{ $matiere->semestre_id == $semestre->id ? 'selected' : '' }}>{{ $semestre->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('semestre_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('matieres.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@endsection
