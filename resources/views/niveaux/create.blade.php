<!-- resources/views/niveaux/create.blade.php -->
@extends('layouts.app')

@section('title', 'Créer un Niveau')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Nouveau Niveau</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('niveaux.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom du Niveau</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom"
                        name="nom" value="{{ old('nom') }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('niveaux.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@endsection
