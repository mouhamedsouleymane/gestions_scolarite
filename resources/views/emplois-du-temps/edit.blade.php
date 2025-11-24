@extends('layouts.app')

@section('title', 'Modifier le Créneau')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Modifier le Créneau</h1>
    <a href="{{ route('emplois-du-temps.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('emplois-du-temps.update', $emploisDuTemp) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="heure_debut" class="form-label">Heure de début</label>
                        <input type="time" class="form-control @error('heure_debut') is-invalid @enderror" 
                               id="heure_debut" name="heure_debut" value="{{ old('heure_debut', $emploisDuTemp->heure_debut->format('H:i')) }}" required>
                        @error('heure_debut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="heure_fin" class="form-label">Heure de fin</label>
                        <input type="time" class="form-control @error('heure_fin') is-invalid @enderror" 
                               id="heure_fin" name="heure_fin" value="{{ old('heure_fin', $emploisDuTemp->heure_fin->format('H:i')) }}" required>
                        @error('heure_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="matiere_id" class="form-label">Matière</label>
                <select class="form-select @error('matiere_id') is-invalid @enderror" id="matiere_id" name="matiere_id" required>
                    <option value="">Sélectionner une matière</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->id }}" {{ old('matiere_id', $emploisDuTemp->matiere_id) == $matiere->id ? 'selected' : '' }}>
                            {{ $matiere->nom }} ({{ $matiere->filiere->nom }} - {{ $matiere->niveau->nom }})
                        </option>
                    @endforeach
                </select>
                @error('matiere_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="enseignant_id" class="form-label">Enseignant</label>
                <select class="form-select @error('enseignant_id') is-invalid @enderror" id="enseignant_id" name="enseignant_id" required>
                    <option value="">Sélectionner un enseignant</option>
                    @foreach($enseignants as $enseignant)
                        <option value="{{ $enseignant->id }}" {{ old('enseignant_id', $emploisDuTemp->enseignant_id) == $enseignant->id ? 'selected' : '' }}>
                            {{ $enseignant->nom }} {{ $enseignant->prenom }}
                        </option>
                    @endforeach
                </select>
                @error('enseignant_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="salle_id" class="form-label">Salle (optionnel)</label>
                <select class="form-select @error('salle_id') is-invalid @enderror" id="salle_id" name="salle_id">
                    <option value="">Aucune</option>
                    @foreach($salles as $salle)
                        <option value="{{ $salle->id }}" {{ old('salle_id', $emploisDuTemp->salle_id) == $salle->id ? 'selected' : '' }}>
                            {{ $salle->nom }} ({{ ucfirst($salle->type) }})
                        </option>
                    @endforeach
                </select>
                @error('salle_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Modifier
                </button>
                <a href="{{ route('emplois-du-temps.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection