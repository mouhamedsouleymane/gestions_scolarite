<!-- resources/views/inscriptions/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Modifier une Inscription')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Modifier l'Inscription</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('inscriptions.update', $inscription->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="matricule" class="form-label">Matricule</label>
                        <input type="text" class="form-control @error('matricule') is-invalid @enderror" id="matricule"
                            name="matricule" value="{{ old('matricule', $inscription->matricule) }}" required>
                        @error('matricule')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="annee_academique_id" class="form-label">Année Académique</label>
                        <select class="form-control @error('annee_academique_id') is-invalid @enderror"
                            id="annee_academique_id" name="annee_academique_id" required>
                            <option value="">Sélectionner une année</option>
                            @foreach ($annees as $annee)
                                <option value="{{ $annee->id }}"
                                    {{ $inscription->annee_academique_id == $annee->id ? 'selected' : '' }}>
                                    {{ $annee->annee }}</option>
                            @endforeach
                        </select>
                        @error('annee_academique_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom"
                            name="nom" value="{{ old('nom', $inscription->nom) }}" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control @error('prenom') is-invalid @enderror" id="prenom"
                            name="prenom" value="{{ old('prenom', $inscription->prenom) }}" required>
                        @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="date_naissance" class="form-label">Date de Naissance</label>
                        <input type="date" class="form-control @error('date_naissance') is-invalid @enderror"
                            id="date_naissance" name="date_naissance"
                            value="{{ old('date_naissance', $inscription->date_naissance) }}" required>
                        @error('date_naissance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="lieu_naissance" class="form-label">Lieu de Naissance</label>
                        <input type="text" class="form-control @error('lieu_naissance') is-invalid @enderror"
                            id="lieu_naissance" name="lieu_naissance"
                            value="{{ old('lieu_naissance', $inscription->lieu_naissance) }}" required>
                        @error('lieu_naissance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="filiere_id" class="form-label">Filière</label>
                        <select class="form-control @error('filiere_id') is-invalid @enderror" id="filiere_id"
                            name="filiere_id" required>
                            <option value="">Sélectionner une filière</option>
                            @foreach ($filieres as $filiere)
                                <option value="{{ $filiere->id }}"
                                    {{ $inscription->filiere_id == $filiere->id ? 'selected' : '' }}>{{ $filiere->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('filiere_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="niveau_id" class="form-label">Niveau</label>
                        <select class="form-control @error('niveau_id') is-invalid @enderror" id="niveau_id"
                            name="niveau_id" required>
                            <option value="">Sélectionner un niveau</option>
                            @foreach ($niveaux as $niveau)
                                <option value="{{ $niveau->id }}"
                                    {{ $inscription->niveau_id == $niveau->id ? 'selected' : '' }}>{{ $niveau->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('niveau_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="telephone_parent" class="form-label">Téléphone du Parent</label>
                        <input type="text" class="form-control @error('telephone_parent') is-invalid @enderror"
                            id="telephone_parent" name="telephone_parent"
                            value="{{ old('telephone_parent', $inscription->telephone_parent) }}" required>
                        @error('telephone_parent')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="handicap" name="handicap" value="1"
                                {{ $inscription->handicap ? 'checked' : '' }}>
                            <label class="form-check-label" for="handicap">Situation de handicap</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="boursier" name="boursier"
                                value="1" {{ $inscription->boursier ? 'checked' : '' }}>
                            <label class="form-check-label" for="boursier">Boursier</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('inscriptions.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@endsection
