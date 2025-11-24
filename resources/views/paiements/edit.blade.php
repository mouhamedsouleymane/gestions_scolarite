@extends('layouts.app')

@section('title', 'Modifier le Paiement')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3">Modifier le Paiement #{{ $paiement->id }}</h1>
                <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Formulaire de Modification</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('paiements.update', $paiement) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="inscription_id" class="form-label">Étudiant</label>
                            <select name="inscription_id" id="inscription_id" class="form-select @error('inscription_id') is-invalid @enderror" required>
                                <option value="">Sélectionner un étudiant</option>
                                @foreach($inscriptions as $inscription)
                                    <option value="{{ $inscription->id }}" {{ $paiement->inscription_id == $inscription->id ? 'selected' : '' }}>
                                        {{ $inscription->matricule }} - {{ $inscription->nom }} {{ $inscription->prenom }}
                                        ({{ $inscription->filiere->nom ?? 'N/A' }} - {{ $inscription->niveau->nom ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('inscription_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="montant" class="form-label">Montant (FCFA)</label>
                            <input type="number" name="montant" id="montant" class="form-control @error('montant') is-invalid @enderror" 
                                   value="{{ old('montant', $paiement->montant) }}" step="0.01" min="0" required>
                            @error('montant')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date_paiement" class="form-label">Date de Paiement</label>
                            <input type="date" name="date_paiement" id="date_paiement" class="form-control @error('date_paiement') is-invalid @enderror" 
                                   value="{{ old('date_paiement', $paiement->date_paiement) }}" required>
                            @error('date_paiement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="mode_paiement" class="form-label">Mode de Paiement</label>
                            <select name="mode_paiement" id="mode_paiement" class="form-select @error('mode_paiement') is-invalid @enderror" required>
                                <option value="">Sélectionner un mode</option>
                                <option value="Espèces" {{ old('mode_paiement', $paiement->mode_paiement) == 'Espèces' ? 'selected' : '' }}>Espèces</option>
                                <option value="Chèque" {{ old('mode_paiement', $paiement->mode_paiement) == 'Chèque' ? 'selected' : '' }}>Chèque</option>
                                <option value="Virement" {{ old('mode_paiement', $paiement->mode_paiement) == 'Virement' ? 'selected' : '' }}>Virement</option>
                                <option value="Mobile Money" {{ old('mode_paiement', $paiement->mode_paiement) == 'Mobile Money' ? 'selected' : '' }}>Mobile Money</option>
                            </select>
                            @error('mode_paiement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('paiements.show', $paiement) }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-check-circle me-2"></i>Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection