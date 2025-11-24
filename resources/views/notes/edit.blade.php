@extends('layouts.app')

@section('title', 'Modifier la Note')

@section('content')
    <div class="container-fluid">
        <!-- En-tête -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Modifier la Note</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('notes.index') }}">Notes</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('notes.show', $note) }}">Détails</a></li>
                                <li class="breadcrumb-item active">Modifier</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('notes.show', $note) }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>Retour aux détails
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-pencil me-2"></i>Modifier la Note
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Informations non modifiables -->
                        <div class="alert alert-info">
                            <h6><i class="bi bi-info-circle me-2"></i>Informations de référence</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Étudiant:</strong> {{ $note->inscription->nom }}
                                    {{ $note->inscription->prenom }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Matière:</strong> {{ $note->matiere->nom }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Semestre:</strong> {{ $note->semestre->nom }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Filière/Niveau:</strong> {{ $note->filiere->nom }} / {{ $note->niveau->nom }}
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('notes.update', $note) }}" method="POST" id="noteForm">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <!-- Note -->
                                <div class="col-md-6">
                                    <label for="note" class="form-label required">Note /20</label>
                                    <input type="number" step="0.01" min="0" max="20" name="note"
                                        id="note" value="{{ old('note', $note->note) }}"
                                        class="form-control @error('note') is-invalid @enderror" required>
                                    @error('note')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Coefficient -->
                                <div class="col-md-6">
                                    <label for="coefficient" class="form-label required">Coefficient</label>
                                    <input type="number" step="0.1" min="0.1" max="10" name="coefficient"
                                        id="coefficient" value="{{ old('coefficient', $note->coefficient) }}"
                                        class="form-control @error('coefficient') is-invalid @enderror" required>
                                    @error('coefficient')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Points calculés -->
                                <div class="col-12">
                                    <div class="alert alert-light">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <strong>Points calculés:</strong>
                                                <span id="pointsDisplay"
                                                    class="fs-5">{{ number_format($note->points, 2) }}</span>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Appréciation auto:</strong>
                                                <span id="appreciationAuto"
                                                    class="fst-italic">{{ $note->appreciation_auto }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <!-- Appréciation -->
                                <div class="col-12">
                                    <label for="appreciation" class="form-label">Appréciation personnalisée</label>
                                    <textarea name="appreciation" id="appreciation" class="form-control @error('appreciation') is-invalid @enderror"
                                        rows="3" placeholder="Saisissez une appréciation personnalisée...">{{ old('appreciation', $note->appreciation) }}</textarea>
                                    @error('appreciation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Laissez vide pour utiliser l'appréciation automatique basée sur la note.
                                    </small>
                                </div>

                                <!-- Boutons -->
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button type="submit" class="btn btn-warning">
                                            <i class="bi bi-check-circle me-2"></i>Mettre à jour
                                        </button>
                                        <div>
                                            <a href="{{ route('notes.show', $note) }}"
                                                class="btn btn-outline-secondary me-2">
                                                Annuler
                                            </a>
                                            <button type="button" class="btn btn-outline-info" onclick="resetForm()">
                                                <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                                            </button>
                                        </div>
                                    </div>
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
            const noteInput = document.getElementById('note');
            const coefficientInput = document.getElementById('coefficient');
            const pointsDisplay = document.getElementById('pointsDisplay');
            const appreciationAuto = document.getElementById('appreciationAuto');

            function calculateAndUpdate() {
                const note = parseFloat(noteInput.value) || 0;
                const coefficient = parseFloat(coefficientInput.value) || 0;
                const points = note * coefficient;

                pointsDisplay.textContent = points.toFixed(2);

                // Mise à jour de l'appréciation automatique
                let appreciation = '';
                if (note >= 16) appreciation = 'Excellent';
                else if (note >= 14) appreciation = 'Très bien';
                else if (note >= 12) appreciation = 'Bien';
                else if (note >= 10) appreciation = 'Assez bien';
                else if (note >= 8) appreciation = 'Passable';
                else appreciation = 'Insuffisant';

                appreciationAuto.textContent = appreciation;
            }

            function resetForm() {
                noteInput.value = '{{ $note->note }}';
                coefficientInput.value = '{{ $note->coefficient }}';
                calculateAndUpdate();
            }

            noteInput.addEventListener('input', calculateAndUpdate);
            coefficientInput.addEventListener('input', calculateAndUpdate);

            // Calcul initial
            calculateAndUpdate();
        });
    </script>
@endpush
