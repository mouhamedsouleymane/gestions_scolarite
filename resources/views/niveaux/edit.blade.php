<!-- resources/views/niveaux/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Modifier un Niveau')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Modifier le Niveau</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('niveaux.update', $niveau->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom du Niveau</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom"
                        name="nom" value="{{ old('nom', $niveau->nom) }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('niveaux.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@endsection
