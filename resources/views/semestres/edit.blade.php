<!-- resources/views/semestres/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Modifier un Semestre')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Modifier le Semestre</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('semestres.update', $semestre->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom du Semestre</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom"
                        name="nom" value="{{ old('nom', $semestre->nom) }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="numero" class="form-label">Numéro</label>
                    <select class="form-control @error('numero') is-invalid @enderror" id="numero" name="numero"
                        required>
                        <option value="1" {{ $semestre->numero == 1 ? 'selected' : '' }}>1</option>
                        <option value="2" {{ $semestre->numero == 2 ? 'selected' : '' }}>2</option>
                    </select>
                    @error('numero')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('semestres.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@endsection
