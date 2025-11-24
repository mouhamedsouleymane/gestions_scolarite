<!-- resources/views/filieres/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Modifier une Filière')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Modifier la Filière</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('filieres.update', $filiere->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom de la Filière</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom"
                        name="nom" value="{{ old('nom', $filiere->nom) }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('filieres.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@endsection
