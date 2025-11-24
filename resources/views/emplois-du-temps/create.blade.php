@extends('layouts.app')

@section('title', 'Nouveau Créneau')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Nouveau Créneau</h1>
    <a href="{{ route('emplois-du-temps.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('emplois-du-temps.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Date début semaine</label>
                        <input type="date" name="date_debut_semaine" class="form-control @error('date_debut_semaine') is-invalid @enderror" value="{{ old('date_debut_semaine') }}" required>
                        @error('date_debut_semaine')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Date fin semaine</label>
                        <input type="date" name="date_fin_semaine" class="form-control @error('date_fin_semaine') is-invalid @enderror" value="{{ old('date_fin_semaine') }}" required>
                        @error('date_fin_semaine')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Jours de la semaine</label>
                        <div class="border rounded p-3 @error('jours_semaine') is-invalid @enderror">
                            @php
                                $jours = ['lundi' => 'Lundi', 'mardi' => 'Mardi', 'mercredi' => 'Mercredi', 'jeudi' => 'Jeudi', 'vendredi' => 'Vendredi', 'samedi' => 'Samedi'];
                            @endphp
                            @foreach($jours as $value => $label)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="jours_semaine[]" value="{{ $value }}" id="jour_{{ $value }}" {{ in_array($value, old('jours_semaine', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="jour_{{ $value }}">
                                    {{ $label }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @error('jours_semaine')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Heure début</label>
                        <input type="time" name="heure_debut" class="form-control @error('heure_debut') is-invalid @enderror" value="{{ old('heure_debut') }}" required>
                        @error('heure_debut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Heure fin</label>
                        <input type="time" name="heure_fin" class="form-control @error('heure_fin') is-invalid @enderror" value="{{ old('heure_fin') }}" required>
                        @error('heure_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Filière</label>
                        <select name="filiere_id" class="form-select @error('filiere_id') is-invalid @enderror" required>
                            <option value="">Sélectionner une filière</option>
                            @foreach($filieres as $filiere)
                                <option value="{{ $filiere->id }}" {{ old('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                    {{ $filiere->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('filiere_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Niveau</label>
                        <select name="niveau_id" class="form-select @error('niveau_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un niveau</option>
                            @foreach($niveaux as $niveau)
                                <option value="{{ $niveau->id }}" {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                    {{ $niveau->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('niveau_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Semestre</label>
                        <select name="semestre_id" class="form-select @error('semestre_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un semestre</option>
                            @foreach($semestres as $semestre)
                                <option value="{{ $semestre->id }}" {{ old('semestre_id') == $semestre->id ? 'selected' : '' }}>
                                    {{ $semestre->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('semestre_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Matière</label>
                        <select name="matiere_id" class="form-select @error('matiere_id') is-invalid @enderror" required>
                            <option value="">Sélectionner une matière</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('matiere_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Enseignant</label>
                        <select name="enseignant_id" class="form-select @error('enseignant_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un enseignant</option>
                            @foreach($enseignants as $enseignant)
                                <option value="{{ $enseignant->id }}" {{ old('enseignant_id') == $enseignant->id ? 'selected' : '' }}>
                                    {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                </option>
                            @endforeach
                        </select>
                        @error('enseignant_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Salle (optionnel)</label>
                        <select name="salle_id" class="form-select @error('salle_id') is-invalid @enderror">
                            <option value="">Aucune</option>
                            @foreach($salles as $salle)
                                <option value="{{ $salle->id }}" {{ old('salle_id') == $salle->id ? 'selected' : '' }}>
                                    {{ $salle->nom }} ({{ ucfirst($salle->type) }})
                                </option>
                            @endforeach
                        </select>
                        @error('salle_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-2"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection