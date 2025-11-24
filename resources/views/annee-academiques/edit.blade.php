@extends('layouts.app')

@section('title', 'Modifier l\'Année Académique')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('annee-academiques.index') }}">Années Académiques</a>
                        </li>
                        <li class="breadcrumb-item active">Modifier {{ $anneeAcademique->annee }}</li>
                    </ol>
                </nav>

                <h1 class="h3 mb-0 text-gray-800">
                    <i class="bi bi-pencil me-2"></i>Modifier l'Année Académique
                </h1>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Modification de l'année académique</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('annee-academiques.update', $anneeAcademique->id) }}" method="POST"
                            id="editAnneeForm">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="annee" class="form-label">Année Académique *</label>
                                        <input type="text" class="form-control @error('annee') is-invalid @enderror"
                                            id="annee" name="annee"
                                            value="{{ old('annee', $anneeAcademique->annee) }}" placeholder="Ex: 2023-2024"
                                            required maxlength="9">
                                        @error('annee')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="est_actuelle" class="form-label">Statut</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="est_actuelle"
                                                name="est_actuelle" value="1"
                                                {{ old('est_actuelle', $anneeAcademique->est_actuelle) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="est_actuelle">
                                                Année actuelle
                                            </label>
                                        </div>
                                        @error('est_actuelle')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            @if ($anneeAcademique->inscriptions_count > 0)
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Attention :</strong> Cette année académique contient
                                    {{ $anneeAcademique->inscriptions_count }} inscription(s).
                                    Les modifications peuvent affecter les données existantes.
                                </div>
                            @endif

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Information :</strong> Si vous marquez cette année comme actuelle,
                                toutes les autres années seront automatiquement désactivées.
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('annee-academiques.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Retour
                                </a>
                                <div class="btn-group">
                                    <a href="{{ route('annee-academiques.show', $anneeAcademique->id) }}"
                                        class="btn btn-info">
                                        <i class="bi bi-eye me-2"></i>Voir
                                    </a>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="bi bi-check-lg me-2"></i>Modifier
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const anneeInput = document.getElementById('annee');
            const form = document.getElementById('editAnneeForm');

            // Formatage automatique de l'année académique
            anneeInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/[^\d-]/g, '');

                if (value.length >= 4 && value.indexOf('-') === -1) {
                    value = value.substring(0, 4) + '-' + value.substring(4);
                }

                e.target.value = value.substring(0, 9);
            });

            // Validation du formulaire
            form.addEventListener('submit', function(e) {
                const anneeValue = anneeInput.value;
                const anneeRegex = /^\d{4}-\d{4}$/;

                if (!anneeRegex.test(anneeValue)) {
                    e.preventDefault();
                    alert('Veuillez entrer une année académique valide (ex: 2023-2024)');
                    anneeInput.focus();
                    return false;
                }

                const [debut, fin] = anneeValue.split('-').map(Number);
                if (fin <= debut) {
                    e.preventDefault();
                    alert('L\'année de fin doit être supérieure à l\'année de début');
                    anneeInput.focus();
                    return false;
                }
            });

            anneeInput.focus();
            anneeInput.select();
        });
    </script>
@endpush
