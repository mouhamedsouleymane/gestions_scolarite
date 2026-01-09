@extends('layouts.app')

@section('title', 'Nouveau Paiement')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 text-gray-800">Nouveau Paiement</h1>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations du Paiement</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('paiements.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="inscription_id">Étudiant *</label>
                                <select class="form-control @error('inscription_id') is-invalid @enderror"
                                    id="inscription_id" name="inscription_id" required>
                                    <option value="">Sélectionner un étudiant</option>
                                    @foreach ($inscriptions as $inscription)
                                        <option value="{{ $inscription->id }}"
                                            {{ old('inscription_id') == $inscription->id ? 'selected' : '' }}>
                                            {{ $inscription->matricule }} - {{ $inscription->nom }}
                                            {{ $inscription->prenom }}
                                            ({{ $inscription->filiere->nom ?? 'N/A' }} -
                                            {{ $inscription->niveau->nom ?? 'N/A' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('inscription_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="montant_a_payer">Montant à payer (FCFA) *</label>
                                <input type="number" step="0.01"
                                    class="form-control @error('montant_a_payer') is-invalid @enderror" id="montant_a_payer"
                                    name="montant_a_payer" value="{{ old('montant_a_payer') }}" placeholder="Entrez le montant à payer" required>
                                @error('montant_a_payer')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="montant_paye">Montant payé (FCFA)</label>
                                <input type="number" step="0.01"
                                    class="form-control @error('montant_paye') is-invalid @enderror" id="montant_paye"
                                    name="montant_paye" value="{{ old('montant_paye', 0) }}" placeholder="Entrez le montant payé">
                                @error('montant_paye')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date_paiement">Date de Paiement *</label>
                                <input type="date" class="form-control @error('date_paiement') is-invalid @enderror"
                                    id="date_paiement" name="date_paiement"
                                    value="{{ old('date_paiement', date('Y-m-d')) }}" required>
                                @error('date_paiement')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mode_paiement">Mode de Paiement *</label>
                                <select class="form-control @error('mode_paiement') is-invalid @enderror" id="mode_paiement"
                                    name="mode_paiement" required>
                                    <option value="">Sélectionner le mode de paiement</option>
                                    <option value="Espèces" {{ old('mode_paiement') == 'Espèces' ? 'selected' : '' }}>
                                        Espèces</option>
                                    <option value="Chèque" {{ old('mode_paiement') == 'Chèque' ? 'selected' : '' }}>Chèque
                                    </option>
                                    <option value="Virement" {{ old('mode_paiement') == 'Virement' ? 'selected' : '' }}>
                                        Virement</option>
                                    <option value="Carte Bancaire"
                                        {{ old('mode_paiement') == 'Carte Bancaire' ? 'selected' : '' }}>Carte Bancaire
                                    </option>
                                    <option value="Mobile Money"
                                        {{ old('mode_paiement') == 'Mobile Money' ? 'selected' : '' }}>Mobile Money
                                    </option>
                                </select>
                                @error('mode_paiement')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Affichage du montant restant -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="alert alert-info" id="montant-restant" style="display: none;">
                                <strong>Montant restant à payer :</strong> <span id="restant-value">0</span> FCFA
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Enregistrer le Paiement
                            </button>
                            <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const montantAPayerInput = document.getElementById('montant_a_payer');
            const montantPayeInput = document.getElementById('montant_paye');
            const montantRestantDiv = document.getElementById('montant-restant');
            const restantValue = document.getElementById('restant-value');

            function calculateRestant() {
                const montantAPayer = parseFloat(montantAPayerInput.value) || 0;
                const montantPaye = parseFloat(montantPayeInput.value) || 0;
                const restant = Math.max(0, montantAPayer - montantPaye);
                
                if (montantAPayer > 0) {
                    restantValue.textContent = restant.toLocaleString('fr-FR', {minimumFractionDigits: 2});
                    montantRestantDiv.style.display = 'block';
                    
                    // Validation: montant payé ne peut pas dépasser montant à payer
                    if (montantPaye > montantAPayer) {
                        montantPayeInput.setCustomValidity('Le montant payé ne peut pas dépasser le montant à payer');
                        montantRestantDiv.className = 'alert alert-danger';
                    } else {
                        montantPayeInput.setCustomValidity('');
                        montantRestantDiv.className = restant > 0 ? 'alert alert-warning' : 'alert alert-success';
                    }
                } else {
                    montantRestantDiv.style.display = 'none';
                }
            }

            montantAPayerInput.addEventListener('input', calculateRestant);
            montantPayeInput.addEventListener('input', calculateRestant);
        });
    </script>
@endsection
