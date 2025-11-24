@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Modifier le Stage</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('stages.update', $stage) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="inscription_id" class="form-label">Étudiant <span class="text-danger">*</span></label>
                                <select name="inscription_id" id="inscription_id" class="form-select @error('inscription_id') is-invalid @enderror" required>
                                    <option value="">Sélectionner un étudiant</option>
                                    @foreach($inscriptions as $inscription)
                                        <option value="{{ $inscription->id }}" {{ (old('inscription_id', $stage->inscription_id)) == $inscription->id ? 'selected' : '' }}>
                                            {{ $inscription->nom_complet }} ({{ $inscription->matricule }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('inscription_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="institution_accueil" class="form-label">Institution d'Accueil <span class="text-danger">*</span></label>
                                <input type="text" name="institution_accueil" id="institution_accueil" class="form-control @error('institution_accueil') is-invalid @enderror" value="{{ old('institution_accueil', $stage->institution_accueil) }}" required>
                                @error('institution_accueil')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="enseignant_id" class="form-label">Encadreur <span class="text-danger">*</span></label>
                                <select name="enseignant_id" id="enseignant_id" class="form-select @error('enseignant_id') is-invalid @enderror" required>
                                    <option value="">Sélectionner un encadreur</option>
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}" {{ (old('enseignant_id', $stage->enseignant_id)) == $enseignant->id ? 'selected' : '' }}>
                                            {{ $enseignant->nom_complet }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('enseignant_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="annee_academique_id" class="form-label">Année Académique <span class="text-danger">*</span></label>
                                <select name="annee_academique_id" id="annee_academique_id" class="form-select @error('annee_academique_id') is-invalid @enderror" required>
                                    <option value="">Sélectionner une année</option>
                                    @foreach($anneesAcademiques as $annee)
                                        <option value="{{ $annee->id }}" {{ (old('annee_academique_id', $stage->annee_academique_id)) == $annee->id ? 'selected' : '' }}>
                                            {{ $annee->annee }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('annee_academique_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="date_debut" class="form-label">Date de Début</label>
                                <input type="date" name="date_debut" id="date_debut" class="form-control @error('date_debut') is-invalid @enderror" value="{{ old('date_debut', $stage->date_debut ? $stage->date_debut->format('Y-m-d') : '') }}">
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="date_fin" class="form-label">Date de Fin</label>
                                <input type="date" name="date_fin" id="date_fin" class="form-control @error('date_fin') is-invalid @enderror" value="{{ old('date_fin', $stage->date_fin ? $stage->date_fin->format('Y-m-d') : '') }}">
                                @error('date_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('stages.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Mettre à Jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
