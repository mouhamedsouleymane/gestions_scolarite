<!-- resources/views/semestres/create.blade.php -->
@extends('layouts.app')

@section('title', 'Créer un Semestre')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Nouveau Semestre</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('semestres.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom du Semestre</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom"
                        name="nom" value="{{ old('nom') }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="numero" class="form-label">Numéro</label>
                    <select class="form-control @error('numero') is-invalid @enderror" id="numero" name="numero"
                        required>
                        <option value="1" {{ old('numero') == 1 ? 'selected' : '' }}>1</option>
                        <option value="2" {{ old('numero') == 2 ? 'selected' : '' }}>2</option>
                    </select>
                    @error('numero')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('semestres.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@endsection
